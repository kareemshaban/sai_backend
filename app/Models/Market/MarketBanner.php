<?php
namespace App\Models\Market;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Enums\BannerTypes;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Spatie\Translatable\HasTranslations;

class MarketBanner extends Model
{
    use HasFactory;

    protected $fillable = [
        'sort_order',
        'image',
        'type',
        'type_val',
        'expired_at',
    ];

    protected function Image(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value == null ? null : env('AWS_PATH').$value,
        );
    }

}
