<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectDirectDebitDocuments extends Model
{
    use HasFactory;
    protected $fillable = [
        'debit_id',
        'name',
        'file_path',
        'file_extension',
        'type',
    ];
}