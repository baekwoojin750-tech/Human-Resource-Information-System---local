<?php

namespace App\Exports;

use App\Models\LearningDevelopment;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class LearningDevelopmentExport implements FromQuery, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    protected array $filters;

    public function __construct(array $filters = [])
    {
        $this->filters = $filters;
    }

    public function query()
    {
        $search     = $this->filters['search']    ?? '';
        $filterType = $this->filters['type']      ?? '';
        $filterUser = $this->filters['user_id']   ?? '';
        $dateFrom   = $this->filters['date_from'] ?? '';
        $dateTo     = $this->filters['date_to']   ?? '';

        return LearningDevelopment::with('employee')
            ->when($search,     fn($q) => $q->search($search))
            ->when($filterType, fn($q) => $q->where('type', $filterType))
            ->when($filterUser, fn($q) => $q->where('user_id', $filterUser))
            ->when($dateFrom,   fn($q) => $q->whereDate('date_from', '>=', $dateFrom))
            ->when($dateTo,     fn($q) => $q->whereDate('date_to', '<=', $dateTo))
            ->orderBy('user_id')
            ->orderBy('date_from');
    }

    public function headings(): array
    {
        return [
            'Employee Name',
            'Title of L&D Intervention',
            'Type',
            'Conducted / Sponsored By',
            'Date From',
            'Date To',
            'No. of Hours',
        ];
    }

    public function map($record): array
    {
        // employee() relationship resolves to Employee or Admin depending on user_type
        $ownerName = $record->employee?->full_name ?? $record->owner?->full_name ?? 'N/A';

        return [
            $ownerName,
            $record->title_of_learning_development,
            $record->type ?? '',
            $record->conducted_sponsored_by ?? '',
            $record->date_from?->format('m/d/Y') ?? '',
            $record->date_to?->format('m/d/Y')   ?? '',
            $record->number_of_hours ?? '',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Header row styling — PSA navy bg with gold text
        $sheet->getStyle('A1:G1')->applyFromArray([
            'font' => [
                'bold'  => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size'  => 11,
            ],
            'fill' => [
                'fillType'   => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '0D2461'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical'   => Alignment::VERTICAL_CENTER,
            ],
        ]);

        // Freeze top row
        $sheet->freezePane('A2');

        // Zebra striping for data rows
        $highestRow = $sheet->getHighestRow();
        for ($i = 2; $i <= $highestRow; $i++) {
            if ($i % 2 === 0) {
                $sheet->getStyle("A{$i}:G{$i}")->applyFromArray([
                    'fill' => [
                        'fillType'   => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'EEF2FF'],
                    ],
                ]);
            }
        }

        return [];
    }
}