<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DiaryLabours extends Model
{
    protected $fillable = [
        'employee_id',
        'start_time',
        'break_time',
        'hour',
        'finish',
        'travel',
        'notes',
        'supplier_id',
        'diary_date',
        'submitted_by',
        'diary_id',
        'project_id',
        'labour_type',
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
        // Load the related DiaryLabourCodes using the hasMany relationship
        return $this->hasMany(DiaryLabourCodes::class, 'did', 'id')->first();
    }

    public function getSupplierIdAttribute($value)
    {
        if (request()->is('api/*')) {
            $supplier = SupplierCategories::find($value);
            return $supplier ? $supplier->name : '';
        }
        return $value;
    }



    public function getAllowanceAttribute($value)
    {
        if (request()->is('api/*')) {
            return allowanceData($value);
        }
        return $value;
    }

    public function hourcode()
    {
        return $this->hasMany(DiaryLabourCodes::class, 'did', 'id');
    }


    // Define the relationships
    public function user()
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public function supplier()
    {
        return $this->belongsTo(SupplierCategories::class, 'supplier_id');
    }

    public function submittedBy()
    {
        return $this->belongsTo(User::class, 'submitted_by', 'id');
    }

    // Define the one-to-many relationship with DiaryLabourCodes
    public function labourCodes()
    {
        return $this->hasMany(DiaryLabourCodes::class, 'did', 'id');
    }
}
