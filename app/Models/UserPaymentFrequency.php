<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserPaymentFrequency extends Model
{
    use HasFactory;
    protected $table    = 'user_payment_frequency';

    protected $fillable = [
        'name',
    ];
}
