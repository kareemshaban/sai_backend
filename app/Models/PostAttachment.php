<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class PostAttachment extends Model
{
    use HasFactory;

    protected $fillable = [
        'post_id',
        'path',
    ];
    
    public function post()
    {
        return $this->belongsTo(Post::class);
    }

    protected function path(): Attribute
    {
        return Attribute::make(
            get: fn (string $value) => env('AWS_PATH').$value,
        );
    }

    
}