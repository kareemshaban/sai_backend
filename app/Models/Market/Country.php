<?php

namespace App\Models\Market;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class Country extends Model
{
    use HasFactory,SoftDeletes,HasTranslations;

    protected $translatable = [
        'name'
    ];

    protected $fillable = [
        "name",
        "code",
        "length",
        "flag",
        "is_active"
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
}
