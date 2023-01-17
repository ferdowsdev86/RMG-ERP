<?php
namespace App\Exports\Commercial;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class BFOrderDetailsExport implements FromView, WithHeadingRow
{
    use Exportable;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function view(): View
    {
        $fields = $this->data;
        // dd($fields);
        return view('commercial.reports.budget-forcasting-order-details-excel',$fields);

    }
    public function headingRow(): int
    {
        return 3;
    }
}
