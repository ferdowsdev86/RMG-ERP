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
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;
class ExportInvoiceExport extends DefaultValueBinder implements FromView, WithHeadingRow, ShouldAutoSize, WithEvents, WithCustomValueBinder
{
    use Exportable;
    public $data = [];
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
        elseif ($export->mr_buyer_b_id == 68 || $export->mr_buyer_b_id == 70)
        {
            return view('commercial.export.export_data.levis-invoice-excel', compact('export'));
        }
        elseif ($export->mr_buyer_b_id == 134)
        {
            return view('commercial.export.export_data.idkids-invoice-excel', compact('export'));
        }
        elseif ($export->mr_buyer_b_id == 44)
        {
            return view('commercial.export.export_data.jcp-invoice-excel', compact('export'));
        }
        elseif ($export->mr_buyer_b_id == 170)
        {
            return view('commercial.export.export_data.piazza-invoice-excel', compact('export'));
        }
        elseif ($export->mr_buyer_b_id == 56)
        {
            return view('commercial.export.export_data.sanmar-invoice-excel', compact('export'));
        }
        elseif ($export->mr_buyer_b_id == 102)
        {
            return view('commercial.export.export_data.winner-invoice-excel', compact('export'));
        }
        elseif ($export->mr_buyer_b_id == 138)
        {
            return view('commercial.export.export_data.ycl-invoice-excel', compact('export'));
        }
        elseif ($export->mr_buyer_b_id == 123)
        {
            return view('commercial.export.export_data.vap-invoice-excel', compact('export'));
        }
        elseif ($export->mr_buyer_b_id == 142)
        {
            return view('commercial.export.export_data.ben-invoice-excel', compact('export'));
        }
        elseif ($export->mr_buyer_b_id == 110)
        {
            return view('commercial.export.export_data.mango-invoice-excel', compact('export'));
        }
        elseif ($export->mr_buyer_b_id == 162)
        {
            return view('commercial.export.export_data.sixpm-invoice-excel', compact('export'));
        } else
        {
            return view('commercial.export.export_data.invoice-excel', compact('export'));
        }


    }

    public function bindValue(Cell $cell, $value)
    {
        if (is_numeric($value)) {
            $cell->setValueExplicit($value, DataType::TYPE_STRING);
            return true;
        }
        return parent::bindValue($cell, $value);
    }

    public function registerEvents(): array
    {

        return [

            AfterSheet::class    => function(AfterSheet $event) {
                $export = $this->data;
                // $event->sheet->getDelegate()->getRowDimension('1')->setRowHeight(65);

                if(!in_array($export->mr_buyer_b_id,[132,158,68,134,44,170,56,102,138,123,142,110,162]))

                    // $export->mr_buyer_b_id != 132 && $export->mr_buyer_b_id != 158 && $export->mr_buyer_b_id != 68 && $export->mr_buyer_b_id != 134
                    // && $export->mr_buyer_b_id != 44 && $export->mr_buyer_b_id != 56 && $export->mr_buyer_b_id != 102 && $export->mr_buyer_b_id != 138
                    // && $export->mr_buyer_b_id != 123 && $export->mr_buyer_b_id != 142 && $export->mr_buyer_b_id != 110 && $export->mr_buyer_b_id != 162)
                {
                    $event->sheet->getDelegate()->getRowDimension('9')->setRowHeight(65);
                }
                if($export->mr_buyer_b_id == 47)
                {
                    $event->sheet->getDelegate()->getRowDimension('10')->setRowHeight(80);
                }
                elseif($export->mr_buyer_b_id == 49)
                {
                    $event->sheet->getDelegate()->getRowDimension('8')->setRowHeight(80);
                    $event->sheet->getDelegate()->getRowDimension('9')->setRowHeight(50);
                    $event->sheet->getDelegate()->getRowDimension('10')->setRowHeight(50);
                    $event->sheet->getDelegate()->getRowDimension('11')->setRowHeight(50);
                    $event->sheet->getDelegate()->getRowDimension('12')->setRowHeight(50);
                    $event->sheet->getDelegate()->getRowDimension('13')->setRowHeight(60);
                    $count_po = 14 + count($export->po_info) + 2;
                    if($export->country_id == 155)
                    {
                        $event->sheet->getDelegate()->getRowDimension($count_po + 1)->setRowHeight(60);
                        $event->sheet->getDelegate()->getRowDimension($count_po + 2)->setRowHeight(160);
                    }else{
                        $event->sheet->getDelegate()->getRowDimension($count_po + 1)->setRowHeight(160);
                    }
                }

                elseif($export->mr_buyer_b_id == 158)
                {
                    $event->sheet->getDelegate()->getRowDimension('7')->setRowHeight(65);
                    $event->sheet->getDelegate()->getRowDimension('8')->setRowHeight(60);
                    $event->sheet->getDelegate()->getRowDimension('9')->setRowHeight(60);
                    $event->sheet->getDelegate()->getRowDimension('16')->setRowHeight(40);
                }
                elseif($export->mr_buyer_b_id == 68)
                {
                    if($export->lsa_status == 1)
                    {
                        $event->sheet->getDelegate()->getRowDimension('7')->setRowHeight(90);
                        $event->sheet->getDelegate()->getRowDimension('8')->setRowHeight(90);
                        $event->sheet->getDelegate()->getRowDimension('9')->setRowHeight(90);
                        if($export->delivery_address && count($export->notify_party_contacts) > 0){
                            $event->sheet->getDelegate()->getRowDimension('10')->setRowHeight(100);
                        }
                        $event->sheet->getDelegate()->getColumnDimension('A')->setWidth(15);
                        $event->sheet->getDelegate()->getColumnDimension('D')->setWidth(25);
                    }

                }
                elseif($export->mr_buyer_b_id == 134)
                {
                    $event->sheet->getDelegate()->getRowDimension('7')->setRowHeight(65);
                }
                elseif($export->mr_buyer_b_id == 44)
                {
                    $event->sheet->getDelegate()->getRowDimension('7')->setRowHeight(65);
                    $event->sheet->getDelegate()->getRowDimension('8')->setRowHeight(65);
                }
                elseif($export->mr_buyer_b_id == 56)
                {
                    $event->sheet->getDelegate()->getRowDimension('6')->setRowHeight(265);
                }
                elseif($export->mr_buyer_b_id == 102)
                {
                    $event->sheet->getDelegate()->getRowDimension('6')->setRowHeight(100);
                    $event->sheet->getDelegate()->getRowDimension('7')->setRowHeight(80);
                    $event->sheet->getDelegate()->getRowDimension('9')->setRowHeight(30);
                    $event->sheet->getDelegate()->getRowDimension('10')->setRowHeight(30);
                    $event->sheet->getDelegate()->getRowDimension('11')->setRowHeight(40);
                }
                elseif($export->mr_buyer_b_id == 123)
                {
                 $event->sheet->getDelegate()->getRowDimension('6')->setRowHeight(90);
                }elseif($export->mr_buyer_b_id == 170)
                {
                 $event->sheet->getDelegate()->getRowDimension('8')->setRowHeight(90);
                }else{
                    if($export->mr_buyer_b_id != 170)
                    {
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

                }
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
