<?php

namespace App\Services\StoreInventory;

use Carbon\Carbon;
use App\Models\Merch\McatItem;
use Illuminate\Support\Facades\DB;
use App\Models\StoreInventory\Headcut as HeadCutModel;
use App\Http\Controllers\StoreInventory\GateIn2InventoryController;

class HeadCut
{
    const TABLE_ONE_USER  = '24E503430O';//'22J065334K';
    const TABLE_TWO_USER  = '18B500336O';
    const TABLE_ONE       = 1;
    const TABLE_TWO       = 2;

    protected $fabrics       = [];
    protected $pocketings    = [];
    protected $interlinings  = [];
    protected $items         = [];

    public function __construct()
    {
        $FPIItems = (new GateIn2InventoryController())->getCatFabItemList();

        $this->fabrics       = $FPIItems[McatItem::ITEM_FABRIC]       ?? []; // Fabric
        $this->pocketings    = $FPIItems[McatItem::ITEM_POCKETING]    ?? []; // Pocketing
        $this->interlinings  = $FPIItems[McatItem::ITEM_INTERLINING]  ?? []; // Interlining

        $this->items = array_merge($this->fabrics, $this->pocketings, $this->interlinings);
    }

    /**
     * Get table name based on logged-in user
     */
    public function getTableName(): ?string
    {
        if (auth()->check() && auth()->user()->associate_id === self::TABLE_ONE_USER) {
            return 'Table One';
        }

        if (auth()->check() && auth()->user()->associate_id === self::TABLE_TWO_USER) {
            return 'Table Two';
        }

        return null;
    }

    /**
     * Get table ID (1 or 2)
     */
    public function getTableId(): ?int
    {
        if (auth()->check() && auth()->user()->associate_id === self::TABLE_ONE_USER) {
            return self::TABLE_ONE;
        }

        if (auth()->check() && auth()->user()->associate_id === self::TABLE_TWO_USER) {
            return self::TABLE_TWO;
        }

        return null;
    }

    /**
     * Not needed anymore – handled by virtual column in DB
     */
    public function hourCalculation(): void
    {
        // Handled via virtual/generated column in database
    }

    /**
     * Get headcut data grouped by date + time slot
     */
    public function getHeadcutByDateRange()
    {
        $fromDate = request()->input('from_date') . ' 00:00:01';
        $toDate   = request()->input('to_date')   . ' 23:59:59';
        $unitId   = request()->input('unit.0') ?? request()->unit[0] ?? null;

        if (!$fromDate || !$toDate || !$unitId) {
            return collect();
        }

        // Load lookup arrays
        $buyers     = buyer_by_id();           // id => buyer object
        $suppliers  = supplier_by_id();        // id => supplier object
        $articles   = article_by_id();         // id => article object
        $styles     = style_by_id();

        // Get fabric/pocketing/interlining IDs from controller (cached in constructor)
        $fabrics      = $this->fabrics;
        $pocketings   = $this->pocketings;
        $interlinings = $this->interlinings;

        $baseQuery = DB::table('mbm_store_inventory.fabric_color_rolls as f')
            ->select([
                DB::raw("GROUP_CONCAT(DISTINCT f.id SEPARATOR ', ') as fcr_ids"),
                DB::raw('DATE(f.headcut_date) as headcutdate'), // Only date part: YYYY-MM-DD
                // 'f.time_slot',
                DB::raw("CASE WHEN f.headcut_date BETWEEN '2026-02-18' AND '2026-03-20' AND f.time_slot = '6 AM - 7 AM' THEN '8 AM - 9 AM' WHEN f.headcut_date BETWEEN '2026-02-18' AND '2026-03-20' AND f.time_slot = '7 AM - 8 AM' THEN '9 AM - 10 AM' ELSE f.time_slot END as time_slot"),
                // 'gi.mr_supplier_id',
                DB::raw("GROUP_CONCAT(DISTINCT gi.mr_supplier_id SEPARATOR ', ') as mr_supplier_id"),
                // 'gi.mr_buyer_b_id',
                DB::raw("GROUP_CONCAT(DISTINCT gi.mr_buyer_b_id SEPARATOR ', ') as mr_buyer_b_id"),
                DB::raw("GROUP_CONCAT(DISTINCT gi.package SEPARATOR ', ') as package"),
                // 'f.art_id',
                DB::raw("GROUP_CONCAT(DISTINCT f.art_id SEPARATOR ', ') as art_id"),
                // 'f.item_id',
                DB::raw("GROUP_CONCAT(DISTINCT f.item_id SEPARATOR ', ') as item_id"),
                
                DB::raw("COALESCE(o1.mr_style_stl_id, o2.mr_style_stl_id, 0) as stl_id"),
                DB::raw('COUNT(*) as achieve_roll'),
                DB::raw('SUM(COALESCE(f.act_yds, f.inv_yds, 0)) as achieve_yards'),
                DB::raw('50 as target_roll'),
                DB::raw('50 - COUNT(*) as excess_roll'),
                DB::raw('COALESCE(f.headcut_table, 2) as headcut_table'),
                'u.name',
                'f.headcut_remarks as remarks',
                DB::raw("GROUP_CONCAT(DISTINCT gi.id SEPARATOR ', ') as gate_in_ids"),
            ])
            ->leftJoin('mbm_store_inventory.gate_in as gi', 'gi.id', '=', 'f.gi_id')
            ->leftJoin('mr_order_entry as o1', 'o1.order_id', 'f.order_id')
            ->leftJoin('mr_order_entry as o2', 'o2.order_id', 'f.gi_order_id')
            ->leftJoin('users as u', 'u.id', 'f.headcut_by')
            ->whereBetween('f.headcut_date', [$fromDate, $toDate])
            ->where('f.is_headcut', true)
            ->where('f.unit_id', $unitId)
            ->whereNotNull('f.headcut_date')
            ->whereNotNull('f.time_slot')
            ->when(request()->has('challans'), function ($q) {
                $q->where('gi.id', request()->challans);
            })
            ->whereNotNull('f.headcut_by');

        $summaries = (clone $baseQuery)->groupBy(
                DB::raw('DATE(f.headcut_date)'), 
                // 'f.time_slot',
                DB::raw("CASE WHEN f.headcut_date BETWEEN '2026-02-18' AND '2026-03-20' AND f.time_slot = '6 AM - 7 AM' THEN '8 AM - 9 AM' WHEN f.headcut_date BETWEEN '2026-02-18' AND '2026-03-20' AND f.time_slot = '7 AM - 8 AM' THEN '9 AM - 10 AM' ELSE f.time_slot END"),
                'f.headcut_table'
                // 'gi.mr_buyer_b_id', 
                // 'gi.mr_supplier_id', 
                // 'f.art_id', 
                // 'f.item_id'
            )
            ->orderBy('headcut_date')
            // ->orderBy('f.time_slot')
            ->get()
            ->map(function ($item) use ($buyers, $suppliers, $articles, $fabrics, $pocketings, $interlinings, $styles) {
                // Performing operation to store headcut_information if not present on dedicated headcut table
                $headcut = HeadCutModel::firstOrNew([
                    'headcut_date' => $item->headcutdate,
                    'table'        => $item->headcut_table,
                    'time_slot'    => $item->time_slot,
                    'unit_id'      => request()->unit[0],
                ]);

                $headcut->fcr_ids    = explode(', ', $item->fcr_ids);
                $headcut->updated_by = auth()->id();
                $headcut->updated_at = now();

                if (!$headcut->exists) {
                    // Only set target when creating new record
                    $headcut->target     = $item->target_roll ?? 0;
                    $headcut->created_by = auth()->id();
                    $headcut->created_at = now();
                }

                $headcut->save();
                // dd($item, $item->fcr_ids);

                $item->remarks = $headcut->remarks;
                $item->target_roll = $headcut->target;
                $item->excess_roll = $item->target_roll - $item->achieve_roll;
                $item->headcut_id = $headcut->id;

                // Resolve buyer name
                $_buyers = explode(', ',$item->mr_buyer_b_id);
                $item->buyer = '';
                foreach ($_buyers as $buyer) {
                    $item->buyer .=  $buyers[$buyer]->b_shortname . ', ' ?? '';
                }

                $item->buyer = rtrim($item->buyer, ', ');

                // Resolve supplier name
                $_suppliers = explode(', ', $item->mr_supplier_id);
                $item->supplier = '';
                foreach ($_suppliers as $supplier) {
                    $item->supplier .=  $suppliers[$supplier]->sup_name . ', ' ?? '';
                }

                $item->supplier = rtrim($item->supplier, ', ');

                // Resolve article name
                $_articles = explode(', ', $item->art_id);
                $item->article = '';
                foreach ($_articles as $article) {
                    $item->article .=  $articles[$article]->art_name . ', ' ?? '';
                }

                $item->article = rtrim($item->article, ', ');

                $item->style = $styles[$item->stl_id]['stl_no'] ?? '';

                // Resolve item type: Fabric / Pocketing / Interlining
                $_items = explode(', ', $item->item_id);
                $item->item_type = '';
                foreach ($_items as $_item) {
                    if (in_array($_item, $fabrics)) {
                        $item->item_type .= 'Fabric, ';
                    } elseif (in_array($_item, $pocketings)) {
                        $item->item_type .= 'Pocketing, ';
                    } elseif (in_array($_item, $interlinings)) {
                        $item->item_type .= 'Interlining, ';
                    } else {
                        $item->item_type .= 'Other ,';
                    }
                }

                $item->item_type = rtrim($item->item_type, ', ');
                
                return $item;
            });
        
        $gateIns = collect(explode(', ', implode(', ', $summaries->pluck("gate_in_ids")->toArray())))->unique()->values()->toArray();
        
        $nullRecords = HeadCutModel::whereBetween('headcut_date', [Carbon::parse($fromDate)->format('Y-m-d'), Carbon::parse($toDate)->format('Y-m-d')])
            ->whereNull('fcr_ids')
            ->where('unit_id', $unitId)->get();

        $nullRecords->map(function ($item) use (&$summaries) {
            $summaries->push((object)[
                'headcut_id' => $item->id,
                'fcr_ids' => null,
                'target_roll' => $item->target,
                'achieve_roll' => 0,
                'achieve_yards' => 0,
                'excess_roll' => 0,
                'headcut_table' => $item->table,
                'headcutdate' => $item->headcut_date,
                'time_slot' => $item->time_slot,
                'remarks' => $item->remarks,
                'buyer' => '-',
                'supplier' => '-',
                'article' => '-',
                'style' => '-',
                'item_type' => '-',
                'name' => '-',
            ]);
        });

        $summariesForMtd = (clone $baseQuery)->groupBy(
                DB::raw('DATE(f.headcut_date)'), 
                // 'time_slot', 
                DB::raw("CASE WHEN f.headcut_date BETWEEN '2026-02-18' AND '2026-03-20' AND f.time_slot = '6 AM - 7 AM' THEN '8 AM - 9 AM' WHEN f.headcut_date BETWEEN '2026-02-18' AND '2026-03-20' AND f.time_slot = '7 AM - 8 AM' THEN '9 AM - 10 AM' ELSE f.time_slot END"),
                'gi.mr_buyer_b_id',
                'f.headcut_table',
                // 'gi.mr_supplier_id', 
                // 'f.art_id', 
                // 'f.item_id'
            )
            ->orderBy('headcut_date')->get();

        // dd($summariesForMtd);

        $uniqueDates = $summariesForMtd->pluck('headcutdate')->unique()->sort()->values();

        $_buyers = $summariesForMtd->pluck('mr_buyer_b_id')->unique()->values()->map(function ($item) {
            return explode(', ',$item);
        })->flatten(1)->unique()->values();

        $mtdSummary = [];
        foreach($uniqueDates as $date) {
            $mtdSummary[$date] = [];
            for ($table = 1; $table <= 2; $table++) {
                foreach ($_buyers as $buyer) {
                    $recordCurrent = $summariesForMtd->where('headcutdate', $date)->where('headcut_table', $table)->where('mr_buyer_b_id', $buyer)->values()->map(function ($item) {
                        return [
                            'achieve_roll' => (int) $item->achieve_roll, 
                            'achieve_yards' => (float) $item->achieve_yards,
                        ];
                    });
                    $recordMtd = $summariesForMtd->where('headcutdate', '<=', $date)->where('headcut_table', $table)->where('mr_buyer_b_id', $buyer)->values()->map(function ($item) {
                        return [
                            'mtd_roll' => (int) $item->achieve_roll,
                            'mtd_yds' => (float) $item->achieve_yards,
                        ];
                    });

                    $buyerName = $buyers[$buyer]->b_shortname ?? '';
                    $mtdSummary[$date][$table]['details'][$buyerName] = [
                        'achieve_roll' => $recordCurrent->sum('achieve_roll'),
                        'achieve_yards' => number_format($recordCurrent->sum('achieve_yards'), 2, '.', ''),
                        'mtd_roll' => $recordMtd->sum('mtd_roll'),
                        'mtd_yds' => number_format($recordMtd->sum('mtd_yds'), 2, '.', ''),
                    ];
                    $mtdSummary[$date][$table]['collapse'] = true;
                }
            }
        }

        $summaries = $summaries->groupBy(['headcutdate', 'headcut_table']);

        $packageDetails = DB::table('mbm_store_inventory.fabric_color_rolls as f')
            ->select([
                DB::raw('DATE(f.headcut_date) as headcutdate'),
                DB::raw("GROUP_CONCAT(DISTINCT CASE WHEN f.is_headcut = 1 AND f.headcut_date BETWEEN '$fromDate' AND '$toDate' THEN f.id END SEPARATOR ', ') AS headcut_fcr_ids"),
    
                DB::raw("GROUP_CONCAT(DISTINCT CASE WHEN f.is_headcut = 0 THEN f.id END SEPARATOR ', ') AS non_headcut_fcr_ids"),
                'gi.challan_no',
                'gi.receive_date',
                'gi.package',
                'gi.mr_supplier_id',
                'gi.mr_buyer_b_id',
                'f.art_id',
                'f.item_id',
                DB::raw("COALESCE(o1.order_code, o2.order_code, '') as order_code"),
                DB::raw("COALESCE(o1.pcd, o2.pcd, '') as pcd"),
                DB::raw("COALESCE(o1.mr_style_stl_id, o2.mr_style_stl_id, 0) as stl_id"),

                // === TOTAL FROM GATE IN (All rolls in this package) ===
                DB::raw('COUNT(*) as total_rolls'),
                DB::raw('SUM(COALESCE(f.act_yds, f.inv_yds, 0)) as total_yards'),

                // === HEADCUT DONE (is_headcut = true) ===
                DB::raw("SUM(CASE WHEN f.is_headcut = 1 AND f.headcut_date BETWEEN '$fromDate' AND '$toDate' THEN 1 ELSE 0 END) as headcut_rolls"),
                DB::raw("SUM(CASE WHEN f.is_headcut = 1 AND f.headcut_date BETWEEN '$fromDate' AND '$toDate' THEN COALESCE(f.act_yds, f.inv_yds, 0) ELSE 0 END) as headcut_yards"),

                // === REMAINING (Not yet headcut) ===
                DB::raw('(COUNT(*) - SUM(CASE WHEN f.is_headcut = 1 THEN 1 ELSE 0 END)) as remaining_rolls'),
                DB::raw('(
                    SUM(COALESCE(f.act_yds, f.inv_yds, 0)) - 
                    SUM(CASE WHEN f.is_headcut = 1 THEN COALESCE(f.act_yds, f.inv_yds, 0) ELSE 0 END)
                ) as remaining_yards'),
            ])
            ->leftJoin('mbm_store_inventory.gate_in as gi', 'gi.id', '=', 'f.gi_id')
            ->leftJoin('mr_order_entry as o1', 'o1.order_id', '=', 'f.order_id')
            ->leftJoin('mr_order_entry as o2', 'o2.order_id', '=', 'f.gi_order_id')
            ->where('f.unit_id', $unitId)
            ->whereIn('gi.id', $gateIns)
            // ->whereBetween('f.headcut_date', [$fromDate, $toDate])
            ->when(request()->has('challans'), function ($q) {
                $q->where('gi.id', request()->challans);
            })
            // ->whereNotNull('f.headcut_date')
            // ->whereNotNull('f.time_slot')
            ->groupBy([
                'gi.package',
                'gi.mr_buyer_b_id',
                'gi.mr_supplier_id',
                'f.art_id',
                'f.item_id',
                'gi.challan_no',
                'gi.receive_date',
                DB::raw("COALESCE(o1.pcd, o2.pcd, '')"),
                DB::raw("COALESCE(o1.mr_style_stl_id, o2.mr_style_stl_id, 0)")
            ])
            ->orderBy('o1.pcd')
            ->get()
            ->map(function ($item) use ($buyers, $suppliers, $articles, $styles, $fabrics, $pocketings, $interlinings) {
                $item->buyer    = $buyers[$item->mr_buyer_b_id]->b_shortname ?? '';
                $item->supplier = $suppliers[$item->mr_supplier_id]->sup_name ?? '';
                $item->article  = $articles[$item->art_id]->art_name ?? '';
                $item->style    = $styles[$item->stl_id]['stl_no'] ?? '';

                // Item Type
                if (in_array($item->item_id, $fabrics)) {
                    $item->item_type = 'Fabric';
                } elseif (in_array($item->item_id, $pocketings)) {
                    $item->item_type = 'Pocketing';
                } elseif (in_array($item->item_id, $interlinings)) {
                    $item->item_type = 'Interlining';
                } else {
                    $item->item_type = 'Other';
                }

                return $item;
            });
        
        return ['summary' => $summaries, 'package_details' => $packageDetails, 'mtd_summary' => $mtdSummary];
    }

    /**
     * Optional: Get raw rolls without grouping (if needed elsewhere)
     */
    public function getHeadcutRollsRaw()
    {
        $fromDate = request()->from_date . ' 00:00:00';
        $toDate   = request()->to_date   . ' 23:59:59';
        $unitId   = request()->unit[0] ?? null;

        if (!$unitId) return collect();

        return DB::table('mbm_store_inventory.fabric_color_rolls as f')
            ->whereBetween('headcut_date', [$fromDate, $toDate])
            ->where('f.unit_id', $unitId)
            ->whereNotNull('headcut_date')
            ->get();
    }

    // Helper: get all item IDs (fabric + pocketing + interlining)
    public function getAllItems(): array
    {
        return $this->items;
    }

    public function getFabrics(): array
    {
        return $this->fabrics;
    }

    public function getPocketings(): array
    {
        return $this->pocketings;
    }

    public function getInterlinings(): array
    {
        return $this->interlinings;
    }
}