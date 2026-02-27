<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DiarySubcontractors extends Model{

    protected $table="diary_subcontractors";
    protected $fillable = [
        'subcontractor_id',
        'assets_id',
        'work_type',
        'unit',
        'docket',
        'docket_file',
        'submitted_by',
        'diary_date',
        'diary_id',
        'project_id',
        'notes',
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
        return $this->hasMany(DiarySubcontractorCodes::class, 'sid', 'id')->first();
    }
    public function getSupplierIdAttribute($value){
        if (request()->is('api/*')) {
            $supplier = SupplierCategories::find($value);
            if($supplier){
                return $supplier->name;
            }else{
                return '';
            }
        }else{
            return $value;
        }
    }


    public function getTypeAttribute($value){
        if (request()->is('api/*')) {
            return DiaryPlantType($value);
        }else{
            return $value;
        }
    }


    public function getAssetIdAttribute($value){
        if (request()->is('api/*')) {
            $asset = Assets::find($value);
            if($asset){
                return $asset->asset_number;
            }else{
                return '';
            }
        }else{
            return $value;
        }
    }
    /**
     * Get all of the diary code and hours for the DiaryLabourCodes
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function hourqty()
    {
        return $this->hasMany(DiarySubcontractorCodes::class, 'sid', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public function subcontractor()
    {
        return $this->belongsTo(SubcontractorNameList::class, 'subcontractor_id');
    }
    public function asset()
    {
        return $this->belongsTo(Assets::class, 'assets_id');
    }

    public function workType()
    {
        return $this->belongsTo(SubcontractorTypeWork::class, 'work_type');
    }

    public function submittedBy()
    {
        return $this->belongsTo(User::class, 'submitted_by', 'id');
    }

    public function units(){
        return $this->belongsTo(Units::class, 'unit', 'id');
    }
}

