<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Api\BaseController as BaseController;
use App\Models\{User,Docket,SubContractors,SubcontractorNameList,SubcontractorTypeWork};
use Illuminate\Support\Facades\Auth;
use DB;
use Validator;

class SubcontractorController extends BaseController
{
    public $successStatus   = 200;
    public $errorValidation = 404;
    public $errorStatus     = 400;
    /**
     * User get manager list form
     *
     * @return \Illuminate\Http\Response
     */

     public function SubcontractorSave(Request $request){
        try{
            $validator = Validator::make($request->all(), [
                'business_name'                        => 'required|exists:subcontractor_name_list,id',
                'contractor_id'                        => 'nullable|exists:sub_contractors,id',
                'business_name_other'                  => 'nullable|exists:subcontractor_name_list,id',
                'subcontractor_asset_id'               => 'required',
                'type_of_work'                         => 'required|exists:subcontractor_type_of_work,id',
                'type_of_work_other'                   => 'nullable|exists:subcontractor_type_of_work,id',
                'is_docket'                            => 'required|in:1,2',

            ]);

            if ($validator->fails()) {
                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());
            }

            $user                   =  Auth::user();
            $subcontractor          =  SubcontractorNameList::find($request->business_name);

            $data       =   [
                                'business_name'               =>  $request->business_name,
                                'business_name_other'         =>  $request->business_name_other ?? '',
                                'rep_name'                    =>  $subcontractor->rep_name ?? '',
                                'subcontractor_asset_id'      =>  $request->subcontractor_asset_id,
                                'type_of_work'                =>  $request->type_of_work,
                                'type_of_work_other'          =>  $request->type_of_work_other ?? '',
                                'created_by'                  =>  $user->id,
                                'is_docket'                   =>  $request->is_docket
                            ];

            if(isset($request->contractor_id) && !empty($request->contractor_id)){
                $subContractor        =  SubContractors::where('id',$request->contractor_id)->first();
                if($subContractor){
                    $subContractor->update($data);
                    $message    = 'SubContractor Updated Successfully';
                }else{
                    return $this->notAcceptable(__('Invalid subContractor id'));
                }
            }else{
                $subContractor          =  SubContractors::create($data);
                $message                = 'SubContractor Added Successfully';
            }

            if($request->is_docket == 1){
                $subContractor->docket_message = 'Please attach all relevant dockets to check against invoices.';
            }else{
                $subContractor->docket_message = '';
            }
            
            return response()->json([
                'status'       => true,
                'statusCode'   => $this->successStatus,
                'message'      => __($message),
                'data'         => $subContractor
            ], $this->successStatus);

            
        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    public function SubcontractorNameList(Request $request){
        try{
            $user         =  Auth::user();
            $name_list       =  SubcontractorNameList::all();
            return response()->json([
                'status'       => true,
                'statusCode'   => $this->successStatus,
                'message'      => __("Subcontractor Name list"),
                'data'         => $name_list
            ], $this->successStatus);
        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }
    public function SubcontractorTypeOfWorkList(Request $request){
        try{
            $user           =  Auth::user();
            $type_of_work   =  SubcontractorTypeWork::all();
            return response()->json([
                'status'       => true,
                'statusCode'   => $this->successStatus,
                'message'      => __("Subcontractor Type of work list"),
                'data'         => $type_of_work
            ], $this->successStatus);
        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }
    public function SubcontractorList(){
        try{
            $user               =  Auth::user();
            $sub_contractors    =  SubContractors::where('created_by', $user->id)->orderByDesc('created_at')->get();          
              return response()->json([
                'status'       => true,
                'statusCode'   => $this->successStatus,
                'message'      => __("Subcontractor list"),
                'data'         => $sub_contractors
            ], $this->successStatus);
        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    } 
    
    
    
}
