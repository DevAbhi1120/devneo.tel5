<?php

namespace App\Exports;

use App\Models\InvoiceProcess;
use App\Models\InvoiceDataCategories;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Facades\Auth;

class InvoiceListingExport implements FromCollection, WithHeadings
{
    protected $id;

    public function __construct($id = null)
    {
        $this->id = $id;
    }

    public function collection()
    {
        $userId   = Auth::user()->id;
        $userRole = Auth::user()->roles->first()->name;

        $query = InvoiceProcess::leftJoin('supplier', 'supplier.id', '=', 'invoice_process.supplier_name')
            ->select(
                'invoice_process.*',
                'supplier.id as supplier_id',
                'supplier.supplier_name as name'
            )
            ->orderBy('invoice_process.created_at', 'DESC');

        if ($this->id) {
            $query->where('invoice_process.project_number', $this->id);
        }

        if (!in_array($userRole, ['Account Administrator', 'Administrator'])) {
            $query->where(function ($q) use ($userId) {
                $q->where('invoice_process.created_by', $userId)
                    ->orWhere('invoice_process.assigned_to', $userId);
            });
        }

        $records = $query->orderBy('invoice_process.id', 'desc')->get();

        // group invoice_data_categories by invoice_id
        $invoiceIds    = $records->pluck('id');
        $allCategories = InvoiceDataCategories::whereIn('invoice_id', $invoiceIds)
            ->get()
            ->groupBy('invoice_id');

        // still keep this if you want it later (not used for Item now)
        $categoryMaster = collect(getCategoryData())->keyBy('id');

        // Code list (projects & assets)
        $codeList        = collect(getCodeToList());
        $projectCodesMap = $codeList->where('type', 1)->keyBy('id'); // project codes
        $assetCodesMap   = $codeList->where('type', 2)->keyBy('id'); // asset codes

        // Job codes map (job_id => job_code)
        $jobCodesMap = collect(getJobNumberActiveProject())->keyBy('job_id');

        $typeMap = [
            1 => 'Plant',
            2 => 'Material',
            3 => 'Sub Contractor',
        ];

        $exportData = collect();

        foreach ($records as $item) {

            $project_number = getProjectNumber($item->project_number);
            $supplier_name  = get_suplier_name_by_id($item->supplier_name);
            $assigned_to    = getUserName($item->assigned_to);
            $term           = getAttributeName($item->term);

            // Invoice status text
            switch ($item->status) {
                case 0:
                    $statusText = 'Pending';
                    break;
                case 1:
                    $statusText = 'Approved';
                    break;
                case 2:
                    $statusText = 'Awaiting Credit';
                    break;
                case 3:
                    $statusText = 'Void';
                    break;
                case 4:
                    $statusText = 'Paid';
                    break;
                default:
                    $statusText = 'Disputed';
                    break;
            }

            // Payment status text
            switch ($item->status) {
                case 0:
                    $PaymentstatusText = 'Not Ready For Payment';
                    break;
                case 1:
                    $PaymentstatusText = 'Ready For Payment';
                    break;
                case 2:
                    $PaymentstatusText = 'Not Ready For Payment';
                    break;
                case 3:
                    $PaymentstatusText = 'Payment Not Required';
                    break;
                case 4:
                    $PaymentstatusText = 'Paid';
                    break;
                default:
                    $PaymentstatusText = 'Not Ready For Payment';
                    break;
            }

            // Base invoice row
            $baseRow = [
                'Invoice Number'        => $item->invoice_number ?? '',
                'Project Number'        => $project_number ?? '',
                'Invoice Date'          => $item->invoice_date
                    ? \Carbon\Carbon::parse($item->invoice_date)->format('d-m-Y')
                    : '',
                'Supplier Name'         => $supplier_name ?? '',
                'Entered By'            => $item->entered_by ?? '',
                'Invoice Value Inc Gst' => $item->invoice_value ?? '',
                'Due date'              => $item->due_date ?? 'Null',
                'Invoice Exc Gst'       => $item->invoice_ex_gst ?? '',
                'Term'                  => ($term ? $term . ' Days' : ''),
                'Assigned To'           => $assigned_to ?? '',
                'Comment'               => $item->comment ?? '',
                'Notes'                 => $item->notes ?? '',
                'Invoice Status'        => $statusText,
                'Payment Status'        => $PaymentstatusText,
                'Paid Date'             => $item->paid_date ?? 'Null',
            ];

            $categories = $allCategories->get($item->id, collect());

            if ($categories->isEmpty()) {
                // No material/category lines – still output one row so invoice appears
                $exportData->push(array_merge($baseRow, [
                    '',
                    '',
                    '',
                    '',
                    '',
                    '',
                ]));
            } else {

                foreach ($categories as $cat) {

                    // ===== CATEGORY TYPE (Plant / Material / Sub Contractor) =====
                    $typeLabel = $typeMap[$cat->type] ?? '';

                    // ===== ITEM NAME (using getCategoryItem based on type) =====
                    // getCategoryItem($type) returns items with ['id', 'label', 'type']
                    $itemsForType = collect(getCategoryItem($cat->type))->keyBy('id');
                    $itemData     = $itemsForType->get($cat->category_id);
                    $categoryName = $itemData['label'] ?? $cat->category_id; // fallback: ID

                    // ===== JOB NAME / CODE =====
                    $jobCode = '';
                    if ($jobCodesMap->has($cat->job_id)) {
                        $jobCode = $jobCodesMap->get($cat->job_id)['job_code'] ?? '';
                    } else {
                        $jobCode = $cat->job_code ?? '';
                    }

                    // ===== COST CODE NAME =====
                    $costCode = '';

                    // Prefer code_type when present
                    if ($cat->code_type == 1 && $projectCodesMap->has($cat->code_id)) {
                        // Project
                        $costCode = $projectCodesMap->get($cat->code_id)['code'] ?? '';
                    } elseif ($cat->code_type == 2 && $assetCodesMap->has($cat->code_id)) {
                        // Asset
                        $costCode = $assetCodesMap->get($cat->code_id)['code'] ?? '';
                    }

                    // Fallback: if code_type is null or mapping not found, search by code_id only
                    if ($costCode === '' && !empty($cat->code_id)) {
                        $codeRow = $codeList->firstWhere('id', $cat->code_id);
                        if ($codeRow) {
                            $costCode = $codeRow['code'] ?? '';
                        }
                    }

                    // Last fallback: stored code_name string
                    if ($costCode === '' && !empty($cat->code_name)) {
                        $costCode = $cat->code_name;
                    }

                    $taxRate = $cat->tax_rate ?? '';

                    $exportData->push(array_merge($baseRow, [
                        $typeLabel,      // Categories (Plant/Material/Sub Contractor)
                        $categoryName,   // Item (label from getCategoryItem)
                        $cat->price,     // Value
                        $costCode,       // Cost Code name
                        $jobCode,        // Job Code name
                        $taxRate,        // Tax Rate
                    ]));
                }
            }
        }

        return $exportData;
    }

    public function headings(): array
    {
        return [
            'Invoice Number',
            'Project Number',
            'Invoice Date',
            'Supplier Name',
            'Entered By',
            'Invoice Value Inc Gst',
            'Due Date',
            'Invoice Exc Gst',
            'Term',
            'Assigned To',
            'Comment',
            'Notes',
            'Invoice Status',
            'Payment Status',
            'Paid Date',
            'Categories', // Plant / Material / Sub Contractor
            'Item',       // Item name from getCategoryItem
            'Value',
            'Cost Code',  // Code text from getCodeToList
            'Job Code',   // Job code from getJobNumberActiveProject
            'Tax Rate',
        ];
    }
}
