<?php

namespace App\Exports;

use Illuminate\Contracts\Support\Responsable;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Facades\Excel;

class ClientExport implements FromArray, WithHeadings, Responsable
{
    protected $client;

    public function __construct($client)
    {
        $this->client = $client;
    }

    public function headings(): array
    {
        return [
            'Client Name',
            'ABN',
            'Phone',
            'Representative Name',
            'Representative Email',
            'Client Address',
            'Status',
            'Notes',
        ];
    }

    public function array(): array
    {
        $data = [];

        foreach ($this->client as $row) {
            $data[] = [
                'Client' => Str::title($row->client_name) ?? '',
                'ABN' => $row->client_abn ?? '',
                'Phone' => $row->client_phone,
                'Rep Name' => Str::title($row->client_representative),
                'Rep Email' => $row->client_rep_email,
                'Client Address' => $row->client_address,
                'Status' => $row->status ? 'Inactive' : 'Deactive',
                'Internal Note' => strip_tags($row->internal_note),
            ];
        }

        return $data;
    }

    public function toResponse($request)
    {
        $fileName = time() . '_client.xlsx';
        return Excel::download($this, $fileName)->deleteFileAfterSend(true);
    }
}
