<?php

namespace App\Exports\StoreInventory\ErpStore;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class GateInToInventoryFabricExcel implements FromView, WithHeadingRow,ShouldAutoSize
{
    use Exportable;

    /**
     * Data variable
     *
     * @var array
     */
    public $data;

    /**
     * Heading variable
     *
     * @var array
     */
    public $attrs;

    /**
     * Construct function
     *
     * @param array $data
     * @param array $attrs
     */
    public function __construct(array $data, array $attrs)
    {
        $this->data = $data;
        $this->attrs = $attrs;
    }

    /**
     * View function
     *
     * @return View
     */
    public function view(): View
    {
        $data = $this->data;
        $attrs = $this->attrs;
        
        return view('store_inventory.ErpStockReport.gate-in-to-inventory-excel', compact('data', 'attrs'));
    }

    /**
     * Heading Row function
     *
     * @return integer
     */
    public function headingRow(): int
    {
        return 3;
    }

}
