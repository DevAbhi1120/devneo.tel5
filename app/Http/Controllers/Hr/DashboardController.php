<?php



namespace App\Http\Controllers\Hr;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Hash;

use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\Session;

use App\Models\{User,Leaves,Timesheets,Receipts,DiaryLabours,DiaryMaterials,DiaryPlants,OfficeAssets,ContractAdjustment,DisciplinaryNotice,CompanyInduction};



class DashboardController extends Controller

{

   

    public function index(){

  
        $data['users_count']        = User::count();
        $data['office_asset_count']        = OfficeAssets::count();
        $data['leave_count']        = Leaves::where('assigned_to',Auth::user()->id)->count();

        $data['timesheet_count']    = Timesheets::where('assigned_to',Auth::user()->id)->count();

        $data['receipt_count']      = Receipts::where('assigned_to',Auth::user()->id)->count();

        return view('hr.dashboard.dashboard',compact('data'));

    }

    

    public function logout(){

        Session::flush();

        Auth::logout();

        return redirect('/');

    }

    public function newFormDashboard(){
        $data['contract_count']        = ContractAdjustment::count();
        $data['notice_count']        = DisciplinaryNotice::count();
        $data['induction_count']        = CompanyInduction::count();
        
        return view('hr.new_form.dashboard',compact('data'));
    }

}

