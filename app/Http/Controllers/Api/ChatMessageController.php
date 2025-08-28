<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Events\SendMessageEvent;
use App\Events\MessageDeliveredEvent;
use App\Models\Message;
use App\Models\Chat;
use App\Http\Resources\ChatMessageResource;
use App\Http\Resources\MessageResource;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\PaginationResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Events\PresenceChannelEvent;
use App\Events\ChatMessageSent;
use Illuminate\Support\Facades\Log;



class ChatMessageController extends Controller
{
    //
    protected HelperController $helper;

    public function __construct(HelperController $helper)
    {
        $this->helper = $helper;
    }


    public function checkOrCreateChat($auth_user_id, $to_user_id)
    {
        // chat 
        $chat = Chat::whereIn('from_id', [$auth_user_id, $to_user_id])
            ->whereIn('to_id', [$auth_user_id, $to_user_id])
            ->first();

        if (!$chat) {
            $chat = Chat::create([
                "from_id" => $auth_user_id,
                "to_id" => $to_user_id,
            ]);
        }

        $chat->deleted_from_sender = 0;

        $chat->deleted_from_reciever = 0;

        $chat->save();

        return $chat;
    }

    //get my conversations
    public function getConversations_old()
    {
        $userId = Auth::id();
    
        $conversations = Chat::where(function ($query) use ($userId) {
            $query->where([
                ['from_id', '=', $userId],
                ['deleted_from_sender', '=', 0]
            ])
            ->orWhere([
                ['to_id', '=', $userId],
                ['deleted_from_reciever', '=', 0]
            ]);
        })
        ->orderBy('updated_at', 'desc')
        ->paginate(10);
    
        return $this->helper->sendResponseWithSuccess([
            "data" => ChatMessageResource::collection($conversations),
            "pagination" => new PaginationResource($conversations)
        ], "my conversations", true);
    }
public function getConversations()
{
    $userId = Auth::id();

    $conversations = Chat::where(function ($query) use ($userId) {
        $query->where([
            ['chats.from_id', '=', $userId],
            ['chats.deleted_from_sender', '=', 0]
        ])
        ->orWhere([
            ['chats.to_id', '=', $userId],
            ['chats.deleted_from_reciever', '=', 0]
        ]);
    })
    ->join('messages', 'messages.chat_id', '=', 'chats.id')
    ->select('chats.*', \DB::raw('MAX(messages.created_at) as last_message_date'))
    ->groupBy('chats.id')  // منع التكرار
    ->orderBy('last_message_date', 'desc')
    ->paginate(10);

    return $this->helper->sendResponseWithSuccess([
        "data" => ChatMessageResource::collection($conversations),
        "pagination" => new PaginationResource($conversations)
    ], "my conversations", true);
}


    

    public function deleteConversation($id)
    {
        $conversation = Chat::where('id', $id)->where('from_id', Auth::user()->id)->orWhere('to_id', Auth::user()->id)->first();

        if ($conversation) {
            $user = Auth::user();

            if ($conversation->from_id == $user->id) {
                $conversation->update([
                    "deleted_from_sender" => 1,
                ]);
            }

            if ($conversation->to_id == $user->id) {
                $conversation->update([
                    "deleted_from_reciever" => 1,
                ]);
            }
            if ($conversation->deleted_from_reciever == 1 && $conversation->deleted_from_sender) {
                Message::where('chat_id', $id)->update(['user_delete' => -1]);
            } else {
                Message::where('chat_id', $id)->update(['user_delete' => $user->id]);
            }

            return $this->helper->sendResponseWithSuccess(null, trans('api.delete_conversation'), true);
        } else {
            return $this->helper->sendResponseWithSuccess(null, "conversation not found", false);
        }
    }


    //?change
    public function markMsgsAsDelievered($chat_id, $rec_id)
    {

        $user = Auth::user();

        $messages = Message::where('chat_id', $chat_id)->where('from_id', $rec_id)->where('statue', "sent")->get();

        foreach ($messages as $message) {
            $message->update([
                "statue" => "delivered"
            ]);
        }


        return $this->helper->sendResponse([], 'mark messages read');
    }


    //?change
    public function fetchMessages(Request $request, $chat_id)
    {
        if ($chat_id != '0') {
            $chat = Chat::find($chat_id);

            if ($chat) {

                $sender_id = Auth::user()->id;
                $rec_id = $request->rec_id;

                // dd($sender_id,$rec_id);

                //$msg_list = DB::select('select * from messages where sender_id in ('.$sender_id.','.$rec_id.') and reciever_id in ('.$sender_id.','.$rec_id.')');
                $messages = Message::where('chat_id', $chat->id)->whereIn('from_id', [$sender_id, $rec_id])->whereIn('to_id', [$sender_id, $rec_id])->where('user_delete', '!=', $sender_id)->where('user_delete', '!=', -1)->orderBy('created_at', 'desc')->latest()->paginate(25);

                //2025-02-06 MessageResource
                if (count($messages) == 0) {
                    return $this->helper->sendResponseWithSuccess(null, "my messages", true);
                }
                return $this->helper->sendResponseWithSuccess(["data" => MessageResource::collection($messages), "pagination" => new PaginationResource($messages)], "my messages", true);
            }

            return $this->helper->sendResponse([], 'previouse messages');
        }

        return $this->helper->sendResponse([], 'previouse messages');
    }


    public function sendMessage(Request $request)
    {
        $user = Auth::user();

        $chat = $this->checkOrCreateChat($user->id, $request->rec_id);


        if ($chat) {



            $m = new Message();
            $m->from_id = $user->id;
            $m->to_id = $request->rec_id;
            $m->chat_id =  $chat->id;



            if (is_file($request->file)) {

                $voice_message = $request->file('file');
                $voice_message_name = $voice_message->getClientOriginalName();
                $file_name = 'voices/' . date("Y") . '/' . date("m") . '/' . $voice_message_name;
                $s3 = Storage::disk('s3');
                $s3->put($file_name, file_get_contents($voice_message));
                $voice_path = $s3->url($file_name);
                $m->type = $request->type;
                $m->file = $voice_path;
            } {
                // $m->type = "text";
                $m->message = $request->message;
            }

            $m->save();

            //send notify
            $notify_data = [
                "title_en" => $user->getTranslation('name', 'en'),
                "title_ar" => $user->getTranslation('name', 'ar'),
                "message_en" =>  $m->type == "file" ? trans("api.recorde_message_en") : $request->message,
                "message_ar" => $m->type == "file" ? trans("api.recorde_message_ar") : $request->message,
                "image" => $user->profile_img,
                "type" => "chat",
                 "id" => json_encode([
        "user_name" => $user->name,
        "logo" => $user->profile_img,
        "reciver_id" => $m->from_id,
        "chat_id" => $chat->id
    ]),
            ];

            $this->helper->sendNotification($notify_data, $m->to_id);
                              $log = Log::channel('custom_log'); // استخدام قناة اللوق المخصصة

  $log->warning("User send message: *************************");

     // broadcast(new SendMessageEvent($m));

            broadcast(new SendMessageEvent($m))->toOthers();
               \Log::channel('custom_log')->info("SendMessageEvent __construct triggered with message ID: {$m->id}");


            broadcast(new PresenceChannelEvent(["count_messages" => Message::where('statue', 'sent')->where('to_id', '=', $m->to_id)->count()], 'user.' . $m->to_id, "message.counter.sent"))->toOthers();




            return $this->helper->sendResponse([], 'message send successfully');
        }

        return $this->helper->sendResponse([], 'message send successfully');
    }

    public function delieveredMessage($id)
    {
        $message = Message::find($id);
        $message->statue = "delivered";
        $message->save();

        broadcast(new MessageDeliveredEvent($message));
        return $this->helper->sendResponse([], 'message delivered successfully');
    }

    public function testMessage(){
         broadcast(new ChatMessageSent("Hello", 326, 327));
    return 'Sent!';
    }
}
