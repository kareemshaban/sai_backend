<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\Casts\Attribute;

class PremiumCategoryPrivileges extends Model
{
    use HasFactory,HasTranslations;

    protected $translatable = [
        'description'
    ];

    protected $fillable = [

        'premium_category_id',
        'premium_privilege_id',
        'file',
        'value',
        'description',
    ];

    public function premium_category()
    {
        return $this->belongsTo(PremiumCategory::class,'premium_category_id','id');
    }

    public function premium_privilege()
    {
        return $this->belongsTo(PremiumPrivileges::class,'premium_privilege_id','id')->where('is_active',1);
    }

    protected function file(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => env('AWS_PATH').$value,
        );
    }
}
