<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Enums\BannerTypes;
use Spatie\Translatable\HasTranslations;

class Banner extends Model
{
    use HasFactory;

    protected $fillable = [
        'sort_order',
        'image',
        'type',
        'type_val',
    ];
    
    protected $casts = [
        'type' => BannerTypes::class
    ];

}
