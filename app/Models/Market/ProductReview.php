<?php

namespace App\Models\Market;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductReview extends Model
{
    use HasFactory;
    protected $fillable = [
        "review_val",
        "product_id",
        "user_id",
        "note",
    ];

    public function product()
    {
        return $this->belongsTo(MarketProduct::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
