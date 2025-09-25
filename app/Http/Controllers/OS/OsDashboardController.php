<?php

namespace App\Http\Controllers\OS;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class OsDashboardController extends Controller
{
    public function getOsOrderData(Request $request)
    {
        // dd($request->all());
        $osProductions = DB::table("mbm_os.os_orders as os")
            ->select(
                DB::raw("'' as unit_name"),
                "os.id as os_order_id",
                "os.order_qty",
                "ou.shortcode", 
                "os.style",
                "os.os_order_code",
                "os.odd as delivery_date",
                DB::raw("SUM(odp.clr_qty) as plan_qty"), 
                // DB::raw("COALESCE(SUM(odp.clr_qty) - SUM(odp.finish_qty + odp.packing_qty + odp.ship_qty), 0) as prod_qty"),
                DB::raw("COALESCE(SUM(odp.cutting_qty), 0) as cutting_qty"),
                DB::raw("COALESCE(SUM(odp.sewing_qty), 0) as prod_qty"),
                DB::raw("COALESCE(SUM(odp.finish_qty), 0) as ready_to_ship_qty"),
                DB::raw("COALESCE(SUM(odp.ship_qty), 0) as ship_qty"),
                DB::raw("DATE_FORMAT(STR_TO_DATE(os.month_year, '%Y-%m'), '%b-%y') as prod_month_year")
            )
            ->leftJoin("mbm_os.os_units as ou", "ou.id", "os.os_unit_id")
            ->leftJoin("mbm_os.os_order_color as odp", "odp.os_order_id", "os.id")
            ->leftJoin("mr_material_color as mmc", "mmc.clr_id", "odp.clr_id")
            ->when(!empty($request->os_unit_id), function ($q) use ($request) {
                $q->where('os.os_unit_id', $request->os_unit_id);
            })
            ->when(!empty($request->buyer_id), function ($q) use ($request) {
                $q->where('os.mr_buyer_id', $request->buyer_id);
            })
            ->when(!empty($request->month_year), function ($q) use ($request) {
                $q->where('os.month_year', $request->month_year);
            })
            ->groupBy(
                "ou.shortcode",
                "prod_month_year",
                "ou.unit_name",
                "os.id", "ou.shortcode", "os.os_order_code"
            )
            // ->havingRaw("SUM(odp.cutting_qty) + SUM(odp.sewing_qty) + SUM(odp.wash_qty) + SUM(odp.wash_send) + SUM(odp.finish_qty) + SUM(odp.packing_qty) + SUM(odp.ship_qty) > 0")
            ->get();
            
        if ($osProductions->count() == 0) {
            return response()->json(['data' => [
                'total' => 0,
                'details' => [],
            ], 'message' => 'No production found!', 'status' => "info"], 200);
        }
            
        $unitName = '';
        if ($osProductions->count() > 0) {
            $unitName = $osProductions->first()->unit_name;
        }
        $ordIds = collect($osProductions)->pluck('os_order_id')->unique()->values();
        $latestSewingQty = $this->getLatestSewingQty($ordIds);
        // dd($latestSewingQty);
        $today = Carbon::today();
        $osProductions = $osProductions
            ->groupBy(['prod_month_year', 'shortcode'])
            ->map(function ($items) use($latestSewingQty, $today){
                // First, map the details
                $details = $items->map(function ($item) use($latestSewingQty, $today){
                    $item = collect($item)->map(function($q)use($latestSewingQty, $today){
                        $orderQty = $q->order_qty ?? 0;
                        $sewingQty = $q->prod_qty ?? 0;
                        $deliveryDate = $q->delivery_date ? Carbon::parse($q->delivery_date) : null;
                        $lastSewQty = $latestSewingQty[$q->os_order_id] ?? 0;
                        $q->last_sewing_qty = $lastSewQty;
                        $q->achieve_days = '-';
                        $q->status = false;
                        $remainSewDays = max(0, $today->diffInDays($deliveryDate->copy()->subDays(7), false));
                        
                        if ($sewingQty >= $orderQty) {
                            // Order is fully sewn, no action needed
                            return $q;
                        }
                        if ($remainSewDays === 0) {
                            // Deadline is today or past
                            $q->status = true;
                            return $q;
                        }

                        if ($remainSewDays > 0 && $sewingQty == 0) {
                            // No sewing started and time remains
                            $days = $orderQty < 5000 ? 7 : ($orderQty <= 10000 ? 12 : 15);
                            $tseDays = $today->copy()->addDays($days);
                            if($days > $remainSewDays) {
                                $q->status = true;
                            }else{
                                $q->status = false;
                            }
                            return $q;
                        }

                        $remainingQty = max(0, $orderQty - $sewingQty);
                        $sewAchieveDays = $lastSewQty > 0 ? ceil($remainingQty / $lastSewQty) : PHP_INT_MAX;
                        // If not achievable within remaining days → mark as risky
                        if ($sewAchieveDays > $remainSewDays) {
                            $q->status = true;
                        }
                        $q->achieve_days = (int)$sewAchieveDays??0;
                        return $q;
                    });

                    return [
                        'details' => $item,
                        'total' => [
                            'plan_qty' => round($item->sum('plan_qty'), 2),
                            'cutting_qty' => round($item->sum('cutting_qty'), 2),
                            'prod_qty' => round($item->sum('prod_qty'), 2),
                            'ready_to_ship_qty' => round($item->sum('ready_to_ship_qty'), 2),
                            'ship_qty' => round($item->sum('ship_qty'), 2),
                        ]
                    ];
                });

                // Then calculate totals for the group
                $totals = [
                    'plan_qty' => round($details->sum(function($d) { return $d['total']['plan_qty']; }), 2),
                    'cutting_qty' => round($details->sum(function($d) { return $d['total']['cutting_qty']; }), 2),
                    'prod_qty' => round($details->sum(function($d) { return $d['total']['prod_qty']; }), 2),
                    'ready_to_ship_qty' => round($details->sum(function($d) { return $d['total']['ready_to_ship_qty']; }), 2),
                    'ship_qty' => round($details->sum(function($d) { return $d['total']['ship_qty']; }), 2),
                ];

                return [
                    'details' => $details,
                    'total' => $totals
                ];
            });

        $total = [
            "plan_qty" => 0,
            "cutting_qty" => 0,
            "prod_qty" => 0,
            "ready_to_ship_qty" => 0,
            "ship_qty" => 0
        ];
        $osProductions->map(function ($item) use (&$total) {
            $total['plan_qty'] += $item['total']['plan_qty'];
            $total['cutting_qty'] += $item['total']['cutting_qty'];
            $total['prod_qty'] += $item['total']['prod_qty'];
            $total['ready_to_ship_qty'] += $item['total']['ready_to_ship_qty'];
            $total['ship_qty'] += $item['total']['ship_qty'];
        });

        $total['plan_qty'] = round($total['plan_qty'], 2);
        $total['cutting_qty'] = round($total['cutting_qty'], 2);
        $total['prod_qty'] = round($total['prod_qty'], 2);
        $total['ready_to_ship_qty'] = round($total['ready_to_ship_qty'], 2);
        $total['ship_qty'] = round($total['ship_qty'], 2);
        // dd($osProductions);
        $data = [
            'unit_name' => $unitName,
            'details' => $osProductions,
            'total' => $total,
        ];

        return response()->json(['data' => $data, 'message' => 'Data retrive successful!', 'status' => "success"], 200);

        // dd($osProductions);
    }

    public function getLatestSewingQty($ordIds)
    {
        $subquery = DB::table('mbm_os.os_daily_productions')
            ->select('os_order_id', 'clr_id', 'po_id', DB::raw('MAX(prod_date) as latest_prod_date'))
            // ->whereIn(DB::raw("CONCAT(os_order_id, '-', clr_id, '-', po_id)"), $ordClrIds)
            ->whereIn('os_order_id', $ordIds)
            ->where('sewing_qty', '>', 0)
            ->groupBy('os_order_id');

        $latestSewingQty = DB::table('mbm_os.os_daily_productions as p')
            ->joinSub($subquery, 'latest', function ($join) {
                $join->on('p.os_order_id', '=', 'latest.os_order_id')
                     // ->on('p.clr_id', '=', 'latest.clr_id')
                     // ->on('p.po_id', '=', 'latest.po_id')
                     ->on('p.prod_date', '=', 'latest.latest_prod_date');
            })
            // ->whereIn(DB::raw("CONCAT(p.os_order_id, '-', p.clr_id, '-', p.po_id)"), $ordClrIds)
            ->whereIn('p.os_order_id', $ordIds)
            ->where('sewing_qty', '>', 0)
            ->select(
                'p.os_order_id', 
                // 'p.clr_id', 'p.po_id', 
                DB::raw('SUM(p.sewing_qty) as total_sewing_qty'), 
                // DB::raw("CONCAT(p.os_order_id, '-', p.clr_id, '-', p.po_id) as ord_clr")
            )
            ->groupBy('os_order_id')
            // ->get();
            ->pluck('total_sewing_qty', 'os_order_id');
        return $latestSewingQty;
    }

    private function _osNTbaOrder(Request $request) 
    {
        $months = collect();
        $start = Carbon::now()->startOfMonth(); // start from previous month

        for ($i = 0; $i < 6; $i++) {
            $months->push($start->copy()->addMonths($i)->format('Y-m'));
        }

        $tbaOrders = DB::table('mr_order_entry')
            ->select(
                DB::raw("CONCAT(order_year, '-', LPAD(order_month, 2, '0')) as month_year"),
                'mr_buyer_b_id',
                DB::raw("SUM(order_qty) as total_qty")
            )
            ->where('is_tba', true)
            ->where('os_status', 0)
            ->whereBetween(
                DB::raw("CONCAT(order_year, '-', LPAD(order_month, 2, '0'))"),
                [$months->first(), $months->last()]
            )
            ->whereNotNull('mr_buyer_b_id')
            ->groupBy('order_year', 'order_month', 'mr_buyer_b_id')
            ->get();

        // Build buyer-wise month data
        $tbaBuyerMonData = $months->mapWithKeys(function ($monthYear) use ($tbaOrders) {
            $monthOrders = $tbaOrders->where('month_year', $monthYear);

            $buyerData = $monthOrders
                ->groupBy('mr_buyer_b_id', true)
                ->map(function ($buyerOrders) {
                    return $buyerOrders->sum('total_qty'); // sum for this buyer
                })
                ->map(function ($qty, $buyerId) use($monthYear) {
                    // return [$buyerId => $qty];
                    return [
                        'month_year' => $monthYear,
                        'buyer_id'   => $buyerId,
                        'qty'        => $qty,
                        'status'     => false
                    ]; 
                });

            return [$monthYear => $buyerData];
        });

        // Query with fixed month_year formatting
        $ordQuery = DB::table('mbm_os.os_order_color as oc')
            ->select(
                'oc.os_order_id', 'o.mr_order_code', 'o.os_order_code', 'o.os_unit_id',
                'o.order_qty', 'o.category', 'o.odd as delivery_date',
                DB::raw("DATE_FORMAT(STR_TO_DATE(o.month_year, '%Y-%c'), '%Y-%m') as month_year"),
                'oc.clr_qty', 'oc.cutting_qty', 'oc.sewing_qty',
                'oc.wash_send', 'oc.wash_qty', 'oc.finish_qty',
                'oc.packing_qty', 'oc.ship_qty', 'mr_buyer_id',
                DB::raw("CONCAT_WS('-', oc.os_order_id, oc.clr_id, oc.po_id) as ord_clr")
            )
            ->leftJoin('mbm_os.os_orders as o', 'o.id', '=', 'oc.os_order_id')
            ->where('o.category', 1)
            ->where('o.order_qty', '>', 0);

        // Optional single month filter from request
        if (!empty($request->month_year)) {
            $ordQuery->where(
                DB::raw("DATE_FORMAT(STR_TO_DATE(o.month_year, '%Y-%c'), '%Y-%m')"),
                $request->month_year
            );
        } else {
            $ordQuery->whereBetween(
                DB::raw("DATE_FORMAT(STR_TO_DATE(o.month_year, '%Y-%c'), '%Y-%m')"),
                [$months->first(), $months->last()]
            );
        } 

        // Fetch data
        $orders = collect($ordQuery->get());

        // previous months order list
        $preOrdQuery = DB::table('mbm_os.os_order_color as oc')
            ->select(
                'o.mr_order_code', 'o.os_order_code', 'o.os_unit_id',
                'o.order_qty', 'o.category',
                DB::raw("DATE_FORMAT(STR_TO_DATE(o.month_year, '%Y-%c'), '%Y-%m') as month_year"),
                'oc.clr_qty', 'oc.cutting_qty', 'oc.sewing_qty',
                'oc.wash_send', 'oc.wash_qty', 'oc.finish_qty',
                'oc.packing_qty', 'oc.ship_qty', 'mr_buyer_id',
                DB::raw("CONCAT_WS('-', oc.os_order_id, oc.clr_id, oc.po_id) as ord_clr")
            )
            ->leftJoin('mbm_os.os_orders as o', 'o.id', '=', 'oc.os_order_id')
            ->where('oc.status', 1)
            ->where('o.category', 1)
            ->where('o.status', 1)
            ->where('o.order_qty', '>', 0)
            ->where('o.month_year', '<', date('Y-m'));
            // ->where(
            //     DB::raw("DATE_FORMAT(STR_TO_DATE(o.month_year, '%Y-%c'), '%Y-%m')"), '<',$months->first()
            // );

        // Optional single month filter from request
        if (!empty($request->month_year)) {
            $preOrdQuery->where(
                DB::raw("DATE_FORMAT(STR_TO_DATE(o.month_year, '%Y-%c'), '%Y-%m')"), '<',$request->month_year
            );
        }

        // Fetch data
        $preOrders = collect($preOrdQuery->get());
        // dd($preOrders);
        // Unit names
        $unitNames = DB::table('mbm_os.os_units')->pluck('shortcode', 'id');

        $preOrderData['data'] = collect($preOrders)->groupBy('os_unit_id')->map(function ($unitOrders, $unitId) use ($unitNames) {
            $monthlyOrderQty = $unitOrders->groupBy('month_year')->map(function ($orders) {
                return $orders->sum('clr_qty');
            });

            return [
                'name'    => $unitNames[$unitId] ?? 'Unknown Unit',
                'unit_id' => $unitId,
                'data' => $unitOrders,
                'summary' => $this->generateSummary($unitOrders),
                'monthly_qty' => $monthlyOrderQty
            ];
        })->values();
        $preOrderData['summary'] = $this->generateSummary($preOrders);
        $preOrderData['month_list'] = $preOrders->pluck('month_year')
            ->unique()
            ->sort()
            ->mapWithKeys(function ($month) {
                return [
                    $month => \Carbon\Carbon::createFromFormat('Y-m', $month)->format('M-y')
                ];
            });
        $preOrderData['month_count'] = count($preOrderData['month_list'])+1;
        $allMonYr = $months;
        // dd($preOrderData['data']);
        // Buyer quantities by unit + month
        $ordClrIds = $orders->pluck('ord_clr')->unique()->values();
        $ordIds = $orders->pluck('os_order_id')->unique()->values();
        $latestSewingQty = $this->getLatestSewingQty($ordIds);
        // dd($latestSewingQty);
        $today = Carbon::today();
        $buyerMonData = $orders
            ->groupBy('os_unit_id') // Group by unit
            ->map(function ($unitOrders) use ($allMonYr, $latestSewingQty, $today) {
                return $allMonYr->mapWithKeys(function ($monthYear) use ($unitOrders, $latestSewingQty, $today) {
                    // Filter orders by month_year
                    $monthOrders = $unitOrders->where('month_year', $monthYear);
                    // Group by buyer
                    $buyerData = $monthOrders
                        ->groupBy('mr_buyer_id', true)
                        ->map(function ($buyerOrders, $buyerId) use($latestSewingQty, $today, $monthYear) {
                            $checkStatus = collect($buyerOrders)
                                ->groupBy('os_order_code')
                                ->map(function ($orders) use ($latestSewingQty, $today) {
                                    $order = $orders->first();
                                    $orderQty = $order->order_qty ?? 0;
                                    $sewingQty = $orders->sum('sewing_qty') ?? 0;

                                    if ($sewingQty >= $orderQty) {
                                        // Order is fully sewn, no action needed
                                        return false;
                                    }

                                    $deliveryDate = $order->delivery_date ? Carbon::parse($order->delivery_date) : null;

                                    if (!$deliveryDate) {
                                        // If delivery date is missing, assume status is not urgent
                                        return false;
                                    }

                                    $sewDeliveryDate = $deliveryDate->copy()->subDays(7);
                                    $remainSewDays = max(0, $today->diffInDays($sewDeliveryDate, false));

                                    if ($remainSewDays === 0) {
                                        // Deadline is today or past
                                        return true;
                                    }

                                    if ($remainSewDays > 0 && $sewingQty == 0) {
                                        // No sewing started and time remains
                                        // check condition
                                        $days = $orderQty < 5000 ? 7 : ($orderQty <= 10000 ? 12 : 15);
                                        $tseDays = $today->copy()->addDays($days);
                                        if($days > $remainSewDays) {
                                            return true;
                                        }else{
                                            return false;
                                        }
                                    }

                                    $ordClrKey = $order->ord_clr;
                                    $ordId = $order->os_order_id;
                                    $lastSewQty = $latestSewingQty[$ordId] ?? 0;

                                    $sewingRemainingQty = max(0, $orderQty - $sewingQty);

                                    // Estimate how many days it would take to finish at current daily rate
                                    $sewAchieveDays = $lastSewQty > 0 ? ceil($sewingRemainingQty / $lastSewQty) : PHP_INT_MAX;
                                    if ($sewAchieveDays > $remainSewDays) {
                                        return true;
                                    }else {
                                        return false;
                                    }
                                });

                            // Return final summary per buyer
                            return [
                                'month_year' => $monthYear,
                                'buyer_id'   => $buyerId,
                                'qty'        => $buyerOrders->unique('os_order_code')->sum('order_qty') ?? 0,
                                'status'     => $checkStatus->contains(true)
                            ]; 
                        });
                    return [$monthYear => $buyerData];
                });
            });
        $buyerMonData = collect($buyerMonData)->put('TBA', $tbaBuyerMonData);
        /*dd($tbaBuyerMonData, $buyerMonData);
        $buyerMonData = $orders
            ->groupBy('os_unit_id') // Group by unit
            ->map(function ($unitOrders) use ($allMonYr, $latestSewingQty) {
                return $allMonYr->mapWithKeys(function ($monthYear) use ($unitOrders, $latestSewingQty) {
                    // Filter orders by month_year
                    $monthOrders = $unitOrders->where('month_year', $monthYear);

                    // Group by buyer
                    $buyerData = $monthOrders
                        ->groupBy('mr_buyer_id')
                        ->map(function ($buyerOrders) use($latestSewingQty) {
                            // Sum qty per buyer (unique by order_code if needed)
                            return $buyerOrders->unique('os_order_code')->sum('order_qty');
                        })
                        ->map(function ($qty, $buyerId) {
                            // Format as {buyerId: qty}
                            return [$buyerId => $qty];
                        })
                        ->values(); // reset keys so it becomes array not object

                    return [$monthYear => $buyerData];
                });
            });

        $buyerMonData = collect($buyerMonData)->put('TBA', $tbaBuyerMonData);
        */
        // dd($buyerMonData);
        $buyerMonData = $buyerMonData->map(function ($buyerWise) {
            return $buyerWise->map(function ($monthWise) {
                return [
                    'buyer' => $monthWise,
                    'total' => $monthWise->sum('qty')??0
                ];
            });
        });

        // Unique buyers by month (from orders + TBA orders)
        $buyersByMonth = $allMonYr->mapWithKeys(function ($monthYear) use ($orders, $tbaOrders) {
            $buyerIdsFromOrders = $orders
                ->where('month_year', $monthYear)
                ->pluck('mr_buyer_id');

            $buyerIdsFromTba = $tbaOrders
                ->where('month_year', $monthYear)
                ->pluck('mr_buyer_b_id'); // note: different column name

            // Merge and make unique
            $buyerIds = $buyerIdsFromOrders
                ->merge($buyerIdsFromTba)
                ->unique()
                ->values(); // reset index

            return [$monthYear => $buyerIds];
        });

        // Overall summary
        $summary = $this->generateSummary($orders);

        // Prepare default categories
        $defaultCategories = collect([
            1 => 'UnOfficial',
            // 2 => 'Official'
        ]);

        // Group by category, fallback to empty if not exists
        $categoryWiseData = $defaultCategories->map(function ($categoryName, $catId) use ($orders, $unitNames) {
            $groupedOrders = $orders->where('category', $catId);

            // Group by unit
            $unitData = $groupedOrders->groupBy('os_unit_id')->map(function ($unitOrders, $unitId) use ($unitNames) {
                return [
                    'name'    => $unitNames[$unitId] ?? 'Unknown Unit',
                    'unit_id' => $unitId,
                    'summary' => $this->generateSummary($unitOrders),
                ];
            })->values();

            return [
                'name'    => $categoryName,
                'cat_id'  => $catId,
                'data'    => $unitData,
                'summary' => $this->generateSummary($groupedOrders),
            ];
        })->values();

        $data['type'] = 'success';
        $data['values'] = [
            'summary' => $summary,
            'data' => $categoryWiseData,
        ];
        $data['unit_name'] = $unitNames;
        $data['pre_order_data'] = $preOrderData;
        $data['order_data'] = $buyerMonData;
        $data['order_data_keys'] = $buyersByMonth;

        return $data;
    }

    public function dashbardData(Request $request)
    {
        $data['type'] = 'error';
        try {
            return $this->_osNTbaOrder($request);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();   
        }
        return response()->json($data);
    }

    public function prodData(Request $request)
    {
        $data['type'] = 'error';
        try {
            $ordQuery = DB::table('mbm_os.os_daily_productions as oc')
                ->select('o.mr_order_code', 'o.os_order_code', 'o.os_unit_id', 'o.order_qty', 'o.category', 'oc.clr_qty', 'oc.cutting_qty', 'oc.sewing_qty', 'oc.wash_send', 'oc.wash_qty', 'oc.finish_qty', 'oc.packing_qty', 'oc.ship_qty',
                    DB::raw("CONCAT_WS('-', oc.os_order_id, oc.clr_id, oc.po_id) as ord_clr")
                )
                ->leftJoin('mbm_os.os_orders as o', 'o.id', 'oc.os_order_id')
                ->where('o.status', 1)
                ->where('o.category', 1);
            if(isset($request->prod_date) && $request->prod_date != ''){
                $ordQuery->where('oc.prod_date', $request->prod_date);
            }

            // Fetch data
            $orders = collect($ordQuery->get());

            // Overall summary
            $summary = $this->generateSummary($orders);

            // Unit names
            $unitNames = DB::table('mbm_os.os_units')->pluck('shortcode', 'id');

            // Prepare default categories
            $defaultCategories = collect([
                1 => 'UnOfficial',
                // 2 => 'Official'
            ]);

            // Group by category, fallback to empty if not exists
            $categoryWiseData = $defaultCategories->map(function ($categoryName, $catId) use ($orders, $unitNames) {
                $groupedOrders = $orders->where('category', $catId);

                // Group by unit
                $unitData = $groupedOrders->groupBy('os_unit_id')->map(function ($unitOrders, $unitId) use ($unitNames) {
                    return [
                        'name'    => $unitNames[$unitId] ?? 'Unknown Unit',
                        'unit_id' => $unitId,
                        'summary' => $this->generateSummary($unitOrders),
                    ];
                })->values();

                return [
                    'name'    => $categoryName,
                    'cat_id'  => $catId,
                    'data'    => $unitData,
                    'summary' => $this->generateSummary($groupedOrders),
                ];
            })->values();
            // dd($categoryWiseData);
            /*$groupedData = $collection->groupBy('os_unit_id')->mapWithKeys(function ($unitOrders, $unitId) use ($unitNames) {
                return [$unitId => [
                    'name'    => $unitNames[$unitId] ?? null,
                    'unit_id' => $unitId,
                    'summary' => $this->generateSummary($unitOrders)
                ]];
            })->values();*/

            $data['type'] = 'success';
            $data['values'] = [
                'summary' => $summary,
                'data' => $categoryWiseData,
                // 'data' => $groupedData->values(),
            ];
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();   
        }
        return response()->json($data);
    }

    public function dashbardDetailsData(Request $request)
    {
        $data['type'] = 'error';
        // dd($request->all());
        try {
            /*$input = isset($request->fields)?(json_decode($request->fields)??[]):[];
            // dd($input);
            if(isset($input) && isset($inpu->prod_month_search_flag) && $inpu->prod_month_search_flag == true && !empty($inpu->prod_start_date) &&  !empty($inpu->prod_end_date)) {
                $ordQuery = DB::table('mbm_os.os_daily_productions as oc')
                ->select(
                    'o.id as order_id', 'o.os_unit_id', 'o.os_order_code', 'o.category', 'o.mr_order_code', 'o.buyer_id', 'o.style', 'o.season', 'o.product_type', 'o.order_qty', 'o.month_year', 'o.odd', 'o.pcd', 'o.cm', 'o.type', 'o.order_fob', 'oc.delivery_date', 'oc.clr_id', 'oc.po_no', 'oc.clr_qty', 'oc.cutting_qty', 'oc.sewing_qty', 'oc.wash_send', 'oc.wash_qty', 'oc.finish_qty', 'oc.packing_qty', 'oc.ship_qty',
                        DB::raw('o.order_qty * o.order_fob as fob'),
                        DB::raw('o.order_qty * o.cm as ord_cm'),
                    DB::raw("CONCAT_WS('-', oc.os_order_id, oc.clr_id, oc.po_id) as ord_clr")
                )
                ->leftJoin('mbm_os.os_orders as o', 'o.id', '=', 'oc.os_order_id')
                ->where('o.category', 1)
                ->whereBetween('oc.prod_date', [$inpu->prod_start_date, $inpu->prod_end_date]);
                if (!empty($request->unit_id)) {
                    $ordQuery->where('o.os_unit_id', $request->unit_id);
                }

            } else {
                $ordQuery = DB::table('mbm_os.os_orders as o')
                    ->select(
                        'o.id as order_id', 'o.os_unit_id', 'o.os_order_code', 'o.category', 'o.mr_order_code', 'o.buyer_id', 'o.style', 'o.season', 'o.product_type', 'o.order_qty', 'o.month_year', 'o.odd', 'o.pcd', 'o.cm', 'o.type', 'o.order_fob', 'oc.delivery_date', 'oc.clr_id', 'oc.po_no', 'oc.clr_qty', 'oc.cutting_qty', 'oc.sewing_qty', 'oc.wash_send', 'oc.wash_qty', 'oc.finish_qty', 'oc.packing_qty', 'oc.ship_qty',
                        DB::raw('o.order_qty * o.order_fob as fob'),
                        DB::raw('o.order_qty * o.cm as ord_cm'),
                        DB::raw("CONCAT(o.id, '-', oc.clr_id, '-', oc.po_id) as ord_clr")
                    )
                    ->leftJoin('mbm_os.os_order_color as oc', 'o.id', '=', 'oc.os_order_id')
                    ->where('o.category', $request->category);

                if (!empty($request->unit_id)) {
                    $ordQuery->where('o.os_unit_id', $request->unit_id);
                }
                if (!empty($request->month_year) && $request->type == 1) {
                    $ordQuery->where('o.month_year', $request->month_year);
                }
                if (!empty($request->month_year) && $request->type == 0) {
                    $ordQuery->where('o.month_year', '<', $request->month_year);
                }
                if($request->type == 1) {
                    $ordQuery->where('o.month_year', '>=', date('Y-m'));
                } elseif($request->type == 0){
                    $ordQuery->where('o.month_year', '<', date('Y-m'))
                        ->where('o.status', 1)
                        ->where('oc.status', 1);
                }
            }
            

            $orders = $ordQuery->get();*/

            // Decode input fields from request
            $input = isset($request->fields) ? (json_decode($request->fields) ?? []) : [];

            // Determine if production date filtering is required
            $useProdDateFilter = !empty($input->prod_month_search_flag)
                && $input->prod_month_search_flag === true
                && !empty($input->prod_start_date)
                && !empty($input->prod_end_date);

            // Setup base table and join
            $table = $useProdDateFilter
                ? 'mbm_os.os_daily_productions as oc'
                : 'mbm_os.os_orders as o';

            $joinTable = $useProdDateFilter
                ? ['mbm_os.os_orders as o', 'o.id', '=', 'oc.os_order_id']
                : ['mbm_os.os_order_color as oc', 'o.id', '=', 'oc.os_order_id'];

            // Shared select columns
            $selectColumns = ['o.id as order_id', 'o.os_unit_id', 'o.mr_buyer_id', 'o.os_order_code', 'o.category', 'o.mr_order_code', 'o.buyer_id', 'o.style', 'o.season', 'o.product_type', 'o.order_qty', 'o.month_year', 'o.odd', 'o.pcd', 'o.cm', 'o.type', 'o.order_fob',
                'oc.clr_id', 'oc.po_id', 'oc.po_no', 'oc.clr_qty', 'oc.cutting_qty', 'oc.sewing_qty', 'oc.wash_send', 'oc.wash_qty', 'oc.finish_qty', 'oc.packing_qty', 'oc.ship_qty',
                DB::raw('o.order_qty * o.order_fob as fob'),
                DB::raw('o.order_qty * o.cm as ord_cm'),
                DB::raw("CONCAT(o.id, '-', oc.clr_id, '-', oc.po_id) as ord_clr")
            ];

            // Add dynamic column
            $ordClrColumn = $useProdDateFilter
                ? DB::raw("o.odd as delivery_date")
                : DB::raw("oc.delivery_date as delivery_date");

            $selectColumns[] = $ordClrColumn;
            // Build base query
            $ordQuery = DB::table($table)
                ->select($selectColumns)
                ->leftJoin(...$joinTable);

            // Apply filters
            if ($useProdDateFilter) {
                $ordQuery->whereBetween('oc.prod_date', [$input->prod_start_date, $input->prod_end_date])
                    ->where(DB::raw('
                        COALESCE(oc.cutting_qty, 0) +
                        COALESCE(oc.sewing_qty, 0) +
                        COALESCE(oc.wash_send, 0) +
                        COALESCE(oc.wash_qty, 0) +
                        COALESCE(oc.finish_qty, 0) +
                        COALESCE(oc.packing_qty, 0) +
                        COALESCE(oc.ship_qty, 0)
                     '), '>', 0);
            } else {
                if (!empty($request->month_year)) {
                    $ordQuery->where('o.month_year', $request->month_year);
                }

                if ($request->type == 1) {
                    $ordQuery->where('o.month_year', '>=', date('Y-m'));
                } elseif ($request->type == 0) {
                    $ordQuery->where('o.month_year', '<', date('Y-m'))
                             ->where('o.status', 1)
                             ->where('oc.status', 1);
                }
            }

            // Optional unit filter
            if (!empty($request->unit_id)) {
                $ordQuery->where('o.os_unit_id', $request->unit_id);
            }

            // Execute
            $orders = $ordQuery->where('o.category', 1)->get();

            // dd($orders);
            // Get unique ord_clr keys
            $ordClrIds = $orders->pluck('ord_clr')->unique()->values();

            // Fetch production data grouped by ord_clr
            $productions = DB::table('mbm_os.os_daily_productions')
                ->select(
                    DB::raw("CONCAT(os_order_id, '-', clr_id, '-', po_id) as ord_clr"),
                    'cutting_qty', 'sewing_qty', 'wash_send', 'wash_qty', 'finish_qty', 'packing_qty', 'ship_qty', 'prod_date'
                )
                ->whereIn(DB::raw("CONCAT(os_order_id, '-', clr_id, '-', po_id)"), $ordClrIds)
                ->orderByDesc('prod_date')
                ->get()
                ->groupBy('ord_clr');

            // Transform orders with production analysis
            $today = Carbon::today();

            $orders->transform(function ($q) use ($productions, $today) {
                $lastProd = $productions[$q->ord_clr] ?? collect();

                // Default values
                $q->lastSewQty = 0;
                $q->lastSewDate = null;
                $q->lastFinishQty = 0;
                $q->lastFinishDate = null;
                $q->sewing_achive_status = true;
                $q->finish_achive_status = true;

                if ($lastProd->isNotEmpty()) {

                    $latestSewing = $lastProd
                        ->filter(fn($row) => $row->sewing_qty > 0)
                        ->sortByDesc('prod_date')
                        ->first();

                    if ($latestSewing) {
                        $q->lastSewQty = $latestSewing->sewing_qty;
                        $q->lastSewDate = $latestSewing->prod_date;

                        $sewDeliveryDate = Carbon::parse($q->delivery_date)->subDays(5);
                        $sewingRemainingQty = max(0, $q->clr_qty - $q->sewing_qty);
                        $q->remainsewDays = max(0, $today->diffInDays($sewDeliveryDate, false));
                        $q->sewAchiveDays = $q->lastSewQty > 0 ? ceil($sewingRemainingQty / $q->lastSewQty) : 0;
                        if($sewingRemainingQty > 0) {
                            $q->sewing_achive_status = $q->sewAchiveDays <= $q->remainsewDays;
                        }
                        $q->sewDeliveryDate = $sewDeliveryDate->toDateString();
                    }

                    $latestFinish = $lastProd
                        ->filter(fn($row) => $row->finish_qty > 0)
                        ->sortByDesc('prod_date')
                        ->first();
                    if ($latestFinish) {
                        $q->lastFinishQty = $latestFinish->finish_qty;
                        $q->lastFinishDate = $latestFinish->prod_date;

                        $finishDeliveryDate = Carbon::parse($q->delivery_date)->subDays(3);
                        $finishRemainingQty = max(0, $q->clr_qty - $q->finish_qty);
                        $q->remainFinishDays = $today->diffInDays($finishDeliveryDate, false);
                        $q->finishAchiveDays = $q->lastFinishQty > 0 ? ceil($finishRemainingQty / $q->lastFinishQty) : 0;
                        $q->finish_achive_status = $q->finishAchiveDays <= $q->remainFinishDays;
                        $q->finishDeliveryDate = $finishDeliveryDate->toDateString();
                    }
                }
                $q->gsl_month_year = date('M, y', strtotime($q->month_year.'-01'));
                if($q->mr_buyer_id == 157) {
                    $q->group_key = $q->order_id.'-'.$q->clr_id.'-'.$q->po_id;
                } else {
                    $q->group_key = $q->order_id.'-'.$q->clr_id;
                }
                
                return $q;
            });

            $collection = collect($orders)->groupBy('group_key')
                ->map(function ($q) {
                    $p = $q->first();
                    if ($p->mr_buyer_id != 157) {
                        $uniquePO = $q->unique('po_id');
                        $p->po_no = null;
                        $p->clr_qty     = $uniquePO->sum('clr_qty') ?? 0;
                        $p->cutting_qty = $q->sum('cutting_qty') ?? 0;
                        $p->sewing_qty = $q->sum('sewing_qty') ?? 0;
                        $p->wash_send   = $q->sum('wash_send') ?? 0;
                        $p->wash_qty    = $q->sum('wash_qty') ?? 0;
                        $p->finish_qty  = $q->sum('finish_qty') ?? 0;
                        $p->packing_qty = $q->sum('packing_qty') ?? 0;
                        $p->ship_qty    = $q->sum('ship_qty') ?? 0;
                    }
                    return $p;
                })->values();
            // dd($collection, $orders);
            // order wise summary
            $summary = $this->generateSummary($collection);
            // dd($summary);
            $unitNames  = DB::table('mbm_os.os_units')->pluck('shortcode', 'id');
            
            $groupedData = $collection->groupBy('month_year', true)
                ->map(function($mc, $k) {
                    $mg = (object)[];
                    $mg->summary = $this->generateSummary($mc);
                    $mg->month_year = $k;
                    $mg->gsl_month_year = $mc->first()->gsl_month_year;
                    $mg->data = $mc;
                    return $mg;
                })->sortBy('month_year');
            $data['type'] = 'success';
            $data['values'] = [
                'unit' => $unitNames[$request->unit_id] ?? null,
                'color_data' => collect(material_color_by_id())->pluck('clr_name', 'clr_id'),
                'summary' => $summary,
                'data' => $groupedData->values(),
            ];
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();   
        }
        return response()->json($data);
    }

    public function generateSummary($collection): array {
        
        $uniqueOrd = $collection->unique('os_order_code');
        return [
            'total_order'     => $uniqueOrd->sum('order_qty')??0,
            'total_clr_qty'   => $collection->sum('clr_qty')??0,
            'total_cutting'   => $collection->sum('cutting_qty'),
            'total_sewing'    => $collection->sum('sewing_qty'),
            'total_wash_send' => $collection->sum('wash_send'),
            'total_wash'      => $collection->sum('wash_qty'),
            'total_finish'    => $collection->sum('finish_qty'),
            'total_packing'   => $collection->sum('packing_qty'),
            'total_ship'      => $collection->sum('ship_qty'),
            'monthly_qty'     => $collection->groupBy('month_year')->map(function ($orders) {
                                    return $orders->unique('ord_clr')->sum('clr_qty');
                                }),
        ];
    }

    public function generateSummaryClrUnique($collection): array {
        
        $uniqueOrd = $collection->unique('os_order_code');
        return [
            'total_order'     => $uniqueOrd->sum('order_qty')??0,
            'total_clr_qty'   => $collection->unique('ord_clr')->sum('clr_qty')??0,
            'total_cutting'   => $collection->sum('cutting_qty'),
            'total_sewing'    => $collection->sum('sewing_qty'),
            'total_wash_send' => $collection->sum('wash_send'),
            'total_wash'      => $collection->sum('wash_qty'),
            'total_finish'    => $collection->sum('finish_qty'),
            'total_packing'   => $collection->sum('packing_qty'),
            'total_ship'      => $collection->sum('ship_qty'),
            'monthly_qty'     => $collection->groupBy('month_year')->map(function ($orders) {
                                    return $orders->unique('ord_clr')->sum('clr_qty');
                                }),
        ];
    }

    public function dashbardOldData(Request $request)
    {
        $data['type'] = 'error';
        try {
            $ordQuery = DB::table('mbm_os.os_orders as o')
                ->select('o.os_unit_id', 'o.os_order_code', 'o.mr_order_code', 'o.buyer_id', 'o.style', 'o.season', 'o.product_type', 'o.order_qty', 'o.month_year', 'o.odd', 'o.pcd', 'o.cm', 'o.order_fob', 'oc.po_no', 'oc.delivery_date', 'oc.clr_id', 'oc.clr_qty', 'oc.cutting_qty', 'oc.sewing_qty', 'oc.wash_send', 'oc.wash_qty', 'oc.finish_qty', 'oc.packing_qty', 'oc.ship_qty',
                    DB::raw('order_qty * order_fob as fob'),
                    DB::raw('order_qty * cm as ord_cm'),
                    DB::raw("CONCAT_WS('-', oc.os_order_id, oc.clr_id, oc.po_id) as ord_clr")
                )
                ->leftJoin('mbm_os.os_order_color as oc', 'o.id', 'oc.os_order_id')
                ->where('o.status', 1);
            if(isset($request->month_year) && $request->month_year != ''){
                $ordQuery->where('o.month_year', $request->month_year);
            }
            $getOrd = $ordQuery->cursor();
            $collection = collect($getOrd);
            // order wise summary
            $summary = $this->generateSummary($collection);
            
            $buyerNames = collect(unit_by_id())->pluck('hr_unit_short_name', 'hr_unit_id');
            $unitNames  = DB::table('mbm_os.os_units')->pluck('shortcode', 'id');
            
            $groupedData = $collection->groupBy('buyer_id')->mapWithKeys(function ($buyerOrders, $buyerId) use ($buyerNames, $unitNames) {
                $units = $buyerOrders->groupBy('os_unit_id')->mapWithKeys(function ($unitOrders, $unitId) use ($unitNames) {
                    $clrMnGroup = collect($unitOrders)->groupBy('month_year', true)
                        ->map(function($mc, $k) {
                            $mg = (object)[];
                            $mg->summary = $this->generateSummary($mc);
                            $mg->month_year = $k;
                            $mg->data = $mc;
                            return $mg;
                        });
                    return [$unitId => [
                        'name'        => $unitNames[$unitId] ?? null,
                        'color_data'  => $clrMnGroup,
                        'data'  => $unitOrders,
                        'summary'     => $this->generateSummary($unitOrders)
                    ]];
                })->values();
                // dd($units);
                $clrData = $units->pluck('data')->flatten()->values();
                $gClrMnGroup = collect($clrData)->groupBy('month_year', true)
                    ->map(function($mc, $k) {
                        $mg = (object)[];
                        $mg->summary = $this->generateSummary($mc);
                        $mg->month_year = $k;
                        $mg->data = $mc;
                        return $mg;
                    });
                return [$buyerId => (object)[
                    'name' => $buyerNames[$buyerId] ?? null,
                    'data' => $units,
                    'color_data'  => $gClrMnGroup,
                    'summary' => $this->generateSummary($clrData)
                ]];
            })->values();
            // dd($groupedData);
            $data['type'] = 'success';
            $data['values'] = [
                'summary' => $summary,
                'buyer_data' => $groupedData->values(),
            ];
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();   
        }
        return response()->json($data);
    }

    public function prodFilter(Request $request)
    {
        $data['type'] = 'error';
        // dd($request->all());
        try {
            // previous months order list
            $preOrdQuery = DB::table('mbm_os.os_daily_productions as oc')
                ->select(
                    'o.mr_order_code', 'o.os_order_code', 'o.os_unit_id',
                    'o.order_qty', 'o.category',
                    DB::raw("DATE_FORMAT(STR_TO_DATE(o.month_year, '%Y-%c'), '%Y-%m') as month_year"),
                    'oc.clr_qty', 'oc.cutting_qty', 'oc.sewing_qty',
                    'oc.wash_send', 'oc.wash_qty', 'oc.finish_qty',
                    'oc.packing_qty', 'oc.ship_qty', 'mr_buyer_id',
                    DB::raw("CONCAT_WS('-', oc.os_order_id, oc.clr_id, oc.po_id) as ord_clr")
                )
                ->leftJoin('mbm_os.os_orders as o', 'o.id', '=', 'oc.os_order_id')
                ->where('o.category', 1)
                ->whereBetween('oc.prod_date', [$request->prod_start_date, $request->prod_end_date]);

            // Fetch data
            $preOrders = collect($preOrdQuery->get());
            // dd($preOrders);
            // Unit names
            $unitNames = DB::table('mbm_os.os_units')->pluck('shortcode', 'id');

            $preOrderData['data'] = collect($preOrders)->groupBy('os_unit_id')->map(function ($unitOrders, $unitId) use ($unitNames) {
                $monthlyOrderQty = $unitOrders->groupBy('month_year')->map(function ($orders) {
                    return $orders->unique('ord_clr')->sum('clr_qty');
                });

                return [
                    'name'    => $unitNames[$unitId] ?? 'Unknown Unit',
                    'unit_id' => $unitId,
                    'data' => $unitOrders,
                    'summary' => $this->generateSummaryClrUnique($unitOrders),
                    'monthly_qty' => $monthlyOrderQty
                ];
            })->values();
            $preOrderData['summary'] = $this->generateSummaryClrUnique($preOrders);
            $preOrderData['month_list'] = $preOrders->pluck('month_year')
                ->unique()
                ->sort()
                ->mapWithKeys(function ($month) {
                    return [
                        $month => \Carbon\Carbon::createFromFormat('Y-m', $month)->format('M-y')
                    ];
                });
            $preOrderData['month_count'] = count($preOrderData['month_list'])+1;
            $data['pre_order_data'] = $preOrderData;
            // dd($data);
            $data['type'] = 'success';
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }
}
