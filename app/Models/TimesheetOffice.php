<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TimesheetOffice extends Model{
    protected $table    = 'timesheet_office';
    protected $fillable =   [
                                'tid',
                                'user_id',
                                'timesheet_date',
                                'assigned_to',
                                'start_time',
                                'break_time',
                                'finish_time',
                                'rl_hours',
                                'unpaid_hours',
                                'total_weekend_rl_hours',
                                'total_weekend_unpaid_hours',
                                'total_weekend_hour_to_code',
                                'total_weekend_hours',
                                'created_by',
                                'updated_by',
                                'signature',
                                'status',
                            ];
   
    protected $appends = ['day','hour_to_code','contract','user','approval'];
    public function getHourToCodeAttribute(){
       return TimesheetOfficeExtraHours::where('tid',$this->id)->get();
    }
    public function getContractAttribute(){
        return UserContracts::where('user_id',$this->user_id)->first();
    }
    public function getUserAttribute(){
        return User::where('id',$this->assigned_to)->first();
    }

    public function getDayAttribute(){
        $days       = ['MON','TUES','WED','THURS','FRI','SAT','SUN'];
        $today      = strtoupper(date('D', strtotime($this->timesheet_date)));
        if ($today === 'TUE') {
            return 'TUES';
        } elseif ($today === 'THU') {
            return 'THURS';
        } else {
            $day_index = array_search($today, $days);
            if ($day_index !== false) {
                return $day = $days[$day_index];
            } 
        }
    }

    public function hourcode(){
        return $this->hasMany(TimesheetOfficeExtraHours::class, 'tid', 'tid');
    }

   

    public function getApprovalAttribute(){
        return TimesheetOfficeWeekendStatus::where(['weekend_start_date'=>$this->timesheet_date,'user_id'=>$this->user_id])->first();
    }
}