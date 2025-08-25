<?php

namespace App\Exports\MachineInventory;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class DayEfficiencyExport implements FromCollection, WithHeadings, WithEvents
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        $rows = collect();
        foreach ($this->data as $unit => $_data) {
            foreach ($_data as $dateWise) {
                foreach ($dateWise->details as $item) {
                    
                    $rows->push([
                        $item->type == 2 ? '' : $unit,
                        $item->type == 2 ? '' : $dateWise->report_date,
                        $item->floor_name,
                        $item->line_name,
                        $item->style_no,
                        $item->order_code,
                        $item->po_no,
                        $item->color_name,
                        $item->buyer,
                        $item->product_category,
                        $item->fob,
                        $item->costing_smv,
                        $item->sewing_smv,
                        $item->plan_manpower,
                        $item->plan_target,
                        $item->plan_working_hour,
                        $item->plan_man_hour,
                        $item->plan_sah,
                        $item->plan_target_efficiency,
                        $item->precost_cm,
                        $item->manpower,
                        $item->helper,
                        $item->iron_man,
                        $item->total_manpower,
                        $item->plan_vs_present_manpower,
                        $item->day_working_hour,
                        $item->input_qty,
                        $item->output_qty,
                        $item->wip,
                        $item->sewing_start_date,
                        $item->running_days,
                        $item->man_hours_per_po,
                        $item->total_day_man_hrs,
                        $item->day_sah,
                        $item->efficiency,
                        $item->line_efficiency,
                        $item->cpm,
                        $item->line_cost_as_per_cm,
                        $item->line_earn_as_per_cm,
                        $item->profit_vs_loss,
                        $item->remarks, 
                        $item->type
                    ]);
                }
            }
        }
        return $rows;
    }

    public function headings(): array
    {
        return [
            'Unit', 'Production Date', 'Floor', 'Line', 'Style No', 'Order Code', 'PO No',
            'Color', 'Buyer', 'Product Category', 'FOB', 'Costing SMV', 'Sewing SMV', 
            'Plan MP', 'Plan Target', 'Plan WH', 'Plan Man Hour', 'Plan SAH', 'Plan Target Effi %', 
            'Precost CM ($)', 'MO', 'HP', 'IM', 'Total Manpower', 'Plan Vs Present MP', 'Day Working Hour', 
            'Input Qty (Pcs)', 'Total Output Qty (Pcs)', 'WIP', 'Sewing Start Date', 'Running Days', 'Man Hours Per(PO)', 
            'Total Day Man Hour', 'Day SAH', 'Efficiency %', 'Line Efficiency %', 'CPM ($)', 'Line Cost as Per CPM', 
            'Line Earn as Per CM', 'Profit/ Loss', 'Remarks', 'Type'
        ];
    }

    // public function registerEvents(): array
    // {
    //     return [
    //         AfterSheet::class => function(AfterSheet $event) {
    //             $sheet = $event->sheet;
    //             $row = 2; // assuming row 1 is headings
    //             foreach ($this->data as $unit => $_data) {
    //                 foreach ($_data as $dateWise) {
    //                     foreach ($dateWise->details as $item) {
    //                         if ($item->type == 2) {
    //                             $sheet->getStyle("A{$row}:Z{$row}")
    //                                 ->getFill()
    //                                 ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
    //                                 ->getStartColor()->setARGB('FFF8DC'); // cornsilk
    //                         }
    //                         $row++;
    //                     }
    //                 }
    //             }
    //         },
    //     ];
    // }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                $sheet->getStyle('A1:AO1')->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']], // white font
                    'fill' => [
                        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                        'startColor' => ['argb' => 'FF333333'], // dark gray/black background
                    ],
                    'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
                ]);

                $highestRow = $sheet->getHighestRow();
                for ($row = 2; $row <= $highestRow; $row++) {
                    $typeCellValue = $sheet->getCell("AL{$row}")->getValue();

                    if ((string)$typeCellValue === '2') { // convert to string to avoid type mismatch
                        // Fill all visible columns (A to AK)
                        $sheet->getStyle("A{$row}:AK{$row}")->applyFromArray([
                            'fill' => [
                                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                                'startColor' => ['argb' => 'FFFFF8DC'], // cornsilk
                            ],
                            'font' => ['bold' => true],
                        ]);
                    }
                }

                $sheet->getColumnDimension('AP')->setVisible(false);
            },
        ];
    }

}
