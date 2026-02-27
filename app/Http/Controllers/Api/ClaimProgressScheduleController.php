<?php



namespace App\Http\Controllers\Api;



use Illuminate\Http\Request;

use App\Http\Controllers\Api\BaseController as BaseController;

use App\Models\{User,Clients, Projects, Settings,GstRates,ProjectCodeCategories,ProjectPricingSchedules,ProjectAssignCodes,ProjectMaterials,ProjectPlants,ProjectLabours,ClaimPaymentSummaries,Variation,VariationValues,ClaimProgressSchedules,ClaimApprovalVariations,LessCertifiedClaims};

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



class ClaimProgressScheduleController extends BaseController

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

    

   



    public function ClaimProgressScheduleList(Request $request){

       

        try{

            $validator = Validator::make($request->all(), [

                'project_id'    => 'required|exists:projects,id',

            ]);



            if ($validator->fails()) {

                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());

            }

           

            $responseData                          =    null;

            $user                                  =    Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            $project                               =    Projects::with('client','pricing_schedules','assign_codes','materials')->where(['user_id'=>$user->id,'id'=>$request->project_id])->first();

            if($project){

                $claimProgressSchedules             =   ClaimProgressSchedules::where(['project_id'=>$request->project_id,'created_by'=>Auth::user()->id])->get();

                $approval_variations                =   $this->getPlusApprovalVariations($project);

                $less_certifiedClaims               =   $this->getLessPreviouslyCertifiedClaims($project);

                $sum_revised_contract_value         =   $approval_variations['sum_revised_contract_value'];

                $pricing_schedules                  =   null;

                if ( (!empty($project)) && $project->pricing_schedules->count() > 0){

                    $pricing_schedules              = $project->pricing_schedules;

                }

                $data['pricing_schedules']          =   $pricing_schedules;

                $data['contract']                   =   $project->contract_number;

                $data['client']                     =   $project->client->client_name ?? '';

                $data['superintendent']             =   $project->superintendent;

                $data['project_number']             =   $project->project_number;

                $data['client_ref_no']              =   $project->client->client_phone ?? '';               

                $data['contract_value']             =   $project->contract_value; 

                $data['approval_variations']        =   $approval_variations;  

                $data['value_of_work_completed']    =   $sum_revised_contract_value;  

                $data['less_certified_claims']      =   $less_certifiedClaims; 

                //$data['claim_data']                 =   $claimProgressSchedules; 



 

            }else{

                return $this->notAcceptable(__('Invalid project id'));

            }

            

            return response()->json([

                'status'       => true,

                'statusCode'   => $this->successStatus,

                'message'      => __("Claim progress schedule list"),

                'data'         => $data

            ], $this->successStatus);

            

            

        }catch (\Exception $e) {

            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);

        }

    }



    public function ClaimProgressScheduleSave(Request $request){

        try{

            $validator = Validator::make($request->all(), [

                'project_id'                    => 'required|exists:projects,id',

                'period_end'                    => 'required|date',

                'claim_approval_variations'     => 'required',

                'less_certified_claims'         => 'required',

                'total_amount_claim'            => 'required',

                'invoice_total'                 => 'required',

                'user_signature'                => 'required:mimes:png,jpg,jpeg',

            ]);

            if ($validator->fails()) {

                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());

            }

            $project_id     =  $request->project_id;

            $check_variation = Variation::where('project_id',$project_id)->count();

            if($check_variation == 0){

                return $this->notAcceptable(__('Please add variation first'));

            }



            $user           =  Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            $user_id        =  $user->id;

            $project_id     =  $request->project_id;

            if($request->hasFile('user_signature')) {

                $fileName                    = time().'_'.$request->user_signature->getClientOriginalName();

                $path                        = $request->file('user_signature')->store('public/claim-progress-schedule/'.$project_id);

                $signature                   = basename($path);

            }



            $data               =  [

                                        'project_id'            =>  $project_id,

                                        'period_end'            =>  Carbon::parse($request->period_end)->format('Y-m-d'),

                                        'total_amount_claim'    => $request->total_amount_claim,

                                        'invoice_total'         => $request->invoice_total,

                                        'user_signature'        => $signature ?? '',

                                        'applied_date'          => date('Y-m-d'),

                                        'created_by'            => Auth::user()->id,

                                    ];

        $claim_progress_schedule    = ClaimProgressSchedules::create($data);

        $claim_approval_variations  = $request->claim_approval_variations;

        $claim_approval_variations  = json_decode($claim_approval_variations,true);

        if($claim_approval_variations){

            $work_completed = 0;

            foreach ($claim_approval_variations['approval_variations'] as $key => $variations) {

                if (is_array($variations)) {

                    foreach ($variations as $key => $variation) {

                        if (isset($variation['revised_contract_value']) && isset($variation['project_variation_date'])) {

                            $revised_contract_value = $variation['revised_contract_value'];

                            $work_completed += (int) $revised_contract_value;

                            $data['cid'] = $claim_progress_schedule->id;

                            $data['revised_contract_value'] = $variation['revised_contract_value'];

                            $data['project_variation_date'] = $variation['project_variation_date'];

                            $data['value_of_work_completed'] = $work_completed;

                            ClaimApprovalVariations::create($data);

                        } 

                    }

                }

            }

        }



        $less_certified_claims = $request->less_certified_claims;

        $less_certified_claims = json_decode($less_certified_claims, true);



        if (isset($less_certified_claims['less_certified_claims']['claims'])) {

            $claims = $less_certified_claims['less_certified_claims']['claims'];

            foreach ($claims as $claim) {

                $data['cid']                = $claim_progress_schedule->id;

                $data['approved_value']     = $claim['approved_value'];

                $data['payment_received']   = $claim['payment_received'];

                LessCertifiedClaims::create($data);

            }

        }



        return response()->json([

            'status'       => true,

            'statusCode'   => $this->successStatus,

            'message'      => __("Claim progress schedule added successfully"),

            'data'         => $claim_progress_schedule

        ], $this->successStatus);



        }catch (\Exception $e) {

           return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);

        }

    }

}