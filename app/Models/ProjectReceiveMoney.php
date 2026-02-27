<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;


class ProjectReceiveMoney extends Model
{
    use HasFactory;
    protected $fillable = [
        'supplier',
        'detail',
        'transaction_date',
        'value',
        'from',
        'value_ex_gst',
        'total_amount',
        'notes',
        'created_by',
        'updated_by'
    ];

    protected $appends = ['category_data','document'];
    public function supplier_name(){
        return $this->belongsTo(SupplierCategories::class,'supplier','id');
    }

    public function getCategoryData(){
        $categoryData=$this->hasMany(ProjectReceiveMoneyDataCategories::class, 'receive_money_id', 'id');
        return $categoryData;
    }

    public function documents(){
        return $this->hasMany(ProjectReceiveMoneyDocuments::class, 'receive_id', 'id');
    }


}
