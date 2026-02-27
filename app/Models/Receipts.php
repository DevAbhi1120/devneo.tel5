<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Receipts extends Model{

    public function receptType(){
        return $this->belongsTo(ReceiptType::class, 'recept_type');
    }

    public function receptTypeCard(){
        return $this->belongsTo(ReceiptTypeCard::class, 'card_detail');
    }

    public function submittedByUser()
    {
        return $this->belongsTo(User::class, 'submitted_by', 'id');
    }

    protected $fillable = [
        'user_id',
        'project_id',
        'supplier_id',
        'receipt_date',
        'employee_name',
        'recept_type',
        'card_detail',
        'card_photo',
        'project_code',
        'project_value',
        'job_number',
        'job_code',
        'is_fuel',
        'is_plant',
        'is_labour',
        'is_assign_to_asset',
        'claimed_value',
        'value_ex_gst',
        'submitted_by',
        'assigned_to',
        'status',
        'notes',
        'category_id'
    ];

    public function getCardPhotoAttribute($value){
        if (request()->is('api/*')) {
            $fileName           = 'receipts/' . $this->user_id . '/' . $value;
            $url                = Storage::url($fileName);
            return url($url);
        }else{
            return $value;
        }
    }

    public function items()
    {
        return $this->hasMany(ReceiptItem::class, 'receipt_id');
    }

    public function getStatusAttribute($value){
        if (request()->is('api/*')) {
            if($value == 0){
                $r_status = 'To Be Approved';
            }
            if($value == 1){
                $r_status = 'Pending';
            }
            else if($value == 2){
                $r_status = 'Approved';
            }
            else if($value == 3){
                $r_status = 'Rejected';
            }
            return $r_status;
        }else{
            return $value;
        }
    }

    public function getCardDetailAttribute($value){

        if (request()->is('api/*')) {

            if($this->recept_type == 'Fuel Card'){

                return $this->recept_type;

            }else if($this->recept_type == 'Expense Claim'){

            return $this->recept_type;

            }

            else if($this->recept_type == 'Credit Card Bunnings'){

            if($value == 1){

                return 'Credit Card 1';

            }else if($value == 2){

                return 'Credit Card 2';

            }

            }

        }else{

            return $value;

        }

    }

    public function getReceptTypeAttribute($value) {

        if (request()->is('api/*')) {

            $receiptTypes = [

                ['value' => 1, 'label' => 'Credit Card Bunnings'],

                ['value' => 2, 'label' => 'Fuel Card'],

                ['value' => 3, 'label' => 'Expense Claim'],

            ];

            foreach ($receiptTypes as $type) {

                if ($type['value'] == $value) {

                    return $type['label'];

                }

            }

            return $value;

        } else {

            return $value;

        }

    }

    public function getAssignedToAttribute($value){

        if (request()->is('api/*')) {

        return getUserName($value);

        }else{

            return $value;

        }

    }

    public function getEmployeeNameAttribute($value){

        if (request()->is('api/*')) {

        return getUserName($value);

        }else{

            return $value;

        }

    }

    public function user(){

        return $this->belongsTo(User::class, 'assigned_to');

    }

    public function field_user(){

        return $this->belongsTo(User::class, 'user_id');

    }

    public function supplier(){

        return $this->belongsTo(Supplier::class, 'supplier_id');

    }

    public function project(){

        return $this->belongsTo(Projects::class, 'project_id');

    }

}

