<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\{SupplierCategories,Assets,SubContractors,ProjectReceiveMoney,ProjectReceiveMoneyDataCategories,ProjectReceiveMoneyDocuments};
use Illuminate\Support\Carbon;

class ReceiveMoneyController extends Controller
{
    #@==== Show Receive Money Listing ====#@
    public function index(){
        $allMoney=ProjectReceiveMoney::with('supplier_name')->get();
        return view('admin.cash_flow.receive_money.index',compact('allMoney'));
    }

    #@=== Create Receive Money ===@#
    public function create(){
        $suppliers          =   SupplierCategories::get()->map->only('name', 'id');
        $categories             = getCategoryData();
        $code_list              = getCodeToList();
        $codes                  = getJobNumberActiveProject();
        $job_codes              = collect($codes)->unique('job_id')->values()->all();
        return view('admin.cash_flow.receive_money.create',compact('categories','code_list','job_codes','suppliers'));
    }

    #@==== Get Items By Id ====@#
    public function getItemById(Request $request){
        if(!empty($request->type)){
            $type          = $request->type;
            $items         = getCategoryItem($type);
            $count         = count($items);
            if($count > 0){
                $html = '';
                foreach($items as $item){
                    if($item['type'] == 1){
                        $asset_id = (int) $item['label'];
                        $asset    = Assets::find($asset_id);
                        if(!empty($asset)) {
                            $name     = $asset->asset_number;
                            $id       = $item['id'];
                            $html    .= '<option value="'.$id.'">'.$name.'</option>';
                        }          
                    } else if($item['type'] == 2){
                        $name     = $item['label'];
                        $id       = $item['id'];
                        $html    .= '<option value="'.$id.'">'.$name.'</option>';
                    } else if ($item['type'] == 3) {
                        $sub_contractor_id = (int) $item['id'];
                        $subcontractor     = SubContractors::with('sub_business_name')->find($sub_contractor_id);

                        if ($subcontractor) {
                            $businessName = $subcontractor->sub_business_name->name ?? null;

                            if ($businessName && (strtolower($businessName) == 'other')) {
                                $name = $subcontractor->business_name_other ?? '';
                            } else {
                                $name = $businessName ?? '';
                            }

                            $id    = $item['id'];
                            $html .= '<option value="' . $id . '">' . e($name) . '</option>';
                        }
                    }            
                }
                return json_encode(['status'=>'success','html'=>$html]);
            }
        }
    }

    #@====Store Receive Money ====@#
    public function store(Request $request){
        $this->validate($request, [
            // 'supplier'          =>  'required|exists:supplier_categories,id',
            'transaction_date'  =>  'required|date',
            'from'              =>  'required',
            'detail'            =>  'required',
            'value'             =>  'required',
            'value_ex_gst'      =>  'required',
            'support_document'  =>  'nullable:mimes:png,jpg,jpeg',
        ]);

        $user            =  Auth::user();
        $data            =  [
            'transaction_date'      => \Carbon\Carbon::parse($request->transaction_date)->format('Y-m-d'),
            // 'supplier'          => $request->supplier,
            'notes'             => $request->notes,
            'from'              => $request->from,
            'detail'            => $request->detail ?? '',
            'value'             => $request->value ?? '',
            'value_ex_gst'      => $request->value_ex_gst ?? '',
            'created_by'        => $user->id,
        ];
        $receive_money    = ProjectReceiveMoney::create($data);
        if($request->hasFile('support_document')) {
            $format     = ['png','jpeg','jpg','doc','docx','pdf'];
            $extension  = $request->support_document->getClientOriginalExtension(); // get the file extension
            if(in_array($extension,$format)){
                if($extension == 'jpg'){
                    $type = 1;
                }
                if($extension == 'png'){
                    $type = 2;
                }
                if($extension == 'doc' || $extension == 'docx'){
                    $type = 3;
                }
                if($extension == 'pdf'){
                    $type = 4;
                }
            }

            $fileName                    = time().'_'.$request->support_document->getClientOriginalName();
            $path                        = $request->file('support_document')->store('public/cashflow/receive_money');
            $file_path                   = basename($path);
            $data                        =  [
                'receive_id'        => $receive_money->id,
                'name'              => $fileName,
                'file_path'         => $file_path ?? '',
                'file_extension'    => $extension,
                'type'              => $type
            ];

            $count        = ProjectReceiveMoneyDocuments::where('receive_id',$receive_money->id)->count();
            if($count > 0){
                ProjectReceiveMoneyDocuments::where('receive_id',$receive_money->id)->delete();
            }
            ProjectReceiveMoneyDocuments::create($data);
        }

        if(isset($request->receive) && !empty($request->receive)){

            $categoryData       = $request->receive;
            $code_list          = getCodeToList();
            $collection         = collect($code_list);
            $codes              = getJobNumberActiveProject();
            $job_codes          = collect($codes)->unique('job_id')->values()->all();
            $job_codes          = collect($job_codes);

            if(is_array($categoryData) && count($categoryData)){
                $count = ProjectReceiveMoneyDataCategories::where('receive_money_id',$receive_money->id)->count();
                if($count > 0){
                    ProjectReceiveMoneyDataCategories::where('receive_money_id',$receive_money->id)->delete();
                }
                $total_amount = 0;
                foreach ($categoryData as $key => $row) {
                    
                    $total_amount       += $row['value'];
                    $idToFind           =  $row['code_to'];
                    $item               =  $collection->where('id', $idToFind)->first();
                    $code               =  $item['code'];
                    $code_id            =  $item['id'];
                    $type               =  $item['type'];
                    $jobidToFind        =  $row['job_code'];
                    $job                =  $job_codes->where('job_id', $jobidToFind)->first();
                    $project_id         =  $job['project_id'];
                    $job_id             =  $job['job_id'];
                    $job_code           =  $job['job_code'];

                    $data               =   [
                        'receive_money_id' => $receive_money->id,
                        'category_id' => $row['item'],
                        'price'       => $row['value'],
                        'type'        => $row['category'],
                        'tax_rate'    => $row['tax_rate'],
                        'code_id'     => $code_id,
                        'code_name'   => $code,
                        'code_type'   => $type,
                        'project_id'  => $project_id,
                        'job_id'      => $job_id,
                        'job_code'    => $job_code,
                    ];
                    ProjectReceiveMoneyDataCategories::create($data);
                }
                $receive_money->update(['total_amount'=>$total_amount]);
            }
        }
        return redirect()->route('admin.receive.money.datatable.list')->with('success','Receive Money added successfully');
        // return redirect()->route('admin.receive.money.list')->with('success','Receive Money added successfully');
    }
    
    public function edit($id){
        $received_money           =   ProjectReceiveMoney::with('getCategoryData')->find($id);
        if($received_money){
            $suppliers          =   SupplierCategories::get()->map->only('name', 'id');
            $categories             = getCategoryData();
            $code_list              = getCodeToList();
            $codes                  = getJobNumberActiveProject();
            $job_codes              = collect($codes)->unique('job_id')->values()->all();
            return view('admin.cash_flow.receive_money.edit',compact('received_money','categories','code_list','job_codes','suppliers'));
        }else{
            abort('404');
        }
    }

    public function view($id){
        $received_money           =   ProjectReceiveMoney::with('getCategoryData')->find($id);
        if($received_money){
            $suppliers          =   SupplierCategories::get()->map->only('name', 'id');
            $categories             = getCategoryData();
            $code_list              = getCodeToList();
            $codes                  = getJobNumberActiveProject();
            $job_codes              = collect($codes)->unique('job_id')->values()->all();
            return view('admin.cash_flow.receive_money.view',compact('received_money','categories','code_list','job_codes','suppliers'));
        }else{
            abort('404');
        }
    }

    public function update(Request $request, $id) {
        // Validate the request
        $this->validate($request, [
            // 'supplier'          =>  'required|exists:supplier_categories,id',
            'transaction_date'  =>  'required|date',
            'from'              =>  'required',
            'detail'            =>  'required',
            'value'             =>  'required',
            'value_ex_gst'      =>  'required',
            'support_document'  =>  'nullable|mimes:png,jpg,jpeg',
        ]);
    
        // Find the existing record
        $receive_money = ProjectReceiveMoney::findOrFail($id);
        $user          = Auth::user();
    
        // Update the basic fields
        $receive_money->transaction_date = \Carbon\Carbon::parse($request->transaction_date)->format('Y-m-d');
        // $receive_money->supplier         = $request->supplier;
        $receive_money->notes            = $request->notes;
        $receive_money->from             = $request->from;
        $receive_money->detail           = $request->detail ?? '';
        $receive_money->value            = $request->value ?? '';
        $receive_money->value_ex_gst     = $request->value_ex_gst ?? '';
        $receive_money->updated_by       = $user->id;
        $receive_money->save();
    
        // Handle support document upload
        if ($request->hasFile('support_document')) {
            $format    = ['png', 'jpeg', 'jpg', 'doc', 'docx', 'pdf'];
            $extension = $request->support_document->getClientOriginalExtension();
    
            if (in_array($extension, $format)) {
                if ($extension == 'jpg') {
                    $type = 1;
                }
                if ($extension == 'png') {
                    $type = 2;
                }
                if ($extension == 'doc' || $extension == 'docx') {
                    $type = 3;
                }
                if ($extension == 'pdf') {
                    $type = 4;
                }
            }
    
            $fileName  = time() . '_' . $request->support_document->getClientOriginalName();
            $path      = $request->file('support_document')->store('public/cashflow/receive_money');
            $file_path = basename($path);
    
            $data = [
                'receive_id'        => $receive_money->id,
                'name'              => $fileName,
                'file_path'         => $file_path ?? '',
                'file_extension'    => $extension,
                'type'              => $type,
            ];
    
            // Remove the old document and add the new one
            ProjectReceiveMoneyDocuments::where('receive_id', $receive_money->id)->delete();
            ProjectReceiveMoneyDocuments::create($data);
        }
    
        // Handle dynamic categories
        if (isset($request->receive) && !empty($request->receive)) {
            $categoryData = $request->receive;
            $code_list    = getCodeToList();
            $collection   = collect($code_list);
            $codes        = getJobNumberActiveProject();
            $job_codes    = collect($codes)->unique('job_id')->values()->all();
            $job_codes    = collect($job_codes);
    
            if (is_array($categoryData) && count($categoryData)) {
                // Remove old categories
                ProjectReceiveMoneyDataCategories::where('receive_money_id', $receive_money->id)->delete();
    
                $total_amount = 0;
                foreach ($categoryData as $key => $row) {
                    $total_amount       += $row['value'];
                    $idToFind           = $row['code_to'];
                    $item               = $collection->where('id', $idToFind)->first();
                    $code               = $item['code'];
                    $code_id            = $item['id'];
                    $type               = $item['type'];
                    $jobidToFind        = $row['job_code'];
                    $job                = $job_codes->where('job_id', $jobidToFind)->first();
                    $project_id         = $job['project_id'];
                    $job_id             = $job['job_id'];
                    $job_code           = $job['job_code'];
    
                    $data = [
                        'receive_money_id' => $receive_money->id,
                        'category_id'      => $row['item'],
                        'price'            => $row['value'],
                        'type'             => $row['category'],
                        'tax_rate'         => $row['tax_rate'],
                        'code_id'          => $code_id,
                        'code_name'        => $code,
                        'code_type'        => $type,
                        'project_id'       => $project_id,
                        'job_id'           => $job_id,
                        'job_code'         => $job_code,
                    ];
    
                    ProjectReceiveMoneyDataCategories::create($data);
                }
                $receive_money->update(['total_amount' => $total_amount]);
            }
        }
    
        // Redirect back with a success message
        return redirect()->route('admin.receive.money.datatable.list')->with('success', 'Receive Money updated successfully');
    }
    

    public function ReceiveMoneyDataTableList(Request $request){
        $columns = array(
            0=> 'transaction_date',
            1 =>'from',
            2 =>'detail',
            3 =>'value',
            4 =>'code_to',
            5 =>'cost_code',
            6 =>'total_amount',
            7 =>'action',
        );
        $limit            = $request->input('length');
        $start            = $request->input('start');
        //$order            = $columns[$request->input('order.0.column')];
        $order            = 'id';
        $dir              = $request->input('order.0.dir');
        $count            = ProjectReceiveMoney::with('supplier_name');
        $spendMoney       = ProjectReceiveMoney::with('supplier_name');
        $totalData              = $count->count();
        $totalFiltered          = $count->count();
        $spendMoney            = $spendMoney
        ->offset($start)
        ->limit($limit)
        ->get();
        $data = array();
        if(!empty($spendMoney)){
            $i      = 0;
            foreach ($spendMoney as $row){

                $jobCode = $row->getCategoryData->pluck('code_name'); 
                $jobCode = $jobCode && $jobCode->isNotEmpty() ? implode(',', $jobCode->toArray()) : '';

                $costCode = $row->getCategoryData->pluck('job_code');
                $costCode = $costCode && $costCode->isNotEmpty() ? implode(',', $costCode->toArray()) : '';

                $i++;
                $view_url                           =   route('admin.receive.money.view',[$row->id]);
                $edit_url                           =   route('admin.receive.money.edit',[$row->id]);
                $nestedData['transaction_date']     =   \Carbon\Carbon::parse($row->transaction_date)->format('d-m-Y');
                $nestedData['from']                 =   $row->from ?? '';
                $nestedData['detail']               =   $row->detail ?? '';
                $nestedData['supplier_name']        =   $row->supplier_name->name;
                $nestedData['value']                =   $row->value;
                $nestedData['code_to']              =   $jobCode;
                $nestedData['cost_code']            =   $costCode;
                $nestedData['total_amount']         =   $row->total_amount;
                $nestedData['action']               =  "<a href='{$edit_url}' data-toggle='tooltip' data-placement='top' title='Edit Spend Money'> <i class='fa-solid fa-pencil'></i></a>
                <a href='{$view_url}' data-toggle='tooltip' data-placement='top' title='Edit Spend Money'> <i class='fa-solid fa-eye'></i></a>";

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
}
