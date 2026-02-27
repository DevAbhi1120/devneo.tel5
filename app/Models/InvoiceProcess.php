<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
// use Illuminate\Database\Eloquent\SoftDeletes;


class InvoiceProcess extends Model
{

    // use SoftDeletes;

    protected $table    = 'invoice_process';
    protected $fillable = [
        'invoice_path',
        'date_entered',
        'due_date',
        'entered_by',
        'received_via',
        'invoice_date',
        'supplier_name',
        'invoice_number',
        'invoice_value',
        'invoice_ex_gst',
        'term',
        'other_term',
        'assigned_to',
        'paid_date',
        'comment',
        'step',
        'status',
        'invoice_status',
        'total_invoice_amount',
        'approved_status',
        'material_list',
        'upload_relevant_documents',
        'project_number',
        'invoice_e_signature',
        'dispute_files',
        'dispute_payment_type',
        'approved_value',
        'due_value',
        'credit_value',
        'approve_credit_amount',
        'approved_e_signature',
        'payment_note',
        'notes',
        'new_claim_value',
        'new_approved_amount',
        'docket_upload',
        'diary_upload',
        'purchase_order_upload',
        'e_signature_credit',
        'manager_signature',
        'work_purchase_no',
        'created_by',
        'updated_by',
    ];

    protected $appends = ['category_data', 'docket', 'approval_status'];

    protected $casts = [

        'material_list' => 'array',

    ];


    public function invoiceDataCategories()
    {
        return $this->hasMany(InvoiceDataCategories::class, 'invoice_id', 'id');
    }

    public function getApprovalStatusAttribute()
    {
        if (request()->is('api/*')) {
            return (string) $this->attributes['status'];
        }
    }
    public function getDocketAttribute()
    {
        $docket_ids =   InvoiceDockets::where('invoice_id', $this->id)->pluck('docket_id')->toArray();
        if (is_array($docket_ids) && count($docket_ids) > 0) {
            return implode(",", $docket_ids);
        }
    }

    public function getDiaryAttribute()
    {
        $diary_ids =   InvoiceDiaries::where('invoice_id', $this->id)->pluck('diary_id')->toArray();
        if (is_array($diary_ids) && count($diary_ids) > 0) {
            return implode(",", $diary_ids);
        }
    }

    public function project_category_Data()
    {
        return $this->belongsTo(InvoiceDataCategories::class, 'id', 'invoice_id');
    }
    public function getCategoryDataAttribute()
    {
        $category_data  = InvoiceDataCategories::where('invoice_id', $this->id)->get();
        $items          = [];
        foreach ($category_data as $key => $row) {

            $type = $row->type;
            if ($type == 1) {
                $plant = ProjectPlants::find($row->category_id);
                if ($plant) {
                    $items[] = [
                        'id' => $plant->id,
                        'category_id' => $row->id,
                        'label' => $plant->plant_id,
                        'value' => $row->price,
                        'type' => 1,
                        'code_id' => $row->code_id,
                        'code_name' => $row->code_name,
                        'code_type' => $row->code_type,
                        'project_id' => $row->project_id,
                        'job_id' => $row->job_id,
                        'job_code' => $row->job_code
                    ];
                }
            } elseif ($type == 2) {
                $material = ProjectMaterials::find($row->category_id);

                if ($material) {
                    $items[] = [
                        'id' => $material->id,
                        'category_id' => $row->id,
                        'label' => $material->item,
                        'value' => $row->price,
                        'type' => 2,
                        'code_id' => $row->code_id,
                        'code_name' => $row->code_name,
                        'code_type' => $row->code_type,
                        'project_id' => $row->project_id,
                        'job_id' => $row->job_id,
                        'job_code' => $row->job_code
                    ];
                }
            } elseif ($type == 3) {
                $sub_contractor = SubContractors::find($row->category_id);

                if ($sub_contractor) {
                    $items[] = [
                        'id' => $sub_contractor->id,
                        'category_id' => $row->id,
                        'label' => $sub_contractor->business_name,
                        'value' => $row->price,
                        'type' => 3,
                        'code_id' => $row->code_id,
                        'code_name' => $row->code_name,
                        'code_type' => $row->code_type,
                        'project_id' => $row->project_id,
                        'job_id' => $row->job_id,
                        'job_code' => $row->job_code
                    ];
                }
            }
        }

        return $items;
    }

    /**
     * Get the supplier that owns the InvoiceProcess
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function supplier()
    {
        return $this->belongsTo(SupplierCategories::class, 'supplier_name', 'id');
    }

    public function getInvoicePathAttribute($value)
    {
        if (request()->is('api/*')) {
            $fileName           = 'invoice/' . $this->created_by . '/entering_process/' . $value;
            $url                = Storage::url($fileName);
            return url($url);
        } else {
            return $value;
        }
    }
    public function getAssignedToAttribute($value)
    {
        if (request()->is('api/*')) {
            return getUserName($value);
        } else {
            return $value;
        }
    }
    public function getStatusAttribute($value)
    {
        if (request()->is('api/*')) {

            if ($value == 1) {
                $status = "Submit to pre approval";
            } else if ($value == 2) {
                $status = "Submit to approval";
            } else if ($value == 3) {
                $status = "Approved";
            } else if ($value == 4) {
                $status = "Disputed";
            } else if ($value == 5) {
                $status = "Credit pending";
            } else if ($value == 6) {
                $status = "Void";
            }
            return $status;
        } else {
            return $value;
        }
    }
    public function getTermAttribute($value)
    {
        if (request()->is('api/*')) {
            return getSelectedPaymentTerm($value);
        } else {
            return $value;
        }
    }
    public function getEnteredByAttribute($value)
    {
        if (request()->is('api/*')) {
            return getUserName($value);
        } else {
            return $value;
        }
    }

    public function getSupplierNameAttribute($value)
    {
        if (request()->is('api/*')) {
            $supplier = SupplierCategories::find($value);
            if ($supplier) {
                return $supplier->name;
            }
        } else {
            return $value;
        }
    }
}
