<?php

namespace App\Http\Resources\Market\Api;

use App\Http\Resources\UserResource;
use App\Models\Market;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReviewResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "id" => (int) $this->id,
            "user" => $this->user ? UserResource::make($this->user) : null,
            "review_val" => $this->review_val,
            "note" => $this->note,
        ];
    }
}
