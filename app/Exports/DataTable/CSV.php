<?php

namespace App\Exports\DataTable;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class CSV implements FromView
{
    public $data, $columns;

    public function __construct($data, $columns)
    {
        $this->data = $data;
        $this->columns = $columns;
    }

    public function view(): View
    {
        return view('datatable.csv', [
            'data' => $this->data,
            'columns' => $this->columns
        ]);
    }
}
