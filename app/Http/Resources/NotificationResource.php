<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class NotificationResource extends JsonResource
{
    public function toArray($request)
    {
        $content = json_decode($this->data, true);

        // Normalize the `id` inside content
        if (isset($content['id'])) {
            $content['id'] = $this->normalizeId($content['id']);
        }

        return [
            "id" => $this->id,
            "content" => $content,
            "created_at" => $this->created_at,
            "read_at" => $this->read_at,
        ];
    }

    protected function normalizeId($id)
    {
        if (is_string($id)) {
            $decoded = json_decode($id, true);

            // If it's a JSON string representing an array or object
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                return $decoded;
            }

            // If it's a numeric string
            if (is_numeric($id)) {
                return (int) $id;
            }
        }

        return $id; // Return as-is for other types
    }
}
