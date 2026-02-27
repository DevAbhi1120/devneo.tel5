<?php

namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;

class ClaimPaymentSummaries extends Model{
    protected $fillable = [
        'project_id',
        'claim_date',
        'claim_number',
        'claim_period',
        'value_inc_gst',
        'value_exc_gst',
        'gst',
        'due_date',
        'amount_paid',
        'created_by',
        'updated_by',
        'status',
    ];
       
    /**
     * Get the user associated with the gst rates
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function gst_rate()
    {
        return $this->hasOne(GstRates::class, 'id', 'gst');
    }
}