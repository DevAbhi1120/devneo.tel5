<?php

namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;

class PhotosAttachment extends Model{
    protected $table    = 'photos_attachment';
    protected $fillable = [
        'photo_id',
        'photo_path',
        'extension',
        'type',
    ];
       
    
}