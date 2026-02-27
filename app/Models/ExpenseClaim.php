<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExpenseClaim extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'date_of_purchase',
        'supplier_id',
        'project_id',
        'description',
        'value_inc_gst',
        'value_exc_gst',
        'receipt_file_path',
        'project_number',
        'project_code',
        'asset_number',
        'office_code',
        'upload_photo',
        'e_signature_upload',
        'status',
        'assigned_to',
        'approved_by',
        'approved_at',
        'is_xero_synced',
        'xero_invoice_id',
        'approved_e_signature_upload',
    ];

    protected $casts = [
        'date_of_purchase' => 'date',
        'approved_at' => 'datetime',
        'is_xero_synced' => 'boolean',
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class,'supplier_id','id');
    }

    public function project()
    {
        return $this->belongsTo(Projects::class,'project_id','id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function submited_by()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
