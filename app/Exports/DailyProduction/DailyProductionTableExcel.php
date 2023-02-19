<?php

namespace App\Exports\DailyProduction;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Events\AfterSheet;

class DailyProductionTableExcel implements FromView, WithHeadingRow, ShouldAutoSize
{
    use Exportable;

    public $data, $filterHeader;

    public function __construct($dailyProductionExcelData, $filterHeader)
    {
        $this->data = $dailyProductionExcelData;
        $this->filterHeader = $filterHeader;
    }

    public function view(): View
    {
        $dailyProductionExcelData = $this->data;
        $filterHeader = $this->filterHeader;

        return view('production_tracking.report.daily-production-report', compact('dailyProductionExcelData', 'filterHeader'));

    }

    public function headingRow(): int
    {
        return 3;
    }

}
