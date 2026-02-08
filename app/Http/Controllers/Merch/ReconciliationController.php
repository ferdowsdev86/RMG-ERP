<?php

namespace App\Http\Controllers\Merch;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Hr\Line;
use App\Packages\QueryExtra\QueryExtra;
use DB;

class ReconciliationController extends Controller
{
    public function __construct()
    {
        ini_set('zlib.output_compression', 1);
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $input = $request->all();
        $input['unit_list'] = collect(unit_by_id()->whereIn('hr_unit_id', [1, 2, 3, 16])->whereIn('hr_unit_id', auth()->user()->unit_permissions()))->values();
        $input['buyer_list'] = collect(buyer_by_id())->values();
        $input['brand_list'] = collect(brand_by_id())->values();
        if(!isset($input['mode']) || (!in_array($input['mode'], ['close_open', 'list']))){
            $input['mode'] = 'list';
        }
        $input['users'] = DB::table('users as u')
            ->select('id', 'name')
            ->leftJoin('hr_as_basic_info as b', 'u.associate_id', 'b.associate_id')
            ->where('as_status', 1)
            ->get();
        // $input['users'] = DB::table('users as u')
        //     ->select('u.id', 'u.name')
        //     ->leftJoin('hr_as_basic_info as b', 'u.associate_id', '=', 'b.associate_id')
        //     ->join('model_has_roles as mp', 'mp.model_id', '=', 'u.id')
        //     ->whereIn('mp.role_id', [38, 40])
        //     ->where('b.as_status', 1)
        //     ->where('mp.model_type', App\Models\User::class)
        //     ->pluck('u.name', 'u.id');
        return view('merch/reconciliation/index', compact('input'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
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
        DB::beginTransaction();
        try {
            $input = $request->all();
            // calculator cm
            $input['order_ids'] = array_unique($input['order_ids']);
            /*$orderList = DB::table('mr_order_entry as o')
                ->select('o.order_id', 'oc.id as other_costing_id', 'oc.cm', 
                    // 'oc.post_cm'
                )
                ->leftJoin('mr_order_bom_other_costing as oc', 'o.order_id', 'oc.mr_order_entry_order_id')
                ->whereIn('o.order_id', $input['order_ids'])
                ->get()
                ->keyBy('order_id');
            
            $getBom = DB::table('mr_order_bom_costing_booking as bom')
                ->select('bom.order_id', 'bom.id as bom_id','bom.precost_unit_price', 'bom.consumption', 'bom.extra_percent'
                    //DB::raw('(bom.precost_unit_price * ((bom.consumption*bom.extra_percent)/100 + bom.consumption)) AS total_price'), 'bom.precost_unit_price as unit_price'
                )
                ->whereIn('bom.order_id', $input['order_ids'])
                // ->where('bom.precost_fob', '>', 0)
                ->get()
                ->groupBy('order_id', true);
            // dd($getBom);
            $getPi = DB::table('cm_pi_details as pd')
                ->select('pd.pi_qty', 'pd.pi_value', 'pd.consumption', 'pd.order_id', 'pd.mr_order_bom_costing_booking_id as bom_id')
                ->whereIn('pd.order_id', $input['order_ids'])
                ->where('pd.pi_value', '>', 0)
                // ->orderBy('bom_id', 'asc')
                ->get()
                ->groupBy('order_id', true);
            // dd($getPi);
            $updateOrder = [];
            $updateOtherCosting = [];
            foreach ($input['order_ids'] as $key => $ord_id) {
                if(isset($getPi[$ord_id]) && isset($getBom[$ord_id])){
                    $piData = collect($getPi[$ord_id])->groupBy('bom_id', true)
                        ->map(function($q){
                            $piCount = count($q);
                            $pi_consumption = $q->avg('consumption')??0;
                            $totalPrice = 0;
                            $pi_unit_price = 0;
                            $pi_total_price = 0;
                            foreach ($q as $key => $pi) {
                                $totalPrice += ($pi->pi_value/$pi->pi_qty);
                            }
                            if($totalPrice > 0){
                                $pi_unit_price = number_format($totalPrice/$piCount, 4, '.', '');
                                if($pi_consumption > 0){
                                    $pi_total_price = number_format($pi_unit_price*$pi_consumption, 4, '.', '')??0;
                                }else{
                                    $pi_total_price = number_format($pi_unit_price, 4, '.', '')??0;
                                }
                            }
                            return [
                                'unit_price' => $pi_unit_price,
                                'total_price' => $pi_total_price,
                            ];
                        });
                    $postCm = 0;
                    // dd($getBom[$ord_id], $piData);
                    foreach ($getBom[$ord_id] as $key => $value) {
                        $extraQty = ($value->consumption * $value->extra_percent)/100;
                        $unit_consumption = number_format((float)$extraQty + $value->consumption, 4, '.', '');
                        $value->total_price = number_format((float)($unit_consumption * $value->precost_unit_price), 4, '.', '');

                        $prePrice = isset($piData[$value->bom_id])?$piData[$value->bom_id]['total_price']:0;
                        $postCm += round(round($value->total_price, 4) - round($prePrice, 4), 4);
                    }
                    
                    $preCm = $orderList[$ord_id]->cm??0;
                    $postUnitCm = $preCm+$postCm;
                    $otherCostId = $orderList[$ord_id]->other_costing_id??'';
                    if($otherCostId != ''){
                        $updateOtherCosting[] = [
                            'data' => [
                                'post_cm' => $postUnitCm
                            ],
                            'keyval' => $otherCostId
                        ];
                    }
                }
            }
            // update bom other costing
            if(count($updateOtherCosting) > 0){
                $chunked = array_chunk($updateOtherCosting, 100);
                foreach ($chunked as $key => $update) {
                    if(count($update) > 0){
                        (new QueryExtra)
                        ->table('mr_order_bom_other_costing')
                        ->whereKey('id')
                        ->bulkup($update);
                    }
                }
            }*/
            // update order status
            if(count($input['order_ids']) > 0){
                DB::table('mr_order_entry')->whereIn('order_id', $input['order_ids'])->update(['order_status' => $request->activity_status]);
            }
            
            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Successfully updated';
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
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

    public function report(Request $request)
    {
        // dd($request->all());
        $data['type'] = 'error';
        try {
            $input = $request->all();
            $units = unit_by_id();
            $brands = brand_by_id();
            $buyers = buyer_by_id();
            $seasons = season_by_id();
            $productType = product_type_by_id();
            $gmtType = garment_type_by_id();

            $order_year = '';
            $order_month = '';
            if(isset($input['date_data']) && $input['date_data'] != null){
                if ($input['date_type'] == 'month') {
                    $year_month = $input['date_data'];
                    $order_year = (int) date('Y', strtotime($year_month));
                    $order_month = (int) date("m", strtotime($year_month));
                } elseif ($input['date_type'] == 'year') {
                    $order_year = (int)$input['date_data'];
                }
            }
            $from_date = $input['ex_factory_from'] ?? null;
            $to_date   = $input['ex_factory_to'] ?? null;

            $queryOrder = DB::table('mr_order_entry as a')
                ->select([
                    'a.unit_id as unit',
                    'a.unit_change_status',
                    'a.order_id',
                    'a.bom_status',
                    'a.costing_status',
                    'a.order_code as order_no',
                    'a.order_qty',
                    'a.order_delivery_date as ex_factory_date',
                    'a.mr_season_se_id as season',
                    'c.stl_no',
                    'c.stl_img_link',
                    'a.mr_brand_br_id as brand',
                    'c.stl_smv as s_smv',
                    'c.production_smv as p_smv',
                    'bc.cm as unit_pre_cm',
                    'bc.post_cm as unit_post_cm',
                    'bc.agent_fob as unit_fob',
                    'a.order_month as month',
                    'a.order_year',
                    'a.lsa_status',
                    'a.pcd as pcd_date',
                    DB::raw('substring(a.order_year, 3, 2) as year'),
                    'a.mr_buyer_b_id as buyer',
                    'c.stl_id',
                    'c.prd_type_id',
                    'c.gmt_id',
                    'c.gender',
                    'c.stl_description as style_description',
                    'a.sales_contract_id',
                    'c.unit_wise_stl_smv as stl_smv',
                    'c.unit_wise_production_smv as production_smv',
                    'a.order_status',
                    'a.created_by'
                ])
                ->leftJoin('mr_style as c', 'a.mr_style_stl_id', '=', 'c.stl_id')
                ->leftJoin('mr_order_bom_other_costing as bc', 'a.order_id', '=', 'bc.mr_order_entry_order_id')
                ->where('a.unit_id', '<>', 8)
                ->where('a.order_qty', '>', 0)
                ->whereIn('a.unit_id', auth()->user()->unit_permissions())
                ->whereIn('a.mr_buyer_b_id', auth()->user()->buyer_permissions());
            if(!empty($input['users']) && count($input['users']) > 0) {
                $queryOrder->whereIn('a.created_by', $input['users']);
            }
            // Mode-based filtering
            if ($request->mode === 'list') {
                $queryOrder->whereIn('a.order_status', ['Closed', 'Completed']);
            }

            // Dynamic filters
            $queryOrder
                ->when(!empty($input['unit']), fn($q) => $q->whereIn('a.unit_id', $input['unit']))
                ->when(!empty($input['buyer']), fn($q) => $q->whereIn('a.mr_buyer_b_id', $input['buyer']))
                ->when(!empty($input['brand']), fn($q) => $q->whereIn('a.mr_brand_br_id', $input['brand']))
                ->when(!empty($input['brand_id']), fn($q) => $q->where('a.mr_brand_br_id', $input['brand_id']))
                ->when(!empty($input['stl_id']), fn($q) => $q->where('a.mr_style_stl_id', $input['stl_id']))
                ->when(!empty($input['order_id']), fn($q) => $q->where('a.order_id', $input['order_id']))
                ->when(!empty($order_year), fn($q) => $q->where('a.order_year', $order_year))
                ->when(!empty($order_month), fn($q) => $q->where('a.order_month', $order_month));

            // Date-range and type logic
            if (!empty($from_date) && !empty($to_date)) {
                switch ($input['ex_fty_type'] ?? null) {
                    case 'export':
                        $queryOrder
                            ->leftJoin('mr_purchase_order as po', 'a.order_id', '=', 'po.mr_order_entry_order_id')
                            ->leftJoin('mbmcomm.export_child_po_info as ecpi', 'po.po_id', '=', 'ecpi.mr_purchase_order_id')
                            ->leftJoin('mbmcomm.export_master as em', 'ecpi.export_master_id', '=', 'em.id')
                            ->whereBetween('em.ex_factory_date', [$from_date, $to_date]);
                        break;

                    case 'po':
                        $queryOrder
                            ->leftJoin('mr_purchase_order as po', 'a.order_id', '=', 'po.mr_order_entry_order_id')
                            ->whereBetween('po.po_ex_fty', [$from_date, $to_date]);
                        break;

                    default:
                        $queryOrder->whereBetween('a.order_delivery_date', [$from_date, $to_date]);
                        break;
                }
            }

            // Sorting & Execution
            $erpOrders = $queryOrder
                ->orderBy('a.mr_buyer_b_id', 'asc')
                ->orderBy('a.order_year', 'desc')
                ->orderBy('a.order_month', 'desc')
                ->get();

            $getOrdIds = collect($erpOrders)->pluck('order_id')->unique()->values();
            if(count($getOrdIds) > 0){
                $exportOrdIds = DB::table('mbmcomm.export_child_po_info')
                    ->whereIn('mr_order_entry_order_id', $getOrdIds)
                    ->pluck('mr_order_entry_order_id')->unique()->values();
                $erpOrders = collect($erpOrders)->whereIn('order_id', $exportOrdIds)->all();
            }
            $userIds = collect($erpOrders)->pluck('created_by')->unique()->values();
            $users = DB::table('users')
                ->select('id', 'name')
                ->whereIn('id', $userIds)
                ->pluck('name', 'id');

            $orderData = collect($erpOrders)->map(function ($q) use ($input,$units,$brands,$buyers,$seasons, $productType, $gmtType, $users) {
                $q->unit_id = $q->unit;
                $q->unit = isset($units[$q->unit]) ? $units[$q->unit]['hr_unit_short_name'] : $q->unit;
                $q->unit_name = isset($units[$q->unit]) ? $units[$q->unit]['hr_unit_name'] : $q->unit;
                $unitLower = strtolower($q->unit);
                $q->stl_smv = json_decode($q->stl_smv)->$unitLower??$q->s_smv;
                $q->production_smv = json_decode($q->production_smv)->$unitLower??$q->p_smv;
                $q->sewing_smv = $q->production_smv;
                $q->buyer = isset($buyers[$q->buyer]) ? $buyers[$q->buyer]->b_shortname : $q->buyer;
                $q->buyer_name = isset($buyers[$q->buyer]) ? $buyers[$q->buyer]->b_name : $q->buyer;
                $q->brand = isset($brands[$q->brand]) ? $brands[$q->brand]->br_name : $q->brand;
                $q->season = isset($seasons[$q->season]) ? $seasons[$q->season]->se_name : $q->season;
                $q->product_type = $productType[$q->prd_type_id]->prd_type_name??'';
                $q->product_class = $productType[$q->prd_type_id]->prd_type_name??'';
                $q->garment_type = $gmtType[$q->gmt_id]->gmt_name??'';
                $q->total_fob = $q->unit_fob;
                $q->total_order_fob = round($q->order_qty * $q->total_fob, 2);
                $q->cm = $q->unit_pre_cm;
                $q->total_order_cm = round($q->order_qty * $q->cm, 2);
                $q->month_year = $q->month.'-'.$q->year;
                $q->created_by = $users[$q->created_by]??null;
                if(file_exists( public_path().$q->stl_img_link)){
                    $q->stl_img_link = $q->stl_img_link;
                }
                else{
                    $q->stl_img_link = '/assets/files/style/placeholder.png';
                }
                if($q->unit_post_cm == null) {
                    $q->unit_post_cm = 0;
                }

                $button = '<a class="order-new dropdown-item btn btn-md iq-header popover-text" data-type="Order View" id="order-view-' . $q->order_id . '" data-orderid="' . $q->order_id . '" ><i class="las la-fighter-jet icon-action"></i> Order Quick View</a>';
                $editClass = 'disabled-color';
                $editDisble = 'disabled';
                if ($q->unit_change_status != 1) {
                    $editClass = '';
                    $editDisble = '';
                }

                $button .= '<a href="'.url("merch/order-costing/$q->order_id").'" target="_blank" class="dropdown-item btn btn-md iq-header popover-text"><i class="las la-dollar-sign icon-action"></i> Order Costing</a>';

                $poClass = 'disabled-color';
                $poDisble = 'disabled';
                if ($q->bom_status == 1 && $q->costing_status == 1) {
                    $poClass = '';
                    $poDisble = '';
                }
                $button .= '<a href="'.url("merch/po-order?order_id=$q->order_id").'" target="_blank" class="dropdown-item btn btn-md iq-header popover-text '.$poClass.'"'.$poDisble.'><i class="ace-icon fa fa-cart-plus icon-color-edit bigger-120"></i>  Place To PO</a>';

                $button .= '<a href="'.url("merch/order/orderSingleview/$q->order_id").'" target="_blank" class="dropdown-item btn btn-md iq-header popover-text"><i class="las la-file-invoice icon-action"></i> Order BOM View</a>';

                $button .= '<a href="'.url("merch/orders/$q->order_id?view_type=view").'" target="_blank" class="dropdown-item btn btn-md iq-header popover-text"><i class="las la-eye icon-action"></i> Order View</a>';
                $button .= '<a href="'.url("merch/orders/costingView/$q->order_id/view").'" target="_blank" class="dropdown-item btn btn-md iq-header popover-text"><i class="las la-eye icon-action"></i> Order Costing View</a>';

                $poliClass = '';
                $poliDisble = '';
                
                $button .= '<a data-type="PO List" data-orderid="'.$q->order_id.'" class="dropdown-item btn btn-md iq-header popover-text order-new '.$poliClass.'"'.$poliDisble.'><i class="ace-icon fa fa-list icon-color-edit bigger-120"></i>  PO List</a>';

                $button .= '<a data-type="Booking Report" data-orderid="'.$q->order_id.'" class="dropdown-item btn btn-md iq-header popover-text order-new"><i class="ace-icon las la-file-invoice icon-color-edit bigger-120"></i>  Booking Report</a>';

                $q->button = $button;
                return $q;
            })->keyBy('order_id');
            // dd($orderData);
            if(isset($request->mode) && $request->mode == 'list'){
                $orderId = collect($orderData)->pluck('order_id')->unique()->filter()->toArray();
                $prodData = DB::table('daily_productions as d')
                    ->leftJoin('pt_sewing_daily_line_targets as pt', 'd.pt_daily_line_target_id', 'pt.id')
                    ->select(
                        'd.pt_daily_line_target_id',
                        'd.order_id',
                        DB::raw('SUM(d.prod_qty) as sewing_qty'),
                        'd.po_id',
                        'd.clr_id',
                        'd.mr_operation_type_id',
                        'd.prod_date as production_date',
                        'd.stl_id',
                        'd.e_clr_name as clr_name',
                        'd.e_po_no as po_no',
                        'd.clr_qty as po_qty',
                        'pt.hr_line_id',
                        'pt.hr_floor_id',
                        DB::raw("CONCAT_WS('-', pt_daily_line_target_id, po_id) as po_key"),
                        'pt.total_man_hrs as man_hours', DB::raw("mo+helper+iron_man as man_power"),
                    )
                    ->whereIn('d.order_id', $orderId)
                    ->where('d.mr_operation_type_id', Line::OPR_SEWING)
                    ->where('d.prod_qty', '>', '0')
                    ->where('d.status', 'Out')
                    ->groupBy(DB::raw("CONCAT_WS('-', pt_daily_line_target_id, po_id)"))
                    ->orderBy('order_id', 'asc')
                    ->get();
                //
                $lines = line_by_id();
                $floors = floor_by_id();
                $prodData = collect($prodData)
                    ->map(function($q)use($orderData, $lines, $floors){
                        $order = $orderData[$q->order_id]??'';
                        if($order != ''){
                            $p = (object) array_merge((array) $q, (array) $order);
                            $p->line = $lines[$p->hr_line_id]['hr_line_name']??'';
                            $p->floor = $floors[$p->hr_floor_id]['hr_floor_name']??'';
                            $p->working_hour = 0;
                            $p->day_eff = 0;
                            $p->production_cost = 0;
                            $p->unit_cost = 0; // post unit cost
                            $p->total_fob = round($p->sewing_qty*$p->unit_fob, 2);
                            $p->total_pre_cm = round($p->sewing_qty*$p->unit_pre_cm, 2);
                            // $p->unit_post_cm = $p->unit_pre_cm;
                            $p->total_post_cm = round($p->sewing_qty*$p->unit_post_cm, 2);
                            // $p->cpm = $p->unit_post_cm > 0 && $p->production_smv > 0?round($p->unit_post_cm/$p->production_smv,2):0;
                            $p->cpm_ww = 0.04;
                            if($p->unit_id == 3){
                                $p->cpm_ww = 0.055;
                            }elseif($p->unit_id == 1){
                                $p->cpm_ww = 0.05;
                            }
                            $sah = 0;
                            if($p->man_hours > 0 && $p->man_power > 0){
                                $p->working_hour = round($p->man_hours/$p->man_power, 2);
                                $p->production_cost = round(($p->man_hours*60)*$p->cpm_ww, 2);
                                if($p->production_cost > 0){
                                    $p->unit_cost = round($p->production_cost/$p->sewing_qty,2);
                                }
                                if($p->production_smv > 0){
                                    $sah = ($p->sewing_qty*$p->production_smv)/60;
                                    if($p->man_hours > 0){
                                        $p->day_eff = round((($sah/$p->man_hours)*100), 2);
                                    }
                                }
                            }
                            $p->produced_hour = round($sah)??0;
                            $p->profit_loss = round($p->total_post_cm-$p->production_cost, 2);
                            $p->unit_p_l = round($p->profit_loss > 0?$p->profit_loss/$p->sewing_qty:0, 2);
                            return $p;
                        }
                        
                    })->values();
            }else{
                $prodData = $orderData->values();
            }
            $data['type'] = 'success';
            $data['values'] = $prodData;
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }
}
