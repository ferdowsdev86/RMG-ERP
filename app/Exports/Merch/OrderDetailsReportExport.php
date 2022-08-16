<?php

namespace App\Exports\Merch;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class OrderDetailsReportExport implements FromView, WithHeadingRow
{
    use Exportable;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function view(): View
    {
        $data = $this->data;
        $wash_columns = [];

        $wash_types = collect($data->report)->pluck('wash_type')->filter()->unique()->values()->all();
        if (count($wash_types) > 0) {
            foreach ($wash_types as $item) {
                $items = explode(',', $item);
                foreach ($items as $value) {
                    $wash_columns[] = trim($value);
                }
            }
        }
        $data->wash_columns = collect($wash_columns)->unique()->values()->all();
        // dd($data);
        return view('merch.reports.order-details',compact('data'));
        
    }
    public function headingRow(): int
    {
        return 3;
    }
}
