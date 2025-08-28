<?php

namespace App\Models\Market;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrderProduct extends Model
{
    use HasFactory,SoftDeletes;


    protected $fillable = [
     'quantity','order_id','product_id','order_details','product_price','note'
    ];
    protected $casts = [
        'order_details' => 'array'
    ];
    /**
     * Get the user that owns the OrderProduct
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
    /**
     * Get the user that owns the OrderProduct
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function product()
    {
        return $this->belongsTo(MarketProduct::class)->withTrashed();
    }


    protected $dates = ['deleted_at'];

}
