<?php
namespace App\Http\Controllers\Hr;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Models\{User,Projects,UserContracts,LeavesCertificates,Leaves,LeavesStatus,OfficeAssets,Documents,DiaryForms,Timesheets,TimesheetDailySummaries};

use App\Http\Traits\LeaveTrait;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use DateTime;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LeaveExport;
use Illuminate\Support\Facades\DB;
class ReportController extends Controller
{

    #@=== Dashboard ===@#
    public function index(){
        return view('hr.report.index');
    }

    #@==== Employee register ====@#
    public function employeeRegister(){
        // $users = User::with('timeSheetCount','projects')->has('contract')->whereNotIn('email', ['admin@gmail.com'])->where('step',4)->latest()->take(5)->get();
        // foreach($users as $user){
        //     $projectNames = $user->projects->pluck('project_name')->implode(', ');
        //     $user->project_names = $projectNames;
        // }


        $employees = User::with('contract')->where('step', 4)->get();
        $totalEmploymentPeriod = 0;

        foreach ($employees as $employee) {
            $startDate = Carbon::parse($employee->start_date);
            $terminationDate = Carbon::parse($employee->termination_date);
            $employmentPeriod = $startDate->diffInMonths($terminationDate);
            $totalEmploymentPeriod += $employmentPeriod;
            //$employee->salary_increase=$employee->
        }
        $averageEmploymentPeriod = count($employees) > 0 ? ($totalEmploymentPeriod / count($employees)) : 0;



        return view('hr.report.employee_register',compact('employees','averageEmploymentPeriod'));
    }

    #@==== Office Asset assignment register Report ====@#
    public function officeAssets(){
        $assets = OfficeAssets::with('officeAssetType')->select('asset_type','status')
        ->selectRaw('COUNT(*) as not_allocated')
        ->selectRaw('SUM(rate) as wasted_cost_per_day')
        ->groupBy('asset_type')
        ->get();


        // echo "<pre>";
        // print_r($assets);die;
        return view('hr.report.officeAssets', ['assets' => $assets]);
    }

    #@==== Leave Register Report ====@#
    public function leaveRegister(){
        $leaveRecords=Leaves::with('user','assignedTo')->get();
        $chartData = $this->prepareChartData($leaveRecords);
        return view('hr.report.leaveRegister', ['leaveRecords' => $leaveRecords,'chartData'=>$chartData]);
    }

    #@===== Document Register Report ====@#
    public function documentRegister(Request $request){
        $documents=Documents::with('user');
        if ($request->has('employee_name') && $request->input('employee_name') !== null) {
            $documents->where('user_id', $request->input('employee_name'));
        }
        $allDocuments=$documents->get();

        $forms=DiaryForms::with('user','formType');
        if ($request->has('employee_name') && $request->input('employee_name') !== null) {
            $forms->where('created_by', $request->input('employee_name'));
        }
        $allForms=$forms->get();
        $employees=User::where('id','!=','1')->get();
        return view('hr.report.documentRegister',compact('allDocuments','employees','allForms'));
    }

    public function prepareChartData($leaveRecords)
    {
        // Initialize arrays to store chart labels and values
        $labels = [];
        $values = [];

        // Define label mapping
        $labelMapping = [
            '1' => 'Annual Leave',
            '2' => 'Sick Leave',
        ];

        // Iterate through leave types and count records
        $leaveTypes = ['1', '2']; // Leave type IDs
        foreach ($leaveTypes as $leaveType) {
            $count = $leaveRecords->where('leave_type', $leaveType)->count();
            $labels[] = $labelMapping[$leaveType]; // Map leave type ID to label
            $values[] = $count;
        }

        // Return chart data
        return [
            'labels' => $labels,
            'values' => $values,
        ];
    }


    #@==== Timesheet Register ====@#
    public function timesheetRegister(){
        $timesheets = Timesheets::with('user')->get();

        // Calculate average from TimesheetDailySummaries
        $allTimesheets = $timesheets->map(function ($timesheet) {
            $timesheet->rl_hours = TimesheetDailySummaries::where('tid', $timesheet->id)
                ->avg('rl_hours');
            $timesheet->sl_hours = TimesheetDailySummaries::where('tid', $timesheet->id)
                ->avg('sl_hours');
            $timesheet->al_hours = TimesheetDailySummaries::where('tid', $timesheet->id)
                ->avg('al_hours');
            $timesheet->unpaid_hours = TimesheetDailySummaries::where('tid', $timesheet->id)
                ->avg('unpaid_hours');
            return $timesheet;
        });
        $chartLabels = ['Regular Leave hours', 'Sick Leave hours', 'Annual Leave Hours', 'Unpaid Leave Hours'];
        $chartData = [
            $allTimesheets->pluck('rl_hours')->toArray(),
            $allTimesheets->pluck('sl_hours')->toArray(),
            $allTimesheets->pluck('al_hours')->toArray(),
            $allTimesheets->pluck('unpaid_hours')->toArray() // Add unpaid hours to chart data
        ];
        // echo "<pre>";
        // print_r($chartData);die;
        return view('hr.report.timesheetRegister',compact('allTimesheets','chartData','chartLabels'));
    }





}
