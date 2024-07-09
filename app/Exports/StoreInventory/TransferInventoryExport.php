<?php

namespace App\Exports\StoreInventory;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;

class TransferInventoryExport implements FromView
{
    public $data, $columns;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function view(): View
    {
        return view('store_inventory.transfer-inventory.export', [
            'data' => $this->data
        ]);
    }
}
