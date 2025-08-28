<?php

namespace App\Models\Market;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class ProductImage extends Model
{
    use HasFactory;
    protected $fillable = [
        'product_id','image_path'
    ];

    public function product()
    {
        return $this->belongsTo(MarketProduct::class);
    }

    protected function imagePath(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value == null ? null : env('AWS_PATH').$value,
        );
    }


}
