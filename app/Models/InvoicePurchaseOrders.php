<?php

namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;

class InvoicePurchaseOrders extends Model{

    protected $fillable = [
        'invoice_id',
        'purchase_order_id',
    ];
       
    
}