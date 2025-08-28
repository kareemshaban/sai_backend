<?php

namespace App\Http\Controllers\Market\Api;

use App\Events\PresenceChannelEvent;
use App\Http\Controllers\Api\HelperController;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\CouponRequest;
use App\Http\Requests\Api\OrderRequest;
use App\Http\Resources\Market\Api\OrderCardResource;
use App\Http\Resources\Market\Api\OrderResource;
use App\Http\Resources\Market\Api\PaginationResource;
use App\Jobs\SendOrderNotification;
use App\Models\Country;
use App\Models\Market\Address;
use App\Models\Market\Area;
use App\Models\Market\DeliveryArea;
use App\Models\Market\Market;
use App\Models\Market\MarketCoupons;
use App\Models\Market\Option;
use App\Models\Market\Order;
use App\Models\Market\OrderProduct;
use App\Models\Market\MarketProduct;
use App\Models\Market\ProductOption;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{

    protected HelperController $helper;

    public function __construct(HelperController $helper)
    {
        $this->helper = $helper;
    }

    public function error_message($errors)
    {
        $messages = [];

        foreach ($errors->all() as $error)
            $messages[] = $error;

        return $message = implode("\n", $messages);
    }

    public function currentOrders()
    {
        $page_count =  request()->has('page_count') ? request()->page_count : env('PAGES_COUNT');

        $user = Auth::user();

        $orders = Order::where('user_id', $user->id)
            ->wherenot('status', 'delivered')
            ->wherenot('status', 'canceled')
            ->orderby('id', 'desc')
            ->paginate($page_count);


        return parent::sendMarketResponse(true,"current orders", ["data" => OrderCardResource::collection($orders), "pagination" => new PaginationResource($orders)]);
    }

    public function previousOrders()
    {
        $page_count =  request()->has('page_count') ? request()->page_count : env('PAGES_COUNT');

        $user = Auth::user();

        $orders = Order::where('user_id', $user->id)
            ->wherenot('status', 'new_order')
            ->wherenot('status', 'under_preparation')
            ->wherenot('status', 'in_delivery')
            ->wherenot('status', 'ready_for_dispatch')
            ->orderby('id', 'desc')
            ->paginate($page_count);

        return parent::sendMarketResponse(true,"previous orders", ["data" => OrderCardResource::collection($orders), "pagination" => new PaginationResource($orders)]);
    }

    public function getOrders(){
        
        $page_count =  request()->has('page_count') ? request()->page_count : env('PAGES_COUNT');

        $user = Auth::user();

        $orders = Order::where('user_id', $user->id)
            ->orderby('id', 'desc')
            ->paginate($page_count);

        return parent::sendMarketResponse(true,"previous orders", ["data" => OrderCardResource::collection($orders), "pagination" => new PaginationResource($orders)]);
    }

    //show order
    public function showOrder($id)
    {
        $user = Auth::user();
        $order = Order::where('id', $id)->where('user_id', $user->id)->first();

        if ($order) {

            return parent::sendMarketResponse(true,"order details", OrderResource::make($order));
        } else {
            return parent::sendMarketResponse(false,trans('api.order not found'), null, 422);
        }
    }


    public function cancelOrder($id)
    {
        $user = Auth::user();
        $order = order::where('id', $id)->where('user_id', $user->id)->first();
        if ($order) {

            if ($order->status == 'new_order') {

                $order->status = 'canceled';
                $order->save();

                //!!send change order statue notification to market dashboard


                $items = OrderProduct::where('order_id', $id)->get();
                foreach ($items as $item) {
                    $product = MarketProduct::find($item->product_id);


                    if ($item->product_quantite_id && $item->product_quantite_id != 0) {
                        $product_qnt = ProductOption::find($item->product_quantite_id);

                        if ($product_qnt) {
                            if ($product_qnt->qnt != -1) {
                                $product_qnt->qnt = ($product_qnt->qnt) + $item->quantity;
                            }
                            $product_qnt->save();
                        }
                    } else {
                        if ($product) {
                            if ($product->quantity != -1) {
                                $product->quantity = $product->quantity + $item->quantity;
                            }
                            $product->save();
                        }
                    }
                }

                //!!notify market admins with new order
                $auth_user = Auth::user();
                //?update gold value for user
                $auth_user->increment('gold_value',$order->total_cost);
                broadcast(new PresenceChannelEvent([ "gold_value" => $auth_user->gold_value ],'user.'.$auth_user->id,"update.goldvalue"))->toOthers();

                return parent::sendMarketResponse(true,trans('api.cancaled order succefully'), null);
            } else {
                return parent::sendMarketResponse(false,trans('api.cancaled order failed'), null, 422);
            }
        } else {
            return parent::sendMarketResponse(false,trans('api.order not found'), null, 422);
        }
    }

    //store order
    public function store(OrderRequest $request)
    {
        $market = Market::where('slug', "sai-market")->first();
        $auth_user = Auth::user();

        if ($market->isOpenNow()) {

            if ($request->delivery_type == 'to_address' && $request->address_id == null) {

                return parent::sendMarketResponse(false,trans('api.address required'), null, 422);
            } else {
                if ($request->address_id != null) {

                    $address = Address::find($request->address_id);

                    $check_delivery =  Country::where('id',$address->country_id)->where('is_active_market',1)->first();

                    if (!$check_delivery) {
                        return parent::sendMarketResponse(false,trans('api.no delivery for this country'), null, 422);
                    }
                }
            }

            //store order
            DB::beginTransaction();

            try {
                $user = Auth::user();
                //check product qnt
                $check = $this->check_all_item_card($market->id,$request->products);


                if ($check == 1) {
                    $order = new Order();
                    $order = $this->add_order($user, $order, $request, $market->id);

                    //add products to orders
                    if ($request->products) {
                        foreach ($request->products as $item) {
                            $item_order = new OrderProduct();
                            //check market product

                            $product = MarketProduct::find($item['product_id']);
                            //check product
                            if ($product) {

                                $item_order->order_id = $order->id;

                                //check if market dreamwd to order product from other market
                                $this->add_item($item_order, $item);
                            }
                        }
                    }

                    DB::commit();

                    //!!notify market admins with new order
                    if($order != null){
                        dispatch(new SendOrderNotification($order,$this->helper));

                        //?update gold value for user
                        $auth_user->decrement('gold_value',$order->total_cost);
                        broadcast(new PresenceChannelEvent([ "gold_value" => $auth_user->gold_value ],'user.'.$auth_user->id,"update.goldvalue"))->toOthers();
                    }


                    return parent::sendMarketResponse(true,trans('api.send your order successfully'), ['order_id' => $order->id]);
                } else {

                    return parent::sendMarketResponse(false,trans('api.faild to send order'), null, 422);
                }
            } catch (\Exception $e) {
                DB::rollBack();
                return parent::sendMarketResponse(false,trans('api.faild to send order'), null, 422);
            }
        } else {
            return parent::sendMarketResponse(false,trans('dashboard.market is not open now'), null, 422);
        }
    }

    //add order

    //add new order
    public function add_order($user, $order, Request $request, $market_id)
    {
        $market = Market::find($market_id);
        $address = null;
        if ($request->delivery_type == 'to_address') {
            $address = Address::find($request->address_id);
        }

        $delivery_cost = 0;
        $discount = 0;
        $days = null;
        $coupon = MarketCoupons::find($request->discount_id);

        //check total price
        if ($coupon) {
            $discount = $coupon->percent;
        }
        if ($address) {

            $region = Area::find($address->area_id);

            $check_delivery = Country::where('id',$address->country_id)->where('is_active_market',1)->first();

            if ($check_delivery) {
                //type of delivery cost
                //;
                $delivery_cost = $check_delivery->price ?? 0;
                //$this->cost_delivery_order($address,$market);
            } else {

                return parent::sendMarketResponse(false,trans('api.no delivery for this country'), null, 422);
            }
        }
        //create order
        //check total price
        $check_price = $this->check_total_price($discount, $request->total_price, $request->part_price, $delivery_cost);

        if ($check_price == 1) {

            $order->user_id = $user->id;
            $order->coupon_id = $request->discount_id;
            $order->delivery_type = $request->delivery_type;
            $order->total_cost = $request->total_price;
            $order->part_price = $request->part_price;
            $order->delivery_cost = $delivery_cost;
            $order->discount = $discount;
            $order->note = $request->note;
            $order->address_id = $request->address_id;

            if ($address) {

                $order->order_address = [
                    'en'=>[ "id" => (int) $address->id,
                    "full_name" => $address->full_name,
                    "country" => $address->country != null ? [
                        "id" => (int) $address->country->id,
                        "name" => $address->country->name,
                    ] :  [],
                    "street" => $address->street,
                    "street_mark" => $address->street_mark,
                    "phone" => $address->phone,
                    "optional_phone" => $address->optional_phone,
                    "is_default" => $address->is_default,],
                    'ar'=>[ "id" => (int) $address->id,
                    "full_name" => $address->full_name,
                    "country" => $address->country != null ? [
                        "id" => (int) $address->country->id,
                        "name" => $address->country->name,
                    ] :  [],
                    "street" => $address->street,
                    "street_mark" => $address->street_mark,
                    "phone" => $address->phone,
                    "optional_phone" => $address->optional_phone,
                    "is_default" => $address->is_default,]
                ];
                

                $order->lang = $address->longitude;
                $order->lat = $address->latitude;
            } else
                $order->order_address = '';
            // $order->street =$request->street;
            $order->lang = $request->long;
            $order->lat = $request->lat;
            $order->market_id = $market_id;
            $order->phone = $user->phone;


            $order->save();

            return $order;
        } else
            return null;
    }

    //?part price is price withoute discount and delivery
    public function check_total_price($discount, $total, $part, $delivery)
    {
        $part = $part - ($part * ($discount / 100)) + $delivery;
        // echo $tax;
        if ($part == $total) {
            return 1;
        } else {
            return 0;
        }
    }

    //check item in check out
    public function check_all_item_card($market_id,$products)
    {
            $i = 1;
            $response = array();
            $check_item = 0;
            $market = Market::find($market_id);
            foreach ($products as $item) {
                $checks = $this->check_one_item_cart($item, $i);
                if ($checks['check'] == true) {

                    $i++;
                    $check_item = 1;
                } else {
                    $check_item = 0;

                    break;
                }
            }
            return $check_item;

    }

    //check item cart vailed or not
    public function check_one_item_cart($item, $i)
    {

        //vailtedtior input
        $total_price = 0;
        $new_total_price = 0;
        $product_quantitie = null;
        $check_price = 0; {
            $product = MarketProduct::find($item['product_id']);
            $discount = 0;
            $discount_option = 0;

            if ($product)
                if ($item['quantity_option_id'] != 0) {
                    $product_quantitie = ProductOption::find($item['quantity_option_id']);
                    if ($product_quantitie) {
                        ////
                        {
                            //enough product

                            //check price
                            $total_price = $product_quantitie->buy_price;
                            // if ($product_quantitie->offer_price > 0)
                            //     $total_price = $product_quantitie->offer_price;
                            if (isset($item['option_check']))
                                $check_price = Option::wherein('id', $item['option_check'])->sum('price');

                            //get total price of quentity
                            $new_total_price += $check_price;
                            $new_total_price *= $item['quantity'];
                            $total_price += $check_price;
                            $total_price *= $item['quantity'];
                            //check if total price same

                            if (round($total_price, 2) == round($item['total_price'], 2)) {

                                //true price and quentity
                                //check  qnt

                                if (($product_quantitie->qnt) >= $item['quantity'] || $product_quantitie->qnt == -1) {
                                    return
                                        [
                                            'check' => true,
                                        ];
                                } else {
                                    //not enogh product
                                    return [
                                        'message' => __('market.product_notenogh'),
                                        'index' => $i,
                                        'name' => $product->name,
                                        'check' => false


                                    ];
                                }
                            } else {
                                //error in price
                                return [
                                    'message' => __('message.totalprice_error'),
                                    'index' => $i,
                                    'name' => $product->name,
                                    'check' => false

                                ];
                            }
                        }

                        ////
                    } else {
                        return [
                            'message' => __('message.product_notfound'),
                            'check' => false,

                        ];
                    }
                } else {
                    //check quentity
                    {
                        //product not have option
                        $total_price = $product->buy_price;

                        if ($product->sale_price > 0)

                            $total_price = $product->sale_price;

                        //checkbox price add
                        if (isset($item['option_check']))
                            $check_price = Option::wherein('id', $item['option_check'])->sum('price');

                        $total_price += $check_price;
                        $total_price *= $item['quantity'];

                        //check if total price same
                        if (round($total_price, 2) == round($item['total_price'], 2)) {
                            //true price and quentity

                            if ($product->quantity >= $item['quantity'] || $product->quantity == -1) {
                                return ['check' => true,];
                            } else {
                                return [
                                    'message' => __('message.product_notenogh'),
                                    'index' => $i,
                                    'name' => $product->name,
                                    'check' => false

                                ];
                            }
                        } else {
                            //error in price


                            return [
                                'message' => __('message.totalprice_error'),
                                'index' => $i,
                                'check' => false

                            ];
                        }
                    }
                }
            //product_notfound
            else {
                return [
                    'message' => __('message.product_notfound'),
                    'index' => $i,
                    'name' => '',
                    'check' => false

                ];
            }
        }
        //end function
    }


    //add item to order
    public function add_item($item, $request_item)
    {
        $product = MarketProduct::find($request_item['product_id']);
        $product_option = ProductOption::find($request_item['quantity_option_id']);
        if ($product_option) {
            if ($product_option->qnt > 0)
                $product_option->qnt = $product_option->qnt - $request_item['quantity'];
            $product_option->save();
        } else {
            if ($product->quantity > 0)
                $product->quantity = $product->quantity - $request_item['quantity'];
        }
        $product->count_sold = $request_item['quantity'] + $product->count_sold;
        $product->save();

        $item->product_id = $request_item['product_id'];
        $item->quantity = $request_item['quantity'];
        if (isset($request_item['option_check']))
            $item->order_details = $request_item['option_check'];
        else
            $item->order_details = [];
        $item->product_quantite_id = $request_item['quantity_option_id'];
        $item->product_price = $request_item['total_price'] / $request_item['quantity'];
        $item->save();
    }

    //use copouncode
    public function applyCoupon(CouponRequest $request)
    {
        $coupon_code = MarketCoupons::where("code", $request->code)
            ->where('expired_at', '>=', Carbon::now()->toDateString())
            ->first();

        if ($coupon_code) {

            return parent::sendMarketResponse(true,trans('api.set coupon successfully'), [
                'discount' => (int)$coupon_code->percent,
                'discount_id' => $coupon_code->id,
            ]);
            
        } else {
            return parent::sendMarketResponse(false,trans('api.coupon not found'), null, 422);
        }
    }

    //calcaute price
    public function delivery_price($id){
        $address = Address::find($id);
        if($address){
                    $check_delivery =  Country::where('id',$address->country_id)->where('is_active_market',1)->first();

                    if (!$check_delivery) {
                        return parent::sendMarketResponse(false,trans('api.no delivery for this country'), null, 422);
                    }
                    $delivery_cost = $check_delivery->price ?? 0;
                    return parent::sendMarketResponse(true,'', ['cost'=>$delivery_cost], 200);

                }

                else
                return parent::sendMarketResponse(false,trans('api.no delivery for this country'), null, 422);


               
  
            }
}
