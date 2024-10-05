<?php
namespace App\Exports\DailyProduction;


use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;

class CutCompleteExport implements FromView
{
    public $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function view(): View
    {
        return view('production.cut-complete.excel', [
            'data' => $this->data
        ]);
    }
}
