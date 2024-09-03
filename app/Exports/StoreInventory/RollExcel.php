<?php

namespace App\Exports\StoreInventory;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;
use App\Exports\StoreInventory\FabricInspectionMultiSheet\RollExcel as RollExcelView;
use App\Exports\StoreInventory\FabricInspectionMultiSheet\RollExcelPivot;

class RollExcel extends DefaultValueBinder implements WithMultipleSheets
{
    use Exportable;
    public $data;
    public function __construct($data)
    {
        $this->data = $data;
    }

    public function sheets(): array
    {
        $sheets = [
            'Worksheet 1' => new RollExcelPivot($this->data),
            'Worksheet 2' => new RollExcelView($this->data),
        ];

        return $sheets;
    }
}
