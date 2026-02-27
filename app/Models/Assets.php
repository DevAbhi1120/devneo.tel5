<?php



namespace App\Models;

 

use Illuminate\Database\Eloquent\Model;



class Assets extends Model{

    protected $fillable = [

        'asset_type',

        'asset_capacity',

        'asset_number',

        'asset_name',

        'asset_code',

        'supplier',

        'registration_number',

        'registration_expiry_date',

        'asset_description',

        'make_of_asset',

        'model_of_asset',

        'unit',

        'rate',

        'year_of_manufacture',

        'created_by',

        'updated_by',

        'status',

    ];

    public function getAssetCapacityAttribute($value){

        if (request()->is('api/*')) {

            $capacity           = PlantCapacities::find($value);

            return $capacity->name;

        }else{

            return $value;

        }

    }

    public function getSupplierAttribute($value){

        if (request()->is('api/*')) {

            $supplier           = SupplierCategories::find($value);

            return $supplier->name;

        }else{

            return $value;

        }

    }

     public function getAssetTypeAttribute($value){

        if (request()->is('api/*')) {

            $type           = PlantTypes::find($value);

            return $type->name;

        }else{

            return $value;

        }

    }

    /**
     * Get the unit name for the API.
     */
    public function getUnitAttribute($value)
    {
        if (request()->is('api/*')) {
            $unit = Units::find($value);
            return $unit ? $unit->name : null;
        } else {
            return $value;
        }
    }

    public function documents()

    {

        return $this->hasMany(AssetDocuments::class, 'aid', 'id');

    }

    



    /**

     * Get the user that owns the Asset Type

     *

     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo

     */

    public function type(){

        return $this->belongsTo(PlantTypes::class, 'asset_type', 'id');

    }

    public function capacity(){

        return $this->belongsTo(PlantCapacities::class, 'asset_capacity', 'id');

    }

    public function supplier_cat(){

        return $this->belongsTo(SupplierCategories::class, 'supplier', 'id');

    }


     /**
     * Relationship: Get the related unit for this asset.
     */
    public function units()
    {
        return $this->belongsTo(Units::class, 'unit', 'id');
    }



}