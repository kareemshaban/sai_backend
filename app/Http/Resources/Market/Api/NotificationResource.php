<?php

namespace App\Http\Resources\Market\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NotificationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $content = json_decode($this->data,true);
        $lang = $request->header('Accept-Language') ?? 'en';

        return [
            "id" => $this->id,
            "content" => [
                "title" => $lang == 'en' ? $content['title']['en'] : $content['title']['ar'],
                "body" =>  $lang == 'en' ? $content['body']['en'] : $content['body']['ar'],
                "image" => getImagePath($content['data']['image']),
                "type" => $content['data']['type'],
                "id" => (int) $content['data']['id'],
            ],
            "created_at" =>  $this->created_at,
            "read_at" => $this->read_at,
        ];
    }
}
