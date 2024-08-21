<?php
namespace App\Exports\Commercial;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;
class CommercialManagementReportExport implements FromView, WithHeadingRow, ShouldAutoSize, WithEvents, WithColumnFormatting
{
    use Exportable;
    public $data = [];
    public function __construct($data)
    {
        $this->data = $data;
    }

    public function view(): View
    {
        $fields = $this->data;
        // dd($fields);
        return view('commercial.reports.management.excel-report',$fields);
    }
    public function headingRow(): int
    {
        return 3;
    }

    public function columnFormats(): array
    {
        if($this->data['input']['report_type'] == 'sales_contract_monitoring'){
            return [
                        'C' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE,
                        'D' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE,
                        'E' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE,
                        'F' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE,
                        'G' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE,
                        'H' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE,
                        'I' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE,
                        'J' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE,
                        'K' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE,
                    ];
        }elseif($this->data['input']['report_type'] == 'monthly_payable_monitoring'){
            return [
                        'E' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE,
                        'F' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE,
                        'G' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE,
                        'H' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE,
                    ];
        }elseif($this->data['input']['report_type'] == 'monthly_receivable_monitoring'){
            return [
                        'D' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE,
                        'E' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE,
                        'F' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE,
                        'G' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE,
                        'H' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE,
                        'I' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE,
                    ];
        }elseif($this->data['input']['report_type'] == 'fund_position_summary'){
            return [
                        'D' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE,
                        'E' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE,
                        'F' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE,
                        'G' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE,
                        'H' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE,
                        'I' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE,
                        'J' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE,
                        'K' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE,
                        'L' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE,
                        'M' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE,
                        'N' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE,
                        'O' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE,
                        'P' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE,
                        'Q' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE,
                        'R' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE,
                        'S' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE,
                        'T' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE,
                        'U' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE,
                        'V' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE,
                        'W' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE,
                        'X' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE,
                        'Y' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE,
                        'Z' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE,
                    ];
        }elseif($this->data['input']['report_type'] == 'overdue_monitoring'){
            return [
                        'L' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE,
                    ];
        }elseif($this->data['input']['report_type'] == 'overdue_monitoring'){
            return [
                        'L' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE,
                    ];
        }elseif($this->data['input']['report_type'] == 'monthly_plan' ){
            return [
                        'G' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE,
                        'H' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE,
                    ];
        }elseif( $this->data['input']['report_type'] == 'monthly_receivable_as_per_plan'){
            return [
                        'K' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE,
                        'L' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE,
                    ];
        }elseif($this->data['input']['report_type'] == 'receivable_vs_shipped'){
            return [
                        'H' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE,
                        'I' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE,
                        'N' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE,
                    ];
        }else{
            return [
                // 'F' => NumberFormat::FORMAT_DATE_DDMMYYYY,
            ];
        }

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
}
