<?php

namespace App\Exports\StoreInventory\FabricInspectionMultiSheet;

use Illuminate\Contracts\View\View;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithEvents;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use  Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;

class ExportFabricInspectionCutSecondNew extends DefaultValueBinder implements FromView, WithHeadingRow, WithTitle, ShouldAutoSize, WithEvents, WithCustomValueBinder
{
    use Exportable;
    public $data;
    public function __construct($data)
    {
        $this->data = $data;
    }
    public function bindValue(Cell $cell, $value)
    {
        if (is_numeric($value)) {
            $cell->setValueExplicit($value, DataType::TYPE_STRING);
            return true;
        }

        // else return default behavior
        return parent::bindValue($cell, $value);
    }

    public function title(): string
    {
        return 'Group Range';
    }

    public function view(): View
    {
        $export = $this->data;

        return view('store_inventory.inspection.fabric.fabric_inspection_export_cut_type_two_new', compact('export'));
    }

    public function setImage($workSheet)
    {
        $drawing = new Drawing();
        $drawing->setPath(public_path($this->data['gate']->hr_unit_logo));
        $drawing->setHeight(40);
        $drawing->setCoordinates("A1");
        $drawing->setWorksheet($workSheet);
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class    => function (AfterSheet $event) {
                $workSheet = $event->sheet->getDelegate();
                $this->setImage($workSheet);
            },
        ];
    }
}
