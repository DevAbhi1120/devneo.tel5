<?php

namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;

class TimesheetOfficeExtraHours extends Model{
    protected $fillable =   [
                                'tid',
                                'job_code',
                                'hours_to_code',
                                'type',
                            ];
   

}