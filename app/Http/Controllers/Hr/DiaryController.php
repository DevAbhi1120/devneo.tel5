<?php

namespace App\Http\Controllers\Hr;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\{User,Projects,SupplierCategories,Assets,ProjectMaterials,DiaryLabourCodes,DiaryLabours,DiaryPlants,DiaryPlantsCodes,DiaryMaterials,DiaryMaterialCodes,DiaryStatus,Units,SubcontractorNameList,SubcontractorTypeWork,DiaryForms,DiarySubcontractors,DiarySubcontractorCodes,DiaryProducts,DiaryProductCategories,DiaryMinorPlant,DailyFormVisitor,LabourLeaveCode,ProjectCodeCategories};
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use App\Http\Traits\{UserTrait};

class DiaryController extends Controller
{
    use UserTrait;
    public function index(){
        $role                  = Auth::user()->roles->first();
        $role_id               = $role->id;
        $assigned_user_roles   = [4,8,7];
        if(in_array($role_id,$assigned_user_roles))
        {
            $count = DiaryLabours::select('diary_date', 'submitted_by')
                ->groupBy('diary_date', 'submitted_by')
                ->union(DiaryMaterials::select('diary_date', 'submitted_by')->groupBy('diary_date', 'submitted_by'))
                ->union(DiaryPlants::select('diary_date', 'submitted_by')->groupBy('diary_date', 'submitted_by'))
                ->get()->count();
        }else{
            $count = DiaryLabours::select('diary_date', 'submitted_by')
                ->where('created_by',Auth::user()->id)
                ->groupBy('diary_date', 'submitted_by')
                ->union(DiaryMaterials::select('diary_date', 'submitted_by')->groupBy('diary_date', 'submitted_by'))
                ->union(DiaryPlants::select('diary_date', 'submitted_by')->groupBy('diary_date', 'submitted_by'))
                ->get()->count();
        }
        return view('hr.diary.index',compact('count'));
    }

    public function add()
    {
        $timestamp              = now()->format('YmdHis');
        $randomDigits           = Str::random(7);
        $uuid                   = $timestamp . $randomDigits;
        $project_manager        = Auth::user()->id;
        $project_count          = Projects::where('project_manager',$project_manager)->count();
        $project_data           = Projects::select('id', 'project_name')->where('status', 1)->get();
        $assigned_user_roles    = [4,8,7];
        $assigned_to       = $this->getFieldUser([4,8,7],'');
        return view('hr.diary.add',compact('project_count','uuid','assigned_user_roles','project_data','assigned_to'));
    }

    public function create($date,$user_id,$uid)
    {
        $project_id = getProjectDetailsFromUrl()['project_id'];
        $project_name = getProjectDetailsFromUrl()['product_name'];
        $diary_date   = \Carbon\Carbon::parse($date)->format('Y-m-d');
        $count        = DiaryStatus::where(['created_by'=>Auth::user()->id])->where(['diary_date'=>$diary_date,'submitted_by'=>$user_id,'diary_id'=>$uid])->count();
        $assigned_user_roles = [4,8,7];
        return view('hr.diary.create',compact('date','user_id','count','uid','assigned_user_roles','project_name'));
    }

    public function getSubmittedUser(Request $request)
    {
       if(isset($request['query']) && !empty($request['query'])){
            $field       = $this->getFieldUser([4,8,7],$request['query']);
            return $field;
        }
    }

    public function getLabourNeoLatestRecord(Request $request)
    {
        $diaryDate = $request->get('dairy_date');
        $diaryDate =  isset($diaryDate) && $diaryDate ? date('Y-m-d', strtotime($diaryDate)) : '';

        $diaryRecord = DiaryLabours::select('diary_id','project_id','diary_date')
                           ->where('labour_type', 1)
                           ->where('diary_date', $diaryDate)
                           ->orderBy('diary_id', 'desc') 
                           ->first();
        $previousUrl = url()->previous();
        if (strpos($previousUrl, '-') !== false) { 
            $project_id = isset($diaryRecord->project_id) && $diaryRecord->project_id ? $diaryRecord->project_id : null; 
        } else {
            $project_id = null; 
        }
        $diary_id = isset($diaryRecord->diary_id) && $diaryRecord->diary_id ? $diaryRecord->diary_id : null; 
        $latestRecord = DiaryLabours::where('labour_type', 1)
                        ->where('diary_id', $diary_id)
                        ->where('project_id',$project_id)
                        ->where('diary_date', $diaryDate)
                        ->with('hourcode')
                        ->get();
        if ($latestRecord) {
            return response()->json($latestRecord);
        } else {
            return response()->json(['message' => 'No record found'], 404);
        }
    }

    public function getLabourHireLatestRecord(Request $request)
    {
        $diaryDate = $request->get('dairy_date');
        $diaryDate =  isset($diaryDate) && $diaryDate ? date('Y-m-d', strtotime($diaryDate)) : '';
        $diaryRecord = DiaryLabours::select('diary_id','project_id','diary_date')
                           ->where('labour_type', 2)
                           ->where('diary_date', $diaryDate)
                           ->orderBy('diary_id', 'desc') 
                           ->first();
        $previousUrl = url()->previous();
        if (strpos($previousUrl, '-') !== false) { 
            $project_id = isset($diaryRecord->project_id) && $diaryRecord->project_id ? $diaryRecord->project_id : null; 
        } else {
            $project_id = null; 
        }
        $diary_id = isset($diaryRecord->diary_id) && $diaryRecord->diary_id ? $diaryRecord->diary_id : null; 
        $latestRecord = DiaryLabours::where('labour_type', 2)
                            ->with('hourcode')
                            ->where('project_id',$project_id)
                            ->where('diary_date', $diaryDate)   
                            ->where('diary_id', $diary_id)
                            ->get();
        if ($latestRecord) {
            return response()->json($latestRecord);
        } else {
            return response()->json(['message' => 'No record found'], 404);
        }
    }

    public function labourCreate($date,$user_id,$type,$uid)
    {
        $count              = CountDiaryLabourCount($date,$user_id,$type,$uid);
        $projects           = Projects::get()->map->only('project_number', 'id');
        $suppliers          = SupplierCategories::get()->map->only('name', 'id');
        $carbonDate = Carbon::parse($date);
        $user=Auth::user();
        $day = $carbonDate->format('l');
        if($type == 1){
            $employees      = $this->getuserByRole(6);
            $labourLeaveCode = LabourLeaveCode::where('type', 'like', '%neo_labour%')->where('status',1)->get();
            return view('hr.diary.labour_neo_create',compact('projects','type','employees','date','user_id','count','uid','user','day','labourLeaveCode'));
        }else if($type == 2){
            $employees      = $this->getNeoHireUsers();
            $labourLeaveCode = LabourLeaveCode::where('type', 'like', '%labour_hire%')->where('status',1)->get();
            return view('hr.diary.labour_hire_create',compact('projects','type','suppliers','employees','date','user_id','count','uid','user','day','labourLeaveCode'));
        }
    }
    public function labourStore(Request $request,$date,$user_id,$type,$uid)
    {
        $projectData = getProjectDetailsFromUrl();
        if (isset($request->labour) && is_array($request->labour)) {
            $labour = $request->labour;
            if(!empty($request->submit)){
                $status     = 1;
            }
            else if(!empty($request->save_draft)){
                $status     = 7;
            }
            foreach ($labour['name'] as $index => $name) {
                $startTime      = $labour['start_time'][$index];
                $breakTime      = $labour['break_time'][$index];
                $hour           = $labour['hour'][$index];
                $finish         = $labour['finish'][$index];
                $code           = $labour['code'];
                $codeHour       = $labour['code_hour'];
                $travel         = $labour['travel'][$index] ?? null;
                $supplier       = '';
                if($type == 2){
                    $supplier   = $labour['supplier'][$index];
                }
                if($type == 1){
                    $data = [
                        'employee_id'   => $name,
                        'start_time'    => $startTime,
                        'break_time'    => $breakTime,
                        'hour'          => $hour,
                        'finish'        => $finish,
                        'travel'        => $travel,
                        'diary_date'    => Carbon::parse($date)->format('Y-m-d'),
                        'submitted_by'  => $user_id,
                        'labour_type'   => $type,
                        'created_by'    => Auth::user()->id,
                        'notes'         => $request->notes ?? '',
                        'diary_id'      => $projectData['diaryId'] ?? '',
                        'project_id'    => $projectData['project_id'] ?? '',
                        'status'        => $status
                    ];
                }else if($type == 2){
                    $data           = [
                        'employee_id'   => $name,
                        'start_time'    => $startTime,
                        'break_time'    => $breakTime,
                        'hour'          => $hour,
                        'finish'        => $finish,
                        'travel'        => $travel,
                        'diary_date'    => Carbon::parse($date)->format('Y-m-d'),
                        'submitted_by'  => $user_id,
                        'supplier_id'   => $supplier,
                        'labour_type'   => $type,
                        'created_by'    => Auth::user()->id,
                        'notes'         => $request->notes ?? '',
                        'diary_id'      => $projectData['diaryId'] ?? '',
                        'project_id'    => $projectData['project_id'] ?? '',
                        'status'        => $status
                    ];
                }
                $diary          = DiaryLabours::create($data);
                foreach($labour['code_hour'][$index][1] as $key=>$item){
                    $code_id    =   $labour['code'][$index][$key];
                    $data1      = [
                        'code_id'   =>  $code_id,
                        'hour'      =>  $item,
                        'did'       =>  $diary->id
                    ];
                    DiaryLabourCodes::create($data1);
                }
            }
            return redirect()->route('hr.diary.labour.list',[$type,$uid])
            ->with('success','Labour diary created successfully');
        }
    }

    public function LabourList($type,$uid)
    {
        $dataUid = getProjectDetailsFromUrl()['diaryId'];
        $count = DiaryLabours::with('hourcode')
        ->where('labour_type', $type)
        ->where('created_by',Auth::user()->id)
        ->where('diary_id',$uid)
        ->orderBy('diary_date')
        ->count();
        return view('hr.diary.labour_diary_list',compact('type','count','uid'));
    }

    public function LabourDataTableList(Request $request,$type,$uid){
        $columns = array(
            0 =>'s_no',
            1 =>'diary_date',
            2 =>'submitted_by',
            3 =>'status',
            4 =>'action',
        );
        $dataUid = getProjectDetailsFromUrl()['diaryId'];                        
        $limit            = $request->input('length');
        $start            = $request->input('start');
        $order            = $columns[$request->input('order.0.column')];
        $dir              = $request->input('order.0.dir');
        $count            = DiaryLabours::with('hourcode')->where('labour_type', $type)->where('diary_id', $dataUid)->where('created_by',Auth::user()->id);
        $diarylabours     = DiaryLabours::with('hourcode')->where('labour_type', $type)->where('diary_id', $dataUid)->where('created_by',Auth::user()->id);
        if(!empty($request->input('columns.1.search.value'))){
            $search          =   $request->input('columns.1.search.value');
            if(!empty($search)){
                $diary_date =  \Carbon\Carbon::parse($search)->format('Y-m-d');
                $diarylabours->whereDate('diary_date', $diary_date);
                $count->whereDate('diary_date', $diary_date);
            }
        }
        if(!empty($request->input('columns.2.search.value'))){
            $search          =   $request->input('columns.2.search.value');
            if(!empty($search)){
                $diarylabours->whereHas('user', function ($query) use ($search) {
                    $query->where('name', 'like', "%$search%");
                });
                $count->whereHas('user', function ($query) use ($search) {
                    $query->where('name', 'like', "%$search%");
                });
            }
        }
        if(!empty($request->input('columns.3.search.value'))){
            $search          =   $request->input('columns.3.search.value');
            if(!empty($search)){
                if($search == 1)
                {
                    $diarylabours->where('status', $search);
                    $diarylabours->orWhere('status', 7);
                    $count->where('status', $search);
                    $count->orWhere('status', 7);
                }else{
                    $diarylabours->where('status', $search);
                    $count->where('status', $search);
                }
            }
        }
        $totalData              = $count->get()->groupBy('submitted_by', 'diary_date')->count();
        $totalFiltered          = $count->get()->groupBy('submitted_by', 'diary_date')->count();
        $diarylabours           = $diarylabours->offset($start)
        ->orderBy($order,$dir)
        ->groupBy('submitted_by', 'diary_date')
        ->limit($limit)->get();
        $data = array();
        if(!empty($diarylabours)){
            $i = 0;
            foreach ($diarylabours as $row){
                $i++;
                $date                               =  \Carbon\Carbon::parse($row->diary_date)->format('d-m-Y');
                if($row->status == 1){
                    $status                         = '<span class="pending">Pending</span>';
                }else if($row->status == 2){
                    $status                         = '<span class="approved">Approved</span>';
                }else if($row->status == 3){
                    $status                         = '<span class="processed">Processed</span>';
                }else if($row->status == 4){
                    $status                         = '<span class="paid">Paid</span>';
                }else if($row->status == 5){
                    $status                         = '<span class="overdue">Overdue</span>';
                }else if($row->status == 6){
                    $status                         = '<span class="part-paid">Part-Paid</span>';
                }else if($row->status == 7){
                    $status                         = '<span class="pending">Pending</span>';
                }
                if($type == 1){
                    $formName = 'Neo';
                }else if($type == 2){
                    $formName = 'Hire';
                }
                $edit_url = '';
                if($row->status == 7){
                    $route_url       =   route('hr.diary.labour.edit',[$date,$row->submitted_by,$type,$dataUid]);
                    $edit_url        =  "<a href='{$route_url}' data-toggle='tooltip' data-placement='top' title='Edit Labour {$formName}'> <i class='fa-solid fa-pencil'></i></a>";
                }
                $s_url               =  route('hr.diary.labour.show',[$date,$row->submitted_by,$type,$dataUid]);
                $show_url            =  " <a href='{$s_url}' data-toggle='tooltip' data-placement='top' title='View Labour {$formName}'> <i class='fa-solid fa-eye'></i></a>";
                $nestedData['s_no']                                 =   $i;
                $nestedData['diary_date']                           =   $date;
                $nestedData['submitted_by']                         =   getUserName($row->submitted_by);
                $nestedData['status']                               =   $status;
                $nestedData['action']                               =   $edit_url.$show_url;
                $data[]                                             =   $nestedData;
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

    public function labourEdit($date,$user_id,$type,$uid){
        $count              = CountDiaryLabourCount($date,$user_id,$type,$uid);
        $projects           = Projects::get()->map->only('project_number', 'id');
        $suppliers          = SupplierCategories::get()->map->only('name', 'id');
        $diary_date         = \Carbon\Carbon::parse($date)->format('Y-m-d');
        $diarylabours       = DiaryLabours::with('hourcode')->where(['labour_type'=>$type,'created_by'=>Auth::user()->id])->where(['diary_date'=>$diary_date,'submitted_by'=>$user_id,'diary_id'=>$uid])->get();
        $carbonDate = Carbon::parse($date);
        $user=Auth::user();
        $day = $carbonDate->format('l');
        if($type == 1 && $diarylabours){
            $employees          = $this->getuserByRole(6);
            $labourLeaveCode = LabourLeaveCode::where('type', 'like', '%neo_labour%')->where('status',1)->get();
            return view('hr.diary.labour_neo_edit',compact('projects','type','employees','date','user_id','diarylabours','uid','labourLeaveCode','user','day','count'));
        }else if($type == 2 && $diarylabours){
            $employees          = $this->getNeoHireUsers();
            $labourLeaveCode = LabourLeaveCode::where('type', 'like', '%labour_hire%')->where('status',1)->get();
            return view('hr.diary.labour_hire_edit',compact('projects','type','suppliers','employees','date','user_id','diarylabours','uid','labourLeaveCode','user','day','count'));
        }
    }

    public function labourShow($date,$user_id,$type,$uid){
        $projects           = Projects::get()->map->only('project_number', 'id');
        $suppliers          = SupplierCategories::get()->map->only('name', 'id');
        $employees          = $this->getuserByRole(6);
        if (strtotime($date) !== false) {
            $diary_date            = \Carbon\Carbon::parse($date)->format('Y-m-d');
            $role                  = Auth::user()->roles->first();
            $role_id               = $role->id;
            $assigned_user_roles   = [4,8,7];
            if(in_array($role_id,$assigned_user_roles)){
                $diarylabours       = DiaryLabours::with('hourcode','supplier')->where(['labour_type'=>$type,'diary_date'=>$diary_date,'diary_id'=>$uid])->get();
	        }else{
                $diarylabours       = DiaryLabours::with('hourcode','supplier')->where(['labour_type'=>$type])->where(['diary_date'=>$diary_date,'submitted_by'=>$user_id,'diary_id'=>$uid])->get();
            }

            if($type == 1 && $diarylabours){
                $labourLeaveCode = LabourLeaveCode::where('type', 'like', '%neo_labour%')->where('status',1)->get();
                return view('hr.diary.labour_neo_show',compact('projects','type','employees','date','user_id','diarylabours','uid','labourLeaveCode'));
            }else if($type == 2 && $diarylabours){
                $labourLeaveCode = LabourLeaveCode::where('type', 'like', '%labour_hire%')->where('status',1)->get();
                return view('hr.diary.labour_hire_show',compact('projects','type','suppliers','employees','date','user_id','diarylabours','uid','labourLeaveCode'));
            }else{
                abort(401, "Labour not found");
            }
        }else{
            abort(401, "Labour not found");
        }
    }

    public function labourUpdate(Request $request, $date, $user_id, $type, $uid)
    {

        $projectData = getProjectDetailsFromUrl(); // Fetch project details
        
        if (!isset($request->labour) || !is_array($request->labour)) {
            return redirect()->route('hr.diary.labour.list', [$type, $uid])
            ->with('error', 'Invalid Labour data.');
        }
        
        $labour = $request->labour;
        $diary_date = Carbon::parse($date)->format('Y-m-d');

        $status = !empty($request->submit) ? 1 : (!empty($request->save_draft) ? 7 : $diarylabour->status);

        foreach ($labour['name'] as $index => $name) {

                    $startTime = $labour['start_time'][$index];
                    $breakTime = $labour['break_time'][$index];
                    $hour = $labour['hour'][$index];
                    $finish = $labour['finish'][$index];
                    $allowance = $labour['allowance'][$index] ?? 0;
                    $travel = $labour['travel'][$index] ?? null;
                    $supplier = $type == 2 ? ($labour['supplier'][$index] ?? '') : '';


                    $data = [
                        'employee_id' => $name,
                        'start_time' => $startTime,
                        'break_time' => $breakTime,
                        'hour' => $hour,
                        'allowance' => $allowance,
                        'finish' => $finish,
                        'travel' => $travel,
                        'diary_date' => $diary_date,
                        'submitted_by' => $user_id,
                        'labour_type' => $type,
                        'created_by' => Auth::user()->id,
                        'notes' => $request->notes ?? '',
                        'diary_id' => $projectData['diaryId'] ?? '',
                        'project_id' => $projectData['project_id'] ?? '',
                        'status' => $status
                    ];
                    if ($type == 2) {
                        $data['supplier_id'] = $supplier;
                    }


                  $diary =  DiaryLabours::updateOrCreate(
                    [
                        'diary_id'    => $uid,
                        'employee_id' => $name,
                        'start_time'  => $startTime,
                    ], 
                    $data
                );


                if (isset($labour['code_hour'][$index][1])) {
                    // Delete previous codes for this diary entry
                    DiaryLabourCodes::where('did', $diary->id)->delete();

                    foreach ($labour['code_hour'][$index][1] as $key => $item) {
                        $code_id = $labour['code'][$index][0] ?? null;

                        if ($code_id) {
                            DiaryLabourCodes::create([
                                'code_id' => $code_id,
                                'hour' => $item,
                                'did' => $diary->id
                            ]);
                        }
                    }
                }

            }
        return redirect()->route('hr.diary.labour.list', [$type, $uid])
            ->with('success', 'Labour diary updated successfully');
    }

    public function getDryPlantLatestRecord(Request $request)
    {
        $diaryDate = $request->get('dairy_date');
        $diaryDate =  isset($diaryDate) && $diaryDate ? date('Y-m-d', strtotime($diaryDate)) : '';

        $diaryRecord = DiaryPlants::select('diary_id','project_id','diary_date')
                            ->where('diary_date', $diaryDate)
                            ->orderBy('diary_id', 'desc') 
                            ->first();
        $previousUrl = url()->previous();
        if (strpos($previousUrl, '-') !== false) { 
            $project_id = isset($diaryRecord->project_id) && $diaryRecord->project_id ? $diaryRecord->project_id : null; 
        } else {
            $project_id = null; 
        }
        $diary_id = isset($diaryRecord->diary_id) && $diaryRecord->diary_id ? $diaryRecord->diary_id : null; 
        $latestRecord = DiaryPlants::with('hourqty')
                            ->where('project_id',$project_id)
                            ->where('diary_date', $diaryDate)   
                            ->where('diary_id', $diary_id)
                            ->get();
        if ($latestRecord) {
            return response()->json($latestRecord);
        } else {
            return response()->json(['message' => 'No record found'], 404);
        }
    }
    
    public function PlantCreate($date,$user_id,$uid){
        $count              = CountDiaryPlant($date,$user_id,$uid);
        $projects           = Projects::get()->map->only('project_number', 'id');
        $suppliers          = SupplierCategories::get()->map->only('name', 'id');
        // $assets              = Assets::get()->map->only('asset_number', 'id');
        $assets             = Assets::get()->map->only('asset_name','asset_code','id');
        $labourLeaveCode    = LabourLeaveCode::where('type', 'like', '%dry_plant%')->where('status',1)->get();
        $carbonDate = Carbon::parse($date);
        $user=Auth::user();
        $day = $carbonDate->format('l');
        return view('hr.diary.plant_create',compact('projects','suppliers','assets','date','user_id','count','uid','user','day','labourLeaveCode'));
    }

    public function PlantStore(Request $request,$date,$user_id,$uid){
        $projectData = getProjectDetailsFromUrl();
        if (isset($request->plant) && is_array($request->plant)) {
            $plant = $request->plant;
            if(!empty($request->submit)){
                $status     = 1;
            }
            else if(!empty($request->save_draft)){
                $status     = 7;
            }
            foreach ($plant['supplier'] as $index => $item) {
                $asset_id       = $plant['asset'][$index];
                $qty            = $plant['type'][$index];
                //$rate           = $plant['rate'][$index];
                $description    = $plant['description'][$index];
                $prestart_file      = ''; 
                if ($request->hasFile('plant.prestart.' . $index)) {
                    $docket         = $request->file('plant.prestart.' . $index);
                    $fileName       = time() . '_' . $docket->getClientOriginalName();
                    $path           = $docket->store('public/diary/plant/prestart');
                    $prestart_file  = basename($path);
                }
                $data               = [
                    'supplier_id'   => $item,
                    'asset_id'      => $asset_id,
                    'qty'           => $qty,
                    'description'   => $description,
                    'prestart'      => $prestart_file ?? '',
                    'diary_date'    => Carbon::parse($date)->format('Y-m-d'),
                    'submitted_by'  => $user_id,
                    'diary_id'      => $projectData['diaryId'],
                    'project_id'    => $projectData['project_id'],
                    'created_by'    => Auth::user()->id,
                    'notes'         => $request->notes ?? '',
                    'status'        => $status
                ];
                $diary          = DiaryPlants::create($data);
                foreach($plant['qty'][$index][1] as $key=>$item){
                    $code_id    =   $plant['code'][$index][$key];
                    $data1      =   [
                        'code_id'   =>  $code_id,
                        'qty'       =>  $item,
                        'pid'       =>  $diary->id
                    ];
                    DiaryPlantsCodes::create($data1);
                }
            }
            return redirect()->route('hr.diary.plant.list',[$uid])
            ->with('success','Plant diary created successfully');
        }
    }

    public function PlantList($uid)
    {
        $diaUid = getProjectDetailsFromUrl()['diaryId'];
        $uid = $diaUid;
        $role                  = Auth::user()->roles->first();
        $role_id               = $role->id;
        $assigned_user_roles   = [4,8,7];
        if(in_array($role_id,$assigned_user_roles)){
            $count = DiaryPlants::where('diary_id',$uid)->with('hourqty')->orderBy('diary_date')->count();
        }else{
            $count = DiaryPlants::where('diary_id',$uid)->with('hourqty')->where('created_by',Auth::user()->id)->orderBy('diary_date')->count();
        }
        return view('hr.diary.plant_diary_list',compact('count','uid'));
    }

    public function PlantDataTableList(Request $request,$uid)
    {
        $DataUid = getProjectDetailsFromUrl()['diaryId'];
        $uid = $DataUid;
        $columns = array(
            0 =>'s_no',
            1 =>'diary_date',
            2 =>'submitted_by',
            3 =>'status',
            4 =>'action',
        );
        $limit            = $request->input('length');
        $start            = $request->input('start');
        $order            = $columns[$request->input('order.0.column')];
        $dir              = $request->input('order.0.dir');
        $role                  = Auth::user()->roles->first();
        $role_id               = $role->id;
        $assigned_user_roles   = [4,8,7];
        if(in_array($role_id,$assigned_user_roles)){
            $count            = DiaryPlants::with('hourqty')->where('diary_id',$uid);
            $diarylabours     = DiaryPlants::with('hourqty')->where('diary_id',$uid);
        }else{
            $count            = DiaryPlants::with('hourqty')->where('diary_id',$uid)->where('created_by',Auth::user()->id);
            $diarylabours     = DiaryPlants::with('hourqty')->where('diary_id',$uid)->where('created_by',Auth::user()->id);
        }
        if(!empty($request->input('columns.1.search.value'))){
            $search          =   $request->input('columns.1.search.value');
            if(!empty($search)){
                $diary_date =  \Carbon\Carbon::parse($search)->format('Y-m-d');
                $diarylabours->whereDate('diary_date', $diary_date);
                $count->whereDate('diary_date', $diary_date);
            }
        }
        if(!empty($request->input('columns.2.search.value'))){
            $search          =   $request->input('columns.2.search.value');
            if(!empty($search)){
                $diarylabours->whereHas('user', function ($query) use ($search) {
                    $query->where('name', 'like', "%$search%");
                });
                $count->whereHas('user', function ($query) use ($search) {
                    $query->where('name', 'like', "%$search%");
                });
            }
        }
        if(!empty($request->input('columns.3.search.value'))){
            $search          =   $request->input('columns.3.search.value');
            if(!empty($search)){
                if($search == 1){
                    $diarylabours->where('status', $search);
                    $diarylabours->orWhere('status', 7);
                    $count->where('status', $search);
                    $count->orWhere('status', 7);
                }else{
                    $diarylabours->where('status', $search);
                    $count->where('status', $search);
                }
            }
        }
        $totalData              = $count->get()->groupBy('submitted_by', 'diary_date')->count();
        $totalFiltered          = $count->get()->groupBy('submitted_by', 'diary_date')->count();
        $diarylabours           = $diarylabours->offset($start)
        ->orderBy($order,$dir)
        ->groupBy('submitted_by', 'diary_date')
        ->limit($limit)->get();
        $data = array();
        if(!empty($diarylabours)){
            $i = 0;
            foreach ($diarylabours as $row){
                $i++;
                $date                               =  \Carbon\Carbon::parse($row->diary_date)->format('d-m-Y');
                if($row->status == 1){
                    $status                         = '<span class="pending">Pending</span>';
                }else if($row->status == 2){
                    $status                         = '<span class="approved">Approved</span>';
                }else if($row->status == 3){
                    $status                         = '<span class="processed">Processed</span>';
                }else if($row->status == 4){
                    $status                         = '<span class="paid">Paid</span>';
                }else if($row->status == 5){
                    $status                         = '<span class="overdue">Overdue</span>';
                }else if($row->status == 6){
                    $status                         = '<span class="part-paid">Part-Paid</span>';
                }else if($row->status == 7){
                    $status                         = '<span class="pending">Pending</span>';
                }
                $edit_url   = '';
                if($row->status == 7){
                    $route_url                                      =   route('hr.diary.plant.edit',[$date,$row->submitted_by,$uid]);
                    $edit_url                                       =   "<a href='{$route_url}' data-toggle='tooltip' data-placement='top' title='Edit Plant'> <i class='fa-solid fa-pencil'></i></a>";
                }
                $s_url                                              =  route('hr.diary.plant.show',[$date,$row->submitted_by,$uid]);
                $show_url                                           =  " <a href='{$s_url}' data-toggle='tooltip' data-placement='top' title='View Plant'> <i class='fa-solid fa-eye'></i></a>";
                $nestedData['s_no']                                 =   $i;
                $nestedData['diary_date']                           =   $date;
                $nestedData['submitted_by']                         =   getUserName($row->submitted_by);
                $nestedData['status']                               =   $status;
                $nestedData['action']                               =   $edit_url.$show_url;
                $data[]                                             =   $nestedData;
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

    public function plantEdit($date,$user_id,$uid)
    {
        if (strtotime($date) !== false) {
            $diary_date         = \Carbon\Carbon::parse($date)->format('Y-m-d');
            $diaryplants        = DiaryPlants::with('hourqty')
            ->where(['created_by'=>Auth::user()->id])
            ->where(['diary_date'=>$diary_date,'submitted_by'=>$user_id,'diary_id'=>$uid])->get();
            $labourLeaveCode = LabourLeaveCode::where('type', 'like', '%dry_plant%')->where('status',1)->get();
            $carbonDate = Carbon::parse($date);
            $user=Auth::user();
            $day = $carbonDate->format('l');
            if($diaryplants){
                $projects            = Projects::get()->map->only('project_number', 'id');
                $suppliers           = SupplierCategories::get()->map->only('name', 'id');
                // $assets              = Assets::get()->map->only('asset_number', 'id');
                $assets             = Assets::get()->map->only('asset_name','asset_code','id');
                return view('hr.diary.plant_edit',compact('projects','suppliers','assets','date','user_id','diaryplants','uid','labourLeaveCode','day','user'));
            }
        }else{
            abort(401, "Plant not found");
        }
    }

    public function plantShow($date,$user_id,$uid)
    {
        if (strtotime($date) !== false) {
            $diary_date            = \Carbon\Carbon::parse($date)->format('Y-m-d');
            $role                  = Auth::user()->roles->first();
            $role_id               = $role->id;
            $assigned_user_roles   = [4,8,7];
            if(in_array($role_id,$assigned_user_roles)){
                $diaryplants =  DiaryPlants::with('hourqty','supplier','asset')
                    ->where(['diary_date'=>$diary_date,'submitted_by'=>$user_id,'diary_id'=>$uid])->get();
            }else{
                $diaryplants =  DiaryPlants::with('hourqty','supplier','asset')
                    ->where(['diary_date'=>$diary_date,'submitted_by'=>$user_id,'diary_id'=>$uid])->get();
            }
            if($diaryplants){
                $projects            = Projects::get()->map->only('project_number', 'id');
                $suppliers           = SupplierCategories::get()->map->only('name', 'id');
                // $assets              = Assets::get()->map->only('asset_number', 'id');
                $assets              = Assets::get()->map->only('asset_name', 'id');
                return view('hr.diary.plant_show',compact('projects','suppliers','assets','date','user_id','diaryplants','uid'));
            }
        }else{
            abort(401, "Plant not found");
        }
    }
    
    public function PlantUpdate(Request $request, $date, $user_id, $uid)
    {
        $projectData = getProjectDetailsFromUrl();

        if (isset($request->plant) && is_array($request->plant)) {
            $plant = $request->plant;
            $status = !empty($request->submit) ? 1 : (!empty($request->save_draft) ? 7 : null);
            $diary_date = \Carbon\Carbon::parse($date)->format('Y-m-d');
            $existingDiaries = DiaryPlants::where([
                'diary_date'   => $diary_date,
                'submitted_by' => $user_id,
                'diary_id'     => $uid,
                'created_by'   => Auth::user()->id,
            ])->get()->keyBy(function ($item) {
                return $item->supplier_id . '-' . $item->asset_id;
            });

            foreach ($plant['supplier'] as $index => $supplier_id) {
                $asset_id = $plant['asset'][$index] ?? null;
                $qty = $plant['type'][$index] ?? null;
                $description = $plant['description'][$index] ?? null;
                $prestart_file = '';
                if ($request->hasFile("plant.prestart.$index")) {
                    $docket = $request->file("plant.prestart.$index");
                    $fileName = time() . '_' . $docket->getClientOriginalName();
                    $path = $docket->store('public/diary/plant/prestart');
                    $prestart_file = basename($path);
                }

                $key = $supplier_id . '-' . $asset_id;

                if (isset($existingDiaries[$key])) {
                    $diary = $existingDiaries[$key];
                    $diary->update([
                        'qty'         => $qty,
                        'description' => $description,
                        'prestart'    => $prestart_file ?: $diary->prestart,
                        'project_id'  => $projectData['project_id'],
                        'notes'       => $request->notes ?? $diary->notes,
                        'status'      => $status,
                    ]);
                } else {
                    // **Create new diary entry**
                    $diary = DiaryPlants::create([
                        'supplier_id'  => $supplier_id,
                        'asset_id'     => $asset_id,
                        'qty'          => $qty,
                        'description'  => $description,
                        'prestart'     => $prestart_file ?? '',
                        'diary_date'   => $diary_date,
                        'submitted_by' => $user_id,
                        'diary_id'     => $projectData['diaryId'],
                        'project_id'   => $projectData['project_id'],
                        'created_by'   => Auth::user()->id,
                        'notes'        => $request->notes ?? '',
                        'status'       => $status,
                    ]);
                }
                // **Process DiaryPlantsCodes**
                $existingCodes = DiaryPlantsCodes::where('pid', $diary->id)->get()->keyBy('code_id');

                if (!isset($plant['qty'][$index][1]) || !is_array($plant['qty'][$index][1])) {
                    \Log::error("Invalid qty structure at index $index: " . json_encode($plant['qty'][$index]));
                    continue;
                }

                foreach ($plant['qty'][$index][1] as $key => $item_qty) {
                    $code_id = $plant['code'][$index][$key] ?? null;

                    if (!is_numeric($code_id) || !is_numeric($item_qty)) {
                        \Log::error("Invalid data for DiaryPlantsCodes: " . json_encode([
                            'code_id' => $code_id,
                            'qty'     => $item_qty,
                            'pid'     => $diary->id ?? 'N/A',
                        ]));
                        continue;
                    }

                    if (isset($existingCodes[$code_id])) {
                        // **Update existing code entry**
                        $existingCodes[$code_id]->update(['qty' => $item_qty]);
                    } else {
                        // **Create new code entry**
                        DiaryPlantsCodes::create([
                            'code_id' => $code_id,
                            'qty'     => $item_qty,
                            'pid'     => $diary->id,
                        ]);
                    }
                }
            }

            return redirect()
                ->route('hr.diary.plant.list', [$uid])
                ->with('success', 'Plant diary updated successfully');
        }

        return redirect()
            ->route('hr.diary.plant.list', [$uid])
            ->with('error', 'Something went wrong. Please try again.');
    }

    public function getMaterialLatestRecord(Request $request)
    {
        $diaryDate = $request->get('dairy_date');
        $diaryDate =  isset($diaryDate) && $diaryDate ? date('Y-m-d', strtotime($diaryDate)) : '';

        $diaryRecord = DiaryMaterials::select('diary_id','project_id','diary_date')
                            ->where('diary_date', $diaryDate)
                            ->orderBy('diary_id', 'desc')
                            ->first();
        $previousUrl = url()->previous();
        if (strpos($previousUrl, '-') !== false) { 
            $project_id = isset($diaryRecord->project_id) && $diaryRecord->project_id ? $diaryRecord->project_id : null; 
        } else {
            $project_id = null; 
        }
        $diary_id = isset($diaryRecord->diary_id) && $diaryRecord->diary_id ? $diaryRecord->diary_id : null; 
        $latestRecord = DiaryMaterials::with('codeqty')
                            ->where('project_id',$project_id)
                            ->where('diary_date', $diaryDate)   
                            ->where('diary_id', $diary_id)
                            ->get();
        if ($latestRecord) {
            return response()->json($latestRecord);
        } else {
            return response()->json(['message' => 'No record found'], 404);
        }
    }

    public function MaterialCreate($date,$user_id,$uid){
        $count             = CountDiaryMaterial($date,$user_id,$uid);
        $projects          = Projects::get()->map->only('project_number', 'id');
        $suppliers         = SupplierCategories::get()->map->only('name', 'id');
        // $units             = Units::where('type',1)->get()->map->only('name', 'id');
        $units = Units::where('type', 1)
            ->get()
            ->map->only('name', 'id')
            ->sortBy(function ($unit) {
                return $unit['id'] == 12 ? PHP_INT_MAX : $unit['id'];
            })
            ->values();
        // $products          = ProjectMaterials::get()->map->only('item', 'id');
        $products          = DiaryProducts::get();
        $productCategories = DiaryProductCategories::get();
        $carbonDate        = Carbon::parse($date);
        $user              = Auth::user();
        $day               = $carbonDate->format('l');
        // $labourLeaveCode = LabourLeaveCode::where('type', 'like', '%material%')->where('status',1)->get();
        $labourLeaveCode = ProjectCodeCategories::where('status',1)->get();
        return view('hr.diary.materials_create',compact('projects','suppliers','products','date','user_id','count','units','uid','productCategories','user','day','labourLeaveCode'));
    }

    public function getProductsByCategory(Request $request)
    {
        $categoryId = $request->input('categoryId');
        $products = DiaryProducts::where('category_id', $categoryId)->get();
        return response()->json($products);
    }

    public function MaterialStore(Request $request, $date, $user_id, $uid)
    {
        $dataUid = getProjectDetailsFromUrl()['diaryId'];
        $uid = $dataUid;
        if (isset($request->material) && is_array($request->material)) {
            $material = $request->material;
            $status = !empty($request->submit) ? 1 : (!empty($request->save_draft) ? 7 : null);
            foreach ($material['supplier'] as $index => $supplier_id) {
                $product_id = $material['product'][$index] ?? null;
                $category_id = $material['category'][$index] ?? null;
                $unit_id = $material['unit'][$index] ?? null;
                $docket_number = $material['docket_number'][$index] ?? null;
                $confirm_qty = $material['confirm_qty'][$index] ?? null;
                $confirm_quality = $material['confirm_quality'][$index] ?? null;
                $unitother = ($unit_id == 12);
                if ($unitother && !empty($material['other'][$index])) {
                    $newunit = Units::create([
                        'name' => $material['other'][$index],
                        'type' => 1,
                        'status' => 1,
                    ]);
                    $unit_id = $newunit->id;
                }
                $docket_file = '';
                if ($request->hasFile("material.docket.$index")) {
                    $file = $request->file("material.docket.$index");
                    $path = $file->store('public/diary/material/dockets');
                    $docket_file = basename($path);
                }
                $data = [
                    'supplier_id' => $supplier_id,
                    'product_id' => $product_id,
                    'category_id' => $category_id,
                    'unit' => $unit_id,
                    'docket_file' => $docket_file,
                    'docket_number' => $docket_number,
                    'diary_date' => Carbon::parse($date)->format('Y-m-d'),
                    'submitted_by' => $user_id,
                    'diary_id' => $uid,
                    'project_id' => getProjectDetailsFromUrl()['project_id'],
                    'confirm_qty' => $confirm_qty,
                    'confirm_quality' => $confirm_quality,
                    'created_by' => Auth::user()->id,
                    'notes' => $request->notes ?? '',
                    'status' => $status,
                ];
                $diary = DiaryMaterials::create($data);
                foreach($material['qty'][$index][1] as $key=>$item){
                    $code_id    =   $material['code'][$index][$key];
                    $data1 = [
                        'code_id'   =>  $code_id,
                        'qty'       =>  $item,
                        'mid'       =>  $diary->id
                    ];
                    DiaryMaterialCodes::create($data1);
                }
            }
            return redirect()->route('hr.diary.material.list', [$uid])
                ->with('success', 'Material diary created successfully');
        }
    }

    public function MaterialList($uid){
        $role                  = Auth::user()->roles->first();
        $role_id               = $role->id;
        $assigned_user_roles   = [4,8,7];
        if(in_array($role_id,$assigned_user_roles)){
            $count = DiaryMaterials::with('codeqty')->where('diary_id',$uid)->orderBy('diary_date')->count();
        }else{
            $count = DiaryMaterials::with('codeqty')->where('diary_id',$uid)->where('created_by',Auth::user()->id)->orderBy('diary_date')->count();
        }
        return view('hr.diary.material_diary_list',compact('count','uid'));
    }

    public function MaterialDataTableList(Request $request,$uid){
        $columns = array(
            0 =>'s_no',
            1 =>'diary_date',
            2 =>'submitted_by',
            3 =>'status',
            4 =>'action',
        );
        $limit            = $request->input('length');
        $start            = $request->input('start');
        $order            = $columns[$request->input('order.0.column')];
        $dir              = $request->input('order.0.dir');
        $role                  = Auth::user()->roles->first();
        $role_id               = $role->id;
        $assigned_user_roles   = [4,8,7];
        if(in_array($role_id,$assigned_user_roles)){
            $count            = DiaryMaterials::with('codeqty')->where('diary_id',$uid);
            $diaryMaterials   = DiaryMaterials::with('codeqty')->where('diary_id',$uid);
        }else{
            $count            = DiaryMaterials::with('codeqty')->where('diary_id',$uid)->where('created_by',Auth::user()->id);
            $diaryMaterials   = DiaryMaterials::with('codeqty')->where('diary_id',$uid)->where('created_by',Auth::user()->id);
        }
        if(!empty($request->input('columns.1.search.value'))){
            $search          =   $request->input('columns.1.search.value');
            if(!empty($search)){
                $diary_date =  \Carbon\Carbon::parse($search)->format('Y-m-d');
                $diaryMaterials->whereDate('diary_date', $diary_date);
                $count->whereDate('diary_date', $diary_date);
            }
        }
        if(!empty($request->input('columns.2.search.value'))){
            $search          =   $request->input('columns.2.search.value');
            if(!empty($search)){
                $diaryMaterials->whereHas('user', function ($query) use ($search) {
                    $query->where('name', 'like', "%$search%");
                });
                $count->whereHas('user', function ($query) use ($search) {
                    $query->where('name', 'like', "%$search%");
                });
            }
        }
        if(!empty($request->input('columns.3.search.value'))){
            $search          =   $request->input('columns.3.search.value');
            if(!empty($search)){
                if($search == 1){
                    $diaryMaterials->where('status', $search);
                    $diaryMaterials->orWhere('status', 7);
                    $count->where('status', $search);
                    $count->orWhere('status', 7);
                }else{
                    $diaryMaterials->where('status', $search);
                    $count->where('status', $search);
                }
            }
        }
        $totalData              = $count->get()->groupBy('submitted_by', 'diary_date')->count();
        $totalFiltered          = $count->get()->groupBy('submitted_by', 'diary_date')->count();
        $diaryMaterials         = $diaryMaterials->offset($start)
        ->orderBy($order,$dir)
        ->groupBy('submitted_by', 'diary_date')
        ->limit($limit)->get();
        $data = array();
        if(!empty($diaryMaterials)){
            $i = 0;
            foreach ($diaryMaterials as $row){
                $i++;
                $date                               =  \Carbon\Carbon::parse($row->diary_date)->format('d-m-Y');
                if($row->status == 1){
                    $status                         = '<span class="pending">Pending</span>';
                }else if($row->status == 2){
                    $status                         = '<span class="approved">Approved</span>';
                }else if($row->status == 3){
                    $status                         = '<span class="processed">Processed</span>';
                }else if($row->status == 4){
                    $status                         = '<span class="paid">Paid</span>';
                }else if($row->status == 5){
                    $status                         = '<span class="overdue">Overdue</span>';
                }else if($row->status == 6){
                    $status                         = '<span class="part-paid">Part-Paid</span>';
                }else if($row->status == 7){
                    $status                         = '<span class="pending">Pending</span>';
                }
                $edit_url = '';
                if($row->status == 7){
                    $route_url                      =   route('hr.diary.material.edit',[$date,$row->submitted_by,$uid]);
                    $edit_url                       =  "<a href='{$route_url}' data-toggle='tooltip' data-placement='top' title='Edit Material'> <i class='fa-solid fa-pencil'></i></a>";
                }
                $route_url                      =   route('hr.diary.material.edit',[$date,$row->submitted_by,$uid]);
                $s_url                              =  route('hr.diary.material.show',[$date,$row->submitted_by,$uid]);
                $edit_url                       =  "<a href='{$route_url}' data-toggle='tooltip' data-placement='top' title='Edit Material'> <i class='fa-solid fa-pencil'></i></a>";
                $show_url                           =  " <a href='{$s_url}' data-toggle='tooltip' data-placement='top' title='View Material'> <i class='fa-solid fa-eye'></i></a>";
                $nestedData['s_no']                                 =   $i;
                $nestedData['diary_date']                           =   $date;
                $nestedData['submitted_by']                         =   getUserName($row->submitted_by);
                $nestedData['status']                               =   $status;
                $nestedData['action']                               =   $edit_url.$show_url;
                $data[]                                             =   $nestedData;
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

    public function MaterialEdit($date,$user_id,$uid){
        if (strtotime($date) !== false) {
            $diary_date            = \Carbon\Carbon::parse($date)->format('Y-m-d');
            $role                  = Auth::user()->roles->first();
            $role_id               = $role->id;
            $assigned_user_roles   = [4,8,7];
            if(in_array($role_id,$assigned_user_roles)){
                $diarymaterials      = DiaryMaterials::with('codeqty')->where(['diary_date'=>$diary_date,'submitted_by'=>$user_id,'diary_id'=>$uid])->get();
            }else{
                $diarymaterials      = DiaryMaterials::with('codeqty')->where(['created_by'=>Auth::user()->id,'diary_date'=>$diary_date,'submitted_by'=>$user_id,'diary_id'=>$uid])->get();
            }
            if($diarymaterials){
                $projects      = Projects::get()->map->only('project_number', 'id');
                $suppliers     = SupplierCategories::get()->map->only('name', 'id');
                // $products      = ProjectMaterials::get()->map->only('item', 'id');
                $products      = DiaryProducts::get();
                $productCategories = DiaryProductCategories::get();
                $carbonDate        = Carbon::parse($date);
                $user              = Auth::user();
                $day               = $carbonDate->format('l');
                // $units         = Units::where('type',1)->get()->map->only('name', 'id');
                $units = Units::where('type', 1)
                    ->get()
                    ->map->only('name', 'id')
                    ->sortBy(function ($unit) {
                        return $unit['id'] == 12 ? PHP_INT_MAX : $unit['id'];
                    })
                    ->values();
                // $labourLeaveCode = LabourLeaveCode::where('type', 'like', '%material%')->where('status',1)->get();
                $labourLeaveCode = ProjectCodeCategories::where('status',1)->get();
                return view('hr.diary.materials_edit',compact('diarymaterials','projects','suppliers','products','date','user_id','units','uid','labourLeaveCode','productCategories','day','user'));
            }
        }else{
            abort(401, "Material not found");
        }
    }

    public function MaterialShow($date,$user_id,$uid){
        if (strtotime($date) !== false) {
            $diary_date          = \Carbon\Carbon::parse($date)->format('Y-m-d');
            $role                  = Auth::user()->roles->first();
            $role_id               = $role->id;
            $assigned_user_roles   = [4,8,7];
            if(in_array($role_id,$assigned_user_roles)){
                $diarymaterials      = DiaryMaterials::with('codeqty','supplier','projectmaterial','diaryProductCategories','units')->where(['diary_date'=>$diary_date,'submitted_by'=>$user_id,'diary_id'=>$uid])->get();
            }else{
                $diarymaterials      = DiaryMaterials::with('codeqty','supplier','projectmaterial','diaryProductCategories','units')->where(['diary_date'=>$diary_date,'submitted_by'=>$user_id,'diary_id'=>$uid])->get();
            }
            if($diarymaterials){
                $projects           = Projects::get()->map->only('project_number', 'id');
                $suppliers          = SupplierCategories::get()->map->only('name', 'id');
                $products           = ProjectMaterials::get()->map->only('item', 'id');
                // $labourLeaveCode    = LabourLeaveCode::where('type', 'like', '%material%')->where('status',1)->get();
                $labourLeaveCode = ProjectCodeCategories::where('status',1)->get();
                $qtyArray = [];
                foreach ($diarymaterials as $key => $value) {
                    $diaryMaterialCodes = DiaryMaterialCodes::where('mid', $value->id)
                        ->first(['mid', 'qty','code_id']); 
                    if ($diaryMaterialCodes) { 
                        $qtyArray[$key]['material_id'] = $diaryMaterialCodes->mid;
                        $qtyArray[$key]['qty'] = $diaryMaterialCodes->qty;
                        $qtyArray[$key]['code_id'] = $diaryMaterialCodes->code_id;
                    }
                }
                return view('hr.diary.materials_show',compact('diarymaterials','projects','suppliers','products','date','user_id','uid','labourLeaveCode'));
            }
        }else{
            abort(401, "Material not found");
        }
    }

    public function MaterialUpdate(Request $request, $date, $user_id)
    {
        $dataUid = getProjectDetailsFromUrl()['diaryId'];
        $uid = (int) $dataUid; 
        $project_id = (int) getProjectDetailsFromUrl()['project_id'];

         
        if (isset($request->material) && is_array($request->material)) {
            $material = $request->material;
            $status = !empty($request->submit) ? 1 : (!empty($request->save_draft) ? 7 : null);

            foreach ($material['supplier'] as $index => $supplier_id) {
                $product_id = $material['product'][$index] ?? null;
                if (!$product_id) continue; 

                $category_id = $material['category'][$index] ?? null;
                $unit_id = $material['unit'][$index] ?? null;
                $docket_number = $material['docket_number'][$index] ?? null;
                $confirm_qty = $material['confirm_qty'][$index] ?? null;
                $confirm_quality = $material['confirm_quality'][$index] ?? null;

                if ($unit_id == 12 && !empty($material['other'][$index])) {
                    $newunit = Units::create([
                        'name' => $material['other'][$index],
                        'type' => 1,
                        'status' => 1,
                    ]);
                    $unit_id = $newunit->id;
                }

                $docket_file = null;
                if ($request->hasFile("material.docket.$index")) {
                    $file = $request->file("material.docket.$index");
                    $path = $file->store('public/diary/material/dockets');
                    $docket_file = basename($path);
                }

                $diary = DiaryMaterials::firstOrCreate([
                    'diary_id' => $uid,
                    'submitted_by' => $user_id,
                    'product_id' => $product_id,
                ], [
                    'supplier_id' => (int) $supplier_id,
                    'category_id' => $category_id,
                    'unit' => $unit_id,
                    'docket_file' => $docket_file,
                    'docket_number' => $docket_number,
                    'diary_date' => Carbon::parse($date)->format('Y-m-d'),
                    'project_id' => $project_id,
                    'confirm_qty' => $confirm_qty,
                    'confirm_quality' => $confirm_quality,
                    'created_by' => Auth::id(),
                    'notes' => $request->notes ?? '',
                    'status' => $status,
                ]);

                $updateData = [];
                if (!is_null($unit_id)) $updateData['unit'] = $unit_id;
                if (!is_null($docket_file)) $updateData['docket_file'] = $docket_file;
                if (!is_null($docket_number)) $updateData['docket_number'] = $docket_number;
                if (!is_null($confirm_qty)) $updateData['confirm_qty'] = $confirm_qty;
                if (!is_null($confirm_quality)) $updateData['confirm_quality'] = $confirm_quality;
                if (!is_null($request->notes)) $updateData['notes'] = $request->notes;
                if (!is_null($status)) $updateData['status'] = $status;
                if (!is_null($supplier_id)) $updateData['supplier_id'] = $supplier_id;

                if (!empty($updateData)) {
                    $diary->update($updateData);
                }


                $existingCodes = DiaryMaterialCodes::where('mid', $diary->id)->pluck('qty', 'code_id')->toArray();
                $newCodeIds = [];

                if (!isset($material['qty'][$index][1]) || !is_array($material['qty'][$index][1])) {
                    \Log::error("Invalid qty structure at index $index: " . json_encode($material['qty'][$index]));
                    continue;
                }

                foreach ($material['qty'][$index][1] as $key => $item_qty) {
                    $code_id = $material['code'][$index][$key] ?? null;

                    if (!is_numeric($code_id) || !is_numeric($item_qty)) {
                        \Log::error("Invalid data for DiaryMaterialCodes: " . json_encode([
                            'code_id' => $code_id,
                            'qty'     => $item_qty,
                            'mid'     => $diary->id ?? 'N/A',
                        ]));
                        continue;
                    }

                    $newCodeIds[] = $code_id;
                    if (isset($existingCodes[$code_id])) {
                        DiaryMaterialCodes::where('mid', $diary->id)
                            ->where('code_id', $code_id)
                            ->update(['qty' => $item_qty]);
                    } else {
                        DiaryMaterialCodes::create([
                            'code_id' => $code_id,
                            'qty'     => $item_qty,
                            'mid'     => $diary->id,
                        ]);
                    }
                }
                DiaryMaterialCodes::where('mid', $diary->id)
                    ->whereNotIn('code_id', $newCodeIds)
                    ->delete();
            }

            return redirect()->route('hr.diary.material.list', [$dataUid])
                ->with('success', 'Material diary updated successfully');
        }

        return redirect()->route('hr.diary.material.list', [$dataUid])
            ->with('error', 'Invalid request data');
    }


    public function DiarySave(Request $request,$date,$user_id,$uid){
        $diary_date         = \Carbon\Carbon::parse($date)->format('Y-m-d');
        $count              = DiaryStatus::where(['created_by'=>Auth::user()->id,'diary_id'=>$uid])->where(['diary_date'=>$diary_date,'submitted_by'=>$user_id])->count();
        if($count == 0){
            $this->validate($request, [
                'signature'        => 'required:mimes:png,jpg,jpeg',
            ]);
            if($request->hasFile('signature')) {
                $fileName                    = time().'_'.$request->signature->getClientOriginalName();
                $path                        = $request->file('signature')->store('public/diary/status');
                $signature                   = basename($path);
            }
            $role                  = Auth::user()->roles->first();
            $role_id               = $role->id;
            $assigned_user_roles   = [4,8,7];
            if(in_array($role_id,$assigned_user_roles)){
                $data = [
                    'diary_date'           => Carbon::parse($date)->format('Y-m-d'),
                    'submitted_by'         => $user_id,
                    'signature'            => $signature ?? '',
                    'action_signature'     => $signature ?? '',
                    'created_by'           => Auth::user()->id,
                    'action_by'            => Auth::user()->id,
                    'diary_id'             => $uid,
                    'updated_by'           => Auth::user()->id,
                    'status'               => 2
                ];
            }else{
                $data = [
                    'diary_date'    => Carbon::parse($date)->format('Y-m-d'),
                    'submitted_by'  => $user_id,
                    'signature'     => $signature ?? '',
                    'created_by'    => Auth::user()->id,
                    'diary_id'      => $uid,
                ];
            }
            DiaryStatus::create($data);
            if(DiaryLabours::where('diary_id',$uid)->count() > 0){
                DiaryLabours::where('diary_id',$uid)->update(["status"=>2]);
            }
            if(DiaryPlants::where('diary_id',$uid)->count() > 0){
                DiaryPlants::where('diary_id',$uid)->update(["status"=>2]);
            }
            if(DiaryMaterials::where('diary_id',$uid)->count() > 0){
                DiaryMaterials::where('diary_id',$uid)->update(["status"=>2]);
            }
            return redirect()->route('hr.diary.list')
            ->with('success','Diary submitted successfully');
        }else{
            return redirect()->route('hr.diary.list')
            ->with('error','The diary for this date has already been submitted. You cannot make any further changes');
        }
    }

    public function DiaryDatatable(Request $request)
    {
        $columns = array(
            0 =>'diary_date',
            1 =>'submitted_by',
            2 =>'status',
            3 =>'action',
            4 =>'submit_to_diary',
        );
        $limit                 = 100;
        $start                 = $request->input('start');
        $order                 = $columns[$request->input('order.0.column')];
        $dir                   = $request->input('order.0.dir');
        $role                  = Auth::user()->roles->first();
        $role_id               = $role->id;
        $assigned_user_roles   = [4,8,7];
        if(in_array($role_id,$assigned_user_roles))
        {
            $subquery = DiaryLabours::select('diary_id')
                        ->union(DiaryMaterials::select('diary_id'))
                        ->union(DiaryPlants::select('diary_id'))->pluck('diary_id')->toArray();
            $count  = DiaryStatus::select('diary_date', 'submitted_by', 'diary_id')
                    ->whereIn('diary_id', $subquery)
                    ->groupBy('diary_id', 'diary_date', 'submitted_by')
                    ->union(DiaryLabours::select('diary_date', 'submitted_by', 'diary_id')
                    ->where('created_by', Auth::user()->id)
                    ->groupBy('diary_id'))
                    ->union(DiaryMaterials::select('diary_date', 'submitted_by', 'diary_id')
                    ->where('created_by', Auth::user()->id)
                    ->groupBy('diary_id'))
                    ->union(DiaryPlants::select('diary_date', 'submitted_by', 'diary_id')
                    ->where('created_by', Auth::user()->id)
                    ->groupBy('diary_id'));
            $diaries = DiaryStatus::select('diary_date', 'submitted_by', 'diary_id')
                    ->whereIn('diary_id', $subquery)
                    ->groupBy('diary_id', 'diary_date', 'submitted_by')
                    ->union(DiaryLabours::select('diary_date', 'submitted_by', 'diary_id')
                    ->where('created_by', Auth::user()->id)
                    ->groupBy('diary_id'))
                    ->union(DiaryMaterials::select('diary_date', 'submitted_by', 'diary_id')
                    ->where('created_by', Auth::user()->id)
                    ->groupBy('diary_id'))
                    ->union(DiaryPlants::select('diary_date', 'submitted_by', 'diary_id')
                    ->where('created_by', Auth::user()->id)
                    ->groupBy('diary_id'));
        }else{
            $count = DiaryLabours::select('diary_date', 'submitted_by','diary_id')
                    ->groupBy('diary_id')
                    ->union(DiaryMaterials::select('diary_date', 'submitted_by','diary_id')->where('created_by',Auth::user()->id)->groupBy('diary_id'))
                    ->union(DiaryPlants::select('diary_date', 'submitted_by','diary_id')->where('created_by',Auth::user()->id)->groupBy('diary_id'))
                    ->get();
            $diaries   = DiaryLabours::select('diary_date', 'submitted_by','diary_id')
                    ->groupBy('diary_id')
                    ->union(DiaryMaterials::select('diary_date', 'submitted_by','diary_id')->where('created_by',Auth::user()->id)->groupBy('diary_id'))
                    ->union(DiaryPlants::select('diary_date', 'submitted_by','diary_id')->where('created_by',Auth::user()->id)->groupBy('diary_id'));
        }
        if(!empty($request->input('columns.0.search.value'))){
            $search             =   $request->input('columns.0.search.value');
            $diary_date         =   \Carbon\Carbon::parse($search)->format('Y-m-d');
            if(in_array($role_id,$assigned_user_roles)){
                $subquery = DiaryLabours::select('diary_id')
                    ->union(DiaryMaterials::select('diary_id'))
                    ->union(DiaryPlants::select('diary_id'))->pluck('diary_id')->toArray();
                $diaries =  DiaryStatus::select('diary_date', 'submitted_by', 'diary_id')
                    ->whereIn('diary_id', $subquery)
                    ->whereRaw("DATE(diary_date) = ?", [$diary_date])
                    ->groupBy('diary_id', 'diary_date', 'submitted_by');
                $count  =   DiaryStatus::select('diary_date', 'submitted_by', 'diary_id')
                    ->whereIn('diary_id', $subquery)
                    ->whereRaw("DATE(diary_date) = ?", [$diary_date])
                    ->groupBy('diary_id', 'diary_date', 'submitted_by');
            }else{
                $diaries = DiaryLabours::select('diary_date', 'submitted_by','diary_id')
                    ->whereRaw("DATE(diary_date) = ?", [$diary_date])
                    ->groupBy('diary_id')
                    ->union(function ($query) use ($diary_date) {
                        $query->select('diary_date', 'submitted_by')
                            ->from('diary_materials')
                            ->where('created_by', Auth::user()->id)
                            ->whereRaw("DATE(diary_date) = ?", [$diary_date])
                            ->groupBy('diary_id');
                    })
                    ->union(function ($query) use ($diary_date) {
                        $query->select('diary_date', 'submitted_by','diary_id')
                            ->from('diary_plants')
                            ->where('created_by', Auth::user()->id)
                            ->whereRaw("DATE(diary_date) = ?", [$diary_date])
                            ->groupBy('diary_id');
                    });
                $count = DiaryLabours::select('diary_date', 'submitted_by','diary_id')
                    ->whereRaw("DATE(diary_date) = ?", [$diary_date])
                    ->groupBy('diary_id')
                    ->union(function ($query) use ($diary_date) {
                        $query->select('diary_date', 'submitted_by','diary_id')
                            ->from('diary_materials')
                            ->where('created_by', Auth::user()->id)
                            ->whereRaw("DATE(diary_date) = ?", [$diary_date])
                            ->groupBy('diary_id');
                    })
                    ->union(function ($query) use ($diary_date) {
                        $query->select('diary_date', 'submitted_by','diary_id')
                            ->from('diary_plants')
                            ->where('created_by', Auth::user()->id)
                            ->whereRaw("DATE(diary_date) = ?", [$diary_date])
                            ->groupBy('diary_id');
                });
            }
        }
        if(!empty($request->input('columns.1.search.value')))
        {
            $search = $request->input('columns.1.search.value');
            if(in_array($role_id,$assigned_user_roles))
            {
                $notSubmmitedDiaries = DiaryStatus::select('diary_id')
                    ->join('users', 'diary_status.submitted_by', '=', 'users.id')
                    ->where('users.name', 'LIKE', '%' . $search . '%')
                    ->groupBy('diary_status.diary_id', 'diary_status.diary_date', 'diary_status.submitted_by')
                    ->select('diary_status.diary_date', 'diary_status.submitted_by', 'diary_status.diary_id');
                if($notSubmmitedDiaries->count() > 0){
                    $diaries  = $notSubmmitedDiaries;
                    $count    = $diaries;
                }else{
                    $diaries  = DiaryLabours::with('submittedBy')
                            ->join('users', 'diary_labours.submitted_by', '=', 'users.id')
                            ->where('created_by', Auth::user()->id)
                            ->where('users.name', 'LIKE', '%' . $search . '%')
                            ->groupBy('diary_labours.diary_id', 'diary_labours.diary_date', 'diary_labours.submitted_by')
                            ->select('diary_labours.diary_date', 'diary_labours.submitted_by', 'diary_labours.diary_id')
                        ->union(DiaryMaterials::with('submittedBy')
                            ->join('users', 'diary_materials.submitted_by', '=', 'users.id')
                            ->where('created_by', Auth::user()->id)
                            ->where('users.name', 'LIKE', '%' . $search . '%')
                            ->groupBy('diary_materials.diary_id', 'diary_materials.diary_date', 'diary_materials.submitted_by')
                            ->select('diary_materials.diary_date', 'diary_materials.submitted_by', 'diary_materials.diary_id'))
                        ->union(DiaryPlants::with('submittedBy')
                            ->join('users', 'diary_plants.submitted_by', '=', 'users.id')
                            ->where('created_by', Auth::user()->id)
                            ->where('users.name', 'LIKE', '%' . $search . '%')
                            ->groupBy('diary_plants.diary_id', 'diary_plants.diary_date', 'diary_plants.submitted_by')
                            ->select('diary_plants.diary_date', 'diary_plants.submitted_by', 'diary_plants.diary_id'));
                $count  = DiaryLabours::with('submittedBy')
                            ->join('users', 'diary_labours.submitted_by', '=', 'users.id')
                            ->where('created_by', Auth::user()->id)
                            ->where('users.name', 'LIKE', '%' . $search . '%')
                            ->groupBy('diary_labours.diary_id', 'diary_labours.diary_date', 'diary_labours.submitted_by')
                            ->select('diary_labours.diary_date', 'diary_labours.submitted_by', 'diary_labours.diary_id')
                        ->union(DiaryMaterials::with('submittedBy')
                            ->join('users', 'diary_materials.submitted_by', '=', 'users.id')
                            ->where('created_by', Auth::user()->id)
                            ->where('users.name', 'LIKE', '%' . $search . '%')
                            ->groupBy('diary_materials.diary_id', 'diary_materials.diary_date', 'diary_materials.submitted_by')
                            ->select('diary_materials.diary_date', 'diary_materials.submitted_by', 'diary_materials.diary_id'))
                        ->union(DiaryPlants::with('submittedBy')
                            ->join('users', 'diary_plants.submitted_by', '=', 'users.id')
                            ->where('created_by', Auth::user()->id)
                            ->where('users.name', 'LIKE', '%' . $search . '%')
                            ->groupBy('diary_plants.diary_id', 'diary_plants.diary_date', 'diary_plants.submitted_by')
                            ->select('diary_plants.diary_date', 'diary_plants.submitted_by', 'diary_plants.diary_id'));
                    }
            }else{
                $diaries = DiaryLabours::with('submittedBy')
                    ->join('users', 'diary_labours.submitted_by', '=', 'users.id')
                    ->where('created_by', Auth::user()->id)
                    ->where('users.name', 'LIKE', '%' . $search . '%')
                    ->groupBy( 'diary_labours.diary_id')
                    ->select('diary_labours.diary_date', 'diary_labours.submitted_by','diary_labours.diary_id')
                    ->union(DiaryMaterials::with('submittedBy')
                    ->join('users', 'diary_materials.submitted_by', '=', 'users.id')
                    ->where('created_by', Auth::user()->id)
                    ->where('users.name', 'LIKE', '%' . $search . '%')
                    ->groupBy('diary_materials.diary_id')
                    ->select('diary_materials.diary_date', 'diary_materials.submitted_by','diary_materials.diary_id'))
                    ->union(DiaryPlants::with('submittedBy')
                    ->join('users', 'diary_plants.submitted_by', '=', 'users.id')
                    ->where('created_by', Auth::user()->id)
                    ->where('users.name', 'LIKE', '%' . $search . '%')
                    ->groupBy('diary_plants.diary_id')
                    ->select('diary_plants.diary_date', 'diary_plants.submitted_by','diary_plants.diary_id'));
                $count  =   DiaryLabours::with('submittedBy')
                    ->join('users', 'diary_labours.submitted_by', '=', 'users.id')
                    ->where('created_by', Auth::user()->id)
                    ->where('users.name', 'LIKE', '%' . $search . '%')
                    ->groupBy('diary_labours.diary_id')
                    ->select('diary_labours.diary_date', 'diary_labours.submitted_by','diary_labours.diary_id')
                    ->union(DiaryMaterials::with('submittedBy')
                        ->join('users', 'diary_materials.submitted_by', '=', 'users.id')
                        ->where('created_by', Auth::user()->id)
                        ->where('users.name', 'LIKE', '%' . $search . '%')
                        ->groupBy('diary_materials.diary_id')
                        ->select('diary_materials.diary_date', 'diary_materials.submitted_by','diary_materials.diary_id'))
                    ->union(DiaryPlants::with('submittedBy')
                        ->join('users', 'diary_plants.submitted_by', '=', 'users.id')
                        ->where('created_by', Auth::user()->id)
                        ->where('users.name', 'LIKE', '%' . $search . '%')
                        ->groupBy('diary_plants.diary_id')
                        ->select('diary_plants.diary_date', 'diary_plants.submitted_by','diary_plants.diary_id'));
            }
        }
        if(!empty($request->input('columns.2.search.value'))){
            $status = $request->input('columns.2.search.value');
            if(in_array($role_id,$assigned_user_roles))
            {
                $diaries = DiaryStatus::select('diary_id')
                ->where('status',$status)
                ->groupBy('diary_status.diary_id', 'diary_status.diary_date', 'diary_status.submitted_by')
                ->select('diary_status.diary_date', 'diary_status.submitted_by', 'diary_status.diary_id');
                $count = DiaryStatus::select('diary_id')
                    ->where('status',$status)
                    ->groupBy('diary_status.diary_id', 'diary_status.diary_date', 'diary_status.submitted_by')
                    ->select('diary_status.diary_date', 'diary_status.submitted_by', 'diary_status.diary_id');
            }else{
                $diaries = DiaryLabours::select('diary_date', 'submitted_by', 'diary_id')
                ->where('created_by', Auth::user()->id)
                    ->where('status', $status)
                    ->groupBy('diary_id')
                    ->union(function ($query) use ($status) {
                        $query->select('diary_date', 'submitted_by', 'diary_id')
                            ->from('diary_materials')
                            ->where('created_by', Auth::user()->id)
                            ->where('status', $status)
                            ->groupBy('diary_id');
                    })
                    ->union(function ($query) use ($status) {
                        $query->select('diary_date', 'submitted_by', 'diary_id')
                            ->from('diary_plants')
                            ->where('created_by', Auth::user()->id)
                            ->where('status', $status)
                            ->groupBy('diary_id');
                    });
                $count = DiaryLabours::select('diary_date', 'submitted_by', 'diary_id')
                ->where('created_by', Auth::user()->id)
                    ->where('status', $status)
                    ->groupBy('diary_id')
                    ->union(function ($query) use ($status) {
                        $query->select('diary_date', 'submitted_by', 'diary_id')
                            ->from('diary_materials')
                            ->where('created_by', Auth::user()->id)
                            ->where('status', $status)
                            ->groupBy('diary_id');
                    })
                    ->union(function ($query) use ($status) {
                        $query->select('diary_date', 'submitted_by', 'diary_id')
                            ->from('diary_plants')
                            ->where('created_by', Auth::user()->id)
                            ->where('status', $status)
                            ->groupBy('diary_id');
                    });
            }
        }
        $totalData              = $count->count();
        $totalFiltered          = $count->count();
        $diaries                = $diaries->orderBy($order,$dir)->get();
        $data = array();
        if(!empty($diaries)){
            $i = 0;
            foreach ($diaries as $row)
            {
                $date                               =  \Carbon\Carbon::parse($row->diary_date)->format('d-m-Y');
                $user_id                            =  $row->submitted_by;
                $check_status                       =  DiaryStatus::where(['diary_date'=>$row->diary_date,'submitted_by'=>$row->submitted_by,'diary_id'=>$row->diary_id])->first();
                $uid                                =  $row->diary_id;
                $getDiaryLabProId = DiaryLabours::where('diary_id', $uid)->pluck('project_id')->unique()->implode(',');
                $getProject = Projects::find($getDiaryLabProId);;
                $getProjectName = isset($getProject) && isset($getProject->project_name) && $getProject->project_name ? $getProject->project_name : '';
                $getProjectNumber = isset($getProject) && isset($getProject->project_number) && $getProject->project_number ? $getProject->project_number : '';
                $show_dropdown = false;
                if($check_status){
                    $uid                               =  $check_status->diary_id;
                    $status                            = $check_status->status;
                    $result                            =  $this->DiaryActionButtons($date,$user_id,$check_status,$uid);
                    $result                            = json_decode($result,true);
                    $add_url                           =  $result['html'];
                    $original_status                   = 'Submitted';
                    $oclass = 'pending';
                    if($status == 2) {
                        $original_status                   = 'Approved';
                        $oclass = 'approved';
                    }
                    $submit                            =  '<span class='.$oclass.'>'.$original_status.'</span>';
                    $show_dropdown                      = true;
                }else{
                    $status                            = 1;
                    $result                            =  $this->DiaryActionButtons($date,$user_id,$check_status,$uid);
                    $result                            = json_decode($result,true);
                    $add_url                           =  $result['html'];
                    $submit                            =  $result['info'];
                }
                $i++;
                $nestedData['diary_date']           =   $date;
                $nestedData['submitted_by']         =   getUserName($row->submitted_by);
                $nestedData['status']               =   $status;
                $nestedData['project_name']         =   $getProjectName;
                $nestedData['project_number']       =   $getProjectNumber;
                $nestedData['action']               =   $add_url;
                $nestedData['submit_to_diary']      =   $submit;
                $nestedData['diary_id']             =   $row->diary_id;
                $nestedData['show_dropdown']        =   $show_dropdown;
                $data[]                             =   $nestedData;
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

    public function DiaryActionButtons($diary_date,$user_id,$diary_status,$uid){
        $html                 = '';
        $info                 = '';
        $labourneo            = CountDiaryLabourCount($diary_date, $user_id, 1,$uid);
        $labourhire           = CountDiaryLabourCount($diary_date, $user_id, 2,$uid);
        $plant                = CountDiaryPlant($diary_date, $user_id,$uid);
        $minor_plant          = CountDiaryMinorPlant($diary_date, $user_id,$uid);
        $material             = CountDiaryMaterial($diary_date, $user_id,$uid);
        $diary_form           = DiaryFormsCount($diary_date, $user_id,$uid);
        $diary_sub_contractor = DiarySubcontractorsCount($diary_date, $user_id,$uid);   
        $diary_date           = \Carbon\Carbon::parse($diary_date)->format('Y-m-d');
        $diary_count          = DiaryStatus::where(['diary_date'=>$diary_date,'diary_id'=>$uid])->count();
        $neo                  = DiaryLabours::where(['diary_date'=>$diary_date,'submitted_by'=>$user_id,'labour_type'=>1,'diary_id'=>$uid])->first();
        $hire                 = DiaryLabours::where(['diary_date'=>$diary_date,'submitted_by'=>$user_id,'labour_type'=>2,'diary_id'=>$uid])->first();
        $plant_status         = DiaryPlants::where(['diary_date'=>$diary_date,'submitted_by'=>$user_id,'diary_id'=>$uid])->first();
        $minor_plant_status   = DiaryMinorPlant::where(['diary_date'=>$diary_date,'submitted_by'=>$user_id,'diary_id'=>$uid])->first();
        $meterial_status      = DiaryMaterials::where(['diary_date'=>$diary_date,'submitted_by'=>$user_id,'diary_id'=>$uid])->first();
        $form_status          = DiaryForms::where(['diary_date'=>$diary_date,'diary_id'=>$uid])->first();
        $subcontractor_status = DiarySubcontractors::where(['diary_date'=>$diary_date,'diary_id'=>$uid])->first();
        if($labourneo > 0){
            $labour     = 1;
        }else{
            $labour     = 0;
        }
        if($labourhire > 0 ){
            $labour1     = 1;
        }else{
            $labour1     = 0;
        }
        if($neo){
            if($neo->status == 7){
                $neo_url       =  route('hr.diary.labour.edit',[$diary_date,$user_id,1,$uid]);
                $n_class       =  "pen";
                $n_btn_class   =  "btn-secondary";
                $n_target      =  'target="_blank"';
            }else if($neo->status == 1 || $neo->status == 2){
                $neo_url            =  route('hr.diary.labour.show',[$diary_date,$user_id,1,$uid]);
                $n_class            =  "check";
                $n_btn_class        =  "btn-primary check";
                $n_target           =  'target="_blank"';
            }
        }else{
            if($diary_count > 0){
                $neo_url            =  'javascript:void(0)';
                $n_class            =  "ban";
                $n_btn_class        =  "btn-info";
                $n_target           =  '';
            }else{
                $neo_url            =  route('hr.diary.labour.create',[$diary_date,$user_id,1,$uid]);
                $n_class            =  "plus";
                $n_btn_class        =  "btn-secondary";
                $n_target           =  'target="_blank"';
            }
        } 
        if($hire){
            if($hire->status == 7){
                $hire_url        =   route('hr.diary.labour.edit',[$diary_date,$user_id,2,$uid]);
                $h_class         =   "pen";
                $h_btn_class     =   "btn-secondary";
                $h_target        =   'target="_blank"';
            }else if($hire->status == 1 || $hire->status == 2){
                $hire_url        =    route('hr.diary.labour.show',[$diary_date,$user_id,2,$uid]);
                $h_class         =    "check";
                $h_btn_class     =    "btn-primary check";
                $h_target        =    'target="_blank"';
            }
        }else{
            if($diary_count > 0){
                $hire_url            =      'javascript:void(0)';
                $h_class             =      "ban";
                $h_btn_class         =      "btn-info";
                $h_target            =      '';
            }else{
                $hire_url            =      route('hr.diary.labour.create',[$diary_date,$user_id,2,$uid]);
                $h_class             =      "plus";
                $h_btn_class         =      "btn-secondary";
                $h_target            =      'target="_blank"';
            }
        }
        if($plant_status){
            if($plant_status->status == 7){
                $plant_url       =   route('hr.diary.plant.edit',[$diary_date,$user_id,$uid]);
                $p_class         =   "pen";
                $p_btn_class     =   "btn-secondary";
                $p_target        =   'target="_blank"';
            }else if($plant_status->status == 1 || $plant_status->status == 2){
                $plant_url       =   route('hr.diary.plant.show',[$diary_date,$user_id,$uid]);
                $p_class         =   "check";
                $p_btn_class     =   "btn-primary check";
                $p_target        =   'target="_blank"';
            }
        }else{
            $plant_url           =   route('hr.diary.plant.create',[$diary_date,$user_id,$uid]);
            $p_class             =   "plus";
            $p_btn_class         =   "btn-secondary";
            $p_target            =   'target="_blank"';
        }
        if($minor_plant_status){
            if($minor_plant_status->status == 7){
                $minor_plant_url       =   route('hr.diary.minor.plant.edit',[$diary_date,$user_id,$uid]);
                $m_p_class         =   "pen";
                $m_p_btn_class     =   "btn-secondary";
                $m_p_target        =   'target="_blank"';
            }else if($minor_plant_status->status == 1 || $minor_plant_status->status == 2){
                $minor_plant_url       =   route('hr.diary.minor.plant.show',[$diary_date,$user_id,$uid]);
                $m_p_class         =   "check";
                $m_p_btn_class     =   "btn-primary check";
                $m_p_target        =   'target="_blank"';
            }
        }else{
            $minor_plant_url           =   route('hr.diary.minor.plant.create',[$diary_date,$user_id,$uid]);
            $m_p_class             =   "plus";
            $m_p_btn_class         =   "btn-secondary";
            $m_p_target            =   'target="_blank"';
        }
        if($form_status){   
                   
            $form_url        =   route('hr.diary.form.show',[$diary_date,$user_id,$uid]);
            $f_class         =   "pen";
            $f_btn_class     =   "btn-primary check";
            $f_target        =   'target="_blank"';            
        }else{
            $form_url        =   route('hr.diary.form.create',[$diary_date,$user_id,$uid]);
            $f_class         =   "plus";
            $f_btn_class     =   "btn-secondary";
            $f_target        =   'target="_blank"';
        }
        if($subcontractor_status)
        {    
            $subcontractor_url       =   route('hr.diary.subcontractor.show',[$diary_date,$user_id,$uid]);
            $s_class         =   "pen";
            $s_btn_class     =   "btn-primary check";
            $s_target        =   'target="_blank"';            
        }else{
            $subcontractor_url   =   route('hr.diary.subcontractor.create',[$diary_date,$user_id,$uid]);
            $s_class             =   "plus";
            $s_btn_class         =   "btn-secondary";
            $s_target            =   'target="_blank"';
        }
        if($meterial_status){
            if($meterial_status->status == 7){
                $material_url   =   route('hr.diary.material.edit',[$diary_date,$user_id,$uid]);
                $m_class        =   "pen";
                $m_btn_class    =   "btn-secondary";
                $m_target       =   'target="_blank"';
            }else if($meterial_status->status == 1 || $meterial_status->status == 2){
                $material_url   =    route('hr.diary.material.show',[$diary_date,$user_id,$uid]);
                $m_class        =   "check";
                $m_btn_class    =   "btn-primary check";
                $m_target       =   'target="_blank"';
            }
        }else{
            $material_url       =   route('hr.diary.material.create',[$diary_date,$user_id,$uid]);
            $m_class            =   "plus";
            $m_btn_class        =   "btn-secondary";
            $m_target           =   'target="_blank"';
        }
        $empty = [];
        if($labour == 0) {
            $empty[] = [$labour];
        }
        if($labour1 == 0) {
            $empty[] = [$labour1];
        }
        if($plant == 0) {
            $empty[] = [$plant];
        }
        if($minor_plant == 0) {
            $empty[] = [$minor_plant];
        }
        if($diary_form == 0) {
            $empty[] = [$diary_form];
        }
        if($material == 0) {
            $empty[] = [$material];
        }
        if($diary_sub_contractor == 0) {
            $empty[] = [$diary_sub_contractor];
        }
        $remaining = count($empty);
            if(empty($empty)) {
                $html .= '<a href="'.$neo_url.'" '.$n_target.' class="btn btn-sm '.$n_btn_class.'"><i class="fa-sharp fa-solid fa-'.$n_class.'-circle"></i> Labour Neo</a>';
                $html .= '<a href="'.$hire_url.'" '.$h_target.' class="btn btn-sm '.$h_btn_class.'"><i class="fa-sharp fa-solid fa-'.$h_class.'-circle"></i> Labour Hire</a>';
                $html .= '<a href="'.$plant_url.'" '.$p_target.'class="btn btn-sm '.$p_btn_class.'"><i class="fa-sharp fa-solid fa-'.$p_class.'-circle"></i> Plant</a>';
                $html .= '<a href="'.$minor_plant_url.'" '.$m_p_target.'class="btn btn-sm '.$m_p_btn_class.'"><i class="fa-sharp fa-solid fa-'.$m_p_class.'-circle"></i>Minor Plant</a>';
                $html .= '<a href="'.$material_url.'" '.$m_target.' class="btn btn-sm '.$m_btn_class.'"><i class="fa-sharp fa-solid fa-'.$m_class.'-circle"></i> Materials</a>';
                $html .= '<a href="'.$form_url.'" '.$f_target.' class="btn btn-sm '.$f_btn_class.'"><i class="fa-sharp fa-solid fa-'.$f_class.'-circle"></i> Diary Form</a>';
                $html .= '<a href="'.$subcontractor_url.'" '.$s_target.' class="btn btn-sm '.$s_btn_class.'"><i class="fa-sharp fa-solid fa-'.$s_class.'-circle"></i> Subcontractor</a>';
                if(empty($diary_status)){
                    $info = '<a href="'.route('hr.diary.create',[$diary_date,$user_id,$uid]).'" class="btn btn-sm btn-primary" target="_blank">Submit Diary</a>';
                }
            } else {
                $html .= '<a href="'.$neo_url.'"  '.$n_target.' class="btn btn-sm '.$n_btn_class.'"><i class="fa-sharp fa-solid fa-'.$n_class.'-circle"></i> Labour Neo</a>';
                $html .= '<a href="'.$hire_url.'" '.$h_target.' class="btn btn-sm '.$h_btn_class.'"><i class="fa-sharp fa-solid fa-'.$h_class.'-circle"></i> Labour Hire</a>';
                $html .= '<a href="'.$plant_url.'"  '.$p_target.' class="btn btn-sm '.$p_btn_class.'"><i class="fa-sharp fa-solid fa-'.$p_class.'-circle"></i> Plant</a>';
                $html .= '<a href="'.$minor_plant_url.'"  '.$m_p_target.' class="btn btn-sm '.$m_p_btn_class.'"><i class="fa-sharp fa-solid fa-'.$m_p_class.'-circle"></i>Minor Plant</a>';
                $html .= '<a href="'.$material_url.'"  '.$m_target.' class="btn btn-sm '.$m_btn_class.'"><i class="fa-sharp fa-solid fa-'.$m_class.'-circle"></i> Materials</a>';
                $html .= '<a href="'.$form_url.'" '.$f_target.' class="btn btn-sm '.$f_btn_class.'"><i class="fa-sharp fa-solid fa-'.$f_class.'-circle"></i> Diary Form</a>';
                $html .= '<a href="'.$subcontractor_url.'" '.$s_target.' class="btn btn-sm '.$s_btn_class.'"><i class="fa-sharp fa-solid fa-'.$s_class.'-circle"></i> Subcontractor</a>';
                $info = '<span class="pending">You have '.$remaining.' pending for daily diaries. Please take action.</span>';
            }
        $json_data =  array('html'=>$html,'info'=>$info);
        return json_encode($json_data,true); 
    }

    public function getSubcontractorLatestRecord(Request $request)
    {
        $diaryDate = $request->get('dairy_date');
        $diaryDate =  isset($diaryDate) && $diaryDate ? date('Y-m-d', strtotime($diaryDate)) : '';

        $diaryRecord = DiarySubcontractors::select('diary_id','project_id','diary_date')
                            ->where('diary_date', $diaryDate)
                            ->orderBy('diary_id', 'desc')
                            ->first();
        $previousUrl = url()->previous();
        if (strpos($previousUrl, '-') !== false) { 
            $project_id = isset($diaryRecord->project_id) && $diaryRecord->project_id ? $diaryRecord->project_id : null; 
        } else {
            $project_id = null; 
        }
        $diary_id = isset($diaryRecord->diary_id) && $diaryRecord->diary_id ? $diaryRecord->diary_id : null; 
        $latestRecord = DiarySubcontractors::with('hourqty','subcontractor','asset','workType','units') 
                        ->where('project_id',$project_id)
                        ->where('diary_date', $diaryDate)   
                        ->where('diary_id', $diary_id)
                        ->get();
        if ($latestRecord) {
            return response()->json($latestRecord);
        } else {
            return response()->json(['message' => 'No record found'], 404);
        }
    }

    public function SubcontractorList($uid){
        $role                  = Auth::user()->roles->first();
        $role_id               = $role->id;
        $assigned_user_roles   = [4,8,7];
        if(in_array($role_id,$assigned_user_roles)){
            $count = DiarySubcontractors::where('diary_id',$uid)->with('hourqty')->orderBy('diary_date')->count();
        }else{
            $count = DiarySubcontractors::where('diary_id',$uid)->with('hourqty')->where('created_by',Auth::user()->id)->orderBy('diary_date')->count();
        }
        return view('hr.diary.subcontractor_diary_list',compact('count','uid'));
    }

    public function subcontractorCreate($date,$user_id,$uid){
        $projects            = Projects::get()->map->only('project_number', 'id');
        $business_names = SubcontractorNameList::all();
        $type_works = SubcontractorTypeWork::all();
        $units = Units::where('type', 1)
            ->get()
            ->map->only('name', 'id')
            ->sortBy(function ($unit) {
                return $unit['id'] == 12 ? PHP_INT_MAX : $unit['id'];
            })
            ->values();
        $assets              = Assets::get()->map->only('asset_name','asset_code','id');
        $carbonDate = Carbon::parse($date);
        $user=Auth::user();
        $day = $carbonDate->format('l');
        $labourLeaveCode = LabourLeaveCode::where('type', 'like', '%sub_contractor%')->where('status',1)->get();
        return view('hr.diary.subcontractor_create',compact('projects','business_names','type_works','assets','date','user_id','uid','user','day','labourLeaveCode','units'));
    }

    public function SubcontractorStore(Request $request,$date,$user_id,$uid)
    {
        $dataUid = getProjectDetailsFromUrl()['diaryId'];
        $uid = $dataUid;
        if (isset($request->subcontractor) && is_array($request->subcontractor)) {
            $subcontractor = $request->subcontractor;

            if(!empty($request->submit)){
                $status     = 1;
            }
            else if(!empty($request->save_draft)){
                $status     = 7;
            }

            foreach ($subcontractor['subcont'] as $index => $item) {
                $asset_id       = $subcontractor['asset'][$index];
                $work_type           = $subcontractor['work_type'][$index];
                $unit_id = $subcontractor['unit'][$index] ?? null;
                $docket_number           = $subcontractor['docket_number'][$index];
                $docket_file = '';
                if ($request->hasFile("subcontractor.docket.$index")) {
                    $file = $request->file("subcontractor.docket.$index");
                    $path = $file->store('public/diary/subcontractor/dockets');
                    $docket_file = basename($path);
                }
                $unitother = ($unit_id == 12);
                if ($unitother && !empty($subcontractor['other'][$index])) {
                    $newunit = Units::create([
                        'name' => $subcontractor['other'][$index],
                        'type' => 1,
                        'status' => 1,
                    ]);
                    $unit_id = $newunit->id;
                }

                $data = [
                    'subcontractor_id'   => $item,
                    'assets_id'     => $asset_id,
                    'work_type'     => $work_type,
                    'unit'          => $unit_id,
                    'diary_date'    => Carbon::parse($date)->format('Y-m-d'),
                    'submitted_by'  => $user_id,
                    'diary_id'      => $uid,
                    'project_id'      => getProjectDetailsFromUrl()['project_id'],
                    'created_by'    => Auth::user()->id,
                    'notes'         => $request->notes ?? '',
                    'status'        => $status,
                    'docket'        =>$docket_number,
                    'docket_file'   => $docket_file ?? '',
                ];
                $diary          = DiarySubcontractors::create($data);
                if (isset($subcontractor['qty'][$index][1])) {
                    foreach ($subcontractor['qty'][$index][1] as $key => $item) {
                        if (isset($subcontractor['code'][$index][1][$key])) {
                            $code_id = $subcontractor['code'][$index][1][$key];
                            $data1 = [
                                'code_id' => $code_id,
                                'qty' => $item,
                                'sid' => $diary->id,
                            ];
                            DiarySubcontractorCodes::create($data1);
                        }
                    }
                }
            }
            return redirect()->route('hr.diary.subcontractor.list',[$uid])
            ->with('success','Subcontractor diary created successfully');
        }
    }

    public function subcontractorEdit($date,$user_id,$uid){
        if (strtotime($date) !== false) {
            $diary_date            = \Carbon\Carbon::parse($date)->format('Y-m-d');
            $role                  = Auth::user()->roles->first();
            $role_id               = $role->id;
            $assigned_user_roles   = [4,8,7];
            if(in_array($role_id,$assigned_user_roles)){
                $diarysubcontractors       =  DiarySubcontractors::with('hourqty','subcontractor','asset','workType','units')->where(['diary_date'=>$diary_date,'submitted_by'=>$user_id,'diary_id'=>$uid])->get();
            }else{
                $diarysubcontractors       =  DiarySubcontractors::with('hourqty','subcontractor','asset','workType','units')->where(['diary_date'=>$diary_date,'submitted_by'=>$user_id,'diary_id'=>$uid])->get();
            }
            $labourLeaveCode    = LabourLeaveCode::where('type', 'like', '%dry_plant%')->where('status',1)->get();
            // $units             = Units::where('type',1)->get()->map->only('name', 'id');
            $units = Units::where('type', 1)
                ->get()
                ->map->only('name', 'id')
                ->sortBy(function ($unit) {
                    return $unit['id'] == 12 ? PHP_INT_MAX : $unit['id'];
                })
                ->values();
            $carbonDate = Carbon::parse($date);
            $user=Auth::user();
            $day = $carbonDate->format('l');
            if($diarysubcontractors){
                $projects            = Projects::get()->map->only('project_number', 'id');
                $suppliers           = SupplierCategories::get()->map->only('name', 'id');
                $business_names      = SubcontractorNameList::all();
                $type_works          = SubcontractorTypeWork::all();
                // $assets              = Assets::get()->map->only('asset_number', 'id');
                $assets              = Assets::get()->map->only('asset_name','asset_code', 'id');
                return view('hr.diary.subcontractor_edit',compact('diarysubcontractors','projects','business_names','type_works','assets','date','user_id','uid','user','day','labourLeaveCode','units'));
            }
        }else{
            abort(401, "Plant not found");
        }
    }

    public function SubcontractorUpdate(Request $request, $date, $user_id)
    {
        $dataUid = getProjectDetailsFromUrl()['diaryId'];
        $uid = $dataUid;
        $project_id = (int) getProjectDetailsFromUrl()['project_id'];
        if (!isset($request->subcontractor) || !is_array($request->subcontractor)) {
            return redirect()->back()->with('error', 'Invalid subcontractor data');
        }
        $subcontractor = $request->subcontractor;
        $status = !empty($request->submit) ? 1 : (!empty($request->save_draft) ? 7 : null);
        $diary_date = Carbon::parse($date)->format('Y-m-d');
        foreach ($subcontractor['subcont'] as $index => $subcontractor_id) {
            $asset_id = $subcontractor['asset'][$index] ?? null;
            if (!$asset_id) continue; 
            $work_type = $subcontractor['work_type'][$index] ?? null;
            $unit_id = $subcontractor['unit'][$index] ?? null;
            $docket_number = $subcontractor['docket_number'][$index] ?? null;
            if ($unit_id == 12 && !empty($subcontractor['other'][$index])) {
                $newUnit = Units::create([
                    'name'   => $subcontractor['other'][$index],
                    'type'   => 1,
                    'status' => 1,
                ]);
                $unit_id = $newUnit->id;
            }

           $updateData = [
                'unit'        => $unit_id,
                'docket'      => $docket_number,
                'notes'       => $request->notes ?? '',
                'status'      => $status,
                'work_type'   => (int) $work_type,
                'diary_date'  => $diary_date,
                'project_id'  => $project_id,
                'created_by'  => Auth::id(),
            ];
            if ($request->hasFile("subcontractor.docket.$index")) {
                $file = $request->file("subcontractor.docket.$index");
                $path = $file->store('public/diary/subcontractor/dockets');
                $updateData['docket_file'] = basename($path);
            }

            $diary = DiarySubcontractors::updateOrCreate(
                [
                    'diary_id'         => $uid,
                    'submitted_by'     => $user_id,
                    'subcontractor_id' => $subcontractor_id,
                    'assets_id'        => $asset_id,
                ],
                $updateData
            );
            $existingCodes = DiarySubcontractorCodes::where('sid', $diary->id)->delete();
            foreach ($subcontractor['qty'][$index][1] as $key => $item_qty) {        
                $code_id = $subcontractor['code'][$index][$key] ?? null;
                if($code_id !="") {
                    DiarySubcontractorCodes::create([
                        'code_id' => $code_id,
                        'qty'     => $item_qty,
                        'sid'     => $diary->id,
                    ]);
                }
            }
        }

        return redirect()->route('hr.diary.subcontractor.list', [$dataUid])
            ->with('success', 'Subcontractor diary updated successfully');
    }

    public function SubcontractorDataTableList(Request $request,$uid){
        $columns = array(
            0 =>'s_no',
            1 =>'diary_date',
            2 =>'submitted_by',
            3 =>'status',
            4 =>'action',
        );
        $limit            = $request->input('length');
        $start            = $request->input('start');
        $order            = $columns[$request->input('order.0.column')];
        $dir              = $request->input('order.0.dir');
        $role                  = Auth::user()->roles->first();
        $role_id               = $role->id;
        $assigned_user_roles   = [4,8,7];
        if(in_array($role_id,$assigned_user_roles)){
            $count            = DiarySubcontractors::where('diary_id',$uid);
            $diarylabours     = DiarySubcontractors::where('diary_id',$uid);
        }else{
            $count            = DiarySubcontractors::where('diary_id',$uid)->where('created_by',Auth::user()->id);
            $diarylabours     = DiarySubcontractors::where('diary_id',$uid)->where('created_by',Auth::user()->id);
        }
        if(!empty($request->input('columns.1.search.value'))){
            $search          =   $request->input('columns.1.search.value');
            if(!empty($search)){
                $diary_date =  \Carbon\Carbon::parse($search)->format('Y-m-d');
                $diarylabours->whereDate('diary_date', $diary_date);
                $count->whereDate('diary_date', $diary_date);
            }
        }
        if(!empty($request->input('columns.2.search.value'))){
            $search          =   $request->input('columns.2.search.value');
            if(!empty($search)){
                $diarylabours->whereHas('user', function ($query) use ($search) {
                    $query->where('name', 'like', "%$search%");
                });
                $count->whereHas('user', function ($query) use ($search) {
                    $query->where('name', 'like', "%$search%");
                });
            }
        }
        if(!empty($request->input('columns.3.search.value'))){
            $search          =   $request->input('columns.3.search.value');
            if(!empty($search)){
                if($search == 1){
                    $diarylabours->where('status', $search);
                    $diarylabours->orWhere('status', 7);
                    $count->where('status', $search);
                    $count->orWhere('status', 7);
                }else{
                    $diarylabours->where('status', $search);
                    $count->where('status', $search);
                }
            }
        }
        $totalData              = $count->get()->groupBy('submitted_by', 'diary_date')->count();
        $totalFiltered          = $count->get()->groupBy('submitted_by', 'diary_date')->count();
        $diarylabours           = $diarylabours->offset($start)
                                ->orderBy($order,$dir)
                                ->groupBy('submitted_by', 'diary_date')
                                ->limit($limit)->get();
        $data = array();
        if(!empty($diarylabours)){
            $i = 0;
            foreach ($diarylabours as $row){
                $i++;
                $date                               =  \Carbon\Carbon::parse($row->diary_date)->format('d-m-Y');
                if($row->status == 1){
                    $status                         = '<span class="pending">Pending</span>';
                }else if($row->status == 2){
                    $status                         = '<span class="approved">Approved</span>';
                }else if($row->status == 3){
                    $status                         = '<span class="rejected">Rejected</span>';
                }else if($row->status == 7){
                    $status                         = '<span class="pending">Pending</span>';
                }
                $edit_url   = '';
                if($row->status == 7){
                    $route_url                                      =   route('hr.diary.subcontractor.edit',[$date,$row->submitted_by,$uid]);
                    $edit_url                                       =   "<a href='{$route_url}' data-toggle='tooltip' data-placement='top' title='Edit Plant'> <i class='fa-solid fa-pencil'></i></a>";
                }
                $s_url                                              =  route('hr.diary.subcontractor.show',[$date,$row->submitted_by,$uid]);
                $show_url                                           =  " <a href='{$s_url}' data-toggle='tooltip' data-placement='top' title='View Subcontractor'> <i class='fa-solid fa-eye'></i></a>";
                $nestedData['s_no']                                 =   $i;
                $nestedData['diary_date']                           =   $date;
                $nestedData['submitted_by']                         =   getUserName($row->submitted_by);
                $nestedData['status']                               =   $status;
                $nestedData['action']                               =   $edit_url.$show_url;
                $data[]                                             =   $nestedData;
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

    public function subcontractorShow($date,$user_id,$uid){
        if (strtotime($date) !== false) {
            $diary_date            = \Carbon\Carbon::parse($date)->format('Y-m-d');
            $role                  = Auth::user()->roles->first();
            $role_id               = $role->id;
            $assigned_user_roles   = [4,8,7];
            if(in_array($role_id,$assigned_user_roles)){
                $diarysubcontractors       =  DiarySubcontractors::with('subcontractor','asset','workType','units')->where(['diary_date'=>$diary_date,'submitted_by'=>$user_id,'diary_id'=>$uid])->get();
            }else{
                $diarysubcontractors       =  DiarySubcontractors::with('subcontractor','asset','workType','units')->where(['diary_date'=>$diary_date,'submitted_by'=>$user_id,'diary_id'=>$uid])->get();
            }
            $labourLeaveCode    = LabourLeaveCode::where('type', 'like', '%dry_plant%')->where('status',1)->get();
            // $units             = Units::where('type',1)->get()->map->only('name', 'id');
            $units = Units::where('type', 1)
                ->get()
                ->map->only('name', 'id')
                ->sortBy(function ($unit) {
                    return $unit['id'] == 12 ? PHP_INT_MAX : $unit['id'];
                })
                ->values();
            $carbonDate = Carbon::parse($date);
            $user=Auth::user();
            $day = $carbonDate->format('l');
            if($diarysubcontractors){
                $projects            = Projects::get()->map->only('project_number', 'id');
                $suppliers           = SupplierCategories::get()->map->only('name', 'id');
                // $assets              = Assets::get()->map->only('asset_number', 'id');
                $assets              = Assets::get()->map->only('asset_name', 'id');
                return view('hr.diary.subcontractor_show',compact('projects','suppliers','assets','date','user_id','day','user','diarysubcontractors','uid','labourLeaveCode','units'));
            }
        }else{
            abort(401, "Plant not found");
        }
    }

    public function formCreate($date,$user_id,$uid){
        $carbonDate = Carbon::parse($date);
        $user=Auth::user();
        $day = $carbonDate->format('l');
        return view('hr.diary.form_create',compact('date','user_id','uid','user','day'));
    }

    public function formStore(Request $request,$date,$user_id,$uid)
    {
        $all=$request->all();
        $projectData = getProjectDetailsFromUrl();
        if ($request->hasFile('form.prestart_meeting.0')) {
             $prestart_meeting         = $request->file('form.prestart_meeting.0');
             $fileName       = time() . '_' . $prestart_meeting->getClientOriginalName();
             $path           = $prestart_meeting->store('public/diary/form');
             $prestart_meeting_file    = basename($path);
        }
        if ($request->hasFile('form.staff_indications.0')) {
            $staff_indications         = $request->file('form.staff_indications.0');
            $fileName       = time() . '_' . $staff_indications->getClientOriginalName();
            $path           = $staff_indications->store('public/diary/form');
            $staff_indications_file    = basename($path);
       }
       if ($request->hasFile('form.incident_reports.0')) {
             $incident_reports         = $request->file('form.incident_reports.0');
             $fileName       = time() . '_' . $incident_reports->getClientOriginalName();
             $path           = $incident_reports->store('public/diary/form');
             $incident_reports_file    = basename($path);
        }
        if ($request->hasFile('form.toolbox_meeting.0')) {
            $toolbox_meeting         = $request->file('form.toolbox_meeting.0');
            $fileName       = time() . '_' . $toolbox_meeting->getClientOriginalName();
            $path           = $toolbox_meeting->store('public/diary/form');
            $toolbox_meeting_file    = basename($path);
        }
        if ($request->hasFile('form.site_audit.0')) {
            $site_audit         = $request->file('form.site_audit.0');
            $fileName       = time() . '_' . $site_audit->getClientOriginalName();
            $path           = $site_audit->store('public/diary/form');
            $site_audit_file    = basename($path);
        }
        if ($request->hasFile('form.plant_movement_record.0')) {
            $plant_movement_record         = $request->file('form.plant_movement_record.0');
            $fileName       = time() . '_' . $plant_movement_record->getClientOriginalName();
            $path           = $plant_movement_record->store('public/diary/form');
            $plant_movement_record_file    = basename($path);
        }
        if ($request->hasFile('form.weekly_site_inspection.0')) {
            $weekly_site_inspection         = $request->file('form.weekly_site_inspection.0');
            $fileName       = time() . '_' . $weekly_site_inspection->getClientOriginalName();
            $path           = $weekly_site_inspection->store('public/diary/form');
            $weekly_site_inspection_file    = basename($path);
        }
        $data = [
            'submitted_by'=>Auth::user()->id,
            'diary_date'=>Carbon::parse($date)->format('Y-m-d'),
            // 'diary_id'      => $uid,
            'diary_id'      => $projectData['diaryId'],
            'project_id'      => $projectData['project_id'],
            'created_by'    => Auth::user()->id,
            'weather_conditions'   => json_encode($request->weather_conditions,true),
            'number_of_personals'      => $request->number_of_personnels,
            'visitor_name'          =>$request->visitor_name,
            'visitor_organisation'  => $request->visitor_organisation,
            'visitor_time_in'    => $request->time_in,
            'visitor_time_out'  => $request->time_out,
            'variations'      => $request->variations,
            'summary_of_day'    => $request->summary_of_day,
            'other_comment'         => $request->other_comments ?? '',
            'prestart_meeting'  =>$prestart_meeting_file ?? '',
            'staff_inductions'  =>$staff_indications_file ?? '',
            'incident_reports'  =>$incident_reports_file ?? '',
            'toolbox_meeting'  =>$toolbox_meeting_file ?? '',
            'site_audit'  =>$site_audit_file ?? '',
            'plant_movement_report'  =>$plant_movement_record_file ?? '',
            'weekly_site_inspection'  =>$weekly_site_inspection_file ?? '',
        ];
            $formId = DiaryForms::create($data);
            $visitorData = $request->input('visitor_data');
            $visitorNames = $visitorData['visitor_name'] ?? [];
            $visitorOrganisations = $visitorData['visitor_organisation'] ?? [];
            $timeIn = $visitorData['time_in'] ?? [];
            $timeOut = $visitorData['time_out'] ?? [];
            $variations = $visitorData['variations'] ?? [];
            foreach ($visitorNames as $key => $name) {
                DailyFormVisitor::create([
                    'daily_form_id' => $formId->id,
                    'visitor_name' => $name,
                    'visitor_organisation' => $visitorOrganisations[$key] ?? null,
                    'time_in' => $timeIn[$key] ?? null,
                    'time_out' => $timeOut[$key] ?? null,
                    'variations' => $variations[$key] ?? null, 
                ]);
            }
        return redirect()->route('hr.diary.form.list')
            ->with('success','Form diary created successfully');
    }

    public function FormList(){
        $all_forms=DiaryForms::with('daily_form_visitors')->orderBy('diary_forms.id','desc')->get();
        foreach($all_forms as $forms){
            $forms->submitted_by=User::where('id',$forms->submitted_by)->first()->name;
        }
        return view('hr.diary.form_list',compact('all_forms'));
    }

    public function formShow($date,$user_id,$uid)
    {
        $carbonDate = Carbon::parse($date);
        $user=Auth::user();
        $day = $carbonDate->format('l');
        $formData=DiaryForms::where(['diary_date'=>$date,'diary_id'=>$uid])->first(); 
        $dailyFormVisitors = DailyFormVisitor::where('daily_form_id',$formData->id)->get();     
        return view('hr.diary.form_show',compact('formData','user','day','date','dailyFormVisitors'));
    }

    public function minorPlantList(){
       $allPlants=DiaryMinorPlant::get();
         return view('hr.diary.minor_plant',compact('allPlants'));
    }

    public function minorPlantCreate($date,$user_id,$uid){
        $carbonDate = Carbon::parse($date);
        $user=Auth::user();
        $day = $carbonDate->format('l');
        return view('hr.diary.minor_plant_create',compact('date','user_id','uid','user','day'));
    }

    public function minorPlantStore(Request $request, $date, $user_id, $uid)
    {
        $request->validate([
            'leg_rammer_1_supplier' => 'nullable|string',
            'leg_rammer_2_supplier' => 'nullable|string',
            'dpu_supplier' => 'nullable|string',
            'quick_fill_supplier' => 'nullable|string',
            'vibe_plate_1_supplier' => 'nullable|string',
            'vibe_plate_2_supplier' => 'nullable|string',
            'toilet_supplier' => 'nullable|string',
            'toilet_block_supplier' => 'nullable|string',
            'site_office_small_supplier' => 'nullable|string',
            'site_office_large_supplier' => 'nullable|string',
            'internet_supplier' => 'nullable|string',
            'printer_supplier' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);
        $dataUid = getProjectDetailsFromUrl()['diaryId'];
        $uid = $dataUid;
        $data = [
            'submitted_by' => $user_id,
            'diary_date' => Carbon::parse($date)->format('Y-m-d'),
            'diary_id' => $uid,
            'project_id' => getProjectDetailsFromUrl()['project_id'],
            'created_by' => Auth::user()->id,
            'leg_rammer_1_checkbox' => $request->input('leg_rammer_1_checkbox', 0),
            'leg_rammer_2_checkbox' => $request->input('leg_rammer_2_checkbox', 0),
            'dpu_checkbox' => $request->input('dpu_checkbox', 0),
            'quick_fill_checkbox' => $request->input('quick_fill_checkbox', 0),
            'vibe_plate_1_checkbox' => $request->input('vibe_plate_1_checkbox', 0),
            'vibe_plate_2_checkbox' => $request->input('vibe_plate_2_checkbox', 0),
            'toilet_checkbox' => $request->input('toilet_checkbox', 0),
            'toilet_block_checkbox' => $request->input('toilet_block_checkbox', 0),
            'site_office_small_checkbox' => $request->input('site_office_small_checkbox', 0),
            'site_office_large_checkbox' => $request->input('site_office_large_checkbox', 0),
            'internet_checkbox' => $request->input('internet_checkbox', 0),
            'printer_checkbox' => $request->input('printer_checkbox', 0),
            'leg_1_rammer_supplier' => $request->input('leg_rammer_1_checkbox') ? $request->leg_rammer_1_supplier : null,
            'leg_2_rammer_supplier' => $request->input('leg_rammer_2_checkbox') ? $request->leg_rammer_2_supplier : null,
            'dpu_supplier' => $request->input('dpu_checkbox') ? $request->dpu_supplier : null,
            'quick_fill_supplier' => $request->input('quick_fill_checkbox') ? $request->quick_fill_supplier : null,
            'vibe_plate_1_supplier' => $request->input('vibe_plate_1_checkbox') ? $request->vibe_plate_1_supplier : null,
            'vibe_plate_2_supplier' => $request->input('vibe_plate_2_checkbox') ? $request->vibe_plate_2_supplier : null,
            'site_toilet' => $request->input('toilet_checkbox') ? $request->toilet_supplier : null,
            'site_toilet_block' => $request->input('toilet_block_checkbox') ? $request->toilet_block_supplier : null,
            'site_office_small' => $request->input('site_office_small_checkbox') ? $request->site_office_small_supplier : null,
            'site_office_large' => $request->input('site_office_large_checkbox') ? $request->site_office_large_supplier : null,
            'internet' => $request->input('internet_checkbox') ? $request->internet_supplier : null,
            'printer' => $request->input('printer_checkbox') ? $request->printer_supplier : null,
            'notes' => $request->notes,
        ];
        DiaryMinorPlant::create($data);
        return redirect()->route('hr.diary.minor.plant.list')
            ->with('success', 'Minor Plant diary created successfully');
    }

    public function MinorPlantEdit($date,$user_id,$uid)
    {
        if (strtotime($date) !== false) {
            $diary_date         = \Carbon\Carbon::parse($date)->format('Y-m-d');
            $diaryMinorPlants = DiaryMinorPlant::where([
                'diary_date' => $date,
                'submitted_by' => $user_id,
                'diary_id' => $uid
            ])->first();
            $labourLeaveCode = LabourLeaveCode::where('type', 'like', '%dry_plant%')->where('status',1)->get();
            $carbonDate = Carbon::parse($date);
            $user=Auth::user();
            $day = $carbonDate->format('l');
            if($diaryMinorPlants){
                $projects            = Projects::get()->map->only('project_number', 'id');
                $suppliers           = SupplierCategories::get()->map->only('name', 'id');
                // $assets              = Assets::get()->map->only('asset_number', 'id');
                $assets              = Assets::get()->map->only('asset_name', 'id');
                return view('hr.diary.minor_plant_edit',compact('projects','suppliers','assets','date','user_id','diaryMinorPlants','uid','labourLeaveCode','day','user'));
            }
        }else{
            abort(401, "Plant not found");
        }
    }

    public function MinorPlantUpdate(Request $request,$date,$user_id,$uid)
    {
        $request->validate([
            'leg_rammer_1_supplier' => 'nullable|string',
            'leg_rammer_2_supplier' => 'nullable|string',
            'dpu_supplier' => 'nullable|string',
            'quick_fill_supplier' => 'nullable|string',
            'vibe_plate_1_supplier' => 'nullable|string',
            'vibe_plate_2_supplier' => 'nullable|string',
            'toilet_supplier' => 'nullable|string',
            'toilet_block_supplier' => 'nullable|string',
            'site_office_small_supplier' => 'nullable|string',
            'site_office_large_supplier' => 'nullable|string',
            'internet_supplier' => 'nullable|string',
            'printer_supplier' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        // Fetch the existing record
        $diaryMinorPlants = DiaryMinorPlant::where([
            'diary_date' => $date,
            'submitted_by' => $user_id,
            'diary_id' => $uid
        ])->first();

        $diaryMinorPlant = DiaryMinorPlant::findOrFail($diaryMinorPlants->id);

        // Get project and diary details
        $dataUid = getProjectDetailsFromUrl()['diaryId'];
        $uid = $dataUid;

        // Prepare updated data
        $data = [
            'submitted_by' => Auth::id(), // Using Auth helper for the authenticated user
            'diary_date' => Carbon::parse($request->diary_date)->format('Y-m-d'),
            'diary_id' => $uid,
            'project_id' => getProjectDetailsFromUrl()['project_id'],
            'created_by' => Auth::user()->id,

            'leg_rammer_1_checkbox' => $request->input('leg_rammer_1_checkbox', 0),
            'leg_rammer_2_checkbox' => $request->input('leg_rammer_2_checkbox', 0),
            'dpu_checkbox' => $request->input('dpu_checkbox', 0),
            'quick_fill_checkbox' => $request->input('quick_fill_checkbox', 0),
            'vibe_plate_1_checkbox' => $request->input('vibe_plate_1_checkbox', 0),
            'vibe_plate_2_checkbox' => $request->input('vibe_plate_2_checkbox', 0),
            'toilet_checkbox' => $request->input('toilet_checkbox', 0),
            'toilet_block_checkbox' => $request->input('toilet_block_checkbox', 0),
            'site_office_small_checkbox' => $request->input('site_office_small_checkbox', 0),
            'site_office_large_checkbox' => $request->input('site_office_large_checkbox', 0),
            'internet_checkbox' => $request->input('internet_checkbox', 0),
            'printer_checkbox' => $request->input('printer_checkbox', 0),

            'leg_1_rammer_supplier' => $request->input('leg_rammer_1_checkbox') ? $request->leg_rammer_1_supplier : null,
            'leg_2_rammer_supplier' => $request->input('leg_rammer_2_checkbox') ? $request->leg_rammer_2_supplier : null,
            'dpu_supplier' => $request->input('dpu_checkbox') ? $request->dpu_supplier : null,
            'quick_fill_supplier' => $request->input('quick_fill_checkbox') ? $request->quick_fill_supplier : null,
            'vibe_plate_1_supplier' => $request->input('vibe_plate_1_checkbox') ? $request->vibe_plate_1_supplier : null,
            'vibe_plate_2_supplier' => $request->input('vibe_plate_2_checkbox') ? $request->vibe_plate_2_supplier : null,
            'site_toilet' => $request->input('toilet_checkbox') ? $request->toilet_supplier : null,
            'site_toilet_block' => $request->input('toilet_block_checkbox') ? $request->toilet_block_supplier : null,
            'site_office_small' => $request->input('site_office_small_checkbox') ? $request->site_office_small_supplier : null,
            'site_office_large' => $request->input('site_office_large_checkbox') ? $request->site_office_large_supplier : null,
            'internet' => $request->input('internet_checkbox') ? $request->internet_supplier : null,
            'printer' => $request->input('printer_checkbox') ? $request->printer_supplier : null,
            'notes' => $request->notes,
        ];

        // Update the record
        $diaryMinorPlant->update($data);

        return redirect()->route('hr.diary.minor.plant.list')
            ->with('success', 'Minor Plant diary updated successfully');
    }


    public function MinorPlantShow($date, $user_id, $uid)
    {
        $minorPlant = DiaryMinorPlant::where([
            'diary_date' => $date,
            'submitted_by' => $user_id,
            'diary_id' => $uid
        ])->first();
        $carbonDate = Carbon::parse($date);
        $user=Auth::user();
        $day = $carbonDate->format('l');
        if (!$minorPlant) {
            return redirect()->back()->with('error', 'No minor plant data found for the selected date.');
        }
        return view('hr.diary.minor_plant_show', compact('date','user_id','uid','user','day','minorPlant'));
    }

    public function DiaryStatusUpdate(Request $request) {
        $project = DiaryStatus::where(['diary_id'=>$request->id])->first();
        if ($project) {
            $project->status = $request->status;
            $project->save();
            session()->flash('success', 'Status updated successfully.');
            return response()->json(['type' => 'success', 'message' => 'Status updated successfully.']);
        }
        session()->flash('error', 'Something went wrong.');
        return response()->json(['type' => 'error', 'message' => 'Something went wrong.'], 404);
    }
}
