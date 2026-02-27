<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Leaves;
use App\Models\LeavesCertificates;
use App\Models\LeavesStatus;
use App\Http\Traits\LeaveTrait;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use App\Exports\LeaveExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use DateTime;


class LeaveController extends Controller
{
    use LeaveTrait;
    // public function index(Request $request){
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
    //     $assignTo = Leaves::with('certificates')->where('assigned_to',Auth::user()->id)->orderBy('id','DESC')->paginate(10);

    //     if(!empty($roleIds) && isset($user->roles[0]) && in_array($user->roles[0]->id, $roleIds) || isset($assignTo) && $assignTo->count() > 0)
    //     {
    //         $leaves = Leaves::with('certificates','user')->orderBy('id','DESC')->paginate(10);
    //     }
    //     else{
    //         $leaves = Leaves::with('certificates','user')->orderBy('id','DESC')->paginate(10);
    //     }
    //     return view('admin.leave_form.index',compact('leaves','roleIds','assignTo','user'));
    // }

    public function index(Request $request){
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
            return view('admin.leave_form.partials.index', compact('leaves'))->render();
        }
        return view('admin.leave_form.index', compact('leaves', 'roleIds', 'assignTo', 'user'));
    }

    public function leaveDatatable(Request $request)
{
    $user = Auth::user();

    // Role-based query restriction (exact logic from your index method)
    $userRole = checkUserRole();
    $users = User::whereHas('roles', function($q) use ($userRole){
        $q->whereIn('id', $userRole);
    })->get();
    $roleIds = $users->flatMap(fn($user) => $user->roles->pluck('id'))->unique()->toArray();

    $assignToCount = Leaves::with('certificates')->where('assigned_to', $user->id)->count();

    $query = Leaves::query()
        ->with('certificates')
        ->join('users as employees', 'leaves.user_id', '=', 'employees.id')
        ->leftJoin('users as managers', 'leaves.assigned_to', '=', 'managers.id')
        ->select(
            'leaves.*',
            DB::raw("CONCAT(employees.first_name, ' ', employees.last_name) AS employee_name"),
            DB::raw("CONCAT(managers.first_name, ' ', managers.last_name) AS manager_name")
        );

    if (empty($roleIds) || !isset($user->roles[0]) || !in_array($user->roles[0]->id, $roleIds)) {
        if ($assignToCount === 0) {
            $query->where('user_id', $user->id);
        }
    }

    // recordsTotal: total rows ignoring search filters
    $totalData = (clone $query)->count();

    // Global search
    if ($searchValue = $request->input('search.value')) {
        $leaveTypeMap = ['annual' => 1, 'sick' => 2];
        $matchedLeaveType = null;
        foreach ($leaveTypeMap as $text => $value) {
            if (str_contains(strtolower($searchValue), $text)) {
                $matchedLeaveType = $value;
                break;
            }
        }

        $query->where(function ($q) use ($searchValue, $matchedLeaveType) {
            if ($matchedLeaveType !== null) {
                $q->orWhere('leave_type', $matchedLeaveType);
            }
            $q->orWhereRaw("CONCAT(employees.first_name, ' ', employees.last_name) LIKE ?", ["%$searchValue%"])
             ->orWhereRaw("CONCAT(managers.first_name, ' ', managers.last_name) LIKE ?", ["%$searchValue%"])
             ->orWhere('leave_type', 'like', "%$searchValue%")
             ->orWhere('leave_date', 'like', "%$searchValue%")
             ->orWhere('leave_return_date', 'like', "%$searchValue%")
             ->orWhere('no_of_days', 'like', "%$searchValue%")
             ->orWhere('message', 'like', "%$searchValue%");
        });
    }

    // Date range filter on Leave Start Date (column 3)
    if ($dateSearch = $request->input('columns.3.search.value')) {
        $dates = explode(',', $dateSearch);
        if (count($dates) === 2 && $dates[0] && $dates[1]) {
            $start_date = Carbon::createFromFormat('d-m-Y', trim($dates[0]))->format('Y-m-d');
            $end_date = Carbon::createFromFormat('d-m-Y', trim($dates[1]))->format('Y-m-d');
            $query->whereBetween('leave_date', [$start_date, $end_date]);
        }
    }

    // recordsFiltered: total after search filters
    $totalFiltered = (clone $query)->count();

    // Sorting
    $orderColumnIndex = $request->input('order.0.column');
    $orderDir = $request->input('order.0.dir', 'desc');

    $sortableColumns = [
        1 => 'employee_name',
        2 => 'leave_type',
        3 => 'leave_date',
        4 => 'leave_return_date',
        5 => 'no_of_days',
        6 => 'manager_name',
        8 => 'status',
    ];

    if (isset($sortableColumns[$orderColumnIndex])) {
        $query->orderBy($sortableColumns[$orderColumnIndex], $orderDir);
    } else {
        $query->orderBy('leaves.id', 'desc');
    }

    // Pagination
    $limit = $request->input('length', 10);
    $start = $request->input('start', 0);
    $leaves = $query->offset($start)->limit($limit)->get();

    $data = [];
    foreach ($leaves as $index => $leave) {
        $statusText = match((int)$leave->status) {
            0 => 'Pending',
            1 => 'Amended',
            2 => 'Approved',
            3 => 'Rejected',
            5 => 'Waiting For Approval',
            6 => 'Accepted',
            4 => 'Processed',
            default => '',
        };

        $comments = $leave->certificates->count() > 0
            ? '<a href="javascript:void(0)" data-leaveId="'.$leave->id.'" data-assignedTo="'.$leave->assigned_to.'" data-action="'.route('admin.leave.user.certificates', $leave->id).'" class="view_certificate">Certificate Attached</a>'
            : Str::limit($leave->message, 50);

        $action = '<a href="'.route('admin.leave.user.show', $leave->id).'" class="action-tooltip" title="Leave View"><i class="fa fa-eye"></i></a>';
        if (in_array($leave->status, [0, 3])) {
            $action = '<a href="'.route('admin.leave.user.action', $leave->id).'" class="action-tooltip" title="Leave Action"><i class="fa fa-pencil"></i></a> ' . $action;
        }

        $data[] = [
            's_no'          => $start + $index + 1,
            'employee_name' => $leave->employee_name ?? 'N/A',
            'leave_type'    => $leave->leave_type == 1 ? 'Annual' : 'Sick',
            'leave_date'    => Carbon::parse($leave->leave_date)->format('d-m-Y'),
            'return_date'   => Carbon::parse($leave->leave_return_date)->format('d-m-Y'),
            'no_of_days'    => $leave->no_of_days,
            'assigned_to'   => $leave->manager_name ?? 'N/A',
            'comments'      => $comments,
            'status'        => '<span class="'.Str::slug($statusText).' status">'.$statusText.'</span>',
            'action'        => $action,
        ];
    }

    return response()->json([
        'draw'            => intval($request->input('draw')),
        'recordsTotal'    => $totalData,
        'recordsFiltered' => $totalFiltered,
        'data'            => $data,
    ]);
}

    public function create(){
        $id                 = Auth::user()->id;
        $user               = User::with('contract')->find($id);
        $project_managers = User::whereHas('roles', function($q){
                                $q->where('id', 8);
                            })->get();
        return view('admin.leave_form.create',compact('user','project_managers'));
    }

    public function store(Request $request){
        $this->validate($request, [
            'apply_date'            => 'required|date',
            'assigned_to'           => 'required|exists:users,id',
            'leave_type'            => 'required',
            'leave_date'            => 'required|date',
            'return_date'           => 'required|date|after:leave_date',
            'no_of_day'             => 'required',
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
            $fileName   = time().'_'.$request->user_signature->getClientOriginalName();
            $path       = $request->file('user_signature')->store('public/leave_form_'.$user_id);
            $signature  = basename($path);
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
            return redirect()->route('admin.leave.list.index')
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
            return view('admin.leave_form.show',compact('leave','user','project_managers'));
        } else {
            abort(404);
        }
    }

    public function edit($id){
        $user_id            = Auth::user()->id;
        $user               = User::with('contract')->find($user_id);
        $project_managers = User::whereHas('roles', function($q){
                                $q->where('id', 8);
                            })->get();
        $leave              = Leaves::with('certificates')->where('user_id',Auth::user()->id)->find($id);
        if($leave){
            return view('admin.leave_form.edit',compact('leave','user','project_managers'));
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
            // 'reason'                => 'required',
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
                $fileName  = time().'_'.$request->user_signature->getClientOriginalName();
                $path      = $request->file('user_signature')->store('public/leave_form_'.$user_id);
                $signature = basename($path);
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
        return redirect()->route('admin.leave.list.index')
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
                return redirect()->route('admin.user.edit',['id'=>$lid])->with('success','Leave certificate deleted successfully');
            }
        }
    }

    public function delete(Request $request,$id){
        $user_id  = Auth::user()->id;
        $leave    = Leaves::with('certificates','manager')->where('user_id',Auth::user()->id)->find($id);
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
            return redirect()->route('admin.leave.list.index')->with('success','Leave deleted successfully');
        } else {
            abort(404);
        }
    }

    public function AddleaveAction($id){
        $userData           = Auth::user();
        $user_id            = Auth::user()->id;
        $user               = User::with('contract')->find($user_id);
        $project_managers= User::whereHas('roles', function($q){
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
            $leave   = Leaves::with('certificates','manager','leavestatus')->find($id);
            return view('admin.leave_form.action',compact('leave','user','project_managers'));
        } else {
            abort(404);
        }
    }

    public function InsertleaveAction(Request $request,$id){
        $this->validate($request, [
            'date_recieved'         => 'required|date',
            'comment'               => 'required',
            'user_signature'        => 'required:mimes:png,jpg,jpeg',
        ]);
        $user_id =  Auth::user()->id;
        $user    = User::with('contract')->find($user_id);
        $userRole = checkUserRole();
        $users= User::whereHas('roles', function($q) use ($userRole){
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
            $leave   = Leaves::with('certificates','manager')->find($id);
            if($request->hasFile('user_signature')) {
                $directoryPath = storage_path('app/public/leave_action/media/' . $user_id);
                if (!is_dir($directoryPath)) {
                    if (!mkdir($directoryPath, 0755, true)) {
                        die('Failed to create directories...');
                    }
                }
                $fileName = time().'_'.$request->user_signature->getClientOriginalName();
                $path     = $request->file('user_signature')->store('public/leave_action/media/'.$user_id);
                $signature= basename($path);
            }
            $status = 0;
            if(!empty($request->submit)){
                $status     = 1;
                $message    = 'Approved';
            } else if(!empty($request->reject)){
                $status     = 2;
                $message    = 'Rejected';
            } else if(!empty($request->save_draft)){
                $status     = 3;
                $message    = 'Save Draft';
            }
            $data = [
                'leave_id'=> $id,
                'received_date'=> Carbon::parse($request->received_date)->format('Y-m-d'),
                'signature'=> $signature,
                'action_by'=> $user_id,
                'status'=> $status ?? 0,
                'comment'=> $request->comment,
            ];
            LeavesStatus::create($data);
            $leave->update(['status'=>$status]);
            return redirect()->route('admin.leave.list.index')->with('success','Leave '.$message.' successfully');
        }
    }

    public function LeaveCertificates(Request $request,$id){
        $html = '';
        if($id == $request->leave_id || $request->assigned_to == Auth::user()->id){
            $leave   = Leaves::with('certificates','manager')->find($id);
            $html    = view('admin.leave_form.certificates',compact('leave'))->render();
            $response = response()->json(['success'=>true,'message'=>'view certificates','html'=>$html]);
        } else {
            $response = response()->json(['success'=>false,'message'=>'You are not allowed access for view certificates','html'=>$html]);
        }
        return $response;
    }

    public function DownloadLeaves($id=null){
        $leaves = Leaves::with('certificates', 'user')->orderBy('id', 'DESC')->get();
        return Excel::download(new LeaveExport($leaves), 'leaves.xlsx');
    }
}

