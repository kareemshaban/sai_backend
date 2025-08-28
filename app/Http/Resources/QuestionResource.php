<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class QuestionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $lang = $request->header('Accept-language');
        
        return [
           "id" => $this->id,
           "question" => $lang == "en" ? $this->question_en : $this->question_ar,
           "answer" => $lang == "en" ? $this->answer_en : $this->answer_ar,
        ];
    }
}