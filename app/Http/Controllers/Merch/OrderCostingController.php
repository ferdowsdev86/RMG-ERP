<?php

namespace App\Http\Controllers\Merch;

use App\Http\Controllers\Controller;
use App\Models\Merch\MrThreadBrand;
use App\Models\Merch\OrderBomCostingBooking;
use App\Models\Merch\OrderBomOtherCosting;
use App\Models\Merch\OrderEntry;
use App\Models\Merch\OrderOperationNCost;
use App\Models\Merch\Style;
use App\Services\Merch\OrderService;
use App\User;
use DB;
use Illuminate\Http\Request;

class OrderCostingController extends Controller
{
    protected $orderService;

    public function __construct(OrderService $orderService)
    {
        ini_set("zlib.output_compression", 1);
        $this->orderService = $orderService;
    }
    public function show(Request $request, $id)
    {
        try {
            $data['id'] = $id;
            $orderInfo = OrderEntry::getOrderIdWiseOrderInfo($id, ['order_id', 'costing_status','bom_status', 'mr_team_id', 'mr_buyer_b_id', 'order_code', 'order_qty', 'order_delivery_date', 'mr_style_stl_id', 'unit_id', 'mr_season_se_id', 'order_ref_no']);
            
            if($orderInfo == null){
                toastr()->error("Order Not Found!");
                return back();
            }
            $unit = unit_by_id();
            $buyer = buyer_by_id();
            $season = season_by_id();
            $orderInfo->unit_name = $unit[$orderInfo->unit_id]['hr_unit_name']??'';
            $orderInfo->buyer_name = $buyer[$orderInfo->mr_buyer_b_id]->b_name??'';
            $orderInfo->season_name = $season[$orderInfo->mr_season_se_id]->se_name??'';
            
            $orderInfo->style_info = Style::getStyleIdWiseStyleSelectedInfo($orderInfo->mr_style_stl_id, ['stl_no', 'stl_smv']);
            $data['order_info'] = $orderInfo;
            $cost_ediable = true;
            if(auth()->user()->hasRole('Data Entry')){
                $cost_ediable = false;
            }
            $data['order'] = (object)[
                'order_id' => $orderInfo->order_id,
                'costing_status' => $orderInfo->costing_status,
                'bom_status' => $orderInfo->bom_status,
                'mr_team_id' => $orderInfo->mr_team_id,
                'mr_buyer_b_id' => $orderInfo->mr_buyer_b_id,
                'order_qty' => $orderInfo->order_qty,
                'cost_ediable' => $cost_ediable
            ];
            $data['getColor'] = DB::table('mr_material_color')
                ->whereNotNull('clr_name')
                ->where('clr_name', '!=', '')
                ->distinct()
                ->select('clr_id AS id', 'clr_name AS text')
                ->get();
            $data['getUom'] = collect(uom_by_id())->values();
            $fabricSupplier = DB::table('mr_supplier_item_type')
                ->where('mcat_id', 1)
                ->pluck('mr_supplier_sup_id');
            $trimsSupplier = DB::table('mr_supplier_item_type')
                ->whereNotIn('mcat_id', [1])
                ->pluck('mr_supplier_sup_id');
            $data['getFabricSupplier'] = DB::table('mr_supplier')
                ->select('sup_id AS id', 'sup_name AS text')
                ->where('status', 1)
                ->whereIn('sup_id', $fabricSupplier)
                ->orderBy('sup_name', 'asc')
                ->get();
            $data['getTrimsSupplier'] = DB::table('mr_supplier')
                ->select('sup_id AS id', 'sup_name AS text')
                ->where('status', 1)
                ->whereIn('sup_id', $trimsSupplier)
                ->orderBy('sup_name', 'asc')
                ->get();
            $data['getThreadBrand'] = MrThreadBrand::orderBy('id', 'desc')->pluck('name')->toArray();
            // $data['commercial_status'] = DB::table('mr_purchase_order')
            //     ->where('mr_order_entry_order_id', $id)
            //     ->where('sent_commercial', 1)
            //     ->exists();
            $costing_history = [];
            if(in_array($data['order_info']->costing_status, [2,3])){
                $costingHistory = DB::table("mr_common_approval as mca")
                    ->leftJoin("users as u", "mca.causer_id", "=", "u.id")
                    ->leftJoin("approval_process_details as apd", "mca.process_id", "=", "apd.id")
                    ->select("mca.*", "apd.label_name", "apd.serial", "apd.status as process_status", "apd.stage", "u.name as user_name")
                    ->where([
                        ["mca.subject_id", $id],
                        ["mca.approval_name", "order_costing"],
                    ])
                    ->orderBy("mca.id", "desc")
                    ->get();
                if(count($costingHistory) > 0){
                    $costing_history[] = $costingHistory[0];
                }
                $costing_history = collect($costing_history)->map(function ($q) {
                    $p = (object)[];
                    $p->notified_users = "";
                    if (!empty($q->notified_id) && $q->status == 0) {
                        $notified_users = explode(",", $q->notified_id);
                        $users = User::whereIn("id", $notified_users)->get();
                        $users = collect($users)->pluck("name")->all();
                        $p->notified_users = implode(", ", $users);
                    }
                    $p->comment = $q->comment;
                    $p->status = $q->status;
                    $p->user_name = $q->user_name;
                    return $p;
                })->first();
            }
            $data['order_info']->costing_history = $costing_history;
            return view('merch.order_costing.create', compact('data'));
        } catch (\Exception $e) {
            $bug = $e->getMessage();
            toastr()->error($bug);
            return back();
        }
    }

    public function sigleOrder(Request $request)
    {
        $data['type'] = 'error';
        $input = $request->all();
        $orderQty = $request->order_qty??0;
        try {
            $id = $request->order_id;
            $getSupplier = supplier_by_id();
            $getArticle = article_by_id();
            $getUom = uom_by_id();
            $getColor = material_color_by_id();
            if($id != null){
                $items = item_by_id();
                $getOrderCosting = OrderBomCostingBooking::getOrderIdWiseOrderBOM($id);
                $getOrderCosting = collect($getOrderCosting)->map(function($q)use($items, $getSupplier, $getUom, $getArticle, $getColor, $orderQty){
                    $supplier = [];
                    if($q->mr_supplier_sup_id != null){
                        $supplier = (object)[];
                        $supplier->id = $q->mr_supplier_sup_id;
                        $supplier->text = $getSupplier[$q->mr_supplier_sup_id]->sup_name??'';
                    }
                    $article = [];
                    if($q->mr_article_id != null){
                        $article = (object)[];
                        $article->id = $q->mr_article_id;
                        $article->text = $getArticle[$q->mr_article_id]->art_name??'';
                    }
                    $unitOfMeasuremant = [];
                    if($q->uom != null){
                        $unitOfMeasuremant = (object)[];
                        $unitOfMeasuremant->id = collect($getUom)->where('measurement_name', $q->uom)->pluck('id')->first();
                        $unitOfMeasuremant->measurement_name = $q->uom;
                    }
                    $color = [];
                    if($q->clr_id != null){
                        $color = (object)[];
                        $color->id = $q->clr_id;
                        $color->text = $getColor[$q->clr_id]->clr_name??'';
                    }
                    $q->item_name = $items[$q->mr_cat_item_id]->item_name??'';
                    $q->supplier = $supplier;
                    $q->article = $article;
                    $q->color = $color;
                    $q->unit_of_measurement = $unitOfMeasuremant;
                    $extraQty = ($q->consumption * $q->extra_percent)/100;
                    $q->extra_qty = number_format((float)$extraQty, 4, '.', '');
                    $q->unit_consumption = number_format((float)$q->extra_qty + $q->consumption, 4, '.', '');
                    $q->garments_qty = ($q->garments_qty == null || $q->garments_qty == 0) ?$orderQty:$q->garments_qty;
                    $q->required_qty = number_format((float)$q->unit_consumption * $q->garments_qty, 4, '.', '');
                    $q->total = number_format((float)($q->unit_consumption * $q->precost_unit_price), 4, '.', '');
                    $q->total_value = number_format((float)$q->precost_unit_price * $q->required_qty, 4, '.', '');

                    if($q->item_name == 'Thread'){
                        $size = $q->size??0;
                        if(isset($q->unit_of_measurement->measurement_name) && $q->unit_of_measurement->measurement_name == 'Cone' && $size > 0){
                            // $q->required_qty = number_format((float)(($q->garments_qty * $q->unit_consumption) / $size), 4, '.', '');
                            // $q->required_qty = number_format((float)(($q->garments_qty * $q->unit_consumption) / $size), 4, '.', '');
                            $q->required_qty = ceil(($q->garments_qty * $q->unit_consumption) / (float)$size);
                            $q->total_value = number_format((float)($q->precost_unit_price * $q->required_qty), 4, '.', '');
                        }
                        if($size > 0){
                            $q->total = number_format((float)(($q->unit_consumption * $q->precost_unit_price) / (float)$size), 4, '.', '');
                        }
                    }
                    return $q;
                });
                
                $value['fabrics'] = collect($getOrderCosting)->where('mcat_id', 1)->values();
                $value['trims'] = collect($getOrderCosting)->whereNotIn('mcat_id', [1])->values();
                $spOperations = OrderOperationNCost::getOrderIdWiseOperation($id, 2);

                $otherCosting = OrderBomOtherCosting::getOrderIdWiseOrderOtherCosting($id);
                $commission['buyer_comission_percent'] = $otherCosting->buyer_comission_percent??0;
                $commission['agent_comission_percent'] = $otherCosting->agent_comission_percent??0;
            }else{
                $spOperations = [];
                $otherCosting = [];
                $value['fabrics'] = [];
                $value['trims'] = [];
                $commission['buyer_comission_percent'] = 0;
                $commission['agent_comission_percent'] = 0;
            }

            // summary costing
            $summary['fabric_bom'] = number_format((float)collect($value['fabrics'])->sum('total')??0, 4, '.', '');
            $summary['trims_bom'] = number_format((float)collect($value['trims'])->sum('total')??0, 4, '.', '');
            // $embelCost = collect($spOperations)->keyBy('mr_operation_opr_id');

            $summary['testing_cost'] = number_format((float)($otherCosting->testing_cost??0), 4, '.', '');
            $summary['cm'] = number_format((float)($otherCosting->cm??0), 4, '.', '');
            $summary['commercial_cost'] = number_format((float)($otherCosting->commercial_cost??0), 4, '.', '');
            $summary['inspection_cost'] = number_format((float)($otherCosting->inspection_cost??0), 4, '.', '');
            $summary['freight_cost'] = number_format((float)($otherCosting->freight_cost??0), 4, '.', '');
            $summary['courier_cost'] = number_format((float)($otherCosting->courier_cost??0), 4, '.', '');
            $summary['certificate_cost'] = number_format((float)($otherCosting->certificate_cost??0), 4, '.', '');
            $summary['common_ho_cost'] = number_format((float)($otherCosting->common_ho_cost??0), 4, '.', '');
            $summary['tc_cost'] = number_format((float)($otherCosting->tc_cost??0), 4, '.', '');
            $to_summary['net_fob'] = number_format((float)($otherCosting->net_fob??0), 4, '.', '');
            $to_summary['agent_fob'] = number_format((float)($otherCosting->agent_fob??0), 4, '.', '');
            $to_summary['buyer_fob'] = number_format((float)($otherCosting->buyer_fob??0), 4, '.', '');
            $to_summary['total_fob'] = $to_summary['agent_fob'];
            
            
            // $value['wash_types'] = wash_type_by_id();
            $value['uom'] = collect($getUom)->values();
            $libOperation = collect(operation_by_id())->where('opr_type', 2);
            
            $value['operation'] = collect($spOperations)->map(function($q)use($libOperation){
                $q->opr_name = $libOperation[$q->mr_operation_opr_id]->opr_name??'';
                $q->unit_price = $q->unit_price != ''?$q->unit_price:0;
                return $q;
            });

            $data['type'] = 'success';
            $data['value'] = $value;
            $data['summary'] = $summary;
            $data['to_summary'] = $to_summary;
            $data['commission'] = $commission;
            return response()->json($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return $data;
        }
    }

    public function store(Request $request)
    {
        return $this->orderService->orderCostingStore($request);
    }
}
