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


    public function registerEvents(): array

    {

        return [

            AfterSheet::class    => function (AfterSheet $event) {
            },

        ];
    }
}
