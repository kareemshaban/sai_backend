<?php

namespace App\Models;

use App\Enums\ReportType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'reportable_id',
        'type',
        'reason',
    ];

    protected $casts = [
        'type' => ReportType::class
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
