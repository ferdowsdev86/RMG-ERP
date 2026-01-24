<?php

namespace App\Http\Controllers\Merch\Style;

use App\Models\Merch\Buyer;
use App\Models\Merch\Style;
use App\Models\Merch\Season;
use Illuminate\Http\Request;
use App\Models\Merch\BomCosting;
use Yajra\DataTables\DataTables;
use App\Models\Merch\MrTnaAction;
use App\Models\Merch\SampleStyle;
use App\Models\Merch\OperationCost;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\Merch\StyleBomExport;
use App\Models\Merch\BomOtherCosting;
use App\Packages\QueryExtra\QueryExtra;
use App\Exports\Merch\StyleCostingExport;
use App\Models\Merch\StyleSpecialMachine;
use DB;

class BomCostingController extends Controller
{
    public function show($id)
    {
        try {
            $uom = uom_by_id();
            $uomList  = collect($uom)->map(function($q){
                $p = (object)[];
                $p->id = $q->measurement_name;
                $p->text = $q->measurement_name;
                return $p;
            })->values();
            
            $style = Style::getStyleIdWiseStyleInfo($id, ['stl_id', 'mr_buyer_b_id', 'stl_type', 'stl_no', 'stl_product_name', 'stl_description', 'stl_smv', 'stl_img_link', 'stl_status', 'bom_status', 'costing_status']);

            if($style == null){
                toastr()->error("Style Not Found!");
                return back();
            }

            $getBuyer = buyer_by_id();
            $uom = collect($uom)->pluck('measurement_name','id');
            $getStyleBom = DB::table('mr_stl_bom_n_costing AS b')
                ->select('b.id', 'b.mr_material_category_mcat_id AS mcat_id', 'b.mr_cat_item_id', 'b.item_description', 'b.clr_id', 'b.size', 'b.mr_supplier_sup_id', 'b.mr_article_id', 'b.uom', 'b.consumption', 'b.extra_percent', DB::raw('(consumption/100)*extra_percent AS qty'), DB::raw('((consumption/100)*extra_percent)+consumption AS total'), 'b.sl','b.thread_brand', 'b.bom_term', 'b.precost_unit_price', 'b.precost_req_qty', 'b.precost_value')
                ->where('b.mr_style_stl_id', $id)
                ->orderBy('b.sl', 'asc')
                ->get();
            $getSupplier = array();
            $getArticle = array();
            $getItems = array();
            $groupStyleBom = collect($getStyleBom->toArray())->groupBy('mcat_id',true);
            
            if(count($getStyleBom) > 0){
                // get Supplier
                $getCat = array_keys($groupStyleBom->toArray());
                $supplierData = DB::table('mr_supplier')->where('status', 1);
                $supplierDataSql = $supplierData->toSql();
                $getSupplier = DB::table('mr_supplier_item_type AS si')
                ->select('s.sup_id', 's.sup_name', 'si.mcat_id')
                ->join(DB::raw('(' . $supplierDataSql. ') AS s'), function($join) use ($supplierData) {
                    $join->on('s.sup_id','si.mr_supplier_sup_id')->addBinding($supplierData->getBindings());
                })
                ->whereIn('si.mcat_id', $getCat)
                ->get()
                ->groupBy('mcat_id',true)
                ->toArray();

                $getItemSupplier = array_column($getStyleBom->toArray(), 'mr_supplier_sup_id');
                $getItemSup = array_unique($getItemSupplier);
                // get Article
                $getArticle = DB::table('mr_article')
                ->select('id', 'art_name', 'mr_supplier_sup_id')
                ->whereIn('mr_supplier_sup_id', $getItemSup)
                ->get()
                ->groupBy('mr_supplier_sup_id',true)
                ->toArray();

                // item
                $itemsId = array_column($getStyleBom->toArray(), 'mr_cat_item_id');
                $getItems = DB::table('mr_cat_item AS i')
                ->select('i.id','i.item_name','i.item_code')
                ->whereIn('i.id', $itemsId)
                ->get()
                ->keyBy('id')
                ->toArray();

                $uomData = DB::table('uom');
                $uomData_sql = $uomData->toSql();

                $getItemUom = DB::table('mr_cat_item_uom AS iu')
                ->select('u.id AS id', 'u.measurement_name AS text','iu.mr_cat_item_id')
                ->whereIn('iu.mr_cat_item_id', $itemsId)
                ->join(DB::raw('(' . $uomData_sql. ') AS u'), function($join) use ($uomData) {
                    $join->on('iu.uom_id','u.id')->addBinding($uomData->getBindings());
                })
                ->get()
                ->groupBy('mr_cat_item_id',true)
                ->toArray();
                // return $getItemUom;
                foreach ($getItems as $key => $item) {
                    if(isset($getItemUom[$item->id])){
                        $itemUom  = collect($getItemUom[$item->id])->pluck('text', 'id');
                        $item->uom = $itemUom;
                    }else{
                        $item->uom = $uom;
                    }
                }
            }
            // sample
            $samples = SampleStyle::getStyleIdWiseSampleName($id);
            $operations = OperationCost::getStyleIdWiseOperationCostName($id);
            $machines = StyleSpecialMachine::getStyleIdWiseSpMachineName($id);
            $getColor = DB::table("mr_material_color")->select('clr_id AS id', 'clr_name AS text')->get();
            $itemCategory = item_category_by_id();

            return view('merch.style_bom_costing.index', compact('id','getBuyer','style', 'uomList', 'samples', 'operations', 'machines', 'getColor', 'itemCategory', 'uom', 'groupStyleBom', 'getArticle', 'getSupplier', 'getItems'));
        } catch (\Exception $e) {
            $bug = $e->getMessage();
            toastr()->error($bug);
            return back();
        }
    }
}
