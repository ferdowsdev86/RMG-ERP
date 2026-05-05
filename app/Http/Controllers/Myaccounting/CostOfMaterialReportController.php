<?php
namespace App\Http\Controllers\Myaccounting;

use App\Models\Hr\Line;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class CostOfMaterialReportController extends Controller
{
    public function __construct()
    {
        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 3000);
    }

    public function index()
    {
        if(!auth()->user()->canany(['Cost Of Material Report'])) {
            return $this->backWithError('Unauthorized');
        }
        return view('accounting.backend.pages.reports.cost-of-material.index');
    }

    public function attributes()
    {
        $data['units'] = DB::table('hr_unit')->whereIn('hr_unit_id',[1,2,3])->select('hr_unit_id','hr_unit_name','hr_unit_short_name')->orderBy('hr_unit_id','asc')->get()->toArray();
        $data['buyers'] = DB::table('mr_buyer')->select('b_id','b_name')->get()->keyBy('b_id');
        return response()->json($data);
    }

    public function report_data(Request $request)
    {
        list($from_date, $to_date, $unit_ids, $buyer_ids, $order_id, $po_id) = [
            $request->from_date,
            $request->to_date,
            $request->unit_ids ?? [],
            $request->buyer_ids ?? [],
            $request->order_id,
            $request->po_id
        ];

        $purchaseOrders = DB::table('mbmcomm.export_child_po_info as a')
            ->join('mr_order_entry as o', 'a.mr_order_entry_order_id', '=', 'o.order_id')
            ->join('mr_style as st', 'o.mr_style_stl_id', '=', 'st.stl_id')
            ->join('mr_purchase_order as d', 'a.mr_purchase_order_id', '=', 'd.po_id')

            ->join('mbmcomm.export_master as e', 'a.export_master_id', '=', 'e.id')
            ->join('cm_file as f', 'e.file_id', '=', 'f.id')
            ->join('mr_country as c', 'e.country_id', '=', 'c.cnt_id')
            ->join('mr_material_color as clr', 'd.clr_id', '=', 'clr.clr_id')
            ->leftJoin('daily_productions as dp','d.po_id','dp.po_id')
            ->selectRaw("d.po_id,d.po_no,e.item as product_category,st.stl_no as style,o.order_id,o.order_qty,o.mr_buyer_b_id as buyer_id,f.hr_unit as unit_id,
                a.production_unit_id as prod_unit,
                DATE_FORMAT(STR_TO_DATE(CONCAT(o.order_year, '-', LPAD(o.order_month, 2, '0'), '-01'), '%Y-%m-%d'), '%M') AS month,
                o.order_code as mbm_order,d.po_qty,st.unit_wise_production_smv,
                REPLACE(FORMAT((d.po_qty * a.unit_price),2),',','') as po_value,c.cnt_name as country,
                (CASE WHEN clr.clr_addt_name THEN CONCAT(clr.clr_name,' (',clr.clr_addt_name,')') ELSE clr.clr_name END) as color,
                SUM(CASE WHEN dp.mr_operation_type_id = 1 AND dp.status = 'Out' THEN dp.prod_qty ELSE 0 END) as cutting_qty,
                SUM(CASE WHEN dp.mr_operation_type_id = 2 AND dp.status = 'Out' THEN dp.prod_qty ELSE 0 END) as sewing_qty,
                SUM(CASE WHEN dp.mr_operation_type_id = 9 AND dp.status = 'Out' THEN dp.prod_qty ELSE 0 END) as wash_qty,
                SUM(CASE WHEN dp.mr_operation_type_id = 3 AND dp.status = 'Out' THEN dp.prod_qty ELSE 0 END) as finishing_qty,
                GROUP_CONCAT(DISTINCT  CASE WHEN dp.mr_operation_type_id = 2 AND dp.status = 'Out' THEN dp.pt_daily_line_target_id END SEPARATOR ', ') as pt_daily_line_target_id
            ")
            ->where('e.is_hub','<>',1)
            ->when($from_date && $to_date,function($q) use ($from_date,$to_date){
                $q->whereBetween('e.ex_factory_date',[$from_date,$to_date]);
            })
            ->when(count($unit_ids) > 0,function($q) use ($unit_ids){
                $q->whereIn('f.hr_unit',$unit_ids);
            })
            ->when(count($buyer_ids) > 0,function($q) use ($buyer_ids){
                $q->whereIn('e.buyer_id',$buyer_ids);
            })
            ->when($po_id,function($q) use ($po_id){
                $q->where('a.mr_purchase_order_id',$po_id);
            })
            ->when($order_id,function($q) use ($order_id){
                $q->where('a.mr_order_entry_order_id',$order_id);
            })
            // ->where('a.mr_purchase_order_id',43495)
           ->orderByRaw("STR_TO_DATE(CONCAT(o.order_year, '-', LPAD(o.order_month, 2, '0'), '-01'), '%Y-%m-%d') ASC")
            ->groupBy('a.mr_purchase_order_id')
            ->get();

        $poIds = $purchaseOrders->pluck('po_id')->unique()->toArray();
        $shippingData = DB::table('mbmcomm.export_child_po_info')
        ->whereIn('mr_purchase_order_id',$poIds)
        ->selectRaw("mr_purchase_order_id,SUM(inv_qty) as ship_qty,SUM(value) as ship_value")
        ->groupBy('mr_purchase_order_id')
        ->get()
        ->keyBy('mr_purchase_order_id');

        $orderIds = $purchaseOrders->pluck('order_id')->unique()->all();

        $orderPreCmAndPostCm = DB::table('mr_order_entry as o')
            ->leftJoin('mr_order_bom_other_costing as bom', 'bom.mr_order_entry_order_id', '=', 'o.order_id')
            ->leftJoin('mr_order_operation_n_cost as wash_cost', function ($join) {
                $join->on('wash_cost.mr_order_entry_order_id', '=', 'o.order_id')
                    ->where('wash_cost.mr_operation_opr_id', '=', 9); //Wash Operation
            })
            ->whereIn('o.order_id', $orderIds)
            ->select(
                'o.order_id',
                'o.order_qty',
                'bom.cm',
                'bom.post_cm',
                DB::raw("IFNULL(wash_cost.unit_price,0) as wash_unit_price"),
                DB::raw("CAST(ROUND(o.order_qty * IFNULL(bom.cm, 0), 2) AS CHAR) as pre_cost_cm_value"),
                DB::raw("CAST(ROUND(o.order_qty * IFNULL(bom.post_cm, 0), 2) AS CHAR) as post_cost_cm_value"),
                DB::raw("CAST(ROUND(o.order_qty * IFNULL(wash_cost.unit_price, 0), 2) AS CHAR) as pre_wash_value"),
            )
            ->get()
            ->keyBy('order_id');

        $orderBomCostingBooking = DB::table('mr_order_entry as o')
        ->join('mr_order_bom_costing_booking as bom','bom.order_id','o.order_id')
        ->whereIn('o.order_id', $orderIds)
        ->selectRaw("o.order_id,o.order_qty,bom.id as bom_id,bom.precost_value,bom.mr_material_category_mcat_id as cat_id")
        ->get();
        $bomIds = $orderBomCostingBooking->pluck('cat_id','bom_id')->toArray();

        $OrderWisePreCostingFabricAccessoriesUnitPrice = $orderBomCostingBooking->groupBy('order_id')->map(function($q){
            $order_qty = $q->first()->order_qty;
            return [
                'fabric' => number_format($q->where("cat_id",1)->sum('precost_value')/$order_qty,2,'.',''),
                'accessories' => number_format($q->where("cat_id",'<>',1)->sum('precost_value')/$order_qty,2,'.','')
            ];
        })->toArray();

        $piBookingDetails = DB::table('cm_pi_details as cpd')
        ->join('cm_pi_master as cpm','cpd.pi_id','cpm.id')
        ->join('mr_order_entry as o','cpd.order_id','o.order_id')
        ->join('mr_order_bom_costing_booking as bom','cpd.mr_order_bom_costing_booking_id','bom.id')
        ->whereIn('cpd.mr_order_bom_costing_booking_id',array_keys($bomIds))
        ->where('cpm.cancel_status','<>',1)
        ->selectRaw("cpm.id as pi_id,cpm.ref_pi_id,o.order_id,o.order_qty,bom.id as bom_id,cpd.mr_cat_item_mcat_id as cat_id,cpd.pi_value")
        ->get();

        $refPiId = $piBookingDetails->pluck('ref_pi_id')->filter()->unique()->values()->all();

        $OrderWisePostCostingFabricAccessoriesUnitPrice = $piBookingDetails->whereNotIn('pi_id',$refPiId)->groupBy('order_id')->map(function($q){
            $order_qty = $q->first()->order_qty;
            return [
                'fabric' => number_format($q->where("cat_id",1)->sum('pi_value')/$order_qty,2,'.',''),
                'accessories' => number_format($q->where("cat_id",'<>',1)->sum('pi_value')/$order_qty,2,'.','')
            ];
        });

        $pt_sewing_line_target_ids =  collect($purchaseOrders)->flatMap(function ($item) {
                return explode(',', $item->pt_daily_line_target_id);
            })->map(function ($pt_daily_line_target_id) {
                return trim($pt_daily_line_target_id); // remove spaces if any
            })->unique()->values()->all();
        $productionSewingLineWiseManHour = DB::table('pt_sewing_daily_line_targets as t')
        ->join('daily_productions as dp','dp.pt_daily_line_target_id','t.id')
        ->selectRaw("t.id,SUM(dp.prod_qty) as sewing_qty,t.total_man_hrs")
        ->whereIn('t.id',$pt_sewing_line_target_ids)
        ->where([['dp.mr_operation_type_id',2],['dp.status','Out']])
        ->groupBy('dp.pt_daily_line_target_id')
        ->get();

       $GSLOrders = DB::table('mbm_os.os_orders')
        ->whereIn('mr_order_id', $orderIds)
        ->distinct()
        ->pluck('mr_order_id')
        ->toArray();


        $units = [1=>'MBM',2=>'CEIL',3=>'AQL'];
        $buyers = DB::table('mr_buyer')->pluck('b_name','b_id')->toArray();
        $report_data = collect($purchaseOrders)->map(function($q) use ($units,$buyers,$orderPreCmAndPostCm,$OrderWisePreCostingFabricAccessoriesUnitPrice,
            $OrderWisePostCostingFabricAccessoriesUnitPrice,$shippingData,$productionSewingLineWiseManHour,$GSLOrders){
            $order_id  = $q->order_id;
            $pt_sewing_line_target_ids = array_map('trim', explode(',', $q->pt_daily_line_target_id));
            $sewing_line_total_man_hours = count($pt_sewing_line_target_ids) > 0 ? $productionSewingLineWiseManHour->whereIn('id',$pt_sewing_line_target_ids)->sum('total_man_hrs') : 0;
            $sewing_line_total_prod_qty = count($pt_sewing_line_target_ids) > 0 ? $productionSewingLineWiseManHour->whereIn('id',$pt_sewing_line_target_ids)->sum('sewing_qty') : 0;


            $unit_wise_production_smv = $q->unit_wise_production_smv ? json_decode($q->unit_wise_production_smv) : json_decode(json_encode(['mbm' => 0,'ceil' => 0,'aql' => 0]));
            $prod_unit_smv = 0;
            if($q->prod_unit == 1)
            {
                $prod_unit_smv = $unit_wise_production_smv->mbm;
            }elseif ($q->prod_unit == 2) {
                $prod_unit_smv = $unit_wise_production_smv->ceil;
            }elseif($q->prod_unit == 3){
                $prod_unit_smv = $unit_wise_production_smv->aql;
            }

            $q->sewing_per_unit_price = $sewing_line_total_prod_qty > 0 && $sewing_line_total_man_hours > 0 ? number_format($sewing_line_total_prod_qty/$sewing_line_total_man_hours,2,'.','') : 0;
            $q->ship_qty = $shippingData[$q->po_id]->ship_qty ?? 0;
            $q->ship_value = number_format(($shippingData[$q->po_id]->ship_value ?? 0),2,'.','');
            $q->unit = $units[$q->unit_id] ?? null;
            $q->area = $units[$q->prod_unit] ?? null;
            $q->buyer = $buyers[$q->buyer_id] ?? null;
            $q->total_pre_cost_cm = number_format(($orderPreCmAndPostCm[$order_id]->cm ?? 0) * $q->ship_qty,2,'.','');
            $q->pre_wash_cost = number_format(($orderPreCmAndPostCm[$order_id]->wash_unit_price ?? 0) * $q->ship_qty,2,'.','');
            $q->total_post_cost_cm = 0;
            $q->pre_fabric_cost = number_format(($OrderWisePreCostingFabricAccessoriesUnitPrice[$order_id]['fabric'] ?? 0) * $q->ship_qty,2,'.','');
            $q->pre_accessories_cost = number_format(($OrderWisePreCostingFabricAccessoriesUnitPrice[$order_id]['accessories'] ?? 0) * $q->ship_qty,2,'.','');
            $q->post_fabric_cost = number_format(($OrderWisePostCostingFabricAccessoriesUnitPrice[$order_id]['fabric'] ?? 0) * $q->ship_qty,2,'.','');
            $q->post_accessories_cost = number_format(($OrderWisePostCostingFabricAccessoriesUnitPrice[$order_id]['accessories'] ?? 0) * $q->ship_qty,2,'.','');
            $q->value_added_cost = 0;
            $q->post_wash_cost = 0;
            $q->total_materials_cost = number_format($q->post_fabric_cost + $q->post_accessories_cost + $q->value_added_cost + $q->post_wash_cost,2,'.','');
            $q->total_actual_post_cm = number_format($q->ship_value - $q->total_materials_cost,2,'.','');
            $q->cm_per_unit = $q->ship_qty ? number_format($q->total_actual_post_cm/$q->ship_qty,2,'.','') : 0;
            $q->production_cost = 0;
            $q->profit_loss = number_format($q->total_actual_post_cm - $q->production_cost,2,'.','');
            $q->cpm_dl = 0;
            $q->man_hour = round($q->sewing_per_unit_price * $q->sewing_qty);
            $q->total_dl = number_format($q->man_hour * 60 * $q->cpm_dl,2,'.','');
            $q->cpm_oh = 0;
            $q->total_oh = number_format($q->man_hour * 60 * $q->cpm_oh,2,'.','');
            $q->cpm = number_format($q->cpm_dl + $q->cpm_oh,2,'.','');
            $q->total_production_cost = number_format($q->total_dl + $q->total_oh,2,'.','');
            $q->cut_to_ship_ratio = ($q->cutting_qty > 0 ? number_format(($q->ship_qty/$q->cutting_qty)*100,2,'.','') : 0).'%';
            $q->shipped_sah_actual = round(($prod_unit_smv*$q->ship_qty)/60);
            $q->efficiency = ($q->man_hour > 0 ? number_format(($q->shipped_sah_actual/$q->man_hour)*100,2,'.','') : 0).'%';
            $q->pre_cost_epm = $q->shipped_sah_actual > 0 ? number_format($q->total_pre_cost_cm/($q->shipped_sah_actual*60),3,'.','') : 0;
            $q->post_cost_epm = $q->shipped_sah_actual > 0 ? number_format($q->total_actual_post_cm/($q->shipped_sah_actual*60),3,'.','') : 0;
            $q->epm_range = null;
            $q->pre_costing_cm_per_pcs = $q->ship_qty > 0 ? number_format($q->total_pre_cost_cm/$q->ship_qty,2,'.','') : 0;
            $q->gsl_cm_unit_bdt = null;
            $q->conversion_rate = null;
            $q->gsl_cm_unit_usd = $q->gsl_cm_unit_bdt > 0 && $q->conversion_rate > 0 ? number_format($q->gsl_cm_unit_bdt/$q->conversion_rate,2,'.','') : 0;
            $q->diff = $q->pre_costing_cm_per_pcs - ($q->gsl_cm_unit_usd ?? 0);
            $q->total_gsl_cm = number_format($q->ship_qty * $q->gsl_cm_unit_usd,2,'.','');
            $q->cost_percentage =  $q->total_gsl_cm > 0 && $q->total_actual_post_cm > 0 ? number_format(($q->total_gsl_cm/$q->total_actual_post_cm)*100,2,'.','') : 0;
            $q->gsl_savings_value = null;
            $q->commercial_cost = null;
            $q->production_cost_repeat = $q->total_gsl_cm + ($q->commercial_cost??0);
            $q->profit_loss_repeat = null;
            $q->profit_percent_fob = $q->profit_loss_repeat > 0 && $q->ship_value > 0 ? number_format(($q->profit_loss_repeat / $q->ship_value)*100,2,'.','') : 0;
            $q->wash_profit_percent = null;
            $q->wash_profit_est =number_format(($q->post_wash_cost??0) * (($q->wash_profit_percent??0)/100),2,'.','');
            $q->strass_revenue_unit = null;
            $q->strass_revenue_total = number_format($q->ship_qty * ($q->strass_revenue_unit??0),2,'.','');
            $q->materials_cost_repeat = null;
            $q->total_materials_cost_repeat = number_format($q->ship_qty * ($q->materials_cost_repeat??0),2,'.','');
            $q->total_strass_cm = $q->strass_revenue_total - $q->total_materials_cost_repeat;
            $q->operating_cost = null;
            $q->total_operating_cost = number_format($q->ship_qty * ($q->operating_cost??0),2,'.','');;
            $q->profit_from_strass = number_format($q->total_strass_cm - $q->total_operating_cost,2,'.','');
            $q->profit_percent = $q->profit_from_strass > 0 && $q->strass_revenue_total > 0 ? number_format(($q->profit_from_strass/ $q->strass_revenue_total)*100,2,'.','') : 0;
            $q->total_profit_strass_wash = $q->wash_profit_est+$q->profit_from_strass;
            $q->actual_profit = $q->profit_loss+$q->total_profit_strass_wash;
            $q->actual_profit_percent_fob = $q->actual_profit > 0 && $q->ship_value > 0 ? number_format(($q->actual_profit/$q->ship_value)*100,2,'.','') : 0;
            $q->remarks = null;
            $q->factory = in_array($order_id,$GSLOrders) ? 'GSL' : 'In-House';
            return $q;
        })->values()->toArray();
        $data['value']          = $report_data;

        $report_data = collect($report_data);
        $po_qty = $report_data->sum('po_qty');
        $po_value = number_format($report_data->sum('po_value'),2,'.','');
        $ship_qty = $report_data->sum('ship_qty');
        $ship_value = number_format($report_data->sum('ship_value'),2,'.','');
        $total_pre_cost_cm = number_format($report_data->sum('total_pre_cost_cm'),2,'.','');
        $pre_wash_cost = number_format($report_data->sum('pre_wash_cost'),2,'.','');
        $total_post_cost_cm = number_format($report_data->sum('total_post_cost_cm'),2,'.','');
        $pre_fabric_cost = number_format($report_data->sum('pre_fabric_cost'),2,'.','');
        $pre_accessories_cost = number_format($report_data->sum('pre_accessories_cost'),2,'.','');
        $post_fabric_cost = number_format($report_data->sum('post_fabric_cost'),2,'.','');
        $post_accessories_cost = number_format($report_data->sum('post_accessories_cost'),2,'.','');
        $value_added_cost =number_format($report_data->sum('value_added_cost'),2,'.','');
        $post_wash_cost = number_format($report_data->sum('post_wash_cost'),2,'.','');
        $total_materials_cost = number_format($post_fabric_cost + $post_accessories_cost + $value_added_cost + $post_wash_cost,2,'.','');
        $total_actual_post_cm = number_format($ship_value - $total_materials_cost,2,'.','');
        $cm_per_unit = $ship_qty ? number_format($total_actual_post_cm/$ship_qty,2,'.','') : 0;
        $production_cost = number_format($report_data->sum('production_cost'),2,'.','');
        $profit_loss = number_format($total_actual_post_cm - $production_cost,2,'.','');
        $total_dl = number_format($report_data->sum('total_dl'),2,'.','');
        $man_hour = number_format($report_data->sum('man_hour'),2,'.','');
        $cpm_dl = $total_dl > 0 && $man_hour > 0 ? number_format($total_dl/($man_hour*60),2,'.','') : 0;
        $total_oh = number_format($report_data->sum('total_oh'),2,'.','');
        $cpm_oh = $total_oh > 0 && $man_hour > 0 ? number_format($total_oh/($man_hour*60),2,'.','') : 0;
        $total_production_cost = number_format($report_data->sum('total_production_cost'),2,'.','');
        $cpm = $total_production_cost > 0 && $man_hour > 0 ? number_format($total_production_cost/($man_hour*60),2,'.','') : 0;
        $cutting_qty = number_format($report_data->sum('cutting_qty'),2,'.','');
        $sewing_qty = number_format($report_data->sum('sewing_qty'),2,'.','');
        $wash_qty = number_format($report_data->sum('wash_qty'),2,'.','');
        $finishing_qty = number_format($report_data->sum('finishing_qty'),2,'.','');
        $cut_to_ship_ratio = ($cutting_qty > 0 ? number_format(($ship_qty/$cutting_qty)*100,2,'.','') : 0).'%';
        $shipped_sah_actual = number_format($report_data->sum('shipped_sah_actual'),2,'.','');
        $efficiency = null;
        $pre_cost_epm = null;
        $post_cost_epm = null;
        $epm_range = null;
        $pre_costing_cm_per_pcs = null;
        $gsl_cm_unit_bdt = null;
        $conversion_rate = null;
        $gsl_cm_unit_usd = null;
        $diff = null;
        $total_gsl_cm = number_format($report_data->sum('total_gsl_cm'),2,'.','');
        $cost_percentage =  null;
        $gsl_savings_value = number_format($report_data->sum('gsl_savings_value'),2,'.','');
        $commercial_cost = null;
        $production_cost_repeat = number_format($report_data->sum('production_cost_repeat'),2,'.','');
        $profit_loss_repeat = number_format($report_data->sum('profit_loss_repeat'),2,'.','');
        $profit_percent_fob = null;
        $wash_profit_percent = null;
        $wash_profit_est = number_format($report_data->sum('wash_profit_est'),2,'.','');
        $strass_revenue_unit = null;
        $strass_revenue_total = number_format($report_data->sum('strass_revenue_total'),2,'.','');
        $materials_cost_repeat = null;
        $total_materials_cost_repeat = number_format($report_data->sum('total_materials_cost_repeat'),2,'.','');
        $total_strass_cm = number_format($report_data->sum('total_strass_cm'),2,'.','');
        $operating_cost = null;
        $total_operating_cost =number_format($report_data->sum('total_operating_cost'),2,'.','');
        $profit_from_strass = number_format($report_data->sum('profit_from_strass'),2,'.','');
        $profit_percent = null;
        $total_profit_strass_wash = number_format($report_data->sum('total_profit_strass_wash'),2,'.','');
        $actual_profit = number_format($report_data->sum('actual_profit'),2,'.','');
        $actual_profit_percent_fob = null;

        $data['total'] = compact(
            'po_qty', 'po_value', 'ship_qty', 'ship_value',
            'total_pre_cost_cm', 'pre_wash_cost', 'total_post_cost_cm',
            'pre_fabric_cost', 'pre_accessories_cost', 'post_fabric_cost',
            'post_accessories_cost', 'value_added_cost', 'post_wash_cost',
            'total_materials_cost', 'total_actual_post_cm', 'cm_per_unit',
            'production_cost', 'profit_loss', 'total_dl', 'man_hour',
            'cpm_dl', 'total_oh', 'cpm_oh', 'total_production_cost',
            'cpm', 'cutting_qty', 'sewing_qty', 'wash_qty', 'finishing_qty',
            'cut_to_ship_ratio', 'shipped_sah_actual', 'efficiency',
            'pre_cost_epm', 'post_cost_epm', 'epm_range',
            'pre_costing_cm_per_pcs', 'gsl_cm_unit_bdt', 'conversion_rate',
            'gsl_cm_unit_usd', 'diff', 'total_gsl_cm', 'cost_percentage',
            'gsl_savings_value', 'commercial_cost', 'production_cost_repeat',
            'profit_loss_repeat', 'profit_percent_fob', 'wash_profit_percent',
            'wash_profit_est', 'strass_revenue_unit', 'strass_revenue_total',
            'materials_cost_repeat', 'total_materials_cost_repeat',
            'total_strass_cm', 'operating_cost', 'total_operating_cost',
            'profit_from_strass', 'profit_percent', 'total_profit_strass_wash',
            'actual_profit', 'actual_profit_percent_fob'
        );
        $data['generated_at']   = date('d F, Y h:i: A');
        $data['generated_by']   = auth()->user()->name;
        $data['from_date']      = date('d-M-Y',strtotime($from_date));
        $data['to_date']        = date('d-M-Y',strtotime($to_date));
        return response()->json($data);

    }

    public function indexNew()
    {
        if(!auth()->user()->canany(['Cost Of Material Report'])) {
            return $this->backWithError('Unauthorized');
        }

        return view('accounting.backend.pages.reports.cost-of-material.index-new');
    }

    public function attributesNew()
    {
        $data['units'] = DB::table('hr_unit')->whereIn('hr_unit_id',[1,2,3])->select('hr_unit_id','hr_unit_name','hr_unit_short_name')->orderBy('hr_unit_id','asc')->get()->toArray();
        $data['buyers'] = DB::table('mr_buyer')->select('b_id','b_name')->get()->keyBy('b_id');
        return response()->json($data);
    }

    public function reportDataNew(Request $request)
    {

        list($from_date, $to_date, $unit_ids, $buyer_ids, $order_id, $po_id) = [
            $request->from_date ?? null,
            $request->to_date ?? null,
            $request->unit_ids ?? [],
            $request->buyer_ids ?? [],
            $request->order_id,
            $request->po_id
        ];

        DB::enableQueryLog();
        // $purchaseOrders = DB::table('mbmcomm.export_child_po_info as a')
        
        if($request->criteria == 1) {
            // $purchaseOrders = DB::table('daily_productions as dp')
            //     ->leftJoin('mr_order_entry as o', 'dp.order_id', '=', 'o.order_id')
            //     ->leftJoin('mbmcomm.export_child_po_info as a', 'a.mr_order_entry_order_id', 'o.order_id')
            //     ->leftJoin('mr_order_bom_other_costing as ct', 'ct.mr_order_entry_order_id', 'o.order_id')
            //     ->leftJoin('cm_sales_contract as sc', 'sc.id', 'o.sales_contract_id')
            //     ->leftJoin('cm_file as fl', 'fl.id', 'sc.file_no_id')
            //     // join cm_sales_contract with sales_contract_id
            //     ->leftjoin('mr_brand as br', 'br.br_id', '=', 'o.mr_brand_br_id')
            //     ->leftjoin('mr_style as st', 'o.mr_style_stl_id', '=', 'st.stl_id')
            //     ->leftjoin('mr_purchase_order as d', 'a.mr_purchase_order_id', '=', 'd.po_id')
            //     ->leftJoin('mbmcomm.export_master as e', 'a.export_master_id', '=', 'e.id')
            //     ->leftJoin('cm_file as f', 'e.file_id', '=', 'f.id')
            //     ->leftJoin('mr_country as c', 'e.country_id', '=', 'c.cnt_id')
            //     ->leftJoin('mr_material_color as clr', 'd.clr_id', '=', 'clr.clr_id')
            //     // ->leftJoin('daily_productions as dp','d.po_id','dp.po_id')
            //     ->selectRaw("d.po_id,d.po_no,COALESCE(e.item, st.stl_description) as product_category,st.stl_no as style,o.order_id,o.order_qty,o.mr_buyer_b_id as buyer_id,o.unit_id,
            //         o.prod_unit, o.order_status, o.os_status, 
            //         DATE_FORMAT(STR_TO_DATE(CONCAT(o.order_year, '-', LPAD(o.order_month, 2, '0'), '-01'), '%Y-%m-%d'), '%M') AS month,
            //         o.order_id, o.order_code as mbm_order, o.order_qty, ct.agent_fob, sc.lc_contract_no, fl.file_no, br.br_name, d.po_qty, st.unit_wise_stl_smv, st.unit_wise_production_smv,
            //         REPLACE(FORMAT((d.po_qty * a.unit_price),2),',','') as po_value,c.cnt_name as country,
            //         (CASE WHEN clr.clr_addt_name THEN CONCAT(clr.clr_name,' (',clr.clr_addt_name,')') ELSE clr.clr_name END) as color,
            //         SUM(CASE WHEN dp.mr_operation_type_id = 1 AND dp.status = 'Out' THEN dp.prod_qty ELSE 0 END) as cutting_qty,
            //         SUM(CASE WHEN dp.mr_operation_type_id = 2 AND dp.status = 'Out' THEN dp.prod_qty ELSE 0 END) as sewing_qty,
            //         SUM(CASE WHEN dp.mr_operation_type_id = 9 AND dp.status = 'Out' THEN dp.prod_qty ELSE 0 END) as wash_qty,
            //         SUM(CASE WHEN dp.mr_operation_type_id = 3 AND dp.status = 'Out' THEN dp.prod_qty ELSE 0 END) as finishing_qty,
            //         GROUP_CONCAT(DISTINCT  CASE WHEN dp.mr_operation_type_id = 2 AND dp.status = 'Out' THEN dp.pt_daily_line_target_id END SEPARATOR ', ') as pt_daily_line_target_id,
            //         SUM(a.inv_qty) as ship_qty,
            //         SUM(a.value) as ship_value,
            //         ROUND(SUM(a.value)/SUM(a.inv_qty), 2) as ship_unit_price,
            //         CASE WHEN o.factory_unit_id = 16 THEN o.unit_id WHEN o.factory_unit_id IN (1,2,3) THEN o.factory_unit_id ELSE o.prod_unit END as _unit_id
            //     ")
            //     // ->where('e.is_hub','<>',1)
            //     ->when($request->criteria == 1 && $from_date && $to_date,function($q) use ($from_date,$to_date){
            //         $q->whereBetween('dp.prod_date', [$from_date,$to_date])
            //             ->where('dp.mr_operation_type_id', Line::OPR_SEWING)
            //             ->where('dp.status', 'Out');
            //         // $q->where('dp.prod_date', '<=', $to_date);
            //     })
            //     ->when($request->criteria == 2 && $from_date && $to_date,function($q) use ($from_date,$to_date){
            //         $q->whereBetween('o.order_delivery_date',[$from_date,$to_date]);
            //     })
            //     ->when($request->criteria == 3 && $from_date && $to_date,function($q) use ($from_date,$to_date){
            //         $q->whereBetween('e.finance_vessel_sail ',[$from_date,$to_date]);
            //     })
            //     // ->when(in_array($request->criteria, [2, 3]), function ($q) {
            //     //     $q->where('o.order_status', 'Completed');
            //     // })
            //     ->when(count($unit_ids) == 1 && $unit_ids[0] == -1, function ($q) {
            //         $q->whereIn('o.unit_id', [1, 2, 3]);
            //     })
            //     ->when(count($unit_ids) > 0 && $unit_ids[0] != -1, function($q) use ($unit_ids){
            //         $q->whereIn('o.unit_id',$unit_ids);
            //     })
            //     ->when(count($buyer_ids) > 0,function($q) use ($buyer_ids){
            //         $q->whereIn('e.buyer_id',$buyer_ids);
            //     })
            //     ->when($po_id,function($q) use ($po_id){
            //         $q->where('d.po_id',$po_id);
            //     })
            //     ->when($order_id,function($q) use ($order_id){
            //         $q->where('o.order_id',$order_id);
            //     })
            //     // ->where('a.mr_purchase_order_id',43495)
            //     ->orderByRaw("STR_TO_DATE(CONCAT(o.order_year, '-', LPAD(o.order_month, 2, '0'), '-01'), '%Y-%m-%d') ASC")
            //     ->groupBy('o.order_id')
            //     ->get();

            // $purchaseOrders = DB::table('mr_order_entry as o')
            //                     ->leftJoin('mr_brand as br', 'br.br_id', '=', 'o.mr_brand_br_id')
            //                     ->leftJoin('mr_style as st', 'o.mr_style_stl_id', '=', 'st.stl_id')
            //                     ->leftJoin('mr_order_bom_other_costing as ct', 'ct.mr_order_entry_order_id', 'o.order_id')
            //                     ->leftJoin('cm_sales_contract as sc', 'sc.id', 'o.sales_contract_id')
            //                     ->leftJoin('cm_file as fl', 'fl.id', 'sc.file_no_id')

            //                     // Production Subquery (already good)
            //                     ->leftJoinSub(
            //                         DB::table('daily_productions')
            //                             ->select('order_id')
            //                             ->selectRaw("SUM(CASE WHEN mr_operation_type_id = 1 AND status = 'Out' THEN prod_qty ELSE 0 END) as cutting_qty")
            //                             ->selectRaw("SUM(CASE WHEN mr_operation_type_id = 2 AND status = 'Out' THEN prod_qty ELSE 0 END) as sewing_qty")
            //                             ->selectRaw("SUM(CASE WHEN mr_operation_type_id = 9 AND status = 'Out' THEN prod_qty ELSE 0 END) as wash_qty")
            //                             ->selectRaw("SUM(CASE WHEN mr_operation_type_id = 3 AND status = 'Out' THEN prod_qty ELSE 0 END) as finishing_qty")
            //                             ->selectRaw("GROUP_CONCAT(DISTINCT CASE WHEN mr_operation_type_id = 2 AND status = 'Out' THEN pt_daily_line_target_id END SEPARATOR ', ') as pt_daily_line_target_id")
            //                             ->when($request->criteria == 1 && $from_date && $to_date, function ($q) use ($from_date, $to_date) {
            //                                 $q->whereBetween('prod_date', [$from_date, $to_date])
            //                                 ->where('mr_operation_type_id', Line::OPR_SEWING)
            //                                 ->where('status', 'Out');
            //                             })
            //                             ->groupBy('order_id'),
            //                         'prod',
            //                         'prod.order_id',
            //                         '=',
            //                         'o.order_id'
            //                     )

            //                     // === SHIPMENT / PO Aggregated Subquery (Most Important Fix) ===
            //                     ->leftJoinSub(
            //                         DB::table('mbmcomm.export_child_po_info as a')
            //                             ->leftJoin('mr_purchase_order as d', 'a.mr_purchase_order_id', '=', 'd.po_id')
            //                             ->leftJoin('mbmcomm.export_master as e', 'a.export_master_id', '=', 'e.id')
            //                             ->leftJoin('cm_file as f', 'e.file_id', '=', 'f.id')
            //                             ->leftJoin('mr_country as c', 'e.country_id', '=', 'c.cnt_id')
            //                             ->leftJoin('mr_material_color as clr', 'd.clr_id', '=', 'clr.clr_id')
            //                             ->select('a.mr_order_entry_order_id as order_id')
            //                             ->selectRaw("GROUP_CONCAT(DISTINCT d.po_id) as po_ids")
            //                             ->selectRaw("GROUP_CONCAT(DISTINCT d.po_no) as po_nos")
            //                             ->selectRaw("SUM(a.inv_qty) as ship_qty")
            //                             ->selectRaw("SUM(a.value) as ship_value")
            //                             ->selectRaw("ROUND(SUM(a.value) / NULLIF(SUM(a.inv_qty), 0), 2) as ship_unit_price")
            //                             ->selectRaw("MAX(c.cnt_name) as country")                    // or GROUP_CONCAT if multiple
            //                             ->selectRaw("GROUP_CONCAT(DISTINCT 
            //                                 CASE WHEN clr.clr_addt_name 
            //                                     THEN CONCAT(clr.clr_name, ' (', clr.clr_addt_name, ')') 
            //                                     ELSE clr.clr_name 
            //                                 END) as colors")
            //                             ->selectRaw("SUM(d.po_qty) as total_po_qty")
            //                             ->selectRaw("MAX(COALESCE(e.item, '')) as product_category_from_export")
            //                             ->groupBy('a.mr_order_entry_order_id'),
            //                         'ship',
            //                         'ship.order_id',
            //                         '=',
            //                         'o.order_id'
            //                     )

            //                     ->selectRaw("
            //                         o.order_id,
            //                         o.order_code as mbm_order,
            //                         o.order_qty,
            //                         o.mr_buyer_b_id as buyer_id,
            //                         o.unit_id,
            //                         o.prod_unit,
            //                         o.order_status,
            //                         o.os_status,
            //                         DATE_FORMAT(STR_TO_DATE(CONCAT(o.order_year, '-', LPAD(o.order_month, 2, '0'), '-01'), '%Y-%m-%d'), '%M') AS month,

            //                         br.br_name,
            //                         st.stl_no as style,
            //                         st.stl_description,
            //                         COALESCE(ship.product_category_from_export, st.stl_description) as product_category,

            //                         ct.agent_fob,
            //                         sc.lc_contract_no,
            //                         fl.file_no,

            //                         ship.po_ids,
            //                         ship.po_nos,
            //                         ship.total_po_qty as po_qty,
            //                         ship.ship_qty,
            //                         ship.ship_value,
            //                         ship.ship_unit_price,
            //                         ship.country,
            //                         ship.colors as color,

            //                         COALESCE(prod.cutting_qty, 0) as cutting_qty,
            //                         COALESCE(prod.sewing_qty, 0) as sewing_qty,
            //                         COALESCE(prod.wash_qty, 0) as wash_qty,
            //                         COALESCE(prod.finishing_qty, 0) as finishing_qty,
            //                         prod.pt_daily_line_target_id,

            //                         CASE WHEN o.factory_unit_id = 16 THEN o.unit_id 
            //                             WHEN o.factory_unit_id IN (1,2,3) THEN o.factory_unit_id 
            //                             ELSE o.prod_unit 
            //                         END as _unit_id
            //                     ")

            //                     ->when($order_id, function($q) use ($order_id) {
            //                         $q->where('o.order_id', $order_id);
            //                     })
            //                     ->when($request->criteria == 2 && $from_date && $to_date, function($q) use ($from_date, $to_date) {
            //                         $q->whereBetween('o.order_delivery_date', [$from_date, $to_date]);
            //                     })
            //                     ->when($request->criteria == 3 && $from_date && $to_date, function($q) use ($from_date, $to_date) {
            //                         $q->whereBetween('e.finance_vessel_sail', [$from_date, $to_date]);   // Note: e is now inside subquery
            //                     })

            //                     ->groupBy('o.order_id')        // Now safe because all aggregations are inside subqueries
            //                     ->orderByRaw("STR_TO_DATE(CONCAT(o.order_year, '-', LPAD(o.order_month, 2, '0'), '-01'), '%Y-%m-%d') ASC")
            //                     ->get();

            $purchaseOrders = DB::table('mr_order_entry as o')
                                ->leftJoin('mr_brand as br', 'br.br_id', '=', 'o.mr_brand_br_id')
                                ->leftJoin('mr_style as st', 'o.mr_style_stl_id', '=', 'st.stl_id')
                                ->leftjoin('mr_garment_type as gmt', 'st.gmt_id', '=', 'gmt.gmt_id')
                                ->leftJoin('mr_order_bom_other_costing as ct', 'ct.mr_order_entry_order_id', 'o.order_id')
                                ->leftJoin('cm_sales_contract as sc', 'sc.id', 'o.sales_contract_id')
                                ->leftJoin('cm_file as fl', 'fl.id', 'sc.file_no_id')
                                ->leftJoinSub(
                                    DB::table('daily_productions as dp')
                                        ->select('dp.order_id')
                                        ->selectRaw("SUM(CASE WHEN dp.mr_operation_type_id = 1 AND dp.status = 'Out' THEN dp.prod_qty ELSE 0 END) as cutting_qty")
                                        ->selectRaw("SUM(CASE WHEN dp.mr_operation_type_id = 2 AND dp.status = 'Out' THEN dp.prod_qty ELSE 0 END) as sewing_qty")
                                        ->selectRaw("SUM(CASE WHEN dp.mr_operation_type_id = 9 AND dp.status = 'Out' THEN dp.prod_qty ELSE 0 END) as wash_qty")
                                        ->selectRaw("SUM(CASE WHEN dp.mr_operation_type_id = 3 AND dp.status = 'Out' THEN dp.prod_qty ELSE 0 END) as finishing_qty")
                                        ->selectRaw("GROUP_CONCAT(DISTINCT CASE WHEN dp.mr_operation_type_id = 2 AND dp.status = 'Out' THEN dp.pt_daily_line_target_id END SEPARATOR ', ') as pt_daily_line_target_id")
                                        ->when($request->criteria == 1 && $from_date && $to_date, function ($q) use ($from_date, $to_date) {
                                            $q->whereBetween('dp.prod_date', [$from_date, $to_date])
                                            ->where('dp.mr_operation_type_id', Line::OPR_SEWING)
                                            ->where('dp.status', 'Out');
                                        })
                                        ->groupBy('dp.order_id'),
                                    'prod',
                                    'prod.order_id',
                                    '=',
                                    'o.order_id'
                                )
                                ->leftJoinSub(
                                    DB::table('mbmcomm.export_child_po_info as a')
                                        ->leftJoin('mr_purchase_order as d', 'a.mr_purchase_order_id', '=', 'd.po_id')
                                        ->leftJoin('mbmcomm.export_master as e', 'a.export_master_id', '=', 'e.id')
                                        ->leftJoin('mr_country as c', 'e.country_id', '=', 'c.cnt_id')
                                        ->leftJoin('mr_material_color as clr', 'd.clr_id', '=', 'clr.clr_id')

                                        ->select('a.mr_order_entry_order_id as order_id')
                                        ->selectRaw('MAX(d.po_id) as po_id')
                                        ->selectRaw('MAX(d.po_no) as po_no')
                                        ->selectRaw('SUM(d.po_qty) as po_qty')
                                        ->selectRaw('SUM(a.inv_qty) as ship_qty')
                                        ->selectRaw('SUM(a.value) as ship_value')
                                        ->selectRaw('ROUND(SUM(a.value) / NULLIF(SUM(a.inv_qty), 0), 2) as ship_unit_price')
                                        ->selectRaw('MAX(c.cnt_name) as country')
                                        ->selectRaw('MAX(e.item) as product_category_from_export')
                                        ->selectRaw("GROUP_CONCAT(DISTINCT 
                                            CASE 
                                                WHEN clr.clr_addt_name IS NOT NULL AND clr.clr_addt_name <> '' 
                                                THEN CONCAT(clr.clr_name, ' (', clr.clr_addt_name, ')') 
                                                ELSE clr.clr_name 
                                            END SEPARATOR ', ') as color")
                                        ->selectRaw("REPLACE(FORMAT(SUM(COALESCE(d.po_qty,0) * COALESCE(a.unit_price,0)), 2), ',', '') as po_value")

                                        ->groupBy('a.mr_order_entry_order_id'),
                                    'ship',
                                    'ship.order_id',
                                    '=',
                                    'o.order_id'
                                )

                                ->selectRaw("
                                    ship.po_id,
                                    ship.po_no,
                                    gmt.gmt_name as product_category,
                                    st.stl_no as style,
                                    o.order_id,
                                    o.order_qty,
                                    o.mr_buyer_b_id as buyer_id,
                                    o.unit_id,
                                    o.prod_unit,
                                    o.order_status,
                                    o.os_status,
                                    DATE_FORMAT(STR_TO_DATE(CONCAT(o.order_year, '-', LPAD(o.order_month, 2, '0'), '-01'), '%Y-%m-%d'), '%M') AS month,
                                    o.order_code as mbm_order,
                                    ct.agent_fob,
                                    sc.lc_contract_no,
                                    fl.file_no,
                                    br.br_name,
                                    ship.po_qty as po_qty,
                                    st.unit_wise_stl_smv,
                                    st.unit_wise_production_smv,
                                    ship.po_value,
                                    ship.country,
                                    ship.color,
                                    COALESCE(prod.cutting_qty, 0) as cutting_qty,
                                    COALESCE(prod.sewing_qty, 0) as sewing_qty,
                                    COALESCE(prod.wash_qty, 0) as wash_qty,
                                    COALESCE(prod.finishing_qty, 0) as finishing_qty,
                                    prod.pt_daily_line_target_id,
                                    ship.ship_qty,
                                    ship.ship_value,
                                    ship.ship_unit_price,
                                    CASE 
                                        WHEN o.factory_unit_id = 16 THEN o.unit_id 
                                        WHEN o.factory_unit_id IN (1,2,3) THEN o.factory_unit_id 
                                        ELSE o.prod_unit 
                                    END as _unit_id
                                ")
                                ->when($order_id, function($q) use ($order_id) {
                                    $q->where('o.order_id', $order_id);
                                })
                                ->when($po_id, function($q) use ($po_id) {
                                    $q->where('ship.po_id', $po_id);
                                })
                                ->when($request->criteria == 2 && $from_date && $to_date, function($q) use ($from_date, $to_date) {
                                    $q->whereBetween('o.order_delivery_date', [$from_date, $to_date]);
                                })
                                ->when(count($unit_ids) == 1 && $unit_ids[0] == -1, function ($q) {
                                    $q->whereIn('o.prod_unit', [1, 2, 3]);
                                })
                                ->when(count($unit_ids) > 0 && $unit_ids[0] != -1, function($q) use ($unit_ids){
                                    $q->whereIn('o.prod_unit', $unit_ids);
                                })
                                ->when(count($buyer_ids) > 0, function($q) use ($buyer_ids){
                                    $q->whereIn('o.mr_buyer_b_id', $buyer_ids);
                                })

                                ->groupBy('o.order_id')
                                ->orderByRaw("STR_TO_DATE(CONCAT(o.order_year, '-', LPAD(o.order_month, 2, '0'), '-01'), '%Y-%m-%d') ASC")
                                ->get();
        }else{
            $purchaseOrders = DB::table('mr_order_entry as o')
                ->join('mbmcomm.export_child_po_info as a', 'a.mr_order_entry_order_id', 'o.order_id')
                ->leftJoin('mr_order_bom_other_costing as ct', 'ct.mr_order_entry_order_id', 'o.order_id')
                ->leftJoin('cm_sales_contract as sc', 'sc.id', 'o.sales_contract_id')
                ->leftJoin('cm_file as fl', 'fl.id', 'sc.file_no_id')
                ->leftjoin('mr_brand as br', 'br.br_id', '=', 'o.mr_brand_br_id')
                ->leftjoin('mr_style as st', 'o.mr_style_stl_id', '=', 'st.stl_id')
                ->leftjoin('mr_garment_type as gmt', 'st.gmt_id', '=', 'gmt.gmt_id')
                ->join('mbmcomm.export_master as e', 'a.export_master_id', '=', 'e.id')
                ->selectRaw("gmt.gmt_name as product_category,st.stl_no as style,o.order_id,o.order_qty,o.mr_buyer_b_id as buyer_id,o.unit_id,
                    o.prod_unit, o.order_status, o.os_status, 
                    DATE_FORMAT(STR_TO_DATE(CONCAT(o.order_year, '-', LPAD(o.order_month, 2, '0'), '-01'), '%Y-%m-%d'), '%M') AS month,
                    o.order_id, o.order_code as mbm_order, o.order_qty, ct.agent_fob, sc.lc_contract_no, fl.file_no, br.br_name, st.unit_wise_stl_smv, st.unit_wise_production_smv,
                    '0' as cutting_qty,
                    '0' as sewing_qty,
                    '0' as wash_qty,
                    '0' as finishing_qty,
                    '0' as pt_daily_line_target_id,
                    a.inv_qty as ship_qty,
                    a.value as ship_value,
                    CASE WHEN o.factory_unit_id = 16 THEN o.unit_id WHEN o.factory_unit_id IN (1,2,3) THEN o.factory_unit_id ELSE o.prod_unit END as _unit_id,
                    e.inspection_charge,e.pli_discount,e.spl_discount,e.transport_charge,e.total_discount_amount,e.invoice_value
                ")
                
                ->when($request->criteria == 2 && $from_date && $to_date,function($q) use ($from_date,$to_date){
                    
                    $q->whereRaw('COALESCE(e.ex_factory_date,e.hub_ex_factory_date) BETWEEN ? AND ?',[$from_date,$to_date])->whereNull('a.hub_export_master_id');
                })
                ->when($request->criteria == 3 && $from_date && $to_date,function($q) use ($from_date,$to_date){
                    $q->whereBetween('e.finance_vessel_sail',[$from_date,$to_date]);
                })
                ->when(count($unit_ids) == 1 && $unit_ids[0] == -1, function ($q) {
                    $q->whereIn('o.prod_unit', [1, 2, 3]);
                })
                ->when(count($unit_ids) > 0 && $unit_ids[0] != -1, function($q) use ($unit_ids){
                    $q->whereIn('o.prod_unit',$unit_ids);
                })
                ->when(count($buyer_ids) > 0,function($q) use ($buyer_ids){
                    $q->whereIn('e.buyer_id',$buyer_ids);
                })
                ->when($order_id,function($q) use ($order_id){
                    $q->where('o.order_id',$order_id);
                })
                // ->where('a.mr_purchase_order_id',43495)
                ->orderByRaw("STR_TO_DATE(CONCAT(o.order_year, '-', LPAD(o.order_month, 2, '0'), '-01'), '%Y-%m-%d') ASC")
                // ->groupBy('o.order_id')
                ->get()->map(function($q){
                    if($q->buyer_id == 51)
                    {
                        $q->ship_value = number_format($q->ship_value - ($q->inspection_charge/100 * $q->ship_value),2,'.','');
                    }elseif ($q->buyer_id == 44) {
                        $q->ship_value = number_format($q->ship_value - ((($q->pli_discount ?? 0)+($q->spl_discount ?? 0))/100 * $q->ship_value) + ($q->ship_qty*($q->transport_charge??0)),2,'.','');
                    }elseif ($q->buyer_id == 167) {
                        $q->ship_value = number_format($q->ship_value - ($q->ship_value * (($q->total_discount_amount??0)/$q->invoice_value)),2,'.','');
                    }elseif ($q->buyer_id == 171) {
                        $q->ship_value = number_format($q->ship_value - (($q->ship_value*0.05)+($q->ship_value*0.011)),2,'.','');
                    }
                    return $q;
                })->groupBy('order_id')->map(function($q){
                    $order_info = $q->first();
                    $order_info->ship_qty = $q->sum('ship_qty');
                    $order_info->ship_value = round($q->sum('ship_value'),2);
                    $order_info->ship_unit_price = $order_info->ship_value > 0 && $order_info->ship_qty > 0 ? round($order_info->ship_value/$order_info->ship_qty,2) : 0;
                    return $order_info;
                });
        }
        // dd(collect($purchaseOrders)->sum('ship_qty'), collect($purchaseOrders)->sum('ship_value'));

        $osOrdIds = collect($purchaseOrders)->where('os_status', 1)->pluck('order_id')->unique();
        $gslUnit = [];
        if(count($osOrdIds) > 0) {
            $gslUnit = DB::table('mbm_os.os_orders as oo')
                ->select(
                    'oo.mr_order_id',
                    DB::raw("
                        GROUP_CONCAT(
                            DISTINCT TRIM(ou.shortcode)
                            ORDER BY TRIM(ou.shortcode)
                            SEPARATOR ', '
                        ) as unit
                    ")
                )
                ->leftJoin('mbm_os.os_units as ou', 'oo.os_unit_id', '=', 'ou.id')
                ->whereIn('oo.mr_order_id', $osOrdIds)
                ->groupBy('oo.mr_order_id')
                ->pluck('unit', 'mr_order_id');
        }

        $poIds = $purchaseOrders->pluck('po_id')->unique()->toArray();
        $orderIds = $purchaseOrders->pluck('order_id')->unique()->toArray();
        /*$shippingData = DB::table('mbmcomm.export_child_po_info')
                            ->whereIn('mr_order_entry_order_id',$orderIds)
                            ->selectRaw("mr_order_entry_order_id,SUM(inv_qty) as ship_qty,SUM(value) as ship_value, ROUND(SUM(value)/SUM(inv_qty), 2) as ship_unit_price")
                            ->groupBy('mr_order_entry_order_id')
                            ->get()
                            ->keyBy('mr_order_entry_order_id');*/
        $shippingData = [];

        $orderIds = $purchaseOrders->pluck('order_id')->unique()->all();

        $orderPreCmAndPostCm = DB::table('mr_order_entry as o')
            ->leftJoin('mr_order_bom_other_costing as bom', 'bom.mr_order_entry_order_id', '=', 'o.order_id')
            ->leftJoin('mr_order_operation_n_cost as wash_cost', function ($join) {
                $join->on('wash_cost.mr_order_entry_order_id', '=', 'o.order_id')
                    ->where('wash_cost.mr_operation_opr_id', '=', 9); //Wash Operation
            })
            ->whereIn('o.order_id', $orderIds)
            ->select(
                'o.order_id',
                'o.order_qty',
                'bom.cm',
                'bom.post_cm',
                DB::raw("IFNULL(wash_cost.post_price,0) as wash_unit_price"),
                DB::raw("CAST(ROUND(o.order_qty * IFNULL(bom.cm, 0), 2) AS CHAR) as pre_cost_cm_value"),
                DB::raw("CAST(ROUND(o.order_qty * IFNULL(bom.post_cm, 0), 2) AS CHAR) as post_cost_cm_value"),
                DB::raw("CAST(ROUND(o.order_qty * IFNULL(wash_cost.unit_price, 0), 2) AS CHAR) as pre_wash_value"),
                DB::raw("SUM(bom.post_testing_cost+bom.post_commercial_cost + bom.post_inspection_cost + bom.post_freight_cost + bom.post_courier_cost + bom.post_certificate_cost + bom.post_common_ho_cost) as other_cost"),
            )
            ->groupBy('o.order_id')
            ->get()
            ->keyBy('order_id');

        $withoutWashAndStoneNewOprCost = DB::table("mr_order_operation_n_cost")
            ->select("mr_order_entry_order_id as order_id", DB::raw("SUM(post_price) as price"))
            ->whereIn('mr_order_entry_order_id', $orderIds)
            ->where('opr_type', 2)
            // ->whereNotIn('mr_operation_opr_id', [9, 16, 17])
            ->whereIn('mr_operation_opr_id', [11])
             ->groupBy('mr_order_entry_order_id')
            ->get()
            ->keyBy('order_id');
                                        
        $stoneOprCost = DB::table("mr_order_operation_n_cost")
                ->select("mr_order_entry_order_id as order_id", DB::raw("SUM(post_price) as price"))
                ->whereIn('mr_order_entry_order_id', $orderIds)
                ->where('opr_type', 2)
                ->whereIn('mr_operation_opr_id', [16])
                 ->groupBy('mr_order_entry_order_id')
                ->get()
                ->keyBy('order_id');

        $otherCosts = [];
        $valueAddedCosts = [];
        foreach ($orderIds as $orderId) {
            // $otherCosts[$orderId] = (!empty($orderPreCmAndPostCm[$orderId]) ? $orderPreCmAndPostCm[$orderId]->other_cost : 0);
            $valueAddedCosts[$orderId] = (!empty($withoutWashAndStoneNewOprCost[$orderId]) ? $withoutWashAndStoneNewOprCost[$orderId]->price : 0);
        }

        $orderBomCostingBooking = DB::table('mr_order_entry as o')
            ->join('mr_order_bom_costing_booking as bom','bom.order_id','o.order_id')
            ->leftJoin('mr_cat_item as i', 'bom.mr_cat_item_id', 'i.id')
            ->whereIn('o.order_id', $orderIds)
            ->selectRaw("o.order_id,o.order_qty,bom.id as bom_id,bom.post_price,bom.mr_material_category_mcat_id as cat_id,COALESCE(i.ref_item,'others') as ref_item")
            ->get();
                                        
        $bomIds = $orderBomCostingBooking->pluck('cat_id','bom_id')->toArray();

        $fabBomIds = $orderBomCostingBooking->where('cat_id', 1)->pluck('bom_id');
        $accBomIds = $orderBomCostingBooking->where('cat_id', '!=', 1)->pluck('bom_id');

        $postCostWithoutBooking = DB::table("mr_order_bom_costing_booking as bom")
            ->whereIn('bom.order_id', $orderIds)
            // ->where("bom.booking_status", 0)
            ->select(
                'bom.order_id',
                // DB::raw("CASE WHEN bom.mr_material_category_mcat_id = 1 THEN SUM(bom.post_value) ELSE 0 END as fabric"),
                // DB::raw("CASE WHEN bom.mr_material_category_mcat_id <> 1 THEN SUM(bom.post_value) ELSE 0 END as accessories")
                DB::raw("SUM(CASE WHEN bom.mr_material_category_mcat_id = 1 THEN bom.post_value ELSE 0 END) as fabric"),
                DB::raw("SUM(CASE WHEN bom.mr_material_category_mcat_id <> 1 THEN bom.post_value ELSE 0 END) as accessories"),
                DB::raw("SUM(CASE WHEN bom.mr_material_category_mcat_id = 1 THEN bom.post_price ELSE 0 END) as fabric_unit"),
                DB::raw("SUM(CASE WHEN bom.mr_material_category_mcat_id <> 1 THEN bom.post_price ELSE 0 END) as accessories_unit")
            )
            ->groupBy('bom.order_id')
            ->get()->keyBy('order_id');
        // dd($postCostWithoutBooking);
        // dd($orderBomCostingBooking->groupBy('order_id'));

        $OrderWisePreCostingFabricAccessoriesUnitPrice = $orderBomCostingBooking->groupBy('order_id')->map(function($q){
            $order_qty = $q->first()->order_qty;

            // dd($q->where("cat_id",1)->sum('precost_value'), $q->where("cat_id",'<>',1)->sum('precost_value'));
            return [
                'fabric' => $order_qty > 0 ? $q->whereIn("ref_item",['fabric','pocketing','interlining'])->sum('post_price') : 0,
                'accessories' => $order_qty > 0 ? $q->whereNotIn("ref_item",['fabric','pocketing','interlining'])->sum('post_price') : 0
            ];
        })->toArray();
// dd( $OrderWisePreCostingFabricAccessoriesUnitPrice);
        $fabPiBookingDetails = DB::table('cm_pi_details as cpd')
            ->join('cm_pi_master as cpm','cpd.pi_id','cpm.id')
            ->join('mr_order_entry as o','cpd.order_id','o.order_id')
            ->join('mr_order_bom_costing_booking as bom','cpd.mr_order_bom_costing_booking_id','bom.id')
            ->whereIn('cpd.mr_order_bom_costing_booking_id', $fabBomIds)
            ->where('cpm.cancel_status','<>',1)
            ->selectRaw("cpm.id as pi_id,cpm.ref_pi_id,o.order_id,o.order_qty,bom.id as bom_id,cpd.mr_cat_item_mcat_id as cat_id,cpd.pi_value")
            ->get();

        $fabRefPiId = $fabPiBookingDetails->pluck('ref_pi_id')->filter()->unique()->values()->all();

        $OrderWisePostCostingFabricUnitPrice = $fabPiBookingDetails->whereNotIn('pi_id', $fabRefPiId)->groupBy('order_id')->map(function($q){
            $order_qty = $q->first()->order_qty;

            return [
                'value' => $order_qty > 0 ? $q->sum('pi_value') : null,
                'unit_by_order' => $order_qty > 0 ? $q->sum('pi_value')/$order_qty : null
            ];
        });

        $accPiBookingDetails = DB::table('cm_pi_details as cpd')
            ->join('cm_pi_master as cpm','cpd.pi_id','cpm.id')
            ->join('mr_order_entry as o','cpd.order_id','o.order_id')
            ->join('mr_order_bom_costing_booking as bom','cpd.mr_order_bom_costing_booking_id','bom.id')
            ->whereIn('cpd.mr_order_bom_costing_booking_id', $accBomIds)
            ->where('cpm.cancel_status','<>',1)
            ->selectRaw("cpm.id as pi_id,cpm.ref_pi_id,o.order_id,o.order_qty,bom.id as bom_id,cpd.mr_cat_item_mcat_id as cat_id,cpd.pi_value")
            ->get();

        $fabRefPiId = $accPiBookingDetails->pluck('ref_pi_id')->filter()->unique()->values()->all();

        $OrderWisePostCostingAccessoriesUnitPrice = $accPiBookingDetails->whereNotIn('pi_id', $fabRefPiId)->groupBy('order_id')->map(function($q){
            $order_qty = $q->first()->order_qty;
            // dd($q->where("cat_id",1)->sum('pi_value')/$order_qty, $q->where("cat_id",'<>',1)->sum('pi_value')/$order_qty);
            return [
                'value' => $order_qty > 0 ? $q->sum('pi_value') : null,
                'unit_by_order' => $order_qty > 0 ? $q->sum('pi_value')/$order_qty : null
            ];
        });

        // Sailing FOB calculation
        // DB::table("mbmcomm.export_child_po_info as ex")
        //     ->select(
        //         DB::raw('SUM(po.selling_fob * ex.inv_qty) / SUM(ex.inv_qty) AS weighted_fob'),
        //         'ex.mr_order_entry_order_id AS order_id',
        //     )
        //     ->leftJoin("mr_purchase_order as po", "po.po_id", "ex.mr_purchase_order_id")
        //     ->where('ex.export_master_id', '<>', NULL)
        //     ->whereIn('ex.mr_order_entry_order_id', $orderIds)
        //     ->groupBy('ex.mr_order_entry_order_id')
        //     ->get();

        $pt_sewing_line_target_ids =  collect($purchaseOrders)
            ->flatMap(function ($item) {
                return explode(',', $item->pt_daily_line_target_id);
            })
            ->map(function ($pt_daily_line_target_id) {
                return trim($pt_daily_line_target_id); // remove spaces if any
            })
            ->unique()->values()->all();

        $productionSewingLineWiseManHour = DB::table('pt_sewing_daily_line_targets as t')
            ->join('daily_productions as dp','dp.pt_daily_line_target_id','t.id')
            ->selectRaw("t.id,SUM(dp.prod_qty) as sewing_qty,t.total_man_hrs")
            ->whereIn('t.id',$pt_sewing_line_target_ids)
            ->where([['dp.mr_operation_type_id',2],['dp.status','Out']])
            ->groupBy('dp.pt_daily_line_target_id')
            ->get();

       /*$GSLOrders = DB::table('mbm_os.os_orders')
                        ->whereIn('mr_order_id', $orderIds)
                        ->distinct()
                        ->pluck('mr_order_id')
                        ->toArray();*/
        $GSLOrders = [];


        $units = [1=>'MBM',2=>'CEIL',3=>'AQL', 16=>'GSL'];
        $buyers = DB::table('mr_buyer')->pluck('b_name','b_id')->toArray();
        $report_data = collect($purchaseOrders)->map(function($q) use ($units,$buyers,$orderPreCmAndPostCm,$OrderWisePreCostingFabricAccessoriesUnitPrice,
            $OrderWisePostCostingFabricUnitPrice, $OrderWisePostCostingAccessoriesUnitPrice, $shippingData,$productionSewingLineWiseManHour,$GSLOrders,$otherCosts, $valueAddedCosts, $stoneOprCost, $postCostWithoutBooking, $request, $gslUnit){

            $q->order_value = $q->order_qty * $q->agent_fob;
            $q->prod_value = $q->sewing_qty * $q->agent_fob;

            $order_id  = $q->order_id;

            $pt_sewing_line_target_ids = array_map('trim', explode(',', $q->pt_daily_line_target_id));
            $sewing_line_total_man_hours = count($pt_sewing_line_target_ids) > 0 ? $productionSewingLineWiseManHour->whereIn('id',$pt_sewing_line_target_ids)->sum('total_man_hrs') : 0;
            $sewing_line_total_prod_qty = count($pt_sewing_line_target_ids) > 0 ? $productionSewingLineWiseManHour->whereIn('id',$pt_sewing_line_target_ids)->sum('sewing_qty') : 0;

            $unit_wise_stl_smv = $q->unit_wise_stl_smv ? json_decode($q->unit_wise_stl_smv) : json_decode(json_encode(['mbm' => 0,'ceil' => 0,'aql' => 0]));
            $prod_unit_stl_smv = 0;

            if($q->prod_unit == 1) {
                $prod_unit_stl_smv = $unit_wise_stl_smv->mbm;
            } elseif ($q->prod_unit == 2) {
                $prod_unit_stl_smv = $unit_wise_stl_smv->ceil;
            } elseif($q->prod_unit == 3) {
                $prod_unit_stl_smv = $unit_wise_stl_smv->aql;
            }

            $q->stl_smv = $prod_unit_stl_smv;

            $unit_wise_production_smv = $q->unit_wise_production_smv ? json_decode($q->unit_wise_production_smv) : json_decode(json_encode(['mbm' => 0,'ceil' => 0,'aql' => 0]));
            $prod_unit_smv = 0;
            if($q->prod_unit == 1) {
                $prod_unit_smv = $unit_wise_production_smv->mbm;
            } elseif ($q->prod_unit == 2) {
                $prod_unit_smv = $unit_wise_production_smv->ceil;
            } elseif($q->prod_unit == 3) {
                $prod_unit_smv = $unit_wise_production_smv->aql;
            }

            $q->prod_smv = $prod_unit_smv;

            // dd($q);

            $q->sewing_per_unit_price = $sewing_line_total_prod_qty > 0 && $sewing_line_total_man_hours > 0 ? number_format($sewing_line_total_prod_qty/$sewing_line_total_man_hours,2,'.','') : 0;

            /*$q->ship_qty = !empty($shippingData[$order_id]) && !empty($shippingData[$order_id]->ship_qty) ? $shippingData[$order_id]->ship_qty : 0;
            $q->ship_value = !empty($shippingData[$order_id]) && !empty($shippingData[$order_id]->ship_value) ? number_format(($shippingData[$order_id]->ship_value ?? 0),2,'.','') : 0;
            $q->ship_unit_price = !empty($shippingData[$order_id]) && !empty($shippingData[$order_id]->ship_unit_price) ? $shippingData[$order_id]->ship_unit_price : 0;*/
            $q->unit = $units[$q->unit_id] ?? null;
            $q->area = $units[$q->prod_unit] ?? null;
            $q->buyer = $buyers[$q->buyer_id] ?? null;
            $q->total_pre_cost_cm = number_format(($orderPreCmAndPostCm[$order_id]->cm ?? 0) * $q->ship_qty,2,'.','');

            $q->pre_cm = !empty($orderPreCmAndPostCm[$order_id]) && !empty($orderPreCmAndPostCm[$order_id]->cm) ? $orderPreCmAndPostCm[$order_id]->cm : 0;
            $q->post_cm = !empty($orderPreCmAndPostCm[$order_id]) && !empty($orderPreCmAndPostCm[$order_id]->post_cm) ? $orderPreCmAndPostCm[$order_id]->post_cm : 0;

            $q->pre_cm_order = $q->pre_cm * $q->order_qty;
            $q->pre_cm_ship = $q->pre_cm * $q->ship_qty;
            $q->pre_cm_production = $q->pre_cm * $q->sewing_qty;

            $q->pre_wash_cost = number_format(($orderPreCmAndPostCm[$order_id]->wash_unit_price ?? 0) * $q->ship_qty,2,'.','');
            $q->total_post_cost_cm = 0;

            $q->post_fabric_unit_cost = ($OrderWisePreCostingFabricAccessoriesUnitPrice[$order_id]['fabric'] ?? 0);
            $q->post_fabric_cost = number_format(($OrderWisePreCostingFabricAccessoriesUnitPrice[$order_id]['fabric'] ?? 0) * $q->ship_qty,2,'.','');
            $q->post_accessories_unit_cost = ($OrderWisePreCostingFabricAccessoriesUnitPrice[$order_id]['accessories'] ?? 0);
            $q->post_accessories_cost = number_format(($OrderWisePreCostingFabricAccessoriesUnitPrice[$order_id]['accessories'] ?? 0) * $q->ship_qty,2,'.','');
            // $q->pre_fabric_unit_cost = ($OrderWisePreCostingFabricAccessoriesUnitPrice[$order_id]['fabric'] ?? 0);
            // $q->pre_fabric_cost = number_format(($OrderWisePreCostingFabricAccessoriesUnitPrice[$order_id]['fabric'] ?? 0) * $q->ship_qty,2,'.','');
            // $q->pre_accessories_unit_cost = ($OrderWisePreCostingFabricAccessoriesUnitPrice[$order_id]['accessories'] ?? 0);
            // $q->pre_accessories_cost = number_format(($OrderWisePreCostingFabricAccessoriesUnitPrice[$order_id]['accessories'] ?? 0) * $q->ship_qty,2,'.','');

            // $q->post_fabric_unit_cost = !empty($OrderWisePostCostingFabricUnitPrice[$order_id]['value']) && $q->order_qty > 0 ? $OrderWisePostCostingFabricUnitPrice[$order_id]['value'] / $q->order_qty : 0;
            // $q->post_fabric_cost = !empty($OrderWisePostCostingFabricUnitPrice[$order_id]) && !empty($OrderWisePostCostingFabricUnitPrice[$order_id]['value']) ? $OrderWisePostCostingFabricUnitPrice[$order_id]['value'] : 0;
            // if (!empty($postCostWithoutBooking[$order_id])) {
            //     $q->post_fabric_cost = $postCostWithoutBooking[$order_id]->fabric;
            // }
            // $q->post_accessories_unit_cost = !empty($OrderWisePostCostingAccessoriesUnitPrice[$order_id]['value']) && $q->order_qty > 0 ? $OrderWisePostCostingAccessoriesUnitPrice[$order_id]['value'] / $q->order_qty : 0;
            // $q->post_accessories_cost = !empty($OrderWisePostCostingAccessoriesUnitPrice[$order_id]) && !empty($OrderWisePostCostingAccessoriesUnitPrice[$order_id]['value']) ? $OrderWisePostCostingAccessoriesUnitPrice[$order_id]['value'] : 0; 
            // if (!empty($postCostWithoutBooking[$order_id])) {
            //     $q->post_accessories_cost = $postCostWithoutBooking[$order_id]->accessories;
            // }
            // if ship qty 90% <
            // if($q->ship_qty > 0) {
            //     $shipPercent = round(($q->ship_qty / $q->order_qty) * 100, 2);
            //     if($shipPercent < 90) {
            //         if (!empty($postCostWithoutBooking[$order_id])) {
            //             $q->post_fabric_cost = round(($postCostWithoutBooking[$order_id]->fabric_unit??0) * $q->ship_qty, 2);
            //             $q->post_accessories_cost = round(($postCostWithoutBooking[$order_id]->accessories_unit??0) * $q->ship_qty, 2);
            //         }
            //     }
            // }

            $q->value_added_cost = !empty($valueAddedCosts[$order_id]) ? $valueAddedCosts[$order_id] : 0;
            $q->value_added_cost_ship = $q->value_added_cost * $q->ship_qty;
            $q->other_cost = !empty($otherCosts[$order_id]) ? $otherCosts[$order_id] : 0;
            $q->other_cost_ship = $q->other_cost * $q->ship_qty;
            $q->post_wash_cost = 0;
            $q->stone_cost = !empty($stoneOprCost[$order_id]) ? $stoneOprCost[$order_id]->price : 0;
            $q->stone_cost_ship = round($q->stone_cost * $q->ship_qty,2);
           
            $q->total_materials_cost = number_format(($q->post_fabric_cost + $q->post_accessories_cost + $q->value_added_cost_ship + $q->other_cost_ship + $q->pre_wash_cost + $q->stone_cost_ship),2,'.','');

            $q->material_cost_per_unit_order = $q->order_qty > 0 ? $q->total_materials_cost / $q->order_qty : 0;
            // if (request()->criteria != 1)
            $q->material_cost_per_unit_ship = $request->criteria != 1 && $q->ship_qty > 0 ? round($q->total_materials_cost / $q->ship_qty,2) : 0;
        
            $q->material_cost_per_unit_production = $request->criteria == 1 && $q->sewing_qty > 0 ? $q->total_materials_cost / $q->sewing_qty : 0;

            if (in_array($request->criteria, [2, 3]) && $q->order_status == 'Active') {
                $q->post_fabric_cost = 0;
                $q->post_accessories_cost = 0;
                $q->value_added_cost_ship = 0;
                $q->other_cost_ship = 0;
                $q->pre_wash_cost = 0;
                $q->stone_cost_ship = 0;
                $q->total_materials_cost = 0;
                $q->material_cost_per_unit_order = 0;
                $q->material_cost_per_unit_ship = 0;
            }

            $q->total_actual_post_cm = number_format($q->ship_value - $q->total_materials_cost,2,'.','');
            $q->cm_per_unit = $q->ship_qty ? number_format($q->total_actual_post_cm/$q->ship_qty,2,'.','') : 0;
            $q->production_cost = 0;
            $q->profit_loss = number_format($q->total_actual_post_cm - $q->production_cost,2,'.','');
            $q->cpm_dl = 0;
            $q->man_hour = round($q->sewing_per_unit_price * $q->sewing_qty);
            $q->total_dl = number_format($q->man_hour * 60 * $q->cpm_dl,2,'.','');
            $q->cpm_oh = 0;
            $q->total_oh = number_format($q->man_hour * 60 * $q->cpm_oh,2,'.','');
            $q->cpm = number_format($q->cpm_dl + $q->cpm_oh,2,'.','');
            $q->total_production_cost = number_format($q->total_dl + $q->total_oh,2,'.','');
            $q->cut_to_ship_ratio = ($q->cutting_qty > 0 ? number_format(($q->ship_qty/$q->cutting_qty)*100,2,'.','') : 0).'%';
            $q->shipped_sah_actual = round(($prod_unit_smv*$q->ship_qty)/60);
            $q->efficiency = ($q->man_hour > 0 ? number_format(($q->shipped_sah_actual/$q->man_hour)*100,2,'.','') : 0).'%';
            $q->pre_cost_epm = $q->shipped_sah_actual > 0 ? number_format($q->total_pre_cost_cm/($q->shipped_sah_actual*60),3,'.','') : 0;
            $q->post_cost_epm = $q->shipped_sah_actual > 0 ? number_format($q->total_actual_post_cm/($q->shipped_sah_actual*60),3,'.','') : 0;
            $q->epm_range = null;
            $q->pre_costing_cm_per_pcs = $q->ship_qty > 0 ? number_format($q->total_pre_cost_cm/$q->ship_qty,2,'.','') : 0;
            $q->gsl_cm_unit_bdt = null;
            $q->conversion_rate = null;
            $q->gsl_cm_unit_usd = $q->gsl_cm_unit_bdt > 0 && $q->conversion_rate > 0 ? number_format($q->gsl_cm_unit_bdt/$q->conversion_rate,2,'.','') : 0;
            $q->diff = $q->pre_costing_cm_per_pcs - ($q->gsl_cm_unit_usd ?? 0);
            $q->total_gsl_cm = number_format($q->ship_qty * $q->gsl_cm_unit_usd,2,'.','');
            $q->cost_percentage =  $q->total_gsl_cm > 0 && $q->total_actual_post_cm > 0 ? number_format(($q->total_gsl_cm/$q->total_actual_post_cm)*100,2,'.','') : 0;
            $q->gsl_savings_value = null;
            $q->commercial_cost = null;
            $q->production_cost_repeat = $q->total_gsl_cm + ($q->commercial_cost??0);
            $q->profit_loss_repeat = null;
            $q->profit_percent_fob = $q->profit_loss_repeat > 0 && $q->ship_value > 0 ? number_format(($q->profit_loss_repeat / $q->ship_value)*100,2,'.','') : 0;
            $q->wash_profit_percent = null;
            $q->wash_profit_est =number_format(($q->post_wash_cost??0) * (($q->wash_profit_percent??0)/100),2,'.','');
            $q->strass_revenue_unit = null;
            $q->strass_revenue_total = number_format($q->ship_qty * ($q->strass_revenue_unit??0),2,'.','');
            $q->materials_cost_repeat = null;
            $q->total_materials_cost_repeat = number_format($q->ship_qty * ($q->materials_cost_repeat??0),2,'.','');
            $q->total_strass_cm = $q->strass_revenue_total - $q->total_materials_cost_repeat;
            $q->operating_cost = null;
            $q->total_operating_cost = number_format($q->ship_qty * ($q->operating_cost??0),2,'.','');;
            $q->profit_from_strass = number_format($q->total_strass_cm - $q->total_operating_cost,2,'.','');
            $q->profit_percent = $q->profit_from_strass > 0 && $q->strass_revenue_total > 0 ? number_format(($q->profit_from_strass/ $q->strass_revenue_total)*100,2,'.','') : 0;
            $q->total_profit_strass_wash = $q->wash_profit_est+$q->profit_from_strass;
            $q->actual_profit = $q->profit_loss+$q->total_profit_strass_wash;
            $q->actual_profit_percent_fob = $q->actual_profit > 0 && $q->ship_value > 0 ? number_format(($q->actual_profit/$q->ship_value)*100,2,'.','') : 0;
            $q->remarks = null;
            // $q->factory = in_array($order_id,$GSLOrders) ? 'GSL' : 'In-House';
            if ($q->_unit_id == 1) {
                $q->factory = 'MBM';
            }
            if ($q->_unit_id == 2) {
                $q->factory = 'CEIL';
            }
            if ($q->_unit_id == 3) {
                $q->factory = 'AQL';
            }
            if($q->prod_unit == '16' && $q->os_status > 0) {
                $osUnit = $gslUnit[$q->order_id]??null;
                if(in_array($osUnit, ['MBM', 'CEIL', 'AQL'])) {
                    $q->factory = $osUnit;
                }else{
                    $q->factory = $units[$q->unit_id]??null;
                }
            } elseif($q->prod_unit == '16') {
                $q->factory = '';
            }
            // dd($q);
            $q->order_cm_per_unit = $q->post_cm;
            $q->total_order_cm = $q->order_cm_per_unit * $q->order_qty;
            // $q->ship_cm_per_unit = $q->post_cm;
            $q->ship_cm_per_unit = round($q->ship_unit_price - $q->material_cost_per_unit_ship,2);
            $q->total_ship_cm = $q->ship_cm_per_unit*$q->ship_qty;
            // $q->total_order_cm = $q->order_value - $q->total_materials_cost;
            // $q->order_cm_per_unit = $q->order_qty > 0 ? $q->total_order_cm / $q->order_qty : 0;

            /*$q->total_ship_cm = $q->ship_value - $q->total_materials_cost;
            $q->ship_cm_per_unit = $request->criteria != 1 && $q->ship_qty > 0 ? $q->total_ship_cm / $q->ship_qty : 0;*/

            $q->total_production_cm = $q->prod_value - $q->total_materials_cost;
            $q->production_cm_per_unit = $request->criteria == 1 && $q->sewing_qty > 0 ? $q->total_production_cm / $q->sewing_qty : 0;

            // dd($q->total_production_cm, $q->production_cm_per_unit, $request->criteria,  $q->sewing_qty);

            return $q;
        })->values()->toArray();
        $data['value']          = $report_data;

        $report_data = collect($report_data);
        $po_qty = $report_data->sum('po_qty');
        $po_value = number_format($report_data->sum('po_value'),2,'.','');
        $order_qty = number_format($report_data->sum('order_qty'), 0, '.', ',');
        $order_value = number_format($report_data->sum('order_value'), 2, '.', ',');
        $ship_qty = number_format($report_data->sum('ship_qty'),0,'.','');
        $prod_qty = number_format($report_data->sum('sewing_qty'),0,'.','');
        $ship_value = number_format($report_data->sum('ship_value'),2,'.','');
        $prod_value = number_format($report_data->sum('prod_value'),2,'.','');
        $total_pre_cost_cm = number_format($report_data->sum('total_pre_cost_cm'), 2, '.', ',');
        $pre_cm = number_format($report_data->sum('pre_cm'),2,'.','');
        $pre_cm_order = number_format($report_data->sum('pre_cm_order'), 2, '.', ',');
        $pre_cm_ship = number_format($report_data->sum('pre_cm_ship'), 2, '.', ',');
        $pre_cm_production = number_format($report_data->sum('pre_cm_production'), 2, '.', ',');
        $pre_wash_cost = number_format($report_data->sum('pre_wash_cost'),2,'.','');
        $total_post_cost_cm = number_format($report_data->sum('total_post_cost_cm'),2,'.','');
        $pre_fabric_unit_cost = number_format($report_data->sum('pre_fabric_unit_cost'),2,'.','');
        $pre_fabric_cost = number_format($report_data->sum('pre_fabric_cost'),2,'.','');
        $pre_accessories_cost = number_format($report_data->sum('pre_accessories_cost'),2,'.','');
        $pre_accessories_unit_cost = number_format($report_data->sum('pre_accessories_unit_cost'),2,'.','');
        $post_fabric_cost = number_format($report_data->sum('post_fabric_cost'),2,'.','');
        $post_fabric_unit_cost = number_format($report_data->sum('post_fabric_unit_cost'),2,'.','');
        $post_accessories_cost = number_format($report_data->sum('post_accessories_cost'),2,'.','');
        $post_accessories_unit_cost = number_format($report_data->sum('post_accessories_unit_cost'),2,'.','');
        $value_added_cost =number_format($report_data->sum('value_added_cost'),2,'.','');
        $value_added_cost_ship =number_format($report_data->sum('value_added_cost_ship'),2,'.','');
        $other_cost =number_format($report_data->sum('other_cost'),2,'.','');
        $other_cost_ship =number_format($report_data->sum('other_cost_ship'),2,'.','');
        $post_wash_cost = number_format($report_data->sum('post_wash_cost'),2,'.','');
        $stone_cost = number_format($report_data->sum('stone_cost'), 2, '.', ',');
        $stone_cost_ship = number_format($report_data->sum('stone_cost_ship'), 2, '.', ',');
        $total_materials_cost = number_format($post_fabric_cost + $post_accessories_cost + $value_added_cost + $post_wash_cost,2,'.','');
        $material_cost_per_unit_order = number_format($report_data->sum('material_cost_per_unit_order'), 2, '.', ',');
        $material_cost_per_unit_ship = number_format($report_data->sum('material_cost_per_unit_ship'), 2, '.', ',');
        $material_cost_per_unit_production = number_format($report_data->sum('material_cost_per_unit_production'), 2, '.', ',');
        $total_actual_post_cm = number_format($ship_value - $total_materials_cost,2,'.','');
        $cm_per_unit = $ship_qty && $ship_qty > 0 ? number_format($total_actual_post_cm/$ship_qty,2,'.','') : 0;
        $production_cost = number_format($report_data->sum('production_cost'),2,'.','');
        $profit_loss = number_format($total_actual_post_cm - $production_cost,2,'.','');
        $total_dl = number_format($report_data->sum('total_dl'),2,'.','');
        $man_hour = number_format($report_data->sum('man_hour'),2,'.','');
        $cpm_dl = $total_dl > 0 && $man_hour > 0 ? number_format($total_dl/($man_hour*60),2,'.','') : 0;
        $total_oh = number_format($report_data->sum('total_oh'),2,'.','');
        $cpm_oh = $total_oh > 0 && $man_hour > 0 ? number_format($total_oh/($man_hour*60),2,'.','') : 0;
        $total_production_cost = number_format($report_data->sum('total_production_cost'),2,'.','');
        $cpm = $total_production_cost > 0 && $man_hour > 0 ? number_format($total_production_cost/($man_hour*60),2,'.','') : 0;
        $cutting_qty = number_format($report_data->sum('cutting_qty'),2,'.','');
        $sewing_qty = number_format($report_data->sum('sewing_qty'),2,'.','');
        $wash_qty = number_format($report_data->sum('wash_qty'),2,'.','');
        $finishing_qty = number_format($report_data->sum('finishing_qty'),2,'.','');
        $cut_to_ship_ratio = ($cutting_qty > 0 ? number_format(($ship_qty/$cutting_qty)*100,2,'.','') : 0).'%';
        $shipped_sah_actual = number_format($report_data->sum('shipped_sah_actual'),2,'.','');
        $efficiency = null;
        $pre_cost_epm = null;
        $post_cost_epm = null;
        $epm_range = null;
        $pre_costing_cm_per_pcs = null;
        $gsl_cm_unit_bdt = null;
        $conversion_rate = null;
        $gsl_cm_unit_usd = null;
        $diff = null;
        $total_gsl_cm = number_format($report_data->sum('total_gsl_cm'),2,'.','');
        $cost_percentage =  null;
        $gsl_savings_value = number_format($report_data->sum('gsl_savings_value'),2,'.','');
        $commercial_cost = null;
        $production_cost_repeat = number_format($report_data->sum('production_cost_repeat'),2,'.','');
        $profit_loss_repeat = number_format($report_data->sum('profit_loss_repeat'),2,'.','');
        $profit_percent_fob = null;
        $wash_profit_percent = null;
        $wash_profit_est = number_format($report_data->sum('wash_profit_est'),2,'.','');
        $strass_revenue_unit = null;
        $strass_revenue_total = number_format($report_data->sum('strass_revenue_total'),2,'.','');
        $materials_cost_repeat = null;
        $total_materials_cost_repeat = number_format($report_data->sum('total_materials_cost_repeat'),2,'.','');
        $total_strass_cm = number_format($report_data->sum('total_strass_cm'),2,'.','');
        $operating_cost = null;
        $total_operating_cost =number_format($report_data->sum('total_operating_cost'),2,'.','');
        $profit_from_strass = number_format($report_data->sum('profit_from_strass'),2,'.','');
        $profit_percent = null;
        $total_profit_strass_wash = number_format($report_data->sum('total_profit_strass_wash'),2,'.','');
        $actual_profit = number_format($report_data->sum('actual_profit'),2,'.','');
        $actual_profit_percent_fob = null;

        $total_order_cm = number_format($report_data->sum('total_order_cm'), 2, '.', ',');
        $order_cm_per_unit = number_format($report_data->sum('order_cm_per_unit'), 2, '.', ',');
        $total_ship_cm = number_format($report_data->sum('total_ship_cm'), 2, '.', ',');
        $total_production_cm = number_format($report_data->sum('total_production_cm'), 2, '.', ',');
        $ship_cm_per_unit = number_format($report_data->sum('ship_cm_per_unit'), 2, '.', ',');
        $production_cm_per_unit = number_format($report_data->sum('production_cm_per_unit'), 2, '.', ',');

        $data['total'] = compact(
            'order_qty', 'order_value', 'pre_cm', 'pre_cm_order', 'pre_cm_ship','pre_cm_production',
            'po_qty', 'po_value', 'ship_qty', 'prod_qty', 'ship_value', 'prod_value', 'material_cost_per_unit_order', 
            'material_cost_per_unit_ship','material_cost_per_unit_production',
            'total_pre_cost_cm', 'pre_wash_cost', 'total_post_cost_cm',
            'pre_fabric_unit_cost', 'pre_accessories_unit_cost',
            'pre_fabric_cost', 'pre_accessories_cost', 'post_fabric_cost', 'post_fabric_unit_cost',
            'post_accessories_cost', 'post_accessories_unit_cost', 'value_added_cost', 'value_added_cost_ship', 'post_wash_cost',
            'stone_cost', 'stone_cost_ship',
            'total_materials_cost', 'total_actual_post_cm', 'cm_per_unit',
            'production_cost', 'profit_loss', 'total_dl', 'man_hour',
            'cpm_dl', 'total_oh', 'cpm_oh', 'total_production_cost',
            'cpm', 'cutting_qty', 'sewing_qty', 'wash_qty', 'finishing_qty',
            'cut_to_ship_ratio', 'shipped_sah_actual', 'efficiency',
            'pre_cost_epm', 'post_cost_epm', 'epm_range',
            'pre_costing_cm_per_pcs', 'gsl_cm_unit_bdt', 'conversion_rate',
            'gsl_cm_unit_usd', 'diff', 'total_gsl_cm', 'cost_percentage',
            'gsl_savings_value', 'commercial_cost', 'production_cost_repeat',
            'profit_loss_repeat', 'profit_percent_fob', 'wash_profit_percent',
            'wash_profit_est', 'strass_revenue_unit', 'strass_revenue_total',
            'materials_cost_repeat', 'total_materials_cost_repeat',
            'total_strass_cm', 'operating_cost', 'total_operating_cost',
            'profit_from_strass', 'profit_percent', 'total_profit_strass_wash',
            'actual_profit', 'actual_profit_percent_fob', 'total_order_cm', 'order_cm_per_unit', 
            'total_ship_cm', 'ship_cm_per_unit', 'total_production_cm', 'production_cm_per_unit'
        );

        $data['generated_at']   = date('d F, Y h:i: A');
        $data['generated_by']   = auth()->user()->name;
        $data['from_date']      = $from_date ? date('d-M-Y',strtotime($from_date)) : null;
        $data['to_date']        = $to_date ? date('d-M-Y',strtotime($to_date)) : null;

        return response()->json($data);
    }

    // public function reportDataNewCopy(Request $request)
    // {
    //     list($from_date, $to_date, $unit_ids, $buyer_ids, $order_id, $po_id) = [
    //         $request->from_date,
    //         $request->to_date,
    //         $request->unit_ids ?? [],
    //         $request->buyer_ids ?? [],
    //         $request->order_id,
    //         $request->po_id
    //     ];

    //     DB::enableQueryLog();
    //     // $purchaseOrders = DB::table('mbmcomm.export_child_po_info as a')
    //     $purchaseOrders = DB::table('daily_productions as dp')
    //                             ->leftJoin('mr_order_entry as o', 'dp.order_id', '=', 'o.order_id')
    //                             ->leftJoin('mbmcomm.export_child_po_info as a', 'a.mr_order_entry_order_id', 'o.order_id')
    //                             ->leftJoin('mr_order_bom_other_costing as ct', 'ct.mr_order_entry_order_id', 'o.order_id')
    //                             ->leftJoin('cm_sales_contract as sc', 'sc.id', 'o.sales_contract_id')
    //                             ->leftJoin('cm_file as fl', 'fl.id', 'sc.file_no_id')
    //                             // join cm_sales_contract with sales_contract_id
    //                             ->leftjoin('mr_brand as br', 'br.br_id', '=', 'o.mr_brand_br_id')
    //                             ->leftjoin('mr_style as st', 'o.mr_style_stl_id', '=', 'st.stl_id')
    //                             ->leftjoin('mr_purchase_order as d', 'a.mr_purchase_order_id', '=', 'd.po_id')
    //                             ->leftJoin('mbmcomm.export_master as e', 'a.export_master_id', '=', 'e.id')
    //                             ->leftJoin('cm_file as f', 'e.file_id', '=', 'f.id')
    //                             ->leftJoin('mr_country as c', 'e.country_id', '=', 'c.cnt_id')
    //                             ->leftJoin('mr_material_color as clr', 'd.clr_id', '=', 'clr.clr_id')
    //                             // ->leftJoin('daily_productions as dp','d.po_id','dp.po_id')
    //                             ->selectRaw("d.po_id,d.po_no,COALESCE(e.item, st.stl_description) as product_category,st.stl_no as style,o.order_id,o.order_qty,o.mr_buyer_b_id as buyer_id,o.unit_id,
    //                                 o.prod_unit, o.order_status, o.os_status, 
    //                                 DATE_FORMAT(STR_TO_DATE(CONCAT(o.order_year, '-', LPAD(o.order_month, 2, '0'), '-01'), '%Y-%m-%d'), '%M') AS month,
    //                                 o.order_id, o.order_code as mbm_order, o.order_qty, ct.agent_fob, sc.lc_contract_no, fl.file_no, br.br_name, d.po_qty, st.unit_wise_stl_smv, st.unit_wise_production_smv,
    //                                 REPLACE(FORMAT((d.po_qty * a.unit_price),2),',','') as po_value,c.cnt_name as country,
    //                                 (CASE WHEN clr.clr_addt_name THEN CONCAT(clr.clr_name,' (',clr.clr_addt_name,')') ELSE clr.clr_name END) as color,
    //                                 SUM(CASE WHEN dp.mr_operation_type_id = 1 AND dp.status = 'Out' THEN dp.prod_qty ELSE 0 END) as cutting_qty,
    //                                 SUM(CASE WHEN dp.mr_operation_type_id = 2 AND dp.status = 'Out' THEN dp.prod_qty ELSE 0 END) as sewing_qty,
    //                                 SUM(CASE WHEN dp.mr_operation_type_id = 9 AND dp.status = 'Out' THEN dp.prod_qty ELSE 0 END) as wash_qty,
    //                                 SUM(CASE WHEN dp.mr_operation_type_id = 3 AND dp.status = 'Out' THEN dp.prod_qty ELSE 0 END) as finishing_qty,
    //                                 GROUP_CONCAT(DISTINCT  CASE WHEN dp.mr_operation_type_id = 2 AND dp.status = 'Out' THEN dp.pt_daily_line_target_id END SEPARATOR ', ') as pt_daily_line_target_id,
    //                                 CASE WHEN o.factory_unit_id = 16 THEN o.unit_id WHEN o.factory_unit_id IN (1,2,3) THEN o.factory_unit_id ELSE o.prod_unit END as _unit_id
    //                             ")
    //                             // ->where('e.is_hub','<>',1)
    //                             ->when($request->criteria == 1 && $from_date && $to_date,function($q) use ($from_date,$to_date){
    //                                 $q->whereBetween('dp.prod_date', [$from_date,$to_date])
    //                                     ->where('dp.mr_operation_type_id', Line::OPR_SEWING)
    //                                     ->where('dp.status', 'Out');
    //                                 // $q->where('dp.prod_date', '<=', $to_date);
    //                             })
    //                             ->when($request->criteria == 2 && $from_date && $to_date,function($q) use ($from_date,$to_date){
    //                                 $q->whereBetween('o.order_delivery_date',[$from_date,$to_date]);
    //                             })
    //                             ->when($request->criteria == 3 && $from_date && $to_date,function($q) use ($from_date,$to_date){
    //                                 $q->whereBetween('e.vessel_sail',[$from_date,$to_date]);
    //                             })
    //                             // ->when(in_array($request->criteria, [2, 3]), function ($q) {
    //                             //     $q->where('o.order_status', 'Completed');
    //                             // })
    //                             ->when(count($unit_ids) == 1 && $unit_ids[0] == -1, function ($q) {
    //                                 $q->whereIn('o.unit_id', [1, 2, 3]);
    //                             })
    //                             ->when(count($unit_ids) > 0 && $unit_ids[0] != -1, function($q) use ($unit_ids){
    //                                 $q->whereIn('o.unit_id',$unit_ids);
    //                             })
    //                             ->when(count($buyer_ids) > 0,function($q) use ($buyer_ids){
    //                                 $q->whereIn('e.buyer_id',$buyer_ids);
    //                             })
    //                             ->when($po_id,function($q) use ($po_id){
    //                                 $q->where('d.po_id',$po_id);
    //                             })
    //                             ->when($order_id,function($q) use ($order_id){
    //                                 $q->where('o.order_id',$order_id);
    //                             })
    //                             // ->where('a.mr_purchase_order_id',43495)
    //                             ->orderByRaw("STR_TO_DATE(CONCAT(o.order_year, '-', LPAD(o.order_month, 2, '0'), '-01'), '%Y-%m-%d') ASC")
    //                             ->groupBy('o.order_id')
    //                             ->get();

    //     $osOrdIds = collect($purchaseOrders)->where('os_status', 1)->pluck('order_id')->unique();
    //     $gslUnit = [];
    //     if(count($osOrdIds) > 0) {
    //         $gslUnit = DB::table('mbm_os.os_orders as oo')
    //             ->select(
    //                 'oo.mr_order_id',
    //                 DB::raw("
    //                     GROUP_CONCAT(
    //                         DISTINCT TRIM(ou.shortcode)
    //                         ORDER BY TRIM(ou.shortcode)
    //                         SEPARATOR ', '
    //                     ) as unit
    //                 ")
    //             )
    //             ->leftJoin('mbm_os.os_units as ou', 'oo.os_unit_id', '=', 'ou.id')
    //             ->whereIn('oo.mr_order_id', $osOrdIds)
    //             ->groupBy('oo.mr_order_id')
    //             ->get()
    //             ->keyBy('mr_order_id');
    //     }

    //     $poIds = $purchaseOrders->pluck('po_id')->unique()->toArray();
    //     $orderIds = $purchaseOrders->pluck('order_id')->unique()->toArray();
    //     $shippingData = DB::table('mbmcomm.export_child_po_info')
    //                         ->whereIn('mr_order_entry_order_id',$orderIds)
    //                         ->selectRaw("mr_order_entry_order_id,SUM(inv_qty) as ship_qty,SUM(value) as ship_value, ROUND(SUM(value)/SUM(inv_qty), 2) as ship_unit_price")
    //                         ->groupBy('mr_order_entry_order_id')
    //                         ->get()
    //                         ->keyBy('mr_order_entry_order_id');

    //     $orderIds = $purchaseOrders->pluck('order_id')->unique()->all();

    //     $orderPreCmAndPostCm = DB::table('mr_order_entry as o')
    //                                 ->leftJoin('mr_order_bom_other_costing as bom', 'bom.mr_order_entry_order_id', '=', 'o.order_id')
    //                                 ->leftJoin('mr_order_operation_n_cost as wash_cost', function ($join) {
    //                                     $join->on('wash_cost.mr_order_entry_order_id', '=', 'o.order_id')
    //                                         ->where('wash_cost.mr_operation_opr_id', '=', 9); //Wash Operation
    //                                 })
    //                                 ->whereIn('o.order_id', $orderIds)
    //                                 ->select(
    //                                     'o.order_id',
    //                                     'o.order_qty',
    //                                     'bom.cm',
    //                                     'bom.post_cm',
    //                                     DB::raw("IFNULL(wash_cost.unit_price,0) as wash_unit_price"),
    //                                     DB::raw("CAST(ROUND(o.order_qty * IFNULL(bom.cm, 0), 2) AS CHAR) as pre_cost_cm_value"),
    //                                     DB::raw("CAST(ROUND(o.order_qty * IFNULL(bom.post_cm, 0), 2) AS CHAR) as post_cost_cm_value"),
    //                                     DB::raw("CAST(ROUND(o.order_qty * IFNULL(wash_cost.unit_price, 0), 2) AS CHAR) as pre_wash_value"),
    //                                     DB::raw("SUM(bom.testing_cost + bom.commercial_cost + bom.tc_cost + bom.inspection_cost + bom.freight_cost + bom.courier_cost + bom.certificate_cost + bom.common_ho_cost) as other_cost"),
    //                                 )
    //                                 ->groupBy('o.order_id')
    //                                 ->get()
    //                                 ->keyBy('order_id');

    //     $withoutWashAndStoneNewOprCost = DB::table("mr_order_operation_n_cost")
    //                                         ->select("mr_order_entry_order_id as order_id", DB::raw("SUM(unit_price) as price"))
    //                                         ->whereIn('mr_order_entry_order_id', $orderIds)
    //                                         ->where('opr_type', 2)
    //                                         ->whereNotIn('mr_operation_opr_id', [9, 16, 17])
    //                                         ->get()
    //                                         ->keyBy('order_id');
                                        
    //     $stoneOprCost = DB::table("mr_order_operation_n_cost")
    //                             ->select("mr_order_entry_order_id as order_id", DB::raw("SUM(unit_price) as price"))
    //                             ->whereIn('mr_order_entry_order_id', $orderIds)
    //                             ->where('opr_type', 2)
    //                             ->whereIn('mr_operation_opr_id', [16])
    //                             ->get()
    //                             ->keyBy('order_id');

    //     $valueAddedCosts = [];
    //     foreach ($orderIds as $orderId) {
    //         $valueAddedCosts[$orderId] = (!empty($orderPreCmAndPostCm[$orderId]) ? $orderPreCmAndPostCm[$orderId]->other_cost : 0) + (!empty($withoutWashNewOprCost[$orderId]) ? $withoutWashAndStoneNewOprCost[$orderId]->price : 0);
    //     }

    //     $orderBomCostingBooking = DB::table('mr_order_entry as o')
    //                                     ->join('mr_order_bom_costing_booking as bom','bom.order_id','o.order_id')
    //                                     ->whereIn('o.order_id', $orderIds)
    //                                     ->selectRaw("o.order_id,o.order_qty,bom.id as bom_id,bom.precost_value,bom.mr_material_category_mcat_id as cat_id")
    //                                     ->get();
                                        
    //     $bomIds = $orderBomCostingBooking->pluck('cat_id','bom_id')->toArray();

    //     $fabBomIds = $orderBomCostingBooking->where('cat_id', 1)->pluck('bom_id');
    //     $accBomIds = $orderBomCostingBooking->where('cat_id', '!=', 1)->pluck('bom_id');

    //     $postCostWithoutBooking = DB::table("mr_order_bom_costing_booking as bom")
    //         ->whereIn('bom.order_id', $orderIds)
    //         // ->where("bom.booking_status", 0)
    //         ->select(
    //             'bom.order_id',
    //             // DB::raw("CASE WHEN bom.mr_material_category_mcat_id = 1 THEN SUM(bom.post_value) ELSE 0 END as fabric"),
    //             // DB::raw("CASE WHEN bom.mr_material_category_mcat_id <> 1 THEN SUM(bom.post_value) ELSE 0 END as accessories")
    //             DB::raw("SUM(CASE WHEN bom.mr_material_category_mcat_id = 1 THEN bom.post_value ELSE 0 END) as fabric"),
    //             DB::raw("SUM(CASE WHEN bom.mr_material_category_mcat_id <> 1 THEN bom.post_value ELSE 0 END) as accessories"),
    //             DB::raw("SUM(CASE WHEN bom.mr_material_category_mcat_id = 1 THEN bom.post_price ELSE 0 END) as fabric_unit"),
    //             DB::raw("SUM(CASE WHEN bom.mr_material_category_mcat_id <> 1 THEN bom.post_price ELSE 0 END) as accessories_unit")
    //         )
    //         ->groupBy('bom.order_id')
    //         ->get()->keyBy('order_id');
    //     // dd($postCostWithoutBooking);
    //     // dd($orderBomCostingBooking->groupBy('order_id'));

    //     $OrderWisePreCostingFabricAccessoriesUnitPrice = $orderBomCostingBooking->groupBy('order_id')->map(function($q){
    //         $order_qty = $q->first()->order_qty;

    //         // dd($q->where("cat_id",1)->sum('precost_value'), $q->where("cat_id",'<>',1)->sum('precost_value'));
    //         return [
    //             'fabric' => $order_qty > 0 ? $q->where("cat_id",1)->sum('precost_value')/$order_qty : null,
    //             'accessories' => $order_qty > 0 ? $q->where("cat_id",'<>',1)->sum('precost_value')/$order_qty : null
    //         ];
    //     })->toArray();

    //     $fabPiBookingDetails = DB::table('cm_pi_details as cpd')
    //                             ->join('cm_pi_master as cpm','cpd.pi_id','cpm.id')
    //                             ->join('mr_order_entry as o','cpd.order_id','o.order_id')
    //                             ->join('mr_order_bom_costing_booking as bom','cpd.mr_order_bom_costing_booking_id','bom.id')
    //                             ->whereIn('cpd.mr_order_bom_costing_booking_id', $fabBomIds)
    //                             ->where('cpm.cancel_status','<>',1)
    //                             ->selectRaw("cpm.id as pi_id,cpm.ref_pi_id,o.order_id,o.order_qty,bom.id as bom_id,cpd.mr_cat_item_mcat_id as cat_id,cpd.pi_value")
    //                             ->get();

    //     $fabRefPiId = $fabPiBookingDetails->pluck('ref_pi_id')->filter()->unique()->values()->all();

    //     $OrderWisePostCostingFabricUnitPrice = $fabPiBookingDetails->whereNotIn('pi_id', $fabRefPiId)->groupBy('order_id')->map(function($q){
    //         $order_qty = $q->first()->order_qty;

    //         return [
    //             'value' => $order_qty > 0 ? $q->sum('pi_value') : null,
    //             'unit_by_order' => $order_qty > 0 ? $q->sum('pi_value')/$order_qty : null
    //         ];
    //     });

    //     $accPiBookingDetails = DB::table('cm_pi_details as cpd')
    //                             ->join('cm_pi_master as cpm','cpd.pi_id','cpm.id')
    //                             ->join('mr_order_entry as o','cpd.order_id','o.order_id')
    //                             ->join('mr_order_bom_costing_booking as bom','cpd.mr_order_bom_costing_booking_id','bom.id')
    //                             ->whereIn('cpd.mr_order_bom_costing_booking_id', $accBomIds)
    //                             ->where('cpm.cancel_status','<>',1)
    //                             ->selectRaw("cpm.id as pi_id,cpm.ref_pi_id,o.order_id,o.order_qty,bom.id as bom_id,cpd.mr_cat_item_mcat_id as cat_id,cpd.pi_value")
    //                             ->get();

    //     $fabRefPiId = $accPiBookingDetails->pluck('ref_pi_id')->filter()->unique()->values()->all();

    //     $OrderWisePostCostingAccessoriesUnitPrice = $accPiBookingDetails->whereNotIn('pi_id', $fabRefPiId)->groupBy('order_id')->map(function($q){
    //         $order_qty = $q->first()->order_qty;
    //         // dd($q->where("cat_id",1)->sum('pi_value')/$order_qty, $q->where("cat_id",'<>',1)->sum('pi_value')/$order_qty);
    //         return [
    //             'value' => $order_qty > 0 ? $q->sum('pi_value') : null,
    //             'unit_by_order' => $order_qty > 0 ? $q->sum('pi_value')/$order_qty : null
    //         ];
    //     });

    //     // Sailing FOB calculation
    //     DB::table("mbmcomm.export_child_po_info as ex")
    //         ->select(
    //             DB::raw('SUM(po.selling_fob * ex.inv_qty) / SUM(ex.inv_qty) AS weighted_fob'),
    //             'ex.mr_order_entry_order_id AS order_id',
    //         )
    //         ->leftJoin("mr_purchase_order as po", "po.po_id", "ex.mr_purchase_order_id")
    //         ->where('ex.export_master_id', '<>', NULL)
    //         ->whereIn('ex.mr_order_entry_order_id', $orderIds)
    //         ->groupBy('ex.mr_order_entry_order_id')
    //         ->get();

    //     $pt_sewing_line_target_ids =  collect($purchaseOrders)
    //                                     ->flatMap(function ($item) {
    //                                         return explode(',', $item->pt_daily_line_target_id);
    //                                     })
    //                                     ->map(function ($pt_daily_line_target_id) {
    //                                         return trim($pt_daily_line_target_id); // remove spaces if any
    //                                     })
    //                                     ->unique()->values()->all();

    //     $productionSewingLineWiseManHour = DB::table('pt_sewing_daily_line_targets as t')
    //                                             ->join('daily_productions as dp','dp.pt_daily_line_target_id','t.id')
    //                                             ->selectRaw("t.id,SUM(dp.prod_qty) as sewing_qty,t.total_man_hrs")
    //                                             ->whereIn('t.id',$pt_sewing_line_target_ids)
    //                                             ->where([['dp.mr_operation_type_id',2],['dp.status','Out']])
    //                                             ->groupBy('dp.pt_daily_line_target_id')
    //                                             ->get();

    //    $GSLOrders = DB::table('mbm_os.os_orders')
    //                     ->whereIn('mr_order_id', $orderIds)
    //                     ->distinct()
    //                     ->pluck('mr_order_id')
    //                     ->toArray();


    //     $units = [1=>'MBM',2=>'CEIL',3=>'AQL'];
    //     $buyers = DB::table('mr_buyer')->pluck('b_name','b_id')->toArray();
    //     $report_data = collect($purchaseOrders)->map(function($q) use ($units,$buyers,$orderPreCmAndPostCm,$OrderWisePreCostingFabricAccessoriesUnitPrice,
    //         $OrderWisePostCostingFabricUnitPrice, $OrderWisePostCostingAccessoriesUnitPrice, $shippingData,$productionSewingLineWiseManHour,$GSLOrders, $valueAddedCosts, $stoneOprCost, $postCostWithoutBooking, $request, $gslUnit){

    //         $q->order_value = $q->order_qty * $q->agent_fob;
    //         $q->prod_value = $q->sewing_qty * $q->agent_fob;

    //         $order_id  = $q->order_id;
    //         $pt_sewing_line_target_ids = array_map('trim', explode(',', $q->pt_daily_line_target_id));
    //         $sewing_line_total_man_hours = count($pt_sewing_line_target_ids) > 0 ? $productionSewingLineWiseManHour->whereIn('id',$pt_sewing_line_target_ids)->sum('total_man_hrs') : 0;
    //         $sewing_line_total_prod_qty = count($pt_sewing_line_target_ids) > 0 ? $productionSewingLineWiseManHour->whereIn('id',$pt_sewing_line_target_ids)->sum('sewing_qty') : 0;

    //         $unit_wise_stl_smv = $q->unit_wise_stl_smv ? json_decode($q->unit_wise_stl_smv) : json_decode(json_encode(['mbm' => 0,'ceil' => 0,'aql' => 0]));
    //         $prod_unit_stl_smv = 0;

    //         if($q->prod_unit == 1) {
    //             $prod_unit_stl_smv = $unit_wise_stl_smv->mbm;
    //         } elseif ($q->prod_unit == 2) {
    //             $prod_unit_stl_smv = $unit_wise_stl_smv->ceil;
    //         } elseif($q->prod_unit == 3) {
    //             $prod_unit_stl_smv = $unit_wise_stl_smv->aql;
    //         }

    //         $q->stl_smv = $prod_unit_stl_smv;

    //         $unit_wise_production_smv = $q->unit_wise_production_smv ? json_decode($q->unit_wise_production_smv) : json_decode(json_encode(['mbm' => 0,'ceil' => 0,'aql' => 0]));
    //         $prod_unit_smv = 0;
    //         if($q->prod_unit == 1) {
    //             $prod_unit_smv = $unit_wise_production_smv->mbm;
    //         } elseif ($q->prod_unit == 2) {
    //             $prod_unit_smv = $unit_wise_production_smv->ceil;
    //         } elseif($q->prod_unit == 3) {
    //             $prod_unit_smv = $unit_wise_production_smv->aql;
    //         }

    //         $q->prod_smv = $prod_unit_smv;

    //         // dd($q);

    //         $q->sewing_per_unit_price = $sewing_line_total_prod_qty > 0 && $sewing_line_total_man_hours > 0 ? number_format($sewing_line_total_prod_qty/$sewing_line_total_man_hours,2,'.','') : 0;
    //         $q->ship_qty = !empty($shippingData[$order_id]) && !empty($shippingData[$order_id]->ship_qty) ? $shippingData[$order_id]->ship_qty : 0;
    //         $q->ship_value = !empty($shippingData[$order_id]) && !empty($shippingData[$order_id]->ship_value) ? number_format(($shippingData[$order_id]->ship_value ?? 0),2,'.','') : 0;
    //         $q->ship_unit_price = !empty($shippingData[$order_id]) && !empty($shippingData[$order_id]->ship_unit_price) ? $shippingData[$order_id]->ship_unit_price : 0;
    //         $q->unit = $units[$q->unit_id] ?? null;
    //         $q->area = $units[$q->prod_unit] ?? null;
    //         $q->buyer = $buyers[$q->buyer_id] ?? null;
    //         $q->total_pre_cost_cm = number_format(($orderPreCmAndPostCm[$order_id]->cm ?? 0) * $q->ship_qty,2,'.','');

    //         $q->pre_cm = !empty($orderPreCmAndPostCm[$order_id]) && !empty($orderPreCmAndPostCm[$order_id]->cm) ? $orderPreCmAndPostCm[$order_id]->cm : 0;

    //         $q->pre_cm_order = $q->pre_cm * $q->order_qty;
    //         $q->pre_cm_ship = $q->pre_cm * $q->ship_qty;
    //         $q->pre_cm_production = $q->pre_cm * $q->sewing_qty;

    //         $q->pre_wash_cost = number_format(($orderPreCmAndPostCm[$order_id]->wash_unit_price ?? 0) * $q->ship_qty,2,'.','');
    //         $q->total_post_cost_cm = 0;
    //         $q->pre_fabric_unit_cost = ($OrderWisePreCostingFabricAccessoriesUnitPrice[$order_id]['fabric'] ?? 0);
    //         $q->pre_fabric_cost = number_format(($OrderWisePreCostingFabricAccessoriesUnitPrice[$order_id]['fabric'] ?? 0) * $q->ship_qty,2,'.','');
    //         $q->pre_accessories_unit_cost = ($OrderWisePreCostingFabricAccessoriesUnitPrice[$order_id]['accessories'] ?? 0);
    //         $q->pre_accessories_cost = number_format(($OrderWisePreCostingFabricAccessoriesUnitPrice[$order_id]['accessories'] ?? 0) * $q->ship_qty,2,'.','');

    //         $q->post_fabric_unit_cost = !empty($OrderWisePostCostingFabricUnitPrice[$order_id]['value']) && $q->order_qty > 0 ? $OrderWisePostCostingFabricUnitPrice[$order_id]['value'] / $q->order_qty : 0;
    //         // $q->post_fabric_cost = number_format($q->post_fabric_unit_cost * $q->ship_qty,2,'.','');
    //         $q->post_fabric_cost = !empty($OrderWisePostCostingFabricUnitPrice[$order_id]) && !empty($OrderWisePostCostingFabricUnitPrice[$order_id]['value']) ? $OrderWisePostCostingFabricUnitPrice[$order_id]['value'] : 0;
    //         if (!empty($postCostWithoutBooking[$order_id])) {
    //             $q->post_fabric_cost = $postCostWithoutBooking[$order_id]->fabric;
    //         }
    //         $q->post_accessories_unit_cost = !empty($OrderWisePostCostingAccessoriesUnitPrice[$order_id]['value']) && $q->order_qty > 0 ? $OrderWisePostCostingAccessoriesUnitPrice[$order_id]['value'] / $q->order_qty : 0;
    //         // $q->post_accessories_cost = number_format($q->post_accessories_unit_cost * $q->ship_qty,2,'.','');
    //         $q->post_accessories_cost = !empty($OrderWisePostCostingAccessoriesUnitPrice[$order_id]) && !empty($OrderWisePostCostingAccessoriesUnitPrice[$order_id]['value']) ? $OrderWisePostCostingAccessoriesUnitPrice[$order_id]['value'] : 0; 
    //         if (!empty($postCostWithoutBooking[$order_id])) {
    //             $q->post_accessories_cost = $postCostWithoutBooking[$order_id]->accessories;
    //         }
    //         // if ship qty 90% <
    //         if($q->ship_qty > 0) {
    //             $shipPercent = round(($q->ship_qty / $q->order_qty) * 100, 2);
    //             if($shipPercent < 90) {
    //                 if (!empty($postCostWithoutBooking[$order_id])) {
    //                     $q->post_fabric_cost = round(($postCostWithoutBooking[$order_id]->fabric_unit??0) * $q->ship_qty, 2);
    //                     $q->post_accessories_cost = round(($postCostWithoutBooking[$order_id]->accessories_unit??0) * $q->ship_qty, 2);
    //                 }
    //             }
    //         }

    //         $q->value_added_cost = !empty($valueAddedCosts[$order_id]) ? $valueAddedCosts[$order_id] : 0;
    //         $q->value_added_cost_ship = $q->value_added_cost * $q->ship_qty;
    //         $q->post_wash_cost = 0;
    //         $q->stone_cost = !empty($stoneOprCost[$order_id]) ? $stoneOprCost[$order_id]->price : 0;
    //         $q->stone_cost_ship = $q->stone_cost * $q->ship_qty;
    //         $q->total_materials_cost = number_format(($q->post_fabric_cost + $q->post_accessories_cost + $q->value_added_cost_ship + $q->pre_wash_cost + $q->stone_cost_ship),2,'.','');

    //         $q->material_cost_per_unit_order = $q->order_qty > 0 ? $q->total_materials_cost / $q->order_qty : 0;
    //         // if (request()->criteria != 1)
    //         $q->material_cost_per_unit_ship = $request->criteria != 1 && $q->ship_qty > 0 ? $q->total_materials_cost / $q->ship_qty : 0;
    //         $q->material_cost_per_unit_production = $request->criteria == 1 && $q->sewing_qty > 0 ? $q->total_materials_cost / $q->sewing_qty : 0;

    //         if (in_array($request->criteria, [2, 3]) && $q->order_status != 'Completed') {
    //             $q->post_fabric_cost = 0;
    //             $q->post_accessories_cost = 0;
    //             $q->value_added_cost_ship = 0;
    //             $q->pre_wash_cost = 0;
    //             $q->stone_cost_ship = 0;
    //             $q->total_materials_cost = 0;
    //             $q->material_cost_per_unit_order = 0;
    //             $q->material_cost_per_unit_ship = 0;
    //         }

    //         $q->total_actual_post_cm = number_format($q->ship_value - $q->total_materials_cost,2,'.','');
    //         $q->cm_per_unit = $q->ship_qty ? number_format($q->total_actual_post_cm/$q->ship_qty,2,'.','') : 0;
    //         $q->production_cost = 0;
    //         $q->profit_loss = number_format($q->total_actual_post_cm - $q->production_cost,2,'.','');
    //         $q->cpm_dl = 0;
    //         $q->man_hour = round($q->sewing_per_unit_price * $q->sewing_qty);
    //         $q->total_dl = number_format($q->man_hour * 60 * $q->cpm_dl,2,'.','');
    //         $q->cpm_oh = 0;
    //         $q->total_oh = number_format($q->man_hour * 60 * $q->cpm_oh,2,'.','');
    //         $q->cpm = number_format($q->cpm_dl + $q->cpm_oh,2,'.','');
    //         $q->total_production_cost = number_format($q->total_dl + $q->total_oh,2,'.','');
    //         $q->cut_to_ship_ratio = ($q->cutting_qty > 0 ? number_format(($q->ship_qty/$q->cutting_qty)*100,2,'.','') : 0).'%';
    //         $q->shipped_sah_actual = round(($prod_unit_smv*$q->ship_qty)/60);
    //         $q->efficiency = ($q->man_hour > 0 ? number_format(($q->shipped_sah_actual/$q->man_hour)*100,2,'.','') : 0).'%';
    //         $q->pre_cost_epm = $q->shipped_sah_actual > 0 ? number_format($q->total_pre_cost_cm/($q->shipped_sah_actual*60),3,'.','') : 0;
    //         $q->post_cost_epm = $q->shipped_sah_actual > 0 ? number_format($q->total_actual_post_cm/($q->shipped_sah_actual*60),3,'.','') : 0;
    //         $q->epm_range = null;
    //         $q->pre_costing_cm_per_pcs = $q->ship_qty > 0 ? number_format($q->total_pre_cost_cm/$q->ship_qty,2,'.','') : 0;
    //         $q->gsl_cm_unit_bdt = null;
    //         $q->conversion_rate = null;
    //         $q->gsl_cm_unit_usd = $q->gsl_cm_unit_bdt > 0 && $q->conversion_rate > 0 ? number_format($q->gsl_cm_unit_bdt/$q->conversion_rate,2,'.','') : 0;
    //         $q->diff = $q->pre_costing_cm_per_pcs - ($q->gsl_cm_unit_usd ?? 0);
    //         $q->total_gsl_cm = number_format($q->ship_qty * $q->gsl_cm_unit_usd,2,'.','');
    //         $q->cost_percentage =  $q->total_gsl_cm > 0 && $q->total_actual_post_cm > 0 ? number_format(($q->total_gsl_cm/$q->total_actual_post_cm)*100,2,'.','') : 0;
    //         $q->gsl_savings_value = null;
    //         $q->commercial_cost = null;
    //         $q->production_cost_repeat = $q->total_gsl_cm + ($q->commercial_cost??0);
    //         $q->profit_loss_repeat = null;
    //         $q->profit_percent_fob = $q->profit_loss_repeat > 0 && $q->ship_value > 0 ? number_format(($q->profit_loss_repeat / $q->ship_value)*100,2,'.','') : 0;
    //         $q->wash_profit_percent = null;
    //         $q->wash_profit_est =number_format(($q->post_wash_cost??0) * (($q->wash_profit_percent??0)/100),2,'.','');
    //         $q->strass_revenue_unit = null;
    //         $q->strass_revenue_total = number_format($q->ship_qty * ($q->strass_revenue_unit??0),2,'.','');
    //         $q->materials_cost_repeat = null;
    //         $q->total_materials_cost_repeat = number_format($q->ship_qty * ($q->materials_cost_repeat??0),2,'.','');
    //         $q->total_strass_cm = $q->strass_revenue_total - $q->total_materials_cost_repeat;
    //         $q->operating_cost = null;
    //         $q->total_operating_cost = number_format($q->ship_qty * ($q->operating_cost??0),2,'.','');;
    //         $q->profit_from_strass = number_format($q->total_strass_cm - $q->total_operating_cost,2,'.','');
    //         $q->profit_percent = $q->profit_from_strass > 0 && $q->strass_revenue_total > 0 ? number_format(($q->profit_from_strass/ $q->strass_revenue_total)*100,2,'.','') : 0;
    //         $q->total_profit_strass_wash = $q->wash_profit_est+$q->profit_from_strass;
    //         $q->actual_profit = $q->profit_loss+$q->total_profit_strass_wash;
    //         $q->actual_profit_percent_fob = $q->actual_profit > 0 && $q->ship_value > 0 ? number_format(($q->actual_profit/$q->ship_value)*100,2,'.','') : 0;
    //         $q->remarks = null;
    //         // $q->factory = in_array($order_id,$GSLOrders) ? 'GSL' : 'In-House';
    //         if ($q->_unit_id == 1) {
    //             $q->factory = 'MBM';
    //         }
    //         if ($q->_unit_id == 2) {
    //             $q->factory = 'CEIL';
    //         }
    //         if ($q->_unit_id == 3) {
    //             $q->factory = 'AQL';
    //         }
    //         if($q->prod_unit == '16' && $q->os_status > 0) {
    //             $osUnit = $gslUnit[$q->order_id]??null;
    //             if(in_array($gslUnit, ['MBM', 'CEIL', 'AQL'])) {
    //                 $q->factory = $gslUnit;
    //             }else{
    //                 $q->factory = $units[$q->unit_id]??null;
    //             }
    //         } elseif($q->prod_unit == '16') {
    //             $q->factory = '';
    //         }

    //         $q->total_order_cm = $q->order_value - $q->total_materials_cost;
    //         $q->order_cm_per_unit = $q->order_qty > 0 ? $q->total_order_cm / $q->order_qty : 0;

    //         $q->total_ship_cm = $q->ship_value - $q->total_materials_cost;
    //         $q->ship_cm_per_unit = $request->criteria != 1 && $q->ship_qty > 0 ? $q->total_ship_cm / $q->ship_qty : 0;

    //         $q->total_production_cm = $q->prod_value - $q->total_materials_cost;
    //         $q->production_cm_per_unit = $request->criteria == 1 && $q->sewing_qty > 0 ? $q->total_production_cm / $q->sewing_qty : 0;

    //         // dd($q->total_production_cm, $q->production_cm_per_unit, $request->criteria,  $q->sewing_qty);

    //         return $q;
    //     })->values()->toArray();
    //     $data['value']          = $report_data;

    //     $report_data = collect($report_data);
    //     $po_qty = $report_data->sum('po_qty');
    //     $po_value = number_format($report_data->sum('po_value'),2,'.','');
    //     $order_qty = number_format($report_data->sum('order_qty'), 0, '.', ',');
    //     $order_value = number_format($report_data->sum('order_value'), 2, '.', ',');
    //     $ship_qty = number_format($report_data->sum('ship_qty'),0,'.','');
    //     $prod_qty = number_format($report_data->sum('sewing_qty'),0,'.','');
    //     $ship_value = number_format($report_data->sum('ship_value'),2,'.','');
    //     $prod_value = number_format($report_data->sum('prod_value'),2,'.','');
    //     $total_pre_cost_cm = number_format($report_data->sum('total_pre_cost_cm'), 2, '.', ',');
    //     $pre_cm = number_format($report_data->sum('pre_cm'),2,'.','');
    //     $pre_cm_order = number_format($report_data->sum('pre_cm_order'), 2, '.', ',');
    //     $pre_cm_ship = number_format($report_data->sum('pre_cm_ship'), 2, '.', ',');
    //     $pre_cm_production = number_format($report_data->sum('pre_cm_production'), 2, '.', ',');
    //     $pre_wash_cost = number_format($report_data->sum('pre_wash_cost'),2,'.','');
    //     $total_post_cost_cm = number_format($report_data->sum('total_post_cost_cm'),2,'.','');
    //     $pre_fabric_unit_cost = number_format($report_data->sum('pre_fabric_unit_cost'),2,'.','');
    //     $pre_fabric_cost = number_format($report_data->sum('pre_fabric_cost'),2,'.','');
    //     $pre_accessories_cost = number_format($report_data->sum('pre_accessories_cost'),2,'.','');
    //     $pre_accessories_unit_cost = number_format($report_data->sum('pre_accessories_unit_cost'),2,'.','');
    //     $post_fabric_cost = number_format($report_data->sum('post_fabric_cost'),2,'.','');
    //     $post_fabric_unit_cost = number_format($report_data->sum('post_fabric_unit_cost'),2,'.','');
    //     $post_accessories_cost = number_format($report_data->sum('post_accessories_cost'),2,'.','');
    //     $post_accessories_unit_cost = number_format($report_data->sum('post_accessories_unit_cost'),2,'.','');
    //     $value_added_cost =number_format($report_data->sum('value_added_cost'),2,'.','');
    //     $value_added_cost_ship =number_format($report_data->sum('value_added_cost_ship'),2,'.','');
    //     $post_wash_cost = number_format($report_data->sum('post_wash_cost'),2,'.','');
    //     $stone_cost = number_format($report_data->sum('stone_cost'), 2, '.', ',');
    //     $stone_cost_ship = number_format($report_data->sum('stone_cost_ship'), 2, '.', ',');
    //     $total_materials_cost = number_format($post_fabric_cost + $post_accessories_cost + $value_added_cost + $post_wash_cost,2,'.','');
    //     $material_cost_per_unit_order = number_format($report_data->sum('material_cost_per_unit_order'), 2, '.', ',');
    //     $material_cost_per_unit_ship = number_format($report_data->sum('material_cost_per_unit_ship'), 2, '.', ',');
    //     $material_cost_per_unit_production = number_format($report_data->sum('material_cost_per_unit_production'), 2, '.', ',');
    //     $total_actual_post_cm = number_format($ship_value - $total_materials_cost,2,'.','');
    //     $cm_per_unit = $ship_qty && $ship_qty > 0 ? number_format($total_actual_post_cm/$ship_qty,2,'.','') : 0;
    //     $production_cost = number_format($report_data->sum('production_cost'),2,'.','');
    //     $profit_loss = number_format($total_actual_post_cm - $production_cost,2,'.','');
    //     $total_dl = number_format($report_data->sum('total_dl'),2,'.','');
    //     $man_hour = number_format($report_data->sum('man_hour'),2,'.','');
    //     $cpm_dl = $total_dl > 0 && $man_hour > 0 ? number_format($total_dl/($man_hour*60),2,'.','') : 0;
    //     $total_oh = number_format($report_data->sum('total_oh'),2,'.','');
    //     $cpm_oh = $total_oh > 0 && $man_hour > 0 ? number_format($total_oh/($man_hour*60),2,'.','') : 0;
    //     $total_production_cost = number_format($report_data->sum('total_production_cost'),2,'.','');
    //     $cpm = $total_production_cost > 0 && $man_hour > 0 ? number_format($total_production_cost/($man_hour*60),2,'.','') : 0;
    //     $cutting_qty = number_format($report_data->sum('cutting_qty'),2,'.','');
    //     $sewing_qty = number_format($report_data->sum('sewing_qty'),2,'.','');
    //     $wash_qty = number_format($report_data->sum('wash_qty'),2,'.','');
    //     $finishing_qty = number_format($report_data->sum('finishing_qty'),2,'.','');
    //     $cut_to_ship_ratio = ($cutting_qty > 0 ? number_format(($ship_qty/$cutting_qty)*100,2,'.','') : 0).'%';
    //     $shipped_sah_actual = number_format($report_data->sum('shipped_sah_actual'),2,'.','');
    //     $efficiency = null;
    //     $pre_cost_epm = null;
    //     $post_cost_epm = null;
    //     $epm_range = null;
    //     $pre_costing_cm_per_pcs = null;
    //     $gsl_cm_unit_bdt = null;
    //     $conversion_rate = null;
    //     $gsl_cm_unit_usd = null;
    //     $diff = null;
    //     $total_gsl_cm = number_format($report_data->sum('total_gsl_cm'),2,'.','');
    //     $cost_percentage =  null;
    //     $gsl_savings_value = number_format($report_data->sum('gsl_savings_value'),2,'.','');
    //     $commercial_cost = null;
    //     $production_cost_repeat = number_format($report_data->sum('production_cost_repeat'),2,'.','');
    //     $profit_loss_repeat = number_format($report_data->sum('profit_loss_repeat'),2,'.','');
    //     $profit_percent_fob = null;
    //     $wash_profit_percent = null;
    //     $wash_profit_est = number_format($report_data->sum('wash_profit_est'),2,'.','');
    //     $strass_revenue_unit = null;
    //     $strass_revenue_total = number_format($report_data->sum('strass_revenue_total'),2,'.','');
    //     $materials_cost_repeat = null;
    //     $total_materials_cost_repeat = number_format($report_data->sum('total_materials_cost_repeat'),2,'.','');
    //     $total_strass_cm = number_format($report_data->sum('total_strass_cm'),2,'.','');
    //     $operating_cost = null;
    //     $total_operating_cost =number_format($report_data->sum('total_operating_cost'),2,'.','');
    //     $profit_from_strass = number_format($report_data->sum('profit_from_strass'),2,'.','');
    //     $profit_percent = null;
    //     $total_profit_strass_wash = number_format($report_data->sum('total_profit_strass_wash'),2,'.','');
    //     $actual_profit = number_format($report_data->sum('actual_profit'),2,'.','');
    //     $actual_profit_percent_fob = null;

    //     $total_order_cm = number_format($report_data->sum('total_order_cm'), 2, '.', ',');
    //     $order_cm_per_unit = number_format($report_data->sum('order_cm_per_unit'), 2, '.', ',');
    //     $total_ship_cm = number_format($report_data->sum('total_ship_cm'), 2, '.', ',');
    //     $total_production_cm = number_format($report_data->sum('total_production_cm'), 2, '.', ',');
    //     $ship_cm_per_unit = number_format($report_data->sum('ship_cm_per_unit'), 2, '.', ',');
    //     $production_cm_per_unit = number_format($report_data->sum('production_cm_per_unit'), 2, '.', ',');

    //     $data['total'] = compact(
    //         'order_qty', 'order_value', 'pre_cm', 'pre_cm_order', 'pre_cm_ship','pre_cm_production',
    //         'po_qty', 'po_value', 'ship_qty', 'prod_qty', 'ship_value', 'prod_value', 'material_cost_per_unit_order', 
    //         'material_cost_per_unit_ship','material_cost_per_unit_production',
    //         'total_pre_cost_cm', 'pre_wash_cost', 'total_post_cost_cm',
    //         'pre_fabric_unit_cost', 'pre_accessories_unit_cost',
    //         'pre_fabric_cost', 'pre_accessories_cost', 'post_fabric_cost', 'post_fabric_unit_cost',
    //         'post_accessories_cost', 'post_accessories_unit_cost', 'value_added_cost', 'value_added_cost_ship', 'post_wash_cost',
    //         'stone_cost', 'stone_cost_ship',
    //         'total_materials_cost', 'total_actual_post_cm', 'cm_per_unit',
    //         'production_cost', 'profit_loss', 'total_dl', 'man_hour',
    //         'cpm_dl', 'total_oh', 'cpm_oh', 'total_production_cost',
    //         'cpm', 'cutting_qty', 'sewing_qty', 'wash_qty', 'finishing_qty',
    //         'cut_to_ship_ratio', 'shipped_sah_actual', 'efficiency',
    //         'pre_cost_epm', 'post_cost_epm', 'epm_range',
    //         'pre_costing_cm_per_pcs', 'gsl_cm_unit_bdt', 'conversion_rate',
    //         'gsl_cm_unit_usd', 'diff', 'total_gsl_cm', 'cost_percentage',
    //         'gsl_savings_value', 'commercial_cost', 'production_cost_repeat',
    //         'profit_loss_repeat', 'profit_percent_fob', 'wash_profit_percent',
    //         'wash_profit_est', 'strass_revenue_unit', 'strass_revenue_total',
    //         'materials_cost_repeat', 'total_materials_cost_repeat',
    //         'total_strass_cm', 'operating_cost', 'total_operating_cost',
    //         'profit_from_strass', 'profit_percent', 'total_profit_strass_wash',
    //         'actual_profit', 'actual_profit_percent_fob', 'total_order_cm', 'order_cm_per_unit', 
    //         'total_ship_cm', 'ship_cm_per_unit', 'total_production_cm', 'production_cm_per_unit'
    //     );

    //     $data['generated_at']   = date('d F, Y h:i: A');
    //     $data['generated_by']   = auth()->user()->name;
    //     $data['from_date']      = date('d-M-Y',strtotime($from_date));
    //     $data['to_date']        = date('d-M-Y',strtotime($to_date));

    //     return response()->json($data);
    // }
}
