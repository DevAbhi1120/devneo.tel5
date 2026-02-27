<?php

namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;

class FrequencyPayments extends Model{
    protected $fillable = [
        'name',
        'status',
    ];
       
    protected $appends = ['payment_rule_count'];
    public function getPaymentRuleCountAttribute()
    {
        return PaymentRules::where('id',$this->id)->count();
    }
}