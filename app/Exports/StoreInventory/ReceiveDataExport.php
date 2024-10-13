<?php

namespace App\Exports\StoreInventory;

use App\Services\StoreInventory\StoreService;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Collection;

class ReceiveDataExport implements FromCollection, WithHeadings
{
    protected $input;
    protected $storeService;

    // Inject StoreService via the constructor
    public function __construct($input, StoreService $storeService)
    {
        $this->input = $input;
        $this->storeService = $storeService;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        // Use the StoreService to fetch the data
        $data = $this->storeService->receivedReport($this->input);
        return collect($data['values']); 
        // WithHeadings
        // Ensure that data is in a valid Collection format
        // return collect($data['values']); // Assuming $data is array-like
    }
    
    public function headings(): array
    {
        return [
            'Unit',
            'Receive Date',
            'Supplier',
            'Buyer',
            'Invoice/Challan',
            'Style',
            'PO/PI',
            'LC Number',
            'Season',
            'Order',
            'Garments Qty',
            'PCD',
            'DCD',
            'Booking Consumption',
            'Booking Qty',
            'File No',
            // 'GRN No',
            'Item',
            'Description',
            'Color',
            'Fabric Article',
            'Roll',
            'PKG',
            'UOM',
            'Receive Qty',
        ];
    }
}

