<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;


class SenderGiftResource extends JsonResource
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
          "to_id" => $this->to_id,
          'user'=>$this->to_user? $this->to_user->name :null,
          "gold_value" => $this->gift->gold_value*$this->gift_count,
          "date"=>$this->created_at->format('Y-m-d H:i:s'),
        ];
    }
}