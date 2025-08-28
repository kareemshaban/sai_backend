<?php

namespace App\Http\Resources;
use App\Models\PostAttachment;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PostProfileResource extends JsonResource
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
          "images" => new PostAttachmentResource(PostAttachment::where('post_id',$this->id)->first()),
        ];
    }
}