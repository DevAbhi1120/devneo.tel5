<?php

namespace App\Exports;

use App\Models\UserDocuments;
use Illuminate\Support\Collection;
use Illuminate\Contracts\Support\Responsable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Illuminate\Http\Response;

class DocumentExport implements FromCollection, WithHeadings, WithMapping, Responsable
{
    protected $combinedRecords;

    public function __construct($combinedRecords)
    {
        return $this->combinedRecords = $combinedRecords;
    }
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return $this->combinedRecords;
    }
    public function headings(): array
    {
        return [            
            'TITLE',
            'TYPE',
            'EMPLOYEE NAME',
            'DATE',
            'ATTACHMENT',
        ];
    }
    public function map($row): array
    {
    
        return [
            $row->title ?? '',
            $row->type ?? '',
            $row->employee_name,
            $row->date,
            $row->attachment,            
        ];
    }

    public function toResponse($request)
    {
        $fileName = time().'_document' . '.xlsx';
        return Excel::download($this, $fileName)->deleteFileAfterSend(true);
    }

}
