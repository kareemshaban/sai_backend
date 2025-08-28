<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StoryCommentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        
        return [
         "id"=>$this->id,
         'user'=>[
            'id'=>$this->user?$this->user->id :null,
            'name'=>$this->user?$this->user->name :null,
            'logo'=>$this->user?$this->user->profile_img :null,
            "reference_id" =>$this->user?$this->user->reference_id:null,
         ],
         'comment'=>$this->comment,
         'created_at' => $this->created_at->diffForHumans(),
        ];
    }
}