<?php

namespace App\Exports;

use App\Models\UserTrainingRegister;
use Illuminate\Support\Collection;
use Illuminate\Contracts\Support\Responsable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Illuminate\Http\Response;
use Carbon\Carbon;
class TrainingExport implements FromCollection, WithHeadings, WithMapping, Responsable
{
    protected $allCertificates;

    public function __construct($allCertificates)
    {
        return $this->allCertificates = $allCertificates;
    }
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return $this->allCertificates;
    }
    public function headings(): array
    {
        return [            
            'UPLOADED DATE',            
            'EMPLOYEE NAME',
            'CATEGORY',
            'FILE',
            'EXPIRY DATE',
        ];
    }
    public function map($row): array
    {
    
        return [
            optional(Carbon::parse($row->created_at))->format('d-m-Y') ?? '',
            $row->employee_name ?? '',
            $row->category,
            $row->training_file,
            $row->expiry_date,            
        ];
    }

    public function toResponse($request)
    {
        $fileName = time().'_training' . '.xlsx';
        return Excel::download($this, $fileName)->deleteFileAfterSend(true);
    }

}
