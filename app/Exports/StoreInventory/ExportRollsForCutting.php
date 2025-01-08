<?php

namespace App\Exports\StoreInventory;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use  Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;
use Maatwebsite\Excel\Concerns\WithTitle;

class ExportRollsForCutting extends DefaultValueBinder implements FromView, WithHeadingRow, WithTitle, ShouldAutoSize, WithEvents, WithCustomValueBinder
{
    use Exportable;

    public $data;

    public function __construct($data)
    {
        $this->data = $data;
    }
    
    public function bindValue(Cell $cell, $value)
    {
        return parent::bindValue($cell, $value);
    }

    public function title(): string
    {
        return 'Sheet 1';
    }

    public function view(): View
    {
        $export = $this->data;

        return view('store_inventory.inspection.fabric.export_rolls_for_cutting', compact('export'));
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class    => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $sheet->mergeCells('A1:M1');
                $sheet->getStyle('A1')->applyFromArray([
                    'alignment' => [
                        'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                    ],
                ]);
                $sheet->setAutoFilter('A3:M3');
            },
        ];
    }
}
