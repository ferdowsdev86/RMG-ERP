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
            if ($request->has('category') == 1) {
                $data = DB::table("mbm_store_inventory.st_inspection_fabric as f")
                            ->select(
                                // DB::raw("sum(f.act_yds) as total_yds"),
                                "f.inspection_id",
                                "f.gi_child_id",
                                DB::raw("CASE WHEN f.act_yds > 0 THEN f.act_yds ELSE f.inv_yds END as act_yds"),
                                // "f.act_yds",'f.inv_yds',
                                "o.unit_id", "o.mr_buyer_b_id", "o.order_id", "o.order_code", "o.order_month", "o.order_year", "o.order_delivery_date as ex_factory_date", "o.order_qty", "o.pcd", DB::raw("CASE WHEN gi.id = NULL THEN 'N/A' ELSE 'Yes' END as gate_in"), "gi.id as gi_id", "gi.gate_in_code", "f.after_clr_id", "f.reference_clr_id", "f.clr_id", "pi.id as pi_id", "pi.pi_no", DB::raw("CASE WHEN pid.id = NULL THEN 'N/A' ELSE 'Yes' END as pi"), "o.order_id", "f.id", "a.id as art_id", "a.art_name", "i.id as item_id", "i.item_name"
                            // DB::raw("CASE 
                            //             WHEN after_clr_id = NULL THEN 
                            //                 CASE WHEN reference_clr_id = NULL THEN f.`clr_id` ELSE `reference_clr_id` END
                            //             ELSE `after_clr_id` 
                            //         END as clr")
                            )
                            ->leftJoin("mbm_store_inventory.st_inspection_master as m", "m.id", "f.inspection_id")
                            ->leftJoin('cuttingedgedb.mr_order_entry as o', 'o.order_id', "f.order_id")
                            ->leftJoin("mbm_store_inventory.gate_in as gi", "gi.id", "m.gi_id")
                            ->leftJoin('mbm_store_inventory.gate_in_details as gid', "gid.id", "f.gi_child_id")
                            ->leftJoin('cuttingedgedb.mr_cat_item as i', 'i.id', 'gid.mr_cat_item_id')
                            ->leftJoin('cuttingedgedb.mr_article as a', 'a.id', 'gid.art_id')
                            ->leftJoin('cuttingedgedb.cm_pi_details as pid', "pid.id", "gid.cm_pi_details_id")
                            ->leftJoin('cuttingedgedb.cm_pi_master as pi', "pi.id", "pid.pi_id")
                            ->where('gi.receiver_unit_id', $request->unit);
                            // ->leftJoin('mbm_store_inventory.st_stocks as s', 's.order_id', 'f.order_id')
                            // ->where('s.item_id', [23, 227])
                            // ->leftJoin('cuttingedgedb.cm_pi_master as pi', "pi.id", "pid.pi_id")
                            // ->where("f.inspection_id", 2612);
                            // ->groupBy('f.order_id')

                if (isset($searchParams->order_code)) {
                    $data->where('o.order_code', 'LIKE', "%$searchParams->order_code%");
                }

                $data = $data->get();
                // $orders = array_unique($data->pluck('order_id')->toArray());

                $s = DB::table("mbm_store_inventory.st_stocks as s")
                        ->select("s.order_id", "s.clr_id", "s.qty", "s.uom_id", "o.unit_id", "o.mr_buyer_b_id", "o.order_code", "o.order_month", "o.order_year", "o.order_delivery_date as ex_factory_date", "o.order_qty", "o.pcd", "a.art_name", "i.item_name", DB::raw("CONCAT_WS('-', s.order_id, s.clr_id, a.id, i.id) as grp_key"))
                        ->leftJoin('cuttingedgedb.mr_order_entry as o', 'o.order_id', "s.order_id")
                        ->leftJoin('cuttingedgedb.mr_cat_item as i', 'i.id', 's.item_id')
                        ->leftJoin('cuttingedgedb.mr_article as a', 'a.id', 's.art_id')
                        ->where("s.item_type", 1)
                        ->where('s.unit_id', $request->unit);
                        // ->whereIn('s.order_id', [8558])
                        // ->whereIn('s.item_id', [23, 227]);
                        // ->where('s.item_type', 1);
                
                if (isset($searchParams->order_code)) {
                    $s->where('o.order_code', 'LIKE', "%$searchParams->order_code%");
                }

                $s = $s->get()
                        ->keyBy("grp_key")
                        ->map(function ($a) {
                            $a->used = false;
        
                            return $a;
                        });//->groupBy('grp_key');

                // dd($s);

                // $s = $s->map(function ($a) {
                //     $a->used = 'false';

                //     return $s;
                // });

                $colors = material_color_by_id();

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

                    $item->grp_key = $item->order_id . '-' . $item->clr . '-' . $item->art_id . '-' . $item->item_id;

                    return $item;
                })->groupBy('grp_key')->map(function($grpWise) use (&$_data) {
                    $a = $grpWise->first();
                    $a->total_yds = $grpWise->sum('act_yds');

                    $_data[] = $a;
                });
                // dd($_data);
                // ->groupBy(['order_id', 'clr'])->map(function($order_wise) use (&$_data) {
                //     // ORDER SCOPE
                //     $order_wise->map(function ($clr_wise) use (&$_data) {
                //         // COLOR SCOPE
                //         $a = $clr_wise->first();
                //         $a->total_yds = $clr_wise->sum('act_yds');

                //         $_data[] = $a;
                //     });
                // });

                // dd($_data);
                    
                $serial = 1;
                $data = collect($_data)->map(function($item) use ($buyers, $units, &$s, &$serial, $colors) {
                    // if ($item->order_id != null) {
                        if (isset($s[$item->grp_key])) {
                            // dd($s[$item->order_id][$item->clr]);
                            $s[$item->grp_key]->used = true;

                            if ($s[$item->grp_key]->uom_id == 3) { // Meter
                                // converting to yard
                                $s[$item->grp_key]->qty = $s[$item->grp_key]->qty * 1.094;
                            }
                        }

                        $item->serial = $serial;
                        $item->buyer = isset($buyers[$item->mr_buyer_b_id]) && isset($buyers[$item->mr_buyer_b_id]->b_shortname) ? $buyers[$item->mr_buyer_b_id]->b_shortname : '';
                        $item->unit = isset($units[$item->unit_id]) && isset($units[$item->unit_id]['hr_unit_short_name']) ? $units[$item->unit_id]['hr_unit_short_name'] : '';
                        $item->stock = isset($s[$item->order_id]) && isset($s[$item->order_id][$item->clr]) ? 'Yes' : 'N/A';
                        // if (isset($item->order_id])) dd([$item->order_id]);
                        // if (isset($s[$item->order_id][$item->clr])) dd($s[$item->order_id][$item->clr]->first());
                        $item->stock_qty = isset($s[$item->grp_key]) ? (float)$s[$item->grp_key]->qty : 0;
                        $item->incomplete_stock_qty = (float)$item->total_yds - $item->stock_qty;

                        if ($item->incomplete_stock_qty < 0) {
                            $item->incomplete_stock_qty = 0;
                        }

                        $item->order_month = Carbon::create()->month($item->order_month)->format('F');
                        $item->color = isset($colors[$item->clr]) ? $colors[$item->clr]->clr_name : 'N/A';
        
                        $serial++;

                        return $item;
                    // }
                })->filter();

                $s->map(function ($a) use (&$data, &$serial, $buyers, $units, $colors) {
                    if ($a->used == false) {
                        $data[] = (object)[
                            'serial' => $serial,
                            'buyer' => isset($buyers[$a->mr_buyer_b_id]) && isset($buyers[$a->mr_buyer_b_id]->b_shortname) ? $buyers[$a->mr_buyer_b_id]->b_shortname : '',
                            'unit' => isset($units[$a->unit_id]) && isset($units[$a->unit_id]['hr_unit_short_name']) ? $units[$a->unit_id]['hr_unit_short_name'] : '',
                            'order_code' => $a->order_code,
                            'order_year' => $a->order_year,
                            'pcd' => $a->pcd,
                            'ex_factory_date' => $a->ex_factory_date,
                            'order_qty' => $a->order_qty,
                            'pi_no' => '-',
                            'gate_code' => '-',
                            'stock' => 'Yes',
                            'stock_qty' => $a->qty,
                            'incomplete_stock_qty' => 0,
                            'order_month' => Carbon::create()->month($a->order_month)->Format('F'),
                            'color' => isset($colors[$a->clr_id]) ? $colors[$a->clr_id]->clr_name : 'N/A',
                        ];

                        $serial++;
                    }
                });

                // dd($s);

                // $s->map(function ($orderWise) use (&$data, &$serial, $buyers, $units, $colors) {
                //     // ORDER WISE
                //     $orderWise->map(function ($colorWise) use (&$data, &$serial, $buyers, $units, $colors) {
                //         // COLOR WISE
                //         $a = $colorWise->first();
                //         $data[] = (object)[
                //             'serial' => $serial,
                //             'buyer' => isset($buyers[$a->mr_buyer_b_id]) && isset($buyers[$a->mr_buyer_b_id]->b_shortname) ? $buyers[$a->mr_buyer_b_id]->b_shortname : '',
                //             'unit' => isset($units[$a->unit_id]) && isset($units[$a->unit_id]['hr_unit_short_name']) ? $units[$a->unit_id]['hr_unit_short_name'] : '',
                //             'order_code' => $a->order_code,
                //             'order_year' => $a->order_year,
                //             'pcd' => $a->pcd,
                //             'ex_factory_date' => $a->ex_factory_date,
                //             'order_qty' => $a->order_qty,
                //             'pi_no' => '-',
                //             'gate_code' => '-',
                //             'stock' => 'Yes',
                //             'stock_qty' => $a->qty,
                //             'incomplete_stock_qty' => 0,
                //             'order_month' => Carbon::create()->month($a->order_month)->Format('F'),
                //             'color' => isset($colors[$a->clr_id]) ? $colors[$a->clr_id]->clr_name : 'N/A',
                //         ];

                //         $serial++;
                //     });
                // });

                // dd($data);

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

                $total = (object)[
                    'serial' => -1,
                    'order_qty' => collect($data)->sum('order_qty'),
                    'incomplete_stock_qty' => collect($data)->sum('incomplete_stock_qty'),
                    'stock_qty' => collect($data)->sum('stock_qty'),  
                ];

                $page = $request->has('page') ? $request->page : 1;
                $perPage = 14;
                if ($request->has('per_page')) $perPage = $request->per_page;
                
                $offset = max(0, ($page - 1) * $perPage);
                $resultArray = array_slice($data->toArray(), $offset, $perPage);
                $paginator = new LengthAwarePaginator($resultArray, count($data->toArray()), $perPage, $page);
                $paginator->setPath(url()->current());
                $paginator->appends(['per_page' => $perPage]);

                $data = [
                    'data' => extract_paginated_response($paginator->toArray()),
                    'summary' => $total,
                ];

                return response()->json($data);        
            }
        } catch (Exception $e) {
            return response()->json(['type' => 'error', 'message' => $e->getMessage()], 400);
        }
    }

    public function openTimeLine(Request $request)
    {
        // dd($request->all());

        $data = DB::table("mbm_store_inventory.st_inspection_fabric as f")
                    ->where("inspection_id", $request->inspection_id)
                    ->where('gi_child_id', $request->gi_child_id)
                    ->get();

        $shrinkageCount = 0;
        $fourPointCount = 0;

        $data->map(function ($item) use (&$shrinkageCount, &$fourPointCount) {
            if ($item->shrinkage_width != 0) {
                $shrinkageCount++;
            }

            if ($item->avg_point != 0) {
                $fourPointCount++;
            }
        });
        // dd($data->count(), $shrinkageCount, $fourPointCount);

        $response = [];

        $response['shade_shrinkage_status'] = $shrinkageCount > 0 ? 'Yes' : 'No';

        $response['shade_shrinkage_percent'] =  $shrinkageCount / $data->count() * 100;

        $response['four_point_status'] = $fourPointCount > 0 ? 'Yes' : 'No';
        
        $response['four_point_percent'] = $fourPointCount / $data->count() * 100;

        return response()->json($response);
    }
}
