<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class MultiArraySheetsExport implements WithMultipleSheets
{
    protected $titleToArray;

    public function __construct(array $titleToArray)
    {
        $this->titleToArray = $titleToArray;
    }

    public function sheets(): array
    {
        $sheets = [];
        foreach ($this->titleToArray as $title => $data) {
            $sheets[] = new ArraySheetExport($data, $title);
        }
        return $sheets;
    }
}
