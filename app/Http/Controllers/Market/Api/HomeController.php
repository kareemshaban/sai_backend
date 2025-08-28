<?php

namespace App\Http\Controllers\Market\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Market\Api\BannerResource;
use App\Http\Resources\Market\Api\CategoryResource;
use App\Http\Resources\Market\Api\ProductCardResource;
use App\Models\Market\MarketBanner;
use App\Models\Market\MarketProduct;
use App\Models\Market\OrderProduct;
use App\Models\Market\ProductCategory;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    //

    public function __construct()
    {
        $authorizationHeader = request()->header('Authorization');

        if(isset($authorizationHeader)) {
            $this->middleware('auth:sanctum');
            $this->middleware('user.active');
        }
    }


    public function homePage()
    {
        //?banners
        //?categories
        //?top selling products

        $now = Carbon::now();
        $banners = MarketBanner::orderBy('sort_order')->whereDate('expired_at', ">=", $now)->get();
        $categories = ProductCategory::where('is_active',1)->orderBy('sort_order')->get();

        $mostSoldProducts = OrderProduct::select('product_id',DB::raw('count(*) as total'))
            ->groupBy('product_id')
            ->orderBy('total','desc')
            ->get();

        $products = MarketProduct::where('state','online')->whereHas('market',function($q){
            $q->where('statue','online');
        })
        ->whereIn('id',$mostSoldProducts->pluck('product_id'))
        ->OrWhere('id',63)
        ->take(10)->get();


        $home_data = [
            "banners" => BannerResource::collection($banners),
            "categories" => CategoryResource::collection($categories),
            "products" => ProductCardResource::collection($products),
        ];

        return parent::sendMarketResponse(true,"Home data", $home_data);
    }
}
