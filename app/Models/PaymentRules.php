<?php



namespace App\Models;

 

use Illuminate\Database\Eloquent\Model;



class PaymentRules extends Model{

    protected $fillable = [

        'supplier_name',

        'payment_date',

        'frequency_payment',

        'payment_terms',

        'end_date',

        'value_inc_gst',

        'payment_description',

        'project_number',

        'project_code',

        'created_by',

        'updated_by',

        'status',

    ];

       

      /**

     * Get all of the attachments for the Payment Rules

     *

     * @return \Illuminate\Database\Eloquent\Relations\HasMany

     */

    



     public function getSupplierNameAttribute($value){

        if (request()->is('api/*')) {

            $supplier = SupplierCategories::find($value);

            if($supplier){

                return $supplier->name;

            }

        }else{

            return $value;

        }

      }



      public function getFrequencyPaymentAttribute($value){

        if (request()->is('api/*')) {

            $payment = FrequencyPayments::find($value);

            if($payment){

                return $payment->name;

            }

        }else{

            return $value;

        }

      }



      public function getProjectNumberAttribute($value){

        if (request()->is('api/*')) {

            $project = Projects::find($value);

            if($project){

                return $project->project_number;

            }

        }else{

            return $value;

        }

      }

     public function documents()

     {

         return $this->hasMany(PaymentRuleDocuments::class, 'prid', 'id');

     }



     public function project()

     {

         return $this->belongsTo(Projects::class, 'project_number', 'id');

     }



     public function supplier()

     {

         return $this->belongsTo(Supplier::class, 'supplier_name', 'id');

     }



    public function frequency()

    {

        return $this->belongsTo(FrequencyPayments::class, 'frequency_payment', 'id');

    }







     

}