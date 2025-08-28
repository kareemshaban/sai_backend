<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ChatRoom;
use App\Models\ChatRoomLock;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use App\Classes\Util;
use Illuminate\Support\Facades\Storage;

class RoomLockController extends Controller
{
    //

    protected HelperController $helper;

    public function __construct(HelperController $helper)
    {
        $this->helper = $helper;
        
        $authorizationHeader = request()->header('Authorization');
        
        if(isset($authorizationHeader)) {
            $this->middleware('auth:sanctum');
            $this->middleware('user.active');
        }
    }

    public function setLock(Request $request , $chatroom_id)
    {

        $chat_room = ChatRoom::where('id',$chatroom_id)->where('owner_id',Auth::user()->id)->first();

        if($chat_room)
        {

          $old_lock = ChatRoomLock::where('chat_room_id',$chat_room->id)
                         ->first();

             if($old_lock)
             {
                    $old_lock->update([
                    "lock_numbers" => $request->lock_number,
                    ]);
             }  
             else{

                $room_lock = ChatRoomLock::create([
                        "chat_room_id" => $chat_room->id,
                        "lock_numbers" => $request->lock_number,
                    ]);
            }

            return $this->helper->sendResponseWithSuccess(null,'look room',true);  

        }
        else{
             return $this->helper->sendResponseWithSuccess(null,'can not lock this room',false);  
        }

    }

    public function removeLock($chatroom_id)
    {
        $chat_room = ChatRoom::where('id',$chatroom_id)->where('owner_id',Auth::user()->id)->first();

        if($chat_room){
             if($chat_room->chat_room_lock != null)
             {
                $chat_room->chat_room_lock->delete();
                return $this->helper->sendResponseWithSuccess(null,'unlook room',true); 
             }
             else{
                return $this->helper->sendResponseWithSuccess(null,'no lock on this room',false);  
             }
        }
        else{
            return $this->helper->sendResponseWithSuccess(null,'can not lock this room',false);  
       }

    }


}