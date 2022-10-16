<?php

namespace App\Exports\StoreInventory;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class WarehouseInventoryReportExport implements FromView, WithHeadingRow
{
    use Exportable;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function view(): View
    {
        $data = $this->data;
        return view('store_inventory.reports.warehouse_inventory_excel',$data);
        
    }
    public function headingRow(): int
    {
        return 3;
    }

  
}
