<?php

namespace App\Exports\MachineInventory;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class ExportDayEfficiencyByDateRange implements FromView
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function view(): View
    {
        return view('machine_inventory.day_efficiency.date-range-excel', [
            'data' => $this->data
        ]);
    }
}
