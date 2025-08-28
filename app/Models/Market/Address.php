<?php

namespace App\Models\Market;

use App\Models\Country;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Address extends Model
{
    use HasFactory;
    protected $fillable = [
            'id',
            'title',
            'country_id',
            'city_name',
            'area_name',
            'street',
            'area_number',
            'building',
            'other_details',
            'latitude',
            'longitude',
            'description',
            'user_id',
            'full_name',
            'phone',
            'is_default',
            'optional_phone',
            'street_mark',
    ];
    /**
     * Get the user that owns the Address
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }
}
