<?php



namespace App\Http\Controllers\Api;



use Illuminate\Http\Request;

use App\Http\Controllers\Api\BaseController as BaseController;

use App\Models\{User,Dockets};

use Illuminate\Support\Facades\Auth;

use DB;

use Validator;



class DocketController extends BaseController

{

    public $successStatus   = 200;

    public $errorValidation = 404;

    public $errorStatus     = 400;

    /**

     * User get manager list form

     *

     * @return \Illuminate\Http\Response

     */



     public function AddDocket(Request $request){

        try{

            $validator = Validator::make($request->all(), [

                'docket_date'                          => 'required|date',

                'docket_id'                            => 'nullable|exists:dockets,id',

                'supplier'                             => 'required|exists:supplier_categories,id',

                'job_code'                             => 'required',

                'sub_contractor'                       => 'required',



            ]);



            if ($validator->fails()) {

                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());

            }



            $user       =  Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            $data       =   [

                                'docket_date'                 =>   \Carbon\Carbon::parse($request->docket_date)->format('Y-m-d'),

                                'supplier'                    =>  $request->supplier,

                                'job_code'                    =>  $request->job_code,

                                'sub_contractor'              =>  $request->sub_contractor,

                                'notes'                       =>  $request->notes ?? '',

                                'created_by'                  =>  $user->id,

                            ];



            if(isset($request->docket_id) && !empty($request->docket_id)){

                $docket        =  Dockets::where('id',$request->docket_id)->first();

                if($docket){

                    $docket->update($data);

                    $message    = 'Docket Updated Successfully';

                }else{

                    return $this->notAcceptable(__('Invalid docket id'));

                }

            }else{

                $docket         =  Dockets::create($data);

                $message        = 'Docket Added Successfully';

            }

            

            return response()->json([

                'status'       => true,

                'statusCode'   => $this->successStatus,

                'message'      => __($message),

                'data'         => $docket

            ], $this->successStatus);



            

        }catch (\Exception $e) {

            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);

        }

    }



    public function DocketList(Request $request){

        try{



            $validator = Validator::make($request->all(), [

                'invoice_id' => 'nullable|exists:invoice_process,id',

            ]);



            if ($validator->fails()) {

                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());

            }

            $user         =  Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            if(isset($request->invoice_id) && !empty($request->invoice_id)){

                $docket      =  Dockets::orderBy('id', 'desc')->get();

            }else{

                $docket      =  Dockets::where('created_by',$user->id)->orderBy('id', 'desc')->get();

            }

            return response()->json([

                'status'       => true,

                'statusCode'   => $this->successStatus,

                'message'      => __("Docket list"),

                'data'         => $docket

            ], $this->successStatus);

        }catch (\Exception $e) {

            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);

        }

    }



    public function AddToInvoice(Request $request){

        try{

            $validator = Validator::make($request->all(), [

                'docket_id'  => 'required|exists:dockets,id',

                'invoice_id' => 'nullable|exists:invoice_process,id',



            ]);



            if ($validator->fails()) {

                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());

            }

            $user         =  Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            $docket       =  Dockets::where(['created_by'=>$user->id,'id'=>$request->docket_id])->first();

          

            if($docket){

                $is_invoice = (int) $docket->is_invoice;

              

                

                if(isset($request->invoice_id) && !empty($request->invoice_id)){

                    if($is_invoice == 1){

                        $is_invoice_val = 0;

                        $message        = 'Remove add to invoice successfully';

                    }else if($is_invoice == 0){

                        $is_invoice_val = 1;

                        $message        = 'Add to invoice successfully';

                    }

                    $docket->update(['is_invoice'=>$is_invoice_val,'invoice_id'=>$request->invoice_id]);



                }else{



                    if($is_invoice == 1){

                        $is_invoice_val = 0;

                        $message        = 'Remove add to invoice successfully';

                    }else if($is_invoice == 0){

                        $is_invoice_val = 1;

                        $message        = 'Add to invoice successfully';

                    }

                    $docket->update(['is_invoice'=>$is_invoice_val]);



                }

               

                return response()->json([

                    'status'       => true,

                    'statusCode'   => $this->successStatus,

                    'message'      => __($message),

                    'data'         => $docket

                ], $this->successStatus);

            }else{

                return $this->notAcceptable(__('Invalid docket id'));

            }

           

        }catch (\Exception $e) {

            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);

        }

    }

        

}

