<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailyFormVisitor extends Model
{
    protected $table="daily_form_visitors";
    protected $fillable = [
        'daily_form_id',
        'visitor_name',
        'visitor_organisation',
        'time_in',
        'time_out',
        'variations',
    ];

}
