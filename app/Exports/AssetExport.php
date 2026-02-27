<?php



namespace App\Exports;



use App\Models\Assets;

use Illuminate\Support\Collection;

use Illuminate\Contracts\Support\Responsable;

use Maatwebsite\Excel\Concerns\FromCollection;

use Maatwebsite\Excel\Concerns\WithHeadings;

use Maatwebsite\Excel\Concerns\WithMapping;

use Illuminate\Http\Response;



class AssetExport implements FromCollection, WithHeadings, WithMapping, Responsable

{

    protected $asset;



    public function __construct($asset)

    {

        return $this->asset = $asset;

    }

    /**

    * @return \Illuminate\Support\Collection

    */

    public function collection()

    {

        return $this->asset;

    }

    public function headings(): array

    {

        return [

            'ASSET TYPE',

            'ASSET CAPACITY',

            'ASSET CODE',

            'YEAR OF MANUFACTURE',

            'MAKE OF ASSET',

            'MODEL OF ASSET',

            'ASSET DESCRIPTION',

            'REGISTRATION NUMBER',

            'REGISTRATION EXPIRY DATE',

            'UNIT',

            'RATE',

            'ASSET NOTES'

        ];

    }

    public function map($row): array

    {

        $registration_expiry_date = '';

        if (!empty($row->registration_expiry_date) && $row->registration_expiry_date != '0000-00-00') {

            $registration_expiry_date =  \Carbon\Carbon::parse($row->registration_expiry_date)->format('d-m-Y');

        }

        return [

            $row->type->name ?? '',

            $row->capacity->name ?? '',

            $row->asset_code ?? '',

            $row->year_of_manufacture ?? '',

            $row->make_of_asset ?? '',


            $row->model_of_asset ?? '',

            $row->asset_name ?? '',

            $row->registration_number ?? '',

            $registration_expiry_date ?? '',

            $row->units->name ?? '',

            '$'.$row->rate ?? '',

            strip_tags(html_entity_decode($row->asset_description ?? '')) ?? '',

        ];

    }



    public function toResponse($request)

    {

        $fileName = time().'_asset' . '.xlsx';

        return Excel::download($this, $fileName)->deleteFileAfterSend(true);

    }



}

