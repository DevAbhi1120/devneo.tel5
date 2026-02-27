<?php



namespace App\Models;



use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;



class SubContractors extends Model

{

    use HasFactory;

    protected $table    = 'sub_contractors';

    protected $fillable = [

        'business_name',

        'business_name_other',

        'rep_name',

        'subcontractor_asset_id',

        'type_of_work',

        'type_of_work_other',

        'is_docket',

        'status',

        'created_by',

        'updated_by',

    ];



    protected $appends = ['docket_message'];



    public function sub_business_name (){
        return $this->belongsTo(SubcontractorNameList::class,'business_name','id'); // links this->course_id to courses.id
    }

    public function sub_work_type(){

        return $this->belongsTo(SubcontractorTypeWork::class,'type_of_work','id'); // links this->course_id to courses.id



    }



    public function getDocketMessageAttribute(){

        if($this->is_docket == 1){

            return 'Please attach all relevant dockets to check against invoices.';

        }else{

            return '';

        }

        

    }



    public function getBusinessNameAttribute($value){

        if (request()->is('api/*')) {

            $title = SubcontractorNameList::find($value);

            if($title){

                return $title->name;

            }else{

                return '';

            }

            

        }else{

            return $value;

        }

    }

    public function getBusinessNameOtherAttribute($value){

        if (request()->is('api/*')) {

            $title = SubcontractorNameList::find($value);

            if($title){

                return $title->name;

            }else{

                return '';

            }

            

        }else{

            return $value;

        }

    }

    public function getTypeOfWorkOtherAttribute($value){

        if (request()->is('api/*')) {

            $title = SubcontractorTypeWork::find($value);

            if($title){

                return $title->name;

            }else{

                return '';

            }

            

        }else{

            return $value;

        }

    }



    public function getTypeOfWorkAttribute($value){

        if (request()->is('api/*')) {

            $title = SubcontractorTypeWork::find($value);

            if($title){

                return $title->name;

            }else{

                return '';

            }

            

        }else{

            return $value;

        }

    }



}

