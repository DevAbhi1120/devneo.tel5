<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CheckList extends Model
{
    use HasFactory;

    protected $table = 'checklist';

    protected $fillable = [
        'id',
        'user_id',
        'last_name',
        'emp_date',
        'manager_notified',
        'car_returned',
        'fuel_card_returned',
        'merchant_card_returned',
        'tools_returned',
        'doungle_returned',
        'phone_returned',
        'laptop_returned',
        'tablet_returned',
        'credit_card_returned',
        'office_key_returned',
        'payroll_notified',
        'survey_offered',
        'it_notified',
        'emp_terminated',
        'supporting_doc',
        'completed_by_first_name',
        'completed_by_last_name',
        'completed_by_signature',
        'completed_by_date',
        'created_at',
        'updated_at'
    ];

    public $timestamps = true;

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
