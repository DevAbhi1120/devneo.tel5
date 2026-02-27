<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Api\BaseController as BaseController;
use App\Models\{User,UserContracts,UserCertificates,UserCertificateTitles,UserCertificatesAttachments,Documents,DocumentAttachment,Photos,PhotosAttachment,UserEmploymentTypes,UserPaymentFrequency,UserTimeSheets,LabourPositions,DiaryLabours};
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Carbon;
use Validator;
use Hash;
use Illuminate\Support\Facades\DB;

class UserController extends BaseController
{
    public $successStatus = 200;
    public $errorValidation = 404;
    public $errorStatus = 400;

    /**
     * user login
     *
     * @return \Illuminate\Http\Response
     */
    
    public function checkLogin(Request $request){
        try {
             $accessToken           = $request->bearerToken();
             $user                  = Auth::user();
             $role                  = $user->roles->first();
             $responseData          = [];
             $user->token           = $accessToken;
             $user->certificates    = $user->certificates;
             $user->contract        = $user->contract;
             $user->role_id         = getUserRole($role->id);
             $responseData          = $user;
 
             return response()->json([
                 'status'   => true,
                 'statusCode'   => $this->successStatus,
                 'message'      => __("Login successfully"),
                 'data'         => $responseData,
                 
             ], $this->successStatus);
        } catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    public function getUserCertificateTitle(){
        try {
            $user                              = Auth::user();
            $userCertificateTitles             = UserCertificateTitles::all();
            return response()->json([
                'status'       => true,
                'statusCode'   => $this->successStatus,
                'message'      => __("User certificate title list"),
                'data'         => $userCertificateTitles
            ], $this->successStatus);
        } catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

     public function forgetPassword(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'email' => 'required',
            ]);

            if ($validator->fails()) {
                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());
            }
            $checkEmail = User::where('email', $request->email)->first();
            if ($checkEmail) {
                $otp   = rand(1000, 9999);
                $user  = User::where('id', $checkEmail->id)->update(['otp' => $otp]);
                return response(["status" => 200, "message" => __("OTP send successfully"), 'data' => ["user_id" => $checkEmail->id,'otp'=>$otp]]);
            } else {
                return $this->notAcceptable(__('Please Enter Your Email Correctly.'));
            }
        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    public function resendOtp(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'id' => 'required|exists:users,id',
            ]);

            if ($validator->fails()) {
                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());
            }
        
            $checkUser  = User::where('id', $request->id)->first();
            if ($checkUser) {
                $otp        = rand(1000, 9999);
                User::where('id', $checkUser->id)->update(['otp' => $otp]);
                return response(["status" => 200,  'message' => __('OTP sent successfully.'), 'data' => ["user_id" => $checkUser->id,'otp'=>$otp]]);
            }else{
                return $this->notAcceptable(__('Sorry, User not found.'));
            }
        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }
   
    public function OTPForgetPassword(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'user_id' => 'required|exists:users,id',
                'otp'  => 'required',
            ]);

            if ($validator->fails()) {
                return response(['message' => $validator->errors()->first(), 'statusCode' => $this->errorStatus, 'status' => false], $this->errorStatus);
            }

            $user = User::where('id', $request->user_id)->where('otp', $request->otp)->first();
            if ($user) {
                return response()->json([
                    'status'   => true,
                    'statusCode'   => $this->successStatus,
                    'message'      => __("OTP Verified"),
                    'data'         => ['user_id' => $user->id]
                ], $this->successStatus);
            } else {
                return response()->json(['statusCode' => $this->errorStatus, 'message' => __("OTP not valid"), 'status' => false], $this->errorStatus);
            }
        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }
    public function changeForgotPassword(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'id'         => 'required|exists:users,id',
                'password'   => 'required',
                'c_password' => 'required|same:password',
            ]);

            if ($validator->fails()) {
                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());
            }

            $checkUser = User::where('id', $request->id)->first();
            if ($checkUser) {
                $checkUser->password        = Hash::make($request->password);
                $checkUser->set_password_at = date('Y-m-d H:i:s');
                $checkUser->update();
                return response(["status" => 200, 'message' => __('Password has been Changed successfully'), 'data' => []]);
            } else {
                return $this->notAcceptable(__('Sorry, User not found.'));
            }
        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }

    }
    public function updateMyDetail(Request $request){
        try {
            $validator = Validator::make($request->all(), [
                'first_name'  => 'required',
                'last_name'   => 'required',
                'start_date'  => 'required|date',
            ]);

            if ($validator->fails()) {
                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());
            }

            $user   = Auth::user();
            if($user){
                $data = [
                    'first_name'=>$request->first_name,
                    'last_name'=>$request->last_name,
                    'start_date'=>$request->start_date,
                ];
                $user->update($data);
                $role                  = $user->roles->first();
                $user->certificates    = $user->certificates;
                $user->contract        = $user->contract;
                $user->role_id         = $role->id;
                return response()->json([
                    'status'       => true,
                    'statusCode'   => $this->successStatus,
                    'message'      => __("My Detail update successfully"),
                    'data'         => $user
                ], $this->successStatus);
            }else {
                return $this->notAcceptable(__('Sorry, User not found.'));
            }
        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
        
    }

    public function getEmploymentTypeList(){
        try {
            $user            = Auth::user();
            $employment_list = UserEmploymentTypes::all();
            if($employment_list){
                return response()->json([
                    'status'       => true,
                    'statusCode'   => $this->successStatus,
                    'message'      => __("Employment type list"),
                    'data'         => $employment_list
                ], $this->successStatus);     
            }else {
                return $this->notAcceptable(__('Sorry, Employment types not found.'));
            }
        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }
    public function getPaymentFrequencyList(){
        try {
            $user                   = Auth::user();
            $payment_frequency_list = UserPaymentFrequency::all();
            if($payment_frequency_list){
                return response()->json([
                    'status'       => true,
                    'statusCode'   => $this->successStatus,
                    'message'      => __("Payment frequency list"),
                    'data'         => $payment_frequency_list
                ], $this->successStatus);     
            }else {
                return $this->notAcceptable(__('Sorry, Payment frequency not found.'));
            }
        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }
    public function getTimeSheetRequiredList(){
        try {
            $user                    = Auth::user();
            $timesheet_required_list = UserTimeSheets::all();
            if($timesheet_required_list){
                return response()->json([
                    'status'       => true,
                    'statusCode'   => $this->successStatus,
                    'message'      => __("Timesheet required list"),
                    'data'         => $timesheet_required_list
                ], $this->successStatus);     
            }else {
                return $this->notAcceptable(__('Sorry, Timesheet required not found.'));
            }
        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }
    public function updateMyContract(Request $request){
        try {
            $validator = Validator::make($request->all(), [
                'employment'            => 'required',
                'salary_rate'           => 'required',
                'payment_made'          => 'required',
                'timesheet'             => 'required',
                'staff'                 => 'required|min:1',
                //'contract_file'         => 'required|mimes:png,jpg,jpeg,doc,docx,pdf'
                'contract_file'         => 'required|mimes:pdf'
            ]);

            if ($validator->fails()) {
                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());
            }

            $user   = Auth::user();
            if($user){
                $user_id      = $user->id;
                $userContract = UserContracts::where('user_id',$user->id)->first();

                if($request->hasFile('contract_file')) {
                    if(!empty($userContract->file_name)){
                        $file = 'user_contract_'.$user_id.'/'.$userContract->file_path;
                        Storage::disk('public')->delete($file);
                    }
                   
                    $name       				 = $request->file('contract_file')->getClientOriginalName();
                    $extension  				 = $request->file('contract_file')->extension();
                    $fileName                    = time().'_'.$request->contract_file->getClientOriginalName();
                    $path                        = $request->file('contract_file')->store('public/user_contract_'.$user_id);
                    $name                        = basename($path);
                }
                $data = [
                            'employment_name'       =>  $request->employment,
                            'user_id'               =>  $user->id,
                            'salary_rate'           =>  $request->salary_rate,
                            'payment_made'          =>  $request->payment_made ?? '',
                            'timesheet'             =>  $request->timesheet ?? '',
                            'staff'                 =>  $request->staff,
                            'file_name'             =>  $fileName ?? $userContract->file_name,
                            'file_path'             =>  $name ?? $userContract->file_path,
                            'file_extension'        =>  $extension ?? $userContract->file_extension,
                            'notes'                 =>  $request->notes ?? $userContract->notes,
                        ];
                              if($userContract){
                    $userContract->update($data);
                    $user = User::find($user->id); 
                    $role                  = $user->roles->first(); 
                    $user->certificates    = $user->certificates;
                    $user->contract        = $user->contract;
                    $user->role_id         = $role->id;  
                    return response()->json([
                        'status'       => true,
                        'statusCode'   => $this->successStatus,
                        'message'      => __("My Contract update successfully"),
                        'data'         => $user
                    ], $this->successStatus);
                }else {
                    return $this->notAcceptable(__('Sorry, User Contract not found.'));
                }
               
            }else {
                return $this->notAcceptable(__('Sorry, User not found.'));
            }
        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    public function getCertificates()
     {
        try {
            $user = Auth::user();
            $userCertificates = UserCertificates::where('user_id', $user->id)->get();
        
            if ($userCertificates) {
                $responseData = [];
                foreach ($userCertificates as $certificate) {
                    $certificateData = [
                        'id' => $certificate->id,
                        'user_id' => $certificate->user_id,
                        'title' => $certificate->title,
                        'expiry_date' => $certificate->expiry_date,
                        'created_at' => $certificate->created_at,
                        'updated_at' => $certificate->updated_at,
                    ];
                    $attachmentData = [];
                    foreach ($certificate->attachments as $attachment) {
                        $fileName   = 'user_certificate_'.$certificate->user_id.'/'.$attachment->file_path;
                        $url        = Storage::url($fileName);
                        $url        = url($url);
                        $attachmentData[] = [
                            'id' => $attachment->id,
                            'cid' => $attachment->cid,
                            'name' => $attachment->name,
                            'file_path' => $url,
                            'file_extension' => $attachment->file_extension,
                            'type' => $attachment->type,
                            'created_at' => $attachment->created_at,
                            'updated_at' => $attachment->updated_at,
                        ];
                    }
                    $certificateData['attachments'] = $attachmentData;
                    $responseData[] = $certificateData;
                }
                return response()->json([
                    'status' => true,
                    'statusCode' => $this->successStatus,
                    'message' => __("User Certificates list"),
                    'data' => $responseData
                ], $this->successStatus);
            } else {
                return $this->notAcceptable(__('Sorry, User certificate not found.'));
            }
        } catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
        
        
     }

     public function insertCertificate(Request $request){
        try {
            
            $validator = Validator::make($request->all(), [
                'title'       => 'required',
                'expiry_date' => 'required|date',
                'attachment'  => 'required|mimes:png,jpg,jpeg,doc,docx,pdf',
            ]);

            if ($validator->fails()) {
                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());
            }
            $user        = Auth::user();
            $certificate = new UserCertificates;
            if($certificate){
                $certificate->user_id      = $user->id;
                $certificate->title        = $request->title;
                $certificate->expiry_date  = $request->expiry_date;
                $certificate->save();
                if($request->hasFile('attachment')) {
                    $name       = $request->file('attachment')->getClientOriginalName();
                    $extension  = $request->file('attachment')->extension();
                    if(in_array($extension,['jpg','jpeg','png'])){
                        $type   = 1;
                    }else{
                        $type   = 2;
                    }
                    $fileName                    = time().'_'.$request->attachment->getClientOriginalName();
                    $path                        = $request->file('attachment')->store('public/user_certificate_'.$user->id);
                    $name                        = basename($path);
                    $fileModel                   = new UserCertificatesAttachments;
                    $fileModel->cid              = $certificate->id;
                    $fileModel->name             = $fileName;
                    $fileModel->file_path        = $name;
                    $fileModel->file_extension   = $extension;
                    $fileModel->type             = $type;
                    $fileModel->save();
                } 

                return response()->json([
                    'status'       => true,
                    'statusCode'   => $this->successStatus,
                    'message'      => __("User certificate added successfully"),
                    'data'         => $certificate
                ], $this->successStatus);

            }
            else {
                return $this->notAcceptable(__('Sorry, User certificate not found.'));
            }
        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
     }

    public function editCertificate(Request $request){
        try {
            $validator = Validator::make($request->all(), [
                'id' => 'required|exists:user_certificates,id',
            ]);

            if ($validator->fails()) {
                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());
            }
            $user        = Auth::user();
            $certificate = UserCertificates::where(['user_id'=>$user->id,'id'=>$request->id])->get();
            if($certificate){
                return response()->json([
                    'status'       => true,
                    'statusCode'   => $this->successStatus,
                    'message'      => __("User certificate get successfully"),
                    'data'         => $certificate
                ], $this->successStatus);
            }
            else {
                return $this->notAcceptable(__('Sorry, User certificate not found.'));
            }
        }
        catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    public function updateCertificate(Request $request){
        try {
            
            $validator = Validator::make($request->all(), [
                'id'          => 'required|exists:user_certificates,id',
                'title'       => 'required',
                'expiry_date' => 'required|date',
                'attachment'  => 'nullable|mimes:png,jpg,jpeg,doc,docx,pdf',
            ]);

            if ($validator->fails()) {
                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());
            }
            $user        = Auth::user();
            $certificate = UserCertificates::where(['user_id'=>$user->id,'id'=>$request->id])->first();
            if($certificate){
                $certificate->user_id      = $user->id;
                $certificate->title        = $request->title;
                $certificate->expiry_date  = $request->expiry_date;
                $certificate->save();
                if($request->hasFile('attachment')) {
                    $name       = $request->file('attachment')->getClientOriginalName();
                    $extension  = $request->file('attachment')->extension();
                    if(in_array($extension,['jpg','jpeg','png'])){
                        $type   = 1;
                    }else{
                        $type   = 2;
                    }
                    $fileName                    = time().'_'.$request->attachment->getClientOriginalName();
                    $path                        = $request->file('attachment')->store('public/user_certificate_'.$user->id);
                    $name                        = basename($path);
                    $fileModel                   = new UserCertificatesAttachments;
                    $fileModel->cid              = $certificate->id;
                    $fileModel->name             = $fileName;
                    $fileModel->file_path        = $name;
                    $fileModel->file_extension   = $extension;
                    $fileModel->type             = $type;
                    $fileModel->save();
                } 

                return response()->json([
                    'status'       => true,
                    'statusCode'   => $this->successStatus,
                    'message'      => __("User certificate updated successfully"),
                    'data'         => $certificate
                ], $this->successStatus);

            }
            else {
                return $this->notAcceptable(__('Sorry, User certificate not found.'));
            }
        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    public function deleteCertificate(Request $request){
        try {
            $validator = Validator::make($request->all(), [
                'id'          => 'required|exists:user_certificates,id',
            ]);

            if ($validator->fails()) {
                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());
            }

            $user        = Auth::user();
            $certificate = UserCertificates::where(['user_id'=>$user->id,'id'=>$request->id])->first();
            if($certificate){
                foreach($certificate->attachments as $attachment){
                    $file = 'user_certificate_'.$certificate->user_id.'/'.$attachment->file_path;
                    Storage::disk('public')->delete($file);
                    $certificate->delete();
                }

                return response()->json([
                    'status'       => true,
                    'statusCode'   => $this->successStatus,
                    'message'      => __("User certificate deleted successfully"),
                    'data'         => []
                ], $this->successStatus);
            }else {
                return $this->notAcceptable(__('Sorry, User certificate not found.'));
            }
        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    public function getDocuments(){
        try {
            $user        = Auth::user();
            $documents   = Documents::with('documents')->where(['user_id'=>$user->id])->get();
            if($documents){
            $responseData = [];
            foreach ($documents as $document) {
                $documentsData = [
                    'id' => $document->id,
                    'document_title' => $document->document_title,
                    'document_type' => $document->document_type,
                    'date_submitted' => $document->date_submitted,
                    'submitted_by' => $document->submitted_by,
                    'job_number' => $document->job_number,
                    'notes' => $document->notes,
                    'created_at' => $document->created_at,
                    'updated_at' => $document->updated_at,
                ];
                $attachmentData = [];
                foreach ($document->documents as $attachment) {
                    $fileName   = 'document/'.$user->id.'/'.$attachment->document_path;
                    $url        = Storage::url($fileName);
                    $url        = url($url);
                    $attachmentData[] = [
                        'id' => $attachment->id,
                        'document_id' => $attachment->document_id,
                        'document_path' => $attachment->document_path,
                        'file_path' => $url,
                        'extension' => $attachment->extension,
                        'type' => $attachment->type,
                        'created_at' => $attachment->created_at,
                        'updated_at' => $attachment->updated_at,
                    ];
                }
                $documentsData['attachments'] = $attachmentData;
                $responseData[] = $documentsData;
            }
           
            return response()->json([
                'status'       => true,
                'statusCode'   => $this->successStatus,
                'message'      => __("Document list"),
                'data'         => $responseData
            ], $this->successStatus);
        }
        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    public function getDocumentType(){
        try {
            $documentTypes = [
                ['id' => 1, 'name' => 'Safe Work Method Statement (SWMS)'],
                ['id' => 2, 'name' => 'Job Safety Analysis (JSA)'],
                ['id' => 3, 'name' => 'Personal Protective Equipment (PPE) Register'],
                ['id' => 4, 'name' => 'Site Safety Inspection Checklist'],
                ['id' => 5, 'name' => 'Hazard Report Form'],
                ['id' => 6, 'name' => 'Incident Report Form'],
                ['id' => 7, 'name' => 'Risk Assessment Form'],
                ['id' => 8, 'name' => 'Emergency Response Plan'],
                ['id' => 9, 'name' => 'Work Health and Safety (WHS) Management Plan'],
                ['id' => 10, 'name' => 'Site Induction Checklist'],
                ['id' => 11, 'name' => 'Toolbox Meeting Record'],
                ['id' => 12, 'name' => 'Plant and Equipment Register'],
                ['id' => 13, 'name' => 'Chemical Register'],
                ['id' => 14, 'name' => 'First Aid Register'],
            ];

            $documentTypeObjects = [];
            foreach ($documentTypes as $documentType) {
                $documentTypeObjects[] = (object) $documentType;
            }

            return response()->json([
                'status'       => true,
                'statusCode'   => $this->successStatus,
                'message'      => __("Document Type list"),
                'data'         => $documentTypeObjects
            ], $this->successStatus);
            
        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    public function getJobNumberList(){
        try{
            $jobNumbers = [
                ['value' => 1, 'label' => 'PSV001'],
                ['value' => 2, 'label' => 'PSV002'],
                ['value' => 3, 'label' => 'PSV003'],
                ['value' => 4, 'label' => 'PSV004'],
                ['value' => 5, 'label' => 'PSV005'],
            ];
        
            $jobNumberObjects = [];
            foreach ($jobNumbers as $jobNumber) {
                $jobNumberObjects[] = (object) $jobNumber;
            }
            return response()->json([
                'status'       => true,
                'statusCode'   => $this->successStatus,
                'message'      => __("Job Number list"),
                'data'         => $jobNumberObjects
            ], $this->successStatus);
        
        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    public function AddDocument(Request $request){
        try {
            
            $validator = Validator::make($request->all(), [
                'project_id'             => 'required|exists:projects,id',
                'document_title'         => 'required',
                'document_type'          => 'required',
                'date_submitted'         => 'required|date',
                'submitted_by'           => 'required',
                'job_number'             => 'required',
                'attachment'             => 'required|mimes:png,jpg,jpeg,doc,docx,pdf',
            ]);

            if ($validator->fails()) {
                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());
            }
            $user      = Auth::user();
            $document  = Documents::create([
                            'user_id'               => $user->id,
                            'project_id'            => $request->project_id,
                            'document_title'        => $request->document_title,
                            'document_type'         => $request->document_type,
                            'date_submitted'        => Carbon::parse($request->date_submitted)->format('Y-m-d'),
                            'submitted_by'          => $request->submitted_by,
                            'job_number'            => $request->job_number,
                            'notes'                 => $request->notes ?? '',
                        ]);

                if($request->hasFile('attachment')) {
                    $format     = ['png','jpeg','jpg','doc','docx','pdf'];
                    $extension  = $request->attachment->getClientOriginalExtension(); // get the file extension
                    if(in_array($extension,$format)){
                        if($extension == 'jpg'){
                            $type = 1;
                        }
                        if($extension == 'png'){
                            $type = 2;
                        }
                        if($extension == 'doc' || $extension == 'docx'){
                            $type = 3;
                        }
                        if($extension == 'pdf'){
                            $type = 4;
                        }
                    
                        $fileName                    = time().'_'.$request->attachment->getClientOriginalName();
                        $path                        = $request->attachment->store('public/document/'.$user->id);
                        $document_file               = basename($path);
                        DocumentAttachment::create([
                            'document_id'   => $document->id,
                            'document_path' => $document_file,
                            'extension'     => $extension,
                            'type'          => $type,
                        ]);
                    }
                    
                }

                $document   = Documents::with('documents')->where(['user_id'=>$user->id])->find($document->id);

                return response()->json([
                    'status'       => true,
                    'statusCode'   => $this->successStatus,
                    'message'      => __("Document Added successfully"),
                    'data'         => $document
                ], $this->successStatus);

        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    public function DeleteDocumentFile(Request $request){

        try {
            $id         = $request->id; 
            $user       = Auth::user();
            $document   = DocumentAttachment::find($id);
            if($document){
                $doc        = Documents::where(['id'=>$document->document_id,'user_id'=>$user->id])->first();
                if($document && $doc){
                    $file = 'document/'.$doc->user_id.'/'.$document->document_path;
                    Storage::disk('public')->delete($file);
                    $doc->delete();
                    $document->delete();

                    return response()->json([
                        'status'       => true,
                        'statusCode'   => $this->successStatus,
                        'message'      => __("Document deleted successfully"),
                        'data'         => []
                    ], $this->successStatus);
                }else{
                    return $this->notAcceptable(__('Oops Something went wrong'));
                }
            }else {
                return $this->notAcceptable(__('Sorry, Document not found.'));
            }
        }
        catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    public function getPhotos(){
        try {
            $user   = Auth::user();
            $photos = Photos::with('photos')->where(['user_id' => $user->id])->get();
            if ($photos) {
                $responseData = [];
                foreach ($photos as $photo) {
                    $photoData = [
                        'id' => $photo->id,
                        'name' => $photo->name,
                        'created_at' => $photo->created_at,
                        'updated_at' => $photo->updated_at,
                    ];
        
                    foreach ($photo->photos as $attachment) {
                        $fileName = 'photo/' . $user->id . '/' . $attachment->photo_path;
                        $url = Storage::url($fileName);
                        $url = url($url);
                        $attachmentData = [
                            'id' => $attachment->id,
                            'document_id' => $attachment->photo_id,
                            'photo_path' => $attachment->photo_path,
                            'file_path' => $url,
                            'extension' => $attachment->extension,
                            'type' => $attachment->type,
                            'created_at' => $attachment->created_at,
                            'updated_at' => $attachment->updated_at,
                        ];
                        $photoData['attachments'] = (object) $attachmentData; // Convert attachmentData to an object and assign it to attachments
                    }
        
                    $responseData[] = $photoData;
                }
        
                return response()->json([
                    'status' => true,
                    'statusCode' => $this->successStatus,
                    'message' => __("Photo list"),
                    'data' => $responseData
                ], $this->successStatus);
            }
        } catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
        
        
    }
    public function AddImage(Request $request){
        try {
            
            $validator = Validator::make($request->all(), [
                'name'         => 'required',
                'project_id'   => 'required|exists:projects,id',
                'attachment'   => 'required|mimes:png,jpg,jpeg',
            ]);

            if ($validator->fails()) {
                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());
            }

                $user       =   Auth::user();
                $photo      =   Photos::create([
                                    'user_id'     => $user->id,
                                    'project_id'  => $request->project_id,
                                    'name'        => $request->name,
                                ]);

                if($request->hasFile('attachment')) {
                    $format     = ['png','jpeg','jpg'];
                    $extension  = $request->attachment->getClientOriginalExtension(); // get the file extension
                    if(in_array($extension,$format)){
                        if($extension == 'jpg'){
                            $type = 1;
                        }
                        if($extension == 'png'){
                            $type = 2;
                        }
                        
                    
                        $fileName                 = time().'_'.$request->attachment->getClientOriginalName();
                        $path                     = $request->attachment->store('public/photo/'.$user->id);
                        $photo_file               = basename($path);
                        PhotosAttachment::create([
                            'photo_id'   => $photo->id,
                            'photo_path' => $photo_file,
                            'extension'  => $extension,
                            'type'       => $type,
                        ]);
                    }
                    
                }

                $document   = Photos::with('photos')->where(['user_id'=>$user->id])->find($photo->id);

                return response()->json([
                    'status'       => true,
                    'statusCode'   => $this->successStatus,
                    'message'      => __("Photo Added successfully"),
                    'data'         => $document
                ], $this->successStatus);

        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }


    public function DeletePhoto(Request $request){

        try {
            $id         = $request->id; 
            $user       = Auth::user();
            $photo      = PhotosAttachment::find($id);
           
            if($photo){
                $file        = Photos::where(['id'=>$photo->photo_id,'user_id'=>$user->id])->first();
                if($photo && $file){
                    $doc = 'photo/'.$file->user_id.'/'.$photo->photo_path;

                    Storage::disk('public')->delete($doc);
                    $file->delete();
                    $photo->delete();

                    return response()->json([
                        'status'       => true,
                        'statusCode'   => $this->successStatus,
                        'message'      => __("Photo deleted successfully"),
                        'data'         => []
                    ], $this->successStatus);
                }else{
                    return $this->notAcceptable(__('Oops Something went wrong'));
                }
            }else {
                return $this->notAcceptable(__('Sorry, Photo not found.'));
            }
        }
        catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    public function labourPositionList(){
        try {
            $user               = Auth::user();
            $labourPositions    = LabourPositions::get();
            return response()->json([
                'status'       => true,
                'statusCode'   => $this->successStatus,
                'message'      => __("Labour position list successfully"),
                'data'         => $labourPositions
            ], $this->successStatus);
        }
        catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    public function DiaryLabourList(){
        try {
                $user               =   Auth::user();              
                $NeoDiaryLabours = DiaryLabours::select(
                    'employee_id',
                    'labour_type',
                    DB::raw('COUNT(employee_id) AS days'),
                    DB::raw('FLOOR((COUNT(employee_id) - 1) / 7) + 1 AS weeks')
                )
                ->with('projectLabours')
                ->where('labour_type', 1)
                ->groupBy('employee_id')
                ->get();
                    
                // Query 2 - $NeoDiaryLaboursHire
                $NeoDiaryLaboursHire = DiaryLabours::select(
                    'employee_id',
                    'labour_type',
                    DB::raw('COUNT(employee_id) AS days'),
                    DB::raw('FLOOR((COUNT(employee_id) - 1) / 7) + 1 AS weeks')
                )
                ->with('projectLabours')
                ->where('labour_type', 2)
                ->groupBy('employee_id')
                ->get();
                   
                $labourArray        = $NeoDiaryLabours->toArray();
                $labourHireArray    = $NeoDiaryLaboursHire->toArray();
                $combinedArray      = array_merge($labourArray, $labourHireArray);
                if ($combinedArray) {
                    $diaryLabourArr = [];
                    foreach ($combinedArray as $row) {
                        // Check if 'project_labours' is set and not null
                        
                        if (isset($row['project_labours']) && $row['project_labours'] !== null) {
                            $position_id = $row['project_labours']['position'];
                            $position_name = getPositionName($position_id);
                            if($row['labour_type'] == 1){
                                $type = 'NEO';
                            }else if($row['labour_type'] == 2){
                                $type = 'HIRE';
                            }
        
                            $diaryLabourArr[] = [
                                'employee_name' => getUserName($row['employee_id']),
                                'position' => $position_name,
                                'days'=> $row['days'],
                                'weeks'=>$row['weeks'],
                                'type'=> $type
                            ];
                        }
                    }
                }

                $responseArray = [
                    'status'       => true,
                    'statusCode'   => $this->successStatus,
                    'message'      => __("Labour register data successfully"),
                    'data'         => $diaryLabourArr
                    
                ];
                return response()->json($responseArray, $this->successStatus);
            }
            catch (\Exception $e) {
                return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
            }
     }

}
