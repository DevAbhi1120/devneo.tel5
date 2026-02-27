<?php



namespace App\Models;

 

use Illuminate\Database\Eloquent\Model;



class ProjectMaterials extends Model{

    protected $fillable = [

        'project_id',

        'item',

        'supplier',

        'unit',

        'rate',

        'is_docket',

        'add_to_diary',

        'category_id',

    ];



    protected $appends = ['material_unit'];



    public function supplier_item(){

        return $this->hasOne(SupplierCategories::class, 'id', 'supplier');

    }

    public function getSupplierAttribute($value){

        if (request()->is('api/*')) {

            $supplier           = SupplierCategories::find($value);

            return $supplier->name ?? '';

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



    public function getMaterialUnitAttribute(){

        if (request()->is('api/*')) {

            return $this->unit;

         }else{

            $unit           = Units::find($this->unit);

            if($unit->name){

                return ucfirst($unit->name);

            }else{

                return '';

            }

        }

       

    }

}