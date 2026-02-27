<?php

namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;

class ReceiptStatus extends Model{
    protected $table    = 'receipt_status';
    protected $fillable = [
        'rid',
        'approved_date',
        'signature',
        'action_by',
        'status',
        'comment',
    ];
    
       
    

}