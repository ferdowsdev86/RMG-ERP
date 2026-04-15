<?php
namespace App\Exports\StoreInventory\ErpStore;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithDrawings;
use Maatwebsite\Excel\Concerns\WithEvents;

// use Maatwebsite\Excel\Concerns\WithStyles;

use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class FabricInventoryStatus implements FromArray, WithHeadings, WithEvents, WithDrawings, ShouldAutoSize, WithColumnWidths
{
    protected $data;
    protected $unit;
    public function __construct(array $data, array $unit)
    {
        $this->data = array_merge([
            ['', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', ''],
            ['', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', ''],
            ['', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', ''],
            ['', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '']
        ], $data);

        $this->unit = $unit;
    }
    
    public function array(): array
    {
        return $this->data;
    }
    
    public function headings(): array
    {
        return [[''], [''], [''], ['']];
    }
        
    public function drawings() 
    { 
        $drawing = new Drawing(); 
        $drawing->setName($this->unit['hr_unit_short_name']); 
        $drawing->setDescription($this->unit['hr_unit_name']); 
        $drawing->setPath(public_path($this->unit['hr_unit_logo'])); 
        $drawing->setHeight(60);
        $drawing->setCoordinates('A1'); 
        $drawing->setOffsetX(10); 
        $drawing->setOffsetY(10); 
    
        return $drawing; 
    }

    public function styles(Worksheet $sheet) 
    { 
        $sheet->mergeCells('A1:B4'); 
        $sheet->mergeCells('C1:P4'); 
        $sheet->setCellValue('C1', "Fabric Inventory Status"); 
        $sheet->getStyle('C1')->applyFromArray([ 
            'font' => [ 'bold' => true, 'size' => 20, ], 
            'alignment' => [ 'horizontal' => 'center', 'vertical' => 'center', 'wrapText' => true, ] 
        ]); 
        $sheet->getStyle('A1:P5000')->getAlignment()->setWrapText(true); 
        
        return []; 
    }

    public function columnWidths(): array 
    { 
        return [ 
            'A' => 8,
            'B' => 12,
            'C' => 20,
            'D' => 12,
            'E' => 10,
            'F' => 10,
            'G' => 20,
            'H' => 25,
            'I' => 8,
            'J' => 10,
            'K' => 10,
            'L' => 10,
            'M' => 10,
            'N' => 10,
            'O' => 10,
            'P' => 25,
            'Q' => 25,
        ]; 
    }
 
    public function registerEvents(): array 
    { 
        return [ 
            AfterSheet::class => function (AfterSheet $event) { 
                $sheet = $event->sheet->getDelegate();
                $sheet->mergeCells('A1:B4');
                $sheet->mergeCells('C1:Q4'); 
                $sheet->setCellValue('C1', 'Fabric Inventory Status'); 
                $sheet->getStyle('C1')->applyFromArray([ 
                    'font' => [ 'bold' => true, 'size' => 22, ], 
                    'alignment' => [ 'horizontal' => 'center', 'vertical' => 'center', ], 
                ]);
                $sheet->getStyle('A5:' . $sheet->getHighestColumn() . '5')->applyFromArray([ 
                    'font' => [ 'bold' => true, 'size' => 12, 'color' => [ 'rgb' => 'FFFFFF' ] ], 
                    'alignment' => [ 'horizontal' => 'center', 'vertical' => 'center', ], 
                    'fill' => [ 
                        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 
                        'startColor' => ['rgb' => '008026'],
                    ], 
                    'borders' => [ 
                        'allBorders' => [ 'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN, ], 
                    ], 
                ]); 
                $sheet->getStyle('A6:K' . $sheet->getHighestRow())->applyFromArray([ 
                    'alignment' => [ 'horizontal' => 'center', 'vertical' => 'center', ], 
                    'borders' => [
                        'allBorders' => [ 'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN, ], 
                    ], 
                ]); 
                $sheet->getStyle('L6:O' . $sheet->getHighestRow())->applyFromArray([
                    'alignment' => [ 'horizontal' => 'center', 'vertical' => 'center', ], 
                    'borders' => [ 
                        'allBorders' => [ 
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN, 
                        ], 
                    ], 
                ]); 
                $sheet->getStyle('P6:P' . $sheet->getHighestRow())->applyFromArray([ 
                    'alignment' => [ 'horizontal' => 'center', 'vertical' => 'center', ], 
                    'borders' => [ 
                        'allBorders' => [ 'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN, ], 
                    ], 
                ]);
                
                $lastRow = $sheet->getHighestRow(); 
                $lastColumn = $sheet->getHighestColumn(); 
                $sheet->getStyle('A5:' . $lastColumn . $lastRow)->applyFromArray([ 
                    'borders' => [ 
                        'allBorders' => [ 
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN, 
                        ] 
                    ] 
                ]);
                $sheet->getStyle('A:P')->getAlignment()->setWrapText(true); 
                $sheet->setAutoFilter('A5:' . $sheet->getHighestColumn() . '5'); 
                $shortExColumn = 'L'; 
                $startRow = 7; 
                $endRow = $sheet->getHighestRow(); 
                for ($row = $startRow; $row <= $endRow; $row++) { 
                    $cell = $shortExColumn . $row; 
                    $value = $sheet->getCell($cell)->getValue(); 
                    if (!is_numeric($value)) { 
                        continue; 
                    } 
                    if ($value > 0) { 
                        $sheet->getStyle($cell)->applyFromArray([ 
                            'font' => ['color' => ['rgb' => 'FF0000'], 'bold' => true], 
                            'alignment' => [ 'horizontal' => 'center', 'vertical' => 'center', ], 
                        ]); 
                        $sheet->setCellValue($cell, "($value)"); 
                    } elseif ($value < 0) {
                        $sheet->getStyle($cell)->applyFromArray([ 
                            'font' => ['color' => ['rgb' => '008000'], 'bold' => true], 
                            'alignment' => [ 'horizontal' => 'center', 'vertical' => 'center', ], 
                        ]); 
                        $sheet->setCellValue($cell, abs($value)); 
                    } else {
                        $sheet->getStyle($cell)->applyFromArray([ 
                            'font' => ['color' => ['rgb' => '008000'], 'bold' => true], 
                            'alignment' => [ 'horizontal' => 'center', 'vertical' => 'center', ], 
                        ]); 
                        $sheet->setCellValue($cell, 0); 
                    } 
                } 
            }, 
        ]; 
    } 
}