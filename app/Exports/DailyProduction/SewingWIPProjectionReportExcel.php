<?php

namespace App\Exports\DailyProduction;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Events\AfterSheet;

class SewingWIPProjectionReportExcel implements FromView, WithHeadingRow, ShouldAutoSize
{
    use Exportable;

    public $data;
    public $heading;
    
    public function __construct($dailyProductionStatusData,$heading)
    {
        $this->data = $dailyProductionStatusData;
        $this->heading = $heading;
    }

    public function view(): View
    {
        $dailyProductionStatusData = $this->data;
        $heading = $this->heading;

        // return view('production_tracking.report.sewing-wip-report', compact('dailyProductionStatusData','heading'));
        return view('production_tracking.report.sewing-wip-projection-report', compact('dailyProductionStatusData','heading'));
    }

    public function headingRow(): int
    {
        return 3;
    }

}