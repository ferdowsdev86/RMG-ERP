<?php

namespace App\Exports\Production;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class CuttingMonitoringReportExport implements FromCollection, WithHeadings, WithMapping
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        return $this->data;
    }

    public function headings(): array
    {
        return [
            'Line',
            'Style',
            'Color',
            'Order qty',
            'Required fabric',
            'Issued fabric',
            'Balance to receive',
            'Remarks',
            'Ex-factory',
            'S/S Input Date',
            'FTL Input Date',
            'Input start date',
            'Last Input date',
            'Remarks'
        ];
    }

    public function map($row): array
    {
        return [
            $row->Line,
            $row->Style,
            $row->Color,
            $row->{'Order qty'},
            $row->{'Required fabric'},
            $row->{'Issued fabric'},
            $row->{'Balance to receive'},
            $row->Remarks,
            $row->{'Ex-factory'},
            $row->{'S/S Input Date'},
            $row->{'FTL Input Date'},
            $row->{'Input start date'},
            $row->{'Last Input date'},
            $row->Remarks
        ];
    }
}