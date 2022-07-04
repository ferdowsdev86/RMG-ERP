<?php
namespace App\Exports\Compliance;

use Maatwebsite\Excel\Concerns\FromCollection;

use DB;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use  Maatwebsite\Excel\Concerns\ShouldAutoSize;

class MasterReportExport implements FromView, WithHeadingRow, ShouldAutoSize
{
    public function __construct($data)
    {
        $this->data = $data;
    }
    use Exportable;
    /**
     * @return \Illuminate\Support\Collection
     */
    public function view(): View
    {
        $fields = $this->data;
        // dd($fields);
        return view('compliance.report.master-info-excel', $fields);
    }
    public function headingRow(): int
    {
        return 10;
    }
}
