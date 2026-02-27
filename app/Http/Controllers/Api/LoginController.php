<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Api\BaseController as BaseController;
use App\Models\{User};
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use Validator;
use Hash;



class LoginController extends BaseController
{


    public $successStatus = 200;
    public $errorValidation = 404;
    public $errorStatus = 400;

/**
     * user login
     *
     * @return \Illuminate\Http\Response
     */



     public function login(Request $request)
     {
         $validator = Validator::make($request->all(), [
             'email'            => 'required|email',
             'password'         => 'required',
             'device_token'     => 'required',
             'device_type'      => 'required',
         ]);

         if ($validator->fails()) {
             return $this->sendError($validator->getMessageBag()->first(), $validator->errors());
         }

         if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {

             $user = Auth::user();

             Auth::user()->AuthAcessToken()->delete();
             $tokenResult   = $user->createToken('Token');
             $token         = $tokenResult->token;
             $token->save();
             $role                  = $user->roles->first();
             $responseData          = [];
             $user->token_type      = 'Bearer';
             $user->token           = $tokenResult->accessToken;
             $user->device_type     = $request->device_type;
             $user->device_token    = $request->device_token;
             $user->certificates    = $user->certificates;
             $user->contract        = $user->contract;
             $user->role_id         = getUserRole($role->id);
             $responseData          = $user;

             $data=User::find($user->id);
             $data->device_type=$request->device_type;
             $data->device_token=$request->device_token;
             $data->save();

             return response()->json([
                 'status'   => true,
                 'statusCode'   => $this->successStatus,
                 'message'      => __("Login successfully"),
                 'data'         => $responseData,

             ], $this->successStatus);
         } else {
             return $this->notAcceptable(__('Invalid Credentials.'));
         }
     }

    public function verifyOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|unique:users,email',
            'otp' => 'required',
            'device_token' => 'required',
            'device_type' => 'required',
        ]);

        if ($validator->fails()) {
            return response(['message' => $validator->errors()->first(), 'statusCode' => $this->errorStatus, 'status' => false], $this->errorStatus);
        }
        try {

            $CheckOTP = EmailVerification::where(['email' => $request->email, 'otp' => $request->otp, 'status' => 0])->first();
            if ($CheckOTP) {

                $user = new User();
                $user->name = $CheckOTP->name;
                $user->email = $CheckOTP->email;
                $user->password = $CheckOTP->password;
                $user->type = $CheckOTP->type;
                $user->email_verified_at = date('Y-m-d H:i:s');
                $user->save();


                Auth::login($user);
                Auth::user()->AauthAcessToken()->delete();
                $tokenResult = $user->createToken('Token');
                $token = $tokenResult->token;
                $token->save();

                $responseData = [];
                $user->token_type = 'Bearer';
                $user->token = $tokenResult->accessToken;

                $user->device_type = $request->device_type;
                $user->device_token = $request->device_token;

                $responseData = $user;

                return response()->json([
                    'status'   => true,
                    'statusCode'   => $this->successStatus,
                    'message'      => __("User Data"),
                    'data'         => $responseData
                ], $this->successStatus);
            } else {
                return response()->json(['statusCode' => $this->errorStatus, 'message' => __("OTP not valid"), 'status' => false], $this->errorStatus);
            }
        } catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    /**
     * forget password api
     *
     * @return \Illuminate\Http\Response
     */


    public function forgetPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required',
            'type'  => 'required',
        ]);

        if ($validator->fails()) {
            return $this->sendError($validator->getMessageBag()->first(), $validator->errors());
        }
        $checkEmail = User::where('email', $request->email)->where('type', $request->type)->first();
        if ($checkEmail) {

            $user  = User::where('id', $checkEmail->id)->update(['otp' => "1234"]);
            return response(["status" => 200, "message" => __("OTP send successfully"), 'data' => ["user_id" => $checkEmail->id]]);
        } else {
            return $this->notAcceptable(__('Please Enter Your Email Correctly.'));
        }
    }




    public function OTPForgetPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required',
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
    }



    public function changeForgotPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id'         => 'required',
            'password'   => 'required',
            'c_password' => 'required|same:password',
        ]);

        if ($validator->fails()) {
            return $this->sendError($validator->getMessageBag()->first(), $validator->errors());
        }

        $checkUser = User::where('id', $request->id)->first();
        if ($checkUser) {
            $checkUser->password = Hash::make($request->password);
            $checkUser->set_password_at = date('Y-m-d H:i:s');

            $checkUser->update();
            return response(["status" => 200, 'message' => __('Password has been Changed successfully'), 'data' => []]);
        } else {
            return $this->notAcceptable(__('Sorry, User not found.'));
        }
    }



    /**
     * api for resending otp
     *
     * @return \Illuminate\Http\Response
     */


    public function resendOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required',
        ]);

        if ($validator->fails()) {
            return $this->sendError($validator->getMessageBag()->first(), $validator->errors());
        }

        $userdetail         = User::where('id', $request->id)->first();
        $userdetail->otp    = 1234;

        return response(["status" => 200,  'message' => __('Resend OTP send successfully.'), 'data' => $userdetail]);
    }





    /**
     * user logout
     *
     * @return \Illuminate\Http\Response
     */
    public function logout(Request $request)
    {

        $user = Auth::user()->tokens->each(function ($token, $key) {
            $token->delete();
        });
        if ($user) {
            return response()->json(['status' => 200, "message" => __("Successfully logged out.")]);
        } else {
            return $this->notAcceptable(__('Something went wrong.'));
        }
    }



}
