<?php

namespace App\Exports\DailyProduction;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Events\AfterSheet;

class FinishingProductionExcel implements FromView, WithHeadingRow,ShouldAutoSize
{
    use Exportable;
    public function __construct($dailyProductionReportData, $headerData, $reportType, $byQr)
    {   
        $this->data = $dailyProductionReportData;
        $this->headerData= $headerData;
        $this->reportType = $reportType;
        $this->byQr = $byQr;
    }

    public function view(): View
    {
        $dailyProductionReportData = $this->data;
        $headerData = $this->headerData;
        $byQr = $this->byQr;

        if ($this->reportType == 'buyer-wise') {
            return view('production.report.finishing-production-report', compact('dailyProductionReportData','headerData', 'byQr'));
        }

        if ($this->reportType == 'floor-wise') {
            return view('production.report.finishing-production-report-floor-wise', compact('dailyProductionReportData','headerData', 'byQr'));
        }
    }

    public function headingRow(): int
    {
        return 3;
    }

}
