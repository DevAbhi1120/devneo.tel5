<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DiaryForms extends Model
{
    protected $table="diary_forms";
    protected $fillable = [
        'weather_conditions',
        'submitted_by',
        'diary_date',
        'diary_id',
        'project_id',
        'created_by',
        'updated_by',
        'number_of_personals',
        'prestart_meeting',
        'staff_inductions',
        'incident_reports',
        'toolbox_meeting',
        'site_audit',
        'plant_movement_report',
        'weekly_site_inspection',
        'variations',
        'summary_of_day',
        'other_comment',
        'visitor_name',
        'visitor_organisation',
        'visitor_time_in',
        'visitor_time_out',

    ];

    public function user(){
        return $this->hasOne(User::class, 'id', 'created_by');
    }

    public function formType(){
        return $this->hasOne(UserForms::class, 'form_id', 'id');
    }

    function daily_form_visitors(){

        return $this->hasMany(DailyFormVisitor::class, 'daily_form_id', 'id');

    }

}
