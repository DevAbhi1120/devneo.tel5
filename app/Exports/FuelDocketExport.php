<?php

namespace App\Exports;

use Illuminate\Contracts\Support\Responsable;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Facades\Excel;

class FuelDocketExport implements FromArray, WithHeadings, Responsable
{
    protected $fuelDocket;

    public function __construct($fuelDocket)
    {
        $this->fuelDocket = $fuelDocket;
    }

    public function headings(): array
    {
        return [
            'NAME',
            'EMAIL',
            'DATE OF PURCHASE',
            'TIME OF PURCHASE',
            'NAME ON CARD',
            'CARD LAST DIGIT',
            'SUPPLIER ID',
            'SERVICE STATION LOCATION',
            'NOTES',
            'PROJECT NUMBER',
            'ASSET FILLED',
            'ASSET NUMBER',
            'REGISTRATION NUMBER',
            'FUEL TYPE',
            'LITRES',
            'COST',
            'ODOMETER READING',
        ];
    }

    public function array(): array
    {
        $data = [];

        foreach ($this->fuelDocket as $row) {
            $supplier_name = get_suplier_name_by_id($row->supplier_id);
            $project_name = getProjectName($row->project_id);

            $details = json_decode($row->purchase_details, true);

            if (is_array($details) && count($details) > 0) {
                foreach ($details as $item) {
                    $data[] = [
                        $row->name ?? '',
                        $row->email ?? '',
                        $row->date_of_purchase ?? '',
                        $row->time_of_purchase ?? '',
                        $row->name_on_card ?? '',
                        $row->card_last_digit ?? '',
                        $supplier_name ?? '',
                        strip_tags($row->service_station_location) ?? '',
                        // $project_name ?? '',
                        // $row->asset_filled ?? '',
                        // $row->asset_number ?? '',
                        // $row->registration_number ?? '',
                        $row->notes ?? '',
                        getProjectName($item['project_number'] ?? null) ?? '',
                        $item['asset_filled'] ?? '',
                        $item['asset_number'] ?? '',
                        $item['registration_number'] ?? '',
                        $item['fuel_type'] ?? '',
                        $item['litres'] ?? '',
                        $item['cost'] ?? '',
                        $item['odometer_reading'] ?? '',
                    ];
                }
            } else {
                $data[] = [
                    $row->name ?? '',
                    $row->email ?? '',
                    $row->date_of_purchase ?? '',
                    $row->time_of_purchase ?? '',
                    $row->name_on_card ?? '',
                    $row->card_last_digit ?? '',
                    $supplier_name ?? '',
                    strip_tags($row->service_station_location) ?? '',
                    $project_name ?? '',
                    $row->asset_filled ?? '',
                    $row->asset_number ?? '',
                    $row->registration_number ?? '',
                    $row->notes ?? '',
                    '', '', '', '',
                ];
            }
        }

        return $data;
    }

    public function toResponse($request)
    {
        $fileName = time() . '_fuel_docket.xlsx';
        return Excel::download($this, $fileName)->deleteFileAfterSend(true);
    }
}
