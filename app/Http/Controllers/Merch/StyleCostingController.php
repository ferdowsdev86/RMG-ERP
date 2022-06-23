<?php

namespace App\Http\Controllers\Merch;

use App\Exports\Merch\StyleBomExport;
use App\Exports\Merch\StyleCostingExport;
use App\Http\Controllers\Controller;
use App\Models\Merch\BomCosting;
use App\Models\Merch\BomOtherCosting;
use App\Models\Merch\Buyer;
use App\Models\Merch\CostTemplate;
use App\Models\Merch\MrTnaAction;
use App\Models\Merch\OperationCost;
use App\Models\Merch\SampleStyle;
use App\Models\Merch\Season;
use App\Models\Merch\Style;
use App\Models\Merch\StyleSpecialMachine;
use App\Packages\QueryExtra\QueryExtra;
use DB;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\DataTables;

class StyleCostingController extends Controller
{
    public function show(Request $request, $id)
    {
        try {
            $input = $request->all();
            $data['id'] = $id;
            if(isset($input['type_id']) && isset($input['type'])){
                if($input['type'] == 'style'){
                    $input['type_value'] = Style::getStyleIdWiseStyleInfo($input['type_id'], ['stl_id', 'stl_no']);
                }else{
                    $input['type_value'] = CostTemplate::getTemplateIdWiseTemplateInfo($input['type_id']);
                }
            }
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
                ->get();
            $data['getTrimsSupplier'] = DB::table('mr_supplier')
                ->select('sup_id AS id', 'sup_name AS text')
                ->whereIn('sup_id', $trimsSupplier)
                ->get();

            return view('merch.style_costing.create', compact('data', 'input'));
        } catch (\Exception $e) {
            $bug = $e->getMessage();
            toastr()->error($bug);
            return back();
        }
    }

    public function sigleStyle(Request $request)
    {
        $data['type'] = 'error';
        $input = $request->all();
        try {
            $id = $request->stl_id;
            $getSupplier = supplier_by_id();
            $getArticle = article_by_id();
            $getUom = uom_by_id();
            $getColor = material_color_by_id();
            if($id != null){
                $value['style'] = Style::getStyleIdWiseStyleInfo($id, ['stl_id', 'stl_no']);
                $items = item_by_id();
                $getStyleBom = BomCosting::getStyleIdWiseStyleBOM($id);
                $getStyleBom = collect($getStyleBom)->map(function($q)use($items, $getSupplier, $getUom, $getArticle, $getColor){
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
                    $q->item_name = $items[$q->mr_cat_item_id]->item_name;
                    $q->supplier = $supplier;
                    $q->article = $article;
                    $q->color = $color;
                    $q->unit_of_measurement = $unitOfMeasuremant;
                    $extraQty = ($q->consumption * $q->extra_percent)/100;
                    $q->extra_qty = number_format((float)$extraQty, 2, '.', '');
                    $q->unit_consumption = $q->extra_qty + $q->consumption;
                    $extraConsum = 
                    $q->total = number_format((float)($q->unit_consumption * ($q->precost_unit_price + $q->precost_fob + $q->precost_lc + $q->precost_freight)), 4, '.', '');
                    return $q;
                });
                
                $value['fabrics'] = collect($getStyleBom)->where('mcat_id', 1)->values();
                $value['trims'] = collect($getStyleBom)->whereNotIn('mcat_id', [1])->values();
                $spOperations = OperationCost::getStyleIdWiseOperationInfo($id, 2);

                $otherCosting = BomOtherCosting::getStyleIdWiseStyleOtherCosting($id);
                $commission['buyer_comission_percent'] = $otherCosting->buyer_comission_percent??0;
                $commission['agent_comission_percent'] = $otherCosting->agent_comission_percent??0;
            }else{
                $spOperations = [];
                $otherCosting = [];
                $value['fabrics'] = [];
                $value['trims'] = [];
                $summary['buyer_comission_percent'] = 0;
                $summary['agent_comission_percent'] = 0;
            }

            // summary costing
            $summary['fabric_bom'] = number_format((float)collect($value['fabrics'])->sum('total')??0, 4, '.', '');
            $summary['trims_bom'] = number_format((float)collect($value['trims'])->sum('total')??0, 4, '.', '');
            $embelCost = collect($spOperations)->keyBy('mr_operation_opr_id');

            $summary['testing_cost'] = number_format((float)($otherCosting->testing_cost??0), 4, '.', '');
            $summary['cm'] = number_format((float)($otherCosting->cm??0), 4, '.', '');
            $summary['commercial_cost'] = number_format((float)($otherCosting->commercial_cost??0), 4, '.', '');
            $summary['inspection_cost'] = number_format((float)($otherCosting->inspection_cost??0), 4, '.', '');
            $summary['freight_cost'] = number_format((float)($otherCosting->freight_cost??0), 4, '.', '');
            $summary['courier_cost'] = number_format((float)($otherCosting->courier_cost??0), 4, '.', '');
            $summary['certificate_cost'] = number_format((float)($otherCosting->certificate_cost??0), 4, '.', '');
            $summary['common_ho_cost'] = number_format((float)($otherCosting->common_ho_cost??0), 4, '.', '');
            $summary['tc_cost'] = number_format((float)($otherCosting->tc_cost??0), 4, '.', '');
            $summary['net_fob'] = number_format((float)($otherCosting->net_fob??0), 4, '.', '');
            $summary['agent_fob'] = number_format((float)($otherCosting->agent_fob??0), 4, '.', '');
            $summary['total_fob'] = $summary['agent_fob'];
            $commission['buyer_comission_percent'] = 0;
            $commission['agent_comission_percent'] = 0;
            
            // $value['wash_types'] = wash_type_by_id();
            $value['uom'] = collect($getUom)->values();
            $libOperation = collect(operation_by_id())->where('opr_type', 2)->values();
            $value['operation'] = collect($libOperation)->map(function($q)use($embelCost){
                $q->unit_price = $embelCost[$q->opr_id]->unit_price??0;
                return $q;
            });

            $data['type'] = 'success';
            $data['value'] = $value;
            $data['summary'] = $summary;
            $data['commission'] = $commission;
            
            return response()->json($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return $data;
        }
    }

    public function sigleTemplate(Request $request)
    {
        $input = $request->all();
        $templateId = $input['stl_id'];
        return $templateId;
    }
}
