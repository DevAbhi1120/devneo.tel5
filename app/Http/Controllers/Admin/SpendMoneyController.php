<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\{Supplier, Assets, SubContractors, ProjectSpendMoney, ProjectSpendMoneyDataCategories, ProjectSpendMoneyDocuments, Projects};
use Illuminate\Support\Carbon;

class SpendMoneyController extends Controller
{
    public function SpendMoneyAdd()
    {
        $projects = Projects::get()->map->only('id', 'project_name');
        $suppliers = Supplier::get()->map->only('supplier_name', 'id');
        $categories = getCategoryData();
        $code_list = getCodeToList();
        $codes = getJobNumberActiveProject();
        $job_codes = collect($codes)->unique('job_id')->values()->all();

        return view('admin.cash_flow.spend_money.create', compact('suppliers', 'categories', 'code_list', 'job_codes', 'projects'));
    }

    public function SpendMoneyEdit($id)
    {
        $spend_money = ProjectSpendMoney::with('getCategoryData')->find($id);
        if ($spend_money) {
            $projects = Projects::get()->map->only('id', 'project_name');
            $suppliers = Supplier::get()->map->only('supplier_name', 'id');
            $categories = getCategoryData();
            $code_list = getCodeToList();
            $codes = getJobNumberActiveProject();
            $job_codes = collect($codes)->unique('job_id')->values()->all();

            return view('admin.cash_flow.spend_money.edit', compact('suppliers', 'categories', 'code_list', 'job_codes', 'spend_money', 'projects'));
        } else {
            abort('404');
        }
    }

    public function getItemById(Request $request)
    {
        if (!empty($request->type)) {
            $type = $request->type;
            $items = getCategoryItem($type);
            $count = count($items);
            if ($count > 0) {
                $html = '';
                foreach ($items as $item) {
                    if ($item['type'] == 1) {
                        $asset_id = (int) $item['label'];
                        $asset = Assets::find($asset_id);
                        if (!empty($asset)) {
                            $name = $asset->asset_number;
                            $id = $item['id'];
                            $html .= '<option value="'.$id.'">'.$name.'</option>';
                        }
                    } else if ($item['type'] == 2) {
                        $name = $item['label'];
                        $id = $item['id'];
                        $html .= '<option value="'.$id.'">'.$name.'</option>';
                    } else if ($item['type'] == 3) {
                        $sub_contractor_id = (int) $item['id'];
                        $subcontractor = SubContractors::with('sub_business_name')->find($sub_contractor_id);
                        if ($subcontractor) {
                            $businessName = $subcontractor->sub_business_name->name ?? null;
                            if ($businessName && (strtolower($businessName) == 'other')) {
                                $name = $subcontractor->business_name_other ?? '';
                            } else {
                                $name = $businessName ?? '';
                            }
                            $id = $item['id'];
                            $html .= '<option value="' . $id . '">' . e($name) . '</option>';
                        }
                    }
                }
                return json_encode(['status' => 'success', 'html' => $html]);
            }
        }
    }

    public function SpendMoneyStore(Request $request)
    {
        $this->validate($request, [
    'project_id' => 'required|exists:projects,id',
    'supplier' => 'required|exists:supplier,id',  // Changed from suppliers to supplier
    'transaction_date' => 'required|date',
    'payment_date' => 'required|date',
    'detail' => 'required',
    'value' => 'required|numeric',
    'support_document' => 'nullable|mimes:png,jpg,jpeg,doc,docx,pdf',
]);

        $user = Auth::user();

        $valueIncGst = $request->value ?? 0;
        $valueExGst = $valueIncGst > 0 ? round($valueIncGst / 1.1, 2) : 0;

        $data = [
            'transaction_date' => Carbon::parse($request->transaction_date)->format('Y-m-d'),
            'supplier' => $request->supplier,
            'project_id' => $request->project_id,
            'detail' => $request->detail ?? '',
            'payment_date' => Carbon::parse($request->payment_date)->format('Y-m-d'),
            'value' => $valueIncGst,
            'value_ex_gst' => $valueExGst,
            'notes' => $request->notes ?? '',
            'created_by' => $user->id,
        ];

        $spend_money = ProjectSpendMoney::create($data);

        // Supporting document handling (single file, overwrite if exists)
        if ($request->hasFile('support_document')) {
            $extension = $request->support_document->getClientOriginalExtension();
            $format = ['png', 'jpeg', 'jpg', 'doc', 'docx', 'pdf'];
            if (in_array($extension, $format)) {
                $type = match ($extension) {
                    'jpg', 'jpeg' => 1,
                    'png' => 2,
                    'doc', 'docx' => 3,
                    'pdf' => 4,
                    default => 0,
                };

                $fileName = time() . '_' . $request->support_document->getClientOriginalName();
                $path = $request->file('support_document')->store('public/cashflow/spend_money');
                $file_path = basename($path);

                $docData = [
                    'spend_money_id' => $spend_money->id,
                    'name' => $fileName,
                    'file_path' => $file_path,
                    'file_extension' => $extension,
                    'type' => $type,
                ];

                ProjectSpendMoneyDocuments::where('spend_money_id', $spend_money->id)->delete();
                ProjectSpendMoneyDocuments::create($docData);
            }
        }

        // Dynamic allocations (spend array)
    if (isset($request->spend) && is_array($request->spend) && count($request->spend) > 0) {
    // Validate all allocation rows
    $request->validate([
        'spend.*.category' => 'required|integer', // adjust table if needed
        'spend.*.item' => 'required|integer',
        'spend.*.value' => 'required|numeric|gt:0',
        'spend.*.code_to' => 'required|integer',
        'spend.*.job_code' => 'required|integer',
    ]);

    $code_list = getCodeToList();
    $collection = collect($code_list);

    $codes = getJobNumberActiveProject();
    $job_codes = collect($codes)->unique('job_id')->values();

    // Delete old allocations
    ProjectSpendMoneyDataCategories::where('spend_money_id', $spend_money->id)->delete();

    $total_amount = 0;

    foreach ($request->spend as $row) {
        $total_amount += $row['value'];

        // Cast to int to ensure type match
        $code_to_id = (int) $row['code_to'];
        $job_code_id = (int) $row['job_code'];
        $category_type = (int) $row['category'];
        $category_item_id = (int) $row['item'];

        // Find exact matches
        $codeItem = $collection->firstWhere('id', $code_to_id);
        $jobItem = $job_codes->firstWhere('job_id', $job_code_id);

        // If invalid selection (should not happen with client-side select, but safe guard)
        if (!$codeItem || !$jobItem) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'spend' => 'Invalid selection for Coded To or Cost Code in one of the allocation rows. Please re-select.'
            ]);
        }

        $allocData = [
            'spend_money_id' => $spend_money->id,
            'category_id' => $category_item_id,
            'price' => $row['value'],
            'type' => $category_type,
            'code_id' => $codeItem['id'],
            'code_name' => $codeItem['code'],
            'code_type' => $codeItem['type'],
            'project_id' => $jobItem['project_id'],
            'job_id' => $jobItem['job_id'],
            'job_code' => $jobItem['job_code'],
        ];

        ProjectSpendMoneyDataCategories::create($allocData);
    }

    // Update total
    $spend_money->update(['total_amount' => $total_amount]);
}

        return redirect()->route('admin.show.spend.money.list')->with('success', 'Spend Money added successfully');
    }

    public function SpendMoneyUpdate(Request $request, $id)
    {
        $this->validate($request, [
            'project_id' => 'required|exists:projects,id',
            'supplier' => 'required|exists:suppliers,id',
            'transaction_date' => 'required|date',
            'payment_date' => 'required|date',
            'detail' => 'required',
            'value' => 'required|numeric',
            'support_document' => 'nullable|mimes:png,jpg,jpeg,doc,docx,pdf',
        ]);

        $user = Auth::user();
        $spend_money = ProjectSpendMoney::findOrFail($id);

        $valueIncGst = $request->value ?? 0;
        $valueExGst = $valueIncGst > 0 ? round($valueIncGst / 1.1, 2) : 0;

        $spend_money->transaction_date = Carbon::parse($request->transaction_date)->format('Y-m-d');
        $spend_money->supplier = $request->supplier;
        $spend_money->project_id = $request->project_id;
        $spend_money->detail = $request->detail ?? '';
        $spend_money->payment_date = Carbon::parse($request->payment_date)->format('Y-m-d');
        $spend_money->value = $valueIncGst;
        $spend_money->value_ex_gst = $valueExGst;
        $spend_money->notes = $request->notes ?? '';
        $spend_money->updated_by = $user->id;
        $spend_money->save();

        // Supporting document (overwrite)
        if ($request->hasFile('support_document')) {
            $extension = $request->support_document->getClientOriginalExtension();
            $format = ['png', 'jpeg', 'jpg', 'doc', 'docx', 'pdf'];
            if (in_array($extension, $format)) {
                $type = match ($extension) {
                    'jpg', 'jpeg' => 1,
                    'png' => 2,
                    'doc', 'docx' => 3,
                    'pdf' => 4,
                    default => 0,
                };

                $fileName = time() . '_' . $request->support_document->getClientOriginalName();
                $path = $request->file('support_document')->store('public/cashflow/spend_money');
                $file_path = basename($path);

                $docData = [
                    'spend_money_id' => $spend_money->id,
                    'name' => $fileName,
                    'file_path' => $file_path,
                    'file_extension' => $extension,
                    'type' => $type,
                ];

                ProjectSpendMoneyDocuments::where('spend_money_id', $spend_money->id)->delete();
                ProjectSpendMoneyDocuments::create($docData);
            }
        }

        // Update allocations
if (isset($request->spend) && is_array($request->spend) && count($request->spend) > 0) {
    // Validate all allocation rows
    $request->validate([
        'spend.*.category' => 'required|integer', // adjust table if needed
        'spend.*.item' => 'required|integer',
        'spend.*.value' => 'required|numeric|gt:0',
        'spend.*.code_to' => 'required|integer',
        'spend.*.job_code' => 'required|integer',
    ]);

    $code_list = getCodeToList();
    $collection = collect($code_list);

    $codes = getJobNumberActiveProject();
    $job_codes = collect($codes)->unique('job_id')->values();

    // Delete old allocations
    ProjectSpendMoneyDataCategories::where('spend_money_id', $spend_money->id)->delete();

    $total_amount = 0;

    foreach ($request->spend as $row) {
        $total_amount += $row['value'];

        // Cast to int to ensure type match
        $code_to_id = (int) $row['code_to'];
        $job_code_id = (int) $row['job_code'];
        $category_type = (int) $row['category'];
        $category_item_id = (int) $row['item'];

        // Find exact matches
        $codeItem = $collection->firstWhere('id', $code_to_id);
        $jobItem = $job_codes->firstWhere('job_id', $job_code_id);

        // If invalid selection (should not happen with client-side select, but safe guard)
        if (!$codeItem || !$jobItem) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'spend' => 'Invalid selection for Coded To or Cost Code in one of the allocation rows. Please re-select.'
            ]);
        }

        $allocData = [
            'spend_money_id' => $spend_money->id,
            'category_id' => $category_item_id,
            'price' => $row['value'],
            'type' => $category_type,
            'code_id' => $codeItem['id'],
            'code_name' => $codeItem['code'],
            'code_type' => $codeItem['type'],
            'project_id' => $jobItem['project_id'],
            'job_id' => $jobItem['job_id'],
            'job_code' => $jobItem['job_code'],
        ];

        ProjectSpendMoneyDataCategories::create($allocData);
    }

    // Update total
    $spend_money->update(['total_amount' => $total_amount]);
}

        return redirect()->route('admin.show.spend.money.list')->with('success', 'Spend Money updated successfully');
    }

    public function SpendMoneyList()
    {
        $count = ProjectSpendMoney::count();
        return view('admin.cash_flow.spend_money.index', compact('count'));
    }

    public function SpendMoneyDataTableList(Request $request)
    {
        $columns = [
            0 => 'transaction_date',
            1 => 'supplier',
            2 => 'payment_date',
            3 => 'detail',
            4 => 'value',
            5 => 'code_to',
            6 => 'cost_code',
            7 => 'total_amount',
            8 => 'action',
        ];

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = 'id';
        $dir = $request->input('order.0.dir');

        $spendMoney = ProjectSpendMoney::with('supplier_name', 'getCategoryData');

        $totalData = $spendMoney->count();
        $totalFiltered = $totalData;

        $spendMoney = $spendMoney->offset($start)->limit($limit)->orderBy($order, $dir)->get();

        $data = [];
        if (!empty($spendMoney)) {
            foreach ($spendMoney as $row) {
                $codeTo = $row->getCategoryData->pluck('code_name');
                $codeTo = $codeTo->isNotEmpty() ? implode(',', $codeTo->toArray()) : '';

                $costCode = $row->getCategoryData->pluck('job_code');
                $costCode = $costCode->isNotEmpty() ? implode(',', $costCode->toArray()) : '';

                $edit_url = route('admin.spend.money.edit', [$row->id]);
                $view_url = route('admin.spend.money.view', [$row->id]);

                $nestedData['transaction_date'] = Carbon::parse($row->transaction_date)->format('d-m-Y');
                $nestedData['supplier'] = $row->supplier_name->supplier_name ?? '';
                $nestedData['payment_date'] = Carbon::parse($row->payment_date)->format('d-m-Y');
                $nestedData['detail'] = $row->detail ?? '';
                $nestedData['value'] = $row->value;
                $nestedData['code_to'] = $codeTo;
                $nestedData['cost_code'] = $costCode;
                $nestedData['total_amount'] = $row->total_amount;
                $nestedData['action'] = "
                    <a href='{$edit_url}' data-toggle='tooltip' title='Edit' class='mr-2'><i class='fa-solid fa-pencil'></i></a>
                    <a href='{$view_url}' data-toggle='tooltip' title='View'><i class='fa-solid fa-eye'></i></a>
                ";

                $data[] = $nestedData;
            }
        }

        $json_data = [
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($totalData),
            "recordsFiltered" => intval($totalFiltered),
            "data" => $data
        ];

        return json_encode($json_data);
    }

    public function SpendMoneyView($id)
    {
        $spend_money = ProjectSpendMoney::with('getCategoryData')->find($id);
        if ($spend_money) {
            $projects = Projects::get()->map->only('id', 'project_name');
            $suppliers = Supplier::get()->map->only('supplier_name', 'id');
            $categories = getCategoryData();
            $code_list = getCodeToList();
            $codes = getJobNumberActiveProject();
            $job_codes = collect($codes)->unique('job_id')->values()->all();

            return view('admin.cash_flow.spend_money.view', compact('suppliers', 'categories', 'code_list', 'job_codes', 'spend_money', 'projects'));
        } else {
            abort('404');
        }
    }
}