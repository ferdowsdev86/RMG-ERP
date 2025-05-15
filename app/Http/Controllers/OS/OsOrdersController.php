<?php

namespace App\Http\Controllers\OS;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use DB;

class OsOrdersController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('os.index');
    }

    /**
     * Show the form for list resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function listAttributes()
    {
        $result['type'] = 'error';
        try {
            $data['unit_select_list'] = DB::table('mbm_os.os_units')->select('unit_name', 'shortcode', 'fty_code', 'id')->get();
            $data['unit_list'] = collect($data['unit_select_list'])->pluck('unit_name', 'id');
            $data['buyer_list'] = DB::table('hr_unit')->pluck('hr_unit_short_name', 'hr_unit_id');
            $data['color_list'] = collect(material_color_by_id())->pluck('clr_name', 'clr_id');
            $result['values'] = $data;
            $result['type'] = 'success';
        } catch (\Exception $e) {
            $result['message'] = $e->getMessage();
        }
        return response()->json($result);
    }
    public function list(Request $request)
    {
        $orderType = order_type_category();
        $orderTypeMap = collect($orderType)->pluck('value', 'key');
        $query = DB::table('mbm_os.os_orders as ord')
            // ->leftJoin('mr_order_entry as moe', 'ord.mr_order_id', '=', 'moe.order_id')
            ->select(
                'ord.mr_order_code as ref_order_no', 'ord.os_order_code', 'ord.style', 'ord.os_unit_id', 'ord.buyer_id', 'ord.season', 'ord.product_type', 'ord.order_qty', 'ord.cm', 'ord.month_year', 'ord.odd', 'ord.pcd', 'ord.order_fob', 'ord.mr_order_id'
            )
            ->orderBy('ord.odd', 'DESC')
            ->when($request->filled('search'), function ($q) use ($request) {
                $q->where('ord.mr_order_code', 'like', "%{$request->search}%")
                ->orWhere('ord.os_order_code', 'like', "%{$request->search}%")
                ->orWhere('ord.style', 'like', "%{$request->search}%")
                ->orWhere('ord.order_qty', 'like', "%{$request->search}%");
            })
            ->when($request->filled('filter'), function ($q) use ($request) {
                $filter = json_decode($request->filter, true);
                if ($filter) {
                    foreach ($filter as $name => $value) {
                        $value = trim($value);
                        if (!empty($value)) {
                            switch ($name) {
                                case 'unit_id':
                                    $q->where('ord.os_unit_id', $value);
                                    break;
                                case 'ref_order_code':
                                    $q->where('ord.mr_order_code', 'like', "%{$value}%");
                                    break;
                                case 'os_order_code':
                                    $q->where('ord.os_order_code', 'like', "%{$value}%");
                                    break;    
                                case 'buyer_id':
                                    $unitList = collect(unit_by_id())->pluck('hr_unit_short_name', 'hr_unit_id');
                                    $filteredBuyerIds = $unitList->filter(function ($shortname) use ($value) {
                                        return stripos($shortname, $value) !== false;
                                    })->keys()->toArray();
                                    $q->whereIn('ord.buyer_id', $filteredBuyerIds);
                                    break;
                                case 'season':
                                    $q->where('ord.season', 'like', "%{$value}%");
                                    break;
                                case 'product_type':
                                    $q->where('ord.product_type', 'like', "%{$value}%");
                                    break;
                                default:
                                    $q->where($name, 'like', "%{$value}%");
                                    break;
                            }
                        }
                    }
                }
            });

        if ($request->export == 'excel') {
            return $this->exportToExcel($query);
        }

        $perPage = $request->input('per_page', 20);
        $results = $perPage === 'All' ? $query->get() : $query->paginate($perPage);
        $ordIds = collect($results->items())->pluck('order_id')->toArray();
        return new QueryBuilderBaseDataTableCollection($results);
    }

    public function clrList(Request $request)
    {
        $orderType = order_type_category();
        $orderTypeMap = collect($orderType)->pluck('value', 'key');
        $query = DB::table('mbm_os.os_order_color as ordClr')
            ->leftJoin('mbm_os.os_orders as ord', 'ordClr.os_order_id', '=', 'ord.id')
            // ->leftJoin('mr_order_entry as moe', 'ord.mr_order_id', '=', 'moe.order_id')
            ->select(
                'ord.mr_order_code as ref_order_no', 'ord.os_order_code', 'ord.style', 'ord.os_unit_id', 'ord.buyer_id', 'ord.season', 'ord.product_type', 'ord.order_qty', 'ord.cm', 'ord.month_year', 'ord.odd', 'ord.pcd', 'ord.order_fob', 'ord.mr_order_id', 'ordClr.clr_id', 'ordClr.clr_qty', 'ordClr.delivery_date', 'ordClr.cutting_qty', 'ordClr.sewing_qty', 'ordClr.wash_qty', 'ordClr.finish_qty', 'ordClr.packing_qty', 'ordClr.ship_qty'
            )
            ->orderBy('ord.odd', 'DESC')
            ->when($request->filled('search'), function ($q) use ($request) {
                $q->where('ord.mr_order_code', 'like', "%{$request->search}%")
                ->orWhere('ord.os_order_code', 'like', "%{$request->search}%")
                ->orWhere('ord.style', 'like', "%{$request->search}%")
                ->orWhere('ord.order_qty', 'like', "%{$request->search}%");
            })
            ->when($request->filled('filter'), function ($q) use ($request) {
                $filter = json_decode($request->filter, true);
                if ($filter) {
                    foreach ($filter as $name => $value) {
                        $value = trim($value);
                        if (!empty($value)) {
                            switch ($name) {
                                case 'unit_id':
                                    $q->where('ord.os_unit_id', $value);
                                    break;
                                case 'ref_order_code':
                                    $q->where('ord.mr_order_code', 'like', "%{$value}%");
                                    break;
                                case 'os_order_code':
                                    $q->where('ord.os_order_code', 'like', "%{$value}%");
                                    break;    
                                case 'buyer_id':
                                    $unitList = collect(unit_by_id())->pluck('hr_unit_short_name', 'hr_unit_id');
                                    $filteredBuyerIds = $unitList->filter(function ($shortname) use ($value) {
                                        return stripos($shortname, $value) !== false;
                                    })->keys()->toArray();
                                    $q->whereIn('ord.buyer_id', $filteredBuyerIds);
                                    break;
                                case 'season':
                                    $q->where('ord.season', 'like', "%{$value}%");
                                    break;
                                case 'product_type':
                                    $q->where('ord.product_type', 'like', "%{$value}%");
                                    break;
                                default:
                                    $q->where($name, 'like', "%{$value}%");
                                    break;
                            }
                        }
                    }
                }
            });

        if ($request->export == 'excel') {
            return $this->exportToExcel($query);
        }

        $perPage = $request->input('per_page', 20);
        $results = $perPage === 'All' ? $query->get() : $query->paginate($perPage);
        $ordIds = collect($results->items())->pluck('order_id')->toArray();
        return new QueryBuilderBaseDataTableCollection($results);
    }

    public function poList(Request $request)
    {
        // dd($request->all());
        $orderType = order_type_category();
        $orderTypeMap = collect($orderType)->pluck('value', 'key');
        $query = DB::table('mbm_os.os_order_color as ordClr')
            ->leftJoin('mr_purchase_order as po', 'ordClr.mr_order_id', '=', 'po.mr_order_entry_order_id')
            ->leftJoin('mbm_os.os_orders as ord', 'ordClr.os_order_id', '=', 'ord.id')
            // ->leftJoin('mr_order_entry as moe', 'ord.mr_order_id', '=', 'moe.order_id')
            ->select(
                'ord.mr_order_code as ref_order_no', 'ord.os_order_code', 'ord.style', 'ord.os_unit_id', 'ord.buyer_id', 'ord.season', 'ord.product_type', 'ord.order_qty', 'ord.cm', 'ord.month_year', 'ord.odd', 'ord.pcd', 'ord.order_fob', 'ord.mr_order_id', 'ordClr.clr_id', 'ordClr.clr_qty', 'ordClr.delivery_date', 'ordClr.cutting_qty', 'ordClr.sewing_qty', 'ordClr.wash_qty', 'ordClr.finish_qty', 'ordClr.packing_qty', 'ordClr.ship_qty', 'po.po_no', 'po.po_qty', 'po.po_ex_fty'
            )
            ->orderBy('ord.odd', 'DESC')
            ->when($request->filled('search'), function ($q) use ($request) {
                $q->where('ord.mr_order_code', 'like', "%{$request->search}%")
                ->orWhere('ord.os_order_code', 'like', "%{$request->search}%")
                ->orWhere('ord.style', 'like', "%{$request->search}%")
                ->orWhere('ord.order_qty', 'like', "%{$request->search}%");
            })
            ->when($request->filled('filter'), function ($q) use ($request) {
                $filter = json_decode($request->filter, true);
                if ($filter) {
                    foreach ($filter as $name => $value) {
                        $value = trim($value);
                        if (!empty($value)) {
                            switch ($name) {
                                case 'unit_id':
                                    $q->where('ord.os_unit_id', $value);
                                    break;
                                case 'ref_order_code':
                                    $q->where('ord.mr_order_code', 'like', "%{$value}%");
                                    break;
                                case 'os_order_code':
                                    $q->where('ord.os_order_code', 'like', "%{$value}%");
                                    break;    
                                case 'buyer_id':
                                    $unitList = collect(unit_by_id())->pluck('hr_unit_short_name', 'hr_unit_id');
                                    $filteredBuyerIds = $unitList->filter(function ($shortname) use ($value) {
                                        return stripos($shortname, $value) !== false;
                                    })->keys()->toArray();
                                    $q->whereIn('ord.buyer_id', $filteredBuyerIds);
                                    break;
                                case 'season':
                                    $q->where('ord.season', 'like', "%{$value}%");
                                    break;
                                case 'product_type':
                                    $q->where('ord.product_type', 'like', "%{$value}%");
                                    break;
                                default:
                                    $q->where($name, 'like', "%{$value}%");
                                    break;
                            }
                        }
                    }
                }
            });

        if ($request->export == 'excel') {
            return $this->exportToExcel($query);
        }
        
        $perPage = $request->input('per_page', 20);
        $results = $perPage === 'All' ? $query->get() : $query->paginate($perPage);
        $ordIds = collect($results->items())->pluck('order_id')->toArray();
        return new QueryBuilderBaseDataTableCollection($results);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function transferAttributes()
    {
        $result['type'] = 'error';
        try {
            $data['unit_select_list'] = DB::table('mbm_os.os_units')->select('unit_name', 'shortcode', 'fty_code', 'id')->get();
            $data['os_unit_list'] = collect($data['unit_select_list'])->pluck('unit_name', 'id');
            $data['unitList'] = collect(unit_authorization_by_id())->whereNotIn('hr_unit_id', [4,5,9])->pluck('hr_unit_short_name', 'hr_unit_id');
            $data['buyers'] = collect(buyer_by_id())->map(function ($buyer) {
                return collect($buyer)->only(['b_id', 'b_name', 'b_shortname']);
            })->values();
            $data['unit_list'] = collect(unit_by_id())->pluck('hr_unit_short_name', 'hr_unit_id');
            $data['buyer_list'] = collect($data['buyers'])->pluck('b_shortname', 'b_id');
            $data['brand_list'] = collect(brand_by_id())->pluck('br_name', 'br_id');
            $data['product_type'] = collect(product_type_by_id())->pluck('prd_type_name', 'prd_type_id');
            $data['season_list'] = collect(season_by_id())->pluck('se_name', 'se_id');
            $result['values'] = $data;
            $result['type'] = 'success';
        } catch (\Exception $e) {
            $result['message'] = $e->getMessage();
        }
        return response()->json($result);
    }
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $data['type'] = 'error';
        // dd($request->all());
        $osUnit = $request->search_data['os_unit'];
        DB::beginTransaction();
        try {
            $ordIds = collect($request->order_data)->pluck('order_id')->unique();
            $ordsClr = $this->getOrdsClrData($ordIds);
            $insertOrdClr = [];
            foreach ($request->order_data as $key => $ord) {
                // check and get order po clr
                if(!isset($ordsClr[$ord['order_id']])){
                    $data['message'] = $ord['order_code'].' Order PO Not Found!';
                    DB::rollback();
                    return $data;
                }
                
                $insOrd = collect($ord)->only(['style', 'season', 'product_type', 'order_qty', 'month_year', 'pcd', 'cm', 'order_fob'])
                    ->merge([
                        'os_unit_id' => $osUnit['id'],
                        'mr_order_id' => $ord['order_id'],
                        'mr_order_code' => $ord['order_code'],
                        'buyer_id' => $ord['prod_unit'],
                        'odd' => $ord['order_delivery_date'],
                        'status' => 1,
                        'order_status' => 'Active',
                        'created_by' => auth()->user()->id
                    ]);
                $orderCodeNo = $this->getOrderCode($osUnit);
                $insOrd['os_order_code'] = $orderCodeNo['order_no'];
                $insOrd['order_sl'] = $orderCodeNo['order_sl'];
                $ordId = DB::table('mbm_os.os_orders')->insertGetId($insOrd->toArray());
                $ordClrData = collect($ordsClr[$ord['order_id']])->map(function ($item) use($osUnit, $ordId){
                    $item['os_unit_id'] = $osUnit['id'];
                    $item['os_order_id'] = $ordId;
                    return $item;
                })->toArray();
                $insertOrdClr = array_merge($insertOrdClr, $ordClrData);
            }
            if(count($insertOrdClr) > 0){
                DB::table('mbm_os.os_order_color')->insert($insertOrdClr);
            }

            $data['message'] = 'Successfully Transfer Order';
            $data['type'] = 'success';
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
        }
        return $data;
    }

    public function getOrdsClrData($ordIds='')
    {
        $getPo = DB::table('mr_purchase_order')
            ->select('mr_order_entry_order_id as order_id', 'clr_id', 'po_ex_fty', 'po_qty',
                DB::raw('CONCAT_WS("_", mr_order_entry_order_id, clr_id) as ord_clr')
            )
            ->whereIn('mr_order_entry_order_id', $ordIds)
            ->get();
        $ordClr = collect($getPo)->groupBy('order_id', true)
            ->map(function($ord){
                return collect($ord)->groupBy('ord_clr', true)
                    ->map(function($ordClr){
                        $ordData = $ordClr->sortBy('po_ex_fty')->first();
                        return [
                            'mr_order_id' => $ordData->order_id,
                            'delivery_date' => $ordData->po_ex_fty,
                            'clr_id' => $ordData->clr_id,
                            'clr_qty' => $ordClr->sum('po_qty')??0,
                        ];
                    });
            });
        return $ordClr;
    }

    public function getOrderCode($osUnit)
    {
        $lastOrdNo = DB::table('mbm_os.os_orders')->where('os_unit_id', $osUnit['id'])->orderByRaw('CAST(order_sl AS UNSIGNED) desc')
            ->pluck('order_sl')
            ->first()??(date('y') . '0000');
        $baseOrderSl = $lastOrdNo + 1;
        while (true) {
            // $orderSl = str_pad($baseOrderSl, 4, "0", STR_PAD_LEFT);
            $orderSl = $baseOrderSl;
            $exists = DB::table('mbm_os.os_orders')
                ->where('os_unit_id', $osUnit['id'])
                ->where('order_sl', $orderSl)
                ->exists();

            if (!$exists) {
                return [
                    'order_no' => $osUnit['fty_code'] . '-' . $orderSl,
                    'order_sl' => $orderSl
                ];
            }
            $baseOrderSl++;
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function brandList(Request $request)
    {
        $data['brands'] = [];
        if(isset($request->buyer) && count($request->buyer) > 0){
            $data['brands'] = DB::table('mr_brand')
                ->select('br_id', 'br_name')
                ->whereIn('b_id',$request->buyer)
                ->get();
        }
        return $data;
    }

    public function ordFilter(Request $request)
    {
        $data['type'] = 'error';
        // dd($request->all());
        try {
            $queryOrder = DB::table('mr_order_entry as o')
                ->select('o.order_id', 'o.prod_unit', 'o.unit_id', 'o.order_code', 's.stl_no as style', 's.mr_season_se_id', 'o.order_qty', 'o.mr_buyer_b_id', 'o.order_delivery_date', 'o.pcd', 's.prd_type_id', 'o.mr_brand_br_id', 'ms.se_name as season', 'p.prd_type_name as product_type', 'oboc.cm', 'oboc.agent_fob as order_fob', 
                    DB::raw("CONCAT(o.order_year, '-', LPAD(o.order_month, 2, '0')) as month_year"),
                    DB::raw("'0' as checked"),
                )
                ->leftJoin('mr_order_bom_other_costing as oboc', 'o.order_id', 'oboc.mr_order_entry_order_id')
                ->leftJoin('mbm_os.os_orders as ord', 'o.order_id', 'ord.mr_order_id')
                ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
                ->leftJoin('mr_season as ms', 'o.mr_season_se_id', 'ms.se_id')
                ->leftJoin('mr_product_type as p', 's.prd_type_id', 'p.prd_type_id')
                ->whereIn('o.mr_buyer_b_id', $request->buyer)
                ->where('o.order_qty', '>', 0);
            if (isset($request->report_type)) {
                $request->report_type == 1
                    ? $queryOrder->whereNotNull('ord.mr_order_id')
                    : $queryOrder->whereNull('ord.mr_order_id');
            }
            if (isset($request->date_type)) {
                if ($request->date_type === 'range' && !empty($request->from_date) && !empty($request->to_date)) {
                    $queryOrder->whereBetween('o.order_delivery_date', [$request->from_date, $request->to_date]);
                } elseif ($request->date_type === 'month' && !empty($request->month)) {
                    $queryOrder->where('o.order_delivery_date', 'like', $request->month . '%');
                } elseif ($request->date_type === 'year' && !empty($request->year)) {
                    $queryOrder->where('o.order_delivery_date', 'like', $request->year . '%');
                }
            }
            if (!empty($request->unit)) {
                $queryOrder->whereIn('o.prod_unit', $request->unit);
            }
            if(isset($request->brand) && count($request->brand) > 0){
                $queryOrder->whereIn('o.mr_brand_br_id', $request->brand);
            }
            if(!empty($request->stl_id)){
                $queryOrder->where('o.mr_style_stl_id', $request->stl_id);
            }
            if(!empty($request->order_id)){
                $queryOrder->where('o.order_id', $request->order_id);
            }
            $orderData = $queryOrder->get();
            $data['type'] = 'success';
            $data['values'] = $orderData;
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function dashbardData(Request $request)
    {
        $data['type'] = 'error';
        try {
            $ordQuery = DB::table('mbm_os.os_orders as o')
                ->select('o.os_unit_id', 'o.os_order_code', 'o.mr_order_code', 'o.buyer_id', 'o.style', 'o.season', 'o.product_type', 'o.order_qty', 'o.month_year', 'o.odd', 'o.pcd', 'o.cm', 'o.order_fob', 'oc.delivery_date', 'oc.clr_id', 'oc.clr_qty', 'oc.cutting_qty', 'oc.sewing_qty', 'oc.wash_qty', 'oc.finish_qty', 'oc.packing_qty', 'oc.ship_qty',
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
            // generate summary
            function generateSummary($collection): array {
                $uniqueOrd = $collection->unique('mr_order_code');
                return [
                    'total_order'   => $uniqueOrd->sum('order_qty')??0,
                    'total_cm'      => round($uniqueOrd->sum('ord_cm'))??0,
                    'total_fob'     => round($uniqueOrd->sum('fob'))??0,
                    'total_cutting' => $collection->sum('cutting_qty'),
                    'total_sewing'  => $collection->sum('sewing_qty'),
                    'total_wash'    => $collection->sum('wash_qty'),
                    'total_finish'  => $collection->sum('finish_qty'),
                    'total_packing' => $collection->sum('packing_qty'),
                    'total_ship'    => $collection->sum('ship_qty'),
                ];
            }
            // order wise summary
            $summary = generateSummary($collection);
            
            $buyerNames = collect(unit_by_id())->pluck('hr_unit_short_name', 'hr_unit_id');
            $unitNames  = DB::table('mbm_os.os_units')->pluck('unit_name', 'id');
            
            $groupedData = $collection->groupBy('buyer_id')->mapWithKeys(function ($buyerOrders, $buyerId) use ($buyerNames, $unitNames) {
                $units = $buyerOrders->groupBy('os_unit_id')->mapWithKeys(function ($unitOrders, $unitId) use ($unitNames) {
                    $clrMnGroup = collect($unitOrders)->groupBy('month_year', true)
                        ->map(function($mc, $k) {
                            $mg = (object)[];
                            $mg->summary = generateSummary($mc);
                            $mg->month_year = $k;
                            $mg->data = $mc;
                            return $mg;
                        });
                    return [$unitId => [
                        'name'        => $unitNames[$unitId] ?? null,
                        'color_data'  => $clrMnGroup,
                        'data'  => $unitOrders,
                        'summary'     => generateSummary($unitOrders)
                    ]];
                })->values();
                // dd($units);
                $clrData = $units->pluck('data')->flatten()->values();
                $gClrMnGroup = collect($clrData)->groupBy('month_year', true)
                    ->map(function($mc, $k) {
                        $mg = (object)[];
                        $mg->summary = generateSummary($mc);
                        $mg->month_year = $k;
                        $mg->data = $mc;
                        return $mg;
                    });
                return [$buyerId => (object)[
                    'name' => $buyerNames[$buyerId] ?? null,
                    'data' => $units,
                    'color_data'  => $gClrMnGroup,
                    'summary' => generateSummary($clrData)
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
