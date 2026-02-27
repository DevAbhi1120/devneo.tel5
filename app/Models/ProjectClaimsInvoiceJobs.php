<?php

namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;

class ProjectClaimsInvoiceJobs extends Model{
    protected $table    = 'project_claims_invoice_jobs';
    protected $fillable = [
        'claim_invoice_id',
        'job_id',
        'job_code',
        'payment_term',      
        'payment_term_other',      
    ];
}