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
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Shared\Date;
class IncentiveExport implements FromView, WithHeadingRow, ShouldAutoSize, WithEvents,WithColumnFormatting
{
    use Exportable;
    public $data = [];
    protected $type;
    public function __construct($data,$type)
    {
        $this->data = $data;
        $this->type = $type;
    }

    public function columnFormats(): array
    {
        if($this->type == 1){
            if($this->data['type'] == 2)
            {
                return [
                    'B' => NumberFormat::FORMAT_DATE_DDMMYYYY,
                    'H' => NumberFormat::FORMAT_DATE_DDMMYYYY,
                ];
            }else{
                return [
                    'B' => NumberFormat::FORMAT_DATE_DDMMYYYY,
                ];
            }

        }else{
            return [
                // 'F' => NumberFormat::FORMAT_DATE_DDMMYYYY,
            ];
        }
    }

    // public function bindValue(Cell $cell, $value)
    // {
    //     if (is_numeric($value)) {
    //         $cell->setValueExplicit($value, DataType::TYPE_STRING);
    //         return true;
    //     }

    //     // else return default behavior
    //     return parent::bindValue($cell, $value);
    // }

    public function view(): View
    {
        $fields = $this->data;
        if($this->type == 1){
            return view('commercial.cash-incentive.excel-report',$fields);
        }else if($this->type == 3){
            return view('commercial.cash-incentive.line-forwarding-excel-report',$fields);
        }else{
            return view('commercial.cash-incentive.other-excel-report',$fields);
        }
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


            },

        ];
    }



}
