<?php

namespace App\Exports\Merch;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class OrderPOBookingReportExcel implements FromView, WithHeadingRow
{
    use Exportable;

    public function __construct($excel_data)
    {
        $this->data = $excel_data;
    }

    public function view(): View
    {
        $fields = $this->data;
        // dd($fields);
        return view('merch.reports.order-po-booking-excel',$fields);
        
    }
    public function headingRow(): int
    {
        return 3;
    }
}
