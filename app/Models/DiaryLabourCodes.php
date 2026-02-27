<?php

namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;

class DiaryLabourCodes extends Model{
    protected $fillable = [
        'did',
        'code_id',
        'hour',
    ];
       
    
}