<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExtensionTime extends Model{
    protected $table    = 'extension_of_time';
    protected $fillable = [
        'project_id',
        'principal',
        'neo_eot_no',
        'case_of_delay',
        'number_of_day',
        'original_date_practical_completion',
        'revised_date_practical_completion',
        'is_variation',
        'variation_no',
        'name',
        'title',
        'user_signature',
        'client_representative',
        'signed',
        'approve_days',
        'date_of_apporoval',
        'step',
        'status',
        'created_by',
        'updated_by',
    ];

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

    public function project(){
        return $this->belongsTo(Projects::class, 'project_id', 'id');
    }


}
