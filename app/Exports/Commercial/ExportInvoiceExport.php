<?php
namespace App\Exports\Commercial;

use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use  Maatwebsite\Excel\Concerns\ShouldAutoSize;

class ExportInvoiceExport implements FromView, WithHeadingRow, ShouldAutoSize
{
    use Exportable;
    public function __construct($data)
    {
        $this->data = $data;
    }
    
    public function view(): View
    {
        $export = $this->data;
        return view('commercial.export.export_data.invoice-excel', compact('export'));
    }

    public function headingRow(): int
    {
        return 10;
    }
}
