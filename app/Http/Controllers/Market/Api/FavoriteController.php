<?php

namespace App\Http\Controllers\Market\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Market\Api\MarketCardResource;
use App\Http\Resources\Market\Api\PaginationResource;
use App\Http\Resources\Market\Api\ProductCardResource;
use App\Models\Market\FavoriteMarket;
use App\Models\Market\FavoriteProduct;
use App\Models\Market\Market;
use App\Models\Market\MarketProduct;
use Illuminate\Support\Facades\Auth;


class FavoriteController extends Controller
{
    //
    public function addProductToFavorite($id)
    {
        $product = MarketProduct::where('id', $id)->first();

        if ($product) {

            $favorite_product =  FavoriteProduct::where('user_id', Auth::user()->id)
                ->where('product_id', $product->id)
                ->first();

            if (!$favorite_product) {

                $favorite_product = new FavoriteProduct();
                $favorite_product->product_id = $product->id;
                $favorite_product->user_id = Auth::user()->id;
                $favorite_product->save();
                return parent::sendMarketResponse(true,trans('api.successfully add product to favorite'),null);
            }else{
                $favorite_product->delete();
                return parent::sendMarketResponse(true,trans('api.successfully remove product to favorite'),null);
            }

        } else {
            return parent::sendMarketResponse(false,trans('api.product not found'), null, 422);
        }
    }

    public function getMyFavorites($type)
    {
        $page_count = request()->has('page_count') ? request()->page_count : env('PAGES_COUNT');

        if($type == "products")
        {
            $favorite_ids =  FavoriteProduct::where('user_id', Auth::user()->id)
            ->get()->pluck('product_id');

            $data = MarketProduct::whereIn('id',$favorite_ids)->orderBy('created_at','desc')->paginate($page_count);

            return parent::sendMarketResponse(true,trans('api.successfully remove market to favorite'),["data" => ProductCardResource::collection($data), "pagination" => new PaginationResource($data)]);
        }
    }
}
