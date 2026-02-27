<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class DiaryPlants extends Model{
    protected $fillable = [
        'supplier_id',
        'asset_id',
        'description',
        'qty',
        'type',
        'rate',
        'notes',
        'diary_date',
        'diary_id',
        'project_id',
        'submitted_by',
        'created_by',
        'updated_by',
        'prestart',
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
        return $this->hasMany(DiaryPlantsCodes::class, 'pid', 'id')->first();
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

    public function hourqty()
    {
        return $this->hasMany(DiaryPlantsCodes::class, 'pid', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public function supplier()
    {
        return $this->belongsTo(SupplierCategories::class, 'supplier_id');
    }
    public function asset()
    {
        return $this->belongsTo(Assets::class, 'asset_id');
    }
    public function submittedBy()
    {
        return $this->belongsTo(User::class, 'submitted_by', 'id');
    }
}