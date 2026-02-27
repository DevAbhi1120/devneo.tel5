<?php

namespace App\Exports;
use Illuminate\Contracts\Support\Responsable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class InvoiceSummaryExport implements FromCollection, WithHeadings, WithMapping, Responsable
{
    protected $invoices;
    public function __construct($invoices)
    {
        return $this->invoices = $invoices;
    }

    public function collection()
    {
        return $this->invoices;
    }

    public function headings(): array
    {
        return [
            'PROJECT NAME',
            'INVOICE DATE',
            'INVOICE NUMBER',
            'WORK PURCHASE NUMBER',
            'SUB TOTAL',
            'GST',
            'STATUS',
            'TOTAL',
        ];
    }

    public function map($row): array
    {

        $project_name = getProjectName($row->project_id);

        if($row->status == 1){
            $row->status                         = 'Pending';
        }else if($row->status == 2){
            $row->status                         = 'Approved';
        }else if($row->status == 3){
            $row->status                        = 'Processed';
        }else if($row->status == 4){
            $row->status                         = 'Paid';
        }else if($row->status == 5){
            $row->status                        = 'Overdue';
        }else if($row->status == 6){
            $row->status                       = 'Part-Paid';
        }else if($row->status == 7){
            $row->status                        = 'Pending';
        }   

        return [
            $project_name ?? '',
            $row->invoice_date ?? '',
            $row->invoice_no ?? '',
            $row->work_purchase_no ?? '',
            $row->sub_total ?? '',
            $row->gst ?? '',
            $row->status ?? '',
            $row->total ?? '',
        ];
    }

    public function toResponse($request)
    {
        $fileName = time().'_invoice' . '.xlsx';
        return Excel::download($this, $fileName)->deleteFileAfterSend(true);
    }
}

