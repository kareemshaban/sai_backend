<?php

namespace App\Models\Market;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MarketOpenTime extends Model
{
    use HasFactory;
    protected $table = "market_open_times";

    protected $fillable = [
        "market_id",
        "from_time",
        "to_time",
        "day_id",
    ];

    public function day()
    {
        return $this->belongsTo(Day::class);
    }
}
