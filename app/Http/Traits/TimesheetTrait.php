<?php

namespace App\Http\Traits;
use DB;
use Illuminate\Support\Carbon;
use Carbon\CarbonInterval;
use Illuminate\Support\Facades\Auth;
use App\Models\{Projects,Timesheets,TimesheetDailySummaries,User,TimesheetOfficeExtraHours,TimesheetOffice,JobTimesheets,UserContracts};

trait TimesheetTrait {
    public function getProjectCodes(){
        $projects = Projects::all();
        $code = [];
        if($projects){
            foreach ($projects as $key => $project) {
                $code[] = ['project_id'=>$project->id,'code'=>$project->project_number];
            }
        }
        return $code;
    }

    public function datatbale($request){
        $columns = [
            0 => 'timesheet_submitted',
            1 => 'employer_name',
            2 => 'timesheet_date',
            3 => 'assigned_to',
            4 => 'status',
            5 => 'comments',
            6 => 'action',
            7 => 'id',
        ];
        $totalData = Timesheets::count();
        $totalFiltered = $totalData; 
        $limit = $request->input('length');
        $start = $request->input('start');
        $order = 'id';
        $dir = $request->input('order.0.dir');
        // $timesheet = Timesheets::with('contract', 'daily_summary', 'details', 'user')->where('user_id', Auth::user()->id);
        $timesheet = Timesheets::select('timesheets.*', 
        'timesheet_daily_summaries.tid', 
        'timesheet_daily_summaries.project_id', 
        'projects.project_number')  
        ->leftJoin('timesheet_daily_summaries', 'timesheets.id', '=', 'timesheet_daily_summaries.tid')
        ->leftJoin('projects', 'timesheet_daily_summaries.project_id', '=', 'projects.id')
        ->with('contract', 'daily_summary', 'details', 'user')
        ->where('timesheets.user_id', Auth::user()->id);
        if (!empty($request->input('columns.0.search.value'))) {
            $search = $request->input('columns.0.search.value');

            $dates = explode(' to ', $search);

            try {
                if (count($dates) === 2) {
                    $startDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($dates[0]))->startOfDay();
                    $endDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($dates[1]))->endOfDay();
                } else {
                    $startDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($search))->startOfDay();
                    $endDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($search))->endOfDay();
                }
                \Log::debug('Start: ' . $startDate . ' | End: ' . $endDate);

                $timesheet = $timesheet->whereBetween('timesheets.created_at', [$startDate, $endDate]);
            } catch (\Exception $e) {
                \Log::error('Date filter error: ' . $e->getMessage());
            }
        }
        if(!empty($request->input('columns.1.search.value'))){  
            $search          =   $request->input('columns.1.search.value');
            if(!empty($search)){
                $timesheet->whereHas('contract', function($q) use($search){
                    $q->where('employment_name','LIKE','%'.$search.'%');
                });
            }
        }
        if (!empty($request->input('columns.2.search.value'))) {
            $search = $request->input('columns.2.search.value');
            $dates = explode(' to ', $search);
            if (count($dates) == 2) {
                $startDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($dates[0]))->startOfDay();
                $endDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($dates[1]))->endOfDay();
                $timesheet = $timesheet->whereBetween('timesheets.timesheet_date', [$startDate, $endDate]);
            }
        }

        if (!empty($request->input('columns.5.search.value'))) {
            $search = $request->input('columns.5.search.value');
            if (!empty($search)) {
                $timesheet->where('projects.project_number', 'LIKE', '%' . $search . '%');
            }
        }

        $search = $request->input('columns.3.search.value');
        if (isset($search) && $search !== '') {
            if ($search == 6) {
                $search = 0;
            }
            $timesheet = $timesheet->where('timesheets.status', $search);
        }

        if (!empty($request->input('search.value'))) {
            $search = $request->input('search.value');
            $timesheet->where(function ($query) use ($search) {
                $query->whereRaw("DATE_FORMAT(timesheets.created_at, '%d-%m-%Y') LIKE ?", ["%{$search}%"])
                    ->orWhereRaw("DATE_FORMAT(timesheets.timesheet_date, '%d-%m-%Y') LIKE ?", ["%{$search}%"])
                    ->orWhere('projects.project_number', 'LIKE', "%{$search}%")
                    ->orWhereHas('employees', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");
                    })
                    ->orWhereHas('user', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");
                    })
                    ->orWhere('timesheets.status', 'LIKE', "%{$search}%")
                    ->orWhere('timesheets.reject_reason', 'LIKE', "%{$search}%");
            });
        }

        $totalFiltered = $timesheet->count();
        $timesheet = $timesheet->offset($start)
            ->limit($limit)
            ->orderBy($order, $dir)
            ->groupBy('timesheet_daily_summaries.tid')
            ->get();
        $data = array();
        if (!empty($timesheet)) {
            foreach ($timesheet as $row) {
                $edit = route('timesheet.user.edit', $row->id);
                $delete = route('timesheet.user.delete', $row->id);
                $url = route('timesheet.list.index');
                $show = route('timesheet.user.show', $row->id);
                $editBtn = "<a href='{$edit}' data-toggle='tooltip' title='Edit Timesheet'><i class='fa fa-pencil'></i></a>";
                $showBtn = "<a href='{$show}' data-toggle='tooltip' title='View Timesheet'><i class='fa-solid fa-eye'></i></a>";
                $delBtn = "<a href='javascript:void(0)' class='delete-timesheet' data-action='{$delete}' data-url='{$url}' data-toggle='tooltip' title='Delete Timesheet'><i class='fa fa-trash'></i></a>";
                $action = match ((int)$row->payment_status) {
                    0 => $editBtn . $showBtn . $delBtn,
                    2 => $editBtn . $showBtn,
                    1 => $showBtn,
                    default => '',
                };
                $user = User::with('contract')->find($row->user_id);
                $created_at = \Carbon\Carbon::parse($row->created_at)->format('d-m-Y');
                $date = \Carbon\Carbon::parse($row->timesheet_date)->format('d-m-Y');
                $statusLabel = match ((int)$row->status) {
                    0 => '<span class="pending">PENDING</span>',
                    1 => '<span class="approved">APPROVED</span>',
                    2 => '<span class="rejected">REJECTED</span>',
                    default => '',
                };
                $isPaid = $row->payment_status == 1;
                $checked = $isPaid ? 'checked' : '';
                $disabled = $isPaid ? 'disabled' : '';
                $labelText = $isPaid ? 'Paid' : 'Unpaid';
                $toggle = "<label class='switch'>
                        <input type='checkbox' class='payment-toggle' {$checked} {$disabled}>
                        <span class='slider round'>{$labelText}</span>
                    </label>";
                $nestedData = [
                    'timesheet_submitted' => $created_at,
                    'employer_name'       => $user->name ?? '',
                    'timesheet_date'      => $date,
                    'comments'            => $row->reject_reason ?? '',
                    'status'              => $statusLabel,
                    'project_number'      => $row->project_number,
                    'assigned_to'         => $row->user ? $row->user->name : '',
                    'payment_status'      => $toggle,
                    'action'              => $action,
                ];
                $data[] = $nestedData;
            }
        }
        $json_data = array(
            "draw" => intval($request->input('draw')),  
            "recordsTotal" => intval($totalData),  
            "recordsFiltered" => intval($totalFiltered), 
            "data" => $data   
        );
        return json_encode($json_data, true); 
    }

    public static function getDailySummary($tid,$project_id){
        $dailysummary = TimesheetDailySummaries::where(['tid'=>$tid,'project_id'=>$project_id])->first();
        if($dailysummary){
            return $dailysummary;
        } else {
            return '';
        }
    }

    public function AdminDatatbale($request, $id = null){
        $columns = [
            0 => 'timesheet_submitted',
            1 => 'employer_name',
            2 => 'timesheet_date',
            3 => 'status',
            4 => 'assigned_to',
            5 => 'comments',
            6 => 'action',
            7 => 'id',
        ];
        $totalData = Timesheets::with('contract', 'daily_summary', 'details', 'user')->count();
        $totalFiltered = $totalData;
        $limit = $request->input('length');
        $start = $request->input('start');
        $order = 'id';
        $dir = $request->input('order.0.dir');
        $user = Auth::user();
        $userRole = checkUserRole();
        $users = User::whereHas('roles', function ($q) use ($userRole) {
            $q->whereIn('id', $userRole);
        })->get();
        $roleIds = $users->flatMap(fn($user) => $user->roles->pluck('id'))->unique()->toArray();
        $assignToTimeSheet = Timesheets::where('assigned_to', '=', Auth::user()->id);
        $timesheet = Timesheets::select('timesheets.*', 'timesheet_daily_summaries.tid', 'timesheet_daily_summaries.project_id', 'projects.project_number')
            ->leftJoin('timesheet_daily_summaries', 'timesheets.id', '=', 'timesheet_daily_summaries.tid')
            ->leftJoin('projects', 'timesheet_daily_summaries.project_id', '=', 'projects.id')
            ->with('contract', 'daily_summary', 'details', 'user');
        if (!empty($id)) {
            $timesheet = $timesheet
                ->where('timesheet_daily_summaries.project_id', $id)
                ->where('timesheets.payment_status', 1);
        }
        if (!empty($request->input('columns.0.search.value'))) {
            $search = $request->input('columns.0.search.value');
            $dates = explode(' to ', $search);
            try {
                if (count($dates) === 2) {
                    $startDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($dates[0]))->startOfDay();
                    $endDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($dates[1]))->endOfDay();
                } else {
                    $startDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($search))->startOfDay();
                    $endDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($search))->endOfDay();
                }
                $timesheet = $timesheet->whereBetween('timesheets.created_at', [$startDate, $endDate]);
            } catch (\Exception $e) {
                \Log::error('Date filter error: ' . $e->getMessage());
            }
        }
        if (!empty($request->input('columns.1.search.value'))) {
            $search = $request->input('columns.1.search.value');
            $timesheet->whereHas('contract', function ($q) use ($search) {
                $q->where('employment_name', 'LIKE', '%' . $search . '%');
            });
        }
        if (!empty($request->input('columns.2.search.value'))) {
            $search = $request->input('columns.2.search.value');
            $dates = explode(' to ', $search);
            if (count($dates) == 2) {
                $startDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($dates[0]))->startOfDay();
                $endDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($dates[1]))->endOfDay();
                $timesheet = $timesheet->whereBetween('timesheets.timesheet_date', [$startDate, $endDate]);
            }
        }
        if (!empty($request->input('columns.5.search.value'))) {
            $search = $request->input('columns.5.search.value');
            $timesheet->where('projects.project_number', 'LIKE', '%' . $search . '%');
        }
        $search = $request->input('columns.3.search.value');
        if (isset($search) && $search !== '') {
            if ($search == 6) {
                $search = 0; 
            }
            $timesheet = $timesheet->where('timesheets.status', $search);
        }

        if (!empty($request->input('search.value'))) {
            $search = $request->input('search.value');
            $timesheet->where(function ($query) use ($search) {
                $query->whereRaw("DATE_FORMAT(timesheets.created_at, '%d-%m-%Y') LIKE ?", ["%{$search}%"])
                    ->orWhereRaw("DATE_FORMAT(timesheets.timesheet_date, '%d-%m-%Y') LIKE ?", ["%{$search}%"])
                    ->orWhere('projects.project_number', 'LIKE', "%{$search}%")
                    ->orWhereHas('employees', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");
                    })
                    ->orWhereHas('user', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");
                    })
                    ->orWhere('timesheets.status', 'LIKE', "%{$search}%")
                    ->orWhere('timesheets.reject_reason', 'LIKE', "%{$search}%");
            });
        }
        
        $totalFiltered = $timesheet->count();
        $timesheet = $timesheet
            ->offset($start)
            ->limit($limit)
            ->orderBy($order, $dir)
            ->groupBy('timesheet_daily_summaries.tid')
            ->get();
        $data = [];
        if (!empty($timesheet)) {
            foreach ($timesheet as $row) {
                $edit = route('admin.timesheet.user.edit', $row->id);
                $delete = route('admin.timesheet.user.delete', $row->id);
                $url = route('timesheet.list.index');
                $show = route('admin.timesheet.user.show', $row->id);
                $editBtn = "<a href='{$edit}' data-toggle='tooltip' title='Edit Timesheet'><i class='fa fa-pencil'></i></a>";
                $showBtn = "<a href='{$show}' data-toggle='tooltip' title='View Timesheet'><i class='fa-solid fa-eye'></i></a>";
                $delBtn = "<a href='javascript:void(0)' class='delete-timesheet' data-action='{$delete}' data-url='{$url}' data-toggle='tooltip' title='Delete Timesheet'><i class='fa fa-trash'></i></a>";
                $action = match ((int)$row->status) {
                    0 => $editBtn . $showBtn . $delBtn,
                    2 => $editBtn .$showBtn,
                    1 => $showBtn,
                    default => '',
                };
                $user = User::with('contract')->find($row->user_id);
                $created_at = \Carbon\Carbon::parse($row->created_at)->format('d-m-Y');
                $date = \Carbon\Carbon::parse($row->timesheet_date)->format('d-m-Y');
                $statusLabel = match ((int)$row->status) {
                    0 => '<span class="pending">PENDING</span>',
                    1 => '<span class="approved">APPROVED</span>',
                    2 => '<span class="rejected">REJECTED</span>',
                    default => '',
                };
                $isPaid = $row->payment_status == 1;
                $checked = $isPaid ? 'checked' : '';
                $disabled = $isPaid ? 'disabled' : '';
                $labelText = $isPaid ? 'Paid' : 'Unpaid';
                $toggle =  "<label class='switch'>
                    <input type='checkbox' class='payment-toggle' {$checked} {$disabled}>
                    <span class='slider round'>{$labelText}</span>
                </label>";
                $nestedData = [
                    'timesheet_submitted' => $created_at,
                    'employer_name'       => $user->name ?? '',
                    'timesheet_date'      => $date,
                    'comments'            => $row->reject_reason ?? '',
                    'status'              => $statusLabel,
                    'project_number'      => $row->project_number,
                    'assigned_to'         => $row->user ? $row->user->name : '',
                    'payment_status'      => $toggle,
                    'action'              => $action,
                ];
                $data[] = $nestedData;
            }
        }
        $json_data = [
            "draw"            => intval($request->input('draw')),
            "recordsTotal"    => intval($totalData),
            "recordsFiltered" => intval($totalFiltered),
            "data"            => $data,
        ];
        return response()->json($json_data);
    }
    
    public function ManagerDatatbale($request){
        $columns = [
            0 =>'timesheet_submitted', 
            1 =>'employer_name', 
            2 =>'timesheet_date', 
            3 =>'status', 
            4 =>'assigned_to', 
            5 =>'comments', 
            6 =>'action', 
        ];
        $totalData = Timesheets::count();
        $limit     = $request->input('length');
        $start     = $request->input('start');
        $order     = 'id';
        $dir       = $request->input('order.0.dir');
        $user = Auth::user();
        $userRole = checkUserRole();
        $users = User::whereHas('roles', function($q) use ($userRole){
            $q->whereIn('id', $userRole);
        })->get();
        $roleIds = $users->flatMap(fn($user) => $user->roles->pluck('id'))->unique()->toArray();
        $assignToTimeSheet = Timesheets::where('assigned_to', '=', $user->id);
        if (!empty($roleIds) && isset($user->roles[0]) && in_array($user->roles[0]->id, $roleIds) || ($assignToTimeSheet->count() > 0)) {
            $timesheet = Timesheets::where('assigned_to', '=', $user->id)
                ->select('timesheets.*', 'timesheet_daily_summaries.tid', 'timesheet_daily_summaries.project_id', 'projects.project_number')
                ->leftJoin('timesheet_daily_summaries', 'timesheets.id', '=', 'timesheet_daily_summaries.tid')
                ->leftJoin('projects', 'timesheet_daily_summaries.project_id', '=', 'projects.id')
                ->with('contract','daily_summary','details','user');
        } else {
            $timesheet = Timesheets::where('assigned_to', '=', $user->id)
                ->select('timesheets.*', 'timesheet_daily_summaries.tid', 'timesheet_daily_summaries.project_id', 'projects.project_number')
                ->leftJoin('timesheet_daily_summaries', 'timesheets.id', '=', 'timesheet_daily_summaries.tid')
                ->leftJoin('projects', 'timesheet_daily_summaries.project_id', '=', 'projects.id')
                ->with('contract','daily_summary','details','user');
        }
        if (!empty($request->input('columns.0.search.value'))) {
            $search = $request->input('columns.0.search.value');
            $dates = explode(' to ', $search);
            try {
                if (count($dates) === 2) {
                    $startDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($dates[0]))->startOfDay();
                    $endDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($dates[1]))->endOfDay();
                } else {
                    $startDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($search))->startOfDay();
                    $endDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($search))->endOfDay();
                }
                $timesheet->whereBetween('timesheets.created_at', [$startDate, $endDate]);
            } catch (\Exception $e) {
                \Log::error('Date filter error: ' . $e->getMessage());
            }
        }
        if (!empty($request->input('columns.1.search.value'))) {  
            $search = $request->input('columns.1.search.value');
            $timesheet->whereHas('contract', function($q) use($search){
                $q->where('employment_name','LIKE','%'.$search.'%');
            });
        }
        if (!empty($request->input('columns.2.search.value'))) {
            $search = $request->input('columns.2.search.value');
            $dates = explode(' to ', $search);
            if (count($dates) == 2) {
                $startDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($dates[0]))->startOfDay();
                $endDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($dates[1]))->endOfDay();
                $timesheet->whereBetween('timesheets.timesheet_date', [$startDate, $endDate]);
            }
        }
        if (!empty($request->input('columns.5.search.value'))) {
            $search = $request->input('columns.5.search.value');
            $timesheet->where('projects.project_number', 'LIKE', '%' . $search . '%');
        }
        $searchStatus = $request->input('columns.3.search.value');
        if ($searchStatus !== null && $searchStatus !== '') {  
            if ($searchStatus == 6) {
                $searchStatus = 0;
            }
            $timesheet->where('timesheets.status', $searchStatus);
        }
        if (!empty($request->input('search.value'))) {
            $search = $request->input('search.value');
            $timesheet->where(function ($query) use ($search) {
                $query->whereRaw("DATE_FORMAT(timesheets.created_at, '%d-%m-%Y') LIKE ?", ["%{$search}%"])
                    ->orWhereRaw("DATE_FORMAT(timesheets.timesheet_date, '%d-%m-%Y') LIKE ?", ["%{$search}%"])
                    ->orWhere('projects.project_number', 'LIKE', "%{$search}%")
                    ->orWhereHas('employees', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");
                    })
                    ->orWhereHas('user', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");
                    })
                    ->orWhere('timesheets.status', 'LIKE', "%{$search}%")
                    ->orWhere('timesheets.reject_reason', 'LIKE', "%{$search}%");
            });
        }
        $totalFiltered = $timesheet->count();
        $timesheet = $timesheet->offset($start)
            ->limit($limit)
            ->orderBy($order, $dir)
            ->groupBy('timesheet_daily_summaries.tid')
            ->get();
        $data = [];
        foreach ($timesheet as $row) {
            $edit = route('manager.timesheet.user.edit', $row->id);
            $delete = route('manager.timesheet.user.delete', $row->id);
            $url = route('timesheet.list.index');
            $show = route('manager.timesheet.user.show', $row->id);
            $showBtn = "<a href='{$show}' data-toggle='tooltip' title='Timesheet View'> <i class='fa-solid fa-eye'></i></a>";
            $editBtn = "<a href='{$edit}' data-toggle='tooltip' title='Edit Timesheet'> <i class='fa fa-pencil'></i></a>";
            $delBtn = "<a href='javascript:void(0)' class='delete-timesheet' data-action='{$delete}' data-url='{$url}' title='Delete Timesheet'> <i class='fa fa-trash'></i></a>";
            if ($row->status == 0) {
                $action = $editBtn . $showBtn . $delBtn;
            } elseif ($row->status == 2) {
                $action = $editBtn . $showBtn;
            } elseif ($row->status == 1) {
                $action = $showBtn;
            } else {
                $action = '';
            }
            $created_at = \Carbon\Carbon::parse($row->created_at)->format('d-m-Y');
            $date = \Carbon\Carbon::parse($row->timesheet_date)->format('d-m-Y');
            if ($row->status == 0) {
                $status = '<span class="pending">PENDING</span>';
            } elseif ($row->status == 1) {
                $status = '<span class="approved">APPROVED</span>';
            } elseif ($row->status == 2) {
                $status = '<span class="rejected">REJECTED</span>';
            } else {
                $status = '';
            }
            $data[] = [
                'timesheet_submitted' => $created_at,
                'employer_name' => $row->user->name ?? '',
                'timesheet_date' => $date,
                'comments' => $row->reject_reason ?? '',
                'status' => $status,
                'project_number' => $row->project_number,
                'assigned_to' => $row->user->name ?? '',
                'action' => $action,
            ];
        }
        return json_encode([
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($totalData),
            "recordsFiltered" => intval($totalFiltered),
            "data" => $data
        ], true);
    }

    public function ProjectManagerDatatbale($request){
        $columns  =   array( 
            0 =>'timesheet_submitted', 
            1 =>'employer_name', 
            2 =>'timesheet_date', 
            3 =>'status', 
            4 =>'assigned_to', 
            5 =>'comments', 
            6 =>'action', 
        );
        $totalData      = Timesheets::with('contract','daily_summary','details','user')->count();
        $totalFiltered  = $totalData; 
        $limit            = $request->input('length');
        $start            = $request->input('start');
        $order            = 'id';
        $dir              = $request->input('order.0.dir');
        $user  = Auth::user();
        $userRole = checkUserRole();
        $users = User::whereHas('roles', function($q) use ($userRole){
            $q->whereIn('id', $userRole);
        })->get();
        $roleIds = $users
            ->flatMap(function ($user) {
                return $user->roles->pluck('id');
            })
            ->unique()
            ->toArray();
        $assignToTimeSheet = Timesheets::where('assigned_to', '=', Auth::user()->id);
        if(!empty($roleIds) && isset($user->roles[0]) && in_array($user->roles[0]->id, $roleIds) || isset($assignToTimeSheet) && $assignToTimeSheet->count() > 0){
            $timesheet      = Timesheets::where('assigned_to', '=', Auth::user()->id)->select('timesheets.*', 
            'timesheet_daily_summaries.tid', 
            'timesheet_daily_summaries.project_id', 
            'projects.project_number')  
            ->leftJoin('timesheet_daily_summaries', 'timesheets.id', '=', 'timesheet_daily_summaries.tid')
            ->leftJoin('projects', 'timesheet_daily_summaries.project_id', '=', 'projects.id')
            ->with('contract','daily_summary','details','user'); //Rakesh
        } else {
            $timesheet      = Timesheets::where('assigned_to', '=', Auth::user()->id)->select('timesheets.*', 
            'timesheet_daily_summaries.tid', 
            'timesheet_daily_summaries.project_id', 
            'projects.project_number') 
            ->leftJoin('timesheet_daily_summaries', 'timesheets.id', '=', 'timesheet_daily_summaries.tid')
            ->leftJoin('projects', 'timesheet_daily_summaries.project_id', '=', 'projects.id')
            ->with('contract','daily_summary','details','user'); //Rakesh
        }
        if (!empty($request->input('columns.0.search.value'))) {
            $search = $request->input('columns.0.search.value');
            $dates = explode(' to ', $search);
            try {
                if (count($dates) === 2) {
                    $startDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($dates[0]))->startOfDay();
                    $endDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($dates[1]))->endOfDay();
                } else {
                    $startDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($search))->startOfDay();
                    $endDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($search))->endOfDay();
                }
                \Log::debug('Start: ' . $startDate . ' | End: ' . $endDate);
                $timesheet = $timesheet->whereBetween('timesheets.created_at', [$startDate, $endDate]);
            } catch (\Exception $e) {
                \Log::error('Date filter error: ' . $e->getMessage());
            }
        }

        if(!empty($request->input('columns.1.search.value'))){  
            $search          =   $request->input('columns.1.search.value');
            if(!empty($search)){
                $timesheet->whereHas('contract', function($q) use($search){
                    $q->where('employment_name','LIKE','%'.$search.'%');
                });
            }
        }
        if (!empty($request->input('columns.2.search.value'))) {
            $search = $request->input('columns.2.search.value');
            $dates = explode(' to ', $search);
            if (count($dates) == 2) {
                $startDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($dates[0]))->startOfDay();
                $endDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($dates[1]))->endOfDay();
                $timesheet = $timesheet->whereBetween('timesheets.timesheet_date', [$startDate, $endDate]);
            }
        }

        if (!empty($request->input('columns.5.search.value'))) {
            $search = $request->input('columns.5.search.value');
            if (!empty($search)) {
                $timesheet->where('projects.project_number', 'LIKE', '%' . $search . '%');
            }
        }

        $search = $request->input('columns.3.search.value');
        if (isset($search) && $search !== '') {
            if ($search == 6) {
                $search = 0;
            }
            $timesheet = $timesheet->where('timesheets.status', $search);
        }
        if (!empty($request->input('search.value'))) {
            $search = $request->input('search.value');
            $timesheet->where(function ($query) use ($search) {
                $query->whereRaw("DATE_FORMAT(timesheets.created_at, '%d-%m-%Y') LIKE ?", ["%{$search}%"])
                    ->orWhereRaw("DATE_FORMAT(timesheets.timesheet_date, '%d-%m-%Y') LIKE ?", ["%{$search}%"])
                    ->orWhere('projects.project_number', 'LIKE', "%{$search}%")
                    ->orWhereHas('employees', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");
                    })
                    ->orWhereHas('user', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");
                    })
                    ->orWhere('timesheets.status', 'LIKE', "%{$search}%")
                    ->orWhere('timesheets.reject_reason', 'LIKE', "%{$search}%");
            });
        }
        $totalFiltered          = $timesheet->count();
        $timesheet              = $timesheet ->offset($start)
        ->limit($limit)
        ->orderBy($order,$dir)
        ->groupBy('timesheet_daily_summaries.tid')
        ->get();
        $data = array();
        if(!empty($timesheet)){
            $i =0;
            foreach ($timesheet as $row){
                $i++;
                $edit = route('project.manager.timesheet.user.edit', $row->id);
                $update_route = route('timesheet.user.update', $row->id);
                $delete = route('project.manager.timesheet.user.delete', $row->id);
                $url = route('timesheet.list.index');
                $show = route('project.manager.timesheet.user.show', $row->id);
                $show = "<a href='{$show}' data-toggle='tooltip' data-placement='top' title='Timesheet View'> <i class='fa-solid fa-eye'></i></a>";
                $editbtn = "<a href='{$edit}' data-toggle='tooltip' data-placement='top' title='Edit Timesheet'> <i class='fa fa-pencil'></i></a>";
                $delbtn = "<a href='javascript:void(0)' class='delete-timesheet' data-action='{$delete}' data-url='{$url}' data-toggle='tooltip' data-placement='top' title='Delete Timesheet'> <i class='fa fa-trash'></i></a>";
                $action = match ((int)$row->status) {
                    0 => $editbtn . $show . $delbtn,
                    2 => $show,
                    1 => $show,
                    default => '',
                };
                $user            = User::with('contract')->find($row->user_id);
                $created_at      = \Carbon\Carbon::parse($row->created_at)->format('d-m-Y');
                $date            = \Carbon\Carbon::parse($row->timesheet_date)->format('d-m-Y');
                if($row->status == 0) {
                    $status = '<span class="pending">PENDING</span>';
                } else if($row->status == 1) {
                    $status = '<span class="approved">APPROVED</span>';
                } else if($row->status == 2) {
                    $status = '<span class="rejected">REJECTED</span>';
                } 
                $nestedData['timesheet_submitted']            =   $created_at;
                $nestedData['employer_name']                  =   $user->name ?? '';
                $nestedData['timesheet_date']                 =   $date;
                $nestedData['comments']                       =   $row->reject_reason ?? '';
                $nestedData['status']                         =   $status;
                $nestedData['project_number']                 =   $row->project_number;
                $nestedData['assigned_to']                    =   $row->user ? $row->user->name : '';
                $nestedData['action']                         =   $action;
                $data[]                                       =   $nestedData;
            }
        }
        $json_data = array(
            "draw"            => intval($request->input('draw')),  
            "recordsTotal"    => intval($totalData),  
            "recordsFiltered" => intval($totalFiltered), 
            "data"            => $data   
        );
        return json_encode($json_data,true); 
    }

    public function ProjectEngineerDatatbale($request){
        $columns  =   array( 
            0 =>'timesheet_submitted', 
            1 =>'employer_name', 
            2 =>'timesheet_date', 
            3 =>'status', 
            4 =>'assigned_to', 
            5 =>'comments', 
            6 =>'action', 
        );
        $totalData      = Timesheets::with('contract','daily_summary','details','user')->count();
        $totalFiltered  = $totalData; 
        $limit            = $request->input('length');
        $start            = $request->input('start');
        $order            = 'id';
        $dir              = $request->input('order.0.dir');
        $user  = Auth::user();
        $userRole = checkUserRole();
        $users = User::whereHas('roles', function($q) use ($userRole){
            $q->whereIn('id', $userRole);
        })->get();
        $roleIds = $users
            ->flatMap(function ($user) {
                return $user->roles->pluck('id');
            })
            ->unique()
            ->toArray();
        $assignToTimeSheet = Timesheets::where('assigned_to', '=', Auth::user()->id);
        if(!empty($roleIds) && isset($user->roles[0]) && in_array($user->roles[0]->id, $roleIds) || isset($assignToTimeSheet) && $assignToTimeSheet->count() > 0){
            $timesheet      = Timesheets::select('timesheets.*', 
            'timesheet_daily_summaries.tid', 
            'timesheet_daily_summaries.project_id', 
            'projects.project_number')  
            ->leftJoin('timesheet_daily_summaries', 'timesheets.id', '=', 'timesheet_daily_summaries.tid')
            ->leftJoin('projects', 'timesheet_daily_summaries.project_id', '=', 'projects.id')
            ->with('contract','daily_summary','details','user'); //Rakesh
        } else {
            $timesheet      = Timesheets::select('timesheets.*', 
            'timesheet_daily_summaries.tid', 
            'timesheet_daily_summaries.project_id', 
            'projects.project_number') 
            ->leftJoin('timesheet_daily_summaries', 'timesheets.id', '=', 'timesheet_daily_summaries.tid')
            ->leftJoin('projects', 'timesheet_daily_summaries.project_id', '=', 'projects.id')
            ->with('contract','daily_summary','details','user'); //Rakesh
        }
        if (!empty($request->input('columns.0.search.value'))) {
            $search = $request->input('columns.0.search.value');
            $dates = explode(' to ', $search);
            try {
                if (count($dates) === 2) {
                    $startDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($dates[0]))->startOfDay();
                    $endDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($dates[1]))->endOfDay();
                } else {
                    $startDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($search))->startOfDay();
                    $endDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($search))->endOfDay();
                }
                \Log::debug('Start: ' . $startDate . ' | End: ' . $endDate);
                $timesheet = $timesheet->whereBetween('timesheets.created_at', [$startDate, $endDate]);
            } catch (\Exception $e) {
                \Log::error('Date filter error: ' . $e->getMessage());
            }
        }
        if(!empty($request->input('columns.1.search.value'))){  
            $search          =   $request->input('columns.1.search.value');
            if(!empty($search)){
                $timesheet->whereHas('contract', function($q) use($search){
                    $q->where('employment_name','LIKE','%'.$search.'%');
                });
            }
        }
        if (!empty($request->input('columns.2.search.value'))) {
            $search = $request->input('columns.2.search.value');
            $dates = explode(' to ', $search);
            if (count($dates) == 2) {
                $startDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($dates[0]))->startOfDay();
                $endDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($dates[1]))->endOfDay();
                $timesheet = $timesheet->whereBetween('timesheets.timesheet_date', [$startDate, $endDate]);
            }
        }
        $search = $request->input('columns.3.search.value');
        if (isset($search) && $search !== '') {
            if ($search == 6) {
                $search = 0;
            }
            $timesheet = $timesheet->where('timesheets.status', $search);
        }

        if (!empty($request->input('columns.5.search.value'))) {
            $search = $request->input('columns.5.search.value');
            if (!empty($search)) {
                $timesheet->where('projects.project_number', 'LIKE', '%' . $search . '%');
            }
        }
        
        if (!empty($request->input('search.value'))) {
            $search = $request->input('search.value');
            $timesheet->where(function ($query) use ($search) {
                $query->whereRaw("DATE_FORMAT(timesheets.created_at, '%d-%m-%Y') LIKE ?", ["%{$search}%"])
                    ->orWhereRaw("DATE_FORMAT(timesheets.timesheet_date, '%d-%m-%Y') LIKE ?", ["%{$search}%"])
                    ->orWhere('projects.project_number', 'LIKE', "%{$search}%")
                    ->orWhereHas('employees', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");
                    })
                    ->orWhereHas('user', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");
                    })
                    ->orWhere('timesheets.status', 'LIKE', "%{$search}%")
                    ->orWhere('timesheets.reject_reason', 'LIKE', "%{$search}%");
            });
        }
        $totalFiltered          = $timesheet->count();
        $timesheet              = $timesheet ->offset($start)
        ->limit($limit)
        ->orderBy($order,$dir)
        ->groupBy('timesheet_daily_summaries.tid')
        ->get();
        $data = array();
        if(!empty($timesheet)){
            $i =0;
            foreach ($timesheet as $row){
                $i++;
                $edit = route('project.engineer.timesheet.user.edit', $row->id);
                $update_route = route('timesheet.user.update', $row->id);
                $delete = route('project.engineer.timesheet.user.delete', $row->id);
                $url = route('timesheet.list.index');
                $show = route('project.engineer.timesheet.user.show', $row->id);
                $show = "<a href='{$show}' data-toggle='tooltip' data-placement='top' title='Timesheet View'> <i class='fa-solid fa-eye'></i></a>";
                $editbtn = "<a href='{$edit}' data-toggle='tooltip' data-placement='top' title='Edit Timesheet'> <i class='fa fa-pencil'></i></a>";
                $delbtn = "<a href='javascript:void(0)' class='delete-timesheet' data-action='{$delete}' data-url='{$url}' data-toggle='tooltip' data-placement='top' title='Delete Timesheet'> <i class='fa fa-trash'></i></a>";
                if ($row->status == 0) {
                    $action = $editbtn . $show . $delbtn;
                } else if ($row->status == 2) {
                    $action = $editbtn . $show;
                } else if ($row->status == 1) {
                    $action = $show;
                } else {
                    $action = '';
                }
                $user           = User::with('contract')->find($row->user_id);
                $created_at     = \Carbon\Carbon::parse($row->created_at)->format('d-m-Y');
                $date           = \Carbon\Carbon::parse($row->timesheet_date)->format('d-m-Y');
                if($row->status == 0) {
                    $status = '<span class="pending">PENDING</span>';
                } else if($row->status == 1) {
                    $status = '<span class="approved">APPROVED</span>';
                } else if($row->status == 2) {
                    $status = '<span class="rejected">REJECTED</span>';
                } 
                $nestedData['timesheet_submitted']            =   $created_at;
                $nestedData['employer_name']                  =   $user->name ?? '';
                $nestedData['timesheet_date']                 =   $date;
                $nestedData['comments']                       =   $row->reject_reason ?? '';
                $nestedData['status']                         =   $status;
                $nestedData['project_number']                 =   $row->project_number;
                $nestedData['assigned_to']                    =   $row->user ? $row->user->name : '';
                $nestedData['action']                         =   $action;
                $data[]                                       =   $nestedData;
            }
        }
        $json_data = array(
            "draw"            => intval($request->input('draw')),  
            "recordsTotal"    => intval($totalData),  
            "recordsFiltered" => intval($totalFiltered), 
            "data"            => $data   
        );
        return json_encode($json_data,true); 
    }

    public function ConstructionManagerDatatbale($request){
        $columns  =   array( 
            0 =>'timesheet_submitted', 
            1 =>'employer_name', 
            2 =>'timesheet_date', 
            3 =>'status', 
            4 =>'assigned_to', 
            5 =>'comments', 
            6 =>'action', 
        );
        $totalData      = Timesheets::with('contract','daily_summary','details','user')->count();
        $totalFiltered  = $totalData; 
        $limit            = $request->input('length');
        $start            = $request->input('start');
        $order            = 'id';
        $dir              = $request->input('order.0.dir');
        $user  = Auth::user();
        $userRole = checkUserRole();
        $users = User::whereHas('roles', function($q) use ($userRole){
            $q->whereIn('id', $userRole);
        })->get();
        $roleIds = $users
            ->flatMap(function ($user) {
                return $user->roles->pluck('id');
            })
            ->unique()
            ->toArray();
        $assignToTimeSheet = Timesheets::where('assigned_to', '=', Auth::user()->id);
        if(!empty($roleIds) && isset($user->roles[0]) && in_array($user->roles[0]->id, $roleIds) || isset($assignToTimeSheet) && $assignToTimeSheet->count() > 0){
            $timesheet      = Timesheets::select('timesheets.*', 
            'timesheet_daily_summaries.tid', 
            'timesheet_daily_summaries.project_id', 
            'projects.project_number')  
            ->leftJoin('timesheet_daily_summaries', 'timesheets.id', '=', 'timesheet_daily_summaries.tid')
            ->leftJoin('projects', 'timesheet_daily_summaries.project_id', '=', 'projects.id')
            ->with('contract','daily_summary','details','user'); //Rakesh
        } else {
            $timesheet      = Timesheets::select('timesheets.*', 
            'timesheet_daily_summaries.tid', 
            'timesheet_daily_summaries.project_id', 
            'projects.project_number') 
            ->leftJoin('timesheet_daily_summaries', 'timesheets.id', '=', 'timesheet_daily_summaries.tid')
            ->leftJoin('projects', 'timesheet_daily_summaries.project_id', '=', 'projects.id')
            ->with('contract','daily_summary','details','user'); //Rakesh
        }
        if (!empty($request->input('columns.0.search.value'))) {
            $search = $request->input('columns.0.search.value');
            $dates = explode(' to ', $search);
            try {
                if (count($dates) === 2) {
                    $startDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($dates[0]))->startOfDay();
                    $endDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($dates[1]))->endOfDay();
                } else {
                    $startDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($search))->startOfDay();
                    $endDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($search))->endOfDay();
                }
                \Log::debug('Start: ' . $startDate . ' | End: ' . $endDate);
                $timesheet = $timesheet->whereBetween('timesheets.created_at', [$startDate, $endDate]);
            } catch (\Exception $e) {
                \Log::error('Date filter error: ' . $e->getMessage());
            }
        }
        if(!empty($request->input('columns.1.search.value'))){  
            $search          =   $request->input('columns.1.search.value');
            if(!empty($search)){
                $timesheet->whereHas('contract', function($q) use($search){
                    $q->where('employment_name','LIKE','%'.$search.'%');
                });
            }
        }
        if (!empty($request->input('columns.2.search.value'))) {
            $search = $request->input('columns.2.search.value');
            $dates = explode(' to ', $search);
            if (count($dates) == 2) {
                $startDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($dates[0]))->startOfDay();
                $endDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($dates[1]))->endOfDay();
                $timesheet = $timesheet->whereBetween('timesheets.created_at', [$startDate, $endDate]);
            }
        }
        $search = $request->input('columns.3.search.value');
        if (isset($search) && $search !== '') {
            if ($search == 6) {
                $search = 0;
            }
            $timesheet = $timesheet->where('timesheets.status', $search);
        }

        if (!empty($request->input('columns.5.search.value'))) {
            $search = $request->input('columns.5.search.value');
            if (!empty($search)) {
                $timesheet->where('projects.project_number', 'LIKE', '%' . $search . '%');
            }
        }

        if (!empty($request->input('search.value'))) {
            $search = $request->input('search.value');
            $timesheet->where(function ($query) use ($search) {
                $query->whereRaw("DATE_FORMAT(timesheets.created_at, '%d-%m-%Y') LIKE ?", ["%{$search}%"])
                    ->orWhereRaw("DATE_FORMAT(timesheets.timesheet_date, '%d-%m-%Y') LIKE ?", ["%{$search}%"])
                    ->orWhere('projects.project_number', 'LIKE', "%{$search}%")
                    ->orWhereHas('employees', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");
                    })
                    ->orWhereHas('user', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");
                    })
                    ->orWhere('timesheets.status', 'LIKE', "%{$search}%")
                    ->orWhere('timesheets.reject_reason', 'LIKE', "%{$search}%");
            });
        }

        $totalFiltered          = $timesheet->count();
        $timesheet              = $timesheet ->offset($start)
        ->limit($limit)
        ->orderBy($order,$dir)
        ->groupBy('timesheet_daily_summaries.tid')
        ->get();
        $data = array();
        if(!empty($timesheet)){
            $i =0;
            foreach ($timesheet as $row){
                $i++;
                $edit = route('construction.manager.timesheet.user.edit', $row->id);
                $update_route = route('timesheet.user.update', $row->id);
                $delete = route('construction.manager.timesheet.user.delete', $row->id);
                $url = route('timesheet.list.index');
                $show = route('construction.manager.timesheet.user.show', $row->id);
                $show = "<a href='{$show}' data-toggle='tooltip' data-placement='top' title='Timesheet View'> <i class='fa-solid fa-eye'></i></a>";
                $editbtn = "<a href='{$edit}' data-toggle='tooltip' data-placement='top' title='Edit Timesheet'> <i class='fa fa-pencil'></i></a>";
                $delbtn = "<a href='javascript:void(0)' class='delete-timesheet' data-action='{$delete}' data-url='{$url}' data-toggle='tooltip' data-placement='top' title='Delete Timesheet'> <i class='fa fa-trash'></i></a>";
                if ($row->status == 0) {
                    $action = $editbtn . $show . $delbtn;
                } else if ($row->status == 2) {
                    $action = $editbtn . $show;
                } else if ($row->status == 1) {
                    $action = $show;
                } else {
                    $action = '';
                }
                $user           = User::with('contract')->find($row->user_id);
                $created_at     = \Carbon\Carbon::parse($row->created_at)->format('d-m-Y');
                $date           = \Carbon\Carbon::parse($row->timesheet_date)->format('d-m-Y');
                if($row->status == 0) {
                    $status = '<span class="pending">PENDING</span>';
                } else if($row->status == 1) {
                    $status = '<span class="approved">APPROVED</span>';
                } else if($row->status == 2) {
                    $status = '<span class="rejected">REJECTED</span>';
                } 
                $nestedData['timesheet_submitted']            =   $created_at;
                $nestedData['employer_name']                  =   $user->name ?? '';
                $nestedData['timesheet_date']                 =   $date;
                $nestedData['comments']                       =   $row->reject_reason ?? '';
                $nestedData['status']                         =   $status;
                $nestedData['project_number']                 =   $row->project_number;
                $nestedData['assigned_to']                    =   $row->user ? $row->user->name : '';
                $nestedData['action']                         =   $action;
                $data[]                                       =   $nestedData;
            }
        }
        $json_data = array(
            "draw"            => intval($request->input('draw')),  
            "recordsTotal"    => intval($totalData),  
            "recordsFiltered" => intval($totalFiltered), 
            "data"            => $data   
        );
        return json_encode($json_data,true); 
    }

    public function LeadingDatatbale($request){
        $columns  =   array( 
            0 =>'timesheet_submitted', 
            1 =>'employer_name', 
            2 =>'timesheet_date', 
            3 =>'status', 
            4 =>'assigned_to', 
            5 =>'comments', 
            6 =>'action', 
        );
        $totalData      = Timesheets::with('contract','daily_summary','details','user')->count();
        $totalFiltered  = $totalData; 
        $limit            = $request->input('length');
        $start            = $request->input('start');
        $order            = 'id';
        $dir              = $request->input('order.0.dir');
        $user  = Auth::user();
        $userRole = checkUserRole();
        $users = User::whereHas('roles', function($q) use ($userRole){
            $q->whereIn('id', $userRole);
        })->get();
        $roleIds = $users
            ->flatMap(function ($user) {
                return $user->roles->pluck('id');
            })
            ->unique()
            ->toArray();
        $assignToTimeSheet = Timesheets::where('assigned_to', '=', Auth::user()->id);
        if(!empty($roleIds) && isset($user->roles[0]) && in_array($user->roles[0]->id, $roleIds) || isset($assignToTimeSheet) && $assignToTimeSheet->count() > 0){
            $timesheet      = Timesheets::select('timesheets.*', 
            'timesheet_daily_summaries.tid', 
            'timesheet_daily_summaries.project_id', 
            'projects.project_number')  
            ->leftJoin('timesheet_daily_summaries', 'timesheets.id', '=', 'timesheet_daily_summaries.tid')
            ->leftJoin('projects', 'timesheet_daily_summaries.project_id', '=', 'projects.id')
            ->with('contract','daily_summary','details','user'); //Rakesh
        } else {
            $timesheet      = Timesheets::select('timesheets.*', 
            'timesheet_daily_summaries.tid', 
            'timesheet_daily_summaries.project_id', 
            'projects.project_number') 
            ->leftJoin('timesheet_daily_summaries', 'timesheets.id', '=', 'timesheet_daily_summaries.tid')
            ->leftJoin('projects', 'timesheet_daily_summaries.project_id', '=', 'projects.id')
            ->with('contract','daily_summary','details','user'); //Rakesh
        }
        if (!empty($request->input('columns.0.search.value'))) {
            $search = $request->input('columns.0.search.value');
            $dates = explode(' to ', $search);
            try {
                if (count($dates) === 2) {
                    $startDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($dates[0]))->startOfDay();
                    $endDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($dates[1]))->endOfDay();
                } else {
                    $startDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($search))->startOfDay();
                    $endDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($search))->endOfDay();
                }
                \Log::debug('Start: ' . $startDate . ' | End: ' . $endDate);
                $timesheet = $timesheet->whereBetween('timesheets.created_at', [$startDate, $endDate]);
            } catch (\Exception $e) {
                \Log::error('Date filter error: ' . $e->getMessage());
            }
        }
        if(!empty($request->input('columns.1.search.value'))){  
            $search          =   $request->input('columns.1.search.value');
            if(!empty($search)){
                $timesheet->whereHas('contract', function($q) use($search){
                    $q->where('employment_name','LIKE','%'.$search.'%');
                });
            }
        }
        if (!empty($request->input('columns.2.search.value'))) {
            $search = $request->input('columns.2.search.value');
            $dates = explode(' to ', $search);
            if (count($dates) == 2) {
                $startDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($dates[0]))->startOfDay();
                $endDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($dates[1]))->endOfDay();
                $timesheet = $timesheet->whereBetween('timesheets.timesheet_date', [$startDate, $endDate]);
            }
        }
        $search = $request->input('columns.3.search.value');
        if (isset($search) && $search !== '') {
            if ($search == 6) {
                $search = 0;
            }
            $timesheet = $timesheet->where('timesheets.status', $search);
        }

        if (!empty($request->input('columns.5.search.value'))) {
            $search = $request->input('columns.5.search.value');
            if (!empty($search)) {
                $timesheet->where('projects.project_number', 'LIKE', '%' . $search . '%');
            }
        }
        
        if (!empty($request->input('search.value'))) {
            $search = $request->input('search.value');
            $timesheet->where(function ($query) use ($search) {
                $query->whereRaw("DATE_FORMAT(timesheets.created_at, '%d-%m-%Y') LIKE ?", ["%{$search}%"])
                    ->orWhereRaw("DATE_FORMAT(timesheets.timesheet_date, '%d-%m-%Y') LIKE ?", ["%{$search}%"])
                    ->orWhere('projects.project_number', 'LIKE', "%{$search}%")
                    ->orWhereHas('employees', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");
                    })
                    ->orWhereHas('user', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");
                    })
                    ->orWhere('timesheets.status', 'LIKE', "%{$search}%")
                    ->orWhere('timesheets.reject_reason', 'LIKE', "%{$search}%");
            });
        }

        $totalFiltered          = $timesheet->count();
        $timesheet              = $timesheet ->offset($start)
        ->limit($limit)
        ->orderBy($order,$dir)
        ->groupBy('timesheet_daily_summaries.tid')
        ->get();
        $data = array();
        if(!empty($timesheet)){
            $i =0;
            foreach ($timesheet as $row){
                $i++;
                $edit = route('leading.timesheet.user.edit', $row->id);
                $update_route = route('timesheet.user.update', $row->id);
                $delete = route('leading.timesheet.user.delete', $row->id);
                $url = route('timesheet.list.index');
                $show = route('leading.timesheet.user.show', $row->id);
                $show = "<a href='{$show}' data-toggle='tooltip' data-placement='top' title='Timesheet View'> <i class='fa-solid fa-eye'></i></a>";
                $editbtn = "<a href='{$edit}' data-toggle='tooltip' data-placement='top' title='Edit Timesheet'> <i class='fa fa-pencil'></i></a>";
                $delbtn = "<a href='javascript:void(0)' class='delete-timesheet' data-action='{$delete}' data-url='{$url}' data-toggle='tooltip' data-placement='top' title='Delete Timesheet'> <i class='fa fa-trash'></i></a>";
                if ($row->status == 0) {
                    $action = $editbtn . $show . $delbtn;
                } else if ($row->status == 2) {
                    $action = $editbtn . $show;
                } else if ($row->status == 1) {
                    $action = $show;
                } else {
                    $action = '';
                }
                $user = User::with('contract')->find($row->user_id);
                $created_at = \Carbon\Carbon::parse($row->created_at)->format('d-m-Y');
                $date = \Carbon\Carbon::parse($row->timesheet_date)->format('d-m-Y');
                $statusLabel = match ((int)$row->status) {
                    0 => '<span class="pending">PENDING</span>',
                    1 => '<span class="approved">APPROVED</span>',
                    2 => '<span class="rejected">REJECTED</span>',
                    default => '',
                };
                $isPaid = $row->payment_status == 1;
                $checked = $isPaid ? 'checked' : '';
                $disabled = $isPaid ? 'disabled' : '';
                $labelText = $isPaid ? 'Paid' : 'Unpaid';
                $toggle = "<label class='switch'>
                        <input type='checkbox' class='payment-toggle' {$checked} {$disabled}>
                        <span class='slider round'>{$labelText}</span>
                    </label>";
                $nestedData = [
                    'timesheet_submitted' => $created_at,
                    'employer_name'       => $user->name ?? '',
                    'timesheet_date'      => $date,
                    'comments'            => $row->reject_reason ?? '',
                    'status'              => $statusLabel,
                    'project_number'      => $row->project_number,
                    'assigned_to'         => $row->user ? $row->user->name : '',
                    'payment_status'      => $toggle,
                    'action'              => $action,
                ];
                $data[] = $nestedData;
            }
        }
        $json_data = array(
            "draw"            => intval($request->input('draw')),  
            "recordsTotal"    => intval($totalData),  
            "recordsFiltered" => intval($totalFiltered), 
            "data"            => $data   
        );
        return json_encode($json_data,true); 
    }

    public function ContractDatatbale($request){
        $columns  =   array( 
            0 =>'timesheet_submitted', 
            1 =>'employer_name', 
            2 =>'timesheet_date', 
            3 =>'status', 
            4 =>'assigned_to', 
            5 =>'comments', 
            6 =>'action', 
        );
        $totalData      = Timesheets::with('contract','daily_summary','details','user')->count();
        $totalFiltered  = $totalData; 
        $limit            = $request->input('length');
        $start            = $request->input('start');
        $order            = 'id';
        $dir              = $request->input('order.0.dir');
        $user  = Auth::user();
        $userRole = checkUserRole();
        $users = User::whereHas('roles', function($q) use ($userRole){
            $q->whereIn('id', $userRole);
        })->get();
        $roleIds = $users
            ->flatMap(function ($user) {
                return $user->roles->pluck('id');
            })
            ->unique()
            ->toArray();
        $assignToTimeSheet = Timesheets::where('assigned_to', '=', Auth::user()->id);
        if(!empty($roleIds) && isset($user->roles[0]) && in_array($user->roles[0]->id, $roleIds) || isset($assignToTimeSheet) && $assignToTimeSheet->count() > 0){
            $timesheet      = Timesheets::select('timesheets.*', 
            'timesheet_daily_summaries.tid', 
            'timesheet_daily_summaries.project_id', 
            'projects.project_number')  
            ->leftJoin('timesheet_daily_summaries', 'timesheets.id', '=', 'timesheet_daily_summaries.tid')
            ->leftJoin('projects', 'timesheet_daily_summaries.project_id', '=', 'projects.id')
            ->with('contract','daily_summary','details','user'); //Rakesh
        } else {
            $timesheet      = Timesheets::select('timesheets.*', 
            'timesheet_daily_summaries.tid', 
            'timesheet_daily_summaries.project_id', 
            'projects.project_number') 
            ->leftJoin('timesheet_daily_summaries', 'timesheets.id', '=', 'timesheet_daily_summaries.tid')
            ->leftJoin('projects', 'timesheet_daily_summaries.project_id', '=', 'projects.id')
            ->with('contract','daily_summary','details','user'); //Rakesh
        }
        if (!empty($request->input('columns.0.search.value'))) {
            $search = $request->input('columns.0.search.value');
            $dates = explode(' to ', $search);
            try {
                if (count($dates) === 2) {
                    $startDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($dates[0]))->startOfDay();
                    $endDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($dates[1]))->endOfDay();
                } else {
                    $startDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($search))->startOfDay();
                    $endDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($search))->endOfDay();
                }
                \Log::debug('Start: ' . $startDate . ' | End: ' . $endDate);
                $timesheet = $timesheet->whereBetween('timesheets.created_at', [$startDate, $endDate]);
            } catch (\Exception $e) {
                \Log::error('Date filter error: ' . $e->getMessage());
            }
        }
        if(!empty($request->input('columns.1.search.value'))){  
            $search          =   $request->input('columns.1.search.value');
            if(!empty($search)){
                $timesheet->whereHas('contract', function($q) use($search){
                    $q->where('employment_name','LIKE','%'.$search.'%');
                });
            }
        }
        if (!empty($request->input('columns.2.search.value'))) {
            $search = $request->input('columns.2.search.value');
            $dates = explode(' to ', $search);
            if (count($dates) == 2) {
                $startDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($dates[0]))->startOfDay();
                $endDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($dates[1]))->endOfDay();
                $timesheet = $timesheet->whereBetween('timesheets.timesheet_date', [$startDate, $endDate]);
            }
        }
        $search = $request->input('columns.3.search.value');
        if (isset($search) && $search !== '') {
            if ($search == 6) {
                $search = 0;
            }
            $timesheet = $timesheet->where('timesheets.status', $search);
        }
        
        if (!empty($request->input('search.value'))) {
            $search = $request->input('search.value');
            $timesheet->where(function ($query) use ($search) {
                $query->whereRaw("DATE_FORMAT(timesheets.created_at, '%d-%m-%Y') LIKE ?", ["%{$search}%"])
                    ->orWhereRaw("DATE_FORMAT(timesheets.timesheet_date, '%d-%m-%Y') LIKE ?", ["%{$search}%"])
                    ->orWhere('projects.project_number', 'LIKE', "%{$search}%")
                    ->orWhereHas('employees', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");
                    })
                    ->orWhereHas('user', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");
                    })
                    ->orWhere('timesheets.status', 'LIKE', "%{$search}%")
                    ->orWhere('timesheets.reject_reason', 'LIKE', "%{$search}%");
            });
        }

        $totalFiltered          = $timesheet->count();
        $timesheet              = $timesheet ->offset($start)
        ->limit($limit)
        ->orderBy($order,$dir)
        ->groupBy('timesheet_daily_summaries.tid')
        ->get();
        $data = array();
        if(!empty($timesheet)){
            $i =0;
            foreach ($timesheet as $row){
                $i++;
                $edit = route('contract.timesheet.user.edit', $row->id);
                $update_route = route('timesheet.user.update', $row->id);
                $delete = route('contract.timesheet.user.delete', $row->id);
                $url = route('timesheet.list.index');
                $show = route('contract.timesheet.user.show', $row->id);
                $showBtn = "<a href='{$show}' data-toggle='tooltip' data-placement='top' title='Timesheet View'> <i class='fa-solid fa-eye'></i></a>";
                $editbtn = "<a href='{$edit}' data-toggle='tooltip' data-placement='top' title='Edit Timesheet'> <i class='fa fa-pencil'></i></a>";
                $delbtn = "<a href='javascript:void(0)' class='delete-timesheet' data-action='{$delete}' data-url='{$url}' data-toggle='tooltip' data-placement='top' title='Delete Timesheet'> <i class='fa fa-trash'></i></a>";
                $action = match ((int)$row->payment_status) {
                    0 => $editbtn . $showBtn . $delbtn,
                    2 => $editbtn . $showBtn,
                    1 => $showBtn,
                    default => '',
                };
                $user = User::with('contract')->find($row->user_id);
                $created_at = \Carbon\Carbon::parse($row->created_at)->format('d-m-Y');
                $date = \Carbon\Carbon::parse($row->timesheet_date)->format('d-m-Y');
                $statusLabel = match ((int)$row->status) {
                    0 => '<span class="pending">PENDING</span>',
                    1 => '<span class="approved">APPROVED</span>',
                    2 => '<span class="rejected">REJECTED</span>',
                    default => '',
                };
                $isPaid = $row->payment_status == 1;
                $checked = $isPaid ? 'checked' : '';
                $disabled = $isPaid ? 'disabled' : '';
                $labelText = $isPaid ? 'Paid' : 'Unpaid';
                $toggle = "<label class='switch'>
                        <input type='checkbox' class='payment-toggle' {$checked} {$disabled}>
                        <span class='slider round'>{$labelText}</span>
                    </label>";
                $nestedData = [
                    'timesheet_submitted' => $created_at,
                    'employer_name'       => $user->name ?? '',
                    'timesheet_date'      => $date,
                    'comments'            => $row->reject_reason ?? '',
                    'status'              => $statusLabel,
                    'project_number'      => $row->project_number,
                    'assigned_to'         => $row->user ? $row->user->name : '',
                    'payment_status'      => $toggle,
                    'action'              => $action,
                ];
                $data[] = $nestedData;
            }
        }
        $json_data = array(
            "draw"            => intval($request->input('draw')),  
            "recordsTotal"    => intval($totalData),  
            "recordsFiltered" => intval($totalFiltered), 
            "data"            => $data   
        );
        return json_encode($json_data,true); 
    }

    public function SupervisorDatatbale($request){
        $columns  =   array( 
            0 =>'timesheet_submitted', 
            1 =>'employer_name', 
            2 =>'timesheet_date', 
            3 =>'status', 
            4 =>'assigned_to', 
            5 =>'comments', 
            6 =>'action', 
        );
        $totalData      = Timesheets::with('contract','daily_summary','details','user')->count();
        $totalFiltered  = $totalData;
        $limit            = $request->input('length');
        $start            = $request->input('start');
        $order            = 'id';
        $dir              = $request->input('order.0.dir');
        $user  = Auth::user();
        $userRole = checkUserRole();
        $users = User::whereHas('roles', function($q) use ($userRole){
            $q->whereIn('id', $userRole);
        })->get();
        $roleIds = $users
            ->flatMap(function ($user) {
                return $user->roles->pluck('id');
            })
            ->unique()
            ->toArray();
        $assignToTimeSheet = Timesheets::where('assigned_to', '=', Auth::user()->id);
        if(!empty($roleIds) && isset($user->roles[0]) && in_array($user->roles[0]->id, $roleIds) || isset($assignToTimeSheet) && $assignToTimeSheet->count() > 0)
        {
            $timesheet      = Timesheets::select('timesheets.*', 
            'timesheet_daily_summaries.tid', 
            'timesheet_daily_summaries.project_id', 
            'projects.project_number')  
            ->leftJoin('timesheet_daily_summaries', 'timesheets.id', '=', 'timesheet_daily_summaries.tid')
            ->leftJoin('projects', 'timesheet_daily_summaries.project_id', '=', 'projects.id')
            ->with('contract','daily_summary','details','user'); //Rakesh
        } else {
            $timesheet      = Timesheets::select('timesheets.*', 
            'timesheet_daily_summaries.tid', 
            'timesheet_daily_summaries.project_id', 
            'projects.project_number') 
            ->leftJoin('timesheet_daily_summaries', 'timesheets.id', '=', 'timesheet_daily_summaries.tid')
            ->leftJoin('projects', 'timesheet_daily_summaries.project_id', '=', 'projects.id')
            ->with('contract','daily_summary','details','user'); //Rakesh
        }
        if (!empty($request->input('columns.0.search.value'))) {
            $search = $request->input('columns.0.search.value');
            $dates = explode(' to ', $search);
            try {
                if (count($dates) === 2) {
                    $startDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($dates[0]))->startOfDay();
                    $endDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($dates[1]))->endOfDay();
                } else {
                    $startDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($search))->startOfDay();
                    $endDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($search))->endOfDay();
                }
                \Log::debug('Start: ' . $startDate . ' | End: ' . $endDate);
                $timesheet = $timesheet->whereBetween('timesheets.created_at', [$startDate, $endDate]);
            } catch (\Exception $e) {
                \Log::error('Date filter error: ' . $e->getMessage());
            }
        }
        if(!empty($request->input('columns.1.search.value'))){  
            $search          =   $request->input('columns.1.search.value');
            if(!empty($search)){
                $timesheet->whereHas('contract', function($q) use($search){
                    $q->where('employment_name','LIKE','%'.$search.'%');
                });
            }
        }
        if (!empty($request->input('columns.2.search.value'))) {
            $search = $request->input('columns.2.search.value');
            $dates = explode(' to ', $search);
            if (count($dates) == 2) {
                $startDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($dates[0]))->startOfDay();
                $endDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($dates[1]))->endOfDay();
                $timesheet = $timesheet->whereBetween('timesheets.timesheet_date', [$startDate, $endDate]);
            }
        }

        $search = $request->input('columns.3.search.value');
        if (isset($search) && $search !== '') {
            if ($search == 6) {
                $search = 0;
            }
            $timesheet = $timesheet->where('timesheets.status', $search);
        }

        if (!empty($request->input('columns.5.search.value'))) {
            $search = $request->input('columns.5.search.value');
            if (!empty($search)) {
                $timesheet->where('projects.project_number', 'LIKE', '%' . $search . '%');
            }
        }

        if (!empty($request->input('search.value'))) {
            $search = $request->input('search.value');
            $timesheet->where(function ($query) use ($search) {
                $query->whereRaw("DATE_FORMAT(timesheets.created_at, '%d-%m-%Y') LIKE ?", ["%{$search}%"])
                    ->orWhereRaw("DATE_FORMAT(timesheets.timesheet_date, '%d-%m-%Y') LIKE ?", ["%{$search}%"])
                    ->orWhere('projects.project_number', 'LIKE', "%{$search}%")
                    ->orWhereHas('employees', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");
                    })
                    ->orWhereHas('user', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");
                    })
                    ->orWhere('timesheets.status', 'LIKE', "%{$search}%")
                    ->orWhere('timesheets.reject_reason', 'LIKE', "%{$search}%");
            });
        }

        $totalFiltered          = $timesheet->count();
        $timesheet              = $timesheet ->offset($start)
        ->limit($limit)
        ->orderBy($order,$dir)
        ->groupBy('timesheet_daily_summaries.tid')
        ->get();
        $data = array();
        if(!empty($timesheet)){
            $i =0;
            foreach ($timesheet as $row){
                $i++;
                $edit = route('supervisor.timesheet.user.edit', $row->id);
                $update_route = route('timesheet.user.update', $row->id);
                $delete = route('supervisor.timesheet.user.delete', $row->id);
                $url = route('timesheet.list.index');
                $show = route('supervisor.timesheet.user.show', $row->id);
                $show = "<a href='{$show}' data-toggle='tooltip' data-placement='top' title='Timesheet View'> <i class='fa-solid fa-eye'></i></a>";
                $editbtn = "<a href='{$edit}' data-toggle='tooltip' data-placement='top' title='Edit Timesheet'> <i class='fa fa-pencil'></i></a>";
                $delbtn = "<a href='javascript:void(0)' class='delete-timesheet' data-action='{$delete}' data-url='{$url}' data-toggle='tooltip' data-placement='top' title='Delete Timesheet'> <i class='fa fa-trash'></i></a>";
                $action = match ((int)$row->status) {
                    0 => $editbtn . $show . $delbtn,
                    2 => $show,
                    1 => $show,
                    default => '',
                };
                $user           = User::with('contract')->find($row->user_id);
                $created_at     = \Carbon\Carbon::parse($row->created_at)->format('d-m-Y');
                $date           = \Carbon\Carbon::parse($row->timesheet_date)->format('d-m-Y');
                if($row->status == 0) {
                    $status = '<span class="pending">PENDING</span>';
                } else if($row->status == 1) {
                    $status = '<span class="approved">APPROVED</span>';
                } else if($row->status == 2) {
                    $status = '<span class="rejected">REJECTED</span>';
                } 
                $nestedData['timesheet_submitted']            =   $created_at;
                $nestedData['employer_name']                  =   $user->name ?? '';
                $nestedData['timesheet_date']                 =   $date;
                $nestedData['comments']                       =   $row->reject_reason ?? '';
                $nestedData['status']                         =   $status;
                $nestedData['project_number']                 =   $row->project_number;
                $nestedData['assigned_to']                    =   $row->user ? $row->user->name : '';
                $nestedData['action']                         =   $action;
                $data[]                                       =   $nestedData;
            }
        }
        $json_data = array(
            "draw"            => intval($request->input('draw')),  
            "recordsTotal"    => intval($totalData),  
            "recordsFiltered" => intval($totalFiltered), 
            "data"            => $data   
        );
        return json_encode($json_data,true); 
    }

    public function AccountAdminDatatbale($request){
        $columns  =   array( 
            0 =>'timesheet_submitted', 
            1 =>'employer_name', 
            2 =>'timesheet_date', 
            3 =>'status', 
            4 =>'assigned_to', 
            5 =>'comments', 
            6 =>'action', 
        );
        $totalData      = Timesheets::with('contract','daily_summary','details','user')->count();
        $totalFiltered  = $totalData; 
        $limit            = $request->input('length');
        $start            = $request->input('start');
        $order            = 'id';
        $dir              = $request->input('order.0.dir');
        $user  = Auth::user();
        $userRole = checkUserRole();
        $users = User::whereHas('roles', function($q) use ($userRole){
            $q->whereIn('id', $userRole);
        })->get();
        $roleIds = $users
            ->flatMap(function ($user) {
                return $user->roles->pluck('id');
            })
            ->unique()
            ->toArray();
        $assignToTimeSheet = Timesheets::where('assigned_to', '=', Auth::user()->id);
        if(!empty($roleIds) && isset($user->roles[0]) && in_array($user->roles[0]->id, $roleIds) || isset($assignToTimeSheet) && $assignToTimeSheet->count() > 0){
            $timesheet      = Timesheets::select('timesheets.*', 
            'timesheet_daily_summaries.tid', 
            'timesheet_daily_summaries.project_id', 
            'projects.project_number')  
            ->leftJoin('timesheet_daily_summaries', 'timesheets.id', '=', 'timesheet_daily_summaries.tid')
            ->leftJoin('projects', 'timesheet_daily_summaries.project_id', '=', 'projects.id')
            ->with('contract','daily_summary','details','user'); //Rakesh
        } else {
            $timesheet      = Timesheets::select('timesheets.*', 
            'timesheet_daily_summaries.tid', 
            'timesheet_daily_summaries.project_id', 
            'projects.project_number') 
            ->leftJoin('timesheet_daily_summaries', 'timesheets.id', '=', 'timesheet_daily_summaries.tid')
            ->leftJoin('projects', 'timesheet_daily_summaries.project_id', '=', 'projects.id')
            ->with('contract','daily_summary','details','user'); //Rakesh
        }
        if (!empty($request->input('columns.0.search.value'))) {
            $search = $request->input('columns.0.search.value');
            $dates = explode(' to ', $search);
            try {
                if (count($dates) === 2) {
                    $startDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($dates[0]))->startOfDay();
                    $endDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($dates[1]))->endOfDay();
                } else {
                    $startDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($search))->startOfDay();
                    $endDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($search))->endOfDay();
                }
                \Log::debug('Start: ' . $startDate . ' | End: ' . $endDate);
                $timesheet = $timesheet->whereBetween('timesheets.created_at', [$startDate, $endDate]);
            } catch (\Exception $e) {
                \Log::error('Date filter error: ' . $e->getMessage());
            }
        }
        if(!empty($request->input('columns.1.search.value'))){  
            $search          =   $request->input('columns.1.search.value');
            if(!empty($search)){
                $timesheet->whereHas('contract', function($q) use($search){
                    $q->where('employment_name','LIKE','%'.$search.'%');
                });
            }
        }
        if (!empty($request->input('columns.2.search.value'))) {
            $search = $request->input('columns.2.search.value');
            $dates = explode(' to ', $search);
            if (count($dates) == 2) {
                $startDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($dates[0]))->startOfDay();
                $endDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($dates[1]))->endOfDay();
                $timesheet = $timesheet->whereBetween('timesheets.timesheet_date', [$startDate, $endDate]);
            }
        }

        if (!empty($request->input('columns.5.search.value'))) {
            $search = $request->input('columns.5.search.value');
            if (!empty($search)) {
                $timesheet->where('projects.project_number', 'LIKE', '%' . $search . '%');
            }
        }
        $search = $request->input('columns.3.search.value');
        if (isset($search) && $search !== '') {
            if ($search == 6) {
                $search = 0;
            }
            $timesheet = $timesheet->where('timesheets.status', $search);
        }
        $timesheet = $timesheet->where('timesheets.status', 1);
        if (!empty($request->input('search.value'))) {
            $search = $request->input('search.value');
            $timesheet->where(function ($query) use ($search) {
                $query->whereRaw("DATE_FORMAT(timesheets.created_at, '%d-%m-%Y') LIKE ?", ["%{$search}%"])
                    ->orWhereRaw("DATE_FORMAT(timesheets.timesheet_date, '%d-%m-%Y') LIKE ?", ["%{$search}%"])
                    ->orWhere('projects.project_number', 'LIKE', "%{$search}%")
                    ->orWhereHas('employees', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");
                    })
                    ->orWhereHas('user', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");
                    })
                    ->orWhere('timesheets.status', 'LIKE', "%{$search}%")
                    ->orWhere('timesheets.reject_reason', 'LIKE', "%{$search}%");
            });
        }
        
        $totalFiltered          = $timesheet->count();
        $timesheet              = $timesheet ->offset($start)
        ->limit($limit)
        ->orderBy($order,$dir)
        ->groupBy('timesheet_daily_summaries.tid')
        ->get();
        $data = array();
        if(!empty($timesheet)){
            $i =0;
            foreach ($timesheet as $row){
                $i++;
                $edit = route('account.admin.timesheet.user.edit', $row->id);
                $update_route = route('timesheet.user.update', $row->id);
                $delete = route('account.admin.timesheet.user.delete', $row->id);
                $url = route('timesheet.list.index');
                $show = route('account.admin.timesheet.user.show', $row->id);
                $show = "<a href='{$show}' data-toggle='tooltip' data-placement='top' title='Timesheet View'> <i class='fa-solid fa-eye'></i></a>";
                $editbtn = "<a href='{$edit}' data-toggle='tooltip' data-placement='top' title='Edit Timesheet'> <i class='fa fa-pencil'></i></a>";
                $delbtn = "<a href='javascript:void(0)' class='delete-timesheet' data-action='{$delete}' data-url='{$url}' data-toggle='tooltip' data-placement='top' title='Delete Timesheet'> <i class='fa fa-trash'></i></a>";
                if ($row->status == 0) {
                   // $action = $editbtn . $show . $delbtn;
                     $action = $show;
                } else if ($row->status == 2) {
                    //$action = $editbtn . $show;
                    $action = $show;
                } else if ($row->status == 1) {
                    $action = $show;
                } else {
                    $action = '';
                }
                $user             = User::with('contract')->find($row->user_id);
                $created_at             = \Carbon\Carbon::parse($row->created_at)->format('d-m-Y');
                $date             = \Carbon\Carbon::parse($row->timesheet_date)->format('d-m-Y');
                if($row->status == 0) {
                    $status = '<span class="pending">PENDING</span>';
                } else if($row->status == 1) {
                    $status = '<span class="approved">APPROVED</span>';
                } else if($row->status == 2) {
                    $status = '<span class="rejected">REJECTED</span>';
                } 
                $isPaid = $row->payment_status == 1;
                $checked = $isPaid ? 'checked' : '';
                $disabled = $isPaid ? 'disabled' : '';
                $labelText = $isPaid ? 'Paid' : 'Unpaid';
                $toggle = "<label class='switch'>
                    <input type='checkbox' class='payment-toggle' data-id='{$row->id}' {$checked} {$disabled}>
                    <span class='slider round'>{$labelText}</span>
                </label>";
                $nestedData['timesheet_submitted']            =   $created_at;
                $nestedData['employer_name']                  =   $user['name'] ?? '';
                $nestedData['timesheet_date']                 =   $date;
                $nestedData['comments']                       =   $row->reject_reason ?? '';
                $nestedData['status']                         =   $status;
                $nestedData['project_number']                 =   $row->project_number;
                $nestedData['payment_status']                 =   $toggle;
                $nestedData['assigned_to']                    =   $row->user ? $row->user->name : '';
                $nestedData['action']                         =   $action;
                $data[]                                       =   $nestedData;
            }
        }
        $json_data = array(
            "draw"            => intval($request->input('draw')),  
            "recordsTotal"    => intval($totalData),  
            "recordsFiltered" => intval($totalFiltered), 
            "data"            => $data   
        );
        return json_encode($json_data,true); 
    }

    public function AccountDatatbale($request){
        $columns  =   array( 
            0 =>'timesheet_submitted', 
            1 =>'employer_name', 
            2 =>'timesheet_date', 
            3 =>'status', 
            4 =>'assigned_to', 
            5 =>'comments', 
            6 =>'action', 
        );
        $totalData      = Timesheets::with('contract','daily_summary','details','user')->count();
        $totalFiltered  = $totalData; 
        $limit          = $request->input('length');
        $start          = $request->input('start');
        $order          = 'id';
        $dir            = $request->input('order.0.dir');
        $user  = Auth::user();
        $userRole = checkUserRole();
        $users = User::whereHas('roles', function($q) use ($userRole){
            $q->whereIn('id', $userRole);
        })->get();
        $roleIds = $users
            ->flatMap(function ($user) {
                return $user->roles->pluck('id');
            })
            ->unique()
            ->toArray();
        $assignToTimeSheet = Timesheets::where('assigned_to', '=', Auth::user()->id);
        if(!empty($roleIds) && isset($user->roles[0]) && in_array($user->roles[0]->id, $roleIds) || isset($assignToTimeSheet) && $assignToTimeSheet->count() > 0){
            $timesheet      = Timesheets::select('timesheets.*', 
            'timesheet_daily_summaries.tid', 
            'timesheet_daily_summaries.project_id', 
            'projects.project_number')  
            ->leftJoin('timesheet_daily_summaries', 'timesheets.id', '=', 'timesheet_daily_summaries.tid')
            ->leftJoin('projects', 'timesheet_daily_summaries.project_id', '=', 'projects.id')
            ->with('contract','daily_summary','details','user'); //Rakesh
        } else {
            $timesheet      = Timesheets::select('timesheets.*', 
            'timesheet_daily_summaries.tid', 
            'timesheet_daily_summaries.project_id', 
            'projects.project_number') 
            ->leftJoin('timesheet_daily_summaries', 'timesheets.id', '=', 'timesheet_daily_summaries.tid')
            ->leftJoin('projects', 'timesheet_daily_summaries.project_id', '=', 'projects.id')
            ->with('contract','daily_summary','details','user'); //Rakesh
        }
        if (!empty($request->input('columns.0.search.value'))) {
            $search = $request->input('columns.0.search.value');

            $dates = explode(' to ', $search);

            try {
                if (count($dates) === 2) {
                    $startDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($dates[0]))->startOfDay();
                    $endDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($dates[1]))->endOfDay();
                } else {
                    $startDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($search))->startOfDay();
                    $endDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($search))->endOfDay();
                }
                \Log::debug('Start: ' . $startDate . ' | End: ' . $endDate);
                $timesheet = $timesheet->whereBetween('timesheets.created_at', [$startDate, $endDate]);
            } catch (\Exception $e) {
                \Log::error('Date filter error: ' . $e->getMessage());
            }
        }
        if(!empty($request->input('columns.1.search.value'))){  
            $search          =   $request->input('columns.1.search.value');
            if(!empty($search)){
                $timesheet->whereHas('contract', function($q) use($search){
                    $q->where('employment_name','LIKE','%'.$search.'%');
                });
            }
        }
        if (!empty($request->input('columns.2.search.value'))) {
            $search = $request->input('columns.2.search.value');
            $dates = explode(' to ', $search);
            if (count($dates) == 2) {
                $startDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($dates[0]))->startOfDay();
                $endDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($dates[1]))->endOfDay();
                $timesheet = $timesheet->whereBetween('timesheets.timesheet_date', [$startDate, $endDate]);
            }
        }
        $search = $request->input('columns.3.search.value');
        if (isset($search) && $search !== '') {
            if ($search == 6) {
                $search = 0;
            }
            $timesheet = $timesheet->where('timesheets.status', $search);
        }

        if (!empty($request->input('columns.5.search.value'))) {
            $search = $request->input('columns.5.search.value');
            if (!empty($search)) {
                $timesheet->where('projects.project_number', 'LIKE', '%' . $search . '%');
            }
        }
        
        if (!empty($request->input('search.value'))) {
            $search = $request->input('search.value');
            $timesheet->where(function ($query) use ($search) {
                $query->whereRaw("DATE_FORMAT(timesheets.created_at, '%d-%m-%Y') LIKE ?", ["%{$search}%"])
                    ->orWhereRaw("DATE_FORMAT(timesheets.timesheet_date, '%d-%m-%Y') LIKE ?", ["%{$search}%"])
                    ->orWhere('projects.project_number', 'LIKE', "%{$search}%")
                    ->orWhereHas('employees', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");
                    })
                    ->orWhereHas('user', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");
                    })
                    ->orWhere('timesheets.status', 'LIKE', "%{$search}%")
                    ->orWhere('timesheets.reject_reason', 'LIKE', "%{$search}%");
            });
        }
        $totalFiltered          = $timesheet->count();
        $timesheet              = $timesheet ->offset($start)
        ->limit($limit)
        ->orderBy($order,$dir)
        ->groupBy('timesheet_daily_summaries.tid')
        ->get();
        $data = array();
        if(!empty($timesheet)){
            $i =0;
            foreach ($timesheet as $row){
                $i++;
                $edit = route('account.timesheet.user.edit', $row->id);
                $update_route = route('timesheet.user.update', $row->id);
                $delete = route('account.timesheet.user.delete', $row->id);
                $url = route('timesheet.list.index');
                $show = route('account.timesheet.user.show', $row->id);
                $show = "<a href='{$show}' data-toggle='tooltip' data-placement='top' title='Timesheet View'> <i class='fa-solid fa-eye'></i></a>";
                $editbtn = "<a href='{$edit}' data-toggle='tooltip' data-placement='top' title='Edit Timesheet'> <i class='fa fa-pencil'></i></a>";
                $delbtn = "<a href='javascript:void(0)' class='delete-timesheet' data-action='{$delete}' data-url='{$url}' data-toggle='tooltip' data-placement='top' title='Delete Timesheet'> <i class='fa fa-trash'></i></a>";
                if ($row->status == 0) {
                    $action = $editbtn . $show . $delbtn;
                } else if ($row->status == 2) {
                    $action = $editbtn . $show;
                } else if ($row->status == 1) {
                    $action = $show;
                } else {
                    $action = '';
                }       
                $user            = User::with('contract')->find($row->user_id);
                $created_at      = \Carbon\Carbon::parse($row->created_at)->format('d-m-Y');
                $date            = \Carbon\Carbon::parse($row->timesheet_date)->format('d-m-Y');
                if($row->status == 0) {
                    $status = '<span class="pending">PENDING</span>';
                } else if($row->status == 1) {
                    $status = '<span class="approved">APPROVED</span>';
                } else if($row->status == 2) {
                    $status = '<span class="rejected">REJECTED</span>';
                } else if($row->status == 3) {
                    $status = '<span class="revised">REVISED</span>';
                } 
                $nestedData['timesheet_submitted']            =   $created_at;
                $nestedData['employer_name']                  =   $user->name ?? '';
                $nestedData['timesheet_date']                 =   $date;
                $nestedData['comments']                       =   $row->reject_reason ?? '';
                $nestedData['status']                         =   $status;
                $nestedData['project_number']                 =   $row->project_number;
                $nestedData['assigned_to']                    =   $row->user ? $row->user->name : '';
                $nestedData['action']                         =   $action;
                $data[]                                       =   $nestedData;
            }
        }
        $json_data = array(
            "draw"            => intval($request->input('draw')),  
            "recordsTotal"    => intval($totalData),  
            "recordsFiltered" => intval($totalFiltered), 
            "data"            => $data   
        );
        return json_encode($json_data,true); 
    }

    public function SupervisorOfficeDatatbale($request) {
        $columns = array( 
            0 =>'s_no', 
            1 =>'employer_name', 
            2 =>'action',
        );
        $totalData = Timesheets::groupBy('user_id')->get()->count();
        $totalFiltered = $totalData;
        $limit = $request->input('length');
        $start = $request->input('start');
        $order = 'id';
        $dir = $request->input('order.0.dir', 'asc'); 
        $timesheetQuery = Timesheets::query(); 
        if (!empty($request->input('columns.1.search.value'))) {  
            $search = $request->input('columns.1.search.value');
            if (!empty($search)) {
                $userIds = User::where('name', 'like', '%' . $search . '%')->pluck('id');
                $contractUserIds = UserContracts::whereIn('employment_name', $userIds)->pluck('user_id');
                $timesheetQuery->whereIn('user_id', $contractUserIds);
            }
        }
        $totalFiltered = $timesheetQuery->groupBy('user_id')->get()->count();
        $timesheet = $timesheetQuery
            ->select('*')
            ->groupBy('user_id')
            ->orderBy($order, $dir)
            ->offset($start)
            ->limit($limit)
            ->get();
        $data = array();
        if (!empty($timesheet)) {
            $i = $start; 
            foreach ($timesheet as $row) {
                $i++;
                $url = route('supervisor.timesheet.office.action', $row->user_id);
                $week_commencing_url = route('supervisor.timesheet.office.week.commencing', $row->user_id);
                $action = "<a href='{$url}' data-toggle='tooltip' data-placement='top' title='Timesheet Action'> <i class='fa-solid fa-list-check'></i></a>";
                $week_commencing_record = "<a href='{$week_commencing_url}' data-toggle='tooltip' data-placement='top' title='Timesheet Week Commencing'> <i class='fa-solid fa-clock'></i></a>";
                $user = User::with('contract')->find($row->user_id);
                $nestedData['s_no'] = $i;
                $nestedData['employer_name'] = $user->name ?? '';
                $nestedData['action'] = $action . $week_commencing_record;
                $data[] = $nestedData;
            }
        }
        $json_data = array(
            "draw" => intval($request->input('draw')),  
            "recordsTotal" => intval($totalData),  
            "recordsFiltered" => intval($totalFiltered), 
            "data" => $data   
        );
        return json_encode($json_data, true); 
    }

    public function ManagerOfficeDatatbale($request) {
        $columns = array( 
            0 =>'s_no', 
            1 =>'employer_name', 
            2 =>'action',
        );
        $totalData = Timesheets::groupBy('user_id')->get()->count();
        $totalFiltered = $totalData;
        $limit = $request->input('length');
        $start = $request->input('start');
        $order = 'id';
        $dir = $request->input('order.0.dir', 'asc'); 
        $timesheetQuery = Timesheets::query(); 
        if (!empty($request->input('columns.1.search.value'))) {  
            $search = $request->input('columns.1.search.value');
            if (!empty($search)) {
                $timesheetQuery->whereHas('contract', function($q) use($search) {
                    $q->where('employment_name', 'LIKE', '%'.$search.'%');
                });
            }
        }
        $totalFiltered = $timesheetQuery->groupBy('user_id')->get()->count();
        $timesheet = $timesheetQuery
            ->select('*')
            ->groupBy('user_id')
            ->orderBy($order, $dir)
            ->offset($start)
            ->limit($limit)
            ->get();
        $data = array();
        if (!empty($timesheet)) {
            $i = $start;
            foreach ($timesheet as $row) {
                $i++;
                $url = route('manager.timesheet.office.action', $row->user_id);
                $week_commencing_url = route('manager.timesheet.office.week.commencing', $row->user_id);
                $action = "<a href='{$url}' data-toggle='tooltip' data-placement='top' title='Timesheet Action'> <i class='fa-solid fa-list-check'></i></a>";
                $week_commencing_record = "<a href='{$week_commencing_url}' data-toggle='tooltip' data-placement='top' title='Timesheet Week Commencing'> <i class='fa-solid fa-clock'></i></a>";
                $user = User::with('contract')->find($row->user_id);
                $nestedData['s_no'] = $i;
                $nestedData['employer_name'] = $user->name ?? '';
                $nestedData['action'] = $action . $week_commencing_record;
                $data[] = $nestedData;
            }
        }
        $json_data = array(
            "draw" => intval($request->input('draw')),  
            "recordsTotal" => intval($totalData),  
            "recordsFiltered" => intval($totalFiltered), 
            "data" => $data   
        );
        return json_encode($json_data, true); 
    }
    
    public function ProjectEngineerOfficeDatatbale($request) {
        $columns = array( 
            0 =>'s_no', 
            1 =>'employer_name', 
            2 =>'action',
        );
        $totalData = Timesheets::groupBy('user_id')->get()->count();
        $totalFiltered = $totalData;
        $limit = $request->input('length');
        $start = $request->input('start');
        $order = 'id';
        $dir = $request->input('order.0.dir', 'asc'); 
        $timesheetQuery = Timesheets::query(); 
        if (!empty($request->input('columns.1.search.value'))) {  
            $search = $request->input('columns.1.search.value');
            if (!empty($search)) {
                $timesheetQuery->whereHas('contract', function($q) use($search) {
                    $q->where('employment_name', 'LIKE', '%'.$search.'%');
                });
            }
        }
        $totalFiltered = $timesheetQuery->groupBy('user_id')->get()->count();
        $timesheet = $timesheetQuery
            ->select('*')
            ->groupBy('user_id')
            ->orderBy($order, $dir)
            ->offset($start)
            ->limit($limit)
            ->get();
        $data = array();
        if (!empty($timesheet)) {
            $i = $start; 
            foreach ($timesheet as $row) {
                $i++;
                $url = route('project.engineer.timesheet.office.action', $row->user_id);
                $week_commencing_url = route('project.engineer.timesheet.office.week.commencing', $row->user_id);
                $action = "<a href='{$url}' data-toggle='tooltip' data-placement='top' title='Timesheet Action'> <i class='fa-solid fa-list-check'></i></a>";
                $week_commencing_record = "<a href='{$week_commencing_url}' data-toggle='tooltip' data-placement='top' title='Timesheet Week Commencing'> <i class='fa-solid fa-clock'></i></a>";
                $user = User::with('contract')->find($row->user_id);
                $nestedData['s_no'] = $i;
                $nestedData['employer_name'] = $user->name ?? '';
                $nestedData['action'] = $action . $week_commencing_record;
                $data[] = $nestedData;
            }
        }
        $json_data = array(
            "draw" => intval($request->input('draw')),  
            "recordsTotal" => intval($totalData),  
            "recordsFiltered" => intval($totalFiltered), 
            "data" => $data   
        );
        return json_encode($json_data, true); 
    }

    public function ProjectManagerOfficeDatatbale($request) {
        $columns = array( 
            0 =>'s_no', 
            1 =>'employer_name', 
            2 =>'action',
        );
        $totalData = Timesheets::groupBy('user_id')->get()->count();
        $totalFiltered = $totalData;
        $limit = $request->input('length');
        $start = $request->input('start');
        $order = 'id';
        $dir = $request->input('order.0.dir', 'asc'); 
        $timesheetQuery = Timesheets::query(); 
        if (!empty($request->input('columns.1.search.value'))) {  
            $search = $request->input('columns.1.search.value');
            if (!empty($search)) {
                $timesheetQuery->whereHas('contract', function($q) use($search) {
                    $q->where('employment_name', 'LIKE', '%'.$search.'%');
                });
            }
        }
        $totalFiltered = $timesheetQuery->groupBy('user_id')->get()->count();
        $timesheet = $timesheetQuery
            ->select('*')
            ->groupBy('user_id')
            ->orderBy($order, $dir)
            ->offset($start)
            ->limit($limit)
            ->get();
        $data = array();
        if (!empty($timesheet)) {
            $i = $start; 
            foreach ($timesheet as $row) {
                $i++;
                $url = route('project.manager.timesheet.office.action', $row->user_id);
                $week_commencing_url = route('project.manager.timesheet.office.week.commencing', $row->user_id);
                $action = "<a href='{$url}' data-toggle='tooltip' data-placement='top' title='Timesheet Action'> <i class='fa-solid fa-list-check'></i></a>";
                $week_commencing_record = "<a href='{$week_commencing_url}' data-toggle='tooltip' data-placement='top' title='Timesheet Week Commencing'> <i class='fa-solid fa-clock'></i></a>";
                $user = User::with('contract')->find($row->user_id);
                $nestedData['s_no'] = $i;
                $nestedData['employer_name'] = $user->name ?? '';
                $nestedData['action'] = $action . $week_commencing_record;
                $data[] = $nestedData;
            }
        }
        $json_data = array(
            "draw" => intval($request->input('draw')),  
            "recordsTotal" => intval($totalData),  
            "recordsFiltered" => intval($totalFiltered), 
            "data" => $data   
        );
        return json_encode($json_data, true); 
    }

    public function ContractOfficeDatatbale($request) {
        $columns = array( 
            0 =>'s_no', 
            1 =>'employer_name', 
            2 =>'action',
        );
        $totalData = Timesheets::groupBy('user_id')->get()->count();
        $totalFiltered = $totalData;
        $limit = $request->input('length');
        $start = $request->input('start');
        $order = 'id';
        $dir = $request->input('order.0.dir', 'asc');
        $timesheetQuery = Timesheets::query();
        if (!empty($request->input('columns.1.search.value'))) {  
            $search = $request->input('columns.1.search.value');
            if (!empty($search)) {
                $timesheetQuery->whereHas('contract', function($q) use($search) {
                    $q->where('employment_name', 'LIKE', '%'.$search.'%');
                });
            }
        }
        $totalFiltered = $timesheetQuery->groupBy('user_id')->get()->count();
        $timesheet = $timesheetQuery
            ->select('*')
            ->groupBy('user_id')
            ->orderBy($order, $dir)
            ->offset($start)
            ->limit($limit)
            ->get();
        $data = array();
        if (!empty($timesheet)) {
            $i = $start;
            foreach ($timesheet as $row) {
                $i++;
                $url = route('contract.timesheet.office.action', $row->user_id);
                $week_commencing_url = route('contract.timesheet.office.week.commencing', $row->user_id);
                $action = "<a href='{$url}' data-toggle='tooltip' data-placement='top' title='Timesheet Action'> <i class='fa-solid fa-list-check'></i></a>";
                $week_commencing_record = "<a href='{$week_commencing_url}' data-toggle='tooltip' data-placement='top' title='Timesheet Week Commencing'> <i class='fa-solid fa-clock'></i></a>";
                $user = User::with('contract')->find($row->user_id);
                $nestedData['s_no'] = $i;
                $nestedData['employer_name'] = $user->name ?? '';
                $nestedData['action'] = $action . $week_commencing_record;
                $data[] = $nestedData;
            }
        }
        $json_data = array(
            "draw" => intval($request->input('draw')),  
            "recordsTotal" => intval($totalData),  
            "recordsFiltered" => intval($totalFiltered), 
            "data" => $data   
        );
        return json_encode($json_data, true); 
    }

    public function HrOfficeDatatbale($request) {
        $columns = array( 
            0 =>'s_no', 
            1 =>'employer_name', 
            2 =>'action',
        );
        $totalData = Timesheets::groupBy('user_id')->get()->count();
        $totalFiltered = $totalData;
        $limit = $request->input('length');
        $start = $request->input('start');
        $order = 'id';
        $dir = $request->input('order.0.dir', 'asc'); 
        $timesheetQuery = Timesheets::query(); 
        if (!empty($request->input('columns.1.search.value'))) {  
            $search = $request->input('columns.1.search.value');
            if (!empty($search)) {
                $timesheetQuery->whereHas('contract', function($q) use($search) {
                    $q->where('employment_name', 'LIKE', '%'.$search.'%');
                });
            }
        }
        $totalFiltered = $timesheetQuery->groupBy('user_id')->get()->count();
        $timesheet = $timesheetQuery
            ->select('*')
            ->groupBy('user_id')
            ->orderBy($order, $dir)
            ->offset($start)
            ->limit($limit)
            ->get();
        $data = array();
        if (!empty($timesheet)) {
            $i = $start; 
            foreach ($timesheet as $row) {
                $i++;
                $url = route('hr.timesheet.office.action', $row->user_id);
                $week_commencing_url = route('hr.timesheet.office.week.commencing', $row->user_id);
                $action = "<a href='{$url}' data-toggle='tooltip' data-placement='top' title='Timesheet Action'> <i class='fa-solid fa-list-check'></i></a>";
                $week_commencing_record = "<a href='{$week_commencing_url}' data-toggle='tooltip' data-placement='top' title='Timesheet Week Commencing'> <i class='fa-solid fa-clock'></i></a>";
                $user = User::with('contract')->find($row->user_id);
                $nestedData['s_no'] = $i;
                $nestedData['employer_name'] = $user->name ?? '';
                $nestedData['action'] = $action . $week_commencing_record;
                $data[] = $nestedData;
            }
        }
        $json_data = array(
            "draw" => intval($request->input('draw')),  
            "recordsTotal" => intval($totalData),  
            "recordsFiltered" => intval($totalFiltered), 
            "data" => $data   
        );
        return json_encode($json_data, true); 
    }

    public function HrDatatbale($request){
        $columns  =   array( 
                0 =>'timesheet_submitted', 
                1 =>'employer_name', 
                2 =>'timesheet_date', 
                3 =>'status', 
                4 =>'payment_status', 
                5 =>'assigned_to', 
                6 =>'comments', 
                7 =>'action', 
                8 =>'id', 
            );
        $totalData      = Timesheets::with('contract','daily_summary','details','user')->count();
        $totalFiltered  = $totalData; 
        $limit            = $request->input('length');
        $start            = $request->input('start');
        $order            = 'id';
        $dir              = $request->input('order.0.dir');
        $user  = Auth::user();
        $userRole = checkUserRole();
        $users = User::whereHas('roles', function($q) use ($userRole){
            $q->whereIn('id', $userRole);
        })->get();
        $roleIds = $users
            ->flatMap(function ($user) {
                return $user->roles->pluck('id');
            })
            ->unique()
            ->toArray();
        $assignToTimeSheet = Timesheets::where('assigned_to', '=', Auth::user()->id);;
        if(!empty($roleIds) && isset($user->roles[0]) && in_array($user->roles[0]->id, $roleIds) || isset($assignToTimeSheet) && $assignToTimeSheet->count() > 0){
            $timesheet      = Timesheets::select('timesheets.*', 
            'timesheet_daily_summaries.tid', 
            'timesheet_daily_summaries.project_id', 
            'projects.project_number')  
            ->leftJoin('timesheet_daily_summaries', 'timesheets.id', '=', 'timesheet_daily_summaries.tid')
            ->leftJoin('projects', 'timesheet_daily_summaries.project_id', '=', 'projects.id')
            ->with('contract','daily_summary','details','user')->groupBy('timesheets.id'); //Rakesh
        } else {
            $timesheet      = Timesheets::select('timesheets.*', 
            'timesheet_daily_summaries.tid', 
            'timesheet_daily_summaries.project_id', 
            'projects.project_number') 
            ->leftJoin('timesheet_daily_summaries', 'timesheets.id', '=', 'timesheet_daily_summaries.tid')
            ->leftJoin('projects', 'timesheet_daily_summaries.project_id', '=', 'projects.id')
            ->with('contract','daily_summary','details','user')->groupBy('timesheets.id'); //Rakesh
        }
        if (!empty($request->input('columns.0.search.value'))) {
            $search = $request->input('columns.0.search.value');
            $dates = explode(' to ', $search);
            try {
                if (count($dates) === 2) {
                    $startDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($dates[0]))->startOfDay();
                    $endDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($dates[1]))->endOfDay();
                } else {
                    $startDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($search))->startOfDay();
                    $endDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($search))->endOfDay();
                }
                \Log::debug('Start: ' . $startDate . ' | End: ' . $endDate);
                $timesheet = $timesheet->whereBetween('timesheets.created_at', [$startDate, $endDate]);
            } catch (\Exception $e) {
                \Log::error('Date filter error: ' . $e->getMessage());
            }
        }
        if(!empty($request->input('columns.1.search.value'))){  
            $search          =   $request->input('columns.1.search.value');
            if(!empty($search)){
                $timesheet->whereHas('contract', function($q) use($search){
                    $q->where('employment_name','LIKE','%'.$search.'%');
                });
            }
        }
        if (!empty($request->input('columns.2.search.value'))) {
            $search = $request->input('columns.2.search.value');
            $dates = explode(' to ', $search);
            if (count($dates) == 2) {
                $startDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($dates[0]))->startOfDay();
                $endDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($dates[1]))->endOfDay();
                $timesheet = $timesheet->whereBetween('timesheets.timesheet_date', [$startDate, $endDate]);
            }
        }
        if (!empty($request->input('columns.5.search.value'))) {
            $search = $request->input('columns.5.search.value');
            if (!empty($search)) {
                $timesheet->where('projects.project_number', 'LIKE', '%' . $search . '%');
            }
        }
        $searchres = $request->input('columns.3.search.value');
        if($searchres !== null){  
            $search          =   $request->input('columns.3.search.value');
            if($search == 6){
                $search = 0;
            }
            $timesheet       =   $timesheet->where('timesheets.status',$search);
        }
        $timesheet = $timesheet->where('timesheets.status', 1)->where('payment_status', '!=', 1);
        $totalFiltered          = $timesheet->count();
        $timesheet              = $timesheet ->offset($start)
        ->limit($limit)
        ->orderBy($order,$dir)
        ->get();
        $data = array();
        if(!empty($timesheet)){
            $i =0;
            foreach ($timesheet as $row){
                $i++;
                $edit = route('hr.timesheet.user.edit', $row->id);
                $update_route = route('hr.timesheet.user.update', $row->id);
                $delete = route('hr.timesheet.user.delete', $row->id);
                $url = route('timesheet.list.index');
                $show = route('hr.timesheet.user.show', $row->id);
                $show = "<a href='{$show}' data-toggle='tooltip' data-placement='top' title='Timesheet View'> <i class='fa-solid fa-eye'></i></a>";
                $editbtn = "<a href='{$edit}' data-toggle='tooltip' data-placement='top' title='Edit Timesheet'> <i class='fa fa-pencil'></i></a>";
                $delbtn = "<a href='javascript:void(0)' class='delete-timesheet' data-action='{$delete}' data-url='{$url}' data-toggle='tooltip' data-placement='top' title='Delete Timesheet'> <i class='fa fa-trash'></i></a>";
                $action = match ((int)$row->status) {
                    0 => $editbtn . $show . $delbtn,
                    2 => $show,
                    1 => $show,
                    default => '',
                };
                $user             = User::with('contract')->find($row->user_id);
                $created_at       = \Carbon\Carbon::parse($row->created_at)->format('d-m-Y');
                $date             = \Carbon\Carbon::parse($row->timesheet_date)->format('d-m-Y');
                if($row->status == 0) {
                    $status = '<span class="pending">PENDING</span>';
                } else if($row->status == 1) {
                    $status = '<span class="approved">APPROVED</span>';
                } else if($row->status == 2) {
                    $status = '<span class="rejected">REJECTED</span>';
                } else if($row->status == 3) {
                    $status = '<span class="revised">REVISED</span>';
                } 
                $isPaid = $row->payment_status == 1;
                $checked = $isPaid ? 'checked' : '';
                $disabled = $isPaid ? 'disabled' : '';
                $labelText = $isPaid ? 'Paid' : 'Unpaid';
                $toggle = "<label class='switch'>
                    <input type='checkbox' class='payment-toggle' data-id='{$row->id}' {$checked} {$disabled}>
                    <span class='slider round'>{$labelText}</span>
                </label>";
                $nestedData['timesheet_submitted']            =   $created_at;
                $nestedData['employer_name']                  =   $user->name ?? '';
                $nestedData['timesheet_date']                 =   $date;
                $nestedData['comments']                       =   $row->reject_reason ?? '';
                $nestedData['status']                         =   $status;
                $nestedData['project_number']                 =   $row->project_number;
                $nestedData['payment_status']                 =   $toggle;
                $nestedData['assigned_to']                    =   $row->user ? $row->user->name : '';
                $nestedData['action']                         =   $action;
                $data[]                                       =   $nestedData;
            }
        }
        $json_data = array(
            "draw"            => intval($request->input('draw')),  
            "recordsTotal"    => intval($totalData),  
            "recordsFiltered" => intval($totalFiltered), 
            "data"            => $data   
        );
        return json_encode($json_data,true); 
    }

    public function HseqDatatbale($request){
        $columns  =   array( 
            0 => 'timesheet_submitted',
            1 => 'employer_name',
            2 => 'timesheet_date',
            3 => 'status',
            4 => 'assigned_to',
            5 => 'comments',
            6 => 'action',
            7 => 'id', 
        );
        $totalData      = Timesheets::with('contract','daily_summary','details','user')->count();
        $totalFiltered  = $totalData; 
        $limit            = $request->input('length');
        $start            = $request->input('start');
        $order            = 'id';
        $dir              = $request->input('order.0.dir');
            $user  = Auth::user();
            $userRole = checkUserRole();
            $users = User::whereHas('roles', function($q) use ($userRole){
                $q->whereIn('id', $userRole);
            })->get();
        $roleIds = $users
            ->flatMap(function ($user) {
                return $user->roles->pluck('id');
            })
            ->unique()
            ->toArray();
        $assignToTimeSheet = Timesheets::where('assigned_to', '=', Auth::user()->id);
        if(!empty($roleIds) && isset($user->roles[0]) && in_array($user->roles[0]->id, $roleIds) || isset($assignToTimeSheet) && $assignToTimeSheet->count() > 0){
            $timesheet      = Timesheets::select('timesheets.*', 
            'timesheet_daily_summaries.tid', 
            'timesheet_daily_summaries.project_id', 
            'projects.project_number')  
            ->leftJoin('timesheet_daily_summaries', 'timesheets.id', '=', 'timesheet_daily_summaries.tid')
            ->leftJoin('projects', 'timesheet_daily_summaries.project_id', '=', 'projects.id')
            ->with('contract','daily_summary','details','user'); //Rakesh
        } else {
            $timesheet      = Timesheets::select('timesheets.*', 
            'timesheet_daily_summaries.tid', 
            'timesheet_daily_summaries.project_id', 
            'projects.project_number') 
            ->leftJoin('timesheet_daily_summaries', 'timesheets.id', '=', 'timesheet_daily_summaries.tid')
            ->leftJoin('projects', 'timesheet_daily_summaries.project_id', '=', 'projects.id')
            ->with('contract','daily_summary','details','user'); //Rakesh
        }    
        if (!empty($request->input('columns.0.search.value'))) {
            $search = $request->input('columns.0.search.value');
            $dates = explode(' to ', $search);
            try {
                if (count($dates) === 2) {
                    $startDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($dates[0]))->startOfDay();
                    $endDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($dates[1]))->endOfDay();
                } else {
                    $startDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($search))->startOfDay();
                    $endDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($search))->endOfDay();
                }
                \Log::debug('Start: ' . $startDate . ' | End: ' . $endDate);
                $timesheet = $timesheet->whereBetween('timesheets.created_at', [$startDate, $endDate]);
            } catch (\Exception $e) {
                \Log::error('Date filter error: ' . $e->getMessage());
            }
        }
        if(!empty($request->input('columns.1.search.value'))){  
            $search          =   $request->input('columns.1.search.value');
            if(!empty($search)){
                $timesheet->whereHas('contract', function($q) use($search){
                    $q->where('employment_name','LIKE','%'.$search.'%');
                });
            }
        }
        if (!empty($request->input('columns.2.search.value'))) {
            $search = $request->input('columns.2.search.value');
            $dates = explode(' to ', $search);
            if (count($dates) == 2) {
                $startDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($dates[0]))->startOfDay();
                $endDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($dates[1]))->endOfDay();
                $timesheet = $timesheet->whereBetween('timesheets.timesheet_date', [$startDate, $endDate]);
            }
        }

        if (!empty($request->input('columns.5.search.value'))) {
            $search = $request->input('columns.5.search.value');
            if (!empty($search)) {
                $timesheet->where('projects.project_number', 'LIKE', '%' . $search . '%');
            }
        }

        $search = $request->input('columns.3.search.value');
        if (isset($search) && $search !== '') {
            if ($search == 6) {
                $search = 0;
            }
            $timesheet = $timesheet->where('timesheets.status', $search);
        }

        if (!empty($request->input('search.value'))) {
            $search = $request->input('search.value');
            $timesheet->where(function ($query) use ($search) {
                $query->whereRaw("DATE_FORMAT(timesheets.created_at, '%d-%m-%Y') LIKE ?", ["%{$search}%"])
                    ->orWhereRaw("DATE_FORMAT(timesheets.timesheet_date, '%d-%m-%Y') LIKE ?", ["%{$search}%"])
                    ->orWhere('projects.project_number', 'LIKE', "%{$search}%")
                    ->orWhereHas('employees', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");
                    })
                    ->orWhereHas('user', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");
                    })
                    ->orWhere('timesheets.status', 'LIKE', "%{$search}%")
                    ->orWhere('timesheets.reject_reason', 'LIKE', "%{$search}%");
            });
        }

        if(!empty($request->input('columns.3.search.value'))){  
            $search          =   $request->input('columns.3.search.value');
            if($search == 6){
                $search = 0;
            }
            $timesheet       =   $timesheet->where('timesheets.status',$search);
        }
        $totalFiltered          = $timesheet->count();
        $timesheet              = $timesheet ->offset($start)
        ->limit($limit)
        ->orderBy($order,$dir)
        ->groupBy('timesheet_daily_summaries.tid')
        ->get();
        $data = array();
        if(!empty($timesheet)){
            $i =0;
            foreach ($timesheet as $row){
                $i++;
                $edit = route('hseq.timesheet.user.edit', $row->id);
                $update_route = route('timesheet.user.update', $row->id);
                $delete = route('hseq.timesheet.user.delete', $row->id);
                $url = route('timesheet.list.index');
                $show = route('hseq.timesheet.user.show', $row->id);
                $showBtn = "<a href='{$show}' data-toggle='tooltip' data-placement='top' title='Timesheet View'> <i class='fa-solid fa-eye'></i></a>";
                $editbtn = "<a href='{$edit}' data-toggle='tooltip' data-placement='top' title='Edit Timesheet'> <i class='fa fa-pencil'></i></a>";
                $delbtn = "<a href='javascript:void(0)' class='delete-timesheet' data-action='{$delete}' data-url='{$url}' data-toggle='tooltip' data-placement='top' title='Delete Timesheet'> <i class='fa fa-trash'></i></a>";
                $action = match ((int)$row->payment_status) {
                    0 => $editbtn . $showBtn . $delbtn,
                    2 => $editbtn . $showBtn,
                    1 => $showBtn,
                    default => '',
                };
                $user = User::with('contract')->find($row->user_id);
                $created_at = \Carbon\Carbon::parse($row->created_at)->format('d-m-Y');
                $date = \Carbon\Carbon::parse($row->timesheet_date)->format('d-m-Y');
                $statusLabel = match ((int)$row->status) {
                    0 => '<span class="pending">PENDING</span>',
                    1 => '<span class="approved">APPROVED</span>',
                    2 => '<span class="rejected">REJECTED</span>',
                    default => '',
                };
                $isPaid = $row->payment_status == 1;
                $checked = $isPaid ? 'checked' : '';
                $disabled = $isPaid ? 'disabled' : '';
                $labelText = $isPaid ? 'Paid' : 'Unpaid';
                $toggle = "<label class='switch'>
                        <input type='checkbox' class='payment-toggle' {$checked} {$disabled}>
                        <span class='slider round'>{$labelText}</span>
                    </label>";
                $nestedData = [
                    'timesheet_submitted' => $created_at,
                    'employer_name'       => $user->name ?? '',
                    'timesheet_date'      => $date,
                    'comments'            => $row->reject_reason ?? '',
                    'status'              => $statusLabel,
                    'project_number'      => $row->project_number,
                    'assigned_to'         => $row->user ? $row->user->name : '',
                    'payment_status'      => $toggle,
                    'action'              => $action,
                ];
                $data[] = $nestedData;
            }
        }
        $json_data = array(
            "draw"            => intval($request->input('draw')),  
            "recordsTotal"    => intval($totalData),  
            "recordsFiltered" => intval($totalFiltered), 
            "data"            => $data   
        );
        return json_encode($json_data,true); 
    }
    
    public function CalculatorTimeSheetTotalHours($request){
        $start_time     = Carbon::createFromFormat('H:i', $request['start']);
        $end_time       = Carbon::createFromFormat('H:i',$request['finish']);
        $break          = strtotime($request['break']);
        $break_minutes  = round($break * 60); 
        $break_time     = CarbonInterval::minutes($request['break']); 
        $total_hours    = $end_time->diffInMinutes($start_time) / 60; 
        $total_hours    -= $break_minutes / 60;
        $unpaid_minutes  =  $unpaid_hours = 0; 
        if(!empty($request['unpaid_hours'])){
            $unpaid_hours    =  $request['unpaid_hours'];
            if (strpos($unpaid_hours, '.') !== false) {
                $unpaid_minutes = CarbonInterval::minutes((int)($unpaid_hours * 60))->totalMinutes;
                $unpaid_hours   = ($unpaid_minutes /60);
            } else {
                $unpaid_minutes = CarbonInterval::minutes((int)($unpaid_hours * 60))->totalMinutes;
                $unpaid_hours   = ($unpaid_minutes /60);
            }
        }else{
            $unpaid_hours  = 0;
        }
        $break_time  = ($break_minutes / 60);
        $response    = $total_hours + $unpaid_hours + $break_time;
        return $response;
    }

    public function TimeSheetExtraHourToCode($office_id,$request,$action){
        if(isset($request['hours_to_code']['hc'])){
            foreach ($request['hours_to_code']['hc'] as $key => $code) {
                if($action == 'insert'){
                    TimesheetOfficeExtraHours::create([
                    'tid' => $office_id->id,
                    'job_code'=>$request['job_code'],
                    'hours_to_code'=>$code,
                    'type'=>1,
                    ]);
                } elseif($action == 'update'){
                    $id        = $request['hours_to_code']['id'];
                    $timesheet =  TimesheetOfficeExtraHours::where(['tid'=>$office_id->id,'id'=>$id])->first();
                    $timesheet->update([
                        'tid' => $office_id->id,
                        'job_code'=>$request['job_code'],
                        'hours_to_code'=>$code,
                        'type'=>1,
                    ]);
                }
            }
        }
        if(isset($request['hours_to_code'])){
            if($action == 'insert'){
                if(isset($request['hours_to_code']['al']) && !empty($request['hours_to_code']['al'])){
                    TimesheetOfficeExtraHours::create([
                        'tid' => $office_id->id,
                        'job_code'=>$request['job_code'],
                        'hours_to_code'=>$request['hours_to_code']['al'],
                        'type'=>2,
                    ]);
                }
                if(isset($request['hours_to_code']['sl']) && !empty($request['hours_to_code']['sl'])){
                    TimesheetOfficeExtraHours::create([
                        'tid' => $office_id->id,
                        'job_code'=>$request['job_code'],
                        'hours_to_code'=>$request['hours_to_code']['sl'],
                        'type'=>3,
                    ]);
                }
            } else if($action == 'update'){
                if(isset($request['hours_to_code']['al_id'])){
                    $al_id        = $request['hours_to_code']['al_id'];
                    $timesheet =  TimesheetOfficeExtraHours::where(['tid'=>$office_id->id,'id'=>$al_id])->first();
                    if(isset($request['hours_to_code']['al']) && !empty($request['hours_to_code']['al'])){
                        $timesheet->update([
                        'tid' => $office_id->id,
                        'job_code'=>$request['job_code'],
                        'hours_to_code'=>$request['hours_to_code']['al'],
                        'type'=>2,
                        ]);
                    }
                }
                if(isset($request['hours_to_code']['sl']) && !empty($request['hours_to_code']['sl'])){
                    $sl_id        = $request['hours_to_code']['sl_id'];
                    $timesheet    =  TimesheetOfficeExtraHours::where(['tid'=>$office_id->id,'id'=>$sl_id])->first();
                    $timesheet->update([
                        'tid' => $office_id->id,
                        'job_code'=>$request['job_code'],
                        'hours_to_code'=>$request['hours_to_code']['sl'],
                        'type'=>3,
                    ]);
                }
            }
        }
    }

    public function ManagerOfficeWeekendDatatbale($request,$id){
        $columns        =     array( 
            0 =>'s_no', 
            1 =>'week_commencing', 
            2 =>'status', 
            3 =>'action', 
        );
        $limit            = $request->input('length');
        $start            = $request->input('start');
        $order            = 'id';
        $dir              = $request->input('order.0.dir');
        if(!empty($request->input('columns.1.search.value'))){  
            $search          =   $request->input('columns.1.search.value');
            $date            =   explode(",",$search);
            $start_date      =   \Carbon\Carbon::parse($date[0])->format('Y-m-d');
            $end_date        =   \Carbon\Carbon::parse($date[1])->format('Y-m-d');
            if(!empty($search)){
                $totalData    = TimesheetOffice::selectRaw('MIN(timesheet_date) AS start_date, MAX(timesheet_date) AS end_date')
                ->whereBetween('timesheet_date', [$start_date, $end_date])
                ->groupBy(DB::raw('WEEK(timesheet_date, 1)'))->orderBy('start_date')
                ->where(['user_id'=>$id,'created_by'=>Auth::user()->id])->get()->count();
                $timesheet = TimesheetOffice::selectRaw('MIN(timesheet_date) AS start_date, MAX(timesheet_date) AS end_date')
                ->whereBetween('timesheet_date', [$start_date, $end_date])
                ->whereRaw('WEEK(timesheet_date, 1) IS NOT NULL')
                ->groupBy(DB::raw('WEEK(timesheet_date, 1)'))
                ->orderBy('start_date');
            }
        } else {
            $totalData    = TimesheetOffice::selectRaw('MIN(timesheet_date) AS start_date, MAX(timesheet_date) AS end_date')
            ->groupBy(DB::raw('WEEK(timesheet_date, 1)'))->orderBy('start_date')
            ->where(['user_id'=>$id,'created_by'=>Auth::user()->id])->get()->count();
            $timesheet = TimesheetOffice::selectRaw('MIN(timesheet_date) AS start_date, MAX(timesheet_date) AS end_date')
            ->groupBy(DB::raw('WEEK(timesheet_date, 1)'))->orderBy('start_date');
        }
        $totalFiltered          = $totalData;
        $timesheet              = $timesheet ->offset($start)
        ->limit($limit)->where(['user_id'=>$id,'created_by'=>Auth::user()->id])->get();  
        $data = array();
        if(!empty($timesheet)){
            $i = 0;
            foreach ($timesheet as $row){
                $i++;
                $nestedData['s_no']  =   $i;
                if(!empty($search)){
                    $search          =   $request->input('columns.1.search.value');
                    $date            =   explode(",",$search);
                    $start_date      =   \Carbon\Carbon::parse($date[0])->format('Y-m-d');
                    $end_date        =   \Carbon\Carbon::parse($date[1])->format('Y-m-d');
                    $edit_url        =   route('manager.timesheet.office.weekend.edit',[$id,$start_date,$end_date]);
                    $show_url        =   route('manager.timesheet.office.weekend.view',[$id,$start_date,$end_date]);
                } else {
                    $edit_url        =   route('manager.timesheet.office.weekend.edit',[$id,$row->start_date,$row->end_date]);
                    $show_url        =   route('manager.timesheet.office.weekend.view',[$id,$row->start_date,$row->end_date]);
                }
                $timesheet_status  =  TimesheetOffice::where(['timesheet_date'=>$row->start_date,'user_id'=>$id])->first();
                $nestedData['week_commencing']  =   \Carbon\Carbon::parse($row->start_date)->format('d-m-Y').' to '.\Carbon\Carbon::parse($row->end_date)->format('d-m-Y');
                if($timesheet_status->status == 1){
                    $nestedData['action'] = "<a href='{$show_url}' data-toggle='tooltip' data-placement='top' title='Timesheet Weekend List'> <i class='fa-solid fa-eye'></i></a>";
                    $status = '<span class="to_approved">TO BE APPROVED</span>';
                } else if($timesheet_status->status == 2){
                    $nestedData['action'] = "<a href='{$show_url}' data-toggle='tooltip' data-placement='top' title='Timesheet Weekend List'> <i class='fa-solid fa-eye'></i></a><a href='{$edit_url}' data-toggle='tooltip' data-placement='top' title='Edit Timesheet Weekend'> <i class='fa-solid fa-pencil'></i></a>";
                    $status = '<span class="is_draft">IN DRAFT</span>';
                } else if($timesheet_status->status == 3){
                    $nestedData['action'] = "<a href='{$show_url}' data-toggle='tooltip' data-placement='top' title='Timesheet Weekend List'> <i class='fa-solid fa-eye'></i></a>";
                    $status = '<span class="approved">APPROVED</span>';
                } 
                $nestedData['status']             = $status;
                $data[]                           = $nestedData;
            }
        }
        $json_data  = array(
            "draw"            => intval($request->input('draw')),  
            "recordsTotal"    => intval($totalData),  
            "recordsFiltered" => intval($totalFiltered), 
            "data"            => $data   
        );
        return json_encode($json_data,true); 
    }

    public function ManagerInsertFieldUserTimesheet($date,$id,$assigned_to,$request){
        $data = [
            'user_id'           =>  $id,
            'assigned_to'       =>  $assigned_to,
            'travel_allowance'  =>  0,
            'lafa_allowance'    =>  0,
            'timesheet_date'    =>  $date
        ];
        $timesheet = Timesheets::where('timesheet_date',$date)->first();
        if($timesheet)
        {
            $timesheet->update($data);
        } else {
            $timesheet = Timesheets::create($data);
        }
        if($timesheet){
            if(isset($request)) {
                $dailySummariryData = [
                    'tid'           =>  $timesheet->id,
                    'project_id'    =>  1,
                    'rl_hours'      =>  $request['regular_hour'],
                    'project_code'  =>  1,
                    'sl_hours'      =>  0,
                    'al_hours'      =>  0,
                    'unpaid_hours'  =>  ($request['unpaid_hours'] !== null) ? $request['unpaid_hours'] : 0,
                    'total_hours'   =>  $request['regular_hour'],
                ];
                $timesheetDailySummaries = TimesheetDailySummaries::where(['tid'=>$timesheet->id])->first();
                if($timesheetDailySummaries){
                    $timesheetDailySummaries->update($dailySummariryData);
                } else {
                    TimesheetDailySummaries::create($dailySummariryData);
                }
                $job_id        = $request['job_code'];
                $jobTimesheets = JobTimesheets::where(['job_start_date'=>$date,'tid'=>$timesheet->id])->first();
                if($jobTimesheets){
                    $jobTimesheets->update([
                    'tid'               => $timesheet->id,
                    'job_id'            => 1,
                    'job_start_date'    => $date,
                    'job_start_time'    => $request['start'],
                    'job_on_break'      => $request['break'],
                    'job_off_break'     => $request['break'],
                    'job_finish_time'   => $request['finish'],
                ]);
                } else {
                    JobTimesheets::create([
                        'tid'               => $timesheet->id,
                        'job_id'            => 1,
                        'job_start_date'    => $date,
                        'job_start_time'    => $request['start'],
                        'job_on_break'      => $request['break'],
                        'job_off_break'     => $request['break'],
                        'job_finish_time'   => $request['finish'],
                    ]);
                }
            }
            return $timesheet->id;
        }
    }
}