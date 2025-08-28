<?php

namespace App\Http\Controllers\Api;

use App\Events\PresenceChannelEvent;
use App\Http\Controllers\Controller;
use App\Models\PremiumCategory;
use App\Models\PremiumPrivileges;
use App\Http\Resources\PremiumCategoryResource;
use App\Http\Resources\PremiumPrivilegeResource;
use App\Http\Resources\ProductResource;
use App\Models\PremiumCategoryUser;
use App\Models\UserProduct;
use App\Models\User;
use Carbon\Carbon;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use App\Events\GeneralSendEvent;


class PremiumController extends Controller
{
    //
    protected HelperController $helper;

    public function __construct(HelperController $helper)
    {
        $this->helper = $helper;
    }

    public function premiumCategoryList()
    {
        $auth_user = Auth::user();

        $type = null;
        $is_expired = null;

        $pc = PremiumCategoryUser::where('user_id',$auth_user->id)
                            ->first();

        if($pc != null)
        {
            $type = $pc->type;
            $is_expired = $pc->is_expired;
        }

        $categories = PremiumCategory::where('is_active',1)
        ->orderBy('sort_order')
        ->get();

        $privileges = PremiumPrivileges::where('is_active',1)
        ->orderBy('sort_order')
        ->get();

        return $this->helper->sendResponse([
            "privileges"=>PremiumPrivilegeResource::collection($privileges),
            "data" => PremiumCategoryResource::collection($categories),
            "total_count"=>25,
            "type" => $type,
            "is_expierd" => $is_expired,
            "duration" => 2,
            "category_id" => $pc != null ? $pc->premium_category->id : null,
        ],'categories list');
        
    }

    public function activationPremiumCategory($category_id)
    {
        $auth_user = Auth::user();

        if($auth_user->chat_owner() != null){
            
            $category = PremiumCategory::find($category_id);
           

            if($category)
            {
                if($auth_user->gold_value >= $category->activation_price)
                {

                    $has_activation = PremiumCategoryUser::where('user_id',$auth_user->id)
                                    ->get();

                    foreach($has_activation as $h)
                    {
                        $h->delete();
                    }               

                    //active this premium level
                    $old_activation = PremiumCategoryUser::where('premium_category_id',$category->id)
                                                        ->where('user_id',$auth_user->id)
                                                        ->first();

                    //?add subscribe if do not have old subscribe
                    if(!$old_activation)
                    {
                        $activation = PremiumCategoryUser::create([
                            "premium_category_id" => $category->id,
                            "user_id" => $auth_user->id,
                            "type" => "activation",
                            "expired_at" => Carbon::now()->addMonths(2),
                        ]);

                        //?update gold value
                        $auth_user->decrement('gold_value',$category->activation_price);
                        broadcast(new PresenceChannelEvent(["gold_value" => $auth_user->gold_value],'user.'.$auth_user->id,"update.goldvalue"))->toOthers();

                        //set background
                        $user_product = null;
                        $product = null;

                        if($category->id == 1)
                        {
                            //24
                            $product = Product::find('24');

                            if($product){
                                $user_product = UserProduct::create([
                                    'product_id' => $product->id,
                                    'user_id' => $auth_user->id,
                                    'is_selected' => 1
                                ]);
                            }

                        }
                        else if($category->id == 2)
                        {
                            //25

                            $product = Product::find('25');
                            
                            if($product){
                                $user_product = UserProduct::create([
                                    'product_id' => $product->id,
                                    'user_id' => $auth_user->id,
                                    'is_selected' => 1
                                ]);
                            }
                        }
                        else if($category->id == 3)
                        {
                            //26

                            $product = Product::find('26');
                            
                            if($product){
                                $user_product = UserProduct::create([
                                    'product_id' => $product->id,
                                    'user_id' => $auth_user->id,
                                    'is_selected' => 1
                                ]);
                            }
                        }
                        else if($category->id == 4)
                        {
                        //27

                        $product = Product::find('27');
                            
                            if($product){
                                $user_product = UserProduct::create([
                                    'product_id' => $product->id,
                                    'user_id' => $auth_user->id,
                                    'is_selected' => 1
                                ]);
                            }
                        }
                        else{
                            //28
                            $product = Product::find('29');
                            
                            if($product){
                                $user_product = UserProduct::create([
                                    'product_id' => $product->id,
                                    'user_id' => $auth_user->id,
                                    'is_selected' => 1
                                ]);
                            }

                        }


                        if($user_product != null){
                                $products = UserProduct::where('user_id',$auth_user->id)->where('product_id','<>',$user_product->product_id)
                                ->whereHas('product',function($q) use($user_product){
                                        $q->where('market_category_id',$user_product->product->market_category->id);
                                })->get();

                                foreach($products as $p)
                                {
                                    $p->update([
                                    "is_selected" => 0
                                    ]);
                                }


                            if($product != null)
                            {
                                $data = [
                                    "user_id" =>  $auth_user->id,
                                    "refrence_id" => $auth_user->reference_id,
                                    "user_name" => $auth_user->name,
                                    "profile_img" => $auth_user->profile_img,
                                    "product_details" => new ProductResource($product),
                                    ];
                    
                    
                                    if( $user_product->product->market_category->id == '3' ){
                                        $chat_room = $auth_user->chat_owner();

                                        $chat_room->chatroom_setting->update([
                                            "background_id" => $product->id,
                                        ]); 

                                        if($chat_room != null){
                    
                                        broadcast(new GeneralSendEvent($data,'channel.'.$chat_room->id,"selected.background","presence"))->toOthers();

                                        }
                                    }
                            }

                        }

                        //set background

                    }
                    else{
                        return $this->helper->sendResponseWithSuccess(null,'Have old activation.',false);
                    }
                }
                else{
                    return $this->helper->sendResponseWithSuccess(null,'You have not enough gold.',false);
                }

            }
            else{
                return $this->helper->sendResponseWithSuccess(null,'Category not found',false);
            }

            return $this->helper->sendResponseWithSuccess(null,'successfully activation premium for this level.',true);

        }
        else{
            return $this->helper->sendResponseWithSuccess(null,'You must have room',false);
        }

    }


    public function renewalPremiumCategory($category_id)
    {
        $category = PremiumCategory::find($category_id);
        $auth_user = Auth::user();

        if($category)
        {
            //check premium subscribtion


                $old_activation = PremiumCategoryUser::where('premium_category_id',$category->id)
                        ->where('user_id',$auth_user->id)
                        ->where('is_expired',1)
                        ->first();

                //?add renewal if subscribe expiration and has enough golds
                if($old_activation)
                {

                    if($auth_user->gold_value >= $category->renewal_price){
                        $old_activation->update([
                            'type' => 'renewal',
                            'is_expired' => 0,
                            'expired_at' => Carbon::now()->addMonths(2),
                        ]);

                        //?update gold value
                        $auth_user->decrement('gold_value',$category->renewal_price);
                        broadcast(new PresenceChannelEvent(["gold_value" => $auth_user->gold_value],'user.'.$auth_user->id,"update.goldvalue"))->toOthers();
                    }
                    else{
                        return $this->helper->sendResponseWithSuccess(null,'You have not enough gold.',false);
                    }
                }
                else{
                    return $this->helper->sendResponseWithSuccess(null,'Have not old activation.',false);
                }

        }
        else{
            return $this->helper->sendResponseWithSuccess(null,'Category not found',false);
        }

        return $this->helper->sendResponseWithSuccess(null,'successfully activation premium for this level.',true);

    }

}
