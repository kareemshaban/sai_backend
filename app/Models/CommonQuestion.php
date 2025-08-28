<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class CommonQuestion extends Model
{
    use HasFactory;
    
    protected $table = "common_questions";
    
    protected $fillable = [
        'question_en',
        'question_ar',
        'answer_en',
        'answer_ar',
    ];

}