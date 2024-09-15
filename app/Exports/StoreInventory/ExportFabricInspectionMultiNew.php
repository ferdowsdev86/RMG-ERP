<?php

namespace App\Exports\StoreInventory;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;
use App\Exports\StoreInventory\FabricInspectionMultiSheet\ExportFabricInspectionGrpNew;
use App\Exports\StoreInventory\FabricInspectionMultiSheet\ExportFabricInspectionSecondGrpNew;

class ExportFabricInspectionMultiNew extends DefaultValueBinder implements WithMultipleSheets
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
            'Worksheet 1' => new ExportFabricInspectionGrpNew($this->data),
            'Worksheet 2' => new ExportFabricInspectionSecondGrpNew($this->data),
        ];

        return $sheets;
    }
}
