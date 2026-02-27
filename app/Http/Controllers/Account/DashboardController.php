<?php

namespace App\Http\Controllers\Account;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Models\{Assets,PaymentRules,Supplier,DiaryLabours,DiaryMaterials,DiaryPlants,DiaryStatus,Leaves,Timesheets,Receipts};


class DashboardController extends Controller
{

    public function index(){
        $data['supplier_count']                 = Supplier::where('created_by',Auth::user()->id)->count();
        $data['asset_count']                    = Assets::where('created_by',Auth::user()->id)->count();
        $data['payment_rule_count']             = PaymentRules::where('created_by',Auth::user()->id)->count();
        $data['diary_count']                    = DiaryStatus::where('submitted_by',Auth::user()->id)->count();
        $data['leave_count']        = Leaves::where('assigned_to',Auth::user()->id)->count();
        $data['timesheet_count']    = Timesheets::where('assigned_to',Auth::user()->id)->count();
        $data['receipt_count']      = Receipts::where('assigned_to',Auth::user()->id)->count();
        return view('account.dashboard.dashboard',compact('data'));
    }

    public function logout(){
        Session::flush();
        Auth::logout();
        return redirect('/');
    }
}
