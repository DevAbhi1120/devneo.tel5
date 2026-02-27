<?php

namespace App\Exports;

use App\Models\Timesheets;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class TimesheetExport implements FromCollection, WithHeadings
{
    protected $id;
    public function __construct($id = null){
        $this->id = $id;
    }

    public function collection(){
        $query = Timesheets::select('timesheets.*', 'timesheet_daily_summaries.tid', 'timesheet_daily_summaries.project_id', 'projects.project_number')
            ->leftJoin('timesheet_daily_summaries', 'timesheets.id', '=', 'timesheet_daily_summaries.tid')
            ->leftJoin('projects', 'timesheet_daily_summaries.project_id', '=', 'projects.id')
            ->with('user', 'employees', 'contract', 'daily_summary.project', 'details', 'user');
        if(Auth::user()->roles[0]->name != 'Account'){
            if ($this->id) {
                $query = $query
                    ->where('timesheet_daily_summaries.project_id', $this->id)
                    ->where('timesheets.payment_status', 1);
            }
        }
        $role = Auth::user()->roles->first()->name;
        if ($role != 'Account Administrator' && $role != 'Administrator' && $role != 'Human Resource Manager' && $role != 'Account' && $role != 'Project Engineer') {
            $query = $query->where(function ($query) {
                $query->where('timesheets.assigned_to', Auth::id());
            });
        }
        $query = $query->orderBy('timesheets.id', 'desc');
        return $query->get()->map(function ($item) {
            $statusLabel = match ((int)$item->status) {
                0 => 'PENDING',
                1 => 'APPROVED',
                2 => 'REJECTED',
                default => '',
            };
            $projectNumber = optional($item->daily_summary->first()?->project)->project_number ?? '';
            return [
                'Timesheet Submitted'    => \Carbon\Carbon::parse($item->created_at)->format('d-m-Y'),
                'Employee Name'          => $item->employees->name ?? '',
                'Timesheet Date'         => \Carbon\Carbon::parse($item->timesheet_date)->format('d-m-Y'),
                'Status'                 => $statusLabel,
                'Assigned To'            => $item->user->name ?? '',
                'Project Number'         => $projectNumber,
                'Payment Status'         => $item->payment_status ? 'Paid' : 'Unpaid',
                'Comments'               => $item->reject_reason ?? '',
            ];
        });
    }

    public function headings(): array {
        return [
            'Timesheet Submitted',
            'Employee Name',
            'Timesheet Date',
            'Status',
            'Assigned To',
            'Project Number',
            'Payment Status',
            'Comments',
        ];
    }
}