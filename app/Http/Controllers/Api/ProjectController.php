<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Api\BaseController as BaseController;
use App\Models\{User,Clients, Projects, Settings,GstRates,ProjectCodeCategories,ProjectPricingSchedules,ProjectAssignCodes,ProjectMaterials,ProjectPlants,ProjectLabours,Supplier,SupplierCategories,Assets,AssetDocuments,AssetTypes,PlantTypes,PlantCapacities,LabourPositions,Forecasts,MonthlyForecastRevenues};
use App\Http\Traits\{ClientTrait, UserTrait, SettingTrait,ProjectTrait,ProjectConfigurationTrait};
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\PricingSchedule;
use Illuminate\Validation\Rule;
use Illuminate\Support\Collection;

use DateTime;
use Validator;
use Hash;
use DB;
use Log;


class ProjectController extends BaseController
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


     public function getLatestProject(Request $request){
        try{
            $user                   =  Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            $responseData           =  [];
            if(isset($request->project_id) && !empty($request->project_id)){
                $project_id         =  $request->project_id;
                $project            =  Projects::where('user_id',$user->id)->find($project_id);
                $count              =  Projects::where('user_id',$user->id)->where('id',$project_id)->count();
            }else{
                $count              =  Projects::with('pricing_schedules','assign_codes','materials')->where('step', '!=' , 13)->where('user_id',$user->id)->count();
                $project            =  Projects::with('pricing_schedules','assign_codes','materials')->where('step', '!=' , 13)->where('user_id',$user->id)->first();

            }
            if($count == 1){
                $project_id         =  $project->id;
                $assignCodeCount    =  ProjectAssignCodes::where('project_id',$project_id)->count();
                if($project){
                    $steps              = 13;
                    $step_number        = [];
                    for ($i=1; $i <= $steps; $i++) {
                        if($project->step >= $i){
                            $responseData['step_status'][]  =  array('step_'.$i=>true);
                        }else{
                            $responseData['step_status'][]  =  array('step_'.$i=>false);
                        }
                    }



                    $responseData['projectsetup'] =   [
                                                        'project_name'=>$project->project_name,
                                                        'project_region'=> (string)$project->project_region,
                                                        'project_number'=>$project->project_number,
                                                        'project_description'=>$project->project_description,
                                                        'project_address'=>$project->project_address,
                                                        'id'=>$project->id,
                                                        'step'=>$project->step,
                                                        ];

                    if(!empty($project->client_id)){
                        $responseData['client-assign'] =    [
                                                                'client_id'             =>(string)$project->client_id,
                                                                'client_representative' =>$project->client_representative,
                                                                'client_rep_email'      =>$project->client_rep_email,
                                                                'invoices_sent_to'      =>$project->invoices_sent_to,
                                                                'superintendent'        =>$project->superintendent,
                                                                'id'                    =>$project->id
                                                            ];
                    }else{
                        $responseData['client-assign'] = null;
                    }



                    if(!empty($project->project_manager)){
                        $responseData['project-manager-assign'] =    [
                                                                'project_manager'   =>(string)$project->project_manager,
                                                                'supervisor'        =>(string)$project->supervisor,
                                                                'contractor_type'   =>(string)$project->contractor_type,
                                                                'project_engineer'  =>(string)$project->project_engineer,
                                                                'contract_admin'    =>(string)$project->contract_admin,
                                                                'id'                =>$project->id
                                                            ];
                    }else{
                        $responseData['project-manager-assign'] = null;
                    }

                    if(!empty($project->contract_type)){
                        $responseData['contract-detail'] =    [
                                                                'contract_type'                        =>  (string)$project->contract_type,
                                                                'contract_type_other'                  =>  $project->contract_type_other,
                                                                'contract_number'                      =>  $project->contract_number,
                                                                'commencement_date'                    =>  $project->commencement_date,
                                                                'completion_date'                      =>  $project->completion_date,
                                                                'payment_term'                         =>  $project->payment_term,
                                                                'payment_term_other'                   =>  $project->payment_term_other,
                                                                'claims_certification_period'          =>  (string)$project->claims_certification_period,
                                                                'claims_certification_period_other'    =>  (string)$project->claims_certification_period_other,
                                                                'id'                                   =>  $project->id
                                                            ];
                    }else{
                        $responseData['contract-detail'] = null;
                    }


                    if(!empty($project->contract_value)){
                        $responseData['schedule-rates'] =    [
                                                                'lump_sum'                      =>  (string)$project->lump_sum ?? 0,
                                                                'schedule_of_rate'              =>  (string)$project->schedule_of_rate ?? 0,
                                                                'contract_value'                =>  $project->contract_value,
                                                                'contract_value_gst'            =>  $project->contract_value_gst,
                                                                'provisional_sum_total'         =>  $project->provisional_sum_total,
                                                                'provisional_sum_total_gst'     =>  $project->provisional_sum_total_gst,
                                                                'assign_profit_margin'          =>  $project->assign_profit_margin,
                                                                'assign_profit_margin_value'    =>  $project->assign_profit_margin_value,
                                                                'insurance_percentage'          =>  $project->insurance_percentage,
                                                                'insurance_percentage_value'    =>  $project->insurance_percentage_value,
                                                                'id'                            =>  $project->id
                                                            ];
                    }else{
                        $responseData['schedule-rates'] = null;
                    }


                    if(!empty($project->practical_completion)){
                        $responseData['bank-guarantee'] =    [
                                                                'bank_guarantee_required'               =>  (string)$project->bank_guarantee_required ?? 0,
                                                                'practical_completion'                  =>  $project->practical_completion,
                                                                'practical_completion_amount'           =>  $project->practical_completion_amount,
                                                                'custom_practical_completion'           =>  $project->custom_practical_completion,
                                                                'final_completion'                      =>  $project->final_completion,
                                                                'final_completion_amount'               =>  $project->final_completion_amount,
                                                                'custom_final_completion'               =>  $project->custom_final_completion,
                                                                'id'                                    =>  $project->id
                                                            ];
                    }else{
                        $responseData['bank-guarantee'] = null;
                    }

                    if(!empty($project->cash_practical_completion)){
                        $responseData['cash-retentions'] =   [
                            'cash_retentions_required'                   =>  (string)$project->cash_retentions_required ?? 0,
                            'cash_practical_completion'                  =>  $project->cash_practical_completion,
                            'cash_practical_completion_amount'           =>  $project->cash_practical_completion_amount,
                            'custom_cash_practical_completion'           =>  $project->custom_cash_practical_completion,
                            'cash_final_completion'                      =>  $project->cash_final_completion,
                            'cash_final_completion_amount'               =>  $project->cash_final_completion_amount,
                            'custom_cash_final_completion'               =>  $project->custom_cash_final_completion,
                            'id'                                         =>  $project->id
                        ];
                    }
                    else{
                        $responseData['cash-retentions'] = null;
                    }
                    if(!empty($project->is_project_pricing_schedule)){
                        $responseData['is-project-pricing-schedule'] = 1;
                    }
                    else{
                        $responseData['is-project-pricing-schedule'] = 0;
                    }
                    if(!empty($assignCodeCount > 0)){
                        $responseData['assign-codes'] =  ProjectAssignCodes::where('project_id',$project_id)->get();

                    }
                    else{
                        $responseData['assign-codes'] = null;
                    }


                    $material_count =  ProjectMaterials::where('project_id',$project_id)->count();
                    if($material_count > 0){

                        $responseData['material-list'] =  ProjectMaterials::where('project_id',$project_id)->get();
                    }
                    else{
                        $responseData['material-list'] = null;
                    }

                    $plant_count =  ProjectPlants::where('project_id',$project_id)->count();
                    if($plant_count > 0){
                        $responseData['plant-list'] =  ProjectPlants::where('project_id',$project_id)->get();
                    }
                    else{
                        $responseData['plant-list'] = null;
                    }

                    $labour_count =  ProjectLabours::where('project_id',$project_id)->count();
                    if($labour_count > 0){
                        $responseData['labour-list'] =  ProjectLabours::where('project_id',$project_id)->get();
                    }
                    else{
                        $responseData['labour-list'] = null;
                    }


                }
            }
            else{
                $responseData = null;
            }

            return response()->json([
                'status'       => true,
                'statusCode'   => $this->successStatus,
                'message'      => __("latest Project"),
                'data'         => $responseData,
            ], $this->successStatus);
        }
        catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
     }
     public function getAutoGenerateProjectNumber(Request $request){
        try{
            $validator = Validator::make($request->all(), [
                'project_id'          =>'nullable|exists:projects,id',
                'region'              =>'required|exists:project_regions,id',
            ]);

            if ($validator->fails()) {
                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());
            }
            $project_number    = ProjectNumberGenerate($request);
            if(is_array($project_number)){
                $project_number_generate = $project_number['value'];
            }
            return response()->json([
                'status'       => true,
                'statusCode'   => $this->successStatus,
                'message'      => __("Project Number"),
                'data'         => $project_number_generate
            ], $this->successStatus);
        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
     }
    public function SaveProjectSetup(Request $request){
        try{
            $validator = Validator::make($request->all(), [
                'project_name'          =>'required',
                'region'                =>'required|exists:project_regions,id',
                'project_number'        => 'required|string',
                'project_description'   => 'required',
                'project_address'       =>'required',
            ]);

            if ($validator->fails()) {
                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());
            }

            $user      =  Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            if(isset($request->project_id) && !empty($request->project_id)){
                $data = [
                            'project_name'          =>$request->project_name,
                            'project_region'        =>$request->region,
                            'project_number'        =>$request->project_number,
                            'project_description'   =>$request->project_description ?? '',
                            'project_address'       =>$request->project_address ?? '',
                        ];

                $project = Projects::find($request->project_id);
                $project->update($data);
            }else{
                $data = [
                            'project_name'          =>$request->project_name,
                            'project_region'        =>$request->region,
                            'project_number'        =>$request->project_number,
                            'project_description'   =>$request->project_description ?? '',
                            'project_address'       =>$request->project_address ?? '',
                            'step'                  => 1,
                            'user_id'               =>$user->id

                        ];
                $project = Projects::create($data);

            }
            return response()->json([
                'status'       => true,
                'statusCode'   => $this->successStatus,
                'message'      => __("Project setup successfully"),
                'data'         => $project
            ], $this->successStatus);

        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    public function getClients(){
        try{
            $user          = Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            $clients       = Clients::all();
            return response()->json([
                'status'       => true,
                'statusCode'   => $this->successStatus,
                'message'      => __("Client list"),
                'data'         => $clients
            ], $this->successStatus);

        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    public function SaveClient(Request $request){
        try{

            $validator = Validator::make($request->all(), [
                'client_id'             =>'required|exists:clients,id',
                'client_representative' => 'required|string',
                'client_rep_email'      => 'required|email',
                'invoices_sent_to'      => 'required|string',
                'superintendent'        => 'required|string',
                'step'                  => 'required',
            ]);
            if ($validator->fails()) {
                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());
            }

            $user          = Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            if(isset($request->project_id) && !empty($request->project_id)){
                $project =  Projects::find($request->project_id);
                $data    =  [
                                'client_id'             =>$request->client_id,
                                'client_representative' =>$request->client_representative,
                                'client_rep_email'      =>$request->client_rep_email,
                                'invoices_sent_to'      =>$request->invoices_sent_to,
                                'superintendent'        =>$request->superintendent,
                                'step'                  =>($project->client_id ? $project->step : $request->step),
                            ];
                $project->update($data);
            }else{
                $project    = Projects::with('pricing_schedules','assign_codes','materials')->where('step', '!=' , 13)->where('user_id',$user->id)->first();
                $data       =  [
                                    'client_id'             =>$request->client_id,
                                    'client_representative' =>$request->client_representative,
                                    'client_rep_email'      =>$request->client_rep_email,
                                    'invoices_sent_to'      =>$request->invoices_sent_to,
                                    'superintendent'        =>$request->superintendent,
                                    'step'                  =>($project->client_id ? $project->step : $request->step),
                                ];
                $project->update($data);
            }

            return response()->json([
                'status'       => true,
                'statusCode'   => $this->successStatus,
                'message'      => __("Client assigned successfully"),
                'data'         => $project
            ], $this->successStatus);

        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    public function AssignProjectManager(Request $request){
        try{
            $validator = Validator::make($request->all(), [
                'project_manager'   => 'required|exists:users,id',
                'project_engineer'  => 'required|exists:users,id',
                'contract_admin'    => 'required|exists:users,id',
                'supervisor'        => 'required|exists:users,id',

            ]);
            if ($validator->fails()) {
                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());
            }
            $user          = Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            if(isset($request->project_id) && !empty($request->project_id)){
                $project = Projects::find($request->project_id);
                $data    =  [
                                'project_manager'       =>  $request->project_manager,
                                'supervisor'            =>  $request->supervisor,
                                'contractor_type'       =>  $request->contractor,
                                'project_engineer'      =>  $request->project_engineer,
                                'contract_admin'        =>  $request->contract_admin,
                                'step'                  =>  ($project->project_manager ? $project->step : $request->step),
                            ];
                $project->update($data);
            }else{
                $project    =   Projects::with('pricing_schedules','assign_codes','materials')->where('step', '!=' , 13)->where('user_id',$user->id)->first();
                $data       =   [
                                    'project_manager'       =>  $request->project_manager,
                                    'supervisor'            =>  $request->supervisor,
                                    'contractor_type'       =>  $request->contractor,
                                    'project_engineer'      =>  $request->project_engineer,
                                    'contract_admin'        =>  $request->contract_admin,
                                    'superintendent'        =>  $request->superintendent,
                                    'step'                  =>  ($project->project_manager ? $project->step : $request->step),
                                ];
                $project->update($data);
            }

            return response()->json([
                'status'       => true,
                'statusCode'   => $this->successStatus,
                'message'      => __("Project Manager assigned successfully"),
                'data'         => $project
            ], $this->successStatus);
        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    public function getSupervisor(){
        try{
            $supervisors        = $this->getuserByRole(5);
            return response()->json([
                'status'       => true,
                'statusCode'   => $this->successStatus,
                'message'      => __("Supervisor list"),
                'data'         => $supervisors
            ], $this->successStatus);
        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }
    public function getPaymentTermList(){
        try{
            $payment_terms        = $this->getPaymentTerms();
            $responseData         = [];
            if($payment_terms){
                foreach ($payment_terms as $key => $term) {

                    if(is_numeric($term->value)){
                        $value = $term->value.' Days';
                    }else{
                        $value = $term->value;
                    }
                   $responseData[] = ['id'=>$term->id,'value'=>$value];
                }
                $responseData[] = ['id'=>8,'value'=>'Other'];
            }
            return response()->json([
                'status'       => true,
                'statusCode'   => $this->successStatus,
                'message'      => __("Payment term list"),
                'data'         => $responseData
            ], $this->successStatus);
        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }
    public function getContractType(){
        try{
            $contract_type          = $this->getContractTypes();
            $responseData           = [];

            if($contract_type){
                foreach ($contract_type as $key => $type) {
                   $responseData[] = ['id'=>$type->id,'value'=>$type->value];
                }
                $responseData[] = ['id'=>110,'value'=>'Other'];
            }
            return response()->json([
                'status'       => true,
                'statusCode'   => $this->successStatus,
                'message'      => __("Contract type list"),
                'data'         => $responseData
            ], $this->successStatus);
        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    public function AddContractDetail(Request $request){
        try{
            $validator = Validator::make($request->all(), [
                'contract_type'         => 'required',
                'contract_type_other'   => Rule::requiredIf(function () use ($request) {
                    return $request->input('contract_type') === 12;
                }),
                'contract_number'       => 'required',
                'commencement_date'     => 'required|date',
                'completion_date'       => 'required|date',
                'payment_term'          => 'required',
                'payment_term_other'    => Rule::requiredIf(function () use ($request) {
                    return $request->input('payment_term') === 8;
                }),
                'claims_certification_period'          => 'required',
                'claims_certification_period_other'    => Rule::requiredIf(function () use ($request) {
                    return $request->input('claims_certification_period') === 8;
                })
            ]);
            if ($validator->fails()) {
                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());
            }
            $user          = Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            if(isset($request->project_id) && !empty($request->project_id)){
                $project = Projects::find($request->project_id);
                $data    =  [
                    'contract_type'                      =>  $request->contract_type,
                    'contract_type_other'                =>  $request->contract_type_other ?? '',
                    'contract_number'                    =>  $request->contract_number,
                    'commencement_date'                  =>  Carbon::parse($request->commencement_date)->format('Y-m-d'),
                    'completion_date'                    =>  Carbon::parse($request->completion_date)->format('Y-m-d'),
                    'payment_term'                       =>  $request->payment_term,
                    'payment_term_other'                 =>  $request->payment_term_other ?? '',
                    'claims_certification_period'        =>  $request->claims_certification_period,
                    'claims_certification_period_other'  =>  $request->claims_certification_period_other ?? '',
                    'step'                               =>  ($project->contract_type ? $project->step : $request->step),
                ];
                $project->update($data);
            }else{
                $project    =   Projects::with('pricing_schedules','assign_codes','materials')->where('step', '!=' , 13)->where('user_id',$user->id)->first();
                $data       =  [
                                    'contract_type'                      =>  $request->contract_type,
                                    'contract_type_other'                =>  $request->contract_type_other ?? '',
                                    'contract_number'                    =>  $request->contract_number,
                                    'commencement_date'                  =>  Carbon::parse($request->commencement_date)->format('Y-m-d'),
                                    'completion_date'                    =>  Carbon::parse($request->completion_date)->format('Y-m-d'),
                                    'payment_term'                       =>  $request->payment_term,
                                    'payment_term_other'                 =>  $request->payment_term_other ?? '',
                                    'claims_certification_period'        =>  $request->claims_certification_period,
                                    'claims_certification_period_other'  =>  $request->claims_certification_period_other ?? '',
                                    'step'                               =>  ($project->contract_type ? $project->step : $request->step),
                                ];
                $project->update($data);
            }

            return response()->json([
                'status'       => true,
                'statusCode'   => $this->successStatus,
                'message'      => __("Contract detail added successfully"),
                'data'         => $project
            ], $this->successStatus);
        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    public function getGSTRates(){
        try {
            $gst_rates    = GstRates::first();
            $response = [
                'status' => true,
                'statusCode' => 200,
                'message' => __("Gst rate list"),
                'data' => $gst_rates
            ];

            return response()->json($response, 200, [], JSON_PRESERVE_ZERO_FRACTION);
        } catch (\Exception $e) {
            return response()->json(['statusCode' => 400, 'message' => $e->getMessage(), 'status' => false], 400);
        }
    }



    public function SaveScheduleOfRates(Request $request){
        try{

            $validator = Validator::make($request->all(), [
                'contract_value'            => 'required',
                'contract_value_gst'        => 'required',
                'provisional_sum_total'     => 'required',
                'provisional_sum_total_gst' => 'required',
                'assign_profit_margin'       => 'required',
                'assign_profit_margin_value' => 'required',
                'insurance_percentage'       => 'required',
                'insurance_percentage_value' => 'required',
            ]);
            if ($validator->fails()) {
                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());
            }

            $user          = Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            if(isset($request->project_id) && !empty($request->project_id)){
                $project = Projects::find($request->project_id);
                $data    =  [
                    'lump_sum'                      =>  $request->lump_sum ?? 0,
                    'schedule_of_rate'              =>  $request->schedule_of_rate ?? 0,
                    'contract_value'                =>  $request->contract_value,
                    'contract_value_gst'            =>  $request->contract_value_gst,
                    'provisional_sum_total'         =>  $request->provisional_sum_total,
                    'provisional_sum_total_gst'     =>  $request->provisional_sum_total_gst,
                    'assign_profit_margin'          =>  $request->assign_profit_margin,
                    'assign_profit_margin_value'    =>  $request->assign_profit_margin_value,
                    'insurance_percentage'          =>  $request->insurance_percentage,
                    'insurance_percentage_value'    =>  $request->insurance_percentage_value,
                    'step'                          =>  ($project->contract_value ? $project->step : $request->step),
                ];

                /*
                 practical completion update after user can change contract value
                */

                $practical_completion           = $project->practical_completion;
                $practical_completion_amount    = $project->practical_completion_amount;
                if(!empty($practical_completion) && !empty($practical_completion_amount)){
                    $amount         = UpdateCompletionAmount($project->id,$request->contract_value_gst);
                    $finalamount    = UpdateFinalCompletion($project->id,$request->provisional_sum_total_gst);
                    if(!empty($amount) && !empty($finalamount)){
                        $data['practical_completion_amount']        = $amount;
                        $data['final_completion_amount']            = $finalamount;
                        $data['cash_practical_completion_amount']   = UpdatePracticalCompletion($project->id,$request->contract_value_gst);
                        $data['cash_final_completion_amount']       = UpdateFinalCashCompletion($project->id,$request->contract_value_gst);
                        $project->update($data);
                    }

                }else{
                    $project->update($data);
                }
            }else{
                $project  =   Projects::with('pricing_schedules','assign_codes','materials')->where('step', '!=' , 13)->where('user_id',$user->id)->first();
                $data     =  [
                                'lump_sum'                      =>  $request->lump_sum ?? 0,
                                'schedule_of_rate'              =>  $request->schedule_of_rate ?? 0,
                                'contract_value'                =>  $request->contract_value,
                                'contract_value_gst'            =>  $request->contract_value_gst,
                                'provisional_sum_total'         =>  $request->provisional_sum_total,
                                'provisional_sum_total_gst'     =>  $request->provisional_sum_total_gst,
                                'assign_profit_margin'          =>  $request->assign_profit_margin,
                                'assign_profit_margin_value'    =>  $request->assign_profit_margin_value,
                                'insurance_percentage'          =>  $request->insurance_percentage,
                                'insurance_percentage_value'    =>  $request->insurance_percentage_value,
                                'step'                          =>  ($project->contract_value ? $project->step : $request->step),
                            ];

                /*
                 practical completion update after user can change contract value
                */

                $practical_completion           = $project->practical_completion;
                $practical_completion_amount    = $project->practical_completion_amount;
                if(!empty($practical_completion) && !empty($practical_completion_amount)){
                    $amount         = UpdateCompletionAmount($project->id,$request->contract_value_gst);
                    $finalamount    = UpdateFinalCompletion($project->id,$request->provisional_sum_total_gst);
                    if(!empty($amount) && !empty($finalamount)){
                        $data['practical_completion_amount']        = $amount;
                        $data['final_completion_amount']            = $finalamount;
                        $data['cash_practical_completion_amount']   = UpdatePracticalCompletion($project->id,$request->contract_value_gst);
                        $data['cash_final_completion_amount']       = UpdateFinalCashCompletion($project->id,$request->contract_value_gst);
                        $project->update($data);
                    }

                }else{
                    $project->update($data);
                }
            }

            return response()->json([
                'status'       => true,
                'statusCode'   => $this->successStatus,
                'message'      => __("Contract value added successfully"),
                'data'         => $project
            ], $this->successStatus);

        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    public function getCompletionList(Request $request){
        try{
            $user          = Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            $CompletionList =  [
                                    ['value' =>'0', 'label' => '0%'],
                                    ['value' => '2.5', 'label' => '2.5%'],
                                    ['value' => '5', 'label' => '5%'],
                                    ['value' => '8', 'label' => 'Custom'],
                                ];

            $CompletionListObjects = [];
            foreach ($CompletionList as $list) {
                $CompletionListObjects[] = (object) $list;
            }
            if(isset($request->project_id) && !empty($request->project_id)){
                $project    = Projects::find($request->project_id);
            }else{
                $project    = Projects::with('pricing_schedules','assign_codes','materials')->where('step', '!=' , 13)->where('user_id',$user->id)->first();
            }

            return response()->json([
            'status'       => true,
            'statusCode'   => $this->successStatus,
            'message'      => __("Completion list"),
            'data'         => $CompletionListObjects,
            'contract_value' => $project->contract_value
            ], $this->successStatus);
        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    public function SaveBankGuarantee(Request $request){
        try{
            $validator = Validator::make($request->all(), [
                'bank_guarantee_required'      => 'required',
                'practical_completion'         => 'required',
                'practical_completion_amount'  => 'required',
                'custom_practical_completion'  =>  Rule::requiredIf(function () use ($request) {
                                                        return $request->input('practical_completion') === 'custom';
                                                    }),
                'final_completion'             => 'required',
                'final_completion_amount'      => 'required',
                'custom_final_completion'      =>  Rule::requiredIf(function () use ($request) {
                                                        return $request->input('final_completion') === 'custom';
                                                    }),
            ]);
            if ($validator->fails()) {
                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());
            }
            $user          = Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            if(isset($request->project_id) && !empty($request->project_id)){
                $project =  Projects::find($request->project_id);
                $data    =  [
                                'bank_guarantee_required'       =>  $request->bank_guarantee_required ?? 0,
                                'practical_completion'          =>  $request->practical_completion,
                                'practical_completion_amount'   =>  $request->practical_completion_amount,
                                'custom_practical_completion'   =>  $request->custom_practical_completion ?? '',
                                'final_completion'              =>  $request->final_completion,
                                'final_completion_amount'       =>  $request->final_completion_amount,
                                'custom_final_completion'       =>  $request->custom_final_completion ?? '',
                                'step'                          =>  ($project->practical_completion ? $project->step : $request->step),
                            ];
                $project->update($data);
            }else{
                $project    =   Projects::with('pricing_schedules','assign_codes','materials')->where('step', '!=' , 13)->where('user_id',$user->id)->first();
                $data       =   [
                                    'bank_guarantee_required'       =>  $request->bank_guarantee_required ?? 0,
                                    'practical_completion'          =>  $request->practical_completion,
                                    'practical_completion_amount'   =>  $request->practical_completion_amount,
                                    'custom_practical_completion'   =>  $request->custom_practical_completion ?? '',
                                    'final_completion'              =>  $request->final_completion,
                                    'final_completion_amount'       =>  $request->final_completion_amount,
                                    'custom_final_completion'       =>  $request->custom_final_completion ?? '',
                                    'step'                          =>  ($project->practical_completion ? $project->step : $request->step),
                                ];
                $project->update($data);
            }

            return response()->json([
                'status'       => true,
                'statusCode'   => $this->successStatus,
                'message'      => __("Bank guarantee added successfully"),
                'data'         => $project
            ], $this->successStatus);
        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    public function SaveCashRetentions(Request $request){
        try{
            $validator = Validator::make($request->all(), [
                'cash_retentions_required'          => 'required',
                'cash_practical_completion'         => 'required',
                'cash_practical_completion_amount'  => 'required',
                'custom_cash_practical_completion'  =>  Rule::requiredIf(function () use ($request) {
                                                            return $request->input('cash_practical_completion') === 'custom';
                                                        }),
                'cash_final_completion'             => 'required',
                'cash_final_completion_amount'      => 'required',
                'custom_cash_final_completion'      =>  Rule::requiredIf(function () use ($request) {
                                                        return $request->input('cash_final_completion') === 'custom';
                                                    }),
            ]);
            if ($validator->fails()) {
                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());
            }
            $user          = Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            if(isset($request->project_id) && !empty($request->project_id)){
                $project    =  Projects::find($request->project_id);
                $data       =  [
                                    'cash_retentions_required'           =>  $request->cash_retentions_required ?? 0,
                                    'cash_practical_completion'          =>  $request->cash_practical_completion,
                                    'custom_cash_practical_completion'   =>  $request->custom_cash_practical_completion,
                                    'cash_practical_completion_amount'   =>  $request->cash_practical_completion_amount ?? '',
                                    'cash_final_completion'              =>  $request->cash_final_completion,
                                    'custom_cash_final_completion'       =>  $request->custom_cash_final_completion,
                                    'cash_final_completion_amount'       =>  $request->cash_final_completion_amount ?? '',
                                    'step'                               =>  ($project->cash_practical_completion ? $project->step : $request->step),
                                ];
                $project->update($data);
            }else{
                $project    =   Projects::with('pricing_schedules','assign_codes','materials')->where('step', '!=' , 13)->where('user_id',$user->id)->first();
                $data       =  [
                                    'cash_retentions_required'           =>  $request->cash_retentions_required ?? 0,
                                    'cash_practical_completion'          =>  $request->cash_practical_completion,
                                    'custom_cash_practical_completion'   =>  $request->custom_cash_practical_completion,
                                    'cash_practical_completion_amount'   =>  $request->cash_practical_completion_amount ?? '',
                                    'cash_final_completion'              =>  $request->cash_final_completion,
                                    'custom_cash_final_completion'       =>  $request->custom_cash_final_completion,
                                    'cash_final_completion_amount'       =>  $request->cash_final_completion_amount ?? '',
                                    'step'                               =>  ($project->cash_practical_completion ? $project->step : $request->step),
                                ];
                $project->update($data);
            }

            return response()->json([
                'status'       => true,
                'statusCode'   => $this->successStatus,
                'message'      => __("Cash retentions added successfully"),
                'data'         => $project
            ], $this->successStatus);
        }
        catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    public function getPriceScheduleSampleUrl(){
        try{
            $url = url('assets/project/pricing_schedule_sample.xlsx');
            return response()->json([
                'status'       => true,
                'statusCode'   => $this->successStatus,
                'message'      => __("Pricing schedule sample url"),
                'data'         => $url
            ], $this->successStatus);
        } catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }
    public function SavePricingSchedule(Request $request){
        try{
            $validator = Validator::make($request->all(), [
                'pricing_schedule'          => 'required|mimes:xlsx',
            ]);
            if ($validator->fails()) {
                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());
            }

            $user    = Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            if ($request->hasFile('pricing_schedule')) {
                $pricing_schedule =   $request->file('pricing_schedule');
                if(isset($request->project_id) && !empty($request->project_id)){
                    $project_id       =  $request->project_id;
                    $project          =  Projects::with('pricing_schedules','assign_codes','materials')->find($project_id);
                }else{
                    $project          =  Projects::with('pricing_schedules','assign_codes','materials')->where('step', '!=' , 13)->where('user_id',$user->id)->first();
                    $project_id       =  $project->id;
                }

                $step                 =   $request->step;
                $import               =   new PricingSchedule($project_id,$step);
                Excel::import($import, $pricing_schedule);

                if (count($import->getErrors()) > 0) {
                    return $this->notAcceptable(__('Code is invalid'));
                }else{
                    $project->update(['is_project_pricing_schedule',1]);
                    return response()->json([
                        'status'       => true,
                        'statusCode'   => $this->successStatus,
                        'message'      => __("Pricing schedule saved successfully"),
                        'data'         => []
                    ], $this->successStatus);
                }
            }

        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    public function getAssignCodeList(){
        try{
            $assign_codes       = ProjectCodeCategories::all();
            $AssignCodesListObjects = [];
            foreach ($assign_codes as $list) {
                $AssignCodesListObjects[] = [
                    'id'=>$list->id,
                    'name'=>$list->name,
                    'code_name'=>$list->code_name,
                    'assign_margin'=>$list->assign_margin,
                ];
            }
            return response()->json([
                'status'       => true,
                'statusCode'   => $this->successStatus,
                'message'      => __("Assign Code List"),
                'data'         => $AssignCodesListObjects
            ], $this->successStatus);
        } catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }
    public function getCodeList(){
        try{
            $code_list       = ProjectCodeCategories::all();
            $CodeListObjects = [];
            foreach ($code_list as $list) {
                $CodeListObjects[] = [
                    'id'=>$list->id,
                    'code_name'=>$list->code_name,
                ];
            }
            return response()->json([
                'status'       => true,
                'statusCode'   => $this->successStatus,
                'message'      => __("Code List"),
                'data'         => $CodeListObjects
            ], $this->successStatus);
        } catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    public function SaveAssignCodes(Request $request){
        try{

            $validator = Validator::make($request->all(), [
                'assign_code' => 'required',
            ]);
            if ($validator->fails()) {
                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());
            }
            $user            = Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            $assign_margins  = $request->assign_code;
            $assign_margins  = json_decode($assign_margins,true);

            $collection      = new Collection($assign_margins);
            $count           = $collection->count();

            if(isset($request->project_id) && !empty($request->project_id)){
                $project_id       =   $request->project_id;
                $project          =   Projects::with('pricing_schedules','assign_codes','materials')->find($project_id);
            }else{
                $project          =   Projects::with('pricing_schedules','assign_codes','materials')->where('step', '!=' , 13)->where('user_id',$user->id)->first();
                $project_id       =   $project->id;
            }

            if(isset($project_id) && !empty($project_id)){

                $project =  Projects::find($project_id);
                $count   =  ProjectAssignCodes::where('project_id',$project_id)->count();
                $data    = ['step'=>  ($count > 0 ? $project->step : $request->step)];
                $project->update($data);

                foreach ($assign_margins as $key => $row) {
                    $assign_code = ProjectAssignCodes::where(['project_id'=>$project_id,'code_id'=>$row['id']])->first();
                    if($assign_code){
                        $assign_code->update(['project_id'=>$project_id,'code_id'=>$row['id'],'assign_margin'=>$row['assign_margin'] ?? '']);
                    }else{
                        ProjectAssignCodes::create(['project_id'=>$project_id,'code_id'=>$row['id'],'assign_margin'=>$row['assign_margin'] ?? '']);
                    }
                }

                return response()->json([
                    'status'       => true,
                    'statusCode'   => $this->successStatus,
                    'message'      => __("Assign code saved successfully"),
                    'data'         => []
                ], $this->successStatus);
        }
        } catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    public function getPricingSchedule(Request $request){
        try{
            $user                 = Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            if(isset($request->project_id) && !empty($request->project_id)){
                $project_id       =   $request->project_id;
                $project          =   Projects::with('pricing_schedules','assign_codes','materials')->find($project_id);

            }else{
                $project          =   Projects::with('pricing_schedules','assign_codes','materials')->where('step', '!=' , 13)->where('user_id',$user->id)->first();
                $project_id       =   $project->id;
            }

            $pricing_schedules    = null;
            if ( (!empty($project)) && $project->pricing_schedules->count() > 0){
                $pricing_schedules = $project->pricing_schedules;
            }
            
            return response()->json([
                'status'       => true,
                'statusCode'   => $this->successStatus,
                'message'      => __("Price schedule list"),
                'data'         => $pricing_schedules
            ], $this->successStatus);
        } catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    public function UpdatePricingSchedule(Request $request){
        try{
            $validator = Validator::make($request->all(), [
                'price_schedule' => 'required',
            ]);
            // Log::info('request',$request->header());
            // Log::info('price_schedule',[$request->price_schedule]);

            // die;
            if ($validator->fails()) {
                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());
            }
            $user            = Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            $codes           = $request->price_schedule;

            $codes           = json_decode($codes,true);

            $count           = count(array_filter($codes));
            //dd($count);
            if(isset($request->project_id) && !empty($request->project_id)){
                $project_id       =   $request->project_id;
                $project          =   Projects::with('pricing_schedules','assign_codes','materials')->find($project_id);
            }else{
                $project          =   Projects::with('pricing_schedules','assign_codes','materials')->where('step', '!=' , 13)->where('user_id',$user->id)->first();
                $project_id       =   $project->id;
            }
            if(isset($project_id) && !empty($project_id)){
                $project =  Projects::find($project_id);
                $count   =  ProjectPricingSchedules::where('project_id',$project_id)->count();
                $data    =  ['step'=>  ($project->is_project_pricing_schedule == 1 ? $project->step : $request->step),'is_project_pricing_schedule'=>1];
                $project->update($data);
                foreach ($codes as $key => $row) {
                    $schedule = ProjectPricingSchedules::where(['project_id'=>$project_id,'id'=>$row['id']])->first();
                    if($schedule){
                        //$codeName = $this->getProjectCodeName($row['code_name']);
                        $schedule->update(['code'=>$row['code_name']]);
                    }
                }
                return response()->json([
                    'status'       => true,
                    'statusCode'   => $this->successStatus,
                    'message'      => __("Pricing schedules updated successfully"),
                    'data'         => []
                ], $this->successStatus);
            }
        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    public function getProjectCodeName($id){
        $code = ProjectCodeCategories::find($id);
        if($code){
            return $code->code_name;
        }
    }

    public function getSupplierList(){
        try{
            $user               = Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            $suppliers          = SupplierCategories::get()->map(function ($supplier) {
                return [
                    'id' => $supplier->id,
                    'supplier_name' => $supplier->name,
                ];
            });

            return response()->json([
                'status'       => true,
                'statusCode'   => $this->successStatus,
                'message'      => __("Supplier List"),
                'data'         => $suppliers
            ], $this->successStatus);
        } catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }
    public function getMaterialList(Request $request){
        try{
            $user                 = Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            if(isset($request->project_id) && !empty($request->project_id)){
                $project_id       =   $request->project_id;
                $project          =   Projects::with('pricing_schedules','assign_codes','materials')->find($project_id);
            }else{
                $project          =   Projects::with('pricing_schedules','assign_codes','materials')->where('step', '!=' , 13)->where('user_id',$user->id)->first();
                $project_id       =   $project->id;
            }
            $materials            = ProjectMaterials::where('project_id',$project_id)->get();
            return response()->json([
                'status'       => true,
                'statusCode'   => $this->successStatus,
                'message'      => __("Material List"),
                'data'         => $materials
            ], $this->successStatus);
        } catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }
    public function MaterialSave(Request $request){
        try{
            $validator = Validator::make($request->all(), [
                'item'       => 'required',
                'supplier'   => 'required|exists:supplier_categories,id',
                'unit'       => 'required',
                'is_docket'  => 'required',
                'category_id'=> 'required',
            ]);
            if ($validator->fails()) {
                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());
            }
            $user                 = Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            if(isset($request->project_id) && !empty($request->project_id)){
                $project_id       =   $request->project_id;
                $project          =   Projects::find($project_id);
            }else{
                $project          =   Projects::with('pricing_schedules','assign_codes','materials')->where('step', '!=' , 13)->where('user_id',$user->id)->first();

                $project_id       =   $project->id;
            }

            $data                 =     [
                                            'project_id'  =>  $project_id,
                                            'category_id'  => $request->category_id, 
                                            'item'        =>  $request->item,
                                            'supplier'    =>  $request->supplier,
                                            'unit'        =>  $request->unit,
                                            'rate'        =>  $request->rate,
                                            'is_docket'   =>  $request->is_docket,
                                        ];

            if(isset($request->id) && !empty($request->id)){
               $material  = ProjectMaterials::find($request->id);
               $material->update($data);
               $message  = 'Material updated successfully';
            }else{
                $count    = ProjectMaterials::where('project_id',$project_id)->count();
                if($count == 0){
                    $pdata    = ['step'=>$request->step,'is_project_material'=>1];
                    $project->update($pdata);
                }
                $material = ProjectMaterials::create($data);
                $message  = 'Material added successfully';
            }

            return response()->json([
                'status'       => true,
                'statusCode'   => $this->successStatus,
                'message'      => __($message),
                'data'         => $material
            ], $this->successStatus);
        } catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    public function deleteMaterial(Request $request){
        try{
            $validator = Validator::make($request->all(), [
                'id'   => 'required|exists:project_materials,id',
            ]);
            if ($validator->fails()) {
                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());
            }
            $id         = $request->id;
            $user       = Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            $material   = ProjectMaterials::find($id);
            if($material){
                $material->delete();
                return response()->json([
                    'status'       => true,
                    'statusCode'   => $this->successStatus,
                    'message'      => __('Material deleted successfully'),
                    'data'         => []
                ], $this->successStatus);
            }

        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    public function getPlantsList(Request $request){
        try{
            $user                 = Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            if(isset($request->project_id) && !empty($request->project_id)){
                $project_id       =   $request->project_id;
                $project          =   Projects::with('pricing_schedules','assign_codes','materials')->find($project_id);
            }else{
                $project          =   Projects::with('pricing_schedules','assign_codes','materials')->where('step', '!=' , 13)->where('user_id',$user->id)->first();
                $project_id       =   $project->id;
            }
            $plants               =  ProjectPlants::where('project_id',$project_id)->get();
            return response()->json([
                'status'       => true,
                'statusCode'   => $this->successStatus,
                'message'      => __("Plant List"),
                'data'         => $plants
            ], $this->successStatus);
        } catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }
    public function PlantSave(Request $request){
        try{
            $validator = Validator::make($request->all(), [
                'plant_id'                  => 'required',
                'plant_type'                => 'required',
                'supplier'                  => 'required',
                'plant_name'                => 'required',
                'plant_capacity'            => 'required',
                'registration_number'       => 'required',
                'make_of_asset'             => 'required',
                'model_of_asset'            => 'required',
                'unit'                      => 'required',
                'rate'                      => 'required|numeric',
                'is_docket'                 => 'required',
            ]);

            $asset   = Assets::where('asset_number',$request->plant_id)->first();
            if($asset){
                $validator = Validator::make($request->all(), [
                    'plant_id'                      => 'required|exists:assets,asset_number',
                    'plant_type'                    => 'required|exists:plant_types,id',
                    'registration_number'           => 'required',
                    'plant_capacity'                => 'required|exists:plant_capacities,id',
                    'supplier'                      => 'required|exists:supplier_categories,id',
                    'plant_name'                    => 'required',
                    'plant_code'                    => "required|unique:assets,asset_code,{$asset->id}",
                    'unit'                          => 'required|exists:units,id',
                    'rate'                          => 'required|numeric',
                    'make_of_asset'                 => 'required',
                    'model_of_asset'                => 'required',
                    'is_docket'                     => 'required',
                ]);
            }else{
                $validator=  Validator::make($request->all(), [
                    'plant_type'                    => 'required|exists:plant_types,id',
                    'plant_capacity'                => 'required|exists:plant_capacities,id',
                    'plant_id'                      => 'required|unique:assets,asset_number',
                    'plant_name'                    => 'required',
                    'supplier'                      => 'required|exists:supplier_categories,id',
                    'plant_code'                    => 'required|unique:assets,asset_code',
                    'registration_number'           => 'required|unique:assets,registration_number',
                    'registration_expiry_date'      => 'nullable|date',
                    'make_of_asset'                 => 'required',
                    'model_of_asset'                => 'required',
                    'unit'                          => 'required|exists:units,id',
                    'rate'                          => 'required',
                ]);

            }
            if ($validator->fails()) {
                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());
            }
            $user                 = Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            if(isset($request->project_id) && !empty($request->project_id)){
                $project_id       =   $request->project_id;
                $project          =   Projects::find($project_id);
            }else{
                $project          =   Projects::with('pricing_schedules','assign_codes','materials')->where('step', '!=' , 13)->where('user_id',$user->id)->first();
                $project_id       =   $project->id;
            }

            if($asset){
                $data    =  [
                                'project_id'                =>  $project_id,
                                'plant_id'                  =>  $asset->id,
                                'plant_type'                =>  $request->plant_type,
                                'plant_capacity'            =>  $request->plant_capacity,
                                'registration_number'       =>  $request->registration_number,
                                'registration_expiry_date'  =>  ($request->registration_expiry_date ? \Carbon\Carbon::parse($request->registration_expiry_date)->format('Y-m-d') : ''),
                                'make_of_asset'             =>  $request->make_of_asset,
                                'model_of_asset'            =>  $request->model_of_asset,
                                'supplier'                  =>  $request->supplier,
                                'plant_name'                =>  $request->plant_name,
                                'plant_code'                =>  $request->plant_code,
                                'unit'                      =>  $request->unit,
                                'rate'                      =>  $request->rate,
                                'is_docket'                 =>  $request->is_docket ?? 0,
                            ];

                    if(isset($request->id) && !empty($request->id)){
                        $plant  = ProjectPlants::find($request->id);
                        $plant->update($data);
                        $message  = 'Plant updated successfully';
                    }else{
                        $count    = ProjectPlants::where('project_id',$project_id)->count();
                        if($count == 0){
                            $pdata    = ['step'=>$request->step,'is_project_plant'=>1];
                            $project->update($pdata);
                        }
                        $plant    = ProjectPlants::create($data);
                        $message  = 'Plant added successfully';
                    }

                }else{
                    $data = [
                        'asset_type'                => $request->plant_type,
                        'asset_capacity'            => $request->plant_capacity,
                        'asset_number'              => $request->plant_id,
                        'asset_name'                => $request->plant_name,
                        'asset_code'                => $request->plant_code,
                        'supplier'                  => $request->supplier,
                        'registration_number'       => $request->registration_number,
                        'registration_expiry_date'  => ($request->registration_expiry_date ? \Carbon\Carbon::parse($request->registration_expiry_date)->format('Y-m-d') : ''),
                        'make_of_asset'             => $request->make_of_asset,
                        'model_of_asset'            => $request->model_of_asset,
                        'unit'                      => $request->unit,
                        'rate'                      => $request->rate,
                        'asset_description'         => '',
                        'created_by'                => Auth::user()->id,
                    ];
                    $asset = Assets::create($data);

                    $data    =  [
                        'project_id'                =>  $project_id,
                        'plant_id'                  =>  $asset->id,
                        'plant_type'                =>  $request->plant_type,
                        'plant_capacity'            =>  $request->plant_capacity,
                        'registration_number'       =>  $request->registration_number,
                        'registration_expiry_date'  =>  ($request->registration_expiry_date ? \Carbon\Carbon::parse($request->registration_expiry_date)->format('Y-m-d') : ''),
                        'make_of_asset'             =>  $request->make_of_asset,
                        'model_of_asset'            =>  $request->model_of_asset,
                        'supplier'                  =>  $request->supplier,
                        'plant_name'                =>  $request->plant_name,
                        'plant_code'                =>  $request->plant_code,
                        'unit'                      =>  $request->unit,
                        'rate'                      =>  $request->rate,
                        'is_docket'                 =>  $request->is_docket ?? 0,
                    ];

                    $plant    = ProjectPlants::create($data);
                    $message  = 'Plant added successfully';
                }

            return response()->json([
                'status'       => true,
                'statusCode'   => $this->successStatus,
                'message'      => __($message),
                'data'         => $plant
            ], $this->successStatus);
        } catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    public function getAssetList(Request $request){
        try{

            $user               = Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            $assets             = Assets::get()->map->only('asset_number', 'id');
            $output             = [];
            foreach($assets as $asset){
                $assetData   = Assets::find($asset['id']);
                $output[]    = ['asset_number'=>$asset['asset_number'],'id'=>$asset['id'],'asset'=>$assetData];
            }

            return response()->json([
                'status'       => true,
                'statusCode'   => $this->successStatus,
                'message'      => __("Assets List"),
                'data'         => $output
            ], $this->successStatus);
        } catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    public function getAssetTypeList(){
        try{
            $user            =  Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            $plantTypes      =  PlantTypes::get();
            return response()->json([
                'status'       => true,
                'statusCode'   => $this->successStatus,
                'message'      => __("Plant type list"),
                'data'         => $plantTypes
            ], $this->successStatus);

        } catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    public function deletePlant(Request $request){
        try{
            $validator = Validator::make($request->all(), [
                'id'   => 'required|exists:project_plants,id',
            ]);
            if ($validator->fails()) {
                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());
            }
            $id         = $request->id;
            $user       = Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            $plant   = ProjectPlants::find($id);
            if($plant){
                $plant->delete();
                return response()->json([
                    'status'       => true,
                    'statusCode'   => $this->successStatus,
                    'message'      => __('Plant deleted successfully'),
                    'data'         => []
                ], $this->successStatus);
            }

        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }


    public function getFieldList(){
        try{
            $user               = Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            $labourList         = $this->getuserByRole(6);
            $labourListObjects  = [];
            foreach ($labourList as $list) {
                $labourListObjects[] =  [
                                            'id'              => $list->id,
                                            'name'            => $list->name,
                                            'employment_name' => $list->contract->employment_name ?? '',
                                            'staff'           => $list->contract->staff ?? '',
                                        ];
            }

            $labourListObjects[]      = [
                                            'id'              => 0,
                                            'name'            => 'Labour Hire',
                                            'employment_name' => '',
                                            'staff'           => '3',
                                        ];
            return response()->json([
                'status'       => true,
                'statusCode'   => $this->successStatus,
                'message'      => __("Field List"),
                'data'         => $labourListObjects
            ], $this->successStatus);
        } catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    public function AddLabour(Request $request){
        try{
            $validator = Validator::make($request->all(), [
                //'user_id'    => 'required|exists:users,id',
                'name'=>'nullable',
                'position'=>'required|exists:labour_positions,id',
                'employer_type'=>'required|exists:user_employment_types,id',
                'supplier'=>'required|exists:supplier_categories,id',
                //'rate'=>'required|exists:labour_positions,rate'
            ]);

            if ($validator->fails()) {
                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());
            }
            $count = ProjectLabours::where('position',$request->position)->count();

            if ($count != null) {
             return $this->notAcceptable(__('Position Already Taken'));
            }
            $user                 = Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            if(isset($request->project_id) && !empty($request->project_id)){
                $project_id       =   $request->project_id;
                $project          =   Projects::find($project_id);
            }else{
                $project          =   Projects::with('pricing_schedules','assign_codes','materials')->where('step', '!=' , 13)->where('user_id',$user->id)->first();
                $project_id       =   $project->id;
            }


            if(isset($request->user_id) && !empty($request->user_id)){
                $user               = User::with('contract')->find($request->user_id);
                $name               = $user->name;
                $employer_type      = $user->contract->staff ?? '';
                $user_id            = $user->id;
                $labour_type        = 1;

            }else{
                $name               = $request->name;
                $employer_type      = 3;
                $user_id            = 0;
                $labour_type        = 2;
            }
           // $labour                = User::with('contract')->find($request->user_id);

           // $employer_name         = $labour->contract->employment_name ?? '';
           // $labour_user_id        = $request->user_id;
            $employment_type       = $request->employer_type;
            $name                  = $name;
            $position              = (int) $request->position;
            $rate                  = LabourPositions::find($position);
            $rate                  = $rate->rate;
            $supplier              = $request->supplier;
            $project_id            = $project_id;
            $data                  =    [
                                            'project_id'        =>  $project_id,
                                            'user_id'           =>  $user_id,
                                            'name'              =>  $name,
                                            'position'          =>  $position,
                                            'employer_type'     =>  $employer_type,
                                            'employment_type'   =>  $employment_type,
                                            'rate'              =>  $rate,
                                            'employer_supplier' =>  $supplier,
                                            'labour_type'       =>  $labour_type,
                                        ];
            if(isset($request->id) && !empty($request->id)){
                $labour  = ProjectLabours::find($request->id);
                $labour->update($data);
                $message  = 'Labour updated successfully';
            }else{
                $count        = ProjectLabours::where('project_id',$project_id)->count();
                if($count == 0){
                    $pdata    = ['step'=>$request->step,'is_project_labourer'=>1,'status'=>1];
                    $project->update($pdata);
                }
                $labour = ProjectLabours::create($data);
                $message  = 'Labour added successfully';
            }

            return response()->json([
                'status'       => true,
                'statusCode'   => $this->successStatus,
                'message'      => __($message),
                'data'         => $labour
            ], $this->successStatus);
        } catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    public function getLabourList(Request $request){

        try{
            $user                 = Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            if(isset($request->project_id) && !empty($request->project_id)){
                $project_id       =   $request->project_id;
                $project          =   Projects::with('pricing_schedules','assign_codes','materials')->find($project_id);

            }else{
                $project          =   Projects::with('pricing_schedules','assign_codes','materials')->where('step',13)->where('user_id',$user->id)->first();
                $project_id       =   $project->id;
            }
            $labours               =  ProjectLabours::where('project_id',$project_id)->get();
            return response()->json([
                'status'       => true,
                'statusCode'   => $this->successStatus,
                'message'      => __("Labour List"),
                'data'         => $labours
            ], $this->successStatus);
        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    public function deleteLabour(Request $request){
        try{
            $validator = Validator::make($request->all(), [
                'id'   => 'required|exists:project_labours,id',
            ]);
            if ($validator->fails()) {
                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());
            }
            $id         = $request->id;
            $user       = Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            $labour     = ProjectLabours::find($id);
            if($labour){
                $labour->delete();
                return response()->json([
                    'status'       => true,
                    'statusCode'   => $this->successStatus,
                    'message'      => __('Labour deleted successfully'),
                    'data'         => []
                ], $this->successStatus);
            }

        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    public function getProjectList(Request $request){
        try{
            $validator = Validator::make($request->all(), [
                'status'    => 'required',
            ]);
            if ($validator->fails()) {
                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());
            }
            $user                 = Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            $projects             = '';
            $search               = '';
            $filter               = '';
            // Filter
            if(isset($request->filter) && !empty($request->filter)){
                $flag             = false;
                $filter           = $request->filter;
                $status           = $request->status;
                $filter = json_decode($filter,true);
                $query  = Projects::where('user_id', $user->id);

                if(is_array($filter) && !empty($filter['area'])){
                    $area = explode(",", $filter['area']);
                    $query->whereIn('project_region', $area);
                    $flag  = true;
                }
                if(is_array($filter) && !empty($filter['manager'])){
                    $manager = explode(",", $filter['manager']);
                    $query->whereIn('project_manager', $manager);
                    // Add a WHERE clause for project_engineer
                    $query->orWhereIn('project_engineer', $manager);
                    $flag  = true;
                }

                if(is_array($filter) && !empty($filter['client'])){
                    $client = explode(",", $filter['client']);
                    $query->whereIn('client_id', $client);
                    $flag  = true;
                }
                if(is_array($filter) && !empty($filter['number'])){
                    $number = explode(",", $filter['number']);
                    $query->whereIn('project_number', $number);
                    $flag  = true;
                }
                if(is_array($filter) && !empty($filter['number'])){
                    $number = explode(",", $filter['number']);
                    $query->whereIn('project_number', $number);
                    $flag  = true;
                }

                if (is_array($filter) && !empty($filter['fromDate']) && !empty($filter['toDate'])) {
                    $startDate  = Carbon::parse($filter['fromDate'])->format('Y-m-d');
                    $endDate    = Carbon::parse($filter['toDate'])->format('Y-m-d');

                    $query->whereDate('projects.created_at', '>=', $startDate)
                          ->whereDate('projects.created_at', '<=', $endDate);
                    $flag  = true;
                }

                if(is_array($filter) && !empty($filter['completionDate'])){
                   $completionDate =  Carbon::parse($filter['completionDate'])->format('Y-m-d');
                    $query->where('projects.completion_date', $completionDate);
                    $flag  = true;
                }


                if(isset($filter['costToDate']) && !empty($filter['costToDate'])){
                    if ($filter['costToDate'] === 0) {
                        $query->orderByDesc('contract_value');
                    } elseif ($filter['costToDate'] === 1) {
                        $query->orderBy('contract_value');
                    }
                    $flag  = true;
                }

                if(isset($filter['profitMargin']) && !empty($filter['profitMargin'])){
                    if (!empty($filter['profitMargin'])) {
                        $query->join('project_assign_codes', 'projects.id', '=', 'project_assign_codes.project_id')
                        ->orderBy('project_assign_codes.assign_margin', $filter['profitMargin'] === 0 ? 'desc' : 'asc');
                    }
                    $flag  = true;
                }

                if(isset($filter['clientSort']) && !empty($filter['clientSort'])){
                    if (!empty($filter['clientSort'])) {
                        $query->join('clients', 'projects.client_id', '=', 'clients.id')
                        ->orderBy('clients.client_name', $filter['clientSort'] === 0 ? 'asc' : 'desc');
                    }
                    $flag  = true;
                }

                if(isset($filter['superintendentSort']) && !empty($filter['superintendentSort'])){

                    if (!empty($filter['superintendentSort'])) {
                        $query->orderBy('superintendent', $filter['superintendentSort'] === 0 ? 'asc' : 'desc');
                    }
                    $flag  = true;
                }

                if(isset($filter['completionSort']) && !empty($filter['completionSort'])){
                    if (!empty($filter['completionSort'])) {
                        $query->orderBy('completion_date', $filter['completionSort'] === 0 ? 'asc' : 'desc');
                    }
                    $flag  = true;
                }
                if(isset($filter['nameSort']) && !empty($filter['nameSort'])){
                    if (!empty($filter['nameSort'])) {
                        $query->orderBy('project_name', $filter['nameSort'] === 0 ? 'asc' : 'desc');
                    }
                    $flag  = true;
                }
                if(isset($filter['numberSort']) && !empty($filter['numberSort'])){
                    if (!empty($filter['numberSort'])) {
                        $query->orderBy('project_number', $filter['numberSort'] === 0 ? 'asc' : 'desc');
                    }
                    $flag  = true;
                }
                if($flag == true){
                    $projects     = $query->where('status',$status)->paginate(10);
                }else{
                    $projects     = $query->where('status',$status)->paginate(10);
                }
                return response()->json([
                    'status'       => true,
                    'statusCode'   => $this->successStatus,
                    'message'      => __("Project List"),
                    'data'         => $projects
                ], $this->successStatus);
            }

            if(isset($request->search) && !empty($request->search) && isset($request->status) && !empty($request->status) ){
                $search           = $request->search;
                $status           = $request->status;
                $projects         = Projects::where('user_id',$user->id)->where('status',$status)->where('project_number', 'like', '%' . $search . '%')->paginate(10);
            }
            else if(isset($request->status) && !empty($request->status)){
                $status           = $request->status;
                $projects         = Projects::where('user_id',$user->id)->where('status',$status)->paginate(10);
            }

            foreach ($projects as $key => $value) {
                $forecast=Forecasts::with('monthRevenues')->where('description_id',$value->id)->first();
                if($forecast){
                    $value->forecast=$forecast;
                }else{
                    $value->forecast=null;
                }
            }
            return response()->json([
                'status'       => true,
                'statusCode'   => $this->successStatus,
                'message'      => __("Project List"),
                'data'         => $projects
            ], $this->successStatus);

        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    public function AddToDiary(Request $request){

        try{
                $validator = Validator::make($request->all(), [
                    'type' => 'required|in:1,2,3',
                ]);

                if($request->type == 1){
                    $validator = Validator::make($request->all(), [
                        'id'     => 'required|exists:project_materials,id',
                    ]);
                }else if($request->type == 2){
                    $validator = Validator::make($request->all(), [
                        'id'     => 'required|exists:project_plants,id',
                    ]);
                }else if($request->type == 3){
                    $validator = Validator::make($request->all(), [
                        'id'     => 'required|exists:project_labours,id',
                    ]);
                }
                if ($validator->fails()) {
                    return $this->sendError($validator->getMessageBag()->first(), $validator->errors());
                }

                if(isset($request->project_id) && !empty($request->project_id)){
                    $project_id       =   $request->project_id;
                    $project          =   Projects::with('pricing_schedules','assign_codes','materials')->find($project_id);

                }else{
                    $project          =   Projects::with('pricing_schedules','assign_codes','materials')->where('step',13)->where('user_id',$user->id)->first();
                    $project_id       =   $project->id;
                }


                if($request->type == 1){
                    $material  = ProjectMaterials::find($request->id);
                    if($material->add_to_diary == 0){
                        $material->update(['add_to_diary'=>1]);
                        $message = 'Added to diary';
                    }else{
                        $material->update(['add_to_diary'=>0]);
                        $message = 'Removed from diary';
                    }
                }
                else if($request->type == 2){
                    $plant  = ProjectPlants::find($request->id);
                    if($plant->add_to_diary == 0){
                        $plant->update(['add_to_diary'=>1]);
                        $message = 'Added to diary';
                    }else{
                        $plant->update(['add_to_diary'=>0]);
                        $message = 'Removed from diary';
                    }
                }
                else if($request->type == 3){
                    $labour  = ProjectLabours::find($request->id);
                    if($plant->add_to_diary == 0){
                        $labour->update(['add_to_diary'=>1]);
                        $message = 'Added to diary';
                    }else{
                        $labour->update(['add_to_diary'=>0]);
                        $message = 'Removed from diary';
                    }
                }
                $user                 = Auth::user();
                if(!$user){
                    return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
                }
                return response()->json([
                    'status'       => true,
                    'statusCode'   => $this->successStatus,
                    'message'      => __($message),
                    'data'         => []
                ], $this->successStatus);
            }
            catch (\Exception $e) {
                return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
            }
    }

    public function getJobCostControlList(Request $request){
        try{
            $validator = Validator::make($request->all(), [
                'project_id'                    => 'required|exists:projects,id',
            ]);
            if ($validator->fails()) {
                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());
            }
            $user    =   Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            $project =   Projects::with('client','pricing_schedules','assign_codes','materials')->where(['id'=>$request->project_id])->first();

            if($project){
                $project_codes    = ProjectCodeCategories::all();
                $project_id       = $project->id;
                if($project_codes){
                    $data                    = [];
                    $total_contract_amount   =  0;
                    $total_budget_amount     =  0;
                    $total_cost_to_date      =  0;
                    $total_current_margin    =  0;
                    $total_final_cost        =  0;
                    $total_budget_variance   =  0;

                    foreach($project_codes as $row){
                        $contract_amount           = getJccContractAmount($row->code_name,$project_id);
                        $budget_amount             = getJccBudgetAmount($row->code_name,$project_id);
                        $cost_to_date              = getJccCostToDate($row->code_name,$project_id);
                        $percentage_complete       = getJccPercentageComplete($row->code_name,$project_id);
                        $cost_to_date              = getJccCostToDate($row->code_name,$project_id);
                        $current_margin            = getJccCurrentMargin($percentage_complete,$contract_amount,$cost_to_date);
                        if($percentage_complete > 0){
                            $final_cost            = getJccFinalCost($percentage_complete,$cost_to_date);
                        }else{
                            $final_cost            = 0.0;
                        }
                        if(!empty($current_margin)){
                            $current_margin_data        = $current_margin.'%';
                        }else{
                            $current_margin_data        = 0.0;
                        }
                        if($percentage_complete > 0){
                            $budget_variance        = $budget_amount - $final_cost;
                        }else{
                            $budget_variance        = 0.0;
                        }
                        $data[]                     = [
                                                        'project_code'          => $row->code_name,
                                                        'description_of_works'  => $row->name,
                                                        'contract_amount'       => $contract_amount,
                                                        'budget_amount'         => $budget_amount,
                                                        'cost_to_date'          => $cost_to_date,
                                                        'percentage_complete'   => $percentage_complete.'%',
                                                        'current_margin'        => $current_margin_data,
                                                        'final_cost'            => $final_cost,
                                                        'budget_variance'       => $budget_variance,
                                                     ];
                        $total_contract_amount      +=  $contract_amount;
                        $total_budget_amount        +=  $budget_amount;
                        $total_cost_to_date         +=  $cost_to_date;
                        $total_current_margin       +=  $current_margin;
                        $total_final_cost           +=  $final_cost;
                        $total_budget_variance      +=  $budget_variance;

                    }

                    if($total_contract_amount > 0){
                        $total                 = [
                            'total_contract_amount'     =>  $total_contract_amount,
                            'total_budget_amount'       =>  $total_budget_amount,
                            'total_cost_to_date'        =>  $total_cost_to_date,
                            'total_current_margin'      =>  $total_current_margin,
                            'total_final_cost'          =>  $total_final_cost,
                            'total_budget_variance'     =>  $total_budget_variance,
                            ];
                    }else{
                        $total  = [] ;
                    }



                }
            }



            return response()->json([
                'status'       => true,
                'statusCode'   => $this->successStatus,
                'message'      => "",
                'data'         => $data,
                'total'        => $total,

            ], $this->successStatus);

        }catch (\Exception $e) {
           return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

}
