<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Pereference extends Model
{
    use HasFactory,HasTranslations;
    
    protected $translatable = [
        'name'
    ];
    
    protected $fillable = [
        'name',
        'pereference_icon',
    ];
    
    public function pereference_options()
    {
        return $this->hasMany(PereferenceOption::class);
    }
    
    protected function name(): Attribute
    {
        return Attribute::make(
            get: fn (string $value) => ucfirst($value),
        );
    }

    protected function pereferenceIcon(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value == null ? null : env('AWS_PATH').$value,
        );
    }

}
