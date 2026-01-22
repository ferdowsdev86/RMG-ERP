<?php

namespace App\Services\Merch;

use App\User;
use DateTime;
use Validator, DB;
use Spatie\PdfToText\Pdf;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Imports\Merch\PoFileImport;
use App\Models\Merch\PurchaseOrder;
use Maatwebsite\Excel\Facades\Excel;
use Rap2hpoutre\FastExcel\FastExcel;
use App\Repository\Merch\PoRepository;
use App\Packages\QueryExtra\QueryExtra;
use App\Models\Merch\OrderOperationNCost;
use App\Imports\Merch\SampleOrderPoImport;
use App\Models\Merch\OrderBomOtherCosting;
use App\Models\Merch\OrderBomCostingBooking;
use App\Notifications\Merch\NotifyWithEmail;
use Symfony\Component\Process\Process;
use Symfony\Component\Process\Exception\ProcessFailedException;

class PoService
{
    protected $po;

    public function __construct(PoRepository $po)
    {
        ini_set('zlib.output_compression', 1);
        $this->po = $po;
    }

    public function pdfProcessNUpload($request)
    {
        $result['type'] = 'error';
        // dd($request->all());
        if (isset($request->multi_file)) {
            $validator = Validator::make($request->all(), [
                'size_color_file' => 'required|mimes:xlsx,pdf',
                'purchase_order_file' => 'required|mimes:xlsx,pdf',
            ]);
        } elseif($request->b_id == '68'){
            if (count($request->size_color_file) == 0) {
                $result['message'] = "File Not Found!";
                return $result;
            }
        } else {
            $validator = Validator::make($request->all(), [
                'size_color_file' => 'required|mimes:xlsx,pdf',
            ]);
        }

        if (isset($validator) && $validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $result['message'] = $message;
            }
            return $result;
        }

        try {
            $input = $request->all();
            if($request->b_id == '68'){
                $data['type'] = 'error';
                for ($i=0; $i < count($request->size_color_file); $i++) { 
                    $size_file = $request->size_color_file[$i];
                    $extension = $size_file->getClientOriginalExtension();
                    if (!in_array($extension, ['pdf', 'PDF'])) {
                        $result['message'] = "File format extension issue";
                        return $result;
                    }
                    // 
                    $parser = new \Smalot\PdfParser\Parser();
                    $pdf = $parser->parseFile($size_file);
                    $pages = $pdf->getPages();
                    $checkMultiPo = [];
                    $poData = [];
                    if (strpos($pages[0]->getText(), 'Purchase Order #') !== false) {
                        $multiPo = [];
                        foreach ($pages as $key => $value) {
                            $getPoExplode = explode('Purchase Order # ', $value->getText());
                            $poNo = substr($getPoExplode[1], 0, strpos($getPoExplode[1], "Brand"));
                            $poNo = preg_replace('/([\r\n\t])/', '', $poNo);
                            $poData[] = [
                                'key' => $key,
                                'po' => $poNo
                            ];
                            $multiPo[] = $poNo;
                        }
                        if(count($multiPo) > 0){
                            $checkMultiPo = array_unique($multiPo)??[];
                        }
                    }
                    if(count($checkMultiPo) < 2){
                        $data = $this->levisSizeBreakDownFormat($pages, $request, 'single', $size_file);
                        if($data['type'] == 'error'){
                            return $data;
                        }
                    }else{
                        $groupPo = collect($poData)->groupBy('po', true);
                        $fname = implode('-',$checkMultiPo) . '-size-color-breakdown.' . pathinfo($size_file->getClientOriginalName(), PATHINFO_EXTENSION);
                        $fileLocationPath = $this->fileSore($size_file, $fname);
                        foreach ($groupPo as $key => $value) {
                            $pagesData = [];
                            foreach ($value as $key1 => $ind) {
                                if(isset($ind['key'])){
                                    $pagesData[] = $pages[$ind['key']];
                                }
                            }
                            if(count($pagesData) > 0){
                                $pagesData = array_values($pagesData);
                                $data = $this->levisSizeBreakDownFormat($pagesData, $request, 'combine', $fileLocationPath);
                                if($data['type'] == 'error'){
                                    return $data;
                                }
                            }
                        }
                    }
                }
                if($data['type'] == 'error'){
                    $data['message'] = 'Something wrong, please try again!';
                }
                
                return $data;
            }else{
                if ($request->file('size_color_file')) {
                    $extension = $request->size_color_file->getClientOriginalExtension();
                    if (in_array($extension, ['pdf', 'PDF'])) {
                        if(in_array($input['b_id'], [68, 47, 157, 134])){
                            $parser = new \Smalot\PdfParser\Parser();
                            $pdf = $parser->parseFile($request->file('size_color_file'));
                            $pages = $pdf->getPages();
                        }
                        
                        if ($input['b_id'] == 68) {
                            // purchase order file
                            return $this->levisSizeBreakDownFormat($pages, $request, 'single');
                        } else if ($input['b_id'] == 47) {
                            return $this->hnmSizeBreakDownFormat($pages, $request);
                        } else if ($input['b_id'] == 157) {
                            return $this->itxSizeBreakDownFormat($pages, $request);
                        } else if ($input['b_id'] == 134) {
                            if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
                                $path = 'c:/Program Files/Git/mingw64/bin/pdftotext';
                            }else{
                                $path = '/usr/bin/pdftotext';
                            }
                            $texts = (new Pdf($path))
                                ->setPdf($request->file('size_color_file'))
                                ->text();
                            return $this->idkSizeBreakDownFormat($texts, $request);
                            // return $this->idkSizeBreakDownFormat($pages, $request);
                        } 
                        /*else if ($input['b_id'] == 197) {
                            return $this->centricSizeBreakDownFormat($request);
                        }*/ 
                        else if (in_array($input['b_id'], [51, 197])) {
                            // if(url()->to('/') == 'http://localhost:8000' || url()->to('/') == 'http://127.0.0.1:8000'){
                            //     $path = 'c:/Program Files/Git/mingw64/bin/pdftotext';
                            // }else{
                            //     $path = '/usr/bin/pdftotext';
                            // }
                            if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
                                $path = 'c:/Program Files/Git/mingw64/bin/pdftotext';
                            }else{
                                $path = '/usr/bin/pdftotext';
                            }
                            $texts = (new Pdf($path))
                                ->setPdf($request->file('size_color_file'))
                                ->text();
                            if($input['b_id'] == 51) {
                                return $this->ovsSizeBreakDownFormat($texts, $request);
                            } elseif($input['b_id'] == 197) {
                                return $this->centricSizeBreakDownFormat($texts, $request);
                            } elseif($input['b_id'] == 203) {
                                return $this->iacSizeBreakDownFormat($texts, $request);
                            }
                        }
                        else if (in_array($input['b_id'], [203])) {
                            if($input['b_id'] == 203) {
                                return $this->iacSizeBreakDownFormat($request);
                            }
                        }
                        else {
                            $result['message'] = 'This layout is under construction, please PO Save Manual!';
                        }
                    } else if (in_array($extension, ['xlsx', 'xls', 'XLSX', 'XLS', 'csv', 'CSV'])) {
                        if(in_array($extension, ['xlsx', 'xls', 'XLSX', 'XLS', 'csv', 'CSV'])){
                            $importSheets = Excel::toArray(new PoFileImport, request()->file('size_color_file'));
                        }else{
                            $importCsv = file_get_contents(request()->file('size_color_file'));
                            $csvReplace = str_replace(',', '¿', $importCsv);
                            $sheelEOL = explode(PHP_EOL, $csvReplace);
                            $importSheets = mb_convert_encoding($sheelEOL, 'UTF-8', 'UTF-8');
                        }

                        if ($input['b_id'] == 44) {
                            // purchase order file
                            return $this->jcpSizeBreakDownFormat($importSheets, $request);
                        } else if ($input['b_id'] == 49) {
                            // purchase order file
                            return $this->gstarSizeBreakDownFormat($importSheets, $request);
                        } else if ($input['b_id'] == 159) {
                            // purchase order file
                            return $this->benettonSizeBreakDownFormat($importSheets, $request);
                        }

                    } else {
                        $result['message'] = 'This extension format is under construction, please PO Save Manual!';
                    }
                }else{
                    $result['message'] = 'File Not found, Please choose file and process again';
                }
            }
            
            return $result;

        } catch (\Exception $e) {
            $result['message'] = $e->getMessage();
            return $result;
        }
    }
    function clean_ascii_characters($string) {
        $string = str_replace(array('-', '–'), '-', $string);
        $string = preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $string);  
        return $string;
    }

    public function poFileReProcess($request)
    {
        $data['type'] = 'error';
        try {
            $po_id = $request->po_id;
            $buyer_id = $request->buyer_id;
            $poFile = $this->po->getPoFilePoId($po_id);
            // check file exist or not
            if(file_exists(public_path($poFile))){
                $parser = new \Smalot\PdfParser\Parser();
                $pdf = $parser->parseFile(public_path($poFile));
                $pages = $pdf->getPages();
                if ($buyer_id == 68) {
                    $flag = 0;
                    foreach ($pages as $key => $page) {
                        if(strpos($page->getText(), 'PPK PO ') !== false){
                            $flag = 1;
                        }
                    }
                    if($flag == 0){
                        // purchase order file
                        $summery = $this->levisSummery($pages);
                        if($summery['type'] == 'success'){
                            $sellingFob = $summery['value']['selling_fob'];
                            $purchase = PurchaseOrder::findOrFail($po_id);
                            if($purchase->selling_fob != $sellingFob){
                                $data['type'] = 'success';
                                $purchase->update(['selling_fob' => $sellingFob]);
                                $data['message'] = 'Price Update Successfully!';
                                return $data;
                            }else{
                                $msg = 'Price already correct!';
                            }
                        }else{
                            $msg = $summery['message'];
                        }
                    }else{
                        $msg = 'PPK format can not be process!';
                    }
                }else{
                    $msg = 'This buyer process not completed !';
                }
            }else{
                $msg = 'PO File not exists!';
            }
            $data['type'] = 'warning';
            $data['message'] = $msg;
            return $data;
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return $data;
        }
    }

    /**
     * @return Levi's
     */

    public function levisSizeBreakDownFormat($pages, $request, $category, $resquestFile=null, $resquestType=null)
    {
        // Summery for master table
        $summery = $this->levisSummery($pages);
        // dd($summery);
        $orderAffiliate = DB::table('mr_order_entry')->where('order_id', $request->order_id)->pluck('lsa_status')->first()??null;
        if($orderAffiliate == null){
            $orderAffiliate = 'NON LSA';
        }
        $lsaFlag = 0;
        $poStart = substr($summery['value']['po_no'], 0, 2);
        if(strtolower($orderAffiliate) == 'lsa'){
            if(in_array($poStart, [10, 45])){
                $lsaFlag = 1;
            }
        }else{
            if(!in_array($poStart, [10, 45])){
                $lsaFlag = 1;
            }
        }
        // if($lsaFlag == 1){
        //     return [
        //         'type' => 'error',
        //         'message' => 'PO No - '.$summery['value']['po_no'].', Affiliate-'.$orderAffiliate.', Upload PO vs order Mismatch!',
        //     ];
        // }
        $getSeason = $request->season_code;
        if(!auth()->user()->hasRole('Super Admin')){
            if(strlen($getSeason) == 4){
                $seasonCode = substr($getSeason, 0, 2);
                $poSeCode = $seasonCode == 'H1'?1:3;
                $seasonYear = substr($getSeason, -2);
                $poSeaon = $seasonYear.$poSeCode;
                if($poSeaon != $summery['value']['season_code']){
                    return [
                        'type' => 'error',
                        'message' => $poSeaon.' - '.$summery['value']['season_code'].' Mismatch of PO season and style season!',
                    ];
                }
                
            }else{
                return [
                    'type' => 'error',
                    'message' => 'System could not get PO season!',
                ];
            }
        }
        if ($summery['type'] == 'error') {
            return $summery;
        }
        $summery['value']['order_id'] = $request->order_id;
        
        // New PO format
        $pageNewLineRep = preg_replace('/([\n])/', ' ', $pages[0]->getText());
        if (strpos($pages[0]->getText(), 'Purchase Order #') !== false || strpos($pageNewLineRep, 'Purchase Order #') !== false) {
            // size breakdown for details table
            if (!isset($summery['value']['item_description'])) {
                $summery['value']['item_description'] = '';
            }
            $sizeBreakdown = $this->levNewSizeBreakdown($pages, $summery['value']['item_description']);
            if ($sizeBreakdown['type'] == 'error') {
                return $sizeBreakdown;
            }

            $summery['value'] = array_merge($summery['value'], $sizeBreakdown['summery']);
            if($summery['value']['po_type'] == 'ppk'){
                $sizeBreakdown['carton_qty'] = $summery['value']['carton_qty']??0;
                $summery['value']['selling_fob'] = $summery['value']['carton_qty'] > 0?$summery['value']['selling_fob']/$summery['value']['carton_qty']:$summery['value']['selling_fob'];
            }
        } else if (strpos($pages[0]->getText(), 'Empresa') !== false && strpos($pages[0]->getText(), 'Cópia de') !== false) {
            // size breakdown for details table
            $sizeBreakdown = $this->levEmpresaSizeBreakdown($pages);
            if ($sizeBreakdown['type'] == 'error') {
                return $sizeBreakdown;
            }
            $summery['value'] = array_merge($summery['value'], $sizeBreakdown['summery']);
            if(!isset($summery['value']['inco_term'])){
                $summery['value']['inco_term'] = 'FOB';
            }
        } else if (strpos($pages[0]->getText(), 'PPK PO ') !== false) {
            // size breakdown for details table
            $ppkPoFlag = 1;
            $sizeBreakdown = $this->levPPKsizeBreakdown($pages, $summery['value']);
            if ($sizeBreakdown['type'] == 'error') {
                if($sizeBreakdown['message'] == 'Size not found!'){
                    $sizeBreakdown = $this->levOldSizeBreakdown($pages);
                    if ($sizeBreakdown['type'] == 'error') {
                        return $sizeBreakdown;
                    }
                    $ppkPoFlag = 0;
                }else{
                    return $sizeBreakdown;
                }
            }
            if($ppkPoFlag == 1){
                if($sizeBreakdown['color'] != ''){
                    $getClr = collect(material_color_by_id())->where('status', 1)->pluck('clr_id', 'clr_name');
                    $colorCode = $sizeBreakdown['color'];
                    $colorCodeExpl = explode('-', $colorCode);
                    if(isset($colorCodeExpl[1])){
                        $colorId = $getClr[$colorCode] ?? '';
                        if ($colorId == '') {
                            $colorId = $this->po->insertColor($colorCode);
                        }
                        $summery['value']['clr_id'] = $colorId;
                        $summery['value']['color_code'] = $colorCodeExpl[1];
                    }
                }  

                $sizeBreakdown['carton_qty'] = $sizeBreakdown['carton_qty']??0;
                $summery['value']['selling_fob'] = $sizeBreakdown['carton_qty'] > 0?$summery['value']['selling_fob']/$sizeBreakdown['carton_qty']:$summery['value']['selling_fob'];
                $summery['value']['carton_qty'] = $sizeBreakdown['carton_qty'];
            }
            
        } else {
            // size breakdown for details table
            $sizeBreakdown = $this->levOldSizeBreakdown($pages);
            if ($sizeBreakdown['type'] == 'error') {
                return $sizeBreakdown;
            }
        }
        $input = $request->all();
        if($resquestType == null){
            if(isset($resquestFile) && $category == 'combine'){
                $input['files']['size color breakdown'] = $resquestFile;
            }else{
                $resquestFile = $resquestFile != null?$resquestFile:$request->file("size_color_file");
                $fname = $summery['value']['po_no'].'-'. uniqid() . '-size-color-breakdown.' . pathinfo($resquestFile->getClientOriginalName(), PATHINFO_EXTENSION);
                $input['files']['size color breakdown'] = $this->fileSore($resquestFile, $fname);
            }
        }
        $allStartWith1 = true;
        foreach (array_keys($sizeBreakdown['value']) as $key) {
            if (!str_starts_with($key, '1')) {
                $allStartWith1 = false;
                break;
            }
        }
        if (!$allStartWith1) {
            $newSizes = [];
            foreach ($sizeBreakdown['value'] as $key => $value) {
                if (is_string($key) && str_starts_with($key, '1')) {
                    $key = substr($key, 1);
                }
                $newSizes[$key] = $value;
            }
            $sizeBreakdown['value'] = $newSizes;
        }
        // dd($sizeBreakdown);
        $dataFormat['summery'] = $summery['value'];
        $dataFormat['value'] = $sizeBreakdown['value'];
        $dataFormat['input'] = $input;
        // dd($dataFormat);

        // order wise bom & costing info
        if($resquestType != null){
            return [
                'type' => 'success',
                'value' => $sizeBreakdown['value'],
                'summary' => $dataFormat['summery'],
            ];
        }else{
            $otherInfo = $this->getOrderWiseBomNConstingInfo($input['order_id']);
            return $this->po->poAutoInsert($dataFormat, $otherInfo);
        }
        
    }

    public function levisSummery($pages)
    {
        $page = $pages[0];
        $dataFormat['type'] = 'error';
        try {
            $summery = [];
            $summery['vendor_code'] = '';
            $summery['season_code'] = '';
            $summery['inco_term'] = '';
            $summery['ship_mode'] = '';
            $summery['seller'] = '';
            $summery['po_type'] = 'regular';
            $summery['item_description'] = '';
            $getColor = collect(material_color_by_id())->where('status', 1)->pluck('clr_id', 'clr_name');
            $summery['selling_fob'] = 0;
            // basic info
            $pageNewLineRep = preg_replace('/([\n])/', ' ', $page->getText());
            if (strpos($page->getText(), 'Purchase Order #') !== false || strpos($pageNewLineRep, 'Purchase Order #') !== false) {
                if (strpos($page->getText(), 'EA') === false && strpos($page->getText(), 'PC') === false) {
                    $page = $pages[1];
                }
                $remNewLine = preg_replace('/([\r\n\t])/', '', $pages[0]->getText());
                $pcFlag = 0;
                if(strpos($remNewLine, 'Schedule Line# Quantity') !== false){
                    $pcFlag = 1;
                }

                $getPoExplode = array_values(array_filter(explode('Purchase Order', $page->getText())));
                $poNo = substr($getPoExplode[1], 0, strpos($getPoExplode[1], "Brand"));
                $summery['po_no'] = trim(preg_replace('/([\r\n\t#])/', '', $poNo));
                // get style no, color code, ex-factory date, country code
                $getRegularEx = explode('Value VAS Line Item Text', $page->getText());
                if(!isset($getRegularEx[1])){
                    $getRegularEx = explode('Price Item Total Value', $page->getText());
                }
                if($pcFlag == 1){
                    $getRegularEx = explode('Price Line Value Trans', $page->getText());
                    $incoForPcEx = explode('Inco Terms', preg_replace('/([\r\n\t])/', '', $getRegularEx[0]));
                    if(isset($incoForPcEx[1])){
                        $summery['inco_term'] = trim($incoForPcEx[1]);
                    }
                }
                $getRegularInfo = $getRegularEx[1];
                // dd($getRegularInfo, $page->getText());
                if(strpos($getRegularInfo, 'Item# Variant Material') !== false){
                    $getRegularInfo = substr($getRegularInfo, 0, strpos($getRegularInfo, "Item# Variant Material"));
                }else{
                    $getRegularInfo = substr($getRegularInfo, 0, strpos($getRegularInfo, "Line# Material"));
                }
                // $getRegularInfo = substr($getRegularInfo, 0, strpos($getRegularInfo, "Item# Variant Material"));
                // dd($getRegularInfo);
                // po price
                $remNewLine = preg_replace('/([\r\n\t])/', '', $page->getText());
                // if(strpos($remNewLine, 'EA(Carton)') !== false){
                if(strpos($remNewLine, 'EA(Carton)') !== false){
                    $headExlopdePrice = explode('EA(Carton)', $remNewLine);
                }elseif(strpos($remNewLine, 'PC') !== false){
                    $headExlopdePrice = explode('PC', $remNewLine);
                }else{
                    $headExlopdePrice = array_filter(explode('EA', $getRegularInfo));
                    if(count($headExlopdePrice) == 0){
                        $headExlopdePrice = explode('EA', $page->getText());
                    }
                    if(count($headExlopdePrice) > 2){
                        $regularPrice = array_filter(explode('EA ', $getRegularInfo));
                        if(count($regularPrice) > 0){
                            $headExlopdePrice = $regularPrice;
                        }
                    }
                }
                
                if(count($headExlopdePrice) > 0){
                    $priceHeadIndex = array_filter(explode(' ', end($headExlopdePrice)));
                    $priceSection = array_values($priceHeadIndex);
                    $summery['selling_fob'] = (float)$priceSection[0]??0;
                }else{
                    $removeExP = preg_replace('/([\r\n\t])/', ' ', $getRegularInfo);
                    $removeVas = str_replace(' As per BOM ', ' ', $removeExP);
                    $removeVas = str_replace(' RFID VRG ', ' ', $removeVas);
                    $headExpl = array_filter(explode(' ', $removeVas));
                    array_pop($headExpl);
                    $summery['selling_fob'] = (float)end($headExpl);
                }
                // get seller info
                $seller = '';
                $sellerInfoEx = explode('Seller', $page->getText());
                if(isset($sellerInfoEx[1])){
                    $sellerNoInfoSplit = array_values(array_filter(preg_split('/\r\n|\t\n|\r|\n|\t/', $sellerInfoEx[1])))[0]??'';
                    if($sellerNoInfoSplit != ''){
                        $sellerCode = trim($sellerNoInfoSplit);
                        if(strpos($sellerCode, '3249') !== false) {
                            $seller = 'MBM';
                        }else if(strpos($sellerCode, '5373') !== false) {
                            $seller = 'CUTTING';
                        }else if(strpos($sellerCode, '270088') !== false) {
                            $seller = 'APPAREL';
                        }
                    }
                }
                $summery['seller'] = $seller;
                // additional info vendor, season code
                if(strpos($page->getText(), 'PO Value') !== false){
                    $additionInfoEx = explode('Season', $page->getText());
                    
                    $additionIndex = preg_split('/\r\n|\r|\n/', $additionInfoEx[0]);
                    array_pop($additionIndex);
                    array_pop($additionIndex);
                    $seasonEx = explode(" ", end($additionIndex));
                    $summery['season_code'] = end($seasonEx);
                    if(!is_numeric($summery['season_code']) || $summery['season_code'] == ''){
                        $getSeason = preg_split('/\n/', $additionInfoEx[1])[0]??'';
                        if(is_numeric($getSeason)){
                            $summery['season_code'] = trim($getSeason);
                        }
                    }
                    array_pop($additionIndex);
                    $summery['vendor_code'] = substr(end($additionIndex), -4);
                    if(!is_numeric($summery['vendor_code'])){
                        $summery['vendor_code'] = '';
                    }
                }
                
            } else if (strpos($page->getText(), 'Empresa') !== false && strpos($page->getText(), 'Cópia de') !== false) {
                $getPoExplode = explode('approval in advance.', $page->getText());

                $poNo = substr($getPoExplode[1], 0, strpos($getPoExplode[1], "LEVIS"));
                $summery['po_no'] = preg_replace('/([\r\n\t\s])/', '', $poNo);
                $summery['po_no'] = '3280'.$summery['po_no'];
                // additional info vendor, season code
                $additionExp = explode('LEVIS', $getPoExplode[1]);
                $additionIndex = array_values(array_filter(preg_split('/\r\n|\r|\n/', $additionExp[1])));
                if(count($additionIndex) > 7){
                    $vendorEx = array_filter(preg_split('/\t/', $additionIndex[0]));
                    $summery['vendor_code'] = end($vendorEx);
                    $summery['season_code'] = $additionIndex[1];
                    $summery['inco_term'] = $additionIndex[6];
                }
                // seller info
                $seller = '';
                $sellerInfoEx = explode('US$', $page->getText());
                if(isset($sellerInfoEx[1])){
                    $sellerNoInfoSplit = array_values(array_filter(preg_split('/\r\n|\t\n|\r|\n|\t/', $sellerInfoEx[1])))[0]??'';
                    if($sellerNoInfoSplit != ''){
                        $sellerCode = trim($sellerNoInfoSplit);
                        if(strpos($sellerCode, 'MBM') !== false) {
                            $seller = 'MBM';
                        }else if(strpos($sellerCode, 'CUTTING') !== false) {
                            $seller = 'CUTTING';
                        }else if(strpos($sellerCode, 'APPAREL') !== false) {
                            $seller = 'APPAREL';
                        }
                    }
                }
                $summery['seller'] = $seller;
                // get address, country code
                $getRegularEx = explode('LEVI STRAUSS DO ', $page->getText());
                $getRegularInfo = $getRegularEx[1];
                $getRegularInfo = substr($getRegularInfo, 0, strpos($getRegularInfo, "PO NUMBER"));
                $summery['country_address'] = 'LEVI STRAUSS DO ' . preg_replace('/([\r\n\t])/', ' ', $getRegularInfo);
                $getCountryName = explode(' ', $getRegularInfo, 2);
                $countryName = $getCountryName[0];
                if(in_array(strtolower($countryName), ['kingdom', 'pohorelice', 'africa', 'emir.', 'uay', 'kong', 'gebze', 'arabia'])){
                    if(strtolower($countryName) == 'kingdom'){
                        $countryName = 'United Kingdom';
                    }elseif(strtolower($countryName) == 'pohorelice'){
                        $countryName = 'CZECH REPUBLIC';
                    }elseif(strtolower($countryName) == 'africa'){
                        $countryName = 'SOUTH AFRICA';
                    }elseif(strtolower($countryName) == 'emir.'){
                        $countryName = 'U.A.E.';
                    }elseif(strtolower($countryName) == 'uay'){
                        $countryName = 'URUGUAY';
                    }elseif(strtolower($countryName) == 'kong'){
                        $countryName = 'Hong Kong';
                    }elseif(strtolower($countryName) == 'gebze'){
                        $countryName = 'Turkey';
                    }elseif(strtolower($countryName) == 'arabia'){
                        $countryName = 'Saudi Arabia';
                    }
                }
                $countryId = collect(country_by_id())->where('cnt_name', $countryName)->pluck('cnt_id')->first() ?? '';
                if ($countryId == '') {
                    $countryId = $this->po->insertCountry($countryName, null);
                }
                // item description
                if (strpos($page->getText(), 'Tarif Code') !== false) {
                    $productDes = explode('Tarif Code', $page->getText());
                    if(isset($productDes[1])){
                        $productDes = array_values(array_filter(preg_split('/\r\n|\r|\n|\t/', $productDes[1])));
                        $summery['item_description'] = $productDes[0]??'';
                    }
                }
                // po price
                if(isset($getRegularEx[1])){
                    $priceSection = explode('DAYS AT DC', $getRegularEx[1]);
                    if(isset($priceSection[1])){
                        $priceRemoveEx = preg_replace('/([\r\n\t])/', ' ', $priceSection[1]);
                        $priceExpSp = array_values(array_filter(explode(' ', $priceRemoveEx)));
                        if(count($priceExpSp) > 1){
                            if((float)$priceExpSp[0] != 0 && (float)$priceExpSp[1] != 0){
                                $summery['selling_fob'] = round((float)$priceExpSp[1]/(float)$priceExpSp[0], 2);
                            }
                        }
                    }
                }
                $summery['season_code'] = preg_replace("/[^0-9]/", "",$summery['season_code']);
                $summery['po_delivery_country'] = $countryId;
                $dataFormat['value'] = $summery;
                $dataFormat['type'] = 'success';
                return $dataFormat;

            } else {

                $getPoExplode = explode('PO NUMBER ', $page->getText());

                $poNo = substr($getPoExplode[1], 0, strpos($getPoExplode[1], "COMPANY CODE"));

                $summery['po_no'] = preg_replace('/([\r\n\t])/', '', $poNo);
                // get style no, color code, ex-factory date, country code
                // $getRegularEx = explode('Line Qty U/M PO Unit Price Line Value', $page->getText());
                $getRegularEx = explode('Line Value', $page->getText());
                $getRegularInfo = $getRegularEx[1];
                if(substr($getRegularInfo, 0, strpos($getRegularInfo, "Line Trans. Mode Hot")) != ''){
                    $getRegularInfo = substr($getRegularInfo, 0, strpos($getRegularInfo, "Line Trans. Mode Hot"));
                }
                // get seller info
                $seller = '';
                $sellerInfoEx = explode('SELLER', $page->getText());
                if(isset($sellerInfoEx[1])){
                    $sellerInfoEx = explode('PO', $sellerInfoEx[1]);
                    $sellerNoInfoSplit = array_values(array_filter(preg_split('/\r\n|\t\n|\r|\n|\t/', $sellerInfoEx[0])))[0]??'';
                    if($sellerNoInfoSplit != ''){
                        $sellerCode = trim($sellerNoInfoSplit);
                        if(strpos($sellerCode, '3249') !== false) {
                            $seller = 'MBM';
                        }else if(strpos($sellerCode, '5373') !== false) {
                            $seller = 'CUTTING';
                        }else if(strpos($sellerCode, '270088') !== false) {
                            $seller = 'APPAREL';
                        }
                    }
                }

                $summery['seller'] = $seller;
                // po price
                $poHead = array_filter(array_diff(explode(PHP_EOL, $getRegularInfo), array(' ')));
                $poHeadLast = end($poHead);
                $headExlopdePrice = explode(' ', rtrim($poHeadLast));
                if(count($headExlopdePrice) == 1){
                    array_pop($poHead);
                    $poHeadLast = end($poHead);
                    $headExlopdePrice = explode(' ', rtrim($poHeadLast));
                }else{
                    array_pop($headExlopdePrice);
                }
                
                $summery['selling_fob'] = (float)end($headExlopdePrice);
                // additional info manufacturer, season code, info terms and ship mode
                $manufacturerEx = explode('MANUFACTURER ', $page->getText());

                if(isset($manufacturerEx[1])){
                    $summery['vendor_code'] = preg_split('/\r\n|\r|\n/', $manufacturerEx[1])[0]??'';
                }
                $seasonEx = explode('SEASON CODE', $page->getText());
                
                if(isset($seasonEx[1])){
                    $summery['season_code'] = preg_split('/\r\n|\r|\n/', $seasonEx[1])[0]??'';
                }
                $incoEx = explode('INCO TERMS ', $page->getText());

                if(isset($incoEx[1])){
                    $summery['inco_term'] = preg_split('/\r\n|\r|\n/', $incoEx[1])[0]??'';
                }
                $shipMode = $this->getShipMode($pages[0]);
                if($shipMode == 'error' && isset($pages[1])){
                    $shipMode = $this->getShipMode($pages[1]);
                }
                $summery['ship_mode'] = $shipMode != 'error'?$shipMode:'Sea';
            }

            if ($getRegularInfo == '') {
                $getRegularInfo = $getRegularEx[1];
            }
            $getRegularInfo = str_replace(' Mode', '', $getRegularInfo);
            // $styleColor = array_values(array_filter(preg_split('/ /', $getRegularInfo, 3)));
            $styleColor = preg_split('/ /', $getRegularInfo, 3);
            
            if((!isset($styleColor[1]) || $styleColor[1] == '') && isset($pages[1])){
                $getRegularInfo = $this->getSecPageLevisColor($pages[1]);
                $styleColor = preg_split('/ /', $getRegularInfo, 3);
                if($summery['selling_fob'] == 0){
                    $summery['selling_fob'] = $this->getSecPageLevisPrice($pages[1]);
                }
            }
            
            $summery['remarks'] = $styleColor[1] ?? '';
            if ($summery['remarks'] == '') {
                $dataFormat['message'] = 'Color Not Found!';
                return $dataFormat;
            }
            $styleColor[1] = preg_split('/[\t\s]+/', $styleColor[1])[0];
            $getStyleColor = explode('-', $styleColor[1]);
            
            $summery['style_no'] = $getStyleColor[0];
            $summery['color_code'] = $getStyleColor[1];
            $colorCode = $styleColor[1]??$getStyleColor[1];
            $colorCode = preg_split('/\n/', $colorCode)[0]??'';

            $colorId = $getColor[$colorCode] ?? '';
            if ($colorId == '') {
                $colorId = $this->po->insertColor($colorCode);
                $getColor = collect(material_color_by_id())->pluck('clr_id', 'clr_name');
            }
            $summery['clr_id'] = $colorId;
            if(strpos($page->getText(), 'PPK') !== false){
                $summery['po_type'] = 'ppk';
            }
            //
            $regEx = '/(\d{2}[.])(\d{2}[.])(\d{4})/';
            preg_match_all($regEx, $getRegularInfo, $plannedDates);
            $exFacFlag = 0;
            if (strpos($page->getText(), 'Purchase Order') !== false) {
                $removeNewLine = str_replace("\n", '', $page->getText());
                $removeNewLine = str_replace(" ", '', $removeNewLine);
                $removeNewLine = preg_replace("/\s+/", "", $removeNewLine);
                if(strpos($removeNewLine, 'OriginalEx-facDate.') !== false){
                    $exFacFlag = 1;
                }
            }
            
            if (count($plannedDates[0]) > 2) {
                if($exFacFlag == 1 && count($plannedDates[0]) == 3){
                    $exFactoryDate = $plannedDates[0][0] ?? '';
                }else{
                    $exFactoryDate = $plannedDates[0][1] ?? '';
                }
            } else {
                $exFactoryDate = $plannedDates[0][0] ?? '';
            }
            
            /*if (count($plannedDates[0]) > 3) {
                $exFactoryDate = $plannedDates[0][0] ?? '';
            }elseif (count($plannedDates[0]) > 2) {
                if($exFacFlag == 1 && count($plannedDates[0]) == 3){
                    $exFactoryDate = $plannedDates[0][0] ?? '';
                }else{
                    $exFactoryDate = $plannedDates[0][1] ?? '';
                }
            } else {
                $exFactoryDate = $plannedDates[0][0] ?? '';
            }*/

            if ($exFactoryDate == '') {
                $dataFormat['message'] = 'Ex-Factory Date Not Found!';
                return $dataFormat;
            }
            // get description
            if (isset($styleColor[2])) {
                $getDescriptionEx = preg_replace('/([\r\n\t\s])/', ' ', $styleColor[2]);
                if(strpos($getDescriptionEx, 'ZS') !== false){
                    $summery['ship_mode'] = 'SEA';
                }elseif(strpos($getDescriptionEx, 'ZS') !== false){
                    $summery['ship_mode'] = 'Air';
                }
                $getDesExp = explode($exFactoryDate, $getDescriptionEx);
                $pattern = '/(\d{2}).(\d{2}).(\d{4})/';
                $getDesExp[0] = trim(preg_replace($pattern, '', $getDesExp[0]));
                $getDes = explode(' ', $getDesExp[0]);
                if (count($getDes) > 1) {
                    $summery['item_description'] = $getDesExp[0]; // $getDes[0];
                }
            }
            if (strpos($page->getText(), 'Purchase Order #') !== false || strpos($pageNewLineRep, 'Purchase Order #') !== false) {
                $getDesExColor = explode($colorCode, $page->getText());
                if(isset($getDesExColor[1])){
                    $getDesExPos = substr($getDesExColor[1], 0, strpos($getDesExColor[1], $exFactoryDate));
                    $itDes = trim(preg_replace('/([\n])/', ' ', $getDesExPos));
                    $itDesEx = explode(' ', $itDes);
                    if(count($itDesEx) > 4){
                        array_pop($itDesEx);
                        array_pop($itDesEx);
                    }
                    $summery['item_description'] = implode(' ', $itDesEx);
                }
            }
            
            $summery['po_ex_fty'] = date('Y-m-d', strtotime($exFactoryDate));
            // get plant and address
            $lastDate = end($plannedDates[0]);
            $plantAddress = explode($lastDate, $getRegularInfo);
            if (!isset($plantAddress[1])) {
                $dataFormat['message'] = 'Plant and Address not capture!';
                return $dataFormat;
            }
            $plantAddLsp = explode(" ", ltrim($plantAddress[1]), 2);
            $plantAddLsp[0] = preg_split('/[\t\s\n]+/', $plantAddLsp[0])[0]??null;
            $summery['others'] = $plantAddLsp[0];
            $getCodeExplode = $plantAddLsp[1] ?? '';
            $getCodePregExp = preg_replace('/([\r\n\t])/', ' ', $getCodeExplode);
            // new format replace vas

            if (strpos($getCodePregExp, 'As per BOM') !== false) {
                $getCodePregExp = substr($getCodePregExp, 0, strpos($getCodePregExp, "As per BOM"));
            }
            if (strpos($getCodePregExp, 'RFID VRG') !== false) {
                $getCodePregExp = substr($getCodePregExp, 0, strpos($getCodePregExp, "RFID VRG"));
            }

            $getCodeExp = array_filter(explode(' ', $getCodePregExp));
            $getCodeSplic = array_splice($getCodeExp, (count($getCodeExp) - 5), 5);

            // only number check
            $countryCheck = preg_replace("/[^0-9]/", "",$getCodeSplic[0]);
            if($countryCheck != "" && is_numeric($countryCheck)){
                $getCodeExp = array_filter(explode(' ', $getCodePregExp));
                $getCodeSplic = array_splice($getCodeExp, (count($getCodeExp) - 6), 6);
            }
            if (strpos($page->getText(), 'Purchase Order #') !== false || strpos($pageNewLineRep, 'Purchase Order #') !== false) {
                if (strpos($getCodePregExp, 'EA') !== false) {
                    $getCodePregExp = substr($getCodePregExp, 0, strpos($getCodePregExp, "EA"));
                    $getCodeExp = array_filter(explode(' ', $getCodePregExp));
                    array_pop($getCodeExp);
                    // $getCodeSplic[0] = end($getCodeExp);
                    $cntNaLa = end($getCodeExp);
                    $cntNaLaExCo = explode(',', $cntNaLa);
                    if(count($cntNaLaExCo) > 0){
                        $getCodeSplic[0] = end($cntNaLaExCo);
                    }else{
                        $getCodeSplic[0] = $cntNaLa;
                    }
                    array_pop($getCodeExp);
                }
            }
            if(in_array(strtolower($getCodeSplic[0]), ['kingdom', 'pohorelice', 'africa', 'emir.', 'uay', 'kong', 'gebze', 'arabia'])){
                if(strtolower($getCodeSplic[0]) == 'kingdom'){
                    $getCodeSplic[0] = 'United Kingdom';
                }elseif(strtolower($getCodeSplic[0]) == 'pohorelice'){
                    $getCodeSplic[0] = 'CZECH REPUBLIC';
                }elseif(strtolower($getCodeSplic[0]) == 'africa'){
                    $getCodeSplic[0] = 'SOUTH AFRICA';
                }elseif(strtolower($getCodeSplic[0]) == 'emir.'){
                    $getCodeSplic[0] = 'U.A.E.';
                }elseif(strtolower($getCodeSplic[0]) == 'uay'){
                    $getCodeSplic[0] = 'URUGUAY';
                }elseif(strtolower($getCodeSplic[0]) == 'kong'){
                    $getCodeSplic[0] = 'Hong Kong';
                }elseif(strtolower($getCodeSplic[0]) == 'gebze'){
                    $getCodeSplic[0] = 'Turkey';
                }elseif(strtolower($getCodeSplic[0]) == 'arabia'){
                    $getCodeSplic[0] = 'Saudi Arabia';
                }
            }
            $countryAddress = implode(' ', $getCodeExp);
            $summery['country_address'] = $countryAddress . ' ' . $getCodeSplic[0];
            // get country id
            $countryId = collect(country_by_id())->where('cnt_name', $getCodeSplic[0])->pluck('cnt_id')->first() ?? '';
            if ($countryId == '') {
                $countryId = $this->po->insertCountry($getCodeSplic[0], null);
            }
            $summery['season_code'] = preg_replace("/[^0-9]/", "",$summery['season_code']);
            $summery['po_delivery_country'] = $countryId;
            $dataFormat['value'] = $summery;
            $dataFormat['type'] = 'success';
            return $dataFormat;
        } catch (\Exception $e) {
            $dataFormat['message'] = $e->getMessage();
            return $dataFormat;
        }
    }

    public function getSecPageLevisColor($page)
    {
        $pageNewLineRep = preg_replace('/([\n])/', ' ', $page->getText());
        if (strpos($page->getText(), 'Purchase Order #') !== false || strpos($pageNewLineRep, 'Purchase Order #') !== false) {
            if (strpos($page->getText(), 'EA') === false) {
                $page = $pages[1];
            }
            $getRegularEx = explode('Value VAS Line Item Text', $page->getText());
            if(!isset($getRegularEx[1])){
                $getRegularEx = explode('Price Item Total Value', $page->getText());
            }
            $getRegularInfo = $getRegularEx[1];
            $getRegularInfo = substr($getRegularInfo, 0, strpos($getRegularInfo, "Item# Variant Material"));
            
        } else {
            $getRegularEx = explode('Line Value', $page->getText());
            $getRegularInfo = $getRegularEx[1];
            if(substr($getRegularInfo, 0, strpos($getRegularInfo, "Line Trans. Mode Hot")) != ''){
                $getRegularInfo = substr($getRegularInfo, 0, strpos($getRegularInfo, "Line Trans. Mode Hot"));
            }
        }

        if ($getRegularInfo == '') {
            $getRegularInfo = $getRegularEx[1];
        }
        return $getRegularInfo;
        
    }

    public function getSecPageLevisPrice($page)
    {
        $price = 0.0;
        $pageNewLineRep = preg_replace('/([\n])/', ' ', $page->getText());
        if (strpos($page->getText(), 'Purchase Order #') !== false || strpos($pageNewLineRep, 'Purchase Order #') !== false) {
            // get style no, color code, ex-factory date, country code
            $getRegularEx = explode('Value VAS Line Item Text', $page->getText());
            if(!isset($getRegularEx[1])){
                $getRegularEx = explode('Price Item Total Value', $page->getText());
            }
            $getRegularInfo = $getRegularEx[1];
            $getRegularInfo = substr($getRegularInfo, 0, strpos($getRegularInfo, "Item# Variant Material"));
            
            // po price
            $remNewLine = preg_replace('/([\r\n\t])/', '', $page->getText());
            if(strpos($remNewLine, 'EA(Carton)') !== false){
                $headExlopdePrice = explode('EA(Carton)', $remNewLine);
            }else{
                $headExlopdePrice = array_filter(explode('EA', $getRegularInfo));
                if(count($headExlopdePrice) == 0){
                    $headExlopdePrice = explode('EA', $page->getText());
                }
                if(count($headExlopdePrice) > 2){
                    $regularPrice = array_filter(explode('EA ', $getRegularInfo));
                    if(count($regularPrice) > 0){
                        $headExlopdePrice = $regularPrice;
                    }
                }
            }
            if(count($headExlopdePrice) > 0){
                $priceHeadIndex = array_filter(explode(' ', end($headExlopdePrice)));
                $priceSection = array_values($priceHeadIndex);
                $price = (float)$priceSection[0]??0;
            }else{
                $removeExP = preg_replace('/([\r\n\t])/', ' ', $getRegularInfo);
                $removeVas = str_replace(' As per BOM ', ' ', $removeExP);
                $removeVas = str_replace(' RFID VRG ', ' ', $removeVas);
                $headExpl = array_filter(explode(' ', $removeVas));
                array_pop($headExpl);
                $price = (float)end($headExpl);
            }
        } else {
            // get style no, color code, ex-factory date, country code
            // $getRegularEx = explode('Line Qty U/M PO Unit Price Line Value', $page->getText());
            $getRegularEx = explode('Line Value', $page->getText());
            $getRegularInfo = $getRegularEx[1];
            if(substr($getRegularInfo, 0, strpos($getRegularInfo, "Line Trans. Mode Hot")) != ''){
                $getRegularInfo = substr($getRegularInfo, 0, strpos($getRegularInfo, "Line Trans. Mode Hot"));
            }

            // po price
            $poHead = array_filter(array_diff(explode(PHP_EOL, $getRegularInfo), array(' ')));
            $poHeadLast = end($poHead);
            $headExlopdePrice = explode(' ', rtrim($poHeadLast));
            if(count($headExlopdePrice) == 1){
                array_pop($poHead);
                $poHeadLast = end($poHead);
                $headExlopdePrice = explode(' ', rtrim($poHeadLast));
            }else{
                array_pop($headExlopdePrice);
            }
            
            $price = (float)end($headExlopdePrice);
        }
        return $price;
    }

    public function getShipMode($page)
    {
        try {
            $shipEx = explode('Tracking', $page->getText());
            if(strpos($page->getText(), 'ZS:') !== false || strpos($page->getText(), 'Z2:') !== false){
                return 'Sea';
            }elseif(strpos($page->getText(), 'ZA:') !== false){
                return 'Air';
            }elseif(strpos($page->getText(), 'Z3:') !== false){
                return 'Truck';
            }else{
                if(isset($shipEx[1])){
                    $shipModeArray = array_filter(preg_split('/\r\n|\r|\n/', $shipEx[1]))??[];
                    if(count($shipModeArray) > 0){
                        array_shift($shipModeArray);
                    }
                    return preg_replace("/[^a-zA-Z:]/", "",$shipModeArray[0]);
                }
            }
            return 'error';
        } catch (\Exception $e) {
            return 'error';
        }
    }

    public function levOldSizeBreakdown($pages)
    {
        $dataFormat['type'] = 'error';
        try {
            $flag = 0;
            $data = [];
            foreach ($pages as $page) {
                if (strpos($page->getText(), 'Comp Sizes Comp Qty') !== false) {

                    $variable = $page->getText();
                    $b = explode('size level', $variable);

                    if (!isset($b[1])) {
                        continue;
                    }
                    $d = end($b);

                    if (strpos($d, 'This Purchase Order') !== false) {
                        $l = substr($d, 0, strpos($d, "This Purchase Order"));
                    } else {
                        $l = $d;
                    }

                    if ($l != ' ') {
                        $dataReplace = preg_replace('~-{2,}~', '--', $l);
                        $dataExlode = explode('--', $dataReplace);
                        $dataFilter = array_filter(array_map('trim', $dataExlode));

                        if ($flag == 0) {
                            $flag = 1;
                            $firstIndex = explode(' ', $dataFilter[0]);
                            $dataFilter[0] = end($firstIndex);

                            if (count($dataFilter) > 4) {
                                $newArray = [];
                                $firstReInd = $this->replaceVal(count($dataFilter), 5, 1);
                                $dataChunk = array_chunk($dataFilter, $firstReInd);

                                $otherReInd = $firstReInd * 2;
                                for ($i = 0; $i < count($dataFilter); $i++) {
                                    $daaExplod = explode(' ', $dataFilter[$i]);
                                    if(count($daaExplod) > 0 && end($daaExplod) == 'X'){
                                        $daaExplod = array_values(array_filter($daaExplod));
                                    }

                                    if ($i == $firstReInd) {
                                        $firstExlop = $daaExplod;
                                        if (count($firstExlop) > 0) {
                                            if (count($firstExlop) > 3 || in_array("-", $firstExlop) || strlen($firstExlop[0]) > 3) {
                                                $newArray[] = ($firstExlop[0]);
                                                array_shift($firstExlop);
                                            }
                                            $newArray[] = implode(' ', $firstExlop);
                                        } else {
                                            $newArray[] = $dataFilter[$i];
                                        }

                                    } elseif ($i == $otherReInd) {
                                        $otherReInd = $otherReInd + $firstReInd;
                                        $otherExlop = $daaExplod;

                                        if (count($otherExlop) > 0) {
                                            $lastIn = end($otherExlop);
                                            array_pop($otherExlop);
                                            if ($otherExlop != null) {
                                                $newArray[] = implode(' ', $otherExlop);
                                            }
                                            $newArray[] = $lastIn;
                                        } else {
                                            $newArray[] = $dataFilter[$i];
                                        }
                                    } else {
                                        $newArray[] = $dataFilter[$i];
                                    }
                                }

                                $dataFilter = array_filter($newArray);
                            }
                            $fidata = $dataFilter;
                        } else {
                            $fidata = $dataFilter;
                        }

                        $datasi = preg_replace('/-+/', '', $fidata);
                        // $datarspace = array_map('rtrim', $datasi);
                        $datarspace = array_map('trim', $datasi);
                        $datarspace = array_filter($datarspace);
                        $datarspace = preg_replace('/\s\s+/', ' ', $datarspace);
                        $datarspace = str_replace(' X', 'X', $datarspace);
                        $data[] = str_replace(' ', 'x', $datarspace);

                    }
                }
            }

            $data = array_filter($data); // remove empty array
            $result = [];
            foreach ($data as $key => $value) {
                $arrayDivision = count($value) / 4;
                $arraySeperate = array_chunk($value, $arrayDivision);
                $arrayCombine = array_combine($arraySeperate[1], $arraySeperate[2]);
                $result = array_replace_recursive($result, $arrayCombine);
            }

            if (count($result) == 0) {
                $dataFormat['message'] = 'Size not found!';
                return $dataFormat;
            }

            $dataFormat['type'] = 'success';
            $dataFormat['value'] = $result;
            return $dataFormat;
        } catch (\Exception $e) {
            $dataFormat['message'] = $e->getMessage();
            return $dataFormat;
        }
    }

    // new format

    public function levNewSizeBreakdown($pages, $itemDes = null)
    {
        $dataFormat['type'] = 'error';
        try {
            $flag = 0;
            $data = [];
            $sizeQty = [];
            $ship_mode = '';
            $inco_term = '';
            $remNewLine = preg_replace('/([\r\n\t])/', '', $pages[0]->getText());
            $carFlag = 0;
            $pcFlag = 0;
            if(strpos($remNewLine, 'EA(Carton)') !== false){
                $carFlag = 1;
            }
            if(strpos($remNewLine, 'Schedule Line# Quantity') !== false){
                $pcFlag = 1;
            }
            $totalCart = 0;
            foreach ($pages as $page) {
                if (strpos($page->getText(), 'Location Comp') !== false || strpos($page->getText(), 'Schedule Line# Quantity') !== false) {
                    $variable = $page->getText();
                    $b = explode('Location Comp', $variable);
                    if (!isset($b[1])) {
                        $b = explode('Schedule Line# Quantity', $variable);
                        if (!isset($b[1])) {
                            continue;
                        }
                    }
                    $d = end($b);

                    if (strpos($d, 'This Purchase Order') !== false) {
                        $l = substr($d, 0, strpos($d, "This Purchase Order"));
                    } else {
                        $l = $d;
                    }
                    if ($l != ' ') {
                        $l = str_replace(', - ', PHP_EOL.'W ', $l);
                        $nwExplode = array_diff(explode(PHP_EOL, $l), array(' '));
                        // $nwExplode = preg_split('/\n|\t\n|\r\n?/', $l);
                        $reFirstS = array_filter(array_map('ltrim', $nwExplode)); // remove string first space;

                        if (in_array('Qty', $reFirstS)) {
                            array_shift($reFirstS);
                        }

                        if (in_array('Mode Terms Location Qty', $reFirstS)) {
                            array_shift($reFirstS);
                        }
                        $sizeQtyInfo = array();
                        // check exists item description
                        $reFirstS = preg_replace('/\s+/', ' ',$reFirstS);
                        // dd($reFirstS);
                        if (count($reFirstS) == 1 || (isset($reFirstS[1]) && $itemDes != '' && strpos($reFirstS[1], $itemDes) !== false)) {
                            foreach ($reFirstS as $k => $value) {
                                $valueExp = array_filter(explode(' ', $value));
                                if($carFlag == 1){
                                    $keyValue = array_filter(array_splice($valueExp, 0, -4));
                                    $keyValueSpli = array_filter(array_splice($keyValue, 0, -3));
                                }else{
                                   $keyValue = array_filter(array_splice($valueExp, 0, -3));
                                    $keyValueSpli = array_filter(array_splice($keyValue, 0, -3)); 
                                }
                                if($ship_mode == ''){
                                    $inEXV = $valueExp;
                                    array_pop($inEXV);
                                    $ship_mode = $inEXV[0]??'';
                                    $inco_term = $inEXV[1]??'';
                                    
                                    if($ship_mode == 'Terms') {
                                        $ship_mode = '';
                                    } else {
                                        break;
                                    }
                                }
                            }
                        } else {
                            foreach ($reFirstS as $k => $value) {
                                if ($k % 2) {
                                    $value = array_filter(explode(' ', $value));
                                    array_shift($value);
                                    if($carFlag == 1){
                                        $keyValue = array_filter(array_splice($value, 0, -4));
                                    }else{
                                        $keyValue = array_filter(array_splice($value, 0, -3));
                                    }
                                    if($ship_mode == ''){
                                        $inEXV = $value;
                                        array_pop($inEXV);
                                        $ship_mode = $inEXV[0]??'';
                                        $inco_term = $inEXV[1]??'';

                                        if($ship_mode == 'Terms') {
                                            $ship_mode = '';
                                        } else {
                                            break;
                                        }
                                    }
                                }
                            }
                        }

                        $rawData = [];
                        // dd($pcFlag, $reFirstS);
                        foreach ($reFirstS as $key => $rawD) {
                            $checkRaw = $ship_mode.' '.$inco_term;
                            if($pcFlag == 1){
                                $rawD = trim($rawD);
                                $valueExp = array_filter(explode(' ', $rawD));
                                if(count($valueExp) > 0){
                                    $qty = end($valueExp);
                                    $pc9 = array_values($valueExp)[0];
                                    array_shift($valueExp);
                                    array_pop($valueExp);
                                    $line = end($valueExp);
                                    array_pop($valueExp);
                                    
                                    if (count($valueExp) > 1) {
                                        $valueExp = array_values(array_filter(array_map(function($value) {
                                            return preg_replace("/[^a-zA-Z0-9]/", "", $value);
                                        }, $valueExp)));
                                    }
                                    if (count($valueExp) > 1) {
                                        if(is_numeric($valueExp[0]) && is_numeric($valueExp[1])){
                                            $sizeQty[$valueExp[0] . 'x' . $valueExp[1]] = $qty;
                                        }else{
                                            $sizeQty[$valueExp[1]] = $qty;
                                        }
                                    } else {
                                        $sizeQty[$valueExp[0]] = $qty;
                                    }
                                }
                                
                            }elseif(strpos($rawD, $checkRaw) !== false){
                                $valueExp = array_filter(explode(' ', $rawD));
                                if($carFlag == 1){
                                    $keyValue = array_filter(array_splice($valueExp, 0, -4));
                                    $keyValueSpli = array_filter(array_splice($keyValue, 0, -3));
                                }else{
                                    $keyValue = array_filter(array_splice($valueExp, 0, -3));
                                    $keyValueSpli = array_filter(array_splice($keyValue, 0, -3));
                                }
                                // dd($keyValue);
                                if(is_numeric(end($keyValue))){
                                   if (is_numeric($keyValue[0])) {
                                        if (count($keyValue) > 2) {
                                            if(is_numeric($keyValue[0]) && is_numeric($keyValue[1])) {
                                                $sizeQty[$keyValue[0] . 'x' . $keyValue[1]] = end($keyValue);
                                            } elseif(is_numeric($keyValue[0]) && strpos(strtolower($keyValue[1]), "x") !== false){
                                                $sizeQty[$keyValue[0].$keyValue[1]] = end($keyValue);
                                            } else{
                                                $sizeQty[$keyValue[1]] = end($keyValue);
                                            }
                                        } else {
                                            $sizeQty[$keyValue[0]] = end($keyValue);
                                        }
                                    } else {
                                        array_shift($keyValue);
                                        $sizeQty[$keyValue[0]] = end($keyValue);
                                    } 
                                    if($carFlag == 1){
                                        $totalCart += (int)end($valueExp)??0;
                                    }
                                }
                                
                            }
                        }
                    }
                }
            }
            
            $result = array_filter($sizeQty); // remove empty array
            if (count($result) == 0) {
                $dataFormat['message'] = 'Size not found!';
                return $dataFormat;
            }
            
            $summery['carton_qty'] = $totalCart;
            if($pcFlag != 1){
                $summery['ship_mode'] = $ship_mode;
                $summery['inco_term'] = $inco_term;
            }
            $dataFormat['type'] = 'success';
            $dataFormat['value'] = $result;
            $dataFormat['summery'] = $summery;
            return $dataFormat;
        } catch (\Exception $e) {
            $dataFormat['message'] = $e->getMessage();
            return $dataFormat;
        }
    }

    // Empresa format

    public function levEmpresaSizeBreakdown($pages)
    {
        $dataFormat['type'] = 'error';
        try {
            $getColor = collect(material_color_by_id())->pluck('clr_id', 'clr_name');
            $flag = 0;
            $data = [];
            $sizeQty = [];
            $exFactory = '';
            $color = '';
            $ship_mode = '';
            foreach ($pages as $page) {
                if (strpos($page->getText(), 'Tarif Code') !== false) {

                    $variable = $page->getText();
                    $b = explode('Tarif Code', $variable);

                    if (!isset($b[1])) {
                        continue;
                    }
                    $d = end($b);

                    if (strpos($d, 'Pg: ') !== false && strpos($d, 'TRANS MODE') !== false) {
                        $l = substr($d, 0, strpos($d, "TRANS MODE"));
                        /*$shipEx = array_values(array_filter(preg_split('/\t|\n/', $d)));
                        $ship_mode = $shipEx[2]??'';*/
                        preg_match('/TRANS MODE[^\n\r]*[\n\r]+([^\t\n\r]+)/i', $d, $m);
                        $ship_mode = trim($m[1] ?? '');
                    } else {
                        $l = substr($d, 0, strpos($d, "Pg: "));
                    }

                    if ($l != ' ') {
                        $nwExplode = array_diff(explode(PHP_EOL, $l), array(' '));
                        // $nwExplode = preg_split('/\n|\t\n|\r\n?/', $l);
                        $reFirstS = array_filter(array_map('ltrim', $nwExplode)); // remove string first space;
                        $sizeQtyInfo = array();

                        foreach ($reFirstS as $k => $value) {
                            $value = array_filter(explode("\t", $value));
                            $qty = $value[1];
                            $keyValue = array_splice($value, 0, -3);
                            if ($color == '') {
                                $color = array_slice($keyValue, -2, 1);
                                $color = $color[0];
                                if ($color !== null) {
                                    foreach ($keyValue as $string) {
                                        if (preg_match("/\b\d{9}\b/", $string, $matches)) {
                                            if (Str::contains($matches[0], (string) $color)) {
                                                $colorNameEx = explode($color, $matches[0]);
                                                $color = $colorNameEx[0].'-'.$color;
                                                break;
                                            }
                                        }
                                    }
                                }

                            }
                            $key = end($keyValue);
                            if (strlen($key) > 3) {
                                $key = str_replace('X', 'x', $key);
                            }
                            $sizeQty[$key] = $qty;
                            if ($exFactory == '') {
                                $exFactory = str_replace(".", "-", $value[0]);
                                $exFactory = date('Y-m-d', strtotime($exFactory));
                            }
                        }
                    }
                }
            }

            $summery['po_ex_fty'] = $exFactory;
            $summery['color_code'] = $color;
            $summery['remarks'] = $color;
            $summery['ship_mode'] = $ship_mode;
            $summery['others'] = '';
            if ($color != '') {
                $colorId = $getColor[$color] ?? '';
                if ($colorId == '') {
                    $colorId = $this->po->insertColor($color);
                }
                $summery['clr_id'] = $colorId;
            }

            $result = array_filter($sizeQty); // remove empty array

            if (count($result) == 0) {
                $dataFormat['message'] = 'Size not found!';
                return $dataFormat;
            }

            $dataFormat['type'] = 'success';
            $dataFormat['value'] = $result;
            $dataFormat['summery'] = $summery;
            return $dataFormat;
        } catch (\Exception $e) {
            $dataFormat['message'] = $e->getMessage();
            return $dataFormat;
        }
    }

    // PPK PO format

    public function levPPKsizeBreakdown($pages, $summery)
    {
        $dataFormat['type'] = 'error';
        try {
            $sizeQty = [];
            $cartQty = 0;
            $color = '';
            foreach ($pages as $page) {
                if (strpos($page->getText(), 'Comp Sizes Comp Qty') !== false) {

                    $variable = $page->getText();
                    $b = explode('size level', $variable);

                    if (!isset($b[1])) {
                        continue;
                    }
                    $d = end($b);

                    if (strpos($d, 'This Purchase Order') !== false) {
                        $l = substr($d, 0, strpos($d, "This Purchase Order"));
                    } else {
                        $l = $d;
                    }
                    if ($l != ' ') {
                        if(strpos($l, $summery['remarks']) !== false){
                            $pc9Ex = explode($summery['remarks'], $l);
                            if(isset($pc9Ex[1])){
                                preg_match_all("/\d{4,}[-]\d+/i", $pc9Ex[1], $pcColor);
                                $color = $pcColor[0][0]??'';
                            }
                        }
                        $dataReplace = preg_replace('~-{2,}~', '--', $l);
                        $dataExlode = explode('--', $dataReplace);
                        $dataFilter = array_filter(array_map('trim', $dataExlode));
                        $sar = $dataFilter;
                        array_pop($sar);
                        array_pop($sar);
                        $cartonQty = end($sar);
                        $cartData = array_filter(preg_split('/\n?/', $cartonQty));
                        foreach ($cartData as $key => $cartQ) {
                            $cartQty += (int)$cartQ??0;
                        }
                        $lastIndex = end($dataFilter);
                        $firstIndex = substr($lastIndex, 0, strpos($lastIndex, "Total:"));
                        $trimData = array_diff(explode(PHP_EOL, $firstIndex), array(' '));
                        $fidata = array_values(array_filter(array_map('ltrim', $trimData)));
                        $fidata = preg_replace('/-+/', '', $fidata);
                        for ($i = 0; $i < count($fidata); $i++) {
                            $firstExlop = array_filter(explode(' ', $fidata[$i]));
                            $firstExlop = array_values($firstExlop);
                            if (count($firstExlop) > 0) {
                                $qty = end($firstExlop);
                                array_pop($firstExlop);
                                if (count($firstExlop) > 1) {
                                    $key = $firstExlop[0].'x'.end($firstExlop);
                                }else{
                                    $key = $firstExlop[0];
                                }
                                // dd($key, $qty);
                                $sizeQty[$key] = $qty;
                            }
                        }
                    }
                }
            }

            $result = array_filter($sizeQty); // remove empty array
            if (count($result) == 0) {
                $dataFormat['message'] = 'Size not found!';
                return $dataFormat;
            }
            $dataFormat['type'] = 'success';
            $dataFormat['value'] = $result;
            $dataFormat['carton_qty'] = $cartQty;
            $dataFormat['color'] = $color;
            return $dataFormat;
        } catch (\Exception $e) {
            $dataFormat['message'] = $e->getMessage();
            return $dataFormat;
        }
    }

    /**
     * @return ITX
     */

    public function itxSizeBreakDownFormat($pages, $request)
    {
        $data = [];
        $errorMessage = '';
        $errorColor = [];
        $dataFormat['type'] = 'error';
        $totalPoQty = 0;
        $getColor = collect(material_color_by_id())->pluck('clr_id', 'clr_name');
        $getCountry = collect(country_by_id())->pluck('cnt_id', 'cnt_code');
        $data_result = [];
        foreach ($pages as $page) {
            $pageData = $page->getText();
            if (strpos($pageData, 'ORDER NR') !== false) {
                $summary = [
                    'order_id' => $request->order_id,
                    'remarks' => '',
                    'rfid_requirement' => ''
                ];
                // get country, color, country code
                $countryInfo = substr($pageData, strpos($pageData, "SEND TO"), strpos($pageData, "ESPAÑA"));
                $cntRemoveSp = preg_replace('/([\t\n\r\0\x0B\xc2\xa0])/', '', $countryInfo);
                $summary['country_address'] = str_replace('SEND TO', '', $cntRemoveSp);
                $coCode = 'Spain';
                $countryId = $getCountry[$coCode] ?? '';
                if ($countryId == '') {
                    $countryId = $this->po->insertCountry($coCode, $coCode);
                    $getCountry = collect(country_by_id())->pluck('cnt_id', 'cnt_code');
                }
                $summary['po_delivery_country'] = $countryId;

                // basic info
                $basicInfoData = substr($pageData, strpos($pageData, "ORDER NR"), strpos($pageData, "SUPPLIER REF"));
                $basicInfoExp = array_diff(explode(PHP_EOL, $basicInfoData), array(' '));
                $basicInfoSplice = array_filter(array_splice($basicInfoExp, 1, 5));
                $poNoNVendor = array_filter(preg_split('/\t/', $basicInfoSplice[0]));
                $summary['po_no'] = $poNoNVendor[0];
                $summary['vendor_code'] = explode('-', end($poNoNVendor))[1]??'';
                // season info
                $summary['season_code'] = array_filter(preg_split('/\t/', $basicInfoSplice[2]))[0]??'';
                // po ex-factory, ship mode, incoterm
                preg_match('/\b\d{2}\/\d{2}\/\d{4}\b/', $basicInfoSplice[4], $exFactoryData);
                $poExFty = DateTime::createFromFormat('d/m/Y', $exFactoryData[0])->format('Y-m-d');
                $summary['po_ex_fty'] = date('Y-m-d', strtotime('-1 day', strtotime($poExFty))); // decision rafez vai 
                $basicInfoSplice[4] = str_replace(' ', "\t", $basicInfoSplice[4]);
                $poShippingInfo = array_filter(preg_split('/\t/', $basicInfoSplice[4]));

                // $poExFty = DateTime::createFromFormat('d/m/Y', $poShippingInfo[1])->format('Y-m-d');
                // $summary['po_ex_fty'] = date('Y-m-d', strtotime('-1 day', strtotime($poExFty))); // decision rafez vai 
                $summary['inco_term'] = $poShippingInfo[2]??'';
                $summary['ship_mode'] = $poShippingInfo[3]??'';
                
                // po color size details
                $clrSizeInfoData = substr($pageData, strpos($pageData, "TOTAL ORDER"), strpos($pageData, "COST PRICE:"));
                $clrSizeInfoExp = array_diff(explode(PHP_EOL, $clrSizeInfoData), array(' '));
                $clrSizeDataKey = array_filter(array_splice($clrSizeInfoExp, 2, -1));
                $sizeInfoList = array_filter(preg_split('/\t/', $clrSizeInfoExp[1]));
                $sizeList = array_filter(array_splice($sizeInfoList, 1, -1));
                $sellingFobInfo = substr($pageData, strpos($pageData, "COST PRICE:"), strpos($pageData, "USD"));
                $sellingFobExp = explode('USD', $sellingFobInfo)[0]??0;
                $summary['selling_fob'] = preg_replace("/[^0-9.]/", '', $sellingFobExp);
                foreach ($clrSizeDataKey as $key => $clrSize) {
                    $qtyInfo = array_filter(preg_split('/\t/', $clrSize));
                    if(isset($qtyInfo[0])){
                        $clr = $qtyInfo[0];
                        if($clr == 'TOTAL'){
                            break;
                        }
                        $qtyList = array_filter(array_splice($qtyInfo, 1, -1));
                        $sizeQtyData = array_combine($sizeList, $qtyList);
                        $summary['color'] = $clr;
                        $colorId = $getColor[$clr] ?? '';
                        if ($colorId == '') {
                            $colorId = $this->po->insertColor($clr);
                            $getColor = collect(material_color_by_id())->pluck('clr_id', 'clr_name');
                        }
                        $summary['clr_id'] = $colorId;
                        $data_result[] = [
                            'summery' => $summary,
                            'value' => $sizeQtyData
                        ];
                    }
                }
            }
        }
        // dd($data_result);
        if (count($data_result) == 0) {
            $resultData['type'] = 'error';
            $resultData['message'] = $request->style . ' Style Size Not Found!';;
            return $resultData;
        }
        $fname = $data_result[0]['summery']['po_no'].'-'. uniqid().'-size-color-breakdown.' . pathinfo($request->file("size_color_file")->getClientOriginalName(), PATHINFO_EXTENSION);
        $input['files']['size color breakdown'] = $this->fileSore($request->file('size_color_file'), $fname);

        $dataFormat['input'] = $input;
        // order wise bom & costing info
        $otherInfo = $this->getOrderWiseBomNConstingInfo($request->order_id);
        $resultData['type'] = 'success';

        $totalPO = count($data_result);

        for ($i = 0; $i < $totalPO; $i++) {
            if (!isset($data_result[$i]['value']) || count($data_result[$i]['value']) == 0) {
                $resultData['type'] = 'error';
                $resultData['message'][] = $data_result[$i]['po_no'] . ' size qty not found!';
                continue;
            }
            $dataFormat['summery'] = $data_result[$i]['summery'];
            if(isset($dataFormat['summery']['clr_codes'])){
                unset($dataFormat['summery']['clr_codes']);
            }
            if(isset($dataFormat['summery']['po_colors'])){
                unset($dataFormat['summery']['po_colors']);
            }
            $dataFormat['value'] = $data_result[$i]['value'];
            $result = $this->po->poAutoInsert($dataFormat, $otherInfo);

            if ($result['type'] == 'error') {
                $resultData['type'] = 'error';
                $resultData['message'][] = $result['message'];
            }
        }
        return $resultData;
    }

    /**
     * @return IDK
     */

    public function idkSizeBreakDownFormat($texts, $request)
    {
        $getColor = collect(material_color_by_id())->pluck('clr_id', 'clr_name');
        $getCountry = collect(country_by_id())->pluck('cnt_id', 'cnt_code');
        
        $pageData = [];
        $data_result = [];
        $deliveryAddress = '';
        $countryId = '';
        $vendorCode = '';
        $pages = explode('TOTAL AMOUNT (currency)', $texts);
        // $pages1[] = $pages[2];
        // dd($pages1);
        foreach ($pages as $key => $page) {
            if(strpos($page, 'Ref Style') === false){
                continue;
            }
            // $getBasicData = substr($page, 0, strpos($page, "Forwarder"));
            // dd($getBasicData);
            // summary
            if($key == 0){
                $getBasicData = explode('FINAL DELIVERY', $page)[1];
                $getBasicData = explode('Forwarder', $getBasicData)[0];
            }else{
                $getBasicData = substr($page, 0, strpos($page, "Forwarder"));
            }

            $summaryLines = preg_split('/\r\n|\r|\n/', trim($getBasicData));
            $delivery = [];
            $country = '';
            $poNo = '';
            $color = '';
            $season = '';
            $date = '';
            $incoterm = '';
            $shipMode = '';

            // Capture delivery address (first 4 summaryLines)
            for ($i = 0; $i < count($summaryLines); $i++) {
                $line = trim($summaryLines[$i]);

                // Delivery address block - stop at PO number
                if (preg_match('/\d{6}-\d{2}/', $line)) {
                    $poNo = $line;
                    break;
                }

                if (!empty($line)) {
                    if ($line === '' || stripos(strtolower($line), 'phone') !== false) {
                        continue;
                    }
                    $delivery[] = $line;
                }
            }

            // Country is assumed to be the last line of delivery
            $lastLine = strtoupper(trim(end($delivery)));
            if (preg_match('/([A-Z\s]+)$/', $lastLine, $match)) {
                $country = trim($match[1]);
            }

            // Find vendor code
            foreach ($summaryLines as $line) {
                // Skip metadata and headers
                if ($line === '' || stripos(strtolower($line), 'usd') !== false) {
                    continue;
                }
                if ($vendorCode == '' && preg_match('/Factory\s+(U\d+)/', $line, $match)) {
                    $vendorCode = $match[1];
                }

                if (stripos($line, 'Color') !== false) {
                    $color = trim(str_replace('Color :', '', $line));
                }

                if (stripos($line, 'Season') !== false) {
                    $season = trim(str_replace('Season :', '', $line));
                }

                if (stripos($line, 'Cargo Receiving Date') !== false) {
                    $date = trim(str_replace('Cargo Receiving Date :', '', $line));
                }

                if (stripos($line, 'Incoterm') !== false) {
                    $incoterm = trim(str_replace('Incoterm :', '', $line));
                }

                if (stripos($line, 'Shipment mode') !== false) {
                    $shipMode = trim(str_replace('Shipment mode :', '', $line));
                }
            }

            $colorId = $getColor[$color] ?? '';
            if ($colorId == '') {
                $colorId = $this->po->insertColor($color);
                $getColor = collect(material_color_by_id())->pluck('clr_id', 'clr_name');
            }
            if($deliveryAddress == ''){
                $deliveryAddress = implode(" ", $delivery);
                $deliveryAddress = str_replace(':', '', $deliveryAddress);
                $countryId = $getCountry[$country] ?? '';
                if ($countryId == '') {
                    $countryId = $this->po->insertCountry($country, $country);
                    $getCountry = collect(country_by_id())->pluck('cnt_id', 'cnt_code');
                }
            }
            $poExFty = DateTime::createFromFormat('d/m/Y', $date)->format('Y-m-d');
            $summary = [
                'country_address' => $deliveryAddress,
                'po_delivery_country' => $countryId,
                'po_no' => $poNo,
                'vendor_code' => $vendorCode,
                'clr_id' => $colorId,
                'color' => $color,
                'season_code' => $season,
                'po_ex_fty' =>  date('Y-m-d', strtotime('-3 days', strtotime($poExFty))), // merchandiser runju
                'inco_term' => $incoterm,
                'ship_mode' => $shipMode,
                'order_id' => $request->order_id,
                'remarks' => '',
                'rfid_requirement' => ''
            ];

            // size qty breakdown
            $inputText = substr($page, strpos($page, "Size"), strpos($page, "Quantity"));
            $lines = preg_split('/\r\n|\r|\n/', $inputText);
            // dd($lines);
            $sizes = [];
            $quantities = [];
            $price = '';
            $totalQtyKey = '';
            foreach ($lines as $lk => $line) {
                $line = trim($line);
                if(strtolower($line) === 'quantity'){
                    $totalQtyKey = $lk+1;
                }
                // Skip metadata and headers
                if ($line === '' || 
                    stripos($line, 'size') !== false ||
                    stripos($line, 'unit price') !== false ||
                    stripos($line, 'total quantity') !== false ||
                    stripos($line, 'cargo') !== false ||
                    stripos($line, 'incoterm') !== false ||
                    stripos($line, 'shipment') !== false ||
                    stripos($line, 'forwarder') !== false ||
                    stripos($line, 'washing') !== false ||
                    strtolower($line) === 'quantity' || $lk == $totalQtyKey) {
                    continue;
                }

                // Match size like "3M", "4A", etc.
                if (preg_match('/^\d{1,2}[A-Z]$/', $line)) {
                    $sizes[] = $line;
                    continue;
                }

                // Match valid quantities: "200", "1 150", skip decimals
                if (preg_match('/^\d{1,3}(?:\s\d{3})?$/', $line)) {
                    $number = (int) str_replace(' ', '', $line);
                    $quantities[] = $number;
                }
                if ($price == '' && preg_match('/^\d+,\d{2}$/', $line)) {
                    $price = str_replace(',', '.', $line);
                }
            }
            $summary['selling_fob'] = $price;
            $sizeEndIndx = count($sizes);
            $qtyList = array_filter(array_splice($quantities, 0, $sizeEndIndx));
            $sizeQtyData = array_combine($sizes, $qtyList);
            $data_result[] = [
                'summery' => $summary,
                'value' => $sizeQtyData
            ];
        }
        
        // dd($data_result);
        if (count($data_result) == 0) {
            $resultData['type'] = 'error';
            $resultData['message'] = $request->style . ' Style Size Not Found!';;
            return $resultData;
        }
        $fname = $data_result[0]['summery']['po_no'].'-'. uniqid().'-size-color-breakdown.' . pathinfo($request->file("size_color_file")->getClientOriginalName(), PATHINFO_EXTENSION);
        $input['files']['size color breakdown'] = $this->fileSore($request->file('size_color_file'), $fname);

        $dataFormat['input'] = $input;
        // order wise bom & costing info
        $otherInfo = $this->getOrderWiseBomNConstingInfo($request->order_id);
        $resultData['type'] = 'success';

        $totalPO = count($data_result);

        for ($i = 0; $i < $totalPO; $i++) {
            if (!isset($data_result[$i]['value']) || count($data_result[$i]['value']) == 0) {
                $resultData['type'] = 'error';
                $resultData['message'][] = $data_result[$i]['po_no'] . ' size qty not found!';
                continue;
            }
            $dataFormat['summery'] = $data_result[$i]['summery'];
            if(isset($dataFormat['summery']['clr_codes'])){
                unset($dataFormat['summery']['clr_codes']);
            }
            if(isset($dataFormat['summery']['po_colors'])){
                unset($dataFormat['summery']['po_colors']);
            }
            $dataFormat['value'] = $data_result[$i]['value'];
            $result = $this->po->poAutoInsert($dataFormat, $otherInfo);

            if ($result['type'] == 'error') {
                $resultData['type'] = 'error';
                $resultData['message'][] = $result['message'];
            }
        }

        return $resultData;
    }

    /**
     * @return H&M
     */

    public function hnmSizeBreakDownFormat($pages, $request)
    {
        $exFactoryDates = $this->getHnmExFactory($request);
        $getColor = collect(material_color_by_id())->pluck('clr_id', 'clr_name');
        $getCountry = collect(country_by_id())->pluck('cnt_id', 'cnt_code');
        preg_match_all("/\d{4,}[-]\d+/i", $pages[0]->getText(), $arrayOrderNo);
        $poNo = $arrayOrderNo[0][0];

        $flag = 0;
        $data = [];
        $errorMessage = '';
        $errorColor = [];
        $dataFormat['type'] = 'error';
        $totalPoQty = 0;
        foreach ($pages as $page) {
            $variable = $page->getText();
            $pageSummery = [];
            $summery = [];
            $sizeQtyG = [];
            $pageSizeQtyG = [];
            // get country, color, country code
            $reBreak = explode(' Size / Colour breakdown', $variable);
            $reTopBreak = preg_replace('/ Sizes in brackets indicate general European sizes/', '', $reBreak[0]);
            $reCharecter = str_replace('*', '', $reTopBreak);
            if (strpos($reCharecter, 'Article No:') !== false) {
                // color wise summery, size, qty
                $colorCodeDe = explode('H&M Colour Code:', $reCharecter);
                $colorSeg = explode('Colour Name:', $colorCodeDe[1]);
                $multiCodes = array_diff(explode(PHP_EOL, $colorSeg[0]), array(' '));
                $multiCodes = array_values(array_filter(array_map('trim', $multiCodes)));
                $totalClrCode = count($multiCodes);

                $multiColors = substr($colorSeg[1], 0, strpos($colorSeg[1], "Graphical Appearance:"));

                $multiColors = array_diff(explode(PHP_EOL, $multiColors), array(' '));
                $multiColors = array_values(array_filter(array_map('ltrim', $multiColors)));
                $multiClr = [];
                if (count($multiColors) > $totalClrCode) {
                    for ($i = 0; $i < count($multiColors); $i++) {
                        if (substr($multiColors[$i], -1) == ' ') {
                            $multiClr[] = $multiColors[$i] . $multiColors[$i + 1] ?? '';
                            $i = $i + 1;
                        } else {
                            $multiClr[] = $multiColors[$i];
                        }
                    }
                } else {
                    $multiClr = $multiColors;
                }

                $summery['po_no'] = $poNo;
                $summery['order_id'] = $request->order_id;
                $nwExplode = array_diff(explode(PHP_EOL, $reCharecter), array(' '));
                $reFirstS = array_filter(array_map('ltrim', $nwExplode)); // remove string first space;
                // get last 5 index
                $basicInfoA = array_splice($reFirstS, (count($reFirstS) - 5), 5);

                $countryName = explode('/', $basicInfoA[0]);
                $countryName = $countryName[1] ?? $countryName[0];

                $countryCode = $basicInfoA[1] . ' ' . $basicInfoA[2] . $basicInfoA[3] . $basicInfoA[4];
                $coCode = $basicInfoA[1];
                $countryId = $getCountry[$coCode] ?? '';
                if ($countryId == '') {
                    $countryId = $this->po->insertCountry($countryName, $coCode);
                    $getCountry = collect(country_by_id())->pluck('cnt_id', 'cnt_code');
                }
                $summery['po_delivery_country'] = $countryId;
                $summery['po_ex_fty'] = $exFactoryDates[$coCode] ?? '';
                $summery['country_address'] = $countryName . ' ' . $countryCode;
                // remove last 5 index
                // $basicTop = array_chunk($reFirstS, 2);
                // foreach ($basicTop as $key => $value) {
                //     $key = str_replace(':', '', $value[0]);
                //     $key = str_replace(' ', '-', strtolower($key));
                //     $summery[$key] = $value[1]??'';
                // }
                // $summery['remarks'] = $summery['description']??'';

                // color wise
                for ($i = 0; $i < $totalClrCode; $i++) {
                    $summery['colour-name'] = $multiClr[$i];
                    $summery['remarks'] = $multiClr[$i] . ' (' . $multiCodes[$i] . ')';
                    $colorId = $getColor[$summery['colour-name']] ?? '';
                    if ($colorId == '') {
                        $colorId = $this->po->insertColor($summery['colour-name']);
                        $getColor = collect(material_color_by_id())->pluck('clr_id', 'clr_name');
                    }
                    $summery['clr_id'] = $colorId;
                    $pageSummery[] = $summery;
                }
            }

            $d = $page->getText();
            if (strpos($d, 'Total') !== false) {
                $l = substr($d, 0, strpos($d, "Total"));
                $separatorQ = explode('Quantity:', $l);
                $lastSizeGroup = end($separatorQ);
                $nwSizeGroup = array_diff(explode(PHP_EOL, $lastSizeGroup), array(' '));
                $sgFirstS = array_filter(array_map('ltrim', $nwSizeGroup)); // remove string first space;
                // array_shift($sgFirstS);
                $sgFirstS = array_slice($sgFirstS, $totalClrCode);

                $totalQty = 0;
                $multiCodesC = $totalClrCode + 1;
                $contentSizeGroup = array_chunk($sgFirstS, $multiCodesC);

                for ($i = 1; $i < $multiCodesC; $i++) {
                    foreach ($contentSizeGroup as $key => $value) {
                        preg_match('#\((.*?)\)#', $value[0], $match);
                        $key = $match[1];
                        $sizeQtyG[$key] = $value[$i];
                        $totalPoQty += $value[$i];
                    }

                    $pageSizeQtyG[] = $sizeQtyG;
                }

            }
            $data['value'][] = $pageSizeQtyG;
            $data['summery'][] = $pageSummery;
        }

        $totalValue = array_values(array_filter($data['value']));
        $totalSummer = array_values(array_filter($data['summery']));

        if (count($totalValue) == 0) {
            $dataFormat['message'] = 'Size not found!';
            return $dataFormat;
        }
        // if((int)$totalPoQty != (int)$request->order_qty){
        //     $dataFormat['message'] = 'Order Quantity: '. $request->order_qty.'<br> PO Quantity: '. $totalPoQty.'<br> The Total Quantity of PO Quantity does not match! <br> Please Update Order Quantity!';
        //     return $dataFormat;
        // }

        $input = $request->all();

        // purchase order file
        $fname = $totalSummer[0][0]['po_no'].'-'. uniqid() . '-size-color-breakdown.' . pathinfo($request->file("size_color_file")->getClientOriginalName(), PATHINFO_EXTENSION);
        $input['files']['size color breakdown'] = $this->fileSore($request->file('size_color_file'), $fname);
        $fname = $totalSummer[0][0]['po_no'].'-'. uniqid() . '-purchase-order.' . pathinfo($request->file("purchase_order_file")->getClientOriginalName(), PATHINFO_EXTENSION);
        $input['files']['purchase order'] = $this->fileSore($request->file('purchase_order_file'), $fname);
        $dataFormat['input'] = $input;

        // order wise bom & costing info
        $otherInfo = $this->getOrderWiseBomNConstingInfo($request->order_id);
        $resultData['type'] = 'success';

        for ($i = 0; $i < count($totalSummer); $i++) {
            $pageSummery = count($totalSummer[$i]);
            for ($j = 0; $j < $pageSummery; $j++) {
                $dataFormat['summery'] = $totalSummer[$i][$j];
                $dataFormat['value'] = $totalValue[$i][$j];

                $result = $this->po->poAutoInsert($dataFormat, $otherInfo);

                if ($result['type'] == 'error') {
                    $resultData['type'] = 'error';
                    $resultData['message'][] = $result['message'];
                } else {
                    $resultData['type'] = 'success';
                    $resultData['stage'] = $result['stage'];
                    $resultData['message'][] = $result['message'];
                }
            }
        }
        return $resultData;
    }

    /**
     * @return JCP
     */

    public function jcpSizeBreakDownFormat($pages, $request)
    {
        $getColor = collect(material_color_by_id())->pluck('clr_id', 'clr_name');
        $getCountry = collect(country_by_id())->pluck('cnt_id', 'cnt_code');
        $countryName = 'USA';
        $countryId = $getCountry[$countryName] ?? '';

        if ($countryId == '') {
            $countryId = $this->po->insertCountry($countryName, $countryName);
        }
        $multiPo = [];
        $summeryValue = [];
        $totalPoQty = 0;
        foreach ($pages as $key => $sheets) {
            $colorWise = [];
            $buyer_contract = '';
            $multiSheets = array_filter($sheets);
            $itemFlag = 0;
            $sizeQtyFlag = 0;
            $styleKey = 0;
            $colorKey = 0;
            $sizeKey = '';
            $compSizeKey = '';
            $qtyKey = 0;
            $rfidKey = 0;
            $exFactory = '';
            // $color = '';
            $styleValue = '';
            $ship_mode = '';
            $inco_term = '';
            $rfid_requirement = '';
            foreach ($multiSheets as $key => $row) {
                $row = array_map('trim', $row);
                // if ($row[0] == 'Order #') {
                if (array_search('Order #', $row) !== false) {
                    $poKey = array_search('Order #', $row);
                    $poData = array_values(array_filter($row));
                    // special character remove
                    $poNo = $poData[$poKey+1];
                    $po = $poNo;
                    // $po = preg_replace("/[^0-9]/", '', $poNo);
                    // $po = (int) $poNo;
                }

                // if ($row[0] == 'Location Subtotal') {
                if (array_search('Location Subtotal', $row) !== false) {
                    if(isset($color)){
                        unset($color);
                    }
                    continue;
                    /*if(!isset($sizeQty)){
                        continue;
                    }else{
                        break;
                    }*/
                }
                if (array_search('Grand Total', $row) !== false) {
                    break;
                }
                // ex-factory date
                // if ($row[0] == 'Ship/DCD') {
                if (array_search('Ship/DCD', $row) !== false) {
                    $exFaKey = array_search('Ship/DCD', $row);
                    $exFactoryData = array_values(array_filter($row));
                    $variantDate = trim($exFactoryData[$exFaKey+1]);
                    if(is_numeric($variantDate)){
                        $UNIX_DATE = (($variantDate - 25569) * 86400);
                        $exFactory = date("Y-m-d", $UNIX_DATE);
                    }else{
                        $exFactory = date("Y-m-d", strtotime($variantDate));
                    }
                }

                // location address
                if (in_array('Whse Loc', $row)) {
                    $cntData = array_values(array_filter($row));
                    $cntDataKey = array_search('Whse Loc', $cntData);
                    $cntAddKey = $cntDataKey > 0?$cntDataKey+1:3; 
                    $addressAdd = $cntData[$cntAddKey]??$row[9];// 9 row index
                    $countryName = 'USA, ' . $addressAdd;
                }

                // Ship Mode
                if (in_array('Port Of Origin', $row)) {
                    $shipData = array_values(array_filter($row));
                    $shipDataKey = array_search('Port Of Origin', $shipData);
                    $shipAddKey = $shipDataKey > 0?$shipDataKey+1:5;
                    $ship_mode = $shipData[$shipAddKey]??$row[20];
                    if($ship_mode != ''){
                        if(strpos($ship_mode, 'CHITTAGONG BANGLADESH') !== false){
                            $ship_mode = 'Sea';
                        }else{
                            $ship_mode = 'Air';
                        }
                        $inco_term = 'FOB';
                    }
                }

                // buyer contract
                if (in_array('Contract #', $row) && $buyer_contract == '') {
                    $byrConData = array_values(array_filter($row));
                    $byrConDataKey = array_search('Contract #', $byrConData);
                    $byrConAddKey = $byrConDataKey > 0?$byrConDataKey+1:6;
                    $buyer_contract = $byrConData[$byrConAddKey]??$row[20];
                }
                // size qty section
                if($itemFlag > 0){
                    $ckClrLevSubTotal = array_search('Color Level Subtotal', $row);
                    $ckPacItmSubTotal = array_search('Pack item Subtotal', $row);
                    
                    if(!$ckClrLevSubTotal && !$ckPacItmSubTotal){
                        if ($itemFlag == 1) {
                            if($styleKey != 0){
                                if($row[$styleKey] == null && $styleValue != null){
                                    $row[$styleKey] = $styleValue;
                                }
                                if($row[$styleKey] == $request->style){
                                    if(isset($color) && $color == 'Item # Subtotal') {
                                        unset($color);
                                    }
                                    // start size color breakdown
                                    if ($row[4] != '' || (!isset($color) && $row[$colorKey] != '') || (isset($color) && $color == 'Item # Subtotal')) {
                                        $clrFlag = 0;
                                        if($sizeQtyFlag == 1) {
                                            if(isset($row[33])) {
                                                $clrFlag = 1;
                                            }elseif(isset($row[4])) {
                                                $clrFlag = 1;
                                            }
                                            if($colorKey > 0 ) {
                                                $clrFlag = 1;
                                            }
                                        }
                                        
                                        if($clrFlag == 1 && (!empty($row[33]) || !empty($row[4]))) {
                                            $sizeQty = [];
                                            $colorNot = $sizeQtyFlag == 1 && isset($row[33])?$row[33]:$row[4];
                                            $color = $colorKey > 0?$row[$colorKey]:$colorNot;
                                        }

                                    }
                                    if ($sizeQtyFlag == 1) {
                                        // $key = str_replace(' TALL', '', $row[34]);
                                        $sizeIndex = 34;
                                        if($sizeKey){
                                            $sizeIndex = $sizeKey;
                                        }
                                        if($compSizeKey){
                                            $sizeIndex = $compSizeKey;
                                        }
                                        $key = $row[$sizeIndex];
                                        // $key = 34;
                                        $key = str_replace('X', 'x', $key);
                                        if($qtyKey > 0 && isset($row[$qtyKey]) || isset($row[42])) {
                                            $qty = $qtyKey > 0?(int) $row[$qtyKey]:(int) $row[42];
                                        }
                                        if($colorKey > 0 && isset($row[$colorKey]) || isset($row[33])) {
                                            $others = $colorKey > 0?$row[$colorKey]:$row[33];
                                        }
                                    } else {
                                        // $key = str_replace(' TALL', '', $row[24]);
                                        $sizeIndex = 24;
                                        if($sizeKey){
                                            $sizeIndex = $sizeKey;
                                        }
                                        if($compSizeKey){
                                            $sizeIndex = $compSizeKey;
                                        }
                                        $key = $row[$sizeIndex];
                                        // $key = $row[24];
                                        $key = str_replace('X', 'x', $key);
                                        $qty = $qtyKey > 0?(int) $row[$qtyKey]:(int) $row[38];
                                        $others = $color??'';
                                    }
                                    
                                    if(isset($key) && $key != ''){
                                        $sizeQty[$key] = $qty;
                                        $totalPoQty += $qty;
                                        $styleValue = $row[$styleKey];
                                    }
                                    
                                }
                            }

                        } else if ($itemFlag == 2) {
                            if($styleKey != 0){
                                if($row[$styleKey] == null && $styleValue != null){
                                    $row[$styleKey] = $styleValue;
                                }
                                if($row[$styleKey] == $request->style){
                                    // start size color breakdown
                                    if ($row[2] != '' || (!isset($color) && $row[$colorKey] != '')) {
                                        $sizeQty = [];
                                        $colorNot = $row[2];
                                        $color = $colorKey > 0?$row[$colorKey]:$colorNot;
                                    }
                                    if ($sizeQtyFlag == 1) {
                                        // $key = str_replace(' TALL', '', $row[34]);
                                        $sizeIndex = 34;
                                        if($sizeKey){
                                            $sizeIndex = $sizeKey;
                                        }
                                        if($compSizeKey){
                                            $sizeIndex = $compSizeKey;
                                        }
                                        $key = $row[$sizeIndex];
                                        // $key = 34;
                                        $key = str_replace('X', 'x', $key);
                                        $qty = $qtyKey > 0?(int) $row[$qtyKey]:(int) $row[42];
                                        $others = $colorKey > 0?$row[$colorKey]:$row[33];
                                    } else {
                                        // $key = str_replace(' TALL', '', $row[22]);
                                        $sizeIndex = 22;
                                        if($sizeKey){
                                            $sizeIndex = $sizeKey;
                                        }
                                        if($compSizeKey){
                                            $sizeIndex = $compSizeKey;
                                        }
                                        if(isset($row[$sizeIndex])) {
                                            $key = $row[$sizeIndex];
                                            // $key = $row[22];
                                            $key = str_replace('X', 'x', $key);
                                            $qty = $qtyKey > 0?(int) $row[$qtyKey]:(int) $row[39];

                                            $others = $color??'';
                                        }
                                    }
                                    if(isset($key) && $key != ''){
                                        $sizeQty[$key] = $qty;
                                        $totalPoQty += $qty;
                                        $styleValue = $row[$styleKey];
                                    }
                                }
                            }
                        }
                    }
                    if($rfid_requirement == '' && $rfidKey !== false){
                        $rfid_requirement = $row[$rfidKey]??'';
                        if($rfid_requirement != ''){
                            $rfidEx = explode('||', $rfid_requirement);
                            $rfid_requirement = trim(end($rfidEx))??'';
                        }
                    }
                }
                
                // make po section
                if ($itemFlag != 0) {
                    $clrLevSubTotal = array_search('Color Level Subtotal', $row);
                    $pacItmSubTotal = array_search('Pack item Subtotal', $row);
                    // if ($row[4] == 'Color Level Subtotal' || $row[1] == 'Pack item Subtotal' || $row[2] == 'Color Level Subtotal' || $row[3] == 'Pack item Subtotal') {
                    if($clrLevSubTotal !== false || $pacItmSubTotal !== false) {
                        if(isset($sizeQty) && count($sizeQty) > 0){
                            if(isset($color)) {
                                $colorId = $getColor[$color] ?? '';
                                if ($colorId == '') {
                                    $colorId = $this->po->insertColor($color);
                                    $getColor = collect(material_color_by_id())->pluck('clr_id', 'clr_name');
                                }
                                // dd($sizeQty);
                                // group name
                                $sizeFirstKey = array_key_first($sizeQty);
                                $sizeKeyData = strtoupper(trim($sizeFirstKey));

                                if (strpos($sizeKeyData, 'PETITE') !== false) {
                                    $group = 'PETITE';
                                }
                                elseif (preg_match('/TALL$/', $sizeKeyData)) {
                                    $group = 'TALL';
                                }
                                elseif (preg_match('/^\d+\s*[W]\s*\/\s*\d+$/i', $sizeKeyData)) {
                                    $group = 'PLUS';
                                }
                                elseif (preg_match('/(W|X)$/', $sizeKeyData)) {
                                    $group = 'PLUS';
                                }
                                else {
                                    $group = 'MISSY';
                                }

                                $summeryValue[] = [
                                    'po_no' => $po,
                                    'order_id' => $request->order_id,
                                    'po_delivery_country' => $countryId,
                                    'po_ex_fty' => $exFactory,
                                    'country_address' => $countryName,
                                    'color' => $color,
                                    'clr_id' => $colorId,
                                    'others' => $others,
                                    'size_qty' => $sizeQty,
                                    'vendor_code' => '764761',
                                    'po_type' => $group,
                                    'season_code' => $request->season_code??'',
                                    'ship_mode' => $ship_mode,
                                    'inco_term' => $inco_term,
                                    'buyer_contract' => $buyer_contract,
                                    'rfid_requirement' => $rfid_requirement
                                ];

                                $sizeQty = [];
                                unset($color);
                            }
                        }
                    }
                }
                $itemCheckKey = array_search('Item #', $row);
                $packItemCheckKey = array_search('Pack Item #', $row);
                // if ($row[1] == 'Item #' || $row[1] == 'Pack Item #' || $row[0] == 'Item #' || $row[0] == 'Pack Item #') {
                if($itemCheckKey !== false || $packItemCheckKey !== false) {
                    $styleKey = array_search('PPK #', $row);
                    $qtyKey = array_search('Ext Order Qty', $row);
                    if($qtyKey == false){
                        $qtyKey = array_search('Order Qty', $row);
                    }

                    $colorKey = array_search('Comp Color Desc', $row);
                    if($colorKey == false){
                        $colorKey = array_search('Color Desc', $row);
                    }

                    if ($row[1] == 'Pack Item #' || $row[0] == 'Pack Item #' || $row[1] == 'Item #') {
                        $sizeQtyFlag = 1;
                    } else {
                        $sizeQtyFlag = 0;
                    }
                    if ($row[1] == 'Item #' || $row[1] == 'Pack Item #') {
                        $itemFlag = 1;
                    } else if ($row[0] == 'Item #' || $row[0] == 'Pack Item #') {
                        $itemFlag = 2;
                    }
                    $compSizeKey = array_search('Comp Size Desc', $row);
                    $sizeKey = array_search('Size Desc', $row);
                    // rfid check
                    $rfidCheck = preg_grep('/^TSN#\s.*/', $row);
                    $rfidKey = key($rfidCheck)??array_search('TSN#||Hanger#||Hanger Type||RFID', $row);
                }
                $colorWise[] = $row;
            }
            $multiPo[] = $colorWise;
        }
        if (count($summeryValue) == 0) {
            $resultData['type'] = 'error';
            $resultData['message'] = $request->style . ' Style Size Not Found!';;
            return $resultData;
        }
        // dd($summeryValue);
        $summeryValue = collect($summeryValue)->map(function($q){
            $q['po_group'] = $q['po_no'].'-'.$q['po_delivery_country'].'-'.$q['clr_id'];
            return $q;
        })->groupBy('po_group', true)->map(function($p){
            $x = [];
            $x = $p->first();
            $sizeGroup = [];
            foreach ($p as $value) {
                foreach ($value['size_qty'] as $key => $z) {
                    $oQty = $sizeGroup[$key]??0;
                    $sizeGroup[$key] = $oQty+$z;
                }
            }
            $x['size_qty'] = $sizeGroup;
            unset($x['po_group']);
            return $x;
        })->values()->all();
        // dd($summeryValue);
        // if((int)$totalPoQty != (int)$request->order_qty){
        //     $resultData['type'] = 'error';
        //     $resultData['message'] = 'Order Quantity: '. $request->order_qty.'<br> PO Quantity: '. $totalPoQty.'<br> The Total Quantity of PO Quantity does not match! <br> Please Update Order Quantity!';
        //     return $resultData;
        // }
        $input = $request->all();
        // purchase order file
        $fname = $summeryValue[0]['po_no'] . ',' . end($summeryValue)['po_no']. uniqid() . '-size-color-breakdown.' . pathinfo($request->file("size_color_file")->getClientOriginalName(), PATHINFO_EXTENSION);
        $input['files']['size color breakdown'] = $this->fileSore($request->file('size_color_file'), $fname);

        $dataFormat['input'] = $input;
        // order wise bom & costing info
        $otherInfo = $this->getOrderWiseBomNConstingInfo($request->order_id);
        $resultData['type'] = 'success';

        $totalPO = count($summeryValue);

        for ($i = 0; $i < $totalPO; $i++) {
            if (!isset($summeryValue[$i]['size_qty']) || count($summeryValue[$i]['size_qty']) == 0) {
                $resultData['type'] = 'error';
                $resultData['message'][] = $summeryValue[$i]['po_no'] . ' size qty not found!';
                continue;
            }
            $dataFormat['summery'] = $summeryValue[$i];
            $dataFormat['value'] = $summeryValue[$i]['size_qty'];
            $result = $this->po->poAutoInsert($dataFormat, $otherInfo);

            if ($result['type'] == 'error') {
                $resultData['type'] = 'error';
                $resultData['message'][] = $result['message'];
            }
        }

        return $resultData;
    }

    /**
     * @return G-star
     */

    public function gstarSizeBreakDownFormat($pages, $request)
    {
        $getColor = collect(material_color_by_id())->pluck('clr_id', 'clr_name');
        $getCountry = collect(country_by_id())->pluck('cnt_id', 'cnt_code');
        $multiPo = [];
        $summeryValue = [];
        $totalPoQty = 0;
        foreach ($pages as $key => $sheets) {
            $sheetFlag = 0;
            $colorWise = [];
            $multiSheets = array_filter($sheets);
            $rowKey = 0;
            $itemFlag = 0;
            foreach ($multiSheets as $key => $row) {
                if (!empty(array_intersect(['Plant', 'St.Loc.', 'PO number', 'Material', 'Style', 'PO Ex.Fatc.Date', 'QTY - PCS'], $row))) {
                    $rowKey = $key;
                    $itemFlag = 1;
                    break;
                }

            }
            if ($itemFlag == 1) {

                $sheetHead = $multiSheets[$rowKey];
                $sheetHead = array_filter(array_map('trim', $sheetHead));

                $materialHeadKey = array_search('Material', $sheetHead);

                $sheetData = array_slice($multiSheets, $rowKey + 1);
                $sheetData = collect($sheetData)->where($materialHeadKey, $request->style);
                $headFlag = 0;
                if (count($sheetData) > 0) {

                    $plantKey = array_search('Plant', $sheetHead);

                    $styleLocKey = array_search('St.Loc.', $sheetHead);
                    $poKey = array_search('PO number', $sheetHead);
                    $materialKey = array_search('Material', $sheetHead);
                    $exFacKey = array_search('PO Ex.Fatc.Date', $sheetHead);
                    $colorKey = array_search('Color', $sheetHead);
                    $colorTexKey = array_search('Color text', $sheetHead);
                    $qtyKey = array_search('QTY - PCS', $sheetHead);
                    if ($qtyKey == false) {
                        $qtyKey = array_search('QTY – PCS', $sheetHead);
                    }
                    $waistKey = array_search('Waist', $sheetHead);
                    $lenghtKey = array_search('Lenght', $sheetHead) ?? '';
                    $reCycleKey = array_search('Pre Recycled', $sheetHead);
                    $sizeKey = array_search('Size', $sheetHead);
                    $incoKey = array_search('Inco', $sheetHead);
                    $rfidKey = array_search('Ean Code', $sheetHead);
                    $sellingKey = array_search('Net Price', $sheetHead);

                    if ($plantKey == false) {
                        $msg = 'Plant';
                        $headFlag = 1;
                    }

                    if ($styleLocKey == false) {
                        $msg = 'St.Loc.';
                        $headFlag = 1;
                    }

                    if ($poKey == false) {
                        $msg = 'PO number';
                        $headFlag = 1;
                    }

                    if ($materialKey == false) {
                        $msg = 'Material';
                        $headFlag = 1;
                    }

                    if ($exFacKey == false) {
                        $msg = 'PO Ex.Fatc.Date';
                        $headFlag = 1;
                    }

                    if ($colorKey == false) {
                        $msg = 'Color';
                        $headFlag = 1;
                    }

                    if ($colorTexKey == false) {
                        $msg = 'Color text';
                        $headFlag = 1;
                    }

                    if ($qtyKey == false) {
                        $msg = 'QTY - PCS';
                        $headFlag = 1;
                    }

                    if ($waistKey == false) {
                        $msg = 'Waist';
                        $headFlag = 1;
                    }

                    if ($lenghtKey == false) {
                        $msg = 'Lenght';
                        $headFlag = 1;
                    }

                    if ($headFlag == 1) {
                        $sheetFlag = 1;
                        $sheetErMes = $msg . ' Headline not found!';
                    }
                    if ($headFlag == 0) {
                        // Material wise group by
                        // $sheetGroupData = collect($sheetData)->groupBy($materialKey, true);
                        $sheetGroupData = collect($sheetData)->groupBy(function($item, $key)use($materialKey, $poKey){
                            return $item[$materialKey]."-".$item[$poKey];
                        });

                        $summeryValue = [];
                        foreach ($sheetGroupData as $mkey => $materialData) {

                            if (count($materialData) > 0) {
                                $sizeQty = [];
                                foreach ($materialData as $key => $value) {
                                    if ($sizeKey == false) {
                                        if ($lenghtKey == '' || $lenghtKey == false || $value[$lenghtKey] == '') {
                                            $key = $value[$waistKey];
                                        } else {
                                            $key = $value[$waistKey] . 'x' . $value[$lenghtKey];
                                        }
                                    } else {
                                        $key = $value[$sizeKey];
                                    }
                                    $qty = $value[$qtyKey];
                                    $totalPoQty += $value[$qtyKey];
                                    $sizeQty[$key] = $qty;
                                }

                                $po = $value[$poKey];
                                $countryName = $value[$plantKey];
                                $countryId = $getCountry[$countryName] ?? '';
                                if ($countryId == '') {
                                    $countryId = $this->po->insertCountry($countryName, $countryName);
                                    $getCountry = collect(country_by_id())->pluck('cnt_id', 'cnt_code');
                                }

                                $variantDate = $value[$exFacKey];
                                if(is_numeric($variantDate)){
                                    $UNIX_DATE = (($variantDate - 25569) * 86400);
                                    $exFactory = date("Y-m-d", $UNIX_DATE);
                                }else{
                                    $exFactory = date("Y-m-d", strtotime($variantDate));
                                }

                                $color = $value[$colorKey];
                                $color = $color.'-'.$value[$colorTexKey];
                                $colorId = $getColor[$color] ?? '';
                                if ($colorId == '') {
                                    $colorId = $this->po->insertColor($color);
                                    $getColor = collect(material_color_by_id())->pluck('clr_id', 'clr_name');
                                }
                                $remarks = $mkey . ' (' . $value[$colorTexKey] . ')';
                                $others = $value[$plantKey];
                                $rfid = $value[$rfidKey]??'';
                                $inco_term = $value[$incoKey]??'';
                                if($value[$styleLocKey] == '0010'){
                                    $ship_mode = 'Sea';
                                }elseif($value[$styleLocKey] == '0060'){
                                    $ship_mode = 'Hub';
                                }else{
                                    $ship_mode = $value[$styleLocKey];
                                }
                                if ($reCycleKey == false) {
                                    $reCycle = 0;
                                }else{
                                    $reCycle = isset($value[$reCycleKey]) && $value[$reCycleKey] != ''?1:0;
                                }
                                // selling price 
                                if ($sellingKey != false) {
                                    $selling_fob = $value[$sellingKey]??'';
                                }else{
                                    $selling_fob = '';
                                }
                                if (count($sizeQty) > 0) {
                                    $summeryValue[] = [
                                        'po_no' => $value[$poKey],
                                        'order_id' => $request->order_id,
                                        'po_delivery_country' => $countryId,
                                        'po_ex_fty' => $exFactory,
                                        'country_address' => $countryName . ', ' . $value[$styleLocKey],
                                        'color' => $color,
                                        'clr_id' => $colorId,
                                        'others' => $others,
                                        'remarks' => $remarks,
                                        'size_qty' => $sizeQty,
                                        'vendor_code' => 1017864,
                                        'rfid_requirement' => $rfid,
                                        'inco_term' => $inco_term,
                                        'ship_mode' => $ship_mode,
                                        'season_code' => $request->season_code??'',
                                        're_cycle_flag' => $reCycle??0,
                                        'selling_fob' => $selling_fob
                                    ];
                                }

                            }
                        }
                    }

                } else if(count($summeryValue) == 0){
                    $sheetFlag = 1;
                    $sheetErMes = $request->style . ' Style Size Group Not Found!';
                }
            }

        }
        if ($sheetFlag == 1) {
            $resultData['type'] = 'error';
            $resultData['message'] = $sheetErMes;
            return $resultData;
        }

        // check size qty

        if (count($summeryValue) == 0) {
            $resultData['type'] = 'error';
            $resultData['message'] = 'Size not found!';
            return $resultData;
        }
        // dd($summeryValue);
        if($summeryValue[0]['po_no'] == ''){
            $resultData['type'] = 'error';
            $resultData['message'] = "PO number not null, please check and try again";
            return $resultData;
        }
        // if((int)$totalPoQty != (int)$request->order_qty){
        //     $resultData['type'] = 'error';
        //     $resultData['message'] = 'Order Quantity: '. $request->order_qty.'<br> PO Quantity: '. $totalPoQty.'<br> The Total Quantity of PO Quantity does not match! <br> Please Update Order Quantity!';
        //     return $resultData;
        // }
        $input = $request->all();
        // purchase order file
        $fname = $summeryValue[0]['po_no'] . ',' . end($summeryValue)['po_no'].uniqid() . '-size-color-breakdown.' . pathinfo($request->file("size_color_file")->getClientOriginalName(), PATHINFO_EXTENSION);
        $input['files']['size color breakdown'] = $this->fileSore($request->file('size_color_file'), $fname);

        $dataFormat['input'] = $input;
        // order wise bom & costing info
        $otherInfo = $this->getOrderWiseBomNConstingInfo($request->order_id);
        $resultData['type'] = 'success';

        $totalPO = count($summeryValue);

        for ($i = 0; $i < $totalPO; $i++) {
            if (!isset($summeryValue[$i]['size_qty']) || count($summeryValue[$i]['size_qty']) == 0) {
                $resultData['type'] = 'error';
                $resultData['message'][] = $summeryValue[$i]['po_no'] . ' size qty not found!';
                continue;
            }
            $dataFormat['summery'] = $summeryValue[$i];
            $dataFormat['value'] = $summeryValue[$i]['size_qty'];
            $result = $this->po->poAutoInsert($dataFormat, $otherInfo);

            if ($result['type'] == 'error') {
                $resultData['type'] = 'error';
                $resultData['message'][] = $result['message'];
            }
        }

        return $resultData;
    }

    /**
     * @return Benetton
     */

    public function benettonSizeBreakDownFormat($pages, $request)
    {
        $getColor = collect(material_color_by_id())->pluck('clr_id', 'clr_name');
        $getCountry = collect(country_by_id())->pluck('cnt_id', 'cnt_code');
        $multiPo = [];
        $summeryValue = [];
        $totalPoQty = 0;
        $orderMonthYear = date('Y-m', strtotime($request->month_year.'-01'));
        $startDate = date('Y-m-d', strtotime($request->month_year.'-01'));
        $endDate = date('Y-m-t', strtotime($startDate));
        foreach ($pages as $key => $sheets) {
            $sheetFlag = 0;
            $colorWise = [];
            $multiSheets = array_filter($sheets);
            $arrayData = [];
            foreach ($multiSheets as $key => $row) {
                $arrayData[] = array_map('trim', $row);
            }
            $rowKey = 0;
            $itemFlag = 0;
            foreach ($arrayData as $key => $row) {
                if (!empty(array_intersect(['Hq PO Number', 'JobOrder Number', 'JobOrder Type', 'Style Code', 'Requested DD', 'Color', 'Size', 'Qty Details', 'Price'], $row))) {
                    $rowKey = $key;
                    $itemFlag = 1;
                    break;
                }

            }
            if ($itemFlag == 1) {
                $sheetHead = $arrayData[$rowKey];
                $sheetHead = array_filter(array_map('trim', $sheetHead));
                $stlKey = array_search('Style Code', $sheetHead);
                $typeKey = array_search('JobOrder Type', $sheetHead);
                $sheetData = array_slice($arrayData, $rowKey + 1);
                $sheetData = collect($sheetData)->where($stlKey, $request->style)->where($typeKey, 'R-REGULAR');
                // dd($sheetData);
                $headFlag = 0;
                if (count($sheetData) > 0) {
                    $poKey = array_search('Hq PO Number', $sheetHead);
                    $remarksKey = array_search('JobOrder Number', $sheetHead);
                    $exFacKey = array_search('Requested DD', $sheetHead);
                    $cntDesKey = array_search('Destination', $sheetHead);
                    $colorKey = array_search('Color', $sheetHead);
                    $sizeKey = array_search('Size', $sheetHead);
                    $qtyKey = array_search('Qty Details', $sheetHead);
                    $priceKey = array_search('Price', $sheetHead);
                    $cntKey = array_search('Country', $sheetHead);
                    $vendorKey = array_search('Vendor Code', $sheetHead);
                    $shipKey = array_search('Ship Mode', $sheetHead);
                    $incoKey = array_search('Inco Term', $sheetHead);

                    if ($stlKey == false) {
                        $msg = 'Style Code';
                        $headFlag = 1;
                    }
                    if ($typeKey == false) {
                        $msg = 'JobOrder Type';
                        $headFlag = 1;
                    }
                    if ($poKey == false) {
                        $msg = 'Hq PO Number';
                        $headFlag = 1;
                    }
                    if ($remarksKey == false) {
                        $msg = 'JobOrder Number';
                        $headFlag = 1;
                    }
                    if ($exFacKey == false) {
                        $msg = 'Requested DD';
                        $headFlag = 1;
                    }
                    if ($cntDesKey == false) {
                        $msg = 'Destination';
                        $headFlag = 1;
                    }
                    if ($colorKey == false) {
                        $msg = 'Color';
                        $headFlag = 1;
                    }
                    if ($qtyKey == false) {
                        $msg = 'Qty Details';
                        $headFlag = 1;
                    }
                    if ($priceKey == false) {
                        $msg = 'Price';
                        $headFlag = 1;
                    }
                    if ($cntKey == false) {
                        $msg = 'Country';
                        $headFlag = 1;
                    }
                    if ($vendorKey == false) {
                        $msg = 'Vendor Code';
                        $headFlag = 1;
                    }
                    if ($shipKey == false) {
                        $msg = 'Ship Mode';
                        $headFlag = 1;
                    }
                    if ($incoKey == false) {
                        $msg = 'Inco Term';
                        $headFlag = 1;
                    }
                    if ($headFlag == 1) {
                        $sheetFlag = 1;
                        $sheetErMes = $msg . ' Headline not found!';
                    }
                    if ($headFlag == 0) {
                        // Material wise group by
                        // $sheetGroupData = collect($sheetData)->groupBy($stlKey, true);
                        $sheetGroupData = collect($sheetData)->groupBy(function($item, $key)use($stlKey, $poKey, $cntKey, $colorKey){
                            return $item[$stlKey]."-".$item[$poKey]."-".$item[$cntKey]."-".$item[$colorKey];
                        });
                        // dd($sheetGroupData);
                        $summeryValue = [];
                        foreach ($sheetGroupData as $mkey => $materialData) {
                            if (count($materialData) > 0) {
                                $sizeQty = [];
                                $poNo = '';
                                $qty = 0;
                                foreach ($materialData as $key => $value) {
                                    // ex-factory
                                    $variantDate = $value[$exFacKey];
                                    if(is_numeric($variantDate)){
                                        $UNIX_DATE = (($variantDate - 25569) * 86400);
                                        $exFactory = date("Y-m-d", $UNIX_DATE);
                                    }else{
                                        $exFactory = date("Y-m-d", strtotime($variantDate));
                                    }
                                    $poMonthYear = date('Y-m', strtotime($exFactory.'-01'));
                                    
                                    // dd($poMonthYear, $request->month_year);
                                    if($poMonthYear == $orderMonthYear){
                                        $key = $value[$sizeKey];
                                        $qty = $value[$qtyKey];
                                        $totalPoQty += $value[$qtyKey];
                                        if(isset($sizeQty[$key])){
                                            $sizeQty[$key] += $qty??0;
                                        }else{
                                            $sizeQty[$key] = $qty;
                                        }
                                        if($poNo == ''){
                                            $poNo = $value[$poKey];
                                            $countryName = $value[$cntKey];
                                            $countryId = $getCountry[$countryName] ?? '';
                                            if ($countryId == '') {
                                                $countryId = $this->po->insertCountry($countryName, $countryName);
                                                $getCountry = collect(country_by_id())->pluck('cnt_id', 'cnt_code');
                                            }

                                            $color = $value[$colorKey];
                                            $colorId = $getColor[$color] ?? '';
                                            if ($colorId == '') {
                                                $colorId = $this->po->insertColor($color);
                                                $getColor = collect(material_color_by_id())->pluck('clr_id', 'clr_name');
                                            }
                                            $ctnAdd = $value[$cntDesKey]??'';
                                            $vendorCode = $value[$vendorKey]??'';
                                            $remarks = $value[$remarksKey]??'';
                                            $others = $value[$remarksKey]??'';
                                            $inco_term = $value[$incoKey]??'';
                                            $ship_mode = $value[$shipKey]??'';
                                            $selling_fob = $value[$priceKey]??'';
                                        }
                                    }
                                }
                                if (count($sizeQty) > 0 && $poNo != '') {
                                    $summeryValue[] = [
                                        'po_no' => $poNo,
                                        'order_id' => $request->order_id,
                                        'po_delivery_country' => $countryId,
                                        'po_ex_fty' => $exFactory,
                                        'country_address' => $ctnAdd,
                                        'color' => $color,
                                        'clr_id' => $colorId,
                                        'others' => $others,
                                        'remarks' => $remarks,
                                        'size_qty' => $sizeQty,
                                        'vendor_code' => $vendorCode,
                                        'rfid_requirement' => '',
                                        'inco_term' => $inco_term,
                                        'ship_mode' => $ship_mode,
                                        'season_code' => $request->season_code??'',
                                        're_cycle_flag' => 0,
                                        'selling_fob' => $selling_fob
                                    ];
                                    $sizeQty = [];
                                    $poNo = '';
                                    $qty = 0;
                                }
                            }
                        }
                    }

                } else if(count($summeryValue) == 0){
                    $sheetFlag = 1;
                    $sheetErMes = $request->style . ' Style Size Group Not Found!';
                }
            }
        }
        if ($sheetFlag == 1) {
            $resultData['type'] = 'error';
            $resultData['message'] = $sheetErMes;
            return $resultData;
        }

        // check size qty
        if (count($summeryValue) == 0) {
            $resultData['type'] = 'error';
            $resultData['message'] = 'Size not found!';
            return $resultData;
        }
        if($summeryValue[0]['po_no'] == ''){
            $resultData['type'] = 'error';
            $resultData['message'] = "PO number not null, please check and try again";
            return $resultData;
        }
        $input = $request->all();
        // purchase order file
        $fname = $summeryValue[0]['po_no'] . ',' . end($summeryValue)['po_no']. uniqid() . '-size-color-breakdown.' . pathinfo($request->file("size_color_file")->getClientOriginalName(), PATHINFO_EXTENSION);
        $input['files']['size color breakdown'] = $this->fileSore($request->file('size_color_file'), $fname);

        $dataFormat['input'] = $input;
        // order wise bom & costing info
        $otherInfo = $this->getOrderWiseBomNConstingInfo($request->order_id);
        $resultData['type'] = 'success';

        $totalPO = count($summeryValue);

        for ($i = 0; $i < $totalPO; $i++) {
            if (!isset($summeryValue[$i]['size_qty']) || count($summeryValue[$i]['size_qty']) == 0) {
                $resultData['type'] = 'error';
                $resultData['message'][] = $summeryValue[$i]['po_no'] . ' size qty not found!';
                continue;
            }
            $dataFormat['summery'] = $summeryValue[$i];
            $dataFormat['value'] = $summeryValue[$i]['size_qty'];
            $result = $this->po->poAutoInsert($dataFormat, $otherInfo);

            if ($result['type'] == 'error') {
                $resultData['type'] = 'error';
                $resultData['message'][] = $result['message'];
            }
        }

        return $resultData;
    }

    public function getHnmExFactory($request)
    {
        $data = [];
        if ($request->file('purchase_order_file')) {
            $parser = new \Smalot\PdfParser\Parser();
            $pdf = $parser->parseFile($request->file('purchase_order_file'));
            $pages = $pdf->getPages();
            foreach ($pages as $page) {
                $v = $page->getText();
                if (strpos($v, '% Total Qty') !== false) {
                    $deliveryExport = explode('% Total Qty', $v);

                    $timeDelivery = substr($deliveryExport[1], 0, strpos($deliveryExport[1], "Total:"));

                    preg_match_all("/\d+(.*),[ ]\d{4}/", $timeDelivery, $plannedDates);
                    $exFactDates = $plannedDates[0];
                    $checkDate = preg_replace('/([\t\n\r\0\x0B\xc2\xa0])/', '', $timeDelivery);

                    if ($checkDate == null) {
                        $timeDelivery = substr($deliveryExport[0], 0, strpos($deliveryExport[0], "Invoice Average Price"));
                        $timeDelivery = preg_replace('/([\t])/', '¿', $timeDelivery);
                        $timeDelivery = str_replace(',¿ ', ', ', $timeDelivery);
                        $timeDelivery = preg_replace("/(¿)/", "\t", $timeDelivery);
                        preg_match_all("/\d+(.*),[ ]\d{4}/", $timeDelivery, $plannedDates);
                        $exFactDates = $plannedDates[0];

                    }

                    $totalExFact = count($exFactDates);
                    // country code
                    for ($i = 0; $i < $totalExFact; $i++) {
                        $value = $exFactDates[$i];
                        // $value = str_replace(str_split('\\/:,*?"<>|+-'), '', $value);
                        $valueDate = str_replace(',', '', $value);
                        $exDate = date('Y-m-d', strtotime($valueDate));
                        $dateExport = explode($value, $timeDelivery);
                        $length = $i + 1;
                        if ($length < $totalExFact) {
                            $endPosition = strpos($dateExport[1], $exFactDates[$i + 1]);
                        } else {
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
                            if (count($value) > 1) {
                                $value = $value[1];
                            } else {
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

    // ovs format
    public function ovsSizeBreakDownFormat($texts, $request)
    {
        $summary = $this->ovsMainSummary($texts, $request);
        // dd($summary);
        $getColor = collect(material_color_by_id())->pluck('clr_id', 'clr_name');
        $getCountry = collect(country_by_id())->pluck('cnt_id', 'cnt_code');
        if($request->style == $summary['po_no']){

        }
        $pageData = [];
        $pages = explode('HEADING :', $texts);
        if(count($pages) > 1){
            unset($pages[0]);
        }
        $data_result = [];
        // dd($pages);
        $pageType = 'OVS';
        if(strpos($texts, 'UPIM') !== false){
            $pageType = 'UPIM';
        }
        // size key
        $sizeKey = [];
        if(strpos($texts, 'Item Code') !== false){
            //$itemCodeSec = explode("Item Code", $texts);
            $itemCodeSec = preg_split('/Item Code|Item\nCode?/', $texts);
            if(isset($itemCodeSec[1]) && strpos($texts, 'Total') !== false){
                $sizeKeySec = substr($itemCodeSec[1], 0, strpos($itemCodeSec[1], "Total"));
                $spacekeyword = ' ';
                $sizeKeySec = preg_replace("/($spacekeyword)/i", "\n", $sizeKeySec);
                $sizeKey = preg_split('/\n|\t\n|\r\n?/', $sizeKeySec);
                $sizeKey = array_values(array_filter($sizeKey));
                // $sizeKey = array_values(array_filter(explode("\r\n", $sizeKeySec)));
            }
        }
        // dd($sizeKey);
        $oldCnt = [];
        $i = 0;
        foreach ($pages as $pageMul) {
            // $pageMul = $pages[1];
            $deapPage = explode('Page ', $pageMul);
            foreach ($deapPage as $key => $page) {
                $page = str_replace('Buying O ce: OVS BD', '', $page);
                // $page = $deapPage[2];
                // dd($page);
                if(strpos($page, 'Printed By:') === false || strpos($page, 'Delivery/color') === false){
                    continue;
                }
                
                // get Country
                $summaryAddress = '';
                if($pageType == 'UPIM'){
                    $countryEx = explode('UPIM', $page);
                    if(!isset($countryEx[1])){
                        $summaryAddress = $getCnt['country_address']??'UPIM';
                    }
                }

                $getCnt = $this->ovsSummaryCountry($page, $getCountry, $summaryAddress, $pageType, $oldCnt);
                $oldCnt = $getCnt;
                $summary['country_address'] = $getCnt['country_address'];
                $summary['po_delivery_country'] = $getCnt['country_id'];
                // get all color section
                $colors = $this->ovsSummaryColor($page, $summary['clr_codes'], $summary['po_colors']);
                // dd($colors);
                // shipment date
                $shipEx = explode('Shipment Date', $page);
                if(count($shipEx) > 1){
                    unset($shipEx[0]);
                }

                $shipments = [];
                /*foreach ($shipEx as $key => $ship) {
                    if(strpos($ship, $summary['ship_mode']) !== false){
                        $shipRef = explode($summary['ship_mode'], $ship);
                        if(count($shipRef) > 1){
                            unset($shipRef[0]);
                        }
                        $shipRef = preg_split('/\n|\t\n|\r\n?/', $shipRef[1]);
                        $shipRef = array_values(array_filter($shipRef))[0];
                    }else{
                        $shipRef = substr($ship, 0, strpos($ship, "Original Ship Date"));
                    }
                    $shipDate = date('Y-m-d', strtotime(trim($shipRef)));
                    $shipments[] = $shipDate;
                }*/
                foreach ($shipEx as $key => $ship) {
                    if(strpos($ship, $summary['ship_mode']) !== false || strpos(strtolower($getCnt['country_address']), 'india') !== false){
                        if(strpos(strtolower($getCnt['country_address']), 'india') !== false && strpos($ship, $summary['ship_mode']) == false){
                            $summary['ship_mode'] = 'TRUCK';
                        }
                        $shipRef = explode($summary['ship_mode'], $ship);
                        if(count($shipRef) > 1){
                            unset($shipRef[0]);
                        }
                        $shipRef = preg_split('/\n|\t\n|\r\n?/', $shipRef[1]);
                        $shipRef = array_values(array_filter($shipRef))[0];
                    }else{
                        $shipRef = substr($ship, 0, strpos($ship, "Original Ship Date"));
                    }
                    $shipDate = date('Y-m-d', strtotime(trim($shipRef)));
                    $shipments[] = $shipDate;
                }
                
                // get data
                if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
                    $pageRep = str_replace("\r\n", "\n", $page);
                    $dExp = explode("\n".'In Store Date ', $pageRep);
                    // $dExp = explode("\n".'In Store Date ', $page);
                    if(!isset($dExp[1])){
                        // dd('error');
                        continue;
                    }
                    $getData = $dExp[1];
                    // dump($getData);
                    $getData = substr($getData, 0, strpos($getData, "Printed By"));
                } else {
                    $pageRep = str_replace("\r\n", "\n", $page);
                    $dExp = explode('Year Period: ', $pageRep);
                    if(!isset($dExp[1])){
                        // dd('error');
                        continue;
                    }
                    $getData = $dExp[1];
                }
                $getData = preg_split('/\n|\t\n|\r\n?/', $getData);
                $getData = array_values(array_filter($getData, 'strlen'));
                array_shift($getData);
                if($getData[0] == 'TOTAL'){
                    array_shift($getData);
                }
                $getData = implode("\n", $getData);
                $spacekeyword = ' ';
                $getData = preg_replace("/($spacekeyword)/i", "\n", $getData);
                $keyword = 'Qty';
                $getData = preg_replace("/($keyword)/i", '', $getData);
                $getDEx = array_values(array_filter(explode("\n", $getData), 'strlen'));
                // dd($getDEx);
                // single letter issue
                if(count(array_intersect($getDEx, ['XS', 'S', 'X', 'XX', 'M', 'L', 'XL'])) > 0){
                    $numbers = preg_replace('/[^0-9]/', '', $getDEx);
                    $letters = preg_replace('/[^a-zA-Z]/', '', $getDEx);
                    $letter_size = array_values(array_filter($letters, 'strlen'));
                    $number_qty = array_values(array_filter($numbers, 'strlen'));
                    // dd($letter_size, $number_qty);
                    $letterKey = count($letter_size);
                    $number_qty = array_slice($number_qty, 0, $letterKey, true);
                    $key = array_search ('Total', $letter_size);
                    $divKey = $key+1;
                    $letter_size = array_chunk($letter_size, $divKey);
                    $number_qty = array_chunk($number_qty, $divKey);
                    $dataKeyValue = [];
                    for ($j=0; $j < count($letter_size); $j++) { 
                        $var[0] = $letter_size[$j];
                        $var[1] = $number_qty[$j];
                        if(count($dataKeyValue) == 0){
                            $dataKeyValue[] = $var;
                        }else{
                            array_push($dataKeyValue, $var);
                        }
                    }
                }else{
                    $getDEx = array_values(array_map('trim', $getDEx));
                    
                    $key = array_search ('Total', $getDEx);
                    $divKey = $key+1;
                    // dd($getDEx, $divKey);
                    $dataChunk = array_chunk($getDEx, $divKey);
                    if(count($dataChunk) % 2 != 0){
                        array_pop($dataChunk);
                    }
                    $dataKeyValue = array_chunk($dataChunk, 2);
                    if(isset($dataChunk[1])){
                        if(count($dataChunk[0]) != count($dataChunk[1])){
                            if(!is_numeric($getDEx[0])){
                                $letters = array();
                                $numbers = array();
                                foreach($getDEx as $element){
                                    if(is_numeric($element)){
                                        $numbers[] = $element;
                                    }else{
                                        $letters[] = $element;
                                    }
                                }
                                $letterKey = count($letters);
                                $numbers = array_slice($numbers, 0, $letterKey, true);
                                // $getNewDEx = array_merge($letters, $numbers);
                                $skey = array_search('Total', $letters);
                                $sKey = $skey+1;
                                $letterChunk = array_chunk($letters, $sKey);
                                $numberChunk = array_chunk($numbers, $sKey);
                                
                                $dataKeyValue = [];
                                for ($sk=0; $sk < count($letterChunk); $sk++) { 
                                    $dataKeyValue[$sk][] = $letterChunk[$sk];
                                    $dataKeyValue[$sk][] = $numberChunk[$sk];
                                }
                            }
                        }
                    }
                    
                    if($i > 0){
                        $sizeKey = array_keys($res);
                        array_push($sizeKey, 'Total');
                        $sizeKey = str_replace('/', '-', $sizeKey);
                        if(count($sizeKey) != count($dataChunk[0])){
                            $letter_size = [];
                            $number_qty = [];
                            // dd($getDEx);
                            $letInx = 0;
                            foreach ($getDEx as $key => $de) {
                                if(in_array($de, $sizeKey)){
                                    ++$letInx;
                                    $letter_size[] = $de;
                                }else{
                                    if($letInx > 0){
                                        $number_qty[] = $de;
                                        --$letInx;
                                    }
                                }
                            }
                            $letterKey = count($letter_size);
                            $number_qty = array_slice($number_qty, 0, $letterKey, true);
                            $key = array_search ('Total', $letter_size);
                            $divKey = $key+1;
                            $letter_size = array_chunk($letter_size, $divKey);
                            $number_qty = array_chunk($number_qty, $divKey);
                            $dataKeyValue = [];
                            for ($j=0; $j < count($letter_size); $j++) { 
                                $var[0] = $letter_size[$j];
                                $var[1] = $number_qty[$j];
                                if(count($dataKeyValue) == 0){
                                    $dataKeyValue[] = $var;
                                }else{
                                    array_push($dataKeyValue, $var);
                                }
                            }
                        }
                    }
                }
                
                foreach ($dataKeyValue as $key => $keyValueChunk) {
                    $keyValueChunk = array_values($keyValueChunk);
                    array_pop($keyValueChunk[0]);
                    array_pop($keyValueChunk[1]);
                    // str_replace('-', '/', $str);
                    $keyValueChunk[0] = str_replace('-', '/', $keyValueChunk[0]);
                    $res = array_combine($keyValueChunk[0], $keyValueChunk[1]);
                    $clr = $colors[$key];
                    $summary['color'] = $clr;
                    $colorId = $getColor[$clr] ?? '';
                    if ($colorId == '') {
                        $colorId = $this->po->insertColor($clr);
                        $getColor = collect(material_color_by_id())->pluck('clr_id', 'clr_name');
                    }
                    $summary['clr_id'] = $colorId;
                    $exFac = $shipments[$key];
                    // $summary['po_ex_fty'] = $exFac; // po file wise ex date
                    $summary['po_ex_fty'] = $request->order_delivery_date;
                    $data_result[] = [
                        'summery' => $summary,
                        'value' => $res
                    ];
                    ++$i;
                }
            }
        }
        // dd($data_result);
        if (count($data_result) == 0) {
            $resultData['type'] = 'error';
            $resultData['message'] = $request->style . ' Style Size Not Found!';;
            return $resultData;
        }
        $fname = $data_result[0]['summery']['po_no'].'-'. uniqid().'-size-color-breakdown.' . pathinfo($request->file("size_color_file")->getClientOriginalName(), PATHINFO_EXTENSION);
        $input['files']['size color breakdown'] = $this->fileSore($request->file('size_color_file'), $fname);

        $dataFormat['input'] = $input;
        // order wise bom & costing info
        $otherInfo = $this->getOrderWiseBomNConstingInfo($request->order_id);
        $resultData['type'] = 'success';

        $totalPO = count($data_result);

        for ($i = 0; $i < $totalPO; $i++) {
            if (!isset($data_result[$i]['value']) || count($data_result[$i]['value']) == 0) {
                $resultData['type'] = 'error';
                $resultData['message'][] = $data_result[$i]['po_no'] . ' size qty not found!';
                continue;
            }
            $dataFormat['summery'] = $data_result[$i]['summery'];
            if(isset($dataFormat['summery']['clr_codes'])){
                unset($dataFormat['summery']['clr_codes']);
            }
            if(isset($dataFormat['summery']['po_colors'])){
                unset($dataFormat['summery']['po_colors']);
            }
            $dataFormat['value'] = $data_result[$i]['value'];
            $result = $this->po->poAutoInsert($dataFormat, $otherInfo);

            if ($result['type'] == 'error') {
                $resultData['type'] = 'error';
                $resultData['message'][] = $result['message'];
            }
        }

        return $resultData;
    }

    // centric format
    public function centricSizeBreakDownFormat($texts, $request, $resquestFile = null, $resquestType=null)
    {
        // dd($request);
        if($resquestFile != null) {
            $file = $resquestFile;
        } else {
            $file = $request->file('size_color_file');
        }
        $filePath = $file->getRealPath();

        $scriptPath = base_path('scripts/po_file/centric_format.py');
        $pythonPath = base_path('venv/bin/python'); // or just 'python3' if using system Python

        $process = new Process([
            $pythonPath,
            $scriptPath,
            $filePath
        ]);

        $process->run();
        // dd($process->getOutput());
        if (!$process->isSuccessful()) {
            throw new ProcessFailedException($process);
        }
        // dd(json_decode($process->getOutput(), true));
        // process country and country address
        $country = null;
        $countryId = null;
        $countryAddress = null;

        $textsCountry = preg_replace('/\r\n|\r|\n/', "\n", $texts);

        // Regex pattern to match 'Dynamic Distribution Services' across up to 3 lines
        $pattern = '/Dynamic\s*(?:\n\s*)?Distribution\s*(?:\n\s*)?Services/i';

        if (preg_match($pattern, $textsCountry)) {
            // Split text after the "Dynamic Distribution Services" header
            $parts = preg_split($pattern, $textsCountry);

            if (isset($parts[1])) {
                $after = trim($parts[1]);

                // Stop if "Sourcing Office Description" appears or after a double new line (empty line)
                $after = preg_split('/Sourcing Office Description|(\n\s*\n)/i', $after)[0];

                // Clean and split lines
                $lines = array_filter(array_map('trim', explode("\n", trim($after))));

                if (!empty($lines)) {
                    // Country = last line
                    $country = end($lines);
                    // Address = everything before that line
                    $addressLines = array_slice($lines, 0, -1);
                    $countryAddress = implode("\n", $addressLines) . "\n" . $country;
                    $countryAddress = preg_replace('/\s+/', ' ', $countryAddress);
                    // country id 
                    $countryId = collect(country_by_id())->where('cnt_name', $country)->pluck('cnt_id')->first() ?? null;
                    if ($countryId == '') {
                        $countryId = $this->po->insertCountry($country, null);
                    }
                }
            }
        }

        $data = json_decode($process->getOutput(), true);
        // dd($data);
        if(count($data['header']) == 0) {
            $resultData['type'] = 'error';
            $resultData['message'] = 'Summary info not found!';
            return $resultData;
        }
        $headerSummary = $data['header'];

        $resultData['type'] = 'success';
        $fname = $headerSummary['po_no'].'-'. uniqid().'-size-color-breakdown.' . pathinfo($request->file("size_color_file")->getClientOriginalName(), PATHINFO_EXTENSION);
        $input['files']['size color breakdown'] = $this->fileSore($request->file('size_color_file'), $fname);
        $dataFormat['input'] = $input;
        $otherInfo = $this->getOrderWiseBomNConstingInfo($request->order_id);

        $totalPO = count($data['lines']);
        $getClr = collect(material_color_by_id())->where('status', 1)->pluck('clr_id', 'clr_name');
        for ($i = 0; $i < $totalPO; $i++) {
            $poData = $data['lines'][$i];
            if (!isset($poData['sizes']) || count($poData['sizes']) == 0) {
                $resultData['type'] = 'error';
                $resultData['message'][] = $data['header']['po_no'] . ' size qty not found!';
                continue;
            }

            // color
            $colorId = $getClr[$poData['material']] ?? '';
            if ($colorId == '') {
                $colorId = $this->po->insertColorWithAddt($poData['material'], $poData['color']);
            }

            $summary = collect($headerSummary)
                ->merge($poData)
                ->except('sizes');
            $summary['clr_id'] = $colorId;
            $summary['selling_fob'] = $poData['unit_price'];

            // size details
            $sizeQty = [];
            $sizeBreakdown = $poData['sizes'];

            foreach ($sizeBreakdown as $size_qty) {
                $sizeExp = explode(' ', $size_qty['size']);
                $size = (isset($sizeExp[1]) && (int)$sizeExp[0] != 0) 
                    ? $sizeExp[0] . 'x' . $sizeExp[1] 
                    : $sizeExp[1] ?? $sizeExp[0]; // Default to first part if only one

                // Set the size and its quantity
                $sizeQty[$size] = $size_qty['qty'] ?? 0;

                // Update selling_fob if needed
                if (!$summary['selling_fob'] && !empty($size_qty['Unit Price'])) {
                    $summary['selling_fob'] = $size_qty['unit_price'];
                }
            }

            $summary['order_id'] = $request->order_id;
            $summary['po_delivery_country'] = $countryId;
            $summary['country_address'] = $countryAddress;
            if($summary['po_ex_fty'] != null) {
                $summary['po_ex_fty'] = date(
                    'Y-m-d',
                    strtotime('-3 days', strtotime($summary['po_ex_fty']))
                );
            }

            $dataFormat['summery'] = $summary;
            
            $dataFormat['value'] = $sizeQty;
            dd($dataFormat);
            $result = $this->po->poAutoInsert($dataFormat, $otherInfo);

            if ($result['type'] == 'error') {
                $resultData['type'] = 'error';
                $resultData['message'][] = $result['message'];
            }
        }

        return $resultData;

        if($resquestType != null) {
            return [
                'type' => 'success',
                'value' => $sizeQty,
                'summary' => $summary,
            ];
        }
        
    }

    public function centricSizeBreakDownFormatSingle($texts, $request, $resquestFile = null, $resquestType=null)
    {
        // dd($request);
        if($resquestFile != null) {
            $file = $resquestFile;
        } else {
            $file = $request->file('size_color_file');
        }
        $filePath = $file->getRealPath();

        $scriptPath = base_path('scripts/po_file/centric_format_old.py');
        $pythonPath = base_path('venv/bin/python'); // or just 'python3' if using system Python

        $process = new Process([
            $pythonPath,
            $scriptPath,
            $filePath
        ]);

        $process->run();
        // dd($process->getOutput());
        if (!$process->isSuccessful()) {
            throw new ProcessFailedException($process);
        }
        // dd(json_decode($process->getOutput(), true));
        // process country and country address
        $country = null;
        $countryId = null;
        $countryAddress = null;

        $textsCountry = preg_replace('/\r\n|\r|\n/', "\n", $texts);

        // Regex pattern to match 'Dynamic Distribution Services' across up to 3 lines
        $pattern = '/Dynamic\s*(?:\n\s*)?Distribution\s*(?:\n\s*)?Services/i';

        if (preg_match($pattern, $textsCountry)) {
            // Split text after the "Dynamic Distribution Services" header
            $parts = preg_split($pattern, $textsCountry);

            if (isset($parts[1])) {
                $after = trim($parts[1]);

                // Stop if "Sourcing Office Description" appears or after a double new line (empty line)
                $after = preg_split('/Sourcing Office Description|(\n\s*\n)/i', $after)[0];

                // Clean and split lines
                $lines = array_filter(array_map('trim', explode("\n", trim($after))));

                if (!empty($lines)) {
                    // Country = last line
                    $country = end($lines);
                    // Address = everything before that line
                    $addressLines = array_slice($lines, 0, -1);
                    $countryAddress = implode("\n", $addressLines) . "\n" . $country;
                    $countryAddress = preg_replace('/\s+/', ' ', $countryAddress);
                    // country id 
                    $countryId = collect(country_by_id())->where('cnt_name', $country)->pluck('cnt_id')->first() ?? null;
                    if ($countryId == '') {
                        $countryId = $this->po->insertCountry($country, null);
                    }
                }
            }
        }

        $data = json_decode($process->getOutput(), true);
        $summary = array_merge($data["Header Information"], $data["PO Line Details"]);
        if(count($summary) == 0) {
            $resultData['type'] = 'error';
            $resultData['message'] = 'Summary info not found!';
            return $resultData;
        }
        $sizeBreakdown = $data['Size Breakdown Table']??null;
        if($sizeBreakdown == null) {
            $resultData['type'] = 'error';
            $resultData['message'] = 'size qty not found!';
            return $resultData;
        }
        // dd($summary);
        $getClr = collect(material_color_by_id())->where('status', 1)->pluck('clr_id', 'clr_name');
        $colorId = $getClr[$summary['color']] ?? '';
        if ($colorId == '') {
            $colorId = $this->po->insertColorWithAddt($summary['color'], $summary['clr_addt_name']);
        }
        $summary['clr_id'] = $colorId;
        // size details
        $sizeQty = [];
        foreach ($sizeBreakdown as $size_qty) {
            $sizeExp = explode(' ', $size_qty['Size']);
            $size = (isset($sizeExp[1]) && (int)$sizeExp[0] != 0) 
                ? $sizeExp[0] . 'x' . $sizeExp[1] 
                : $sizeExp[1] ?? $sizeExp[0]; // Default to first part if only one

            // Set the size and its quantity
            $sizeQty[$size] = $size_qty['Quantity'] ?? 0;

            // Update selling_fob if needed
            if (!$summary['selling_fob'] && !empty($size_qty['Unit Price'])) {
                $summary['selling_fob'] = $size_qty['Unit Price'];
            }
        }
        
        $summary['order_id'] = $request->order_id;
        $summary['po_delivery_country'] = $countryId;
        $summary['country_address'] = $countryAddress;
        if($summary['po_ex_fty'] != null) {
            $summary['po_ex_fty'] = date(
                'Y-m-d',
                strtotime('-3 days', strtotime($summary['po_ex_fty']))
            );
        }
        
        if($resquestType != null) {
            return [
                'type' => 'success',
                'value' => $sizeQty,
                'summary' => $summary,
            ];
        }
        $fname = $summary['po_no'].'-'. uniqid().'-size-color-breakdown.' . pathinfo($request->file("size_color_file")->getClientOriginalName(), PATHINFO_EXTENSION);
        $input['files']['size color breakdown'] = $this->fileSore($request->file('size_color_file'), $fname);
        $dataFormat['input'] = $input;
        $dataFormat['summery'] = $summary;
        $dataFormat['value'] = $sizeQty;
        // dd($request->all(), $dataFormat);
        // order wise bom & costing info
        $otherInfo = $this->getOrderWiseBomNConstingInfo($request->order_id);
        $resultData['type'] = 'success';
        $result = $this->po->poAutoInsert($dataFormat, $otherInfo);
        if ($result['type'] == 'error') {
            $resultData['type'] = 'error';
            $resultData['message'] = $result['message'];
        }
        // dd($sizeQty, $sizeBreakdown, $countryId, $country, $countryAddress, $summary, $data);
        return $resultData;
    }

    // iac format
    public function iacSizeBreakDownFormat($request, $resquestFile = null, $resquestType=null)
    {
        // dd($texts);
        if($resquestFile != null) {
            $file = $resquestFile;
        } else {
            $file = $request->file('size_color_file');
        }
        $filePath = $file->getRealPath();

        $scriptPath = base_path('scripts/po_file/iac_format.py');
        $pythonPath = base_path('venv/bin/python'); // or just 'python3' if using system Python

        $process = new Process([
            $pythonPath,
            $scriptPath,
            $filePath
        ]);

        $process->run();

        if (!$process->isSuccessful()) {
            throw new ProcessFailedException($process);
        }
        $data = json_decode($process->getOutput(), true);
        /* -----------------------------
         | PURCHASE ORDER
         |-----------------------------*/
        if (empty($data['po_no'])) {
            return [
                'type' => 'error',
                'message' => 'Summary info purchase order not found!'
            ];
        }
        /* -----------------------------
         | SIZE / QTY
         |-----------------------------*/
        $sizeBreakdown = $data['items'] ?? null;
        if (empty($sizeBreakdown)) {
            return [
                'type' => 'error',
                'message' => 'Size qty not found!'
            ];
        }

        /* -----------------------------
         | COUNTRY & ADDRESS
         |-----------------------------*/
        $country = $data['country'] ?? null;
        if (!$country) {
            return [
                'type' => 'error',
                'message' => 'Summary info country not found!'
            ];
        }

        $countryAddress = preg_replace('/\s+/', ' ', $data['delivery_address'] ?? '');

        $countryId = collect(country_by_id())
            ->where('cnt_name', $country)
            ->pluck('cnt_id')
            ->first();

        if (!$countryId) {
            $countryId = $this->po->insertCountry($country, null);
        }

        /* -----------------------------
         | COLOR
         |-----------------------------*/
        if (empty($data['pc9'][0])) {
            return [
                'type' => 'error',
                'message' => 'Summary info color not found!'
            ];
        }

        $colorName = $data['pc9'][0];
        $addClrName = $data['description'][0] ?? null;

        $getClr = collect(material_color_by_id())
            ->where('status', 1)
            ->pluck('clr_id', 'clr_name');

        $colorId = $getClr[$colorName] ?? null;

        if (!$colorId) {
            $colorId = $this->po->insertColorWithAddt($colorName, $addClrName);
        }

        /* -----------------------------
         | VENDOR CODE
         |-----------------------------*/
        $vendorCode = null;
        $vendorName = strtolower($data['vendor'] ?? '');

        if (strpos($vendorName, 'mbm') !== false) {
            $vendorCode = 3249;
        } elseif (strpos($vendorName, 'cutt') !== false) {
            $vendorCode = 5373;
        }

        /* -----------------------------
         | SUMMARY DATA (ALIGNED WITH PYTHON)
         |-----------------------------*/
        $summary = collect([
            'selling_fob' => $data['selling_fob'] ?? null,
            'ship_mode' => $data['ship_mode'] ?? null,
            'season_code' => $data['season'] ?? null,
        ])->merge([
            'po_no' => str_replace('IAC-', '', $data['po_no']),
            'clr_id' => $colorId,
            'order_id' => $request->order_id,
            'po_delivery_country' => $countryId,
            'country_address' => $countryAddress,
            'po_ex_fty' => date('Y-m-d', strtotime($data['exf_date'])),
            'vendor_code' => $vendorCode,
            'inco_term' => collect($data['items'])->pluck('inco_terms')->first(),
        ]);
        // dd($summary);
        // size details
        $sizeQty = [];
        foreach ($sizeBreakdown as $size_qty) {
            $sizeExp = explode(' ', $size_qty['size']);
            $size = (isset($sizeExp[1]) && (int)$sizeExp[0] != 0) 
                ? $sizeExp[0] . 'x' . $sizeExp[1] 
                : $sizeExp[1] ?? $sizeExp[0]; // Default to first part if only one

            // Set the size and its quantity
            $sizeQty[$size] = $size_qty['qty'] ?? 0;
        }
        
        if($resquestType != null) {
            return [
                'type' => 'success',
                'value' => $sizeQty,
                'summary' => $summary,
            ];
        }
        $fname = $summary['po_no'].'-'. uniqid().'-size-color-breakdown.' . pathinfo($request->file("size_color_file")->getClientOriginalName(), PATHINFO_EXTENSION);
        $input['files']['size color breakdown'] = $this->fileSore($request->file('size_color_file'), $fname);
        $dataFormat['input'] = $input;
        $dataFormat['summery'] = $summary;
        $dataFormat['value'] = $sizeQty;
        // dd($request->all(), $dataFormat);
        // order wise bom & costing info
        $otherInfo = $this->getOrderWiseBomNConstingInfo($request->order_id);
        $resultData['type'] = 'success';
        $result = $this->po->poAutoInsert($dataFormat, $otherInfo);
        if ($result['type'] == 'error') {
            $resultData['type'] = 'error';
            $resultData['message'] = $result['message'];
        }

        return $resultData;
    }

    public function ovsMainSummary($texts, $request)
    {
        // po number
        $po_no = '';
        $poEx = explode('Style Code:', $texts);
       
        if(isset($poEx[1])){
            $poExPos = substr($poEx[1], 0, strpos($poEx[1], "PM:"));
            $po_no = trim(preg_split('/\n|\t\n|\r\n?/', $poEx[1])[0]);
            //$po_no = trim(preg_replace('/([\r\n])/', '', $poExPos));
        }
        // inco term
        $inco_term = '';
        $incoEx = explode('Del Terms:', $texts);
        if(isset($incoEx[1])){
            $incoExPos = substr($incoEx[1], 0, strpos($incoEx[1], "Hanging / Flat"));
            $inco_term = trim(preg_split('/\n|\t\n|\r\n?/', $incoExPos)[0]);
            if(strpos($inco_term, 'Means of Transport') !== false){
                $inco_term = substr($inco_term, 0, strpos($inco_term, 'Means of Transport'));
                $inco_term = trim($inco_term);
            }
            //$inco_term = trim(preg_replace('/([\r\n])/', '', $incoExPos));
        }
        
        // ship mode
        $ship_mode = '';
        $shipModeEx = explode('Means of Trans:', $texts);
        $shipExtract = 'Style Coll';
        if(isset($shipModeEx[1])){
            $shipModeExPos = substr($shipModeEx[1], 0, strpos($shipModeEx[1], $shipExtract));
            $ship_mode = trim(preg_split('/\n|\t\n|\r\n?/', $shipModeEx[1])[0]);
            //$ship_mode = trim(preg_replace('/([\r\n\n])/', '', $shipModeExPos));
        }else{
            $shipModeEx = explode('Means of Transport:', $texts);
            $shipExtract = 'Departure';
            if(isset($shipModeEx[1])){
                $shipModeExPos = substr($shipModeEx[1], 0, strpos($shipModeEx[1], $shipExtract));
                $ship_mode = trim($shipModeExPos);
            }else{
                if(strpos($texts, 'SEA') !== false){
                    $ship_mode = 'SEA';
                }
            }
        }
        if(strpos($ship_mode, 'SEA') !== false){
            $ship_mode = 'SEA';
        }
        
        $vendorEx = explode('Main Supplier:', $texts);
        $vendorCode = '';
        if(isset($vendorEx[1])){
            /*$vendorExPos = substr($vendorEx[1], 0, strpos($vendorEx[1], "Supplier Style Description:"));
            $vendorCode = preg_replace('/[^0-9]+/', '', $vendorExPos);*/
            $vendorCode = array_values(array_filter(preg_split('/\s+/', $vendorEx[1])))[0]??'';
        }
        // colors
        $getColor = explode('Swatch', $texts);
        // dd($getColor);
        $clrCode = [];
        $getPoColors = [];
        if(isset($getColor[1]) && strpos($getColor[1], 'Item Code') !== false){
            $getColorSub = substr($getColor[1], 0, strpos($getColor[1], 'Item Code'));
            $getColorSub = preg_replace( "/Color/", " ", $getColorSub);
            $pattern = "/\(([0-9]{4})\)/i";
            preg_match_all($pattern, $getColorSub, $arrayClrCode);
            $clrFlag = 0;
            if(count(array_filter($arrayClrCode)) == 0){
                $pattern = "/([0-9]{4})/i";
                preg_match_all($pattern, $getColorSub, $arrayClrCode);
                $clrFlag = 1;
            }
            // dd(count(array_filter($arrayClrCode)), $clrFlag, $getColorSub,$arrayClrCode);
            if(isset($arrayClrCode[0])){
                $clrCode = $arrayClrCode[0];
                $clrCodeR = array_values(array_filter(preg_split('/\n|\t\n|\r\n?/', $getColorSub)));
                // dd($clrCodeR);
                foreach ($clrCodeR as $key => $value) {
                    $value = trim($value);
                    if($value != ''){
                        foreach ($clrCode as $key => $code) {
                            if(strpos($value, $code) !== false){
                                if($clrFlag == 1){
                                    $value = str_replace($code, '', $value);
                                }
                                $getPoColors[] = trim($value);
                                break;
                            }
                        }
                    }
                }
            }
        }

        // if(count($getPoColors) != count($clrCode)){
        if(count($getPoColors) == 1){
            $replacePoClr = [];
            $clrImport = implode('|', $clrCode);
            foreach ($getPoColors as $key => $value) {
                // $replacePoClr[] = preg_replace("[$clrImport]", '<br>', $value);
                $poClr = preg_replace( "/$clrImport/", "¿", $value);
                if(count($replacePoClr) == 0){
                    $replacePoClr = array_values(array_filter(preg_split('/¿?/', $poClr)));
                }else{
                    array_merge($replacePoClr, array_values(array_filter(preg_split('/¿?/', $poClr))));
                }
            }
            $getPoColors = [];
        }
        $summary = [
            'po_no' => $po_no,
            'order_id' => $request->order_id,
            'season_code' => $request->season_code??'',
            'ship_mode' => $ship_mode,
            'inco_term' => $inco_term,
            'remarks' => '',
            'vendor_code' => $vendorCode,
            'selling_fob' => '',
            'rfid_requirement' => '',
            'clr_codes' =>$clrCode,
            'po_colors' =>$getPoColors
        ];
        return $summary;
    }

    public function ovsSummaryColor($page, $clrCodes, $poColors)
    {
        $colors = [];
        $colorSection = $page;
        $clrExpPreg = explode('COLLECTION STYLE :', $colorSection);
        // dd($clrExpPreg);
        if(isset($clrExpPreg[1])){
            $clrExpPreg[1] = str_replace(["\r\n".'Delivery/color',"\n".'Delivery/color'], 'Delivery/color', $clrExpPreg[1]);
            $colrPosition = strpos($clrExpPreg[1], "Delivery/color");
            if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
                if(strpos($page, 'Style Description:') !== false){
                    $clrDesPos = substr($clrExpPreg[1], $colrPosition, strpos($clrExpPreg[1], "Style Description:"));
                }else{
                    $lotPosition = strpos($clrExpPreg[1], "Printed By:");
                    if($lotPosition > $colrPosition){
                        $clrDesPos = substr($clrExpPreg[1], $colrPosition, strpos($clrExpPreg[1], "Printed By:"));
                    }else{
                        $clrDesPos = substr($clrExpPreg[1], $colrPosition, strpos($clrExpPreg[1], "Act Final"));
                    }
                
                }
                $clrDesExp = explode('Delivery/color', $clrDesPos);
            }else{
                $clrDesPos = substr($clrExpPreg[1], $colrPosition, strpos($clrExpPreg[1], "Printed By:"));
                $clrDesExp = array_values(array_filter(explode('Delivery/color', $clrDesPos)));
            }
            
            if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
                if(count($clrDesExp) > 1){
                    unset($clrDesExp[0]);
                }
            }
            // dump($clrDesExp);
            foreach ($clrDesExp as $key => $clr) {
                $clrRem = str_replace('Net Cost', '', $clr);
                $clrRem = str_replace('Means of Transport', '', $clrRem);
                $clrRem = str_replace('Shipment Date', '', $clrRem);
                $clrRem = str_replace('In Store Date', '', $clrRem);
                $clrRem = preg_replace('/([\r\n\n])/', '-', $clrRem);
                $clrRem = preg_replace('~-{2,}~', '--', $clrRem);
                // color
                $addColor = '';
                foreach ($poColors as $key => $col) {
                    $removeSpaceClr = preg_replace('/([\r\n\n\s])/', '', $clrRem);
                    $removeSpaceCol = preg_replace('/([\r\n\n\s])/', '', $col);
                    if($removeSpaceCol == ''){
                        continue;
                    }
                    if(strpos($removeSpaceClr, $removeSpaceCol) !== false){
                        $addColor = preg_replace('(\\(.*?\\))', '', $col);
                    }
                }
                $clrRem = explode("--", $clrRem);
                $clrRem = array_map('trim', $clrRem);
                $clrRef = array_values(array_filter($clrRem))[0];
                $colors[] = trim($addColor != ''?$addColor:$clrRef);
            }
        }else{
            // $page = str_replace("\r\n\r\n".'Net Cost'."\r\n", '', $page);
            // $page = str_replace('Delivery/color'."\r\n", 'Delivery/color ', $page);
            $page = str_replace(["\r\n\r\n".'Net Cost'."\r\n","\n\n".'Net Cost'."\n"], '', $page);
            $page = str_replace(['Delivery/color'."\r\n",'Delivery/color'."\n"], 'Delivery/color ', $page);
            // color wise
            $clrExp = explode('Delivery/color', $page);
            if(count($clrExp) > 1){
                unset($clrExp[0]);
            }
            // get all color
            foreach ($clrExp as $key => $clr) {
                
                // $clrRef = explode("\r\n", $clr)[0]??'';
                $clrRem = str_replace('Net Cost', '', $clr);
                $clrRem = str_replace('Means of Transport', '', $clrRem);
                $clrRem = str_replace('Shipment Date', '', $clrRem);
                $clrRem = str_replace('In Store Date', '', $clrRem);
                $clrRem = preg_replace('/([\r\n\n])/', '-', $clrRem);
                $clrRem = preg_replace('~-{2,}~', '--', $clrRem);
                $clrRem = explode("--", $clrRem);
                $clrRem = array_map('trim', $clrRem);
                $clrRef = array_values(array_filter($clrRem))[0];
                $colors[] = trim($clrRef);
                // dump(trim($clrRef));
            }
        }
        return $colors;
    }

    public function ovsSummaryCountry($page, $getCountry, $summaryAddress, $pageType, $oldCnt)
    {
        $countryName = '';
        $countryAddress = '';
        if($pageType == 'UPIM'){
            $countryEx = explode('UPIM', $page);
            $countryName = 'UPIM';
            if(isset($countryEx[1])){
                $countryFirst = explode("\r\n", $countryEx[0]);
                $countryFirst = trim(end($countryFirst))??'';
                $countryAddress = trim($countryFirst.' '.$countryName);
            }else{
                $countryAddress = $summaryAddress??$countryName;
            }
            
        }else{
            $countryEx = explode('OVS', $page);
            if(isset($countryEx[1])){
                // $countryFirst = explode("\r\n", $countryEx[0]);
                $countryFirst = preg_split('/\n|\t\n|\r\n?/', $countryEx[0]);
                $countryFirst = trim(end($countryFirst));
                // $countryRef = explode("\r\n", $countryEx[1])[0]??'';
                $countryRef = preg_split('/\n|\t\n|\r\n?/', $countryEx[1])[0]??'';
                $countryRef = preg_replace('/[0-9]+/', '', $countryRef);
                $countryName = trim($countryRef);
            }
            
            if(!isset($countryFirst) && isset($oldCnt['country_address'])){
                $countryAddress = $oldCnt['country_address'];
            }else{
                $countryAddress = trim($countryFirst.' OVS '.$countryName);
            }
        }
        
        $summaryAddress = $countryAddress;
        // dump($countryName);
        $countryId = $getCountry[$countryName] ?? '';
        if ($countryId == '') {
            $countryId = $this->po->insertCountry($countryName, $countryName);
            $getCountry = collect(country_by_id())->pluck('cnt_id', 'cnt_code');
        }

        return [
            'country_id' => $countryId,
            'country_address' => $countryAddress
        ];
    }

    public function ovsSummery($pages)
    {
        // code...
    }

    public function replaceVal($countValue, $inc, $num)
    {
        if ($inc >= $countValue) {
            return $num;
        } else {
            $inc = $inc + 4;
            $num = $num + 1;
            return $this->replaceVal($countValue, $inc, $num);
        }
    }

    public function getOrderWiseBomNConstingInfo($orderId)
    {
        $data = [];
        $data['orderOtherCosting'] = OrderBomOtherCosting::getOrderIdWiseOrderOtherCosting($orderId);
        $data['getOrderBOMCosting'] = OrderBomCostingBooking::getOrderWiseItem($orderId, 'all')->toArray();
        $data['getOrderSP'] = OrderOperationNCost::getOrderIdWiseOperation($orderId, 2)->toArray();
        return $data;
    }

    public function fileSore($file, $filename)
    {
        $extension = $file->getClientOriginalExtension();
        // $filename = uniqid() . '.' . $file->getClientOriginalExtension();

        $directory = 'assets/files/po/' . date("Y") . '/' . date("m") . '/';
        //If the directory doesn't already exists.
        if (!is_dir($directory)) {
            //Create our directory.
            mkdir($directory, 0755, true);
        }
        $directory = '/' . $directory;
        $dir = $directory . $filename;
        // dd($directory, $filename);
        if(file_exists(public_path($dir))){
            // unlink($dir);
            unlink(public_path($dir));
        }
        $file->move(public_path($directory), $filename);
        return $dir;
    }

    public function poCostingStore($request)
    {
        $data['type'] = 'success';
        DB::beginTransaction();
        try {
            $input = $request->all();
            // dd($input);
            // costing create or update
            $bomCosting = [];
            if(count($request->fabric_bom) > 0 && count($request->trims_bom) > 0){
                $bomCosting = array_merge($request->fabric_bom, $request->trims_bom);
            }else if(count($request->fabric_bom) > 0){
                $bomCosting = $request->fabric_bom;
            }else if(count($request->trims_bom) > 0){
                $bomCosting = $request->trims_bom;
            }

            $this->poCostingProcess($bomCosting, $input['po_id']);
            // remove costing
            if(isset($input['remove_bom']) && count($input['remove_bom']) > 0){
                $costingIds = array_column($input['remove_bom'], 'id');
                $this->po->removeSingleCosting($costingIds, $input['po_id']);
            }

            // other costing create or update
            $otherCosting = [];
            $otherCosting = array_merge($request->summary, $request->commission);
            $otherCosting['net_fob'] = $request->to_summary['net_fob'];
            $otherCosting['buyer_fob'] = $request->to_summary['buyer_fob'];
            $otherCosting['agent_fob'] = $request->to_summary['agent_fob'];
            $otherCosting['updated_by'] = auth()->user()->id;
            unset($otherCosting['fabric_bom'], $otherCosting['trims_bom']);

            $this->po->poOtherCostStore($otherCosting, $input['po_id']);

            DB::commit();
            $data['message'] = "PO Costing Successfully Created";
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }

    public function poCostingProcess($data, $poId)
    {
        if(count($data) > 0){
            $updateCosting = [];
            $insertCosting = [];
            // get style wise costing
            foreach ($data as $key => $value) {
                $value['po_id'] = $poId;
                $value['mr_material_category_mcat_id'] = $value['mcat_id'];

                // color
                $value['clr_id'] = '';
                if($value['color'] != null){
                    if(isset($value['color']['id']) && $value['color']['id'] != ''){
                        $value['clr_id'] = $value['color']['id'];
                    }
                }

                // supplier
                $value['mr_supplier_sup_id'] = '';
                if($value['supplier'] != null){
                    if(isset($value['supplier']['id']) && $value['supplier']['id'] != ''){
                        $value['mr_supplier_sup_id'] = $value['supplier']['id'];
                    }
                }

                // article
                $value['mr_article_id'] = '';
                if($value['article'] != null){
                    if(isset($value['article']['id']) && $value['article']['id'] != ''){
                        $value['mr_article_id'] = $value['article']['id'];
                    }
                }

                // uom
                $value['uom'] = '';
                if($value['unit_of_measurement'] != null){
                    if(isset($value['unit_of_measurement']['measurement_name']) && $value['unit_of_measurement']['measurement_name'] != ''){
                        $value['uom'] = $value['unit_of_measurement']['measurement_name'];
                    }
                }

                $value['sl'] = $key+1;
                $value['precost_req_qty'] = $value['required_qty'];
                $value['precost_value'] = $value['total_value'];
                // $value['precost_value'] = $value['total'];
                unset($value['item_name'], $value['mcat_id'], $value['color'], $value['supplier'], $value['article'], $value['unit_of_measurement'], $value['extra_qty'], $value['unit_consumption'], $value['total'], $value['qty'], $value['total_value'], $value['required_qty']);

                if(isset($value['id']) && $value['id'] != null){
                    // update
                    $value['updated_by'] = auth()->user()->id;
                    $updateCosting[] =
                    [
                        'data' => $value,
                        'keyval' => $value['id']
                    ];

                }else{
                    // insert
                    $value['ord_bom_id'] = null;
                    $value['created_by'] = auth()->user()->id;
                    $insertCosting[] =$value;
                }
            }

            if(count($insertCosting) > 0){
                $this->po->bomNcostStore($insertCosting);
            }

            if(count($updateCosting) > 0){
                (new QueryExtra)
                ->table('mr_po_bom_costing_booking')
                ->whereKey('id')
                ->bulkup($updateCosting);
            }

        }
    }

    public function poOrcStore($poNo, $orderNo = null)
    {
        try {
            $color = material_color_by_id();
            if($orderNo != null){
                DB::connection('oracle')
                    ->table('order_po_info')
                    ->where('mbm_order', $orderNo)
                    ->where('po_nbr', $poNo)
                    ->delete();
                DB::connection('oracle')
                    ->table('order_color')
                    ->where('mbm_order', $orderNo)
                    ->where('po_code','LIKE', $poNo.'%')
                    ->delete();
            }
            $getPoMaster = DB::table('mr_order_entry as a')
                ->select('a.order_code as MBM_ORDER',
                    DB::raw("CONCAT(b.po_no,'-',DATE_FORMAT(b.po_ex_fty, '%Y%m%d')) as PO_CODE"), 'b.po_no as PO_NBR',
                    DB::raw('b.po_ex_fty as po_gdd'),
                    DB::raw('sum(b.po_qty) as QTY'))
                ->Join('mr_purchase_order as b', 'a.order_id', '=', 'b.mr_order_entry_order_id')
                ->where('b.po_no', $poNo)
                ->groupBy(['MBM_ORDER', 'PO_CODE'])
                ->get();
            $getPo = DB::table('mr_purchase_order')
                ->select(DB::raw("CONCAT(po_no,'-',DATE_FORMAT(po_ex_fty, '%Y%m%d')) as PO_CODE"), DB::raw("CONCAT(clr_id,'-',po_id) as COLOR_ID"), 'po_qty as QTY', 'clr_id')
                ->where('po_no', $poNo)
                ->get();
            // dd($getPoMaster);
            $mbm_order = $orderNo;
            foreach ($getPoMaster as $po_m) {
                $po_m->INPUTDT = date('Y-m-d');
                $po_m = (array)$po_m;
                $mbm_order = $po_m['MBM_ORDER'];
                if(DB::connection('oracle')
                ->table('order_po_info')
                ->where(
                    [
                        'MBM_ORDER' => $po_m['MBM_ORDER'],
                        'PO_CODE' => $po_m['PO_CODE']
                    ])->exists())
                {
                    DB::connection('oracle')
                    ->table('order_po_info')
                    ->where(
                        [
                            'MBM_ORDER' => $po_m['MBM_ORDER'],
                            'PO_CODE' => $po_m['PO_CODE']
                        ])
                    ->update($po_m);
                }else{
                    DB::connection('oracle')
                    ->table('order_po_info')
                    ->insert($po_m);
                }


            }
            // oracle syn off (2024-10-16)
            /*if(count($getPo) > 0){
                // delete oracle po color
                DB::connection('oracle')
                ->table('order_color')
                ->where('mbm_order', $mbm_order)
                ->where('po_code','LIKE', $poNo.'%')
                ->delete();
            }
            // dd($getPo);
            foreach ($getPo as $po) {
                $colorCode = trim(preg_replace('/([\t\n\r])/', '', $color[$po->clr_id]->clr_name??''));
                $po->COLOR_CODE = $colorCode;
                $po->INPUTDT = date('Y-m-d');
                $po->MBM_ORDER = $mbm_order;
                $po = (array)$po;
                unset($po['clr_id']);
                if(DB::connection('oracle')
                ->table('order_color')
                ->where(
                    [
                        'MBM_ORDER' => $po['MBM_ORDER'],
                        'PO_CODE' => $po['PO_CODE'],
                        'COLOR_ID' => $po['COLOR_ID']
                    ])->exists()){
                    DB::connection('oracle')
                    ->table('order_color')
                    ->where(
                        [
                            'MBM_ORDER' => $po['MBM_ORDER'],
                            'PO_CODE' => $po['PO_CODE'],
                            'COLOR_ID' => $po['COLOR_ID']
                        ])
                    ->update($po);
                }else{
                    DB::connection('oracle')
                    ->table('order_color')
                    ->insert($po);
                }
            }*/
            return "success";
        } catch (\Exception $e) {
            // dd($e->getMessage());
            DB::table('error_ora_syn')->insert(['msg'=> 'Oracle po Create/Update issue '.$poNo.' '.$e->getMessage()]);
            return 'error';
        }

    }

    public function poOrcStoreUpdate($poId)
    {
        try {
            $getColor = material_color_by_id();
            $getCountry = country_by_id();
            $po = DB::table('mr_purchase_order as p')
                ->select('p.po_id as PO_ID', 'o.order_code as MR_ORDER_ENTRY_ORDER_ID', 'p.po_no as PO_NO', 'p.po_qty as PO_QTY', 'p.po_ex_fty as PO_EX_FTY', 'p.po_delivery_country as PO_DELIVERY_COUNTRY', 'p.clr_id as COLOR')
                ->leftJoin('mr_order_entry as o', 'o.order_id', 'p.mr_order_entry_order_id')
                ->where('p.po_id', $poId)
                ->first();
            $po->PO_DELIVERY_COUNTRY = $getCountry[$po->PO_DELIVERY_COUNTRY]->cnt_name??'';
            $color = $getColor[$po->COLOR]->clr_name??'';
            $po->COLOR = preg_replace( "/<br>|\n/", " ", $color);
            $po = (array)$po;

            if(DB::connection('oracle')
            ->table('PURCHASE_ORDER')
            ->where('PO_ID', $po['PO_ID'])->exists())
            {
                DB::connection('oracle')
                ->table('PURCHASE_ORDER')
                ->where('PO_ID', $po['PO_ID'])
                ->update($po);
            }else{
                DB::connection('oracle')
                ->table('PURCHASE_ORDER')
                ->insert($po);
            }
            return 'success';
        } catch (\Exception $e) {
            DB::table('error_ora_syn')->insert(['msg'=> 'Oracle purchase order Create/Update issue '.$poId.' '.$e->getMessage()]);
            return 'error';
        }

    }

    public function poOrcDelete($poId)
    {
        try {
            DB::connection('oracle')
            ->table('PURCHASE_ORDER')
            ->where('PO_ID', $poId)->delete();
            return 'success';
        } catch (\Exception $e) {
            DB::table('error_ora_syn')->insert(['msg'=> 'Oracle purchase order Delete issue '.$poId.' '.$e->getMessage()]);
            return 'error';
        }

    }

    public function poOrcOrdWiseDelete($orderNo)
    {
        try {
            if($orderNo != null){
                DB::connection('oracle')
                    ->table('order_po_info')
                    ->where('mbm_order', $orderNo)
                    ->delete();
                DB::connection('oracle')
                    ->table('order_color')
                    ->where('mbm_order', $orderNo)
                    ->delete();
            }

            return "success";
        } catch (\Exception $e) {
            // dd($e->getMessage());
            DB::table('error_ora_syn')->insert(['msg'=> 'Oracle po delete issue '.$orderNo.' '.$e->getMessage()]);
            return 'error';
        }

    }

    public function poOrcMultiStore()
    {
        $unit = unit_by_id();
        try {
            $color = material_color_by_id();
            $getPurchase = DB::table('mr_purchase_order as p')
                ->select('o.order_id','o.order_code', 'p.po_no', DB::raw('sum(p.po_qty) as qty'), DB::raw("CONCAT(p.po_no,'-',DATE_FORMAT(p.po_ex_fty, '%Y%m%d')) as po_code"), 'p.po_ex_fty as po_gdd')
                //->select('p.po_id', DB::raw("CONCAT(clr_id,'-',po_id) as COLOR_ID"), 'o.order_id','o.order_code', 'p.po_no', 'p.po_qty as qty', DB::raw("CONCAT(p.po_no,'-',DATE_FORMAT(p.po_ex_fty, '%Y%m%d')) as po_code"), 'p.po_ex_fty as po_gdd', 'clr_id')
                ->leftJoin('mr_order_entry as o', 'p.mr_order_entry_order_id', 'o.order_id')
                // ->where('p.po_ex_fty', '>=', date('Y-m-d', strtotime('2022-01-01')))
                ->where('o.order_delivery_date', '>=', '2022-07-01')
                // ->whereIn('o.order_code', ['22AWOVS017'])
                ->groupBy('o.order_code', 'po_code')
                ->get();
            // dd($getPurchase);
            /*foreach ($getPurchase as $att) {

                $d[] = array(
                    'MBM_ORDER' => $att->order_code,
                    'PO_NBR' => $att->po_no,
                    'PO_CODE' => $att->po_code,
                    'po_gdd' => $att->po_gdd,
                    'QTY' => $att->qty,
                    // 'CODE_CODE' => $color[$att->COLOR_ID]->clr_name??''
                );
            }
            // // return $d;
            return (new FastExcel($d))->download('order_po_list.xlsx');*/
            // dd($getPurchase);
            // $getOraPo = DB::connection('oracle')
            //     ->table('order_color as p')
            //     ->select('p.*',DB::raw("CONCAT(CONCAT(p.po_code, '-'), o.mbm_order) as po_order_code"))
            //     ->join('order_po_info as op', 'p.po_code', 'op.po_code')
            //     ->join('mbm_order as o', 'o.mbm_order', 'op.mbm_order')
            //     // ->join('order_po_info as op', 'o.mbm_order', 'op.mbm_order')
            //     ->whereNotNull('o.erp_id')
            //     ->get()
            //     ->groupBy('po_order_code', true);
            // dd($getPurchase[0], $getOraPo);
            //$d = $this->poOrcStore('323055-6555');
            // $dd = DB::connection('oracle')
            //     ->table('order_color')
            //     ->where('mbm_order', '22S.H&M102')
            //     ->get();
            // dd($dd);
            // dd($getOraPo);
            // $getOraPo = collect($getOraPo)->map(function($q){
            //     $q->group = $q->po_order_code.'-'.$q->color_id.'-'.$q->qty;
            //     return $q;
            // })->groupBy('group', true)->map(function($p){
            //     return $p->first();
            // });
            $getOraPo = DB::connection('oracle')
                ->table('order_po_info as op')
                ->select('op.*',DB::raw("CONCAT(CONCAT(op.po_code, '-'), op.mbm_order) as po_order_code"))
                // ->join('order_po_info as op', 'p.po_code', 'op.po_code')
                ->join('mbm_order as o', 'o.mbm_order', 'op.mbm_order')
                // ->join('order_po_info as op', 'o.mbm_order', 'op.mbm_order')
                ->whereNotNull('o.erp_id')
                ->where('op.po_nbr', '300064125221')
                ->get()
                ->keyBy('po_order_code');
            dd($getOraPo);
            dd($getOraPo['2500012789-20220428-21H2LEV091']);
            // dd($getPurchase[0], $getOraPo['140982-1244-20220101-21S.H&M024']);
            $d = [];
            $ex = [];
            foreach ($getPurchase as $po) {
                // $d[] = $po;
                if(!isset($getOraPo[$po->po_code.'-'.$po->order_code])){
                    // $d[] = $po;
                }elseif(isset($getOraPo[$po->po_code.'-'.$po->order_code]) && $getOraPo[$po->po_code.'-'.$po->order_code]->qty != $po->qty){
                    $d[] = $po;
                }
                /*else if(isset($getOraPo[$po->order_code.'-'.$po->po_code]) && $getOraPo[$po->order_code.'-'.$po->po_code]->qty != $po->qty){
                    // $ex[] = $po;
                    // $d[] = $getOraPo[$po->order_code.'-'.$po->po_code];
                    // $this->poOrcStore($po->po_no, $po->order_code);
                }*/
            }
            dd($d);
            $da = collect($d)->take(20);
            // dd($da);
            $up = 0;
            $in = 0;
            foreach ($da as $key => $value) {
                // dd($po1);
                // dd($value);
                $daA = $this->poOrcSingleStore($value);
                // dd($daA);
                // $colorCode = trim(preg_replace('/([\t\n\r])/', '', $color[$value->clr_id]->clr_name??''));

                /*$poColor = [
                        "mbm_order"=> $value->order_code,
                        "color_code"=> $colorCode,
                        "qty"=> $value->qty,
                        "inputdt"=> date('Y-m-d'),
                        "po_code"=> $value->po_code,
                        "color_id"=> $value->COLOR_ID
                    ];*/
                // dd($poColor);
                /*if(DB::connection('oracle')
                ->table('order_color')
                ->where(
                    [
                        'MBM_ORDER' => $value->order_code,
                        'PO_CODE' => $value->po_code,
                        'QTY' => $value->qty,
                        'COLOR_ID' => $value->COLOR_ID
                    ])->exists()){
                    ++$up;
                    DB::connection('oracle')
                    ->table('order_color')
                    ->where(
                        [
                            'MBM_ORDER' => $value->order_code,
                            'PO_CODE' => $value->po_code,
                            'QTY' => $value->qty,
                            'COLOR_ID' => $value->COLOR_ID
                        ])
                    ->update($poColor);
                }else{
                    ++$in;
                    DB::connection('oracle')
                    ->table('order_color')
                    ->insert($poColor);
                }*/
            }
            // dd("hi");
            // dd($in, $up);

            // dd($da);
            return "success";
        } catch (\Exception $e) {
            dd($e->getMessage());
            DB::table('error_ora_syn')->insert(['msg'=> 'Oracle order Create/Update issue '.$orderId.' '.$e->getMessage()]);
            return 'error';
        }
    }
    public function poColorOrcMultiStore()
    {
        $color = material_color_by_id();

        $getPurchase = DB::table('mr_purchase_order as p')
        ->select('o.order_id','o.order_code', 'p.po_no', DB::raw('sum(p.po_qty) as qty'),
        DB::raw("CONCAT(p.po_no,'-',DATE_FORMAT(p.po_ex_fty, '%Y%m%d')) as po_code"),
        DB::raw("CONCAT(p.po_no,'-',DATE_FORMAT(p.po_ex_fty, '%Y%m%d'),'-',o.order_code) as po_order_code"), 'p.po_ex_fty as po_gdd','p.clr_id', DB::raw("CONCAT(p.clr_id,'-',p.po_id) as COLOR_ID"))
       ->leftJoin('mr_order_entry as o', 'p.mr_order_entry_order_id', 'o.order_id')
       ->where('o.order_delivery_date', '>=', '2022-07-01')
        ->groupBy('o.order_code', 'po_code')
        ->get();

        $getOraPo = DB::connection('oracle')
        ->table('order_color as p')
        ->select('p.*',DB::raw("CONCAT(CONCAT(p.po_code, '-'), o.mbm_order) as po_order_code"))
        ->join('order_po_info as op', 'p.po_code', 'op.po_code')
        ->join('mbm_order as o', 'o.mbm_order', 'op.mbm_order')
        // ->join('order_po_info as op', 'o.mbm_order', 'op.mbm_order')
        ->whereNotNull('o.erp_id')
        ->get()
        ->keyBy('po_order_code');

        // $dd = DB::connection('oracle')
        // ->table('order_color')
        // ->where('mbm_order', '2323G-S020')
        // ->get();
        // dd($dd);
        // dd($getPurchase, $getOraPo);
        // dd(collect($getPurchase)->where('order_code','22H2LEV048'),$getOraPo);

        // dd(DB::connection('oracle')

        //         ->table('order_color')->take(2)->get()); 21S.H&040

        $data = 0;
        $up = 0;
        $d = [];
        foreach ($getPurchase as $key => $value) {
            // dd($getOraPo[$value->po_order_code]);
            if(!isset($getOraPo[$value->po_order_code]))
            {
                // $data[] = $value;
                $colorCode = trim(preg_replace('/([\t\n\r])/', '', $color[$value->color_id]->clr_name??''));
                // dd('ok');
                if(DB::connection('oracle')
                ->table('order_color')
                ->where(
                    [
                        'MBM_ORDER' => $value->order_code,
                        'PO_CODE' => $value->po_code
                    ])->exists()){
                    $up++;
                }else{
                    $inserted = DB::connection('oracle')
                    ->table('order_color')
                    ->insert([
                        "mbm_order"=> $value->order_code,
                        "color_code"=> $colorCode,
                        "qty"=> $value->qty,
                        "inputdt"=> date('Y-m-d'),
                        "po_code"=> $value->po_code,
                        "color_id"=> $value->color_id
                    ]);
                    if($inserted)
                    {
                        $data++;
                    }
                }


            }
        }
        dd($d);

        // dd($data, $up);
        if($data > 0)
        {
            return 'success';
        }else{
            return 'Failed';
        }
    }

    public function poOrcSingleStore($purchase)
    {
        DB::beginTransaction();
        try {
            $color = material_color_by_id();
            $poColor = [
                'MBM_ORDER' => $purchase->order_code,
                'PO_CODE' => $purchase->po_code,
                'PO_NBR' => $purchase->po_no,
                'po_gdd' => $purchase->po_gdd,
                'QTY' => $purchase->qty,
                'INPUTDT' => date('Y-m-d')
            ];

            if(DB::connection('oracle')
            ->table('order_po_info')
            ->where([
                'MBM_ORDER' => $purchase->order_code,
                'PO_CODE' => $purchase->po_code
            ])->exists()){
                DB::connection('oracle')
                ->table('order_po_info')
                ->where([
                    'MBM_ORDER' => $purchase->order_code,
                    'PO_CODE' => $purchase->po_code
                ])
                ->update(
                    $poColor
                );
            }else{
               DB::connection('oracle')
                ->table('order_po_info')
                ->insert(
                    $poColor
                );

            }

            $getPo = DB::table('mr_purchase_order')
                ->select(DB::raw("CONCAT(po_no,'-',DATE_FORMAT(po_ex_fty, '%Y%m%d')) as PO_CODE"), DB::raw("CONCAT(clr_id,'-',po_id) as COLOR_ID"), 'po_qty as QTY', 'clr_id')
                ->where('mr_order_entry_order_id', $purchase->order_id)
                ->where('po_no', $purchase->po_no)
                ->where('po_ex_fty', $purchase->po_gdd)
                ->get();
            // dd($getPo);
            foreach ($getPo as $key => $po) {
                $colorCode = trim(preg_replace('/([\t\n\r])/', '', $color[$po->clr_id]->clr_name??''));
                $po->COLOR_CODE = $colorCode;
                $po->INPUTDT = date('Y-m-d');
                $po->MBM_ORDER = $purchase->order_code;
                $po = (array)$po;
                unset($po['clr_id']);
                // dd($po);
                if(DB::connection('oracle')
                ->table('order_color')
                ->where(
                    [
                        'MBM_ORDER' => $po['MBM_ORDER'],
                        'PO_CODE' => $po['PO_CODE'],
                        'COLOR_ID' => $po['COLOR_ID']
                    ])->exists()){
                    DB::connection('oracle')
                    ->table('order_color')
                    ->where(
                        [
                            'MBM_ORDER' => $po['MBM_ORDER'],
                            'PO_CODE' => $po['PO_CODE'],
                            'COLOR_ID' => $po['COLOR_ID']
                        ])
                    ->update($po);
                }else{
                    DB::connection('oracle')
                    ->table('order_color')
                    ->insert($po);
                }
            }

            DB::commit();
            return 'success';
        } catch (\Exception $e) {
            DB::rollBack();
            dd($e->getMessage());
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

    public function poFileReInfoCheck($poFile)
    {
        $data['type'] = 'error';
        try {
            $filePath = 'https://erp.mbm.group/'.$poFile;
            $parser = new \Smalot\PdfParser\Parser();
            $pdf = $parser->parseFile($filePath);
            $pages = $pdf->getPages();
            $flag = 0;
            foreach ($pages as $key => $page) {
                if(strpos($page->getText(), 'PPK') !== false){
                    $flag = 1;
                }
            }
            $summery = $this->levisSummery($pages);
            if($summery['type'] == 'success'){
                $data['type'] = 'success';
                $data['price'] = $summery['value']['selling_fob'];
                $data['file_type'] = $flag == 1?'ppk':'regular';
                return $data;
            }
            $data['type'] = 'warning';
            return $data;
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return $data;
        }
        
    }

    public function importSampleOrderPoExcel(Request $request)
    {
        $request->validate([
            'po_file' => 'required|file|mimes:xlsx,xls,csv',
        ]);

        $import = new SampleOrderPoImport($request->except('_token', 'po_file'));
        Excel::import($import, $request->file('po_file'));

        return response()->json(['message' => $import->getInsertedCount() . ' POs imported successfully!']);
    }
}
