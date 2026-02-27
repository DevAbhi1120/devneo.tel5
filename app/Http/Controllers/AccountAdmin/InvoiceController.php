<?php

namespace App\Http\Controllers\AccountAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\{User, Supplier, Projects, InvoiceProcess, Assets, SubContractors, InvoiceDataCategories, Dockets, DiaryStatus, InvoiceDockets, InvoiceDiaries, InvoicePurchaseOrders};
use App\Http\Traits\{ProjectTrait};
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\InvoiceListingExport;

class InvoiceController extends Controller
{
    use ProjectTrait;

    
    public function NewUpload()
    {
        $step_mode          = 'add';
        $user_id            =  Auth::user()->id;
        $upload_path        =  url(asset('storage/invoice/' . $user_id . '/entering_process'));
        $invoice            =  InvoiceProcess::whereNotIn('step', [2, 3])->where('created_by', $user_id)->first();
        $suppliers          =  Supplier::get();

        $projects           =  Projects::get();
        $users              =  User::join('projects', 'users.id', '=', 'projects.project_manager')->whereIn('projects.id', $projects->pluck('id'))->get(['users.name', 'users.id']);
        // $project_managers   =  getFieldUser([4,7,8]);
        $project_managers   =  getFieldUser([4, 7, 8]);
        $responseData       =  [];
        $payment_terms      =  $this->getPaymentTerms();
        if ($payment_terms) {
            foreach ($payment_terms as $key => $term) {
                if (is_numeric($term->value)) {
                    $value = $term->value . ' Days';
                } else {
                    $value = $term->value;
                }
                $responseData[] = ['id' => $term->id, 'value' => $value];
            }
            $responseData[] = ['id' => 8, 'value' => 'Other'];
            $terms          = $responseData;
        }
        $categories         = getCategoryData();
        $code_list          = getCodeToList();
        $codes              = getJobNumberActiveProject();
        $job_codes          = collect($codes)->unique('job_id')->values()->all();
        //return view('account_admin.invoice.new_upload',compact('step_mode','suppliers','project_managers','terms','invoice','upload_path','categories','projects'));
        return view('account_admin.invoice.add', compact('step_mode', 'suppliers', 'project_managers', 'terms', 'invoice', 'upload_path', 'categories', 'projects', 'code_list', 'job_codes'));
    }

    public function exportExcel($id = null)
    {
        return Excel::download(new InvoiceListingExport($id), 'invoice-entering-process.xlsx');
    }

    public function getInvoiceItemById(Request $request)
    {
        if (!empty($request->type)) {
            $type          = $request->type;
            $items         = getCategoryItem($type);
            $count         = count($items);
            if ($count > 0) {
                $html = '';
                foreach ($items as $item) {
                    if ($item['type'] == 1) {
                        $asset_id = (int) $item['label'];
                        $asset    = Assets::find($asset_id);
                        if (!empty($asset)) {
                            $name     = $asset->asset_number;
                            $id       = $item['id'];
                            $html    .= '<option value="' . $id . '">' . $name . '</option>';
                        }
                    } else if ($item['type'] == 2) {
                        $name     = $item['label'];
                        $id       = $item['id'];
                        $html    .= '<option value="' . $id . '">' . $name . '</option>';
                    } else if ($item['type'] == 3) {
                        $sub_contractor_id = (int) $item['id'];
                        $subcontractor     = SubContractors::with('sub_business_name')->find($sub_contractor_id);
                        if ($subcontractor->sub_business_name->name == 'Other' || $subcontractor->sub_business_name->name  == 'other') {
                            $name       = $subcontractor->business_name_other;
                        } else {
                            $name       = $subcontractor->sub_business_name->name ?? '';
                        }
                        $id              = $item['id'];
                        $html           .= '<option value="' . $id . '">' . $name . '</option>';
                    }
                }
                return json_encode(['status' => 'success', 'html' => $html]);
            }
        }
    }
    public function InvoiceUploadList(Request $request, $id = null)
    {
        $count = InvoiceProcess::where('created_by', Auth::user()->id)->count();
        return view('account_admin.invoice.index', compact('count', 'id'));
    }

    public function EnteringProcessDataTableList(Request $request)
    {
        $columns  =   array(
            0 => 'id',
            1 => 'invoice_date',
            2 => 'supplier_name',
            3 => 'invoice_number',
            4 => 'total_invoice_amount',
            5 => 'approved_status',
            6 => 'comment',
            7 => 'status',
            8 => 'action',
        );

        $limit              = $request->input('length');
        $start              = $request->input('start');
        $order              = $columns[$request->input('order.0.column')];
        $dir                = $request->input('order.0.dir');

        $userId = Auth::user()->id;
        // $count              = InvoiceProcess::with('supplier')->where('created_by',Auth::user()->id);

        // $entering_process   = InvoiceProcess::with('supplier')->where('created_by',Auth::user()->id);
        $count = InvoiceProcess::with('supplier')
            ->where(function ($query) use ($userId) {
                $query->where('created_by', $userId)
                    ->orWhere('assigned_to', $userId);
            });

        // $entering_process = InvoiceProcess::with('supplier')
        //     ->where(function($query) use ($userId) {
        //         $query->where('created_by', $userId)
        //             ->orWhere('assigned_to', $userId);
        //     });

        // $totalData          = $count->count();
        // $totalFiltered      = $count->count();
        // $entering_process   = $entering_process->offset($start)
        // ->orderBy($order,$dir)
        // ->limit($limit)->get();

        $entering_process = InvoiceProcess::leftJoin('supplier', 'supplier.id', '=', 'invoice_process.supplier_name')->with('supplier')
            ->where(function ($query) use ($userId) {
                $query->where('invoice_process.created_by', $userId)
                    ->orWhere('invoice_process.assigned_to', $userId);
            })->select(
                'invoice_process.*',
                'supplier.id as supplier_id',
                'supplier.supplier_name as name'
            );

        if (!empty($request->input('search.value'))) {
            $search = $request->input('search.value');
            $entering_process->where(function ($query) use ($search) {
                $query->where('invoice_process.invoice_number', 'LIKE', "%{$search}%")
                    ->orWhere('invoice_process.approved_status', 'LIKE', "%{$search}%")
                    ->orWhere('invoice_process.comment', 'LIKE', "%{$search}%")
                    ->orWhere('supplier.supplier_name', 'LIKE', "%{$search}%")
                    ->orWhere('invoice_process.invoice_value', 'LIKE', "%{$search}%");
                if (\Carbon\Carbon::hasFormat($search, 'd-m-Y')) {
                    $date = \Carbon\Carbon::createFromFormat('d-m-Y', $search)->format('Y-m-d');
                    $query->orWhereDate('invoice_process.invoice_date', $date);
                }
                $statusMap = [
                    'pending' => 0,
                    'approved' => 1,
                    'awaiting credit' => 2,
                    'void' => 3,
                    'paid' => 4,
                ];
                $searchLower = strtolower($search);
                if (array_key_exists($searchLower, $statusMap)) {
                    $query->orWhere('invoice_process.status', $statusMap[$searchLower]);
                }
            });
            $count->where(function ($query) use ($search) {
                $query->where('invoice_process.invoice_number', 'LIKE', "%{$search}%")
                    ->orWhere('invoice_process.approved_status', 'LIKE', "%{$search}%")
                    ->orWhere('invoice_process.comment', 'LIKE', "%{$search}%")
                    ->orWhereHas('supplier', function ($q) use ($search) {
                        $q->where('supplier_name', 'like', "%{$search}%");
                    })
                    ->orWhere('invoice_process.invoice_value', 'LIKE', "%{$search}%");
                if (\Carbon\Carbon::hasFormat($search, 'd-m-Y')) {
                    $date = \Carbon\Carbon::createFromFormat('d-m-Y', $search)->format('Y-m-d');
                    $query->orWhereDate('invoice_process.invoice_date', $date);
                }
                $statusMap = [
                    'pending' => 0,
                    'approved' => 1,
                    'awaiting credit' => 2,
                    'void' => 3,
                    'paid' => 4,
                ];
                $searchLower = strtolower($search);
                if (array_key_exists($searchLower, $statusMap)) {
                    $query->orWhere('invoice_process.status', $statusMap[$searchLower]);
                }
            });
        }

        $totalData          = $count->count();
        $totalFiltered      = $count->count();
        $entering_process   = $entering_process->offset($start)
            ->orderBy($order, $dir)
            ->limit($limit)->get();
        $data = array();
        if (!empty($entering_process)) {
            $i = 0;
            foreach ($entering_process as $row) {
                $i++;
                $date_entered                       =  \Carbon\Carbon::parse($row->date_entered)->format('d-m-Y');
                $invoice_date                       =  \Carbon\Carbon::parse($row->invoice_date)->format('d-m-Y');
                if ($row->status == 0) {
                    $status                         = '<span class="pending">Pending</span>';
                } else if ($row->status == 1) {
                    $status                         = '<span class="approved">Approved</span>';
                } else if ($row->status == 2) {
                    $status                         = '<span class="badge-pill-orange">Awaiting Credit</span>';
                } else if ($row->status == 3) {
                    $status                         = '<span class="approved">Void</span>';
                } else if ($row->status == 4) {
                    $status                         = '<span class="approved">Paid</span>';
                }
                $route_url  = route('account.admin.invoice.edit.entering.process', $row->id);
                $view_url   = route('account.admin.invoice.view.entering.process', $row->id);
                $edit_url = '';
                if (!in_array($row->status, [3, 4])) {
                    $edit_url = "<a href='{$route_url}' data-toggle='tooltip' data-placement='top' title='Edit Invoice Upload'><i class='fa-solid fa-pencil'></i></a><a href='{$view_url}' data-placement='top' title='View Invoice'><i class='fa fa-eye'></i></a>";
                }
                $nestedData['date_entered']         = $date_entered;
                $nestedData['invoice_date']         = $invoice_date;
                $nestedData['supplier_name']        = $row->name ?? '';
                $nestedData['invoice_number']       = $row->invoice_number;
                $nestedData['invoice_amount']       = isset($row->invoice_value) && $row->invoice_value ? '$' . sprintf('%.2f', $row->invoice_value) : '';
                $nestedData['work_purchase_no'] = $row->work_purchase_no ?? '';
                $nestedData['notes']            = $row->notes ?? '';

                $nestedData['approved_status']      = ucfirst($row->approved_status);
                $nestedData['comment']              = $row->comment;
                $nestedData['status']               = $status;
                $nestedData['action']               = $edit_url;
                $data[]                             = $nestedData;
            }
        }

        $json_data  = array(
            "draw"            => intval($request->input('draw')),
            "recordsTotal"    => intval($totalData),
            "recordsFiltered" => intval($totalFiltered),
            "data"            => $data
        );
        return json_encode($json_data, true);
    }

    public function InvoiceView($id)
    {
        $userId = Auth::user()->id;
        $invoice_process = InvoiceProcess::with('supplier')->find($id);
        $invoice_category       = InvoiceDataCategories::where('invoice_id', $id)->get()->toArray();


        if ($invoice_process) {
            $user_id            =  Auth::user()->id;
            $upload_path        =  url(asset('storage/invoice/' . $user_id . '/entering_process'));
            $invoice            =  $invoice_process;
            $suppliers          =  Supplier::get();
            $projects           =  Projects::get();
            $users              =  User::join('projects', 'users.id', '=', 'projects.project_manager')->whereIn('projects.id', $projects->pluck('id'))->get(['users.name', 'users.id']);
            $project_managers   =  getFieldUser([4, 7, 8]);
            $accounts           =  getFieldUser([10, 3]);
            $payment_terms      =  $this->getPaymentTerms();
            $responseData       =  [];
            if ($payment_terms) {
                foreach ($payment_terms as $key => $term) {
                    if (is_numeric($term->value)) {
                        $value = $term->value . ' Days';
                    } else {
                        $value = $term->value;
                    }
                    $responseData[] = ['id' => $term->id, 'value' => $value];
                }
                $responseData[] = ['id' => 8, 'value' => 'Other'];
                $terms          = $responseData;
            }
            $categories         = getCategoryData();
            $code_list          = getCodeToList();
            $codes              = getJobNumberActiveProject();
            $job_codes          = collect($codes)->unique('job_id')->values()->all();
            $uploadedDocs = json_decode($invoice->upload_relevant_documents, true);
            return view('account_admin.invoice.view', compact('suppliers', 'accounts', 'terms', 'project_managers', 'invoice', 'upload_path', 'categories', 'code_list', 'job_codes', 'invoice_category', 'projects', 'userId', 'uploadedDocs'));
        } else {
            abort(401, "Entering process not found");
        }
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $request->validate([
            'upload_invoice' => 'required|file|mimes:png,jpg,jpeg,pdf|max:20480',
            'received_via' => 'nullable|file|mimes:png,jpg,jpeg,pdf|max:20480',  // Added mimes for security
            'docket_upload' => 'nullable|file|mimes:png,jpg,jpeg,pdf|max:20480',
            'diary_upload' => 'nullable|file|mimes:png,jpg,jpeg,pdf|max:20480',
            'purchase_order_upload' => 'nullable|file|mimes:png,jpg,jpeg,pdf|max:20480',
            'date_entered' => 'required|date',
            'entered_by' => 'required|string',
            'invoice_date' => 'required|date',
            'supplier_name' => 'required|exists:supplier,id',
            'invoice_number' => 'required|unique:invoice_process,invoice_number',
            'invoice_value' => 'required|numeric',
            'invoice_ex_gst' => 'required|numeric',
            'term' => 'required',
            'notes' => 'nullable',
            'assigned_to' => 'required|exists:users,id',
            'material_list' => 'nullable|json',
        ], [
            'upload_invoice.required' => 'The invoice file is required.',
            'upload_invoice.file' => 'The invoice must be a valid file.',
            'upload_invoice.mimes' => 'The invoice must be a file of type: png, jpg, jpeg, pdf.',
            'upload_invoice.max' => 'The invoice must not be greater than 20MB.',
            'invoice_number.required' => 'The invoice number is required.',
            'invoice_number.unique' => 'This invoice number already exists.',
            'material_list.json' => 'Invalid material list data.',
            'received_via.mimes' => 'Received via must be a file of type: png, jpg, jpeg, pdf.',
        ]);

        // File handling (unchanged)
        $invoicePath = $this->storeAndPermission($request, 'upload_invoice', "invoice/{$user->id}/entering_process");
        $receivedViaPath = $this->storeAndPermission($request, 'received_via', "invoice/{$user->id}/received_via");
        $docketUploadPath = $this->storeAndPermission($request, 'docket_upload', "invoice/{$user->id}/dockets");
        $diaryUploadPath = $this->storeAndPermission($request, 'diary_upload', "invoice/{$user->id}/diaries");
        $purchaseOrderPath = $this->storeAndPermission($request, 'purchase_order_upload', "invoice/{$user->id}/purchase_orders");
        $eSignaturePath = $request->file('invoice_e_signature')?->store('invoice_signatures', 'public');
        if ($eSignaturePath) chmod(storage_path('app/public/' . $eSignaturePath), 0644);
        $disputeFilePath = $request->file('dispute_files')?->store('invoice_signatures', 'public');
        if ($disputeFilePath) chmod(storage_path('app/public/' . $disputeFilePath), 0644);
        $approvedESignaturePath = $request->file('approved_e_signature')?->store('invoice_signatures', 'public');
        if ($approvedESignaturePath) chmod(storage_path('app/public/' . $approvedESignaturePath), 0644);

        $invoiceDate = Carbon::parse($request->invoice_date);
        $dueDate = $this->calculateDueDate($invoiceDate, $request->term, $request->other_term);

        // Decode material_list
        $materialList = [];
        if ($request->filled('material_list')) {
            $decoded = json_decode($request->material_list, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $materialList = $decoded;
            } else {
                \Log::warning('Invalid material_list JSON: ' . json_last_error_msg() . ' | Raw: ' . $request->material_list);
                $materialList = [];
            }
        }

        $invoice = InvoiceProcess::create([
            'invoice_path' => $invoicePath,
            'received_via' => $receivedViaPath,
            'docket_upload' => $docketUploadPath,
            'diary_upload' => $diaryUploadPath,
            'purchase_order_upload' => $purchaseOrderPath,
            'date_entered' => Carbon::parse($request->date_entered)->format('Y-m-d'),
            'entered_by' => $request->entered_by,
            'invoice_date' => Carbon::parse($request->invoice_date)->format('Y-m-d'),
            'supplier_name' => $request->supplier_name,
            'invoice_number' => $request->invoice_number,
            'invoice_value' => $request->invoice_value,
            'invoice_ex_gst' => $request->invoice_ex_gst,
            'term' => $request->term,
            'due_date' => $dueDate,
            'other_term' => $request->term == 8 ? $request->other_term : null,
            'assigned_to' => $request->assigned_to,
            'notes' => $request->notes,
            'work_purchase_no' => $request->work_purchase_no,
            'created_by' => $user->id,
        ]);

        // Store expanded data in invoice_data_categories
        if (!empty($materialList)) {
            foreach ($materialList as $item) {
                // Map JS keys to table fields
                // JS: {category: 'type value?', item: category_id, value: price, code_to: code_id, job_code: job_code string, tax_rate: ? (map to type?)}
                // Assume: Fetch code_name/code_type from DB if code_to is ID; tax_rate to type if needed.
                // For simplicity: Direct map; add queries if name/type need lookup.

                $codeName = null;
                $codeType = null;
                $projectId = null;  // Derive from job_code if needed (e.g., query job_codes table)
                $jobId = null;  // Extract ID from job_code if it's a string like 'JOB-123'

                // Optional: Fetch code details (assuming Code model/table exists)
                if (!empty($item['code_to'])) {
                    // Example: $code = Code::find($item['code_to']); // Adjust model/table
                    // $codeName = $code?->code ?? null;
                    // $codeType = $code?->type ?? null;
                }

                // Optional: Parse job_code for ID/project (e.g., if job_code = 'PROJ1-JOB123')
                if (!empty($item['job_code'])) {
                    // Example: Parse or query: $job = JobCode::where('job_code', $item['job_code'])->first();
                    // $projectId = $job?->project_id;
                    // $jobId = $job?->job_id;
                }

                // Map tax_rate to type if not using category (adjust logic as per your schema)
                $typeValue = $item['category'] ?? $item['tax_rate'] ?? 1;  // tinyint: e.g., 1=GST on, 2=GST free

                InvoiceDataCategories::create([
                    'invoice_id' => $invoice->id,
                    'category_id' => $item['item'] ?? null,
                    'price' => $item['value'] ?? 0,
                    'type' => $typeValue,
                    'code_id' => $item['code_to'] ?? null,
                    'code_name' => $codeName,
                    'code_type' => $codeType,
                    'project_id' => $projectId,
                    'job_id' => $item['job_code'] ?? null,
                    'job_code' => $item['job_code'] ?? null,
                    'tax_rate' => $item['tax_rate'] ?? null,
                ]);
            }
        }

        return redirect()->route('account.admin.invoice.upload.list')->with('success', 'Invoice submitted successfully!');
    }

    private function storeAndPermission(Request $request, string $fieldName, string $folderPath)
    {
        if ($request->hasFile($fieldName)) {
            $file = $request->file($fieldName);
            $filename = time() . '_' . $file->getClientOriginalName();
            $storedPath = $file->storeAs($folderPath, $filename, 'public');
            $fullFilePath = storage_path('app/public/' . $storedPath);
            if (file_exists($fullFilePath)) {
                if (!chmod($fullFilePath, 0755)) {
                    chmod($fullFilePath, 0644);
                }
            }
            return $storedPath;
        }
        return null;
    }

    public function UploadInvoice($request)
    {
        if ($request->step_mode == 'edit') {
            $this->validate($request, [
                'upload_invoice' => 'nullable|mimes:png,jpg,jpeg,pdf',
            ]);
        } elseif (!empty($request->invoice_url)) {
            $this->validate($request, [
                'upload_invoice' => 'nullable|mimes:png,jpg,jpeg,pdf',
            ]);
        } else {
            $this->validate($request, [
                'upload_invoice' => 'required|mimes:png,jpg,jpeg,pdf',
            ]);
        }
        $user_id = Auth::user()->id;
        $invoice_path = null;
        if ($request->hasFile('upload_invoice')) {
            $fileName = time() . '_' . $request->upload_invoice->getClientOriginalName();
            $storagePath = 'public/invoice/' . $user_id . '/entering_process';
            $directoryFullPath = storage_path('app/' . $storagePath);
            if (!file_exists($directoryFullPath)) {
                mkdir($directoryFullPath, 0755, true);
            } else {
                chmod($directoryFullPath, 0755);
            }
            $path = $request->file('upload_invoice')->store($storagePath);
            $invoice_path = basename($path);
            $fullPath = storage_path('app/' . $path);
            if (file_exists($fullPath)) {
                chmod($fullPath, 0755);
            }
        }
        if (isset($request->invoice_id) && !empty($request->invoice_id) && $request->invoice_id > 0) {
            $invoice_process = InvoiceProcess::find($request->invoice_id);
            $data = [
                'invoice_path' => $invoice_path ?? $invoice_process->invoice_path,
                'step' => $invoice_process->step,
            ];
            $invoice_process->update($data);
            $existingPath = storage_path('app/public/invoice/' . $invoice_process->created_by . '/entering_process/' . $invoice_process->invoice_path);
            if (file_exists($existingPath)) {
                chmod($existingPath, 0755);
            }
            $fileName = 'invoice/' . $invoice_process->created_by . '/entering_process/' . $invoice_process->invoice_path;
            $invoice_process->invoice_path = Storage::url($fileName);
        } else {
            $data = [
                'invoice_path' => $invoice_path,
                'step' => $request->form_step,
                'created_by' => $user_id,
            ];
            $invoice_process = InvoiceProcess::create($data);
            $fileName = 'invoice/' . $invoice_process->created_by . '/entering_process/' . $invoice_process->invoice_path;
            $invoice_process->invoice_path = Storage::url($fileName);
        }
        return [
            'success' => true,
            'message' => 'Invoice process successfully.',
            'form_step' => 1,
            'invoice' => $invoice_process,
        ];
    }

    public function getLatestValue($id)
    {
        $invoice = InvoiceProcess::find($id);
        return response()->json([
            'invoice_value' => $invoice ? number_format($invoice->invoice_value, 2, '.', '') : 0.00,
            'approved_value' => $invoice ? number_format($invoice->approved_value, 2, '.', '') : 0.00
        ]);
    }

    public function SaveEnteringProcess($request)
    {
        $invoiceId = $request->invoice_id ?? null;
        $this->validate($request, [
            'date_entered'        =>  'required|date',
            'entered_by'          =>  'required',
            'received_via'        =>  'nullable',
            'invoice_date'        =>  'required|date',
            'supplier_name'       =>  'required',
            'invoice_number'      =>  [
                'required',
                Rule::unique('invoice_process', 'invoice_number')->ignore($invoiceId),
            ],
            'invoice_value'       =>  'required',
            'invoice_ex_gst'      =>  'required',
            'term'                =>  'required',
            'assigned_to'         =>  'required|exists:users,id',
        ]);

        if (isset($request->invoice_id) && !empty($request->invoice_id)) {
            $invoice_process = InvoiceProcess::find($request->invoice_id);
            $approvedStatuses = ['approved', 'disputed'];
            $other_term = $request->term == 8 ? $request->other_term : '';
            $step = 2;
            if (
                isset($invoice_process->approved_status) &&
                in_array($invoice_process->approved_status, $approvedStatuses) &&
                $request->step_mode === 'edit'
            ) {
                $step = 3;
            }
            $data = [
                'date_entered'          => Carbon::parse($request->date_entered)->format('Y-m-d'),
                'entered_by'            => $request->entered_by,
                'received_via'          => $request->received_via,
                'invoice_date'          => Carbon::parse($request->invoice_date)->format('Y-m-d'),
                'supplier_name'         => $request->supplier_name,
                'invoice_number'        => $request->invoice_number,
                'invoice_value'         => $request->invoice_value,
                'invoice_ex_gst'        => $request->invoice_ex_gst,
                'term'                  => $request->term,
                'other_term'            => $other_term,
                'assigned_to'           => $request->assigned_to,
                'total_invoice_amount'  => isset($request->total_invoice_amount) && $request->total_invoice_amount ? $request->total_invoice_amount : $invoice_process->total_invoice_amount,
                'step'                  => $step
            ];
            $invoice_process->update($data);
            $fileName = 'invoice/' . $invoice_process->created_by . '/entering_process' . '/' . $invoice_process->invoice_path;
            $invoice_process->invoice_path = Storage::url($fileName);
            if (isset($request->invoice) && !empty($request->invoice)) {
                $categoryData = $request->invoice;
                if (is_array($categoryData) && count($categoryData)) {
                    $count = InvoiceDataCategories::where('invoice_id', $invoice_process->id)->count();
                    if ($count > 0) {
                        InvoiceDataCategories::where('invoice_id', $invoice_process->id)->delete();
                    }
                    foreach ($categoryData as $row) {
                        $categoryEntry = [
                            'invoice_id'   => $invoice_process->id,
                            'category_id'  => $row['item'],
                            'price'        => $row['value'],
                            'type'         => $row['category'],
                        ];
                        InvoiceDataCategories::create($categoryEntry);
                    }
                }
            }
            $response = [
                'success' => true,
                'message' => 'Invoice process successfully.',
                'form_step' => $step,
                'invoice' => $invoice_process
            ];
            if ($request->step_mode === 'add' || $request->is_submit == 1) {
                return $response;
            }
        }
    }

    public function SaveApprovalData($request)
    {
        $invoice_process = null;
        if (!empty($request->invoice_id)) {
            $invoice_process = InvoiceProcess::find($request->invoice_id);
        }
        if ($invoice_process) {
            if ($invoice_process->due_value > 0) {
                $data = [];
                if (!empty($request->new_claim_value)) {
                    $data['new_claim_value'] = $request->new_claim_value;
                }
                if (!empty($request->new_approved_amount)) {
                    $data['new_approved_amount'] = $request->new_approved_amount;
                }
                if (!empty($data)) {
                    $invoice_process->update($data);
                }
                return [
                    'success' => true,
                    'message' => 'Invoice process updated successfully.',
                    'form_step' => 2,
                    'invoice' => $invoice_process,
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Due value must be greater than 0 to update claim values.',
                ];
            }
        }
        return [
            'success' => false,
            'message' => 'Invalid invoice ID.',
        ];
    }

    public function SaveInvoiceApproval($request)
    {
        if (isset($request->invoice_id) && !empty($request->invoice_id)) {
            $invoice_process            = InvoiceProcess::find($request->invoice_id);
            if (isset($request->docket_ids) && !empty($request->docket_ids)) {
                $dockets                     = $request->docket_ids;
                $dockets                     = explode(",", $dockets);
                $docket_count                = InvoiceDockets::where('invoice_id', $invoice_process->id)->count();
                if ($docket_count > 0) {
                    InvoiceDockets::where('invoice_id', $invoice_process->id)->delete();
                    if (is_array($dockets)) {
                        foreach ($dockets as $docket) {
                            InvoiceDockets::create(['invoice_id' => $invoice_process->id, 'docket_id' => $docket, 'is_invoice' => 1]);
                        }
                    }
                } else {
                    if (is_array($dockets)) {
                        foreach ($dockets as $docket) {
                            InvoiceDockets::create(['invoice_id' => $invoice_process->id, 'docket_id' => $docket, 'is_invoice' => 1]);
                        }
                    }
                }
            }
            if (isset($request->diary_ids) && !empty($request->diary_ids)) {
                $diaries                     = $request->diary_ids;
                $diaries                     = explode(",", $diaries);
                $diary_count                 = InvoiceDiaries::where('invoice_id', $invoice_process->id)->count();
                if ($diary_count > 0) {
                    InvoiceDiaries::where('invoice_id', $invoice_process->id)->delete();
                    if (is_array($diaries)) {
                        foreach ($diaries as $diary) {
                            InvoiceDiaries::create(['invoice_id' => $invoice_process->id, 'diary_id' => $diary]);
                        }
                    }
                } else {
                    if (is_array($diaries)) {
                        foreach ($diaries as $diary) {
                            InvoiceDiaries::create(['invoice_id' => $invoice_process->id, 'diary_id' => $diary]);
                        }
                    }
                }
            }
            if (isset($request->invoice) && !empty($request->invoice)) {

                $categoryData       = $request->invoice;
                $code_list          = getCodeToList();
                $collection         = collect($code_list);

                $codes              = getJobNumberActiveProject();
                $job_codes          = collect($codes)->unique('job_id')->values()->all();
                $job_codes          = collect($job_codes);
                if (is_array($categoryData) && count($categoryData)) {
                    $count = InvoiceDataCategories::where('invoice_id', $invoice_process->id)->count();
                    if ($count > 0) {
                        InvoiceDataCategories::where('invoice_id', $invoice_process->id)->delete();
                    }
                    foreach ($categoryData as $key => $row) {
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
                        $data               = ['invoice_id' => $invoice_process->id, 'category_id' => $row['item'], 'price' => $row['value'], 'type' => $row['category'], 'code_id' => $code_id, 'code_name' => $code, 'code_type' => $type, 'project_id' => $project_id, 'job_id' => $job_id, 'job_code' => $job_code];
                        InvoiceDataCategories::create($data);
                    }
                    if ($request->status == '1') {
                        $message = 'The invoice approved successfully';
                        $status = 3;
                    } else if ($request->status == '2') {
                        $message = 'The invoice disputed successfully';
                        $status = 4;
                    } else if ($request->status == '3') {
                        $message = 'The Invoice credit pending successfully';
                        $status = 5;
                    } else if ($request->status == '4') {
                        $message = 'The Invoice void successfully';
                        $status = 6;
                    }
                    $invoice_process->update(['step' => 3, 'status' => $status, 'invoice_status' => $request->status, 'updated_by' => Auth::user()->id]);
                    $response = ['success' => true, 'message' => $message, 'form_step' => 3, 'invoice' => $invoice_process];
                    return $response;
                }
            }
        }
    }

    public function EditEnteringProcess($id)
    {
        $userId = Auth::user()->id;
        $invoice_process = InvoiceProcess::with('supplier')
            ->where(function ($query) use ($userId) {
                $query->where('created_by', $userId)
                    ->orWhere('assigned_to', $userId);
            })->find($id);

                    

        if ($invoice_process) {
            
            $invoice_category = InvoiceDataCategories::where('invoice_id', $id)->get()->toArray();
            $step_mode = 'edit';
            $user_id = Auth::user()->id;
            $upload_path = url(asset('storage/invoice/' . $user_id . '/entering_process'));
            $invoice = $invoice_process;
            $suppliers = Supplier::get();
            $projects = Projects::get();
            $users = User::join('projects', 'users.id', '=', 'projects.project_manager')->whereIn('projects.id', $projects->pluck('id'))->get(['users.name', 'users.id']);
            $project_managers = getFieldUser([4, 7, 8]);
            $accounts = getFieldUser([10, 3]);
            $payment_terms = $this->getPaymentTerms();
            $responseData = [];
            if ($payment_terms) {
                foreach ($payment_terms as $key => $term) {
                    if (is_numeric($term->value)) {
                        $value = $term->value . ' Days';
                    } else {
                        $value = $term->value;
                    }
                    $responseData[] = ['id' => $term->id, 'value' => $value];
                }
                $responseData[] = ['id' => 8, 'value' => 'Other'];
                $terms = $responseData;
            }
            $categories = getCategoryData();
            $code_list = getCodeToList();
            $codes = getJobNumberActiveProject();
            $job_codes = collect($codes)->unique('job_id')->values()->all();
            $uploadedDocs = json_decode($invoice->upload_relevant_documents, true);
            return view('account_admin.invoice.edit', compact('step_mode', 'suppliers', 'accounts', 'terms', 'project_managers', 'invoice', 'upload_path', 'categories', 'code_list', 'job_codes', 'invoice_category', 'projects', 'uploadedDocs'));
        } else {
            abort(401, "Entering process not found");
        }
    }


    public function updateInvoice(Request $request, $id)
    {
        $invoice = InvoiceProcess::findOrFail($id);
        $user = Auth::user();
        $request->validate([
            'received_via'           => 'nullable|file|max:20480',
            'docket_upload'          => 'nullable|file|mimes:png,jpg,jpeg,pdf|max:20480',
            'diary_upload'           => 'nullable|file|mimes:png,jpg,jpeg,pdf|max:20480',
            'purchase_order_upload'  => 'nullable|file|mimes:png,jpg,jpeg,pdf|max:20480',
            'invoice_e_signature'    => 'nullable|file|mimes:png,jpg,jpeg,pdf|max:20480',
            'dispute_files'          => 'nullable|file|mimes:png,jpg,jpeg,pdf|max:20480',
            'approved_e_signature'   => 'nullable|file|mimes:png,jpg,jpeg,pdf|max:20480',
            'date_entered'           => 'nullable|date',
            'entered_by'             => 'nullable|string',
            'dispute_payment_type'   => 'nullable|string|in:approved_for_payment,approved_for_part_payment,approved_for_void',
            'approved_value'         => 'nullable|numeric',
            'due_value'              => 'nullable|numeric',
            'payment_note'           => 'nullable|string',
            'new_claim_value'        => 'nullable|numeric',
            'material_list'          => 'nullable|json',
        ]);

        $data = $request->all();
        if ($request->hasFile('upload_invoice')) {
            $data['invoice_path'] = $this->storeAndPermission($request, 'upload_invoice', "invoice/{$user->id}/entering_process");
        }
        if ($request->hasFile('received_via')) {
            $data['received_via'] = $this->storeAndPermission($request, 'received_via', "invoice/{$user->id}/received_via");
        }
        if ($request->hasFile('docket_upload')) {
            $data['docket_upload'] = $this->storeAndPermission($request, 'docket_upload', "invoice/{$user->id}/dockets");
        }
        if ($request->hasFile('diary_upload')) {
            $data['diary_upload'] = $this->storeAndPermission($request, 'diary_upload', "invoice/{$user->id}/diaries");
        }
        if ($request->hasFile('purchase_order_upload')) {
            $data['purchase_order_upload'] = $this->storeAndPermission($request, 'purchase_order_upload', "invoice/{$user->id}/purchase_orders");
        }
        if ($request->hasFile('invoice_e_signature')) {
            $data['invoice_e_signature'] = $request->file('invoice_e_signature')->store('invoice_signatures', 'public');
        }
        if ($request->hasFile('dispute_files')) {
            $data['dispute_files'] = $request->file('dispute_files')->store('invoice_signatures', 'public');
        }
        if ($request->hasFile('approved_e_signature')) {
            $data['approved_e_signature'] = $request->file('approved_e_signature')->store('invoice_signatures', 'public');
        }


        $materialList = [];
        if ($request->filled('material_list')) {
            $decoded = json_decode($request->material_list, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $materialList = $decoded;
            } else {
                \Log::warning('Invalid material_list JSON: ' . json_last_error_msg() . ' | Raw: ' . $request->material_list);
                $materialList = [];
            }
        }

        $approved_value = $request->dispute_payment_type === 'approved_for_void' ? 0 : $request->approved_value;
        $due_value = $request->dispute_payment_type === 'approved_for_void' ? 0 : $request->due_value;
        $status = $invoice->status;
        if (isset($invoice->approved_status) && $invoice->approved_status === 'disputed' && (($request->has('credit_input') && $request->input('credit_input') !== null) || ($invoice->credit_value > 0))) {
            $status = 0;
            if ($request->has('credit_input') && $request->input('credit_input') !== null) {
                $due_value = $due_value - $request->input('credit_input');
            }
        }
        if ($request->has('status')) {
            if ($request->status == 1) {
                $status = 4;
            } else {
                $status = $data['status'];
            }
        }
        $invoice->update([
            'invoice_path'           => $data['invoice_path'] ?? $invoice->invoice_path,
            'received_via'           => $data['received_via'] ?? $invoice->received_via,
            'docket_upload'          => $data['docket_upload'] ?? $invoice->docket_upload,
            'diary_upload'           => $data['diary_upload'] ?? $invoice->diary_upload,
            'purchase_order_upload'  => $data['purchase_order_upload'] ?? $invoice->purchase_order_upload,
            'invoice_e_signature'    => $data['invoice_e_signature'] ?? $invoice->invoice_e_signature,
            'dispute_files'          => $data['dispute_files'] ?? $invoice->dispute_files,
            'approved_e_signature'   => $data['approved_e_signature'] ?? $invoice->approved_e_signature,
            'date_entered'           => isset($data['date_entered'])
                ? Carbon::parse($data['date_entered'])
                : Carbon::parse($invoice->date_entered),
            'entered_by'             => $data['entered_by'] ?? $invoice->entered_by,
            'credit_value'          => $request->has('credit_input') ? $request->credit_input : $invoice->credit_input,
            'status'                => $status,
            'paid_date'             => ($status == 4) ? date('Y-m-d') : null,
            'comment'               => $request->has('comment') ? $request->comment : $invoice->comment,
            'approved_value'         => $approved_value,
            'due_value'              => $due_value,
            'payment_note'           => $data['payment_note'] ?? null,
            'new_claim_value'        => $request->has('new_caim_value_approved') ? $request->new_claim_value : null,
            'updated_by'             => $user->id,
        ]);


        InvoiceDataCategories::where('invoice_id', $id)->delete();
        if (!empty($materialList)) {
            foreach ($materialList as $item) {
                // Map as in store (adjust for your schema/JS keys)
                $typeValue = $item['category'] ?? $item['tax_rate'] ?? 1;  // e.g., tinyint for GST type

                // Optional: Fetch code/job details (uncomment if needed)
                // if (!empty($item['code_to'])) { $code = Code::find($item['code_to']); /* set code_name, code_type */ }
                // if (!empty($item['job_code'])) { $job = JobCode::where('job_code', $item['job_code'])->first(); /* set project_id, job_id */ }

                InvoiceDataCategories::create([
                    'invoice_id'   => $id,
                    'category_id'  => $item['item'] ?? null,
                    'price'        => $item['value'] ?? 0,
                    'type'         => $typeValue,
                    'code_id'      => $item['code_to'] ?? null,
                    'code_name'    => null,  // From lookup
                    'code_type'    => null,  // From lookup
                    'project_id'   => null,  // From lookup
                    'job_id'       => null,  // From lookup
                    'job_code'     => $item['job_code'] ?? null,
                    'tax_rate'     => $item['tax_rate'] ?? null,
                ]);
            }
        }
        return redirect()->route('account.admin.invoice.upload.list')->with('success', 'Invoice updated successfully!');
    }



    public function getInvoiceModelList(Request $request)
    {
        $type = $request->type;
        if ($type == 'docket') {
            $dockets = Dockets::with('supplier_name')->get();
            if (!empty($request->ids)) {
                $docket_ids = explode(",", $request->ids);
            } else {
                $docket_ids = [];
            }
            $html    = '<table class="table">';
            $html   .= '<thead>
                            <tr>
                                <th>Docket Date</th>
                                <th>Supplier</th>
                                <th>Job Code</th>
                                <th>Sub Contractor</th>
                                <th>Action</th>
                            </tr>
                        </thead>';
            $html   .= '<tbody>';
            if ($dockets) {
                foreach ($dockets as $key => $docket) {
                    $date           = \Carbon\Carbon::parse($docket->docket_date)->format('d-m-Y');
                    $supplier       =  $docket->supplier_name->name;
                    $job_codes      =  getJobNumbers();
                    $foundItem      =  collect($job_codes)->firstWhere('value', $docket->job_code);
                    $code           =  $foundItem->label ?? '';
                    $sub_contractor =  SubContractorBusinessName($docket->sub_contractor);
                    $checked        = '';
                    if (in_array($docket->id, $docket_ids)) {
                        $checked = 'checked';
                    }
                    $html .= '<tr>
                                <td>' . $date . '</td>
                                <td>' . $supplier . '</td>
                                <td>' . $code . '</td>
                                <td>' . $sub_contractor . '</td>
                                <td><input type="checkbox" name="add_to_invoice[]" id="add_to_invoice_' . $docket->id . '" class="add_to_invoice" value="' . $docket->id . '" ' . $checked . ' /> <label class="invoice_check" for="add_to_invoice_' . $docket->id . '">Add to invoice</label></td>
                            </tr>';
                }
                return json_encode(['success' => true, 'html' => $html]);
            } else {
                $html .= '<tr><td class="colspan">No record found</td></tr>';
            }
            $html    .= '</tbody>';
            $html    .= '</table>';
            return json_encode(['success' => false, 'html' => $html]);
        }
        if ($type == 'diary') {
            $diaries   = DiaryStatus::get();
            if (!empty($request->ids)) {
                $diary_ids = explode(",", $request->ids);
            } else {
                $diary_ids = [];
            }
            $html    = '<table class="table">';
            $html   .= '<thead>
                            <tr>
                                <th>Diary ID</th>
                                <th>Diary Date</th>
                                <th>Submitted By</th>
                                <th>Action</th>
                            </tr>
                        </thead>';
            $html   .= '<tbody>';
            if ($diaries) {
                foreach ($diaries as $key => $diary) {
                    $date           =   \Carbon\Carbon::parse($diary->diary_date)->format('d-m-Y');
                    $diary_id       =   $diary->diary_id;
                    $submitted_by   =   getUserName($diary->submitted_by);
                    $checked        = '';
                    if (in_array($diary_id, $diary_ids)) {
                        $checked = 'checked';
                    }
                    $html .= '<tr>
                                <td>' . $diary_id . '</td>
                                <td>' . $date . '</td>
                                <td>' . $submitted_by . '</td>
                                <td><input type="checkbox" name="diary_add_to_invoice[]" id="diary_add_to_invoice_' . $diary_id . '" class="diary_add_to_invoice" value="' . $diary_id . '" ' . $checked . ' /> <label class="invoice_check" for="diary_add_to_invoice_' . $diary_id . '">Add to invoice</label></td>
                             </tr>';
                }
                return json_encode(['success' => true, 'html' => $html]);
            } else {
                $html .= '<tr><td class="colspan">No record found</td></tr>';
            }
            $html    .= '</tbody>';
            $html    .= '</table>';
            return json_encode(['success' => false, 'html' => $html]);
        }
        if ($type == 'purchase_order') {
            $diaries   = DiaryStatus::get();
            if (!empty($request->ids)) {
                $diary_ids = explode(",", $request->ids);
            } else {
                $diary_ids = [];
            }
            $html    = '<table class="table">';
            $html   .= '<thead>
                            <tr>
                                <th>Diary ID</th>
                                <th>Diary Date</th>
                                <th>Submitted By</th>
                                <th>Action</th>
                            </tr>
                        </thead>';
            $html   .= '<tbody>';
            if ($diaries) {
                foreach ($diaries as $key => $diary) {
                    $date           =   \Carbon\Carbon::parse($diary->diary_date)->format('d-m-Y');
                    $diary_id       =   $diary->diary_id;
                    $submitted_by   =   getUserName($diary->submitted_by);
                    $checked        = '';
                    if (in_array($diary_id, $diary_ids)) {
                        $checked = 'checked';
                    }
                    $html .= '<tr>
                                <td>' . $diary_id . '</td>
                                <td>' . $date . '</td>
                                <td>' . $submitted_by . '</td>
                                <td><input type="checkbox" name="diary_add_to_invoice[]" id="diary_add_to_invoice_' . $diary_id . '" class="diary_add_to_invoice" value="' . $diary_id . '" ' . $checked . ' /> <label class="invoice_check" for="diary_add_to_invoice_' . $diary_id . '">Add to invoice</label></td>
                             </tr>';
                }
                return json_encode(['success' => true, 'html' => $html]);
            } else {
                $html .= '<tr><td class="colspan">No record found</td></tr>';
            }
            $html    .= '</tbody>';
            $html    .= '</table>';
            return json_encode(['success' => false, 'html' => $html]);
        }
    }





    private function calculateDueDate($invoiceDate, $term, $otherTerm = null)
    {
        $date = Carbon::parse($invoiceDate);

        switch ($term) {
            case 5: // 8 EOM
                // Move to end of each month 8 times
                for ($i = 0; $i < 8; $i++) {
                    $date->endOfMonth()->addMonth();
                }
                $date->subDay(); // Back to true end of the last month
                break;

            case 6: // 14 Days
                $date->addDays(14);
                break;

            case 7: // 28 Days
                $date->addDays(28);
                break;

            case 10: // 30 Days
                $date->addDays(30);
                break;

            case 11: // 7 Days
                $date->addDays(7);
                break;

            case 18: // 30 Days EOM
                $date->endOfMonth()->addDays(30);
                break;

            case 28: // 10 Days
                $date->addDays(10);
                break;

            case 8: // Other (custom)
                if (is_numeric($otherTerm) && $otherTerm > 0) {
                    $date->addDays($otherTerm);
                }
                break;
        }

        return $date->format('Y-m-d');
    }
}
