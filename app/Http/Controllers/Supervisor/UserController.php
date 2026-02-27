<?php

namespace App\Http\Controllers\Supervisor;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\{User,UserCertificates,UserCertificateTitles,UserCertificatesAttachments,UserContracts,Documents,DocumentAttachment,Photos,PhotosAttachment,UserEmploymentTypes,UserPaymentFrequency,UserTimeSheets,UserPasswords};
use Spatie\Permission\Models\Role;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\FieldFormExport;
use DB;


class UserController extends Controller
{
    public function EditMyDetail($id){
        $user = User::find($id);
        if($user->id == Auth::user()->id){
            $userCertificateTitles       = UserCertificateTitles::all();
            return view('supervisor.profile.my_detail',compact('user','userCertificateTitles'));
        } else{
            abort(401, "Invalid User");
        }
    }

    public function UpdateMyDetail(Request $request,$id){
        $user = User::find($id);

        if($user->id == Auth::user()->id){
            $this->validate($request, [
                'first_name' => 'required|string',
                'last_name' => 'required|string',
                'user_title'=>'required|string',
                'start_date'=>'required|date',
            ]);
            $data = [
                        'first_name'=>$request->first_name,
                        'last_name'=>$request->last_name,
                        'user_title'=>$request->user_title,
                        'start_date'=>$request->start_date,
                    ];
            $user->update($data);
            return redirect()->route('supervisor.edit.my.detail',[$user->id])->with('success','My Detail Update Successfully');

        } else{
            abort(401, "Invalid User");
        }
    }
    public function EditMyContract($id){
        $user = User::with('certificates','contract')->find($id);

        if($user->id == Auth::user()->id){

            $userCertificateTitles       = UserCertificateTitles::all();
            return view('supervisor.profile.my_contract',compact('user','userCertificateTitles'));

        } else{
            abort(401, "Invalid User");
        }
    }

    public function UpdateMyContract(Request $request,$id){
        $user = User::find($id);

        if($user->id == Auth::user()->id){
            $this->validate($request, [
                'employment' => 'required|string',
                'salary_rate' => 'required|string',
                'payment_made'=>'required|string',
                'timesheet_required'=>'required|string',
                'staff' => 'required|min:1',

            ]);
            $data = [
                        'employment_name'=>$request->employment,
                        'user_id'=>$user->id,
                        'salary_rate'=>$request->salary_rate,
                        'payment_made'=>$request->payment_made,
                        'timesheet'=>$request->timesheet_required,
                        'staff'=>$request->staff,
                    ];
            $usercontract = UserContracts::where('user_id',$user->id)->first();
            if($usercontract){
                $usercontract->update($data);
            }

            return redirect()->route('supervisor.edit.my.contract',[$user->id])->with('success','My Contract Update Successfully');

        } else{
            abort(401, "Invalid User");
        }
    }

    public function EditMyCertificates($id){
        $user = User::with('certificates')->find($id);
        if($user->id == Auth::user()->id){
            $usercertificatetitles       = UserCertificateTitles::all();

            return view('supervisor.profile.my_certificates',compact('user','usercertificatetitles'));

        } else{
            abort(401, "Invalid User");
        }
    }


    public function InsertCertificate(Request $request){
        $this->validate($request, [
            'title' => 'required',
            // 'expiry_date' => 'required',
        ]);

        $user  = User::find($request->user_id);

        if($user){
            $data               = new UserCertificates;
            $data->user_id      = $user->id;
            $data->title        = $request->title;
            $data->expiry_date  = $request->expiry_date;

            if ($data->save()) {
                $cid  = $data->id;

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
                    $fileModel->cid              = $cid;
                    $fileModel->name             = $fileName;
                    $fileModel->file_path        = $name;
                    $fileModel->file_extension   = $extension;
                    $fileModel->type             = $type;
                    $fileModel->save();
                }
                $certificate     = $this->getCertificates($user->id);

                $html            = $certificate['html'];
                $respones        = ['success'=>true,'message'=>'Certificates added successfully.','html'=>$html];

            }

        }else{
            $respones = ['success'=>false,'message'=>'Oops something went wrong please try again.','html'=>''];
            return response()->json($respones,200);
        }
        return response()->json($respones,200);
    }

    public function InsertProfileCertificate(Request $request,$id){
        $this->validate($request, [
            'title' => 'required',
            // 'expiry_date' => 'required',
            'attachment' => 'required|mimes:png,jpg,jpeg,doc,doc,docx,pdf'
        ]);

        $user  = User::find($id);

        if($user){
            $data               = new UserCertificates;
            $data->user_id      = $user->id;
            $data->title        = $request->title;
            $data->expiry_date  = $request->expiry_date;

            if ($data->save()) {
                $cid  = $data->id;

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
                    $fileModel->cid              = $cid;
                    $fileModel->name             = $fileName;
                    $fileModel->file_path        = $name;
                    $fileModel->file_extension   = $extension;
                    $fileModel->type             = $type;
                    $fileModel->save(); 
                }

                return redirect()->route('supervisor.edit.my.certificates',[$user->id])->with('success','Certificates added successfully');

            }

        }
    }

    /**
     * Edit Certificate by certificate id
     *
     */

     public function EditCertificate(Request $request){
        $user_id                    = $request->user_id;
        $cid                        = $request->cid;
        $user                       = User::find($user_id);
        $certificate                = UserCertificates::find($cid);
        $usercertificatetitles      = UserCertificateTitles::all();
        $html                       = '';
        if($certificate){
            $html .='<div class="modal-body">
            <div class="certificate_server_error" id="certificate_server_error"></div>
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">

                    <label for="certificate_title" class="form-label">Title<span class="danger">*</span> </label>';
                        if($usercertificatetitles){
                            $html .='<select name="certificate_title"  id="certificate_title" class="form-select required">
                                <option value="">Select Title</option>';

                                foreach ($usercertificatetitles as $item){
                                    if($certificate->title == $item->title){
                                        $selected = 'selected';
                                    }else{
                                        $selected = '';
                                    }
                                    $html .='<option value="'.$item->id.'" '.$selected.'>'.$item->title.'</option>';
                                }
                            $html .='</select>';
                        }
                    //<input type="text" class="form-control required" name ="certificate_title" id="certificate_title" placeholder="Title" value="'.$certificate->title.'" />

                    $html .= '
                    </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="certificate_expiry_date" class="form-label">Expiry</label>
                        <input class="form-control" type="date" name="certificate_expiry_date" min="' . date('Y-m-d') . '" value="'.$certificate->expiry_date.'" id="certificate_expiry_date" placeholder="dd-mm-yyyy" />
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="form-group">
                      <input type="file" class="form-control dropify" name="certificate_attachment" id="certificate_attachment" />
                      <label id="certificate_attachment-error" class="error" for="certificate_attachment"></label>
                      <div id="certificate_attachment_file_error"></div>
                    </div>
                  </div>
                  <div class="modal-footer modal-footer-uniform text-align">
                    <button type="submit" class="btn btn-primary edit_certificates">Update</button>
                  </div>';
                
             $respones = ['success'=>true,'html'=>$html,'action'=>route('supervisor.user.update.certificate',['id'=>$certificate->id])];
         }else{
             $respones = ['success'=>false,'html'=>$html,'action'=>''];
         }
         return $respones;
     }

       /**
     * Insert User Certificate.
     *
     * @return \Illuminate\Http\Response
     */
    public function UpdateCertificate(Request $request,$id){
        if($request->hasFile('certificate_attachment')) {
            $this->validate($request, [
                'certificate_title' => 'required',
                // 'certificate_expiry_date' => 'required',
                'certificate_attachment' => 'required|mimes:png,jpg,jpeg,doc,doc,docx,pdf'
            ]);
        }else{
            $this->validate($request, [
                'certificate_title' => 'required',
                // 'certificate_expiry_date' => 'required',
            ]);
        }
        $data  = UserCertificates::find($id);
        $user  = User::find($data->user_id);
        $html  = '';
        if($user){
            $data->user_id      = $user->id;
            $data->title        = $request->certificate_title;
            $data->expiry_date  = $request->certificate_expiry_date;
            $data->save();
            if($request->hasFile('certificate_attachment')) {
                $name       = $request->file('certificate_attachment')->getClientOriginalName();
                $extension  = $request->file('certificate_attachment')->extension();
                if(in_array($extension,['jpg','jpeg','png'])){
                    $type   = 1;
                }else{
                    $type   = 2;
                }
                $fileName                    = time().'_'.$request->certificate_attachment->getClientOriginalName();
                $path                        = $request->file('certificate_attachment')->store('public/user_certificate_'.$user->id);
                $name                        = basename($path);
                $fileModel                   = new UserCertificatesAttachments;
                $fileModel->cid              = $id;
                $fileModel->name             = $fileName;
                $fileModel->file_path        = $name;
                $fileModel->file_extension   = $extension;
                $fileModel->type             = $type;
                $fileModel->save();
            }

            $certificate     = $this->getCertificates($user->id);

            $html            = $certificate['html'];
            $respones        = ['success'=>true,'message'=>'Certificates updated successfully.','html'=>$html];
        }else{
            $respones = ['success'=>false,'message'=>'Oops something went wrong please try again.','html'=>$html];
            return response()->json($respones,200);
        }
        return response()->json($respones,200);
    }

     /**
     * View Certificate Attachment by certificate id
     *
     */

     public function ViewAttachment(Request $request){
        $user_id             = $request->user_id;
        $cid                 = $request->cid;
        $user                = User::find($user_id);
        $certificate         = UserCertificates::find($cid);
        $html                = '';
        if($certificate){
             if($certificate->attachments){
                 $loop = 1;
                 foreach ($certificate->attachments as $attachment){
                     $fileName   = 'user_certificate_'.$user_id.'/'.$attachment->file_path;
                     $url        = Storage::url($fileName);
                     $html .='<tr>
                                 <td>'.$loop.'</td>
                                 <td><a href="'.$url.'" target="_blank">'.$attachment->name.'</a></td>
                                 <td><a href="'.$url.'" download><i class="fa-solid fa-download"></i></a></td>
                             </tr>';
                     $loop++;
                 }
             }
             $respones = ['success'=>true,'attachment'=>$html];
         }else{
             $respones = ['success'=>false,'attachment'=>$html];
         }
         return $respones;
     }

      /**
     * Upload multi attachment by certificate id
     */
    public function UploadAttachment(Request $request){

        $this->validate($request, [
            'attachment.*' => 'required|mimes:png,jpg,jpeg,doc,doc,docx,pdf'
        ]);

        $cid         = $request->cid;
        $certificate = UserCertificates::find($cid);
        if($certificate){
            $files = $request->file('attachment');
            if($request->hasFile('attachment')) {
                foreach($files as $file){
                    $name       = $file->getClientOriginalName();
                    $extension  = $file->extension();
                    if(in_array($extension,['jpg','jpeg','png'])){
                        $type   = 1;
                    }else{
                        $type   = 2;
                    }
                    $fileName                    = time().'_'.$file->getClientOriginalName();
                    $path                        = $file->store('public/user_certificate_'.$certificate->user_id);
                    $name                        = basename($path);
                    $fileModel                   = new UserCertificatesAttachments;
                    $fileModel->cid              = $certificate->id;
                    $fileModel->name             = $fileName;
                    $fileModel->file_path        = $name;
                    $fileModel->file_extension   = $extension;
                    $fileModel->type             = $type;
                    $fileModel->save();
                }

            }

            $respones = ['success'=>true,'message'=>'Attachment added successfully.'];
        }else{
            $respones = ['success'=>false,'message'=>'Oops something went wrong please try again.'];
        }
        return response()->json($respones,200);

    }

    /***
     *  Delete all certificate By certificate id
     */
    public function DestroyCertificate(Request $request,$id){
        $cid         = $request->cid;
        $user_id     = $request->user_id;
        $certificate = UserCertificates::find($cid);

        if($certificate){
            foreach($certificate->attachments as $attachment){
                $file = 'user_certificate_'.$certificate->user_id.'/'.$attachment->file_path;
                Storage::disk('public')->delete($file);
                $certificate->delete();
            }

            $respones = ['success'=>true,'message'=>'Attachment added successfully.'];
        }

        return response()->json($respones,200);
    }

    public function UserEmploymentTypeCreate(Request $request){
        $this->validate($request, [
            'name' => 'required|string',
        ]);
        $data   = ['name'=>$request->name];
        $result = UserEmploymentTypes::create($data);
        if($result){
            $response = ['success'=>true,'message'=>'Employment type added successfully'];
        }else{
            $response = ['success'=>false,'message'=>'Oops something went wrong please try again'];
        }
        return $response;
    }

    public function UserEmploymentTypeEdit(Request $request,$id){
        $employment_type = UserEmploymentTypes::find($id);
        if($employment_type){
             $response = ['success'=>true,'message'=>'Employment type find successfully','value'=>$employment_type];
        }else{
             $response = ['success'=>false,'message'=>'Oops something went wrong please try again','value'=>''];
        }
        return $response;
     }

     public function UserEmploymentTypeUpdate(Request $request,$id){
         $this->validate($request, [
             'name' => 'required|string',
         ]);
         $data                = ['name'=>$request->name];
         $employment_type     = UserEmploymentTypes::find($id);
         if($employment_type){
             $result   = $employment_type->update($data);
             $response = ['success'=>true,'message'=>'Employment type update successfully'];
         }else{
             $response = ['success'=>false,'message'=>'Oops something went wrong please try again'];
         }
         return $response;
     }


     public function UserEmploymentTypeDelete(Request $request,$id){
         $title_list = UserEmploymentTypes::find($id);
         if($title_list && $request->action == 'delete'){
             $title_list->delete();
              $response = ['success'=>true,'message'=>'Employment type deleted successfully'];
         }else{
              $response = ['success'=>false,'message'=>'Oops something went wrong please try again'];
         }
         return $response;
      }
      public function index(Request $request){
        $users = User::whereNotIn('email', ['admin@gmail.com'])->where(['user_created_by'=>Auth::user()->id,'step'=>4])->orderBy('id','DESC')->paginate(50);
        return view('supervisor.user.index',compact('users'));
    }


     /**
     * get user certificates by certificate id
     */
    public function getCertificates($id){
        $certificates = UserCertificates::where('user_id',$id)->get();
        $html         = '';
        if($certificates){
            $loop = 1;
            foreach ($certificates as $certificate){
                $html .='<tr class="certificate_'.$certificate->id.'">
                            <td>'.$loop.'</td>
                            <td>'.Str::title($certificate->title).'</td>
                            <td>'. \Carbon\Carbon::parse($certificate->expiry_date)->format('d-m-Y').'</td>
                            <td>
                                <a href="javascript:void(0)" class="edit_certificate" data-userID="'.$id.'" data-cid="'.$certificate->id.'" data-action="'.route('admin.user.edit.certificate',['id'=>$certificate->id]).'" title="Edit Certificate"><i class="fa-solid fa-pencil"></i></a>
                                <a href="javascript:void(0)" class="view_attachment" data-userID="'.$id.'" data-cid="'.$certificate->id.'" data-action="'.route('admin.user.view.attachment').'" title="View Attachment"><i class="fa-solid fa-eye"></i></a>
                                <a href="javascript:void(0)" class="add_attachment" data-userID="'.$id.'" data-cid="'.$certificate->id.'" title="Add Attachment"><i class="fa-solid fa-plus"></i></a>
                                <a href="javascript:void(0)" class="delete_certificate" data-userID="'.$id.'" data-cid="'.$certificate->id.'" data-action="'.route('admin.user.certificate.delete',['id'=>$certificate->id]).'" title="Delete Certificate"><i class="fa-solid fa-trash"></i></a>
                            </td>
                        </tr>';
                $loop++;
            }

            $respones = ['html'=>$html];
        }else{
            $respones = ['html'=>$html];
        }

        return $respones;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $roles                      = Role::all();
        $profile_data               = User::where(['user_created_by'=>Auth::user()->id])->where('step', '!=' , 4)->with('certificates','contract')->first();
        $usercertificatetitles      = UserCertificateTitles::all();
        $employment_types           = UserEmploymentTypes::all();
        $payment_frequency          = UserPaymentFrequency::all();
        $timesheet_required         = UserTimeSheets::all();

        return view('supervisor.user.create',compact('roles','profile_data','usercertificatetitles','employment_types','payment_frequency','timesheet_required'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if(isset($request->step)){
            switch ($request->step) {
                case 1:
                    $response = $this->SaveMyDetail($request);
                break;
                case 2:
                    $response = $this->SaveCertificateAndQualification($request);
                    break;
                case 3:
                    $response = $this->SaveContract($request);
                break;
                case 4:
                    $response = $this->SaveAppPermissions($request);
                break;
              }
        }
        return response()->json($response,200);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $user = User::find($id);
        return view('users.show',compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $profile_data   = User::where('step', '=' , 4)->with('certificates','contract')->find($id);
        if($profile_data){
            $roles                      = Role::all();
            $userRole                   = $profile_data->roles->first();
            $usercertificatetitles      = UserCertificateTitles::all();
            $employment_types           = UserEmploymentTypes::all();
            $payment_frequency          = UserPaymentFrequency::all();
            $timesheet_required         = UserTimeSheets::all();
            return view('supervisor.user.edit',compact('profile_data','roles','userRole','usercertificatetitles','employment_types','payment_frequency','timesheet_required'));
        }else{
            abort(404,'User not found');
        }

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        if(isset($request->step)){
            switch ($request->step) {
                case 1:
                    $response = $this->SaveMyDetail($request);
                break;
                case 2:
                    $response = $this->SaveCertificateAndQualification($request);
                    break;
                case 3:
                    $response = $this->SaveContract($request);
                break;
                case 4:
                    $response = $this->SaveAppPermissions($request);
                break;
              }

        }
        return response()->json($response,200);

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $certificates = UserCertificates::where('user_id',$id)->count();
        if($certificates){
            $file = 'user_certificate_'.$id;
            Storage::disk('public')->deleteDirectory($file);
        }
        User::find($id)->delete();
        return redirect()->route('supervisor.user.index')
                        ->with('success','User deleted successfully');
    }


    public function SaveMyDetail($request){
        $random_password = Str::random(8);
        $password = Hash::make($random_password);

        if(!empty($request->user_id)){
            $profile_data = User::where(['user_created_by'=>Auth::user()->id,'id'=>$request->user_id])->first();
            if($profile_data && $profile_data->email == $request->user_email){
                $this->validate($request, [
                    'first_name' => 'required|string',
                    'last_name' => 'required|string',
                    'user_email' => 'required|email',
                    'start_date'=>'required|date',
                ]);
                $name           =   $request->first_name.' '.$request->last_name;
                $userdata       =   [
                                        'name'=> Str::title($name),
                                        'email'=> Str::lower($request->user_email),
                                        'first_name'=>Str::lower($request->first_name),
                                        'last_name'=>Str::lower($request->last_name),
                                        'start_date'=>$request->start_date,
                                        'user_created_by'=>Auth::user()->id,
                                        'user_updated_by'=>Auth::user()->id,
                                    ];
                user::find($request->user_id)->update($userdata);
                $user           = user::find($request->user_id);
                $response       = ['success'=>true,'message'=>'My Detail Updated Successfully.','user'=>$user];
            }
            else{
                $this->validate($request, [
                    'first_name' => 'required|string',
                    'last_name' => 'required|string',
                    'user_email' => 'required|email|unique:users,email',
                    'start_date'=>'required|date',
                ]);
                $name           = $request->first_name.' '.$request->last_name;
                $userdata = [
                    'name'=> Str::title($name),
                    'email'=> Str::lower($request->user_email),
                    'first_name'=>Str::lower($request->first_name),
                    'last_name'=>Str::lower($request->last_name),
                    'start_date'=>$request->start_date,
                    'user_created_by'=>Auth::user()->id,
                    'user_updated_by'=>Auth::user()->id,
                ];
                user::find($request->user_id)->update($userdata);
                $user     = user::find($request->user_id);
                $response = ['success'=>true,'message'=>'My Detail Updated Successfully.','user'=>$user];
            }
        }
        else{
            $this->validate($request, [
                'first_name' => 'required|string',
                'last_name' => 'required|string',
                'user_email' => 'required|email|unique:users,email',
                'start_date'=>'required|date',
            ]);
            $name           = $request->first_name.' '.$request->last_name;
            $userdata = [
                'name'=> Str::title($name),
                'email'=> Str::lower($request->user_email),
                'password'=> $password,
                'first_name'=>Str::lower($request->first_name),
                'last_name'=>Str::lower($request->last_name),
                'start_date'=>$request->start_date,
                'step'=>$request->step,
                'user_created_by'=>Auth::user()->id,
                'user_updated_by'=>Auth::user()->id,
            ];
            $user     = User::create($userdata);
            $userpass = ['user_id'=>$user->id,'password'=>$random_password];
            UserPasswords::create($userpass);
            $response = ['success'=>true,'message'=>'My Detail Added Successfully.','user'=>$user];
        }

        return $response;
    }
    public function SaveCertificateAndQualification($request){
        $step    = $request->step;
        $user_id = $request->user_id;
        $user    = user::find($user_id);
        if($user){
            if($user->step < $step)
            $user->update(['step'=>$step]);
            $response = ['success'=>true,'message'=>'Certificates / Qualifications Added Successfully.','user'=>$user];
        }else{
            $response = ['success'=>false,'message'=>'Oops something went wrong please try again'];
        }
        return $response;
    }
    /**
     * Save User Contract
     */
    public function SaveContract($request){
        $step           = $request->step;
        $user_id        = $request->user_id;
        $usercontract   = UserContracts::where('user_id',$user_id)->first();

      // dd($request->all());
        if($request->hasFile('contract_file')) {
            if(!empty($usercontract->file_name)){
                $file = 'user_contract_'.$user_id.'/'.$usercontract->file_path;
                Storage::disk('public')->delete($file);
            }

            $name       				 = $request->file('contract_file')->getClientOriginalName();
            $extension  				 = $request->file('contract_file')->extension();
            $fileName                    = time().'_'.$request->contract_file->getClientOriginalName();
            $path                        = $request->file('contract_file')->store('public/user_contract_'.$user_id);
            $name                        = basename($path);
        }
        $user                            = user::find($user_id);
        if($user){
            if($usercontract){
                $contract = [
                    'employment_name'=>$request->employment,
                    'user_id'=>$request->user_id,
                    'salary_rate'=>$request->salary_rate,
                    'payment_made'=>$request->payment_made ?? '',
                    'timesheet'=>$request->timesheet_required ?? '',
                    'staff'=>$request->staff,
                    'file_name'=>$fileName ?? $usercontract->file_name,
                    'file_path'=>$name ?? $usercontract->file_path,
                    'file_extension'=>$extension ?? $usercontract->file_extension,
                    'notes'=>$request->notes ?? '',
                ];
                $usercontract->update($contract);
            }else{
                $contract = [
                    'employment_name'=>$request->employment,
                    'user_id'=>$request->user_id,
                    'salary_rate'=>$request->salary_rate,
                    'payment_made'=>$request->payment_made,
                    'timesheet'=>$request->timesheet_required,
                    'staff'=>$request->staff,
                    'file_name'=>$fileName,
                    'file_path'=>$path,
                    'file_extension'=>$extension,
                    'notes'=>$request->notes ?? '',
                ];
                UserContracts::create($contract);
                $user->update(['step'=>$step]);
            }
            $response = ['success'=>true,'message'=>'Contract Added Successfully.','user'=>$user];
        }else{
            $response = ['success'=>false,'message'=>'Oops something went wrong please try again'];
        }
        return $response;
    }

    /**
     * Save User App Permission
     */
    public function SaveAppPermissions($request){
        $step     = $request->step;
        $user_id  = $request->user_id;
        $user     = user::with('userpassword')->find($user_id);
        if($request->user_role == 4){
            $user->update(['step'=>$step]);
        }
        if($user){
            if($user->step < 4){

                $user->update(['step'=>$step]);
                $user->assignRole($request->user_role);
                $message = 'App Permission Added Successfully';
                $user_pass = $user->userpassword->password ?? '';

                $tags            = ['first_name'=>$user->first_name,'last_name'=>$user->last_name,'email'=>$user->email,'password'=>$user_pass];
                $email_data      = $this->EmailTemplateContent('welcome-email',$tags);
                $email_content   = $email_data['email_content'];
                $email_subject   = $email_data['subject'];
                $data            =  [
                                        'subject'=>$email_subject,
                                        'body'=>$email_content,
                                        'users'=>[$user],
                                    ];
                SendEmail::dispatch($data);

            }else{
                DB::table('model_has_roles')->where('model_id',$user_id)->delete();
                $user->assignRole($request->user_role);
                $message = 'App Permission Updated Successfully';
            }
            $user = user::find($user_id);
            $response = ['success'=>true,'message'=>$message,'user'=>$user];
        }else{
            $response = ['success'=>false,'message'=>'Oops something went wrong please try again'];
        }
        return $response;
    }
    public function configuration(){
        $employment_type_count              = UserEmploymentTypes::count();
        $payment_frequency_count            = UserPaymentFrequency::count();
        $timesheet_count                    = UserTimeSheets::count();
        $data['employment_type_count']      = $employment_type_count;
        $data['payment_frequency_count']    = $payment_frequency_count;
        $data['timesheet_count']            = $timesheet_count;
        return view('supervisor.configuration.user.index',compact('data'));
    }
    public function getUserCertificateTitleList(Request $request){

        $columns        =   array(
                                0 =>'id',
                                1 =>'title',
                                2 =>'action',
                            );
        $totalData      = UserCertificateTitles::count();
        $totalFiltered  = $totalData;

        $limit          = $request->input('length');
        $start          = $request->input('start');
        $order          = $columns[$request->input('order.0.column')];
        $dir            = $request->input('order.0.dir');

        if(!empty($request->input('columns.1.search.value'))){
            $search     =  $request->input('columns.1.search.value');
            $usertitles =  UserCertificateTitles::where('title', 'LIKE', '%'.$search.'%');
        }else{
            $usertitles =  new UserCertificateTitles();
        }
        $totalFiltered          = $usertitles->count();
        $usertitles             = $usertitles ->offset($start)
        ->limit($limit)
        ->orderBy($order,$dir)
        ->get();


        $data = array();
        if(!empty($usertitles))
        {
            $i =0;
            foreach ($usertitles as $row)
            {
                $i++;
                $edit                   =   route('supervisor.user.title.certificate.edit',$row->id);
                $update_route           =   route('supervisor.user.title.certificate.update',$row->id);
                $delete                 =   route('supervisor.user.title.certificate.delete',$row->id);
                $editbtn                =   "<a href='javascript:void(0)' data-action='{$edit}' data-route='{$update_route}' class='action-form' data-form='edit-user-certificate-title' data-modal='edit-user-certificate-modal' data-toggle='tooltip' data-placement='top' title='Edit Title'> <i class='fa fa-pencil'></i></a>";
                $delbtn                 =   "<a href='javascript:void(0)' data-action='{$delete}' class='delete-user-certificate-title' data-toggle='tooltip' data-placement='top' title='Delete Title'> <i class='fa fa-trash'></i></a>";
                $action                 =   $editbtn.''.$delbtn;
                $token                  =   csrf_field();
                $nestedData['id']       =   $i;
                $nestedData['title']    =   $row->title;
                $nestedData['action']   =   $action;
                $data[]                 =   $nestedData;
            }
        }

        $json_data = array(
            "draw"            => intval($request->input('draw')),
            "recordsTotal"    => intval($totalData),
            "recordsFiltered" => intval($totalFiltered),
            "data"            => $data
        );
        echo json_encode($json_data,true);
    }


    public function UserCertificateTitleCreate(Request $request){
        $this->validate($request, [
            'title' => 'required|string',
        ]);
        $data   = ['title'=>$request->title];
        $result = UserCertificateTitles::create($data);
        if($result){
            $response = ['success'=>true,'message'=>'Certificate title added successfully'];
        }else{
            $response = ['success'=>false,'message'=>'Oops something went wrong please try again'];
        }
        return $response;
    }

    public function UserCertificateTitleEdit(Request $request,$id){
       $title_list = UserCertificateTitles::find($id);
       if($title_list){
            $response = ['success'=>true,'message'=>'Certificate title find successfully','value'=>$title_list];
       }else{
            $response = ['success'=>false,'message'=>'Oops something went wrong please try again','value'=>''];
       }
       return $response;
    }

    public function UserCertificateTitleUpdate(Request $request,$id){
        $this->validate($request, [
            'title' => 'required|string',
        ]);
        $data           = ['title'=>$request->title];
        $title_list     = UserCertificateTitles::find($id);
        if($title_list){
            $result   = $title_list->update($data);
            $response = ['success'=>true,'message'=>'Certificate title update successfully'];
        }else{
            $response = ['success'=>false,'message'=>'Oops something went wrong please try again'];
        }
        return $response;
    }


    public function UserCertificateTitleDelete(Request $request,$id){
        $title_list = UserCertificateTitles::find($id);
        if($title_list && $request->action == 'delete'){
            $title_list->delete();
             $response = ['success'=>true,'message'=>'Certificate title deleted successfully'];
        }else{
             $response = ['success'=>false,'message'=>'Oops something went wrong please try again'];
        }
        return $response;
     }

     public function getUserEmploymentTypeList(Request $request){

        $columns        =   array(
                                0 =>'id',
                                1 =>'name',
                                2 =>'action',
                            );
        $totalData      = UserEmploymentTypes::count();
        $totalFiltered  = $totalData;

        $limit          = $request->input('length');
        $start          = $request->input('start');
        $order          = $columns[$request->input('order.0.column')];
        $dir            = $request->input('order.0.dir');

        if(!empty($request->input('columns.1.search.value'))){
            $search     =  $request->input('columns.1.search.value');
            $types      =  UserEmploymentTypes::where('name', 'LIKE', '%'.$search.'%');
        }else{
            $types      =  new UserEmploymentTypes();
        }
        $totalFiltered  = $types->count();
        $types          = $types->offset($start)
        ->limit($limit)
        ->orderBy($order,$dir)
        ->get();


        $data = array();
        if(!empty($types))
        {
            $i =0;
            foreach ($types as $row)
            {
                $i++;
                $edit                   =   route('supervisor.user.employment.type.edit',$row->id);
                $update_route           =   route('supervisor.user.employment.type.update',$row->id);
                $delete                 =   route('supervisor.user.employment.type.delete',$row->id);
                $editBtn                =   "<a href='javascript:void(0)' data-action='{$edit}' data-route='{$update_route}' class='action-form' data-form='edit-user-employment-type' data-modal='edit-user-employment-type-modal' data-toggle='tooltip' data-placement='top' title='Edit Name'> <i class='fa fa-pencil'></i></a>";
                $delBtn                 =   "<a href='javascript:void(0)' data-action='{$delete}' class='delete-user-employee-type' data-toggle='tooltip' data-placement='top' title='Delete Name'> <i class='fa fa-trash'></i></a>";
                $action                 =   $editBtn.''.$delBtn;
                $token                  =   csrf_field();
                $nestedData['id']       =   $i;
                $nestedData['name']    =    $row->name;
                $nestedData['action']   =   $action;
                $data[]                 =   $nestedData;
            }
        }

        $json_data = array(
            "draw"            => intval($request->input('draw')),
            "recordsTotal"    => intval($totalData),
            "recordsFiltered" => intval($totalFiltered),
            "data"            => $data
        );
        echo json_encode($json_data,true);
    }

    public function ChangePasswordUser(){
        $user = Auth::user();
        return view('supervisor.user.change_password' ,compact('user'));
    }

    public function UpdatePassword(Request $request){
        $user = Auth::user();
        $this->validate($request, [
            'old_password' => [
                'required',
                function ($attribute, $value, $fail) use ($user) {
                    if (!Hash::check($value, $user->password)) {
                        $fail('The old password is incorrect.');
                    }
                },
            ],
            'password_new' => 'required|min:8|different:old_password',
            'password_confirm' => 'required|same:password_new',
        ], [
            'old_password.current_password' => 'The old password is incorrect.',
            'password_new.min' => 'The new password must be at least 8 characters.',
            'password_new.different' => 'The new password must be different from the old password.',
            'password_confirm.same' => 'The confirmation password does not match the new password.',
        ]);

        // If the validation passes, update the user's password
        $user->update(['password' => Hash::make($request->input('password_new'))]);
        UserPasswords::where('user_id',$user->id)->update(['password'=>$request->input('password_new')]);
        Auth::logout();
        // Add a success message and redirect to a success page
        return redirect()->route('user.index')->with('success', 'Your password has been updated successfully.');
    }


    public function getdocument(){
        $document_count = Documents::count();
        return view('supervisor.document.index',compact('document_count'));
    }

    public function exportExcel($id =null){
        return Excel::download(new FieldFormExport($id), 'field-form-export.xlsx');
    }

     public function DocumentDatatableList(Request $request){

                $columns = array(
                        0 =>'document_title',
                        1 =>'document_type',
                        2 =>'date_submitted',                                       
                        3 =>'job_no',
                        4 =>'notes',
                        5 =>'action',
                    );
        $limit            = $request->input('length');
        $start            = $request->input('start');
        //$order            = $columns[$request->input('order.0.column')];
        $order            = 'id';
        $dir              = $request->input('order.0.dir');

        $count            = Documents::where('user_id',Auth::user()->id);
        $documents        = Documents::where('user_id',Auth::user()->id);
        
        if (!empty($request->input('search.value'))) {
            $globalSearch = $request->input('search.value');
            $documents->where(function ($query) use ($globalSearch) {
                $query->where('document_title', 'LIKE', "%{$globalSearch}%")
                    ->orWhere('document_type', 'LIKE', "%{$globalSearch}%")
                    ->orWhere('date_submitted', 'LIKE', "%{$globalSearch}%")
                    ->orWhere('job_number', 'LIKE', "%{$globalSearch}%")
                    ->orWhere('notes', 'LIKE', "%{$globalSearch}%");
            });

            $count->where(function ($query) use ($globalSearch) {
                $query->where('document_title', 'LIKE', "%{$globalSearch}%")
                    ->orWhere('document_type', 'LIKE', "%{$globalSearch}%")
                    ->orWhere('date_submitted', 'LIKE', "%{$globalSearch}%")
                    ->orWhere('job_number', 'LIKE', "%{$globalSearch}%")
                    ->orWhere('notes', 'LIKE', "%{$globalSearch}%");
            });
        }

        if(!empty($request->input('columns.0.search.value'))){
            $search          =   $request->input('columns.0.search.value');
            if(!empty($search)){
                $count->where('document_title', 'LIKE', '%' . $search . '%');
                $documents->where('document_title', 'LIKE', '%' . $search . '%');

            }
        }

        if(!empty($request->input('columns.1.search.value'))){
            $search          =   $request->input('columns.1.search.value');
            if(!empty($search)){
                $documents->where('document_type', $search);
                $count->where('document_type', $search);
            }
        }

        if(!empty($request->input('columns.2.search.value'))){
            $search          =   $request->input('columns.2.search.value');
            if(!empty($search)){
                $date_submitted =  \Carbon\Carbon::parse($search)->format('Y-m-d');

                $documents->whereDate('date_submitted', $date_submitted);
                $count->whereDate('date_submitted', $date_submitted);
            }
        }

        if(!empty($request->input('columns.4.search.value'))){
            $search          =   $request->input('columns.4.search.value');
            if(!empty($search)){
                $documents->where('job_number', $search);
                $count->where('job_number', $search);
            }
        }

        //dd($totalData->count());
        $totalData              = $count->count();
        $totalFiltered          = $count->count();
        $documents              = $documents ->offset($start)
        ->limit($limit)->get();

        $data = array();
        if(!empty($documents)){
            $i = 0;
            foreach ($documents as $row){
                $i++;
               // $show_url       = route('receipt.user.show',[$row->id]);
               $edit_url           = route('supervisor.document.user.edit',[$row->id]);


                $nestedData['document_title']            =   $row['document_title'];
                $nestedData['document_type']             =   getDocumentType($row['document_type']);
                $nestedData['date_submitted']            =   \Carbon\Carbon::parse($row->date_submitted)->format('d-m-Y');                
                $nestedData['job_no']                    =   getJobCode($row['job_number']);
                $nestedData['notes']                     =   $row['notes'];
                $nestedData['action']                    =  "<a href='{$edit_url}' data-toggle='tooltip' data-placement='top' title='Edit Document'> <i class='fa-solid fa-pencil'></i></a>";
                $data[]                                  =   $nestedData;
            }
        }




        $json_data  = array(
                "draw"            => intval($request->input('draw')),
                "recordsTotal"    => intval($totalData),
                "recordsFiltered" => intval($totalFiltered),
                "data"            => $data
        );

        return json_encode($json_data,true);
    }

     public function addDocument(){
        return view('supervisor.document.create');
    }

    public function DocumentStore(Request $request){
        $this->validate($request, [
            'document_title'         => 'required',
            'document_type'          => 'required',
            'date_submitted'         => 'required',
            'job_number'             => 'required',
        ]);

            $user_id      = Auth::user()->id;
            $document     = Documents::create([
                                'user_id'               => $user_id,
                                'document_title'        => $request->document_title,
                                'document_type'         => $request->document_type,
                                'date_submitted'        => Carbon::parse($request->date_submitted)->format('Y-m-d'),                               
                                'job_number'            => $request->job_number,
                                'notes'                 => $request->notes ?? '',
                            ]);

            if($request->hasFile('document_upload')) {
                $format = ['png','jpeg','jpg','doc','docx','pdf'];
                foreach($request->document_upload as $key=>$file){

                    $extension = $file->getClientOriginalExtension(); // get the file extension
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

                        $fileName                    = time().'_'.$file->getClientOriginalName();
                        $path                        = $file->store('public/document/'.$user_id);
                        $document_file               = basename($path);

                        DocumentAttachment::create([
                            'document_id'   => $document->id,
                            'document_path' => $document_file,
                            'extension'     => $extension,
                            'type'          => $type,
                        ]);
                    }
                }

            }
        return redirect()->route('supervisor.document.user.list')->with('success','Document Added successfully');

    }

    public function editDocument($id){
        $document = Documents::with('documents')->find($id);
        if($document){
            return view('supervisor.document.edit',compact('document'));
        }else{
            abort(401, "Document not found");
        }
    }

    public function DocumentUpdate(Request $request,$id){
        $document = Documents::with('documents')->find($id);
        if($document){
            $this->validate($request, [
                'document_title'         => 'required',
                'document_type'          => 'required',
                'date_submitted'         => 'required',
                'submitted_by'           => 'required',
                'job_number'             => 'required',
            ]);

                $user_id      = Auth::user()->id;
                $document->update([
                                    'user_id'               => $user_id,
                                    'document_title'        => $request->document_title,
                                    'document_type'         => $request->document_type,
                                    'date_submitted'        => Carbon::parse($request->date_submitted)->format('Y-m-d'),
                                    'submitted_by'          => $request->submitted_by,
                                    'job_number'            => $request->job_number,
                                    'notes'                 => $request->notes ?? '',
                                ]);

                if($request->hasFile('document_upload')) {
                    $format = ['png','jpeg','jpg','doc','docx','pdf'];
                    foreach($request->document_upload as $key=>$file){

                        $extension = $file->getClientOriginalExtension(); // get the file extension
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

                            $fileName                    = time().'_'.$file->getClientOriginalName();
                            $path                        = $file->store('public/document/'.$user_id);
                            $document_file               = basename($path);

                            DocumentAttachment::create([
                                'document_id'   => $document->id,
                                'document_path' => $document_file,
                                'extension'     => $extension,
                                'type'          => $type,
                            ]);
                        }
                    }
                }

                return redirect()->route('supervisor.document.user.list')->with('success','Document update successfully');

        }else{
            abort(401, "Document not found");
        }
    }


    public function DeleteDocumentFile($id){
        $document   = DocumentAttachment::find($id);
        $doc        = Documents::find($document->document_id);
        if($document && $doc){
            $file = 'document/'.$doc->user_id.'/'.$document->document_path;
            Storage::disk('public')->delete($file);
            $document->delete();
            $response = ['success'=>true,'message'=>'Document deleted successfully'];
        }else{
            $response = ['success'=>false,'message'=>'Oops Something went wrong'];
        }
        return $response;
    }
}
