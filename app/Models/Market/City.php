<?php

namespace App\Models\Market;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class City extends Model
{
    use HasFactory,SoftDeletes,HasTranslations;

    protected $translatable = [
        'name'
    ];

    protected $fillable = [
        "country_id",
        "name",
        "is_active",
        'price'
    ];

    public function delivery_areas()
    {
        return $this->hasMany(DeliveryArea::class)->where('is_active',1);
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function areas()
    {
        return $this->hasMany(Area::class);
    }

    public function activateCity()
    {
        if($this->is_active == 0)
        {
            $this->is_active = 1;
        }else{
            $this->is_active = 0;
        }
    }
}
