<?php
namespace App\Exports\Commercial;

use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\Border;
use Maatwebsite\Excel\Concerns\WithHeadings;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ExportVatReportExport implements FromCollection, WithHeadings, WithStyles, WithColumnWidths, WithEvents 
{
    protected $data;

    public function __construct($data)
    {
        $this->data = collect($data);
    }

    public function collection()
    {
        // adding total row in the existing array as last element
        $this->data['data']['data']->push([
            'Grand Total', '', '', '', '', $this->data['data']['item_total'], '', '', ''
        ]);

        return $this->data['data']['data'];
    }

    public function headings(): array
    {
        // dd($this->data['data']);
        return [
            [$this->data['data']['unit_title']],
            [$this->data['data']['bin_number']],
            [$this->data['data']['unit_address']],
            [''], // blank row
            ['Sub From (For Note No- 1,2,3,4,5,6,7,10,11,12,13,14,15,16,17,19,20,21 and 22)'],
            ['SUB FORM (For Note 1)'],
            [
                'SL No',
                'UNIT',
                'Commercial Description of Goods/ Service',
                'Goods/ Service Code',
                'Goods/ Service Name',
                'Value (a)',
                'SD (b)',
                'VAT (c)',
                'Notes'
            ]
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Center align everything
        $sheet->getStyle('A1:H100')->getAlignment()->setHorizontal('center')->setVertical('center');
        $sheet->getStyle('A7:I7')->getFont()->setBold(true);

        // Merge and format top header
        $sheet->mergeCells('A1:I1');
        $sheet->mergeCells('A2:I2');
        $sheet->mergeCells('A3:I3');
        $sheet->mergeCells('A5:I5');
        $sheet->mergeCells('A6:I6');

        return [
            // Row 1: Company name - large font
            1 => ['font' => ['size' => 16, 'bold' => true]],
            
            // Row 2: BIN - bold
            2 => ['font' => ['bold' => true]],
            
            // Row 3: Address - bold
            3 => ['font' => ['bold' => true]],

            // Row 6: 'SUB FORM (For Note 1)' - large and bold
            6 => ['font' => ['size' => 14, 'bold' => true]],
            
            // Row 7: Table headers - bold
            7 => ['font' => ['bold' => true], 'alignment' => ['horizontal' => 'center']],
            
            // Column alignments for data rows
            'A' => ['alignment' => ['horizontal' => 'right']],  // Serial
            'B' => ['alignment' => ['horizontal' => 'left']],   // Description
            'C' => ['alignment' => ['horizontal' => 'left']],   // Code
            'E' => ['alignment' => ['horizontal' => 'right']],

            // Entire range styling for alignment (optional)
            'A1:H100' => [
                'alignment' => [
                    'horizontal' => 'center',
                    'vertical' => 'center',
                ],
            ],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 8,
            'B' => 35,
            'C' => 20,
            'D' => 25,
            'E' => 15,
            'F' => 15,
            'G' => 15,
            'H' => 20,
        ];
    }

    public function registerEvents(): array
    {
        $lastRow = count($this->data['data']['data']) + 8;
        return [
            AfterSheet::class => function (AfterSheet $event) use ($lastRow) {
                $sheet = $event->sheet;
                $delegate = $sheet->getDelegate();
                $highestRow = $delegate->getHighestRow();
                $highestColumn = $delegate->getHighestColumn();
        // dd($sheet->getHighestRow());

                // Get the last row number
                // $lastRow = 7 + $sheet->getHighestRow();

                // Merge A-D columns in last row
                $sheet->mergeCells("A{$lastRow}:E{$lastRow}");
                $sheet->mergeCells("A4:I4");
                $sheet->mergeCells("G{$lastRow}:I{$lastRow}");

                $sheet->getStyle("A7:A{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

                $sheet->getStyle("B7:B{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $sheet->getStyle("C7:C{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);

                $sheet->getStyle("D7:D{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);

                $sheet->getStyle("E7:E{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);

                $sheet->getStyle("F7:F{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

                // ✅ Thousand separator format for column E (row 8+)
                $sheet->getStyle("F8:F{$highestRow}")
                        ->getNumberFormat()
                        ->setFormatCode('"$"#,##0.00');

                for ($row = 8; $row <= $highestRow; $row++) {
                    $cell = $delegate->getCell("B{$row}");
                    $value = $cell->getValue();
                    if (is_string($value)) {
                        $cell->setValue(strtoupper($value));
                    }

                    $cell2 = $delegate->getCell("C{$row}");
                    $value = $cell2->getValue();
                    if (is_string($value)) {
                        $cell2->setValue(strtoupper($value));
                    }

                    $cell3 = $delegate->getCell("E{$row}");
                    $value = $cell3->getValue();
                    if (is_string($value)) {
                        $cell3->setValue(strtoupper($value));
                    }
                }

                // Apply styling to merged cell
                $sheet->getStyle("A{$lastRow}")->applyFromArray([
                    'font' => ['bold' => true],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_RIGHT,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);

                // Optional: Bold the total value in column E
                $sheet->getStyle("F{$lastRow}")->applyFromArray([
                    'font' => ['bold' => true],
                ]);

                // ✅ Apply border to all cells in use (A1 to last column/row)
                $sheet->getStyle("A1:{$highestColumn}{$lastRow}")->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['argb' => 'FF000000'],
                        ],
                    ],
                ]);
            },
        ];
    }
}
