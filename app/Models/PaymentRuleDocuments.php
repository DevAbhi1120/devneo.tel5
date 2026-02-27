<?php

namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;

class PaymentRuleDocuments extends Model{
    protected $fillable = [
        'prid',
        'name',
        'file_path',
        'file_extension',
        'type',
    ];
       
    
}