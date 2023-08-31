<?php

namespace App\Exports\StoreInventory;

use Maatwebsite\Excel\Concerns\Exportable;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use App\Exports\StoreInventory\FabricInspectionMultiSheet\ExportFabricInspection;
use App\Exports\StoreInventory\FabricInspectionMultiSheet\ExportFabricInspectionSecond;

class ExportFabricInspectionMulti extends DefaultValueBinder implements WithMultipleSheets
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
            'Worksheet 1' => new ExportFabricInspection($this->data),
            'Worksheet 2' => new ExportFabricInspectionSecond($this->data),
        ];

        return $sheets;
    }
}
