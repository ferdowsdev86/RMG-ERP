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
    public $with_use_n_use_balance = false;
    public function __construct($data, $with_use_n_use_balance = false)
    {
        $this->data = $data;
        $this->with_use_n_use_balance = $with_use_n_use_balance == 'true' ? true : false;
    }

    public function sheets(): array
    {
        $sheets = [
            'Worksheet 1' => new ExportFabricInspectionGrpNew($this->data),
            'Worksheet 2' => new ExportFabricInspectionSecondGrpNew($this->data, $this->with_use_n_use_balance),
        ];

        return $sheets;
    }
}
