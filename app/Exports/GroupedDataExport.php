<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Events\AfterSheet;

class GroupedDataExport implements FromCollection, WithHeadings, WithMapping, WithTitle, WithStyles, WithEvents, ShouldAutoSize
{
    protected $data;
    protected $title;

    public function __construct(array $data, string $title = 'Sheet')
    {
        $this->data = $data;
        $this->title = $title;
    }

    public function collection()
    {
        return collect(array_values($this->data));
    }

    public function headings(): array
    {
        return [
            'Serial',
            'Buyer',
            'Mill',
            'Unit',
            'Order Code',
            'PCD',
            'Ex Factory Date',
            'Order Qty.',
            'Color',
            'Style',
            'Article',
            'Gate In',
            'Challan No',
            'Package',
            'Item',
            'UOM',
            'Aging (days)',
            'Total Yds',
        ];
    }

    public function map($row): array
    {
        return [
            $row['serial'] ?? '',
            $row['buyer'] ?? '',
            $row['sup_name'] ?? '',
            $row['unit'] ?? '',
            $row['order_code'] ?? '',
            $row['pcd'] ?? '',
            $row['ex_factory_date'] ?? '',
            $row['order_qty'] ?? '',
            $row['color'] ?? '',
            $row['stl_no'] ?? '',
            $row['art_name'] ?? '',
            $row['gate_in'] ?? '',
            $row['challan_no'] ?? '',
            $row['package'] ?? '',
            $row['item_name'] ?? '',
            'YDS',
            $row['aging'] ?? '',
            $row['receive'] ?? 0,
        ];
    }

    public function title(): string
    {
        return $this->title;
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType'   => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '4F81BD'],
                ],
            ],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $highestRow = $sheet->getHighestRow();
                $highestColumn = $sheet->getHighestColumn();

                // Borders
                $cellRange = "A1:{$highestColumn}{$highestRow}";
                $sheet->getStyle($cellRange)->getBorders()->getAllBorders()->setBorderStyle(
                    \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
                );

                // Freeze header row
                $sheet->freezePane('A2');
            },
        ];
    }
}
