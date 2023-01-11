<?php

namespace App\Exports\Merch;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class MerchShipmentScheduleExcel implements FromView, WithHeadingRow
{
    use Exportable;

    public function __construct($excel_data)
    {
        $this->data = $excel_data;
    }

    public function view(): View
    {
        $data = $this->data;
       
        return view('merch.reports.merch-shipment-schedule-excel',compact('data'));
        
    }
    public function headingRow(): int
    {
        return 3;
    }
}
