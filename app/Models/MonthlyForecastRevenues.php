<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MonthlyForecastRevenues extends Model{
    protected $fillable = [
        'forecast_id','year','month','forecast_claim','forecast_claim_value','actual_month_claim','forecast_actual_difference'
    ];

}
