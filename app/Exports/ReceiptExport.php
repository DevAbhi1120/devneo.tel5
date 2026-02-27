<?php

namespace App\Exports;

use App\Models\Receipts;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Facades\Auth;

class ReceiptExport implements FromCollection, WithHeadings
{
    protected $id;
    public function __construct($id = null){
        $this->id = $id;
    }

    public function collection()
    {
        // $query = Receipts::with('field_user','user','supplier','project');
        $query = Receipts::leftJoin('users as field_users', 'receipts.user_id', '=', 'field_users.id')
            ->leftJoin('users', 'receipts.assigned_to', '=', 'users.id')
            ->leftJoin('supplier', 'receipts.supplier_id', '=', 'supplier.id')
            ->leftJoin('projects', 'receipts.project_id', '=', 'projects.id')
            ->leftJoin('projects as project_code_table', 'receipts.project_code', '=', 'project_code_table.id')
            ->select(
                'receipts.*',
                'field_users.name as submitted_by_user_name',
                'users.name as assigned_user_name',
                'supplier.supplier_name as supplier_name',
                'projects.project_name as project_name',
                'project_code_table.project_number as project_number'
            );
        if (Auth::user()->roles->first()->name === 'HSEQ Officer' || Auth::user()->roles->first()->name === 'Contract Administrator') {
            $query = $query->where('receipts.user_id',Auth::user()->id);
        }
        if (Auth::user()->roles->first()->name === 'Account Administrator') {
            $query = $query->whereIn('receipts.status', [2,3]);
        }

        $query = $query->orderBy('receipts.id', 'desc');
        return $query->get()->map(function ($item) {
            if($item->status == 1){
                $status                    = 'TO BE APPROVED';
            }else if($item->status == 2){
                $status                    = 'UNPROCESSED';
            }else if($item->status == 3){
                $status                    = 'PROCESSED';
            }

            if($item->job_number == 1){
                $job_number_value                    = 'Job 1';
            }else if($item->job_number == 2){
                $job_number_value                    = 'Job 2';
            }else if($item->job_number == 3){
                $job_number_value                    = 'Job 3';
            }

            if($item->job_code == 1){
                $job_code_value                    = 'PSV001';
            }else if($item->job_code == 2){
                $job_code_value                    = 'PSV002';
            }else if($item->job_code == 3){
                $job_code_value                    = 'PSV003';
            }
            return [ 
                'Date'          => \Carbon\Carbon::parse($item->created_at)->format('d-m-Y'),
                'Assigned To'   => $item->assigned_user_name,
                'Supplier Name' => $item->supplier_name,
                'Project Name'  => $item->project_name,
                'Receipt Type'  => getReceptType($item->recept_type),
                'Value (INC. GST)' => $item->claimed_value,
                'Value (EXC. GST)' => $item->value_ex_gst ?? '',
                'Item'          => $item->project_number ?? '',
                'Value'         => $item->project_value ?? '',
                'Job No.'       => $job_number_value ?? '',
                'Cost Code'     => $job_code_value ?? '',
                'Submitted By'  => getUserName($item->user_id),
                'Status'        => $status,
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Date',
            'Assigned To',
            'Supplier Name',
            'Project Name',
            'Receipt Type',
            'Value (INC. GST)',
            'Value (EXC. GST)',
            'Item',
            'Value',
            'Job No.',
            'Cost Code',
            'Submitted By',
            'Status',
        ];
    }
}