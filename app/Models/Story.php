<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Story extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'user_id',
        'expire_date',
        'view_state',
        'is_comment',
        'count_share',
        'location',
        'link',
        'music',

    ];

    protected $casts = [
        'tag' => 'array', // Cast 'data' field to array automatically
    ];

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

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    

    }