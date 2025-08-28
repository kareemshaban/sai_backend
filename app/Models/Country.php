<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Country extends Model
{
    use HasFactory,HasTranslations;
    protected $translatable = [
        'name'
    ];

    protected $fillable = [
        'name',
        'sort_order',
        'is_active',
        'is_famous',
        'image',
    ];


    public function activateCountry()
    {
        if($this->is_active == 0)
        {
            $this->is_active = 1;


        }else{
            $this->is_active = 0;


        }
    }

    public function famouseCountry()
    {
        if($this->is_famous == 0)
        {
            $this->is_famous = 1;


        }else{
            $this->is_famous = 0;

        }
    }

    public function activateMarketCountry()
    {
        if($this->is_active_market == 0)
        {
            $this->is_active_market = 1;
        }else{
            $this->is_active_market = 0;
        }
    }
    
    protected function name(): Attribute
    {
        return Attribute::make(
            get: fn (string $value) => ucfirst($value),
        );
    }


    protected function image(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value == null ? null : env('AWS_PATH').$value,
        );
    }



}
