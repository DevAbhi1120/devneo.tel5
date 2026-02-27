<?php
namespace App\Exports;

use Illuminate\Support\Collection;
use Illuminate\Contracts\Support\Responsable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Carbon\Carbon;
use App\Models\Projects;
use Maatwebsite\Excel\Facades\Excel;

class VariationExport implements FromCollection, WithHeadings, WithMapping, Responsable
{
    protected $variation;

    public function __construct($variation)
    {
        $this->variation = $variation;
    }

    public function collection(): Collection
    {
        return $this->variation;
    }

    public function headings(): array
    {
        return [
            'ID',
            'PROJECT ID',
            'PRINCIPAL',
            'NEO VAR NO',
            'CLIENT VAR NO',
            'SEP PORTION',
            'RFI REF NO',
            'DESCRIPTION',
            'TOTAL VARIATION CLAIM',
            'APPROVED VALUE',
            'EOT NO',
            'CLAIM NO',
            'NUMBER OF DAY',
            'SUPERVISION RECOVERY',
            'SUPERVISION RECOVERY ABOVE',
            'PREPARED BY',
            'USER SIGNATURE',
            'DATE APPROVAL',
            'CREATED BY',
            'UPDATED BY',
            'STEP',
            'STATUS',
        ];
    }

    public function map($row): array
    {
        // Status mapping
        if (request()->is('api/*')) {
            $status = $row->status;
        } else {
            switch ($row->status) {
                case 1: $status = 'Pending'; break;
                case 2: $status = 'Approved'; break;
                case 3: $status = 'Processed'; break;
                case 4: $status = 'Paid'; break;
                case 5: $status = 'Overdue'; break;
                case 6: $status = 'Part-Paid'; break;
                case 7: $status = 'Pending'; break;
                default: $status = 'Unknown';
            }
        }
        $projectName = getProjectName($row->project_id);
        $userName = getUserName($row->created_by);
        return [
            $row->id,
            $projectName,
            $row->principal,
            $row->neo_var_no,
            $row->client_var_no,
            $row->sep_portion,
            $row->rfi_ref_no,
            strip_tags($row->variation_description_location),
            $row->total_variation_claim,
            $row->approved_value ?? '',
            $row->eot_no ?? 'N/A',
            $row->claim_no,
            $row->number_of_day,
            $row->supervison_recovery,
            $row->supervison_recovery_above,
            $row->prepared_by,
            $row->user_signature,
            $row->date_approval ? Carbon::parse($row->date_approval)->format('d-m-Y') : '',
            $userName,
            $row->updated_by,
            $row->step,
            $status,
        ];
    }

    public function toResponse($request)
    {
        $project  = Projects::find($this->variation->first()->project_id ?? null);
        $fileName = ($project ? $project->project_number : 'project') . '_variation.xlsx';

        return Excel::download($this, $fileName)->deleteFileAfterSend(true);
    }
}
