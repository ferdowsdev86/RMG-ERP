<?php

namespace App\Exports\Merch;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class PiDetailsReportExport implements FromView, WithHeadingRow
{
    use Exportable;

    public function __construct($getPI)
    {
        $this->getPI = $getPI;
    }

    public function view(): View
    {
        $getPI = $this->getPI;
        return view('merch.reports.pi-details',$getPI);

    }
    public function headingRow(): int
    {
        return 3;
    }
}
