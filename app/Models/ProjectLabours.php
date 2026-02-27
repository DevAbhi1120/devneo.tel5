<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectLabours extends Model{
    protected $fillable = [
        'project_id',
        'user_id',
        'name',
        'employment_type',
        'employer_type',
        'position',
        'rate',
        'employer_supplier',
        'add_to_diary',
        'labour_type',
        'labour_agency',
        'region_id',
    ];

    public function getEmployerTypeAttribute($value){
        if (request()->is('api/*')) {
            if($value == 1){
                return 'Office Staff';
            }else{
                return 'Field Staff';
            }
        }else{
            return $value;
        }
    }

    public function getPositionAttribute($value){
        if (request()->is('api/*')) {
            $position = LabourPositions::find($value);
            if($position){
                return $position->name;
            }else{
                return '';
            }
        }else{
           return $value;
        }
    }


    public function employment(){
        return $this->belongsTo(UserEmploymentTypes::class, 'employment_type', 'id');
    }
    public function supplier(){
        return $this->belongsTo(SupplierCategories::class, 'employer_supplier', 'id');
    }

    public function employer_position(){
        return $this->belongsTo(LabourPositions::class, 'position', 'id');
    }

    public function project(){
        return $this->belongsTo(Projects::class, 'project_id', 'id');
    }



}
