<?php

namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;

class ReceiptTypeCard extends Model{
    protected $fillable = [
        'receipt_type_id',
        'card_name',
        'status',
    ];
}