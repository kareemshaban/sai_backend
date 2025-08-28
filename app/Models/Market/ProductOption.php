<?php

namespace App\Models\Market;

use App\Observers\ProductOptionObserver;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductOption extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $casts = [
        'option_value_id' => 'json',
    ];
    protected $fillable = [
        'qnt',
        'option_value_id',
        'product_id',
        'buy_price'
    ];

    public function option_value()
    {
        return $this->belongsTo(OptionValue::class);
    }
    public function product()
    {
        return $this->belongsTo(MarketProduct::class);
    }

    protected $dates = ['deleted_at'];

    public function checkOutOfStock() : bool
    {
        return ($this->out_stock >= $this->qnt &&  $this->qnt != -1) ?
        true : false;
    }

    public static function boot(){
        parent::boot();
        ProductOption::observe(ProductOptionObserver::class);
    }

}
