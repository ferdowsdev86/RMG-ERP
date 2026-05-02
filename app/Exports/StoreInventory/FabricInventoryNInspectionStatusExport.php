<?php

namespace App\Exports\StoreInventory;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class FabricInventoryNInspectionStatusExport implements FromArray, WithEvents, ShouldAutoSize
{
    protected Collection $data;
    protected array $summary;

    public function __construct(array $data)
    {
        $this->data = $data['details'];
        $this->summary = $data['summary'];
    }

    public function array(): array
    {
        $rows = [];

        // Title section
        $rows[] = [$this->summary['unit_name']];
        $rows[] = [$this->summary['unit_address']];
        $rows[] = ['Fabric Current Inventory'];
        $rows[] = ["Roll Count: {$this->summary['roll_count']} | Roll Yds: {$this->summary['total_yds']}"];
        $rows[] = []; // empty row

        // Header
        $rows[] = [
            'Serial', 'Item', 'Challan', 'Buyer', 'Supplier', 'Article',
            'Color', 'ERP ROLL', 'Sup Roll', 'Invoice Yds', 'Invoice Mtr',
            'Actual Width', 'Bin', 'Received Date', 'Inv Date', 'Inv Status'
        ];

        // Data rows
        foreach ($this->data as $i => $item) {
            $rows[] = [
                $i + 1,
                $item->item,
                $item->challan,
                $item->buyer,
                $item->supplier,
                $item->article,
                $item->clr_name ?? $item->clr_addt_name,
                $item->roll_no,
                $item->sup_roll_no,
                $item->yds,
                $item->mtr,
                $item->act_width ?? 'N/a',
                $item->bin ?? 'N/a',
                $item->receive_date,
                $item->headcut_date ?? 'N/a',
                $item->headcut_status,
            ];
        }

        return $rows;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet->getDelegate();
                $lastColumn = 'P'; // 16 columns

                $headerRow = 5;

                $lastRow = count($this->data) + 6;

                // Merge title rows
                $sheet->mergeCells("A1:{$lastColumn}1");
                $sheet->mergeCells("A2:{$lastColumn}2");
                $sheet->mergeCells("A3:{$lastColumn}3");
                $sheet->mergeCells("A4:{$lastColumn}4");

                // Center title
                $sheet->getStyle("A1:A4")->applyFromArray([
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                    'font' => [
                        'bold' => true,
                        'size' => 12
                    ]
                ]);

                // Header styling
                $sheet->getStyle("A5:{$lastColumn}5")->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'color' => ['rgb' => 'FFFFFF']
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => '0AA9BA']
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ]
                ]);

                // Borders for all
                $sheet->getStyle("A5:{$lastColumn}{$lastRow}")
                    ->applyFromArray([
                        'borders' => [
                            'allBorders' => [
                                'borderStyle' => Border::BORDER_THIN
                            ]
                        ]
                    ]);

                // Center all data
                $sheet->getStyle("A5:{$lastColumn}{$lastRow}")
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // Conditional styling (NULL fields)
                foreach ($this->data as $index => $row) {
                    $excelRow = $index + 7;

                    if (!$row->act_width) {
                        $sheet->getStyle("L{$excelRow}")
                            ->getFont()
                            ->getColor()
                            ->setRGB('FF0000');
                    }

                    if (!$row->bin) {
                        $sheet->getStyle("M{$excelRow}")
                            ->getFont()
                            ->getColor()
                            ->setRGB('FF0000');
                    }

                    if (!$row->headcut_date) {
                        $sheet->getStyle("O{$excelRow}")
                            ->getFont()
                            ->getColor()
                            ->setRGB('FF0000');
                    }
                }

                if ($lastRow >= $headerRow) {
                    $sheet->setAutoFilter("A{$headerRow}:O{$lastRow}");
                }

                $sheet->freezePane('A6');
            }
        ];
    }
}