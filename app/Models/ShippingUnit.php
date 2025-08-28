<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShippingUnit extends Model
{
    use HasFactory;
    protected $fillable = [
        'gold_value',
        'unit_value',
        'is_active',
    ];
    
    public function activateUnit()
    {
        if($this->is_active == 0)
        {
            $this->is_active = 1;


        }else{
            $this->is_active = 0;
        }
    }
}
