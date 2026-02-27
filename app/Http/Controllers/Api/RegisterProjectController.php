<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Api\BaseController as BaseController;
use App\Models\{User,Clients, Projects, Settings,GstRates,ProjectCodeCategories,ProjectPricingSchedules,ProjectAssignCodes,ProjectMaterials,ProjectPlants,ProjectLabours,Supplier,Assets,AssetDocuments,AssetTypes};
use App\Http\Traits\{ClientTrait, UserTrait, SettingTrait,ProjectTrait,ProjectConfigurationTrait};
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\PricingSchedule;
use Illuminate\Validation\Rule;
use DateTime;
use Validator;
use Hash;
use DB;
use Log;

class RegisterProjectController extends BaseController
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
    
    public function RegisterProjectList(Request $request){
        try{
            $validator = Validator::make($request->all(), [
                'project_id'     => 'required|exists:projects,id',
            ]);

            if ($validator->fails()) {
                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());
            }
            $responseData   = '';
            $user           =  Auth::user();
            $project        =  Projects::with('client')->where(['id'=>$request->project_id,'user_id'=>$user->id])->first();
            if($project){
                $contract_type      = $this->getContractTypes();
                $typeArr            = [];
                if($contract_type){
                    foreach ($contract_type as $key => $type) {
                       $typeArr[] = ['id'=>$type->id,'value'=>$type->value];
                    }
                }
                $typeArr[]          = ['id'=>110,'value'=>'Other'];
                $contract_type_name = null;
                $contract_type      = (int) $project->contract_type;
                foreach ($typeArr as $item) {
                    if ($item['id'] === $contract_type) {
                        $contract_type_name = $item['value'];
                        break;
                    }
                }
               
                $responseData = [
                    'project_name'                  => $project->project_name,
                    'project_number'                => $project->project_number,
                    'status'                        => ($project->status == 1) ? 'Active':'Close',
                    'client_name'                   => $project->client->client_name ? $project->client->client_name : '',
                    'client_representative'         => $project->client->client_representative ? $project->client->client_representative : '',
                    'date_commenced'                => Carbon::parse($project->commencement_date)->format('Y-m-d'),
                    'due_date_completion'           => Carbon::parse($project->completion_date)->format('Y-m-d'),
                    'area_manager'                  => getUserName($project->project_manager),
                    'project_engineer'              => getUserName($project->project_engineer),
                    'supervisor'                    => getUserName($project->supervisor),
                    'contract_type'                 => $contract_type_name,
                    'contract_number'               => $project->contract_number,
                    'contract_value'                => $project->contract_value,
                    'claimed_percentage'            => $project->claimed_percentage,
                    'days_to_completion'            => $project->days_to_completion,
                    'budget'                        => $project->budget,
                    'cost_to_date'                  => $project->cost_to_date,
                    'provisional_sum_total'         => $project->provisional_sum_total,
                ];
                return response()->json([
                    'status'       => true,
                    'statusCode'   => $this->successStatus,
                    'message'      => __("Register Project Detail"),
                    'data'         => $responseData
                ], $this->successStatus);
            }else {
                return $this->notAcceptable(__('Invalid project id'));
            }
        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    


    

}