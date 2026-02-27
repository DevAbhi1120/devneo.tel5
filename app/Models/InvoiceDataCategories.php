<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceDataCategories extends Model{
    protected $fillable = [
        'invoice_id',
        'category_id',
        'price',
        'type',
        'code_id',
        'code_name',
        'code_type',
        'project_id',
        'job_id',
        'job_code',
        'tax_rate',
    ];

    public function categoryData(){
        return $this->hasOne(InvoiceProcess::class, 'invoice_id', 'id');
    }
}
