<?php

namespace App\Models\Market;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\Casts\Attribute;

class ProductCategory extends Model
{
    use HasFactory,HasTranslations,SoftDeletes;

    protected $translatable = [
        'name'
    ];

    protected $table = "categories";

    protected $fillable = [
        "name",
        "image",
        "is_active",
        "sort_order",
    ];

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

    protected function image(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value == null ? null : env('AWS_PATH').$value,
        );
    }

}
