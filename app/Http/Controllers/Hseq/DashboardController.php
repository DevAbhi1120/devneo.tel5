<?php

namespace App\Http\Controllers\Hseq;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Models\{Leaves,Timesheets,Receipts,DiaryLabours,DiaryMaterials,DiaryPlants,Projects};

class DashboardController extends Controller
{

    public function index(){

        $data['leave_count']                    = Leaves::where('assigned_to',Auth::user()->id)->count();
        $data['timesheet_count']                = Timesheets::where('assigned_to',Auth::user()->id)->count();
        $data['receipt_count']                  = Receipts::where('assigned_to',Auth::user()->id)->count();
        $data['my_project_register_count']      = Projects::count();

        return view('hseq.dashboard.dashboard',compact('data'));
    }

    public function logout(){
        Session::flush();
        Auth::logout();
        return redirect('/');
    }
}
