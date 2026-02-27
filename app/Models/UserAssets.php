<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserAssets extends Model
{

    use HasFactory;

    protected $table="user_assets";
    protected $fillable = [
        'user_id',
        'vehicle',
        'laptop',
        'credit_card',
        'phones',
        'fuel_card',
        'merchant_card',
        'key',
        'tablet',
        'software',
        'tools',
        'uniform',
    ];

}