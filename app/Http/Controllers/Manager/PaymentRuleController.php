<?php

namespace App\Http\Controllers\Manager;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\{PaymentRules,PaymentRuleDocuments,FrequencyPayments,Supplier,Projects};
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PaymentRuleExport;
use Carbon\Carbon;
use App\Http\Traits\{PaymentRuleConfigurationTrait};
use RecursiveIteratorIterator;
use RecursiveDirectoryIterator;

class PaymentRuleController extends Controller
{
    use PaymentRuleConfigurationTrait;
    public function index(Request $request, $id = null){
        $count = PaymentRules::with('project','supplier')->where('created_by',Auth::user()->id)->count();
        return view('manager.payment_rule.index',compact('count','id'));
    }

    public function exportExcel($id =null)
    {
        return Excel::download(new PaymentRuleExport($id), 'payment-rule.xlsx');
    }
    
    public function create(){
        $suppliers          = Supplier::get()->map->only('supplier_name', 'id');
        $projects           = Projects::get()->map->only('project_number','project_code_id', 'id');
        $frequency_payments   = FrequencyPayments::where('status',1)->get()->map->only('name', 'id','status');
        return view('manager.payment_rule.create',compact('suppliers','projects','frequency_payments'));
    }

    public function PaymentRuleDataTable(Request $request)
    {
        $columns = [
            0 => 'supplier_name',
            1 => 'project_number',
            2 => 'payment_date',
            3 => 'end_date',
            4 => 'frequency_payment',
            5 => 'status',
            6 => 'action',
            7 => 'id'
        ];

        $limit  = $request->input('length');
        $start  = $request->input('start');
        $order  = 'id'; // Default ordering
        $dir    = $request->input('order.0.dir', 'asc');

        $query = PaymentRules::with('project', 'supplier')
            ->where('created_by', Auth::id());

        // 🔍 Global search
        if (!empty($request->input('search.value'))) {
            $search = $request->input('search.value');

            $query->where(function ($q) use ($search) {
                $q->whereHas('supplier', function ($sq) use ($search) {
                    $sq->where('supplier_name', 'LIKE', "%{$search}%");
                })
                ->orWhereHas('project', function ($pq) use ($search) {
                    $pq->where('project_number', 'LIKE', "%{$search}%");
                })
                ->orWhere('payment_date', 'LIKE', "%{$search}%")
                ->orWhere('end_date', 'LIKE', "%{$search}%")
                ->orWhere('frequency_payment', 'LIKE', "%{$search}%")
                ->orWhere('status', 'LIKE', "%{$search}%");
            });
        }

        $totalData     = PaymentRules::where('created_by', Auth::id())->count();
        $totalFiltered = $query->count();

        $paymentrules = $query
            ->offset($start)
            ->limit($limit)
            ->orderBy($order, $dir)
            ->get();

        $data = [];
        foreach ($paymentrules as $row) {
            $route_url  = route('manager.payment.rule.edit', $row->id);
            $view_route = route('manager.payment.rule.view', $row->id);

            $edit_url   = "<a href='{$route_url}' title='Edit Payment Rule'><i class='fa-solid fa-pencil'></i></a>";
            $view_url   = "<a href='{$view_route}' title='View Payment Rule'><i class='fa-solid fa-eye'></i></a>";
            $delete_url = "
                <form action='" . route('manager.payment.rule.delete', $row->id) . "' method='POST' style='display:inline;' onsubmit='return confirm(\"Are you sure you want to delete this payment rule?\")'>
                    " . csrf_field() . method_field('DELETE') . "
                    <button type='submit' title='Delete Payment Rule' style='border:none;background:none;padding:0;'>
                        <i class='fa-solid fa-trash text-danger'></i>
                    </button>
                </form>";

            // Status toggle logic
            if (strtotime(date('Y-m-d')) > strtotime($row->end_date)) {
                $toggle = "<span class='badge badge-success'>Paid</span>";
            } else {
                $toggle = "<span class='badge badge-danger'>Unpaid</span>";
            }

            $data[] = [
                'supplier_name'     => $row->supplier->supplier_name ?? '',
                'project_number'    => $row->project->project_number ?? '',
                'payment_date'      => \Carbon\Carbon::parse($row->payment_date)->format('d-m-Y'),
                'end_date'          => \Carbon\Carbon::parse($row->end_date)->format('d-m-Y'),
                'frequency_payment' => getFrequencyPayment($row->frequency_payment),
                'status'            => $toggle,
                'action'            => $edit_url . ' ' . $view_url . ' ' . $delete_url,
            ];
        }

        return response()->json([
            'draw'            => intval($request->input('draw')),
            'recordsTotal'    => $totalData,
            'recordsFiltered' => $totalFiltered,
            'data'            => $data,
        ]);
    }

    // public function PaymentRuleDataTable(Request $request)
    // {
    //     $columns = [
    //         0 => 'supplier_name',
    //         1 => 'project_number',
    //         2 => 'payment_date',
    //         3 => 'end_date',
    //         4 => 'frequency_payment',
    //         5 => 'status',
    //         6 => 'action',
    //         7 => 'id'
    //     ];

    //     $limit  = $request->input('length');
    //     $start  = $request->input('start');
    //     // $order  = $columns[$request->input('order.0.column')];
    //     $order = 'id';
    //     $dir    = $request->input('order.0.dir');
    //     $query = PaymentRules::with('project', 'supplier')
    //         ->where('created_by', Auth::id());

    //     $totalData     = $query->count();
    //     $totalFiltered = $totalData; 
    //     $paymentrules = clone $query;
    //     $paymentrules = $paymentrules
    //         ->offset($start)
    //         ->limit($limit)
    //         ->orderBy($order, $dir)
    //         ->get();
    //     $data = [];
    //     foreach ($paymentrules as $row) {
    //         $route_url  = route('manager.payment.rule.edit', $row->id);
    //         $view_route = route('manager.payment.rule.view', $row->id); 
    //         $edit_url   = "<a href='{$route_url}' title='Edit Payment Rule'><i class='fa-solid fa-pencil'></i></a>";
    //         $view_url   = "<a href='{$view_route}' title='View Payment Rule'><i class='fa-solid fa-eye'></i></a>";
    //         $delete_url = "
    //             <form action='" . route('manager.payment.rule.delete', $row->id) . "' method='POST' style='display:inline;' onsubmit='return confirm(\"Are you sure you want to delete this payment rule?\")'>
    //                 " . csrf_field() . method_field('DELETE') . "
    //                 <button type='submit' title='Delete Payment Rule' style='border:none;background:none;padding:0;'>
    //                     <i class='fa-solid fa-trash text-danger'></i>
    //                 </button>
    //             </form>";
    //             // $isPaid = $row->status == 1;
    //             // $checked = $isPaid ? 'checked' : '';
    //             // $disabled = $isPaid ? 'disabled' : '';
    //             // $labelText = $isPaid ? 'Paid' : 'Unpaid';
    //             // $badgeColor = $isPaid ? 'green' : 'red';
    //             // $toggle = "<label class='switch'><input type='checkbox' class='payment-toggle' {$checked} {$disabled}><span class='slider round'></span></label>
    //             // <span style='display:inline-block;padding: 2px 8px;margin-left: 8px;border-radius: 12px;font-size: 12px;font-weight: bold;color: white;background-color: {$badgeColor};user-select:none;'>{$labelText}</span>";
    //             if (strtotime(date('Y-m-d')) > strtotime($row->end_date)) {
    //                 $toggle = "<span class='badge badge-success'>Paid</span>";
    //             } else {
    //                 $toggle = "<span class='badge badge-danger'>Unpaid</span>";
    //             }
    //         $data[] = [
    //             'supplier_name'     => $row->supplier->supplier_name ?? '',
    //             'project_number'    => $row->project->project_number ?? '',
    //             'payment_date'      => \Carbon\Carbon::parse($row->payment_date)->format('d-m-Y'),
    //             'end_date'          => \Carbon\Carbon::parse($row->end_date)->format('d-m-Y'),
    //             'frequency_payment' => getFrequencyPayment($row->frequency_payment),
    //             'status'            => $toggle,
    //             'action'            => $edit_url . ' ' . $view_url . ' ' . $delete_url,
    //         ];
    //     }

    //     return response()->json([
    //         'draw'            => intval($request->input('draw')),
    //         'recordsTotal'    => $totalData,
    //         'recordsFiltered' => $totalFiltered,
    //         'data'            => $data,
    //     ]);
    // }

    public function store(Request $request){
        $this->validate($request, [
            'supplier_name'                => 'required',
            'payment_date'                 => 'required|date',
            'frequency_payment'            => 'required',
            'end_date'                     => 'required|date',
            'value_inc_gst'                => 'required',
            'project_number'               => 'required',
            'project_code'                 => 'required',
            'supporting_document[]'        => 'mimes:jpeg,png,jpg,pdf,doc,docx',
            'payment_description'          => 'required',
        ]);
        $data = [  
            'supplier_name'                 => $request->supplier_name,
            'payment_date'                  => \Carbon\Carbon::parse($request->payment_date)->format('Y-m-d'),
            'frequency_payment'             => $request->frequency_payment,
            'end_date'                      => \Carbon\Carbon::parse($request->end_date)->format('Y-m-d'),
            'value_inc_gst'                 => $request->value_inc_gst,
            'payment_description'           => $request->payment_description,
            'project_number'                => $request->project_number,
            'project_code'                  => $request->project_code,
            'created_by'                    => Auth::user()->id,    
        ];
        $paymentrules = PaymentRules::create($data);
        if ($request->hasFile('supporting_document') && count($request->supporting_document) > 0) {
            $folder = storage_path('app/public/payment_rule/documents');
            if (!file_exists($folder)) {
                mkdir($folder, 0755, true); 
            } else {
                chmod($folder, 0755); 
            }

            foreach ($request->supporting_document as $key => $file) {
                $fileName = time() . '_' . $file->getClientOriginalName();
                $path = $file->store('public/payment_rule/documents');
                $attachment = basename($path);
                $name = $file->getClientOriginalName();
                $extension = $file->extension();
                $type = in_array($extension, ['jpg', 'jpeg', 'png']) ? 1 : 2;
                $data = [
                    'prid'           => $paymentrules->id,
                    'name'           => $name,
                    'file_path'      => $attachment,
                    'file_extension' => $extension,
                    'type'           => $type,
                ];
                PaymentRuleDocuments::create($data);
            }
        }
        if($paymentrules){
            $response  = ['success'=>true,'message'=>'Payment Rule Added Successfully','url'=>route('manager.payment.rule.list')];
        }else{
            $response  = ['success'=>false,'message'=>'Oops Something went wrong'];
        }
        return $response;
    }

    public function edit($id){
        $paymentrule = PaymentRules::with('documents')->where(['created_by'=>Auth::user()->id])->find($id);
        if($paymentrule){
            $suppliers  = Supplier::get()->map->only('supplier_name', 'id');
            $projects   = Projects::get()->map->only('project_number','project_code_id', 'id');
            $frequency_payments   = FrequencyPayments::where('status',1)->get()->map->only('name', 'id','status');
            return view('manager.payment_rule.edit',compact('paymentrule','projects','suppliers','frequency_payments'));
        }
        else{
            abort(401, "Payment Rule not found");
        }
    }

    public function view($id)
    {
        $paymentrule = PaymentRules::with('documents')->where('created_by', Auth::id())->find($id);
        if (!$paymentrule) {
            abort(404, 'Payment Rule not found');
        }
        $suppliers = Supplier::pluck('supplier_name', 'id')->toArray();
        $projects = Projects::pluck('project_number', 'id')->toArray();
        $frequency_payments = FrequencyPayments::pluck('name', 'id')->toArray();
        return view('manager.payment_rule.view', compact('paymentrule', 'suppliers', 'projects', 'frequency_payments'));
    }

    public function destroy($id)
    {
        $paymentrule = PaymentRules::with('documents')
            ->where('created_by', Auth::id())
            ->find($id);

        if (!$paymentrule) {
            return redirect()->back()->with('error', 'Payment Rule not found');
        }
        foreach ($paymentrule->documents as $doc) {
            $filePath = storage_path('app/public/payment_rule/documents/' . $doc->file_path);
            if (file_exists($filePath)) {
                @unlink($filePath);
            }
            $doc->delete();
        }
        $paymentrule->delete();

        return redirect()->route('manager.payment.rule.list')->with('success', 'Payment Rule deleted successfully');
    }

    public function DeleteDocument(Request $request,$id){
        $document  = PaymentRuleDocuments::find($id);
        if($document){
            $file = 'payment_rule/documents'.'/'.$document->file_path;
            Storage::disk('public')->delete($file);
            $document->delete();
            $respones = ['success'=>true,'message'=>'Document delete successfully.'];
        }else{
            $respones = ['success'=>false,'message'=>'Oops Something went wrong.'];
        }
        return $respones;
    }

    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'supplier_name'         => 'required',
            'payment_date'          => 'required|date',
            'frequency_payment'     => 'required',
            'end_date'              => 'required|date',
            'value_inc_gst'         => 'required',
            'project_number'        => 'required',
            'project_code'          => 'required',
            'supporting_document.*' => 'mimes:jpeg,png,jpg,pdf,doc,docx',
            'payment_description'   => 'required',
        ]);
        $paymentrule = PaymentRules::with('documents')
            ->where(['created_by' => Auth::user()->id])
            ->find($id);

        if (!$paymentrule) {
            return ['success' => false, 'message' => 'Payment rule not found'];
        }
        $data = [
            'supplier_name'       => $request->supplier_name,
            'payment_date'        => Carbon::parse($request->payment_date)->format('Y-m-d'),
            'frequency_payment'   => $request->frequency_payment,
            'end_date'            => Carbon::parse($request->end_date)->format('Y-m-d'),
            'value_inc_gst'       => $request->value_inc_gst,
            'payment_description' => $request->payment_description,
            'project_number'      => $request->project_number,
            'project_code'        => $request->project_code,
            'created_by'          => Auth::user()->id,
        ];

        $paymentrule->update($data);
        $baseFolder = storage_path('app/public/payment_rule');
        $docFolder  = storage_path('app/public/payment_rule/documents');
        if (!file_exists($baseFolder)) {
            mkdir($baseFolder, 0755, true);
        } else {
            chmod($baseFolder, 0755);
        }
        if (!file_exists($docFolder)) {
            mkdir($docFolder, 0755, true);
        } else {
            chmod($docFolder, 0755);
            $iterator = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($docFolder, RecursiveDirectoryIterator::SKIP_DOTS),
                RecursiveIteratorIterator::CHILD_FIRST
            );

            foreach ($iterator as $item) {
                if ($item->isDir()) {
                    @chmod($item->getPathname(), 0755);
                } elseif ($item->isFile()) {
                    @chmod($item->getPathname(), 0644);
                }
            }
        }
        if ($request->hasFile('supporting_document') && count($request->supporting_document) > 0) {
            foreach ($request->supporting_document as $file) {
                $fileName   = time() . '_' . $file->getClientOriginalName();
                $path       = $file->store('public/payment_rule/documents');
                $attachment = basename($path);
                $name       = $file->getClientOriginalName();
                $extension  = $file->extension();
                $type       = in_array($extension, ['jpg', 'jpeg', 'png']) ? 1 : 2;
                PaymentRuleDocuments::create([
                    'prid'           => $paymentrule->id,
                    'name'           => $name,
                    'file_path'      => $attachment,
                    'file_extension' => $extension,
                    'type'           => $type,
                ]);
            }
        }
        return [
            'success' => true,
            'message' => 'Payment Rule Updated Successfully',
            'url'     => route('manager.payment.rule.list'),
        ];
    }

    // public function DownloadPaymentRule(){
    //     $paymentrule     = PaymentRules::with('project','supplier')->where('created_by',Auth::user()->id)->get();
    //     if (!$paymentrule) {
    //         abort(401, "Payment Rule not found");
    //     }
    //     $fileName   = time().'_payment_rule' . '.xlsx';
    //     return Excel::download(new PaymentRuleExport($paymentrule), $fileName);
    // }

    public function configuration(){
        $frequency_payment_count = FrequencyPayments::count();
        if($frequency_payment_count == 0){
            $frequency_payment_count = 1;
        }
        return view('admin.configuration.payment_rule.index',compact('frequency_payment_count'));
    }
    public function FrequencyPaymentList(Request $request){
        return $this->getFrequencyPaymentDatatable($request);
    }
    public function FrequencyPaymentSave(Request $request,$id =null){
        return $this->SaveFrequencyPayment($request,$id);
    }
    public function FrequencyPaymentEdit(Request $request,$id =null){
        return $this->EditFrequencyPayment($request,$id);
    }
    public function FrequencyPaymentDelete(Request $request,$id){
        return $this->DeleteFrequencyPayment($request,$id);
    }
    
}
