<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Models\{User,Clients,Projects,Timesheets,TimesheetDailySummaries,TimesheetStatus,TimesheetOffice,TimesheetOfficeExtraHours,SubContractors,ProjectSpendMoney,Dockets,Supplier,Assets,Receipts,Leaves,DiaryLabours,ProjectDirectDebits};
use DB;

class DashboardController extends Controller
{

    public function index(){
        $data['user_count']                                 = User::whereNotIn('email', ['admin@gmail.com'])->where('step',4)->count();
        $data['client_count']                               = Clients::count();
        $data['project_count']                              = Projects::count();
        $data['office_weekend_timesheet_count']             = count_weekend_office_timesheet('request_for_approval');
        $data['office_weekend_approval_timesheet_count']    = count_weekend_office_timesheet('approval');
        $data['sub_contractor_count']                       = SubContractors::count();
        $data['docket_count']                               = Dockets::count();
        $data['my_project_register_count']                  = Projects::count();
        $data['supplier_count']                             = Supplier::count();
        $data['asset_count']                                = Assets::count();
        $data['receipt_count']                              = Receipts::count();
        $data['leave_count']                                = Leaves::count();
        $data['diary_count']                                = DiaryLabours::count();
        $data['debit_count']                                =ProjectDirectDebits::count();
        $data['spend_count']                                =ProjectSpendMoney::count();
        return view('admin.dashboard.dashboard',compact('data'));
    }
    public function logout(){
        Session::flush();
        Auth::logout();
        return redirect('/');
    }
}
