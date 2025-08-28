<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\RoomLevelResource;
use App\Models\RoomLevel;
use App\Events\GeneralSendEvent;
use App\Models\ChatRoom;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoomLevelController extends Controller
{
    //

    protected HelperController $helper;

    public function __construct(HelperController $helper)
    {
        $this->helper = $helper;
    }

    public function getLevels()
    {
        $levels = RoomLevel::where('is_active',1)->orderBy('sort_order')->get();

        return $this->helper->sendResponse(RoomLevelResource::collection($levels),'levels list');
    }

    public function roomLevelDevelopment(Request $request)
    {
        $chat_room_id = $request->chatroom_id;
        $level_id = $request->level_id;

        $auth_user = Auth::user();

        $level = RoomLevel::find($level_id);
        $chatroom = $auth_user->chat_owner();
        $level_price = $level->gold_price;

        if($level){
            if( $auth_user->gold_value <  $level_price )
            {
                return $this->helper->sendResponseWithSuccess(null,'you donnot have enough gold',false);
            }
            else{

                //?buy level

                $auth_user->decrement('gold_value',$level_price);

                $chatroom->update([
                    'room_level_id' => $level->id
                ]);

                $data = [
                   "level_details" => $level
                  ];

                broadcast(new GeneralSendEvent($data,'channel.'.$chatroom->id,"update.room.level","presence"))->toOthers();

                return $this->helper->sendResponseWithSuccess(null,'successfully update room level',true);
            }
        }
        else{
            return $this->helper->sendResponseWithSuccess(null,'level not found',false);
        }
    }
}
