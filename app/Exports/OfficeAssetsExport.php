<?php

namespace App\Exports;

use App\Models\OfficeAssets;
use Illuminate\Support\Collection;
use Illuminate\Contracts\Support\Responsable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Illuminate\Http\Response;

class OfficeAssetsExport implements FromCollection, WithHeadings, WithMapping, Responsable
{
    protected $office_assets;

    public function __construct($office_assets)
    {
        return $this->office_assets = $office_assets;
    }
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return $this->office_assets;
    }
    public function headings(): array
    {
        return [            
            'ASSET TYPE',
            'ASSET ID',
            'STATUS',
            'ASSIGNED TO',
            'DATE RECIEVED',
            'DATE RETURNED',
            'NOTES',
        ];
    }
    public function map($row): array
    {

        return [
            $row->officeAssetType->name ?? '',
            $row->asset_id ?? '',
            $row->status,
            $row->employee_name,
            $row->date_to_employee,
            $row->date_to_employee, 
            $row->notes,            
        ];
    }

    public function toResponse($request)
    {
        $fileName = time().'_document' . '.xlsx';
        return Excel::download($this, $fileName)->deleteFileAfterSend(true);
    }

}
