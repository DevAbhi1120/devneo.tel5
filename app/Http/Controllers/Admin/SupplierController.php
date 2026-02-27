<?php

namespace App\Http\Controllers\Admin;
use App\Http\Traits\{SupplierConfigurationTrait};
use App\Models\{Supplier,SupplierCategories,SupplierNominateCategory,FrequencyPayments,Settings};
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\SupplierExport;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    use SupplierConfigurationTrait;
    public function index(){
        $count = Supplier::count();
        $categories=SupplierNominateCategory::get();
        $payment_terms      = $this->getPaymentTerms();
        return view('admin.supplier.index',compact('count','categories','payment_terms'));
    }

    private function normalizePaymentTerm(?\App\Models\Settings $paymentTerm)
    {
        if (!$paymentTerm) return '';

        $val = trim($paymentTerm->value);

        // If value is purely numeric (maybe with leading zeros) -> remove leading zeros and append " Days"
        if (!preg_match('/[a-zA-Z]/', $val)) {
            // remove leading zeros but keep "0" if value is "0"
            $val = ltrim($val, '0');
            if ($val === '') $val = '0';
            $val .= ' Days';
        }

        // normalize whitespace and return
        $val = preg_replace('/\s+/', ' ', $val);
        return $val;
    }

    // public function SupplierDataTable(Request $request)
    // {
    //     // $columns = [
    //     //     0 => 'supplier_category',
    //     //     1 => 'id',
    //     //     2 => 'supplier_email',
    //     //     3 => 'supplier_phone',
    //     //     4 => 'supplier_abn',
    //     //     5 => 'supplier_bank_email',
    //     //     6 => 'supplier_notes',
    //     //     7 => 'supplier_rank',
    //     //     8 => 'payment_term',
    //     //     9 => 'action'
    //     // ];

    //     $columns = [
    //         0 => 'supplier_category',
    //         1 => 'supplier_name',
    //         2 => 'supplier_email',
    //         3 => 'supplier_phone',
    //         4 => 'supplier_abn',
    //         5 => 'supplier_bank_email',
    //         6 => 'payment_term',
    //         7 => 'supplier_notes',
    //         8 => 'supplier_rank'
    //     ];


    //     $limit  = $request->input('length');
    //     $start  = $request->input('start');
    //     $order  = $columns[$request->input('order.0.column')];
    //     $dir    = $request->input('order.0.dir');

    //     $query = Supplier::with('category');
    //     $totalData = $query->count();
    //     $totalFiltered = $totalData;

    //     $suppliers = $query->offset($start)
    //         ->orderBy($order, $dir)
    //         ->limit($limit)
    //         ->get();

    //     $data = [];
    //     $i = 0;

    //     foreach ($suppliers as $row) {
    //         $i++;

    //         // Related links
    //         $redirect_invoice_url       = route('admin.invoice.InvoiceListing', ['name' => $row->supplier_name]);
    //         $redirect_spend_url         = route('admin.show.spend.money.list', ['name' => $row->supplier_name]);
    //         $redirect_receive_url       = route('admin.show.receive.money.list', ['name' => $row->supplier_name]);
    //         $redirect_expense_claim_url = route('admin.expense.claim.list', ['name' => $row->supplier_name]);
    //         $redirect_direct_debit_url  = route('admin.debit.list', ['name' => $row->supplier_name]);

    //         // Action icons
    //         $edit_url = "<a href='" . route('admin.supplier.edit', $row->id) . "' title='Edit Supplier' style='font-size:12px;'><i class='fa-solid fa-pencil'></i></a>";
    //         $show_url = "<a href='" . route('admin.supplier.show', $row->id) . "' title='Show Supplier' style='font-size:12px;'><i class='fa-solid fa-eye'></i></a>";

    //         // Dropdown menu
    //         $dropdown = "
    //             <div class='btn-group'>
    //                 <button type='button' class='btn btn-sm dropdown-toggle' data-toggle='dropdown' aria-haspopup='true' aria-expanded='false' style='padding:0;font-size:12px'>
    //                     <i class='fa fa-external-link-alt'></i>
    //                 </button>
    //                 <div class='dropdown-menu'>
    //                     <a class='dropdown-item' href='{$redirect_invoice_url}' target='_blank'>
    //                         <i class='fa fa-file-invoice-dollar'></i> Related Supplier for Invoice
    //                     </a>
    //                     <a class='dropdown-item' href='{$redirect_spend_url}' target='_blank'>
    //                         <i class='fa fa-wallet'></i> Related Supplier for Spend Money
    //                     </a>
    //                     <a class='dropdown-item' href='{$redirect_receive_url}' target='_blank'>
    //                         <i class='fa fa-hand-holding-usd'></i> Related Supplier for Receive Money
    //                     </a>
    //                     <a class='dropdown-item' href='{$redirect_expense_claim_url}' target='_blank'>
    //                         <i class='fa fa-file-invoice'></i> Related Supplier for Expense Claim
    //                     </a>
    //                     <a class='dropdown-item' href='{$redirect_direct_debit_url}' target='_blank'>
    //                         <i class='fa fa-university'></i> Related Supplier for Direct Debit
    //                     </a>
    //                 </div>
    //             </div>
    //         ";

    //         // ✅ Payment Term Formatting
    //         // $paymentTerm = Settings::find($row->payment_term);
    //         // if ($paymentTerm) {
    //         //     $termValue = trim($paymentTerm->value);
    //         //     if (!preg_match('/[a-zA-Z]/', $termValue)) {
    //         //         $termValue .= ' Days';
    //         //     }
    //         // } else {
    //         //     $termValue = '';
    //         // }

    //         $paymentTermObj = Settings::find($row->payment_term);
    //         $paymentTermText = $this->normalizePaymentTerm($paymentTermObj);

    //         $nestedData['supplier_category']   = $row->supplierNominateCategory->name ?? '';
    //         $nestedData['supplier_name']       = $row->supplier_name;
    //         $nestedData['supplier_email']      = $row->supplier_email;
    //         $nestedData['supplier_phone']      = $row->supplier_phone;
    //         $nestedData['supplier_abn']        = $row->supplier_abn;
    //         $nestedData['supplier_bank_email'] = $row->supplier_bank_email;
    //         $nestedData['supplier_notes']      = $row->supplier_notes;
    //         $nestedData['supplier_rank']       = $row->supplier_rank;
    //         $nestedData['payment_term']        = $paymentTermText;
    //         $nestedData['action']              = $edit_url . $show_url . $dropdown;
    //         $nestedData['supplier_id']         = $row->id;

    //         $data[] = $nestedData;
    //     }

    //     $json_data = [
    //         "draw"            => intval($request->input('draw')),
    //         "recordsTotal"    => intval($totalData),
    //         "recordsFiltered" => intval($totalFiltered),
    //         "data"            => $data
    //     ];

    //     return response()->json($json_data);
    // }



public function SupplierDataTable(Request $request)
{
    $columns = [
        0 => 'supplier_category',
        1 => 'supplier_name',
        2 => 'supplier_email',
        3 => 'supplier_phone',
        4 => 'supplier_abn',
        5 => 'supplier_bank_email',
        6 => 'payment_term',
        7 => 'supplier_address',
        8 => null,
        9 => null,
        10 => 'id'
    ];

    $limit = $request->input('length');
    $start = $request->input('start');

    $columnIndex = $request->input('order.0.column');
    $order = $columns[$columnIndex] ?? null;
    $dir = $request->input('order.0.dir') ?? 'desc';

    $query = Supplier::with('supplierNominateCategory');

    $totalData = $query->count();
    $totalFiltered = $totalData;

    // 🔍 Global Search
    if (!empty($request->search['value'])) {
        $search = $request->search['value'];

        $query->where(function ($q) use ($search) {
            $q->where('supplier_name', 'like', "%{$search}%")
              ->orWhere('supplier_email', 'like', "%{$search}%")
              ->orWhere('supplier_phone', 'like', "%{$search}%")
              ->orWhere('supplier_abn', 'like', "%{$search}%")
              ->orWhere('supplier_bank_email', 'like', "%{$search}%")
              ->orWhere('supplier_notes', 'like', "%{$search}%")
              ->orWhere('supplier_address', 'like', "%{$search}%")
              ->orWhereHas('supplierNominateCategory', function ($q) use ($search) {
                  $q->where('name', 'like', "%{$search}%");
              });
        });

        $totalFiltered = $query->count();
    }

    if (!$order) {
        $query->orderBy('supplier_category', 'asc')
              ->orderBy('id', 'desc');
    } else {
        $query->orderBy($order, $dir);
    }

    $suppliers = $query->offset($start)
                       ->limit($limit)
                       ->get();

    $data = [];

    foreach ($suppliers as $row) {

        // Payment term formatting
        $paymentTermObj = Settings::find($row->payment_term);
        $paymentTermText = $this->normalizePaymentTerm($paymentTermObj);

        // Action buttons
        $edit_url = "<a href='".route('admin.supplier.edit', $row->id)."' title='Edit Supplier'><i class='fa fa-pencil'></i></a>";
        $show_url = "<a href='".route('admin.supplier.show', $row->id)."' title='View Supplier'><i class='fa fa-eye'></i></a>";

        $dropdown = "
        <div class='btn-group'>
            <button type='button' class='btn btn-sm dropdown-toggle' data-toggle='dropdown'>
                <i class='fa fa-external-link-alt'></i>
            </button>
            <div class='dropdown-menu'>
                <a class='dropdown-item' href='".route('admin.invoice.InvoiceListing',['name'=>$row->supplier_name])."' target='_blank'>Invoice</a>
                <a class='dropdown-item' href='".route('admin.show.spend.money.list',['name'=>$row->supplier_name])."' target='_blank'>Spend</a>
                <a class='dropdown-item' href='".route('admin.show.receive.money.list',['name'=>$row->supplier_name])."' target='_blank'>Receive</a>
            </div>
        </div>
        ";

        $data[] = [
            'supplier_category'   => $row->supplierNominateCategory->name ?? '',
            'supplier_name'       => $row->supplier_name,
            'supplier_email'      => $row->supplier_email,
            'supplier_phone'      => $row->supplier_phone,
            'supplier_abn'        => $row->supplier_abn,
            'supplier_bank_email' => $row->supplier_bank_email,
            'payment_term'        => $paymentTermText,
            'supplier_address'    => $row->supplier_address, 
            'supplier_notes'      => $row->supplier_notes,
            'supplier_rank'       => $row->supplier_rank,
            'supplier_id'         => $row->id,
            'action'              => $edit_url.' '.$show_url.' '.$dropdown
        ];
    }

    return response()->json([
        "draw" => intval($request->draw),
        "recordsTotal" => intval($totalData),
        "recordsFiltered" => intval($totalFiltered),
        "data" => $data
    ]);
}



   
    public function getPaymentTerms(){
      return Settings::where(['key'=>'payment_term_day','name'=>'project','type'=>1])->get();
   }

    public function create(){
        $categories     = SupplierNominateCategory::get()->map->only('name', 'id');
        // $paymentTerms   = FrequencyPayments::where('status',1)->get()->map->only('name', 'id');
        $payment_terms      = $this->getPaymentTerms();
        return view('admin.supplier.create',compact('categories','payment_terms'));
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
            $response  = ['success'=>true,'message'=>'Supplier Added Successfully','url'=>route('admin.supplier.list')];
        }else{
            $response  = ['success'=>false,'message'=>'Oops Something went wrong'];
        }
        return $response;
    }

    public function edit($id){
        $supplier = Supplier::find($id);
        $categories   = SupplierNominateCategory::get()->map->only('name', 'id');
        // $paymentTerms   = FrequencyPayments::where('status',1)->get()->map->only('name', 'id');
        $payment_terms      = $this->getPaymentTerms();
        if($supplier){
            return view('admin.supplier.edit',compact('supplier','categories','payment_terms'));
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
        $supplier = Supplier::find($id);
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
                $response  = ['success'=>true,'message'=>'Supplier Updated Successfully','url'=>route('admin.supplier.list')];
            }else{
                $response  = ['success'=>false,'message'=>'Oops Something went wrong'];
            }
        }else{
            $response  = ['success'=>false,'message'=>'Supplier not found'];
        }
        return $response;
    }

    public function show($id){

        $supplier = Supplier::find($id);
        $categories   = SupplierNominateCategory::get()->map->only('name', 'id');
        $paymentTerms      = $this->getPaymentTerms();
        if($supplier){
            return view('admin.supplier.show',compact('supplier','categories','paymentTerms'));
        }
        else{
            abort(401, "Supplier not found");
        }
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
        return view('admin.configuration.supplier.index',compact('supplier_category_count'));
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
