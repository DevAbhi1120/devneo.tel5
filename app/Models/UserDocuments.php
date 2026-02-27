<?php



namespace App\Models;

 

use Illuminate\Database\Eloquent\Model;

use Illuminate\Support\Facades\Storage;





class UserDocuments extends Model
{

    protected $table='user_documents';
    protected $fillable = [
        'user_id',
        'title',
        'date',
        'document',
    ];   

}

