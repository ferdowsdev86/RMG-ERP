<?php

namespace App\Exports\StoreInventory;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;
use App\Exports\StoreInventory\FabricInspectionMultiSheet\ExportFabricInspectionCut;
use App\Exports\StoreInventory\FabricInspectionMultiSheet\ExportFabricInspectionCutSecond;

class ExportFabricInspectionCutMulti extends DefaultValueBinder implements WithMultipleSheets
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
            'Worksheet 1' => new ExportFabricInspectionCut($this->data),
            'Worksheet 2' => new ExportFabricInspectionCutSecond($this->data),
        ];

        return $sheets;
    }
}
