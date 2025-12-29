<?php

namespace App\Services\Merch;

use App\Models\Hr\Unit;
use App\Models\Merch\BomCosting;
use App\Models\Merch\BomOtherCosting;
use App\Models\Merch\MrCommonApproval;
use App\Models\Merch\MrStyleColor;
use App\Models\Merch\MrTnaAction;
use App\Models\Merch\OperationCost;
use App\Models\Merch\OrderBomCostingBooking;
use App\Models\Merch\OrderBomOtherCosting;
use App\Models\Merch\OrderOperationNCost;
use App\Models\Merch\Style;
use App\Notifications\Merch\StyleCostingApprovalNotification;
use App\Packages\QueryExtra\QueryExtra;
use App\Repository\Merch\OrderRepository;
use App\Repository\Merch\PoRepository;
use App\Repository\Merch\StyleRepository;
use App\User;
use DB;
use Illuminate\Support\Facades\Cache;
use Image;

class StyleService
{
    protected $styleRepository;
    protected $orderRepository;
    protected $poRepository;
    public function __construct(StyleRepository $styleRepository, OrderRepository $orderRepository, PoRepository $poRepository)
    {
        ini_set('zlib.output_compression', 1);
        $this->styleRepository = $styleRepository;
        $this->orderRepository = $orderRepository;
        $this->poRepository = $poRepository;
    }

    public function styleStore($request)
    {
        $data['type'] = 'success';
        DB::beginTransaction();
        try {
            $input = $request->all();
            $styleInfo = $this->styleProcess($request);
            // style create
            $stlId = $this->styleRepository->store($styleInfo);

            // style multi image create
            $this->styleMultiImage($request->style_img_multi, $stlId);
            // style color
            $this->styleColor($request->color_id, $stlId);
            // t&a create
            $this->styleRepository->tnaBomStore($stlId);
            // process Style Operation
            $this->styleOperation($request->opr_id, $request->opr_type, $stlId);
            // process operation wise smv
            $this->styleOperationSmv($request->smv_opr_id, $request->operation_smv, $stlId);
            // process Style Special Machine
            $this->styleSpMachine($request->machine_id, $stlId);
            // process Style Sample
            $this->styleSample($request->mr_sample_style, $stlId);
            // process Style Size Group
            $this->styleSizeGroup($request->prdsz_id, $stlId);
            // process Wash
            $this->styleWashType($request->wash, $stlId);
            // process Stone
            $this->styleStoneType($request->stone, $stlId);
            // costing template sync
            $this->syncCostingTemplate($request->costing_template, $stlId);
            // style tech pack
            $this->styleMultiTechpack($request->techpack, $stlId);

            // oracle data inset
            if(config('app.env') != 'local'){
                $this->styleOrcStore($stlId);
            }

            DB::commit();
            $data['stl_id'] = $stlId;
            $data['message'] = "Style Successfully Created";
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            // dd($data);
            return $data;
        }
    }

    public function styleProcess($request)
    {
        $style = [];
        // Style Image Upload
        $style['stl_img_link'] = $request->style_img;
        if (isset($request->style_img_n) && $request->style_img_n != "") {
            $dir = 'assets/files/style/';
            $style['stl_img_link'] = $this->fileSore($request->file('style_img_n'), $dir, 'image');
        }

        // style tech-pack upload
        // if ($request->hasFile('techpack')) {
        //     $dir = 'assets/files/techpack/';
        //     $file = $request->file('techpack');
        //     $filOriginalName = $file->getClientOriginalName();
        //     $fileName = explode(".", $filOriginalName);
        //     array_pop($fileName);
        //     $fileFullName = implode($fileName) . '¿' . uniqid() . '.' . $file->getClientOriginalExtension();
        //     $style['techpack'] = $this->fileSore($request->file('techpack'), $dir, 'file', $fileFullName);
        // }

        $style['stl_type'] = $request->stl_order_type;
        $style['unit_id'] = auth()->user()->unit_permissions()[0];
        $style['mr_buyer_b_id'] = $request->b_id;
        $style['local_agent'] = $request->agent_id??null;
        $style['prd_type_id'] = $request->prd_type_id;
        $style['stl_product_name'] = isset($request->stl_product_name) && $request->stl_product_name != null?$this->quoteReplaceHtmlEntry($request->stl_product_name):null;
        $style['stl_smv'] = $this->quoteReplaceHtmlEntry($request->stl_smv);
        $style['stl_no'] = $this->quoteReplaceHtmlEntry($request->stl_no);
        $style['gmt_id'] = $request->gmt_id;
        $style['stl_description'] = $this->quoteReplaceHtmlEntry(preg_replace("/\r|\n/", " ", $request->stl_description));
        $style['mr_season_se_id'] = $request->se_id;
        $style['stl_year'] = $request->stl_year;
        $style['mr_brand_br_id'] = $request->mr_brand_br_id;
        $style['mr_team_id'] = $request->mr_team_id??null;
        $style['created_by'] = auth()->id()??41;
        $style['gender'] = $request->gender;
        $style['stl_garment_description'] = $request->garment_description??$request->stl_garment_description;
        $style['ie_unit_id'] = $request->ie_unit;
        $style['ie_status'] = $request->ie_unit ? 1 : 0;

        if (isset($request->costing_template) && $request->costing_template != '') {
            $style['bom_status'] = 1;
            $style['template_id'] = $request->costing_template;
        }

        return $style;
    }

    public function updateStyleBOMTnaAction($stlId)
    {
        MrTnaAction::where([
            'tna_action_id' => $stlId, 'tna_action_type' => 1, 'mr_tna_library_id' => 2,
        ])->update([
            'tna_action_date' => date('Y-m-d'),
            'updated_by' => auth()->user()->id,
        ]);
    }

    public function styleOperation($getOpr, $oprType, $stlId)
    {
        if (is_array($getOpr) && sizeof($getOpr) > 0) {
            $ins = [];
            foreach ($getOpr as $k => $opr) {
                if (!empty($opr)) {
                    $ins[] = [
                        "mr_style_stl_id" => $stlId,
                        "mr_operation_opr_id" => $opr,
                        "opr_type" => $oprType[$k],
                    ];
                }
            }
            if (count($ins) > 0) {
                // style operation create
                $this->styleRepository->stlOprCostStore($ins);
            }
        }
    }

    public function styleOperationSmv($getOprSmv, $operationSmv, $stlId)
    {
        if (is_array($getOprSmv) && sizeof($getOprSmv) > 0) {
            $ins = [];
            foreach ($getOprSmv as $k => $oprSmv) {
                if (!empty($oprSmv) && $operationSmv[$k] != null) {
                    $ins[] = [
                        "mr_style_stl_id" => $stlId,
                        "mr_operation_opr_id" => $oprSmv,
                        "operation_smv" => $operationSmv[$k],
                    ];
                }
            }
            if (count($ins) > 0) {
                // style operation smv create
                $this->styleRepository->stlOprSmvStore($ins);
            }
        }
    }

    public function styleSpMachine($getMachene, $stlId)
    {
        if (is_array($getMachene) && sizeof($getMachene) > 0) {
            $ins = [];
            foreach ($getMachene as $machine) {
                if (!empty($machine)) {
                    $ins[] = [
                        "stl_id" => $stlId,
                        "spmachine_id" => $machine,
                    ];
                }
            }
            if (count($ins) > 0) {
                // style special Machine create
                $this->styleRepository->stlMachineStore($ins);
            }
        }

    }

    public function styleSample($getSample, $stlId)
    {
        if (is_array($getSample) && sizeof($getSample) > 0) {
            $ins = [];
            foreach ($getSample as $sample) {
                if (!empty($sample)) {
                    $ins[] = [
                        "stl_id" => $stlId,
                        "sample_id" => $sample,
                    ];
                }
            }
            if (count($ins) > 0) {
                // style sample create
                $this->styleRepository->stlSampleStore($ins);
            }
        }
    }

    public function styleSizeGroup($getSizeGroup, $stlId)
    {
        if (is_array($getSizeGroup) && sizeof($getSizeGroup) > 0) {
            $ins = [];
            foreach ($getSizeGroup as $psize) {
                if (!empty($psize)) {
                    $ins[] = [
                        "mr_style_stl_id" => $stlId,
                        "mr_product_size_group_id" => $psize,
                    ];
                }
            }
            if (count($ins) > 0) {
                // style size group create
                $this->styleRepository->stlSizeGroupStore($ins);
            }
        }
    }
    
    public function styleStoneType($getStone, $stlId)
    {
        if (is_array($getStone) && sizeof($getStone) > 0) {
            $ins = [];
            foreach ($getStone as $sstone) {
                if (!empty($sstone)) {
                    $ins[] = [
                        "mr_style_stl_id" => $stlId,
                        "mr_cat_item_id" => $sstone,
                    ];
                }
            }
            if (count($ins) > 0) {
                // style wash create
                $this->styleRepository->stlStoneStore($ins);
            }
        }
    }

    public function styleWashType($getWash, $stlId)
    {
        if (is_array($getWash) && sizeof($getWash) > 0) {
            $ins = [];
            foreach ($getWash as $swash) {
                if (!empty($swash)) {
                    $ins[] = [
                        "mr_style_stl_id" => $stlId,
                        "mr_wash_type_id" => $swash,
                    ];
                }
            }
            if (count($ins) > 0) {
                // style wash create
                $this->styleRepository->stlWashStore($ins);
            }
        }
    }

    public function styleMultiImage($images, $stlId)
    {
        if (is_array($images) && sizeof($images) > 0) {
            $ins = [];
            foreach ($images as $k => $img) {
                if ($img != "") {
                    $dir = 'assets/files/style/';
                    $stlImgLink = $this->fileSore($img, $dir, 'image');
                    $ins[] = [
                        "mr_stl_id" => $stlId,
                        "image" => $stlImgLink,
                    ];
                }
            }
            if (count($ins) > 0) {
                // style wash create
                $this->styleRepository->stlImageStore($ins);
            }
        }
    }

    // style color create
    public function styleColor($color, $stlId)
    {
        if (is_array($color) && sizeof($color) > 0) {
            foreach ($color as $key => $value) {
                if (!empty($value))
                {
                    MrStyleColor::insert([
                        'stl_id' => $stlId,
                        'clr_id' => $value,
                        'created_at' => date('Y-m-d H:i:s'),
                        'created_by'=>auth()->user()->id
                    ]);
                }
            }
        }
    }

    public function syncCostingTemplate($templateId, $stlId)
    {

        if (isset($templateId) && $templateId != null) {
            $template = $this->styleRepository->getCostingTemplateById($templateId);
            // process bom n costing
            $this->bomNCosting($template->costTemplateCosting, $stlId);
            // process style operation n costing
            $this->oprNCost($template->costTemplateOpr, $stlId);
            // process style operation n costing
            $this->bomOtherCost($template->costTemplateSummary, $stlId);

            $this->updateStyleBOMTnaAction($stlId);
        }
    }

    public function bomNCosting($data, $stlId)
    {
        $uom = uom_by_id();

        if (isset($data) && count($data) > 0) {
            $bomNCost = collect($data)->map(function ($q) use ($stlId, $uom) {
                $q->mr_style_stl_id = $stlId;
                $q->mr_material_category_mcat_id = $q->mcat_id;
                $q->uom = $uom[$q->uom]->measurement_name ?? '';
                $q->precost_req_qty = $q->qty;
                $q->precost_value = 0;
                $q->created_by = auth()->user()->id;
                unset($q->cost_tem_id, $q->mcat_id, $q->qty, $q->total, $q->created_at, $q->updated_at, $q->id);
                return $q;
            })->toArray();
            $this->styleRepository->bomNcostStore($bomNCost);
        }

    }

    public function oprNCost($data, $stlId)
    {
        if (isset($data) && count($data) > 0) {
            $oprNCost = collect($data)->map(function ($q) use ($stlId) {
                $q->mr_style_stl_id = $stlId;
                $q->mr_operation_opr_id = $q->opr_id;
                unset($q->cost_tem_id, $q->opr_id, $q->created_at, $q->updated_at, $q->id);
                return $q;
            })->toArray();
            $this->styleRepository->oprNCostStore($oprNCost);

        }
    }

    public function bomOtherCost($data, $stlId)
    {
        if (isset($data) && count($data) > 0) {
            $mainCost = collect($data)->where('status', 0)->first();
            $headCost = ($mainCost->fabric_cost + $mainCost->trims_cost + $mainCost->embel_cost);
            $data = collect($data)->where('status', 1)->first();
            if ($data != '') {
                $data->net_fob = ($headCost + $data->testing_cost + $data->cm + $data->commercial_cost + $data->inspection_cost + $data->freight_cost + $data->courier_cost + $data->certificate_cost + $data->common_ho_cost);
                $data->buyer_fob = $data->net_fob + $data->buyer_comission_percent;
                $data->buyer_comission_percent = number_format(($data->buyer_comission_percent / $data->net_fob) * 100, 2);
                $data->agent_fob = ($data->buyer_fob + $data->agent_comission_percent);
                $data->agent_comission_percent = number_format(($data->agent_comission_percent / $data->buyer_fob) * 100, 2);
                $data->mr_style_stl_id = $stlId;
                $washCost = $data->wash_cost;
                unset($data->cost_tem_id, $data->fabric_cost, $data->trims_cost, $data->embel_cost, $data->id, $data->wash_cost, $data->status, $data->created_at, $data->updated_at);

                $this->styleRepository->bomOtherCostStore($data->toArray());

                // wash costing update or create
                if ($washCost > 0) {
                    $opr = collect(operation_by_id())->where('opr_name', 'Wash')->first();
                    if ($opr != null) {
                        $this->styleRepository->washOprCostStore($opr->opr_id, $opr->opr_type, $washCost, $stlId);
                    }
                }
            }
        }
    }

    public function quoteReplaceHtmlEntry($data)
    {
        if (strpos($data, "'") !== false) {
            return str_replace("'", "&#39;", $data);
        } elseif (strpos($data, '"') !== false) {
            return str_replace('"', "&#34;", $data);
        } else {
            return $data;
        }
    }

    public function fileSore($file, $dir, $fileType, $filename = null)
    {
        $extension = $file->getClientOriginalExtension();
        if ($filename === null) {
            if ($fileType == 'tech_pack') {
                // $filename = uniqid() . '.' . $file->getClientOriginalExtension();
                $filOriginalName = $file->getClientOriginalName();
                $fileNameExploded = explode(".", $filOriginalName);
                array_pop($fileNameExploded);
                $filename = implode($fileNameExploded) . '¿' . uniqid() . '.' . $file->getClientOriginalExtension();
            }else{
                $filename = uniqid() . '.' . $file->getClientOriginalExtension();
            }

        }

        $directory = $dir . date("Y") . '/' . date("m") . '/';
        //If the directory doesn't already exists.
        if (!is_dir($directory)) {
            //Create our directory.
            mkdir($directory, 0755, true);
        }

        if ($fileType == 'image') {
            $file = Image::make($file);
            if ($file->width() > 800) {
                $file = $file->resize(800, null, function ($constraint) {
                    $constraint->aspectRatio();
                });
            }

            $dir = $directory . $filename;
            $file->save($dir);
            $dir = '/' . $dir;
        } else {
            $directory = '/' . $directory;
            $file->move(public_path($directory), $filename);
            $dir = $directory . $filename;
        }

        return $dir;
    }

    public function styleCostingStore($request)
    {
        $data['type'] = 'success';
        DB::beginTransaction();
        try {
            $input = $request->all();
            // check item
            if(isset($request->fabric_bom)){
                foreach ($request->fabric_bom as $key => $value) {
                    if($value['depends_on'] == '0'){
                        if(!isset($value['color']['text']) || $value['color']['text'] == ''){
                            $data['type'] = 'error';
                            $data['message'] = 'Item Name - '.$value['item_name'].' - Color not found, Color is mandatory unless item dependent on none!';
                            return $data;
                        }
                    }
                    if(!isset($value['article']['text']) || $value['article']['text'] == ''){
                        $data['type'] = 'error';
                        $data['message'] = 'Item Name - '.$value['item_name'].' - Article not found, Article is mandatory for fabric category items!';
                        return $data;
                    }
                }
            }

            // style costing replace
            if (isset($request->load_ref_id) && $request->stl_id != $request->load_ref_id) {
                // style costing remove previous info
                $this->removeStlCosting($request->stl_id);
            }
            // style info
            // $style = $this->styleRepository->getStyle($request->stl_id, ['bom_status', 'costing_status', 'mr_team_id', 'mr_buyer_b_id']);
            $style = Style::findOrFail($request->stl_id);
            // dd($style);
            // costing create or update
            $bomCosting = [];
            if (count($request->fabric_bom) > 0 && count($request->trims_bom) > 0) {
                $bomCosting = array_merge($request->fabric_bom, $request->trims_bom);
            } else if (count($request->fabric_bom) > 0) {
                $bomCosting = $request->fabric_bom;
            } else if (count($request->trims_bom) > 0) {
                $bomCosting = $request->trims_bom;
            }
            $this->stlCostingProcess($bomCosting, $request->stl_id);
            // remove costing
            if (isset($input['remove_bom']) && count($input['remove_bom']) > 0) {
                $costingIds = array_column($input['remove_bom'], 'id');
                $this->styleRepository->removeSingleCosting($costingIds, $request->stl_id);
            }
            // special operation create or update
            $this->stlSpOperationProcess($request->spOper, $request->stl_id);
            // other costing create or update
            $otherCosting = [];
            $otherCosting = array_merge($request->summary, $request->commission);
            $otherCosting['net_fob'] = $request->to_summary['net_fob'];
            $otherCosting['buyer_fob'] = $request->to_summary['buyer_fob'];
            $otherCosting['agent_fob'] = $request->to_summary['agent_fob'];
            $otherCosting['updated_by'] = auth()->user()->id;
            unset($otherCosting['fabric_bom'], $otherCosting['trims_bom']);
            $this->styleRepository->stlOtherCostStore($otherCosting, $request->stl_id);
            // type approval process
            $this->styleUpdateProcess($style, $request->type);
            // oracle data inset
            if(config('app.env') != 'local'){
                $this->styleOrcStore($request->stl_id);
            }
            DB::commit();
            $data['message'] = "Style Successfully Created";
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }

    public function stlCostingProcess($data, $stlId)
    {
        if (count($data) > 0) {
            $updateCosting = [];
            $insertCosting = [];
            // get style wise costing
            // $getCosting = $this->styleRepository->getStlCostingByStlId($stlId);
            foreach ($data as $key => $value) {
                $value['mr_style_stl_id'] = $stlId;
                $value['mr_material_category_mcat_id'] = $value['mcat_id'];

                // color
                $value['clr_id'] = '';
                if (isset($value['color']) && $value['color'] != null) {
                    if (isset($value['color']['id']) && $value['color']['id'] != '') {
                        $value['clr_id'] = $value['color']['id'];
                    }
                }

                // supplier
                $value['mr_supplier_sup_id'] = '';
                if (isset($value['supplier']) && $value['supplier'] != null) {
                    if (isset($value['supplier']['id']) && $value['supplier']['id'] != '') {
                        $value['mr_supplier_sup_id'] = $value['supplier']['id'];
                    }
                }

                // article
                $value['mr_article_id'] = '';
                if (isset($value['article']) && $value['article'] != null) {
                    if (isset($value['article']['id']) && $value['article']['id'] != '') {
                        $value['mr_article_id'] = $value['article']['id'];
                    }
                }

                // uom
                $value['uom'] = '';
                if (isset($value['unit_of_measurement']) && $value['unit_of_measurement'] != null) {
                    if (isset($value['unit_of_measurement']['measurement_name']) && $value['unit_of_measurement']['measurement_name'] != '') {
                        $value['uom'] = $value['unit_of_measurement']['measurement_name'];
                    }
                }
                $value['sl'] = $key + 1;
                // $value['precost_value'] = $value['total'];
                unset($value['item_name'], $value['mcat_id'], $value['color'], $value['supplier'], $value['article'], $value['unit_of_measurement'], $value['extra_qty'], $value['unit_consumption'], $value['total'], $value['qty']);

                if (isset($value['id']) && $value['id'] != null) {
                    // update
                    $value['updated_by'] = auth()->user()->id;
                    DB::table('mr_stl_bom_n_costing')->where('id', $value['id'])->update($value);
                    // $updateCosting[] =
                    //     [
                    //     'data' => $value,
                    //     'keyval' => $value['id'],
                    // ];

                } else {
                    // if(!isset($value['id'])){
                    //     $value['id'] = null;
                    // }
                    // if(!isset($value['item_description'])){
                    //     $value['item_description'] = null;
                    // }
                    // if(!isset($value['size'])){
                    //     $value['size'] = null;
                    // }
                    // if(!isset($value['bom_term'])){
                    //     $value['bom_term'] = null;
                    // }
                    if(!isset($value['precost_fob'])){
                        $value['precost_fob'] = 0;
                    }
                    if(!isset($value['precost_lc'])){
                        $value['precost_lc'] = 0;
                    }
                    if(!isset($value['precost_freight'])){
                        $value['precost_freight'] = 0;
                    }
                    // if(!isset($value['thread_brand'])){
                    //     $value['thread_brand'] = null;
                    // }
                    // insert
                    $value['created_by'] = auth()->user()->id;
                    // $insertCosting[] = $value;
                    $this->styleRepository->singleBomNcostStore($value);
                }
            }
            // if (count($insertCosting) > 0) {
            //     $this->styleRepository->bomNcostStore($insertCosting);
            // }

            // if (count($updateCosting) > 0) {
            //     (new QueryExtra)
            //         ->table('mr_stl_bom_n_costing')
            //         ->whereKey('id')
            //         ->bulkup($updateCosting);
            // }
        }
    }

    public function stlSpOperationProcess($data, $stlId)
    {
        if (count($data) > 0) {
            $updateOpCost = [];
            $insertOpCost = [];
            // get style wise special operation
            $getSp = $this->styleRepository->getStlOperationByStlId($stlId);
            // dd($data);
            foreach ($data as $key => $value) {
                $vmes = $value['opr_name'];
                $uom = '';
                if((float)$value['unit_price'] > 0){
                    $uom = isset($value['uom']) && $value['uom'] != '' ? $value['uom'] : $value[$vmes.'_uom'];
                }
                $sp = [
                    'mr_style_stl_id' => $stlId,
                    'mr_operation_opr_id' => $value['opr_id'] ?? $value['mr_operation_opr_id'],
                    'opr_type' => $value['opr_type'],
                    'uom' => $uom,
                    'unit_price' => $value['unit_price'],
                ];

                if (isset($getSp[$value['style_op_id']])) {
                    // update
                    $updateOpCost[] =
                        [
                        'data' => $sp,
                        'keyval' => $value['style_op_id'],
                    ];
                } else {
                    // insert
                    $insertOpCost[] = $sp;
                }
            }

            if (count($insertOpCost) > 0) {
                $this->styleRepository->oprNCostStore($insertOpCost);
            }

            if (count($updateOpCost) > 0) {
                (new QueryExtra)
                    ->table('mr_style_operation_n_cost')
                    ->whereKey('style_op_id')
                    ->bulkup($updateOpCost);
            }
        }

    }

    public function styleUpdateProcess($style, $type)
    {
        if ($style->bom_status == null || $style->bom_status == 0) {
            $style->update(['bom_status' => 1]);
            $this->styleRepository->tnaBomStore($style->stl_id);
        }
        if ($type == 'approval' && in_array($style->costing_status, [0,3])) {
            $this->styleProcessForApproval($style);
        }
    }

    public function styleProcessForApproval($style)
    {
        $getProcess = Style::getProcess();
        if ($getProcess != null && count($getProcess->active_process) > 0) {
            $style->update(['costing_status' => 2]);
            $firstStage = $getProcess->active_process[0];
            $approval = [
                'process_id' => $firstStage->id,
                'approval_name' => 'style_costing',
                'description' => 'Style Costing Approval',
                'subject_type' => 'App\Models\Merch\Style',
                'subject_id' => $style->stl_id,
                'causer_type' => 'App\User',
                // 'causer_id' => auth()->user()->id,
                'position' => 1,
                'stage_status' => $firstStage->serial,
                'permission' => $firstStage->permission,
                'created_by' => auth()->user()->id,
                'created_at' => date('Y-m-d H:i:s'),
            ];
            $mail_notification_data = $approval;
            $mail_notification_data['notifiable_type'] = 'style_costing';
            $mail_notification_data['style_no'] = $style->stl_no;
            $mail_notification_data['buyer'] = isset($getBuyer[$style->mr_buyer_b_id]) ? $getBuyer[$style->mr_buyer_b_id]->b_name : '';
            $notified_users = [];

            // dd($mail_notification_data);
            /*$users = User::permission($firstStage->permission)->whereHas('user_team', function ($q) use ($style) {
                $q->where('mr_team_id', $style->mr_team_id);
            })->get();*/
            $users = User::permission($firstStage->permission)->get();
            if (!$users->isEmpty()) {
                foreach ($users as $user) {
                    array_push($notified_users, $user->id);
                    $mail_notification_data['btn_link'] = url('verify-style-costing-approval-url?email=' . $user->email . '&&_token=' . base64_encode('style_costing'));
                    $user->notify((new StyleCostingApprovalNotification($mail_notification_data))->delay(now()->addSeconds(2)));

                }
            }
            $approval['notified_id'] = implode(",", $notified_users);
            MrCommonApproval::insertOrIgnore($approval);

            $data['type'] = 'success';
            $data['message'] = "Costing Send for Approval.";
            Cache::forget('typewise_approval_count');
        } else {
            $data['type'] = 'success';
            $data['message'] = "Costing Approved.";
            $style->update(['costing_status' => 1]);
            // this style all not approval order costing update
            $this->styleWiseOrderCostingUpdate($style->stl_id);
        }
        $this->styleRepository->tnaCostingStore($style->stl_id);

    }

    public function removeStlCosting($stlId)
    {
        $this->styleRepository->deleteStlCosting($stlId);
        // $this->styleRepository->deleteStlSpOpr($stlId);
        $this->styleRepository->deleteStlOtherCosting($stlId);
    }

    public function styleMultiTechpack($techpack, $stlId)
    {
        if (is_array($techpack) && sizeof($techpack) > 0) {
            $ins = [];
                foreach ($techpack as $k => $file) {

                    if ($file != "") {
                        $dir = 'assets/files/techpack/';
                        $techpackStore = $this->fileSore($file, $dir, 'tech_pack');
                        $ins[] = [
                            "subject_id" => $stlId,
                            'subject_type' => 'tech_pack',
                            "file" => $techpackStore,
                        ];
                    }

                }

                if (count($ins) > 0) {
                    $this->styleRepository->stlTechPackStore($ins);
                }
            // return $ins;

        }
    }

    public function styleWiseOrderCostingUpdate($stlId)
    {
        $orderIds = $this->orderRepository->styleIdWisePendingOrderId($stlId);

        if(count($orderIds) == 0){
            return 'no order';
        }
        // $poOrdIds = $this->poRepository->orderIdWisePoExists($orderIds);
        // if(count($poOrdIds) > 0){
        //     $orderIds = array_diff($orderIds, $poOrdIds);
        // }
        if(count($orderIds) == 0){
            return 'no order';
        }
        // get order wise booking item
        $getOrdBom = DB::table('mr_order_bom_costing_booking')
            ->select('id', 'order_id', 'stl_bom_id')
            ->whereIn('order_id', $orderIds)
            ->where('booking_status', '!=', 0)
            ->get();
        $getOrdBom = collect($getOrdBom)->groupBy('order_id', true)->map(function($q){
            return collect($q)->keyBy('stl_bom_id');
        });
        /*this order costing update*/
        // delete mr_order_bom_costing_booking
        DB::table('mr_order_bom_costing_booking')
            ->whereIn('order_id', $orderIds)
            ->where('booking_status', 0) // only non booking item delete
            ->delete();
        // delete mr_order_operation_n_cost
        DB::table('mr_order_operation_n_cost')
            ->whereIn('mr_order_entry_order_id', $orderIds)
            ->delete();
        // delete mr_order_bom_other_costing
        DB::table('mr_order_bom_other_costing')
            ->whereIn('mr_order_entry_order_id', $orderIds)
            ->delete();

        // style BOM & Costing
        $stlBomCosting = BomCosting::getStyleWiseItem($stlId, 'all');
        $orderBOMCosting = [];
        foreach ($stlBomCosting as $key => $q) {
            $q->stl_bom_id = $q->id;
            $q->created_by = auth()->user()->id;
            unset($q->id);
            foreach ($orderIds as $key => $id) {
                $ordBookBom = $getOrdBom[$id][$q->stl_bom_id]??'';
                if($ordBookBom == ''){
                    $bomNCosting = clone $q;
                    $bomNCosting->order_id = $id;
                    $orderBOMCosting[] = collect($bomNCosting)->toArray();
                }
            }
        }
        // order BOM & Costing create
        if (count($orderBOMCosting) > 0) {
            $chunk = collect($orderBOMCosting)->chunk(40);
            foreach ($chunk as $key => $n) {
                OrderBomCostingBooking::insert(collect($n)->toArray());
            }
        }

        // style Special operation
        $getStlSP = OperationCost::getStyleIdWiseSpOperationInfo($stlId, 2)->toArray();
        $orderSP = [];
        foreach ($getStlSP as $key => $sp) {
            unset($sp->style_op_id);
            foreach ($orderIds as $key => $id) {
                $specialOpr = clone $sp;
                $specialOpr->mr_order_entry_order_id = $id;
                $orderSP[] = collect($specialOpr)->toArray();
            }
        }

        // order Special operation create
        OrderOperationNCost::insert($orderSP);

        // style other costing
        $styleOtherCosting = BomOtherCosting::getStyleIdWiseStyleOtherCosting($stlId);
        // order other costing create
        unset($styleOtherCosting->id);
        $ordOtherCosting = [];
        foreach ($orderIds as $key => $id) {
            $ordOthCost = clone $styleOtherCosting;
            $ordOthCost->mr_order_entry_order_id = $id;
            $ordOtherCosting[] = collect($ordOthCost)->toArray();
        }
        OrderBomOtherCosting::insert($ordOtherCosting);

        return 'success';

    }

    public function styleOrcStore($stlId)
    {
        try {
            $brand = brand_by_id();
            $garmentType = garment_type_by_id();
            $style = DB::table('mr_style as a')
                ->select('a.stl_id as ERP_ID', 'a.stl_no as BYR_STYLE', 'a.prd_type_id as PRODUCT_ID', 'a.gender as GENDER', 'a.mr_brand_br_id as BRAND', DB::raw("CASE WHEN b.b_shortname = 'LEVIS' THEN 'LVI'
                            WHEN b.b_shortname = 'H&M' THEN 'HNM'
                            WHEN b.b_shortname = 'G-STAR' THEN 'GST'
                            WHEN b.b_shortname = 'TOPTEN' THEN 'TEN'
                            WHEN b.b_shortname = 'SANMAR' THEN 'SMR'
                            WHEN b.b_shortname = 'JAAGO' THEN 'JGO'
                            WHEN b.b_shortname = 'Next' THEN 'NXT'
                             ELSE b.b_shortname END AS BYR"), 'a.stl_description as STL_DSC', 'a.stl_smv as SMV', 'd.se_name as SESS', 'a.created_at as INPUTDT','a.local_agent as AGENT_ID','u.cm as CM', 'a.gmt_id AS GARMENT_TYPE')
                ->join('mr_buyer as b', 'a.mr_buyer_b_id', '=', 'b.b_id')
                ->join('mr_season as d', 'a.mr_season_se_id', '=', 'd.se_id')
                ->leftjoin('mr_stl_bom_other_costing as u','u.mr_style_stl_id', '=','a.stl_id')
                ->where('a.stl_id', $stlId)
                ->first();
            $stlOpr = DB::table('mr_style_operation_smv')
                ->where('mr_style_stl_id', $stlId)
                ->get();
            $style->WSH = DB::table('mr_style_operation_n_cost')
                ->where('mr_style_stl_id', $stlId)
                ->where('mr_operation_opr_id', 9)
                ->pluck('unit_price')
                ->first()??0;
            $sewOpr['CUTTING'] = 1;
            $sewOpr['DOWN_FILLING'] = $stlOpr->where('mr_operation_opr_id', 15)->pluck('mr_style_stl_id')->count()??0;
            $sewOpr['QUILTING'] = $stlOpr->where('mr_operation_opr_id', 14)->pluck('mr_style_stl_id')->count()??0;
            $sewOpr['PRINT'] = $stlOpr->where('mr_operation_opr_id', 11)->pluck('mr_style_stl_id')->count()??0;
            $sewOpr['EMBROIDERY'] = $stlOpr->where('mr_operation_opr_id', 10)->pluck('mr_style_stl_id')->count()??0;
            $sewOpr['FINISHING'] = 1;
            $sewOpr['SMV'] = $style->SMV;
            $sewOpr['PACK'] = 1;
            $sewOpr['SHIP'] = 1;
            $sewOpr['WASH'] = $stlOpr->where('mr_operation_opr_id', 9)->pluck('mr_style_stl_id')->count()??0;

            $style->PRODUCT_ID = str_pad(($style->PRODUCT_ID), 3, "80", STR_PAD_LEFT);
            if($style->BRAND != ''){
                $style->BRAND = $brand[$style->BRAND]->br_name??'';
            }
            $style->GARMENT_TYPE = $garmentType[$style->GARMENT_TYPE]->gmt_name??'';
            // dd($sewOpr, $style);
            $style = (array)$style;
            // dd($style);
            $check = DB::connection('oracle')
            ->table('style_information')
            ->where(['ERP_ID' => $style['ERP_ID']])->first();
            if($check != null)
            {
                DB::connection('oracle')
                ->table('style_information')
                ->where(['ERP_ID' => $style['ERP_ID']])
                ->update($style);
                $style['AUTO_CODE'] = $check->auto_code;
            }else{
                $style['AUTO_CODE'] = $this->getAutoCodeFromOracle();
                DB::connection('oracle')
                ->table('style_information')
                ->insert($style);
            }
            $sewOpr['AUTO_CODE'] = $style['AUTO_CODE'];
            // check sew operation
            $getSew = DB::connection('oracle')
            ->table('SEW_OPERATION')
            ->where(['AUTO_CODE' => $style['AUTO_CODE']])->exists();
            if($getSew){
                DB::connection('oracle')
                ->table('SEW_OPERATION')
                ->where(['AUTO_CODE' => $style['AUTO_CODE']])
                ->update($sewOpr);
            }else{
                DB::connection('oracle')
                ->table('SEW_OPERATION')
                ->insert($sewOpr);
            }
            return "success";
        } catch (\Exception $e) {
            // dd($e->getMessage());
            DB::table('error_ora_syn')->insert(['msg'=> 'Oracle Style Create/Update issue '.$stlId.' '.$e->getMessage()]);
            return 'error';
        }
    }

    public function styleOrcMultiStore()
    {
        try {
            $garmentType = garment_type_by_id();
            $stlId = [];
            $getStyle = DB::table('mr_style as a')
                ->select('a.stl_id as ERP_ID', 'a.stl_no as BYR_STYLE', 'a.prd_type_id as PRODUCT_ID', 'a.gender as GENDER', 'a.mr_brand_br_id as BRAND', DB::raw("CASE WHEN b.b_shortname = 'LEVIS' THEN 'LVI'
                            WHEN b.b_shortname = 'H&M' THEN 'HNM'
                            WHEN b.b_shortname = 'G-STAR' THEN 'GST'
                            WHEN b.b_shortname = 'TOPTEN' THEN 'TEN'
                            WHEN b.b_shortname = 'SANMAR' THEN 'SMR'
                            WHEN b.b_shortname = 'JAAGO' THEN 'JGO'
                            WHEN b.b_shortname = 'Next' THEN 'NXT'
                             ELSE b.b_shortname END AS BYR"), 'a.stl_description as STL_DSC', 'a.stl_smv as SMV', 'd.se_name as SESS', 'a.created_at as INPUTDT','a.local_agent as AGENT_ID','u.wash_cm as WSH', 'us.cm as CM', 'a.gmt_id AS GARMENT_TYPE')
                ->join('mr_buyer as b', 'a.mr_buyer_b_id', '=', 'b.b_id')
                ->join('mr_season as d', 'a.mr_season_se_id', '=', 'd.se_id')
                ->leftjoin('v_style_other_cost as u','u.mr_style_stl_id', '=','a.stl_id')
                ->leftjoin('mr_stl_bom_other_costing as us','us.mr_style_stl_id', '=','a.stl_id')
                // ->whereIn('a.stl_id', $stlId)
                // ->where('a.costing_status', 1)
                // ->whereNull('us.cm')
                //->where('us.cm', '>', 0)
                ->orderBy('a.stl_id','asc')
                ->get();
            // dd($getStyle);
            // dd(collect($getStyle)->pluck('ERP_ID'));
            // dd(collect($getStyle)->pluck('ERP_ID')->all());
            $brand = brand_by_id();
            // $getStyle = collect($getStyle)->map(function($q)use($brand){
            //     $q->PRODUCT_ID = str_pad(($q->PRODUCT_ID), 3, "80", STR_PAD_LEFT);
            //     if($q->BRAND != ''){
            //         $q->BRAND = $brand[$q->BRAND]->br_name??'';
            //     }
            //     return $q;
            // });
            $stlOpr = DB::table('mr_style_operation_smv')->get()->groupBy('mr_style_stl_id', true);

            $getStyles = collect($getStyle)->chunk(20);
            $oracleDB = oracle_db();
            $oracleStyle = $oracleDB
                ->table('style_information')
                ->whereNotNull('erp_id')
                // ->whereNull('garment_type')
                ->get()
                ->keyBy('erp_id');
            // dd($oracleStyle);
            $getSew = $oracleDB
            ->table('SEW_OPERATION')
            ->get()
            ->keyBy('auto_code');
            // dd($getSew);
            $newStyle = [];
            $updated = [];
            $created = [];
            foreach ($getStyles as $getStl) {
                foreach ($getStl as $key => $style) {
                    $newStyle[] = $style;
                    $style->PRODUCT_ID = str_pad(($style->PRODUCT_ID), 3, "80", STR_PAD_LEFT);
                    if($style->BRAND != ''){
                        $style->BRAND = $brand[$style->BRAND]->br_name??'';
                    }
                    $style->GARMENT_TYPE = $garmentType[$style->GARMENT_TYPE]->gmt_name??'';
                    if(!isset($oracleStyle[$style->ERP_ID])){

                        $style->AUTO_CODE = $this->getAutoCodeFromOracle();

                        $style = (array)$style;
                        $created[] = $style['ERP_ID'];
                        // dd($style);
                        $oracleDB->table('style_information')
                            ->insert($style);
                        $sewOpr = $stlOpr[$style['ERP_ID']]??'';
                        if($sewOpr != ''){
                            $this->sewOprStore($oracleDB, $sewOpr,$style['SMV'], $style['AUTO_CODE'],$getSew, $style['ERP_ID']);
                        }
                    }elseif(isset($oracleStyle[$style->ERP_ID])){
                        // $style = (array)$style;
                        // $updated[] = $style['ERP_ID'];
                        // $oracleDB->table('style_information')
                        //     ->where(['ERP_ID' => $style['ERP_ID']])
                        //     ->update([
                        //         'GARMENT_TYPE' => $style['GARMENT_TYPE']
                        //     ]);
                        /*$sewOpr = $stlOpr[$style['ERP_ID']]??'';
                        if($sewOpr != ''){
                            // dd($sewOpr);
                            $checkSew = $sewOpr->whereIn('mr_operation_opr_id', [1,2,3,4,5,9,10,11,12,14,15])->pluck('mr_style_stl_id')->count();
                            if($checkSew > 0){
                                // $autoCode = $oracleStyle[$style['ERP_ID']]->auto_code;
                                // dd($autoCode);
                                // if(isset($getSew[$autoCode])){
                                //     $updated[] = $style['ERP_ID'];
                                // }else{
                                //     $updated[] = $style['ERP_ID'];
                                // }
                                // $updated[] = $style['ERP_ID'];
                                // dd($style['ERP_ID'], $checkSew);
                                $this->sewOprStore($oracleDB,$sewOpr,$style['SMV'], $oracleStyle[$style['ERP_ID']]->auto_code, $getSew, $style['ERP_ID']);
                            }
                        }*/
                    }
                }
            }
            dd($created, $updated);
            return "success";
        } catch (\Exception $e) {
            DB::table('error_ora_syn')->insert(['msg'=> 'Oracle Style Create/Update issue '.$e->getMessage()]);
            return $e->getMessage();
        }
    }

    public function styleOrcSyn()
    {
        try {
            $garmentType = garment_type_by_id();
            $stlId = [];

            $brand = DB::table('mr_brand')
            ->get()->keyBy('br_id')->toArray();

            $oracleDB = oracle_db();
            $oracleStyle = $oracleDB
                ->table('style_information')
                ->whereNotNull('erp_id')
                ->pluck('erp_id', 'erp_id');

            $getStl = DB::table('mr_style as a')
                ->select('a.stl_id as ERP_ID', 'a.stl_no as BYR_STYLE', 'a.prd_type_id as PRODUCT_ID', 'a.gender as GENDER', 'a.mr_brand_br_id as BRAND', DB::raw("CASE WHEN b.b_shortname = 'LEVIS' THEN 'LVI'
                            WHEN b.b_shortname = 'H&M' THEN 'HNM'
                            WHEN b.b_shortname = 'G-STAR' THEN 'GST'
                            WHEN b.b_shortname = 'TOPTEN' THEN 'TEN'
                            WHEN b.b_shortname = 'SANMAR' THEN 'SMR'
                            WHEN b.b_shortname = 'JAAGO' THEN 'JGO'
                            WHEN b.b_shortname = 'Next' THEN 'NXT'
                             ELSE b.b_shortname END AS BYR"), 'a.stl_description as STL_DSC', 'a.stl_smv as SMV', 'd.se_name as SESS', 'a.created_at as INPUTDT','a.local_agent as AGENT_ID','u.wash_cm as WSH', 'us.cm as CM', 'a.gmt_id AS GARMENT_TYPE')
                ->join('mr_buyer as b', 'a.mr_buyer_b_id', '=', 'b.b_id')
                ->join('mr_season as d', 'a.mr_season_se_id', '=', 'd.se_id')
                ->leftjoin('v_style_other_cost as u','u.mr_style_stl_id', '=','a.stl_id')
                ->leftjoin('mr_stl_bom_other_costing as us','us.mr_style_stl_id', '=','a.stl_id')
                ->whereNotIn('a.stl_id', $oracleStyle)
                ->whereNotNull('a.prd_type_id')
                ->orderBy('a.stl_id','asc')
                ->get();

            $getStlIds = collect($getStl)->pluck('ERP_ID')->unique();
            if(count($getStlIds) == 0) {
                return 'No new style found';
            }
            // dd($getStlIds);
            $stlOpr = DB::table('mr_style_operation_smv')->whereIn('mr_style_stl_id', $getStlIds)->get()->groupBy('mr_style_stl_id', true);
            // dd($stlOpr);
            $getSew = $oracleDB
            ->table('SEW_OPERATION')
            ->get()
            ->keyBy('auto_code');
            $created = [];
            foreach ($getStl as $key => $style) {
                $style->BYR_STYLE = preg_replace('/\s+/', ' ', preg_replace('/[^A-Za-z0-9&.\/\-\(\)]+/', ' ', $style->BYR_STYLE));
                $style->BYR_STYLE = trim($style->BYR_STYLE);

                $newStyle[] = $style;
                $style->PRODUCT_ID = str_pad(($style->PRODUCT_ID), 3, "80", STR_PAD_LEFT);
                if($style->BRAND != ''){
                    $style->BRAND = $brand[$style->BRAND]->br_name??'';
                }
                $style->GARMENT_TYPE = $garmentType[$style->GARMENT_TYPE]->gmt_name??'';
                if(!isset($oracleStyle[$style->ERP_ID])){
                    $style->AUTO_CODE = $this->getAutoCodeFromOracle();
                    $style = (array)$style;
                    $created[] = $style['ERP_ID'];
                    // dd($style);
                    $oracleDB->table('style_information')
                        ->insert($style);
                    $sewOpr = $stlOpr[$style['ERP_ID']]??'';
                    if($sewOpr != ''){
                        $this->sewOprStore($oracleDB, $sewOpr,$style['SMV'], $style['AUTO_CODE'],$getSew, $style['ERP_ID']);
                    }
                }
            }
            // dd($created);
            return "success";
        } catch (\Exception $e) {
            DB::table('error_ora_syn')->insert(['msg'=> 'Oracle Style auto Create '.$e->getMessage()]);
            return $e->getMessage();
        }
    }

    public function styleOrcSynUpdate()
    {
        try {

            $date = date('Y-m-d', strtotime('-1 month'));
            // dd($date);
            $getStlIds = DB::table('mr_order_entry')
                ->whereDate('order_delivery_date', '>=', $date)
                ->select('mr_style_stl_id')
                ->pluck('mr_style_stl_id')
                ->unique();

            if(count($getStlIds) == 0) {
                return 'no style found';
            }

            // dd($getStlIds);
            $garmentType = garment_type_by_id();
            $seasons = DB::table('mr_season')->pluck('se_name', 'se_id');
            $buyers = DB::table('mr_buyer')->pluck('b_shortname', 'b_id');
            // dd($buyers);
            $otherCosting = DB::table('mr_stl_bom_other_costing')
                ->whereIn('mr_style_stl_id', $getStlIds)
                ->pluck('cm', 'mr_style_stl_id');
            $stlId = [];
            
            $getStl = DB::table('mr_style as a')
                ->select('a.stl_id as ERP_ID', 'a.stl_no as BYR_STYLE', 'a.prd_type_id as PRODUCT_ID', 'a.gender as GENDER', 'a.mr_brand_br_id as BRAND', 
                    // DB::raw("CASE WHEN b.b_shortname = 'LEVIS' THEN 'LVI'
                    //         WHEN b.b_shortname = 'H&M' THEN 'HNM'
                    //         WHEN b.b_shortname = 'G-STAR' THEN 'GST'
                    //         WHEN b.b_shortname = 'TOPTEN' THEN 'TEN'
                    //         WHEN b.b_shortname = 'SANMAR' THEN 'SMR'
                    //         WHEN b.b_shortname = 'JAAGO' THEN 'JGO'
                    //         WHEN b.b_shortname = 'Next' THEN 'NXT'
                    //          ELSE b.b_shortname END AS BYR"),
                    'a.mr_buyer_b_id as BYR',
                    'a.mr_season_se_id as SESS',
                    // 'd.se_name as SESS',
                    // 'us.cm as CM',
                    'a.stl_description as STL_DSC', 'a.stl_smv as SMV', 'a.created_at as INPUTDT','a.local_agent as AGENT_ID','u.wash_cm as WSH', 'a.gmt_id AS GARMENT_TYPE')
                // ->join('mr_buyer as b', 'a.mr_buyer_b_id', '=', 'b.b_id')
                // ->join('mr_season as d', 'a.mr_season_se_id', '=', 'd.se_id')
                ->leftjoin('v_style_other_cost as u','u.mr_style_stl_id', '=','a.stl_id')
                // ->leftjoin('mr_stl_bom_other_costing as us','us.mr_style_stl_id', '=','a.stl_id')
                // ->where('a.stl_id', 10)
                ->whereIn('a.stl_id', $getStlIds)
                ->whereNotNull('a.mr_buyer_b_id')
                ->orderBy('a.stl_id','asc')
                ->get();
            // dd($getStl);
            $brand = DB::table('mr_brand')
            ->get()->keyBy('br_id')->toArray();

            $oracleDB = oracle_db();
            $oracleStyle = $oracleDB
                ->table('style_information')
                ->whereNotNull('erp_id')
                ->whereIn('erp_id', $getStlIds)
                ->get()
                ->keyBy('erp_id');
            // dd($oracleStyle);
            $update = [];
            foreach ($getStl as $key => $style) {
                // $style->BYR_STYLE = preg_replace('/\s+/', ' ', preg_replace('/[^A-Za-z0-9&\.\/-]/', ' ', $style->BYR_STYLE));
                $style->BYR_STYLE = preg_replace('/\s+/', ' ', preg_replace('/[^A-Za-z0-9&.\/\-\(\)]+/', ' ', $style->BYR_STYLE));
                $style->BYR_STYLE = trim($style->BYR_STYLE);
                // buyer
                $style->BYR = $buyers[$style->BYR]??null;
                if($style->BYR != null) {
                    if($style->BYR == 'LEVIS') {
                        $style->BYR = 'LVI';
                    }elseif($style->BYR == 'H&M') {
                        $style->BYR = 'HNM';
                    }elseif($style->BYR == 'G-STAR') {
                        $style->BYR = 'GST';
                    }elseif($style->BYR == 'TOPTEN') {
                        $style->BYR = 'TEN';
                    }elseif($style->BYR == 'SANMAR') {
                        $style->BYR = 'SMR';
                    }elseif($style->BYR == 'JAAGO') {
                        $style->BYR = 'JGO';
                    }elseif($style->BYR == 'Next') {
                        $style->BYR = 'NXT';
                    } 
                }
                if($style->BYR == null) {
                    continue;
                }
                // dd($style->BYR);
                $style->SESS = $seasons[$style->SESS]??null;
                $style->CM = $otherCosting[$style->ERP_ID]??null;

                $newStyle[] = $style;
                $style->PRODUCT_ID = str_pad(($style->PRODUCT_ID), 3, "80", STR_PAD_LEFT);
                if($style->BRAND != ''){
                    $style->BRAND = $brand[$style->BRAND]->br_name??'';
                }
                $style->GARMENT_TYPE = $garmentType[$style->GARMENT_TYPE]->gmt_name??'';
                if(!isset($oracleStyle[$style->ERP_ID])){

                }elseif(isset($oracleStyle[$style->ERP_ID])){
                    $oraStl =  $oracleStyle[$style->ERP_ID];
                    $oraStl->cm = $oraStl->cm == null?0:$oraStl->cm;
                    $style->CM = $style->CM == null?0:number_format((float)$style->CM, 4, '.', '');
                    $oraStl->wsh = $oraStl->wsh == null?0:$oraStl->wsh;
                    $style->WSH = $style->WSH == null?0:$style->WSH;
                    // $byrSty = str_replace(["\n", ' ', '?', '&', '_', '‐', "'", '"'], '', $oraStl->byr_style);
                    // $erpSty = str_replace(["\n", ' ', '?', '&', '_', '‐', "'", '"'], '', $style->BYR_STYLE);
                    $byrSty = preg_replace("/[^a-zA-Z0-9\s]/", "", $oraStl->byr_style);
                    $erpSty = preg_replace("/[^a-zA-Z0-9\s]/", "", $style->BYR_STYLE);

                    if($oraStl->byr_style != $style->BYR_STYLE || $style->PRODUCT_ID != $oraStl->product_id || $style->SMV != $oraStl->smv || $style->BYR != $oraStl->byr || $style->CM != $oraStl->cm || $style->WSH != $oraStl->wsh || $style->SESS != $oraStl->sess || $style->GARMENT_TYPE != $oraStl->garment_type){
                        $style->AUTO_CODE = $oraStl->auto_code;
                        $update[] = $style;
                    }
                    // dd($style, $oraStl);
                }
            }
            // dd($update);
            $getUpdate = collect($update)->take(70);
            $stlAutoCode = collect($getUpdate)->pluck('AUTO_CODE')->unique();
            $stlErpIds = collect($getUpdate)->pluck('ERP_ID')->unique();

            if(count($stlErpIds) > 0) {
                $stlOpr = DB::table('mr_style_operation_smv')->whereIn('mr_style_stl_id', $stlErpIds)->get()->groupBy('mr_style_stl_id', true);
            }else{
                $stlOpr = [];
            }
            
            if(count($stlAutoCode) > 0) {
                $getSew = $oracleDB
                    ->table('SEW_OPERATION')
                    ->whereIn('AUTO_CODE', $stlAutoCode)
                    ->get()
                    ->keyBy('auto_code');
            }else{
                $getSew = [];
            }
            // dd($stlOpr, $getSew);
            foreach ($getUpdate as $key => $value) {
                $value = (array) $value;
                $oracleStyle = $oracleDB
                ->table('style_information')
                ->where('erp_id', $value['ERP_ID'])
                ->update($value);
                $sewOpr = $stlOpr[$value['ERP_ID']]??'';
                if($sewOpr != ''){
                    $this->sewOprStore($oracleDB, $sewOpr,$value['SMV'], $value['AUTO_CODE'],$getSew, $value['ERP_ID']);
                }
            }
            return "success";
        } catch (\Exception $e) {
            // dd($e->getMessage());
            DB::table('error_ora_syn')->insert(['msg'=> 'Oracle Style auto update '.$e->getMessage()]);
            return $e->getMessage();
        }
    }

    public function getAutoCodeFromOracle(){
        $styleInfo = oracle_db()
        ->select(DB::raw("select nvl(max(substr(auto_code,3,8)),0) as auto_code from style_information where TO_CHAR(INPUTDT,'RR')=to_char(sysdate,'RR') AND ERP_ID IS NOT NULL"));

        $autoCode = str_pad(($styleInfo[0]->auto_code+1), 8, "0", STR_PAD_LEFT);
        $autoCode = date('y').$autoCode;
        return $this->checkAutoCode($autoCode);
    }

    public function checkAutoCode($code){
        if(DB::connection('oracle')
            ->table('style_information')
            ->where('AUTO_CODE', $code)
            ->exists()){
            $code = (int)$code+1;
            $code = "$code";
            return $this->checkAutoCode($code);
        }else{
            return $code;
        }
    }

    public function sewOprStore($oracleDB, $stlOpr, $smv, $autoCode, $getSew, $id)
    {
        // $oracleDB = oracle_db();

        $sewOpr['CUTTING'] = 1;
        $sewOpr['DOWN_FILLING'] = $stlOpr->where('mr_operation_opr_id', 15)->pluck('mr_style_stl_id')->count()??0;
        $sewOpr['QUILTING'] = $stlOpr->where('mr_operation_opr_id', 14)->pluck('mr_style_stl_id')->count()??0;
        $sewOpr['PRINT'] = $stlOpr->where('mr_operation_opr_id', 11)->pluck('mr_style_stl_id')->count()??0;
        $sewOpr['EMBROIDERY'] = $stlOpr->where('mr_operation_opr_id', 10)->pluck('mr_style_stl_id')->count()??0;
        $sewOpr['FINISHING'] = 1;
        $sewOpr['PACK'] = 1;
        $sewOpr['SHIP'] = 1;
        $sewOpr['SMV'] = $smv;
        $sewOpr['WASH'] = $stlOpr->where('mr_operation_opr_id', 9)->pluck('mr_style_stl_id')->count()??0;
        $sewOpr['AUTO_CODE'] = $autoCode;
        // dd($getSew[$autoCode],$sewOpr, $id);

        if(isset($getSew[$autoCode])){
            $oracleDB->table('SEW_OPERATION')
            ->where(['AUTO_CODE' => $sewOpr['AUTO_CODE']])
            ->update($sewOpr);
        }else{
            $oracleDB->table('SEW_OPERATION')
            ->insert($sewOpr);
        }
        return "success";
    }

    public function styleAutoStore($request)
    {
        $data['type'] = 'success';
        if (!is_object($request)) {
            $request = (object) $request;
        }
        try {
            $styleInfo = $this->styleProcess($request);
            // check style
            $checkStyle = DB::table('mr_style')->where('stl_no', $styleInfo['stl_no'])->where('mr_season_se_id', $styleInfo['mr_season_se_id'])->where('stl_year', $styleInfo['stl_year'])->exists();
            if($checkStyle){
                $data['type'] = 'error';
                $data['message'] = 'Style No -'.$styleInfo['stl_no'].' already exists in ERP';
                return $data;
            }
            // style create
            $stlId = $this->styleRepository->store($styleInfo);
            // style color
            $this->styleColor($request->color_id, $stlId);
            // t&a create
            // $this->styleRepository->tnaBomStore($stlId);
            // process Style Operation
            $this->styleOperation($request->opr_id, $request->opr_type, $stlId);
            // process operation wise smv
            $this->styleOperationSmv($request->smv_opr_id, $request->operation_smv, $stlId);
            // process Style Special Machine
            // $this->styleSpMachine($request->machine_id, $stlId);
            // process Style Sample
            // $this->styleSample($request->mr_sample_style, $stlId);
            // process Style Size Group
            // $this->styleSizeGroup($request->prdsz_id, $stlId);
            // process Wash
            $this->styleWashType($request->wash, $stlId);
            // costing template sync
            // $this->syncCostingTemplate($request->costing_template, $stlId);
            // style tech pack
            // $this->styleMultiTechpack($request->techpack, $stlId);

            // oracle data inset
            if(config('app.env') != 'local'){
                $this->styleOrcStore($stlId);
            }
            $data['stl_id'] = $stlId;
            $data['message'] = "Style Successfully Created";
            return $data;
        } catch (\Exception $e) {
            $data['type'] = 'error';
            if(isset($e->errorInfo[2]) && $e->errorInfo[2] != null){
                $data['message'] = $e->errorInfo[2];
            }else{
                $data['message'] = $e->getMessage();
            }
            return $data;
        }
    }

    public function styleCostingAutoStore($request)
    {
        if (!is_object($request)) {
            $request = (object) $request;
        }
        $data['type'] = 'success';
        try {
            // dd($request);
            // style info
            $style = Style::findOrFail($request->stl_id);
            // dd($style);
            // costing create or update
            $this->stlCostingAutoProcess($request->bom, $request->stl_id, $request->stl_color);
            // special operation create or update
            $this->stlSpOperationAutoProcess($request->other_bom, $request->stl_id);

            // other costing create or update
            $otherCosting = [];
            $otherCosting['net_fob'] = $request->total_fob;
            $otherCosting['buyer_fob'] = $request->total_fob;
            $otherCosting['agent_fob'] = $request->total_fob;
            $otherCosting['cm'] = $request->cm_cost;
            $otherCosting['freight_cost'] = $request->freight_cost??0;
            $this->styleRepository->stlOtherCostStore($otherCosting, $request->stl_id);

            $data['message'] = "Style Successfully Created";
            return $data;
        } catch (\Exception $e) {
            $data['type'] = 'error';
            if(isset($e->errorInfo[2]) && $e->errorInfo[2] != null){
                $data['message'] = $e->errorInfo[2];
            }else{
                $data['message'] = $e->getMessage();
            }
            return $data;
        }
    }

    public function stlCostingAutoProcess($data, $stlId, $clrId = null)
    {
        if (count($data) > 0) {
            $insertCosting = [];
            // get style wise costing
            foreach ($data as $key => $value) {
                $value['mr_style_stl_id'] = $stlId;
                // color
                $value['clr_id'] = $value['mr_material_category_mcat_id'] == 1?$clrId:null;
                // $value['precost_value'] = $value['total'];
                unset($value['item_name'],$value['total'], $value['unit_consumption'], $value['extra_qty'], $value['freight']);

                if(!isset($value['precost_fob'])){
                    $value['precost_fob'] = 0;
                }
                if(!isset($value['precost_lc'])){
                    $value['precost_lc'] = 0;
                }
                if(!isset($value['precost_freight'])){
                    $value['precost_freight'] = 0;
                }
                // insert
                $value['created_by'] = 41;
                $insertCosting[] = $value;
            }
            if (count($insertCosting) > 0) {
                $this->styleRepository->bomNcostStore($insertCosting);
            }
        }
    }

    public function stlSpOperationAutoProcess($data, $stlId)
    {
        // dd($data);
        if (count($data) > 0) {
            // dd($getSp);
            foreach ($data as $key => $value) {
                $oprId = $value['mr_operation_opr_id'];
                unset($value['mr_operation_opr_id'],$value['opr_name'], $value['type']);
                OperationCost::updateOrCreate(
                    [
                        'mr_style_stl_id' => $stlId,
                        'mr_operation_opr_id' => $oprId
                    ],
                    $value
                );
            }
        }

    }

    public function orderDataSynUpdate()
    {
        $unit = Unit::orderBy('hr_unit_name','DESC')->get()->keyBy('hr_unit_id')->toArray();
        try {
            $oracleDB = oracle_db();
            $getOrder = DB::table('mr_order_entry')
                ->select('order_id as ERP_ID', 'mr_style_stl_id as stl_id', 'order_delivery_date as GDD', 'order_qty as QTY', 'order_code as MBM_ORDER', 'order_month as MON', 'order_year as YR', 'unit_id as COMPANY', 'prod_unit as COMPANY_PROD', 'pcd as PCD', 'res_id as RES_ID')
                ->where('order_year', '>', 2022)
                ->whereIn('order_type', [1,3])
                ->get();

            $getOrcOrder = $oracleDB
                    ->table('mbm_order')
                    // ->select('erp_id')
                    ->whereNotNull('erp_id')
                    ->get()
                    ->keyBy('erp_id');

            $getSty = $oracleDB
                    ->table('style_information')
                    ->whereNotNull('erp_id')
                    ->get()
                    ->keyBy('erp_id');
            // dd($getSty);
            if(count($getOrder) > 0){
                $getStl = DB::table('mr_style')->select('stl_smv', 'stl_id')->whereIn('stl_id', array_unique(array_column($getOrder->toArray(), 'stl_id')))->where('stl_smv', '>', 0)->pluck('stl_smv', 'stl_id');
                // $getStl = DB::table('mr_style')->select('stl_smv', 'stl_id')->where('stl_smv', '>', 0)->pluck('stl_smv', 'stl_id');
            }else{
                $getStl = DB::table('mr_style')->select('stl_smv', 'stl_id')->where('stl_smv', '>', 0)->pluck('stl_smv', 'stl_id');
            }
            $update = [];
            $insert = [];
            foreach ($getOrder as $key => $order) {
                // $order->MBM_ORDER = preg_replace('/[^A-Za-z0-9&.\/()-]+/', '', $order->MBM_ORDER);
                $stlId = $order->stl_id;
                $getOrcSty = $getSty[$stlId]??null;
                $getErpSty = $getStl[$stlId]??null;
                if ($getOrcSty != null && $getErpSty != null) {
                    $order->MON = date('M', strtotime('2022-' . $order->MON . '-01'));
                    $order->YR = date('y', strtotime($order->YR . '-01-01'));
                    $order->COMPANY = $unit[$order->COMPANY]['hr_unit_short_name'];
                    $order->COMPANY_PROD = $unit[$order->COMPANY_PROD]['hr_unit_short_name']??$order->COMPANY;
                    $order->BYR = $getOrcSty->byr;
                    $order->BR1 = $getOrcSty->byr_style;
                    $order->GDES = $getOrcSty->stl_dsc;
                    $order->INPUTDT = date("Y-m-d");
                    $order->AUTO_CODE = $getOrcSty->auto_code;
                    unset($order->stl_id);

                    if (!isset($getOrcOrder[$order->ERP_ID])) {
                        $insert[] = (array) $order;
                    }elseif(isset($getOrcOrder[$order->ERP_ID])){
                        $oraOrd = $getOrcOrder[$order->ERP_ID];

                        if($order->BYR != $oraOrd->byr || $order->BR1 != $oraOrd->br1 || $order->QTY != $oraOrd->qty || $order->MBM_ORDER != $oraOrd->mbm_order || $order->MON != $oraOrd->mon || $order->YR != $oraOrd->yr || $order->COMPANY != $oraOrd->company || $order->COMPANY_PROD != $oraOrd->company_prod || $order->AUTO_CODE != $oraOrd->auto_code || date('Y-m-d', strtotime($order->PCD)) != date('Y-m-d', strtotime($oraOrd->pcd)) || date('Y-m-d', strtotime($order->GDD)) != date('Y-m-d', strtotime($oraOrd->gdd))){
                            $update[] = $order;
                        }
                    }
                }
            }
            // dd($insert);
            if(count($insert) > 0){
                $chunk = collect($insert)->chunk(50);
                foreach ($chunk as $key => $n) {
                    $oracleDB->table('mbm_order')->insert(collect($n)->toArray());
                }
            }
            $getUpdate = collect($update)->take(20);
            // dd($getUpdate);
            foreach ($getUpdate as $key => $value) {
                $value = (array) $value;
                $oracleDB
                ->table('mbm_order')
                ->where('erp_id', $value['ERP_ID'])
                ->update($value);
            }
            return "success";
        } catch (\Exception $e) {
            DB::table('error_ora_syn')->insert(['msg'=> 'Oracle order Update auto issue  '.$e->getMessage()]);
            return 'error';
        }
    }

    public function poOrcMultiStoreUpd()
    {
        try {
            $getColor = material_color_by_id();
            $getCountry = country_by_id();
            $getPurchase = DB::table('mr_purchase_order as p')
                ->select('p.po_id as PO_ID', 'o.order_code as MR_ORDER_ENTRY_ORDER_ID', 'p.po_no as PO_NO', 'p.po_qty as PO_QTY', 'p.po_ex_fty as PO_EX_FTY', 'p.po_delivery_country as PO_DELIVERY_COUNTRY', 'p.clr_id as COLOR')
                ->leftJoin('mr_order_entry as o', 'p.mr_order_entry_order_id', 'o.order_id')
                ->where('o.order_delivery_date', '>=', '2022-07-01')
                ->get();

            $getOraPo = DB::connection('oracle')
                ->table('PURCHASE_ORDER')
                ->get()
                ->keyBy('po_id');

            $insert = [];
            $update = [];
            $delete = [];
            foreach ($getPurchase as $key => $value) {
                if(!isset($getOraPo[$value->PO_ID])){
                    $value->PO_DELIVERY_COUNTRY = $getCountry[$value->PO_DELIVERY_COUNTRY]->cnt_name??'';
                    $color = $getColor[$value->COLOR]->clr_name??'';
                    $value->COLOR = preg_replace( "/<br>|\n/", " ", $color);
                    $po = (array)$value;
                    $insert[] = $po;
                }elseif(isset($getOraPo[$value->PO_ID])){
                    $oraPo = $getOraPo[$value->PO_ID];
                    $value->PO_DELIVERY_COUNTRY = $getCountry[$value->PO_DELIVERY_COUNTRY]->cnt_name??'';
                    $color = $getColor[$value->COLOR]->clr_name??'';
                    $value->COLOR = preg_replace( "/<br>|\n/", " ", $color);
                    if($value->MR_ORDER_ENTRY_ORDER_ID != $oraPo->mr_order_entry_order_id || $value->PO_NO != $oraPo->po_no || $value->PO_QTY != $oraPo->po_qty || $value->PO_DELIVERY_COUNTRY != $oraPo->po_delivery_country || $value->COLOR != $oraPo->color || date('Y-m-d', strtotime($value->PO_EX_FTY)) != date('Y-m-d', strtotime($oraPo->po_ex_fty))){
                        $update[] = $value;
                    }
                }
            }
            // dd($update, $insert);
            if(count($insert) > 0){
                $chunk = collect($insert)->chunk(50);
                foreach ($chunk as $key => $n) {
                    DB::connection('oracle')
                    ->table('PURCHASE_ORDER')->insert(collect($n)->toArray());
                }
            }

            if(count($update) > 0){
                foreach ($update as $n) {
                    $po = (array)$n;
                    DB::connection('oracle')
                    ->table('PURCHASE_ORDER')
                    ->where('po_id', $po['PO_ID'])
                    ->update($po);
                }
            }
            // delete po
            $erpPo = collect($getPurchase)->pluck('PO_ID');
            $oraPo = collect($getOraPo)->pluck('po_id');
            $oraPoDiff = array_diff($oraPo->toArray(), $erpPo->toArray());
            // dd($erpPo, $oraPo, $oraPoDiff);
            $oraDeleOrd = [];
            if(count($oraPoDiff) > 0){
                $oraPoDelete = array_values($oraPoDiff);
                $oraDeleOrd = DB::connection('oracle')
                    ->table('PURCHASE_ORDER')
                    ->whereIn('po_id', $oraPoDelete)
                    ->pluck('mr_order_entry_order_id')->toArray();
                $oraDeleOrd = array_unique($oraDeleOrd);
                DB::connection('oracle')
                    ->table('PURCHASE_ORDER')
                    ->whereIn('po_id', $oraPoDelete)
                    ->delete();
            }
            $mes = 'Time- '.date('Y-m-d H:i:s').' Insert - '.count($insert).' Update - '.count($update).' Delete - '.count($oraPoDiff);
            if(count($oraPoDiff) > 0){
                DB::table('error')->insert(['msg'=> $mes]);
                $data['subject'] = 'Oracle purchase order Delete';
                $data['body'] = 'This is to inform you that there is an Oracle Purchase Order Deleted - '. implode(', ', $oraDeleOrd);
                $data['btn_link'] = url('/merch/po');
                $users = User::whereIn('email',['ali.zinnah@mbm.group', 'ferdows.alam@mbm.group'])->get();
                if(!$users->isEmpty())
                {
                    foreach ($users as $user) {
                        $user->notify((new NotifyWithEmail($data))->delay(now()->addSeconds(2)));
                    }
                }
            }

            return 'success';
        } catch (\Exception $e) {
            // dd($e->getMessage());
            $data['subject'] = 'Oracle purchase order Create/Update issue';
            $data['body'] = 'This is to inform you that there is an Oracle Purchase Order Create/Update problem is - '.$e->getMessage();
            $data['btn_link'] = url('/merch/po');
            $users = User::whereIn('email',['ali.zinnah@mbm.group', 'ferdows.alam@mbm.group', 'kalam.azad@mbm.group', 'reyad@cuttingedgebd.com'])->get();
            if(!$users->isEmpty())
            {
                foreach ($users as $user) {
                    $user->notify((new NotifyWithEmail($data))->delay(now()->addSeconds(2)));
                }
            }
            DB::table('error_ora_syn')->insert(['msg'=> 'Oracle purchase order Create/Update issue '.$e->getMessage()]);
            return 'error';
        }
    }
}
