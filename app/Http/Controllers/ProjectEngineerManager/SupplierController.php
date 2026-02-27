<?php

namespace App\Http\Controllers\ProjectEngineerManager;
use App\Http\Traits\{SupplierConfigurationTrait};
use App\Models\{Supplier,SupplierCategories,SupplierNominateCategory,FrequencyPayments};
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\SupplierExport;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    use SupplierConfigurationTrait;
    public function index(){
        $count = Supplier::where('created_by',Auth::user()->id)->count();
        $categories=SupplierNominateCategory::get();
        return view('project_engineer.supplier.index',compact('count','categories'));
    }

    public function SupplierDataTable(Request $request){
        $columns = array(
            0 =>'supplier_category',
            1 =>'id',
            2 =>'supplier_email',
            3 =>'supplier_phone',
            4 =>'supplier_abn',
            5 =>'supplier_bank_email',
            // 5 =>'supplier_bsb_no',
            // 6 =>'created_at',
            6 =>'supplier_notes',
            7 => 'supplier_rank',
            8 =>'action'
        );
        $limit            = $request->input('length');
        $start            = $request->input('start');
        $order            = $columns[$request->input('order.0.column')];
        $dir              = $request->input('order.0.dir');
        $count            = Supplier::with('category')->where('created_by',Auth::user()->id);
        $suppliers        = Supplier::with('category')->where('created_by',Auth::user()->id);
        $totalData        = $count->count();
        $totalFiltered    = $count->count();
        $suppliers        = $suppliers->offset($start)
        ->orderBy($order,$dir)
        ->limit($limit)->get();
        $data = array();
        if(!empty($suppliers)){
            $i = 0;
            foreach ($suppliers as $row){
                $i++;
                $route_url                                    =   route('project.engineer.supplier.edit',[$row->id]);
                $edit_url                                     =  "<a href='{$route_url}' data-toggle='tooltip' data-placement='top' title='Edit Supplier'> <i class='fa-solid fa-pencil'></i></a>";
                $nestedData['supplier_category']              =   $row->supplierNominateCategory->name ?? '';
                $nestedData['supplier_name']                  =   $row->supplier_name;
                $nestedData['supplier_email']                 =   $row->supplier_email;
                $nestedData['supplier_phone']                 =   $row->supplier_phone;
                $nestedData['supplier_abn']                   =   $row->supplier_abn;
                $nestedData['supplier_bank_email']            =   $row->supplier_bank_email;
                // $nestedData['supplier_bsb_no']             =   $row->supplier_bsb_no;
                // $nestedData['created_at']                  =   $row->created_at->format('d-m-Y');
                $nestedData['supplier_notes']                 =   $row->supplier_notes;
                $nestedData['supplier_rank']                  =   $row->supplier_rank;
                $nestedData['action']                         =   $edit_url;
                $nestedData['supplier_id']                    =   $row->id;
                $data[]                                       =   $nestedData;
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

    public function create(){
        $categories     = SupplierNominateCategory::get()->map->only('name', 'id');
        $paymentTerms   = FrequencyPayments::where('status',1)->get()->map->only('name', 'id');
        return view('project_engineer.supplier.create',compact('categories','paymentTerms'));
    }

    public function store(Request $request){
        $this->validate($request, [
            'supplier_category'         => 'required',
            'supplier_name'             => 'required',
            'supplier_email'            => 'required|email|unique:supplier,supplier_email',
            'supplier_phone'            => 'required|min:9|max:9',
            'supplier_address'          => 'required',
            'supplier_abn'              => 'required|min:11|max:11|unique:supplier,supplier_abn',
            'supplier_bank_name'        => 'required',
            // 'supplier_bsb_no'           => 'required|min:6|max:6|unique:supplier,supplier_bsb_no',
            'supplier_bsb_no'           => 'required|unique:supplier,supplier_bsb_no',
            'supplier_account_number'   => 'required|unique:supplier,supplier_account_number',
            // 'supplier_branch'        => 'required',
            'supplier_account_name'     => 'required',
            'supplier_bank_email'       => 'nullable|email|unique:supplier,supplier_bank_email',
            'supplier_notes'            => 'nullable',
            'payment_term'              => 'required',
        ],[
            'supplier_phone.min'      => 'Phone number cosists of 9 digits',
            'supplier_phone.max'      => 'Phone number cosists of 9 digits', 
            'supplier_abn.min'        => 'ABN number cosists of 11 digits',
            'supplier_abn.max'        => 'ABN number cosists of 11 digits',
            // 'supplier_bsb_no.min'     => 'BSB number cosists of 6 digits',
            // 'supplier_bsb_no.max'     => 'BSB number cosists of 6 digits',   
        ]);
        $data = [
            'supplier_category'         =>  $request->supplier_category,
            'supplier_name'             =>  $request->supplier_name,
            'supplier_email'            =>  $request->supplier_email,
            'supplier_phone'            =>  $request->supplier_phone,
            'supplier_address'          =>  $request->supplier_address,
            'supplier_abn'              =>  $request->supplier_abn,
            'supplier_bank_name'        =>  $request->supplier_bank_name,
            'supplier_bsb_no'           =>  $request->supplier_bsb_no,
            'supplier_account_number'   =>  $request->supplier_account_number,
            'supplier_branch'           =>  $request->supplier_branch,
            'supplier_account_name'     =>  $request->supplier_account_name,
            'supplier_bank_email'       =>  $request->supplier_bank_email ?? '',
            'supplier_notes'            =>  $request->supplier_notes,
            'payment_term'              =>  $request->payment_term,
            'created_by'                =>  Auth::user()->id,
        ];
       $supplier   = Supplier::create($data);
       if($supplier){
            $response  = ['success'=>true,'message'=>'Supplier Added Successfully','url'=>route('project.engineer.supplier.list')];
        }else{
            $response  = ['success'=>false,'message'=>'Oops Something went wrong'];
        }
        return $response;
    }

    public function edit($id){
        $supplier = Supplier::find($id);
        $categories   = SupplierNominateCategory::get()->map->only('name', 'id');
        $paymentTerms   = FrequencyPayments::where('status',1)->get()->map->only('name', 'id');
        if($supplier){
            return view('project_engineer.supplier.edit',compact('supplier','categories','paymentTerms'));
        }
        else{
            abort(401, "Supplier not found");
        }
    }

    public function update(Request $request,$id){
        $this->validate($request, [
            'supplier_category'         => 'required',
            'supplier_name'             => 'required',
            'supplier_email'            => "required|email|unique:supplier,supplier_email,{$id}",
            'supplier_phone'            => 'required|min:9|max:9',
            'supplier_address'          => 'required',
            'supplier_abn'              => "required|min:11|max:11|unique:supplier,supplier_abn,{$id}",
            'supplier_bank_name'        => 'required',
            // 'supplier_bsb_no'           => "required|min:6|max:6|unique:supplier,supplier_bsb_no,{$id}",
            'supplier_bsb_no'           => "required|unique:supplier,supplier_bsb_no,{$id}",
            'supplier_account_number'   => "required|unique:supplier,supplier_account_number,{$id}",
            // 'supplier_branch'        => 'required',
            'supplier_account_name'     => 'required',
            'supplier_bank_email'       => "nullable|email|unique:supplier,supplier_bank_email,{$id}",
            'supplier_notes'            => 'nullable',
            'payment_term'              => 'required',
        ]);
        $supplier = Supplier::where(['created_by'=>Auth::user()->id])->find($id);
        if($supplier){
            $data = [
                'supplier_category'         =>  $request->supplier_category,
                'supplier_name'             =>  $request->supplier_name,
                'supplier_email'            =>  $request->supplier_email,
                'supplier_phone'            =>  $request->supplier_phone,
                'supplier_address'          =>  $request->supplier_address,
                'supplier_abn'              =>  $request->supplier_abn,
                'supplier_bank_name'        =>  $request->supplier_bank_name,
                'supplier_bsb_no'           =>  $request->supplier_bsb_no,
                'supplier_account_number'   =>  $request->supplier_account_number,
                'supplier_branch'           =>  $request->supplier_branch,
                'supplier_account_name'     =>  $request->supplier_account_name,
                'supplier_bank_email'       =>  $request->supplier_bank_email ?? '',
                'supplier_notes'            =>  $request->supplier_notes,
                'payment_term'              =>  $request->payment_term,
                'created_by'                =>  Auth::user()->id,
            ];
            $supplier   = $supplier->update($data);
            if($supplier){
                $response  = ['success'=>true,'message'=>'Supplier Updated Successfully','url'=>route('project.engineer.supplier.list')];
            }else{
                $response  = ['success'=>false,'message'=>'Oops Something went wrong'];
            }
        }else{
            $response  = ['success'=>false,'message'=>'Supplier not found'];
        }
        return $response;
    }

    public function DownloadSupplier(){
        $supplier = Supplier::with('supplierNominateCategory')->orderBy('id', 'desc')->get();
        if (!$supplier) {
            abort(401, "Supplier not found");
        }
        $fileName   = 'supplier_list' . '.xlsx';
        return Excel::download(new SupplierExport($supplier), $fileName);
    }

    public function configuration(){
        $supplier_category_count = SupplierNominateCategory::count();
        if($supplier_category_count == 0){
            $supplier_category_count = 1;
        }
        return view('project_engineer.configuration.supplier.index',compact('supplier_category_count'));
    }

    public function SupplierCategoryList(Request $request){
        return $this->getSupplierCategoriesDatatable($request);
    }

    public function SupplierCategorySave(Request $request,$id =null){
        return $this->SaveSupplierCategory($request,$id);
    }

    public function SupplierCategoryEdit(Request $request,$id =null){
        return $this->EditSupplierCategory($request,$id);
    }
    
    public function SupplierCategoryDelete(Request $request,$id){
        return $this->DeleteSupplierCategory($request,$id);
    }

    public function SupplierRankUpdate(Request $request){
        $supplierId = $request->input('supplier_id');
        $supplierRank = $request->input('supplier_rank_id');
        $validRanks = ['1', '2', '3'];
        if (!in_array($supplierRank, $validRanks)) {
            session()->flash('error', 'Invalid supplier rank value.');
            return response()->json(['status' => 'error', 'message' => 'Invalid rank value.']);
        }
        $supplier = Supplier::find($supplierId);
        if (!$supplier) {
            session()->flash('error', 'Supplier not found.');
            return response()->json(['status' => 'error', 'message' => 'Supplier not found.']);
        }
        $supplier->supplier_rank = $supplierRank;
        $supplier->save();
        session()->flash('success', 'Supplier Rank updated successfully.');
        return response()->json(['status' => 'success']);
    }
}
