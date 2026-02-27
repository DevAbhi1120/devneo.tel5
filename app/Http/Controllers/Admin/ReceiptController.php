<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\{User, Projects, Receipts, ReceiptStatus, Supplier, ReceiptType, ReceiptTypeCard, ReceiptItem};
use Illuminate\Support\Carbon;

class ReceiptController extends Controller
{
    public function index()
    {
        $receipt_count = Receipts::count();
        return view('admin.receipt.index', compact('receipt_count'));
    }

    public function ReceiptDatatableList(Request $request)
    {
        $columns = [
            0 => 'id',
            1 => 'receipt_date',
            2 => 'recept_type',
            3 => 'submitted_by',
            4 => 'status',
            5 => 'action'
        ];

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')] ?? 'id';
        $dir = $request->input('order.0.dir');

        $receipts = Receipts::query();
        $count = Receipts::query();

        if ($date = $request->input('columns.1.search.value')) {
            $date = Carbon::parse($date)->format('Y-m-d');
            $receipts->whereDate('receipt_date', $date);
            $count->whereDate('receipt_date', $date);
        }

        if ($type = $request->input('columns.2.search.value')) {
            $receipts->where('recept_type', $type);
            $count->where('recept_type', $type);
        }

        if ($user = $request->input('columns.3.search.value')) {
            $receipts->whereIn('user_id', function ($q) use ($user) {
                $q->select('id')->from('users')->where('name', 'like', "%{$user}%");
            });
            $count->whereIn('user_id', function ($q) use ($user) {
                $q->select('id')->from('users')->where('name', 'like', "%{$user}%");
            });
        }

        if ($status = $request->input('columns.4.search.value')) {
            $receipts->where('status', $status);
            $count->where('status', $status);
        }

        $totalData = $count->count();

        $receipts = $receipts
            ->orderBy($order, $dir)
            ->offset($start)
            ->limit($limit)
            ->get();

        $data = [];
        $i = $start + 1;

        foreach ($receipts as $row) {
            $show_url = route('admin.receipt.user.show', $row->id);

            $status = match ($row->status) {
                1 => '<span class="to_approved">TO BE APPROVED</span>',
                2 => '<span class="to_approved">UNPROCESSED</span>',
                3 => '<span class="approved">PROCESSED</span>',
                default => '-'
            };

            $data[] = [
                's_no' => $i++,
                'receipt_date' => Carbon::parse($row->receipt_date)->format('d-m-Y'),
                'recept_type' => getReceptType($row->recept_type),
                'submitted_by' => getUserName($row->user_id),
                'status' => $status,
                'action' => "<a href='{$show_url}' title='View'><i class='fa-solid fa-eye'></i></a>"
            ];
        }

        return response()->json([
            "draw" => intval($request->input('draw')),
            "recordsTotal" => $totalData,
            "recordsFiltered" => $totalData,
            "data" => $data
        ]);
    }

    public function action($id)
    {
        $receipt = Receipts::select('receipts.*', 'projects.project_name as project_name')
            ->leftJoin('projects', 'receipts.project_id', '=', 'projects.id')
            ->where('receipts.id', $id)
            ->first();

        $projects = Projects::get()->map->only('id', 'project_number');
        $managers = User::whereHas('roles', function ($q) {
            $q->where('id', 4);
        })->get();
        $user = User::with('contract')->find(Auth::user()->id);

        if ($receipt) {
            return view('admin.receipt.action', compact('receipt', 'projects', 'managers', 'user'));
        }

        abort(404, "Receipt not found");
    }

    public function ActionSave(Request $request, $id)
    {
        $this->validate($request, [
            'approval_date' => 'required|date',
            'user_signature' => 'required|mimes:png,jpg,jpeg',
        ]);

        $user_id = Auth::user()->id;
        $user = Auth::user();
        $userRole = checkRecieptRole();
        $users = User::whereHas('roles', function ($q) use ($userRole) {
            $q->whereIn('id', $userRole);
        })->get();

        $roleIds = $users->flatMap(fn($u) => $u->roles->pluck('id'))->unique()->toArray();

        $assignTo = Receipts::where('assigned_to', Auth::user()->id);

        if (
            (!empty($roleIds) && isset($user->roles[0]) && in_array($user->roles[0]->id, $roleIds))
            || ($assignTo->exists())
        ) {
            $receipt = Receipts::find($id);

            if ($request->hasFile('user_signature')) {
                $fileName = time() . '_' . $request->user_signature->getClientOriginalName();
                $path = $request->file('user_signature')->store('public/receipts/' . $user_id);
                $signature = basename($path);
            }

            $status = 0;
            if (!empty($request->submit)) {
                $status = 2;
                $message = 'Approved';
            } elseif (!empty($request->save_draft)) {
                $status = 1;
                $message = 'Save Draft';
            } elseif (!empty($request->rejected)) {
                $status = 3;
                $message = 'Rejected';
            }

            $data = [
                'rid' => $id,
                'approved_date' => Carbon::parse($request->approval_date)->format('Y-m-d'),
                'signature' => $signature ?? null,
                'action_by' => $user_id,
                'status' => $status,
                'comment' => $request->manager_comment ?? '',
            ];

            ReceiptStatus::create($data);
            $receipt->update(['status' => $status]);

            return redirect()->route('admin.receipt.user.list')
                ->with('success', 'Receipt ' . $message . ' successfully');
        }

        return redirect()->route('admin.receipt.user.list')
            ->with('error', 'Something went wrong, please try again later');
    }

    public function show($id)
    {
        $receipt = Receipts::with([
            'items' => function ($query) {
                $query->with(['categoryRelation', 'itemRelation', 'codedToRelation', 'costCodeRelation']);
            }
        ])
        ->select('receipts.*', 'projects.project_name as project_name')
        ->leftJoin('projects', 'receipts.project_id', '=', 'projects.id')
        ->where('receipts.id', $id)
        ->firstOrFail();

        if (!$receipt) {
            abort(404, "Receipt not found");
        }

        $receipt_status = ReceiptStatus::where('rid', $id)->latest()->first();
        $projects = Projects::get()->map->only('id', 'project_number');
        $managers = User::whereHas('roles', fn($q) => $q->where('id', 4))->get();
        $user = User::with('contract')->find(Auth::user()->id);

        return view('admin.receipt.show', compact('receipt', 'projects', 'managers', 'user', 'receipt_status'));
    }

    public function getReceiptTypeCards($id)
    {
        $cards = ReceiptTypeCard::where('receipt_type_id', $id)->get();
        return response()->json($cards);
    }

    public function create()
    {
        $projects = Projects::select('id', 'project_name', 'project_number')->get();
        $managers = User::whereHas('roles', fn($q) => $q->where('id', 4))->get();
        $suppliers = Supplier::select('id', 'supplier_name')->get();
        $receiptTypes = ReceiptType::where('status', 1)->get();

        $field_users = User::whereHas('roles', function ($q) {
            $q->where('name', 'Field Staff');
        })->get();

        $categories = getCategoryData();
        $code_list = getCodeToList();
        $codes = getJobNumberActiveProject();
        $job_codes = collect($codes)->unique('job_id')->values();

        return view(
            'admin.receipt.create',
            compact(
                'projects',
                'managers',
                'field_users',
                'suppliers',
                'categories',
                'code_list',
                'job_codes',
                'receiptTypes'
            )
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'receipt_date' => 'required|date',
            'project_id' => 'required',
            'employee_name' => 'required|exists:users,id',
            'recept_type' => 'required',
            'card_detail' => 'required_if:recept_type,1',
            'card_photo' => 'required|mimes:png,jpg,jpeg',
            'claimed_value' => 'required|numeric',
            'value_ex_gst' => 'required|numeric',
            'assigned_to' => 'required',
            'supplier_id' => 'required',
            'receipt_items.*.category' => 'required',
            'receipt_items.*.item' => 'required',
            'receipt_items.*.value' => 'required|numeric',
            'receipt_items.*.coded_to' => 'required',
            'receipt_items.*.cost_code' => 'required',
        ]);

        $fieldUser = User::where('id', $request->employee_name)
            ->whereHas('roles', fn($q) => $q->where('name', 'Administrator')) // Fixed to 'Field Staff'
            ->first();

        if (!$fieldUser) {
            return back()->withErrors(['employee_name' => 'Selected user is not a Administrator']);
        }

        $receipt_date = Carbon::parse($request->receipt_date)->format('Y-m-d');

        $card_photo = null;
        if ($request->hasFile('card_photo')) {
            $path = $request->file('card_photo')->store('public/receipts/' . $fieldUser->id);
            $card_photo = basename($path);
        }

        // Server-side total validation
        $total = collect($request->receipt_items)->sum('value');
        if ($total != $request->claimed_value) {
            return back()->withErrors(['claimed_value' => 'The sum of item values must equal Total Receipt Value (Inc. GST).']);
        }

        $receipt = Receipts::create([
            'user_id' => $fieldUser->id,
            'project_id' => $request->project_id,
            'receipt_date' => $receipt_date,
            'employee_name' => $fieldUser->name,
            'recept_type' => $request->recept_type,
            'card_detail' => $request->card_detail,
            'card_photo' => $card_photo,
            'claimed_value' => $request->claimed_value,
            'value_ex_gst' => $request->value_ex_gst,
            'assigned_to' => $request->assigned_to,
            'supplier_id' => $request->supplier_id,
            'created_by' => Auth::id(),
        ]);

        foreach ($request->receipt_items as $itemData) {
            $receipt->items()->create([
                'category' => $itemData['category'],
                'item' => $itemData['item'],
                'value' => $itemData['value'],
                'coded_to' => $itemData['coded_to'],
                'cost_code' => $itemData['cost_code'],
                'is_plant' => isset($itemData['is_plant']) ? 1 : 0,
                'is_labour' => isset($itemData['is_labour']) ? 1 : 0,
                'is_fuel' => isset($itemData['is_fuel']) ? 1 : 0,
            ]);
        }

        return redirect()->route('admin.receipt.user.list')
            ->with('success', 'Receipt uploaded successfully');
    }
}