<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Gift;
use App\Models\UserGift;
use App\Models\ChatRoom;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\PaginationResource;
use App\Http\Resources\GiftResource;
use App\Http\Resources\GenerouseUserResource;
use Carbon\Carbon;
use App\Classes\Util;
use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;

class ChatRoomStatisticsController extends Controller
{
    //
    protected HelperController $helper;

    public function __construct(HelperController $helper)
    {
        $this->helper = $helper;
    }
    
    public function getGenerouseList($type,$chat_room_id)
    {
         $chat_room = ChatRoom::with('user_gifts')->where('id',$chat_room_id)->first();
         $data = [];
         
         if($type == 'daily'){
             
           $data = DB::table('user_gifts')
                 ->where('chat_room_id',$chat_room->id)
                 ->where('user_gifts.created_at', '>=', Carbon::now()->subDay())
                 ->join('gifts','user_gifts.gift_id','=','gifts.id')
                 ->select('from_id','chat_room_id',DB::raw('sum(gifts.gold_value * user_gifts.gift_count) as total'))
                 ->groupBy('from_id','chat_room_id')
                 ->orderBy('total','desc')
                 ->take(10);
         }
         else{
                 
            $data = DB::table('user_gifts')
                 ->where('chat_room_id',$chat_room->id)
                 ->where('user_gifts.created_at', '>=', Carbon::now()->subDays(7))
                 ->join('gifts','user_gifts.gift_id','=','gifts.id')
                 ->select('from_id','chat_room_id',DB::raw('sum(gifts.gold_value * user_gifts.gift_count) as total'))
                 ->groupBy('from_id','chat_room_id')
                 ->orderBy('total','desc')
                 ->take(10);
         }
        
        return $this->helper->sendResponse(["data" => GenerouseUserResource::collection($data->get()),"total_gold"=>Util::number_format_short($data->pluck('total')->sum())],'generouse list');         
          
    }

    public function getSttest($chat_room_id)
    {
        $data = DB::table('user_gifts')
        ->where('chat_room_id',$chat_room_id)
        ->where('user_gifts.created_at', '>=', Carbon::now()->subDays(7))
        ->join('gifts','user_gifts.gift_id','=','gifts.id')
        ->select(DB::raw('sum(gifts.gold_value * user_gifts.gift_count) as total'));

        return $data->first('total')->total == null ? 0 : $data->first('total')->total;
    }

}