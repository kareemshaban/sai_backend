<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RoomLevelResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $lang = $request->header('accept-language');

        return [
            "name" => $this->getTranslation('name',$lang),
            "image" => $this->image,
            "gold_price" => $this->gold_price,
            "capacity_property" => $this->capacity_property,
            "admins_property" => $this->admins_property,
            "members_property" => $this->members_property,
            "sort_property" => $this->sort_property,
        ];
    }
}
