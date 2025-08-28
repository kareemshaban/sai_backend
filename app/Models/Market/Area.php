<?php

namespace App\Models\Market;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class Area extends Model
{
    use HasFactory,HasTranslations,SoftDeletes;


    protected $translatable = [
        'name'
    ];

    protected $fillable = [
        "city_id",
        "name",
        "is_active",
    ];

    public function city()
    {
        return $this->belongsTo(City::class,'city_id','id');
    }

    public function delivery_area()
    {
        return $this->belongsTo(DeliveryArea::class);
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
