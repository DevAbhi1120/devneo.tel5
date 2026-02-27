<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Api\BaseController as BaseController;
use App\Models\{User,Projects,Supplier,Assets,ProjectMaterials,DiaryLabourCodes,DiaryLabours,Forecasts,MonthlyForecastRevenues,DiaryPlants,DiaryPlantsCodes,DiaryMaterials,DiaryMaterialCodes,DiaryStatus,ProjectLabours};
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use DB;
use Validator;
use Illuminate\Support\Facades\Log;

class ForecastController extends BaseController
{
    public $successStatus   = 200;
    public $errorValidation = 404;
    public $errorStatus     = 400;
    /**
     * User get manager list form
     *
     * @return \Illuminate\Http\Response
     */

    #@==== Create Forecast Setup ====@#
    public function createForecastSetup(Request $request){
        try{
            $validator = Validator::make($request->all(), [
                'project_id'          => 'required',
                'total_value'   => 'required',
                'total_percent'     => ['required', 'numeric', 'max:100'],
            ]);

            if ($validator->fails()) {
                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());
            }

            $user =  Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            $projectData=Projects::where('id',$request->project_id)->first();
            if($projectData){
                $checkForecast=Forecasts::where('description_id',$request->project_id)->first();
                if(empty($checkForecast)){
                    $contract_value=$projectData->contract_value;
                    $margin=$projectData->assign_profit_margin;
                    $budget_value = $contract_value * 100 / (100 + $margin);
                    $forcastData['description_id']=$request->project_id;
                    $forcastData['contract_value']=$contract_value;
                    $forcastData['budget_value']=round($budget_value,2);
                    $forcastData['total']=$request->total_value;
                    $forcastData['total_percentage']=$request->total_percent;
                    $forcastData['status']="1";
                    $createForecast=Forecasts::create($forcastData);
                    $month_revenue=json_decode($request->month_revenue,true);
                    foreach($month_revenue as $revenue){
                        $revenue['forecast_id']=$createForecast->id;
                        $revenue['year']=Carbon::now()->format('Y');
                        $revenue['month']=$revenue['month'];
                        $revenue['forecast_claim']=$revenue['claim'];
                        $revenue['forecast_claim_value']=$revenue['value'];
                        MonthlyForecastRevenues::create($revenue);
                    }
                    $message="Forecast added successfully";
                }else{
                    $forcastData['total']=$request->total_value;
                    $forcastData['total_percentage']=$request->total_percent;
                    $forcastModal=Forecasts::find($checkForecast->id);
                    $createForecast=$forcastModal->update($forcastData);
                    $month_revenue=json_decode($request->month_revenue,true);
                    MonthlyForecastRevenues::where('forecast_id',$checkForecast->id)->delete();
                    foreach($month_revenue as $revenue){
                        $revenue['forecast_id']=$checkForecast->id;
                        $revenue['year']=Carbon::now()->format('Y');
                        $revenue['month']=$revenue['month'];
                        $revenue['forecast_claim']=$revenue['claim'];
                        $revenue['forecast_claim_value']=$revenue['value'];
                        MonthlyForecastRevenues::create($revenue);
                    }
                    $message="Forecast updated successfully";
                }
                return response()->json([
                    'status'       => true,
                    'statusCode'   => $this->successStatus,
                    'message'      => $message,
                ], $this->successStatus);
            }
        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    #@==== Update Forecast Report ====@#
    public function createForecastReport(Request $request){
        try{
            $validator = Validator::make($request->all(), [
                'project_id'          => 'required',
                'total_actual_claim'   => 'required',
            ]);

            if ($validator->fails()) {
                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());
            }

            $user =  Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            $projectData=Projects::where('id',$request->project_id)->first();
            if($projectData){
                $checkForecast=Forecasts::where('description_id',$request->project_id)->first();
                if($checkForecast){
                    $forcastModal=Forecasts::find($checkForecast->id);
                    $forcastData['total_actual_claim']=$request->total_actual_claim;
                    $forcastModal->update($forcastData);
                    $month_revenue=json_decode($request->month_revenue,true);
                    foreach($month_revenue as $revenue){
                        $monthlyRevenue=MonthlyForecastRevenues::find($revenue['id']);
                        $revenue['actual_month_claim']=$revenue['actual_month_claim'];
                        $revenue['forecast_actual_difference']=$revenue['difference'];
                        $monthlyRevenue->update($revenue);
                    }

                    return response()->json([
                        'status'       => true,
                        'statusCode'   => $this->successStatus,
                        'message'      => "Report Updated Successfully",
                    ], $this->successStatus);

                }

            }
        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

}
