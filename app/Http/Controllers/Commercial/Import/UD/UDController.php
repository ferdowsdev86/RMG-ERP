<?php

namespace App\Http\Controllers\Commercial\Import\UD;

use DateTime;
use stdClass;
use Validator;
use Carbon\Carbon;
use Illuminate\Http\Request;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use App\Models\Commercial\CmFile;
use PhpOffice\PhpWord\Style\Cell;
use App\Models\Commercial\UdAmend;
use App\Models\Commercial\UdChild;
use Illuminate\Support\Facades\DB;
use App\Models\Commercial\UdMaster;
use App\Http\Controllers\Controller;
use App\Models\Commercial\BTBMaster;
use App\Models\Commercial\UdAmendPI;
use PhpOffice\PhpWord\SimpleType\Jc;
use App\Models\Commercial\UdAmendFoc;
use App\Models\Commercial\SalesContract;
use PhpOffice\PhpWord\SimpleType\JcTable;
use App\Models\Commercial\ImportFocBooking;
use App\Models\Commercial\SalesContractAmend;

class UDController extends Controller
{
    public function index()
    {
        $data['ud_master'] = UdMaster::with(['file'])->orderBy('id', 'desc')->get();
        $data['file_no'] = CmFile::get();
        $data['items'] = DB::table('mr_cat_item')->select('id','item_name')->get();
        $data['uoms'] = DB::table('uom')->select('id','measurement_short_name')->get();
        return view('commercial.import.ud.list', compact('data'));
    }

    public function create()
    {
        $data['file_no'] = CmFile::get();
        $data['btb_master'] = BTBMaster::get();
        return view('commercial.import.ud.create', compact('data'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'ud_no' => 'required',
            'ud_date' => 'required',
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data['type'] = 'error';
                $data['message'] = $message;
            }
            return response($data);
        }
        $data['type'] = 'error';
        DB::beginTransaction();
        try {

            $pi_items = collect([]);
            $pi_items = collect($pi_items)->merge($request->pi_items['Fabric']);
            $pi_items = collect($pi_items)->merge($request->pi_items['Accessories']);
            $pi_items = $pi_items->whereNotNull('mr_cat_item_id');

            $foc_items = collect([]);
            $foc_items = collect($foc_items)->merge($request->foc_items['Fabric']);
            $foc_items = collect($foc_items)->merge($request->foc_items['Accessories']);
            $foc_items = $foc_items->whereNotNull('mr_cat_item_id');

            $ud_no_exist_check = DB::table('mbmcomm.ud_master')->where('ud_no',$request->ud_no)->when(!empty($request->id),function($q) use ($request){
                $q->where('id','<>',$request->id);
            })->exists();

            if($ud_no_exist_check)
            {
                $data['message'] = "This UD Number already exist!";
                return response()->json($data);
            }

            $ud_master = UdMaster::create(collect($request->all())->only(['file_id','ud_no','ud_date','remarks'])
            ->merge(['created_by'=>auth()->user()->id,'summary'=>json_encode($request->summary)])->all());
            if($ud_master){
                //UD Amend 0
                $ud_amend = UdAmend::create(['ud_master_id'=>$ud_master->id,'amend_no'=>0,'amend_date'=>$request->amend_date,'type'=>$request->type,'summary' => json_encode($request->summary)]);

                //UD Amend PI

                if(count($pi_items) > 0)
                {
                    $ud_amend_pi = [];
                    foreach ($pi_items as $value) {
                        $ud_amend_pi[] = collect($value)->only(['sales_contract_id','btb_master_id','cm_pi_master_id','cm_pi_details_id','order_id','stl_id','sc_amend_id',
                        'mr_cat_item_mcat_id','mr_cat_item_id','imp_uom_id','garments_qty','amend_no',
                        'consumption','imp_qty','imp_value','pi_type'])->merge(['ud_master_id'=>$ud_master->id,'ud_amend_id'=>$ud_amend->id,'created_at'=>date('Y-m-d H:i:s')])->all();
                    }
                    if(count($ud_amend_pi) > 0)
                    {
                        $cm_pi_details_ids = collect($pi_items)->pluck('cm_pi_details_id')->unique()->all();
                        UdAmendPI::insert($ud_amend_pi);
                        if(count($cm_pi_details_ids) > 0)
                        {
                            DB::table('cm_pi_details')->whereIn('id',$cm_pi_details_ids)->update(['ud_status'=>'1']);
                        }
                    }
                }
                //UD Amend Foc
                if(count($foc_items) > 0)
                {
                    $ud_amend_foc = [];
                    foreach ($foc_items as $value) {
                        $ud_amend_foc[] = collect($value)->only(['sales_contract_id','import_foc_id','mr_foc_id',
                        'import_foc_item_id','order_id','mr_cat_item_id','mr_cat_item_mcat_id','stl_id',
                        'imp_uom_id','garments_qty','consumption', 'imp_qty', 'imp_value'])
                        ->merge(['ud_master_id'=>$ud_master->id,'ud_amend_id'=>$ud_amend->id,'created_at'=>date('Y-m-d H:i:s')])->all();
                    }

                    if(count($ud_amend_foc) > 0)
                    {
                        $import_foc_item_id = collect($request->foc_items)->pluck('import_foc_item_id')->unique()->all();
                        UdAmendFoc::insert($ud_amend_foc);
                        if(count($import_foc_item_id) > 0)
                        {
                            DB::table('mbmcomm.import_foc_item')->whereIn('id',$import_foc_item_id)->update(['ud_status'=>'1']);
                        }
                    }

                }

                $this->logFileWrite("Ud Saved", $ud_master->id);
                $data['type'] = 'success';
                $data['message'] = 'Data Has Been Saved Successfully';
            }else{
                $data['message'] = 'Failed To Saved Data!';
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
        }
        return response($data);
    }

    public function show($id)
    {

        $data = $this->ud_data($id);
        return view('commercial.import.ud.view', compact('data'));
    }

    /**
     * Generate and response as doc formate of Main UD Forwarding
     *
     * @param \App\Models\Commercial\UdMaster $udMaster
     * @return mixed|\Symfony\Component\HttpFoundation\StreamedResponse
     */
    private function _mainUDFrowarding(UdMaster $udMaster)
    {
        // Extract file name
        $fileName = 'main-ud-forwarding-' . $udMaster->file->file_no . '-' . $udMaster->buyer_shortname . '-' . $udMaster->btbMasters->first()->bank_short_code . '-' . Carbon::now()->format('Y').'.docx';

        // Create Word document
        $phpWord = new PhpWord();
        $section = $phpWord->addSection();
        $fontSize = 10;

        $section->addTextBreak(2);

        // ✅ Add the heading text (File No / Short Name / Short Code / Year)
        $section->addText(
            $udMaster->file->file_no . '/' . $udMaster->buyer_shortname . '/' . $udMaster->btbMasters->first()->bank_short_code . '/' . Carbon::now()->format('Y'),
            ['size' => $fontSize, 'lineHeight' => 1]
        );

        // ✅ Add date below heading
        $section->addText(
            Carbon::now()->format('F d, Y'),
            ['size' => $fontSize, 'lineHeight' => 1]
        );
        $section->addTextBreak();

        $section->addText("To", ['size' => $fontSize, 'lineHeight' => 1]);
        $section->addText("The Chairman", ['size' => $fontSize, 'lineHeight' => 1]);
        $section->addText("Utilization Declaration Committee", ['size' => $fontSize, 'lineHeight' => 1]);
        $section->addText("BGMEA Complex, 7/7 A, Sector-17", ['size' => $fontSize, 'lineHeight' => 1]);
        $section->addText("Block-H1, Uttara", ['size' => $fontSize, 'lineHeight' => 1]);
        $section->addText("Dhaka. ", ['size' => $fontSize, 'lineHeight' => 1]);


        $section->addTextBreak();

        $section->addText(
            'Dear Sir,',
            ['size' => $fontSize, 'lineHeight' => 1]
        );

        (int)$udMaster->file->hr_unit == 1 ;

        $licenseNo = '';

        switch((int)$udMaster->file->hr_unit) {
            case 1:
                $licenseNo = '11/CUS-SBW/83 dated 1983-05-30';
                break;

            case 2:
                $licenseNo = '806/CUS-SBW/2007 dated 14-11-2007';
                break;

            case 3:
                $licenseNo = '2230/CUS-SBW/97 dated 1997-05-04 ';
                break;
        }

        $textrun = $section->addTextRun(['spaceAfter' => 0, 'align' => 'left']);

        // Add "Subject:" without underline
        $textrun->addText('Subject: ', ['bold' => true]);

        $textrun->addText("Issuance of Utilization Declaration against Special Bonded Warehouse License No. $licenseNo.", ['size' => $fontSize, 'lineHeight' => 1, 'underline' => 'single']);

        // $section->addText("Subject: Issuance of Utilization Declaration against Special Bonded Warehouse License No. $licenseNo.", ['size' => $fontSize, 'lineHeight' => 1]);

        $section->addTextBreak();

        $section->addText("We would like to inform you that, we have got an Export Order of " . number_format($udMaster->total_invoice_qty, 0, '.', ',') . " Pcs " . $udMaster->unique_items . " for export to Canada against Contract No. " . $udMaster->salesContracts->first()->lc_contract_no . " dated " . $udMaster->salesContracts->first()->contract_issue_date . " Value " . $udMaster->currency . number_format($udMaster->salesContracts->first()->initial_value, 2, '.', ',') . " Utilizing Amount " . $udMaster->currency . number_format($udMaster->salesContracts->first()->initial_value, 2, '.', ',') . ". We have opened the following Back-to-Back L/Cs for procurement the Raw Materials:", ['size' => $fontSize, 'lineHeight' => 1]);

        $fancyTableStyleName = 'Fancy Table';
        $fancyTableStyle = ['borderSize' => 6, 'borderColor' => '000000', 'alignment' => JcTable::CENTER];
        $fancyTableFirstRowStyle = ['borderBottomSize' => 18, 'borderBottomColor' => '0000FF', 'bgColor' => '66BBFF'];
        $fancyTableCellStyle = ['valign' => 'center'];
        $fancyTableCellBtlrStyle = ['valign' => 'center', 'textDirection' => Cell::TEXT_DIR_BTLR];
        $fancyTableFontStyle = ['bold' => true];
        $phpWord->addTableStyle($fancyTableStyleName, $fancyTableStyle, $fancyTableFirstRowStyle);
        $table = $section->addTable($fancyTableStyleName);

        $tableFontSize = $udMaster->btbMasters->count() > 7 ? 8 : $fontSize;
        // ✅ Add Table Header
        $table->addRow();
        $table->addCell(900)->addText(htmlspecialchars("SL. NO"), ['bold' => true, 'size' => $tableFontSize, 'lineHeight' => 1]);
        $table->addCell(1800)->addText(htmlspecialchars("BBK NO."), ['bold' => true, 'size' => $tableFontSize, 'lineHeight' => 1]);
        $table->addCell(1300)->addText(htmlspecialchars("DATE"), ['bold' => true, 'size' => $tableFontSize, 'lineHeight' => 1]);
        $table->addCell(1800)->addText(htmlspecialchars("VALUE"), ['bold' => true, 'size' => $tableFontSize, 'lineHeight' => 1], ['alignment' => Jc::END]);
        $table->addCell(3300)->addText(htmlspecialchars("SUPPLIER"), ['bold' => true, 'size' => $tableFontSize, 'lineHeight' => 1]);

        // ✅ Add Table Body (Handle Empty Case)
        // dd($udMaster->btbMasters->count());
        if ($udMaster->btbMasters->count() == 0) {
            $table->addRow();
            $table->addCell(10700, ['gridSpan' => 5])->addText(htmlspecialchars("No btb Found"), ['size' => $fontSize, 'lineHeight' => 1, 'align' => 'center']);
        } else {
            foreach ($udMaster->btbMasters as $index => $btb_item) {

                // dd($btb_item)
                $table->addRow();
                $table->addCell(900)->addText(htmlspecialchars($index + 1), ['size' => $tableFontSize, 'lineHeight' => 1]);
                $table->addCell(1800)->addText(htmlspecialchars($btb_item['bbk_reference_no']), ['size' => $tableFontSize, 'lineHeight' => 1]);
                $table->addCell(1300)->addText(
                    htmlspecialchars($btb_item['lc_date']),
                    ['size' => $tableFontSize, 'lineHeight' => 1]
                );
                $table->addCell(1800)->addText(htmlspecialchars($udMaster->currency . number_format($btb_item['total_amend_amount'], 2, '.', ',')), ['size' => $tableFontSize, 'lineHeight' => 1], ['alignment' => Jc::END]);
                $table->addCell(3300)->addText(htmlspecialchars($btb_item['sup_name']), ['size' => $tableFontSize, 'lineHeight' => 1]);
            }
        }

        $section->addText("We request you issue Utilization Declaration against subject Special Bonded Warehouse License.", ['size' => $fontSize, 'lineHeight' => 1]);

        $section->addTextBreak();

        $section->addText("Thanking you,", ['size' => $fontSize, 'lineHeight' => 1]);
        $section->addTextBreak();

        $section->addText("Yours truly,", ['size' => $fontSize, 'lineHeight' => 1]);
        // // Save to a temporary file
        $tempFile = tempnam(sys_get_temp_dir(), 'word');
        $objWriter = IOFactory::createWriter($phpWord, 'Word2007');
        $objWriter->save($tempFile);

        // Return the file as a download response
        return response()->stream(
            function () use ($tempFile) {
                readfile($tempFile);
                unlink($tempFile);
            },
            200,
            [
                "Content-Type" => "application/vnd.openxmlformats-officedocument.wordprocessingml.document",
                "Content-Disposition" => "attachment; filename=\"$fileName\"",
            ]
        );
    }

    /**
     * Generate and response UD Amendment Certificate in Doc format
     *
     * @param \App\Models\Commercial\UdMaster $udMaster
     * @return mixed|\Symfony\Component\HttpFoundation\StreamedResponse
     */
    private function _udAmendmentCertificate(UdMaster $udMaster)
    {
        // Extract file name
        $fileName = 'ud-amendment-certificate-' . $udMaster->file->file_no . '/' . $udMaster->btbMasters->first()->bank_short_code . '/' . $udMaster->buyer_shortname . '/' . Carbon::now()->format('y').'.docx';

        $phpWord = new PhpWord();
        $section = $phpWord->addSection();
        $fontSize = 10;

        $section->addTextBreak(2);

        // ✅ Add the heading text (File No / Short Name / Short Code / Year)
        $section->addText(
            $udMaster->file->file_no . '/' . $udMaster->buyer_shortname . '/' . $udMaster->btbMasters->first()->bank_short_code . '/' . Carbon::now()->format('Y'),
            ['size' => $fontSize, 'lineHeight' => 1]
        );
        // $section->addTextBreak(2);

        // ✅ Add date below heading
        $section->addText(
            Carbon::now()->format('F d, Y'),
            ['size' => $fontSize, 'lineHeight' => 1]
        );
        $section->addTextBreak();

        $section->addText("To", ['size' => $fontSize, 'lineHeight' => 1]);
        $section->addText("The Chairman", ['size' => $fontSize, 'lineHeight' => 1]);
        $section->addText("Utilization Declaration Committee", ['size' => $fontSize, 'lineHeight' => 1]);
        $section->addText("BGMEA Complex, 7/7 A, Sector-17", ['size' => $fontSize, 'lineHeight' => 1]);
        $section->addText("Block-H1, Uttara", ['size' => $fontSize, 'lineHeight' => 1]);
        $section->addText("Dhaka. ", ['size' => $fontSize, 'lineHeight' => 1]);


        $section->addTextBreak();

        $section->addText(
            'Dear Sir,',
            ['size' => $fontSize, 'lineHeight' => 1]
        );
        $section->addTextBreak();

        $textrun = $section->addTextRun(['spaceAfter' => 0, 'align' => 'left']);

        // Add "Subject:" without underline
        $textrun->addText('Subject: ', ['bold' => true]);

        $textrun->addText('Amendment of UD NO. ' . $udMaster->ud_no . ' dated ' . $udMaster->ud_date . ' against Contract No. ' . $udMaster->lc_info_in_string . ' Value ' . $udMaster->currency . number_format($udMaster->sales_contract_value, 2,  '.', '.') . ' of ' . (isset($udMaster->buyer) && !is_null($udMaster->buyer) ? $udMaster->buyer->b_name : ''). (!is_null($udMaster->b_country) ? ', '. $udMaster->b_country : ''), ['size' => $fontSize, 'lineHeight' => 1, 'underline' => 'single']);


        $section->addTextBreak();
        // $section->addText("Back-to-back $udMaster->btb_info_in_string", ['size' => $fontSize, 'lineHeight' => 1]);
        $section->addText("$udMaster->btb_info_in_string", ['size' => $fontSize, 'lineHeight' => 1]);

        $section->addTextBreak();

        $section->addText('These L/C are against form contract No. ' . $udMaster->lc_info_in_string . ' Value ' . $udMaster->currency . number_format($udMaster->sales_contract_value, 2, '.', ',') . ' of ' . isset($udMaster->buyer) && !is_null($udMaster->buyer) ? $udMaster->buyer->b_name : '' . (!is_null($udMaster->b_country) ? ', '. $udMaster->b_country : '' . ' We request you incorporate the aforesaid change in the subject UD.'), ['size' => $fontSize, 'lineHeight' => 1]);

        $section->addTextBreak();

        $section->addText('Thanking you,', ['size' => $fontSize, 'lineHeight' => 1]);

        $section->addTextBreak();

        $section->addText('Truly yours,', ['size' => $fontSize, 'lineHeight' => 1]);

        $tempFile = tempnam(sys_get_temp_dir(), 'word');
        $objWriter = IOFactory::createWriter($phpWord, 'Word2007');
        $objWriter->save($tempFile);

        // Return the file as a download response
        return response()->stream(
            function () use ($tempFile) {
                readfile($tempFile);
                unlink($tempFile);
            },
            200,
            [
                "Content-Type" => "application/vnd.openxmlformats-officedocument.wordprocessingml.document",
                "Content-Disposition" => "attachment; filename=\"$fileName\"",
            ]
        );
    }

    public function report(Request $request, UdMaster $udMaster)
    {
        if ($request->type == 'forwarding') {
            $udMaster->load('file.unit', 'file.exportMaster', 'btbMasters', 'salesContracts', 'buyer');

            $udMaster->buyer_shortname = $udMaster->buyer ? $udMaster->buyer->b_shortname : null;

            $udMaster->currency = '';
            $firstBtb = $udMaster->btbMasters->first();
            if ($firstBtb && $firstBtb->currency()) {
                $udMaster->currency = $firstBtb->currency->currency_name == 'USD' ? 'US' : '';
                $udMaster->currency .= $firstBtb->currency->currency_symbol;
            }

            $udMaster->total_invoice_qty = $udMaster->file->exportMaster->sum('total_invoice_qty');

            // dd($udMaster->total_invoice_qty);

            $udMaster->unique_items = $udMaster->file->exportMaster->pluck('item')->unique()->implode(', ');

            if ($request->wants == 'stream') {
                return $this->_mainUDFrowarding($udMaster);
            }

            return response()->json($udMaster, 200);
        }

        if ($request->type == 'amendment') {

            $udMaster->load('file.unit', 'btbMasters', 'salesContracts.latest_amend', 'buyer', 'amends', 'amend_pi');

            $udMaster->buyer_shortname = $udMaster->buyer ? $udMaster->buyer->b_shortname : null;

            $udMaster->currency = '';
            $firstBtb = $udMaster->btbMasters->first();
            if ($firstBtb && $firstBtb->currency()) {
                $udMaster->currency = $firstBtb->currency->currency_name == 'USD' ? 'US' : '';
                $udMaster->currency .= $firstBtb->currency->currency_symbol;
            }

            $udMaster->sales_contract_value = $udMaster->salesContracts->sum(function ($item) {
                return $item->latest_amend->contract_value;
            });


            $udMaster->btb_info_in_string = $udMaster->btbMasters
            ->map(function ($btb) use ($udMaster) {
                // dd($btb->lc_number, $btb->lc_date, $btb->total_amend_amount);
                $string = "BBK NO. #" . $btb->bbk_reference_no . " Dt." . $btb->lc_date . " value " . $udMaster->currency. number_format($btb->total_amend_amount, 2, '.', ',') . " covering ";
                $string .= $btb->mr_cat_id == 1 ? 'Fabric' : 'Accessories' . ' favouring ';
                $string .= ' favouring ' .  $btb->supplier->sup_name;

                return htmlspecialchars($string);
            })
            ->implode(', ');

            $udMaster->lc_info_in_string = $udMaster->salesContracts
            ->map(function ($contract) {
                return "$contract->lc_contract_no dated: $contract->lc_date";
            })
            ->implode(', ');


            if ($request->wants == 'stream') {
                return $this->_udAmendmentCertificate($udMaster);
            }

            return response()->json($udMaster, 200);
        }
    }

    public function edit($id)
    {
        $data = $this->ud_data($id);
        $items = DB::table('mr_cat_item')->select('id','item_name')->get();
        $uoms = DB::table('uom')->select('id','measurement_short_name')->get();
        return view('commercial.import.ud.amend', compact('data','items','uoms'));
    }

    private function ud_data($id)
    {
        $ud_master = DB::table('mbmcomm.ud_master as um')
        ->leftJoin('cm_file as f','um.file_id','f.id')
        ->select('um.*','f.file_no')
        ->where('um.id',$id)
        ->first();

        $ud_amend_pi = DB::table('mbmcomm.ud_amend_pi as uap')
        ->leftJoin('mr_order_entry as o', 'uap.order_id', 'o.order_id')
        ->leftJoin('mr_style as ostl', 'o.mr_style_stl_id', 'ostl.stl_id')
        ->leftJoin('mr_style as stl', 'uap.stl_id', 'stl.stl_id')
        ->leftJoin('cm_pi_master as pi','uap.cm_pi_master_id','pi.id')
        ->leftJoin('mbmcomm.btb_child_pi as cpi', 'pi.id', 'cpi.cm_pi_master_id')
        ->leftJoin('mbmcomm.btb_child as bc', 'cpi.btb_child_id', 'bc.id')
        ->leftJoin('mbmcomm.btb_master as btb','uap.btb_master_id','btb.id')
        ->leftJoin('mr_supplier AS sup', 'btb.mr_supplier_id', 'sup.sup_id')
        ->leftJoin('mr_cat_item AS i', 'uap.mr_cat_item_id', 'i.id')
        ->leftJoin('uom AS um', 'uap.imp_uom_id', 'um.id')
        ->leftJoin('cm_sales_contract AS sc', 'uap.sales_contract_id', 'sc.id')
        ->leftJoin('cm_sales_contract_amend AS sca', 'uap.sc_amend_id', 'sca.id')
        ->select('uap.*',DB::raw("CASE WHEN btb.bbk_reference_no IS NOT NULL THEN CONCAT(btb.bbk_reference_no,' (',btb.lc_number,')') ELSE btb.lc_number END as lc_number"),'sup.sup_name','btb.total_amend_amount','o.order_code',
        'sc.lc_contract_no','sca.amend_no as sc_amend_no',DB::raw("COALESCE(stl.stl_no,ostl.stl_no) stl_no"),
        'um.measurement_short_name as uom_name','pi.pi_no','i.item_name',DB::raw("CASE WHEN uap.mr_cat_item_mcat_id = '1' THEN 'Fabric'
         ELSE 'Accessories' END AS category"))
        ->where('uap.ud_master_id',$id)
        ->get();

        // dd($ud_amend_pi);

        // $ud_summary = [];
        // $ud_summary['Fabric'] = collect($ud_amend_pi)->where('category','Fabric')->sortBy('sales_contract_id')->sortBy('sc_amend_id')->sortBy('order_code')->sortBy('btb_master_id')->values();
        // $ud_summary['Accessories'] = collect($ud_amend_pi)->where('category','Accessories')->sortBy('sales_contract_id')->sortBy('sc_amend_id')->sortBy('order_code')->sortBy('btb_master_id')->values();

        // $data['Fabric']['items'] = collect($ud_summary['Fabric'])->groupBy('uom_name')->map(function($i,$ikey){
        //     $uom = (object)[];
        //     $uom->uom_name = $ikey;
        //     $uom->item_uoms = collect($i)->groupBy('item_name')->map(function($u,$ukey){
        //             $item = (object)[];
        //             $item->item_name    = $ukey;

        //             $item->garments_qty = number_format(collect($u)->groupBy('order_code')->map(function($q){
        //                 // dd(collect($q)->where('garments_qty','>',0)->sortByDesc('amend_no')[0]->garments_qty);
        //                 $data = (Object)[];
        //                 if(collect($q)->whereNotNull('sc_amend_id')->count() > 0)
        //                 {
        //                     $garments_qty = collect($q)->where('garments_qty','>',0)->sortByDesc('sc_amend_id')->values();
        //                 }else{
        //                     $garments_qty = collect($q)->where('garments_qty','>',0)->sortByDesc('amend_no')->values();
        //                 }
        //                 $data->garments_qty = isset($garments_qty[0]) ? $garments_qty[0]->garments_qty : 0;
        //                 return $data;
        //             })->sum('garments_qty'),2,'.','');

        //             $item->imp_qty      = number_format(collect($u)->sum('imp_qty'),2,'.','');
        //             $item->consumption  = $item->garments_qty > 0 ?  number_format(($item->imp_qty/$item->garments_qty),2,'.','') : 0;
        //             $item->imp_value    = number_format(collect($u)->sum('imp_value'),2,'.','');
        //             $item->rowspan      = collect($u)->count();
        //             return $item;
        //         })->values();
        //     $uom->garments_qty    = number_format(collect($uom->item_uoms)->sum('garments_qty'),2,'.','');
        //     $uom->imp_qty         = number_format(collect($i)->sum('imp_qty'),2,'.','');
        //     $uom->consumption     = $uom->garments_qty > 0 ? number_format(($uom->imp_qty/$uom->garments_qty),2,'.','') : 0;
        //     $uom->imp_value       = number_format(collect($i)->sum('imp_value'),2,'.','');
        //     $uom->rowspan         = collect($uom->item_uoms)->count();
        //     return $uom;
        // })->values();
        // $data['Fabric']['garments_qty'] = collect($data['Fabric']['items'])->sum('garments_qty');
        // $data['Fabric']['imp_qty'] = collect($data['Fabric']['items'])->sum('imp_qty');
        // $data['Fabric']['consumption'] = $data['Fabric']['garments_qty'] > 0 ? number_format($data['Fabric']['imp_qty']/$data['Fabric']['garments_qty'],2,'.','') : 0;
        // $data['Fabric']['imp_value'] = number_format(collect($data['Fabric']['items'])->sum('imp_value'),2,'.','');

        // $data['Accessories']['items'] = collect($ud_summary['Accessories'])->groupBy('item_name')->map(function($i,$ikey){
        //     $item = (object)[];
        //     $item->item_name =  $ikey;
        //     $item->item_uoms =  collect($i)->groupBy('uom_name')->map(function($u,$ukey){
        //         $uom = (object)[];
        //         $uom->uom_name        = $ukey;
        //         // $uom->garments_qty    = number_format(collect($u)->unique('order_code')->sum('garments_qty'),2,'.','');
        //         $uom->imp_qty         = number_format(collect($u)->sum('imp_qty'),2,'.','');
        //         // $uom->consumption     = $uom->garments_qty > 0 ? number_format(($uom->imp_qty/$uom->garments_qty),2,'.','') : 0;
        //         $uom->imp_value       = number_format(collect($u)->sum('imp_value'),2,'.','');
        //         $uom->rowspan         = collect($u)->count();
        //         return $uom;
        //         })->values();
        //     $item->rowspan         = collect($item->item_uoms)->count();
        //     return $item;
        // })->values();
        // $data['Accessories']['imp_qty'] = collect($ud_summary['Accessories'])->sum('imp_qty');
        // $data['Accessories']['imp_value'] = number_format(collect($ud_summary['Accessories'])->sum('imp_value'),2,'.','');
        $ud_master->summary = json_decode($ud_master->summary);

        $ud_master->btb_lcs = collect($ud_amend_pi)->groupBy('btb_master_id')->map(function($q){
            return (object)[
                'lc_number' => collect($q)->first()->lc_number,
                'lc_value' => number_format(collect($q)->first()->total_amend_amount,2,'.',''),
            ];
        });
        $ud_master->btb_lc_value = collect($ud_master->btb_lcs)->sum('lc_value');
       $ud_amend_btb = collect($ud_amend_pi)
            ->groupBy('ud_amend_id')
            ->map(function ($q) {
                return collect($q)
                    ->pluck('btb_master_id')
                    ->map(fn ($id) => (int) $id)   // 👈 cast to integer
                    ->unique()
                    ->values()
                    ->toArray();
            });


        $ud_amend_pi = collect($ud_amend_pi)->groupBy('ud_amend_id')->map(function($q){
            return (Object)[
                'Fabric'=> collect($q)->where('category','Fabric')->sortBy('sales_contract_id')->sortBy('sc_amend_id')->sortBy('order_code')->sortBy('btb_master_id')->values(),
                'Accessories'=> collect($q)->where('category','Accessories')->sortBy('sales_contract_id')->sortBy('sc_amend_id')->sortBy('order_code')->sortBy('btb_master_id')->values(),
            ];
        });

        $ud_amend_foc = collect(DB::table('mbmcomm.ud_amend_foc as a')
        ->leftJoin('mbmcomm.import_foc as b', 'a.import_foc_id', 'b.id')
        ->leftJoin('mr_foc as mfc','b.mr_foc_id','mfc.id')
        ->leftJoin('mr_cat_item as e', 'a.mr_cat_item_id', 'e.id')
        ->leftJoin('uom as um', 'a.imp_uom_id', 'um.id')
        ->leftJoin('mr_supplier as sup', 'b.supplier_sup_id', 'sup.sup_id')
        ->leftJoin('cm_sales_contract as d', 'a.sales_contract_id', 'd.id')
        ->leftJoin('mr_order_entry as o', 'a.order_id', 'o.order_id')
        ->leftJoin('mr_style as ostl', 'o.mr_style_stl_id', 'ostl.stl_id')
        ->leftJoin('mr_style as stl', 'a.stl_id', 'stl.stl_id')
        ->select('a.*','b.invoice_no','e.item_name','um.measurement_short_name as uom_name',
        DB::raw("CASE WHEN a.mr_cat_item_mcat_id = '1' THEN 'Fabric' ELSE 'Accessories' END AS category"),
        'sup.sup_name','o.order_code','mfc.foc_no','d.lc_contract_no',
        DB::raw("COALESCE(a.stl_id,ostl.stl_id) as stl_id"),
        DB::raw("COALESCE(stl.stl_no,ostl.stl_no) as stl_no"))
        ->where('a.ud_master_id',$id)
        ->get())->map(function($q){
            $q->checked = false;
            $q->disabled = false;
            return $q;
        });
        $ud_amend_foc_id = collect($ud_amend_foc)->groupBy('ud_amend_id')->map(function($q){{
            return collect($q)->pluck('import_foc_id')->unique()->values()->all();
        }});
        $ud_amend_foc = collect($ud_amend_foc)->groupBy('ud_amend_id')->map(function($q){
            return (Object)[
                'Fabric'=> collect($q)->where('category','Fabric')->values(),
                'Accessories'=> collect($q)->where('category','Accessories')->values(),
            ];
        });

        $ud_master->amends = collect(DB::table('mbmcomm.ud_amend')->where('ud_master_id',$id)->orderBy('amend_no','asc')->get())->map(function($q) use ($ud_amend_pi,$ud_amend_foc,$ud_amend_btb,$ud_amend_foc_id){
            return (object)[
                'id' => $q->id,
                'amend_no' => $q->amend_no,
                'amend_type' => (int) $q->amend_type,
                'type' => (int) $q->type,
                'amend_date' => $q->amend_date,
                'remarks' => $q->remarks,
                'summary' => json_decode($q->summary),
                'pi_items' => isset($ud_amend_pi[$q->id]) ? $ud_amend_pi[$q->id] : (Object)['Fabric'=>[],'Accessories'=>[]],
                'lc_id' => isset($ud_amend_btb[$q->id]) ? $ud_amend_btb[$q->id] : [],
                'foc_items' => isset($ud_amend_foc[$q->id]) ? $ud_amend_foc[$q->id] : (Object)['Fabric'=>[],'Accessories'=>[]],
                'foc_id' => isset($ud_amend_foc_id[$q->id]) ? $ud_amend_foc_id[$q->id] : [],
            ];
        })->values();

        return $ud_master;

    }


    public function update(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'ud_no' => 'required',
            'ud_date' => 'required',
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data['type'] = 'error';
                $data['message'] = $message;
            }
            return response($data);
        }
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            // dd($request->all());
            $ud_no_exist_check = DB::table('mbmcomm.ud_master')->where('ud_no',$request->ud_no)->when(!empty($request->id),function($q) use ($request){
                $q->where('id','<>',$request->id);
            })->exists();
            if($ud_no_exist_check)
            {
                $data['message'] = "This UD Number already exist!";
                return response()->json($data);
            }
            $ud_master = UdMaster::with(['amends','amend_pi','amend_foc'])->findOrFail($request->id);
            if($ud_master)
            {
                $ud_master->update(collect($request->all())->only(['ud_no','ud_date','remarks'])
                ->merge(['updated_by'=>auth()->user()->id])->all());

                // dd(collect($ud_master->amend_pi)->pluck('cm_pi_details_id')->all());
                // DB::table('cm_sales_contract')->whereIn('id',collect($request->sales_contracts)->pluck('sc_id')->unique()->all())->update(['ud_id'=>$ud_master->id]);

                //Start :: Remove and Update Status Old Data
                $remove_amend_ids = collect($request->amends)->count() > 0 ? array_diff(collect($ud_master->amends)->pluck('id')->all(),collect($request->amends)->pluck('id')->all()) : [];
                if(count($ud_master->amend_pi) > 0)
                {
                    DB::table('cm_pi_details')->whereIn('id',collect($ud_master->amend_pi)->pluck('cm_pi_details_id')->all())->update(['ud_status'=>'0']);
                }
                if(count($ud_master->amend_foc) > 0)
                {
                    DB::table('mbmcomm.import_foc_item')->whereIn('id',collect($ud_master->amend_foc)->pluck('import_foc_item_id')->all())->update(['ud_status'=>'0']);
                }
                if(count($remove_amend_ids) > 0)
                {
                    UdAmendFoc::whereIn('ud_amend_id',$remove_amend_ids)->delete();
                    UdAmendPI::whereIn('ud_amend_id',$remove_amend_ids)->delete();
                    UdAmend::whereIn('id',$remove_amend_ids)->delete();
                }

                //Start :: Insert Or Update New Data
                // dd($request->amends);
                if ($request->has('amends')) {
                    $removeAmendPi = [];
                    $removeAmendFoc = [];
                    foreach ($request->amends as $amend) {

                        $ud_amend = UdAmend::updateOrCreate(['id'=>$amend['id']],['ud_master_id'=>$ud_master->id,'amend_no'=>$amend['amend_no'],'summary' => json_encode($amend['summary']),
                        'amend_type'=>(int)$amend['amend_type'],'amend_date'=>$amend['amend_date'],'type'=>(int)$amend['type'],'remarks'=>$amend['remarks']]);
                        $pi_items = collect([]);
                        $pi_items = collect($pi_items)->merge($amend['pi_items']['Fabric']);
                        $pi_items = collect($pi_items)->merge($amend['pi_items']['Accessories']);
                        $pi_items = $pi_items->whereNotNull('mr_cat_item_id');

                        $foc_items = collect([]);
                        $foc_items = collect($foc_items)->merge($amend['foc_items']['Fabric']);
                        $foc_items = collect($foc_items)->merge($amend['foc_items']['Accessories']);
                        $foc_items = $foc_items->whereNotNull('mr_cat_item_id');

                        $amend_pi = collect($ud_master->amend_pi)->where('ud_amend_id',$amend['id'])->pluck('cm_pi_details_id')->values()->all();
                        $amend_foc = collect($ud_master->amend_foc)->where('ud_amend_id',$amend['id'])->pluck('import_foc_item_id')->values()->all();

                        $remove_amend_pi = count($pi_items) > 0 ? array_diff($amend_pi,collect($pi_items)->pluck('cm_pi_details_id')->values()->all()) : [];
                        $remove_amend_foc = count($pi_items) > 0 ? array_diff($amend_foc,collect($foc_items)->pluck('import_foc_item_id')->values()->all()) : [];

                        if(count($pi_items) > 0)
                        {

                            foreach ($pi_items as $value) {

                                if(isset($value['id'])){
                                    $pi = UdAmendPI::findOrFail($value['id'])->update(
                                        collect($value)->only(['sales_contract_id','btb_master_id','stl_id','sc_amend_id',
                                        'cm_pi_master_id','cm_pi_details_id','order_id','amend_no',
                                        'mr_cat_item_mcat_id','mr_cat_item_id','imp_uom_id','garments_qty',
                                        'consumption','imp_qty','imp_value','pi_type'])
                                        ->merge(['ud_master_id'=>$ud_master->id,'ud_amend_id'=>$ud_amend->id,
                                        'updated_at'=>date('Y-m-d H:i:s')])->all()
                                    );
                                    $removeAmendPi[] = $value['id'];
                                }else{
                                    $pi = UdAmendPI::create(
                                        collect($value)->only(['sales_contract_id','btb_master_id','stl_id','sc_amend_id',
                                        'cm_pi_master_id','cm_pi_details_id','order_id','amend_no',
                                        'mr_cat_item_mcat_id','mr_cat_item_id','imp_uom_id','garments_qty',
                                        'consumption','imp_qty','imp_value','pi_type'])
                                        ->merge(['ud_master_id'=>$ud_master->id,'ud_amend_id'=>$ud_amend->id,
                                        'created_at'=>date('Y-m-d H:i:s')])->all()
                                    );
                                    $removeAmendPi[] = $pi->id;
                                }
                            }

                            $import_pi_ids = collect($pi_items)->pluck('cm_pi_details_id')->unique()->all();
                            if(count($import_pi_ids) > 0)
                            {
                                DB::table('cm_pi_details')->whereIn('id',$import_pi_ids)->update(['ud_status'=>'1']);
                            }


                        }else{
                            UdAmendPI::where(['ud_master_id'=>$request->id,'ud_amend_id'=>$ud_amend->id])->delete();
                        }

                        if(count($foc_items) > 0)
                        {

                            foreach ($foc_items as $value) {
                                if(isset($value['id'])){
                                    UdAmendFoc::findOrFail($value['id'])->update(
                                        collect($value)->only(['sales_contract_id','import_foc_id','mr_foc_id',
                                        'import_foc_item_id','order_id','mr_cat_item_id','mr_cat_item_mcat_id','stl_id',
                                        'imp_uom_id','garments_qty','consumption', 'imp_qty', 'imp_value'])
                                        ->merge(['ud_master_id'=>$ud_master->id,'ud_amend_id'=>$ud_amend->id,'updated_at'=>date('Y-m-d H:i:s')])->all()
                                    );
                                    $removeAmendFoc[] = $value['id'];
                                }else{
                                    $foc = UdAmendFoc::create(
                                        collect($value)->only(['sales_contract_id','import_foc_id','mr_foc_id',
                                        'import_foc_item_id','order_id','mr_cat_item_id','mr_cat_item_mcat_id','stl_id',
                                        'imp_uom_id','garments_qty','consumption', 'imp_qty', 'imp_value'])
                                        ->merge(['ud_master_id'=>$ud_master->id,'ud_amend_id'=>$ud_amend->id,'created_at'=>date('Y-m-d H:i:s')])->all()
                                    );
                                    $removeAmendFoc[] = $foc->id;
                                }
                            }
                            $import_foc_item_id = collect($foc_items)->pluck('import_foc_item_id')->unique()->all();
                            if(count($import_foc_item_id) > 0)
                            {
                                DB::table('mbmcomm.import_foc_item')->whereIn('id',$import_foc_item_id)->update(['ud_status'=>'1']);
                            }

                        }else{
                            UdAmendFoc::where(['ud_master_id'=>$request->id,'ud_amend_id'=>$ud_amend->id])->delete();
                        }

                        if(count($remove_amend_pi) > 0)
                        {
                            DB::table('cm_pi_details')->whereIn('id',$remove_amend_pi)->update(['ud_status'=>'0']);
                            UdAmendPI::whereIn('cm_pi_details_id',$remove_amend_pi)->delete();
                        }
                        if(count($remove_amend_foc) > 0)
                        {
                            DB::table('mbmcomm.import_foc_item')->whereIn('id',$remove_amend_foc)->update(['ud_status'=>'0']);
                            UdAmendFoc::whereIn('import_foc_item_id',$remove_amend_foc)->delete();
                        }
                    }

                    if(count($removeAmendPi) > 0)
                    {
                        UdAmendPI::where('ud_master_id',$request->id)->whereNotIn('id',$removeAmendPi)->delete();
                    }
                    if(count($removeAmendFoc) > 0)
                    {
                        UdAmendFoc::where('ud_master_id',$request->id)->whereNotIn('id',$removeAmendFoc)->delete();
                    }
                }
                //End :: Insert Or Update New Data

                $this->logFileWrite("Ud Updated", $ud_master->id);
                $data['type'] = 'success';
                $data['message'] = 'Data Has Been Updated Successfully';
            }else{
                $data['message'] = 'Failed To Update!';
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
        }
        return response($data);
    }

    public function filterLc($file_id)
    {

        $data['type'] = 'error';
        try {
            $data['btbMaster'] = DB::table('mbmcomm.btb_master as btb')
            ->join('mr_supplier as s','btb.mr_supplier_id','s.sup_id')
            ->where('btb.file_id', $file_id)
            ->select('btb.id',DB::raw("CASE WHEN btb.bbk_reference_no IS NOT NULL THEN CONCAT(btb.bbk_reference_no,' (',btb.lc_number,')') ELSE btb.lc_number END as lc_number"),'s.sup_name')
            ->get()->toArray();

            $data['invoiceNo'] = DB::table('mbmcomm.import_foc as ifc')
            ->leftJoin('mr_foc as mfc','ifc.mr_foc_id','mfc.id')
            ->leftJoin('mr_supplier as sup', 'ifc.supplier_sup_id', 'sup.sup_id')
            ->where('ifc.file_id', $file_id)->select('ifc.id', DB::raw("CONCAT(ifc.invoice_no,' | ',mfc.foc_no) as invoice_no"),'sup.sup_name')
                ->get()->toArray();

            $sales_contract = SalesContract::with('mr_unit','mr_buyer','last_locked_amend')->where('file_no_id', $file_id)->get();

            $data['sales_contracts'] = collect([]);
            if(!$sales_contract->isEmpty())
            {
                $data['sales_contracts'] = collect($sales_contract)->map(function($q){
                    return (object)[
                        'unit' => $q->mr_unit->hr_unit_short_name,
                        'buyer' => $q->mr_buyer->b_shortname,
                        'sc_id' => $q->id,
                        'sc_no' => $q->ref_contract_no ? $q->ref_contract_no : $q->lc_contract_no,
                        'close_date' => $q->close_date ? date('d-M-Y',strtotime($q->close_date)) : '',
                        'lsd' => $q->lsd ? date('d-M-Y',strtotime($q->lsd)) : '',
                        'sc_value' => number_format($q->last_locked_amend->lsa_value > 0 ? $q->last_locked_amend->lsa_value : $q->last_locked_amend->contract_value,2,'.',''),
                    ];
                });
            }

            $data['total_sc_value'] = $data['sales_contracts']->count() > 0 ?  number_format($data['sales_contracts']->sum('sc_value'),2,'.',',') : 0;
            $data['type'] = 'success';

        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function piInfo(Request $request)
    {

        $data['type'] = 'error';
        try {
            $file_id = $request->file_id;
            $sales_contract = SalesContract::with('mr_unit','mr_buyer','last_locked_amend')->where('file_no_id', $file_id)->get();
            $btb_master_ids = $request->lc;

            $pi_data = DB::table('cm_pi_details as mpi')
            ->leftJoin('mr_order_entry as o', 'mpi.order_id', 'o.order_id')
            ->leftJoin('mr_style as stl', 'o.mr_style_stl_id', 'stl.stl_id')
            ->leftJoin('cm_pi_master as pi', 'mpi.pi_id', 'pi.id')
            ->leftJoin('mbmcomm.btb_child_pi as cpi', 'pi.id', 'cpi.cm_pi_master_id')
            ->leftJoin('mbmcomm.btb_child as bc', 'cpi.btb_child_id', 'bc.id')
            ->leftJoin('mbmcomm.btb_master as btb','cpi.btb_master_id','btb.id')
            ->leftJoin('uom AS um', 'mpi.uom', 'um.id')
            ->leftJoin('mr_cat_item AS i', 'mpi.mr_cat_item_id', 'i.id')
            ->leftJoin('mr_supplier AS sup', 'pi.mr_supplier_sup_id', 'sup.sup_id')
            ->leftJoin('cm_sales_contract AS scp', 'pi.contract_id', 'scp.id')
            ->leftJoin('cm_sales_contract AS sc', 'mpi.contract_id', 'sc.id')
            ->leftJoin('cm_sales_contract_amend AS sca', 'mpi.sc_amend_id', 'sca.id')
            ->where('mpi.ud_status','0')
            ->where('cpi.status','<>',1)
            ->whereIn('cpi.btb_master_id',$btb_master_ids)
            ->select('cpi.btb_master_id',DB::raw("CASE WHEN btb.bbk_reference_no IS NOT NULL THEN CONCAT(btb.bbk_reference_no,' (',btb.lc_number,')') ELSE btb.lc_number END as lc_number"),'cpi.cm_pi_master_id',
            'mpi.id as cm_pi_details_id','bc.amend_no',
            'mpi.mr_cat_item_id','mpi.pi_qty as imp_qty',
            'mpi.uom as imp_uom_id','sup.sup_name','mpi.mr_supplier_sup_id',
            'mpi.order_id','o.order_code','stl.stl_id','stl.stl_no',
            DB::raw("COALESCE(mpi.contract_id,pi.contract_id) sales_contract_id"),
            DB::raw("COALESCE(sc.lc_contract_no,scp.lc_contract_no) lc_contract_no"),
           'mpi.sc_amend_id','sca.amend_no as lc_amend_no',
            DB::raw("CASE WHEN i.item_name = 'Pocketing' OR i.item_name = 'POCKETING' OR i.item_name = 'Pocketing 2' OR i.item_name = 'Pocketing 3' THEN 1
            WHEN i.item_name = 'Interlining' OR 'Interlining-1' OR 'Interlining -2' OR 'Interlining 3' THEN '2'
            ELSE mpi.mr_cat_item_mcat_id END as mr_cat_item_mcat_id"),
            DB::raw("CASE WHEN mpi.mr_cat_item_mcat_id = '1' AND (mpi.mr_cat_item_id = '23' OR mpi.mr_cat_item_id = '227') THEN mpi.garments_qty
            WHEN mpi.mr_cat_item_mcat_id = '2' THEN mpi.garments_qty
            WHEN mpi.mr_cat_item_mcat_id = '3' THEN mpi.garments_qty
            ELSE 0 END as garments_qty
            "),
            DB::raw("REPLACE(FORMAT((CASE WHEN mpi.mr_cat_item_mcat_id = '1' AND (mpi.mr_cat_item_id = '23' OR mpi.mr_cat_item_id = '227') THEN mpi.pi_qty/mpi.garments_qty ELSE 0 END),2),',','') AS consumption"),
            DB::raw("REPLACE(FORMAT(mpi.pi_value, 2), ',', '') AS imp_value"),
            'um.measurement_short_name as uom_name','pi.pi_no','i.item_name',
            DB::raw("CASE WHEN mpi.mr_cat_item_mcat_id = '1' OR i.item_name = 'Pocketing' OR i.item_name = 'POCKETING' OR i.item_name = 'Pocketing 2' OR i.item_name = 'Pocketing 3' THEN 'Fabric'
            WHEN i.item_name = 'Interlining' OR 'Interlining-1' OR 'Interlining -2' OR 'Interlining 3' THEN 'Accessories'
            ELSE 'Accessories' END AS category"),DB::raw("null as checked"))
            // ->orderBy('mpi.contract_id','asc')
            // ->orderBy('mpi.sc_amend_id','asc')
            ->orderBy('cpi.btb_master_id','asc')
            ->orderBy('bc.amend_no','asc')
            ->orderBy('mpi.mr_cat_item_mcat_id','asc')
            ->get();


            // dd($pi_data);
            if($request->has('amend_id'))
            {
                if(!empty($request->amend_id))
                {
                    $ud_amend_pi = DB::table('mbmcomm.ud_amend_pi as uap')
                    // ->leftJoin('mbmcomm.btb_master as btb','uap.btb_master_id','btb.id')
                    ->leftJoin('mr_order_entry as o', 'uap.order_id', 'o.order_id')
                    ->leftJoin('mr_style as ostl', 'o.mr_style_stl_id', 'ostl.stl_id')
                    ->leftJoin('mr_style as stl', 'uap.stl_id', 'stl.stl_id')
                    ->leftJoin('cm_pi_master as pi','uap.cm_pi_master_id','pi.id')
                    ->leftJoin('mbmcomm.btb_child_pi as cpi', 'pi.id', 'cpi.cm_pi_master_id')
                    ->leftJoin('mbmcomm.btb_child as bc', 'cpi.btb_child_id', 'bc.id')
                    ->leftJoin('mbmcomm.btb_master as btb','cpi.btb_master_id','btb.id')
                    ->leftJoin('mr_supplier AS sup', 'pi.mr_supplier_sup_id', 'sup.sup_id')
                    ->leftJoin('mr_cat_item AS i', 'uap.mr_cat_item_id', 'i.id')
                    ->leftJoin('uom AS um', 'uap.imp_uom_id', 'um.id')
                    ->leftJoin('cm_sales_contract AS sc', 'uap.sales_contract_id', 'sc.id')
                    ->leftJoin('cm_sales_contract_amend AS sca', 'uap.sc_amend_id', 'sca.id')
                    ->select('uap.*',DB::raw("CASE WHEN btb.bbk_reference_no IS NOT NULL THEN CONCAT(btb.bbk_reference_no,' (',btb.lc_number,')') ELSE btb.lc_number END as lc_number"),'sup.sup_name',
                    'um.measurement_short_name as uom_name','pi.pi_no','i.item_name','bc.amend_no','o.order_code',
                    'sc.lc_contract_no','sca.amend_no as sc_amend_no',
                    DB::raw("COALESCE(uap.stl_id,ostl.stl_id) as stl_id"),
                    DB::raw("COALESCE(stl.stl_no,ostl.stl_no) as stl_no"),
                    DB::raw("CASE WHEN uap.mr_cat_item_mcat_id = '1' THEN 'Fabric'
                    ELSE 'Accessories' END AS category"),DB::raw('null as checked'))
                    ->where('uap.ud_amend_id',$request->amend_id)
                    ->get();
                    $pi_data = $pi_data->merge($ud_amend_pi)->sortBy('btb_master_id');
                }
            }
            $pi_data = collect($pi_data)->sortBy('sales_contract_id')->sortBy('sc_amend_id')->sortBy('order_code')->sortBy('btb_master_id')->map(function($q){
                $q->checked = false;
                $q->disabled = false;
                return $q;
            })->groupBy('category');
            if(collect($pi_data)->count() > 0)
            {
                $data['type'] = 'success';
            }
            $data['pi_data'] = $pi_data;
            // dd($data['pi_data']);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response($data);
    }


    public function get_ud_amend_summary(Request $request)
    {
        $ud_data  = collect([]);
        $ud_data  = $ud_data->merge($request->pi_data);


        if(isset($request->foc_data['Fabric']) && count($request->foc_data['Fabric']) > 0)
        {
             $ud_data['Fabric']  = collect($ud_data['Fabric'])->merge(collect($request->foc_data['Fabric'])->map(function($q){
                $q['imp_value'] = 0;
                return $q;
            }));
        }
        if(isset($request->foc_data['Accessories']) && count($request->foc_data['Accessories']) > 0)
        {
            $ud_data['Accessories']  = collect($ud_data['Accessories'])->merge(collect($request->foc_data['Accessories'])->map(function($q){
                $q['imp_value'] = 0;
                return $q;
            }));
        }
        // dd($ud_data['Fabric']);
        $data = [];
        $data['Fabric']['items'] = collect($ud_data['Fabric'])->groupBy('uom_name')->map(function($i,$ikey){
            $uom = (object)[];
            $uom->uom_name = $ikey;
            $uom->item_uoms = collect($i)->groupBy('item_name')->map(function($u,$ukey){
                    $item = (object)[];
                    $item->item_name    = $ukey;
                    $item->garments_qty = number_format(collect($u)->sum('garments_qty'),2,'.','');
                    $item->imp_qty      = number_format(collect($u)->sum('imp_qty'),2,'.','');
                    $item->consumption  = $item->garments_qty > 0 ?  number_format(($item->imp_qty/$item->garments_qty),2,'.','') : 0;
                    $item->imp_value    = number_format(collect($u)->sum('imp_value'),2,'.','');
                    $item->rowspan      = collect($u)->count();
                    return $item;
                })->values();
            $uom->garments_qty    = number_format(collect($i)->sum('garments_qty'),2,'.','');
            $uom->imp_qty         = number_format(collect($i)->sum('imp_qty'),2,'.','');
            $uom->consumption     = $uom->garments_qty > 0 ? number_format(($uom->imp_qty/$uom->garments_qty),2,'.','') : 0;
            $uom->imp_value       = number_format(collect($i)->sum('imp_value'),2,'.','');
            $uom->rowspan         = collect($uom->item_uoms)->count();
            return $uom;
        })->values();
        $data['Fabric']['garments_qty'] = collect($data['Fabric']['items'])->sum('garments_qty');
        $data['Fabric']['imp_qty'] = collect($data['Fabric']['items'])->sum('imp_qty');
        $data['Fabric']['consumption'] = $data['Fabric']['garments_qty'] > 0 ? number_format($data['Fabric']['imp_qty']/$data['Fabric']['garments_qty'],2,'.','') : 0;
        $data['Fabric']['imp_value'] = number_format(collect($data['Fabric']['items'])->sum('imp_value'),2,'.','');

        $data['Accessories']['items'] = collect($ud_data['Accessories'])->groupBy('item_name')->map(function($i,$ikey){
            $item = (object)[];
            $item->item_name =  $ikey;
            $item->item_uoms =  collect($i)->groupBy('uom_name')->map(function($u,$ukey){
                $uom = (object)[];
                $uom->uom_name        = $ukey;
                // $uom->garments_qty    = number_format(collect($u)->unique('order_code')->sum('garments_qty'),2,'.','');
                $uom->imp_qty         = number_format(collect($u)->sum('imp_qty'),2,'.','');
                // $uom->consumption     = $uom->garments_qty > 0 ? number_format(($uom->imp_qty/$uom->garments_qty),2,'.','') : 0;
                $uom->imp_value       = number_format(collect($u)->sum('imp_value'),2,'.','');
                $uom->rowspan         = collect($u)->count();
                return $uom;
                })->values();
            $item->rowspan         = collect($item->item_uoms)->count();
            return $item;
        })->values();
        // $data['Fabric']['garments_qty'] = collect($data['Fabric']['items'])->sum('garments_qty');
        $data['Accessories']['imp_qty'] = collect($ud_data['Accessories'])->sum('imp_qty');
        // $data['Accessories']['consumption'] = $data['Fabric']['garments_qty'] > 0 ? number_format($data['Fabric']['imp_qty']/$data['Fabric']['garments_qty'],2,'.','') : 0;
        $data['Accessories']['imp_value'] = number_format(collect($ud_data['Accessories'])->sum('imp_value'),2,'.','');

        return response()->json($data);
    }

    public function focInfo(Request $request)
    {

        $data['type'] = 'error';
        try {
            $data['foc_data'] = DB::table('mbmcomm.import_foc_booking as a')->where('a.import_foc_id', $request->foc_id)->get();

            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return $data;
        }
    }

    public function focChildInfo(Request $request)
    {
        $data['type'] = 'error';
        try {
            $foc_id = $request->foc_id;
            $foc_child_info = DB::table('mbmcomm.import_foc_item as a')
                ->leftJoin('mr_foc_item as mfi', 'a.mr_foc_item_id', 'mfi.id')
                ->leftJoin('mr_order_entry as o', 'mfi.order_id', 'o.order_id')
                ->leftJoin('mr_style as stl', 'o.mr_style_stl_id', 'stl.stl_id')
                ->leftJoin('mbmcomm.import_foc as b', 'a.import_foc_id', 'b.id')
                ->leftJoin('mr_foc as mfc','b.mr_foc_id','mfc.id')
                ->leftJoin('cm_sales_contract as d', 'b.sales_contract_id', 'd.id')
                ->leftJoin('mr_cat_item as e', 'a.item_id', 'e.id')
                ->leftJoin('mr_supplier as sup', 'b.supplier_sup_id', 'sup.sup_id')
                ->select(
                    'a.id as import_foc_item_id',
                    'mfi.order_id','o.order_code',
                    // 'a.garments_qty',
                    'b.invoice_no',
                    'mfc.foc_no',
                    'a.qty as imp_qty','stl.stl_id','stl.stl_no',
                    'a.item_id as mr_cat_item_id',
                    'a.import_foc_id','b.mr_foc_id',
                    // 'b.item_id as mr_cat_item_mcat_id',
                    // DB::raw("REPLACE(FORMAT(a.qty/a.qty,2),',','') AS consumption"),
                    DB::raw("REPLACE(FORMAT(a.value, 2), ',', '') AS imp_value"),
                    DB::raw("CASE WHEN e.item_name = 'Pocketing' OR e.item_name = 'POCKETING' OR e.item_name = 'Pocketing 2' OR e.item_name = 'Pocketing 3' THEN 1
            ELSE b.item_id END as mr_cat_item_mcat_id"),
            DB::raw("CASE WHEN b.item_id = '1' AND a.item_id = '23' THEN a.garments_qty
            WHEN b.item_id = '2' THEN a.garments_qty
            WHEN b.item_id = '3' THEN a.garments_qty
            ELSE 0 END as garments_qty
            "),
                    'b.sales_contract_id','d.lc_contract_no',
                    'e.item_name',
                    DB::raw("(SELECT measurement_short_name FROM uom WHERE id = a.uom_id) AS uom_name"),'a.uom_id as imp_uom_id',
                    DB::raw("CASE WHEN b.item_id = '1' THEN 'Fabric'
                    ELSE 'Accessories' END AS category"),'sup.sup_name',
                    DB::raw('null as checked')
                )
                ->where('a.ud_status','0')
                ->whereIn('a.import_foc_id', $foc_id)
                ->get();
            if($request->has('amend_id'))
            {
                if(!empty($request->amend_id))
                {
                    $ud_amend_foc = DB::table('mbmcomm.ud_amend_foc as a')
                    ->leftJoin('mbmcomm.import_foc as b', 'a.import_foc_id', 'b.id')
                    ->leftJoin('mr_foc as mfc','b.mr_foc_id','mfc.id')
                    ->leftJoin('mr_cat_item as e', 'a.mr_cat_item_id', 'e.id')
                    ->leftJoin('uom as um', 'a.imp_uom_id', 'um.id')
                    ->leftJoin('mr_supplier as sup', 'b.supplier_sup_id', 'sup.sup_id')
                    ->leftJoin('cm_sales_contract as d', 'a.sales_contract_id', 'd.id')
                    ->leftJoin('mr_order_entry as o', 'a.order_id', 'o.order_id')
                    ->leftJoin('mr_style as ostl', 'o.mr_style_stl_id', 'ostl.stl_id')
                    ->leftJoin('mr_style as stl', 'a.stl_id', 'stl.stl_id')
                    ->select('a.*','b.invoice_no','e.item_name','um.measurement_short_name as uom_name',
                    DB::raw("CASE WHEN a.mr_cat_item_mcat_id = '1' THEN 'Fabric' ELSE 'Accessories' END AS category"),
                    'sup.sup_name','o.order_code','mfc.foc_no','d.lc_contract_no',
                    DB::raw("COALESCE(a.stl_id,ostl.stl_id) as stl_id"),
                    DB::raw("COALESCE(stl.stl_no,ostl.stl_no) as stl_no"),
                    DB::raw('null as checked'))
                    ->where('a.ud_amend_id',$request->amend_id)
                    ->get();
                    $foc_child_info = collect($foc_child_info)->merge($ud_amend_foc);
                }

            }
            $foc_child_info =  collect($foc_child_info)->whereNotNull('import_foc_item_id')->filter()->values()->map(function($q){
                $q->checked = false;
                $q->disabled = false;
                $q->garments_qty = $q->garments_qty ?? 0;
                $q->consumption = $q->garments_qty > 0 ? number_format($q->imp_qty/$q->garments_qty,2,'.','') : 0;
                return $q;
            })->groupBy('category');

            if(collect($foc_child_info)->count() > 0)
            {
                $data['type'] = 'success';
            }

            $data['foc_child_info'] = $foc_child_info;
            return $data;
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return $data;
        }
    }

    /**
     * Summary of generateMainUdForwardingDocx
     *
     * @param \Illuminate\Http\Request $request
     * @return mixed|\Symfony\Component\HttpFoundation\StreamedResponse
     */
    public function generateMainUdForwardingDocx(Request $request)
    {
        $input = $request->all();
        $data = json_decode($request->data, true);

        // Given date string (e.g., "2025-03-05")
        $givenDateString = $data['sales_contract'][0]['contract_issue_date'];

        // Create a DateTime object from the string
        $givenDate = new DateTime($givenDateString);

        // Get the full year
        $fullYear = $givenDate->format('Y');

        // DOC GENERATION PART

        // Extract file name
        $fileName = 'main-ud-forwarding-' . $data['file']['file_no'] . '-' . $data['sales_contract'][0]['b_shortname'] . '-' . $data['sales_contract'][0]['short_code'] . '-' . $fullYear .'.docx';

        // Create Word document
        $phpWord = new PhpWord();
        $section = $phpWord->addSection();
        $fontSize = 10;

        $section->addTextBreak(2);

        // ✅ Add the heading text (File No / Short Name / Short Code / Year)
        $section->addText(
            $data['file']['file_no'] . '/' . $data['sales_contract'][0]['b_shortname'] . '/' . $data['sales_contract'][0]['short_code'] . '/' . $fullYear,
            ['size' => $fontSize, 'lineHeight' => 1]
        );

        // ✅ Add date below heading
        $section->addText(
            Carbon::now()->format('F d, Y'),
            ['size' => $fontSize, 'lineHeight' => 1]
        );
        $section->addTextBreak();

        $section->addText("To", ['size' => $fontSize, 'lineHeight' => 1]);
        $section->addText("The Chairman", ['size' => $fontSize, 'lineHeight' => 1]);
        $section->addText("Utilization Declaration Committee", ['size' => $fontSize, 'lineHeight' => 1]);
        $section->addText("BGMEA Complex, 7/7 A, Sector-17", ['size' => $fontSize, 'lineHeight' => 1]);
        $section->addText("Block-H1, Uttara", ['size' => $fontSize, 'lineHeight' => 1]);
        $section->addText("Dhaka. ", ['size' => $fontSize, 'lineHeight' => 1]);


        $section->addTextBreak();

        $section->addText(
            'Dear Sir,',
            ['size' => $fontSize, 'lineHeight' => 1]
        );

        $licenseNo = '';

        switch((int)$data['unit']['hr_unit_id']) {
            case 1:
                $licenseNo = '11/CUS-SBW/83 dated 1983-05-30';
                break;

            case 2:
                $licenseNo = '806/CUS-SBW/2007 dated 14-11-2007';
                break;

            case 3:
                $licenseNo = '2230/CUS-SBW/97 dated 1997-05-04 ';
                break;
        }

        $textrun = $section->addTextRun(['spaceAfter' => 0, 'align' => 'left']);

        // Add "Subject:" without underline
        $textrun->addText('Subject: ', ['bold' => true]);

        $textrun->addText("Issuance of Utilization Declaration against Special Bonded Warehouse License No. $licenseNo.", ['size' => $fontSize, 'lineHeight' => 1, 'underline' => 'single']);

        // $section->addText("Subject: Issuance of Utilization Declaration against Special Bonded Warehouse License No. $licenseNo.", ['size' => $fontSize, 'lineHeight' => 1]);

        $section->addTextBreak();

        $section->addText("We would like to inform you that, we have got " . $this->_getSalesContractInfo($data) . ". We have opened the following Back-to-Back L/C for procurement the Raw Materials:", ['size' => $fontSize, 'lineHeight' => 1]);

        $fancyTableStyleName = 'Fancy Table';
        $fancyTableStyle = ['borderSize' => 6, 'borderColor' => '000000', 'alignment' => JcTable::CENTER];
        $fancyTableFirstRowStyle = ['borderBottomSize' => 18, 'borderBottomColor' => '0000FF', 'bgColor' => '66BBFF'];
        $fancyTableCellStyle = ['valign' => 'center'];
        $fancyTableCellBtlrStyle = ['valign' => 'center', 'textDirection' => Cell::TEXT_DIR_BTLR];
        $fancyTableFontStyle = ['bold' => true];
        $phpWord->addTableStyle($fancyTableStyleName, $fancyTableStyle, $fancyTableFirstRowStyle);
        $table = $section->addTable($fancyTableStyleName);

        $tableFontSize = count($data['btb']) > 7 ? 8 : $fontSize;
        // ✅ Add Table Header
        $table->addRow();
        $table->addCell(900)->addText(htmlspecialchars("SL. NO"), ['bold' => true, 'size' => $tableFontSize, 'lineHeight' => 1]);
        $table->addCell(1800)->addText(htmlspecialchars("BBK NO."), ['bold' => true, 'size' => $tableFontSize, 'lineHeight' => 1]);
        $table->addCell(1300)->addText(htmlspecialchars("DATE"), ['bold' => true, 'size' => $tableFontSize, 'lineHeight' => 1]);
        $table->addCell(1800)->addText(htmlspecialchars("VALUE"), ['bold' => true, 'size' => $tableFontSize, 'lineHeight' => 1], ['alignment' => Jc::END]);
        $table->addCell(3300)->addText(htmlspecialchars("SUPPLIER"), ['bold' => true, 'size' => $tableFontSize, 'lineHeight' => 1]);

        // ✅ Add Table Body (Handle Empty Case)
        // dd($udMaster->btbMasters->count());
        if (count($data['btb']) == 0) {
            $table->addRow();
            $table->addCell(10700, ['gridSpan' => 5])->addText(htmlspecialchars("No btb Found"), ['size' => $fontSize, 'lineHeight' => 1, 'align' => 'center']);
        } else {
            foreach ($data['btb'] as $index => $btb_item) {
                $table->addRow();
                $table->addCell(900)->addText(htmlspecialchars($index + 1), ['size' => $tableFontSize, 'lineHeight' => 1]);
                $table->addCell(1800)->addText(htmlspecialchars($btb_item['bbk_reference_no']), ['size' => $tableFontSize, 'lineHeight' => 1]);
                $table->addCell(1300)->addText(
                    htmlspecialchars($btb_item['lc_date']),
                    ['size' => $tableFontSize, 'lineHeight' => 1]
                );
                $table->addCell(1800)->addText(htmlspecialchars($btb_item['currency_symbol'] . number_format($btb_item['total_amend_amount'], 2, '.', ',')), ['size' => $tableFontSize, 'lineHeight' => 1], ['alignment' => Jc::END]);
                $table->addCell(3300)->addText(htmlspecialchars($btb_item['sup_name']), ['size' => $tableFontSize, 'lineHeight' => 1]);
            }
        }

        $section->addText("We request you issue Utilization Declaration against subject Special Bonded Warehouse License.", ['size' => $fontSize, 'lineHeight' => 1]);

        $section->addTextBreak();

        $section->addText("Thanking you,", ['size' => $fontSize, 'lineHeight' => 1]);
        $section->addTextBreak();

        $section->addText("Yours truly,", ['size' => $fontSize, 'lineHeight' => 1]);
        // // Save to a temporary file
        $tempFile = tempnam(sys_get_temp_dir(), 'word');
        $objWriter = IOFactory::createWriter($phpWord, 'Word2007');
        $objWriter->save($tempFile);

        // Return the file as a download response
        return response()->stream(
            function () use ($tempFile) {
                readfile($tempFile);
                unlink($tempFile);
            },
            200,
            [
                "Content-Type" => "application/vnd.openxmlformats-officedocument.wordprocessingml.document",
                "Content-Disposition" => "attachment; filename=\"$fileName\"",
            ]
        );

        // END OF DOC GENERATION PART
    }

    /**
     * Summary of _getSalesContractInfo
     *
     * @param mixed $data
     * @return string
     */
    private function _getSalesContractInfo($data) {
        $string = '';

        if (count($data['sales_contract']) === 1) {
            $string .= "an ";
        }

        $contracts = array_map(function($contract) {
            $currencyName = ($contract['currency_name'] === null || $contract['currency_name'] === '') ? 'US' : ($contract['currency_name'] === 'USD' ? 'US' : $contract['currency_name']);
            $currencySymbol = ($contract['currency_symbol'] === null || $contract['currency_symbol'] === '') ? '$' : $contract['currency_symbol'];

            return
                $contract['total_invoice_sum'] . " Pcs " .
                $contract['unique_items'] . " for export to " .
                $contract['b_country'] . " against Contract No. " .
                $contract['lc_contract_no'] . " dated " .
                $contract['contract_issue_date'] . " Value " .
                $currencyName . $currencySymbol . " " .
                number_format((float)$contract['contract_value'], 2, '.', '`') .
                " Utilizing Amount " .
                $currencyName . $currencySymbol . " " .
                number_format((float)$contract['contract_value'], 2, '.', '`');
        }, $data['sales_contract']);

        $string .= implode(", ", $contracts);

        return str_replace("`", ",", $string);
    }

    public function getAmendmentList(Request $requestm, $ud)
    {
        return DB::table('mbmcomm.ud_amend')->select('id as value', 'amend_no as label')->where('ud_master_id', $ud)->get()->map(function ($item) {
            return [
                'label' => 'Amend ' . $item->label,
                'value' => $item->value
            ];
        })->toArray();
    }

    public function generateUdAmendmentCertificateDocx(Request $request)
    {
        $fields = json_decode($request->fields, true);
        $data = json_decode($request->data, true);

        // Create Word document
        $phpWord = new PhpWord();
        $section = $phpWord->addSection();
        $fontSize = 10;

        if ($fields['ud_report_type'] == 'erp_amend') {
            // Given date string (e.g., "2025-03-05")
            $givenDateString = $data['sales_contracts'][0]['contract_issue_date'];

            // Create a DateTime object from the string
            $givenDate = new DateTime($givenDateString);

            // Get the full year
            $fullYear = $givenDate->format('Y');

            // Get the last two digits of the year
            $lastTwoDigits = substr($fullYear, -2);

            $fileName = 'ud-amendment-certificate-' . $data['file']['file_no'] . '-' . $data['file']['unit']['hr_unit_short_name'] . '-' . (!empty($data['file']['bank']) ? $data['file']['bank']['short_code'] . '-' : '-') . $lastTwoDigits.'.docx';

            // DOC GENERATION PART
            $section->addTextBreak(2); // Equivalent to <br><br>

            // First line with File No., Unit Name, and Bank Code
            $section->addText(
                $data['file']['file_no'] . '/' .
                $data['file']['unit']['hr_unit_short_name'] . '/' .
                (!empty($data['file']['bank']) ? $data['file']['bank']['short_code'] . '/' : '/') .
                $lastTwoDigits,
                ['bold' => true, 'size' => $fontSize,  'lineHeight' => 1, 'lineHeight' => 1],
                ['alignment' => Jc::LEFT]
            );

            $section->addTextBreak(); // Equivalent to <br>

            // Date
            $section->addText(
                date('F j, Y'),
                ['bold' => true, 'size' => $fontSize,  'lineHeight' => 1],
                ['alignment' => Jc::LEFT]
            );

            $section->addTextBreak(2); // Equivalent to multiple <br>

            $section->addText(
                "To",
                ['bold' => true, 'size' => $fontSize,  'lineHeight' => 1],
                ['alignment' => Jc::LEFT]
            );// Address Block
            $section->addText(
                "The Chairman",
                ['bold' => true, 'size' => $fontSize,  'lineHeight' => 1],
                ['alignment' => Jc::LEFT]
            );// Address Block
            $section->addText(
                "Utilization Declaration Committee",
                ['bold' => true, 'size' => $fontSize,  'lineHeight' => 1],
                ['alignment' => Jc::LEFT]
            );// Address Block
            $section->addText(
                "BGMEA Complex, 7/7 A, Sector-17",
                ['bold' => true, 'size' => $fontSize,  'lineHeight' => 1],
                ['alignment' => Jc::LEFT]
            );// Address Block
            $section->addText(
                "Block-H1, Uttara",
                ['bold' => true, 'size' => $fontSize,  'lineHeight' => 1],
                ['alignment' => Jc::LEFT]
            );// Address Block
            $section->addText(
                "Dhaka.",
                ['bold' => true, 'size' => $fontSize,  'lineHeight' => 1],
                ['alignment' => Jc::LEFT]
            );

            $section->addTextBreak(2); // Equivalent to <br><br>

            // Salutation
            $section->addText(
                "Dear Sir,",
                ['bold' => true, 'size' => $fontSize,  'lineHeight' => 1],
                ['alignment' => Jc::LEFT]
            );

            $section->addTextBreak();

            $textrun = $section->addTextRun(['spaceAfter' => 0, 'align' => 'left']);

            // Add "Subject:" without underline
            $textrun->addText('Subject: ', ['bold' => true, 'size' => $fontSize,  'lineHeight' => 1]);

            $textrun->addText("Amendment of UD No. " . $data['ud_no'] . " dated " . $data['ud_date'] . " against Contract no. " .
            $this->_getSalesContractInfoForAmendment($data) . " Value " . $data['currency'] . " " .
            number_format($data['sales_contract_value'], 2, '.', ',') . " of " .
            $data['buyer']['b_name'] . ", " . $data['buyer']['country']['cnt_name'], ['size' => $fontSize, 'lineHeight' => 1, 'underline' => 'single']);

            $section->addTextBreak();

            // Back-to-Back Info
            $section->addText(
               'BBK NO. '.$data['btb_info_in_string'],
                // "Back-to-Back " . $data['btb_info_in_string'],
                [],
                ['alignment' => Jc::LEFT]
            );

            $section->addTextBreak();

            // Request Paragraph
            $section->addText(
                "These L/C are against form contract No. " . $this->_getSalesContractInfoForAmendment($data) .
                " Value " . $data['currency'] . " " . number_format($data['sales_contract_value'], 2, '.', ',') .
                " of " . $data['buyer']['b_name'] . ", " . $data['buyer']['country']['cnt_name'] .
                ". We request you incorporate the aforesaid change in the subject UD.",
                ['size' => $fontSize, 'lineHeight' => 1],
                ['alignment' => Jc::LEFT]
            );

            // $section->addTextBreak();

            // // Closing Statement
            // $section->addText(
            //     "Thanking you,",
            //     ['bold' => true, 'size' => $fontSize, 'lineHeight' => 1],
            //     ['alignment' => Jc::LEFT]
            // );

            // $section->addText(
            //     "Yours truly,",
            //     ['bold' => true, 'size' => $fontSize, 'lineHeight' => 1],
            //     ['alignment' => Jc::LEFT]
            // );
        }

        if ($fields['ud_report_type'] == 'custom_amend') {
            // Given date string (e.g., "2025-03-05")
            $givenDateString = $data['sales_contracts'][0]['contract_date'];

            // Create a DateTime object from the string
            $givenDate = new DateTime($givenDateString);

            // Get the full year
            $fullYear = $givenDate->format('Y');

            // Get the last two digits of the year
            $lastTwoDigits = substr($fullYear, -2);

            $fileName = 'ud-amendment-certificate-' . $data['sales_contracts'][0]['file_no'] . '-' . $data['sales_contracts'][0]['unit'] . '-' . $data['sales_contracts'][0]['short_code'] . '-' . $lastTwoDigits.'.docx';

            // DOC GENERATION PART
            $section->addTextBreak(2); // Equivalent to <br><br>

            // First line with File No., Unit Name, and Bank Code
            $section->addText(
                htmlspecialchars($data['sales_contracts'][0]['file_no']) . '/' .
                htmlspecialchars($data['sales_contracts'][0]['unit']) . '/' .
                htmlspecialchars($data['sales_contracts'][0]['short_code']) . '/' .
                $lastTwoDigits,
                ['bold' => true, 'size' => $fontSize,  'lineHeight' => 1],
                ['alignment' => Jc::LEFT]
            );

            $section->addTextBreak(); // Equivalent to <br>

            // Date
            $section->addText(
                date('F j, Y'),
                ['bold' => true, 'size' => $fontSize,  'lineHeight' => 1],
                ['alignment' => Jc::LEFT]
            );

            $section->addTextBreak(2); // Equivalent to multiple <br>

            $section->addText(
                "To",
                ['bold' => true, 'size' => $fontSize,  'lineHeight' => 1],
                ['alignment' => Jc::LEFT]
            );// Address Block
            $section->addText(
                "The Chairman",
                ['bold' => true, 'size' => $fontSize,  'lineHeight' => 1],
                ['alignment' => Jc::LEFT]
            );// Address Block
            $section->addText(
                "Utilization Declaration Committee",
                ['bold' => true, 'size' => $fontSize,  'lineHeight' => 1],
                ['alignment' => Jc::LEFT]
            );// Address Block
            $section->addText(
                "BGMEA Complex, 7/7 A, Sector-17",
                ['bold' => true, 'size' => $fontSize,  'lineHeight' => 1],
                ['alignment' => Jc::LEFT]
            );// Address Block
            $section->addText(
                "Block-H1, Uttara",
                ['bold' => true, 'size' => $fontSize,  'lineHeight' => 1],
                ['alignment' => Jc::LEFT]
            );// Address Block
            $section->addText(
                "Dhaka.",
                ['bold' => true, 'size' => $fontSize,  'lineHeight' => 1],
                ['alignment' => Jc::LEFT]
            );

            $section->addTextBreak(2); // Equivalent to <br><br>

            // Salutation
            $section->addText(
                "Dear Sir,",
                ['bold' => true, 'size' => $fontSize,  'lineHeight' => 1],
                ['alignment' => Jc::LEFT]
            );

            $section->addTextBreak();

            $textrun = $section->addTextRun(['spaceAfter' => 0, 'align' => 'left']);

            // Add "Subject:" without underline
            $textrun->addText('Subject: ', ['bold' => true, 'size' => $fontSize,  'lineHeight' => 1]);

            $textrun->addText("Amendment of UD No. " . htmlspecialchars($fields['custom_ud_no']) . " dated " . htmlspecialchars($fields['custom_ud_date']) . " against " .
            htmlspecialchars($data['sales_contracts_in_string']) . " Value " . htmlspecialchars($data['currency_symbol']) . " " .
            number_format($data['total_sales_contract_value'], 2, '.', ',') . " of " .
            htmlspecialchars($data['sales_contracts'][0]['b_name']) . ", " . htmlspecialchars($data['sales_contracts'][0]['b_country']), ['size' => $fontSize, 'lineHeight' => 1, 'underline' => 'single']);

            $section->addTextBreak();

            // Back-to-Back Info
            $section->addText(
               'BBK NO. '.htmlspecialchars($data['btb_info_in_string']),
                // "Back-to-Back " . htmlspecialchars($data['btb_info_in_string']),
                [],
                ['alignment' => Jc::LEFT]
            );

            $section->addTextBreak();

            // Request Paragraph
            $section->addText(
                "These L/C are against form " . htmlspecialchars($data['sales_contracts_in_string']) .
                " Value " . htmlspecialchars($data['currency_symbol']) . " " . number_format($data['total_sales_contract_value'], 2, '.', ',') .
                " of " . htmlspecialchars($data['sales_contracts'][0]['b_name']) . ", " . htmlspecialchars($data['sales_contracts'][0]['b_country']) .
                ". We request you incorporate the aforesaid change in the subject UD.",
                ['size' => $fontSize, 'lineHeight' => 1],
                ['alignment' => Jc::LEFT]
            );
        }

        $section->addTextBreak();

        // Closing Statement
        $section->addText(
            "Thanking you,",
            ['bold' => true, 'size' => $fontSize, 'lineHeight' => 1],
            ['alignment' => Jc::LEFT]
        );

        $section->addText(
            "Yours truly,",
            ['bold' => true, 'size' => $fontSize, 'lineHeight' => 1],
            ['alignment' => Jc::LEFT]
        );

        // // Save to a temporary file
        $tempFile = tempnam(sys_get_temp_dir(), 'word');
        $objWriter = IOFactory::createWriter($phpWord, 'Word2007');
        $objWriter->save($tempFile);

        // Return the file as a download response
        return response()->stream(
            function () use ($tempFile) {
                readfile($tempFile);
                unlink($tempFile);
            },
            200,
            [
                "Content-Type" => "application/vnd.openxmlformats-officedocument.wordprocessingml.document",
                "Content-Disposition" => "attachment; filename=\"$fileName\"",
            ]
        );

        // END OF DOC GENERATION PART
    }

    private function _getSalesContractInfoForAmendment($data) {
        $contractInfo = array_map(function ($item) {
            return $item['lc_contract_no'] . " dated: " . $item['lsd'];
        }, $data['sales_contracts']);

        return implode(", ", $contractInfo);
    }
}
