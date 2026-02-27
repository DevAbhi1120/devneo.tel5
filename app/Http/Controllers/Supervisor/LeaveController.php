<?php

namespace App\Http\Controllers\Supervisor;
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
use Maatwebsite\Excel\Facades\Excel;
use DateTime;

class LeaveController extends Controller
{
    use LeaveTrait;
    // public function index(Request $request , $id = null){
    //     $user  = Auth::user();
    //     $userRole = checkUserRole();
    //     $users = User::whereHas('roles', function($q) use ($userRole){
    //         $q->whereIn('id', $userRole);
    //     })->get();
    //     $roleIds = $users
    //         ->flatMap(function ($user) {
    //             return $user->roles->pluck('id');
    //         })
    //         ->unique()
    //         ->toArray();
    //     $assignTo = Leaves::with(['certificates', 'user:id,name'])->where('user_id',Auth::user()->id)->orderBy('id', 'DESC')->paginate(10);
    //     if(!empty($roleIds) && isset($user->roles[0]) && in_array($user->roles[0]->id, $roleIds) || isset($assignTo) && $assignTo->count() > 0)
    //     {
    //         $leaves = Leaves::with(['certificates', 'user:id,name'])->orderBy('id', 'DESC')->paginate(10);
    //     }
    //     else
    //     {
    //         $leaves = Leaves::with(['certificates', 'user:id,name'])->orderBy('id', 'DESC')->paginate(10);
    //     }
    //     return view('supervisor.leave_form.index',compact('leaves','id'));
    // }

    public function index(Request $request, $id = null){
        $user = Auth::user();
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
        $assignTo = Leaves::with('certificates')
            ->where('assigned_to', Auth::user()->id)
            ->orderBy('id', 'DESC')
            ->paginate(10);
        $query = Leaves::with('certificates', 'user');
        if (!empty($roleIds) && isset($user->roles[0]) && in_array($user->roles[0]->id, $roleIds) || ($assignTo && $assignTo->count() > 0)) {
        } else {
            $query->where('user_id', $user->id);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $leaveTypeMap = [
                1 => 'Annual',
                2 => 'Sick',
            ];
            $matchedLeaveType = null;
            foreach ($leaveTypeMap as $text => $value) {
                if (str_contains($search, strtolower($text))) {
                    $matchedLeaveType = $value;
                    break;
                }
            }
            $query->where(function ($q) use ($search,$matchedLeaveType) {
                if ($matchedLeaveType !== null) {
                    $q->orWhere('leave_type', $matchedLeaveType);
                }
                $q->where('leave_type', 'like', "%{$search}%")
                    ->orWhere('leave_date', 'like', "%{$search}%")
                    ->orWhere('leave_return_date', 'like', "%{$search}%")
                    ->orWhere('no_of_days', 'like', "%{$search}%")
                    ->orWhere('message', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($u) use ($search) {
                        $u->where('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%");
                    });
            });
        }
        $leaves = $query->orderBy('id', 'DESC')->paginate(10);
        if ($request->ajax()) {
            return view('supervisor.leave_form.partials.index', compact('leaves','id'))->render();
        }
        return view('supervisor.leave_form.index', compact('leaves', 'roleIds', 'assignTo', 'user','id'));
    }
    public function exportExcel($id =null){
        return Excel::download(new LeaveExport($id), 'leave_request.xlsx');
    }

    public function create(){
        $id                 = Auth::user()->id;
        $user               = User::with('contract')->find($id);
        // $user = User::has('contract')->select('id', 'name')->get();
        $project_managers = User::whereHas('roles', function($q){
                                $q->where('id', 8);
                            })->get();
        return view('supervisor.leave_form.create',compact('user','project_managers'));
    }

    public function store(Request $request){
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
            $directoryPath = storage_path('app/public/leave_form_' . $user_id);
            if (!is_dir($directoryPath)) {
                if (!mkdir($directoryPath, 0755, true)) {
                    die('Failed to create directories...');
                }
            }
            $fileName       = time().'_'.$request->user_signature->getClientOriginalName();
            $path           = $request->file('user_signature')->store('public/leave_form_'.$user_id); 
            $signature = basename($path);
        }
        $is_publish = 0;
        if(!empty($request->submit)){
            $is_publish = 1;
        } else if(!empty($request->save_draft)){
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
            return redirect()->route('supervisor.leave.list.index')
                        ->with('success','Leave created successfully');
        }
    }

    public function show($id){
        $user_id            = Auth::user()->id;
        $user               = User::with('contract')->find($user_id);
        $project_managers = User::whereHas('roles', function($q){
                                $q->where('id', 8);
                            })->get();
        $leave              = Leaves::with('certificates','manager','leavestatus')->find($id);
        if($leave){
            return view('supervisor.leave_form.show',compact('leave','user','project_managers'));
        } else {
            abort(404);
        }
    }

    public function edit($id){
        $user_id            = Auth::user()->id;
        $user               = User::with('contract')->find($user_id);
        $project_managers   = User::whereHas('roles', function($q){
                                $q->where('id', 8);
                            })->get();
        $leave              = Leaves::with('certificates')->where('user_id',Auth::user()->id)->find($id);
        if($leave){
            return view('supervisor.leave_form.edit',compact('leave','user','project_managers'));
        } else {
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
        } else {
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
            } else if(!empty($request->save_draft)){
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
            return redirect()->route('supervisor.list.index')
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
                } else {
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
                return redirect()->route('supervisor.user.edit',['id'=>$lid])->with('success','Leave certificate deleted successfully');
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
            return redirect()->route('supervisor.list.index')->with('success','Leave deleted successfully');
        } else {
            abort(404);
        }
    }

    public function AddleaveAction($id){
        $user_id            = Auth::user()->id;
        $user               = User::with('contract')->find($user_id);
        $project_managers = User::whereHas('roles', function($q){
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
        if(!empty($roleIds) && isset($user->roles[0]) && in_array($user->roles[0]->id, $roleIds) || isset($assignTo) && $assignTo->count() > 0){
            $leave              = Leaves::with('certificates','manager','leavestatus')->find($id);
            return view('supervisor.leave_form.action',compact('leave','user','project_managers'));
        } else {
            abort(404);
        }
    }

    public function InsertleaveAction(Request $request, $id){
        $this->validate($request, [
            'date_recieved'  => 'required|date',
            'comment'        => 'required',
            'user_signature' => 'required|mimes:png,jpg,jpeg',
        ]);
        $user_id = Auth::user()->id;
        $user = User::with('contract')->find($user_id);
        $userRole = checkUserRole();
        $users = User::whereHas('roles', function ($q) use ($userRole) {
            $q->whereIn('id', $userRole);
        })->get();
        $roleIds = $users
            ->flatMap(function ($user) {
                return $user->roles->pluck('id');
            })
            ->unique()
            ->toArray();
        $assignTo = Leaves::with('certificates', 'manager', 'leavestatus')
            ->where('assigned_to', Auth::user()->id)
            ->orderBy('id', 'DESC')
            ->paginate(10);
        if (!empty($roleIds) && isset($user->roles[0]) && in_array($user->roles[0]->id, $roleIds) || isset($assignTo) && $assignTo->count() > 0) {
            $leave = Leaves::with('certificates', 'manager', 'leavestatus')->find($id);
            $signature = null;
            if($request->hasFile('user_signature')) {
                $directoryPath = storage_path('app/public/leave_form_' . $user_id);
                if (!is_dir($directoryPath)) {
                    if (!mkdir($directoryPath, 0755, true)) {
                        die('Failed to create directories...');
                    }
                }
                $fileName                    = time().'_'.$request->user_signature->getClientOriginalName();
                $path                        = $request->file('user_signature')->store('public/leave_form_'.$user_id); 
                $signature = basename($path);
            }
            $status = 0;
            if (!empty($request->submit)) {
                $status = 1;
                $message = 'Approved';
            } elseif (!empty($request->reject)) {
                $status = 2;
                $message = 'Rejected';
            } elseif (!empty($request->save_draft)) {
                $status = 3;
                $message = 'Saved as Draft';
            }
            $data = [
                'leave_id'      => $id,
                'received_date' => Carbon::parse($request->date_recieved)->format('Y-m-d'),
                'signature'     => $signature,
                'action_by'     => $user_id,
                'status'        => $status ?? 0,
                'comment'       => $request->comment,
            ];
            LeavesStatus::create($data);
            $leave->update(['status' => $status]);
            return redirect()->route('supervisor.leave.list.index')->with('success', 'Leave ' . $message . ' successfully');
        }
    }

    public function LeaveCertificates(Request $request,$id){
        $html = '';
        if($id == $request->leave_id){
            $leave   = Leaves::with('certificates','manager')->find($id);
            $html    = view('supervisor.leave_form.certificates',compact('leave'))->render();
            $response = response()->json(['success'=>true,'message'=>'view certificates','html'=>$html]);
        } else {
            $response = response()->json(['success'=>false,'message'=>'You are not allowed access for view certificates','html'=>$html]);
        }
        return $response;
    }

    public function getContractStaff($id){
        $staff = '';
        if($id) {
            $user = User::findOrFail($id);
            if($user) {
                $staff = $user->contract->staff;
            }
        }
        return response()->json(['staff' => $staff]);
    }

    public function LeaveStatusUpdate(Request $request) {
        $leave = Leaves::find($request->id);
        if ($leave) {
            $leave->status = $request->status;
            $leave->save();
            session()->flash('success', 'Status updated successfully.');
            return response()->json(['type' => 'success', 'message' => 'Status updated successfully.']);
        }
        session()->flash('error', 'Something went wrong.');
        return response()->json(['type' => 'error', 'message' => 'Something went wrong.'], 404);
    }
}

