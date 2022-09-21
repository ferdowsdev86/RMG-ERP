<?php
namespace App\Exports\Commercial;

use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;


class BillOfLadingExport implements FromView, WithHeadingRow
{
    use Exportable;
    public function __construct($data)
    {
        $this->data = $data;
    }
    
    public function view(): View
    {
        $export = $this->data;
        // dd($export);
        
        return view('commercial.export.export_document.bill_of_lading_excel', compact('export'));
    }

    

}
