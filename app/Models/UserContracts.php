<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;


class UserContracts extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'employment_name',
        'user_id',
        'salary_rate',
        'payment_made',
        'timesheet',
        'staff',
        'file_name',
        'file_path',
        'file_extension',
        'notes',
    ];

    public function getFilePathAttribute($value){
        if (request()->is('api/*')) {
            $fileName           = 'user_contract_' . $this->user_id . '/' . $value;
            $url                = Storage::url($fileName);
            return url($url);
        }else{
            return $value;
        }
    }

    public function employmentTypes(){
        return $this->hasOne(UserEmploymentTypes::class, 'id','employment_name' );
    }

    public function user() {
        return $this->belongsTo(User::class, 'employment_name', 'id');
    }

}
