<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectDirectDebitDataCategories extends Model
{
    use HasFactory;
    protected $fillable = [
        'debit_id',
        'category_id',
        'price',
        'type',
        'code_id',
        'code_name',
        'code_type',
        'project_id',
        'job_id',
        'job_code',
    ];
}