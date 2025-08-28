<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserPereference extends Model
{
    use HasFactory;
    
     protected $fillable = [
        'user_id',
        'pereference_option_id',
    ];
    
    public function user()
    {
      return $this->belongsTo(User::class);  
    }
    
    public function pereference_option()
    {
        return $this->belongsTo(PereferenceOption::class);  
    }
    
}
