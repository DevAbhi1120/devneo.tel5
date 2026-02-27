<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContractAdjustment extends Model
{

    use HasFactory;

    protected $table="contract_adjustment";
    protected $fillable = [
        'employee_name',
        'reason_for_adjustment',
        'other_reason',
        'supporting_narration',
        'payment_type',
        'revised_payment',
        'proposed_condition',
        'effective_date',
        'proposed_by_id',
        'to_be_approved_id',
        'date',
        'signature'
    ];

}