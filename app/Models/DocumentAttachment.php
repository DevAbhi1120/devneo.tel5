<?php

namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class DocumentAttachment extends Model{
    protected $table    = 'document_attachment';
    protected $fillable = [
        'document_id',
        'document_path',
        'extension',
        'type',
    ];
       
    
}