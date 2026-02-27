<?php



namespace App\Models;

 

use Illuminate\Database\Eloquent\Model;



class ProjectPricingSchedules extends Model{

    protected $fillable = [

        'project_id',

        'code_id',

        'item',

        'description',

        'qty',

        'unit',

        'rate',

        'amount',

        'code',

    ];



    protected $appends = ['monthly_claims','claim_amount','claim_total','qty_remaining'];



    public function getMonthlyClaimsAttribute(){

        return getMonthlyclaimAmount($this->project_id);

    }

   

    public function getClaimAmountAttribute(){

        return getclaimdata($this->project_id,'amount');

    }

    public function getClaimTotalAttribute(){

        return getclaimdata($this->project_id,'percentage');



    }

    public function getQtyRemainingAttribute(){

        return '40%';

    }

}