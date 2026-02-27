<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectPlants extends Model{
    protected $fillable = [
        'project_id',
        'plant_id',
        'plant_type',
        'plant_capacity',
        'registration_number',
        'registration_expiry_date',
        'make_of_asset',
        'model_of_asset',
        'plant_name',
        'plant_code',
        'supplier',
        'unit',
        'rate',
        'is_docket',
        'add_to_diary',
    ];

    protected $appends = ['plant_unit'];

    public function supplier_item(){
        return $this->hasOne(SupplierCategories::class, 'id', 'supplier');
    }

    public function asset(){
        return $this->hasOne(Assets::class, 'id', 'plant_id');
    }
    public function plant(){
        return $this->hasOne(Assets::class, 'id', 'plant_id');
    }
    public function type(){
        return $this->hasOne(AssetTypes::class, 'id', 'plant_type');
    }

    public function project(){
        return $this->belongsTo(Projects::class, 'project_id', 'id');
    }

    public function getPlantCapacityAttribute($value){
        if (request()->is('api/*')) {
            $capacity           = PlantCapacities::find($value);
            return $capacity->name ?? '';
        }else{
            return $value;
        }
    }


    public function getSupplierAttribute($value){
        if (request()->is('api/*')) {
            $supplier           = SupplierCategories::find($value);
            return $supplier->name ?? '';
        }else{
            return $value;
        }
    }

    public function getPlantIdAttribute($value){
        if (request()->is('api/*')) {
            $asset           = Assets::find($value);
            return $asset->asset_number ?? '';
        }else{
            return $value;
        }
    }
    public function getPlantTypeAttribute($value){
        if (request()->is('api/*')) {
            $type           = PlantTypes::find($value);
            return $type->name ?? '';
        }else{
            return $value;
        }
    }

    public function getUnitAttribute($value){
        if (request()->is('api/*')) {
            $unit           = Units::find($value);
            return $unit->name ?? '';
        }else{
            return $value;
        }
    }

    public function getPlantUnitAttribute(){
        $unit           = Units::find($this->unit);
        return $unit->name ?? '';
    }
}


