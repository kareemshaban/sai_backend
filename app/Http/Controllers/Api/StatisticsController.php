<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserRechargeGold;
use App\Models\ChatRoom;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\StatisticUserResource;
use App\Http\Resources\GenerouseUserResource;
use App\Http\Resources\HighRoomResource;
use Carbon\Carbon;
use App\Classes\Util;
use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;

class StatisticsController extends Controller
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


    public function globalScores()
    {
            $score_type = request()->query('type');
            
            $date_type = request()->query('date_type');

            if($score_type == 1)
            {
                return $this->billionaireList($date_type);
            }
            else if($score_type == 2)
            {
                return $this->highSendersList($date_type);
            }
            else{
                return $this->highRoomsList($date_type);
            }
    }


    public function billionaireList($date_type)
    {
        //Billionaire
       
        $query = DB::table('user_recharge_golds');

        if($date_type == 'hourly'){

            $data = $query->where('user_recharge_golds.created_at', '>=', Carbon::now()->subHour());

        }
        else if($date_type == 'daily')
        {
          $data = $query->where('user_recharge_golds.created_at', '>=', Carbon::now()->subDay());

        }
        else if($date_type == 'weekly')
        {
            $data = $query->where('user_recharge_golds.created_at', '>=', Carbon::now()->subDays(7));
        }
        else{
            //monthly
            $data = $query->where('user_recharge_golds.created_at', '>=', Carbon::now()->subDays(30));

        }

        $data = $data->select('user_id',DB::raw('max(gold_value) as total'))
                        ->groupBy('user_id')
                        ->orderBy('total','desc')
                        ->take(30)
                        ->get(); 


        return $this->helper->sendResponse(StatisticUserResource::collection($data),'global statistics');         

    }

    public function highSendersList($date_type){
        
     
        
        $query = DB::table('user_gifts');

        if($date_type == 'hourly'){

            $data = $query->where('user_gifts.created_at', '>=', Carbon::now()->subHour());

        }
        else if($date_type == 'daily')
        {
          $data = $query->where('user_gifts.created_at', '>=', Carbon::now()->subDay());

        }
        else if($date_type == 'weekly')
        {
            $data = $query->where('user_gifts.created_at', '>=', Carbon::now()->subDays(7));
        }
        else{
            //monthly
            $data = $query->where('user_gifts.created_at', '>=', Carbon::now()->subDays(30));

        }

        $data = $data->join('gifts','user_gifts.gift_id','=','gifts.id')
                    ->select('user_gifts.from_id as user_id',DB::raw('sum(gifts.gold_value * user_gifts.gift_count) as total'))
                    ->groupBy('user_gifts.from_id')
                    ->orderBy('total','desc')
                    ->take(30)
                    ->get();          
               
       
        return $this->helper->sendResponse(StatisticUserResource::collection($data),'global statistics');   

    }

    public function highRoomsList($date_type)
    {

        $auth_user = Auth::user();

        
        $query = DB::table('user_gifts');

        if($date_type == 'hourly'){

            $data = $query->where('user_gifts.created_at', '>=', Carbon::now()->subHour());

        }
        else if($date_type == 'daily')
        {
          $data = $query->where('user_gifts.created_at', '>=', Carbon::now()->subDay());

        }
        else if($date_type == 'weekly')
        {
            $data = $query->where('user_gifts.created_at', '>=', Carbon::now()->subDays(7));
        }
        else{
            //monthly
            $data = $query->where('user_gifts.created_at', '>=', Carbon::now()->subDays(30));

        }

        $data = $data->join('gifts','user_gifts.gift_id','=','gifts.id')
        ->select('chat_room_id',DB::raw('sum(gifts.gold_value * user_gifts.gift_count) as total'))
        ->groupBy('chat_room_id')
        ->orderBy('total','desc')
        ->take(30)
        ->get(); 
        

        return $this->helper->sendResponse(HighRoomResource::collection($data),'global statistics'); 
        
    }

    public function getTopThree(){

        $arr_1 = DB::table('user_recharge_golds')->where('user_recharge_golds.created_at', '>=', Carbon::now()->subDays(30))
                            ->select('user_id',DB::raw('max(gold_value) as total'))
                            ->groupBy('user_id')
                            ->orderBy('total','desc')
                            ->take(3)
                            ->get();

        $arr_2 = DB::table('user_gifts')->where('user_gifts.created_at', '>=', Carbon::now()->subDays(30))
                                ->join('gifts','user_gifts.gift_id','=','gifts.id')
                                ->select('user_gifts.from_id as user_id',DB::raw('sum(gifts.gold_value * user_gifts.gift_count) as total'))
                                ->groupBy('user_gifts.from_id')
                                ->orderBy('total','desc')
                                ->take(3)
                                ->get();


        $arr_3 = DB::table('user_gifts')->where('user_gifts.created_at', '>=', Carbon::now()->subDays(30))
                    ->join('gifts','user_gifts.gift_id','=','gifts.id')
                    ->select('chat_room_id',DB::raw('sum(gifts.gold_value * user_gifts.gift_count) as total'))
                    ->groupBy('chat_room_id')
                    ->orderBy('total','desc')
                    ->take(3)
                    ->get();


        $data = [
            "top_billionares" => StatisticUserResource::collection($arr_1),
            "top_senders" => StatisticUserResource::collection($arr_2) ,
            "top_rooms" => HighRoomResource::collection($arr_3) ,
        ];

        return $this->helper->sendResponse($data,'top three statistics');

    }


}