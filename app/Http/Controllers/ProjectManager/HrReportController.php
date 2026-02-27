<?php
namespace App\Http\Controllers\ProjectManager;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{User,Leaves,OfficeAssets,Documents,DiaryForms,Timesheets,TimesheetDailySummaries};
use Illuminate\Support\Carbon;

class HrReportController extends Controller
{
    public function index(){
        return view('project_manager.report.hr.index');
    }

    public function employeeRegister()
    {
        $employees = User::with('contract')->where('step', 4)->get();
        $totalEmploymentPeriod = 0;
        foreach ($employees as $employee) {
            $startDate = Carbon::parse($employee->start_date);
            $terminationDate = Carbon::parse($employee->termination_date);
            $employmentPeriod = $startDate->diffInMonths($terminationDate);
            $totalEmploymentPeriod += $employmentPeriod;
        }
        $averageEmploymentPeriod = count($employees) > 0 ? ($totalEmploymentPeriod / count($employees)) : 0;
        return view('project_manager.report.hr.employee_register',compact('employees','averageEmploymentPeriod'));
    }

    public function officeAssets(){
        $assets = OfficeAssets::with('officeAssetType')->select('asset_type','status')
        ->selectRaw('COUNT(*) as not_allocated')
        ->selectRaw('SUM(rate) as wasted_cost_per_day')
        ->groupBy('asset_type')
        ->get();
        return view('project_manager.report.hr.officeAssets', ['assets' => $assets]);
    }

    public function leaveRegister(){
        $leaveRecords=Leaves::with('user','assignedTo')->get();
        $chartData = $this->prepareChartData($leaveRecords);
        return view('project_manager.report.hr.leaveRegister', ['leaveRecords' => $leaveRecords,'chartData'=>$chartData]);
    }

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
        return view('project_manager.report.hr.documentRegister',compact('allDocuments','employees','allForms'));
    }

    public function prepareChartData($leaveRecords)
    {
        $labels = [];
        $values = [];
        $labelMapping = [
            '1' => 'Annual Leave',
            '2' => 'Sick Leave',
        ];
        $leaveTypes = ['1', '2']; 
        foreach ($leaveTypes as $leaveType) {
            $count = $leaveRecords->where('leave_type', $leaveType)->count();
            $labels[] = $labelMapping[$leaveType];
            $values[] = $count;
        }
        return [
            'labels' => $labels,
            'values' => $values,
        ];
    }

    public function timesheetRegister(){
        $timesheets = Timesheets::with('user')->get();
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
        return view('project_manager.report.hr.timesheetRegister',compact('allTimesheets','chartData','chartLabels'));
    }
}
