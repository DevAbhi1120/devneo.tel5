<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DiarySubcontractorCodes extends Model{
    protected $table="diary_subcontractors_codes";
    protected $fillable = [
        'sid',
        'code_id',
        'qty',
    ];


}
