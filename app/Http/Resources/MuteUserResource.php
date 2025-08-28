<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MuteUserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {

        $privilleges = null;
        $category_data = null;
  
        if($this->user->premium_category_user != null)
        {
            foreach($this->user->premium_category_user->premium_category->privileges as $p)
            {
                $name = $p->premium_privilege->getTranslation('name','en');
  
                $privilleges[$name] = new  UserPrivilegeResource($p);
            }
  
            $category_data = [
                "category_id" => $this->user->premium_category_user->premium_category->id,
                "category_name" => $this->user->premium_category_user->premium_category->name,
                "category_icon" => $this->user->premium_category_user->premium_category->badge,
                "data" => $privilleges
            ];
        }

        return [
             "user_id" => $this->user->id,
             "refrence_id" => $this->user->reference_id,
             "privileges" => $category_data,
        ];
    }
}