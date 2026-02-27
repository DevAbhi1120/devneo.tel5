<?php

namespace App\Exports;

use Illuminate\Contracts\Support\Responsable;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Facades\Excel;

class CheckListExport implements FromArray, WithHeadings, Responsable
{
    protected $checklist;

    public function __construct($checklist)
    {
        $this->checklist = $checklist;
    }

    public function headings(): array
    {
        return [
            'Employee First Name',
            'Employee last Name',
            'Date',
            'Survey First Name',
            'Survey last Name',
            'Survey Date',
        ];
    }

    public function array(): array
    {
        $data = [];

        foreach ($this->checklist as $row) {
            $data[] = [
                'Employee First Name' => $row->user->first_name ?? '',
                'Employee Last Name' => $row->user->last_name ?? '',
                'Date' => \Carbon\Carbon::parse($row->emp_date)->format('d-m-Y'),
                'Survey First Name' => $row->completed_by_first_name,
                'Survey Last Name' => $row->completed_by_last_name,
                'Survey Date' => \Carbon\Carbon::parse($row->completed_by_date)->format('d-m-Y'),
            ];
        }

        return $data;
    }

    public function toResponse($request)
    {
        $fileName = time() . '_checklist.xlsx';
        return Excel::download($this, $fileName)->deleteFileAfterSend(true);
    }
}
