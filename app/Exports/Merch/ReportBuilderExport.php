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
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
class ReportBuilderExport implements FromView, WithHeadingRow,ShouldAutoSize,WithEvents,WithColumnFormatting
{
    use Exportable;

    public $data;
    public $page_type;
    public function __construct($data, $page_type)
    {
        $this->data = $data;
        $this->page_type = $page_type;
    }

    public function view(): View
    {
        $fields = $this->data;

        if ($this->page_type == 'report_builder' && $fields['input']['report_type'] == "po_cutting_sheet") {
            return view('merch.reports.po-cutting-sheet-excel', $fields);
        } else if ($this->page_type == 'report_builder' && ($fields['input']['report_type'] == "capacity_utilization" || $fields['input']['report_type'] == "capacity_utilization_prod_unit_base")) {
            return view('merch.reports.capacity-utilization-excel', $fields);
        } else if ($this->page_type == 'report_builder' && $fields['input']['report_type'] == "cutting_to_ship") {
            return view('merch.reports.cutting_to_ship_excel', $fields);
        } else if ($this->page_type == 'report_builder' && $fields['input']['report_type'] == "sales_turnover") {
            return view('merch.reports.sales_turnover', $fields);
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

    public function columnFormats(): array
    {
        return [
            // 'O' => NumberFormat::FORMAT_CURRENCY_USD,
            // 'P' => NumberFormat::FORMAT_CURRENCY_USD,
        ];
    }

    public function registerEvents(): array
    {

        return [

            AfterSheet::class    => function (AfterSheet $event) {
                $event->sheet->getDelegate()->getStyle('A1:A5000')->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
                $event->sheet->getDelegate()->getStyle('B1:B5000')->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
                $event->sheet->getDelegate()->getStyle('C1:C5000')->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
                $event->sheet->getDelegate()->getStyle('D1:D5000')->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
                $event->sheet->getDelegate()->getStyle('E1:E5000')->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
                $event->sheet->getDelegate()->getStyle('F1:F5000')->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
                $event->sheet->getDelegate()->getStyle('G1:G5000')->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
                $event->sheet->getDelegate()->getStyle('H1:H5000')->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
                $event->sheet->getDelegate()->getStyle('I1:I5000')->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
                $event->sheet->getDelegate()->getStyle('J1:J5000')->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
                $event->sheet->getDelegate()->getStyle('K1:K5000')->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
                $event->sheet->getDelegate()->getStyle('L1:L5000')->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
                $event->sheet->getDelegate()->getStyle('M1:M5000')->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
                $event->sheet->getDelegate()->getStyle('N1:N5000')->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
                $event->sheet->getDelegate()->getStyle('O1:O5000')->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
                $event->sheet->getDelegate()->getStyle('P1:P5000')->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
                $event->sheet->getDelegate()->getStyle('Q1:Q5000')->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
                $event->sheet->getDelegate()->getStyle('R1:R5000')->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
                $event->sheet->getDelegate()->getStyle('S1:S5000')->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
                $event->sheet->getDelegate()->getStyle('T1:T5000')->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
            },

        ];
    }
    public function headingRow(): int
    {
        return 3;
    }
}
