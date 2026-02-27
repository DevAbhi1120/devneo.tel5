<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

use App\Models\{User,Timesheets,TimesheetDailySummaries,Projects,TimesheetStatus,TimesheetOffice,ProjectRegions};
use Illuminate\Support\Carbon;
use App\Http\Traits\{TimesheetTrait};
use App\Exports\TimesheetExport;
use Maatwebsite\Excel\Facades\Excel;
use DB;

class AdminTimesheetController extends Controller
{
    use TimesheetTrait;
    public function index(Request $request, $id = null){
        $timesheet_count = Timesheets::count();
        return view('admin.timesheet.index',compact('timesheet_count','id'));
    }

    public function getTimesheetDataTable(Request $request, $id = null){
        return $this->AdminDatatbale($request, $id);
    }

    public function exportExcel($id =null)
    {
        return Excel::download(new TimesheetExport($id), 'timesheets.xlsx');
    }

    public function AddTimeSheetAction(Request $request,$id){
        $project_managers   = User::whereHas('roles', function($q){
            $q->whereIn('id', [4,7,8]);
        })->get();
        $projects           = Projects::all();
        $project_codes      = $this->getProjectCodes();
        $timesheet          = Timesheets::with('contract','daily_summary','jobs')->where(['id'=>$id,'assigned_to'=>Auth::user()->id])->first();
        if($timesheet){
            return view('admin.timesheet.action',compact('project_managers','projects','project_codes','timesheet'));
        }else{
            abort(401, "timesheet not found");
        }
    }

    public function InsertTimesheetAction(Request $request,$id){
        $this->validate($request, [
            'approved_date'         => 'required|date',
            'comment'               => 'required',
            'user_signature'        => 'required:mimes:png,jpg,jpeg',
        ]);
        $user_id    =  Auth::user()->id;
        $timesheet  =  Timesheets::where(['id'=>$id,'assigned_to'=>Auth::user()->id])->first();
        if($timesheet){
            if($request->hasFile('user_signature')) {
                $fileName                    = time().'_'.$request->user_signature->getClientOriginalName();
                $path                        = $request->file('user_signature')->store('public/timesheet/media/'.$timesheet->id);
                $signature                   = basename($path);
            }
            $status = 0;
            if(!empty($request->submit)){
                $status     = 1;
                $message    = 'Approved';
            }
            else if(!empty($request->save_draft)){
                $status     = 3;
                $message    = 'Save Draft';
            }
            $data = [
                'tid_id'=> $id,
                'approved_date'=> Carbon::parse($request->approved_date)->format('Y-m-d'),
                'signature'=> $signature,
                'action_by'=> $user_id,
                'status'=> $status ?? 0,
                'comment'=> $request->comment ?? '',
            ];
            TimesheetStatus::create($data);
            $timesheet->update(['status'=>$status]);
            return redirect()->route('admin.timesheet.list.index')->with('success','Timesheet '.$message.' successfully');
        }else{
            return redirect()->route('admin.timesheet.list.index')->with('error','Something went wrong please try again later');
        }
    }

    public function ShowTimeSheet(Request $request,$id){
            $project_managers   = User::whereHas('roles', function($q){
                $q->whereIn('id', [4,7,8]);
            })->get();
            $project_region    = ProjectRegions::where('status', 1)->get()->map->only(['id', 'name']);
            $projects           = Projects::all();
            $project_codes      = $this->getProjectCodes();
            // $timesheet          = Timesheets::with('contract','daily_summary','jobs')->where(['id'=>$id,'assigned_to'=>Auth::user()->id])->first();
            // $timesheet          = Timesheets::with('contract','daily_summary','jobs')->where(['id'=> $id])->first();
            $timesheet          = Timesheets::with('daily_summary','jobs')->find($id);
            $job_ids            = [];
            if(!empty($timesheet->jobs)){
            foreach ($timesheet->jobs as $key => $job) {
                $job        = explode("Job",$job['job_id']);
                $job_ids[]  = $job[0];
            }
        }
        if($timesheet){
            return view('admin.timesheet.show',compact('project_managers','projects','project_codes','timesheet','project_region'));
        }else{
            abort(401, "timesheet not found");
        }
    }

    public function edit($id)
    {
        $user_id            = Auth::user()->id;
        $user               = User::with('contract')->find($user_id);
        $project_region    = ProjectRegions::where('status', 1)->get()->map->only(['id', 'name']);
        $project_managers   = User::whereHas('roles', function($q){
            $q->whereIn('id', [4,7,8]);
        })->get();
        $projects           = Projects::all();
        $project_codes      = $this->getProjectCodes();
        $timesheet          = Timesheets::with('daily_summary','jobs')->find($id);
        $job_ids            = [];
        if(!empty($timesheet->jobs)){
            foreach ($timesheet->jobs as $key => $job) {
                $job        = explode("Job",$job['job_id']);
                $job_ids[]  = $job[0];
            }
        }
        if($timesheet){
            return view('admin.timesheet.edit',compact('user','project_managers','projects','project_codes','timesheet','job_ids','project_region'));
        }else{
            abort(401, "timesheet not found");
        }
    }

    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'assigned_to' => 'required',
        ]);

        $timesheet = Timesheets::with('daily_summary')->find($id);
        if (!$timesheet) {
            return redirect()->back()->with('error', 'Timesheet not found');
        }

        $signature = "";
        $folderPath = 'public/timesheet/media/' . Auth::user()->id;

        if ($request->hasFile('user_signature')) {
            $existingFiles = Storage::files($folderPath);
            foreach ($existingFiles as $file) {
                Storage::delete($file);
            }
            $fileName = time() . '_' . $request->user_signature->getClientOriginalName();
            $path = $request->file('user_signature')->store($folderPath);
            $signature = basename($path);
        }

                 


        $data = [
            'user_id' => Auth::user()->id,
            'assigned_to' => $request->assigned_to,
            'timesheet_date' => Carbon::createFromFormat('d-m-Y', $request->timesheet_date)->format('Y-m-d'),
            'travel_allowance' => $request->travel_allowance ?? 0,
            'lafa_allowance' => $request->lafa_allowance ?? 0,
            'status' => $request->status ?? 0,
        ];

        if (!empty($signature)) {
            $data['user_signature'] = $signature;
        }

        if ($timesheet->status == 2 && $data['status'] == 0) {
            // Delete the existing uploaded file if it exists
            if ($timesheet->uploaded_signature) {
                $oldPath = str_replace('/storage/', 'public/', $timesheet->uploaded_signature);
                if (Storage::exists($oldPath)) {
                    Storage::delete($oldPath);
                }
            }

            // Remove file reference from database
            $timesheet->uploaded_signature = null;
        }

        $timesheet->update($data);

        // Validate first project_code presence
        if (!isset($request->summary[0]['project_code']) || empty($request->summary[0]['project_code'])) {
            return redirect()->back()->with('error', 'Project code is required in the first row.');
        }

        $firstProjectCode = $request->summary[0]['project_code'];

        if (isset($request->summary)) {
            TimesheetDailySummaries::where(['tid' => $timesheet->id])->delete();

            foreach ($request->summary as $key => $row) {
                $dailySummariryData = [
                    'tid' => $timesheet->id,
                    'project_id' => $firstProjectCode,
                    'job_number' => $row['job_number'] ?? '',
                    'rl_hours' => $row['rl_hours'] ?? 0,
                    'project_code' => $firstProjectCode,
                    'sl_hours' => $row['sl_hours'] ?? 0,
                    'al_hours' => $row['al_hours'] ?? 0,
                    'start_time' => $row['start_time'] ?? '00:00',
                    'end_time' => $row['end_time'] ?? '00:00',
                    'break_start_time' => $row['break_start_time'] ?? '00:00',
                    'break_end_time' => $row['break_end_time'] ?? '00:00',
                    'project_region_id' => $row['project_region_id'] ?? '',
                    'unpaid_hours' => $row['unpaid_hours'] ?? 0,
                    'total_hours' => $row['total_hours'] ?? 0,
                ];

                TimesheetDailySummaries::create($dailySummariryData);
            }
        }

        if (isset($request->job_time)) {
            foreach ($request->job_time as $key => $row) {
                $job_id = explode("Job", $row['job_id']);
                JobTimesheets::updateOrCreate(
                    [
                        'tid' => $timesheet->id,
                        'job_id' => $job_id[1] ?? null,
                    ],
                    [
                        'tid' => $timesheet->id,
                        'job_id' => $job_id[1] ?? null,
                        'job_start_date' => $row['job_start_date'] ?? null,
                        'job_start_time' => $row['job_start_time'] ?? null,
                        'job_on_break' => $row['job_on_break'] ?? null,
                        'job_off_break' => $row['job_off_break'] ?? null,
                        'job_finish_time' => $row['job_finish_time'] ?? null,
                    ]
                );
            }
        }

        return redirect()->route('admin.timesheet.list.index')->with('success', 'Timesheet updated successfully');
    }

    // public function update(Request $request,$id)
    // {
    //     $this->validate($request, [
    //         'assigned_to'            => 'required',
    //     ]);
    //     $timesheet          = Timesheets::with('daily_summary')->find($id);
    //     if($timesheet){
    //             $signature = "";
    //             $folderPath = 'public/timesheet/media/' . Auth::user()->id;

    //             if ($request->hasFile('user_signature')) {
    //                 $existingFiles = Storage::files($folderPath);
    //                 foreach ($existingFiles as $file) {
    //                     Storage::delete($file);
    //                 }
    //                 $fileName = time() . '_' . $request->user_signature->getClientOriginalName();
    //                 $path     = $request->file('user_signature')->store($folderPath);
    //                 $signature = basename($path);
    //             }
    //         $data = [
    //             'user_id'           =>  Auth::user()->id,
    //             'assigned_to'       =>  $request->assigned_to,
    //             'timesheet_date'    => Carbon::createFromFormat('d-m-Y', $request->timesheet_date)->format('Y-m-d'),
    //             'travel_allowance'  =>  $request->travel_allowance ?? 0,
    //             'lafa_allowance'    =>  $request->lafa_allowance ?? 0,
    //             'status'            => $request->status ?? 0,
    //         ];
    //         if($signature !="") {
    //             $data['user_signature'] = $signature;
    //         }
    //         $timesheet->update($data);
    //         if($timesheet){
    //             if(isset($request->summary)) {
    //                 TimesheetDailySummaries::where(['tid'=>$timesheet->id])->delete();
    //                 foreach ($request->summary as $key => $row) {
    //                     if ($row['project_code'] !="") {
    //                         $dailySummariryData = [
    //                             'tid'           =>  $timesheet->id,
    //                             'project_id'    =>  $row['project_code'],
    //                             'job_number'    => $row['job_number'],
    //                             'rl_hours'      =>  $row['rl_hours'],
    //                             'project_code'  =>  $row['project_code'],
    //                             'sl_hours'      =>  $row['sl_hours'] ?? 0,
    //                             'al_hours'      =>  $row['al_hours'] ?? 0,
    //                             'start_time'      =>  $row['start_time'] ?? 0,
    //                             'project_region_id'=> $row['project_region_id'] ?? '',
    //                             'end_time'      =>  $row['end_time'] ?? 0,
    //                             // 'break'      =>  $row['break'] ?? 0.5,
    //                             'break_start_time' => $row['break_start_time'] ?? 0,
    //                             'break_end_time'   => $row['break_end_time'] ?? 0,
    //                             'unpaid_hours'  =>  $row['unpaid_hours'] ?? 0,
    //                             'total_hours'   =>  $row['total_hours'],
    //                         ];
    //                         TimesheetDailySummaries::create($dailySummariryData);
    //                     }
    //                 }
    //                 if(isset($request->job_time)) {
    //                     foreach ($request->job_time as $key => $row) {
    //                         $job_id = explode("Job",$row['job_id']);
    //                         JobTimesheets::updateOrCreate(
    //                             [
    //                                 'tid'   =>  $timesheet->id,
    //                                 'job_id'=>  $job_id[1]
    //                             ],
    //                             [
    //                                 'tid'               => $timesheet->id,
    //                                 'job_id'            => $job_id[1],
    //                                 'job_start_date'    => $row['job_start_date'],
    //                                 'job_start_time'    => $row['job_start_time'],
    //                                 'job_on_break'      => $row['job_on_break'],
    //                                 'job_off_break'     => $row['job_off_break'],
    //                                 'job_finish_time'   => $row['job_finish_time'],
    //                             ]
    //                         );
    //                     }
    //                 }
    //                 return redirect()->route('admin.timesheet.list.index')->with('success','Timesheet updated successfully');
    //             }
    //         }
    //     }
    // }

    public function delete(Request $request,$id){
        $timesheet    = Timesheets::with('daily_summary')->find($id);
        if($timesheet){
            $timesheet->daily_summary()->delete();
            $timesheet->delete();
            $response = ['success'=>true,'message'=>'Timesheet deleted successfully'];
        }else{
            $response = ['success'=>false,'message'=>'Oops Something went wrong','project'=>''];
        }
        return $response;
    }

    public function OfficeTimesheet(){
        $timesheet_count = Timesheets::count();
        return view('admin.timesheet.timesheet_office_list',compact('timesheet_count'));
    }

    public function getTimesheetOfficeDataTable(Request $request){
        return $this->ManagerOfficeDatatbale($request);
    }

    public function AddOfficeTimeSheetAction($id){
        $administators    =  User::whereHas('roles', function($q){
            $q->where('id', 1);
        })->get();
        $days               = ['MON','TUES','WED','THURS','FRI','SAT','SUN'];
        $timesheet          = Timesheets::with('contract','daily_summary','user')->where(['user_id'=>$id,'assigned_to'=>Auth::user()->id])->first();
        if($timesheet){
            return view('admin.timesheet.timesheet_office_action',compact('administators','timesheet','days','id'));
        }else{
            abort(401, "timesheet not found");
        }
    }

    public function getOfficeTimeSheetAction(Request $request,$id){
        $start_date = Carbon::parse($request->startDate);
        $end_date   = Carbon::parse($request->endDate);
        $dates      = [];
        for ($date = $start_date; $date->lte($end_date); $date->addDay()) {
            $dates[] = $date->format('d-m-Y');
        }
        $s_date     = $request->startDate;
        $e_date     = $request->endDate;
        $s_date     = strtotime($s_date);
        $s_date     = date('Y-m-d',$s_date);
        $e_date     = strtotime($e_date);
        $e_date     = date('Y-m-d',$e_date);
        $e_date     = date('Y-m-d', strtotime($e_date . ' +1 day'));
        $timesheets = Timesheets::with('contract','daily_summary','user')->where(['user_id'=>$id])->whereBetween('timesheet_date', [$s_date, $e_date])->get();
        if($timesheets->count()){
            $timesheetdata = [];
            foreach($dates as $date){
                $timesheets_found = false;
                foreach($timesheets as $key=>$timesheet){
                    if($timesheet->daily_summary){
                        $created_at = Carbon::parse($timesheet->created_at)->format('d-m-Y');
                        if($date == $created_at){
                            $timesheetdata[$date] = $timesheet->daily_summary;
                            $timesheets_found = true;
                        }
                    }
                }
                if (!$timesheets_found) {
                    $timesheetdata[$date] = '';
                }
            }
            $administators    =  User::whereHas('roles', function($q){
                $q->where('id', 1);
            })->get();
            $days               = ['MON','TUES','WED','THURS','FRI','SAT','SUN'];
            $timesheet          = Timesheets::with('contract','daily_summary','user')->where(['user_id'=>$id,'assigned_to'=>Auth::user()->id])->first();
            $timesheetdata      = json_encode($timesheetdata,true);
            $html               = view('admin.timesheet.timesheet_office_ajax',compact('administators','timesheet','days','id','timesheetdata'))->render();
            $response       = ['success'=>true,'message'=>'Week commencing data get successfully','html'=>$html];
        }else{
            $response       = ['success'=>false,'message'=>'No record found for these dates.','html'=>''];
        }
        return $response;
    }

    public function create(){
        $id                 = Auth::user()->id;
        $user               = User::with('contract')->find($id);
        $project_region    = ProjectRegions::where('status', 1)->get()->map->only(['id', 'name']);
        $only_field_workers = [];
        foreach (User::get() as $key => $user) {
            $role = $user->roles->pluck('name')[0] ?? '';
            if($role == 'Field Staff') {
                $only_field_workers[] = $user; 
            }            
        }
        $project_managers   = User::whereHas('roles', function($q){
            $q->whereIn('id', [4,7,8]);
        })->get();
        $projects           = Projects::all();
        $project_codes      = $this->getProjectCodes();
        return view('admin.timesheet.create',compact('user','project_managers','projects','project_codes', 'only_field_workers','project_region'));
    }

    public function SaveOfficeTimeSheetAction(Request $request,$id){
        $this->validate($request, [
            'week_commencing_date'  => 'required',
            'assigned_to'           => 'required',
            'manager_signature'     => 'required:mimes:png,jpg,jpeg',
        ]);
        $week_commencing_date = $request->week_commencing_date;
        if ($request->filled('week_commencing_date') && strpos($week_commencing_date, ',') !== false) {
            $date                 = explode(",",$week_commencing_date);
            $startDate            = $date[0];
            $endDate              = $date[1];
            $s_date               = Carbon::parse($startDate)->format('Y-m-d');
            $e_date               = Carbon::parse($endDate)->format('Y-m-d');
            $timesheetOffice      = TimesheetOffice::whereBetween('timesheet_date', [$s_date,$e_date])->get();
            $timesheetOfficeCount = $timesheetOffice->count();
            $startDate       = Carbon::parse($startDate);
            $endDate         = Carbon::parse($endDate);
            $dates           = [];
            for ($date = $startDate; $date->lte($endDate); $date->addDay()) {
                $dates[] = $date->format('d-m-Y');
            }
            $i = 0;
            $sum_regular_hour = array_reduce($request->timesheet, function($carry, $item) {
                return $carry + $item['regular_hour'];
            });
            $sum_hour_to_code_hour = array_reduce($request->timesheet, function($carry, $item) {
                $sum = $carry + array_sum($item['hours_to_code']['hc']);
                if(isset($item['hours_to_code']['al']) && !empty($item['hours_to_code']['al'])){
                    $sum  += $item['hours_to_code']['al'];
                }
                if(isset($item['hours_to_code']['sl']) && !empty($item['hours_to_code']['sl'])){
                    $sum  += $item['hours_to_code']['sl'];
                }
                return $sum;
            });
            $sum_unpaid_hours = array_reduce($request->timesheet, function($carry, $item) {
                if ($item['unpaid_hours'] === null) {
                    return $carry;
                }
                return $carry + $item['unpaid_hours'];
            });
            if($request->hasFile('manager_signature')) {
                $fileName                    = time().'_'.$request->manager_signature->getClientOriginalName();
                $path                        = $request->file('manager_signature')->store('public/timesheet/media/office/'.$id);
                $signature                   = basename($path);
            }
            if($request->timesheet){
                $total_weekend_rl_hours = 0;
                foreach ($request->timesheet as $key => $row) {
                    if(empty($row['timesheet_id'])){
                        $timesheet_date  = Carbon::parse($dates[$i])->format('Y-m-d');
                        $assigned_to     = Auth::user()->id;
                        $timesheet_id    = $this->ManagerInsertFieldUserTimesheet($timesheet_date,$id,$assigned_to,$row);
                    }else{
                        $timesheet_id    = $row['timesheet_id'];
                    }
                    $data = [
                        'timesheet_date'             =>  Carbon::parse($dates[$i])->format('Y-m-d'),
                        'assigned_to'                =>  $request['assigned_to'],
                        'user_id'                    =>  $id,
                        'start_time'                 =>  $row['start'],
                        'break_time'                 =>  $row['break'],
                        'finish_time'                =>  $row['finish'],
                        'rl_hours'                   =>  $row['regular_hour'],
                        'unpaid_hours'               =>  $row['unpaid_hours'] ?? 0,
                        'tid'                        =>  $timesheet_id,
                        'total_weekend_rl_hours'     =>  $sum_regular_hour ?? '',
                        'total_weekend_unpaid_hours' =>  $sum_unpaid_hours ?? '',
                        'total_weekend_hours'        =>  $this->CalculatorTimeSheetTotalHours($row),
                        'total_weekend_hour_to_code' =>  $sum_hour_to_code_hour ?? '',
                        'signature'                  =>  $signature ?? '',
                        'status'                     =>  ($request->save_draft == 'SAVE DRAFT') ? 2 : 1,
                        'created_by'                 =>  Auth::user()->id,
                    ];
                    if($timesheetOfficeCount == 7){
                        $office = TimesheetOffice::where('timesheet_date',Carbon::parse($dates[$i])->format('Y-m-d'))->first();
                        $office->update($data);
                        $this->TimeSheetExtraHourToCode($office,$row,'update');
                        $message = 'Timesheet Upload Office updated successfully';
                    }else{
                        $office = TimesheetOffice::where('timesheet_date',Carbon::parse($dates[$i])->format('Y-m-d'))->first();
                        if($office){
                            $office->update($data);
                        }else{
                            $office = TimesheetOffice::create($data);
                        }
                        $this->TimeSheetExtraHourToCode($office,$row,'insert');
                        $message = 'Timesheet Upload Office added successfully';
                    }
                    $i++;
                }
                return redirect()->route('admin.timesheet.list.office.index')->with('success',$message);
            }
        }
    }

    public function getWeekCommencingTimeSheet(Request $request,$id){
        $timesheet                  =   TimesheetOffice::where('user_id',$id)->count();
        $officeSheet_weekend_count  =   TimesheetOffice::selectRaw('MIN(timesheet_date) AS start_date, MAX(timesheet_date) AS end_date')
            ->groupBy(DB::raw('WEEK(timesheet_date, 1)'))->orderBy('start_date')
            ->where(['user_id'=>$id,'created_by'=>Auth::user()->id])->get()->count();
        if($timesheet > 0){
            return view('admin.timesheet.timesheet_office_weekend_list',compact('officeSheet_weekend_count','id'));
        }else{
            abort(401, "timesheet not found");
        }
    }

    public function getTimesheetOfficeWeekendDataTable(Request $request,$id){
        return $this->ManagerOfficeWeekendDatatbale($request,$id);
    }

    public function ViewOfficeTimeSheetWeekend(Request $request,$id,$start,$end){
        $check_weekend_s_date       =  TimesheetOffice::where('timesheet_date',$start)->count();
        $check_weekend_e_date       =  TimesheetOffice::where('timesheet_date',$end)->count();
        $timesheetOffice            =  TimesheetOffice::whereBetween('timesheet_date', [$start,$end])->get()->toArray();
        $administators = User::whereHas('roles', function($q){
            $q->where('id', 1);
        })->get();
        if($timesheetOffice){
           return view('admin.timesheet.timesheet_office_weekend_show',compact('timesheetOffice','administators','id','start','end','check_weekend_s_date','check_weekend_e_date'));
        }else{
            abort(404, "Weekend timesheet not found");
        }
    }

    public function EditOfficeTimeSheetWeekend(Request $request,$id,$start,$end){
        $check_weekend_s_date       =  TimesheetOffice::where('timesheet_date',$start)->count();
        $check_weekend_e_date       =  TimesheetOffice::where('timesheet_date',$end)->count();
        $timesheetOffice            =  TimesheetOffice::whereBetween('timesheet_date', [$start,$end])->get()->toArray();
        $administators =  User::whereHas('roles', function($q){
            $q->where('id', 1);
        })->get();
        if($timesheetOffice){
            $status = $timesheetOffice[0]['status'];
            if($status == 2){
                return view('admin.timesheet.timesheet_office_weekend_edit',compact('timesheetOffice','administators','id','start','end','check_weekend_s_date','check_weekend_e_date'));
            }else{
                return redirect()->route('admin.timesheet.list.office.index')->with('error','This weekend timesheet is already approved.You cannot edit this weekend form');
            }
        }else{
            abort(404, "Weekend timesheet not found");
        }
    }

    public function UpdateOfficeTimeSheetAction(Request $request,$id,$start,$end){
        $this->validate($request, [
            'assigned_to'           => 'required',
            'manager_signature'     => 'mimes:png,jpg,jpeg',
        ]);
        if (!empty($start) && !empty($end)) {
            $startDate            = $start;
            $endDate              = $end;
            $s_date               = Carbon::parse($startDate)->format('Y-m-d');
            $e_date               = Carbon::parse($endDate)->format('Y-m-d');
            $timesheetOffice      = TimesheetOffice::whereBetween('timesheet_date', [$s_date,$e_date])->get();
            $timesheetOfficeCount = $timesheetOffice->count();
            $startDate            = Carbon::parse($startDate);
            $endDate              = Carbon::parse($endDate);
            $dates                = [];
            for ($date = $startDate; $date->lte($endDate); $date->addDay()) {
                $dates[] = $date->format('d-m-Y');
            }
            $i = 0;
            $sum_regular_hour = array_reduce($request->timesheet, function($carry, $item) {
                return $carry + $item['regular_hour'];
            });
            $sum_hour_to_code_hour = array_reduce($request->timesheet, function($carry, $item) {
                $sum = $carry + array_sum($item['hours_to_code']['hc']);
                if(isset($item['hours_to_code']['al']) && !empty($item['hours_to_code']['al'])){
                    $sum  += $item['hours_to_code']['al'];
                }
                if(isset($item['hours_to_code']['sl']) && !empty($item['hours_to_code']['sl'])){
                    $sum  += $item['hours_to_code']['sl'];
                }
                return $sum;
            });
            $sum_unpaid_hours = array_reduce($request->timesheet, function($carry, $item) {
                if ($item['unpaid_hours'] === null) {
                    return $carry;
                }
                return $carry + $item['unpaid_hours'];
            });
            if($request->hasFile('manager_signature')) {
                $fileName                    = time().'_'.$request->manager_signature->getClientOriginalName();
                $path                        = $request->file('manager_signature')->store('public/timesheet/media/office/'.$id);
                $signature                   = basename($path);
            }
            if($request->timesheet){
                $total_weekend_rl_hours = 0;
                foreach ($request->timesheet as $key => $row) {
                    $timesheet_id                         = $row['timesheet_id'];
                    $office                               = TimesheetOffice::where(['tid'=>$timesheet_id])->first();
                    $data = [
                        'timesheet_date'              =>  Carbon::parse($dates[$i])->format('Y-m-d'),
                        'assigned_to'                 =>  $request['assigned_to'],
                        'user_id'                     =>  $id,
                        'start_time'                  =>  $row['start'],
                        'break_time'                  =>  $row['break'],
                        'finish_time'                 =>  $row['finish'],
                        'rl_hours'                    =>  $row['regular_hour'],
                        'unpaid_hours'                => ($row['unpaid_hours'] !== null) ? $row['unpaid_hours'] : 0,
                        'tid'                         =>  $timesheet_id,
                        'total_weekend_rl_hours'      =>  $sum_regular_hour,
                        'total_weekend_unpaid_hours'  =>  $sum_unpaid_hours,
                        'total_weekend_hours'         =>  $this->CalculatorTimeSheetTotalHours($row),
                        'total_weekend_hour_to_code'  =>  $sum_hour_to_code_hour,
                        'signature'                   =>  $signature ?? $office->signature,
                        'status'                      =>  ($request->save_draft == 'SAVE DRAFT') ? 2 : 1,
                        'created_by'                  =>  Auth::user()->id,
                    ];
                    $office = TimesheetOffice::where('timesheet_date',Carbon::parse($dates[$i])->format('Y-m-d'))->first();
                    $office->update($data);
                    $this->TimeSheetExtraHourToCode($office,$row,'update');
                    $message = 'Timesheet Upload Office updated successfully';
                    $i++;
                }
                return redirect()->route('admin.timesheet.office.week.commencing',[$id])->with('success',$message);
            }
        }
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'assigned_to'            => 'required',
            'user_signature'        => 'required:mimes:png,jpg,jpeg,pdf',
        ]);
        if($request->hasFile('user_signature')) {
            $fileName                    = time().'_'.$request->user_signature->getClientOriginalName();
            $path                        = $request->file('user_signature')->store('public/timesheet/media/'.$request->employee_name);
            $signature                   = basename($path);
        }
        $data = [
            'user_id'           =>  $request->employee_name,
            'timesheet_date'    => Carbon::parse($request->timesheet_date)->format('Y-m-d'),
            'assigned_to'       =>  $request->assigned_to,
            'user_signature'   => $signature,
            'travel_allowance'  =>  $request->travel_allowance ?? 0,
            'lafa_allowance'    =>  $request->lafa_allowance ?? 0,
        ];
        $timesheet = Timesheets::create($data);
        if($timesheet){
            // if(isset($request->summary)) {
            //     foreach ($request->summary as $key => $row) {
            //         if (!empty($row['project_code'])) {
            //             $dailySummariryData = [
            //                 'tid'           => $timesheet->id,
            //                 'project_id'    => $row['project_code'],
            //                 'job_number'    => $row['job_number'],
            //                 'rl_hours'      => $row['rl_hours'],
            //                 'project_code'  => $row['project_code'],
            //                 'sl_hours'      => $row['sl_hours'] ?? 0,
            //                 'al_hours'      => $row['al_hours'] ?? 0,
            //                 'start_time'    => $row['start_time'] ?? 0,
            //                 'end_time'      => $row['end_time'] ?? 0,
            //                 // 'break'         => $row['break'] ?? 0,
            //                 'break_start_time' => $row['break_start_time'] ?? 0,
            //                 'break_end_time'   => $row['break_end_time'] ?? 0,
            //                 'project_region_id'=> $row['project_region_id'] ?? '',
            //                 'unpaid_hours'  => $row['unpaid_hours'] ?? 0,
            //                 'total_hours'   => $row['total_hours'],
            //             ];
            //             TimesheetDailySummaries::create($dailySummariryData);
            //         }
            //     }
            //     return redirect()->route('admin.timesheet.list.index')
            //     ->with('success','Timesheet added successfully');
            // }
            if (isset($request->summary)) {
                $firstProjectCode = $request->summary[0]['project_code'] ?? null;

                foreach ($request->summary as $key => $row) {
                    // Use first row's project code if not set or clone rows are submitted without it
                    $projectCode = $firstProjectCode;

                    $dailySummariryData = [
                        'tid'               => $timesheet->id,
                        'project_id'        => $projectCode,
                        'job_number'        => $row['job_number'],
                        'rl_hours'          => $row['rl_hours'],
                        'project_code'      => $projectCode,
                        'sl_hours'          => $row['sl_hours'] ?? 0,
                        'al_hours'          => $row['al_hours'] ?? 0,
                        'start_time'        => $row['start_time'] ?? 0,
                        'end_time'          => $row['end_time'] ?? 0,
                        'break_start_time'  => $row['break_start_time'] ?? 0,
                        'break_end_time'    => $row['break_end_time'] ?? 0,
                        'project_region_id' => $row['project_region_id'] ?? '',
                        'unpaid_hours'      => $row['unpaid_hours'] ?? 0,
                        'total_hours'       => $row['total_hours'],
                    ];

                    TimesheetDailySummaries::create($dailySummariryData);
                }

                return redirect()->route('admin.timesheet.list.index')
                    ->with('success', 'Timesheet added successfully');
            }
        }
    }
}