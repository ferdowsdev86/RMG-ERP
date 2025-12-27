<?php

namespace App\Exports\StoreInventory;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;
use App\Exports\StoreInventory\FabricInspectionMultiSheet\CEILShadeShrinkageRolls;
use App\Exports\StoreInventory\FabricInspectionMultiSheet\CeilShadeShrinkageSummary;
use App\Exports\StoreInventory\FabricInspectionMultiSheet\ExportFabricInspectionCutNew;
use App\Exports\StoreInventory\FabricInspectionMultiSheet\CEILShadeShrinkageGroupRanges;
use App\Exports\StoreInventory\FabricInspectionMultiSheet\ExportFabricInspectionCutSummery;
use App\Exports\StoreInventory\FabricInspectionMultiSheet\ExportFabricInspectionCutSecondNew;

class ExportExcelForShadeShrinkageAttachmentMail extends DefaultValueBinder implements WithMultipleSheets
{
    use Exportable;
    public $data;
    public function __construct($data)
    {
        $this->data = $data;
    }

    public function sheets(): array
    {

        // if (!empty($this->data['inspection_data_grouped'])) {
        //     $sheets = [
        //         // 'Worksheet 1' => new ExportFabricInspectionCutSummery($this->data),
        //         'Worksheet 1' => new CeilShadeShrinkageSummary($this->data)

        //         // 'Worksheet 2' => new ExportFabricInspectionCutNew($this->data),
        //         // 'Worksheet 3' => new ExportFabricInspectionCutSecondNew($this->data),
        //     ];
        // } 
        // // else {
        // //     $sheets = [
        // //         'Worksheet 2' => new ExportFabricInspectionCutNew($this->data),
        // //         'Worksheet 3' => new ExportFabricInspectionCutSecondNew($this->data),
        // //     ];
        // // }

        // return $sheets;
        return [
            'Worksheet 1' => new CEILShadeShrinkageSummary($this->data),
            'Worksheet 2' => new CEILShadeShrinkageRolls($this->data),
            'Worksheet 3' => new CEILShadeShrinkageGroupRanges($this->data),
        ];
    }
}
