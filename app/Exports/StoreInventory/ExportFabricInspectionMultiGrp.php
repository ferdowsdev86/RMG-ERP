<?php

namespace App\Exports\StoreInventory;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;
use App\Exports\StoreInventory\FabricInspectionMultiSheet\ExportFabricInspectionGrp;
use App\Exports\StoreInventory\FabricInspectionMultiSheet\ExportFabricInspectionSecondGrp;

class ExportFabricInspectionMultiGrp extends DefaultValueBinder implements WithMultipleSheets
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
            'Worksheet 1' => new ExportFabricInspectionGrp($this->data),
            'Worksheet 2' => new ExportFabricInspectionSecondGrp($this->data),
        ];

        return $sheets;
    }
}
