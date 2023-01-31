<?php

namespace App\Exports\StoreInventory;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;

class FebricInspectionExport implements FromView
{
    public $data, $columns;

    public function __construct($data, $columns)
    {
        $this->data = $data;
        $this->columns = $columns;
    }

    public function view(): View
    {
        return view('store_inventory.inspection.fabric.export', [
            'data' => $this->data,
            'columns' => $this->columns
        ]);
    }
}
