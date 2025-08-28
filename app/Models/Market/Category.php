<?php

namespace App\Models\Market;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use HasFactory, HasTranslations;
    use SoftDeletes;
                protected $dates = ['deleted_at'];

    protected function asJson($value)
    {
        return json_encode($value, JSON_UNESCAPED_UNICODE);
    }
    protected $fillable = [
        'icon',
        'section_id','name','icon_path'
    ];

    public $translatable = ['name'];

    public function products()
    {
        return $this->hasMany(MarketProduct::class);
    }
}
