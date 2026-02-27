<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Laravel\Passport\HasApiTokens;



class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable,HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        'first_name',
        'last_name',
        'start_date',
        'finish_date',
        'step',
        'device_type',
        'device_token',
        'user_created_by',
        'user_updated_by',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $with = ['roles','contract'];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];


    public function certificates(){
        return $this->hasMany(UserCertificates::class);
    }
    public function contract(){
        return $this->hasOne(UserContracts::class);
    }
    
    public function userpassword(){
        return $this->hasOne(UserPasswords::class);
    }

    public function AuthAcessToken(){
        return $this->hasMany(OauthAccessToken::class);
    }
    public function timeSheetCount(){
        return $this->hasMany(Timesheets::class);
    }
}
