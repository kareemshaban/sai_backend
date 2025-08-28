<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CommentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "user" => [
                "id" => $this->user->id,
                "name" => $this->user->name,
                "personal_image" => $this->user->profile_img
            ],
            "comment" => $this->comment,
            'created_at' => $this->created_at->diffForHumans(),
        ];
    }
}
