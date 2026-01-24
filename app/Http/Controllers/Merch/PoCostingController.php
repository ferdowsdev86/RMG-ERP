<?php

namespace App\Http\Controllers\Merch;

use App\Http\Controllers\Controller;
use App\Models\Merch\MrPoBomOtherCosting;
use App\Models\Merch\MrPoOperationNCost;
use App\Models\Merch\MrThreadBrand;
use App\Models\Merch\OrderBomCostingBooking;
use App\Models\Merch\OrderBomOtherCosting;
use App\Models\Merch\OrderEntry;
use App\Models\Merch\PoBOM;
use App\Models\Merch\PurchaseOrder;
use App\Models\Merch\Style;
use App\Services\Merch\PoService;
use DB;
use Illuminate\Http\Request;

class PoCostingController extends Controller
{
    protected $poService;

    public function __construct(PoService $poService)
    {
        $this->poService = $poService;
    }

    public function show(Request $request, $id)
    {
        try {
            $data['id'] = $id;
            
            $data['po'] = PurchaseOrder::findOrFail($id);
            
            if ($data['po'] == null) {
                toastr()->error("PO Not Found!");
                return back();
            }

            $orderInfo = OrderEntry::getOrderIdWiseOrderInfo($data['po']['mr_order_entry_order_id'], ['order_id', 'costing_status','bom_status', 'mr_team_id', 'mr_buyer_b_id', 'order_code', 'order_qty', 'order_delivery_date', 'mr_style_stl_id', 'unit_id', 'mr_season_se_id', 'order_ref_no']);
            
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
            $orderInfo->style_info = Style::getStyleIdWiseStyleSelectedInfo($orderInfo->mr_style_stl_id, ['stl_no']);
            $data['order_info'] = $orderInfo;
            
            $data['getColor'] = DB::table("mr_material_color")->select('clr_id AS id', 'clr_name AS text')->get();
            $data['getUom'] = collect(uom_by_id())->values();
            $fabricSupplier = DB::table('mr_supplier_item_type')
                ->where('mcat_id', 1)
                ->pluck('mr_supplier_sup_id');
            $trimsSupplier = DB::table('mr_supplier_item_type')
                ->whereNotIn('mcat_id', [1])
                ->pluck('mr_supplier_sup_id');
            $data['getFabricSupplier'] = DB::table('mr_supplier')
                ->select('sup_id AS id', 'sup_name AS text')
                ->whereIn('sup_id', $fabricSupplier)
                ->where('status', 1)
                ->orderBy('sup_name', 'asc')
                ->get();
            $data['getTrimsSupplier'] = DB::table('mr_supplier')
                ->select('sup_id AS id', 'sup_name AS text')
                ->whereIn('sup_id', $trimsSupplier)
                ->where('status', 1)
                ->orderBy('sup_name', 'asc')
                ->get();
            $data['getThreadBrand'] = MrThreadBrand::orderBy('id', 'desc')->pluck('name')->toArray();
            return view('merch.po_costing.create', compact('data'));
        } catch (\Exception $e) {
            $bug = $e->getMessage();
            toastr()->error($bug);
            return back();
        }
    }

    public function siglePoCost(Request $request)
    {
        $data['type'] = 'error';
        $input = $request->all();
        $poQty = $request->po_qty??0;
        try {
            $id = $request->po_id;
            $getSupplier = supplier_by_id();
            $getArticle = article_by_id();
            $getUom = uom_by_id();
            $getColor = material_color_by_id();
            if($id != null){
                $items = item_by_id();
                
                $getPoCosting = PoBOM::getPoIdWisePoCostingInfo($id);
                // dd($getPoCosting);
                $getPoCosting = collect($getPoCosting)->map(function($q)use($items, $getSupplier, $getUom, $getArticle, $getColor, $poQty){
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
                    $q->garments_qty = ($q->garments_qty == null || $q->garments_qty == 0) ?$poQty:$q->garments_qty;
                    $q->required_qty = number_format((float)$q->unit_consumption * $q->garments_qty, 4, '.', '');
                    $q->total = number_format((float)($q->unit_consumption * $q->precost_unit_price), 4, '.', '');
                    $q->total_value = number_format((float)$q->precost_unit_price * $q->required_qty, 4, '.', '');
                    if($q->item_name == 'Thread'){
                        $size = $q->size??0;
                        if(isset($q->unit_of_measurement->measurement_name) && $q->unit_of_measurement->measurement_name == 'Cone' && $size > 0){
                            // $q->required_qty = number_format((float)(($q->garments_qty * $q->unit_consumption) / $size), 4, '.', '');
                            $q->required_qty = ceil(($q->garments_qty * $q->unit_consumption) / $size);
                        }
                        if($size > 0){
                            $q->total = number_format((float)(($q->unit_consumption * $q->precost_unit_price) / $size), 4, '.', '');
                        }
                        
                        $q->total_value = number_format((float)($q->precost_unit_price * $q->garments_qty), 4, '.', '');
                    }
                    return $q;
                });
                
                $value['fabrics'] = collect($getPoCosting)->where('mcat_id', 1)->values();
                $value['trims'] = collect($getPoCosting)->whereNotIn('mcat_id', [1])->values();
                $spOperations = MrPoOperationNCost::getPoIdWiseOperationInfo($id, 2);

                $otherCosting = MrPoBomOtherCosting::getOpIdWisePoOtherCosting($id);
                $order_summary = OrderBomOtherCosting::getOrderIdWiseOrderOtherCosting($request->order_id);

                $commission['buyer_comission_percent'] = $otherCosting->buyer_comission_percent??0;
                $commission['agent_comission_percent'] = $otherCosting->agent_comission_percent??0;
                // order costing
                $getOrderCosting = OrderBomCostingBooking::getOrderIdWiseOrderBOM($request->order_id);
                $getOrderCosting = collect($getOrderCosting)->map(function($q){
                    $p = (object)[];
                    $p->mcat_id = $q->mcat_id != 1?2:$q->mcat_id;
                    $extraQty = ($q->consumption * $q->extra_percent)/100;
                    $q->extra_qty = number_format((float)$extraQty, 4, '.', '');
                    $q->unit_consumption = number_format((float)$q->extra_qty + $q->consumption, 4, '.', '');
                    $p->total = number_format((float)($q->unit_consumption * $q->precost_unit_price), 4, '.', '');
                    return $p;
                });

                // dd($getOrderCosting);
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
            $order_summary = (array)$order_summary??[];
            $order_summary['fabric_bom'] = number_format((float)collect($getOrderCosting)->where('mcat_id', 1)->sum('total')??0, 4, '.', '');
            $order_summary['trims_bom'] = number_format((float)collect($getOrderCosting)->where('mcat_id', 2)->sum('total')??0, 4, '.', '');
            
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
            $to_summary['agent_fob'] = number_format((float)($otherCosting->agent_fob??0), 2, '.', '');
            $to_summary['buyer_fob'] = number_format((float)($otherCosting->buyer_fob??0), 4, '.', '');
            $to_summary['total_fob'] = $to_summary['agent_fob'];
            
            
            // $value['wash_types'] = wash_type_by_id();
            $value['uom'] = collect($getUom)->values();
            $libOperation = collect(operation_by_id())->where('opr_type', 2);
            
            $value['operation'] = collect($spOperations)->map(function($q)use($libOperation){
                $q->opr_name = $libOperation[$q->mr_operation_opr_id]->opr_name??'';
                $q->unit_price = $q->unit_price != ''?number_format((float)$q->unit_price, 4, '.', ''):0.000;
                return $q;
            });

            $data['type'] = 'success';
            $data['value'] = $value;
            $data['summary'] = $summary;
            $data['order_summary'] = $order_summary;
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
        return $this->poService->poCostingStore($request);
    }
}
