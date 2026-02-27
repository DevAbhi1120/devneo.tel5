<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubcontractorTypeWork extends Model
{
    use HasFactory;
    protected $table    = 'subcontractor_type_of_work';
    protected $fillable = [
        'name',
    ];
}
