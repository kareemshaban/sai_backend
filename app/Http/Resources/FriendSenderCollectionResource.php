<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FriendSenderCollectionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'data' => FriendSenderResource::collection($this),
            'pagination' =>
                [
                    "current_page" => $this->currentPage(),
                    "prev_page_url" =>  $this->previousPageUrl(),
                    "next_page_url" =>  $this->nextPageUrl(),
                    "last_page" =>  $this->lastPage(),
                    "per_page" =>  $this->perPage(),
                    "total" =>  $this->total(),
                    "path" =>  $this->getOptions()['path'],
                ]
        ];
    }
}