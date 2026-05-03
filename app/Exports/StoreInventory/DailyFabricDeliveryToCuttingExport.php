<?php

namespace App\Exports\StoreInventory;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class DailyFabricDeliveryToCuttingExport implements FromArray, WithEvents
{
    protected \Illuminate\Support\Collection $data;
    protected array $summary;

    public function __construct(array $data, array $summary = [])
    {
        $this->data = collect($data);
        $this->summary = $summary;
    }

    public function array(): array
    {
        $details = collect($this->data);

        $rows = [];

        $rows[] = [$this->summary['unit_name'] ?? ''];
        $rows[] = ['Daily Fabric Delivery to Cutting'];
        $rows[] = [
            'Date: ' . ($this->summary['from_date'] ?? '') . ' to ' . ($this->summary['to_date'] ?? '')
        ];

        $rows[] = [
            'Working Day',
            'Date',

            'Team-1 (2nd Floor)', '', '', '',
            'Team-2 (4th Floor)', '', '', '',
            'Team-3 (5th Floor)', '', '', '',
            'Sample', '', '', '',

            'Total Fabric Delivery',
            'Total Pocketing Delivery',
            'Total Lining Delivery',
            'Total Contrast Delivery',
            'Total Qty',
            'Day Garments Qty',
            'Remarks',
        ];

        $rows[] = [
            '',
            '',

            'Fabric',
            'Pocketing',
            'Interlining',
            'Contrast',

            'Fabric',
            'Pocketing',
            'Interlining',
            'Contrast',

            'Fabric',
            'Pocketing',
            'Interlining',
            'Contrast',

            'Fabric',
            'Pocketing',
            'Interlining',
            'Contrast',

            '',
            '',
            '',
            '',
            '',
            '',
            '',
        ];

        foreach ($details as $row) {
            $row = (object) $row;

            $rows[] = [
                $row->working_day ?? '',
                $row->date ?? '',

                round((float) data_get($row, 'team_1.fabric', 0), 2),
                round((float) data_get($row, 'team_1.pocketing', 0), 2),
                round((float) data_get($row, 'team_1.interlining', 0), 2),
                round((float) data_get($row, 'team_1.contrast', 0), 2),

                round((float) data_get($row, 'team_2.fabric', 0), 2),
                round((float) data_get($row, 'team_2.pocketing', 0), 2),
                round((float) data_get($row, 'team_2.interlining', 0), 2),
                round((float) data_get($row, 'team_2.contrast', 0), 2),

                round((float) data_get($row, 'team_3.fabric', 0), 2),
                round((float) data_get($row, 'team_3.pocketing', 0), 2),
                round((float) data_get($row, 'team_3.interlining', 0), 2),
                round((float) data_get($row, 'team_3.contrast', 0), 2),

                round((float) data_get($row, 'sample.fabric', 0), 2),
                round((float) data_get($row, 'sample.pocketing', 0), 2),
                round((float) data_get($row, 'sample.interlining', 0), 2),
                round((float) data_get($row, 'sample.contrast', 0), 2),

                round((float) ($row->total_fabric_delivery ?? 0), 2),
                round((float) ($row->total_pocketing_delivery ?? 0), 2),
                round((float) ($row->total_lining_delivery ?? 0), 2),
                round((float) ($row->total_contrast_delivery ?? 0), 2),
                round((float) ($row->total_qty ?? 0), 2),
                round((float) ($row->garment_qty ?? 0), 2),
                $row->remarks ?? '',
            ];
        }

        $rows[] = [
            'Total',
            '',

            round($details->sum(fn ($r) => (float) data_get($r, 'team_1.fabric', 0)), 2),
            round($details->sum(fn ($r) => (float) data_get($r, 'team_1.pocketing', 0)), 2),
            round($details->sum(fn ($r) => (float) data_get($r, 'team_1.interlining', 0)), 2),
            round($details->sum(fn ($r) => (float) data_get($r, 'team_1.contrast', 0)), 2),

            round($details->sum(fn ($r) => (float) data_get($r, 'team_2.fabric', 0)), 2),
            round($details->sum(fn ($r) => (float) data_get($r, 'team_2.pocketing', 0)), 2),
            round($details->sum(fn ($r) => (float) data_get($r, 'team_2.interlining', 0)), 2),
            round($details->sum(fn ($r) => (float) data_get($r, 'team_2.contrast', 0)), 2),

            round($details->sum(fn ($r) => (float) data_get($r, 'team_3.fabric', 0)), 2),
            round($details->sum(fn ($r) => (float) data_get($r, 'team_3.pocketing', 0)), 2),
            round($details->sum(fn ($r) => (float) data_get($r, 'team_3.interlining', 0)), 2),
            round($details->sum(fn ($r) => (float) data_get($r, 'team_3.contrast', 0)), 2),

            round($details->sum(fn ($r) => (float) data_get($r, 'sample.fabric', 0)), 2),
            round($details->sum(fn ($r) => (float) data_get($r, 'sample.pocketing', 0)), 2),
            round($details->sum(fn ($r) => (float) data_get($r, 'sample.interlining', 0)), 2),
            round($details->sum(fn ($r) => (float) data_get($r, 'sample.contrast', 0)), 2),

            round($details->sum(fn ($r) => (float) data_get($r, 'total_fabric_delivery', 0)), 2),
            round($details->sum(fn ($r) => (float) data_get($r, 'total_pocketing_delivery', 0)), 2),
            round($details->sum(fn ($r) => (float) data_get($r, 'total_lining_delivery', 0)), 2),
            round($details->sum(fn ($r) => (float) data_get($r, 'total_contrast_delivery', 0)), 2),
            round($details->sum(fn ($r) => (float) data_get($r, 'total_qty', 0)), 2),
            round($details->sum(fn ($r) => (float) data_get($r, 'garment_qty', 0)), 2),
            '',
        ];

        return $rows;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                $lastRow = $sheet->getHighestRow();

                $sheet->mergeCells('A1:Y1');
                $sheet->mergeCells('A2:Y2');
                $sheet->mergeCells('A3:Y3');

                $sheet->mergeCells('A4:A5');
                $sheet->mergeCells('B4:B5');

                $sheet->mergeCells('C4:F4');
                $sheet->mergeCells('G4:J4');
                $sheet->mergeCells('K4:N4');
                $sheet->mergeCells('O4:R4');

                $sheet->mergeCells('S4:S5');
                $sheet->mergeCells('T4:T5');
                $sheet->mergeCells('U4:U5');
                $sheet->mergeCells('V4:V5');
                $sheet->mergeCells('W4:W5');
                $sheet->mergeCells('X4:X5');
                $sheet->mergeCells('Y4:Y5');

                $sheet->getStyle('A1:A3')->getFont()->setBold(true);
                $sheet->getStyle('A1:A3')->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER)
                    ->setVertical(Alignment::VERTICAL_CENTER);

                $sheet->getStyle('A4:Y5')->getFont()->setBold(true);
                $sheet->getStyle('A4:Y5')->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER)
                    ->setVertical(Alignment::VERTICAL_CENTER)
                    ->setWrapText(true);

                $sheet->getStyle('A4:Y5')->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()
                    ->setARGB('FF0AA9BA');

                $sheet->getStyle('A4:Y5')->getFont()
                    ->getColor()
                    ->setARGB('FFFFFFFF');

                $sheet->getStyle("A4:Y{$lastRow}")
                    ->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN);

                $sheet->getStyle("A6:Y{$lastRow}")
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER)
                    ->setVertical(Alignment::VERTICAL_CENTER);

                $sheet->getStyle("C6:X{$lastRow}")
                    ->getNumberFormat()
                    ->setFormatCode('#,##0.00');

                $sheet->getStyle("A{$lastRow}:Y{$lastRow}")->getFont()->setBold(true);

                $sheet->freezePane('A6');

                if ($lastRow >= 5) {
                    $sheet->setAutoFilter("A5:Y{$lastRow}");
                }

                $sheet->getColumnDimension('A')->setWidth(14);
                $sheet->getColumnDimension('B')->setWidth(14);
                $sheet->getColumnDimension('Y')->setWidth(25);

                foreach (range('C', 'X') as $column) {
                    $sheet->getColumnDimension($column)->setWidth(14);
                }

                $sheet->getRowDimension(1)->setRowHeight(22);
                $sheet->getRowDimension(2)->setRowHeight(22);
                $sheet->getRowDimension(3)->setRowHeight(22);
                $sheet->getRowDimension(4)->setRowHeight(28);
                $sheet->getRowDimension(5)->setRowHeight(28);
            },
        ];
    }
}