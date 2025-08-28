<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StoryFile extends Model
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

    public function story()
    {
        return $this->belongsTo(Story::class,'story_id','id');
    }

    public function files()
    {
        return $this->hasmany(StoryFile::class,'story_id','id');
    }

    public function shares()
    {
        return $this->hasmany(StoryShare::class,'story_id','id');
    }
    public function views()
    {
        return $this->hasmany(StoryView::class,'story_id','id');
    }

    public function comments()
    {
        return $this->hasmany(StoryComment::class,'story_id','id');
    }
    

    }