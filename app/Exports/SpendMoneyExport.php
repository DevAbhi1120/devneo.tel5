<?php

// namespace App\Exports;
// use Illuminate\Contracts\Support\Responsable;
// use Maatwebsite\Excel\Concerns\FromCollection;
// use Maatwebsite\Excel\Concerns\WithHeadings;
// use Maatwebsite\Excel\Concerns\WithMapping;

// class SpendMoneyExport implements FromCollection, WithHeadings, WithMapping, Responsable
// {
//     protected $spendMoneyList;
//     public function __construct($spendMoneyList)
//     {
//         return $this->spendMoneyList = $spendMoneyList;
//     }

//     public function collection()
//     {
//         return $this->spendMoneyList;
//     }

//     public function headings(): array
//     {
//         return [
//             'TRANSACTION DATE',
//             'SUPPLIER NAME',
//             'DETAILS',
//             'PAYMENT DUE DATE',
//             'VALUE INC GST',
//             'VALUE EXC GST',
//             'CODE NAME',
//         ];
//     }

//     public function map($row): array
//     {

//         $supplier_name = "";
//         if($row->supplier) {
//             $supplier_name = getSupplierName($row->supplier);
//         }

//         return [
//             $row->transaction_date ?? '',
//             $supplier_name,
//             $row->detail ?? '',
//             $row->payment_date ?? '',
//             $row->value ?? '',
//             $row->value_ex_gst ?? '',
//             $row->code_name ?? '',
//         ];
//     }

//     public function toResponse($request)
//     {
//         $fileName = time().'_spend_money' . '.xlsx';
//         return Excel::download($this, $fileName)->deleteFileAfterSend(true);
//     }
// }

