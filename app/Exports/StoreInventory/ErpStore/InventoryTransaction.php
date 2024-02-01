<?php

namespace App\Exports\StoreInventory\ErpStore;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class InventoryTransaction implements FromView, WithHeadingRow,ShouldAutoSize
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
    public $heading;
    
    /**
     * Construct function
     *
     * @param array $data
     * @param array $heading
     */
    public function __construct(array $data, array $heading)
    {
        $this->data = $data;
        $this->heading = $heading;
    }

    /**
     * View function
     *
     * @return View
     */
    public function view(): View
    {
        $data = $this->data;
        $heading = $this->heading;

        return view('store_inventory.ErpStockReport.inventort-transaction', compact('data', 'heading'));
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
