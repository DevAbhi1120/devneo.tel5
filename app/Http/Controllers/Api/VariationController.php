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

class VariationController extends BaseController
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
    
    public function AddVariation(Request $request){
        try{
            $validator = Validator::make($request->all(), [
                'project_id'                    => 'required|exists:projects,id',
                'variation_id'                  => 'nullable|exists:variation,id',
                'principal'                     => 'required',
                'sep_portion'                   => 'required',
                'rfi_ref_no'                    => 'required',
                'description'                   => 'required',
            ]);

            if ($validator->fails()) {
                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());
            }

            $user           =  Auth::user();
            $project        =  Projects::where(['id'=>$request->project_id,'user_id'=>$user->id])->first();
            if($project){

               // dd($request->all());
                $data       =   [
                                    'project_id'                         =>  $project->id,
                                    'principal'                          =>  $request->principal,
                                    'neo_var_no'                         =>  getNeoVarNumber($project->project_number),
                                    'client_var_no'                      =>  getNeoVarNumber($project->project_number),
                                    'sep_portion'                        =>  $request->sep_portion,
                                    'rfi_ref_no'                         =>  $request->rfi_ref_no,
                                    'variation_description_location'     =>  $request->description,
                                    'created_by'                         =>  $user->id,
                                ];
                if(isset($request->variation_id) && !empty($request->variation_id)){
                    $variation     =  Variation::find($request->variation_id);
                    $variation->update($data);
                    $message = 'Variation Updated Successfully';
                }else{
                    $variation      =  Variation::create($data);
                    $message        = 'Variation Added Successfully';
                }
                if(!empty($request->variation_detail)){
                    $variation_detail       = json_decode($request->variation_detail,true);
                    $total_variation_claim  = array_reduce($variation_detail, function($carry, $item) {
                        if ($item['amount'] === null) {
                            return $carry;
                        }
                        return $carry + $item['amount'];
                    });

                  

                    foreach($variation_detail as $key=>$item){
                        $data                   =   [
                                                        'variation_id'                  =>  $variation->id,
                                                        'variation_detail'              =>  $item['value_detail'],
                                                        'qty'                           =>  $item['qty'],
                                                        'unit'                          =>  $item['unit']['id'],
                                                        'rate'                          =>  $item['rate'],
                                                        'amount'                        =>  $item['amount'],
                                                   ];
                        if(isset($item['id'])){
                            if(!empty($item['id'])){
                                $variationValue         = VariationValues::find($item['id']);
                                if($variationValue){
                                    $variationValue->update($data);
                                }else{
                                    VariationValues::create($data);
                                }
                            }
                        }else{
                            VariationValues::create($data);
                        }
                        
                        
                    }

                    if($variation){
                        if($request->hasFile('user_signature')) {
                            $fileName                    = time().'_'.$request->user_signature->getClientOriginalName();
                            $path                        = $request->file('user_signature')->store('public/variation/'.$variation->id);
                            $user_signature              = basename($path);
                        }
        
                        $status             =  1;
                        $date_approval      = date('d-m-y');
                        $data               = [
                                                'total_variation_claim'=> $request->total_variation_claim ?? $total_variation_claim,
                                                'claim_no'=>$request->claim_no,
                                                'number_of_day'=>$request->number_of_day,
                                                'supervison_recovery'=>$request->supervison_recovery,
                                                'supervison_recovery_above'=>$request->supervison_recovery_above,
                                                'prepared_by'=>$user->id,
                                                'user_signature'=>$user_signature ?? '',
                                                'date_approval'=>\Carbon\Carbon::parse($date_approval)->format('Y-m-d'),
                                                'step'=>2,
                                                'status'=>$status
                                            ];
                        $variation->update($data);
                    }
                    return response()->json([
                        'status'       => true,
                        'statusCode'   => $this->successStatus,
                        'message'      => __($message),
                        'data'         => $variation
                    ], $this->successStatus);

                }
               
            }else {
                return $this->notAcceptable(__('Invalid project id'));
            }
        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    public function getVariationFields(Request $request){
        try{
            $validator = Validator::make($request->all(), [
                'project_id'    => 'required|exists:projects,id',
            ]);

            if ($validator->fails()) {
                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());
            }
            $responseData =  null;
            $user         =  Auth::user();
            $project      =  Projects::with('client','pricing_schedules','assign_codes','materials')->where(['user_id'=>$user->id,'id'=>$request->project_id])->first();
            if($project){
                if($project->project_region == 1){
                    $project_region = 'Metro & Hills';
                } else if($project->project_region == 2){
                    $project_region = 'North';
                }else if($project->project_region == 3){
                    $project_region = 'South';
                }else if($project->project_region == 4){
                    $project_region = 'Regional';
                }
                $responseData = [
                    'project_number'            =>  $project->project_number,
                    'project_region'            =>  $project_region,
                    'client_representative'     =>  $project->client_representative,
                    'neo_var_no'                =>  getNeoVarNumber($project->project_number),
                    'client_var_no'             =>  getNeoVarNumber($project->project_number),
                    'contract_no'               =>  $project->contract_number,
                    'name'                      =>  $user->name ?? ''
                ];

                return response()->json([
                    'status'       => true,
                    'statusCode'   => $this->successStatus,
                    'message'      => __("Variation detail"),
                    'data'         => $responseData
                ], $this->successStatus);
            }else {
                return $this->notAcceptable(__('Invalid project id'));
            }

        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    public function VariationList(Request $request){
        try{
            $validator = Validator::make($request->all(), [
                'project_id'  => 'required|exists:projects,id',
            ]);

            if ($validator->fails()) {
                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());
            }
            $responseData =  null;
            $user         =  Auth::user();
            $project      =  Projects::with('client','pricing_schedules','assign_codes','materials')->where(['user_id'=>$user->id,'id'=>$request->project_id])->first();

            if($project){
                $variation = Variation::with('variation_value')
                ->where('project_id',$project->id)
                ->where('created_by',$user->id)
                ->orderBy('id', 'desc')
                ->get();
                return response()->json([
                    'status'       => true,
                    'statusCode'   => $this->successStatus,
                    'message'      => __("Variation list"),
                    'data'         => $variation
                ], $this->successStatus);
            }else {
                return $this->notAcceptable(__('Invalid project id'));
            }
            
        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }
    

    public function DownloadVariation(Request $request){

        try{
            $validator = Validator::make($request->all(), [
                'project_id'  => 'required|exists:projects,id',
            ]);

            if ($validator->fails()) {
                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());
            }
            $user         =  Auth::user();
            $project      =  Projects::find($request->project_id);
            if (!$project) {
                return $this->notAcceptable(__('Invalid project id'));
            }
            $variation =  Variation::with('variation_value')->where(['project_id'=>$project->id,'created_by'=>$user->id])->get();
            $fileName  = $project->project_number.'_variation' . '.xlsx';
        
            Excel::store(new VariationExport($variation), 'public/variation/excel/'.$fileName);
            $fileName           = 'variation/excel/' . $fileName;
            $url                = Storage::url($fileName);
            $downloadUrl        =  url($url);;
            $responseData       = ['variation_export_url'=>$downloadUrl];

        return response()->json([
            'status'       => true,
            'statusCode'   => $this->successStatus,
            'message'      => __("Variation download"),
            'data'         => $responseData
        ], $this->successStatus);
        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }
    

}