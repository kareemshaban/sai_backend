<?php

namespace App\Http\Resources\Market;


use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Controllers\market\auth_permissionController as auth_permissionController;
use App\Models\Market\FavoriteProduct;
use App\Models\Market\Offer;
use Carbon\carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class Product_listResource extends JsonResource
{
    public function found_favourite($id)
    {


        $user_id=0;
        if(Auth::user())
        $user_id=Auth::user()->id;

        else
        {
            $request = request();
            $user=(new auth_permissionController)->get_user($request);
            if($user)
            $user_id=$user->id;
        }
        $favorite = FavoriteProduct::where('user_id',$user_id)
        ->where('product_id',$id)
        ->first();
        if($favorite)
        return true;
        else
        return false;

    }

    public function found_offer($id)
    {

     $offer=Offer::where('product_id',$id)
        //  ->where('product_option_id',null)
            ->where('from', '<=', Carbon::now()->toDateString())
            ->where('to', '>=', Carbon::now()->toDateString())->first();
if($offer)
return $offer->discount;
else{
    return 0;
}



    }
    public function toArray($request)
    {
        $image=null;
        if(count($this->images)>0)
        {
            $image=$this->images->first()->image_path;
        }
        $price=$this->sale_price;
        $new_price=$this->offer_price;
 $discount=$this->found_offer($this->id);
 if($discount>0)
   {
       if($new_price>0)
       {
           $price=$new_price;
       }
 $new_price=$price-$price*($discount*0.01);

   }
 if($this->sale_price==$new_price)
 {
    $new_price=null;
 }
       $is_option=0;
       if($this->options()->where('type','select')->count() >0)
      { $is_option=1;
      $this->sale_price=0;
      $new_price=0;
      }
        return [
            'id' => $this->id,
           'name' => Str::limit($this->name,20),
            'description' => Str::limit(strip_tags($this->description),100),
            'is_favorit' => $this->found_favourite($this->id),
            'image' => $image,
            'unit' => $this->market->unit->short,
            'old_price' => (float)round($this->sale_price,2),
            'new_price' => (float)round($new_price,2),
            'is_option'=>$is_option,


        ];
    }
}
