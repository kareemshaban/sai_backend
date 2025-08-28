<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;


class SubCategoryModel extends Model
{
    use HasFactory , HasTranslations;
    
    protected $translatable = [
        'name',
    ];

    protected $fillable = [
        'name',
        'market_subcategory_id',
        'is_active',
    ];
    
    public function market_subcategory()
    {
        return $this->belongsTo(MarketSubCategory::class);
    }
}
