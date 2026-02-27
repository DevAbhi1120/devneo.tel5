<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Documents extends Model{
    protected $fillable = [
        'user_id',
        'project_id',
        'document_title',
        'document_type',
        'date_submitted',
        'submitted_by',
        'job_number',
        'category_id',
        'notes',
        'status',
        'archive',
    ];
    public function documents(){
        return $this->hasMany(DocumentAttachment::class, 'document_id', 'id');
    }

    public function user(){
        return $this->hasOne(User::class, 'id', 'user_id');
    }

}
