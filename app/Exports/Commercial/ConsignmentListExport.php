<?php

namespace App\Exports\Commercial;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class ConsignmentListExport implements FromView, ShouldAutoSize
{
    public $data, $columns;

    public function __construct($data, $columns)
    {
        $this->data = $data;
        $this->columns = $columns;
    }

    public function view(): View
    {
        return view('commercial.import.local_chalan.consignment_list_export', [
            'data' => $this->data,
            'columns' => $this->columns
        ]);
    }
}
