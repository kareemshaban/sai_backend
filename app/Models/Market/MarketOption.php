<?php
namespace App\Models\Market;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
//use Illuminate\Database\Eloquent\SoftDeletes;

class MarketOption extends Model
{
    use HasFactory, HasTranslations;
     //use SoftDeletes;
    protected function asJson($value)
    {
        return json_encode($value, JSON_UNESCAPED_UNICODE);
    }
    protected $fillable = [
        'name',
        ];
    public $translatable = ['name'];

    /**
     * Get all of the comments for the Option
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function option_values()
    {
        return $this->hasMany(MarketOptionvalue::class,'option_id','id');
    }

}
