<?php



namespace App\Models;

 

use Illuminate\Database\Eloquent\Model;



class LeavesStatus extends Model

{
    protected $table    = 'leave_status';

    protected $fillable = [

        'leave_id',

        'received_date',

        'signature',

        'action_by',

        'status',

        'comment',

    ];
}

