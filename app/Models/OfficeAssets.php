<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OfficeAssets extends Model
{

    use HasFactory;

    protected $table="office_asset_register";
    protected $fillable = [
        'asset_type',
        'asset_id',
        'assist_code',
        'assigned_to',
        'status',
        'employee_name',
        'returned_date',
        'effective_date',
        'date_to_employee',
        'returned_date',
        'rate',
        'attachment',
        'notes',
    ];

    public function officeAssetType()
    {
        return $this->belongsTo(OfficeAssetTypes::class, 'asset_type');
    }

}