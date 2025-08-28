<?php

namespace App\Http\Controllers\Market\Api;

use App\Http\Controllers\Controller;

use App\Http\Resources\Market\Api\MarketCategoryCardResource;
use App\Http\Resources\Market\Api\OptionResource;
use App\Http\Resources\Market\Api\PaginationResource;
use App\Http\Resources\Market\Api\ProductCardResource;
use App\Models\Market\Market;
use App\Models\Market\Option;
use App\Models\Market\MarketProduct;
use App\Models\Market\ProductCategory;
use App\Models\Market\ProductOption;
use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;

class MarketController extends Controller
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

    //?market page details
    // public function getMarketDetails(Request $request,$market_id)
    // {
    //     $market = Market::find($market_id);


    //     if ($market) {

    //         $market->increment('count_view');
    //         return parent::sendResponse("market not found", MarketResource::make($market));
    //     } else {
    //         return parent::sendResponse("market not found", null, 422);
    //     }
    // }

    //?get market products
    public function getMarketProducts(Request $request)
    {
        $page_count = request()->has('page_count') ? request()->page_count : env('PAGES_COUNT');

        $market = Market::where("slug","sai-market")->first();
        $product_sorts = [];

        if ($market) {

            $products = MarketProduct::where('state', 'online')->where('market_id', $market->id);


                 //?filter by ctegory id
                if ($request->category_id != null) {
                    $products = $products->where('category_id', $request->category_id);
                }

                //?filter result by search term
                if ($request->has('term')) {
                    $term =  preg_replace("/[^\x{0600}-\x{06FF}a-zA-Z0-9_.-]/u", " ",  $request->term);
                    $products = $products->where(function($query) use($term){
                        $query->where(DB::raw('LOWER(REPLACE(json_extract(`name`, "$.en")," ",""))'), 'like', '%' . str_replace(' ', '', strtolower($term)) . '%')
                        ->Orwhere(DB::raw('REPLACE(json_extract(`name`, "$.ar")," ","")'), 'like', '%' . $term . '%');
                    });
                }

            //?filter parameters

            //?sort by parameters
            if ($request->from_price != null && $request->to_price != null) {
                $from_price = $request->from_price;
                $to_price = $request->to_price;

                $products = $products->whereHas('product_options', function ($query) use ($from_price, $to_price) {
                    $query->whereBetween('buy_price', [$from_price, $to_price]);
                })->orWhereBetween('buy_price', [$from_price, $to_price]);
            }


            //?filter by options
            if ($request->options != null) {
                if (count($request->options) > 0) {
                    $values_option = [];

                    $options = $request->options;
                    foreach ($options as $option) {
                        $values = [
                            "id" => $option['id'],
                            "value" => $option['value'],
                        ];
                        array_push($values_option, $values);
                    }

                    $products = $products->whereHas('product_options', function ($q) use ($values_option) {
                        foreach ($values_option as $key) {
                            $q->whereJsonContains('option_value_id', [$key["id"] => $key["value"]]);
                        }
                    });
                }
            }

            if ($request->sort_type != null) {

                $sort_type = $request->sort_type;
                $prod_arr = $products->pluck('id');


                if ($sort_type == "most_price") {

                    $sorts_1 = ProductOption::whereIn('product_id',$prod_arr)
                    ->pluck('product_id','buy_price')->toArray();

                    $sorts_2 =  MarketProduct::whereIn('id',$prod_arr)->whereNOtNull('buy_price')
                    ->where('buy_price','<>',0)
                    ->pluck('id','buy_price')->toArray();

                    $arr =   $sorts_1 + $sorts_2;

                    $product_sorts = collect($arr)->sortKeys(SORT_REGULAR,true)->values();

                } else if ($sort_type == "less_price") {

                    $sorts_1 = ProductOption::whereIn('product_id',$prod_arr)
                    ->pluck('product_id','buy_price')->toArray();

                    $sorts_2 =  MarketProduct::whereIn('id',$prod_arr)->whereNOtNull('buy_price')
                    ->where('buy_price','<>',0)
                    ->pluck('id','buy_price')->toArray();

                    $arr =   $sorts_1 + $sorts_2;
                    $product_sorts = collect($arr)->sortKeys(SORT_REGULAR)->values();

                } else if ($sort_type == "latest") {
                    $product_sorts = $products->orderBy('created_at','desc')->pluck('id');
                } else if ($sort_type == "oldest") {
                    $product_sorts = $products->orderBy('created_at','asc')->pluck('id');
                } else {
                    //?most reviews
                    $product_sorts = $products->orderBy('review_avg','desc')->pluck('id');
                }
            } else {

                $product_sorts = $products->orderBy('created_at', 'desc')->pluck('id');
            }

            $sortedIds = implode(',', $product_sorts->toArray());

            $data = count($product_sorts) > 0 ?
            $products->whereIn('market_products.id',$product_sorts)
            ->orderByRaw("FIELD(id, {$sortedIds})")
            ->paginate($page_count) :  $products->paginate($page_count);


            return parent::sendMarketResponse(
                true,
                "market products",
                ["data" => ProductCardResource::collection($data), "pagination" => new PaginationResource($data)]
            );
        } else {
            return parent::sendMarketResponse(true,"market not found", null, 422);
        }
    }

    //?get filters page
    public function filtersProductPage()
    {
        //?categories
        //?required options
        $market = Market::where("slug","sai-market")->first();

        if ($market) {

            //?market categories
            $categories = ProductCategory::where('is_active',1)->orderBy('sort_order')->get();

            //?get options of products for this market
            $select_options = Option::where('type', 'select')->get();

            return parent::sendMarketResponse(true,"filters data", [
                "categories" => ProductCardResource::collection($categories),
                "options" => OptionResource::collection($select_options)
            ]);
        } else {
            return parent::sendMarketResponse(false,"market not found", null, 422);
        }
    }
}
