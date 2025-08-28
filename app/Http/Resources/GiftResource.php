<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GiftResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
          "id" => $this->id,
          "category" => new GiftCategoryResource($this->gift_category),
          "gift_img" =>  $this->gift_img,
          "gift_file" => $this->gift_file?$this->gift_file:$this->gift_video,
          "gold_value" => $this->gold_value,
        ];
    }
}