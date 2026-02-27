<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Leaves extends Model
{
    protected $appends = array('status_title','type','assign_name');
    protected $fillable = [
        'user_id','apply_date','leave_type','leave_date','leave_return_date','no_of_days','message','certificate','signature','assigned_to','is_publish','status','user_signature'
    ];

    public function getTypeAttribute(){
		if($this->leave_type == 1){
		return 'Annual leave';
		} else if($this->leave_type == 2){
			return 'Sick leave';
		}
    }

    public function getAssignNameAttribute(){
      	return getUserName($this->user_id);
    }

    public function getStatusTitleAttribute(){
		if($this->status == 0){
			$l_status = 'To Be Approved';
		}
		else if($this->status == 1){
			$l_status = 'Approved';
		}
		else if($this->status == 2){
			$l_status = 'Reject';
		}
      	return $l_status;
    }

    public function certificates(){
        return $this->hasMany(LeavesCertificates::class,'lid','id');
    }

    public function manager(){
        return $this->hasOne(User::class,'id','assigned_to');
    }

    public function leavestatus(){
        return $this->hasOne(LeavesStatus::class,'leave_id','id')->orderBy('id', 'DESC');
    }

    public function leaveaction()
    {
        return $this->hasOne(LeavesStatus::class, 'leave_id', 'id')->latest();
    }

    public function user()
    {
        return $this->hasOne(User::class, 'id', 'user_id');
    }

    public function assignedTo()
    {
        return $this->hasOne(User::class, 'id', 'assigned_to');
    }


}

