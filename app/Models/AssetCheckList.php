<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssetCheckList extends Model
{
    use HasFactory;

    protected $table = 'asset-checklist';

    protected $fillable = [
        'id',
        'user_id',
        'last_name',
        'emp_date',
        'company_car',
        'fuel_card',
        'merchant_card',
        'tools',
        'dongle',
        'mobile_phone',
        'laptop',
        'tablet',
        'credit_card',
        'office_key',
        'supporting_doc',
        'completed_by_first_name',
        'completed_by_last_name',
        'completed_by_signature',
        'completed_by_date',
        'employee_signature',
        'employee_date',
        'created_at',
        'updated_at'
    ];

    public $timestamps = true;

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
