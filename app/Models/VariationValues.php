<?php



namespace App\Models;

 

use Illuminate\Database\Eloquent\Model;



class VariationValues extends Model{

    protected $table    = 'variation_values';

    protected $fillable = [

        'variation_id',

        'variation_detail',

        'qty',

        'unit',

        'rate',

        'amount',

    ];

       

    // public function getUnitAttribute($value){

    //     return Units::find($value);

    // }

}