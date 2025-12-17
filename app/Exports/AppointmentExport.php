<?php

namespace App\Exports;

use App\Models\appointment;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class AppointmentExport implements FromCollection, WithHeadings, WithMapping
{
    public $appointment;
    public function __construct($appointment)
    {
        return $this->appointment = $appointment;
    }

    public function collection()
    {
        return appointment::all();
    }
    public function map($appointment): array
    {

        return [
            $appointment->doctor->doctor_id,
            $appointment->doctor->name,
            $appointment->doctor->specialization,
            $appointment->time,
            $appointment->patient->full_name,
            $appointment->status

        ];
    }
    public function headings(): array
    {
        return [
            'Doctor_id',
            'Doctor_name',
            'Specialization',
            'Time',
            'Patient',
            'Status'
        ];
    }

}
