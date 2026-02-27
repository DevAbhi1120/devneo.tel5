<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserTrainingRegister extends Model
{

    use HasFactory;

    protected $table="user_traning_register";
    protected $fillable = [
        'employee_name',
        'category',
        'expiry_date',
        'training_file',
    ];

}