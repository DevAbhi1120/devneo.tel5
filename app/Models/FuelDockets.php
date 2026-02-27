<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FuelDockets extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'date_of_purchase',
        'time_of_purchase',
        'name_on_card',
        'card_last_digit',
        'supplier_id',               
        'service_station_location',
        'project_id',                
        'asset_filled',
        'asset_number',
        'registration_number',
        'multiple_purchase',         
        'fuel_type',
        'litres',
        'cost',
        'odometer_reading',
        'upload_photo_of_receipt',
        'notes',
        'status',
        'created_by',
        'updated_by',
    ];

    public function getCreatedByAttribute($value){
        if (request()->is('api/*')) {
            return getUserName($value);
        }else{
            return $value;
        }
    }

    public function getSupplierAttribute($value){
        if (request()->is('api/*')) {
            return SupplierCategories::find($value)->name;
        }else{
            return $value;
        }
    }

    public function getJobCodeAttribute($value)
    {
        if (request()->is('api/*')) {
            $jobNumbers = [
                ['value' => 1, 'label' => 'PSV001'],
                ['value' => 2, 'label' => 'PSV002'],
                ['value' => 3, 'label' => 'PSV003'],
                ['value' => 4, 'label' => 'PSV004'],
            ];
            $code = collect($jobNumbers)->firstWhere('value', $value);
            if ($code) {
                return $code['label'];
            }
        }
        return $value;
    }

    public function supplier_name()
    {
        return $this->belongsTo(Supplier::class,'supplier_id','id');
    }

    public function project_number()
    {
        return $this->belongsTo(Projects::class,'project_id','id');
    }
}

