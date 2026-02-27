<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\{User,Timesheets,TimesheetStatus,TimesheetOffice,TimesheetOfficeWeekendStatus};
use Illuminate\Http\Request;
use DB;

class TimesheetController extends Controller
{
    public function index(){
      $officeSheet_weekend_count = TimesheetOffice::selectRaw('MIN(timesheet_date) AS start_date, MAX(timesheet_date) AS end_date')
      ->where('status', 1)
      ->groupBy(DB::raw('WEEK(timesheet_date, 1)'))
      ->orderBy('start_date')
      ->get()
      ->count();
        return view('admin.timesheet.index',compact('officeSheet_weekend_count'));
    }
    
    public function TimesheetOfficeDatatable(Request $request){
        $columns        =     array( 
            0 =>'s_no', 
            1 =>'week_commencing', 
            2 =>'status', 
            3 =>'action', 
        );
      	$limit            = $request->input('length');
      	$start            = $request->input('start');
      	//$order            = $columns[$request->input('order.0.column')];
      	$order            = 'id';
      	$dir              = $request->input('order.0.dir');
      	if(!empty($request->input('columns.1.search.value'))){  
			$search          =   $request->input('columns.1.search.value');
			$date            =   explode(",",$search);
			$start_date      =   \Carbon\Carbon::parse($date[0])->format('Y-m-d');
			$end_date        =   \Carbon\Carbon::parse($date[1])->format('Y-m-d');
			if(!empty($search)){
				$totalData       =TimesheetOffice::selectRaw('MIN(timesheet_date) AS start_date, MAX(timesheet_date) AS end_date')
				->whereBetween('timesheet_date', [$start_date, $end_date])
				->groupBy(DB::raw('WEEK(timesheet_date, 1)'))->orderBy('start_date')
				->where(['status'=>1])->get()->count();
			$timesheet = TimesheetOffice::selectRaw('MIN(timesheet_date) AS start_date, MAX(timesheet_date) AS end_date')
			->whereBetween('timesheet_date', [$start_date, $end_date])
			->whereRaw('WEEK(timesheet_date, 1) IS NOT NULL')
			->groupBy(DB::raw('WEEK(timesheet_date, 1)'))
			->orderBy('start_date');
			}
		}else{
			$totalData       =TimesheetOffice::selectRaw('MIN(timesheet_date) AS start_date, MAX(timesheet_date) AS end_date')
			->groupBy(DB::raw('WEEK(timesheet_date, 1)'))->orderBy('start_date')
			->where(['status'=>1])->get()->count();
			$timesheet = TimesheetOffice::selectRaw('MIN(timesheet_date) AS start_date, MAX(timesheet_date) AS end_date')
			->groupBy(DB::raw('WEEK(timesheet_date, 1)'))->orderBy('start_date');
		}
		$totalFiltered          = $totalData;
		$timesheet              = $timesheet ->offset($start)
		->limit($limit)->where(['status'=>1])->get(); 
		$data = array();
      	if(!empty($timesheet)){
          	$i = 0;
          	foreach ($timesheet as $row){
				$i++;
				$nestedData['s_no']             =   $i;
				$timesheet  =  TimesheetOffice::where(['timesheet_date'=>$row->start_date])->first();
				$id         = $timesheet->user_id;
				if(!empty($search)){
					$search          =   $request->input('columns.1.search.value');
					$date            =   explode(",",$search);
					$start_date      =   \Carbon\Carbon::parse($date[0])->format('Y-m-d');
					$end_date        =   \Carbon\Carbon::parse($date[1])->format('Y-m-d');
					$action_url      =   route('admin.timesheet.office.weekend.approval',[$id,$start_date,$end_date]);
					$show_url        =   route('admin.timesheet.office.weekend.show',[$id,$start_date,$end_date]);
				}else{
					$action_url      =   route('admin.timesheet.office.weekend.approval',[$id,$row->start_date,$row->end_date]);
					$show_url        =   route('admin.timesheet.office.weekend.show',[$id,$row->start_date,$row->end_date]);
				}
				$nestedData['week_commencing']  =   \Carbon\Carbon::parse($row->start_date)->format('d-m-Y').' to '.\Carbon\Carbon::parse($row->end_date)->format('d-m-Y');
				if($timesheet->status == 1){
					$nestedData['action']           =  "<a href='{$show_url}' data-toggle='tooltip' data-placement='top' title='Timesheet Weekend List'> <i class='fa-solid fa-eye'></i></a><a href='{$action_url}' data-toggle='tooltip' data-placement='top' title='Approval Timesheet Weekend'> <i class='fa-solid fa-list-check'></i></a>";
					$status                         = '<span class="to_approved">TO BE APPROVED</span>';
				} else if($timesheet->status == 2){
					$nestedData['action']           =  "<a href='{$show_url}' data-toggle='tooltip' data-placement='top' title='Timesheet Weekend List'> <i class='fa-solid fa-eye'></i></a></a>";
					$status                         = '<span class="is_draft">IN DRAFT</span>';
				}else if($timesheet->status == 3){
					$nestedData['action']           =  "<a href='{$show_url}' data-toggle='tooltip' data-placement='top' title='Timesheet Weekend List'> <i class='fa-solid fa-eye'></i></a>";
					$status                         = '<span class="approved">APPROVED</span>';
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

    public function show($id,$start,$end){
        $check_weekend_s_date       =  TimesheetOffice::where('timesheet_date',$start)->count();
        $check_weekend_e_date       =  TimesheetOffice::where('timesheet_date',$end)->count();
        $timesheetOffice            =  TimesheetOffice::whereBetween('timesheet_date', [$start,$end])->get()->toArray();
        $administators = User::whereHas('roles', function($q){
							$q->where('id', 1);
						})->get();
        if($timesheetOffice){
           return view('admin.timesheet.show',compact('timesheetOffice','administators','id','start','end','check_weekend_s_date','check_weekend_e_date'));
        }else{
            abort(404, "Weekend timesheet not found");
        }
    }

    public function approval($id,$start,$end){
        $check_weekend_s_date       =  TimesheetOffice::where('timesheet_date',$start)->count();
        $check_weekend_e_date       =  TimesheetOffice::where('timesheet_date',$end)->count();
        $timesheetOffice            =  TimesheetOffice::whereBetween('timesheet_date', [$start,$end])->get()->toArray();
        $administators= User::whereHas('roles', function($q){
                            $q->where('id', 1);
                        })->get();
        if($timesheetOffice){
           return view('admin.timesheet.timesheet_office_action',compact('timesheetOffice','administators','id','start','end','check_weekend_s_date','check_weekend_e_date'));
        }else{
            abort(404, "Weekend timesheet not found");
        }
    }

    public function SaveApproval(Request $request,$id,$start,$end){
        $this->validate($request, [
            'approval_by'           => 'required',
            'approval_date'         => 'required|date',
            'message'               => 'required',
            'user_signature'        => 'required:mimes:png,jpg,jpeg',
        ]);
        $approval_date          =  \Carbon\Carbon::parse($request->approval_date)->format('Y-m-d');
        $weekend_start_date     =  \Carbon\Carbon::parse($start)->format('Y-m-d');
        $weekend_end_date       =  \Carbon\Carbon::parse($end)->format('Y-m-d');
        $user_id                =   Auth::user()->id;
        if($request->hasFile('user_signature')) {
            $fileName                    = time().'_'.$request->user_signature->getClientOriginalName();
            $path                        = $request->file('user_signature')->store('public/timesheet/media/'.$id);
            $signature                   = basename($path);
        }
        $data                   =   [
            'weekend_start_date'    =>  $weekend_start_date,
            'weekend_end_date'      =>  $weekend_end_date,
            'approval_date'         =>  $approval_date,
            'action_by'             =>  $request->approval_by,
            'comment'               =>  $request->message ?? '',
            'created_by'            =>  $user_id,
            'user_id'               =>  $id,
            'signature'             =>  $signature ?? '',
            'status'                =>  1,
        ];
        TimesheetOfficeWeekendStatus::create($data);
        $timesheets             =  TimesheetOffice::whereBetween('timesheet_date', [$weekend_start_date, $weekend_end_date])->get()->map->only('tid', 'signature','created_by');
        foreach($timesheets as $timesheet){
            TimesheetOffice::where('tid',$timesheet['tid'])->update(['status'=>3]);
            $count = TimesheetStatus::where('tid_id',$timesheet['tid'])->count();
            if($count == 0){
                Timesheets::where('id',$timesheet['tid'])->update(['status'=>1]);
                TimesheetStatus::create([
                    'tid_id'=>$timesheet['tid'],
                    'approved_date'=>$approval_date,
                    'signature'=>$timesheet['signature'],
                    'action_by'=>$timesheet['created_by'],
                    'comment'=> $request->message ?? '',
                    'status'=>1
                ]);
            }
        }
        return redirect()->route('admin.office.timesheet.list')->with('success','Weekend timesheet approval successfully');
    }

    public function getApprovalTimesheet(){
        $officeSheet_weekend_count  =   TimesheetOffice::selectRaw('MIN(timesheet_date) AS start_date, MAX(timesheet_date) AS end_date')
        ->groupBy(DB::raw('WEEK(timesheet_date, 1)'))->orderBy('start_date')
        ->where('status',3)
        ->get()->count();
        return view('admin.timesheet.approval_timesheet',compact('officeSheet_weekend_count'));
    }

    public function TimesheetOfficeApprovalDatatable(Request $request){
        $columns = array( 
            0 =>'s_no', 
            1 =>'week_commencing', 
            2 =>'status', 
            3 =>'action', 
        );
      $limit            = $request->input('length');
      $start            = $request->input('start');
      //$order            = $columns[$request->input('order.0.column')];
      $order            = 'id';
      $dir              = $request->input('order.0.dir');
      if(!empty($request->input('columns.1.search.value'))){  
        $search          =   $request->input('columns.1.search.value');
        $date            =   explode(",",$search);
        $start_date      =   \Carbon\Carbon::parse($date[0])->format('Y-m-d');
        $end_date        =   \Carbon\Carbon::parse($date[1])->format('Y-m-d');
        if(!empty($search)){
            $totalData       =TimesheetOffice::selectRaw('MIN(timesheet_date) AS start_date, MAX(timesheet_date) AS end_date')
            ->whereBetween('timesheet_date', [$start_date, $end_date])
            ->groupBy(DB::raw('WEEK(timesheet_date, 1)'))->orderBy('start_date')
            ->where(['status'=>3])->get()->count();
          $timesheet = TimesheetOffice::selectRaw('MIN(timesheet_date) AS start_date, MAX(timesheet_date) AS end_date')
          ->whereBetween('timesheet_date', [$start_date, $end_date])
          ->whereRaw('WEEK(timesheet_date, 1) IS NOT NULL')
          ->groupBy(DB::raw('WEEK(timesheet_date, 1)'))
          ->orderBy('start_date');
        }
      }else{
        $totalData       =TimesheetOffice::selectRaw('MIN(timesheet_date) AS start_date, MAX(timesheet_date) AS end_date')
        ->groupBy(DB::raw('WEEK(timesheet_date, 1)'))->orderBy('start_date')
        ->where(['status'=>3])->get()->count();
        $timesheet = TimesheetOffice::selectRaw('MIN(timesheet_date) AS start_date, MAX(timesheet_date) AS end_date')
        ->groupBy(DB::raw('WEEK(timesheet_date, 1)'))->orderBy('start_date');
      }
      $totalFiltered          = $totalData;
      $timesheet              = $timesheet ->offset($start)
      ->limit($limit)->where(['status'=>3])->get(); 
      $data = array();
        if(!empty($timesheet)){
            $i = 0;
            foreach ($timesheet as $row){
                $i++;
                $nestedData['s_no']             =   $i;
                $timesheet  =  TimesheetOffice::where(['timesheet_date'=>$row->start_date])->first();
                $id         = $timesheet->user_id;
                if(!empty($search)){
                    $search          =   $request->input('columns.1.search.value');
                    $date            =   explode(",",$search);
                    $start_date      =   \Carbon\Carbon::parse($date[0])->format('Y-m-d');
                    $end_date        =   \Carbon\Carbon::parse($date[1])->format('Y-m-d');
                    $action_url      =   route('admin.timesheet.office.weekend.approval',[$id,$start_date,$end_date]);
                    $show_url        =   route('admin.timesheet.office.weekend.show',[$id,$start_date,$end_date]);
                }else{
                    $action_url      =   route('admin.timesheet.office.weekend.approval',[$id,$row->start_date,$row->end_date]);
                    $show_url        =   route('admin.timesheet.office.weekend.show',[$id,$row->start_date,$row->end_date]);
                }
                $nestedData['week_commencing']  =   \Carbon\Carbon::parse($row->start_date)->format('d-m-Y').' to '.\Carbon\Carbon::parse($row->end_date)->format('d-m-Y');
                if($timesheet->status == 1){
                    $nestedData['action']           =  "<a href='{$show_url}' data-toggle='tooltip' data-placement='top' title='Timesheet Weekend List'> <i class='fa-solid fa-eye'></i></a><a href='{$action_url}' data-toggle='tooltip' data-placement='top' title='Approval Timesheet Weekend'> <i class='fa-solid fa-list-check'></i></a>";
                    $status                         = '<span class="to_approved">TO BE APPROVED</span>';
                } else if($timesheet->status == 2){
                $nestedData['action']           =  "<a href='{$show_url}' data-toggle='tooltip' data-placement='top' title='Timesheet Weekend List'> <i class='fa-solid fa-eye'></i></a></a>";
                $status                         = '<span class="is_draft">IN DRAFT</span>';
                }else if($timesheet->status == 3){
                $nestedData['action']           =  "<a href='{$show_url}' data-toggle='tooltip' data-placement='top' title='Timesheet Weekend List'> <i class='fa-solid fa-eye'></i></a>";
                $status                         = '<span class="approved">APPROVED</span>';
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
}

