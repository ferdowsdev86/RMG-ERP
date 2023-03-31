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
                $event->sheet->getDelegate()->getStyle('A4')->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
            },

        ];
    }
}
