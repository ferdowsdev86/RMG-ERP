<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Contracts\View\View;

class ShortCuttingPoExport implements FromView
{
    protected $unitData;
    protected $poData;
    protected $buyers;
    protected $unitName;
    protected $unitID;

    public function __construct($unitData, $poData, $buyers, $unitName, $unitID)
    {
        $this->unitData = $unitData;
        $this->poData = $poData;
        $this->buyers = $buyers;
        $this->unitName = $unitName;
        $this->unitID = $unitID;
    }

    public function view(): View
    {
        return view('production.short-cutting-po-excel',  [
            'unitData' => $this->unitData,
            'poData' => $this->poData,
            'buyers' => $this->buyers,
            'unitName' => $this->unitName,
            'unitID' => $this->unitID,
        ]);
    }
}
