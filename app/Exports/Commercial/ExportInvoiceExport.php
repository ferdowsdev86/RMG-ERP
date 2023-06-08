<?php
namespace App\Exports\Commercial;

use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use  Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
class ExportInvoiceExport implements FromView, WithHeadingRow, ShouldAutoSize,WithEvents
{
    use Exportable;
    public function __construct($data)
    {
        $this->data = $data;
    }

    public function view(): View
    {
        $export = $this->data;
      
        if($export->mr_buyer_b_id == 132)
        {
            return view('commercial.export.export_data.topten-invoice-excel', compact('export'));
        }
        elseif ($export->mr_buyer_b_id == 158)
        {
            return view('commercial.export.export_data.kaporal-invoice-excel', compact('export'));
        }
        elseif ($export->mr_buyer_b_id == 68)
        {
    //   dd($export);
            return view('commercial.export.export_data.levis-invoice-excel', compact('export'));
        }
        else
        {
            return view('commercial.export.export_data.invoice-excel', compact('export'));
        }
       
        
    }

    // public function headingRow(): int
    // {
    //     return 10;
    // }

    public function registerEvents(): array
    {

        return [

            AfterSheet::class    => function(AfterSheet $event) {
                $export = $this->data;
                // $event->sheet->getDelegate()->getRowDimension('1')->setRowHeight(65);

                if($export->mr_buyer_b_id != 132 && $export->mr_buyer_b_id != 158 && $export->mr_buyer_b_id != 68)
                {
                    $event->sheet->getDelegate()->getRowDimension('9')->setRowHeight(65);
                }
                if($export->mr_buyer_b_id == 47)
                {
                    $event->sheet->getDelegate()->getRowDimension('10')->setRowHeight(80);
                }
                elseif($export->mr_buyer_b_id == 49)
                {
                    $event->sheet->getDelegate()->getRowDimension('6')->setRowHeight(50);
                    $event->sheet->getDelegate()->getRowDimension('7')->setRowHeight(50);
                    $event->sheet->getDelegate()->getRowDimension('8')->setRowHeight(50);
                    $event->sheet->getDelegate()->getRowDimension('9')->setRowHeight(50);
                    $event->sheet->getDelegate()->getRowDimension('10')->setRowHeight(50);
                    $event->sheet->getDelegate()->getRowDimension('11')->setRowHeight(80);
                    $count_po = 12 + count($export->po_info) + 2;
                    if($export->country_id == 155)
                    {
                        $event->sheet->getDelegate()->getRowDimension($count_po + 1)->setRowHeight(60);
                        $event->sheet->getDelegate()->getRowDimension($count_po + 2)->setRowHeight(120);
                    }else{
                        $event->sheet->getDelegate()->getRowDimension($count_po + 1)->setRowHeight(120);
                    }
                }
                elseif($export->mr_buyer_b_id == 51)
                {

                }
                elseif($export->mr_buyer_b_id == 158)
                {
                    $event->sheet->getDelegate()->getRowDimension('7')->setRowHeight(65);
                    $event->sheet->getDelegate()->getRowDimension('8')->setRowHeight(60);
                    $event->sheet->getDelegate()->getRowDimension('9')->setRowHeight(60);
                    $event->sheet->getDelegate()->getRowDimension('15')->setRowHeight(40);
                    $event->sheet->getDelegate()->getRowDimension('16')->setRowHeight(65);
                }
                elseif($export->mr_buyer_b_id == 68)
                {
                    $event->sheet->getDelegate()->getRowDimension('7')->setRowHeight(65);
                }
                
                else{
                    if(!$export->delivery_address && count($export->notify_party_contacts) == 0)
                    {
                        $event->sheet->getDelegate()->getRowDimension('10')->setRowHeight(80);
                    }elseif ($export->delivery_address && count($export->notify_party_contacts) > 0) {
                        $event->sheet->getDelegate()->getRowDimension('10')->setRowHeight(80);
                        $event->sheet->getDelegate()->getRowDimension('11')->setRowHeight(80);
                    }elseif ($export->delivery_address && count($export->notify_party_contacts) === 0) {
                        $event->sheet->getDelegate()->getRowDimension('10')->setRowHeight(80);
                    }elseif (!$export->delivery_address && count($export->notify_party_contacts) > 0) {
                        $event->sheet->getDelegate()->getRowDimension('10')->setRowHeight(80);
                    }
                }
                // $event->sheet->getDelegate()->getStyle("A1:A50")->setStyle(array(
                //     'font' => array(
                //         'strikethrough' => true,
                //     )
                // ));

            },

        ];

    }


}
