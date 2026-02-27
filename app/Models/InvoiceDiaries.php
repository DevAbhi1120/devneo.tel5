<?php

namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;

class InvoiceDiaries extends Model{

    protected $fillable = [
        'invoice_id',
        'diary_id',
    ];
       
    
}