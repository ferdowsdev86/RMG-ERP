<?php
namespace App\Http\Controllers;

use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Rap2hpoutre\FastExcel\FastExcel;
use App\Jobs\PoShortCuttingMonitoringEmail;

class ShipmentCostAnalysisController extends Controller
{
    private $unit_id                = null;
    private $buyer_id               = null;
    private $stl_id                 = null;
    private $order_id               = null;
    private $date_type              = null;
    private $from_date              = null;
    private $to_date                = null;
    private $data                   = [];

    public function __construct()
    {
        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 1500);
    }

    public function index()
    {
        // if(auth()->user()->hasRole('Super Admin') || auth()->user()->hasRole('Top Management'))
        // {
            $units = DB::table('hr_unit')->whereIn('hr_unit_id',[1,2,3])->select('hr_unit_id','hr_unit_name','hr_unit_short_name')->orderBy('hr_unit_id','asc')->get()->toArray();
            array_unshift($units, (object) ["hr_unit_id" => -1, "hr_unit_name" => "All", "hr_unit_short_name" => "All"]);
            $default_unit_id = -1;
        // }else{
        //     $units = collect(DB::table('hr_unit')->whereIn('hr_unit_id',auth()->user()->unit_permissions())->select('hr_unit_id','hr_unit_name','hr_unit_short_name')->orderBy('hr_unit_id','asc')->get())->whereIn('hr_unit_id',[1,2,3])->toArray();
        //     $default_unit_id = count($units) > 0 ? collect($units)->first()->hr_unit_id : null;
        // }
        $buyers = DB::table("mr_buyer")->select('b_shortname','b_id')->get()->keyBy('b_id')->toArray();
        return view('general_setting.shipment-cost-analysis', compact('units','default_unit_id','buyers'));
    }

    public function dashboardData(Request $request)
    {
        $this->unit_id    = $request->unit_id ?? null;
        $this->stl_id     = $request->stl_id ?? null;
        $this->buyer_id   = $request->buyer_id ?? null;
        $this->order_id   = $request->order_id ?? null;
        $this->from_date  = $request->from_date ?? null;
        $this->to_date    = $request->to_date ?? null;
        $this->date_type  = $request->date_type ?? null;

        $this->data['orders']         = $this->reportData();
        $this->data['generated_at']   = date('d F, Y h:i: A');
        $this->data['generated_by']   = auth()->user()->name;

        return response()->json($this->data);
    }

    private function reportData()
    {
        $uom = uom_by_id();
        $shiopment_data = [];
        if($this->date_type == 'production')
        {
            $orderData = DB::table('daily_productions as dp')
            ->join('mr_order_entry as o','dp.order_id','o.order_id')
            ->join('mr_style as s','dp.stl_id','s.stl_id')
            ->where('dp.mr_operation_type_id',2)
            ->where('dp.status','Out')
            ->when($this->unit_id && $this->unit_id != -1,fn($q)=>$q->where('dp.prod_unit_id',$this->unit_id))
            ->when($this->buyer_id,fn($q)=>$q->where('o.mr_buyer_b_id',$this->buyer_id))
            ->when($this->stl_id,fn($q)=>$q->where('o.mr_style_stl_id',$this->stl_id))
            ->when($this->order_id,fn($q)=>$q->where('o.order_id',$this->order_id))
            ->when($this->from_date && $this->to_date,fn($q)=>$q->whereBetween('dp.prod_date',[$this->from_date,$this->to_date]))
            ->selectRaw("o.order_id,o.order_code,o.unit_id,o.mr_buyer_b_id as buyer_id,s.stl_id,s.stl_no,o.order_qty,o.order_delivery_date,GROUP_CONCAT(DISTINCT dp.po_id SEPARATOR ',') as po_id")
            ->groupBy('o.order_id')
            ->orderBy('o.unit_id','asc')
            ->get();
            $merged = collect($orderData)
                ->pluck('po_id')               // get the po_id strings
                ->join(',');                   // combine them as one comma string

            // Normalize: split → unique → sort → join
            $finalPoList = explode(',', $merged);
            $shiopment_data = count($finalPoList) > 0 ? DB::table('mbmcomm.export_child_po_info as po')
            ->join('mbmcomm.export_master as e','po.export_master_id','e.id')
            ->when($this->from_date && $this->to_date,fn($q)=>$q->whereBetween('e.ex_factory_date',[$this->from_date,$this->to_date]))
            ->whereIn('po.mr_purchase_order_id',$finalPoList)
            ->selectRaw("po.mr_order_entry_order_id, SUM(po.inv_qty) as shipped_qty,SUM(po.value) as shipped_value")
            ->groupBy('po.mr_order_entry_order_id')
            ->get()
            ->keyBy('mr_order_entry_order_id') : [];

        }else{
            $orderData = DB::table('mbmcomm.export_child_po_info as po')
            ->join('mbmcomm.export_master as e','po.export_master_id','e.id')
            ->join('mr_order_entry as o','po.mr_order_entry_order_id','o.order_id')
            ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
            ->when($this->unit_id && $this->unit_id != -1,fn($q)=>$q->where('o.unit_id',$this->unit_id))
            ->when($this->buyer_id,fn($q)=>$q->where('o.mr_buyer_b_id',$this->buyer_id))
            ->when($this->stl_id,fn($q)=>$q->where('o.mr_style_stl_id',$this->stl_id))
            ->when($this->order_id,fn($q)=>$q->where('o.order_id',$this->order_id))
            ->when($this->from_date && $this->to_date,fn($q)=>$q->whereBetween('e.finance_vessel_sail',[$this->from_date,$this->to_date]))
            ->selectRaw('o.order_id,o.order_code,o.unit_id,o.mr_buyer_b_id as buyer_id,s.stl_id,s.stl_no,o.order_qty,o.order_delivery_date,e.elc_no,
                po.inv_qty as shipped_qty,po.value as shipped_value,e.inspection_charge,e.pli_discount,e.spl_discount,e.transport_charge,e.total_discount_amount,e.invoice_value')
            ->whereNull('po.hub_export_master_id')
            // ->groupBy('o.order_id')
            ->orderBy('o.unit_id','asc')
             ->get()->map(function($q){
                if($q->buyer_id == 51)
                {
                    $q->shipped_value = number_format($q->shipped_value - ($q->inspection_charge/100 * $q->shipped_value),2,'.','');
                }elseif ($q->buyer_id == 44) {
                    $q->shipped_value = number_format($q->shipped_value - ((($q->pli_discount ?? 0)+($q->spl_discount ?? 0))/100 * $q->shipped_value) + ($q->shipped_qty*($q->transport_charge??0)),2,'.','');
                }elseif ($q->buyer_id == 167) {
                    $q->shipped_value = number_format($q->shipped_value - ($q->shipped_value * (($q->total_discount_amount??0)/$q->invoice_value)),2,'.','');
                }elseif ($q->buyer_id == 171) {
                    $q->shipped_value = number_format($q->shipped_value - (($q->shipped_value*0.05)+($q->shipped_value*0.011)),2,'.','');
                }
                return $q;
            })->groupBy('order_id')->map(function($q){
                $order_info = $q->first();
                $order_info->shipped_qty = $q->sum('shipped_qty');
                $order_info->shipped_value = round($q->sum('shipped_value'),2);
                $order_info->ship_unit_price = $order_info->shipped_value > 0 && $order_info->shipped_qty > 0 ? round($order_info->shipped_value/$order_info->shipped_qty,2) : 0;
                return $order_info;
            });
        }
        

        $orderIds = $orderData->pluck('order_id')->toArray();

        $wash_and_value_added_cost = DB::table('mr_order_operation_n_cost')
            ->select(
                'mr_order_entry_order_id',
                DB::raw("SUM(CASE WHEN mr_operation_opr_id = 9 THEN unit_price ELSE 0 END) AS wash_price"),
                DB::raw("SUM(CASE WHEN mr_operation_opr_id = 9 THEN post_price ELSE 0 END) AS wash_post_price"),
                DB::raw("SUM(CASE WHEN mr_operation_opr_id != 9 THEN unit_price ELSE 0 END) AS value_added_price")
            )
            ->whereIn('mr_order_entry_order_id', $orderIds)
            ->whereIn('mr_operation_opr_id', [9,10,11,12,14,15])
            ->groupBy('mr_order_entry_order_id')
            ->get()
            ->keyBy('mr_order_entry_order_id')
            ->toArray();

        $orderPreCmAndPostCm = DB::table('mr_order_entry as o')
                                    ->leftJoin('mr_order_bom_other_costing as bom', 'bom.mr_order_entry_order_id', '=', 'o.order_id')
                                    ->whereIn('o.order_id', $orderIds)
                                    ->select(
                                        'o.order_id',
                                        DB::raw("SUM(bom.testing_cost+bom.commercial_cost + bom.inspection_cost + bom.freight_cost + bom.courier_cost + bom.certificate_cost + bom.common_ho_cost) as other_cost"),
                                        DB::raw("SUM(bom.post_testing_cost+bom.post_commercial_cost + bom.post_inspection_cost + bom.post_freight_cost + bom.post_courier_cost + bom.post_certificate_cost + bom.post_common_ho_cost) as actual_other_cost")
                                    )
                                    ->get()
                                    ->keyBy('order_id');

        $withoutWashAndStoneNewOprCost = DB::table("mr_order_operation_n_cost")
                                            ->select("mr_order_entry_order_id as order_id", DB::raw("SUM(unit_price) as price"), DB::raw("SUM(post_price) as actual_price"))
                                            ->whereIn('mr_order_entry_order_id', $orderIds)
                                            ->where('opr_type', 2)
                                            // ->whereNotIn('mr_operation_opr_id', [9, 16, 17])
                                            ->whereIn('mr_operation_opr_id', [11])
                                            ->get()
                                            ->keyBy('order_id');

        $stoneOprCost = DB::table("mr_order_operation_n_cost")
                                ->select("mr_order_entry_order_id as order_id", DB::raw("SUM(unit_price) as price"), DB::raw("SUM(post_price) as actual_price"))
                                ->whereIn('mr_order_entry_order_id', $orderIds)
                                ->where('opr_type', 2)
                                ->whereIn('mr_operation_opr_id', [16])
                                ->groupBy('mr_order_entry_order_id')
                                ->get()
                                ->keyBy('order_id');

        $valueAddedCosts = [];
        $otherCosts = [];
        foreach ($orderIds as $orderId) {
            // $otherCosts[$orderId] = (!empty($orderPreCmAndPostCm[$orderId]) ? $orderPreCmAndPostCm[$orderId]->other_cost : 0);
            $valueAddedCosts[$orderId] = (!empty($withoutWashAndStoneNewOprCost[$orderId]) ? $withoutWashAndStoneNewOprCost[$orderId]->price : 0);
        }

        $actualCosts = [];
        foreach ($orderIds as $orderId) {
            // $actualCosts[$orderId] = (!empty($orderPreCmAndPostCm[$orderId]) ? $orderPreCmAndPostCm[$orderId]->actual_other_cost : 0) + (!empty($withoutWashAndStoneNewOprCost[$orderId]) ? $withoutWashAndStoneNewOprCost[$orderId]->actual_price : 0) + (!empty($stoneOprCost[$orderId]) ? $stoneOprCost[$orderId]->actual_price : 0);
        }
        
        $sales_contract_data = DB::table("mr_order_entry as o")
        ->leftJoin('mr_order_bom_other_costing as c', 'o.order_id', 'c.mr_order_entry_order_id')
        ->leftJoin('cm_sales_contract as sc', 'o.sales_contract_id', 'sc.id')
        ->leftJoin('cm_file as f','sc.file_no_id','f.id')
        ->whereIn('o.order_id',$orderIds)
        ->select( 'f.file_no','sc.lc_contract_no','o.order_id','c.agent_fob')
        ->get()
        ->keyBy('order_id');

        $preCostingData = DB::table('mr_order_bom_costing_booking AS c')
        ->leftJoin('mr_order_entry as o', 'c.order_id', 'o.order_id')
        ->leftJoin('mr_cat_item as i', 'c.mr_cat_item_id', 'i.id')
        ->whereIn('c.order_id',$orderIds)
        ->select(
            'c.id as bom_id','c.order_id','c.mr_material_category_mcat_id as mr_cat_item_mcat_id','c.mr_cat_item_id','i.item_name as item','c.uom as costing_uom',
            DB::raw("CONCAT_WS('_',c.order_id,COALESCE(i.ref_item,'others')) as group_key"),
            DB::raw("COALESCE(i.ref_item,'others') as ref_item"),
            'c.consumption','c.extra_percent','c.size',
            'o.order_qty as garments_qty','c.precost_req_qty as precost_qty','c.precost_unit_price as unit_price','c.precost_value','c.post_value as actual_cost','c.post_price','c.pi_qty as post_pi_qty'
        )
        ->get()->map(function($q){
            $q->extra_qty = number_format(($q->consumption * ($q->extra_percent ?? 0)) / 100,4,'.','');
            $q->unit_consumption = number_format(($q->consumption + $q->extra_qty),4,'.','');
            if($q->ref_item == 'thread' && $q->size != null && $q->size > 0 && $q->costing_uom != 'Meter'){
                $q->costing_qty = round(($q->unit_consumption / $q->size) * $q->garments_qty,2);
            }else{
                $q->costing_qty = round($q->unit_consumption * $q->garments_qty,2);
            }
            $q->costing_value = round($q->costing_qty * $q->unit_price,2);
            return $q;
        });

        // dd($preCostingData);

        $actualMaterialCosting = $preCostingData->keyBy('order_id');

        $bomIds = $preCostingData->pluck('bom_id')->toArray();

        $bom_wise_pi_data = DB::table('cm_pi_details as cpd')
        ->join('cm_pi_master as cpm','cpd.pi_id','cpm.id')
        ->whereIn("cpd.mr_order_bom_costing_booking_id",$bomIds)
        ->where('cpd.pi_qty','>',0)
        ->where('cpm.cancel_status','<>',1)
        ->selectRaw("cpd.pi_id,cpm.ref_pi_id,cpd.mr_order_bom_costing_booking_id as bom_id,SUM(cpd.pi_qty) as pi_qty,SUM(cpd.pi_value) as pi_value,cpd.uom")
        ->groupBy('cpd.mr_order_bom_costing_booking_id')
        ->get();
        $refPiId =  $bom_wise_pi_data->pluck('ref_pi_id')->unique()->filter()->toArray();

        $bom_wise_pi_data =  $bom_wise_pi_data->whereNotIn('pi_id',$refPiId)->keyBy('bom_id');

        $order_item_data = $preCostingData->map(function($q) use ($bom_wise_pi_data,$uom){
            $q->pi_qty = 0;
            $q->pi_value = 0;
            $q->pi_uom =  null;
            if( isset($bom_wise_pi_data[$q->bom_id]))
            {
                $q->pi_qty = $bom_wise_pi_data[$q->bom_id]->pi_qty;
                $q->pi_value = $bom_wise_pi_data[$q->bom_id]->pi_value;
                $q->pi_uom =  isset($uom[$bom_wise_pi_data[$q->bom_id]->uom]) ? $uom[$bom_wise_pi_data[$q->bom_id]->uom]->measurement_name : null;
            }
            return $q;
        })->groupBy('group_key')
        ->map(function($q){
            $order_info = $q->first();
            // dd($order_info,$q);
            return (Object)[
                'order_id' => $order_info->order_id,
                'item'     => $order_info->ref_item,
                'costing_qty'     => $q->sum('costing_qty'),
                'costing_value'     => $q->sum('costing_value'),
                'costing_uom'     => $order_info->costing_uom,
                'pi_qty'     => round($q->sum('pi_qty'),2),
                'pi_value'     => round($q->sum('pi_value'),2),
                'pi_uom'     => $order_info->pi_uom,
                'actual_cost' => round($q->sum('actual_cost'),2),
                'actual_price' => round($q->sum('post_price'),4),
                'actual_qty' => round($q->sum('post_pi_qty'),2),
                'precost_qty' => round($q->sum('costing_qty'),2),
                'precost_value' => round($q->sum('costing_value'),2),
            ];
        });


        $order_data =  $orderData->where('order_qty','>',0)->map(function($q) use ($sales_contract_data,$order_item_data,$wash_and_value_added_cost,$shiopment_data,$otherCosts, $valueAddedCosts, $stoneOprCost, $actualCosts, $actualMaterialCosting){
            if($this->date_type == 'production')
            {
                $q->shipped_qty = $shiopment_data[$q->order_id]->shipped_qty ?? 0;
                $q->shipped_value = $shiopment_data[$q->order_id]->shipped_value ?? 0;
            }
            $q->agent_fob = $sales_contract_data[$q->order_id]->agent_fob ?? 0;
            $q->order_value =  number_format($q->agent_fob * $q->order_qty,2,'.','');
            $q->file_no = $sales_contract_data[$q->order_id]->file_no ?? null;
            $q->contract_no = $sales_contract_data[$q->order_id]->lc_contract_no ?? null;

            $q->main_fabric_costing_qty   = $order_item_data[$q->order_id.'_fabric']->precost_qty ?? 0;
            $q->main_fabric_costing_value = $order_item_data[$q->order_id.'_fabric']->precost_value ?? 0;
            $q->main_fabric_costing_uom   = $order_item_data[$q->order_id.'_fabric']->costing_uom ?? null;
            $q->main_fabric_pi_qty        = $order_item_data[$q->order_id.'_fabric']->pi_qty ?? 0;
            $q->main_fabric_pi_value      = $order_item_data[$q->order_id.'_fabric']->pi_value ?? 0;
            $q->main_fabric_pi_uom        = $order_item_data[$q->order_id.'_fabric']->pi_uom ?? null;
            $q->main_fabric_actual_qty    = $order_item_data[$q->order_id.'_fabric']->actual_qty ?? 0;
            $q->main_fabric_actual_cost   = $order_item_data[$q->order_id.'_fabric']->actual_cost ?? 0;
            $q->main_fabric_actual_price  = $order_item_data[$q->order_id.'_fabric']->actual_price ?? 0;
            $q->main_fabric_used_qty      = $q->main_fabric_actual_qty > 0 ? round(($q->main_fabric_actual_qty/$q->order_qty)*$q->shipped_qty,2) : round(($q->main_fabric_pi_qty/$q->order_qty)*$q->shipped_qty,2);
            $q->main_fabric_used_value    = $q->main_fabric_actual_price > 0 ? round($q->main_fabric_actual_price*$q->shipped_qty,2) : round(($q->main_fabric_pi_value/$q->order_qty)*$q->shipped_qty,2);

            $q->pocketing_fabric_costing_qty    = $order_item_data[$q->order_id.'_pocketing']->precost_qty ?? 0;
            $q->pocketing_fabric_costing_value  = $order_item_data[$q->order_id.'_pocketing']->precost_value ?? 0;
            $q->pocketing_fabric_costing_uom    = $order_item_data[$q->order_id.'_pocketing']->costing_uom ?? null;
            $q->pocketing_fabric_pi_qty         = $order_item_data[$q->order_id.'_pocketing']->pi_qty ?? 0;
            $q->pocketing_fabric_pi_value       = $order_item_data[$q->order_id.'_pocketing']->pi_value ?? 0;
            $q->pocketing_fabric_pi_uom         = $order_item_data[$q->order_id.'_pocketing']->pi_uom ?? null;
            $q->pocketing_fabric_actual_qty     = $order_item_data[$q->order_id.'_pocketing']->actual_qty ?? 0;
            $q->pocketing_fabric_actual_cost    = $order_item_data[$q->order_id.'_pocketing']->actual_cost ?? 0;
            $q->pocketing_fabric_actual_price   = $order_item_data[$q->order_id.'_pocketing']->actual_price ?? 0;
            $q->pocketing_fabric_used_qty       = $q->pocketing_fabric_actual_qty > 0 ? round(($q->pocketing_fabric_actual_qty/$q->order_qty)*$q->shipped_qty,2) : round(($q->pocketing_fabric_pi_qty/$q->order_qty)*$q->shipped_qty,2);
            $q->pocketing_fabric_used_value     = $q->pocketing_fabric_actual_price ? round($q->pocketing_fabric_actual_price*$q->shipped_qty,2) : round(($q->pocketing_fabric_pi_value/$q->order_qty)*$q->shipped_qty,2);

            $q->interlining_fabric_costing_qty    = $order_item_data[$q->order_id.'_interlining']->precost_qty ?? 0;
            $q->interlining_fabric_costing_value  = $order_item_data[$q->order_id.'_interlining']->precost_value ?? 0;
            $q->interlining_fabric_costing_uom    = $order_item_data[$q->order_id.'_interlining']->costing_uom ?? null;
            $q->interlining_fabric_pi_qty         = $order_item_data[$q->order_id.'_interlining']->pi_qty ?? 0;
            $q->interlining_fabric_pi_value       = $order_item_data[$q->order_id.'_interlining']->pi_value ?? 0;
            $q->interlining_fabric_pi_uom         = $order_item_data[$q->order_id.'_interlining']->pi_uom ?? null;
            $q->interlining_fabric_actual_qty     = $order_item_data[$q->order_id.'_interlining']->actual_qty ?? 0;
            $q->interlining_fabric_actual_cost    = $order_item_data[$q->order_id.'_interlining']->actual_cost ?? 0;
            $q->interlining_fabric_actual_price   = $order_item_data[$q->order_id.'_interlining']->actual_price ?? 0;
            $q->interlining_fabric_used_qty       = $q->interlining_fabric_actual_qty > 0 ? round(($q->interlining_fabric_actual_qty/$q->order_qty)*$q->shipped_qty,2) : round(($q->interlining_fabric_pi_qty/$q->order_qty)*$q->shipped_qty,2);
            $q->interlining_fabric_used_value     = $q->interlining_fabric_actual_price > 0 ? round($q->interlining_fabric_actual_price*$q->shipped_qty,2) : round(($q->interlining_fabric_pi_value/$q->order_qty)*$q->shipped_qty,2);

            $q->zipper_acc_costing_qty    = $order_item_data[$q->order_id.'_zipper']->precost_qty ?? 0;
            $q->zipper_acc_costing_value  = $order_item_data[$q->order_id.'_zipper']->precost_value ?? 0;
            $q->zipper_acc_costing_uom    = $order_item_data[$q->order_id.'_zipper']->costing_uom ?? null;
            $q->zipper_acc_pi_qty         = $order_item_data[$q->order_id.'_zipper']->pi_qty ?? 0;
            $q->zipper_acc_pi_value       = $order_item_data[$q->order_id.'_zipper']->pi_value ?? 0;
            $q->zipper_acc_pi_uom         = $order_item_data[$q->order_id.'_zipper']->pi_uom ?? null;
            $q->zipper_actual_qty         = $order_item_data[$q->order_id.'_zipper']->actual_qty ?? 0;
            $q->zipper_actual_cost        = $order_item_data[$q->order_id.'_zipper']->actual_cost ?? 0;
            $q->zipper_actual_price       = $order_item_data[$q->order_id.'_zipper']->actual_price ?? 0;
            $q->zipper_acc_used_qty       = $q->zipper_actual_qty > 0 ? round(($q->zipper_actual_qty/$q->order_qty)*$q->shipped_qty,2) : round(($q->zipper_acc_pi_qty/$q->order_qty)*$q->shipped_qty,2);
            $q->zipper_acc_used_value     = $q->zipper_actual_price > 0 ? round($q->zipper_actual_price*$q->shipped_qty,2) : round(($q->zipper_acc_pi_value/$q->order_qty)*$q->shipped_qty,2);

            $q->thread_acc_costing_qty = $order_item_data[$q->order_id.'_thread']->precost_qty ?? 0;
            $q->thread_acc_costing_value =  $order_item_data[$q->order_id.'_thread']->precost_value ?? 0;
            $q->thread_acc_costing_uom =  $order_item_data[$q->order_id.'_thread']->costing_uom ?? null;
            $q->thread_acc_pi_qty = $order_item_data[$q->order_id.'_thread']->pi_qty ?? 0;
            $q->thread_acc_pi_value =  $order_item_data[$q->order_id.'_thread']->pi_value ?? 0;
            $q->thread_acc_pi_uom =  $order_item_data[$q->order_id.'_thread']->pi_uom ?? null;
            $q->thread_actual_qty = $order_item_data[$q->order_id.'_thread']->actual_qty ?? 0;
            $q->thread_actual_cost = $order_item_data[$q->order_id.'_thread']->actual_cost ?? 0;
            $q->thread_actual_price = $order_item_data[$q->order_id.'_thread']->actual_price ?? 0;
            $q->thread_acc_used_qty = $q->thread_actual_qty > 0 ? round(($q->thread_actual_qty/$q->order_qty)*$q->shipped_qty,2) : round(($q->thread_acc_pi_qty/$q->order_qty)*$q->shipped_qty,2);
            $q->thread_acc_used_value = $q->thread_actual_price > 0 ? round($q->thread_actual_price*$q->shipped_qty,2) : round(($q->thread_acc_pi_value/$q->order_qty)*$q->shipped_qty,2);

            $q->button_acc_costing_qty = $order_item_data[$q->order_id.'_button']->precost_qty ?? 0;
            $q->button_acc_costing_value =  $order_item_data[$q->order_id.'_button']->precost_value ?? 0;
            $q->button_acc_costing_uom =  $order_item_data[$q->order_id.'_button']->costing_uom ?? null;
            $q->button_acc_pi_qty = $order_item_data[$q->order_id.'_button']->pi_qty ?? 0;
            $q->button_acc_pi_value =  $order_item_data[$q->order_id.'_button']->pi_value ?? 0;
            $q->button_acc_pi_uom =  $order_item_data[$q->order_id.'_button']->pi_uom ?? null;
            $q->button_actual_qty = $order_item_data[$q->order_id.'_button']->actual_qty ?? 0;
            $q->button_actual_cost = $order_item_data[$q->order_id.'_button']->actual_cost ?? 0;
            $q->button_actual_price = $order_item_data[$q->order_id.'_button']->actual_price ?? 0;
            $q->button_acc_used_qty = $q->button_actual_qty > 0 ? round(($q->button_actual_qty/$q->order_qty)*$q->shipped_qty,2) : round(($q->button_acc_pi_qty/$q->order_qty)*$q->shipped_qty,2);
            $q->button_acc_used_value = $q->button_actual_price > 0 ? round($q->button_actual_price*$q->shipped_qty,2) : round(($q->button_acc_pi_value/$q->order_qty)*$q->shipped_qty,2);

            $q->label_acc_costing_qty = $order_item_data[$q->order_id.'_label']->precost_qty ?? 0;
            $q->label_acc_costing_value =  $order_item_data[$q->order_id.'_label']->precost_value ?? 0;
            $q->label_acc_costing_uom =  $order_item_data[$q->order_id.'_label']->costing_uom ?? null;
            $q->label_acc_pi_qty = $order_item_data[$q->order_id.'_label']->pi_qty ?? 0;
            $q->label_acc_pi_value =  $order_item_data[$q->order_id.'_label']->pi_value ?? 0;
            $q->label_acc_pi_uom =  $order_item_data[$q->order_id.'_label']->pi_uom ?? null;
            $q->label_actual_qty = $order_item_data[$q->order_id.'_label']->actual_qty ?? 0;
            $q->label_actual_cost = $order_item_data[$q->order_id.'_label']->actual_cost ?? 0;
            $q->label_actual_price = $order_item_data[$q->order_id.'_label']->actual_price ?? 0;
            $q->label_acc_used_qty = $q->label_actual_qty > 0 ?  round(($q->label_actual_qty/$q->order_qty)*$q->shipped_qty,2) : round(($q->label_acc_pi_qty/$q->order_qty)*$q->shipped_qty,2);
            $q->label_acc_used_value = $q->label_actual_price > 0 ? round($q->label_actual_price*$q->shipped_qty,2) : round(($q->label_acc_pi_value/$q->order_qty)*$q->shipped_qty,2);

            $q->others_acc_costing_qty = $order_item_data[$q->order_id.'_others']->precost_qty ?? 0;
            $q->others_acc_costing_value =  $order_item_data[$q->order_id.'_others']->precost_value ?? 0;
            $q->others_acc_costing_uom =  $order_item_data[$q->order_id.'_others']->costing_uom ?? null;
            $q->others_acc_pi_qty = $order_item_data[$q->order_id.'_others']->pi_qty ?? 0;
            $q->others_acc_pi_value =  $order_item_data[$q->order_id.'_others']->pi_value ?? 0;
            $q->others_acc_pi_uom =  $order_item_data[$q->order_id.'_others']->pi_uom ?? null;
            $q->others_acc_actual_cost = $order_item_data[$q->order_id.'_others']->actual_cost ?? 0;
            $q->others_acc_actual_price = $order_item_data[$q->order_id.'_others']->actual_price ?? 0;
            $q->others_acc_used_value = $q->others_acc_actual_price > 0 ? round($q->others_acc_actual_price*$q->shipped_qty,2) :  round(($q->others_acc_pi_value/$q->order_qty)*$q->shipped_qty,2);

            $q->total_fabric_costing_value = $q->main_fabric_costing_value + $q->pocketing_fabric_costing_value + $q->interlining_fabric_costing_value;
            $q->total_fabric_pi_value = $q->main_fabric_pi_value + $q->pocketing_fabric_pi_value + $q->interlining_fabric_pi_value;
            $q->total_fabric_used_value = $q->main_fabric_used_value + $q->pocketing_fabric_used_value + $q->interlining_fabric_used_value;

            $q->total_acc_costing_value = $q->zipper_acc_costing_value + $q->thread_acc_costing_value + $q->button_acc_costing_value + $q->label_acc_costing_value + $q->others_acc_costing_value;
            $q->total_acc_pi_value = $q->zipper_acc_pi_value + $q->thread_acc_pi_value + $q->button_acc_pi_value + $q->label_acc_pi_value + $q->others_acc_pi_value;
            $q->total_acc_used_value = $q->zipper_acc_used_value + $q->thread_acc_used_value + $q->button_acc_used_value + $q->label_acc_used_value + $q->others_acc_used_value;

            // $q->value_added_cost = number_format($q->order_qty * ($wash_and_value_added_cost[$q->order_id]->value_added_price ?? 0),2,'.','');
            
            $q->other_cost_unit = !empty($otherCosts[$q->order_id]) ? $otherCosts[$q->order_id] : 0;
            $q->other_cost = number_format($q->order_qty * $q->other_cost_unit,2,'.','');
            $q->value_added_cost_unit = !empty($valueAddedCosts[$q->order_id]) ? $valueAddedCosts[$q->order_id] : 0;
            $q->value_added_cost = number_format($q->order_qty * $q->value_added_cost_unit,2,'.','');
            $q->total_wash_cost  = number_format($q->order_qty * ($wash_and_value_added_cost[$q->order_id]->wash_price ?? 0),2,'.','');

            
            $q->stone_cost_per_unit = !empty($stoneOprCost[$q->order_id]) ? $stoneOprCost[$q->order_id]->price : 0;
            $q->stone_cost = number_format($q->stone_cost_per_unit * $q->order_qty, 2, '.', '');

            $q->total_costing_value = $q->total_fabric_costing_value + $q->total_acc_costing_value + $q->value_added_cost + $q->other_cost + $q->total_wash_cost + $q->stone_cost;
            $q->total_pi_value = $q->total_fabric_pi_value + $q->total_acc_pi_value + $q->value_added_cost  +$q->other_cost + $q->total_wash_cost + $q->stone_cost;

            $q->actual_unit_cost = $actualCosts[$q->order_id] ?? 0;
            // $q->actual_unit_cost += !empty($actualMaterialCosting[$q->order_id]) ? $actualMaterialCosting[$q->order_id]->actual_cost : 0;
            $q->actual_cost = ($q->actual_unit_cost * $q->order_qty) + !empty($actualMaterialCosting[$q->order_id]) ? ($actualMaterialCosting[$q->order_id]->actual_cost??0) : 0;
            
            $q->pre_costing_cm = $q->order_value - $q->total_costing_value;
            $q->pi_cm = $q->order_value - $q->total_pi_value;

            // $q->actual_cm = $q->order_value - $q->actual_cost;

            $q->post_other_cost = number_format($q->shipped_qty * $q->other_cost_unit,2,'.','');
            $q->post_value_added_cost = number_format($q->shipped_qty * $q->value_added_cost_unit,2,'.','');
            $q->post_total_wash_cost  = number_format($q->shipped_qty * ($wash_and_value_added_cost[$q->order_id]->wash_post_price ?? 0),2,'.','');
            $q->post_stone_cost = number_format($q->stone_cost_per_unit * $q->shipped_qty, 2, '.', '');
            $q->total_used_value = $q->total_fabric_used_value + $q->total_acc_used_value + $q->post_other_cost + $q->post_value_added_cost + $q->post_total_wash_cost  +$q->post_stone_cost;
            $q->post_cost_cm = $q->shipped_value - $q->total_used_value;


            // $q->total_fabric_precost_value = $q->main_fabric_costing_value + $q->pocketing_fabric_costing_value + $q->interlining_fabric_costing_value;

            // $q->total_accessories_precost_value = $q->zipper_acc_costing_value + $q->thread_acc_costing_value + $q->button_acc_costing_value + $q->label_acc_costing_value + $q->others_acc_costing_value;
            
            // $q->precost_value_material_cost = $q->total_fabric_precost_value + $q->total_accessories_precost_value + $q->other_cost + $q->value_added_cost + $q->total_wash_cost + $q->stone_cost;

            // $q->cm_precost_value = $q->order_value - $q->precost_value_material_cost;

           
            
           
            $q->total_fabric_actual_cost = $q->main_fabric_actual_cost + $q->pocketing_fabric_actual_cost + $q->interlining_fabric_actual_cost;

            
            
            
            
            
            $q->total_accessories_actual_cost = $q->zipper_actual_cost + $q->thread_actual_cost + $q->button_actual_cost + $q->label_actual_cost + $q->others_acc_actual_cost;

            $q->actual_material_cost = $q->total_fabric_actual_cost + $q->total_accessories_actual_cost + $q->value_added_cost + $q->total_wash_cost + $q->stone_cost;

            $q->actual_cm = $q->order_value - $q->actual_material_cost;

            return $q;
        })->values();

        // dd($order_data);
        return $order_data;
        
    }


}
