<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Api\BaseController as BaseController;
use App\Models\{User,UserContracts,Leaves,LeavesCertificates,LeavesStatus,Notifications};
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use DateTime;
use Validator;
use Hash;




class NotificationController extends BaseController
{
    public $successStatus   = 200;
    public $errorValidation = 404;
    public $errorStatus     = 400;
    /**
     * User get manager list form
     *
     * @return \Illuminate\Http\Response
     */


    public function sendNotification(Request $request){
        try {
            $validator = Validator::make($request->all(), [
                'nID' => 'required',
            ]);

            if ($validator->fails()) {
                return $this->sendError($validator->getMessageBag()->first(), $validator->errors());
            }

            $deviceId = "dW691-lPRIK9gGhjTgrlt2:APA91bHMYiTQQymiC-WbyX6gSr9YpnQjmtg_gD9W8Fs_7Xbq3_P-7NHMAhdYDXjFZWFWrwv8WHdSFI5W70U1mqBLUPB1NnjEpfzECvQksaFe5NqmOfgwQyBarRpjgCfMEYTNBggm7JON";
            $title = 'Demo Notification';
            $message = 'First codeigniter notification for mobile';
            $d_type = $request->device_type;

            $accesstoken = 'AAAA1Vd9PcU:APA91bE6ufOY1OQhNzRAFTCWMTJFRfQZoElbTKS7NF1YlQsDFn1in2XXlNE3DbG5qK5ctYrMTJ61bn6pdkhiSaKz26iv4jgEUacRsjYvYKBVJEh9GCWSf6CqbrHfoFyk8Afhrp2ZZw8t'; // Replace with your FCM server API key

            $URL = 'https://fcm.googleapis.com/fcm/send';

            $post_data = json_encode([
                "to" => $deviceId,
                "data" => [
                    "click_action" => "FLUTTER_NOTIFICATION_CLICK",
                    "status" => "done",
                ],
                "notification" => [
                    "body" => $message,
                    "title" => $title,
                ],
            ]);

            $crl = curl_init();

            $headr = [
                'Content-type: application/json',
                'Authorization: key=' . $accesstoken,
            ];

            curl_setopt($crl, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($crl, CURLOPT_URL, $URL);
            curl_setopt($crl, CURLOPT_HTTPHEADER, $headr);
            curl_setopt($crl, CURLOPT_POST, true);
            curl_setopt($crl, CURLOPT_POSTFIELDS, $post_data);
            curl_setopt($crl, CURLOPT_RETURNTRANSFER, true);

            $rest = curl_exec($crl);
            curl_close($crl);

            if ($rest === false) {
                $result_noti = 0;
            } else {
                $result_noti = 1;
            }

            return response()->json([
                'status' => true,
                'statusCode' => $this->successStatus,
                'message' => __("Manager list successfully"),
                'data' => "Send",
            ], $this->successStatus);
        } catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    public function get_notification_list(){
        try{
            $user          =  Auth::user();
            if(!$user){
                return response()->json(['statusCode' => $this->errorStatus, 'message' => 'Token Expired! Please Login', 'status' => false],401);
            }
            $notifications       =  Notifications::where('send_to',$user->id)->orderBy('id', 'desc')->get();
            return response()->json([
                'status'       => true,
                'statusCode'   => $this->successStatus,
                'data'         => $notifications
            ], $this->successStatus);
        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }
    }

    public function deleteNotification(Request $request){
        try{
            $validator = Validator::make($request->all(), [
                'notification_id' => 'required',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'statusCode' => 400, // 400 Bad Request
                    'message' => $validator->getMessageBag()->first(),
                ], 400);
            }
            $notification_id=$request->notification_id;

            $delete=Notifications::where('id',$notification_id)->delete();
            if($delete){
                return response()->json([
                    'status'       => true,
                    'statusCode'   => $this->successStatus,
                    'message'         =>'Notification deleted successfully'
                ], $this->successStatus);
            }
           // $certificate->delete()
        }catch (\Exception $e) {
            return response()->json(['statusCode' => $this->errorStatus, 'message' => $e->getMessage(), 'status' => false], $this->errorStatus);
        }

    }

}
