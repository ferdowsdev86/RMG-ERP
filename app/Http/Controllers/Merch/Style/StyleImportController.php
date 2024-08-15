<?php

namespace App\Http\Controllers\Merch\Style;

use App\Http\Controllers\Controller;
use App\Imports\FileImportProcess;
use App\Models\Merch\McatItem;
use App\Packages\QueryExtra\QueryExtra;
use App\Repository\Merch\PoRepository;
use App\Services\Merch\StyleService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Validator, Excel, DB, Cache;

class StyleImportController extends Controller
{
    protected $po;
    protected $stlService;

    public function __construct(PoRepository $po, StyleService $stlService)
    {
        ini_set('zlib.output_compression', 1);
        $this->po = $po;
        $this->stlService = $stlService;
    }

    public function import(Request $request)
    {
        $result['type'] = 'error';
        $validator = Validator::make($request->all(), [
            'file' => 'required|mimes:xlsx,xls',
        ]);
        if (isset($validator) && $validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $result['message'] = $message;
            }
            return $result;
        }

        // set libraries
        $prodType = collect(product_type_by_id())->pluck('prd_type_name','prd_type_id')->toArray();
        $prodType = array_map(function($val) { return strtolower(str_replace(["\n", ' ', '-', "'", '"'], '', $val)); }, $prodType);
        $libraries['prodType'] = array_flip($prodType);
        $gmtType = collect(garment_type_by_id())->pluck('gmt_name','gmt_id')->toArray();
        $gmtType = array_map(function($val) { return strtolower(str_replace(["\n", ' ', '-', "'", '"'], '', $val)); }, $gmtType);
        $libraries['gmtType'] = array_flip($gmtType);
        $libraries['season'] = collect(season_by_id())->pluck('se_id', 'se_name');
        $libraries['operation'] = DB::table('mr_operation')->select('opr_id', 'opr_name', 'opr_type')->get()->keyBy('opr_name');
        $washType = collect(wash_type_by_id())->pluck('wash_name', 'id')->toArray();
        $washType = array_map(function($val) { return strtolower(str_replace(["\n", ' ', '-', "'", '"'], '', $val)); }, $washType);
        $libraries['wash'] = array_flip($washType);
    
        $bom_libraries['supplier'] = $this->gStarSupplier();
        $bom_libraries['article'] = collect(article_by_id())->whereIn('mr_supplier_sup_id', array_values($bom_libraries['supplier']))->groupBy('mr_supplier_sup_id', true)->map(function($q){
            return collect($q)->pluck('id', 'art_name');
        });

        $getColor = collect(material_color_by_id())->pluck('clr_id', 'clr_name');
        // dd($request->all());
        DB::beginTransaction();
        try {
            $createFlag = 0;
            $resultData = [];
            $importSheets = Excel::toArray(new FileImportProcess, request()->file('file'));
            // $importSheets = [$importSheets[1]];
            // dd($importSheets);
            $type = 1;
            if(isset($request->file_type)){
                $type = $request->file_type;
            }
            if($type == 1){
                foreach ($importSheets as $pkey => $pages) {
                    $data = $this->partWiseRow($pages);
                    if($data == ''){
                        continue;
                    }

                    // make style
                    $other_data = $this->makeStyleOtherInfo($data['otherInfo'], $data['styleInfo'],$libraries['operation'], $pkey);
                    /*if($other_data['type'] == 'error'){
                        DB::rollback();
                        return $other_data;
                    }*/

                    $other_info = $other_data['value']??[];
                    $style_data = $this->makeStyleStructure($data['styleInfo'], $other_info, $libraries, $getColor, $pkey);
                    if(!isset($style_data['type'])){
                        continue;
                    }
                    if($style_data['type'] == 'error'){
                        DB::rollback();
                        return $style_data;
                    }
                    $style_info = $style_data['value'];
                    // dd($style_info);
                    
                    unset($data['styleInfo'], $data['otherInfo']);
                    $bom_data = $this->makeStyleBomInfo($data['bomInfo'], $bom_libraries, $pkey);
                    if($bom_data['type'] == 'error'){
                        DB::rollback();
                        return $bom_data;
                    }
                    unset($bom_data['type']);
                    $bom_info = $bom_data;
                    // cm cost
                    $cmtKey = array_search('DIRECT LABOR (CMT) COST', $data['summaryInfo']);
                    if ($cmtKey === false) {
                        DB::rollback();
                        return [
                            'type' => 'error',
                            'message' => 'Tab - '.$pkey. '-'."DIRECT LABOR (CMT) COST Headline not found!"
                        ];
                    }
                    $cmCost = number_format((float)($data['summaryInfo'][$cmtKey+2]??$data['summaryInfo'][$cmtKey+1]), 2, '.', '');
                    // dd($style_info);
                    foreach ($style_info as $key => $stlInfo) {
                        $stl_color = $stlInfo['color_id'][0];
                        $otherPrice = collect($other_info)->sum('unit_price')??0;
                        // dd(collect($bom_info['bom'])->sum('total'), $bom_info['totalUnitPrice'],$otherPrice,$bom_info['totalFreightCost'],$cmCost, $bom_info['totalUnitPrice'] + $otherPrice + $bom_info['totalFreightCost'] + $cmCost, collect($bom_info['bom'])->pluck('total','item_name'), $bom_info['bom']);
                        // create style
                        if($stlInfo['stl_no'] == ''){
                            continue;
                        }
                        // dd($stlInfo);
                        $stl = $this->stlService->styleAutoStore($stlInfo);
                        if($stl['type'] == 'error'){
                            DB::rollback();
                            return [
                                'type' => 'error',
                                'message' => 'Tab - '.$pkey. '-'.$stl['message']
                            ];
                        }
                        $valuesData = [
                            'stl_id' => $stl['stl_id'],
                            'stl_color' => $stl_color,
                            'other_cost' => $otherPrice,
                            'freight_cost' => $bom_info['totalFreightCost'],
                            'cm_cost' => $cmCost,
                            'total_fob' => $bom_info['totalUnitPrice'] + $otherPrice + $bom_info['totalFreightCost'] + $cmCost,
                            'bom' => $bom_info['bom'],
                            'other_bom' => $other_info
                        ];
                        $resultData[] = $valuesData;
                        $stlBom = $this->stlService->styleCostingAutoStore($valuesData);
                        if($stlBom['type'] == 'error'){
                            DB::rollback();
                            return [
                                'type' => 'error',
                                'message' => 'Tab - '.$pkey. '-'.$stlBom['message']
                            ];
                        }
                        $createFlag++;
                    }
                }
            }else{
                $libraries['supplier'] = $bom_libraries['supplier'];
                $libraries['article'] = $bom_libraries['article'];
                $libraries['getColor'] = $getColor;
                $resultData = [];
                foreach ($importSheets as $pkey => $pages) {
                    $stl = $this->makeNewStyleStructure($pages, $libraries, $getColor, $pkey);
                    if($stl['type'] == 'error'){
                        DB::rollback();
                        return $stl;
                    }

                    // dd($stl['value']);
                    foreach ($stl['value'] as $key => $stlInfo) {
                        // dd($stlInfo);
                        $stl_color = $stlInfo['style_info']['color_id'][0];
                        
                        // merge other info
                        $otherInfo = [];
                        $otherPrice = 0;
                        $totalPrice = collect($stlInfo['bom_info'])->sum('total')??0;
                        if(isset($stlInfo['other_info'])){
                            $otherInfo = collect($stlInfo['other_info'])->groupBy('opr_name', true)
                                ->map(function($q){
                                    $p = (object)[];
                                    $p = $q->first();
                                    $p['unit_price'] = $q->sum('unit_price');
                                    return $p;
                                });
                            $otherPrice = collect($otherInfo)->sum('unit_price')??0;
                            
                            foreach ($otherInfo as $key => $value) {
                                $washInfo = $libraries['operation'][$value['opr_name']];
                                if($value['opr_name'] == 'Wash'){
                                    $washType = $libraries['wash'][$value['type']]??'';
                                    if($washType != ''){
                                        $stlInfo['style_info']['wash'] = [$washType];
                                    }
                                }else{
                                    array_push($stlInfo['style_info']['smv_opr_id'], (int)$washInfo->opr_id);
                                    array_push($stlInfo['style_info']['operation_smv'], 0);
                                }
                                
                                array_push($stlInfo['style_info']['opr_id'], (int)$washInfo->opr_id);
                                array_push($stlInfo['style_info']['opr_type'], (int)$washInfo->opr_type);
                            }
                        }
                        
                        // dd($stlInfo['style_info']);
                        
                        $stl = $this->stlService->styleAutoStore($stlInfo['style_info']);
                        if($stl['type'] == 'error'){
                            continue;
                            // DB::rollback();
                            // return [
                            //     'type' => 'error',
                            //     'message' => 'Tab - '.$pkey. '-'.$stl['message']
                            // ];
                        }
                        $valuesData = [
                            'stl_id' => $stl['stl_id'],
                            'stl_color' => $stl_color,
                            'other_cost' => $otherPrice,
                            'cm_cost' => $stlInfo['style_info']['cm'],
                            'total_fob' => round(($totalPrice + $otherPrice + $stlInfo['style_info']['cm']), 2),
                            'bom' => $stlInfo['bom_info'],
                            'other_bom' => $otherInfo
                        ];
                        // dd($valuesData);
                        // $resultData[] = $valuesData;
                        $stlBom = $this->stlService->styleCostingAutoStore($valuesData);
                        if($stlBom['type'] == 'error'){
                            continue;
                            /*DB::rollback();
                            return [
                                'type' => 'error',
                                'message' => 'Tab - '.$pkey. '-'.$stlBom['message']
                            ];*/
                        }
                        $createFlag++;
                    }
                    
                }
            }
            
            // dd($resultData);
            if($createFlag == 0){
                $result['message'] = 'No style found!';
                return $result;
            }

            $result['type'] = 'success';
            $result['message'] = 'Total '.$createFlag. ' style created';
            DB::commit();
            return $result;
        } catch (\Exception $e) {
            DB::rollback();
            $result['message'] = 'Tab - '.$pkey. '-'.$e->getMessage();
            return $result;
        }
    }

    public function partWiseRow($pages)
    {
        $partFlag = 0;
        $styleInfo = [];
        $fabricInfo = [];
        $trimInfo = [];
        $bomInfo = [];
        $otherInfo = [];
        $summaryInfo = [];
        $firstKey = 'PRODUCT DEVELOPER';
        $styleFlag = 0;
        foreach ($pages as $key => $row) {
            if($styleFlag == 1){
                break;
            }
            $row = array_map(function($val) { return str_replace("\n", ' ', $val); }, $row);
            $row = array_map('trim', $row);

            $filterRow = array_values(array_filter($row));
            if(count($filterRow) > 0){

                if (!empty(array_intersect(['TOTAL MATERIAL COST'], $row))) {
                    $partFlag = 2;
                    continue;
                }
                if (!empty(array_intersect(['TOTAL TRIM COST'], $row))) {
                    continue;
                }
                if (!empty(array_intersect(['LABEL / PACKAGING'], $row))) {
                    continue;
                }
                if (!empty(array_intersect(['TOTAL L&P COST'], $row))) {
                    $partFlag = 3;
                    continue;
                }
                if (!empty(array_intersect(['TOTAL OTHERS COST'], $row))) {
                    $partFlag = 4;
                    continue;
                }
                if (!empty(array_intersect(['TOTAL QUOTED FOB'], $row))) {
                    $partFlag = 5;
                }

                // push data category wise
                if($partFlag == 0){
                    if(count($styleInfo) == 0){
                        if (!empty(array_intersect(['SEASON / DEVELOPMENT STAGE', 'VENDOR'], $filterRow))) {
                            if(count($filterRow) < 5){
                                $styleFlag = 1;
                                continue;
                            }
                        }
                    }
                    // if($styleInfo)
                    array_push($styleInfo, $filterRow);
                }elseif($partFlag == 1){
                    array_push($fabricInfo, $row);
                    $row['mr_material_category_mcat_id'] = 1;
                    array_push($bomInfo, $row);
                }elseif($partFlag == 2){
                    array_push($trimInfo, $row);
                    if (!empty(array_intersect(['TRIM NAME'], $row))) {
                        continue;
                    }
                    $row['mr_material_category_mcat_id'] = 2;
                    array_push($bomInfo, $row);
                }elseif($partFlag == 3){
                    array_push($otherInfo, $row);
                }elseif($partFlag == 4){
                    if (!empty(array_intersect(['DIRECT LABOR (CMT) COST'], $row))) {
                        // array_push($summaryInfo, $filterRow);
                        $summaryInfo = $filterRow;
                    }
                }
                // 
                if (!empty(array_intersect(['PRODUCT DEVELOPER'], $row))) {
                    $partFlag = 1;
                }
            }
            
            
        }
        if($styleFlag == 0){
            return [
                'styleInfo' =>$styleInfo,
                'bomInfo' =>$bomInfo,
                // 'fabricInfo' =>$fabricInfo,
                // 'trimInfo' =>$trimInfo,
                'otherInfo' =>$otherInfo,
                'summaryInfo' =>$summaryInfo,
            ];
        }else{
            return '';
        }
        
    }

    public function makeStyleStructure($styleInfo, $otherInfo, $libraries, $getColor, $tabIndex)
    {
        $style = [];
        try {
            $style['stl_order_type'] = 'Development';
            $style['stl_type'] = 'Development';
            $style['b_id'] = '49';
            $style['mr_brand_br_id'] = '66';
            $style['ie_unit'] = '2';
            $style['stl_smv'] = '0';
            $style['style_img'] = '/assets/files/style/placeholder.png';
            $style['wash'] = [];
            $style['opr_id'] = [1,2,3,4,5];
            $style['opr_type'] = [1,1,1,1,1];
            $style['operation_smv'] = [0];
            $style['smv_opr_id'] = [2];

            foreach ($styleInfo as $key => $stl) {
                $seasonKey = array_search('SEASON / DEVELOPMENT STAGE', $stl);
                if ($seasonKey !== false) {
                    $seasonName = $stl[$seasonKey+1]??'';
                    $seasonName = trim(str_replace('SMS', '', $seasonName));
                    $style['se_id'] = $libraries['season'][$seasonName]??'';
                }

                $vendorKey = array_search('VENDOR', $stl);
                if ($vendorKey !== false) {
                    $style['stl_garment_description'] = $stl[$vendorKey+1]??'';
                }
                $dateKey = array_search('DATE', $stl);
                if ($dateKey !== false) {
                    $variantDate = $stl[$dateKey+1]??'';
                    if(is_numeric($variantDate)){
                        $UNIX_DATE = (($variantDate - 25569) * 86400);
                        $date = date("Y-m-d", $UNIX_DATE);
                    }else{
                        $date = date("Y-m-d", strtotime($variantDate));
                    }
                    if($date != ''){
                        $style['stl_year'] = date('Y', strtotime($date));
                    }
                    if($style['stl_year'] == 1970 || $style['stl_year'] == ''){
                        $style['stl_year'] = date('Y');
                    }
                }
                $stl2Key = array_search('STYLE NAME', $stl);
                if ($stl2Key !== false) {
                    $style['stl_description'] = $stl[$stl2Key+1]??'';
                }
                $cooKey = array_search('COO', $stl);
                if ($cooKey !== false) {
                    $prodType = strtolower($stl[$cooKey+1])??'';
                    $style['prd_type_id'] = $libraries['prodType'][$prodType]??'';
                    // if($style['prd_type_id'] == ''){
                    //     return [
                    //         'type' => 'error',
                    //         'message' => 'Tab - '.$tabIndex. '-'."Product type not found!"
                    //     ];
                    // }
                }
                $conPersonKey = array_search('CONTACT PERSON', $stl);
                if ($conPersonKey !== false) {
                    $gmtType = str_replace(["\n", ' ', '-', "'", '"'], '', strtolower($stl[$conPersonKey+1]))??'';
                    $style['gmt_id'] = $libraries['gmtType'][$gmtType]??'';
                    // if($style['gmt_id'] == ''){
                    //     return [
                    //         'type' => 'error',
                    //         'message' => 'Tab - '.$tabIndex. '-'."Garment type not found!"
                    //     ];
                    // }
                }

                $genderKey = array_search('GENDER', $stl);
                if ($genderKey !== false) {
                    $style['gender'] = $stl[$genderKey+1]??'';
                }
                $washKey = array_search('WASH', $stl);
                
                $stlKey = array_search('SFC', $stl);
                if ($stlKey !== false) {
                    $stl_data = $stl[$stlKey+1]??'';
                    $style['stl_data'] = $stl_data != ''?explode(',', $stl_data):[];
                }

            }
            // sp operation
            foreach ($otherInfo as $key => $value) {
                $washInfo = $libraries['operation'][$value['opr_name']];
                if($value['opr_name'] == 'Wash'){
                    $washType = $libraries['wash'][$value['type']]??'';
                    if($washType != ''){
                        $style['wash'] = [$washType];
                    }
                }else{
                    array_push($style['smv_opr_id'], (int)$washInfo->opr_id);
                    array_push($style['operation_smv'], 0);
                }
                
                array_push($style['opr_id'], (int)$washInfo->opr_id);
                array_push($style['opr_type'], (int)$washInfo->opr_type);
            }
            // operation smv & value

            $style_info = [];
            // dd($style, $styleInfo);
            $sltNameMulti = $style['stl_data'];
            // dd($sltNameMulti);
            if(count($sltNameMulti) > 0){
                unset($style['stl_data']);
                $slt1st = explode("-", $sltNameMulti[0]);
                if(count($slt1st) != 3){
                    return 'Not a style';
                }
                $style['stlPreFix'] = $slt1st[0].'-'.$slt1st[1];
                $styleColor = $slt1st[2]??'';
                if($styleColor != ''){
                    $colorId = $getColor[$styleColor] ?? '';
                    if ($colorId == '') {
                        $colorId = $this->po->insertColor($styleColor);
                        $getColor = collect(material_color_by_id())->pluck('clr_id', 'clr_name');
                    }
                    $style['color_id'] = [$colorId];
                }
                
                $style['stl_no'] = $sltNameMulti[0];
                $style_info[] = $style;
                if(count($sltNameMulti) > 0){
                    for ($i=1; $i < count($sltNameMulti); $i++) { 
                        // $sltNameMulti[$i] = $style['stlPreFix'].'-'.$sltNameMulti[$i];
                        $style['stl_no'] = $style['stlPreFix'].'-'.$sltNameMulti[$i];
                        $colorId = $getColor[$sltNameMulti[$i]] ?? '';
                        if ($colorId == '') {
                            $colorId = $this->po->insertColor($sltNameMulti[$i]);
                            $getColor = collect(material_color_by_id())->pluck('clr_id', 'clr_name');
                        }
                        $style['color_id'] = [$colorId];
                        $style_info[] = $style;
                    }
                }
            }
            return [
                'type' => 'success',
                'value' => $style_info
            ];
        } catch (\Exception $e) {
            return [
                'type' => 'error',
                'message' => 'Tab - '.$tabIndex. '-'.$e->getMessage()
            ];
        }
    }

    public function makeNewStyleStructure($pages,$libraries, $getColor, $pkey)
    {
        $styles = [];
        try {
            // Initialize style array with default values
            $style = [
                'stl_order_type' => 'Development',
                'stl_type' => 'Development',
                'b_id' => '49',
                'mr_brand_br_id' => '66',
                'ie_unit' => '2',
                'stl_smv' => '0',
                'style_img' => '/assets/files/style/placeholder.png',
                'opr_id' => [1, 2, 3, 4, 5],
                'opr_type' => [1, 1, 1, 1, 1],
                'operation_smv' => [0],
                'smv_opr_id' => [2],
                'prd_type_id' => '',
                'gmt_id' => '',
                'stl_year' => date('Y'),
            ];

            // Get item libraries and suppliers
            $libraries['item'] = $this->getItemLibraries();
            $libraries['bom_supplier'] = collect(supplier_by_id())->pluck('sup_id', 'sup_name');

            $itemFlag = 0;
            $expectedColumns = ['MaterialCode', 'MaterialDescription', 'ProductCategory', 'MainProductGroup', 'Season', 'Quarter', 'Gender', 'SFC', 'Style Name', 'MaterialSupplier', 'Colorway', 'Main Fabric', 'MaterialGROUP', 'UOM', 'MatQty', 'Mat Waste %', 'Mat Tot cons', 'Mat cost TTL(CIF)'];
            $styleName = '';
            foreach ($pages as $row) {
                // Trim and replace newline characters in row values
                $row = array_map(function ($val) {
                    return str_replace("\n", ' ', trim($val));
                }, $row);

                if ($itemFlag === 0) {
                    // Check if the row contains any of the required headers
                    if (!empty(array_intersect(['Season', 'ProductCategory', 'MainProductGroup', 'SFC'], $row))) {
                        $missingColumns = array_diff($expectedColumns, $row);
                        if (count($missingColumns) > 0) {
                            $sheetErMes = implode(', ', $missingColumns) . ' Headline not found!';
                            return [
                                'type' => 'error',
                                'message' => $sheetErMes
                            ];
                        }
                        $columnKeys = $this->setNewColumnKey($row);
                        $itemFlag = 1;
                        continue;
                    }
                }

                if ($itemFlag === 1) {
                    if($row[$columnKeys['totalPriceKey']] > 0){
                        if($styleName != $row[$columnKeys['styleNameKey']]){
                            $styleName = $row[$columnKeys['styleNameKey']];

                            $seasonYear = explode('-', $row[$columnKeys['seasonYearKey']])[0];
                            $seasonQuarterKey = $row[$columnKeys['seasonQuarterKey']];
                            $slt1st = explode("-", $styleName);
                            if(count($slt1st) != 3){
                                return [
                                    'type' => 'error',
                                    'message' => $styleName.' style name not correct!'
                                ];
                            }
                            $style['stl_product_name'] = $slt1st[0].'-'.$slt1st[1];
                            $styleColor = $slt1st[2]??'';
                            if($styleColor != ''){
                                $colorId = $getColor[$styleColor] ?? '';
                                if ($colorId == '') {
                                    $colorId = $this->po->insertColor($styleColor);
                                    $getColor = collect(material_color_by_id())->pluck('clr_id', 'clr_name');
                                }
                                $style['color_id'] = [$colorId];
                            }
                            $style['stl_no'] = $styleName;
                            $style['gender'] = $row[$columnKeys['genderKey']]??'';
                            if($style['gender'] == 'Men'){
                                $style['gender'] = "Men's";
                            }elseif($style['gender'] == 'Women'){
                                $style['gender'] = "Women's";
                            }
                            $style['stl_garment_description'] = $row[$columnKeys['garmentDescriptionKey']]??'';           
                            $style['stl_description'] = $row[$columnKeys['garmentDescriptionKey']]??'';
                            $seasonName = $seasonYear.$seasonQuarterKey; 
                            $style['se_id'] = $libraries['season'][$seasonName]??null;
                            $prodType = $row[$columnKeys['productTypeKey']]??null;
                            $prodType = strtolower(str_replace(["\n", ' ', '-', "'", '"'], '', $prodType));            
                            $gmtType = $row[$columnKeys['garmentTypeKey']]??null;
                            $gmtType = strtolower(str_replace(["\n", ' ', '-', "'", '"'], '', $gmtType));            
                            $style['prd_type_id'] = $libraries['prodType'][$prodType]??null;       
                            $style['gmt_id'] = $libraries['gmtType'][$gmtType]??null;     
                            $style['wash'] = [];     
                            $styles[$styleName]['style_info'] = $style;
                        }
                        
                        // dd($row);
                        $itemCategory = str_replace(["\n", ' ', '-', "'", '"', '.', '_'], '', $row[$columnKeys['itemCatKey']]);
                        if(in_array(strtolower($itemCategory), ['total', 'profit', 'overhead'])){
                            continue;
                        }
                        if(strtolower($itemCategory) == 'labor'){
                            $styles[$styleName]['style_info']['cm'] = $row[$columnKeys['totalPriceKey']]??0;
                            continue;
                        }
                        
                        if(in_array(strtolower($itemCategory), ['wash'])){
                            $wash_name = $row[$columnKeys['itemCatKey']+1];
                            $washFlag = strpos($wash_name, 'No wash') !== false?0:1;
                            if($washFlag == 0){
                                continue;
                            }
                            $oprName = 'Wash';
                            $otherInfo = $libraries['operation'][$oprName];
                            $type = strtolower(str_replace(["\n", ' ', '-', "'", '"'], '', $wash_name));
                            $styles[$styleName]['other_info'][] = [
                                'opr_name' => $oprName,
                                'mr_operation_opr_id' => $otherInfo->opr_id,
                                'opr_type' => $otherInfo->opr_type,
                                'uom' => 'Piece',
                                'unit_price' => $row[$columnKeys['totalPriceKey']]??0,
                                'type' => $type,
                                
                            ];
                            continue;
                        }
                        // artwork
                        if(strtolower($itemCategory) == 'artwork'){
                            $artWorkCode = $row[$columnKeys['itemCatKey']+1]??'';
                            if($artWorkCode != '' && $artWorkCode != null){
                                $checkArtWork = $this->gStarOperation()[$artWorkCode]??'';
                                if($checkArtWork != ''){
                                    $otherInfo = $libraries['operation'][$checkArtWork]??'';
                                    if($otherInfo != '' && $otherInfo != null){
                                        $type = strtolower(str_replace(["\n", ' ', '-', "'", '"'], '', $checkArtWork));
                                        $styles[$styleName]['other_info'][] = [
                                            'opr_name' => $checkArtWork,
                                            'mr_operation_opr_id' => $otherInfo->opr_id,
                                            'opr_type' => $otherInfo->opr_type,
                                            'uom' => 'Piece',
                                            'unit_price' => $row[$columnKeys['totalPriceKey']]??0,
                                            'type' => $type,
                                            
                                        ];
                                        continue;
                                    }   
                                }
                            }
                        }
                        $supName = $row[$columnKeys['supplierKey']]??'';
                        $sup_id = null;
                        if($supName != '' && $supName != null){
                            $supName = strtolower(str_replace(["\n", ' ', '-', "'", '"', '.', '_'], '', $supName));
                            $sup_id = $libraries['supplier'][$supName]??null;
                            if($sup_id == null){
                                $sup_id = $libraries['bom_supplier'][$supName]??null;
                            }
                        }
                        // article
                        $art_id = null;
                        $artName = $row[$columnKeys['articleKey']]??'';
                        if($artName != '' && $artName != null){
                            $art_id = $libraries['article'][$sup_id][$artName]??null;
                        }
                        // check thread
                        if(strpos($row[$columnKeys['itemNameKey']], 'zip') !== false){
                            $styles[$styleName]['bom_info'][] = [
                                'depends_on' => 3,
                                'item_name' => 'Zipper',
                                'mr_cat_item_id' => 26,
                                'mr_material_category_mcat_id' => 2,
                                'clr_id' => null,
                                'size' => null,
                                'mr_supplier_sup_id' => $sup_id,
                                'mr_article_id' => $art_id,
                                'uom' => 'Piece',
                                'consumption' => $row[$columnKeys['consumptionKey']]??0,
                                'extra_percent' => number_format((float)$row[$columnKeys['extraConsumptionKey']]*100, 3, '.', ''),
                                'precost_unit_price' => $row[$columnKeys['unitPriceKey']]??0,
                                'freight' => 0,
                                'unit_consumption' => $row[$columnKeys['unitConsumptionKey']]??0,
                                'total' => $row[$columnKeys['totalPriceKey']]??0,
                            ];
                            continue;
                        }
                        if(strtolower($itemCategory) == 'thread'){
                            $styles[$styleName]['bom_info'][] = [
                                'depends_on' => 1,
                                'item_name' => 'Thread',
                                'mr_cat_item_id' => 167,
                                'mr_material_category_mcat_id' => 2,
                                'clr_id' => null,
                                'size' => null,
                                'mr_supplier_sup_id' => $sup_id,
                                'mr_article_id' => $art_id,
                                'uom' => 'Cone',
                                'consumption' => $row[$columnKeys['consumptionKey']]??0,
                                'extra_percent' => number_format((float)$row[$columnKeys['extraConsumptionKey']]*100, 3, '.', ''),
                                'precost_unit_price' => $row[$columnKeys['unitPriceKey']]??0,
                                'freight' => 0,
                                'unit_consumption' => $row[$columnKeys['unitConsumptionKey']]??0,
                                'total' => $row[$columnKeys['totalPriceKey']]??0,
                            ];
                            continue;
                        }
                        // 
                        if(strtolower($itemCategory) == 'fabric'){
                            $itemCat = 1;
                            $dependsOn = 1;                        
                        }else{
                            $itemCat = 2;
                            $dependsOn = 0;
                        }
                        $matCode = $artName;
                        $matDescription = $row[$columnKeys['matDesKey']]??'';
                        $itemName = $matCode."-".$matDescription;
                        $itemNameKey = strtolower(str_replace(["\n", ' ', '-', "'", '"'], '', $itemName));
                        if($itemNameKey == ''){
                            $itemNameKey = strtolower(str_replace(["\n", ' ', '-', "'", '"'], '', $itemCategory));
                            $itemName = $itemNameKey;
                        }
                        
                        $item_id = $libraries['item'][$itemNameKey]??'';
                    
                        if ($item_id == '') {
                            $item_id = $this->insertItem($itemName, $itemCat);
                            $libraries['item'] = $this->getItemLibraries();
                        }
                        $uom = $row[$columnKeys['uomKey']]??'';
                        $uom = gStUom($uom);
                        if($uom == ''){
                            $uom = 'Piece';
                        }
                        $clrName = $row[$columnKeys['clrNameKey']]??'';
                        if($clrName != '' && $clrName != null){
                            $colorId = $libraries['getColor'][$clrName]??null;
                            if ($colorId == '') {
                                $colorId = $this->po->insertColor($styleColor);
                                $libraries['getColor'] = collect(material_color_by_id())->pluck('clr_id', 'clr_name');
                            }
                        }

                        $styles[$styleName]['bom_info'][] = [
                            'depends_on' => $dependsOn,
                            'item_name' => $itemName,
                            'mr_cat_item_id' => $item_id,
                            'mr_material_category_mcat_id' => $itemCat,
                            'clr_id' => $colorId,
                            'size' => null,
                            'mr_supplier_sup_id' => $sup_id,
                            'mr_article_id' => $art_id,
                            'uom' => $uom,
                            'consumption' => $row[$columnKeys['consumptionKey']]??0,
                            'extra_percent' => number_format((float)$row[$columnKeys['extraConsumptionKey']]*100, 3, '.', ''),
                            'precost_unit_price' => $row[$columnKeys['unitPriceKey']]??0,
                            'freight' => 0,
                            'unit_consumption' => $row[$columnKeys['unitConsumptionKey']]??0,
                            'total' => $row[$columnKeys['totalPriceKey']]??0,
                        ]; 
                    }
                }
            }
            
            return [
                'type' => 'success',
                'value' => $styles
            ];
        } catch (\Exception $e) {
            return [
                'type' => 'error',
                'message' => 'Tab - '.$pkey. '-'.$e->getMessage()
            ];
        }

    }

    public function setNewColumnKey($row)
    {
        $data['itemCodeKey'] = array_search('MaterialCode', $row);
        $data['itemNameKey'] = array_search('MaterialDescription', $row);
        $data['productTypeKey'] = array_search('ProductCategory', $row);
        $data['garmentTypeKey'] = array_search('MainProductGroup', $row);
        $data['seasonYearKey'] = array_search('Season', $row);
        $data['seasonQuarterKey'] = array_search('Quarter', $row);
        $data['genderKey'] = array_search('Gender', $row);
        $data['styleNameKey'] = array_search('SFC', $row);
        $data['garmentDescriptionKey'] = array_search('Style Name', $row);
        $data['supplierKey'] = array_search('MaterialSupplier', $row);
        $data['matDesKey'] = array_search('MaterialDescription', $row);
        $data['articleKey'] = array_search('MaterialCode', $row);
        $data['clrKey'] = array_search('Colorway', $row);
        $data['clrNameKey'] = array_search('MaterialColorName', $row);
        $data['mainFabKey'] = array_search('Main Fabric', $row);
        $data['itemCatKey'] = array_search('MaterialGROUP', $row);
        $data['uomKey'] = array_search('UOM', $row);
        $data['consumptionKey'] = array_search('MatQty', $row);
        $data['extraConsumptionKey'] = array_search('Mat Waste %', $row);
        $data['unitConsumptionKey'] = array_search('Mat Tot cons', $row);
        $data['unitPriceKey'] = array_search('Mat Price CIF', $row);
        $data['totalPriceKey'] = array_search('Mat cost TTL(CIF)', $row);
        return $data;
    }

    public function makeStyleBomInfo($data, $libraries, $tabIndex)
    {
        $libraries['item'] = $this->getItemLibraries();
        try {
            $itemFlag = 0;
            $values = [];
            $sl = 0;
            $totalFreightCost = 0;
            $totalUnitPrice = 0;
            foreach ($data as $key => $row) {
                if($itemFlag == 0){
                    $row = array_map('trim', $row);
                }
                if (!empty(array_intersect(['MATERIAL NAME', 'MATERIAL PLM CODE', 'SUPPLIER', 'UoM'], $row))) {
                    $rowKey = $key;
                    $itemFlag = 1;
                    continue;
                }
                if($itemFlag == 1){
                    $sheetHead = $data[$rowKey];
                    $headFlag = 0;
                    $itemKey = array_search('MATERIAL NAME', $sheetHead);
                    $codeKey = array_search('MATERIAL PLM CODE', $sheetHead);
                    $suppKey = array_search('SUPPLIER', $sheetHead);
                    $uomKey = array_search('UoM', $sheetHead);
                    $widthKey = array_search('CUTTABLE WIDTH (inches/cm)', $sheetHead);
                    $upfobKey = array_search('UNIT PRICE (FOB)', $sheetHead);
                    $conKey = array_search('CONS.', $sheetHead);
                    $extraKey = array_search('WASTAGE (%)', $sheetHead);
                    $freightKey = array_search('FREIGHT/CUSTOM COST/ UoM', $sheetHead);
                    $unitPriceKey = array_search('UNIT PRICE (CIF)', $sheetHead);

                    if ($itemKey == false) {
                        $msg = 'MATERIAL NAME';
                        $headFlag = 1;
                    }
                    if ($codeKey == false) {
                        $msg = 'MATERIAL PLM CODE';
                        $headFlag = 1;
                    }
                    if ($suppKey == false) {
                        $msg = 'SUPPLIER';
                        $headFlag = 1;
                    }
                    if ($uomKey == false) {
                        $msg = 'UoM';
                        $headFlag = 1;
                    }
                    if ($widthKey == false) {
                        $msg = 'CUTTABLE WIDTH (inches/cm)';
                        $headFlag = 1;
                    }
                    if ($upfobKey == false) {
                        $msg = 'UNIT PRICE (FOB)';
                        $headFlag = 1;
                    }
                    if ($conKey == false) {
                        $msg = 'CONS.';
                        $headFlag = 1;
                    }
                    if ($extraKey == false) {
                        $msg = 'WASTAGE (%)';
                        $headFlag = 1;
                    }
                    if ($freightKey == false) {
                        $msg = 'FREIGHT/CUSTOM COST/ UoM';
                        $headFlag = 1;
                    }
                    if ($unitPriceKey == false) {
                        $msg = 'UNIT PRICE (CIF)';
                        $headFlag = 1;
                    }
                    if ($headFlag == 1) {
                        $sheetFlag = 1;
                        $sheetErMes = 'Tab - '.$tabIndex. '-'.$msg . ' Headline not found!';
                    }
                    if ($headFlag == 0) {
                        if($row[$itemKey] != '' && $row[$unitPriceKey] > 0){
                            $sl++;
                            if(in_array($row[$itemKey], ['Thread', 'D-CORE', 'Zipper', 'Hidden Zipper', 'Drawcord'])){
                                $itemName = $row[$itemKey];
                            }else{
                                $itemName = $row[$codeKey] != ''?$row[$codeKey].'-'.$row[$itemKey]:$row[$itemKey];
                            }
                            $itemNameKey = strtolower(str_replace(["\n", ' ', '-', "'", '"'], '', $itemName));
                            $item_id = $libraries['item'][$itemNameKey]??'';
                            if ($item_id == '') {
                                $item_id = $this->insertItem($itemName, $row['mr_material_category_mcat_id']);
                                $libraries['item'] = $this->getItemLibraries();
                            }
                            if($row['mr_material_category_mcat_id'] == 1){
                                $dependsOn = 0;
                            }elseif(in_array($row[$itemKey], ['Thread', 'D-CORE'])){
                                $dependsOn = 1;
                            }elseif(in_array($row[$itemKey], ['Zipper', 'Hidden Zipper', 'Drawcord'])){
                                $dependsOn = 3;
                            }else{
                                $dependsOn = 0;
                            }
                            
                            // price
                            $consumption = isset($row[$conKey]) && $row[$conKey] > 0?$row[$conKey]:0;
                            $extra_percent = isset($row[$extraKey]) && $row[$extraKey] > 0?$row[$extraKey]:0;
                            $extraQty = ($consumption * $extra_percent) > 0?($consumption * $extra_percent):0;
                            // $extraQty = ($consumption * $extra_percent) > 0?($consumption * $extra_percent)/100:0;
                            $unit_consumption = $extraQty + $consumption;
                            // $unit_consumption = number_format((float)$extraQty + $consumption, 4, '.', '');
                            $precost_unit_price = isset($row[$upfobKey]) && $row[$upfobKey] > 0?$row[$upfobKey]:0;
                            $total = number_format((float)($unit_consumption * $precost_unit_price), 2, '.', '');
                            $freightCost = isset($row[$freightKey]) && $row[$freightKey] > 0?number_format((float)($row[$freightKey] * $unit_consumption), 3, '.', ''):0;
                            $totalFreightCost += $freightCost;
                            $totalUnitPrice += $total;
                            // supplier & article
                            $sup = $row[$suppKey]??null;
                            $art = $row[$codeKey]??null;
                            $sup_id = null;
                            $art_id = null;
                            if($sup != '' && $sup != null){
                                $supName = strtolower(str_replace(["\n", ' ', '-', "'", '"', '.', '_'], '', $sup));
                                $sup_id = $libraries['supplier'][$supName]??null;
                            }
                            
                            if($art != null && $art != '' && $sup_id != null && isset($libraries['article'][$sup_id])){
                                $art_id = $libraries['article'][$sup_id][$art]??null;
                            }
                            $values[] = [
                                'item_name' => $itemName,
                                'mr_cat_item_id' => $item_id,
                                'mr_material_category_mcat_id' => $row['mr_material_category_mcat_id'],
                                'clr_id' => null,
                                'size' => $row[$widthKey]??null,
                                'mr_supplier_sup_id' => $sup_id,
                                'mr_article_id' => $art_id,
                                'uom' => gStUom($row[$uomKey])??null,
                                'consumption' => $consumption,
                                'extra_percent' => number_format((float)$extra_percent*100, 3, '.', ''),
                                'precost_unit_price' => $precost_unit_price,
                                'freight' => $freightCost,
                                'depends_on' => $dependsOn,
                                'sl' => $sl,
                                'extra_qty' => $extraQty,
                                'unit_consumption' => $unit_consumption,
                                'total' => $total,
                            ];
                        }
                    }else{
                        return [
                            'type' => 'error',
                            'message' => $sheetErMes
                        ];
                    }
                }
            }

            return [
                'type' => 'success',
                'totalUnitPrice'=> $totalUnitPrice,
                'totalFreightCost'=> $totalFreightCost,
                'bom'=> $values,
            ];

        } catch (\Exception $e) {
            return [
                'type' => 'error',
                'message' => 'Tab - '.$tabIndex. '-'.$e->getMessage()
            ];
        }
    }

    public function makeStyleOtherInfo($data, $styleInfo, $libraries_opr, $tabIndex)
    {
        // wash info
        $washName = '';
        $washFlag = '';
        $oper = $this->gStarOperation();
        try {
            foreach ($styleInfo as $key => $stl) {
                $washKey = array_search('WASH', $stl);
                if ($washKey !== false) {
                    $wash_name = $stl[$washKey+1]??'';
                    $washFlag = strpos($wash_name, 'No wash') !== false?0:1;
                    if($washFlag == 1){
                        $washName = $wash_name;
                    }
                }
            }
            // other info
            $itemFlag = 0;
            $values = [];
            $washRepName = strtolower(str_replace(["\n", ' ', '-', "'", '"'], '', $washName));
            foreach ($data as $key => $row) {
                if($itemFlag == 0){
                    $row = array_map('trim', $row);
                }
                if (!empty(array_intersect(['OTHER (wash, artworks…)', 'PLM CODE', 'TOTAL'], $row))) {
                    $rowKey = $key;
                    $itemFlag = 1;
                    continue;
                }
                if($itemFlag == 1){
                    $sheetHead = $data[$rowKey];
                    $headFlag = 0;
                    $itemKey = array_search('OTHER (wash, artworks…)', $sheetHead);
                    $codeKey = array_search('PLM CODE', $sheetHead);
                    $totalKey = array_search('TOTAL', $sheetHead);
                    
                    if ($itemKey == false) {
                        $msg = 'OTHER (wash, artworks…)';
                        $headFlag = 1;
                    }
                    if ($codeKey == false) {
                        $msg = 'PLM CODE';
                        $headFlag = 1;
                    }
                    if ($totalKey == false) {
                        $msg = 'TOTAL';
                        $headFlag = 1;
                    }
                    
                    if ($headFlag == 1) {
                        $sheetFlag = 1;
                        $sheetErMes = $msg . ' Headline not found!';
                    }
                    if ($headFlag == 0) {
                        if($row[$itemKey] != '' && $row[$totalKey] > 0){
                            $itemRepName = strtolower(str_replace(["\n", ' ', '-', "'", '"'], '', $row[$itemKey]));
                            if($itemRepName == $washRepName){
                                if($washFlag == 0){
                                    continue;
                                }
                                $oprName = 'Wash';
                                $type = strtolower(str_replace(["\n", ' ', '-', "'", '"'], '', $washName));
                            }else{
                                $oprName = $oper[$row[$codeKey]]??'';
                                if($oprName == ''){
                                    continue;
                                }
                                $type = '';
                            }
                            $washInfo = $libraries_opr[$oprName];
                            $values[] = [
                                'opr_name' => $oprName,
                                'mr_operation_opr_id' => $washInfo->opr_id,
                                'opr_type' => $washInfo->opr_type,
                                'uom' => 'Piece',
                                'unit_price' => $row[$totalKey],
                                'type' => $type,
                                
                            ];
                        }
                    }else{
                        return [
                            'type' => 'error',
                            'message' => 'Tab - '.$tabIndex. '-'.$sheetErMes
                        ];
                    }
                }
            }
            if(count($values) > 0){
                $values = collect($values)->groupBy('opr_name', true)->map(function($q){
                    $p = (object)[];
                    $p = $q->first();
                    $p['unit_price'] = $q->sum('unit_price');
                    return $p;
                });
            }else{
                return [
                    'type' => 'error',
                    'message' => 'Tab - '.$tabIndex. '-'.'OTHER (wash, artworks…) no data found!'
                ];
            }
            return [
                'type' => 'success',
                'value' => $values
            ];
        } catch (\Exception $e) {
            return [
                'type' => 'error',
                'message' => 'Tab - '.$tabIndex. '-'.$e->getMessage()
            ];
        }
    }

    public function getItemLibraries()
    {
        // 
        $itemNames = collect(item_by_id())->pluck('item_name', 'id')->toArray();
        $itemNames = array_map(function($val) { return strtolower(str_replace(["\n", ' ', '-', "'", '"'], '', $val)); }, $itemNames);
        return array_flip($itemNames);
    }

    public function gStarSupplier($value='')
    {
        return [
            strtolower(str_replace(["\n", ' ', '-', "'", '"', '.', '_'], '', 'Mizuda Group'))=>736,
            strtolower(str_replace(["\n", ' ', '-', "'", '"', '.', '_'], '', 'Mizuda'))=>736,
            strtolower(str_replace(["\n", ' ', '-', "'", '"', '.', '_'], '', 'COPEN'))=>739,
            strtolower(str_replace(["\n", ' ', '-', "'", '"', '.', '_'], '', 'FREUDENBERG'))=>827,
            strtolower(str_replace(["\n", ' ', '-', "'", '"', '.', '_'], '', 'Rudholm & HK AB.'))=>697,
            strtolower(str_replace(["\n", ' ', '-', "'", '"', '.', '_'], '', 'Wing Hing'))=>54,
            strtolower(str_replace(["\n", ' ', '-', "'", '"', '.', '_'], '', 'YKK Bangladesh'))=>61,
            strtolower(str_replace(["\n", ' ', '-', "'", '"', '.', '_'], '', 'YKK'))=>61,
            strtolower(str_replace(["\n", ' ', '-', "'", '"', '.', '_'], '', 'EPYLLION'))=>708,
            strtolower(str_replace(["\n", ' ', '-', "'", '"', '.', '_'], '', 'Coats'))=>787,
            strtolower(str_replace(["\n", ' ', '-', "'", '"', '.', '_'], '', 'Clotex BD'))=>699,
            strtolower(str_replace(["\n", ' ', '-', "'", '"', '.', '_'], '', 'Trimco'))=>554,
            strtolower(str_replace(["\n", ' ', '-', "'", '"', '.', '_'], '', 'ISA TANTEC'))=>742,
            strtolower(str_replace(["\n", ' ', '-', "'", '"', '.', '_'], '', 'SAB'))=>1010,
            strtolower(str_replace(["\n", ' ', '-', "'", '"', '.', '_'], '', 'SAB_Zhejiang'))=>1010,
        ];
    }

    public function gStarOperation($value='')
    {
        return [
            '1910508' =>'Printing',
            '1920020' =>'Printing',
            'ATP001' =>'Printing',
            '1517214' =>'Printing',
            '1910412' =>'Printing',
            '1421000' =>'Embroidery',
            '1517198' =>'Embroidery',
            '1510003' =>'Embroidery',
            '1510020' =>'Embroidery',
        ];
    }

    public function insertItem($itemName, $cat)
    {
        $item = McatItem::firstOrNew([
            'mcat_id' => $cat,
            'item_name' => $this->quoteReplaceHtmlEntry($itemName),
            'dependent_on' => 0,
            'created_by' => 41
        ]);
        $item->save();
        if (Cache::has('item_by_id')) {
            Cache::forget('item_by_id');
        }
        return $item->id;
    }
}
