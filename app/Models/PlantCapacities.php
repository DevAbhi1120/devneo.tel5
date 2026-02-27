<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlantCapacities extends Model
{
    use HasFactory;
    protected $table    = 'plant_capacities';
    protected $fillable = [
        'name',
        'plant_type_id',
        'status',
    ];


    public function type(){
        return $this->hasOne(PlantTypes::class, 'id', 'plant_type_id');
    }
}
