<?php

namespace App\Http\Controllers\Commercial\Export\Packing;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB, Validator;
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
            $data['getPacking'] = DB::table('mbm_production.pr_po_packing_list')
                ->where('po_id', $request->po_id)
                ->get();
            $data['po'] = DB::table('mr_purchase_order as p')
                ->select('p.*', 'o.mr_buyer_b_id')
                ->leftJoin('mr_order_entry as o', 'o.order_id', 'p.mr_order_entry_order_id')
                ->where('p.po_id', $request->po_id)
                ->first();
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
                    return $this->ovsPakcingFormat($pages, $request);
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

    public function ovsPakcingFormat($pages, $request)
    {
        $sizeBreakdown = $this->ovsSizeBreakdown($pages);
        dd($sizeBreakdown);
        if ($sizeBreakdown['type'] == 'error') {
            return $sizeBreakdown;
        }
        $input = $request->all();
        // $fname = $summery['value']['po_no'] . '-size-color-breakdown.' . pathinfo($request->file("size_color_file")->getClientOriginalName(), PATHINFO_EXTENSION);
        // $input['files']['size color breakdown'] = $this->fileSore($request->file('size_color_file'), $fname);
        // $dataFormat['summery'] = $summery['value'];
        // $dataFormat['value'] = $sizeBreakdown['value'];
        // $dataFormat['input'] = $input;
        // // dd($dataFormat);
        // // order wise bom & costing info
        // $otherInfo = $this->getOrderWiseBomNConstingInfo($input['order_id']);
        // return $this->po->poAutoInsert($dataFormat, $otherInfo);
    }

    public function ovsSizeBreakdown($pages)
    {
        $dataFormat['type'] = 'error';
        try {
            $flag = 0;
            $dataResult = [];
            $description = '';
            $headline = '';
            $poId = '';
            if(isset($pages[0])){
                $firstPage = $pages[0]->getText();
                // description
                if (strpos($firstPage, 'Goods Description') !== false) {
                    $getDesExplode = explode('Goods Description', $firstPage);
                    if(isset($getDesExplode[1])){
                        $desIndeExp = array_diff(explode(PHP_EOL, $getDesExplode[1]), array(' '));
                        $description = $desIndeExp[0]??'';
                    }
                }
                // info
                if (strpos($firstPage, 'Heading:') !== false) {
                    $getHeadExp = explode('Heading:', $firstPage);
                    if(isset($getHeadExp[1])){
                        $headInfo = substr($getHeadExp[1], 0, strpos($getHeadExp[1], "Ordine:"));
                        $headline = trim(array_diff(explode(PHP_EOL, $headInfo), array(' '))[0])??'';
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
                $lotDetails = preg_split("/\Company's Style:/", $pageData);
                foreach ($lotDetails as $key => $lot) {
                    if (strpos($lot, "Ordine:") !== false) {
                        $companyExp = explode(' ', trim($lot), 2)[0]??'';
                        $sizeAreaEx = explode('Lot'.PHP_EOL.'Nr'.PHP_EOL, $lot);
                        if(isset($sizeAreaEx[1])){
                            if (strpos($sizeAreaEx[1], "Pcs for Kit") !== false) {
                                $sizeAreaPos = substr($sizeAreaEx[1], 0, strpos($sizeAreaEx[1], "Pcs for Kit"));
                                $sizeExlo = array_filter(array_diff(explode(PHP_EOL, $sizeAreaPos), array(' ')));
                                array_shift($sizeExlo);
                                $pcsKit = trim(end($sizeExlo));
                                array_pop($sizeExlo);
                                $lotSummary = $this->getLotSummary($lot);
                            }else{
                                $sizeAreaPos = substr($sizeAreaEx[1], 0, strpos($sizeAreaEx[1], "Signature & Date"));
                                $sizeExlo = array_filter(array_diff(explode(PHP_EOL, $sizeAreaPos), array(' ')));
                                array_shift($sizeExlo);
                            }
                            $sizeValue = $this->sizeQtyValue($sizeExlo);
                            $sizeValue['pcs_kit'] = $pcsKit??'';
                            $dataResult[] = $sizeValue;
                        }
                    }else if (strpos($lot, 'LOT No.:') !== false) {
                        $sizeAreaEx = explode("Heading:", $lot);
                        $lotSummary = $this->getLotSummary($lot);
                        if(isset($sizeAreaEx[1]) && strpos($sizeAreaEx[1], "Pcs for Kit") !== false){
                            $sizeAreaPos = substr($sizeAreaEx[1], 0, strpos($sizeAreaEx[1], "Pcs for Kit"));
                            $sizeExlo = array_filter(array_diff(explode(PHP_EOL, $sizeAreaPos), array(' ')));
                            $pcsKit = trim(end($sizeExlo));
                            array_shift($sizeExlo);
                            array_pop($sizeExlo);
                            $sizeValue = $this->sizeQtyValue($sizeExlo);
                            $lastKey = array_key_last($dataResult);
                            $dataResult[$lastKey]['value'] = array_merge(end($dataResult)['value'], $sizeValue['value']);
                            $dataResult[$lastKey]['pcs_kit'] = $pcsKit;
                        }
                    }
                }
            }
            $dataResult['headline'] = $headline;
            $dataResult['description'] = $description;
            $dataResult['po_no'] = $poId;
            dd($dataResult);
            dd($pages[1]->getText(), $firstPage);
            $dataFormat['type'] = 'success';
            $dataFormat['value'] = $result;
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
                    }else{
                        $size_key = substr($sizeReplace, -1);
                    }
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

    public function getLotSummary($lot)
    {
        if (strpos($lot, 'LOT Total:') !== false) {
            $getLotExplode = explode("LOT Total:", $lot);
            $getLotArea = substr($getLotExplode[1], 0, strpos($getLotExplode[1], "Ctns".PHP_EOL));
            $getLotExlo = array_filter(array_diff(explode(PHP_EOL, $getLotArea), array(' ')));
            if(count($getLotExlo) == 4){
                $lotSumm = [];
                foreach ($getLotExlo as $key => $q) {
                    $strE = array_values(array_filter(explode(' ', $q)));
                    $strValues = array_values(array_filter(preg_replace('/[^0-9.,]+/', '', $strE)));
                    foreach ($strValues as $key => $value) {
                        $strExplode = explode(',', $value);
                        $strLot = str_replace('.', '', $strExplode[0]);
                        // dd($value, $strExplode, $strLot);
                        if(count($strExplode) > 0){
                            $strLot = $strLot.'.'.$strExplode[0]??0;
                        }
                        dd($strLot);
                        $lotSumm[] = $strLot;
                    }

                }
                
                dd($lotSumm);
                $summary = [
                    'gross_weight' => $getLotExlo[0],
                    'net_weight' => $getLotExlo[1],
                    'total_pcs' => $getLotExlo[2],
                    'total_ctns' => $getLotExlo[3],
                ];
            }
            dd($getLotExlo);
        }
    }
}
