<?php



namespace App\Http\Controllers\Api;



use Illuminate\Http\Request;

use App\Http\Controllers\Api\BaseController as BaseController;

use App\Models\{User,UserContracts,Timesheets,TimesheetDailySummaries,Projects,JobTimesheets};

use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\Mail;

use Illuminate\Support\Carbon;

use Illuminate\Support\Facades\Storage;

use DateTime;

use Validator;

use Hash;

use App\Http\Traits\{TimesheetTrait};





class TimeSheetController extends BaseController

{

    use TimesheetTrait;

    public $successStatus   = 200;

    public $errorValidation = 404;

    public $errorStatus     = 400;

    /**

     * User get manager list form

     *

     * @return \Illuminate\Http\Response

     */

    

    public function getProjectNo(){

        try{

            $ProjectType =  [

                                ['value' => 1, 'label' => 'Metro & Hills'],

                                ['value' => 2, 'label' => 'North'],

                                ['value' => 3, 'label' => 'South'],

                                ['value' => 4, 'label' => 'Regional'],

                            ];

                        

            $ProjectTypeObjects = [];

            foreach ($ProjectType as $type) {

                $ProjectTypeObjects[] = (object) $type;

            }

            return response()->json([

                'status'       => true,

                'statusCode'   => $this->successStatus,

                'message'      => __("Project Number list"),

                'data'         => $ProjectTypeObjects

            ], $this->successStatus);

        

        }catch (\Exception $e) {

            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);

        }

    }



    public function getProjectCode(){

        try{

            $project_codes      = $this->getProjectCodes();

            return response()->json([

                'status'       => true,

                'statusCode'   => $this->successStatus,

                'message'      => __("Project Code list"),

                'data'         => $project_codes

            ], $this->successStatus);

        }catch (\Exception $e) {

            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);

        }

    }

    public function insertTimeSheet(Request $request){

        try {

            $validator = Validator::make($request->all(), [

                'assigned_to'           => 'required|exists:users,id',

                'project_code'          => 'required|exists:projects,id',

                'rl_hours'              => 'required',

                'jobs'                  => 'required',

                'total_hours'           => 'required',

            ]);



            if ($validator->fails()) {

                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());

            }

            $user       =  Auth::user();

            $user_id    =  $user->id;

            $date       =  date('Y-m-d');

            $data       =  [

                                'user_id'           =>  Auth::user()->id,

                                'assigned_to'       =>  $request->assigned_to,

                                'travel_allowance'  =>  $request->travel_allowance ?? 0,

                                'lafa_allowance'    =>  $request->lafa_allowance ?? 0,

                                'timesheet_date'    =>  $date

                            ];

            $timesheet = Timesheets::create($data);

            if($timesheet){

                $dailySummariryData = [

                    'tid'           =>  $timesheet->id,

                    'project_id'    =>  $request->project_code,

                    'rl_hours'      =>  $request->rl_hours,

                    'sl_hours'      =>  $request->sl_hours ?? 0,

                    'al_hours'      =>  $request->al_hours ?? 0,

                    'unpaid_hours'  =>  $request->unpaid_hours ?? 0,

                    'total_hours'   =>  $request->total_hours,

                ];

                TimesheetDailySummaries::create($dailySummariryData);





                if($request->jobs){

                  $jobs =  json_decode($request->jobs,true);



                    foreach ($jobs as $key => $row) {

                        JobTimesheets::create([

                            'tid'               => $timesheet->id,

                            'job_id'            => $row['value'],

                            'job_start_date'    => $row['dateController'],

                            'job_start_time'    => $row['startController'],

                            'job_on_break'      => $row['onBreakController'],

                            'job_off_break'     => $row['offBreakController'],

                            'job_finish_time'   => $row['finishController'],

                        ]);

                    }

                }



                $timesheet    = Timesheets::with('timsheet_summary')->where('id',$timesheet->id)->first();



                return response()->json([

                    'status'       => true,

                    'statusCode'   => $this->successStatus,

                    'message'      => __("Timesheet upload successfully"),

                    'data'         => $timesheet,

                    

                ], $this->successStatus);

            }

        }catch (\Exception $e) {

            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);

        }

    }





    public function getTimeSheetList(Request $request){

        try {

            $validator = Validator::make($request->all(), [

                'type'      => 'nullable|in:1',

            ]);

            if ($validator->fails()) {

                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());

            }



            $user         = Auth::user();

            if($request->type == 1){

                $timesheet    = Timesheets::with('timsheet_summary')->get();

            }else{

                $timesheet    = Timesheets::with('timsheet_summary')->where('user_id',$user->id)->get();

            }

            return response()->json([

                'status'       => true,

                'statusCode'   => $this->successStatus,

                'message'      => __("timesheet list"),

                'data'         => $timesheet,

            ], $this->successStatus);

        }catch (\Exception $e) {

            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);

        }

    }

    public function updateTimeSheetStatus(Request $request){

        try{
            $validator = Validator::make($request->all(), [
                'timesheet_id'           => 'required',
                'status'          => 'required',
            ]);
            if ($validator->fails()) {
                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());
            }
            $timesheet_id=$request['timesheet_id'];

           $timesheet=Timesheets::find($timesheet_id);
           
           $timesheet->status=$request['status'];
           $timesheet->reject_reason=$request['reason'];
           $timesheet->save();           

            return response()->json([

                'status'       => true,

                'statusCode'   => $this->successStatus,

                'message'      =>"Status update successfully",


            ], $this->successStatus);

        }catch (\Exception $e) {
             
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);

        }

    }

}