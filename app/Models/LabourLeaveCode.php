<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class LabourLeaveCode extends Model{
    protected $fillable = [
        'code',
        'description',
        'type',
        'status',
    ];
}