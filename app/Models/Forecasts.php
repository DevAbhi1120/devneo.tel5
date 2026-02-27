<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Forecasts extends Model{
    protected $fillable = [
        'description_id','contract_value','budget_value','sub_total','gst','total','total_percentage','total_actual_claim','status'
    ];

    public function monthRevenues()
    {
        return $this->hasMany(MonthlyForecastRevenues::class, 'forecast_id', 'id');
    }

    public function project()
    {
        return $this->belongsTo(Projects::class, 'description_id', 'id');
    }


}
