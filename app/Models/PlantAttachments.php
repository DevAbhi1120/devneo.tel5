<?php

namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;

class PlantAttachments extends Model{
    protected $fillable = [
        'pid',
        'name',
        'file_path',
        'file_extension',
        'type',
    ];
       
    
}