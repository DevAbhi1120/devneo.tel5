<?php

namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;

class TimesheetStatus extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $table    = 'timesheet_status';
    protected $fillable = [
        'tid_id',
        'approved_date',
        'signature',
        'action_by',
        'status',
        'comment',
    ];
    
   
}
