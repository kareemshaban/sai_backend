<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\Gift;

class UserPrivilegeResource extends JsonResource
{

    public function toArray(Request $request): array
    {
        return [
            "id" => $this->premium_privilege->id,
            "name" => $this->premium_privilege->name,
            "file" => $this->file,
            "value" => $this->value,
        ];
    }
}
