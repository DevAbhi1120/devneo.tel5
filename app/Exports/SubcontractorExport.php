<?php

namespace App\Exports;

use App\Models\SubContractors;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Str;

class SubcontractorExport implements FromCollection, WithHeadings
{
    protected $id;
    public function __construct($id = null){
        $this->id = $id;
    }

    public function collection()
    {
        $userRoleId = Auth::user()->roles->first()->id;
        if ($userRoleId == 1) { 
            $query = SubContractors::with('sub_business_name','sub_work_type');
        } elseif ($userRoleId == 7) { 
            $query = SubContractors::where('manager_id', Auth::id())
                ->orWhere('created_by', Auth::id())
                ->with('sub_business_name','sub_work_type');
        } else {
            $query = SubContractors::where('created_by', Auth::id())
                ->with('sub_business_name','sub_work_type');
        }

        $query = $query->orderBy('sub_contractors.id', 'desc');
        return $query->get()->map(function ($item) {
            if(isset($item->business_name) && $item->business_name == 57){
                $business_name = Str::title($item->business_name_other ?? '');
            } else {
                $business_name = Str::title($item->business_name ?? '');
            }

            if($item->is_docket == 1){
                $is_docket = 'Yes';
            } elseif($item->is_docket == 0){
                $is_docket = 'No';
            } else {
                $is_docket = 'Invalid Value';
            }
            return [
                'Business Name'         => $business_name,
                'Representative Name'     => $item->rep_name,
                'Subcontractor Asset Id'=> Str::title($item->subcontractor_asset_id),
                'Type Of Work'          => $item->sub_work_type->name ?? '',
                'Dockets Required'      => $is_docket,
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Business Name',
            'Repersentive Name',
            'Subcontractor Asset Id',
            'Type Of Work',
            'Dockets Required',
        ];
    }
}