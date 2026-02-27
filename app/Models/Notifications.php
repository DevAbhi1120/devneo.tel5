<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notifications extends Model{
    protected $fillable = [
        'type',
        'title',
        'description',
        'send_by',
        'send_to',
        'is_read',
        'created_by',
        'updated_by',

    ];


}
