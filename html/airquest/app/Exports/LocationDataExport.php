<?php

namespace App\Exports;

use App\Models\LocationDataModel;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class LocationDataExport implements FromCollection, WithHeadings
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        return $this->data;
    }

    public function headings(): array
    {
        return [
            'Timestamp',
            'AQI value (US)',
            'Humidity (%)' ,
            'Temperature (ºC)',
            'atmospheric pressure (hPa)',
            'wind speed (m/s)',
            'wind direction (°)',
            'Image title',
            'Photographer',
            'Checkpoint name',
        ];
    }
}
