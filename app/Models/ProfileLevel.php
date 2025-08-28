<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProfileLevel extends Model
{
    use HasFactory;
     
     protected $table = "profile_levels";
     
     protected $fillable = [
      'user_id',
      'point_count'
    ];
    
    public function user()
    {
        return $this->hasOne(User::class);
    }
}
