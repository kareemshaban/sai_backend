<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class MarketSubCategory extends Model
{
    use HasFactory, HasTranslations;
    
    protected $translatable = [
        'name',
    ];

    protected $fillable = [
        'name',
        'sort_order',
        'is_active',
        'market_category_id'
    ];
    
    public function market_category()
    {
        return $this->belongsTo(MarketCategory::class);
    }
    
    public function subcategory_models()
    {
       //return $this->hasMany(SubCategoryModel::class,'sub_category_models','market_subcategory_id','id');
        
        return SubCategoryModel::where('market_subcategory_id',$this->id)->get();
    }
}
