<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class GroupedDataMultiSheetExport implements WithMultipleSheets
{
    protected $mbmData = [];
    protected $ceilData = [];
    protected $aqlData = [];

    public function __construct($data)
    {
        foreach ($data as $unitId => $rows) {
            if ($unitId == 1) {
                $this->mbmData = array_values($rows);
            } elseif ($unitId == 2) {
                $this->ceilData = array_values($rows);
            } elseif ($unitId == 3) {
                $this->aqlData = array_values($rows);
            }
        }
    }

    public function sheets(): array
    {
        $sheets = [];

        if (!empty($this->mbmData)) {
            $sheets[] = new GroupedDataExport($this->mbmData, 'MBM');
        }

        if (!empty($this->ceilData)) {
            $sheets[] = new GroupedDataExport($this->ceilData, 'CEIL');
        }

        if (!empty($this->aqlData)) {
            $sheets[] = new GroupedDataExport($this->aqlData, 'AQL');
        }

        return $sheets;
    }
}
