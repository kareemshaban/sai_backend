<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Classes\Zodiac;
use App\Classes\Util;
use App\Models\Post;
use Carbon\Carbon;

class ProfileEditResource extends JsonResource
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
              "reference_id" => $this->reference_id,
              "name" => $this->name,
              "profile_img" => $this->profile_img,
              "default_img" => env('LOGO_PATH'),
              "gender" => $this->app_lang == "ar" ?  trans('api.'.$this->gender,[],'ar') : trans('api.'.$this->gender,[],'en'),
              "gender_val" => $this->gender,
              "country" => new CountryResource($this->country),
              "birth_date" => $this->birth_date,
              "profile_description" =>$this->profile_description,
              "pereferences" => count($this->user_pereferences) > 0 ? PereferenceResource::collection($this->user_pereferences) : [],
        ];
    }
}