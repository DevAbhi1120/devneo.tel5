<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClaimProgressSchedules extends Model
{
    use HasFactory;
    protected $fillable = [
        'project_id',
        'period_end',
        'total_amount_claim',
        'invoice_total',
        'user_signature',
        'applied_date',
        'created_by',
        'updated_by',
    ];

    public function approval_variation(){
        return $this->hasMany(ClaimApprovalVariations::class, 'cid', 'id');
    }

    public function less_certified_claim(){
        return $this->hasMany(LessCertifiedClaims::class, 'cid', 'id');
    }

    public function claim_progress_schedule_list(){
        return $this->hasMany(ClaimProgressScheduleList::class, 'claim_id', 'id');
    }
}

