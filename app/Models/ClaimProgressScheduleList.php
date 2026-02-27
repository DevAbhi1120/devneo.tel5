<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClaimProgressScheduleList extends Model
{
    use HasFactory;
    protected $fillable = [
        'project_id',
        'claim_id',
        'code_id',
        'qty',
        'claim_date',
    ];
}

