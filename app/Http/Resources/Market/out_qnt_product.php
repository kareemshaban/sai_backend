<?php

namespace App\Http\Resources\Market;

use App\Models\Market\Option;
use App\Models\Market\ProductOption;
use Illuminate\Http\Resources\Json\JsonResource;

use Illuminate\Http\Resources\Json\ResourceCollection;

class out_qnt_product extends ResourceCollection
{


    public function option_value($id)
    {
     $options=array();
     $product=ProductOption::withTrashed()->find($id);
    // $i=0;
     if($product)
     foreach($product->option_value_id as $key => $val) {

        $option=Option::withTrashed()->find($val);
        if($option) {
          //  echo $val ."   ".$key;
            if($option->option_values()->withTrashed()->find($key)){
              //  echo $key;
        $options[]=[
            'option' => $option->name,
            'value' => $option->option_values()->withTrashed()->find($key)->name,
        ];
    }
    }

     }

   return $options;
    }

    public function toArray($request)
    {



        return  $this->collection->map(function($data) {
               $image=null;
       if($data->product->images->first())
       {
           $image=asset($data->product->images->first()->image_path);
       }

        return [
            'id'=>$data->id,
            'name'=>$data->product->name,
            'options'=>$this->option_value($data->product_option_id),
            'image'=>$image
         ];
            })
        ;



    }

}
