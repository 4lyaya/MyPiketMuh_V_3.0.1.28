<?php

namespace App\Exports;

use App\Models\Teacher;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class TeachersExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Teacher::select(
            'id',
            'name',
            'phone',
            'status',
            'alamat'
        )->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nama',
            'Telepon',
            'Status',
            'Alamat'
        ];
    }
}
