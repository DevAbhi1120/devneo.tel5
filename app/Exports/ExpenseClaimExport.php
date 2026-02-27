<?php

namespace App\Exports;

use App\Models\ExpenseClaim;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ExpenseClaimExport implements FromCollection, WithHeadings
{
    protected $id;
    public function __construct($id = null){
        $this->id = $id;
    }



    public function collection()
    {
        $query = ExpenseClaim::with('supplier', 'project');
        $role = Auth::user()->roles->first()->name;
        if ($role != 'Account Administrator' && $role != 'Administrator') {
            $query = $query->where(function ($query) {
                $query->where('assigned_to', Auth::id())
                      ->orWhere('user_id', Auth::id());
            });
        }
        $query = $query->orderBy('expense_claims.id', 'desc');
        return $query->get()->map(function ($item) {
            switch ($item->status) {
                case 0:
                    $status = 'DRAFT';
                    break;
                case 1:
                    $status = 'PENDING';
                    break;
                case 2:
                    $status = 'APPROVED';
                    break;
                case 3:
                    $status = 'TO BE REVIEWED';
                    break;
                case 4:
                    $status = 'PROCESSED';
                    break;
                default:
                    $status = 'UNKNOWN';
                    break;
            }

            return [
                'Date Of Purchase'   => \Carbon\Carbon::parse($item->date_of_purchase)->format('d-m-Y') ?? '',
                'Assigned To'        => getUserName($item->assigned_to) ?? '',
                'Supplier Name'      => $item->supplier->supplier_name ?? '',
                'Project Number'     => $item->project->project_number ?? '',
                'Description'        => $item->description ?? '',
                'Project Code'       => $item->project->project_code_id ?? '',
                'Value (INC. GST)'      => $item->value_inc_gst,
                'Value (EXC. GST)'      => $item->value_exc_gst,
                'Submitted By'       => getUserName($item->user_id) ?? '',
                'Status'             => $status ?? '',
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Date Of Purchase',
            'Assigned To',
            'Supplier Name',
            'Project Number',
            'Description',
            'Project Code',
            'Value (INC. GST)',
            'Value (EXC. GST)',
            'Submitted By',
            'Status',
        ];
    }
}