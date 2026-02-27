<?php



namespace App\Http\Controllers\Api;



use Illuminate\Http\Request;

use App\Http\Controllers\Api\BaseController as BaseController;

use App\Models\{User,UserContracts,Leaves,LeavesCertificates,LeavesStatus};

use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\Mail;

use Illuminate\Support\Carbon;

use Illuminate\Support\Facades\Storage;

use DateTime;

use Validator;

use Hash;







class LeaveController extends BaseController

{

    public $successStatus   = 200;

    public $errorValidation = 404;

    public $errorStatus     = 400;

    /**

     * User get manager list form

     *

     * @return \Illuminate\Http\Response

     */

    



    public function getManagers(Request $request){

        try {

            $validator = Validator::make($request->all(), [

                'type' => ['required', 'in:1,2,3'],

            ]);

            if ($validator->fails()) {

                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());

            }



            //Area manager Type equal to 1

            $project_managers = null;

            if($request->type == 1){

                $project_managers   = User::whereHas('roles', function($q){

                    $q->where('id', 8);

                })->get();

            }else if($request->type == 2){

                $project_managers   = User::whereHas('roles', function($q){

                    $q->where('id', 9);

                })->get();

            }



            else if($request->type == 3){

                $project_managers   = User::whereHas('roles', function($q){

                    $q->where('id', 13);

                })->get();

            }

            



            return response()->json([

                'status'       => true,

                'statusCode'   => $this->successStatus,

                'message'      => __("Manager list successfully"),

                'data'         => $project_managers,

                

            ], $this->successStatus);

        }catch (\Exception $e) {

            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);

        }

    }



    public function insertLeaveUpload(Request $request){

        try {

            $validator = Validator::make($request->all(), [

                'apply_date'            => 'required|date',

                'assigned_to'           => 'required|exists:users,id',

                'leave_type'            => 'required',

                'leave_date'            => 'required|date',

                'return_date'           => 'required|date|after:leave_date',

                'no_of_day'             => 'required',

                'reason'                => 'required',

                'attach_certificate.*'  => 'mimes:png,jpg,jpeg,doc,doc,docx,pdf',

                'user_signature'        => 'required:mimes:png,jpg,jpeg',

            ]);



            if ($validator->fails()) {

                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());

            }

            $user       =  Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            $user_id    =  $user->id;

            if($request->hasFile('user_signature')) {

                $fileName                    = time().'_'.$request->user_signature->getClientOriginalName();

                $path                        = $request->file('user_signature')->store('public/leave_form_'.$user_id);

                $signature                   = basename($path);

            }

            $data = [

                        'user_id'=> Auth::user()->id,

                        'apply_date'=> Carbon::parse($request->apply_date)->format('Y-m-d'),

                        'leave_type'=> $request->leave_type,

                        'leave_date'=> Carbon::parse($request->leave_date)->format('Y-m-d'),

                        'leave_return_date'=> Carbon::parse($request->return_date)->format('Y-m-d'),

                        'no_of_days'=> $request->no_of_day,

                        'message'=> $request->reason,

                        'signature'=> $signature ?? '',

                        'assigned_to'=> $request->assigned_to,

                        'is_publish'=> 1,

                        'status'=> 0,

                    ];



            $leave = Leaves::create($data);

            if($leave){

                // Upload Attach Certificates

                if($request->hasFile('attach_certificate')) {

                    $this->UploadAttachCertificates($request,$leave->id,$user_id);

                }



                $leave  = Leaves::with('certificates')->find($leave->id);

                return response()->json([

                    'status'       => true,

                    'statusCode'   => $this->successStatus,

                    'message'      => __("Leave upload successfully"),

                    'data'         => $leave,

                    

                ], $this->successStatus);

            }

        }catch (\Exception $e) {

            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);

        }

    }



    public function UploadAttachCertificates($request,$lid,$user_id){

        try {

            if($request->hasFile('attach_certificate')) {

                $files = $request->file('attach_certificate');

                foreach($files as $file){

                    $name       = $file->getClientOriginalName();

                    $extension  = $file->extension();

                    if(in_array($extension,['jpg','jpeg','png'])){

                        $type   = 1;

                    }else{

                        $type   = 2;

                    }

                    $fileName                    = time().'_'.$file->getClientOriginalName();

                    $path                        = $file->store('public/leave_form_'.$user_id);

                    $name                        = basename($path);

                    $fileModel                   = new LeavesCertificates;

                    $fileModel->lid              = $lid;

                    $fileModel->name             = $fileName;

                    $fileModel->file_path        = $name;

                    $fileModel->file_extension   = $extension;

                    $fileModel->type             = $type;

                    $fileModel->save();

                }

            }

        }catch (\Exception $e) {

            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);

        }

    }



    public function getLeaveList(){

        try {

            $user   = Auth::user();

            $role   = $user->roles->first();



            /** 

             * Role id 6 for Field User

             * Role id 4 for Manager User

             */

            if($role->id == 6){

                $leaves  = Leaves::with('certificates','leaveaction')->where(['user_id'=>$user->id])->get();

            }else if($role->id == 4){

                $leaves  = Leaves::with('certificates','leaveaction')->where(['assigned_to'=>$user->id])->get();

            }



            if ($leaves) {

                $responseData = [];

                foreach ($leaves as $leave) {

                    $fileName   = 'leave_form_' . $leave->user_id . '/' . $leave->signature;

                    $url        = Storage::url($fileName);

                    $url        = url($url);

                    $leaveData  = [

                                    'id' => $leave->id,

                                    'user_id' => $leave->user_id,

                                    'apply_date' => $leave->apply_date,

                                    'leave_type' => $leave->leave_type,

                                    'leave_date' => $leave->leave_date,

                                    'leave_return_date' => $leave->leave_return_date,

                                    'no_of_days' => $leave->no_of_days,

                                    'message' => strip_tags($leave->message),

                                    'signature' => $url,

                                    'assigned_to' => $leave->assigned_to,

                                    'is_publish' => $leave->is_publish,

                                    'status' => $leave->status,

                                    'created_at' => $leave->created_at,

                                    'updated_at' => $leave->updated_at,

                                    'status_title' => $leave->status_title,

                                    'type' => $leave->type,

                                    'assign_name' => $leave->assign_name,

                                ];

                    

                    if($leave->certificates->count() > 0){

                        foreach ($leave->certificates as $attachment) {

                            $fileName   = 'leave_form_/' . $user->id . '/' . $attachment->file_path;

                            $url        = Storage::url($fileName);

                            $url        = url($url);

                            $attachmentData = [

                                'id' => $attachment->id,

                                'lid ' => $attachment->lid,

                                'name' => $attachment->name,

                                'file_path' => $url,

                                'extension' => $attachment->file_extension,

                                'type' => $attachment->type,

                                'created_at' => $attachment->created_at,

                                'updated_at' => $attachment->updated_at,

                            ];

                            $leaveData['attachments'] = (object) $attachmentData; // Convert attachmentData to an object and assign it to attachments

                        }

                    }

                  

            

                    if($leave->leaveaction){

                        $item               = $leave->leaveaction;

                        $fileName           = 'leave_form_/' . $user->id . '/' . $item->signature;

                        $url                = Storage::url($fileName);

                        $url                = url($url);

                        $leaveactiontData   = [

                                                'id' => $item->id,

                                                'leave_id' => $item->leave_id,

                                                'received_date' => $item->received_date,

                                                'signature' => $url,

                                                'action_by' => $item->action_by,

                                                'status' => $item->status,

                                                'comment' => strip_tags($item->comment),

                                                'created_at' => $item->created_at,

                                                'updated_at' => $item->updated_at,

                                                ];

                        $leaveData['leaveaction'] = (object) $leaveactiontData; 

                        

                    }

                   

        

                    $responseData[] = $leaveData;

                }

                return response()->json([

                    'status'       => true,

                    'statusCode'   => $this->successStatus,

                    'message'      => __("Leave list"),

                    'data'         => $responseData,

                ], $this->successStatus);

            }

        

        }catch (\Exception $e) {

            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);

        }

    }



    public function ActionLeave(Request $request){

        try {

            $validator = Validator::make($request->all(), [

                'id'                 => 'required|exists:leaves,id',

                'status'             => 'required',

                'user_signature'     => 'mimes:png,jpg,jpeg',

            ]);



            if ($validator->fails()) {

                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());

            }

            $user           =  Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            $user_id        =  $user->id; 

            $id             =  $request->id;

            $received_date  = date('Y-m-d');

            $leave          = Leaves::with('certificates','manager')->where('assigned_to',$user_id)->find($id);

            if($leave){

                if($request->hasFile('user_signature')) {

                    $fileName                    = time().'_'.$request->user_signature->getClientOriginalName();

                    $path                        = $request->file('user_signature')->store('public/leave_action/media/'.$user_id);

                    $signature                   = basename($path);

                }

                $status = 0;

                if($request->status == 1){

                    $status     = 1;

                    $message    = 'Approved';

                }else if($request->status == 2){

                    $status     = 2;

                    $message    = 'Rejected';

                }

                else if($request->status == 3){

                    $status     = 3;

                    $message    = 'Save Draft';

                }

                $data = [

                            'leave_id'=> $id,

                            'received_date'=> Carbon::parse($received_date)->format('Y-m-d'),

                            'signature'=> $signature ?? '',

                            'action_by'=> $user_id,

                            'status'=> $status ?? 0,

                            'comment'=> $request->comment ?? '',

                        ];

    

                LeavesStatus::create($data);

                $leave->update(['status'=>$status]);

                return response()->json([

                    'status'       => true,

                    'statusCode'   => $this->successStatus,

                    'message'      => __("Leave $message successfully"),

                    'data'         => $leave,

                ], $this->successStatus);

            }else{

                return $this->notAcceptable(__('Invalid Leave id.'));

            }



        }catch (\Exception $e) {

            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);

        }

    }

}