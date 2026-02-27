<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlantTypes extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'status',
    ];

    protected $appends = [
        'plant_capacity',
    ];

    public function getPlantCapacityAttribute()
    {
        return $this->plantCapacities()->get();
    }

    public function plantCapacities()
    {
        return $this->hasMany(PlantCapacities::class, 'plant_type_id', 'id');
    }
}
