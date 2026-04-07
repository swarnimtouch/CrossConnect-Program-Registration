<?php

namespace App\Exports;

use App\Models\DoctorRegistration;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DoctorRegistrationExport implements FromCollection, WithHeadings, WithStyles
{
    protected $search;

    public function __construct($search = null)
    {
        $this->search = $search;
    }

    public function collection()
    {
        return DoctorRegistration::when($this->search, function ($q) {
            $q->where(function ($query) {
                $query->where('doctor_name', 'like', '%' . $this->search . '%')
                    ->orWhere('doctor_phone', 'like', '%' . $this->search . '%')
                    ->orWhere('doctor_email', 'like', '%' . $this->search . '%')
                    ->orWhere('unique_number', 'like', '%' . $this->search . '%')
                    ->orWhere('team_code', 'like', '%' . $this->search . '%')
                    ->orWhere('activity_zone', 'like', '%' . $this->search . '%')
                    ->orWhere('hcp_segment', 'like', '%' . $this->search . '%')
                    ->orWhere('registration_state', 'like', '%' . $this->search . '%')
                    ->orWhere('registration_number', 'like', '%' . $this->search . '%')
                    ->orWhere('city', 'like', '%' . $this->search . '%');
            });
        })
            ->select(
                'unique_number',
                'team_code',
                'activity_zone',
                'hcp_segment',
                'doctor_name',
                'doctor_phone',
                'doctor_email',
                'doctor_qualification',
                'registration_state',
                'registration_number',
                'city',
                'created_at'
            )
            ->latest()
            ->get()
            ->map(function ($item) {
                return [
                    $item->unique_number,
                    $item->team_code,
                    $item->activity_zone,
                    $item->hcp_segment,
                    $item->doctor_name,
                    $item->doctor_phone,
                    $item->doctor_email,
                    $item->doctor_qualification,
                    $item->registration_state,
                    $item->registration_number,
                    $item->city,
                    $item->created_at
                        ? $item->created_at->timezone('Asia/Kolkata')->format('d M Y, h:i A')
                        : '',
                ];
            });
    }

    public function headings(): array
    {
        return [
            'Unique Number',
            'Team Code',
            'Activity Zone',
            'HCP Segment',
            'Doctor Name',
            'Doctor Phone',
            'Doctor Email',
            'Qualification',
            'Registration State',
            'Registration Number',
            'City',
            'Registered At',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font'      => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
                'fill'      => ['fillType' => 'solid', 'startColor' => ['argb' => 'FF1A3A6B']],
                'alignment' => ['horizontal' => 'center'],
            ],
        ];
    }
}
