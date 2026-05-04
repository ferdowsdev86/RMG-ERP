<?php
namespace App\Http\Controllers\Commercial\Export\ExportEntry;

use PDF;
use Excel;
use stdClass;
use Validator;
use ZipArchive;
use Carbon\Carbon;
use App\Traits\FileUpload;
use Illuminate\Http\Request;
use App\Models\Commercial\ELC;
use App\Models\Commercial\CmDad;
use App\Models\Merch\OrderEntry;
use App\Models\PmsModels\Product;
use App\Models\PmsModels\Category;
use Illuminate\Support\Facades\DB;
use App\Models\Merch\PurchaseOrder;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use App\Models\Inventory\MrOrderEntry;
use App\Models\Commercial\CmUploadFile;
use App\Models\Commercial\ExportMaster;
use Illuminate\Support\Facades\Storage;
use App\Services\Finance\FinanceService;
use App\Exports\Commercial\ExportEntryExcel;
use App\Models\Commercial\ExportChildPOInfo;
use App\Exports\Commercial\ExportInvoiceExport;
use App\Models\Commercial\ExportChildPOSizeGroup;
use App\Models\PmsModels\Accounts\ChartOfAccount;
use App\Http\Requests\Commercial\ExportEntryRequest;
use App\Http\Resources\Commercial\ExportEntryResources;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;

class ExportEntryController extends Controller
{
    use FileUpload;
    protected $financeService;
    public function __construct(FinanceService $financeService)
    {
        $this->financeService = $financeService;
        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 2000);
    }

    public function index()
    {
        $data['invoice_add'] = auth()->user()->canany(['Export Invoice Add']) ? true : false;
        $data['invoice_edit'] = auth()->user()->canany(['Export Invoice Edit']) ? true : false;
        $data['invoice_view'] = auth()->user()->canany(['Export Invoice View']) ? true : false;
        $data['banks'] = DB::table('bank')->select('id', 'bank_name')->get();
        $data['units'] = DB::table("hr_unit")->get();
        $data['buyer'] = DB::table("mr_buyer")->get();
        $data['file'] = DB::table("cm_file")->get();
        $data['po_gender_list'] = DB::table("gender")->select('id','name')->get();
        $data['incoterms'] = DB::table("mbmcomm.setup_inco_term")->select('id', 'name')->get();
        $ports = DB::table('mr_port')->select('id', 'port_name as name')->where('cnt_id', 18)->get();
        $epzs = DB::table('mbmcomm.cm_epz')->select('id', 'name')->get();
        $data['ship_mode'] = collect(DB::table("mbmcomm.setup_shipping_mode")->select('id', 'shipping_mode_name')->get())->map(function ($q) use ($ports, $epzs) {
            if ($q->id == 5) {
                $q->ports = $epzs;
            } else {
                $q->ports = $ports;
            }
            return $q;
        });
        $data['hs_codes'] = DB::table('mbmcomm.garment_hs_code')
            ->select('id', 'hs_code')
            ->orderBy('id', 'asc')
            ->get();
        $ports = collect(DB::table('mr_port')->select('id', 'port_name', 'cnt_id')->orderBy('cnt_id', 'asc')->get())->groupBy('cnt_id')->all();
        $country_dccodes = DB::table('country_dc_code')->select('id', 'dc_code', 'country_id')->orderBy('country_id', 'asc')->get();
        $country_dccodes = !$country_dccodes->isEmpty() ? collect($country_dccodes)->groupBy('country_id')->all() : collect([]);
        $warehouse_addresses = DB::table('mbmcomm.cm_warehouse_address')->select('id', DB::raw("STRIP_TAGS(warehouse_address) as warehouse_address"), 'country_id')->orderBy('country_id', 'asc')->get();
        $warehouse_addresses = !$warehouse_addresses->isEmpty() ? collect($warehouse_addresses)->groupBy('country_id')->all() : collect([]);
        $shipping_documents = DB::table('mbmcomm.cm_shipping_documents')->select('id', DB::raw("STRIP_TAGS(documents_address) as documents_address"), 'country_id')->orderBy('country_id', 'asc')->get();
        $shipping_documents = !$shipping_documents->isEmpty() ? collect($shipping_documents)->groupBy('country_id')->all() : collect([]);
        $delivery_address = DB::table('mbmcomm.cm_export_delivery_address')
        ->select('id', 'country_id', 'port_id', DB::raw("STRIP_TAGS(delivery_address) as delivery_address"))
        ->orderBy('country_id', 'asc')
        ->orderBy('port_id', 'asc')->get();

        $delivery_address = !$delivery_address->isEmpty() ? collect($delivery_address)->groupBy('port_id')->all() : collect([]);
        $data['countries'] = collect(DB::table('mr_country')
            ->select('cnt_id', 'cnt_name')
            ->orderBy('cnt_id', 'asc')
            ->get())->map(function ($q) use ($ports, $country_dccodes, $warehouse_addresses, $shipping_documents, $delivery_address) {
            $q->ports = isset($ports[$q->cnt_id]) ? collect($ports[$q->cnt_id])->map(function ($p) use ($delivery_address) {
                $p->delivery_addresses = isset($delivery_address[$p->id]) ? collect($delivery_address[$p->id])->all() : [];
                return $p;
            })->all() : [];
            $q->country_dccodes = isset($country_dccodes[$q->cnt_id]) ? collect($country_dccodes[$q->cnt_id])->all() : [];
            $q->warehouse_addresses = isset($warehouse_addresses[$q->cnt_id]) ? collect($warehouse_addresses[$q->cnt_id])->all() : [];
            $q->shipping_documents = isset($shipping_documents[$q->cnt_id]) ? collect($shipping_documents[$q->cnt_id])->all() : [];
            return $q;
        });
        return view('commercial.export.export_data.index', compact('data'));
    }

    public function sales_contract_balance_check(int $id,int $type)
    {
        $data['sc_export_value'] = ExportMaster::where('cm_sales_contract_id',$id)->where([['lc_type','<>',2],['is_hub','<>',1]])->sum('total_invoice_value') ?? 0;
        $current_date = date('Y-m-d');
        $data['warning_msg'] = '';
        if($type != 2)
        {
            $sales_contract = DB::table('cm_sales_contract as s')
            ->select("s.lc_contract_no as sc_no","s.mr_buyer_b_id","s.close_date","s.lsd",
            DB::raw("(SELECT IFNULL(sa.contract_value,0) FROM cm_sales_contract_amend as sa WHERE
             sa.cm_sales_contract_id = s.id AND sa.lock_status = 1 ORDER BY sa.id DESC LIMIT 1) as sc_value"))
            ->where('s.id',$id)
            ->first();

            $sc_value = $sales_contract ? $sales_contract->sc_value : 0;
            $data['sc_value'] = $sales_contract->mr_buyer_b_id == 44 ? ($sc_value -  $sc_value*0.06) + ($sc_value*0.05) : ($sc_value + ($sc_value*0.05));
            $endDate = $sales_contract->lsd ? Carbon::parse($sales_contract->lsd) : null;
            $startDate = Carbon::parse($current_date);
            if($sales_contract->lsd)
            {
                $daysDifference = $startDate->diffInDays($endDate);
            }else{
                $daysDifference = 0;
            }

            if($sales_contract->close_date)
            {
                if($sales_contract->close_date <= $current_date)
                {
                    $data['warning_msg'] = 'This sales contract already expired!';
                }elseif ($sales_contract->lsd <= $current_date)
                {
                    $data['warning_msg'] = 'The last shipment date '.date('d-M-Y',strtotime($sales_contract->lsd)).' for this sales contract has expired';
                }elseif($daysDifference <= 15)
                {
                    $data['warning_msg'] = 'The last shipment date of this sales contract is '.date('d-M-Y',strtotime($sales_contract->lsd)).'. Remaining only '.$daysDifference.' days';
                }
            }
        }else{
            $elc = ELC::find($id);
            $elc_value = $elc ? $elc->total_value : 0;
            $data['sc_value'] = $elc->buyer_id == 44 ? ($elc_value -  $elc_value*0.06) + ($elc_value*0.05) : ($elc_value + ($elc_value*0.05));
            $endDate = $elc->expiry_date ? Carbon::parse($elc->expiry_date) : null;
            $startDate = Carbon::parse($current_date);
            if($elc->lsd)
            {
                $daysDifference = $startDate->diffInDays($endDate);
            }else{
                $daysDifference = 0;
            }
            if($elc->expiry_date)
            {
                if($elc->expiry_date <= $current_date)
                {
                    $data['warning_msg'] = 'This elc already expired!';
                }elseif ($elc->lsd <= $current_date)
                {
                    $data['warning_msg'] = 'This elc last shipment '.date('d-M-Y',strtotime($elc->lsd)).' date already expired!';
                }elseif($daysDifference <= 15)
                {
                    $data['warning_msg'] = 'This elc last shipment date is '.date('d-M-Y',strtotime($elc->expiry_date)).'. Remaining only '.$daysDifference.' days';
                }
            }

        }
        return response()->json($data);
    }

    public function dataTable(Request $request)
    {
        $query = DB::table('mbmcomm.export_master as e')
        ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id', '=', 's.id')
        ->leftJoin('mbmcomm.elc as elc', 'e.elc_id', '=', 'elc.id')

        // ->leftJoin('mr_sample_courier as msc', 'msc.invoice_number', 'e.invoice_no')
        // ->leftJoin('bank as msc_b', 'msc.buyer_bank_id', 'msc_b.id')
        // ->leftJoin('bank as msc_lb', 'msc.payment_receive_bank_id', 'msc_lb.id')

        ->leftJoin('cm_file as f', 'e.file_id', '=', 'f.id')
        ->leftJoin('mr_buyer as byr', 'e.buyer_id', '=', 'byr.b_id')
        ->leftJoin('bank as b', 's.lc_open_bank_id', '=', 'b.id')
        ->leftJoin('bank as bb', 's.btb_bank_id', '=', 'bb.id')
        ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
        ->leftJoin('bank as buyerb', 'elc.buyer_bank_id', '=', 'buyerb.id')
        ->leftJoin('mr_country as c', 'e.country_id', '=', 'c.cnt_id')
        ->select('e.*',
        DB::raw("REPLACE(FORMAT(IFNULL(e.total_invoice_value,0),2),',','') as total_invoice_value"),
        DB::raw("REPLACE(FORMAT(IFNULL(e.total_actual_invoice_value,0),2),',','') as total_actual_invoice_value"),
        DB::raw("DATE_FORMAT(e.invoice_date,'%d-%b-%y') as invdate"),
        DB::raw("DATE_FORMAT(e.exp_date,'%d-%b-%y') as expdate"),
        DB::raw("DATE_FORMAT(e.elc_date,'%d-%b-%y') as elcdate"),
        'f.file_no', 'f.id as file_id', DB::raw("COALESCE(b.id,leanb.id) as bank_id"),
        DB::raw("COALESCE(b.bank_name,leanb.bank_name) as bank_name"),

        //DB::raw("COALESCE(msc_b.bank_name,msc_lb.bank_name) as msc_bank_name"),

        DB::raw("COALESCE(bb.bank_name,buyerb.bank_name) as buyer_bank_name"),
        DB::raw("COALESCE(b.short_code,leanb.short_code) as lean_bank"),
        DB::raw("COALESCE(bb.short_code,buyerb.short_code) as buyer_bank"),
        'byr.b_id','byr.b_name','c.cnt_name','byr.b_shortname as buyer','c.cnt_name as country',
        'e.total_invoice_qty',
        DB::raw("(CASE WHEN (e.invoice_date IS NOT NULL AND e.ex_factory_date IS NULL) THEN 'DM' WHEN (e.ex_factory_date IS NOT NULL AND e.vessel_sail IS NULL) THEN 'XF'
        WHEN (e.vessel_sail IS NOT NULL AND e.payment_inv_sd_date IS NULL) THEN 'XBD' WHEN (e.payment_inv_sd_date IS NOT NULL AND e.dad_status = 2) THEN 'SFP' ELSE NULL END)
         as invoice_stage"),'e.status')
        ->when($request->filled('search'), function ($q) use ($request) {
            $q->where(function ($o) use ($request) {
                $o->where('e.invoice_no', 'like', "%{$request->search}%")
                ->orWhere('e.exp_no', 'like', "%{$request->search}%")
                ->orWhere('e.elc_no', 'like', "%{$request->search}%")
                ->orWhere('f.file_no', 'like', "%{$request->search}%")
                ->orWhere('byr.b_name', 'like', "%{$request->search}%")
                ->orWhere('byr.b_shortname', 'like', "%{$request->search}%")
                ->orWhere('c.cnt_name', 'like', "%{$request->search}%")
                ->orWhereRaw("COALESCE(b.short_code,leanb.short_code) LIKE ?","%$request->search%")
                ->orWhereRaw("COALESCE(bb.short_code,buyerb.short_code) LIKE ?","%$request->search%");
            });
        })
        ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
            $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
        })
        ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
            $q->orderByDesc('e.id');
        });

        if ($request->per_page == 'All' && $query->count() > 0) {
            $per_page = $query->count();
        } else if ($request->per_page == 'All' && $query->count() == 0) {
            $per_page = 1;
        } else {
            $per_page = $request->per_page;
        }

        $query = $query->paginate($per_page);

        return new QueryBuilderBaseDataTableCollection($query);
    }

    protected function invoice_no($data)
    {
        if(isset($data->is_hub) && $data->is_hub == true && !isset($data->hub_new_invoice))
        {
            $invoice_data = DB::table('mbmcomm.export_master')
                ->where('invoice_no','like', "%".date('y')."HUB%")
                ->orderByDesc('id')
                ->first();

            $invoice_no = date('y')."HUB0001";
            if($invoice_data)
            {
                $invData = explode('HUB',$invoice_data->invoice_no);
                $invoice_no = date('y')."HUB".sprintf("%04d",(int)$invData[1]+1);
            }
            if(DB::table('mbmcomm.export_master')
                ->where('invoice_no','like', "%{$invoice_no}%")
                ->exists())
            {
                return $this->invoice_no($data);
            }else{
                return $invoice_no;
            }

        }else{
            if(isset($data->hub_new_invoice))
            {
                $file = DB::table('cm_file as f')->join('hr_unit as u','f.hr_unit','u.hr_unit_id')->select('f.id','f.file_no','u.hr_unit_short_name as unit')
                ->where('f.id',$data->file_id)->first();
                $invoice = DB::table('mbmcomm.export_master')->where('invoice_no','like',"%{$file->unit}%")->orderByDesc('id')->first();
                $invoice_No = $file->unit.'-'.substr($data->file_no,2,4).'-'.substr(date('Y'),2,3).'0001';
                if($invoice)
                {
                    $year = substr(explode('-',$invoice->invoice_no)[2],0,2);

                    if((int) $year == (int) substr(date('Y'),2,3))
                    {
                        $invoice_No = $file->unit.'-'.substr($data->file_no,2,4).'-'.(explode('-',$invoice->invoice_no)[2]+1);
                    }
                }
                $invoice = explode('-',$invoice_No);
                $invoice_no = $invoice_No;
            }else{
                $invoice = explode('-',$data->invoice_no);
                $invoice_no = $data->invoice_no;
            }
            if($data->lc_type == 3 || $data->lc_type == 4)
            {
                $file = $invoice[1];
                $country = DB::table('mr_country')->where('cnt_id',$data->country_id)->selectRaw('UPPER(SUBSTR(cnt_name,1,3)) as country')->first()->country;
                $invoice_data = DB::table('mbmcomm.export_master')
                ->where([['file_id',$data->file_id],['lc_type',$data->lc_type]])
                ->orderByDesc('id')
                ->first();
                $invoice_no = "$file-$country-".($data->lc_type == 3 ? 'SMS' : 'PSMS')."-01";
                if($invoice_data)
                {
                    $invData = explode('-',$invoice_data->invoice_no);
                    $invoice_no = "$file-$country-".($data->lc_type == 3 ? 'SMS' : 'PSMS').'-'.sprintf("%02d",(int)$invData[3]+1);
                }
                $invoiceNo = explode('-',$invoice_no);
                if(DB::table('mbmcomm.export_master as e')
                ->leftJoin('cm_file as f','e.file_id','f.id')
                ->leftJoin('hr_unit as c', 'f.hr_unit', '=', 'c.hr_unit_id')
                ->where('f.file_no',$file)
                ->where('e.invoice_no','like', "%{$invoiceNo[3]}%")->exists())
                {
                    return $this->invoice_no($data);
                }else{
                    return $invoice_no;
                }
            }else{

                $invoice_data = DB::table('mbmcomm.export_master as e')
                ->leftJoin('cm_file as f','e.file_id','f.id')
                ->leftJoin('hr_unit as c', 'f.hr_unit', '=', 'c.hr_unit_id')
                ->where('c.hr_unit_short_name',$invoice[0])
                ->where('e.invoice_no','like', "%{$invoice[2]}%")
                ->orderByDesc('e.id')
                ->first();


                if($invoice_data)
                {
                    $invData = explode('-',$invoice_data->invoice_no);
                    if($invoice[0] == $invData[0] && $invoice[2] == $invData[2])
                    {
                        $invoice_no = $invoice[0].'-'.$invoice[1].'-'.($invoice[2]+1);
                    }
                }
                $invoiceNo = explode('-',$invoice_no);

                if(DB::table('mbmcomm.export_master as e')
                ->leftJoin('cm_file as f','e.file_id','f.id')
                ->leftJoin('hr_unit as c', 'f.hr_unit', '=', 'c.hr_unit_id')
                ->where('c.hr_unit_short_name',$invoiceNo[0])
                ->where('e.invoice_no','like', "%{$invoiceNo[2]}%")->exists())
                {
                    $data->invoice_no = $invoice_no;
                    return $this->invoice_no($data);
                }else{
                    return $invoice_no;
                }
            }

        }
    }

    public function store(ExportEntryRequest $request)
    {
        $data['type'] = 'error';
        // dd($request->all());
        DB::beginTransaction();
        try {
            if(DB::table('mbmcomm.export_master')
                ->where('code',$request->code)
                ->exists())
            {
                $data['message'] = "Double clicked not allowed";
                return response()->json($data);
            }
            $invoice_no = $this->invoice_no($request);
            $lsa_status = $actual_invoice_value = $total_actual_invoice_value =  0;
            $ref_buyer_id = $ref_unit_id = null;
            if(count($request->po_list) > 0)
            {
                if(collect($request->po_list)->where('lsa_status','LSA')->count() > 0 && $request->lc_type != 2)
                {
                    $lsa_status = 1;
                    $sc = DB::table('cm_sales_contract')->where('id',$request->elc_id)->first();
                    $ref_buyer_id = $sc->ref_buyer_id;
                    $ref_unit_id = $sc->ref_unit_id;
                    $actual_invoice_value = $request->actual_invoice_value;
                    $total_actual_invoice_value = $request->total_actual_invoice_value;
                }
            }
            $type = null;
            if($request->buyer_id == 68 && !in_array($request->country_id,[283,30,99,167,223])) //68=Levis and BRASIL,Brazil,India,Pakistan,Turkey
            {
                $type=1;
            }elseif (in_array($request->buyer_id,[51,157,159])) {//OVS,ITX,UCB
               $type=1;
            }
            $collection = collect($request->all())->only([
                 "invoice_date", "exp_no", "exp_date", "ship_mode_id", "port_of_loading", "inco_term_id", "country_id",
                "fabric_description", "garment_description", "mr_port_id", "total_po_qty", "pli_discount", "spl_discount", "total_discount_amount","discount_remarks",
                "total_export_qty", "total_invoice_qty", "total_invoice_value", "item", "notify_party_id", "delivery_address_id", "country_dccode_id",
                "warehouse_address_id","size_group_status","cm_shipping_documents_id","invoice_value","inspection_charge","elc_no","elc_date",
                "pli_discount_amount","spl_discount_amount","io_no","file_id","lc_type","buyer_id","buyer_address_id","master_lc","master_lc_dt","transport_charge","transport_value",
                "total_prc_amount","prc_remarks","buyer_apparel_address_id","code"
            ])->merge([
                'invoice_no' => $invoice_no,
                'cm_sales_contract_id' => $request->lc_type != 2 ? $request->elc_id : '',
                'elc_id' => $request->lc_type == 2 ? $request->elc_id : '',
                'notify_party_contact_id' => rtrim(implode(',', $request->notify_party_contact_id), ','),
                'created_by' => auth()->user()->id,
                'created_at' => date('Y-m-d H:i:s'),
                'is_hub' => isset($request->is_hub) && !isset($request->hub_new_invoice) ? ($request->is_hub == true ? 1 : 0) : 0,
                'generated_from_hub' => isset($request->hub_new_invoice) ? 1 : 0,
                'lsa_status' => $lsa_status,
                'ref_buyer_id' => $ref_buyer_id,
                'ref_unit_id' => $ref_unit_id,
                'actual_invoice_value' => $actual_invoice_value,
                'total_actual_invoice_value' => $total_actual_invoice_value,
                'type' => $type

            ])->all();

            $export = ExportMaster::create($collection);
            if ($export) {
                if (count($request->po_list) > 0) {
                    foreach ($request->po_list as $po) {
                        if(isset($request->hub_new_invoice))
                        {
                            $po_collection = collect($po)->except([
                                "po_id", "po_no", "order_id", "order_no", "n_n_weight", "upx", "upx_uom", "order_uom",
                                "invoice_qty", "gs_upx", "unit_id", "index", "clr_id", "id", "fob_date", "isd", "item","hs_code_id", "cnt_name",
                                "size_list","size_group","stl_no","clr_name","packing_data","packing_size","packing_length","lock_status","index",
                                "price_status","qty_changed","old_price","rand_code","actual_qty","packing_data","actual_upx","selling_fob","value",
                                "prev_transfer_qty","id","transfer_qty","prev_transfer_ctn_qty","transfer_ctn_qty","carton_qty"
                            ])->merge([
                                "export_master_id" => $export->id,
                                'mr_purchase_order_id' => $po['po_id'],
                                'mr_order_entry_order_id' => $po['order_id'],
                                'net_net_weight' => $po['n_n_weight'],
                                'unit_price' => $po['upx'],
                                'actual_unit_price' => $po['actual_upx'],
                                'inv_qty' => $po['transfer_qty'],
                                'carton_qty' => $po['transfer_ctn_qty'],
                                'value' => number_format($po['transfer_qty'] * $po['upx'],2,'.',''),
                                'gs_unit_price' => $po['gs_upx'],
                                'production_unit_id' => $po['unit_id'],
                                'packing_data' => isset($po['packing_data']) ? json_encode($po['packing_data']) : json_encode([]),
                                'hs_code_id' => count($po['hs_code_id']) > 0 ? rtrim(implode(',', $po['hs_code_id']), ',') : '',
                                'created_by' => auth()->user()->id,
                                'created_at' => date('Y-m-d H:i:s'),
                                'hub_export_master_id' => $po['export_master_id']
                            ])->all();

                            $export_child_po = ExportChildPOInfo::create($po_collection);
                            $expPo = ExportChildPOInfo::find($po['id']);
                            $expPo->transfer_qty += $po['transfer_qty'] ?? 0;
                            $expPo->transfer_ctn_qty += $po['transfer_ctn_qty'] ?? 0;
                            $expPo->update();
                            if(!$export_child_po)
                            {
                                DB::rollBack();
                                $data['message'] = 'Failed to add po in new invoice';
                                return response()->json($data);
                            }
                        }else{
                            $po_collection = collect($po)->except([
                                "po_id", "po_no", "order_id", "order_no", "n_n_weight", "upx", "upx_uom", "order_uom",
                                "invoice_qty", "gs_upx", "unit_id", "index", "clr_id", "id", "fob_date", "isd", "item","hs_code_id", "cnt_name",
                                "size_list","size_group","stl_no","clr_name","packing_data","packing_size","packing_length","lock_status","index",
                                "price_status","qty_changed","old_price","rand_code","actual_qty","packing_data","actual_upx","selling_fob","prev_transfer_qty","transfer_qty"
                            ])->merge([
                                "export_master_id" => $export->id,
                                'mr_purchase_order_id' => $po['po_id'],
                                'mr_order_entry_order_id' => $po['order_id'],
                                'net_net_weight' => $po['n_n_weight'],
                                'unit_price' => $po['upx'],
                                'actual_unit_price' => $po['actual_upx'],
                                'inv_qty' => $po['invoice_qty'],
                                'gs_unit_price' => $po['gs_upx'],
                                'production_unit_id' => $po['unit_id'],
                                'packing_data' => isset($po['packing_data']) ? json_encode($po['packing_data']) : json_encode([]),
                                'hs_code_id' => count($po['hs_code_id']) > 0 ? rtrim(implode(',', $po['hs_code_id']), ',') : '',
                                'created_by' => auth()->user()->id,
                                'created_at' => date('Y-m-d H:i:s')

                            ])->all();

                            $export_child_po = ExportChildPOInfo::where('mr_purchase_order_id', $po['po_id'])->where('export_master_id', 0)->orderByDesc('id')->first();
                            if($export_child_po)
                            {
                                $export_child_po->update($po_collection);
                            }else{
                                $export_child_po = ExportChildPOInfo::create($po_collection);
                            }

                            $purchase_order = PurchaseOrder::findOrFail($po['po_id']);

                            if ($purchase_order) {
                                $export_qty = $purchase_order->export_qty > 0 ? ($purchase_order->export_qty ?? 0) + ($po['invoice_qty'] ?? 0) : $po['invoice_qty'];
                                if ($export_qty >= ($purchase_order->po_qty + ($purchase_order->po_qty * (5/100)))) {
                                    $export_status = 1;
                                } elseif ($export_qty > 0 && $export_qty < ($purchase_order->po_qty + ($purchase_order->po_qty * (5/100)))) {
                                    $export_status = 2;
                                } else {
                                    $export_status = 3;
                                }
                                $purchase_order->update([
                                    'updated_by' => auth()->user()->id,
                                    'updated_at' => date('Y-m-d H:i:s'),
                                    'export_qty' => $export_qty,
                                    'export_status' => $request->buyer_id == 51 ? 1 : $export_status,
                                ]);
                            }

                            //For OVS Only
                            if(isset($po['packing_data']) && count($po['packing_data']) > 0)
                            {
                                foreach ($po['packing_data'] as $gsize) {
                                    if($gsize['gender'] && count($gsize['pr_po_packing']) > 0)
                                    {
                                        DB::table('mbm_production.pr_po_packing')
                                        ->whereIn('id',$gsize['pr_po_packing'])
                                        ->update([
                                            'gender'=>$gsize['gender'],
                                            'carton' => $gsize['carton'],
                                            'invoice_cbm' => $gsize['cbm'],
                                            'invoice_gross_weight' => $gsize['gross_weight'],
                                            'invoice_net_weight' => $gsize['net_weight']
                                        ]);
                                    }
                                }
                            }
                            if(isset($po['packing_size']) && count($po['packing_size']) > 0)
                            {
                                foreach ($po['packing_size'] as $gsize) {
                                    if($gsize['size_id'] && $gsize['packing_qty'] >= 0)
                                    {
                                        DB::table('mbm_production.pr_po_packing')
                                        ->where('id',$gsize['size_id'])
                                        ->update([
                                            'packing_qty'=>$gsize['packing_qty']
                                        ]);
                                    }
                                }
                            }
                            //For H&M Only
                            if($export->size_group_status == 1 && $export_child_po)
                            {
                                if(count($po['size_group']) > 0)
                                {
                                    foreach ($po['size_group'] as $size_group) {

                                        if(count($size_group['size']) > 0)
                                        {
                                            foreach ($size_group['size'] as $size) {
                                                if(!ExportChildPOSizeGroup::where([
                                                    'export_master_id' => $export->id,
                                                    'po_id'=> $po['po_id'],
                                                    'export_child_po_id'=>$export_child_po->id,
                                                    'mr_product_size_id' => $size
                                                ])->exists())
                                                {
                                                    ExportChildPOSizeGroup::create([
                                                        'export_master_id' => $export->id,
                                                        'po_id'=> $po['po_id'],
                                                        'export_child_po_id'=>$export_child_po->id,
                                                        'mr_product_size_id' => $size,
                                                        'group_name' => $size_group['group_name'],
                                                        'created_by' => auth()->user()->id,
                                                    ]);
                                                }
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    }
                }

                $data['invoice_no'] = $invoice_no;
                $data['invoice_id'] = $export->id;
                $export_child = ExportChildPOInfo::where('export_master_id',$export->id)->get();
                if(isset($request->hub_new_invoice))
                {
                    $export->invoice_value = $export_child->sum('value');
                    $export->total_invoice_value = $export->invoice_value;
                    $export->total_discount_amount = 0;
                    if($export->buyer_id == 51)
                    {
                        $export->total_discount_amount = number_format($export->invoice_value * ($export->inspection_charge/100),2,'.','');
                        $export->total_invoice_value = $export->invoice_value - $export->total_discount_amount;
                    }else{
                        $export->pli_discount_amount = number_format($export->invoice_value * ($export->pli_discount??0)/100,2,'.','');
                        $export->spl_discount_amount = number_format($export->invoice_value * ($export->spl_discount??0)/100,2,'.','');
                        $export->total_discount_amount = $export->pli_discount_amount +  $export->spl_discount_amount;
                        if($export->buyer_id == 171)
                        {
                            $export->discount_remarks = "Less 5.0% Bonus";
                            $export->total_discount_amount = number_format($export->invoice_value * 0.05,2,'.','');
                            $export->prc_remarks = "1.1% PRC";
                            $export->total_prc_amount = number_format($export->invoice_value * 0.011,2,'.','');
                        }
                    }
                    $export->transport_value = number_format($export->transport_charge * $export_child->sum('inv_qty'),2,'.','');
                    $export->total_invoice_value = (($export->invoice_value??0) - (($export->total_discount_amount ?? 0) + ($export->total_prc_amount ?? 0)) + ($export->transport_value ?? 0));
                    $export->total_po_qty = $export_child->sum('po_qty');
                    $export->total_invoice_qty = $export_child->sum('inv_qty');
                    $export->save();
                }
                $po_log_activity = [];
                $po_log_activity[]['create'] = [
                    'data' => $export_child->toArray(),
                    'user' => auth()->user()->id,
                    'date' => date('Y-m-d H:i:s')
                ];
                $export->po_log_activity = json_encode($po_log_activity);
                $export->update();
                $data['type'] = 'success';
                $data['message'] = 'Data has been saved successfully';
                DB::commit();
            } else {
                $data['message'] = 'Failed to save data!';
                DB::rollback();
            }

        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function edit(int $id)
    {
        $data = new stdClass;
        $export_invoice = DB::table('mbmcomm.export_master as e')
            ->join('cm_file as f', 'e.file_id', '=', 'f.id')
            ->leftJoin('mr_buyer_notify_parties as n', 'e.notify_party_id', '=', 'n.id')
            ->select('e.*', 'f.file_no', 'f.id as file_id', 'n.name as notify_party_name', 'n.address as notify_party_address')
            ->where('e.id', $id)
            ->first();
        if($export_invoice->lc_type == 2){
            $elc = DB::table('mbmcomm.elc as s')
            ->select('lb.id as bank_id', 'lb.bank_name', 'bb.bank_name as buyer_bank_name','byr.b_id', 'byr.b_name')
            ->join('mr_buyer as byr', 's.buyer_id', 'byr.b_id')
            ->leftJoin('bank as lb', 's.lean_bank_id', 'lb.id')
            ->leftJoin('bank as bb', 's.buyer_bank_id', 'bb.id')
            ->where('s.id',$export_invoice->elc_id)
            ->first();
            $export_invoice->bank_id = $elc->bank_id;
            $export_invoice->bank_name = $elc->bank_name;
            $export_invoice->buyer_bank_name = $elc->buyer_bank_name;
            $export_invoice->b_id = $elc->b_id;
            $export_invoice->b_name = $elc->b_name;

        }else{
            $sales_contract = DB::table('cm_sales_contract as s')
            ->select('b.id as bank_id', 'b.bank_name', 'bb.bank_name as buyer_bank_name','byr.b_id', 'byr.b_name')
            ->join('mr_buyer as byr', 's.mr_buyer_b_id', 'byr.b_id')
            ->leftJoin('bank as b', 's.lc_open_bank_id', 'b.id')
            ->leftJoin('bank as bb', 's.btb_bank_id', 'bb.id')
            ->where('s.id',$export_invoice->cm_sales_contract_id)
            ->first();

            $export_invoice->bank_id = $sales_contract->bank_id;
            $export_invoice->bank_name = $sales_contract->bank_name;
            $export_invoice->buyer_bank_name = $sales_contract->buyer_bank_name;
            $export_invoice->b_id = $sales_contract->b_id;
            $export_invoice->b_name = $sales_contract->b_name;
        }

        $data->notify_party_contacts = $export_invoice->notify_party_contact_id ? explode(',', $export_invoice->notify_party_contact_id) : [];
        $export_po_list = DB::table('mbmcomm.export_child_po_info as epo')
            ->selectRaw("epo.id,epo.export_master_id, epo.mr_purchase_order_id as po_id, 
            CASE WHEN o.mr_buyer_b_id IN (68,197) THEN CONCAT(po.po_no,IFNULL(CONCAT(' (', po.others, ')'), '')) ELSE po.po_no END as po_no,
             epo.mr_order_entry_order_id as order_id, o.order_code as order_no,
            epo.dept_no_isd as isd, epo.cbm, epo.qty_dzn, epo.gross_weight, epo.net_weight, epo.net_net_weight as n_n_weight,
            epo.ffc_code, po.po_ex_fty as fob_date, epo.unit_price as upx, po.po_qty as actual_qty,epo.po_qty,epo.total_export_qty ,epo.inv_qty as invoice_qty,
            epo.carton_qty, epo.value, epo.gs_unit_price as gs_upx, epo.gs_value, epo.type, epo.clr_code, epo.size, epo.hs_code_id, epo.fabric_code,epo.lot_no,
            epo.mon, epo.cat_no, epo.ware_id, epo.production_unit_id as unit_id,epo.old_inv_qty,epo.lock_status,
            epo.discount_amount,c.cnt_name,st.stl_no,CASE WHEN o.mr_buyer_b_id = 184 THEN CONCAT(st.stl_no,' | ',m.clr_name) ELSE m.clr_name END as clr_name,po.selling_fob,epo.fabric_description,epo.garment_description,epo.delivery_id,
            epo.material_group,epo.inr,epo.sl_no,epo.tc_status,epo.custom_price,epo.pk_status,o.lsa_status,
            epo.actual_unit_price as actual_upx,epo.transfer_qty,epo.transfer_ctn_qty,epo.actual_value")
            ->join('mr_purchase_order as po', 'epo.mr_purchase_order_id', '=', 'po.po_id')
            ->join('mr_order_entry as o', 'po.mr_order_entry_order_id', '=', 'o.order_id')
            ->join('mr_style as st', 'o.mr_style_stl_id', '=', 'st.stl_id')
            ->leftJoin('mr_material_color as m', 'po.clr_id', '=', 'm.clr_id')
            ->leftjoin('mr_country as c', 'po.po_delivery_country', '=', 'c.cnt_id')
            ->where('epo.export_master_id', $id)
            ->get();

        $export_invoice->total_po_qty = collect($export_po_list)->sum('actual_qty');
        $export_invoice->total_export_qty = collect($export_po_list)->sum('po_qty');

        $exp_po_sizes = [];
        $po_ids = collect($export_po_list)->pluck('po_id')->all();
        if($export_invoice->b_id == 47)
        {
            $exp_po_sizes = DB::table('mr_po_size_qty as sq')
                ->join('mr_product_size as s', 'sq.mr_product_size_id', '=', 's.id')
                ->select('sq.po_id', 'sq.mr_product_size_id as size_id', 's.mr_product_pallete_name as size_name')
                ->whereIn('sq.po_id', $po_ids)
                ->get();
            if (!$exp_po_sizes->isEmpty()) {
                $exp_po_sizes = collect($exp_po_sizes)->groupBy('po_id')->all();
            }
        }

        // $packing_list = DB::table('mbm_production.pr_po_packing_list')->whereIn('po_id', $po_ids)->get();

        // if (!$packing_list->isEmpty()) {
        //     $packing_list = collect($packing_list)->groupBy('export_child_po_info_id')->map(function ($p) {
        //         $packing_list = (object) [];
        //         $packing_data = collect($p)->groupBy('headline')->map(function ($h) {
        //             $heading = (object) [];
        //             $heading->headline = collect($h)->first()->headline;
        //             $heading->carton = collect($h)->sum('total_carton');
        //             $heading->qty = collect($h)->sum('total_qty');
        //             $heading->net_weight = collect($h)->sum('net_weight');
        //             $heading->gross_weight = collect($h)->sum('gross_weight');
        //             $heading->cbm = collect($h)->sum('cbm');
        //             $heading->packing_list = $h;
        //             $heading->rowspan = collect($h)->count();
        //             return $heading;
        //         })->all();

        //         $packing_list->list = $packing_data;
        //         $packing_list->carton = collect($packing_data)->sum('carton');
        //         $packing_list->qty = collect($packing_data)->sum('qty');
        //         $packing_list->net_weight = collect($packing_data)->sum('net_weight');
        //         $packing_list->gross_weight = collect($packing_data)->sum('gross_weight');
        //         $packing_list->cbm = collect($packing_data)->sum('cbm');
        //         return $packing_list;
        //     })->all();
        // } else {
        //     $packing_list = collect([]);
        // }

        $export_child_po_size_groups = DB::table('mbmcomm.export_child_po_size_group')->where('export_master_id', $id)->get();
        $exp_size_group = [];
        if (!$export_child_po_size_groups->isEmpty()) {
            $exp_size_group = collect($export_child_po_size_groups)->groupBy('export_child_po_id')->map(function ($q, $key) {
                $sz_group = (object) [];
                $sz_group = collect($q)->groupBy('group_name')->map(function ($s) {
                    return collect($s)->pluck('mr_product_size_id')->all();
                })->all();
                return $sz_group;
            })->all();
        }

        $data->po_list = collect($export_po_list)->map(function ($po,$key) use ($export_invoice,$exp_po_sizes,$exp_size_group) {
            // $po->old_price = $po->upx;
            $po->old_price = $po->selling_fob;
            $po->price_status = $po->upx == $po->selling_fob ? false : true;
            // $po->value = $po->upx == $po->selling_fob ? $po->value : number_format($po->selling_fob * $po->invoice_qty,2,'.','');
            // $po->upx = number_format($po->upx - ($po->upx*0.01),2,'.','');
            $po->rand_code = date('YmdHis').$key.rand(111,999);
            $po->upx_uom = 'Pcs';
            $po->order_uom = 'Pcs';
            $po->item = $export_invoice->item;
            $po->fabric_description = $po->fabric_description;
            $po->garment_description = $po->garment_description;
            $po->hs_code_id = !empty($po->hs_code_id) ? explode(',', $po->hs_code_id) : [];
            $po->qty_changed = $po->old_inv_qty > 0 ? ($po->invoice_qty == $po->old_inv_qty ? false : true) : false;
            if ($export_invoice->b_id == 47) {
                $po->size_group = [];
                if (isset($exp_size_group[$po->id]) && $export_invoice->size_group_status == 1) {
                    $i = 0;
                    foreach ($exp_size_group[$po->id] as $key => $group) {
                        $po->size_group[$i]['group_name'] = $key;
                        $po->size_group[$i]['size'] = $group;
                        $i++;
                    }
                } else {
                    $po->size_group[] = [
                        'group_name' => "",
                        "size" => [],
                    ];
                }
                $po->size_list = isset($exp_po_sizes[$po->po_id]) ? $exp_po_sizes[$po->po_id] : [];
            }

            // if ($export_invoice->b_id == 51) {
            //     $packing_data = isset($packing_list[$po->id]) ? $packing_list[$po->id] : [];
            //     $po->packing_data = $packing_data;
            //     $po->packing_length = $packing_data ? count($packing_data->list) : 0;
            // } else {
                $po->packing_data[] = (Object)[
                    'gender' => '',
                    'pr_po_packing' => []
                ];
                $po->packing_length = 0;
                $po->packing_size = [];
                $po->prev_transfer_qty = $po->transfer_qty;
                $po->prev_transfer_ctn_qty = $po->transfer_ctn_qty;
                $po->transfer_qty = 0;
                $po->transfer_ctn_qty = 0;

            // }
            return $po;
        });

        $data->checked_po_list = collect($data->po_list)->pluck('rand_code')->values()->all();

        return response()->json($data);
    }

    public function update(ExportEntryRequest $request, int $id)
    {
        $data['type'] = 'error';
        // dd($request->all());
        DB::beginTransaction();
        try {
            if (DB::table('mbmcomm.export_master')->where('invoice_no', $request->invoice_no)->where('id', '<>', $request->id)->exists()) {
                $data['message'] = 'This Invoice number is already exist!';
            } else {
                $export = ExportMaster::with('export_po')->findOrFail($request->id);
                $po_log_activity = [];
                $po_log_activity = $export->po_log_activity ? json_decode($export->po_log_activity) : [];
                $lsa_status = $actual_invoice_value = $total_actual_invoice_value =  0;
                $ref_buyer_id = $ref_unit_id = null;
                if(count($request->po_list) > 0)
                {
                    if(collect($request->po_list)->where('lsa_status','LSA')->count() > 0 && $request->lc_type != 2)
                    {
                        $lsa_status = 1;
                        $sc = DB::table('cm_sales_contract')->where('id',$request->elc_id)->first();
                        $ref_buyer_id = $sc->ref_buyer_id;
                        $ref_unit_id = $sc->ref_unit_id;
                        $actual_invoice_value = $request->actual_invoice_value;
                        $total_actual_invoice_value = $request->total_actual_invoice_value;

                    }
                }
                $type = null;
                if($request->buyer_id == 68 && !in_array($request->country_id,[283,30,99,167,223])) //68=Levis and BRASIL,Brazil,India,Pakistan,Turkey
                {
                    $type=1;
                }elseif (in_array($request->buyer_id,[51,157,159])) {//OVS,ITX,UCB
                    $type=1;
                }
                $collection = collect($request->all())->only([
                    "invoice_date", "exp_no", "exp_date", "ship_mode_id", "inco_term_id", "country_id", "port_of_loading",
                    "fabric_description", "garment_description", "mr_port_id", "total_po_qty", "pli_discount", "spl_discount", "total_discount_amount","discount_remarks",
                    "total_export_qty", "total_invoice_qty", "total_invoice_value", "item", "notify_party_id", "delivery_address_id",
                    "country_dccode_id","warehouse_address_id","size_group_status","cm_shipping_documents_id","invoice_value","inspection_charge",
                    "pli_discount_amount","spl_discount_amount","io_no","buyer_address_id","master_lc","master_lc_dt","transport_charge","transport_value",
                    "total_prc_amount","prc_remarks","buyer_apparel_address_id"
                ])->merge([
                    'notify_party_contact_id' => rtrim(implode(',', $request->notify_party_contact_id), ','),
                    'updated_by' => auth()->user()->id,
                    'updated_at' => date('Y-m-d H:i:s'),
                    'is_hub' => isset($request->is_hub) ? ($request->is_hub == true ? 1 : 0) : 0,
                    'lsa_status' => $lsa_status,
                    'ref_buyer_id' => $ref_buyer_id,
                    'ref_unit_id' => $ref_unit_id,
                    'actual_invoice_value' => $actual_invoice_value,
                    'total_actual_invoice_value' => $total_actual_invoice_value,
                     'type' => $type
                ])->all();
                // $export_old_po = collect($export->export_po)->pluck('mr_purchase_order_id')->all();
                if ($export->update($collection)) {
                    if (count($request->po_list) > 0) {
                        // $export_new_po = collect($request->po_list)->pluck('po_id')->all();
                        // $export_remove_po = array_diff($export_old_po, $export_new_po);

                        foreach ($request->po_list as $po) {

                            if (isset($po['id'])) {
                                $export_po = ExportChildPOInfo::findOrFail($po['id']);
                                $old_qty = $export_po->inv_qty;
                                if($export_po)
                                {
                                    $export_po->update(collect($po)->except([
                                        "po_id", "po_no", "order_id", "order_no", "n_n_weight", "upx", "upx_uom", "order_uom",
                                        "invoice_qty", "gs_upx", "unit_id", "index", "clr_id", "id", "fob_date", "isd", "item",
                                         "hs_code_id", "qty_changed", "cnt_name","size_list","size_group","stl_no","clr_name",
                                         "packing_data","packing_size","packing_length","lock_status","index","price_status","qty_changed","selling_fob","old_price",
                                         "rand_code","actual_qty","actual_upx","prev_transfer_qty","transfer_qty","prev_transfer_ctn_qty","transfer_ctn_qty"
                                    ])->merge([
                                        // 'dept_no_isd' => $po['isd'],
                                        'net_net_weight' => $po['n_n_weight'],
                                        'unit_price' => $po['upx'],
                                        'actual_unit_price' => $po['actual_upx'],
                                        'inv_qty' => $po['invoice_qty'],
                                        'gs_unit_price' => $po['gs_upx'],
                                        'production_unit_id' => $po['unit_id'],
                                        'packing_data' => isset($po['packing_data']) ? json_encode($po['packing_data']) : json_encode([]),
                                        'hs_code_id' => count($po['hs_code_id']) > 0 ? rtrim(implode(',', $po['hs_code_id']), ',') : '',
                                        'updated_by' => auth()->user()->id,
                                        'updated_at' => date('Y-m-d H:i:s'),
                                    ])->all());
                                }else{
                                    $po_collection = collect($po)->except([
                                        "po_id", "po_no", "order_id", "order_no", "n_n_weight", "upx", "upx_uom", "order_uom",
                                        "invoice_qty", "gs_upx", "unit_id", "index", "clr_id", "id", "fob_date", "isd", "item",
                                        "hs_code_id", "qty_changed", "cnt_name",
                                        "size_list","size_group","stl_no","clr_name","packing_data","packing_size","packing_length","lock_status",
                                        "index","price_status","qty_changed","selling_fob","old_price","rand_code","actual_qty","actual_upx","prev_transfer_qty","transfer_qty","prev_transfer_ctn_qty","transfer_ctn_qty"
                                    ])->merge([
                                        "export_master_id" => $export->id,
                                        'mr_purchase_order_id' => $po['po_id'],
                                        'mr_order_entry_order_id' => $po['order_id'],
                                        'net_net_weight' => $po['n_n_weight'],
                                        'unit_price' => $po['upx'],
                                        'actual_unit_price' => $po['actual_upx'],
                                        'inv_qty' => $po['invoice_qty'],
                                        'gs_unit_price' => $po['gs_upx'],
                                        'production_unit_id' => $po['unit_id'],
                                        'packing_data' => isset($po['packing_data']) ? json_encode($po['packing_data']) : json_encode([]),
                                        'hs_code_id' => count($po['hs_code_id']) > 0 ? rtrim(implode(',', $po['hs_code_id']), ',') : '',
                                        'created_by' => auth()->user()->id,
                                        'created_at' => date('Y-m-d H:i:s'),
                                    ])->all();
                                    $export_po = ExportChildPOInfo::create($po_collection);

                                }

                                $purchase_order = PurchaseOrder::findOrFail($po['po_id']);
                                if ($purchase_order) {
                                    $export_qty = $purchase_order->export_qty > 0 ? $purchase_order->export_qty - ($old_qty ?? 0) : 0;
                                    $export_qty += $po['invoice_qty'] ?? 0;
                                    if ($export_qty >= ($purchase_order->po_qty + ($purchase_order->po_qty * (5/100)))) {
                                        $export_status = 1;
                                    } elseif ($export_qty > 0 && $export_qty < ($purchase_order->po_qty + ($purchase_order->po_qty * (5/100)))) {
                                        $export_status = 2;
                                    } else {
                                        $export_status = 3;
                                    }
                                    $purchase_order->update([
                                        'updated_by' => auth()->user()->id,
                                        'updated_at' => date('Y-m-d H:i:s'),
                                        'export_qty' => $export_qty,
                                        'export_status' => $request->buyer_id == 51 ? 1 : $export_status,
                                    ]);

                                }
                            } else {
                                $po_collection = collect($po)->except([
                                    "po_id", "po_no", "order_id", "order_no", "n_n_weight", "upx", "upx_uom", "order_uom",
                                    "invoice_qty", "gs_upx", "unit_id", "index", "clr_id", "id", "fob_date", "isd", "item",
                                    "hs_code_id", "qty_changed", "cnt_name",
                                    "size_list","size_group","stl_no","clr_name","packing_data","packing_size","packing_length","lock_status",
                                    "index","price_status","qty_changed","selling_fob","old_price","rand_code","actual_qty","actual_upx","prev_transfer_qty","transfer_qty","prev_transfer_ctn_qty","transfer_ctn_qty"
                                ])->merge([
                                    "export_master_id" => $export->id,
                                    'mr_purchase_order_id' => $po['po_id'],
                                    'mr_order_entry_order_id' => $po['order_id'],
                                    'net_net_weight' => $po['n_n_weight'],
                                    'unit_price' => $po['upx'],
                                    'actual_unit_price' => $po['actual_upx'],
                                    'inv_qty' => $po['invoice_qty'],
                                    'gs_unit_price' => $po['gs_upx'],
                                    'production_unit_id' => $po['unit_id'],
                                    'packing_data' => isset($po['packing_data']) ? json_encode($po['packing_data']) : json_encode([]),
                                    'hs_code_id' => count($po['hs_code_id']) > 0 ? rtrim(implode(',', $po['hs_code_id']), ',') : '',
                                    'created_by' => auth()->user()->id,
                                    'created_at' => date('Y-m-d H:i:s'),
                                ])->all();

                                $export_po = ExportChildPOInfo::where('mr_purchase_order_id', $po['po_id'])->where('export_master_id', 0)->orderByDesc('id')->first();
                                if($export_po)
                                {
                                    $old_qty = $export_po->inv_qty;
                                    $export_po->update($po_collection);
                                }else{
                                    $old_qty = 0;
                                    $export_po = ExportChildPOInfo::create($po_collection);
                                }
                                $purchase_order = PurchaseOrder::findOrFail($po['po_id']);
                                if ($purchase_order) {
                                    $export_qty = $purchase_order->export_qty > 0 ? ($purchase_order->export_qty ?? 0) - ($old_qty ?? 0) : 0;
                                    $export_qty += $po['invoice_qty'] ?? 0;
                                    if ($export_qty >= ($purchase_order->po_qty + ($purchase_order->po_qty * (5/100)))) {
                                        $export_status = 1;
                                    } elseif ($export_qty > 0 && $export_qty < ($purchase_order->po_qty + ($purchase_order->po_qty * (5/100)))) {
                                        $export_status = 2;
                                    } else {
                                        $export_status = 3;
                                    }
                                    $purchase_order->update([
                                        'updated_by' => auth()->user()->id,
                                        'updated_at' => date('Y-m-d H:i:s'),
                                        'export_qty' => $export_qty,
                                        'export_status' => $request->buyer_id == 51 ? 1 : $export_status,
                                    ]);
                                }
                            }

                            if ($export->size_group_status == 1 && $export_po) {
                                ExportChildPOSizeGroup::where([
                                    'export_master_id' => $export->id,
                                ])->delete();
                                if (count($po['size_group']) > 0) {

                                    foreach ($po['size_group'] as $size_group) {

                                        if (count($size_group['size']) > 0) {
                                            foreach ($size_group['size'] as $size) {
                                                if (!ExportChildPOSizeGroup::where([
                                                    'export_master_id' => $export->id,
                                                    'po_id' => $po['po_id'],
                                                    'export_child_po_id' => $export_po->id,
                                                    'mr_product_size_id' => $size,
                                                ])->exists()) {
                                                    ExportChildPOSizeGroup::create([
                                                        'export_master_id' => $export->id,
                                                        'po_id' => $po['po_id'],
                                                        'export_child_po_id' => $export_po->id,
                                                        'mr_product_size_id' => $size,
                                                        'group_name' => $size_group['group_name'],
                                                        'created_by' => auth()->user()->id,
                                                    ]);
                                                }
                                            }
                                        }
                                    }
                                }
                            }
                            //For OVS Only
                            if(isset($po['packing_data']) && count($po['packing_data']) > 0)
                            {
                                foreach ($po['packing_data'] as $gsize) {
                                    if($gsize['gender'] && count($gsize['pr_po_packing']) > 0)
                                    {
                                        DB::table('mbm_production.pr_po_packing')
                                        ->whereIn('id',$gsize['pr_po_packing'])
                                        ->update([
                                            'gender'=>$gsize['gender'],
                                            'carton' => $gsize['carton'],
                                            'invoice_cbm' => $gsize['cbm'],
                                            'invoice_gross_weight' => $gsize['gross_weight'],
                                            'invoice_net_weight' => $gsize['net_weight']
                                        ]);
                                    }
                                }
                            }
                            if(isset($po['packing_size']) && count($po['packing_size']) > 0)
                            {
                                foreach ($po['packing_size'] as $gsize) {
                                    if($gsize['size_id'] && $gsize['packing_qty'] >= 0)
                                    {
                                        DB::table('mbm_production.pr_po_packing')
                                        ->where('id',$gsize['size_id'])
                                        ->update([
                                            'packing_qty'=>$gsize['packing_qty']
                                        ]);
                                    }
                                }
                            }
                        }

                        // if (count($export_remove_po) > 0 && empty($export->ex_factory_date)) {
                        //     ExportChildPOInfo::whereIn('mr_purchase_order_id',$export_remove_po)->delete();
                        //     PurchaseOrder::whereIn('po_id',$export_remove_po)->update([
                        //         'updated_by' => auth()->user()->id,
                        //         'updated_at' => date('Y-m-d H:i:s'),
                        //         'export_qty' => 0,
                        //         'export_status' => 3,
                        //     ]);
                        // }
                    }
                    $export_child = ExportChildPOInfo::where('export_master_id',$request->id)->get();
                    $po_log_activity[]['update'] = [
                        'data' => $export_child->toArray(),
                        'user' => auth()->user()->id,
                        'date' => date('Y-m-d H:i:s')
                    ];
                    $export->po_log_activity = json_encode($po_log_activity);
                    $export->update();

                    $data['type'] = 'success';
                    $data['message'] = 'Data has been updated successfully';
                    DB::commit();
                } else {
                    $data['message'] = 'Failed to update data!';
                    DB::rollback();
                }
            }
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function remove_invoice_po(int $id)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $exp_po = ExportChildPOInfo::find($id);
            $export = ExportMaster::find($exp_po->export_master_id);
            $po_log_activity = [];
            $po_log_activity = json_decode($export->po_log_activity);
            $po_log_activity[]['delete'] = [
                'data' => $exp_po->toArray(),
                'user' => auth()->user()->id,
                'date' => date('Y-m-d H:i:s')
            ];
            $export->po_log_activity = json_encode($po_log_activity);
            $export->update();
            $po = PurchaseOrder::find($exp_po->mr_purchase_order_id);
            $export_qty = ($po->export_qty ?? 0) - ($exp_po->inv_qty ?? 0);
            if ($export_qty >= ($po->po_qty + ($po->po_qty * (5/100)))) {
                $export_status = 1;
            } elseif ($export_qty > 0 && $export_qty < ($po->po_qty + ($po->po_qty * (5/100)))) {
                $export_status = 2;
            } else {
                $export_status = 3;
            }
            $po->update([
                'updated_by' => auth()->user()->id,
                'updated_at' => date('Y-m-d H:i:s'),
                'export_qty' => $export_qty,
                'export_status' => $export_status,
            ]);
            $packing_data = DB::table('mbm_production.pr_po_packing')
            ->where('export_child_po_info_id',$id)
            ->get();
            if(!$packing_data->isEmpty())
            {
                $exp_po->export_master_id = 0;
                $result = $exp_po->update();
            }else{
                $result = $exp_po->delete();
            }
            if($result)
            {
                $data['type'] = 'success';
                $data['message'] = 'Deleted';
            }else{
                $data['message'] = 'Failed to delete!';
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function savePciDetails(Request $request, int $id)
    {
        $export = ExportMaster::find($id);

        $export->pci_details = serialize($request->data);
        $export->save();

        return response()->json(['message' => "Profroma Commerial Invoice has been updated"], 200);
    }

    public function show(int $id)
    {
        $export = ExportMaster::export_info($id);

        $export->shipping_mode_name = str_replace(['/Ship', 'Land/'], ['', ''], $export->shipping_mode_name);
        if (empty($export->address)) {
            $buyer_address = DB::table('buyer_addresses')->where('mr_buyer_id', $export->mr_buyer_b_id)->orderBy('id', 'asc')->first();
            if ($buyer_address) {
                $export->address = $buyer_address->address;
            }
        }
        $bank_coa = DB::table('bank_coa')->where(['bank_id'=>$export->lc_open_bank_id,'unit_id'=>$export->hr_unit_id])->first();
        $export->lc_bank_branch_swift_code = $bank_coa ? $bank_coa->swift_code : '';
        $export->lc_bank_branch_acc_no = $bank_coa ? $bank_coa->acc_no : '';

        $notify_party_contact_id = $export->notify_party_contact_id ? explode(",", $export->notify_party_contact_id) : [];

        $notify_party_contacts = DB::table('mr_notify_party_contacts as a')
            ->whereIn('id', $notify_party_contact_id)
            ->get();
        $export->notify_party_contacts = $notify_party_contacts;
        $export->total_notify_party_contacts = count($notify_party_contact_id);
        $export->total_notify_party_contacts_row = "Odd";
        if (count($notify_party_contact_id) > 0) {
            if (count($notify_party_contact_id) % 2 == 0) {
                $export->total_notify_party_contacts_row = "Even";
            } else {
                $export->total_notify_party_contacts_row = "Odd";
            }
        }

        //For H&M
        $size_group = [];
        if ($export->size_group_status == 1 && $export->mr_buyer_b_id == 47) {
            $export_child_po_size_groups = DB::table('mbmcomm.export_child_po_size_group')->where('export_master_id', $id)->orderBy('id', 'asc')->get();
            if (!$export_child_po_size_groups->isEmpty()) {
                $size_group = collect($export_child_po_size_groups)->groupBy('export_child_po_id')->map(function ($q, $key) {
                    $size_group = (object) [];
                    $size_group = collect($q)->groupBy('group_name')->map(function ($s) {
                        $po_id = collect($s)->first()->po_id;
                        $exp_child_po_id = collect($s)->first()->export_child_po_id;
                        $sizes = collect($s)->pluck('mr_product_size_id')->all();

                        $qty = DB::table('mbm_production.pr_po_packing')->where(['po_id' => $po_id, 'export_child_po_info_id' => $exp_child_po_id])->whereIn('mr_product_size_id', $sizes)->sum('packing_qty');

                        if ($qty <= 0) {
                            $qty = DB::table('mr_po_size_qty')->where(['po_id' => $po_id])->whereIn('mr_product_size_id', $sizes)->sum('qty');
                        }
                        return $qty;
                    })->all();
                    return $size_group;
                })->all();
            } else {
                $size_group = [];
            }
        }

        //For G-Star
        if ($export->mr_buyer_b_id == 49) {
            $buyer_bank = DB::table('buyer_bank_accounts')->where([['mr_buyer_id', $export->mr_buyer_b_id], ['bank_id', $export->lc_open_bank_id]])->first();
            $export->lean_bank_acc_no = $buyer_bank ? $buyer_bank->account_no : '';
            $export->lean_bank_swift_code = $buyer_bank ? $buyer_bank->swift_code : '';
        }

        //For JCP
        if ($export->mr_buyer_b_id == 44) {
            $containers = DB::table('mbmcomm.export_child_container')->select(DB::raw("container_no,CONCAT(container_no,' / ',size) as containers"))->where('export_master_id',$id)->get();
            if(!$containers->isEmpty())
            {
                $export->containers = implode(', ',collect($containers)->pluck('containers')->all());
                $export->container_no = implode(', ',collect($containers)->pluck('container_no')->all());
            }
            $export->today_date = date('d-m-Y');

        }

        //For REX Declaration
        $decleration = DB::table('mbmcomm.cm_declaration')
            ->where(['buyer_id' => $export->mr_buyer_b_id, 'country_id' => $export->country_id])
            ->first();
        $export->decleration = false;
        if ($decleration) {
            $decleration_data = DB::table('mbmcomm.cm_unit_setup')
                ->select('rex_no', DB::raw('DATE_FORMAT(rex_date,"%d-%m-%Y") as rex_date'))
                ->where(['unit_id' => $export->hr_unit_id])
                ->first();
            if ($decleration_data) {
                $export->decleration = true;
                $export->decleration_data = $decleration_data;
            }
        }

        //
        $exp_po = DB::table('mbmcomm.export_child_po_info as a')
            ->join('mr_order_entry as b', 'a.mr_order_entry_order_id', '=', 'b.order_id')
            ->join('mr_style as c', 'b.mr_style_stl_id', '=', 'c.stl_id')
            ->join('mr_purchase_order as d', 'a.mr_purchase_order_id', '=', 'd.po_id')
            ->leftJoin('mr_material_color as m', 'd.clr_id', '=', 'm.clr_id')
            ->select(
                'a.id',
                'a.mr_purchase_order_id as po_id',DB::raw("(CASE WHEN d.hanger_status = 1 THEN 'Yes' ELSE 'No' END) as hanger_status"),
                'd.po_no',
                'b.order_code',
                'c.stl_no','c.stl_id',
                'c.stl_description',
                'a.cat_no',
                'a.inv_qty',
                'a.unit_price','a.actual_unit_price',
                'a.cbm',
                'a.gross_weight',
                'a.net_weight',
                'a.net_net_weight',
                'a.carton_qty',
                'a.value',
                // 'd.carton_size',
                'a.size as carton_size',
                'a.hs_code_id',
                'a.fabric_description',
                'a.garment_description',DB::raw("REPLACE(d.remarks,'_','/') as job_no"),
                DB::raw("(CASE WHEN d.po_type= 'regular' THEN m.clr_name ELSE d.remarks END) as pc9"),'m.clr_code',
                'd.buyer_contract',
                'a.sl_no','a.gs_unit_price','a.gs_value',
                'a.lot_no','a.tc_status',
                DB::raw("CONCAT(d.po_no,'_',c.stl_no) as po_style"),
                'a.mr_order_entry_order_id','a.delivery_id','a.material_group',
                'a.inr',DB::raw("REPLACE(FORMAT((a.inv_qty * IFNULL(a.inr,0)),2),',','') AS inr_total"),
                'a.custom_price',DB::raw("REPLACE(FORMAT((a.inv_qty * IFNULL(a.custom_price,0)),2),',','') AS custom_total")
            )
            ->where('a.export_master_id', $id)
            ->orderBy('a.id', 'asc')
            ->get();

        if($export->file_id == ""){
            //sample courier document invoice view
            //return response()->json($exp_po);
        }

        if($export->country_id == 99)
        {
            $export->inr_total = number_format(collect($exp_po)->sum('inr_total'),2,'.',',');
        }
        $export->tc_po = collect($exp_po)->where('tc_status',1)->count();

        if ($export->mr_buyer_b_id == 49 || $export->mr_buyer_b_id == 157) {
            $order_ids = collect($exp_po)->pluck('mr_order_entry_order_id')->unique()->filter()->all();
            if(count($order_ids) > 0)
            {
                $export->order_costing = collect(DB::table('mr_order_bom_costing_booking as obm')
                ->join('mr_article as a','obm.mr_article_id','a.id')
                ->whereIn('obm.order_id',$order_ids)
                ->where('obm.mr_material_category_mcat_id',1)
                ->where('obm.mr_cat_item_id',23)
                ->select('obm.order_id','a.art_name')
                ->get())->pluck('art_name','order_id')->unique()->filter()
                ->all();

            }
        }
        //For SANMAR
        if ($export->mr_buyer_b_id == 56) {
            $garment_hs_codes = DB::table('mbmcomm.garment_hs_code')->select('id', 'hs_code')->get();
            $import = DB::table('mbmcomm.import_child_item_details as c')
                ->leftJoin('mbmcomm.import_master as imp', 'c.import_id', 'imp.id')
                ->leftJoin('cm_pi_details as pid', 'c.cm_pi_details_id', 'pid.id')
                ->whereIn('pid.order_id', collect($exp_po)->pluck('mr_order_entry_order_id')->unique()->filter()->all())
                ->select('imp.delivery', 'pid.mr_cat_item_id', 'pid.mr_cat_item_mcat_id', 'imp.id')
                ->get()
                ->groupBy('mr_cat_item_mcat_id');

            $items = [
                'Fabrics' => $export->ex_factory_date ? date('d/m/Y', strtotime($export->ex_factory_date . ' -65 days')) : "",
                'Accessories' => $export->ex_factory_date ? date('d/m/Y', strtotime($export->ex_factory_date . ' -45 days')) : "",
                'Carton' => $export->ex_factory_date ? date('d/m/Y', strtotime($export->ex_factory_date . ' -35 days')) : "",
            ];
            if (!$import->isEmpty()) {
                foreach ($import as $key => $value) {

                    if ($key == 1) {
                        if (collect($value)->whereNotNull('delivery')->count() > 0) {
                            $items['Fabrics'] = collect($value)->whereNotNull('delivery')->first()->delivery;
                        }
                    }
                    if ($key == 2) {
                        if (collect($value)->whereNotNull('delivery')->count() > 0) {
                            $items['Accessories'] = collect($value)->whereNotNull('delivery')->first()->delivery;
                        }
                    }
                    if ($key == 3) {
                        if (collect($value)->whereNotNull('delivery')->where('mr_cat_item_id', 55)->count() > 0) {
                            $items['Carton'] = collect($value)->whereNotNull('delivery')->where('mr_cat_item_id', 55)->first()->delivery;
                        }
                    }
                }
            }
            $export->items = $items;
            $export->export_po_list = collect($exp_po)->groupBy('garment_description')->map(function ($exppo, $key) use ($garment_hs_codes) {

                $data = (object) [];
                $data->description = $key;
                $hs_codes = collect($garment_hs_codes)->whereIn('id', collect($exppo)->pluck('hs_code_id')->unique()->all())->pluck('hs_code')->all();
                $data->hs_code = rtrim(implode(', ', $hs_codes), ',');
                $data->cat_no = rtrim(implode(', ', collect($exppo)->pluck('cat_no')->unique()->all()), ',');
                $data->po_list = collect($exppo)->groupBy('po_style')->map(function ($q) {
                    $po = (object) [];
                    $po->po_no = collect($q)->first()->po_no;
                    $po->stl_no = collect($q)->first()->stl_no;
                    $po->qty = collect($q)->sum('inv_qty');
                    $po->ctn_qty = (int) round(collect($q)->sum('carton_qty'));
                    $po->price = collect($q)->first()->unit_price;
                    $po->value = number_format($po->qty * $po->price, 2, '.', '');
                    return $po;
                })->values();
                $data->count = count($data->po_list);
                return $data;
            })->values();
            $export->export_po_count = collect($export->export_po_list)->sum('count');

            $export->size_list = collect($exp_po)->groupBy('carton_size')->map(function ($q, $key) {
                $size = (object) [];
                $size->sname = $key;
                $size->qty = collect($q)->sum('inv_qty');
                $size->ctn_qty = (int) round(collect($q)->sum('carton_qty'));
                $size->net_weight = number_format(collect($q)->sum('net_weight'), 2, '.', '');
                return $size;
            })->values();

        }

        if($export->mr_buyer_b_id == 56 || $export->mr_buyer_b_id == 51)
        {
            $containers = DB::table('mbmcomm.export_child_container')
            ->where('export_master_id', $id)
            ->orderBy('id', 'asc')
            ->pluck('container_no');

            $export->container = collect($containers)->count() > 0 ? implode(', ', collect($containers)->all()) : "";
        }

        $export_child_po_ids = collect($exp_po)->pluck('id')->all();
        $export_po_ids = collect($exp_po)->pluck('po_id')->all();
        $buyer_contract = collect($exp_po)->pluck('buyer_contract')->all();
        $export->buyer_contract = count($buyer_contract) > 0 ? $buyer_contract[0] : "";
        $packing_data = collect([]);
        $po_cats = collect([]);
        foreach ($exp_po as $value) {
            if($value->cat_no)
            {
                $catNo = explode(',',$value->cat_no);
                $po_cats = collect($po_cats)->merge($catNo);
            }
        }
        $cat_no = collect($po_cats)->unique()->filter()->all();
        $export->cat_no = count($cat_no) > 0 ? rtrim(implode(", ", $cat_no), ',') : "";

        $export->packing_hs_code = "";
        if ($export->mr_buyer_b_id == 51) {
            $packing_list = DB::table('mbmcomm.export_child_po_info as c')
                ->leftJoin('mr_purchase_order as d', 'c.mr_purchase_order_id', 'd.po_id')
                ->leftJoin('mbm_production.pr_po_packing as ps','c.mr_purchase_order_id', 'ps.po_id')
                ->leftJoin('mr_country as cnt', 'd.po_delivery_country', 'cnt.cnt_id')
                ->select('c.id','d.clr_id',
                    DB::raw("CASE WHEN cnt.cnt_code = 'ITALY' THEN 'OVS-IT'
                    WHEN cnt.cnt_code = 'WARM' THEN 'OVS-W'
                    WHEN cnt.cnt_code = 'COLD' THEN 'OVS-C'
                    WHEN (cnt.cnt_code = 'ZALANDO' OR cnt.cnt_code = 'E-COMM ZALANDO,') THEN 'OVS-EZ'
                    WHEN cnt.cnt_code = 'MIDDLE EAST' THEN 'OVS-ME'
                    WHEN cnt.cnt_code = 'SOUTH EAST ASIA' THEN 'OVS-SA'
                    WHEN cnt.cnt_code = 'UPIM' THEN 'UPIM'
                    WHEN cnt.cnt_code = 'USA' THEN 'OVS-USA'
                    WHEN (cnt.cnt_code = 'Mexico' OR cnt.cnt_code = 'MESSICO') THEN 'OVS-MX'
                    WHEN cnt.cnt_code = 'India' THEN 'OVS-IN'
                    END AS headline"),
                    DB::raw("REPLACE(d.po_no,'.','') as po_no"),
                    DB::raw("CONCAT(REPLACE(d.po_no,'.',''),' ',(CASE WHEN cnt.cnt_code = 'ITALY' THEN 'OVS-IT'
                    WHEN cnt.cnt_code = 'WARM' THEN 'OVS-W'
                    WHEN cnt.cnt_code = 'COLD' THEN 'OVS-C'
                    WHEN (cnt.cnt_code = 'ZALANDO' OR cnt.cnt_code = 'E-COMM ZALANDO,') THEN 'OVS-EZ'
                    WHEN cnt.cnt_code = 'MIDDLE EAST' THEN 'OVS-ME'
                    WHEN cnt.cnt_code = 'SOUTH EAST ASIA' THEN 'OVS-SA'
                    WHEN cnt.cnt_code = 'UPIM' THEN 'UPIM'
                    WHEN cnt.cnt_code = 'USA' THEN 'OVS-USA'
                    WHEN (cnt.cnt_code = 'Mexico' OR cnt.cnt_code = 'MESSICO') THEN 'OVS-MX'
                    WHEN cnt.cnt_code = 'India' THEN 'OVS-IN'
                    END)) as style"),
                    'ps.packing_qty as qty',
                    'c.inv_qty',
                    'c.unit_price',
                    'c.fabric_description',
                    'c.garment_description',
                    // DB::raw("(SELECT IFNULL(SUM(pp.kits),0) FROM mbm_production.pr_po_packing as pp WHERE pp.po_id = c.mr_purchase_order_id) as total_po_kits"),
                    'ps.carton_qty','ps.carton',
                    'c.carton_qty as ctn_qty',
                    'ps.invoice_net_weight as net_weight',
                    'ps.invoice_gross_weight as gross_weight',
                    'ps.invoice_cbm as cbm',
                    'ps.gender',
                    // 'ps.kits',
                    DB::raw("CASE WHEN ps.gender = 'BABIES' THEN '0'
                    WHEN ps.gender = 'BOYS' THEN '1'
                    WHEN ps.gender = 'GENTS' THEN '1'
                    WHEN ps.gender = 'MEN' THEN '1'
                    WHEN ps.gender = 'LADIES' THEN '2'
                    WHEN ps.gender = 'GIRLS' THEN '2'
                    WHEN ps.gender = 'WOMEN' THEN '2'
                    END AS gender_sorting"),
                    DB::raw("CASE WHEN cnt.cnt_code = 'ITALY' THEN '0'
                    WHEN cnt.cnt_code = 'WARM' THEN '1'
                    WHEN cnt.cnt_code = 'COLD' THEN '2'
                    WHEN (cnt.cnt_code = 'ZALANDO' OR cnt.cnt_code = 'E-COMM ZALANDO,') THEN '3'
                    WHEN cnt.cnt_code = 'MIDDLE EAST' THEN '4'
                    WHEN cnt.cnt_code = 'SOUTH EAST ASIA' THEN '5'
                    WHEN cnt.cnt_code = 'UPIM' THEN '6'
                    WHEN cnt.cnt_code = 'USA' THEN '7'
                    WHEN (cnt.cnt_code = 'Mexico' OR cnt.cnt_code = 'MESSICO') THEN '8'
                     WHEN cnt.cnt_code = 'India' THEN '9'
                    END AS headline_sorting")
                )
                ->whereIn('c.mr_purchase_order_id', $export_po_ids)
                ->orderBy('c.id', 'asc')
                ->get();
                // )->map(function($q){
                //     $q->carton_qty = ($q->carton_qty/$q->total_po_kits) * $q->kits;
                //     $q->net_weight = ($q->net_weight/$q->total_po_kits) * $q->kits;
                //     $q->gross_weight = ($q->gross_weight/$q->total_po_kits) * $q->kits;
                //     $q->cbm = ($q->cbm/$q->total_po_kits) * $q->kits;
                //     return $q;
                // })->values();

            if (!$packing_list->isEmpty() && collect($packing_list)->whereNotNull('gender')->count() > 0) {
                $packing_data = collect($packing_list)->sortBy('headline_sorting')->groupBy('po_no')->map(function ($po, $key) use ($export){
                    $packing = (object) [];
                    $packing->po_no = $key;
                    $packing->po_head_list = collect($po)->groupBy('style')->map(function ($p, $pk) use ($export){
                        $packing_list = (object) [];
                        $packing_list->style = $pk;

                        $packing_list->list = collect($p)->sortBy('gender_sorting')->groupBy('gender')->map(function ($s, $sk) use ($export){
                            // dd(collect($s)->where('carton','>',0)->pluck('carton','clr_id'));
                            // dd(collect($s)->where('carton','>',0)->pluck('carton','clr_id'))->unique();
                            // dd(collect($s)->where('carton','>',0)->pluck('carton')->unique()->filter()->values()->sum());
                            $style_data = collect($s)->groupBy('id')->map(function($g){
                                $gdata = collect($g)->first();
                                return (object)[
                                    'cbm' => $gdata->cbm,
                                    'gross_weight' => $gdata->gross_weight,
                                    'net_weight' => $gdata->net_weight,
                                ];
                            })->values();
                            $d                = (object) [];
                            $d->gender        = $sk;
                            $d->qty           = collect($s)->sum('qty');
                            $d->unit_price    = collect($s)->first()->unit_price;
                            $d->description   = $sk."' ".str_replace($sk."'",'',collect($s)->first()->garment_description);
                            $d->composition   = collect($s)->first()->fabric_description;
                            $d->value         = number_format($d->qty * $d->unit_price, 2, '.', '');
                            if(date('Y-m-d',strtotime($export->invoice_date)) <= '2024-01-25')
                            {
                                $d->carton    = round(collect($s)->sum('carton_qty'));
                            }else{
                                $d->carton    = collect($s)->where('carton','>',0)->count() > 0 ? collect($s)->where('carton','>',0)->pluck('carton','clr_id')->filter()->sum() : 0;
                            }
                            $d->net_weight    = $style_data->sum('net_weight');
                            $d->gross_weight  = $style_data->sum('gross_weight');
                            $d->cbm           = $style_data->sum('cbm');
                            return $d;
                        })->values();
                        $packing_list->composition    = collect($packing_list->list)->first()->composition;
                        $packing_list->rowspan        = collect($p)->groupBy('gender')->count();
                        $packing_list->value          = collect($packing_list->list)->sum('value');
                        $packing_list->carton         = collect($packing_list->list)->sum('carton');
                        $packing_list->qty            = collect($packing_list->list)->sum('qty');
                        $packing_list->net_weight     = collect($packing_list->list)->sum('net_weight');
                        $packing_list->gross_weight   = collect($packing_list->list)->sum('gross_weight');
                        $packing_list->cbm            = collect($packing_list->list)->sum('cbm');
                        return $packing_list;
                    })->values();
                    // dd($packing->po_head_list);
                    $packing->po_list = collect($po)->sortBy('gender_sorting')->groupBy('gender')->map(function ($p, $pk) use ($export){
                        $style_data = collect($p)->groupBy('id')->map(function($g){
                            $gdata = collect($g)->first();
                            return (object)[
                                'cbm' => $gdata->cbm,
                                'gross_weight' => $gdata->gross_weight,
                                'net_weight' => $gdata->net_weight,
                            ];
                        })->values();
                        $d = (object) [];
                        $d->gender = $pk;
                        $d->qty = collect($p)->sum('qty');
                        if(date('Y-m-d',strtotime($export->invoice_date)) <= '2024-01-25')
                        {
                            $d->carton = round(collect($p)->sum('carton_qty'));
                        }else{
                            $d->carton = collect($p)->groupBy('headline')->map(function($h){
                                return ['carton'=>collect($h)->where('carton','>',0)->count() > 0 ? collect($h)->where('carton','>',0)->pluck('carton','clr_id')->filter()->sum() : 0];
                            })->sum('carton');
                        }

                        $d->net_weight    = $style_data->sum('net_weight');
                        $d->gross_weight  = $style_data->sum('gross_weight');
                        $d->cbm           = $style_data->sum('cbm');
                        return $d;
                    })->values();
                    $packing->po_head_rowspan = collect($packing->po_head_list)->sum('rowspan');
                    $packing->po_rowspan = collect($packing->po_list)->count();
                    $packing->value = collect($packing->po_head_list)->sum('value');
                    $packing->carton = collect($packing->po_head_list)->sum('carton');
                    $packing->qty = collect($packing->po_head_list)->sum('qty');
                    $packing->net_weight = collect($packing->po_head_list)->sum('net_weight');
                    $packing->gross_weight = collect($packing->po_head_list)->sum('gross_weight');
                    $packing->cbm = collect($packing->po_head_list)->sum('cbm');
                    return $packing;
                })->values();
                $export->packing_data = $packing_data;
                $export->packing_data_rowspan = collect($packing_data)->sum('po_head_rowspan');
                $export->packing_value = collect($packing_data)->sum('value');
                $export->packing_carton = collect($packing_data)->sum('carton');
                $export->packing_qty = collect($packing_data)->sum('qty');
                $export->packing_net_weight = collect($packing_data)->sum('net_weight');
                $export->packing_gross_weight = collect($packing_data)->sum('gross_weight');
                $export->packing_cbm = collect($packing_data)->sum('cbm');
                $export->total_packing_value_in_words = convert_number_to_words($export->packing_value, $export->currency_name ? $export->currency_name : 'USD') . ' ONLY';
                $export->packing_data_length = count($packing_data);
                $export->gender = collect($packing_list)->pluck('gender')->unique()->filter()->count();

            }else{
                $packing_data = collect($packing_list)->sortBy('headline_sorting')->groupBy('po_no')->map(function ($po, $key) {
                    $packing = (object) [];
                    $packing->po_no = $key;
                    $packing->po_head_list = collect($po)->groupBy('style')->map(function ($p, $pk) {
                        $packing_list = (object) [];
                        $packing_list->style = $pk;
                        $packing_list->qty           = collect($p)->sum('inv_qty');
                        $packing_list->unit_price    = collect($p)->first()->unit_price;
                        $packing_list->description   = collect($p)->first()->garment_description;
                        $packing_list->composition   = collect($p)->first()->fabric_description;
                        $packing_list->value         = number_format($packing_list->qty * $packing_list->unit_price, 2, '.', '');
                        $packing_list->carton        = round(collect($p)->sum('ctn_qty'));
                        $packing_list->net_weight    = collect($p)->sum('net_weight');
                        $packing_list->gross_weight  = collect($p)->sum('gross_weight');
                        $packing_list->cbm           = collect($p)->sum('cbm');
                        return $packing_list;
                    })->values();
                    $packing->po_head_rowspan = collect($packing->po_head_list)->sum('rowspan');
                    $packing->value = collect($packing->po_head_list)->sum('value');
                    $packing->carton = collect($packing->po_head_list)->sum('carton');
                    $packing->qty = collect($packing->po_head_list)->sum('qty');
                    $packing->net_weight = collect($packing->po_head_list)->sum('net_weight');
                    $packing->gross_weight = collect($packing->po_head_list)->sum('gross_weight');
                    $packing->cbm = collect($packing->po_head_list)->sum('cbm');
                    return $packing;
                })->values();
                $export->packing_data = $packing_data;
                $export->packing_data_rowspan = collect($packing_data)->sum('po_head_rowspan');
                $export->packing_value = collect($packing_data)->sum('value');
                $export->packing_carton = collect($packing_data)->sum('carton');
                $export->packing_qty = collect($packing_data)->sum('qty');
                $export->packing_net_weight = collect($packing_data)->sum('net_weight');
                $export->packing_gross_weight = collect($packing_data)->sum('gross_weight');
                $export->packing_cbm = collect($packing_data)->sum('cbm');
                $export->total_packing_value_in_words = convert_number_to_words($export->packing_value, $export->currency_name ? $export->currency_name : 'USD') . ' ONLY';
                $export->packing_data_length = 0;
                $export->gender = 1;
            }
        } else {
            $export->packing_data = $packing_data;
            $export->packing_data_length = count($packing_data);
        }
        $export->brand = '';
        if($export->mr_buyer_b_id == 136)
        {
            $export->brand = DB::table('mr_style as s')->join('mr_brand as b','s.mr_brand_br_id','b.br_id')->where('stl_id',collect($exp_po)->first()->stl_id)->value('b.br_name');
        }

        // dd($export->packing_data);

        $export_po = collect($exp_po)->map(function ($p) use ($export, $size_group) {
            $p->hs_code = "";
            if ($p->hs_code_id) {
                $hs_codes = collect(DB::table('mbmcomm.garment_hs_code')->whereIn('id', explode(',', $p->hs_code_id))->get())->pluck('hs_code')->all();
                $p->hs_code = rtrim(implode(', ', $hs_codes), ',');
            }
            if ($export->size_group_status == 1) {
                $p->size_group = isset($size_group[$p->id]) ? $size_group[$p->id] : [];
                $p->size_total_qty = count($p->size_group) > 0 ? collect($p->size_group)->values()->sum() : 0;
                $p->inv_value = number_format($p->size_total_qty * $p->unit_price, 2, '.', '');
                if (count($p->size_group) > 0) {
                    $p->size_group = collect($p->size_group)->map(function ($q, $k) {
                        $size = (object) [];
                        $size->group_name = $k;
                        $size->size = $q;
                        return $size;
                    })->values()->all();
                }
            }
            return $p;
        });

        $hs_code = collect($export_po)
            ->pluck('hs_code')
            ->unique()
            ->filter()
            ->all();
        $order_code = collect($export_po)
            ->pluck('po_no')
            ->unique()
            ->filter()
            ->all();

        $po_garment_description = collect($export_po)
            ->pluck('garment_description')
            ->unique()
            ->filter()
            ->all();
        $po_fabric_description = collect($export_po)
            ->pluck('fabric_description')
            ->unique()
            ->filter()
            ->all();
        $po_stl_no = collect($export_po)
            ->pluck('stl_no')
            ->unique()
            ->filter()
            ->all();

        $export->po_garment_description = $po_garment_description;
        $export->po_fabric_description = $po_fabric_description;
        $export->po_stl_no = $po_stl_no;

        if ($export->mr_buyer_b_id == 49 && $export->country_id == 155) {
            $hs_code = collect($export_po)->map(function ($q) {
                $hs_code = (object) [];
                $hs_code->hs_code = substr($q->hs_code, 0, 4);
                return $hs_code;
            })
                ->pluck('hs_code')
                ->unique()
                ->filter()
                ->all();
            $export->hs_code = count($hs_code) > 2 ? rtrim(implode(", ", $hs_code), ',') : rtrim(implode(" & ", $hs_code), '&');
        } else {
            if (count($hs_code) > 0) {
                $export->hs_code = rtrim(implode(", ", $hs_code), ',');
            } else {
                $export->hs_code = '';
            }
        }
        $dec_hs_code = collect([]);

        foreach ($export_po as $key => $value) {
            $dec_hs_code = collect($dec_hs_code)->merge(explode(', ',$value->hs_code));
        }

        $declaration_hscode = collect($dec_hs_code)->unique()
        ->filter()->map(function ($q) {
            return substr($q, 0, 4);
        })->unique()->all();

        $export->declaration_hscode = count($declaration_hscode) > 2 ? rtrim(implode(", ", $declaration_hscode), ',') : rtrim(implode(" & ", $declaration_hscode), '&');
        if (count($order_code) > 0) {
            $export->order_code = str_replace('-', '/', rtrim(implode(", ", $order_code), ','));
        } else {
            $export->order_code = '';
        }

        $export->total_ctn_qty = collect($export_po)->sum('carton_qty');
        $export->total_cbm = collect($export_po)->sum('cbm');
        $export->total_gross_weight = collect($export_po)->sum('gross_weight');
        $export->total_net_weight = collect($export_po)->sum('net_weight');
        $export->total_net_net_weight = collect($export_po)->sum('net_net_weight');
        if ($export->size_group_status == 1 && $export->mr_buyer_b_id == 47) {
            $export->total_size_qty = (int) collect($export_po)->sum('size_total_qty');
            $export->total_invoice_value = number_format(collect($export_po)->sum('inv_value'), 2, '.', '');
            $export->total_size_dzn_qty = number_format($export->total_size_qty / 12, 2, '.', '');
        }
        $export->po_info = $export_po;
        $export->total_invoice_value = number_format($export->total_invoice_value,2,'.','');
        $export->total_invoice_value_in_words = convert_number_to_words($export->total_invoice_value, $export->currency_name ? $export->currency_name : 'USD') . ' ONLY';
        $export->custom_total = number_format(collect($export_po)->sum('custom_total'), 2, '.', '');
        $export->custom_total_invoice_value_in_words = $export->custom_total > 0 ? convert_number_to_words($export->custom_total, $export->currency_name ? $export->currency_name : 'USD') . ' ONLY' : '';

        $export->carton_measurement = '';
        $carton_size = collect($export_po)
            ->pluck('carton_size')
            ->unique()
            ->all();
        if (count($carton_size) > 0) {
            $export->carton_measurement = rtrim(implode(", ", $carton_size), ',');
            $ctn_measurement = "";
            foreach ($carton_size as $ctn) {
                $ctn_measurement .= $ctn . " INCH<br>";
            }
            $export->ctn_measurement = rtrim($ctn_measurement, '<br>');
        }
        $extensions = ['.pdf', '.docx', '.doc', '.csv', '.xls', '.xlsx', '.jpg', '.jpeg', '.png', '.svg', '.webp'];
        $files = collect(DB::table('mbmcomm.cm_upload_files')->where([
            'subject_id' => $id,
            'subject_type' => 'export_master',
        ])->get())->map(function ($q) use ($extensions) {
            foreach ($extensions as $extension) {
                if (strpos(strtolower($q->file), $extension) !== false) {
                    $q->extension = $extension;
                    if ($extension == '.pdf') {
                        $q->icon = '<i class="fa fa-file-pdf-o text-danger fa-3x"></i>';
                    } elseif ($extension == '.docx' || $extension == '.doc') {
                        $q->icon = '<i class="fa fa-file-word-o text-primary fa-3x"></i>';
                    } elseif ($extension == '.csv' || $extension == '.xls' || $extension == '.xlsx') {
                        $q->icon = '<i class="fa fa-file-excel-o text-success fa-3x"></i>';
                    } else {
                        $q->icon = '<i class="fa fa-file-image-o fa-3x"></i>';
                    }
                }
                $q->file_name = $q->name;
                $q->file_path = url('/') . '/storage' . '/' . $q->file;
            }
            return $q;
        })->all();

        $pr_po_packings = DB::table('mbm_production.pr_po_packing')->whereIn('export_child_po_info_id', $export_child_po_ids)->get();

        $pr_po_packing_no = !$pr_po_packings->isEmpty() ? collect($pr_po_packings)->pluck('packing_no')->unique()->all() : [];
        $total_packing_files = count($pr_po_packing_no) > 0 ? DB::table('mbm_production.pr_po_file')->whereIn('packing_no', $pr_po_packing_no)->count() : 0;
        $packaging_files = new stdClass;
        $packaging_files->icon = "<i class='fa fa-file-archive-o text-success fa-3x'></i>";
        $packaging_files->file_name = "Packaging";
        $packaging_files->file_path = "";
        $packaging_files->total_files = $total_packing_files;

        if ($packaging_files->total_files > 0) {
            $export->files = collect($files)->merge([$packaging_files])->all();
        } else {
            $export->files = $files;
        }

        if($export->mr_buyer_b_id == 44)
        {
            $export->brand = DB::table('mr_style as s')->join('mr_brand as b','s.mr_brand_br_id','b.br_id')->where('stl_id',collect($exp_po)->first()->stl_id)->value('b.br_name');
            if (empty($export->pci_details) || $export->pci_details == '') {
                $pci_details = [];
                $pci_details['details'] = [];
                $pci_details['total_ctn_qty'] = $export->total_ctn_qty;
                $pci_details['currency'] = [
                    'name' => $export->currency_name,
                    'symbol' => $export->currency_symbol,
                ];

                $pci_details['details'] = collect($export->po_info)->map(function ($po) {
                    return [
                        'buyer_contract' => $po->buyer_contract,
                        'sl_no' => $po->sl_no,
                        'lot_no' => $po->lot_no,
                        'po_no' => $po->po_no,
                        'garment_description' => $po->garment_description,
                        'hs_code' => $po->hs_code,
                        'co' => 'Bangladesh',
                        'inv_qty' => $po->inv_qty,
                        'unit_price' => $po->unit_price,
                        'value' => $po->value,
                        'details' => [
                            'garment_description' => '',
                            'hs_code' => '',
                            'unit_price' => '',
                            'value' => '',
                        ]
                    ];
                });

                $export->pci_details = $pci_details;
            } else {
                $export->pci_details = unserialize($export->pci_details);
            }
        }

        return response()->json($export);
    }

    public function weight_list_report(int $id)
    {
        $export = ExportMaster::export_info($id);
        $export_po_ids = DB::table('mbmcomm.export_child_po_info')
            ->where('export_master_id', $id)
            ->pluck('mr_purchase_order_id as po_id')->toArray();

        $packing_data = collect([]);

        $packing_list = DB::table('mbmcomm.export_child_po_info as c')
                ->join('mr_purchase_order as d', 'c.mr_purchase_order_id', 'd.po_id')
                ->join('mbm_production.pr_po_packing as ps','c.mr_purchase_order_id', 'ps.po_id')
                ->join('mr_country as cnt', 'd.po_delivery_country', 'cnt.cnt_id')
                ->join('mr_product_size as s', 'ps.mr_product_size_id', 's.id')
                ->select('c.id','d.clr_id',
                    DB::raw("CASE WHEN cnt.cnt_code = 'ITALY' THEN 'OVS-IT'
                    WHEN cnt.cnt_code = 'WARM' THEN 'OVS-W'
                    WHEN cnt.cnt_code = 'COLD' THEN 'OVS-C'
                    WHEN (cnt.cnt_code = 'ZALANDO' OR cnt.cnt_code = 'E-COMM ZALANDO,') THEN 'OVS-EZ'
                    WHEN cnt.cnt_code = 'MIDDLE EAST' THEN 'OVS-ME'
                    WHEN cnt.cnt_code = 'SOUTH EAST ASIA' THEN 'OVS-SA'
                    WHEN cnt.cnt_code = 'UPIM' THEN 'UPIM'
                    WHEN cnt.cnt_code = 'USA' THEN 'OVS-USA'
                    WHEN cnt.cnt_code = 'India' THEN 'OVS-IN'
                    WHEN (cnt.cnt_code = 'Mexico' OR cnt.cnt_code = 'MESSICO') THEN 'OVS-MX'
                    END AS headline"),
                    DB::raw("REPLACE(d.po_no,'.','') as po_no"),'d.po_id',
                    DB::raw("CONCAT(REPLACE(d.po_no,'.',''),' ',(CASE WHEN cnt.cnt_code = 'ITALY' THEN 'OVS-IT'
                    WHEN cnt.cnt_code = 'WARM' THEN 'OVS-W'
                    WHEN cnt.cnt_code = 'COLD' THEN 'OVS-C'
                    WHEN (cnt.cnt_code = 'ZALANDO' OR cnt.cnt_code = 'E-COMM ZALANDO,') THEN 'OVS-EZ'
                    WHEN cnt.cnt_code = 'MIDDLE EAST' THEN 'OVS-ME'
                    WHEN cnt.cnt_code = 'SOUTH EAST ASIA' THEN 'OVS-SA'
                    WHEN cnt.cnt_code = 'UPIM' THEN 'UPIM'
                    WHEN cnt.cnt_code = 'USA' THEN 'OVS-USA'
                    WHEN cnt.cnt_code = 'India' THEN 'OVS-IN'
                    WHEN (cnt.cnt_code = 'Mexico' OR cnt.cnt_code = 'MESSICO') THEN 'OVS-MX'
                    END)) as style"),
                    'ps.packing_qty as qty',
                    'c.unit_price',
                    'c.fabric_description',
                    DB::raw("CONCAT(ps.gender,' ',c.garment_description) as garment_description"),
                    // DB::raw("(SELECT IFNULL(SUM(pp.kits),0) FROM mbm_production.pr_po_packing as pp WHERE pp.po_id = c.mr_purchase_order_id) as total_po_kits"),
                    'ps.carton_qty','ps.carton',
                    'ps.invoice_net_weight as net_weight',
                    'ps.invoice_gross_weight as gross_weight',
                    'ps.invoice_cbm as cbm',
                    'ps.gender',
                    // 'ps.kits',
                    DB::raw("CASE WHEN ps.gender = 'BABIES' THEN '0'
                    WHEN ps.gender = 'BOYS' THEN '1'
                    WHEN ps.gender = 'GENTS' THEN '1'
                    WHEN ps.gender = 'MEN' THEN '1'
                    WHEN ps.gender = 'LADIES' THEN '2'
                    WHEN ps.gender = 'GIRLS' THEN '2'
                    WHEN ps.gender = 'WOMEN' THEN '2'
                    END AS gender_sorting"),
                    DB::raw("CASE WHEN cnt.cnt_code = 'ITALY' THEN '0'
                    WHEN cnt.cnt_code = 'WARM' THEN '1'
                    WHEN cnt.cnt_code = 'COLD' THEN '2'
                    WHEN (cnt.cnt_code = 'ZALANDO' OR cnt.cnt_code = 'E-COMM ZALANDO,') THEN '3'
                    WHEN cnt.cnt_code = 'MIDDLE EAST' THEN '4'
                    WHEN cnt.cnt_code = 'SOUTH EAST ASIA' THEN '5'
                    WHEN cnt.cnt_code = 'UPIM' THEN '6'
                    WHEN cnt.cnt_code = 'USA' THEN '7'
                    WHEN (cnt.cnt_code = 'Mexico' OR cnt.cnt_code = 'MESSICO') THEN '8'
                    WHEN cnt.cnt_code = 'India' THEN '9'
                    END AS headline_sorting"),'s.mr_product_pallete_name as size'
                )
                ->whereIn('c.mr_purchase_order_id', $export_po_ids)
                ->orderBy('c.id', 'asc')
                ->get();
                // )->map(function($q){
                //     $q->carton_qty = ($q->carton_qty/$q->total_po_kits) * $q->kits;
                //     $q->net_weight = ($q->net_weight/$q->total_po_kits) * $q->kits;
                //     $q->gross_weight = ($q->gross_weight/$q->total_po_kits) * $q->kits;
                //     $q->cbm = ($q->cbm/$q->total_po_kits) * $q->kits;
                //     return $q;
                // })->values();


        $pack_sizes = collect([]);

        if (!$packing_list->isEmpty()) {
            $pack_sizes = collect($packing_list)->groupBy('po_no');
            $packing_data = collect($packing_list)->sortBy('headline_sorting')->groupBy('po_no')->map(function ($p,$po_no) use ($pack_sizes,$export) {
                $packing_list = (object) [];
                $psize = isset($pack_sizes[$po_no]) ? $pack_sizes[$po_no] : [];
                $sizes = count($psize) > 0 ? collect($psize)->sortBy('size')->pluck('size')->unique()->values()->all() : [];
                sort($sizes,SORT_NUMERIC);
                $packing_list->sizes = $sizes;
                $packing_list->sizes_count = count($sizes);
                $heading = collect($p)->groupBy('headline')->map(function ($h,$hl) use ($psize, $sizes,$export) {

                    $headline = (object) [];
                    $headline->title = $hl;
                    if(date('Y-m-d',strtotime($export->invoice_date)) <= '2024-01-25')
                    {
                        $headline->carton = round(collect($psize)->where('headline', $hl)->sum('carton_qty'));
                    }else{
                        $headline->carton = collect($psize)->where('headline', $hl)->groupBy('gender')->map(function($q){
                            return ['carton_qty' => collect($q)->where('carton','>',0)->count() > 0 ? collect($q)->where('carton','>',0)->pluck('carton','clr_id')->filter()->sum()  : 0];
                        })->sum('carton_qty');
                    }

                    $headline->qty = collect($psize)->where('headline', $hl)->sum('qty');

                    $headline->sizes = [];
                    foreach ($sizes as $size) {
                        $psize_qty = collect($psize)->where('headline', $hl)->where('size', $size)->sum('qty');
                        $headline->sizes[] = [
                            'size' => $size,
                            'qty' => $psize_qty,
                        ];
                    }
                    $headline->sizes_count = count($headline->sizes);
                    $headline->gender_list = collect($psize)
                        ->where('headline', $hl)->sortBy('gender_sorting')->groupBy('gender')->map(function ($s, $sk) use ($export){
                            $style_data = collect($s)->groupBy('id')->map(function($g){
                                $gdata = collect($g)->first();
                                return (object)[
                                    'cbm' => $gdata->cbm,
                                    'gross_weight' => $gdata->gross_weight,
                                    'net_weight' => $gdata->net_weight,
                                ];
                            })->values();
                            $d = (object) [];
                            $d->gender = $sk;
                            $d->qty = collect($s)->sum('qty');
                            if(date('Y-m-d',strtotime($export->invoice_date)) <= '2024-01-25')
                            {
                                $d->carton = round(collect($s)->sum('carton_qty'));
                            }else{
                                $d->carton = collect($s)->where('carton','>',0)->count() > 0 ? collect($s)->where('carton','>',0)->pluck('carton','clr_id')->filter()->sum() : 0;
                            }

                            $d->net_weight    = $style_data->sum('net_weight');
                            $d->gross_weight  = $style_data->sum('gross_weight');
                            $d->cbm           = $style_data->sum('cbm');
                            $sizes = collect($s)->pluck('size')->unique()->map(function ($size) {
                                return preg_split("/(\/| \?|=|X|x|-)/", $size)[0];
                            })->values()->all();
                            if (count($sizes) > 1) {
                                $d->size_range = min($sizes) . '-' . max($sizes);
                            } else {
                                $d->size_range = min($sizes);
                            }
                            return $d;
                        })->values();
                    $headline->net_weight = collect($headline->gender_list)->sum('net_weight');
                    $headline->gross_weight = collect($headline->gender_list)->sum('gross_weight');
                    $headline->cbm = collect($headline->gender_list)->sum('cbm');
                    $headline->rowspan = collect($headline->gender_list)->count();
                    return $headline;
                })->values();
                $packing_list->headlines = $heading;
                $packing_list->rowspan = collect($heading)->sum('rowspan');
                $packing_list->columns = collect($heading)->max('sizes_count');
                $packing_list->column_difference = $packing_list->columns - $packing_list->sizes_count;
                $packing_list->total_column = $packing_list->column_difference + $packing_list->sizes_count;
                $packing_list->po_no = collect($p)->first()->po_no;
                $packing_list->carton = collect($heading)->sum('carton');
                $packing_list->qty = collect($heading)->sum('qty');
                $packing_list->net_weight = collect($heading)->sum('net_weight');
                $packing_list->gross_weight = collect($heading)->sum('gross_weight');
                $packing_list->cbm = collect($heading)->sum('cbm');
                return $packing_list;
            })->values();

            $export->packing_data = $packing_data;
            $export->packing_data_length = count($packing_data);
            $export->total_column = collect($packing_data)->max('total_column');
            $export->carton = collect($packing_data)->sum('carton');
            $export->qty = collect($packing_data)->sum('qty');
            $export->net_weight = collect($packing_data)->sum('net_weight');
            $export->gross_weight = collect($packing_data)->sum('gross_weight');
            $export->cbm = collect($packing_data)->sum('cbm');
        }

        return response()->json($export);
    }

    public function loding_advice(int $id)
    {
        $export = ExportMaster::export_info($id);

        if (empty($export->address)) {
            $buyer_address = DB::table('buyer_addresses')->where('mr_buyer_id', $export->mr_buyer_b_id)->orderBy('id', 'asc')->first();
            if ($buyer_address) {
                $export->address = $buyer_address->address;
            }
        }

        $export->contianer = DB::table('mbmcomm.export_child_container')
            ->where('export_master_id', $id)
            ->first();

        $notify_party_contact_id = $export->notify_party_contact_id ? explode(",", $export->notify_party_contact_id) : [];

        $notify_party_contacts = DB::table('mr_notify_party_contacts as a')
            ->whereIn('id', $notify_party_contact_id)
            ->get();
        $export->notify_party_contacts = $notify_party_contacts;
        $export->total_notify_party_contacts = count($notify_party_contact_id);
        $export->total_notify_party_contacts_row = "Odd";
        if (count($notify_party_contact_id) > 0) {
            if (count($notify_party_contact_id) % 2 == 0) {
                $export->total_notify_party_contacts_row = "Even";
            } else {
                $export->total_notify_party_contacts_row = "Odd";
            }
        }

        $decleration = DB::table('mbmcomm.cm_declaration')
            ->where(['buyer_id' => $export->mr_buyer_b_id, 'country_id' => $export->country_id])
            ->first();
        $export->decleration = false;
        if ($decleration) {

            $decleration_data = DB::table('mbmcomm.cm_unit_setup')
                ->select('rex_no', DB::raw('DATE_FORMAT(rex_date,"%d-%m-%Y") as rex_date'))
                ->where(['unit_id' => $export->hr_unit_id])
                ->first();
            if ($decleration_data) {
                $export->decleration = true;
                $export->decleration_data = $decleration_data;
            }
        }else{
            $export->decleration_data = (Object)[
                'rex_no' => '',
                'rex_date' => '',
            ];
        }

        $exp_po = DB::table('mbmcomm.export_child_po_info as a')
            ->leftJoin('mr_order_entry as b', 'a.mr_order_entry_order_id', '=', 'b.order_id')
            ->leftJoin('mr_style as c', 'b.mr_style_stl_id', '=', 'c.stl_id')
            ->leftJoin('mr_purchase_order as d', 'a.mr_purchase_order_id', '=', 'd.po_id')
            ->leftJoin('mr_material_color as m', 'd.clr_id', '=', 'm.clr_id')
            ->select(
                'a.id',
                'a.mr_purchase_order_id as po_id',
                'd.po_no',
                'b.order_code',
                'c.stl_no',
                'a.cat_no',
                'a.inv_qty',
                'a.unit_price',
                'a.cbm',
                'a.gross_weight',
                'a.net_weight',
                'a.net_net_weight',
                'a.carton_qty',
                'a.value',
                'd.carton_size',
                'a.hs_code_id',
                'a.fabric_description',
                'a.garment_description',
                'm.clr_name as pc9',
                'm.clr_code',
                'd.mr_order_entry_order_id as order_id',
                'c.stl_description'
            )
            ->where('a.export_master_id', $id)
            ->get();


        $order_ids = collect($exp_po)->pluck('order_id')->unique()->all();

        $suppliers = DB::table('cm_pi_details as pid')
            ->leftJoin('mbmcomm.btb_child_pi as btb_pi', 'pid.pi_id', 'btb_pi.cm_pi_master_id')
            ->leftJoin('mbmcomm.btb_master as btb', 'btb_pi.btb_master_id', 'btb.id')
            ->leftJoin('mr_supplier as s', 'btb.mr_supplier_id', 's.sup_id')
            ->where('btb.mr_cat_id', 'LIKE', "%1%")
            ->whereIn('pid.order_id', $order_ids)
            ->select('s.sup_name', 's.sup_id')
            ->groupBy('s.sup_id')
            ->distinct()
            ->get();

        $export->supplier_info = "";

        if (!$suppliers->isEmpty()) {
            $supplier_address = DB::table('mr_supplier_address')->whereIn('mr_supplier_id', collect($suppliers)->pluck('sup_id')->all())->get();

            $supplierInfo = collect($suppliers)->map(function ($q) use ($supplier_address) {
                $sup_address = collect($supplier_address)->where('mr_supplier_id', $q->sup_id)->first();
                $q->address = $sup_address ? $sup_address->address : "";
                $q->supplier = $q->sup_name . ' ' . $q->address;
                return $q;
            });

            $export->supplier_info .= collect($supplierInfo)->count() > 0 ? collect($supplierInfo)->first()->supplier : "";
            // $export->supplier_info .= rtrim(implode(', ',collect($supplierInfo)->pluck('supplier')->all()),',');
        }

        $export_po_ids = collect($exp_po)->pluck('po_id')->all();

        $packing_data = collect([]);
        $cat_no = collect($exp_po)->pluck('cat_no')->unique()->all();
        $export->cat_no = count($cat_no) > 0 ? rtrim(implode(", ", $cat_no), ',') : "";
        $export->packing_hs_code = "";


        $packing_list = DB::table('mbmcomm.export_child_po_info as c')
                ->join('mr_purchase_order as d', 'c.mr_purchase_order_id', 'd.po_id')
                ->join('mbm_production.pr_po_packing as ps','c.mr_purchase_order_id', 'ps.po_id')
                ->join('mr_country as cnt', 'd.po_delivery_country', 'cnt.cnt_id')
                ->select(
                    DB::raw("CASE WHEN cnt.cnt_code = 'ITALY' THEN 'OVS-IT'
                    WHEN cnt.cnt_code = 'WARM' THEN 'OVS-W'
                    WHEN cnt.cnt_code = 'COLD' THEN 'OVS-C'
                    WHEN (cnt.cnt_code = 'ZALANDO' OR cnt.cnt_code = 'E-COMM ZALANDO,') THEN 'OVS-EZ'
                    WHEN cnt.cnt_code = 'MIDDLE EAST' THEN 'OVS-ME'
                    WHEN cnt.cnt_code = 'SOUTH EAST ASIA' THEN 'OVS-SA'
                    WHEN cnt.cnt_code = 'UPIM' THEN 'UPIM'
                    WHEN cnt.cnt_code = 'USA' THEN 'OVS-USA'
                    END AS headline"),
                    'd.po_no',
                    DB::raw("CONCAT(d.po_no,' ',(CASE WHEN cnt.cnt_code = 'ITALY' THEN 'OVS-IT'
                    WHEN cnt.cnt_code = 'WARM' THEN 'OVS-W'
                    WHEN cnt.cnt_code = 'COLD' THEN 'OVS-C'
                    WHEN (cnt.cnt_code = 'ZALANDO' OR cnt.cnt_code = 'E-COMM ZALANDO,') THEN 'OVS-EZ'
                    WHEN cnt.cnt_code = 'MIDDLE EAST' THEN 'OVS-ME'
                    WHEN cnt.cnt_code = 'SOUTH EAST ASIA' THEN 'OVS-SA'
                    WHEN cnt.cnt_code = 'UPIM' THEN 'UPIM'
                    WHEN cnt.cnt_code = 'USA' THEN 'OVS-USA'
                    END)) as style"),

                    'c.fabric_description',
                    'c.garment_description',
                    'ps.gender',
                    DB::raw("CASE WHEN ps.gender = 'BABIES' THEN '0'
                    WHEN ps.gender = 'BOYS' THEN '1'
                    WHEN ps.gender = 'GENTS' THEN '1'
                    WHEN ps.gender = 'MEN' THEN '1'
                    WHEN ps.gender = 'LADIES' THEN '2'
                    WHEN ps.gender = 'GIRLS' THEN '2'
                    WHEN ps.gender = 'WOMEN' THEN '2'
                    END AS gender_sorting"),
                    DB::raw("CASE WHEN cnt.cnt_code = 'ITALY' THEN '0'
                    WHEN cnt.cnt_code = 'WARM' THEN '1'
                    WHEN cnt.cnt_code = 'COLD' THEN '2'
                    WHEN (cnt.cnt_code = 'ZALANDO' OR cnt.cnt_code = 'E-COMM ZALANDO,') THEN '3'
                    WHEN cnt.cnt_code = 'MIDDLE EAST' THEN '4'
                    WHEN cnt.cnt_code = 'SOUTH EAST ASIA' THEN '5'
                    WHEN cnt.cnt_code = 'UPIM' THEN '6'
                    WHEN cnt.cnt_code = 'USA' THEN '7'
                    END AS headline_sorting")
                )
                ->whereIn('c.mr_purchase_order_id', $export_po_ids)
                ->orderBy('c.id', 'asc')
                ->get();
        $headings = collect([]);
        foreach (collect($packing_list)->sortBy('headline_sorting')->groupBy('po_no') as $value) {
            $headings = collect($headings)->merge(collect($value)->pluck('style')->unique()->values()->all());
        }

        $export->packing_heading  = $headings;
        $export->garment_description  = collect($packing_list)->sortBy('headline_sorting')->sortBy('gender_sorting')->pluck('garment_description')->unique()->filter()->values()->all();
        // $export->gdescription = rtrim(implode(', ',$export->garment_description),', ');
        $export->fabric_description  = collect($packing_list)->sortBy('headline_sorting')->sortBy('gender_sorting')->pluck('fabric_description')->unique()->filter()->values()->all();
        // $export->fdescription = rtrim(implode(', ',$export->fabric_description),', ');
        $export->total_ctn_qty = collect($exp_po)->sum('carton_qty');
        $export->total_cbm = collect($exp_po)->sum('cbm');
        $export->total_gross_weight = collect($exp_po)->sum('gross_weight');
        $export->total_net_weight = collect($exp_po)->sum('net_weight');
        $export->total_net_net_weight = collect($exp_po)->sum('net_net_weight');

        $export->total_invoice_value_in_words = convert_number_to_words($export->total_invoice_value, $export->currency_name ? $export->currency_name : 'USD');

        $export->loding_advice_file = CmUploadFile::where('subject_id', $id)->first();

        return response()->json($export);
    }

    public function download_invoice(int $id, string $type, Request $request)
    {
        try {
            $export = ExportMaster::export_info($id);
            $export->shipping_mode_name = str_replace(['/Ship', 'Land/'], ['', ''], $export->shipping_mode_name);
            if (empty($export->address)) {
                $buyer_address = DB::table('buyer_addresses')->where('mr_buyer_id', $export->mr_buyer_b_id)->orderBy('id', 'asc')->first();
                if ($buyer_address) {
                    $export->address = $buyer_address->address;
                }
            }
            $bank_coa = DB::table('bank_coa')->where(['bank_id'=>$export->lc_open_bank_id,'unit_id'=>$export->hr_unit_id])->first();
            $export->lc_bank_branch_swift_code = $bank_coa ? $bank_coa->swift_code : '';
            $export->lc_bank_branch_acc_no = $bank_coa ? $bank_coa->acc_no : '';
            $notify_party_contact_id = $export->notify_party_contact_id ? explode(",", $export->notify_party_contact_id) : [];

            $notify_party_contacts = DB::table('mr_notify_party_contacts as a')
                ->whereIn('id', $notify_party_contact_id)
                ->get();
            $export->notify_party_contacts = $notify_party_contacts;
            $export->total_notify_party_contacts = count($notify_party_contact_id);
            $export->total_notify_party_contacts_row = "Odd";
            if (count($notify_party_contact_id) > 0) {
                if (count($notify_party_contact_id) % 2 == 0) {
                    $export->total_notify_party_contacts_row = "Even";
                } else {
                    $export->total_notify_party_contacts_row = "Odd";
                }
            }
            $size_group = [];
            if ($export->size_group_status == 1 && $export->mr_buyer_b_id == 47) {
                $export_child_po_size_groups = DB::table('mbmcomm.export_child_po_size_group')->where('export_master_id', $id)->orderBy('id', 'asc')->get();
                if (!$export_child_po_size_groups->isEmpty()) {
                    $size_group = collect($export_child_po_size_groups)->groupBy('export_child_po_id')->map(function ($q, $key) {
                        $size_group = (object) [];
                        $size_group = collect($q)->groupBy('group_name')->map(function ($s) {
                            $po_id = collect($s)->first()->po_id;
                            $exp_child_po_id = collect($s)->first()->export_child_po_id;
                            $sizes = collect($s)->pluck('mr_product_size_id')->all();

                            $qty = DB::table('mbm_production.pr_po_packing')->where(['po_id' => $po_id, 'export_child_po_info_id' => $exp_child_po_id])->whereIn('mr_product_size_id', $sizes)->sum('packing_qty');

                            if ($qty <= 0) {
                                $qty = DB::table('mr_po_size_qty')->where(['po_id' => $po_id])->whereIn('mr_product_size_id', $sizes)->sum('qty');
                            }
                            return $qty;
                        })->all();
                        return $size_group;
                    })->all();
                } else {
                    $size_group = [];
                }
            }

            if ($export->mr_buyer_b_id == 49) {
                $buyer_bank = DB::table('buyer_bank_accounts')->where([['mr_buyer_id', $export->mr_buyer_b_id], ['bank_id', $export->lc_open_bank_id]])->first();
                $export->lean_bank_acc_no = $buyer_bank ? $buyer_bank->account_no : '';
                $export->lean_bank_swift_code = $buyer_bank ? $buyer_bank->swift_code : '';
            }

            $decleration = DB::table('mbmcomm.cm_declaration')
                ->where(['buyer_id' => $export->mr_buyer_b_id, 'country_id' => $export->country_id])
                ->first();

            $export->decleration = false;
            if ($decleration) {

                $decleration_data = DB::table('mbmcomm.cm_unit_setup')
                    ->select('rex_no', DB::raw('DATE_FORMAT(rex_date,"%d-%m-%Y") as rex_date'))
                    ->where(['unit_id' => $export->hr_unit_id])
                    ->first();
                if ($decleration_data) {
                    $export->decleration = true;
                    $export->decleration_data = $decleration_data;
                }
            }

            $exp_po = DB::table('mbmcomm.export_child_po_info as a')
                ->join('mr_order_entry as b', 'a.mr_order_entry_order_id', '=', 'b.order_id')
                ->join('mr_style as c', 'b.mr_style_stl_id', '=', 'c.stl_id')
                ->join('mr_purchase_order as d', 'a.mr_purchase_order_id', '=', 'd.po_id')
                ->leftJoin('mr_material_color as m', 'd.clr_id', '=', 'm.clr_id')
                ->select(
                    'a.id',
                    'a.mr_purchase_order_id as po_id',DB::raw("(CASE WHEN d.hanger_status = 1 THEN 'Yes' ELSE 'No' END) as hanger_status"),
                    'd.po_no',
                    'b.order_code',
                    'c.stl_no','c.stl_id',
                    'a.cat_no',
                    'a.inv_qty',
                    'a.unit_price',
                    'a.cbm',
                    'a.gross_weight',
                    'a.net_weight',
                    'a.net_net_weight',
                    'a.carton_qty',
                    'a.value',
                    'd.carton_size',
                    'a.hs_code_id',
                    'a.fabric_description',
                    'a.garment_description',DB::raw("REPLACE(d.remarks,'_','/') as job_no"),
                    DB::raw("(CASE WHEN d.po_type= 'regular' THEN m.clr_name ELSE d.remarks END) as pc9"),
                    'd.buyer_contract',
                    'a.sl_no',
                    'a.lot_no',
                    'a.tc_status',
                    DB::raw("CONCAT(d.po_no,'_',c.stl_no) as po_style"),
                    'a.mr_order_entry_order_id','a.delivery_id','a.material_group','a.inr',DB::raw("REPLACE(FORMAT((a.inv_qty * IFNULL(a.inr,0)),2),',','') AS inr_total"),
                    'a.custom_price',DB::raw("REPLACE(FORMAT((a.inv_qty * IFNULL(a.custom_price,0)),2),',','') AS custom_total")
                )
                ->where('a.export_master_id', $id)
                ->orderBy('a.id', 'asc')
                ->get();
            if ($export->mr_buyer_b_id == 49 || $export->mr_buyer_b_id == 157) {
                $order_ids = collect($exp_po)->pluck('mr_order_entry_order_id')->unique()->filter()->all();
                if(count($order_ids) > 0)
                {
                    $export->order_costing = collect(DB::table('mr_order_bom_costing_booking as obm')
                    ->join('mr_article as a','obm.mr_article_id','a.id')
                    ->whereIn('obm.order_id',$order_ids)
                    ->where('obm.mr_material_category_mcat_id',1)
                    ->where('obm.mr_cat_item_id',23)
                    ->select('obm.order_id','a.art_name')
                    ->get())->pluck('art_name','order_id')->unique()->filter()
                    ->all();

                }
            }
            if($export->country_id == 99)
            {
                $export->inr_total = number_format(collect($exp_po)->sum('inr_total'),2,'.',',');
            }
            $export->tc_po = collect($exp_po)->where('tc_status',1)->count();
            if ($export->mr_buyer_b_id == 56) {
                $garment_hs_codes = DB::table('mbmcomm.garment_hs_code')->select('id', 'hs_code')->get();
                $import = DB::table('mbmcomm.import_child_item_details as c')
                    ->leftJoin('mbmcomm.import_master as imp', 'c.import_id', 'imp.id')
                    ->leftJoin('cm_pi_details as pid', 'c.cm_pi_details_id', 'pid.id')
                    ->whereIn('pid.order_id', collect($exp_po)->pluck('mr_order_entry_order_id')->unique()->filter()->all())
                    ->select('imp.delivery', 'pid.mr_cat_item_id', 'pid.mr_cat_item_mcat_id', 'imp.id')
                    ->get()
                    ->groupBy('mr_cat_item_mcat_id');

                $items = [
                    'Fabrics' => $export->ex_factory_date ? date('d/m/Y', strtotime($export->ex_factory_date . ' -65 days')) : "",
                    'Accessories' => $export->ex_factory_date ? date('d/m/Y', strtotime($export->ex_factory_date . ' -45 days')) : "",
                    'Carton' => $export->ex_factory_date ? date('d/m/Y', strtotime($export->ex_factory_date . ' -35 days')) : "",
                ];
                if (!$import->isEmpty()) {
                    foreach ($import as $key => $value) {
                        if ($key == 0) {
                            if (collect($value)->whereNotNull('delivery')->count() > 0) {
                                $items['Fabrics'] = collect($value)->whereNotNull('delivery')->first()->delivery;
                            }
                        }
                        if ($key == 2) {
                            if (collect($value)->whereNotNull('delivery')->count() > 0) {
                                $items['Accessories'] = collect($value)->whereNotNull('delivery')->first()->delivery;
                            }
                        }
                        if ($key == 3) {
                            if (collect($value)->whereNotNull('delivery')->where('mr_cat_item_id', 55)->count() > 0) {
                                $items['Carton'] = collect($value)->whereNotNull('delivery')->where('mr_cat_item_id', 55)->first()->delivery;
                            }
                        }
                    }
                }
                $export->items = $items;
                $export->export_po_list = collect($exp_po)->groupBy('garment_description')->map(function ($exppo, $key) use ($garment_hs_codes) {

                    $data = (object) [];
                    $data->description = $key;
                    $hs_codes = collect($garment_hs_codes)->whereIn('id', collect($exppo)->pluck('hs_code_id')->unique()->all())->pluck('hs_code')->all();
                    $data->hs_code = rtrim(implode(', ', $hs_codes), ',');
                    $data->cat_no = rtrim(implode(', ', collect($exppo)->pluck('cat_no')->unique()->all()), ',');
                    $data->po_list = collect($exppo)->groupBy('po_style')->map(function ($q) {
                        $po = (object) [];
                        $po->po_no = collect($q)->first()->po_no;
                        $po->stl_no = collect($q)->first()->stl_no;
                        $po->qty = collect($q)->sum('inv_qty');
                        $po->ctn_qty = (int) round(collect($q)->sum('carton_qty'));
                        $po->price = collect($q)->first()->unit_price;
                        $po->value = number_format($po->qty * $po->price, 2, '.', '');
                        return $po;
                    })->values();
                    $data->count = count($data->po_list);
                    return $data;
                })->values();
                $export->export_po_count = collect($export->export_po_list)->sum('count');

                $export->size_list = collect($exp_po)->groupBy('carton_size')->map(function ($q, $key) {
                    $size = (object) [];
                    $size->sname = $key;
                    $size->qty = collect($q)->sum('inv_qty');
                    $size->ctn_qty = (int) round(collect($q)->sum('carton_qty'));
                    $size->net_weight = number_format(collect($q)->sum('net_weight'), 2, '.', '');
                    return $size;
                })->values();

                $containers = DB::table('mbmcomm.export_child_container')
                    ->where('export_master_id', $id)
                    ->orderBy('id', 'asc')
                    ->pluck('container_no');

                $export->container = collect($containers)->count() > 0 ? implode(', ', collect($containers)->all()) : "";
            }

            $export_child_po_ids = collect($exp_po)->pluck('id')->all();
            $buyer_contract = collect($exp_po)->pluck('buyer_contract')->all();
            $export->buyer_contract = count($buyer_contract) > 0 ? $buyer_contract[0] : "";
            $packing_data = collect([]);
            $cat_no = collect($exp_po)->pluck('cat_no')->unique()->filter()->all();
            $export->cat_no = count($cat_no) > 0 ? rtrim(implode(", ", $cat_no), ',') : "";

            $export->packing_hs_code = "";
            if ($export->mr_buyer_b_id == 51) {
                $packing_list = collect(DB::table('mbmcomm.export_child_po_info as c')
                    ->join('mr_purchase_order as d', 'c.mr_purchase_order_id', 'd.po_id')
                    ->join('mbm_production.pr_po_packing as ps','c.mr_purchase_order_id', 'ps.po_id')
                    ->join('mr_country as cnt', 'd.po_delivery_country', 'cnt.cnt_id')
                    ->select(
                        DB::raw("CASE WHEN cnt.cnt_code = 'ITALY' THEN 'OVS-IT'
                        WHEN cnt.cnt_code = 'WARM' THEN 'OVS-W'
                        WHEN cnt.cnt_code = 'COLD' THEN 'OVS-C'
                        WHEN cnt.cnt_code = 'ZALANDO' THEN 'OVS-EZ'
                        WHEN cnt.cnt_code = 'MIDDLE EAST' THEN 'OVS-ME'
                        WHEN cnt.cnt_code = 'SOUTH EAST ASIA' THEN 'OVS-SA'
                        WHEN cnt.cnt_code = 'UPIM' THEN 'UPIM'
                        WHEN cnt.cnt_code = 'USA' THEN 'OVS-USA'
                        END AS headline"),
                        'd.po_no',
                        DB::raw("CONCAT(d.po_no,' ',(CASE WHEN cnt.cnt_code = 'ITALY' THEN 'OVS-IT'
                        WHEN cnt.cnt_code = 'WARM' THEN 'OVS-W'
                        WHEN cnt.cnt_code = 'COLD' THEN 'OVS-C'
                        WHEN cnt.cnt_code = 'ZALANDO' THEN 'OVS-EZ'
                        WHEN cnt.cnt_code = 'MIDDLE EAST' THEN 'OVS-ME'
                        WHEN cnt.cnt_code = 'SOUTH EAST ASIA' THEN 'OVS-SA'
                        WHEN cnt.cnt_code = 'UPIM' THEN 'UPIM'
                        WHEN cnt.cnt_code = 'USA' THEN 'OVS-USA'
                        END)) as style"),
                        'ps.packing_qty as qty',
                        'c.unit_price',
                        'c.fabric_description',
                        DB::raw("CONCAT(ps.gender,' ',c.garment_description) as garment_description"),
                        DB::raw("(SELECT IFNULL(SUM(pp.kits),0) FROM mbm_production.pr_po_packing as pp WHERE pp.po_id = c.mr_purchase_order_id) as total_po_kits"),
                        'c.carton_qty',
                        'c.net_weight',
                        'c.gross_weight',
                        'c.cbm',
                        'ps.gender','ps.kits',
                        DB::raw("CASE WHEN ps.gender = 'BABIES' THEN '0'
                        WHEN ps.gender = 'BOYS' THEN '1'
                        WHEN ps.gender = 'GENTS' THEN '1'
                        WHEN ps.gender = 'MEN' THEN '1'
                        WHEN ps.gender = 'LADIES' THEN '2'
                        WHEN ps.gender = 'GIRLS' THEN '2'
                        WHEN ps.gender = 'WOMEN' THEN '2'
                        END AS gender_sorting"),
                        DB::raw("CASE WHEN cnt.cnt_code = 'ITALY' THEN '0'
                        WHEN cnt.cnt_code = 'WARM' THEN '1'
                        WHEN cnt.cnt_code = 'COLD' THEN '2'
                        WHEN cnt.cnt_code = 'ZALANDO' THEN '3'
                        WHEN cnt.cnt_code = 'MIDDLE EAST' THEN '4'
                        WHEN cnt.cnt_code = 'SOUTH EAST ASIA' THEN '5'
                        WHEN cnt.cnt_code = 'UPIM' THEN '6'
                        WHEN cnt.cnt_code = 'USA' THEN '7'
                        END AS headline_sorting")
                    )
                    ->whereIn('c.mr_purchase_order_id', $export_po_ids)
                    ->orderBy('c.id', 'asc')
                    ->get())->map(function($q){
                        $q->carton_qty = ($q->carton_qty/$q->total_po_kits) * $q->kits;
                        $q->net_weight = ($q->net_weight/$q->total_po_kits) * $q->kits;
                        $q->gross_weight = ($q->gross_weight/$q->total_po_kits) * $q->kits;
                        $q->cbm = ($q->cbm/$q->total_po_kits) * $q->kits;
                        return $q;
                    })->values();

                if (!$packing_list->isEmpty()) {
                    $packing_data = collect($packing_list)->sortBy('headline_sorting')->groupBy('po_no')->map(function ($po, $key) {
                        $packing = (object) [];
                        $packing->po_no = $key;
                        $packing->po_head_list = collect($po)->groupBy('style')->map(function ($p, $pk) {
                            $packing_list = (object) [];
                            $packing_list->style = $pk;
                            $packing_list->list = collect($p)->sortBy('gender_sorting')->groupBy('gender')->map(function ($s, $sk) {
                                $d                = (object) [];
                                $d->gender        = $sk;
                                $d->qty           = collect($s)->sum('qty');
                                $d->unit_price    = collect($s)->first()->unit_price;
                                $d->description   = collect($s)->first()->garment_description;
                                $d->composition   = collect($s)->first()->fabric_description;
                                $d->value         = number_format($d->qty * $d->unit_price, 2, '.', '');
                                $d->carton        = round(collect($s)->sum('carton_qty'));
                                $d->net_weight    = collect($s)->sum('net_weight');
                                $d->gross_weight  = collect($s)->sum('gross_weight');
                                $d->cbm           = collect($s)->sum('cbm');
                                return $d;
                            })->values();
                            $packing_list->composition    = collect($packing_list->list)->first()->composition;
                            $packing_list->rowspan        = collect($p)->groupBy('gender')->count();
                            $packing_list->value          = collect($packing_list->list)->sum('value');
                            $packing_list->carton         = collect($packing_list->list)->sum('carton');
                            $packing_list->qty            = collect($packing_list->list)->sum('qty');
                            $packing_list->net_weight     = collect($packing_list->list)->sum('net_weight');
                            $packing_list->gross_weight   = collect($packing_list->list)->sum('gross_weight');
                            $packing_list->cbm            = collect($packing_list->list)->sum('cbm');
                            return $packing_list;
                        })->values();
                        $packing->po_list = collect($po)->sortBy('gender_sorting')->groupBy('gender')->map(function ($p, $pk) {
                            $d = (object) [];
                            $d->gender = $pk;
                            $d->qty = collect($p)->sum('qty');
                            $d->carton = round(collect($p)->sum('carton_qty'));
                            $d->net_weight = collect($p)->sum('net_weight');
                            $d->gross_weight = collect($p)->sum('gross_weight');
                            $d->cbm = collect($p)->sum('cbm');
                            return $d;
                        })->values();
                        $packing->po_head_rowspan = collect($packing->po_head_list)->sum('rowspan');
                        $packing->po_rowspan = collect($packing->po_list)->count();
                        $packing->value = collect($packing->po_head_list)->sum('value');
                        $packing->carton = collect($packing->po_head_list)->sum('carton');
                        $packing->qty = collect($packing->po_head_list)->sum('qty');
                        $packing->net_weight = collect($packing->po_head_list)->sum('net_weight');
                        $packing->gross_weight = collect($packing->po_head_list)->sum('gross_weight');
                        $packing->cbm = collect($packing->po_head_list)->sum('cbm');
                        return $packing;
                    })->values();
                    $export->packing_data = $packing_data;
                    $export->packing_data_rowspan = collect($packing_data)->sum('po_head_rowspan');
                    $export->packing_value = collect($packing_data)->sum('value');
                    $export->packing_carton = collect($packing_data)->sum('carton');
                    $export->packing_qty = collect($packing_data)->sum('qty');
                    $export->packing_net_weight = collect($packing_data)->sum('net_weight');
                    $export->packing_gross_weight = collect($packing_data)->sum('gross_weight');
                    $export->packing_cbm = collect($packing_data)->sum('cbm');
                    $export->total_packing_value_in_words = convert_number_to_words($export->packing_value, $export->currency_name ? $export->currency_name : 'USD') . ' ONLY';
                    $export->packing_data_length = count($packing_data);
                }
            } else {
                $export->packing_data = $packing_data;
                $export->packing_data_length = count($packing_data);
            }

            $export->brand = '';
            if($export->mr_buyer_b_id == 136)
            {
                $export->brand = DB::table('mr_style as s')->join('mr_brand as b','s.mr_brand_br_id','b.br_id')->where('stl_id',collect($exp_po)->first()->stl_id)->value('b.br_name');
            }

            $export_po = collect($exp_po)->map(function ($p) use ($export, $size_group) {
                $p->hs_code = "";
                if ($p->hs_code_id) {
                    $hs_codes = collect(DB::table('mbmcomm.garment_hs_code')->whereIn('id', explode(',', $p->hs_code_id))->get())->pluck('hs_code')->all();
                    $p->hs_code = rtrim(implode(', ', $hs_codes), ',');
                }
                if ($export->size_group_status == 1) {
                    $p->size_group = isset($size_group[$p->id]) ? $size_group[$p->id] : [];
                    $p->size_total_qty = count($p->size_group) > 0 ? collect($p->size_group)->values()->sum() : 0;
                    $p->inv_value = number_format($p->size_total_qty * $p->unit_price, 2, '.', '');
                    if (count($p->size_group) > 0) {
                        $p->size_group = collect($p->size_group)->map(function ($q, $k) {
                            $size = (object) [];
                            $size->group_name = $k;
                            $size->size = $q;
                            return $size;
                        })->values()->all();
                    }
                }
                return $p;
            });

            $hs_code = collect($export_po)
                ->pluck('hs_code')
                ->unique()
                ->filter()
                ->all();
            $order_code = collect($export_po)
                ->pluck('po_no')
                ->unique()
                ->filter()
                ->all();

            $po_garment_description = collect($export_po)
                ->pluck('garment_description')
                ->unique()
                ->filter()
                ->all();
            $po_fabric_description = collect($export_po)
                ->pluck('fabric_description')
                ->unique()
                ->filter()
                ->all();
            $po_stl_no = collect($export_po)
                ->pluck('stl_no')
                ->unique()
                ->filter()
                ->all();

            $export->po_garment_description = $po_garment_description;
            $export->po_fabric_description = $po_fabric_description;
            $export->po_stl_no = $po_stl_no;

            if ($export->mr_buyer_b_id == 49 && $export->country_id == 155) {
                $hs_code = collect($export_po)->map(function ($q) {
                    $hs_code = (object) [];
                    $hs_code->hs_code = substr($q->hs_code, 0, 4);
                    return $hs_code;
                })
                    ->pluck('hs_code')
                    ->unique()
                    ->filter()
                    ->all();
                $export->hs_code = count($hs_code) > 2 ? rtrim(implode(", ", $hs_code), ',') : rtrim(implode(" & ", $hs_code), '&');
            } else {
                if (count($hs_code) > 0) {
                    $export->hs_code = rtrim(implode(", ", $hs_code), ',');
                } else {
                    $export->hs_code = '';
                }
            }
            $dec_hs_code = collect([]);

            foreach ($export_po as $key => $value) {
                $dec_hs_code = collect($dec_hs_code)->merge(explode(', ',$value->hs_code));
            }

            $declaration_hscode = collect($dec_hs_code)->unique()
            ->filter()->map(function ($q) {
                return substr($q, 0, 4);
            })->unique()->all();
            $export->declaration_hscode = count($declaration_hscode) > 2 ? rtrim(implode(", ", $declaration_hscode), ',') : rtrim(implode(" & ", $declaration_hscode), '&');
            if (count($order_code) > 0) {
                $export->order_code = str_replace('-', '/', rtrim(implode(", ", $order_code), ','));
            } else {
                $export->order_code = '';
            }

            $export->total_ctn_qty = collect($export_po)->sum('carton_qty');
            $export->total_cbm = collect($export_po)->sum('cbm');
            $export->total_gross_weight = collect($export_po)->sum('gross_weight');
            $export->total_net_weight = collect($export_po)->sum('net_weight');
            $export->total_net_net_weight = collect($export_po)->sum('net_net_weight');
            if ($export->size_group_status == 1 && $export->mr_buyer_b_id == 47) {
                $export->total_size_qty = (int) collect($export_po)->sum('size_total_qty');
                $export->total_invoice_value = number_format(collect($export_po)->sum('inv_value'), 2, '.', '');
                $export->total_size_dzn_qty = number_format($export->total_size_qty / 12, 2, '.', '');
            }
            $export->po_info = $export_po;
            $export->total_invoice_value_in_words = convert_number_to_words($export->total_invoice_value, $export->currency_name ? $export->currency_name : 'USD') . ' ONLY';
            $export->custom_total = number_format(collect($export_po)->sum('custom_total'), 2, '.', '');
            $export->custom_total_invoice_value_in_words = $export->custom_total > 0 ? convert_number_to_words($export->custom_total, $export->currency_name ? $export->currency_name : 'USD') . ' ONLY' : '';

            $export->carton_measurement = '';
            $carton_size = collect($export_po)
                ->pluck('carton_size')
                ->unique()
                ->all();
            if (count($carton_size) > 0) {
                $export->carton_measurement = rtrim(implode(", ", $carton_size), ',');
                $ctn_measurement = "";
                foreach ($carton_size as $ctn) {
                    $ctn_measurement .= $ctn . " INCH<br>";
                }
                $export->ctn_measurement = rtrim($ctn_measurement, '<br>');
            }
            $export->view_type = $request->view_type;

            if ($type == 'excel') {
                $filename = 'Export-Invoice-' . $export->invoice_no . '.xlsx';
                return Excel::download(new ExportInvoiceExport($export), $filename);
            }
            if ($type == 'pdf') {
                return PDF::loadView('commercial.export.export_data.invoice-pdf', compact('export'))->download('Export-Invoice-' . $export->invoice_no . '.pdf');
            }
        } catch (\Throwable $th) {
            return response()->json($th->getMessage());
        }
    }

    public function po_list(int $type,string $search_text)
    {
        if($type == 2)
        {
            $po = DB::table('mr_purchase_order as po')
            ->join('mr_order_entry as o', 'po.mr_order_entry_order_id', '=', 'o.order_id')
            ->join('mr_style as st', 'o.mr_style_stl_id', '=', 'st.stl_id')
            ->join('mbmcomm.elc as e', 'po.elc_id', '=', 'e.id')
            ->leftjoin('mr_country as c', 'po.po_delivery_country', '=', 'c.cnt_id')
            ->leftJoin('mr_material_color as m','po.clr_id','=','m.clr_id')
            ->where(function($q) use ($search_text){
                $q->where('po.po_no', "LIKE", "%{$search_text}%")->orWhere('st.stl_no', "LIKE", "%{$search_text}%");
            })
            ->where('po.sent_commercial',1)
            // ->where([['po.export_status', '<>',1],['po.sent_commercial',1]])
            ->select('po.po_id', DB::raw("CONCAT(CONCAT(CONCAT(CONCAT(CONCAT(po.po_no,' | ',o.order_code),' | ',st.stl_no),' | ',c.cnt_name),' | ',m.clr_name),' | ',po.po_qty) as po_no"),'e.id as contract_id','o.lsa_status')
            ->orderBy('po.po_id', 'asc')
            ->get();

        }else{
            // $start_time = microtime(true);
            $po = DB::table('mr_purchase_order as po')
            ->join('mr_order_entry as ord', 'po.mr_order_entry_order_id', '=', 'ord.order_id')
            ->join('mr_style as st', 'ord.mr_style_stl_id', '=', 'st.stl_id')
            ->leftjoin('mr_country as c', 'po.po_delivery_country', '=', 'c.cnt_id')
            ->leftJoin('mr_material_color as m','po.clr_id','=','m.clr_id')
            ->where(function($q) use ($search_text){
                $q->where('po.po_no', "LIKE", "%{$search_text}%")->orWhere('st.stl_no', "LIKE", "%{$search_text}%");
            })
            ->where('po.sent_commercial',1)
            // ->where([['po.export_status', '<>',1],['po.sent_commercial',1]])
            ->when($type == 3,function($q){
                $q->where('ord.order_type',5);//5=SMS
            })
            ->select('po.po_id','ord.order_id', DB::raw("CONCAT(CONCAT(CONCAT(CONCAT(CONCAT(po.po_no,' | ',ord.order_code),' | ',st.stl_no),' | ',c.cnt_name),' | ',m.clr_name),' | ',po.po_qty) as po_no"),'ord.lsa_status')
            ->orderBy('po.po_id', 'asc')
            ->get();

            $order_list = collect($po)->pluck('order_id')->chunk(100)->all();
            $sales_contracts = [];
            foreach ($order_list as $key => $orders) {

                $sc_orders = DB::table('cm_sales_contract_order as o')
                ->join('cm_sales_contract_amend as a', function ($join) {
                    $join->on('o.cm_sales_contract_amend_id', '=', 'a.id')
                         ->where('a.id', '=', DB::raw('(SELECT MAX(id) FROM cm_sales_contract_amend WHERE lock_status = 1 AND cm_sales_contract_id = o.cm_sales_contract_id)'));
                })
                ->whereIn('o.mr_order_entry_order_id', $orders)
                ->select('o.mr_order_entry_order_id as order_id','o.cm_sales_contract_id as contract_id','o.cm_sales_contract_amend_id as contract_amend_id')
                ->get();
                $sales_contracts = collect($sales_contracts)->merge($sc_orders);
            }
            $order_sales_contracts = $sales_contracts->keyBy('order_id');

            $sales_contract_amends = DB::table('cm_sales_contract_amend')
            ->select(DB::raw('MAX(id) as contract_amend_id'),'cm_sales_contract_id as contract_id')
            ->where('lock_status', 1)
            ->whereIn('cm_sales_contract_id', collect($order_sales_contracts)->pluck('contract_id')->all())
            ->groupBy('cm_sales_contract_id')->get()->keyBy('contract_id');


            if(collect($po)->count() > 0)
            {
                $po = collect($po)->map(function($q) use ($order_sales_contracts,$sales_contract_amends){
                    $q->contract_id = isset($order_sales_contracts[$q->order_id]) ? $order_sales_contracts[$q->order_id]->contract_id : '';
                    $q->contract_amend_id = isset($order_sales_contracts[$q->order_id]) ? $order_sales_contracts[$q->order_id]->contract_amend_id : '';
                    if($q->contract_id && $q->contract_amend_id)
                    {
                        if($q->contract_amend_id == $sales_contract_amends[$q->contract_id]->contract_amend_id)
                        {
                            return $q;
                        }
                    }

                    return null;
                })->filter()->values()->all();
            }

            //Old Code
            // $po = DB::table('mr_purchase_order as po')
            //     ->join('cm_sales_contract_order as o', 'po.mr_order_entry_order_id', '=', 'o.mr_order_entry_order_id')
            //     ->join('mr_order_entry as ord', 'po.mr_order_entry_order_id', '=', 'ord.order_id')
            //     ->join('mr_style as st', 'ord.mr_style_stl_id', '=', 'st.stl_id')
            //     ->join('cm_sales_contract as sc', 'o.cm_sales_contract_id', '=', 'sc.id')
            //     ->leftjoin('mr_country as c', 'po.po_delivery_country', '=', 'c.cnt_id')
            //     ->leftJoin('mr_material_color as m','po.clr_id','=','m.clr_id')
            //     ->where(function($q) use ($search_text){
            //         $q->where('po.po_no', "LIKE", "%{$search_text}%")->orWhere('st.stl_no', "LIKE", "%{$search_text}%");
            //     })
            //     ->where([['po.export_status', '<>',1],['po.sent_commercial',1]])
            //     ->when($type == 3,function($q){
            //         $q->where('ord.order_type',5);//5=SMS
            //     })
            //     ->select('po.po_id', DB::raw("CONCAT(CONCAT(CONCAT(CONCAT(CONCAT(po.po_no,' | ',ord.order_code),' | ',st.stl_no),' | ',c.cnt_name),' | ',m.clr_name),' | ',po.po_qty) as po_no"),
            //     'o.cm_sales_contract_id as contract_id','o.cm_sales_contract_amend_id')
            //     ->orderBy('po.po_id', 'asc')
            //     ->orderByDesc('o.cm_sales_contract_amend_id')
            //     ->get();

            //     $sales_contracts = DB::table('cm_sales_contract as s')->select("id",
            //     DB::raw("(SELECT a.id FROM cm_sales_contract_amend as a WHERE a.cm_sales_contract_id = s.id ORDER BY a.id DESC LIMIT 1) as cm_sales_contract_amend_id"))
            //     ->whereIn('id',collect($po)->pluck('contract_id')->unique()->all())
            //     ->pluck('cm_sales_contract_amend_id','id');

            // if(collect($po)->count() > 0)
            // {
            //     $po = collect($po)->map(function($q) use ($sales_contracts){
            //         if($q->cm_sales_contract_amend_id == $sales_contracts[$q->contract_id])
            //         {
            //             return $q;
            //         }
            //         return null;
            //     })->filter()->values()->all();
            // }
            // $end_time = microtime(true);
            // $execution_time = ($end_time - $start_time);
            // echo "Execution Time: " . number_format($execution_time, 4) . " seconds";
            // exit;
        }

        return response()->json($po);
    }

    public function invoice_info(int $type,int $contract_id)
    {
        if($type == 2)
        {
            $file_data = DB::table('mbmcomm.elc as cp')
            ->leftjoin('cm_file as f', 'cp.file_id', 'f.id')
            ->leftjoin('hr_unit as u', 'f.hr_unit', 'u.hr_unit_id')
            ->leftjoin('bank as lb', 'cp.lean_bank_id', 'lb.id')
            ->leftjoin('bank as bb', 'cp.buyer_bank_id', 'bb.id')
            ->leftjoin('mr_buyer as byr', 'cp.buyer_id', 'byr.b_id')
            ->where('cp.id', $contract_id)
            ->select('f.id as file_id', 'f.file_no','u.hr_unit_short_name as unit_name','byr.b_id as buyer_id',
             'byr.b_name as buyer_name','lb.bank_name', 'bb.bank_name as buyer_bank_name','cp.id as elc_id','cp.elc_no', 'cp.elc_date')
            ->first();

        }else{
            $file_data = DB::table('cm_sales_contract as sc')
            ->leftjoin('cm_file as f', 'sc.file_no_id', 'f.id')
            ->leftjoin('hr_unit as u', 'f.hr_unit', 'u.hr_unit_id')
            ->leftjoin('bank as b', 'sc.lc_open_bank_id', 'b.id')
            ->leftjoin('bank as bb', 'sc.btb_bank_id', 'bb.id')
            ->leftjoin('mr_buyer as byr', 'sc.mr_buyer_b_id', 'byr.b_id')
            ->where('sc.id', $contract_id)
            ->select('f.id as file_id', 'f.file_no','u.hr_unit_short_name as unit_name','byr.b_id as buyer_id',
             'byr.b_name as buyer_name','b.bank_name', 'bb.bank_name as buyer_bank_name','sc.id as elc_id', DB::raw("COALESCE(sc.ref_contract_no,sc.lc_contract_no) as elc_no"),
              DB::raw("(CASE WHEN sc.lsa_status = 1 THEN sc.apparel_issue_date ELSE sc.contract_issue_date END) as elc_date"),DB::raw("null as contract_pi_id"))
            ->first();
        }
        $invoice = DB::table('mbmcomm.export_master')->where('invoice_no','like',"%{$file_data->unit_name}%")->orderByDesc('id')->first();
        $invoice_no = $file_data->unit_name.'-'.substr($file_data->file_no,2,4).'-'.substr(date('Y'),2,3).'0001';
        if($invoice)
        {
            $year = substr(explode('-',$invoice->invoice_no)[2],0,2);

            if((int) $year == (int) substr(date('Y'),2,3))
            {
                $invoice_no = $file_data->unit_name.'-'.substr($file_data->file_no,2,4).'-'.(explode('-',$invoice->invoice_no)[2]+1);
            }
        }
        $file_data->invoice_no = $invoice_no;
        $file_data->invoice_date = date('Y-m-d');
        $file_data->exp_date = date('Y-m-d');
        return response()->json($file_data);
    }

    public function po_information(int $type,int $contract_id, Request $request)
    {
        $data = new stdClass;
        $export_id = isset($request->export_id) ? $request->export_id : null;
        if($type == 2)
        {
            $file_data = DB::table('mr_purchase_order as po')
                ->leftJoin('mr_order_entry as o', 'po.mr_order_entry_order_id', '=', 'o.order_id')
                ->leftJoin('mbmcomm.elc as e', 'po.elc_id', '=', 'e.id')
                ->leftJoin('mr_style as st', 'o.mr_style_stl_id', '=', 'st.stl_id')
                ->leftJoin('mr_material_color as m','po.clr_id','=','m.clr_id')
                ->leftjoin('mr_country as c', 'po.po_delivery_country', '=', 'c.cnt_id')
                ->leftjoin('mr_buyer as byr', 'o.mr_buyer_b_id', '=', 'byr.b_id')
                ->where([['e.id', $contract_id],['po.sent_commercial',1]])
                // ->where([['e.id', $contract_id], ['po.export_status','<>', 1],['po.sent_commercial',1]])
                ->select(
                    'po.po_id',
                    DB::raw("CASE WHEN o.mr_buyer_b_id = 68 THEN CONCAT(po.po_no,IFNULL(CONCAT(' (', po.others, ')'), '')) ELSE po.po_no END as po_no"),
                     'po.po_ex_fty as fob_date', 'po.selling_fob as upx', 'po.po_qty','po.export_qty','po.export_status',
                    'o.order_id', 'o.order_code', 'po.carton_qty', 'po.carton_size', 'po.cbm', 'po.gross_weight',
                    'po.net_weight', 'po.net_net_weight', 'c.cnt_name','st.stl_id','st.stl_no','m.clr_name',
                    'e.buyer_id as mr_buyer_b_id','po.material_group','po.po_type','byr.apparel_pct',
                    DB::raw("(CASE WHEN po.po_type= 'regular' THEN m.clr_code ELSE po.remarks END) as clr_code"),
                    'po.re_cycle_flag','po.lot_no','o.prod_unit as unit_id','po.po_delivery_country','m.fabric_composition','m.description_of_goods','m.hs_code'
                )
                ->selectRaw("(CASE
                WHEN o.mr_season_se_id >= 178 AND o.mr_buyer_b_id IN (68,197,203,214,215) AND po.po_delivery_country NOT IN (80,230,55,110,384,44,99,167) THEN 'LSA'
                WHEN o.mr_season_se_id < 178 AND o.mr_buyer_b_id IN (68,197,203,214,215) THEN o.lsa_status
                WHEN o.lsa_status = 'LSA' THEN 'LSA'
                ELSE 'NON LSA' END) as lsa_status")
                ->orderBy('po.po_id')
                ->get();

        }else{
            $file_data = DB::table('mr_purchase_order as po')
            ->join('cm_sales_contract_order as o', 'po.mr_order_entry_order_id', '=', 'o.mr_order_entry_order_id')
            ->join('mr_order_entry as ord', 'po.mr_order_entry_order_id', '=', 'ord.order_id')
            ->join('mr_style as st', 'ord.mr_style_stl_id', '=', 'st.stl_id')
            ->leftJoin('mr_material_color as m','po.clr_id','=','m.clr_id')
            ->join('cm_sales_contract as sc', 'o.cm_sales_contract_id', '=', 'sc.id')
            ->leftjoin('mr_country as c', 'po.po_delivery_country', '=', 'c.cnt_id')
            ->leftjoin('mr_buyer as byr', 'ord.mr_buyer_b_id', '=', 'byr.b_id')
            ->where([['sc.id', $contract_id], ['po.sent_commercial',1]])
            // ->where([['sc.id', $contract_id], ['po.export_status', '<>',1],['po.sent_commercial',1]])
            ->orderBy('o.mr_order_entry_order_id', 'asc')
            ->select(
                'po.po_id', DB::raw("CASE WHEN ord.mr_buyer_b_id IN (68,197) THEN CONCAT(po.po_no,IFNULL(CONCAT(' (', po.others, ')'), '')) ELSE po.po_no END as po_no"), 'po.po_ex_fty as fob_date', 'po.selling_fob as upx', 'po.po_qty','po.export_qty','po.export_status',
                'sc.mr_buyer_b_id', 'ord.order_id', 'ord.order_code','po.carton_qty', 'po.carton_size', 'po.cbm', 'po.gross_weight',
                'po.net_weight', 'po.net_net_weight', 'c.cnt_name','o.additional_cost','o.stl_id','st.stl_no','m.clr_name','byr.apparel_pct',
                'o.cm_sales_contract_amend_id','po.material_group','po.po_type', DB::raw("(CASE WHEN po.po_type= 'regular' THEN m.clr_code ELSE po.remarks END) as clr_code"),
                'po.re_cycle_flag','po.lot_no','ord.prod_unit as unit_id','po.po_delivery_country','m.fabric_composition','m.description_of_goods','m.hs_code'
            )
            ->selectRaw("(CASE
            WHEN ord.mr_season_se_id >= 178 AND ord.mr_buyer_b_id IN (68,197,203,214,215) AND po.po_delivery_country NOT IN (80,230,55,110,384,44,99,167) THEN 'LSA'
            WHEN ord.mr_season_se_id < 178 AND ord.mr_buyer_b_id IN (68,197,203,214,215) THEN ord.lsa_status
            WHEN ord.lsa_status = 'LSA' THEN 'LSA'
            ELSE 'NON LSA' END) as lsa_status")
            ->when($type == 3,function($q){
                $q->where('ord.order_type',5);//5=SMS
            })
            ->orderBy('po.po_id')
            ->orderByDesc('o.cm_sales_contract_amend_id')
            ->get();
            if(collect($file_data)->count() > 0)
            {
                $file_data = collect($file_data)->groupBy('po_id')->map(function($q){
                    return collect($q)->first();
                })->values();
            }
        }

        if($export_id)
        {
            $export_child_po = DB::table('mbmcomm.export_child_po_info')->where('export_master_id',$export_id)->pluck('mr_purchase_order_id')->toArray();

            $file_data = collect($file_data)->whereNotIn('po_id',$export_child_po);
        }

        if(collect($file_data)->count() > 0)
        {

            $buyer_id = collect($file_data)->first()->mr_buyer_b_id;

            // if($buyer_id == 56)
            // {
                $file_data = collect($file_data)->map(function($q){
                    $q->actual_qty = $q->po_qty;
                    $q->po_qty = ($q->po_qty - $q->export_qty) > 0 ? ($q->po_qty - $q->export_qty) : 0;
                    return $q;
                });

            // }else{
            //     $file_data = collect($file_data)->where('export_status',3);
            // }

            $po_ids = collect($file_data)->pluck('po_id')->all();
            // if($buyer_id == 51)
            // {

            //     $po_sizes = DB::table('mr_po_size_qty as sq')
            //         ->join('mr_product_size as s', 'sq.mr_product_size_id', '=', 's.id')
            //         ->select('sq.po_id', 'sq.mr_product_size_id as size_id', 's.mr_product_pallete_name as size_name')
            //         ->whereIn('sq.po_id', $po_ids)
            //         ->get();
            //     $po_sizes = !$po_sizes->isEmpty() ? collect($po_sizes)->groupBy('po_id')->all() : collect([]);

            //     $packing_list = DB::table('mbm_production.pr_po_packing_list')->whereIn('po_id', $po_ids)->get();
            //     if (!$packing_list->isEmpty()) {
            //         $packing_list = collect($packing_list)->groupBy('export_child_po_info_id')->map(function ($p) {
            //             $packing_list = (object) [];
            //             $packing_data = collect($p)->groupBy('headline')->map(function ($h) {
            //                 $heading = (object) [];
            //                 $heading->headline = collect($h)->first()->headline;
            //                 $heading->carton = collect($h)->sum('total_carton');
            //                 $heading->qty = collect($h)->sum('total_qty');
            //                 $heading->net_weight = collect($h)->sum('net_weight');
            //                 $heading->gross_weight = collect($h)->sum('gross_weight');
            //                 $heading->cbm = collect($h)->sum('cbm');
            //                 $heading->packing_list = $h;
            //                 $heading->rowspan = collect($h)->count();
            //                 return $heading;
            //             })->all();
            //             $packing_list->list = $packing_data;
            //             $packing_list->carton = collect($packing_data)->sum('carton');
            //             $packing_list->qty = collect($packing_data)->sum('qty');
            //             $packing_list->net_weight = collect($packing_data)->sum('net_weight');
            //             $packing_list->gross_weight = collect($packing_data)->sum('gross_weight');
            //             $packing_list->cbm = collect($packing_data)->sum('cbm');
            //             return $packing_list;
            //         })->all();
            //     }
            // }else{
                $po_sizes = collect([]);
                $packing_list  = collect([]);
            // }

            $export_po_list = DB::table('mbmcomm.export_child_po_info')->whereIn('mr_purchase_order_id', $po_ids)->where('export_master_id', 0)->orderByDesc('id')->get();
            if(count($export_po_list) > 0)
            {
                $export_po_list = collect($export_po_list)->groupBy('mr_purchase_order_id')->map(function($q){
                    return collect($q)->first();
                });
            }

            if($buyer_id == 49)
            {
                $order_fabric_compistions = collect(DB::table('cm_pi_details as cpd')
                ->leftJoin('mr_article as a','cpd.art_id','a.id')
                ->whereIn('cpd.order_id',collect($file_data)->pluck('order_id')->all())
                ->where('cpd.mr_cat_item_mcat_id',1)
                ->select('cpd.order_id','a.composition')
                ->orderByDesc('cpd.consumption')
                ->get())->groupBy('order_id')->map(function($q){
                    return collect($q)->first()->composition;
                })->all();
            }else{
                $order_fabric_compistions = collect(DB::table('cm_pi_details as cpd')
                ->leftJoin('mr_article as a','cpd.art_id','a.id')
                ->whereIn('cpd.order_id',collect($file_data)->pluck('order_id')->all())
                ->where([['cpd.mr_cat_item_mcat_id',1],['cpd.mr_cat_item_id',23]])
                ->select('cpd.order_id','a.composition')
                ->get())->groupBy('order_id')->map(function($q){
                    return collect($q)->first()->composition;
                })->all();
            }


            $po_details = collect(DB::table('mr_order_bom_costing_booking as pd')
                    ->leftjoin('mr_style as s', 'pd.mr_style_stl_id', '=', 's.stl_id')
                    ->leftjoin('mr_garment_type as g', 's.gmt_id', '=', 'g.gmt_id')
                    ->leftJoin('mr_article as a', 'pd.mr_article_id', '=', 'a.id')
                    ->select('pd.order_id','g.gmt_name as item', 's.stl_garment_description as garment_description', 's.gender', 'a.composition as fabric_description')
                    ->whereIn('pd.order_id', collect($file_data)->pluck('order_id')->all())
                    ->where('pd.mr_material_category_mcat_id', 1)
                    ->get())->groupBy('order_id')->map(function($q,$order_id) use ($order_fabric_compistions){
                        $order_data = collect($q)->first();
                        $order_data->fabric_description = isset($order_fabric_compistions[$order_id]) ? $order_fabric_compistions[$order_id] : $order_data->fabric_description;
                        return $order_data;
                    });


            $po_list = collect($file_data)->map(function ($p,$key) use ($po_sizes ,$packing_list,$export_po_list,$po_details){
                $po_detail = isset($po_details[$p->order_id]) ? $po_details[$p->order_id] : [];
                $export_po_details = isset($export_po_list[$p->po_id]) ? $export_po_list[$p->po_id] : [];
                $po = new stdClass;
                $po->rand_code = date('YmdHis').$key.rand(111,999);
                $po->po_id = $p->po_id;
                $po->lsa_status = $p->lsa_status;
                $po->po_no = $p->po_no;
                $po->order_id = $p->order_id;
                $po->order_no = $p->order_code;
                $po->stl_no = $p->stl_no;
                $po->item = $po_detail ? $po_detail->item : '';
                $po->garment_description = $p->description_of_goods ? $p->description_of_goods : ($po_detail ? $po_detail->garment_description : '');
                $po->fabric_description = $p->fabric_composition ? $p->fabric_composition : ($p->re_cycle_flag == 1 ? 'Recycle' : ($po_detail ? $po_detail->fabric_description : ''));
                $po->isd = '';
                $po->cbm = $export_po_details ? $export_po_details->cbm : $p->cbm;
                $po->qty_dzn = '';
                $po->gross_weight = $export_po_details ? $export_po_details->gross_weight : $p->gross_weight;
                $po->net_weight = $export_po_details ? $export_po_details->net_weight : $p->net_weight;
                $po->n_n_weight = $export_po_details ? $export_po_details->net_net_weight : $p->net_net_weight;
                $po->ffc_code = '';
                $po->fob_date = $p->fob_date;
                $po->custom_price = $p->upx;
                if(in_array($p->mr_buyer_b_id,[68,197,203,214,215]) && in_array($p->po_delivery_country,[80,230,55,110,384,44,99,167]))
                {
                    $po->lsa_status = 'LSA';
                    $po->upx  =  $p->upx;
                }else{
                    $po->upx = $po->lsa_status == 'LSA' ? number_format($p->upx - ($p->upx * ($p->apparel_pct ?? 0)),2,'.','') : $p->upx;
                }
                
                $po->actual_upx =  $p->upx;
                $po->upx_uom = 'Pcs';
                $po->actual_qty = $p->actual_qty;
                $po->po_qty = $p->po_qty;
                $po->order_uom = 'Pcs';
                $po->total_export_qty = $export_po_details ? $export_po_details->inv_qty : $p->po_qty;
                $po->invoice_qty = $export_po_details ? $export_po_details->inv_qty : $p->po_qty;
                $po->carton_qty = $export_po_details ? $export_po_details->carton_qty : $p->carton_qty;
                $po->value = number_format($po->invoice_qty * $po->upx, 2, '.', '');
                $po->actual_value = number_format($po->invoice_qty * $po->actual_upx, 2, '.', '');
                $po->discount_amount = 0;
                $po->gs_upx = '';
                $po->gs_value = '';
                $po->type = '';
                $po->clr_code = $export_po_details ? $export_po_details->clr_code :  $p->clr_code;
                $po->clr_name = $p->clr_name;
                $po->size = $export_po_details ? $export_po_details->size : $p->carton_size;
                $po->hs_code_id = $p->hs_code > 0 ? [$p->hs_code ] : [];
                $po->fabric_code = '';
                $po->mon = '';
                $po->cat_no = '';
                $po->ware_id = '';
                $po->unit_id = $p->unit_id;
                $po->lot_no = $export_po_details ? $export_po_details->lot_no : $p->lot_no;
                $po->sl_no = '';
                $po->lock_status = $export_po_details ? $export_po_details->lock_status : 0;
                $po->cnt_name = $p->cnt_name;
                $po->qty_changed = false;
                $po->price_status = false;
                $po->old_price = 0;
                $po->inr = 0;
                $po->material_group = $export_po_details ? $export_po_details->material_group : $p->material_group;
                $po->size_group[] = [
                    'group_name' => "",
                    "size"  =>  []
                ];
                // $po->size_list = isset($po_sizes[$p->po_id]) ? $po_sizes[$p->po_id] : [];
                $po->stl_no = $p->stl_no;
                $po->clr_name = $p->clr_name;
                $po->delivery_id = $export_po_details ? $export_po_details->delivery_id : '';
                // if($export_po_details && $p->mr_buyer_b_id == 51)
                // {
                //     $packing_data = isset($packing_list[$export_po_details->id]) ? $packing_list[$export_po_details->id] : [];
                //     $po->packing_data = $packing_data;
                //     $po->packing_length = count($packing_data->list);
                // }else{
                    $po->packing_data[] = (Object)[
                        'gender' => '',
                        'pr_po_packing' => []
                    ];
                    $po->packing_length = 0;
                    $po->packing_size = [];
                // }
                $po->tc_status = 0;
                $po->pk_status = 0;
                return $po;
            })->values()->all();

            $data->po_list = $po_list;
        }else {
            $data->po_list = collect([]);
        }
        return response()->json($data);
    }

    public function file_information(int $type,int $file_id)
    {
        if($type == 2)
        {
            $sc_list = DB::table('mbmcomm.elc as cp')
            ->leftjoin('cm_file as f', 'cp.file_id', 'f.id')
            ->leftjoin('hr_unit as u', 'f.hr_unit', '=', 'u.hr_unit_id')
            ->leftjoin('bank as lb', 'cp.lean_bank_id', 'lb.id')
            ->leftjoin('bank as bb', 'cp.buyer_bank_id', 'bb.id')
            ->leftjoin('mr_buyer as byr', 'cp.buyer_id', 'byr.b_id')
            ->where('cp.file_id', $file_id)
            ->select('f.id as file_id', 'f.file_no','u.hr_unit_short_name as unit_name','byr.b_id as buyer_id',
             'byr.b_name as buyer_name','lb.bank_name', 'bb.bank_name as buyer_bank_name', 'cp.id as elc_id','cp.elc_no', 'cp.elc_date')
            ->get();
        }else{
            $sc_list = DB::table('cm_sales_contract as sc')
            ->leftjoin('cm_file as f', 'sc.file_no_id', '=', 'f.id')
            ->leftjoin('hr_unit as u', 'f.hr_unit', '=', 'u.hr_unit_id')
            ->leftjoin('bank as b', 'sc.lc_open_bank_id', '=', 'b.id')
            ->leftjoin('bank as bb', 'sc.btb_bank_id', '=', 'bb.id')
            ->leftjoin('mr_buyer as byr', 'sc.mr_buyer_b_id', '=', 'byr.b_id')
            ->where('sc.file_no_id', $file_id)
            ->select('f.id as file_id', 'f.file_no','u.hr_unit_short_name as unit_name','byr.b_id as buyer_id',
             'byr.b_name as buyer_name','b.bank_name', 'bb.bank_name as buyer_bank_name','sc.id as elc_id', DB::raw("COALESCE(sc.ref_contract_no,sc.lc_contract_no) as elc_no"),
             DB::raw("(CASE WHEN sc.lsa_status = 1 THEN sc.apparel_issue_date ELSE sc.contract_issue_date END) as elc_date"),DB::raw("null as contract_pi_id"))
            ->get();
        }
        return response()->json($sc_list);
    }

    public function file_list(string $search_text)
    {
        $files = DB::table('cm_file')
            ->where('file_no', "LIKE", "%{$search_text}%")
            ->where('status', 1)
            ->select('id', 'file_no')
            ->orderBy('file_no', 'asc')
            ->get();
        return response()->json($files);
    }

    public function invoice_list(int $file_id, int $type, string $search_text)
    {
        $invoices = DB::table('mbmcomm.export_master')
            ->where('invoice_no', "LIKE", "%{$search_text}%")
            ->where('file_id', $file_id)
            ->where('dad_status', 2)
            ->when($type,function($q) use ($type){
                if($type == 1)
                {
                    $q->where('is_hub',1);
                }else{
                    $q->where('is_hub','<>',1);
                }
            })
            ->select('id', 'invoice_no')
            ->orderBy('invoice_no', 'asc')
            ->get();
        return response()->json($invoices);
    }

    public function buyer_address(int $buyer_id,int $country_id)
    {
        $buyer_address = DB::table('buyer_addresses')->where('type','NOT LIKE','%Apparel%')->select('id','type',DB::raw("STRIP_TAGS(address) as address"))->where([['mr_buyer_id', $buyer_id],['country_id',$country_id]])->get();
        if($buyer_address->isEmpty())
        {
            $buyer_address = DB::table('buyer_addresses')->where('type','NOT LIKE','%Apparel%')->select('id','type',DB::raw("STRIP_TAGS(address) as address"))->where('mr_buyer_id', $buyer_id)->get();
        }
        $apparel_addresses = DB::table('buyer_addresses')->where('type','LIKE','%Apparel%')->select('id','type',DB::raw("STRIP_TAGS(address) as address"))->where([['mr_buyer_id', $buyer_id],['country_id',$country_id]])->get();
        if($apparel_addresses->isEmpty())
        {
            $apparel_addresses = DB::table('buyer_addresses')->where('type','LIKE','%Apparel%')->select('id','type',DB::raw("STRIP_TAGS(address) as address"))->where('mr_buyer_id', $buyer_id)->get();
        }
       $address = collect($buyer_address)->merge($apparel_addresses);
        return response()->json($address);

    }

    public function update_sanmar_cwd_data(Request $request)
    {
        $data['type'] = 'error';
        try {
            $result = ExportMaster::findOrFail($request->id)->update(['measurements' => json_encode($request->measurements)]);
            if ($result) {
                $data['type'] = 'success';
                $data['message'] = 'Data saved successfully';
            } else {
                $data['message'] = 'Failed To save data!';
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function notify_party_list(int $country_id, int $buyer_id)
    {
        $data['status'] = false;
        try {
            $notify_parties = DB::table('mr_buyer_notify_parties')
                ->select('id', 'name', 'address')
                ->where([['mr_buyer_id', $buyer_id], ['country_id', $country_id],['updated_status',1]])
                ->whereNull('deleted_at')
                ->get();
            if (!$notify_parties->isEmpty()) {
                $notify_party_contacts = collect(DB::table('mr_notify_party_contacts')->select('id', 'notify_party_id', 'name')->whereNull('deleted_at')->where('updated_status',1)->get())->groupBy('notify_party_id')->all();
                $data['value'] = collect($notify_parties)->map(function ($q) use ($notify_party_contacts) {
                    $q->contacts = isset($notify_party_contacts[$q->id]) ? $notify_party_contacts[$q->id] : [];
                    return $q;
                });
                $data['status'] = true;
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function upload_file(Request $request)
    {
        $data['type'] = "error";
        $validator = Validator::make($request->all(), [
            'exp_file' => "mimes:docx,doc,pdf,xlsx,csv,jpeg,jpg,png|max:5000",
        ]);
        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }
        DB::beginTransaction();
        try {
            // dd($request->all());
            $export_data = json_decode($request->export_data);
            if ($request->hasFile("exp_file")) {

                $folder = 'export/' . $export_data->invoice_no;
                $filename = pathinfo(
                    $request->exp_file->getClientOriginalName(),
                    PATHINFO_FILENAME
                );
                $extension = $request->exp_file->getClientOriginalExtension();
                $fileNameToStore = str_replace(' ', '-', $filename) . '-' . date('ymdHis') . "." . $extension;
                $request->exp_file->storeAs($folder, $fileNameToStore, 'public');

                $export_file = CmUploadFile::where([
                    'subject_id' => $export_data->export_master_id,
                    'subject_type' => 'export_master',
                    'name' => $export_data->file_type,
                ])->first();
                $old_file = '';
                if ($export_file) {
                    $old_file = $export_file->file;
                    $export_file->update([
                        'file' => $folder . '/' . $fileNameToStore,
                        'name' => $export_data->file_type,
                        'updated_by' => auth()->user()->id,
                    ]);
                } else {
                    $export_file = CmUploadFile::create([
                        'subject_id' => $export_data->export_master_id,
                        'subject_type' => 'export_master',
                        'file' => $folder . '/' . $fileNameToStore,
                        'name' => $export_data->file_type,
                        'created_by' => auth()->user()->id,
                    ]);
                }
                if ($export_file) {
                    if ($old_file) {
                        if (Storage::exists('public/' . $old_file)) {
                            Storage::disk('public')->delete($old_file);
                        }
                    }

                    $data['type'] = "success";
                    $data['message'] = "File Uploaded Successfully";
                } else {
                    $data['message'] = "Failed Upload File. Try Again!";
                }
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function loding_advice_upload_file(Request $request)
    {
        $data['type'] = "error";
        $validator = Validator::make($request->all(), [
            'exp_file' => "mimes:docx,doc,pdf,xlsx,csv,jpeg,jpg,png|max:5000",
        ]);
        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }
        DB::beginTransaction();
        try {
            // dd($request->all());
            $export_data = json_decode($request->export_data);

            if ($request->hasFile("exp_file")) {

                $folder = 'export/' . $export_data->invoice_no;
                $filename = pathinfo(
                    $request->exp_file->getClientOriginalName(),
                    PATHINFO_FILENAME
                );
                $extension = $request->exp_file->getClientOriginalExtension();
                $fileNameToStore = str_replace(' ', '-', $filename) . '-' . date('ymdHis') . "." . $extension;
                $request->exp_file->storeAs($folder, $fileNameToStore, 'public');

                $export_file = CmUploadFile::where([
                    'subject_id' => $export_data->export_master_id,
                    'subject_type' => 'export_master',
                    'name' => 'loding-advice',
                ])->first();
                $old_file = '';
                if ($export_file) {
                    $old_file = $export_file->file;
                    $export_file->update([
                        'file' => $folder . '/' . $fileNameToStore,
                        'name' => 'loding-advice',
                        'updated_by' => auth()->user()->id,
                    ]);
                } else {
                    $export_file = CmUploadFile::create([
                        'subject_id' => $export_data->export_master_id,
                        'subject_type' => 'export_master',
                        'file' => $folder . '/' . $fileNameToStore,
                        'name' => 'loding-advice',
                        'created_by' => auth()->user()->id,
                    ]);
                }
                if ($export_file) {
                    if ($old_file) {
                        if (Storage::exists('public/' . $old_file)) {
                            Storage::disk('public')->delete($old_file);
                        }
                    }

                    $data['type'] = "success";
                    $data['message'] = "File Uploaded Successfully";
                } else {
                    $data['message'] = "Failed Upload File. Try Again!";
                }
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function packaging_files_download(int $id)
    {
        $export_child_po_ids = collect(DB::table('mbmcomm.export_child_po_info')
            ->where('export_master_id', $id)->get())->pluck('id')->all();
        $pr_po_packings = DB::table('mbm_production.pr_po_packing')->whereIn('export_child_po_info_id', $export_child_po_ids)->get();
        $pr_po_packing_no = !$pr_po_packings->isEmpty() ? collect($pr_po_packings)->pluck('packing_no')->unique()->all() : [];
        if (count($pr_po_packing_no) > 0) {
            $poFiles = DB::table('mbm_production.pr_po_file')->whereIn('packing_no', $pr_po_packing_no)->get();
            $fileName = 'assets/files/po/' . $id . '_po.zip';
            if (File::exists(public_path($fileName))) {
                File::delete($fileName);
            }
            $zip = new ZipArchive;
            if ($zip->open(public_path($fileName), ZipArchive::CREATE) === true) {
                foreach ($poFiles as $key => $poFile) {
                    $filepath = public_path($poFile->path);
                    if (File::exists($filepath)) {
                        $zip->addFile($filepath, $id . '_' . $poFile->id . '_' . last(explode("/", $filepath)));
                    }
                }
                $zip->close();
            }
            if (File::exists(public_path($fileName))) {
                return response()->download(public_path($fileName));
            }
        }

        toastr()->error('File not Found');
        return back();
    }

    public function type_wise_file_show(Request $request)
    {
        $data['type'] = 'error';
        try {

            $export_file = DB::table('mbmcomm.cm_upload_files')->where([
                'subject_id' => $request->export_master_id,
                'subject_type' => 'export_master',
                'name' => $request->file_type,
            ])->first();
            if ($export_file) {
                $extensions = ['.pdf', '.docx', '.doc', '.csv', '.xls', '.xlsx', '.jpg', '.jpeg', '.png', '.svg', '.webp'];
                foreach ($extensions as $extension) {
                    if (strpos($export_file->file, $extension) !== false) {
                        $export_file->extension = $extension;
                        if ($extension == '.pdf') {
                            $export_file->icon = '<i class="fa fa-file-pdf-o text-danger fa-3x"></i>';
                        } elseif ($extension == '.docx' || $extension == '.doc') {
                            $export_file->icon = '<i class="fa fa-file-word-o text-primary fa-3x"></i>';
                        } elseif ($extension == '.csv' || $extension == '.xls' || $extension == '.xlsx') {
                            $export_file->icon = '<i class="fa fa-file-excel-o text-success fa-3x"></i>';
                        } else {
                            $export_file->icon = '<i class="fa fa-file-image-o fa-3x"></i>';
                        }
                    }
                }
                $export_file->path = url('/') . '/storage' . '/' . $export_file->file;
                $data['export_file'] = $export_file;
                $data['type'] = 'success';
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }

        return response()->json($data);
    }

    public function export_file_delete(int $id)
    {
        $data['type'] = 'error';
        try {

            $export_file = CmUploadFile::findOrFail($id);
            if ($export_file) {
                $file = $export_file->file;
                if ($export_file->delete()) {
                    if (Storage::exists('public/' . $file)) {
                        Storage::disk('public')->delete($file);
                    }
                    $data['type'] = 'success';
                    $data['message'] = 'File has been deleted successfully';
                } else {
                    $data['message'] = 'Failed to delete file.Try Again!';
                }
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }

        return response()->json($data);
    }
    public function export_file_lock(int $id)
    {
        $data['type'] = 'error';
        try {
            $export_file = ExportMaster::findOrFail($id)->update(['status' => 1, 'updated_by' => auth()->user()->id]);
            if ($export_file) {
                $data['type'] = 'success';
                $data['message'] = 'Invoice has been locked successfully';
            } else {
                $data['message'] = 'Failed to lock invoice.Try Again!';
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }

        return response()->json($data);
    }

    public function exp_po_child_unlock(int $exp_po_child_id)
    {

        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $exp_child_po = ExportChildPOInfo::findOrFail($exp_po_child_id);
            $exp_child_po->update([
                'lock_status' => 0,
                'updated_by' => auth()->user()->id,
            ]);
            $pr_po_packing_unlocked = DB::table('mbm_production.pr_po_packing')
            ->where('po_id', $exp_child_po->mr_purchase_order_id)
            ->update([
                'lock_status' => 0,
            ]);
            $data['type'] = 'success';
            $data['message'] = 'PO Unlocked Successfully';
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function beneficiarys_statement(int $id)
    {
        $export = ExportMaster::export_info($id);
        if (empty($export->address)) {
            $buyer_address = DB::table('buyer_addresses')->where('mr_buyer_id', $export->mr_buyer_b_id)->orderBy('id', 'asc')->first();
            if ($buyer_address) {
                $export->address = $buyer_address->address;
            }
        }

        $notify_party_contact_id = $export->notify_party_contact_id ? explode(",", $export->notify_party_contact_id) : [];

        $notify_party_contacts = DB::table('mr_notify_party_contacts as a')
            ->whereIn('id', $notify_party_contact_id)
            ->get();
        $export->notify_party_contacts = $notify_party_contacts;
        $export->total_notify_party_contacts = count($notify_party_contact_id);
        $export->total_notify_party_contacts_row = "Odd";
        if (count($notify_party_contact_id) > 0) {
            if (count($notify_party_contact_id) % 2 == 0) {
                $export->total_notify_party_contacts_row = "Even";
            } else {
                $export->total_notify_party_contacts_row = "Odd";
            }
        }
        $size_group = [];
        if ($export->size_group_status == 1 && $export->mr_buyer_b_id == 47) {
            $export_child_po_size_groups = DB::table('mbmcomm.export_child_po_size_group')->where('export_master_id', $id)->orderBy('id', 'asc')->get();
            if (!$export_child_po_size_groups->isEmpty()) {
                $size_group = collect($export_child_po_size_groups)->groupBy('export_child_po_id')->map(function ($q, $key) {
                    $size_group = (object) [];
                    $size_group = collect($q)->groupBy('group_name')->map(function ($s) {
                        $po_id = collect($s)->first()->po_id;
                        $exp_child_po_id = collect($s)->first()->export_child_po_id;
                        $sizes = collect($s)->pluck('mr_product_size_id')->all();

                        $qty = DB::table('mbm_production.pr_po_packing')->where(['po_id' => $po_id, 'export_child_po_info_id' => $exp_child_po_id])->whereIn('mr_product_size_id', $sizes)->sum('packing_qty');

                        if ($qty <= 0) {
                            $qty = DB::table('mr_po_size_qty')->where(['po_id' => $po_id])->whereIn('mr_product_size_id', $sizes)->sum('qty');
                        }
                        return $qty;
                    })->all();
                    return $size_group;
                })->all();
            } else {
                $size_group = [];
            }
        }

        $decleration = DB::table('mbmcomm.cm_declaration')
            ->where(['buyer_id' => $export->mr_buyer_b_id, 'country_id' => $export->country_id])
            ->first();
        $export->decleration = false;
        if ($decleration) {

            $decleration_data = DB::table('mbmcomm.cm_unit_setup')
                ->select('rex_no', DB::raw('DATE_FORMAT(rex_date,"%d-%m-%Y") as rex_date'))
                ->where(['unit_id' => $export->hr_unit_id])
                ->first();
            if ($decleration_data) {
                $export->decleration = true;
                $export->decleration_data = $decleration_data;
            }
        }

        $exp_po = DB::table('mbmcomm.export_child_po_info as a')
            ->join('mr_order_entry as b', 'a.mr_order_entry_order_id', '=', 'b.order_id')
            ->join('mr_style as c', 'b.mr_style_stl_id', '=', 'c.stl_id')
            ->join('mr_purchase_order as d', 'a.mr_purchase_order_id', '=', 'd.po_id')
            ->leftJoin('mr_material_color as m', 'd.clr_id', '=', 'm.clr_id')
            ->select(
                'a.id',
                'a.mr_purchase_order_id as po_id',
                'd.po_no',
                'b.order_code',
                'c.stl_no',
                'a.cat_no',
                'a.inv_qty',
                'a.unit_price',
                'a.cbm',
                'a.gross_weight',
                'a.net_weight',
                'a.net_net_weight',
                'a.carton_qty',
                'a.value',
                'd.carton_size',
                'a.hs_code_id',
                'a.fabric_description',
                'a.garment_description',
                'm.clr_name as pc9'
            )
            ->where('a.export_master_id', $id)
            ->get();

        $export_child_po_ids = collect($exp_po)->pluck('id')->all();

        $packing_data = collect([]);
        $cat_no = collect($exp_po)->pluck('cat_no')->unique()->all();
        $export->cat_no = count($cat_no) > 0 ? rtrim(implode(", ", $cat_no), ',') : "";
        $export->packing_hs_code = "";

        if ($export->mr_buyer_b_id == 51) {
            $packing_list = DB::table('mbm_production.pr_po_packing_list as a')
                ->leftJoin('mr_purchase_order as d', 'a.po_id', '=', 'd.po_id')
                ->leftJoin('mbmcomm.export_child_po_info as c', 'a.export_child_po_info_id', '=', 'c.id')
                ->select(
                    'a.headline',
                    'a.description',
                    'd.po_no',
                    DB::raw("CONCAT(d.po_no,' ',a.headline) as style"),
                    'a.hs_code',
                    'a.total_qty',
                    'c.unit_price',
                    'c.fabric_description',
                    'c.garment_description',
                    'a.total_carton',
                    'a.net_weight',
                    'a.gross_weight',
                    'a.cbm'
                )
                ->whereIn('a.export_child_po_info_id', $export_child_po_ids)
                ->groupBy('style')
                ->get();

            // $export->packing_data_report = $packing_data;

            $packing_hs_code = collect($packing_list)->pluck('hs_code')->unique()->all();

            $export->packing_hs_code = count($packing_hs_code) > 0 ? rtrim(implode(", ", $packing_hs_code), ',') : "";

            if (!$packing_list->isEmpty()) {
                $packing_data = collect($packing_list)->groupBy('style')->map(function ($p) {
                    $packing_list = (object) [];
                    $packing_list->list = collect($p)->map(function ($s) {
                        $s->value = number_format($s->total_qty * $s->unit_price, 2, '.', '');
                        return $s;
                    });
                    $packing_list->rowspan = collect($p)->count();
                    $packing_list->style = collect($p)->first()->style;
                    $packing_list->composition = collect($p)->first()->fabric_description;
                    $packing_list->value = collect($p)->sum('value');
                    $packing_list->carton = collect($p)->sum('total_carton');
                    $packing_list->qty = collect($p)->sum('total_qty');
                    $packing_list->net_weight = collect($p)->sum('net_weight');
                    $packing_list->gross_weight = collect($p)->sum('gross_weight');
                    $packing_list->cbm = collect($p)->sum('cbm');
                    return $packing_list;
                })->values();
                $export->packing_data = $packing_data;
                $export->packing_data_length = count($packing_data);
                $export->packing_value = collect($packing_data)->sum('value');
                $export->packing_carton = collect($packing_data)->sum('carton');
                $export->packing_qty = collect($packing_data)->sum('qty');
                $export->packing_net_weight = collect($packing_data)->sum('net_weight');
                $export->packing_gross_weight = collect($packing_data)->sum('gross_weight');
                $export->packing_cbm = collect($packing_data)->sum('cbm');
                $export->total_packing_value_in_words = convert_number_to_words($export->packing_value, $export->currency_name ? $export->currency_name : 'USD');
            }
        } else {
            $export->packing_data = $packing_data;
            $export->packing_data_length = count($packing_data);
        }

        $export_po = collect($exp_po)->map(function ($p) use ($export, $size_group) {
            $p->hs_code = "";
            if ($p->hs_code_id) {
                $hs_codes = collect(DB::table('mbmcomm.garment_hs_code')->whereIn('id', explode(',', $p->hs_code_id))->get())->pluck('hs_code')->all();
                $p->hs_code = rtrim(implode(', ', $hs_codes), ',');
            }
            if ($export->size_group_status == 1) {
                $p->size_group = isset($size_group[$p->id]) ? $size_group[$p->id] : [];
                $p->size_total_qty = count($p->size_group) > 0 ? collect($p->size_group)->values()->sum() : 0;
                $p->inv_value = number_format($p->size_total_qty * $p->unit_price, 2, '.', '');
                if (count($p->size_group) > 0) {
                    $p->size_group = collect($p->size_group)->map(function ($q, $k) {
                        $size = (object) [];
                        $size->group_name = $k;
                        $size->size = $q;
                        return $size;
                    })->values()->all();
                }
            }
            return $p;
        });

        $hs_code = collect($export_po)
            ->pluck('hs_code')
            ->unique()
            ->filter()
            ->all();
        $order_code = collect($export_po)
            ->pluck('po_no')
            ->unique()
            ->filter()
            ->all();

        $po_garment_description = collect($export_po)
            ->pluck('garment_description')
            ->unique()
            ->filter()
            ->all();
        $po_fabric_description = collect($export_po)
            ->pluck('fabric_description')
            ->unique()
            ->filter()
            ->all();
        $export->po_garment_description = $po_garment_description;
        $export->po_fabric_description = $po_fabric_description;

        if ($export->mr_buyer_b_id == 49 && $export->country_id == 155) {
            $hs_code = collect($export_po)->map(function ($q) {
                $hs_code = (object) [];
                $hs_code->hs_code = substr($q->hs_code, 0, 4);
                return $hs_code;
            })
                ->pluck('hs_code')
                ->unique()
                ->filter()
                ->all();
            $export->hs_code = count($hs_code) > 2 ? rtrim(implode(", ", $hs_code), ',') : rtrim(implode(" & ", $hs_code), '&');
        } else {
            if (count($hs_code) > 0) {
                $export->hs_code = rtrim(implode(", ", $hs_code), ',');
            } else {
                $export->hs_code = '';
            }
        }
        if (count($order_code) > 0) {
            $export->order_code = str_replace('-', '/', rtrim(implode(", ", $order_code), ','));
        } else {
            $export->order_code = '';
        }

        $export->total_ctn_qty = collect($export_po)->sum('carton_qty');
        $export->total_cbm = collect($export_po)->sum('cbm');
        $export->total_gross_weight = collect($export_po)->sum('gross_weight');
        $export->total_net_weight = collect($export_po)->sum('net_weight');
        $export->total_net_net_weight = collect($export_po)->sum('net_net_weight');
        if ($export->size_group_status == 1 && $export->mr_buyer_b_id == 47) {
            $export->total_size_qty = (int) collect($export_po)->sum('size_total_qty');
            $export->total_invoice_value = number_format(collect($export_po)->sum('inv_value'), 2, '.', '');
            $export->total_size_dzn_qty = number_format($export->total_size_qty / 12, 2, '.', '');
        }
        $export->po_info = $export_po;
        $export->total_invoice_value_in_words = convert_number_to_words($export->total_invoice_value, $export->currency_name ? $export->currency_name : 'USD');
        $export->carton_measurement = '';
        $carton_size = collect($export_po)
            ->pluck('carton_size')
            ->unique()
            ->all();
        if (count($carton_size) > 0) {
            $export->carton_measurement = rtrim(implode(", ", $carton_size), ',');
        }
        $extensions = ['.pdf', '.docx', '.doc', '.csv', '.xls', '.xlsx', '.jpg', '.jpeg', '.png', '.svg', '.webp'];
        $files = collect(DB::table('mbmcomm.cm_upload_files')->where([
            'subject_id' => $id,
            'subject_type' => 'export_master',
        ])->get())->map(function ($q) use ($extensions) {
            foreach ($extensions as $extension) {
                if (strpos($q->file, $extension) !== false) {
                    $q->extension = $extension;
                    if ($extension == '.pdf') {
                        $q->icon = '<i class="fa fa-file-pdf-o text-danger fa-3x"></i>';
                    } elseif ($extension == '.docx' || $extension == '.doc') {
                        $q->icon = '<i class="fa fa-file-word-o text-primary fa-3x"></i>';
                    } elseif ($extension == '.csv' || $extension == '.xls' || $extension == '.xlsx') {
                        $q->icon = '<i class="fa fa-file-excel-o text-success fa-3x"></i>';
                    } else {
                        $q->icon = '<i class="fa fa-file-image-o fa-3x"></i>';
                    }
                }
                $q->file_name = $q->name;
                $q->file_path = url('/') . '/storage' . '/' . $q->file;
            }
            return $q;
        })->all();

        $pr_po_packings = DB::table('mbm_production.pr_po_packing')->whereIn('export_child_po_info_id', $export_child_po_ids)->get();
        $pr_po_packing_no = !$pr_po_packings->isEmpty() ? collect($pr_po_packings)->pluck('packing_no')->unique()->all() : [];
        $total_packing_files = count($pr_po_packing_no) > 0 ? DB::table('mbm_production.pr_po_file')->whereIn('packing_no', $pr_po_packing_no)->count() : 0;
        $packaging_files = new stdClass;
        $packaging_files->icon = "<i class='fa fa-file-archive-o text-success fa-3x'></i>";
        $packaging_files->file_name = "Packaging";
        $packaging_files->file_path = "";
        $packaging_files->total_files = $total_packing_files;

        if ($packaging_files->total_files > 0) {
            $export->files = collect($files)->merge([$packaging_files])->all();
        } else {
            $export->files = $files;
        }

        return response()->json($export);
    }

    public function entryExportList(Request $request)
    {
        $exportRequestInfo = json_decode(request()->get('q'));
        $columns = $exportRequestInfo->columns;
        $filter = $exportRequestInfo->filter;

        $data = DB::table('mbmcomm.export_master as e')
            ->select(
                'e.*',
                's.lc_contract_no as elc_no',
                's.contract_issue_date as elc_date',
                'f.file_no',
                'f.id as file_id',
                'b.id as bank_id',
                'b.bank_name',
                'bb.bank_name as buyer_bank_name',
                'byr.b_id',
                'byr.b_name',
                'c.cnt_name'
            )
            ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id', '=', 's.id')
            ->leftJoin('cm_file as f', 's.file_no_id', '=', 'f.id')
            ->leftJoin('mr_buyer as byr', 's.mr_buyer_b_id', '=', 'byr.b_id')
            ->leftJoin('bank as b', 's.lc_open_bank_id', '=', 'b.id')
            ->leftJoin('bank as bb', 's.btb_bank_id', '=', 'bb.id')
            ->leftJoin('mr_country as c', 'e.country_id', '=', 'c.cnt_id')
            ->when($filter->file_no, function ($q) use ($filter) {
                $q->where('f.file_no', $filter->file_no);
            })
            ->when($filter->invoice_no, function ($q) use ($filter) {
                $q->where('invoice_no', $filter->invoice_no);
            })
            ->when($filter->exp_no, function ($q) use ($filter) {
                $q->where('exp_no', $filter->exp_no);
            })
            ->when($filter->elc_no, function ($q) use ($filter) {
                $q->where('s.lc_contract_no', $filter->elc_no);
            })
            ->when($filter->invoice_value, function ($q) use ($filter) {
                $q->where('invoice_value', $filter->invoice_value);
            })
            ->when($filter->buyer_name, function ($q) use ($filter) {
                $q->where('byr.b_name', $filter->buyer_name);
            })
            ->when($filter->cnt_name, function ($q) use ($filter) {
                $q->where('c.cnt_name', $filter->cnt_name);
            })
            ->when($filter->invoice_date_from && $filter->invoice_date_to, function ($q) use ($filter) {
                $q->whereBetween('invoice_date', [$filter->invoice_date_from, $filter->invoice_date_to]);
            })
            ->when($filter->exp_date_from && $filter->exp_date_to, function ($q) use ($filter) {
                $q->whereBetween('exp_date', [$filter->exp_date_from, $filter->exp_date_to]);
            })
            ->when($filter->bank_name, function ($q) use ($filter) {
                $q->where('b.bank_name', $filter->bank_name);
            })
            ->when($filter->search, function ($q) use ($filter) {
                $q->where('b.bank_name', 'like', "%{$filter->search}%")
                    ->orWhere('byr.b_name', 'like', "%{$filter->search}%")
                    ->orWhere('invoice_value', 'like', "%{$filter->search}%")
                    ->orWhere('s.contract_issue_date', 'like', "%{$filter->search}%")
                    ->orWhere('s.lc_contract_no', 'like', "%{$filter->search}%")
                    ->orWhere('exp_date', 'like', "%{$filter->search}%")
                    ->orWhere('exp_no', 'like', "%{$filter->search}%")
                    ->orWhere('invoice_date', 'like', "%{$filter->search}%")
                    ->orWhere('invoice_no', 'like', "%{$filter->search}%")
                    ->orWhere('f.file_no', 'like', "%{$filter->search}%");
            })
            ->when($filter->orderBy && $filter->orderDir, function ($q) use ($filter) {
                $q->orderBy($filter->orderBy, $filter->orderDir);
            })
            ->get();

        if ($request['type'] == 'csv') {
            return Excel::download(new ExportEntryExcel($data, $columns), 'export-entry-list.csv');
        }
        if ($request['type'] == 'excel') {
            return Excel::download(new ExportEntryExcel($data, $columns), 'export-entry-list.xlsx');
        }
        if ($request['type'] == 'pdf') {
            $pdf = PDF::loadView('commercial.export.export_data.export_entry_list_pdf', compact('data', 'columns'));
            return $pdf->download('export_entry.pdf');
        }
        if ($request['type'] == 'print') {
            return view('commercial.export.export_data.export_entry_list_print', compact('data', 'columns'));
        }
    }

    public function listDataGet(Request $request)
    {

        $data = DB::table('mbmcomm.export_master as e')
            ->select(
                'e.*',
                's.lc_contract_no as elc_no',
                's.contract_issue_date as elc_date',
                'f.file_no',
                'f.id as file_id',
                'b.id as bank_id',
                'b.bank_name',
                'bb.bank_name as buyer_bank_name',
                'byr.b_id',
                'byr.b_name',
                'c.cnt_name'
            )
            ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id', '=', 's.id')
            ->leftJoin('cm_file as f', 's.file_no_id', '=', 'f.id')
            ->leftJoin('mr_buyer as byr', 's.mr_buyer_b_id', '=', 'byr.b_id')
            ->leftJoin('bank as b', 's.lc_open_bank_id', '=', 'b.id')
            ->leftJoin('bank as bb', 's.btb_bank_id', '=', 'bb.id')
            ->leftJoin('mr_country as c', 'e.country_id', '=', 'c.cnt_id')
            ->when($request->filled('file_no'), function ($q) use ($request) {
                $q->where('f.file_no', $request->file_no);
            })
            ->when($request->filled('invoice_no'), function ($q) use ($request) {
                $q->where('invoice_no', $request->invoice_no);
            })
            ->when($request->filled('cnt_name'), function ($q) use ($request) {
                $q->where('c.cnt_name', $request->cnt_name);
            })
            ->when($request->filled('invoice_date_from') && $request->filled('invoice_date_to'), function ($q) use ($request) {
                $q->whereBetween('invoice_date', [$request->invoice_date_from, $request->invoice_date_to]);
            })
            ->when($request->filled('exp_date_from') && $request->filled('exp_date_to'), function ($q) use ($request) {
                $q->whereBetween('exp_date', [$request->exp_date_from, $request->exp_date_to]);
            })
            ->when($request->filled('exp_no'), function ($q) use ($request) {
                $q->where('exp_no', $request->exp_no);
            })
            ->when($request->filled('elc_no'), function ($q) use ($request) {
                $q->where('s.lc_contract_no', $request->elc_no);
            })
            ->when($request->filled('invoice_value'), function ($q) use ($request) {
                $q->where('invoice_value', $request->invoice_value);
            })
            ->when($request->filled('buyer_name'), function ($q) use ($request) {
                $q->where('byr.b_name', $request->buyer_name);
            })
            ->when($request->filled('bank_name'), function ($q) use ($request) {
                $q->where('b.bank_name', $request->bank_name);
            })
            ->when($request->filled('search'), function ($q) use ($request) {
                $q->where('b.bank_name', 'like', "%{$request->search}%")
                    ->orWhere('byr.b_name', 'like', "%{$request->search}%")
                    ->orWhere('invoice_value', 'like', "%{$request->search}%")
                    ->orWhere('s.contract_issue_date', 'like', "%{$request->search}%")
                    ->orWhere('s.lc_contract_no', 'like', "%{$request->search}%")
                    ->orWhere('exp_date', 'like', "%{$request->search}%")
                    ->orWhere('exp_no', 'like', "%{$request->search}%")
                    ->orWhere('invoice_date', 'like', "%{$request->search}%")
                    ->orWhere('invoice_no', 'like', "%{$request->search}%")
                    ->orWhere('c.cnt_name', 'like', "%{$request->search}%")
                    ->orWhere('f.file_no', 'like', "%{$request->search}%");
            })
            ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
                $q->orderBy($request->orderBy, $request->orderDir);
            });

        $data = $data->paginate($request->get('per_page'));

        return new ExportEntryResources($data, []);
    }

    public function number_to_word(Request $request)
    {

        try {
            $data = convert_number_to_words((float) $request->grand_total, 'USD');
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function update_transcation_cost_data(Request $request)
    {
        $data['type'] = 'error';
        try {
            $result = ExportMaster::findOrFail($request->id)->update(['us_transaction_value' => json_encode($request->us_transaction_value)]);
            if ($result) {
                $data['type'] = 'success';
                $data['message'] = 'Data saved successfully';
            } else {
                $data['message'] = 'Failed To save data!';
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function air_noc(int $id)
    {
        $export_data = DB::table('mbmcomm.export_master as e')
        ->join('buyer_addresses as ba','e.buyer_address_id','ba.id')
        ->join('cm_file as f','e.file_id','f.id')
        ->join('hr_unit as u','f.hr_unit','u.hr_unit_id')
        ->selectRaw("
        e.invoice_no,DATE_FORMAT(e.invoice_date,'%d-%b-%y') as invoice_date,
        e.exp_no,DATE_FORMAT(e.exp_date,'%d-%b-%y') as exp_date,
        e.elc_no,DATE_FORMAT(e.elc_date,'%d-%b-%y') as elc_date,
        e.bl_no,DATE_FORMAT(e.bl_date,'%d-%b-%y') as bl_date,
        e.lc_type,ba.address,u.hr_unit_name,u.hr_unit_address,u.hr_unit_logo,u.hr_unit_id,u.hr_unit_telephone
        ")
        ->where('e.id',$id)
        ->first();
        $signatureImage = '';
        if ($export_data->hr_unit_id == 2 || $export_data->hr_unit_id == 8) {
            $signatureImage = '/assets/commercial/images/signature/ceil_zahead.png';
        } else if ($export_data->hr_unit_id == 1) {
            $signatureImage = '/assets/commercial/images/signature/mbm_zahead.png';
        } else if ($export_data->hr_unit_id == 4) {
            $signatureImage = '/assets/commercial/images/signature/mbm_fashion_zahead.png';
        } else if ($export_data->hr_unit_id == 3) {
            $signatureImage = '/assets/commercial/images/signature/aql_zahead.png';
        } else {
            $signatureImage = '';
        }

        return PDF::loadView('commercial.export.export_data.air_noc', compact('export_data','signatureImage'))->download($export_data->invoice_no.'_AIR_NOC.pdf');
    }

    public function poSizeGender(int $po_id,Request $request)
    {
        $data['type'] = 'error';
        try {
            $id = $request->id;

            if($id){
                $data['sizes'] = DB::table('mbm_production.pr_po_packing as pp')
                ->join('mr_product_size as s', 'pp.mr_product_size_id', 's.id')
                ->where('pp.export_child_po_info_id',$id)
                ->select('pp.id as size_id','s.mr_product_pallete_name as size_name','pp.packing_qty','pp.gender','pp.carton','pp.invoice_cbm','pp.invoice_gross_weight','pp.invoice_net_weight')
                ->get();
                if($data['sizes']->isEmpty())
                {
                    $data['sizes'] = $this->po_size_packing($po_id);
                }
            }else{
                $data['sizes'] = $this->po_size_packing($po_id);
            }

            $data['packing_data'] = collect($data['sizes'])->groupBy('gender')->map(function($q,$g){
                $gender = (Object)[];
                $gender->gender = $g;
                $gender->pr_po_packing = collect($q)->pluck('size_id')->all();
                $gender->carton = collect($q)->first()->carton;
                $gender->cbm = collect($q)->first()->invoice_cbm;
                $gender->gross_weight = collect($q)->first()->invoice_gross_weight;
                $gender->net_weight = collect($q)->first()->invoice_net_weight;
                return $gender;
            })->values();
            if(!$data['sizes']->isEmpty())
            {
                $data['type'] = 'success';
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    protected function po_size_packing(int $po_id)
    {
        return DB::table('mbm_production.pr_po_packing as pp')
        ->join('mr_product_size as s', 'pp.mr_product_size_id', 's.id')
        ->where('pp.po_id',$po_id)
        ->whereNull('pp.export_child_po_info_id')
        ->select('pp.id as size_id','s.mr_product_pallete_name as size_name','pp.packing_qty','pp.gender','pp.carton','pp.invoice_cbm','pp.invoice_gross_weight','pp.invoice_net_weight')
        ->get();
    }

    public function apparel_invoice_update(Request $request)
    {
        $data['status'] = 'error';
        try {
            $export = ExportMaster::findOrFail($request->id)->update(collect($request->all())->except(['id'])->merge(['updated_by' => auth()->user()->id])->all());
            if($export)
            {
                $data['status'] = 'success';
                $data['message'] = 'Updated successfully';
            }else{
                $data['message'] = 'Failed to update';
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function moveOrTransferPo(Request $request)
    {

        if($request->move_type == 1)
        {
            $data = $this->movePo($request);
        }else{
            $data = $this->transferPo($request);
        }
        return response()->json($data);
    }

    private function movePo($request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            //1=New Export Invoice,2=New Hub Invoice,3=Existing Export Invoice,4=Existing Hub Invoice,
            $is_hub = $request->is_hub;
            if(in_array($request->invoice_type,[3,4]))
            {
                $export = ExportMaster::findOrFail($request->transfer_invoice_id);
                $data['invoice_no'] = '';
            }else{


                if($request->invoice_type == 1)
                {
                    $request->is_hub = false;
                }
                if($request->invoice_type == 2)
                {
                    $request_data = $request->except('hub_new_invoice');
                    $request->replace($request_data);
                }
                $invoice_no = $this->invoice_no($request);
                $collection = collect($request->all())->only([
                    "invoice_date", "exp_no", "exp_date", "ship_mode_id", "port_of_loading", "inco_term_id", "country_id",
                    "fabric_description", "garment_description", "mr_port_id", "total_po_qty", "pli_discount", "spl_discount", "total_discount_amount","discount_remarks",
                    "total_export_qty", "total_invoice_qty", "total_invoice_value", "item", "notify_party_id", "delivery_address_id", "country_dccode_id",
                    "warehouse_address_id","size_group_status","cm_shipping_documents_id","invoice_value","inspection_charge","elc_no","elc_date",
                    "pli_discount_amount","spl_discount_amount","io_no","file_id","lc_type","buyer_id","buyer_address_id","master_lc","master_lc_dt","transport_charge","transport_value",
                    "total_prc_amount","prc_remarks","buyer_apparel_address_id"
                ])->merge([
                    'invoice_no' => $invoice_no,
                    'cm_sales_contract_id' => $request->lc_type != 2 ? $request->elc_id : '',
                    'elc_id' => $request->lc_type == 2 ? $request->elc_id : '',
                    'notify_party_contact_id' => rtrim(implode(',', $request->notify_party_contact_id), ','),
                    'created_by' => auth()->user()->id,
                    'created_at' => date('Y-m-d H:i:s'),
                    'is_hub' => $is_hub == true && $request->invoice_type == 2 ? 1 : 0,
                    'lsa_status' => count($request->po_list) > 0 ? (collect($request->po_list)->where('lsa_status','LSA')->count() > 0 ? 1 : 0) : 0,
                    'generated_from_hub' => 0
                ])->all();

                $export = ExportMaster::create($collection);
                $data['invoice_no'] = $invoice_no;
            }
            if($export)
            {
                if (count($request->po_list) > 0) {
                    ExportChildPOInfo::whereIn('id',collect($request->po_list)->pluck('id')->all())
                    ->update([
                        'export_master_id' => $export->id,
                        'transfer_qty' => 0,
                        'transfer_ctn_qty' => 0,
                        'hub_export_master_id' => null
                    ]);
                }
                $exportPoList = ExportChildPOInfo::where("export_master_id",$export->id)->get();
                $export->invoice_value = $exportPoList->sum('value');
                $export->total_invoice_value = $export->invoice_value;
                $export->total_discount_amount = 0;
                if($export->buyer_id == 51)
                {
                    $export->total_discount_amount = number_format($export->invoice_value * ($export->inspection_charge/100),2,'.','');
                    $export->total_invoice_value = $export->invoice_value - $export->total_discount_amount;
                }else{
                    $export->pli_discount_amount = number_format($export->invoice_value * ($export->pli_discount??0)/100,2,'.','');
                    $export->spl_discount_amount = number_format($export->invoice_value * ($export->spl_discount??0)/100,2,'.','');
                    $export->total_discount_amount = $export->pli_discount_amount +  $export->spl_discount_amount;
                    if($export->buyer_id == 171)
                    {
                        $export->discount_remarks = "Less 5.0% Bonus";
                        $export->total_discount_amount = number_format($export->invoice_value * 0.05,2,'.','');
                        $export->prc_remarks = "1.1% PRC";
                        $export->total_prc_amount = number_format($export->invoice_value * 0.011,2,'.','');
                    }
                }
                $export->transport_value = number_format($export->transport_charge * $exportPoList->sum('inv_qty'),2,'.','');
                $export->total_invoice_value = (($export->invoice_value??0) - (($export->total_discount_amount ?? 0) + ($export->total_prc_amount ?? 0)) + ($export->transport_value ?? 0));
                $export->total_po_qty = $exportPoList->sum('po_qty');
                $export->total_export_qty = $exportPoList->sum('total_export_qty');
                $export->total_invoice_qty = $exportPoList->sum('inv_qty');
                if($export->save())
                {
                    $data['status'] = 'success';
                    $data['message'] = 'Selected po moved successfully';
                }else{
                    $data['message'] = 'Failed to move';
                }

            }else{
                $data['message'] = 'No invoice found';
            }

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return $data;
    }

    private function transferPo($request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            //1=New Export Invoice,2=New Hub Invoice,3=Existing Export Invoice,4=Existing Hub Invoice,
            $is_hub = $request->is_hub;
            if(in_array($request->invoice_type,[3,4]))
            {
                $export = ExportMaster::findOrFail($request->transfer_invoice_id);
                $data['invoice_no'] = '';
            }else{

                if($request->invoice_type == 1)
                {
                    $request->is_hub = false;
                }
                if($request->invoice_type == 2)
                {
                    $request_data = $request->except('hub_new_invoice');
                    $request->replace($request_data);
                }
                $invoice_no = $this->invoice_no($request);
                $collection = collect($request->all())->only([
                    "invoice_date", "exp_no", "exp_date", "ship_mode_id", "port_of_loading", "inco_term_id", "country_id",
                    "fabric_description", "garment_description", "mr_port_id", "total_po_qty", "pli_discount", "spl_discount", "total_discount_amount","discount_remarks",
                    "total_export_qty", "total_invoice_qty", "total_invoice_value", "item", "notify_party_id", "delivery_address_id", "country_dccode_id",
                    "warehouse_address_id","size_group_status","cm_shipping_documents_id","invoice_value","inspection_charge","elc_no","elc_date",
                    "pli_discount_amount","spl_discount_amount","io_no","file_id","lc_type","buyer_id","buyer_address_id","master_lc","master_lc_dt","transport_charge","transport_value",
                    "total_prc_amount","prc_remarks","buyer_apparel_address_id"
                ])->merge([
                    'invoice_no' => $invoice_no,
                    'cm_sales_contract_id' => $request->lc_type != 2 ? $request->elc_id : '',
                    'elc_id' => $request->lc_type == 2 ? $request->elc_id : '',
                    'notify_party_contact_id' => rtrim(implode(',', $request->notify_party_contact_id), ','),
                    'created_by' => auth()->user()->id,
                    'created_at' => date('Y-m-d H:i:s'),
                    'is_hub' => $is_hub == true && $request->invoice_type == 2 ? 1 : 0,
                    'lsa_status' => count($request->po_list) > 0 ? (collect($request->po_list)->where('lsa_status','LSA')->count() > 0 ? 1 : 0) : 0,
                    'generated_from_hub' => $is_hub == true && $request->invoice_type == 1 ? 1 : 0
                ])->all();

                $export = ExportMaster::create($collection);
                $data['invoice_no'] = $invoice_no;
            }
            if($export)
            {
                if (count($request->po_list) > 0) {
                    foreach ($request->po_list as $po) {
                        $export_child_po = ExportChildPOInfo::where([['mr_purchase_order_id', $po['po_id']],["export_master_id",$export->id]])->first();
                        if($export_child_po)
                        {
                            $export_child_po->inv_qty += $po['transfer_qty'] ?? 0;
                            $export_child_po->carton_qty += $po['transfer_ctn_qty'] ?? 0;
                            $export_child_po->value = number_format($export_child_po->inv_qty * $export_child_po->unit_price,2,'.','');
                            $export_child_po->hub_export_master_id = $is_hub == true && $request->invoice_type != 2 ? $request->id : null;
                            $export_child_po->update();
                        }else{
                            $po_collection = collect($po)->except([
                                "po_id", "po_no", "order_id", "order_no", "n_n_weight", "upx", "upx_uom", "order_uom",
                                "invoice_qty", "gs_upx", "unit_id", "index", "clr_id", "id", "fob_date", "isd", "item","hs_code_id", "cnt_name",
                                "size_list","size_group","stl_no","clr_name","packing_data","packing_size","packing_length","lock_status","index",
                                "price_status","qty_changed","old_price","rand_code","actual_qty","packing_data","actual_upx","selling_fob",
                                "prev_transfer_qty","id","transfer_qty","value","prev_transfer_ctn_qty","transfer_ctn_qty","carton_qty"
                            ])->merge([
                                "export_master_id" => $export->id,
                                'mr_purchase_order_id' => $po['po_id'],
                                'mr_order_entry_order_id' => $po['order_id'],
                                'net_net_weight' => $po['n_n_weight'],
                                'unit_price' => $po['upx'],
                                'actual_unit_price' => $po['actual_upx'],
                                'inv_qty' => $po['transfer_qty'],
                                'carton_qty' => $po['transfer_ctn_qty'],
                                'value' => number_format($po['transfer_qty'] * $po['upx'],2,'.',''),
                                'gs_unit_price' => $po['gs_upx'],
                                'production_unit_id' => $po['unit_id'],
                                'packing_data' => isset($po['packing_data']) ? json_encode($po['packing_data']) : json_encode([]),
                                'hs_code_id' => count($po['hs_code_id']) > 0 ? rtrim(implode(',', $po['hs_code_id']), ',') : '',
                                'updated_by' => auth()->user()->id,
                                'updated_at' => date('Y-m-d H:i:s'),
                                'hub_export_master_id' => $is_hub == true && $request->invoice_type != 2 ? $request->id : null
                            ])->all();
                            $export_child_po = ExportChildPOInfo::create($po_collection);
                        }
                        if(!$export_child_po)
                        {
                            DB::rollBack();
                            $data['message'] = 'Failed to transfer po data';
                            return response()->json($data);
                        }else{
                            $expPo = ExportChildPOInfo::find($po['id']);
                            $expPo->transfer_qty += $po['transfer_qty'] ?? 0;
                            $expPo->transfer_ctn_qty += $po['transfer_ctn_qty'] ?? 0;
                            $expPo->update();
                        }
                    }
                }

                $exportPoList = ExportChildPOInfo::where("export_master_id",$export->id)->get();
                $export->invoice_value = $exportPoList->sum('value');
                $export->total_invoice_value = $export->invoice_value;
                $export->total_discount_amount = 0;
                if($export->buyer_id == 51)
                {
                    $export->total_discount_amount = number_format($export->invoice_value * ($export->inspection_charge/100),2,'.','');
                    $export->total_invoice_value = $export->invoice_value - $export->total_discount_amount;
                }else{
                    $export->pli_discount_amount = number_format($export->invoice_value * ($export->pli_discount??0)/100,2,'.','');
                    $export->spl_discount_amount = number_format($export->invoice_value * ($export->spl_discount??0)/100,2,'.','');
                    $export->total_discount_amount = $export->pli_discount_amount +  $export->spl_discount_amount;
                    if($export->buyer_id == 171)
                    {
                        $export->discount_remarks = "Less 5.0% Bonus";
                        $export->total_discount_amount = number_format($export->invoice_value * 0.05,2,'.','');
                        $export->prc_remarks = "1.1% PRC";
                        $export->total_prc_amount = number_format($export->invoice_value * 0.011,2,'.','');
                    }
                }
                $export->transport_value = number_format($export->transport_charge * $exportPoList->sum('inv_qty'),2,'.','');
                $export->total_invoice_value = (($export->invoice_value??0) - (($export->total_discount_amount ?? 0) + ($export->total_prc_amount ?? 0)) + ($export->transport_value ?? 0));
                $export->total_po_qty = $exportPoList->sum('po_qty');
                $export->total_export_qty = $exportPoList->sum('total_export_qty');
                $export->total_invoice_qty = $exportPoList->sum('inv_qty');
                if($export->save())
                {
                    $data['status'] = 'success';
                    $data['message'] = 'Selected po moved successfully';
                }else{
                    $data['message'] = 'Failed to move';
                }

            }else{
                $data['message'] = 'No invoice found';
            }

            // dd('ok');
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return $data;
    }

    public function exportInvoiceSearch(Request $request)
    {
        return DB::table("mbmcomm.export_master")
                    ->select("id as value", "invoice_no as label")
                    ->where('invoice_no', 'LIKE', '%'.$request->search_text.'%')
                    ->where('buyer_id', $request->buyer)
                    ->get();
    }
}
