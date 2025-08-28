<?php

namespace App\Models\Market;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\SoftDeletes;

class OptionValue extends Model
{
    use HasFactory, HasTranslations;
    use SoftDeletes;
    protected function asJson($value)
    {
        return json_encode($value, JSON_UNESCAPED_UNICODE);
    }
    protected $fillable = [
        'option_id',
        'value'
    ];
     public $translatable = ['name'];
    /**
     * Get all of the comments for the OptionValue
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function product_quantity()
    {
        return $this->hasMany(ProductOption::class);
    }
    /**
     * Get the user that owns the OptionValue
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function option()
    {
        return $this->belongsTo(Option::class);
    }


    protected $dates = ['deleted_at'];

}
