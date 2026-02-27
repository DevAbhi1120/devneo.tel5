<?php

namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;

class SupplierCategories extends Model{
    protected $fillable = [
        'name',
        'status',
    ];
       
    protected $appends = ['supplier_count'];
    public function getSupplierCountAttribute()
    {
        return Supplier::where('id',$this->id)->count();
    }
}