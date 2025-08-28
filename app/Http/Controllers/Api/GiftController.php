<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Gift;
use App\Models\UserGift;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\PaginationResource;
use App\Http\Resources\GiftResource;
use App\Http\Resources\SenderGiftResource;
use App\Http\Resources\SenderGiftRoomResource;

use Illuminate\Http\Request;
class GiftController extends Controller
{
    //
    protected HelperController $helper;

    public function __construct(HelperController $helper)
    {
        $this->helper = $helper;
    }
    
    public function giftsList()
    {
        $gifts = Gift::where('gift_category_id','!=','2')->where('is_active',1)->get();
        return $this->helper->sendResponse(GiftResource::collection($gifts),'gifts list');
    }

    public function gift_records(){
        $user=Auth::user();
        $gifts = UserGift::where('from_id',$user->id)->paginate(10);
        
        if(count($gifts)>0){
        return $this->helper->sendResponseWithSuccess(["data" => SenderGiftResource::collection($gifts) ,"pagination" => new PaginationResource($gifts) ] ,"Gifts",true);        
        }
        else{
            return $this->helper->sendResponseWithSuccess(null ,"Gifts",true);        
  
        }
    }
    public function bounce_records(){
        $user=Auth::user();
        $gifts = UserGift::where('to_id',$user->id)->paginate(10);
        
        if(count($gifts)>0){
        return $this->helper->sendResponseWithSuccess(["data" => SenderGiftResource::collection($gifts) ,"pagination" => new PaginationResource($gifts) ] ,"Gifts",true);        
        }
        else{
            return $this->helper->sendResponseWithSuccess(null ,"Gifts",true);        
  
        }
    }


    // list gifts in rooms
    public function listGiftRoom($id)
    {
        $locale = app()->getLocale(); // ar أو en

        $userNameColumn = $locale == 'ar' ? 'users.name' : 'users.name';
        $gifts = UserGift::where('chat_room_id', $id)
        ->select(
            'from_id',
            'users.name',
            'users.profile_img as user_image',
            'users.reference_id',
            \DB::raw('SUM(user_gifts.gift_count) as gifts_count'),
            \DB::raw('SUM(user_gifts.gift_count * gifts.gold_value) as total_price')
        )
        ->join('gifts', 'user_gifts.gift_id', '=', 'gifts.id')
        ->join('users', 'user_gifts.from_id', '=', 'users.id')
        ->groupBy('from_id', 'users.name', 'users.profile_img','users.reference_id','users.gold_value')
        ->paginate(10);
        
        if ($gifts->count() > 0) {
            return $this->helper->sendResponseWithSuccess(["data" => SenderGiftRoomResource::collection($gifts) ,"pagination" => new PaginationResource($gifts) ] ,"Gifts",true);        

        } else {
            return $this->helper->sendResponseWithSuccess(null, "Gifts", true);
        }
    }
    

}