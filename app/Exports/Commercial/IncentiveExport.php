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
                    'B' => NumberFormat::FORMAT_DATE_XLSX15,
                    'H' => NumberFormat::FORMAT_DATE_XLSX15,
                ];
            }elseif ($this->data['type'] == 1) {
                return [
                    'B' => NumberFormat::FORMAT_DATE_XLSX15,
                ];
            }else{
                return [
                    // 'C' => NumberFormat::FORMAT_CURRENCY_USD,
                    // 'D' => NumberFormat::FORMAT_CURRENCY_USD,
                    'E' => NumberFormat::FORMAT_DATE_XLSX15,
                    'F' => NumberFormat::FORMAT_DATE_XLSX15,
                ];
            }

        }elseif($this->type == 2){
            if($this->data['data']->report_type == 'BTB')
            {
                return [
                    // 'F' => NumberFormat::FORMAT_CURRENCY_USD,
                ];
            }elseif($this->data['data']->report_type == 'PRC')
            {
                return [
                    // 'C' => NumberFormat::FORMAT_CURRENCY_USD,
                    // 'D' => NumberFormat::FORMAT_CURRENCY_USD,
                ];
            }else{
                return [
                    // 'F' => NumberFormat::FORMAT_DATE_DDMMYYYY,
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
        // dd($this->type,$this->data);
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
            AfterSheet::class => function (AfterSheet $event) {
                $type = $this->type;
                $data =  $this->data;

                // dd($type,$data);

                $event->sheet->getDelegate()->getStyle('A1:A10')->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
                $event->sheet->getDelegate()->getStyle('B1:B10')->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
                $event->sheet->getDelegate()->getStyle('C1:C10')->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
                $event->sheet->getDelegate()->getStyle('D1:D10')->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
                $event->sheet->getDelegate()->getStyle('E1:E10')->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
                $event->sheet->getDelegate()->getStyle('F1:F10')->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
                $event->sheet->getDelegate()->getStyle('G1:G10')->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
                $event->sheet->getDelegate()->getStyle('H1:H10')->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
                $event->sheet->getDelegate()->getStyle('I1:I10')->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
                $event->sheet->getDelegate()->getStyle('J1:J10')->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
                $event->sheet->getDelegate()->getStyle('K1:K10')->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
                $event->sheet->getDelegate()->getStyle('L1:L10')->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
                $event->sheet->getDelegate()->getStyle('M1:M10')->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
                $event->sheet->getDelegate()->getStyle('N1:N10')->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
                $event->sheet->getDelegate()->getStyle('O1:O10')->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
                $event->sheet->getDelegate()->getStyle('P1:P10')->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
                $event->sheet->getDelegate()->getStyle('Q1:Q10')->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
                $event->sheet->getDelegate()->getStyle('R1:R10')->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
                $event->sheet->getDelegate()->getStyle('S1:S10')->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
                $event->sheet->getDelegate()->getStyle('T1:T10')->getAlignment()->setVertical(Alignment::VERTICAL_TOP);

                if($type == 2){
                    if($data['data']->report_type == 'PRC'){
                        $event->sheet->getStyle('A4')->getAlignment()->setWrapText(true);
                    }
                }

            },

        ];
    }



}
