<?php

namespace App\Http\Resources\Market;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\ResourceCollection;

class image_productCollection extends ResourceCollection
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


            'images' => $this->collection->map(function($data) {
                return [
                    'id'=>$data->id,
                    'src'=>$data->image_path,
                    'thumbnail'=>$data->image_path,
                ];
            })
        ];
    }
}
