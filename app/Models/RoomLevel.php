<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\Casts\Attribute;


class RoomLevel extends Model
{
    use HasFactory , HasTranslations;
    protected $table = "room_levels";


    protected $translatable = [
        'name',
    ];

    protected $fillable = [
        'name',
        'image',
        'is_active',
        'sort_order',
        'capacity_property',
        'admins_property',
        'members_property',
        'sort_property',
        'gold_price'
    ];


    protected $casts = [
        'capacity_property' => 'array',
        'admins_property' => 'array',
        'members_property' => 'array',
        'sort_property' => 'array',
    ];


    public function activateLevel()
    {
        if($this->is_active == 0)
        {
            $this->is_active = 1;


        }else{
            $this->is_active = 0;
        }
    }

    protected function image(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value == null ? null : env('AWS_PATH').$value,
        );
    }


    // protected function capacity_property(): Attribute
    // {
    //     return Attribute::make(
    //         get: fn ($value) => json_decode($value,true),
    //     );
    // }

    // protected function admins_property(): Attribute
    // {
    //     return Attribute::make(
    //         get: fn ($value) => json_decode($value,true),
    //     );
    // }

    // protected function members_property(): Attribute
    // {
    //     return Attribute::make(
    //         get: fn ($value) => json_decode($value,true),
    //     );
    // }


    // protected function sort_property(): Attribute
    // {
    //     return Attribute::make(
    //         get: fn ($value) => json_decode($value,true),
    //     );
    // }


}
