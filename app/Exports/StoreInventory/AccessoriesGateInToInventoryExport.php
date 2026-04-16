<?php

namespace App\Exports\StoreInventory;

use App\Http\Resources\AccessoriesGateInResource;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class AccessoriesGateInToInventoryExport implements FromCollection, WithHeadings
{
    protected $data;
    protected $totals;

    /**
     * Map resource keys to Excel column headings
     */
    protected $headingMap = [
        'buyer'                => 'Buyer',
        'mr_supplier_id'       => 'Supplier',
        'order_unit'           => 'Order Unit',
        'order_code'           => 'Order Code',
        'ex_factory_date'      => 'Garment Exfactory',
        'pcd'                  => 'PCD',
        'order_qty'            => 'Order Qty',
        'order_type'           => 'Order Type',
        'stl_no'               => 'Style',
        'season'               => 'Season',
        'po_no'                => 'PO',
        'art_name'             => 'Article',
        'composition'          => 'Composition',
        'shade_name'           => 'Shade',
        'tex_name'             => 'Tex',
        'clr_name'                => 'Color',
        'pi_no'                => 'PI',
        'gate_in_code'         => 'Gate IN',
        'challan_no'           => 'Challan',
        'package'              => 'Package',
        'item_name'            => 'Item',
        'description'          => 'Description',
        'uom'                  => 'UOM',
        'aging'                => 'Aging',
        'incomplete_stock_qty' => 'Inprocess',
        'inventory_qty'        => 'Inventory',
        'stock_qty'            => 'Stock',
        'booking_qty'          => 'Booking',
        'receive'              => 'Receive',
        'store_in_hand'        => 'Store In Hand',
        'receive_date'         => 'Receive Date',
    ];

    public function __construct(Collection $data, $totals)
    {
        $this->data   = $data;
        $this->totals = $totals;
    }

    /**
     * Collection of rows for Excel
     */
    public function collection()
    {
        // Resolve rows from Resource
        $rows = AccessoriesGateInResource::collection($this->data)->resolve();

        // Reorder keys to match headingMap
        $mappedRows = collect($rows)->map(function ($row) {
            return collect($this->headingMap)
                ->keys()
                ->mapWithKeys(function ($key) use ($row) {

                    if ($key === 'description') {
                        $desc = $row[$key] ?? '';

                        if (is_array($desc)) {
                            $desc = implode(', ', $desc);
                        }

                        $desc = strip_tags($desc);

                        // Remove [ ] if array string
                        if (is_string($desc) && str_starts_with(trim($desc), '[')) {
                            $desc = trim($desc, '[]');
                        }

                        // Remove leading comma
                        $desc = preg_replace('/^\s*,\s*/', '', $desc);

                        return [$key => $desc];
                    }

                    return [$key => $row[$key] ?? ''];
                });
        });


        // Add totals row at the end
        $mappedRows->push([
            'buyer'                => 'TOTAL',
            'mr_supplier_id'       => '',
            'order_unit'           => '',
            'order_code'           => '',
            'ex_factory_date'      => '',
            'pcd'                  => '',
            'order_qty'            => '',
            'order_type'           => '',
            'stl_no'               => '',
            'season'               => '',
            'po_no'                => '',
            'art_name'             => '',
            'composition'          => '',
            'shade_name'           => '',
            'tex_name'             => '',
            'clr_name'             => '',
            'pi_no'                => '',
            'gate_in_code'         => '',
            'challan_no'           => '',
            'package'              => '',
            'item_name'            => '',
            'description'          => '',
            'uom'                  => '',
            'aging'                => '',
            'incomplete_stock_qty' => $this->totals->incomplete_stock_qty,
            'inventory_qty'        => $this->totals->inventory_qty,
            'stock_qty'            => $this->totals->stock_qty,
            'booking_qty'          => $this->totals->booking_qty,
            'receive'              => $this->totals->receive,
            'store_in_hand'        => $this->totals->store_in_hand,
            'receive_date'         => '',
        ]);

        return $mappedRows;
    }

    /**
     * Headings for Excel sheet
     */
    public function headings(): array
    {
        return array_values($this->headingMap);
    }
}
