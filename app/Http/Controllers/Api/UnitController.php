<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Api\BaseController as BaseController;
use App\Models\{User,Units};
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

class UnitController extends BaseController
{
    public $successStatus   = 200;
    public $errorValidation = 404;
    public $errorStatus     = 400;
    /**
     * User get manager list form
     *
     * @return \Illuminate\Http\Response
     */
    public function getUnitList(Request $request){
        try{
            $validator = Validator::make($request->all(), [
                'type' => 'required|in:1,2',
            ]);

            if ($validator->fails()) {
                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());
            }
            $user            =  Auth::user();
            $units           =  Units::where('type',$request->type)->get();

            return response()->json([
                'status'       => true,
                'statusCode'   => $this->successStatus,
                'message'      => __("Unit list"),
                'data'         => $units
            ], $this->successStatus);
        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }
}