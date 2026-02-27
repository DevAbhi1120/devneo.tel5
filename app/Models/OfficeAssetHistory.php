<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OfficeAssetHistory extends Model
{

    use HasFactory;

    protected $table="office_asset_history";
    protected $fillable = [
        'office_asset_id',
        'date',
        'status',
        'assigned_to',
    ];

   

}