<?php



namespace App\Http\Controllers\Api;



use Illuminate\Http\Request;

use App\Http\Controllers\Api\BaseController as BaseController;

use App\Models\{User,Projects,PaymentRules,PaymentRuleDocuments};

use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\Mail;

use Illuminate\Support\Carbon;

use Illuminate\Support\Facades\Storage;

use DateTime;

use Validator;

use Hash;





class PaymentRuleController extends BaseController

{

    public $successStatus   = 200;

    public $errorValidation = 404;

    public $errorStatus     = 400;

    /**

     * User get manager list form

     *

     * @return \Illuminate\Http\Response

     */

    

    public function PaymentRuleList(){

        try{

            $user                       = Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            $paymentrules               = PaymentRules::where('created_by',$user->id)->get();



            return response()->json([

                'status'       => true,

                'statusCode'   => $this->successStatus,

                'message'      => __("Payment Rule list"),

                'data'         => $paymentrules

            ], $this->successStatus);

        

        }catch (\Exception $e) {

            

            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);

        }

    }

  



    public function PaymentRuleSave(Request $request){

        try{



                $validator = Validator::make($request->all(), [

                    'id'                           => 'nullable|exists:payment_rules,id',

                    'supplier_name'                => 'required',

                    'payment_date'                 => 'required|date',

                    'frequency_payment'            => 'required',

                    'end_date'                     => 'required|date',

                    'value_inc_gst'                => 'required',

                    'project_number'               => 'required',

                    'supporting_document'          => 'nullable|mimes:jpeg,png,jpg,pdf,doc,docx',

                ]);

                if ($validator->fails()) {

                    return $this->sendError($validator->getMessageBag()->first(), $validator->errors());

                }



                    $user                       =  Auth::user();
                    if(!$user){
                        return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
                    }
                    $data = [  

                        'supplier_name'                 => $request->supplier_name,

                        'payment_date'                  => \Carbon\Carbon::parse($request->payment_date)->format('Y-m-d'),

                        'frequency_payment'             => $request->frequency_payment,

                        'end_date'                      => \Carbon\Carbon::parse($request->end_date)->format('Y-m-d'),

                        'value_inc_gst'                 => $request->value_inc_gst,

                        'project_number'                => $request->project_number,

                        'created_by'                    => $user->id,    

                    ];



                    if(isset($request->id) && !empty($request->id)){

                        $paymentrules = PaymentRules::find($request->id);

                        $paymentrules->update($data);



                    }else{

                        $paymentrules = PaymentRules::create($data);

                    }

                    if($request->hasFile('supporting_document')) {

                            $fileName                    = time().'_'.$request->supporting_document->getClientOriginalName();

                            $path                        = $request->supporting_document->store('public/payment_rule/documents');

                            $attachment                  = basename($path);



                            $name                        = $request->supporting_document->getClientOriginalName();

                            $extension                   = $request->supporting_document->extension();

                            if(in_array($extension,['jpg','jpeg','png'])){

                                $type   = 1;

                            }else{

                                $type   = 2;

                            }

                        

                            $data = [

                                        'prid'          =>  $paymentrules->id,

                                        'name'          =>  $name,

                                        'file_path'     =>  $attachment,

                                        'file_extension'=>  $extension,

                                        'type'          =>  $type,

                                    ];

                                    PaymentRuleDocuments::create($data);

                        

                    } 

                        

                    return response()->json([

                        'status'       => true,

                        'statusCode'   => $this->successStatus,

                        'message'      => __("Payment rule added successfully"),

                        'data'         => $paymentrules

                    ], $this->successStatus);  



                    }catch (\Exception $e) {

                        return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);

                    }

                }

}