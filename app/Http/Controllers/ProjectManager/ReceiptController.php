<?php
namespace App\Http\Controllers\ProjectManager;
use App\Http\Controllers\Controller;
use App\Exports\ReceiptExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\{User,Projects,Receipts,ReceiptStatus, Supplier,ReceiptType,ReceiptTypeCard};
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Facades\Excel;

class ReceiptController extends Controller
{
    public function index(Request $request, $id = null){
        $receipt_count     = Receipts::count();
        return view('project_manager.receipt.index',compact('receipt_count','id'));
    }

    public function ReceiptDatatableList(Request $request){
        $columns = [ 
            0 =>'id', 
            1 =>'receipt_date', 
            2 =>'recept_type', 
            3 =>'claimed_value', 
            4 =>'value_ex_gst', 
            5 =>'submitted_by', 
            6 =>'status', 
            7 =>'action'
        ];
        $limit = $request->input('length');
        $start = $request->input('start');
        $orderColumnIndex = $request->input('order.0.column');
        $orderColumn = $columns[$orderColumnIndex] ?? 'id';
        $dir = $request->input('order.0.dir');
        $user = Auth::user();
        $userRole = checkRecieptRole();
        $users = User::whereHas('roles', function($q) use ($userRole){
            $q->whereIn('id', $userRole);
        })->get();
        $roleIds = $users->flatMap(fn($user) => $user->roles->pluck('id'))->unique()->toArray();
        $assignTo = Receipts::where('assigned_to', $user->id);
        $receipts = Receipts::with('field_user');
        $count = Receipts::with('field_user');
        if(!empty($request->input('columns.1.search.value'))){  
            $search = $request->input('columns.1.search.value');
            $date = \Carbon\Carbon::parse($search)->format('Y-m-d');
            $receipts->whereDate('receipt_date', $date);
            $count->whereDate('receipt_date', $date);
        }
        if(!empty($request->input('columns.2.search.value'))){  
            $search = $request->input('columns.2.search.value');
            $receipts->where('recept_type', $search);
            $count->where('recept_type', $search);
        }
        if(!empty($request->input('columns.5.search.value'))){  
            $search = $request->input('columns.5.search.value');
            $receipts->whereIn('user_id', function($query) use ($search) {
                $query->select('id')
                    ->from('users')
                    ->where('name', 'like', "%$search%");
            });
            $count->whereIn('user_id', function($query) use ($search) {
                $query->select('id')
                    ->from('users')
                    ->where('name', 'like', "%$search%");
            });
        }
        $searchStatus = $request->input('columns.6.search.value');
        if($searchStatus !== null && $searchStatus !== ''){
            $receipts->where('status', $searchStatus);
            $count->where('status', $searchStatus);
        }

        if (!empty($request->input('search.value'))) {
            $search = $request->input('search.value');
            $receipts->where(function($query) use ($search) {
                $query->where('recept_type', 'LIKE', "%{$search}%")
                    ->orWhereRaw("DATE_FORMAT(receipts.receipt_date, '%d-%m-%Y') LIKE ?", ["%{$search}%"])
                    ->orWhere('status', 'LIKE', "%{$search}%")
                    ->orWhere('claimed_value', 'LIKE', "%{$search}%")
                    ->orWhere('value_ex_gst', 'LIKE', "%{$search}%")
                    ->orWhereHas('field_user', function($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('submittedByUser', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('receptType', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    });
            });
            $count->where(function($query) use ($search) {
                $query->where('recept_type', 'LIKE', "%{$search}%")
                    ->orWhereRaw("DATE_FORMAT(receipts.receipt_date, '%d-%m-%Y') LIKE ?", ["%{$search}%"])
                    ->orWhere('status', 'LIKE', "%{$search}%")
                    ->orWhere('claimed_value', 'LIKE', "%{$search}%")
                    ->orWhere('value_ex_gst', 'LIKE', "%{$search}%")
                    ->orWhereHas('field_user', function($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('submittedByUser', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('receptType', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $totalData = $count->count();
        $totalFiltered = $count->count();
        $receipts->orderBy($orderColumn, $dir);
        $receipts = $receipts->offset($start)->limit($limit)->get();
        $data = [];
        $i = $start + 1;
        foreach ($receipts as $row){
            $show_url = route('project.manager.receipt.user.show', [$row->id]);
            $action_url = route('project.manager.receipt.user.action', [$row->id]);
            if($row->status == 1){
                $status                    = '<span class="to_approved">TO BE APPROVED</span>';
            }else if($row->status == 2){
                $status                    = '<span class="to_approved">UNPROCESSED</span>';
            }else if($row->status == 3){
                $status                    = '<span class="to_approved">PROCESSED</span>';
            }
            $data[] = [
                's_no' => $i++,
                'receipt_date' => \Carbon\Carbon::parse($row->receipt_date)->format('d-m-Y'),
                'recept_type' => getReceptType($row->recept_type),
                'claimed_value' => $row->claimed_value,
                'value_ex_gst' => $row->value_ex_gst,
                'submitted_by' => getUserName($row->user_id),
                'status' => $status,
                'action' => $row->status == 1 
                    ? "<a href='{$show_url}' data-toggle='tooltip' title='View'><i class='fa-solid fa-eye'></i></a> 
                    <a href='{$action_url}' data-toggle='tooltip' title='Action'><i class='fa-solid fa-list-check'></i></a>"
                    : "<a href='{$show_url}' data-toggle='tooltip' title='View'><i class='fa-solid fa-eye'></i></a>"
            ];
        }
        return response()->json([
            "draw" => intval($request->input('draw')),
            "recordsTotal" => $totalData,
            "recordsFiltered" => $totalFiltered,
            "data" => $data
        ]);
    }
   
    public function exportExcel($id =null){
        return Excel::download(new ReceiptExport($id), 'receipt.xlsx');
    }

    public function action($id){
        $receipt = Receipts::select('receipts.*','projects.project_name as project_name')
            ->leftJoin('projects', 'receipts.project_id', '=', 'projects.id')
            ->where('receipts.id', $id)
            ->first();
        $projects = Projects::get()->map->only('id', 'project_number');
        $managers = User::whereHas('roles', function($q){$q->where('id', 4);})->get();
        $user     = User::with('contract')->find(Auth::user()->id);
        if($receipt){
            return view('project_manager.receipt.action',compact('receipt','projects','managers','user'));
        }else{
            abort(404, "Receipt not found");
        }
    }

    public function ActionSave(Request $request,$id){   
        $this->validate($request, [
            'approval_date'         => 'required|date',
            'user_signature'   => 'required|mimes:png,jpg,jpeg,pdf,doc,docx',
        ]);
        $user_id    =  Auth::user()->id;
        $user  = Auth::user();
        $userRole = checkRecieptRole();
        $users = User::whereHas('roles', function($q) use ($userRole){
            $q->whereIn('id', $userRole);
        })->get();
        $roleIds = $users
            ->flatMap(function ($user) {
                return $user->roles->pluck('id');
            })
            ->unique()
            ->toArray();
        $assignTo = Receipts::where('assigned_to',Auth::user()->id);
        if(!empty($roleIds) && isset($user->roles[0]) && in_array($user->roles[0]->id, $roleIds) || isset($assignTo) && $assignTo->count() > 0)
        {
            $receipt    =  Receipts::where(['id'=>$id])->first();
            if($request->hasFile('user_signature')) {
                $fileName      = time().'_'.$request->user_signature->getClientOriginalName();
                $path          = $request->file('user_signature')->store('public/receipts/'.$user_id);
                $signature     = basename($path);
            }
            $status = 0;
            if(!empty($request->submit)){
                $status     = 2;
                $message    = 'Approved';
            }
            else if(!empty($request->save_draft)){
                $status     = 1;
                $message    = 'Save Draft';
            }
            else if(!empty($request->rejected)){
                $status     = 3;
                $message    = 'Rejected';
            }
            $data = [
                'rid'=> $id,
                'approved_date'=> Carbon::parse($request->approval_date)->format('Y-m-d'),
                'signature'=> $signature,
                'action_by'=> $user_id,
                'status'=> $status ?? 0,
                'comment'=> $request->manager_comment ?? '',
            ];
            ReceiptStatus::create($data);
            $receipt->update(['status'=>$status]);
            return redirect()->route('project.manager.receipt.user.list')->with('success','Timesheet '.$message.' successfully');
        }else{
            return redirect()->route('project.manager.receipt.user.list')->with('error','Something went wrong please try again later');
        }
    }

    public function show($id){
        $receipt = Receipts::select('receipts.*','projects.project_name as project_name')
            ->leftJoin('projects', 'receipts.project_id', '=', 'projects.id')
            ->where('receipts.id', $id)
            ->first();
        if($receipt){
            $receipt_status  = ReceiptStatus::where('rid',$id)->latest()->first();
            $projects       = Projects::get()->map->only('id', 'project_number');
            $managers       = User::whereHas('roles', function($q){$q->where('id',  4,7);})->get();
            $user           = User::with('contract')->find(Auth::user()->id);
            return view('project_manager.receipt.show',compact('receipt','projects','managers','user','receipt_status'));
        }else{
            abort(404, "Receipt not found");
        }
    }

    public function getReceiptTypeCards($id)
    {
        $cards = ReceiptTypeCard::where('receipt_type_cards.receipt_type_id', $id)->get();
        return response()->json($cards);
    }

    public function create()
    {
        $projects = Projects::get()->map->only('id','project_name','project_number');
        $managers = User::whereHas('roles', function($q){$q->where('id', 4,7);})->get();
        $all_users     = User::with('contract')->get();
        $suppliers = Supplier::select('id', 'supplier_name')->get();
        $receiptTypes = ReceiptType::where('receipt_types.status',1)->get();
        $field_users = [];
        foreach ($all_users as $key => $user) {
            $role = $user->roles->pluck('name')[0] ?? '';
            if($role == 'Field Staff') {
                $field_users[] = $user; 
            }            
        }
        $categories             = getCategoryData();
        $code_list              = getCodeToList();
        $codes                  = getJobNumberActiveProject();
        $job_codes              = collect($codes)->unique('job_id')->values()->all();
        return view('project_manager.receipt.create',compact('projects','managers','field_users','suppliers','categories','code_list','job_codes','receiptTypes'));
    }

    public function store(Request $request){
        $this->validate($request, [
            'receipt_date'          => 'required|date',
            'project_id'            => 'required',
            'employee_name'         => 'required',
            'recept_type'           => 'required',
            'card_detail'           => 'required_if:recept_type,1',
            'card_photo'            => 'required:mimes:png,jpg,jpeg',
            'item_value'            => 'required',
            'job_item'              => 'required',
            'claimed_value'         => 'required',
            'value_ex_gst'          => 'required',          
            'assigned_to'           => 'required',
            'supplier_id'           => 'required',
            'project_code'          => 'required', 
            'job_code'              => 'required',
        ]);
        $receipt_date               = \Carbon\Carbon::parse($request->receipt_date)->format('Y-m-d');
        $user_id                    = $request->employee_name;
        if($user_id !="") {
            $employee_name = User::where('id', $user_id)->pluck('name')->first();
        } else {
            $employee_name = $request->employee_name;
        }
        if($request->hasFile('card_photo')) {
            $fileName               = time().'_'.$request->card_photo->getClientOriginalName();
            $path                   = $request->file('card_photo')->store('public/receipts/'.$user_id);
            $card_photo             = basename($path);
        }
        $data =  [
            'user_id'               =>  $user_id,
            'project_id'            =>  $request->project_id,
            'receipt_date'          =>  $receipt_date,
            'employee_name'         =>  $employee_name,
            'recept_type'           =>  $request->recept_type,
            'card_detail'           =>  $request->card_detail ?? '',
            'card_photo'            =>  $card_photo ?? '',
            'project_value'         =>  $request->item_value,
            'job_number'            =>  $request->job_item,                                          
            'is_fuel'               =>  $request->is_fuel ? 1 : '',
            'is_plant'              =>  $request->is_plant ? 1 : '',
            'is_labour'             =>  $request->is_labour ? 1 : '',
            'is_assign_to_asset'    =>  $request->is_assign_to_asset ? 1 : '',
            'claimed_value'         =>  $request->claimed_value,
            'value_ex_gst'          =>  $request->value_ex_gst,
            'assigned_to'           =>  $request->assigned_to,
            'supplier_id'           =>  $request->supplier_id,
            'project_code'          =>  $request->project_code,
            'job_code'              =>  $request->job_code,
        ];
        Receipts::create($data);
        return redirect()->route('project.manager.receipt.user.list')->with('success','Receipt upload successfully');
    }
}

