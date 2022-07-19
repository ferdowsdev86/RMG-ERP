<?php

namespace App\Exports\Store;

use Maatwebsite\Excel\Concerns\FromCollection;

use DB;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class ChemicalReportExport implements FromView, WithHeadingRow
{
    /**
    * @return \Illuminate\Support\Collection
    */
    use Exportable;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function view(): View
    {
        $fields = $this->data;
        if($fields['input']['report_type'] =="Item"){
        // dd('hi',$fields);
            return view('store.reports.excel-report',$fields);
        }else{
            return view('store.reports.excel-report',$fields);
        }
    }
    public function headingRow(): int
    {
        return 3;
    }
}
