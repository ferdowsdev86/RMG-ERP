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
        // DB::table("");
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
                ->groupBy('mr_buyer_b_id')
                ->map(function ($buyerOrders) {
                    return $buyerOrders->sum('total_qty'); // sum for this buyer
                })
                ->map(function ($qty, $buyerId) {
                    return [$buyerId => $qty];
                })
                ->values();

            return [$monthYear => $buyerData];
        });

        // Query with fixed month_year formatting
        $ordQuery = DB::table('mbm_os.os_order_color as oc')
            ->select(
                'o.mr_order_code', 'o.os_order_code', 'o.os_unit_id',
                'o.order_qty', 'o.category',
                DB::raw("DATE_FORMAT(STR_TO_DATE(o.month_year, '%Y-%c'), '%Y-%m') as month_year"),
                'oc.clr_qty', 'oc.cutting_qty', 'oc.sewing_qty',
                'oc.wash_send', 'oc.wash_qty', 'oc.finish_qty',
                'oc.packing_qty', 'oc.ship_qty', 'mr_buyer_id'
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
                'oc.packing_qty', 'oc.ship_qty', 'mr_buyer_id'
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
        $buyerMonData = $orders
            ->groupBy('os_unit_id') // Group by unit
            ->map(function ($unitOrders) use ($allMonYr) {
                return $allMonYr->mapWithKeys(function ($monthYear) use ($unitOrders) {
                    // Filter orders by month_year
                    $monthOrders = $unitOrders->where('month_year', $monthYear);

                    // Group by buyer
                    $buyerData = $monthOrders
                        ->groupBy('mr_buyer_id')
                        ->map(function ($buyerOrders) {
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

        $buyerMonData = $buyerMonData->map(function ($buyerWise) {
            return $buyerWise->map(function ($monthWise) {
                return [
                    'buyer' => $monthWise,
                    'total' => $monthWise->values()->flatten()->sum()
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
                ->select('o.mr_order_code', 'o.os_order_code', 'o.os_unit_id', 'o.order_qty', 'o.category', 'oc.clr_qty', 'oc.cutting_qty', 'oc.sewing_qty', 'oc.wash_send', 'oc.wash_qty', 'oc.finish_qty', 'oc.packing_qty', 'oc.ship_qty'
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

            $orders = $ordQuery->get();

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
                return $q;
            });

            $collection = collect($orders);
            // order wise summary
            $summary = $this->generateSummary($collection);
            // dd($summary);
            $unitNames  = DB::table('mbm_os.os_units')->pluck('unit_name', 'id');
            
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
        ];
    }

    public function dashbardOldData(Request $request)
    {
        $data['type'] = 'error';
        try {
            $ordQuery = DB::table('mbm_os.os_orders as o')
                ->select('o.os_unit_id', 'o.os_order_code', 'o.mr_order_code', 'o.buyer_id', 'o.style', 'o.season', 'o.product_type', 'o.order_qty', 'o.month_year', 'o.odd', 'o.pcd', 'o.cm', 'o.order_fob', 'oc.po_no', 'oc.delivery_date', 'oc.clr_id', 'oc.clr_qty', 'oc.cutting_qty', 'oc.sewing_qty', 'oc.wash_send', 'oc.wash_qty', 'oc.finish_qty', 'oc.packing_qty', 'oc.ship_qty',
                    DB::raw('order_qty * order_fob as fob'),
                    DB::raw('order_qty * cm as ord_cm')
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
            $unitNames  = DB::table('mbm_os.os_units')->pluck('unit_name', 'id');
            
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
}
