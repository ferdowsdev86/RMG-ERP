<?php

namespace App\Exports\DailyProduction;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Events\AfterSheet;

class DailyProductionReportExcel implements FromView, WithHeadingRow,ShouldAutoSize
{
    use Exportable;
    public function __construct($dailyProductionReportData)
    {
        $this->data = $dailyProductionReportData;
    }

    public function view(): View
    {
        $dailyProductionReportData = $this->data;

        return view('production_tracking.report.daily-production-report-content', compact('dailyProductionReportData'));

    }

    public function headingRow(): int
    {
        return 3;
    }

}
