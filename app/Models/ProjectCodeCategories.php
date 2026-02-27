<?php

namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;

class ProjectCodeCategories extends Model{
    protected $fillable = [
        'name',
        'code_name',
        'assign_margin',
        'status',
    ];
}