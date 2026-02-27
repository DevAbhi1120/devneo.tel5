<?php

namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;

class DiaryStatus extends Model{
    protected $table    = 'diary_status';

    protected $fillable = [
        'diary_date',
        'action_by',
        'submitted_by',
        'diary_id',
        'signature',
        'action_signature',
        'created_by',
        'updated_by',
        'comment',
        'status',
    ];
       
    public function submittedBy()
    {
        return $this->belongsTo(User::class, 'submitted_by', 'id');
    }
}