<?php

namespace App\Models\Market;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory;
        use SoftDeletes;
        use HasTranslations;

    protected $fillable = [
        'order_time',
        'required_date',
        'status',
        'payment_type',
        'discount_code_id',
        'address_id',
        'total_cost',
        'payment',
        'transaction_id',
        'response_code',
        'user_id',
        'delivery_id',
        'delivery_cost',
        'order_address'
    ];

    protected $casts = [
        'order_address' => 'array'
    ];

    protected $translatable = [
       "order_address"
      ];

    /**
     * Get the user that owns the Order
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class,'user_id','id');
    }

    public function market()
    {
        return $this->belongsTo(Market::class);
    }
    public function payment_type()
    {
        return $this->belongsTo(PaymentType::class);
    }
    public function delivery_type()
    {
        return $this->belongsTo(DeliveryType::class);
    }
    public function address()
    {
        return $this->belongsTo(Address::class);
    }

    /**
     * Get all of the comments for the Order
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function items()
    {
        return $this->hasMany(OrderProduct::class)->withTrashed();
    }

    protected $dates = ['deleted_at'];



}
