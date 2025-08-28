<?php

namespace App\Http\Resources\Market;
use Illuminate\Http\Resources\Json\ResourceCollection;

class productCollection extends ResourceCollection
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'code'=>+1,
            'message' => __('succefull'),

            'products' => $this->collection->map(function($data) {
                return new Product_listResource($data);
            })
        ];
    }
}
