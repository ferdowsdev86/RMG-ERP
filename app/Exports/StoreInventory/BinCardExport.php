<?php

namespace App\Exports\StoreInventory;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithDrawings;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class BinCardExport implements FromArray, WithEvents, ShouldAutoSize, WithStrictNullComparison, WithDrawings
{
    protected array $responseData;

    public function __construct(array $responseData)
    {
        $this->responseData = $responseData;
    }

    public function array(): array
    {
        $summary = $this->responseData['summary'] ?? [];
        $details = $this->responseData['details'] ?? [];

        $rows = [
            ['', '', $summary['unit_name'] ?? '', '', '', '', '', '', '', '', '', '', '', '', '', ''],
            ['', '', $summary['unit_address'] ?? '', '', '', '', '', '', '', '', '', '', '', '', ''],
            ['Bin Card'],

            ['Bin No.', '', $summary['bin'] ?? '', '', '', '', '', '', '', '', 'Color', '', $summary['color'] ?? '', '', '', ''],
            ['Buyer Name', '', $summary['buyer'] ?? '', '', '', '', '', '', '', '', 'Supplier Name', '', $summary['supplier'] ?? '', '', '', ''],
            ['Style', '', $summary['style'] ?? '', '', '', '', '', '', '', '', 'Article', '', $summary['article'] ?? '', '', '', ''],
            [''],

            [
                'SL',
                'Challan',
                'Item',
                'Buyer',
                'ERP Order',
                'ERP Roll',
                'Supp Roll',
                'Shade',
                'SG#',
                'Actual Width',
                'Received Qty',
                'Issue Qty',
                'Balance Qty',
                'Color',
                'Pkg',
                'Uom',
            ],
        ];

        foreach ($details as $index => $item) {
            $rows[] = [
                $index + 1,
                $item['challan_no'] ?? '',
                $item['item_name'] ?? '',
                $item['b_shortname'] ?? '',
                $item['order_code'] ?? 'N/a',
                $item['roll_no'] ?? '',
                $item['sup_roll_no'] ?? '',
                $item['shade'] ?? '',
                $item['shrinkage_group'] ?? '',
                $item['act_width'] ?? '',
                (float) ($item['receive_qty'] ?? 0),
                (float) ($item['issue_qty'] ?? 0),
                (float) ($item['balance_qty'] ?? 0),
                $item['color'] ?? '',
                $item['package'] ?? '',
                $item['uom'] ?? '',
            ];
        }

        return $rows;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                $lastRow = $sheet->getHighestRow();

                // Logo area
                $sheet->mergeCells('A1:B2');

                // Title areas
                $sheet->mergeCells('C1:P1');
                $sheet->mergeCells('C2:P2');
                $sheet->mergeCells('A3:P3');

                // Summary areas
                $sheet->mergeCells('A4:B4');
                $sheet->mergeCells('C4:F4');
                $sheet->mergeCells('G4:J4');
                $sheet->mergeCells('K4:L4');
                $sheet->mergeCells('M4:P4');

                $sheet->mergeCells('A5:B5');
                $sheet->mergeCells('C5:F5');
                $sheet->mergeCells('G5:J5');
                $sheet->mergeCells('K5:L5');
                $sheet->mergeCells('M5:P5');

                $sheet->mergeCells('A6:B6');
                $sheet->mergeCells('C6:F6');
                $sheet->mergeCells('G6:J6');
                $sheet->mergeCells('K6:L6');
                $sheet->mergeCells('M6:P6');

                $sheet->mergeCells('A7:P7');

                // Row heights
                $sheet->getRowDimension(1)->setRowHeight(35);
                $sheet->getRowDimension(2)->setRowHeight(35);
                $sheet->getRowDimension(3)->setRowHeight(28);
                $sheet->getRowDimension(8)->setRowHeight(35);

                // Title style
                $sheet->getStyle("C1:P2")->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 14,
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);

                $sheet->getStyle("A3:P3")->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 14,
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);

                // Logo cell border/alignment
                $sheet->getStyle("A1:B2")->applyFromArray([
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);

                // Summary style
                $sheet->getStyle("A4:P6")->applyFromArray([
                    'font' => [
                        'bold' => true,
                    ],
                    'alignment' => [
                        'vertical' => Alignment::VERTICAL_CENTER,
                        'wrapText' => true,
                    ],
                ]);

                // Summary label background
                $sheet->getStyle("A4:B6")->applyFromArray([
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'EAF7F8'],
                    ],
                ]);

                $sheet->getStyle("K4:L6")->applyFromArray([
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'EAF7F8'],
                    ],
                ]);

                // Table header
                $sheet->getStyle("A8:P8")->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'color' => ['rgb' => 'FFFFFF'],
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => '0AA9BA'],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                        'wrapText' => true,
                    ],
                ]);

                // Full border
                $sheet->getStyle("A1:P{$lastRow}")->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['rgb' => '999999'],
                        ],
                    ],
                    'alignment' => [
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);

                // Data rows
                if ($lastRow >= 9) {
                    $sheet->getStyle("A9:P{$lastRow}")->applyFromArray([
                        'alignment' => [
                            'horizontal' => Alignment::HORIZONTAL_CENTER,
                            'vertical' => Alignment::VERTICAL_CENTER,
                            'wrapText' => true,
                        ],
                    ]);

                    $sheet->getStyle("K9:M{$lastRow}")
                        ->getNumberFormat()
                        ->setFormatCode('#,##0.00');
                }

                // Column widths
                $widths = [
                    'A' => 6,
                    'B' => 18,
                    'C' => 20,
                    'D' => 12,
                    'E' => 16,
                    'F' => 16,
                    'G' => 16,
                    'H' => 12,
                    'I' => 10,
                    'J' => 14,
                    'K' => 14,
                    'L' => 14,
                    'M' => 14,
                    'N' => 30,
                    'O' => 10,
                    'P' => 8,
                ];

                foreach ($widths as $column => $width) {
                    $sheet->getColumnDimension($column)->setWidth($width);
                }

                // Freeze and filter
                $sheet->freezePane('A9');
                $sheet->setAutoFilter("A8:P8");

                // Page setup
                $sheet->getPageSetup()
                    ->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE)
                    ->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4)
                    ->setFitToWidth(1)
                    ->setFitToHeight(0);

                $sheet->getPageMargins()->setTop(0.3);
                $sheet->getPageMargins()->setRight(0.2);
                $sheet->getPageMargins()->setLeft(0.2);
                $sheet->getPageMargins()->setBottom(0.3);
            },
        ];
    }

    public function drawings()
    {
        $summary = $this->responseData['summary'] ?? [];

        if (empty($summary['unit_logo'])) {
            return [];
        }

        $logoPath = public_path($summary['unit_logo']); // or storage_path()

        if (!file_exists($logoPath)) {
            return [];
        }

        $drawing = new Drawing();
        $drawing->setName('Logo');
        $drawing->setDescription('Unit Logo');
        $drawing->setPath($logoPath);

        // Position
        $drawing->setCoordinates('A1');

        // Resize to fit A1:B2
        $drawing->setHeight(60); // adjust as needed
        $drawing->setWidth(120); // optional

        // Optional offset (fine tuning)
        $drawing->setOffsetX(10);
        $drawing->setOffsetY(5);

        return [$drawing];
    }
}