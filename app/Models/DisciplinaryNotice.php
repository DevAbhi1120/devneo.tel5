<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DisciplinaryNotice extends Model
{

    use HasFactory;

    protected $table="disciplinary_notice";
    protected $fillable = [
        'employee_name',
        'date',
        'disciplinary_action_by',
        'to_be_reviewed_by',
        'event_narration',
        'displinary_action',
        'remediation_narration',
        'employee_email',
        'hr_sign',
        'employee_sign',
    ];

}