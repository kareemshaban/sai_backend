<?php

namespace App\Models\Market;

use App\Observers\ProductObserver;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class MarketProduct extends Model
{
    use HasFactory , HasTranslations,SoftDeletes;

    protected $table = "market_products";

    protected $translatable = [
        'name',
        'description',
    ];

    protected $fillable = [
        'name',
        'description',
        'is_offer',
        'code',
        'is_feautred',
        'price',
        'quantity',
        'market_subcategory_id',
        'statue',
        'review_avg',
    ];

    public function category()
    {
        return $this->belongsTo(ProductCategory::class,'category_id');
    }
    public function market()
    {
        return $this->belongsTo(Market::class,'market_id');
    }


    // public function offer()
    // {
    //     return $this->hasOne(Offer::class);
    // }

    public function images()
    {
        return $this->hasMany(ProductImage::class,'product_id');
    }

    public function options()
    {
        return $this->hasMany(Option::class,'product_id');
    }

    public function select_options()
    {
        return $this->hasMany(Option::class,'product_id')->where("type","select");
    }

    public function checkbox_options()
    {
        return $this->hasMany(Option::class,'product_id')->where("type","checkbox");
    }

    public function order_products()
    {
        return $this->hasMany(OrderProduct::class,'product_id');
    }

    public function product_options()
    {
        return $this->hasMany(ProductOption::class,'product_id');
    }

    public function reviews()
    {
        return $this->hasMany(ProductReview::class,'product_id');
    }

    public function avgRating()
    {
        return $this->reviews->avg('review_val');
    }

    public function checkOutOfStock() : bool
    {

        return ($this->quantity_out >= $this->quantity && $this->quantity != -1) ?
        true : false;

    }

    public static function boot(){
        parent::boot();
        MarketProduct::observe(ProductObserver::class);
    }
}
