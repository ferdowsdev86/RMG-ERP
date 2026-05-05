<?php

namespace App\Http\Controllers\StoreInventory;

use App\Exceptions\UserDisplayableException;
use App\Exports\StoreInventory\AccessoriesGateInToInventoryExport;
use App\Exports\StoreInventory\ErpStore\FabricInventoryStatus;
use App\Exports\StoreInventory\ErpStore\GateInInventoryExport;
use App\Exports\StoreInventory\ErpStore\GateInToInventory;
use App\Exports\StoreInventory\ErpStore\GateInToInventoryFabricExcel;
use App\Exports\StoreInventory\ErpStore\OrderWiseRollInfo;
use App\Http\Controllers\Controller;
use App\Http\Resources\AccessoriesGateInResource;
use App\Models\Merch\McatItem;
use App\Models\Merch\OrderEntry;
use App\Models\StoreInventory\FabricColorRoll;
use App\Models\StoreInventory\FabricRollDelete;
use App\Models\StoreInventory\GateIn;
use App\Models\StoreInventory\StInventory;
use App\Models\StoreInventory\StStocks;
use App\Packages\QueryExtra\QueryExtra;
use App\Services\StoreInventory\RollReceiveService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\StreamedResponse;
use TableActivityLog;

class GateIn2InventoryController extends Controller
{

    const REPORT_TYPE_ALL = 1;
    const REPORT_TYPE_BULK = 2;
    const REPORT_TYPE_LIABILITY = 5; // when found in request, check order type liability which is 8
    const REPORT_TYPE_CLAIM = 6;
    const REPORT_TYPE_RETURN = 7;
    const REPORT_TYPE_SAMPLE = 4;
    const REPORT_TYPE_SMS = 8; // when found in request, check order type sms which is 5
    const REPROT_TYPE_EXCESS = 9;

    private $laysheetRolls = [];

    public function __construct()
    {
        ini_set('max_execution_time', 1000);
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response|\Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    // public function index(Request $request)
    // {
    //     $units = [];
    //     unit_by_id()->map(function ($unit) use (&$units) {
    //         if (in_array($unit['hr_unit_id'], [1, 2, 3])) {
    //             $units[] = [
    //                 'label' => $unit['hr_unit_short_name'],
    //                 'value' => $unit['hr_unit_id'],
    //             ];
    //         }
    //     });

    //     $data = [
    //         'units' => $units,
    //         'categories' => [
    //             [
    //                 'label' => 'Fabric',
    //                 'value' => 1,
    //             ],
    //             [
    //                 'label' => 'Accessories',
    //                 'value' => 2,
    //             ]
    //         ],
    //         'reportTypes' => [
    //             [
    //                 'label' => 'All',
    //                 'value' => 1,
    //             ],
    //             [
    //                 'label' => 'Bulk',
    //                 'value' => 2,
    //             ],
    //             [
    //                 'label' => 'Replenishment',
    //                 'value' => 3,
    //             ],
    //             [
    //                 'label' => 'Sample',
    //                 'value' => 4,
    //             ]
    //         ],
    //         'inventory_modify' => auth()->user()->can('Store Inventory Modify'),
    //     ];
    //     $data['request'] = $request->all();

    //     return view("store_inventory.gate-in-to-inventory.list", compact('data'));
    // }
    // Test

    public function getWarehouseNBins()
    {
        $warehouseNBin = Cache::rememberForever('warehouseNBin',  function () {
            return DB::table("mbm_store_inventory.st_warehouse as w")
                ->select("w.unit_id", "w.name as warehouse_name", "w.id as warehouse_id", "b.name as bin_name", "b.id as bin_id")
                ->leftJoin("mbm_store_inventory.st_bin as b", "b.warehouse_id", "w.id")
                ->get();
        });
        $warehouseNBin = $warehouseNBin->whereIn("unit_id", auth()->user()->unit_permissions());

        $warehouses = [];

        collect($warehouseNBin)->map(function ($item) use (&$warehouses) {
            $warehouses[$item->warehouse_id] = [
                'label' => $item->warehouse_name,
                'value' => $item->warehouse_id
            ];
            return $item;
        });
        // dd($warehouses);
        $bins = [];
        $warehouseNBin->map(function ($item) use (&$bins) {
            if (!is_null($item->bin_id)) {
                if (!isset($bins[$item->warehouse_id])) {
                    $bins[$item->warehouse_id] = [];
                }
                $bins[$item->warehouse_id][] = [
                    'label' => $item->bin_name,
                    'value' => $item->bin_id
                ];

                return $item;
            }
            
        });

        // dd($warehouses, $bins);
        $warehouses = collect($warehouses)->values()->toArray();

        return response()->json(
            [
                'warehouses' => $warehouses,
                'bins' => $bins
            ], 200);
    }

    public function attributes(Request $request)
    {
        $result = ['type' => 'error'];

        try {
            // Filtered Units (only 1,2,3)
            $units = collect(unit_by_id())
                ->filter(fn($unit) => in_array($unit['hr_unit_id'], [1, 2, 3, 16]))
                ->map(fn($unit) => [
                    'label' => $unit['hr_unit_short_name'],
                    'value' => $unit['hr_unit_id'],
                ])
                ->values();

            // Buyers
            $buyers = collect(buyer_by_id())->map(fn($buyer) => [
                'label' => $buyer->b_shortname,
                'value' => $buyer->b_id,
            ])->values();

            // Suppliers
            $suppliers = collect(supplier_by_id())
                ->pluck('sup_name', 'sup_id')
                ->map(fn($name, $id) => [
                    'label' => $name,
                    'value' => $id,
                ])
                ->values();

            // Bin List
            $binLists = DB::table("mbm_store_inventory.st_bin as sb")
                ->select("sb.name", "sb.id", "sb.warehouse_id")
                ->get();

            // Warehouses
            $warehouses = DB::table("mbm_store_inventory.st_warehouse as w")
                ->select("w.name", "w.id", "w.unit_id")
                ->get();

            $data = [
                'binLists' => $binLists,
                'warehouses' => $warehouses,
                'units' => $units,
                'categories' => [
                    ['label' => 'Fabric', 'value' => 1],
                    ['label' => 'Accessories', 'value' => 2],
                ],
                'reportTypes' => [
                    ['label' => 'All', 'value' => self::REPORT_TYPE_ALL],
                    ['label' => 'Bulk', 'value' => self::REPORT_TYPE_BULK],
                    // ['label' => 'Replenishment', 'value' => 3],
                    ['label' => 'Liability', 'value' => self::REPORT_TYPE_LIABILITY],
                    // ['label' => 'Claim', 'value' => self::REPORT_TYPE_CLAIM],
                    // ['label' => 'Return', 'value' => self::REPORT_TYPE_RETURN],
                    ['label' => 'Sample', 'value' => self::REPORT_TYPE_SAMPLE],
                    // ['label' => 'SMS', 'value' => self::REPORT_TYPE_SMS],
                    // ['label' => 'Excess', 'value' => self::REPROT_TYPE_EXCESS],
                ],
                'inventory_modify' => auth()->user()->can('Store Inventory Modify'),
                'buyers' => $buyers,
                'suppliers' => $suppliers,
                'request' => $request->all(),
                'order_type' => [
                    ['label' => 'Bulk', 'value' => 1],
                    ['label' => 'Sample', 'value' => 2],
                    ['label' => 'Combine', 'value' => 3],
                    ['label' => 'Chemical', 'value' => 4],
                    ['label' => 'SMS', 'value' => 5],
                    ['label' => 'Courier', 'value' => 6],
                    ['label' => '2nd Quality', 'value' => 7],
                    ['label' => 'Liability', 'value' => 8],
                    ['label' => 'Excess Quantity', 'value' => 9],
                    ['label' => 'Replenishment', 'value' => 10],
                    ['label' => 'Dummy', 'value' => 99],
                ]
            ];

            $result = [
                'type' => 'success',
                'values' => $data,
            ];

        } catch (\Exception $e) {
            $result['message'] = $e->getMessage();
        }

        return response()->json($result);
    }

    public function threadIds()
    {
        return [
            38, 39, 167, 190, 191, 222, 223, 224, 706, 744, 954, 1984, 1985, 1986, 1988, 1989, 2002, 2035, 2065, 2067, 2071, 2072, 2095, 2098, 2101, 2110, 2184, 2290, 2333, 2343, 2372
        ];
    }

    public function zipperIds()
    {
        return [
            26, 69, 88, 127, 128, 129, 130, 131, 132, 133, 134, 135, 136, 168, 186, 187, 195, 254, 321, 351, 376, 383, 429, 430, 431, 434, 435, 449, 450, 490, 537, 586, 606, 670, 714, 809, 814, 839, 846, 929, 1047, 1137, 1168, 1222, 1229, 1281, 1601, 1949, 1950
        ];
    }

    public function pockingIds()
    {
        return [24, 67, 94, 95, 126, 152, 183, 223, 340, 557, 1880,399,818, 1089, 1269, 843];
    }

    public function interliningIds()
    {
        return [35, 36, 58, 99, 175, 182, 193, 242, 253, 326, 419, 443, 699, 708, 824, 907, 962, 1037,1043,1049,1055,1071,1126,1135,1672 ,1748 ,1749, 1025, 813, 827];
    }

    public function items(Request $request)
    {
        if($request->category == 2) {
            $itemsCollection = collect(item_by_id());
            $threadIds = $this->threadIds();
            $zipperIds = $this->zipperIds();

            $pocketingItems = $this->pockingIds();
            $interliningItems = $this->interliningIds();
            $mergeOtherItem = array_merge($pocketingItems, $interliningItems);

            $items = $itemsCollection->where('mcat_id', $request->category)
                ->whereNotIn('id', $mergeOtherItem)
                ->map(function ($q) use ($threadIds, $zipperIds) {
                    if (in_array($q->id, $threadIds)) {
                        return [
                            'id' => 167,
                            'item_name' => 'Thread',
                        ];
                    }

                    if (in_array($q->id, $zipperIds)) {
                        return [
                            'id' => 26,
                            'item_name' => 'Zipper',
                        ];
                    }

                    return [
                        'id' => $q->id,
                        'item_name' => $q->item_name,
                    ];
                })
                ->unique('id')  // Prevent duplicates like multiple 'Thread's or 'Zipper's
                ->values()
                ->toArray();
        } else {
            $items = [
                ['id' => 23, 'item_name' => 'Shell'],
                ['id' => 24, 'item_name' => 'Pocketing'],
                ['id' => 58, 'item_name' => 'Interlining'],
            ];
        }
        return response()->json($items);
    }

    private function _getOrderWiseExcel(Request $request)
    {
        // try {

        $searchParams = [];
        if ($request->has('search')) {
            $searchParams = !is_array($request->search) ? json_decode($request->search) : $request->search;
        }

        $buyers = buyer_by_id()->toArray();
        $units = unit_by_id();

        if ($searchParams instanceof \stdClass) {
            $searchParams = collect($searchParams)->toArray();
        }
        //
        // dd($searchParams);
        if (isset($searchParams['buyer']) && strlen($searchParams['buyer'])) {
            $searchParams['buyer'];
        }

        $supplier = supplier_by_id();

        if ($request->category == 1) {
            $now = Carbon::now()->format('Y-m-d');

            DB::enableQueryLog();
            $data = DB::table("mbm_store_inventory.fabric_color_rolls as f")
                ->select(
                    "f.unit_id as roll_unit_id",
                    "gi.package",
                    "f.gi_child_id",
                    'gi.mr_supplier_id as sup_id',
                    DB::raw("CASE WHEN f.act_yds > 0 THEN f.act_yds ELSE f.inv_yds END as act_yds"),
                    "gi.mr_buyer_b_id",
                    DB::raw("CASE WHEN gi.id = NULL THEN 'N/A' ELSE 'Yes' END as gate_in"),
                    "gi.id as gi_id",
                    "gi.gate_in_code",
                    "gi.challan_no",
                    "f.aw_clr_id",
                    "pi.id as pi_id",
                    "pi.pi_no",
                    DB::raw("CASE WHEN pid.id = NULL THEN 'N/A' ELSE 'Yes' END as pi"),
                    DB::raw("COALESCE(f.order_id, f.gi_order_id) as order_id"),
                    "f.id",
                    "a.id as art_id",
                    "a.art_name",
                    "a.composition",
                    "a.construction",
                    "i.id as item_id",
                    DB::raw("COALESCE(i.item_name, 'Shell') AS item_name"),
                    "s.stl_no",
                    "f.roll_no",
                    "inv.qty as bin_qty",
                    "f.created_at"
                )
                ->leftJoin("mbm_store_inventory.gate_in as gi", "gi.id", "f.gi_id")
                ->leftJoin('mbm_store_inventory.gate_in_details as gid', "gid.id", "f.gi_child_id")
                ->leftJoin('mr_style as s', 's.stl_id', 'f.stl_id')
                ->leftJoin('mr_cat_item as i', 'i.id', 'gid.mr_cat_item_id')
                ->leftJoin('mr_article as a', 'a.id', 'gid.art_id')
                ->leftJoin('cm_pi_details as pid', "pid.id", "gid.cm_pi_details_id")
                ->leftJoin('cm_pi_master as pi', "pi.id", "pid.pi_id")
                ->leftJoin('mbm_store_inventory.st_inventory as inv', "inv.roll", "f.roll_no")
                ->leftJoin('mr_buyer as b', 'b.b_id', 'gi.mr_buyer_b_id')
                ->leftJoin('mr_supplier as sup', 'sup.sup_id', 'gi.mr_supplier_id')
                ->where('inv.qty', NULL)
                ->where('f.unit_id', $request->unit);

            $data = $data->orderBy('order_id')->get();

            // dd(DB::getQueryLog());
            // $orders = $this->_pluckNGetOrderInfo($data);

            // $data = $data->map(function ($_data) use ($orders) {
            //     $key = $_data->order_id;

            //     $_data->order_code = !is_null($key) && isset($orders[$key]) ? $orders[$key]->order_code : null;
            //     $_data->unit_id = !is_null($key) && isset($orders[$key]) ? $orders[$key]->unit_id : null;
            //     $_data->order_month = !is_null($key) && isset($orders[$key]) ? $orders[$key]->order_month : null;
            //     $_data->order_year = !is_null($key) && isset($orders[$key]) ? $orders[$key]->order_year : null;
            //     $_data->ex_factory_date = !is_null($key) && isset($orders[$key]) ? $orders[$key]->ex_factory_date : null;
            //     $_data->order_qty = !is_null($key) && isset($orders[$key]) ? $orders[$key]->order_qty : null;
            //     $_data->pcd = !is_null($key) && isset($orders[$key]) ? $orders[$key]->pcd : null;
            //     $_data->stl_no = !is_null($key) && isset($orders[$key]) ? $orders[$key]->stl_no : $_data->stl_no;
            //     $_data->roll_stage = 0;
            //     $_data->roll_stage_name = 'In Process';

            //     return $_data;
            // })->keyBy('roll_no');


            // // dd($data);

            // if (isset($searchParams['order_code']) && !is_null($searchParams['order_code'])) {
            //     $data = $data->filter(function ($_data) use ($searchParams) {
            //         return !is_null($_data->order_code) && Str::contains($_data->order_code, $searchParams['order_code']);
            //     });
            // }

            DB::enableQueryLog();
            $inv = DB::table("mbm_store_inventory.st_inventory as i")
                ->select(
                    "i.unit_id as roll_unit_id",
                    "gi.package",
                    "i.gate_in_details_id",
                    'i.sup_id',
                    'i.qty',
                    'i.stock_qty',
                    'i.remaining_qty',
                    // DB::raw("CASE WHEN f.act_yds > 0 THEN f.act_yds ELSE f.inv_yds END as act_yds"),
                    "i.buyer_id",
                    DB::raw("CASE WHEN gi.id = NULL THEN 'N/A' ELSE 'Yes' END as gate_in"),
                    "gi.id as gi_id",
                    "gi.gate_in_code",
                    "gi.challan_no",
                    "i.clr_id",
                    "pi.id as pi_id",
                    "pi.pi_no",
                    DB::raw("CASE WHEN pid.id = NULL THEN 'N/A' ELSE 'Yes' END as pi"),
                    "i.order_id",
                    "i.id",
                    "a.id as art_id",
                    "a.art_name",
                    "a.composition",
                    "a.construction",
                    "itm.id as item_id",
                    DB::raw("COALESCE(itm.item_name, 'Shell') AS item_name"),
                    "s.stl_no",
                    "i.roll as roll_no",
                    'i.roll_stage',
                    "i.created_at"
                )
                ->leftJoin("mbm_store_inventory.gate_in as gi", "gi.id", "i.gate_in_id")
                ->leftJoin('mbm_store_inventory.gate_in_details as gid', "gid.id", "i.gate_in_details_id")
                ->leftJoin('mr_style as s', 's.stl_id',  'i.style_id')
                ->leftJoin('mr_cat_item as itm', 'itm.id', 'i.item_id')
                ->leftJoin('mr_article as a', 'a.id', 'i.art_id')
                ->leftJoin('cm_pi_details as pid', "pid.id", "i.pi_details_id")
                ->leftJoin('cm_pi_master as pi', "pi.id", "pid.pi_id")
                // ->leftJoin('mbm_store_inventory.st_inventory as inv', "inv.roll", "f.roll_no")
                ->leftJoin('mr_buyer as b', 'b.b_id', 'i.buyer_id')
                ->leftJoin('mr_supplier as sup', 'sup.sup_id', 'i.sup_id')
                ->where('i.qty', "!=", NULL)
                ->where('i.roll', '!=', null)
                ->where('i.unit_id', $request->unit)
                // ->where('i.roll_stage', 2)
                ->where('inspection_type', 'Fabric')->orderBy('order_id')->orderBy('roll_stage')->limit(5000)->get();
            // dd(DB::getQueryLog());

            // dd($inv);
            $orders = $this->_pluckNGetOrderInfo($inv);

            $inv = $inv->map(function ($_data) use ($orders) {
                $key = $_data->order_id;

                $_data->order_code = !is_null($key) && isset($orders[$key]) ? $orders[$key]->order_code : null;
                $_data->unit_id = !is_null($key) && isset($orders[$key]) ? $orders[$key]->unit_id : null;
                $_data->order_month = !is_null($key) && isset($orders[$key]) ? $orders[$key]->order_month : null;
                $_data->order_year = !is_null($key) && isset($orders[$key]) ? $orders[$key]->order_year : null;
                $_data->ex_factory_date = !is_null($key) && isset($orders[$key]) ? $orders[$key]->ex_factory_date : null;
                $_data->order_qty = !is_null($key) && isset($orders[$key]) ? $orders[$key]->order_qty : null;
                $_data->pcd = !is_null($key) && isset($orders[$key]) ? $orders[$key]->pcd : null;
                $_data->stl_no = !is_null($key) && isset($orders[$key]) ? $orders[$key]->stl_no : $_data->stl_no;
                // $_data->roll_stage = 0;
                if ($_data->roll_stage == 0) {
                    $_data->roll_stage_name = 'In Process';
                }
                if ($_data->roll_stage == 1) {
                    $_data->roll_stage_name = 'Inventory';
                }
                if ($_data->roll_stage == 2) {
                    $_data->roll_stage_name = 'Stock';
                }
                if ($_data->roll_stage == 3) {
                    $_data->roll_stage_name = 'Leftover';
                }

                return $_data;
            });

            // dd($inv);

            // $data = collect(array_merge($inv->toArray(), $data->toArray()))->orderBy('roll_stage');
            // dd($data);
            // $maxDate = [];
            // $data->groupBy('gi_id')->map(function ($grp, $key) use (&$maxDate) {
            //     $maxDate[$key]['max_date'] = Carbon::parse($grp->max('created_at'))->format('Y-m-d');
            //     $maxDate[$key]['aging'] = Carbon::parse($maxDate[$key]['max_date'])->diffInDays(Carbon::now());
            // });

            // $s = DB::table("mbm_store_inventory.st_stocks as s")
            //         ->select("s.id", "s.id as stock_id", "stl.stl_no", "o.mr_style_stl_id as style_id", "s.order_id", 'a.mr_supplier_sup_id as sup_id', "s.clr_id", "s.qty", 's.stock', "s.leftover_qty as leftover", "s.uom_id",
            //                 "o.unit_id", "o.mr_buyer_b_id", "o.order_code", "o.order_month", "o.order_year", "o.order_delivery_date as ex_factory_date",
            //                 "o.order_qty", "o.pcd", "a.art_name", 's.art_id', "a.composition", "a.construction", "i.item_name", "i.id as item_id",
            //                 DB::raw("CONCAT_WS('-', s.order_id, s.clr_id, a.id, i.id) as grp_key"),
            //                 's.roll_stage',
            //                 's.created_at')
            //         ->leftJoin('mr_order_entry as o', 'o.order_id', "s.order_id")
            //         ->leftJoin('mr_style as stl', 'stl.stl_id', 'o.mr_style_stl_id')
            //         ->leftJoin('mr_cat_item as i', 'i.id', 's.item_id')
            //         ->leftJoin('mr_article as a', 'a.id', 's.art_id')
            //         ->where("s.item_type", 1)
            //         ->where('s.unit_id', $request->unit);

            // if (isset($searchParams['order_code']) && !is_null($searchParams['order_code'])) {
            //     $s->where('o.order_code', 'LIKE', '%'.$searchParams['order_code'].'%');
            // }

            // $s = $s->orderBy('order_id')->get();
            // dd($s);

            // $maxDateStock = [];
            // $s->map(function ($grp, $key) use (&$maxDateStock) {
            //     $maxDateStock[$grp->id]['max_date'] = Carbon::parse($grp->created_at)->format('Y-m-d');
            //     $maxDateStock[$grp->id]['aging'] = Carbon::parse($maxDateStock[$grp->id]['max_date'])->diffInDays(Carbon::now());
            // });

            // $s = $s->keyBy("grp_key")
            //         ->map(function ($a) {
            //             $a->used = false;

            //             return $a;
            //         });

            $colors = material_color_by_id();

            $_data = [];

            // $data = $data->map(function($item) {

            //     $item->clr = $item->aw_clr_id;

            //     $item->grp_key = $item->gi_id . '-' . $item->order_id . '-' . $item->aw_clr_id . '-' . $item->art_id . '-' . $item->item_id;

            //     return $item;
            // });
            // ->groupBy('grp_key')->map(function($grpWise) use (&$_data) {
            //     $a = $grpWise->first();
            //     $a->total_yds = $grpWise->sum('act_yds');
            //     $a->total_bin_qty = $grpWise->sum('bin_qty');

            //     $_data[] = $a;
            // });

            // $serial = 1;
            // $data = collect($data)->map(function($item) use ($buyers, $units, &$s, &$serial, $colors, $supplier) {


            //     // // $item->stock_id = isset($s[$item->grp_key]) ? $s[$item->grp_key]->stock_id : -1;

            //     $item->sup_name = isset($supplier[$item->sup_id]) ? $supplier[$item->sup_id]->sup_name : '';

            //     $item->serial = $serial;
            //     $item->buyer = isset($buyers[$item->mr_buyer_b_id]) && isset($buyers[$item->mr_buyer_b_id]->b_shortname) ? $buyers[$item->mr_buyer_b_id]->b_shortname : '';
            //     $item->unit = isset($units[$item->unit_id]) && isset($units[$item->unit_id]['hr_unit_short_name']) ? $units[$item->unit_id]['hr_unit_short_name'] : '';
            //     // // $item->stock = isset($s[$item->order_id]) && isset($s[$item->order_id][$item->clr]) ? 'Yes' : 'N/A';

            //     // // $item->inventory_qty = isset($s[$item->grp_key]) ? (float)$s[$item->grp_key]->qty : 0;
            //     // // $item->stock_qty = 0;
            //     // // $item->incomplete_stock_qty = (float)$item->total_yds - $item->bin_qty;

            //     // // if ($item->incomplete_stock_qty < 0) {
            //     // //     $item->incomplete_stock_qty = 0;
            //     // // }

            //     $item->order_month = Carbon::create()->month($item->order_month)->format('F');
            //     $item->color = isset($colors[$item->aw_clr_id]) ? $colors[$item->aw_clr_id]->clr_name . (strlen($colors[$item->aw_clr_id]->clr_addt_name) > 0 ? ' ('. $colors[$item->aw_clr_id]->clr_addt_name . ')' : '') : 'N/A';

            //     $item->composition = isset($item->composition) ? htmlspecialchars($item->composition) : '';
            //     $item->construction = isset($item->construction) ? htmlspecialchars($item->construction) : '';
            //     // // $item->leftover = 0; // act as fallback
            //     // // $item->aging = '-';//isset($item->inspection_id) && isset($maxDate[$item->inspection_id]) ? $maxDate[$item->inspection_id]['aging'] : 0;
            //     // // $item->max_date = '-';//isset($item->inspection_id) && isset($maxDate[$item->inspection_id]) ? $maxDate[$item->inspection_id]['max_date'] : 0;

            //     $serial++;

            //     return $item;
            // })->filter();
            // dd($data);
            $data = [];
            $inv->map(function ($_data) use (&$data, $buyers, $units, $colors, $supplier) {
                $_data->sup_name = isset($supplier[$_data->sup_id]) ? $supplier[$_data->sup_id]->sup_name : '';
                $_data->buyer = isset($buyers[$_data->buyer_id]) && isset($buyers[$_data->buyer_id]->b_shortname) ? $buyers[$_data->buyer_id]->b_shortname : '';

                $data[] = $_data;
            });

            $data = collect($data);

            // dd($data);

            // $inv->map(function ($a) use (&$data, &$serial, $buyers, $units, $colors, $supplier) {
            //     if ($a->used == false) {
            //         $data[] = (object)[
            //             'serial' => $serial,
            //             // 'stock_id' => $a->id,
            //             'buyer' => isset($buyers[$a->mr_buyer_b_id]) && isset($buyers[$a->mr_buyer_b_id]->b_shortname) ? $buyers[$a->mr_buyer_b_id]->b_shortname : '',
            //             'unit' => isset($units[$a->unit_id]) && isset($units[$a->unit_id]['hr_unit_short_name']) ? $units[$a->unit_id]['hr_unit_short_name'] : '',
            //             'sup_id' => $a->sup_id??null,
            //             'sup_name' => isset($supplier[$a->sup_id]) ? $supplier[$a->sup_id]->sup_name : '',
            //             'order_code' => $a->order_code,
            //             'buyer_id' => $a->mr_buyer_b_id,
            //             'unit_id' => $a->unit_id,
            //             'style_id' => $a->style_id,
            //             'order_id' => $a->order_id,
            //             'order_year' => $a->order_year,
            //             'pcd' => $a->pcd,
            //             'ex_factory_date' => $a->ex_factory_date,
            //             'order_qty' => $a->order_qty,
            //             'stl_no' => $a->stl_no,
            //             'pi_no' => '-',
            //             'gate_code' => '-',
            //             'challan_no' => '-',
            //             'package' => '-',
            //             'stock' => 'Yes',
            //             // 'inventory_qty' => $a->qty,
            //             // 'stock_qty' => $a->stock??0,
            //             // 'incomplete_stock_qty' => 0,
            //             // 'leftover' => $a->leftover,
            //             'order_month' => Carbon::create()->month($a->order_month)->Format('F'),
            //             'color' => isset($colors[$a->clr_id]) ? $colors[$a->clr_id]->clr_name . (strlen($colors[$a->clr_id]->clr_addt_name) > 0 ? ' (' . $colors[$a->clr_id]->clr_addt_name . ')' : '') : 'N/A',
            //             'item_name' => $a->item_name,
            //             'item_id' => $a->item_id,
            //             'clr_id' => $a->clr_id,
            //             'art_id' => $a->art_id,
            //             'art_name' => $a->art_name,
            //             'composition' => htmlspecialchars($a->composition) ?? '',
            //             'construction' => htmlspecialchars($a->construction) ?? '',
            //             // 'aging' => isset($maxDateStock[$a->id]) ? $maxDateStock[$a->id]['aging'] : 0,
            //             // 'max_date' => isset($maxDateStock[$a->id]) ? $maxDateStock[$a->id]['max_date'] : 0
            //         ];

            //         $serial++;
            //     }
            // });
            $finalData = [];
            if (($request->has_leftover === 'true' && $request->has_incomplete === 'true' && $request->has_stock == 'true')) {
                $finalData = $data;
            } else {
                if ($request->has_incomplete === 'true') {
                    $inc = $data->where('roll_stage', StInventory::ROLL_STAGE_INPROCESS)->toArray();
                    if (count($inc) > 0) {
                        $finalData = count($finalData) > 0 ? array_merge($finalData, $inc) : $inc;
                    }
                }

                if ($request->has_inventory === 'true') {
                    $invst = $data->where('roll_stage', StInventory::ROLL_STAGE_INVENTORY)->toArray();
                    if (count($invst) > 0) {
                        $finalData = count($finalData) > 0 ? array_merge($finalData, $invst) : $invst;
                    }
                }
                if ($request->has_stock === 'true') {
                    $sto = $data->where('roll_stage', StInventory::ROLL_STAGE_STOCK)->toArray();
                    if (count($sto) > 0) {
                        $finalData = count($finalData) > 0 ? array_merge($finalData, $sto) : $sto;
                    }
                }

                if ($request->has_leftover === 'true') {
                    $lettov = $data->where('roll_state', StInventory::ROLL_STAGE_LEFTOVER)->toArray();
                    if (count($lettov) > 0) {
                        $finalData = count($finalData) > 0 ? array_merge($finalData, $lettov) : $lettov;
                    }
                }
            }

            if (gettype($finalData) == 'array') {
                $finalData = collect($finalData);
            }

            // dd($finalData);

            // $finalData = $finalData->filter(function ($_data) use ($searchParams) {
            //     // Convert values to lowercase once
            //     $sup_name = strtolower($_data->sup_name ?? '');
            //     $buyer = strtolower($_data->buyer ?? '');
            //     $color = strtolower($_data->color ?? '');
            //     $stl_no = strtolower($_data->stl_no ?? '');
            //     $art_name = strtolower($_data->art_name ?? '');
            //     $challan_no = strtolower($_data->challan_no ?? ''); // Added check for 'challan_no'
            //     $pi_no = strtolower($_data->pi_no ?? '');

            // //     // Convert search parameters to lowercase
            //     $searchMill = isset($searchParams['mill']) ? strtolower($searchParams['mill']) : '';
            //     $searchBuyer = isset($searchParams['buyer']) ? strtolower($searchParams['buyer']) : '';
            //     $searchColor = isset($searchParams['color']) ? strtolower($searchParams['color']) : '';
            //     $searchStyle = isset($searchParams['style']) ? strtolower($searchParams['style']) : '';
            //     $searchArticle = isset($searchParams['article']) ? strtolower($searchParams['article']) : '';
            //     $searchChallan = isset($searchParams['challan_no']) ? strtolower($searchParams['challan_no']) : '';
            //     $searchPi = isset($searchParams['pi']) ? strtolower($searchParams['pi']) : '';

            // return (empty($searchMill) || strpos($sup_name, $searchMill) !== false) &&
            //        (empty($searchBuyer) || strpos($buyer, $searchBuyer) !== false) &&
            //        (empty($searchColor) || strpos($color, $searchColor) !== false) &&
            //        (empty($searchStyle) || strpos($stl_no, $searchStyle) !== false) &&
            //        (empty($searchArticle) || strpos($art_name, $searchArticle) !== false) &&
            //        (empty($searchChallan) || strpos($challan_no, $searchChallan) !== false) &&
            //        (empty($searchParams['package']) || intval($_data->package ?? 0) === intval($searchParams['package'])) &&
            //        (empty($searchParams['odr_qty']) || intval($_data->order_qty ?? 0) === intval($searchParams['odr_qty'])) &&
            //        (empty($searchParams['ex_fty_date']) || ($_data->ex_factory_date ?? '') === $searchParams['ex_fty_date']) &&
            //        (empty($searchPi) || strpos($pi_no, $searchPi) !== false);
            // });

            // $data = collect($finalData)->keyBy('serial')->unique('serial');
            // dd($data);

            if ($request->has('action')) {
                $data = $data->filter()->values()->toArray();
                // dd($data);

                // array_push($data, (object)[
                //     'serial' => -1,
                //     'order_qty' => collect($data)->sum('order_qty'),
                //     'incomplete_stock_qty' => collect($data)->sum('incomplete_stock_qty'),
                //     'inventory_qty' => collect($data)->sum('inventory_qty'),
                //     'stock_qty' => collect($data)->sum('stock_qty'),
                //     'leftover' => collect($data)->sum('leftover'),
                // ]);

                return Excel::download(new OrderWiseRollInfo(
                    $data,
                    [
                        'title' => "Order Wise Roll Info",
                        'prev_request' => $request->all(),
                    ]
                ), "order-wise-roll-info.xlsx");
            }

            // // $total = (object)[
            // //     'serial' => -1,
            // //     'order_qty' => collect($data)->sum('order_qty'),
            // //     'incomplete_stock_qty' => collect($data)->sum('incomplete_stock_qty'),
            // //     'inventory_qty' => collect($data)->sum('inventory_qty'),
            // //     'stock_qty' => collect($data)->sum('stock_qty'),
            // //     'leftover' => collect($data)->sum('leftover'),
            // // ];

            // $page = $request->has('page') ? $request->page : 1;
            // $perPage = 14;
            // if ($request->has('per_page')) $perPage = $request->per_page;

            // $offset = max(0, ($page - 1) * $perPage);
            // $resultArray = array_slice($data->toArray(), $offset, $perPage);
            // $paginator = new LengthAwarePaginator($resultArray, count($data->toArray()), $perPage, $page);
            // $paginator->setPath(url()->current());
            // $paginator->appends(['per_page' => $perPage]);

            // $data = [
            //     'data' => extract_paginated_response($paginator->toArray()),
            //     'summary' => $total,
            //     'prev_request' => $request->all()
            // ];

            // return response()->json($data);
        }

        // } catch (Exception $e) {
        //     return response()->json(['type' => 'error', 'message' => $e->getMessage()], 400);
        // }
    }

    public function getReport_222(Request $request)
    {
        try {
            if (!$request->has('unit')) {
                throw new UserDisplayableException("Please mention Unit.");
            }

            if (!$request->has('category')) {
                throw new UserDisplayableException("Please mention type.");
            }

            if (!in_array($request->category, [1, 2])) {
                throw new UserDisplayableException("Category must be fabric or accessories");
            }
            if (($request->has_leftover === 'false' && $request->has_incomplete === 'false' && $request->has_stock == 'false' && $request->has_inventory === 'false')) {
                $this->getStocksReport($request);
            }

            // if ($request->has('action') && $request->action == 'order-wise-excel') {
            //     return $this->_getOrderWiseExcel($request);
            // }

            $searchParams = [];
            if ($request->has('search')) {
                $searchParams = !is_array($request->search) ? json_decode($request->search) : $request->search;
            }

            $buyers = buyer_by_id()->toArray();
            $units = unit_by_id();

            if ($searchParams instanceof \stdClass) {
                $searchParams = collect($searchParams)->toArray();
            }
            //
            // dd($searchParams);
            if (isset($searchParams['buyer']) && strlen($searchParams['buyer'])) {
                $searchParams['buyer'];
            }

            $supplier = supplier_by_id();

            if ($request->category == 1) {
                $now = Carbon::now()->format('Y-m-d');

                // DB::enableQueryLog();
                $data = DB::table("mbm_store_inventory.fabric_color_rolls as f")
                    ->whereNotNull('f.created_at')
                    ->whereIn('f.roll_type', [FabricColorRoll::FABRIC_REGULAR, FabricColorRoll::FABRIC_CLAIMED, FabricColorRoll::FABRIC_REPLACE])

                    // ->whereIn('f.roll_type', [1, 3])
                    ->select(
                        "gi.receive_date",
                        DB::raw("DATEDIFF(CURDATE(), gi.receive_date) AS aging"),
                        "f.unit_id as roll_unit_id",
                        "gi.package",
                        "f.gi_child_id",
                        'gi.mr_supplier_id as sup_id',
                        DB::raw("CASE WHEN f.act_yds > 0 THEN f.act_yds ELSE f.inv_yds END as act_yds"),
                        "gi.mr_buyer_b_id",
                        DB::raw("CASE WHEN gi.id = NULL THEN 'N/A' ELSE 'Yes' END as gate_in"),
                        "f.gi_id as gi_id",
                        "gi.gate_in_code",
                        "gi.challan_no",
                        "f.aw_clr_id",
                        "pi.id as pi_id",
                        "pi.pi_no",
                        DB::raw("CASE WHEN pid.id = NULL THEN 'N/A' ELSE 'Yes' END as pi"),
                        // DB::raw("COALESCE(f.order_id, f.gi_order_id) as order_id"),
                        DB::raw("
                                        CASE
                                            WHEN f.order_id IS NOT NULL THEN f.order_id
                                            ELSE gi_order_id
                                        END
                                        as order_id
                                "),
                        "f.id",
                        "a.id as art_id",
                        "a.art_name",
                        "a.composition",
                        "a.construction",
                        "i.id as item_id",
                        DB::raw("COALESCE(i.item_name, 'Shell') AS item_name"),
                        DB::raw("CONCAT_WS('-', CASE WHEN f.order_id IS NOT NULL THEN f.order_id ELSE f.gi_order_id END, CASE WHEN f.aw_clr_id > 0 THEN f.aw_clr_id ELSE 'n/a' END, a.id, f.unit_id) as grp_key"),
                        "s.stl_no",
                        "f.roll_no",
                        "inv.qty as bin_qty",
                        "f.created_at",
                        "f.roll_type"
                    )
                    ->join("mbm_store_inventory.gate_in as gi", "gi.id", "f.gi_id")
                    ->leftJoin('mbm_store_inventory.gate_in_details as gid', "gid.id", "f.gi_child_id")
                    ->leftJoin('mr_style as s', 's.stl_id', 'f.stl_id')
                    ->leftJoin('mr_cat_item as i', 'i.id', 'gid.mr_cat_item_id')
                    ->leftJoin('mr_article as a', 'a.id', 'f.art_id')
                    ->leftJoin('cm_pi_details as pid', "pid.id", "gid.cm_pi_details_id")
                    ->leftJoin('cm_pi_master as pi', "pi.id", "pid.pi_id")
                    ->leftJoin('mbm_store_inventory.st_inventory as inv', "inv.roll", "f.roll_no")
                    ->leftJoin('mr_buyer as b', 'b.b_id', 'gi.mr_buyer_b_id')
                    ->leftJoin('mr_supplier as sup', 'sup.sup_id', 'gi.mr_supplier_id');
                if ($request->unit == 2) {
                    $data->where('inv.qty', NULL);
                }

                //
                // ->where('f.order_id',16806)
                // ->whereNotNull('f.created_at')
                $data->where('f.unit_id', $request->unit);

                // if (isset($request->search) && isset(json_decode($request->search)->challan_no)) {
                //     $data = $data->where('gi.challan_no', 'LIKE', '%'.json_decode($request->search)->challan_no.'%');
                // }

                if (isset($request->search)) {
                    $search = is_array($request->search) ? json_encode($request->search) : $request->search;

                    if (isset(json_decode($search)->challan_no)) {
                        $data = $data->where('gi.challan_no', 'LIKE', '%' . json_decode($search)->challan_no . '%');
                    }
                }


                // ->where('f.gi_id', 6740);
                // ->whereIn('f.roll_type', [FabricColorRoll::FABRIC_REGULAR, FabricColorRoll::FABRIC_REPLACE]);
                // $data = $data->where('f.order_id', 14537)
                //     ->whereIn('f.aw_clr_id', [7488, 7489])
                //     ->where('f.art_id', 5662);

                $data = $data
                    // ->groupBy('grp_key')
                    ->get();
                $orderId =  collect($data)->pluck('order_id')->unique();

                // dd($data);



                // dd(DB::getQueryLog(), $data);

                // dd($data->pluck('aging'));

                $orders = $this->_pluckNGetOrderInfo($data);

                $data = $data->map(function ($_data) use ($orders) {
                    $key = $_data->order_id;

                    $_data->order_code = !is_null($key) && isset($orders[$key]) ? $orders[$key]->order_code : null;
                    $_data->unit_id = !is_null($key) && isset($orders[$key]) ? $orders[$key]->unit_id : null;
                    $_data->order_month = !is_null($key) && isset($orders[$key]) ? $orders[$key]->order_month : null;
                    $_data->order_year = !is_null($key) && isset($orders[$key]) ? $orders[$key]->order_year : null;
                    $_data->ex_factory_date = !is_null($key) && isset($orders[$key]) ? Carbon::parse($orders[$key]->ex_factory_date)->format('F j, Y') : null;
                    $_data->order_qty = !is_null($key) && isset($orders[$key]) ? $orders[$key]->order_qty : null;
                    $_data->pcd = !is_null($key) && isset($orders[$key]) ? Carbon::parse($orders[$key]->pcd)->format('F j, Y') : null;
                    $_data->stl_no = !is_null($key) && isset($orders[$key]) ? $orders[$key]->stl_no : $_data->stl_no;
                    $_data->receive_date = Carbon::parse($_data->receive_date)->format('F j, Y');

                    // dd($_data->aging);
                    return $_data;
                });

                if (isset($searchParams['order_code']) && !is_null($searchParams['order_code']) && strlen($searchParams['order_code']) > 0) {
                    $data = $data->filter(function ($_data) use ($searchParams) {
                        return !is_null($_data->order_code) && Str::contains($_data->order_code, $searchParams['order_code']);
                    });
                }
                // dd($data);

                $maxDate = [];
                // $data->groupBy('gi_id')->map(function ($grp, $key) use (&$maxDate) {
                //     $maxDate[$key]['max_date'] = Carbon::parse($grp->max('created_at'))->format('Y-m-d');
                //     $maxDate[$key]['aging'] = Carbon::parse($maxDate[$key]['max_date'])->diffInDays(Carbon::now());
                // });

                DB::enableQueryLog();

                $s = DB::table("mbm_store_inventory.st_stocks as s")
                    ->select(
                        "s.id",
                        "s.id as stock_id",
                        "stl.stl_no",
                        "o.mr_style_stl_id as style_id",
                        "s.order_id",
                        'a.mr_supplier_sup_id as sup_id',
                        "s.clr_id",
                        "s.qty",
                        's.stock',
                        "s.leftover_qty as leftover",
                        "s.uom_id",
                        "o.unit_id",
                        "o.prod_unit",
                        "o.mr_buyer_b_id",
                        "o.order_code",
                        "o.order_month",
                        "o.order_year",
                        "o.order_delivery_date as ex_factory_date",
                        "o.order_qty",
                        "o.pcd",
                        "a.art_name",
                        's.art_id',
                        "s.booking_qty",
                        "a.composition",
                        "a.construction",
                        "i.item_name",
                        "i.id as item_id",
                        DB::raw("CONCAT_WS('-', s.order_id, s.clr_id, a.id, s.unit_id) as grp_key"),
                        's.receive_qty as receive',
                        DB::raw('s.issued_qty + s.issued_stock as issue'),
                        's.created_at'
                    )
                    ->leftJoin('mr_order_entry as o', 'o.order_id', "s.order_id")
                    ->leftJoin('mr_style as stl', 'stl.stl_id', 'o.mr_style_stl_id')
                    ->leftJoin('mr_cat_item as i', 'i.id', 's.item_id')
                    ->leftJoin('mr_article as a', 'a.id', 's.art_id')
                    ->where("s.item_type", StStocks::ITEM_TYPE_FABRIC)
                    ->whereIn('s.order_id', $orderId)
                    ->where('s.unit_id', $request->unit);

                // $s = $s->where('s.order_id', 13236)
                //     ->where('s.clr_id', 4070)
                //     ->where('s.art_id', 4278);

                if (isset($searchParams['order_code']) && !is_null($searchParams['order_code'])) {
                    $s->where('o.order_code', 'LIKE', '%' . $searchParams['order_code'] . '%');
                }

                $s = $s->get()->keyBy('grp_key');

                $rejectedRolls = DB::table('mbm_store_inventory.st_inventory as si')->select(DB::raw("CONCAT_WS('-', si.order_id, si.clr_id, si.art_id) AS grp_key"))->where('si.roll_stage', 4)->groupBy('grp_key')->get()->keyBy('grp_key');

                // dd($rejectedRolls);

                $query = DB::table('mbm_store_inventory.st_inventory as si')
                    ->join('mbm_store_inventory.gate_in as gi', 'si.gate_in_id', '=', 'gi.id')
                    ->selectRaw("
                                CONCAT_WS('-', si.order_id, si.clr_id, si.art_id, si.unit_id) AS grp_key,
                                DATEDIFF(CURDATE(), MIN(gi.receive_date)) AS aging,
                                MIN(gi.receive_date) AS receive_date
                            ")
                    ->where('si.inspection_type', 'Fabric')
                    ->where('si.unit_id', $request->unit)
                    // ->where('si.order_id', 13236)
                    // ->where('si.clr_id', 4070)
                    // ->where('si.art_id', 4278)
                    ->groupByRaw("
                                CONCAT_WS('-', si.order_id, si.clr_id, si.art_id)
                            ");
                // $item->grp_key = $item->order_id . '-' . $item->aw_clr_id . '-' . $item->art_id. '-' . $item->unit_id;
                $minRcvDateOfStockItems = $query->get()->keyBy('grp_key');
                // dd($minRcvDateOfStockItems);

                $challanNPackages = DB::table('mbm_store_inventory.st_inventory as si')
                    ->join('mbm_store_inventory.gate_in as gi', 'si.gate_in_id', '=', 'gi.id')
                    ->selectRaw("
                                CONCAT_WS('-', si.order_id, si.clr_id, si.art_id) as grp_key,
                                GROUP_CONCAT(DISTINCT gi.challan_no ORDER BY gi.challan_no SEPARATOR ', ') as challan_no,
                                GROUP_CONCAT(DISTINCT gi.package ORDER BY gi.package SEPARATOR ', ') as packages
                            ")
                    ->where('si.inspection_type', 'Fabric')
                    ->where('si.unit_id', $request->unit)
                    // ->where('si.order_id', 13236)
                    // ->where('si.clr_id', 4070)
                    // ->where('si.art_id', 4278)
                    ->groupByRaw("CONCAT_WS('-', si.order_id, si.clr_id, si.art_id)")
                    ->get()->keyBy('grp_key');
                // dd($minRcvDateOfStockItems, $challanNPackages);

                // dd(DB::getQueryLog(), $minRcvDateOfStockItems);

                $maxDateStock = [];
                $s->map(function ($grp, $key) use (&$maxDateStock, $minRcvDateOfStockItems, $challanNPackages) {
                    $grp->receive_date = isset($minRcvDateOfStockItems[$key]) ? Carbon::parse($minRcvDateOfStockItems[$key]->receive_date)->format('F j, Y') : null;
                    $grp->aging = isset($minRcvDateOfStockItems[$key]) ? $minRcvDateOfStockItems[$key]->aging : '-';
                    $grp->used = false;
                    $grp->challan_no = isset($challanNPackages[$key]) ? $challanNPackages[$key]->challan_no : '-';
                    $grp->package = isset($challanNPackages[$key]) ? $challanNPackages[$key]->packages : '-';

                    $maxDateStock[$grp->id]['max_date'] = Carbon::parse($grp->created_at)->format('Y-m-d');
                    $maxDateStock[$grp->id]['aging'] = Carbon::parse($maxDateStock[$grp->id]['max_date'])->diffInDays(Carbon::now());

                    return $grp;
                });

                // $s = $s->keyBy("grp_key")
                //         ->map(function ($a) {
                //             $a->used = false;

                //             return $a;
                //         });

                $colors = material_color_by_id();

                $_data = [];




                $data = $data->map(function ($item) {

                    $item->clr = $item->aw_clr_id;
                    // DB::raw("CONCAT_WS('-', CASE WHEN f.order_id IS NOT NULL THEN f.order_id ELSE f.gi_order_id END, CASE WHEN f.aw_clr_id > 0 THEN f.aw_clr_id ELSE 'n/a' END, f.unit_id) as ocu_key"),

                    // $item->grp_key = $item->gi_id . '-' . $item->order_id . '-' . $item->aw_clr_id . '-' . $item->art_id . '-' . $item->item_id;
                    $item->grp_key = $item->order_id . '-' . $item->aw_clr_id . '-' . $item->art_id . '-' . $item->unit_id;

                    return $item;
                })
                    ->groupBy('grp_key')
                    ->map(function ($grpWise) use (&$_data) {
                        $a = $grpWise->first();
                        $a->total_yds = $grpWise->filter(function ($item) {
                            return in_array($item->roll_type, [FabricColorRoll::FABRIC_REGULAR, FabricColorRoll::FABRIC_REPLACE]);
                        })->sum('act_yds');
                        $a->total_claimed_yds = $grpWise->filter(function ($item) {
                            return (int)$item->roll_type == FabricColorRoll::FABRIC_CLAIMED;
                        })->sum('act_yds');
                        $a->total_claimed_rolls = $grpWise->filter(function ($item) {
                            return (int)$item->roll_type == FabricColorRoll::FABRIC_CLAIMED;
                        })->count();
                        $a->receive = $a->total_yds;
                        $a->issue = 0;
                        $a->total_bin_qty = $grpWise->sum('bin_qty');
                        // $a->totalRollQty = $grpWise->count();
                        // dd($a);
                        $_data[] = $a;
                    });


                // dd($_data);
                // dd($s);

                $serial = 1;
                $data = collect($_data)->map(function ($item) use ($buyers, $units, &$s, &$serial, $colors, $maxDate, $supplier, $rejectedRolls) {
                    if (isset($s[$item->grp_key])) {
                        $s[$item->grp_key]->used = true;

                        if ($s[$item->grp_key]->uom_id == 3) { // Meter
                            // converting to yard
                            $s[$item->grp_key]->qty = $s[$item->grp_key]->qty * 1.094;
                        }
                    }

                    $item->stock_id = isset($s[$item->grp_key]) ? $s[$item->grp_key]->stock_id : -1;

                    $item->sup_name = isset($supplier[$item->sup_id]) ? $supplier[$item->sup_id]->sup_name : '';

                    $item->serial = $serial;
                    $item->buyer = isset($buyers[$item->mr_buyer_b_id]) && isset($buyers[$item->mr_buyer_b_id]->b_shortname) ? $buyers[$item->mr_buyer_b_id]->b_shortname : '';
                    $item->unit = isset($units[$item->unit_id]) && isset($units[$item->unit_id]['hr_unit_short_name']) ? $units[$item->unit_id]['hr_unit_short_name'] : '';
                    $item->stock = isset($s[$item->order_id]) && isset($s[$item->order_id][$item->clr]) ? 'Yes' : 'N/A';

                    $item->inventory_qty = isset($s[$item->grp_key]) ? (float)$s[$item->grp_key]->qty : 0;
                    $item->booking_qty = isset($s[$item->grp_key]) ? (float)$s[$item->grp_key]->booking_qty : 0;
                    $item->stock_qty = 0;
                    $item->incomplete_stock_qty = (float)$item->total_yds - $item->bin_qty;

                    if ($item->incomplete_stock_qty < 0) {
                        $item->incomplete_stock_qty = 0;
                    }
                    // $item->receive = 0;
                    // $item->issue = 0;

                    $item->order_month = Carbon::create()->month($item->order_month)->format('F');
                    $item->color = isset($colors[$item->aw_clr_id]) ? $colors[$item->aw_clr_id]->clr_name . (strlen($colors[$item->aw_clr_id]->clr_addt_name) > 0 ? ' (' . $colors[$item->aw_clr_id]->clr_addt_name . ')' : '') : 'N/A';

                    $item->composition = isset($item->composition) ? htmlspecialchars($item->composition) : '';
                    $item->construction = isset($item->construction) ? htmlspecialchars($item->construction) : '';
                    $item->leftover = 0; // act as fallback
                    // $item->aging = '-';//isset($item->inspection_id) && isset($maxDate[$item->inspection_id]) ? $maxDate[$item->inspection_id]['aging'] : 0;
                    $item->max_date = '-'; //isset($item->inspection_id) && isset($maxDate[$item->inspection_id]) ? $maxDate[$item->inspection_id]['max_date'] : 0;
                    $item->has_rejected = isset($rejectedRolls[$item->grp_key]);
                    // dd($item);

                    $serial++;

                    return $item;
                })->filter()->keyBy('grp_key');
                // dump($data);



                // dump($data);
                $s->map(function ($a) use (&$data, &$serial, $buyers, $units, $colors, $maxDateStock, $supplier, $rejectedRolls) {
                    // if ($a->grp_key == '7317-2632-2918') {
                    // dump($a->grp_key, $a);
                    // }
                    // if ($a->used == false) {
                    if (isset($data[$a->grp_key])) {
                        $data[$a->grp_key]->inventory_qty = $a->qty;
                        $data[$a->grp_key]->stock_qty = $a->stock ?? 0;
                        $data[$a->grp_key]->leftover = $a->leftover ?? 0;
                        // $data[$a->grp_key]->receive = $a->receive;
                        $data[$a->grp_key]->issue = $a->issue;
                        $data[$a->grp_key]->has_rejected = isset($rejectedRolls[$a->grp_key]);
                    } else {
                        $data[$a->grp_key] = (object)[
                            'serial' => $serial,
                            'stock_id' => $a->id,
                            'buyer' => isset($buyers[$a->mr_buyer_b_id]) && isset($buyers[$a->mr_buyer_b_id]->b_shortname) ? $buyers[$a->mr_buyer_b_id]->b_shortname : '',
                            'unit' => isset($units[$a->unit_id]) && isset($units[$a->unit_id]['hr_unit_short_name']) ? $units[$a->unit_id]['hr_unit_short_name'] : '',
                            'sup_id' => $a->sup_id ?? null,
                            'sup_name' => isset($supplier[$a->sup_id]) ? $supplier[$a->sup_id]->sup_name : '',
                            'order_code' => $a->order_code,
                            'buyer_id' => $a->mr_buyer_b_id,
                            'unit_id' => $a->unit_id,
                            'style_id' => $a->style_id,
                            'order_id' => $a->order_id,
                            'order_year' => $a->order_year,
                            'pcd' => Carbon::parse($a->pcd)->format('F j, Y'),
                            'ex_factory_date' => Carbon::parse($a->ex_factory_date)->format('F j, Y'),
                            'order_qty' => $a->order_qty,
                            'stl_no' => $a->stl_no,
                            'pi_no' => '-',
                            'gate_code' => '-',
                            // 'challan_no' => '-',
                            // 'package' => '-',
                            'stock' => 'Yes',
                            'inventory_qty' => $a->qty,
                            'stock_qty' => $a->stock ?? 0,
                            'incomplete_stock_qty' => 0,
                            'booking_qty' => $a->booking_qty ?? 0,
                            'leftover' => $a->leftover,
                            'receive' => $a->receive,
                            'issue' => $a->issue,
                            'order_month' => Carbon::create()->month($a->order_month)->Format('F'),
                            'color' => isset($colors[$a->clr_id]) ? $colors[$a->clr_id]->clr_name . (strlen($colors[$a->clr_id]->clr_addt_name) > 0 ? ' (' . $colors[$a->clr_id]->clr_addt_name . ')' : '') : 'N/A',
                            'item_name' => $a->item_name,
                            'item_id' => $a->item_id,
                            'clr_id' => $a->clr_id,
                            'art_id' => $a->art_id,
                            'art_name' => $a->art_name,
                            'composition' => htmlspecialchars($a->composition) ?? '',
                            'construction' => htmlspecialchars($a->construction) ?? '',
                            'challan_no' => $a->challan_no,
                            'package' => $a->package,
                            'receive_date' => !is_null($a->receive_date) ? Carbon::parse($a->receive_date)->format('F j, Y') : null,
                            'aging' => $a->aging,
                            // 'aging' => isset($maxDateStock[$a->id]) ? $maxDateStock[$a->id]['aging'] : 0,
                            'max_date' => isset($maxDateStock[$a->id]) ? $maxDateStock[$a->id]['max_date'] : 0,
                            'has_rejected' => isset($rejectedRolls[$a->grp_key])
                        ];

                        $serial++;
                    }
                    // dd($a);
                    // }
                });
                // dd($data);
                $finalData = [];


                if (($request->has_leftover === 'true' && $request->has_incomplete === 'true' && $request->has_stock == 'true')) {
                    $finalData = $data;
                } else {
                    if ($request->has_incomplete === 'true') {
                        $inc = $data->where('incomplete_stock_qty', '>', 0)->toArray();
                        if (count($inc) > 0) {
                            $finalData = count($finalData) > 0 ? array_merge($finalData, $inc) : $inc;
                        }
                    }

                    if ($request->has_inventory === 'true') {
                        $invst = $data->where('inventory_qty', '>', 0)->toArray();
                        if (count($invst) > 0) {
                            $finalData = count($finalData) > 0 ? array_merge($finalData, $invst) : $invst;
                        }
                    }
                    if ($request->has_stock === 'true') {
                        $sto = $data->where('stock_qty', '>', 0)->toArray();
                        if (count($sto) > 0) {
                            $finalData = count($finalData) > 0 ? array_merge($finalData, $sto) : $sto;
                        }
                    }

                    if ($request->has_leftover === 'true') {
                        $lettov = $data->where('leftover', '>', 0)->toArray();
                        if (count($lettov) > 0) {
                            $finalData = count($finalData) > 0 ? array_merge($finalData, $lettov) : $lettov;
                        }
                    }
                }
                // dd($finalData);

                if (gettype($finalData) == 'array') {
                    $finalData = collect($finalData);
                }


                // dd($request->all(), $finalData->map(function ($_o) {
                //     return [
                //         'order_code' => $_o->order_code,
                //         'color' => $_o->color,
                //         'art_name' => $_o->art_name,
                //     ];
                // }));

                $finalData = $finalData->filter(function ($_data) use ($searchParams) {
                    // Convert values to lowercase once
                    $sup_name = strtolower($_data->sup_name ?? '');
                    $buyer = strtolower($_data->buyer ?? '');
                    $color = strtolower($_data->color ?? '');
                    $stl_no = strtolower($_data->stl_no ?? '');
                    $art_name = strtolower($_data->art_name ?? '');
                    $challan_no = strtolower($_data->challan_no ?? ''); // Added check for 'challan_no'
                    $pi_no = strtolower($_data->pi_no ?? '');

                    // Convert search parameters to lowercase
                    $searchMill = isset($searchParams['mill']) ? strtolower($searchParams['mill']) : '';
                    $searchBuyer = isset($searchParams['buyer']) ? strtolower($searchParams['buyer']) : '';
                    $searchColor = isset($searchParams['color']) ? strtolower($searchParams['color']) : '';
                    $searchStyle = isset($searchParams['style']) ? strtolower($searchParams['style']) : '';
                    $searchArticle = isset($searchParams['article']) ? strtolower($searchParams['article']) : '';
                    $searchChallan = isset($searchParams['challan_no']) ? strtolower($searchParams['challan_no']) : '';
                    $searchPi = isset($searchParams['pi']) ? strtolower($searchParams['pi']) : '';

                    return (empty($searchMill) || strpos($sup_name, $searchMill) !== false) &&
                        (empty($searchBuyer) || strpos($buyer, $searchBuyer) !== false) &&
                        (empty($searchColor) || strpos($color, $searchColor) !== false) &&
                        (empty($searchStyle) || strpos($stl_no, $searchStyle) !== false) &&
                        (empty($searchArticle) || strpos($art_name, $searchArticle) !== false) &&
                        (empty($searchChallan) || strpos($challan_no, $searchChallan) !== false) &&
                        (empty($searchParams['package']) || intval($_data->package ?? 0) === intval($searchParams['package'])) &&
                        (empty($searchParams['odr_qty']) || intval($_data->order_qty ?? 0) === intval($searchParams['odr_qty'])) &&
                        (empty($searchParams['ex_fty_date']) || ($_data->ex_factory_date ?? '') === $searchParams['ex_fty_date']) &&
                        (empty($searchPi) || strpos($pi_no, $searchPi) !== false);
                });

                $data = collect($finalData)->keyBy('serial')->unique('serial');

                // dd(collect($finalData), $data);

                if ($request->has('action')) {
                    $orders = null_clean_array($data->pluck('order_id')->unique()->values()->toArray());

                    $preCostUnitPrice = DB::table("mr_order_bom_costing_booking")
                        ->select('order_id', 'mr_cat_item_id', 'precost_unit_price')
                        ->whereIn("order_id", $orders)
                        ->whereIn('mr_cat_item_id', [227, 23])
                        ->get()
                        ->groupBy('order_id')
                        ->map(function ($items) {
                            return $items->first()->precost_unit_price;
                            // keyBy('mr_cat_item_id')->map(function ($item) {
                            //     return [
                            //         'precost_unit_price' => $item->precost_unit_price,
                            //     ];
                            // });
                        });
                    // dd($preCostUnitPrice);
                    $data = $data->map(function ($_data) use ($preCostUnitPrice, $rejectedRolls) {
                        // dd($_data);
                        $_data->precost_unit_price = 0;
                        if (isset($preCostUnitPrice[$_data->order_id])) {
                            $_data->precost_unit_price = $preCostUnitPrice[$_data->order_id];
                            // if (is_null($_data->item_id)) {
                            //     // dd(collect($preCostUnitPrice[$_data->order_id])->first());
                            //     $_data->precost_unit_price = isset(collect($preCostUnitPrice[$_data->order_id])->first()->precost_unit_price) ? collect($preCostUnitPrice[$_data->order_id])->first()->precost_unit_price : 0;
                            // } else {
                            //     $_data->precost_unit_price = isset($preCostUnitPrice[$_data->order_id][$_data->item_id]) && isset($preCostUnitPrice[$_data->order_id][$_data->item_id]->precost_unit_price) ? $preCostUnitPrice[$_data->order_id][$_data->item_id]->precost_unit_price : 0;
                            // }
                        }
                        // $_data->has_rejected = isset($rejectedRolls[$_data->grp_key]);

                        return $_data;
                    })->toArray();


                    array_push($data, (object)[
                        'serial' => -1,
                        'order_qty' => collect($data)->sum('order_qty'),
                        'incomplete_stock_qty' => collect($data)->sum('incomplete_stock_qty'),
                        'inventory_qty' => collect($data)->sum('inventory_qty'),
                        'stock_qty' => collect($data)->sum('stock_qty'),
                        'leftover' => collect($data)->sum('leftover'),
                        'receive' => collect($data)->sum('receive'),
                        'issue' => collect($data)->sum('issue'),
                        'claimed_yds' => collect($data)->sum('total_claimed_yds'),
                        'claimed_roll_count' => collect($data)->sum('total_claimed_rolls'),
                    ]);

                    return Excel::download(new GateInToInventory(
                        $data,
                        [
                            'title' => "Gate In To Inventory Report",
                            'prev_request' => $request->all(),
                        ]
                    ), "gate-in-to-inventory.xlsx");
                }

                $total = (object)[
                    'serial' => -1,
                    'order_qty' => collect($data)->sum('order_qty'),
                    'incomplete_stock_qty' => collect($data)->sum('incomplete_stock_qty'),
                    'inventory_qty' => collect($data)->sum('inventory_qty'),
                    'stock_qty' => collect($data)->sum('stock_qty'),
                    'leftover' => collect($data)->sum('leftover'),
                    'receive' => collect($data)->sum('receive'),
                    'issue' => collect($data)->sum('issue'),
                    'booking_qty' => collect($data)->sum('booking_qty'),
                    'claimed_yds' => collect($data)->sum('total_claimed_yds'),
                    'claimed_roll_count' => collect($data)->sum('total_claimed_rolls'),
                ];

                $page = $request->has('page') ? $request->page : 1;
                $perPage = 200;
                if ($request->has('per_page')) $perPage = $request->per_page;

                $offset = max(0, ($page - 1) * $perPage);
                // return $data->toArray();
                $resultArray = array_slice($data->toArray(), $offset, $perPage);
                $paginator = new LengthAwarePaginator($resultArray, count($data->toArray()), $perPage, $page);
                $paginator->setPath(url()->current());
                $paginator->appends(['per_page' => $perPage]);

                $data = [
                    'data' => extract_paginated_response($paginator->toArray()),
                    'summary' => $total,
                    'prev_request' => $request->all()
                ];

                return response()->json($data);
            }

            if ($request->category == 2) {
                $x = time();

                $styles = style_by_id();
                $orders = order_by_id();
                $pos = po_by_id();
                $articles = article_by_id();
                $items = item_by_id();
                $pis = pi_by_id();
                $tapes = tape_color_by_id();
                $shades = thread_shade_by_id();
                $texs = thread_tex_by_id();
                $sizes = size_by_id();
                $buyers = buyer_by_id();
                $suppliers = supplier_by_id();
                $units = unit_by_id();
                $colors = material_color_by_id();
                $uoms = uom_by_id();
                $brand =  thread_brand_by_id();
                DB::enableQueryLog();

                // $aid = DB::table('mbm_store_inventory.st_accessories_details as sad')
                //         ->Join('mbm_store_inventory.st_inventory as sti', "sti.item_inspection_id", "sad.st_acc_inspection_sum_id")
                //         // ->leftJoin('mbm_store_inventory.gate_in as gi', "gi.id", "sad.gate_in_id")
                //         // ->leftJoin('mr_order_entry as o', 'o.order_id', "sad.order_id")
                //     //     ->select('sad.*','sti.qty','sti.stock_qty','sti.remaining_qty','sti.uom_id','sti.buyer_id','o.order_code','o.order_qty',
                //     //         DB::raw("DATE_FORMAT(gi.receive_date, '%d %M, %Y') as receive_date"),
                //     //         DB::raw("CONCAT_WS('-', 'po:', sad.po_id,'i:', sad.mr_cat_item_id, 'o:', sad.order_id, 'a:', sad.art_id, 'sz:', sad.size_id, 'szl:', sad.size_length, 'tp:', sad.tape_id, 's:', sad.shade_id, 'tx:', sad.tex_id, 'tb:', sti.thread_brand) as grp_key"),
                //     //     )
                //     //   ->where('sad.unit_id', $request->unit)
                //     //   ->where('sti.inspection_type', 'Accessories')
                //       ->get();
                //     //   ->keyBy('grp_key');

                $aid = DB::table('mbm_store_inventory.st_accessories_details as sad')
                    // ->Join('mbm_store_inventory.st_inventory as sti', "sti.item_inspection_id", "sad.st_acc_inspection_sum_id")
                    ->leftJoin('mbm_store_inventory.gate_in as gi', "gi.id", "sad.gate_in_id")
                    ->leftJoin('mr_order_entry as o', 'o.order_id', "sad.order_id")
                    ->select(
                        'sad.*',
                        'o.order_code',
                        'o.order_qty',
                        'o.mr_buyer_b_id as buyer_id',
                        'sad.pi_uom_id as uom_id',
                        DB::raw("DATE_FORMAT(gi.receive_date, '%d %M, %Y') as receive_date"),
                        DB::raw("CONCAT_WS('-', 'po:', sad.po_id,'i:', sad.mr_cat_item_id, 'o:', sad.order_id, 'a:', sad.art_id, 'sz:', sad.size_id, 'szl:', sad.size_length, 'tp:', sad.tape_id, 's:', sad.shade_id, 'tx:', sad.tex_id, 'tb:', sad.brand) as grp_key"),
                    )
                    ->where('sad.unit_id', $request->unit)
                    //   ->where('sti.inspection_type', 'Accessories')
                    ->get()->keyBy('grp_key');
                $aidKey = collect($aid)->pluck('grp_key')->toArray();

                $stks = DB::table("mbm_store_inventory.st_stocks as st")
                    ->select(
                        DB::raw("CONCAT_WS('-', 'po:', st.po_id,'i:', st.item_id, 'o:', st.order_id, 'a:', st.art_id, 'sz:', st.size_id, 'szl:', st.size_length, 'tp:', st.tape_id, 's:', st.shade_id, 'tx:', st.tex_id, 'tb:', st.thread_brand) as grp_key"),
                        'st.id as stock_id',
                        'st.order_id',
                        'st.item_id',
                        'st.clr_id',
                        'st.uom_id',
                        'st.size_length',
                        'st.art_id',
                        'st.shade_id',
                        'st.tex_id',
                        'st.tape_id',
                        'st.size_id',
                        "st.qty",
                        "st.booking_qty",
                        'st.stock',
                        "st.id",
                        "st.leftover_qty as leftover"
                    )
                    ->where('st.unit_id', $request->unit)
                    ->where('st.item_type', 2)
                    //   ->where('id',8850)
                    ->get()->keyBy('grp_key');


                $stkKey = collect($stks)->pluck('grp_key')->toArray();
                $allGrpKey = collect(array_merge($stkKey, $aidKey))->unique()->values()->all();



                //   stock_id

                $issue = DB::table('mbm_store_inventory.st_issue_details as id')
                    ->leftJoin('mbm_store_inventory.st_stocks as st', "st.id", "id.stock_id")
                    ->select(
                        'id.id',
                        DB::raw("sum(id.qty) as issue_qty"),
                        DB::raw("CONCAT_WS('-', 'po:', st.po_id,'i:', st.item_id, 'o:', st.order_id, 'a:', st.art_id, 'sz:', st.size_id, 'szl:', st.size_length, 'tp:', st.tape_id, 's:', st.shade_id, 'tx:', st.tex_id, 'tb:', st.thread_brand) as grp_key"),
                    )
                    ->where('st.unit_id', $request->unit)
                    ->groupBy('grp_key')
                    ->get()
                    ->keyBy('grp_key');

                $serial = 1;

                //   $data = [];
                // dd(collect($stks)->where('order_id',5387)->first());

                // allGrpKey
                $data = collect($aid)->map(function ($d) use (&$serial, $issue, $aid, $stks, $styles, $articles, $pis, $items, $orders, $tapes, $shades, $texs, $pos, $sizes, $buyers, $suppliers, $units, $colors, $uoms, $brand) {
                    $d->serial = $serial;
                    $clr_name = '';
                    if ($d->clr_id != null && $d->clr_id != '') {
                        $clr = $colors[$d->clr_id]->clr_name ?? '';
                        $clrAdd = $colors[$d->clr_id]->clr_addt_name ?? '';
                        $clr_name = '#<b>Color:</b>' . $clr . ' | ' . $clrAdd;
                    }
                    $d->clr_name_id = $colors[$d->clr_id]->clr_name ?? '';
                    $d->clr_name = $clr_name;
                    $size_name = '';
                    if ($d->size_id != null && $d->size_id != '' && !empty($sizes[$d->size_id])) {
                        $size_name = $d->size_id != null ? ', #<b>Size:</b>' . $sizes[$d->size_id]->mr_product_pallete_name : '';
                        $d->size_name_id = $sizes[$d->size_id]->mr_product_pallete_name ?? '';
                    }
                    $d->size_name = $size_name;
                    $d->size_name_id = $sizes[$d->size_id]->mr_product_pallete_name ?? '';
                    // $d->size_name = $d->size_id !=null?', #<b>Size:</b>'.$sizes[$d->size_id]->mr_product_pallete_name:'';
                    // $d->size_name_id = $sizes[$d->size_id]->mr_product_pallete_name ?? '';

                    $d->tape_name = $d->tape_id != null ? ', #<b>Tape:</b>' . $tapes[$d->tape_id]->tape_color : '';
                    $d->tape_name_id = $d->tape_id != null ? $tapes[$d->tape_id]->tape_color : '';

                    $d->size_length_size = $d->size_length;
                    $d->size_length = $d->size_length != null ? ', #<b>Length:</b>' . $d->size_length : '';

                    $d->shade_name = $d->shade_id != null ? ', #<b>Shade:</b>' . $shades[$d->shade_id]->shade_name : '';
                    $d->shade_name_id = $d->shade_id != null ? $shades[$d->shade_id]->shade_name : '';

                    $d->tex_name = $d->tex_id != null ? ', #<b>Tex:</b>' . $texs[$d->tex_id]->tex_name : '';
                    $d->tex_name_id = $d->tex_id != null ? $texs[$d->tex_id]->tex_name : '';

                    $d->thread_brand = $d->brand != null ? ', #<b>Thread Brand:</b>' . $brand[$d->brand]->name : '';
                    $d->thread_brand_id = $d->brand != null ? $brand[$d->brand]->name : '';

                    $d->description = $d->clr_name . $d->size_name . $d->tape_name . $d->size_length . $d->shade_name . $d->tex_name . $d->thread_brand;
                    $d->description = str_replace("#", "", $d->description);
                    $d->description = explode(",", $d->description);


                    $d->buyer = isset($buyers[$d->buyer_id]) ? $buyers[$d->buyer_id]->b_shortname : 'n/a';
                    $d->stl_no = isset($styles[$d->stl_id]) ? $styles[$d->stl_id]['stl_no'] : 'n/a';
                    $d->art_name = isset($articles[$d->art_id]) ? $articles[$d->art_id]['art_name'] : 'n/a';
                    $d->item_name = isset($items[$d->mr_cat_item_id]) ? $items[$d->mr_cat_item_id]->item_name : 'n/a';
                    $d->unit = isset($units[$d->unit_id]) ? $units[$d->unit_id]['hr_unit_short_name'] : 'n/a';
                    $d->tape = !is_null($d->tape_id) && strlen($d->tape_id) && isset($tapes[$d->tape_id]) ? $tapes[$d->tape_id]->tape_color : 'n/a';

                    $d->shade = !is_null($d->shade_id) && strlen($d->shade_id) && isset($shades[$d->shade_id]) ? $shades[$d->shade_id]->shade_name : 'n/a';
                    $d->tex = !is_null($d->tex_id) && strlen($d->tex_id) && isset($texs[$d->tex_id]) ? $texs[$d->tex_id]->tex_name : 'n/a';
                    $d->size_name = is_null($d->size_length) && !is_null($d->size_id) && isset($sizes[$d->size_id]) ? $sizes[$d->size_id]->mr_product_pallete_name : 'n/a';
                    $d->color = intval($d->clr_id) > 0 && isset($colors[$d->clr_id]) ? $colors[$d->clr_id]->clr_name . '(' . $colors[$d->clr_id]->clr_code . ')' : 'n/a';
                    $d->uom = isset($uoms[$d->uom_id]) ? $uoms[$d->uom_id]->measurement_short_name : 'n/a';
                    $d->inventory_qty = isset($stks[$d->grp_key]) ? $stks[$d->grp_key]->qty : 0;
                    $d->stock_qty = isset($stks[$d->grp_key]) ? $stks[$d->grp_key]->stock : 0;
                    $d->leftover = isset($stks[$d->grp_key]) ? $stks[$d->grp_key]->leftover : 0;
                    $d->booking_qty = isset($stks[$d->grp_key]) ? $stks[$d->grp_key]->booking_qty : 0;
                    $d->receive = $d->receive_qty ?? 0;
                    $d->incomplete_stock_qty = ($d->receive - $d->inventory_qty) ?? 0;
                    $d->issue = isset($issue[$d->grp_key]) ? $issue[$d->grp_key]->issue_qty : 0;
                    $serial++;
                    return $d;
                });




                if (isset($request->search)) {
                    $search = is_array($request->search) ? json_encode($request->search) : $request->search;
                    $searchData = json_decode($search);

                    if ($searchData) {

                        $data = collect($data)->filter(function ($item) use ($searchData) {
                            return (!isset($searchData->buyer) || stripos($item->buyer, trim($searchData->buyer)) !== false) &&
                                (!isset($searchData->order_code) || stripos($item->order_code, trim($searchData->order_code)) !== false) &&
                                (!isset($searchData->order_qty) || stripos($item->order_qty, trim($searchData->order_qty)) !== false);
                        })->toArray();

                        if (!empty($searchData->description)) {
                            $descriptions = explode(",", $searchData->description);
                            $filterData = array_map('trim', $descriptions);

                            $data = collect($data)->filter(function ($item) use ($filterData) {
                                foreach ($filterData as $filter) {
                                    if (
                                        stripos($item->clr_name_id, $filter) !== false ||
                                        stripos($item->size_name_id, $filter) !== false ||
                                        stripos($item->size_length_size, $filter) !== false ||
                                        stripos($item->tape_name_id, $filter) !== false ||
                                        stripos($item->shade_name_id, $filter) !== false ||
                                        stripos($item->tex_name_id, $filter) !== false ||
                                        stripos($item->thread_brand_id, $filter) !== false
                                    ) {
                                        return true;
                                    }
                                }
                                return false;
                            })->toArray();
                        }
                    }
                }



                $total = [
                    'serial' => -1,
                    'order_qty' => 0,
                    'incomplete_stock_qty' => collect($data)->sum('incomplete_stock_qty'),
                    'inventory_qty' => collect($data)->sum('inventory_qty'),
                    'stock_qty' => collect($data)->sum('stock_qty'),
                    'leftover' => collect($data)->sum('leftover'),
                    'booking_qty' => collect($data)->sum('booking_qty'),
                    'receive' => collect($data)->sum('receive'),
                ];



                $page = $request->has('page') ? $request->page : 1;
                $perPage = 100;
                $offset = max(0, ($page - 1) * $perPage);
                $resultArray = $data;
                $paginator = new LengthAwarePaginator($resultArray, count($data), $perPage, $page);
                $paginator->setPath(url()->current());
                $paginator->appends(['per_page' => $perPage]);

                $data = [
                    'data' => extract_paginated_response($paginator->toArray()),
                    'summary' => $total,
                    'prev_request' => $request->all()
                ];

                return response()->json($data);
            }
        } catch (Exception $e) {
            return response()->json(['type' => 'error', 'message' => $e->getMessage()], 400);
        }
    }
    public function getReport_1(Request $request){

        if (!$request->has('unit')) {
            throw new UserDisplayableException("Please mention Unit.");
        }

        if (!$request->has('category')) {
            throw new UserDisplayableException("Please mention type.");
        }

        if (!in_array($request->category, [1, 2])) {
            throw new UserDisplayableException("Category must be fabric or accessories");
        }


        $searchParams = [];
        if ($request->has('search')) {
            $searchParams = !is_array($request->search) ? json_decode($request->search) : $request->search;
        }

        $buyers = buyer_by_id()->toArray();
        $units = unit_by_id();

        if ($searchParams instanceof \stdClass) {
            $searchParams = collect($searchParams)->toArray();
        }
        if (isset($searchParams['buyer']) && strlen($searchParams['buyer'])) {
            $searchParams['buyer'];
        }

        $supplier = supplier_by_id();
        $reportType = '';
        $orderIds = [];
        if ($request->report_type == 3) {
            $reportType = 1;
            $orderIds = DB::table("cm_pi_master as pi")
                        ->leftJoin('cm_pi_details as pid', 'pid.pi_id', 'pi.id')
                        ->where('pi.foc_type', 1)
                        ->where('pi.unit_id', $request->unit)
                        ->when($request->buyer, function ($query, $buyer) {
                            return $query->where('pi.mr_buyer_b_id', $buyer);
                        })
                        ->pluck('order_id')
                        ->toArray();

        } else if ($request->report_type == 4) {
            $reportType = 2;
            $orderIds = DB::table("cm_pi_master as pi")
                ->leftJoin('cm_pi_details as pid', 'pid.pi_id', 'pi.id')
                ->where('pi.foc_type', 2)
                ->where('pi.unit_id', $request->unit)
                ->when($request->buyer, function ($query, $buyer) {
                    return $query->where('pi.mr_buyer_b_id', $buyer);
                })
                ->pluck('order_id')->toArray();
        } else if ($request->report_type == 2) {
            $reportType = 0;
            $orderIds = DB::table("cm_pi_master as pi")
                ->leftJoin('cm_pi_details as pid', 'pid.pi_id', 'pi.id')
                ->whereIn('pi.foc_type', [1, 2])
                ->where('pi.unit_id', $request->unit)
                ->when($request->buyer, function ($query, $buyer) {
                    return $query->where('pi.mr_buyer_b_id', $buyer);
                })
                ->pluck('order_id')->toArray();
        }
        $supplier = supplier_by_id();
        $units = unit_by_id();
        $uoms = uom_by_id();
        if ($request->category == 1) {
            $now = Carbon::now()->format('Y-m-d');

            $data = DB::table('mbm_store_inventory.fabric_color_rolls as fcr')
                    ->Select(
                        'fcr.roll_no',
                        'fcr.sup_roll_no as supplier_roll_no',
                        'fcr.unit_id',
                        'si.qty',
                        'si.remaining_qty',
                        'si.roll_stage',
                        'si.uom_id',
                        'si.clr_id',
                        'si.art_id',
                        'si.item_id',
                        'gi.package',
                        'gi.receive_date as re_date',
                        'gi.mr_supplier_id as sup_id',
                        DB::raw("DATEDIFF(CURDATE(), gi.receive_date) AS aging"),
                        'moe.order_code',
                        'moe.order_qty',
                        'moe.order_id',
                        'moe.mr_buyer_b_id',
                        'moe.mr_style_stl_id',
                        DB::raw("CONCAT_WS('-', moe.order_id, si.clr_id, si.art_id) as grp_key"),
                    )
                    ->leftJoin('mbm_store_inventory.st_inventory as si', 'fcr.roll_no', '=', 'si.roll')
                    ->leftJoin('mbm_store_inventory.gate_in as gi', 'fcr.gi_id', '=', 'gi.id')
                    ->leftJoin('mr_order_entry as moe', 'fcr.order_id', '=', 'moe.order_id')
                    ->where('fcr.unit_id', 1)
                    ->where('si.unit_id', 1)
                    // ->whereNotNull('si.roll')
                    // ->where('si.remaining_qty', '>', 0)
                    // ->where('si.roll_stage', 1)
                    // ->distinct()
                    ->get()->GroupBy('grp_key');

                    $grpKeyData = [];
                    $data->map(function ($a) use (&$grpKeyData,$supplier, $units, $uoms) {
                        $a->sup_name = isset($supplier[$a->sup_id]) ? $supplier[$a->sup_id]->sup_name : '';
                        $a->unit = isset($units[$a->unit_id]) && isset($units[$a->unit_id]['hr_unit_short_name']) ? $units[$a->unit_id]['hr_unit_short_name'] : '';
                        $a->ex_factory_date = '';
                        $a->uom = isset($uoms[$a->uom_id]) ? $uoms[$a->uom_id]->measurement_short_name : 'n/a';
                        $todayDate = date('Y-m-d');
                        $a->aging  =  date_diff(date_create($todayDate), date_create($a->re_date))->days;
                        // $inventory_qty = ;
                        // isset($orders[$a->order_id]) ? Carbon::parse($orders[$orders[$a->order_id]]->ex_factory_date)->format('F j, Y') : null;
                    });







                    dd($data);



            $data = DB::table('mbm_store_inventory.fabric_color_rolls as fcr')
                ->select(
                    'mb.b_shortname as buyer',
                    'ms.stl_no',
                    'moe.order_code',
                    'moe.order_qty',
                    'moe.order_id',
                    'mmc.clr_name',
                    'mmc.clr_addt_name',
                    'fcr.roll_no',
                    'fcr.sup_roll_no as supplier_roll_no',
                    'si.qty',
                    'si.remaining_qty',
                    'gi.package',
                    'gi.receive_date as re_date',
                    'si.roll_stage',
                    'si.uom_id',
                    'gi.mr_supplier_id as sup_id',
                    'fcr.unit_id',
                    'ma.art_name',
                    'i.item_name',
                )
                ->join('mbm_store_inventory.st_inventory as si', 'fcr.roll_no', '=', 'si.roll')
                ->leftJoin('mbm_store_inventory.gate_in as gi', 'fcr.gi_id', '=', 'gi.id')
                ->leftJoin('mr_order_entry as moe', 'fcr.order_id', '=', 'moe.order_id')
                ->leftJoin('mr_buyer as mb', 'moe.mr_buyer_b_id', '=', 'mb.b_id')
                ->leftJoin('mr_style as ms', 'moe.mr_style_stl_id', '=', 'ms.stl_id')
                ->leftJoin('mr_material_color as mmc', 'si.clr_id', '=', 'mmc.clr_id')
                ->leftJoin('mr_article as ma', 'si.art_id', '=', 'ma.id')
                ->leftJoin('mr_cat_item as i', 'i.id', 'si.item_id')
                ->where('fcr.unit_id', 1)
                ->where('si.unit_id', 1)
                ->whereNotNull('si.roll')
                ->where('si.remaining_qty', '>', 0)
                // ->where('si.roll_stage', 1)
                ->distinct()
                ->get();

                $orders = $this->_pluckNGetOrderInfo($data);
                $data->map(function ($a) use ($supplier, $units, $orders, $uoms) {
                    $a->sup_name = isset($supplier[$a->sup_id]) ? $supplier[$a->sup_id]->sup_name : '';
                    $a->unit = isset($units[$a->unit_id]) && isset($units[$a->unit_id]['hr_unit_short_name']) ? $units[$a->unit_id]['hr_unit_short_name'] : '';
                    $a->ex_factory_date = '';
                    $a->uom = isset($uoms[$a->uom_id]) ? $uoms[$a->uom_id]->measurement_short_name : 'n/a';
                    $todayDate = date('Y-m-d');
                    $a->aging  =  date_diff(date_create($todayDate), date_create($a->re_date))->days;
                    // $inventory_qty = ;
                    // isset($orders[$a->order_id]) ? Carbon::parse($orders[$orders[$a->order_id]]->ex_factory_date)->format('F j, Y') : null;
                });

                dd($data[0]);
        }
    }
    public function getReport(Request $request)
    {
        try {
            if (!$request->has('unit')) {
                throw new UserDisplayableException("Please mention Unit.");
            }

            if (!$request->has('category')) {
                throw new UserDisplayableException("Please mention type.");
            }

            if (!in_array($request->category, [1, 2])) {
                throw new UserDisplayableException("Category must be fabric or accessories");
            }


            // if ($request->has('action') && $request->action == 'order-wise-excel') {
            //     return $this->_getOrderWiseExcel($request);
            // }

            $searchParams = [];
            if ($request->has('search')) {
                $searchParams = !is_array($request->search) ? json_decode($request->search) : $request->search;
            }

            $buyers = buyer_by_id()->toArray();
            $units = unit_by_id();

            if ($searchParams instanceof \stdClass) {
                $searchParams = collect($searchParams)->toArray();
            }
            //
            if (isset($searchParams['buyer']) && strlen($searchParams['buyer'])) {
                $searchParams['buyer'];
            }

            $supplier = supplier_by_id();
            $reportType = '';
            $orderIds = [];
            if ($request->report_type == FabricColorRoll::REPORT_TYPE_REPLENISHMENT) {
                $reportType = 1;
                $orderIds = DB::table("cm_pi_master as pi")
                            ->leftJoin('cm_pi_details as pid', 'pid.pi_id', 'pi.id')
                            ->where('pi.foc_type', 1)
                            ->where('pi.unit_id', $request->unit)
                            ->when($request->buyer, function ($query, $buyer) {
                                return $query->where('pi.mr_buyer_b_id', $buyer);
                            })
                            ->pluck('order_id')
                            ->toArray();

            } else if ($request->report_type == FabricColorRoll::REPORT_TYPE_SAMPLE) {
                $reportType = 2;
                $orderIds = DB::table("cm_pi_master as pi")
                    ->leftJoin('cm_pi_details as pid', 'pid.pi_id', 'pi.id')
                    ->where('pi.foc_type', 2)
                    ->where('pi.unit_id', $request->unit)
                    ->when($request->buyer, function ($query, $buyer) {
                        return $query->where('pi.mr_buyer_b_id', $buyer);
                    })
                    ->pluck('order_id')->toArray();
            } else if ($request->report_type == FabricColorRoll::REPORT_TYPE_BULK) {
                if(!isset($request->nuk)){
                    $reportType = 0;
                    $orderIds = DB::table("cm_pi_master as pi")
                        ->leftJoin('cm_pi_details as pid', 'pid.pi_id', 'pi.id')
                        ->whereIn('pi.foc_type', [1, 2])
                        ->where('pi.unit_id', $request->unit)
                        ->when($request->buyer, function ($query, $buyer) {
                            return $query->where('pi.mr_buyer_b_id', $buyer);
                        })
                        ->pluck('order_id')->toArray();
                }
            }

            $startDate = $endDate = "";
            if($request->nuk == 1){
                $startDate = $request->start_date;
                $endDate = $request->end_date;

                if ($request->report_type == FabricColorRoll::REPORT_TYPE_ALL || $request->report_type == FabricColorRoll::REPORT_TYPE_REPLENISHMENT) {
                    $startDate = $request->start_date;
                    $endDate = $request->start_date;
                }
            }



            // dd($request->report_type);

            if ($request->category == 1) {
                $bin = $request->bin ?? null;
                $warehouse = $request->warehouse_id ?? null;
                $now = Carbon::now()->format('Y-m-d');
                // DB::enableQueryLog();
                $data = DB::table("mbm_store_inventory.fabric_color_rolls as f")
                    ->select(
                        "gi.receive_date",
                        DB::raw("DATEDIFF(CURDATE(), gi.receive_date) AS aging"),
                        "f.unit_id as roll_unit_id",
                        "gi.package",
                        "f.gi_child_id",
                        'gi.mr_supplier_id as sup_id',
                        DB::raw("CASE WHEN f.act_yds > 0 THEN f.act_yds ELSE f.inv_yds END as act_yds"),
                        "gi.mr_buyer_b_id",
                        DB::raw("CASE WHEN gi.id IS NULL THEN 'N/A' ELSE 'Yes' END as gate_in"),
                        "f.gi_id as gi_id",
                        "gi.gate_in_code",
                        "gi.challan_no",
                        "f.aw_clr_id",
                        "pi.id as pi_id",
                        "pi.pi_no",
                        DB::raw("CASE WHEN pid.id = NULL THEN 'N/A' ELSE 'Yes' END as pi"),
                        DB::raw("COALESCE(f.order_id, f.gi_order_id) as order_id"),
                        "f.id",
                        "a.id as art_id",
                        "a.art_name",
                        "a.composition",
                        "a.construction",
                        "i.id as item_id",
                        DB::raw("COALESCE(i.item_name, 'Shell') AS item_name"),
                        "s.stl_no",
                        "f.roll_no",
                        "inv.qty as bin_qty",
                        "f.created_at",
                        "f.roll_type"
                    )
                    ->join("mbm_store_inventory.gate_in as gi", "gi.id", "f.gi_id")
                    ->leftJoin('mbm_store_inventory.gate_in_details as gid', "gid.id", "f.gi_child_id")
                    // ->leftJoin('mbm_store_inventory.st_bin as b', "b.id", "f.bin_id")
                    // ->leftJoin('mbm_store_inventory.st_warehouse as w', "w.id", "b.warehouse_id")
                    ->leftJoin('mr_style as s', 's.stl_id', 'f.stl_id')
                    // ->leftJoin('mr_cat_item as i', 'i.id', 'gid.mr_cat_item_id')
                    ->leftJoin('mr_cat_item as i', function ($join) {
                        $join->on(DB::raw("IF(gid.id IS NOT NULL, gid.mr_cat_item_id, f.item_id)"), '=', 'i.id');
                    })
                    ->leftJoin('mr_article as a', 'a.id', 'f.art_id')
                    ->leftJoin('cm_pi_details as pid', "pid.id", "gid.cm_pi_details_id")
                    ->leftJoin('cm_pi_master as pi', "pi.id", "pid.pi_id");
                if (in_array($request->report_type, [3, 4]) && isset($reportType)) {
                    $data->where('pi.foc_type', $reportType);
                }
                if ($request->report_type == 2) {
                    $data->whereNotIn('pid.order_id', $orderIds);
                }
                // if ($warehouse) {
                //     $data->where('b.warehouse_id', $warehouse);
                // }
                // if ($bin) {
                //     $data->where('f.bin_id', $bin);
                // }

                $data =  $data->leftJoin('mbm_store_inventory.st_inventory as inv', "inv.roll", "f.roll_no")
                    ->leftJoin('mr_buyer as b', 'b.b_id', 'gi.mr_buyer_b_id')
                    ->leftJoin('mr_supplier as sup', 'sup.sup_id', 'gi.mr_supplier_id')
                    ->where('inv.qty', NULL)
                    ->when($request->buyer, function ($query, $buyer) {
                        return $query->where('gi.mr_buyer_b_id', $buyer);
                    })
                    ->whereIn('f.roll_type', [FabricColorRoll::FABRIC_REGULAR, FabricColorRoll::FABRIC_CLAIMED, FabricColorRoll::FABRIC_REPLACE])
                    ->where('f.unit_id', $request->unit);
                if (is_string($request->search)) {
                    if (isset($request->search) && isset(json_decode($request->search)->challan_no)) {
                        $data = $data->where('gi.challan_no', 'LIKE', '%' . json_decode($request->search)->challan_no . '%');
                    }
                }
                // ->where('f.gi_id', 6740);
                // ->whereIn('f.roll_type', [FabricColorRoll::FABRIC_REGULAR, FabricColorRoll::FABRIC_REPLACE]);
                // $data = $data->where('f.order_id', 14537)
                //     ->whereIn('f.aw_clr_id', [7488, 7489])
                //     ->where('f.art_id', 5662);

                $data = $data->get();
                // dd(DB::getQueryLog(), $data);

                // dd($data);

                $orders = $this->_pluckNGetOrderInfo($data);

                $data = $data->map(function ($_data) use ($orders) {
                    $key = $_data->order_id;

                    $_data->order_code = !is_null($key) && isset($orders[$key]) ? $orders[$key]->order_code : null;
                    $_data->unit_id = !is_null($key) && isset($orders[$key]) ? $orders[$key]->unit_id : null;
                    $_data->order_month = !is_null($key) && isset($orders[$key]) ? $orders[$key]->order_month : null;
                    $_data->order_year = !is_null($key) && isset($orders[$key]) ? $orders[$key]->order_year : null;
                    $_data->ex_factory_date = !is_null($key) && isset($orders[$key]) ? Carbon::parse($orders[$key]->ex_factory_date)->format('F j, Y') : null;
                    $_data->order_qty = !is_null($key) && isset($orders[$key]) ? $orders[$key]->order_qty : null;
                    $_data->pcd = !is_null($key) && isset($orders[$key]) ? Carbon::parse($orders[$key]->pcd)->format('F j, Y') : null;
                    $_data->stl_no = !is_null($key) && isset($orders[$key]) ? $orders[$key]->stl_no : $_data->stl_no;
                    $_data->receive_date = Carbon::parse($_data->receive_date)->format('F j, Y');

                    // dd($_data->aging);
                    return $_data;
                });

                if (isset($searchParams['order_code']) && !is_null($searchParams['order_code']) && strlen($searchParams['order_code']) > 0) {
                    $data = $data->filter(function ($_data) use ($searchParams) {
                        return !is_null($_data->order_code) && Str::contains($_data->order_code, $searchParams['order_code']);
                    });
                }


                $maxDate = [];
                // $data->groupBy('gi_id')->map(function ($grp, $key) use (&$maxDate) {
                //     $maxDate[$key]['max_date'] = Carbon::parse($grp->max('created_at'))->format('Y-m-d');
                //     $maxDate[$key]['aging'] = Carbon::parse($maxDate[$key]['max_date'])->diffInDays(Carbon::now());
                // });

                DB::enableQueryLog();

                $s = DB::table("mbm_store_inventory.st_stocks as s")
                    ->select(
                        "s.id",
                        "s.id as stock_id",
                        "stl.stl_no",
                        "o.mr_style_stl_id as style_id",
                        "s.order_id",
                        'a.mr_supplier_sup_id as sup_id',
                        "s.clr_id",
                        "s.qty",
                        's.stock',
                        "s.leftover_qty as leftover",
                        "s.booking_qty",
                        "s.uom_id",
                        "o.unit_id",
                        "o.mr_buyer_b_id",
                        "o.order_code",
                        "o.order_month",
                        "o.order_year",
                        "o.order_delivery_date as ex_factory_date",
                        "o.order_qty",
                        "o.pcd",
                        "a.art_name",
                        's.art_id',
                        "a.composition",
                        "a.construction",
                        "i.item_name",
                        "i.id as item_id",
                        DB::raw("CONCAT_WS('-', s.order_id, s.clr_id, a.id) as grp_key"),
                        's.receive_qty as receive',
                        DB::raw('s.issued_qty + s.issued_stock as issue'),
                        's.created_at'
                    )
                    ->leftJoin('mr_order_entry as o', 'o.order_id', "s.order_id")
                    ->leftJoin('mr_style as stl', 'stl.stl_id', 'o.mr_style_stl_id')
                    ->leftJoin('mr_cat_item as i', 'i.id', 's.item_id')
                    ->leftJoin('mr_article as a', 'a.id', 's.art_id')
                    ->where("s.item_type", StStocks::ITEM_TYPE_FABRIC)
                    ->when($request->buyer, function ($query, $buyer) {
                        return $query->where('o.mr_buyer_b_id', $buyer);
                    })
                    ->where('s.unit_id', $request->unit);

                if (in_array($request->report_type, [3, 4]) && isset($reportType)) {
                    $s =  $s->whereIn('o.order_id', $orderIds);
                }
                if ($request->report_type == 2) {
                    $s =  $s->whereNotIn('o.order_id', $orderIds);
                }


                // $s = $s->where('s.order_id', 13236)
                //     ->where('s.clr_id', 4070)
                //     ->where('s.art_id', 4278);

                if (isset($searchParams['order_code']) && !is_null($searchParams['order_code'])) {
                    $s->where('o.order_code', 'LIKE', '%' . $searchParams['order_code'] . '%');
                }

                $s = $s->get()->keyBy('grp_key');

                $query = DB::table('mbm_store_inventory.st_inventory as si')
                    ->join('mbm_store_inventory.gate_in as gi', 'si.gate_in_id', '=', 'gi.id')
                    ->selectRaw("si.id,si.buyer_id as mr_buyer_b_id, si.order_id, si.style_id as style_id,
                                    si.sup_id as sup_id, si.clr_id,si.roll,gi.challan_no,gi.package,
                                    si.uom_id, si.unit_id, si.item_id,si.art_id,si.roll_stage,
                                    CONCAT_WS('-', si.order_id, si.clr_id, si.art_id) AS grp_key,
                                    DATEDIFF(CURDATE(), MIN(gi.receive_date)) AS aging, o.order_code,
                                    MIN(gi.receive_date) AS receive_date, Sum(si.remaining_qty) as remaining_qty,
                                    Sum(si.stock_qty) as stock_qty,
                                    o.order_month, o.order_year,o.order_delivery_date as ex_factory_date,o.order_qty, o.pcd,
                                    stl.stl_no,si.qty,a.art_name,i.item_name,a.composition,a.construction
                                ")
                    ->leftJoin('mr_order_entry as o', 'o.order_id', "si.order_id")
                    ->leftJoin('mr_style as stl', 'stl.stl_id', 'o.mr_style_stl_id')
                    ->leftJoin('mr_cat_item as i', 'i.id', 'si.item_id')
                    ->leftJoin('mr_article as a', 'a.id', 'si.art_id')
                    ->where('si.inspection_type', 'Fabric')
                    ->where('si.unit_id', $request->unit)
                    ->where('remaining_qty', '>', 0)
                    ->whereIn('roll_stage',[1,2])
                    ->when($request->buyer, function ($query, $buyer) {
                        return $query->where('si.buyer_id', $buyer);
                    })
                    // ->where('si.buyer_id', '!=',68)
                    // ->where('buyer_id',49)
                    // ->where('si.order_id', 13236)
                    // ->where('si.clr_id', 4070)
                    // ->where('si.art_id', 4278)
                    ->groupBy('roll_stage')
                    ->groupByRaw("
                                    CONCAT_WS('-', si.order_id, si.clr_id, si.art_id)
                                ");

                $minRcvDateOfStockItems = $query->get()->keyBy('grp_key');

                // $grp_key = collect($s)->pluck('grp_key');
                // // dd( collect($minRcvDateOfStockItems)->whereNotin('grp_key',$grp_key));
                // $filteredData = collect($minRcvDateOfStockItems)
                //     ->whereNotIn('grp_key', $grp_key) // Filter out unwanted grp_key
                //     ->map(function ($item) {
                //         return [
                //             'roll' => $item->roll ?? null,
                //             'challan_no' => $item->challan_no ?? null,
                //             'package' => $item->package ?? null,
                //         ];
                //     });
                // dd($filteredData->pluck('roll','challan_no'));

                // $s = collect($s)->merge($minRcvDateOfStockItems);


                // dd($s);

                // dd($minRcvDateOfStockItems['10522-152-4304']);

                // $remainingQty = DB::table('mbm_store_inventory.st_inventory as si')
                //         ->selectRaw("
                //             CONCAT_WS('-', si.order_id, si.clr_id, si.art_id) AS grp_key,
                //             Sum(si.remaining_qty) as remaining_qty
                //             ")
                //             ->where('si.inspection_type', 'Fabric')
                //             ->where('si.unit_id', $request->unit)
                //             ->where('si.buyer_id', 49)
                //             ->groupByRaw("CONCAT_WS('-', si.order_id, si.clr_id, si.art_id)")
                //             ->get();



                $rejectedRolls = DB::table('mbm_store_inventory.st_inventory as si')->select(DB::raw("CONCAT_WS('-', si.order_id, si.clr_id, si.art_id) AS grp_key"))->where('si.roll_stage', 4)->groupBy('grp_key')->get()->keyBy('grp_key');
                $challanNPackages = DB::table('mbm_store_inventory.st_inventory as si')
                    ->join('mbm_store_inventory.gate_in as gi', 'si.gate_in_id', '=', 'gi.id')
                    ->selectRaw("
                                    CONCAT_WS('-', si.order_id, si.clr_id, si.art_id) as grp_key,
                                    GROUP_CONCAT(DISTINCT gi.challan_no ORDER BY gi.challan_no SEPARATOR ', ') as challan_no,
                                    GROUP_CONCAT(DISTINCT gi.package ORDER BY gi.package SEPARATOR ', ') as packages
                                ")
                    ->where('si.inspection_type', 'Fabric')
                    ->where('si.unit_id', $request->unit)
                    ->when($request->buyer, function ($query, $buyer) {
                        return $query->where('si.buyer_id', $buyer);
                    })
                    // ->where('si.order_id', 13236)
                    // ->where('si.clr_id', 4070)
                    // ->where('si.art_id', 4278)
                    ->groupByRaw("CONCAT_WS('-', si.order_id, si.clr_id, si.art_id)")
                    ->get()->keyBy('grp_key');
                // dd($minRcvDateOfStockItems->where('roll_stage',2));

                // dd(DB::getQueryLog(), $minRcvDateOfStockItems);

                $maxDateStock = [];
                $s->map(function ($grp, $key) use (&$maxDateStock, $minRcvDateOfStockItems, $challanNPackages) {
                    // dd(isset($minRcvDateOfStockItems[$key]) ? $minRcvDateOfStockItems[$key]);

                    $grp->receive_date = isset($minRcvDateOfStockItems[$key]) ? Carbon::parse($minRcvDateOfStockItems[$key]->receive_date)->format('F j, Y') : null;
                    $grp->aging = isset($minRcvDateOfStockItems[$key]) ? $minRcvDateOfStockItems[$key]->aging : '-';
                    $grp->remaining_qty = (isset($minRcvDateOfStockItems[$key]) && $minRcvDateOfStockItems[$key]->roll_stage == 1)? ($minRcvDateOfStockItems[$key]->remaining_qty ?? 0): 0;
                    // $grp->remaining_qty = isset($minRcvDateOfStockItems[$key]) ? $minRcvDateOfStockItems[$key]->remaining_qty : 0;
                    // dd($grp);
                    $grp->stock = (isset($minRcvDateOfStockItems[$key]) && $minRcvDateOfStockItems[$key]->roll_stage == 2)? ($minRcvDateOfStockItems[$key]->remaining_qty ?? 0): 0;

                    // $grp->stock = isset($minRcvDateOfStockItems[$key]) ? $minRcvDateOfStockItems[$key]->stock_qty : 0;
                    // stock_qty
                    $grp->used = false;
                    $grp->challan_no = isset($challanNPackages[$key]) ? $challanNPackages[$key]->challan_no : '-';
                    $grp->package = isset($challanNPackages[$key]) ? $challanNPackages[$key]->packages : '-';
                    $date = date('Y-m-d') . '00.00.00';

                    $maxDateStock[$grp->id]['max_date'] = Carbon::parse(isset($grp->created_at) ? $grp->created_at : $date)->format('Y-m-d');
                    $maxDateStock[$grp->id]['aging'] = Carbon::parse($maxDateStock[$grp->id]['max_date'])->diffInDays(Carbon::now());

                    return $grp;
                });

                // dd($s);

                // $s = $s->keyBy("grp_key")
                //         ->map(function ($a) {
                //             $a->used = false;

                //             return $a;
                //         });

                $colors = material_color_by_id();

                $_data = [];
                $data = $data->map(function ($item) {
                    $item->clr = $item->aw_clr_id;

                    // $item->grp_key = $item->gi_id . '-' . $item->order_id . '-' . $item->aw_clr_id . '-' . $item->art_id . '-' . $item->item_id;
                    $item->grp_key = $item->order_id . '-' . $item->aw_clr_id . '-' . $item->art_id;
                    // $item->grp_key = $item->mr_buyer_b_id.'-'.$item->order_id . '-' . $item->aw_clr_id . '-' . $item->art_id;

                    return $item;
                })->groupBy('grp_key')->map(function ($grpWise) use (&$_data, $minRcvDateOfStockItems) {
                    $a = $grpWise->first();
                    $a->total_yds = $grpWise->filter(function ($item) {
                        return in_array($item->roll_type, [FabricColorRoll::FABRIC_REGULAR, FabricColorRoll::FABRIC_REPLACE]);
                    })->sum('act_yds');
                    $a->total_claimed_yds = $grpWise->filter(function ($item) {
                        return (int)$item->roll_type == FabricColorRoll::FABRIC_CLAIMED;
                    })->sum('act_yds');
                    $a->total_claimed_rolls = $grpWise->filter(function ($item) {
                        return (int)$item->roll_type == FabricColorRoll::FABRIC_CLAIMED;
                    })->count();
                    $a->receive = $a->total_yds;

                    $a->issue = 0;
                    $a->total_bin_qty = $grpWise->sum('bin_qty');
                    // $a->totalRollQty = $grpWise->count();
                    $_data[] = $a;
                });



                $serial = 1;

                // dd($extaInventory);

                // d

                // dd(collect($s)->sum('remaining_qty'));

                $data = collect($_data)->map(function ($item) use ($buyers, $units, &$s, $minRcvDateOfStockItems, &$serial, $colors, $maxDate, $supplier) {
                    if (isset($s[$item->grp_key])) {
                        $s[$item->grp_key]->used = true;

                        if ($s[$item->grp_key]->uom_id == 3) { // Meter
                            // converting to yard
                            $s[$item->grp_key]->qty = $s[$item->grp_key]->qty * 1.094;
                        }
                    }
                    if(isset($s[$item->grp_key]) && !empty($s[$item->grp_key]->stock_id)){
                        $item->stock_id = isset($s[$item->grp_key]) ? $s[$item->grp_key]->stock_id : -1;
                    }else{
                        $item->stock_id = 0;
                    }


                    $item->sup_name = isset($supplier[$item->sup_id]) ? $supplier[$item->sup_id]->sup_name : '';
                    $item->serial = $serial;
                    $item->buyer = isset($buyers[$item->mr_buyer_b_id]) && isset($buyers[$item->mr_buyer_b_id]->b_shortname) ? $buyers[$item->mr_buyer_b_id]->b_shortname : '';
                    $item->unit = isset($units[$item->unit_id]) && isset($units[$item->unit_id]['hr_unit_short_name']) ? $units[$item->unit_id]['hr_unit_short_name'] : '';
                    $item->stock = isset($s[$item->order_id]) && isset($s[$item->order_id][$item->clr]) ? 'Yes' : 'N/A';
                    // dd($s[$item->grp_key]);
                    // $item->inventory_qty = isset($s[$item->grp_key]) ? (float)$s[$item->grp_key]->qty : 0;
                    $item->inventory_qty = isset($s[$item->grp_key]) ? (float)$s[$item->grp_key]->remaining_qty : 0;
                    // $item->stock_qty = isset($s[$item->grp_key]) ? (float)$s[$item->grp_key]->stock_qty : 0;
                    // isset($minRcvDateOfStockItems[$item->grp_key]) ? $minRcvDateOfStockItems[$item->grp_key]->remaining_qty : 0;
                    // isset($s[$item->grp_key]) ? (float)$s[$item->grp_key]->remaining_qty : 0;
                    if(isset($s[$item->grp_key]) && !empty($s[$item->grp_key]->booking_qty)){
                        $item->booking_qty = isset($s[$item->grp_key]) ? $s[$item->grp_key]->booking_qty : 0;
                    }else{
                        $item->booking_qty = 0;
                    }
                    $item->stock_qty = 0;
                    // dd($item);
                    $item->incomplete_stock_qty = 0;
                    if($item->roll_type != 2){
                        $item->incomplete_stock_qty = (float)$item->total_yds - $item->bin_qty;
                    }



                    // $item->incomplete_stock_qty = (float) collect($item)->whereNotIn('roll_type', [2])->sum('total_yds') - $item->bin_qty;

                    if ($item->incomplete_stock_qty < 0) {
                        $item->incomplete_stock_qty = 0;
                    }
                    // $item->receive = 0;
                    // $item->issue = 0;

                    $item->order_month = Carbon::create()->month($item->order_month)->format('F');
                    $item->color = isset($colors[$item->aw_clr_id]) ? $colors[$item->aw_clr_id]->clr_name . (strlen($colors[$item->aw_clr_id]->clr_addt_name) > 0 ? ' (' . $colors[$item->aw_clr_id]->clr_addt_name . ')' : '') : 'N/A';

                    $item->composition = isset($item->composition) ? htmlspecialchars($item->composition) : '';
                    $item->construction = isset($item->construction) ? htmlspecialchars($item->construction) : '';
                    $item->leftover = 0; // act as fallback
                    // $item->aging = '-';//isset($item->inspection_id) && isset($maxDate[$item->inspection_id]) ? $maxDate[$item->inspection_id]['aging'] : 0;
                    $item->max_date = '-'; //isset($item->inspection_id) && isset($maxDate[$item->inspection_id]) ? $maxDate[$item->inspection_id]['max_date'] : 0;
                    // dd($item);

                    $serial++;

                    return $item;
                })->filter()->keyBy('grp_key');
                // dd(collect($s)->sum('remaining_qty'));
                // $data =
                // dd(collect($s)->where('mr_buyer_b_id',49)->sum('remaining_qty'));

                // dump($s);
                $s->map(function ($a) use (&$data, &$serial, $buyers, $units, $colors, $maxDateStock, $supplier, $request) {
                    // if ($a->grp_key == '7317-2632-2918') {
                    // dump($a->grp_key, $a);
                    // }
                    // if ($a->used == false) {
                    if (isset($data[$a->grp_key])) {
                        //$a->qty + !empty($a->booking_qty) ? $a->booking_qty : 0
                        // if(!empty($a->inventory_qty)){

                        // }else{
                        //     dd($a);
                        // }
                        // dd($a);
                        // dd( $data[$a->grp_key]->incomplete_stock_qty);

                        //This condition for CEIL, Instruction by Zinnah vai & sir
                        if($request->unit == 2 || $request->unit == 3 || $request->unit == 1){
                            $receive = 0;
                            $totalIssue = 0;
                            if(!empty($a->receive)){
                                if($a->receive > 0){
                                    $receive = (float)$data[$a->grp_key]->incomplete_stock_qty + (float)$a->remaining_qty + (float)$a->stock +
                                    (float)$a->leftover + (float)(!empty($a->issue) ? $a->issue : 0);
                                    $totalStock = ((float)$data[$a->grp_key]->incomplete_stock_qty)
                                    + (float)$a->remaining_qty
                                    + (float)$a->stock
                                    + (float)$a->leftover;
                                    $totalIssue = (float)$receive - $totalStock;
                                    // $receive = !empty($a->receive) ? $a->receive : 0;
                                }else{
                                    // dd('ddd1');
                                    $receive = (float)$data[$a->grp_key]->incomplete_stock_qty + (float)$a->remaining_qty + (float)$a->stock +
                                    (float)$a->leftover + (!empty($a->issue) ? $a->issue : 0);
                                    $totalIssue = $receive - !empty($a->issue) ? $a->issue : 0;
                                }
                                // dd([$receive, ($a->remaining_qty + $a->stock +$a->leftover),!empty($a->issue) ? $a->issue:0]);
                            }else{
                                // dd('ddd2');
                                $receive = !empty($a->receive) ? $a->receive : 0;
                                $totalIssue = $receive -(float)$data[$a->grp_key]->incomplete_stock_qty + (float)$a->remaining_qty + (float)$a->stock +
                                (float)$a->leftover;
                            }
                            $data[$a->grp_key]->receive = $receive;
                            $data[$a->grp_key]->issue = $totalIssue;
                            // dd([$receive, ($a->remaining_qty + $a->stock +$a->leftover),!empty($a->issue) ? $a->issue:0]);
                        }else{
                            // dd('ddd3');
                            $data[$a->grp_key]->receive = !empty($a->receive) ? $a->receive : 0;
                            $data[$a->grp_key]->issue = !empty($a->issue) ? $a->issue : 0;
                        }

                        //This condition for CEIL, Instruction by Zinnah vai & sir


                        $data[$a->grp_key]->inventory_qty = $a->remaining_qty;
                        $data[$a->grp_key]->stock_qty = $a->stock ?? 0;
                        $data[$a->grp_key]->stock_qty = $a->stock ?? 0;
                        $data[$a->grp_key]->leftover = $a->leftover ?? 0;

                        // !empty($a->receive) ? $a->receive : 0;
                        // $data[$a->grp_key]->issue = $totalIssue;

                        //  !empty($a->issue) ? $a->issue : 0;
                    } else {
                        // dd($a);
                        // dd($a);

                        //This condition for CEIL, Instruction by Zinnah vai & sir
                        if($request->unit == 2 || $request->unit == 3 || $request->unit == 1){
                            if(!empty($a->receive) ? $a->receive : 0 > 0 ){
                                // $receive = !empty($a->receive) ? $a->receive : 0;
                                $receive =  (float)$a->remaining_qty + (float)$a->stock +
                                (float)$a->leftover + (float)(!empty($a->issue) ? $a->issue : 0);

                                $totalIssue =  (float)$receive -((float)$a->remaining_qty + (float)$a->stock +
                                (float)$a->leftover);
                            }else{
                                $receive =  (float)$a->remaining_qty + (float)$a->stock +
                                (float)$a->leftover + (float)(!empty($a->issue) ? $a->issue : 0);
                                $totalIssue = (float)$receive - (float)$a->remaining_qty + (float)$a->stock +
                                (float)$a->leftover;
                                // ($a->remaining_qty + $a->stock +$a->leftover + !empty($a->issue) ? $a->issue : 0);
                            }

                            // $receive - ($a->remaining_qty + $a->stock + $a->leftover);
                            $receives = $receive;
                            $issues = $totalIssue;
                        }else{
                            $receives = !empty($a->receive) ? $a->receive : 0;
                            $issues = !empty($a->issue) ? $a->issue : 0;
                        }
                        // receive date
                        if (is_null($a->receive_date)) {
                            $challan = explode(',', $a->challan_no)[0];

                            $gateIn = DB::table("mbm_store_inventory.gate_in")
                                ->select("receive_date")
                                ->where('challan_no', $challan)
                                ->first();

                            $a->receive_date = $gateIn ? $gateIn->receive_date : null;
                        }

                        //This condition for CEIL, Instruction by Zinnah vai & sir
                        $data[$a->grp_key] = (object)[
                            'serial' => $serial,
                            'stock_id' => $a->id,
                            'buyer' => isset($buyers[$a->mr_buyer_b_id]) && isset($buyers[$a->mr_buyer_b_id]->b_shortname) ? $buyers[$a->mr_buyer_b_id]->b_shortname : '',
                            'unit' => isset($units[$a->unit_id]) && isset($units[$a->unit_id]['hr_unit_short_name']) ? $units[$a->unit_id]['hr_unit_short_name'] : '',
                            'sup_id' => $a->sup_id ?? null,
                            'sup_name' => isset($supplier[$a->sup_id]) ? $supplier[$a->sup_id]->sup_name : '',
                            'order_code' => $a->order_code,
                            'mr_buyer_b_id' => $a->mr_buyer_b_id,
                            'unit_id' => $a->unit_id,
                            'style_id' => $a->style_id,
                            'order_id' => $a->order_id,
                            'order_year' => $a->order_year,
                            'pcd' => Carbon::parse($a->pcd)->format('F j, Y'),
                            'ex_factory_date' => Carbon::parse($a->ex_factory_date)->format('F j, Y'),
                            'order_qty' => $a->order_qty,
                            'stl_no' => $a->stl_no,
                            'pi_no' => '-',
                            'gate_code' => '-',
                            // 'challan_no' => '-',
                            // 'package' => '-',
                            'stock' => 'Yes',
                            'inventory_qty' => ($a->remaining_qty) + ($a->booking_qty ?? 0),
                            'booking_qty' => $a->booking_qty ?? 0,
                            'stock_qty' => $a->stock ?? 0,
                            'incomplete_stock_qty' => 0,
                            'leftover' => !empty($a->leftover) ? $a->leftover : 0,
                            'receive' => $receives,
                            'issue' => $issues,
                            'order_month' => Carbon::create()->month($a->order_month)->Format('F'),
                            'color' => isset($colors[$a->clr_id]) ? $colors[$a->clr_id]->clr_name . (strlen($colors[$a->clr_id]->clr_addt_name) > 0 ? ' (' . $colors[$a->clr_id]->clr_addt_name . ')' : '') : 'N/A',
                            'item_name' => $a->item_name,
                            'item_id' => $a->item_id,
                            'clr_id' => $a->clr_id,
                            'art_id' => $a->art_id,
                            'art_name' => $a->art_name,
                            'composition' => htmlspecialchars($a->composition) ?? '',
                            'construction' => htmlspecialchars($a->construction) ?? '',
                            'challan_no' => $a->challan_no,
                            'package' => $a->package,
                            'receive_date' => !is_null($a->receive_date) ? Carbon::parse($a->receive_date)->format('F j, Y') : null,
                            'aging' => $a->aging,
                            // 'aging' => isset($maxDateStock[$a->id]) ? $maxDateStock[$a->id]['aging'] : 0,
                            'max_date' => isset($maxDateStock[$a->id]) ? $maxDateStock[$a->id]['max_date'] : 0
                        ];

                        $serial++;
                    }
                    // }
                });
                // dd($data);

                $finalData = [];
                if (($request->has_leftover === 'true' && $request->has_incomplete === 'true' && $request->has_stock == 'true')) {
                    $finalData = $data;
                } else {
                    if ($request->has_incomplete === 'true') {
                        $inc = $data->where('incomplete_stock_qty', '>', 0)->toArray();
                        if (count($inc) > 0) {
                            $finalData = count($finalData) > 0 ? array_merge($finalData, $inc) : $inc;
                        }
                    }

                    if ($request->has_inventory === 'true') {
                        $invst = $data->where('inventory_qty', '>', 0)->toArray();
                        if (count($invst) > 0) {
                            $finalData = count($finalData) > 0 ? array_merge($finalData, $invst) : $invst;
                        }
                    }
                    if ($request->has_stock === 'true') {
                        $sto = $data->where('stock_qty', '>', 0)->toArray();
                        if (count($sto) > 0) {
                            $finalData = count($finalData) > 0 ? array_merge($finalData, $sto) : $sto;
                        }
                    }

                    if ($request->has_leftover === 'true') {
                        $lettov = $data->where('leftover', '>', 0)->toArray();
                        if (count($lettov) > 0) {
                            $finalData = count($finalData) > 0 ? array_merge($finalData, $lettov) : $lettov;
                        }
                    }
                }
                // dd(collect($finalData)->where('mr_buyer_b_id',49)->sum('inventory_qty'));
                // dd($finalData);


                if (gettype($finalData) == 'array') {
                    $finalData = collect($finalData);
                }

                // dd($request->all(), $finalData->map(function ($_o) {
                //     return [
                //         'order_code' => $_o->order_code,
                //         'color' => $_o->color,
                //         'art_name' => $_o->art_name,
                //     ];
                // }));
                // dd($finalData['11146-1306-825']);
                // dd(collect($finalData['68-11146-1306-825']));
                // dd(collect($finalData)->sum('inventory_qty'));
                $finalData = $finalData->filter(function ($_data) use ($searchParams) {
                    // Convert values to lowercase once
                    $sup_name = strtolower($_data->sup_id ?? '');
                    // $sup_name = strtolower($_data->sup_name ?? '');
                    // $buyer = strtolower($_data->buyer ?? '');
                    $buyer = strtolower($_data->mr_buyer_b_id ?? '');
                    $color = strtolower($_data->color ?? '');
                    $stl_no = strtolower($_data->stl_no ?? '');
                    $art_name = strtolower($_data->art_name ?? '');
                    $package = strtolower($_data->package ?? '');
                    $challan_no = strtolower($_data->challan_no ?? ''); // Added check for 'challan_no'
                    $pi_no = strtolower($_data->pi_no ?? '');
                    $item_name = strtolower($_data->item_name ?? '');
                    $orderCode = strtolower($_data->order_code ?? '');
                    // Convert search parameters to lowercase
                    $searchMill = isset($searchParams['mill']) ? strtolower($searchParams['mill']) : '';
                    $searchBuyer = isset($searchParams['buyer']) ? strtolower($searchParams['buyer']) : '';
                    $searchColor = isset($searchParams['color']) ? strtolower($searchParams['color']) : '';
                    $searchStyle = isset($searchParams['style']) ? strtolower($searchParams['style']) : '';
                    $searchArticle = isset($searchParams['article']) ? strtolower($searchParams['article']) : '';
                    $searchPackage = isset($searchParams['package']) ? strtolower($searchParams['package']) : '';
                    $searchChallan = isset($searchParams['challan_no']) ? strtolower($searchParams['challan_no']) : '';
                    $searchPi = isset($searchParams['pi']) ? strtolower($searchParams['pi']) : '';
                    $searchitem_name = isset($searchParams['item_name']) ? strtolower($searchParams['item_name']) : '';
                    $searchitem_orderCode = isset($searchParams['order_code']) ? strtolower($searchParams['order_code']) : '';
                    // dd([$challan_no,$searchChallan, $_data, $searchParams]);

                    return (empty($searchMill) || strpos($sup_name, $searchMill) !== false) &&
                        (empty($searchBuyer) || ($buyer == $searchBuyer) !== false) &&
                        (empty($searchColor) || strpos($color, $searchColor) !== false) &&
                        (empty($searchStyle) || strpos($stl_no, $searchStyle) !== false) &&
                        (empty($searchArticle) || strpos($art_name, $searchArticle) !== false) &&
                        (empty($searchChallan) || strpos($challan_no, $searchChallan) !== false) &&
                        (empty($searchitem_orderCode) || strpos($orderCode, $searchitem_orderCode) !== false) &&
                        (empty($searchitem_name) || strpos($item_name, $searchitem_name) !== false) &&
                        (empty($searchPackage) || strpos($package, $searchPackage) !== false) &&
                        (empty($searchParams['package']) || intval($_data->package ?? 0) === intval($searchParams['package'])) &&
                        (empty($searchParams['odr_qty']) || intval($_data->order_qty ?? 0) === intval($searchParams['odr_qty'])) &&
                        (empty($searchParams['ex_fty_date']) || ($_data->ex_factory_date ?? '') === $searchParams['ex_fty_date']) &&
                        (empty($searchPi) || strpos($pi_no, $searchPi) !== false);
                });
                // dd(collect($finalData));
                // $data->sortByDesc('gi_id')->values()->toArray()
                $data = collect($finalData)->sortByDesc('gi_id')->values()->keyBy('serial')->unique('serial');
                $buyerIds = collect($finalData)->pluck('mr_buyer_b_id');
                $supIds = collect($finalData)->pluck('sup_id');

                $buyers = [];
                // ->whereIn('b_id',$buyerIds)
                collect(buyer_by_id())->map(function ($buyer) use (&$buyers) {
                    $buyers[] = [
                        'label' => $buyer->b_shortname,
                        'value' => $buyer->b_id,
                    ];
                });
                // ->whereIn('sup_id',$supIds)
                $supplier = collect(supplier_by_id())->pluck('sup_name', 'sup_id');

                $suppliers = $supplier->map(function ($name, $id) {
                    return [
                        'label' => $name,
                        'value' => $id,
                    ];
                })->values()->all();
                // dd($finalData);

                $summary_by_buyer = [];
                $uniqueBuyerIds = $buyerIds->unique()->values()->all();
                $alBuyers = buyer_by_id();
                foreach ($uniqueBuyerIds as $key => $value) {
                    $summary_by_buyer[] = [
                        'name' => isset($alBuyers[$value]) ? $alBuyers[$value]->b_shortname : 'N/A',
                        'in_process' => round(collect($data)->where('mr_buyer_b_id', $value)->sum('incomplete_stock_qty')),
                        'inventory' =>  round(collect($data)->where('mr_buyer_b_id', $value)->sum('inventory_qty')),
                        'stock' =>  round(collect($data)->where('mr_buyer_b_id', $value)->sum('stock_qty')),
                        'leftover' =>  round(collect($data)->where('mr_buyer_b_id', $value)->sum('leftover')),
                        'receive' =>  round(collect($data)->where('mr_buyer_b_id', $value)->sum('receive')),
                        'issue' =>  round(collect($data)->where('mr_buyer_b_id', $value)->sum('issue')),
                    ];
                }


                if ($request->has('action')) {
                    // $data = $data->toArray();

                    $orders = null_clean_array($data->pluck('order_id')->unique()->values()->toArray());

                    $preCostUnitPrice = DB::table("mr_order_bom_costing_booking")
                        ->select('order_id', 'mr_cat_item_id', 'precost_unit_price')
                        ->whereIn("order_id", $orders)
                        ->whereIn('mr_cat_item_id', [227, 23])
                        ->get()
                        ->groupBy('order_id')
                        ->map(function ($items) {
                            return $items->first()->precost_unit_price;
                        });
                    $data = $data->map(function ($_data) use ($preCostUnitPrice, $rejectedRolls) {
                        $_data->precost_unit_price = 0;
                        if (isset($preCostUnitPrice[$_data->order_id])) {
                            $_data->precost_unit_price = $preCostUnitPrice[$_data->order_id];
                        }
                        return $_data;
                    })->toArray();

                    array_push($data, (object)[
                        'serial' => -1,
                        'order_qty' => collect($data)->sum('order_qty'),
                        'incomplete_stock_qty' => collect($data)->sum('incomplete_stock_qty'),
                        'inventory_qty' => collect($data)->sum('inventory_qty'),
                        'stock_qty' => collect($data)->sum('stock_qty'),
                        'leftover' => collect($data)->sum('leftover'),
                        'receive' => collect($data)->sum('receive'),
                        'issue' => collect($data)->sum('issue'),
                        'claimed_yds' => collect($data)->sum('total_claimed_yds'),
                        'claimed_roll_count' => collect($data)->sum('total_claimed_rolls'),
                    ]);

                    return Excel::download(new GateInToInventory(
                        $data,
                        [
                            'title' => "Gate In To Inventory Report",
                            'prev_request' => $request->all(),
                        ]
                    ), "gate-in-to-inventory.xlsx");
                }

                $total = (object)[
                    'serial' => -1,
                    'order_qty' => collect($data)->sum('order_qty'),
                    'incomplete_stock_qty' => collect($data)->sum('incomplete_stock_qty'),
                    'inventory_qty' => collect($data)->sum('inventory_qty'),
                    'stock_qty' => collect($data)->sum('stock_qty'),
                    'leftover' => collect($data)->sum('leftover'),
                    'receive' => collect($data)->sum('receive'),
                    'issue' => collect($data)->sum('issue'),
                    'claimed_yds' => collect($data)->sum('total_claimed_yds'),
                    'claimed_roll_count' => collect($data)->sum('total_claimed_rolls'),
                ];

                $page = $request->has('page') ? $request->page : 1;
                $perPage = 14;
                if ($request->has('per_page')) $perPage = $request->per_page;

                $offset = max(0, ($page - 1) * $perPage);
                // return $data->toArray();
                $resultArray = array_slice($data->toArray(), $offset, $perPage);
                $paginator = new LengthAwarePaginator($resultArray, count($data->toArray()), $perPage, $page);
                $paginator->setPath(url()->current());
                $paginator->appends(['per_page' => $perPage]);

                $data = [
                    'data' => extract_paginated_response($paginator->toArray()),
                    'summary' => $total,
                    'buyers' => $buyers,
                    'suppliers' => $suppliers,
                    'summary_by_buyer' => $summary_by_buyer,
                    'prev_request' => $request->all()
                ];

                return response()->json($data);
            }

            if ($request->category == 2) {
                $x = time();

                $styles = style_by_id();
                $orders = order_by_id();
                $pos = po_by_id();
                $articles = article_by_id();
                $items = item_by_id();
                $pis = pi_by_id();
                $tapes = tape_color_by_id();
                $shades = thread_shade_by_id();
                $texs = thread_tex_by_id();
                $sizes = size_by_id();
                $buyers = buyer_by_id();
                $suppliers = supplier_by_id();
                $units = unit_by_id();
                $colors = material_color_by_id();
                $uoms = uom_by_id();
                $brand =  thread_brand_by_id();
                DB::enableQueryLog();

                $aid = DB::table('mbm_store_inventory.st_accessories_details as sad')
                    // ->Join('mbm_store_inventory.st_inventory as sti', "sti.item_inspection_id", "sad.st_acc_inspection_sum_id")
                    ->leftJoin('mbm_store_inventory.gate_in as gi', "gi.id", "sad.gate_in_id")
                    ->leftJoin('mr_order_entry as o', 'o.order_id', "sad.order_id")
                    ->select(
                        'sad.*',
                        'o.order_code',
                        'o.order_qty',
                        'o.mr_buyer_b_id as buyer_id',
                        'sad.pi_uom_id as uom_id',
                        'gi.mr_supplier_id',
                        'gi.gate_in_code',
                        'gi.challan_no',
                        'gi.package',
                        'gi.receive_date as re_date',
                        DB::raw("DATE_FORMAT(gi.receive_date, '%d %M, %Y') as receive_date"),

                        DB::raw("CONCAT_WS('-', 'po:', sad.po_id,'i:', sad.mr_cat_item_id, 'o:', sad.order_id, 'a:', sad.art_id, 'sz:', sad.size_id, 'szl:', sad.size_length, 'tp:', sad.tape_id, 's:', sad.shade_id, 'tx:', sad.tex_id, 'tb:', sad.brand) as grp_key"),
                    )
                    ->where('sad.unit_id', $request->unit)
                    ->when($startDate, function($q) use($startDate, $endDate){
                        if($startDate && $endDate){
                            $q->whereBetween('gi.receive_date', [$startDate, $endDate]);
                        } else {
                            $q->whereDate('gi.receive_date', $startDate);
                        }
                    })
                    ->when($request->buyer, function ($query, $buyer) {
                        return $query->where('o.mr_buyer_b_id', $buyer);
                    })
                    ->when(!empty($searchParams['item_id']), function ($q) use ($searchParams) {
                        $q->where('sad.mr_cat_item_id', (int)$searchParams['item_id']);
                    })
                    //   ->where('sad.order_id',17474)
                    //   ->where('mr_cat_item_id',167)
                    //   ->where('sti.inspection_type', 'Accessories')
                    ->get()->keyBy('grp_key');

                $opRcvQty = [];
                if($request->nuk == 1){
                    $opRcvQty = DB::table('mbm_store_inventory.st_accessories_details as sad')
                    ->leftJoin('mbm_store_inventory.st_inventory as sti', "sti.item_inspection_id", "sad.st_acc_inspection_sum_id")
                    ->leftJoin('mbm_store_inventory.gate_in as gi', "gi.id", "sad.gate_in_id")
                    ->leftJoin('mr_order_entry as o', 'o.order_id', "sad.order_id")
                    ->select(
                        DB::raw("SUM(CASE WHEN (sti.roll_stage = 1 OR sti.roll_stage = 2 OR sti.roll_stage = 3) THEN sti.qty ELSE 0 END) op_qty"),
                        DB::raw("CONCAT_WS('-', 'po:', sad.po_id,'i:', sad.mr_cat_item_id, 'o:', sad.order_id, 'a:', sad.art_id, 'sz:', sad.size_id, 'szl:', sad.size_length, 'tp:', sad.tape_id, 's:', sad.shade_id, 'tx:', sad.tex_id, 'tb:', sad.brand) as grp_key"),
                    )
                    ->where('sad.unit_id', $request->unit)
                    ->whereDate('gi.receive_date', '<', $request->start_date)
                    ->when($request->buyer, function ($query, $buyer) {
                        return $query->where('o.mr_buyer_b_id', $buyer);
                    })
                    ->when(!empty($searchParams['item_id']), function ($q) use ($searchParams) {
                        $q->where('sad.mr_cat_item_id', (int)$searchParams['item_id']);
                    })
                    ->groupBy('grp_key')
                    ->get()
                    ->keyBy('grp_key')
                    ->toArray();
                }
                // return $opRcvQty;

                $aidKey = collect($aid)->pluck('grp_key')->toArray();
                $stks = DB::table("mbm_store_inventory.st_inventory as si")
                        ->select(
                            DB::raw("CONCAT_WS('-', 'po:', si.po_id,'i:', si.item_id, 'o:', si.order_id, 'a:', si.art_id, 'sz:', si.size_id, 'szl:', si.size_length, 'tp:', si.tape_id, 's:', si.shade_id, 'tx:', si.tex_id, 'tb:', si.thread_brand) as grp_key"),
                            'si.order_id',
                            'si.item_id',
                            'si.clr_id',
                            'si.uom_id',
                            'si.size_length',
                            'si.art_id',
                            'si.shade_id',
                            'si.tex_id',
                            'si.tape_id',
                            'si.size_id',
                            "si.qty",
                            "si.roll_stage",
                            "si.id",
                            "si.gate_in_id",
                            DB::raw("SUM(si.qty) as qty"),
                            DB::raw("SUM(si.stock_qty) as stock_qty"),
                            DB::raw("SUM(si.remaining_qty) as remaining_qty")
                        )
                        ->where('si.unit_id', $request->unit)
                        ->when(!empty($searchParams['item_id']), function ($q) use ($searchParams) {
                            $q->where('si.item_id', (int)$searchParams['item_id']);
                        })
                        // ->where('si.id',263407)
                        ->where('si.inspection_type', 'Accessories')
                        ->groupBy(DB::raw("CONCAT_WS('-', 'po:', si.po_id,'i:', si.item_id, 'o:', si.order_id, 'a:', si.art_id, 'sz:', si.size_id, 'szl:', si.size_length, 'tp:', si.tape_id, 's:', si.shade_id, 'tx:', si.tex_id, 'tb:', si.thread_brand)"))
                        ->groupBy('si.roll_stage')
                        ->get()
                        ->keyBy('grp_key');

                // dd($stks);

                // $stks = DB::table("mbm_store_inventory.st_inventory as si")
                //         ->select(
                //             DB::raw("CONCAT_WS('-', 'po:', si.po_id,'i:', si.item_id, 'o:', si.order_id, 'a:', si.art_id, 'sz:', si.size_id, 'szl:', si.size_length, 'tp:', si.tape_id, 's:', si.shade_id, 'tx:', si.tex_id, 'tb:', si.thread_brand) as grp_key"),
                //             'si.order_id',
                //             'si.item_id',
                //             'si.clr_id',
                //             'si.uom_id',
                //             'si.size_length',
                //             'si.art_id',
                //             'si.shade_id',
                //             'si.tex_id',
                //             'si.tape_id',
                //             'si.size_id',
                //             "si.qty",
                //             "si.roll_stage",
                //             "si.id",
                //             DB::raw("sum(si.qty) as qty"),
                //             DB::raw("sum(si.stock_qty) as stock_qty"),
                //             DB::raw("sum(si.remaining_qty) as remaining_qty"),
                //         )->where('si.unit_id', $request->unit)
                //         ->where('si.inspection_type', 'Accessories')
                //         ->groupBy('grp_key')->groupBy('si.roll_stage')
                //             // ->when($request->buyer, function ($query, $buyer) {
                //             //     return $query->where('o.mr_buyer_b_id', $buyer);
                //             // })
                //             //   ->where('id',8850)
                //         ->get()->keyBy('grp_key');

                // dd($stks);

                // $stks = DB::table("mbm_store_inventory.st_stocks as st")
                //     ->select(
                //         DB::raw("CONCAT_WS('-', 'po:', st.po_id,'i:', st.item_id, 'o:', st.order_id, 'a:', st.art_id, 'sz:', st.size_id, 'szl:', st.size_length, 'tp:', st.tape_id, 's:', st.shade_id, 'tx:', st.tex_id, 'tb:', st.thread_brand) as grp_key"),
                //         'st.id as stock_id',
                //         'st.order_id',
                //         'st.item_id',
                //         'st.clr_id',
                //         'st.uom_id',
                //         'st.size_length',
                //         'st.art_id',
                //         'st.shade_id',
                //         'st.tex_id',
                //         'st.tape_id',
                //         'st.size_id',
                //         "st.qty",
                //         "st.booking_qty",
                //         'st.stock',
                //         "st.id",
                //         "st.leftover_qty as leftover"
                //     )
                //     ->where('st.unit_id', $request->unit)
                //     ->where('st.item_type', 2)
                //     // ->when($request->buyer, function ($query, $buyer) {
                //     //     return $query->where('o.mr_buyer_b_id', $buyer);
                //     // })
                //     //   ->where('id',8850)
                //     ->get()->keyBy('grp_key');

                $stkKey = collect($stks)->pluck('grp_key')->toArray();
                $allGrpKey = collect(array_merge($stkKey, $aidKey))->unique()->values()->all();
                //   stock_id
                $issue = DB::table('mbm_store_inventory.st_issue_details as id')
                    ->leftJoin('mbm_store_inventory.st_stocks as st', "st.id", "id.stock_id")
                    ->select(
                        'id.id',
                        DB::raw("sum(id.qty) as issue_qty"),
                        DB::raw("CONCAT_WS('-', 'po:', st.po_id,'i:', st.item_id, 'o:', st.order_id, 'a:', st.art_id, 'sz:', st.size_id, 'szl:', st.size_length, 'tp:', st.tape_id, 's:', st.shade_id, 'tx:', st.tex_id, 'tb:', st.thread_brand) as grp_key"),
                    )
                    ->where('st.unit_id', $request->unit)
                    // ->when($request->buyer, function ($query, $buyer) {
                    //     return $query->where('o.mr_buyer_b_id', $buyer);
                    // })
                    ->groupBy('grp_key')
                    ->get()
                    ->keyBy('grp_key');

                // dd($request->all());
                // $opeinIssue = DB::table('mbm_store_inventory.st_issue_details as stid')
                //     ->leftJoin('mbm_store_inventory.st_stocks as sts', 'stid.stock_id', '=', 'sts.id')
                //     ->leftJoin('mbm_store_inventory.st_issue as si', 'si.id', '=', 'stid.issue_id')
                //     ->when($request->unit, function ($query) use($request) {
                //         return $query->where('sts.unit_id', $request->unit);
                //     })
                //     ->select("stid.id","sts.unit_id","sts.art_id","stid.order_id","stid.clr_id",DB::raw("SUM(stid.qty) as issueYds"),
                //         DB::raw("CONCAT_WS('-', stid.order_id, CASE WHEN stid.clr_id > 0 THEN stid.clr_id ELSE 'n/a' END, sts.unit_id) as ocu_key"),
                //     )
                //     ->leftJoin("mr_order_entry as o", "o.order_id", "stid.order_id")
                //     ->leftJoin("mr_style AS s", 's.stl_id', 'o.mr_style_stl_id')
                //     ->leftJoin("mr_material_color as c", "c.clr_id", "stid.clr_id")
                //     ->leftJoin("mr_cat_item as i", "i.id", "stid.item_id")
                //     ->where('si.issue_date', '<', $startDate)
                //     ->when($request->category, function ($query) use($request) {
                //         return $query->where('i.mcat_id', $request->category);
                //     })
                //     ->when($request->item, function ($query) use($request) {
                //         return $query->where('i.id', $request->item);
                //     })
                //     ->groupBy('ocu_key')
                //     ->get();
                // dd($opeinIssue);

                $serial = 1;

                //   $data = [];
                // dd(collect($stks)->where('order_id',5387)->first());

                // allGrpKey
                // $data = collect($aid)->map(function ($d) use (&$serial, $issue, $aid, $stks, $styles, $articles, $pis, $items, $orders, $tapes, $shades, $texs, $pos, $sizes, $buyers, $suppliers, $units, $colors, $uoms, $brand) {
                //     $d->serial = $serial;
                //     $clr_name = '';
                //     if ($d->clr_id != null && $d->clr_id != '') {
                //         $clr = $colors[$d->clr_id]->clr_name ?? '';
                //         $clrAdd = $colors[$d->clr_id]->clr_addt_name ?? '';
                //         $clr_name = '#<b>Color:</b>' . $clr . ' | ' . $clrAdd;
                //     }
                //     $d->clr_name_id = $colors[$d->clr_id]->clr_name ?? '';
                //     $d->clr_name = $clr_name;
                //     $size_name = '';
                //     if ($d->size_id != null && $d->size_id != '' && !empty($sizes[$d->size_id])) {
                //         $size_name = $d->size_id != null ? ', #<b>Size:</b>' . $sizes[$d->size_id]->mr_product_pallete_name : '';
                //         $d->size_name_id = $sizes[$d->size_id]->mr_product_pallete_name ?? '';
                //     }
                //     $d->size_name = $size_name;
                //     $d->size_name_id = $sizes[$d->size_id]->mr_product_pallete_name ?? '';

                //     $d->tape_name = $d->tape_id != null ? ', #<b>Tape:</b>' . $tapes[$d->tape_id]->tape_color : '';
                //     $d->tape_name_id = $d->tape_id != null ? $tapes[$d->tape_id]->tape_color : '';

                //     $d->size_length_size = $d->size_length;
                //     $d->size_length = $d->size_length != null ? ', #<b>Length:</b>' . $d->size_length : '';

                //     $d->shade_name = isset($shades[$d->shade_id]) ? ', #<b>Shade:</b>' . $shades[$d->shade_id]->shade_name : '';
                //     $d->shade_name_id = isset($shades[$d->shade_id]) ? $shades[$d->shade_id]->shade_name : '';

                //     $d->tex_name = $d->tex_id != null ? ', #<b>Tex:</b>' . $texs[$d->tex_id]->tex_name : '';
                //     $d->tex_name_id = $d->tex_id != null ? $texs[$d->tex_id]->tex_name : '';

                //     $d->thread_brand = $d->brand != null ? ', #<b>Thread Brand:</b>' . $brand[$d->brand]->name : '';
                //     $d->thread_brand_id = $d->brand != null ? $brand[$d->brand]->name : '';

                //     $d->description = $d->clr_name . $d->size_name . $d->tape_name . $d->size_length . $d->shade_name . $d->tex_name . $d->thread_brand;
                //     $d->description = str_replace("#", "", $d->description);
                //     $d->description = explode(",", $d->description);


                //     $d->buyer = isset($buyers[$d->buyer_id]) ? $buyers[$d->buyer_id]->b_shortname : 'n/a';
                //     $d->stl_no = isset($styles[$d->stl_id]) ? $styles[$d->stl_id]['stl_no'] : 'n/a';
                //     $d->art_name = isset($articles[$d->art_id]) ? $articles[$d->art_id]['art_name'] : 'n/a';
                //     $d->item_name = isset($items[$d->mr_cat_item_id]) ? $items[$d->mr_cat_item_id]->item_name : 'n/a';
                //     $d->unit = isset($units[$d->unit_id]) ? $units[$d->unit_id]['hr_unit_short_name'] : 'n/a';
                //     $d->tape = !is_null($d->tape_id) && strlen($d->tape_id) && isset($tapes[$d->tape_id]) ? $tapes[$d->tape_id]->tape_color : 'n/a';

                //     $d->shade = !is_null($d->shade_id) && strlen($d->shade_id) && isset($shades[$d->shade_id]) ? $shades[$d->shade_id]->shade_name : 'n/a';
                //     $d->tex = !is_null($d->tex_id) && strlen($d->tex_id) && isset($texs[$d->tex_id]) ? $texs[$d->tex_id]->tex_name : 'n/a';
                //     $d->size_name = is_null($d->size_length) && !is_null($d->size_id) && isset($sizes[$d->size_id]) ? $sizes[$d->size_id]->mr_product_pallete_name : 'n/a';
                //     $d->color = intval($d->clr_id) > 0 && isset($colors[$d->clr_id]) ? $colors[$d->clr_id]->clr_name . '(' . $colors[$d->clr_id]->clr_code . ')' : 'n/a';
                //     $d->uom = isset($uoms[$d->uom_id]) ? $uoms[$d->uom_id]->measurement_short_name : 'n/a';
                //     $d->inventory_qty = isset($stks[$d->grp_key]) ? $stks[$d->grp_key]->qty : 0;
                //     $d->stock_qty = isset($stks[$d->grp_key]) ? $stks[$d->grp_key]->stock : 0;
                //     $d->leftover = isset($stks[$d->grp_key]) ? $stks[$d->grp_key]->leftover : 0;
                //     $d->booking_qty = isset($stks[$d->grp_key]) ? $stks[$d->grp_key]->booking_qty : 0;
                //     $d->receive = $d->receive_qty ?? 0;
                //     $d->supplier_id = $d->mr_supplier_id;
                //     $d->mr_supplier_id = isset($suppliers[$d->mr_supplier_id]) ? $suppliers[$d->mr_supplier_id]->sup_name : 'n/a';
                //     $d->incomplete_stock_qty = ($d->receive - $d->inventory_qty) ?? 0;
                //     $d->issue = isset($issue[$d->grp_key]) ? $issue[$d->grp_key]->issue_qty : 0;
                //     $d->claimed_roll_count = 0;
                //     $d->inventory_qty = ($d->inventory_qty + $d->booking_qty);
                //     $todayDate = date('Y-m-d');
                //     $d->aging  =  date_diff(date_create($todayDate), date_create($d->re_date))->days;
                //     $serial++;
                //     return $d;
                // });

                $data = collect($aid)->map(function ($d) use (&$serial, $issue, $aid, $stks, $styles, $articles, $pis, $items, $orders, $tapes, $shades, $texs, $pos, $sizes, $buyers, $suppliers, $units, $colors, $uoms, $brand, $request) {
                    $d->serial = $serial;

                    // Color
                    $clr = isset($colors[$d->clr_id]) ? $colors[$d->clr_id]->clr_name : '';
                    $clrAdd = isset($colors[$d->clr_id]) ? $colors[$d->clr_id]->clr_addt_name : '';
                    $clr_name = ($d->clr_id != null && $d->clr_id != '') ? '#<b>Color:</b>' . $clr . ' | ' . $clrAdd : '';
                    $d->clr_name_id = $clr;
                    $d->clr_name = $clr_name;

                    // Size
                    $size_name = '';
                    if ($d->size_id != null && $d->size_id != '' && isset($sizes[$d->size_id])) {
                        $size_name = ', #<b>Size:</b>' . $sizes[$d->size_id]->mr_product_pallete_name;
                        $d->size_name_id = $sizes[$d->size_id]->mr_product_pallete_name ?? '';
                    }
                    $d->size_name = $size_name;
                    $d->size_name_id = isset($sizes[$d->size_id]) ? $sizes[$d->size_id]->mr_product_pallete_name : '';

                    // Tape
                    $d->tape_name = isset($tapes[$d->tape_id]) ? ', #<b>Tape:</b>' . $tapes[$d->tape_id]->tape_color : '';
                    $d->tape_name_id = isset($tapes[$d->tape_id]) ? $tapes[$d->tape_id]->tape_color : '';

                    // Size Length
                    $d->size_length_size = $d->size_length;
                    $d->size_length = $d->size_length != null ? ', #<b>Length:</b>' . $d->size_length : '';

                    // Shade
                    $d->shade_name = isset($shades[$d->shade_id]) ? ', #<b>Shade:</b>' . $shades[$d->shade_id]->shade_name : '';
                    $d->shade_name_id = isset($shades[$d->shade_id]) ? $shades[$d->shade_id]->shade_name : '';

                    // Tex
                    $d->tex_name = isset($texs[$d->tex_id]) ? ', #<b>Tex:</b>' . $texs[$d->tex_id]->tex_name : '';
                    $d->tex_name_id = isset($texs[$d->tex_id]) ? $texs[$d->tex_id]->tex_name : '';

                    // Thread Brand
                    $d->thread_brand = isset($brand[$d->brand]) ? ', #<b>Thread Brand:</b>' . $brand[$d->brand]->name : '';
                    $d->thread_brand_id = isset($brand[$d->brand]) ? $brand[$d->brand]->name : '';

                    // Description
                    $d->description = $d->clr_name . $d->size_name . $d->tape_name . $d->size_length . $d->shade_name . $d->tex_name . $d->thread_brand;
                    $d->description = str_replace("#", "", $d->description);
                    $d->description = explode(",", $d->description);

                    // Buyer
                    $d->buyer = isset($buyers[$d->buyer_id]) ? $buyers[$d->buyer_id]->b_shortname : 'n/a';

                    // Style
                    $d->stl_no = isset($styles[$d->stl_id]) ? $styles[$d->stl_id]['stl_no'] : 'n/a';

                    // Article
                    $d->art_name = isset($articles[$d->art_id]) ? $articles[$d->art_id]->art_name : 'n/a';

                    // Item
                    $d->item_name = isset($items[$d->mr_cat_item_id]) ? $items[$d->mr_cat_item_id]->item_name : 'n/a';
                    $d->_item_id = isset($items[$d->mr_cat_item_id]) ? $items[$d->mr_cat_item_id]->id : $d->mr_cat_item_id;

                    // Unit
                    $d->unit = isset($units[$d->unit_id]) ? $units[$d->unit_id]['hr_unit_short_name'] : 'n/a';

                    // Tape
                    $d->tape = (isset($tapes[$d->tape_id]) && !is_null($d->tape_id)) ? $tapes[$d->tape_id]->tape_color : 'n/a';

                    // Shade
                    $d->shade = (isset($shades[$d->shade_id]) && !is_null($d->shade_id)) ? $shades[$d->shade_id]->shade_name : 'n/a';

                    // Tex
                    $d->tex = (isset($texs[$d->tex_id]) && !is_null($d->tex_id)) ? $texs[$d->tex_id]->tex_name : 'n/a';

                    // Size Name fallback
                    $d->size_name = (is_null($d->size_length) && isset($sizes[$d->size_id])) ? $sizes[$d->size_id]->mr_product_pallete_name : 'n/a';

                    // Color full info
                    $d->color = (intval($d->clr_id) > 0 && isset($colors[$d->clr_id])) ? $colors[$d->clr_id]->clr_name . '(' . $colors[$d->clr_id]->clr_code . ')' : 'n/a';

                    // UOM
                    $d->uom = isset($uoms[$d->uom_id]) ? $uoms[$d->uom_id]->measurement_short_name : 'n/a';

                    // Inventory
                    $d->inventory_qty = 0;
                    if(isset($stks[$d->grp_key]) && $stks[$d->grp_key]->roll_stage == 1){
                        $d->inventory_qty = (float)$stks[$d->grp_key]->remaining_qty ?? 0;
                    }
                    // $d->inventory_qty = isset($stks[$d->grp_key]) ? $stks[$d->grp_key]->qty : 0;
                    // $d->stock_qty = isset($stks[$d->grp_key]) ? $stks[$d->grp_key]->stock : 0;
                    $d->stock_qty = 0;
                    if(isset($stks[$d->grp_key]) && $stks[$d->grp_key]->roll_stage == 2){
                        $d->stock_qty = (float)$stks[$d->grp_key]->remaining_qty ?? 0;
                    }
                    $d->leftover = 0;
                    if(isset($stks[$d->grp_key]) && $stks[$d->grp_key]->roll_stage == 3){
                        $d->leftover = (float)$stks[$d->grp_key]->remaining_qty ?? 0;
                    }
                    $d->booking_qty = 0;
                    if(isset($stks[$d->grp_key]) && $stks[$d->grp_key]->roll_stage == 5){
                        $d->booking_qty = (float)$stks[$d->grp_key]->remaining_qty ?? 0;
                    }
                    $checkImcoplete = collect($stks)->firstWhere('gate_in_id', $d->gate_in_id) ?? null;
                    $d->incomplete_stock_qty = 0;
                    if($checkImcoplete == null){
                        $d->incomplete_stock_qty = (float)$d->receive_qty ?? 0;
                    }
                    $d->issue = isset($issue[$d->grp_key]) ? $issue[$d->grp_key]->issue_qty : 0;
                    $d->receive = $d->receive_qty ?? 0;
                    // Receive & Issue calcation
                    if($request->unit == 2 || $request->unit == 3 || $request->unit == 1){
                        $receive = 0;
                        $totalIssue = 0;
                        if(!empty($d->receive)){
                            if($d->receive > 0){
                                $receive = (float)$d->incomplete_stock_qty + (float)$d->booking_qty + (float)$d->inventory_qty + (float)$d->leftover + (float)$d->stock_qty +
                                + (float)(!empty($d->issue) ? $d->issue : 0);
                                $totalStock = ((float)$d->incomplete_stock_qty)
                                + (float)$d->booking_qty +  (float)$d->inventory_qty
                                + (float)$d->stock_qty
                                + (float)$d->leftover;
                                $totalIssue = (float)$receive - $totalStock;

                            }else{
                                $receive = (float)$d->incomplete_stock_qty + (float)$d->booking_qty + (float)$d->inventory_qty + (float)$d->leftover + (float)$d->stock_qty +
                                + (float)(!empty($d->issue) ? $d->issue : 0);
                                $totalIssue = $receive - (float)(!empty($d->issue) ? $d->issue : 0);
                            }
                        }else{
                            $receive = !empty($d->receive) ? $d->receive : 0;
                            $totalIssue = $receive -(float)$d->incomplete_stock_qty + (float)$d->booking_qty + (float)$d->inventory_qty + (float)$d->stock_qty +
                            (float)$d->leftover;
                        }
                        $d->receive = $receive;
                        $d->issue = $totalIssue;
                    }else{
                        $d->receive  = !empty($d->receive) ? $d->receive : 0;
                        $d->issue = !empty($d->issue) ? $d->issue : 0;
                    }
                    $d->supplier_id = $d->mr_supplier_id;
                    $d->mr_supplier_id = isset($suppliers[$d->mr_supplier_id]) ? $suppliers[$d->mr_supplier_id]->sup_name : 'n/a';


                    $d->claimed_roll_count = 0;
                    $d->inventory_qty = ($d->inventory_qty + $d->booking_qty);
                    $todayDate = date('Y-m-d');
                    $d->aging = isset($d->re_date) ? date_diff(date_create($todayDate), date_create($d->re_date))->days : 0;

                    $serial++;
                    return $d;
                });

                if (isset($request->search)) {
                    $search = is_array($request->search) ? json_encode($request->search) : $request->search;
                    $searchData = json_decode($search);
                    // dd($searchData);
                    if ($searchData) {
                        $data = collect($data)->filter(function ($item) use ($searchData) {
                            $buyer = strtolower($item->buyer_id ?? '');
                            $order_code = strtolower($item->order_code ?? '');
                            $item_name = strtolower($item->item_name ?? '');
                            $order_qty = strtolower($item->order_qty ?? '');
                            $mr_supplier_id = strtolower($item->supplier_id ?? '');

                            $package_id = strtolower($item->package ?? '');
                            $gate_in_code = strtolower($item->gate_in_code ?? '');
                            $challan_no = strtolower($item->challan_no ?? '');


                            $searchBuyer = isset($searchData->buyer) ? strtolower($searchData->buyer) : '';
                            $searchOrderCode = isset($searchData->order_code) ? strtolower($searchData->order_code) : '';
                            $searchItemName = isset($searchData->item_name) ? strtolower($searchData->item_name) : '';
                            $searchOrderQty = isset($searchData->order_qty) ? strtolower($searchData->order_qty) : '';
                            $searchSupplier = isset($searchData->mill) ? strtolower($searchData->mill) : '';
                            $searchPackage = isset($searchData->package) ? strtolower($searchData->package) : '';
                            $searchGateInCode = isset($searchData->gate_in_code) ? strtolower($searchData->gate_in_code) : '';
                            $searchChallan = isset($searchData->challan_no) ? strtolower($searchData->challan_no) : '';
                            return (empty($searchBuyer) || strpos($buyer, $searchBuyer) !== false) &&
                                (empty($searchOrderCode) || strpos($order_code, $searchOrderCode) !== false) &&
                                (empty($searchItemName) || strpos($item_name, $searchItemName) !== false) &&
                                (empty($searchPackage) || strpos($package_id, $searchPackage) !== false) &&
                                (empty($searchGateInCode) || strpos($gate_in_code, $searchGateInCode) !== false) &&
                                (empty($searchChallan) || strpos($challan_no, $searchChallan) !== false) &&
                                (empty($searchSupplier) || strpos($mr_supplier_id, $searchSupplier) !== false) &&
                                (empty($searchOrderQty) || strpos($order_qty, $searchOrderQty) !== false);
                        })->toArray();

                        if (!empty($searchData->description)) {
                            $descriptions = explode(",", $searchData->description);
                            $filterData = array_map('trim', $descriptions);

                            $data = collect($data)->filter(function ($item) use ($filterData) {
                                foreach ($filterData as $filter) {
                                    if (
                                        stripos($item->clr_name_id, $filter) !== false ||
                                        stripos($item->size_name_id, $filter) !== false ||
                                        stripos($item->size_length_size, $filter) !== false ||
                                        stripos($item->tape_name_id, $filter) !== false ||
                                        stripos($item->shade_name_id, $filter) !== false ||
                                        stripos($item->tex_name_id, $filter) !== false ||
                                        stripos($item->thread_brand_id, $filter) !== false
                                    ) {
                                        return true;
                                    }
                                }
                                return false;
                            })->toArray();
                        }
                    }
                }

                if($request->nuk == 1){
                    $request['has_leftover'] = 'true';
                    $request['has_incomplete'] = 'true';
                    $request['has_stock'] = 'true';
                    $request['has_inventory'] = 'true';
                    $data = $data->toArray();
                }

                $finalData = [];
                if (($request->has_leftover === 'true' && $request->has_incomplete === 'true' && $request->has_stock == 'true')) {
                    // $finalData = $data;
                    $finalData = array_filter($data, function ($d) {
                        return (
                            ($d->incomplete_stock_qty ?? 0) > 0 ||
                            ($d->inventory_qty ?? 0) > 0 ||
                            ($d->stock_qty ?? 0) > 0 ||
                            ($d->leftover ?? 0) > 0
                        );
                    });
                } else {
                    if ($request->has_incomplete === 'true') {
                        $inc = collect($data)->where('incomplete_stock_qty', '>', 0)->toArray();
                        // dd($inc);
                        if (count($inc) > 0) {
                            $finalData = count($finalData) > 0 ? array_merge($finalData, $inc) : $inc;
                        }
                    }

                    if ($request->has_inventory === 'true') {
                        // dd( $data->where('inventory_qty', '>', 0)->toArray());
                        $invst = collect($data)->where('inventory_qty', '>', 0)->toArray();
                        if (count($invst) > 0) {
                            $finalData = count($finalData) > 0 ? array_merge($finalData, $invst) : $invst;
                        }
                    }
                    if ($request->has_stock === 'true') {
                        $sto = collect($data)->where('stock_qty', '>', 0)->toArray();
                        if (count($sto) > 0) {
                            $finalData = count($finalData) > 0 ? array_merge($finalData, $sto) : $sto;
                        }
                    }

                    if ($request->has_leftover === 'true') {
                        $lettov = collect($data)->where('leftover', '>', 0)->toArray();
                        if (count($lettov) > 0) {
                            $finalData = count($finalData) > 0 ? array_merge($finalData, $lettov) : $lettov;
                        }
                    }
                }

                // dd($data);
                if ($request->has('action')) {
                    $data = collect($finalData)->toArray();
                    array_push( $data, (object)[
                        'serial' => -1,
                        'order_qty' => collect($finalData)->sum('order_qty'),
                        'incomplete_stock_qty' => collect($finalData)->sum('incomplete_stock_qty'),
                        'inventory_qty' => collect($finalData)->sum('inventory_qty'),
                        'stock_qty' => collect($finalData)->sum('stock_qty'),
                        'leftover' => collect($finalData)->sum('leftover'),
                        'receive' => collect($finalData)->sum('receive'),
                        'issue' => collect($finalData)->sum('issue'),
                        'booking_qty' => collect($finalData)->sum('booking_qty'),
                        'claimed_roll_count' => collect($finalData)->sum('claimed_roll_count'),
                    ]);

                    // dd($finalData[0]);


                    return Excel::download(new GateInToInventory(
                        $data,
                        [
                            'title' => "Gate In To Inventory Report(Accessories)",
                            'prev_request' => $request->all(),

                        ]
                    ), "gate-in-to-inventory.xlsx");
                }

                // $data = collect($finalData)->toArray();
                // dd($data);

                $buyerIds = collect($finalData)->pluck('buyer_id');
                $buyers = [];
                // ->whereIn('b_id',$buyerIds)
                collect(buyer_by_id())->map(function ($buyer) use (&$buyers) {
                    $buyers[] = [
                        'label' => $buyer->b_shortname,
                        'value' => $buyer->b_id,
                    ];
                });

                $summary_by_buyer = [];
                $uniqueBuyerIds = $buyerIds->unique()->values()->all();
                $alBuyers = buyer_by_id();
                foreach ($uniqueBuyerIds as $key => $value) {
                    $summary_by_buyer[] = [
                        'name' => isset($alBuyers[$value]) ? $alBuyers[$value]->b_shortname : 'N/A',
                        'in_process' => round(collect($finalData)->where('buyer_id', $value)->sum('incomplete_stock_qty')),
                        'inventory' =>  round(collect($finalData)->where('buyer_id', $value)->sum('inventory_qty')),
                        'stock' =>  round(collect($finalData)->where('buyer_id', $value)->sum('stock_qty')),
                        'leftover' =>  round(collect($finalData)->where('buyer_id', $value)->sum('leftover')),
                        'receive' =>  round(collect($finalData)->where('buyer_id', $value)->sum('receive')),
                        'issue' =>  round(collect($finalData)->where('buyer_id', $value)->sum('issue')),
                    ];
                }

                $supIds = collect($finalData)->pluck('supplier_id');
                // ->whereIn('sup_id',$supIds)
                $supplier = collect(supplier_by_id())->pluck('sup_name', 'sup_id');
                $suppliers = $supplier->map(function ($name, $id) {
                    return [
                        'label' => $name,
                        'value' => $id,
                    ];
                })->values()->all();
                // supplier_id
                $total = [
                    'serial' => -1,
                    'order_qty' => 0,
                    'incomplete_stock_qty' => collect($finalData)->sum('incomplete_stock_qty'),
                    'inventory_qty' => collect($finalData)->sum('inventory_qty'),
                    'stock_qty' => collect($finalData)->sum('stock_qty'),
                    'leftover' => collect($finalData)->sum('leftover'),
                    'booking_qty' => collect($finalData)->sum('booking_qty'),
                    'receive' => collect($finalData)->sum('receive'),
                    'issue' => collect($finalData)->sum('issue'),
                ];

                // dd($total);


                $page = $request->has('page') ? $request->page : 1;
                $perPage = 14;
                if ($request->has('per_page')) $perPage = $request->per_page;

                $offset = max(0, ($page - 1) * $perPage);
                // return $data->toArray();
                $resultArray = array_slice($finalData, $offset, $perPage);
                $paginator = new LengthAwarePaginator($resultArray, count($finalData), $perPage, $page);
                $paginator->setPath(url()->current());
                $paginator->appends(['per_page' => $perPage]);
                $nData = extract_paginated_response($paginator->toArray());
                // dd($nData['data']);
                $n2data = [];
                foreach($nData['data'] as $key => $nData2){
                    $ob = 0;
                    if(count($opRcvQty) > 0){
                        $ob = collect($opRcvQty)->where('ocu_key', $nData2->grp_key)->first();
                    }
                    $n2data[] = [
                        "id" => $nData2->id,
                        "gate_in_id" => $nData2->gate_in_id,
                        "gate_in_details_id" => $nData2->gate_in_details_id,
                        "booking_id" => $nData2->booking_id,
                        "booking_details_id" => $nData2->booking_details_id,
                        "cm_pi_details_id" => $nData2->cm_pi_details_id,
                        "type" => $nData2->type,
                        "clr_id" => $nData2->clr_id,
                        "pi_uom_id" => $nData2->pi_uom_id,
                        "qty" => $nData2->qty,
                        "size" => $nData2->size,
                        "receive_qty" => $nData2->receive_qty,
                        "mr_cat_item_id" => $nData2->mr_cat_item_id,
                        "art_id" => $nData2->art_id,
                        "order_id" => $nData2->order_id,
                        "tape_id" => $nData2->tape_id,
                        "shade_id" => $nData2->shade_id,
                        "tex_id" => $nData2->tex_id,
                        "barcode" => $nData2->barcode,
                        "created_at" => $nData2->created_at,
                        "updated_at" => $nData2->updated_at,
                        "cm_pi_size_details_id" => $nData2->cm_pi_size_details_id,
                        "cm_pi_zipper_details_id" => $nData2->cm_pi_zipper_details_id,
                        "st_acc_inspection_id" => $nData2->st_acc_inspection_id,
                        "st_acc_inspection_sum_id" => $nData2->st_acc_inspection_sum_id,
                        "size_length" => $nData2->size_length,
                        "remarks" => $nData2->remarks,
                        "brand" => $nData2->brand,
                        "depends_on" => $nData2->depends_on,
                        "garments_qty" => $nData2->garments_qty,
                        "import_child_pi_id" => $nData2->import_child_pi_id,
                        "import_child_details_id" => $nData2->import_child_details_id,
                        "consumption" => $nData2->consumption,
                        "stl_id" => $nData2->stl_id,
                        "po_id" => $nData2->po_id,
                        "size_id" => $nData2->size_id,
                        "unit_id" => $nData2->unit_id,
                        "receiver_unit_id" => $nData2->receiver_unit_id,
                        "order_code" => $nData2->order_code,
                        "order_qty" => $nData2->order_qty,
                        "buyer_id" => $nData2->buyer_id,
                        "uom_id" => $nData2->uom_id,
                        "mr_supplier_id" => $nData2->mr_supplier_id,
                        "gate_in_code" => $nData2->gate_in_code,
                        "challan_no" => $nData2->challan_no,
                        "package" => $nData2->package,
                        "re_date" => $nData2->re_date,
                        "receive_date" => $nData2->receive_date,
                        "grp_key" => $nData2->grp_key,
                        "serial" => $nData2->serial,
                        "clr_name_id" => $nData2->clr_name_id,
                        "clr_name" => $nData2->clr_name,
                        "size_name" => $nData2->size_name,
                        "size_name_id" => $nData2->size_name_id,
                        "tape_name" => $nData2->tape_name,
                        "tape_name_id" => $nData2->tape_name_id,
                        "size_length_size" => $nData2->size_length_size,
                        "shade_name" => $nData2->shade_name,
                        "shade_name_id" => $nData2->shade_name_id,
                        "tex_name" => $nData2->tex_name,
                        "tex_name_id" => $nData2->tex_name_id,
                        "thread_brand" => $nData2->thread_brand,
                        "thread_brand_id" => $nData2->thread_brand_id,
                        "description" => $nData2->description,
                        "buyer" => $nData2->buyer,
                        "stl_no" => $nData2->stl_no,
                        "art_name" => $nData2->art_name,
                        "item_name" => $nData2->item_name,
                        "unit" => $nData2->unit,
                        "tape" => $nData2->tape,
                        "shade" => $nData2->shade,
                        "tex" => $nData2->tex,
                        "color" => $nData2->color,
                        "uom" => $nData2->uom,
                        "inventory_qty" => $nData2->inventory_qty,
                        "stock_qty" => $nData2->stock_qty,
                        "leftover" => $nData2->leftover,
                        "booking_qty" => $nData2->booking_qty,
                        "incomplete_stock_qty" => $nData2->incomplete_stock_qty,
                        "issue" => $nData2->issue,
                        "receive" => $nData2->receive,
                        "supplier_id" => $nData2->supplier_id,
                        "claimed_roll_count" => $nData2->claimed_roll_count,
                        "aging" => $nData2->aging,
                        "op_balance" => $ob ? $ob->op_qty : 0
                    ];
                }

                $_itemIds = $request->nuk == 1 ? 
                                        collect($n2data)->pluck('mr_cat_item_id')->unique()->values()->toArray() : 
                                        collect($finalData)->pluck('_item_id')->unique()->values()->toArray();
                
                $_items = DB::table("mr_cat_item")->select("id as value", "item_name as label")->whereIn("id", $_itemIds)->get();
                
                $data = [
                    'data' => $request->nuk == 1 ? $n2data : $nData,
                    'data2' => $nData,
                    'summary' => $total,
                    'buyers' => $buyers,
                    'suppliers' => $suppliers,
                    'summary_by_buyer' => $summary_by_buyer,
                    'items' => $_items,
                    'prev_request' => $request->all()
                ];

                // $page = $request->has('page') ? $request->page : 1;
                // $perPage = 20;
                // $offset = max(0, ($page - 1) * $perPage);
                // $resultArray = $data;
                // $paginator = new LengthAwarePaginator($resultArray, count($data), $perPage, $page);
                // $paginator->setPath(url()->current());
                // $paginator->appends(['per_page' => $perPage]);

                // $data = [
                //     'data' => extract_paginated_response($paginator->toArray()),
                //     'summary' => $total,
                //     'prev_request' => $request->all()
                // ];

                return response()->json($data);
            }


        } catch (Exception $e) {
            return response()->json(['type' => 'error', 'message' => $e->getMessage()], 400);
        }
    }

    public function getAccessoriesReportOptimized()
    {
        $startTime = microtime(true);

        // Parse search params
        $search = null;
        if (request()->has('search')) {
            $search = is_string(request()->search)
                ? json_decode(request()->search, true)
                : request()->search;
        }

        // Prepare item filtering via thread / zipper logic
        $items = [];
        if (!empty(request()->item_ids) && is_array(request()->item_ids)) {
            if (in_array(167, request()->item_ids)) {
                $items = array_merge($items, $this->threadIds());
            }
            if (in_array(26, request()->item_ids)) {
                $items = array_merge($items, $this->zipperIds());
            }
        }

        $toString = function ($value) {
            if (is_null($value)) return null;
            if (is_string($value)) return $value;
            if (is_numeric($value)) return (string) $value;
            if (is_array($value)) return implode(',', $value);
            if (is_object($value)) {
                return property_exists($value, 'value')
                    ? (string) $value->value
                    : null;
            }
            return null;
        };
        $buyerId = request()->buyer??null;
        $buyerSearch       = $toString(data_get($search, 'buyer', request()->buyer));
        $millSearch        = $toString(data_get($search, 'mill'));
        $challanSearch     = $toString(data_get($search, 'challan_no'));
        $styleSearch       = $toString(data_get($search, 'style'));
        $poSearch          = $toString(data_get($search, 'po'));
        $orderSearch       = $toString(data_get($search, 'order_code'));
        $exFtySearch       = $toString(data_get($search, 'ex_fty_date'));
        $orderTypeSearch   = $toString(data_get($search, 'order_type'));
        $colorSearch       = $toString(data_get($search, 'color'));
        $articleSearch     = $toString(data_get($search, 'article'));
        $shadeSearch       = $toString(data_get($search, 'shade'));
        $texSearch         = $toString(data_get($search, 'tex'));
        $itemSearch        = $toString(data_get($search, 'item_id'));
        $piSearch          = $toString(data_get($search, 'pi'));
        $pkgSearch         = $toString(data_get($search, 'package'));
        $gateInCodeSearch  = $toString(data_get($search, 'gate_in_code'));
        $descriptionSearch = $toString(data_get($search, 'description'));

        $perPage = max((int) request()->per_page, 10);

        // Build base query with joins and basic fixed filters
        $baseQuery = DB::table('mbm_store_inventory.gate_in as g')
            ->leftJoin('mbm_store_inventory.gate_in_details as gd', 'gd.gate_in_id', '=', 'g.id')
            ->leftJoin('mbm_store_inventory.st_accessories_details as d', function($join) {
                $join->on('d.gate_in_id', '=', 'g.id')
                     ->on('d.gate_in_details_id', '=', 'gd.id');
            })
            ->leftJoin('mbm_store_inventory.st_inventory as si', 'si.acc_code', '=', 'd.barcode')
            ->leftJoin('mr_buyer as b', 'b.b_id', '=', 'g.mr_buyer_b_id')
            ->leftJoin('mr_supplier as s', 's.sup_id', '=', 'g.mr_supplier_id')
            ->leftJoin('mr_material_color as c', 'c.clr_id', '=', 'd.clr_id')
            ->leftJoin('uom as u', 'u.id', '=', 'd.pi_uom_id')
            ->leftJoin('mr_cat_item as itm', 'itm.id', '=', 'd.mr_cat_item_id')
            ->leftJoin('mr_article as a', 'a.id', '=', 'd.art_id')
            ->leftJoin('mr_order_entry as o', 'o.order_id', '=', 'd.order_id')
            ->leftJoin('mr_order_entry as o2', 'o2.order_id', '=', 'd.gi_order_id')
            ->leftJoin('mr_style as stl', 'stl.stl_id', '=', 'd.stl_id')
            ->leftJoin('mr_season as se', 'se.se_id', 'stl.mr_season_se_id')
            ->leftJoin('mr_purchase_order as po', 'po.po_id', '=', 'd.po_id')
            ->leftJoin('mr_product_size as sz', 'sz.id', '=', 'd.size_id')
            ->leftJoin('mr_tape_color as tc', 'tc.id', '=', 'd.tape_id')
            ->leftJoin('mr_supplier_shades as ss', 'ss.id', '=', 'd.shade_id')
            ->leftJoin('mr_tex_count as tx', 'tx.id', '=', 'd.tex_id')
            ->leftJoin('mr_thread_brand as mtb', 'mtb.id', '=', 'd.brand')
            ->leftJoin('mr_country as cnt', 'cnt.cnt_id', '=', 'd.cnt_id')
            ->leftJoin('mbm_store_inventory.st_bin as bn', 'bn.id', '=', 'd.bin_id')
            ->leftJoin('cm_pi_details as pd', 'pd.id', '=', 'd.cm_pi_details_id')
            ->leftJoin('cm_pi_master as pi', 'pi.id', '=', 'pd.pi_id')
            ->where('g.mr_cat_id', GateIn::ACCESSORIES_GATE_IN)
            ->where(function($q) {
                $q->where('g.bin_status', 2)
                  ->orWhere('g.packing_status', 1);
            })
            ->whereIn('d.unit_id', request()->units)
            ->when(!is_null($buyerId), function ($q) use ($buyerId) {
                $q->where('b.b_id', $buyerId);
            });

        // Dynamic filters
        $baseQuery->when($buyerSearch,       fn($q) => $q->where('b.b_id', $buyerSearch))
            ->when($millSearch,             fn($q) => $q->where('s.sup_id', $millSearch))
            ->when($challanSearch,          fn($q) => $q->where('g.challan_no', 'LIKE', "%{$challanSearch}%"))
            ->when($styleSearch,            fn($q) => $q->where('stl.stl_no', 'LIKE', "%{$styleSearch}%"))
            ->when($orderSearch,            fn($q) => $q->where('o.order_code', 'LIKE', "%{$orderSearch}%"))
            ->when($exFtySearch,            fn($q) => $q->where('o.order_delivery_date', $exFtySearch))
            ->when($orderTypeSearch,        fn($q) => $q->where('o.order_type', $orderTypeSearch))
            ->when($colorSearch,            fn($q) => $q->where(function($q2) use ($colorSearch) {
                $q2->where('c.clr_name', 'LIKE', "%{$colorSearch}%")
                   ->orWhere('c.clr_addt_name', 'LIKE', "%{$colorSearch}%");
            }))
            ->when($articleSearch,          fn($q) => $q->where('a.art_name', 'LIKE', "%{$articleSearch}%"))
            ->when($poSearch,               fn($q) => $q->where('po.po_no', 'LIKE', "%{$poSearch}%"))
            ->when($shadeSearch,            fn($q) => $q->where('ss.shade_name', 'LIKE', "%{$shadeSearch}%"))
            ->when($texSearch,              fn($q) => $q->where('tx.tex_name', 'LIKE', "%{$texSearch}%"))
            ->when($itemSearch,             fn($q) => $q->where('itm.id', $itemSearch))
            ->when(!empty($items),          fn($q) => $q->whereIn('itm.id', $items))
            ->when($piSearch,               fn($q) => $q->where('pi.pi_no', 'LIKE', "%{$piSearch}%"))
            ->when($pkgSearch,              fn($q) => $q->where('g.package', $pkgSearch))
            ->when($gateInCodeSearch,       fn($q) => $q->where('g.gate_in_code', $gateInCodeSearch));
        // description 
        if (!empty($descriptionSearch)) {
            $filterData = array_filter(array_map('trim', explode(',', $descriptionSearch)));

            $baseQuery->where(function ($q) use ($filterData) {
                foreach ($filterData as $term) {
                    $q->orWhere('sz.mr_product_pallete_name', 'LIKE', "%{$term}%")
                      ->orWhere('d.size_length', 'LIKE', "%{$term}%")
                      ->orWhere('tc.tape_color', 'LIKE', "%{$term}%")
                      ->orWhere('ss.shade_name', 'LIKE', "%{$term}%")
                      ->orWhere('tx.tex_name', 'LIKE', "%{$term}%")
                      ->orWhere('mtb.name', 'LIKE', "%{$term}%");
                }
            });
        }

        /* -------------------- SELECTED CHECKBOX FILTERS -------------------- */
        $selected = [];
        if (request()->boolean('has_incomplete')) $selected[] = 'incomplete';
        if (request()->boolean('has_inventory'))  $selected[] = 'inventory';
        if (request()->boolean('has_stock'))      $selected[] = 'stock';
        if (request()->boolean('has_leftover'))   $selected[] = 'leftover';

        /* -------------------- TOTALS QUERY -------------------- */
        /*$totalsQuery = (clone $baseQuery)->selectRaw("
            SUM(d.receive_qty) - SUM(COALESCE(si.qty,0)) AS incomplete_stock_qty,
            SUM(CASE WHEN si.roll_stage = 1 THEN COALESCE(si.remaining_qty,0) ELSE 0 END) AS inventory_qty,
            SUM(CASE WHEN si.roll_stage = 2 THEN COALESCE(si.remaining_qty,0) ELSE 0 END) AS stock_qty,
            SUM(COALESCE(si.booking_qty, 0)) AS booking_qty,
            SUM(si.remaining_qty) AS rem_qty,
            SUM(d.receive_qty) AS receive
        ");*/
        $totalsQuery = (clone $baseQuery)->selectRaw("
            GREATEST(SUM(d.receive_qty) - SUM(COALESCE(si.qty,0)), 0) AS incomplete_stock_qty,
            SUM(COALESCE(si.remaining_qty,0)) AS inventory_qty,
            SUM(COALESCE(si.stock_qty,0)) AS stock_qty,
            SUM(COALESCE(si.leftover_qty,0)) AS leftover_qty,
            SUM(COALESCE(si.booking_qty, 0)) AS booking_qty,
            SUM(si.remaining_qty) AS rem_qty,
            SUM(d.receive_qty) AS receive
        ");

        $totals = $totalsQuery->first();

        /* -------------------- STORE IN HAND (FIXED) -------------------- */
        $totals->store_in_hand = 0;

        if (empty($selected)) {
            $totals->store_in_hand = $totals->rem_qty;
        } else {
            if (in_array('incomplete', $selected))
                $totals->store_in_hand += $totals->incomplete_stock_qty;

            if (in_array('inventory', $selected))
                $totals->store_in_hand += ($totals->inventory_qty + $totals->booking_qty);

            if (in_array('stock', $selected))
                $totals->store_in_hand += $totals->stock_qty;

            if (in_array('leftover', $selected))
                $totals->store_in_hand += $totals->leftover_qty;
        }
        // dd($totals);
        // Now build the data query (for listing / display / export)
        $dataQuery = (clone $baseQuery)
            ->select([
                'b.b_id as mr_buyer_b_id','d.order_id',
                'b.b_shortname as buyer',
                's.sup_name as supplier',
                DB::raw('GROUP_CONCAT(DISTINCT g.id SEPARATOR ", ") as gi_ids'),
                DB::raw('GROUP_CONCAT(DISTINCT g.challan_no SEPARATOR ", ") as challan_no'),
                DB::raw('GROUP_CONCAT(DISTINCT g.gate_in_code SEPARATOR ", ") as gate_in_code'),
                DB::raw('GROUP_CONCAT(DISTINCT g.package SEPARATOR ", ") as package'),
                DB::raw('CASE WHEN g.bin_status = 1 THEN false WHEN g.bin_status = 2 THEN true END as is_bin'),
                DB::raw('CASE WHEN d.unit_id = 1 THEN "MBM" WHEN d.unit_id = 2 THEN "CEIL" WHEN d.unit_id = 3 THEN "AQL" END as unit'),
                'c.clr_name',
                'c.clr_addt_name',
                'u.measurement_name',
                'itm.item_name',
                'itm.id as item_id',
                'a.art_name',
                'a.composition',
                'a.construction',
                'o.order_code',
                DB::raw('CASE WHEN o.unit_id = 1 THEN "MBM" WHEN o.unit_id = 2 THEN "CEIL" WHEN o.unit_id = 3 THEN "AQL" END as order_unit'),
                'o2.order_code as gi_order_code',
                'o.order_month',
                'o.order_year',
                'o.order_qty',
                'o.pcd',
                'o.order_delivery_date as ex_factory_date',
                'o.order_type as order_type_id',
                DB::raw("
                    CASE 
                        WHEN o.order_type = 1 THEN 'Bulk'
                        WHEN o.order_type = 2 THEN 'Sample'
                        WHEN o.order_type = 3 THEN 'Combine'
                        WHEN o.order_type = 4 THEN 'Chemical'
                        WHEN o.order_type = 5 THEN 'SMS'
                        WHEN o.order_type = 6 THEN 'Sample Courier'
                        WHEN o.order_type = 7 THEN '2nd Quality'
                        WHEN o.order_type = 8 THEN 'Liability'
                        WHEN o.order_type = 9 THEN 'Excess Quantity'
                        WHEN o.order_type = 10 THEN 'Replenishment'
                        WHEN o.order_type = 99 THEN 'Dummy'
                        ELSE 'Unknown'
                    END as order_type
                "),
                'stl.stl_no',
                'se.se_name as season',
                'po.po_no',
                'pi.pi_no',
                'sz.mr_product_pallete_name',
                'd.size_length',
                'd.brand',
                'tc.tape_color',
                'ss.shade_name',
                'mtb.name as shade_brand_name',
                'tx.tex_name',
                'tx.length as tex_length',
                DB::raw('GROUP_CONCAT(DISTINCT g.receive_date SEPARATOR ", ") as receive_date'),
                DB::raw("DATEDIFF(CURRENT_DATE, g.receive_date) as aging"),  // ensure alias 'aging'
                DB::raw('GROUP_CONCAT(DISTINCT d.barcode SEPARATOR ", ") as barcode'),
                'd.bin_id',
                'bn.name',
                'si.acc_code',
                'cnt.cnt_name',
                DB::raw("'accessories' as report_caregory"),
                DB::raw('CONCAT(
                            d.order_id,"-",
                            IFNULL(itm.id,0),"-",
                            IFNULL(d.art_id,0),"-",
                            IFNULL(d.po_id,0),"-",
                            IFNULL(d.cnt_id,0),"-",
                            IFNULL(d.clr_id,0),"-",
                            IFNULL(d.size_id,0),"-",
                            IFNULL(d.tape_id,0),"-",
                            IFNULL(d.size,0),"-",
                            IFNULL(d.size_length,0),"-",
                            IFNULL(d.shade_id,0),"-",
                            IFNULL(d.tex_id,0),"-",
                            IFNULL(d.brand,0)
                        ) as grp_key'),
                DB::raw('SUM(d.receive_qty) - SUM(COALESCE(si.qty, 0)) as initial_qty'),
                DB::raw('SUM(si.remaining_qty) as rem_qty'),
                DB::raw('SUM(COALESCE(si.remaining_qty, 0)) as inv_qty'),
                DB::raw('SUM(si.booking_qty) as booking_qty'),
                DB::raw('SUM(COALESCE(si.stock_qty, 0)) as stk_qty'),
                DB::raw('SUM(COALESCE(si.leftover_qty, 0)) as leftover_qty'),
                DB::raw('SUM(d.receive_qty) as receive_qty'),
                DB::raw("
                    CONCAT_WS(', ',
                        IF(c.clr_name IS NOT NULL, CONCAT('Color: ', c.clr_name), NULL),
                        IF(d.size_length IS NOT NULL, CONCAT('Size: ', d.size_length), NULL),
                        IF(u.measurement_name IS NOT NULL, CONCAT('Measurement: ', u.measurement_name), NULL),
                        IF(a.art_name IS NOT NULL, CONCAT('Article: ', a.art_name), NULL),
                        IF(stl.stl_no IS NOT NULL, CONCAT('Style: ', stl.stl_no), NULL),
                        IF(mtb.name IS NOT NULL, CONCAT('Shade Brand: ', mtb.name), NULL),
                        IF(tx.tex_name IS NOT NULL, CONCAT('Tex: ', tx.tex_name), NULL),
                        IF(tx.length IS NOT NULL, CONCAT('Tex Length: ', tx.length), NULL)
                    ) AS description
                ")


            ])
            ->whereNotNull('d.barcode')
            /*->groupBy(DB::raw('CONCAT(
                            d.order_id,"-",
                            IFNULL(itm.id,0),"-",
                            IFNULL(d.art_id,0),"-",
                            IFNULL(d.po_id,0),"-",
                            IFNULL(d.cnt_id,0),"-",
                            IFNULL(d.clr_id,0),"-",
                            IFNULL(d.size_id,0),"-",
                            IFNULL(d.tape_id,0),"-",
                            IFNULL(d.size,0),"-",
                            IFNULL(d.size_length,0),"-",
                            IFNULL(d.shade_id,0),"-",
                            IFNULL(d.tex_id,0),"-",
                            IFNULL(d.brand,0)
                        )'));*/
            ->groupBy([
                'd.order_id',
                'itm.id',
                'd.art_id',
                'd.po_id',
                'd.cnt_id',
                'd.clr_id',
                'd.size_id',
                'd.tape_id',
                'd.size',
                'd.size_length',
                'd.shade_id',
                'd.tex_id',
                'd.brand'
            ]);
        if ($selected) {

            $havingParts = [];

            if (in_array('incomplete', $selected)) {
                $havingParts[] = 'SUM(d.receive_qty) - SUM(COALESCE(si.qty,0)) > 0';
            }

            if (in_array('inventory', $selected)) {
                $havingParts[] = 'SUM(COALESCE(si.remaining_qty,0)) > 0';
            }

            if (in_array('stock', $selected)) {
                $havingParts[] = 'SUM(COALESCE(si.stock_qty,0)) > 0';
            }

            if (in_array('leftover', $selected)) {
                $havingParts[] = 'SUM(COALESCE(si.leftover_qty,0)) > 0';
            }

            if ($havingParts) {
                $dataQuery->havingRaw('(' . implode(' OR ', $havingParts) . ')');
            }
        }

        // dd($selected, $dataQuery->get());
        // If it's an export request, return all
        if (request()->input('action') === 'excel') {
            // dd($dataQuery->first());
            $exportData = $dataQuery->get();
            return Excel::download(new AccessoriesGateInToInventoryExport($exportData, $totals), 'accessories-gatein-inventory-report.xlsx');
        }
        $summaryByBuyer = (clone $baseQuery)
            ->selectRaw("
                b.b_id,
                b.b_shortname as name,
                GREATEST(SUM(d.receive_qty) - SUM(COALESCE(si.qty,0)), 0) as in_process,
                SUM(COALESCE(si.remaining_qty,0) + COALESCE(si.booking_qty,0)) as inventory,
                SUM(COALESCE(si.stock_qty,0)) as stock,
                SUM(COALESCE(si.leftover_qty,0)) as leftover,
                SUM(d.receive_qty) as receive
            ")
            ->groupBy('b.b_id','b.b_shortname')
            ->get()
            ->toArray();
        // $allData = $dataQuery->get();  // be cautious if this is very large
        // Paginate data
        $data = $dataQuery->paginate($perPage);

        // Build summary by buyer from the full dataQuery result or paginate depending on what you need

        // $buyerGrouped = $allData->groupBy('mr_buyer_b_id');
        
        // $buyerIds = $buyerGrouped->keys()->all();

        /*$allBuyers = buyer_by_id();
        $summaryByBuyer = [];
        foreach ($buyerIds as $buyerId) {
            $buyerData = $buyerGrouped->get($buyerId, collect());
            $summaryByBuyer[] = [
                'name'       => isset($allBuyers[$buyerId]) ? $allBuyers[$buyerId]->b_shortname : 'N/A',
                'in_process' => max(round($buyerData->sum('initial_qty')), 0),
                'inventory'  => max(round($buyerData->sum('inv_qty') + $buyerData->sum('booking_qty')), 0),
                'stock'      => max(round($buyerData->sum('stk_qty')), 0),
                'leftover'   => max(round($buyerData->sum('leftover_qty')), 0),
                'receive'    => max(round($buyerData->sum('receive_qty')), 0),
            ];
        }*/
        
        // Items & Order Types metadata
        /*$itemIds = $allData->pluck('item_id')->unique()->values()->all();
        $itemsList = DB::table('mr_cat_item')
                    ->select('id as value', 'item_name as label')
                    ->whereIn('id', $itemIds)
                    ->get();*/
        $itemsList = (clone $baseQuery)
            ->selectRaw('DISTINCT itm.id as value, itm.item_name as label')
            ->whereNotNull('itm.id')
            ->get();

        $orderTypeIds = $data->pluck('order_type_id')->unique()->values()->all();
        $orderTypeAttributes = $this->_getOrderTypeAttributes($orderTypeIds);
        // dd($data);
        $endTime = microtime(true);
        $executionTime = $endTime - $startTime;
        return array_merge(
            AccessoriesGateInResource::collection($data)->response()->getData(true),
            [
                'summary'          => $totals,
                'summary_by_buyer' => $summaryByBuyer,
                'items'            => $itemsList,
                'order_types'      => $orderTypeAttributes,
                'prev_request'     => request()->all(),
                'execution_time'   => $executionTime,
            ]
        );
    }

    public function getAccessoriesReportOptimizedOld()
    {
        $start = microtime(true);
        $search = null;
        if (request()->has('search')) {
            $search = gettype(request()->search) == 'string' ? json_decode(request()->search, true) : request()->search;
        }

        Log::debug(print_r($search, true));
        $items = [];
        if (isset(request()->item_ids) && count(request()->item_ids) > 0) {
            // Merge items if their IDs are present in the request
            if (in_array(167, request()->item_ids)) {
                $threadItem = $this->threadIds();
                $items = array_merge($items, $threadItem);
            }
            if (in_array(26, request()->item_ids)) {
                $zipperItem = $this->zipperIds();
                $items = array_merge($items, $zipperItem);
            }
        }
        // dd($items);
        $buyerSearch = request()->has('buyer') && !empty(request()->buyer) ? request()->buyer : null;

        $buyerSearch = !is_null($search) && isset($search['buyer']) && !empty($search['buyer']) ? $search['buyer'] : $buyerSearch;
        $millSearch = !is_null($search) && isset($search['mill']) && !empty($search['mill']) ? $search['mill'] : null;
        $challanSearch = !is_null($search) && isset($search['challan_no']) && !empty($search['challan_no']) ? $search['challan_no'] : null;
        $styleSearch = !is_null($search) && isset($search['style']) && !empty($search['style']) ? $search['style'] : null;
        $poSearch = !is_null($search) && isset($search['po']) && !empty($search['po']) ? $search['po'] : null;
        $orderSearch = !is_null($search) && isset($search['order_code']) && !empty($search['order_code']) ? $search['order_code'] : null;
        $exFtySearch = !is_null($search) && isset($search['ex_fty_date']) && !empty($search['ex_fty_date']) ? $search['ex_fty_date'] : null;
        $orderTypeSearch = !is_null($search) && isset($search['order_type']) && !empty($search['order_type']) ? $search['order_type'] : null;
        $colorSearch = !is_null($search) && isset($search['color']) && !empty($search['color']) ? $search['color'] : null;
        $articleSearch = !is_null($search) && isset($search['article']) && !empty($search['article']) ? $search['article'] : null;
        $shadeSearch = !is_null($search) && isset($search['shade']) && !empty($search['shade']) ? $search['shade'] : null;
        $texSearch = !is_null($search) && isset($search['tex']) && !empty($search['tex']) ? $search['tex'] : null;
        $itemSearch = !is_null($search) && isset($search['item_id']) && !empty($search['item_id']) ? $search['item_id'] : null;
        $piSearch = !is_null($search) && isset($search['pi']) && !empty($search['pi']) ? $search['pi'] : null;
        $pkgSearch = !is_null($search) && isset($search['package']) && !empty($search['package']) ? $search['package'] : null;
        $gateInCodeSearch = !is_null($search) && isset($search['gate_in_code']) && !empty($search['gate_in_code']) ? $search['gate_in_code'] : null;

        $perPage = (request()->has('per_page') && (int)request()->per_page > 0) ? (int)request()->per_page : 10;

        $query = DB::table('mbm_store_inventory.gate_in as g')
            ->select([
                'b.b_id as mr_buyer_b_id',
                'b.b_shortname as buyer',
                's.sup_name as supplier',
                DB::raw('GROUP_CONCAT(DISTINCT g.id SEPARATOR ", ") as gi_ids'),
                DB::raw('GROUP_CONCAT(DISTINCT g.challan_no SEPARATOR ", ") as challan_no'),
                DB::raw('GROUP_CONCAT(DISTINCT g.gate_in_code SEPARATOR ", ") as gate_in_code'),
                DB::raw('GROUP_CONCAT(DISTINCT g.package SEPARATOR ", ") as package'),
                DB::raw('CASE WHEN g.bin_status = 1 THEN false WHEN g.bin_status = 2 THEN true END as is_bin'),
                DB::raw('CASE 
                            WHEN d.unit_id = 1 THEN "MBM"
                            WHEN d.unit_id = 2 THEN "CEIL"
                            WHEN d.unit_id = 3 THEN "AQL"
                        END as unit'),
                'c.clr_name',
                'c.clr_addt_name',
                'u.measurement_name',
                'itm.item_name',
                'itm.id as item_id',
                'a.art_name',
                'a.composition',
                'a.construction',
                'o.order_code',
                // 'o.unit_id as order_unit_id',
                DB::raw('CASE 
                            WHEN o.unit_id = 1 THEN "MBM"
                            WHEN o.unit_id = 2 THEN "CEIL"
                            WHEN o.unit_id = 3 THEN "AQL"
                        END as order_unit'),
                'o2.order_code as gi_order_code',
                "o.order_month",
                "o.order_year",
                "o.order_qty",
                "o.pcd",
                "o.order_delivery_date as ex_factory_date",
                "o.order_type as order_type_id",
                DB::raw("CASE WHEN o.order_type = 1 THEN 'Bulk' 
                    WHEN o.order_type = 2 THEN 'Sample' 
                    WHEN o.order_type = 3 THEN 'Combine' 
                    WHEN o.order_type = 4 THEN 'Chemical' 
                    WHEN o.order_type = 5 THEN 'SMS'
                    WHEN o.order_type = 6 THEN 'Sample Courier'
                    WHEN o.order_type = 7 THEN '2nd Quality'
                    WHEN o.order_type = 8 THEN 'Liability'
                    WHEN o.order_type = 9 THEN 'Excess Quantity'
                    WHEN o.order_type = 10 THEN 'Replenishment'
                    WHEN o.order_type = 99 THEN 'Dummy'
                    END as order_type"),
                'stl.stl_no',
                "se.se_name as season",
                'po.po_no',
                'pi.pi_no',
                'sz.mr_product_pallete_name',
                'd.size_length',
                'd.brand',
                'tc.tape_color',
                'ss.shade_name',
                'tx.tex_name',
                'tx.length as tex_length',
                DB::raw('GROUP_CONCAT(DISTINCT g.receive_date SEPARATOR ", ") as receive_date'),
                DB::raw("DATEDIFF(CURDATE(), g.receive_date) AS aging"),
                DB::raw('GROUP_CONCAT(DISTINCT d.barcode SEPARATOR ", ") as barcode'),
                'd.bin_id',
                'bn.name',
                'si.acc_code',
                'cnt.cnt_name',
                DB::raw('CONCAT(
                            d.order_id,"-",
                            IFNULL(d.garments_qty,0),"-",
                            IFNULL(d.art_id,0),"-",
                            IFNULL(d.po_id,0),"-",
                            IFNULL(d.cnt_id,0),"-",
                            IFNULL(d.clr_id,0),"-",
                            IFNULL(d.size_id,0),"-",
                            IFNULL(d.tape_id,0),"-",
                            IFNULL(d.size,0),"-",
                            IFNULL(d.size_length,0),"-",
                            IFNULL(d.shade_id,0),"-",
                            IFNULL(d.tex_id,0),"-",
                            IFNULL(d.brand,0)
                        ) as grp_key'),
                DB::raw('SUM(d.qty) - SUM(IFNULL(si.qty, 0)) as initial_qty'),
                DB::raw('SUM(CASE WHEN si.roll_stage = 1 THEN COALESCE(si.remaining_qty) ELSE 0 END) as inv_qty'),
                DB::raw('SUM(CASE WHEN si.roll_stage = 2 THEN COALESCE(si.remaining_qty) ELSE 0 END) as stk_qty'),
                DB::raw('SUM(CASE WHEN si.roll_stage = 3 THEN COALESCE(si.remaining_qty) ELSE 0 END) as lft_qty'),
                DB::raw('SUM(si.remaining_qty) as rem_qty'),
                DB::raw('SUM(d.qty) as receive_qty'),
                DB::raw('SUM(d.qty - IFNULL(si.qty, 0)) + SUM(si.remaining_qty) as store_in_hand')
            ])
            ->leftJoin('mbm_store_inventory.gate_in_details as gd', 'gd.gate_in_id', '=', 'g.id')
            ->leftJoin('mbm_store_inventory.st_accessories_details as d', function($join) {
                $join->on('d.gate_in_id', '=', 'g.id')
                    ->on('d.gate_in_details_id', '=', 'gd.id');
            })
            ->leftJoin('mbm_store_inventory.st_accessories_inspection as i', 'i.gi_child_id', '=', 'd.gate_in_details_id')
            ->leftJoin('mbm_store_inventory.st_inventory as si', 'si.acc_code', '=', 'd.barcode')
            ->leftJoin('mr_buyer as b', 'b.b_id', '=', 'g.mr_buyer_b_id')
            ->leftJoin('mr_supplier as s', 's.sup_id', '=', 'g.mr_supplier_id')
            ->leftJoin('mr_material_color as c', 'c.clr_id', '=', 'd.clr_id')
            ->leftJoin('uom as u', 'u.id', '=', 'd.pi_uom_id')
            ->leftJoin('mr_cat_item as itm', 'itm.id', '=', 'd.mr_cat_item_id')
            ->leftJoin('mr_article as a', 'a.id', '=', 'd.art_id')
            ->leftJoin('mr_order_entry as o', 'o.order_id', '=', 'd.order_id')
            ->leftJoin('mr_order_entry as o2', 'o2.order_id', '=', 'd.gi_order_id')
            ->leftJoin('mr_style as stl', 'stl.stl_id', '=', 'd.stl_id')
            ->leftJoin("mr_season as se", "se.se_id", "stl.mr_season_se_id")
            ->leftJoin('mr_purchase_order as po', 'po.po_id', '=', 'd.po_id')
            ->leftJoin('mr_product_size as sz', 'sz.id', '=', 'd.size_id')
            ->leftJoin('mr_tape_color as tc', 'tc.id', '=', 'd.tape_id')
            ->leftJoin('mr_supplier_shades as ss', 'ss.id', '=', 'd.shade_id')
            ->leftJoin('mr_tex_count as tx', 'tx.id', '=', 'd.tex_id')
            ->leftJoin('mr_thread_brand as mtb', 'mtb.id', '=', 'd.brand')
            ->leftJoin('mr_country as cnt', 'cnt.cnt_id', '=', 'd.cnt_id')
            ->leftJoin('mbm_store_inventory.st_bin as bn', 'bn.id', '=', 'd.bin_id')
            ->leftJoin('cm_pi_details as pd', 'pd.id', 'd.cm_pi_details_id')
            ->leftJoin('cm_pi_master as pi', 'pi.id', 'pd.pi_id')
            ->where('g.mr_cat_id', GateIn::ACCESSORIES_GATE_IN)
            // ->where('g.bin_status', 2)
            ->where(function ($query) {
                $query->where('g.bin_status', 2)
                    ->orWhere('g.packing_status', 1);
            })
            ->where('d.unit_id', request()->unit)
            // SEARCH AREA START
            ->when(!is_null($buyerSearch), function ($q) use ($buyerSearch) {
                $q->where('b.b_id', $buyerSearch);
            })
            ->when(!is_null($millSearch), function ($q) use ($millSearch) {
                $q->where('s.sup_id', $millSearch);
            })
            ->when(!is_null($challanSearch), function ($q) use ($challanSearch) {
                $q->where('g.challan_no', 'LIKE', '%'.$challanSearch.'%');
            })
            ->when(!is_null($styleSearch), function ($q) use ($styleSearch) {
                $q->where('stl.stl_no', 'LIKE', '%'.$styleSearch.'%');
            })
            ->when(!is_null($orderSearch), function ($q) use ($orderSearch) {
                $q->where('o.order_code', 'LIKE', '%'.$orderSearch.'%');
            })
            ->when(!is_null($exFtySearch), function ($q) use ($exFtySearch) {
                $q->where('o.order_delivery_date', $exFtySearch);
            })
            ->when(!is_null($orderTypeSearch), function ($q) use ($orderTypeSearch) {
                $q->where('o.order_type', $orderTypeSearch);
            })
            ->when(!is_null($colorSearch), function ($q) use ($colorSearch) {
                $q->where('c.clr_name', 'LIKE', '%'.$colorSearch.'%')->orWhere('c.clr_addt_name', 'LIKE', '%'.$colorSearch.'%');
            })
            ->when(!is_null($articleSearch), function ($q) use ($articleSearch) {
                $q->where('a.art_name', 'LIKE', '%'.$articleSearch.'%');
            })
            ->when(!is_null($poSearch), function ($q) use ($poSearch) {
                $q->where('po.po_no', 'LIKE', '%'.$poSearch.'%');
            })
            ->when(!is_null($shadeSearch), function ($q) use ($shadeSearch) {
                $q->where('ss.shade_name', 'LIKE', '%'.$shadeSearch.'%');
            })
            ->when(!is_null($texSearch), function ($q) use ($texSearch) {
                $q->where('tx.tex_name', 'LIKE', '%'.$texSearch.'%');
            })
            ->when(!is_null($itemSearch), function ($q) use ($itemSearch) {
                $q->where('itm.id', $itemSearch);
            })
            ->when(!empty($items), function ($q) use ($items) {
                $q->whereIn('itm.id', $items);
            })
            ->when(!is_null($piSearch), function ($q) use ($piSearch) {
                $q->where('pi.pi_no', 'LIKE', '%'.$piSearch.'%');
            })
            ->when(!is_null($pkgSearch), function ($q) use ($pkgSearch) {
                $q->where('g.package', $pkgSearch);
            })
            ->when(!is_null($gateInCodeSearch), function ($q) use ($gateInCodeSearch) {
                $q->where('g.gate_in_code', $gateInCodeSearch);
            })
            // SEARCH AREA END
            // FILTER START
            ->when(request()->has('report_type') && request()->report_type == self::REPORT_TYPE_LIABILITY, function ($q) {
                $q->where("o.order_type", OrderEntry::ORDER_TYPE_LIABILITY);
            })
            ->when(request()->has('report_type') && request()->report_type == self::REPORT_TYPE_SMS, function ($q) {
                $q->where("o.order_type", OrderEntry::ORDER_TYPE_SMS);
            })
            ->when(request()->report_type == FabricColorRoll::REPORT_TYPE_SAMPLE, function ($q) {
                $q->where('g.pi_type', 1);
            })
            ->when(request()->report_type == FabricColorRoll::REPORT_TYPE_BULK, function ($q) {
                $q->whereNotIn('g.pi_type', [1]);
            })
            // FILTER END
            ->whereNotNull('d.barcode')
            ->groupBy('grp_key');
        // Clone the query before paginate
        $allData = $query->get();
        // dd($allData);
        $totals = DB::table(DB::raw("({$query->toSql()}) as sub"))
            ->mergeBindings($query)
            ->selectRaw("
                SUM(initial_qty) as incomplete_stock_qty,
                SUM(inv_qty) as inventory_qty,
                SUM(stk_qty) as stock_qty,
                SUM(receive_qty) as receive, 
                SUM(initial_qty) + SUM(rem_qty) as store_in_hand
            ")
            ->first();

        if (request()->has('action') && request()->action == 'excel') {
            return Excel::download(new AccessoriesGateInToInventoryExport($allData, $totals), 'accessories-gatein-inventory-report.xlsx');
        }

        $buyerIds = null_clean_array($allData->pluck('mr_buyer_b_id')->unique()->toArray());

        $buyerGroupedData = $allData->groupBy('mr_buyer_b_id');

        $summary_by_buyer = [];
        $alBuyers = buyer_by_id();
        foreach ($buyerIds as $buyerId) {
            $buyerData = isset($buyerGroupedData[$buyerId]) ? $buyerGroupedData[$buyerId] : collect();

            $summary_by_buyer[] = [
                'name'        => isset($alBuyers[$buyerId]) ? $alBuyers[$buyerId]->b_shortname : 'N/A',
                'in_process'  => round($buyerData->sum('initial_qty')),
                'inventory'   => round($buyerData->sum('inv_qty')),
                'stock'       => round($buyerData->sum('stk_qty')),
                'receive'     => round($buyerData->sum('receive_qty')),
            ];
        }

        // Collect unique itemIds & orderTypes
        $itemIds = $allData->pluck('item_id')->unique()->values()->toArray();
        $items   = DB::table("mr_cat_item")
                        ->select("id as value", "item_name as label")
                        ->whereIn("id", $itemIds)
                        ->get();

        $orderTypes = null_clean_array($allData->pluck('order_type_id')->unique()->values()->toArray());
        $orderTypesAttributes = $this->_getOrderTypeAttributes($orderTypes);
        // Now paginate (original query)
        $data = $query->paginate($perPage);
        // dd($items, $orderTypesAttributes);

        $end = microtime(true); // End time
        $executionTime = $end - $start; // Time in seconds

        return array_merge(
            AccessoriesGateInResource::collection($data)->response()->getData(true),
            [
                'summary'           => $totals,
                'summary_by_buyer'  => $summary_by_buyer,
                'items'             => $items,
                'order_types'       => $orderTypesAttributes,
                'prev_request'      => request()->all(),
                'execution_time'    => $executionTime // Time in seconds
            ]
        );
    }

    public function merchRollMoves()
    {
        $data = json_decode(request()->data, true);
        $data['gi_ids'] = explode(",", $data['gi_ids']);

        $source = request()->from;
        $destination = request()->to;
        DB::beginTransaction();
        try {
            $operationId = Str::uuid();
            // ------------------------------
            // INPROCESS <-> LIABILITY
            // ------------------------------

            if ($source === 'inprocess' && $destination === 'liability') {
                // dd('here');
                $initialQuery = DB::table("mbm_store_inventory.fabric_color_rolls as f")
                    ->leftJoin("mbm_store_inventory.st_inventory as i", "i.roll", "=", "f.roll_no")
                    ->whereNull("i.roll")
                    ->whereIn("f.gi_id", $data['gi_ids'])
                    ->where(function ($q) use ($data) {
                        $q->where(function ($q2) use ($data) {
                            $q2->whereNotNull("f.order_id")
                            ->where("f.order_id", $data['order_id']);
                        })
                        ->orWhere(function ($q2) use ($data) {
                            $q2->whereNull("f.order_id")
                            ->where("f.gi_order_id", $data['order_id']);
                        });
                    })
                    ->where("f.aw_clr_id", $data['clr_id'])
                    ->where("f.art_id", $data['article_id'])
                    ->where("f.item_id", $data['item_id'])
                    ->where("f.unit_id", $data['unit_id'])
                    ->select("f.*") // explicitly select
                    ->get();

                $ids = $initialQuery->pluck("id");

                // dd($ids);

                if ($ids->isNotEmpty()) {
                    DB::table("mbm_store_inventory.fabric_color_rolls")
                        ->whereIn("id", $ids)
                        ->update(['is_liability' => true]);
                }

                $mutateQuery = DB::table("mbm_store_inventory.fabric_color_rolls as f")
                    ->leftJoin("mbm_store_inventory.st_inventory as i", "i.roll", "=", "f.roll_no")
                    ->whereNull("i.roll")
                    ->whereIn("f.gi_id", $data['gi_ids'])
                    ->where(function ($q) use ($data) {
                        $q->where(function ($q2) use ($data) {
                            $q2->whereNotNull("f.order_id")
                            ->where("f.order_id", $data['order_id']);
                        })
                        ->orWhere(function ($q2) use ($data) {
                            $q2->whereNull("f.order_id")
                            ->where("f.gi_order_id", $data['order_id']);
                        });
                    })
                    ->where("f.aw_clr_id", $data['clr_id'])
                    ->where("f.art_id", $data['article_id'])
                    ->where("f.item_id", $data['item_id'])
                    ->where("f.unit_id", $data['unit_id'])
                    ->select("f.*") // explicitly select
                    ->get();

                TableActivityLog::createLog($operationId, FabricColorRoll::class, 'Roll', 'Roll', $mutateQuery->keyBy('id'), $initialQuery->keyBy('id'), 'roll_no', ['description' => 'Inprocess rolls marked as liability.']);
            }

            // if ($source === 'liability' && $destination === 'inprocess') {
                
            //     DB::table("mbm_store_inventory.fabric_color_rolls as f")
            //         ->whereIn("f.gi_id", $data['gi_ids'])
            //         ->where(function ($q) use ($data) {
            //             $q->where(function ($q2) use ($data) {
            //                 $q2->whereNotNull("f.order_id")
            //                 ->where("f.order_id", $data['order_id']);
            //             })
            //             ->orWhere(function ($q2) use ($data) {
            //                 $q2->whereNull("f.order_id")
            //                 ->where("f.gi_order_id", $data['order_id']);
            //             });
            //         })
            //         ->where("f.aw_clr_id", $data['clr_id'])
            //         ->where("f.art_id", $data['article_id'])
            //         ->where("f.item_id", $data['item_id'])
            //         ->where("f.unit_id", $data['unit_id'])
            //         ->update(['is_liability' => false]);
            // }

            // ------------------------------
            // INVENTORY / STOCK / LEFTOVER -> LIABILITY
            // ------------------------------
            if (in_array($source, ['inventory', 'stock', 'leftover']) && $destination === 'liability') {
                $rolls = DB::table("mbm_store_inventory.st_inventory as i")
                    ->select("i.roll")
                    ->whereIn("i.gate_in_id", $data['gi_ids'])
                    ->where("i.order_id", $data['order_id'])
                    ->where("i.clr_id", $data['clr_id'])
                    ->where("i.art_id", $data['article_id'])
                    ->where("i.item_id", $data['item_id'])
                    ->where("i.unit_id", $data['unit_id'])
                    ->when($source == 'inventory', function ($q) {
                        $q->where("i.roll_stage", 1);
                    })
                    ->when($source == 'stock', function ($q) {
                        $q->where("i.roll_stage", 2);
                    })
                    ->when($source == 'leftover', function ($q) {
                        $q->where("i.roll_stage", 3);
                    })
                    ->pluck("i.roll");

                $initialQuery = DB::table("mbm_store_inventory.fabric_color_rolls as f")->whereIn("roll_no", $rolls)
                ->select("f.*")
                ->get();

                if ($rolls->isNotEmpty()) {
                    DB::table("mbm_store_inventory.fabric_color_rolls as f")
                        ->whereIn("f.roll_no", $rolls)
                        ->update(['is_liability' => true]);
                }

                $mutateQuery = DB::table("mbm_store_inventory.fabric_color_rolls as f")->whereIn("roll_no", $rolls)
                ->select("f.*")
                ->get();

                TableActivityLog::createLog($operationId, FabricColorRoll::class, 'Roll', 'Roll', $mutateQuery->keyBy('id'), $initialQuery->keyBy('id'), 'roll_no', ['description' => $source . ' rolls marked as liability.']);
            }

            // Define allowed transitions and the resulting roll_stage
            $stageMap = [
                'inventory' => 1,
                'stock'     => 2,
                'leftover'  => 3,
            ];

            $transitions = [
                'inventory' => ['stock' => 2, 'leftover' => 3],
                'stock'     => ['inventory' => 1, 'leftover' => 3],
                'leftover'  => ['inventory' => 1, 'stock' => 2],
            ];

            if (isset($transitions[$source][$destination])) {
                $currentStage = $stageMap[$source];       // numeric current stage
                $newRollStage = $transitions[$source][$destination]; // numeric target stage

                $initialQuery = DB::table("mbm_store_inventory.st_inventory as i")
                    ->whereIn("i.gate_in_id", $data['gi_ids'])
                    ->where("i.order_id", $data['order_id'])
                    ->where("i.clr_id", $data['clr_id'])
                    ->where("i.art_id", $data['article_id'])
                    ->where("i.item_id", $data['item_id'])
                    ->where("i.unit_id", $data['unit_id'])
                    ->where("roll_stage", $currentStage)
                    ->select("i.*")
                    ->get();

                $rolls = $initialQuery->pluck("roll");

                // STOCK TABLE
                $initialStocks = DB::table("mbm_store_inventory.st_stocks as s")
                    ->where("s.order_id", $data['order_id'])
                    ->where("s.clr_id", $data['clr_id'])
                    ->where("s.art_id", $data['article_id'])
                    ->where("s.item_id", $data['item_id'])
                    ->where("s.unit_id", $data['unit_id'])
                    ->select("s.id", "s.qty", "s.leftover_qty", "s.stock")
                    ->get();
                
                $incrementDecrementAmount = $initialQuery->sum('remaining_qty');

                // map roll_stage to stock columns
                $stageColumns = [
                    1 => 'qty',
                    2 => 'stock',
                    3 => 'leftover_qty',
                ];

                $decrementColumn = $stageColumns[$currentStage];
                $incrementColumn = $stageColumns[$newRollStage];

                // UPDATE THE STOCK TABLE
                $stockRow = $initialStocks->first();
                DB::table("mbm_store_inventory.st_stocks as s")->where("s.id", $stockRow->id)->update([
                    $decrementColumn => $stockRow->{$decrementColumn} - $incrementDecrementAmount,
                    $incrementColumn => $stockRow->{$incrementColumn} + $incrementDecrementAmount
                ]);

                $mutateStocks = DB::table("mbm_store_inventory.st_stocks as s")
                    ->where("s.order_id", $data['order_id'])
                    ->where("s.clr_id", $data['clr_id'])
                    ->where("s.art_id", $data['article_id'])
                    ->where("s.item_id", $data['item_id'])
                    ->where("s.unit_id", $data['unit_id'])
                    ->select("s.id", "s.qty", "s.leftover_qty", "s.stock")
                    ->get();

                if ($rolls->isNotEmpty()) {
                    DB::table("mbm_store_inventory.st_inventory as i")
                        ->whereIn("i.roll", $rolls)
                        ->update(['roll_stage' => $newRollStage]);
                }

                $mutateQuery = DB::table("mbm_store_inventory.st_inventory as i")
                        ->whereIn("i.roll", $rolls)
                        ->select("i.*")
                        ->get();

                TableActivityLog::createLog($operationId, StInventory::class, 'Inventory', 'Roll', $mutateQuery->keyBy('id'), $initialQuery->keyBy('id'), 'roll', ['description' => $source . ' rolls marked as ' . $destination . '.']);

                TableActivityLog::createLog($operationId, StStocks::class, 'Stock', 'Roll', $mutateStocks, $initialStocks, 'id', ['description' => 'Stock updated due to ' . $source . ' rolls marked as ' . $destination . '.']);
            }

            // ------------------------------
            // INVENTORY / STOCK / LEFTOVER -> INPROCESS
            // ------------------------------

            if (in_array($source, ['inventory', 'stock', 'leftover']) && $destination === 'inprocess') {
                // DB::table("mbm_store_inventory.st_inventory as i")
                //     ->whereIn("i.gate_in_id", $data['gi_ids'])
                //     ->where("i.order_id", $data['order_id'])
                //     ->where("i.clr_id", $data['clr_id'])
                //     ->where("i.art_id", $data['article_id'])
                //     ->where("i.item_id", $data['item_id'])
                //     ->where("i.unit_id", $data['unit_id'])
                //     ->delete();
            }

            // ------------------------------
            // INPROCESS -> INVENTORY / STOCK / LEFTOVER
            // ------------------------------

            if ($source === 'inprocess' && in_array($destination, ['inventory', 'stock', 'leftover'])) {
                // 
            }

            // ------------------------------
            // LIABILITY -> INVENTORY / STOCK / LEFTOVER
            // ------------------------------

            if ($source === 'liability' && $destination === 'usable') {
                
                $initialQuery = DB::table("mbm_store_inventory.fabric_color_rolls as f")
                    ->leftJoin("mbm_store_inventory.st_inventory as i", "i.roll", "=", "f.roll_no")
                    // ->whereNull("i.roll")
                    ->whereIn("f.gi_id", $data['gi_ids'])
                    ->where(function ($q) use ($data) {
                        $q->where(function ($q2) use ($data) {
                            $q2->whereNotNull("f.order_id")
                            ->where("f.order_id", $data['order_id']);
                        })
                        ->orWhere(function ($q2) use ($data) {
                            $q2->whereNull("f.order_id")
                            ->where("f.gi_order_id", $data['order_id']);
                        });
                    })
                    ->where("f.aw_clr_id", $data['clr_id'])
                    ->where("f.art_id", $data['article_id'])
                    ->where("f.item_id", $data['item_id'])
                    ->where("f.unit_id", $data['unit_id'])
                    ->select("f.*") // explicitly select
                    ->get();

                // dd($initialQuery);

                $ids = $initialQuery->pluck("id");

                if ($ids->isNotEmpty()) {
                    DB::table("mbm_store_inventory.fabric_color_rolls")
                        ->whereIn("id", $ids)
                        ->where('is_liability', true)
                        ->update(['is_liability' => false]);
                }

                $mutateQuery = DB::table("mbm_store_inventory.fabric_color_rolls as f")
                    ->leftJoin("mbm_store_inventory.st_inventory as i", "i.roll", "=", "f.roll_no")
                    // ->whereNull("i.roll")
                    ->whereIn("f.gi_id", $data['gi_ids'])
                    ->where(function ($q) use ($data) {
                        $q->where(function ($q2) use ($data) {
                            $q2->whereNotNull("f.order_id")
                            ->where("f.order_id", $data['order_id']);
                        })
                        ->orWhere(function ($q2) use ($data) {
                            $q2->whereNull("f.order_id")
                            ->where("f.gi_order_id", $data['order_id']);
                        });
                    })
                    ->where("f.aw_clr_id", $data['clr_id'])
                    ->where("f.art_id", $data['article_id'])
                    ->where("f.item_id", $data['item_id'])
                    ->where("f.unit_id", $data['unit_id'])
                    ->select("f.*") // explicitly select
                    ->get();

                TableActivityLog::createLog($operationId, FabricColorRoll::class, 'Roll', 'Roll', $mutateQuery->keyBy('id'), $initialQuery->keyBy('id'), 'roll_no', ['description' => 'Liability rolls marked as usable.']);

                // DB::table("mbm_store_inventory.fabric_color_rolls as f")
                //     ->whereIn("f.gi_id", $data['gi_ids'])
                //     ->where(function ($q) use ($data) {
                //         $q->where(function ($q2) use ($data) {
                //             $q2->whereNotNull("f.order_id")
                //             ->where("f.order_id", $data['order_id']);
                //         })
                //         ->orWhere(function ($q2) use ($data) {
                //             $q2->whereNull("f.order_id")
                //             ->where("f.gi_order_id", $data['order_id']);
                //         });
                //     })
                //     ->where("f.aw_clr_id", $data['clr_id'])
                //     ->where("f.art_id", $data['article_id'])
                //     ->where("f.item_id", $data['item_id'])
                //     ->where("f.unit_id", $data['unit_id'])
                //     ->update(['is_liability' => false]);

                // // Insert into inventory/stock/leftover
                // $rolls = DB::table("mbm_store_inventory.fabric_color_rolls as f")
                //     ->whereIn("f.gi_id", $data['gi_ids'])
                //     ->where("f.order_id", $data['order_id'])
                //     ->where("f.aw_clr_id", $data['clr_id'])
                //     ->where("f.art_id", $data['article_id'])
                //     ->where("f.item_id", $data['item_id'])
                //     ->where("f.unit_id", $data['unit_id'])
                //     ->get();

                // foreach ($rolls as $r) {
                //     DB::table("mbm_store_inventory.st_inventory")->insert([
                //         'gate_in_id'    => $r->gi_id,
                //         'order_id'      => $r->order_id,
                //         'clr_id'        => $r->aw_clr_id,
                //         'art_id'        => $r->art_id,
                //         'item_id'       => $r->item_id,
                //         'unit_id'       => $r->unit_id,
                //         'roll'          => $r->roll_no,
                //         'remaining_qty' => $r->inv_yds,
                //         'roll_stage'    => $destination === 'inventory' ? 1 : ($destination === 'stock' ? 2 : 3),
                //         'issued_qty'    => 0,
                //     ]);
                // }
            }

            DB::commit();
        
            // ------------------------------
            // FINAL QUERY
            // ------------------------------

            $result = DB::table("mbm_store_inventory.fabric_color_rolls as f")
                ->select(
                    DB::raw("GROUP_CONCAT(DISTINCT f.gi_id SEPARATOR ', ') as gi_ids"),
                    "o.order_id",
                    "o.order_code",
                    "f.aw_clr_id as clr_id",
                    "f.aw_clr_name as color",
                    "a.id as article_id",
                    "a.art_name as article",
                    "itm.id as item_id",
                    "itm.item_name as item",
                    "f.unit_id",
                    DB::raw("null as selected"),

                    // Inprocess → only rolls missing from st_inventory
                    DB::raw("SUM(CASE WHEN i.roll IS NULL AND f.is_liability = false AND f.roll_type IN (1,2,3) THEN COALESCE(NULLIF(f.act_yds,0), f.inv_yds) ELSE 0 END) as inprocess_qty"),
                    DB::raw("COUNT(CASE WHEN i.roll IS NULL AND f.is_liability = false AND f.roll_type IN (1,2,3) THEN 1 END) as inprocess_rolls"),

                    // Claimed (still from rolls in process, roll_type=2)
                    DB::raw("SUM(CASE WHEN i.roll IS NULL AND f.roll_type = 2 THEN COALESCE(NULLIF(f.act_yds,0), f.inv_yds) ELSE 0 END) as claimed_qty"),
                    DB::raw("COUNT(CASE WHEN i.roll IS NULL AND f.roll_type = 2 THEN 1 END) as claimed_rolls"),

                    // Liability → regardless of st_inventory
                    DB::raw("SUM(CASE WHEN f.is_liability = true THEN COALESCE(NULLIF(f.act_yds,0), f.inv_yds) ELSE 0 END) as liability_qty"),
                    DB::raw("COUNT(CASE WHEN f.is_liability = true THEN 1 END) as liability_rolls"),

                    // Inventory / Stock / Leftover → only rolls present in st_inventory
                    DB::raw("SUM(CASE WHEN i.roll IS NOT NULL AND f.is_liability = false AND i.roll_stage = 1 THEN i.remaining_qty ELSE 0 END) as inventory_qty"),
                    DB::raw("COUNT(CASE WHEN i.roll IS NOT NULL AND f.is_liability = false AND i.roll_stage = 1 THEN 1 END) as inventory_rolls"),

                    DB::raw("SUM(CASE WHEN i.roll IS NOT NULL AND f.is_liability = false AND i.roll_stage = 2 THEN i.remaining_qty ELSE 0 END) as stock_qty"),
                    DB::raw("COUNT(CASE WHEN i.roll IS NOT NULL AND f.is_liability = false AND i.roll_stage = 2 THEN 1 END) as stock_rolls"),

                    DB::raw("SUM(CASE WHEN i.roll IS NOT NULL AND f.is_liability = false AND i.roll_stage = 3 THEN i.remaining_qty ELSE 0 END) as leftover"),
                    DB::raw("COUNT(CASE WHEN i.roll IS NOT NULL AND f.is_liability = false AND i.roll_stage = 3 THEN 1 END) as leftover_rolls"),

                    // Issued rolls (only from inventory records)
                    DB::raw("SUM(CASE WHEN i.roll IS NOT NULL THEN i.issued_qty ELSE 0 END) as issue"),
                    DB::raw("COUNT(CASE WHEN i.roll IS NOT NULL AND i.issued_qty > 0 THEN 1 END) as issue_rolls")
                )
                ->leftJoin("mbm_store_inventory.st_inventory as i", function ($join) {
                    $join->on("i.roll", "=", "f.roll_no")
                        ->on("i.gate_in_id", "=", "f.gi_id");
                })
                ->leftJoin('mr_order_entry as o', function ($join) {
                    $join->on(function ($q) {
                        $q->whereRaw('f.order_id IS NOT NULL AND f.order_id = o.order_id')
                        ->orWhereRaw('f.order_id IS NULL AND f.gi_order_id = o.order_id');
                    });
                })
                ->leftJoin('mr_article as a', 'a.id', 'f.art_id')
                ->leftJoin('mr_cat_item as itm', 'itm.id', 'f.item_id')
                ->whereIn("f.gi_id", $data['gi_ids'])
                ->where(function ($q) use ($data) {
                    $q->where(function ($q2) use ($data) {
                        $q2->whereNotNull("f.order_id")
                            ->where("f.order_id", $data['order_id']);
                    })
                    ->orWhere(function ($q2) use ($data) {
                        $q2->whereNull("f.order_id")
                            ->where("f.gi_order_id", $data['order_id']);
                    });
                })
                ->where('f.aw_clr_id', $data['clr_id'])
                ->where('f.art_id', $data['article_id'])
                ->where('f.item_id', $data['item_id'])
                ->where('f.unit_id', $data['unit_id'])
                ->get();

            return response()->json([
                'data'    => $result,
                'message' => "Rolls are moved from $source to $destination",
                'status'  => "success"
            ]);
        } catch (Exception $ex) {
            DB::rollBack();

            return response()->json(['message' => $ex->getMessage(), 'status' => 'error'], 400);
        }
    }


    public function getInformationForMerchendiserAction()
    {
        $orderId = request()->order_id;

        $data = DB::table("mbm_store_inventory.fabric_color_rolls as f")
            ->select(
                DB::raw("GROUP_CONCAT(DISTINCT f.gi_id SEPARATOR ', ') as gi_ids"),
                "o.order_id",
                "o.order_code",
                "f.aw_clr_id as clr_id",
                "f.aw_clr_name as color",
                "a.id as article_id",
                "a.art_name as article",
                "itm.id as item_id",
                "itm.item_name as item",
                "f.unit_id",
                DB::raw("null as selected"),

                // Inprocess → only rolls missing from st_inventory
                DB::raw("SUM(CASE WHEN i.roll IS NULL AND f.is_liability = false AND f.roll_type IN (1,2,3) THEN COALESCE(NULLIF(f.act_yds,0), f.inv_yds) ELSE 0 END) as inprocess_qty"),
                DB::raw("COUNT(CASE WHEN i.roll IS NULL AND f.is_liability = false AND f.roll_type IN (1,2,3) THEN 1 END) as inprocess_rolls"),

                // Claimed (still from rolls in process, roll_type=2)
                DB::raw("SUM(CASE WHEN i.roll IS NULL AND f.roll_type = 2 THEN COALESCE(NULLIF(f.act_yds,0), f.inv_yds) ELSE 0 END) as claimed_qty"),
                DB::raw("COUNT(CASE WHEN i.roll IS NULL AND f.roll_type = 2 THEN 1 END) as claimed_rolls"),

                // Liability → regardless of st_inventory
                DB::raw("SUM(CASE WHEN f.is_liability = true THEN COALESCE(NULLIF(f.act_yds,0), f.inv_yds) ELSE 0 END) as liability_qty"),
                DB::raw("COUNT(CASE WHEN f.is_liability = true THEN 1 END) as liability_rolls"),

                // Inventory / Stock / Leftover → only rolls present in st_inventory
                DB::raw("SUM(CASE WHEN i.roll IS NOT NULL AND f.is_liability = false AND i.roll_stage = 1 THEN i.remaining_qty ELSE 0 END) as inventory_qty"),
                DB::raw("COUNT(CASE WHEN i.roll IS NOT NULL AND f.is_liability = false AND i.roll_stage = 1 THEN 1 END) as inventory_rolls"),

                DB::raw("SUM(CASE WHEN i.roll IS NOT NULL AND f.is_liability = false AND i.roll_stage = 2 THEN i.remaining_qty ELSE 0 END) as stock_qty"),
                DB::raw("COUNT(CASE WHEN i.roll IS NOT NULL AND f.is_liability = false AND i.roll_stage = 2 THEN 1 END) as stock_rolls"),

                DB::raw("SUM(CASE WHEN i.roll IS NOT NULL AND f.is_liability = false AND i.roll_stage = 3 THEN i.remaining_qty ELSE 0 END) as leftover"),
                DB::raw("COUNT(CASE WHEN i.roll IS NOT NULL AND f.is_liability = false AND i.roll_stage = 3 THEN 1 END) as leftover_rolls"),

                // Issued rolls (only from inventory records)
                DB::raw("SUM(CASE WHEN i.roll IS NOT NULL THEN i.issued_qty ELSE 0 END) as issue"),
                DB::raw("COUNT(CASE WHEN i.roll IS NOT NULL AND i.issued_qty > 0 THEN 1 END) as issue_rolls")
            )
            ->leftJoin("mbm_store_inventory.st_inventory as i", "i.roll", "f.roll_no")
            ->leftJoin('mr_order_entry as o', function ($join) {
                $join->on(function ($query) {
                    $query->whereRaw('f.order_id IS NOT NULL AND f.order_id = o.order_id')
                        ->orWhereRaw('f.order_id IS NULL AND f.gi_order_id = o.order_id');
                });
            })
            ->leftJoin('mr_article as a', 'a.id', 'f.art_id')
            ->leftJoin('mr_cat_item as itm', 'itm.id', 'f.item_id')
            ->whereIn("f.gi_id", request()->gi_ids)
            ->where(function ($q) use ($orderId) {
                $q->where(function ($q2) use ($orderId) {
                    $q2->whereNotNull("f.order_id")
                        ->where("f.order_id", $orderId);
                })
                ->orWhere(function ($q2) use ($orderId) {
                    $q2->whereNull("f.order_id")
                        ->where("f.gi_order_id", $orderId);
                });
            })
            ->where('f.aw_clr_id', request()->clr_id)
            ->where('f.art_id', request()->art_id)
            ->where('f.item_id', request()->item_id)
            ->where('f.unit_id', request()->unit_id)
            ->get();
            
        return response()->json($data);
    }

    public function getFabricSummaryDetailsAsRoll()
    {
        if (request()->has('type') && in_array(request()->type, ['inprocess', 'non_qc_inv'])) {
            $rows = DB::table("mbm_store_inventory.fabric_color_rolls as f")
                ->select(
                    "f.roll_no as roll", 
                    "f.sup_roll_no as supplier_roll", 
                    "mo.order_code as order", 
                    "st.stl_no as style",
                    "f.aw_clr_name as color", 
                    "a.art_name as article", 
                    "i.item_name as item",
                    "gi.challan_no as challan",
                    "gi.package",
                    "gi.receive_date",
                    DB::raw("DATEDIFF(CURDATE(), gi.receive_date) AS aging"),
                    DB::raw("NULL as additional_aging"),
                    DB::raw("COALESCE(NULLIF(f.act_yds, 0), f.inv_yds) as qty")
                )
                ->leftJoin("mbm_store_inventory.gate_in as gi", "gi.id", "f.gi_id")
                ->leftJoin("mbm_store_inventory.gate_in_details as gid", "gid.id", "f.gi_child_id")
                ->leftJoin("mr_order_entry as mo", DB::raw("COALESCE(f.order_id, f.gi_order_id)"), "=", "mo.order_id")
                ->leftJoin("mr_style as st", "st.stl_id", "mo.mr_style_stl_id")
                ->leftJoin("mr_cat_item as i", function ($join) {
                    $join->on(DB::raw("IF(gid.id IS NOT NULL, gid.mr_cat_item_id, f.item_id)"), '=', 'i.id');
                })
                ->leftJoin("mr_article as a", "a.id", "f.art_id")
                ->leftJoin("mr_material_color as clr", "clr.clr_id", "f.aw_clr_id")
                ->leftJoin("mbm_store_inventory.st_inventory as inv", "inv.roll", "f.roll_no")
                ->where('f.gi_id', request()->gi_id)
                ->where(function ($sub) {
                    $sub->whereIn('f.order_id', (array) request()->order_id)
                        ->orWhereIn('f.gi_order_id', (array) request()->order_id);
                })
                ->where('f.aw_clr_id', request()->clr_id)
                ->where('f.art_id', request()->art_id)
                ->where('f.item_id', request()->item_id)
                ->where('f.unit_id', request()->unit_id)
                ->when(request()->type == 'inprocess', function ($q) {
                    $q->where('f.is_headcut', false);
                })
                ->when(request()->type == 'non_qc_inv', function ($q) {
                    $q->where('f.is_headcut', true);
                })
                ->where('f.is_liability', false)
                ->whereIn('f.roll_type', [1,2,3])
                ->whereNull('inv.qty')
                ->get();

            $totalQty = $rows->sum('qty');

            $rows->prepend((object)[
                'roll' => null,
                'supplier_roll' => null,
                'order' => null,
                'style' => null,
                'color' => null,
                'article' => null,
                'item' => null,
                'challan' => null,
                'package' => null,
                'receive_date' => null,
                'aging' => null,
                'additional_aging' => null,
                'qty' => $totalQty,
            ]);

            return $rows;
        }

        if (request()->has('type') && in_array(request()->type, ['inventory', 'stock', 'leftover'])) {
            $rows = DB::table("mbm_store_inventory.fabric_color_rolls as f")
                ->select(
                    "f.roll_no as roll", 
                    "f.sup_roll_no as supplier_roll", 
                    "mo.order_code as order", 
                    "st.stl_no as style",
                    "f.aw_clr_name as color", 
                    "a.art_name as article", 
                    "i.item_name as item",
                    "gi.challan_no as challan",
                    "gi.package",
                    "gi.receive_date",
                    DB::raw("MAX(f.updated_at) as updated_at"),
                    DB::raw("DATEDIFF(CURDATE(), gi.receive_date) AS aging"),
                    DB::raw("
                        CASE 
                            WHEN MAX(f.order_id) IS NOT NULL 
                                 AND (
                                     MAX(f.gi_order_id) IS NULL 
                                     OR f.gi_order_id = '' 
                                     OR MAX(f.order_id) <> COALESCE(MAX(f.gi_order_id), 0)
                                 )
                            THEN DATEDIFF(CURDATE(), MAX(f.updated_at))
                            ELSE NULL
                        END AS additional_aging
                    "),
                    DB::raw("inv.remaining_qty as qty")
                )
                ->leftJoin("mbm_store_inventory.st_inventory as inv", "inv.roll", "f.roll_no")
                ->leftJoin("mbm_store_inventory.gate_in as gi", "gi.id", "f.gi_id")
                ->leftJoin("mbm_store_inventory.gate_in_details as gid", "gid.id", "f.gi_child_id")
                ->leftJoin("mr_order_entry as mo", "inv.order_id", "=", "mo.order_id")
                ->leftJoin("mr_style as st", "st.stl_id", "mo.mr_style_stl_id")
                ->leftJoin("mr_cat_item as i", function ($join) {
                    $join->on(DB::raw("IF(gid.id IS NOT NULL, gid.mr_cat_item_id, f.item_id)"), '=', 'i.id');
                })
                ->leftJoin("mr_article as a", "a.id", "inv.art_id")
                ->leftJoin("mr_material_color as clr", "clr.clr_id", "inv.clr_id")
                ->whereIn('f.gi_id', explode(',', request()->gi_id))
                ->where(function ($sub) {
                    $sub->whereIn('inv.order_id', (array) request()->order_id);
                })
                ->where('inv.clr_id', request()->clr_id)
                ->where('inv.art_id', request()->art_id)
                ->where('inv.item_id', request()->item_id)
                ->where('inv.unit_id', request()->unit_id)
                ->where('f.is_liability', false)
                ->when(request()->type == 'inventory', function ($q) {
                    $q->where('inv.roll_stage', 1);
                })
                ->when(request()->type == 'stock', function ($q) {
                    $q->where('inv.roll_stage', 2);
                })
                ->when(request()->type == 'leftover', function ($q) {
                    $q->where('inv.roll_stage', 3);
                })
                ->whereNotNull('inv.qty')->where('inv.remaining_qty', '>', 0)
                ->groupBy("inv.roll")
                ->get();

            $totalQty = $rows->sum('qty');

            $rows->prepend((object)[
                'roll' => null,
                'supplier_roll' => null,
                'order' => null,
                'style' => null,
                'color' => null,
                'article' => null,
                'item' => null,
                'challan' => null,
                'package' => null,
                'receive_date' => null,
                'aging' => null,
                'additional_aging' => null,
                'qty' => $totalQty,
            ]);

            return $rows;
        }

        if (request()->has('type') && in_array(request()->type, ['liability'])) {
            $rows = DB::table("mbm_store_inventory.fabric_color_rolls as f")
                    ->select(
                        "f.roll_no as roll", 
                        "f.sup_roll_no as supplier_roll", 
                        "mo.order_code as order", 
                        "st.stl_no as style",
                        "f.aw_clr_name as color", 
                        "a.art_name as article", 
                        "i.item_name as item",
                        "gi.challan_no as challan",
                        "gi.package",
                        "gi.receive_date",
                        DB::raw("DATEDIFF(CURDATE(), gi.receive_date) AS aging"),
                        /*DB::raw("
                            MAX(f.updated_at) as updated_at,
                            CASE 
                                WHEN MAX(f.order_id) IS NOT NULL AND MAX(f.order_id) != MAX(f.gi_order_id)
                                THEN DATEDIFF(CURDATE(), MAX(f.updated_at))
                                ELSE NULL
                            END as additional_aging
                        "),*/
                        DB::raw("
                            MAX(f.updated_at) as updated_at,
                            CASE 
                                WHEN MAX(f.order_id) IS NOT NULL 
                                     AND (
                                         MAX(f.gi_order_id) IS NULL 
                                         OR f.gi_order_id = '' 
                                         OR MAX(f.order_id) <> COALESCE(MAX(f.gi_order_id), 0)
                                     )
                                THEN DATEDIFF(CURDATE(), MAX(f.updated_at))
                                ELSE NULL
                            END AS additional_aging
                        "),
                        DB::raw("
                            CASE 
                                WHEN inv.remaining_qty IS NOT NULL AND inv.remaining_qty != 0 THEN inv.remaining_qty
                                WHEN inv.remaining_qty IS NULL THEN f.inv_yds
                            END as qty
                        ")
                    )
                    ->leftJoin("mbm_store_inventory.st_inventory as inv", "inv.roll", "f.roll_no")
                    ->leftJoin("mbm_store_inventory.gate_in as gi", "gi.id", "f.gi_id")
                    ->leftJoin("mbm_store_inventory.gate_in_details as gid", "gid.id", "f.gi_child_id")
                    ->leftJoin("mr_order_entry as mo", "inv.order_id", "=", "mo.order_id")
                    ->leftJoin("mr_style as st", "st.stl_id", "mo.mr_style_stl_id")
                    ->leftJoin("mr_cat_item as i", function ($join) {
                        $join->on(DB::raw("IF(gid.id IS NOT NULL, gid.mr_cat_item_id, f.item_id)"), '=', 'i.id');
                    })
                    ->leftJoin("mr_article as a", "a.id", "inv.art_id")
                    ->leftJoin("mr_material_color as clr", "clr.clr_id", "inv.clr_id")
                    ->where('f.gi_id', request()->gi_id)
                    ->where(function ($sub) {
                        $sub->whereIn('inv.order_id', (array) request()->order_id);
                    })
                    ->where('inv.clr_id', request()->clr_id)
                    ->where('inv.art_id', request()->art_id)
                    ->where('inv.item_id', request()->item_id)
                    ->where('inv.unit_id', request()->unit_id)
                    ->where('f.is_liability', true)
                    // Exclude rows where remaining_qty is 0
                    ->where(function($q) {
                        $q->whereNull('inv.remaining_qty')
                        ->orWhere('inv.remaining_qty', '!=', 0);
                    })
                    ->when(request()->type == 'inventory', function ($q) {
                        $q->where('inv.roll_stage', 1);
                    })
                    ->when(request()->type == 'stock', function ($q) {
                        $q->where('inv.roll_stage', 2);
                    })
                    ->when(request()->type == 'leftover', function ($q) {
                        $q->where('inv.roll_stage', 3);
                    })
                    ->groupBy("f.roll_no")
                    ->get();

            $totalQty = $rows->sum('qty');

            $rows->prepend((object)[
                'roll' => null,
                'supplier_roll' => null,
                'order' => null,
                'style' => null,
                'color' => null,
                'article' => null,
                'item' => null,
                'challan' => null,
                'package' => null,
                'receive_date' => null,
                'aging' => null,
                'qty' => $totalQty,
            ]);

            return $rows;
        }
    }

    public function getFabricSummaryDetails()
    {
        $start = microtime(true); // Start time
        $groupedData = [];
        $serial = 0;

        // $search = request()->has('search') && !empty(request()->search) && gettype(request()->search) == 'string' ? json_decode(request()->search) : gettype(request()->search) == 'array' ? request()->search : null;
        $rawSearch = request()->search;
        $search = is_string($rawSearch) 
            ? (json_decode($rawSearch) ?? null)
            : (is_array($rawSearch) ? $rawSearch : null);
            $search = collect($search);
        $agingDate = !empty($search['aging']) ? $search['aging'] : null;
        if (!is_null($agingDate)) {
            $agingDate = Carbon::now()->subDays($agingDate);
        }
        // dd(request()->all());

        $searchableBuyer = null;
        if (!empty($search['buyer']) && (int)$search['buyer'] > 0) {
            $searchableBuyer = (int) $search['buyer'];
        } else if (!empty(request()->buyer) && (int)request()->buyer > 0) {
            $searchableBuyer = (int)request()->buyer;
        }

        if (!is_null($searchableBuyer)) {
            $searchableBuyer = trim($searchableBuyer);
        }
        // dd($search['buyer'], $searchableBuyer);
        // dump($search);dd('k');
        $remainingGreaterThenZeroChcek = true;

        if (request()->has('with_remaining') && request()->with_remaining == "true") {
            $remainingGreaterThenZeroChcek = false;
        }

        if (request()->has('with_remaining') && request()->with_remaining == "false") {
            $remainingGreaterThenZeroChcek = true;
        }
        // dd(request()->has('with_remaining'),$remainingGreaterThenZeroChcek);

        $searchableStyles = null;
        if (!is_null($search) && strlen($search['style']) > 0) {
            $search['style'] = trim($search['style']);

            $searchableStyles = null_clean_array(DB::table("mr_style")->select("stl_id")->where('stl_no', 'LIKE', '%'.$search['style'].'%')->get()->pluck('stl_id')->unique()->toArray());

            if (count($searchableStyles) == 0) {
                $searchableStyles = null;
            }
        }

        // dump($searchableStyles);


        $searchableOrders = null;
        if (!empty($search['order_code'])) {
            $search['order_code'] = trim($search['order_code']);
            $searchableOrders = null_clean_array(DB::table("mr_order_entry")->select("order_id")->where('order_code', 'LIKE', '%'.$search['order_code'].'%')->get()->pluck('order_id')->unique()->toArray());

            if (count($searchableOrders) == 0) {
                $searchableOrders = null;
            }
        }

        $searchableOrderType = null;
        if (!empty($search['order_type'])) {
            $search['order_type'] = trim($search['order_type']);
            $searchableOrderType = $search['order_type'];
        }

        $searchableColors = null;
        if (!empty($search['color'])) {
            $search['color'] = trim($search['color']);

            $searchableColors = null_clean_array(DB::table("mr_material_color")->select("clr_id")->where(function ($query) use ($search) {
                    $query->where('clr_name', 'LIKE', '%'.$search['color'].'%')
                        ->orWhere('clr_addt_name', 'LIKE', '%'.$search['color'].'%');
                })->pluck('clr_id')->unique()->toArray());

            // Nullify if no matches
            if (count($searchableColors) == 0) {
                $searchableColors = null;
            }
        }

        $searchableArticles = null;
        if (!empty($search['article'])) {
            $search['article'] = trim($search['article']);

            $searchableArticles = null_clean_array(DB::table("mr_article")->select("id")->where('art_name', 'LIKE', '%'.$search['article'].'%')->get()->pluck('id')->unique()->toArray());

            if (count($searchableArticles) == 0) {
                $searchableArticles = null;
            }
        }

        $searchableItems = null;
        if (!empty($search['item_name'])) {
            $search['item_name'] = trim($search['item_name']);
            $searchableItems = null_clean_array(DB::table("mr_cat_item")->select("id")->where('item_name', 'LIKE', '%'.$search['item_name'].'%')->get()->pluck('id')->unique()->toArray());

            if (count($searchableItems) == 0) {
                $searchableItems = null;
            }
        }

        $FPIItems = (new GateIn2InventoryController())->getCatFabItemList();
        $fabrics = $FPIItems[McatItem::ITEM_FABRIC]; // 23 refers to Fabric
        $pocketings = $FPIItems[McatItem::ITEM_POCKETING]; // 24 refers to pocketing
        $interlinings = $FPIItems[McatItem::ITEM_INTERLINING]; // 58 refers to interlining
        
        $itemId = null;
        if (!empty($search['item_id'])) {
            $itemId = (int) $search['item_id'];

            if ($itemId == 23) { // Fabric
                $itemId = $fabrics;
            } else if ($itemId == 58) { // Interlining
                // $itemId = [36, 58, 182, 183, 620, 175, 1126];
                $itemId = $pocketings;
            }  else if ($itemId == 24) { // Pocketing
                // $itemId = [24, 67, 94, 95];
                $itemId = $interlinings;
            } else { // others
                $itemId = [$itemId];
            }
        }

        $items = [];
        if (isset(request()->item_ids) && count(request()->item_ids) > 0) {
            $getCatItem = $this->getCatFabItemList();
            
            // Merge items if their IDs are present in the request
            if (in_array(23, request()->item_ids)) {
                $items = array_merge($items, $getCatItem[23]);  // Merge the array of items for ID 23
            }
            if (in_array(24, request()->item_ids)) {
                $items = array_merge($items, $getCatItem[24]);  // Merge the array of items for ID 24
            }
            if (in_array(58, request()->item_ids)) {
                $items = array_merge($items, $getCatItem[58]);  // Merge the array of items for ID 58
            }
        }
        $itemIdNotIn = [227, 739, 620, 175, 67, 94, 95];
        $searchablePis = null;
        if (!empty($search['pi'])) {
            $search['pi'] = trim($search['pi']);
            $searchablePis = null_clean_array(DB::table("cm_pi_master")->select("id")->where('pi_no', 'LIKE', '%'.$search['pi'].'%')->get()->pluck('id')->unique()->toArray());

            if (count($searchablePis) == 0) {
                $searchablePis = null;
            }
        }
        // dd($items, $itemId);
        $reportType = '';
        $orderIds = [];

        $grpKey = [];


        $flags = ['inprocess', 'non_qc_inv'];

        if (in_array(request()->type, $flags)) {
            // performing inprocess
            $data = DB::table("mbm_store_inventory.fabric_color_rolls as f")
                        ->select(
                            "f.unit_id",
                            DB::raw("CASE WHEN f.unit_id = 1 THEN 'MBM' WHEN f.unit_id = 2 THEN 'CEIL' WHEN f.unit_id = 3 THEN 'AQL' ELSE '-' END as unit"),
                            DB::raw("COALESCE(f.order_id, f.gi_order_id) as order_id"),
                            // "f.order_id as f_order_id",
                            // "f.gi_order_id as gi_order_id",
                            "bu.b_id as mr_buyer_b_id",
                            "bu.b_shortname",
                            "mo.order_code as order_code",
                            "mo.order_month",
                            "mo.order_year",
                            "mo.order_qty",
                            "mo.pcd",
                            "mo.order_delivery_date as ex_factory_date",
                            DB::raw("CASE WHEN mo.prod_unit = 1 THEN 'MBM' WHEN mo.prod_unit = 2 THEN 'CEIL' WHEN mo.prod_unit = 3 THEN 'AQL' ELSE '-' END as prod_unit"),
                            "mo.order_type as order_type_id",
                            DB::raw("CASE WHEN mo.order_type = 1 THEN 'Bulk' 
                                                WHEN mo.order_type = 2 THEN 'Sample' 
                                                WHEN mo.order_type = 3 THEN 'Combine' 
                                                WHEN mo.order_type = 4 THEN 'Chemical' 
                                                WHEN mo.order_type = 5 THEN 'SMS'
                                                WHEN mo.order_type = 6 THEN 'Sample Courier'
                                                WHEN mo.order_type = 7 THEN '2nd Quality'
                                                WHEN mo.order_type = 8 THEN 'Liability'
                                                WHEN mo.order_type = 9 THEN 'Excess Quantity'
                                                WHEN mo.order_type = 10 THEN 'Replenishment'
                                                WHEN mo.order_type = 99 THEN 'Dummy'
                                                END as order_type"),
                            "st.stl_no",
                            "se.se_name as season",
                            "f.aw_clr_id as clr_id",
                            "clr.clr_name",
                            "clr.clr_addt_name",
                            "a.id as art_id",
                            "sup.sup_id",
                            "sup.sup_name",
                            "a.art_name",
                            "a.composition",
                            "a.construction",
                            "i.id as item_id",
                            "i.item_name",
                            "f.unit_id as roll_unit_id",
                            "gi.id as gi_id",
                            "gi.receive_date",
                            DB::raw("DATEDIFF(CURDATE(), gi.receive_date) AS aging"),
                            DB::raw("NULL AS additional_aging"),
                            "gid.id as gi_child_id",
                            DB::raw("CASE WHEN gi.id IS NULL THEN 'N/A' ELSE 'Yes' END as gate_in"),

                            "pi.id as pi_id",
                            "pi.pi_no",
                            DB::raw("CASE WHEN pid.id IS NULL THEN 'N/A' ELSE 'Yes' END as pi"),

                            DB::raw("COUNT(CASE WHEN f.checked = 1 THEN 1 END) as checked_rolls"),

                            DB::raw("SUM(CASE WHEN f.roll_type IN (1, 2, 3) THEN COALESCE(NULLIF(f.act_yds, 0), f.inv_yds) ELSE 0 END) as receive"),

                            // Liability order fabric count
                            DB::raw("SUM(CASE WHEN f.is_liability = true THEN COALESCE(NULLIF(f.act_yds, 0), f.inv_yds) ELSE 0 END) as liability_qty"),

                            // Inprocess qty
                            DB::raw("SUM(CASE WHEN f.is_headcut = false AND f.is_liability = false AND f.roll_type IN (1, 2, 3) THEN COALESCE(NULLIF(f.act_yds, 0), f.inv_yds) ELSE 0 END) as inprocess_qty"),
                            DB::raw("COUNT(CASE WHEN f.is_headcut = false AND f.is_liability = false AND f.roll_type IN (1, 2, 3) THEN 1 END) as inprocess_rolls"),

                            // Inventory Non QC
                            DB::raw("SUM(CASE WHEN f.is_headcut = true AND f.is_liability = false AND f.roll_type IN (1, 2, 3) THEN COALESCE(NULLIF(f.act_yds, 0), f.inv_yds) ELSE 0 END) as non_qc_inv"),
                            DB::raw("COUNT(CASE WHEN f.is_headcut = true AND f.is_liability = false AND f.roll_type IN (1, 2, 3) THEN 1 END) as non_qc_inv_rolls"),

                            // Deleted qty and roll count
                            DB::raw("SUM(CASE WHEN f.roll_type = 4 THEN COALESCE(NULLIF(f.act_yds, 0), f.inv_yds) ELSE 0 END) as deleted_qty"),
                            DB::raw("COUNT(CASE WHEN f.roll_type = 4 THEN 1 END) as deleted_rolls"),

                            // Gate-in details
                            DB::raw("GROUP_CONCAT(DISTINCT gi.id SEPARATOR ', ') as gi_ids"),
                            DB::raw("GROUP_CONCAT(DISTINCT gi.challan_no SEPARATOR ', ') as challan_no"),
                            DB::raw("GROUP_CONCAT(DISTINCT gi.gate_in_code SEPARATOR ', ') as gate_in_code"),
                            DB::raw("GROUP_CONCAT(DISTINCT gi.package SEPARATOR ', ') as package"),
                            DB::raw("YEAR(gi.receive_date) AS rcv_year")
                        )
                        ->leftJoin("mbm_store_inventory.gate_in as gi", "gi.id", "f.gi_id")
                        ->leftJoin("mbm_store_inventory.gate_in_details as gid", "gid.id", "f.gi_child_id")
                        // ->leftJoin("mr_order_entry as mo", "mo.order_id", DB::raw("COALESCE(f.order_id, f.gi_order_id)"))
                        ->leftJoin("mr_order_entry as mo", DB::raw("COALESCE(f.order_id, f.gi_order_id)"), "=", "mo.order_id")
                        ->leftJoin("mr_cat_item as i", function ($join) {
                            $join->on(DB::raw("IF(gid.id IS NOT NULL, gid.mr_cat_item_id, f.item_id)"), '=', 'i.id');
                        })
                        ->leftJoin("mr_article as a", "a.id", "f.art_id")
                        ->leftJoin("mr_material_color as clr", "clr.clr_id", "f.aw_clr_id")
                        ->leftJoin("mbm_store_inventory.st_inventory as inv", "inv.roll", "f.roll_no")
                        // ->leftJoin("mr_supplier as sup", "sup.sup_id", "a.mr_supplier_sup_id")
                        ->leftJoin("mr_supplier as sup", function ($join) {
                            $join->on(DB::raw("IF(a.mr_supplier_sup_id IS NULL, gi.mr_supplier_id, a.mr_supplier_sup_id)"), '=', 'sup.sup_id');
                        })

                        // ->leftJoin("mr_buyer as bu", "bu.b_id", "mo.mr_buyer_b_id")
                        ->leftJoin("mr_buyer as bu", function ($join) {
                            $join->on(DB::raw("IF(f.order_id IS NULL, gi.mr_buyer_b_id, mo.mr_buyer_b_id)"), '=', 'bu.b_id');
                        })
                        ->leftJoin("mr_style as st", "st.stl_id", "mo.mr_style_stl_id")
                        ->leftJoin("mr_season as se", "se.se_id", "st.mr_season_se_id")
                        ->leftJoin('cm_pi_details as pid', "pid.id", "gid.cm_pi_details_id")
                        ->leftJoin('cm_pi_master as pi', "pi.id", "pid.pi_id")
                        ->whereNull('inv.qty')
                        ->whereIn('f.roll_type', [1, 2, 3]) // discard deleted, 4 => deleted
                        ->whereIn('f.unit_id', request()->units)
                        ->when(!empty($searchableBuyer), function ($q) use ($searchableBuyer) {
                            $q->where('gi.mr_buyer_b_id', (int) $searchableBuyer);
                        })
                        ->when(!empty($search['mill']) && (int)$search['mill'] > 0, function ($q) use ($search) {
                            // dd($search->mill);
                            $q->where('gi.mr_supplier_id', (int) $search['mill']);
                        })
                        ->when(!empty($search['package']) && (int)$search['package'] > 0, function ($q) use ($search) {
                            $q->where('gi.package', (int) $search['package']);
                        })
                        ->when(!empty($search['challan_no']) && strlen($search['challan_no']) > 0, function ($q) use ($search) {
                            $q->where('gi.challan_no', 'LIKE', '%'.$search['challan_no'].'%');
                        })
                        ->when(!is_null($searchableArticles), function ($q) use ($searchableArticles) {
                            $q->whereIn('f.art_id', $searchableArticles);
                        })
                        ->when(!is_null($searchableStyles), function ($q) use ($searchableStyles) {
                            // dump($searchableStyles);
                            $q->whereIn('st.stl_id', $searchableStyles);
                        })
                        ->when(!is_null($searchableOrders) && is_array($searchableOrders) && count($searchableOrders) > 0, function ($q) use ($searchableOrders) {
                            $q->where(function ($sub) use ($searchableOrders) {
                                $sub->whereIn('f.order_id', $searchableOrders)
                                    ->orWhereIn('f.gi_order_id', $searchableOrders);
                            });
                        })
                        ->when(!is_null($searchableOrderType), function ($q) use ($searchableOrderType) {
                            $q->where('mo.order_type', $searchableOrderType);
                        })
                        ->when(!is_null($searchableColors), function ($q) use ($searchableColors) {
                            $q->whereIn('f.aw_clr_id', $searchableColors);
                        })
                        ->when(!is_null($searchableItems), function ($q) use ($searchableItems) {
                            $q->whereIn('f.item_id', $searchableItems);
                        })
                        ->when(!is_null($itemId), function ($q) use ($itemId) {
                            $q->whereIn('f.item_id', $itemId);
                        })
                        ->when(!is_null($itemId), function ($q) use ($itemId) {
                            $q->whereIn('inv.item_id', $itemId);
                        })
                        ->when(!empty($items), function ($q) use ($items) {
                            $q->whereIn('inv.item_id', $items);
                        })
                        ->when(!empty($search['ex_fty_date']), function ($q) use ($search) {
                            $q->where('mo.order_delivery_date', $search['ex_fty_date']);
                        })
                        ->when(!empty($search['odr_qty']), function ($q) use ($search) {
                            $q->where('mo.order_qty', $search['odr_qty']);
                        })
                        ->when(!is_null($searchablePis), function ($q) use ($searchablePis) {
                            $q->whereIn('pi.id', $searchablePis);
                        })
                        ->when(request()->has('report_type') && request()->report_type == self::REPORT_TYPE_LIABILITY, function ($q) {
                            $q->where("f.is_liability", true);
                        })
                        ->when(request()->has('report_type') && request()->report_type == self::REPORT_TYPE_SMS, function ($q) {
                            $q->where("mo.order_type", OrderEntry::ORDER_TYPE_SMS);
                        })
                        ->when(request()->has('report_type') && request()->report_type == self::REPORT_TYPE_CLAIM, function ($q) {
                            $q->where("f.roll_type", FabricColorRoll::FABRIC_CLAIMED);
                        })
                        ->when(request()->report_type == self::REPORT_TYPE_RETURN, function ($q) {
                            $q->join('mbm_store_inventory.st_return_roll as rr', 'f.roll_no', '=', 'rr.roll_no')
                            ->whereExists(function ($subQuery) {
                                $subQuery->select(DB::raw(1))
                                        ->from('mbm_store_inventory.st_return_roll')
                                        ->whereColumn('mbm_store_inventory.st_return_roll.roll_no', 'f.roll_no');
                            });
                        })
                        ->when(request()->report_type == self::REPROT_TYPE_EXCESS, function ($q) {
                            $q->where("f.is_excess", true);
                        })
                        ->when(!is_null($agingDate), function ($q) use ($agingDate) {
                            $q->where("gi.receive_date", '<', $agingDate);
                        })
                        ->where('gi.packing_status', 2)
                        ->where('f.inv_yds', '>', 0);
            if (request()->report_type == FabricColorRoll::REPORT_TYPE_SAMPLE) {
                $data->where('gi.pi_type', 1);
            }

            if (request()->report_type == FabricColorRoll::REPORT_TYPE_BULK) {
                $data->whereNotIn('gi.pi_type', [1]);
            }

            $data = $data->groupBy(
                            "sup.sup_name",
                            "f.art_id",
                            "f.aw_clr_id",
                            DB::raw("DATEDIFF(CURDATE(), gi.receive_date)")
                        )
                        ->get();

            $fieldMap = [
                'inprocess'   => 'inprocess_qty',
                'non_qc_inv'  => 'non_qc_inv',
            ];

            $type = request()->type;

            if (isset($fieldMap[$type])) {
                $field = $fieldMap[$type];

                $data = $data->map(function ($row) use ($field) {
                    if ((int) $row->{$field} < 1) {
                        return false;
                    }
                    return [
                        'supplier' => $row->sup_name,
                        'stl_no'   => $row->stl_no,
                        'article'  => $row->art_name,
                        'color'    => $row->clr_name,
                        'rcv_year' => (int) $row->rcv_year,
                        'aging'    => (int) $row->aging,   // ✅ cast to int
                        'qty'      => (int) $row->{$field},
                        'row'      => $row,
                    ];
                })
                ->filter()
                ->sortByDesc('aging')   // ✅ only aging desc
                ->values();

                // reset serials AFTER sorting
                $data = $data->map(function ($row, $index) {
                    $row['serial'] = $index + 1;
                    return $row;
                });

                // prepend total row (always on top)
                $totalRow = [
                    'serial'   => '-1',
                    'supplier' => '',
                    'stl_no'   => '',
                    'article'  => '',
                    'color'    => '',
                    'rcv_year' => '',
                    'aging'    => '',
                    'qty'      => $data->sum('qty'),
                    'row'      => [],
                ];

                return collect([$totalRow])->merge($data);
            }
        }

        // dump("inprocess count: " . count($groupedData));
        // $groupedData = [];

        $flags = ['inventory', 'stock', 'leftover'];

        if (in_array(request()->type, $flags)) {
            // performing inventory
            $invQuery = DB::table("mbm_store_inventory.fabric_color_rolls AS f")
                ->select(
                    "st.stl_no",
                    "inv.clr_id",
                    "clr.clr_name",
                    "clr.clr_addt_name",
                    "a.id as art_id",
                    "sup.sup_id as sup_id",
                    "sup.sup_name as sup_name",
                    "a.art_name",
                    "i.id as item_id",
                    "i.item_name",
                    "gi.receive_date",
                    "mo.order_code",
                    DB::raw("
                        CASE WHEN mo2.order_code = NULL THEN 'No Found' ELSE mo2.order_code END as gi_order_code
                    "),
                    "mo.order_qty",
                    // "mo.order_type",
                    DB::raw('(CASE
                        WHEN mo.order_type = "1" THEN "Bulk"
                        WHEN mo.order_type = "2" THEN "Sample"
                        WHEN mo.order_type = "3" THEN "Combine"
                        WHEN mo.order_type = "4" THEN "Chemical"
                        WHEN mo.order_type = "5" THEN "SMS"
                        WHEN mo.order_type = "6" THEN "Sample Courier"
                        WHEN mo.order_type = "7" THEN "2nd Quality"
                        WHEN mo.order_type = "8" THEN "Liability"
                        WHEN mo.order_type = "9" THEN "Excess Quantity"
                        WHEN mo.order_type = "10" THEN "Replenishment"
                        WHEN mo.order_type = "99" THEN "Dummy"
                        ELSE 0
                    END) AS order_type'),
                    "inv.roll",
                    "f.sup_roll_no",
                    'f.order_id as allocate_order_id',
                    'f.gi_order_id',
                    'f.updated_at as last_updated_at',
                    DB::raw("
                        MAX(f.updated_at) OVER (
                            PARTITION BY sup.sup_id, inv.art_id, inv.clr_id, DATEDIFF(CURDATE(), gi.receive_date)
                        ) as updated_at
                    "),

                    DB::raw("DATEDIFF(CURDATE(), gi.receive_date) AS aging"),

                    /*DB::raw("
                        CASE 
                            WHEN MAX(f.order_id) OVER (
                                    PARTITION BY sup.sup_id, inv.art_id, inv.clr_id
                                 ) IS NOT NULL
                            AND (
                                MAX(f.gi_order_id) OVER (
                                    PARTITION BY sup.sup_id, inv.art_id, inv.clr_id
                                ) IS NULL
                                OR MAX(f.order_id) OVER (
                                    PARTITION BY sup.sup_id, inv.art_id, inv.clr_id
                                ) <> COALESCE(
                                    MAX(f.gi_order_id) OVER (
                                        PARTITION BY sup.sup_id, inv.art_id, inv.clr_id
                                    ),0
                                )
                            )
                            THEN DATEDIFF(
                                CURDATE(),
                                MAX(f.updated_at) OVER (
                                    PARTITION BY sup.sup_id, inv.art_id, inv.clr_id
                                )
                            )
                            ELSE NULL
                        END AS additional_aging
                    "),*/
                    DB::raw("
                        CASE 
                            WHEN f.order_id IS NOT NULL 
                                 AND (
                                    f.gi_order_id IS NULL 
                                    OR f.gi_order_id = '' 
                                    OR f.order_id <> COALESCE(f.gi_order_id, 0)
                                 )
                            THEN DATEDIFF(CURDATE(), f.updated_at)
                            ELSE NULL
                        END AS additional_aging
                    "),

                    DB::raw("CASE WHEN f.is_liability = false AND inv.roll_stage IN (1,99) THEN inv.remaining_qty ELSE 0 END as inventory_qty"),

                    DB::raw("CASE WHEN f.is_liability = false AND inv.roll_stage = 2 THEN inv.remaining_qty ELSE 0 END as stock_qty"),

                    DB::raw("CASE WHEN f.is_liability = false AND inv.roll_stage = 3 THEN inv.remaining_qty ELSE 0 END as leftover"),

                    DB::raw("YEAR(gi.receive_date) AS rcv_year"),

                    /*DB::raw("
                        CONCAT_WS(
                            '-', 
                            inv.unit_id,
                            sup.sup_id,
                            IFNULL(inv.art_id,0),
                            IFNULL(inv.clr_id,0),
                            IFNULL(DATEDIFF(CURDATE(), gi.receive_date),0)
                        ) AS group_key
                    "),*/
                    DB::raw("
                        CONCAT_WS(
                            '-', 
                            inv.unit_id,
                            sup.sup_id,
                            IFNULL(inv.art_id,0),
                            IFNULL(inv.clr_id,0)
                        ) AS group_key
                    "),
                    DB::raw("
                        CONCAT_WS(
                            '-', 
                            inv.unit_id,
                            sup.sup_id,
                            mo.order_id,
                            IFNULL(inv.art_id,0),
                            IFNULL(inv.clr_id,0)
                        ) AS ord_clr_art_key
                    ")
                )

                ->join("mbm_store_inventory.st_inventory as inv", "inv.roll", "f.roll_no")

                ->leftJoin("mbm_store_inventory.gate_in as gi", "gi.id", "f.gi_id")

                ->leftJoin("mbm_store_inventory.gate_in_details as gid", "gid.id", "f.gi_child_id")

                ->leftJoin("mr_order_entry as mo", "mo.order_id", "inv.order_id")
                ->leftJoin("mr_order_entry as mo2", "mo2.order_id", "f.gi_order_id")

                ->leftJoin("mr_cat_item as i", function ($join) {
                    $join->on(DB::raw("inv.item_id"), '=', 'i.id');
                })

                ->leftJoin("mr_article as a", "a.id", "inv.art_id")

                ->leftJoin("mr_material_color as clr", "clr.clr_id", "inv.clr_id")

                ->leftJoin("mr_supplier as sup", function ($join) {
                    $join->on(
                        DB::raw("IF(a.mr_supplier_sup_id IS NULL, gi.mr_supplier_id, a.mr_supplier_sup_id)"),
                        '=',
                        'sup.sup_id'
                    );
                })

                ->leftJoin("mr_buyer as bu", function ($join) {
                    $join->on(
                        DB::raw("IF(f.order_id IS NULL, gi.mr_buyer_b_id, mo.mr_buyer_b_id)"),
                        '=',
                        'bu.b_id'
                    );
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

                ->whereIn('f.roll_type', [1,2,3])

                ->whereIn("f.unit_id", request()->units)

                ->whereIn("inv.unit_id", request()->units)

                ->whereNotNull("inv.roll")
                ->when(!is_null($searchableArticles), function ($q) use ($searchableArticles) {
                    $q->whereIn('f.art_id', $searchableArticles);
                })
                ->when(!is_null($searchableStyles), function ($q) use ($searchableStyles) {
                    // dump($searchableStyles);
                    $q->whereIn('st.stl_id', $searchableStyles);
                })
                ->when(!is_null($searchableOrders) && is_array($searchableOrders) && count($searchableOrders) > 0, function ($q) use ($searchableOrders) {
                    $q->where(function ($sub) use ($searchableOrders) {
                        $sub->whereIn('f.order_id', $searchableOrders);
                            // ->orWhereIn('f.gi_order_id', $searchableOrders);
                    });
                })
                ->when(!is_null($searchableOrderType), function ($q) use ($searchableOrderType) {
                    $q->where('mo.order_type', $searchableOrderType);
                })
                ->when(!is_null($searchableColors), function ($q) use ($searchableColors) {
                    $q->whereIn('f.aw_clr_id', $searchableColors);
                })
                ->when(!is_null($searchableItems), function ($q) use ($searchableItems) {
                    $q->whereIn('f.item_id', $searchableItems);
                })
                ->when(!is_null($itemId), function ($q) use ($itemId) {
                    $q->whereIn('inv.item_id', $itemId);
                })

                ->when(!empty($items), function ($q) use ($items) {
                    $q->whereIn('inv.item_id', $items);
                })

                ->when($remainingGreaterThenZeroChcek, function ($q) {
                    $q->where("inv.remaining_qty", ">", 0)
                      ->whereIn("inv.roll_stage", [1,2,3,99]);
                }, function ($q) {
                    $q->whereIn("inv.roll_stage", [1,2,3,99]);
                })

                ->where("inv.inspection_type", 'Fabric')

                ->where('gi.packing_status', 2);

                if (request()->report_type == FabricColorRoll::REPORT_TYPE_SAMPLE) {
                    $invQuery->where('gi.pi_type', 1);
                }

                if (request()->report_type == FabricColorRoll::REPORT_TYPE_BULK) {
                    $invQuery->whereNotIn('gi.pi_type', [1]);
                }

            $invData = $invQuery->get();
            $fieldMap = [
                'inventory' => 'inventory_qty',
                'stock'     => 'stock_qty',
                'leftover'  => 'leftover',
            ];
            $type = request()->type;
            $data = collect($invData)
            ->groupBy('group_key', true)
            ->map(function ($q)use($fieldMap, $type){

                $supFirst = $q->first();
                $supData = (object) Arr::only((array)$supFirst,['sup_id', 'sup_name', 'stl_no', 'art_name', 'clr_name', 'rcv_year', 'updated_at', 'aging', 'additional_aging']);

                // $supData = (object) collect($supFirst)->only(['sup_id', 'sup_name', 'stl_no', 'art_name', 'clr_name', 'rcv_year', 'updated_at', 'aging', 'additional_aging']);

                // quantity sums
                $supData->inventory_qty = $q->sum('inventory_qty') ?? 0;
                $supData->stock_qty     = $q->sum('stock_qty') ?? 0;
                $supData->leftover      = $q->sum('leftover') ?? 0;

                // roll counts (replacement for SQL COUNT CASE)
                $supData->inventory_rolls = $q->where('roll_stage', 1)->count();
                $supData->stock_rolls     = $q->where('roll_stage', 2)->count();
                $supData->leftover_rolls  = $q->where('roll_stage', 3)->count();

                // MAX(updated_at)
                $supData->updated_at = $q->max('updated_at');

                // additional aging logic
                $maxOrderId   = $q->max('allocate_order_id')??0;
                $maxGiOrderId = $q->max('gi_order_id')??0;
                $maxUpdatedAt = $q->max('last_updated_at');
                if ($maxOrderId != 0 && $maxOrderId != $maxGiOrderId) {
                    $supData->additional_aging =
                        \Carbon\Carbon::parse($maxUpdatedAt)->diffInDays(now());
                } else {
                    $supData->additional_aging = null;
                }
                $supData->collapse = false;
                $supData->order = collect($q)->groupBy('ord_clr_art_key', true)
                    ->map(function($o)use($fieldMap, $type){
                        $ordFirst = $o->first();
                        $ordData = clone $ordFirst;

                        // quantity sums
                        $ordData->inventory_qty = $o->sum('inventory_qty') ?? 0;
                        $ordData->stock_qty     = $o->sum('stock_qty') ?? 0;
                        $ordData->leftover      = $o->sum('leftover') ?? 0;
                        $field = $fieldMap[$type]??null;
                        $ordData->qty = $ordData->{$field};
                        $ordData->field = $field;
                        // roll counts (replacement for SQL COUNT CASE)
                        $ordData->inventory_rolls = $o->where('roll_stage', 1)->count();
                        $ordData->stock_rolls     = $o->where('roll_stage', 2)->count();
                        $ordData->leftover_rolls  = $o->where('roll_stage', 3)->count();

                        // MAX(updated_at)
                        $ordData->updated_at = $o->max('updated_at');

                        // additional aging logic
                        $maxOrderId   = $o->max('allocate_order_id')??0;
                        $maxGiOrderId = $o->max('gi_order_id')??0;
                        $maxUpdatedAt = $o->max('last_updated_at');
                        if ($maxOrderId != 0 && $maxOrderId != $maxGiOrderId) {
                            $ordData->additional_aging = \Carbon\Carbon::parse($maxUpdatedAt)->diffInDays(now());
                        } else {
                            $ordData->additional_aging = null;
                        }
                        $ordData->collapse = false;
                        $ordData->data = collect($o)->groupBy('gi_order_code')
                            ->map(function($gi_ord){
                                $rollFirst = $gi_ord->first();
                                $rollData = (object)[
                                    'gi_order_code' => $rollFirst->gi_order_code,
                                    'aging' => $rollFirst->aging
                                ];
                                $rollData->data = $gi_ord;
                                $rollData->count = count($gi_ord)??1;
                                return $rollData;
                            });
                        // $ordData->data = $o;
                        return $ordData; 
                    });
                return $supData;
            });

            /*$data = $invQuery->groupBy(
                "inv.unit_id",
                "sup.sup_name",
                "inv.art_id",
                "inv.clr_id",
                DB::raw("DATEDIFF(CURDATE(), gi.receive_date)")
            )
            ->get();*/
            // dd($data);

            if (isset($fieldMap[$type])) {
                $field = $fieldMap[$type];

                $data = $data->map(function ($row) use ($field) {
                    if ((int) $row->{$field} < 1) {
                        return false;
                    }
                    // dd($row);
                    return [
                        // 'gi_ids'   => $row->gi_ids,
                        'supplier' => $row->sup_name,
                        'stl_no'   => $row->stl_no,
                        'article'  => $row->art_name,
                        'color'    => $row->clr_name,
                        'rcv_year' => $row->rcv_year,
                        'updated_at' => $row->updated_at,
                        'aging'    => (int) $row->aging,
                        'additional_aging' => (int) $row->additional_aging == 0 ? null : (int) $row->additional_aging,
                        'qty'      => (float) $row->{$field},
                        'row'      => $row,
                    ];
                })
                ->filter();

                $data = $data->sortByDesc(function ($row) {
                    return (int) $row['aging'];
                })->values();

                $data = $data->map(function ($row, $index) {
                    $row['serial'] = $index + 1;
                    return $row;
                });

                $totalRow = [
                    'serial'   => '-1',
                    'supplier' => '',
                    'stl_no'   => '',
                    'article'  => '',
                    'color'    => '',
                    'rcv_year' => '',
                    'aging'    => '',
                    'additional_aging' => null,
                    'qty'      => $data->sum('qty'),
                    'row'      => [],
                ];

                return collect([$totalRow])->merge($data);
            }

        }

        $flags = ['liability'];
        if (in_array(request()->type, $flags)) {
            // performing inprocess
            $data = DB::table("mbm_store_inventory.fabric_color_rolls as f")
                        ->select(
                            "st.stl_no",
                            "f.aw_clr_id as clr_id",
                            "clr.clr_name",
                            "clr.clr_addt_name",
                            "a.id as art_id",
                            "sup.sup_id",
                            "sup.sup_name",
                            "a.art_name",
                            "i.id as item_id",
                            "i.item_name",
                            "gi.receive_date",
                            DB::raw("DATEDIFF(CURDATE(), gi.receive_date) AS aging"),
                            /*DB::raw("
                                MAX(f.updated_at) as updated_at,
                                CASE 
                                    WHEN MAX(f.order_id) IS NOT NULL AND MAX(f.order_id) != MAX(f.gi_order_id)
                                    THEN DATEDIFF(CURDATE(), MAX(f.updated_at))
                                    ELSE NULL
                                END as additional_aging
                            "),*/
                            DB::raw("
                                MAX(f.updated_at) as updated_at,
                                CASE 
                                    WHEN MAX(f.order_id) IS NOT NULL 
                                         AND (
                                             MAX(f.gi_order_id) IS NULL 
                                             OR f.gi_order_id = '' 
                                             OR MAX(f.order_id) <> COALESCE(MAX(f.gi_order_id), 0)
                                         )
                                    THEN DATEDIFF(CURDATE(), MAX(f.updated_at))
                                    ELSE NULL
                                END AS additional_aging
                            "),
                            // Liability order fabric count
                            DB::raw("
                                SUM(
                                    CASE
                                        WHEN f.is_liability = true
                                            AND inv.id IS NOT NULL
                                        THEN COALESCE(inv.remaining_qty, 0)

                                        WHEN f.is_liability = true
                                            AND inv.id IS NULL
                                        THEN COALESCE(NULLIF(f.act_yds, 0), f.inv_yds, 0)

                                        ELSE 0
                                    END
                                ) AS liability_qty
                            "),
                            DB::raw("YEAR(gi.receive_date) AS rcv_year")
                        )
                        ->leftJoin("mbm_store_inventory.gate_in as gi", "gi.id", "f.gi_id")
                        ->leftJoin("mbm_store_inventory.gate_in_details as gid", "gid.id", "f.gi_child_id")
                        ->leftJoin("mr_order_entry as mo", DB::raw("COALESCE(f.order_id, f.gi_order_id)"), "=", "mo.order_id")
                        ->leftJoin("mr_cat_item as i", function ($join) {
                            $join->on(DB::raw("IF(gid.id IS NOT NULL, gid.mr_cat_item_id, f.item_id)"), '=', 'i.id');
                        })
                        ->leftJoin("mr_article as a", "a.id", "f.art_id")
                        ->leftJoin("mr_material_color as clr", "clr.clr_id", "f.aw_clr_id")
                        ->leftJoin("mbm_store_inventory.st_inventory as inv", "inv.roll", "f.roll_no")
                        ->leftJoin("mr_supplier as sup", function ($join) {
                            $join->on(DB::raw("IF(a.mr_supplier_sup_id IS NULL, gi.mr_supplier_id, a.mr_supplier_sup_id)"), '=', 'sup.sup_id');
                        })
                        // ->leftJoin("mr_buyer as bu", function ($join) {
                        //     $join->on(DB::raw("IF(f.order_id IS NULL, gi.mr_buyer_b_id, mo.mr_buyer_b_id)"), '=', 'bu.b_id');
                        // })
                        ->leftJoin("mr_style as st", "st.stl_id", "mo.mr_style_stl_id")
                        // ->leftJoin("mr_season as se", "se.se_id", "st.mr_season_se_id")
                        ->leftJoin('cm_pi_details as pid', "pid.id", "gid.cm_pi_details_id")
                        ->leftJoin('cm_pi_master as pi', "pi.id", "pid.pi_id")
                        ->whereIn('f.roll_type', [1, 2, 3]) // discard deleted, 4 => deleted
                        ->whereIn('f.unit_id', request()->units)
                        ->whereIn("inv.unit_id", request()->units)
                        ->where("f.is_liability", true)
                        ->where('gi.packing_status', 2);
                        // ->where('f.inv_yds', '>', 0);

            $data = $data->groupBy(
                            "sup.sup_name",
                            "f.art_id",
                            "f.aw_clr_id",
                            DB::raw("DATEDIFF(CURDATE(), gi.receive_date)")
                        )
                        ->get();

            $fieldMap = [
                'liability'   => 'liability_qty'
            ];

            $type = request()->type;

            if (isset($fieldMap[$type])) {
                $field = $fieldMap[$type];

                $data = $data->map(function ($row) use ($field) {
                    if ((int) $row->{$field} < 1) {
                        return false;
                    }
                    return [
                        'supplier' => $row->sup_name,
                        'stl_no'   => $row->stl_no,
                        'article'  => $row->art_name,
                        'color'    => $row->clr_name,
                        'rcv_year' => (int) $row->rcv_year,
                        'aging'    => (int) $row->aging,
                        'additional_aging' => (int) $row->additional_aging,
                        'qty'      => (float) $row->{$field},
                        'row'      => $row,
                    ];
                })
                ->filter()
                ->sortByDesc('aging')
                ->values();

                // reset serials AFTER sorting
                $data = $data->map(function ($row, $index) {
                    $row['serial'] = $index + 1;
                    return $row;
                });

                // prepend total row (always on top)
                $totalRow = [
                    'serial'   => '-1',
                    'supplier' => '',
                    'stl_no'   => '',
                    'article'  => '',
                    'color'    => '',
                    'rcv_year' => '',
                    'aging'    => '',
                    'additional_aging' => null,
                    'qty'      => $data->sum('qty'),
                    'row'      => [],
                ];

                return collect([$totalRow])->merge($data);
            }
        }
    }

    public function getNonQcRolls()
    {
        $rolls = DB::table("mbm_store_inventory.fabric_color_rolls as f")
                    ->leftJoin('mbm_store_inventory.gate_in as g', 'g.id', 'f.gi_id')
                    ->leftJoin('mbm_store_inventory.st_inventory as i', 'i.roll', 'f.roll_no')
                    ->whereNull('i.id')
                    ->where(DB::raw('COALESCE(f.order_id, f.gi_order_id)'), request()->order_id)
                    ->where('f.aw_clr_id', request()->clr_id)
                    ->where('f.art_id', request()->art_id)
                    ->where('f.item_id', request()->item_id)
                    ->where('f.unit_id', request()->unit_id)
                    ->whereIn('g.id', request()->gi_ids)
                    ->whereIn('f.roll_type', [1, 2, 3])
                    ->where('g.packing_status', 2)
                    ->where('f.is_headcut', true)
                    ->select("f.roll_no", "f.sup_roll_no", "f.inv_yds", "f.shade", "f.shrinkage_group", DB::raw("false as selected"))
                    ->get()->toArray();

        return response()->json($rolls, 200);
    }

    public function getReportOptimized()
    {
        $start = microtime(true); // Start time
        $groupedData = [];
        $serial = 0;
        // $search = request()->has('search') && !empty(request()->search) && gettype(request()->search) == 'string' ? json_decode(request()->search) : gettype(request()->search) == 'array' ? request()->search : null;
        $rawSearch = request()->search;
        $search = is_string($rawSearch) 
            ? (json_decode($rawSearch) ?? null)
            : (is_array($rawSearch) ? $rawSearch : null);
            $search = collect($search);
        $agingDate = !empty($search['aging']) ? $search['aging'] : null;
        if (!is_null($agingDate)) {
            $agingDate = Carbon::now()->subDays($agingDate);
        }
        // dd($agingDate);
        // dd(gettype($search));
        $items = [];
        if (isset(request()->item_ids) && count(request()->item_ids) > 0) {
            $getCatItem = $this->getCatFabItemList();
            
            // Merge items if their IDs are present in the request
            if (in_array(23, request()->item_ids)) {
                $items = array_merge($items, $getCatItem[23]);  // Merge the array of items for ID 23
            }
            if (in_array(24, request()->item_ids)) {
                $items = array_merge($items, $getCatItem[24]);  // Merge the array of items for ID 24
            }
            if (in_array(58, request()->item_ids)) {
                $items = array_merge($items, $getCatItem[58]);  // Merge the array of items for ID 58
            }
        }
        // dd($items, request()->all(), $search);

        $searchableBuyer = null;
        if (!empty($search['buyer']) && (int)$search['buyer'] > 0) {
            $searchableBuyer = (int) $search['buyer'];
        } else if (!empty(request()->buyer) && (int)request()->buyer > 0) {
            $searchableBuyer = (int)request()->buyer;
        }

        if (!is_null($searchableBuyer)) {
            $searchableBuyer = trim($searchableBuyer);
        }
        // dd($search['buyer'], $searchableBuyer);
        // dump($search);dd('k');
        $remainingGreaterThenZeroChcek = true;

        if (request()->has('with_remaining') && request()->with_remaining == "true") {
            $remainingGreaterThenZeroChcek = false;
        }

        if (request()->has('with_remaining') && request()->with_remaining == "false") {
            $remainingGreaterThenZeroChcek = true;
        }
        // dd(request()->has('with_remaining'),$remainingGreaterThenZeroChcek);

        $searchableStyles = null;
        if (!is_null($search) && strlen($search['style']) > 0) {
            $search['style'] = trim($search['style']);

            $searchableStyles = null_clean_array(DB::table("mr_style")->select("stl_id")->where('stl_no', 'LIKE', '%'.$search['style'].'%')->get()->pluck('stl_id')->unique()->toArray());

            if (count($searchableStyles) == 0) {
                $searchableStyles = null;
            }
        }

        // dump($searchableStyles);


        $searchableOrders = null;
        if (!empty($search['order_code'])) {
            $search['order_code'] = trim($search['order_code']);
            $searchableOrders = null_clean_array(DB::table("mr_order_entry")->select("order_id")->where('order_code', 'LIKE', '%'.$search['order_code'].'%')->get()->pluck('order_id')->unique()->toArray());

            if (count($searchableOrders) == 0) {
                $searchableOrders = null;
            }
        }

        $searchableOrderType = null;
        if (!empty($search['order_type'])) {
            $search['order_type'] = trim($search['order_type']);
            $searchableOrderType = $search['order_type'];
        }

        $searchableColors = null;
        if (!empty($search['color'])) {
            $search['color'] = trim($search['color']);

            $searchableColors = null_clean_array(DB::table("mr_material_color")->select("clr_id")->where(function ($query) use ($search) {
                    $query->where('clr_name', 'LIKE', '%'.$search['color'].'%')
                        ->orWhere('clr_addt_name', 'LIKE', '%'.$search['color'].'%');
                })->pluck('clr_id')->unique()->toArray());

            // Nullify if no matches
            if (count($searchableColors) == 0) {
                $searchableColors = null;
            }
        }

        $searchableArticles = null;
        if (!empty($search['article'])) {
            $search['article'] = trim($search['article']);

            $searchableArticles = null_clean_array(DB::table("mr_article")->select("id")->where('art_name', 'LIKE', '%'.$search['article'].'%')->get()->pluck('id')->unique()->toArray());

            if (count($searchableArticles) == 0) {
                $searchableArticles = null;
            }
        }

        $searchableItems = null;
        if (!empty($search['item_name'])) {
            $search['item_name'] = trim($search['item_name']);
            $searchableItems = null_clean_array(DB::table("mr_cat_item")->select("id")->where('item_name', 'LIKE', '%'.$search['item_name'].'%')->get()->pluck('id')->unique()->toArray());

            if (count($searchableItems) == 0) {
                $searchableItems = null;
            }
        }

        $FPIItems = (new GateIn2InventoryController())->getCatFabItemList();
        $fabrics = $FPIItems[McatItem::ITEM_FABRIC]; // 23 refers to Fabric
        $pocketings = $FPIItems[McatItem::ITEM_POCKETING]; // 24 refers to pocketing
        $interlinings = $FPIItems[McatItem::ITEM_INTERLINING]; // 58 refers to interlining
        
        $itemId = null;
        if (!empty($search['item_id'])) {
            $itemId = (int) $search['item_id'];

            if ($itemId == 23) { // Fabric
                // $itemId = [23, 29, 31, 227, 739, 960, 961];
                // $itemId = [23,  29,  31,  85,  146,  162,  163,  164,  201,  206,  207,  227,  241,  243,  244,  256,  323,  324,  325,  350,  381,  397,  398,  407,  411,  412,  415,  420,  441,  460,  461,  464,  467,  468,  469,  470,  473,  491,  492,  495,  496,  497,  498,  499,  500,  501,  502,  503,  504,  505,  506,  507,  508,  509,  510,  511,  516,  520,  521,  522,  525,  526,  528,  529,  530,  531,  534,  539,  543,  544,  547,  561,  564,  571,  578,  579,  581,  584,  587,  591,  593,  594,  599,  602,  604,  614,  635,  642,  654,  660,  661,  671,  676,  677,  691,  701,  715,  716,  725,  739,  753,  754,  793,  798,  801,  813,  817,  823,  826,  827,  829,  834,  842,  843,  844,  848,  931,  933,  946,  948,  960,  961,  964,  965,  966,  1017,  1019,  1020,  1025,  1028,  1029,  1036,  1038,  1042,  1044,  1046,  1048,  1051,  1053,  1054,  1056,  1057,  1058,  1059,  1060,  1062,  1072,  1077,  1079,  1089,  1092,  1096,  1097,  1098,  1101,  1121,  1127,  1131,  1132,  1133,  1134,  1136,  1138,  1144,  1145,  1146,  1149,  1155,  1157,  1159,  1161,  1162,  1163,  1164,  1166,  1171,  1172,  1173,  1209,  1212,  1218,  1219,  1223,  1224,  1226,  1235,  1236,  1248,  1250,  1254,  1255,  1256,  1257,  1264,  1265,  1266,  1267,  1268,  1270,  1271,  1272,  1276,  1278,  1279,  1302,  1303,  1358,  1359,  1361,  1565,  1566,  1567,  1568,  1569,  1570,  1572,  1573,  1574,  1576,  1582,  1585,  1587,  1602,  1603,  1606,  1610,  1628,  1670,  1671,  1673,  1674,  1684,  1685,  1686,  1687,  1694,  1695,  1696,  1697,  1698,  1699,  1700,  1701,  1702,  1791,  1792,  1820,  1823,  1825,  1826,  1865,  1869,  1870,  1871,  1872,  1874,  1875,  1878,  1879,  1881,  1936,  2141,  2142,  2143,  2144,  2145,  2146,  2147,  2148,  2149,  2221,  2224,  2231,  2232,  2392,  2428,  2444,  2465,  2466,  2479,  2480,  2481,  2505,  2506,  2534,  2535,  2540,  2556,  2557,  2569,  2590,  2591,  2592,  2593,  2602,  2619,  2621,  2623,  2629,  2634,  2636,  2667,  2669,  2677,  2678,  2681,  2685];
                $itemId = $fabrics;
            } else if ($itemId == 58) { // Interlining
                // $itemId = [36, 58, 182, 183, 620, 175, 1126];
                $itemId = $pocketings;
            }  else if ($itemId == 24) { // Pocketing
                // $itemId = [24, 67, 94, 95];
                $itemId = $interlinings;
            } else { // others
                $itemId = [$itemId];
            }
        }
        $itemIdNotIn = [29, 31, 227, 739, 960, 961, 36, 620, 175, 1126, 67, 94, 95, 182, 183];
        $searchablePis = null;
        if (!empty($search['pi'])) {
            $search['pi'] = trim($search['pi']);
            $searchablePis = null_clean_array(DB::table("cm_pi_master")->select("id")->where('pi_no', 'LIKE', '%'.$search['pi'].'%')->get()->pluck('id')->unique()->toArray());

            if (count($searchablePis) == 0) {
                $searchablePis = null;
            }
        }
        $productType = product_type_by_id();
        $garmentType = garment_type_by_id();

        $grpKey = [];

        $latestTransferReceive = DB::table("mbm_store_inventory.roll_receives as r")
            ->select(
                "r.roll_no",
                DB::raw("MAX(r.id) as latest_receive_id")
            )
            ->where("r.operation", RollReceiveService::OPERATION_RECEIVE_FROM_TRANSFER)
            ->whereIn("r.unit_id", request()->units)
            ->groupBy("r.roll_no");

        $filters = [
            'buyer'     => $searchableBuyer ? (int)$searchableBuyer : null,
            'mill'      => !empty($search['mill']) ? (int)$search['mill'] : null,
            'package'   => !empty($search['package']) ? $search['package'] : null,
            'challan'   => $search['challan_no'] ?? null,
            'articles'  => $searchableArticles ?: null,
            'styles'    => $searchableStyles ?: null,
            'orders'    => !empty($searchableOrders) ? $searchableOrders : null,
            'orderType' => $searchableOrderType ?? null,
            'colors'    => $searchableColors ?: null,
            'items'     => $searchableItems ?: null,
            'itemId'    => $itemId ?: null,
            'itemsAlt'  => $items ?: null,
            'exFty'     => $search['ex_fty_date'] ?? null,
            'qty'       => $search['odr_qty'] ?? null,
        ];

        $receives = DB::table("mbm_store_inventory.roll_receives as r")
            ->leftJoinSub($latestTransferReceive, "ltr", function ($join) {
                $join->on("ltr.latest_receive_id", "=", "r.id");
            })
            ->leftJoin("mbm_store_inventory.fabric_color_rolls as f", "f.roll_no", "=", "r.roll_no")
            ->leftJoin("mr_order_entry as o", "o.order_id", DB::raw("COALESCE(NULLIF(f.order_id, 0), f.gi_order_id)"))
            ->leftJoin("mr_style as s", "s.stl_id", "o.mr_style_stl_id")
            ->leftJoin("mr_season as se", "se.se_id", "s.mr_season_se_id")
            ->leftJoin("mr_material_color as c", "c.clr_id", "f.aw_clr_id")
            ->leftJoin("mr_article as a", "a.id", "f.art_id")
            ->leftJoin("mr_cat_item as i", "i.id", "f.item_id")
            ->leftJoin("mbm_store_inventory.gate_in as g", "g.id", "f.gi_id")
            ->leftJoin("mr_supplier as sup", function ($join) {
                $join->on(DB::raw("IF(a.mr_supplier_sup_id IS NULL, g.mr_supplier_id, a.mr_supplier_sup_id)"), '=', 'sup.sup_id');
            })
            ->leftJoin("mr_buyer as bu", function ($join) {
                $join->on(DB::raw("COALESCE(o.mr_buyer_b_id, g.mr_buyer_b_id)"), '=', 'bu.b_id');
            })
            ->leftJoin("mr_brand as br", "br.br_id", "o.mr_brand_br_id")
            ->select(
                "r.unit_id",
                DB::raw("CASE WHEN r.unit_id = 1 THEN 'MBM' WHEN r.unit_id = 2 THEN 'CEIL' WHEN r.unit_id = 3 THEN 'AQL' ELSE '-' END as unit"),
                "o.order_code",
                "o.order_month",
                "o.order_year",
                "o.order_qty",
                "o.pcd",
                "o.order_delivery_date as ex_factory_date",
                DB::raw("CASE WHEN o.prod_unit = 1 THEN 'MBM' WHEN o.prod_unit = 2 THEN 'CEIL' WHEN o.prod_unit = 3 THEN 'AQL' ELSE '-' END as prod_unit"),
                "o.order_type as order_type_id",
                DB::raw("CASE WHEN o.order_type = 1 THEN 'Bulk' 
                                    WHEN o.order_type = 2 THEN 'Sample' 
                                    WHEN o.order_type = 3 THEN 'Combine' 
                                    WHEN o.order_type = 4 THEN 'Chemical' 
                                    WHEN o.order_type = 5 THEN 'SMS'
                                    WHEN o.order_type = 6 THEN 'Sample Courier'
                                    WHEN o.order_type = 7 THEN '2nd Quality'
                                    WHEN o.order_type = 8 THEN 'Liability'
                                    WHEN o.order_type = 9 THEN 'Excess Quantity'
                                    WHEN o.order_type = 10 THEN 'Replenishment'
                                    WHEN o.order_type = 99 THEN 'Dummy'
                                    END as order_type"),
                "s.stl_id",
                "s.stl_no",
                "s.gender",
                "s.prd_type_id",
                "s.gmt_id",
                "s.stl_img_link",
                "se.se_name as season",
                DB::raw("CASE WHEN f.unit_id = 1 THEN 'MBM' WHEN f.unit_id = 2 THEN 'CEIL' WHEN f.unit_id = 3 THEN 'AQL' ELSE '-' END as unit"),
                "bu.b_id as mr_buyer_b_id",
                "bu.b_shortname",
                DB::raw("br.br_name as brand"),
                "sup.sup_id",
                "sup.sup_name",
                DB::raw("
                    COALESCE(
                        NULLIF(
                            JSON_UNQUOTE(
                                JSON_EXTRACT(
                                    s.unit_wise_stl_smv,
                                    CASE 
                                        WHEN o.unit_id = 1 THEN '$.mbm'
                                        WHEN o.unit_id = 2 THEN '$.ceil'
                                        WHEN o.unit_id = 3 THEN '$.aql'
                                    END
                                )
                            ),
                            ''
                        ),
                        s.stl_smv
                    ) as smv
                "),
                DB::raw("
                    ROUND(
                        (
                            CAST(
                                COALESCE(
                                    NULLIF(
                                        JSON_UNQUOTE(
                                            JSON_EXTRACT(
                                                s.unit_wise_stl_smv,
                                                CASE 
                                                    WHEN o.unit_id = 1 THEN '$.mbm'
                                                    WHEN o.unit_id = 2 THEN '$.ceil'
                                                    WHEN o.unit_id = 3 THEN '$.aql'
                                                END
                                            )
                                        ),
                                        ''
                                    ),
                                    s.stl_smv
                                ) AS DECIMAL(10,2)
                            ) * o.order_qty
                        ) / 60, 
                        3
                    ) as sah
                "),
                DB::raw("CONCAT_WS('|', c.clr_name, c.clr_addt_name) as clr_name"),
                "a.art_name",
                "a.composition",
                "a.construction",
                "i.item_name",
                "i.ref_item",
                "f.unit_id as roll_unit_id",
                "g.id as gi_id",
                "g.receive_date",
                DB::raw("CASE WHEN g.id IS NULL THEN 'N/A' ELSE 'Yes' END as gate_in"),
                DB::raw("DATEDIFF(CURDATE(), g.receive_date) AS aging"),
                DB::raw("GROUP_CONCAT(DISTINCT g.challan_no SEPARATOR ', ') as challan_no"),
                DB::raw("GROUP_CONCAT(DISTINCT g.gate_in_code SEPARATOR ', ') as gate_in_code"),
                DB::raw("GROUP_CONCAT(DISTINCT g.package SEPARATOR ', ') as package"),
                DB::raw("
                    SUM(
                        CASE 
                            WHEN r.operation = ".RollReceiveService::OPERATION_INITIAL_INVENTORY." 
                            THEN COALESCE(NULLIF(f.act_yds, 0), f.inv_yds)
                            ELSE 0 
                        END
                    ) as initial_receive
                "),
                DB::raw("
                    SUM(
                        CASE 
                            WHEN r.operation = ".RollReceiveService::OPERATION_RECEIVE_FROM_TRANSFER." 
                            AND ltr.latest_receive_id IS NOT NULL
                            THEN COALESCE(NULLIF(f.act_yds, 0), f.inv_yds)
                            ELSE 0 
                        END
                    ) as transfer_receive
                "),
                DB::raw("
                    CONCAT_WS(
                        '-',
                        COALESCE(NULLIF(f.order_id, 0), f.gi_order_id),
                        f.aw_clr_id,
                        f.art_id,
                        f.item_id,
                        f.unit_id
                    ) as grp_key
                ")
            )
            ->whereIn("r.unit_id", request()->units)
            ->whereIn("r.operation", [
                RollReceiveService::OPERATION_INITIAL_INVENTORY,
                RollReceiveService::OPERATION_RECEIVE_FROM_TRANSFER,
            ])
            ->when($filters['buyer'], fn($q, $v) =>
                $q->where(DB::raw("COALESCE(o.mr_buyer_b_id, g.mr_buyer_b_id)"), $v)
            )
            ->when($filters['mill'], fn($q, $v) =>
                $q->where('g.mr_supplier_id', $v)
            )
            ->when($filters['package'], fn($q, $v) =>
                $q->where('g.package', $v)
            )
            ->when($filters['challan'], fn($q, $v) =>
                $q->where('g.challan_no', 'LIKE', "%{$v}%")
            )
            ->when($filters['articles'], fn($q, $v) =>
                $q->whereIn('f.art_id', $v)
            )
            ->when($filters['styles'], fn($q, $v) =>
                $q->whereIn('s.stl_id', $v)
            )
            ->when($filters['orders'], function ($q, $v) {
                $q->where(function ($sub) use ($v) {
                    $sub->whereIn('f.order_id', $v)
                        ->orWhereIn('f.gi_order_id', $v);
                });
            })
            ->when($filters['orderType'], fn($q, $v) =>
                $q->where('o.order_type', $v)
            )
            ->when($filters['colors'], fn($q, $v) =>
                $q->whereIn('f.aw_clr_id', $v)
            )
            ->when($filters['items'], fn($q, $v) =>
                $q->whereIn('f.item_id', $v)
            )
            ->when($filters['itemId'], fn($q, $v) =>
                $q->whereIn('f.item_id', $v)
            )
            ->when($filters['itemsAlt'], fn($q, $v) =>
                $q->whereIn('f.item_id', $v)
            )
            ->when($filters['exFty'], fn($q, $v) =>
                $q->where('o.order_delivery_date', $v)
            )
            ->when($filters['qty'], fn($q, $v) =>
                $q->where('o.order_qty', $v)
            )
            ->groupBy(
                DB::raw("COALESCE(NULLIF(f.order_id, 0), f.gi_order_id)"),
                "f.aw_clr_id",
                "f.art_id",
                "f.item_id",
                "f.unit_id"
            )
            ->get()
            ->keyBy("grp_key");

        $orderExpr = "
            CASE
                WHEN pc.os_order_id IS NOT NULL 
                    THEN pc.final_order_id
                ELSE COALESCE(NULLIF(pc.order_id, 0), pc.gi_order_id, f.order_id, f.gi_order_id)
            END
        ";

        $colorExpr = "
            CASE
                WHEN pc.os_order_id IS NOT NULL 
                    THEN pc.final_clr_id
                ELSE COALESCE(NULLIF(pc.aw_clr_id, 0), NULLIF(r.aw_clr_id, 0), pc.clr_id)
            END
        ";

        $articleExpr = "COALESCE(NULLIF(pc.art_id, 0), r.art_id)";

        $transfers = DB::table("mbm_production.pr_challan_master as m")
            ->select([
                "m.unit_id",
                DB::raw("CASE WHEN m.unit_id = 1 THEN 'MBM' WHEN m.unit_id = 2 THEN 'CEIL' WHEN m.unit_id = 3 THEN 'AQL' ELSE '-' END as unit"),
                DB::raw("$orderExpr as order_id"),
                DB::raw("$colorExpr as clr_id"),
                DB::raw("$articleExpr as art_id"),
                "f.item_id",
                "m.unit_id",

                DB::raw("MAX(pc.id) as cid"),
                DB::raw("MAX(r.id) as rid"),

                DB::raw("
                    SUM(
                        CASE 
                            WHEN pc.os_order_id IS NULL
                            AND m.store_rcv_status IN (1, 2)
                            THEN pc.transfer_qty
                            ELSE 0
                        END
                    ) as internal_transfer_qty
                "),

                DB::raw("
                    SUM(
                        CASE 
                            WHEN pc.os_order_id IS NOT NULL
                            THEN pc.transfer_qty
                            ELSE 0
                        END
                    ) as gsl_transfer_qty
                "),

                DB::raw("
                    CONCAT_WS(
                        '-',
                        $orderExpr,
                        $colorExpr,
                        $articleExpr,
                        f.item_id,
                        m.unit_id
                    ) as grp_key
                "),

                "o.order_code","o.order_month",
                "o.order_year",
                "o.order_qty",
                "o.pcd",
                "o.order_delivery_date as ex_factory_date",
                DB::raw("CASE WHEN o.prod_unit = 1 THEN 'MBM' WHEN o.prod_unit = 2 THEN 'CEIL' WHEN o.prod_unit = 3 THEN 'AQL' ELSE '-' END as prod_unit"),
                "o.order_type as order_type_id",
                DB::raw("CASE WHEN o.order_type = 1 THEN 'Bulk' 
                                    WHEN o.order_type = 2 THEN 'Sample' 
                                    WHEN o.order_type = 3 THEN 'Combine' 
                                    WHEN o.order_type = 4 THEN 'Chemical' 
                                    WHEN o.order_type = 5 THEN 'SMS'
                                    WHEN o.order_type = 6 THEN 'Sample Courier'
                                    WHEN o.order_type = 7 THEN '2nd Quality'
                                    WHEN o.order_type = 8 THEN 'Liability'
                                    WHEN o.order_type = 9 THEN 'Excess Quantity'
                                    WHEN o.order_type = 10 THEN 'Replenishment'
                                    WHEN o.order_type = 99 THEN 'Dummy'
                                    END as order_type"),
                "s.stl_id",
                "s.stl_no",
                "s.gender",
                "s.prd_type_id",
                "s.gmt_id",
                "s.stl_img_link",
                "se.se_name as season",
                DB::raw("
                    COALESCE(
                        NULLIF(
                            JSON_UNQUOTE(
                                JSON_EXTRACT(
                                    s.unit_wise_stl_smv,
                                    CASE 
                                        WHEN o.unit_id = 1 THEN '$.mbm'
                                        WHEN o.unit_id = 2 THEN '$.ceil'
                                        WHEN o.unit_id = 3 THEN '$.aql'
                                    END
                                )
                            ),
                            ''
                        ),
                        s.stl_smv
                    ) as smv
                "),
                DB::raw("
                    ROUND(
                        (
                            CAST(
                                COALESCE(
                                    NULLIF(
                                        JSON_UNQUOTE(
                                            JSON_EXTRACT(
                                                s.unit_wise_stl_smv,
                                                CASE 
                                                    WHEN o.unit_id = 1 THEN '$.mbm'
                                                    WHEN o.unit_id = 2 THEN '$.ceil'
                                                    WHEN o.unit_id = 3 THEN '$.aql'
                                                END
                                            )
                                        ),
                                        ''
                                    ),
                                    s.stl_smv
                                ) AS DECIMAL(10,2)
                            ) * o.order_qty
                        ) / 60, 
                        3
                    ) as sah
                "),
                DB::raw("CONCAT_WS('|', mc.clr_name, mc.clr_addt_name) as clr_name"),
                "a.art_name",
                "a.composition",
                "a.construction",
                "i.item_name",
                "i.ref_item",
                DB::raw("CASE WHEN f.unit_id = 1 THEN 'MBM' WHEN f.unit_id = 2 THEN 'CEIL' WHEN f.unit_id = 3 THEN 'AQL' ELSE '-' END as unit"),
                "bu.b_id as mr_buyer_b_id",
                "bu.b_shortname",
                DB::raw("br.br_name as brand"),
                "sup.sup_id",
                "sup.sup_name",
                "f.unit_id as roll_unit_id",
                "g.id as gi_id",
                "g.receive_date",
                DB::raw("DATEDIFF(CURDATE(), g.receive_date) AS aging"),
                DB::raw("CASE WHEN g.id IS NULL THEN 'N/A' ELSE 'Yes' END as gate_in"),
                DB::raw("GROUP_CONCAT(DISTINCT g.challan_no SEPARATOR ', ') as challan_no"),
                DB::raw("GROUP_CONCAT(DISTINCT g.gate_in_code SEPARATOR ', ') as gate_in_code"),
                DB::raw("GROUP_CONCAT(DISTINCT g.package SEPARATOR ', ') as package")
            ])
            ->leftJoin("mbm_production.pr_challan_child_general as pc", "pc.pr_challan_master_id", "=", "m.id")
            ->leftJoin("mbm_store_inventory.fabric_color_rolls as f", "f.roll_no", "=", "pc.roll_no")
            ->leftJoin("mbm_store_inventory.transfer_challan_rolls as r", function ($join) {
                $join->on("r.tc_id", "=", "m.id")
                    ->on("r.fcr_id", "=", "f.id");
            })
            ->leftJoin("mr_order_entry as o", "o.order_id", "=", DB::raw($orderExpr))
            ->leftJoin("mr_style as s", "s.stl_id", "o.mr_style_stl_id")
            ->leftJoin("mr_season as se", "se.se_id", "s.mr_season_se_id")
            ->leftJoin("mr_material_color as mc", "mc.clr_id", "=", DB::raw($colorExpr))
            ->leftJoin("mr_article as a", "a.id", "=", DB::raw($articleExpr))
            ->leftJoin("mr_cat_item as i", "i.id", "=", "f.item_id")
            ->leftJoin("mbm_store_inventory.gate_in as g", "g.id", "f.gi_id")
            ->leftJoin("mr_supplier as sup", function ($join) {
                $join->on(DB::raw("IF(a.mr_supplier_sup_id IS NULL, g.mr_supplier_id, a.mr_supplier_sup_id)"), '=', 'sup.sup_id');
            })
            ->leftJoin("mr_buyer as bu", function ($join) {
                $join->on(DB::raw("COALESCE(o.mr_buyer_b_id, g.mr_buyer_b_id)"), '=', 'bu.b_id');
            })
            ->leftJoin("mr_brand as br", "br.br_id", "o.mr_brand_br_id")
            ->whereIn("m.unit_id", request()->units)
            ->whereNotIn("f.unit_id", request()->units)
            ->where("m.challan_type", 3)
            ->where("m.rm_garment", 1)
            ->where("m.material_type", 1)
            ->where(function ($q) {
                $q->whereNotNull("pc.os_order_id")
                    ->orWhere(function ($qq) {
                        $qq->whereNull("pc.os_order_id")
                            ->whereIn("m.store_rcv_status", [1, 2]);
                    });
            })
            ->when(!empty($searchableBuyer), function ($q) use ($searchableBuyer) {
                $q->where(DB::raw("COALESCE(o.mr_buyer_b_id, g.mr_buyer_b_id)"), (int) $searchableBuyer);
            })
            ->when(!empty($search['mill']) && (int) $search['mill'] > 0, function ($q) use ($search) {
                $q->where('g.mr_supplier_id', (int) $search['mill']);
            })
            ->when(!empty($search['package']), function ($q) use ($search) {
                $q->where('g.package', $search['package']);
            })
            ->when(!empty($search['challan_no']), function ($q) use ($search) {
                $q->where('g.challan_no', 'LIKE', '%' . $search['challan_no'] . '%');
            })
            ->when(!empty($searchableArticles), function ($q) use ($searchableArticles, $articleExpr) {
                $q->whereIn(DB::raw($articleExpr), $searchableArticles);
            })
            ->when(!empty($searchableStyles), function ($q) use ($searchableStyles) {
                $q->whereIn('s.stl_id', $searchableStyles);
            })
            ->when(!empty($searchableOrders), function ($q) use ($searchableOrders, $orderExpr) {
                $q->whereIn(DB::raw($orderExpr), $searchableOrders);
            })
            ->when(!is_null($searchableOrderType), function ($q) use ($searchableOrderType) {
                $q->where('o.order_type', $searchableOrderType);
            })
            ->when(!empty($searchableColors), function ($q) use ($searchableColors, $colorExpr) {
                $q->whereIn(DB::raw($colorExpr), $searchableColors);
            })
            ->when(!empty($searchableItems), function ($q) use ($searchableItems) {
                $q->whereIn('f.item_id', $searchableItems);
            })
            ->when(!empty($itemId), function ($q) use ($itemId) {
                $q->whereIn('f.item_id', $itemId);
            })
            ->when(!empty($items), function ($q) use ($items) {
                $q->whereIn('f.item_id', $items);
            })
            ->when(!empty($search['ex_fty_date']), function ($q) use ($search) {
                $q->where('o.order_delivery_date', $search['ex_fty_date']);
            })
            ->when(!empty($search['odr_qty']), function ($q) use ($search) {
                $q->where('o.order_qty', $search['odr_qty']);
            })
            ->groupBy(
                DB::raw($orderExpr),
                DB::raw($colorExpr),
                DB::raw($articleExpr),
                "f.item_id",
                "m.unit_id",
                "o.order_code",
                "mc.clr_name",
                "a.art_name",
                "i.item_name"
            )
            ->get()
            ->keyBy("grp_key");

        $receivedUsedKeys = [];
        $transferUsedKeys = [];

        $flags = ['has_incomplete', 'has_receive', 'has_claim', 'with_non_qc', 'has_relaxation'];
        if (collect($flags)->contains(function ($flag) { return filter_var(request($flag), FILTER_VALIDATE_BOOLEAN); })) {
            // performing inprocess
            $data = DB::table("mbm_store_inventory.fabric_color_rolls as f")
                        ->select(
                            "gi.import_master_id",
                            "f.unit_id",
                            DB::raw("CASE WHEN f.unit_id = 1 THEN 'MBM' WHEN f.unit_id = 2 THEN 'CEIL' WHEN f.unit_id = 3 THEN 'AQL' ELSE '-' END as unit"),
                            DB::raw("COALESCE(f.order_id, f.gi_order_id) as order_id"),
                            // "f.order_id as f_order_id",
                            // "f.gi_order_id as gi_order_id",
                            "bu.b_id as mr_buyer_b_id",
                            "bu.b_shortname",
                            DB::raw("br.br_name as brand"),
                            "mo.order_code as order_code",
                            "mo.order_month",
                            "mo.order_year",
                            "mo.order_qty",
                            "mo.pcd",
                            "mo.order_delivery_date as ex_factory_date",
                            DB::raw("CASE WHEN mo.prod_unit = 1 THEN 'MBM' WHEN mo.prod_unit = 2 THEN 'CEIL' WHEN mo.prod_unit = 3 THEN 'AQL' ELSE '-' END as prod_unit"),
                            "mo.order_type as order_type_id",
                            DB::raw("CASE WHEN mo.order_type = 1 THEN 'Bulk' 
                                                WHEN mo.order_type = 2 THEN 'Sample' 
                                                WHEN mo.order_type = 3 THEN 'Combine' 
                                                WHEN mo.order_type = 4 THEN 'Chemical' 
                                                WHEN mo.order_type = 5 THEN 'SMS'
                                                WHEN mo.order_type = 6 THEN 'Sample Courier'
                                                WHEN mo.order_type = 7 THEN '2nd Quality'
                                                WHEN mo.order_type = 8 THEN 'Liability'
                                                WHEN mo.order_type = 9 THEN 'Excess Quantity'
                                                WHEN mo.order_type = 10 THEN 'Replenishment'
                                                WHEN mo.order_type = 99 THEN 'Dummy'
                                                END as order_type"),
                            "st.stl_id",
                            "st.stl_no",
                            "st.gender",
                            "st.prd_type_id",
                            "st.gmt_id",
                            "st.stl_img_link",
                            "se.se_name as season",
                            DB::raw("
                                COALESCE(
                                    NULLIF(
                                        JSON_UNQUOTE(
                                            JSON_EXTRACT(
                                                st.unit_wise_stl_smv,
                                                CASE 
                                                    WHEN mo.unit_id = 1 THEN '$.mbm'
                                                    WHEN mo.unit_id = 2 THEN '$.ceil'
                                                    WHEN mo.unit_id = 3 THEN '$.aql'
                                                END
                                            )
                                        ),
                                        ''
                                    ),
                                    st.stl_smv
                                ) as smv
                            "),
                            DB::raw("
                                ROUND(
                                    (
                                        CAST(
                                            COALESCE(
                                                NULLIF(
                                                    JSON_UNQUOTE(
                                                        JSON_EXTRACT(
                                                            st.unit_wise_stl_smv,
                                                            CASE 
                                                                WHEN mo.unit_id = 1 THEN '$.mbm'
                                                                WHEN mo.unit_id = 2 THEN '$.ceil'
                                                                WHEN mo.unit_id = 3 THEN '$.aql'
                                                            END
                                                        )
                                                    ),
                                                    ''
                                                ),
                                                st.stl_smv
                                            ) AS DECIMAL(10,2)
                                        ) * mo.order_qty
                                    ) / 60, 
                                    3
                                ) as sah
                            "),
                            // DB::raw("
                            //     COALESCE(
                            //         NULLIF(
                            //             JSON_UNQUOTE(
                            //                 JSON_EXTRACT(
                            //                     s.unit_wise_production_smv,
                            //                     CASE 
                            //                         WHEN o.prod_unit = 1 THEN '$.mbm'
                            //                         WHEN o.prod_unit = 2 THEN '$.ceil'
                            //                         WHEN o.prod_unit = 3 THEN '$.aql'
                            //                     END
                            //                 )
                            //             ),
                            //             ''
                            //         ),
                            //         s.production_smv
                            //     ) as production_smv
                            // "),
                            "f.aw_clr_id as clr_id",
                            "clr.clr_name",
                            "clr.clr_addt_name",
                            "a.id as art_id",
                            "sup.sup_id",
                            "sup.sup_name",
                            "a.art_name",
                            "a.composition",
                            "a.construction",
                            "i.id as item_id",
                            "i.item_name",
                            "i.ref_item",
                            "f.unit_id as roll_unit_id",
                            "gi.id as gi_id",
                            "gi.receive_date",
                            DB::raw("DATEDIFF(CURDATE(), gi.receive_date) AS aging"),
                            DB::raw("CASE WHEN f.headcut_date IS NOT NULL THEN DATEDIFF(CURDATE(), MAX(f.headcut_date)) ELSE NULL END AS headcut_aging"),
                            DB::raw("GROUP_CONCAT(DISTINCT f.headcut_date SEPARATOR ', ') as headcut_dates"),
                            "gid.id as gi_child_id",
                            DB::raw("CASE WHEN gi.id IS NULL THEN 'N/A' ELSE 'Yes' END as gate_in"),

                            "pi.id as pi_id",
                            // "pi.pi_no",
                            DB::raw("GROUP_CONCAT(DISTINCT pi.pi_no SEPARATOR ', ') as pi_no"),
                            DB::raw("CASE WHEN pid.id IS NULL THEN 'N/A' ELSE 'Yes' END as pi"),
                            "pidq.id as pidq_id", 
                            "pidq.consumption", 
                            DB::raw("ROUND(SUM(pidq.consumption * pidq.pi_qty) / SUM(pidq.pi_qty), 2) AS weighted_cons"),
                            "f.gi_pi_id", 
                            "f.bom_id",
                            DB::raw("COUNT(CASE WHEN f.checked = 1 THEN 1 END) as checked_rolls"),

                            DB::raw("SUM(CASE WHEN f.roll_type IN (1, 2, 3) THEN COALESCE(NULLIF(f.act_yds, 0), f.inv_yds) ELSE 0 END) as receive"),

                            // Liability fabric count
                            DB::raw("SUM(CASE WHEN f.is_liability = true THEN COALESCE(NULLIF(f.act_yds, 0), f.inv_yds) ELSE 0 END) as liability_qty"),
                            DB::raw("COUNT(CASE WHEN f.is_liability = true THEN 1 END) as liability_rolls"),

                            // Inprocess qty
                            DB::raw("SUM(CASE WHEN f.is_headcut = false AND f.is_liability = false AND f.roll_type IN (1, 2, 3) THEN COALESCE(NULLIF(f.act_yds, 0), f.inv_yds) ELSE 0 END) as inprocess_qty"),
                            DB::raw("COUNT(CASE WHEN f.is_headcut = false AND f.is_liability = false AND f.roll_type IN (1, 2, 3) THEN 1 END) as inprocess_rolls"),
                            // DB::raw("GROUP_CONCAT(CASE WHEN f.is_headcut = true AND f.is_liability = false AND f.roll_type IN (1, 2, 3) THEN f.roll_no END SEPARATOR ', ') as nci_rolls"),

                            // Inventory Non QC
                            DB::raw("SUM(CASE WHEN f.is_headcut = true AND f.is_liability = false AND f.roll_type IN (1, 2, 3) THEN COALESCE(NULLIF(f.act_yds, 0), f.inv_yds) ELSE 0 END) as non_qc_inv"),
                            DB::raw("COUNT(CASE WHEN f.is_headcut = true AND f.is_liability = false AND f.roll_type IN (1, 2, 3) THEN 1 END) as non_qc_inv_rolls"),

                            // Claimed qty and roll count
                            DB::raw("SUM(CASE WHEN f.roll_type = 2 THEN COALESCE(NULLIF(f.act_yds, 0), f.inv_yds) ELSE 0 END) as claimed_qty"),
                            DB::raw("COUNT(CASE WHEN f.roll_type = 2 THEN 1 END) as claimed_rolls"),

                            // Deleted qty and roll count
                            DB::raw("SUM(CASE WHEN f.roll_type = 4 THEN COALESCE(NULLIF(f.act_yds, 0), f.inv_yds) ELSE 0 END) as deleted_qty"),
                            DB::raw("COUNT(CASE WHEN f.roll_type = 4 THEN 1 END) as deleted_rolls"),

                            // Relaxation
                            DB::raw("SUM(CASE WHEN f.relaxation_status = 2 THEN (COALESCE(NULLIF(f.act_yds, 0), f.inv_yds)) ELSE 0 END) as relaxation"),
                            DB::raw("SUM(CASE WHEN f.relaxation_status = 2 THEN 1 END) as relaxation_rolls"),
                            DB::raw("GROUP_CONCAT(DISTINCT CASE WHEN f.relaxation_status = 2 THEN f.roll_no END SEPARATOR ', ') as relaxation_roll_no"),

                            // Gate-in details
                            DB::raw("GROUP_CONCAT(DISTINCT gi.id SEPARATOR ', ') as gi_ids"),
                            DB::raw("GROUP_CONCAT(DISTINCT gi.challan_no SEPARATOR ', ') as challan_no"),
                            DB::raw("GROUP_CONCAT(DISTINCT gi.gate_in_code SEPARATOR ', ') as gate_in_code"),
                            DB::raw("GROUP_CONCAT(DISTINCT gi.package SEPARATOR ', ') as package")
                        )
                        // ->leftJoin("mbm_store_inventory.roll_receives as rr", function ($q) {
                        //     $q->where("rr.roll_no", "f.roll_no")
                        //         ->whereIn("unit_id", request()->units)
                        //         ->where("operation", RollReceiveService::OPERATION_INITIAL_INVENTORY);
                        // })
                        ->leftJoin("mbm_store_inventory.gate_in as gi", "gi.id", "f.gi_id")
                        ->leftJoin("mbm_store_inventory.gate_in_details as gid", "gid.id", "f.gi_child_id")
                        // ->leftJoin("mr_order_entry as mo", "mo.order_id", DB::raw("COALESCE(f.order_id, f.gi_order_id)"))
                        ->leftJoin("mr_order_entry as mo", DB::raw("COALESCE(f.order_id, f.gi_order_id)"), "=", "mo.order_id")
                        ->leftJoin("mr_cat_item as i", function ($join) {
                            $join->on(DB::raw("IF(gid.id IS NOT NULL, gid.mr_cat_item_id, f.item_id)"), '=', 'i.id');
                        })
                        ->leftJoin("mr_article as a", "a.id", "f.art_id")
                        ->leftJoin("mr_material_color as clr", "clr.clr_id", "f.aw_clr_id")
                        ->leftJoin("mbm_store_inventory.st_inventory as inv", "inv.roll", "f.roll_no")
                        // ->leftJoin("mr_supplier as sup", "sup.sup_id", "a.mr_supplier_sup_id")
                        ->leftJoin("mr_supplier as sup", function ($join) {
                            $join->on(DB::raw("IF(a.mr_supplier_sup_id IS NULL, gi.mr_supplier_id, a.mr_supplier_sup_id)"), '=', 'sup.sup_id');
                        })

                        // ->leftJoin("mr_buyer as bu", "bu.b_id", "mo.mr_buyer_b_id")
                        ->leftJoin("mr_buyer as bu", function ($join) {
                            // $join->on(DB::raw("IF(f.order_id IS NULL, gi.mr_buyer_b_id, mo.mr_buyer_b_id)"), '=', 'bu.b_id');
                            $join->on(DB::raw("COALESCE(mo.mr_buyer_b_id, gi.mr_buyer_b_id)"), '=', 'bu.b_id');
                        })
                        ->leftJoin("mr_brand as br", "br.br_id", "mo.mr_brand_br_id")
                        ->leftJoin("mr_style as st", "st.stl_id", "mo.mr_style_stl_id")
                        ->leftJoin("mr_season as se", "se.se_id", "st.mr_season_se_id")
                        ->leftJoin('cm_pi_details as pid', "pid.id", "gid.cm_pi_details_id")
                        ->leftJoin('cm_pi_details as pidq', function ($q) {
                            $q->on('pidq.pi_id', '=', 'f.gi_pi_id')
                            ->on('pidq.mr_order_bom_costing_booking_id', '=', 'f.bom_id');
                        })
                        ->leftJoin('cm_pi_master as pi', function ($join) {
                            $join->on(DB::raw("
                                CASE
                                    WHEN f.gi_pi_id IS NOT NULL THEN f.gi_pi_id
                                    WHEN pid.pi_id IS NOT NULL THEN pid.pi_id
                                    ELSE NULL
                                END
                            "), '=', 'pi.id');
                        })
                        // ->leftJoin('cm_pi_master as pi', "pi.id", "pid.pi_id")
                        ->whereNull('inv.roll')
                        ->whereIn('f.roll_type', [1, 2, 3]) // discard deleted, 4 => deleted
                        ->whereIn('f.unit_id', request()->units)
                        ->when(!empty($searchableBuyer), function ($q) use ($searchableBuyer) {
                            $q->where(DB::raw("COALESCE(mo.mr_buyer_b_id, gi.mr_buyer_b_id)"), (int) $searchableBuyer);
                        })
                        ->when(!empty($search['mill']) && (int)$search['mill'] > 0, function ($q) use ($search) {
                            // dd($search->mill);
                            $q->where('gi.mr_supplier_id', (int) $search['mill']);
                        })
                        ->when(!empty($search['package']) && (int)$search['package'] > 0, function ($q) use ($search) {
                            $q->where('gi.package', (int) $search['package']);
                        })
                        ->when(!empty($search['challan_no']) && strlen($search['challan_no']) > 0, function ($q) use ($search) {
                            $q->where('gi.challan_no', 'LIKE', '%'.$search['challan_no'].'%');
                        })
                        ->when(!is_null($searchableArticles), function ($q) use ($searchableArticles) {
                            $q->whereIn('f.art_id', $searchableArticles);
                        })
                        ->when(!is_null($searchableStyles), function ($q) use ($searchableStyles) {
                            // dump($searchableStyles);
                            $q->whereIn('st.stl_id', $searchableStyles);
                        })
                        ->when(!is_null($searchableOrders) && is_array($searchableOrders) && count($searchableOrders) > 0, function ($q) use ($searchableOrders) {
                            $q->where(function ($sub) use ($searchableOrders) {
                                $sub->whereIn('f.order_id', $searchableOrders)
                                    ->orWhereIn('f.gi_order_id', $searchableOrders);
                            });
                        })
                        ->when(!is_null($searchableOrderType), function ($q) use ($searchableOrderType) {
                            $q->where('mo.order_type', $searchableOrderType);
                        })
                        ->when(!is_null($searchableColors), function ($q) use ($searchableColors) {
                            $q->whereIn('f.aw_clr_id', $searchableColors);
                        })
                        ->when(!is_null($searchableItems), function ($q) use ($searchableItems) {
                            $q->whereIn('f.item_id', $searchableItems);
                        })
                        ->when(!is_null($itemId), function ($q) use ($itemId) {
                            $q->whereIn('f.item_id', $itemId);
                        })
                        ->when(!empty($items), function ($q) use ($items) {
                            $q->whereIn('f.item_id', $items);
                        })
                        ->when(!empty($search['ex_fty_date']), function ($q) use ($search) {
                            $q->where('mo.order_delivery_date', $search['ex_fty_date']);
                        })
                        ->when(!empty($search['odr_qty']), function ($q) use ($search) {
                            $q->where('mo.order_qty', $search['odr_qty']);
                        })
                        ->when(!is_null($searchablePis), function ($q) use ($searchablePis) {
                            $q->whereIn('pi.id', $searchablePis);
                        })
                        ->when(request()->has('report_type') && request()->report_type == self::REPORT_TYPE_LIABILITY, function ($q) {
                            $q->where("f.is_liability", true);
                        })
                        ->when(request()->has('report_type') && request()->report_type == self::REPORT_TYPE_SMS, function ($q) {
                            $q->where("mo.order_type", OrderEntry::ORDER_TYPE_SMS);
                        })
                        ->when(request()->has('report_type') && request()->report_type == self::REPORT_TYPE_CLAIM, function ($q) {
                            $q->where("f.roll_type", FabricColorRoll::FABRIC_CLAIMED);
                        })
                        ->when(request()->report_type == self::REPORT_TYPE_RETURN, function ($q) {
                            $q->join('mbm_store_inventory.st_return_roll as rr', 'f.roll_no', '=', 'rr.roll_no')
                            ->whereExists(function ($subQuery) {
                                $subQuery->select(DB::raw(1))
                                        ->from('mbm_store_inventory.st_return_roll')
                                        ->whereColumn('mbm_store_inventory.st_return_roll.roll_no', 'f.roll_no');
                            });
                        })
                        ->when(request()->report_type == self::REPROT_TYPE_EXCESS, function ($q) {
                            $q->where("f.is_excess", true);
                        })
                        ->when(!is_null($agingDate), function ($q) use ($agingDate) {
                            $q->where("gi.receive_date", '<', $agingDate);
                        })
                        
                        // ->where("f.relaxation_status" , 2)
                        ->where('gi.packing_status', 2)
                        // ->where('f.inv_yds', '>', 0);
                        ->where(DB::raw("COALESCE(NULLIF(f.act_yds, 0), f.inv_yds)"), '>', 0);

            if (request()->report_type == FabricColorRoll::REPORT_TYPE_SAMPLE) {
                $data->where('gi.pi_type', 1);
            }
            if (request()->report_type == FabricColorRoll::REPORT_TYPE_BULK) {
                $data->whereNotIn('gi.pi_type', [1]);
            }
            // $data = $data->where('f.roll_no', 25100012742);

            $data = $data->groupBy(
                            DB::raw("COALESCE(f.order_id, f.gi_order_id)"),
                            "bu.b_shortname",
                            "mo.order_code",
                            "st.stl_no",
                            "f.aw_clr_id",
                            "clr.clr_name",
                            "clr.clr_addt_name",
                            "sup.sup_name",
                            "a.id",
                            "a.art_name",
                            "a.composition",
                            "a.construction",
                            "i.id",
                            "i.item_name",
                            "f.unit_id"
                        )
                        ->get();

            foreach ($data as $row) {
                $key = implode('-', [
                    $row->order_id ?? '-',
                    $row->clr_id ?? '-',
                    $row->art_id ?? '-',
                    $row->item_id ?? '-',
                    $row->roll_unit_id ?? '-',
                    $row->gi_ids
                ]);

                // issue key
                $_key = implode('-', [
                    $row->order_id ?? '-',
                    $row->clr_id ?? '-',
                    $row->art_id ?? '-',
                    $row->item_id ?? '-',
                    $row->roll_unit_id ?? '-'
                ]);

                $__key = implode('-', [
                    $row->order_id ?? '-',
                    $row->clr_id ?? '-',
                    $row->art_id ?? '-',
                    $row->item_id ?? '-',
                    $row->unit_id ?? '-'
                ]);

                if (isset($receives[$__key])) {
                    $receivedUsedKeys[] = $__key;
                }

                if (isset($transfers[$__key])) {
                    $transferUsedKeys[] = $__key;
                }

                if (!isset($grpKey[$_key])) {
                    $grpKey[] = $_key;
                }

                $serial++;

                $groupedData[$key] = [
                    'serial'                    => $serial,
                    'issue_key'                 => $_key,
                    'import_id'                 => $row->import_master_id,
                    'unit_id'                   => $row->unit_id,
                    'unit'                      => $row->unit,
                    'receive_date'              => $row->receive_date,
                    'aging'                     => $row->aging,
                    'headcut_aging'             => $row->headcut_aging,
                    'headcut_dates'             => $row->headcut_dates,
                    'additional_aging'          => null,
                    'roll_unit_id'              => $row->roll_unit_id,
                    'gi_child_id'               => $row->gi_child_id,
                    'item_id'                   => $row->item_id,
                    'item_name'                 => $row->item_name,
                    'ref_item'                  => $row->ref_item,
                    'mr_buyer_b_id'             => $row->mr_buyer_b_id,
                    'buyer'                     => $row->b_shortname,
                    'brand'                     => $row->brand,
                    'order_id'                  => $row->order_id,
                    'order_code'                => $row->order_code,
                    'order_month'               => $row->order_month,
                    'order_year'                => $row->order_year,
                    'order_qty'                 => $row->order_qty,
                    'pcd'                       => $row->pcd,
                    'ex_factory_date'           => $row->ex_factory_date,
                    'prod_unit'                 => $row->prod_unit,
                    'order_type_id'             => $row->order_type_id,
                    'order_type'                => $row->order_type,
                    'stl_id'                    => $row->stl_id,
                    'stl_no'                    => $row->stl_no,
                    'gender'                    => $row->gender,
                    'stl_img_link'              => $row->stl_img_link,
                    'season'                    => $row->season,
                    'product_type'              => $productType[$row->prd_type_id]->prd_type_name ?? '-',
                    'garment_type'              => $garmentType[$row->gmt_id]->gmt_name ?? '-',
                    'smv'                       => $row->smv,
                    'sah'                       => $row->sah,
                    'sup_id'                    => $row->sup_id,
                    'sup_name'                  => $row->sup_name,
                    'art_id'                    => $row->art_id,
                    'art_name'                  => $row->art_name,
                    'composition'               => $row->composition,
                    'construction'              => $row->construction,
                    'aw_clr_id'                 => $row->clr_id,
                    'color'                     => trim("{$row->clr_name} | {$row->clr_addt_name}", ' |'),
                    'gate_in'                   => $row->gate_in,
                    'gi_id'                     => $row->gi_id,
                    'gi_ids'                    => explode(', ', $row->gi_ids),
                    'challan_no'                => $row->challan_no,
                    'gate_in_code'              => $row->gate_in_code,
                    'package'                   => $row->package,
                    'pi'                        => $row->pi,
                    'pi_id'                     => $row->pi_id,
                    'pi_no'                     => $row->pi_no,
                    'w_cons'                    => $row->weighted_cons,
                    'liability_qty'             => $row->liability_qty,
                    'liability_rolls'           => $row->liability_rolls,
                    'store_in_hand'             => round((float) $row->inprocess_qty + $row->non_qc_inv + $row->liability_qty,  2),
                    'store_in_hand_rolls'       => (int) $row->inprocess_rolls + (int) $row->non_qc_inv_rolls + (int) $row->liability_rolls,
                    'checked_rolls'             => (int) $row->checked_rolls,
                    'incomplete_stock_qty'      => round((float) $row->inprocess_qty, 2),
                    'inprocess_rolls'           => (int) $row->inprocess_rolls,
                    'total_claimed_yds'         => round((float) $row->claimed_qty, 2),
                    'total_claimed_rolls'       => (int) $row->claimed_rolls,
                    'deleted_qty'               => round((float) $row->deleted_qty, 2),
                    'deleted_rolls'             => (int) $row->deleted_rolls,
                    'non_qc_inv'                => round((float) $row->non_qc_inv, 2),
                    'non_qc_inv_rolls'          => (int) $row->non_qc_inv_rolls,
                    
                    'sqc_inventory_qty'         => (float) 0,
                    'sqc_inventory_rolls'       => (int) 0,
                    
                    'qc_inventory_qty'          => (float) 0,
                    'qc_inventory_rolls'        => (int) 0,
                    
                    'inventory_qty'             => (float) 0,
                    'inventory_rolls'           => (int) 0,
                    'inv_total_qty'             => round(((float) 0 + (float) $row->non_qc_inv), 2),
                    'stock_qty'                 => (float) 0,
                    'stock_rolls'               => (int) 0,
                    'leftover'                  => (float) 0,
                    'leftover_rolls'            => (int) 0,
                    // 'receive'                   => (float) $row->receive,
                    'initial_receive'           => (float) ($receives[$__key]->initial_receive ?? 0),
                    'transfer_receive'          => (float) ($receives[$__key]->transfer_receive ?? 0),
                    'receive'                   => ($receives[$__key]->initial_receive ?? 0) + ($receives[$__key ]->transfer_receive ?? 0),
                    'internal_transfer_qty'     => (float) ($transfers[$__key]->internal_transfer_qty ?? 0),
                    'gsl_transfer_qty'          => (float) ($transfers[$__key]->gsl_transfer_qty ?? 0),
                    'transfer_qty'              => ($transfers[$__key]->internal_transfer_qty ?? 0) + ($transfers[$__key]->gsl_transfer_qty ?? 0),
                    'issue'                     => 0,
                    'relaxation'                => (float) $row->relaxation,
                    'ralaxation_roll_count'     => (int) $row->relaxation_rolls,
                    'relaxation_roll_no'        => $row->relaxation_roll_no,
                ];
            }
        }

        $flags = ['has_inventory', 'has_stock', 'has_leftover', 'has_receive', 'with_qc', 'has_relaxation', 'has_issue'];
        if (collect($flags)->contains(function ($flag) { return filter_var(request($flag), FILTER_VALIDATE_BOOLEAN); })) {
            // performing inventory
            $invQuery = DB::table("mbm_store_inventory.fabric_color_rolls AS f")
                        ->select(
                            "gi.import_master_id",
                            "inv.unit_id",
                            DB::raw("CASE WHEN inv.unit_id = 1 THEN 'MBM' WHEN inv.unit_id = 2 THEN 'CEIL' WHEN inv.unit_id = 3 THEN 'AQL' ELSE '-' END as unit"),
                            "inv.order_id",
                            // "bu1.b_id as mo_buyer_id",
                            // "bu2.b_id as gi_buyer_id",
                            // DB::raw("COALESCE(bu1.b_shortname, bu2.b_shortname) as b_shortname"),
                            // DB::raw("COALESCE(bu1.b_id, bu2.b_id) as mr_buyer_b_id"),
                            "bu.b_id as mr_buyer_b_id",
                            "bu.b_shortname as b_shortname",
                            DB::raw("br.br_name as brand"),
                            "mo.order_id",
                            "mo.order_code as order_code",
                            "mo.order_month",
                            "mo.order_year",
                            "mo.order_qty",
                            "mo.pcd",
                            "mo.order_delivery_date as ex_factory_date",
                            DB::raw("CASE WHEN mo.prod_unit = 1 THEN 'MBM' WHEN mo.prod_unit = 2 THEN 'CEIL' WHEN mo.prod_unit = 3 THEN 'AQL' ELSE '-' END as prod_unit"),
                            "mo.order_type as order_type_id",
                            DB::raw("CASE WHEN mo.order_type = 1 THEN 'Bulk' 
                                                WHEN mo.order_type = 2 THEN 'Sample' 
                                                WHEN mo.order_type = 3 THEN 'Combine' 
                                                WHEN mo.order_type = 4 THEN 'Chemical' 
                                                WHEN mo.order_type = 5 THEN 'SMS'
                                                WHEN mo.order_type = 6 THEN 'Sample Courier'
                                                WHEN mo.order_type = 7 THEN '2nd Quality'
                                                WHEN mo.order_type = 8 THEN 'Liability'
                                                WHEN mo.order_type = 9 THEN 'Excess Quantity'
                                                WHEN mo.order_type = 10 THEN 'Replenishment'
                                                WHEN mo.order_type = 99 THEN 'Dummy'
                                                END as order_type"),
                            "st.stl_id",
                            "st.stl_no",
                            "st.gender",
                            "st.stl_img_link",
                            "st.prd_type_id",
                            "st.gmt_id",
                            "se.se_name as season",
                            DB::raw("
                                COALESCE(
                                    NULLIF(
                                        JSON_UNQUOTE(
                                            JSON_EXTRACT(
                                                st.unit_wise_stl_smv,
                                                CASE 
                                                    WHEN mo.unit_id = 1 THEN '$.mbm'
                                                    WHEN mo.unit_id = 2 THEN '$.ceil'
                                                    WHEN mo.unit_id = 3 THEN '$.aql'
                                                END
                                            )
                                        ),
                                        ''
                                    ),
                                    st.stl_smv
                                ) as smv
                            "),
                            DB::raw("
                                ROUND(
                                    (
                                        CAST(
                                            COALESCE(
                                                NULLIF(
                                                    JSON_UNQUOTE(
                                                        JSON_EXTRACT(
                                                            st.unit_wise_stl_smv,
                                                            CASE 
                                                                WHEN mo.unit_id = 1 THEN '$.mbm'
                                                                WHEN mo.unit_id = 2 THEN '$.ceil'
                                                                WHEN mo.unit_id = 3 THEN '$.aql'
                                                            END
                                                        )
                                                    ),
                                                    ''
                                                ),
                                                st.stl_smv
                                            ) AS DECIMAL(10,2)
                                        ) * mo.order_qty
                                    ) / 60, 
                                    3
                                ) as sah
                            "),
                            "inv.clr_id",
                            "clr.clr_name",
                            "clr.clr_addt_name",
                            "a.id as art_id",
                            // DB::raw("COALESCE(sup1.sup_id, sup2.sup_id) as sup_id"),
                            // DB::raw("COALESCE(sup1.sup_name, sup2.sup_name) as sup_name"),
                            "sup.sup_id as sup_id",
                            "sup.sup_name as sup_name",
                            "a.art_name",
                            "a.composition",
                            "a.construction",
                            "i.id as item_id",
                            "i.item_name",
                            "inv.unit_id as roll_unit_id",
                            "gi.id as gi_id",
                            "gi.receive_date",
                            DB::raw("DATEDIFF(CURDATE(), gi.receive_date) AS aging"),
                            DB::raw("CASE WHEN f.headcut_date IS NOT NULL THEN DATEDIFF(CURDATE(), MAX(f.headcut_date)) ELSE NULL END AS headcut_aging"),
                            DB::raw("GROUP_CONCAT(DISTINCT f.headcut_date SEPARATOR ', ') as headcut_dates"),
                            "gid.id as gi_child_id",

                            DB::raw("CASE WHEN gi.id IS NULL THEN 'N/A' ELSE 'Yes' END as gate_in"),
                            DB::raw("CASE WHEN pid.id IS NULL THEN 'N/A' ELSE 'Yes' END as pi"),
                            "pi.id as pi_id",
                            // "pi.pi_no",
                            
                            DB::raw("GROUP_CONCAT(DISTINCT pi.pi_no SEPARATOR ', ') as pi_no"),

                            "pidq.id as pidq_id", 
                            "pidq.consumption", 
                            DB::raw("ROUND(SUM(pidq.consumption * pidq.pi_qty) / SUM(pidq.pi_qty), 2) AS weighted_cons"),
                            // DB::raw("ROUND(
                            //     SUM(DISTINCT pidq.id * (pidq.consumption * pidq.pi_qty)) /
                            //     NULLIF(SUM(DISTINCT pidq.id * pidq.pi_qty), 0),
                            // 2) AS weighted_cons"),
                            "f.gi_pi_id", 
                            "f.bom_id",

                            DB::raw("COUNT(CASE WHEN f.checked = 1 THEN 1 END) as checked_rolls"),

                            // DB::raw("SUM(inv.remaining_qty + inv.issued_qty) as receive"),
                            DB::raw("SUM(inv.qty) as receive"),

                            // Claimed qty and roll count
                            DB::raw("SUM(CASE WHEN f.roll_type = 2 THEN inv.remaining_qty ELSE 0 END) as claimed_qty"),
                            DB::raw("COUNT(CASE WHEN f.roll_type = 2 THEN 1 END) as claimed_rolls"),
                            
                            // Liability order fabric count
                            DB::raw("SUM(CASE WHEN f.is_liability = true THEN inv.remaining_qty ELSE 0 END) as liability_qty"),
                            DB::raw("COUNT(CASE WHEN f.is_liability = true THEN 1 END) as liability_rolls"),

                            DB::raw("0 as non_qc_inv"),

                            // shade approve inv qty
                            DB::raw("SUM(CASE WHEN f.is_liability = false 
                                            AND inv.roll_stage IN (1, 99) 
                                            AND inv.is_shade_approve = true 
                                        THEN inv.remaining_qty ELSE 0 END) as sqc_inventory_qty"),

                            DB::raw("COUNT(CASE WHEN f.is_liability = false 
                                                AND inv.roll_stage IN (1, 99) 
                                                AND inv.is_shade_approve = true 
                                        THEN 1 END) as sqc_inventory_rolls"),

                            // shade not approve inv qty
                            DB::raw("SUM(CASE WHEN f.is_liability = false AND inv.roll_stage IN (1, 99) AND inv.is_shade_approve = false THEN inv.remaining_qty ELSE 0 END) as qc_inventory_qty"),
                            DB::raw("COUNT(CASE WHEN f.is_liability = false AND inv.roll_stage IN (1, 99) AND inv.is_shade_approve = false THEN 1 END) as qc_inventory_rolls"),

                            // inv qty
                            DB::raw("SUM(CASE WHEN f.is_liability = false 
                                            AND (inv.roll_stage IN (1, 99)) 
                                        THEN inv.remaining_qty ELSE 0 END) as inventory_qty"),

                            DB::raw("COUNT(CASE WHEN f.is_liability = false 
                                                AND (inv.roll_stage IN (1, 99)) 
                                        THEN 1 END) as inventory_rolls"),

                            // Claimed qty and roll count
                            DB::raw("SUM(CASE WHEN f.is_liability = false AND inv.roll_stage = 2 THEN inv.remaining_qty ELSE 0 END) as stock_qty"),
                            DB::raw("COUNT(CASE WHEN f.is_liability = false AND inv.roll_stage = 2 THEN 1 END) as stock_rolls"),

                            // Deleted qty and roll count
                            DB::raw("SUM(CASE WHEN f.is_liability = false AND inv.roll_stage = 3 THEN inv.remaining_qty ELSE 0 END) as leftover"),
                            DB::raw("COUNT(CASE WHEN f.is_liability = false AND inv.roll_stage = 3 THEN 1 END) as leftover_rolls"),

                            // issued qty and roll count
                            DB::raw("SUM(inv.issued_qty) as issue"),
                            DB::raw("COUNT(CASE WHEN inv.issued_qty > 0 THEN 1 END) as issue_rolls"),

                            // Relaxation
                            DB::raw("SUM(CASE WHEN f.relaxation_status = 2 and inv.roll_stage IN (1, 2, 3) THEN inv.remaining_qty ELSE 0 END) as relaxation"),
                            DB::raw("SUM(CASE WHEN f.relaxation_status = 2 and inv.roll_stage IN (1, 2, 3) THEN 1 END) as relaxation_rolls"),
                            DB::raw("GROUP_CONCAT(DISTINCT CASE WHEN f.relaxation_status = 2 and inv.roll_stage IN (1, 2, 3) THEN f.roll_no END SEPARATOR ', ') as relaxation_roll_no"),

                            // Gate-in details
                            DB::raw("GROUP_CONCAT(DISTINCT inv.roll SEPARATOR ', ') as rolls"),
                            DB::raw("GROUP_CONCAT(DISTINCT gi.id SEPARATOR ', ') as gi_ids"),
                            DB::raw("GROUP_CONCAT(DISTINCT gi.challan_no SEPARATOR ', ') as challan_no"),
                            DB::raw("GROUP_CONCAT(DISTINCT gi.gate_in_code SEPARATOR ', ') as gate_in_code"),
                            DB::raw("GROUP_CONCAT(DISTINCT gi.package SEPARATOR ', ') as package"),
                            "f.order_id as f_order_id",
                            "f.gi_order_id as g_order_id",
                            /*DB::raw("
                                MAX(f.updated_at) as updated_at,
                                CASE 
                                    WHEN MAX(f.order_id) IS NOT NULL AND MAX(f.order_id) != MAX(f.gi_order_id)
                                    THEN DATEDIFF(CURDATE(), MAX(f.updated_at))
                                    ELSE NULL
                                END as additional_aging
                            ")*/

                            DB::raw("
                                MAX(f.updated_at) as updated_at,
                                CASE 
                                    WHEN MAX(f.order_id) IS NOT NULL 
                                         AND (
                                             MAX(f.gi_order_id) IS NULL 
                                             OR f.gi_order_id = '' 
                                             OR MAX(f.order_id) <> COALESCE(MAX(f.gi_order_id), 0)
                                         )
                                    THEN DATEDIFF(CURDATE(), MAX(f.updated_at))
                                    ELSE NULL
                                END AS additional_aging
                            "),
                            "i.ref_item"
                            // DB::raw("SUM(inv.issued_qty) as issue"),
                            // "sid.id as sid_id",
                            // DB::raw("GROUP_CONCAT(DISTINCT inv.roll SEPARATOR ', ') as rolls"),
                            // "pi.foc_type"
                            )
                        // ->join("mbm_store_inventory.st_inventory AS si", "fcr.roll_no", "si.roll")
                        ->join("mbm_store_inventory.st_inventory as inv", "inv.roll", "f.roll_no")
                        ->leftJoin("mbm_store_inventory.gate_in as gi", "gi.id", "f.gi_id")
                        // ->leftJoin("mbmcomm.import_child as ic", "ic.import_id", "gi.import_master_id")
                        ->leftJoin("mbm_store_inventory.gate_in_details as gid", "gid.id", "f.gi_child_id")
                        ->leftJoin("mr_order_entry as mo", "mo.order_id", "inv.order_id")
                        ->leftJoin("mr_cat_item as i", function ($join) {
                            $join->on(DB::raw("inv.item_id"), '=', 'i.id');
                        })
                        ->leftJoin("mr_article as a", "a.id", "inv.art_id")
                        ->leftJoin("mr_material_color as clr", "clr.clr_id", "inv.clr_id")

                        // Suppliers
                        // ->leftJoin("mr_supplier as sup1", "sup1.sup_id", "a.mr_supplier_sup_id")
                        // ->leftJoin("mr_supplier as sup2", "sup2.sup_id", "gi.mr_supplier_id")

                        ->leftJoin("mr_supplier as sup", function ($join) {
                            $join->on(DB::raw("IF(a.mr_supplier_sup_id IS NULL, gi.mr_supplier_id, a.mr_supplier_sup_id)"), '=', 'sup.sup_id');
                        })

                        // Buyers
                        // ->leftJoin("mr_buyer as bu1", "bu1.b_id", "mo.mr_buyer_b_id")
                        // ->leftJoin("mr_buyer as bu2", "bu2.b_id", "gi.mr_buyer_b_id")
                        ->leftJoin("mr_buyer as bu", function ($join) {
                            $join->on(DB::raw("mo.mr_buyer_b_id"), '=', 'bu.b_id');
                        })
                        ->leftJoin("mr_brand as br", "br.br_id", "mo.mr_brand_br_id")
                        ->leftJoin("mr_style as st", "st.stl_id", "mo.mr_style_stl_id")
                        ->leftJoin("mr_season as se", "se.se_id", "st.mr_season_se_id")
                        // ->leftJoin('cm_pi_details as pid', "pid.id", "gid.cm_pi_details_id")
                        // ->leftJoin('cm_pi_master as pi', "pi.id", "pid.pi_id")
                        ->leftJoin('cm_pi_details as pid', function ($join) {
                            $join->on(DB::raw("
                                CASE
                                    WHEN inv.pi_details_id IS NOT NULL THEN inv.pi_details_id
                                    WHEN inv.gate_in_details_id IS NOT NULL THEN gid.cm_pi_details_id
                                    ELSE NULL
                                END
                            "), '=', 'pid.id');
                        })

                        ->leftJoin('cm_pi_details as pidq', function ($q) {
                            $q->on('pidq.pi_id', '=', 'f.gi_pi_id')
                            ->on('pidq.mr_order_bom_costing_booking_id', '=', 'f.bom_id');
                        })

                        ->leftJoin('cm_pi_master as pi', function ($join) {
                            $join->on(DB::raw("
                                CASE
                                    WHEN f.gi_pi_id IS NOT NULL THEN f.gi_pi_id
                                    WHEN pid.pi_id IS NOT NULL THEN pid.pi_id
                                    ELSE NULL
                                END
                            "), '=', 'pi.id');
                        })
                        // ->leftJoin("mbm_store_inventory.st_issue_roll as sir", "sir.roll_no", "inv.roll")
                        // ->leftJoin("mbm_store_inventory.st_issue_details as sid", "sir.issue_details_id", "sid.id")
                        ->whereIn('f.roll_type', [1, 2, 3]) // [regular, claim, replace]
                        
                        // ->where("inv.unit_id", request()->unit)
                        ->whereIn("f.unit_id", request()->units)
                        ->whereIn("inv.unit_id", request()->units)
                        ->whereNotNull("inv.roll")
                        ->when($remainingGreaterThenZeroChcek, function ($q) {
                            // Case TRUE: Must have remaining > 0, only stages 1,2,3
                            $q->where("inv.remaining_qty", ">", 0)
                            ->whereIn("inv.roll_stage", [1, 2, 3, 99]);
                        }, function ($q) {
                            // Case FALSE: No remaining check, stages 1,2,3,99 allowed
                            $q->whereIn("inv.roll_stage", [1, 2, 3, 99]);
                        })
                        ->when(!empty($searchableBuyer), function ($q) use ($searchableBuyer) {
                            $q->where('mo.mr_buyer_b_id', (int) $searchableBuyer);
                        })
                        ->when(!empty($search['mill']) && (int)$search['mill'] > 0, function ($q) use ($search) {
                            $q->where('gi.mr_supplier_id', (int)$search['mill']);
                        })
                        ->when(!empty($search['package']) && (int)$search['package'] > 0, function ($q) use ($search) {
                            $q->where('gi.package', (int)$search['package']);
                        })
                        ->when(!empty($search['challan_no']) && strlen($search['challan_no']) > 0, function ($q) use ($search) {
                            $q->where('gi.challan_no', 'LIKE', '%'.$search['challan_no'].'%');
                        })
                        ->when(!is_null($searchableArticles), function ($q) use ($searchableArticles) {
                            $q->whereIn('f.art_id', $searchableArticles);
                        })
                        ->when(!is_null($searchableStyles), function ($q) use ($searchableStyles) {
                            // dd($searchableStyles);
                            $q->whereIn('st.stl_id', $searchableStyles);
                        })
                        ->when(!is_null($searchableOrders), function ($q) use ($searchableOrders) {
                            // dd($searchableOrders);
                            $q->whereIn('inv.order_id', $searchableOrders);
                        })
                        ->when(!is_null($searchableOrderType), function ($q) use ($searchableOrderType) {
                            $q->where('mo.order_type', $searchableOrderType);
                        })
                        ->when(!is_null($searchableColors), function ($q) use ($searchableColors) {
                            $q->whereIn('inv.clr_id', $searchableColors);
                        })
                        ->when(!is_null($searchableItems), function ($q) use ($searchableItems) {
                            // dd($searchableItems);
                            $q->whereIn('inv.item_id', $searchableItems);
                        })
                        ->when(!is_null($itemId), function ($q) use ($itemId) {
                            $q->whereIn('inv.item_id', $itemId);
                        })
                        ->when(!empty($items), function ($q) use ($items) {
                            $q->whereIn('inv.item_id', $items);
                        })
                        ->when(!empty($search['ex_fty_date']), function ($q) use ($search) {
                            $q->where('mo.order_delivery_date', $search['ex_fty_date']);
                        })
                        ->when(!empty($search['odr_qty']), function ($q) use ($search) {
                            $q->where('mo.order_qty', $search['odr_qty']);
                        })
                        ->when(!is_null($searchablePis), function ($q) use ($searchablePis) {
                            $q->whereIn('pi.id', $searchablePis);
                        })
                        ->when(request()->has('report_type') && request()->report_type == self::REPORT_TYPE_CLAIM, function ($q) {
                            $q->where("f.roll_type", FabricColorRoll::FABRIC_CLAIMED);
                        })
                        ->when(request()->has('report_type') && request()->report_type == self::REPORT_TYPE_LIABILITY, function ($q) {
                            $q->where("f.is_liability", true);
                        })
                        ->when(request()->has('report_type') && request()->report_type == self::REPORT_TYPE_SMS, function ($q) {
                            $q->where("mo.order_type", OrderEntry::ORDER_TYPE_SMS);
                        })
                        ->when(request()->report_type == self::REPORT_TYPE_RETURN, function ($q) {
                            $q->join('mbm_store_inventory.st_return_roll as rr', 'f.roll_no', '=', 'rr.roll_no')
                            ->whereExists(function ($subQuery) {
                                $subQuery->select(DB::raw(1))
                                        ->from('mbm_store_inventory.st_return_roll')
                                        ->whereColumn('mbm_store_inventory.st_return_roll.roll_no', 'f.roll_no');
                            });
                        })
                        ->when(request()->report_type == self::REPROT_TYPE_EXCESS, function ($q) {
                            $q->where("f.is_excess", true);
                        })
                        ->when(request()->boolean('with_qc') && !request()->boolean('with_non_qc'), function ($q) {
                            // Only QC
                            $q->whereNotNull('shrinkage_group')
                            ->whereNotNull('shade');
                        })
                        ->when(request()->boolean('with_non_qc') && !request()->boolean('with_qc'), function ($q) {
                            // Only Non-QC
                            $q->whereNull('shrinkage_group')
                            ->whereNull('shade');
                        })
                        ->when(!is_null($agingDate), function ($q) use ($agingDate) {
                            $q->where("gi.receive_date", '<', $agingDate);
                        })
                        // ->where("f.relaxation_status" , 2)
                        // ->where("inv.issued_qty", ">", 0)
                        ->where("inv.inspection_type", 'Fabric')
                        ->where('gi.packing_status', 2);

                        if (request()->report_type == FabricColorRoll::REPORT_TYPE_SAMPLE) {
                            $invQuery->where('gi.pi_type', 1);
                        }

                        if (request()->report_type == FabricColorRoll::REPORT_TYPE_BULK) {
                            $invQuery->whereNotIn('gi.pi_type', [1]);
                        }
                        
                        // $invQuery = $invQuery->where('f.is_liability', true)
                        //     ->where('f.roll_type', 2);
                        $invQuery = $invQuery->groupBy(
                            "inv.order_id",
                            "bu.b_shortname",
                            // "bu2.b_shortname",
                            "mo.order_code",
                            "st.stl_no",
                            "inv.clr_id",
                            "clr.clr_name",
                            "clr.clr_addt_name",
                            "sup.sup_name",
                            // "sup2.sup_name",
                            "a.id",
                            "a.art_name",
                            "a.composition",
                            "a.construction",
                            "i.id",
                            "i.item_name",
                            "inv.unit_id"
                            // "inv.roll_stage"
                        )
                        ->get();
            
            foreach ($invQuery as $row) {
                $key = implode('-', [
                    $row->order_id ?? '-',
                    $row->clr_id ?? '-',
                    $row->art_id ?? '-',
                    $row->item_id ?? '-',
                    $row->roll_unit_id ?? '-',
                    $row->gi_ids,
                ]);

                // issue key
                $_key = implode('-', [
                    $row->order_id ?? '-',
                    $row->clr_id ?? '-',
                    $row->art_id ?? '-',
                    $row->item_id ?? '-',
                    $row->roll_unit_id ?? '-'
                ]);

                if (!isset($grpKey[$_key])) {
                    $grpKey[] = $_key;
                }

                if (!isset($groupedData[$key])) {
                    $serial++;
                    $groupedData[$key] = [
                        'serial'                => $serial,
                        'issue_key'             => $_key,
                        'import_id'             => $row->import_master_id,
                        'unit_id'               => $row->unit_id,
                        'unit'                  => $row->unit,
                        'receive_date'          => $row->receive_date,
                        'aging'                 => $row->aging,
                        'headcut_aging'         => $row->headcut_aging,
                        'headcut_dates'         => $row->headcut_dates,
                        'additional_aging'      => $row->additional_aging,
                        'roll_unit_id'          => $row->roll_unit_id,
                        'gi_child_id'           => $row->gi_child_id,
                        'item_id'               => $row->item_id,
                        'item_name'             => $row->item_name,
                        'ref_item'              => $row->ref_item,
                        'mr_buyer_b_id'         => $row->mr_buyer_b_id,
                        'buyer'                 => $row->b_shortname,
                        'brand'                 => $row->brand,
                        'order_id'              => $row->order_id,
                        'order_code'            => $row->order_code,
                        'order_month'           => $row->order_month,
                        'order_year'            => $row->order_year,
                        'order_qty'             => $row->order_qty,
                        'pcd'                   => $row->pcd,
                        'prod_unit'             => $row->prod_unit,
                        'ex_factory_date'       => $row->ex_factory_date,
                        'order_type_id'         => $row->order_type_id,
                        'order_type'            => $row->order_type,
                        'stl_id'                => $row->stl_id,
                        'stl_no'                => $row->stl_no,
                        'gender'                => $row->gender,
                        'season'                => $row->season,
                        'stl_img_link'          => $row->stl_img_link,
                        'product_type'          => $productType[$row->prd_type_id]->prd_type_name ?? '-',
                        'garment_type'          => $garmentType[$row->gmt_id]->gmt_name ?? '-',
                        'smv'                   => $row->smv,
                        'sah'                   => $row->sah,
                        'sup_id'                => $row->sup_id,
                        'sup_name'              => $row->sup_name,
                        'art_id'                => $row->art_id,
                        'art_name'              => $row->art_name,
                        'composition'           => $row->composition,
                        'construction'          => $row->construction,
                        'aw_clr_id'             => $row->clr_id,
                        'color'                 => trim("{$row->clr_name} | {$row->clr_addt_name}", ' |'),
                        'gate_in'               => $row->gate_in,
                        'gi_id'                 => $row->gi_id,
                        'gi_ids'                => explode(', ', $row->gi_ids),
                        'challan_no'            => $row->challan_no,
                        'gate_in_code'          => $row->gate_in_code,
                        'package'               => $row->package,
                        'pi'                    => $row->pi,
                        'pi_id'                 => $row->pi_id,
                        'pi_no'                 => $row->pi_no,
                        'w_cons'                => $row->weighted_cons,
                        'liability_qty'         => $row->liability_qty,
                        'liability_rolls'       => $row->liability_rolls,
                        'sqc_inventory_qty'     => $row->sqc_inventory_qty,
                        'sqc_inventory_rolls'   => $row->sqc_inventory_rolls,
                        'qc_inventory_qty'      => $row->qc_inventory_qty,
                        'qc_inventory_rolls'    => $row->qc_inventory_rolls,
                        'store_in_hand'         => (float) 0,
                        'store_in_hand_rolls'   => (int) 0,
                        'checked_rolls'         => $row->checked_rolls,
                        'incomplete_stock_qty'  => (float) 0,
                        'inprocess_rolls'       => (int) 0,
                        'non_qc_inv'            => (float) 0,
                        'non_qc_inv_rolls'      => (int) 0,
                        'total_claimed_yds'     => (float) 0,
                        'total_claimed_rolls'   => (int) 0,
                        'deleted_qty'           => (float) 0,
                        'deleted_rolls'         => (int) 0,
                        'receive'               => (float) 0,
                        'issue'                 => (float) 0, // $row->issue,
                        'issue_rolls'           => (int) 0,
                        'relaxation'            => (float) 0,
                        'relaxation_roll_count' => (int) 0,
                        'relaxation_roll_no'    => '',
                        'rolls'                 => $row->rolls,
                    ];
                }

                if (!request()->has('with_qc') || (request()->has('with_qc') && request()->with_qc == "false")) {
                    $row->inventory_qty = 0;
                    $row->inventory_rolls = 0;
                }

                if (isset($groupedData[$key])) {
                    if(!isset($groupedData[$key]['leftover'])){
                        $groupedData[$key]['leftover'] = 0;
                    }
                    if(!isset($groupedData[$key]['leftover_rolls'])){
                        $groupedData[$key]['leftover_rolls'] = 0;
                    }
                    if(!isset($groupedData[$key]['stock_qty'])){
                        $groupedData[$key]['stock_qty'] = 0;
                    }
                    if(!isset($groupedData[$key]['stock_rolls'])){
                        $groupedData[$key]['stock_rolls'] = 0;
                    }
                    $groupedData[$key]['liability_qty']         = round((float)$row->liability_qty, 2);
                    $groupedData[$key]['liability_rolls']       = (int)$row->liability_rolls;
                    $groupedData[$key]['inventory_qty']         = round((float)$row->inventory_qty, 2);
                    $groupedData[$key]['inventory_rolls']       = (int)$row->inventory_rolls;
                    $groupedData[$key]['inv_total_qty']         = round(((float)$row->non_qc_inv + (float)$row->inventory_qty), 2);
                    $groupedData[$key]['sqc_inventory_qty']     = round((float)$row->sqc_inventory_qty, 2);
                    $groupedData[$key]['sqc_inventory_rolls']   = (int)$row->sqc_inventory_rolls;
                    $groupedData[$key]['qc_inventory_qty']      = round((float)$row->qc_inventory_qty, 2);
                    $groupedData[$key]['qc_inventory_rolls']    = (int)$row->qc_inventory_rolls;
                    $groupedData[$key]['stock_qty']             += round((float)$row->stock_qty, 2);
                    $groupedData[$key]['stock_rolls']           += (int)$row->stock_rolls;
                    $groupedData[$key]['leftover']              += round((float)$row->leftover, 2);
                    $groupedData[$key]['leftover_rolls']        += (int)$row->leftover_rolls;
                    // $groupedData[$key]['receive']               = (float)$groupedData[$key]['receive'] + (float)$row->receive;
                    $__key = $row->order_id . '-' . $row->clr_id . '-' . $row->art_id . '-' . $row->item_id . '-' . $row->roll_unit_id;

                    if (isset($receives[$__key])) {
                        $receivedUsedKeys[] = $__key;
                    }

                    if (isset($transfers[$__key])) {
                        $transferUsedKeys[] = $__key;
                    }

                    $groupedData[$key]['initial_receive']       = (float) ($receives[$__key ]->initial_receive ?? 0);
                    $groupedData[$key]['transfer_receive']      = (float) ($receives[$__key ]->transfer_receive ?? 0);
                    $groupedData[$key]['receive']               = (float) $groupedData[$key]['initial_receive'] + $groupedData[$key]['transfer_receive'];
                    
                    $groupedData[$key]['internal_transfer_qty'] = (float) ($transfers[$__key]->internal_transfer_qty ?? 0);
                    $groupedData[$key]['gsl_transfer_qty']      = (float) ($transfers[$__key]->gsl_transfer_qty ?? 0);
                    $groupedData[$key]['transfer_qty']          = $groupedData[$key]['internal_transfer_qty'] + $groupedData[$key]['gsl_transfer_qty'];

                    $groupedData[$key]['total_claimed_yds']     = (float) $groupedData[$key]['total_claimed_yds'] + (float) $row->claimed_qty;
                    $groupedData[$key]['total_claimed_rolls']   = (int) $groupedData[$key]['total_claimed_rolls'] + (int) $row->claimed_rolls;
                    $groupedData[$key]['issue']                 = (float) $groupedData[$key]['issue'] + (float) $row->issue;
                    $groupedData[$key]['issue_rolls']           = (int) $row->issue_rolls;
                    $groupedData[$key]['relaxation']            = (float) $groupedData[$key]['relaxation'] + (float) $row->relaxation;
                    $groupedData[$key]['relaxation_roll_count'] = (int) ($groupedData[$key]['relaxation_roll_count'] ?? 0) 
                    + (int) $row->relaxation_rolls;
                    $groupedData[$key]['relaxation_roll_no']    = implode(', ', array_merge(
                        (!is_null($groupedData[$key]['relaxation_roll_no']) ? explode(', ', $groupedData[$key]['relaxation_roll_no']) : []), 
                        (!is_null($row->relaxation_roll_no) ? explode(', ', $row->relaxation_roll_no) : [])));
                    // $groupedData[$key]['issue']                 = $row->issue;
                }   
            }

            foreach($groupedData as $key => $value) {
                $groupedData[$key]['store_in_hand']             = (float)$groupedData[$key]['store_in_hand'] 
                                                                    + (float)$groupedData[$key]['inventory_qty'] 
                                                                    + (float)$groupedData[$key]['stock_qty'] 
                                                                    + (float)$groupedData[$key]['leftover']
                                                                    + (float)$groupedData[$key]['liability_qty'];
                                                    
                $groupedData[$key]['store_in_hand_rolls']       = (int)$groupedData[$key]['store_in_hand_rolls'] 
                                                                    + (int)$groupedData[$key]['inventory_rolls'] 
                                                                    + (int)$groupedData[$key]['stock_rolls'] 
                                                                    + (int)$groupedData[$key]['leftover_rolls']
                                                                    + (int)$groupedData[$key]['liability_rolls'];
            }
        }

        if (request()->has('with_remaining') && request()->with_remaining) {
            $allKeys = array_merge($receives->pluck('grp_key')->toArray(), $transfers->pluck('grp_key')->toArray());
            
            $usedKeys = collect(array_merge($receivedUsedKeys, $transferUsedKeys))->unique();
          
            collect($allKeys)->unique()->diff($usedKeys)->values()->map(function ($key) use (&$groupedData, &$serial, $receives, $transfers) {
                $item = null;
                
                if (isset($receives[$key])) {
                    $item = $receives[$key];
                }
                
                if (isset($transfers[$key])) {
                    $item = $transfers[$key];
                }
            
                $serial++;

                $_key = implode('-', [
                    $item->order_id ?? '-',
                    $item->clr_id ?? '-',
                    $item->art_id ?? '-',
                    $item->item_id ?? '-',
                    $item->roll_unit_id ?? '-'
                ]);

                $groupedData[$key] = [
                    'serial'                    => $serial,
                    'issue_key'                 => $_key,
                    'import_id'                 => '-',
                    'unit_id'                   => $item->unit_id,
                    'unit'                      => $item->unit,
                    'receive_date'              => $item->receive_date,
                    'aging'                     => $item->aging,
                    'headcut_aging'             => '-',
                    'headcut_dates'             => '-',
                    'additional_aging'          => null,
                    'roll_unit_id'              => $item->roll_unit_id,
                    'gi_child_id'               => '-',
                    'item_id'                   => '-',
                    'item_name'                 => $item->item_name,
                    'ref_item'                  => $item->ref_item,
                    'mr_buyer_b_id'             => $item->mr_buyer_b_id,
                    'buyer'                     => $item->b_shortname,
                    'brand'                     => $item->brand,
                    'order_id'                  => '-',
                    'order_code'                => $item->order_code,
                    'order_month'               => $item->order_month,
                    'order_year'                => $item->order_year,
                    'order_qty'                 => $item->order_qty,
                    'pcd'                       => $item->pcd,
                    'ex_factory_date'           => $item->ex_factory_date,
                    'prod_unit'                 => $item->prod_unit,
                    'order_type_id'             => $item->order_type_id,
                    'order_type'                => $item->order_type,
                    'stl_id'                    => '-',
                    'stl_no'                    => $item->stl_no,
                    'gender'                    => $item->gender,
                    'stl_img_link'              => $item->stl_img_link,
                    'season'                    => $item->season,
                    'product_type'              => $productType[$item->prd_type_id]->prd_type_name ?? '-',
                    'garment_type'              => $garmentType[$item->gmt_id]->gmt_name ?? '-',
                    'smv'                       => $item->smv,
                    'sah'                       => $item->sah,
                    'sup_id'                    => '-',
                    'sup_name'                  => $item->sup_name,
                    'art_id'                    => '-',
                    'art_name'                  => $item->art_name,
                    'composition'               => $item->composition,
                    'construction'              => $item->construction,
                    'aw_clr_id'                 => '-',
                    'color'                     => $item->clr_name,
                    'gate_in'                   => '-',
                    'gi_id'                     => '-',
                    'gi_ids'                    => '-',
                    'challan_no'                => $item->challan_no,
                    'gate_in_code'              => $item->gate_in_code,
                    'package'                   => $item->package,
                    'pi'                        => '-',
                    'pi_id'                     => '-',
                    'pi_no'                     => '-',
                    'w_cons'                    => '-',
                    'liability_qty'             => 0,
                    'liability_rolls'           => 0,
                    'store_in_hand'             => 0,
                    'store_in_hand_rolls'       => 0,
                    'checked_rolls'             => 0,
                    'incomplete_stock_qty'      => 0,
                    'inprocess_rolls'           => 0,
                    'total_claimed_yds'         => 0,
                    'total_claimed_rolls'       => 0,
                    'deleted_qty'               => 0,
                    'deleted_rolls'             => 0,
                    'non_qc_inv'                => 0,
                    'non_qc_inv_rolls'          => (int) 0,
                    
                    'sqc_inventory_qty'         => (float) 0,
                    'sqc_inventory_rolls'       => (int) 0,
                    
                    'qc_inventory_qty'          => (float) 0,
                    'qc_inventory_rolls'        => (int) 0,
                    
                    'inventory_qty'             => (float) 0,
                    'inventory_rolls'           => (int) 0,
                    'inv_total_qty'             => 0,
                    'stock_qty'                 => (float) 0,
                    'stock_rolls'               => (int) 0,
                    'leftover'                  => (float) 0,
                    'leftover_rolls'            => (int) 0,
                    // 'receive'                   => (float) $item->receive,
                    'initial_receive'           => (float) ($receives[$key]->initial_receive ?? 0),
                    'transfer_receive'          => (float) ($receives[$key]->transfer_receive ?? 0),
                    'receive'                   => ($receives[$key]->initial_receive ?? 0) + ($receives[$key ]->transfer_receive ?? 0),
                    'internal_transfer_qty'     => (float) ($transfers[$key]->internal_transfer_qty ?? 0),
                    'gsl_transfer_qty'          => (float) ($transfers[$key]->gsl_transfer_qty ?? 0),
                    'transfer_qty'              => ($transfers[$key]->internal_transfer_qty ?? 0) + ($transfers[$key]->gsl_transfer_qty ?? 0),
                    'issue'                     => 0,
                    'relaxation'                => (float) 0,
                    'ralaxation_roll_count'     => (int) 0,
                    'relaxation_roll_no'        => 0,
                ];
            });
        }
        
        $collectionOfGrpData = collect($groupedData);
        if (!request()->has('with_remaining') || request()->with_remaining == 'false') {
            $selected_quantities = [];
            if (request()->has('has_incomplete') && request()->has_incomplete == 'true') {
                $selected_quantities[] = 'incomplete_stock_qty';
            }
            if (request()->has('has_inventory') && request()->has_inventory == 'true') {
                $selected_quantities[] = 'inventory_qty';
            }
            if (request()->has('has_stock') && request()->has_stock == 'true') {
                $selected_quantities[] = 'stock_qty';
            }
            if (request()->has('has_leftover') && request()->has_leftover == 'true') {
                $selected_quantities[] = 'leftover';
            }
            if (request()->has('has_liability') && request()->has_liability == 'true') {
                $selected_quantities[] = 'liability_qty';
            }

            if (request()->has('with_non_qc') && request()->with_non_qc == 'true' && request()->has('has_inventory') && request()->has_inventory == 'true') {
                $selected_quantities[] = 'non_qc_inv';
            }

            if (request()->has('has_relaxation') && request()->has_relaxation == 'true') {
                $selected_quantities[] = 'relaxation';
            }

            if (request()->has('has_issue') && request()->has_relaxation == 'true') {
                $selected_quantities[] = 'issue';
            }

            $collectionOfGrpData = $collectionOfGrpData->filter(function ($item) use ($selected_quantities) {
                return empty($selected_quantities) || collect($selected_quantities)->contains(function ($qty) use ($item) {
                    return isset($item[$qty]) && $item[$qty] > 0;
                });
            });
        }

        $itemIds = $collectionOfGrpData
            ->whereNotIn("item_id", $itemIdNotIn)
            ->pluck('item_id')->unique()->values()->toArray();

        if (!in_array(23, $itemIds)) {
            $itemIds[] = 23;
        }
        if (!in_array(58, $itemIds)) {
            $itemIds[] = 58;
        }
        if (!in_array(24, $itemIds)) {
            $itemIds[] = 24;
        }
        $itemIds = collect($collectionOfGrpData)->pluck('item_id')->unique()->values();
        $items = DB::table("mr_cat_item")->select("id as value", "item_name as label")->whereIn("id", $itemIds)->get();

        $orderTypes = null_clean_array($collectionOfGrpData->pluck('order_type_id')->unique()->values()->toArray());
        $orderTypesAttributes = $this->_getOrderTypeAttributes($orderTypes);

        $summary = [
            'serial'                => '-1',
            'order_qty'             => number_format($collectionOfGrpData->sum('order_qty'), 2, '.', ','),
            'liability_qty'         => $collectionOfGrpData->sum('liability_qty'),
            'store_in_hand'         => $collectionOfGrpData->sum('store_in_hand'),
            'checked_rolls'         => number_format($collectionOfGrpData->sum('checked_rolls'), 2, '.', ','),
            'incomplete_stock_qty'  => number_format($collectionOfGrpData->sum('incomplete_stock_qty'), 2, '.', ','),
            'inprocess_rolls'       => number_format($collectionOfGrpData->sum('inprocess_rolls'), 2, '.', ','),
            'total_claimed_yds'     => number_format($collectionOfGrpData->sum('total_claimed_yds'), 2, '.', ','),
            'total_claimed_rolls'   => $collectionOfGrpData->sum('total_claimed_rolls'),
            'deleted_qty'           => number_format($collectionOfGrpData->sum('deleted_qty'), 2, '.', ','),
            'deleted_rolls'         => $collectionOfGrpData->sum('deleted_rolls'),
            'non_qc_inv'            => number_format($collectionOfGrpData->sum('non_qc_inv'), 2, '.', ','),
            'non_qc_inv_rolls'      => $collectionOfGrpData->sum('non_qc_inv_rolls'),
            'inventory_qty'         => number_format($collectionOfGrpData->sum('inventory_qty'), 2, '.', ','),
            'inv_total_qty'         => number_format(($collectionOfGrpData->sum('non_qc_inv') + $collectionOfGrpData->sum('inventory_qty')) , 2, '.', ','),
            'sqc_inventory_qty'     => number_format($collectionOfGrpData->sum('sqc_inventory_qty'), 2, '.', ','),
            'sqc_inventory_rolls'   => $collectionOfGrpData->sum('sqc_inventory_rolls'),
            'qc_inventory_qty'      => number_format($collectionOfGrpData->sum('qc_inventory_qty'), 2, '.', ','),
            'qc_inventory_rolls'    => $collectionOfGrpData->sum('qc_inventory_rolls'),
            'stock_qty'             => number_format($collectionOfGrpData->sum('stock_qty'), 2, '.', ','),
            'stock_rolls'           => $collectionOfGrpData->sum('stock_rolls'),
            'leftover'              => number_format($collectionOfGrpData->sum('leftover'), 2, '.', ','),
            'leftover_rolls'        => $collectionOfGrpData->sum('leftover_rolls'),
            'initial_receive'       => number_format($collectionOfGrpData->sum('initial_receive'), 2, '.', ','),
            'transfer_receive'      => number_format($collectionOfGrpData->sum('transfer_receive'), 2, '.', ','),
            'receive'               => number_format($collectionOfGrpData->sum('receive'), 2, '.', ','),
            'internal_transfer_qty' => number_format($collectionOfGrpData->sum('internal_transfer_qty'), 2, '.', ','),
            'gsl_transfer_qty'      => number_format($collectionOfGrpData->sum('gsl_transfer_qty'), 2, '.', ','),
            'transfer_qty'          => number_format($collectionOfGrpData->sum('transfer_qty'), 2, '.', ','),
            'issue'                 => number_format($collectionOfGrpData->sum('issue'), 2, '.', ','),
            'relaxation'            => number_format($collectionOfGrpData->sum('relaxation'), 2, '.', ','),
        ];
        
        $data = $collectionOfGrpData->values()->sortByDesc('receive_date');

        if ((request()->has('action') && request()->action == 'excel') && (!request()->has('action') || request()->action != 'excel')) {
            $orders = null_clean_array($collectionOfGrpData->pluck('order_id')->unique()->values()->toArray());
            // dump($collectionOfGrpData);

            $preCostUnitPrice = DB::table("mr_order_bom_costing_booking")
                ->select('order_id', 'mr_cat_item_id', 'precost_unit_price')
                ->whereIn("order_id", $orders)
                ->whereIn('mr_cat_item_id', [227, 23])
                ->get()
                ->groupBy('order_id')
                ->map(function ($items) {
                    return $items->first()->precost_unit_price;
                });
            // dd($preCostUnitPrice);

            $data = $data->map(function ($_data) use ($preCostUnitPrice) {
                $_data = (object) $_data;
                // dd(gettype($_data), $_data);
                $_data->precost_unit_price = 0;
                if (isset($preCostUnitPrice[$_data->order_id])) {
                    $_data->precost_unit_price = $preCostUnitPrice[$_data->order_id];
                }
                return $_data;
            })->toArray();

            array_push($data, (object) [
                'serial'                => '-1',
                'order_qty'             => $collectionOfGrpData->sum('order_qty'),
                'incomplete_stock_qty'  => $collectionOfGrpData->sum('incomplete_stock_qty'),
                'non_qc_inv'            => $collectionOfGrpData->sum('non_qc_inv'),
                'total_claimed_yds'     => $collectionOfGrpData->sum('total_claimed_yds'),
                'total_claimed_rolls'   => $collectionOfGrpData->sum('total_claimed_rolls'),
                'deleted_qty'           => $collectionOfGrpData->sum('deleted_qty'),
                'deleted_rolls'         => $collectionOfGrpData->sum('deleted_rolls'),
                'inventory_qty'         => $collectionOfGrpData->sum('inventory_qty'),
                'inv_total_qty'         => $collectionOfGrpData->sum('inv_total_qty'),
                'stock_qty'             => $collectionOfGrpData->sum('stock_qty'),
                'stock_rolls'           => $collectionOfGrpData->sum('stock_rolls'),
                'leftover'              => $collectionOfGrpData->sum('leftover'),
                'leftover_rolls'        => $collectionOfGrpData->sum('leftover_rolls'),
                'receive'               => $collectionOfGrpData->sum('receive'),
                'issue'                 => $collectionOfGrpData->sum('issue'),
            ]);

            return Excel::download(new GateInToInventory(
                $data,
                [
                    'title' => "Gate In To Inventory Report",
                    'prev_request' => request()->all(),
                ]
            ), "gate-in-to-inventory-".time().".xlsx");
        }

        if ((request()->has('new_response') && request()->new_response == 1) && (request()->has('action') && (request()->action == 'excel' || request()->action == 'fast-download'))) {
        
            $orders = null_clean_array($collectionOfGrpData->pluck('order_id')->unique()->values()->toArray());

            $preCostUnitPrice = DB::table("mr_order_bom_costing_booking")
                ->select('order_id', 'mr_cat_item_id', 'precost_unit_price')
                ->whereIn("order_id", $orders)
                ->whereIn('mr_cat_item_id', [227, 23])
                ->get()
                ->groupBy('order_id')
                ->map(function ($items) {
                    return $items->first()->precost_unit_price;
                });

            $data = $data->map(function ($_data) use ($preCostUnitPrice) {
                $_data = (object) $_data;
                $_data->precost_unit_price = 0;
                if (isset($preCostUnitPrice[$_data->order_id])) {
                    $_data->precost_unit_price = $preCostUnitPrice[$_data->order_id];
                }

                return $_data;
            })->toArray();

            if (request()->action == 'excel') {
                array_push($data, (object) [
                    'serial'                => '-1',
                    'order_qty'             => $collectionOfGrpData->unique('order_id')->sum('order_qty'),
                    'liability_qty'         => $collectionOfGrpData->sum('liability_qty'),
                    'liability_rolls'       => $collectionOfGrpData->sum('liability_rolls'),
                    'incomplete_stock_qty'  => $collectionOfGrpData->sum('incomplete_stock_qty'),
                    'inprocess_rolls'       => $collectionOfGrpData->sum('inprocess_rolls'),
                    'total_claimed_yds'     => $collectionOfGrpData->sum('total_claimed_yds'),
                    'total_claimed_rolls'   => $collectionOfGrpData->sum('total_claimed_rolls'),
                    'deleted_qty'           => $collectionOfGrpData->sum('deleted_qty'),
                    'deleted_rolls'         => $collectionOfGrpData->sum('deleted_rolls'),
                    'non_qc_inv'            => $collectionOfGrpData->sum('non_qc_inv'),
                    'non_qc_inv_rolls'      => $collectionOfGrpData->sum('non_qc_inv_rolls'),
                    'inventory_qty'         => $collectionOfGrpData->sum('inventory_qty'),
                    'inventory_rolls'       => $collectionOfGrpData->sum('inventory_rolls'),
                    'inv_total_qty'         => $collectionOfGrpData->sum('inv_total_qty'),
                    'sqc_inventory_qty'     => $collectionOfGrpData->sum('sqc_inventory_qty'),
                    'sqc_inventory_rolls'   => $collectionOfGrpData->sum('sqc_inventory_rolls'),
                    'qc_inventory_qty'      => $collectionOfGrpData->sum('qc_inventory_qty'),
                    'qc_inventory_rolls'    => $collectionOfGrpData->sum('qc_inventory_rolls'),
                    'stock_qty'             => $collectionOfGrpData->sum('stock_qty'),
                    'stock_rolls'           => $collectionOfGrpData->sum('stock_rolls'),
                    'leftover'              => $collectionOfGrpData->sum('leftover'),
                    'leftover_rolls'        => $collectionOfGrpData->sum('leftover_rolls'),
                    'store_in_hand'         => $collectionOfGrpData->sum('store_in_hand'),
                    'store_in_hand_rolls'   => $collectionOfGrpData->sum('store_in_hand_rolls'),
                    'receive'               => $collectionOfGrpData->sum('receive'),
                    'issue'                 => $collectionOfGrpData->sum('issue'),
                ]);

                return Excel::download(
                    new GateInInventoryExport($data),
                    'gate_in_to_inventory_report'.time().'.xlsx'
                );
            }
            
            if (request()->action == 'fast-download') {
                $_data = [
                    ['Serial', 'Buyer', 'Mill', 'Order Unit', 'Order Code', 'Order Month', 'Order Year', 'PCD', 'Ex Factory Date', 'Order Qty.', 'Color', 'Style', 'Article', 'PI', 'Gate In', 'Challan No', 'Package', 'Item', 'UOM', 'Aging (Days)', 'Revceive Qty.', 'Inprocess', 'Inprocess Roll Count', 'Non QC Inv', 'Non QC Roll Count', 'QC Inv', 'QC Inv Roll Count', 'SQC Inv', 'SQC Inv Roll Count', 'Total Inv', 'Srock Qty.', 'Stock Roll Count', 'Liability', 'Liability Roll Count', 'Leftover Qty.', 'Leftover Roll Count', 'Issue Qty', 'Store In Hand', 'Store In Hand Roll Count', 'Receive Date', 'Claimed Yds.', 'Claimed Roll Count', 'Pre Cost Unit Price'],
                ];

                $serial = 0;
                collect($data)->map(function ($item) use (&$_data, &$serial) {
                    $serial++;
                    $_data[] = [
                        $serial,
                        $item->buyer ?? '',
                        $item->sup_name ?? '',
                        $item->unit ?? '',
                        $item->order_code ?? '',
                        $item->order_month ?? '',
                        $item->order_year ?? '',
                        $item->pcd ?? '',
                        $item->ex_factory_date ?? '',
                        $item->order_qty ?? '',
                        $item->color ?? '',
                        $item->stl_no ?? '',
                        $item->art_name ?? '',
                        $item->pi_no ?? '',
                        $item->gate_in_code ?? '',
                        $item->challan_no ?? '',
                        $item->package ?? '',
                        $item->item_name ?? '',
                        'Yard',
                        $item->aging ?? '',
                        $item->receive ?? '',
                        $item->incomplete_stock_qty ?? '',
                        $item->inprocess_rolls ?? '',
                        $item->non_qc_inv ?? '',
                        $item->non_qc_inv_rolls ?? '',
                        $item->qc_inventory_qty ?? '',
                        $item->qc_inventory_rolls ?? '',
                        $item->sqc_inventory_qty ?? '',
                        $item->sqc_inventory_rolls ?? '',
                        $item->inv_total_qty ?? '',
                        $item->stock_qty ?? '',
                        $item->stock_rolls ?? '',
                        $item->liability_qty ?? '',
                        $item->liability_rolls ?? '',
                        $item->leftover ?? '',
                        $item->leftover_rolls ?? '',
                        $item->issue ?? '',
                        $item->store_in_hand ?? '',
                        $item->store_in_hand_rolls ?? '',
                        $item->receive_date ?? '',
                        $item->total_claimed_yds ?? '',
                        $item->total_claimed_rolls ?? '',
                        $item->precost_unit_price ?? '',
                    ];
                    
                });
                $_data[] =[
                    '','','','','','','','','','','','','','','','','','','','Total',
                    $collectionOfGrpData->sum('receive'), 
                    $collectionOfGrpData->sum('incomplete_stock_qty'),
                    $collectionOfGrpData->sum('inprocess_rolls'),
                    $collectionOfGrpData->sum('non_qc_inv'),
                    $collectionOfGrpData->sum('non_qc_inv_rolls'),
                    $collectionOfGrpData->sum('qc_inventory_qty'),
                    $collectionOfGrpData->sum('qc_inventory_rolls'),
                    $collectionOfGrpData->sum('sqc_inventory_qty'),
                    $collectionOfGrpData->sum('sqc_inventory_rolls'),
                    $collectionOfGrpData->sum('inv_total_qty'),
                    $collectionOfGrpData->sum('stock_qty'),
                    $collectionOfGrpData->sum('stock_rolls'),
                    $collectionOfGrpData->sum('liability_qty'),
                    $collectionOfGrpData->sum('liability_rolls'),
                    $collectionOfGrpData->sum('leftover'),
                    $collectionOfGrpData->sum('leftover_rolls'),
                    $collectionOfGrpData->sum('issue'),
                    $collectionOfGrpData->sum('store_in_hand'),
                    $collectionOfGrpData->sum('store_in_hand_rolls'),
                    '',
                    $collectionOfGrpData->sum('total_claimed_yds'),
                    $collectionOfGrpData->sum('total_claimed_rolls'),
                    ''
                ];
                $filename = "gate_in_to_inventory_" . date('Y-m-d_H-i-s') . ".csv";

                $headers = [
                    'Content-Type' => 'text/csv; charset=UTF-8',
                    'Content-Disposition' => 'attachment; filename="' . $filename . '"',
                    'Pragma' => 'no-cache',
                    'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
                    'Expires' => '0',
                ];

                $callback = function () use ($_data) {
                    $file = fopen('php://output', 'w');

                    // Add BOM for proper UTF-8 support in Excel (optional but recommended)
                    fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

                    foreach ($_data as $row) {
                        // Ensure all values are strings and properly escaped
                        fputcsv($file, $row);
                    }

                    fclose($file);
                };

                return new StreamedResponse($callback, 200, $headers);
            }
        }

        $_orders =  $data->pluck('order_id')->unique()->toArray();

        $piQtys = DB::table("cm_pi_master as pi")
            ->select("pid.order_id", "i.ref_item", DB::raw("SUM(pid.pi_qty) as qty"), DB::raw("CONCAT_WS('-', pid.order_id, i.ref_item) as grp_key"))
            ->leftJoin("cm_pi_details as pid", "pid.pi_id", "pi.id")
            ->leftJoin("mr_cat_item as i", "i.id", "pid.mr_cat_item_id")
            ->where("pi.pi_status", "Active")
            ->whereIn("i.ref_item", ['fabric', 'pocketing', 'interlining'])
            ->whereIn("pid.order_id", $_orders)
            ->whereNotIn("pi.id", function($q) {
                $q->select("ref_pi_id")
                ->from("cuttingedgedb.cm_pi_master")
                ->whereNotNull("ref_pi_id");
            })
            ->groupBy("grp_key")
            ->get()
            ->keyBy("grp_key");

        $data = $data->map(function($item) use ($piQtys) {
            $item['pi_qty'] = !empty($piQtys[$item['order_id'].'-'.$item['ref_item']]) ? $piQtys[$item['order_id'].'-'.$item['ref_item']]->qty : 0;

            return $item;
        });

        if (request()->has('action') && in_array(request()->action, ['xlsx', 'pdf'])) { 
            // FABRIC INVENTORY STATUS 
            $_data = [];
            $_data[] = [ 'Serial', 'Item Name', 'Composition', 'Order No', 'Style', 'Group Qty', 'Article No', 'Color', 'Cons.', 'Booking', 'Rcvd Qty', 'Short/ Ex', 'Pkg', 'Issue Qty', 'Balance Qty', 'Supplier Name', 'Remarks' ];
            $serial = 1;
            collect($data)->map(function($item) use (&$_data, &$serial) {
                $_data[] = [ 
                    $serial, 
                    $item['item_name'], 
                    $item['composition'], 
                    $item['order_code'], 
                    $item['stl_no'],
                    $item['order_qty'],
                    $item['art_name'],
                    $item['color'],
                    $item['w_cons'],
                    $item['pi_qty'],
                    $item['receive'],
                    $item['pi_qty'] - $item['receive'] != 0 ? abs($item['pi_qty'] - $item['receive']) : '0', // $item['pi_qty'] - $item['receive'] > 0 then "(".abs($item['pi_qty'] - $item['receive']).")" and red color else abs($item['pi_qty'] - $item['receive']) with green color 
                    $item['package'], 
                    $item['issue'] != 0 ? $item['issue'] : '0', 
                    abs($item['receive'] - $item['issue']), 
                    $item['sup_name'], 
                    '' 
                ];

                $serial++;
            });
            
            $unit = unit_by_id()[request()->unit];
                
            if (request()->action == 'xlsx') { 
                return Excel::download(new FabricInventoryStatus($_data, $unit), 'fabric-inventory-status.xlsx');
            }

            if (request()->action == 'pdf') {
                $unit = unit_by_id()[request()->unit];

                $pdf = Pdf::loadView('store_inventory.gate-in-to-inventory.pdf.fabric_inventory_status', [
                    'data' => $_data,
                    'unit' => $unit,
                ])->setPaper('legal', 'landscape');

                return $pdf->download('fabric-inventory-status.pdf');
            }
        }

        $buyers = [];
        collect(buyer_by_id())->map(function ($buyer) use (&$buyers) {
            $buyers[] = [
                'label' => $buyer->b_shortname,
                'value' => $buyer->b_id,
            ];
        });
        
        $supplier = collect(supplier_by_id())->pluck('sup_name', 'sup_id');

        $suppliers = $supplier->map(function ($name, $id) {
            return [
                'label' => $name,
                'value' => $id,
            ];
        })->values()->all();

        $buyerIds = null_clean_array($data->pluck('mr_buyer_b_id')->unique()->toArray());

        $buyerGroupedData = $data->groupBy('mr_buyer_b_id');

        $summary_by_buyer = [];
        $alBuyers = buyer_by_id();
        foreach ($buyerIds as $buyerId) {
            $buyerData = isset($buyerGroupedData[$buyerId]) ? $buyerGroupedData[$buyerId] : collect();

            $summary_by_buyer[] = [
                'name'        => isset($alBuyers[$buyerId]) ? $alBuyers[$buyerId]->b_shortname : 'N/A',
                'in_process'  => round($buyerData->sum('incomplete_stock_qty')),
                'inventory'   => round($buyerData->sum('inventory_qty')),
                'stock'       => round($buyerData->sum('stock_qty')),
                'leftover'    => round($buyerData->sum('leftover')),
                'receive'     => round($buyerData->sum('receive')),
                'issue'       => round($buyerData->sum('issue')),
            ];
        }

        if (request()->has('new_response') && request()->new_response == 1) {
            // $data = $data->groupBy('issue_key')->map(function ($item, $issKey) use ($issuedQty) {
            //     return (object) [
            //         'details' => $item,
            //         // 'receive' => $item->sum('store_in_hand') + (isset($issuedQty[$issKey]) ? $issuedQty[$issKey] : 0),
            //         'receive' => $item->sum('receive'),
            //         'issued_qty' => $item->sum('issue'),
            //         // 'issued_qty' => isset($issuedQty[$issKey]) ? $issuedQty[$issKey] : 0,
            //         'issued_row_span' => $item->count()
            //     ];
            // })->values();

            $summary['issue'] = $data->sum('issue');
            // $summary['receive'] = (float)$data->sum('issued_qty') + (float)$summary['store_in_hand'];
            $summary['receive'] = (float)$data->sum('receive');

            // rdump('-');
            // rdump($data);
            // rdd($summary);

            // dd($summary['issue'], $summary['store_in_hand'], $summary['receive']);
        }
        

        // dd($data, $issuedQty);

        // return $data->toArray();
        $page = request()->has('page') ? request()->page : 1;
        $perPage = 14;
        if (request()->has('per_page')) $perPage = request()->per_page;

        $offset = max(0, ($page - 1) * $perPage);
        
        $resultArray = array_slice($data->toArray(), $offset, $perPage);
        $paginator = new LengthAwarePaginator($resultArray, count($data->toArray()), $perPage, $page);
        $paginator->setPath(url()->current());
        $paginator->appends(['per_page' => $perPage]);

        $end = microtime(true); // End time
        $executionTime = $end - $start; // Time in seconds

        // echo "Execution time: " . round($executionTime, 4) . " seconds";
        // dd($summary);
        $result = [
            'data'              => extract_paginated_response($paginator->toArray()),
            'summary'           => $summary,
            'buyers'            => $buyers,
            'suppliers'         => $suppliers,
            'summary_by_buyer'  => $summary_by_buyer,
            'prev_request'      => request()->all(),
            'execution_time'    => "Execution time: " . round($executionTime, 4) . " seconds",
            'items'             => $items,
            'order_types'       => $orderTypesAttributes,
        ];

        // dd(collect($result['data']['data'])->map(function($item) {
        //     $item['details']
        // }));
       
        return response()->json($result, 200);

        // $end = microtime(true); // End time
        // $executionTime = $end - $start; // Time in seconds

        // echo "Execution time: " . round($executionTime, 4) . " seconds";
        // $endTime = microtime(true);
        // $executionTime = $endTime - $startTime;

        // echo "Execution time: " . round($executionTime, 4) . " seconds";
    }

    private function _getOrderTypeAttributes(array $orderTypeIds)
    {
        $orderTypeAttributes = [];
        foreach ($orderTypeIds as $typeId)
        {
            switch ($typeId) {
                case "1":
                    $orderTypeAttributes[] = [
                        'label' => 'Bulk',
                        'value' => 1
                    ];
                    break;
                case "2":
                    $orderTypeAttributes[] = [
                        'label' => 'Sample',
                        'value' => 2
                    ];
                    break;
                case "3":
                    $orderTypeAttributes[] = [
                        'label' => 'Combine',
                        'value' => 3
                    ];
                    break;
                case "4":
                    $orderTypeAttributes[] = [
                        'label' => 'Chemical',
                        'value' => 4
                    ];
                    break;
                case "5":
                    $orderTypeAttributes[] = [
                        'label' => 'SMS',
                        'value' => 5
                    ];
                    break;
                case "6":
                    $orderTypeAttributes[] = [
                        'label' => 'Sample Courier',
                        'value' => 6
                    ];
                    break;
                case "7":
                    $orderTypeAttributes[] = [
                        'label' => '2nd Quality',
                        'value' => 7
                    ];
                    break;
                case "8":
                    $orderTypeAttributes[] = [
                        'label' => 'Liability',
                        'value' => 8
                    ];
                    break;
                case "9":
                    $orderTypeAttributes[] = [
                        'label' => 'Excess Quantity',
                        'value' => 9
                    ];
                    break;
                case "10":
                    $orderTypeAttributes[] = [
                        'label' => 'Replenishment',
                        'value' => 10
                    ];
                    break;
                case "99":
                    $orderTypeAttributes[] = [
                        'label' => 'Dummy',
                        'value' => 99
                    ];
                    break;
            }
        }

        return $orderTypeAttributes;
    }

    public function getStocksReport(Request $request)
    {
        try {
            if (!$request->has('unit')) {
                throw new UserDisplayableException("Please mention Unit.");
            }

            if (!$request->has('category')) {
                throw new UserDisplayableException("Please mention type.");
            }

            if (!in_array($request->category, [1, 2])) {
                throw new UserDisplayableException("Category must be fabric or accessories");
            }


            $searchParams = [];
            if ($request->has('search')) {
                $searchParams = !is_array($request->search) ? json_decode($request->search) : $request->search;
            }

            $buyers = buyer_by_id()->toArray();
            $units = unit_by_id();
            $supplier = supplier_by_id();
            $colors = material_color_by_id();
            $shades = thread_shade_by_id();
            $texs = thread_tex_by_id();
            $brand =  thread_brand_by_id();

            if ($searchParams instanceof \stdClass) {
                $searchParams = collect($searchParams)->toArray();
            }
            if (isset($searchParams['buyer']) && strlen($searchParams['buyer'])) {
                $searchParams['buyer'];
            }

            $reportType = '';
            $orderIds = [];
            if ($request->report_type == 3) {
                $reportType = 1;
                $orderIds = DB::table("cm_pi_master as pi")
                    ->leftJoin('cm_pi_details as pid', 'pid.pi_id', 'pi.id')
                    ->where('pi.foc_type', 1)
                    ->pluck('order_id')->toArray();
            } else if ($request->report_type == 4) {
                $reportType = 2;
                $orderIds = DB::table("cm_pi_master as pi")
                    ->leftJoin('cm_pi_details as pid', 'pid.pi_id', 'pi.id')
                    ->where('pi.foc_type', 2)
                    ->pluck('order_id')->toArray();
            } else if ($request->report_type == 2) {
                $reportType = 0;
                $orderIds = DB::table("cm_pi_master as pi")
                    ->leftJoin('cm_pi_details as pid', 'pid.pi_id', 'pi.id')
                    ->whereIn('pi.foc_type', [1, 2])
                    ->pluck('order_id')->toArray();
            }

            if ($request->category == 1) {
                $now = Carbon::now()->format('Y-m-d');


                $s = DB::table("mbm_store_inventory.st_stocks as s")
                    ->select(
                        "s.id",
                        "s.id as stock_id",
                        "stl.stl_no",
                        "o.mr_style_stl_id as style_id",
                        "s.order_id",
                        'a.mr_supplier_sup_id as sup_id',
                        "s.clr_id",
                        "s.qty",
                        // 's.stock',
                        "s.leftover_qty as leftover",
                        "s.uom_id",
                        "o.unit_id",
                        "o.mr_buyer_b_id",
                        "o.order_code",
                        "o.order_month",
                        "o.order_year",
                        "o.order_delivery_date as ex_factory_date",
                        "o.order_qty",
                        "o.pcd",
                        "a.art_name",
                        's.art_id',
                        DB::raw("sum(s.stock) as stock_qty"),
                        "a.composition",
                        "a.construction",
                        "i.item_name",
                        "i.id as item_id",
                        DB::raw("CONCAT_WS('-', o.mr_buyer_b_id, s.clr_id, a.id, i.id, o.unit_id) as grp_key"),
                        's.receive_qty as receive',
                        DB::raw('s.issued_qty + s.issued_stock as issue'),
                        's.created_at'
                    )
                    ->leftJoin('mr_order_entry as o', 'o.order_id', "s.order_id")
                    ->leftJoin('mr_style as stl', 'stl.stl_id', 'o.mr_style_stl_id')
                    ->leftJoin('mr_cat_item as i', 'i.id', 's.item_id')
                    ->leftJoin('mr_article as a', 'a.id', 's.art_id')
                    ->where("s.item_type", StStocks::ITEM_TYPE_FABRIC);
                if ($request->report_type == 3 || $request->report_type == 4) {
                    $s =  $s->whereIn('o.order_id', $orderIds);
                }
                if ($request->report_type == 2) {
                    $s =  $s->whereNotIn('o.order_id', $orderIds);
                }

                $s = $s->where('s.unit_id', $request->unit)->groupBy('grp_key')->get()->keyBy('grp_key');
                $serial = 1;

                $s = $s->map(function ($a, $key) use (&$buyers, $serial, $units, $colors, $supplier) {
                    $a->serial = $serial;
                    $a->buyer =  isset($buyers[$a->mr_buyer_b_id]) && isset($buyers[$a->mr_buyer_b_id]->b_shortname) ? $buyers[$a->mr_buyer_b_id]->b_shortname : '';
                    $a->unit =   isset($units[$a->unit_id]) && isset($units[$a->unit_id]['hr_unit_short_name']) ? $units[$a->unit_id]['hr_unit_short_name'] : '';
                    $a->color = isset($colors[$a->clr_id]) ? $colors[$a->clr_id]->clr_name . (strlen($colors[$a->clr_id]->clr_addt_name) > 0 ? ' (' . $colors[$a->clr_id]->clr_addt_name . ')' : '') : 'N/A';
                    $a->sup_name = isset($supplier[$a->sup_id]) ? $supplier[$a->sup_id]->sup_name : '';
                    $a->max_date = '';
                    $a->aging =  '';
                    $serial++;

                    return $a;
                });


                $data = collect($s)->where('stock_qty', '>', 0)->toArray();


                if (isset($request->search)) {
                    $search = is_array($request->search) ? json_encode($request->search) : $request->search;
                    $searchData = json_decode($search);
                    if ($searchData) {
                        $data = collect($data)->filter(function ($item) use ($searchData) {
                            // $buyer= strtolower($item->buyer ?? '');
                            // $mill= strtolower($item->mill ?? '');
                            $mill = strtolower($item->sup_id ?? '');
                            $buyer = strtolower($item->mr_buyer_b_id ?? '');
                            $color = strtolower($item->color ?? '');
                            $item_name = strtolower($item->item_name ?? '');
                            $article = strtolower($item->article ?? '');

                            $searchBuyer = isset($searchData->buyer) ? strtolower($searchData->buyer) : '';
                            $searchMill = isset($searchData->mill) ? strtolower($searchData->mill) : '';
                            $searchColor = isset($searchData->color) ? strtolower($searchData->color) : '';
                            $searchItemName = isset($searchData->item_name) ? strtolower($searchData->item_name) : '';
                            $searchArticle = isset($searchData->article) ? strtolower($searchData->article) : '';


                            return (empty($searchBuyer) || strpos($buyer, $searchBuyer) !== false) &&
                                (empty($searchMill) || strpos($mill, $searchMill) !== false) &&
                                (empty($searchColor) || strpos($color, $searchColor) !== false) &&
                                (empty($searchItemName) || strpos($item_name, $searchItemName) !== false) &&
                                (empty($searchArticle) || strpos($article, $searchArticle) !== false);

                            // (!isset($searchData->buyer) || stripos($item->buyer, trim($searchData->buyer)) !== false) &&
                            // (!isset($searchData->mill) || stripos($item->sup_name, trim($searchData->mill)) !== false) &&
                            // (!isset($searchData->color) || stripos($item->color, trim($searchData->color)) !== false) &&
                            // (!isset($searchData->item_name) || stripos($item->item_name, trim($searchData->item_name)) !== false) &&
                            // (!isset($searchData->article) || stripos($item->art_name, trim($searchData->article)) !== false);
                        })->toArray();
                    }
                }


                if ($request->has('action')) {
                    $request->category_id = 1;
                    array_push($data, (object)[
                        'serial' => -1,
                        'order_qty' => collect($data)->sum('order_qty'),
                        'incomplete_stock_qty' => 0,
                        'inventory_qty' => 0,
                        'stock_qty' => 0,
                        'leftover' => 0,
                        'receive' => 0,
                        'issue' => 0,
                        'claimed_yds' => 0,
                        'claimed_roll_count' => 0,
                    ]);

                    return Excel::download(new GateInToInventory(
                        $data,
                        [
                            'title' => "Gate In To Inventory Stock Summary Report",
                            'prev_request' => $request->all(),
                        ]
                    ), "gate-in-to-inventory-stock-summary.xlsx");
                }

                $total = (object)[
                    'serial' => -1,
                    'stock_qty' => collect($data)->sum('stock_qty'),
                ];

                $page = $request->has('page') ? $request->page : 1;
                $perPage = 20;
                if ($request->has('per_page')) $perPage = $request->per_page;

                $offset = max(0, ($page - 1) * $perPage);
                // return $data->toArray();
                $resultArray = array_slice($data, $offset, $perPage);
                $paginator = new LengthAwarePaginator($resultArray, count($data), $perPage, $page);
                $paginator->setPath(url()->current());
                $paginator->appends(['per_page' => $perPage]);


                $data = [
                    'data' => extract_paginated_response($paginator->toArray()),
                    'summary' => $total,
                    'prev_request' => $request->all()
                ];

                return response()->json($data);
            }

            if ($request->category == 2) {

                $uoms = uom_by_id();
                $articles = article_by_id();
                $tapes = tape_color_by_id();
                $sizes = size_by_id();
                $s = DB::table("mbm_store_inventory.st_stocks as s")
                    ->select(
                        "s.id",
                        "s.id as stock_id",
                        "stl.stl_no",
                        "o.mr_style_stl_id as style_id",
                        "s.order_id",
                        'a.mr_supplier_sup_id as sup_id',
                        "s.clr_id",
                        "s.qty",
                        "s.leftover_qty as leftover",
                        "s.uom_id",
                        "s.shade_id",
                        "s.tex_id",
                        "s.tape_id",
                        "s.size_id",
                        "s.size_length",
                        "o.unit_id",
                        "o.mr_buyer_b_id",
                        "o.order_code",
                        "o.order_month",
                        "o.order_year",
                        "o.order_delivery_date as ex_factory_date",
                        "o.order_qty",
                        "o.pcd",
                        "a.art_name",
                        "s.thread_brand",
                        's.art_id',
                        DB::raw("sum(s.stock) as stock_qty"),
                        DB::raw("sum(s.qty) as inv_qty"),
                        DB::raw("sum(s.booking_qty) as booking_qty"),
                        "a.composition",
                        "a.construction",
                        "i.item_name",
                        "i.id as item_id",
                        DB::raw("CONCAT_WS('-', 'po:', s.po_id,'i:', s.item_id, 'o:', s.order_id, 'a:', s.art_id, 'sz:', s.size_id, 'szl:', s.size_length, 'tp:', s.tape_id, 's:', s.shade_id, 'tx:', s.tex_id, 'tb:', s.thread_brand) as grp_key"),
                        // DB::raw("CONCAT_WS('-', o.mr_buyer_b_id, s.clr_id, a.id, i.id, o.unit_id) as grp_key"),
                        's.receive_qty as receive',
                        DB::raw('s.issued_qty + s.issued_stock as issue'),
                        's.created_at'
                    )
                    ->leftJoin('mr_order_entry as o', 'o.order_id', "s.order_id")
                    ->leftJoin('mr_style as stl', 'stl.stl_id', 'o.mr_style_stl_id')
                    ->leftJoin('mr_cat_item as i', 'i.id', 's.item_id')
                    ->leftJoin('mr_article as a', 'a.id', 's.art_id')
                    ->where("s.item_type", 2);
                if ($request->report_type == 3 || $request->report_type == 4) {
                    $s =  $s->whereIn('o.order_id', $orderIds);
                }
                if ($request->report_type == 2) {
                    $s =  $s->whereNotIn('o.order_id', $orderIds);
                }
                $s =  $s->where('s.unit_id', $request->unit)->groupBy('grp_key')->get();
                $serial = 1;
                $s = $s->map(function ($a, $key) use (&$buyers, $serial, $units, $colors, $supplier, $uoms, $articles, $tapes, $sizes, $shades, $texs, $brand) {

                    $clr_name = '';
                    if ($a->clr_id != null && $a->clr_id != '') {
                        $clr = $colors[$a->clr_id]->clr_name ?? '';
                        $clrAdd = $colors[$a->clr_id]->clr_addt_name ?? '';
                        $clr_name = '#<b>Color:</b>' . $clr . ' | ' . $clrAdd;
                    }
                    $a->clr_name_id = $colors[$a->clr_id]->clr_name ?? '';
                    $a->clr_name = $clr_name;
                    $a->uom_name = $a->uom_id != null && $a->uom_id != '0' ? $uoms[$a->uom_id]->measurement_name : '';
                    $a->art_name = $a->art_id != null ? $articles[$a->art_id]->art_name : '';
                    $a->shade_name = $a->shade_id != null ? ', #<b>Shade:</b>' . $shades[$a->shade_id]->shade_name : '';
                    $a->shade_name_id = $a->shade_id != null ? $shades[$a->shade_id]->shade_name : '';
                    $a->tex_name = $a->tex_id != null ? ', #<b>Tex:</b>' . $texs[$a->tex_id]->tex_name : '';
                    $a->tex_name_id = $a->tex_id != null ? $texs[$a->tex_id]->tex_name : '';

                    $a->tape_name = $a->tape_id != null ? ', #<b>Tape:</b>' . $tapes[$a->tape_id]->tape_color : '';
                    $a->tape_name_id = $a->tape_id != null ? $tapes[$a->tape_id]->tape_color : '';
                    $a->size_name = $a->size_id != null ? ', #<b>Size:</b>' . $sizes[$a->size_id]->mr_product_pallete_name : '';
                    $a->size_name_id = $sizes[$a->size_id]->mr_product_pallete_name ?? '';

                    $a->size_length_size = $a->size_length;
                    $a->size_length = $a->size_length != null ? ', #<b>Length:</b>' . $a->size_length : '';
                    $a->thread_brand = $a->thread_brand != null ? ', #<b>Thread Brand:</b>' . $brand[$a->thread_brand]->name : '';

                    $a->description = $a->clr_name . $a->size_name . $a->tape_name . $a->size_length . $a->shade_name . $a->tex_name . $a->thread_brand;
                    $a->description = str_replace("#", "", $a->description);
                    $a->description = explode(",", $a->description);

                    $a->serial = $serial;
                    $a->buyer =  isset($buyers[$a->mr_buyer_b_id]) && isset($buyers[$a->mr_buyer_b_id]->b_shortname) ? $buyers[$a->mr_buyer_b_id]->b_shortname : '';
                    $a->unit =   isset($units[$a->unit_id]) && isset($units[$a->unit_id]['hr_unit_short_name']) ? $units[$a->unit_id]['hr_unit_short_name'] : '';
                    $a->sup_name = isset($supplier[$a->sup_id]) ? $supplier[$a->sup_id]->sup_name : 'N/A';
                    $a->max_date = '';
                    $a->aging =  '';
                    $serial++;
                    return $a;
                });

                $data = collect($s)->filter(function ($item) {
                    return ($item->stock_qty > 0 || $item->inv_qty > 0 || $item->booking_qty > 0);
                })->toArray();


                if (isset($request->search)) {
                    $search = is_array($request->search) ? json_encode($request->search) : $request->search;
                    $searchData = json_decode($search);

                    if ($searchData) {

                        $data = collect($data)->filter(function ($item) use ($searchData) {
                            $buyer = strtolower($item->mr_buyer_b_id ?? '');
                            $order_code = strtolower($item->order_code ?? '');
                            $unit = strtolower($item->unit ?? '');
                            $mill = strtolower($item->sup_id ?? '');
                            $item_name = strtolower($item->item_name ?? '');
                            $color = strtolower($item->color ?? '');
                            $article = strtolower($item->article ?? '');

                            $searchBuyer = isset($searchData->buyer) ? strtolower($searchData->buyer) : '';
                            $searchOrderCode = isset($searchData->order_code) ? strtolower($searchData->order_code) : '';
                            $searchUnit = isset($searchData->unit) ? strtolower($searchData->unit) : '';
                            $searchMill = isset($searchData->mill) ? strtolower($searchData->mill) : '';
                            $searchItemName = isset($searchData->item_name) ? strtolower($searchData->item_name) : '';
                            $searchColor = isset($searchData->color) ? strtolower($searchData->color) : '';
                            $searchArticle = isset($searchData->article) ? strtolower($searchData->article) : '';



                            return (empty($searchBuyer) || strpos($buyer, $searchBuyer) !== false) &&
                                (empty($searchOrderCode) || strpos($order_code, $searchOrderCode) !== false) &&
                                (empty($searchUnit) || strpos($unit, $searchUnit) !== false) &&
                                (empty($searchMill) || strpos($mill, $searchMill) !== false) &&
                                (empty($searchItemName) || strpos($item_name, $searchItemName) !== false) &&
                                (empty($searchColor) || strpos($color, $searchColor) !== false) &&
                                (empty($searchArticle) || strpos($article, $searchArticle) !== false);

                            // (!isset($searchData->buyer) || stripos($item->buyer, trim($searchData->buyer)) !== false) &&
                            // (!isset($searchData->order_code) || stripos($item->order_code, trim($searchData->order_code)) !== false) &&
                            // (!isset($searchData->unit) || stripos($item->unit, trim($searchData->unit)) !== false) &&
                            // (!isset($searchData->mill) || stripos($item->sup_name, trim($searchData->mill)) !== false) &&
                            // (!isset($searchData->item_name) || stripos($item->item_name, trim($searchData->item_name)) !== false) &&
                            // (!isset($searchData->color) || stripos($item->color, trim($searchData->color)) !== false) &&
                            // (!isset($searchData->article) || stripos($item->art_name, trim($searchData->article)) !== false);
                        })->toArray();

                        if (!empty($searchData->description)) {
                            $descriptions = explode(",", $searchData->description);
                            $filterData = array_map('trim', $descriptions);

                            $data = collect($data)->filter(function ($item) use ($filterData) {
                                foreach ($filterData as $filter) {
                                    if (
                                        stripos($item->clr_name_id, $filter) !== false ||
                                        stripos($item->size_name_id, $filter) !== false ||
                                        stripos($item->size_length_size, $filter) !== false ||
                                        stripos($item->tape_name_id, $filter) !== false ||
                                        stripos($item->shade_name_id, $filter) !== false ||
                                        stripos($item->tex_name_id, $filter) !== false ||
                                        stripos($item->thread_brand, $filter) !== false
                                    ) {
                                        return true;
                                    }
                                }
                                return false;
                            })->toArray();
                        }
                    }
                }



                if ($request->has('action')) {
                    $request->category_id = 2;
                    array_push($data, (object)[
                        'serial' => -1,
                        'order_qty' => collect($data)->sum('order_qty'),
                        'incomplete_stock_qty' => 0,
                        'inventory_qty' => 0,
                        'stock_qty' => 0,
                        'leftover' => 0,
                        'receive' => 0,
                        'issue' => 0,
                        'claimed_yds' => 0,
                        'claimed_roll_count' => 0,
                    ]);
                    return Excel::download(new GateInToInventory(
                        $data,
                        [
                            'title' => "Gate In To Inventory Stock Summary Report",
                            'prev_request' => $request->all(),
                        ]
                    ), "gate-in-to-inventory-stock-summary.xlsx");
                }

                $total = (object)[
                    'serial' => -1,
                    'inventory_qty' => collect($data)->sum('inv_qty'),
                    'stock_qty' => collect($data)->sum('stock_qty'),
                    'booking_qty' => collect($data)->sum('booking_qty'),
                ];

                $page = $request->has('page') ? $request->page : 1;
                $perPage = 20;
                if ($request->has('per_page')) $perPage = $request->per_page;

                $offset = max(0, ($page - 1) * $perPage);
                // return $data->toArray();
                $resultArray = array_slice($data, $offset, $perPage);
                $paginator = new LengthAwarePaginator($resultArray, count($data), $perPage, $page);
                $paginator->setPath(url()->current());
                $paginator->appends(['per_page' => $perPage]);

                $data = [
                    'data' => extract_paginated_response($paginator->toArray()),
                    'summary' => $total,
                    'prev_request' => $request->all()
                ];

                return response()->json($data);
            }
        } catch (Exception $e) {
            return response()->json(['type' => 'error', 'message' => $e->getMessage()], 400);
        }
    }

    public function getCatFabItemList()
    {
        $getItem = collect(item_by_id());
        $getItem = $getItem->where('mcat_id', 1);
        $pocketingItems = [24, 67, 94, 95, 126, 152, 183, 223, 340, 557, 1880];
        $interliningItems = [35, 36, 58, 99, 175, 182, 193, 242, 253, 326 ,399 ,419 ,443 ,699 ,708 ,818 ,824 ,907 ,962 ,1037 ,1043 ,1049 ,1055 ,1071 ,1126 ,1135 ,1269 ,1672 ,1748 ,1749];
        $mergeOtherItem = array_merge($pocketingItems, $interliningItems);
        $fabricItem = $getItem->whereNotIn('id', $mergeOtherItem)->pluck('id')->unique()->values()->all();

        return [
            23 => $fabricItem,
            24 => $pocketingItems,
            58 => $interliningItems,
        ];
    }

    /**
     * Summary of _pluckNGetOrderInfo
     * @param \Illuminate\Support\Collection $collection
     * @return array
     */
    private function _pluckNGetOrderInfo(Collection $collection)
    {
        $orderIds = null_clean_array($collection->pluck('order_id')->unique()->toArray());

        $orders = [];
        if (count($orderIds) > 0) {
            $orders = DB::table("mr_order_entry as o")
                ->select('o.order_id', 'o.order_code', 'o.unit_id', 'o.order_month', 'o.order_year', 'o.order_delivery_date as ex_factory_date', 'o.order_qty', 'o.pcd as pcd', 's.stl_no')
                ->leftJoin('mr_style as s', 's.stl_id', 'o.mr_style_stl_id')
                ->whereIn('o.order_id', $orderIds)
                ->get()->keyBy('order_id')->toArray();
        }

        return $orders;
    }

    public function fixNow(Request $request)
    {
        try {
            if (!$request->has('unit')) {
                throw new UserDisplayableException("Unit required");
            }

            if (!$request->has('category')) {
                throw new UserDisplayableException("Category required");
            }

            $orderCode = json_decode($request->search, true)['order_code'];
            if ($orderCode == '' || is_null($orderCode) || $orderCode == 'null') {
                throw new UserDisplayableException("Order Code required!");
            }

            $invQuery = DB::table("mbm_store_inventory.st_inventory as i")
                ->select('i.sup_id', 'p.id as pi_id', 'f.sup_roll_no', 'i.roll', 'i.order_id', 'i.clr_id', 'i.art_id', 'o.order_code', 'f.aw_clr_name', 'f.aw_clr_addt_name', 'a.art_name', 'i.qty', 'i.remaining_qty', DB::raw("CONCAT_WS('-', i.order_id, i.clr_id, i.art_id) as grp_key"))
                ->leftJoin('mr_order_entry as o', 'o.order_id', 'i.order_id')
                ->leftJoin('mr_article as a', 'a.id', 'i.art_id')
                ->leftJoin('mbm_store_inventory.fabric_color_rolls as f', 'f.roll_no', 'i.roll')
                ->leftJoin('cm_pi_details as pd', 'pd.id', 'i.pi_details_id')
                ->leftJoin('cm_pi_master as p', 'p.id', 'pd.pi_id')
                ->where('o.order_code', 'LIKE', '%' . $orderCode . '%')
                ->where('i.unit_id', $request->unit);

            $inventoryFound = $invQuery->exists();

            if ($inventoryFound) {
                $inv = $invQuery->get()->map(function ($i) {
                    $i->disabled = !is_null($i->order_id) && !is_null($i->clr_id) && !is_null($i->art_id);
                    $i->checked = false;

                    return $i;
                });

                $invPis = $inv->pluck('pi_id')->unique()->toArray();

                $invSuppliers = $inv->pluck('sup_id')->unique()->toArray();

                $piOrders = DB::table('cm_pi_details as d')
                    ->select('o.order_id as value', 'o.order_code as label')
                    ->leftJoin('cm_pi_master as m', 'm.id', 'd.pi_id')
                    ->leftJoin('mr_order_entry as o', 'o.order_id', 'd.order_id')
                    ->whereIn('m.id', $invPis)->get();

                $orderIds = $piOrders->pluck('value')->unique()->toArray();

                $orderColors = DB::table('mr_purchase_order as o')
                    ->select('c.clr_id as value', DB::raw("CONCAT_WS('-', c.clr_name, c.clr_addt_name) as label"))
                    ->whereIn('o.mr_order_entry_order_id', $orderIds)
                    ->leftJoin('mr_material_color as c', 'c.clr_id', 'o.clr_id')
                    ->get();

                $invArticles = DB::table('mr_article')
                    ->select('id as value', 'art_name as label')
                    ->whereIn('mr_supplier_sup_id', $invSuppliers)
                    ->get();

                $invGrps = $inv->groupBy('grp_key');
                $stock = [
                    'details' => [
                        'stock' => 0,
                    ]
                ];
                $stock = [];
                $invGrps->map(function ($grp) use (&$stock) {
                    $invRow = $grp->first();
                    $order = $invRow->order_id;
                    $color = $invRow->clr_id;
                    $article = $invRow->art_id;

                    if (!is_null($order) && !is_null($color) && !is_null($article)) {
                        $stock[$invRow->grp_key] = DB::table('mbm_store_inventory.st_stocks')
                            ->select('qty')
                            ->where('order_id', $order)
                            ->where('clr_id', $color)
                            ->where('art_id', $article)
                            ->get()->first()->qty;
                    } else {
                        $stock[$invRow->grp_key] = 'n/a';
                    }
                });

                return response()->json([
                    'status' => 'success',
                    'message' => 'Roll information found!',
                    'data' => [
                        'inv_raw' => $inv,
                        'inv' => $invGrps->toArray(),
                        'stock' => $stock,
                        'pi_orders' => $piOrders,
                        'supplier_articles' => $invArticles,
                        'order_colors' => $orderColors,
                    ]
                ]);
            }

            throw new UserDisplayableException('No record found in the inventory.');
        } catch (Exception $exception) {
            return response()->json(['status' => 'error', 'message' => $exception->getMessage()], 400);
        }
    }

    public function postFixNow(Request $request)
    {
        DB::beginTransaction();
        try {
            if (is_null($request->data['assignable']['order_id'])) {
                throw new UserDisplayableException('order required!');
            }

            if (is_null($request->data['assignable']['art_id'])) {
                throw new UserDisplayableException("Article required!");
            }

            if (is_null($request->data['assignable']['clr_id'])) {
                throw new UserDisplayableException("Color required!");
            }

            $checkedRolls = collect($request->data['rolls'])->filter(function ($roll) {
                return $roll['checked'];
            })->pluck('roll')->unique()->toArray();

            DB::table('mbm_store_inventory.fabric_color_rolls')->whereIn('roll_no', $checkedRolls)->update([
                'order_id' => $request->data['assignable']['order_id'],
                'art_id' => $request->data['assignable']['art_id'],
                'aw_clr_id' => $request->data['assignable']['clr_id'],
                'aw_clr_name' => $this->_getClrName($request->data['assignable']['clr_id']),
                'aw_clr_addt_name' => $this->_getClrAddtName($request->data['assignable']['clr_id']),
            ]);

            DB::table('mbm_store_inventory.st_inventory')->whereIn('roll', $checkedRolls)->update([
                'order_id' => $request->data['assignable']['order_id'],
                'clr_id' => $request->data['assignable']['clr_id'],
                'art_id' => $request->data['assignable']['art_id']
            ]);

            DB::commit();

            return response()->json(['status' => 'success', 'message' => 'Order and article update successful!']);
        } catch (Exception $exception) {
            DB::rollBack();

            return response()->json(['status' => 'error', 'message' => $exception->getMessage()], 400);
        }
    }

    private function _getClrName($clrId)
    {
        return DB::table('mr_material_color')->select('clr_name')->where('clr_id', $clrId)->first()->clr_name;
    }

    private function _getClrAddtName($clrId)
    {
        return DB::table('mr_material_color')->select('clr_addt_name')->where('clr_id', $clrId)->first()->clr_addt_name;
    }

    public function openTimeLine(Request $request)
    {

        // dd($request->all());
        DB::enableQueryLog();
        if($request->category == 1){
                $data = DB::table("mbm_store_inventory.fabric_color_rolls as f")
                    ->select(
                        "f.id",
                        "f.roll_no",
                        "f.shrinkage_group",
                        "f.avg_point",
                        "i.qty",
                        "i.bin_id",
                        DB::raw("CASE WHEN f.act_yds > 0 THEN f.act_yds ELSE f.inv_yds END as act_yds"),
                        "f.fp_status",
                        "f.fp_date",
                        "f.created_at"
                    )
                    // ->leftJoin("mbm_store_inventory.st_inspection_master as m", "m.id", "f.inspection_id")
                    ->leftJoin("mbm_store_inventory.gate_in as gi", "gi.id", "f.gi_id")
                    ->leftJoin('mbm_store_inventory.gate_in_details as gid', "gid.id", "f.gi_details_id")
                    ->leftJoin("mbm_store_inventory.st_inventory as i", "i.roll", "f.roll_no")
                    ->leftJoin('mr_cat_item as im', 'im.id', 'gid.mr_cat_item_id')
                    ->leftJoin('mr_article as a', 'a.id', 'gid.art_id');

                if ($request->has('clr_id') && strlen($request->clr_id) > 0) {
                    $data = $data->where('f.aw_clr_id', $request->clr_id);
                }
                // if ($request->has('order_id') && strlen($request->order_id) > 0) {
                //     $data = $data->where('f.order_id', $request->order_id)->orWhere('f.gi_order_id', $request->order_id);
                // }
                if ($request->has('order_id') && strlen($request->order_id) > 0) {
                    $data = $data->where(function ($q) use ($request) {
                        $q->where('f.order_id', $request->order_id)
                        ->orWhere('f.gi_order_id', $request->order_id);
                    });
                }
                if ($request->has('art_id') && strlen($request->art_id) > 0) {
                    $data = $data->where('f.art_id', $request->art_id);
                }
                if ($request->has('unit_id') && strlen($request->unit_id) > 0) {
                    $data = $data->where('f.unit_id', $request->unit_id);
                }
                if ($request->has('gi_id') && count($request->gi_id) > 0) {
                    $data = $data->whereIn('gi.id', $request->gi_id);
                }
                // ->where("f.inspection_id", $request->inspection_id)
                // ->where('f.gi_child_id', $request->gi_child_id)
                // ->where('f.after_clr_group_id', $request->after_clr_group_id)
                // ->where('f.order_id', $request->order_id)
                // ->where('a.id', $request->art_id)
                // ->where('im.id', $request->item_id)
                $data = $data->whereIn('roll_type', [FabricColorRoll::FABRIC_REGULAR, FabricColorRoll::FABRIC_CLAIMED, FabricColorRoll::FABRIC_REPLACE])
                                ->where('f.is_headcut', false)
                                ->get();


                if ($data->count() == 0) {
                    throw new UserDisplayableException('No result found!');
                }
                // dd($data);

                $fp_date = $data->where("fp_date", '!=', null)->min('fp_date') ?? Carbon::parse($data->min('created_at'))->format('Y-m-d');

                $gateIn = DB::table("mbm_store_inventory.gate_in as gi")
                    ->select("gi.total_roll_qty", "gi.receive_date")
                    ->leftJoin("mbm_store_inventory.gate_in_details as gid", "gid.gate_in_id", "gi.id")
                    // ->leftJoin("mbm_store_inventory.st_inspection_fabrics as f", "f.gi_child_id", "gid.id")
                    ->where("gid.id", $request->gi_child_id)
                    ->get()->first();

                $shrinkageCount = 0;
                $fourPointCount = 0;

                $totalActYds = $data->sum('act_yds');
                // $totalBinQty = $data->where('bin_id', "!=", null)->sum('qty');

                $inspectionStatus = 0;
                $inspectionEntryStatus = 0;
                $numberOfRoll = $data->count();

                $data->map(function ($item) use (&$shrinkageCount, &$fourPointCount, &$inspectionStatus, &$inspectionEntryStatus) {
                    if (!is_null($item->shrinkage_group)) {
                        $shrinkageCount++;
                    }

                    if ($item->avg_point != 0) {
                        $fourPointCount++;
                    }

                    // if ($item->inspection_status == 1) {
                    //     $inspectionStatus++;
                    // }

                    if ($item->fp_status == 1) {
                        $inspectionEntryStatus++;
                    }
                });

                $response = [];

                $response['gate_in_date'] = $gateIn->receive_date ?? 0;

                $response['gate_in_status'] = isset($request->gi_child_id) ? 'Yes' : 'No';

                $response['gate_in_qty'] = $numberOfRoll ?? 0;

                $response['gate_in_yds'] = $totalActYds;

                $response['inspection_date'] = $fp_date;

                $response['shade_shrinkage_status'] = $inspectionEntryStatus > 0 ? 'Yes' : 'No';

                $response['shade_shrinkage_percent'] = $inspectionEntryStatus / $numberOfRoll * 100;

                $response['shade_shrinkage_count'] = $inspectionEntryStatus;

                $response['four_point_status'] = $inspectionStatus > 0 ? 'Yes' : 'No';

                $response['four_point_percent'] = $inspectionStatus / $numberOfRoll * 100;

                $response['four_point_count'] = $inspectionStatus;

                $response['bin_status'] = $request->stock == 0 ? 'No' : 'Yes';

                $response['bin_date'] = 'n/a';

                $response['bin_percentages'] = $request->stock == 0 ? 0 : (int)$request->stock / $totalActYds * 100;

                return response()->json($response);
        }
        // dd($request->all());
        if($request->category == 2){


            $sads = DB::table('mbm_store_inventory.st_accessories_details as sad')
                    ->select('receive_qty','created_at','gate_in_id','gate_in_details_id')
                    ->where('id',$request->id)->first();
            // dd($sads);
            if (empty($sads)) {
                throw new UserDisplayableException('No result found!');
            }
            $inspectionStatus = 0;
            $fp_date = '';
            $inspectioQty = 0;
            if(!empty($sads)){
                $inspection = DB::table('mbm_store_inventory.st_accessories_inspection_summary as sais')
                ->select(
                    'inspection_date as inspc_date',
                    'nc_inspection_result',
                    'inspection_result',
                    'nc_inspection_stage',
                    'checked_qty'
                    )
                ->where('gi_child_id',$sads->gate_in_details_id)->first();
                // dd($sads->gate_in_details_id);

                if( (!empty($inspection)) & ($inspection->nc_inspection_result > 0 || $inspection->inspection_result > 0) ){
                    $inspectionStatus = 1;
                    $inspectioQty = $sads->receive_qty ?? 0;
                    $fp_date =  date('d M, Y', strtotime($inspection->inspc_date));
                }
            }





            $totalActYds =  $sads->receive_qty ?? 0;

            $gi_receive_date =  date('d M, Y', strtotime($sads->created_at));
            $response = [];

            $response['gate_in_date'] = $gi_receive_date;

            $response['gate_in_status'] = isset($sads->gate_in_details_id) ? 'Yes' : 'No';

            $response['gate_in_qty'] = $sads->receive_qty ?? 0;

            $response['gate_in_yds'] = 0;

            $response['inspection_date'] = $fp_date;

            $response['shade_shrinkage_status'] = $inspectionStatus > 0 ? 'Yes' : 'No';

            $response['shade_shrinkage_percent'] = 0;

            $response['shade_shrinkage_count'] = $inspectioQty ?? 0;

            $response['bin_status'] = $request->stock == 0 ? 'No' : 'Yes';

            $response['bin_date'] = 'n/a';

            $response['bin_percentages'] = $request->stock == 0 ? 0 : (int)$request->stock / $totalActYds * 100;



            return response()->json($response);
        }
    }

    public function detailsFromInspection(Request $request)
    {
        // dd($request->clr);
        DB::enableQueryLog();
        $tableData = DB::table('mbm_store_inventory.fabric_color_rolls AS f')
            ->select(
                'f.*',
                DB::raw("CASE WHEN f.act_yds > 0 THEN f.act_yds ELSE f.inv_yds END as act_yds"),
                'im.imp_code',
                'im.inv_no',
                's.sup_name',
                'b.b_name',
                'b.b_id',
                'g.package',
                'st.stl_no',
                'g.challan_no',
                'g.id as gate_id',
                'g.shrinkage_sheet',
                'f.gi_id',
                DB::raw("CONCAT(CONCAT(g.id,'_',CONCAT(f.aw_clr_id,'_',CONCAT(REPLACE(f.aw_clr_name,' ','_'),'_',f.aw_clr_code))),'_',f.stl_id) as ref_code"),
                DB::raw('COALESCE(f.gi_order_id, f.order_id) as order_id'),
                'clr.clr_name',
                'f.art_id',
                'art.art_name',
                'f.aw_clr_name as ref_clr_name'
            )
            ->leftJoin('mbm_store_inventory.gate_in AS g', 'f.gi_id', '=', 'g.id')
            ->leftJoin('mbmcomm.import_master AS im', 'g.import_master_id', '=', 'im.id')
            ->leftJoin('mr_supplier AS s', 'g.mr_supplier_id', '=', 's.sup_id')
            ->leftJoin('mr_buyer AS b', 'g.mr_buyer_b_id', '=', 'b.b_id')
            ->leftJoin('mr_style AS st', 'f.stl_id', '=', 'st.stl_id')
            ->leftJoin('mr_material_color AS clr', 'f.aw_clr_id', '=', 'clr.clr_id')
            ->leftJoin('mr_article AS art', 'f.art_id', '=', 'art.id');

        // Apply Filters Dynamically
        $filters = [
            'order_id' => function ($query, $value) {
                $query->where(function ($q) use ($value) {
                    $q->where('f.order_id', $value)->orWhere('f.gi_order_id', $value);
                });
            },
            'aw_clr_id' => function ($query, $value) {
                $query->where('f.aw_clr_id', $value);
            },
            'clr' => function ($query, $value) {
                $query->where('f.aw_clr_id', $value);
            },
            'art_id' => function ($query, $value) {
                $query->where('f.art_id', $value);
            },
            'gi_id' => function ($query, $value) {
                $query->where('f.gi_id', $value);
            },
            'roll_unit_id' => function ($query, $value) {
                $query->where('f.unit_id', $value);
            },
        ];

        foreach ($filters as $key => $filter) {
            if ($request->has($key) && strlen($request->$key) > 0) {
                $filter($tableData, $request->$key);
            }
        }

        // Add Ordering and Fetch Results
        $tableData = $tableData->orderBy('f.id', 'asc')->get();

        // dd($tableData->pluck('roll_no'));

        if ($tableData->count() == 0) {
            throw new UserDisplayableException('No roll information found!');
        }

        // dd(DB::getQueryLog(), $tableData);

        $data['tableData'] = collect($tableData)->groupBy('ref_code')->map(function ($q) {
            $data = (object)[];
            $data = collect($q)->first();
            $data->total_roll = collect($q)->count();
            $data->total_inv_yds = number_format(collect($q)->sum('inv_yds'), 2, '.', ',');
            $data->checked = false;

            return $data;
        })->values()->all();

        return response()->json($data);
    }

    public function inspectionEntry(Request $request)
    {
        $data['type'] = 'error';
        try {
            
            $data['inspection_data'] = DB::table('mbm_store_inventory.fabric_color_rolls AS f')
                ->select(
                    "f.id",
                    "f.gi_details_id",
                    "f.sup_roll_no",
                    "f.fp_status",
                    "f.shrinkage_group",
                    "f.shade",
                    "f.roll_no",
                    "f.inv_width",
                    "f.act_width",
                    "f.inv_yds",
                    "f.inv_mtr",
                    "f.remarks",
                    "f.po_id",
                    "f.aw_clr_id",
                    "f.avg_shrinkage_length",
                    "f.avg_shrinkage_width",
                    "f.stl_id",
                    // "f.order_id",
                    DB::raw("COALESCE(f.order_id, f.gi_order_id) as order_id"),
                    'g.mr_buyer_b_id as b_id',
                    'g.package',
                    'g.challan_no',
                    'f.unit_id',
                    'g.inv_no',
                    'g.mr_supplier_id',
                    DB::raw("DATE_FORMAT(g.created_at, '%M-%Y') AS monthyear"),
                    'f.aw_clr_name AS ref_clr_name',
                    'f.gi_id AS gate_in_id',
                    "inv.qty AS bin_qty",
                    DB::raw("CASE WHEN `f`.`fp_status` = 0 THEN 'No' ELSE 'Yes' END AS four_point_status"),
                    DB::raw("CASE WHEN `f`.`shrinkage_group` IS NULL THEN 'No' ELSE 'Yes' END AS shade_shrinkage_status"),
                    DB::raw("CASE WHEN `f`.`roll_type` = 2 THEN 1 ELSE 0 END AS is_claimed")
                )
                ->leftJoin('mbm_store_inventory.gate_in AS g', 'f.gi_id', '=', 'g.id')
                ->leftJoin('mbm_store_inventory.st_inventory AS inv', 'inv.roll', '=', 'f.roll_no')
                ->whereNull('inv.qty')
                ->whereIn('roll_type', [FabricColorRoll::FABRIC_REGULAR, FabricColorRoll::FABRIC_CLAIMED, FabricColorRoll::FABRIC_REPLACE])
                ->where(function ($q) use ($request) {
                    $q->where('f.order_id', $request->order_id)
                    ->orWhere('f.gi_order_id', $request->order_id);
                })
                ->when($request->has('gi_id') && count($request->gi_id) > 0, function ($q) use ($request) {
                    $q->whereIn('f.gi_id', $request->gi_id);
                })
                ->when($request->has('aw_clr_id') && strlen($request->aw_clr_id) > 0, function ($q) use ($request) {
                    $q->where('f.aw_clr_id', $request->aw_clr_id);
                })
                ->when($request->has('art_id') && strlen($request->art_id) > 0, function ($q) use ($request) {
                    $q->where('f.art_id', $request->art_id);
                })
                ->when($request->has('unit_id') && strlen($request->unit_id) > 0, function ($q) use ($request) {
                    $q->where('f.unit_id', $request->unit_id);;
                })
                ->where('f.is_headcut', false)
                ->get()->map(function ($item) {
                    $item->is_claimed = $item->is_claimed == '1' ? true : false;

                    return $item;
                });

            // dd(DB::getQueryLog());
                

            // Add filters based on the request parameters dynamically
            // dd($request->all());
            // if ($request->has('order_id') && strlen($request->order_id) > 0) {
            //     $data['inspection_data'] = $data['inspection_data']->where(function ($query) use ($request) {
            //         $query->where('f.order_id', $request->order_id)
            //             ->orWhere('f.gi_order_id', $request->order_id);
            //     });
            // }

            // if ($request->has('gi_id') && strlen($request->gi_id) > 0) {
            //     $data['inspection_data'] = $data['inspection_data']->where('f.gi_id', $request->gi_id);
            // }

            // if ($request->has('aw_clr_id') && strlen($request->aw_clr_id) > 0) {
            //     $data['inspection_data'] = $data['inspection_data']->where('f.aw_clr_id', $request->aw_clr_id);
            // }

            // if ($request->has('art_id') && strlen($request->art_id) > 0) {
            //     $data['inspection_data'] = $data['inspection_data']->where('f.art_id', $request->art_id);
            // }

            // if ($request->has('unit_id') && strlen($request->unit_id) > 0) {
            //     $data['inspection_data'] = $data['inspection_data']->where('f.unit_id', $request->unit_id);
            // }

            // Execute the query and fetch the results
            // $data['inspection_data'] = $data['inspection_data']->get();

            // dd(DB::getQueryLog());

            // dd($data['inspection_data']);

            if ($data['inspection_data']->count() == 0) {
                throw new UserDisplayableException("No record found!");
            }

            $poIds = null_clean_array($data['inspection_data']->pluck('po_id')->unique()->toArray());
            $orderIds = null_clean_array($data['inspection_data']->pluck('order_id')->unique()->toArray());

            $pos = [];
            if (count($poIds) > 0) {
                $pos = DB::table('mr_purchase_order')->select('po_id', 'po_no')->whereIn('po_id', $poIds)->get()->keyBy('po_id')->toArray();
            }

            $orders = [];
            if (count($orderIds) > 0) {
                $orders = DB::table('mr_order_entry as o')->select('o.order_id', 'o.order_code', 's.stl_no')
                    ->leftJoin('mr_style as s', 's.stl_id', 'o.mr_style_stl_id')
                    ->whereIn('order_id', $orderIds)->get()->keyBy('order_id')->toArray();
            }
            // dd($orders);

            // dd($data['inspection_data']);

            $fabric_wash_shrinkages = DB::table('mbm_store_inventory.fabric_wash_shrinkages')
                ->whereIn('fcr_id', $data['inspection_data']->pluck('id'))->get();

            $data['gate_id_details'] = DB::table('mbm_store_inventory.gate_in_details as gid')
                ->join('cm_pi_details as cpd', 'gid.cm_pi_details_id', 'cpd.id')
                ->join('cm_pi_master as cpm', 'cpd.pi_id', 'cpm.id')
                ->join('mr_order_entry as o', 'gid.order_id', 'o.order_id')
                ->join('mr_style AS gst', 'gid.stl_id', 'gst.stl_id')
                ->leftJoin('mr_article as art', 'gid.art_id', 'art.id')
                ->where('gid.gate_in_id', $request->gate_in_id)
                ->select(
                    'gid.id',
                    'cpm.pi_no',
                    'gid.order_id',
                    DB::raw("CONCAT(gst.stl_no,' | ',o.order_code) as style_order"),
                    'art.art_name',
                    'o.order_code',
                    'o.order_qty',
                    'art.composition',
                    'gst.stl_no'
                )
                ->get();
            $ordWiseInfo = collect($data['gate_id_details'])->keyBy('order_id');
            $buyers = buyer_by_id();
            collect($data['inspection_data'])->map(function ($q) use ($fabric_wash_shrinkages, $ordWiseInfo, $buyers, $pos, $orders) {
                $child = $fabric_wash_shrinkages->where('inspection_fabric_id', $q->id)->sortBy('serial');
                if ($child->count() == 0) {
                    $wash = [];
                    array_push($wash, [
                        'id' => null,
                        'before_wash_length' => '50',
                        'length_1' => null,
                        'length_2' => null,
                        'length_3' => null,
                        'before_wash_width' => '50',
                        'width_1' => null,
                        'width_2' => null,
                        'width_3' => null,
                        'avg_length' => null,
                        'avg_width' => null,
                        'shrinkage_length' => null,
                        'shrinkage_width' => null,
                    ]);

                    $q->wash_data = collect($wash);
                } else {
                    $q->wash_data = $child->values();
                }
                // $q->po_id = isset($roll_po[$q->id]) ? $roll_po[$q->id] : '';
                $q->order_code = $ordWiseInfo[$q->order_id]->order_code ?? '';
                $q->order_qty = $ordWiseInfo[$q->order_id]->order_qty ?? 0;
                $q->article = $ordWiseInfo[$q->order_id]->art_name ?? 0;
                $q->composition = $ordWiseInfo[$q->order_id]->composition ?? 0;
                $q->stl_no = $ordWiseInfo[$q->order_id]->stl_no ?? 0;
                // $q->po_id = isset($roll_po[$q->id]) ? $roll_po[$q->id] : '';
                $q->buyer_name = $buyers[$q->b_id]->b_shortname ?? '';
                $q->po = !is_null($q->po_id) && isset($pos[$q->po_id]) ? $pos[$q->po_id]->po_no : null;
                $q->order = !is_null($q->order_id) && isset($orders[$q->order_id]) ? $orders[$q->order_id]->order_code : null;
                // dd($q);
                $q->style = isset($orders[$q->order_id]) ? $orders[$q->order_id]->stl_no : null;

                $q->checked = false;
                $q->disabled = false;

                return $q;
            });

            $shrinkage_group = DB::table('mbm_store_inventory.st_shrinkage_group');

            /*if (isset($data['inspection_data'][0]->b_id) && $data['inspection_data'][0]->b_id == '68') {
                $shrinkage_group->where('buyer_id', 68);
            } else {
                $shrinkage_group->where('buyer_id', '!=', 68)->orWhereNull('buyer_id');
            }*/
            $data['shrinkage_group'] = $shrinkage_group->get();

            $color = material_color_by_id();
            $data['color'] = $color;

            $allowedUnits = [1, 2, 3];
            $excludeUnit = $request->unit_id;
            $excludeUnitKey = array_search($excludeUnit, $allowedUnits);
            if ($excludeUnitKey !== false) {
                unset($allowedUnits[$excludeUnitKey]);
            }

            $units = DB::table('hr_unit')->select('hr_unit_id', 'hr_unit_short_name', 'hr_unit_logo')->whereIn('hr_unit_id', $allowedUnits)->get();

            $data['units'] = $units->map(function ($unit) use ($allowedUnits) {
                // if (in_array($unit->hr_unit_id, $allowedUnits)) {
                return [
                    'value' => $unit->hr_unit_id,
                    'label' => $unit->hr_unit_short_name,
                    'logo' => $unit->hr_unit_logo
                ];
                // }
            })->filter()->values();
            // $data['units'];

            if (isset($data['inspection_data'][0])) {
                $data['gate_in_data'] = collect($data['inspection_data'][0])->only(['inv_no', 'challan_no', 'package', 'monthyear']);
                $data['gate_in_data']['hr_unit_short_name'] = unit_by_id()[$data['inspection_data'][0]->unit_id]['hr_unit_short_name'] ?? '';
                $data['gate_in_data']['sup_name'] = supplier_by_id()[$data['inspection_data'][0]->mr_supplier_id]->sup_name ?? '';
            } else {
                $data['gate_in_data'] = [];
            }
            $data['order_list'] = collect($data['gate_id_details'])->unique('order_id');
            $data['po_list'] = DB::table('mr_purchase_order as po')->leftJoin('mr_material_color as m', 'po.clr_id', '=', 'm.clr_id')->whereIn('po.mr_order_entry_order_id', collect($data['gate_id_details'])->pluck('order_id')->unique()->all())->selectRaw("po.po_id,CONCAT(po.po_no,' | ',m.clr_name) as po_no")->get();

            // $data['invoice_no'] = collect($data['inspection_data'])->first()->inv_no;
            // $data['clr_name'] = collect($data['inspection_data'])->first()->ref_clr_name;
            $data['type'] = 'success';
            return $data;
        } catch (Exception $e) {
            $data['message'] = $e->getMessage();

            if ($request->wantsJson()) {
                return response()->json($data, 400);
            }

            return $data;
        }
    }

    public function claimRolls(Request $request)
    {
        if (Gate::denies('Claim Roll')) {
            return response()->json(['message' => 'You are not authorized to mark as climed these rolls.'], 403);
        }

        DB::beginTransaction();
        try {
            $operationId = Str::uuid();
            if (!$request->has('unit')) {
                throw new UserDisplayableException("Unit Required!");
            }

            if (!$request->has('rolls')) {
                throw new UserDisplayableException("Rolls Required!");
            }

            if (count($request->rolls) == 0) {
                throw new UserDisplayableException("Rolls Required!");
            }

            $rolls = $request->rolls;

            $this->_checkAlreadyBeenClaimed($rolls);

            // check is there any on st_inventory
            $inventoryRolls = DB::table('mbm_store_inventory.st_inventory as i')
                ->select('i.roll', 'i.order_id', 'i.clr_id', 'i.art_id', 'i.remaining_qty', 'i.qty', 'i.roll_stage', DB::raw("CONCAT_WS('-', i.order_id, i.clr_id, i.art_id, 1) as grp_key"))
                // ->leftJoin('mbm_store_inventory.fabric_color_rolls as f', 'f.roll_no', 'i.roll')
                ->whereIn('i.roll', $rolls)
                ->get();

            // $grpKeyForUniqueStock = $inventoryRolls->pluck('grp_key')->unique()->toArray();

            // // INIRIAL STOCK
            // $initialStocks = DB::table('mbm_store_inventory.st_stocks as s')
            //     ->select(
            //         's.*',
            //         DB::raw("CONCAT_WS('-', s.order_id, s.clr_id, s.art_id, s.item_type) as grp_key")
            //     )
            //     ->whereIn(DB::raw("CONCAT_WS('-', s.order_id, s.clr_id, s.art_id, s.item_type)"), $grpKeyForUniqueStock)
            //     ->where('item_type', StStocks::ITEM_TYPE_FABRIC)
            //     ->get()->keyBy('id');

            // // dd($inventoryRolls);
            // if ($inventoryRolls->count() > 0) {
            //     $inventoryRolls->map(function ($roll) {
            //         if ($roll->remaining_qty != $roll->qty) {
            //             throw new UserDisplayableException("The roll $roll->roll is already in used");
            //         }

            //         switch ($roll->roll_stage) {
            //             case StInventory::ROLL_STAGE_INVENTORY:
            //                 $column = 'qty';
            //                 break;
            //             case StInventory::ROLL_STAGE_STOCK:
            //                 $column = 'stock';
            //                 break;
            //             case StInventory::ROLL_STAGE_LEFTOVER:
            //                 $column = 'leftover_qty';
            //                 break;
            //         }

            //         DB::table("mbm_store_inventory.st_stocks")
            //             ->where('order_id', $roll->order_id)
            //             ->where('clr_id', $roll->clr_id)
            //             ->where('art_id', $roll->art_id)
            //             ->where('item_type', StStocks::ITEM_TYPE_FABRIC)
            //             ->update([
            //                 'receive_qty' => DB::raw("receive_qty - $roll->remaining_qty"),
            //                 $column => DB::raw("$column - $roll->remaining_qty"),
            //             ]);
            //     });

            //     // $inventoryRolls = DB::table('mbm_store_inventory.st_inventory')->whereIn('roll', $rolls)->delete();
            // }

            // // MUTATE STOCK
            // $mutateStocks = DB::table('mbm_store_inventory.st_stocks as s')
            //     ->select(
            //         's.*',
            //         DB::raw("CONCAT_WS('-', s.order_id, s.clr_id, s.art_id, s.item_type) as grp_key")
            //     )
            //     ->whereIn(DB::raw("CONCAT_WS('-', s.order_id, s.clr_id, s.art_id, s.item_type)"), $grpKeyForUniqueStock)
            //     ->where('item_type', StStocks::ITEM_TYPE_FABRIC)
            //     ->get()->keyBy('id');

            // // LOG STOCK CHANGE
            // TableActivityLog::createLog($operationId, StStocks::class, 'Stock', 'Roll', $mutateStocks, $initialStocks, 'id', ['description' => 'Update stock by Claim Operation.']);

            // INITIAL FABRIC COLOR ROLL
            $initialFabricColorRolls = DB::table('mbm_store_inventory.fabric_color_rolls as f')
                ->select('f.*')
                ->whereIn('f.roll_no', $rolls)
                ->get()->keyBy('id');

            // Update the roll type as claimed
            DB::table("mbm_store_inventory.fabric_color_rolls")->whereIn('roll_no', $rolls)->update([
                'roll_type' => FabricColorRoll::FABRIC_CLAIMED
            ]);

            $mutateFabricColorRolls = DB::table('mbm_store_inventory.fabric_color_rolls as f')
                ->select('f.*')
                ->whereIn('f.roll_no', $rolls)
                ->get()->keyBy('id');

            // LOG FABRIC COLOR ROLL CHANGE
            TableActivityLog::createLog($operationId, FabricColorRoll::class, 'Roll', 'Roll', $mutateFabricColorRolls, $initialFabricColorRolls, 'roll_no', ['description' => 'Roll type marked as claimed.']);

            $fabrics = DB::table("mbm_store_inventory.fabric_color_rolls")->select('id', 'gi_id', 'roll_no')->whereIn('roll_no', $rolls)->get();

            $invWithRollKey = $inventoryRolls->keyBy('roll');
            $fabrics->map(function ($roll) use ($invWithRollKey) {
                DB::table('mbm_store_inventory.fabric_roll_claims')->insert([
                    'fcr_id' => $roll->id,
                    'gi_id' => $roll->gi_id,
                    'action_at' => Carbon::now(),
                    'action_by' => auth()->user()->id,
                    'source_stage' => isset($invWithRollKey[$roll->roll_no]) && isset($invWithRollKey[$roll->roll_no]->roll_stage) ? $invWithRollKey[$roll->roll_no]->roll_stage : 0,
                ]);
            });

            // // INITIAL INVENTORY
            // $initialInventoryInfos = DB::table('mbm_store_inventory.st_inventory as i')
            //     ->select('i.*')
            //     ->whereIn('i.roll', $rolls)
            //     ->get()->keyBy('id');

            // DB::table('mbm_store_inventory.st_inventory')->whereIn('roll', $rolls)->delete();

            // // MUTATE INVENTORY
            // $mutateInventoryInfos = DB::table('mbm_store_inventory.st_inventory as i')
            //     ->select('i.*')
            //     ->whereIn('i.roll', $rolls)
            //     ->get()->keyBy('id');

            // // LOG INVENTORY CHANGE
            // TableActivityLog::createLog($operationId, StInventory::class, 'Inventory', 'Roll', $mutateInventoryInfos, $initialInventoryInfos, 'roll', ['description' => 'Deleted as the roll is claimed.']);
            // dd('--');
            DB::commit();

            return response()->json(['message' => 'Roll claim successful!', 'status' => 'success'], 200);
        } catch (Exception $exception) {
            DB::rollBack();

            return response()->json(['message' => $exception->getMessage(), 'status' => 'error'], 400);
        }
    }

    public function deleteRolls(Request $request)
    {
        if (Gate::denies('Delete Roll')) {
            return response()->json(['message' => 'You are not authorized to mark as delete these rolls.'], 403);
        }

        DB::beginTransaction();
        try {
            $operationId = Str::uuid();
            if (!$request->has('unit')) {
                throw new UserDisplayableException("Unit Required!");
            }

            if (!$request->has('rolls')) {
                throw new UserDisplayableException("Rolls Required!");
            }

            if (count($request->rolls) == 0) {
                throw new UserDisplayableException("Rolls Required!");
            }

            $rolls = $request->rolls;

            $this->_checkAlreadyBeenDeleted($rolls);

            // check is there any on st_inventory
            $inventoryRolls = DB::table('mbm_store_inventory.st_inventory as i')
                ->select('i.roll', 'i.order_id', 'i.clr_id', 'i.art_id', 'i.remaining_qty', 'i.qty', 'i.roll_stage')
                // ->leftJoin('mbm_store_inventory.fabric_color_rolls as f', 'f.roll_no', 'i.roll')
                ->whereIn('i.roll', $rolls)
                ->get();

            // dd($inventoryRolls);
            if ($inventoryRolls->count() > 0) {
                throw new UserDisplayableException("You can not delete the inventory rolls");
            }

            $fabricQuery = DB::table("mbm_store_inventory.fabric_color_rolls")->select('*')->whereIn('roll_no', $rolls);

            // INITIAL INFO
            $initialRollInfos = $fabricQuery->get()->keyBy('roll_no');

            $fabrics = $fabricQuery->get();

            $fabrics->map(function ($roll) {
                DB::table('mbm_store_inventory.fabric_roll_deletes')->insert([
                    'fcr_id' => $roll->id,
                    'gi_id' => $roll->gi_id,
                    'action_at' => Carbon::now(),
                    'action_by' => auth()->user()->id,
                    'source_stage' => FabricRollDelete::SOURCE_STAGE_IN_PROCESS,
                ]);
            });

            DB::table("mbm_store_inventory.fabric_color_rolls")->whereIn('roll_no', $rolls)->update([
                'roll_type' => FabricColorRoll::FABRIC_DELETE
            ]);

            $mutateRollInfos = DB::table("mbm_store_inventory.fabric_color_rolls")->select('*')->whereIn('roll_no', $rolls)->get()->keyBy('roll_no');

            // LOG INVENTORY CHANGE
            TableActivityLog::createLog($operationId, FabricColorRoll::class, 'Roll', 'Roll', $mutateRollInfos, $initialRollInfos, 'roll_no', ['description' => 'Roll marked as deleted.']);

            DB::commit();

            return response()->json(['message' => 'Roll delete successful!', 'status' => 'success'], 200);
        } catch (Exception $exception) {
            DB::rollBack();

            return response()->json(['message' => $exception->getMessage(), 'status' => 'error'], 400);
        }
    }

    /**
     * Throwing exception if already been CLAIMED
     *
     * @param array $rolls
     * @throws \App\Exceptions\UserDisplayableException
     * @return void
     */
    private function _checkAlreadyBeenClaimed(array $rolls)
    {
        $existingRolls = DB::table('mbm_store_inventory.fabric_color_rolls')
            ->whereIn('roll_no', $rolls)
            ->where('roll_type', FabricColorRoll::FABRIC_CLAIMED)
            ->pluck('roll_no');

        // Check if any rolls already have roll_type = FabricColorRoll::FABRIC_CLAIMED
        if ($existingRolls->isNotEmpty()) {
            $rollNumbers = implode(', ', $existingRolls->toArray());

            throw new UserDisplayableException("The following rolls already marked as : $rollNumbers claimed");
        }
    }

    /**
     * Throwing exception if already been DELETED
     *
     * @param array $rolls
     * @throws \App\Exceptions\UserDisplayableException
     * @return void
     */
    private function _checkAlreadyBeenDeleted(array $rolls)
    {
        $existingRolls = DB::table('mbm_store_inventory.fabric_color_rolls')
            ->whereIn('roll_no', $rolls)
            ->where('roll_type', FabricColorRoll::FABRIC_DELETE)
            ->pluck('roll_no');

        // Check if any rolls already have roll_type = FabricColorRoll::FABRIC_DELETE
        if ($existingRolls->isNotEmpty()) {
            $rollNumbers = implode(', ', $existingRolls->toArray());

            throw new UserDisplayableException("The following rolls already marked as : $rollNumbers deleted");
        }
    }

    public function transferFromGateInToInventory(Request $request)
    {
        DB::beginTransaction();
        try {
            $operationId = Str::uuid();
            if (!$request->has('unit')) {
                throw new UserDisplayableException("Unit Required!");
            }

            if (!$request->has('rolls')) {
                throw new UserDisplayableException("Rolls Required!");
            }

            if (count($request->rolls) == 0) {
                throw new UserDisplayableException("Rolls Required!");
            }

            $rolls = collect($request->rolls)->pluck('roll_no')->unique()->toArray();

            $this->_checkAlreadyBeenClaimed($rolls);

            // INITIAL INFORMATIONS
            $initialInfos = DB::table("mbm_store_inventory.fabric_color_rolls")->select("*")->whereIn('roll_no', $rolls)->get()->keyBy('roll_no');

            // Update the unit
            DB::table("mbm_store_inventory.fabric_color_rolls")->whereIn('roll_no', $rolls)->update([
                'unit_id' => $request->unit
            ]);

            // MUTATE INFORMATIONS
            $mutateInfos = DB::table("mbm_store_inventory.fabric_color_rolls")->select("*")->whereIn('roll_no', $rolls)->get()->keyBy('roll_no');

            // LOG CHANGES
            TableActivityLog::createLog($operationId, FabricColorRoll::class, 'Roll', 'Roll', $mutateInfos, $initialInfos, 'roll_no', ['description' => 'Transfer roll.']);

            $inserts = [];
            collect($request->rolls)->map(function ($roll) use (&$inserts) {
                // creating an array to store history
                $inserts[] = [
                    'log_name' => 'transfer',
                    'description' => 'transfer from gate in to inventory',
                    'subject_type' => 'App\\Models\\StoreInventory\\FabricColorRoll',
                    'subject_id' => $roll['id'],
                    'causer_type' => 'App\\User',
                    'causer_id' => auth()->user()->id,
                    'properties' => json_encode($roll, true),
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now()
                ];
            });
            // dd($inserts);

            DB::table('activity_log')->insert($inserts); // storing the activity

            DB::commit();

            return response()->json(['message' => 'Roll transfer successful!', 'status' => 'success'], 200);
        } catch (Exception $exception) {
            DB::rollBack();

            return response()->json(['message' => $exception->getMessage(), 'status' => 'error'], 400);
        }
    }

    public function transferToBinWithoutStock(Request $request)
    {
        // dd('ss1');
        DB::beginTransaction();
        try {
            $operationId = Str::uuid();
            $request->ids;

            if (count($request->ids) == 0) {
                throw new UserDisplayableException("Please select some roll.");
            }

            $binId = 11;
            if ($request->unit == 1) {
                $binId = 1;
            } elseif ($request->unit == 2) {
                $binId = 15;
            } elseif ($request->unit == 3) {
                $binId = 557;
            }

            $warehouseId = DB::table("mbm_store_inventory.st_bin as b")->select("b.warehouse_id")->where("b.id", $binId)->get()->first()->warehouse_id;

            $data = DB::table("mbm_store_inventory.fabric_color_rolls as f")
                ->select("f.id", "f.inspection_result_id", "f.roll_no", "g.id as gi_id", "f.gi_details_id", "gid.cm_pi_details_id", "f.aw_clr_id", "f.stl_id", "o.mr_buyer_b_id", "g.challan_no", "o.order_id", "gid.mr_cat_item_id", "gid.pi_uom_id", DB::raw("CASE WHEN f.act_yds > 0 THEN f.act_yds ELSE f.inv_yds END as act_yds"), "pid.mr_supplier_sup_id", "f.art_id", "roll_type")
                ->leftJoin('mbm_store_inventory.gate_in_details AS gid', 'f.gi_details_id', 'gid.id')
                ->leftJoin('mbm_store_inventory.gate_in AS g', 'f.gi_id', 'g.id')
                ->leftJoin("cm_pi_details as pid", "pid.id", "gid.cm_pi_details_id")
                ->leftJoin('mr_order_entry as o', 'o.order_id', "f.order_id")
                ->whereIn("f.id", $request->ids)
                ->get();

            if ($data->pluck('roll_type')->contains('2')) {
                $rollNumbers = implode(', ', $data->pluck('roll_no')->toArray());

                throw new UserDisplayableException("The following rolls already marked as : $rollNumbers");
            }

            $rolls = DB::table("mbm_store_inventory.fabric_color_rolls as f")
                ->select("f.roll_no")
                ->whereIn("f.id", $request->ids)
                ->get()->pluck('roll_no')->unique()->toArray();

            $inserts = [];
            $data->map(function ($d) use ($warehouseId, $binId, $request, &$inserts) {

                $data = [
                    'inspection_id' => $d->inspection_result_id ?? 0,
                    'roll' => $d->roll_no,
                    'item_inspection_id' => $d->id,
                    'ware_house_id' => $warehouseId,
                    'bin_id' => $binId,
                    'gate_in_id' => $d->gi_id,
                    'gate_in_details_id' => $d->gi_details_id,
                    'pi_details_id' => $d->cm_pi_details_id ?? '',
                    'unit_price' => '',
                    'clr_id' => $d->aw_clr_id,
                    'sup_id' => $d->mr_supplier_sup_id,
                    'style_id' => $d->stl_id,
                    'buyer_id' => $d->mr_buyer_b_id,
                    'challan_no' => $d->challan_no,
                    'order_id' => $d->order_id,
                    'item_id' => $d->mr_cat_item_id ?? 23,
                    'uom_id' => $d->pi_uom_id ?? 6,
                    'qty' => $d->act_yds,
                    'stock_qty' => 0,
                    'remaining_qty' => 0,
                    'inspection_type' => 'Fabric',
                    'created_by' => auth()->user()->id,
                    'art_id' => $d->art_id,
                    'unit_id' => $request->unit,
                ];

                $storeData = StInventory::create($data);

                $inserts[] = [
                    'log_name' => 'store',
                    'description' => 'clear from in process',
                    'subject_type' => 'App\\Models\\StoreInventory\\FabricColorRoll',
                    'subject_id' => $d->id,
                    'causer_type' => 'App\\User',
                    'causer_id' => auth()->user()->id,
                    'properties' => json_encode($data, true),
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now()
                ];
            });

            $mutateInventoryInfos = DB::table("mbm_store_inventory.st_inventory as i")
                ->select("i.*")
                ->whereIn("i.roll", $rolls)
                ->get()->keyBy('roll');

            TableActivityLog::createLog($operationId, StInventory::class, 'Inventory', 'Roll', $mutateInventoryInfos, collect([]), 'roll', ['description' => 'Bin with clear inprocess operation.']);

            DB::table('activity_log')->insert($inserts); // storing the activity

            DB::commit();

            return response()->json(["message" => "Your selected roll has been marked as inventory!"]);
        } catch (Exception $ex) {

            DB::rollBack();
            return response()->json(["message" => $ex->getMessage()], 400);
        }
    }

    public function ordRoll(Request $request)
    {
        $data['type'] = 'error';
        try {
            // dd($request->all());
            $report_caregory = $request->report_caregory??'fabric';
            if(isset($request->report_caregory) && $request->report_caregory == 'accessories') {
                $inventoryQuery = DB::table('mbm_store_inventory.st_inventory as inv')
                    ->select(
                        'g.package',
                        'd.id as fab_id',
                        'inv.id',
                        'inv.roll',
                        'inv.acc_code',
                        'inv.order_id',
                        'inv.art_id',
                        'inv.item_id',
                        'inv.clr_id',
                        'inv.qty',
                        'inv.remaining_qty',
                        'inv.roll_stage',
                        'd.shade_id', 'd.tex_id', 'd.brand as thread_brand', 'd.tape_id', 'd.size_id', 'd.size_length',
                        DB::raw('CONCAT(d.order_id,"-",IFNULL(d.garments_qty,0),"-",IFNULL(d.art_id,0),"-",IFNULL(d.po_id,0),"-",IFNULL(d.cnt_id,0),"-",IFNULL(d.clr_id,0),"-",IFNULL(d.size_id,0),"-",IFNULL(d.tape_id,0),"-",IFNULL(d.size,0),"-",IFNULL(d.size_length,0),"-",IFNULL(d.shade_id,0),"-",IFNULL(d.tex_id,0),"-",IFNULL(d.brand,0)) as grp_key'),
                        DB::raw("CASE WHEN inv.roll_stage = 4 THEN true ELSE false END as is_rejected"),
                        DB::raw("CASE WHEN (inv.roll_stage = 1 OR inv.roll_stage = 99 AND inv.remaining_qty > 0) THEN true ELSE false END as is_inventory"),
                        DB::raw("CASE WHEN inv.roll_stage = 2 THEN true ELSE false END as is_stock"),
                        DB::raw("CASE WHEN inv.roll_stage = 3 THEN true ELSE false END as is_leftover"),
                        DB::raw("CASE WHEN inv.roll_stage = 5 THEN true ELSE false END as is_booked"),
                        DB::raw("CASE WHEN inv.roll_stage = 6 THEN true ELSE false END as is_old"),
                        DB::raw("CASE WHEN inv.roll_stage = 99 THEN true ELSE false END as is_issued"),
                    )
                    ->leftJoin('mbm_store_inventory.st_accessories_details as d', 'inv.acc_code', 'd.barcode')
                    ->leftJoin('mbm_store_inventory.gate_in as g', 'g.id', 'inv.gate_in_id');
                    
                // key match
                $inventoryQuery->where(DB::raw('CONCAT(d.order_id,"-",IFNULL(d.garments_qty,0),"-",IFNULL(d.art_id,0),"-",IFNULL(d.po_id,0),"-",IFNULL(d.cnt_id,0),"-",IFNULL(d.clr_id,0),"-",IFNULL(d.size_id,0),"-",IFNULL(d.tape_id,0),"-",IFNULL(d.size,0),"-",IFNULL(d.size_length,0),"-",IFNULL(d.shade_id,0),"-",IFNULL(d.tex_id,0),"-",IFNULL(d.brand,0))'), $request->grp_key);
                // Fetch data
                $getInventory = $inventoryQuery->orderBy('g.package')->get();
            } else {
                $clrId = (int)$request->clr_id ?: ((int)$request->aw_clr_id ?: ((int)$request->clr ?: null));

                $getInitial = DB::table('mbm_store_inventory.fabric_color_rolls as f')
                    ->select(
                        'g.package',
                        DB::raw("-1 as id"),
                        'f.id as fab_id',
                        'f.roll_no as roll',
                        DB::raw("COALESCE(f.order_id, f.gi_order_id) as order_id"),
                        'f.art_id',
                        'f.item_id',
                        DB::raw("f.aw_clr_id as clr_id"),
                        DB::raw("COALESCE(NULLIF(f.act_yds, 0), f.inv_yds) as qty"),
                        DB::raw("COALESCE(NULLIF(f.act_yds, 0), f.inv_yds) as remaining_qty"),
                        'f.sup_roll_no',
                        'f.lot_no',
                        'f.shrinkage_group',
                        DB::raw("CASE WHEN f.relaxation_status = 2 THEN 7 END as roll_stage"),
                        'f.shade',
                        DB::raw('CASE WHEN f.act_width > 0 THEN f.act_width ELSE f.inv_width END as width'),
                        DB::raw("false as is_rejected"),
                        DB::raw("CASE WHEN f.roll_type = 2 THEN true ELSE false END as is_claimed"),
                        DB::raw("false as is_inventory"),
                        DB::raw("false as is_stock"),
                        DB::raw("false as is_leftover"),
                        DB::raw("false as is_booked"),
                        DB::raw("false as is_old"),
                        DB::raw("false as is_issued"),
                        DB::raw("CASE WHEN f.is_liability = 1 THEN true ELSE false END as is_liability"),
                        DB::raw("CASE WHEN f.relaxation_status = 2 THEN true ELSE false END as is_relaxation"),
                        "f.roll_type",

                        // New fields
                        'st_bin.name as bin',
                        'st_warehouse.name as warehouse'
                    )
                    ->leftJoin('mbm_store_inventory.st_inventory as st', 'st.roll', 'f.roll_no')
                    // Conditional Join for Warehouse & Bin
                    ->leftJoin('mbm_store_inventory.st_bin as st_bin', function ($join) {
                        $join->on('st_bin.id', '=', 'f.bin_id')
                            ->whereNotNull('f.bin_id');           // Only join if bin_id exists
                    })
                    ->leftJoin('mbm_store_inventory.st_warehouse as st_warehouse', function ($join) {
                        $join->on('st_warehouse.id', '=', DB::raw('COALESCE(f.warehouse_id, st_bin.warehouse_id)'));
                    })
                    ->leftJoin('mbm_store_inventory.gate_in as g', 'g.id', 'f.gi_id')
                    ->whereNull('st.roll')
                    ->where('f.item_id', $request->item_id)
                    ->when($request->gi_ids && count($request->gi_ids) > 0, function ($q) use ($request) {
                        $q->whereIn("g.id", $request->gi_ids);
                    })
                    ->where(DB::raw("COALESCE(f.order_id, f.gi_order_id)"), (int)$request->order_id)
                    ->whereIn('f.unit_id', $request->units)
                    ->whereIn('f.roll_type', [1, 3])
                    ->when($clrId, function($q) use ($clrId) {
                        $q->where('f.aw_clr_id', $clrId);
                    }, function ($q) {
                        $q->whereNull('f.aw_clr_id');
                    })
                    ->when((int)$request->art_id > 0, function ($q) use ($request) {
                        $q->where('f.art_id', (int)$request->art_id);
                    }, function ($q) {
                        $q->where(function ($_q) {
                            $_q->whereNull('f.art_id')->orWhere('f.art_id', 0);
                        });
                    })->orderBy('g.package')->get();

                $getInventory = DB::table('mbm_store_inventory.st_inventory as inv')
                    ->select(
                        'g.package',
                        'inv.id',
                        'fab.id as fab_id',
                        'inv.roll',
                        'inv.order_id',
                        'inv.art_id',
                        'inv.item_id',
                        'inv.clr_id',
                        'inv.qty',
                        'inv.remaining_qty',
                        'fab.sup_roll_no',
                        'fab.lot_no',
                        'fab.shrinkage_group',
                        DB::raw("CASE WHEN fab.relaxation_status = 2 and inv.roll_stage IN (1,2,3) THEN 7 ELSE inv.roll_stage END as roll_stage"),
                        // 'inv.roll_stage',
                        'fab.shade',
                        DB::raw('CASE WHEN fab.act_width > 0 THEN fab.act_width ELSE fab.inv_width END as width'),
                        DB::raw("CASE WHEN inv.roll_stage = 4 THEN true ELSE false END as is_rejected"),
                        DB::raw("CASE WHEN fab.roll_type = 2 THEN true ELSE false END as is_claimed"),
                        DB::raw("CASE WHEN (inv.roll_stage = 1 OR inv.roll_stage = 99 AND inv.remaining_qty > 0) THEN true ELSE false END as is_inventory"),
                        DB::raw("CASE WHEN inv.roll_stage = 2 THEN true ELSE false END as is_stock"),
                        DB::raw("CASE WHEN inv.roll_stage = 3 THEN true ELSE false END as is_leftover"),
                        DB::raw("CASE WHEN inv.roll_stage = 5 THEN true ELSE false END as is_booked"),
                        DB::raw("CASE WHEN inv.roll_stage = 6 THEN true ELSE false END as is_old"),
                        DB::raw("CASE WHEN inv.roll_stage = 99 THEN true ELSE false END as is_issued"),
                        DB::raw("CASE WHEN fab.is_liability = 1 THEN true ELSE false END as is_liability"),
                        DB::raw("CASE WHEN fab.relaxation_status = 2 & inv.roll_stage IN (1,2,3) THEN true ELSE false END as is_relaxation"),
                        "fab.roll_type",

                        // New fields
                        'st_bin.name as bin',
                        'st_warehouse.name as warehouse'
                    )
                    ->leftJoin('mbm_store_inventory.fabric_color_rolls as fab', 'inv.roll', 'fab.roll_no')
                    // Conditional Join for Warehouse & Bin
                    ->leftJoin('mbm_store_inventory.st_bin as st_bin', function ($join) {
                        $join->on('st_bin.id', '=', 'fab.bin_id')
                            ->whereNotNull('fab.bin_id');           // Only join if bin_id exists
                    })
                    ->leftJoin('mbm_store_inventory.st_warehouse as st_warehouse', function ($join) {
                        $join->on('st_warehouse.id', '=', DB::raw('COALESCE(fab.warehouse_id, st_bin.warehouse_id)'));
                    })
                    ->leftJoin('mbm_store_inventory.gate_in as g', 'g.id', 'inv.gate_in_id')
                    ->whereIn('fab.roll_type', [1, 3])
                    ->where('inv.inspection_type', 'Fabric')
                    ->where('inv.item_id', $request->item_id)
                    ->when($request->gi_ids && count($request->gi_ids) > 0, function ($q) use ($request) {
                        $q->whereIn("g.id", $request->gi_ids);
                    })
                    ->where('inv.order_id', (int)$request->order_id)
                    ->whereIn('inv.unit_id', $request->units)
                    ->when($clrId, function($q) use ($clrId) {
                        $q->where('inv.clr_id', $clrId);
                    }, function ($q) {
                        $q->whereNull('inv.clr_id');
                    })
                    ->when((int)$request->art_id > 0, function ($q) use ($request) {
                        $q->where('inv.art_id', (int)$request->art_id);
                    }, function ($q) {
                        $q->where(function ($_q) {
                            $_q->whereNull('inv.art_id')->orWhere('inv.art_id', 0);
                        });
                    })->orderBy('g.package')->get();

                    $getInventory = $getInitial
                                ->concat($getInventory)
                                ->values();
            }
            
            $packages = null_clean_array($getInventory->pluck('package')->unique()->toArray());
            $data['packages'] = implode(', ', $packages);

            if (count($getInventory) > 0) {
                $items = item_by_id();
                $colors = material_color_by_id();
                $articles = article_by_id();
                $shades = thread_shade_by_id();
                $texs = thread_tex_by_id();
                $thread_brands = thread_brand_by_id();
                $tapes = tape_color_by_id();
                $sizes = size_by_id();
                $getInventory = collect($getInventory)->map(function ($q) use ($report_caregory, $items, $colors, $articles, $shades, $texs, $tapes, $sizes, $thread_brands) {
                    $clr_name = '';
                    if ($q->clr_id != null && $q->clr_id != '') {
                        $clr = $colors[$q->clr_id]->clr_name ?? '';
                        $clrAdd = ' | ' . $colors[$q->clr_id]->clr_addt_name ?? '';
                        $clr_name =  rtrim($clr . $clrAdd, ' | ');
                    }
                    $q->clr_name = $clr_name;
                    $q->art_name = !empty($q->art_id) ? $articles[$q->art_id]->art_name : '';
                    $q->item_name = $items[$q->item_id]->item_name ?? 'Fabric';
                    // if ($q->roll_type == 2) {
                    //     $q->stage_name = 'claim';
                    // } else
                    if ($q->roll_stage == 1 || ($q->roll_stage == 99 && $q->remaining_qty > 0)) {
                        $q->stage_name = 'inventory';
                    } elseif ($q->roll_stage == 2) {
                        $q->stage_name = 'stock';
                    } elseif ($q->roll_stage == 3) {
                        $q->stage_name = 'leftover';
                    } elseif ($q->roll_stage == 99) {
                        $q->stage_name = 'issued';
                    } elseif ($q->roll_stage == 4) {
                        $q->stage_name = 'reject';
                    } elseif ($q->roll_stage == 5) {
                        $q->stage_name = 'booked';
                    } elseif ($q->roll_stage == 6) {
                        $q->stage_name = 'old';
                    } elseif ($q->roll_stage == 7) {
                        $q->stage_name = 'relaxation';
                    }
                    if($report_caregory == 'accessories') {
                        $shade_name = $q->shade_id !=null?', #Shade: '.$shades[$q->shade_id]->shade_name:'';
                        $tex_name = $q->tex_id !=null?', #Tex: '.$texs[$q->tex_id]->tex_name:'';
                        $q->thread_brand = $q->thread_brand !=null?', #Brand: '.$thread_brands[$q->thread_brand]->name:'';
                        $tape_name = $q->tape_id !=null?', #Tape: '.$tapes[$q->tape_id]->tape_color:'';
                        $size_name = $q->size_id !=null?', #Size: '.($sizes[$q->size_id]->mr_product_pallete_name??''):'';
                        $size_length = $q->size_length !=null?', #Length: '.$q->size_length:'';
                        $description = $size_name.$tape_name.$size_length.$shade_name.$q->thread_brand.$tex_name;
                        $q->description = ltrim($description, ', #');
                    }
                    return $q;
                })->groupBy('stage_name', true)->all();
            }

            if (!isset($getInventory['claim'])) {
                $getInventory['claim'] = [];
            }

            if (!isset($getInventory['inventory'])) {
                $getInventory['inventory'] = [];
            }
            if (!isset($getInventory['stock'])) {
                $getInventory['stock'] = [];
            }
            if (!isset($getInventory['leftover'])) {
                $getInventory['leftover'] = [];
            }
            if (!isset($getInventory['relaxation'])) {
                $getInventory['relaxation'] = [];
            }

            $getSummary = collect($getInventory)->map(function ($q) {
                return [
                    'total_qty' => collect($q)->sum('qty') ?? 0,
                    'total_remaining_qty' => collect($q)->sum('remaining_qty') ?? 0,
                ];
            });

            $data['values'] = collect($getInventory)->map(function ($stage) {
                return collect($stage)->values()->toArray();
            })->toArray();
            $data['summary'] = $getSummary;
            // $data['fields'] = $request->all();
            $data['type'] = 'success';
        } catch (Exception $e) {
            $data['message'] = $e->getMessage();
        }
        // dd($data);
        return response()->json($data);
    }

    public function ordClrRoll(Request $request)
    {
        // dd($request->all());
        $data['type'] = 'error';
        try {
            $minQty = $request->order_consumption??0.1;
            $inventoryQuery = DB::table('mbm_store_inventory.st_inventory as inv')
                ->select('g.package', 'inv.id', 'fab.id as fab_id', 'inv.roll', 'inv.order_id', 'inv.art_id', 'inv.item_id', 'inv.clr_id', 'inv.qty', 'inv.laysheet_remaining_qty as remaining_qty', 'fab.sup_roll_no', 'fab.lot_no', 'fab.shrinkage_group', 'inv.roll_stage', 'fab.shade', DB::raw('CASE WHEN fab.act_width > 0 THEN fab.act_width ELSE fab.inv_width END as width'))
                ->leftJoin('mbm_store_inventory.fabric_color_rolls as fab', 'inv.roll', 'fab.roll_no')
                ->leftJoin('mbm_store_inventory.gate_in as g', 'g.id', 'inv.gate_in_id')
                // ->where('inv.roll_stage', $request->roll_stage)
                ->whereIn('inv.order_id', $request->ord_ids)
                ->where('inv.laysheet_remaining_qty', '>=', $minQty)
                ->where('inv.inspection_type', 'Fabric');
            if ($request->clr_ids > 0) {
                $inventoryQuery->where('inv.clr_id', $request->clr_ids);
            }
            $getInventory = $inventoryQuery->orderBy('inv.laysheet_remaining_qty', 'asc')->get();

            if (count($getInventory) > 0) {
                $items = item_by_id();
                $colors = material_color_by_id();
                $articles = article_by_id();
                $getInventory = collect($getInventory)->map(function ($q) use ($items, $colors, $articles) {
                    $clr_name = '';
                    if ($q->clr_id != null && $q->clr_id != '') {
                        $clr = $colors[$q->clr_id]->clr_name ?? '';
                        $clrAdd = ' | ' . $colors[$q->clr_id]->clr_addt_name ?? '';
                        $clr_name =  rtrim($clr . $clrAdd, ' | ');
                    }
                    $q->clr_name = $clr_name;
                    $q->art_name = $q->art_id != null ? $articles[$q->art_id]->art_name : '';
                    $q->item_name = $items[$q->item_id]->item_name ?? 'Fabric';
                    if ($q->roll_stage == 1) {
                        $q->stage_name = 'inventory';
                    } elseif ($q->roll_stage == 2) {
                        $q->stage_name = 'stock';
                    } else {
                        $q->stage_name = 'leftover';
                    }
                    return $q;
                })->all();
            }
            $getSummary = [
                'total_qty' => collect($getInventory)->sum('qty') ?? 0,
                'total_remaining_qty' => collect($getInventory)->sum('remaining_qty') ?? 0,
            ];
            $data['summary'] = $getSummary;
            $data['values'] = $getInventory;
            $data['type'] = 'success';
        } catch (Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    /**
     * Get style id by order_id
     * @param int $orderId
     * @return mixed
     */
    private function _getStyleIdByOrderId(int $orderId)
    {
        $res = DB::table("mr_order_entry")->select("mr_style_stl_id")->where("order_id", $orderId)->first();

        return !is_null($res) && isset($res->mr_style_stl_id) ? $res->mr_style_stl_id : NULL;
    }

    /**
     * Get style id by order_id
     * @param int $orderId
     * @return mixed
     */
    private function _getBuyerIdByOrderId(int $orderId)
    {
        $res = DB::table("mr_order_entry")->select("mr_buyer_b_id")->where("order_id", $orderId)->first();

        return !is_null($res) && isset($res->mr_buyer_b_id) ? $res->mr_buyer_b_id : NULL;
    }

    public function orderChange(Request $req)
    {
        // dd($req->all());
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $operationId = Str::uuid();
            $inventory = $req->inventory;
            $stock = $req->stock;
            $leftover = $req->leftover;
            $data = $req->data;
            $clr_id = $data['clr_id'] ? $data['clr_id'] : $data['stl_clr_id'];
            if($clr_id == null) {
                $data['message'] = 'color not select!';
                return $data;
            }
            $item = $data['item']??null;
            if($item == null) {
                $data['message'] = 'item not select!';
                return $data;
            }
            $order = $data['order'];
            $order_id = $order['order_id'];
            $combine_array = array_merge($inventory, $stock, $leftover);
            $rolls = collect($combine_array)->pluck('roll')->toArray();

            // dd($order, $order_id, $clr_id, $item, $rolls);

            $this->laysheetRolls = DB::table('mbm_production.laysheet_rolls')->whereIn('roll_no', $rolls)->distinct()->pluck('roll_no')->toArray();
            
            $stInventoryBeforeUpdateData = StInventory::whereIn('roll', $rolls)->lockForUpdate()->get()->keyBy('roll');
            $beforeSnapshotstInventoryBeforeUpdateData = $stInventoryBeforeUpdateData->map(fn($m) => clone $m)->keyBy('roll');
            $fabricColorRollsBeforeUpdateData = FabricColorRoll::whereIn('roll_no', $rolls)->lockForUpdate()->get()->keyBy('roll_no');
            $beforeSnapshotfabricColorRollsBeforeUpdateData = $fabricColorRollsBeforeUpdateData->map(fn($m) => clone $m)->keyBy('roll_no');
            $newRolls = [];
            foreach($stInventoryBeforeUpdateData as $roll_no => $stInv){
                if($stInv->remaining_qty <= 0){
                    continue;
                }
                if(in_array($roll_no, $this->laysheetRolls) || $stInv->buyer_id != $order['mr_buyer_b_id'] || $stInv->issued_qty > 0){
                    $new_roll_no = (int) ($roll_no . '01');
                    if(StInventory::where('roll',$new_roll_no)->exists())
                    {
                        $new_roll_no = (int) ($new_roll_no.'011');
                    }
                    $newRolls[] = $new_roll_no;
                    $new_stInv = $stInv->replicate();
                    $new_stInv->order_id = $order_id;
                    $new_stInv->clr_id = $clr_id['clr_id'];
                    $new_stInv->item_id = $item['item_id'];
                    $new_stInv->bom_id = $item['bom_id'];
                    $new_stInv->roll = $new_roll_no;
                    $new_stInv->qty = $stInv->remaining_qty;
                    $new_stInv->remaining_qty = $stInv->remaining_qty;
                    $new_stInv->issued_qty = 0;
                    $new_stInv->laysheet_remaining_qty = null;
                    $new_stInv->laysheet_status = 0;
                    $new_stInv->created_at = now();
                    $new_stInv->created_by = auth()->user()->id;
                    $new_stInv->save();

                    $fcrData = $fabricColorRollsBeforeUpdateData[$roll_no] ?? null;
                    if($fcrData){

                        $new_fcr = $fcrData->replicate();
                        $new_fcr->roll_no = $new_roll_no;
                        $new_fcr->inv_yds = $stInv->remaining_qty;
                        $new_fcr->act_yds = $stInv->remaining_qty;
                        $new_fcr->inv_mtr = round($new_fcr->inv_yds * 0.9144,2);
                        $new_fcr->ref_inv_yds = $fcrData->inv_yds;
                        $new_fcr->ref_act_yds = $fcrData->act_yds;
                        $new_fcr->ref_fcr_id = $fcrData->id;
                        $new_fcr->order_id = $order_id;
                        $new_fcr->aw_clr_id = $clr_id['clr_id'];
                        $new_fcr->aw_clr_name = $clr_id['color_name'];
                        $new_fcr->aw_clr_addt_name = $clr_id['clr_addt_name'];
                        $new_fcr->assign_bom_id = $item['bom_id'];
                        $new_fcr->assign_datetime = DB::raw("CASE WHEN gi_order_id <> {$order_id} THEN NOW() ELSE assign_datetime END");
                        $new_fcr->created_at = now();
                        $new_fcr->created_by = auth()->user()->id;
                        $new_fcr->save();
                        if(!in_array($roll_no, $this->laysheetRolls) && $stInv->buyer_id != $order['mr_buyer_b_id']){
                            $fcrData->inv_yds = 0;
                            $fcrData->act_yds = 0;
                            $fcrData->inv_mtr = 0;
                            $fcrData->save();
                        }else{
                            $fcrData->inv_yds = $stInv->issued_qty;
                            $fcrData->act_yds = $stInv->issued_qty;
                            $fcrData->inv_mtr = round($fcrData->inv_yds * 0.9144,2);
                            $fcrData->save();
                        }
                    }

                    if(!in_array($roll_no, $this->laysheetRolls) && $stInv->buyer_id != $order['mr_buyer_b_id']){
                        $stInv->qty = 0;
                        $stInv->remaining_qty = 0;
                        $stInv->issued_qty = 0;
                        $stInv->laysheet_remaining_qty = null;
                        $stInv->laysheet_status = 0;
                        $stInv->save();
                    }else{
                        $stInv->qty = $stInv->issued_qty;
                        $stInv->remaining_qty = 0;
                        $stInv->save();
                    }
                }else{
                    $stInv->update([
                        'order_id' => $order_id,
                        'clr_id' => $clr_id['clr_id'],
                        'item_id' => $item['item_id'],
                        'bom_id' => $item['bom_id'],
                        'updated_at' => now(),
                        'updated_by' => auth()->user()->id
                    ]);

                    $fcrData = $fabricColorRollsBeforeUpdateData[$roll_no] ?? null;
                    if($fcrData){
                        $fcrData->update([
                            'order_id'         => $order_id,
                            'aw_clr_id'        => $clr_id['clr_id'],
                            'aw_clr_name'      => $clr_id['color_name'],
                            'aw_clr_addt_name' => $clr_id['clr_addt_name'],
                            'assign_bom_id'    => $item['bom_id'],
                            'assign_datetime'  => DB::raw("CASE WHEN gi_order_id <> {$order_id} THEN NOW() ELSE assign_datetime END"),
                            'updated_at'       => now(),
                            'updated_by'       => auth()->user()->id,
                        ]);
                    }
                }
            }

            $stInventoryAfterUpdateData = StInventory::whereIn('roll', $rolls)->lockForUpdate()->get()->keyBy('roll');
            $fabricColorRollsAfterUpdateData = FabricColorRoll::whereIn('roll_no', $rolls)->lockForUpdate()->get()->keyBy('roll_no');
            TableActivityLog::createLog($operationId, StInventory::class, 'Roll', 'Roll', $stInventoryAfterUpdateData, $beforeSnapshotstInventoryBeforeUpdateData, 'roll', ['description' => 'StInventory updated by Order Change']);
            TableActivityLog::createLog($operationId, FabricColorRoll::class, 'Roll', 'Roll', $fabricColorRollsAfterUpdateData, $beforeSnapshotfabricColorRollsBeforeUpdateData, 'roll_no', ['description' => 'FabricColorRoll updated by Order Change']);
            
            $stInventoryNewRollData = StInventory::whereIn('roll', $newRolls)->lockForUpdate()->get()->keyBy('roll');
            $fabricColorRollsNewRollData = FabricColorRoll::whereIn('roll_no', $newRolls)->lockForUpdate()->get()->keyBy('roll_no');
            TableActivityLog::createLog($operationId, StInventory::class, 'Roll', 'Roll', $stInventoryNewRollData, [], 'roll', ['description' => 'StInventory created by Order Change']);
            TableActivityLog::createLog($operationId, FabricColorRoll::class, 'Roll', 'Roll', $fabricColorRollsNewRollData, [], 'roll_no', ['description' => 'FabricColorRoll created by Order Change']);
            
            
            // $inventoryBeforeUpdate = DB::table('mbm_store_inventory.st_inventory')->whereIn('roll', $rolls)->get();

            // $initialData = DB::table('mbm_store_inventory.st_inventory as i')
            //     ->select('i.*', 'f.aw_clr_id', 'f.is_liability', 'f.roll_type', 'f.roll_no', 'f.inv_yds', 'f.shade', 'f.shrinkage_group', 'o.mr_buyer_b_id')
            //     ->leftJoin('mr_order_entry as o', 'o.order_id', 'i.order_id')
            //     ->leftJoin('mbm_store_inventory.fabric_color_rolls as f', 'f.roll_no', 'i.roll')
            //     ->whereIn('i.roll', $rolls)
            //     ->get();

            // $fabricRollBeforeUpdate = FabricColorRoll::whereIn('roll_no', $rolls)->lockForUpdate()->get();

            

            // foreach($fabricRollBeforeUpdate as $roll_no => $fcr)
            // {
            //     if(in_array($fcr->roll_no, $this->laysheetRolls)){
            //         $new_fcr = $fcr->replicate();
            //         $new_fcr->order_id = $order_id;
            //         $new_fcr->aw_clr_id = $clr_id['clr_id'];
            //         $new_fcr->aw_clr_name = $clr_id['color_name'];
            //         $new_fcr->aw_clr_addt_name = $clr_id['clr_addt_name'];
            //         $new_fcr->assign_bom_id = $item['bom_id'];
            //         $new_fcr->assign_datetime = DB::raw("CASE WHEN gi_order_id <> {$order_id} THEN NOW() ELSE assign_datetime END");
            //         $new_fcr->created_at = now();
            //         $new_fcr->created_by = auth()->user()->id;

            //         $new_fcr->save();
            //     }else{
            //         $fcr->update([
            //             'order_id'         => $order_id,
            //             'aw_clr_id'        => $clr_id['clr_id'],
            //             'aw_clr_name'      => $clr_id['color_name'],
            //             'aw_clr_addt_name' => $clr_id['clr_addt_name'],
            //             'assign_bom_id'    => $item['bom_id'],
            //             'assign_datetime'  => DB::raw("CASE WHEN gi_order_id <> {$order_id} THEN NOW() ELSE assign_datetime END"),
            //             'updated_at'       => now(),
            //             'updated_by'       => auth()->user()->id,
            //         ]);
            //     }
            // }
            
            // $fabricRollAfterUpdate = DB::table('mbm_store_inventory.fabric_color_rolls')->whereIn('roll_no', $rolls)->get()->keyBy('roll_no');
            // TableActivityLog::createLog($operationId, FabricColorRoll::class, 'Roll', 'Roll', $fabricRollAfterUpdate, $fabricRollBeforeUpdate, 'roll_no', ['description' => 'FabricColorRoll updated by Order Change']);
            
            // foreach($inventoryBeforeUpdate as $beforeUpdateFtc){
            //     $stk = DB::table('mbm_store_inventory.st_stocks')
            //     ->where('order_id', $beforeUpdateFtc->order_id)
            //     ->where('clr_id', $beforeUpdateFtc->clr_id)
            //     ->where('art_id', $beforeUpdateFtc->art_id)
            //     ->where('item_id', $beforeUpdateFtc->item_id)
            //     ->where('unit_id', $beforeUpdateFtc->unit_id)
            //     ->first();
            //     if($stk){
            //         $update_content = [
            //             'updated_at' => now(),
            //             'updated_by' => auth()->user()->id
            //         ];
            //         switch ($beforeUpdateFtc->roll_stage) {
            //             case 1:
            //                 $update_content['qty'] = $stk->qty - $beforeUpdateFtc->remaining_qty;
            //                 break;
            //             case 2:
            //                 $update_content['stock'] = $stk->stock - $beforeUpdateFtc->remaining_qty;
            //                 break;
            //             case 3:
            //                 $update_content['leftover_qty'] = $stk->leftover_qty - $beforeUpdateFtc->remaining_qty;
            //                 break;
            //         }                    

            //         $beforeUpdateData = DB::table('mbm_store_inventory.st_stocks')->where('id', $stk->id)->get()->keyBy('id');
            //         DB::table('mbm_store_inventory.st_stocks')->where('id', $stk->id)->update($update_content);
            //         $afterUpdateData = DB::table('mbm_store_inventory.st_stocks')->where('id', $stk->id)->get()->keyBy('id');
            //         TableActivityLog::createLog($operationId, StStocks::class, 'Stock', 'Roll', $afterUpdateData, $beforeUpdateData, 'id', ['description' => 'Stock updated by Order Change']);

            //     }
            // }

            // $inventoryBeforeUpdateData = $inventoryBeforeUpdate->keyBy('roll');

            // DB::table('mbm_store_inventory.st_inventory')->whereIn('roll', $rolls)->update([
            //     'order_id' => $order_id,
            //     'clr_id' => $clr_id['clr_id'],
            //     'item_id' => $item['item_id'],
            //     'bom_id' => $item['bom_id'],
            //     'updated_at' => now(),
            //     'updated_by' => auth()->user()->id
            // ]);

            // $inventoryAfterUpdate = DB::table('mbm_store_inventory.st_inventory')->whereIn('roll', $rolls)->get();
            // foreach($inventoryAfterUpdate as $afterUpdateFtc){
            //     $stk = DB::table('mbm_store_inventory.st_stocks')
            //     ->where('order_id', $afterUpdateFtc->order_id)
            //     ->where('clr_id', $afterUpdateFtc->clr_id)
            //     ->where('art_id', $afterUpdateFtc->art_id)
            //     ->where('item_id', $afterUpdateFtc->item_id)
            //     ->where('unit_id', $afterUpdateFtc->unit_id)
            //     ->first();
            //     if($stk){
            //         $update_content = [
            //             'updated_at' => now(),
            //             'updated_by' => auth()->user()->id
            //         ];
            //         switch ($afterUpdateFtc->roll_stage) {
            //             case 1:
            //                 $update_content['qty'] = $stk->qty + $afterUpdateFtc->remaining_qty;
            //                 break;
            //             case 2:
            //                 $update_content['stock'] = $stk->stock + $afterUpdateFtc->remaining_qty;
            //                 break;
            //             case 3:
            //                 $update_content['leftover_qty'] = $stk->leftover_qty + $afterUpdateFtc->remaining_qty;
            //                 break;
            //         }

            //         $beforeUpdateData = DB::table('mbm_store_inventory.st_stocks')->where('id', $stk->id)->get()->keyBy('id');
            //         DB::table('mbm_store_inventory.st_stocks')->where('id', $stk->id)->update($update_content);
            //         $afterUpdateData = DB::table('mbm_store_inventory.st_stocks')->where('id', $stk->id)->get()->keyBy('id');
            //         TableActivityLog::createLog($operationId, StStocks::class, 'Stock', 'Roll', $afterUpdateData, $beforeUpdateData, 'id', ['description' => 'Stock updated by Order Change.']);
            //     } else {
            //         //create stock
            //         $item_type = NULL;
            //         if($afterUpdateFtc->inspection_type == 'Fabric'){
            //             $item_type = 1;
            //         } else if($afterUpdateFtc->inspection_type == 'Accessories'){
            //             $item_type = 2;
            //         }

            //         $content = [
            //             'order_id' => $afterUpdateFtc->order_id,
            //             'clr_id' => $afterUpdateFtc->clr_id,
            //             'art_id' => $afterUpdateFtc->art_id,
            //             'item_id' => $afterUpdateFtc->item_id,
            //             'unit_id' => $afterUpdateFtc->unit_id,
            //             'qty' => $afterUpdateFtc->roll_stage === 1 ? $afterUpdateFtc->remaining_qty : 0,
            //             'stock' => $afterUpdateFtc->roll_stage === 2 ? $afterUpdateFtc->remaining_qty : 0,
            //             'leftover_qty' => $afterUpdateFtc->roll_stage === 3 ? $afterUpdateFtc->remaining_qty : 0,
            //             'uom_id' => $afterUpdateFtc->uom_id,
            //             'item_type' => $item_type,
            //             'bin_id' => $afterUpdateFtc->bin_id,
            //             'created_at' => now(),
            //             'created_by' => auth()->user()->id
            //         ];

            //         DB::table('mbm_store_inventory.st_stocks')->insert($content);
            //     }
            // }

            // $mutateData = DB::table('mbm_store_inventory.st_inventory as i')
            //     ->select('i.*', 'f.aw_clr_id', 'f.is_liability', 'f.roll_type', 'f.roll_no', 'f.inv_yds', 'f.shade', 'f.shrinkage_group', 'o.mr_buyer_b_id')
            //     ->leftJoin('mr_order_entry as o', 'o.order_id', 'i.order_id')
            //     ->leftJoin('mbm_store_inventory.fabric_color_rolls as f', 'f.roll_no', 'i.roll')
            //     ->whereIn('i.roll', $rolls)
            //     ->get();

            // $colors = material_color_by_id();

            // \RollTracker::orderChange($operationId, $initialData->toArray(), $mutateData->toArray(), $this->_rollCreationCallback($colors));

            // $inventoryAfterUpdateData = $inventoryAfterUpdate->keyBy('roll');
            // TableActivityLog::createLog($operationId, StInventory::class, 'Inventory', 'Roll', $inventoryAfterUpdateData, $inventoryBeforeUpdateData, 'roll', ['description' => 'Inventory updated by Order Change.']);

            // dd('ok');
            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Roll Order Successfully Updated!';
            return response()->json($data);
        } catch (\Exception $e) {
            DB::rollBack();
            $data['message'] = $e->getMessage();
            return response()->json($data, 400);
        }
    }

    /**
     * This callback function will be called when a roll's buyer has changed during order change.
     * It will create a new roll with modified roll number and update the necessary tables.
     * 
     * @param array $colors
     * @return \Closure
     */
    public function _rollCreationCallback($colors)
    {
        return function ($prev, $next) use ($colors) {
            $originalRoll = $prev->roll; // previous roll number
            
            // Find the reference row as reference
            $reference = DB::table('mbm_store_inventory.st_inventory')
                ->where('roll', $originalRoll)
                ->first();

            // Get the original prefix (first 2 digits) and subtract 10
            $originalPrefix = (int) substr($originalRoll, 0, 2); // e.g., '25' -> 25, '24' -> 24
            $newPrefixInt = $originalPrefix - 10; // 25 -> 15, 24 -> 14

            // Optional: Validate the result (e.g., must be between 10-99 or specific values)
            if ($newPrefixInt < 10 || $newPrefixInt > 99) {
                throw new \Exception("Invalid new prefix after subtraction: {$newPrefixInt}");
            }

            // Convert back to 2-digit string (e.g., 15 -> '15')
            $newPrefix = sprintf('%02d', $newPrefixInt);

            // Build the new roll by replacing the prefix
            $newRoll = $newPrefix . substr($originalRoll, 2);

            // Create the new row (copy relevant fields)
            $newData = (array) $reference;
            
            unset($newData['id']); // Remove auto-increment ID to avoid duplicate

            $newData['roll'] = $newRoll;
            $newData['qty'] = $reference->remaining_qty;
            $newData['remaining_qty'] = $reference->remaining_qty;
            $newData['order_id'] = $next->order_id;
            $newData['clr_id'] = $next->clr_id;
            $newData['created_at'] = Carbon::now();
            $newData['updated_at'] = Carbon::now();
            $newData['created_by'] = auth()->user()->id;
            $newData['updated_by'] = auth()->user()->id;

            // NEW ROLL INSERTED
            DB::table('mbm_store_inventory.st_inventory')->insert($newData);

            // Update the reference row's remaining_qty to 0
            DB::table('mbm_store_inventory.st_inventory')
                ->where('roll', $originalRoll)
                ->update([
                    'order_id'      => $prev->order_id,
                    'clr_id'        => $prev->clr_id,
                    'remaining_qty' => 0,
                    'updated_at'    => now(),
                    'updated_by'    => auth()->user()->id
                ]);

            // performing operation with fabric_color_rolls
            $fabricReference = DB::table('mbm_store_inventory.fabric_color_rolls')
                ->where('roll_no', $originalRoll)
                ->first();

            if ($fabricReference) {
                // Clone all columns from the reference row
                $newFabricData = (array) $fabricReference;

                // Remove primary key if exists (usually 'id')
                unset($newFabricData['id']);

                // Update specific fields for the new row
                $newFabricData['roll_no']           = $newRoll;
                $newFabricData['inv_yds']           = $reference->remaining_qty; // Yards from new inventory
                $newFabricData['inv_mtr']           = round($reference->remaining_qty * 0.9144, 4); // Meters: yards * 0.9144
                $newFabricData['prev_order_id']     = $reference->order_id; // link the source order_id, e.g. if new assigned order is CENTRIC and previous was LEVIS, then this field will have LEVIS order id
                $newFabricData['prev_roll_no']      = $originalRoll;        // as the buyer has been changed due to order change and we created here new roll, so we keep the previous roll no
                $newFabricData['order_id']          = $next->order_id;         // New order_id (from new inventory row)
                $newFabricData['aw_clr_id']         = $next->clr_id;
                $newFabricData['aw_clr_name']       = $colors[$next->clr_id]->clr_name;           // New color name
                $newFabricData['aw_clr_addt_name']  = $colors[$next->clr_id]->clr_addt_name; // New color additional name
                // Optional: Update timestamps
                $newFabricData['created_at']        = Carbon::now();
                $newFabricData['updated_at']        = Carbon::now();

                // Insert the new row
                DB::table('mbm_store_inventory.fabric_color_rolls')->insert($newFabricData);
            }

            DB::table('mbm_store_inventory.fabric_color_rolls')
                ->where('roll_no', $originalRoll)
                ->update([
                    'next_roll_no'      => $newRoll, // link to the new roll to the previous roll
                    'next_order_id'     => $next->order_id, // link to the new order id to the previous roll
                    'order_id'          => $prev->order_id, // as the order id already changed earlier outside the callback, so we set it back to previous
                    'aw_clr_id'         => $prev->clr_id, // as the color id already changed earlier outside the callback, so we set it back to previous
                    'aw_clr_name'       => $colors[$prev->clr_id]->clr_name ?? null, // update the color name back to previous
                    'aw_clr_addt_name'  => $colors[$prev->clr_id]->clr_addt_name ?? null, // update the color addt name back to previous
                    'updated_at'        => DB::raw('NOW()')
                ]);
        };
    }

    public function ordRollUpdate(Request $request)
    {
        // dd($request->all());
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $stData = $request->roll_info['data'];
            $fields = $request->roll_info['fields'];
            $wFields = $request->fields;
            // dd($fields['clr_id']);
            $clrId = null;
            if (isset($fields['clr_id'])) {
                $clrId = $fields['clr_id'];
            }
            if (isset($fields['aw_clr_id'])) {
                $clrId = $fields['aw_clr_id'];
            }
            if (is_null($clrId)) {
                throw new UserDisplayableException("No color information supplied.");
            }
            $color = DB::table("mr_material_color")->where('clr_id', $clrId)->first();
            if (is_null($color)) {
                throw new UserDisplayableException("Color not found!");
            }
            // dd($fields['inventory_qty']);
            unset($stData['issued']);

            $newRolls = [];

            foreach ($stData as $key => $value) {
                $qtyFieldMapping = [
                    'inventory' => 'inventory_qty',
                    'stock' => 'stock_qty',
                    'leftover' => 'leftover'
                ];

                // if (isset($qtyFieldMapping[$key])) {
                //     $totalQty = collect($value)->sum('remaining_qty') ?? 0;
                //     $expectedQty = $fields[$qtyFieldMapping[$key]];
                //     if ($totalQty != $expectedQty) {
                //         return response()->json(['message' => ucfirst($key) . ' Qty and Roll remaining Qty do not match!']);
                //     }
                // }
                $nwRoll = collect($value)->whereNull('id')->pluck('roll')->unique()->toArray();
                if (count($nwRoll) > 0) {
                    $newRolls = array_filter(array_merge($newRolls, $nwRoll));
                }

            }
            // dd($qtyFieldMapping);

            if (count($newRolls) > 0) {
                $checkRollExsist = DB::table('mbm_store_inventory.fabric_color_rolls')
                    ->whereIn('roll_no', $newRolls)
                    ->pluck('roll_no')
                    ->toArray();
                if (count($checkRollExsist) > 0) {
                    $data['message'] = 'These roll are already exists, ' . implode(', ', $checkRollExsist);
                    return response()->json($data);
                }
            }

            $getFabIns = [];
            $getInvs = [];
            $fabIds = [];
            $invIds = [];
            foreach ($stData as $value) {
                $fabIds = array_merge($fabIds, array_filter(array_column($value, 'fab_id')));
                $invIds = array_merge($invIds, array_filter(array_column($value, 'id')));
            }

            if (count($fabIds) > 0) {
                $getFabIns = DB::table('mbm_store_inventory.fabric_color_rolls')
                    ->select('id', 'shrinkage_group', 'shade', 'act_width')
                    ->whereIn('id', $fabIds)
                    ->get()
                    ->keyBy('id');
            }
            if (count($invIds) > 0) {
                $getInvs = DB::table('mbm_store_inventory.st_inventory')
                    // ->select('id', 'remaining_qty', 'qty', 'roll_stage')
                    ->select('*')
                    ->whereIn('id', $invIds)
                    ->get()
                    ->keyBy('id');
            }
            $operationId = Str::uuid();
            $invInsert = [];
            $fabInsert = [];
            $insertInvLogdata = [];
            $invUpdate = [];
            $fabUpdate = [];

            $stageMap = [
                'inventory' => 1,
                'stock' => 2,
                'leftover' => 3,
                'issued' => 99,
            ];

            $fabClrRollIds = [];
            // dd();
            $stockQty = 0;
            $remainingQty  = 0;
            $totalQty =0;
            $invRemainQty = 0;
            $leftoverQty = 0;
            $leftRemainQty = 0;
            $stage_name = null;
            foreach ($stData as $stKey => $storeData) {
                $stage = $stageMap[$stKey] ?? null;
                if($stage == null) {
                    continue;
                }
                foreach ($storeData as $value) {
                    // dd([$storeData,$stage,$value]);

                    // Inspection Fabric
                    $insFab = $getFabIns[$value['fab_id']] ?? null;

                    if (is_null($value['fab_id']) || is_null($insFab)) {
                        if (!$request->has('fields') || is_null($request->fields['bin_id']) || $request->fields['bin_id'] == '' || $request->fields['bin_id'] == 'null') {
                            throw new UserDisplayableException("Bin required!");
                        }
                        
                        // insert gate in
                        // DB::enableQueryLog();
                        $alreadySimilarRoll = DB::table("mbm_store_inventory.fabric_color_rolls")->select('gi_id', 'fc_id', 'inspection_result_id', 'cutable_width', 'inv_width', 'aw_clr_code', 'gi_order_id', 'gi_clr_id', 'gi_pi_id')
                            ->where('aw_clr_id', $clrId)
                            // ->where('stl_id', $this->_getStyleIdByOrderId($fields['order_id']))
                            ->where('order_id', $fields['order_id'])
                            ->where('art_id', $fields['art_id'])
                            ->where('unit_id', $fields['unit_id'])
                            ->first();

                        if ($alreadySimilarRoll) {
                            $giId = $alreadySimilarRoll->gi_id;
                            $fcId = $alreadySimilarRoll->fc_id;
                            $inspectionResultId = $alreadySimilarRoll->inspection_result_id;
                            $cutableWidth = $alreadySimilarRoll->cutable_width;
                            $invWidth = $alreadySimilarRoll->inv_width;
                            $clrCode = $alreadySimilarRoll->aw_clr_code;
                            $giOrderId = $alreadySimilarRoll->gi_order_id;
                            $giClrId = $alreadySimilarRoll->gi_clr_id;
                            $giPiId = $alreadySimilarRoll->gi_pi_id;
                        } else {
                            // insert gate in
                            $invoice = 'manual-' . substr(number_format(time() * rand(), 0, '', ''), 0, 3);
                            $giId = DB::table('mbm_store_inventory.gate_in')->insertGetId([
                                'import_master_id' => null,
                                'gate_in_code' => date('ymdHis') . substr(number_format(time() * rand(), 0, '', ''), 0, 3),
                                'challan_no' => $invoice,
                                'mr_cat_id' => 1,
                                'mr_supplier_id' => $fields['sup_id'],
                                'mr_buyer_b_id' => $this->_getBuyerIdByOrderId($fields['order_id']),
                                'mr_style_stl_id' => $this->_getStyleIdByOrderId($fields['order_id']),
                                'unit_id' => $fields['unit_id'],
                                'pi_id' => null,
                                'package' => 1,
                                'pkg_uom_id' => 14,
                                'inv_no' => $invoice,
                                'inv_date' => Carbon::now()->format('Y-m-d'),
                                'delivery' => Carbon::now()->addMonths(3),
                                'receive_date' => Carbon::now()->format('Y-m-d'),
                                'received_by' => auth()->user()->id,
                                'status' => 2,
                                'created_at' => Carbon::now(),
                                'updated_at' => Carbon::now(),
                                'direct_status' => 0,
                                'd_gate_in_master_id' => null,
                                'gi_type' => 2,
                                'grn_status' => 0,
                                'package_status' => 2,
                                'send_status' => null,
                                'receive_status' => null,
                                'shrinkage_sheet' => 1,
                                'receiver_unit_id' => $fields['unit_id'],
                                'ref_gi_id' => null,
                                'packing_status' => 2,
                                'color_source' => 2,
                                'transfer_history' => null,
                            ]);

                            // insert fabric colors
                            $fcId = DB::table('mbm_store_inventory.fabric_colors')->insertGetId([
                                'gi_id' => $giId,
                                'art_id' => $fields['art_id'],
                                'pm_clr_id' => $clrId,
                                'pm_clr_name' => $color->clr_name,
                                'pm_clr_addt_name' => $color->clr_addt_name,
                                'pm_clr_code' => 0,
                                'total_roll' => 1,
                                'total_inv_yds' => $value['qty'],
                                'total_inv_mtr' => (float)$value['qty'] * 0.9144,
                                'created_by' => auth()->user()->id,
                                'updated_by' => null,
                                'created_at' => Carbon::now(),
                                'updated_at' => Carbon::now(),
                                'order_color' => null
                            ]);
                            // insert inspection result
                            $inspectionResultId = DB::table('mbm_store_inventory.inspection_results')->insertGetId([
                                'gi_id' => $giId,
                                'unit_id' => $fields['unit_id'],
                                'art_id' => $fields['art_id'],
                                'clr_id' => $clrId,
                                'fp_passed' => false,
                                'weight_passed' => NULL,
                                'subsidiary_passed' => NULL,
                                'binable' => 1,
                                'created_by' => auth()->user()->id,
                                'created_at' => Carbon::now(),
                                'updated_at' => NULL,
                                'notes' => NULL,
                                'fp_passed_by' => NULL,
                                'fp_passed_date' => NULL,
                            ]);
                        }
                        $fabRoll = [
                            'gi_id' => $giId,
                            'fc_id' => $fcId,
                            'roll_no' => $value['roll'],
                            'sup_roll_no' => $value['sup_roll_no'],
                            'roll_no_year_month' => Carbon::now()->format('ym'),
                            'roll_no_unique' => substr($value['roll'], -4),
                            'shrinkage_group' => $value['shrinkage_group'],
                            'shade' => $value['shade'],
                            'act_width' => $value['width'],
                            'lot_no' => $value['lot_no'],
                            'cutable_width' => $cutableWidth,
                            'inv_width' => $invWidth,
                            'act_yds' => $value['qty'],
                            'inv_yds' => $value['qty'],
                            'inv_mtr' => (float)$value['qty'] * 0.9144,
                            'total_point' => 0,
                            'aw_clr_id' => $clrId,
                            'aw_clr_name' => $color->clr_name,
                            'aw_clr_addt_name' => $color->clr_addt_name,
                            'aw_clr_code' => $clrCode,
                            'stl_id' => $this->_getStyleIdByOrderId($fields['order_id']),
                            'order_id' => $fields['order_id'],
                            'art_id' => $fields['art_id'],
                            'unit_id' => $fields['unit_id'],
                            'binable' => 1,
                            'gi_child_id' => 0,
                            'gi_order_id' => $giOrderId,
                            'gi_clr_id' => $giClrId,
                            'gi_pi_id' => $giPiId,
                            'inspection_result_id' => $inspectionResultId,
                            'checked_by' => auth()->user()->id,
                            'checked_at' => Carbon::now(),
                            'created_by' => auth()->user()->id,
                            'created_at' => Carbon::now(),
                            'bin_id' => $wFields['bin_id'],
                            'checked' => true,
                            'checked_by' => auth()->user()->id,
                            'checked_at' => Carbon::now(),
                        ];

                        $fabInsert[] = $fabRoll;

                        $insertFabLogdata[] = [
                            'key' => $operationId,
                            'name' => 'Roll (Created)',
                            'description' => "Roll Create through G2I",
                            'subject_id' => $value['roll'],
                            'subject_type' => StInventory::class,
                            'records' => json_encode([
                                'status' => 'created',
                                'record' => collect($fabRoll)->toArray(),
                            ]),
                            'acted_by' => auth()->user()->id,
                            'acted_at' => Carbon::now(),
                        ];
                    } else {
                        $fabricUpdates = [];
                        if ($value['shrinkage_group'] !== $insFab->shrinkage_group) {
                            $fabricUpdates['shrinkage_group'] = $value['shrinkage_group'];
                        }
                        if ($value['shade'] !== $insFab->shade) {
                            $fabricUpdates['shade'] = $value['shade'];
                        }
                        if ($value['width'] !== $insFab->act_width) {
                            $fabricUpdates['act_width'] = $value['width'];
                        }
                        if (!empty($fabricUpdates)) {
                            $fabricUpdates['lot_no'] = $value['lot_no'];
                            $fabUpdate[] = [
                                'data' => $fabricUpdates,
                                'keyval' => $value['fab_id'],
                            ];
                        }
                        $fabClrRollIds[] = $value['fab_id'];
                    }

                    // Inventory
                    $inv = $getInvs[$value['id']] ?? null;

                    // for Stock update
                     $stage_name = $stage;
                     if($value['stage_name'] == 'stock'){
                        $stockQty += $value['qty'];
                        $remainingQty += $value['remaining_qty'];
                     }
                     if($value['stage_name'] == 'inventory'){
                        $totalQty += $value['qty'];
                        $invRemainQty += $value['remaining_qty'];
                     }
                     if($value['stage_name'] == 'leftover'){
                        $leftoverQty += $value['qty'];
                        $leftRemainQty += $value['remaining_qty'];
                     }

                     // for Stock update


                    if (is_null($value['id']) || is_null($inv)) {

                        $invData = [
                            'roll' => $value['roll'],
                            'inspection_type' => 'Fabric',
                            'clr_id' => $clrId,
                            'sup_id' => $fields['sup_id'],
                            'style_id' => $this->_getStyleIdByOrderId($fields['order_id']),
                            'order_id' => $fields['order_id'],
                            'buyer_id' => $this->_getBuyerIdByOrderId($fields['order_id']),
                            'item_id' => $fields['item_id'] ?? 23,
                            'art_id' => $fields['art_id'],
                            'unit_id' => $fields['unit_id'],
                            'uom_id' => 6,
                            'qty' => $value['qty'],
                            'stock_qty' => 0,
                            'remaining_qty' => $value['remaining_qty'],
                            'roll_stage' => $stage,
                            'pi_details_id' => 0,
                            'item_inspection_id' => 0,
                            'ware_house_id' => 0,
                            'bin_id' => 0,
                            'inspection_id' => $inspectionResultId,
                            'gate_in_id' => $giId,
                            'gate_in_details_id' => 0,
                            'depends_on' => 1,
                            'created_by' => auth()->user()->id,
                        ];

                        $invInsert[] = $invData;
                        $insertInvLogdata[] = [
                            'key' => $operationId,
                            'name' => 'Inventory (Created)',
                            'description' => "Inventory Roll Create through G2I",
                            'subject_id' => $value['roll'],
                            'subject_type' => StInventory::class,
                            'records' => json_encode([
                                'status' => 'created',
                                'record' => collect($invData)->toArray(),
                            ]),
                            'acted_by' => auth()->user()->id,
                            'acted_at' => Carbon::now(),
                        ];
                    } else {
                        // $stockQty += $value['qty'];
                        $inventoryUpdates = [];
                        if ($value['qty'] !== $inv->qty) {
                            $inventoryUpdates['qty'] = $value['qty'];
                        }
                        if ($value['remaining_qty'] !== $inv->remaining_qty) {
                            $inventoryUpdates['remaining_qty'] = $value['remaining_qty'];
                        }
                        if ((int)$stage !== (int)$inv->roll_stage) {
                            $inventoryUpdates['roll_stage'] = $stage;
                        }
                        if (!empty($inventoryUpdates)) {
                            $invUpdate[] = [
                                'data' => $inventoryUpdates,
                                'keyval' => $value['id'],
                            ];
                        }
                    }
                }
            }


            $stockId = null;
            if(isset($fields['stock_id'])){    //Stock Update
                $stockId = $fields['stock_id'];
                // $updateQty = ($fields['inventory_qty'] - $stockQty)+ $totalQty;
                // ($fields['inventory_qty'] - $stockQty)+ $totalQty;
                // $stockInfo = DB::table('mbm_store_inventory.st_stocks')->where('id', $stockId)->first();
                // $stockQtys = ($stockInfo->stock + $stockQty);
                // $stockQtys = ($stockInfo->stock + $remainingQty)-$totalQty;
                // ($updateQty > 0) ? $updateQty : 0
                // dd([$stockQty, $remainingQty]);
                DB::table('mbm_store_inventory.st_stocks')->where('id', $stockId)->update([
                    "qty" => $invRemainQty,
                    "stock" => $remainingQty,
                    'leftover_qty' => $leftRemainQty,
                ]);
            }


            // insert inspection
            if (count($fabInsert) > 0) {
                $chunkFabInsert = collect($fabInsert)->chunk(70);
                foreach ($chunkFabInsert as $key => $n) {
                    // dd($n);
                    DB::table('mbm_store_inventory.fabric_color_rolls')->insertOrIgnore(collect($n)->toArray());
                }
                $chunkFabLogInsert = collect($insertFabLogdata)->chunk('100');
                foreach ($chunkFabLogInsert as $fabN) {
                    DB::table('mbm_store_inventory.roll_activity_logs')->insertOrIgnore(collect($fabN)->toArray());
                }
            }
            $initialFabs = DB::table('mbm_store_inventory.fabric_color_rolls')
                ->select('*')
                ->whereIn('id', $fabClrRollIds)
                ->get()
                ->keyBy('roll_no');
            // update inspection
            if (count($fabUpdate) > 0) {
                $chunkedFabUpdate = array_chunk($fabUpdate, 100);
                foreach ($chunkedFabUpdate as $key => $update) {
                    (new QueryExtra)
                        ->table('mbm_store_inventory.fabric_color_rolls')
                        ->whereKey('id')
                        ->bulkup($update);
                }

                $mutateFabs = DB::table('mbm_store_inventory.fabric_color_rolls')
                    ->select('*')
                    ->whereIn('id', $fabClrRollIds)
                    ->get()
                    ->keyBy('roll_no');

                // log process
                TableActivityLog::createLog($operationId, FabricColorRoll::class, 'Roll', 'Roll', $mutateFabs, $initialFabs, 'roll_no', ['description' => 'Update Roll Informations']);
            }

            // insert inventory
            if (count($invInsert) > 0) {
                $chunkInvInsert = collect($invInsert)->chunk(70);
                foreach ($chunkInvInsert as $key => $n) {
                    // dd($n);
                    DB::table('mbm_store_inventory.st_inventory')->insertOrIgnore(collect($n)->toArray());
                }
                $chunkInvLogInsert = collect($insertInvLogdata)->chunk('100');
                foreach ($chunkInvLogInsert as $invN) {
                    DB::table('mbm_store_inventory.roll_activity_logs')->insertOrIgnore(collect($invN)->toArray());
                }
            }
            // update inventory
            if (count($invUpdate) > 0) {
                $chunkedInvUpdate = array_chunk($invUpdate, 100);
                foreach ($chunkedInvUpdate as $key => $update) {
                    (new QueryExtra)
                        ->table('mbm_store_inventory.st_inventory')
                        ->whereKey('id')
                        ->bulkup($update);
                }

                // update
                $mutateInvs = DB::table('mbm_store_inventory.st_inventory')
                    ->select('*')
                    ->whereIn('id', $invIds)
                    ->get()
                    ->keyBy('id');

                // log process
                TableActivityLog::createLog($operationId, StInventory::class, 'Inventory', 'Roll', $mutateInvs, $getInvs, 'roll', ['description' => 'Inventory Movement data']);
            }

            // dd('--');
            // dd('sss');
            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Successfully updated!';

            return response()->json($data, 200);
        } catch (\Exception $e) {
            DB::rollBack();
            $data['message'] = $e->getMessage();

            return response()->json($data, 400);
        }
    }
    
    public function moveToInprocess(Request $request)
    {
        // dd($request->all());
        DB::beginTransaction();
        try {
            $operationId = Str::uuid();

            if (!$request->has('rolls')) {
                throw new UserDisplayableException('Roll required!');
            }


            $rolls = $request->rolls;

            $rolls = collect($rolls)->pluck('roll')->unique()->toArray();

            $stInventory = StInventory::whereIn('roll', $rolls)->where('remaining_qty', '>', 0)->lockForUpdate()->get()->keyBy('roll');
            $fabricColorRolls = FabricColorRoll::whereIn('roll_no', $rolls)->lockForUpdate()->get()->keyBy('roll_no');
            $beforeSnapshotstInventory = $stInventory->map(fn($m) => clone $m)->keyBy('roll');
            $beforeSnapshotfabricColorRolls = $fabricColorRolls->map(fn($m) => clone $m)->keyBy('roll_no');
            $new_rolls = [];
            $inv_deleted_rolls = [];
            $inv_updated_rolls = [];
            if($stInventory->isNotEmpty())
            {
                foreach($stInventory as $roll_no =>  $inventory)
                {
                    if($inventory->issued_qty > 0)
                    {
                        $fcr = $fabricColorRolls[$roll_no] ?? null;
                        if($fcr)
                        {
                            if($inventory->remaining_qty > 0)
                            {
                                $new_roll_no            = (int) ($fcr->roll_no . '01');
                                $new_rolls[]            = $new_roll_no;
                                $new_fcr                = $fcr->replicate();
                                $new_fcr->roll_no       = $new_roll_no;
                                $new_fcr->inv_yds       = $inventory->remaining_qty;
                                $new_fcr->act_yds       = $inventory->remaining_qty;
                                $new_fcr->inv_mtr       = round($inventory->remaining_qty * 0.9144, 2);
                                $new_fcr->ref_fcr_id    = $fcr->id;
                                $new_fcr->ref_inv_yds   = $fcr->inv_yds;
                                $new_fcr->ref_act_yds   = $fcr->act_yds;
                                $new_fcr->created_at    = now(); 
                                $new_fcr->created_by    = auth()->id();
                                $new_fcr->save();
                            }
                            $fcr->inv_yds =  $inventory->issued_qty > 0 ?  $inventory->issued_qty :  $inventory->qty;
                            $fcr->act_yds =  $fcr->inv_yds;
                            $fcr->inv_mtr = round($fcr->inv_yds * 0.9144, 2);
                            $fcr->updated_at = now();
                            $fcr->updated_by = auth()->id();
                            $fcr->save();
                        }
                        $inv_updated_rolls[] = $inventory;
                        $inventory->qty = $inventory->issued_qty;
                        $inventory->remaining_qty = 0;
                        $inventory->updated_at = now();
                        $inventory->updated_by = auth()->id();
                        $inventory->save();
                    }else{
                        $inv_deleted_rolls[] = $inventory;
                        $inventory->delete();
                    }
                }
            }else{
                throw new UserDisplayableException('No roll found for the given rolls with remaining quantity!');
            }

            $stInventoryAfter = StInventory::whereIn('roll', $rolls)->get()->keyBy('roll');
            $fabricColorRollsAfter = FabricColorRoll::whereIn('roll_no', $rolls)->get()->keyBy('roll_no');
            $fabricColorRollsNew = FabricColorRoll::whereIn('roll_no', $new_rolls)->get()->keyBy('roll_no');
            TableActivityLog::createLog($operationId, FabricColorRoll::class, 'Roll', 'Roll', $fabricColorRollsAfter, $beforeSnapshotfabricColorRolls, 'roll_no', ['description' => 'Roll updated due to unbin operation']);
            TableActivityLog::createLog($operationId, FabricColorRoll::class, 'Roll', 'Roll', $fabricColorRollsNew, [], 'roll_no', ['description' => 'New roll created, due to unbin operation']);
            if(count($inv_deleted_rolls) > 0)
            {
               TableActivityLog::createLog($operationId, StInventory::class, 'Inventory', 'Roll',[], $inv_deleted_rolls, 'roll', ['description' => 'Roll deleted due to Unbin Operation.']);
            }
            if(count($inv_updated_rolls) > 0)
            {
               TableActivityLog::createLog($operationId, StInventory::class, 'Inventory', 'Roll', $stInventoryAfter,$beforeSnapshotstInventory, 'roll', ['description' => 'Roll updated due to Unbin Operation.']);
            }

            // $inventory = DB::table('mbm_store_inventory.st_inventory')->select('*')->whereIn('roll', $rolls)->get();

            // $_deletableRolls = [];               //
            // $_nonDeletableRolls = [];
            // $inventory->map(function ($_inventory) use (&$_deletableRolls, &$_nonDeletableRolls) {
            //     if ((float)$_inventory->qty == (float)$_inventory->remaining_qty) { // safe to unbin thus, safe to delete the roll from st_inventory
            //         $_deletableRolls[] = $_inventory->roll;
            //     }

            //     if ((float)$_inventory->qty != (float)$_inventory->remaining_qty) { // this roll will not be deleted and go the the new process where new roll has been created
            //         $_nonDeletableRolls[] = $_inventory->roll;
            //     }
            // });

            // if (count($_deletableRolls) > 0) {
            //     DB::table('mbm_store_inventory.st_inventory')->whereIn('roll', $_deletableRolls)->delete();
            // }

            // if (count($_nonDeletableRolls) > 0) {
            //     // find the fabric_color_rolls id
            //     $fabricColorRollIdsKeyByRoll = DB::table("mbm_store_inventory.fabric_color_rolls")->select('*')->whereIn("roll_no", $_nonDeletableRolls)->get()->keyBy('roll_no');
            //     // dd($fabricColorRollIdsKeyByRoll->_binable);

            //     $inventoryKeyByRoll = $inventory->keyBy('roll');

            //     $newInsertingRolls = [];
            //     collect($_nonDeletableRolls)->map(function ($roll) use ($inventoryKeyByRoll, &$fabricColorRollIdsKeyByRoll, &$newInsertingRolls) {
            //         // $remainingQty = (float)$inventoryKeyByRoll[$roll]->remaining_qty;
            //         // $fabricColorRollId = $fabricColorRollIdsKeyByRoll[$roll];

            //         // // update remainig qty as div_yds on mother roll
            //         // DB::table("mbm_store_inventory.fabric_color_rolls")->where('id', $fabricColorRollId)->update([
            //         //     'div_yds' => $remainingQty
            //         // ]);

            //         if (!isset($inventoryKeyByRoll[$roll]) || !isset($fabricColorRollIdsKeyByRoll[$roll])) {
            //             throw new Exception("Roll not found in inventory or fabric color roll IDs.");
            //         }

            //         $remainingQty = (float) ($inventoryKeyByRoll[$roll]->remaining_qty ?? 0.0);
            //         $fabricColorRollId = (int) ($fabricColorRollIdsKeyByRoll[$roll]->id);
            //         // dd($fabricColorRollId);

            //         // Debugging (Remove this after confirming the correct value)
            //         if (!$fabricColorRollId) {
            //             throw new Exception("Invalid fabricColorRollId: " . json_encode($fabricColorRollIdsKeyByRoll[$roll]));
            //         }

            //         // Update remaining qty as div_yds on mother roll
            //         DB::table("mbm_store_inventory.fabric_color_rolls")
            //             ->where('id', $fabricColorRollId)
            //             ->update(['div_yds' => $remainingQty]);

            //         // create new fabric color rolls
            //         $insertableData = (array) $fabricColorRollIdsKeyByRoll[$roll]; // Convert object to array
            //         $insertableData['roll_no'] = $insertableData['roll_no'] . '01';

            //         $newInsertingRolls[] = $insertableData['roll_no'] . '01';

            //         $insertableData['inv_yds'] = $remainingQty;
            //         $insertableData['inv_mtr'] = $remainingQty + 0.9144;
            //         $insertableData['ref_fcr_id'] = $fabricColorRollId;

            //         // unset($fabricColorRollIdsKeyByRoll->_binable);
            //         unset($insertableData['id']); // Remove 'id' if necessary
            //         // dd($insertableData);

            //         DB::table("mbm_store_inventory.fabric_color_rolls")->insert($insertableData);

            //         // $insertableData = $fabricColorRollIdsKeyByRoll[$roll];
            //         // $insertableData->roll_no = $insertableData->roll_no . '01';
            //         // $insertableData->inv_yds = $remainingQty;
            //         // $insertableData->inv_mtr = $remainingQty + 0.9144;
            //         // $insertableData->ref_fcr_id = $fabricColorRollId;
            //         // unset($insertableData->id);

            //         // DB::table("mbm_store_inventory.fabric_color_rolls")->insert($insertableData);
            //     });

            //     $rolls = array_merge($_nonDeletableRolls, $newInsertingRolls);
            //     $mutateFabricColorRolls = DB::table("mbm_store_inventory.fabric_color_rolls")->select('*')->whereIn("roll_no", $rolls)->get()->keyBy('roll_no');

            //     TableActivityLog::createLog($operationId, FabricColorRoll::class, 'Inventory', 'Roll', $mutateFabricColorRolls, $fabricColorRollIdsKeyByRoll, 'roll_no', ['description' => 'New roll created, due to unbin operation']);

            //     // instead of deletion update the remaining qty as 0 and mark ase 6 [dedicate to this case senario]
            //     DB::table('mbm_store_inventory.st_inventory')->whereIn('roll', $_nonDeletableRolls)->update([
            //         'remaining_qty' => 0,
            //         'roll_stage' => 6
            //     ]);
            // }
            // $mutateInventory = DB::table('mbm_store_inventory.st_inventory')->select('*')->whereIn('roll', $rolls)->get();
            // TableActivityLog::createLog($operationId, StInventory::class, 'Inventory', 'Roll', $mutateInventory, $inventory, 'roll', ['description' => 'Roll deleted due to Unbin Operation.']);

            // $redusableStock = $inventory->sum('remaining_qty');

            // $rollCollections = collect($request->rolls);

            // $stocks = DB::table('mbm_store_inventory.st_stocks')
            //             ->whereIn('order_id', $rollCollections->pluck('order_id')->unique()->toArray())
            //             ->whereIn('art_id', $rollCollections->pluck('art_id')->unique()->toArray())
            //             ->whereIn('item_id', $rollCollections->pluck('item_id')->unique()->toArray())
            //             ->whereIn('clr_id', $rollCollections->pluck('clr_id')->unique()->toArray())
            //             ->where('unit_id', (int) $request->unit_id)
            //             ->get();

            // $stock = $stocks->first();

            // $initialStockQuery = DB::table("mbm_store_inventory.st_stocks")->where("id", $stock->id)->get();
            // DB::table('mbm_store_inventory.st_stocks')->where('id', $stock->id)->update([
            //     'qty' => (float)$stock->qty - (float)$redusableStock,
            //     'receive_qty' => (float)$stock->qty - (float)$redusableStock,
            // ]);
            // $mutateStockQuery = DB::table("mbm_store_inventory.st_stocks")->where("id", $stock->id)->get();

            // TableActivityLog::createLog($operationId, StInventory::class, 'Stock', 'Roll', $mutateStockQuery, $initialStockQuery, 'id', ['description' => 'Stock Update Due to Unbin Operation.']);

            DB::commit();
            return response()->json(['message' => 'Roll moved to inprocess', 'data' => [
                'redusable_stock' => $stInventoryAfter->sum('remaining_qty'),
            ]], 200);
        } catch (Exception $exception) {
            DB::rollback();

            return response()->json(['message' => $exception->getMessage()], 400);
        }
    }

    // private function _createNewStockByOrdClrArtItmUnit($orderId, $colorId, $articleId, $itemId, $unitId)
    // {
    //     $currentStockInInventory = DB::table("mbm_store_inventory.st_inventory as si")
    //         ->select(
    //             DB::raw("ROUND(SUM(si.remaining_qty), 2) as total"),
    //             "si.roll_stage"
    //         )
    //         ->where('order_id', $orderId)
    //         ->where('clr_id', $colorId)
    //         ->where('art_id', $articleId)
    //         ->where('item_id', $itemId)
    //         ->where('unit_id', $unitId)
    //         ->groupBy("si.roll_stage")
    //         ->get()->first();

    //     if (is_null($currentStockInInventory)) {
    //         throw new UserDisplayableException('Invalid Operation!');
    //     }

    //     $stStock = new StStocks;
    //     if ()

    //     dd($currentStockInInventory);
    // }

    public function syncTotalTest(Request $request){

        DB::beginTransaction();
        try {
            $singleArray = collect($request->all())->flatten(1)->toArray();
            foreach ($singleArray as $x => $y) {
            $datas = $this->ordRollTest($y);
            $dd  = $this->syncTotalTestData($datas);
            }

            DB::commit();

            return response()->json(['message' => 'updated!', 'status' => 'success'], 200);
        } catch (Exception $exception) {
            DB::rollBack();

            return response()->json(['message' => $exception->getMessage(), 'status' => 'error'], 400);
        }



    }

    public function ordRollTest($request)
    {
        // dd($request->clr_id);
        // $data['type'] = 'error';
        // try {
            // DB::enableQueryLog();
            $inventoryQuery = DB::table('mbm_store_inventory.st_inventory as inv')
                ->select('g.package', 'inv.id', 'fab.id as fab_id', 'inv.roll', 'inv.order_id', 'inv.art_id', 'inv.item_id', 'inv.clr_id', 'inv.qty', 'inv.remaining_qty', 'fab.sup_roll_no', 'fab.lot_no', 'fab.shrinkage_group', 'inv.roll_stage', 'fab.shade', DB::raw('CASE WHEN fab.act_width > 0 THEN fab.act_width ELSE fab.inv_width END as width'), DB::raw("CASE WHEN inv.roll_stage = 4 THEN true ELSE false END as is_rejected"))
                ->leftJoin('mbm_store_inventory.fabric_color_rolls as fab', 'inv.roll', 'fab.roll_no')
                ->leftJoin('mbm_store_inventory.gate_in as g', 'g.id', 'inv.gate_in_id')
                // ->where('inv.roll_stage', $request->roll_stage)
                ->where('inv.order_id', $request['order_id'])
                ->where('inv.inspection_type', 'Fabric');
            // ->where('inv.item_id', $request->item_id);
            if (!empty($request['clr_id'])) {
                $inventoryQuery->where('inv.clr_id', $request['clr_id']);
            } else if (!empty($request['aw_clr_id'])) {
                $inventoryQuery->where('inv.clr_id', $request['aw_clr_id']);
            } else if (!empty($request['clr'])) {
                $inventoryQuery->where('inv.clr_id', $request['aw_clr_id']);
            } else {
                $inventoryQuery->whereNull('inv.clr_id');
            }
            if (!empty($request['art_id'])) {
                $inventoryQuery->where('fab.art_id', $request['art_id']);
            } else {
                $inventoryQuery->whereNull('inv.art_id');
            }
            $inventoryQuery->where('inv.unit_id', $request['unit_id']);
            $getInventory = $inventoryQuery->orderBy('package')->get();


            // dd($getInventory);

            // dd(DB::getQueryLog());
            $packages = null_clean_array($getInventory->pluck('package')->unique()->toArray());
            $data['packages'] = implode(', ', $packages);

            if (count($getInventory) > 0) {
                $items = item_by_id();
                $colors = material_color_by_id();
                $articles = article_by_id();
                $getInventory = collect($getInventory)->map(function ($q) use ($items, $colors, $articles, $request) {
                    $clr_name = '';
                    if ($q->clr_id != null && $q->clr_id != '') {
                        $clr = $colors[$q->clr_id]->clr_name ?? '';
                        $clrAdd = ' | ' . $colors[$q->clr_id]->clr_addt_name ?? '';
                        $clr_name =  rtrim($clr . $clrAdd, ' | ');
                    }
                    $q->clr_name = $clr_name;
                    $q->stock_id = $request['stock_id'] ??'';
                    $q->art_name = $q->art_id != null ? $articles[$q->art_id]->art_name : '';
                    $q->item_name = $items[$q->item_id]->item_name ?? 'Fabric';
                    if ($q->roll_stage == 1) {
                        $q->stage_name = 'inventory';
                    } elseif ($q->roll_stage == 2) {
                        $q->stage_name = 'stock';
                    } else {
                        $q->stage_name = 'leftover';
                    }
                    return $q;
                })->groupBy('stage_name', true)->all();
            }
            if (!isset($getInventory['inventory'])) {
                $getInventory['inventory'] = [];
            }
            if (!isset($getInventory['stock'])) {
                $getInventory['stock'] = [];
            }
            if (!isset($getInventory['leftover'])) {
                $getInventory['leftover'] = [];
            }
            $getSummary = collect($getInventory)->map(function ($q) use($request){

                return [
                    'total_qty' => collect($q)->sum('qty') ?? 0,
                    'total_remaining_qty' => collect($q)->sum('remaining_qty') ?? 0,
                    'stock_id' => $request['stock_id'] ?? '',
                    'stock_type' => isset($q[0]) ? ($q[0]->stage_name ?? '') : '',
                ];
            });

            $data['values'] = collect($getInventory)->map(function ($stage) {
                return collect($stage)->values()->toArray();
            })->toArray();
            $data['summary'] = $getSummary;
            // $data['fields'] = $request->all();
            // $data['type'] = 'success';
        // } catch (Exception $e) {
        //     $data['message'] = $e->getMessage();
        // }
        return $data;
    }
    public function syncTotalTestData($request)
    {

        // dd(collect($request->stock_type));
        DB::beginTransaction();
        try {
            $operationId = Str::uuid();
            $allRoll = collect($request['values'])->flatten(1)->toArray();
            $stockIds = collect($request['summary'])->pluck('stock_id');
            $stocks = DB::table('mbm_store_inventory.st_stocks')->whereIn('id', $stockIds)->get()->toArray();
            $stocksTypes = collect($request['summary'])
                            ->map(function ($item, $key) {
                                $item['stock_type'] = $key;
                                return $item;
                            })
                            ->filter(fn($item) => !empty($item['stock_type']))
                            ->values()
                            ->toArray();
            $stageFields = [
                'inventory' => 'qty',
                'stock' => 'stock',
                'leftover' => 'leftover_qty',
            ];
            $dats = [];
            foreach ($stocksTypes as $y) {
                $stock = collect($stocks)->where('id', $y['stock_id'])->first();
                $stage = $y['stock_type'];

                if (!isset($stageFields[$stage])) {
                    continue;
                }

                $field = $stageFields[$stage];
                $newQty = collect($allRoll)->where('stage_name', $stage)->sum('remaining_qty');
                // dd([$stock,$newQty,(float) $stock->$field !== (float) $newQty,(float) $stock->$field,(float) $newQty],$y['stock_id']);
                if ((float) $stock->$field !== (float) $newQty) {
                    $dats [] =[(float) $stock->$field,(float) $newQty,

                    ];

                    DB::table('mbm_store_inventory.st_stocks')
                        ->where('id', $y['stock_id'])
                        ->update([$field => $newQty]);
                }
            }

            // dd( $stocksTypes );
            // foreach ($stocksTypes as $x => $y) {
            //     $stock = collect($stocks)->where('id', $y['stock_id'])->first();
            //     // dd($stock);
            //     $data = [];
            //     // dd(collect($request['summary']));
            //     if ($y['stock_type'] == 'inventory') {
            //         $newStock = collect($allRoll)->where('stage_name','inventory')->sum('remaining_qty');
            //         if ((float)$stock->qty != (float)$newStock) {
            //             $data = [
            //                 'qty' => $newStock,
            //             ];
            //             dd($data);
            //             DB::table('mbm_store_inventory.st_stocks')->where('id', $y['stock_id'])->update($data);
            //         }

            //     }else if ($y['stock_type'] == 'stock') {
            //         $newStock = collect($allRoll)->where('stage_name','stock')->sum('remaining_qty');
            //         if ((float)$stock->stock != (float)$newStock) {
            //             $data = [
            //                 'stock' => $newStock,
            //             ];
            //             DB::table('mbm_store_inventory.st_stocks')->where('id', $y['stock_id'])->update($data);
            //         }
            //     }else if ($y['stock_type'] == 'leftover') {
            //         $newStock = collect($allRoll)->where('stage_name','leftover')->sum('remaining_qty');
            //         if ((float)$stock->leftover_qty != (float)$newStock) {
            //             $data = [
            //                 'leftover_qty' => $newStock,
            //             ];
            //             DB::table('mbm_store_inventory.st_stocks')->where('id', $y['stock_id'])->update($data);
            //         }
            //     }
            // }
            // dd($data);
            // if(!empty($data)){
            //     DB::table('activity_log')->insert([
            //         'log_name' => 'store',
            //         'description' => 'update ' . $y['stock_type'],
            //         'subject_type' => 'App\\Models\\StoreInventory\\StStocks',
            //         'subject_id' => $y['stock_id'],
            //         'causer_type' => 'App\\User',
            //         'causer_id' => auth()->user()->id,
            //         'properties' => json_encode(['prev' => $stock, 'new' => $data]),
            //         'created_at' => Carbon::now(),
            //         'updated_at' => Carbon::now(),
            //     ]);

            //     $initialData = DB::table('mbm_store_inventory.st_stocks')->where('id', $y['stock_id'])->get()->keyBy('id');
            //     $mutateData = DB::table('mbm_store_inventory.st_stocks')->where('id', $y['stock_id'])->get()->keyBy('id');
            //     TableActivityLog::createLog($operationId, StStocks::class, 'Stock', 'Roll', $mutateData, $initialData, 'id', ['description' => 'Stock updated by Sync Operation.']);
            // }

            DB::commit();

            return response()->json(['message' => 'updated!', 'status' => 'success'], 200);
        } catch (Exception $exception) {
            DB::rollBack();

            return response()->json(['message' => $exception->getMessage(), 'status' => 'error'], 400);
        }
    }

    public function syncTotal(Request $request)
    {
        // dd(collect($request->stock_type));
        DB::beginTransaction();
        try {
            $operationId = Str::uuid();
            if (!$request->has('stock_type')) {
                throw new UserDisplayableException('Stock type required');
            }

            // if (!$request->has('stock_id')) {
            //     throw new UserDisplayableException('Stock information required');
            // }

            if (!$request->has('rolls') || gettype($request->rolls) != 'array' || count($request->rolls) == 0) {
                if (!auth()->user()->hasPermissionTo('Sync As Zero') || !auth()->user()->hasRole('Super Admin')) {
                    throw new UserDisplayableException('Roll information required');
                }
            }

            $newStock = collect($request->rolls)->sum('remaining_qty');

            if ($newStock == 0 && !auth()->user()->hasPermissionTo('Sync As Zero')) {
                throw new UserDisplayableException('You don\'t have permission to sync as zero');
            }

            $rolls = collect($request->rolls);

            $stocks = DB::table('mbm_store_inventory.st_stocks')
                        ->whereIn('order_id', $rolls->pluck('order_id')->unique()->toArray())
                        ->whereIn('art_id', $rolls->pluck('art_id')->unique()->toArray())
                        ->whereIn('item_id', $rolls->pluck('item_id')->unique()->toArray())
                        ->whereIn('clr_id', $rolls->pluck('clr_id')->unique()->toArray())
                        ->where('unit_id', (int) $request->unit_id)
                        ->get();

            $stock = $stocks->first();
            
            $data = [];
            if ($request->stock_type == 'inventory') {
                if ((float)$stock->qty != (float)$newStock) {
                    $data = [
                        'qty' => $newStock,
                    ];
                } else {
                    throw new UserDisplayableException("Nothing to update.");
                }
            }
            if ($request->stock_type == 'stock') {
                if ((float)$stock->stock != (float)$newStock) {
                    $data = [
                        'stock' => $newStock,
                    ];
                } else {
                    throw new UserDisplayableException("Nothing to update.");
                }
            }
            if ($request->stock_type == 'leftover') {
                if ((float)$stock->leftover_qty != (float)$newStock) {
                    $data = [
                        'leftover_qty' => $newStock,
                    ];
                } else {
                    throw new UserDisplayableException("Nothing to update.");
                }
            }

            if (count($data) == 0) {
                throw new UserDisplayableException('Wrong stock type.');
            }

            // log activity
            DB::table('activity_log')->insert([
                'log_name' => 'store',
                'description' => 'update ' . $request->stock_type,
                'subject_type' => 'App\\Models\\StoreInventory\\StStocks',
                'subject_id' => $request->stock_id,
                'causer_type' => 'App\\User',
                'causer_id' => auth()->user()->id,
                'properties' => json_encode(['prev' => $stock, 'new' => $data]),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
            
            $initialData = DB::table('mbm_store_inventory.st_stocks')->where('id', $stock->id)->get()->keyBy('id');
            DB::table('mbm_store_inventory.st_stocks')->where('id', $stock->id)->update($data);
            $mutateData = DB::table('mbm_store_inventory.st_stocks')->where('id', $stock->id)->get()->keyBy('id');

            TableActivityLog::createLog($operationId, StStocks::class, 'Stock', 'Roll', $mutateData, $initialData, 'id', ['description' => 'Stock updated by Sync Operation.']);

            DB::commit();

            return response()->json(['message' => $request->stock_type . ' updated!', 'status' => 'success', 'total' => $newStock], 200);
        } catch (Exception $exception) {
            DB::rollBack();

            return response()->json(['message' => $exception->getMessage(), 'status' => 'error'], 400);
        }
    }

    public function markAsReject(Request $request)
    {
        DB::beginTransaction();

        try {
            $operationId = Str::uuid();
            if (!$request->has('params')) {
                throw new UserDisplayableException("Roll information required as params.");
            }

            if (gettype($request->params) != 'array') {
                throw new UserDisplayableException("Roll information required as params.");
            }
            $rollInfos = collect($request->params);
            $rolls = $rollInfos->pluck('roll')->toArray();

            $initialRollsInfos = DB::table("mbm_store_inventory.st_inventory")->select("*")->whereIn('roll', $rolls)->get()->keyBy('id');

            DB::table("mbm_store_inventory.st_inventory as si")
                ->whereIn("si.roll", $rolls)->update(['roll_stage' => 4]);

            $mutateRollsInfos = DB::table("mbm_store_inventory.st_inventory")->select("*")->whereIn('roll', $rolls)->get()->keyBy('id');

            TableActivityLog::createLog($operationId, StInventory::class, 'Inventory', 'Roll', $mutateRollsInfos, $initialRollsInfos, 'roll', ['description' => 'Roll Rejection from leftover']);

            $inserts = [];
            collect($rollInfos)->map(function ($roll) use (&$inserts) {
                // creating an array to store history
                $inserts[] = [
                    'log_name' => 'reject',
                    'description' => "reject from " . $roll['stage_name'],
                    'subject_type' => 'App\\Models\\StoreInventory\\StInventory',
                    'subject_id' => $roll['id'],
                    'causer_type' => 'App\\User',
                    'causer_id' => auth()->user()->id,
                    'properties' => json_encode($roll, true),
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now()
                ];
            });
            // dd($inserts);

            DB::table('activity_log')->insert($inserts); // storing the activity

            DB::commit();

            return response()->json(['status' => 'success', 'message' => 'Reject operation successful!'], 200);
        } catch (Exception $exception) {
            DB::rollBack();

            return response()->json(['status' => 'error', 'message' => $exception->getMessage()], 400);
        }
    }

    public function markAsLiability(Request $request)
    {
        DB::beginTransaction();

        try {
            $operationId = Str::uuid();
            if (!$request->has('params')) {
                throw new UserDisplayableException("Roll information required as params.");
            }

            if (gettype($request->params) != 'array') {
                throw new UserDisplayableException("Roll information required as params.");
            }
            $rollInfos = collect($request->params);
            $rolls = $rollInfos->pluck('roll')->toArray();
            // dd($rolls);

            $initialQuery = DB::table("mbm_store_inventory.fabric_color_rolls")->select("*")->whereIn('roll_no', $rolls)->get()->keyBy('id');

            DB::table("mbm_store_inventory.fabric_color_rolls as f")
                ->whereIn("f.roll_no", $rolls)->update(['is_liability' => true]);

            $mutateQuery = DB::table("mbm_store_inventory.fabric_color_rolls")->select("*")->whereIn('roll_no', $rolls)->get()->keyBy('id');

            TableActivityLog::createLog($operationId, FabricColorRoll::class, 'Roll', 'Roll', $mutateQuery, $initialQuery, 'roll_no', ['description' => 'Roll Marked as Liability']);

            $inserts = [];
            collect($rollInfos)->map(function ($roll) use (&$inserts) {
                // creating an array to store history
                $inserts[] = [
                    'log_name' => 'mark-as-liability',
                    'description' => "liability mark from " . $roll['stage_name'],
                    'subject_type' => 'App\\Models\\StoreInventory\\FabricColorRoll',
                    'subject_id' => $roll['id'],
                    'causer_type' => 'App\\User',
                    'causer_id' => auth()->user()->id,
                    'properties' => json_encode($roll, true),
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now()
                ];
            });
            // dd($inserts);

            DB::table('activity_log')->insert($inserts); // storing the activity

            DB::commit();

            return response()->json(['status' => 'success', 'message' => 'Liability operation successful!'], 200);
        } catch (Exception $exception) {
            DB::rollBack();

            return response()->json(['status' => 'error', 'message' => $exception->getMessage()], 400);
        }
    }

    public function stockCheckData(Request $request)
    {
        $data['type'] = 'error';
        try {
            
            $getData = DB::table('mbm_store_inventory.fabric_color_rolls as fcr')
                ->distinct()
                ->leftJoin('mbm_store_inventory.gate_in as gi', 'fcr.gi_id', '=', 'gi.id')
                ->leftJoin('cuttingedgedb.mr_order_entry as moe', 'fcr.gi_order_id', '=', 'moe.order_id')
                ->leftJoin('cuttingedgedb.mr_buyer as mb', 'moe.mr_buyer_b_id', '=', 'mb.b_id')
                ->leftJoin('cuttingedgedb.mr_style as ms', 'moe.mr_style_stl_id', '=', 'ms.stl_id')
                ->leftJoin('cuttingedgedb.mr_material_color as mmc', 'fcr.gi_clr_id', '=', 'mmc.clr_id')
                ->leftJoin('mbm_store_inventory.st_bin as sb', 'fcr.bin_id', '=', 'sb.id')
                ->leftJoin('mbm_store_inventory.st_warehouse as sw', 'sb.warehouse_id', '=', 'sw.id')
                ->leftJoin('cuttingedgedb.mr_article as ma', 'fcr.art_id', '=', 'ma.id')
                ->where('fcr.unit_id', $request->unit)
                ->where('fcr.checked', 1)
                ->where('fcr.bin_id', '!=', '')
                ->select([
                    'sw.name as warehouse_name',
                    'sb.name as bin_name',
                    // 'mb.b_shortname',
                    'ms.stl_no',
                    'moe.order_code',
                    'mmc.clr_name',
                    'mmc.clr_addt_name',
                    'fcr.roll_no',
                    'fcr.sup_roll_no as supplier_roll_no',
                    'fcr.inv_yds',
                    'gi.package',
                    'fcr.bin_id',
                    DB::raw('CONCAT_WS("-", moe.order_code, mmc.clr_name) as ord_clr'),
                    DB::raw("CASE WHEN mb.b_shortname = null OR mb.b_shortname = '' THEN 'LEVIS' ELSE mb.b_shortname END as b_shortname")
                ])
                ->get();
            $ordClr = collect($getData)->groupBy('ord_clr', true)
                ->map(function($q){
                    $ordClr = $q->first();
                    $ordClr->totalYds = collect($q)->sum('inv_yds')??0;
                    return $ordClr;
                })->values();
            $binSummary = collect($getData)->groupBy('warehouse_name', true)
                ->map(function($q){
                    $bin_summary = $q->first();
                    $bin_summary->totalYds = collect($q)->sum('inv_yds')??0;
                    return $bin_summary;
                })->values();
            $buyerSummary = collect($getData)->groupBy('b_shortname', true)
                ->map(function($q, $bk){
                    $bin_summary = (object)[];
                    $bin_summary = $q->first();
                    $bin_summary->b_shortname = $bk;
                    $bin_summary->totalYds = collect($q)->sum('inv_yds')??0;
                    return $bin_summary;
                })->values();
            // dd($buyerSummary);
            $data['type'] = 'success';
            $data['values'] = [
                'order_data' => $ordClr,
                'bin_data' => $binSummary,
                'buyer_data' => $buyerSummary,
                'total_summary' => collect($getData)->sum('inv_yds')??0
            ];
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return $data;
    }

    public function getOrdDisposal(Request $request)
    {
        // dd($request->all());
        $data['type'] = 'error';
        try {
            $ordKeys = [
                1 => 'Bulk',
                2 => 'Sample',
                3 => 'Combine',
                4 => 'Chemical',
                5 => 'SMS',
                6 => 'Sample Courier',
                7 => '2nd quality',
                8 => 'Liability',
                9 => 'Excess Quantity',
                10 => 'Replenishment',
                11 => 'Development',
            ];

            /*$caseSql = "CASE";
            foreach ($ordKeys as $key => $label) {
                $caseSql .= " WHEN o.order_type = {$key} THEN " . DB::getPdo()->quote($label);
            }
            $caseSql .= " ELSE 'Dummy' END";*/
            /*$getQuery = DB::table('mbm_store_inventory.st_inventory as si')
                ->select(['si.unit_id', 'si.item_id', 'si.order_id', 'si.clr_id', 'si.art_id',  'o.order_code',  'o.order_qty',  's.stl_no',  'a.art_name',  'c.clr_name',  'c.clr_addt_name',
                    DB::raw("CONCAT_WS(' ', c.clr_name, c.clr_addt_name) as clr_full_name"),
                    DB::raw("CONCAT(si.unit_id, '-', si.item_id, '-', IFNULL(si.order_id, 0), '-', IFNULL(si.clr_id, 0), '-', IFNULL(si.art_id, 0)) as group_key"),
                    DB::raw("SUM(si.remaining_qty) as qty"),
                    'i.item_name',
                    'b.b_shortname',
                    DB::raw("$caseSql as order_type_label"),
                    DB::raw("'0' as checked")
                ])
                ->leftJoin('mr_cat_item as i', 'si.item_id', 'i.id')
                ->leftJoin('mr_buyer as b', 'si.buyer_id', 'b.b_id')
                ->leftJoin('mr_order_entry as o', 'si.order_id', '=', 'o.order_id')
                ->leftJoin('mr_style as s', 'o.mr_style_stl_id', '=', 's.stl_id')
                ->leftJoin('mr_article as a', 'si.art_id', '=', 'a.id')
                ->leftJoin('mr_material_color as c', 'si.clr_id', '=', 'c.clr_id')
                ->where('si.roll_stage', 2)
                ->where('si.remaining_qty', '>', 0)
                ->where('si.unit_id', $request->unit)
                ->whereNotNull('si.roll');

            // Optional buyer filter
            if (!empty($request->buyer)) {
                $getQuery->where('si.buyer_id', $request->buyer);
            }

            $getQuery->groupBy(DB::raw("CONCAT(si.unit_id, '-', si.item_id, '-', IFNULL(si.order_id, 0), '-', IFNULL(si.clr_id, 0), '-', IFNULL(si.art_id, 0))"));

            $getData = $getQuery->orderBy('si.buyer_id', 'asc')->orderBy('si.item_id', 'asc')->get();*/
            $getQuery = DB::table('mbm_store_inventory.st_inventory as si')
                ->select(['si.unit_id', 'si.item_id', 'si.order_id', 'si.style_id', 'si.clr_id', 'si.art_id', 'si.buyer_id', 'si.uom_id',  
                    DB::raw("CONCAT(si.unit_id, '-', si.item_id, '-', IFNULL(si.order_id, 0), '-', IFNULL(si.clr_id, 0), '-', IFNULL(si.art_id, 0)) as group_key"),
                    DB::raw("SUM(si.remaining_qty) as qty"),
                    DB::raw("CONCAT('[', GROUP_CONCAT(JSON_OBJECT('roll', si.roll, 'qty', si.remaining_qty)), ']') as roll_data")
                ])
                ->leftJoin('mbm_store_inventory.fabric_color_rolls as f', 'si.roll', 'f.roll_no')
                ->where('f.is_liability', false)
                ->where('si.roll_stage', $request->stage)
                ->where('si.remaining_qty', '>', 0)
                ->where('si.unit_id', $request->unit)
                ->whereNotNull('si.roll');

            // Optional buyer filter
            if (!empty($request->buyer)) {
                $getQuery->where('si.buyer_id', $request->buyer);
            }
            if (!empty($request->report_type) && $request->report_type != 1) {
                $getQuery->leftJoin('mbm_store_inventory.gate_in as g', 'si.gate_in_id', 'g.id');
                if($request->report_type == 4) {
                    $getQuery->where('g.pi_type', 1);
                }else{
                    $getQuery->where('g.pi_type', 0);
                }
            }

            $getQuery->groupBy(DB::raw("CONCAT(si.unit_id, '-', si.item_id, '-', IFNULL(si.order_id, 0), '-', IFNULL(si.clr_id, 0), '-', IFNULL(si.art_id, 0))"));

            $getData = $getQuery->orderBy('si.buyer_id', 'asc')->orderBy('si.item_id', 'asc')->get();

            if(count($getData) > 0) {
                // $stlId = collect($getData)->pluck('style_id')->unique()->values();
                $ordId = collect($getData)->pluck('order_id')->unique()->values();
                
                $getOrder = DB::table('mr_order_entry')
                    ->select('order_id', 'order_code', 'order_type', 'order_qty', 'mr_style_stl_id as style_id')
                    ->whereIn('order_id', $ordId)
                    ->get()
                    ->keyBy('order_id');
                $stlId = collect($getOrder)->pluck('style_id')->unique()->values();
                $getStyle = DB::table('mr_style')
                    ->select('stl_id', 'stl_no')
                    ->whereIn('stl_id', $stlId)
                    ->pluck('stl_no', 'stl_id');
                $getClr = material_color_by_id();
                $getArt = collect(article_by_id())->pluck('art_name', 'id');
                $getItem = collect(item_by_id())->pluck('item_name', 'id');
                $getBuyer = collect(buyer_by_id())->pluck('b_shortname', 'b_id');
                $getData = collect($getData)->map(function($q)use($getStyle, $getOrder, $getClr, $getArt, $getItem, $getBuyer, $ordKeys){
                    $ord = $getOrder[$q->order_id]??'';
                    $q->checked = false;
                    $q->order_code = $ord->order_code??null;
                    $q->order_type = $ord->order_type??null;
                    $q->order_qty = $ord->order_qty??null;
                    $q->order_type_label = null;
                    if($q->order_type != null) {
                        $q->order_type_label = $ordKeys[$q->order_type]??null;
                    }

                    $q->stl_no = $getStyle[$ord->style_id]??null;
                    if (in_array($q->item_id, [23, 227, 739])) {
                        $itemId = 23;
                    } else if (in_array($q->item_id, [58, 620, 175])) {
                        $itemId = 58;
                    }  else if (in_array($q->item_id, [24, 67, 94, 95])) {
                        $itemId = 24;
                    } else {
                        $itemId = $q->item_id;
                    }
                    $q->item_name = $getItem[$itemId]??null;
                    $q->b_shortname = $getBuyer[$q->buyer_id]??null;
                    $q->art_name = $getArt[$q->art_id]??null;
                    $q->qty = round($q->qty, 2);
                    $q->clr_full_name = trim(($getClr[$q->clr_id]->clr_name)??''.' '.($getClr[$q->clr_id]->clr_addt_name??''));
                    unset($q->unit_id, $q->item_id, $q->order_id, $q->style_id, $q->clr_id, $q->art_id);
                    return $q;
                });
            }
            
            $data['type'] = 'success';
            $data['data'] = $getData;
            $data['total_qty'] = collect($getData)->sum('qty')??0;
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function saveOrdDisposal(Request $request)
    {
        // dd($request->all());
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $getData = collect($request->data)->where('checked', true)->values()->all();
            $getKeyData = collect($getData)->pluck('group_key')->unique()->values();
            $getStock = DB::table('mbm_store_inventory.st_stocks')
                ->select(
                    'id', 'receive_stock', 'leftover_qty', 'stock',
                    DB::raw("CONCAT(unit_id, '-', item_id, '-', IFNULL(order_id, 0), '-', IFNULL(clr_id, 0), '-', IFNULL(art_id, 0)) as group_key")
                )
                ->whereIn(DB::raw("CONCAT(unit_id, '-', item_id, '-', IFNULL(order_id, 0), '-', IFNULL(clr_id, 0), '-', IFNULL(art_id, 0))"), $getKeyData)
                ->get()
                ->keyBy('group_key');

            $stage = $request->stage;
            $disposalId = DB::table('mbm_store_inventory.st_disposal')
                ->insertGetId([
                    'code' => date('ymdHis').rand(100, 999),
                    'stage' => $stage,
                    'total_qty' => $request->total_qty,
                    'unit_id' => $request->unit_id,
                    'created_by' => auth()->user()->id,
                ]);

            $insetStock = [];
            $insetDisposal = [];
            $updateStock = [];
            foreach ($getData as $key => $row) {
                $groupKeyExp = explode('-', $row['group_key']);
                $unitId = $groupKeyExp[0];
                $itemId = $groupKeyExp[1];
                $orderId = $groupKeyExp[2];
                $clrId = $groupKeyExp[3];
                $artId = $groupKeyExp[4];
                // 0 = unit, 1 = item, 2 = order, 3 = clr_id, 4 = art_id
                $inventoryQuery = StInventory::where('unit_id', $unitId)
                    ->where('item_id', $itemId)
                    ->where('order_id', $orderId)
                    ->where('clr_id', $clrId)
                    ->where('art_id', $artId)
                    ->whereNotNull('roll');

                if ($stage == 2) {
                    $inventoryQuery->where('roll_stage', 2)->update(['roll_stage' => 3]);
                } else {
                    $inventoryQuery->where('roll_stage', 3)->update(['remaining_qty' => 0]);
                }
                
                $ord = [
                    'unit_id' => $unitId,
                    'item_id' => $itemId,
                    'order_id' => $orderId,
                    'clr_id' => $clrId,
                    'art_id' => $artId,
                    'order_qty' => $row['order_qty'],
                    'uom_id' => $row['uom_id'],
                    'item_type' => 1,
                ];
                if(isset($getStock[$row['group_key']])) {
                    $stock = $getStock[$row['group_key']];
                    if($stage == 2) {
                        $updateStock[] = [
                            'data' => [
                                'stock' => max($stock->stock - $row['qty'], 0),
                                'leftover_qty' => $stock->leftover_qty + $row['qty'],
                            ],
                            'keyval' => $stock->id,
                        ];
                    }else {
                        $updateStock[] = [
                            'data' => [
                                'leftover_qty' => max($stock->leftover_qty - $row['qty'], 0),
                            ],
                            'keyval' => $stock->id,
                        ];
                    }
                    
                }else {
                    $insOrd = $ord;
                    $insOrd['garment_qty'] = $row['order_qty'];
                    $insOrd['leftover_qty'] =  $stage == 2 ? $row['qty'] : 0;
                    $insetStock[] = $insOrd;
                }
                $ord['disposal_id'] = $disposalId;
                $ord['roll_data'] = $row['roll_data'];
                $ord['stage'] = $stage;
                $ord['qty'] = $row['qty'];
                $insetDisposal[] = $ord;
            }
            // dd($updateStock, $insetStock, $insetDisposal);
            // insert stock
            if (count($insetStock) > 0) {
                $chunkStockInsert = collect($insetStock)->chunk(70);
                foreach ($chunkStockInsert as $key => $n) {
                    DB::table('mbm_store_inventory.st_stocks')->insertOrIgnore(collect($n)->toArray());
                }
            }
            // insert disposal
            if (count($insetDisposal) > 0) {
                $chunkDisposalInsert = collect($insetDisposal)->chunk(70);
                foreach ($chunkDisposalInsert as $key => $n) {
                    DB::table('mbm_store_inventory.st_disposal_details')->insertOrIgnore(collect($n)->toArray());
                }
            }
            // update inventory
            if (count($updateStock) > 0) {
                $chunkedStockUpdate = array_chunk($updateStock, 100);
                foreach ($chunkedStockUpdate as $key => $update) {
                    (new QueryExtra)
                        ->table('mbm_store_inventory.st_stocks')
                        ->whereKey('id')
                        ->bulkup($update);
                }
            }
            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Rolls successfully disposed';
        } catch (\Exception $e) {
            DB::rollBack();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function accDetails(Request $request)
    {
        $group_key = explode('-',$request->grp_key);
        $order_id = $group_key[0];
        $item_id  = $group_key[1];
        $acc_details = DB::table('mbm_store_inventory.st_inventory as inv')
        ->leftJoin('mr_article as a','inv.art_id','a.id')
        ->leftJoin('mr_purchase_order as po','inv.po_id','po.po_id')
        ->leftJoin('mr_country as cnt','inv.cnt_id','cnt.cnt_id')
        ->leftJoin('mr_material_color as cl','inv.clr_id','cl.clr_id')
        ->leftJoin('mr_tape_color as t','inv.tape_id','t.id')
        ->leftJoin('mr_product_size as sz','inv.size_id','sz.id')
        ->leftJoin('mr_supplier_shades as sd','inv.shade_id','sd.id')
        ->leftJoin('mr_thread_brand as br','inv.thread_brand','br.id')
        ->leftJoin('mr_tex_count as tx','inv.tex_id','tx.id')
        ->leftJoin('uom','inv.uom_id','uom.id')
        ->where([
            'inv.order_id' => $order_id,
            'inv.item_id' => $item_id,
            'inv.inspection_type' => 'Accessories',
            // 'roll_stage' => 1
        ])
        ->selectRaw("inv.id,inv.acc_code,inv.remaining_qty,inv.booking_qty,inv.uom_id,inv.roll_stage,inv.bom_id,uom.measurement_name as uom_name,
        a.art_name,po.po_no,cnt.cnt_name,(CASE WHEN cl.clr_addt_name IS NOT NULL THEN CONCAT(cl.clr_name,' (',cl.clr_addt_name,')') ELSE cl.clr_name END) as clr_name,
        t.tape_color,sz.mr_product_pallete_name as size,inv.size_name,inv.size_length,sd.shade_name,br.name as brand_name,CONCAT(tx.tex_name,' (',tx.length,'M)', tex_type) as tex_name,
        CONCAT_WS('-',inv.order_id,
                            IFNULL(inv.item_id,0),
                            IFNULL(inv.art_id,0),
                            IFNULL(inv.po_id,0),
                            IFNULL(inv.cnt_id,0),
                            IFNULL(inv.clr_id,0),
                            IFNULL(inv.size_id,0),
                            IFNULL(inv.tape_id,0),
                            IFNULL(inv.size_name,0),
                            IFNULL(inv.size_length,0),
                            IFNULL(inv.shade_id,0),
                            IFNULL(inv.tex_id,0),
                            IFNULL(inv.thread_brand,0)
                        ) as grp_key")

        ->get()->groupBy('grp_key');
        // dd($acc_details);
        $data = $acc_details[$request->grp_key] ?? [];
        return response()->json($data);
    }

    public function accMoveToStock(Request $request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
                            // dd($request->all());
            $st_inventory = StInventory::whereIn('id', collect($request->acc_items)->pluck('id')->toArray())
                ->update([
                    'stock_qty'     => DB::raw('stock_qty + remaining_qty'),
                    'remaining_qty' => 0,
                    'updated_by'    => auth()->user()->id
                ]);
            $total_qty = collect($request->acc_items)->sum('remaining_qty');
            $uom_id = collect($request->acc_items)->first()['uom_id'] ?? null;
            $bom_id = collect($request->acc_items)->first()['bom_id'] ?? null;

            if($st_inventory)
            {
                $group_key = explode('-',$request->acc_data['grp_key']);
                $order_id = $group_key[0];
                $item_id  = $group_key[1];
                $order_data = OrderEntry::findOrFail($order_id);
                $existingStocks = StStocks::where(['order_id'=>$order_id,'item_id' => $item_id])
                    ->selectRaw(
                        "CONCAT_WS('-',order_id,
                            IFNULL(item_id,0),
                            IFNULL(art_id,0),
                            IFNULL(po_id,0),
                            IFNULL(cnt_id,0),
                            IFNULL(clr_id,0),
                            IFNULL(size_id,0),
                            IFNULL(tape_id,0),
                            IFNULL(size_name,0),
                            IFNULL(size_length,0),
                            IFNULL(shade_id,0),
                            IFNULL(tex_id,0),
                            IFNULL(thread_brand,0)
                        ) as grp_key,id"
                    )->get()->keyBy('grp_key');

                if(isset($existingStocks[$request->acc_data['grp_key']]))
                {
                    $stockId = $existingStocks[$request->acc_data['grp_key']]->id;
                    $stock = StStocks::findOrFail($stockId);
                    $stock->qty = max(0,$stock->qty - $total_qty);
                    $stock->stock = $stock->stock + $total_qty;
                    $stock->save();
                }else{
                    $item = [
                        'order_id' => $group_key[0],
                        'item_id' => $group_key[1],
                        'art_id' => $group_key[2],
                        'po_id' => $group_key[3],
                        'cnt_id' => $group_key[4],
                        'clr_id' => $group_key[5],
                        'size_id' => $group_key[6],
                        'tape_id' => $group_key[7],
                        'size_name' => $group_key[8],
                        'size_length' => $group_key[9],
                        'shade_id' => $group_key[10],
                        'tex_id' => $group_key[11],
                        'thread_brand' => $group_key[12],
                        'qty' => 0, 
                        'uom_id' => $uom_id, 'item_type' => 2,  'unit_id' => $request->unit_id, 
                        'created_by' => auth()->user()->id,  
                        'created_at' => now(),  
                        'order_qty' => $order_data->order_qty,
                        'bom_id' =>$bom_id,
                        'stock' => $total_qty, 
                        'receive_stock' => $total_qty
                    ];
                    $stock = StStocks::create($item);
                }

                if($stock)
                {
                   $data['status'] = 'success'; 
                   $data['message'] = 'Moved to stock successfully'; 
                }else{
                     $data['message'] = 'Failed to stock move'; 
                }
            }else{
                $data['message'] = 'Failed to stock move'; 
            }
            DB::commit();
        } catch (\Exception $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function returnFromRelaxation(Request $request)
    {
        DB::beginTransaction();
        try {
            $operationId = Str::uuid();
            $fabIds = collect($request->rolls)->pluck('fab_id')->toArray();

            $initialQuery = DB::table("mbm_store_inventory.fabric_color_rolls")->select("*")->whereIn('id', $fabIds)->get()->keyBy('id');

            DB::table("mbm_store_inventory.fabric_color_rolls")->whereIn('id', $fabIds)->update(['relaxation_status' => 0]);

            $mutateQuery = DB::table("mbm_store_inventory.fabric_color_rolls")->select("*")->whereIn('id', $fabIds)->get()->keyBy('id');
            TableActivityLog::createLog($operationId, FabricColorRoll::class, 'Roll', 'Roll', $mutateQuery, $initialQuery, 'roll_no', ['description' => 'Roll removed from relaxation']);
            // DB::rollBack();
            DB::commit();

            return response()->json(['status' => 'success', 'message' => 'Rolls successfully returned from relaxation.']);
        } catch (Exception $ex) {
            DB::rollBack();

            return response()->json(['status' => 'error', 'message' => $ex->getMessage()], 400);
        }
    }
}
