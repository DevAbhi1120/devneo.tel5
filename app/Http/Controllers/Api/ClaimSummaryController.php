<?php



namespace App\Http\Controllers\Api;



use Illuminate\Http\Request;

use App\Http\Controllers\Api\BaseController as BaseController;

use App\Models\{User,Clients, Projects, Settings,GstRates,ProjectCodeCategories,ProjectPricingSchedules,ProjectAssignCodes,ProjectMaterials,ProjectPlants,ProjectLabours,ClaimPaymentSummaries,Variation,VariationValues};

use App\Http\Traits\{ClientTrait, UserTrait, SettingTrait,ProjectTrait,ProjectConfigurationTrait};

use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\Mail;

use Illuminate\Support\Carbon;

use Illuminate\Support\Facades\Storage;

use Illuminate\Support\Str;

use Maatwebsite\Excel\Facades\Excel;

use App\Imports\PricingSchedule;

use Illuminate\Validation\Rule;

use App\Exports\VariationExport;

use DB;

use Validator;



class ClaimSummaryController extends BaseController

{

    use ClientTrait,UserTrait,SettingTrait,ProjectTrait,ProjectConfigurationTrait;



    public $successStatus   = 200;

    public $errorValidation = 404;

    public $errorStatus     = 400;

    /**

     * User get manager list form

     *

     * @return \Illuminate\Http\Response

     */

    

    public function AddClaimPaymentSummary(Request $request){

        try{

            $validator = Validator::make($request->all(), [

                'claim_date'            => 'required|date',

                'claim_number'          => 'required',

                'claim_period'          => 'required',

                'value_inc_gst'         => 'required',

                'value_exc_gst'         => 'required',

                'gst'                   => 'required',

                'due_date'              => 'required|date',

                'amount_paid'           => 'required',

            ]);



            if ($validator->fails()) {

                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());

            }



            $user           =  Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            $project        =  Projects::where(['id'=>$request->project_id,'user_id'=>$user->id])->first();

            if($project){

                $data       = [

                                'project_id'    =>  $project->id,

                                'claim_date'    =>  \Carbon\Carbon::parse($request->date)->format('Y-m-d'),

                                'claim_number'  =>  $request->claim_number,

                                'claim_period'  =>  $request->claim_period,

                                'value_inc_gst' =>  $request->value_inc_gst,

                                'value_exc_gst' =>  $request->value_exc_gst,

                                'gst'           =>  $request->gst,

                                'due_date'      =>  \Carbon\Carbon::parse($request->due_date)->format('Y-m-d'),

                                'amount_paid'   =>  $request->amount_paid,

                                'created_by'    =>  $user->id,

                                'updated_by'    =>  $user->id,

                              ];

                if(isset($request->claim_id) && !empty($request->claim_id)){

                    $claim      =  ClaimPaymentSummaries::find($request->claim_id);

                    $claim->update($data);

                    $message    = 'Claim Payment Summary Updated Successfully';

                }else{

                    $claim      =  ClaimPaymentSummaries::create($data);

                    $message    = 'Claim Payment Summary Added Successfully';

                }

               

                return response()->json([

                    'status'       => true,

                    'statusCode'   => $this->successStatus,

                    'message'      => __($message),

                    'data'         => $claim

                ], $this->successStatus);

               

            }else {

                return $this->notAcceptable(__('Invalid project id'));

            }

        }catch (\Exception $e) {

            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);

        }

    }



    public function getClaimPaymentSummaryList(Request $request){

        try{



            if(!empty($request->$request->filter)){

                $validator = Validator::make($request->all(), [

                    'project_id'    => 'required|exists:projects,id',

                ]);



                if ($validator->fails()) {

                    return $this->sendError($validator->getMessageBag()->first(), $validator->errors());

                }

            }



           

            $responseData =  null;

            $user         =  Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            $project      =  Projects::with('client','pricing_schedules','assign_codes','materials')->where(['user_id'=>$user->id,'id'=>$request->project_id])->first();

            if(isset($request->filter) && !empty($request->filter)){

                $flag             = false;

                $filter           = $request->filter;

                $filter           = json_decode($filter,true);



               //\DB::enableQueryLog();

               $query = ClaimPaymentSummaries::query();

               

               

                /* Duo Date Filter*/

                if (is_array($filter) && !empty($filter['dueDate'])) {   

                    $due_date   = $filter['dueDate'];

                    $query->whereDate('due_date', '=', $due_date);

                    $flag = true;

                }



                /* Submit Date Filter*/

                if (is_array($filter) && !empty($filter['submitDate'])) {                    

                    $submitDate   = $filter['submitDate'];

                    $submitDate   = \Carbon\Carbon::parse($submitDate)->format('Y-m-d');

                    $query->whereDate('created_at', '=', $submitDate);



                    $flag = true;

                   

                }





                /* Claim value amount Filter*/



                if (is_array($filter) && !empty($filter['value'])) {                    

                    $value = $filter['value'];

                   

                    if (strpos($value, '-') !== false) {

                        $range = explode('-', $value);

                        $min_value = trim($range[0]);

                        $max_value = trim($range[1]);

                        $query->whereBetween('value_inc_gst', [$min_value, $max_value]);

                    }else{

                        $query->where('value_inc_gst','>=',(int) $value);

                    }



                    $flag = true;

                }



                

                /* claim Number Filter*/

              

                if (is_array($filter) && !empty($filter['claimNumber'])) {                    

                    $claimNumber = $filter['claimNumber'];

                   

                    $query->where('claim_number', $claimNumber);

                    $flag = true;

                }



                /* Invoice Number Filter*/

                if (is_array($filter) && !empty($filter['invoiceNumber'])) {                    

                    $invoiceNumber = $filter['invoiceNumber'];

                    $query->where('invoice_no', $invoiceNumber);

                    $flag = true;

                }





                /* Invoice Number Filter*/

                if (is_array($filter) && !empty($filter['claimPeriod'])) {                    

                    $claimPeriod = $filter['claimPeriod'];

                  

                    if (strpos($claimPeriod, '-') !== false) {

                        $claimPeriod = explode('-', $claimPeriod);

                     

                        $min_value = trim($claimPeriod[0]);

                        $max_value = trim($claimPeriod[1]);

                       

                        $min_value = Carbon::createFromFormat('m/Y', $min_value);

                        $startPeriod = $min_value->format('F Y');

                        $max_value = Carbon::createFromFormat('m/Y', $max_value);

                        $endPeriod = $max_value->format('F Y');

                        $query->where(function ($query) use ($startPeriod, $endPeriod) {

                            $query->where('claim_period', '>=', $startPeriod)

                                ->where('claim_period', '<=', $endPeriod);

                        });

                        

                    }else{

                        $claimPeriod = Carbon::createFromFormat('m/Y', $claimPeriod);

                        $claimPeriod = $claimPeriod->format('F Y');

                        $query->where('claim_period', $claimPeriod);

                    }

                   

                    $flag = true;

                }



                /* Status Number Filter*/

                if (is_array($filter) && !empty($filter['status'])) {                    

                    $status = $filter['status'];

                    $status = (int) $status;

                    // Pending

                    if($status == 0){

                        $s_status = 1;

                    }

                    //Approved

                    if($status == 1){

                        $s_status = 2;

                    }

                    //Processed

                    if($status == 2){

                        $s_status = 3;

                    }

                     //Paid

                    if($status == 3){

                        $s_status = 4;

                    }

                    //Part-Paid

                    if($status == 4){

                        $s_status = 6;

                    }

                    //Overdue

                    if($status == 5){

                        $s_status = 5;

                    }



                    $query->where('claim_payment_summaries.status', $s_status);

                    $flag = true;

                }



                

                // Sort Filter



                if(isset($filter['claimDateSort']) && !empty($filter['claimDateSort'])){

                    if (!empty($filter['claimDateSort'])) {

                        $query->orderBy('claim_date', $filter['claim_date'] === 0 ? 'asc' : 'desc');

                    }

                    $flag  = true;

                }



                if(isset($filter['dueDateSort']) && !empty($filter['dueDateSort'])){

                    if (!empty($filter['dueDateSort'])) {

                        $query->orderBy('due_date', $filter['dueDateSort'] === 0 ? 'asc' : 'desc');

                    }

                    $flag  = true;

                }



                if(isset($filter['incSort']) && !empty($filter['incSort'])){

                    if (!empty($filter['incSort'])) {

                        $query->orderBy('value_inc_gst', $filter['incSort'] === 0 ? 'asc' : 'desc');

                    }

                    $flag  = true;

                }



                if(isset($filter['excSort']) && !empty($filter['excSort'])){

                    if (!empty($filter['excSort'])) {

                        $query->orderBy('value_exc_gst', $filter['excSort'] === 0 ? 'asc' : 'desc');

                    }

                    $flag  = true;

                }



                if(isset($filter['periodSort']) && !empty($filter['periodSort'])){

                    if (!empty($filter['periodSort'])) {

                        $query->orderBy('claim_period', $filter['periodSort'] === 0 ? 'asc' : 'desc');

                    }

                    $flag  = true;

                }



                if(isset($filter['periodSort']) && !empty($filter['periodSort'])){

                    if (!empty($filter['periodSort'])) {

                        $query->orderBy('claim_period', $filter['periodSort'] === 0 ? 'asc' : 'desc');

                    }

                    $flag  = true;

                }



                if(isset($filter['area']) && !empty($filter['area'])){

                    if (!empty($filter['area'])) {

                        $query->join('projects', 'projects.id', '=', 'claim_payment_summaries.project_id')

                        ->orderBy('projects.project_region', $filter['area'] === 0 ? 'asc' : 'desc');

                    }

                    $flag  = true;

                }







                if($flag == true){

                    $claimPaymentSummaries  = $query->where('created_by',$user->id)->get();

                }else{

                    if($project){

                        $claimPaymentSummaries = ClaimPaymentSummaries::where(['project_id'=>$request->project_id,'created_by'=>$user->id])->orderBy('id', 'desc')->get();

                    }else{

                        return $this->notAcceptable(__('Invalid project id'));

                    }

                }



               //dd(\DB::getQueryLog()); // Show results of log



            }else{

                if($project){

                    $claimPaymentSummaries = ClaimPaymentSummaries::where(['project_id'=>$request->project_id,'created_by'=>$user->id])->orderBy('id', 'desc')->get();

                }else{

                    return $this->notAcceptable(__('Invalid project id'));

                }

            }



                //$claimPaymentSummaries = ClaimPaymentSummaries::where(['project_id'=>$request->project_id,'created_by'=>$user->id])->orderBy('id', 'desc')->get();

                return response()->json([

                    'status'       => true,

                    'statusCode'   => $this->successStatus,

                    'message'      => "",

                    'data'         => $claimPaymentSummaries

                ], $this->successStatus);

            

            

        }catch (\Exception $e) {

            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);

        }

    }



}