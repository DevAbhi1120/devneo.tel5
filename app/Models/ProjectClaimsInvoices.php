<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectClaimsInvoices extends Model{
    protected $table    = 'project_claims_invoices';
    protected $fillable = [
        'project_id',
        'invoice_no',
        'supplier_id',
        'invoice_date',
        'work_purchase_no',
        'sub_total',
        'gst',
        'status',
        'total',
        'created_by',
        'updated_by',
    ];
    protected $appends = ['project_number'];

    public function getProjectNumberAttribute(){
        if (request()->is('api/*')) {
            $project = Projects::find($this->project_id);
            if($project){
                return $project->project_number;
            }
        }else{
            $value;
        }
    }

    function jobs(){
        return $this->hasMany(ProjectClaimsInvoiceJobs::class, 'claim_invoice_id', 'id');
    }

    function summary(){
        return $this->hasMany(ProjectClaimsInvoiceSummaries::class, 'claim_invoice_id', 'id');
    }

    public function project(){
        return $this->belongsTo(Projects::class, 'project_id', 'id');
    }

}
