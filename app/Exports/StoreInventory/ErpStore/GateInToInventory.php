<?php

namespace App\Exports\StoreInventory\ErpStore;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class GateInToInventory implements FromView, WithHeadingRow,ShouldAutoSize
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
        // dd($attrs);
        if(!empty($attrs['prev_request']['has_summary'])){
            return view('store_inventory.ErpStockReport.inventory-stock-summary', compact('data', 'attrs'));
        }else if(!empty($attrs['title'] === "Stock Booking Reports")){
            return view('store_inventory.ErpStockReport.stock-booking-transaction', compact('data', 'attrs'));
        }else if(!empty($attrs['title'] === "Stock Booking Reports")){
            return view('store_inventory.ErpStockReport.stock-booking-transaction', compact('data', 'attrs'));
        }else if(!empty($attrs['title'] === "Skill Matrix List")){
            return view('industrial_engineering.skill-matrix.excel-skill-matrix-list', compact('data', 'attrs'));
        }else{

            return view('store_inventory.ErpStockReport.gate-in-to-inventory', compact('data', 'attrs'));
        }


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
