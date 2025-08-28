<?php

namespace App\Models\Market;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
//use Illuminate\Database\Eloquent\SoftDeletes;

class MarketOptionValue extends Model
{
    use HasFactory, HasTranslations;
   // use SoftDeletes;


    protected $fillable = [
        'option_id',
    ];

     public $translatable = ['name'];
    /**
     * Get all of the comments for the OptionValue
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */

    /**
     * Get the user that owns the OptionValue
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function option()
    {
        return $this->belongsTo(MarketOption::class);
    }

               // protected $dates = ['deleted_at'];

}
