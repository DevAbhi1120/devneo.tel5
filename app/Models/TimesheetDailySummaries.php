<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class TimesheetDailySummaries extends Model{
    protected $fillable = [
        'tid',
        'project_id',
        'job_number',
        'rl_hours',
        'sl_hours',
        'al_hours',
        'unpaid_hours',
        'start_time',
        'end_time',
        'break',
        'break_start_time',
        'break_end_time',
        'project_region_id',
        'total_hours',
    ];

    protected $appends = ['jobs'];

    public function getJobsAttribute(){
        return JobTimesheets::where('tid',$this->tid)->get();
    }

    public function project()
    {
        return $this->belongsTo(Projects::class, 'project_id');
    }
}