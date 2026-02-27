<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectSpendMoneyDocuments extends Model
{
    use HasFactory;
    protected $fillable = [
        'spend_money_id',
        'name',
        'file_path',
        'file_extension',
        'type',
    ];
}
