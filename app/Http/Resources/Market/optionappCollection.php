<?php

namespace App\Http\Resources\Market;
use Illuminate\Http\Resources\Json\ResourceCollection;
use App\Http\Resources\Market\option_valueappCollection as option_valueappCollection;
use App\Models\Market\Offer;
use Carbon\Carbon;
class optionappCollection extends ResourceCollection
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */


     public function found_offer($id)
    {

        $offer=Offer::where('product_option_id',$id)
        ->where('from', '<=', Carbon::now()->toDateString())
        ->where('to', '>=', Carbon::now()->toDateString())->first();
        if($offer)
        return $offer->discount;
        else
        return 0;




    }


    public function toArray($request)
    {
        return $this->collection->map(function($data) {


             $discount=$this->found_offer($data->id);
        $new_price=$data->price-(($discount/100*$data->price));
        $option_value=[];
        if($data->type=='select')
        {
         $option_value=new option_valueappCollection($data->option_values);
        }
                return

                [
            'id'=>$data->id,
            'name'=>$data->name,
            'type'=>$data->type,
            //'value'=>$this->value,
            'price'=>$data->price,
            'new_price'=>$new_price,
            'option_values'=>$option_value,
            'image'=>$data->image_path,
                    ]

                ;
            })
        ;
    }
}
