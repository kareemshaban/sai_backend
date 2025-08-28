<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'content',
        'video',
        'video_thumbnail',
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function attachments()
    {
        return $this->hasMany(PostAttachment::class);
    }
    
    
    public function mentions()
    {
        return $this->hasMany(PostMention::class);
    }
    
    public function likes()
    {
        return $this->hasMany(PostLike::class);
    }


    public function comments()
    {
        return $this->hasMany(Comment::class)->orderBy('created_at','desc');
    }

    protected function video(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value == null ? null : env('AWS_PATH').$value,
        );
    }

    protected function videoThumbnail(): Attribute
    {
        return Attribute::make(
            get: fn ($value) =>  $value == null ? null : env('AWS_PATH').$value,
        );
    }
}