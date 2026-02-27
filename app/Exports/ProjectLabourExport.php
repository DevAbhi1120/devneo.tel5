<?php

namespace App\Exports;

use App\Models\ProjectLabours;
use App\Models\ProjectRegions;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ProjectLabourExport implements FromCollection, WithHeadings
{
    protected $id;
    public function __construct($id = null){
        $this->id = $id;
    }

    public function collection()
    {
        $query   = ProjectLabours::with('employment','supplier','employer_position');
        
        // $query = Dockets::where(function($query) {
        //             $query->where('manager_id', Auth::id())
        //                 ->orWhere('created_by', Auth::id());
        //         })->with('supplier_name','sub_contractors.sub_business_name','assigned_to');

        $query = $query->orderBy('project_labours.id', 'desc');
        return $query->get()->map(function ($item) {

            $labourName = ProjectRegions::find($item->region_id);
            if ($labourName) {
                $labourName = $labourName->name;  
            } else {
                $labourName = "Unknown"; 
            }

            $user =   User::with('contract')->find($item->user_id);
            if($user){
                $name = $user->name;
                $rate = $user->contract->salary_rate;
            }else{
                $name = $item->name;
                $rate = $item->rate;
            }
            
            return [
                'Name'              => $name ?? '',
                'Employment Type'   => $item->employment->name ?? '',
                'Position'          => $item->employer_position->name ?? '',
                'Rate'              => $rate ?? '',
                'Region'            => $labourName ?? '',
                'Supplier'          => $item->supplier->name ?? '',
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Name',
            'Employment Type',
            'Position',
            'Rate',
            'Region',
            'Supplier'
        ];
    }
}