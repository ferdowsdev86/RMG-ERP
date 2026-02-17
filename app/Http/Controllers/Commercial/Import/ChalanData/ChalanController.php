<?php

namespace App\Http\Controllers\Commercial\Import\ChalanData;

use Auth;
use App\User;
use Validator;
use DataTables;
use App\Models\Currency;
use Illuminate\Http\Request;
use App\Models\Merch\Country;
use App\Models\Merch\Supplier;
use App\Models\Commercial\Port;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Jobs\MarinePolicyEmailJob;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Commercial\Setup\Epz;
use Illuminate\Support\Facades\File;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Commercial\BillOfEntry;
use App\Models\Commercial\Setup\Vessel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use App\Notifications\Merch\NotifyWithEmail;
use App\Models\Commercial\Import\ImportChild;
use App\Models\Commercial\Setup\ShippingCompany;
use App\Exports\Commercial\ConsignmentListExport;
use App\Models\Commercial\Setup\SetupShippingMode;
use Symfony\Component\HttpFoundation\StreamedResponse;
use App\Models\Commercial\Import\ImportChildItemDetail;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Http\Resources\Commercial\ConsignmentListDataTableCollectionEloquent;
use App\Models\Commercial\CmPiMaster;
use App\Models\Commercial\Import\ImportChildPi;
use Dotenv\Result\Success;
use App\Models\MconTrading\ConsignmentDispatch;
use App\Models\MconTrading\ChallanItems;
use App\Models\Merch\CmPiSizeDetail;
use App\Models\PmsModels\Warehouses as Warehouse;
use App\Models\PmsModels\ProductUnit;
use App\Services\Commercial\ConsignmentService;

class ChalanController extends Controller
{
    protected $consignmentService;
    public function __construct(ConsignmentService $consignmentService)
    {
        $this->consignmentService = $consignmentService;
        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 800);
    }

    public function generateLocalChallanRegisterExcel(Request $request)
    {
        // Validate request
        $request->validate([
            'filename' => 'required|string',
            'invoice_ids' => 'required|string', // JSON-encoded array
        ]);

        // Decode invoice IDs
        $invoiceIds = json_decode($request->input('invoice_ids'), true);
        if (!$invoiceIds) {
            return response()->json(['error' => 'Invalid invoice data'], 400);
        }

        // Initialize Row Number Variable
        DB::statement("SET @row := 0;");

        // Fetch invoice details from the database
        $invoices = DB::table("mbmcomm.import_master as im")
            ->select(
                // DB::raw("(@row := @row + 1) AS serial"),
                "f.file_no",
                DB::raw("CASE WHEN bm.btb_type = '7' THEN mcons.name ELSE s.sup_name END AS sup_name"),
                "im.fab_value",
                "im.inv_no",
                "im.inv_date",
                "bm.lc_number",
                DB::raw("CASE WHEN bm.mr_cat_id = 1 THEN 'FAB' ELSE 'ACC' END as item"),
                DB::raw("COALESCE(GROUP_CONCAT(DISTINCT csc.lc_contract_no ORDER BY csc.lc_contract_no SEPARATOR ', '), '') as lc_contract_nos"),
                // DB::raw("'' as sign")
            )
            ->leftJoin("mbmcomm.btb_master as bm", "bm.id", "im.btb_master_id")
            ->leftJoin("cm_file as f", "f.id", "bm.file_id")
            ->leftJoin("mr_supplier as s", "s.sup_id", "bm.mr_supplier_id")
            ->leftJoin('pms.suppliers as mcons', 'bm.mr_supplier_id', '=', 'mcons.id')

            ->leftJoinSub(
                DB::table("mbmcomm.btb_child as bc1")
                    ->select("bc1.*")
                    ->whereRaw("bc1.amend_no = (SELECT MAX(bc2.amend_no) FROM mbmcomm.btb_child as bc2 WHERE bc2.btb_master_id = bc1.btb_master_id)")
                    ->groupBy("bc1.btb_master_id"),
                "bc",
                "bc.btb_master_id",
                "bm.id"
            )

            ->leftJoin("mbmcomm.btb_child_pi as bcp", "bcp.btb_child_id", "bc.id")
            ->leftJoin("cm_pi_master as cpm", "cpm.id", "bcp.cm_pi_master_id")

            ->leftJoin("cm_pi_details as cpd", "cpd.pi_id", "cpm.id")
            ->leftJoin("cm_sales_contract as csc", "csc.id", "cpd.contract_id")

            ->whereIn('im.id', $invoiceIds)
            ->groupBy("im.id", "f.file_no", "s.sup_name", "im.fab_value", "bm.lc_number", "bm.mr_cat_id")
            ->get();

        // Create a new Spreadsheet
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Set header row
        $headers = ['SL NO.', 'FILE NO.', 'NAME OF SUPPLIER', 'VALUE', 'LC NO.', 'SC NO.', 'ITEM', 'SIGN SPACE'];
        $sheet->fromArray($headers, NULL, 'A1');

        // Set data rows with row merging
        // Set data rows with row merging
        $row = 2;
        $serial = 1;
        foreach ($invoices as $invoice) {
            $nextRow = $row + 2; // Row span of 3

            // Merge cells for row span (3 rows per entry)
            $sheet->mergeCells("A$row:A$nextRow"); // SL NO.
            $sheet->mergeCells("B$row:B$nextRow"); // FILE NO.
            $sheet->mergeCells("C$row:C$nextRow"); // SUPPLIER
            $sheet->mergeCells("D$row:D$nextRow"); // VALUE
            $sheet->mergeCells("E$row:E$nextRow"); // LC NO.
            $sheet->mergeCells("F$row:F$nextRow"); // SC NO.
            $sheet->mergeCells("G$row:G$nextRow"); // ITEM
            $sheet->mergeCells("H$row:H$nextRow"); // SIGN

            // Set vertical alignment for the merged cells
            $sheet->getStyle("A$row:H$nextRow")->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

            // Insert data
            $sheet->fromArray([
                $serial,
                $invoice->file_no,
                $invoice->sup_name . "\n" . $invoice->inv_no . "\n" . $invoice->inv_date, // Line breaks added
                $invoice->fab_value,
                $invoice->lc_number,
                $invoice->lc_contract_nos,
                $invoice->item,
                '',
            ], NULL, "A$row");
            $serial++;

            // Enable text wrapping for column C (where line breaks are used)
            $sheet->getStyle("C$row")->getAlignment()->setWrapText(true);

            // Move to the next available row after merging (skip 3 rows)
            $row += 3;
        }


        // Sanitize filename
        $fileName = preg_replace('/[^A-Za-z0-9_\-\.]/', '_', $request->input('filename'));

        // Return response as Excel download
        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $fileName, [
            "Content-Type" => "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
            "Cache-Control" => "max-age=0",
        ]);
    }


    //Show Entry Form data
    public function showForm()
    {
        $data = [];
        $data['ship_mode'] = DB::table('mbmcomm.setup_shipping_mode')->get();
        $data['local_ship'] = collect($data['ship_mode'])->where('shipping_mode_name', 'Truck')->pluck('id')->first() ?? '';
        $data['shipping_company'] = ShippingCompany::get();
        $data['epz_list'] = Epz::get();
        $data['document_type'] = document_type();
        $data['countryList'] = Country::select('cnt_name', 'cnt_id')->get();
        $data['local_country'] = collect($data['countryList'])->where('cnt_name', 'Bangladesh')->pluck('cnt_id')->first() ?? '';
        $data['importCode'] = $this->autoCode();
        $data['vesselList'] = Vessel::get();
        $data['currencyList'] = Currency::get();
        $data['uomList'] = DB::table('uom')->get();
        $data['uom_conversion'] = DB::table('uom_conversion')->get();
        $data['btb_list'] = [];
        $data['incoterms'] = DB::table("mbmcomm.setup_inco_term")->select('id', 'name')->get();
        return view('commercial/import/consignment_data/consignment_data_entry', compact('data'));
    }

    public function searchBtb(Request $request)
    {
        $data['btb_list'] = DB::table('mbmcomm.btb_master as btb')
            ->select('btb.*', 's.sup_name', 'f.file_no', 'u.hr_unit_short_name', 'b.short_code as bank_short_name')
            ->leftJoin('mr_supplier as s', 'btb.mr_supplier_id', '=', 's.sup_id')
            // ->leftJoin('pms.suppliers as mcons', 'btb.mr_supplier_id', 'mcons.id')
            ->join('cm_file as f', 'btb.file_id', '=', 'f.id')
            ->leftJoin('hr_unit as u', 'f.hr_unit', '=', 'u.hr_unit_id')
            ->leftJoin('bank as b', 'btb.bank_id', '=', 'b.id')
            ->where('btb.lc_number', "LIKE", "%{$request->search}%")
            // ->where('btb.btb_type', "!=", 2)
            ->whereNull('btb.cancel_date')
            ->whereNull('btb.close_date')
            ->orderByDesc('btb.id')
            ->get();
        //get master ids
        $master_ids = $data['btb_list']->pluck('id') ?? [];
        $pi_quantities = DB::table('mbmcomm.btb_child_pi as btb_pi')
            ->whereIn('btb_pi.btb_master_id', $master_ids)
            ->join('cm_pi_master as pi', 'btb_pi.cm_pi_master_id', 'pi.id')
            ->select(
                'btb_pi.btb_master_id',
                DB::raw('SUM(pi.total_pi_qty) as pi_qty')
            )
            ->groupBy('btb_pi.btb_master_id')
            ->get();
        $consignment_date = DB::table('mbmcomm.import_master')->where('btb_master_id', $master_ids)->get();
        $consignment_date_gr_btb = $consignment_date->groupBy('btb_master_id');
        $btb_child = collect(DB::table('mbmcomm.btb_child')->whereIn('btb_master_id', $master_ids)->get());
        collect($data['btb_list'])->map(function ($q, $k) use ($btb_child, $pi_quantities, $consignment_date_gr_btb) {
            $q->total_pi_qty = $pi_quantities->where('btb_master_id', $q->id)->first()->pi_qty ?? 0;
            $q->insurance_cover_no = "";
            $q->pre_imp_con_value = isset($consignment_date_gr_btb[$q->id]) ? $consignment_date_gr_btb[$q->id]->sum('pkg_value') : 0;
            $q->pre_imp_con_value = number_format($q->pre_imp_con_value, 2, '.', '');
            $numItems = count($btb_child->where('btb_master_id', $q->id));

            $i = 0;
            foreach ($btb_child->where('btb_master_id', $q->id) as $btb_child_item) {
                $marine_cover_date = explode('-', $btb_child_item->marine_cover_date) ?? [];
                $q->insurance_cover_no .= $btb_child_item->mc_code . '-' ?? '';
                $q->insurance_cover_no .= $btb_child_item->marine_cover_no ?? '';
                $q->insurance_cover_no .= isset($btb_child_item->marine_cover_date) ? '/' . $marine_cover_date[1]  . '/' . $marine_cover_date[0]  : '';

                if (++$i != $numItems) {
                    $q->insurance_cover_no .= ', ';
                }
            }

            $q->item_name = "";
            $mr_cat_ids = explode(',', $q->mr_cat_id);
            $q->item_ids = $mr_cat_ids;

            $numItems = count($mr_cat_ids);
            $i = 0;
            if($q->btb_type == 7){
                $r = DB::table('pms.products')->whereIn('id', $mr_cat_ids)->pluck('name')->implode(', ');
                $q->item_name .= $r;
            } else {
                foreach ($mr_cat_ids as $key => $cat_id) {
                    if ($cat_id == '1') {
                        $q->item_name .= 'Fab';
                    } else {
                        $q->item_name .= 'Acc';
                    }
                    if (++$i != $numItems) {
                        $q->item_name .= ', ';
                    }
                }    
            }
            
            return $q;
        });

        return $data['btb_list'];
    }

    //generate import data auto code
    public function autoCode()
    {
        $length = 8;
        $randstr = "";
        srand((float) microtime() * 1000000);
        //our array add all letters and numbers if you wish
        $chars = array('0', '1', '2', '3', '4', '5', '6', '7', '8', '9');
        for ($rand = 1; $rand <= $length; $rand++) {
            $random = rand(0, count($chars) - 1);
            $randstr .= $chars[$random];
        }
        return ($randstr . '/' . date('y/m/d'));
    }

    public function checkPiQtyByLc($ilc_no)
    {
        $cm_pi = DB::table('cm_pi_master AS cpm')
            ->select('cpm.*')
            ->Join('cm_pi_forwarding_details AS cd', 'cd.cm_pi_master_id', 'cpm.id')
            ->leftJoin('cm_btb AS b', 'b.cm_pi_forwarding_master_id', 'cd.cm_pi_forwarding_master_id')
            ->where('b.id', $ilc_no)
            ->get();
        $total_rem = 0;
        foreach ($cm_pi as $key => $pi) {
            $master = DB::table('cm_pi_bom')->where('cm_pi_master_id', $pi->id)->sum('pi_qty');
            $invoice = DB::table('cm_invoice_pi_bom')->where('cm_pi_master_id', $pi->id)->sum('shipped_qty');

            $total_rem += ($master - $invoice);
        }

        return $total_rem;
    }

    public function storeForm(Request $request)
    {
        $inputField = json_decode($request->inputField, true);

        $validator = Validator::make($inputField, [
            'transport_doc_no' => 'required|unique:mysql_commercial.mbmcomm.import_master,transp_doc_no1',
            'transport_doc_date' => 'required',
            'package' => 'required',
            'ilc_nbr' => 'required', //unique:mysql_commercial.mbmcomm.import_master,btb_master_id
            'ship_mode' => 'required',
        ]);
        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data['message'][] = $message;
            }
            $data['type'] = 'error';
            return $data;
        } else {
            $btb = DB::table('mbmcomm.btb_master')->where('id', $inputField['ilc_nbr'])->first();
            $consignment_date = DB::table('mbmcomm.import_master')->where('btb_master_id', $inputField['ilc_nbr'])->get();


            if ($inputField['pkg_value'] + $consignment_date->sum('pkg_value') >  $btb->total_amend_amount) {
                $data['message'] = "Value must be less than or equal total Consignment Value and Pre. Imp Con Value!";
                $data['type'] = 'error';
                return $data;
            }
        }

        DB::beginTransaction();
        try {
            $inputField = (object) $inputField;
            $btma_dir = null;
            $mushok_dir = null;
            if ($request->hasFile('btmafile')) {
                $btma_filename = time() . "-" . $request->btmafile->getClientOriginalName();

                $btma_directory = 'assets/files/commercial/import/btma/' . date("Y") . '/' . date("m") . '/' . date("d") . '/';
                if (!is_dir($btma_directory)) {
                    mkdir($btma_directory, 0755, true);
                }
                $btma_directory = '/' . $btma_directory;
                $request->btmafile->move(public_path($btma_directory), $btma_filename);

                $btma_dir = $btma_directory . $btma_filename;
            }

            if ($request->hasFile('mushokfile')) {
                $mushok_filename = time() . "-" . $request->mushokfile->getClientOriginalName();

                $mushok_directory = 'assets/files/commercial/import/mushok/' . date("Y") . '/' . date("m") . '/' . date("d") . '/';
                if (!is_dir($mushok_directory)) {
                    mkdir($mushok_directory, 0755, true);
                }
                $mushok_directory = '/' . $mushok_directory;
                $request->mushokfile->move(public_path($mushok_directory), $mushok_filename);

                $mushok_dir = $mushok_directory . $mushok_filename;
            }
            $import_master_id = DB::table('mbmcomm.import_master')->insertGetId([
                'imp_code' => $inputField->import_code ?? null,
                'btb_master_id' => $inputField->ilc_nbr ?? null,
                'inco_term_id' => $inputField->inco_term_id ?? null,
                'hscode' => $inputField->hscode ?? null,
                'country_id' => $inputField->country ?? null,
                'port_id' => $inputField->port ?? null,
                'ship_company_id' => $inputField->ship_co ?? null,
                'ship_mode_id' => $inputField->ship_mode ?? null,
                'freight' => $inputField->freight ?? null,
                'fcl' => $inputField->fcl ?? null,
                'doc_type' => $inputField->doc_type ?? null,
                'doc_entry_date' => $inputField->doc_entry_date ?? null,
                'transp_doc_no1' => $inputField->transport_doc_no ?? null,
                'transp_doc_no2' => $inputField->transport_doc_ref ?? null,
                'transp_doc_date' => $inputField->transport_doc_date ?? null,
                'weight' => $inputField->weight ?? null,
                'cubic_measurement' => $inputField->cbm ?? null,
                'package' => $inputField->package ?? null,
                'pkg_uom_id' => $inputField->pkg_uom_id ?? null,
                'pkg_value' => $inputField->pkg_value ?? null,
                'pkg_currency_id' => $inputField->pkg_currency_id ?? null,
                'fab_qty' => $inputField->fab_qty ?? null,
                'fab_uom_id' => $inputField->f_uom ?? null,
                'fab_value' => $inputField->pkg_value ?? null,
                'acc_qty' => $inputField->acc_qty ?? null,
                'acc_uom_id' => $inputField->acc_uom ?? null,
                'mother_voyage_vessel_no' => $inputField->mother_voyage_no ?? null,
                'feeder_voyage_vessel_no' => $inputField->feeder_voyage_no ?? null,
                'freight_charge' => $inputField->freight_charge ?? 0,
                'epz_id' => $inputField->epz_id ?? null,
                'vessel_id' => $inputField->mother_vessel ?? null,
                'vessel_id_1' => $inputField->mother_vessel1 ?? null,
                'inv_no' => $inputField->inv_no ?? null,
                'inv_date' => $inputField->inv_date ?? null,
                'btma_path' => $btma_dir ?? null,
                'mushok_path' => $mushok_dir ?? null,
                'btma_no' => $inputField->btma_no ??  null,
                'btma_date' => $inputField->btma_date ??  null,
                'mushok_no' => $inputField->mushok_no ??  null,
                'mushok_date' => $inputField->mushok_date ??  null,
                'pi_type' => $inputField->pi_type ??  null,
                'doc_recv_date' => $inputField->doc_recv_date ??  null,
                'comments' => $inputField->comments ??  null,
                'delivery' => isset($inputField->delivery) && $inputField->delivery != "0000-00-00" && $inputField->delivery != "" ? $inputField->delivery : null,
                'packing_status' => isset($inputField->delivery) && $inputField->delivery != "0000-00-00" && $inputField->delivery != "" ? 2 : null,
                'status' => $inputField->status ??  null,
                'created_by' => auth()->user()->id,
            ]);

            if ($import_master_id) {
                if ($inputField->lc_status == "Local" && $inputField->item == "Fab" && isset($inputField->btma_no)) {
                    $bill_of_entry = new BillOfEntry;
                    $bill_of_entry->import_master_id = $import_master_id;
                    $bill_of_entry->entry_no = $inputField->btma_no ??  null;
                    $bill_of_entry->entry_date = $inputField->btma_date ??  null;
                    $bill_of_entry->created_by = auth()->user()->id;
                    $bill_of_entry->save();
                }

                // dd($inputField->pi);
                $new_import_child_pi = [];
                $pi_import_data_update = [];
                if(count($inputField->pi) > 0)
                {
                    foreach ($inputField->pi as $pi) {
                        $import_child_id = DB::table('mbmcomm.import_child')->insertGetId([
                            'import_id' => $import_master_id,
                            'cm_pi_master_id' => $pi['pi_id'],
                            'total_qty' => $pi['imp_qty'] ?? null,
                            'total_value' => $pi['imp_value'] ?? null,
                            'fabric_qty' => $pi['fabric_qty'] ?? null,
                            'freight_charge' => $pi['freight_charge'] ?? null,
                            'created_by' => auth()->user()->id,
                        ]);

                        foreach ($pi['final_pi_info'] as $pi_item) {
        
                            $import_child_item_details_id = DB::table('mbmcomm.import_child_item_details')->insertGetId([
                                'mr_cat_item_id' => $pi_item['mr_cat_item_id'] ?? null,
                                'mr_cat_item_mcat_id' => $pi_item['mr_cat_item_mcat_id'] ?? null,
                                'import_id' => $import_master_id ?? null,
                                'import_child_id' => $import_child_id ?? null,
                                'cm_pi_master_id' => $pi_item['cm_pi_master_id'] ?? null,
                                'cm_pi_details_id' => $pi_item['cm_pi_details_id'] ?? null,
                                'order_id' => $pi_item['order_id'] ?? null,
                                'uom' => $pi_item['uom'] ?? null,
                                'pi_qty' => $pi_item['pi_qty'] ?? null,
                                'pi_value' => $pi_item['pi_value'] ?? null,
                                'prev_imp_qty' => $pi_item['prev_imp_qty'] ?? null,
                                'prev_imp_value' => $pi_item['prev_imp_value'] ?? null,
                                'qty' => $pi_item['imp_qty'] ?? null,
                                'imp_value' => $pi_item['imp_value'] ?? null,
                                'imp_price' => ($pi_item['imp_value']) > 0 && ($pi_item['imp_qty'] > 0) ? number_format(($pi_item['imp_value'] / $pi_item['imp_qty']),2,'.','') : 0,
                                'depends_on' => $pi_item['depends_on'] ?? null,
                                'art_id' => $pi_item['art_id'] ?? null,
                            ]);

                            foreach ($pi_item['details'] as $details) {
                                if($details['checked'] != true){
                                    continue;
                                }
        
                                $new_import_child_pi[] = [
                                    'import_child_item_details_id' => $import_child_item_details_id,
                                    'import_child_id' => $import_child_id,
                                    'import_id' => $import_master_id ?? null,
                                    'cm_pi_master_id' => $pi_item['cm_pi_master_id'] ?? null,
                                    'cm_pi_details_id' => $pi_item['cm_pi_details_id'] ?? null,
                                    'cm_pi_size_details_id' => $details['cm_pi_size_details_id'] ?? null,
                                    'mr_cat_item_id' => $pi_item['mr_cat_item_id'] ?? null,
                                    'mr_cat_item_mcat_id' => $pi_item['mr_cat_item_mcat_id'] ?? null,
                                    'clr_id' => $details['clr_id'] ?? null,
                                    'po_id' => $details['po_id'] ?? null,
                                    'mr_product_size_id' => $details['size_id'] ?? null,
                                    'mr_product_size_name' => $details['mr_product_size_name'] ?? null,
                                    'tape_id' => $details['tape_id'] ?? null,
                                    'size_length' => $details['size_length'] ?? null,
                                    'pc_nine' => $details['clr_addt_name'] ?? null,
                                    'shade_id' => $details['shade_id'] ?? null,
                                    'brand_id' => $details['brand'] ?? null,
                                    'tex_id' => $details['tex_id'] ?? null,
                                    'pi_qty' => $details['pi_qty'] ?? null,
                                    'pi_value' => $details['pi_value'] ?? null,
                                    'pi_unit_price' => $details['pi_price'] ?? null,
                                    'qty' => $details['imp_qty'] ?? null,
                                    'imp_value' => $details['imp_value'] ?? null,
                                    'imp_price' => $details['imp_price'] ?? null,
                                    'uom' => $details['uom'] ?? null,
                                    'imp_uom' => $details['uom'] ?? null,
                                    'depends_on' => $details['depends_on'] ?? null,
                                    'order_id' => $details['order_id'] ?? null,
                                    'consumption' => $details['pi_unit_consumption'] ?? null,
                                    'garment_qty' => $details['garment_qty'] ?? null,
                                    'cm_pi_zipper_details_id' => isset($details['cm_pi_zipper_details_id']) ? $details['cm_pi_zipper_details_id'] : null,
                                    'country_id' => $details['cnt_id'] ?? null,
                                ];
                                if(!empty($details['cm_pi_size_details_id']))
                                {
                                    $pi_import_data_update[] = [
                                        'id' => $details['cm_pi_size_details_id'],
                                        'import_qty' => $details['imp_qty'],
                                        'import_value' => $details['imp_value'],
                                    ];
                                }
                                

                            }
                        }
                        
                    }
                }

                if (!empty($new_import_child_pi)) {
                    $inserted = DB::table('mbmcomm.import_child_pi')->insert($new_import_child_pi);
                    if($inserted && !empty($pi_import_data_update)){
                        foreach($pi_import_data_update as $pi_update){
                            $sizeDetails = CmPiSizeDetail::find($pi_update['id']);
                            if($sizeDetails)
                            {
                                $sizeDetails->import_qty += $pi_update['import_qty'] ?? 0;
                                $sizeDetails->import_value += $pi_update['import_value'] ?? 0;
                                $sizeDetails->save();
                            }
                            
                        }
                    }
                }
                $import_child_container = [];
                foreach ($inputField->container as $container) {
                    $import_child_container[] = [
                        'import_id' => $import_master_id,
                        'name' => $container['container_name'] ?? null,
                        'size' => $container['container_size'] ?? null,
                    ];
                }
                DB::table('mbmcomm.import_child_container')->insert($import_child_container);
            }
            if (isset($inputField->status) && $inputField->status == '1') {
                $data["btn_link"] = url("commercial/import/local_chalan/list");
                $data["subject"] = "A new Consignment BL No. $inputField->transport_doc_no Create";
                $data['body'] = 'This is to inform you that a new Consignment BL NO. <b>"' . $inputField->transport_doc_no . '"</b> has been sent by <b>' . auth()->user()->name . '</b>.';
                $users = User::permission("Consignment Created Notification")->get();

                if (!$users->isEmpty()) {
                    foreach ($users as $user) {
                        $user->notify(
                            (new NotifyWithEmail($data))->delay(
                                now()->addSeconds(2)
                            )
                        );
                    }
                }
                $data["type"] = "success";
                $data["message"] = "BL No. $inputField->transport_doc_no Successfully Updated";
            }

            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Successfully Consignment insert';
            $data['id'] = $import_master_id;
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }

    #----Import Data List----------/
    public function showList()
    {
        // $import_child_pi = DB::table('mbmcomm.import_child_pi')->get();
        // $imp_pi = $import_child_pi->groupBy('import_child_item_details_id');
        // $item_details = DB::table('mbmcomm.import_child_item_details')->get()->keyBy('id');
        // foreach ($imp_pi as $key => $pi) {
        //     if(isset($item_details[$key]) && ($item_details[$key]->imp_value == null || $item_details[$key]->imp_value == 0)){
        //         $imp_value=$pi->sum('imp_value')??0;
        //         if($imp_value!=0){
        //             DB::table('mbmcomm.import_child_item_details')->where('id', $key)->update(['imp_value' => $imp_value]);
        //         }
        //     }
        // }
        // dd(';;');
        //pi_revision_price update cm_pi_details table
        // $cm_pi_details = DB::table('cm_pi_details')->get();
        // foreach ($cm_pi_details as $dtls) {
        //     if (isset($dtls->pi_revision_value)) {
        //         $pi_revision_price=number_format( $dtls->pi_revision_value / $dtls->pi_qty, 3, '.', ' ' );
        //         DB::table('cm_pi_details')->where('id', $dtls->id)->update(['pi_revision_price' => $pi_revision_price]);
        //     }
        // }

        // $data = DB::table('mbmcomm.import_master AS a')
        //     ->select('a.*', 'b.lc_number', 'b.lc_status', 'c.cnt_name', 'd.port_name', 'e.shipping_mode_name', 'f.short_name AS shipping_company_name', 'cf.file_no', 'boe.control_bank_sub_date', 's.sup_name')
        //     ->join('mbmcomm.btb_master AS b', 'a.btb_master_id', 'b.id')
        //     ->leftJoin('cm_file AS cf', 'b.file_id', 'cf.id')
        //     ->leftJoin('mr_country AS c', 'a.country_id', 'c.cnt_id')
        //     ->leftJoin('mr_port AS d', 'a.port_id', 'd.id')
        //     ->leftJoin('mbmcomm.setup_shipping_mode AS e', 'a.ship_mode_id', 'e.id')
        //     ->leftjoin('mbmcomm.setup_shipping_company_name AS f', 'a.ship_company_id', 'f.id')
        //     ->leftjoin('mbmcomm.bill_of_entries AS boe', 'a.id', 'boe.import_master_id')
        //     ->leftjoin('mr_supplier as s', 'b.mr_supplier_id', '=', 's.sup_id')
        //     ->orderByDesc('a.id')
        //     ->get();
        $data = [];
        $shipModes = SetupShippingMode::toBase()->select('shipping_mode_name', 'id')->get();
        $suppliers = DB::table('mr_supplier')->select('sup_name', 'sup_id')->orderBy('sup_id','asc')->get();
        // $mcon_suppliers = DB::table('pms.suppliers')->select('name as sup_name', 'id as sup_id')->orderBy('name','asc')->get();
        $mcon_suppliers = collect([]);
        $incoterms = DB::table('mbmcomm.setup_inco_term')->select('name', 'id')->get();
        // dd($suppliers);
        // $ports = DB::table('mr_port')->select('port_name', 'id')->get()->keyBy('id');
        // $shipping_companies = DB::table('mbmcomm.setup_shipping_company_name')->select('short_name', 'id','ship_company_name')->get()->keyBy('id');
        $permission['packing_entry'] = auth()->user()->can('Commercial Packing Entry');
        $permission['carton_entry'] = auth()->user()->can('Commercial Carton Entry');

        return view('commercial/import/local_chalan/local_chalan_list', compact('data', 'shipModes', 'suppliers','incoterms', 'permission', 'mcon_suppliers'));
    }

    public function consignmentListExportCSV()
    {
        $exportRequestInfo = json_decode(request()->get('q'));
        $columns = $exportRequestInfo->columns;
        $filter = $exportRequestInfo->filter;

        $data = DB::table('mbmcomm.import_master AS a')
            ->select(
                'a.*',
                'b.lc_number',
                'b.lc_status',
                'c.cnt_name',
                'd.port_name',
                'e.shipping_mode_name',
                'f.short_name AS shipping_company_name',
                'cf.file_no',
                'boe.control_bank_sub_date',
                's.sup_name'
            )
            ->join('mbmcomm.btb_master AS b', 'a.btb_master_id', 'b.id')
            ->leftJoin('cm_file AS cf', 'b.file_id', 'cf.id')
            ->leftJoin('mr_country AS c', 'a.country_id', 'c.cnt_id')
            ->leftJoin('mr_port AS d', 'a.port_id', 'd.id')
            ->leftJoin('mbmcomm.setup_shipping_mode AS e', 'a.ship_mode_id', 'e.id')
            ->leftjoin('mbmcomm.setup_shipping_company_name AS f', 'a.ship_company_id', 'f.id')
            ->leftjoin('mbmcomm.bill_of_entries AS boe', 'a.id', 'boe.import_master_id')
            ->leftjoin('mr_supplier as s', 'b.mr_supplier_id', '=', 's.sup_id')
            ->when($filter->search, function ($q) use ($filter) {
                $q->where('b.lc_number', 'like', "%{$filter->search}%")
                    ->orWhere('b.lc_status', 'like', "%{$filter->search}%")
                    ->orWhere('c.cnt_name', 'like', "%{$filter->search}%")
                    ->orWhere('d.port_name', 'like', "%{$filter->search}%")
                    ->orWhere('e.shipping_mode_name', 'like', "%{$filter->search}%")
                    ->orWhere('f.short_name', 'like', "%{$filter->search}%")
                    ->orWhere('cf.file_no', 'like', "%{$filter->search}%")
                    ->orWhere('boe.control_bank_sub_date', 'like', "%{$filter->search}%")
                    ->orWhere('inv_no', 'like', "%{$filter->search}%")
                    ->orWhere('imp_code', 'like', "%{$filter->search}%")
                    ->orWhere('transp_doc_no1', 'like', "%{$filter->search}%")
                    ->orWhere('transp_doc_no2', 'like', "%{$filter->search}%")
                    ->orWhere('transp_doc_date', 'like', "%{$filter->search}%")
                    ->orWhere('package', 'like', "%{$filter->search}%")
                    ->orWhere('pkg_value', 'like', "%{$filter->search}%")
                    ->orWhere('delivery', 'like', "%{$filter->search}%")
                    ->orWhere('s.sup_name', 'like', "%{$filter->search}%");
            })
            ->when($filter->supplier, function ($q) use ($filter) {
                $q->where('mr_supplier_id', $filter->supplier);
            })
            ->when($filter->file_no, function ($q) use ($filter) {
                $q->where('cf.file_no', $filter->file_no);
            })
            ->when($filter->ilc_no, function ($q) use ($filter) {
                $q->where('b.lc_number', $filter->ilc_no);
            })
            ->when($filter->type, function ($q) use ($filter) {
                $q->where('b.lc_status', $filter->type);
            })
            ->when($filter->ship_mode, function ($q) use ($filter) {
                $q->where('ship_mode_id', $filter->ship_mode);
            })
            ->when($filter->sg_invoice_no, function ($q) use ($filter) {
                $q->where('imp_code', $filter->sg_invoice_no);
            })
            ->when($filter->invoice_no, function ($q) use ($filter) {
                $q->where('inv_no', $filter->invoice_no);
            })
            ->when($filter->bl_no, function ($q) use ($filter) {
                $q->where('transp_doc_no1', $filter->bl_no);
            })
            ->when($filter->house_bl, function ($q) use ($filter) {
                $q->where('transp_doc_no2', $filter->house_bl);
            })
            ->when($filter->bl_date, function ($q) use ($filter) {
                $q->where('transp_doc_date', $filter->bl_date);
            })
            ->when($filter->pkg, function ($q) use ($filter) {
                $q->where('package', $filter->pkg);
            })
            ->when($filter->value, function ($q) use ($filter) {
                $q->where('pkg_value', $filter->value);
            })
            ->when($filter->bill_of_entry_sub_date, function ($q) use ($filter) {
                $q->where('boe.control_bank_sub_date', $filter->bill_of_entry_sub_date);
            })
            ->when($filter->delivery_date, function ($q) use ($filter) {
                $q->where('delivery', $filter->delivery_date);
            })
            ->when($filter->orderBy && $filter->orderDir, function ($q) use ($filter) {
                $q->orderBy($filter->orderBy, $filter->orderDir);
            })
            ->when(!$filter->orderBy && !$filter->orderDir, function ($q) use ($filter) {
                $q->orderByDesc('a.id');
            })
            ->get();

        return Excel::download(new ConsignmentListExport($data, $columns), 'Consignment-list.csv');
    }

    public function consignmentListExportExcel()
    {
        $exportRequestInfo = json_decode(request()->get('q'));
        $columns = $exportRequestInfo->columns;
        $filter = $exportRequestInfo->filter;

        $data = DB::table('mbmcomm.import_master AS a')
            ->select(
                'a.*',
                'b.lc_number',
                'b.lc_status',
                'c.cnt_name',
                'd.port_name',
                'e.shipping_mode_name',
                'f.short_name AS shipping_company_name',
                'cf.file_no',
                'boe.control_bank_sub_date',
                's.sup_name'
            )
            ->join('mbmcomm.btb_master AS b', 'a.btb_master_id', 'b.id')
            ->leftJoin('cm_file AS cf', 'b.file_id', 'cf.id')
            ->leftJoin('mr_country AS c', 'a.country_id', 'c.cnt_id')
            ->leftJoin('mr_port AS d', 'a.port_id', 'd.id')
            ->leftJoin('mbmcomm.setup_shipping_mode AS e', 'a.ship_mode_id', 'e.id')
            ->leftjoin('mbmcomm.setup_shipping_company_name AS f', 'a.ship_company_id', 'f.id')
            ->leftjoin('mbmcomm.bill_of_entries AS boe', 'a.id', 'boe.import_master_id')
            ->leftjoin('mr_supplier as s', 'b.mr_supplier_id', '=', 's.sup_id')
            ->when($filter->search, function ($q) use ($filter) {
                $q->where('b.lc_number', 'like', "%{$filter->search}%")
                    ->orWhere('b.lc_status', 'like', "%{$filter->search}%")
                    ->orWhere('c.cnt_name', 'like', "%{$filter->search}%")
                    ->orWhere('d.port_name', 'like', "%{$filter->search}%")
                    ->orWhere('e.shipping_mode_name', 'like', "%{$filter->search}%")
                    ->orWhere('f.short_name', 'like', "%{$filter->search}%")
                    ->orWhere('cf.file_no', 'like', "%{$filter->search}%")
                    ->orWhere('boe.control_bank_sub_date', 'like', "%{$filter->search}%")
                    ->orWhere('inv_no', 'like', "%{$filter->search}%")
                    ->orWhere('imp_code', 'like', "%{$filter->search}%")
                    ->orWhere('transp_doc_no1', 'like', "%{$filter->search}%")
                    ->orWhere('transp_doc_no2', 'like', "%{$filter->search}%")
                    ->orWhere('transp_doc_date', 'like', "%{$filter->search}%")
                    ->orWhere('package', 'like', "%{$filter->search}%")
                    ->orWhere('pkg_value', 'like', "%{$filter->search}%")
                    ->orWhere('delivery', 'like', "%{$filter->search}%")
                    ->orWhere('s.sup_name', 'like', "%{$filter->search}%");
            })
            ->when($filter->supplier, function ($q) use ($filter) {
                $q->where('mr_supplier_id', $filter->supplier);
            })
            ->when($filter->file_no, function ($q) use ($filter) {
                $q->where('cf.file_no', $filter->file_no);
            })
            ->when($filter->ilc_no, function ($q) use ($filter) {
                $q->where('b.lc_number', $filter->ilc_no);
            })
            ->when($filter->type, function ($q) use ($filter) {
                $q->where('b.lc_status', $filter->type);
            })
            ->when($filter->ship_mode, function ($q) use ($filter) {
                $q->where('ship_mode_id', $filter->ship_mode);
            })
            ->when($filter->sg_invoice_no, function ($q) use ($filter) {
                $q->where('imp_code', $filter->sg_invoice_no);
            })
            ->when($filter->invoice_no, function ($q) use ($filter) {
                $q->where('inv_no', $filter->invoice_no);
            })
            ->when($filter->bl_no, function ($q) use ($filter) {
                $q->where('transp_doc_no1', $filter->bl_no);
            })
            ->when($filter->house_bl, function ($q) use ($filter) {
                $q->where('transp_doc_no2', $filter->house_bl);
            })
            ->when($filter->bl_date, function ($q) use ($filter) {
                $q->where('transp_doc_date', $filter->bl_date);
            })
            ->when($filter->pkg, function ($q) use ($filter) {
                $q->where('package', $filter->pkg);
            })
            ->when($filter->value, function ($q) use ($filter) {
                $q->where('pkg_value', $filter->value);
            })
            ->when($filter->bill_of_entry_sub_date, function ($q) use ($filter) {
                $q->where('boe.control_bank_sub_date', $filter->bill_of_entry_sub_date);
            })
            ->when($filter->delivery_date, function ($q) use ($filter) {
                $q->where('delivery', $filter->delivery_date);
            })
            ->when($filter->orderBy && $filter->orderDir, function ($q) use ($filter) {
                $q->orderBy($filter->orderBy, $filter->orderDir);
            })
            ->when(!$filter->orderBy && !$filter->orderDir, function ($q) use ($filter) {
                $q->orderByDesc('a.id');
            })
            ->get();

        return Excel::download(new ConsignmentListExport($data, $columns), 'Consignment-list.xlsx');
    }

    public function consignmentListExportPDF()
    {
        $exportRequestInfo = json_decode(request()->get('q'));
        $columns = $exportRequestInfo->columns;
        $filter = $exportRequestInfo->filter;

        $data = DB::table('mbmcomm.import_master AS a')
            ->select(
                'a.*',
                'b.lc_number',
                'b.lc_status',
                'c.cnt_name',
                'd.port_name',
                'e.shipping_mode_name',
                'f.short_name AS shipping_company_name',
                'cf.file_no',
                'boe.control_bank_sub_date',
                's.sup_name'
            )
            ->join('mbmcomm.btb_master AS b', 'a.btb_master_id', 'b.id')
            ->leftJoin('cm_file AS cf', 'b.file_id', 'cf.id')
            ->leftJoin('mr_country AS c', 'a.country_id', 'c.cnt_id')
            ->leftJoin('mr_port AS d', 'a.port_id', 'd.id')
            ->leftJoin('mbmcomm.setup_shipping_mode AS e', 'a.ship_mode_id', 'e.id')
            ->leftjoin('mbmcomm.setup_shipping_company_name AS f', 'a.ship_company_id', 'f.id')
            ->leftjoin('mbmcomm.bill_of_entries AS boe', 'a.id', 'boe.import_master_id')
            ->leftjoin('mr_supplier as s', 'b.mr_supplier_id', '=', 's.sup_id')
            ->when($filter->search, function ($q) use ($filter) {
                $q->where('b.lc_number', 'like', "%{$filter->search}%")
                    ->orWhere('b.lc_status', 'like', "%{$filter->search}%")
                    ->orWhere('c.cnt_name', 'like', "%{$filter->search}%")
                    ->orWhere('d.port_name', 'like', "%{$filter->search}%")
                    ->orWhere('e.shipping_mode_name', 'like', "%{$filter->search}%")
                    ->orWhere('f.short_name', 'like', "%{$filter->search}%")
                    ->orWhere('cf.file_no', 'like', "%{$filter->search}%")
                    ->orWhere('boe.control_bank_sub_date', 'like', "%{$filter->search}%")
                    ->orWhere('inv_no', 'like', "%{$filter->search}%")
                    ->orWhere('imp_code', 'like', "%{$filter->search}%")
                    ->orWhere('transp_doc_no1', 'like', "%{$filter->search}%")
                    ->orWhere('transp_doc_no2', 'like', "%{$filter->search}%")
                    ->orWhere('transp_doc_date', 'like', "%{$filter->search}%")
                    ->orWhere('package', 'like', "%{$filter->search}%")
                    ->orWhere('pkg_value', 'like', "%{$filter->search}%")
                    ->orWhere('delivery', 'like', "%{$filter->search}%")
                    ->orWhere('s.sup_name', 'like', "%{$filter->search}%");
            })
            ->when($filter->supplier, function ($q) use ($filter) {
                $q->where('mr_supplier_id', $filter->supplier);
            })
            ->when($filter->file_no, function ($q) use ($filter) {
                $q->where('cf.file_no', $filter->file_no);
            })
            ->when($filter->ilc_no, function ($q) use ($filter) {
                $q->where('b.lc_number', $filter->ilc_no);
            })
            ->when($filter->type, function ($q) use ($filter) {
                $q->where('b.lc_status', $filter->type);
            })
            ->when($filter->ship_mode, function ($q) use ($filter) {
                $q->where('ship_mode_id', $filter->ship_mode);
            })
            ->when($filter->sg_invoice_no, function ($q) use ($filter) {
                $q->where('imp_code', $filter->sg_invoice_no);
            })
            ->when($filter->invoice_no, function ($q) use ($filter) {
                $q->where('inv_no', $filter->invoice_no);
            })
            ->when($filter->bl_no, function ($q) use ($filter) {
                $q->where('transp_doc_no1', $filter->bl_no);
            })
            ->when($filter->house_bl, function ($q) use ($filter) {
                $q->where('transp_doc_no2', $filter->house_bl);
            })
            ->when($filter->bl_date, function ($q) use ($filter) {
                $q->where('transp_doc_date', $filter->bl_date);
            })
            ->when($filter->pkg, function ($q) use ($filter) {
                $q->where('package', $filter->pkg);
            })
            ->when($filter->value, function ($q) use ($filter) {
                $q->where('pkg_value', $filter->value);
            })
            ->when($filter->bill_of_entry_sub_date, function ($q) use ($filter) {
                $q->where('boe.control_bank_sub_date', $filter->bill_of_entry_sub_date);
            })
            ->when($filter->delivery_date, function ($q) use ($filter) {
                $q->where('delivery', $filter->delivery_date);
            })
            ->when($filter->orderBy && $filter->orderDir, function ($q) use ($filter) {
                $q->orderBy($filter->orderBy, $filter->orderDir);
            })
            ->when(!$filter->orderBy && !$filter->orderDir, function ($q) use ($filter) {
                $q->orderByDesc('a.id');
            })
            ->get();

        $pdf = Pdf::loadView('commercial.import.local_chalan.consignment_list_pdf', compact('data', 'columns'))
            ->setPaper('a4', 'landscape');
        return $pdf->download('Consignment-list.pdf');
    }

    public function consignmentListExportPrint()
    {
        $exportRequestInfo = json_decode(request()->get('q'));
        $columns = $exportRequestInfo->columns;
        $filter = $exportRequestInfo->filter;

        $data = DB::table('mbmcomm.import_master AS a')
            ->select(
                'a.*',
                'b.lc_number',
                'b.lc_status',
                'c.cnt_name',
                'd.port_name',
                'e.shipping_mode_name',
                'f.short_name AS shipping_company_name',
                'cf.file_no',
                'boe.control_bank_sub_date',
                's.sup_name'
            )
            ->join('mbmcomm.btb_master AS b', 'a.btb_master_id', 'b.id')
            ->leftJoin('cm_file AS cf', 'b.file_id', 'cf.id')
            ->leftJoin('mr_country AS c', 'a.country_id', 'c.cnt_id')
            ->leftJoin('mr_port AS d', 'a.port_id', 'd.id')
            ->leftJoin('mbmcomm.setup_shipping_mode AS e', 'a.ship_mode_id', 'e.id')
            ->leftjoin('mbmcomm.setup_shipping_company_name AS f', 'a.ship_company_id', 'f.id')
            ->leftjoin('mbmcomm.bill_of_entries AS boe', 'a.id', 'boe.import_master_id')
            ->leftjoin('mr_supplier as s', 'b.mr_supplier_id', '=', 's.sup_id')
            ->when($filter->search, function ($q) use ($filter) {
                $q->where('b.lc_number', 'like', "%{$filter->search}%")
                    ->orWhere('b.lc_status', 'like', "%{$filter->search}%")
                    ->orWhere('c.cnt_name', 'like', "%{$filter->search}%")
                    ->orWhere('d.port_name', 'like', "%{$filter->search}%")
                    ->orWhere('e.shipping_mode_name', 'like', "%{$filter->search}%")
                    ->orWhere('f.short_name', 'like', "%{$filter->search}%")
                    ->orWhere('cf.file_no', 'like', "%{$filter->search}%")
                    ->orWhere('boe.control_bank_sub_date', 'like', "%{$filter->search}%")
                    ->orWhere('inv_no', 'like', "%{$filter->search}%")
                    ->orWhere('imp_code', 'like', "%{$filter->search}%")
                    ->orWhere('transp_doc_no1', 'like', "%{$filter->search}%")
                    ->orWhere('transp_doc_no2', 'like', "%{$filter->search}%")
                    ->orWhere('transp_doc_date', 'like', "%{$filter->search}%")
                    ->orWhere('package', 'like', "%{$filter->search}%")
                    ->orWhere('pkg_value', 'like', "%{$filter->search}%")
                    ->orWhere('delivery', 'like', "%{$filter->search}%")
                    ->orWhere('s.sup_name', 'like', "%{$filter->search}%");
            })
            ->when($filter->supplier, function ($q) use ($filter) {
                $q->where('mr_supplier_id', $filter->supplier);
            })
            ->when($filter->file_no, function ($q) use ($filter) {
                $q->where('cf.file_no', $filter->file_no);
            })
            ->when($filter->ilc_no, function ($q) use ($filter) {
                $q->where('b.lc_number', $filter->ilc_no);
            })
            ->when($filter->type, function ($q) use ($filter) {
                $q->where('b.lc_status', $filter->type);
            })
            ->when($filter->ship_mode, function ($q) use ($filter) {
                $q->where('ship_mode_id', $filter->ship_mode);
            })
            ->when($filter->sg_invoice_no, function ($q) use ($filter) {
                $q->where('imp_code', $filter->sg_invoice_no);
            })
            ->when($filter->invoice_no, function ($q) use ($filter) {
                $q->where('inv_no', $filter->invoice_no);
            })
            ->when($filter->bl_no, function ($q) use ($filter) {
                $q->where('transp_doc_no1', $filter->bl_no);
            })
            ->when($filter->house_bl, function ($q) use ($filter) {
                $q->where('transp_doc_no2', $filter->house_bl);
            })
            ->when($filter->bl_date, function ($q) use ($filter) {
                $q->where('transp_doc_date', $filter->bl_date);
            })
            ->when($filter->pkg, function ($q) use ($filter) {
                $q->where('package', $filter->pkg);
            })
            ->when($filter->value, function ($q) use ($filter) {
                $q->where('pkg_value', $filter->value);
            })
            ->when($filter->bill_of_entry_sub_date, function ($q) use ($filter) {
                $q->where('boe.control_bank_sub_date', $filter->bill_of_entry_sub_date);
            })
            ->when($filter->delivery_date, function ($q) use ($filter) {
                $q->where('delivery', $filter->delivery_date);
            })
            ->when($filter->orderBy && $filter->orderDir, function ($q) use ($filter) {
                $q->orderBy($filter->orderBy, $filter->orderDir);
            })
            ->when(!$filter->orderBy && !$filter->orderDir, function ($q) use ($filter) {
                $q->orderByDesc('a.id');
            })
            ->get();

        return view('commercial.import.local_chalan.consignment_list_print', compact('data', 'columns'));
    }


    public function listDataGet(Request $request)
    {
        // dd($request->packing_status);
        $data = DB::table('mbmcomm.import_master AS a')
            ->select(
                'a.id','a.policy_mail_status',
                'a.transp_doc_no1',
                'a.transp_doc_date',
                'a.package',
                'a.freight',
                'a.transp_doc_no2',
                'a.inv_no',
                'a.imp_code',
                'a.pkg_value',
                'a.delivery',
                'a.hscode',
                'a.vsl_berth',
                'a.cnf_agent_child_id',
                'a.document_dsp',
                'a.status','a.store_receive_status',
                'b.lc_number',
                'b.lc_status',
                'b.btb_type',
                'c.cnt_name',
                // 'd.port_name',
                // 'e.shipping_mode_name',
                // 'f.short_name AS shipping_company_name',
                'cf.file_no', 'b.mr_supplier_id','a.port_id', 'a.ship_mode_id','a.ship_company_id',
                'a.inco_term_id','a.packing_status','a.color_source',
                // 'boe.control_bank_sub_date',
                // 's.sup_name',
                // 'inc.name as inco_term',
                DB::raw("CASE WHEN b.mr_cat_id = '2,3' THEN 'ACC' WHEN b.mr_cat_id = '3,2' THEN 'ACC' WHEN b.mr_cat_id = '1'
                THEN 'FAB' WHEN b.mr_cat_id = '2' THEN 'ACC' WHEN b.mr_cat_id = '3'
                THEN 'ACC' ELSE 'FAB & ACC' END AS btb_item")
            )
            ->join('mbmcomm.btb_master AS b', 'a.btb_master_id', 'b.id')
            ->join('cm_file AS cf', 'b.file_id', 'cf.id')
            ->leftJoin('mr_country AS c', 'a.country_id', 'c.cnt_id')
            ->orderBy('packing_status', 'asc')
            ->orderBy('delivery', 'desc')            
            // ->leftJoin('mr_port AS d', 'a.port_id', 'd.id')
            // ->leftJoin('mbmcomm.setup_shipping_mode AS e', 'a.ship_mode_id', 'e.id')
            // ->leftjoin('mbmcomm.setup_shipping_company_name AS f', 'a.ship_company_id', 'f.id')
            // ->leftjoin('mbmcomm.bill_of_entries AS boe', 'a.id', 'boe.import_master_id')
            // ->join('mr_supplier as s', 'b.mr_supplier_id', '=', 's.sup_id')
            // ->leftjoin('mbmcomm.setup_inco_term as inc', 'a.inco_term_id', '=', 'inc.id')
            ->when($request->filled('supplier'), function ($q) use ($request) {
                $q->where('mr_supplier_id', $request->supplier);
            })
            ->when($request->filled('file_no'), function ($q) use ($request) {
                $q->where('cf.file_no', $request->file_no);
            })
            ->when($request->filled('ilc_no'), function ($q) use ($request) {
                $q->where('b.lc_number', $request->ilc_no);
            })
            ->when($request->filled('type'), function ($q) use ($request) {
                $q->where('b.lc_status', $request->type);
            })
            ->when($request->filled('ship_mode'), function ($q) use ($request) {
                $q->where('ship_mode_id', $request->ship_mode);
            })
            ->when($request->filled('sg_invoice_no'), function ($q) use ($request) {
                $q->where('imp_code', $request->sg_invoice_no);
            })
            ->when($request->filled('invoice_no'), function ($q) use ($request) {
                $q->where('inv_no', $request->invoice_no);
            })
            ->when($request->packing_status && $request->packing_status === 'true', function ($q){
                $q->where('packing_status', 0);
            })
            ->when($request->filled('bl_no'), function ($q) use ($request) {
                $q->where('transp_doc_no1', $request->bl_no);
            })
            ->when($request->filled('house_bl'), function ($q) use ($request) {
                $q->where('transp_doc_no2', $request->house_bl);
            })
            ->when($request->filled('bl_date'), function ($q) use ($request) {
                $q->where('transp_doc_date', $request->bl_date);
            })
            ->when($request->filled('pkg'), function ($q) use ($request) {
                $q->where('package', $request->pkg);
            })
            ->when($request->filled('value'), function ($q) use ($request) {
                $q->where('pkg_value', $request->value);
            })
            ->when($request->filled('bill_of_entry_sub_date'), function ($q) use ($request) {
                $q->where('boe.control_bank_sub_date', $request->bill_of_entry_sub_date);
            })
            ->when($request->filled('delivery_date'), function ($q) use ($request) {
                $q->where('delivery', $request->delivery_date);
            })
            ->when($request->filled('from_doc_entry_date') && $request->filled('to_doc_entry_date'), function ($q) use ($request) {
                $q->whereBetween('a.doc_entry_date', [$request->from_doc_entry_date,$request->to_doc_entry_date]);
            })
            ->when($request->filled('search'), function ($q) use ($request) {
                $q->where('b.lc_number', 'like', "%{$request->search}%")
                    ->orWhere('b.lc_status', 'like', "%{$request->search}%")
                    ->orWhere('c.cnt_name', 'like', "%{$request->search}%")
                    // ->orWhere('d.port_name', 'like', "%{$request->search}%")
                    // ->orWhere('e.shipping_mode_name', 'like', "%{$request->search}%")
                    // ->orWhere('f.short_name', 'like', "%{$request->search}%")
                    ->orWhere('cf.file_no', 'like', "%{$request->search}%")
                    // ->orWhere('boe.control_bank_sub_date', 'like', "%{$request->search}%")
                    ->orWhere('inv_no', 'like', "%{$request->search}%")
                    ->orWhere('imp_code', 'like', "%{$request->search}%")
                    ->orWhere('transp_doc_no1', 'like', "%{$request->search}%")
                    ->orWhere('transp_doc_no2', 'like', "%{$request->search}%")
                    ->orWhere('transp_doc_date', 'like', "%{$request->search}%")
                    ->orWhere('package', 'like', "%{$request->search}%")
                    ->orWhere('pkg_value', 'like', "%{$request->search}%")
                    ->orWhere('delivery', 'like', "%{$request->search}%");
                    // ->orWhere('inc.name', 'like', "%{$request->search}%")
                    // ->orWhere('s.sup_name', 'like', "%{$request->search}%");
            })
            ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
                $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
            })
            ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
                $q->orderByDesc('a.id');
            });

        if ($request->per_page == 'All' && $data->count() > 0) {
            $per_page = $data->count();
        } else if ($request->per_page == 'All' && $data->count() == 0) {
            $per_page = 1;
        } else {
            $per_page = $request->per_page;
        }

        $data = $data->paginate($per_page);

        return new ConsignmentListDataTableCollectionEloquent($data, []);
    }

    //get Import Data List Data
    public function getChalanListData()
    {
        $data = DB::table('cm_imp_data_entry as cmpde')
            ->select(
                "cmpde.id",
                "cb.bank_name",
                "cmpde.imp_lc_type",
                "cmpde.transp_doc_no1",
                "cmpde.transp_doc_date",
                "cmpde.value",
                "cmpde.qty",
                "cf.file_no",
                "hu.hr_unit_name",
                "cmpde.cm_btb_id",
                "ms.sup_name"
            )
            ->leftJoin("bank AS cb", "cb.id", "=", "cmpde.cm_bank_id")
            ->leftJoin("cm_file As cf", "cf.id", "=", "cmpde.cm_file_id")
            ->leftJoin("hr_unit As hu", "hu.hr_unit_id", "=", "cmpde.hr_unit")
            ->leftJoin("mr_supplier As ms", "ms.sup_id", "=", "cmpde.mr_supplier_sup_id")
            ->where('cmpde.imp_lc_type', 'Local')
            ->groupBy('cmpde.id')
            ->orderBy('cmpde.id', 'DESC')
            ->get();

        return DataTables::of($data)->addIndexColumn()

            /// Query for Action

            ->editColumn('action', function ($data) {

                $action_buttons = "<div class=\"btn-group\">
                            <a href=" . url('commercial/import/local_chalan/edit/' . $data->id) . " class=\"btn btn-xs btn-success\" data-toggle=\"tooltip\" title=\"Edit Import Data\" style=\"height:25px; width:26px;\">
                                <i class=\"ace-icon fa fa-pencil bigger-120\"></i>
                            </a>
                            <a href=" . url('commercial/import/local_chalan/' . $data->id . '/delete') . " class=\"btn btn-xs btn-danger\" data-toggle=\"tooltip\" title=\"Delete\" style=\"height:25px; width:26px;\"  onclick=\"return confirm('Are you sure?')\" >
                                <i class=\"ace-icon fa fa-trash bigger-120\"></i>
                            </a> ";
                $action_buttons .= "</div>";

                return $action_buttons;
            })
            ->rawColumns(['action'])
            ->toJson();
    }

    //delete Import Data
    public function deleteEntry($id)
    {
        try {
            DB::beginTransaction();
            DB::table('cm_imp_data_entry')->where('id', $id)->delete();
            $invoiceList = DB::table('cm_imp_invoice')->where('cm_imp_data_entry_id', $id)->pluck('id');
            DB::table('cm_imp_invoice')->where('cm_imp_data_entry_id', $id)->delete();
            DB::table('cm_invoice_pi_bom')->whereIn('cm_imp_invoice_id', $invoiceList)->delete();

            DB::commit();
            $this->logFileWrite("Chalan Data Deleted", $id);
            return redirect('commercial/import/local_chalan/list')
                ->with('success', "Chalan Data Deleted Successfully!");
        } catch (\Exception $e) {
            $msg = $e->getMessage();
            return redirect('commercial/import/local_chalan/list')
                ->with('error', $msg);
        }
    }

    //edit form
    public function editForm($id)
    {
        try {
            $getColor = material_color_by_id();
            $getCountry = country_by_id();
            $data = [];
            $data['import_master'] = DB::table('mbmcomm.import_master')->where('id', $id)->first();
            $btma_filename = explode('-', $data['import_master']->btma_path);
            $data['import_master']->btma_filename = $btma_filename[array_key_last($btma_filename)];

            $mushok_filename = explode('-', $data['import_master']->mushok_path);
            $data['import_master']->mushok_filename = $mushok_filename[array_key_last($mushok_filename)];

            $data['import_child_container'] = DB::table('mbmcomm.import_child_container')->select('id', 'name AS container_name', 'size AS container_size')->where('import_id', $id)->get()->toArray();

            $data['import_child'] = DB::table('mbmcomm.import_child')
                ->where('import_id', $id)->get();
            $data['incoterms'] = DB::table("mbmcomm.setup_inco_term")->select('id', 'name')->get();

            $import_child = DB::table('mbmcomm.import_child as ic')
            ->leftJoin('mbmcomm.import_child_item_details as icd', 'ic.id', 'icd.import_child_id')
            ->leftJoin('mbmcomm.import_child_pi as icp', 'icd.id', 'icp.import_child_item_details_id')
            ->leftJoin('cm_pi_master as cpm', 'ic.cm_pi_master_id', 'cpm.id')
            ->leftJoin('cm_pi_size_details as cpsd', 'icp.cm_pi_size_details_id', 'cpsd.id')
            ->leftJoin('mr_cat_item as i', 'icd.mr_cat_item_id', 'i.id')
            ->leftJoin('mr_article as a', 'icd.art_id', 'a.id')
             ->leftJoin('mr_purchase_order as po','icp.po_id','po.po_id')
            ->leftJoin('mr_material_color as clr','icp.clr_id','clr.clr_id')
            ->leftJoin('mr_country as cnt','icp.country_id','cnt.cnt_id')
            ->leftJoin('mr_tape_color as tc','icp.tape_id','tc.id')
            ->leftJoin('mr_supplier_shades as s','icp.shade_id','s.id')
            ->leftJoin('mr_thread_brand as b','icp.brand','b.id')
            ->leftJoin('mr_tex_count as t','icp.tex_id','t.id')
            ->leftJoin('uom as u','icd.uom','u.id')
            ->where('ic.import_id', $id)
            ->selectRaw("ic.id as import_child_id, icd.id as import_child_item_details_id, icp.id as import_child_pi_id,
             ic.cm_pi_master_id, cpm.pi_no, icp.cm_pi_details_id, icp.cm_pi_size_details_id, ic.total_qty as total_imp_qty,ic.total_value as total_imp_value,
             icd.mr_cat_item_id,i.ref_item,icd.mr_cat_item_mcat_id,i.item_name as item,icd.art_id,a.art_name,icd.order_id,a.construction,
            icp.clr_id,cpsd.size_id,clr.clr_name,clr.clr_addt_name,icd.depends_on,icp.garment_qty,
            CONCAT(clr.clr_name,IFNULL(CONCAT(' | ', clr.clr_addt_name), '')) as color_text,tc.tape_color,s.shade_name,b.name as brand_name,
            CONCAT(t.tex_name,' (',t.length,'M)') as tex_name,ic.fabric_qty,ic.freight_charge,
            icp.size_length,icp.shade_id,icp.brand,icp.tex_id,icp.tape_id,icp.po_id,icp.country_id as cnt_id,cpsd.po_no as zipper_po_no,po.po_no,
            cpsd.pi_unit_consumption,cpsd.size_name,cnt.cnt_name,cpsd.size_length,cpsd.mr_product_size_name,
            icp.pi_qty,COALESCE(icp.pi_unit_price,cpsd.pi_price) as pi_price,icp.pi_value,cpsd.import_qty as prev_imp_qty,cpsd.import_value as prev_imp_value,
            icp.qty as imp_qty,icp.imp_price,icp.imp_value,icd.uom,u.measurement_name as uom_name")
            ->orderBy('icd.id','asc')
            ->get();

            $data['columns'] = [
                    ['name' => 'PO No.','key' => 'po_no','visible' => $import_child->whereNotNull('po_no')->count() > 0 ? true : false],
                    ['name' => 'Country','key' => 'cnt_name','visible' => $import_child->whereNotNull('cnt_name')->count() > 0 ? true : false],
                    ['name' => 'Color','key' => 'color_text','visible' => $import_child->whereNotNull('color_text')->count() > 0 ? true : false],
                    ['name' => 'Tape Color','key' => 'tape_color','visible' => $import_child->whereNotNull('tape_color')->count() > 0 ? true : false],
                    ['name' => 'Size','key' => 'size_name','visible' => $import_child->whereNotNull('size_name')->count() > 0 ? true : false],
                    ['name' => 'Measurement (Inch)','key' => 'size_length','visible' => $import_child->whereNotNull('size_length')->count() > 0 ? true : false],
                    ['name' => 'Shade','key' => 'shade_name','visible' => $import_child->whereNotNull('shade_name')->count() > 0 ? true : false],
                    ['name' => 'Brand','key' => 'brand_name','visible' => $import_child->whereNotNull('brand_name')->count() > 0 ? true : false],
                    ['name' => 'Tex','key' => 'tex_name','visible' => $import_child->whereNotNull('tex_name')->count() > 0 ? true : false],
                ];

            $data['import_child'] = $import_child->groupBy('import_child_id')->map(function($m){
                $item_info = $m->first();
                $item = (object)[];
                $item->import_child_id = $item_info->import_child_id;
                $item->pi_no = $item_info->pi_no;
                $item->pi_id = $item_info->cm_pi_master_id;
                $item->fabric_qty = $item_info->fabric_qty;
                $item->freight_charge = $item_info->freight_charge;
                $item->final_pi_info = $m->groupBy('import_child_item_details_id')
                ->map(function($q){
                    $item_info                          = $q->first();
                    $item                               = (object)[];
                    $item->import_child_item_details_id              = $item_info->import_child_item_details_id;
                    $item->cm_pi_master_id              = $item_info->cm_pi_master_id;
                    $item->cm_pi_details_id             = $item_info->cm_pi_details_id;
                    $item->mr_cat_item_id               = $item_info->mr_cat_item_id;
                    $item->mr_cat_item_mcat_id          = $item_info->mr_cat_item_mcat_id;
                    $item->art_id                       = $item_info->art_id;
                    $item->art_name                     = $item_info->art_name;
                    $item->construction                 = $item_info->construction;
                    $item->order_id                     = $item_info->order_id;
                    $item->item_name                    = $item_info->item;
                    $item->ref_item                     = $item_info->ref_item;
                    $item->uom                          = $item_info->uom;
                    $item->uom_name                     = $item_info->uom_name;
                    $item->depends_on                   = $item_info->depends_on;
                    $item->pi_qty                       = number_format($q->sum('pi_qty'),2,'.','');
                    $item->pi_value                     = number_format($q->sum('pi_value'),2,'.','');
                    $item->prev_imp_qty                 = number_format($q->sum('prev_imp_qty'),2,'.','');//Previous Import Qty
                    $item->prev_imp_value               = number_format($q->sum('prev_imp_value'),2,'.','');//Previous Import Value
                    $item->imp_qty                      = number_format($q->sum('imp_qty'),2,'.','');//Remaining Import Qty
                    $item->imp_value                    = number_format($q->sum('imp_value'),2,'.','');//Remaining Import Value
                    $item->details                      = $q->map(function($q){
                        $q->checked                     = true;
                        return $q;
                    })->values();
                    $item->expand                       = true;
                    $item->checked                      = true;
                   
                    return $item->imp_qty > 0 ? $item   : null;
                })->filter()->values();
                $items = collect($item->final_pi_info);
                
                $item->pi_qty = number_format($items->sum('pi_qty'),2,'.','');
                $item->pi_value = number_format($items->sum('pi_value')+$item->freight_charge,2,'.','');
                $item->pi_price = $item->pi_qty > 0 ? number_format($item->pi_value / $item->pi_qty,2,'.','') : 0;
                $item->imp_qty =  number_format($items->sum('imp_qty'),2,'.','');
                $item->imp_value =  number_format($items->sum('imp_value')+$item->freight_charge,2,'.','');
                $item->imp_price = $item->imp_qty > 0 ? number_format($item->imp_value / $item->imp_qty,2,'.','') : 0;
                $item->prev_imp_qty = number_format($items->sum('prev_imp_qty'),2,'.','');
                $item->prev_imp_value = number_format($items->sum('prev_imp_value'),2,'.','');
                $item->is_dirty                     = false;
                return $item;
            })->values();
            
            // $import_child_pi = DB::table('mbmcomm.import_child_pi as a')
            //     ->leftJoin('cm_pi_details as b', 'a.cm_pi_details_id', '=', 'b.id')
            //     ->leftJoin('cm_pi_master as c', 'a.cm_pi_master_id', '=', 'c.id')
            //     // ->leftJoin('mr_material_color as d', 'a.clr_id', 'd.clr_id')
            //     ->leftJoin('mr_cat_item as e', 'a.mr_cat_item_id', 'e.id')
            //     ->leftJoin('mr_tape_color as f', 'a.tape_id', 'f.id')
            //     ->leftJoin('mr_article as g', 'b.art_id', 'g.id')
            //     ->leftJoin('mr_supplier_shades as h', 'a.shade_id', 'h.id')
            //     ->leftJoin('mr_tex_count as i', 'a.tex_id', 'i.id')
            //     ->leftJoin('uom as j', 'a.uom', 'j.id')
            //     ->whereIn('import_child_id', $data['import_child']->pluck('id'))
            //     ->select('a.*', 'b.clr_id as pi_clr_id','b.mr_order_bom_costing_booking_id', 'c.pi_no', 'c.ref_pi_id', 'e.item_name', 'f.tape_color', 'g.construction', 'h.shade_name', 'i.tex_name', 'j.measurement_short_name')
            //     ->get();

            // $mr_purchase_order_info = DB::table('mr_purchase_order as a')
            //     ->leftJoin('cm_pi_size_details as b', 'a.po_id', 'b.po_id')
            //     ->whereIn('b.id', $import_child_pi->pluck('cm_pi_size_details_id'))
            //     ->select('a.*', 'b.id as cm_pi_size_details_id')
            //     ->distinct()
            //     ->groupBy('cm_pi_size_details_id')
            //     ->get()
            //     ->keyBy('cm_pi_size_details_id');


            // $con_imp_pi_data = DB::table('mbmcomm.import_child_pi as a')
            //     ->leftJoin('cm_pi_details as b', 'a.cm_pi_details_id', 'b.id')
            //     ->whereIn('a.cm_pi_master_id', $import_child_pi->pluck('cm_pi_master_id'))
            //     ->select(
            //     'a.*','b.mr_order_bom_costing_booking_id'
            //     )
            //     ->get();

            // $con_imp_pi_data_rev = DB::table('mbmcomm.import_child_pi as a')
            //     ->leftJoin('cm_pi_details as b', 'a.cm_pi_details_id', 'b.id')
            //     ->whereIn('a.cm_pi_master_id', $import_child_pi->pluck('ref_pi_id'))
            //     ->select('a.*', 'b.mr_order_bom_costing_booking_id')
            //     ->get();

            // $con_imp_pi_data_group = $con_imp_pi_data->groupBy(['cm_pi_master_id', 'cm_pi_details_id', 'cm_pi_size_details_id','cm_pi_zipper_details_id']);

            // $con_imp_pi_data_rev_item_bom_clr = $con_imp_pi_data_rev->groupBy(['mr_cat_item_id', 'mr_order_bom_costing_booking_id', 'clr_id']);

            // collect($import_child_pi)->map(function ($q, $k) use ($con_imp_pi_data_group, $con_imp_pi_data_rev_item_bom_clr, $getColor, $getCountry, $mr_purchase_order_info) {
            //    $q->pre_imp_qty =  isset($con_imp_pi_data_group[$q->cm_pi_master_id][$q->cm_pi_details_id][$q->cm_pi_size_details_id][$q->cm_pi_zipper_details_id]) ? $con_imp_pi_data_group[$q->cm_pi_master_id][$q->cm_pi_details_id][$q->cm_pi_size_details_id][$q->cm_pi_zipper_details_id]->sum('qty') : 0;
            //     if ($con_imp_pi_data_rev_item_bom_clr->count() > 0) {
            //         $q->pre_imp_qty += isset($con_imp_pi_data_rev_item_bom_clr[$q->mr_cat_item_id][$q->mr_order_bom_costing_booking_id][$q->clr_id]) ? $con_imp_pi_data_rev_item_bom_clr[$q->mr_cat_item_id][$q->mr_order_bom_costing_booking_id][$q->clr_id]->sum('qty') : 0;
            //     }
            //     $q->import_child_pi_id = $q->id;
            //     $q->id = $q->cm_pi_master_id;
            //     $q->pi_value = round($q->pi_value, 2);
            //     $q->id = $q->cm_pi_master_id;
            //     $q->check = true;
            //     $q->size_details_id = $q->cm_pi_size_details_id;
            //     $q->zipper_details_id = $q->cm_pi_zipper_details_id;
            //     $q->clr_name = isset($getColor[$q->clr_id]->clr_name) ? $getColor[$q->clr_id]->clr_name : '';
            //     $q->clr_name .=  isset($getColor[$q->clr_id]->clr_addt_name) ? ' ' . $getColor[$q->clr_id]->clr_addt_name : '';
            //     $q->clr_name .=  isset($mr_purchase_order_info[$q->cm_pi_size_details_id]->remarks) ? '-(' .$mr_purchase_order_info[$q->cm_pi_size_details_id]->remarks. ')' : '';
            //     $q->country_name = $getCountry[$q->country_id]->cnt_name ?? null;
            //     return $q;
            // });

            // collect($data['import_child'])->map(function ($q, $k) use ($import_child_pi) {
            //     $q->f_qty = $import_child_pi->where('import_child_id', $q->id)->sum('qty') ?? null;
            //     $q->pi_no = $import_child_pi->where('import_child_id', $q->id)->first()->pi_no ?? null;
            //     $q->u_price = $import_child_pi->where('import_child_id', $q->id)->sum('pi_unit_price') ?? null;
            //     $total_inv_value = 0;
            //     $total_pi_qty = 0;
            //     $total_pi_value = 0;
            //     foreach ($import_child_pi->where('import_child_id', $q->id) as $pi_item) {
            //         $total_pi_qty += ($pi_item->pi_qty ?? 0);
            //         $total_pi_value += ($pi_item->pi_value ?? 0);
            //     }
            //     $q->pi_qty = $total_pi_qty;
            //     $q->value = round($q->total_value, 2);
            //     $q->total_inv_value = round($total_pi_value, 2);
            //     $q->final_pi_info = $import_child_pi->where('import_child_id', $q->id) ?? null;
            //     $q->freight_charge = CmPiMaster::find($q->cm_pi_master_id)->freight_charge ?? 0;
            //     return $q;
            // });

            $data['ship_mode'] = DB::table('mbmcomm.setup_shipping_mode')->get();
            $data['shipping_company'] = ShippingCompany::get();

            $data['document_type'] = document_type();
            $data['countryList'] = Country::select('cnt_name', 'cnt_id')->get();
            $data['importCode'] = $data['import_master']->imp_code;
            $data['vesselList'] = Vessel::get();
            $data['epz_list'] = Epz::get();

            $data['currencyList'] = Currency::get();
            $data['uomList'] = DB::table('uom')->get();
            $data['uom_conversion'] = DB::table('uom_conversion')->get();
            $data['btb_list'] = DB::table('mbmcomm.btb_master as btb')
                ->select('btb.*', DB::raw("CASE WHEN btb.btb_type = '7' THEN mcons.name ELSE s.sup_name END AS sup_name"), 'f.file_no', 'u.hr_unit_short_name', 'b.short_code as bank_short_name')
                ->leftJoin('mr_supplier as s', 'btb.mr_supplier_id', '=', 's.sup_id')
                ->leftJoin('pms.suppliers as mcons', 'btb.mr_supplier_id', '=', 'mcons.id')
                ->join('cm_file as f', 'btb.file_id', '=', 'f.id')
                ->leftJoin('hr_unit as u', 'f.hr_unit', '=', 'u.hr_unit_id')
                ->leftJoin('bank as b', 'btb.bank_id', '=', 'b.id')
                ->where('btb.id', $data['import_master']->btb_master_id)
                ->orderByDesc('btb.id')
                ->get();
            $data['lc_status'] = collect($data['btb_list'])->pluck('lc_status')->first() ?? '';
            // master ids
            $master_ids = $data['btb_list']->pluck('id') ?? [];
            $pi_quantities = DB::table('mbmcomm.btb_child_pi as btb_pi')
                ->whereIn('btb_pi.btb_master_id', $master_ids)
                ->join('cm_pi_master as pi', 'btb_pi.cm_pi_master_id', 'pi.id')
                ->select(
                    'btb_pi.btb_master_id',
                    DB::raw('SUM(pi.total_pi_qty) as pi_qty')
                )
                ->groupBy('btb_pi.btb_master_id')
                ->get();
            $consignment_date = DB::table('mbmcomm.import_master')->where('id', '<>', $id)->where('btb_master_id', $master_ids)->get();
            $consignment_date_gr_btb = $consignment_date->groupBy('btb_master_id');
            $btb_child = collect(DB::table('mbmcomm.btb_child')->whereIn('btb_master_id', $master_ids)->get());
            collect($data['btb_list'])->map(function ($q, $k) use ($btb_child, $pi_quantities, $consignment_date_gr_btb) {
                $q->total_pi_qty = $pi_quantities->where('btb_master_id', $q->id)->first()->pi_qty ?? 0;
                $q->insurance_cover_no = "";
                $q->pre_imp_con_value = isset($consignment_date_gr_btb[$q->id]) ? $consignment_date_gr_btb[$q->id]->sum('pkg_value') : 0;
                $q->pre_imp_con_value = number_format($q->pre_imp_con_value, 2, '.', '');
                $numItems = count($btb_child->where('btb_master_id', $q->id));
                $i = 0;
                foreach ($btb_child->where('btb_master_id', $q->id) as $btb_child_item) {
                    $marine_cover_date = explode('-', $btb_child_item->marine_cover_date) ?? [];
                    $q->insurance_cover_no .= $btb_child_item->mc_code . '-' ?? '';
                    $q->insurance_cover_no .= $btb_child_item->marine_cover_no ?? '';
                    $q->insurance_cover_no .= isset($btb_child_item->marine_cover_date) ? '/' . $marine_cover_date[1]  . '/' . $marine_cover_date[0]  : '';
                    if (++$i != $numItems) {
                        $q->insurance_cover_no .= ', ';
                    }
                }
                $q->item_name = "";
                $mr_cat_ids = explode(',', $q->mr_cat_id);
                $q->item_ids = $mr_cat_ids;

                $numItems = count($mr_cat_ids);
                $i = 0;
                if($q->btb_type == 7){
                    $r = DB::table('pms.products')->whereIn('id', $mr_cat_ids)->pluck('name')->implode(', ');
                    $q->item_name .= $r;
                } else {
                    foreach ($mr_cat_ids as $key => $cat_id) {
                        if ($cat_id == '1') {
                            $q->item_name .= 'Fab';
                        } else {
                            $q->item_name .= 'Acc';
                        }
                        if (++$i != $numItems) {
                            $q->item_name .= ', ';
                        }
                    }
                }
                return $q;
            });
            $data['import_child_manual_pi'] = DB::table('mbmcomm.import_child_manual_pi')->where('import_id', $id)->get()->toArray();
            return view('commercial/import/consignment_data/consignment_data_edit', compact('data'));
        } catch (\Exception $e) {
            $msg = $e->getMessage();
            return redirect('commercial/import/local_chalan/list')
                ->with('error', $msg);
        }
    }

    public function ConsignmentDispatchSave(Request $req){
        $challan = (object) $req->input('challan');
        $challan_items = $req->input('challan_items');
        $consignment_id = $req->input('consignment_id'); 
        // dd($challan, $challan_items, $consignment_id);

        DB::beginTransaction();
        try {

            // $cq = ConsignmentDispatch::where('consignment_id', $consignment_id)->where('warehouse_id', $challan->warehouse_id);
            // if($cq->exists()){
            //     $cd = ChallanItems::where('challan_id', $cq->first()->id);
            //     if($cd->exists()){
            //         if($cd->delete()){
            //             $cq->delete();
            //         }
            //     }
            // }

            $challan_count = count(ConsignmentDispatch::where('challan_date', $challan->challan_date)->get()) + 1;
            $challan_no = date('dmy', strtotime($challan->challan_date)) . ($challan_count < 9 ? '0'.$challan_count : $challan_count);
            // dd($challan_no);
            $cdp = new ConsignmentDispatch;
            $cdp->consignment_id = $consignment_id;
            $cdp->challan_no = $challan_no;
            $cdp->warehouse_id = $challan->warehouse_id;
            $cdp->challan_date = $challan->challan_date;
            $cdp->transport_date = $challan->transport_date;
            $cdp->transport_name = $challan->transport_name;
            $cdp->driver_name = $challan->driver_name;
            $cdp->driver_mobile = $challan->driver_mobile;
            $cdp->driver_licence_number = $challan->driver_licence_no;
            $cdp->lock_number = $challan->lock_number;
            $cdp->remarks = $challan->remarks;
            $cdp->created_by = auth()->user()->id;
            $cdp->qty = collect($challan_items)->sum('challan_qty');
            $cdp->total_wt_qty = collect($challan_items)->sum('weight_qty');
            $cdp->save();

            foreach ($challan_items as $challan_item) {
                $cld = new ChallanItems;
                $cld->challan_id = $cdp->id;
                $cld->item_id = $challan_item['item_id'];
                $cld->uom_id = $challan_item['uom'];
                $cld->weight_uom = $challan_item['weight_uom'];
                $cld->challan_qty = $challan_item['challan_qty'];
                $cld->weight_qty = $challan_item['weight_qty'];
                $cld->save();
            }

            DB::commit();
            return response()->json([
                'err' => 'success',
                'msg' => 'Challan Successfully generate',
                'link' => url('mcontrading/challan/'.$cdp->id.'?type=pdf')
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'err' => 'error',
                'msg' => 'Something went wrong: ' . $e->getMessage()
            ]);
        }        
    }

    public function dispatchForm($id){
        try {
            $data = [];
            $data['mcon_warehouses'] = Warehouse::orderBy('id', 'desc')->whereUnitId(20)->get();
            $data['cons_dispatches'] = ConsignmentDispatch::where('consignment_id', $id)->get();
            $data['item_units'] = ProductUnit::select('id', 'unit_name as name')->orderBy('unit_name', 'asc')->get();// DB::table('uom')->select('measurement_name as name', 'id')->orderBy('measurement_name', 'asc')->get();
            $data['import_master'] = DB::table('mbmcomm.import_master')->where('id', $id)->first();
            $data['import_child_container'] = DB::table('mbmcomm.import_child_container')->select('name AS container_name', 'size AS container_size')->where('import_id', $id)->get()->toArray();
            $data['import_child'] = DB::table('mbmcomm.import_child')->where('import_id', $id)->get();
            $data['import_child_details'] = ImportChildItemDetail::with(['mcon_items'])->where('import_id', $id)->get();
            // return $data['import_child_details'];

            $import_child_pi = DB::table('mbmcomm.import_child_pi as a')
                ->leftJoin('cm_pi_details as b', 'a.cm_pi_details_id', '=', 'b.id')
                ->leftJoin('cm_pi_master as c', 'b.pi_id', '=', 'c.id')
                ->leftJoin('mr_buyer as by', 'c.mr_buyer_b_id', '=', 'by.b_id')
                ->leftJoin('mr_material_color as d', 'b.clr_id', 'd.clr_id')
                ->leftJoin('mr_order_entry as e', 'b.order_id', 'e.order_id')
                ->leftJoin('mr_style as f', 'e.mr_style_stl_id', 'f.stl_id')
                ->leftJoin('mr_article as g', 'b.art_id', 'g.id')
                ->whereIn('import_child_id', $data['import_child']->pluck('id'))
                ->select('a.*', 'by.b_name', 'b.hs_code', 'b.pi_qty', 'b.pi_unit_price', 'b.pi_value', 'c.pi_no', 'd.clr_name', 'f.stl_description', 'g.construction')
                ->get();


            $data['buyer_list'] = collect($import_child_pi)
                ->pluck('b_name')
                ->first();

            $data['hs_code'] = collect($import_child_pi)
                ->pluck('hs_code')
                ->unique()
                ->filter()
                ->all();

            $previous_calan_qty = DB::table('mbmcomm.import_child_pi')->whereIn('cm_pi_details_id', ($import_child_pi->pluck('cm_pi_details_id') ?? []))->groupBy('cm_pi_details_id')->select(DB::raw('SUM(qty) as previous_calan_qty'), 'cm_pi_details_id')->get();

            collect($import_child_pi)->map(function ($q, $k) use ($previous_calan_qty) {
                $q->previous_calan_qty = ($previous_calan_qty->where('cm_pi_details_id', $q->cm_pi_details_id)->first()->previous_calan_qty ?? 0) - ($q->qty ?? 0);
                $q->remaining_qty = ($q->pi_qty ?? 0) - (($q->previous_calan_qty ?? 0) + ($q->qty ?? 0));
                $q->check = true;
                return $q;
            });

            collect($data['import_child'])->map(function ($q, $k) use ($import_child_pi) {
                $q->f_qty = $import_child_pi->where('import_child_id', $q->id)->sum('qty') ?? null;
                $q->pi_no = $import_child_pi->where('import_child_id', $q->id)->first()->pi_no ?? null;
                $q->u_price = $import_child_pi->where('import_child_id', $q->id)->sum('pi_unit_price') ?? null;
                $total_inv_value = 0;
                foreach ($import_child_pi->where('import_child_id', $q->id) as $pi_item) {
                    $total_inv_value += ($pi_item->qty ?? 0) * ($pi_item->pi_unit_price ?? 0);
                }
                $q->value = $total_inv_value;
                $q->final_pi_info = $import_child_pi->where('import_child_id', $q->id) ?? null;
                return $q;
            });

            $data['id'] = $id;

            $data['ship_mode'] = DB::table('mbmcomm.setup_shipping_mode')
                ->where('id', $data['import_master']->ship_mode_id)
                ->first();

            $data['shipping_company'] = DB::table('mbmcomm.setup_shipping_company_name')
                ->where('id', $data['import_master']->ship_company_id)
                ->first();

            $data['document_type'] = document_type();

            $data['countryList'] = collect(country_by_id())->pluck('cnt_name', 'cnt_id');
            $data['portList'] = DB::table('mr_port')->pluck('port_name', 'id');

            $data['importCode'] = $data['import_master']->imp_code;

            $data['feeder_vessel'] = DB::table('mbmcomm.setup_vessel_name')
                ->where('id', $data['import_master']->vessel_id_1)
                ->first();
            $data['mother_vessel'] = DB::table('mbmcomm.setup_vessel_name')
                ->where('id', $data['import_master']->vessel_id)
                ->first();

            $data['fab_uom'] = DB::table('uom')
                ->where('id', $data['import_master']->fab_uom_id)
                ->first();

            $data['acc_uom'] = DB::table('uom')
                ->where('id', $data['import_master']->acc_uom_id)
                ->first();

            $data['f_currency'] = DB::table('currencies')
                ->where('id', $data['import_master']->fab_currency_id)
                ->first();

            $data['acc_currency'] = DB::table('currencies')
                ->where('id', $data['import_master']->acc_currency_id)
                ->first();

            $data['btb_list'] = DB::table('mbmcomm.btb_master as btb')
                ->select('btb.*', 'bc.marine_cover_no', 'bc.marine_cover_date', 'bc.amend_date',
                 'bc.last_ship_date', 'bc.mc_code', 
                 DB::raw("CASE WHEN btb.btb_type = '7' THEN mcons.name ELSE s.sup_name END AS sup_name"),
                 'f.file_no', 'u.hr_unit_short_name', 'b.short_code as bank_short_name')
                ->leftJoin('mr_supplier as s', 'btb.mr_supplier_id', '=', 's.sup_id')
                ->leftJoin('pms.suppliers as mcons', 'btb.mr_supplier_id', '=', 'mcons.id')
                ->join('cm_file as f', 'btb.file_id', '=', 'f.id')
                ->leftJoin('hr_unit as u', 'f.hr_unit', '=', 'u.hr_unit_id')
                ->leftJoin('mbmcomm.btb_child as bc', 'btb.id', '=', 'bc.btb_master_id')
                ->leftJoin('bank as b', 'btb.bank_id', '=', 'b.id')
                ->where('btb.id', $data['import_master']->btb_master_id)
                ->orderByDesc('btb.id')
                ->get();


            $data['last_shipment_date'] = collect($data['btb_list'])->count() > 0 ?
                collect($data['btb_list'])
                ->sortByDesc("last_ship_date")
                ->first()->last_ship_date : '';

            $data['insurance_covernote'] = collect($data['btb_list'])->count() > 0 ?
                collect($data['btb_list'])
                ->sortByDesc("id")
                ->take(4) : null;

            $pi_btb_child_ids = DB::table('mbmcomm.btb_child_pi')
            ->whereIn('cm_pi_master_id',collect($import_child_pi)->pluck('cm_pi_master_id')->unique()->filter()->all())
            ->pluck('btb_child_id')->unique()->toArray();

            $data['insurance_mc'] = collect(DB::table("mbmcomm.btb_child_insurance")
            ->whereIn('btb_child_id',$pi_btb_child_ids)
            ->selectRaw("CONCAT(CONCAT(mc_code,'-',marine_cover_no),'/',DATE_FORMAT(marine_cover_date,'%m/%Y')) as mc_code")
            ->get())->chunk(2);

            // $data['insurance_covernote'] = collect($data['insurance_covernote'])->map(function ($item, $key) {

            //     $marine_cover_date = explode('-', $item->marine_cover_date);
            //     if ($item->marine_cover_no) {
            //         $item->covernote_no = isset($item->marine_cover_date) ? $item->mc_code . '-' . $item->marine_cover_no . '/' . $marine_cover_date[1] . '/' . $marine_cover_date[0] : '';
            //     } else {
            //         $item->covernote_no = '';
            //     }

            //     return $item;
            // });
            // master ids
            $master_ids = $data['btb_list']->pluck('id') ?? [];
            $pi_quantities = DB::table('mbmcomm.btb_child_pi as btb_pi')
                ->whereIn('btb_pi.btb_master_id', $master_ids)
                ->join('cm_pi_master as pi', 'btb_pi.cm_pi_master_id', 'pi.id')
                ->select(
                    'btb_pi.btb_master_id',
                    DB::raw('SUM(pi.total_pi_qty) as pi_qty')
                )
                ->groupBy('btb_pi.btb_master_id')
                ->get();

            $btb_child = collect(DB::table('mbmcomm.btb_child')->whereIn('btb_master_id', $master_ids)->get());
            collect($data['btb_list'])->map(function ($q, $k) use ($btb_child, $pi_quantities) {
                $q->total_pi_qty = $pi_quantities->where('btb_master_id', $q->id)->first()->pi_qty ?? 0;
                $q->insurance_cover_no = "";
                $numItems = count($btb_child->where('btb_master_id', $q->id));
                $i = 0;
                foreach ($btb_child->where('btb_master_id', $q->id) as $btb_child_item) {
                    $marine_cover_date = explode('-', $btb_child_item->marine_cover_date) ?? [];
                    $q->insurance_cover_no .= $btb_child_item->mc_code . '-' ?? '';
                    $q->insurance_cover_no .= $btb_child_item->marine_cover_no ?? '';
                    $q->insurance_cover_no .= isset($btb_child_item->marine_cover_date) ? '/' . $marine_cover_date[1]  . '/' . $marine_cover_date[0]  : '';
                    if (++$i != $numItems) {
                        $q->insurance_cover_no .= ', ';
                    }
                }
                $q->item_name = "";
                $mr_cat_ids = explode(',', $q->mr_cat_id);
                $q->item_ids = $mr_cat_ids;

                $numItems = count($mr_cat_ids);
                $i = 0;
                foreach ($mr_cat_ids as $key => $cat_id) {
                    if ($cat_id == '1') {
                        $q->item_name .= 'Fab';
                    } else {
                        $q->item_name .= 'Acc';
                    }
                    if (++$i != $numItems) {
                        $q->item_name .= ', ';
                    }
                }
                return $q;
            });

            return view('commercial/import/consignment_data/consignment_data_dispatch', compact('data'));
        } catch (\Exception $e) {
            $msg = $e->getMessage();
            return redirect('commercial/import/local_chalan/list')
                ->with('error', $msg);
        }
    }

    //View form
    public function viewForm($id)
    {

        try {
            $data = [];
            $data['import_master'] = DB::table('mbmcomm.import_master')->where('id', $id)->first();
            $data['import_child_container'] = DB::table('mbmcomm.import_child_container')->select('name AS container_name', 'size AS container_size')->where('import_id', $id)->get()->toArray();
            $data['import_child'] = DB::table('mbmcomm.import_child')
                ->where('import_id', $id)->get();

            $sc_ids = DB::table('cm_pi_master')->whereIn('id',collect($data['import_child'])->pluck('cm_pi_master_id')->unique()->filter()->all())->pluck('contract_id')->unique()->toArray();
            $data['contract_value'] = DB::table('cm_sales_contract as sc')
                ->leftJoin('cm_sales_contract_amend as sca', function ($join) {
                    $join->on('sc.id', '=', 'sca.cm_sales_contract_id')
                        ->where('sca.lock_status', 1);
                })
                ->select(
                    'sc.id','sc.mr_buyer_b_id',
                    DB::raw("COALESCE(sc.ref_contract_no,sc.lc_contract_no) lc_contract_no"),
                    DB::raw('DATE_FORMAT(COALESCE(sc.apparel_issue_date,sc.contract_issue_date),"%d-%b-%Y") as contract_date'),
                    DB::raw('DATE_FORMAT(sc.lsd,"%d-%b-%Y") as lsd'),
                    DB::raw('DATE_FORMAT(sc.close_date,"%d-%b-%Y") as expiry_date'),
                    'sc.lsa_status',
                    'sc.lc_contract_type',
                    'sca.amend_no',
                    'sca.sending_date',
                    DB::raw("
                        CASE
                            WHEN sca.lsa_value IS NOT NULL AND sca.lsa_value != 0 THEN sca.lsa_value
                            ELSE sca.contract_value
                        END as contract_value
                    ")
                )
                ->whereIn('sc.id', $sc_ids)
                ->whereIn('sca.amend_no', function($query) {
                    $query->select(DB::raw('MAX(amend_no)'))
                        ->from('cm_sales_contract_amend')
                        ->whereColumn('cm_sales_contract_id', 'sc.id')
                        ->where('lock_status', 1)
                        ->groupBy('cm_sales_contract_id');
                })
                ->orderBy('sca.amend_no', 'desc')
                ->orderBy('sc.contract_issue_date','asc')
                ->get()->map(function($q){
                    if($q->mr_buyer_b_id == 44)
                    {
                        $contract_value = number_format(($q->contract_value - ($q->contract_value * 0.06)),2,'.','');
                    }else{
                        $contract_value = number_format($q->contract_value,2,'.','');
                    }
                    return $contract_value;
                })->sum();
            $import_child_pi = DB::table('mbmcomm.import_child_pi as a')
                ->leftJoin('cm_pi_details as b', 'a.cm_pi_details_id', '=', 'b.id')
                ->leftJoin('cm_pi_master as c', 'b.pi_id', '=', 'c.id')
                ->leftJoin('mr_buyer as by', 'c.mr_buyer_b_id', '=', 'by.b_id')
                ->leftJoin('mr_material_color as d', 'b.clr_id', 'd.clr_id')
                ->leftJoin('mr_order_entry as e', 'b.order_id', 'e.order_id')
                ->leftJoin('mr_style as f', 'e.mr_style_stl_id', 'f.stl_id')
                ->leftJoin('mr_article as g', 'b.art_id', 'g.id')
                ->whereIn('import_child_id', $data['import_child']->pluck('id'))
                ->select('a.*', 'by.b_name', 'b.hs_code', 'b.pi_qty', 'b.pi_unit_price', 'b.pi_value', 'c.pi_no', 'd.clr_name', 'f.stl_description', 'g.construction')
                ->get();


            $data['buyer_list'] = collect($import_child_pi)
                ->pluck('b_name')
                ->first();

            $data['hs_code'] = collect($import_child_pi)
                ->pluck('hs_code')
                ->unique()
                ->filter()
                ->all();

            $previous_calan_qty = DB::table('mbmcomm.import_child_pi')->whereIn('cm_pi_details_id', ($import_child_pi->pluck('cm_pi_details_id') ?? []))->groupBy('cm_pi_details_id')->select(DB::raw('SUM(qty) as previous_calan_qty'), 'cm_pi_details_id')->get();

            collect($import_child_pi)->map(function ($q, $k) use ($previous_calan_qty) {
                $q->previous_calan_qty = ($previous_calan_qty->where('cm_pi_details_id', $q->cm_pi_details_id)->first()->previous_calan_qty ?? 0) - ($q->qty ?? 0);
                $q->remaining_qty = ($q->pi_qty ?? 0) - (($q->previous_calan_qty ?? 0) + ($q->qty ?? 0));
                $q->check = true;
                return $q;
            });

            collect($data['import_child'])->map(function ($q, $k) use ($import_child_pi) {
                $q->f_qty = $import_child_pi->where('import_child_id', $q->id)->sum('qty') ?? null;
                $q->pi_no = $import_child_pi->where('import_child_id', $q->id)->first()->pi_no ?? null;
                $q->u_price = $import_child_pi->where('import_child_id', $q->id)->sum('pi_unit_price') ?? null;
                $total_inv_value = 0;
                foreach ($import_child_pi->where('import_child_id', $q->id) as $pi_item) {
                    $total_inv_value += ($pi_item->qty ?? 0) * ($pi_item->pi_unit_price ?? 0);
                }
                $q->value = $total_inv_value;
                $q->final_pi_info = $import_child_pi->where('import_child_id', $q->id) ?? null;
                return $q;
            });

            $data['id'] = $id;

            $data['ship_mode'] = DB::table('mbmcomm.setup_shipping_mode')
                ->where('id', $data['import_master']->ship_mode_id)
                ->first();

            $data['shipping_company'] = DB::table('mbmcomm.setup_shipping_company_name')
                ->where('id', $data['import_master']->ship_company_id)
                ->first();

            $data['document_type'] = document_type();

            $data['countryList'] = collect(country_by_id())->pluck('cnt_name', 'cnt_id');
            $data['portList'] = DB::table('mr_port')->pluck('port_name', 'id');

            $data['importCode'] = $data['import_master']->imp_code;

            $data['feeder_vessel'] = DB::table('mbmcomm.setup_vessel_name')
                ->where('id', $data['import_master']->vessel_id_1)
                ->first();
            $data['mother_vessel'] = DB::table('mbmcomm.setup_vessel_name')
                ->where('id', $data['import_master']->vessel_id)
                ->first();

            $data['fab_uom'] = DB::table('uom')
                ->where('id', $data['import_master']->fab_uom_id)
                ->first();

            $data['acc_uom'] = DB::table('uom')
                ->where('id', $data['import_master']->acc_uom_id)
                ->first();

            $data['f_currency'] = DB::table('currencies')
                ->where('id', $data['import_master']->fab_currency_id)
                ->first();

            $data['acc_currency'] = DB::table('currencies')
                ->where('id', $data['import_master']->acc_currency_id)
                ->first();

            $data['btb_list'] = DB::table('mbmcomm.btb_master as btb')
                ->select('btb.*', 'bc.marine_cover_no', 'bc.marine_cover_date', 'bc.amend_date',
                 'bc.last_ship_date', 'bc.mc_code', 
                 DB::raw("CASE WHEN btb.btb_type = '7' THEN mcons.name ELSE s.sup_name END AS sup_name"),
                 'f.file_no', 'u.hr_unit_short_name', 'b.short_code as bank_short_name')
                ->leftJoin('mr_supplier as s', 'btb.mr_supplier_id', '=', 's.sup_id')
                ->leftJoin('pms.suppliers as mcons', 'btb.mr_supplier_id', '=', 'mcons.id')
                ->join('cm_file as f', 'btb.file_id', '=', 'f.id')
                ->leftJoin('hr_unit as u', 'f.hr_unit', '=', 'u.hr_unit_id')
                ->leftJoin('mbmcomm.btb_child as bc', 'btb.id', '=', 'bc.btb_master_id')
                ->leftJoin('bank as b', 'btb.bank_id', '=', 'b.id')
                ->where('btb.id', $data['import_master']->btb_master_id)
                ->orderByDesc('btb.id')
                ->get();


            $data['last_shipment_date'] = collect($data['btb_list'])->count() > 0 ?
                collect($data['btb_list'])
                ->sortByDesc("last_ship_date")
                ->first()->last_ship_date : '';

            $data['insurance_covernote'] = collect($data['btb_list'])->count() > 0 ?
                collect($data['btb_list'])
                ->sortByDesc("id")
                ->take(4) : null;

            $pi_btb_child_ids = DB::table('mbmcomm.btb_child_pi')
            ->whereIn('cm_pi_master_id',collect($import_child_pi)->pluck('cm_pi_master_id')->unique()->filter()->all())
            ->pluck('btb_child_id')->unique()->toArray();

            $data['insurance_mc'] = collect(DB::table("mbmcomm.btb_child_insurance")
            ->whereIn('btb_child_id',$pi_btb_child_ids)
            ->selectRaw("CONCAT(CONCAT(mc_code,'-',marine_cover_no),'/',DATE_FORMAT(marine_cover_date,'%m/%Y')) as mc_code")
            ->get())->chunk(2);

            // $data['insurance_covernote'] = collect($data['insurance_covernote'])->map(function ($item, $key) {

            //     $marine_cover_date = explode('-', $item->marine_cover_date);
            //     if ($item->marine_cover_no) {
            //         $item->covernote_no = isset($item->marine_cover_date) ? $item->mc_code . '-' . $item->marine_cover_no . '/' . $marine_cover_date[1] . '/' . $marine_cover_date[0] : '';
            //     } else {
            //         $item->covernote_no = '';
            //     }

            //     return $item;
            // });
            // master ids
            $master_ids = $data['btb_list']->pluck('id') ?? [];
            $pi_quantities = DB::table('mbmcomm.btb_child_pi as btb_pi')
                ->whereIn('btb_pi.btb_master_id', $master_ids)
                ->join('cm_pi_master as pi', 'btb_pi.cm_pi_master_id', 'pi.id')
                ->select(
                    'btb_pi.btb_master_id',
                    DB::raw('SUM(pi.total_pi_qty) as pi_qty')
                )
                ->groupBy('btb_pi.btb_master_id')
                ->get();

            $btb_child = collect(DB::table('mbmcomm.btb_child')->whereIn('btb_master_id', $master_ids)->get());
            collect($data['btb_list'])->map(function ($q, $k) use ($btb_child, $pi_quantities) {
                $q->total_pi_qty = $pi_quantities->where('btb_master_id', $q->id)->first()->pi_qty ?? 0;
                $q->insurance_cover_no = "";
                $numItems = count($btb_child->where('btb_master_id', $q->id));
                $i = 0;
                foreach ($btb_child->where('btb_master_id', $q->id) as $btb_child_item) {
                    $marine_cover_date = explode('-', $btb_child_item->marine_cover_date) ?? [];
                    $q->insurance_cover_no .= $btb_child_item->mc_code . '-' ?? '';
                    $q->insurance_cover_no .= $btb_child_item->marine_cover_no ?? '';
                    $q->insurance_cover_no .= isset($btb_child_item->marine_cover_date) ? '/' . $marine_cover_date[1]  . '/' . $marine_cover_date[0]  : '';
                    if (++$i != $numItems) {
                        $q->insurance_cover_no .= ', ';
                    }
                }
                $q->item_name = "";
                $mr_cat_ids = explode(',', $q->mr_cat_id);
                $q->item_ids = $mr_cat_ids;

                $numItems = count($mr_cat_ids);
                $i = 0;
                foreach ($mr_cat_ids as $key => $cat_id) {
                    if ($cat_id == '1') {
                        $q->item_name .= 'Fab';
                    } else {
                        $q->item_name .= 'Acc';
                    }
                    if (++$i != $numItems) {
                        $q->item_name .= ', ';
                    }
                }
                return $q;
            });

            return view('commercial/import/consignment_data/consignment_data_view', compact('data'));
        } catch (\Exception $e) {
            $msg = $e->getMessage();
            return redirect('commercial/import/local_chalan/list')
                ->with('error', $msg);
        }
    }

    public function getCatItemsConsClr($where, $groupBy)
    {
        $categories = DB::table('mr_order_booking As mob')
            ->Join("cm_pi_bom as cpb", "mob.id", "cpb.mr_order_booking_id")
            ->leftJoin('mr_order_bom_costing_booking AS b', 'b.id', 'mob.mr_order_bom_costing_booking_id')
            ->leftJoin("mr_cat_item AS i", function ($join) {
                $join->on("i.mcat_id", "=", "b.mr_material_category_mcat_id");
                $join->on("i.id", "=", "b.mr_cat_item_id");
            })
            ->LeftJoin('cm_pi_forwarding_details AS cd', 'cd.cm_pi_master_id', 'cpb.cm_pi_master_id')
            ->leftJoin('cm_btb AS btb', 'btb.cm_pi_forwarding_master_id', 'cd.cm_pi_forwarding_master_id')
            ->where($where)
            ->groupBy($groupBy)
            ->pluck($groupBy);
        return $categories;
    }

    public function getPIBomListEdit($ilc_no, $invoice_id)
    {
        $categories = DB::table('mr_order_booking As mob')
            ->Join("cm_pi_bom as cpb", "mob.id", "cpb.mr_order_booking_id")
            ->Join("cm_invoice_pi_bom as cipb", "cipb.cm_pi_bom_id", "cpb.id")
            ->leftJoin('mr_order_bom_costing_booking AS b', 'b.id', 'mob.mr_order_bom_costing_booking_id')
            ->leftJoin("mr_cat_item AS i", function ($join) {
                $join->on("i.mcat_id", "=", "b.mr_material_category_mcat_id");
                $join->on("i.id", "=", "b.mr_cat_item_id");
            })
            ->LeftJoin('cm_pi_forwarding_details AS cd', 'cd.cm_pi_master_id', 'cpb.cm_pi_master_id')
            ->leftJoin('cm_btb AS btb', 'btb.cm_pi_forwarding_master_id', 'cd.cm_pi_forwarding_master_id')
            ->where('btb.id', $ilc_no)
            ->where('cipb.cm_imp_invoice_id', $invoice_id)
            ->groupBy('b.mr_material_category_mcat_id')
            ->pluck('b.mr_material_category_mcat_id');

        $bomList = '';
        $bom = [];
        foreach ($categories as $key => $category) {
            $items = $this->getCatItemsConsClr(['btb.id' => $ilc_no, 'b.mr_material_category_mcat_id' => $category], 'b.mr_cat_item_id');
            foreach ($items as $key => $item) {
                $constructions = $this->getCatItemsConsClr(['btb.id' => $ilc_no, 'b.mr_material_category_mcat_id' => $category, 'b.mr_cat_item_id' => $item], 'b.mr_construction_id');
                foreach ($constructions as $key => $con) {
                    $depends = $this->getCatItemsConsClr(['btb.id' => $ilc_no, 'b.mr_material_category_mcat_id' => $category, 'b.mr_cat_item_id' => $item, 'b.mr_construction_id' => $con], 'b.depends_on');
                    $bomList .= $this->getCatItemsConsClrWiseBomEdit(['btb.id' => $ilc_no, 'b.mr_material_category_mcat_id' => $category, 'b.mr_cat_item_id' => $item, 'b.mr_construction_id' => $con, 'cipb.cm_imp_invoice_id' => $invoice_id], $ilc_no, $invoice_id);
                }
            }
        }

        return $bomList;
    }

    public function getCatItemsConsClrWiseBomEdit($where, $btb, $invoice_id)
    {
        $booking = DB::table('mr_order_booking As mob')
            ->select(
                "mc.clr_name",
                DB::raw('SUM(mob.booking_qty) AS booking_qty'),
                "mob.size",
                "sz.mr_product_pallete_name",
                "mob.id",
                "c.mcat_name",
                "c.mcat_id",
                "i.item_name",
                "i.item_code",
                "i.id as item_id",
                "i.dependent_on",
                "s.sup_name",
                "a.art_name",
                "com.comp_name",
                "con.construction_name",
                "b.item_description",
                "b.uom",
                "b.consumption",
                "b.extra_percent",
                "b.precost_unit_price",
                "cpb.currency",
                DB::raw('SUM(cpb.pi_qty) AS pi_qty'),
                "cpb.shipped_date",
                "cpb.mr_po_booking_id",
                "cpb.id AS cm_pi_bom_id",
                "mob.mr_order_bom_costing_booking_id",
                "mob.mr_cat_item_id",
                "b.order_id",
                "b.depends_on",
                "b.mr_construction_id",
                "mc.clr_id",
                "mob.size",
                "cipb.shipped_qty",
                "cipb.id as cipb_id"
            )
            ->leftJoin('mr_order_bom_costing_booking AS b', 'b.id', 'mob.mr_order_bom_costing_booking_id')
            ->leftJoin("mr_material_category AS c", function ($join) {
                $join->on("c.mcat_id", "=", "b.mr_material_category_mcat_id");
            })
            ->leftJoin("mr_cat_item AS i", function ($join) {
                $join->on("i.mcat_id", "=", "b.mr_material_category_mcat_id");
                $join->on("i.id", "=", "b.mr_cat_item_id");
            })
            ->leftJoin("mr_material_color AS mc", "mc.clr_id", "mob.mr_material_color_id")
            ->leftJoin("mr_supplier AS s", "s.sup_id", "b.mr_supplier_sup_id")
            ->leftJoin("mr_article AS a", "a.id", "b.mr_article_id")
            ->leftJoin("mr_composition AS com", "com.id", "b.mr_composition_id")
            ->leftJoin("mr_construction AS con", "con.id", "b.mr_construction_id")
            ->leftJoin("mr_product_size AS sz", "sz.id", "mob.size")
            ->Join("cm_pi_bom as cpb", "mob.id", "cpb.mr_order_booking_id")
            ->Join("cm_invoice_pi_bom as cipb", "cipb.cm_pi_bom_id", "cpb.id")
            ->Join('cm_pi_forwarding_details AS cd', 'cd.cm_pi_master_id', 'cpb.cm_pi_master_id')
            ->leftJoin('cm_btb AS btb', 'btb.cm_pi_forwarding_master_id', 'cd.cm_pi_forwarding_master_id')
            ->where($where)
            ->groupBy("mob.mr_material_color_id", "mob.size")
            ->orderBy("mob.id")
            ->get();

        return view("commercial/import/import_data/pi_bom_edit", compact('booking', 'btb', 'invoice_id'))->render();
    }

    //Import Data Update
    public function updateData(Request $request)
    {
        $inputField = json_decode($request->inputField, true);
        $validator = Validator::make($inputField, [
            'transport_doc_no' => 'required|unique:mysql_commercial.mbmcomm.import_master,transp_doc_no1,' . $inputField['import_master_id'] . ',id',
            'transport_doc_date' => 'required',
            'package' => 'required',
            'ship_mode' => 'required',
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data['message'][] = $message;
            }
            $data['type'] = 'error';
            return $data;
        } else {
            $btb = DB::table('mbmcomm.btb_master')->where('id', $inputField['ilc_nbr'])->first();
            $consignment_date = DB::table('mbmcomm.import_master')->where('id', '<>', $inputField['import_master_id'])->where('btb_master_id', $inputField['ilc_nbr'])->get();

            if (number_format(($inputField['pkg_value'] + $consignment_date->sum('pkg_value')),2,".","") >  $btb->total_amend_amount) {
                $data['message'] = "Value must be less than or equal total Consignment Value and Pre. Imp Con Value!";
                $data['type'] = 'error';
                return $data;
            }
        }

        DB::beginTransaction();
        try {
            $inputField = (object) $inputField;
            // dd($inputField);
            $import_master_id = $inputField->import_master_id;
            $master_data = DB::table('mbmcomm.import_master')->where('id', $import_master_id)->first();
            $btma_dir = $master_data->btma_path ?? null;
            $mushok_dir = $master_data->mushok_path ?? null;
            if ($request->hasFile('btmafile')) {
                if (isset($btma_dir) && File::exists(public_path($btma_dir))) {
                    File::delete(public_path($btma_dir));
                }
                $btma_filename = time() . "-" . $request->btmafile->getClientOriginalName();

                $btma_directory = 'assets/files/commercial/import/btma/' . date("Y") . '/' . date("m") . '/' . date("d") . '/';
                if (!is_dir($btma_directory)) {
                    mkdir($btma_directory, 0755, true);
                }
                $btma_directory = '/' . $btma_directory;
                $request->btmafile->move(public_path($btma_directory), $btma_filename);

                $btma_dir = $btma_directory . $btma_filename;
            }

            if ($request->hasFile('mushokfile')) {
                if (isset($mushok_dir) && File::exists(public_path($mushok_dir))) {
                    File::delete(public_path($mushok_dir));
                }
                $mushok_filename = time() . "-" . $request->mushokfile->getClientOriginalName();

                $mushok_directory = 'assets/files/commercial/import/mushok/' . date("Y") . '/' . date("m") . '/' . date("d") . '/';
                if (!is_dir($mushok_directory)) {
                    mkdir($mushok_directory, 0755, true);
                }
                $mushok_directory = '/' . $mushok_directory;
                $request->mushokfile->move(public_path($mushok_directory), $mushok_filename);

                $mushok_dir = $mushok_directory . $mushok_filename;
            }
            DB::table('mbmcomm.import_master')->where('id', $import_master_id)->update([
                'country_id' => $inputField->country ?? null,
                'inco_term_id' => $inputField->inco_term_id ?? null,
                'hscode' => $inputField->hscode ?? null,
                'port_id' => $inputField->port ?? null,
                'ship_company_id' => $inputField->ship_co ?? null,
                'ship_mode_id' => $inputField->ship_mode ?? null,
                'freight' => $inputField->freight ?? null,
                'fcl' => $inputField->fcl ?? null,
                'doc_type' => $inputField->doc_type ?? null,
                'doc_entry_date' => $inputField->doc_entry_date ?? null,
                'transp_doc_no1' => $inputField->transport_doc_no ?? null,
                'transp_doc_no2' => $inputField->transport_doc_ref ?? null,
                'transp_doc_date' => $inputField->transport_doc_date ?? null,
                'weight' => $inputField->weight ?? null,
                'cubic_measurement' => $inputField->cbm ?? null,
                'package' => $inputField->package ?? null,
                'pkg_uom_id' => $inputField->pkg_uom_id ?? null,
                'pkg_value' => $inputField->pkg_value ?? null,
                'pkg_currency_id' => $inputField->pkg_currency_id ?? null,
                'fab_qty' => $inputField->fab_qty ?? null,
                'fab_uom_id' => $inputField->f_uom ?? null,
                'fab_value' => $inputField->pkg_value ?? null,
                'acc_qty' => $inputField->acc_qty ?? null,
                'acc_uom_id' => $inputField->acc_uom ?? null,
                'mother_voyage_vessel_no' => $inputField->mother_voyage_no ?? null,
                'feeder_voyage_vessel_no' => $inputField->feeder_voyage_no ?? null,
                'freight_charge' => $inputField->freight_charge ?? 0,
                'vessel_id' => $inputField->mother_vessel ?? null,
                'vessel_id_1' => $inputField->mother_vessel1 ?? null,
                'epz_id' => $inputField->epz_id ?? null,
                'btma_path' => $btma_dir ?? null,
                'mushok_path' => $mushok_dir ?? null,
                'bank_guarantee_no' => $inputField->bank_guarantee_no ?? null,
                'bank_guarantee_date' => $inputField->bank_guarantee_date ?? null,
                'inv_no' => $inputField->inv_no ?? null,
                'inv_date' => $inputField->inv_date ?? null,
                'btma_no' => $inputField->btma_no ??  null,
                'btma_date' => $inputField->btma_date ??  null,
                'mushok_no' => $inputField->mushok_no ??  null,
                'mushok_date' => $inputField->mushok_date ??  null,
                'pi_type' => $inputField->pi_type ??  null,
                'doc_recv_date' => $inputField->doc_recv_date ??  null,
                'comments' => $inputField->comments ??  null,
                'delivery' => isset($inputField->delivery) && $inputField->delivery != "0000-00-00" && $inputField->delivery != "" ? $inputField->delivery : null,
                'packing_status' => isset($inputField->delivery) && $inputField->delivery != "0000-00-00" && $inputField->delivery != "" ? 2 : null,
                'status' => $inputField->status ??  null,
            ]);

            if ($inputField->lc_status == "Local" && $inputField->item == "Fab" && isset($inputField->btma_no)) {
                $bill_of_entry = BillOfEntry::updateOrCreate(
                    ['import_master_id' => $import_master_id],
                    [
                        'entry_no' => $inputField->btma_no ??  null,
                        'entry_date' => $inputField->btma_date ??  null,
                        'updated_by' => auth()->user()->id
                    ]
                );
            }

            $old_import_child_ids = DB::table('mbmcomm.import_child')->where('import_id', $import_master_id)->pluck('id');
            $old_import_child_item_details_ids = DB::table('mbmcomm.import_child_item_details')->whereIn('import_child_id', $old_import_child_ids)->pluck('id');
            $old_import_child_pi = DB::table('mbmcomm.import_child_pi')->whereIn('import_child_id', $old_import_child_ids)->get()->keyBy('id');

            $new_import_child_ids = [];
            $new_import_child_pi_ids = [];
            $new_import_child_item_details_ids = [];

            if(count($inputField->pi) > 0)
            {
                foreach ($inputField->pi as $pi) {

                    // if (isset($pi['is_dirty']) && $pi['is_dirty'] == false) {
                    //     $new_import_child_ids[] = $pi['import_child_id'];
                    //     continue;
                    // }

                    if (isset($pi['import_child_id']) && !empty($pi['import_child_id'])) {
                        // UPDATE import_child
                        DB::table('mbmcomm.import_child')
                            ->where('id', $pi['import_child_id'])
                            ->update([
                                'total_qty'   => $pi['imp_qty'],
                                'total_value' => $pi['imp_value'],
                                'fabric_qty' => $pi['fabric_qty'] ?? null,
                                'updated_by'  => auth()->id(),
                            ]);

                        $import_child_id = $pi['import_child_id'];
                    } else {
                        // INSERT import_child
                        $import_child_id = DB::table('mbmcomm.import_child')->insertGetId([
                            'import_id'        => $import_master_id,
                            'cm_pi_master_id' => $pi['pi_id'],
                            'total_qty'       => $pi['imp_qty'],
                            'total_value'     => $pi['imp_value'],
                            'fabric_qty' => $pi['fabric_qty'] ?? null,
                            'freight_charge' => $pi['freight_charge'] ?? null,
                            'created_by'      => auth()->id(),
                        ]);
                        
                    }
                
                    $new_import_child_ids[] =  $import_child_id;
      
                    foreach ($pi['final_pi_info'] as $pi_item) {
                        if(isset($pi_item['import_child_item_details_id']) && !empty($pi_item['import_child_item_details_id'])){
                            DB::table('mbmcomm.import_child_item_details')
                                ->where('id', $pi_item['import_child_item_details_id'])
                                ->update([
                                    'pi_qty' => $pi_item['pi_qty'] ?? null,
                                    'pi_value' => $pi_item['pi_value'] ?? null,
                                    'prev_imp_qty' => $pi_item['prev_imp_qty'] ?? null,
                                    'prev_imp_value' => $pi_item['prev_imp_value'] ?? null,
                                    'qty' => $pi_item['imp_qty'] ?? null,
                                    'imp_value' => $pi_item['imp_value'] ?? null,
                                    'imp_price' => ($pi_item['imp_value']) > 0 && ($pi_item['imp_qty'] > 0) ? number_format(($pi_item['imp_value'] / $pi_item['imp_qty']),2,'.','') : 0,
                                    // 'updated_by' => auth()->id(),
                                ]);
                            $import_child_item_details_id = $pi_item['import_child_item_details_id'];
                        } else {
                            $import_child_item_details_id = DB::table('mbmcomm.import_child_item_details')->insertGetId([
                                'mr_cat_item_id' => $pi_item['mr_cat_item_id'] ?? null,
                                'mr_cat_item_mcat_id' => $pi_item['mr_cat_item_mcat_id'] ?? null,
                                'import_id' => $import_master_id ?? null,
                                'import_child_id' => $import_child_id ?? null,
                                'cm_pi_master_id' => $pi_item['cm_pi_master_id'] ?? null,
                                'cm_pi_details_id' => $pi_item['cm_pi_details_id'] ?? null,
                                'order_id' => $pi_item['order_id'] ?? null,
                                'uom' => $pi_item['uom'] ?? null,
                                'pi_qty' => $pi_item['pi_qty'] ?? null,
                                'pi_value' => $pi_item['pi_value'] ?? null,
                                'prev_imp_qty' => $pi_item['prev_imp_qty'] ?? null,
                                'prev_imp_value' => $pi_item['prev_imp_value'] ?? null,
                                'qty' => $pi_item['imp_qty'] ?? null,
                                'imp_value' => $pi_item['imp_value'] ?? null,
                                'imp_price' => ($pi_item['imp_value']) > 0 && ($pi_item['imp_qty'] > 0) ? number_format(($pi_item['imp_value'] / $pi_item['imp_qty']),2,'.','') : 0,
                                'depends_on' => $pi_item['depends_on'] ?? null,
                                'art_id' => $pi_item['art_id'] ?? null,
                            ]);
                            
                        }
                        
                        if($pi_item['imp_qty'] > 0)
                        {
                            $new_import_child_item_details_ids[] = $import_child_item_details_id;
                        }
                    
                        foreach ($pi_item['details'] as $details) {
                            if($details['checked'] != true){
                                continue;
                            }
                            $old = null;
                            if (isset($details['import_child_pi_id']) && !empty($details['import_child_pi_id'])) {
                                $old = $old_import_child_pi[$details['import_child_pi_id']] ?? null;
                                $new_import_child_pi_ids[] = $details['import_child_pi_id'];
                            }
                
                            if (!$old) {

                                $importChildPiId = DB::table('mbmcomm.import_child_pi')->insertGetId([
                                'import_child_item_details_id' => $import_child_item_details_id,
                                    'import_child_id' => $import_child_id,
                                    'import_id' => $import_master_id ?? null,
                                    'cm_pi_master_id' => $pi_item['cm_pi_master_id'] ?? null,
                                    'cm_pi_details_id' => $pi_item['cm_pi_details_id'] ?? null,
                                    'cm_pi_size_details_id' => $details['cm_pi_size_details_id'] ?? null,
                                    'mr_cat_item_id' => $pi_item['mr_cat_item_id'] ?? null,
                                    'mr_cat_item_mcat_id' => $pi_item['mr_cat_item_mcat_id'] ?? null,
                                    'clr_id' => $details['clr_id'] ?? null,
                                    'po_id' => $details['po_id'] ?? null,
                                    'mr_product_size_id' => $details['size_id'] ?? null,
                                    'mr_product_size_name' => $details['mr_product_size_name'] ?? null,
                                    'tape_id' => $details['tape_id'] ?? null,
                                    'size_length' => $details['size_length'] ?? null,
                                    'pc_nine' => $details['clr_addt_name'] ?? null,
                                    'shade_id' => $details['shade_id'] ?? null,
                                    'brand_id' => $details['brand'] ?? null,
                                    'tex_id' => $details['tex_id'] ?? null,
                                    'pi_qty' => $details['pi_qty'] ?? null,
                                    'pi_value' => $details['pi_value'] ?? null,
                                    'pi_unit_price' => $details['pi_price'] ?? null,
                                    'qty' => $details['imp_qty'] ?? null,
                                    'imp_value' => $details['imp_value'] ?? null,
                                    'imp_price' => $details['imp_price'] ?? null,
                                    'uom' => $details['uom'] ?? null,
                                    'imp_uom' => $details['uom'] ?? null,
                                    'depends_on' => $details['depends_on'] ?? null,
                                    'order_id' => $details['order_id'] ?? null,
                                    'consumption' => $details['pi_unit_consumption'] ?? null,
                                    'garment_qty' => $details['garment_qty'] ?? null,
                                    'cm_pi_zipper_details_id' => isset($details['cm_pi_zipper_details_id']) ? $details['cm_pi_zipper_details_id'] : null,
                                    'country_id' => $details['cnt_id'] ?? null,
                                ]);
                                $new_import_child_pi_ids[] = $importChildPiId;
                                if(!empty($details['cm_pi_size_details_id']))
                                {
                                    $sizeDetails = CmPiSizeDetail::find($details['cm_pi_size_details_id']);
                                    $sizeDetails->import_qty += $details['imp_qty'] ?? 0;
                                    $sizeDetails->import_value += $details['imp_value'] ?? 0;
                                    $sizeDetails->save();
                                }
                                


                            } else {

                                DB::table('mbmcomm.import_child_pi')
                                    ->where('id', $old->id)
                                    ->update([
                                        'qty'       => $details['imp_qty'],
                                        'imp_value' => $details['imp_value'],
                                    ]);
                                if(!empty($details['cm_pi_size_details_id']))
                                {
                                    $sizeDetails = CmPiSizeDetail::find($details['cm_pi_size_details_id']);
                                    $sizeDetails->import_qty = ($sizeDetails->import_qty - ($old->qty ?? 0)) + $details['imp_qty'];
                                    $sizeDetails->import_value = ($sizeDetails->import_value - ($old->imp_value ?? 0)) + $details['imp_value'];
                                    $sizeDetails->save();
                                }
                            
                            }
                        }
                    }
                }
            }
            
            $removed = array_diff(array_keys($old_import_child_pi->toArray()), $new_import_child_pi_ids);

            if(count($removed) > 0)
            {
                foreach ($removed as $removed_id) {
                   
                    $old = $old_import_child_pi[$removed_id];
                    $sizeDetails = CmPiSizeDetail::find($old->cm_pi_size_details_id);
                    if($sizeDetails)
                    {
                        $sizeDetails->import_qty = $sizeDetails->import_qty > 0 ? ($sizeDetails->import_qty - ($old->qty ?? 0)) : 0;
                        $sizeDetails->import_value = $sizeDetails->import_value > 0 ? ($sizeDetails->import_value - ($old->imp_value ?? 0)) : 0;
                        $sizeDetails->save();
                    }
                    $delete = ImportChildPi::findOrFail($removed_id)->delete();
                   
                }
            }
            

            $removed_item_details_ids = array_diff(
                $old_import_child_item_details_ids->toArray(),
                $new_import_child_item_details_ids
            );

            if (count($removed_item_details_ids) > 0) {
                $import_childs = DB::table('mbmcomm.import_child_pi')
                    ->whereIn('import_child_item_details_id', $removed_item_details_ids)
                    ->get();
                foreach ($import_childs as $import_child) {
                    $sizeDetails = CmPiSizeDetail::find($import_child->cm_pi_size_details_id);
                    if( $sizeDetails)
                    {
                         $sizeDetails->import_qty = $sizeDetails->import_qty > 0 ? $sizeDetails->import_qty - ($import_child->qty ?? 0) : 0;
                        $sizeDetails->import_value = $sizeDetails->import_value > 0 ? $sizeDetails->import_value - ($import_child->imp_value ?? 0) : 0;
                        $sizeDetails->save();
                    }
                   
                }
               DB::table('mbmcomm.import_child_pi')
                    ->whereIn('import_child_item_details_id', $removed_item_details_ids)
                    ->delete();
                DB::table('mbmcomm.import_child_item_details')
                    ->whereIn('id', $removed_item_details_ids)
                    ->delete();
            }

            $removed_import_child_ids = array_diff(
                $old_import_child_ids->toArray(),
                $new_import_child_ids
            );
      
            if (count($removed_import_child_ids) > 0) {
                $import_childs = DB::table('mbmcomm.import_child_pi')
                    ->whereIn('import_child_id', $removed_import_child_ids)
                    ->get();
                foreach ($import_childs as $import_child) {
                    $sizeDetails = CmPiSizeDetail::find($import_child->cm_pi_size_details_id);
                    if($sizeDetails)
                    {
                        $sizeDetails->import_qty = $sizeDetails->import_qty > 0 ? $sizeDetails->import_qty - ($import_child->qty ?? 0) : 0;
                        $sizeDetails->import_value = $sizeDetails->import_value > 0 ? $sizeDetails->import_value - ($import_child->imp_value ?? 0) : 0;
                        $sizeDetails->save();
                    }
                    

                    $import_child->delete();
                }
                 DB::table('mbmcomm.import_child_pi')
                    ->whereIn('import_child_id', $removed_import_child_ids)
                    ->delete();
                 DB::table('mbmcomm.import_child_item_details')
                    ->whereIn('import_child_id', $removed_import_child_ids)
                    ->delete();
                DB::table('mbmcomm.import_child')
                    ->whereIn('id', $removed_import_child_ids)
                    ->delete();
            }




            // if ($inputField->pi_type == 1) {
            //     $import_child_manual_pi_ids = DB::table('mbmcomm.import_child_manual_pi')->where('import_id', $import_master_id)->pluck('id');
            //     $new_import_child_manual_pi_ids = [];
            //     foreach ($inputField->manual_pi as $pi) {
            //         DB::table('mbmcomm.import_child_manual_pi')->updateOrInsert(
            //             ['id' => $pi['id'] ?? null],
            //             [
            //                 'import_id' => $import_master_id,
            //                 'pi_id' => $pi['pi_id'] ?? null,
            //                 'item_id' => $pi['item_id'] ?? null,
            //                 'clr_id' => $pi['clr_id'] ?? null,
            //                 'imp_qty' => $pi['imp_qty'] ?? null,
            //                 'imp_uom' => $pi['imp_uom'] ?? null,
            //                 'imp_value' => $pi['imp_value'] ?? null,
            //                 'updated_by' => auth()->user()->id,
            //             ]
            //         );
            //         if (isset($pi['id'])) {
            //             $new_import_child_manual_pi_ids[] = $pi['id'];
            //         }
            //     }
            //     $removed_import_child_manual_pi_ids = array_diff($import_child_manual_pi_ids->toArray(), $new_import_child_manual_pi_ids);
            //     DB::table('mbmcomm.import_child_manual_pi')->whereIn('id', $removed_import_child_manual_pi_ids)->delete();

            //     //delete system pi
            //     DB::table('mbmcomm.import_child')->whereIn('id', $import_child_ids)->delete();
            //     DB::table('mbmcomm.import_child_pi')->whereIn('id', $import_child_pi_ids)->delete();
            //     DB::table('mbmcomm.import_child_item_details')->whereIn('id', $import_child_item_details_ids)->delete();
            // } else {
            //     //delete Manual pi
            //     DB::table('mbmcomm.import_child_manual_pi')->where('import_id', $import_master_id)->delete();

            //     foreach ($inputField->pi as $pi) {
            //         $import_child_pi = [];
            //         $import_child = ImportChild::updateOrCreate(
            //             ['id' => $pi['id'] ?? null],
            //             [
            //                 'import_id' => $import_master_id,
            //                 'cm_pi_master_id' => collect($pi['final_pi_info'])->first()['id'] ?? null,
            //                 'total_qty' => $pi['f_qty'] ?? null,
            //                 'total_value' => $pi['value'] ?? null,
            //                 'created_by' => auth()->user()->id,
            //             ]
            //         );
            //         $new_import_child_ids[] = $import_child_id = $import_child->id;


            //         foreach ($pi['final_pi_info'] as $final_pi_info) {

            //             $import_child_pi[] = [
            //                 'import_child_item_details_id' => $final_pi_info['import_child_item_details_id'] ?? null,
            //                 'import_child_pi_id' => $final_pi_info['import_child_pi_id'] ?? null,
            //                 'import_child_id' => $import_child_id,
            //                 'cm_pi_master_id' => $final_pi_info['id'] ?? null,
            //                 'mr_cat_item_id' => $final_pi_info['mr_cat_item_id'] ?? null,
            //                 'clr_id' => $final_pi_info['clr_id'] ?? null,
            //                 'mr_product_size_id' => $final_pi_info['mr_product_size_id'] ?? null,
            //                 'mr_product_size_name' => $final_pi_info['mr_product_size_name'] ?? null,
            //                 'tape_id' => $final_pi_info['tape_id'] ?? null,
            //                 'size_length' => $final_pi_info['size_length'] ?? null,
            //                 'pc_nine' => $final_pi_info['pc_nine'] ?? null,
            //                 'shade_id' => $final_pi_info['shade_id'] ?? null,
            //                 'brand' => $final_pi_info['brand'] ?? null,
            //                 'brand_id' => $final_pi_info['brand_id'] ?? null,
            //                 'stl_description' => $final_pi_info['stl_description'] ?? null,
            //                 'tex_id' => $final_pi_info['tex_id'] ?? null,
            //                 'pi_qty' => $final_pi_info['pi_qty'] ?? null,
            //                 'pi_value' => $final_pi_info['pi_value'] ?? null,
            //                 'pi_unit_price' => $final_pi_info['pi_unit_price'] ?? null,
            //                 'cm_pi_details_id' => $final_pi_info['cm_pi_details_id'] ?? null,
            //                 'qty' => $final_pi_info['qty'] ?? null,
            //                 'mr_cat_item_mcat_id' => $final_pi_info['mr_cat_item_mcat_id'] ?? null,
            //                 'uom' => $final_pi_info['uom'] ?? null,
            //                 'imp_uom' => $final_pi_info['imp_uom'] ?? null,
            //                 'imp_value' => $final_pi_info['imp_value'] ?? null,
            //                 'depends_on' => $final_pi_info['depends_on'] ?? null,
            //                 'order_id' => $final_pi_info['order_id'] ?? null,
            //                 'consumption' => $final_pi_info['consumption'] ?? null,
            //                 'garment_qty' => $final_pi_info['garment_qty'] ?? null,
            //                 'teeth_color' => $final_pi_info['teeth_color'] ?? null,
            //                 'puller_color' => $final_pi_info['puller_color'] ?? null,
            //                 'teeth_color_reference' => $final_pi_info['teeth_color_reference'] ?? null,
            //                 'puller_color_reference' => $final_pi_info['puller_color_reference'] ?? null,
            //                 'cm_pi_size_details_id' => $final_pi_info['size_details_id'] ?? null,
            //                 'cm_pi_zipper_details_id' => $final_pi_info['zipper_details_id'] ?? null,
            //                 'country_id' => $final_pi_info['country_id'] ?? null,
            //                 'clr_item_id' => ($final_pi_info['clr_id'] ?? null) . '_' . ($final_pi_info['mr_cat_item_id'] ?? null)
            //             ];
            //         }


            //         $item_wise_pi1 = collect($import_child_pi)->where('mr_cat_item_mcat_id', 1)->groupBy('clr_item_id')->toArray();
            //         $item_wise_pi2 = collect($import_child_pi)->where('mr_cat_item_mcat_id', '!=', 1)->groupBy('mr_cat_item_id')->toArray();
            //         $item_wise_pi = collect(array_merge($item_wise_pi1, $item_wise_pi2));

            //         foreach ($item_wise_pi as $pi_item) {
            //             $pi_item = collect($pi_item);

            //             $import_child_item_details = ImportChildItemDetail::updateOrCreate(
            //                 [
            //                     'id' => $pi_item->first()['import_child_item_details_id'] ?? null,
            //                     'mr_cat_item_id' => $pi_item->first()['mr_cat_item_id'] ?? null,
            //                 ],
            //                 [

            //                     'mr_cat_item_mcat_id' => $pi_item->first()['mr_cat_item_mcat_id'] ?? null,
            //                     'import_id' => $import_master_id ?? null,
            //                     'import_child_id' => $import_child_id ?? null,
            //                     'cm_pi_master_id' => $pi_item->first()['cm_pi_master_id'] ?? null,
            //                     'clr_id' => $pi_item->first()['clr_id'] ?? null,
            //                     'order_id' => $pi_item->first()['order_id'] ?? null,
            //                     'uom' => $pi_item->first()['uom'] ?? null,
            //                     'pi_qty' => $pi_item->sum('pi_qty') ?? null,
            //                     'qty' => $pi_item->sum('qty') ?? null,
            //                     'imp_value' => $pi_item->sum('imp_value') ?? null,
            //                     'depends_on' => $pi_item->first()['depends_on'] ?? null,
            //                     'cm_pi_details_id' => $pi_item->first()['cm_pi_details_id'] ?? null,
            //                 ]
            //             );
            //             $new_import_child_item_details_ids[] = $import_child_item_details_id = $import_child_item_details->id;

            //             foreach ($pi_item as $pi_item) {
            //                 DB::table('mbmcomm.import_child_pi')->updateOrInsert(
            //                     ['id' => $pi_item['import_child_pi_id']],
            //                     [
            //                         'import_child_item_details_id' => $import_child_item_details_id,
            //                         'import_child_id' => $import_child_id,
            //                         'cm_pi_master_id' => $pi_item['cm_pi_master_id'] ?? null,
            //                         'mr_cat_item_id' => $pi_item['mr_cat_item_id'] ?? null,
            //                         'clr_id' => $pi_item['clr_id'] ?? null,
            //                         'mr_product_size_id' => $pi_item['mr_product_size_id'] ?? null,
            //                         'mr_product_size_name' => $pi_item['mr_product_size_name'] ?? null,
            //                         'tape_id' => $pi_item['tape_id'] ?? null,
            //                         'size_length' => $pi_item['size_length'] ?? null,
            //                         'pc_nine' => $pi_item['pc_nine'] ?? null,
            //                         'shade_id' => $pi_item['shade_id'] ?? null,
            //                         'brand' => $pi_item['brand'] ?? null,
            //                         'brand_id' => $pi_item['brand_id'] ?? null,
            //                         'stl_description' => $final_pi_info['stl_description'] ?? null,
            //                         'tex_id' => $pi_item['tex_id'] ?? null,
            //                         'pi_qty' => $pi_item['pi_qty'] ?? null,
            //                         'pi_value' => $pi_item['pi_value'] ?? null,
            //                         'pi_unit_price' => $pi_item['pi_unit_price'] ?? null,
            //                         'cm_pi_details_id' => $pi_item['cm_pi_details_id'] ?? null,
            //                         'qty' => $pi_item['qty'] ?? null,
            //                         'mr_cat_item_mcat_id' => $pi_item['mr_cat_item_mcat_id'] ?? null,
            //                         'uom' => $pi_item['uom'] ?? null,
            //                         'imp_uom' => $pi_item['imp_uom'] ?? null,
            //                         'imp_value' => $pi_item['imp_value'] ?? null,
            //                         'depends_on' => $pi_item['depends_on'] ?? null,
            //                         'order_id' => $pi_item['order_id'] ?? null,
            //                         'consumption' => $pi_item['consumption'] ?? null,
            //                         'garment_qty' => $pi_item['garment_qty'] ?? null,
            //                         'teeth_color' => $pi_item['teeth_color'] ?? null,
            //                         'puller_color' => $pi_item['puller_color'] ?? null,
            //                         'teeth_color_reference' => $pi_item['teeth_color_reference'] ?? null,
            //                         'puller_color_reference' => $pi_item['puller_color_reference'] ?? null,
            //                         'cm_pi_size_details_id' => $pi_item['cm_pi_size_details_id'] ?? null,
            //                         'cm_pi_zipper_details_id' => $pi_item['cm_pi_zipper_details_id'] ?? null,
            //                         'country_id' => $pi_item['country_id'] ?? null,
            //                     ]
            //                 );
            //                 if (isset($pi_item['import_child_pi_id'])) {
            //                     $new_import_child_pi_ids[] = $pi_item['import_child_pi_id'];
            //                 }
            //             }
            //         }
            //     }

            //     $removed_import_child_ids = array_diff($import_child_ids->toArray(), $new_import_child_ids);
            //     $removed_import_child_pi_ids = array_diff($import_child_pi_ids->toArray(), $new_import_child_pi_ids);
            //     $removed_import_child_item_details_ids = array_diff($import_child_item_details_ids->toArray(), $new_import_child_item_details_ids);

            //     DB::table('mbmcomm.import_child')->whereIn('id', $removed_import_child_ids)->delete();
            //     DB::table('mbmcomm.import_child_pi')->whereIn('id', $removed_import_child_pi_ids)->delete();
            //     DB::table('mbmcomm.import_child_item_details')->whereIn('id', $removed_import_child_item_details_ids)->delete();
            // }


            //Container Info Update
            $import_child_container_ids = DB::table('mbmcomm.import_child_container')->where('import_id', $import_master_id)->pluck('id');
            $new_import_child_container_ids = [];
            foreach ($inputField->container as $container) {
                if (isset($container['id'])) {
                    $new_import_child_container_ids[] = $container['id'];
                }
                DB::table('mbmcomm.import_child_container')->updateOrInsert(
                    ['id' => $container['id'] ?? null],
                    [
                        'import_id' => $import_master_id,
                        'name' => $container['container_name'] ?? null,
                        'size' => $container['container_size'] ?? null,
                    ]
                );
            }
            $import_child_container_ids = array_diff($import_child_container_ids->toArray(), $new_import_child_container_ids);

            DB::table('mbmcomm.import_child_container')->whereIn('id', $import_child_container_ids)->delete();



            if (isset($inputField->status) && $inputField->status == '1') {
                $data["btn_link"] = url("commercial/import/local_chalan/list");
                $data["subject"] = "BL No. $inputField->transport_doc_no Consignment Updated";
                $data['body'] = 'This is to inform you that a BL NO. <b>"' . $inputField->transport_doc_no . '"</b> has been sent by <b>' . auth()->user()->name . '</b>.';
                $users = User::permission("Consignment Created Notification")->get();

                if (!$users->isEmpty()) {
                    foreach ($users as $user) {
                        $user->notify(
                            (new NotifyWithEmail($data))->delay(
                                now()->addSeconds(2)
                            )
                        );
                    }
                }
                $data["type"] = "success";
                $data["message"] = "BL No. $inputField->transport_doc_no Successfully Updated";
            }

            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Sucessfully Consignment Update';
            $data['id'] = $import_master_id;
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }
    public function getPiData(Request $request)
    {
        try {
            $pi_ids = DB::table('mbmcomm.btb_child_pi as a')
                ->leftJoin('mbmcomm.btb_child as b', 'a.btb_child_id', 'b.id')
                ->where('b.amend_reason', '!=', 'Cancel')
                ->where('a.status', '!=', 1)
                ->where('a.btb_master_id', $request->btb_id)->pluck('a.cm_pi_master_id')->toArray();
            $pi = DB::table('cm_pi_master as a')
                ->select('a.pi_no', 'a.id')
                ->whereIn('a.id', $pi_ids)
                ->orderBy('a.pi_no', 'ASC')
                ->groupBy('a.pi_no')
                ->get();
            $item = [];
            $color = [];
            if (isset($request->pi_type) && $request->pi_type == "manual_pi") {
                $item = item_by_id();
                $color = material_color_by_id();
            }
            $data['value'] = $pi;
            $data['item'] = $item;
            $data['color'] = $color;
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['value'] = [];
            $data['type'] = 'error';
            return $data;
        }
    }
    public function getPiInformation(Request $request)
    {

        $pi_data  = $this->consignmentService->piData($request);
        return response()->json($pi_data);
        // try {
        $getColor = material_color_by_id();
        $getCountry = country_by_id();
        $pi = DB::table('cm_pi_master as a')
            ->join('mbmcomm.btb_child_pi as bcp', 'a.id', 'bcp.cm_pi_master_id')
            ->join('cm_pi_details as b', 'a.id', 'b.pi_id')
            ->leftJoin('mr_order_entry as f', 'b.order_id', 'f.order_id')
            ->leftJoin('mr_style as h', 'f.mr_style_stl_id', 'h.stl_id')
            ->leftJoin('uom as g', 'b.uom', 'g.id')
            ->leftJoin('mr_article as i', 'b.art_id', 'i.id')
            // ->leftJoin('mr_material_color as c', 'b.clr_id', 'c.clr_id')
            ->leftJoin('mr_cat_item as d', 'b.mr_cat_item_id', 'd.id')
            // ->leftJoin('pms.products as mconp', 'b.mr_cat_item_id', 'mconp.id')
            ->leftJoin('mr_product_size as e', 'b.size', 'e.id')
            ->select([
                'a.*',
                'b.id as cm_pi_details_id',
                'b.pi_qty',
                'b.pi_value',
                'b.pi_unit_price',
                'b.depends_on',
                'b.mr_cat_item_id',
                'b.clr_id',
                'b.size as mr_product_size_id',
                'b.mr_cat_item_mcat_id',
                'b.uom',
                'b.order_id',
                'b.consumption',
                'b.garments_qty as garment_qty',
                'b.pi_revision_price',
                'b.pi_revision_value',
                'b.mr_order_bom_costing_booking_id',
                // 'c.clr_name',
                // DB::raw('CONCAT(c.clr_name, \' \', c.clr_addt_name) AS clr_name'),
                DB::raw('false AS imp_uom'),
                DB::raw('null AS imp_value'),
                // DB::raw("CASE WHEN a.pi_type = '5' THEN mconp.name ELSE d.item_name END AS item_name"),
                'd.item_name',
                'e.mr_product_pallete_name as mr_product_size_name',
                'g.measurement_short_name',
                'h.stl_description',
                'i.construction',
            ])
            ->where('bcp.btb_master_id', $request->btb_id)
            ->where('a.pi_no', $request->pi_no)
            ->orderBy('a.pi_no', 'ASC')
            ->distinct('a.id')
            ->get();
        collect($pi)->map(function ($q) use ($getColor) {
            $q->pi_unit_price = ($q->pi_revision_price != null && $q->pi_revision_price != "0") ? $q->pi_revision_price : $q->pi_unit_price;
            $q->pi_value = ($q->pi_revision_value != null && $q->pi_revision_value != "0") ? $q->pi_revision_value : $q->pi_value;
            $q->clr_name = isset($getColor[$q->clr_id]->clr_name) ? $getColor[$q->clr_id]->clr_name : '';
            $q->clr_name .=  isset($getColor[$q->clr_id]->clr_addt_name) ? ' ' . $getColor[$q->clr_id]->clr_addt_name : '';
            return $q;
        });

        $details_size = DB::table('cm_pi_size_details as a')
            // ->leftJoin('mr_material_color as b', 'a.clr_id', 'b.clr_id')
            ->leftJoin('mr_product_size as c', 'a.size_id', 'c.id')
            ->whereIn('a.cm_pi_details_id', $pi->pluck('cm_pi_details_id'))
            ->select([
                'a.*',
                // 'b.clr_name',
                // DB::raw('CONCAT(b.clr_name, \' \', b.clr_addt_name) AS clr_name'),
                'c.mr_product_pallete_name as mr_product_size_name',
            ])
            ->get();
        $mr_purchase_order_info = DB::table('mr_purchase_order')->whereIn('po_id', $details_size->pluck('po_id')->unique())->get();
        collect($details_size)->map(function ($q) use ($getColor, $getCountry, $mr_purchase_order_info) {
            $q->pi_price = ($q->pi_revision_price != null && $q->pi_revision_price != "0") ? $q->pi_revision_price : $q->pi_price;
            $q->pi_value = ($q->pi_revision_value != null && $q->pi_revision_value != "0") ? $q->pi_revision_value : $q->pi_value;
            $q->clr_name = isset($getColor[$q->clr_id]->clr_name) ? $getColor[$q->clr_id]->clr_name : '';
            $q->clr_name .=  isset($getColor[$q->clr_id]->clr_addt_name) ? ' ' . $getColor[$q->clr_id]->clr_addt_name : '';
            $q->clr_name .=  isset($mr_purchase_order_info->where('po_id', $q->po_id)->first()->remarks) ? '-(' . $mr_purchase_order_info->where('po_id', $q->po_id)->first()->remarks . ')' : '';
            $q->country_name = $getCountry[$q->country_id]->cnt_name ?? null;
            return $q;
        });
        $pi_size_details = DB::table('cm_pi_size_details as sd')
            // ->leftJoin('mr_material_color as c', 'sd.clr_id', 'c.clr_id')
            ->leftJoin('mr_product_size as s', 'sd.size_id', 's.id')
            ->leftJoin('mr_purchase_order as mpo', 'sd.po_id', '=', 'mpo.po_id')
            ->leftJoin('mr_supplier_shades as t', 'sd.shade_id', 't.id')
            ->leftJoin('mr_thread_brand as b', 'sd.brand', 'b.id')
            ->leftJoin('mr_tex_count as tx', 'sd.tex_id', 'tx.id')
            ->select(
                'sd.*'
                // ,'c.clr_name'
                ,
                'mpo.remarks as pc_nine',
                // DB::raw('CONCAT(c.clr_name, \' \', c.clr_addt_name) AS clr_name'),
                's.mr_product_pallete_name as size',
                't.shade_name',
                'b.id as brand_id',
                'b.name as brand',
                'tx.tex_name',
                'tx.length'
            )
            ->whereIn('sd.cm_pi_details_id', $pi->pluck('cm_pi_details_id'))
            ->get();
        collect($pi_size_details)->map(function ($q) use ($getColor, $getCountry) {
            $q->pi_price = ($q->pi_revision_price != null && $q->pi_revision_price != "0") ? $q->pi_revision_price : $q->pi_price;
            $q->pi_value = ($q->pi_revision_value != null && $q->pi_revision_value != "0") ? $q->pi_revision_value : $q->pi_value;
            $q->clr_name = isset($getColor[$q->clr_id]->clr_name) ? $getColor[$q->clr_id]->clr_name : '';
            $q->clr_name .=  isset($getColor[$q->clr_id]->clr_addt_name) ? ' ' . $getColor[$q->clr_id]->clr_addt_name : '';
            $q->country_name = $getCountry[$q->country_id]->cnt_name ?? null;
            return $q;
        });
        if (!$pi_size_details->isEmpty()) {
            $pi_size_details = collect($pi_size_details)->groupBy('cm_pi_details_id', true);
        }

        $zipper_details = DB::table('cm_pi_zipper_details as zd')
            // ->leftJoin('mr_material_color as c', 'zd.clr_id', 'c.clr_id')
            ->leftJoin('mr_tape_color as t', 'zd.tape_id', 't.id')
            ->leftJoin('mr_purchase_order as mpo', 'zd.po_id', '=', 'mpo.po_id')
            ->select(
                'zd.*',
                // 'c.clr_name',
                // DB::raw('CONCAT(c.clr_name, \' \', c.clr_addt_name) AS clr_name'),

                't.tape_color',
                'mpo.remarks as pc_nine'
            )
            ->whereIn('zd.cm_pi_details_id', $pi->pluck('cm_pi_details_id'))
            ->get();
        collect($zipper_details)->map(function ($q) use ($getColor) {
            $q->clr_name = isset($getColor[$q->clr_id]->clr_name) ? $getColor[$q->clr_id]->clr_name : '';
            $q->clr_name .=  isset($getColor[$q->clr_id]->clr_addt_name) ? ' ' . $getColor[$q->clr_id]->clr_addt_name : '';
            return $q;
        });
        if (!$zipper_details->isEmpty()) {
            $zipper_details = collect($zipper_details)->groupBy('cm_pi_details_id', true);
        }
        $con_imp_pi_data = DB::table('mbmcomm.import_child_pi as a')
            ->leftJoin('cm_pi_details as b', 'a.cm_pi_details_id', 'b.id')
            ->whereIn('a.cm_pi_master_id', $pi->pluck('id'))
            ->select('a.*', 'b.mr_order_bom_costing_booking_id')
            ->get();
        $con_imp_pi_data_rev = DB::table('mbmcomm.import_child_pi as a')
            ->leftJoin('cm_pi_details as b', 'a.cm_pi_details_id', 'b.id')
            ->whereIn('a.cm_pi_master_id', $pi->pluck('ref_pi_id'))
            ->select('a.*', 'b.mr_order_bom_costing_booking_id')
            ->get();
        $con_imp_pi_data_rev_item_bom_clr = $con_imp_pi_data_rev->groupBy(['mr_cat_item_id', 'mr_order_bom_costing_booking_id', 'clr_id']);
        $pi = $pi->toArray();
        $new_pi = [];

        foreach ($pi as $item) {

            if ($item->item_name == 'Thread' && $item->depends_on != '0') {
                $new_item = new \StdClass();
                $new_item = clone $item;
                $details = collect([]);
                $size_details = isset($pi_size_details[$new_item->cm_pi_details_id]) ? $pi_size_details[$new_item->cm_pi_details_id] : [];
                $with_color  = collect($size_details)->where('clr_id', '<>', 0);
                if (count($with_color) > 0) {
                    $with_color = collect($with_color)->groupBy('clr_id')->map(function ($q) {
                        $sd = (object)[];
                        $sd->clr_id = collect($q)->first()->clr_id;
                        $sd->clr_name = collect($q)->first()->clr_name;
                        $sd->pc_nine = collect($q)->first()->pc_nine;
                        $sd->garment_qty = collect($q)->first()->garment_qty;
                        $sd->shades = collect($q)->map(function ($sd) {
                            $sd->shade_text = $sd->shade_id . '_' . $sd->remarks;
                            return $sd;
                        })->groupBy('shade_text')->map(function ($sd) {
                            $shade = (object)[];
                            $shade->shade_id = collect($sd)->first()->shade_id;
                            $shade->shade_name = collect($sd)->first()->shade_name;
                            $shade->remarks = collect($sd)->first()->remarks;
                            $shade->texes = collect($sd);

                            $shade->total_qty = collect($sd)->sum('pi_qty');
                            $shade->total_value = collect($sd)->sum('pi_value');
                            $shade->rowSpan = count($shade->texes);
                            return $shade;
                        })->values();
                        $sd->rowSpan = collect($sd->shades)->sum('rowSpan');
                        return $sd;
                    });
                    $details = collect($details)->merge($with_color);
                }

                $without_color = collect($size_details)->where('clr_id', 0);
                if (count($without_color) > 0) {
                    $without_color = collect($without_color)->groupBy('garment_qty')->map(function ($q) {
                        $sd = (object)[];
                        $sd->clr_id = '';
                        $sd->clr_name = '';
                        $sd->pc_nine = '';
                        $sd->garment_qty = collect($q)->first()->garment_qty;
                        $sd->shades = collect($q)->map(function ($sd) {
                            $sd->shade_text = $sd->shade_id . '_' . $sd->remarks;
                            return $sd;
                        })->groupBy('shade_text')->map(function ($sd) {
                            $shade = (object)[];
                            $shade->shade_id = collect($sd)->first()->shade_id;
                            $shade->shade_name = collect($sd)->first()->shade_name;
                            $shade->texes = collect($sd);
                            $shade->total_qty = collect($sd)->sum('pi_qty');
                            $shade->total_value = collect($sd)->sum('pi_value');
                            $shade->rowSpan = count($shade->texes);
                            return $shade;
                        })->values();
                        $sd->rowSpan = collect($sd->shades)->sum('rowSpan');
                        return $sd;
                    });
                    $details = collect($details)->merge($without_color);
                }
                $new_item->pi_size_details = $details;
                foreach ($new_item->pi_size_details as $dtl1) {
                    foreach ($dtl1->shades as $dtl2) {
                        foreach ($dtl2->texes as $dtl3) {
                            $new_item->clr_id = $dtl3->clr_id ?? null;
                            $new_item->clr_name = $dtl3->clr_name ?? null;
                            $new_item->tape_id = null;
                            $new_item->tape_color = null;
                            $new_item->size_length = $dtl3->length ?? null;
                            $new_item->mr_product_size_name = $dtl3->size ?? null;
                            $new_item->mr_product_size_id = $dtl3->size_id ?? null;
                            $new_item->pi_qty = $dtl3->pi_qty ?? null;
                            $new_item->pi_value = $dtl3->pi_value ?? null;
                            $new_item->pi_unit_price = $dtl3->pi_price ?? null;
                            $new_item->pc_nine = $dtl3->pc_nine ?? null;
                            $new_item->zipper_details_id = null;
                            $new_item->size_details_id = $dtl3->id ?? null;
                            $new_item->stl_description = $dtl3->remarks ?? null;
                            $new_item->shade_name = $dtl3->shade_name ?? null;
                            $new_item->shade_id = $dtl3->shade_id ?? null;
                            $new_item->brand = $dtl3->brand ?? null;
                            $new_item->brand_id = $dtl3->brand_id ?? null;
                            $new_item->tex_name = $dtl3->tex_name ?? null;
                            $new_item->tex_id = $dtl3->tex_id ?? null;
                            $new_item->qty = null;
                            $new_item->pre_imp_qty = $con_imp_pi_data->where('cm_pi_master_id', $dtl3->cm_pi_master_id)->where('cm_pi_details_id', $dtl3->cm_pi_details_id)->where('cm_pi_size_details_id', $dtl3->id)->sum('qty') ?? null;
                            if ($con_imp_pi_data_rev_item_bom_clr->count() > 0) {
                                $new_item->pre_imp_qty += isset($con_imp_pi_data_rev_item_bom_clr[$dtl3->mr_cat_item_id][$dtl3->mr_order_bom_costing_booking_id][$dtl3->clr_id]) ? $con_imp_pi_data_rev_item_bom_clr[$dtl3->mr_cat_item_id][$dtl3->mr_order_bom_costing_booking_id][$dtl3->clr_id]->sum('qty') : 0;
                            }
                            $new_item->garment_qty = $dtl3->garment_qty ?? null;
                            $new_item->consumption = $dtl3->pi_unit_consumption ?? null;
                            $new_item->teeth_color =  null;
                            $new_item->puller_color =  null;
                            $new_item->teeth_color_reference =  null;
                            $new_item->puller_color_reference =  null;
                            $new_item->country_id = $dtl3->country_id ?? null;
                            $new_item->country_name = $dtl3->country_name ?? null;
                            $xy = clone $new_item;
                            $new_pi[] = $xy;
                        }
                    }
                }
            } elseif (($item->item_name == 'Zipper' || $item->item_name == 'Hidden Zipper' || $item->item_name == 'Drawcord') && ($item->depends_on != '0')) {
                // dd($item);
                $new_item = new \StdClass();
                $new_item = clone $item;
                $size_dtls = isset($zipper_details[$new_item->cm_pi_details_id]) ? $zipper_details[$new_item->cm_pi_details_id] : [];
                if(count($size_dtls) > 0)
                {
                    $new_item->pi_size_details = collect($size_dtls)->groupBy('clr_id')->map(function ($z) {
                        $color = (object)[];
                        $color->clr_id = collect($z)->first()->clr_id;
                        $color->clr_name = collect($z)->first()->clr_name;
                        $color->pc_nine = collect($z)->first()->pc_nine;
                        $color->tape = collect($z)->groupBy('tape_id')->map(function ($t) {
                            $tape = (object)[];
                            $tape->tape_id = collect($t)->first()->tape_id;
                            $tape->tape_color = collect($t)->first()->tape_color;
                            $tape->sizes = collect($t)->map(function ($s) {
                                $product_size = explode(',', $s->mr_product_size_name);
                                $sizes =  [];
                                if (count($product_size) > 0) {

                                    foreach ($product_size as $key => $value) {
                                        $size_name = preg_split("/(\/| \?|=|X|x|-)/", $value)[0];
                                        $check_size = preg_split("/(\/| \?|=|X|x|-)/", $value);
                                        $check_size_integer = end($check_size);
                                        $sizes[] = !(int) $check_size_integer ? $value : $check_size_integer;
                                    }
                                }

                                $s->mr_product_size_name = count($sizes) > 0 ? rtrim(implode(', ', $sizes), ',') : '';

                                return $s;
                            });
                            $tape->rowSpan = count($t);
                            return $tape;
                        })->values();
                        $color->rowSpan = count($z);
                        return $color;
                    })->values();
                    foreach ($new_item->pi_size_details as $dtl1) {
                        foreach ($dtl1->tape as $dtl2) {
                            foreach ($dtl2->sizes as $dtl3) {
                                $new_item->clr_id = $dtl3->clr_id ?? null;
                                $new_item->clr_name = $dtl3->clr_name ?? null;
                                $new_item->tape_id = $dtl3->tape_id ?? null;
                                $new_item->tape_color = $dtl3->tape_color ?? null;
                                $new_item->size_length = $dtl3->size_length ?? null;
                                $new_item->mr_product_size_name = $dtl3->size_name ?? null;
                                $new_item->mr_product_size_id = null;
                                $new_item->pi_qty = $dtl3->pi_qty ?? null;
                                $new_item->pi_value = $dtl3->pi_value ?? null;
                                $new_item->pi_unit_price = $dtl3->pi_price ?? null;
                                $new_item->pc_nine = $dtl3->pc_nine ?? null;
                                $new_item->zipper_details_id = $dtl3->id ?? null;
                                $new_item->size_details_id = null;
                                $new_item->shade_name = null;
                                $new_item->shade_id = null;
                                $new_item->brand = null;
                                $new_item->brand_id = null;
                                $new_item->tex_name = null;
                                $new_item->tex_id = null;
                                $new_item->qty = null;
                                $new_item->pre_imp_qty = $con_imp_pi_data->where('cm_pi_master_id', $dtl3->cm_pi_master_id)->where('cm_pi_details_id', $dtl3->cm_pi_details_id)->where('cm_pi_zipper_details_id', $dtl3->id)->sum('qty') ?? null;
                                if ($con_imp_pi_data_rev_item_bom_clr->count() > 0) {
                                    $new_item->pre_imp_qty += isset($con_imp_pi_data_rev_item_bom_clr[$dtl3->mr_cat_item_id][$dtl3->mr_order_bom_costing_booking_id][$dtl3->clr_id]) ? $con_imp_pi_data_rev_item_bom_clr[$dtl3->mr_cat_item_id][$dtl3->mr_order_bom_costing_booking_id][$dtl3->clr_id]->sum('qty') : 0;
                                }
                                $new_item->garment_qty = $dtl3->qty ?? null;
                                $new_item->consumption = $dtl3->pi_unit_consumption ?? null;
                                $new_item->teeth_color = $dtl3->teeth_color ?? null;
                                $new_item->puller_color = $dtl3->puller_color ?? null;
                                $new_item->teeth_color_reference = $dtl3->teeth_color_reference ?? null;
                                $new_item->puller_color_reference = $dtl3->puller_color_reference ?? null;
                                $new_item->country_id = null;
                                $new_item->country_name = null;
                                $xy = clone $new_item;
                                $new_pi[] = $xy;
                            }
                        }
                    }
                }else{
                    $details = $details_size->where('cm_pi_details_id', $item->cm_pi_details_id)->groupBy('clr_id', 'size_id');
                    foreach ($details as $detail) {
                        foreach ($detail as $dtl) {

                            $item->clr_id = $dtl->clr_id ?? null;
                            $item->clr_name = $dtl->clr_name ?? null;
                            $item->tape_id = null;
                            $item->tape_color = null;
                            $item->size_length = null;
                            $item->pc_nine = null;
                            $item->zipper_details_id = null;
                            $item->size_details_id = $dtl->id ?? null;;
                            $item->shade_name = null;
                            $item->shade_id = null;
                            $item->brand = null;
                            $item->brand_id = null;
                            $item->tex_name = null;
                            $item->tex_id = null;
                            $item->mr_product_size_name = $dtl->mr_product_size_name ?? null;
                            $item->mr_product_size_id = $dtl->size_id ?? null;
                            $item->pi_qty = $dtl->pi_qty ?? null;
                            $item->pre_imp_qty = $con_imp_pi_data->where('cm_pi_master_id', $detail->first()->cm_pi_master_id)->where('cm_pi_details_id', $detail->first()->cm_pi_details_id)->where('cm_pi_size_details_id', $detail->first()->id)->sum('qty') ?? null;
                            if ($con_imp_pi_data_rev_item_bom_clr->count() > 0) {
                                $item->pre_imp_qty += isset($con_imp_pi_data_rev_item_bom_clr[$item->mr_cat_item_id][$item->mr_order_bom_costing_booking_id][$item->clr_id]) ? $con_imp_pi_data_rev_item_bom_clr[$item->mr_cat_item_id][$item->mr_order_bom_costing_booking_id][$item->clr_id]->sum('qty') : 0;
                            }
                            $item->pi_value = $dtl->pi_value ?? null;
                            $item->pi_unit_price = $dtl->pi_price ?? null;
                            $item->qty = null;
                            $item->garment_qty = $dtl->garment_qty ?? null;
                            $item->consumption = $dtl->pi_unit_consumption ?? null;
                            $item->teeth_color =  null;
                            $item->puller_color =  null;
                            $item->teeth_color_reference =  null;
                            $item->puller_color_reference =  null;
                            $item->country_name =  $detail->first()->country_name ?? null;
                            $item->country_id =  $detail->first()->country_id ?? null;
                            $xy = clone $item;
                            $new_pi[] = $xy;
                        }
                    }
                }
            } else {
                if ($item->depends_on == '0') {
                    $item->tape_id = null;
                    $item->tape_color = null;
                    $item->size_length = null;
                    $item->pc_nine = null;
                    $item->zipper_details_id = null;
                    $item->size_details_id = null;
                    $item->shade_name = null;
                    $item->shade_id = null;
                    $item->brand = null;
                    $item->brand_id = null;
                    $item->tex_name = null;
                    $item->tex_id = null;
                    $item->qty = null;
                    $item->pre_imp_qty = $con_imp_pi_data->where('cm_pi_master_id', $item->id)->where('cm_pi_details_id', $item->cm_pi_details_id)->sum('qty') ?? null;
                    if ($con_imp_pi_data_rev_item_bom_clr->count() > 0) {
                        $item->pre_imp_qty += isset($con_imp_pi_data_rev_item_bom_clr[$item->mr_cat_item_id][$item->mr_order_bom_costing_booking_id][$item->clr_id]) ? $con_imp_pi_data_rev_item_bom_clr[$item->mr_cat_item_id][$item->mr_order_bom_costing_booking_id][$item->clr_id]->sum('qty') : 0;
                    }
                    $item->teeth_color =  null;
                    $item->puller_color =  null;
                    $item->teeth_color_reference =  null;
                    $item->puller_color_reference =  null;
                    $item->country_id = null;
                    $item->country_name = null;

                    $xy = clone $item;
                    $new_pi[] = $xy;
                } else {
                    if ($item->depends_on == '1' || $item->depends_on == '4') {
                        if ($item->depends_on == '1') {
                            $details = $details_size->where('cm_pi_details_id', $item->cm_pi_details_id)->groupBy('clr_id');
                        } else {
                            $details = $details_size->where('cm_pi_details_id', $item->cm_pi_details_id)->groupBy('country_name');
                        }
                        foreach ($details as $detail) {
                            $item->clr_id = $detail->first()->clr_id ?? null;
                            $item->clr_name = $detail->first()->clr_name ?? null;
                            $item->tape_id = null;
                            $item->tape_color = null;
                            $item->size_length = null;
                            $item->pc_nine = null;
                            $item->zipper_details_id = null;
                            $item->size_details_id = $detail->first()->id ?? null;
                            $item->shade_name = null;
                            $item->shade_id = null;
                            $item->brand = null;
                            $item->brand_id = null;
                            $item->tex_name = null;
                            $item->tex_id = null;
                            $item->mr_product_size_name = $detail->first()->mr_product_size_name ?? null;
                            $item->mr_product_size_id = $detail->first()->size_id ?? null;
                            $item->pi_qty = $detail->sum('pi_qty') ?? null;
                            $item->pi_value = $detail->sum('pi_value') ?? null;
                            $item->pi_unit_price = $detail->avg('pi_price') ?? null;
                            $item->qty = null;
                            $item->pre_imp_qty = $con_imp_pi_data->where('cm_pi_master_id', $detail->first()->cm_pi_master_id)->where('cm_pi_details_id', $detail->first()->cm_pi_details_id)->where('cm_pi_size_details_id', $detail->first()->id)->sum('qty') ?? null;
                            if ($con_imp_pi_data_rev_item_bom_clr->count() > 0) {
                                $item->pre_imp_qty += isset($con_imp_pi_data_rev_item_bom_clr[$item->mr_cat_item_id][$item->mr_order_bom_costing_booking_id][$item->clr_id]) ? $con_imp_pi_data_rev_item_bom_clr[$item->mr_cat_item_id][$item->mr_order_bom_costing_booking_id][$item->clr_id]->sum('qty') : 0;
                            }
                            $item->garment_qty = $detail->first()->garment_qty ?? null;
                            $item->consumption = $detail->first()->pi_unit_consumption ?? null;
                            $item->teeth_color =  null;
                            $item->puller_color =  null;
                            $item->teeth_color_reference =  null;
                            $item->puller_color_reference =  null;
                            $item->country_name =  $detail->first()->country_name ?? null;
                            $item->country_id =  $detail->first()->country_id ?? null;

                            $xy = clone $item;
                            $new_pi[] = $xy;
                        }
                    } elseif ($item->depends_on == '2' || $item->depends_on == '6') {
                        $details = $details_size->where('cm_pi_details_id', $item->cm_pi_details_id)->groupBy('size_id');
                        foreach ($details as $detail) {
                            $item->clr_id = $detail->first()->clr_id ?? null;
                            $item->clr_name = $detail->first()->clr_name ?? null;
                            $item->tape_id = null;
                            $item->tape_color = null;
                            $item->size_length = null;
                            $item->pc_nine = null;
                            $item->zipper_details_id = null;
                            $item->size_details_id = $detail->first()->id ?? null;
                            $item->shade_name = null;
                            $item->shade_id = null;
                            $item->brand = null;
                            $item->brand_id = null;
                            $item->tex_name = null;
                            $item->tex_id = null;
                            $item->mr_product_size_name = $detail->first()->mr_product_size_name ?? null;
                            $item->mr_product_size_id = $detail->first()->size_id ?? null;
                            $item->pi_qty = $detail->sum('pi_qty') ?? null;
                            $item->pi_value = $detail->sum('pi_value') ?? null;
                            $item->pi_unit_price = $detail->avg('pi_price') ?? null;
                            $item->qty = null;
                            $item->pre_imp_qty = $con_imp_pi_data->where('cm_pi_master_id', $detail->first()->cm_pi_master_id)->where('cm_pi_details_id', $detail->first()->cm_pi_details_id)->where('cm_pi_size_details_id', $detail->first()->id)->sum('qty') ?? null;
                            if ($con_imp_pi_data_rev_item_bom_clr->count() > 0) {
                                $item->pre_imp_qty += isset($con_imp_pi_data_rev_item_bom_clr[$item->mr_cat_item_id][$item->mr_order_bom_costing_booking_id][$item->clr_id]) ? $con_imp_pi_data_rev_item_bom_clr[$item->mr_cat_item_id][$item->mr_order_bom_costing_booking_id][$item->clr_id]->sum('qty') : 0;
                            }
                            $item->garment_qty = $detail->first()->garment_qty ?? null;
                            $item->consumption = $detail->first()->pi_unit_consumption ?? null;
                            $item->teeth_color =  null;
                            $item->puller_color =  null;
                            $item->teeth_color_reference =  null;
                            $item->puller_color_reference =  null;
                            $item->country_name =  $detail->first()->country_name ?? null;
                            $item->country_id =  $detail->first()->country_id ?? null;
                            $xy = clone $item;
                            $new_pi[] = $xy;
                        }
                    } elseif ($item->depends_on == '3' || $item->depends_on == '5') {
                        $details = $details_size->where('cm_pi_details_id', $item->cm_pi_details_id)->groupBy('clr_id', 'size_id');
                        foreach ($details as $detail) {
                            foreach ($detail as $dtl) {

                                $item->clr_id = $dtl->clr_id ?? null;
                                $item->clr_name = $dtl->clr_name ?? null;
                                $item->tape_id = null;
                                $item->tape_color = null;
                                $item->size_length = null;
                                $item->pc_nine = null;
                                $item->zipper_details_id = null;
                                $item->size_details_id = $dtl->id ?? null;;
                                $item->shade_name = null;
                                $item->shade_id = null;
                                $item->brand = null;
                                $item->brand_id = null;
                                $item->tex_name = null;
                                $item->tex_id = null;
                                $item->mr_product_size_name = $dtl->mr_product_size_name ?? null;
                                $item->mr_product_size_id = $dtl->size_id ?? null;
                                $item->pi_qty = $dtl->pi_qty ?? null;
                                $item->pre_imp_qty = $con_imp_pi_data->where('cm_pi_master_id', $detail->first()->cm_pi_master_id)->where('cm_pi_details_id', $detail->first()->cm_pi_details_id)->where('cm_pi_size_details_id', $detail->first()->id)->sum('qty') ?? null;
                                if ($con_imp_pi_data_rev_item_bom_clr->count() > 0) {
                                    $item->pre_imp_qty += isset($con_imp_pi_data_rev_item_bom_clr[$item->mr_cat_item_id][$item->mr_order_bom_costing_booking_id][$item->clr_id]) ? $con_imp_pi_data_rev_item_bom_clr[$item->mr_cat_item_id][$item->mr_order_bom_costing_booking_id][$item->clr_id]->sum('qty') : 0;
                                }
                                $item->pi_value = $dtl->pi_value ?? null;
                                $item->pi_unit_price = $dtl->pi_price ?? null;
                                $item->qty = null;
                                $item->garment_qty = $dtl->garment_qty ?? null;
                                $item->consumption = $dtl->pi_unit_consumption ?? null;
                                $item->teeth_color =  null;
                                $item->puller_color =  null;
                                $item->teeth_color_reference =  null;
                                $item->puller_color_reference =  null;
                                $item->country_name =  $detail->first()->country_name ?? null;
                                $item->country_id =  $detail->first()->country_id ?? null;
                                $xy = clone $item;
                                $new_pi[] = $xy;
                            }
                        }
                    }
                }
            }
        }
        $data['value'] = $new_pi;
        $data['type'] = 'success';
        return $data;
        // } catch (\Exception $e) {
        //     $data['value'] = [];
        //     $data['type'] = 'error';
        //     $data['message'] = $e->getMessage();
        //     return $data;
        // }
    }
    public function getCountryWisePortData(Request $request)
    {
        try {
            $portList = DB::table('mr_port')->where('cnt_id', $request->cnt_id)->select('port_name', 'id')->get();
            // $data['port_list'] = DB::table('mr_port')->where('cnt_id', $request->cnt_id)->select('port_name', 'id')->first();

            $data['value'] = $portList;
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['value'] = [];
            $data['type'] = 'error';
            return $data;
        }
    }

    public function sgLetter($id)
    {
        try {
            $data['import_master'] = DB::table('mbmcomm.import_master AS a')
                ->join('mbmcomm.btb_master AS b', 'a.btb_master_id', 'b.id')
                ->join('mbmcomm.setup_shipping_mode AS c', 'a.ship_mode_id', 'c.id')
                ->leftJoin('bank_branch AS d', 'b.bank_branch_id', 'd.id')
                ->leftJoin('bank AS e', 'd.bank_id', 'e.id')
                ->leftJoin('cm_file AS f', 'b.file_id', 'f.id')
                ->leftJoin('mr_supplier AS g', 'b.mr_supplier_id', 'g.sup_id')
                ->leftJoin('pms.suppliers as mcons', 'b.mr_supplier_id', '=', 'mcons.id')
                ->leftJoin('mbmcomm.setup_shipping_company_name AS h', 'a.ship_company_id', 'h.id')
                ->leftJoin('mbmcomm.setup_vessel_name AS i', 'a.vessel_id', 'i.id')
                ->select(
                    'a.*',
                    'b.lc_number',
                    'b.lc_date',
                    'b.mr_cat_id',
                    'c.shipping_mode_name',
                    'd.branch_name',
                    'd.address as bank_address',
                    'e.bank_name',
                    'f.file_no',
                    'f.hr_unit',
                    DB::raw("CASE WHEN b.btb_type = '7' THEN mcons.name ELSE g.sup_name END AS sup_name"),
                    'g.sup_code',
                    'g.sup_address',
                    'h.ship_company_name',
                    'i.vessel_name',
                )
                ->where('a.id', $id)
                ->first();
            $data['import_master']->pkg_value = number_format($data['import_master']->pkg_value, 2) ?? null;
            if (strtolower($data['import_master']->shipping_mode_name) == 'epz') {
                $cm_epz = DB::table('mbmcomm.cm_epz')->where('id', $data['import_master']->epz_id)->first();
                $data['import_master']->epz_name = $cm_epz->name ?? null;
                $data['import_master']->epz_address = $cm_epz->address ?? null;

                $data['import_master']->mother_vessel_name = DB::table('mbmcomm.setup_vessel_name')->where('id', $data['import_master']->vessel_id)->first()->vessel_name ?? null;
            }

            $mr_cat_ids = explode(',', $data['import_master']->mr_cat_id);
            $data['import_master']->fabrics_item = false;
            $data['import_master']->accessories_item = false;
            foreach ($mr_cat_ids as $key => $cat_id) {
                if ($cat_id == '1') {
                    $data['import_master']->fabrics_item = true;
                } else {
                    $data['import_master']->accessories_item = true;
                }
            }
            $data['uom'] = uom_by_id();
            $data['currency'] = Currency::get()->keyBy('id')->toArray();
            $data['unit'] = unit_by_id()[$data['import_master']->hr_unit] ?? null;
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['value'] = [];
            $data['type'] = 'error';
            return $data;
        }
    }

    public function ibLetter($id)
    {
        try {
            $data['import_master'] = DB::table('mbmcomm.import_master AS a')
                ->join('mbmcomm.btb_master AS b', 'a.btb_master_id', 'b.id')
                ->join('mbmcomm.setup_shipping_mode AS c', 'a.ship_mode_id', 'c.id')
                ->leftJoin('bank_branch AS d', 'b.bank_branch_id', 'd.id')
                ->leftJoin('bank AS e', 'd.bank_id', 'e.id')
                ->leftJoin('cm_file AS f', 'b.file_id', 'f.id')
                ->leftJoin('mr_supplier AS g', 'b.mr_supplier_id', 'g.sup_id')
                ->leftJoin('pms.suppliers as mcons', 'b.mr_supplier_id', '=', 'mcons.id')
                ->leftJoin('mbmcomm.setup_shipping_company_name AS h', 'a.ship_company_id', 'h.id')
                ->select(
                    'a.*',
                    'b.lc_number',
                    'b.lc_date',
                    'b.mr_cat_id',
                    'c.shipping_mode_name',
                    'd.branch_name',
                    'd.address as bank_address',
                    'e.bank_name',
                    'f.file_no',
                    'f.hr_unit',
                    DB::raw("CASE WHEN b.btb_type = '7' THEN mcons.name ELSE g.sup_name END AS sup_name"),
                    'g.sup_code',
                    'g.sup_address',
                    'h.ship_company_name'
                )
                ->where('a.id', $id)
                ->first();
            if (strtolower($data['import_master']->shipping_mode_name) == 'epz') {
                $cm_epz = DB::table('mbmcomm.cm_epz')->where('id', $data['import_master']->epz_id)->first();
                $data['import_master']->epz_name = $cm_epz->name ?? null;
                $data['import_master']->epz_address = $cm_epz->address ?? null;

                $data['import_master']->mother_vessel_name = DB::table('mbmcomm.setup_vessel_name')->where('id', $data['import_master']->vessel_id)->first()->vessel_name ?? null;
            }

            $mr_cat_ids = explode(',', $data['import_master']->mr_cat_id);
            $data['import_master']->fabrics_item = false;
            $data['import_master']->accessories_item = false;
            foreach ($mr_cat_ids as $key => $cat_id) {
                if ($cat_id == '1') {
                    $data['import_master']->fabrics_item = true;
                } else {
                    $data['import_master']->accessories_item = true;
                }
            }
            $data['uom'] = uom_by_id();
            $data['currency'] = Currency::get()->keyBy('id')->toArray();
            $data['unit'] = unit_by_id()[$data['import_master']->hr_unit] ?? null;
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['value'] = [];
            $data['type'] = 'error';
            return $data;
        }
    }
    public function sobgLetter($id)
    {
        try {
            $data['import_master'] = DB::table('mbmcomm.import_master AS a')
                ->join('mbmcomm.btb_master AS b', 'a.btb_master_id', 'b.id')
                ->join('mbmcomm.setup_shipping_mode AS c', 'a.ship_mode_id', 'c.id')
                ->leftJoin('bank_branch AS d', 'b.bank_branch_id', 'd.id')
                ->leftJoin('bank AS e', 'd.bank_id', 'e.id')
                ->leftJoin('cm_file AS f', 'b.file_id', 'f.id')
                ->leftJoin('mr_supplier AS g', 'b.mr_supplier_id', 'g.sup_id')
                ->leftJoin('pms.suppliers as mcons', 'b.mr_supplier_id', '=', 'mcons.id')
                ->leftJoin('mbmcomm.setup_shipping_company_name AS h', 'a.ship_company_id', 'h.id')
                ->leftjoin('mbmcomm.bill_of_entries AS boe', 'a.id', 'boe.import_master_id')
                ->select(
                    'a.*',
                    'b.lc_number',
                    'b.lc_date',
                    'b.mr_cat_id',
                    'c.shipping_mode_name',
                    'd.branch_name',
                    'd.address as bank_address',
                    'e.bank_name',
                    'f.file_no',
                    'f.hr_unit',
                    DB::raw("CASE WHEN b.btb_type = '7' THEN mcons.name ELSE g.sup_name END AS sup_name"),
                    'g.sup_code',
                    'g.sup_address',
                    'h.ship_company_name',
                    'boe.entry_no',
                    'boe.entry_date'
                )
                ->where('a.id', $id)
                ->first();
            if (strtolower($data['import_master']->shipping_mode_name) == 'epz') {
                $cm_epz = DB::table('mbmcomm.cm_epz')->where('id', $data['import_master']->epz_id)->first();
                $data['import_master']->epz_name = $cm_epz->name ?? null;
                $data['import_master']->epz_address = $cm_epz->address ?? null;

                $data['import_master']->mother_vessel_name = DB::table('mbmcomm.setup_vessel_name')->where('id', $data['import_master']->vessel_id)->first()->vessel_name ?? null;
            }

            $mr_cat_ids = explode(',', $data['import_master']->mr_cat_id);
            $data['import_master']->fabrics_item = false;
            $data['import_master']->accessories_item = false;
            foreach ($mr_cat_ids as $key => $cat_id) {
                if ($cat_id == '1') {
                    $data['import_master']->fabrics_item = true;
                } else {
                    $data['import_master']->accessories_item = true;
                }
            }
            $data['uom'] = uom_by_id();
            $data['currency'] = Currency::get()->keyBy('id')->toArray();
            $data['unit'] = unit_by_id()[$data['import_master']->hr_unit] ?? null;
            $data['container'] =  DB::table('mbmcomm.import_child_container')->where('import_id', $id)->get();
            $data['user'] = auth()->user();
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['value'] = [];
            $data['type'] = 'error';
            return $data;
        }
    }

    public function ifsgLetter($id)
    {
        try {
            $data['currency'] = Currency::get()->keyBy('id')->toArray();

            $data['import_master'] = DB::table('mbmcomm.import_master AS a')
                ->join('mbmcomm.btb_master AS b', 'a.btb_master_id', 'b.id')
                ->join('mbmcomm.setup_shipping_mode AS c', 'a.ship_mode_id', 'c.id')
                ->leftJoin('bank_branch AS d', 'b.bank_branch_id', 'd.id')
                ->leftJoin('bank AS e', 'd.bank_id', 'e.id')
                ->leftJoin('cm_file AS f', 'b.file_id', 'f.id')
                ->leftJoin('mr_supplier AS g', 'b.mr_supplier_id', 'g.sup_id')
                ->leftJoin('mbmcomm.setup_shipping_company_name AS h', 'a.ship_company_id', 'h.id')
                ->leftJoin('mr_port AS po', 'a.port_id', 'po.id')
                ->select(
                    'a.*',
                    'b.lc_number',
                    'b.lc_date',
                    'b.mr_cat_id',
                    'c.shipping_mode_name',
                    'd.branch_name',
                    'd.address as bank_address',
                    'e.bank_name',
                    'f.file_no',
                    'f.id as file_id',
                    'f.hr_unit',
                    'g.sup_name',
                    'g.sup_code',
                    'g.sup_address',
                    'h.ship_company_name',
                    'po.port_name',
                    'po.address as port_address'
                )
                ->where('a.id', $id)
                ->first();

            $pkg_currency = $data['currency'][$data['import_master']->pkg_currency_id ?? null];
            $data['import_master']->pkg_value_in_word = convert_number_to_words($data['import_master']->pkg_value ?? 0, isset($pkg_currency) ? $pkg_currency['currency_name'] : 'USD');

            if (strtolower($data['import_master']->shipping_mode_name) == 'epz') {
                $cm_epz = DB::table('mbmcomm.cm_epz')->where('id', $data['import_master']->epz_id)->first();
                $data['import_master']->epz_name = $cm_epz->name ?? null;
                $data['import_master']->epz_address = $cm_epz->address ?? null;

                $data['import_master']->mother_vessel_name = DB::table('mbmcomm.setup_vessel_name')->where('id', $data['import_master']->vessel_id)->first()->vessel_name ?? null;
            }

            $mr_cat_ids = explode(',', $data['import_master']->mr_cat_id);
            $data['import_master']->fabrics_item = false;
            $data['import_master']->accessories_item = false;
            foreach ($mr_cat_ids as $key => $cat_id) {
                if ($cat_id == '1') {
                    $data['import_master']->fabrics_item = true;
                } else {
                    $data['import_master']->accessories_item = true;
                }
            }
            $data['uom'] = uom_by_id();
            $data['sales_contract'] = DB::table('cm_sales_contract')->where('file_no_id', $data['import_master']->file_id)->get();
            $data['unit'] = unit_by_id()[$data['import_master']->hr_unit] ?? null;

            $data['type'] = 'success';

            return $data;
        } catch (\Exception $e) {
            $data['value'] = [];
            $data['type'] = 'error';
            return $data;
        }
    }
    public function icLetter($id)
    {
        try {
            $data['import_master'] = DB::table('mbmcomm.import_master AS a')
                ->join('mbmcomm.btb_master AS b', 'a.btb_master_id', 'b.id')
                ->join('mbmcomm.setup_shipping_mode AS c', 'a.ship_mode_id', 'c.id')
                ->leftJoin('bank_branch AS d', 'b.bank_branch_id', 'd.id')
                ->leftJoin('bank AS e', 'd.bank_id', 'e.id')
                ->leftJoin('cm_file AS f', 'b.file_id', 'f.id')
                ->leftJoin('mr_supplier AS g', 'b.mr_supplier_id', 'g.sup_id')
                ->leftJoin('pms.suppliers as mcons', 'b.mr_supplier_id', '=', 'mcons.id')
                ->leftJoin('mbmcomm.setup_shipping_company_name AS h', 'a.ship_company_id', 'h.id')
                ->select(
                    'a.*',
                    'b.lc_number',
                    'b.lc_date',
                    'b.mr_cat_id',
                    'b.lc_status',
                    'c.shipping_mode_name',
                    'd.branch_name',
                    'd.address as bank_address',
                    'e.bank_name',
                    'f.file_no',
                    'f.id as file_id',
                    'f.hr_unit',
                    DB::raw("CASE WHEN b.btb_type = '7' THEN mcons.name ELSE g.sup_name END AS sup_name"),
                    'g.sup_code',
                    'g.sup_address',
                    'h.ship_company_name'
                )
                ->where('a.id', $id)
                ->first();
            if (strtolower($data['import_master']->shipping_mode_name) == 'epz') {
                $cm_epz = DB::table('mbmcomm.cm_epz')->where('id', $data['import_master']->epz_id)->first();
                $data['import_master']->epz_name = $cm_epz->name ?? null;
                $data['import_master']->epz_address = $cm_epz->address ?? null;

                $data['import_master']->mother_vessel_name = DB::table('mbmcomm.setup_vessel_name')->where('id', $data['import_master']->vessel_id)->first()->vessel_name ?? null;
            }

            $mr_cat_ids = explode(',', $data['import_master']->mr_cat_id);
            $data['import_master']->fabrics_item = false;
            $data['import_master']->accessories_item = false;
            foreach ($mr_cat_ids as $key => $cat_id) {
                if ($cat_id == '1') {
                    $data['import_master']->fabrics_item = true;
                } else {
                    $data['import_master']->accessories_item = true;
                }
            }
            $data['uom'] = uom_by_id();
            $data['sales_contract'] = DB::table('cm_sales_contract')->where('file_no_id', $data['import_master']->file_id)->get();
            $data['currency'] = Currency::get()->keyBy('id')->toArray();
            $data['unit'] = unit_by_id()[$data['import_master']->hr_unit] ?? null;
            $data['type'] = 'success';

            return $data;
        } catch (\Exception $e) {
            $data['value'] = [];
            $data['type'] = 'error';
            return $data;
        }
    }

    public function fccLetter($id)
    {
        try {
            $data['import_master'] = DB::table('mbmcomm.import_master AS a')
                ->join('mbmcomm.btb_master AS b', 'a.btb_master_id', 'b.id')
                ->join('mbmcomm.setup_shipping_mode AS c', 'a.ship_mode_id', 'c.id')
                ->leftJoin('bank_branch AS d', 'b.bank_branch_id', 'd.id')
                ->leftJoin('bank AS e', 'd.bank_id', 'e.id')
                ->leftJoin('cm_file AS f', 'b.file_id', 'f.id')
                ->leftJoin('mr_supplier AS g', 'b.mr_supplier_id', 'g.sup_id')
                ->leftJoin('mbmcomm.setup_shipping_company_name AS h', 'a.ship_company_id', 'h.id')
                ->select(
                    'a.*',
                    'b.lc_number',
                    'b.lc_date',
                    'b.mr_cat_id',
                    'c.shipping_mode_name',
                    'd.branch_name',
                    'd.address as bank_address',
                    'e.bank_name',
                    'f.file_no',
                    'f.id as file_id',
                    'f.hr_unit',
                    'g.sup_name',
                    'g.sup_code',
                    'g.sup_address',
                    'h.ship_company_name'
                )
                ->where('a.id', $id)
                ->first();
            if (strtolower($data['import_master']->shipping_mode_name) == 'epz') {
                $cm_epz = DB::table('mbmcomm.cm_epz')->where('id', $data['import_master']->epz_id)->first();
                $data['import_master']->epz_name = $cm_epz->name ?? null;
                $data['import_master']->epz_address = $cm_epz->address ?? null;

                $data['import_master']->mother_vessel_name = DB::table('mbmcomm.setup_vessel_name')->where('id', $data['import_master']->vessel_id)->first()->vessel_name ?? null;
            }

            $mr_cat_ids = explode(',', $data['import_master']->mr_cat_id);
            $data['import_master']->fabrics_item = false;
            $data['import_master']->accessories_item = false;
            foreach ($mr_cat_ids as $key => $cat_id) {
                if ($cat_id == '1') {
                    $data['import_master']->fabrics_item = true;
                } else {
                    $data['import_master']->accessories_item = true;
                }
            }
            $data['btb_child'] = DB::table('mbmcomm.btb_child')->where('btb_master_id', $data['import_master']->btb_master_id)->where('amend_reason', 'New')->first();
            $data['uom'] = uom_by_id();
            $data['sales_contract'] = DB::table('cm_sales_contract')->where('file_no_id', $data['import_master']->file_id)->get();
            $data['currency'] = Currency::get()->keyBy('id')->toArray();
            $data['unit'] = unit_by_id()[$data['import_master']->hr_unit] ?? null;
            $data['type'] = 'success';

            return $data;
        } catch (\Exception $e) {
            $data['value'] = [];
            $data['type'] = 'error';
            return $data;
        }
    }

    public function cf_forwarding($id)
    {
        $data['type'] = 'error';
        try {
            $import_master = DB::table('mbmcomm.import_master AS a')
                ->join('mbmcomm.btb_master AS b', 'a.btb_master_id', 'b.id')
                ->join('mbmcomm.setup_shipping_mode AS c', 'a.ship_mode_id', 'c.id')
                ->leftJoin('bank_branch AS d', 'b.bank_branch_id', 'd.id')
                ->leftJoin('bank AS e', 'd.bank_id', 'e.id')
                ->leftJoin('cm_file AS f', 'b.file_id', 'f.id')
                ->leftJoin('mr_supplier AS g', 'b.mr_supplier_id', 'g.sup_id')
                ->leftJoin('pms.suppliers as mcons', 'b.mr_supplier_id', '=', 'mcons.id')
                ->leftJoin('currencies AS cr', 'a.pkg_currency_id', 'cr.id')
                ->leftJoin('mbmcomm.setup_shipping_company_name AS h', 'a.ship_company_id', 'h.id')
                ->select(
                    'a.*',
                    DB::raw('DATE_FORMAT(a.inv_date,"%d-%b-%y") as inv_date'),
                    DB::raw('DATE_FORMAT(a.transp_doc_date,"%d-%b-%y") as bl_date'),
                    'b.id as btb_master_id',
                    'b.lc_number',
                    DB::raw('DATE_FORMAT(b.lc_date,"%d-%b-%y") as lc_date'),
                    'b.mr_cat_id',
                    'c.shipping_mode_name',
                    'd.branch_name',
                    'd.address as bank_address',
                    'e.bank_name',
                    'f.file_no',
                    'f.hr_unit',
                    DB::raw("CASE WHEN b.btb_type = '7' THEN mcons.name ELSE g.sup_name END AS sup_name"),
                    'g.sup_code',
                    'g.sup_address',
                    'h.ship_company_name',
                    'cr.currency_symbol',
                    'b.file_id',DB::raw("CASE WHEN b.mr_cat_id = '2,3' OR b.mr_cat_id = '3,2' THEN 'ACC'
         WHEN b.mr_cat_id = '1' THEN 'FAB'
         WHEN b.mr_cat_id = '2' THEN 'ACC'
         WHEN b.mr_cat_id = '3' THEN 'ACC'
         WHEN b.mr_cat_id = '4' THEN 'MACHINE'
         WHEN b.mr_cat_id = '5' THEN 'CHEMICAL'
         WHEN b.mr_cat_id = '6' THEN 'STONE ATTACHMENT'
         ELSE 'FAB & ACC' END AS item")
                )
                ->where('a.id', $id)
                ->first();


            $import_child = DB::table('mbmcomm.import_child')->where('import_id', $id)->orderBy('id', 'asc')->get();


            $import_child_pi = DB::table('mbmcomm.import_child_pi as im_pi')
                ->leftJoin('cm_pi_details as pid', 'im_pi.cm_pi_details_id', '=', 'pid.id')
                ->leftJoin('cm_pi_master as pim', 'pid.pi_id', '=', 'pim.id')
                ->leftJoin('cm_sales_contract_order as o', 'o.mr_order_entry_order_id', '=', 'pid.order_id')
                ->leftJoin('cm_sales_contract as s', 'o.cm_sales_contract_id', '=', 's.id')
                ->select(
                    'im_pi.*',
                    'pid.pi_unit_price',
                    'pim.pi_no',
                    DB::raw('DATE_FORMAT(pim.pi_date,"%d-%b-%y") as pi_date'),
                    's.lc_contract_no',
                    DB::raw('DATE_FORMAT(s.contract_issue_date,"%d-%b-%y") as contract_issue_date'),
                    DB::raw('(im_pi.qty * pid.pi_unit_price) as value')
                )
                ->whereIn('im_pi.import_child_id', collect($import_child)->pluck('id')->all())
                ->orderBy('im_pi.import_child_id', 'asc')
                ->get();

            $pi_master_id = collect($import_child_pi)->pluck('cm_pi_master_id')->first();

            $btb_child = DB::table('mbmcomm.btb_child_pi as bpi')
                ->join('mbmcomm.btb_child as bc', 'bpi.btb_child_id', 'bc.id')
                ->join('mbmcomm.btb_child_insurance as bci','bc.id', 'bci.btb_child_id')
                ->where('bpi.cm_pi_master_id', $pi_master_id)
                ->select('bc.*','bci.mc_prefix_code')
                ->first();

            $import_master->marine_cover_no = $btb_child ? $btb_child->mc_prefix_code : "";
            $import_master->lca_no = $btb_child ? $btb_child->lca_no : "";
            $import_master->last_ship_date = $btb_child ? date('d-M-y', strtotime($btb_child->last_ship_date)) : "";
            $import_master->pkg_value = number_format($import_master->pkg_value, 2, '.', ',');
            $import_master->ud_no = "";
            $import_master->ud_date = "";
            if ($import_master->file_id) {
                $ud = DB::table('mbmcomm.ud_master')->where('file_id', $import_master->file_id)->first();
                $import_master->ud_no = $ud ? $ud->ud_no : "";
                $import_master->ud_date =  $ud ? date('d-M-y', strtotime($ud->ud_date)) : "";
            }

            $sales_contract = collect($import_child_pi)->pluck('lc_contract_no', 'contract_issue_date')->unique()->all();

            $subject_sales_contract = count($sales_contract) > 0 ? (count($sales_contract) > 2 ? rtrim(implode(', ', $sales_contract), ', ') : rtrim(implode(' & ', $sales_contract), ' & ')) : '';
            $import_pi = collect($import_child_pi)->groupBy('cm_pi_master_id')->map(function ($q) {
                $pi = (object)[];
                $pi->pi_no = $q->first()->pi_no;
                $pi->pi_date = $q->first()->pi_date;
                return $pi;
            })->values()->take(3)->all();
            $import_master->pi_list = $import_pi;
            $import_master->subject_sales_contract = $subject_sales_contract;
            $import_master->sales_contract_list = collect($sales_contract)->map(function ($s, $key) {
                $sc = (object) [];
                $sc->lc_no = $s;
                $sc->lc_date = $key;
                return $sc;
            })->values()->all();

            $data['cnf_agent'] = DB::table('mbmcomm.setup_cnf_agent_child as a')
                ->leftJoin('mbmcomm.setup_cnf_agent_master as b', 'a.agent_master_id', 'b.id')
                ->select('a.*', 'b.agent_name')
                ->where('a.id', $import_master->cnf_agent_child_id)
                ->first();

            $data['import_master'] = $import_master;
            $data['unit'] = unit_by_id()[$data['import_master']->hr_unit] ?? null;

            $data['type'] = 'success';
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }
    public function downloadFile($id, $type)
    {
        $import_master = DB::table('mbmcomm.import_master')->where('id', $id)->first();

        $fileName = $import_master->mushok_path;

        if ($type == "btma") {
            $fileName = $import_master->btma_path;
        }
        if (isset($fileName) && File::exists(public_path($fileName))) {
            return response()->download(public_path($fileName));
        }
        toastr()->error('File not Found');
        return back();
    }
    public function unlock($id)
    {
        try {
            DB::table('mbmcomm.import_master')
                ->where('id', $id)->update(['status' => 0]);
            $data['type'] = 'success';
            $data['message'] = 'unlock successfully!';
            return $data;
        } catch (\Exception $e) {
            $data['value'] = [];
            $data['type'] = 'error';
            $data['message'] = 'Try again!';
            return $data;
        }
    }

    public function sendMarinePolicyMail(Request $request)
    {
        $data['status'] = 'error';
        try {
            $data['from_date'] = $request->from_date;
            $data['to_date'] = $request->to_date;
            $data['ids'] = $request->ids;
            $data['currencies'] = DB::table('currencies')->pluck('currency_name','id')->toArray();
            $data['ports'] = DB::table('mr_port')->pluck('port_name','id')->toArray();
            $data['units'] = DB::table('hr_unit')->pluck('hr_unit_name','hr_unit_id')->toArray();
            $data['uoms'] = DB::table('uom')->pluck('measurement_name','id')->toArray();
            $data['epzs'] = DB::table('mbmcomm.cm_epz')->pluck('name','id')->toArray();
            $data['cnf_agents'] = DB::table('mbmcomm.setup_cnf_agent_child as c')->join('mbmcomm.setup_cnf_agent_master as m','c.agent_master_id','m.id')->pluck('m.agent_name','c.id')->toArray();

            $data['import_data'] = DB::table('mbmcomm.import_master as m')
            ->join('mbmcomm.btb_master as b','m.btb_master_id','b.id')
            ->join('cm_file as f', 'b.file_id', 'f.id')
            ->leftJoin('mbmcomm.setup_vessel_name as v','m.vessel_id','v.id')
            ->leftJoin('uom as uom','m.pkg_uom_id','uom.id')
            ->selectRaw("m.id,b.lc_number,b.lc_date,b.lc_currency,m.transp_doc_no1 as bl_no,m.transp_doc_date as bl_date,
            m.inv_no,m.inv_date,m.port_id,v.vessel_name,m.mother_voyage_vessel_no as voyage_no,m.epz_id,m.package,m.pkg_uom_id,
            m.pkg_value,m.cnf_agent_child_id,f.hr_unit,m.ship_mode_id")
            ->whereIn('m.id',$request->ids)
            ->orderBy('m.id','asc')
            ->get()->sortBy('hr_unit')->groupBy('hr_unit');

            $data['import_childs'] = DB::table('mbmcomm.import_child as ic')
            ->join('mbmcomm.btb_child_pi as bcp','ic.cm_pi_master_id','bcp.cm_pi_master_id')
            ->join('mbmcomm.btb_child as bc','bcp.btb_child_id','bc.id')
            ->join('mbmcomm.btb_child_insurance as bci','bc.id','bci.btb_child_id')
            ->whereIn('ic.import_id',$request->ids)
            ->selectRaw("ic.import_id,GROUP_CONCAT(DISTINCT CONCAT(bci.mc_prefix_code,'/',DATE_FORMAT(bci.marine_cover_date,'%m/%Y')) SEPARATOR ', ') as mc_code")
            ->groupBy('ic.import_id')
            ->orderBy('ic.id','asc')
            ->get()->keyBy('import_id');

            $updated = DB::table('mbmcomm.import_master')
            ->whereIn('id', $request->ids)
            ->update(['policy_mail_status' => 1]);

            MarinePolicyEmailJob::dispatch($data);

            if($updated)
            {
                $data['status'] = 'success';
                $data['message'] = 'Mail send successfully';
            }else{
                $data['message'] = "Failed";
            }

        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }
}
