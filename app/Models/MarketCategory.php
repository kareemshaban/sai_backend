<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class MarketCategory extends Model
{
    use HasFactory , HasTranslations;
    
    protected $translatable = [
        'name',
        'category_description',
    ];

    protected $fillable = [
        'name',
        'category_icon',
        'sort_order',
        'type',
        'is_active',
        'category_description'
    ];

    public function activateCat()
    {
        if($this->is_active == 0)
        {
            $this->is_active = 1;
        }else{
            $this->is_active = 0;
        }
    }
    
    public function market_subcategories()
    {
        return $this->hasMany(MarketSubCategory::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }
    
}
