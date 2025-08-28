<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Tag extends Model
{
    use HasFactory , HasTranslations;

    protected $translatable = [
        'name'
    ];

    protected $fillable = [
        'name',
        'sort_order',
        'is_active',
    ];

    public function activateTag()
    {
        if($this->is_active == 0)
        {
            $this->is_active = 1;


        }else{
            $this->is_active = 0;


        }
    }

}
