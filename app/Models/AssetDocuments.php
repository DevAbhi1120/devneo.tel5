<?php

namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;

class AssetDocuments extends Model{
    protected $fillable = [
        'aid',
        'name',
        'file_path',
        'file_extension',
        'type',
    ];
       
    
}