<?php

namespace App\Exports;

use Illuminate\Contracts\Support\Responsable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Projects;

class PlantExport implements FromCollection, WithHeadings, WithMapping, Responsable
{
    protected $plant;

    public function __construct($plant)
    {
        $this->plant = $plant;
    }

    public function collection()
    {
        return $this->plant;
    }

    public function headings(): array
    {
        return [
            'ID',
            'PROJECT ID',
            'BELONGS TO',
            'PLANT ID',
            'PLANT NAME',
            'MAKE',
            'MODEL',
            'DATE COMMENCED',
            'RATE INC GST',
            'RATE EXC GST',
            'PHOTO',
            'NOTES',
            'CREATED BY',
            'STATUS'
        ];
    }
    
    public function map($row): array
    {
        $status = match($row->status) {
            1, 7 => 'Pending',
            2 => 'Approved',
            3 => 'Processed',
            4 => 'Paid',
            5 => 'Overdue',
            6 => 'Part-Paid',
            default => 'Unknown',
        };
        $userName = getUserName($row->created_by);
        $projectName = getProjectName($row->project_id);
        return [
            $row->id,
            $projectName,
            getPlantBelongTo($row->belong_to),
            $row->plant_id,
            $row->plant_name,
            $row->plant_make,
            $row->plant_model,
            $row->date_commenced ? Carbon::parse($row->date_commenced)->format('d-m-Y') : '',
            $row->rate_inc_gst,
            $row->rate_exc_gst,
            $row->photo,
            $row->notes,
            $userName,
            $status,
        ];
    }

    public function toResponse($request)
    {
        $projectId = $this->plant->first()->project_id ?? null;
        $project = $projectId ? Projects::find($projectId) : null;
        $fileName = ($project->project_number ?? 'project') . '_plant.xlsx';

        return Excel::download($this, $fileName)->deleteFileAfterSend(true);
    }
}


