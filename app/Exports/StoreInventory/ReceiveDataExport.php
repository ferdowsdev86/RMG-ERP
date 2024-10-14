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
    protected $hasData = false;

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
        $collection = collect($data['values']);
        $this->hasData = $collection->isNotEmpty(); // Set the flag if data exists
        if($data['total_qty'] > 0){
            $collection->push([
                "unit_name" => '',
                "receive_date" => '',
                "supplier" => '',
                "buyer" => '',
                "challan_no" => '',
                "stl_no" => '',
                "pi_no" => '',
                "lc_number" => '',
                "se_id" => '',
                "order_code" => '',
                "order_qty" => '',
                "pcd" =>  '',
                "order_delivery_date" =>  '',
                "consumption" => '',
                "pi_qty" => '',
                "file_no" => '',
                "item_name" => '',
                'description' => '',
                "color" => '',
                "art_name" => '',
                "roll" => '',
                "package" => '',
                "uom" => 'Total Yds',
                "receive_qty" => $data['total_qty'],
            ]);
        }else{
            $collection->push([
                "unit_name" => '',
                "receive_date" => '',
                "supplier" => '',
                "buyer" => '',
                "challan_no" => '',
                "stl_no" => '',
                "pi_no" => '',
                "lc_number" => '',
                "se_id" => '',
                "order_code" => '',
                "order_qty" => 'No',
                "pcd" => 'Data',
                "order_delivery_date" => 'Found',
                "consumption" => '',
                "pi_qty" => '',
                "file_no" => '',
                "item_name" => '',
                'description' => '',
                "color" => '',
                "art_name" => '',
                "roll" => '',
                "package" => '',
                "uom" => '',
                "receive_qty" => '',
            ]);
        }
        return $collection; // Return the collection 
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

