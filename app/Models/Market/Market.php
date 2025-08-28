<?php

namespace App\Models\Market;

use App\Models\User;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class Market extends Model
{
    use HasFactory,SoftDeletes,HasTranslations;

    protected $translatable = [
      "name",
      "address",
      "description"
    ];

    protected $fillable = [
        "category_id",
        "market_category_id",
        "user_id",
        "slug",
        "area_id",
        "description",
        "is_free_delivery",
        "delivery_cost",
        "phone",
        "email",
        "lat",
        "lng",
        "logo",
        "market_cover",
        'name',
        'address',
        'review_avg',
    ];

    protected function logo(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value == null ? null : env('AWS_PATH').$value,
        );
    }

    protected function marketCover(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value == null ? null : env('AWS_PATH').$value,
        );
    }

    public function user()
    {
        return $this->belongsTo(User::class,'user_id','id');
    }

    public function market_open_times()
    {
        return $this->hasMany(MarketOpenTime::class,'market_id','id');
    }

    public function area()
    {
        return $this->belongsTo(Area::class,'area_id','id');
    }


    public function isOpenNow()
    {
        $day_number = Carbon::now()->dayOfWeek;
        $is_open = false;
        $opens = $this->market_open_times->where('day_id',$day_number)->first();
        $now = Carbon::now();

        if($opens){
            $from = Carbon::parse($opens->from_time)->format('H:i a');
            $to = Carbon::parse($opens->to_time)->format('H:i a');

            $start = Carbon::createFromFormat('H:i a', $from);
            $end =  Carbon::createFromFormat('H:i a', $to);

            if ($now->isBetween($start,$end,true)) {
                // between 8:00 AM and 8:00 PM
                $is_open = true;
            }
        }

        return $is_open;
    }

    public function products()
    {
        return $this->hasMany(MarketProduct::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function avgRating()
    {
        return $this->reviews->avg('review_val');
    }

    public function getMarketAdmins()
    {
        $market = $this->id;

        $data = User::where('type','market_admin')
        ->where('id',$this->user_id)
        ->orWhereHas('roles',function($query) use($market){
            $query->where('market_id','<>',null)
            ->where('market_id',$market);
        })->get();

        return $data;
    }



}
