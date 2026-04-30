<?php

namespace App\Exports\StoreInventory;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithDrawings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class InternalTransferReportExport implements FromArray, WithEvents, WithDrawings, ShouldAutoSize
{
    protected array $data;
    protected array $rows = [];

    public function __construct(array $data)
    {
        $this->data = $data;
        $this->prepareRows();
    }

    public function prepareRows(): array
    {
        $rows = [];

        $details = collect($this->data['details'] ?? []);

        $rows[] = [''];
        $rows[] = [''];
        $rows[] = ['Internal Transfer Report Summary'];
        $rows[] = [''];

        $rows[] = [
            'Serial','Item','Buyer','Article','Color',
            'Transfer Date','Receive Date','Challan',
            'Transfer Unit','Destination Unit','Store Challan',
            'Package','Number of Rolls','Received Yds','Transfer Qty',
        ];

        $serial = 1;

        foreach ($details as $row) {
            $row = (object) $row;

            $rows[] = [
                $serial++,
                $row->item ?? '',
                $row->buyer ?? '',
                $row->article ?? '',
                $row->color ?? '',
                $row->transfer_date ?? '',
                $row->receive_date ?? '',
                $row->challan ?? '',
                $row->from_unit ?? '',
                $row->to_unit ?? '',
                $row->store_challan ?? '',
                $row->package ?? '',
                (int) ($row->rolls ?? 0),
                $row->type === 'receive' ? $row->yds : 0,
                $row->type === 'transfer' ? $row->yds : 0,
            ];
        }

        // total row
        $rows[] = [
            '',
            '',
            '',
            '',
            '',
            '',
            '',
            '',
            '',
            '',
            '',
            'Total',
            $details->sum('rolls'),
            round($details->where('type','receive')->sum('yds'), 2),
            round($details->where('type','transfer')->sum('yds'), 2),
        ];

        return $rows;
    }

    public function array(): array
    {
        return $this->prepareRows();
    }

    public function drawings()
    {
        $logo = $this->data['summary']['unit_logo'] ?? null;

        if (!$logo || !file_exists(public_path($logo))) {
            return [];
        }

        $drawing = new Drawing();
        $drawing->setName('Unit Logo');
        $drawing->setDescription('Unit Logo');
        $drawing->setPath(public_path($logo));
        $drawing->setCoordinates('A1');
        $drawing->setHeight(38);

        return [$drawing];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                $lastRow = $sheet->getHighestRow();
                $headerRow = 5;
                $totalRow = $lastRow;

                $sheet->mergeCells('A1:B2');
                $sheet->mergeCells('C1:O2');
                $sheet->mergeCells('A3:O3');

                $sheet->setCellValue('C1', $this->data['summary']['unit_name'] ?? '');
                $sheet->setCellValue('C2', $this->data['summary']['unit_address'] ?? '');
                $sheet->setCellValue('A3', 'Internal Transfer Report Summary');

                $sheet->getStyle('C1:O2')->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER)
                    ->setVertical(Alignment::VERTICAL_CENTER);

                $sheet->getStyle('C1')->getFont()->setBold(true)->setSize(14);
                $sheet->getStyle('C2')->getFont()->setSize(10);

                $sheet->getStyle('A3')->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER)
                    ->setVertical(Alignment::VERTICAL_CENTER);

                $sheet->getStyle('A3')->getFont()->setBold(true)->setSize(13);

                $sheet->getStyle("A{$headerRow}:O{$headerRow}")->getFont()->setBold(true);
                $sheet->getStyle("A{$headerRow}:O{$headerRow}")->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER)
                    ->setVertical(Alignment::VERTICAL_CENTER)
                    ->setWrapText(true);

                $sheet->getStyle("A{$headerRow}:O{$lastRow}")
                    ->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN);

                $sheet->getStyle("A{$headerRow}:O{$headerRow}")
                    ->getFill()
                    ->setFillType('solid')
                    ->getStartColor()
                    ->setARGB('FFEFEFEF');

                $sheet->getStyle("A{$totalRow}:O{$totalRow}")->getFont()->setBold(true);

                $sheet->getStyle("M6:O{$totalRow}")
                    ->getNumberFormat()
                    ->setFormatCode('#,##0.00');

                $sheet->getStyle("A6:A{$lastRow}")
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $sheet->getStyle("F6:G{$lastRow}")
                    ->getNumberFormat()
                    ->setFormatCode('dd-mmm-yyyy');

                $sheet->freezePane('A6');

                $sheet->getRowDimension(1)->setRowHeight(22);
                $sheet->getRowDimension(2)->setRowHeight(22);
                $sheet->getRowDimension(3)->setRowHeight(24);
                $sheet->getRowDimension($headerRow)->setRowHeight(30);

                foreach (range('A', 'O') as $column) {
                    $sheet->getColumnDimension($column)->setAutoSize(true);
                }

                if ($lastRow >= $headerRow) {
                    $sheet->setAutoFilter("A{$headerRow}:O{$lastRow}");
                }

                $sheet->freezePane('A6');
            },
        ];
    }
}