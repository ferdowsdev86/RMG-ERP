<?php

namespace App\Exports\PMS;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PurchaseTrackingExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    ShouldAutoSize,
    WithStyles
{
    protected $data;

    public function __construct(Collection $data)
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
            'Unit',
            'M.Req No',
            'M.Req Date',
            'Req No',
            'Req Date',
            'PO/IJO NO',
            'PO/IJO DATE',
            'GATE IN NO',
            'GATE IN DATE',
            'CHALLAN NO',
            'BILL NO',
            'BILL DATE',
            'PRODUCT',
            'SUPPLIER',
            'Local Supplier',
            'UOM',
            'UNIT AMOUNT',
            'RECEIVED QTY',
            'SUB TOTAL',
            'TOTAL AMOUNT',
            'GRN COMPLETE',
            'M.REQ CREATED BY',
            'REQ CREATED BY',
            'PO / IJO CREATED BY',
            'GATE IN CREATED BY',
            'BILL CREATED BY',
        ];
    }

    public function map($row): array
    {
        return [
            $row->unit ?? '',
            $row->mre_reference_no ?? '',
            $row->mre_created_at,
            $row->requisition ?? '',
            $row->requisition_created_at,
            $row->po ?? '',
            $row->po_created_at,
            $row->gate_in ?? '',
            $row->grn_created_at,
            $row->challan ?? '',
            $row->bill_no ?? '',
            $row->bill_date,
            $row->product_name ?? '',
            $row->sup_name ?? '',
            $row->local_supplier_name ?? '',
            $row->uom ?? '',
            number_format($row->unit_amount ?? 0, 2),
            $row->received_qty ?? 0,
            number_format($row->sub_total ?? 0, 2),
            number_format($row->total_amount ?? 0, 2),
            $row->grn_status == 1 ? 'Complete' : 'Pending',
            $row->mre_created_user ?? '',
            $row->requisition_created_user ?? '',
            $row->po_created_user ?? '',
            $row->grn_created_user ?? '',
            $row->bill_created_user ?? '',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // Header row style
            1 => [
                'font' => ['bold' => true],
                'alignment' => ['horizontal' => 'center'],
            ],
        ];
    }
}
