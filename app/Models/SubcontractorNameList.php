<?php



namespace App\Models;



use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;



class SubcontractorNameList extends Model

{

    use HasFactory;

    protected $table    = 'subcontractor_name_list';

    protected $fillable = [

        'name',
        'rep_name',

    ];

}

