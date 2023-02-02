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

    protected $data;

    public function __construct($excel_data)
    {
        $this->data = $excel_data;
    }

    public function view(): View
    {
        // dd($fields);

        if (in_array($this->data['reportType'], ['Zipper', 'Hidden Zipper'])) {
            return view('merch.reports.order-po-zipper-booking-excel', $this->data);
        } else
            return view('merch.reports.order-po-booking-excel', $this->data);


    }

    public function headingRow(): int
    {
        return 3;
    }
}
