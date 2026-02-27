<?php

namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;

class ProjectClaimsInvoiceSummaries extends Model{
    protected $table    = 'project_claims_invoice_summaries';
    protected $fillable = [
        'claim_invoice_id',
        'qty',
        'description',
        'unit',
        'rate',
        'value',
    ];
       
   
}