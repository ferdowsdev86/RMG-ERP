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
        if(auth()->user()->hasRole('Super Admin') || auth()->user()->hasRole('Top Management'))
        {
            $units = DB::table('hr_unit')->whereIn('hr_unit_id',[1,2,3])->select('hr_unit_id','hr_unit_name','hr_unit_short_name')->orderBy('hr_unit_id','asc')->get()->toArray();
            array_unshift($units, (object) ["hr_unit_id" => -1, "hr_unit_name" => "All", "hr_unit_short_name" => "All"]);
            $default_unit_id = -1;
        }else{
            $units = collect(DB::table('hr_unit')->whereIn('hr_unit_id',auth()->user()->unit_permissions())->select('hr_unit_id','hr_unit_name','hr_unit_short_name')->orderBy('hr_unit_id','asc')->get())->whereIn('hr_unit_id',[1,2,3])->toArray();
            $default_unit_id = count($units) > 0 ? collect($units)->first()->hr_unit_id : null;
        }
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
            ->when($this->from_date && $this->to_date,fn($q)=>$q->whereBetween('e.ex_factory_date',[$this->from_date,$this->to_date]))
            ->selectRaw('o.order_id,o.order_code,o.unit_id,o.mr_buyer_b_id as buyer_id,s.stl_id,s.stl_no,o.order_qty,o.order_delivery_date,e.elc_no,
            SUM(po.inv_qty) as shipped_qty,SUM(po.value) as shipped_value')
            ->groupBy('o.order_id')
            ->orderBy('o.unit_id','asc')
            ->get();
        }
        

        $orderIds = $orderData->pluck('order_id')->toArray();

        $wash_and_value_added_cost = DB::table('mr_order_operation_n_cost')
            ->select(
                'mr_order_entry_order_id',
                DB::raw("SUM(CASE WHEN mr_operation_opr_id = 9 THEN unit_price ELSE 0 END) AS wash_price"),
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
                                        DB::raw("SUM(bom.testing_cost + bom.commercial_cost + bom.tc_cost + bom.inspection_cost + bom.freight_cost + bom.courier_cost + bom.certificate_cost + bom.common_ho_cost) as other_cost"),
                                        DB::raw("SUM(bom.post_testing_cost + bom.post_commercial_cost + bom.post_tc_cost + bom.post_inspection_cost + bom.post_freight_cost + bom.post_courier_cost + bom.post_certificate_cost + bom.post_common_ho_cost) as actual_other_cost")
                                    )
                                    ->get()
                                    ->keyBy('order_id');

        $withoutWashAndStoneNewOprCost = DB::table("mr_order_operation_n_cost")
                                            ->select("mr_order_entry_order_id as order_id", DB::raw("SUM(unit_price) as price"), DB::raw("SUM(post_price) as actual_price"))
                                            ->whereIn('mr_order_entry_order_id', $orderIds)
                                            ->where('opr_type', 2)
                                            ->whereNotIn('mr_operation_opr_id', [9, 16, 17])
                                            ->get()
                                            ->keyBy('order_id');

        $stoneOprCost = DB::table("mr_order_operation_n_cost")
                                ->select("mr_order_entry_order_id as order_id", DB::raw("SUM(unit_price) as price"), DB::raw("SUM(post_price) as actual_price"))
                                ->whereIn('mr_order_entry_order_id', $orderIds)
                                ->where('opr_type', 2)
                                ->whereIn('mr_operation_opr_id', [16])
                                ->get()
                                ->keyBy('order_id');

        $valueAddedCosts = [];
        foreach ($orderIds as $orderId) {
            $valueAddedCosts[$orderId] = (!empty($orderPreCmAndPostCm[$orderId]) ? $orderPreCmAndPostCm[$orderId]->other_cost : 0) + (!empty($withoutWashNewOprCost[$orderId]) ? $withoutWashAndStoneNewOprCost[$orderId]->price : 0);
        }

        $actualCosts = [];
        foreach ($orderIds as $orderId) {
            $actualCosts[$orderId] = (!empty($orderPreCmAndPostCm[$orderId]) ? $orderPreCmAndPostCm[$orderId]->actual_other_cost : 0) + (!empty($withoutWashAndStoneNewOprCost[$orderId]) ? $withoutWashAndStoneNewOprCost[$orderId]->actual_price : 0) + (!empty($stoneOprCost[$orderId]) ? $stoneOprCost[$orderId]->actual_price : 0);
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
            DB::raw("COALESCE(i.ref_item,'others') as ref_item"),'c.extra_percent',
            DB::raw("ROUND((c.consumption * IFNULL(c.extra_percent,0)) / 100, 4) as extra_qty"),
            DB::raw("ROUND(((c.consumption * IFNULL(c.extra_percent,0)) / 100) + c.consumption, 4) as unit_consumption"),
            DB::raw("ROUND(
        CASE 
            WHEN i.ref_item = 'thread' AND c.size IS NOT NULL AND c.size > 0
                THEN (
                    (
                        (c.consumption * IFNULL(c.extra_percent, 0)) / 100
                    ) + c.consumption
                ) / c.size  * o.order_qty
            ELSE
                (
                    (
                        (c.consumption * IFNULL(c.extra_percent, 0)) / 100
                    ) + c.consumption
                ) * o.order_qty
        END
    ) AS costing_qty"),
            DB::raw("ROUND((((c.consumption * IFNULL(c.extra_percent,0)) / 100) + c.consumption) * c.precost_unit_price, 4) as total_price"),
            DB::raw("ROUND((CASE 
            WHEN i.ref_item = 'thread' AND c.size IS NOT NULL AND c.size > 0
                THEN (
                    (
                        (c.consumption * IFNULL(c.extra_percent, 0)) / 100
                    ) + c.consumption
                ) / c.size  * o.order_qty
            ELSE
                (
                    (
                        (c.consumption * IFNULL(c.extra_percent, 0)) / 100
                    ) + c.consumption
                ) * o.order_qty
        END)*c.precost_unit_price, 2) as costing_value"),
        DB::raw("c.post_value as actual_cost"),
        DB::raw("c.precost_value as precost_value")
        )
        ->get();

        $actualMaterialCosting = $preCostingData->keyBy('order_id');
       
        $bomIds = $preCostingData->pluck('bom_id')->toArray();

        $bom_wise_pi_data = DB::table('cm_pi_details')
        ->whereIn("mr_order_bom_costing_booking_id",$bomIds)
        ->where('pi_qty','>',0)
        ->selectRaw("mr_order_bom_costing_booking_id as bom_id,SUM(pi_qty) as pi_qty,SUM(pi_value) as pi_value,uom")
        ->groupBy('mr_order_bom_costing_booking_id')
        ->get()
        ->keyBy('bom_id');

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
        })->groupBy('group_key')->map(function($q){
            $order_info = $q->first();
            return (Object)[
                'order_id' => $order_info->order_id,
                'item'     => $order_info->ref_item,
                'costing_qty'     => $order_info->costing_qty,
                'costing_value'     => $order_info->costing_value,
                'costing_uom'     => $order_info->costing_uom,
                'pi_qty'     => $q->sum('pi_qty'),
                'pi_value'     => $q->sum('pi_value'),
                'pi_uom'     => $order_info->pi_uom,
                'actual_cost' => $q->sum('actual_cost'),
                'precost_value' => $q->sum('precost_value'),
            ];
        });


        $order_data =  $orderData->where('order_qty','>',0)->map(function($q) use ($sales_contract_data,$order_item_data,$wash_and_value_added_cost,$shiopment_data, $valueAddedCosts, $stoneOprCost, $actualCosts, $actualMaterialCosting){
            if($this->date_type == 'production')
            {
                $q->shipped_qty = $shiopment_data[$q->order_id]->shipped_qty ?? 0;
                $q->shipped_value = $shiopment_data[$q->order_id]->shipped_value ?? 0;
            }
            $q->agent_fob = $sales_contract_data[$q->order_id]->agent_fob ?? 0;
            $q->order_value =  number_format($q->agent_fob * $q->order_qty,2,'.','');
            $q->file_no = $sales_contract_data[$q->order_id]->file_no ?? null;
            $q->contract_no = $sales_contract_data[$q->order_id]->lc_contract_no ?? null;

            $q->main_fabric_costing_qty = $order_item_data[$q->order_id.'_fabric']->costing_qty ?? 0;
            $q->main_fabric_costing_value =  $order_item_data[$q->order_id.'_fabric']->costing_value ?? 0;
            $q->main_fabric_costing_uom =  $order_item_data[$q->order_id.'_fabric']->costing_uom ?? null;
            $q->main_fabric_pi_qty = $order_item_data[$q->order_id.'_fabric']->pi_qty ?? 0;
            $q->main_fabric_pi_value =  $order_item_data[$q->order_id.'_fabric']->pi_value ?? 0;
            $q->main_fabric_pi_uom =  $order_item_data[$q->order_id.'_fabric']->pi_uom ?? null;
            $q->main_fabric_used_qty = round(($q->main_fabric_pi_qty/$q->order_qty)*$q->shipped_qty);
            $q->main_fabric_used_value = round(($q->main_fabric_pi_value/$q->order_qty)*$q->shipped_qty);

            $q->pocketing_fabric_costing_qty = $order_item_data[$q->order_id.'_pocketing']->costing_qty ?? 0;
            $q->pocketing_fabric_costing_value =  $order_item_data[$q->order_id.'_pocketing']->costing_value ?? 0;
            $q->pocketing_fabric_costing_uom =  $order_item_data[$q->order_id.'_pocketing']->costing_uom ?? null;
            $q->pocketing_fabric_pi_qty = $order_item_data[$q->order_id.'_pocketing']->pi_qty ?? 0;
            $q->pocketing_fabric_pi_value =  $order_item_data[$q->order_id.'_pocketing']->pi_value ?? 0;
            $q->pocketing_fabric_pi_uom =  $order_item_data[$q->order_id.'_pocketing']->pi_uom ?? null;
            $q->pocketing_fabric_used_qty = round(($q->pocketing_fabric_pi_qty/$q->order_qty)*$q->shipped_qty);
            $q->pocketing_fabric_used_value = round(($q->pocketing_fabric_pi_value/$q->order_qty)*$q->shipped_qty);

            $q->interlining_fabric_costing_qty = $order_item_data[$q->order_id.'_interlining']->costing_qty ?? 0;
            $q->interlining_fabric_costing_value =  $order_item_data[$q->order_id.'_interlining']->costing_value ?? 0;
            $q->interlining_fabric_costing_uom =  $order_item_data[$q->order_id.'_interlining']->costing_uom ?? null;
            $q->interlining_fabric_pi_qty = $order_item_data[$q->order_id.'_interlining']->pi_qty ?? 0;
            $q->interlining_fabric_pi_value =  $order_item_data[$q->order_id.'_interlining']->pi_value ?? 0;
            $q->interlining_fabric_pi_uom =  $order_item_data[$q->order_id.'_interlining']->pi_uom ?? null;
            $q->interlining_fabric_used_qty = round(($q->interlining_fabric_pi_qty/$q->order_qty)*$q->shipped_qty);
            $q->interlining_fabric_used_value = round(($q->interlining_fabric_pi_value/$q->order_qty)*$q->shipped_qty);

            $q->zipper_acc_costing_qty = $order_item_data[$q->order_id.'_zipper']->costing_qty ?? 0;
            $q->zipper_acc_costing_value =  $order_item_data[$q->order_id.'_zipper']->costing_value ?? 0;
            $q->zipper_acc_costing_uom =  $order_item_data[$q->order_id.'_zipper']->costing_uom ?? null;
            $q->zipper_acc_pi_qty = $order_item_data[$q->order_id.'_zipper']->pi_qty ?? 0;
            $q->zipper_acc_pi_value =  $order_item_data[$q->order_id.'_zipper']->pi_value ?? 0;
            $q->zipper_acc_pi_uom =  $order_item_data[$q->order_id.'_zipper']->pi_uom ?? null;
            $q->zipper_acc_used_qty = round(($q->zipper_acc_pi_qty/$q->order_qty)*$q->shipped_qty);
            $q->zipper_acc_used_value = round(($q->zipper_acc_pi_value/$q->order_qty)*$q->shipped_qty);

            $q->thread_acc_costing_qty = $order_item_data[$q->order_id.'_thread']->costing_qty ?? 0;
            $q->thread_acc_costing_value =  $order_item_data[$q->order_id.'_thread']->costing_value ?? 0;
            $q->thread_acc_costing_uom =  $order_item_data[$q->order_id.'_thread']->costing_uom ?? null;
            $q->thread_acc_pi_qty = $order_item_data[$q->order_id.'_thread']->pi_qty ?? 0;
            $q->thread_acc_pi_value =  $order_item_data[$q->order_id.'_thread']->pi_value ?? 0;
            $q->thread_acc_pi_uom =  $order_item_data[$q->order_id.'_thread']->pi_uom ?? null;
            $q->thread_acc_used_qty = round(($q->thread_acc_pi_qty/$q->order_qty)*$q->shipped_qty);
            $q->thread_acc_used_value = round(($q->thread_acc_pi_value/$q->order_qty)*$q->shipped_qty);

            $q->button_acc_costing_qty = $order_item_data[$q->order_id.'_button']->costing_qty ?? 0;
            $q->button_acc_costing_value =  $order_item_data[$q->order_id.'_button']->costing_value ?? 0;
            $q->button_acc_costing_uom =  $order_item_data[$q->order_id.'_button']->costing_uom ?? null;
            $q->button_acc_pi_qty = $order_item_data[$q->order_id.'_button']->pi_qty ?? 0;
            $q->button_acc_pi_value =  $order_item_data[$q->order_id.'_button']->pi_value ?? 0;
            $q->button_acc_pi_uom =  $order_item_data[$q->order_id.'_button']->pi_uom ?? null;
            $q->button_acc_used_qty = round(($q->button_acc_pi_qty/$q->order_qty)*$q->shipped_qty);
            $q->button_acc_used_value = round(($q->button_acc_pi_value/$q->order_qty)*$q->shipped_qty);

            $q->label_acc_costing_qty = $order_item_data[$q->order_id.'_label']->costing_qty ?? 0;
            $q->label_acc_costing_value =  $order_item_data[$q->order_id.'_label']->costing_value ?? 0;
            $q->label_acc_costing_uom =  $order_item_data[$q->order_id.'_label']->costing_uom ?? null;
            $q->label_acc_pi_qty = $order_item_data[$q->order_id.'_label']->pi_qty ?? 0;
            $q->label_acc_pi_value =  $order_item_data[$q->order_id.'_label']->pi_value ?? 0;
            $q->label_acc_pi_uom =  $order_item_data[$q->order_id.'_label']->pi_uom ?? null;
            $q->label_acc_used_qty = round(($q->label_acc_pi_qty/$q->order_qty)*$q->shipped_qty);
            $q->label_acc_used_value = round(($q->label_acc_pi_value/$q->order_qty)*$q->shipped_qty);

            $q->others_acc_costing_qty = $order_item_data[$q->order_id.'_others']->costing_qty ?? 0;
            $q->others_acc_costing_value =  $order_item_data[$q->order_id.'_others']->costing_value ?? 0;
            $q->others_acc_costing_uom =  $order_item_data[$q->order_id.'_others']->costing_uom ?? null;
            $q->others_acc_pi_qty = $order_item_data[$q->order_id.'_others']->pi_qty ?? 0;
            $q->others_acc_pi_value =  $order_item_data[$q->order_id.'_others']->pi_value ?? 0;
            $q->others_acc_pi_uom =  $order_item_data[$q->order_id.'_others']->pi_uom ?? null;
            $q->others_acc_used_value = round(($q->others_acc_pi_value/$q->order_qty)*$q->shipped_qty);

            $q->total_fabric_costing_value = $q->main_fabric_costing_value + $q->pocketing_fabric_costing_value + $q->interlining_fabric_costing_value;
            $q->total_fabric_pi_value = $q->main_fabric_pi_value + $q->pocketing_fabric_pi_value + $q->interlining_fabric_pi_value;
            $q->total_fabric_used_value = $q->main_fabric_used_value + $q->pocketing_fabric_used_value + $q->interlining_fabric_used_value;

            $q->total_acc_costing_value = $q->zipper_acc_costing_value + $q->thread_acc_costing_value + $q->button_acc_costing_value + $q->label_acc_costing_value + $q->others_acc_costing_value;
            $q->total_acc_pi_value = $q->zipper_acc_pi_value + $q->thread_acc_pi_value + $q->button_acc_pi_value + $q->label_acc_pi_value + $q->others_acc_pi_value;
            $q->total_acc_used_value = $q->zipper_acc_used_value + $q->thread_acc_used_value + $q->button_acc_used_value + $q->label_acc_used_value + $q->others_acc_used_value;

            // $q->value_added_cost = number_format($q->order_qty * ($wash_and_value_added_cost[$q->order_id]->value_added_price ?? 0),2,'.','');
            
            $q->value_added_cost_unit = !empty($valueAddedCosts[$q->order_id]) ? $valueAddedCosts[$q->order_id] : 0;
            $q->value_added_cost = number_format($q->order_qty * $q->value_added_cost_unit,2,'.','');
            $q->total_wash_cost  = number_format($q->order_qty * ($wash_and_value_added_cost[$q->order_id]->wash_price ?? 0),2,'.','');

            
            $q->stone_cost_per_unit = !empty($stoneOprCost[$q->order_id]) ? $stoneOprCost[$q->order_id]->price : 0;
            $q->stone_cost = number_format($q->stone_cost_per_unit * $q->order_qty, 2, '.', '');

            $q->total_costing_value = $q->total_fabric_costing_value + $q->total_acc_costing_value + $q->value_added_cost + $q->total_wash_cost + $q->stone_cost;
            $q->total_pi_value = $q->total_fabric_pi_value + $q->total_acc_pi_value + $q->value_added_cost + $q->total_wash_cost + $q->stone_cost;

            $q->actual_unit_cost = $actualCosts[$q->order_id] ?? 0;
            // $q->actual_unit_cost += !empty($actualMaterialCosting[$q->order_id]) ? $actualMaterialCosting[$q->order_id]->actual_cost : 0;
            $q->actual_cost = ($q->actual_unit_cost * $q->order_qty) + !empty($actualMaterialCosting[$q->order_id]) ? ($actualMaterialCosting[$q->order_id]->actual_cost??0) : 0;
            
            $q->pre_costing_cm = $q->order_value - $q->total_costing_value;
            $q->pi_cm = $q->order_value - $q->total_pi_value;

            $q->actual_cm = $q->order_value - $q->actual_cost;

            $q->post_value_added_cost = number_format($q->shipped_qty * $q->value_added_cost_unit,2,'.','');
            $q->post_total_wash_cost  = number_format($q->shipped_qty * ($wash_and_value_added_cost[$q->order_id]->wash_price ?? 0),2,'.','');
            $q->post_stone_cost = number_format($q->stone_cost_per_unit * $q->shipped_qty, 2, '.', '');
            $q->total_used_value = $q->total_fabric_used_value + $q->total_acc_used_value + $q->post_value_added_cost + $q->post_total_wash_cost;
            $q->post_cost_cm = $q->shipped_value - $q->total_used_value;

            $q->fabric_precost_value = $order_item_data[$q->order_id.'_fabric']->precost_value ?? 0;
            $q->pocketing_precost_value = $order_item_data[$q->order_id.'_pocketing']->precost_value ?? 0;
            $q->interlining_precost_value = $order_item_data[$q->order_id.'_interlining']->precost_value ?? 0;
            $q->total_fabric_precost_value = $q->fabric_precost_value + $q->pocketing_precost_value + $q->interlining_precost_value;

            $q->zipper_precost_value = $order_item_data[$q->order_id.'_zipper']->precost_value ?? 0;
            $q->thread_precost_value = $order_item_data[$q->order_id.'_thread']->precost_value ?? 0;
            $q->button_precost_value = $order_item_data[$q->order_id.'_button']->precost_value ?? 0;
            $q->label_precost_value = $order_item_data[$q->order_id.'_label']->precost_value ?? 0;
            $q->others_precost_value = $order_item_data[$q->order_id.'_others']->precost_value ?? 0;
            $q->total_accessories_precost_value = $q->zipper_precost_value + $q->thread_precost_value + $q->button_precost_value + $q->label_precost_value + $q->others_precost_value;
            
            $q->precost_value_material_cost = $q->total_fabric_precost_value + $q->total_accessories_precost_value + $q->value_added_cost + $q->total_wash_cost + $q->stone_cost;

            $q->cm_precost_value = $q->order_value - $q->precost_value_material_cost;

            $q->fabric_actual_cost = $order_item_data[$q->order_id.'_fabric']->actual_cost ?? 0;
            $q->pocketing_actual_cost = $order_item_data[$q->order_id.'_pocketing']->actual_cost ?? 0;
            $q->interlining_actual_cost = $order_item_data[$q->order_id.'_interlining']->actual_cost ?? 0;
            $q->total_fabric_actual_cost = $q->fabric_actual_cost + $q->pocketing_actual_cost + $q->interlining_actual_cost;

            $q->zipper_actual_cost = $order_item_data[$q->order_id.'_zipper']->actual_cost ?? 0;
            $q->thread_actual_cost = $order_item_data[$q->order_id.'_thread']->actual_cost ?? 0;
            $q->button_actual_cost = $order_item_data[$q->order_id.'_button']->actual_cost ?? 0;
            $q->label_actual_cost = $order_item_data[$q->order_id.'_label']->actual_cost ?? 0;
            $q->others_actual_cost = $order_item_data[$q->order_id.'_others']->actual_cost ?? 0;
            $q->total_accessories_actual_cost = $q->zipper_actual_cost + $q->thread_actual_cost + $q->button_actual_cost + $q->label_actual_cost + $q->others_actual_cost;

            $q->actual_material_cost = $q->total_fabric_actual_cost + $q->total_accessories_actual_cost + $q->value_added_cost + $q->total_wash_cost + $q->stone_cost;

            $q->cm_actual = $q->order_value - $q->actual_material_cost;

            return $q;
        })->values();

        return $order_data;
        
    }


}
