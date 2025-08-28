<?php
namespace App\Http\Controllers\Dashboard;
use App\Http\Controllers\Controller;
use App\Models\Chat;
use App\Models\User;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Events\SystemChatEvent;
use App\Events\SendMessageAdmin;
use App\Jobs\SendMessageJob;


class MessageController extends Controller
{
    public function messages(Request $request)
    {

                                          
        if ($request->ajax())
        {
                        $columns = array(
                                            0 =>'id',
                                            1 => 'to_id',
                                            2 => 'messages',
                                            3 => 'created_at',
                                        );

                            

                            $totalData = Chat::where('from_id',Auth::user()->id)
                                          ->count();
                                  
                            $totalFiltered = $totalData;

                            $limit = $request->input('length');
                            $start = $request->input('start');
                            $order = $columns[$request->input('order.0.column')];
                            $dir = $request->input('order.0.dir');

                            if(empty($request->input('search.value')))
                            {
                                $posts = Chat::withCount('messages')->where('from_id',Auth::user()->id)
                                               ->offset($start)
                                                ->limit($limit)
                                                ->orderBy($order,$dir)
                                                ->get();
                                                
                            }
                            else {
                                $search = $request->input('search.value');
                                
                                $res = Chat::with('from_user')
                                            ->withCount('messages')
                                            ->where('from_id',Auth::user()->id)
                                            ->whereHas('from_user',function($q){
                                                $q->where('name','LIKE',"%{$search}%")
                                                ->Orwhere('users.phone','LIKE',"%{$search}%");
                                            })
                                            ->offset($start)
                                            ->limit($limit);
                                         
                                
                                $posts = $res->get();

                                $totalFiltered = $res->count();
                            }

                            $data = array();
                            if(!empty($posts))
                            {
                                foreach ($posts as $post)
                                {
                                    $show =  "";
                                    $edit =  "";

                           
                                    $nestedData['to_id'] =  '<td>
											<a href="#" class="d-block fw-semibold">'.'#ID : '. $post->to_id.'</a>
											
											<span class="fs-sm text-muted">'.User::find($post->to_id)->phone.'</span>
										</td>';

                                    $nestedData['messages'] =  '<a href="'.route('admin.chat.layout',["id" => $post->id]).'"><span class="badge bg-purple rounded-pill">'.$post->messages_count.'</span></a>';

                                    // $nestedData['body'] = substr(strip_tags($post->body),0,50)."...";
                                    $nestedData['created_at'] = date('j M Y h:i a',strtotime($post->created_at));


                                    $edit_btn = auth()->user()->can('edit-gift') ? '<a href="#" class="dropdown-item">
                                    <i class="ph ph-pencil-line me-2"></i>
                                    '.trans('dashboard.edit').'
                                    </a>' : '';

                                    $delete_btn = auth()->user()->can('delete-gift') ? '
                                    <a id="alert_'.$post->id.'" href="#" class="dropdown-item delete-btn">
                                    <i class="ph ph-trash"></i>
                                    '.trans('dashboard.delete').'
                                    </a>' : '';



                                    $actionBtn = '<div class="d-inline-flex">
                                        <div class="dropdown">
                                            <a href="#" class="text-body" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="ph-list"></i>
                                            </a>

                                            <div class="dropdown-menu dropdown-menu-end" style="">'

                                            .$edit_btn
                                            .$delete_btn.

                                            '</div>
                                        </div>
                                    </div>';

                                    $nestedData['action'] =  $actionBtn;

                                    $data[] = $nestedData;

                                }
                            }

                            $json_data = array(
                                        "draw"            => intval($request->input('draw')),
                                        "recordsTotal"    => intval($totalData),
                                        "recordsFiltered" => intval($totalFiltered),
                                        "data"            => $data
                                        );

                            return json_encode($json_data);
        }

        return view('messages.index',["page_name"=>trans('dashboard.messages')]);
    }
    
    public function view_message($chat_id)
    {
        $chat = Chat::find($chat_id);
        
        $messages = Message::where('chat_id',$chat_id)->orderBy('created_at','desc')->latest()->get();
        
        $user = User::find($chat->to_id);
        
        return view('messages.view',["page_name" => "message",'messages' => $messages,'user' => $user,'chat_id'=>$chat->id]);
    }
    
    public function broadcast(Request $request)
    {
         $user = Auth::user();
        
         $data = [
             "message" => $request->message ,
             "user_name" =>  $user->name,
             "profile_img" => $user->profile_img,
         ];
         
          broadcast(new SystemChatEvent($data));
        
        //chat 
        // $chat = Chat::whereIn('from_id',[$user->id])
        //              ->whereIn('to_id',[$request->to_id])
        //              ->first();
                     
        
        //event listner
        // $data = [
        //   "from_id" => $user->id,
        //   "to_id" => $request->to_id,
        //   "chat_id" => $chat->id,
        //   "message" => $request->message,
        // ];
        
        //  event(new SendMessageAdmin($data)); // dispatch event from here
        
        // dispatch(
        //   new SendMessageJob(
        //           $user->id,
        //           $chat->id,
        //           $request->to_id,
        //           $request->message
        //     ));
            
            
 
    
        
       
        
        return view('messages.broadcast',["message"=>$request->message,"user"=>$user]);
    }
    
    
    public function saveMessage(Request $request,$chat_id)
    {
        // chat 
        $chat = Chat::whereIn('from_id',[$user->id,$request->to_id])
                         ->whereIn('to_id',[$user->id,$request->to_id])
                         ->first();
        if(!$chat)
        {
            $chat = Chat::create([
                "from_id" => $user->id,
                "to_id" => $request->to_id,
            ]);
        }
        
       //save message
        $message = Message::create([
            "chat_id" => $chat->id,
            'from_id' =>  $user->id,
            'to_id' => $request->to_id,
            "message" => $request->message,
        ]);
        
        return response()->json(["message"=>true]);
    }
    
    public function fetchMessages(Request $request,$chat_id){
        
            $user = Auth::user();
            
            $chat = Chat::whereIn('from_id',[$user->id,$request->to_id])
                         ->OrwhereIn('to_id',[$user->id,$request->to_id])
                         ->first();
    
          $html = '';
        
          if($chat)
          {
              foreach($chat->messages as $message)
              {
                  if($chat->from_id == $message->from_id)
                  {
                    $html .= '<div class="media-chat-item hstack align-items-start gap-3"> 
                    	<a href="#" class="d-block status-indicator-container">
                    		<img src="'.$chat->from_user->profile_img.'" class="w-40px h-40px rounded-pill" alt="">
                    		<span class="status-indicator bg-success"></span>
                    	</a>
                    
                    	<div>
                    		<div class="media-chat-message" style="padding: 10px!important; background-color: gainsboro!important;">'.$message->message.'</div>
                    		<div class="fs-sm text-muted mt-2">'.$message->created_at.'</div>
                    	</div>
                    </div>';
                  }
                  else{
                      $html .= '<div class="media-chat-item media-chat-item-reverse hstack align-items-start gap-3"> 
                      
                      	<a href="#" class="d-block status-indicator-container">
                    		<img src="'.$chat->to_user->profile_img.'" class="w-40px h-40px rounded-pill" alt="">
                    		<span class="status-indicator bg-success"></span>
                    	</a>
                    
                    	<div>
                    		<div class="media-chat-message" style="padding: 10px!important; background-color: gainsboro!important;">'.$message->message.'</div>
                    		<div class="fs-sm text-muted mt-2">'.$message->created_at.'</div>
                    	</div>
                    	
                      </div>';
                  }
                  
              }
          }
          
          return response()->json($html);
    }
    
    public function recieve(Request $request)
    {
        
        return view('messages.recieve',["message"=>$request->message,"user_name"=>$request->user_name,"profile_img"=>$request->profile_img]); 
    }
    
    // public function fetchMessages(Request $request,$chat_id)
    // {
    //     $chat = TeamMessage::find($chat_id);
        
    //     if($chat){
            
    //         $sender_id = Auth::user()->id;
    //         $rec_id = $request->rec_id;
            
    //         // dd($sender_id,$rec_id);
            
    //         //$msg_list = DB::select('select * from messages where sender_id in ('.$sender_id.','.$rec_id.') and reciever_id in ('.$sender_id.','.$rec_id.')');
    //         $messages = Message::where('chat_id',$chat->id)->whereIn('sender_id',[$sender_id,$rec_id])->whereIn('reciever_id',[$sender_id,$rec_id])->orderBy('created_at','desc')->latest()->paginate(8);
            
         
    //         return $this->helper->sendResponse($messages,'previouse messages');
    //     }
        
    //     return $this->helper->sendResponse([],'previouse messages');
     
    // }
    
    // public function sendMessage(Request $request,$chat_id)
    // {
    //     $chat = TeamMessage::find($chat_id);

        
    //     if($chat){
            
    //         $user = Auth::user();
           
    //         $m = new Message();
    //         $m->sender_id = $user->id;
    //         $m->reciever_id = $request->rec_id;
    //         $m->chat_id =  $chat->id;
            


    //          if (is_file($request->message)) {
    //             $voice_message = $request->file('message');
    //             $voice_message_name = $voice_message->getClientOriginalName();
    //             $voice_message->move('voices/users',$voice_message_name);
    //             $voice_path = url("voices/users/" . $voice_message_name);
    //             $m->type = "file";
    //             $m->content = $voice_path;
    //         }
    //         else{
    //             $m->type = "text";
    //             $m->content = $request->message; 
    //         }
    
    //         $m->save();
            
    //         //send notify
    //         $notify_data = [
    //                      "title_en" => $user->getTranslation('name','en'),   
    //                      "title_ar" => $user->getTranslation('name','ar'), 
    //                      "title_fr" => $user->getTranslation('name','fr'), 
    //                      "message_en" =>  $m->type == "file" ? trans("api.recorde_message_en") : $request->message,
    //                      "message_ar" => $m->type == "file" ? trans("api.recorde_message_ar") : $request->message,
    //                      "message_fr" => $m->type == "file" ? trans("api.recorde_message_ar") : $request->message,
    //                      "image" => $user->profile_img,
    //                      "type" => "chat",
    //                      "id" => ["user_name" => $user->name, "logo"=> $user->profile_img, "reciver_id"=>$request->rec_id ,"chat_id"=>$chat->id],
    //         ];
                    
    //         $this->helper->sendNotification($notify_data,$m->reciever_id);
            

            
    //         broadcast(new MessageSendEvent($m));
            
           
            
    //         return $this->helper->sendResponse([],'message send successfully'); 
    //     }
        
    //      return $this->helper->sendResponse([],'message send successfully'); 
    // }

   
}
