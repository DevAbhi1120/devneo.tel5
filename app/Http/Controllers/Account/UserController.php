<?php

namespace App\Http\Controllers\Account;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Models\{User,UserCertificates,UserCertificateTitles,UserCertificatesAttachments,UserContracts,Documents,DocumentAttachment,Photos,PhotosAttachment,UserPasswords};
use Spatie\Permission\Models\Role;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Carbon;
use URL;
use DB;


class UserController extends Controller
{
    public function EditMyDetail($id){
        $user = User::find($id);

        if($user->id == Auth::user()->id){

            $userCertificateTitles       = UserCertificateTitles::all();
            return view('account.profile.my_detail',compact('user','userCertificateTitles'));

        } else{
            abort(401, "Unauthorized Access: Editing My detail is restricted for this user id {$id}.");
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
            return redirect()->route('account.edit.my.detail',[$user->id])->with('success','My Detail Update Successfully');

        } else{
            abort(401, "Invalid User");
        }
    }
    public function EditMyContract($id){
        $user = User::with('certificates','contract')->find($id);

        if($user->id == Auth::user()->id){

            $userCertificateTitles       = UserCertificateTitles::all();
            return view('account.profile.my_contract',compact('user','userCertificateTitles'));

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

            return redirect()->route('account.edit.my.contract',[$user->id])->with('success','My Contract Update Successfully');

        } else{
            abort(401, "Invalid User");
        }
    }

    public function EditMyCertificates($id){
        $user = User::with('certificates')->find($id);
        if($user->id == Auth::user()->id){
            $usercertificatetitles       = UserCertificateTitles::all();

            return view('account.profile.my_certificates',compact('user','usercertificatetitles'));

        } else{
            abort(401, "Invalid User");
        }
    }

    public function InsertCertificate(Request $request,$id){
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

                    $directoryPath = storage_path('app/public/user_certificate_'.$user->id);
                    chmod($directoryPath, 0755);

                    $fileModel                   = new UserCertificatesAttachments;
                    $fileModel->cid              = $cid;
                    $fileModel->name             = $fileName;
                    $fileModel->file_path        = $name;
                    $fileModel->file_extension   = $extension;
                    $fileModel->type             = $type;
                    $fileModel->save();
                }

                return redirect()->route('account.edit.my.certificates',[$user->id])->with('success','Certificates added successfully');

            }

        }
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

                  $html .='</div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="certificate_expiry_date" class="form-label">Expiry</label>
                    <input class="form-control" type="date" name ="certificate_expiry_date" id="certificate_expiry_date" placeholder="Expiry" value="'.$certificate->expiry_date.'"  />
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="form-group">
                  <input type="file" class="form-control dropify"  name ="certificate_attachment" id="certificate_attachment"  />
                </div>
                <label id="certificate_attachment-error" class="error" for="certificate_attachment"></label>
                <div id="certificate_attachment_file_error"></div>
              </div>
            </div><div class="modal-footer modal-footer-uniform text-align">
              <button type="submit" class="btn btn-primary edit_certificates">Update</button>
            </div>';
             $respones = ['success'=>true,'html'=>$html,'action'=>route('account.user.update.certificate',['id'=>$certificate->id])];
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
                'certificate_expiry_date' => 'required',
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

    public function ChangePasswordUser(){
        $user = Auth::user();
        return view('account.user.change_password' ,compact('user'));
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

}
