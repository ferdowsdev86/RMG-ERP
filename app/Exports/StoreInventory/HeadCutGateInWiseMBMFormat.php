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

class HeadCutGateInWiseMBMFormat extends DefaultValueBinder implements FromView, WithHeadingRow, ShouldAutoSize, WithEvents,WithCustomValueBinder
{
    use Exportable;
    public function __construct($data, $unitName)
    {
        $this->data = $data;
        $this->unitName = $unitName;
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

    public function view(): View
    {
        $export = $this->data;
        $unitName = $this->unitName;
        
        return view('store_inventory.export.head_cut_gate_in_wise_mbm_format', compact('export', 'unitName'));
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class    => function (AfterSheet $event) {
            },
        ];
    }
}

