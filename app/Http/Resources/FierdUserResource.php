<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FierdUserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
          "id" => $this->user->id,
          "reference_id" => $this->user->reference_id,
          "name" => $this->user->name,
          "profile_img" => $this->user->profile_img,
        ];
    }
}