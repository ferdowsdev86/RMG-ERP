<?php

namespace App\Services\StoreInventory;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class MonthlyTransactionService
{
    const REPORT_TYPE_STORE = 'store';
    const REPORT_TYPE_AUDIT = 'audit';

    /**
     * Insert a monthly transaction with fabrics and rolls efficiently.
     *
     * @param array $transactionData
     * @param array $fabricsData
     * @return int $transactionId
     */
    public function createMonthlyTransaction(array $transactionData, array $fabricsData)
    {
        DB::disableQueryLog(); // Prevent memory bloat

        return DB::transaction(function () use ($transactionData, $fabricsData) {
            // Insert Monthly Transaction
            $transactionId = DB::table('mbm_store_inventory.monthly_transactions')->insertGetId([
                'unit_id' => $transactionData['unit_id'],
                'type' => $transactionData['type'],
                'month_year' => $transactionData['month_year'],
            ]);

            // Prepare Fabrics Bulk Data
            $fabricInserts = [];
            foreach ($fabricsData as $fabric) {
                $fabricInserts[] = [
                    'mt_id'                 => $transactionId,
                    'order_id'              => $fabric['order_id'] ?? null,
                    'clr_id'                => $fabric['clr_id'] ?? null,
                    'art_id'                => $fabric['art_id'] ?? null,
                    'item_id'               => $fabric['item_id'] ?? null,
                    'inprocess'             => $fabric['inprocess'] ?? 0,
                    'inprocess_count'       => $fabric['inprocess_count'] ?? 0,
                    'non_qc'                => $fabric['non_qc'] ?? 0,
                    'non_qc_count'          => $fabric['non_qc_count'] ?? 0,
                    'qc'                    => $fabric['qc'] ?? 0,
                    'qc_count'              => $fabric['qc_count'] ?? 0,
                    'shade_approved'        => $fabric['shade_approved'] ?? 0,
                    'shade_approved_count'  => $fabric['shade_approved_count'] ?? 0,
                    'stock'                 => $fabric['stock'] ?? 0,
                    'stock_count'           => $fabric['stock_count'] ?? 0,
                    'liability'             => $fabric['liability'] ?? 0,
                    'liability_count'       => $fabric['liability_count'] ?? 0,
                    'leftover'              => $fabric['leftover'] ?? 0,
                    'leftover_count'        => $fabric['leftover_count'] ?? 0,
                    'claim'                 => $fabric['claim'] ?? 0,
                    'claim_count'           => $fabric['claim_count'] ?? 0,
                    'issue'                 => $fabric['issue'] ?? 0,
                    'issue_as_rcv'          => $fabric['issue_as_rcv'] ?? 0,
                    'issue_as_rcv_count'    => $fabric['issue_as_rcv_count'] ?? 0,
                ];
            }

            // Insert Fabrics in Chunks
            foreach (array_chunk($fabricInserts, 5000) as $fabricChunk) {
                DB::table('mbm_store_inventory.monthly_transaction_fabrics')->insert($fabricChunk);
            }

            // Fetch Fabric IDs in insertion order (sequential due to auto-increment and chunked inserts preserving order)
            $fabricIds = DB::table('mbm_store_inventory.monthly_transaction_fabrics')
                ->where('mt_id', $transactionId)
                ->orderBy('id')
                ->pluck('id')
                ->values()
                ->toArray();

            // Prepare Source History Bulk Data
            $srcHistoryInserts = [];
            $i = 0;
            foreach ($fabricsData as $fabric) {
                $mtfId = $fabricIds[$i++];
                $orderId = $fabric['order_id'] ?? null;

                if (isset($fabric['source_history']) && is_array($fabric['source_history'])) {
                    foreach ($fabric['source_history'] as $history) {
                        $srcHistoryInserts[] = [
                            'mtf_id' => $mtfId,
                            'order_id' => $orderId,
                            'gi_order_id' => $history['gi_order_id'] ?? null,
                            'roll_counts' => $history['roll_count'] ?? 0,
                            'yards' => $history['yards'] ?? 0,
                            'rolls' => $history['rolls'] ?? null,
                        ];
                    }
                }
            }

            // Insert Source History in Chunks
            if (!empty($srcHistoryInserts)) {
                foreach (array_chunk($srcHistoryInserts, 5000) as $srcChunk) {
                    DB::table('mbm_store_inventory.monthly_transaction_fabrics_src_history')->insert($srcChunk);
                }
            }

            return $transactionId;
        });
    }

    public function getMonthlyFabricTransactionByDateRange(array $units, $fromDate, $toDate, $orders = [], $type = MonthlyTransactionService::REPORT_TYPE_STORE)
    {
        $monthYear = Carbon::parse(request()->from_date)->format('Y-m');

        $openingOrPreOpening = DB::table("mbm_store_inventory.monthly_transactions as mt")
            ->select(
                "mt.*",
                "s.stl_no",
                "o.order_code",
                "o.order_delivery_date",
                "o.order_qty",
                "b.b_shortname",
                "c.lc_contract_no",
                "cf.file_no",
                "i.item_name",
                "sp.sup_name",
                "a.art_name",
                "clr.clr_name",
                "clr.clr_addt_name",
                "mtf.*",
                DB::raw("(
                    SELECT COALESCE(SUM(sh.yards), 0)
                    FROM mbm_store_inventory.monthly_transaction_fabrics_src_history as sh 
                    WHERE sh.mtf_id = mtf.id
                ) as received_from_others")
            )
            ->leftJoin("mbm_store_inventory.monthly_transaction_fabrics as mtf", "mtf.mt_id", "mt.id")
            ->leftJoin("mr_order_entry as o", "o.order_id", "mtf.order_id")
            ->leftJoin('cm_sales_contract as c', function ($join) {
                $join->on('c.id', '=', 'o.sales_contract_id')
                    ->where('o.sales_contract_id', '>', 0);
            })
            ->leftJoin('cm_file as cf', "cf.id", "c.file_no_id")
            ->leftJoin("mr_style as s", "s.stl_id", "o.mr_style_stl_id")
            ->leftJoin("mr_buyer as b", "o.mr_buyer_b_id", "b.b_id")
            ->leftJoin("mr_article as a", "a.id", "mtf.art_id")
            ->leftJoin("mr_supplier as sp", "sp.sup_id", "a.mr_supplier_sup_id")
            ->leftJoin("mr_cat_item as i", "i.id", "mtf.item_id")
            ->leftJoin("mr_material_color as clr", "clr.clr_id", "mtf.clr_id")
            ->whereIn("mt.unit_id", $units)
            ->where("mt.month_year", $monthYear)
            ->when(!empty($orders), function ($q) use ($orders) {
                $q->whereIn('o.order_id', $orders);
            })
            ->get()->keyBy(["grp_key"]);

        // dd($openingOrPreOpening);

        $fromDate = Carbon::parse($fromDate);
        $isStartOfMonth = $fromDate->isSameDay($fromDate->copy()->startOfMonth());

        $opening = null;

        // dd($openingOrPreOpening);
        if ($isStartOfMonth) {
            // month year snapshot is the opening
            $opening = $openingOrPreOpening;
            $runningData = $this->_gatherDataByDateRange($units, $fromDate, $toDate, $orders, $type)->toArray();
            if ($type == MonthlyTransactionService::REPORT_TYPE_AUDIT) {
                $runningData = $this->_stuffingPrecostingNRate($runningData);
            }

            $opening = $this->_mergeOpeningNRunningForOpening($opening, collect([]), $type);
            // dd($opening);

            return $this->_generateFinalResult($opening, $runningData, request()->type);
            // dd($opening, $runningData);
        } else {
            // month year snapshot + (start of the month to from_date) is the opening
            $dateStart = Carbon::parse($fromDate)->startOfMonth();
            $dateEnd = Carbon::parse($fromDate)->subDay();
            
            $opening = $openingOrPreOpening;
            $runningDataForOpening = $this->_gatherDataByDateRange($units, $dateStart, $dateEnd, $orders, $type);

            $opening = $this->_mergeOpeningNRunningForOpening($opening, $runningDataForOpening, $type);

            // dump($opening);
            $runningData = $this->_gatherDataByDateRange($units, $fromDate, $toDate, $orders, $type);
            if ($type == MonthlyTransactionService::REPORT_TYPE_AUDIT) {
                $runningData = $this->_stuffingPrecostingNRate($runningData->toArray());
            }
            // dd($runningData);
            if (gettype($runningData) == "object" && $runningData instanceof \Illuminate\Support\Collection) {
                $runningData = $runningData->toArray();
            }

            return $this->_generateFinalResult($opening, $runningData, request()->type);

            // return $opening;
            
        }
    }

    public function getMonthlyFabricTransactionAsOf(array $units, $toDate, $orders = [], $type = MonthlyTransactionService::REPORT_TYPE_STORE)
    {
        $openingOrPreOpening = DB::table('mbm_store_inventory.monthly_transactions as mt')
            ->select([
                'mt.*', 
                's.stl_no', 
                'o.order_code', 
                'o.order_delivery_date', 
                'o.order_qty', 
                'b.b_shortname', 
                'c.lc_contract_no', 
                'cf.file_no', 
                'i.item_name', 
                'sp.sup_name', 
                'a.art_name', 
                'clr.clr_name', 
                'clr.clr_addt_name', 
                'mtf.*',
                DB::raw("(
                    SELECT JSON_ARRAYAGG(
                        JSON_OBJECT(
                            'gi_order_id', sh.gi_order_id,
                            'roll_count', sh.roll_counts,
                            'yards', sh.yards,
                            'rolls', sh.rolls
                        )
                    )
                    FROM mbm_store_inventory.monthly_transaction_fabrics_src_history as sh 
                    WHERE sh.mtf_id = mtf.id
                ) as source_history")
                // Add 'grp_key' if it's computed, e.g., DB::raw('CONCAT(mt.id, "_some_key") as grp_key')
            ])
            ->join('mbm_store_inventory.monthly_transaction_fabrics as mtf', 'mt.id', '=', 'mtf.mt_id')
            // Removed the duplicate leftJoin to mtf
            ->leftJoin("mr_order_entry as o", "o.order_id", "mtf.order_id")
            ->leftJoin('cm_sales_contract as c', function ($join) {
                $join->on('c.id', '=', 'o.sales_contract_id')
                    ->where('o.sales_contract_id', '>', 0);
            })
            ->leftJoin('cm_file as cf', "cf.id", "c.file_no_id")
            ->leftJoin("mr_style as s", "s.stl_id", "o.mr_style_stl_id")
            ->leftJoin("mr_buyer as b", "o.mr_buyer_b_id", "b.b_id")
            ->leftJoin("mr_article as a", "a.id", "mtf.art_id")
            ->leftJoin("mr_supplier as sp", "sp.sup_id", "a.mr_supplier_sup_id")
            ->leftJoin("mr_cat_item as i", "i.id", "mtf.item_id")
            ->leftJoin("mr_material_color as clr", "clr.clr_id", "mtf.clr_id")
            ->whereIn('mt.unit_id', $units)
            ->where('mt.month_year', function ($query) use ($units) {
                $query->select(DB::raw('MAX(mt_sub.month_year)'))
                    ->from('mbm_store_inventory.monthly_transactions as mt_sub')
                    ->join('mbm_store_inventory.monthly_transaction_fabrics as mtf_sub', 'mt_sub.id', '=', 'mtf_sub.mt_id')
                    ->whereIn('mt_sub.unit_id', $units);
            })
            ->when(!empty($orders), function ($q) use ($orders) {
                $q->whereIn('o.order_id', $orders);
            })
            ->get()
            ->keyBy('grp_key');

        // dd($openingOrPreOpening);
       
        $firstDate = Carbon::now()->startOfMonth()->format("Y-m-d");
        if (!is_null($openingOrPreOpening->first())) {
            $maxMonthYear = $openingOrPreOpening->first()->month_year;
            $firstDate = Carbon::createFromFormat('Y-m', $maxMonthYear)->startOfMonth()->format("Y-m-d");
        }

        $runningData = $this->_gatherDataByDateRange($units, $firstDate, $toDate, $orders, $type)->toArray();

        $opening = null;
        $opening = $openingOrPreOpening;
        $opening = $this->_mergeOpeningNRunningForOpening($opening, collect($runningData), $type);
        if ($type == MonthlyTransactionService::REPORT_TYPE_AUDIT) {
            $runningData = $this->_stuffingPrecostingNRate($opening);
        }

        return $this->_generateFinalResult($opening, [], request()->type);
    }

    private function _generateFinalResult(array $data1, array $data2, $for): array
    {
        $keys1 = collect($data1)->pluck('grp_key');
        $keys2 = collect($data2)->pluck('grp_key');

        $keys = $keys1->merge($keys2)->unique();

        $data = [];

        $keys->map(function ($key) use (&$data, $data1, $data2, $for) {
            $data[$key] = [
                "stl_no" => null,
                "order_code" => null,
                "order_delivery_date" => null,
                "order_qty" => null,
                "b_shortname" => null,
                "lc_contract_no" => null,
                "file_no" => null,
                "sup_name" => null,
                "art_name" => null,
                "clr_name" => null,
                "issue" => 0,
                "precosting" => 0,
                "booking" => 0,
                "pi_qty" => 0,
                "opening" => 0,
                "closing" => 0,
                "received" => 0,
                "received_from_others" => 0,
                "rate" => 0,
                "value" => 0.0,
                "item_name" => null
            ];

            // --- Data1 merge ---
            if (isset($data1[$key])) {
                $data[$key]['stl_no'] = $data1[$key]['stl_no'];
                $data[$key]['order_code'] = $data1[$key]['order_code'];
                $data[$key]['order_delivery_date'] = $data1[$key]['order_delivery_date'];
                $data[$key]['order_qty'] = $data1[$key]['order_qty'];
                $data[$key]['b_shortname'] = $data1[$key]['b_shortname'];
                $data[$key]['lc_contract_no'] = $data1[$key]['lc_contract_no'];
                $data[$key]['file_no'] = $data1[$key]['file_no'];
                $data[$key]['item_name'] = $data1[$key]['item_name'];
                $data[$key]['sup_name'] = $data1[$key]['sup_name'];
                $data[$key]['art_name'] = $data1[$key]['art_name'];
                $data[$key]['clr_name'] = $data1[$key]['clr_name'];
                $data[$key]['precosting'] = $data1[$key]['precosting']??0;
                $data[$key]['booking'] = $data1[$key]['booking']??0;
                $data[$key]['pi_qty'] = $data1[$key]['pi_qty']??0;
                $data[$key]['opening'] = $data1[$key]['closing'];
                if ($for == 'as_of') {
                    $data[$key]['opening'] = 0;
                    $data[$key]['received'] = $data1[$key]['closing'];
                }
                $data[$key]['received_from_others'] = $data1[$key]['received_from_others']??0;
                $data[$key]['issue'] = $data1[$key]['issue'];
                $data[$key]['rate'] = $data1[$key]['rate']??0;
                $data[$key]['value'] = $data1[$key]['value']??0;
            }

            // --- Data2 merge ---
            if (isset($data2[$key])) {
                $data[$key]['stl_no'] = $data2[$key]['stl_no'];
                $data[$key]['order_code'] = $data2[$key]['order_code'];
                $data[$key]['order_delivery_date'] = $data2[$key]['order_delivery_date'];
                $data[$key]['order_qty'] = $data2[$key]['order_qty'];
                $data[$key]['b_shortname'] = $data2[$key]['b_shortname'];
                $data[$key]['lc_contract_no'] = $data2[$key]['lc_contract_no'];
                $data[$key]['file_no'] = $data2[$key]['file_no'];
                $data[$key]['item_name'] = $data2[$key]['item_name'];
                $data[$key]['sup_name'] = $data2[$key]['sup_name'];
                $data[$key]['art_name'] = $data2[$key]['art_name'];
                $data[$key]['clr_name'] = $data2[$key]['clr_name'];
                $data[$key]['precosting'] = $data2[$key]['precosting']??0;
                $data[$key]['booking'] = $data2[$key]['booking']??0;
                $data[$key]['pi_qty'] = $data2[$key]['pi_qty']??0;
                $data[$key]['received'] = $data2[$key]['received'];
                $data[$key]['received_from_others'] = $data2[$key]['received_from_others'];
                $data[$key]['issue'] = $data2[$key]['issue'];
                $data[$key]['rate'] = $data2[$key]['rate']??0;
                $data[$key]['value'] = $data2[$key]['value']??0;
            }

            // Return one item, not the entire $data array
            return $data[$key];
        });

        // Now $keys->map() already returns a collection of merged rows
        $data = $keys->map(function ($key) use ($data1, $data2, $for) {
            $item = [
                "stl_no" => null,
                "order_code" => null,
                "order_delivery_date" => null,
                "order_qty" => null,
                "b_shortname" => null,
                "lc_contract_no" => null,
                "file_no" => null,
                "sup_name" => null,
                "art_name" => null,
                "clr_name" => null,
                "precosting" => 0,
                "booking" => 0,
                "pi_qty" => 0,
                "issue" => 0,
                "opening" => 0,
                "closing" => 0,
                "received" => 0,
                "received_from_others" => 0,
                "rate" => 0,
                "value" => 0.0,
                "item_name" => null
            ];

            // --- merge data1 ---
            if (isset($data1[$key])) {
                $item = array_merge($item, [
                    "stl_no" => $data1[$key]['stl_no'],
                    "order_code" => $data1[$key]['order_code'],
                    "order_delivery_date" => $data1[$key]['order_delivery_date'],
                    "order_qty" => $data1[$key]['order_qty'],
                    "b_shortname" => $data1[$key]['b_shortname'],
                    "lc_contract_no" => $data1[$key]['lc_contract_no'],
                    "file_no" => $data1[$key]['file_no'],
                    "item_name" => $data1[$key]['item_name'],
                    "sup_name" => $data1[$key]['sup_name'],
                    "art_name" => $data1[$key]['art_name'],
                    "clr_name" => $data1[$key]['clr_name'],
                    "precosting" => $data1[$key]['precosting']??0,
                    "booking" => $data1[$key]['booking']??0,
                    "pi_qty" => $data1[$key]['pi_qty']??0,
                    "opening" => $data1[$key]['closing'],
                    "issue" => $data1[$key]['issue'],
                    "rate" => $data1[$key]['rate']??0,
                    "value" => $data1[$key]['value']??0,
                    "received_from_others" => $data1[$key]['received_from_others']??0,
                ]);

                if ($for == 'as_of') {
                    $item = array_merge($item, [
                        'opening' => 0,
                        'received' => $data1[$key]['closing']
                    ]);

                    // if ($data1[$key]['issue'] > 0) {
                    //     $item['received'] += $data1[$key]['issue'];
                    // }
                }
            }

            // --- merge data2 ---
            if (isset($data2[$key])) {
                $item = array_merge($item, [
                    "stl_no" => $data2[$key]['stl_no'],
                    "order_code" => $data2[$key]['order_code'],
                    "order_delivery_date" => $data2[$key]['order_delivery_date'],
                    "order_qty" => $data2[$key]['order_qty'],
                    "b_shortname" => $data2[$key]['b_shortname'],
                    "lc_contract_no" => $data2[$key]['lc_contract_no'],
                    "file_no" => $data2[$key]['file_no'],
                    "item_name" => $data2[$key]['item_name'],
                    "sup_name" => $data2[$key]['sup_name'],
                    "art_name" => $data2[$key]['art_name'],
                    "clr_name" => $data2[$key]['clr_name'],
                    "precosting" => $data2[$key]['precosting']??0,
                    "booking" => $data2[$key]['booking']??0,
                    "pi_qty" => $data2[$key]['pi_qty']??0,
                    "received" => $data2[$key]['received'],
                    "received_from_others" => $data2[$key]['received_from_others'],
                    "issue" => $data2[$key]['issue'],
                    "rate" => $data2[$key]['rate']??0,
                    "value" => $data2[$key]['value']??0,
                ]);
            }

            // Compute closing here directly
            // if ($item['issue'] > 0 && $item['opening'] == 0) {
            //     $item['received'] += $item['issue'];
            // }

            if ($for == 'as_of') {
                if ($data1[$key]['issue'] > 0) {
                    $item['received'] += $item['issue'];
                }
            }

            if ($item['issue'] > 0 && $item['opening'] != 0) {
                $item['opening'] += $item['issue'];
            }
            $item['closing'] = ($item['opening'] + $item['received']) - $item['issue'];

            if ($item['closing'] < 0) {
                $item['opening'] += $item['issue'];
                $item['closing'] = ($item['opening'] + $item['received']) - $item['issue'];
            }
            $item['value'] = $item['closing'] * $item['rate'];

            return $item;
        });
        $sorted = $data
            ->sortBy(function ($item) {
                return $item['order_id'] ?? PHP_INT_MAX; // Nulls at bottom
            })
            ->values();

        $totalOpening = $sorted->sum('opening');

        $totalReceived = $sorted->sum('received');
        $totalReceivedFromOthers = $sorted->sum('received_from_others');
        $totalIssue    = $sorted->sum('issue');
        $totalClosing  = $sorted->sum('closing');
        $totalValue  = $sorted->sum('value')??0;

        $finalData = $sorted->toArray();

        // Return both detailed data and totals
        return [
            'data' => $finalData,
            'totals' => [
                'opening'  => $totalOpening,
                'received' => $totalReceived,
                'received_from_others' => $totalReceivedFromOthers,
                'issue'    => $totalIssue,
                'closing'  => $totalClosing,
                'value'    => $totalValue??0,
            ],
        ];
    }

    private function _stuffingPrecostingNRate(array $data): array
    {
        if (empty($data)) {
            return [];
        }

        // Extract unique order IDs
        $orders = array_values(array_filter(array_unique(array_column($data, 'order_id'))));
        if (empty($orders)) return $data;

        // === Fetch and index Precost data ===
        $preCostRows = DB::table('mr_order_bom_costing_booking')
            ->select('id as booking_id', 'order_id', 'mr_cat_item_id', 'precost_unit_price', 'consumption')
            ->whereIn('order_id', $orders)
            ->get();

        $preCostUnitPrice = [];
        $bookingIds = [];

        foreach ($preCostRows as $r) {
            $key = "{$r->order_id}-{$r->mr_cat_item_id}";
            $preCostUnitPrice[$key] = [
                'rate' => (float)$r->precost_unit_price,
                'consumption' => (float)$r->consumption
            ];
            $bookingIds[$r->booking_id] = true;
        }

        unset($preCostRows);

        $bookingIds = array_keys($bookingIds);
        if (empty($bookingIds)) return $data;

        // === Fetch Bookings (minimal fields) ===
        $bookingsRaw = DB::table('mr_booking as b')
            ->join('mr_booking_details as d', 'd.booking_id', '=', 'b.id')
            ->select('b.order_id', 'b.mr_cat_item_id', 'd.crl_id as clr_id', 'd.qty')
            ->whereIn('b.mr_order_bom_costing_booking_id', $bookingIds)
            ->get();

        $bookings = [];
        foreach ($bookingsRaw as $b) {
            $bookings["{$b->order_id}-{$b->mr_cat_item_id}-{$b->clr_id}"] = (float)$b->qty;
        }
        unset($bookingsRaw);

        // === Fetch PI data ===
        $pis = [];

        // PI with color
        $pisWithClr = DB::table('cm_pi_details as d')
            ->select('d.order_id', 'd.mr_cat_item_id', 'd.art_id', 'd.clr_id', DB::raw('SUM(d.pi_qty) as pi_qty'))
            ->whereIn('d.mr_order_bom_costing_booking_id', $bookingIds)
            ->whereNotNull('d.clr_id')
            ->where('d.clr_id', '!=', 0)
            ->groupBy('d.order_id', 'd.mr_cat_item_id', 'd.art_id', 'd.clr_id')
            ->get();

        foreach ($pisWithClr as $p) {
            $pis["{$p->order_id}-{$p->mr_cat_item_id}-{$p->clr_id}-{$p->art_id}"] = (float)$p->pi_qty;
        }
        unset($pisWithClr);

        // PI without color
        $pisWithoutClr = DB::table('cm_pi_details as d')
            ->join('cm_pi_size_details as sd', 'sd.cm_pi_details_id', '=', 'd.id')
            ->select('d.order_id', 'd.mr_cat_item_id', 'd.art_id', 'sd.clr_id', DB::raw('SUM(sd.pi_qty) as pi_qty'))
            ->whereIn('d.mr_order_bom_costing_booking_id', $bookingIds)
            ->where(function ($q) {
                $q->whereNull('d.clr_id')->orWhere('d.clr_id', 0);
            })
            ->groupBy('d.order_id', 'd.mr_cat_item_id', 'd.art_id', 'sd.clr_id')
            ->get();

        foreach ($pisWithoutClr as $p) {
            $pis["{$p->order_id}-{$p->mr_cat_item_id}-{$p->clr_id}-{$p->art_id}"] = (float)$p->pi_qty;
        }
        unset($pisWithoutClr);

        // === Reverse item group map ===
        $reverseMap = [];
        foreach ([23 => [23, 29, 31, 227, 739, 960, 961], 58 => [36, 58, 182, 183, 620, 175, 1126], 24 => [24, 67, 94, 95]] as $group) {
            foreach ($group as $id) $reverseMap[$id] = $group;
        }

        // === Main loop (optimized, no nested maps) ===
        foreach ($data as &$item) {
            $orderId = $item['order_id'] ?? 0;
            $itemId  = $item['item_id'] ?? 0;
            $clrId   = $item['clr_id'] ?? 0;
            $artId   = $item['art_id'] ?? 0;
            $orderQty = (float)($item['order_qty'] ?? 0);

            $rate = 0.0;
            $consumption = 0.0;

            // Rate lookup
            $candidateIds = $reverseMap[$itemId] ?? [$itemId];
            foreach ($candidateIds as $candidateId) {
                $key = "{$orderId}-{$candidateId}";
                if (isset($preCostUnitPrice[$key])) {
                    $rate = $preCostUnitPrice[$key]['rate'];
                    $consumption = $preCostUnitPrice[$key]['consumption'];
                    break;
                }
            }

            $precosting = $consumption * $orderQty;

            $bookingKey = "{$orderId}-{$itemId}-{$clrId}";
            $piKey = "{$orderId}-{$itemId}-{$clrId}-{$artId}";

            $item['precosting'] = $precosting;
            $item['rate'] = $rate;
            $item['booking'] = $bookings[$bookingKey] ?? 0;
            $item['pi_qty'] = $pis[$piKey] ?? 0;
            $item['value'] = round($rate * ($item['closing'] ?? 0), 3);
        }
        unset($item);

        return $data;
    }


    private function _mergeOpeningNRunningForOpening($opening, $runningDataForOpening, $type)
    {
        $openingKeys = $opening->pluck('grp_key');
        $runningKeys = $runningDataForOpening->pluck('grp_key');
        
        $data = [];
        $openingKeys->merge($runningKeys)->unique()->map(function ($key) use (&$data, $opening, $runningDataForOpening) {
            $data[$key] = [
                "unit_id" => null,
                "stl_no" => null,
                "order_id" => null,
                "order_code" => null,
                "order_delivery_date" => null,
                "order_qty" => null,
                "b_shortname" => null,
                "lc_contract_no" => null,
                "file_no" => null,
                "clr_id" => null,
                "art_id" => null,
                "item_id" => null,
                "sup_name" => null,
                "art_name" => null,
                "clr_name" => null,
                "precosting" => 0,
                "booking" => 0,
                "pi_qty" => 0,
                "inprocess" => 0,
                "non_qc" => 0,
                "qc" => 0,
                "shade_approved" => 0,
                "stock" => 0,
                "liability" => 0,
                "leftover" => 0,
                "claim" => 0,
                "issue" => 0,
                "closing" => 0,
                "grp_key" => null,
                "rate" => 0,
                "value" => 0,
            ];
            if (isset($opening[$key])) {
                $data[$key]['unit_id']              = $opening[$key]->unit_id;
                $data[$key]['stl_no']               = $opening[$key]->stl_no;
                $data[$key]['order_id']             = $opening[$key]->order_id;
                $data[$key]['order_code']           = $opening[$key]->order_code;
                $data[$key]['order_delivery_date']  = $opening[$key]->order_delivery_date;
                $data[$key]['order_qty']            = $opening[$key]->order_qty;
                $data[$key]['b_shortname']          = $opening[$key]->b_shortname;
                $data[$key]['lc_contract_no']       = $opening[$key]->lc_contract_no;
                $data[$key]['file_no']              = $opening[$key]->file_no;
                $data[$key]['clr_id']               = $opening[$key]->clr_id;
                $data[$key]['art_id']               = $opening[$key]->art_id;
                $data[$key]['item_id']              = $opening[$key]->item_id;
                $data[$key]['item_name']            = $opening[$key]->item_name;
                $data[$key]['sup_name']             = $opening[$key]->sup_name;
                $data[$key]['art_name']             = $opening[$key]->art_name;
                $data[$key]['clr_name']             = $opening[$key]->clr_name . ' ' . $opening[$key]->clr_addt_name;
                $data[$key]['precosting']           += $opening[$key]->precosting??0;
                $data[$key]['booking']              += $opening[$key]->booking??0;
                $data[$key]['pi_qty']               += $opening[$key]->pi_qty??0;
                $data[$key]['inprocess']            += $opening[$key]->inprocess;
                $data[$key]['non_qc']               += $opening[$key]->non_qc;
                $data[$key]['qc']                   += $opening[$key]->qc;
                $data[$key]['shade_approved']       += $opening[$key]->shade_approved;
                $data[$key]['stock']                += $opening[$key]->stock;
                $data[$key]['liability']            += $opening[$key]->liability;
                $data[$key]['leftover']             += $opening[$key]->leftover;
                $data[$key]['claim']                += $opening[$key]->claim;
                $data[$key]['issue']                += $opening[$key]->issue;
                $data[$key]['closing']              += $opening[$key]->closing;
                $data[$key]['grp_key']              = $opening[$key]->grp_key;
            }

            if (isset($runningDataForOpening[$key])) {
                $data[$key]['unit_id']              = $runningDataForOpening[$key]['unit_id'];
                $data[$key]['stl_no']               = $runningDataForOpening[$key]['stl_no'];
                $data[$key]['order_id']             = $runningDataForOpening[$key]['order_id'];
                $data[$key]['order_code']           = $runningDataForOpening[$key]['order_code'];
                $data[$key]['order_delivery_date']  = $runningDataForOpening[$key]['order_delivery_date'];
                $data[$key]['order_qty']            = $runningDataForOpening[$key]['order_qty'];
                $data[$key]['b_shortname']          = $runningDataForOpening[$key]['b_shortname'];
                $data[$key]['lc_contract_no']       = $runningDataForOpening[$key]['lc_contract_no'];
                $data[$key]['file_no']              = $runningDataForOpening[$key]['file_no'];
                $data[$key]['clr_id']               = $runningDataForOpening[$key]['clr_id'];
                $data[$key]['art_id']               = $runningDataForOpening[$key]['art_id'];
                $data[$key]['item_id']              = $runningDataForOpening[$key]['item_id'];
                $data[$key]['item_name']            = $runningDataForOpening[$key]['item_name'];
                $data[$key]['sup_name']             = $runningDataForOpening[$key]['sup_name'];
                $data[$key]['art_name']             = $runningDataForOpening[$key]['art_name'];
                $data[$key]['clr_name']             = $runningDataForOpening[$key]['clr_name'];
                $data[$key]['precosting']           += $runningDataForOpening[$key]['precosting']??0;
                $data[$key]['booking']              += $runningDataForOpening[$key]['booking']??0;
                $data[$key]['pi_qty']               += $runningDataForOpening[$key]['pi_qty']??0;
                $data[$key]['inprocess']            += $runningDataForOpening[$key]['inprocess'];
                $data[$key]['non_qc']               += $runningDataForOpening[$key]['non_qc'];
                $data[$key]['qc']                   += $runningDataForOpening[$key]['qc'];
                $data[$key]['shade_approved']       += $runningDataForOpening[$key]['shade_approved'];
                $data[$key]['stock']                += $runningDataForOpening[$key]['stock'];
                $data[$key]['liability']            += $runningDataForOpening[$key]['liability'];
                $data[$key]['leftover']             += $runningDataForOpening[$key]['leftover'];
                $data[$key]['claim']                += $runningDataForOpening[$key]['claim'];
                $data[$key]['issue']                += $runningDataForOpening[$key]['issue'];
                $data[$key]['closing']              = ($runningDataForOpening[$key]['inprocess'] + $runningDataForOpening[$key]['non_qc'] + $runningDataForOpening[$key]['qc'] + $runningDataForOpening[$key]['shade_approved'] + $runningDataForOpening[$key]['stock'] + $runningDataForOpening[$key]['liability'] + $runningDataForOpening[$key]['leftover']);
                $data[$key]['grp_key']              = $runningDataForOpening[$key]['grp_key'];
            }
        });

        if ($type == MonthlyTransactionService::REPORT_TYPE_AUDIT) {
            $data = $this->_stuffingPrecostingNRate($data);
        }

        return $data;
    }

    /**
     * Gather Unit Wise Data
     * 
     * @param int $unit
     * @param $fromDate
     * @param $toDate
     * @param $orders
     * @return Collection
     */
    private function _gatherDataByDateRange(array $unit, $fromDate, $toDate, $orders = [], $type): Collection
    {
        // dd($unit, $fromDate, $toDate, $orders);
        $groupedData = [];
        
        $remainingGreaterThenZeroChcek = true;

        // performing inprocess
        $data = DB::table("mbm_store_inventory.fabric_color_rolls as f")
                    ->select(
                        "f.unit_id",
                        "st.stl_no",
                        DB::raw("COALESCE(f.order_id, f.gi_order_id) as order_id"),
                        "mo.order_code",
                        "mo.order_qty",
                        "mo.order_delivery_date",
                        "f.aw_clr_id as clr_id",
                        "clr.clr_name",
                        "clr.clr_addt_name",
                        "a.id as art_id",
                        "a.art_name",
                        "i.id as item_id",
                        "i.item_name",
                        "f.unit_id as roll_unit_id",
                        "bu.b_shortname",
                        "c.lc_contract_no",
                        "cf.file_no",
                        "sup.sup_name",
                        // Liability fabric count
                        DB::raw("SUM(CASE WHEN f.is_liability = true THEN COALESCE(NULLIF(f.act_yds, 0), f.inv_yds) ELSE 0 END) as liability"),
                        
                        // Inprocess qty
                        DB::raw("SUM(CASE WHEN f.is_headcut = false AND f.is_liability = false AND f.roll_type IN (1, 2, 3) THEN COALESCE(NULLIF(f.act_yds, 0), f.inv_yds) ELSE 0 END) as inprocess"),
                        
                        // Inventory Non QC
                        DB::raw("SUM(CASE WHEN f.is_headcut = true AND f.is_liability = false AND f.roll_type IN (1, 2, 3) THEN COALESCE(NULLIF(f.act_yds, 0), f.inv_yds) ELSE 0 END) as non_qc"),
                        
                        // Claimed qty and roll count
                        DB::raw("SUM(CASE WHEN f.roll_type = 2 THEN COALESCE(NULLIF(f.act_yds, 0), f.inv_yds) ELSE 0 END) as claim"),
                        
                        // Gate-in details
                        DB::raw("GROUP_CONCAT(DISTINCT gi.id SEPARATOR ', ') as gi_ids"),
                        DB::raw("0 as closing"),
                        DB::raw("SUM(CASE WHEN f.order_id IS NOT NULL AND f.order_id != f.gi_order_id THEN COALESCE(NULLIF(f.act_yds, 0), f.inv_yds) ELSE 0 END) as received_from_others")
                    )
                    ->leftJoin("mbm_store_inventory.gate_in as gi", "gi.id", "f.gi_id")
                    ->leftJoin("mbm_store_inventory.gate_in_details as gid", "gid.id", "f.gi_child_id")
                    ->leftJoin("mr_order_entry as mo", DB::raw("COALESCE(f.order_id, f.gi_order_id)"), "=", "mo.order_id")
                    ->leftJoin('cm_sales_contract as c', function ($join) {
                        $join->on('c.id', '=', 'mo.sales_contract_id')
                            ->where('mo.sales_contract_id', '>', 0);
                    })
                    ->leftJoin('cm_file as cf', "cf.id", "c.file_no_id")
                    ->leftJoin("mr_cat_item as i", function ($join) {
                        $join->on(DB::raw("IF(gid.id IS NOT NULL, gid.mr_cat_item_id, f.item_id)"), '=', 'i.id');
                    })
                    ->leftJoin("mr_article as a", "a.id", "f.art_id")
                    ->leftJoin("mr_material_color as clr", "clr.clr_id", "f.aw_clr_id")
                    ->leftJoin("mbm_store_inventory.st_inventory as inv", "inv.roll", "f.roll_no")
                    ->leftJoin("mr_supplier as sup", function ($join) {
                        $join->on(DB::raw("IF(a.mr_supplier_sup_id IS NULL, gi.mr_supplier_id, a.mr_supplier_sup_id)"), '=', 'sup.sup_id');
                    })
                    ->leftJoin("mr_buyer as bu", function ($join) {
                        $join->on(DB::raw("IF(f.order_id IS NULL, gi.mr_buyer_b_id, mo.mr_buyer_b_id)"), '=', 'bu.b_id');
                    })
                    ->leftJoin("mr_style as st", "st.stl_id", "mo.mr_style_stl_id")
                    ->leftJoin("mr_season as se", "se.se_id", "st.mr_season_se_id")
                    ->leftJoin('cm_pi_details as pid', "pid.id", "gid.cm_pi_details_id")
                    ->leftJoin('cm_pi_master as pi', "pi.id", "pid.pi_id")
                    ->whereNull('inv.qty')
                    ->whereIn('f.roll_type', [1, 2, 3]) // discard deleted, 4 => deleted
                    ->whereIn('f.unit_id', $unit)
                    ->where('gi.packing_status', 2)
                    ->where('f.inv_yds', '>', 0)
                    ->whereBetween("gi.receive_date", [$fromDate, $toDate])
                    ->when(!empty($orders), function ($q) use ($orders) {
                        $q->whereIn('mo.order_id', $orders);
                    })
                    ->groupBy(
                        "f.unit_id",
                        DB::raw("COALESCE(f.order_id, f.gi_order_id)"),
                        "f.aw_clr_id",
                        "a.id",
                        "i.id",
                        "f.unit_id"
                    )
                    ->get();
            // dd('--', $data);

        foreach ($data as $row) {
            $key = implode('-', [
                // $row->unit_id,
                $row->order_id ?? '-',
                $row->clr_id ?? '-',
                $row->art_id ?? '-',
                $row->item_id ?? '-',
            ]);

            $groupedData[$key] = [
                'grp_key'               => $key,
                'stl_no'                => $row->stl_no,
                'unit_id'               => $row->unit_id,
                'roll_unit_id'          => $row->roll_unit_id,
                'item_id'               => $row->item_id,
                'item_name'             => $row->item_name,
                'order_id'              => $row->order_id,
                'order_code'            => $row->order_code,
                'order_qty'             => $row->order_qty,
                'order_delivery_date'   => $row->order_delivery_date,
                'b_shortname'           => $row->b_shortname,
                'lc_contract_no'        => $row->lc_contract_no,
                'file_no'               => $row->file_no,
                'art_id'                => $row->art_id,
                'art_name'              => $row->art_name,
                'clr_id'                => $row->clr_id,
                'clr_name'              => $row->clr_name . ' ' . $row->clr_addt_name,
                'sup_name'              => $row->sup_name,
                'liability'             => $row->liability,
                'inprocess'             => round((float) $row->inprocess, 2),
                'claim'                 => round((float) $row->claim, 2),
                'non_qc'                => round((float) $row->non_qc, 2),
                'qc'                    => (float) 0,
                'shade_approved'        => (float) 0,
                'stock'                 => (float) 0,
                'leftover'              => (float) 0,
                'issue'                 => 0,
                'grp_key'               => $row->order_id . '-' . $row->clr_id . '-' . $row->art_id . '-' . $row->item_id,
                'closing'               => $row->closing,
                'received'              => $row->liability + $row->inprocess + $row->non_qc,
                'received_from_others'  => $row->received_from_others,
            ];
        }
        
        // performing inventory
        $invQuery = DB::table("mbm_store_inventory.fabric_color_rolls AS f")
                    ->select(
                        "inv.unit_id",
                        "st.stl_no",
                        "inv.order_id",
                        "mo.order_code",
                        "mo.order_qty",
                        "mo.order_delivery_date",
                        "mo.order_id",
                        "bu.b_shortname",
                        "c.lc_contract_no",
                        "cf.file_no",
                        "inv.clr_id",
                        "clr.clr_name",
                        "clr.clr_addt_name",
                        "a.id as art_id",
                        "a.art_name",
                        "i.id as item_id",
                        "i.item_name",
                        "inv.unit_id as roll_unit_id",
                        "sup.sup_name",
                        DB::raw("SUM(CASE WHEN f.roll_type = 2 THEN COALESCE(NULLIF(f.act_yds, 0), f.inv_yds) ELSE 0 END) as claim"),
                        
                        // Liability order fabric count
                        DB::raw("SUM(CASE WHEN f.is_liability = true THEN inv.remaining_qty ELSE 0 END) as liability"),
                        
                        DB::raw("0 as non_qc_inv"),

                        // shade approve inv qty
                        DB::raw("SUM(CASE WHEN f.is_liability = false AND inv.roll_stage = 1 AND inv.is_shade_approve = true THEN inv.remaining_qty ELSE 0 END) as shade_approved"),
                        
                        // shade not approve inv qty
                        DB::raw("SUM(CASE WHEN f.is_liability = false AND inv.roll_stage = 1 AND inv.is_shade_approve = false THEN inv.remaining_qty ELSE 0 END) as qc"),
                        
                        // Stock qty and roll count
                        DB::raw("SUM(CASE WHEN f.is_liability = false AND inv.roll_stage = 2 THEN inv.remaining_qty ELSE 0 END) as stock"),

                        // Leftover
                        DB::raw("SUM(CASE WHEN f.is_liability = false AND inv.roll_stage = 3 THEN inv.remaining_qty ELSE 0 END) as leftover"),

                        // Show issued roll as received
                        DB::raw("SUM(CASE WHEN f.is_liability = false AND inv.roll_stage = 99 THEN inv.issued_qty ELSE 0 END) as additional_rcv"),
                        
                        // issued qty and roll count
                        DB::raw("SUM(inv.issued_qty) as issue"),
                        
                        // Gate-in details
                        DB::raw("GROUP_CONCAT(DISTINCT gi.id SEPARATOR ', ') as gi_ids"),
                        
                        DB::raw("0 as closing"),
                        DB::raw("SUM(CASE WHEN f.order_id IS NOT NULL AND f.order_id != f.gi_order_id THEN COALESCE(NULLIF(f.act_yds, 0), f.inv_yds) ELSE 0 END) as received_from_others")
                    )
                    ->join("mbm_store_inventory.st_inventory as inv", "inv.roll", "f.roll_no")
                    ->leftJoin("mbm_store_inventory.gate_in as gi", "gi.id", "f.gi_id")
                    ->leftJoin("mbm_store_inventory.gate_in_details as gid", "gid.id", "f.gi_child_id")
                    ->leftJoin("mr_order_entry as mo", "mo.order_id", "inv.order_id")
                    ->leftJoin('cm_sales_contract as c', function ($join) {
                        $join->on('c.id', '=', 'mo.sales_contract_id')
                            ->where('mo.sales_contract_id', '>', 0);
                    })
                    ->leftJoin('cm_file as cf', "cf.id", "c.file_no_id")
                    ->leftJoin("mr_cat_item as i", function ($join) {
                        $join->on(DB::raw("inv.item_id"), '=', 'i.id');
                    })
                    ->leftJoin("mr_article as a", "a.id", "inv.art_id")
                    ->leftJoin("mr_material_color as clr", "clr.clr_id", "inv.clr_id")
                    ->leftJoin("mr_supplier as sup", function ($join) {
                        $join->on(DB::raw("IF(a.mr_supplier_sup_id IS NULL, gi.mr_supplier_id, a.mr_supplier_sup_id)"), '=', 'sup.sup_id');
                    })
                    ->leftJoin("mr_buyer as bu", function ($join) {
                        $join->on(DB::raw("IF(f.order_id IS NULL, gi.mr_buyer_b_id, mo.mr_buyer_b_id)"), '=', 'bu.b_id');
                    })
                    ->leftJoin("mr_style as st", "st.stl_id", "mo.mr_style_stl_id")
                    ->leftJoin("mr_season as se", "se.se_id", "st.mr_season_se_id")
                    ->leftJoin('cm_pi_details as pid', function ($join) {
                        $join->on(DB::raw("
                            IF(inv.pi_details_id IS NOT NULL, inv.pi_details_id, 
                                IF(inv.gate_in_details_id IS NOT NULL, inv.gate_in_details_id, inv.gate_in_id)
                            )
                        "), '=', 'pid.id');
                    })
                    ->leftJoin('cm_pi_master as pi', "pi.id", "pid.pi_id")
                    ->whereIn('f.roll_type', [1, 2, 3]) // [regular, claim, replace]
                    ->whereIn("f.unit_id", $unit)
                    ->whereIn("inv.unit_id", $unit)
                    ->whereBetween("gi.receive_date", [$fromDate, $toDate])
                    ->when(!empty($orders), function ($q) use ($orders) {
                        $q->whereIn('mo.order_id', $orders);
                    })
                    ->whereNotNull("inv.roll")
                    // ->when($remainingGreaterThenZeroChcek, function ($q) {
                    //     // Case TRUE: Must have remaining > 0, only stages 1,2,3
                    //     $q->where("inv.remaining_qty", ">", 0)
                    //     ->whereIn("inv.roll_stage", [1, 2, 3]);
                    // }, function ($q) {
                    //     // Case FALSE: No remaining check, stages 1,2,3,99 allowed
                    //     $q->whereIn("inv.roll_stage", [1, 2, 3, 99]);
                    // })
                    ->whereIn("inv.roll_stage", [1, 2, 3, 99])
                    ->where("inv.inspection_type", 'Fabric')
                    ->where('gi.packing_status', 2);
                    
                    $invQuery = $invQuery->groupBy(
                        "inv.order_id",
                        "inv.clr_id",
                        "a.id",
                        "i.id",
                        "inv.unit_id"
                    )
                    ->get();

        // dd($invQuery);
        
        foreach ($invQuery as $row) {
            $key = implode('-', [
                $row->order_id ?? '-',
                $row->clr_id ?? '-',
                $row->art_id ?? '-',
                $row->item_id ?? '-',
            ]);

            if (!isset($groupedData[$key])) {
                $groupedData[$key] = [
                    'unit_id'               => $row->unit_id,
                    'stl_no'                => $row->stl_no,
                    'roll_unit_id'          => $row->roll_unit_id,
                    'item_id'               => $row->item_id,
                    'item_name'             => $row->item_name,
                    'order_id'              => $row->order_id,
                    'order_code'            => $row->order_code,
                    'order_qty'             => $row->order_qty,
                    'order_delivery_date'   => $row->order_delivery_date,
                    'b_shortname'           => $row->b_shortname,
                    'lc_contract_no'        => $row->lc_contract_no,
                    'file_no'               => $row->file_no,
                    'art_id'                => $row->art_id,
                    'art_name'              => $row->art_name,
                    'clr_id'                => $row->clr_id,
                    'clr_name'              => $row->clr_name . ' ' . $row->clr_addt_name,
                    'sup_name'              => $row->sup_name,
                    'liability'             => $row->liability,
                    'shade_approved'        => $row->shade_approved,
                    'qc'                    => $row->qc,
                    'inprocess'             => (float) 0,
                    'non_qc'                => (float) 0,
                    'claim'                 => (float) $row->claim,
                    'additional_rcv'        => $row->additional_rcv,
                    'issue'                 => $row->issue,
                    'grp_key'               => $row->order_id . '-' . $row->clr_id . '-' . $row->art_id . '-' . $row->item_id,
                    'closing'               => $row->closing,
                    'received'              => $row->liability + $row->shade_approved + $row->qc,
                    'received_from_others'  => $row->received_from_others
                ];
            }

            if (isset($groupedData[$key])) {
                if(!isset($groupedData[$key]['leftover'])){
                    $groupedData[$key]['leftover'] = 0;
                }
                if(!isset($groupedData[$key]['stock'])){
                    $groupedData[$key]['stock'] = 0;
                }
                
                $groupedData[$key]['liability']             = round((float)$row->liability, 2);
                $groupedData[$key]['shade_approved']        = round((float)$row->shade_approved, 2);
                $groupedData[$key]['qc']                    = round((float)$row->qc, 2);
                $groupedData[$key]['stock']                 += round((float)$row->stock, 2);
                $groupedData[$key]['leftover']              += round((float)$row->leftover, 2);
                $groupedData[$key]['issue']                 = round((float)$row->issue, 2);
                $groupedData[$key]['closing']               = $row->closing;
                $groupedData[$key]['received']              = ($row->liability + $row->shade_approved + $row->qc + $row->stock + $row->leftover + $row->additional_rcv);
                $groupedData[$key]['received_from_others']  = $row->received_from_others;
            }

            // dump($groupedData[$key]);
        }

        return collect($groupedData);
    }
}
