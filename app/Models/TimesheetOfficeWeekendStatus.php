<?php

namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;

class TimesheetOfficeWeekendStatus extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $table    = 'timesheet_office_weekend_status';
    protected $fillable = [
        'user_id',
        'weekend_start_date',
        'weekend_end_date',
        'approval_date',
        'signature',
        'action_by',
        'comment',
        'created_by',
        'updated_by',
        'status'
    ];
    
   
}
