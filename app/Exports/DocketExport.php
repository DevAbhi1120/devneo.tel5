<?php

namespace App\Exports;

use App\Models\Dockets;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class DocketExport implements FromCollection, WithHeadings
{
    protected $id;
    public function __construct($id = null){
        $this->id = $id;
    }

    public function collection(){
        $userRoleId = Auth::user()->roles->first()->id;
        if ($userRoleId == 1 || $userRoleId == 10 || $userRoleId == 3) { 
            $query = Dockets::with('supplier_name', 'sub_contractors.sub_business_name', 'assigned_to');
        } elseif ($userRoleId == 7 || $userRoleId == 9) { 
            $query = Dockets::where('manager_id', Auth::id())
                ->orWhere('created_by', Auth::id())
                ->with('supplier_name', 'sub_contractors.sub_business_name', 'assigned_to');
        } else {
            $query = Dockets::where('created_by', Auth::id())
                ->with('supplier_name', 'sub_contractors.sub_business_name', 'assigned_to');
        }
        $query = $query->orderBy('dockets.id', 'desc');
        return $query->get()->map(function ($item) {
            if($item->job_code == 1){
                $job_code_value                    = 'PSV001';
            } else if($item->job_code == 2){
                $job_code_value                    = 'PSV002';
            } else if($item->job_code == 3){
                $job_code_value                    = 'PSV003';
            } else if($item->job_code == 4){
                $job_code_value                    = 'PSV004';
            } else if($item->job_code == 5){
                $job_code_value                    = 'PSV005';
            }
            
            return [
                'Docket Date'           => \Carbon\Carbon::parse($item->docket_date)->format('d-m-Y'),
                'Docket Number'         => $item->docket_number ?? '',
                'Supplier'         => $item->supplier_name->name ?? '',
                'Cartage Provider' => optional($item->sub_contractors->sub_business_name)->name ?? '',
                'Category'              => $item->category ?? '',
                'Project No.'           => $item->project_number ? getProjectNumber($item->project_number) : 'Null',
                'Project Name'         => $item->project_number ? getProjectName($item->project_number) : 'Null',
                'Notes'                  => $item->notes ?? '',
                'Cost Code'             => $job_code_value ?? '',
                'Submitted Date'        => \Carbon\Carbon::parse($item->submitted_date)->format('d-m-Y'),
                'Assigned To'           => $item->assigned_to->name ?? '',
            ];
        });
    }

    public function headings(): array {
        return [
            'Docket Date',
            'Docket Number',
            'Supplier',
            'Cartage Provider',
            'Category',
            'Project No.',
            'Project Name',
            'Notes',
            'Cost Code',
            'Submitted Date',
            'Assigned To',
        ];
    }
}