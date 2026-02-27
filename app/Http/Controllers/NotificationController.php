<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\{User,Notifications};
use DB;
use App\Jobs\SendEmail;
use App\Http\Traits\EmailTemplatetTrait;
use Illuminate\Support\Facades\Auth;
use URL;
use Carbon\Carbon;


class NotificationController extends Controller
{

    public function index()
    {
        $id = Auth::user()->id;
        $allNotifications=Notifications::where('send_to',$id)->get();
        return response()->json($allNotifications,200);
    }

    public function markAsRead(){
        $id = Auth::user()->id;
        $data=array('is_read'=>"1");
        $update=Notifications::where('send_to',$id)->update($data);
        if($update){
            $noticationCount=Notifications::where('send_to',$id)->where('is_read','0')->count();
        }else{
            $noticationCount="0";
        }
        return response()->json($noticationCount,200);
    }

    public function clearAllNotifications(){
        $id = Auth::user()->id;
        $delete=Notifications::where('send_to',$id)->delete();
        return response()->json($delete,200);

    }

}
