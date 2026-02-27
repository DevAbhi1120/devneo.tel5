<?php

namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;

class InvoiceDockets extends Model{

    protected $fillable = [
        'invoice_id',
        'docket_id',
        'is_invoice',
    ];
       
    
}