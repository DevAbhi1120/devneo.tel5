<?php

namespace App\Exports;

use App\Models\Project;
use Illuminate\Support\Collection;
use Illuminate\Contracts\Support\Responsable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Illuminate\Http\Response;
use Maatwebsite\Excel\Facades\Excel;

class ClaimProgressSummaryExport implements FromCollection, WithHeadings, WithMapping, Responsable
{
    protected $project;

    public function __construct($project)
    {
        $this->project = $project;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection(): Collection
    {
        return $this->project->pricing_schedules()->get();
    }

    public function headings(): array
    {
        return [
            'ITEM',
            'DESCRIPTION',
            'QTY',
            'UNIT',
            'RATE',
            'AMOUNT',
            'CODE',
            'CLAIM TO DATE',
            'CLAIM TOTAL',
            'QTY REMAINING',
            'CLAIM DATE',
            'CLAIM NUMBER',
            'CLAIM PERIOD',
            'VALUE INC GST',
            'VALUE EXC GST',
            'GST',
            'DUE DATE',
            'INVOICE NO',
            'AMOUNT PAID',
            'CREATED BY',
            'STATUS',
        ];
    }

    public function map($row): array
    {
        $margin = getProjectCodeMargin($row->code);

        if (!empty($margin)) {
            $percentage = 100 - $margin;
            $qty_remaining = $margin . '%';
        } else {
            $percentage = 100;
            $qty_remaining = '-';
        }

        $claim_total = calculateClaimPercentage($row->amount, $percentage);

        // ✅ Status conversion
        $status = '';
        if ($row->status == 1) {
            $status = 'Pending';
        } elseif ($row->status == 2) {
            $status = 'Paid';
        } elseif ($row->status == 3) {
            $status = 'Part-Paid';
        }
        $userName = getUserName($row->created_by);
        return [
            $row->item,
            $row->description,
            $row->qty,
            $row->unit,
            $row->rate,
            $row->amount,
            $row->code,
            $percentage . '%',
            $claim_total,
            $qty_remaining,
            !empty($row->claim_date) ? \Carbon\Carbon::parse($row->claim_date)->format('d-m-Y') : '',
            $row->claim_number,
            $row->claim_period,
            $row->value_inc_gst,
            $row->value_exc_gst,
            $row->gst,
            !empty($row->due_date) ? \Carbon\Carbon::parse($row->due_date)->format('d-m-Y') : '',
            $row->invoice_no,
            $row->amount_paid,
            $userName,
            $status,
        ];
    }

    public function toResponse($request)
    {
        $fileName = $this->project->name . '_claim_progress_summary.xlsx';
        return Excel::download($this, $fileName)->deleteFileAfterSend(true);
    }
}
