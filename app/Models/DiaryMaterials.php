<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DiaryMaterials extends Model{
    protected $fillable = [
        'supplier_id',
        'product_id',
        'project_id',
        'category_id',
        'unit',
        'docket_file',
        'notes',
        'diary_date',
        'submitted_by',
        'diary_id',
        'docket_number',
        'docket',
        'confirm_qty',
        'confirm_quality',
        'created_by',
        'updated_by',
        'status',
    ];
    protected $appends = ['code_data'];

    protected $hidden = [];

    public function getHidden()
    {
        if (request()->is('api/*')) {
            return array_merge($this->hidden, ['updated_by']);
        }

        return $this->hidden;
    }

    public function getCodeDataAttribute()
    {
        return $this->hasMany(DiaryMaterialCodes::class, 'mid', 'id')->first();
    }
    public function codeqty()
    {
        return $this->hasMany(DiaryMaterialCodes::class, 'mid', 'id');
    }

    public function supplier()
    {
        return $this->belongsTo(SupplierCategories::class, 'supplier_id');
    }
    public function projectmaterial()
    {
        return $this->belongsTo(DiaryProducts::class, 'product_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }
    public function submittedBy()
    {
        return $this->belongsTo(User::class, 'submitted_by', 'id');
    }

    public function productData(){
         return $this->belongsTo(DiaryProducts::class, 'product_id', 'id');
    }

    public function diaryProductCategories(){
        return $this->belongsTo(DiaryProductCategories::class, 'category_id', 'id');
    }
    public function units(){
        return $this->belongsTo(Units::class, 'unit', 'id');
    }
    
}
