<?php

namespace App\Exports\DailyProduction;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Events\AfterSheet;

class CuttingProductionReportExcel implements FromView, WithHeadingRow,ShouldAutoSize
{
    use Exportable;
    public function __construct($dailyProductionReportData,$headerData)
    {
        $this->data = $dailyProductionReportData;
        $this->headerData= $headerData;
    }

    public function view(): View
    {
        $dailyProductionReportData = $this->data;
        $headerData = $this->headerData;

        return view('production.report.cutting-production-report-excel', compact('dailyProductionReportData','headerData'));

    }

    public function headingRow(): int
    {
        return 3;
    }

}
