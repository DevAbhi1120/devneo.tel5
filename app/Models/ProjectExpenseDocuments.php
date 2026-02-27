<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectExpenseDocuments extends Model
{
    use HasFactory;
    protected $fillable = [
        'expense_id',
        'name',
        'file_path',
        'file_extension',
        'type',
    ];
}