<?php

namespace App\Exports\StoreInventory\GateIn;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class GateInDetailsExport implements FromView, WithHeadingRow,ShouldAutoSize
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
    public $columns;
    
    /**
     * Construct function
     *
     * @param array $data
     * @param array $columns
     */
    public function __construct(array $data, array $columns)
    {
        $this->data = $data;
        $this->columns = $columns;
    }

    /**
     * View function
     *
     * @return View
     */
    public function view(): View
    {
        $data = $this->data;
        $columns = $this->columns;

        return view('store_inventory.gateIn.gate-in-details-export', compact('data', 'columns'));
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
