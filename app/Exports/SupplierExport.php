<?php

namespace App\Exports;
use Illuminate\Contracts\Support\Responsable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class SupplierExport implements FromCollection, WithHeadings, WithMapping, Responsable
{
    protected $supplier;
    public function __construct($supplier)
    {
        return $this->supplier = $supplier;
    }

    public function collection()
    {
        return $this->supplier;
    }

     public function getPaymentTerms(){
        return \App\Models\Settings::where('key', 'payment_term_day')
            ->pluck('value', 'id')
            ->toArray();
   }

    public function headings(): array
    {
        return [
            'CATEGORY',
            'BUSINESS NAME',
            'EMAIL',
            'PHONE',
            'ABN',
            'ADDRESS',
            'ACCOUNT EMAIL ADDRESS',
            'BANK NAME',
            'BSB NO.',
            'ACCOUNT NUMBER',
            'ACCOUNT NAME',
            'PAYMENT TERMS',
            'NOTES',
            'SUPPLIER RANK'
        ];
    }

    public function map($row): array
    {
        $rank = $row->supplier_rank;

            $paymentTerms = $this->getPaymentTerms();
            $rawTerm = $paymentTerms[$row->payment_term] ?? '';

            $paymentTermName = '';

            if ($rawTerm !== '') {
                $value = trim($rawTerm);

                // If contains EOM → keep as is
                if (stripos($value, 'EOM') !== false) {
                    $paymentTermName = $value;
                }
                // If numeric → add Day / Days
                elseif (is_numeric($value)) {
                    $paymentTermName = $value . ' ' . ($value == 1 ? 'Day' : 'Days');
                }
                // Fallback
                else {
                    $paymentTermName = $value;
                }
            }


        if($rank == 1) {
            $rank_name = "Do not use";
        } elseif($rank == 2) {
            $rank_name = "Use with caution";
        }elseif($rank == 3) {
            $rank_name = "Satisfactory";
        } else {
            $rank_name = "";
        }
        return [
            $row->supplierNominateCategory->name ?? '',
            $row->supplier_name ?? '',
            $row->supplier_email ?? '',
            $row->supplier_phone ?? '',
            $row->supplier_abn ?? '',
            $row->supplier_address ?? '',
            $row->supplier_bank_email ?? '',
            $row->supplier_bank_name ?? '',
            $row->supplier_bsb_no ?? '',
            $row->supplier_account_number ?? '',
            $row->supplier_account_name ?? '',
            $paymentTermName,
            strip_tags($row->supplier_notes) ?? '',
            $rank_name,
        ];
    }

    public function toResponse($request)
    {
        $fileName = time().'_supplier' . '.xlsx';
        return Excel::download($this, $fileName)->deleteFileAfterSend(true);
    }
}

