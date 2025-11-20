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
class ReportBuilderExport implements FromView, WithHeadingRow, ShouldAutoSize, WithEvents, WithColumnFormatting
{
    use Exportable;
    public $data = [];
    protected $page_type;
    public function __construct($data, $page_type)
    {
        $this->data = $data;
        $this->page_type = $page_type;

    }

    public function view(): View
    {
        $fields = $this->data;

        if($this->page_type == 'report_builder'){
            if($fields['input']['report_type'] == 'dad_transaction')
            {
                return view('commercial.reports.dad-transaction-excel',$fields);
            }elseif ($fields['input']['report_type'] == 'budgeting_and_forcasting') {
                // dd($fields);
                return view('commercial.reports.budget-forcasting-excel',$fields);

            }elseif ($fields['input']['report_type'] == 'proceeds_realization_certificate') {

                return view('commercial.reports.proceeds-realization-certificate',$fields);

            } else if($fields['input']['report_type'] == 'consignment_import_monitoring') {
                if (isset($fields['input']['monitoring_type']) && $fields['input']['monitoring_type'] !== '') {
                    $template = 'commercial.reports.consignment_monitoring_report';

                    if ($fields['input']['monitoring_type'] == 'air_wise_report') {
                        $template = 'commercial.reports.consignment-monitoring-report.air-wise-report';
                    }
                    return view($template, $fields);
                }
            }else if($fields['input']['report_type'] == 'export_prc'){
                return view('commercial.reports.export_prc', $fields);
            }else if($fields['input']['report_type'] == 'file_wise_export_monitoring'){
                return view('commercial.reports.file_wise_export_monitoring', $fields);
            }else if($fields['input']['report_type'] == 'cash_incentive_monitoring'){
                return view('commercial.reports.cash_incentive_monitoring', $fields);
            }else if($fields['input']['report_type'] == 'erp_oracle_export_monitoring'){
                $fields['data']['master'] = collect($fields['data']['master'])->chunk(200);
                return view('commercial.reports.erp_oracle_export_monitoring', $fields);
            }else if($fields['input']['report_type'] == 'import_acceptance_monitoring'){
                $fields['data'] = collect($fields['data'])->chunk(500);
                return view('commercial.reports.import_acceptance_monitoring', $fields);
            }else if($fields['input']['report_type'] == 'import_outstanding'){
                $fields['data'] = collect($fields['data'])->chunk(500);
                return view('commercial.reports.import_outstanding', $fields);
            }else{
                return view('commercial.reports.builder-excel',$fields);
            }

        }
    }
    public function headingRow(): int
    {
        return 3;
    }


    // public function bindValue(Cell $cell, $value)
    // {
    //     if (is_numeric($value)) {
    //         $cell->setValueExplicit($value, DataType::TYPE_STRING);
    //         return true;
    //     }
    //     return parent::bindValue($cell, $value);
    // }

    public function columnFormats(): array
    {
        if($this->data['input']['report_type'] == 'cash_incentive_monitoring'){
            return [
                        'E' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE,
                        'F' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE,
                        'G' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE,
                    ];
        }elseif($this->data['input']['report_type'] == 'file_wise_export_monitoring'){
            return [
                        'C' => NumberFormat::FORMAT_DATE_XLSX15,
                        'D' => NumberFormat::FORMAT_NUMBER,
                        'R' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE,
                        'S' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE,
                    ];
        }elseif($this->data['input']['report_type'] == 'erp_oracle_export_monitoring'){
            return [
                        'N' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE,
                        'P' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE
                    ];
        }else{
            return [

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
