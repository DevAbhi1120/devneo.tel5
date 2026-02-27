<?php

namespace App\Exports;

use App\Models\Leaves;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class LeaveExport implements FromCollection, WithHeadings
{
    protected $id;
    public function __construct($id = null){
        $this->id = $id;
    }

    public function collection()
    {
        $user = Auth::user();
        if (Auth::user()->roles->first()->name === 'Account Administrator' || Auth::user()->roles->first()->name === 'Administrator' || Auth::user()->roles->first()->name === 'Account' || Auth::user()->roles->first()->name === 'Construction Manager') {
            $query = Leaves::with('certificates')
                ->where('is_publish', 1);
        } elseif( Auth::user()->roles->first()->name === 'Human Resource Manager'){
            $query = Leaves::with('certificates')
                ->whereIn('status', [2, 4]);
        } elseif( Auth::user()->roles->first()->name === 'HSEQ Officer' || Auth::user()->roles->first()->name === 'Contract Administrator'){
            $query = Leaves::with('certificates')->where('user_id',Auth::user()->id);
        } elseif( Auth::user()->roles->first()->name === 'Field Staff'){
            $query = Leaves::with('certificates');
        } elseif( Auth::user()->roles->first()->name === 'Supervisor'){
            $query = Leaves::with('certificates');
        } elseif( Auth::user()->roles->first()->name === 'Project Engineer'){
            $query = Leaves::with('certificates')->where('is_publish', 1);
        } else {
            $query = Leaves::with('certificates')
                ->where('assigned_to', Auth::user()->id)
                ->where('is_publish', 1);
        }
        return $query->get()->map(function ($item) {
            if($item->leave_type == 1){
                $leave_type_value                    = 'Annual Leave';
            }else if($item->leave_type == 2){
                $leave_type_value                    = 'Personal Leave';
            }else if($item->leave_type == 3){
                $leave_type_value                    = 'Carers Leave';
            }else if($item->leave_type == 4){
                $leave_type_value                    = 'Leave Without Pay';
            }
            $status = ($item->status == 0) ? "Pending" : (($item->status == 1) ? "Amended" : (($item->status == 2) ? "Approved" : (($item->status == 3) ? "Rejected" : (($item->status == 4) ? "Processed" : ""))));
            return [
                
                'Employee Name'      => getUserName($item->user_id) ?? '',
                'Type Of Leave'         => $leave_type_value ?? '',
                'Leave Start Date'   => \Carbon\Carbon::parse($item->leave_date)->format('d-m-Y') ?? '',
                'Return Date'     => \Carbon\Carbon::parse($item->leave_return_date)->format('d-m-Y') ?? '',
                'No. Of Leave Days'   => $item->no_of_days ?? '',
                'Assigned To'        => getUserName($item->assigned_to) ?? '',
                'Comments' => trim(html_entity_decode(strip_tags($item->message))) ?? '',
                'Status'             => $status ?? '',
                'Date Recieved'      => $item->apply_date ?? '',
            ];
        });
    }

    public function headings(): array {
        return [
            
            'Employee Name',
            'Type Of Leave',
            'Leave Start Date',
            'Return Date',
            'No. Of Leave Days',
            'Assigned To',
            'Comments',
            'Status',
            'Date Recieved',
        ];
    }
}
