<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReelFile extends Model
{
    use HasFactory ;

    protected $fillable = [
        
        'user_id',
        'story_id',
        'file'
    ];

  

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function reel()
    {
        return $this->belongsTo(Reel::class,'reel_id','id');
    }

 
 
    

    }