<?php
namespace App\Models\Market;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\SoftDeletes;

class Option extends Model
{
    use HasFactory, HasTranslations;
     use SoftDeletes;
    protected function asJson($value)
    {
        return json_encode($value, JSON_UNESCAPED_UNICODE);
    }
    protected $fillable = [
        'type',
        'price',
        'product_id',
    ];
    public $translatable = ['name'];
    public function product()
    {
        return $this->belongsTo(MarketProduct::class,'product_id','id');
    }

                protected $dates = ['deleted_at'];

    /**
     * Get all of the comments for the Option
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function option_values()
    {
        return $this->hasMany(OptionValue::class);
    }

}
