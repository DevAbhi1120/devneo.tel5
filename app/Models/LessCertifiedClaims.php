<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LessCertifiedClaims extends Model
{
    use HasFactory;

    protected $fillable = [
        'cid',
        'approved_value',
        'payment_received',
    ];

    
}
