<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\{SupplierCategories, Assets, SubContractors, ProjectDirectDebits, ProjectDirectDebitDataCategories, ProjectSpendMoney, ProjectDirectDebitDocuments, Receipts, ProjectClaimsInvoices, InvoiceProcess, ProjectReceiveMoney, InvoiceDataCategories, Supplier, Projects, User, Timesheets, ProjectRegions};
use App\Http\Traits\{ProjectTrait, TimesheetTrait};
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\InvoiceSummaryExport;
use App\Exports\InvoiceListingExport;
use App\Exports\TimesheetExport;
use App\Exports\ReceiptExport;
use App\Exports\DirectDebitExport;
use Carbon\Carbon;

class CashFlowController extends Controller
{
    use ProjectTrait;
    use TimesheetTrait;

    public function DirectDebitAdd()
    {
        // $suppliers          =   SupplierCategories::get()->map->only('name', 'id');
        $suppliers          =   Supplier::get()->map->only('supplier_name', 'id');
        $recurring_type     =   [
            ['id' => 1, 'name' => 'Weekly'],
            ['id' => 2, 'name' => 'Fortnightly'],
            ['id' => 3, 'name' => 'Monthly'],
            ['id' => 4, 'name' => 'Quarterly'],
            ['id' => 5, 'name' => 'Annually'],
        ];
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
            $responseData[]     = ['id' => 8, 'value' => 'Other'];
            $terms              = $responseData;
        }
        $categories             = getCategoryData();
        $code_list              = getCodeToList();
        $codes                  = getJobNumberActiveProject();
        $job_codes              = collect($codes)->unique('job_id')->values()->all();
        return view('admin.cash_flow.direct_debit.create', compact('suppliers', 'recurring_type', 'categories', 'terms', 'code_list', 'job_codes'));
    }

    public function DirectDebitEdit($id)
    {
        $direct_debit = ProjectDirectDebits::find($id);
        if ($direct_debit) {
            // $suppliers          =   SupplierCategories::get()->map->only('name', 'id');
            $suppliers          =   Supplier::get()->map->only('supplier_name', 'id');
            $recurring_type     =   [
                ['id' => 1, 'name' => 'Weekly'],
                ['id' => 2, 'name' => 'Fortnightly'],
                ['id' => 3, 'name' => 'Monthly'],
                ['id' => 4, 'name' => 'Quarterly'],
                ['id' => 5, 'name' => 'Annually'],
            ];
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
                $responseData[]     = ['id' => 8, 'value' => 'Other'];
                $terms              = $responseData;
            }
            $categories             = getCategoryData();
            $code_list              = getCodeToList();
            $codes                  = getJobNumberActiveProject();
            $job_codes              = collect($codes)->unique('job_id')->values()->all();
            return view('admin.cash_flow.direct_debit.edit', compact('suppliers', 'recurring_type', 'categories', 'terms', 'code_list', 'job_codes', 'direct_debit'));
        } else {
            abort('404');
        }
    }

    public function DirectDebitView($id)
    {
        $direct_debit = ProjectDirectDebits::find($id);
        if ($direct_debit) {
            $suppliers          =   Supplier::get()->map->only('supplier_name', 'id');
            $recurring_type     =   [
                ['id' => 1, 'name' => 'Weekly'],
                ['id' => 2, 'name' => 'Fortnightly'],
                ['id' => 3, 'name' => 'Monthly'],
                ['id' => 4, 'name' => 'Quarterly'],
                ['id' => 5, 'name' => 'Annually'],
            ];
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
                $responseData[]     = ['id' => 8, 'value' => 'Other'];
                $terms              = $responseData;
            }
            $categories             = getCategoryData();
            $code_list              = getCodeToList();
            $codes                  = getJobNumberActiveProject();
            $job_codes              = collect($codes)->unique('job_id')->values()->all();
            return view('admin.cash_flow.direct_debit.view', compact('suppliers', 'recurring_type', 'categories', 'terms', 'code_list', 'job_codes', 'direct_debit'));
        } else {
            abort('404');
        }
    }

    public function getItemById(Request $request)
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
                return json_encode(['status' => 'success', 'html' => $html]);
            }
        }
    }

public function DirectDebitStore(Request $request)
{
    /**
     * ✅ Normalize dates FIRST (handles d-m-Y and d/m/Y)
     */
    try {
        $paymentDate = str_replace('/', '-', $request->payment_date);
        $endDate     = str_replace('/', '-', $request->end_date);

        $paymentDate = Carbon::createFromFormat('d-m-Y', $paymentDate)->format('Y-m-d');
        $endDate     = Carbon::createFromFormat('d-m-Y', $endDate)->format('Y-m-d');
    } catch (\Exception $e) {
        return back()
            ->withErrors(['date' => 'Invalid date format. Please use DD-MM-YYYY'])
            ->withInput();
    }

    /**
     * ✅ Validate AFTER date normalization
     */
    $this->validate($request, [
        'supplier'        => 'required|exists:supplier,id',
        'payment_date'    => 'required',
        'end_date'        => 'required',
        'value'           => 'required|numeric',
        'value_ex_gst'    => 'required|numeric',
        'recurring_type'  => 'required|in:1,2,3,4,5',
        'support_document'=> 'nullable|mimes:png,jpg,jpeg,doc,docx,pdf',
    ]);

    /**
     * ✅ Create Direct Debit
     */
    $direct_debit = ProjectDirectDebits::create([
        'supplier'       => $request->supplier,
        'detail'         => $request->detail ?? '',
        'payment_date'   => $paymentDate,
        'end_date'       => $endDate,
        'recurring_type' => $request->recurring_type,
        'value'          => $request->value,
        'value_ex_gst'   => $request->value_ex_gst,
        'notes'          => $request->notes ?? '',
        'created_by'     => Auth::id(),
    ]);

    /**
     * ✅ Supporting document upload
     */
    if ($request->hasFile('support_document')) {
        $extension = $request->support_document->getClientOriginalExtension();

        $typeMap = [
            'jpg'  => 1,
            'jpeg' => 1,
            'png'  => 2,
            'doc'  => 3,
            'docx' => 3,
            'pdf'  => 4,
        ];

        $type = $typeMap[$extension] ?? null;

        $path = $request->file('support_document')
                        ->store('public/cashflow/direct_debit');

        ProjectDirectDebitDocuments::where('debit_id', $direct_debit->id)->delete();

        ProjectDirectDebitDocuments::create([
            'debit_id'       => $direct_debit->id,
            'name'           => time().'_'.$request->support_document->getClientOriginalName(),
            'file_path'      => basename($path),
            'file_extension' => $extension,
            'type'           => $type,
        ]);
    }

    /**
     * ✅ Debit category data
     */
    if (!empty($request->debit)) {
        $code_list = collect(getCodeToList());
        $job_codes = collect(getJobNumberActiveProject())
                        ->unique('job_id')
                        ->values();

        ProjectDirectDebitDataCategories::where('debit_id', $direct_debit->id)->delete();

        $total_amount = 0;

        foreach ($request->debit as $row) {
            if (!isset($row['value'], $row['item'], $row['category'], $row['code_to'], $row['job_code'])) {
                continue;
            }

            $total_amount += (float) $row['value'];

            $code = $code_list->where('id', $row['code_to'])->first();
            $job  = $job_codes->where('job_id', $row['job_code'])->first();

            if (!$code || !$job) {
                continue;
            }

            ProjectDirectDebitDataCategories::create([
                'debit_id'    => $direct_debit->id,
                'category_id' => $row['item'],
                'price'       => $row['value'],
                'type'        => $row['category'],
                'code_id'     => $code['id'],
                'code_name'   => $code['code'],
                'code_type'   => $code['type'],
                'project_id'  => $job['project_id'],
                'job_id'      => $job['job_id'],
                'job_code'    => $job['job_code'],
            ]);
        }

        $direct_debit->update(['total_amount' => $total_amount]);
    }

    return redirect()
        ->route('admin.direct.debit.datatable.list')
        ->with('success', 'Direct Debit added successfully');
}

    public function DirectDebitUpdate(Request $request, $id)
    {
        $request['end_date'] = \Carbon\Carbon::parse($request->end_date)->format('Y-m-d');
        $this->validate($request, [
            'supplier'       => 'required|exists:supplier,id',
            'payment_date'      =>  'required|date',
            'end_date'          =>  'required|date',
            'value'             =>  'required',
            'value_ex_gst'      =>  'required',
            'recurring_type'    =>  'required|in:1,2,3,4,5',
            'support_document'  =>  'nullable:mimes:png,jpg,jpeg',
        ]);
        $user            =  Auth::user();
        $direct_debit    = ProjectDirectDebits::find($id);
        $direct_debit->supplier = $request->supplier;
        $direct_debit->detail = $request->detail ?? '';
        $direct_debit->payment_date = \Carbon\Carbon::parse($request->payment_date)->format('Y-m-d');
        $direct_debit->end_date  = \Carbon\Carbon::parse($request->end_date)->format('Y-m-d');
        $direct_debit->recurring_type = $request->recurring_type ?? '';
        $direct_debit->value   = $request->value ?? '';
        $direct_debit->notes   = $request->notes ?? '';
        $direct_debit->value_ex_gst = $request->value_ex_gst ?? '';
        $direct_debit->created_by  = $user->id;
        $direct_debit->save();
        if ($request->hasFile('support_document')) {
            $format     = ['png', 'jpeg', 'jpg', 'doc', 'docx', 'pdf'];
            $extension  = $request->support_document->getClientOriginalExtension();
            $type = '';
            if (in_array($extension, $format)) {
                if ($extension == 'jpg' || $extension == 'jpeg') {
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
            $fileName   = time() . '_' . $request->support_document->getClientOriginalName();
            $path       = $request->file('support_document')->store('public/cashflow/direct_debit');
            $file_path  = basename($path);
            $data       =  [
                'debit_id'          => $direct_debit->id,
                'name'              => $fileName,
                'file_path'         => $file_path ?? '',
                'file_extension'    => $extension,
                'type'              => $type
            ];
            $count        = ProjectDirectDebitDocuments::where('debit_id', $direct_debit->id)->count();
            if ($count > 0) {
                ProjectDirectDebitDocuments::where('debit_id', $direct_debit->id)->delete();
            }
            ProjectDirectDebitDocuments::create($data);
        }
        if (isset($request->debit) && !empty($request->debit)) {
            $categoryData       = $request->debit;
            $code_list          = getCodeToList();
            $collection         = collect($code_list);
            $codes              = getJobNumberActiveProject();
            $job_codes          = collect($codes)->unique('job_id')->values()->all();
            $job_codes          = collect($job_codes);
            if (is_array($categoryData) && count($categoryData)) {
                $count = ProjectDirectDebitDataCategories::where('debit_id', $direct_debit->id)->count();
                if ($count > 0) {
                    ProjectDirectDebitDataCategories::where('debit_id', $direct_debit->id)->delete();
                }
                $total_amount = 0;
                foreach ($categoryData as $key => $row) {
                    if (!isset($row['value'], $row['item'], $row['category'], $row['code_to'], $row['job_code'])) {
                        continue;
                    }
                    $total_amount += $row['value'];
                    $idToFind = $row['code_to'];
                    $item = $collection->where('id', $idToFind)->first();
                    if (!$item) {
                        continue;
                    }
                    $code = $item['code'];
                    $code_id = $item['id'];
                    $type = $item['type'];
                    $jobidToFind = $row['job_code'];
                    $job = $job_codes->where('job_id', $jobidToFind)->first();
                    if (!$job) {
                        continue;
                    }
                    $project_id = $job['project_id'];
                    $job_id = $job['job_id'];
                    $job_code = $job['job_code'];
                    $data = [
                        'debit_id'    => $direct_debit->id,
                        'category_id' => $row['item'],
                        'price'       => $row['value'],
                        'type'        => $row['category'],
                        'code_id'     => $code_id,
                        'code_name'   => $code,
                        'code_type'   => $type,
                        'project_id'  => $project_id,
                        'job_id'      => $job_id,
                        'job_code'    => $job_code,
                    ];
                    ProjectDirectDebitDataCategories::create($data);
                }
                $direct_debit->update(['total_amount' => $total_amount]);
            }
        }
        return redirect()->route('admin.direct.debit.list')->with('success', 'Direct Debit updated successfully');
    }

    public function DirectDebitDataTableList(Request $request)
    {
        $columns = array(
            0 => 'supplier',
            1 => 'payment_date',
            2 => 'recurring_type',
            3 => 'end_date',
            4 => 'total_amount',
            5 => 'action',
        );
        $limit            = $request->input('length');
        $start            = $request->input('start');
        $order            = 'id';
        $dir              = $request->input('order.0.dir');
        $count            = ProjectDirectDebits::with('supplier_name');
        $directDebit      = ProjectDirectDebits::with('supplier_name');
        $totalData              = $count->count();
        $totalFiltered          = $count->count();
        $directDebit            = $directDebit->offset($start)->limit($limit)->get();
        $data = array();
        if (!empty($directDebit)) {
            $i      = 0;
            $types  = [1 => 'Weekly', 2 => 'Fortnightly', 3 => 'Monthly', 4 => 'Quarterly', 5 => 'Annually'];
            foreach ($directDebit as $row) {
                $i++;
                $edit_url                          =  route('admin.direct.debit.edit', [$row->id]);
                $ac = "<a href='{$edit_url}' data-toggle='tooltip' data-placement='top' title='Edit Direct Debit'> <i class='fa-solid fa-pencil'></i></a>";
                $nestedData['supplier']            =  $row->supplier_name->supplier_name ?? '';
                $nestedData['payment_date']        =  \Carbon\Carbon::parse($row->payment_date)->format('d-m-Y');
                $nestedData['recurring_type']      =  $types[$row->recurring_type] ?? '';
                $nestedData['end_date']            =  \Carbon\Carbon::parse($row->end_date)->format('d-m-Y');
                $nestedData['total_amount']        =   $row->total_amount;
                $nestedData['action']              =  $ac;
                $data[]                            =   $nestedData;
            }
        }
        $json_data = array(
            "draw"            => intval($request->input('draw')),
            "recordsTotal"    => intval($totalData),
            "recordsFiltered" => intval($totalFiltered),
            "data"            => $data
        );
        return json_encode($json_data, true);
    }

    public function InvoiceList()
    {
        $invoices    = ProjectClaimsInvoices::with('project')->paginate(10);
        foreach ($invoices  as $row) {
            if ($row->status == 1) {
                $row->status                        = 'Pending';
            } else if ($row->status == 2) {
                $row->status                        = 'Approved';
            } else if ($row->status == 3) {
                $row->status                        = 'Processed';
            } else if ($row->status == 4) {
                $row->status                        = 'Paid';
            } else if ($row->status == 5) {
                $row->status                        = 'Overdue';
            } else if ($row->status == 6) {
                $row->status                        = 'Part-Paid';
            } else if ($row->status == 7) {
                $row->status                        = 'Pending';
            }
        }
        $total = isset($invoices) && $invoices ? $invoices->pluck('total')->sum() : 0;
        return view('admin.cash_flow.invoices.index', compact('invoices', 'total'));
    }

    public function InvoiceListing($id = null)
    {
        if ($id) {
            $invoices = InvoiceProcess::with('invoiceDataCategories')
                ->leftJoin('supplier', 'supplier.id', '=', 'invoice_process.supplier_name')
                ->select(
                    'invoice_process.*',
                    'supplier.id as supplier_id',
                    'supplier.supplier_name as name'
                )
                ->when($id, function ($query) use ($id) {
                    return $query->where('invoice_process.project_number', $id);
                })
                ->orderBy('invoice_process.created_at', 'DESC')
                ->paginate(20);
        } else {
            $invoices = InvoiceProcess::with('invoiceDataCategories')
                ->leftJoin('supplier', 'supplier.id', '=', 'invoice_process.supplier_name')
                ->select(
                    'invoice_process.*',
                    'supplier.id as supplier_id',
                    'supplier.supplier_name as name'
                )
                ->orderBy('invoice_process.created_at', 'DESC')
                ->paginate(20);
        }

        foreach ($invoices as $row) {
            if ($row->status == 0) {
                $row->status = 'Pending';
            } else if ($row->status == 1) {
                $row->status = 'Approved';
            } else if ($row->status == 2) {
                $row->status = 'Awaiting Credit';
            } else if ($row->status == 3) {
                $row->status = 'Void';
            } else if ($row->status == 4) {
                $row->status = 'Paid';
            }
        }

        $total = isset($invoices) && $invoices ? $invoices->pluck('invoice_value')->sum() : 0;

        $categories = collect(getCategoryData())->keyBy('id');

        $typeMap = [
            1 => 'Plant',
            2 => 'Material',
            3 => 'Sub Contractor',
        ];

        $codeTypeMap = [
            1 => 'Project',
            2 => 'Assets',
        ];

        return view(
            'admin.cash_flow.invoice_listing.index',
            compact('invoices', 'total', 'id', 'categories', 'typeMap', 'codeTypeMap')
        );
    }



    public function InvoiceView($id)
    {
        $userId                 = Auth::user()->id;
        $invoice_process        = InvoiceProcess::with('supplier')->find($id);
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
                        $value  = $term->value . ' Days';
                    } else {
                        $value  = $term->value;
                    }
                    $responseData[] = [
                        'id'    =>  $term->id,
                        'value' =>  $value
                    ];
                }
                $responseData[] = [
                    'id'    => 8,
                    'value' => 'Other'
                ];
                $terms          = $responseData;
            }
            $categories         = getCategoryData();
            $code_list          = getCodeToList();
            $codes              = getJobNumberActiveProject();
            $job_codes          = collect($codes)->unique('job_id')->values()->all();
            $uploadedDocs = json_decode($invoice->upload_relevant_documents, true);
            return view('admin.cash_flow.invoice_listing.view', compact('suppliers', 'accounts', 'terms', 'project_managers', 'invoice', 'upload_path', 'categories', 'code_list', 'job_codes', 'invoice_category', 'projects', 'userId', 'uploadedDocs'));
        } else {
            abort(401, "Entering process not found");
        }
    }

    public function RecipetList(Request $request, $id = null)
    {
        if ($id != null) {
            $receipts      = Receipts::with('field_user')->whereIn('receipts.status', [3])->where('receipts.project_id', $id)->orderBy('receipts.created_at', 'DESC')->get();
            $data = 1;
        } else {
            $receipts      = Receipts::with('field_user')->whereIn('receipts.status', [2, 3])->orderBy('receipts.created_at', 'DESC')->get();
            $data = 0;
        }
        $totalClaimedValue = isset($receipts) && $receipts ? $receipts->pluck('claimed_value')->sum() : 0;
        $totalValueExGst   = isset($receipts) && $receipts ? $receipts->pluck('value_ex_gst')->sum() : 0;
        return view('admin.cash_flow.receipt.index', compact('receipts', 'data', 'id', 'totalClaimedValue', 'totalValueExGst'));
    }

    public function DebitList()
    {
        $count          =  ProjectDirectDebits::count();
        $directDebits = ProjectDirectDebits::with('supplier_name')
                        ->orderBy('id', 'desc')
                        ->paginate(50);
                                   
        $valueIncGst = isset($directDebits) && $directDebits ? $directDebits->pluck('value')->sum() : 0;
        $valueExcGst = isset($directDebits) && $directDebits ? $directDebits->pluck('value_ex_gst')->sum() : 0;
        return view('admin.cash_flow.debit_list.index', compact('count', 'directDebits', 'valueIncGst', 'valueExcGst'));
    }

    public function DirectDebitList()
    {
        $count      =  ProjectDirectDebits::count();
        return view('admin.cash_flow.direct_debit.index', compact('count'));
    }

    public function ShowSpendMoneyList()
    {
        $spendMoneyList     = ProjectSpendMoney::with(['supplier_name', 'getCategoryData'])
            ->join('project_spend_money_data_categories as projectSpendMoneyCate', 'projectSpendMoneyCate.spend_money_id', '=', 'project_spend_money.id')
            ->select('project_spend_money.*', 'projectSpendMoneyCate.code_name as code_name')
            ->groupBy('projectSpendMoneyCate.spend_money_id')
            ->paginate(50);
        $allCodesCategories = DB::table('project_spend_money_data_categories')->select('code_name')->distinct()->get();
        $valueIncGst = isset($spendMoneyList) && $spendMoneyList ? $spendMoneyList->pluck('value')->sum() : 0;
        $valueExcGst = isset($spendMoneyList) && $spendMoneyList ? $spendMoneyList->pluck('value_ex_gst')->sum() : 0;
        return view('admin.cash_flow.spend_money.list', compact('spendMoneyList', 'allCodesCategories', 'valueIncGst', 'valueExcGst'));
    }


public function getSpendMoneyDatatable(Request $request)
{
    $query = ProjectSpendMoney::with(['supplier_name', 'getCategoryData'])
        ->select('project_spend_money.*');

    // Supplier filter
    if ($request->filled('supplier')) {
        $query->whereHas('supplier_name', function ($q) use ($request) {
            $q->where('supplier_name', 'like', '%' . $request->supplier . '%');
        });
    }

    // Date range (transaction_date)
    if ($request->filled('start_date')) {
        $query->whereDate('transaction_date', '>=', $request->start_date);
    }
    if ($request->filled('end_date')) {
        $query->whereDate('transaction_date', '<=', $request->end_date);
    }

    // Code filter
    if ($request->filled('code')) {
        $query->whereHas('getCategoryData', function ($q) use ($request) {
            $q->where('code_name', $request->code);
        });
    }

    // Global search
    if ($request->filled('global_search')) {
        $search = $request->global_search;
        $query->where(function ($q) use ($search) {
            $q->where('detail', 'like', "%{$search}%")
              ->orWhere('notes', 'like', "%{$search}%")
              ->orWhere('value', 'like', "%{$search}%")
              ->orWhere('value_ex_gst', 'like', "%{$search}%");
        })->orWhereHas('supplier_name', function ($q) use ($search) {
            $q->where('supplier_name', 'like', "%{$search}%");
        })->orWhereHas('getCategoryData', function ($q) use ($search) {
            $q->where('code_name', 'like', "%{$search}%")
              ->orWhere('job_code', 'like', "%{$search}%");
        });
    }

    $totalData = $query->count();
    $totalFiltered = $totalData; // Will update if using DataTables built-in search

    $limit = $request->input('length', 50);
    $start = $request->input('start', 0);

    $data = $query->orderBy('transaction_date', 'desc')
                 ->offset($start)
                 ->limit($limit)
                 ->get();

    $json_data = [
        "draw" => intval($request->input('draw')),
        "recordsTotal" => $totalData,
        "recordsFiltered" => $totalData,
        "data" => []
    ];

    foreach ($data as $row) {
        $codedTo = $row->getCategoryData->pluck('code_name')->implode(', ');
        $costCode = $row->getCategoryData->pluck('job_code')->implode(', ');
        $projectName = getProjectName($row->project_id); // Assuming helper exists

        $nestedData = [
            'transaction_date' => \Carbon\Carbon::parse($row->transaction_date)->format('d-m-Y'),
            'supplier_name' => $row->supplier_name->supplier_name ?? '',
            'detail' => $row->detail ?? '',
            'payment_date' => \Carbon\Carbon::parse($row->payment_date)->format('d-m-Y'),
            'value_inc' => $row->value ? number_format($row->value, 2) : '',
            'value_exc' => $row->value_ex_gst ? number_format($row->value_ex_gst, 2) : '',
            'coded_to' => $codedTo,
            'cost_code' => $costCode,
            'notes' => $row->notes ?? '',
            'project_name' => $projectName,
            'action' => '<a href="' . route('admin.spend.money.edit', $row->id) . '" title="Edit"><i class="fa-solid fa-pencil"></i></a> ' .
                        '<a href="' . route('admin.spend.money.view', $row->id) . '" title="View"><i class="fa-solid fa-eye"></i></a>'
        ];
        $json_data['data'][] = $nestedData;
    }

    return response()->json($json_data);
}


public function ShowReceiveMoneyList(Request $request)
{
    $query = ProjectReceiveMoney::with(['supplier_name', 'getCategoryData']);

    if ($request->start_date && $request->end_date) {
        $query->whereBetween('transaction_date', [
            $request->start_date,
            $request->end_date
        ]);
    }

    if ($request->code) {
        $query->whereHas('getCategoryData', function ($q) use ($request) {
            $q->where('code_name', $request->code);
        });
    }

    $receiveMoneyList = $query->paginate(50);

    $allCodesCategories = DB::table('project_receive_money_data_categories')
        ->select('code_name')->distinct()->get();

    return view(
        'admin.cash_flow.receive_money.list',
        compact('receiveMoneyList', 'allCodesCategories')
    );
}

public function ReceiveMoneyAjaxList(Request $request)
{
    $query = ProjectReceiveMoney::with(['supplier_name', 'getCategoryData']);

    // ✅ Date Range Filter
    if ($request->start_date && $request->end_date) {
        $query->whereBetween('transaction_date', [
            Carbon::parse($request->start_date)->startOfDay(),
            Carbon::parse($request->end_date)->endOfDay()
        ]);
    }

    // ✅ Code Filter
    if ($request->code) {
        $query->whereHas('getCategoryData', function ($q) use ($request) {
            $q->where('code_name', $request->code);
        });
    }

    // ✅ Search Filter
    if ($request->search) {
        $query->where(function ($q) use ($request) {
            $q->where('from', 'like', '%' . $request->search . '%')
              ->orWhere('detail', 'like', '%' . $request->search . '%')
              ->orWhere('notes', 'like', '%' . $request->search . '%');
        });
    }

    $records = $query->orderBy('transaction_date', 'desc')->get();

    // Totals
    $total_inc = $records->sum('value');
    $total_exc = $records->sum('value_ex_gst');
    $total_amt = $records->sum('total_amount');

    return response()->json([
        'html' => view(
            'admin.cash_flow.receive_money.partials.table_rows',
            compact('records')
        )->render(),
        'totals' => [
            'inc' => number_format($total_inc, 2),
            'exc' => number_format($total_exc, 2),
            'amt' => number_format($total_amt, 2),
        ]
    ]);
}


    public function TimesheetListing(Request $request, $id = null)
    {
        $query = Timesheets::select(
            'timesheets.*',
            'timesheet_daily_summaries.tid',
            'timesheet_daily_summaries.project_id',
            'projects.project_number'
        )
            ->leftJoin('timesheet_daily_summaries', 'timesheets.id', '=', 'timesheet_daily_summaries.tid')
            ->leftJoin('projects', 'timesheet_daily_summaries.project_id', '=', 'projects.id')
            ->with('user', 'employees', 'contract', 'daily_summary.project', 'details')
            ->orderBy('timesheets.created_at', 'DESC');
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('employees', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }
        if ($request->filled('start_date')) {
            $query->whereDate('timesheets.timesheet_date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('timesheets.timesheet_date', '<=', $request->end_date);
        }
        if ($request->filled('status')) {
            $statusMap = [
                'Pending' => 0,
                'Approved' => 1,
                'Rejected' => 2
            ];

            if (array_key_exists($request->status, $statusMap)) {
                $query->where('timesheets.status', $statusMap[$request->status]);
            }
        }
        $timesheets = $query->paginate(20);
        $total = $timesheets->pluck('total')->sum();

        return view('admin.cash_flow.timesheet.index', compact('timesheets', 'total', 'id'));
    }

    public function ShowTimeSheet(Request $request, $id)
    {
        $project_managers   = User::whereHas('roles', function ($q) {
            $q->whereIn('id', [4, 7, 8]);
        })->get();
        $project_region     = ProjectRegions::where('status', 1)->get()->map->only(['id', 'name']);
        $projects           = Projects::all();
        $project_codes      = $this->getProjectCodes();
        $timesheet          = Timesheets::with('daily_summary', 'jobs')->find($id);
        $job_ids            = [];
        if (!empty($timesheet->jobs)) {
            foreach ($timesheet->jobs as $key => $job) {
                $job        = explode("Job", $job['job_id']);
                $job_ids[]  = $job[0];
            }
        }
        if ($timesheet) {
            return view('admin.cash_flow.timesheet.show', compact('project_managers', 'projects', 'project_codes', 'timesheet', 'project_region'));
        } else {
            abort(401, "timesheet not found");
        }
    }

    public function exportInvoiceExcel($id = null)
    {
        return Excel::download(new InvoiceListingExport($id), 'invoice_listing_export.xlsx');
    }

    public function DownloadInvoiceSummary()
    {
        $invoices   = ProjectClaimsInvoices::with('project')->get();
        if (!$invoices) {
            abort(401, "Invoices not found");
        }
        $fileName   = 'invoice_summary_list' . '.xlsx';
        return Excel::download(new InvoiceSummaryExport($invoices), $fileName);
    }

    public function DownloadInvoiceListing()
    {
        $invoices  = InvoiceProcess::leftJoin('supplier', 'supplier.id', '=', 'invoice_process.supplier_name')
            ->select(
                'invoice_process.*',
                'supplier.id as supplier_id',
                'supplier.supplier_name as name'
            )
            ->orderBy('invoice_process.created_at', 'DESC')->get();
        if (!$invoices) {
            abort(401, "Invoices not found");
        }
        $fileName  = 'invoice_listing_export' . '.xlsx';
        return Excel::download(new InvoiceListingExport($invoices), $fileName);
    }

    public function exportExcel($id = null)
    {
        return Excel::download(new TimesheetExport($id), 'timesheets.xlsx');
    }

    public function exportReceiptExcel($id = null)
    {
        return Excel::download(new ReceiptExport($id), 'receipt.xlsx');
    }

    public function DownloadDirectDebit()
    {
        $debit = ProjectDirectDebits::all();
        if (!$debit) {
            abort(401, "Direct bebit not found");
        }
        $fileName   = 'direct_debit_list' . '.xlsx';
        return Excel::download(new DirectDebitExport($debit), $fileName);
    }
}
