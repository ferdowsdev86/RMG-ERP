<?php

namespace App\Exports\StoreInventory;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;
use App\Exports\StoreInventory\FabricInspectionMultiSheet\RollExcelOrder;
use App\Exports\StoreInventory\FabricInspectionMultiSheet\RollExcelPivot;
use App\Exports\StoreInventory\FabricInspectionMultiSheet\RollExcel as RollExcelView;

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

        // if (count($this->data['po_data']) > 5) {
        //     $sheets['Worksheet 3'] = new RollExcelOrder($this->data);
        // }

        return $sheets;
    }
}
