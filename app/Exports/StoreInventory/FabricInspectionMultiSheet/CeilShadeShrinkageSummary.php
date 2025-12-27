<?php

namespace App\Exports\StoreInventory\FabricInspectionMultiSheet;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;



class CeilShadeShrinkageSummary extends DefaultValueBinder implements FromView, WithTitle, WithHeadingRow, ShouldAutoSize, WithEvents, WithCustomValueBinder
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
        return 'Summery';
    }

    public function view(): View
    {
        $inspection_data_grouped = $this->data['inspection_data_grouped'];
        $export = $this->data;
        return view('store_inventory.inspection.fabric.ceil_ss_summary', compact('inspection_data_grouped', 'export'));
        // return view('store_inventory.inspection.fabric.fabric_inspection_export_cut_summery1', compact('inspection_data_grouped', 'export'));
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
