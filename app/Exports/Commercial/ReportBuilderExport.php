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
class ReportBuilderExport implements FromView, WithHeadingRow, WithEvents
{
    use Exportable;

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

            } else if($fields['input']['report_type'] == 'consignment_import_monitoring'){
                if (isset($fields['input']['monitoring_type']) && $fields['input']['monitoring_type'] !== ''){
                    return view('commercial.reports.consignment_monitoring_report', $fields);
                }
            }else if($fields['input']['report_type'] == 'file_wise_export_monitoring'){
                return view('commercial.reports.file_wise_export_monitoring', $fields);
            }else if($fields['input']['report_type'] == 'cash_incentive_monitoring'){
                return view('commercial.reports.cash_incentive_monitoring', $fields);
            }else{
                return view('commercial.reports.builder-excel',$fields);
            }

        }
    }
    public function headingRow(): int
    {
        return 3;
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
