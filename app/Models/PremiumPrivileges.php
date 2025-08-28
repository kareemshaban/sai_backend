<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\Casts\Attribute;

class PremiumPrivileges extends Model
{
    use HasFactory,HasTranslations;

    protected $translatable = [
        'name','description'
    ];
    protected $fillable = [
        'name',
        'is_active',
        'sort_order',
        'icon',
        'description',
    ];

    public function activatePrivilege()
    {
        if($this->is_active == 0)
        {
            $this->is_active = 1;

        }else{
            $this->is_active = 0;
        }
    }

    protected function icon(): Attribute
    {
        return Attribute::make(
            get: fn (string $value) => env('AWS_PATH').$value,
        );
    }

}
