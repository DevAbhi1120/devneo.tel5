<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\{User,Projects,ExpenseClaim, Supplier,ReceiptType,ReceiptTypeCard,Assets};
use Illuminate\Support\Carbon;
use App\Exports\ExpenseClaimExport;
use Maatwebsite\Excel\Facades\Excel;

class ExpenseClaimController extends Controller
{
    public function index($id = null){
        $receipt_count     = ExpenseClaim::count();
        $expenseClaim    = ExpenseClaim::get();
        $valueIncGst = isset($expenseClaim) && $expenseClaim ? $expenseClaim->pluck('value_inc_gst')->sum() : 0;
        $valueExcGst = isset($expenseClaim) && $expenseClaim ? $expenseClaim->pluck('value_exc_gst')->sum() : 0;
        return view('admin.expenseClaim.index',compact('receipt_count','id','valueIncGst','valueExcGst'));
    }

    public function exportExcel($id =null){
        return Excel::download(new ExpenseClaimExport($id), 'expense_claim.xlsx');
    }

    public function ReceiptDatatableList(Request $request){
        $columns = [ 
            0 =>'id', 
            1 =>'date_of_purchase', 
            2 =>'supplier_id', 
            3 =>'project_id', 
            4 =>'value_exc_gst', 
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
        $users  =   User::whereHas('roles', function($q) use ($userRole){
                        $q->whereIn('id', $userRole);
                    })->get();
        $roleIds = $users->flatMap(fn($user) => $user->roles->pluck('id'))->unique()->toArray();
        $assignTo = ExpenseClaim::where('assigned_to', $user->id);
        // $receipts = ExpenseClaim::with('supplier','project')->where('user_id',Auth::user()->id);
        $projectId = $request->input('project_id');
        if($projectId){
            $receipts = ExpenseClaim::where('project_id',$projectId)->with('supplier', 'project')->whereIn('expense_claims.status',[3,4]);
            $count = ExpenseClaim::where('project_id',$projectId)->with('supplier', 'project')->whereIn('expense_claims.status',[3,4]);
        } else {
            $receipts = ExpenseClaim::with('supplier', 'project')->whereIn('expense_claims.status',[3,4]);
            $count = ExpenseClaim::with('supplier', 'project')->whereIn('expense_claims.status',[3,4]);
        }
        if(!empty($request->input('columns.1.search.value'))){  
            $search = $request->input('columns.1.search.value');
            $date = \Carbon\Carbon::parse($search)->format('Y-m-d');
            $receipts->whereDate('date_of_purchase', $date);
            $count->whereDate('date_of_purchase', $date);
        }

        if(!empty($request->input('columns.2.search.value'))){  
            $search = $request->input('columns.2.search.value');
            $receipts->whereHas('supplier', function($query) use ($search) {
                $query->where('supplier_name', 'like', "%$search%");
            });
            $count->whereHas('supplier', function($query) use ($search) {
                $query->where('supplier_name', 'like', "%$search%");
            });
        }

        if(!empty($request->input('columns.6.search.value'))){  
            $search = $request->input('columns.6.search.value');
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
        $searchStatus = $request->input('columns.7.search.value');
        if($searchStatus !== null && $searchStatus !== ''){
            $receipts->where('status', $searchStatus);
            $count->where('status', $searchStatus);
        }
        $globalSearch = $request->input('search')['value'] ?? null;
        if (!empty($globalSearch)) {
            $receipts->where(function ($query) use ($globalSearch) {
                $query->whereDate('date_of_purchase', 'like', "%" . $globalSearch . "%")
                    ->orWhereHas('supplier', function ($q) use ($globalSearch) {
                        $q->where('supplier_name', 'like', "%{$globalSearch}%");
                    })
                    ->orWhereHas('user', function ($q) use ($globalSearch) {
                        $q->where('name', 'like', "%{$globalSearch}%");
                    })
                    ->orWhere('value_exc_gst', 'like', "%{$globalSearch}%")
                    ->orWhere('status', 'like', "%{$globalSearch}%");
            });

            $count->where(function ($query) use ($globalSearch) {
                $query->whereDate('date_of_purchase', 'like', "%" . $globalSearch . "%")
                    ->orWhereHas('supplier', function ($q) use ($globalSearch) {
                        $q->where('supplier_name', 'like', "%{$globalSearch}%");
                    })
                    ->orWhereHas('user', function ($q) use ($globalSearch) {
                        $q->where('name', 'like', "%{$globalSearch}%");
                    })
                    ->orWhere('value_exc_gst', 'like', "%{$globalSearch}%")
                    ->orWhere('status', 'like', "%{$globalSearch}%");
            });
        }
        $totalData = $count->count();
        $totalFiltered = $count->count();
        $receipts->orderBy($orderColumn, $dir);
        $receipts = $receipts->offset($start)->limit($limit)->get();
        $data = [];
        $i = $start + 1;
        foreach ($receipts as $row){
            $show_url = route('admin.expense.claim.show', [$row->id]);
            $edit_url = route('admin.expense.claim.edit', [$row->id]);
            switch ($row->status) {
                case 0:
                    $status = '<span class="to_approved">DRAFT</span>';
                    break;
                case 1:
                    $status = '<span class="to_approved">PENDING</span>';
                    break;
                case 2:
                    $status = '<span class="to_approved">APPROVED</span>';
                    break;
                case 3:
                    $status = '<span class="to_approved">TO BE REVIEWED</span>';
                    break;
                case 4:
                    $status = '<span class="to_approved">PROCESSED</span>';
                    break;
                default:
                    $status = '<span class="to_approved">UNKNOWN</span>'; // Default fallback
                    break;
            }

            $data[] = [
                's_no' => $i++,
                'date_of_purchase' => \Carbon\Carbon::parse($row->date_of_purchase)->format('d-m-Y'),
                'supplier' => isset($row->supplier) && $row->supplier ? $row->supplier->supplier_name : '',
                'project' => isset($row->project->project_number) && $row->project->project_number ? $row->project->project_number : '',
                'value_inc_gst' => '$'.$row->value_inc_gst,
                'value_exc_gst' => '$'.$row->value_exc_gst,
                'submitted_by' => getUserName($row->user_id),
                'status' => $status,
                'action' => $row->status == 1 
                    ? "<a href='{$show_url}' data-toggle='tooltip' title='View'><i class='fa-solid fa-eye'></i></a><a href='{$edit_url}' class='mx-1' data-toggle='tooltip' title='Edit'><i class='fa-solid fa-pen-to-square'></i></a>"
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
   
    public function getSupplierOptions(){
        $suppliers = Supplier::select('supplier_name')->distinct()->orderBy('supplier_name')->get();
        return response()->json($suppliers);
    }

    public function show($id){
        $expenseClaim = ExpenseClaim::findOrFail($id);
        // $projects = Projects::get()->map->only('id','project_name','project_number');
        $projects = Projects::get()->map->only('id','project_name','project_number','project_code_id');
        $assets = Assets::get()->map->only('id','asset_number');
        $managers = User::whereHas('roles', function($q){
            $q->whereIn('roles.id', [4, 7]);
        })->get();
        $all_users = User::with('contract')->get();
        $suppliers = Supplier::select('id', 'supplier_name')->get();
        $receiptTypes = ReceiptType::where('receipt_types.status',1)->get();
        $field_users = [];
        foreach ($all_users as $user) {
            $role = $user->roles->pluck('name')[0] ?? '';
            if($role == 'Field Staff') {
                $field_users[] = $user; 
            }
        }
        $categories = getCategoryData();
        $code_list  = getCodeToList();
        $codes      = getJobNumberActiveProject();
        $job_codes  = collect($codes)->unique('job_id')->values()->all();

        return view('admin.expenseClaim.show', compact(
            'expenseClaim', 'projects', 'managers', 'field_users', 'suppliers', 
            'categories', 'code_list', 'job_codes', 'receiptTypes','assets'
        ));
    }

    public function getReceiptTypeCards($id)
    {
        $cards = ReceiptTypeCard::where('receipt_type_cards.receipt_type_id', $id)->get();
        return response()->json($cards);
    }

    public function create()
    {
        $projects = Projects::get()->map->only('id','project_name','project_number');
        $managers = User::whereHas('roles', function($q){
                        $q->whereIn('roles.id', [4, 7]);
                    })->get();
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
        return view('admin.expenseClaim.create',compact('projects','managers','field_users','suppliers','categories','code_list','job_codes','receiptTypes'));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'date_of_purchase'       => 'required|date',
            'submitted_by'           => 'required|exists:users,id',
            'supplier_id'            => 'required|exists:supplier,id',
            // 'project_id'             => 'required|exists:projects,id',
            'value_inc_gst'          => 'required|numeric',
            'value_exc_gst'          => 'required|numeric',
            'assigned_to'            => 'required|exists:users,id',
            'upload_photo'           => 'required|image|mimes:jpeg,png,jpg|max:5120',
            'e_signature_upload'     => 'required|mimes:jpeg,png,jpg,pdf,doc,docx|max:5120',
        ]);
        $user_id = $request->submitted_by;
        $baseFolder = 'expanse_claim_file/' . $user_id;
        $upload_photo_name = null;
        if ($request->hasFile('upload_photo')) {
            $upload_photo = $request->file('upload_photo');
            $upload_photo_name = time() . '_photo_' . $upload_photo->getClientOriginalName();
            $photo_path = $upload_photo->storeAs($baseFolder, $upload_photo_name, 'public');
            @chmod(storage_path('app/public/' . $photo_path), 0755);
        }
        $e_signature_file = null;
        if ($request->hasFile('e_signature_upload')) {
            $e_signature = $request->file('e_signature_upload');
            $e_signature_file = time() . '_signature_' . $e_signature->getClientOriginalName();
            $signature_path = $e_signature->storeAs($baseFolder, $e_signature_file, 'public');
            @chmod(storage_path('app/public/' . $signature_path), 0755);
        }
        $data = [
            'user_id'            => $user_id,
            'submitted_by'       => $request->submitted_by,
            'date_of_purchase'   => \Carbon\Carbon::parse($request->date_of_purchase)->format('Y-m-d'),
            'supplier_id'        => $request->supplier_id,
            // 'project_id'         => $request->project_id,
            'value_inc_gst'      => $request->value_inc_gst,
            'value_exc_gst'      => $request->value_exc_gst,
            'assigned_to'        => $request->assigned_to,
            'upload_photo'       => $upload_photo_name,
            'e_signature_upload' => $e_signature_file,
            'description'        => $request->description,
        ];

        ExpenseClaim::create($data);

        return redirect()->route('admin.expense.claim.list')
            ->with('success', 'Expense claim submitted successfully.');
    }


    public function edit($id)
    {
        $expenseClaim = ExpenseClaim::with('submited_by')->findOrFail($id);
        
        $projects = Projects::get()->map->only('id','project_name','project_number','project_code_id');
        $assets = Assets::get()->map->only('id','asset_number');
        $managers = User::whereHas('roles', function($q){
            $q->whereIn('roles.id', [4, 7]);
        })->get();

        $all_users = User::with('contract')->get();
        $suppliers = Supplier::select('id', 'supplier_name')->get();
        $receiptTypes = ReceiptType::where('receipt_types.status',1)->get();

        $field_users = [];
        foreach ($all_users as $user) {
            $role = $user->roles->pluck('name')[0] ?? '';
            if($role == 'Field Staff') {
                $field_users[] = $user; 
            }
        }
        $categories = getCategoryData();
        $code_list  = getCodeToList();
        $codes      = getJobNumberActiveProject();
        $job_codes  = collect($codes)->unique('job_id')->values()->all();
        return view('admin.expenseClaim.edit', compact(
            'expenseClaim', 'projects', 'managers', 'field_users', 'suppliers', 
            'categories', 'code_list', 'job_codes', 'receiptTypes','assets'
        ));
    }

    public function update(Request $request, $id)
    {
        $claim = ExpenseClaim::findOrFail($id);
        $isOwner = auth()->id() == $claim->user_id;
            if ($isOwner) {
                $rules = [
                    'date_of_purchase'       => 'required|date',
                    'submitted_by'           => 'required|exists:users,id',
                    'supplier_id'            => 'required|exists:supplier,id',
                    'project_id'             => 'required|exists:projects,id',
                    'value_inc_gst'          => 'required|numeric',
                    'value_exc_gst'          => 'required|numeric',
                    'assigned_to'            => 'required|exists:users,id',
                    'upload_photo'           => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
                    'e_signature_upload'     => 'nullable|mimes:jpeg,png,jpg,pdf,doc,docx|max:5120',
                ];
            }
            if (!$isOwner) {
                $rules = [
                    'project_id'                  => 'required|exists:projects,id',
                    'asset_number'                => 'required|exists:assets,id',
                    'approved_e_signature_upload' => 'nullable|mimes:jpeg,png,jpg,pdf,doc,docx|max:5120',
                ];
            }
            $this->validate($request, $rules);
            $user_id = $request->submitted_by;
            $directory = 'expanse_claim_file/' . $user_id;
            $upload_photo_name = $claim->upload_photo; 
            if ($isOwner && $request->hasFile('upload_photo')) {
                $upload_photo = $request->file('upload_photo');
                $upload_photo_name = time() . '_photo_' . preg_replace('/\s+/', '_', $upload_photo->getClientOriginalName());
                $upload_photo->storeAs($directory, $upload_photo_name, 'public');
                @chmod(storage_path('app/public/' . $directory . '/' . $upload_photo_name), 0755);
            }
            $e_signature_name = $claim->e_signature_upload; 
            if ($isOwner && $request->hasFile('e_signature_upload')) {
                $e_signature = $request->file('e_signature_upload');
                $e_signature_name = time() . '_signature_' . preg_replace('/\s+/', '_', $e_signature->getClientOriginalName());
                $e_signature->storeAs($directory, $e_signature_name, 'public');
                @chmod(storage_path('app/public/' . $directory . '/' . $e_signature_name), 0755);
            }

            $approved_e_signature_file = $claim->approved_e_signature_upload; 
            if (!$isOwner && $request->hasFile('approved_e_signature_upload')) {
                $approved_e_signature = $request->file('approved_e_signature_upload');
                $approved_e_signature_file = time() . '_signature_' . preg_replace('/\s+/', '_', $approved_e_signature->getClientOriginalName());
                $approved_e_signature->storeAs($directory, $approved_e_signature_file, 'public');
                @chmod(storage_path('app/public/' . $directory . '/' . $approved_e_signature_file), 0755);
            }
        $data = [];

        if ($isOwner) {
            $data = [
                'user_id'           => $user_id,
                'submitted_by'      => $request->submitted_by,
                'date_of_purchase'  => \Carbon\Carbon::parse($request->date_of_purchase)->format('Y-m-d'),
                'supplier_id'       => $request->supplier_id,
                'value_inc_gst'     => $request->value_inc_gst,
                'value_exc_gst'     => $request->value_exc_gst,
                'assigned_to'       => $request->assigned_to,
                'upload_photo'      => $upload_photo_name,
                'e_signature_upload'=> $e_signature_name,
                'description'       => $request->description,
            ];
        }
        if ($request->has('submit') == 'APPROVED TO PAYMENT') {
            $data['status']      = 3;
            $data['project_id']  = $request->project_id;
            $data['project_code']= $request->project_code;
            $data['asset_number']= $request->asset_number;
            $data['approved_e_signature_upload'] = $approved_e_signature_file;
            $data['approved_by'] = auth()->id();
            $data['approved_at'] = now();
        }
        $claim->update($data);

        return redirect()->route('admin.expense.claim.list')
            ->with('success', 'Expense claim updated successfully.');
    }

    // public function update(Request $request, $id)
    // {
    //     $this->validate($request, [
    //         'date_of_purchase'      => 'required|date',
    //         'submitted_by'          => 'required|exists:users,id',
    //         'supplier_id'           => 'required|exists:supplier,id',
    //         'project_id'            => 'required|exists:projects,id',
    //         'value_inc_gst'         => 'required|numeric',
    //         'value_exc_gst'         => 'required|numeric',
    //         'assigned_to'           => 'required|exists:users,id',
    //         'upload_photo'          => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
    //         'e_signature_upload'    => 'nullable|mimes:jpeg,png,jpg,pdf,doc,docx|max:5120',
    //     ]);

    //     $claim = ExpenseClaim::findOrFail($id);
    //     $user_id = $request->submitted_by;

    //     $directory = 'expanse_claim_file/' . $user_id;

    //     // Handle upload_photo
    //     $upload_photo_name = $claim->upload_photo; // keep existing
    //     if ($request->hasFile('upload_photo')) {
    //         $upload_photo = $request->file('upload_photo');
    //         $upload_photo_name = time() . '_photo_' . preg_replace('/\s+/', '_', $upload_photo->getClientOriginalName());
    //         $upload_photo->storeAs($directory, $upload_photo_name, 'public');
    //         @chmod(storage_path('app/public/' . $directory . '/' . $upload_photo_name), 0755);
    //     }

    //     // Handle e_signature_upload
    //     $e_signature_name = $claim->e_signature_upload; // keep existing
    //     if ($request->hasFile('e_signature_upload')) {
    //         $e_signature = $request->file('e_signature_upload');
    //         $e_signature_name = time() . '_signature_' . preg_replace('/\s+/', '_', $e_signature->getClientOriginalName());
    //         $e_signature->storeAs($directory, $e_signature_name, 'public');
    //         @chmod(storage_path('app/public/' . $directory . '/' . $e_signature_name), 0755);
    //     }

    //     $data = [
    //         'user_id'           => $user_id,
    //         'submitted_by'      => $request->submitted_by,
    //         'date_of_purchase'  => \Carbon\Carbon::parse($request->date_of_purchase)->format('Y-m-d'),
    //         'supplier_id'       => $request->supplier_id,
    //         'project_id'        => $request->project_id,
    //         'value_inc_gst'     => $request->value_inc_gst,
    //         'value_exc_gst'     => $request->value_exc_gst,
    //         'assigned_to'       => $request->assigned_to,
    //         'upload_photo'      => $upload_photo_name,  // fixed
    //         'e_signature_upload'=> $e_signature_name,   // fixed
    //         'description'       => $request->description,
    //     ];

    //     $claim->update($data);

    //     return redirect()->route('admin.expense.claim.list')
    //         ->with('success', 'Expense claim updated successfully.');
    // }


}

