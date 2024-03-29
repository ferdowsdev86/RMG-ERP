<?php

namespace App\Http\Controllers\StoreInventory;

use App\Exports\StoreInventory\ErpStore\GateInToInventory;
use Exception;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Inventory\MrCatItem;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\StoreInventory\StStocks;
use App\Models\StoreInventory\Setup\Bin;
use App\Models\StoreInventory\StInventory;
use App\Exceptions\UserDisplayableException;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\StoreInventory\StoreInventoryStocks;
use App\Exports\StoreInventory\ErpStore\ErpStockReport;
use App\Exports\StoreInventory\ErpStore\InventoryTransaction;
use App\Exports\StoreInventory\ErpStore\ReceiveIssueTransactionReport;

class GateIn2InventoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response|\Illuminate\Contracts\View\Factory|\Illuminate\View\View 
     */
    public function index()
    {
        $units = [];

        unit_by_id()->map(function ($unit) use (&$units) {
            if (in_array($unit['hr_unit_id'], [1, 2, 3])) {
                $units[] = [
                    'label' => $unit['hr_unit_short_name'],
                    'value' => $unit['hr_unit_id'],
                ];
            }
            
        });

        $data = [
            'units' => $units,
            'categories' => [
                [
                    'label' => 'Fabric',
                    'value' => 1,
                ],
                [
                    'label' => 'Accessories',
                    'value' => 2,
                ]
            ]
        ];

        return view("store_inventory.gate-in-to-inventory.list", compact('data'));
    }

    public function getReport(Request $request)
    {
        // try {
            if (!$request->has('unit')) {
                throw new UserDisplayableException("Please mention Unit.");
            }

            if (!$request->has('category')) {
                throw new UserDisplayableException("Please mention type.");
            }
 
            if (!in_array($request->category, [1, 2])) {
                throw new UserDisplayableException("Category must be fabric or accessories");
            }

            $buyers = buyer_by_id()->toArray();
            $units = unit_by_id();
            if ($request->has('category') == 1) {
                $data = DB::table("mbm_store_inventory.st_inspection_fabric as f")
                            ->select(
                                // DB::raw("sum(f.act_yds) as total_yds"), 
                                "f.act_yds",
                                "o.unit_id", "o.mr_buyer_b_id", "o.order_code", "o.order_month", "o.order_year", "o.order_delivery_date as ex_factory_date", "o.order_qty", "o.pcd", DB::raw("CASE WHEN gi.id = NULL THEN 'N/A' ELSE 'Yes' END as gate_in"), "f.after_clr_id", "f.reference_clr_id", "f.clr_id",  DB::raw("CASE WHEN pid.id = NULL THEN 'N/A' ELSE 'Yes' END as pi"), "o.order_id", "f.id"
                            // DB::raw("CASE 
                            //             WHEN after_clr_id = NULL THEN 
                            //                 CASE WHEN reference_clr_id = NULL THEN f.`clr_id` ELSE `reference_clr_id` END
                            //             ELSE `after_clr_id` 
                            //         END as clr")
                            )
                            ->leftJoin("mbm_store_inventory.st_inspection_master as m", "m.id", "f.inspection_id")
                            ->leftJoin('cuttingedgedb.mr_order_entry as o', 'o.order_id', "f.order_id")
                            ->leftJoin("mbm_store_inventory.gate_in as gi", "gi.id", "m.gi_id")
                            ->leftJoin('mbm_store_inventory.gate_in_details as gid', "gid.gate_in_id", "gi.id")
                            ->leftJoin('cuttingedgedb.cm_pi_details as pid', "pid.id", "gid.cm_pi_details_id")
                            // ->leftJoin('mbm_store_inventory.st_stocks as s', 's.order_id', 'f.order_id')
                            // ->where('s.item_id', [23, 227])
                            // ->leftJoin('cuttingedgedb.cm_pi_master as pi', "pi.id", "pid.pi_id")
                            // ->where("f.inspection_id", 42)
                            // ->groupBy('f.order_id')
                            ->get();

                // $orders = array_unique($data->pluck('order_id')->toArray());

                $s = DB::table("mbm_store_inventory.st_stocks as s")
                        ->select("s.order_id", "s.clr_id", "s.qty", "o.unit_id", "o.mr_buyer_b_id", "o.order_code", "o.order_month", "o.order_year", "o.order_delivery_date as ex_factory_date", "o.order_qty", "o.pcd")
                        ->leftJoin('cuttingedgedb.mr_order_entry as o', 'o.order_id', "s.order_id")
                        ->where("s.item_type", 1)
                        // ->whereIn('s.order_id', $orders)
                        ->whereIn('s.item_id', [23, 227])->get()->keyBy("order_id")->groupBy(['order_id', 'clr_id']);

                // dd($s);

                $_data = [];

                $data = $data->map(function($item) {
                    $item->clr = $item->after_clr_id;
                    if ($item->clr == null) {
                        $item->clr = $item->reference_clr_id;
                    }
                    if ($item->clr == null) {
                        $item->clr = $item->clr_id;
                    }

                    return $item;
                })->groupBy(['order_id', 'clr'])->map(function($order_wise) use (&$_data) {
                    // ORDER SCOPE
                    $order_wise->map(function ($clr_wise) use (&$_data) {
                        // COLOR SCOPE
                        $a = $clr_wise->first();
                        $a->total_yds = $clr_wise->sum('act_yds');

                        $_data[] = $a;
                    });
                });

                // dd($_data);
                    
                $serial = 1;
                $data = collect($_data)->map(function($giItem) use ($buyers, $units, $s, &$serial) {
                    if ($giItem->order_id != null) {
                        $giItem->serial = $serial;
                        $giItem->buyer = isset($buyers[$giItem->mr_buyer_b_id]) ? $buyers[$giItem->mr_buyer_b_id]->b_shortname : '';
                        $giItem->unit = isset($units[$giItem->unit_id]) ? $units[$giItem->unit_id]['hr_unit_short_name'] : '';
                        $giItem->stock = isset($s[$giItem->order_id]) && isset($s[$giItem->order_id][$giItem->clr]) ? 'Yes' : 'N/A';
                        // if (isset($giItem->order_id])) dd([$giItem->order_id]);
                        // if (isset($s[$giItem->order_id][$giItem->clr])) dd($s[$giItem->order_id][$giItem->clr]->first());
                        $giItem->stock_qty = isset($s[$giItem->order_id]) && isset($s[$giItem->order_id][$giItem->clr]) ? (float)$s[$giItem->order_id][$giItem->clr]->first()->qty : 0;
                        $giItem->incomplete_stock_qty = (float)$giItem->total_yds - $giItem->stock_qty;

                        if ($giItem->incomplete_stock_qty < 0) {
                            $giItem->incomplete_stock_qty = 0;
                        }

                        $giItem->order_month = Carbon::create()->month($giItem->order_month)->format('F');
        
                        $serial++;

                        return $giItem;
                    }
                })->filter();

                if ($request->has('action')) {
                    $data = $data->toArray();
                    // dump(count($data));
                    array_push($data, (object)[
                        'serial' => -1,
                        'order_qty' => collect($data)->sum('order_qty'),
                        'incomplete_stock_qty' => collect($data)->sum('incomplete_stock_qty'),
                        'stock_qty' => collect($data)->sum('stock_qty'),  
                    ]);

                    // dump(count($data));
                    // die;

                    return Excel::download(new GateInToInventory(
                        $data, 
                        [
                            'title' => "Gate In To Inventory Report",
                        ]
                    ), "gate-in-to-inventory.xlsx");
                }
                
                // dd($x[1], $x[2]);

                $page = $request->has('page') ? $request->page : 1;
                $perPage = 14;
                if ($request->has('per_page')) $perPage = $request->per_page;
                
                $offset = max(0, ($page - 1) * $perPage);
                $resultArray = array_slice($data->toArray(), $offset, $perPage);
                $paginator = new LengthAwarePaginator($resultArray, count($data->toArray()), $perPage, $page);
                $paginator->setPath(url()->current());
                $paginator->appends(['per_page' => $perPage]);

                $data = [
                    'data' => extract_paginated_response($paginator->toArray())
                ];

                return response()->json($data);        
            }
        // } catch (Exception $e) {
        //     return response()->json(['type' => 'error', 'message' => $e->getMessage()], 400);
        // }
    }
}
