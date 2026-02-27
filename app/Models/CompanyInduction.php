<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyInduction extends Model
{

    use HasFactory;

    protected $table="company_induction";
    protected $fillable = [
        'employee_name',
        'date_of_induction',
        'emp_com_date',
        'induction_conducted_by',
        'bank_details_provided',
        'tax_file_number',
        'superannuation',
        'neo_policies',
        'neo_hseq_procedure',
        'app_demonstration',
        'uniform_provided',
        'office_alarm_system',
        'vehicle_handover',
        'employee_email',
        'inductor_sign',
        'employee_sign'
    ];

}