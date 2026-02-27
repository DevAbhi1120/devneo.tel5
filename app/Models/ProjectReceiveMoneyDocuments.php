<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectReceiveMoneyDocuments extends Model
{
    use HasFactory;
    protected $fillable = [
        'receive_id',
        'name',
        'file_path',
        'file_extension',
        'type',
    ];
}
