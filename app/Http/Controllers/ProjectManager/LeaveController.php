<?php

namespace App\Http\Controllers\ProjectManager;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Leaves;
use App\Models\LeavesCertificates;
use App\Models\LeavesStatus;
use App\Http\Traits\LeaveTrait;
use App\Exports\LeaveExport;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Maatwebsite\Excel\Facades\Excel;
use DateTime;

class LeaveController extends Controller
{
    use LeaveTrait;
    public function index(Request $request, $id = null){
        $user  = Auth::user();
        $userRole = checkUserRole();
        $users = User::whereHas('roles', function($q) use ($userRole){
            $q->whereIn('id', $userRole);
        })->get();
        $roleIds = $users
            ->flatMap(function ($user) {
                return $user->roles->pluck('id');
            })
            ->unique()
            ->toArray();
        // $assignTo = Leaves::with('certificates')->where('assigned_to',Auth::user()->id)->where('is_publish',1)->orderBy('id','DESC')->paginate(10);
        $assignTo = Leaves::with('certificates')
            ->where('assigned_to', Auth::user()->id)
            ->where('is_publish', 1)
            ->orderBy('id', 'DESC')
            ->paginate(10);
        if(!empty($roleIds) && isset($user->roles[0]) && in_array($user->roles[0]->id, $roleIds) || isset($assignTo) && $assignTo->count() > 0)
        {
            $leaves = Leaves::with('certificates','user')->where('assigned_to', Auth::user()->id)->where('is_publish', 1)->orderBy('id','DESC')->paginate(10);
        } else{
            $leaves = Leaves::with('certificates','user')->where('assigned_to', Auth::user()->id)->where('is_publish', 1)->orderBy('id','DESC')->paginate(10);
        }
        return view('project_manager.leave_form.index',compact('leaves','roleIds','assignTo','user','id'));
    }

    public function exportExcel($id =null){
        return Excel::download(new LeaveExport($id), 'leave_request.xlsx');
    }

    public function create(){
        $id                 = Auth::user()->id;
        $user               = User::with('contract')->find($id);
        $project_managers   = User::whereHas('roles', function($q){
                                $q->where('id', 8);
                              })->get();
        return view('project_manager.leave_form.create',compact('user','project_managers'));
    }

    public function getReceiptTypeCards($id)
    {
        $cards = ReceiptTypeCard::where('receipt_type_cards.receipt_type_id', $id)->get();
        return response()->json($cards);
    }

    public function store(Request $request)
    {
        $this->validate($request, [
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
        $user_id =  Auth::user()->id;
        if($request->hasFile('user_signature')) {
            $fileName                    = time().'_'.$request->user_signature->getClientOriginalName();
            $path                        = $request->file('user_signature')->store('public/leave_form_'.$user_id);
            $signature                   = basename($path);
        }
        $is_publish = 0;
        if(!empty($request->submit)){
            $is_publish = 1;
        }else if(!empty($request->save_draft)){
            $is_publish = 0;
        }
        $data = [
            'user_id'=> Auth::user()->id,
            'apply_date'=> Carbon::parse($request->apply_date)->format('Y-m-d'),
            'leave_type'=> $request->leave_type,
            'leave_date'=> Carbon::parse($request->leave_date)->format('Y-m-d'),
            'leave_return_date'=> Carbon::parse($request->return_date)->format('Y-m-d'),
            'no_of_days'=> $request->no_of_day,
            'message'=> $request->reason,
            'signature'=> $signature,
            'assigned_to'=> $request->assigned_to,
            'is_publish'=> $is_publish,
            'status'=> 0,
        ];
        $leave = Leaves::create($data);
        if($leave){
            if($request->hasFile('attach_certificate')) {
                $this->UploadAttachCertificates($request,$leave->id,$user_id);
            }
            return redirect()->route('project.manager.leave.list.index')
                        ->with('success','Leave created successfully');
        }
    }

    public function show($id)
    {
        $user_id            = Auth::user()->id;
        $user               = User::with('contract')->find($user_id);
        $project_managers = User::whereHas('roles', function($q){
                                $q->where('id', 8);
                            })->get();
        $leave              = Leaves::with('certificates','manager','leavestatus')->find($id);
        if($leave){
            return view('project_manager.leave_form.show',compact('leave','user','project_managers'));
        }else{
            abort(404);
        }
    }

    public function edit($id)
    {

        $user_id            = Auth::user()->id;
        $user               = User::with('contract')->find($user_id);
        $project_managers = User::whereHas('roles', function($q){
                                $q->where('id', 8);
                            })->get();
        $leave              = Leaves::with('certificates')->where('user_id',Auth::user()->id)->find($id);
        if($leave){
            return view('project_manager.leave_form.edit',compact('leave','user','project_managers'));
        }else{
            abort(404);
        }
    }

    public function update(Request $request,$id){
        $this->validate($request, [
            'apply_date'            => 'required|date',
            'assigned_to'           => 'required|exists:users,id',
            'leave_type'            => 'required',
            'leave_date'            => 'required|date',
            'return_date'           => 'required|date|after:leave_date',
            'no_of_day'             => 'required',
            'reason'                => 'required',
            'attach_certificate.*'  => 'mimes:png,jpg,jpeg,doc,doc,docx,pdf',
            'user_signature'        => 'mimes:png,jpg,jpeg',
        ]);
        $user_id    = Auth::user()->id;
        $leave      = Leaves::where(['user_id'=>$user_id])->find($id);
        if(!$leave){
            abort(404);
        }else{
            $signature = $leave->signature;
            if($request->hasFile('user_signature')) {
                $file = 'leave_form_'.$user_id.'/'.$leave->signature;
                Storage::disk('public')->delete($file);
                $fileName                    = time().'_'.$request->user_signature->getClientOriginalName();
                $path                        = $request->file('user_signature')->store('public/leave_form_'.$user_id);
                $signature                   = basename($path);
            }
            $is_publish = 0;
        if(!empty($request->submit)){
            $is_publish = 1;
        }else if(!empty($request->save_draft)){
            $is_publish = 0;
        }
        $leave_date     = new DateTime($request->leave_date);
        $return_date    = new DateTime($request->return_date);
        $interval       = $leave_date->diff($return_date);
        $days           = $interval->format('%a');
        $data = [
                'user_id'=> Auth::user()->id,
                'apply_date'=> Carbon::parse($request->apply_date)->format('Y-m-d'),
                'leave_type'=> $request->leave_type,
                'leave_date'=> Carbon::parse($request->leave_date)->format('Y-m-d'),
                'leave_return_date'=> Carbon::parse($request->return_date)->format('Y-m-d') ?? Carbon::parse($leave->return_date)->format('Y-m-d'),
                'no_of_days'=> $days,
                'message'=> $request->reason,
                'signature'=> $signature,
                'assigned_to'=> $request->assigned_to,
                'is_publish'=> $is_publish,
                'status'=> 0,
            ];
            $leave->update($data);
            if($request->hasFile('attach_certificate')) {
                $this->UploadAttachCertificates($request,$id,$user_id);
            }
            return redirect()->route('project.manager.leave.list.index')
                    ->with('success','Leave updated successfully');
        }
    }

    public function UploadAttachCertificates($request,$lid,$user_id){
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
    }

    public function DestroyCertificate(Request $request,$id){
        $certificate = LeavesCertificates::find($id);
        $lid         = $certificate->lid;
        $user_id     = Auth::user()->id;
        $leave       = Leaves::where(['user_id'=>$user_id,'id'=>$lid])->count();
        if($leave > 0){
            if($certificate){
                $file = 'leave_form_'.$user_id.'/'.$certificate->file_path;
                Storage::disk('public')->delete($file);
                $certificate->delete();
                return redirect()->route('project.manager.user.edit',['id'=>$lid])->with('success','Leave certificate deleted successfully');
            }
        }
    }

    public function delete(Request $request,$id){
        $user_id            = Auth::user()->id;
        $leave              = Leaves::with('certificates','manager')->where('user_id',Auth::user()->id)->find($id);
        if($leave){
            if($leave->certificates){
                foreach ($leave->certificates as $key => $certificate) {
                    $file = 'leave_form_'.$user_id.'/'.$certificate->file_path;
                    Storage::disk('public')->delete($file);
                }
            }
            if($leave->signature){
                $file = 'leave_form_'.$user_id.'/'.$leave->signature;
                Storage::disk('public')->delete($file);
            }
            $leave->delete();
            return redirect()->route('project.manager.leave.list.index')->with('success','Leave deleted successfully');
        }else{
            abort(404);
        }
    }

    public function AddleaveAction($id)
    {
        $userData           = Auth::user();
        $user_id            = Auth::user()->id;
        $user               = User::with('contract')->find($user_id);
        $project_managers  =    User::whereHas('roles', function($q){
                                    $q->where('id', 8);
                                })->get();
        $userRole = checkUserRole();
        $users = User::whereHas('roles', function($q) use ($userRole){
            $q->whereIn('id', $userRole);
        })->get();
        $roleIds = $users
            ->flatMap(function ($user) {
                return $user->roles->pluck('id');
            })
            ->unique()
            ->toArray();
        $assignTo = Leaves::with('certificates','manager','leavestatus')->where('assigned_to',Auth::user()->id)->orderBy('id','DESC')->paginate(10);
        if(!empty($roleIds) && isset($user->roles[0]) && in_array($user->roles[0]->id, $roleIds) || isset($assignTo) && $assignTo->count() > 0)
        {
            $leave   = Leaves::with('certificates','manager','leavestatus')->find($id);
            return view('project_manager.leave_form.action',compact('leave','user','project_managers'));
        }else{
            abort(404);
        }
    }

    public function InsertleaveAction(Request $request,$id){
        $this->validate($request, [
            'date_recieved'         => 'required|date',
            'comment'               => 'required',
            'user_signature' => $request->status == '1' ? 'nullable' : 'required|file|mimes:png,jpg,jpeg,doc,docx,pdf',
        ]);
        $user_id =  Auth::user()->id;
        $user    = User::with('contract')->find($user_id);
        $userRole = checkUserRole();
        $users = User::whereHas('roles', function($q) use ($userRole){
            $q->whereIn('id', $userRole);
        })->get();
        $roleIds = $users
            ->flatMap(function ($user) {
                return $user->roles->pluck('id');
            })
            ->unique()
            ->toArray();
        $assignTo = Leaves::with('certificates','manager','leavestatus')->where('assigned_to',Auth::user()->id)->orderBy('id','DESC')->paginate(10);
        if(!empty($roleIds) && isset($user->roles[0]) && in_array($user->roles[0]->id, $roleIds) || isset($assignTo) && $assignTo->count() > 0)
        {                  
            $leave   = Leaves::with('certificates','manager')->find($id);
            if ($request->hasFile('user_signature')) {
                $directory = 'public/leave_action/media/' . $user_id;
                if (!Storage::exists($directory)) {
                    Storage::makeDirectory($directory);
                    $directoryPath = storage_path('app/' . $directory); 
                    if (File::exists($directoryPath)) {
                        chmod($directoryPath, 0755);
                    }
                }
                $existingFiles = Storage::files($directory);
                foreach ($existingFiles as $file) {
                    Storage::delete($file);
                }
                $fileName = time() . '_' . $request->file('user_signature')->getClientOriginalName();
                $path = $request->file('user_signature')->storeAs($directory, $fileName);
                $signature = basename($path);
            }
            
            if($request->status == 0){
                $status     = $request->status;
                $message    = 'Pending';
            }else if($request->status == 2){
                $status     = $request->status;
                $message    = 'Approved';
            }else if($request->status == 1){
                $status     = $request->status;
                $message    = 'Amended';
            }
            else if($request->status == 3){
                $status     = $request->status;
                $message    = 'Rejected';
            }
            $data = [
                'leave_id'=> $id,
                'received_date'=> Carbon::parse($request->received_date)->format('Y-m-d'),
                'signature'=> $signature ?? null,
                'action_by'=> $user_id,
                'status'=> $status ?? 0,
                'comment'=> $request->comment,
            ];
            LeavesStatus::create($data);
            if ($leave) {
                $updateData = ['status' => $status];
                if ($status == 1) {
                    $updateData['signature'] = null;
                }
                $leave->update($updateData);
            }
            return redirect()->route('project.manager.leave.list.index')->with('success','Leave '.$message.' successfully');
        }
    }

    // public function InsertleaveAction(Request $request, $id)
    // {
    //     $leave = Leaves::with('leavestatus')->find($id);
    //     $existingSignature = optional($leave->leavestatus)->signature;

    //     // Validation rules
    //     $rules = [
    //         'date_recieved' => 'required|date',
    //         'comment'       => 'required',
    //     ];

    //     // Only require signature if not already present and no file uploaded
    //     if (!$existingSignature && !$request->hasFile('user_signature')) {
    //         $rules['user_signature'] = 'required|file|mimes:jpg,jpeg,png,pdf,doc,docx';
    //     } elseif ($request->hasFile('user_signature')) {
    //         $rules['user_signature'] = 'file|mimes:jpg,jpeg,png,pdf,doc,docx';
    //     }

    //     $this->validate($request, $rules);

    //     $user_id = Auth::user()->id;
    //     $user = User::with('contract')->find($user_id);
    //     $userRole = checkUserRole();

    //     $users = User::whereHas('roles', function($q) use ($userRole) {
    //         $q->whereIn('id', $userRole);
    //     })->get();

    //     $roleIds = $users->flatMap(function ($user) {
    //         return $user->roles->pluck('id');
    //     })->unique()->toArray();

    //     $assignTo = Leaves::with('certificates', 'manager', 'leavestatus')
    //                 ->where('assigned_to', Auth::user()->id)
    //                 ->orderBy('id', 'DESC')
    //                 ->paginate(10);

    //     if ((!empty($roleIds) && isset($user->roles[0]) && in_array($user->roles[0]->id, $roleIds)) || ($assignTo && $assignTo->count() > 0)) {

    //         $signature = $existingSignature; // default to old signature
    //         $directory = 'public/leave_action/media/' . $user_id;

    //         if ($request->hasFile('user_signature')) {
    //             // Ensure directory exists
    //             if (!Storage::exists($directory)) {
    //                 Storage::makeDirectory($directory);
    //                 $directoryPath = storage_path('app/' . $directory);
    //                 if (File::exists($directoryPath)) {
    //                     chmod($directoryPath, 0755);
    //                 }
    //             }

    //             // Delete old signature only (not all files)
    //             if ($existingSignature && Storage::exists($directory . '/' . $existingSignature)) {
    //                 Storage::delete($directory . '/' . $existingSignature);
    //             }

    //             // Save new signature
    //             $fileName = time() . '_' . $request->file('user_signature')->getClientOriginalName();
    //             $path = $request->file('user_signature')->storeAs($directory, $fileName);
    //             $signature = basename($path);
    //         }

    //         // Determine status
    //         if ($request->status == 0) {
    //             $status = 0;
    //             $message = 'Pending';
    //         } elseif ($request->status == 1) {
    //             $status = 1;
    //             $message = 'Amended';
    //         } elseif ($request->status == 2) {
    //             $status = 2;
    //             $message = 'Approved';
    //         } elseif ($request->status == 3) {
    //             $status = 3;
    //             $message = 'Rejected';
    //         } else {
    //             $status = 0;
    //             $message = 'Pending';
    //         }

    //         // Insert or update leave status
    //         $data = [
    //             'leave_id'       => $id,
    //             'received_date'  => Carbon::parse($request->date_recieved)->format('Y-m-d'),
    //             'signature'      => $signature,
    //             'action_by'      => $user_id,
    //             'status'         => $status,
    //             'comment'        => $request->comment,
    //         ];

    //         LeavesStatus::create($data);
    //         $leave->update(['status' => $status]);

    //         return redirect()->route('project.manager.leave.list.index')
    //                         ->with('success', 'Leave ' . $message . ' successfully');
    //     }

    //     return back()->with('error', 'Unauthorized action or no leave assigned.');
    // }

    public function LeaveCertificates(Request $request,$id){
        $html = '';
        if($id == $request->leave_id && $request->assigned_to == Auth::user()->id){
            $leave   = Leaves::with('certificates','manager')->where('assigned_to',Auth::user()->id)->find($id);
            $html    = view('project_manager.leave_form.certificates',compact('leave'))->render();
            $response = response()->json(['success'=>true,'message'=>'view certificates','html'=>$html]);
        }else{
            $response = response()->json(['success'=>false,'message'=>'You are not allowed access for view certificates','html'=>$html]);
        }
        return $response;
    }
}

