<?php

namespace App\Exports\Merch;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Events\AfterSheet;

class OrderPOBookingReportThreadExcel implements FromView, WithHeadingRow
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
        return view('merch.reports.order-po-booking-thread-excel',$fields);
        
    }
    public function headingRow(): int
    {
        return 3;
    }

}
