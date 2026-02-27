<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserEmploymentTypes extends Model{
    protected $fillable = [
        'name',
    ];

    public function employmentTypes()
    {
        return $this->belongsTo(UserContracts::class, 'id','employment_name');
    }
}
