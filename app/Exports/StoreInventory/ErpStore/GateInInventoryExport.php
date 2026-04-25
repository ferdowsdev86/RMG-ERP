<?php

namespace App\Exports\StoreInventory\ErpStore;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class GateInInventoryExport implements FromArray, WithEvents, ShouldAutoSize, WithStrictNullComparison
{
    protected array $rows;

    protected array $headers = [
        'Serial', 'Buyer', 'Mill', 'Order Unit', 'Order Code', 'Order Month', 'Other Year',
        'PCD', 'Ex Factory Date', 'Order Qty.', 'Color', 'Style', 'Article', 'PI', 'Gate In', 'Challan No',
        'Package', 'Item', 'UOM', 'Aging (days)', 'Receive Qty.', 'Inprocess', 'Inprocess Roll Count',
        'Non QC Inv', 'Non QC Roll Count', 'QC Inv', 'QC INV Roll Count', 'SQC Inv', 'SQC INV Roll Count',
        'Total Inv', 'Stock Qty.', 'Stock Roll Count', 'Liability', 'Liability Roll Count',
        'Leftover Qty.', 'Leftover Roll Count', 'Issue Qty.', 'Store in Hand', 'Store in Hand Rolls (Count)',
        'Receive Date', 'Claimed Yds.', 'Claimed Roll Count', 'Pre Cost Unit Price'
    ];

    public function __construct($data)
    {
        $collection = collect($data);

        $totalRows = $collection->filter(function ($row) {
            $serial = data_get($row, 'serial');

            return is_null($serial) || (string) $serial === '-1';
        });

        $normalRows = $collection
            ->reject(function ($row) {
                $serial = data_get($row, 'serial');

                return is_null($serial) || (string) $serial === '-1';
            })
            ->sortBy(function ($row) {
                return (int) data_get($row, 'serial');
            })
            ->values();

        $this->rows = $normalRows
            ->merge($totalRows->values())
            ->map(fn ($row) => $this->mapRow($row))
            ->toArray();
    }

    public function array(): array
    {
        return array_merge(
            [
                ['Gate In to Inventory Report'],
                [''],
                [''],
                $this->headers,
            ],
            $this->rows
        );
    }

    protected function _num($row, $key)
    {
        $value = data_get($row, $key);

        return $value === null ? 0 : (float) $value;
    }

    protected function mapRow($row): array
    {
        $serial = data_get($row, 'serial');

        $isTotal = is_null($serial) || (string) $serial === '-1';

        return [
            $isTotal ? 'Total' : $serial,
            data_get($row, 'buyer'),
            data_get($row, 'sup_name'),
            data_get($row, 'prod_unit'),
            data_get($row, 'order_code'),
            data_get($row, 'order_month'),
            data_get($row, 'order_year'),

            data_get($row, 'pcd'),
            data_get($row, 'ex_factory_date'),
            data_get($row, 'order_qty'),
            data_get($row, 'color'),
            data_get($row, 'stl_no'),
            data_get($row, 'art_name'),
            data_get($row, 'pi'),
            data_get($row, 'gate_in'),
            data_get($row, 'challan_no'),

            data_get($row, 'package'),
            data_get($row, 'item_name'),
            data_get($row, 'uom', ''),
            data_get($row, 'aging'),

            $this->_num($row, 'receive', 0),
            $this->_num($row, 'incomplete_stock_qty', 0),
            $this->_num($row, 'inprocess_rolls', 0),

            $this->_num($row, 'non_qc_inv', 0),
            $this->_num($row, 'non_qc_inv_rolls', 0),

            $this->_num($row, 'qc_inventory_qty', 0),
            $this->_num($row, 'qc_inventory_rolls', 0),

            $this->_num($row, 'sqc_inventory_qty', 0),
            $this->_num($row, 'sqc_inventory_rolls', 0),

            $this->_num($row, 'inv_total_qty', 0),

            $this->_num($row, 'stock_qty', 0),
            $this->_num($row, 'stock_rolls', 0),

            $this->_num($row, 'liability_qty', 0),
            $this->_num($row, 'liability_rolls', 0),

            $this->_num($row, 'leftover', 0),
            $this->_num($row, 'leftover_rolls', 0),

            $this->_num($row, 'issue', 0),

            $this->_num($row, 'store_in_hand', 0),
            $this->_num($row, 'store_in_hand_rolls', 0),

            data_get($row, 'receive_date'),

            $this->_num($row, 'total_claimed_yds', 0),
            $this->_num($row, 'total_claimed_rolls', 0),

            data_get($row, 'precost_unit_price'),
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                $lastColumn = 'AQ'; // 44 columns
                $headerRow = 4;
                $lastRow = count($this->rows) + 4;

                // Merge title area: first 3 rows
                $sheet->mergeCells("A1:{$lastColumn}3");

                $sheet->getStyle("A1")->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 16,
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);

                $sheet->getStyle("A5:AQ$lastRow")->applyFromArray([
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                        'wrapText' => true,
                    ]
                ]);

                // Header style
                $sheet->getStyle("A{$headerRow}:{$lastColumn}{$headerRow}")->applyFromArray([
                    'font' => [
                        'bold' => true,
                    ],
                    'fill' => [
                        'fillType' => 'solid',
                        'startColor' => [
                            'rgb' => 'D9EAF7',
                        ],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                        'wrapText' => true,
                    ],
                ]);

                // Border for all cells
                $sheet->getStyle("A1:{$lastColumn}{$lastRow}")->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => [
                                'rgb' => '000000',
                            ],
                        ],
                    ],
                ]);

                // Total row bold
                if ($lastRow > $headerRow) {
                    $sheet->getStyle("A{$lastRow}:{$lastColumn}{$lastRow}")->applyFromArray([
                        'font' => [
                            'bold' => true,
                        ],
                        'fill' => [
                            'fillType' => 'solid',
                            'startColor' => [
                                'rgb' => 'FFF2CC',
                            ],
                        ],
                    ]);
                }

                // Row height
                $sheet->getRowDimension(1)->setRowHeight(45);
                $sheet->getRowDimension($headerRow)->setRowHeight(35);

                // Freeze header
                $sheet->freezePane('A5');

                // Auto filter
                $sheet->setAutoFilter("A{$headerRow}:{$lastColumn}{$headerRow}");
            },
        ];
    }
}