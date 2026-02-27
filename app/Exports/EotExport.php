<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Illuminate\Contracts\Support\Responsable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Projects;

class EotExport implements FromCollection, WithHeadings, WithMapping, Responsable
{
    protected $eot;

    public function __construct($eot)
    {
        $this->eot = $eot;
    }

    public function collection(): Collection
    {
        return $this->eot;
    }

    public function headings(): array
    {
        return [
            'ID',
            'PROJECT NAME',
            'PRINCIPAL',
            'NEO EOT NO',
            'CASE OF DELAY',
            'NUMBER OF DAY',
            'ORIGINAL DATE PRACTICAL COMPLETION',
            'REVISED DATE PRACTICAL COMPLETION',
            'IS VARIATION',
            'VARIATION NO',
            'NAME',
            'TITLE',
            'USER SIGNATURE',
            'CLIENT REPRESENTATIVE',
            'SIGNED',
            'APPROVE DAYS',
            'DATE OF APPROVAL',
            'CREATED BY',
            'UPDATED BY',
            'STEP',
            'STATUS'
        ];
    }

    public function map($row): array
    {
        // Format status
        $status = match($row->status) {
            1, 7 => 'Pending Approval',
            2 => 'Approved',
            3 => 'Processed',
            4 => 'Paid',
            5 => 'Overdue',
            6 => 'Part-Paid',
            default => 'Unknown',
        };
        $projectName = getProjectName($row->project_id);
        $userName = getUserName($row->created_by);
        return [
            $row->id,
            $projectName,
            $row->principal,
            $row->neo_eot_no,
            strip_tags($row->case_of_delay),
            $row->number_of_day,
            $row->original_date_practical_completion ? Carbon::parse($row->original_date_practical_completion)->format('d-m-Y') : '',
            $row->revised_date_practical_completion ? Carbon::parse($row->revised_date_practical_completion)->format('d-m-Y') : '',
            $row->is_variation,
            $row->variation_no,
            $row->name,
            $row->title,
            $row->user_signature,
            $row->client_representative,
            $row->signed,
            $row->approve_days,
            $row->date_of_apporoval ? Carbon::parse($row->date_of_apporoval)->format('d-m-Y') : '',
            $row->created_by,
            $userName,
            $row->step,
            $status,
        ];
    }

    public function toResponse($request)
    {
        // Make sure $eot is passed correctly
        $projectId = $this->eot->first()->project_id ?? null;
        $project = $projectId ? Projects::find($projectId) : null;
        $fileName = ($project->project_number ?? 'project') . '_eot.xlsx';

        return Excel::download($this, $fileName)->deleteFileAfterSend(true);
    }
}
