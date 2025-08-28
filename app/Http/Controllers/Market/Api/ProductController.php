<?php

namespace App\Http\Controllers\Market\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Market\Api\PaginationResource;
use App\Http\Resources\Market\Api\ProductCardResource;
use App\Http\Resources\Market\Api\ProductResource;
use App\Models\Market\Option;
use App\Models\Market\MarketProduct;
use App\Models\Market\ProductOption;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    //
    public function __construct()
    {
        $authorizationHeader = request()->header('Authorization');

        if (isset($authorizationHeader)) {
            $this->middleware('auth:sanctum');
            $this->middleware('user.active');
        }
    }

    public function getProductDetails($id)
    {
        $product = MarketProduct::where('id', $id)->first();

        if ($product) {
            if ($product->state == "offline") {
                return parent::sendMarketResponse(false,trans('api.product not available'), null, 422);
            }

            $product->increment('count_view');

            //?get related product
            $related_products = MarketProduct::where('state', 'online')
                ->where('id', '<>', $product->id)
                ->where('category_id', $product->category_id)
                ->take(6)
                ->get();

            //?get option quantities


            return parent::sendMarketResponse(true,"Product details", [
                "product" => ProductResource::make($product),
                "related_products" => ProductCardResource::collection($related_products),
            ]);
        } else {
            return parent::sendMarketResponse(false,trans('api.product not found'), null, 422);
        }
    }

    public function getSimilarProducts($id)
    {

        $page_count =  request()->has('page_count') ? request()->page_count : env('PAGES_COUNT');

        $product = MarketProduct::where('id', $id)->first();
        if ($product) {

            $similar_products = MarketProduct::where('state', 'online')->whereHas('market', function ($q) {
                $q->where('statue', 'online');
            })->where('id', '<>', $product->id)
                ->where('category_id', $product->category_id)->paginate($page_count);

            return parent::sendMarketResponse(true,"Product details", ["data" => ProductCardResource::collection($similar_products), "pagination" => new PaginationResource($similar_products)]);
        } else {
            return parent::sendMarketResponse(false,trans('api.product not found'), null, 422);
        }
    }

    public function getOptionsPrice(Request $request, $id)
    {
        $required_options = $request->required_options;
        $optional_options = $request->optional_options;

        //?required options
        $str_js = json_encode($required_options);
        $products_data = ProductOption::where('product_id', $id)->where(function ($query) use ($str_js) {
            $query->where('option_value_id', $str_js);
        })->first();

        //?optional options
        $optional_total_price = Option::where('type', 'checkbox')->whereIn('id', $optional_options)
            ->select(DB::raw("SUM(price) as total"));

        $optional_price = $optional_total_price->first()->total ?? 0;


        if ($products_data) {

            $quantity = $products_data->qnt;

            $result = [
                'product_id' => (int) $id,
                'quantity_option_id' => (int) $products_data->id,
                'required_price' => (float)round($products_data->buy_price, 2),
                'optional_price' => (float)round($optional_price, 2),
                'quantity' => (int) $quantity,
                'min_qnt' => (int)$products_data->min_order_qnt,
                'max_qnt' => (int)$products_data->max_order_qnt,
                'is_limit' => $products_data->limit,
            ];

            return parent::sendMarketResponse(true,"options details", $result);
        } else {
            return parent::sendMarketResponse(false,trans('api.option not found'), null, 422);
        }
    }
}
