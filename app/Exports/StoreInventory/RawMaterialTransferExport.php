<?php

namespace App\Exports\StoreInventory;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class RawMaterialTransferExport implements FromCollection, WithHeadings
{
    protected $collection;

    // Pass data into the export via constructor
    public function __construct(Collection $collection)
    {
        $this->collection = $collection;
    }

    public function collection()
    {
        return $this->collection;
    }

    public function headings(): array
    {
        return [
            'Challan No',
            'Challan Date',
            'From Unit',
            'To Unit',
            'Gate In Challan No',
            'Package',
            'Total Roll Qty',
            'Total Rolls',
            'Raw Material Type',
            'Created At'
        ];
    }
}
