<?php

namespace App\Exports\StoreInventory;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;
use App\Exports\StoreInventory\FabricInspectionMultiSheet\ExportFabricInspectionCutGrp;
use App\Exports\StoreInventory\FabricInspectionMultiSheet\ExportFabricInspectionCutSummery;
use App\Exports\StoreInventory\FabricInspectionMultiSheet\ExportFabricInspectionCutNew;
use App\Exports\StoreInventory\FabricInspectionMultiSheet\ExportFabricInspectionCutSecondGrp;
use App\Exports\StoreInventory\FabricInspectionMultiSheet\ExportFabricInspectionCutSecondNew;

class ExportFabricInspectionCutMultiNew extends DefaultValueBinder implements WithMultipleSheets
{
    use Exportable;
    public $data;
    public function __construct($data)
    {
        $this->data = $data;
    }

    public function sheets(): array
    {
        if (!empty($this->data['inspection_data_grouped'])) {
            $sheets = [
                'Worksheet 1' => new ExportFabricInspectionCutSummery($this->data),

                'Worksheet 2' => new ExportFabricInspectionCutNew($this->data),
                'Worksheet 3' => new ExportFabricInspectionCutSecondNew($this->data),
            ];
        } else {
            $sheets = [
                'Worksheet 2' => new ExportFabricInspectionCutNew($this->data),
                'Worksheet 3' => new ExportFabricInspectionCutSecondNew($this->data),
            ];
        }

        return $sheets;
    }
}
