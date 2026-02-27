<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserTimeSheets extends Model
{
    use HasFactory;
    protected $table    = 'user_timesheets';
    protected $fillable = [
        'name',
    ];
}
