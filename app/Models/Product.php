<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Product extends Model
{
    use HasFactory, HasTranslations;
    
    protected $translatable = [
        'name',
    ];
    
    protected $fillable = [
        'name',
        'gold_price',
        'duration',
        'is_active',
        'market_category_id',
        'market_sub_category_id',
        'market_sub_category_model_id',
        'image',
        'product_id'
    ];
    
    public function market_category()
    {
        return $this->belongsTo(MarketCategory::class);
    }

    public function market_sub_category()
    {
        return $this->belongsTo(MarketSubCategory::class);
    }

    public function market_sub_category_model()
    {
        return $this->belongsTo(SubCategoryModel::class);
    }

    protected function image(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value == null ? null : env('AWS_PATH').$value,
        );
    }

    public function user_products()
    {
        return $this->hasMany(UserProduct::class);
    }

    
    public function activateProduct()
    {
        if($this->is_active == 0)
        {
            $this->is_active = 1;


        }else{
            $this->is_active = 0;
        }
    }
}
