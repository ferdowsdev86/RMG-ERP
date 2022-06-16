<?php

namespace App\Services\Merch;

use DB, Validator, Image;
use App\Models\Merch\MrTnaAction;
use Illuminate\Support\Facades\Cache;
use App\Repository\Merch\StyleRepository;

class StyleService
{
	protected $styleRepository;
    public function __construct(StyleRepository $styleRepository)
    {
        ini_set('zlib.output_compression', 1);
        $this->styleRepository = $styleRepository;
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
            // t&a create
            $this->styleRepository->tnaStore($stlId);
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
            // costing template sync
            $this->syncCostingTemplate($request->costing_template, $stlId);
            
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

    public function styleProcess($request)
    {
    	$style = [];
		// Style Image Upload
		$style['stl_img_link'] = $request->style_img;
        if ($request->style_img_n != "") {
        	$dir = 'assets/files/style/';
        	$style['stl_img_link'] = $this->fileSore($request->file('style_img_n'), $dir, 'image');
        }

        // style tech-pack upload
        if ($request->hasFile('techpack')) {
        	$dir = 'assets/files/techpack/';
            $file = $request->file('techpack');
        	$filOriginalName = $file->getClientOriginalName();
            $fileName = explode(".", $filOriginalName);
            array_pop($fileName);
            $fileFullName = implode($fileName) . '¿' . uniqid() . '.' . $file->getClientOriginalExtension();
        	$style['techpack'] = $this->fileSore($request->file('techpack'), $dir, 'file', $fileFullName);
        }

        $style['stl_type'] = $request->stl_order_type;
        $style['unit_id'] = auth()->user()->unit_permissions()[0];
        $style['mr_buyer_b_id'] = $request->b_id;
        $style['local_agent'] = $request->agent_id;
        $style['prd_type_id'] = $request->prd_type_id;
        $style['stl_product_name'] = $this->quoteReplaceHtmlEntry($request->stl_product_name);
        $style['stl_smv'] = $this->quoteReplaceHtmlEntry($request->stl_smv);
        $style['stl_no'] = $this->quoteReplaceHtmlEntry($request->stl_no);
        $style['gmt_id'] = $request->gmt_id;
        $style['stl_description'] = $this->quoteReplaceHtmlEntry(preg_replace( "/\r|\n/", " ", $request->stl_description));
        $style['mr_season_se_id'] = $request->se_id;
        $style['stl_year'] = $request->stl_year;
        $style['mr_brand_br_id'] = $request->mr_brand_br_id;
        $style['mr_team_id'] = $request->mr_team_id;
        $style['created_by'] = auth()->id();
        $style['gender'] = $request->gender;

        if(isset($request->costing_template) && $request->costing_template != ''){
        	$style['bom_status'] = 1;
            $style['template_id'] = $request->costing_template;
        }

        return $style;
    }

    public function updateStyleBOMTnaAction($stlId)
    {
        MrTnaAction::where([
            'tna_action_id'=>$stlId,'tna_action_type'=>1,'mr_tna_library_id'=>2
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
                        "opr_type" => $oprType[$k]
                    ];
                }
            }
            if(count($ins) > 0){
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
                        "operation_smv" => $operationSmv[$k]
                    ];
                }
            }
            if(count($ins) > 0){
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
                        "spmachine_id" => $machine
                    ];
                }
            }
            if(count($ins) > 0){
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
                        "sample_id" => $sample
                    ];
                }
            }
            if(count($ins) > 0){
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
                        "mr_product_size_group_id" => $psize
                    ];
                }
            }
            if(count($ins) > 0){
               // style size group create
                $this->styleRepository->stlSizeGroupStore($ins); 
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
                        "mr_wash_type_id" => $swash
                    ];
                }
            }
            if(count($ins) > 0){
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
                        "image" => $stlImgLink
                    ];
                }
            }
            if(count($ins) > 0){
               // style wash create
                $this->styleRepository->stlImageStore($ins); 
            }
        }
    }

    public function syncCostingTemplate($templateId, $stlId)
    {
        
        if(isset($templateId) && $templateId != null){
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

        if(isset($data) && count($data) > 0){
            $bomNCost = collect($data)->map(function($q)use($stlId, $uom){
                $q->mr_style_stl_id = $stlId;
                $q->mr_material_category_mcat_id = $q->mcat_id;
                $q->uom = $uom[$q->uom]->measurement_name??'';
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
        if(isset($data) && count($data) > 0){
            $oprNCost = collect($data)->map(function($q)use($stlId){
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
        if(isset($data) && count($data) > 0){
            $mainCost = collect($data)->where('status', 0)->first();
            $headCost = ($mainCost->fabric_cost+$mainCost->trims_cost+$mainCost->embel_cost);
            $data = collect($data)->where('status', 1)->first();
            if($data != ''){
                $data->net_fob = ($headCost + $data->testing_cost + $data->cm + $data->commercial_cost + $data->inspection_cost + $data->freight_cost + $data->courier_cost + $data->certificate_cost + $data->common_ho_cost);
                $data->buyer_fob = $data->net_fob + $data->buyer_comission_percent;
                $data->buyer_comission_percent = number_format(($data->buyer_comission_percent/$data->net_fob)*100,2);
                $data->agent_fob = ($data->buyer_fob + $data->agent_comission_percent);
                $data->agent_comission_percent = number_format(($data->agent_comission_percent/$data->buyer_fob)*100,2);
                $data->mr_style_stl_id = $stlId;
                $washCost = $data->wash_cost;
                unset($data->cost_tem_id, $data->fabric_cost, $data->trims_cost, $data->embel_cost, $data->id, $data->wash_cost, $data->status, $data->created_at, $data->updated_at);
                
                $this->styleRepository->bomOtherCostStore($data->toArray());

                // wash costing update or create
                if($washCost > 0){
                    $opr = collect(operation_by_id())->where('opr_name', 'Wash')->first();
                    if($opr != null){
                        $this->styleRepository->washOprCostStore($opr->opr_id, $opr->opr_type, $washCost, $stlId);
                    }
                }
            }
        }
    }

    public function quoteReplaceHtmlEntry($data)
    {
        if(strpos($data, "'") !== FALSE){
          return str_replace("'", "&#39;", $data);
        }elseif(strpos($data, '"') !== FALSE){
          return str_replace('"', "&#34;", $data);
        }else{
          return $data;
        }
    }

    public function fileSore($file, $dir, $fileType, $filename=null)
    {
    	$extension= $file->getClientOriginalExtension();
    	if($filename === null){
        	$filename = uniqid() . '.' . $file->getClientOriginalExtension();
    	}

        $directory = $dir.date("Y").'/'.date("m").'/';
        //If the directory doesn't already exists.
        if(!is_dir($directory)){
            //Create our directory.
            mkdir($directory, 0755, true);
        }

        if($fileType == 'image'){
        	$file = Image::make($file);
	        if ($file->width() > 800) {
	            $file = $file->resize(800, null, function ($constraint) {
	                $constraint->aspectRatio();
	            });
	        }

	        $dir = $directory . $filename;
        	$file->save($dir);
            $dir = '/'.$dir;
        }else{
        	$directory = '/'.$directory;
        	$file->move( public_path($directory) , $filename );
        	$dir = $directory . $filename;
        }
        
        return $dir;
    }
}