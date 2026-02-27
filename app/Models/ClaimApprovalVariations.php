<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClaimApprovalVariations extends Model
{
    use HasFactory;

    protected $fillable = [
        'cid',
        'revised_contract_value',
        'project_variation_date',
        'value_of_work_completed',
    ];

    
    
}
