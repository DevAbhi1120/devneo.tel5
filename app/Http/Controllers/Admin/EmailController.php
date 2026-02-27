<?php

namespace App\Http\Controllers\Admin;
use Illuminate\Http\Request;
use App\Models\EmailTemplate;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Jobs\SendEmail;
use App\Models\User;
use App\Http\Traits\EmailTemplatetTrait;


class EmailController extends Controller{
    use EmailTemplatetTrait;

    public function index(){
        $email_templates = EmailTemplate::all();
        return view('admin.email_template.email.index', compact('email_templates'));
    }
    public function show(Request $request, $id){
        $email_template =  EmailTemplate::where('id', $id)->first();
        return response()->json(['status' => 'Success','data' => $email_template], 200);
    }
    public function update(Request $request){
        $rules = array(
            'subject' => 'required',
            'content' => 'required',
        );
        $validation  = Validator::make($request->all(), $rules)->validate();
        $email_template = EmailTemplate::where('id', $request->email_template_id)->first();
        $email_template->subject = $request->subject;
        $email_template->content = $request->content;
        $email_template->update();
        return response()->json(['status' => 'Success','message'=>'Email Template Updated Successfully','data' => $email_template], 200);

    }
    public function testmail(){
        $user            = User::with('contract')->find(1);
        $tags            = ['first_name'=>$user->first_name,'last_name'=>$user->last_name,'email'=>$user->email,'title'=>$user->user_title,'password'=>'123456'];
        $email_data      = $this->EmailTemplateContent('welcome-email',$tags);
        $email_content   = $email_data['email_content'];
        $email_subject   = $email_data['subject'];
        $data            =  [
                                'subject'=>$email_subject,
                                'body'=>$email_content,
                                'users'=>[$user],
                            ];
        SendEmail::dispatch($data);
    }
}
