<?php

namespace App\Http\Controllers\Market\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\ReviewRequest;
use App\Http\Resources\Market\Api\ReviewResource;
use App\Models\Market\Market;
use App\Models\Market\MarketReview;
use App\Models\Market\MarketProduct;
use App\Models\Market\ProductReview;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    //?product review
    public function addProductReview(ReviewRequest $request, $id)
    {
        $product = MarketProduct::where('id', $id)->first();
        if ($product) {

            $product_review = ProductReview::where('user_id', Auth::user()->id)
                ->where('product_id', $product->id)
                ->first();

            if (!$product_review) {

                $product_review = new ProductReview();
                $product_review->review_val = $request->review_val;
                $product_review->product_id = $product->id;
                $product_review->user_id = Auth::user()->id;
                $product_review->note = $request->note;
                $product_review->save();

                //?review_avg
                $product->update([
                    "review_avg" => $product->avgRating(),
                ]);
            }

            return parent::sendMarketResponse(true,"review details", ReviewResource::make($product_review));
        } else {
            return parent::sendMarketResponse(false,trans('api.product not found'), null, 422);
        }
    }
}
