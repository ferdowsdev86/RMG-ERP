<?php

namespace App\Exports\Commercial;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;

class ExportEntryExcel implements FromView
{
    public $data, $columns;

    public function __construct($data, $columns)
    {
        $this->data = $data;
        $this->columns = $columns;
    }

    public function view(): View
    {
        return view('commercial.export.export_data.export_entry_list_excel', [
            'data' => $this->data,
            'columns' => $this->columns
        ]);
    }
}
