<?php

namespace App\Exports\DailyProduction;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Events\AfterSheet;

class SewingWIPReportExcel implements FromView, WithHeadingRow, ShouldAutoSize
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
        $data = $this->data->getData() ?? [];

    if (isset($data->reportType) && $data->reportType === 'shipment_status') {
        return view('production_tracking.report.shipment-status-report-new', compact('dailyProductionStatusData','heading'));
    } else if(isset($data->reportType) && $data->reportType === 'monthly_shipment_status'){
        return view('production_tracking.report.monthly-shipment-status-report-new', compact('dailyProductionStatusData','heading'));
    }else{
        return view('production_tracking.report.sewing-wip-report-new', compact('dailyProductionStatusData','heading'));
    }

        // if(){}
        // return view('production_tracking.report.sewing-wip-report', compact('dailyProductionStatusData','heading'));

    }

    public function headingRow(): int
    {
        return 3;
    }

}
