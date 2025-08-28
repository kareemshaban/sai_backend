<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReelMention extends Model
{
    use HasFactory;

    protected $fillable = [
        'from_id',
        'to_id',
        'reel_id',
    ];

  

    public function from_user()
    {
        return $this->belongsTo(User::class,'id','from_id');
    }
    public function to_user()
    {
        return $this->belongsTo(User::class,'id','to_id');
    }

    public function reel()
    {
        return $this->belongsTo(Reel::class);
    }
    

    }