<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Variation extends Model{
    protected $table    = 'variation';
    protected $fillable = [
        'project_id',
        'principal',
        'neo_var_no',
        'client_var_no',
        'sep_portion',
        'rfi_ref_no',
        'variation_description_location',
        'total_variation_claim',
        'approved_value',
        'eot_no',
        'claim_no',
        'number_of_day',
        'supervison_recovery',
        'supervison_recovery_above',
        'prepared_by',
        'user_signature',
        'date_approval',
        'created_by',
        'updated_by',
        'step',
        'status',
    ];

    public function variation_value(){
        /**
         * Get all of the values for the Variation
         *
         * @return \Illuminate\Database\Eloquent\Relations\HasMany
         */
        return $this->hasMany(VariationValues::class, 'variation_id', 'id');

    }

    public function getStatusAttribute($value){
        if (request()->is('api/*')) {
            if($value == 1){
                $status                         = 'Pending';
            }else if($value == 2){
                $status                         = 'Approved';
            }else if($value == 3){
                $status                         = 'Processed';
            }else if($value == 4){
                $status                         = 'Paid';
            }else if($value == 5){
                $status                         = 'Overdue';
            }else if($value == 6){
                $status                         = 'Part-Paid';
            }else if($value == 7){
                $status                         = 'Pending';
            }
            return $status;
        }else{
            return $value;
        }
    }

    public function project_data(){
        return $this->belongsTo(Projects::class,'project_id','id');
    }
}
