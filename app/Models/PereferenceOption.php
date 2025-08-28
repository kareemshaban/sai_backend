<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\Casts\Attribute;


class PereferenceOption extends Model
{
    use HasFactory, HasTranslations;
    
    protected $translatable = [
        'option_name'
    ];
    
    protected $fillable = [
        'option_name',
        'pereference_id',
    ];
    
    public function pereference()
    {
        return $this->belongsTo(Pereference::class,'pereferences','pereference_id','id');
    }
    
    protected function optionName(): Attribute
    {
        return Attribute::make(
            get: fn (string $value) => ucfirst($value),
        );
    }
}
