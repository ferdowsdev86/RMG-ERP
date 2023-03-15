<?php

namespace App\Exports\Merch;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;

class ReportBuilderExport implements FromView, WithHeadingRow
{
    use Exportable;

    public function __construct($data, $page_type)
    {
        $this->data = $data;
        // dd($data);
        $this->page_type = $page_type;
    }

    public function view(): View
    {
        $fields = $this->data;

        if ($this->page_type == 'report_builder' && $fields['input']['report_type'] == "po_cutting_sheet") {
            return view('merch.reports.po-cutting-sheet-excel', $fields);
        } else if ($this->page_type == 'report_builder' && $fields['input']['report_type'] == "capacity_utilization") {
            return view('merch.reports.capacity-utilization-excel', $fields);
        } else if ($this->page_type == 'report_builder' && $fields['input']['report_type'] == "order_po_details") {
            $wash_columns = [];
            $wash_types = collect($fields['data'])->pluck('wash_type')->filter()->unique()->values()->all();
            if (count($wash_types) > 0) {
                foreach ($wash_types as $item) {
                    $items = explode(',', $item);
                    foreach ($items as $value) {
                        $wash_columns[] = trim($value);
                    }
                }
            }
            $fields['wash_columns'] = collect($wash_columns)->unique()->values()->all();

            if (isset($fields['input']['po_export'])) {
                return view('merch.reports.order-po-details-excel-po-wise', $fields);
            } else {
                return view('merch.reports.order-po-details-excel', $fields);
            }

        } else {
            $wash_columns = [];
            if ($fields['input']['report_type'] == "style_details" || $fields['input']['report_type'] == "order_details" || $fields['input']['report_type'] == "pcd_incorrect" || $fields['input']['report_type'] == "shipment_schedule") {
                $wash_types = collect($fields['data'])->pluck('wash_type')->filter()->unique()->values()->all();
                if (count($wash_types) > 0) {
                    foreach ($wash_types as $item) {
                        $items = explode(',', $item);
                        foreach ($items as $value) {
                            $wash_columns[] = trim($value);
                        }
                    }
                }
                $fields['wash_columns'] = collect($wash_columns)->unique()->values()->all();
            } else {
                $fields['wash_columns'] = $wash_columns;
            }

            return view('merch.reports.builder-excel', $fields);
        }
    }



    // public function columnFormats(): array
    // {
    //     $fields = $this->data;

    //     if($fields['input']['report_type'] == "order_po_details" || $fields['input']['report_type'] == "order_details"){
    //         return [
    //             'K' => NumberFormat::FORMAT_DATE_YYYYMMDD,
    //             'L' => NumberFormat::FORMAT_DATE_YYYYMMDD,
    
    //         ];

    //     }

        
    // }
    public function headingRow(): int
    {
        return 3;
    }
}
