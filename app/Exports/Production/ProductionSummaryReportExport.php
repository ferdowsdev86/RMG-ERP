<?php

namespace App\Exports\Production;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class ProductionSummaryReportExport implements FromArray, WithEvents
{
    protected array $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function array(): array
    {
        $rows = [];

        $rows[] = ['Production Summary Report'];
        $rows[] = ['Production Date', $this->data['summary']['production_date'] ?? ''];
        $rows[] = [];

        $rows[] = [
            'SL',
            'Buyer',
            'Style',
            'Season',
            'Order',
            'PO',
            'Color',
            'PO Qty',
            'PO Ex Fty',

            'Cutting Today',
            'Cutting MTD',

            'Sewing In Today',
            'Sewing In MTD',
            'Sewing Out Today',
            'Sewing Out MTD',

            'Wash In Today',
            'Wash In MTD',
            'Wash Out Today',
            'Wash Out MTD',

            'Finish In Today',
            'Finish In MTD',
            'Finish Out Today',
            'Finish Out MTD',

            'Shipment Today',
            'Shipment MTD',
        ];

        foreach ($this->data['details'] ?? [] as $row) {
            $row = (object) $row;

            $rows[] = [
                $row->sl ?? '',
                $row->buyer ?? '',
                $row->style ?? '',
                $row->season ?? '',
                $row->order ?? '',
                $row->po_no ?? '',
                $row->color ?? '',
                $row->po_qty ?? 0,
                $row->po_ex_fty ?? '',

                $row->cutting_today ?? 0,
                $row->cutting_mtd ?? 0,

                $row->sewing_in_today ?? 0,
                $row->sewing_in_mtd ?? 0,
                $row->sewing_out_today ?? 0,
                $row->sewing_out_mtd ?? 0,

                $row->wash_in_today ?? 0,
                $row->wash_in_mtd ?? 0,
                $row->wash_out_today ?? 0,
                $row->wash_out_mtd ?? 0,

                $row->finish_in_today ?? 0,
                $row->finish_in_mtd ?? 0,
                $row->finish_out_today ?? 0,
                $row->finish_out_mtd ?? 0,

                $row->shipment_today ?? 0,
                $row->shipment_mtd ?? 0,
            ];
        }

        $summary = $this->data['summary'] ?? [];

        $rows[] = [
            '',
            '',
            '',
            '',
            '',
            '',
            'Total',
            $summary['total_po_qty'] ?? 0,
            '',

            $summary['total_cutting_today'] ?? 0,
            $summary['total_cutting_mtd'] ?? 0,

            $summary['total_sewing_in_today'] ?? 0,
            $summary['total_sewing_in_mtd'] ?? 0,
            $summary['total_sewing_out_today'] ?? 0,
            $summary['total_sewing_out_mtd'] ?? 0,

            $summary['total_wash_in_today'] ?? 0,
            $summary['total_wash_in_mtd'] ?? 0,
            $summary['total_wash_out_today'] ?? 0,
            $summary['total_wash_out_mtd'] ?? 0,

            $summary['total_finish_in_today'] ?? 0,
            $summary['total_finish_in_mtd'] ?? 0,
            $summary['total_finish_out_today'] ?? 0,
            $summary['total_finish_out_mtd'] ?? 0,

            $summary['total_shipment_today'] ?? 0,
            $summary['total_shipment_mtd'] ?? 0,
        ];

        return $rows;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                $lastRow = $sheet->getHighestRow();
                $headerRow = 3;

                $sheet->mergeCells('A1:Y1');

                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
                $sheet->getStyle('A1')->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $sheet->getStyle("A{$headerRow}:Y{$headerRow}")->getFont()->setBold(true);
                $sheet->getStyle("A{$headerRow}:Y{$headerRow}")->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER)
                    ->setVertical(Alignment::VERTICAL_CENTER)
                    ->setWrapText(true);

                $sheet->getStyle("A{$headerRow}:Y{$lastRow}")
                    ->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN);

                $sheet->getStyle("A{$lastRow}:Y{$lastRow}")->getFont()->setBold(true);

                if ($lastRow >= $headerRow) {
                    $sheet->setAutoFilter("A{$headerRow}:Y{$lastRow}");
                }

                $sheet->freezePane('A4');

                foreach (range('A', 'Y') as $column) {
                    $sheet->getColumnDimension($column)->setWidth(15);
                }

                $sheet->getColumnDimension('B')->setWidth(18); // Buyer
                $sheet->getColumnDimension('C')->setWidth(18); // Style
                $sheet->getColumnDimension('D')->setWidth(16); // Season
                $sheet->getColumnDimension('E')->setWidth(18); // Order
                $sheet->getColumnDimension('F')->setWidth(16); // PO
                $sheet->getColumnDimension('G')->setWidth(25); // Color
                $sheet->getColumnDimension('I')->setWidth(16); // PO Ex Fty

                // PO Qty
                $sheet->getStyle("H4:H{$lastRow}")
                    ->getNumberFormat()
                    ->setFormatCode('#,##0.00');

                // Production + Shipment numeric columns
                $sheet->getStyle("J4:Y{$lastRow}")
                    ->getNumberFormat()
                    ->setFormatCode('#,##0.00');
            },
        ];
    }
}