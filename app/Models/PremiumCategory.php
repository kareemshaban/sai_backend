<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\Casts\Attribute;

class PremiumCategory extends Model
{
    use HasFactory,HasTranslations;

    protected $translatable = [
        'name'
    ];
    protected $fillable = [
        'name',
        'badge',
        'is_active',
        'sort_order',
        'activation_price',
        'renewal_price',
  
    ];

    protected function badge(): Attribute
    {
        return Attribute::make(
            get: fn (string $value) => env('AWS_PATH').$value,
        );
    }


    public function activateCategory()
    {
        if($this->is_active == 0)
        {
            $this->is_active = 1;

        }else{
            $this->is_active = 0;
        }
    }

    public function privileges()
    {
        return $this->hasMany(PremiumCategoryPrivileges::class);
    }

}
