<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MarketCategory;
use App\Models\Product;
use App\Models\UserProduct;
use App\Models\ChatRoom;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\MarketHomeResource;
use App\Http\Resources\ProductResource;
use App\Http\Resources\MarketCategoryResource;
use App\Events\GeneralSendEvent;
use App\Events\PresenceChannelEvent;

use Illuminate\Http\Request;

class MarketController extends Controller
{
    //
    protected HelperController $helper;

    public function __construct(HelperController $helper)
    {
        $this->helper = $helper;
    }
    
    public function marketHome()
    {
        $room_categories = MarketCategory::where('type','room')->where('is_active',1)->orderBy('sort_order','asc')->get();
        $user_categories = MarketCategory::where('type','user')->where('is_active',1)->orderBy('sort_order','asc')->get();
        $categories = [
           "room" => MarketCategoryResource::collection($room_categories),
           "user" => MarketCategoryResource::collection($user_categories)
        ];
        // $categories = [
        //     "user" => MarketCategoryResource::collection($user_categories)
        //  ];
        return $this->helper->sendResponse(new MarketHomeResource($categories),'market home');
    }
    
    public function getmarketProducts($category_id)
    {
        $type = request()->type;
        $category = MarketCategory::where('id',$category_id)->first();

        if($category){

            $products = Product::where('market_category_id',$category->id)->where('is_active',1);

            if($type != 0 || !(request()->has('type')) ){

                    if($category->id == '6' || $category->id == '5')
                    {
                        $products = $products->doesntHave('user_products');
                    }

                        if(request()->has('subcategory')){

                            $subcategory_id = request('subcategory');
                            $products = $products->where('market_sub_category_id',$subcategory_id);
                        }

                        if(request()->has('pattern'))
                        {
                            $pattern_id = request('pattern');
                            $products = $products->where('market_sub_category_model_id',$pattern_id);
                        }

                    $products = $products->get();


                    $themse = ProductResource::collection($products);
                    return $this->helper->sendResponse($themse,'products list');


                //return $this->helper->sendResponseWithSuccess(null,"category not found",false);
            }
            else{
                    //my products type = 0

                    $products = $products->whereHas('user_products',function($query){
                        $query->where('user_id','=',Auth::user()->id);
                    });

                    if($category->id == '6' || $category->id == '5')
                    {
                        $product = $products->latest()->first();
                        $data = $product ?  array(new ProductResource($product)) : [];
                    }
                    else{
                        $products = $products->get();
                        $data = ProductResource::collection($products);
                    }

                    return $this->helper->sendResponse($data,'products list');
            }
        }
        else{
            return $this->helper->sendResponseWithSuccess(null,"category not found",false);
        }
    }
    
    public function buyProduct(Request $request)
    {
        $auth_user = Auth::user();

        $product_id = $request->product_id;

        $product = Product::find($product_id);

        $chat_room = $auth_user->chat_owner() ?? null;

        if($product)
        {
            if($product->market_category_id == '5' || $product->market_category_id == '6')
            {
                if( $product->user_products->count() > 0 )
                {
                    return $this->helper->sendResponseWithSuccess(null,trans('api.cannot_buy_product'),false);
                }
            }


            if($product->market_category->type == "room")
            {
                if($auth_user->chat_owner() != null)
                {
                    //buy room product
                    //background,room_id,room_lock
                    if( $auth_user->gold_value >=  $product->gold_price ){

                        $user_product = UserProduct::create([
                           'product_id' => $product->id,
                           'user_id' => $auth_user->id,
                        ]);

                        if( $user_product->product->market_category->id == '5' ){

                                 //send event
                                $data = [
                                    "user_id" =>  $auth_user->id,
                                    "refrence_id" => $auth_user->reference_id,
                                    "user_name" => $auth_user->name,
                                    "profile_img" => $auth_user->profile_img,
                                    "product_details" => new ProductResource($product),
                                ];


                            $user_product->update([
                                "is_selected" => 1,
                            ]);



                            $chat_room->update([
                                "reference_id" => $product->product_id,
                            ]);

                            broadcast(new GeneralSendEvent($data,'channel.'.$chat_room->id,"selected.room.id","presence"))->toOthers();

                        }

                       //send event

                        //update gold value
                        $auth_user->decrement('gold_value',$product->gold_price);

                        //broadcast(new GeneralSendEvent($data,'user.'.$auth_user->id,"buy.products"))->toOthers();

                         broadcast(new PresenceChannelEvent([ "gold_value" => $auth_user->gold_value ],'user.'.$auth_user->id,"update.goldvalue"))->toOthers();

                        return $this->helper->sendResponseWithSuccess(new ProductResource($product),trans('api.successfully_buy_product'),true);
                    }
                    else{
                        return $this->helper->sendResponseWithSuccess(null,trans('api.cannot_buy_product'),false);
                    }

                }
                else{
                    return $this->helper->sendResponseWithSuccess(null,trans('api.no_room'),false);
                }
            }
            else{
                //buy user product
                //user_id
                if( $auth_user->gold_value >=  $product->gold_price ){

                        $user_product = UserProduct::create([
                            'product_id' => $product->id,
                            'user_id' => $auth_user->id,
                        ]);

                        if( $user_product->product->market_category->id == '6' )
                        {
                                 //send event
                                $data = [
                                    "user_id" =>  $auth_user->id,
                                    "refrence_id" => $auth_user->reference_id,
                                    "user_name" => $auth_user->name,
                                    "profile_img" => $auth_user->profile_img,
                                    "product_details" => new ProductResource($product),
                                ];

                            $user_product->update([
                                "is_selected" => 1,
                            ]);

                            //?update user id 
                            $auth_user->update([
                                "reference_id" => $product->product_id,
                            ]);

                            //?update chatroom id
                            if($chat_room != null)
                            {
                                $chat_room->update([
                                    "reference_id" => $product->product_id,
                                ]);

                                broadcast(new GeneralSendEvent($data,'channel.'.$chat_room->id,"selected.user.id","presence"))->toOthers();
                            }
                        }

                       //send event
                       //update gold value
                        $auth_user->decrement('gold_value',$product->gold_price);

                        //broadcast(new GeneralSendEvent($data,'user.'.$auth_user->id,"buy.products"))->toOthers();
                        broadcast(new PresenceChannelEvent([ "gold_value" => $auth_user->gold_value ],'user.'.$auth_user->id,"update.goldvalue"))->toOthers();

                        return $this->helper->sendResponseWithSuccess(new ProductResource($product),trans(trans('api.successfully_buy_product')),true);
                    }
                    else{
                        return $this->helper->sendResponseWithSuccess(null,trans('api.not_have_enough_golds'),false);
                    }
            }
        }
        else{
              return $this->helper->sendResponseWithSuccess(null,"product not found",false);
        }

    }

    public function selectedbuyProduct($product_id)
    {
        $product = Product::find($product_id);
        $auth_user = Auth::user();

        $chat_room = $auth_user->chat_owner();

        if($product)
        {
            $user_product = UserProduct::where('product_id',$product->id)
                                    ->where('user_id',$auth_user->id)
                                    ->first();

            if($user_product){

                $user_product->update([
                    "is_selected" => 1
                ]);

                if( $user_product->product->market_category->id == '3' )
                {

                    $chat_room->chatroom_setting->update([
                        "background_id" => $product->id,
                    ]);

                }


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


                //send event
                $data = [
                   "user_id" =>  $auth_user->id,
                   "refrence_id" => $auth_user->reference_id,
                   "user_name" => $auth_user->name,
                   "profile_img" => $auth_user->profile_img,
                   "product_details" => new ProductResource($product),
                ];


                if( $user_product->product->market_category->id == '3' ){

                    broadcast(new GeneralSendEvent($data,'channel.'.$chat_room->id,"selected.background","presence"))->toOthers();
                }

                return $this->helper->sendResponseWithSuccess(null,"product successfully selected",true);

            }
            else{
               return $this->helper->sendResponseWithSuccess(null,"product not found",false);
            }

        }
        else{
            return $this->helper->sendResponseWithSuccess(null,"product not found",false);
        }
    }
    
    //get sub for background
    public function getSubcategories()
    {
        $room_categories = MarketCategory::where('id',3)
                                        ->where('type','room')
                                        ->where('is_active',1)
                                        ->first(); 
                                        //MarketCategoryResource
        return $this->helper->sendResponse(new MarketCategoryResource($room_categories),'background subcategories');                                
    }
    
}