<?php

namespace App\Http\Controllers\Field;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Leaves;
use App\Models\LeavesCertificates;
use App\Http\Traits\LeaveTrait;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use App\Exports\LeaveExport;
use Maatwebsite\Excel\Facades\Excel;
use DateTime;

class LeaveController extends Controller
{
    use LeaveTrait;
    public function index(Request $request, $id = null){
        $leaves = Leaves::with('certificates')->where('user_id',Auth::user()->id)->orderBy('id','DESC')->paginate(10);
        return view('field.leave_form.index',compact('leaves','id'));
    }
    
    public function exportExcel($id =null){
        return Excel::download(new LeaveExport($id), 'expense_claim.xlsx');
    }

    public function accept($id)
    {
        $leave = Leaves::findOrFail($id);
        $leave->status = 6; 
        $leave->save();
        return redirect()->route('leave.list.index')->with('success', 'Leave accepted successfully!');
    }

    public function create(){
        $id                 = Auth::user()->id;
        $user               = User::with('contract')->find($id);
        $project_managers   =   User::whereHas('roles', function($q){
                                    $q->whereIn('roles.id', [4,5,7]);
                                })->get();
        return view('field.leave_form.create',compact('user','project_managers'));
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
            'attach_certificate.*'  => 'mimes:png,jpg,jpeg,doc,docx,pdf',
            'user_signature'        => 'required|mimes:png,jpg,jpeg,doc,docx,pdf',
        ]);
        $user_id =  Auth::user()->id;
        if($request->hasFile('user_signature')) {
            $directoryPath = storage_path('app/public/leave_form_' . $user_id);
            if (!is_dir($directoryPath)) 
            {
                if (!mkdir($directoryPath, 0755, true)) {
                    die('Failed to create directories...');
                }
            }
            $fileName                    = time().'_'.$request->user_signature->getClientOriginalName();
            $path                        = $request->file('user_signature')->store('public/leave_form_'.$user_id); 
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
            return redirect()->route('leave.list.index')
                        ->with('success','Leave created successfully');
        }
    }

    public function show($id){
        $user_id            = Auth::user()->id;
        $user               = User::with('contract')->find($user_id);
        $project_managers   = User::whereHas('roles', function($q){
                                $q->where('id',[4,5,7]);
                            })->get();
        $leave              = Leaves::with('certificates','manager','leavestatus')->where('user_id',Auth::user()->id)->find($id);
        if($leave){
            return view('field.leave_form.show',compact('leave','user','project_managers'));
        } else {
            abort(404);
        }
    }

    public function edit($id){
        $user_id            = Auth::user()->id;
        $user               = User::with('contract')->find($user_id);
        $project_managers   =   User::whereHas('roles', function($q){
                                    $q->whereIn('roles.id', [4,5,7]);
                                })->get();
        $leave              = Leaves::with('certificates','manager','leavestatus')->where('user_id',Auth::user()->id)->find($id);
        if($leave){
            return view('field.leave_form.edit',compact('leave','user','project_managers'));
        } else {
            abort(404);
        }
    }

    public function update(Request $request,$id){
        $rules = [
            'apply_date'            => 'required|date',
            'assigned_to'           => 'required|exists:users,id',
            'leave_type'            => 'required',
            'leave_date'            => 'required|date',
            'return_date'           => 'required|date|after:leave_date',
            'no_of_day'             => 'required',
            'reason'                => 'required',
            'attach_certificate.*'  => 'mimes:png,jpg,jpeg,doc,docx,pdf',
        ];
        if ($request->existing_signature_path) {
            $rules['user_signature'] = 'mimes:png,jpg,jpeg,doc,docx,pdf';
        } else {
            $rules['user_signature'] = 'required|mimes:png,jpg,jpeg,doc,docx,pdf';
        }
        $this->validate($request, $rules);
        $user_id    =  Auth::user()->id;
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
        if($request->submit == 'accept_leave'){
            $updateStatus = 6;
        } else {
            $updateStatus = 0;
        }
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
            'status'=> $updateStatus,
        ];
        $leave->update($data);
        if($request->hasFile('attach_certificate')) {
            $this->UploadAttachCertificates($request,$id,$user_id);
        }
        return redirect()->route('leave.list.index')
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
                return redirect()->route('leave.user.edit',['id'=>$lid])->with('success','Leave certificate deleted successfully');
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
            return redirect()->route('leave.list.index')->with('success','Leave deleted successfully');
        } else {
            abort(404);
        }
    }

    public function LeaveCertificates(Request $request,$id){
        $html = '';
        if($id == $request->leave_id && $request->user_id == Auth::user()->id){
            $leave   = Leaves::with('certificates','manager')->where('user_id',Auth::user()->id)->find($id);
            $html    = view('field.leave_form.certificates',compact('leave'))->render();
            $response = response()->json(['success'=>true,'message'=>'view certificates','html'=>$html]);
        } else {
            $response = response()->json(['success'=>false,'message'=>'You are not allowed access for view certificates','html'=>$html]);
        }
        return $response;
    }
}

