<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\Gift;

class UserGiftResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $gift = Gift::find($this->gift_id);
        
        return [
          "gift" => [
               "id" => $gift->id,
               "gift_img" => $gift->gift_img
              ],
          "gift_count" => $this->gift_count,      
        ];
    }
}