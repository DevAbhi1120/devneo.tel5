<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model{
    protected $table    = 'supplier';
    protected $fillable = [
        'supplier_category',
        'supplier_name',
        'supplier_email',
        'supplier_phone',
        'supplier_address',
        'supplier_abn',
        'supplier_bank_name',
        'supplier_bsb_no',
        'supplier_account_number',
        'supplier_branch',
        'supplier_account_name',
        'supplier_bank_email',
        'payment_term',
        'supplier_notes',
        'supplier_representative',
        'supplier_rank',
        'created_by',
        'updated_by',
        'status',
    ];

    public function category(){
        return $this->belongsTo(SupplierCategories::class, 'supplier_category', 'id');
    }

    public function supplierNominateCategory(){
        return $this->belongsTo(SupplierNominateCategory::class, 'supplier_category', 'id');
    }
}