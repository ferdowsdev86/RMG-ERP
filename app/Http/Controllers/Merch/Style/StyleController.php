<?php

namespace App\Http\Controllers\Merch\Style;

use App\Http\Controllers\Controller;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Models\Merch\BomCosting;
use App\Models\Merch\BomOtherCosting;
use App\Models\Merch\Brand;
use App\Models\Merch\Buyer;
use App\Models\Merch\Country;
use App\Models\Merch\GarmentsType;
use App\Models\Merch\MaterialColor;
use App\Models\Merch\MrStyleColor;
use App\Models\Merch\MrTeam;
use App\Models\Merch\Operation;
use App\Models\Merch\OperationCost;
use App\Models\Merch\OrderEntry;
use App\Models\Merch\ProductSize;
use App\Models\Merch\ProductSizeGroup;
use App\Models\Merch\ProductType;
use App\Models\Merch\SampleStyle;
use App\Models\Merch\SampleType;
use App\Models\Merch\Season;
use App\Models\Merch\Spmachine;
use App\Models\Merch\StlWashType;
use App\Models\Merch\Style;
use App\Models\Merch\StyleCostApproval;
use App\Models\Merch\StyleImage;
use App\Models\Merch\StyleSizeGroup;
use App\Models\Merch\StyleSpecialMachine;
use App\Models\Merch\WashCategory;
use App\Models\Merch\WashType;
use App\Services\Merch\StyleService;
use App\Models\Merch\McatItem;
use App\Models\Merch\MrMaterialSubCategory;
use App\User;
use Auth;
use DB;
use DataTables;
use Illuminate\Http\Request;
use Image;
use Response;
use Validator, stdClass;
use Illuminate\Validation\Rule;
use App\Notifications\Merch\NotifyWithEmail;
use Rap2hpoutre\FastExcel\FastExcel;
use App\Models\Merch\StoneCategory;
use App\Models\Merch\StlStoneType;
class StyleController extends Controller
{
    protected $styleService;

    public function __construct(StyleService $styleService)
    {
        ini_set("zlib.output_compression", 1);
        $this->styleService = $styleService;
    }

    public function showForm()
    {
        // $d = $this->styleService->styleOrcSynUpdate();
        // $d = $this->styleService->styleOrcStore(7779);
        // return ($d);
        $data['color'] = collect(material_color_by_id())->map(function ($q) {
            if ($q->clr_addt_name != '') {
                $q->clr_name = $q->clr_name . '/' . $q->clr_addt_name;
            } else {
                $q->clr_name = $q->clr_name;
            }
            return $q;
        })->pluck('clr_name', 'clr_id')->toArray();

        $data["buyer"] = collect(buyer_by_id())
            ->pluck("b_name", "b_id")
            ->toArray();
        $data["productType"] = collect(product_type_by_id())->where('status', 1)->pluck(
            "prd_type_name",
            "prd_type_id"
        );
        $data["machine"] = collect(special_machine_by_id())->pluck(
            "spmachine_name",
            "spmachine_id"
        );
        $data["garmentsType"] = collect(garment_type_by_id())->where('status', 1)->pluck(
            "gmt_name",
            "gmt_id"
        );
        $data["country"] = collect(country_by_id())->pluck(
            "cnt_name",
            "cnt_name"
        );
        $data["brand"] = collect(brand_by_id())->pluck("br_name", "br_id");
        $data["sampleType"] = collect(sample_type_by_id())->pluck(
            "sample_name",
            "sample_id"
        );
        $data["operations"] = collect(operation_by_id())->where(
            "opr_name",
            "!=",
            "Heat Transfer"
        );
        $data["operationWiseSmv"] = collect(operation_by_id())
            ->where("opr_type", 2)
            ->pluck("opr_id");
        // $data['local_agent']   = collect(sample_type_by_id())->pluck('local_agent','b_id');
        $data["agents"] = collect(agents_by_id())
            ->pluck("agent_name", "id")
            ->toArray();
        $data["costingTemplate"] = DB::table("mr_cost_template")->pluck(
            "name",
            "id"
        );
        $data["mr_teams"] = collect(auth()->user()->user_team)->pluck(
            "team_name",
            "id"
        );
        $data['unit'] = unit_by_id()->whereIn('hr_unit_id', [1,2,3]);
        $data['user'] = auth()->user()->employee;

        // $mr_cat_items = MrMaterialSubCategory::with(['items'])->where('mcat_id', 6)->get();
        // $arr = [];
        // foreach($mr_cat_items as $mr_cat_item){
        //     $items = [];
        //     if(count($mr_cat_item->items) > 0){
        //         foreach($mr_cat_item->items as $item){
        //             $items[] = [
        //                 'id' => $item->id,
        //                 'name' => $item->item_name,
        //             ];
        //         }
        //         $arr[] = [
        //             'sub_cat_id' => $mr_cat_item->msubcat_id,
        //             'sub_cat' => $mr_cat_item->msubcat_name,
        //             'items' => $items
        //         ];
        //     }
        // }

        $data['stone_types'] =  DB::table('mr_cat_item as i')
        ->join('mr_material_sub_cat as sc', 'i.mr_material_sub_cat_id', '=', 'sc.msubcat_id')
        ->leftJoin('size_attributes as sa', 'i.size_attribute_id', '=', 'sa.id')
        ->leftJoin('color_attributes as ca', 'i.color_attribute_id', '=', 'ca.id')
        ->where('i.mcat_id', 6)
        ->where('i.active_status', 1)
        ->select([
            'i.id',
            DB::raw("CONCAT_WS(' ', sc.msubcat_name, i.item_name, sa.name, ca.name) as name"),
            'i.stock_uom_id as uom_id',
            'i.has_uom_conversion',
            'sc.msubcat_id',
            'sc.msubcat_name'
        ])
        ->get()->groupBy('msubcat_id')->map(function($q){
            $subCat = $q->first();
            return [
                'sub_cat_id' => $subCat->msubcat_id,
                'sub_cat' => $subCat->msubcat_name,
                'items' => $q->map(function($i){
                    return [
                        'id' => $i->id,
                        'name' => $i->name
                    ];
                })
            ];
        });
        return view("merch.style.style-create", $data);
    }

    public function buyerAgent(Request $request)
    {
        $buyerAgent = DB::table("mr_buyer_agent as a")
            ->leftJoin("mr_agents AS b", "b.id", "=", "a.agent_id")
            ->where("a.buyer_id", $request->b_id)
            ->pluck("b.agent_name", "b.id");
        return json_encode($buyerAgent);
    }

    function multiexplode($delimiters, $string)
    {
        $ready = str_replace($delimiters, $delimiters[0], $string);
        $launch = explode($delimiters[0], $ready);
        return $launch;
    }

    public function editForm($id)
    {
        $style = DB::table("mr_style AS s")
            ->select("s.*", "b.b_name", "b.b_id", "p.*")
            ->leftJoin("mr_buyer AS b", "b.b_id", "=", "s.mr_buyer_b_id")
            ->leftJoin(
                "mr_product_type AS p",
                "p.prd_type_id",
                "=",
                "s.prd_type_id"
            )
            ->leftJoin("mr_garment_type AS g", "g.gmt_id", "=", "s.gmt_id")
            ->where("s.stl_id", $id)
            ->first();
        $colors = collect(material_color_by_id())
            ->map(function ($q) {
                if ($q->clr_addt_name != "") {
                    $q->clr_name = $q->clr_name . "/" . $q->clr_addt_name;
                } else {
                    $q->clr_name = $q->clr_name;
                }
                return $q;
            })
            ->pluck("clr_name", "clr_id")
            ->toArray();
        $buyerList = collect(buyer_by_id())
            ->pluck("b_name", "b_id")
            ->toArray();
        $productType = product_type_by_id();
        $garmentsType = collect(garment_type_by_id())->where('prd_id', $style->prd_type_id);
        $ordStatus = DB::table("mr_order_entry")
            ->where("mr_style_stl_id", $id)
            ->exists();
        if ($ordStatus == false) {
            $productType = collect($productType)->where('status', 1);
            $garmentsType = collect($garmentsType)->where('status', 1);
        }
        $productType = collect($productType)->pluck("prd_type_name", "prd_type_id");
        $garmentsType = collect($garmentsType)->pluck("gmt_name", "gmt_id");

        $sampleType = collect(sample_type_by_id())->pluck(
            "sample_name",
            "sample_id"
        );
        $brand = collect(brand_by_id())->pluck("br_name", "br_id");
        $country = collect(country_by_id())->pluck("cnt_name", "cnt_name");
        $product = ProductSize::get();
        $sizegroup = ProductSize::pluck(
            "mr_product_pallete_name",
            "mr_product_size_group_id"
        );
        $buyer = Buyer::pluck("b_name", "b_id");
        $sizegroupList = ProductSizeGroup::pluck("size_grp_name", "id");
        $wash = WashType::pluck("wash_name", "id");
        $agents = collect(agents_by_id())
            ->pluck("agent_name", "id")
            ->toArray();
        $operations = collect(operation_by_id())->pluck("opr_name", "opr_id");
        $operationTypeWiseSmv = collect(operation_by_id())
            ->where("opr_type", 2)
            ->pluck("opr_id");

        $text = $style->techpack;
        $exploded = $this->multiexplode(["/", ".", "¿"], $text);
        // dd (count($exploded));
        if (count($exploded) == 1) {
            $uploaded_techpack = null;
        } else {
            $uploaded_techpack = $exploded[4] . "." . end($exploded);
        }

        $season = Season::where("b_id", "=", $style->b_id)->pluck(
            "se_name",
            "se_id"
        );

        // get style color
        $color = DB::table("mr_style_color")
            ->where("stl_id", $id)
            ->pluck("clr_id")
            ->toArray();

        // get samples id

        $samples = DB::table("mr_stl_sample AS ss")
            ->where("ss.stl_id", $id)
            ->pluck("sample_id")
            ->toArray();

        //get selected operation smv
        $smvWiseOperation = DB::table("mr_style_operation_smv AS a")
            ->where("mr_style_stl_id", $id)
            ->select([
                "a.id",
                "o.opr_id",
                "o.opr_name",
                "o.opr_type",
                "a.operation_smv",
            ])
            ->leftJoin("mr_operation AS o", "o.opr_id", "a.mr_operation_opr_id")
            ->get();
        $sewingSmvCollection = collect($smvWiseOperation);

        $sewingSmv = $sewingSmvCollection->where("opr_type", 1)->first();
        $otherSmv = $sewingSmvCollection->where("opr_type", 2);
        $operationSmv = collect($otherSmv)->pluck("operation_smv", "opr_id");

        // dd($sewingSmv);
        $selectedOpSmvData = view(
            "merch.common.get_selected_operation_smv",
            compact("smvWiseOperation")
        )->render();

        // get selected operation
        $operationList = Db::table("mr_style_operation_n_cost AS s")
            ->where("mr_style_stl_id", $id)
            ->select([
                "s.style_op_id",
                "o.opr_id",
                "o.opr_name",
                "o.opr_type",
                "o.image",
            ])
            ->leftJoin("mr_operation AS o", "o.opr_id", "s.mr_operation_opr_id")
            ->get();
        $selectedOpData = view(
            "merch.common.get_default_selected_operation",
            compact("operationList")
        )->render();

        $selectedOp = collect($operationList)
            ->pluck("opr_id")
            ->toArray();

        //Operation List Show in Modal
        $operationList = Operation::get();

        $operationData = view(
            "merch.common.get_operation",
            compact("operationList", "selectedOp")
        )->render();

        $machineList = special_machine_by_id();
        $spSelectedMachine = DB::table("mr_style_sp_machine")
            ->where("stl_id", $id)
            ->pluck("spmachine_id")
            ->toArray();

        $spSelectedMachineData = view(
            "merch.common.get_special_machine",
            compact("machineList", "spSelectedMachine")
        )->render();

        //wash modal
        $washCategoryList = WashCategory::get();
        $selectedWash = StlWashType::where("mr_style_stl_id", $id)
            ->pluck("mr_wash_type_id")
            ->toArray();

        $washData = view(
            "merch.common.get_wash_type",
            compact("washCategoryList", "selectedWash")
        )->render();

        // dd($washData);

        //Selected Wash Type Show
        $selectedWahsData = "";
        $selectedWashes = DB::table("mr_stl_wash_type AS s")
            ->leftJoin("mr_wash_type AS w", "w.id", "s.mr_wash_type_id")
            ->where("s.mr_style_stl_id", $id)
            ->select([
                "s.id",
                "s.mr_wash_type_id",
                "w.wash_name",
                "w.id as wash_id",
            ])
            ->get();
        $tr_end1 = 0;
        $selectedWahsData .= '<table class="table">';
        $selectedWahsData .= "<tbody>";
        // dd($selectedWashes);
        foreach ($selectedWashes as $k => $selW) {
            if (strlen((string) ($k / 3)) === 1) {
                $selectedWahsData .= "<tr>";
                $tr_end1 = $k + 2;
            }

            $selectedWahsData .=
                '<td style="border-bottom: 1px solid lightgray;">' .
                $selW->wash_name .
                "</td>";
            $selectedWahsData .=
                '<input class="washType" type="hidden" name="wash[]" value="' .
                $selW->mr_wash_type_id .
                '"></input>';

            if ($tr_end1 == 3 || $tr_end1 == 6 || $tr_end1 == 9) {
                $selectedWahsData .= "</tr>";
            }
        }
        $selectedWahsData .= "</tbody>";
        $selectedWahsData .= "</table>";

        //dd($selectedWahsData);exit;
        $StyleSizeGroups = DB::table("mr_stl_size_group AS s")
            ->where("s.mr_style_stl_id", $id)
            ->select(["p.id", "size_grp_name"])
            ->leftJoin(
                "mr_product_size_group AS p",
                "p.id",
                "s.mr_product_size_group_id"
            )
            ->get();

        //Size group list for modal
        $pdSizeList = DB::table("mr_product_type")->pluck(
            "prd_type_name",
            "prd_type_id"
        );
        //dd($style->prd_type_id);exit;
        // $sizegroupList = ProductSizeGroup::where("b_id", $style->b_id)
        //     ->where("size_grp_product_type", $pdSizeList[$style->prd_type_id])
        //     ->select("size_grp_name", "id")
        //     ->get();
        if(isset($pdSizeList[$style->prd_type_id])){
            $sizegroupList = ProductSizeGroup::where("b_id", $style->b_id)
            ->where("size_grp_product_type", $pdSizeList[$style->prd_type_id])
            ->select("size_grp_name", "id")
            ->get();
        }else{
            $sizegroupList = [];
        }

        $stl_sz_g = DB::table("mr_stl_size_group")
            ->where("mr_style_stl_id", $id)
            ->pluck("mr_product_size_group_id")
            ->toArray();

        $sizegroupListModal = '<div class="col-xs-12"><div class="checkbox">';

        foreach ($sizegroupList as $sgl) {
            if (in_array($sgl->id, $stl_sz_g)) {
                $sizegroupListModal .=
                    "<label class='col-sm-2' style='padding:0px;'>
          <input name='sizeGroups[]' type='checkbox' class='ace' value='" .
                    $sgl->id .
                    "' checked>
          <span class='lbl'>" .
                    $sgl->size_grp_name .
                    "</span>
          </label>";
            } else {
                $sizegroupListModal .=
                    "<label class='col-sm-2' style='padding:0px;'>
          <input name='sizeGroups[]' type='checkbox' class='ace' value='" .
                    $sgl->id .
                    "'>
          <span class='lbl'>" .
                    $sgl->size_grp_name .
                    "</span>
          </label>";
            }
        }
        $sizegroupListModal .= "</div></div>";

        //size group list show
        $sizeGroupDatatoShow = "";
        $j = 0;
        foreach ($StyleSizeGroups as $szs) {
            $dataRows = DB::table("mr_product_size")
                ->where("mr_product_size_group_id", $szs->id)
                ->get();
            $i = 0;
            $result =
                '<table class="table table-bordered" style="margin-bottom:0px;"><thead><tr><th colspan="5">' .
                $szs->size_grp_name .
                "</th></tr></thead><tbody>";
            foreach ($dataRows as $row) {
                if ($i == 0) {
                    $result .=
                        '<tr style="border-bottom: 1px solid lightgray;">';
                }

                $result .= "<td>" . $row->mr_product_pallete_name . "</td>";
                $i++;

                if ($i == 5) {
                    $i = 0;
                    $result .= "</tr>";
                }
            }
            if ($i != 0) {
                $result .= "</tr>";
            }

            $result .= "</tbody></table>";
            $result .=
                '<input type="hidden" name="prdsz_id[]" value="' .
                $szs->id .
                '"></input>';

            $sizeGroupDatatoShow .= $result;
        }

        //./size group show
        $sizegroupListModal = '<div class="col-xs-12"><div class="checkbox">';
        foreach ($sizegroupList as $sgl) {
            $sizeList = ProductSize::where(
                "mr_product_size_group_id",
                $sgl->id
            )->pluck("mr_product_pallete_name", "id");
            if (in_array($sgl->id, $stl_sz_g)) {
                $sizegroupListModal .=
                    "<label class='col-sm-2' style='padding:0px;'>
          <input name='sizeGroups[]' type='checkbox' class='ace' value='" .
                    $sgl->id .
                    "' checked>
          <span class='lbl'>" .
                    $sgl->size_grp_name .
                    "</span>";
            } else {
                $sizegroupListModal .=
                    "<label class='col-sm-2' style='padding:0px;'>
          <input name='sizeGroups[]' type='checkbox' class='ace' value='" .
                    $sgl->id .
                    "'>
          <span class='lbl'>" .
                    $sgl->size_grp_name .
                    "</span>";
            }
            if (count($sizeList) > 0) {
                $sizegroupListModal .= "<ul>";
                foreach ($sizeList as $k => $size) {
                    $sizegroupListModal .= "<li>$size</li>";
                }
                $sizegroupListModal .= "</ul>";
            }
            $sizegroupListModal .= "</label>";
        }
        $sizegroupListModal .= "</div></div>";

        //size group list show
        $sizeGroupDatatoShow = "";
        $j = 0;
        foreach ($StyleSizeGroups as $szs) {
            $dataRows = DB::table("mr_product_size")
                ->where("mr_product_size_group_id", $szs->id)
                ->get();
            $i = 0;
            $result =
                '<table class="table table-bordered" style="margin-bottom:0px;"><thead><tr><th colspan="5">' .
                $szs->size_grp_name .
                "</th></tr></thead><tbody>";
            foreach ($dataRows as $row) {
                if ($i == 0) {
                    $result .=
                        '<tr style="border-bottom: 1px solid lightgray;">';
                }

                $result .= "<td>" . $row->mr_product_pallete_name . "</td>";
                $i++;

                if ($i == 5) {
                    $i = 0;
                    $result .= "</tr>";
                }
            }
            if ($i != 0) {
                $result .= "</tr>";
            }

            $result .= "</tbody></table>";
            $result .=
                '<input type="hidden" name="prdsz_id[]" value="' .
                $szs->id .
                '"></input>';

            $sizeGroupDatatoShow .= $result;
        }

        //./size group show
        $stlsize = DB::table("mr_stl_size_group AS s")
            ->select("s.*", "p.id", "p.size_grp_name")
            ->leftJoin(
                "mr_product_size_group AS p",
                "p.id",
                "=",
                "s.mr_product_size_group_id"
            )
            ->where("s.mr_style_stl_id", $id)
            ->get();
        $stlwash = DB::table("mr_stl_wash_type AS sw")
            ->select("sw.*", "mw.id", "mw.wash_name")
            ->leftJoin("mr_wash_type AS mw", "mw.id", "=", "sw.mr_wash_type_id")
            ->where("sw.mr_style_stl_id", $id)
            ->get();

        $stlImageGallery = StyleImage::where("mr_stl_id", $id)->get();
        $mr_teams = MrTeam::where("mr_buyer_id", $style->mr_buyer_b_id)->pluck(
            "team_name",
            "id"
        );
        $unit = unit_by_id()->whereIn('hr_unit_id', [1,2,3]);
        $style_id = $id;

        $selectedStones = DB::table("mr_stl_stone_type AS s")
            ->leftJoin("mr_cat_item AS w", "w.id", "s.mr_cat_item_id")
            ->leftJoin("mr_material_sub_cat AS sub_cat", "sub_cat.msubcat_id", "w.mr_material_sub_cat_id")
            ->where("s.mr_style_stl_id", $id)
            ->select([
                "s.id",
                "s.mr_cat_item_id",
                "w.item_name as stone_name",
                "w.id as stone_id",
                'sub_cat.msubcat_name as sub_cat_name'
            ])
            ->get();

        $stone_types = DB::table('mr_cat_item as i')
        ->join('mr_material_sub_cat as sc', 'i.mr_material_sub_cat_id', '=', 'sc.msubcat_id')
        ->leftJoin('size_attributes as sa', 'i.size_attribute_id', '=', 'sa.id')
        ->leftJoin('color_attributes as ca', 'i.color_attribute_id', '=', 'ca.id')
        ->where('i.mcat_id', 6)
        ->where('i.active_status', 1)
        ->select([
            'i.id',
            DB::raw("CONCAT_WS(' ', sc.msubcat_name, i.item_name, sa.name, ca.name) as name"),
            'i.stock_uom_id as uom_id',
            'i.has_uom_conversion',
            'sc.msubcat_id',
            'sc.msubcat_name'
        ])
        ->get()->groupBy('msubcat_id')->map(function($q){
            $subCat = $q->first();
            return [
                'sub_cat_id' => $subCat->msubcat_id,
                'sub_cat' => $subCat->msubcat_name,
                'items' => $q->map(function($i){
                    return [
                        'id' => $i->id,
                        'name' => $i->name
                    ];
                })
            ];
        });

        // $mr_cat_items = MrMaterialSubCategory::with(['items'])->where('mcat_id', 6)->get();
        // $arr = [];
        // foreach($mr_cat_items as $mr_cat_item){
        //     $items = [];
        //     if(count($mr_cat_item->items) > 0){
        //         foreach($mr_cat_item->items as $item){
        //             $items[] = [
        //                 'id' => $item->id,
        //                 'name' => $item->item_name,
        //             ];
        //         }
        //         $arr[] = [
        //             'sub_cat_id' => $mr_cat_item->msubcat_id,
        //             'sub_cat' => $mr_cat_item->msubcat_name,
        //             'items' => $items
        //         ];
        //     }
        // }

        // $stone_types = $arr;
        return view(
            "merch.style.style-edit",
            compact(
                "buyerList",
                "agents",
                "country",
                "productType",
                "operationList",
                "machineList",
                "spSelectedMachine",
                "garmentsType",
                "sizegroupList",
                "sampleType",
                "buyer",
                "brand",
                "sizegroup",
                "stlsize",
                "wash",
                "stlwash",
                "season",
                "style",
                "stlImageGallery",
                "operationData",
                "selectedOpData",
                "spSelectedMachineData",
                "washData",
                "selectedWahsData",
                "sizeGroupDatatoShow",
                "sizegroupListModal",
                "sizeGroupDatatoShow",
                "style_id",
                "pdSizeList",
                "samples",
                "uploaded_techpack",
                "sewingSmv",
                "selectedOpSmvData",
                "operationTypeWiseSmv",
                "operationSmv",
                "mr_teams",
                "colors",
                "color",
                'ordStatus',
                'unit',
                'stone_types',
                'selectedStones'
            )
        );
    }

    //new style controller methods

    public function fetchWashGroup(Request $request)
    {
        $washCategoryList = WashCategory::get();
        $data =
            '<div class="col-sm-12 mb-3"><div class="checkbox"><div class="row">';
        if ($washCategoryList) {
            if (count($washCategoryList) > 0) {
                foreach ($washCategoryList as $key => $value) {
                    $data .=
                        "<label class='col-sm-3' style='padding:0px;'> <span class='lbl'> " .
                        $value->category_name .
                        "</span>";
                    if (count($value->mr_wash_type) > 0) {
                        $data .= '<ul class="pl-2">';
                        foreach ($value->mr_wash_type as $k => $wash) {
                            $checked = "";
                            if (!empty($request->checkedWash)) {
                                $checked =
                                    in_array(
                                        $wash->id,
                                        $request->checkedWash
                                    ) !== false
                                    ? 'checked="checked"'
                                    : "";
                            }
                            $washName = $wash->wash_name;
                            $data .= "<li style='list-style-type: none;'>";
                            $data .= "<label style='padding:0px;'>";
                            $data .=
                                "<input name='washType[]' type='checkbox' class='ace' value='" .
                                $wash->id .
                                "' " .
                                $checked .
                                ">";
                            $data .=
                                "<span class='lbl'> " . $washName . "</span>";
                            $data .= "</label>";
                            $data .= "</li>";
                        }
                        $data .= "</ul>";
                    }
                    $data .= "</label>";
                }
            } else {
                $data .=
                    '<div class="row"><h4 class="center" style="padding: 15px;">No Wash Group Found</h4></div>';
            }
            $data .= "</div></div></div>";
        } else {
            $data .=
                '<div class="row"><h4 class="center" style="padding: 15px;">No Wash Group Found</h4></div>';
        }
        return json_encode($data);
    }

    // ajax get size group
    public function fetchSizeGroup($buyer_id, $productType)
    {
        $typeName = collect(product_type_by_id())
            ->where("prd_type_id", $productType)
            ->first()->prd_type_name;

        $sizegroup = ProductSizeGroup::where("b_id", $buyer_id)
            ->where("size_grp_product_type", $typeName)
            ->get();

        $sizegroupList = collect($sizegroup)->pluck("size_grp_name", "id");
        $sizeId = collect($sizegroup)->pluck("id");

        $sizeList = ProductSize::whereIn("mr_product_size_group_id", $sizeId)
            ->get()
            ->groupBy("mr_product_size_group_id", true)
            ->map(function ($q) {
                return collect($q)
                    ->pluck("mr_product_pallete_name")
                    ->toArray();
            });

        $data = view(
            "merch.common.get_size_by_product",
            compact("sizegroupList", "sizeList")
        )->render();
        return Response::json($data);
    }

    // ajax get size group data
    public function fetchStyleSizeData($style_id)
    {
        $styleSizeGroup = DB::table('mr_stl_size_group as a')->leftJoin(
            'mr_product_size as b',
            'a.mr_product_size_group_id',
            'b.mr_product_size_group_id'
        )->where('a.mr_style_stl_id', $style_id)->select('b.*')->get();

        $data = view(
            "merch.common.get_style_size_group_data",
            compact("styleSizeGroup")
        )->render();
        return Response::json($data);
    }

    //Size group Modal Data
    public function getSzGrpModalData(Request $request)
    {
        $sizegroupList = ProductSizeGroup::where("b_id", $request->b_id)
            ->where("size_grp_product_type", $request->prd_type_id)
            ->pluck("size_grp_name", "id");
        //dd($sizegroupList);exit;
        $data = '<div class="col-xs-12"><div class="checkbox">';
        foreach ($sizegroupList as $key => $value) {
            $sizeList = ProductSize::where(
                "mr_product_size_group_id",
                $key
            )->pluck("mr_product_pallete_name", "id");
            $data .=
                "<label class='col-sm-2' style='padding:0px;'>
      <input name='sizeGroups[]' type='checkbox' class='ace' value='" .
                $key .
                "'>
      <span class='lbl'> " .
                $value .
                "</span>";
            if (count($sizeList) > 0) {
                $data .= "<ul>";
                foreach ($sizeList as $k => $size) {
                    $data .= "<li>$size</li>";
                }
                $data .= "</ul>";
            }
            $data .= "</label>";
        }
        $data .= "</div></div>";

        $operationList = Operation::where("opr_type", 1)->get();

        $oputput["moData"] = $data;
        $oputput["opData"] = view(
            "merch.common.get_default_selected_operation",
            compact("operationList")
        )->render();
        return $oputput;
    }

    //get size group details of selected size groups
    public function getSzGrpDetails(Request $request)
    {
        $oputput = "";
        $j = 0;
        foreach ($request->selected_sizes as $szs) {
            $dataRows = DB::table("mr_product_size")
                ->where("mr_product_size_group_id", $szs)
                ->get();
            $i = 0;
            $result =
                '<table class="table table-bordered" style="margin-bottom:0px;"><thead><tr><th colspan="5" style="text-align:center;">' .
                $request->names[$j++] .
                "</th></tr></thead><tbody>";
            foreach ($dataRows as $row) {
                if ($i == 0) {
                    $result .=
                        '<tr style="border-bottom: 1px solid lightgray;">';
                }

                $result .= "<td>" . $row->mr_product_pallete_name . "</td>";
                $i++;

                if ($i == 5) {
                    $i = 0;
                    $result .= "</tr>";
                }
            }
            if ($i != 0) {
                $result .= "</tr>";
            }

            $result .= "</tbody></table>";
            $result .=
                '<input type="hidden" name="prdsz_id[]" value="' .
                $szs .
                '" />';
            //$result.= '<input type="hidden" name="selected_sizes[]" value="'.$request->selected_sizes.'" />';

            $oputput .= $result;
        }
        return Response::json($oputput);
    }

    # Return product List
    public function productList(Request $request)
    {
        $list = "";
        $productTypeList = ProductType::orderBy("prd_type_id", "desc")->pluck(
            "prd_type_name",
            "prd_type_id"
        );
        foreach ($productTypeList as $key => $value) {
            $list .= "<option value=\"$key\">$value</option>";
        }

        return $list;
    }

    # Return Season List
    public function seasonList(Request $request)
    {
        // Season List Query
        $seasonlist = "";
        $seasons = Season::where("b_id", $request->b_id);

        if($request->foc_tracking){
            $seasons = $seasons->get(["se_name", "se_id"]);
            return $seasons;
        }
        
        $seasons = $seasons->pluck("se_name", "se_id");
        foreach ($seasons as $key => $value) {
            $seasonlist .= "<option value=\"$key\">$value</option>";
        }

        return $seasonlist;
    }

    # Return garment List on product select
    public function garmentsList(Request $request)
    {
        // Season List Query
        $garmentlist = "<option value=\"\">Select Garments Type </option>";
        $garments = GarmentsType::where('status', 1)->where("prd_id", $request->prd_id)->pluck(
            "gmt_name",
            "gmt_id"
        );
        foreach ($garments as $key => $value) {
            $garmentlist .= "<option value=\"$key\">$value</option>";
        }

        $latest = GarmentsType::where('status', 1)->orderBy("gmt_id", "desc")->first();

        return response()->json([
            "gmlist" => $garmentlist,
            "lastGm" => $latest->gmt_id,
        ]);
    }

    # Return Wash List
    public function washList(Request $request)
    {
        // Season List Query
        $washlist = "";
        $washs = WashType::orderBy("id", "desc")->pluck("wash_name", "id");
        foreach ($washs as $key => $value) {
            $washlist .=
                "<label class='col-sm-2' style='padding:0px;'>
      <input name='washType[]' type='checkbox' class='ace' value='" .
                $key .
                "'>
      <span class='lbl'>" .
                $value .
                "</span>
      </label>";
        }
        return $washlist;
    }

    public function fetchspecialmechines(Request $request)
    {
        $machineList = special_machine_by_id();
        $spSelectedMachine = $request->selected ?? [];

        $operationData = view(
            "merch.common.get_special_machine",
            compact("machineList", "spSelectedMachine")
        )->render();
        return Response::json($operationData);
        // return $machinelist;
    }

    # Size Group List
    public function sizegroupList(Request $request)
    {
        // Size Group List Query
        $sizelist = "";
        $sizes = ProductSizeGroup::orderBy("id", "desc")
            ->where("b_id", $request->buyer)
            ->pluck("size_grp_name", "id");
        foreach ($sizes as $key => $value) {
            $sizelist .= "<option value=\"$key\">$value/</option>";
        }
        //dd($sizelist);exit;
        return $sizelist;
    }

    # Buyer List
    public function buyerList()
    {
        // Size Group List Query
        $buyerList = "";
        $buyers = Buyer::orderBy("b_id", "desc")->pluck("b_name", "b_id");
        foreach ($buyers as $key => $value) {
            $buyerList .= "<option value=\"$key\">$value</option>";
        }
        return $buyerList;
    }

    # Return Sample and Season List by Buyer Type
    public function getSampleByBuyer(Request $request)
    {
        $list = "";
        if (!empty($request->b_id)) {
            // Sample List Query
            $sample = SampleType::where("b_id", $request->b_id)->get();

            foreach ($sample as $value) {
                $list .= "<label class='col-sm-6' style='padding:0px;'>
        <input name=\"mr_sample_style[]\" id=\"mr_sample_style\" type=\"checkbox\" class=\"ace\" value=\"$value->sample_id\">
        <span class=\"lbl\"> $value->sample_name</span>
        </label>
        ";
            }

            // Season List Query
            $seasonlist = "<option value=\"\">Select Season Name </option>";

            $seasons = Season::where("b_id", $request->b_id)->pluck(
                "se_name",
                "se_id"
            );
            foreach ($seasons as $key => $value) {
                $seasonlist .= "<option value=\"$key\">$value</option>";
            }

            // Size Group List Query
            $sizelist = "<option value=\"\">Select Size Group </option>";

            $sizegroups = ProductSizeGroup::where(
                "b_id",
                $request->b_id
            )->pluck("size_grp_name", "id");
            foreach ($sizegroups as $key => $value) {
                $sizelist .= "<option value=\"$key\">$value</option>";
            }

            //return $list;
            /* Json multiple variable return*/
            return response()->json([
                "samplelist" => $list,
                "selist" => $seasonlist,
                "sizelist" => $sizelist,
            ]);
        }
    }

    # store Style data
    public function store(Request $request)
    {
        $request->merge([
            "mr_buyer_b_id" => $request->b_id,
            "mr_season_se_id" => $request->se_id,
            "stl_type" => $request->stl_order_type,
        ]);

        $validator = Validator::make($request->all(), [
            // "stl_smv" => "required|max:20",
            "prd_type_id" => "required",
            "gmt_id" => "required",
            //"stl_no" => "required|max:30|unique:mr_style,stl_no,stl_type,mr_buyer_b_id,prd_type_id,mr_season_se_id,stl_year",
            'ie_unit' => 'required',
            // 'mr_team_id' => 'required'
        ]);

        if ($validator->fails()) {
            $failedRules = $validator->failed();

            if (isset($failedRules["stl_no"]["CompositeUnique"])) {
                toastr()->error(
                    "This value Buyer,Style Reference,Style Type, Product Type,Season already exists!"
                );
                return back()->withInput();
            } else {
                foreach ($validator->errors()->all() as $message) {
                    toastr()->error($message);
                }
                return redirect()
                    ->back()
                    ->withErrors($validator)
                    ->withInput();
            }
        } else {
            $chect_style_existency = Style::select('stl_no','mr_season_se_id','stl_year')
            ->where('stl_no', $request->stl_no)
            ->where('mr_season_se_id', $request->se_id)
            ->where('stl_year', $request->stl_year)
            ->exists();
            if($chect_style_existency){
                return back()
                    ->withInput()
                    ->with(
                        "error",
                        "This Style NO, Season, Year already exists!"
                    );
            }
        }

        try {

            $data = $this->styleService->styleStore($request);

            if ($data['type'] == 'success') {
                $data["btn_link"] = url("industrial_engineering/style/style_profile/" . $data['stl_id'] . "?view_type=ie_view");

                $data["subject"] = "New Style Create. $request->stl_no";
                $data['body'] = 'This is to inform you that a new Style No. <b>"' . $request->stl_no . '"</b> has been created by <b>' . auth()->user()->name . '</b>.';
                $users = User::with(['employee'])->permission("IE Notification for Style Created")->get();

                if (!$users->isEmpty()) {
                    foreach ($users as $user) {
                        if (isset($user->employee->as_unit_id) && $user->employee->as_unit_id == $request->ie_unit) {
                            $user->notify(
                                (new NotifyWithEmail($data))->delay(
                                    now()->addSeconds(2)
                                )
                            );
                        }
                    }
                }
                toastr()->success($data['message']);
                $stlId = $data['stl_id'];
                // return redirect("merch/style/style_list");
                return redirect("merch/style-costing/$stlId");
            } else {
                toastr()->error($data["message"]);
                return back()->withInput();
            }
        } catch (\Exception $e) {
            // DB::rollback();
            toastr()->error($e->getMessage());
            return back()->withInput();
        }
    }

    # show list
    public function showList()
    {
        $b_permissions = auth()
            ->user()
            ->buyer_permissions();
        $buyerList = DB::table("mr_buyer as b")
            ->whereIn("b.b_id", $b_permissions)
            ->pluck("b.b_name", "b.b_id")
            ->toArray();
        $seasonList = Season::pluck("se_name", "se_id");
        return view(
            "merch.style.style_list",
            compact("buyerList", "seasonList")
        );
    }

    public function showListNew()
    {
        return view("merch.style.style_list_new");
    }

    public function attributes()
    {
        $result['type'] = 'error';
        try {
            $data['seasonList'] = Season::pluck("se_name", "se_id");
            $data['product_list'] = collect(product_type_by_id())->pluck('prd_type_name', 'prd_type_id');
            $data['season_list'] = collect(season_by_id())->pluck('se_name', 'se_id');
            $data['buyer_list'] = collect(buyer_by_id())->pluck('b_shortname', 'b_id');
            $data['brand_list'] = collect(brand_by_id())->pluck('br_name', 'br_id');
            $data['style_fob'] = DB::table("mr_stl_bom_other_costing")->pluck("agent_fob", "mr_style_stl_id");
            $data['agents'] = collect(agents_by_id())->pluck('agent_name','id');

            $data['edit_style'] = auth()->user()->can("Edit Style");
            $data['place_to_order'] = auth()->user()->can("Place To Order");
            $data['style_costing'] = auth()->user()->can("Style Costing");
            $data['bom_generate'] = auth()->user()->can("BOM Generate");
            $data['style_view'] = auth()->user()->can("Style View");
            $data['style_unlock'] = auth()->user()->can("Style Unlock");
            $data['style_copy'] = auth()->user()->can("Style Copy");
            $data['style_bom_view'] = auth()->user()->can("Style BOM View");
            $data['style_profile'] = auth()->user()->can("Style Profile");
            $data['order_list'] = auth()->user()->can("Order List");
            $result['values'] = $data;
            $result['type'] = 'success';
        } catch (\Exception $e) {
            $result['message'] = $e->getMessage();
        }
        return response()->json($result);
    }

    # get data
    public function getData()
    {
        $getBuyer = buyer_by_id();
        $getSeason = season_by_id();
        $getBrand = brand_by_id();

        $getProductType = product_type_by_id();
        $getAgents = agents_by_id();

        $edit_style = auth()->user()->can("Edit Style");
        $place_to_order = auth()->user()->can("Place To Order");
        $style_costing = auth()->user()->can("Style Costing");
        $bom_generate = auth()->user()->can("BOM Generate");
        $style_view = auth()->user()->can("Style View");
        $style_unlock = auth()->user()->can("Style Unlock");
        $style_copy = auth()->user()->can("Style Copy");
        $style_bom_view = auth()->user()->can("Style BOM View");
        $style_profile = auth()->user()->can("Style Profile");
        $order_list = auth()->user()->can("Order List");

        $data = Style::getStyleInfo([
            "stl_id",
            "stl_type",
            "prd_type_id",
            "stl_img_link",
            "mr_buyer_b_id",
            "mr_brand_br_id",
            "prd_type_id",
            "stl_no",
            "stl_product_name",
            "stl_smv",
            "mr_season_se_id",
            "stl_year",
            "bom_status",
            "costing_status",
            "local_agent",
        ]);
        $stlIds = collect($data)->pluck("stl_id");
        $styleFOB = DB::table("mr_stl_bom_other_costing")
            ->whereIn("mr_style_stl_id", $stlIds)
            ->pluck("agent_fob", "mr_style_stl_id");
        $styleOrder = DB::table("mr_order_entry")
            ->whereIn("mr_style_stl_id", $stlIds)
            ->pluck("order_id", "mr_style_stl_id");
        $styleEditFlag = auth()
            ->user()
            ->can("Edit Style")
            ? 1
            : 0;
        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn("status_color", " ")
            ->editColumn("stl_img_link", function ($data) {
                $imageUrl = style_picture($data);
                return '<img src="' .
                    asset($imageUrl) .
                    '" width="30" height="40">';
            })

            ->editColumn("b_name", function ($data) use ($getBuyer) {
                return $getBuyer[$data->mr_buyer_b_id]->b_shortname ?? "";
            })
            ->editColumn("br_name", function ($data) use ($getBrand) {
                return $getBrand[$data->mr_brand_br_id]->br_name ?? "";
            })
            ->editColumn("prd_type_name", function ($data) use (
                $getProductType
            ) {
                return $getProductType[$data->prd_type_id]->prd_type_name ?? "";
            })
            ->editColumn("se_name", function ($data) use ($getSeason) {
                return $getSeason[$data->mr_season_se_id]->se_name??"" .
                    "-" .
                    $data->stl_year ??
                    "";
                // return $getSeason[$data->mr_season_se_id]->se_name??'';
            })
            ->editColumn("agent_fob", function ($data) use ($styleFOB) {
                return $styleFOB[$data->stl_id] ?? 0;
            })
            ->editColumn("agent_name", function ($data) use ($getAgents) {
                return $getAgents[$data->local_agent]->agent_name ?? "";
            })
            ->editColumn("status_color", function ($data) {
                $backgroundColor = "";
                if ($data->bom_status == 1 && $data->costing_status == 2) {
                    $backgroundColor = "bg-warning";
                } elseif (
                    $data->bom_status == 1 &&
                    $data->costing_status == 1
                ) {
                    $backgroundColor = "bg-success";
                } elseif (
                    $data->bom_status == 1 &&
                    $data->costing_status == 3
                ) {
                    $backgroundColor = "bg-danger";
                } else {
                    $backgroundColor = "bg-primary";
                }
                return $backgroundColor;
            })

            ->editColumn("status", function ($data) {
                $styleStatus = "pending";
                if($data->stl_smv == 0){
                    return '<a style="color:white !important"> IE Incomplete</a>';
                }
                $backgroundColor = "";
                if ($data->bom_status == 1 && $data->costing_status == 2) {
                    $styleStatus = "Approval Process";
                    $backgroundColor = "bg-warning";
                } elseif (
                    $data->bom_status == 1 &&
                    $data->costing_status == 1
                ) {
                    $styleStatus = "Costing Approved";
                    $backgroundColor = "bg-success";
                } elseif (
                    $data->bom_status == 1 &&
                    $data->costing_status == 3
                ) {
                    $styleStatus = "Costing Rejected";
                    $backgroundColor = "bg-danger";
                } else {
                    $styleStatus = "Incomplete";
                    $backgroundColor = "bg-primary";
                }
                return $html =
                    '<a href="javascript::void(0);" style="color:white !important" onClick="showCostingApprovalHistory(' .
                    $data->stl_id .
                    ')">' .
                    $styleStatus .
                    "</a>";
            })

            ->editColumn("action", function ($data) use (
                $styleOrder,
                $styleEditFlag,
                $edit_style,
                $place_to_order,
                $style_costing,
                $bom_generate,
                $style_view,
                $style_unlock,
                $style_copy,
                $style_bom_view,
                $style_profile,
                $order_list

            ) {
                $return = "<center><div class=\"btn-group \">
                <a type=\"button\" class=\" dropdown-toggle\" data-toggle=\"dropdown\" aria-haspopup=\"true\" aria-expanded=\"false\" title=\"Action\"><i class=\"las la-cog action-icon-group\"></i></a>";
                $return .= "<div class=\"dropdown-menu text-center\">";

                if (($styleEditFlag == 1 || in_array($data->costing_status, [0, 3])) && $edit_style) {
                    $return .=
                        "<a href=" .
                        url("merch/style/edit/" . $data->stl_id) .
                        " class=\"dropdown-item btn btn-sm btn-dropdown-icon btn-secondary\" data-toggle=\"tooltip\" title=\"Edit Style\"><i class=\"ace-icon fa fa-pencil icon-color-edit bigger-120\"></i></a>";
                }
                if ($style_copy) {
                    $return .= "<a class=\"dropdown-item btn btn-sm btn-dropdown-icon text-white\" data-toggle=\"tooltip\" title=\"Style Copy\" href='style_copy_search?style_no=$data->stl_id'><i class=\"ace-icon fa fa-copy bigger-120 icon-color-edit\"></i></a>";
                }

                // process to order
                // if (($data->bom_status == 1) && ($data->costing_status == 1) && $place_to_order && isset($data->stl_smv) && $data->stl_smv != 0) {
                if (($data->bom_status == 1) && ($data->costing_status == 1) && $place_to_order) {
                    $return .=
                        '<a href="' .
                        url("merch/orders/create?stl_id=" . $data->stl_id) .
                        '" class="dropdown-item btn-dropdown-icon btn btn-sm" data-toggle="tooltip" title="Process To Order"><i class="ace-icon fa fa-cart-plus icon-color-orderTOpo"></i></a>';
                }
                if ($style_costing && $data->stl_smv > 0) {
                    $return .=
                        '<a href="' .
                        url("merch/style-costing/" . $data->stl_id) .
                        '" class="dropdown-item btn btn-sm btn-dropdown-icon text-white " data-toggle="tooltip" title="Style Details Costing">
                    <i class="las la-dollar-sign icon-action"></i>
                </a>';
                }

                //Bom
                if ($bom_generate) {
                    $return .=
                        '<a href="' .
                        url("merch/style/bom-single-view/" . $data->stl_id) .
                        '" class="dropdown-item btn-dropdown-icon btn btn-sm text-white" data-toggle="tooltip" title="BOM Generate"><i class="las la-file-invoice icon-action"></i></a>';
                }
                if ($style_view) {
                    $return .=
                        '<a href="' .
                        url("merch/style/style_profile/" . $data->stl_id) .
                        '" class="dropdown-item btn-dropdown-icon btn btn-sm text-white " data-toggle="tooltip" title="View Style"><i class="las la-eye icon-action"></i></a>';
                }

                if (($data->costing_status == 1) && ($style_unlock)) {
                    // if (($data->costing_status == 1)) {
                    $return .= "<a class=\"dropdown-item btn btn-sm btn-dropdown-icon text-white\" data-toggle=\"tooltip\" title=\"Unlock Style\" onClick='showUnlockStyleModal($data->stl_id)'>
                    <center>
                    <i class=\"ace-icon fa fa-lock bigger-120 icon-color-edit\"></i>
                    </center>
                      </a>";
                }
                $return .= "</div></div></center>";

                return $return;
            })

            ->addColumn("hidden_action", function ($data) use (
                $styleOrder,
                $styleEditFlag,
                $edit_style,
                $place_to_order,
                $style_costing,
                $bom_generate,
                $style_view,
                $style_unlock,
                $style_copy,
                $style_bom_view,
                $style_profile,
                $order_list
            ) {
                $return = "";
                $editClass = "disabled-color";
                $editDisble = "disabled";
                if (
                    $styleEditFlag == 1 ||
                    in_array($data->costing_status, [0, 3])
                ) {
                    $editClass = "";
                    $editDisble = "";
                }
                if ($edit_style) {
                    $return .=
                        '<a href="' .
                        url("merch/style/edit/$data->stl_id") .
                        '" class="dropdown-item btn btn-md iq-header popover-text ' .
                        $editClass .
                        '"' .
                        $editDisble .
                        '><i class="ace-icon fa fa-pencil icon-color-edit bigger-120"></i>  Style Edit</a>';
                }
                $copyClass = "";
                $copyDisble = "";
                /*if (!isset($styleOrder[$data->stl_id])) {
                    $copyClass = "disabled-color";
                    $copyDisble = "disabled";
                }*/
                if ($style_copy) {
                    $return .=
                        '<a href="' .
                        url(
                            "merch/style/style_copy_search?style_no=$data->stl_id"
                        ) .
                        '" class="dropdown-item btn btn-md iq-header popover-text ' .
                        $copyClass .
                        '"' .
                        $copyDisble .
                        '><i class="ace-icon fa fa-copy icon-color-edit bigger-120"></i>  Style Copy</a>';
                }

                $ordClass = "disabled-color";
                $ordDisble = "disabled";
                if ($data->bom_status == 1 && $data->costing_status == 1) {
                    $ordClass = "";
                    $ordDisble = "";
                }
                if ($place_to_order) {
                    $return .=
                        '<a href="' .
                        url("merch/orders/create?stl_id=$data->stl_id") .
                        '" class="dropdown-item btn btn-md iq-header popover-text ' .
                        $ordClass .
                        '"' .
                        $ordDisble .
                        '><i class="ace-icon fa fa-cart-plus icon-color-edit bigger-120"></i>  Place To Order</a>';
                }
                $costClass = "disabled-color";
                $costDisble = "disabled";
                if ($style_costing) {
                    $costClass = "";
                    $costDisble = "";
                }
                $return .= '<a href="' .url("merch/style-costing/$data->stl_id") .'" class="dropdown-item btn btn-md iq-header popover-text '.$costClass.'" '.$costDisble.'><i class="las la-dollar-sign icon-action"></i> Style Costing</a>';
                if ($style_bom_view) {
                    $return .=
                        '<a href="' .
                        url("merch/style/bom-single-view/$data->stl_id") .
                        '" class="dropdown-item btn btn-md iq-header popover-text"><i class="las la-file-invoice icon-action"></i> Style BOM View</a>';
                }
                if ($style_profile) {
                    $return .=
                        '<a href="' .
                        url("merch/style/style_profile/$data->stl_id") .
                        '" class="dropdown-item btn btn-md iq-header popover-text"><i class="las la-eye icon-action"></i> Style Profile</a>';
                }

                $editClass = "disabled-color";
                $editDisble = "disabled";
                if (isset($styleOrder[$data->stl_id])) {
                    $editClass = "";
                    $editDisble = "";
                }
                if ($order_list) {
                    $return .=
                        '<a href="#" data-type="Order List" data-stlid="' .
                        $data->stl_id .
                        '" class="dropdown-item btn btn-md iq-header popover-text add-new ' .
                        $editClass .
                        '"' .
                        $editDisble .
                        '><i class="ace-icon fa fa-list icon-color-edit bigger-120"></i>  Order List</a>';
                }

                $unlClass = "disabled-color";
                $unlDisble = "disabled";
                if ($data->costing_status == 1) {
                    $unlClass = "";
                    $unlDisble = "";
                }
                if ($style_unlock) {

                    $return .=
                        '<a class="dropdown-item btn btn-md popover-text ' .
                        $unlClass .
                        '"' .
                        $unlDisble .
                        ' onClick="showUnlockStyleModal(' .
                        $data->stl_id .
                        ')"><i class="ace-icon fa fa-lock icon-color-edit bigger-120"></i> Style Unlock</a>';
                }
                return $return;
            })

            ->rawColumns([
                "stl_img_link",
                "se_name",
                "b_name",
                "stl_no",
                "status",
                "action",
                "hidden_action",
            ])
            ->make(true);
    }

    public function getDataNew(Request $request)
    {
        $query = DB::table('mr_style')
        ->select(
            'stl_img_link',
            'prd_type_id',
            'stl_no',
            'mr_season_se_id',
            'mr_buyer_b_id',
            'mr_brand_br_id',
            'stl_product_name',
            'stl_smv',
            'stl_id',
            'local_agent',
            'bom_status',
            'costing_status',
            'stl_status','ie_status',
            'thread_library_status',
            'techpack',
            'costing_consumption'
        )
        // ->where('mr_season_se_id', '!=', 1)
        ->where('wash_recipe_status', 0)
        ->when($request->filled('search'), function ($q) use ($request) {
            $value = trim($request->search);
            if (!empty($value)) {
                $q->where('stl_no', 'like', "%{$value}%");
            }
        })
        ->when($request->filled('filter'), function ($q) use ($request) {
            $filter = json_decode($request->filter, true);
            if ($filter) {
                foreach ($filter as $name => $value) {
                    $value = trim($value);
                    if (!empty($value)) {
                        switch ($name) {
                            case 'costing_status':
                                if($value == 'IE Incomplete'){
                                    $q->where('stl_smv', 0);
                                } else if($value == 'Approval Process'){
                                    $q->where('bom_status', 1)->where('costing_status', 2);
                                } else if($value == 'Costing Approved'){
                                    $q->where('bom_status', 1)->where('costing_status', 1);
                                } else if($value == 'Costing Rejected'){
                                    $q->where('bom_status', 1)->where('costing_status', 3);
                                } else if($value == 'Incomplete'){
                                    $q->where('bom_status', 0)->where('costing_status', 0);
                                } else if($value == 'Pending'){
                                    $q->where('bom_status', '>', 1)->where('costing_status','>', 3);
                                }
                                break;
                            case 'costing_consumption':
                                if($value == 'complete'){
                                    $q->whereNotNull('costing_consumption');
                                } else {
                                    $q->whereNull('costing_consumption');
                                }
                                break;
                            case 'thread_library_status':
                                if($value == 'Complete'){
                                    $q->where('thread_library_status', 2);
                                } else if($value == 'Sent'){
                                    $q->where('thread_library_status', 1);
                                } else if($value == 'Resent'){
                                    $q->where('thread_library_status', 3);
                                } else if($value == 'Pending'){
                                    $q->where('thread_library_status', 0);
                                }
                                break;
                            case 'stl_no':
                                $q->where('stl_no', 'like', "%{$value}%");
                                break;
                            case 'mr_buyer_b_id':
                                $buyerList = collect(buyer_by_id())->pluck('b_shortname', 'b_id');
                                $filteredBuyerIds = $buyerList->filter(function ($shortname) use ($value) {
                                    return stripos($shortname, $value) !== false;
                                })->keys()->toArray();
                                $q->whereIn('mr_buyer_b_id', $filteredBuyerIds);
                                break;
                            case 'mr_brand_br_id':
                                $brandList = collect(brand_by_id())->pluck('br_name', 'br_id');
                                $filteredBrandIds = $brandList->filter(function ($shortname) use ($value) {
                                    return stripos($shortname, $value) !== false;
                                })->keys()->toArray();
                                $q->whereIn('mr_brand_br_id', $filteredBrandIds);
                                break;
                            case 'mr_season_se_id':
                                $seasonList = collect(season_by_id())->pluck('se_name', 'se_id');
                                $filteredSeasonIds = $seasonList->filter(function ($shortname) use ($value) {
                                    return stripos($shortname, $value) !== false;
                                })->keys()->toArray();
                                $q->whereIn('mr_season_se_id', $filteredSeasonIds);
                                break;
                            case 'prd_type_id':
                                $productList = collect(product_type_by_id())->pluck('prd_type_name', 'prd_type_id');
                                $filteredProductIds = $productList->filter(function ($shortname) use ($value) {
                                    return stripos($shortname, $value) !== false;
                                })->keys()->toArray();
                                $q->whereIn('prd_type_id', $filteredProductIds);
                                break;
                            default:
                                $q->where($name, 'like', "%{$value}%");
                                break;
                        }
                    }
                }
            }
        })
        ->orderBy('stl_id', 'DESC');
        if ($request->export == 'excel') {
            return $this->exportToExcel($query);
        }
        $perPage = $request->input('per_page', 20);
        $results = $perPage === 'All' ? $query->get() : $query->paginate($perPage);
        
        return new QueryBuilderBaseDataTableCollection($results);
    }

    private function exportToExcel($query)
    {
        $productList = collect(product_type_by_id())->pluck('prd_type_name', 'prd_type_id');
        $seasonList = collect(season_by_id())->pluck('se_name', 'se_id');
        $buyerList = collect(buyer_by_id())->pluck('b_shortname', 'b_id');
        $brandList = collect(brand_by_id())->pluck('br_name', 'br_id');
        $styleFob = DB::table("mr_stl_bom_other_costing")->pluck("agent_fob", "mr_style_stl_id");
        $agents = collect(agents_by_id())->pluck('agent_name','id');
        $filename = 'Style-List.xlsx';

        $exportedFilePath = (new FastExcel($query->get()))->export($filename, function($row) use ($seasonList, $productList, $buyerList, $brandList, $styleFob, $agents) {
            $styleStatus = "pending";
            if($row->stl_smv == 0){
                $styleStatus = "IE Incomplete";
            }
            if ($row->bom_status == 1 && $row->costing_status == 2) {
                $styleStatus = "Approval Process";
            } elseif ($row->bom_status == 1 && $row->costing_status == 1) {
                $styleStatus = "Costing Approved";
            } elseif ($row->bom_status == 1 && $row->costing_status == 3) {
                $styleStatus = "Costing Rejected";
            } else {
                $styleStatus = "Incomplete";
            }

            return [
                'Product' => $productList[$row->prd_type_id] ?? "",
                'Style Ref 1' => $row->stl_no,
                'Season' => $seasonList[$row->mr_season_se_id] ?? "",
                'Buyer' => $buyerList[$row->mr_buyer_b_id] ?? "",
                'Brand' => $brandList[$row->mr_brand_br_id] ?? "",
                'Style Ref 2' => $row->stl_product_name,
                'SMV' => $row->stl_smv,
                'FOB' => $styleFob[$row->stl_id] ?? "",
                'Agent' => $agents[$row->local_agent] ?? "",
                'Style Status' => $styleStatus
            ];
        });

        $explodedPath = explode('/', $exportedFilePath);
        $fileName = end($explodedPath);
        return response()->json(['download' => config('app.url') . '/' . $fileName]);
    }

    #costing History
    public function costingHistory(int $stl_id)
    {
        $costing_history = DB::table("mr_common_approval as mca")
            ->leftJoin("users as u", "mca.causer_id", "=", "u.id")
            ->leftJoin(
                "approval_process_details as apd",
                "mca.process_id",
                "=",
                "apd.id"
            )
            ->select(
                "mca.*",
                "apd.label_name",
                "apd.serial",
                "apd.status as process_status",
                "apd.stage",
                "u.name as user_name"
            )
            ->where([
                ["mca.subject_id", $stl_id],
                ["mca.approval_name", "style_costing"],
            ])
            ->orderBy("mca.id", "asc")
            ->get();

        $data["costing_history"] = collect($costing_history)->map(function (
            $q
        ) {
            $q->notified_users = "";
            if (!empty($q->notified_id) && $q->status == 0) {
                $notified_users = explode(",", $q->notified_id);
                $users = User::whereIn("id", $notified_users)->get();
                $users = collect($users)
                    ->pluck("name")
                    ->all();
                $q->notified_users = implode(", ", $users);
            }

            return $q;
        });
        return view(
            "merch/style/style_costing_approval_history",
            $data
        )->render();
    }

    # Delete Style
    public function styleDelete($id)
    {
        Style::where("stl_id", $id)->delete();
        OperationCost::where("mr_style_stl_id", $id)->delete();
        StyleSpecialMachine::where("stl_id", $id)->delete();
        SampleStyle::where("stl_id", $id)->delete();
        StyleSizeGroup::where("mr_style_stl_id", $id)->delete();
        StlWashType::where("mr_style_stl_id", $id)->delete();
        BomCosting::where("mr_style_stl_id", $id)->delete();
        BomOtherCosting::where("mr_style_stl_id", $id)->delete();
        OperationCost::where("mr_style_stl_id", $id)->delete();
        StyleCostApproval::where("mr_style_stl_id", $id)->delete();

        $this->logFileWrite("Style and Style related data Deleted", $id);
        return back()->with("success", "Style Deleted Successfully!!");
    }

    # Style development edit form
    public function styleDevelopmentEditForm($id)
    {
        //$buyerList        = Buyer::pluck('b_name', 'b_id');
        $b_permissions = auth()
            ->user()
            ->buyer_permissions();
        $buyerList = Buyer::whereIn("b_id", $b_permissions)
            ->pluck("b_name", "b_id")
            ->toArray();
        $productTypeList = ProductType::where('status', 1)->pluck("prd_type_name", "prd_type_id");
        $operationList = Operation::pluck("opr_name", "opr_id");
        $machineList = Spmachine::pluck("spmachine_name", "spmachine_id");
        $garmentsTypeList = GarmentsType::where('status', 1)->pluck("gmt_name", "gmt_id");
        $sizegroupList = ProductSizeGroup::pluck("size_grp_name", "id");
        $country = Country::pluck("cnt_name", "cnt_name");
        $product = ProductSize::get();
        $sizegroup = ProductSize::pluck(
            "mr_product_pallete_name",
            "mr_product_size_group_id"
        );
        $buyer = Buyer::pluck("b_name", "b_id");
        $wash = WashType::pluck("wash_name", "id");
        $style = DB::table("mr_style AS s")
            ->select("s.*", "b.b_name", "b.b_id", "p.*")
            ->leftJoin("mr_buyer AS b", "b.b_id", "=", "s.mr_buyer_b_id")
            ->leftJoin(
                "mr_product_type AS p",
                "p.prd_type_id",
                "=",
                "s.prd_type_id"
            )
            ->leftJoin("mr_garment_type AS g", "g.gmt_id", "=", "s.gmt_id")
            ->where("s.stl_id", $id)
            ->first();
        // dd($style);
        $sampleTypeList = SampleType::where("b_id", $style->b_id)->pluck(
            "sample_name",
            "sample_id"
        );
        $season = Season::where("b_id", "=", $style->b_id)->pluck(
            "se_name",
            "se_id"
        );

        $styleOps = OperationCost::where("mr_style_stl_id", $id)
            ->pluck("mr_operation_opr_id")
            ->toArray();
        $brand = Brand::where("b_id", $style->b_id)->pluck("br_name", "br_id");

        //Operation List Show in Modal
        $operationList = Operation::get();
        $operationData = '<div class="col-xs-12"><div class="checkbox">';
        foreach ($operationList as $operation) {
            $checked = "";
            if ($operation->opr_type == 1) {
                $checked .= "checked readonly  onclick='return false;'";
            }
            if (
                $operation->opr_type != 1 &&
                in_array($operation->opr_id, $styleOps)
            ) {
                $checked .= "checked";
            }

            $operationData .=
                "<label class='col-sm-2' style='padding:0px;'>
        <input name='operations[]' type='checkbox' class='ace' data-content-type='" .
                $operation->opr_type .
                "' value='" .
                $operation->opr_id .
                "'" .
                $checked .
                ">
        <span class='lbl'>" .
                $operation->opr_name .
                "</span>
        </label>";
        }
        $operationData .= "</div></div>";

        //Selected Operation Show
        $selectedOpData = "";
        $selectedStyleOps = Db::table("mr_style_operation_n_cost AS s")
            ->where("mr_style_stl_id", $id)
            ->select(["s.style_op_id", "o.opr_id", "o.opr_name", "o.opr_type"])
            ->leftJoin("mr_operation AS o", "o.opr_id", "s.mr_operation_opr_id")
            ->get();
        $tr_end = 0;
        $selectedOpData .=
            '<table class="table table-bordered" style="margin-bottom:0px;">';
        // $selectedOpData .= '<thead>';
        // $selectedOpData .= '<tr>';
        // $selectedOpData .= '<td colspan="3" class="text-center">Operations</td>';
        // $selectedOpData .= '</tr>';
        // $selectedOpData .= '</thead>';
        $selectedOpData .= "<tbody>";
        foreach ($selectedStyleOps as $k => $selOps) {
            if (!empty($selOps->opr_name)) {
                if (strlen((string) ($k / 10)) === 1) {
                    $selectedOpData .= "<tr>";
                    $tr_end = $k + 9;
                }
                $selectedOpData .=
                    '<td style="border-bottom: 1px solid lightgray;">' .
                    $selOps->opr_name .
                    "</td>";
                $selectedOpData .=
                    '<input type="hidden" name="opr_id[]" value="' .
                    $selOps->opr_id .
                    '"></input>';
                $selectedOpData .=
                    '<input type="hidden" name="opr_type[]" value="' .
                    $selOps->opr_type .
                    '"></input>';
                if ($tr_end == 10) {
                    $selectedOpData .= "</tr>";
                }
            }
        }
        $selectedOpData .= "</tbody>";
        $selectedOpData .= "</table>";

        //wash modal
        $washCategoryList = WashCategory::get();
        $selectedWash = StlWashType::where("mr_style_stl_id", $id)
            ->pluck("mr_wash_type_id")
            ->toArray();
        $washData =
            '<div class="col-xs-12"><div class="checkbox" id="washStoreDiv">';
        foreach ($washCategoryList as $washCategory) {
            // wash type
            $washData .=
                "<label class='col-sm-2' style='padding:0px;'>
          <span class='lbl'> " .
                $washCategory->category_name .
                "</span>";
            if (count($washCategory->mr_wash_type) > 0) {
                $washData .= "<ul>";
                foreach ($washCategory->mr_wash_type as $k => $wash) {
                    $checked = "";
                    if (!empty($selectedWash)) {
                        $checked =
                            in_array($wash->id, $selectedWash) !== false
                            ? 'checked="checked"'
                            : "";
                    }
                    $washName = $wash->wash_name;
                    $washData .= "<li style='list-style-type: none;'>";
                    $washData .= "<label style='padding:0px;'>";
                    $washData .=
                        "<input name='washType[]' type='checkbox' class='ace' value='" .
                        $wash->id .
                        "' " .
                        $checked .
                        ">";
                    $washData .= "<span class='lbl'> " . $washName . "</span>";
                    $washData .= "</label>";
                    $washData .= "</li>";
                }
                $washData .= "</ul>";
            }
            $washData .= "</label>";
        }
        $washData .= "</div></div>";
        //Selected Wash Type Show
        $selectedWahsData = "";
        $selectedWashes = DB::table("mr_stl_wash_type AS s")
            ->leftJoin("mr_wash_type AS w", "w.id", "s.mr_wash_type_id")
            ->where("s.mr_style_stl_id", $id)
            ->select([
                "s.id",
                "s.mr_wash_type_id",
                "w.wash_name",
                "w.id as wash_id",
            ])
            ->get();
        $tr_end1 = 0;
        $selectedWahsData .= '<table class="table" style="margin-top: 30px;">';
        $selectedWahsData .= "<thead>";
        $selectedWahsData .= "<tr>";
        $selectedWahsData .= '<td colspan="3" class="text-center">Wash</td>';
        $selectedWahsData .= "</tr>";
        $selectedWahsData .= "</thead>";
        $selectedWahsData .= "<tbody>";
        // dd($selectedWashes);
        foreach ($selectedWashes as $k => $selW) {
            if (strlen((string) ($k / 3)) === 1) {
                $selectedWahsData .= "<tr>";
                $tr_end1 = $k + 2;
            }

            $selectedWahsData .=
                '<td style="border-bottom: 1px solid lightgray;">' .
                $selW->wash_name .
                "</td>";
            $selectedWahsData .=
                '<input type="hidden" name="wash[]" value="' .
                $selW->mr_wash_type_id .
                '"></input>';

            if ($tr_end1 == 3 || $tr_end1 == 6 || $tr_end1 == 9) {
                $selectedWahsData .= "</tr>";
            }
        }
        $selectedWahsData .= "</tbody>";
        $selectedWahsData .= "</table>";

        //dd($selectedWahsData);exit;
        $StyleSizeGroups = DB::table("mr_stl_size_group AS s")
            ->where("s.mr_style_stl_id", $id)
            ->select(["p.id", "size_grp_name"])
            ->leftJoin(
                "mr_product_size_group AS p",
                "p.id",
                "s.mr_product_size_group_id"
            )
            ->get();

        //Size group list for modal
        $pdSizeList = DB::table("mr_product_type")->pluck(
            "prd_type_name",
            "prd_type_id"
        );
        //dd($style->prd_type_id);exit;
        $sizegroupList = ProductSizeGroup::where("b_id", $style->b_id)
            ->where("size_grp_product_type", $pdSizeList[$style->prd_type_id])
            ->select("size_grp_name", "id")
            ->get();

        $stl_sz_g = DB::table("mr_stl_size_group")
            ->where("mr_style_stl_id", $id)
            ->pluck("mr_product_size_group_id")
            ->toArray();

        $sizegroupListModal = '<div class="col-xs-12"><div class="checkbox">';

        foreach ($sizegroupList as $sgl) {
            if (in_array($sgl->id, $stl_sz_g)) {
                $sizegroupListModal .=
                    "<label class='col-sm-2' style='padding:0px;'>
          <input name='sizeGroups[]' type='checkbox' class='ace' value='" .
                    $sgl->id .
                    "' checked>
          <span class='lbl'>" .
                    $sgl->size_grp_name .
                    "</span>
          </label>";
            } else {
                $sizegroupListModal .=
                    "<label class='col-sm-2' style='padding:0px;'>
          <input name='sizeGroups[]' type='checkbox' class='ace' value='" .
                    $sgl->id .
                    "'>
          <span class='lbl'>" .
                    $sgl->size_grp_name .
                    "</span>
          </label>";
            }
        }
        $sizegroupListModal .= "</div></div>";

        //size group list show
        $sizeGroupDatatoShow = "";
        $j = 0;
        foreach ($StyleSizeGroups as $szs) {
            $dataRows = DB::table("mr_product_size")
                ->where("mr_product_size_group_id", $szs->id)
                ->get();
            $i = 0;
            $result =
                '<table class="table table-bordered" style="margin-bottom:0px;"><thead><tr><th colspan="5">' .
                $szs->size_grp_name .
                "</th></tr></thead><tbody>";
            foreach ($dataRows as $row) {
                if ($i == 0) {
                    $result .=
                        '<tr style="border-bottom: 1px solid lightgray;">';
                }

                $result .= "<td>" . $row->mr_product_pallete_name . "</td>";
                $i++;

                if ($i == 5) {
                    $i = 0;
                    $result .= "</tr>";
                }
            }
            if ($i != 0) {
                $result .= "</tr>";
            }

            $result .= "</tbody></table>";
            $result .=
                '<input type="hidden" name="prdsz_id[]" value="' .
                $szs->id .
                '"></input>';

            $sizeGroupDatatoShow .= $result;
        }

        //./size group show
        $sizegroupListModal = '<div class="col-xs-12"><div class="checkbox">';
        foreach ($sizegroupList as $sgl) {
            $sizeList = ProductSize::where(
                "mr_product_size_group_id",
                $sgl->id
            )->pluck("mr_product_pallete_name", "id");
            if (in_array($sgl->id, $stl_sz_g)) {
                $sizegroupListModal .=
                    "<label class='col-sm-2' style='padding:0px;'>
          <input name='sizeGroups[]' type='checkbox' class='ace' value='" .
                    $sgl->id .
                    "' checked>
          <span class='lbl'>" .
                    $sgl->size_grp_name .
                    "</span>";
            } else {
                $sizegroupListModal .=
                    "<label class='col-sm-2' style='padding:0px;'>
          <input name='sizeGroups[]' type='checkbox' class='ace' value='" .
                    $sgl->id .
                    "'>
          <span class='lbl'>" .
                    $sgl->size_grp_name .
                    "</span>";
            }
            if (count($sizeList) > 0) {
                $sizegroupListModal .= "<ul>";
                foreach ($sizeList as $k => $size) {
                    $sizegroupListModal .= "<li>$size</li>";
                }
                $sizegroupListModal .= "</ul>";
            }
            $sizegroupListModal .= "</label>";
        }
        $sizegroupListModal .= "</div></div>";

        //size group list show
        $sizeGroupDatatoShow = "";
        $j = 0;
        foreach ($StyleSizeGroups as $szs) {
            $dataRows = DB::table("mr_product_size")
                ->where("mr_product_size_group_id", $szs->id)
                ->get();
            $i = 0;
            $result =
                '<table class="table table-bordered" style="margin-bottom:0px;"><thead><tr><th colspan="5">' .
                $szs->size_grp_name .
                "</th></tr></thead><tbody>";
            foreach ($dataRows as $row) {
                if ($i == 0) {
                    $result .=
                        '<tr style="border-bottom: 1px solid lightgray;">';
                }

                $result .= "<td>" . $row->mr_product_pallete_name . "</td>";
                $i++;

                if ($i == 5) {
                    $i = 0;
                    $result .= "</tr>";
                }
            }
            if ($i != 0) {
                $result .= "</tr>";
            }

            $result .= "</tbody></table>";
            $result .=
                '<input type="hidden" name="prdsz_id[]" value="' .
                $szs->id .
                '"></input>';

            $sizeGroupDatatoShow .= $result;
        }

        //./size group show
        $stlsize = DB::table("mr_stl_size_group AS s")
            ->select("s.*", "p.id", "p.size_grp_name")
            ->leftJoin(
                "mr_product_size_group AS p",
                "p.id",
                "=",
                "s.mr_product_size_group_id"
            )
            ->where("s.mr_style_stl_id", $id)
            ->get();
        $stlwash = DB::table("mr_stl_wash_type AS sw")
            ->select("sw.*", "mw.id", "mw.wash_name")
            ->leftJoin("mr_wash_type AS mw", "mw.id", "=", "sw.mr_wash_type_id")
            ->where("sw.mr_style_stl_id", $id)
            ->get();

        $stlImageGallery = StyleImage::where("mr_stl_id", $id)->get();

        $style_id = $id;
        return view(
            "merch/style/style_new_edit",
            compact(
                "buyerList",
                "country",
                "productTypeList",
                "operationList",
                "machineList",
                "garmentsTypeList",
                "sizegroupList",
                "sampleTypeList",
                "buyer",
                "brand",
                "sizegroup",
                "stlsize",
                "wash",
                "stlwash",
                "season",
                "style",
                "stlImageGallery",
                "operationData",
                "selectedOpData",
                "washData",
                "selectedWahsData",
                "sizeGroupDatatoShow",
                "sizegroupListModal",
                "sizeGroupDatatoShow",
                "style_id",
                "pdSizeList",
                "techpack"
            )
        );
    }

    public function removeGalleryImage(Request $request)
    {
        $im_id = $request->im_id;
        StyleImage::where("id", $im_id)->delete();
        return "success";
    }

    # Update Style data
    public function styleUpdate(Request $request)
    {
        //  dd($request->all());
        $request->merge([
            "mr_buyer_b_id" => $request->b_id,
            "mr_season_se_id" => $request->se_id,
            "stl_type" => $request->stl_order_type,
        ]);

        $validator = Validator::make($request->all(), [
            "stl_order_type" => "required|max:11",
            "b_id" => "required|max:11",
            "prd_type_id" => "required",
            // "prd_type_id" => "required|max:11",
            //"stl_product_name" => "required|max:50",
            "stl_smv" => "required|max:20",
            // "stl_no"           => "required|max:30|unique:mr_style,stl_no,stl_type,mr_buyer_b_id,prd_type_id,mr_season_se_id,ignore-$request->style_id",
            //"stl_no" => "required|max:30|unique:mr_style,stl_no,stl_type,mr_buyer_b_id,prd_type_id,mr_season_se_id",
            // "stl_no"           => "required",
            "gmt_id" => "required",
            // "gmt_id" => "required|max:11",
            //"stl_description"  => "required|max:128",
            "se_id" => "required|max:11",
            //"wash"             => "required|max:20",
            "opr_id.*" => "max:11",
            "sp_machine_id.*" => "max:11",
            'ie_unit' => 'required',
            // "mr_sample_style.*" => "max:11"
        ]);

        //dd($request->file('style_img_n'));
        $getStyle = Style::where("stl_id", $request->style_id)->first();
        if ($validator->fails()) {
            $failedRules = $validator->failed();

            if (isset($failedRules["stl_no"]["CompositeUnique"])) {
                return back()
                    //->withErrors($validator)
                    ->withInput();
                toastr()->error(
                    "This value Buyer,Style Reference,Style Type, Product Type,Season already exists!"
                );
            } else {
                foreach ($validator->errors()->all() as $message) {
                    toastr()->error($message);
                }
                return redirect()
                    ->back()
                    ->withErrors($validator)
                    ->withInput();
            }
        } else {
            $chect_style_existency = Style::select('stl_no','mr_season_se_id','stl_year')
            ->where('stl_no', $request->stl_no)
            ->where('mr_season_se_id', $request->se_id)
            ->where('stl_year', $request->stl_year)
            ->where('stl_id', '!=', $request->style_id)
            ->exists();
            if($chect_style_existency){
                return back()
                    ->withInput()
                    ->with(
                        "error",
                        "This Style NO, Season, Year already exists!"
                    );
            }
        }

        $input = $request->all();
        // return $input;
        DB::beginTransaction();
        try {
            //$data = new Style;
            // Style Image Upload
            if ($request->style_img_n != "") {
                $file = $request->file("style_img_n");
                $filename =
                    uniqid() . "." . $file->getClientOriginalExtension();
                $file = Image::make($file)->resize(800, null, function (
                    $constraint
                ) {
                    $constraint->aspectRatio();
                });
                //dd($file);
                $dir = "assets/files/style/" . $filename;
                //$file->move( public_path($dir) , $filename );
                $file->save($dir);
                $stlimg = $dir;
            } else {
                $stlimg = $getStyle->stl_img_link;
            }
            $pdSizeList = DB::table("mr_product_type")->pluck(
                "prd_type_id",
                "prd_type_name"
            );

            $stl_type = $request->stl_order_type;
            // if ($request->stl_order_type == 'on'){
            //     $stl_type = 'D';
            // } else {
            //     $stl_type = 'B';
            // }

            // Techpach upload styleupdate
            $techpackimage = null;
            $techpackName = null;

            if ($request->hasFile("techpack")) {
                // $file = $request->file('techpack');
                // $filename = uniqid() . '.' . $file->getClientOriginalExtension();
                // $dir  = '/assets/files/techpack/';
                // $file->move( public_path($dir) , $filename );
                // $techpackimage = $dir.$filename;

                $file = $request->file("techpack");
                $filOriginalName = $file->getClientOriginalName();
                $fileName = explode(".", $filOriginalName);
                array_pop($fileName);

                $fileFullName =
                    implode($fileName) .
                    "¿" .
                    uniqid() .
                    "." .
                    $file->getClientOriginalExtension();
                $dir = "/assets/files/techpack/";
                $file->move(public_path($dir), $fileFullName);
                $techpackimage = $dir . $fileFullName;
            }

            // dd($request->localAgent);

            // Style Data Update
            $style_record = Style::findOrFail($request->style_id);
            $style_record->update([
                "stl_type" => $stl_type,
                "mr_buyer_b_id" => $request->b_id,
                "local_agent" => $request->agent_id,
                "prd_type_id" => $request->prd_type_id==null ? $getStyle->prd_type_id : $request->prd_type_id,
                // "prd_type_id" => $request->prd_type_id,
                "stl_product_name" => $this->quoteReplaceHtmlEntry(
                    $request->stl_product_name
                ),
                "stl_smv" => $this->quoteReplaceHtmlEntry($request->stl_smv),
                "stl_no" => $this->quoteReplaceHtmlEntry($request->stl_no),
                // "gmt_id" => $request->gmt_id == null ? $getStyle->gmt_id : $request->gmt_id,
                "gmt_id" => $request->gmt_id,
                "stl_description" => $this->quoteReplaceHtmlEntry(
                    preg_replace("/\r|\n/", " ", $request->stl_description)
                ),
                "gender" => $request->gender,
                "mr_season_se_id" => $request->se_id,
                "stl_img_link" => $stlimg, //Image url
                "mr_brand_br_id" => $request->mr_brand_br_id,
                "mr_team_id" => $request->mr_team_id,
                "stl_garment_description" => $request->garment_description,
                "updated_by" => !empty(Auth::id()) ? Auth::id() : null,
                "updated_at" => null,
                "techpack" => $techpackimage,
                "stl_year" => $request->stl_year,
                "ie_unit_id" => $request->ie_unit,
                "ie_status" =>  $style_record->ie_status != 2 ? ($request->ie_unit ? 1 : 0) : 2,
            ]);

            if (
                is_array($request->style_img_multi) &&
                sizeof($request->style_img_multi) > 0
            ) {
                foreach ($request->style_img_multi as $k => $img) {
                    if ($img != "") {
                        $filename =
                            uniqid() . "." . $img->getClientOriginalExtension();
                        $img = Image::make($img);
                        if ($img->width() > 800) {
                            $img = $img->resize(800, null, function (
                                $constraint
                            ) {
                                $constraint->aspectRatio();
                            });
                        }

                        $stlImgLink = "assets/files/style/" . $filename;
                        $img->save($stlImgLink);
                        StyleImage::insert([
                            "mr_stl_id" => $request->style_id,
                            "image" => $stlImgLink,
                        ]);
                    }
                }
            }

            if (
                is_array($request->style_img_multi_up) &&
                sizeof($request->style_img_multi_up) > 0
            ) {
                foreach ($request->style_img_multi_up as $k => $img) {
                    if ($img != "") {
                        $filename =
                            uniqid() . "." . $img->getClientOriginalExtension();
                        $img = Image::make($img);
                        if ($img->width() > 800) {
                            $img = $img->resize(800, null, function (
                                $constraint
                            ) {
                                $constraint->aspectRatio();
                            });
                        }
                        $id = $request->img_multi_up[$k];
                        $stlImgLink = "assets/files/style/" . $filename;
                        $img->save($stlImgLink);

                        $styleImage = StyleImage::find($id);
                        $styleImage->image = $stlImgLink;
                        $styleImage->save();
                    }
                }
            }

            // Update Style Operation
            if (is_array($request->opr_id) && sizeof($request->opr_id) > 0) {
                $operation = OperationCost::where(
                    "mr_style_stl_id",
                    $request->style_id
                )
                    ->get()
                    ->keyBy("style_op_id");
                $operation_id = collect($operation)
                    ->pluck("mr_operation_opr_id", "style_op_id")
                    ->toArray();
                $added_operation = array_diff($request->opr_id, $operation_id);
                $deleted_operation = array_diff(
                    $operation_id,
                    $request->opr_id
                );
                $operationList = operation_by_id();
                // dd($operation);
                // dd($operationList[$operation[$k]->mr_operation_opr_id]->opr_name);
                // dd($operation,$added_operation,$deleted_operation,$request->opr_id,$operation_id);
                // delete previous operations then insert new
                // OperationCost::where('mr_style_stl_id', $request->style_id)->delete();
                if (!empty($deleted_operation)) {
                    foreach ($deleted_operation as $k => $style_op_id) {
                        if ((float) $operation[$k]->unit_price > 0) {
                            toastr()->error(
                                $operationList[$operation[$k]->mr_operation_opr_id]->opr_name .
                                    "cost is not empty to remove them contact with IT"
                            );
                            DB::rollback();
                            return redirect()->back();
                        } else {
                            OperationCost::where("style_op_id", $k)->delete();
                        }
                    }
                }

                if (!empty($added_operation)) {
                    foreach ($added_operation as $k => $opr) {
                        if (!empty($opr)) {
                            OperationCost::insert([
                                "mr_style_stl_id" => $request->style_id,
                                "mr_operation_opr_id" => $opr,
                                "opr_type" => $request->opr_type[$k],
                            ]);
                        }
                    }
                }
            }

            // Update operation wise smv smv_opr_id
            if (is_array($request->smv_opr_id) && sizeof($request->smv_opr_id) > 0) {
                // delete previous operations then insert new
                // dd($request->style_id);
                DB::table("mr_style_operation_smv")
                    ->where("mr_style_stl_id", $request->style_id)
                    ->delete();
                foreach ($request->smv_opr_id as $k => $oprSmv) {
                    if (
                        !empty($oprSmv) &&
                        $request->operation_smv[$k] != null
                    ) {
                        DB::table("mr_style_operation_smv")->insert([
                            "mr_style_stl_id" => $request->style_id,
                            "mr_operation_opr_id" => $oprSmv,
                            "operation_smv" => $request->operation_smv[$k],
                        ]);
                    }
                }
            } else {
                DB::table("mr_style_operation_smv")
                    ->where("mr_style_stl_id", $request->style_id)
                    ->delete();
            }

            // Update operation wise smv smv_opr_id

            // if (is_array($request->smv_opr_id) && sizeof($request->smv_opr_id) > 0)

            // foreach($request->smv_opr_id as $k=>$oprSmv){

            //   if (!empty($oprSmv) && $request->operation_smv[$k] != null) {
            //     DB::table('mr_style_operation_smv')->insert([
            //       'mr_style_stl_id' => $stl_id,
            //       'mr_operation_opr_id' => $oprSmv,
            //       'operation_smv' => $request->operation_smv[$k],
            //   ]);
            //   }
            // }

            // Update Style Special Machine
            if (
                is_array($request->machine_id) &&
                sizeof($request->machine_id) > 0
            ) {
                StyleSpecialMachine::where(
                    "stl_id",
                    $request->style_id
                )->delete();
                foreach ($request->machine_id as $machine) {
                    if (!empty($machine)) {
                        //dd($machine);exit;
                        StyleSpecialMachine::insert([
                            "stl_id" => $request->style_id,
                            "spmachine_id" => $machine,
                        ]);
                    }
                }
            } else {
                StyleSpecialMachine::where(
                    "stl_id",
                    $request->style_id
                )->delete();
            }

            // Update Style Sample
            if (
                is_array($request->mr_sample_style) &&
                sizeof($request->mr_sample_style) > 0
            ) {
                SampleStyle::where("stl_id", $request->style_id)->delete();
                foreach ($request->mr_sample_style as $sample) {
                    if (!empty($sample)) {
                        SampleStyle::insert([
                            "stl_id" => $request->style_id,
                            "sample_id" => $sample,
                        ]);
                    }
                }
            } else {
                SampleStyle::where("stl_id", $request->style_id)->delete();
            }

            // Update Style Size Group
            if (
                is_array($request->prdsz_id) &&
                sizeof($request->prdsz_id) > 0
            ) {
                StyleSizeGroup::where(
                    "mr_style_stl_id",
                    $request->style_id
                )->delete();
                foreach ($request->prdsz_id as $psize) {
                    if (!empty($psize)) {
                        StyleSizeGroup::insert([
                            "mr_style_stl_id" => $request->style_id,
                            "mr_product_size_group_id" => $psize,
                        ]);
                    }

                    $this->logFileWrite(
                        "Style Size Gruop Created",
                        DB::getPdo()->lastInsertId()
                    );
                }
            } else {
                StyleSizeGroup::where(
                    "mr_style_stl_id",
                    $request->style_id
                )->delete();
            }

            // Update Wash
            if (is_array($request->wash) && sizeof($request->wash) > 0) {
                StlWashType::where(
                    "mr_style_stl_id",
                    $request->style_id
                )->delete();
                foreach ($request->wash as $swash) {
                    if (!empty($swash)) {
                        StlWashType::insert([
                            "mr_style_stl_id" => $request->style_id,
                            "mr_wash_type_id" => $swash,
                        ]);
                    }
                    //$this->logFileWrite("Style Wash Inserted", DB::getPdo()->lastInsertId());
                }
            } else {
                StlWashType::where(
                    "mr_style_stl_id",
                    $request->style_id
                )->delete();
            }

            //update stone types
            if (is_array($request->stone) && sizeof($request->stone) > 0) {
                StlStoneType::where(
                    "mr_style_stl_id",
                    $request->style_id
                )->delete();
                foreach ($request->stone as $sstone) {
                    if (!empty($sstone)) {
                        StlStoneType::insert([
                            "mr_style_stl_id" => $request->style_id,
                            "mr_cat_item_id" => $sstone,
                        ]);
                    }
                }
            } else {
                StlStoneType::where(
                    "mr_style_stl_id",
                    $request->style_id
                )->delete();
            }

            // Update Style color
            if (is_array($request->clr_id) && sizeof($request->clr_id) > 0) {
                MrStyleColor::where("stl_id", $request->style_id)->delete();
                foreach ($request->clr_id as $key => $value) {
                    if (!empty($value)) {
                        MrStyleColor::insert([
                            "stl_id" => $request->style_id,
                            "clr_id" => $value,
                            "updated_by" => auth()->user()->id,
                            "created_by" => auth()->user()->id,
                            "updated_at" => date("Y-m-d H:i:s"),
                        ]);
                    }
                }
            } else {
                MrStyleColor::where("stl_id", $request->style_id)->delete();
            }

            //------------store history--------------
            // StyleHistory::insert([
            //  "stl_id" => $stl_id,
            //  "stl_history_desc" => "Create",
            //  "stl_history_ip"   => $request->ip(),
            //  "stl_history_mac"  => $this->GetMAC(),
            //  "stl_history_userid" => auth()->user()->associate_id,
            // ]);
            //---------------------------------------
            // oracle update/insert
            if (config('app.env') != 'local') {
                $this->styleService->styleOrcStore($request->style_id);
            }

            $this->logFileWrite("Style and Style related data Updated", $request->style_id);

            $notift_data["btn_link"] = url("industrial_engineering/style/style_profile/" . $request->style_id . "?view_type=ie_view");

            $notift_data["subject"] = "Style updated. $request->stl_no";
            $notift_data['body'] = 'This is to inform you that Style No. <b>"' . $request->stl_no . '"</b> has been updated by <b>' . auth()->user()->name . '</b>.';
            $users = User::with(['employee'])->permission("IE Notification for Style Created")->get();

            if (!$users->isEmpty()) {
                foreach ($users as $user) {
                    if (isset($user->employee->as_unit_id) && $user->employee->as_unit_id == $request->ie_unit) {
                        $user->notify(
                            (new NotifyWithEmail($notift_data))->delay(
                                now()->addSeconds(2)
                            )
                        );
                    }
                }
            }

            toastr()->success('Style Update Successfully');
            DB::commit();
            // return back()->with('success', 'Updated Successful.');
            return redirect("merch/style/style_list/")->with(
                "success",
                "Updated Successful."
            );
            // return back()->with('success', 'Updated Successful.');
        } catch (\Exception $e) {
            DB::rollback();
            $bug = $e->getMessage();
            toastr()->error($bug);
            return back()->withInput();
        }
    }

    # Style Copy form
    public function styleCopyForm($id)
    {
        $buyerList = Buyer::pluck("b_name", "b_id");
        $productTypeList = ProductType::where('status', 1)->pluck("prd_type_name", "prd_type_id");
        $operationList = Operation::pluck("opr_name", "opr_id");
        $machineList = Spmachine::pluck("spmachine_name", "spmachine_id");
        $garmentsTypeList = GarmentsType::where('status', 1)->pluck("gmt_name", "gmt_id");
        $sizegroupList = ProductSizeGroup::pluck("size_grp_name", "id");
        $sampleTypeList = SampleType::pluck("sample_name", "sample_id");
        $country = Country::pluck("cnt_name", "cnt_name");
        $product = ProductSize::get();
        $sizegroup = ProductSize::pluck(
            "mr_product_pallete_name",
            "mr_product_size_group_id"
        );
        $buyer = Buyer::pluck("b_name", "b_id");
        $brand = Brand::pluck("br_name", "br_id");
        $season = Season::pluck("se_name", "se_id");
        $wash = WashType::pluck("wash_name", "id");

        // $operationStlList = opera::where(,$request->)  mr_style_operation_n_cost
        //                   get();mr_operation

        $style = DB::table("mr_style AS s")
            ->select("s.*", "b.b_name", "b.b_id", "p.*")
            ->leftJoin("mr_buyer AS b", "b.b_id", "=", "s.mr_buyer_b_id")
            ->leftJoin(
                "mr_product_type AS p",
                "p.prd_type_id",
                "=",
                "s.prd_type_id"
            )
            ->leftJoin("mr_garment_type AS g", "g.gmt_id", "=", "s.gmt_id")
            ->where("s.stl_id", $id)
            ->first();

        $stlsize = DB::table("mr_stl_size_group AS s")
            ->select("s.*", "p.id", "p.size_grp_name")
            ->leftJoin(
                "mr_product_size_group AS p",
                "p.id",
                "=",
                "s.mr_product_size_group_id"
            )
            ->where("s.mr_style_stl_id", $id)
            ->get();

        $stlwash = DB::table("mr_stl_wash_type AS sw")
            ->select("sw.*", "mw.id", "mw.wash_name")
            ->leftJoin("mr_wash_type AS mw", "mw.id", "=", "sw.mr_wash_type_id")
            ->where("sw.mr_style_stl_id", $id)
            ->get();

        return view(
            "merch/style/style_copy",
            compact(
                "buyerList",
                "country",
                "productTypeList",
                "operationList",
                "machineList",
                "garmentsTypeList",
                "sizegroupList",
                "sampleTypeList",
                "buyer",
                "brand",
                "sizegroup",
                "stlsize",
                "wash",
                "stlwash",
                "season",
                "style"
            )
        );
    }

    # store Style copy data
    public function storeCopy(Request $request)
    {
        // dd($request->all());exit;
        $validator = Validator::make($request->all(), [
            "style_id" => "required",
        ]);
        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput()
                ->with("error", "Incorrect Input!!");
        }
        DB::beginTransaction();
        try {
            $styleToCopy = Style::where("stl_id", $request->style_id)->first();
            $data = new Style();
            // Style Data Store
            $data->stl_type = $styleToCopy->stl_type;
            $data->mr_buyer_b_id = $styleToCopy->mr_buyer_b_id;
            $data->prd_type_id = $styleToCopy->prd_type_id;
            $data->stl_product_name = $this->quoteReplaceHtmlEntry(
                $styleToCopy->stl_product_name
            );
            $data->stl_smv = $this->quoteReplaceHtmlEntry(
                $styleToCopy->stl_smv
            );
            $data->stl_no = $this->quoteReplaceHtmlEntry($request->stl_no);
            $data->gmt_id = $styleToCopy->gmt_id;
            $data->stl_description = $this->quoteReplaceHtmlEntry(
                $styleToCopy->stl_description
            );
            $data->mr_season_se_id = $styleToCopy->mr_season_se_id;
            $data->stl_img_link = $styleToCopy->stl_img_link; //Image url
            $data->stl_addedby = !empty(Auth::id()) ? Auth::id() : null;
            $data->updated_by = null;
            $data->updated_at = null;
            $data->stl_status = 0;
            $data->gender = $styleToCopy->gender;
            $data->unit_id = $styleToCopy->unit_id;

            if ($data->save()) {
                $stl_id = $data->id;
                // Store Style Special Machine
                $machineToCopy = StyleSpecialMachine::where(
                    "stl_id",
                    $request->style_id
                )->get();
                foreach ($machineToCopy as $machine) {
                    StyleSpecialMachine::insert([
                        "stl_id" => $stl_id,
                        "spmachine_id" => $machine->spmachine_id,
                    ]);
                }

                $imageToCopy = StyleImage::where(
                    "mr_stl_id",
                    $request->style_id
                )->get();
                foreach ($imageToCopy as $image) {
                    StyleImage::insert([
                        "mr_stl_id" => $stl_id,
                        "image" => $image->image,
                    ]);
                }

                $sampleToCopy = SampleStyle::where(
                    "stl_id",
                    $request->style_id
                )->get();
                foreach ($sampleToCopy as $sample) {
                    SampleStyle::insert([
                        "stl_id" => $stl_id,
                        "sample_id" => $sample->sample_id,
                    ]);
                }
                $sizegroupToCopy = StyleSizeGroup::where(
                    "mr_style_stl_id",
                    $request->style_id
                )->get();
                foreach ($sizegroupToCopy as $sizegroup) {
                    StyleSizeGroup::insert([
                        "mr_style_stl_id" => $stl_id,
                        "mr_product_size_group_id" =>
                        $sizegroup->mr_product_size_group_id,
                    ]);
                }
                $washToCopy = StlWashType::where(
                    "mr_style_stl_id",
                    $request->style_id
                )->get();
                foreach ($washToCopy as $wash) {
                    StlWashType::insert([
                        "mr_style_stl_id" => $stl_id,
                        "mr_wash_type_id" => $wash->mr_wash_type_id,
                    ]);
                }

                // Data copy from BomCosting and store
                $bomlist = BomCosting::where(
                    "mr_style_stl_id",
                    $request->style_id
                )->get();

                if (!empty($bomlist)) {
                    foreach ($bomlist as $bom) {
                        BomCosting::insert([
                            "mr_style_stl_id" => $stl_id,
                            "mr_material_category_mcat_id" =>
                            $bom->mr_material_category_mcat_id,
                            "mr_cat_item_id" => $bom->mr_cat_item_id,
                            "item_description" => $bom->item_description,
                            "clr_id" => $bom->clr_id,
                            "size" => $bom->size,
                            "mr_supplier_sup_id" => $bom->mr_supplier_sup_id,
                            "mr_article_id" => $bom->mr_article_id,
                            "mr_composition_id" => $bom->mr_composition_id,
                            "mr_construction_id" => $bom->mr_construction_id,
                            "uom" => $bom->uom,
                            "consumption" => $bom->consumption,
                            "extra_percent" => $bom->extra_percent,
                            "bom_term" => null,
                        ]);
                    }
                }

                // Data copy from Bom Other Costing and store
                // $otherbomlist= BomOtherCosting::where('mr_style_stl_id', $request->style_id)->get();
                // if (!empty($otherbomlist)){
                //   foreach ($otherbomlist as  $otherbom) {
                //     BomOtherCosting::insert([
                //       "mr_style_stl_id"             => $stl_id,
                //       "testing_cost"                => $otherbom->testing_cost,
                //       "cm"                          => $otherbom->cm,
                //       "commercial_cost"             => $otherbom->commercial_cost,
                //       "net_fob"                     => $otherbom->net_fob,
                //       "buyer_comission_percent"     => $otherbom->buyer_comission_percent,
                //       "buyer_fob"                   => $otherbom->buyer_fob,
                //       "agent_comission_percent"     => $otherbom->agent_comission_percent,
                //       "agent_fob"                   => $otherbom->agent_fob
                //     ]);
                //   }
                // }

                // Data copy from Style operation cost and store
                $Operationcostlist = OperationCost::where(
                    "mr_style_stl_id",
                    $request->style_id
                )->get();
                if (!empty($Operationcostlist)) {
                    foreach ($Operationcostlist as $opcost) {
                        OperationCost::insert([
                            "mr_style_stl_id" => $stl_id,
                            "mr_operation_opr_id" =>
                            $opcost->mr_operation_opr_id,
                            "opr_type" => $opcost->opr_type,
                            "uom" => $opcost->uom,
                            //"unit_price"               => $opcost->unit_price
                        ]);
                    }
                }

                // Data copy from Style costing approval and store
                // $stlapplovalList= StyleCostApproval::where('mr_style_stl_id', $request->style_id)->get();
                // if (!empty($stlapplovalList)){
                //   foreach ($stlapplovalList as  $approval) {
                //     StyleCostApproval::insert([
                //       "mr_style_stl_id" =>  $stl_id,
                //       "title"           =>  $approval->title,
                //       "submit_by"       =>  $approval->submit_by, //auth()->user()->associate_id
                //       "submit_to"       =>  $approval->submit_to,
                //       "comments"        =>  $approval->comments,
                //       "status"          =>  $approval->status,
                //       "created_on"      =>  $approval->created_on,
                //       "level"           =>  $approval->level
                //     ]);
                //   }

                // }
                // oracle data inset
                if (config('app.env') != 'local') {
                    $this->styleService->styleOrcStore($stl_id);
                }
                DB::commit();
                $this->logFileWrite(
                    "Style " . $request->style_id . " copied to ",
                    $stl_id
                );

                return redirect()
                    ->back()
                    ->with("success", "Style Copied Successful!!");
            } else {
                return back()
                    ->withInput()
                    ->with("error", "Please try again.");
            }
        } catch (\Exception $e) {
            DB::rollback();
            $bug = $e->getMessage();
            return redirect()
                ->back()
                ->with("error", $bug);
        }
    }

    # Style Bulk Form
    public function styleBulkForm()
    {
        // $country   = Country::pluck('cnt_name','cnt_name');
        // $brand     = Brand::pluck('br_name', 'br_id');
        // return view('merch/style/style_new_bulk', compact(
        //     'country',
        //     'brand',
        //     'stylelist'
        // ));
        //$stylelist = Style::groupBy('stl_no')->pluck('stl_no','stl_id');
        $stylelist = Style::groupBy("stl_no")
            ->havingRaw("COUNT(stl_type) <= 1")
            ->orderBy("stl_id", "desc")
            ->pluck("stl_no", "stl_id");
        $buyerList = Buyer::pluck("b_name", "b_id");
        $productTypeList = ProductType::where('status', 1)->pluck("prd_type_name", "prd_type_id");
        $operationList = Operation::pluck("opr_name", "opr_id");
        $machineList = Spmachine::pluck("spmachine_name", "spmachine_id");
        $garmentsTypeList = GarmentsType::where('status', 1)->pluck("gmt_name", "gmt_id");
        $sizegroupList = ProductSizeGroup::pluck("size_grp_name", "id");
        $sampleTypeList = SampleType::pluck("sample_name", "sample_id");
        $country = Country::pluck("cnt_name", "cnt_name");
        $product = ProductSize::get();
        $sizegroup = ProductSize::pluck(
            "mr_product_pallete_name",
            "mr_product_size_group_id"
        );
        $buyer = Buyer::pluck("b_name", "b_id");
        $brand = Brand::pluck("br_name", "br_id");
        $season = Season::pluck("se_name", "se_id");
        $wash = WashType::pluck("wash_name", "id");
        // Product::groupBy('category_id')->havingRaw('COUNT(*) > 1')->get();

        return view(
            "merch/style/style_new_bulk",
            compact(
                "buyerList",
                "country",
                "productTypeList",
                "operationList",
                "machineList",
                "garmentsTypeList",
                "sizegroupList",
                "sampleTypeList",
                "buyer",
                "brand",
                "sizegroup",
                "wash",
                "season",
                "stylelist"
            )
        );
    }

    public function styleCopySearchForm(Request $request)
    {
        $stylelist = Style::groupBy("stl_no")
            ->orderBy("stl_id", "desc")
            ->pluck("stl_no", "stl_id");
        if (!empty($request->style_no)) {
            $id = $request->style_no;
            $buyerList = Buyer::pluck("b_name", "b_id");
            $productTypeList = ProductType::where('status', 1)->pluck(
                "prd_type_name",
                "prd_type_id"
            );
            $operationList = Operation::pluck("opr_name", "opr_id");
            $machineList = Spmachine::pluck("spmachine_name", "spmachine_id");
            $garmentsTypeList = GarmentsType::where('status', 1)->pluck("gmt_name", "gmt_id");
            $sizegroupList = ProductSizeGroup::pluck("size_grp_name", "id");
            $sampleTypeList = SampleType::pluck("sample_name", "sample_id");
            $country = Country::pluck("cnt_name", "cnt_name");
            $product = ProductSize::get();
            $sizegroup = ProductSize::pluck(
                "mr_product_pallete_name",
                "mr_product_size_group_id"
            );
            $buyer = Buyer::pluck("b_name", "b_id");
            $brand = Brand::pluck("br_name", "br_id");
            $season = Season::pluck("se_name", "se_id");
            $wash = WashType::pluck("wash_name", "id");

            // $operationStlList = opera::where(,$request->)  mr_style_operation_n_cost
            //                   get();mr_operation

            $style = DB::table("mr_style AS s")
                ->select("s.*", "b.b_name", "b.b_id", "p.*")
                ->leftJoin("mr_buyer AS b", "b.b_id", "=", "s.mr_buyer_b_id")
                ->leftJoin(
                    "mr_product_type AS p",
                    "p.prd_type_id",
                    "=",
                    "s.prd_type_id"
                )
                ->leftJoin("mr_garment_type AS g", "g.gmt_id", "=", "s.gmt_id")
                ->where("s.stl_id", $id)
                ->first();

            $stlsize = DB::table("mr_stl_size_group AS s")
                ->select("s.*", "p.id", "p.size_grp_name")
                ->leftJoin(
                    "mr_product_size_group AS p",
                    "p.id",
                    "=",
                    "s.mr_product_size_group_id"
                )
                ->where("s.mr_style_stl_id", $id)
                ->get();

            $stlwash = DB::table("mr_stl_wash_type AS sw")
                ->select("sw.*", "mw.id", "mw.wash_name")
                ->leftJoin(
                    "mr_wash_type AS mw",
                    "mw.id",
                    "=",
                    "sw.mr_wash_type_id"
                )
                ->where("sw.mr_style_stl_id", $id)
                ->get();

            return view(
                "merch/style/style_new_copy",
                compact(
                    "stylelist",
                    "buyerList",
                    "country",
                    "productTypeList",
                    "operationList",
                    "machineList",
                    "garmentsTypeList",
                    "sizegroupList",
                    "sampleTypeList",
                    "buyer",
                    "brand",
                    "sizegroup",
                    "stlsize",
                    "wash",
                    "stlwash",
                    "season",
                    "style"
                )
            );
        } else {
            return view("merch/style/style_new_copy", compact("stylelist"));
        }
    }

    # store Style Bulk data
    public function storeBulk(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "style_id" => "required",
        ]);
        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput()
                ->with("error", "Incorrect Input!!");
        }
        DB::beginTransaction();
        try {
            $data = new Style();
            // Style Image Upload
            //$stlimg = null;
            //
            #----------- Store Bulk Same as Developement Style (Fetch data from develpoment style)---#
            $development = DB::table("mr_style")
                ->where("stl_id", $request->style_id)
                ->first();
            // Style Data Store
            $data->stl_type = "Bulk";
            $data->mr_buyer_b_id = $development->mr_buyer_b_id;
            $data->stl_no = $this->quoteReplaceHtmlEntry($development->stl_no);
            $data->prd_type_id = $development->prd_type_id;
            $data->gmt_id = $development->gmt_id;
            $data->stl_product_name = $this->quoteReplaceHtmlEntry(
                $development->stl_product_name
            );
            $data->stl_description = $this->quoteReplaceHtmlEntry(
                $development->stl_description
            );
            $data->mr_season_se_id = $development->mr_season_se_id;
            $data->mr_brand_br_id = $development->mr_brand_br_id;
            $data->stl_smv = $this->quoteReplaceHtmlEntry(
                $development->stl_smv
            );
            $data->stl_img_link = $development->stl_img_link; //Image url
            $data->stl_addedby = !empty(Auth::id()) ? Auth::id() : null;
            $data->updated_by = null;
            $data->updated_at = null;
            $data->stl_status = $development->stl_status;
            $data->gender = $development->gender;
            $data->unit_id = $development->unit_id;
            if ($data->save()) {
                $stl_id = $data->id;
                // Store Style Operation
                // if (is_array($request->opr_id) && sizeof($request->opr_id) > 0)
                // foreach($request->opr_id as $opr)
                // {
                //     if (!empty($opr))
                //     OperationCost::insert([
                //         "mr_style_stl_id"     => $stl_id,
                //         "mr_operation_opr_id" => $opr
                //     ]);
                // }

                $imageToCopy = StyleImage::where(
                    "mr_stl_id",
                    $request->style_id
                )->get();
                foreach ($imageToCopy as $image) {
                    StyleImage::insert([
                        "mr_stl_id" => $stl_id,
                        "image" => $image->image,
                    ]);
                }
                // Store Style Special Machine
                $machineToCopy = StyleSpecialMachine::where(
                    "stl_id",
                    $request->style_id
                )->get();
                foreach ($machineToCopy as $machine) {
                    StyleSpecialMachine::insert([
                        "stl_id" => $stl_id,
                        "spmachine_id" => $machine->spmachine_id,
                    ]);
                }

                $sampleToCopy = SampleStyle::where(
                    "stl_id",
                    $request->style_id
                )->get();
                foreach ($sampleToCopy as $sample) {
                    SampleStyle::insert([
                        "stl_id" => $stl_id,
                        "sample_id" => $sample->sample_id,
                    ]);
                }

                $sizegroupToCopy = StyleSizeGroup::where(
                    "mr_style_stl_id",
                    $request->style_id
                )->get();
                foreach ($sizegroupToCopy as $sizegroup) {
                    StyleSizeGroup::insert([
                        "mr_style_stl_id" => $stl_id,
                        "mr_product_size_group_id" =>
                        $sizegroup->mr_product_size_group_id,
                    ]);
                }

                $washToCopy = StlWashType::where(
                    "mr_style_stl_id",
                    $request->style_id
                )->get();
                foreach ($washToCopy as $wash) {
                    StlWashType::insert([
                        "mr_style_stl_id" => $stl_id,
                        "mr_wash_type_id" => $wash->mr_wash_type_id,
                    ]);
                }
                // Data copy from BomCosting and store
                $bomlist = BomCosting::where(
                    "mr_style_stl_id",
                    $request->style_id
                )->get();
                // dd($request->style_id);
                if (!empty($bomlist)) {
                    foreach ($bomlist as $bom) {
                        BomCosting::insert([
                            "mr_style_stl_id" => $stl_id,
                            "mr_material_category_mcat_id" =>
                            $bom->mr_material_category_mcat_id,
                            "mr_cat_item_id" => $bom->mr_cat_item_id,
                            "item_description" => $bom->item_description,
                            "clr_id" => $bom->clr_id,
                            "size" => $bom->size,
                            "mr_supplier_sup_id" => $bom->mr_supplier_sup_id,
                            "mr_article_id" => $bom->mr_article_id,
                            "mr_composition_id" => $bom->mr_composition_id,
                            "mr_construction_id" => $bom->mr_construction_id,
                            "uom" => $bom->uom,
                            "consumption" => $bom->consumption,
                            "extra_percent" => $bom->extra_percent,
                            "bom_term" => $bom->bom_term,
                            "precost_fob" => $bom->precost_fob,
                            "precost_lc" => $bom->precost_lc,
                            "precost_freight" => $bom->precost_freight,
                            "precost_req_qty" => $bom->precost_req_qty,
                            "precost_unit_price" => $bom->precost_unit_price,
                            "precost_value" => $bom->precost_value,
                        ]);
                    }
                }

                // Data copy from Bom Other Costing and store
                $otherbomlist = BomOtherCosting::where(
                    "mr_style_stl_id",
                    $request->style_id
                )->get();
                if (!empty($otherbomlist)) {
                    foreach ($otherbomlist as $otherbom) {
                        BomOtherCosting::insert([
                            "mr_style_stl_id" => $stl_id,
                            "testing_cost" => $otherbom->testing_cost,
                            "cm" => $otherbom->cm,
                            "commercial_cost" => $otherbom->commercial_cost,
                            "net_fob" => $otherbom->net_fob,
                            "buyer_comission_percent" =>
                            $otherbom->buyer_comission_percent,
                            "buyer_fob" => $otherbom->buyer_fob,
                            "agent_comission_percent" =>
                            $otherbom->agent_comission_percent,
                            "agent_fob" => $otherbom->agent_fob,
                        ]);
                    }
                }

                // Data copy from Style operation cost and store
                $Operationcostlist = OperationCost::where(
                    "mr_style_stl_id",
                    $request->style_id
                )->get();
                if (!empty($otherbomlist)) {
                    foreach ($Operationcostlist as $opcost) {
                        OperationCost::insert([
                            "mr_style_stl_id" => $stl_id,
                            "mr_operation_opr_id" =>
                            $opcost->mr_operation_opr_id,
                            "opr_type" => $opcost->opr_type,
                            "uom" => $opcost->uom,
                            "unit_price" => $opcost->unit_price,
                        ]);
                    }
                }

                // Data copy from Style costing approval and store
                $stlapplovalList = StyleCostApproval::where(
                    "mr_style_stl_id",
                    $request->style_id
                )->get();
                if (!empty($stlapplovalList)) {
                    foreach ($stlapplovalList as $approval) {
                        StyleCostApproval::insert([
                            "mr_style_stl_id" => $stl_id,
                            "title" => $approval->title,
                            "submit_by" => $approval->submit_by, //auth()->user()->associate_id
                            "submit_to" => $approval->submit_to,
                            "comments" => $approval->comments,
                            "status" => $approval->status,
                            "created_on" => $approval->created_on,
                            "level" => $approval->level,
                        ]);
                    }

                    $this->logFileWrite("Style Bulk Created", $stl_id);
                }
                DB::commit();

                return redirect("merch/style/style_new_edit/" . $stl_id)->with(
                    "success",
                    "Bulk Created Successfully !!"
                );
            } else {
                return back()
                    ->withInput()
                    ->with("error", "Please try again.");
            }
        } catch (\Exception $e) {
            DB::rollback();
            $bug = $e->getMessage();
            return redirect()
                ->back()
                ->with("error", $bug);
        }
    }

    public function getStyleSteps($id)
    {
        $data = [];
        $data["bom"] = DB::table("mr_stl_bom_n_costing")
            ->where("mr_style_stl_id", $id)
            ->first();

        $data["costing"] = DB::table("mr_stl_bom_other_costing")
            ->where("mr_style_stl_id", $id)
            ->first();

        // $data['approval'] = DB::table('mr_stl_costing_approval')
        //     ->leftJoin('users', 'mr_stl_costing_approval.submit_to', 'users.associate_id')
        //     ->where('mr_style_stl_id', $id)
        //     ->first();
        $data["approval"] = DB::table("mr_style")
            ->where("stl_id", $id)
            ->value("costing_status");

        return view("merch/style/style_steps", compact("data", "id"))->render();
    }

    public function getStyleProfileTest($styleId = null)
    {
        $id_on = $styleId;
        $stylebom_id = $styleId;
        $style = DB::table("mr_style AS s")
            ->select(
                "s.stl_id",
                "s.stl_type",
                "s.stl_no",
                "b.b_name",
                "t.prd_type_name",
                "g.gmt_name",
                "s.stl_product_name",
                "s.stl_description",
                "se.se_name",
                "s.stl_smv",
                "s.stl_img_link",
                "s.stl_addedby",
                "s.stl_added_on",
                "s.updated_by",
                "s.updated_at",
                "s.stl_status",
                "s.techpack",
                "s.costing_status"
            )
            ->leftJoin("mr_buyer AS b", "b.b_id", "=", "s.mr_buyer_b_id");

        if (
            !auth()
                ->user()
                ->hasRole("Super Admin")
        ) {
            if (!login_user_team()->isEmpty()) {
                $style->whereIn("s.mr_team_id", login_user_team());
            } else {
                $style->whereIn(
                    "b.b_id",
                    auth()
                        ->user()
                        ->buyer_permissions()
                );
            }
        }

        // ->whereIn('b.b_id', auth()->user()->buyer_permissions())
        $style = $style
            ->leftJoin(
                "mr_product_type AS t",
                "t.prd_type_id",
                "=",
                "s.prd_type_id"
            )
            ->leftJoin("mr_garment_type AS g", "g.gmt_id", "=", "s.gmt_id")
            ->leftJoin("mr_season AS se", "se.se_id", "=", "s.mr_season_se_id")
            ->where("s.stl_id", $stylebom_id)
            ->first();
        if ($style) {
            function multiexplode($delimiters, $string)
            {
                $ready = str_replace($delimiters, $delimiters[0], $string);
                $launch = explode($delimiters[0], $ready);
                return $launch;
            }

            $text = $style->techpack;
            $exploded = multiexplode(["/", ".", "¿"], $text);
            // dd (count($exploded));
            if (count($exploded) == 1) {
                $uploaded_techpack = null;
            } else {
                $uploaded_techpack = $exploded[4] . "." . end($exploded);
            }
            //dd($uploaded_techpack);exit;

            $styleImages = DB::table("mr_style_image")
                ->where("mr_stl_id", $stylebom_id)
                ->get();

            //sampleTypes
            $style_steps = $this->getStyleSteps($styleId);
            $samples = DB::table("mr_stl_sample AS ss")
                ->select(
                    DB::raw(
                        "GROUP_CONCAT(st.sample_name SEPARATOR ', ') AS name"
                    )
                )
                ->leftJoin(
                    "mr_sample_type AS st",
                    "st.sample_id",
                    "ss.sample_id"
                )
                ->where("ss.stl_id", $stylebom_id)
                ->first();

            //operations
            $operations = DB::table("mr_style_operation_n_cost AS oc")
                ->select("o.opr_name")
                ->select(
                    DB::raw("GROUP_CONCAT(o.opr_name SEPARATOR ', ') AS name")
                )
                ->leftJoin(
                    "mr_operation AS o",
                    "o.opr_id",
                    "oc.mr_operation_opr_id"
                )
                ->where("oc.mr_style_stl_id", $stylebom_id)
                ->first();

            //machines
            $machines = DB::table("mr_style_sp_machine AS sm")
                ->select(
                    DB::raw(
                        "GROUP_CONCAT(m.spmachine_name SEPARATOR ', ') AS name"
                    )
                )
                ->leftJoin(
                    "mr_special_machine AS m",
                    "m.spmachine_id",
                    "sm.spmachine_id"
                )
                ->where("sm.stl_id", $stylebom_id)
                ->first();

            //style bom information
            $styleCatMcats = collect(
                DB::table("mr_stl_bom_n_costing")
                    ->leftJoin(
                        "mr_material_category",
                        "mr_stl_bom_n_costing.mr_material_category_mcat_id",
                        "=",
                        "mr_material_category.mcat_id"
                    )
                    ->leftJoin(
                        "mr_cat_item",
                        "mr_stl_bom_n_costing.mr_cat_item_id",
                        "=",
                        "mr_cat_item.id"
                    )
                    ->leftJoin(
                        "mr_supplier",
                        "mr_stl_bom_n_costing.mr_supplier_sup_id",
                        "=",
                        "mr_supplier.sup_id"
                    )
                    ->leftJoin(
                        "mr_article",
                        "mr_stl_bom_n_costing.mr_article_id",
                        "=",
                        "mr_article.id"
                    )
                    ->leftJoin(
                        "mr_composition",
                        "mr_stl_bom_n_costing.mr_composition_id",
                        "=",
                        "mr_composition.id"
                    )
                    ->leftJoin(
                        "mr_construction",
                        "mr_stl_bom_n_costing.mr_construction_id",
                        "=",
                        "mr_construction.id"
                    )
                    ->leftJoin(
                        "mr_material_color",
                        "mr_stl_bom_n_costing.clr_id",
                        "=",
                        "mr_material_color.clr_id"
                    )
                    ->where(
                        "mr_stl_bom_n_costing.mr_style_stl_id",
                        $stylebom_id
                    )
                    ->get()
            )
                ->groupBy("mcat_name")
                ->map(function ($q) {
                    $category = collect($q)
                        ->groupBy("item_name")
                        ->map(function ($i) {
                            $item = collect($i);
                            return $item;
                        })
                        ->all();
                    return $category;
                });

            $special_operations = DB::table("mr_style_operation_n_cost AS oc")
                ->leftJoin(
                    "mr_operation AS o",
                    "oc.mr_operation_opr_id",
                    "=",
                    "o.opr_id"
                )
                ->where("oc.mr_style_stl_id", $stylebom_id)
                ->where("oc.opr_type", 2)
                ->get();

            $other_cost = BomOtherCosting::where(
                "mr_style_stl_id",
                $stylebom_id
            )->first();
            // dd($other_cost);exit;
            $orders = DB::table("mr_order_entry")
                ->leftJoin(
                    "mr_buyer",
                    "mr_order_entry.mr_buyer_b_id",
                    "=",
                    "mr_buyer.b_id"
                )
                ->leftJoin(
                    "mr_brand",
                    "mr_order_entry.mr_brand_br_id",
                    "=",
                    "mr_brand.br_id"
                )
                ->leftJoin(
                    "mr_season",
                    "mr_order_entry.mr_season_se_id",
                    "=",
                    "mr_season.se_id"
                )
                ->where("mr_style_stl_id", $stylebom_id)
                ->get();
            // $styleImages = DB::table('mr_style_image')->where('mr_stl_id',$stylebom_id)->get();

            $styleImages = [];

            // dd($styleCatMcats);
            return view(
                "merch.style.style_profile_test",
                compact(
                    "style",
                    "samples",
                    "operations",
                    "machines",
                    "styleImages",
                    "stylebom_id",
                    "styleCatMcats",
                    "other_cost",
                    "special_operations",
                    "orders",
                    "style_steps",
                    "uploaded_techpack",
                    "id_on"
                )
            );
        } else {
            return redirect("merch/style/style_list")->with(
                "error",
                "Permission Denied!"
            );
        }
    }

    public function getStyleProfile(Request $request, $styleId = null)
    {
        $view_type = $request->view_type;
        $stylebom_id = $styleId;
        $style = DB::table("mr_style AS s")
            ->select(
                "s.stl_id",
                "s.stl_type",
                "s.stl_no",
                "b.b_name",
                "t.prd_type_name",
                "g.gmt_name",
                "s.stl_product_name",
                "s.stl_description",
                "se.se_name",
                "s.stl_smv",
                "s.stl_img_link",
                "s.stl_addedby",
                "s.stl_added_on",
                "s.updated_by",
                "s.updated_at",
                "s.stl_status",
                "s.techpack",
                "s.costing_status"
            )
            ->leftJoin("mr_buyer AS b", "b.b_id", "=", "s.mr_buyer_b_id")
            ->whereIn(
                "b.b_id",
                auth()
                    ->user()
                    ->buyer_permissions()
            );

        // if (
        //     !auth()
        //         ->user()
        //         ->hasRole("Super Admin")
        // ) {

        //     if (!login_user_team()->isEmpty()) {
        //         $style->where(function ($q) {
        //             $q->whereIn("s.mr_team_id", login_user_team())->orWhere(
        //                 "s.mr_team_id",
        //                 null
        //             );
        //         });
        //     }
        // }

        // ->whereIn('b.b_id', auth()->user()->buyer_permissions())
        $style = $style
            ->leftJoin(
                "mr_product_type AS t",
                "t.prd_type_id",
                "=",
                "s.prd_type_id"
            )
            ->leftJoin("mr_garment_type AS g", "g.gmt_id", "=", "s.gmt_id")
            ->leftJoin("mr_season AS se", "se.se_id", "=", "s.mr_season_se_id")
            ->where("s.stl_id", $stylebom_id)
            ->first();
        if ($style) {
            function multiexplode($delimiters, $string)
            {
                $ready = str_replace($delimiters, $delimiters[0], $string);
                $launch = explode($delimiters[0], $ready);
                return $launch;
            }

            $text = $style->techpack;
            $exploded = multiexplode(["/", ".", "¿"], $text);
            // dd (count($exploded));
            if (count($exploded) == 1) {
                $uploaded_techpack = null;
            } else {
                $uploaded_techpack = $exploded[4] . "." . end($exploded);
            }
            //dd($uploaded_techpack);exit;

            $styleImages = DB::table("mr_style_image")
                ->where("mr_stl_id", $stylebom_id)
                ->get();

            //sampleTypes
            $style_steps = $this->getStyleSteps($styleId);
            $samples = DB::table("mr_stl_sample AS ss")
                ->select(
                    DB::raw(
                        "GROUP_CONCAT(st.sample_name SEPARATOR ', ') AS name"
                    )
                )
                ->leftJoin(
                    "mr_sample_type AS st",
                    "st.sample_id",
                    "ss.sample_id"
                )
                ->where("ss.stl_id", $stylebom_id)
                ->first();

            //operations
            $operations = DB::table("mr_style_operation_n_cost AS oc")
                ->select("o.opr_name")
                ->select(
                    DB::raw("GROUP_CONCAT(o.opr_name SEPARATOR ', ') AS name")
                )
                ->leftJoin(
                    "mr_operation AS o",
                    "o.opr_id",
                    "oc.mr_operation_opr_id"
                )
                ->where("oc.mr_style_stl_id", $stylebom_id)
                ->first();

            //machines
            $machines = DB::table("mr_style_sp_machine AS sm")
                ->select(
                    DB::raw(
                        "GROUP_CONCAT(m.spmachine_name SEPARATOR ', ') AS name"
                    )
                )
                ->leftJoin(
                    "mr_special_machine AS m",
                    "m.spmachine_id",
                    "sm.spmachine_id"
                )
                ->where("sm.stl_id", $stylebom_id)
                ->first();

            //style bom information
            $styleCosting = DB::table("mr_stl_bom_n_costing")
                ->leftJoin(
                    "mr_material_category",
                    "mr_stl_bom_n_costing.mr_material_category_mcat_id",
                    "=",
                    "mr_material_category.mcat_id"
                )
                ->leftJoin(
                    "mr_cat_item",
                    "mr_stl_bom_n_costing.mr_cat_item_id",
                    "=",
                    "mr_cat_item.id"
                )
                ->leftJoin(
                    "mr_supplier",
                    "mr_stl_bom_n_costing.mr_supplier_sup_id",
                    "=",
                    "mr_supplier.sup_id"
                )
                ->leftJoin(
                    "mr_article",
                    "mr_stl_bom_n_costing.mr_article_id",
                    "=",
                    "mr_article.id"
                )
                ->leftJoin(
                    "mr_composition",
                    "mr_stl_bom_n_costing.mr_composition_id",
                    "=",
                    "mr_composition.id"
                )
                ->leftJoin(
                    "mr_construction",
                    "mr_stl_bom_n_costing.mr_construction_id",
                    "=",
                    "mr_construction.id"
                )
                ->leftJoin(
                    "mr_material_color",
                    "mr_stl_bom_n_costing.clr_id",
                    "=",
                    "mr_material_color.clr_id"
                )
                ->where("mr_stl_bom_n_costing.mr_style_stl_id", $stylebom_id)
                ->get();
            $styleCatMcats = collect($styleCosting)->groupBy("mcat_name", true);
            $styleCatMcatFabs = collect($styleCosting)->where(
                "mr_material_category_mcat_id",
                1
            );
            $styleCatMcatSwings = collect($styleCosting)->where(
                "mr_material_category_mcat_id",
                2
            );
            $styleCatMcatFinishing = collect($styleCosting)->where(
                "mr_material_category_mcat_id",
                3
            );

            $special_operations = DB::table("mr_style_operation_n_cost AS oc")
                ->leftJoin(
                    "mr_operation AS o",
                    "oc.mr_operation_opr_id",
                    "=",
                    "o.opr_id"
                )
                ->where("oc.mr_style_stl_id", $stylebom_id)
                ->where("oc.opr_type", 2)
                ->get();

            $other_cost = BomOtherCosting::where(
                "mr_style_stl_id",
                $stylebom_id
            )->first();
            // dd($other_cost);exit;
            // $orders = DB::table('mr_order_entry')
            //     ->leftJoin('mr_buyer', 'mr_order_entry.mr_buyer_b_id', '=', 'mr_buyer.b_id')
            //     ->leftJoin('mr_brand', 'mr_order_entry.mr_brand_br_id', '=', 'mr_brand.br_id')
            //     ->leftJoin('mr_season', 'mr_order_entry.mr_season_se_id', '=', 'mr_season.se_id')
            //     ->where('mr_style_stl_id', $stylebom_id)
            //     ->get();
            // $styleImages = DB::table('mr_style_image')->where('mr_stl_id',$stylebom_id)->get();

            $styleImages = [];

            $costing_history = DB::table("mr_common_approval as mca")
                ->leftJoin("users as u", "mca.causer_id", "=", "u.id")
                ->leftJoin(
                    "approval_process_details as apd",
                    "mca.process_id",
                    "=",
                    "apd.id"
                )
                ->select(
                    "mca.*",
                    "apd.label_name",
                    "apd.serial",
                    "apd.status as process_status",
                    "apd.stage",
                    "u.name as user_name"
                )
                ->where([
                    ["mca.subject_id", $styleId],
                    ["mca.approval_name", "style_costing"],
                ])
                ->orderBy("mca.id", "asc")
                ->get();
            $costing_history = collect($costing_history)->map(function ($q) {
                $q->notified_users = "";
                if (!empty($q->notified_id) && $q->status == 0) {
                    $notified_users = explode(",", $q->notified_id);
                    $users = User::whereIn("id", $notified_users)->get();
                    $users = collect($users)
                        ->pluck("name")
                        ->all();
                    $q->notified_users = implode(", ", $users);
                }

                return $q;
            });
            return view(
                "merch.style.style_profile_new",
                compact(
                    "style",
                    "samples",
                    "operations",
                    "machines",
                    "styleImages",
                    "stylebom_id",
                    "styleCatMcats",
                    "styleCatMcatFabs",
                    "styleCatMcatSwings",
                    "styleCatMcatFinishing",
                    "other_cost",
                    "special_operations",
                    // "orders",
                    "style_steps",
                    "uploaded_techpack",
                    "costing_history",
                    "view_type"
                )
            );
        } else {
            if ($view_type == "ie_view") {
                return redirect("industrial_engineering/style_list")->with(
                    "error",
                    "Permission Denied!"
                );
            }
            return redirect("merch/style/style_list")->with(
                "error",
                "Permission Denied!"
            );
        }
    }

    # Write Every Events in Log File
    public function logFileWrite($message, $event_id)
    {
        $log_message =
            date("Y-m-d H:i:s") .
            " \"" .
            Auth()->user()->associate_id .
            "\" " .
            $message .
            " " .
            $event_id .
            PHP_EOL;
        $log_message .= file_get_contents("assets/log.txt");
        file_put_contents("assets/log.txt", $log_message);
    }

    public function getStyleInfo(Request $e){
        $fullCode = $e->stl_no;
        $parts = explode('-', $fullCode);
        $rsp = [];
        for ($i = count($parts) - 1; $i > 0; $i--) {
            $partial = implode('-', array_slice($parts, 0, $i));
            $match = Style::where('stl_no', $partial)
            ->where('mr_buyer_b_id', $e->b_id)
            ->select('mr_season_se_id','mr_brand_br_id','prd_type_id','gmt_id')
            ->first();

            if ($match) {
                $rsp['mr_season_se_id'] = (int) $match->mr_season_se_id;
                $rsp['mr_brand_br_id'] = (int) $match->mr_brand_br_id;
                $rsp['prd_type_id'] = (int) $match->prd_type_id;
                $rsp['gmt_id'] = (int) $match->gmt_id;
                break;
            }
        }
        
        return $rsp;
    }

    //check style no
    public function checkStlNo(Request $request)
    {
        $status = "no";
        $input = $request->all();
        try {
            $getStyle = Style::checkStyleNoTextWise($input);
            if (!empty($getStyle)) {
                $status = "yes";
            }
            return $status;
        } catch (\Exception $e) {
            return $status;
        }
    }
    public function styleGallery()
    {
        $getStyle = Style::where("stl_img_link", "!=", null)
            ->orderBy("stl_id", "desc")
            ->paginate(10);
        return view("merch.style.style_gallery", compact("getStyle"));
    }

    # Style New Copy form
    public function styleNewCopyForm($id)
    {
        $stylelist = Style::groupBy("stl_no")
            ->orderBy("stl_id", "desc")
            ->pluck("stl_no", "stl_id");
        if (!empty($request->style_no)) {
            $id = $request->style_no;
            $buyerList = Buyer::pluck("b_name", "b_id");
            $productTypeList = ProductType::where('status', 1)->pluck(
                "prd_type_name",
                "prd_type_name"
            );
            $operationList = Operation::pluck("opr_name", "opr_id");
            $machineList = Spmachine::pluck("spmachine_name", "spmachine_id");
            $garmentsTypeList = GarmentsType::where('status', 1)->pluck("gmt_name", "gmt_id");
            $sizegroupList = ProductSizeGroup::pluck("size_grp_name", "id");
            $country = Country::pluck("cnt_name", "cnt_name");
            $product = ProductSize::get();
            $sizegroup = ProductSize::pluck(
                "mr_product_pallete_name",
                "mr_product_size_group_id"
            );
            $buyer = Buyer::pluck("b_name", "b_id");
            $brand = Brand::pluck("br_name", "br_id");
            $wash = WashType::pluck("wash_name", "id");
            $style = DB::table("mr_style AS s")
                ->select("s.*", "b.b_name", "b.b_id", "p.*")
                ->leftJoin("mr_buyer AS b", "b.b_id", "=", "s.mr_buyer_b_id")
                ->leftJoin(
                    "mr_product_type AS p",
                    "p.prd_type_id",
                    "=",
                    "s.prd_type_id"
                )
                ->leftJoin("mr_garment_type AS g", "g.gmt_id", "=", "s.gmt_id")
                ->where("s.stl_id", $id)
                ->first();
            function multiexplode($delimiters, $string)
            {
                $ready = str_replace($delimiters, $delimiters[0], $string);
                $launch = explode($delimiters[0], $ready);
                return $launch;
            }

            $text = $style->techpack;
            $exploded = multiexplode(["/", ".", "¿"], $text);
            // dd (count($exploded));
            if (count($exploded) == 1) {
                $uploaded_techpack = null;
            } else {
                $uploaded_techpack = $exploded[4] . "." . end($exploded);
            }
            //dd($uploaded_techpack);
            $sampleTypeList = SampleType::where("b_id", $style->b_id)->pluck(
                "sample_name",
                "sample_id"
            );
            // $sizegroup        = ProductSize::where('b_id',$style->b_id)->where('size_grp_product_type',$style->prd_type_id)->pluck('mr_product_pallete_name', 'mr_product_size_group_id');
            $season = Season::where("b_id", "=", $style->b_id)->pluck(
                "se_name",
                "se_id"
            );

            $styleOps = OperationCost::where("mr_style_stl_id", $id)
                ->pluck("mr_operation_opr_id")
                ->toArray();

            //Operation List Show in Modal
            $operationList = Operation::get();
            $operationData = '<div class="col-xs-12"><div class="checkbox">';
            foreach ($operationList as $operation) {
                $checked = "";
                if ($operation->opr_type == 1) {
                    $checked .= "checked readonly  onclick='return false;'";
                }
                if (
                    $operation->opr_type != 1 &&
                    in_array($operation->opr_id, $styleOps)
                ) {
                    $checked .= "checked";
                }

                $operationData .=
                    "<label class='col-sm-2' style='padding:0px;'>
        <input name='operations[]' type='checkbox' class='ace' data-content-type='" .
                    $operation->opr_type .
                    "' value='" .
                    $operation->opr_id .
                    "'" .
                    $checked .
                    ">
        <span class='lbl'>" .
                    $operation->opr_name .
                    "</span>
        </label>";
            }
            $operationData .= "</div></div>";

            //Selected Operation Show
            $selectedOpData = "";
            $selectedStyleOps = Db::table("mr_style_operation_n_cost AS s")
                ->where("mr_style_stl_id", $id)
                ->select([
                    "s.style_op_id",
                    "o.opr_id",
                    "o.opr_name",
                    "o.opr_type",
                ])
                ->leftJoin(
                    "mr_operation AS o",
                    "o.opr_id",
                    "s.mr_operation_opr_id"
                )
                ->get();
            $tr_end = 0;
            $selectedOpData .=
                '<table class="table table-bordered" style="margin-bottom:0px;">';
            // $selectedOpData .= '<thead>';
            // $selectedOpData .= '<tr>';
            // $selectedOpData .= '<td colspan="3" class="text-center">Operations</td>';
            // $selectedOpData .= '</tr>';
            // $selectedOpData .= '</thead>';
            $selectedOpData .= "<tbody>";
            foreach ($selectedStyleOps as $k => $selOps) {
                if (!empty($selOps->opr_name)) {
                    if (strlen((string) ($k / 10)) === 1) {
                        $selectedOpData .= "<tr>";
                        $tr_end = $k + 9;
                    }
                    $selectedOpData .=
                        '<td style="border-bottom: 1px solid lightgray;">' .
                        $selOps->opr_name .
                        "</td>";
                    $selectedOpData .=
                        '<input type="hidden" name="opr_id[]" value="' .
                        $selOps->opr_id .
                        '"></input>';
                    $selectedOpData .=
                        '<input type="hidden" name="opr_type[]" value="' .
                        $selOps->opr_type .
                        '"></input>';
                    if ($tr_end == 10) {
                        $selectedOpData .= "</tr>";
                    }
                }
            }
            $selectedOpData .= "</tbody>";
            $selectedOpData .= "</table>";

            //wash modal
            $washCategoryList = WashCategory::get();
            $selectedWash = StlWashType::where("mr_style_stl_id", $id)
                ->pluck("mr_wash_type_id")
                ->toArray();
            $washData =
                '<div class="col-xs-12"><div class="checkbox" id="washStoreDiv">';
            foreach ($washCategoryList as $washCategory) {
                // wash type
                $washData .=
                    "<label class='col-sm-2' style='padding:0px;'>
          <span class='lbl'> " .
                    $washCategory->category_name .
                    "</span>";
                if (count($washCategory->mr_wash_type) > 0) {
                    $washData .= "<ul>";
                    foreach ($washCategory->mr_wash_type as $k => $wash) {
                        $checked = "";
                        if (!empty($selectedWash)) {
                            $checked =
                                in_array($wash->id, $selectedWash) !== false
                                ? 'checked="checked"'
                                : "";
                        }
                        $washName = $wash->wash_name;
                        $washData .= "<li style='list-style-type: none;'>";
                        $washData .= "<label style='padding:0px;'>";
                        $washData .=
                            "<input name='washType[]' type='checkbox' class='ace' value='" .
                            $wash->id .
                            "' " .
                            $checked .
                            ">";
                        $washData .=
                            "<span class='lbl'> " . $washName . "</span>";
                        $washData .= "</label>";
                        $washData .= "</li>";
                    }
                    $washData .= "</ul>";
                }
                $washData .= "</label>";
            }
            $washData .= "</div></div>";
            //Selected Wash Type Show
            $selectedWahsData = "";
            $selectedWashes = DB::table("mr_stl_wash_type AS s")
                ->leftJoin("mr_wash_type AS w", "w.id", "s.mr_wash_type_id")
                ->where("s.mr_style_stl_id", $id)
                ->select([
                    "s.id",
                    "s.mr_wash_type_id",
                    "w.wash_name",
                    "w.id as wash_id",
                ])
                ->get();
            $tr_end1 = 0;
            $selectedWahsData .=
                '<table class="table" style="margin-top: 30px;">';
            $selectedWahsData .= "<thead>";
            $selectedWahsData .= "<tr>";
            $selectedWahsData .=
                '<td colspan="3" class="text-center">Wash</td>';
            $selectedWahsData .= "</tr>";
            $selectedWahsData .= "</thead>";
            $selectedWahsData .= "<tbody>";
            // dd($selectedWashes);
            foreach ($selectedWashes as $k => $selW) {
                if (strlen((string) ($k / 3)) === 1) {
                    $selectedWahsData .= "<tr>";
                    $tr_end1 = $k + 2;
                }

                $selectedWahsData .=
                    '<td style="border-bottom: 1px solid lightgray;">' .
                    $selW->wash_name .
                    "</td>";
                $selectedWahsData .=
                    '<input type="hidden" name="wash[]" value="' .
                    $selW->mr_wash_type_id .
                    '"></input>';

                if ($tr_end1 == 3 || $tr_end1 == 6 || $tr_end1 == 9) {
                    $selectedWahsData .= "</tr>";
                }
            }
            $selectedWahsData .= "</tbody>";
            $selectedWahsData .= "</table>";

            //dd($selectedWahsData);exit;
            $StyleSizeGroups = DB::table("mr_stl_size_group AS s")
                ->where("s.mr_style_stl_id", $id)
                ->select(["p.id", "size_grp_name"])
                ->leftJoin(
                    "mr_product_size_group AS p",
                    "p.id",
                    "s.mr_product_size_group_id"
                )
                ->get();

            //Size group list for modal
            $pdSizeList = DB::table("mr_product_type")->pluck(
                "prd_type_name",
                "prd_type_id"
            );
            //dd($style->prd_type_id);exit;
            $sizegroupList = ProductSizeGroup::where("b_id", $style->b_id)
                ->where(
                    "size_grp_product_type",
                    $pdSizeList[$style->prd_type_id]
                )
                ->select("size_grp_name", "id")
                ->get();

            $stl_sz_g = DB::table("mr_stl_size_group")
                ->where("mr_style_stl_id", $id)
                ->pluck("mr_product_size_group_id")
                ->toArray();

            $sizegroupListModal =
                '<div class="col-xs-12"><div class="checkbox">';

            foreach ($sizegroupList as $sgl) {
                if (in_array($sgl->id, $stl_sz_g)) {
                    $sizegroupListModal .=
                        "<label class='col-sm-2' style='padding:0px;'>
          <input name='sizeGroups[]' type='checkbox' class='ace' value='" .
                        $sgl->id .
                        "' checked>
          <span class='lbl'>" .
                        $sgl->size_grp_name .
                        "</span>
          </label>";
                } else {
                    $sizegroupListModal .=
                        "<label class='col-sm-2' style='padding:0px;'>
          <input name='sizeGroups[]' type='checkbox' class='ace' value='" .
                        $sgl->id .
                        "'>
          <span class='lbl'>" .
                        $sgl->size_grp_name .
                        "</span>
          </label>";
                }
            }
            $sizegroupListModal .= "</div></div>";

            //size group list show
            $sizeGroupDatatoShow = "";
            $j = 0;
            foreach ($StyleSizeGroups as $szs) {
                $dataRows = DB::table("mr_product_size")
                    ->where("mr_product_size_group_id", $szs->id)
                    ->get();
                $i = 0;
                $result =
                    '<table class="table table-bordered" style="margin-bottom:0px;"><thead><tr><th colspan="5">' .
                    $szs->size_grp_name .
                    "</th></tr></thead><tbody>";
                foreach ($dataRows as $row) {
                    if ($i == 0) {
                        $result .=
                            '<tr style="border-bottom: 1px solid lightgray;">';
                    }

                    $result .= "<td>" . $row->mr_product_pallete_name . "</td>";
                    $i++;

                    if ($i == 5) {
                        $i = 0;
                        $result .= "</tr>";
                    }
                }
                if ($i != 0) {
                    $result .= "</tr>";
                }

                $result .= "</tbody></table>";
                $result .=
                    '<input type="hidden" name="prdsz_id[]" value="' .
                    $szs->id .
                    '"></input>';

                $sizeGroupDatatoShow .= $result;
            }

            //./size group show
            $sizegroupListModal =
                '<div class="col-xs-12"><div class="checkbox">';
            foreach ($sizegroupList as $sgl) {
                $sizeList = ProductSize::where(
                    "mr_product_size_group_id",
                    $sgl->id
                )->pluck("mr_product_pallete_name", "id");
                if (in_array($sgl->id, $stl_sz_g)) {
                    $sizegroupListModal .=
                        "<label class='col-sm-2' style='padding:0px;'>
          <input name='sizeGroups[]' type='checkbox' class='ace' value='" .
                        $sgl->id .
                        "' checked>
          <span class='lbl'>" .
                        $sgl->size_grp_name .
                        "</span>";
                } else {
                    $sizegroupListModal .=
                        "<label class='col-sm-2' style='padding:0px;'>
          <input name='sizeGroups[]' type='checkbox' class='ace' value='" .
                        $sgl->id .
                        "'>
          <span class='lbl'>" .
                        $sgl->size_grp_name .
                        "</span>";
                }
                if (count($sizeList) > 0) {
                    $sizegroupListModal .= "<ul>";
                    foreach ($sizeList as $k => $size) {
                        $sizegroupListModal .= "<li>$size</li>";
                    }
                    $sizegroupListModal .= "</ul>";
                }
                $sizegroupListModal .= "</label>";
            }
            $sizegroupListModal .= "</div></div>";

            //size group list show
            $sizeGroupDatatoShow = "";
            $j = 0;
            foreach ($StyleSizeGroups as $szs) {
                $dataRows = DB::table("mr_product_size")
                    ->where("mr_product_size_group_id", $szs->id)
                    ->get();
                $i = 0;
                $result =
                    '<table class="table table-bordered" style="margin-bottom:0px;"><thead><tr><th colspan="5">' .
                    $szs->size_grp_name .
                    "</th></tr></thead><tbody>";
                foreach ($dataRows as $row) {
                    if ($i == 0) {
                        $result .=
                            '<tr style="border-bottom: 1px solid lightgray;">';
                    }

                    $result .= "<td>" . $row->mr_product_pallete_name . "</td>";
                    $i++;

                    if ($i == 5) {
                        $i = 0;
                        $result .= "</tr>";
                    }
                }
                if ($i != 0) {
                    $result .= "</tr>";
                }

                $result .= "</tbody></table>";
                $result .=
                    '<input type="hidden" name="prdsz_id[]" value="' .
                    $szs->id .
                    '"></input>';

                $sizeGroupDatatoShow .= $result;
            }

            //./size group show
            $stlsize = DB::table("mr_stl_size_group AS s")
                ->select("s.*", "p.id", "p.size_grp_name")
                ->leftJoin(
                    "mr_product_size_group AS p",
                    "p.id",
                    "=",
                    "s.mr_product_size_group_id"
                )
                ->where("s.mr_style_stl_id", $id)
                ->get();
            $stlwash = DB::table("mr_stl_wash_type AS sw")
                ->select("sw.*", "mw.id", "mw.wash_name")
                ->leftJoin(
                    "mr_wash_type AS mw",
                    "mw.id",
                    "=",
                    "sw.mr_wash_type_id"
                )
                ->where("sw.mr_style_stl_id", $id)
                ->get();

            $stlImageGallery = StyleImage::where("mr_stl_id", $id)->get();

            $style_id = $id;
            return view(
                "merch/style/style_new_copy_form",
                compact(
                    "stylelist",
                    "buyerList",
                    "country",
                    "productTypeList",
                    "operationList",
                    "machineList",
                    "garmentsTypeList",
                    "sizegroupList",
                    "sampleTypeList",
                    "buyer",
                    "brand",
                    "sizegroup",
                    "stlsize",
                    "wash",
                    "stlwash",
                    "season",
                    "style",
                    "stlImageGallery",
                    "operationData",
                    "selectedOpData",
                    "washData",
                    "selectedWahsData",
                    "sizeGroupDatatoShow",
                    "sizegroupListModal",
                    "style_id",
                    "pdSizeList",
                    "uploaded_techpack"
                )
            );
        } else {
            return view(
                "merch/style/style_new_copy_form",
                compact("stylelist")
            );
        }
    }

    # store New copy data
    public function storeNewCopy(Request $request)
    {
        $request->merge([
            "mr_buyer_b_id" => $request->b_id,
            "mr_season_se_id" => $request->se_id,
            "stl_type" => "Development",
        ]);
        /*$validator = Validator::make($request->all(), [
            "style_id" => "required",
            "prd_type_id" => "required",
            "gmt_id" => "required",
            "stl_no" => "required|max:30|unique:mr_style,stl_no,stl_type,mr_buyer_b_id,prd_type_id,mr_season_se_id,stl_year",
            'ie_unit' => 'required',
        ]);
        if ($validator->fails()) {
            $failedRules = $validator->failed();

            if (isset($failedRules["stl_no"]["CompositeUnique"])) {
                return back()
                    //->withErrors($validator)
                    ->withInput()
                    ->with(
                        "error",
                        "This value Buyer,Style Reference,Style Type, Product Type,Season already exists!"
                    );
            } else {
                return back()
                    ->withErrors($validator)
                    ->withInput()
                    ->with("error", "Incorrect Input!!");
            }
        } else {
            $chect_style_existency = Style::select('stl_no','mr_season_se_id','stl_year')
            ->where('stl_no', $request->stl_no)
            ->where('mr_season_se_id', $request->se_id)
            ->where('stl_year', $request->stl_year)
            ->exists();
            if($chect_style_existency){
                return back()
                    ->withInput()
                    ->with(
                        "error",
                        "This Style NO, Season, Year already exists!"
                    );
            }
        }*/
        $validator = Validator::make(
            $request->all(),
            [
                'style_id'    => 'required',
                'prd_type_id' => 'required',
                'gmt_id'      => 'required',
                'ie_unit'     => 'required',

                'stl_no' => [
                    'required',
                    'max:30',
                    Rule::unique('mr_style', 'stl_no')
                        ->where('mr_buyer_b_id', $request->mr_buyer_b_id)
                        ->where('mr_season_se_id', $request->se_id)
                        ->where('stl_year', $request->stl_year),
                ],
            ],
            [
                'stl_no.unique' =>
                    'This Buyer, Style Reference, Season, and Year combination already exists!',
                'stl_no.required' => 'Style Reference is required.',
                'stl_no.max'      => 'Style Reference may not be greater than 30 characters.',
            ]
        );

        if ($validator->fails()) {
            return back()
                ->withInput()
                ->withErrors($validator)
                ->with('error', 'Incorrect input!');
        }
        DB::beginTransaction();
        try {
            // dd($request->stone);
            $styleToCopy = Style::where("stl_id", $request->style_id)->first();
            $getStyle = Style::where("stl_id", $request->style_id)->first();
            if ($request->style_img_n != "") {
                $file = $request->file("style_img_n");
                $filename =
                    uniqid() . "." . $file->getClientOriginalExtension();
                $file = Image::make($file)->resize(800, null, function (
                    $constraint
                ) {
                    $constraint->aspectRatio();
                });
                //dd($file);
                $dir = "assets/files/style/" . $filename;
                //$file->move( public_path($dir) , $filename );
                $file->save($dir);
                $stlimg = $dir;
            } else {
                $stlimg = $getStyle->stl_img_link;
            }
            // dd($stlimg);exit;

            //Techpack upload

            $techpackimage = null;
            $techpackName = null;

            if ($request->hasFile("techpack")) {
                // techpack name with unique id
                // $file = $request->file('techpack');
                // $filename = uniqid() . '.' . $file->getClientOriginalExtension();
                // $dir  = '/assets/files/techpack/';
                // $file->move( public_path($dir) , $filename );
                // $techpackimage = $dir.$filename;
                // $techpackName = $file->getClientOriginalName();
                $file = $request->file("techpack");
                $filOriginalName = $file->getClientOriginalName();
                $fileName = explode(".", $filOriginalName);
                array_pop($fileName);

                $fileFullName =
                    implode($fileName) .
                    "¿" .
                    uniqid() .
                    "." .
                    $file->getClientOriginalExtension();
                $dir = "/assets/files/techpack/";
                $file->move(public_path($dir), $fileFullName);
                $techpackimage = $dir . $fileFullName;
            }

            $data = new Style();
            // Style Data Store
            $data->stl_year = $request->stl_year;
            $data->stl_type = $request->stl_order_type;
            $data->mr_buyer_b_id = $request->b_id;
            $data->local_agent = $request->agent_id;
            $data->prd_type_id = $request->prd_type_id;
            $data->stl_product_name = $this->quoteReplaceHtmlEntry(
                $request->stl_product_name
            );
            $data->stl_smv = $this->quoteReplaceHtmlEntry($request->stl_smv);
            $data->stl_no = $this->quoteReplaceHtmlEntry($request->stl_no);
            $data->gmt_id = $request->gmt_id;
            $data->stl_description = $this->quoteReplaceHtmlEntry(
                preg_replace("/\r|\n/", " ", $request->stl_description)
            );
            $data->mr_brand_br_id = $request->mr_brand_br_id;
            $data->mr_season_se_id = $request->se_id;
            $data->stl_img_link = $stlimg; //Image url
            $data->stl_addedby = !empty(Auth::id()) ? Auth::id() : null;
            $data->updated_by = null;
            $data->created_by = auth()->user()->id;
            $data->updated_at = null;
            $data->stl_status = 0;
            $data->gender = $request->gender;
            $data->unit_id = $styleToCopy->unit_id;
            $data->techpack = $techpackimage;
            $data->ie_unit_id = $request->ie_unit;
            $data->ie_status  = 1;
            $data->thread_library_status  =  $data->ie_unit ? 1 : 0;

            if ($data->save()) {
                $stl_id = $data->stl_id;
                // Store Style Special Machine
                $this->logFileWrite("New Style Saved", $stl_id);

                if (
                    is_array($request->style_img_multi) &&
                    sizeof($request->style_img_multi) > 0
                ) {
                    foreach ($request->style_img_multi as $k => $img) {
                        if ($img != "") {
                            $filename =
                                uniqid() .
                                "." .
                                $img->getClientOriginalExtension();
                            $img = Image::make($img);
                            if ($img->width() > 800) {
                                $img = $img->resize(800, null, function (
                                    $constraint
                                ) {
                                    $constraint->aspectRatio();
                                });
                            }

                            $stlImgLink = "assets/files/style/" . $filename;
                            $img->save($stlImgLink);
                            StyleImage::insert([
                                "mr_stl_id" => $stl_id,
                                "image" => $stlImgLink,
                            ]);
                        }
                    }
                }

                // Store operation wise smv smv_opr_id

                if (
                    is_array($request->smv_opr_id) &&
                    sizeof($request->smv_opr_id) > 0
                ) {
                    foreach ($request->smv_opr_id as $k => $oprSmv) {
                        if (
                            !empty($oprSmv) &&
                            $request->operation_smv[$k] != null
                        ) {
                            DB::table("mr_style_operation_smv")->insert([
                                "mr_style_stl_id" => $stl_id,
                                "mr_operation_opr_id" => $oprSmv,
                                "operation_smv" => $request->operation_smv[$k],
                            ]);
                        }
                    }
                }

                if (
                    is_array($request->style_img_multi_up) &&
                    sizeof($request->style_img_multi_up) > 0
                ) {
                    foreach ($request->style_img_multi_up as $k => $img) {
                        if ($img != "") {
                            $filename =
                                uniqid() .
                                "." .
                                $img->getClientOriginalExtension();
                            $img = Image::make($img);
                            if ($img->width() > 800) {
                                $img = $img->resize(800, null, function (
                                    $constraint
                                ) {
                                    $constraint->aspectRatio();
                                });
                            }
                            $id = $request->img_multi_up[$k];
                            $stlImgLink = "assets/files/style/" . $filename;
                            $img->save($stlImgLink);

                            $styleImage = StyleImage::find($id);
                            $styleImage->image = $stlImgLink;
                            $styleImage->save();
                        }
                    }
                }

                // Store Style Special Machine
                if (
                    is_array($request->machine_id) &&
                    sizeof($request->machine_id) > 0
                ) {
                    foreach ($request->machine_id as $machine) {
                        if (!empty($machine)) {
                            StyleSpecialMachine::insert([
                                "stl_id" => $stl_id,
                                "spmachine_id" => $machine,
                            ]);
                        }
                    }
                }

                // Store Style Sample
                if (
                    is_array($request->mr_sample_style) &&
                    sizeof($request->mr_sample_style) > 0
                ) {
                    foreach ($request->mr_sample_style as $sample) {
                        if (!empty($sample)) {
                            SampleStyle::insert([
                                "stl_id" => $stl_id,
                                "sample_id" => $sample,
                            ]);
                        }
                    }
                }

                // Store Style Size Group
                if (
                    is_array($request->prdsz_id) &&
                    sizeof($request->prdsz_id) > 0
                ) {
                    foreach ($request->prdsz_id as $psize) {
                        if (!empty($psize)) {
                            StyleSizeGroup::insert([
                                "mr_style_stl_id" => $stl_id,
                                "mr_product_size_group_id" => $psize,
                            ]);
                        }

                        $this->logFileWrite(
                            "Style Size Group Created",
                            DB::getPdo()->lastInsertId()
                        );
                    }
                }

                // Store Wash
                if (is_array($request->wash) && sizeof($request->wash) > 0) {
                    foreach ($request->wash as $swash) {
                        if (!empty($swash)) {
                            StlWashType::insert([
                                "mr_style_stl_id" => $stl_id,
                                "mr_wash_type_id" => $swash,
                            ]);
                        }

                        $this->logFileWrite(
                            "Style Wash Inserted",
                            DB::getPdo()->lastInsertId()
                        );
                    }
                }

                //stone types
                if (is_array($request->stone) && sizeof($request->stone) > 0) {
                    foreach ($request->stone as $sstone) {
                        if (!empty($sstone)) {
                            StlStoneType::insert([
                                "mr_style_stl_id" => $stl_id,
                                "mr_cat_item_id" => $sstone,
                            ]);
                        }

                        $this->logFileWrite(
                            "Style Stone Inserted",
                            DB::getPdo()->lastInsertId()
                        );
                    }
                }

                // Data copy from BomCosting and store
                $bomlist = BomCosting::where(
                    "mr_style_stl_id",
                    $request->style_id
                )->orderBy('sl', 'asc')->get();
                if (!empty($bomlist)) {
                    foreach ($bomlist as $bom) {
                        BomCosting::insert([
                            "mr_style_stl_id" => $stl_id,
                            "mr_material_category_mcat_id" => $bom->mr_material_category_mcat_id,
                            "mr_cat_item_id" => $bom->mr_cat_item_id,
                            "item_description" => $bom->item_description,
                            "clr_id" => $bom->clr_id,
                            "size" => $bom->size,
                            "mr_supplier_sup_id" => $bom->mr_supplier_sup_id,
                            "mr_article_id" => $bom->mr_article_id,
                            "mr_composition_id" => $bom->mr_composition_id,
                            "mr_construction_id" => $bom->mr_construction_id,
                            "uom" => $bom->uom,
                            "consumption" => $bom->consumption,
                            "extra_percent" => $bom->extra_percent,
                            "bom_term" => $bom->bom_term,
                            "precost_fob" => $bom->precost_fob,
                            "precost_lc" => $bom->precost_lc,
                            "precost_freight" => $bom->precost_freight,
                            "precost_req_qty" => $bom->precost_req_qty,
                            "precost_unit_price" => $bom->precost_unit_price,
                            "precost_value" => $bom->precost_value,
                            "depends_on" => $bom->depends_on,
                        ]);
                    }
                }
                // Update Style color
                if (is_array($request->clr_id) && sizeof($request->clr_id) > 0) {
                    MrStyleColor::where("stl_id", $request->style_id)->delete();
                    foreach ($request->clr_id as $key => $value) {
                        if (!empty($value)) {
                            MrStyleColor::insert([
                                "stl_id" => $request->style_id,
                                "clr_id" => $value,
                                "updated_by" => auth()->user()->id,
                                "created_by" => auth()->user()->id,
                                "updated_at" => date("Y-m-d H:i:s"),
                            ]);
                        }
                    }
                } else {
                    MrStyleColor::where("stl_id", $request->style_id)->delete();
                }
                //Data copy from Bom Other Costing and store
                $otherbomlist = BomOtherCosting::where(
                    "mr_style_stl_id",
                    $request->style_id
                )->get();
                if (!empty($otherbomlist)) {
                    foreach ($otherbomlist as $otherbom) {
                        BomOtherCosting::insert([
                            "mr_style_stl_id" => $stl_id,
                            "testing_cost" => $otherbom->testing_cost,
                            "cm" => $otherbom->cm,
                            "commercial_cost" => $otherbom->commercial_cost,
                            "net_fob" => $otherbom->net_fob,
                            "buyer_comission_percent" =>
                            $otherbom->buyer_comission_percent,
                            "buyer_fob" => $otherbom->buyer_fob,
                            "agent_comission_percent" =>
                            $otherbom->agent_comission_percent,
                            "agent_fob" => $otherbom->agent_fob,
                        ]);
                    }
                }
                // Update Style color
                if (is_array($request->clr_id) && sizeof($request->clr_id) > 0) {
                    MrStyleColor::where("stl_id", $request->style_id)->delete();
                    foreach ($request->clr_id as $key => $value) {
                        if (!empty($value)) {
                            MrStyleColor::insert([
                                "stl_id" => $request->style_id,
                                "clr_id" => $value,
                                "updated_by" => auth()->user()->id,
                                "created_by" => auth()->user()->id,
                                "updated_at" => date("Y-m-d H:i:s"),
                            ]);
                        }
                    }
                } else {
                    MrStyleColor::where("stl_id", $request->style_id)->delete();
                }

                // Data copy from Style operation cost and store
                $Operationcostlist = OperationCost::where(
                    "mr_style_stl_id",
                    $request->style_id
                )->get();
                foreach ($request->opr_id as $k => $opr) {
                    foreach ($Operationcostlist as $opcost) {
                        if ($opr == $opcost->mr_operation_opr_id) {
                            OperationCost::insert([
                                "mr_style_stl_id" => $stl_id,
                                "mr_operation_opr_id" =>
                                $opcost->mr_operation_opr_id,
                                "opr_type" => $opcost->opr_type,
                                "uom" => $opcost->uom,
                                "unit_price" => $opcost->unit_price,
                            ]);
                        }
                    }
                }
                $old_operation = [];
                foreach ($Operationcostlist as $opcost) {
                    $old_operation[] = $opcost->mr_operation_opr_id;
                }
                foreach ($request->opr_id as $k => $opr) {
                    $new_operation[] = $opr;
                }

                $difference = array_diff($new_operation, $old_operation);
                if (!empty($difference)) {
                    foreach ($difference as $key => $diff) {
                        OperationCost::insert([
                            "mr_style_stl_id" => $stl_id,
                            "mr_operation_opr_id" => $diff,
                            "opr_type" => $request->opr_type[$k],
                            "uom" => null,
                            "unit_price" => 0,
                        ]);
                    }
                }

                // Data copy from Style operation cost and store
                // $Operationcostlist= OperationCost::where('mr_style_stl_id', $request->style_id)->get();
                // if (!empty($Operationcostlist)){
                //   foreach ($Operationcostlist as  $opcost) {
                //     OperationCost::insert([
                //       "mr_style_stl_id"          => $stl_id,
                //       "mr_operation_opr_id"      => $opcost->mr_operation_opr_id,
                //       "opr_type"                 => $opcost->opr_type,
                //       "uom"                      => $opcost->uom,
                //       "unit_price"               => $opcost->unit_price

                //     ]);
                //   }
                // }

                // Store Style Operation
                // if (is_array($request->opr_id) && sizeof($request->opr_id) > 0)
                //   //dd($request->opr_id); exit;
                // foreach($request->opr_id as $k=>$opr) {
                //   if (!empty($opr)) {
                //     OperationCost::insert([
                //       "mr_style_stl_id"     => $stl_id,
                //       "mr_operation_opr_id" => $opr,
                //       "opr_type"            => $request->opr_type[$k]
                //     ]);
                //   }
                // }

                // Data copy from Style costing approval and store
                // $stlapplovalList= StyleCostApproval::where('mr_style_stl_id', $request->style_id)->get();
                // if (!empty($stlapplovalList)){
                //   foreach ($stlapplovalList as  $approval) {
                //     StyleCostApproval::insert([
                //       "mr_style_stl_id" =>  $stl_id,
                //       "title"           =>  $approval->title,
                //       "submit_by"       =>  $approval->submit_by, //auth()->user()->associate_id
                //       "submit_to"       =>  $approval->submit_to,
                //       "comments"        =>  $approval->comments,
                //       "status"          =>  $approval->status,
                //       "created_on"      =>  $approval->created_on,
                //       "level"           =>  $approval->level
                //     ]);
                //   }

                // }
                if (config('app.env') != 'local') {
                    $this->styleService->styleOrcStore($stl_id);
                }
                DB::commit();
                $this->logFileWrite(
                    "Style " . $request->style_id . " copied to ",
                    $stl_id
                );

                $notift_data["btn_link"] = url("industrial_engineering/style/style_profile/" . $stl_id . "?view_type=ie_view");

                $notift_data["subject"] = "New Style Create. $request->stl_no";
                $notift_data['body'] = 'This is to inform you that a new Style No. <b>"' . $request->stl_no . '"</b> has been created by <b>' . auth()->user()->name . '</b>.';
                $users = User::with(['employee'])->permission("IE Notification for Style Created")->get();

                if (!$users->isEmpty()) {
                    foreach ($users as $user) {
                        if (isset($user->employee->as_unit_id) && $user->employee->as_unit_id == $request->ie_unit) {
                            $user->notify(
                                (new NotifyWithEmail($notift_data))->delay(
                                    now()->addSeconds(2)
                                )
                            );
                        }
                    }
                }

                toastr()->success("Style Copied Successfully!!");
                return redirect("merch/style/style_list/");
            } else {
                toastr()->error("Something Wrong, Please try again");
                return back()->withInput();
            }
        } catch (\Exception $e) {
            DB::rollback();
            $bug = $e->getMessage();
            return redirect()
                ->back()
                ->with("error", $bug);
        }
    }

    public function getBrandsData(Request $request)
    {
        $brandList = Brand::where("b_id", $request->b_id);

        if($request->foc_tracking){
            $brandList = $brandList->get(["br_name", "br_id"]);
            return $brandList;
        }

        $brandList = $brandList->pluck(
            "br_name",
            "br_id"
        );
        return json_encode($brandList);
    }
    public function styleNewCopySearchForm(Request $request)
    {
        //color
        $colors = collect(material_color_by_id())
            ->map(function ($q) {
                if ($q->clr_addt_name != "") {
                    $q->clr_name = $q->clr_name . "/" . $q->clr_addt_name;
                } else {
                    $q->clr_name = $q->clr_name;
                }
                return $q;
            })
            ->pluck("clr_name", "clr_id")
            ->toArray();
        $stylelist = Style::groupBy("stl_no")
            ->orderBy("stl_id", "desc")
            ->pluck("stl_no", "stl_id");
        $unit = unit_by_id()->whereIn('hr_unit_id', [1,2,3]);
        if (!empty($request->style_no)) {
            $id = $request->style_no;
            $buyerList = Buyer::pluck("b_name", "b_id");
            $productTypeList = ProductType::where('status', 1)->pluck(
                "prd_type_name",
                "prd_type_id"
            );
            $operationList = Operation::pluck("opr_name", "opr_id");
            //$machineList      = Spmachine::pluck('spmachine_name', 'spmachine_id');
            $garmentsTypeList = GarmentsType::where('status', 1)->pluck("gmt_name", "gmt_id");
            $sizegroupList = ProductSizeGroup::pluck("size_grp_name", "id");
            $country = Country::pluck("cnt_name", "cnt_name");
            $product = ProductSize::get();
            $sizegroup = ProductSize::pluck(
                "mr_product_pallete_name",
                "mr_product_size_group_id"
            );
            $buyer = Buyer::pluck("b_name", "b_id");
            $brand = Brand::pluck("br_name", "br_id");
            $wash = WashType::pluck("wash_name", "id");
            $agents = collect(agents_by_id())
                ->pluck("agent_name", "id")
                ->toArray();

            $machineList = special_machine_by_id();
            $spSelectedMachine = DB::table("mr_style_sp_machine")
                ->where("stl_id", $id)
                ->pluck("spmachine_id")
                ->toArray();

            //$spSelectedMachineData = view('merch.common.get_special_machine', compact('machineList','spSelectedMachine'))->render();

            $style = DB::table("mr_style AS s")
                ->select("s.*", "b.b_name", "b.b_id", "p.*")
                ->leftJoin("mr_buyer AS b", "b.b_id", "=", "s.mr_buyer_b_id")
                ->leftJoin(
                    "mr_product_type AS p",
                    "p.prd_type_id",
                    "=",
                    "s.prd_type_id"
                )
                ->leftJoin("mr_garment_type AS g", "g.gmt_id", "=", "s.gmt_id")
                ->where("s.stl_id", $id)
                ->first();

            //get color
            $color = DB::table("mr_style_color")
                ->where("stl_id", $id)
                ->pluck("clr_id")
                ->toArray();

            function multiexplode($delimiters, $string)
            {
                $ready = str_replace($delimiters, $delimiters[0], $string);
                $launch = explode($delimiters[0], $ready);
                return $launch;
            }

            $text = $style->techpack;
            $exploded = multiexplode(["/", ".", "¿"], $text);
            // dd (count($exploded));
            if (count($exploded) == 1) {
                $uploaded_techpack = null;
            } else {
                $uploaded_techpack = $exploded[4] . "." . end($exploded);
            }
            // dd($uploaded_techpack);
            $sampleTypeList = SampleType::where("b_id", $style->b_id)->pluck(
                "sample_name",
                "sample_id"
            );
            $samples = DB::table("mr_stl_sample AS ss")
                ->where("ss.stl_id", $id)
                ->pluck("sample_id")
                ->toArray();
            // $sizegroup        = ProductSize::where('b_id',$style->b_id)->where('size_grp_product_type',$style->prd_type_id)->pluck('mr_product_pallete_name', 'mr_product_size_group_id');
            $season = Season::where("b_id", "=", $style->b_id)->pluck(
                "se_name",
                "se_id"
            );

            $styleOps = OperationCost::where("mr_style_stl_id", $id)
                ->pluck("mr_operation_opr_id")
                ->toArray();

            //Operation List Show in Modal
            $operationList = Operation::get();
            $operationData = '<div class="col-xs-12"><div class="checkbox">';
            foreach ($operationList as $operation) {
                $checked = "";
                if ($operation->opr_type == 1) {
                    $checked .= "checked readonly  onclick='return false;'";
                }
                if (
                    $operation->opr_type != 1 &&
                    in_array($operation->opr_id, $styleOps)
                ) {
                    $checked .= "checked";
                }

                $operationData .=
                    "<label class='col-sm-2' style='padding:0px;'>
        <input name='operations[]' type='checkbox' class='ace' data-content-type='" .
                    $operation->opr_type .
                    "' value='" .
                    $operation->opr_id .
                    "'" .
                    $checked .
                    ">
        <span class='lbl'>" .
                    $operation->opr_name .
                    "</span>
        </label>";
            }
            $operationData .= "</div></div>";

            // get selected operation
            $operationList = Db::table("mr_style_operation_n_cost AS s")
                ->where("mr_style_stl_id", $id)
                ->select([
                    "s.style_op_id",
                    "o.opr_id",
                    "o.opr_name",
                    "o.opr_type",
                    "o.image",
                ])
                ->leftJoin(
                    "mr_operation AS o",
                    "o.opr_id",
                    "s.mr_operation_opr_id"
                )
                ->get();
            $selectedOpData = view(
                "merch.common.get_default_selected_operation",
                compact("operationList")
            )->render();

            //wash modal
            $washCategoryList = WashCategory::get();
            $selectedWash = StlWashType::where("mr_style_stl_id", $id)
                ->pluck("mr_wash_type_id")
                ->toArray();

            $washData = view(
                "merch.common.get_wash_type",
                compact("washCategoryList", "selectedWash")
            )->render();

            //Selected Wash Type Show
            $selectedWahsData = "";
            $selectedWashes = DB::table("mr_stl_wash_type AS s")
                ->leftJoin("mr_wash_type AS w", "w.id", "s.mr_wash_type_id")
                ->where("s.mr_style_stl_id", $id)
                ->select([
                    "s.id",
                    "s.mr_wash_type_id",
                    "w.wash_name",
                    "w.id as wash_id",
                ])
                ->get();
            $tr_end1 = 0;
            $selectedWahsData .= '<table class="table">';
            $selectedWahsData .= "<tbody>";
            // dd($selectedWashes);
            foreach ($selectedWashes as $k => $selW) {
                if (strlen((string) ($k / 3)) === 1) {
                    $selectedWahsData .= "<tr>";
                    $tr_end1 = $k + 2;
                }

                $selectedWahsData .=
                    '<td style="border-bottom: 1px solid lightgray;">' .
                    $selW->wash_name .
                    "</td>";
                $selectedWahsData .=
                    '<input class="washType" type="hidden" name="wash[]" value="' .
                    $selW->mr_wash_type_id .
                    '"></input>';

                if ($tr_end1 == 3 || $tr_end1 == 6 || $tr_end1 == 9) {
                    $selectedWahsData .= "</tr>";
                }
            }
            $selectedWahsData .= "</tbody>";
            $selectedWahsData .= "</table>";

            //dd($selectedWahsData);exit;
            $StyleSizeGroups = DB::table("mr_stl_size_group AS s")
                ->where("s.mr_style_stl_id", $id)
                ->select(["p.id", "size_grp_name"])
                ->leftJoin(
                    "mr_product_size_group AS p",
                    "p.id",
                    "s.mr_product_size_group_id"
                )
                ->get();

            //Size group list for modal
            $pdSizeList = DB::table("mr_product_type")->pluck(
                "prd_type_name",
                "prd_type_id"
            );
            // dd($style->prd_type_id);
            if(isset($pdSizeList[$style->prd_type_id]))
            {
                $sizegroupList = ProductSizeGroup::where("b_id", $style->b_id)
                ->where(
                    "size_grp_product_type",
                    $pdSizeList[$style->prd_type_id]
                )
                ->select("size_grp_name", "id")
                ->get();
            }else{
                $sizegroupList = collect([]);
            }


            $stl_sz_g = DB::table("mr_stl_size_group")
                ->where("mr_style_stl_id", $id)
                ->pluck("mr_product_size_group_id")
                ->toArray();

            $sizegroupListModal =
                '<div class="col-xs-12"><div class="checkbox">';

            foreach ($sizegroupList as $sgl) {
                if (in_array($sgl->id, $stl_sz_g)) {
                    $sizegroupListModal .=
                        "<label class='col-sm-2' style='padding:0px;'>
          <input name='sizeGroups[]' type='checkbox' class='ace' value='" .
                        $sgl->id .
                        "' checked>
          <span class='lbl'>" .
                        $sgl->size_grp_name .
                        "</span>
          </label>";
                } else {
                    $sizegroupListModal .=
                        "<label class='col-sm-2' style='padding:0px;'>
          <input name='sizeGroups[]' type='checkbox' class='ace' value='" .
                        $sgl->id .
                        "'>
          <span class='lbl'>" .
                        $sgl->size_grp_name .
                        "</span>
          </label>";
                }
            }
            $sizegroupListModal .= "</div></div>";

            //size group list show
            $sizeGroupDatatoShow = "";
            $j = 0;
            foreach ($StyleSizeGroups as $szs) {
                $dataRows = DB::table("mr_product_size")
                    ->where("mr_product_size_group_id", $szs->id)
                    ->get();
                $i = 0;
                $result =
                    '<table class="table table-bordered" style="margin-bottom:0px;"><thead><tr><th colspan="5">' .
                    $szs->size_grp_name .
                    "</th></tr></thead><tbody>";
                foreach ($dataRows as $row) {
                    if ($i == 0) {
                        $result .=
                            '<tr style="border-bottom: 1px solid lightgray;">';
                    }

                    $result .= "<td>" . $row->mr_product_pallete_name . "</td>";
                    $i++;

                    if ($i == 5) {
                        $i = 0;
                        $result .= "</tr>";
                    }
                }
                if ($i != 0) {
                    $result .= "</tr>";
                }

                $result .= "</tbody></table>";
                $result .=
                    '<input type="hidden" name="prdsz_id[]" value="' .
                    $szs->id .
                    '"></input>';

                $sizeGroupDatatoShow .= $result;
            }

            //./size group show
            $sizegroupListModal =
                '<div class="col-xs-12"><div class="checkbox">';
            foreach ($sizegroupList as $sgl) {
                $sizeList = ProductSize::where(
                    "mr_product_size_group_id",
                    $sgl->id
                )->pluck("mr_product_pallete_name", "id");
                if (in_array($sgl->id, $stl_sz_g)) {
                    $sizegroupListModal .=
                        "<label class='col-sm-2' style='padding:0px;'>
          <input name='sizeGroups[]' type='checkbox' class='ace' value='" .
                        $sgl->id .
                        "' checked>
          <span class='lbl'>" .
                        $sgl->size_grp_name .
                        "</span>";
                } else {
                    $sizegroupListModal .=
                        "<label class='col-sm-2' style='padding:0px;'>
          <input name='sizeGroups[]' type='checkbox' class='ace' value='" .
                        $sgl->id .
                        "'>
          <span class='lbl'>" .
                        $sgl->size_grp_name .
                        "</span>";
                }
                if (count($sizeList) > 0) {
                    $sizegroupListModal .= "<ul>";
                    foreach ($sizeList as $k => $size) {
                        $sizegroupListModal .= "<li>$size</li>";
                    }
                    $sizegroupListModal .= "</ul>";
                }
                $sizegroupListModal .= "</label>";
            }
            $sizegroupListModal .= "</div></div>";

            //size group list show
            $sizeGroupDatatoShow = "";
            $j = 0;
            foreach ($StyleSizeGroups as $szs) {
                $dataRows = DB::table("mr_product_size")
                    ->where("mr_product_size_group_id", $szs->id)
                    ->get();
                $i = 0;
                $result =
                    '<table class="table table-bordered" style="margin-bottom:0px;"><thead><tr><th colspan="5">' .
                    $szs->size_grp_name .
                    "</th></tr></thead><tbody>";
                foreach ($dataRows as $row) {
                    if ($i == 0) {
                        $result .=
                            '<tr style="border-bottom: 1px solid lightgray;">';
                    }

                    $result .= "<td>" . $row->mr_product_pallete_name . "</td>";
                    $i++;

                    if ($i == 5) {
                        $i = 0;
                        $result .= "</tr>";
                    }
                }
                if ($i != 0) {
                    $result .= "</tr>";
                }

                $result .= "</tbody></table>";
                $result .=
                    '<input type="hidden" name="prdsz_id[]" value="' .
                    $szs->id .
                    '"></input>';

                $sizeGroupDatatoShow .= $result;
            }

            //./size group show
            $stlsize = DB::table("mr_stl_size_group AS s")
                ->select("s.*", "p.id", "p.size_grp_name")
                ->leftJoin(
                    "mr_product_size_group AS p",
                    "p.id",
                    "=",
                    "s.mr_product_size_group_id"
                )
                ->where("s.mr_style_stl_id", $id)
                ->get();
            $stlwash = DB::table("mr_stl_wash_type AS sw")
                ->select("sw.*", "mw.id", "mw.wash_name")
                ->leftJoin(
                    "mr_wash_type AS mw",
                    "mw.id",
                    "=",
                    "sw.mr_wash_type_id"
                )
                ->where("sw.mr_style_stl_id", $id)
                ->get();

            $stlImageGallery = StyleImage::where("mr_stl_id", $id)->get();

            $style_id = $id;
            $operationTypeWiseSmv = collect(operation_by_id())
                ->where("opr_type", 2)
                ->pluck("opr_id");
            //get selected operation smv
            $smvWiseOperation = DB::table("mr_style_operation_smv AS a")
                ->where("mr_style_stl_id", $id)
                ->select([
                    "a.id",
                    "o.opr_id",
                    "o.opr_name",
                    "o.opr_type",
                    "a.operation_smv",
                ])
                ->leftJoin(
                    "mr_operation AS o",
                    "o.opr_id",
                    "a.mr_operation_opr_id"
                )
                ->get();
            $sewingSmvCollection = collect($smvWiseOperation);
            $sewingSmv = $sewingSmvCollection->where("opr_type", 1);
            $otherSmv = $sewingSmvCollection->where("opr_type", 2);
            $operationSmv = collect($otherSmv)->pluck(
                "operation_smv",
                "opr_id"
            );

            $selectedOpSmvData = view(
                "merch.common.get_selected_operation_smv",
                compact("smvWiseOperation")
            )->render();
            
            //stone types
            $selectedStones = DB::table("mr_stl_stone_type AS s")
            ->leftJoin("mr_cat_item AS w", "w.id", "s.mr_cat_item_id")
            ->leftJoin("mr_material_sub_cat AS sub_cat", "sub_cat.msubcat_id", "w.mr_material_sub_cat_id")
            ->where("s.mr_style_stl_id", $id)
            ->select([
                "s.id",
                "s.mr_cat_item_id",
                "w.item_name as stone_name",
                "w.id as stone_id",
                'sub_cat.msubcat_name as sub_cat_name'
            ])
            ->get();  

            $mr_cat_items = MrMaterialSubCategory::with(['items'])->where('mcat_id', 6)->get();
            $arr = [];
            foreach($mr_cat_items as $mr_cat_item){
                $items = [];
                if(count($mr_cat_item->items) > 0){
                    foreach($mr_cat_item->items as $item){
                        $items[] = [
                            'id' => $item->id,
                            'name' => $item->item_name,
                        ];
                    }
                    $arr[] = [
                        'sub_cat_id' => $mr_cat_item->msubcat_id,
                        'sub_cat' => $mr_cat_item->msubcat_name,
                        'items' => $items
                    ];
                }
            }

            $stone_types = $arr;

            return view(
                "merch/style/style_new_copy_form",
                compact(
                    "color",
                    "sewingSmv",
                    "operationSmv",
                    "operationTypeWiseSmv",
                    "selectedOpSmvData",
                    "stylelist",
                    "agents",
                    "buyerList",
                    "country",
                    "productTypeList",
                    "operationList",
                    "machineList",
                    "spSelectedMachine",
                    "garmentsTypeList",
                    "sizegroupList",
                    "sampleTypeList",
                    "samples",
                    "buyer",
                    "brand",
                    "sizegroup",
                    "stlsize",
                    "wash",
                    "stlwash",
                    "season",
                    "style",
                    "stlImageGallery",
                    "operationData",
                    "selectedOpData",
                    "washData",
                    "selectedWahsData",
                    "sizeGroupDatatoShow",
                    "sizegroupListModal",
                    "sizeGroupDatatoShow",
                    "style_id",
                    "pdSizeList",
                    "uploaded_techpack",
                    "colors",
                    "color",
                    'unit',
                    'stone_types',
                    'selectedStones'
                )
            );
        } else {
            return view(
                "merch/style/style_new_copy_form",
                compact("stylelist")
            );
        }
    }

    public function unlockStyle(int $stlId)
    {
        $order = Style::findOrFail($stlId)->update([
            "costing_status" => "0",
            "updated_by" => auth()->user()->id,
            "updated_at" => date("Y-m-d H:i:s"),
        ]);

        if ($order) {
            $this->logFileWrite("Style Unlocked", $stlId);
            $data["status"] = "success";
            $data["message"] = "Style Unlocked Successfully";
        } else {
            $data["status"] = "error";
            $data["message"] = "Failed To Unlock Order!";
        }
        return response()->json($data);
    }

    public function stlOrdList($stlId)
    {
        $data["buyer"] = buyer_by_id();
        $data["unit"] = unit_by_id();
        $data["season"] = season_by_id();
        $data["brand"] = brand_by_id();
        $data["unitList"] = $data["unit"];
        $data["getOrder"] = OrderEntry::with("style")
            ->whereHas("style")
            ->whereIn(
                "mr_buyer_b_id",
                auth()
                    ->user()
                    ->buyer_permissions()
            )
            ->where("mr_style_stl_id", $stlId)
            ->get();
        $data["orderFOB"] = DB::table("mr_order_bom_other_costing")->pluck(
            "agent_fob",
            "mr_order_entry_order_id"
        );
        return view("merch.order.order_list", $data);
    }

    public function planOrdidSList(Request $request)
    {
        // dd($request->all());
        $input = $request->all();
        $data["buyer"] = buyer_by_id();
        $data["unit"] = unit_by_id();
        $data["season"] = season_by_id();
        $data["brand"] = brand_by_id();
        $data["product_type"] = product_type_by_id();
        $data["unitList"] = $data["unit"];
        $ordQuery = OrderEntry::with("style")
            ->whereHas("style")
            ->whereIn("mr_buyer_b_id", auth()->user()->buyer_permissions())
            ->where('mr_buyer_b_id', $request->b_id)
            ->when(isset($input['buyer']) && count($input['buyer']) > 0, function ($q) use ($input) {
                $q->whereIn('mr_buyer_b_id', $input['buyer']);
            });
        if(isset($input['prod_type']) && count($input['prod_type']) > 0){
            $ordQuery->whereHas('style',function($q) use ($input){
                $q->whereIn('prd_type_id', $input['prod_type']);
            });
        }
        if(isset($input['unit']) && count($input['unit']) > 0){
            $unitId = collect($data["unit"])->whereIn('hr_unit_short_name', $input['unit'])->pluck('hr_unit_id');
            if(count($unitId) > 0){
                $ordQuery->whereIn('unit_id', $unitId);
            }
        }
        if(isset($request->category) && $request->category == 'multi_date'){
            $ordQuery->whereBetween('order_delivery_date', [$request->s_date, $request->e_date]);
        }else{
            $ordQuery->whereIn("order_id", $request->ord_ids);
        }
        $data["getOrder"] = $ordQuery->get();
        $data["orderFOB"] = DB::table("mr_order_bom_other_costing")->pluck("agent_fob", "mr_order_entry_order_id");
        // dd($data['getOrder']);
        return view("merch.order.order_list", $data);
    }

    //new style controller methods
    public function updateThreadLibraryStatus($stl_id)
    {
        $data['status'] = 'error';
        $result = Style::findOrFail($stl_id);
        if($result->update(['thread_library_status' => $result->thread_library_status == 0 ? 1 : 3]))
        {
            $data['status'] = 'success';
            $data['message'] = 'Sent to IE successfully';
        }else{
            $data['message'] = 'Failed to send';
        }
        return response()->json($data);
    }
}
