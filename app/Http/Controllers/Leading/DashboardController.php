<?php

namespace App\Http\Controllers\Leading;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Models\{User,Leaves,Timesheets,Receipts,DiaryLabours,DiaryMaterials,DiaryPlants,Dockets,SubContractors,Supplier,Assets};

class DashboardController extends Controller
{

    public function index(){
        $data['user_count']                 =User::where('user_created_by',Auth::user()->id)->count();
        $data['leave_count']                = Leaves::where('assigned_to',Auth::user()->id)->count();
        $data['timesheet_count']            = Timesheets::where('assigned_to',Auth::user()->id)->count();
        $data['receipt_count']              = Receipts::where('assigned_to',Auth::user()->id)->count();
        $data['docket_count']               = Dockets::where('created_by',Auth::user()->id)->count();
        $data['sub_contractor_count']       = SubContractors::where('created_by',Auth::user()->id)->count();
        $data['supplier_count']             = Supplier::where('created_by',Auth::user()->id)->count();
        $data['asset_count']                = Assets::where('created_by',Auth::user()->id)->count();
        $data['diary_count']                = DiaryLabours::select('diary_date', 'submitted_by')
                                                        ->where('created_by',Auth::user()->id)
                                                        ->groupBy('diary_date', 'submitted_by')
                                                        ->union(DiaryMaterials::select('diary_date', 'submitted_by')->where('created_by',Auth::user()->id)->groupBy('diary_date', 'submitted_by'))
                                                        ->union(DiaryPlants::select('diary_date', 'submitted_by')->where('created_by',Auth::user()->id)->groupBy('diary_date', 'submitted_by'))
                                                        ->get()->count();
        return view('leading.dashboard.dashboard',compact('data'));
    }

    public function logout(){
        Session::flush();
        Auth::logout();
        return redirect('/');
    }
}
