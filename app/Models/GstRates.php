<?php

namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;

class GstRates extends Model{
    protected $fillable = [
        'rate',
    ];
       
    public function getRateAttribute($value)
    {
        if (substr($value, -3) === '.00') {
            $rate = intval($value);
        } else {
            $rate = $value;
        }
        return $rate;
    }
}