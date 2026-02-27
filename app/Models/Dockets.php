<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dockets extends Model
{
    use HasFactory;
    protected $fillable = [
        'invoice_id',
        'project_number',
        'docket_number',
        'docket_date',
        'supplier',
        'job_code',
        'sub_contractor',
        'submitted_date',
        'notes',
        'category',
        'is_invoice',
        'docket_file',
        'e_signature_file',
        'approval_e_signature_file',
        'manager_id',
        'status',
        'created_by',
        'updated_by',
    ];



   

    public function getCreatedByAttribute($value){

        if (request()->is('api/*')) {

         return getUserName($value);

        }else{

            return $value;

        }

    }



    public function getSupplierAttribute($value){

        if (request()->is('api/*')) {

         return SupplierCategories::find($value)->name;

        }else{

            return $value;

        }

    }

    public function getJobCodeAttribute($value)

    {

        if (request()->is('api/*')) {

            $jobNumbers = [

                ['value' => 1, 'label' => 'PSV001'],

                ['value' => 2, 'label' => 'PSV002'],

                ['value' => 3, 'label' => 'PSV003'],

                ['value' => 4, 'label' => 'PSV004'],

            ];

            

            $code = collect($jobNumbers)->firstWhere('value', $value);

            if ($code) {

                return $code['label'];

            }

        }

        return $value;
    }

    public function supplier_name()
    {
        return $this->belongsTo(SupplierCategories::class,'supplier','id');
    }

    public function sub_contractors()
    {
        return $this->belongsTo(SubContractors::class,'sub_contractor','id');
    }

    public function assigned_to()
    {
        return $this->belongsTo(User::class,'manager_id','id');
    }

}

