<?php

namespace App\Models\Market;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class PaymentType extends Model
{
    use HasFactory,HasTranslations;

    protected $translatable = [
        "name",
        "description"
    ];

    protected $fillable = [
        "name","icon","description"
    ];
}
