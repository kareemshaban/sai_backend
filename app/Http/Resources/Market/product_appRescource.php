<?php

namespace App\Http\Resources\Market;


use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Market\image_productapp as MarketImage_productapp;
use App\Http\Resources\Market\optionappCollection as MarketOptionappCollection;
use App\Models\Market\Category;
use App\Models\Market\FavoriteProduct;
use App\Models\Market\Market;
use App\Models\Market\MarketProduct;
use App\Models\Market\Option;
use App\Models\Market\Order;
use App\Models\Market\OrderProduct;
use App\Models\Market\ProductImage;
use App\Models\Market\ProductReview;
use Illuminate\Support\Facades\Auth;


class product_appRescource extends JsonResource
{

    public $is_user_buy = false;
    public function found_favourite($id)
    {

        $check = [
            'is_favourite' => false,
            'is_rate' => false
        ];
        //var_dump($check);


        $user_id = 0;
        $sold = false;

        if (Auth::user()){
            $user = Auth::user();
            $user_id = Auth::user()->id;
        }


        if ($user_id != 0) {


            $favorite = FavoriteProduct::where('user_id', $user_id)
                ->where('product_id', $id)
                ->first();
            //check if car rate or not
            $orders = Order::where('user_id', $user->id)->pluck('id')->all();
            $orders_item = OrderProduct::wherein('order_id', $orders)->where('product_id', $id)->count();
            if ($orders_item > 0) {
                $check['is_rate'] = true;
            }
            if ($favorite) {
                $check['is_favourite'] = true;
            }
        }

        return $check;
    }

    public function toArray($request)
    {
        $market = Market::where('slug', $request->slug)->first();
        $tax_product = 0;
        $brand_name = null;
        $brand_logo = null;
        if ($this->brand) {
            $brand_name = $this->brand->name;
            if ($this->brand->image) {
                $brand_logo = $this->brand->image_path;
            }
        }
        $check = array();
        $discount = 0;
        $is_offer = 0;
        $price = $this->sale_price;

        $options = Option::where('product_id', $this->id)->get();

        //rescource option
        $options = new MarketOptionappCollection($options);

        //get image
        $images = ProductImage::where('product_id', $this->id)->get();
        $images = new MarketImage_productapp($images);



        //relation product
        if ($market->id == 0)
            $products = MarketProduct::where('state', 'online')->orderby('count_sold', 'desc')
                //->where('market_id',$market->id)
                ->wherenot('id', $this->id)
                ->where('category_id', $this->category_id)->limit(4)->get();
        else
            $products = MarketProduct::where('state', 'online')->orderby('count_sold', 'desc')
                ->where('market_id', $this->market_id)
                ->wherenot('id', $this->id)
                ->where('category_id', $this->category_id)->limit(4)->get();
        if (count($products) == 0) {
            $section_id = $this->category->section_id;
            $categories_id = Category::where('section_id', $section_id)->pluck('id')->all();
            $products = MarketProduct::where('state', 'online')->orderby('count_sold', 'desc')
                ->where('market_id', $this->market_id)
                ->wherenot('id', $this->id)
                ->wherein('category_id', $categories_id)->limit(4)->get();
        }

        $products = [];


        //rate
        $rate = ProductReview::where('product_id', $this->id)
            ->sum('rate');
        $rate = round($rate, 0);
        //count rate product
        $count = ProductReview::where('product_id', $this->id)
            ->count('user_id');
        if ($count > 0) {
            $rate = $rate / $count;
        }


        $order_product = OrderProduct::where('product_id', $this->id)
            ->pluck('order_id')->all();
        $count_sold = order::wherein('id', $order_product)
            ->where('payment', 1)->count();


        $islimited = 0;

        if ($this->lim_qnt == 1) {
            $islimited = 1;
        }

        if ($market->id == 0) {
            $product = MarketProduct::find($this->id);
            //tax
        }
        $is_option = 0;
        $select_option = Option::where('product_id', $this->id)->where('type', 'select')->count();
        if ($select_option > 0) {
            $is_option = 1;
        }

           // 'sale_price' => (float) round($offer_price, 2),
           //'offer_end' => $offer_end

        return [
            'id' => $this->id,
            'quantity' => (int)$this->quantity,
            'min_qnt' => $this->min_order_qnt,
            'max_qnt' => $this->max_order_qnt,
            'category_name' => $this->category->name,
            'buy_price' => (float)round($price, 2),
            'discount' => (float)$discount,
            'note' => $this->note,
            'is_offer' => $is_offer,
            'name' => $this->name,
            'description' => $this->description,
            'is_favorit' => $check["is_favourite"],
            'count_view' => (int)$this->count_view,
            'is_rate' => $check["is_rate"],
            'rate' => (int)$rate,
            'count_rate' => $count,
            'count_sold' => $count_sold,
            'tax' => 0,
            'is_limit' => $islimited,
            'is_option' => $is_option,
            'unit' => $this->market->unit->short,
            'brand_name' => $brand_name,
            'brand_logo' => $brand_logo,
            'options' => $options,
            'images' => $images,
            'similar_products' => $products,
        ];
    }
}
