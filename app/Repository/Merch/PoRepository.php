<?php

namespace App\Repository\Merch;

use App\Contracts\Merch\PoInterface;
use App\Models\Merch\Country;
use App\Models\Merch\MaterialColor;
use App\Models\Merch\MrPoBomOtherCosting;
use App\Models\Merch\MrPoOperationNCost;
use App\Models\Merch\OrderBOM;
use App\Models\Merch\OrderBomOtherCosting;
use App\Models\Merch\OrderOperationNCost;
use App\Models\Merch\PoBOM;
use App\Models\Merch\PurchaseOrder;
use DB;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class PoRepository implements PoInterface
{
   public function __construct()
   {
       ini_set('zlib.output_compression', 1);
   }

    /**
    * @return array
    */

    public function pdfProcess($request)
    {
        $input = $request->all();
        if($request->file('size_color_file')){
            $parser = new \Smalot\PdfParser\Parser();
            $pdf = $parser->parseFile($request->file('size_color_file'));
            $pages = $pdf->getPages();

            
            if($input['b_id'] == 68){
                return $this->levisSizeBreakDownFormat($pages, $input);
            }else if($input['b_id'] == 47){
                return $this->hnmSizeBreakDownFormat($pages, $request);
            }else{
                dd('Format Not Found!');
            }
        }
        return $result;
    }

    public function levisSizeBreakDownFormat($pages, $input)
    {
        $getColor = collect(material_color_by_id())->pluck('clr_id', 'clr_name');
        $flag = 0;
        $data = [];
        $summery = [];
        $summery['order_id'] = $input['order_id'];
        $dataFormat['type'] = 'error';
        if(strpos($pages[0]->getText(), 'Purchase Order #') !== false){
            $reError['type'] = 'error';
            $reError['message'] = 'This layout is under construction, please PO Save Manual!';
            return $reError;
        }
        // basic info
        $getPoExplode = explode('PO NUMBER ', $pages[0]->getText());
        $poNo = substr($getPoExplode[1], 0, strpos($getPoExplode[1], "COMPANY CODE"));
        $summery['po_no'] = preg_replace('/([\r\n\t])/', '', $poNo);
        // get style no, color code, ex-factory date, country code
        $getRegularEx = explode('Line Qty U/M PO Unit Price Line Value', $pages[0]->getText());
        $getRegularInfo = $getRegularEx[1];
        $getRegularInfo = substr($getRegularInfo, 0, strpos($getRegularInfo, "Line Trans. Mode Hot"));
        
        preg_match_all("/\d{4,}[-]\d+/i",$getRegularInfo,$styleColor);
        $summery['remarks'] = $styleColor[0][0]??'';
        if($summery['remarks'] == ''){
            $dataFormat['message'] = 'Color Not Found!';
            return $dataFormat;
        }
        $getStyleColor = explode('-', $styleColor[0][0]);
        $summery['style_no'] = $getStyleColor[0];
        $summery['color_code'] = $getStyleColor[1];

        $colorId = $getColor[$getStyleColor[1]]??'';
        if($colorId == ''){
            $colorId = $this->insertColor($getStyleColor[1]);
            $getColor = collect(material_color_by_id())->pluck('clr_id', 'clr_name');
        }
        $summery['clr_id'] = $colorId;
        //  
        $regEx = '/(\d{2}[.])(\d{2}[.])(\d{4})/';
        preg_match_all($regEx, $getRegularInfo, $plannedDates);
        
        if(count($plannedDates[0]) > 2){
            $exFactoryDate = $plannedDates[0][1]??'';
        }else{
            $exFactoryDate = $plannedDates[0][0]??'';
        }

        if($exFactoryDate == ''){
            $dataFormat['message'] = 'Ex-Factory Date Not Found!';
            return $dataFormat;
        }
        $summery['po_ex_fty'] = date('Y-m-d', strtotime($exFactoryDate));
        $getCodeExplode = explode('Company', $getRegularInfo);
        $getCodePregExp = preg_replace('/([\r\n\t])/', ' ', $getCodeExplode[1]);
        $getCodeExp = array_filter(explode(' ',  $getCodePregExp));
        $getCodeSplic = array_splice($getCodeExp, (count($getCodeExp)-5), 5);
        $countryAddress = implode(' ', $getCodeExp);
        $summery['country_address'] = $countryAddress.' '.$getCodeSplic[0];
        // get country id
        $countryId = collect(country_by_id())->where('cnt_code', $getCodeSplic[0])->pluck('cnt_id')->first()??'';
        if($countryId == ''){
            $dataFormat['message'] = $getCodeSplic[0].' - Country Code Not Include in ERP Library!';
            return $dataFormat;
        }
        $summery['po_delivery_country'] = $countryId;
        foreach ($pages as $page) {
            if(strpos($page->getText(), 'Comp Sizes Comp Qty') !== false){
                $variable = $page->getText();
                $b = explode('size level', $variable);
                $d = $b[1];
                if(strpos($d, 'This Purchase Order') !== false){
                    $l = substr($d, 0, strpos($d, "This Purchase Order"));
                }else{
                    $l = $d;
                }
                if($l != ' '){
                    $dataReplace = preg_replace('~-{2,}~', '--', $l);
                    $dataExlode = explode('--', $dataReplace);
                    $dataFilter = array_filter(array_map('trim', $dataExlode));
                    if($flag == 0){
                        $flag = 1;
                        $firstIndex = explode(' ', $dataFilter[0]);
                        $dataFilter[0] = end($firstIndex);
                        if(count($dataFilter) > 4){
                            $newArray = [];
                            $firstReInd = $this->replaceVal(count($dataFilter), 5, 1);
                            $otherReInd = $firstReInd * 2;
                            for ($i=0; $i < count($dataFilter); $i++) { 
                                if($i == $firstReInd){
                                    $firstExlop = explode(' ', $dataFilter[$i]);
                                    if(count($firstExlop) > 0){
                                        $newArray[] =($firstExlop[0]);
                                        array_shift($firstExlop);
                                        $newArray[] = implode(' ',$firstExlop);
                                    }else{
                                        $newArray[] = $dataFilter[$i];
                                    }
                                }elseif($i == $otherReInd){
                                    $otherReInd = $otherReInd + $firstReInd;
                                    $otherExlop = explode(' ', $dataFilter[$i]);
                                    if(count($otherExlop) > 0){
                                        $lastIn = end($otherExlop);
                                        array_pop($otherExlop);
                                        $newArray[] = implode(' ',$otherExlop);
                                        $newArray[] = $lastIn;
                                    }else{
                                        $newArray[] = $dataFilter[$i];
                                    }
                                }else{
                                    $newArray[] = $dataFilter[$i];
                                }
                            }

                            $dataFilter = array_filter($newArray);
                        }
                        $fidata = $dataFilter;
                    }else{
                        $fidata = $dataFilter;
                    }
                    $datasi = preg_replace('/-+/', '', $fidata);
                    $datarspace = array_map('rtrim', $datasi);
                    $data[] = preg_replace('/\s\s+/', 'x', $datarspace);
                    
                }
            }
        }
        $data = array_filter($data); // remove empty array
        
        $result = [];

        foreach ($data as $key => $value) {
            $arrayDivision = count($value)/4;
            $arraySeperate = array_chunk($value, $arrayDivision);
            $arrayCombine = array_combine($arraySeperate[1], $arraySeperate[2]);
            $result = array_replace_recursive($result, $arrayCombine);
        }

        if(count($result) == 0){
            $dataFormat['message'] = 'Size not found!';
            return $dataFormat;
        }
        $dataFormat['value'] = $result;
        $dataFormat['summery'] = $summery;
        $dataFormat['input'] = $input;
        // order wise bom & costing info
        $otherInfo = $this->getOrderWiseBomNConstingInfo($input['order_id']);
        return $this->poAutoInsert($dataFormat, $otherInfo);
    }

    public function hnmSizeBreakDownFormat($pages, $request)
    {
        $exFactoryDates = $this->getHnmExFactory($request);
        $getColor = collect(material_color_by_id())->pluck('clr_id', 'clr_name');
        $getCountry = collect(country_by_id())->pluck('cnt_id', 'cnt_code');
        preg_match_all("/\d{4,}[-]\d+/i",$pages[0]->getText(),$arrayOrderNo);
        $poNo = $arrayOrderNo[0][0];
        
        $flag = 0;
        $data = [];
        $errorMessage = '';
        $errorColor = [];
        $dataFormat['type'] = 'error';
        foreach ($pages as $page) {
            $variable = $page->getText();

            $summery = [];
            $sizeQtyG = [];
            // get country, color, country code
            $reBreak = explode(' Size / Colour breakdown', $variable);
            $reTopBreak = preg_replace('/ Sizes in brackets indicate general European sizes/', '', $reBreak[0]);
            $reCharecter = str_replace('*', '', $reTopBreak);
            if(strpos($reCharecter, 'Article No:') !== false){
                $summery['po_no'] = $poNo;
                $summery['order_id'] = $request->order_id;
                $nwExplode = array_diff(explode(PHP_EOL, $reCharecter), array(' '));
                $reFirstS = array_filter(array_map('ltrim', $nwExplode)); // remove string first space;
                // get last 5 index
                $basicInfoA = array_splice($reFirstS, (count($reFirstS)-5), 5);

                $countryName = explode('/', $basicInfoA[0]);
                $countryName = $countryName[1]??$countryName[0];

                // $summery['country-name'] = $countryName;
                $countryCode = $basicInfoA[1].' '.$basicInfoA[2].$basicInfoA[3].$basicInfoA[4];
                $coCode = $basicInfoA[1];

                // $cOcode = explode(' ', $countryCode);
                // $summery['country-code-digit'] = $cOcode[0];
                // $summery['country-code'] = $countryCode;
                $countryId = $getCountry[$coCode]??'';
                if($countryId == ''){
                    $countryId = $this->insertCountry($countryName, $coCode);
                    $getCountry = collect(country_by_id())->pluck('cnt_id', 'cnt_code');
                }
                $summery['po_delivery_country'] = $countryId;
                $summery['po_ex_fty'] = $exFactoryDates[$coCode]??'';
                $summery['country_address'] = $countryName.' '.$countryCode;
                // remove last 5 index
                $basicTop = array_chunk($reFirstS, 2);
                foreach ($basicTop as $key => $value) {
                    $key = str_replace(':', '', $value[0]);
                    $key = str_replace(' ', '-', strtolower($key));
                    $summery[$key] = $value[1];
                }
                $summery['remarks'] = $summery['description'];
                $colorId = $getColor[$summery['colour-name']]??'';
                if($colorId == ''){
                    $colorId = $this->insertColor($summery['colour-name']);
                    $getColor = collect(material_color_by_id())->pluck('clr_id', 'clr_name');
                }
                $summery['clr_id'] = $colorId;
            }

            // dd($data);
            if(strpos($page->getText(), '* Sizes in brackets indicate general European sizes') !== false){
                
                $b = explode('* Sizes in brackets indicate general European sizes', $variable);
                $d = $b[1];
                
                if(strpos($d, 'Total') !== false){
                    $l = substr($d, 0, strpos($d, "Total"));
                    $separatorQ = explode('Quantity:', $l);
                    $lastSizeGroup = end($separatorQ);
                    $nwSizeGroup = array_diff(explode(PHP_EOL, $lastSizeGroup), array(' '));
                    $sgFirstS = array_filter(array_map('ltrim', $nwSizeGroup)); // remove string first space;
                    array_shift($sgFirstS);
                    
                    $totalQty = 0;
                    $contentSizeGroup = array_chunk($sgFirstS, 2);
                    foreach ($contentSizeGroup as $key => $value) {
                        preg_match('#\((.*?)\)#', $value[0], $match);
                        // $key = $value[0];
                        $key = $match[1];
                        $sizeQtyG[$key] = $value[1];
                        $totalQty += $value[1];
                    }
                }
            }

            $data['value'][] = $sizeQtyG;
            $data['summery'][] = $summery;
        }
        
        $totalValue = array_filter($data['value']);
        $totalSummer = array_filter($data['summery']);
        if(count($totalValue) == 0){
            $dataFormat['message'] = 'Size not found!';
            return $dataFormat;
        }

        $dataFormat['input'] = $request->all();
        // order wise bom & costing info
        $otherInfo = $this->getOrderWiseBomNConstingInfo($request->order_id);
        $resultData['type'] = 'success';

        for ($i=0; $i < count($totalSummer); $i++) { 
            $dataFormat['summery'] = $totalSummer[$i];
            $dataFormat['value'] = $totalValue[$i];
            $result = $this->poAutoInsert($dataFormat, $otherInfo);
            
            if($result['type'] == 'error'){
                $resultData['type'] = 'error';
                $resultData['message'][] = $result['message'];
            }
        }
        return $resultData;
    }

    public function getHnmExFactory($request)
    {
        $data = [];
        if($request->file('purchase_order_file')){
            $parser = new \Smalot\PdfParser\Parser();
            $pdf = $parser->parseFile($request->file('purchase_order_file'));
            $pages = $pdf->getPages();
            foreach ($pages as $page) {
                $v = $page->getText();
                if(strpos($v, '% Total Qty') !== false){
                    $deliveryExport = explode('% Total Qty', $v);

                    $timeDelivery = substr($deliveryExport[1], 0, strpos($deliveryExport[1], "Total:"));
                    
                    preg_match_all("/\d+(.*),[ ]\d{4}/",$timeDelivery,$plannedDates);
                    $exFactDates = $plannedDates[0];
                    $totalExFact = count($exFactDates);
                    // country code
                    
                    for ($i=0; $i < $totalExFact; $i++) {
                        $value = $exFactDates[$i]; 
                        $exDate = date('Y-m-d', strtotime($value));
                        $dateExport = explode($value, $timeDelivery);
                        $length = $i+1;
                        if($length < $totalExFact){
                            $endPosition = strpos($dateExport[1], $exFactDates[$i+1]);
                        }else{
                            $endPosition = -1;
                        }
                        $countryCode = substr($dateExport[1], 0, $endPosition);
                        $countryCodeEx = explode(',', $countryCode);
                        $nwExplode = preg_replace('/([\t\n\r\0\x0B\xc2\xa0])/', '', $countryCodeEx);
                        
                        $nwExplode = preg_replace('/\s+/', '', $nwExplode);
                        
                        $dateWiseCode = [];
                        foreach ($nwExplode as $value) {
                            $value = explode('(', $value);
                            $value = explode('/', $value[0]);
                            if(count($value) > 1){
                                $value = $value[1];
                            }else{
                                $value = $value[0];
                            }
                            $dateWiseCode['code'] = $value;
                            $dateWiseCode['ex-factory'] = $exDate;
                            $data[] = $dateWiseCode;
                        }
                    }
                }
            } 
        }
        return collect($data)->pluck('ex-factory', 'code'); 
        
    }

    public function replaceVal($countValue, $inc, $num)
    {
        if($countValue == $inc){
            return $num;
        }else{
            $inc = $inc + 4;
            $num = $num + 1;
            return $this->replaceVal($countValue, $inc, $num);
        }
    }

    public function poAutoInsert($params, $otherInfo)
    {
        
        $result['type'] = 'error';
        DB::beginTransaction();
        try {
            // PO create
            $getPo = PurchaseOrder::getPOCheckUniqueWiseExists($params['summery']);
            if($getPo == true){
                $result['message'] = "PO Already Exists - ".$params['summery']['country_address'];
                return $result;
            }

            $orderId = $params['summery']['order_id'];
            // Order BOM other costing
            // $orderOtherCosting = OrderBomOtherCosting::getOrderIdWiseOrderOtherCosting($orderId);
            $orderOtherCosting = $otherInfo['orderOtherCosting'];
            
            // PO create
            $params['summery']['mr_order_entry_order_id'] = $orderId;
            $params['summery']['country_fob'] = $orderOtherCosting->agent_fob;
            $params['summery']['po_qty'] = 0;
            $poId = PurchaseOrder::create($params['summery'])->po_id;
            
            // mr_po_size_qty create & check
            $getSize = collect(size_by_id())->pluck('id', 'mr_product_pallete_name');
            
            $sizeData = [];
            $totalPoQty = 0;
            $sizeIssue = [];
            foreach ($params['value'] as $key => $value) {
                
                $sizeId = $getSize[$key]??'';
                $value = (float) str_replace(',', '', $value);
                if($sizeId != '' && $value > 0){
                    $sizeData[] = [
                        'po_id' => $poId,
                        'mr_product_size_id' => $sizeId,
                        'qty' => $value
                    ];
                    
                    $totalPoQty += $value;
                }else{
                    $sizeIssue[] = $key.'-'.$value.' Not Store, because this '.$key.' not found in ERP library!';
                }
            }
            
            if(count($sizeData) > 0){
                $chunk = collect($sizeData)->chunk(15);
                foreach ($chunk as $key => $n) {        
                    DB::table('mr_po_size_qty')->insertOrIgnore(collect($n)->toArray());
                }
            }

            // po update
            PurchaseOrder::where('po_id', $poId)->update(['po_qty'=>$totalPoQty]);

            // Order BOM & Costing info
            // $getOrderBOMCosting = OrderBOM::getOrderWiseItem($orderId, 'all')->toArray();
            $getOrderBOMCosting = $otherInfo['getOrderBOMCosting'];

            // PO BOM create
            $poBOMCosting = collect($getOrderBOMCosting)->map(function($q) use ($poId) {
                $data = collect($q)->toArray();
                $data['ord_bom_id'] = $data['id'];
                $data['gmt_qty'] = $data['garments_qty'];
                $data['po_id'] = $poId;
                $data['created_by'] = auth()->user()->id;
                unset($data['id'], $data['stl_bom_id']);
                return $data;
            });
            PoBOM::insert($poBOMCosting->toArray());

            // Order Special operation
            // $getOrderSP = OrderOperationNCost::getOrderIdWiseOperation($orderId, 2)->toArray();
            $getOrderSP = $otherInfo['getOrderSP'];
            // PO Special operation create
            $colorId = $params['summery']['clr_id'];
            $poSP = collect($getOrderSP)->map(function($q) use ($colorId, $poId){
                $data = collect($q)->toArray();
                $data['po_id'] = $poId;
                $data['clr_id'] = $colorId;
                $data['created_by'] = auth()->user()->id;
                unset($data['order_op_id']);
                return $data;
            });
            MrPoOperationNCost::insert($poSP->toArray());

            // PO BOM other costing
            $poOtherCosting = collect($orderOtherCosting)->toArray();
            $poOtherCosting['po_id'] = $poId;
            $poOtherCosting['clr_id'] = $colorId;
            unset($poOtherCosting['id']);

            MrPoBomOtherCosting::insert($poOtherCosting);
            // total PO qty
            // $data['poqty'] = PurchaseOrder::getPoOrderSumQtyOrderIdWise($orderId);

            DB::commit();

            $result['type'] = 'success';
            $result['stage'] = 1;
            $result['size_issue'] = $sizeIssue;
            $result['message'] = 'Successfully Upload PO File';
            return $result;
        } catch (\Exception $e) {
            DB::rollback();
            $result['message'] = $e->getMessage();
            return $result;
        }
    }

    public function getOrderWiseBomNConstingInfo($orderId)
    {
        $data = [];
        $data['orderOtherCosting'] = OrderBomOtherCosting::getOrderIdWiseOrderOtherCosting($orderId);
        $data['getOrderBOMCosting'] = OrderBOM::getOrderWiseItem($orderId, 'all')->toArray();
        $data['getOrderSP'] = OrderOperationNCost::getOrderIdWiseOperation($orderId, 2)->toArray();
        return $data;
    }

    public function insertCountry($name, $code)
    {
        $country = Country::updateOrCreate(['cnt_name' => $name], ['cnt_code' => $code]);
        if (Cache::has('country_by_id')){
            Cache::forget('country_by_id');
        }
        return $country->cnt_id;
    }

    public function insertColor($name)
    {

        $id = MaterialColor::create(['clr_name'=>$name])->clr_id;
        if (Cache::has('material_color_by_id')){
            Cache::forget('material_color_by_id');
        }
        return $id;
    }


}
