<?php

namespace App\Http\Controllers\Market\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Market\Market;
use App\Models\Market\Offer;
use App\Models\Product;
use Illuminate\Http\Request;

class OfferController extends Controller
{

        //
        public function create($slug,$id)
        {
            $page_name = trans('dashboard.add-offer');
            $market = Market::where('slug', $slug)->first();
            $product = Product::findOrFail($id);
            return view('market.offers.create',[
                'page_name'=>$page_name,
                'product'=>$product,
                'market' => $market->id,
            ]);
        }

        public function store(Request $request,$slug,$id)
        {
            $product = Product::findOrFail($id);
            $market = Market::where('slug', $slug)->first();

            $validate = $request->validate([
                'discount' => 'required',
                'expired_at' => 'required',
            ]);

            $offer = Offer::create([
                'product_id'=> $product->id,
                'discount' => $request->discount,
                'expired_at'=> $request->expired_at,
            ]);

            if($offer)
            {
                $product->update([
                    'is_offer' => '1',
                ]);
            }

            return redirect()->route('market.product.all',["slug"=>$market->slug])->with('success',trans('dashboard.create_message'));

        }

        public function update(Request $request,$slug,$id){

            $product = Product::findOrFail($id);
            $market = Market::where('slug', $slug)->first();

            $validate = $request->validate([
                'discount' => 'required',
                'expired_at' => 'required',
            ]);

            $product->offer->update([
                'discount' => $request->discount,
                'expired_at'=> $request->expired_at,
            ]);

            return redirect()->route('market.product.all',["slug"=>$market->slug])->with('success',trans('dashboard.edit_message'));

        }

        public function destroy($slug,$id)
        {
            $product = Product::findOrFail($id);
            if($product->offer->delete())
            {
                $product->update([
                    'is_offer' => '0',
                ]);
            }

            return redirect()->route('market.product.all',["slug"=>$slug])->with('success',trans('dashboard.delete_message'));
        }
}
