<?php

namespace App\Http\Controllers\Merch;

use App\Exports\Merch\StyleBomExport;
use App\Exports\Merch\StyleCostingExport;
use App\Http\Controllers\Controller;
use App\Models\Merch\BomCosting;
use App\Models\Merch\BomOtherCosting;
use App\Models\Merch\Buyer;
use App\Models\Merch\CostTemplate;
use App\Models\Merch\CostTemplateCosting;
use App\Models\Merch\CostTemplateOpr;
use App\Models\Merch\CostTemplateSummary;
use App\Models\Merch\MrThreadBrand;
use App\Models\Merch\MrTnaAction;
use App\Models\Merch\OperationCost;
use App\Models\Merch\SampleStyle;
use App\Models\Merch\Season;
use App\Models\Merch\Style;
use App\Models\Merch\StyleSpecialMachine;
use App\Packages\QueryExtra\QueryExtra;
use App\Services\Merch\StyleService;
use App\User;
use DB;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\DataTables;

class StyleCostingController extends Controller
{
    protected $styleService;

    public function __construct(StyleService $styleService)
    {
        $this->styleService = $styleService;
    }

    public function show(Request $request, $id)
    {
        try {
            $input = $request->all();
            // dd($id);
            $data['id'] = $id;
            $style = Style::getStyleIdWiseStyleInfo($id, ['stl_id', 'mr_buyer_b_id', 'stl_type', 'stl_no', 'stl_product_name', 'stl_smv', 'bom_status', 'costing_status', 'stl_description', 'prd_type_id', 'costing_consumption']);
            if($style == null){
                toastr()->error("Style Not Found!");
                return back();
            }

            $buyer = buyer_by_id();
            $productType = product_type_by_id();
            $style->buyer_name = $buyer[$style->mr_buyer_b_id]->b_name??'';
            $style->product_type_name = $productType[$style->prd_type_id]->prd_type_name??'';
            $data['style'] = $style;

            if(isset($input['type_id']) && isset($input['type'])){
                if($input['type'] == 'style'){
                    $input['type_value'] = Style::getStyleIdWiseStyleSelectedInfo($input['type_id'], ['stl_id', 'stl_no']);
                }else{
                    $input['type_value'] = CostTemplate::getTemplateIdWiseTemplateInfo($input['type_id']);
                    $input['type_value']->type = 'quick';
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
            $costing_history = [];
            if(in_array($data['style']->costing_status, [2,3])){
                $costingHistory = DB::table("mr_common_approval as mca")
                    ->leftJoin("users as u", "mca.causer_id", "=", "u.id")
                    ->leftJoin("approval_process_details as apd", "mca.process_id", "=", "apd.id")
                    ->select("mca.*", "apd.label_name", "apd.serial", "apd.status as process_status", "apd.stage", "u.name as user_name")
                    ->where([
                        ["mca.subject_id", $id],
                        ["mca.approval_name", "style_costing"],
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
            $data['style']->costing_history = $costing_history;
            return view('merch.style_costing.create', compact('data', 'input'));
        } catch (\Exception $e) {
            $bug = $e->getMessage();
            toastr()->error($bug);
            return back();
        }
    }

    public function store(Request $request)
    {
        return $this->styleService->styleCostingStore($request);
    }

    public function sigleStyle(Request $request)
    {
        $data['type'] = 'error';
        $input = $request->all();
        // dd($input);
        try {
            $id = $request->stl_id;
            $parent_stl_id = $request->parent_stl_id??$request->stl_id;
            $getSupplier = supplier_by_id();
            $getArticle = article_by_id();
            $getUom = uom_by_id();
            $getColor = material_color_by_id();
            if($id != null){
                $value['style'] = Style::getStyleIdWiseStyleSelectedInfo($id, ['stl_id', 'stl_no']);
                $items = item_by_id();
                
                $getStyleBom = BomCosting::getStyleIdWiseStyleBOM($id);
                $getStyleBom = collect($getStyleBom)->map(function($q)use($items, $getSupplier, $getUom, $getArticle, $getColor, $input){
                    
                    if(isset($input['stl_status']) && $input['stl_status'] == 'ref'){
                        $q->id = null;
                    }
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
                    $q->ref_item = $items[$q->mr_cat_item_id]->ref_item??'';
                    $itemDepends = $items[$q->mr_cat_item_id]->dependent_on??0;
                    $q->depends_on = $q->depends_on??$itemDepends;
                    $q->supplier = $supplier;
                    $q->article = $article;
                    $q->color = $color;
                    $q->unit_of_measurement = $unitOfMeasuremant;
                    $extraQty = ($q->consumption * $q->extra_percent)/100;
                    $q->extra_qty = number_format((float)$extraQty, 4, '.', '');
                    $q->unit_consumption = number_format((float)$q->extra_qty + $q->consumption, 4, '.', '');
                    // $extraConsum = 
                    $q->total = number_format((float)($q->unit_consumption * $q->precost_unit_price), 4, '.', '');
                    if($q->item_name == 'Thread'){
                        $size = $q->size??0;
                        
                        if($size > 0){
                            $q->total = number_format((float)(($q->unit_consumption * $q->precost_unit_price) / (float)$size), 4, '.', '');
                        }
                    }
                    return $q;
                });
                
                $value['fabrics'] = collect($getStyleBom)->where('mcat_id', 1)->values();
                $value['trims'] = collect($getStyleBom)->whereNotIn('mcat_id', [1])->values();
                $spOperations = OperationCost::getStyleIdWiseSpOperationInfo($parent_stl_id, 2);

                $otherCosting = BomOtherCosting::getStyleIdWiseStyleOtherCosting($id);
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
            $to_summary['agent_fob'] = number_format((float)($otherCosting->agent_fob??0), 2, '.', '');
            $to_summary['buyer_fob'] = number_format((float)($otherCosting->buyer_fob??0), 4, '.', '');
            $to_summary['total_fob'] = $to_summary['agent_fob'];
            
            
            // $value['wash_types'] = wash_type_by_id();
            // $value['uom'] = collect($getUom)->values();
            $libOperation = collect(operation_by_id())->where('opr_type', 2);
            // $value['operation'] = collect($libOperation)->map(function($q)use($embelCost){
            //     $q->style_op_id = $embelCost[$q->opr_id]->style_op_id??'';
            //     $q->unit_price = $embelCost[$q->opr_id]->unit_price??0;
            //     $q->uom_name = $embelCost[$q->opr_id]->uom??'';
            //     return $q;
            // });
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

    public function sigleTemplate(Request $request)
    {
        $data['type'] = 'error';
        $input = $request->all();
        $id = $input['stl_id'];
        
        try {
            $getSupplier = supplier_by_id();
            $getArticle = article_by_id();
            $getUom = uom_by_id();
            $getOpr = operation_by_id();
            $getColor = material_color_by_id();
            if($id != null){
                $items = item_by_id();
                $getStyleBom = CostTemplateCosting::getTemplateIdWiseTemplateCosting($id);
                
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
                    $q->id = null;
                    $q->item_name = $items[$q->mr_cat_item_id]->item_name;
                    $q->supplier = $supplier;
                    $q->article = $article;
                    $q->color = $color;
                    $q->unit_of_measurement = $unitOfMeasuremant;
                    $extraQty = ($q->consumption * $q->extra_percent)/100;
                    $q->extra_qty = number_format((float)$extraQty, 4, '.', '');
                    $q->unit_consumption = number_format((float)$q->extra_qty + $q->consumption, 4, '.', '');
                    // $extraConsum = 
                    $q->total = number_format((float)($q->unit_consumption * $q->precost_unit_price), 4, '.', '');
                    unset($q->cost_tem_id);
                    return $q;
                });
                $value['fabrics'] = collect($getStyleBom)->where('mcat_id', 1)->values();
                $value['trims'] = collect($getStyleBom)->whereNotIn('mcat_id', [1])->values();
                $spOperations = CostTemplateOpr::getTemplateIdWiseSpOperationInfo($id, 2);
                $otherCosting = CostTemplateSummary::getTempIdWiseTempOtherCosting($id, 0);
                if($otherCosting->wash_cost > 0){
                    $opr = collect($getOpr)->where('opr_name', 'Wash')->first();
                    $oprPush = (object)[
                        'opr_id' => $opr->opr_id,
                        'uom' => null,
                        'opr_type' => $opr->opr_type,
                        'unit_price' => $otherCosting->wash_cost,
                    ];
                    $spOperations->push($oprPush);
                }
                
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
            $to_summary['agent_fob'] = number_format((float)($otherCosting->agent_fob??0), 2, '.', '');
            $to_summary['buyer_fob'] = number_format((float)($otherCosting->buyer_fob??0), 4, '.', '');
            $to_summary['total_fob'] = $to_summary['agent_fob'];
            
            
            // $value['wash_types'] = wash_type_by_id();
            $value['uom'] = collect($getUom)->values();
            $libOperation = collect($getOpr)->where('opr_type', 2);
            
            $value['operation'] = collect($spOperations)->map(function($q)use($libOperation){
                $q->opr_name = $libOperation[$q->opr_id]->opr_name??'';
                $q->style_op_id = $q->opr_id;
                $q->uom_name = $q->uom;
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
}
