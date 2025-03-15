<?php

namespace App\Exports\Commercial;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithEvents;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use  Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\Border;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;


class BillOfLadingHellmannExport extends DefaultValueBinder implements FromView, WithHeadingRow, ShouldAutoSize, WithEvents, WithCustomValueBinder
{
    use Exportable;
    public function __construct($data)
    {
        $this->data = $data;
    }
    public function bindValue(Cell $cell, $value)
    {
        if (is_numeric($value)) {
            $cell->setValueExplicit($value, DataType::TYPE_STRING);
            return true;
        }

        // else return default behavior
        return parent::bindValue($cell, $value);
    }

    public function view(): View
    {
        $export = $this->data;
        // dd($export);
        // $total_carton = 0;
        // $total_po_qty = 0;
        // $total_weight = 0;
        // $total_cbm = 0;


        // for ($i = 0; $i < sizeof($export['export']->po_info); $i++) {
        //     $total_carton += $export['export']->po_info[$i]->carton_qty;
        //     $total_po_qty += $export['export']->po_info[$i]->inv_qty;
        //     $total_weight += $export['export']->po_info[$i]->gross_weight;
        //     $total_cbm += $export['export']->po_info[$i]->cbm;
        // }
        // $export['export']->total_carton = $total_carton;
        // $export['export']->total_po_qty = $total_po_qty;
        // $export['export']->total_weight = $total_weight;
        // $export['export']->total_cbm = $total_cbm;
        // $export['export']->exp_no = strval($export['export']->exp_no);

        return view('commercial.export.export_document.bill_of_lading_hellmann_excel', compact('export'));
    }

    public function collection()
    {
        return $this->data;

    }
    public function setImage($workSheet)
    {
            $drawing = new Drawing();
            $drawing->setPath(public_path('assets/images/dsv/hellmann.png'));
            // $drawing->setHeight(100); // Set image height (Adjust as needed)
            // $drawing->setWidth(200); // Set image width (Adjust as needed)

            // Define the center position
            $column = 'E'; // Set desired column (adjust as needed)
            $row = 5; // Set row position manually or calculate dynamically

            // Set image coordinates
            $drawing->setCoordinates($column . $row);

            // Center alignment (optional)
            $drawing->setOffsetX(50); // Adjust horizontal centering
            $drawing->setOffsetY(20); // Adjust vertical centering

            // Set the worksheet
            $drawing->setWorksheet($workSheet);
    }

    public function registerEvents(): array

    {

        return [

            AfterSheet::class    => function (AfterSheet $event) {
                // $event->sheet->getStyle('A16')->getAlignment()->setWrapText(true);
                // $event->sheet->getStyle('G16')->getAlignment()->setWrapText(true);
                // $export = $this->data;
                // $event->sheet->getDelegate()->getRowDimension('1')->setRowHeight(25);
                // $also_notify_row_span = count($export['export']->also_notify_party);
                // $notify_row_span = 30 * $also_notify_row_span;
                // $po_size = count($export['export']->po_info);
                // $staffing_location_alignment = "D" . ($po_size + 28) . ":K" . ($po_size + 28);
                // $container_alignment_first_row = "A" . ($po_size + 29) . ":K" . ($po_size + 29);
                // $container_alignment_second_row = "A" . ($po_size + 30) . ":K" . ($po_size + 30);
                // // dd($staffing_location_alignment);
                // // $event->sheet->setSize('A13', 500, 50);
                // // dd($po_size);
                // // $event->sheet->getDelegate()->getRowDimension('9')->setRowHeight(50);
                // $event->sheet->getDelegate()->getRowDimension('13')->setRowHeight(50);
                // $event->sheet->getDelegate()->getRowDimension('14')->setRowHeight(20);
                // $event->sheet->getDelegate()->getRowDimension('15')->setRowHeight($notify_row_span == 0 ? 60 : $notify_row_span);
                // // $event->sheet->getDelegate()->getRowDimension('25')->setRowHeight(60);
                // // $event->sheet->getDelegate()->getRowDimension('26')->setRowHeight(20);
                // $event->sheet->getDelegate()->getRowDimension($po_size + 27)->setRowHeight(50);
                // $event->sheet->getDelegate()->getRowDimension($po_size + 28)->setRowHeight(90);
                // $event->sheet->getDelegate()->getRowDimension($po_size + 29)->setRowHeight(20);
                // $event->sheet->getDelegate()->getRowDimension($po_size + 30)->setRowHeight(50);
                // $event->sheet->getDelegate()->getRowDimension($po_size + 31)->setRowHeight(20);
                // $event->sheet->getDelegate()->getRowDimension($po_size + 32)->setRowHeight(30);
                // $event->sheet->getDelegate()->getRowDimension($po_size + 33)->setRowHeight(30);
                // $event->sheet->getDelegate()->getStyle('H19')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
                // $event->sheet->getDelegate()->getStyle('A25:C25')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
                // $event->sheet->getDelegate()->getStyle('D25')->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
                // $event->sheet->getDelegate()->getStyle('D25:K25')->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
                // $event->sheet->getDelegate()->getStyle($staffing_location_alignment)->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
                // $event->sheet->getDelegate()->getStyle($container_alignment_first_row)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
                // $event->sheet->getDelegate()->getStyle($container_alignment_second_row)->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
                // $event->sheet->getDelegate()->getRowDimension('33')->setRowHeight(30);

                // $event->sheet->getDelegate()->getStyle('A2:W2')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);



                // $event->sheet->getDelegate()->getColumnDimension('A')->setWidth(50);
                // $event->sheet->getDefaultRowDimension()->setRowHeight(60);
                $workSheet = $event->sheet->getDelegate();

                $this->setImage($workSheet);

            },

        ];
    }
}
