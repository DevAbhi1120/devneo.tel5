<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;
use DB;
use App\Jobs\SendEmail;
use App\Http\Traits\EmailTemplatetTrait;
use URL;
use Carbon\Carbon;


class ForgotPasswordController extends Controller
{
    use EmailTemplatetTrait;

    /**
     *  Login page
     */
    public function index()
    {
        return view('admin.forgot.index');
    }

    //
    public function ForgotPassword(Request $request)
    {
        if ($request->isMethod('post')) {
            $request->validate([
                'user_email' => 'required|email|exists:users,email',
            ]);

            $token = Str::random(64);

            $existingReset = DB::table('password_resets')
            ->where('email', $request->user_email)
            ->first();

            if ($existingReset) {
                return back()->with('message', 'A password reset request for this email already exists.');
            }

            DB::table('password_resets')->insert([
                'email' => $request->user_email,
                'token' => $token,
                'created_at' => Carbon::now()
              ]);

              $user            = User::where('email',$request->user_email)->first();
              $link            = route('reset.password.get',[$token]);
              $tags            = ['first_name'=>$user->first_name,'last_name'=>$user->last_name,'link'=>$link];
              $email_data      = $this->EmailTemplateContent('forgot-password',$tags);
              $email_content   = $email_data['email_content'];
              $email_subject   = $email_data['subject'];
              $data            =  [
                                      'subject'=>$email_subject,
                                      'body'=>$email_content,
                                      'users'=>[$user],
                                  ];
              SendEmail::dispatch($data);
              return back()->with('message', 'We have e-mailed your password reset link!');

        }


    }
    public function showResetPasswordForm($token) {

        $checkToken = DB::table('password_resets')
        ->where('token', $token)->first();
        if($checkToken){
            return view('admin.forgot.forgetPasswordLink', ['token' => $token,'expaire'=>0]);

        }else{
            return view('admin.forgot.forgetPasswordLink', ['token' => $token,'expaire' => 1]);
        }
     }

     /**
      * Write code on Method
      *
      * @return response()
      */
      public function submitResetPasswordForm(Request $request)
      {
          $request->validate([
              'password' => 'required|string|min:6|confirmed',
              'password_confirmation' => 'required'
          ]);

          $updatePassword = DB::table('password_resets')
                              ->where('token', $request->token)->first();

          if(!$updatePassword){
              return back()->withInput()->with('error', 'Invalid token!');
          }

          $user = User::where('email', $updatePassword->email)
                      ->update(['password' => Hash::make($request->password)]);

          DB::table('password_resets')->where(['email'=> $updatePassword->email])->delete();

          return redirect('/')->with('message', 'Your password has been changed!');
      }


}
