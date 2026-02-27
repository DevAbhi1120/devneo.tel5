<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Timesheets extends Model{
    protected $fillable = [
        'user_id',
        'assigned_to',
        'timesheet_date',
        'travel_allowance',
        'lafa_allowance',
        'reject_reason',
        'timesheet_date',
        'approver_name',
        'approved_date',
        'uploaded_file',
        'user_signature',
        'status',
    ];

    public function getStatusAttribute($value){
        if (request()->is('api/*')) {
            if($value == 0){
                $t_status = 'To Be Approved';
            } 
            else if($value == 1){
                $t_status = 'Approved';
            } 
            else if($value == 2){
                $t_status = 'Rejected';
            }
            return $t_status;
        }else{
            return $value;
        }
    }

    public function daily_summary(){
        return  $this->hasMany(TimesheetDailySummaries::class, 'tid', 'id');
    }

    public function contract(){
        return $this->hasOne(UserContracts::class,'user_id','user_id');
    }

    public function details() {
        return $this->hasOne(TimesheetStatus::class, 'tid_id', 'id')->latest();
    }

    public function user() {
        return $this->hasOne(User::class, 'id', 'assigned_to');
    }

    public function employees() {
        return $this->hasOne(User::class, 'id', 'user_id');
    }

    public function jobs(){
        return $this->hasMany(JobTimesheets::class,'tid','id');
    }

    public function timsheet_summary(){
        return  $this->hasOne(TimesheetDailySummaries::class, 'tid', 'id');
    }

    // public function getManagerAttribute()
    // {
    //     return User::find($this->assigned_to);
    // }
    // public function getCommentAttribute()
    // {
    //     return TimesheetStatus::where('tid_id',$this->id)->latest()->first();
    // }
}