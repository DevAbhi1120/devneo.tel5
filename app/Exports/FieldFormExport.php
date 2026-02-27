<?php

namespace App\Exports;

use App\Models\Documents;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class FieldFormExport implements FromCollection, WithHeadings
{
    protected $id;
    public function __construct($id = null){
        $this->id = $id;
    }

    public function collection()
    {
        $userRoleId = Auth::user()->roles->first()->id;
        if ($userRoleId == 1) { 
            $query = Documents::query();
        } elseif ($userRoleId == 7) { 
            $query = Documents::where('user_id', Auth::id());
        } else {
            $query = Documents::where('user_id', Auth::id());
        }
        $query = $query->orderBy('documents.id', 'desc');
        return $query->get()->map(function ($item) {
            return [
                'Document Title' => $item->document_title ?? '',
                'Document Type'  => getDocumentType($item->document_type) ?? '',
                'Date Submitted' => \Carbon\Carbon::parse($item->date_submitted)->format('d-m-Y') ?? '',
                'Job No'         => getJobCode($item->job_number) ?? '',
                'Notes'          => strip_tags($item->notes) ?? '',
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Document Title',
            'Document Type',
            'Date Submitted',
            'Job No',
            'Notes',
        ];
    }
}