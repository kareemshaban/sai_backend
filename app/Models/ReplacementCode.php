<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReplacementCode extends Model
{
    use HasFactory;
    protected $fillable = [
        'code',
        'gold_value',
        'expired_at',
    ];

}
