<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gift extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'gift_img',
        'gift_video',
        'gift_category_id',
        'gold_value',
        'is_active',
        'gift_file'
    ];
    
    public function gift_category()
    {
        return $this->belongsTo(GiftCategory::class);
    }
    
    public function activateGift()
    {
        if($this->is_active == 0)
        {
            $this->is_active = 1;


        }else{
            $this->is_active = 0;
        }
    }
}
