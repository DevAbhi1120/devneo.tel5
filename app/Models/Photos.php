<?php

namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;

class Photos extends Model{
    protected $fillable = [
        'user_id',
        'project_id',
        'name',
        'status',
    ];
      
    public function attachment(){
        return $this->hasMany(PhotosAttachment::class, 'photo_id', 'id');
    }
    public function photos(){
        return $this->hasMany(PhotosAttachment::class, 'photo_id', 'id');
    }
}