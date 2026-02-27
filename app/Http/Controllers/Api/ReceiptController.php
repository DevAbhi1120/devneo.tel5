<?php



namespace App\Http\Controllers\Api;



use Illuminate\Http\Request;

use App\Http\Controllers\Api\BaseController as BaseController;

use App\Models\{User,Projects,Receipts,ReceiptStatus};

use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\Mail;

use Illuminate\Support\Carbon;

use Illuminate\Support\Facades\Storage;

use DateTime;

use Validator;

use Hash;





class ReceiptController extends BaseController

{

    public $successStatus   = 200;

    public $errorValidation = 404;

    public $errorStatus     = 400;

    /**

     * User get manager list form

     *

     * @return \Illuminate\Http\Response

     */

    

    public function getCardDetailList(){

        try{

            $CardType =  [

                                ['value' => 1, 'label' => 'Credit Card 1'],

                                ['value' => 2, 'label' => 'Credit Card 2'],

                            ];

                        

            $CardTypeObjects = [];

            foreach ($CardType as $type) {

                $CardTypeObjects[] = (object) $type;

            }

            return response()->json([

                'status'       => true,

                'statusCode'   => $this->successStatus,

                'message'      => __("Card Detail list"),

                'data'         => $CardTypeObjects

            ], $this->successStatus);

        

        }catch (\Exception $e) {

            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);

        }

    }

    public function getReceiptType(){

        try{

            $ReceiptType =  [

                                ['value' => 1, 'label' => 'Credit Card Bunnings'],

                                ['value' => 2, 'label' => 'Fuel Card'],

                                ['value' => 3, 'label' => 'Expense Claim'],

                            ];

                        

            $ReceiptTypeObjects = [];

            foreach ($ReceiptType as $type) {

                $ReceiptTypeObjects[] = (object) $type;

            }

            return response()->json([

                'status'       => true,

                'statusCode'   => $this->successStatus,

                'message'      => __("Receipt Type list"),

                'data'         => $ReceiptTypeObjects

            ], $this->successStatus);

        

        }catch (\Exception $e) {

            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);

        }

    }



    public function insertReceipt(Request $request){

        try{



            $validator = Validator::make($request->all(), [

                'receipt_date'          => 'required|date',

                'recept_type'           => 'required',

                'card_detail'           => 'required_if:recept_type,1',

                'card_photo'            => 'required:mimes:png,jpg,jpeg',

                'project_code'          => 'required',

                'item_value'            => 'required',

                'job_code'              => 'required',

                'claimed_value'         => 'required',

                'value_ex_gst'          => 'required',

                'assigned_to'           => 'required',

            ]);

            if ($validator->fails()) {

                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());

            }



            $user                       =  Auth::user();

            $receipt_date               = \Carbon\Carbon::parse($request->receipt_date)->format('Y-m-d');

            $user_id                    = $user->id;

            if($request->hasFile('card_photo')) {

                $fileName                    = time().'_'.$request->card_photo->getClientOriginalName();

                $path                        = $request->file('card_photo')->store('public/receipts/'.$user_id);

                $card_photo                  = basename($path);

            }



            $data                            =  [

                                                    'user_id'               =>  $user_id,

                                                    'receipt_date'          =>  $receipt_date,

                                                    'employee_name'         =>  $user->id,

                                                    'recept_type'           =>  $request->recept_type,

                                                    'card_detail'           =>  $request->card_detail ?? '',

                                                    'card_photo'            =>  $card_photo ?? '',

                                                    'project_code'          =>  $request->project_code,

                                                    'project_value'         =>  $request->item_value,

                                                    'job_number'            =>  $request->job_code,

                                                    'job_code'              =>  $request->job_code,

                                                    'is_fuel'               =>  $request->is_fuel ? 1 : '',

                                                    'is_assign_to_asset'    =>  $request->is_assign_to_asset ? 1 : '',

                                                    'claimed_value'         =>  $request->claimed_value,

                                                    'value_ex_gst'          =>  $request->value_ex_gst,

                                                    'submitted_by'          =>  $user->id,

                                                    'assigned_to'           =>  $request->assigned_to,

                                            ];

            $receipt            = Receipts::create($data);

            $fileName           = 'receipts/' . $user->id . '/' . $receipt->card_photo;

            $url                = Storage::url($fileName);

            $url                = url($url);   

            $receipt->card_photo = $url;



            return response()->json([

                'status'       => true,

                'statusCode'   => $this->successStatus,

                'message'      => __("Receipt added successfully"),

                'data'         => $receipt

            ], $this->successStatus);                                



        }catch (\Exception $e) {

            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);

        }

    }





    public function getReceiptList(){

        try{

            $user          = Auth::user();

            $receipts      = Receipts::where(['user_id'=>$user->id])->get();
            // echo "<pre>";
            // print_r($receipts);die;

            return response()->json([

                'status'       => true,

                'statusCode'   => $this->successStatus,

                'message'      => __("Receipt list"),

                'data'         => $receipts

            ], $this->successStatus);         



        }catch (\Exception $e) {

            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);

        }

    }



    public function ReceiptLeave(Request $request){

        try {

            $validator = Validator::make($request->all(), [

                'id'                 => 'required|exists:receipts,id',

                'status'             => 'required',

                'user_signature'     => 'smimes:png,jpg,jpeg',

            ]);



            if ($validator->fails()) {

                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());

            }

            $user           =  Auth::user();

            $user_id        =  $user->id; 

            $id             =  $request->id;

            $received_date  =  date('Y-m-d');

            $receipt        =  Receipts::where(['id'=>$id,'assigned_to'=>$user_id])->first();

            if($receipt){

                if($request->hasFile('user_signature')) {

                    $fileName                    = time().'_'.$request->user_signature->getClientOriginalName();

                    $path                        = $request->file('user_signature')->store('public/receipts/'.$user_id);

                    $signature                   = basename($path);

                }

                $status = 0;

                if($request->status == 1){

                    $status     = 1;

                    $message    = 'Approved';

                }else if($request->status == 2){

                    $status     = 2;

                    $message    = 'Rejected';

                }

                else if($request->status == 3){

                    $status     = 3;

                    $message    = 'Save Draft';

                }

                $data = [

                        'rid'=> $id,

                        'approved_date'=> Carbon::parse($received_date)->format('Y-m-d'),

                        'signature'=> $signature ?? '',

                        'action_by'=> $user_id,

                        'status'=> $status ?? 0,

                        'comment'=> $request->comment ?? '',

                    ];

                    ReceiptStatus::create($data);

                    $receipt->update(['status'=>$status]);

                return response()->json([

                    'status'       => true,

                    'statusCode'   => $this->successStatus,

                    'message'      => __("Receipt $message successfully"),

                    'data'         => $receipt,

                ], $this->successStatus);

            }else{

                return $this->notAcceptable(__('Invalid receipt id.'));

            }



        }catch (\Exception $e) {

            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);

        }

    }


     public function updateRecieptStatus(Request $request){

        try{
            $validator = Validator::make($request->all(), [
                'receipt_id'           => 'required',
                'status'          => 'required',
            ]);
            if ($validator->fails()) {
                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());
            }
            $receipt_id=$request['receipt_id'];

            $receipt=Receipts::find($receipt_id);

            $receipt->status=$request['status'];
            $receipt->reject_reason=$request['reason'];
            $receipt->save();           

            return response()->json([
                'status'       => true,
                'statusCode'   => $this->successStatus,
                'message'      =>"Receipt update successfully",


            ], $this->successStatus);

        }catch (\Exception $e) {
             
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);

        }

    }



}