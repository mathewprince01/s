<?php

namespace App\Exports;

use App\Models\prescription;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class RevenueExport implements FromCollection, WithHeadings, WithMapping
{
    public $prescription;
    public function __construct($prescription)
    {
        return $this->prescription = $prescription;
    }

    public function collection()
    {
        return prescription::all();
    }

    public function map($prescription): array
    {
        return
        [
            $prescription->appointment->patient->full_name,
            $prescription->status,
            $prescription->total_amount
        ];
    }

    public function headings(): array
    {
        return
        [
            'Patient_name',
            'Payment_status',
            'Total_revenue'
        ];
    }
}
