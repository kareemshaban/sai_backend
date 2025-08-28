<?php

namespace App\Models\Market;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeliveryArea extends Model
{
    use HasFactory;
    protected $fillable = [
        "area_id",
        "city_id",
        "market_id",
        "price",
        "is_active",
    ];

    public function market()
    {
        return $this->belongsTo(Market::class);
    }

    public function area()
    {
        return $this->belongsTo(Area::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function activateArea()
    {
        if($this->is_active == 0)
        {
            $this->is_active = 1;

        }else{
            $this->is_active = 0;
        }
    }
}
