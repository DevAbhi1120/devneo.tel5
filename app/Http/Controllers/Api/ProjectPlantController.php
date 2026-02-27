<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Api\BaseController as BaseController;
use App\Models\{User,Clients, Projects, Settings,GstRates,ProjectCodeCategories,ProjectPricingSchedules,ProjectAssignCodes,ProjectMaterials,ProjectPlants,ProjectLabours,ClaimPaymentSummaries,PlantTypes,PlantCapacities};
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

class ProjectPlantController extends BaseController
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
    
    

    public function getPlantTypeList(Request $request){
        try{
           
            $user            =  Auth::user();
            $plantTypes      =  PlantTypes::get();
            return response()->json([
                'status'       => true,
                'statusCode'   => $this->successStatus,
                'message'      => __("Plant type list"),
                'data'         => $plantTypes
            ], $this->successStatus);
            
            
        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

}