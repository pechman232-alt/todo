<?php

namespace App\Exports;

use App\Models\TripRequest;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class TripRequestExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return TripRequest::select(
            'id',
            'department',
            'request_date',
            'request_time',
                'time_out',
    'time_return',
            'purpose',
            'remark',
            'status',
            'image_in_path',
            'image_out_path'
        )->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Department',
            'Date',
            'Time',
                'time_out',
    'time_return',
            'Purpose',
            'Remark',
            'Status',
            'Image In',
            'Image Out'
        ];
    }
}
