<?php

namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;

class JobTimesheets extends Model{
    protected $fillable = [
        'job_id',
        'tid',
        'job_start_date',
        'job_start_time',
        'job_on_break',
        'job_off_break',
        'job_finish_time',
    ];
   

   
}