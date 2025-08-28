<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reel extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'user_id',
        'view_state',
        'is_comment',
        'count_share',
        'location',
    ];
    protected $casts = [
        'tag' => 'array', // Cast 'data' field to array automatically
    ];
  

    public function shares()
    {
        return $this->hasmany(ReelShare::class,'reel_id','id');
    }
    
    public function views()
    {
        return $this->hasmany(ReelView::class,'reel_id','id');
    }

    public function comments()
    {
        return $this->hasmany(ReelComment::class,'reel_id','id');
    }

    public function archives()
    {
        return $this->hasmany(ReelArchive::class,'reel_id','id');
    }

   
        public function likes()
    {
        return $this->hasmany(ReelLike::class,'reel_id','id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function files()
    {
        return $this->hasmany(ReelFile::class,'reel_id','id');
    }
    
    }