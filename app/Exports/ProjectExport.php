<?php

namespace App\Exports;

use Illuminate\Contracts\Support\Responsable;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Facades\Excel;

class ProjectExport implements FromArray, WithHeadings, Responsable
{
    protected $project;

    public function __construct($project)
    {
        $this->project = $project;
    }

    public function headings(): array
    {
        return [
            'Project Name',
            'Project Number',
            'Project Code',
            'Project Region',
            'Client Name',
            'Construction Manager',
            'Project Manager',
            'Supervisor',
            'Project Engineer',
            'Contract Admin',
            'Commencement Date',
            'Status'
        ];
    }

    public function array(): array
    {
        $data = [];
        foreach ($this->project as $row) {

            // ✅ Project Region mapping fix
            if ($row->project_region == 1) {
                $project_region = 'Metro & Hills';
            } elseif ($row->project_region == 2) {
                $project_region = 'North';
            } elseif ($row->project_region == 3) {
                $project_region = 'South';
            } elseif ($row->project_region == 4) {
                $project_region = 'Regional';
            } else {
                $project_region = '';
            }

            // ✅ Status mapping
            $status = 'Active';
            if ($row->status == 2) {
                $status = 'Pending';
            } elseif ($row->status == 3) {
                $status = 'Archive';
            } elseif ($row->status == 4) {
                $status = 'Defects Period';
            } elseif ($row->status == 5) {
                $status = 'Complete';
            }

            // ✅ Complete Data Array (Project Name added)
            $data[] = [
                'Project Name'              => $row->project_name ?? '',
                'Project Code'              => $row->project_code_id ?? '',
                'Project Number'            => $row->project_number ?? '',
                'Project Region'            => $project_region,
                'Client Name'               => $row->client->client_name ?? '',
                'Construction Manager'      => getUserName($row->construction_manager) ?? '',
                'Project Manager'           => getUserName($row->project_manager) ?? '',
                'Supervisor'                => getUserName($row->supervisor) ?? '',
                'Project Engineer'          => getUserName($row->project_engineer) ?? '',
                'Contract Admin'            => getUserName($row->contract_admin) ?? '',
                'Commencement Date'         => isset($row->commencement_date) 
                                                ? date('d-m-Y', strtotime($row->commencement_date)) 
                                                : '',
                'Status'                    => $status,
            ];
        }

        return $data;
    }

    // public function array(): array
    // {
    //     $data = [];
    //     foreach ($this->project as $row) {
    //         if($row->project_region == 1){
    //             $project_region = 'Metro & Hills';
    //         }elseif($row->project_region == 2){
    //             $project_region = 'North';
    //         }elseif($row->project_region == 3){
    //             $project_region = 'South';
    //         }elseif($row->project_region == 3){
    //             $project_region = 'Regional';
    //         }
    //         $status = 'Active';
    //         if($row->status == 2) {
    //             $status = 'Pending';
    //         } elseif($row->status == 3){
    //             $status = 'Archive';
    //         } elseif($row->status == 4){
    //             $status = 'Defects Period';
    //         } elseif($row->status == 5){
    //             $status = 'Complete';
    //         }

    //         $data[] = [
    //             'Project Code Id'           => $row->project_code_id ?? '',
    //             'Project Number'            => $row->project_number ?? '',
    //             'Project Region'            => $project_region ?? '',
    //             'Client Name'               => $row->client->client_name ?? '',
    //             'Project Manager'           => getUserName($row->project_manager) ?? '',
    //             'Supervisor'                => getUserName($row->supervisor) ?? '',
    //             'Project Engineer'          => getUserName($row->project_engineer) ?? '',
    //             'Contract Admin'            => getUserName($row->contract_admin) ?? '',
    //             'Construction Manager'      => getUserName($row->construction_manager) ?? '',
    //             'Commencement Date'         => isset($row->commencement_date) ? date('d-m-Y', strtotime($row->commencement_date)) : '',
    //             'Status'                    => $status,
    //         ];
    //     }

    //     return $data;
    // }

    public function toResponse($request)
    {
        $fileName = time() . '_project.xlsx';
        return Excel::download($this, $fileName)->deleteFileAfterSend(true);
    }
}
