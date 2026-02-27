<?php

namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;

class UserCertificatesAttachments extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'cid',
        'name',
        'file_path',
        'file_extension',
        'type',
    ];
   
}
