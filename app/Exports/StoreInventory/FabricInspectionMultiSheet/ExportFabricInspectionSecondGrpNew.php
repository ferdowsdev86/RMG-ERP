<?php

namespace App\Exports\StoreInventory\FabricInspectionMultiSheet;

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

class ExportFabricInspectionSecondGrpNew extends DefaultValueBinder implements FromView, WithHeadingRow, WithTitle, ShouldAutoSize, WithEvents, WithCustomValueBinder
{
    use Exportable;

    public $data;
    public $with_use_n_use_balance;

    public function __construct($data, $with_use_n_use_balance)
    {
        $this->data = $data;
        $this->with_use_n_use_balance = $with_use_n_use_balance;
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
        $with_use_n_use_balance = $this->with_use_n_use_balance;

        return view('store_inventory.inspection.fabric.fabric_inspection_export_type_two_grp_new', compact('export', 'with_use_n_use_balance'));
    }


    public function registerEvents(): array
    {
        return [
            AfterSheet::class    => function (AfterSheet $event) {
                $event->sheet->getStyle('A9')->getAlignment()->setWrapText(true);
                $event->sheet->getStyle('B9')->getAlignment()->setWrapText(true);
                $event->sheet->getStyle('C9')->getAlignment()->setWrapText(true);
                $event->sheet->getStyle('D9')->getAlignment()->setWrapText(true);
                $event->sheet->getStyle('E9')->getAlignment()->setWrapText(true);
                $event->sheet->getStyle('F9')->getAlignment()->setWrapText(true);
                $event->sheet->getStyle('G9')->getAlignment()->setWrapText(true);
                $event->sheet->getStyle('H9')->getAlignment()->setWrapText(true);
                $event->sheet->getStyle('I9')->getAlignment()->setWrapText(true);
                $event->sheet->getStyle('J9')->getAlignment()->setWrapText(true);
                $event->sheet->getStyle('K9')->getAlignment()->setWrapText(true);
                $event->sheet->getStyle('L9')->getAlignment()->setWrapText(true);
                $event->sheet->getStyle('M9')->getAlignment()->setWrapText(true);
                $event->sheet->getStyle('N9')->getAlignment()->setWrapText(true);
            },
        ];
    }
}
