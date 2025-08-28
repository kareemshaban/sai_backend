<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\Casts\Attribute;

class GiftCategory extends Model
{
    use HasFactory,HasTranslations;

    protected $translatable = [
        'name'
    ];

    protected $fillable = [
        'name',
        'sort_order',
        'is_active',
    ];
    
    public function gifts()
    {
        return $this->hasMany(Gift::class);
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
    
    protected function name(): Attribute
    {
        return Attribute::make(
            get: fn (string $value) => ucfirst($value),
        );
    }

}
