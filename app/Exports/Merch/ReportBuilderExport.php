<?php

namespace App\Exports\Merch;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ReportBuilderExport implements FromView, WithHeadingRow
{
    use Exportable;

    public function __construct($data, $page_type)
    {
        $this->data = $data;
        $this->page_type = $page_type;
    }

    public function view(): View
    {
        $fields = $this->data;
        if($this->page_type == 'report_builder' && $fields['input']['report_type'] =="po_cutting_sheet"){
            return view('merch.reports.po-cutting-sheet-excel',$fields);
        }else if($this->page_type == 'report_builder' && $fields['input']['report_type'] =="order_po_details") {
            
            if(isset($fields['input']['po_export'])){
                return view('merch.reports.order-po-details-excel-po-wise',$fields);
            }else{
                return view('merch.reports.order-po-details-excel',$fields);
            }
            
        }else{
            return view('merch.reports.builder-excel',$fields);
        }
    }
    public function headingRow(): int
    {
        return 3;
    }
}
