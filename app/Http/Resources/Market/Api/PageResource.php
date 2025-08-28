<?php

namespace App\Http\Resources\Market\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PageResource extends JsonResource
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
                    "name"  => $this->name,
                    "content" => $this->content,
            ];


    }
}
