<?php

namespace App\Exports;
use Illuminate\Contracts\Support\Responsable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class DirectDebitExport implements FromCollection, WithHeadings, WithMapping, Responsable
{
    protected $debit;
    public function __construct($debit)
    {
        return $this->debit = $debit;
    }

    public function collection()
    {
        return $this->debit;
    }

    public function headings(): array
    {
        return [
            'SUPPLIER NAME',
            'PAYMENT DATE',
            'DETAILS',
            'END DATE',
            'VALUE (INC. GST)',
            'VALUE (EXC. GST)',
            'NOTES',
        ];
    }

    public function map($row): array
    {
        $supplier_name = "";
        if($row->supplier) {
            $supplier_name = getSupplierName($row->supplier);
        }

        return [
            $supplier_name,
            $row->payment_date ?? '',
            $row->detail ?? '',
            $row->end_date ?? '',
            $row->value ?? '',
            $row->value_ex_gst ?? '',
            $row->notes ?? '',
        ];
    }

    public function toResponse($request)
    {
        $fileName = time().'_direct_debit' . '.xlsx';
        return Excel::download($this, $fileName)->deleteFileAfterSend(true);
    }
}

