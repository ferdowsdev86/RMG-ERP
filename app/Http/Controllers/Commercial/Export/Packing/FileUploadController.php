<?php

namespace App\Http\Controllers\Commercial\Export\Packing;

use App\Http\Controllers\Controller;
use App\Models\Commercial\ExportChildPOInfo;
use App\Models\Merch\ProductSize;
use App\Models\Merch\PurchaseOrder;
use DB, Validator, Cache;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
class FileUploadController extends Controller
{
    public function index()
    {
        $data['unit'] = unit_by_id();
        $data['buyer'] = collect(buyer_by_id())->where('b_id', 51)->pluck('b_name','b_id');
        return view('commercial.export.packing.upload-index', compact('data'));
    }

    public function getPacking(Request $request)
    {
        try {
            // dd($request->all());
            $poEx = explode('¿', $request->po_no);
            $poNo = $poEx[0];
            $orderId = $poEx[1];
            $orderData = DB::table('mr_order_entry');
            $orderSqlData = $orderData->toSql();
            $data['getPacking'] = DB::table('mbm_production.pr_po_packing_list as pl')
                ->select('pl.*', 'p.po_no', 'p.clr_id')
                ->leftJoin('mr_purchase_order as p', 'pl.po_id', 'p.po_id')
                ->where('p.po_no', $poNo)
                ->orderBy('pl.headline', 'asc')
                ->get();
            $data['po'] = DB::table('mr_purchase_order as p')
                ->select('p.*', 'ord.order_id')
                ->leftJoin(DB::raw('(' . $orderSqlData . ') AS ord'), function ($join) use ($orderData) {
                    $join->on('ord.order_id', "p.mr_order_entry_order_id")->addBinding($orderData->getBindings());
                })
                ->where('ord.order_id', $orderId)
                ->where('p.po_no', $poNo)
                ->get();
            $data['order'] = DB::table('mr_order_entry')
                ->where('order_id', $orderId)
                ->first();
            $data['getColor'] = material_color_by_id();
            $data['po_no'] = $poNo;
            $data['order_id'] = $orderId;
            // dd($data);
            return view('commercial.export.packing.upload-index', $data);
        } catch (\Exception $e) {
            $bug = $e->getMessage();
            toastr()->error($bug);
            return back();
        }
    }
    public function process(Request $request)
    {
        $result['type'] = 'error';
        
        $validator = Validator::make($request->all(), [
            'size_color_file' => 'required|mimes:xlsx,pdf',
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $result['message'] = $message;
            }
            return $result;
        }

        try {
            $input = $request->all();
            if ($request->file('size_color_file')) {
                $extension = $request->size_color_file->getClientOriginalExtension();
                if (in_array($extension, ['pdf', 'PDF'])) {
                    $parser = new \Smalot\PdfParser\Parser();
                    $pdf = $parser->parseFile($request->file('size_color_file'));
                    $pages = $pdf->getPages();
                    return $this->ovsSizeBreakdown($pages, $request);
                } else {
                    $result['message'] = 'This extension format is under construction';
                }
            }
            return $result;

        } catch (\Exception $e) {
            $result['message'] = $e->getMessage();
            return $result;
        }
    }

    public function ovsSizeBreakdown($pages, $request)
    {
        $dataFormat['type'] = 'error';
        $getColor = material_color_by_id();
        $getCountry = country_by_id();
        $getPo = DB::table('mr_purchase_order')
            ->select('po_id', 'mr_order_entry_order_id as order_id', 'po_no', 'clr_id as clr_name', 'po_delivery_country as cnt_id')
            ->where('mr_order_entry_order_id', $request->order_id)
            ->where('po_no', $request->po_no)
            ->get();
        $getPo = collect($getPo)->map(function($q)use($getColor, $getCountry){
            $q->clr_name = Str::lower($getColor[$q->clr_name]->clr_name);
            $q->cnt_name = Str::lower($getCountry[$q->cnt_id]->cnt_name);
            return $q;
        });
        // dd($getPo);
        try {
            $flag = 0;
            $dataResult = [];
            $summary = [];
            $description = '';
            $gender = '';
            $size_description = '';
            $headline = '';
            $poId = '';
            $hs_code = '';
            $babiNgirsFlag = 0;
            if(isset($pages[0])){
                $firstPage = $pages[0]->getText();
                // description
                if (strpos($firstPage, 'Goods Description') !== false) {
                    $getDesExplode = explode('Goods Description', $firstPage);
                    if(isset($getDesExplode[1])){
                        // $desIndeExp = array_diff(explode(PHP_EOL, $getDesExplode[1]), array(' '));
                        $desIndeExp = preg_split('/\n|\t\n|\r\n?/', $getDesExplode[1]);
                        $description = $desIndeExp[0]??'';
                        if(strpos($description, '&') !== false){
                            $genderDes = explode('&', $description);
                            if(count($genderDes) == 2){
                                if($genderDes[0] == "BABIES'"){
                                    $babiNgirsFlag = 1;
                                }
                                $otherGender = trim($genderDes[1]);
                                $genderDesEx = explode(' ', $otherGender);
                                $gender = $genderDesEx[0];
                                $size_description = str_replace($gender, '', $otherGender);
                            }
                        }else{
                            $genderDesEx = explode(' ', $description);
                            $gender = $genderDesEx[0];
                            $size_description = str_replace($gender, '', $description);
                        }
                    }
                }
                // hs code
                if (strpos($firstPage, 'HS CODE :') !== false) {
                    $getHsExplode = explode('HS CODE :', $firstPage);
                    if(isset($getHsExplode[1])){
                        // $hsIndeExp = array_diff(explode(PHP_EOL, $getHsExplode[1]), array(' '));
                        $hsIndeExp = preg_split('/\n|\t\n|\r\n?/', $getHsExplode[1]);
                        $hs_code = $hsIndeExp[0]??'';
                        $hs_code = trim(preg_replace('/([\s\t\n\r])/', ' ', $hs_code));
                    }
                }
                
                // info
                if (strpos($firstPage, 'Heading:') !== false) {
                    $getHeadExp = explode('Heading:', $firstPage);
                    if(isset($getHeadExp[1])){
                        $headInfo = substr($getHeadExp[1], 0, strpos($getHeadExp[1], "Ordine:"));
                        // $headline = trim(array_diff(explode(PHP_EOL, $headInfo), array(' '))[0])??'';
                        $headline = preg_split('/\n|\t\n|\r\n?/', $headInfo)[0]??'';
                        $headline = trim($headline);
                        $headInfoPreg = trim(preg_replace('/([\s\t\n\r])/', ' ', $headInfo));
                        $headInfoPreg = preg_replace('/\s+/', ' ',$headInfoPreg);
                        if (strpos($headInfoPreg, "Supplier's Style:") !== false) {
                            $getPoExplode = explode("Supplier's Style:", $headInfoPreg);
                            if(isset($getPoExplode[1])){
                                $poId = explode(' ', trim($getPoExplode[1]), 2)[0]??'';
                            }
                        }
                    }
                }
            }
            foreach ($pages as $page) {
                $pageData = $page->getText();
                // dd($pageData);
                $lotDetails = preg_split("/\Company's Style:/", $pageData);
                foreach ($lotDetails as $key => $lot) {
                    if (strpos($lot, "Ordine:") !== false) {
                        $companyExp = explode(' ', trim($lot), 2)[0]??'';
                        if($headline == 'OVS-EZ'){
                            // $sizeAreaEx = explode('Lot'.PHP_EOL.'Nr', $lot);
                            $sizeAreaEx = explode('Lot'."\n".'Nr', $lot);;
                            if(isset($sizeAreaEx[1])){
                                if (strpos($sizeAreaEx[1], "LOT Total:") !== false) {
                                    $sizeAreaPos = substr($sizeAreaEx[1], 0, strpos($sizeAreaEx[1], "LOT Total:"));
                                    // $sizeExlo = array_filter(array_diff(explode(PHP_EOL, $sizeAreaPos), array(' ')));
                                    $sizeExlo = preg_split('/\n|\r\n?/', $sizeAreaPos);
                                    $sizeExlo = array_filter($sizeExlo);
                                    array_shift($sizeExlo);
                                    $lotNo = trim(end($sizeExlo));
                                    array_pop($sizeExlo);
                                }else{
                                    $sizeAreaPos = substr($sizeAreaEx[1], 0, strpos($sizeAreaEx[1], "Signature & Date"));
                                    // $sizeExlo = array_filter(array_diff(explode(PHP_EOL, $sizeAreaPos), array(' ')));
                                    $sizeExlo = preg_split('/\n|\r\n?/', $sizeAreaPos);
                                    $sizeExlo = array_filter($sizeExlo);
                                    array_shift($sizeExlo);
                                    $lotNo = trim(end($sizeExlo));
                                }
                                
                                $sizeValue = $this->sizeQtyChunkValue($sizeExlo);
                                $sizeValue['lot_no'] = $lotNo;
                                $sizeValue['pcs_kit'] = 1;
                                $lotSummary = $this->getLotSummary($lot);
                                $sizeValue = array_merge($sizeValue, $lotSummary);
                                $dataResult[] = $sizeValue;
                            }
                        }else{
                            
                            // $sizeAreaEx = explode('Lot'.PHP_EOL.'Nr'.PHP_EOL, $lot);
                            $sizeAreaEx = explode('Lot'."\n".'Nr'."\n", $lot);
                            // dd($sizeAreaEx);
                            if(isset($sizeAreaEx[1])){
                                if (strpos($sizeAreaEx[1], "Pcs for Kit") !== false) {
                                    $sizeAreaPos = substr($sizeAreaEx[1], 0, strpos($sizeAreaEx[1], "Pcs for Kit"));
                                    // $sizeExlo = array_filter(array_diff(explode(PHP_EOL, $sizeAreaPos), array(' ')));
                                    $sizeExlo = preg_split('/\n|\t\n|\r\n?/', $sizeAreaPos);
                                    $sizeExlo = array_filter($sizeExlo);
                                    array_shift($sizeExlo);
                                    $pcsKit = trim(end($sizeExlo));
                                    array_pop($sizeExlo);
                                    $lotSummary = $this->getLotSummary($lot);
                                    $sizeValue = $this->sizeQtyValue($sizeExlo);
                                    $sizeValue['pcs_kit'] = $pcsKit??'';
                                    $sizeValue = array_merge($sizeValue, $lotSummary);
                                    $dataResult[] = $sizeValue;
                                }else{
                                    $sizeAreaPos = substr($sizeAreaEx[1], 0, strpos($sizeAreaEx[1], "Signature & Date"));
                                    // $sizeExlo = array_filter(array_diff(explode(PHP_EOL, $sizeAreaPos), array(' ')));
                                    $sizeExlo = preg_split('/\n|\t\n|\r\n?/', $sizeAreaPos);
                                    $sizeExlo = array_filter($sizeExlo);
                                    array_shift($sizeExlo);
                                    $sizeValue = $this->sizeQtyValue($sizeExlo);
                                    $dataResult[] = $sizeValue;
                                }
                                
                            }
                        }
                    }else if (strpos($lot, 'LOT No.:') !== false) {
                        $sizeAreaEx = explode("Heading:", $lot);
                        if(isset($sizeAreaEx[1]) && strpos($sizeAreaEx[1], "Pcs for Kit") !== false){
                            $lotSummary = $this->getLotSummary($lot);
                            $sizeAreaPos = substr($sizeAreaEx[1], 0, strpos($sizeAreaEx[1], "Pcs for Kit"));
                            // $sizeExlo = array_filter(array_diff(explode(PHP_EOL, $sizeAreaPos), array(' ')));
                            $sizeExlo = preg_split('/\n|\t\n|\r\n?/', $sizeAreaPos);
                            $sizeExlo = array_filter($sizeExlo);
                            $pcsKit = trim(end($sizeExlo));
                            array_shift($sizeExlo);
                            array_pop($sizeExlo);
                            $sizeValue = $this->sizeQtyValue($sizeExlo);
                            $lastKey = array_key_last($dataResult);
                            $dataResult[$lastKey]['value'] = array_merge(end($dataResult)['value'], $sizeValue['value']);
                            $dataResult[$lastKey]['pcs_kit'] = $pcsKit;
                            $dataResult[$lastKey] = array_merge($dataResult[$lastKey],$lotSummary);
                        }
                    }
                }
            }
            $headCnt = ovs_heading(Str::lower($headline));
            // dd($headline, $headCnt, $getPo, $dataResult);
            // color wise po details
            $dataResult = collect($dataResult)->map(function($q)use($getPo, $headCnt){
                $color = Str::lower($q['color']);
                $getPur = collect($getPo)->filter(function ($item) use ($color) {
                    return false !== stripos($item->clr_name, $color);
                });
                $getPur = collect($getPur)->filter(function ($item) use ($headCnt) {
                    return false !== stripos($item->cnt_name, $headCnt);
                })->pluck('po_id')->first();
                $q['po_id'] = $getPur??null;
                // $q['po_id'] = collect($getPo)->where('clr_name', $color)->pluck('po_id')->first();
                if($q['po_id'] != null){
                    return $q;
                }
            })->filter()->values();
            $getPo = collect($dataResult)->pluck('po_id');
            if(count($getPo)==0){
                $dataFormat['message'] = 'PO color not match!';
                return $dataFormat;
            }
            $fname = $poId.'-packing-list.' . pathinfo($request->file("size_color_file")->getClientOriginalName(), PATHINFO_EXTENSION);
            $filePath = $this->fileSore($request->file('size_color_file'), $fname);
            foreach ($getPo as $key => $po) {
                $summary['headline'] = $headline;
                $summary['hs_code'] = $hs_code;
                $summary['babiNgirsFlag'] = $babiNgirsFlag;
                $summary['gender'] = $gender;
                $summary['size_description'] = $size_description;
                $summary['description'] = $description;
                $summary['file_url'] = $filePath;
                $summary['b_id'] = $request->b_id;
                $summary['po_id'] = $po;
                $sizeDataDetails = collect($dataResult)->where('po_id', $po);
                // insert data
                $d = $this->storePackingList($sizeDataDetails, $summary);
                if($d['type'] == 'error'){
                    return $d;
                }
            }
            
            $dataFormat['type'] = 'success';
            $dataFormat['message'] = 'Successfully Updated';
            return $dataFormat;
        } catch (\Exception $e) {
            $dataFormat['message'] = $e->getMessage();
            return $dataFormat;
        }
    }

    public function sizeQtyValue($sizeExlo)
    {
        $sizeData = [];
        $sizeExlo[0] = $sizeExlo[0].' '.$sizeExlo[1];
        unset($sizeExlo[1]);
        $sizeExlo = array_values($sizeExlo);
        foreach ($sizeExlo as $key => $value) {
            $sizeExlode = array_values(array_filter(array_diff(explode(' ', $value), array(' '))));
            if($key == 0){
                if(count($sizeExlode) > 2){
                    $sizeData['lot_no'] = $sizeExlode[0];
                    $sizeReplace = $sizeExlode[count($sizeExlode) -2]; 
                    if(str_contains($sizeReplace, '-')){
                        $str = preg_replace('/[^0-9.-]+/', '', $sizeReplace);
                        $size_key = str_replace('-', '/', $str);
                        $strKey = $str;
                    }else{
                        $size_key = substr($sizeReplace, -1);
                        $strKey = $size_key;
                    }
                    // color info
                    $colorName = '';
                    $colorEx = explode($sizeExlode[0], $value);
                    $colorMapTrim = array_values(array_filter(array_map('trim', $colorEx)));
                    if(count($colorMapTrim) > 0){
                        if(strpos($colorMapTrim[0], $strKey) !== false){
                            $colorName = substr($colorMapTrim[0], 0, strpos($colorMapTrim[0], $strKey));
                        }
                    }
                    $sizeData['color'] = $colorName;
                }else{
                    $size_key = $sizeExlode[count($sizeExlode) -2];
                    $size_key = str_replace('-', '/', $size_key??'');
                }
            }else{
                $size_key = str_replace('-', '/', $sizeExlode[0]??'');
            }
            if($size_key != ''){
               $sizeData['value'][] = [
                    'size' => $size_key,
                    'qty' => (float)end($sizeExlode)
                ]; 
            }
        }
        return $sizeData;
    }

    public function sizeQtyChunkValue($data)
    {
        $dataChunk = collect($data)->chunk(4);
        $sizeData = [];
        $color = '';
        $net_weight = '';
        $gross_weight = '';
        foreach ($dataChunk as $sizeValue) {
            $sizeValue = array_values($sizeValue->toArray());
            //dd($sizeValue);
            $sizeQty = [];
            if(count($sizeValue) == 4){
                $weight = trim($sizeValue[0]);
                // net weight, gross weight
                $weightSpace = array_filter(explode(' ', $weight));
                array_pop($weightSpace);
                $net_weight = end($weightSpace);
                array_pop($weightSpace);
                $gross_weight = end($weightSpace);
                $pcs = (float)($sizeValue[2]);
                $sizeColor = $sizeValue[3];
                // size and color
                $sizeColorRep = trim(preg_replace('/([\t])/', '@', $sizeColor));
                $sizeColorEx = array_filter(explode('@', $sizeColorRep));
                $color = $sizeColorEx[0];
                $sizeQty = [
                    'size' => str_replace('-', '/', end($sizeColorEx)),
                    'qty' => $pcs,
                    'gross_weight' => str_replace(',', '.', $gross_weight),
                    'net_weight' => str_replace(',', '.', $net_weight)
                ];
                $sizeData['value'][] = $sizeQty;
            }
        }
        $sizeData['color'] = $color;
        // $sizeData['net_weight'] = preg_replace('/[^0-9.-]+/', '', $net_weight);
        // $sizeData['gross_weight'] = preg_replace('/[^0-9.-]+/', '', $gross_weight);
        return $sizeData;
    }

    public function getLotSummary($lot)
    {
        $summary = [];
        if (strpos($lot, 'LOT Total:') !== false) {
            $getLotExplode = explode("LOT Total:", $lot);
            // $getLotArea = substr($getLotExplode[1], 0, strpos($getLotExplode[1], "Ctns".PHP_EOL));
            $getLotArea = substr($getLotExplode[1], 0, strpos($getLotExplode[1], "Ctns"."\n"));
            // $getLotExlo = array_filter(array_diff(explode(PHP_EOL, $getLotArea), array(' ')));
            $getLotExlo = preg_split('/\n|\t\n|\r\n?/', $getLotArea);
            $getLotExlo = array_filter($getLotExlo);
            if(count($getLotExlo) > 3){
                $lotSumm = [];
                foreach ($getLotExlo as $key => $q) {
                    $strE = array_values(array_filter(explode(' ', $q)));
                    $strValues = array_values(array_filter(preg_replace('/[^0-9.,]+/', '', $strE)));
                    foreach ($strValues as $key => $value) {
                        $strExplode = array_values(explode(',', $value));
                        $strLot = str_replace('.', '', $strExplode[0]);
                        if(count($strExplode) > 0){
                            $secDigi = $strExplode[1]??0;
                            $strLot = $strLot.'.'.$secDigi;
                        }
                        $lotSumm[] = $strLot;
                    }
                }
                $summary = [
                    'gross_weight' => $lotSumm[0],
                    'net_weight' => $lotSumm[1],
                    'cbm' => $lotSumm[2],
                    'total_pcs' => $lotSumm[3],
                    'total_ctns' => $lotSumm[4],
                ];
            }
        }
        return $summary;
    }

    public function storePackingList($data, $summary)
    {
        $result['type'] = 'error';
        DB::beginTransaction();
        try {
            // dd($data, $summary);
            $color = material_color_by_id();
            $getSize = collect(size_by_id())->pluck('id', 'mr_product_pallete_name');
            $po = PurchaseOrder::findOrFail($summary['po_id']);

            // check file exists
            $packList = DB::table('mbm_production.pr_po_packing_list')
                ->where('po_id', $summary['po_id'])
                // ->where('headline', $summary['headline'])
                // ->where('description', $summary['description'])
                ->get();
            $packingCheck = collect($packList)->where('headline', $summary['headline'])->where('description', $summary['description']);
            if($packingCheck == null){
                $result['message'] = 'This File Already exists';
                return $result;
            }
            // new summary
            $nGrossWeight = collect($data)->sum('gross_weight')??0;
            $nNetWeight = collect($data)->sum('net_weight')??0;
            $nCbm = collect($data)->sum('cbm')??0;
            $nQty = collect($data)->sum('total_pcs')??0;
            $nCtns = collect($data)->sum('total_ctns')??0;
            // old summary
            $oGrossWeight = collect($packList)->sum('gross_weight')??0;
            $oNetWeight = collect($packList)->sum('net_weight')??0;
            $oCbm = collect($packList)->sum('cbm')??0;
            $oQty = collect($packList)->sum('total_qty')??0;
            $oCtns = collect($packList)->sum('total_carton')??0;
            // total summary
            $tGrossWeight = $nGrossWeight + $oGrossWeight;
            $tNetWeight = $nNetWeight + $oNetWeight;
            $tCbm = $nCbm + $oCbm;
            $tQty = $nQty + $oQty;
            $tCtns = $nCtns + $oCtns;
            // export_child_po_info insert/update
            $export = ExportChildPOInfo::updateOrCreate(
                [
                    'mr_purchase_order_id' => $summary['po_id'],
                ],
                [
                    'mr_order_entry_order_id' => $po->mr_order_entry_order_id,
                    'po_qty' => $po->po_qty,
                    'inv_qty' => $tQty, //total packing qty
                    'value' => number_format((float)$tQty*$po->country_fob, 2, ".", ""), // unit price * total packing qty
                    'total_export_qty' => $tQty, //total packing qty
                    'unit_price' => $po->country_fob,
                    'gross_weight' => $tGrossWeight,
                    'cbm' => $tCbm,
                    'net_weight' => $tNetWeight,
                    'carton_qty' => $tCtns,
                    'clr_code' => $color[$po->clr_id]->clr_name??'',
                    'garment_description' => $summary['description']
                ]
            );
            
            // mr_purchase_order update
            if($po->po_qty > $tQty){
                $packingStatus = 3;
                $exportStatus = 1;
            }else if($po->po_qty < $tQty){
                $packingStatus = 3;
                $exportStatus = 1;
            }else{
                $packingStatus = 1;
                $exportStatus = 1;
            }
            $po->update([
                    'carton_qty' => $tCtns,
                    'cbm' => $tCbm,
                    'net_weight' => $tNetWeight,
                    'gross_weight' => $tGrossWeight,
                    'packing_status' => $packingStatus, //for po qty == 1, < 2, > 3
                    //'export_status' => $exportStatus, //for po qty >= 1, < 2
                    // 'export_qty' => $tQty, // total packing qty
                ]);
            // pr_po_packing
            $packingNo = date('ymdhis');
            $packingId = DB::table('mbm_production.pr_po_packing')
                ->insertGetId([
                    'packing_no' => $packingNo,
                    'export_child_po_info_id' => $export->id,
                    'po_id' => $summary['po_id'],
                    'packing_qty' => $tQty,
                    'gross_weight' => $tGrossWeight,
                    'net_weight' => $tNetWeight,
                    'packing_date' => date('Y-m-d')
                ]);
            //pr_po_file
            DB::table('mbm_production.pr_po_file')
                ->insert([
                    'packing_no' => $packingNo,
                    'path' => $summary['file_url']
                ]);
            $genderData = $summary['gender'];
            // pr_po_packing_list
            $packingListId = DB::table('mbm_production.pr_po_packing_list')
                ->insertGetId([
                    'packing_id' => $packingId,
                    'export_child_po_info_id' => $export->id,
                    'headline' => $summary['headline'],
                    'description' => $summary['description'],
                    'hs_code' => $summary['hs_code'],
                    'total_carton' => $nCtns,
                    'file_url' => $summary['file_url'],
                    'total_qty' => $nQty,
                    'gross_weight' => $nGrossWeight,
                    'net_weight' => $nNetWeight,
                    'cbm' => $nCbm,
                    'po_id' => $summary['po_id']
                ]);
            foreach ($data as $pack) {
                // pr_po_packing_lot
                $packingLotId = DB::table('mbm_production.pr_po_packing_lot')
                    ->insertGetId([
                        'pack_list_id' => $packingListId,
                        'lot_no' => $pack['lot_no'],
                        'pcs_kit' => $pack['pcs_kit'],
                        'total_carton' => $pack['total_ctns'],
                        'total_qty' => $pack['total_pcs'],
                        'gross_weight' => $pack['gross_weight'],
                        'net_weight' => $pack['net_weight'],
                        'cbm' => $pack['cbm']
                    ]);
                foreach ($pack['value'] as $key => $value) {
                    if($summary['headline'] == 'OVS-EZ'){
                        $qty = $value['qty'];
                        $tCarton = $pack['total_ctns']/count($pack['value']);
                        $gWeight = $value['gross_weight'];
                        $nWeight = $value['net_weight'];
                        $sCbm = $pack['cbm']/count($pack['value']);
                    }else{
                        $qty = ($pack['total_pcs']/$pack['pcs_kit'])*$value['qty'];
                        $tCarton = ($pack['total_ctns']/$pack['pcs_kit'])*$value['qty'];
                        $gWeight = ($pack['gross_weight']/$pack['pcs_kit'])*$value['qty'];
                        $nWeight = ($pack['net_weight']/$pack['pcs_kit'])*$value['qty'];
                        $sCbm = ($pack['cbm']/$pack['pcs_kit'])*$value['qty'];
                    }
                    $sizeId = $getSize[$value['size']] ?? '';
                    if ($sizeId == '') {
                        // insert create
                        $sizeId = $this->insertProductSize(0, $value['size']);
                        $getSize = collect(size_by_id())->pluck('id', 'mr_product_pallete_name');
                    }
                    
                    if($summary['babiNgirsFlag'] == 1){
                        $sizeWaist = explode('/', $value['size']);
                        if((int)$sizeWaist[0] < 18){
                            $summary['gender'] = "BABIES'";
                        }else{
                            $summary['gender'] = $genderData;
                        }
                    }
                    // pr_po_packing_size
                    $des = $summary['gender'].' '.$summary['size_description'];
                    DB::table('mbm_production.pr_po_packing_size')
                        ->insertGetId([
                            'pack_lot_id' => $packingLotId,
                            'pack_list_id' => $packingListId,
                            'po_id' => $summary['po_id'],
                            'qty' => $qty,
                            'size_id' => $sizeId,
                            'total_carton' => $tCarton,
                            'gross_weight' => $gWeight,
                            'net_weight' => $nWeight,
                            'cbm' => $sCbm,
                            'description' => preg_replace('/\s+/', ' ',$des),
                            'gender' => str_replace("'", "", $summary['gender'])
                        ]);
                }
                
            }
            DB::commit();
            $result['type'] = 'success';
            $result['message'] = 'Successfully Updated';
            return $result;
        } catch (\Exception $e) {
            DB::rollback();
            $result['message'] = $e->getMessage();
            return $result;
        }
    }
    public function fileSore($file, $filename)
    {
        $extension = $file->getClientOriginalExtension();
        // $filename = uniqid() . '.' . $file->getClientOriginalExtension();

        $directory = 'assets/files/Production/Packing/' . date("Y") . '/' . date("m") . '/';
        //If the directory doesn't already exists.
        if (!is_dir($directory)) {
            //Create our directory.
            mkdir($directory, 0755, true);
        }
        $directory = '/' . $directory;
        $file->move(public_path($directory), $filename);
        $dir = $directory . $filename;
        return $dir;

    }

    public function insertProductSize($group, $key)
    {
        $id = ProductSize::create(['mr_product_size_group_id' => $group, 'mr_product_pallete_name' => $key])->id;
        if (Cache::has('size_by_id')) {
            Cache::forget('size_by_id');
        }
        return $id;
    }

    public function poSizeQty(Request $request)
    {
        $input = $request->all();
        try {
            $getPoSizeQty = DB::table('mbm_production.pr_po_packing_size')
                ->select('size_id', 'qty')
                ->where('pack_list_id', $input['id'])
                ->get();
            $getPoSizeQty = collect($getPoSizeQty)->groupBy('size_id', true)->map(function($q){
                return $q->qty = collect($q)->sum('qty');
            });
            $productSize = size_by_id();
            return view('commercial.export.packing.po-size-breakdown', compact('getPoSizeQty', 'productSize', 'input'));
        } catch (\Exception $e) {
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
            return 'error';
        }
    }

    public function packDelete(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            $packingList = DB::table('mbm_production.pr_po_packing_list')
                ->where('id', $id)
                ->first();
            if($packingList == null){
                toastr()->error('No packing information found!');
                return back();
            }
            $packingId = $packingList->packing_id;
            $packing = DB::table('mbm_production.pr_po_packing')
                ->where('id', $packingId)
                ->first();
            if($packing == null){
                toastr()->error('No packing master information found!');
                return back();
            }
            $packingNo = $packing->packing_no;

            DB::table('mbm_production.pr_po_packing_lot')
                ->where('pack_list_id', $id)
                ->delete();
            DB::table('mbm_production.pr_po_packing_size')
                ->where('pack_list_id', $id)
                ->delete();
            $file = DB::table('mbm_production.pr_po_file')
                ->where('packing_no', $packingNo)
                ->first();
            if($file != null){
                DB::table('mbm_production.pr_po_file')
                    ->where('id', $file->id)
                    ->delete();
                if(file_exists(public_path($file->path))){
                    unlink(public_path($file->path));
                }
            }
            DB::table('mbm_production.pr_po_packing_list')
                ->where('id', $id)
                ->delete();
            DB::table('mbm_production.pr_po_packing')
                ->where('id', $packingId)
                ->delete();
            DB::commit();
            toastr()->error("Successfully delete");
            return back();
        } catch (\Exception $e) {
            DB::rollback();
            toastr()->error($e->getMessage());
            return back();
        }
    }
}
