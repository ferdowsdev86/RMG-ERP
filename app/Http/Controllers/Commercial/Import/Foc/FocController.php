<?php

namespace App\Http\Controllers\Commercial\Import\Foc;

use DB;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Commercial\ImportFoc;
use App\Models\Commercial\ImportFocChild;
use App\Http\Requests\Commercial\FocFormRequest;
use App\Models\Commercial\Port;
use Illuminate\Support\Facades\File;

class FocController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        $data['foc_list'] = DB::table('mbmcomm.import_foc AS a')
            ->select('a.*', 'f.file_no', 'h.hr_unit_short_name', 'sc.lc_contract_no', 'e.shipping_mode_name', 'c.mcat_name as item_name')
            ->leftJoin('cm_file as f','a.file_id','=','f.id')
            ->leftJoin('cm_sales_contract as sc','a.sales_contract_id','=','sc.id')
            ->leftJoin('hr_unit AS h', 'f.hr_unit', 'h.hr_unit_id')
            ->leftJoin('mr_supplier as s','a.supplier_sup_id','=','s.sup_id')
            ->leftJoin('mr_material_category AS c', 'a.item_id', 'c.mcat_id')
            ->leftJoin('mbmcomm.setup_shipping_mode AS e', 'a.ship_mode_id', 'e.id')
            ->orderByDesc('a.id')
            ->get();

        $data['items'] = DB::table('mr_material_category')->select('mcat_id as id','mcat_name as item_name')->get();
        $data['units'] = DB::table('hr_unit')->select('hr_unit_id as id','hr_unit_short_name as unit_name')->get();
        $data['suppliers'] = DB::table('mr_supplier')->select('sup_id','sup_name')->get();
        $data['currencies'] = DB::table('currencies')->select('id','currency_name')->get();
        $data['shipping_modes'] = DB::table("mbmcomm.setup_shipping_mode")->select('id', 'shipping_mode_name')->get();
        $data['uoms'] = DB::table("uom")->select('id', 'measurement_short_name as uom_name')->get();
        $data['current_date'] = date('Y-m-d');
        $data['vesselList'] = DB::table('mbmcomm.setup_vessel_name')->get();
        $data['portList']= Port::select('port_name', 'id')->get();
        return view('commercial/import/foc/index', compact('data'));

    }

    public function file_list(string $search_text)
    {
        $files = DB::table('cm_file as f')
        ->select('f.id','f.file_no','f.hr_unit as unit_id','u.hr_unit_short_name as unit_name')
        ->leftJoin('hr_unit as u','f.hr_unit','u.hr_unit_id')
        ->where('f.file_no',"LIKE","%{$search_text}%")
        ->where('status',1)
        ->whereNull('f.close_date')
        ->orderBy('f.file_no','asc')
        ->get();
        
        // DB::table('cm_file')
        // ->where('file_no',"LIKE","%{$search_text}%")
        // ->where('status',1)
        // ->select('id','file_no')
        // ->orderBy('file_no','asc')
        // ->get();
      
        return response()->json($files);
    }

    public function file_wise_sales_contract_list(int $file_id)
    {
        $sales_contracts = DB::table('cm_sales_contract')
        ->where('file_no_id',$file_id)
        ->select('id','lc_contract_no')
        ->get();
        $data = (object)[];
        $data->invoice_no = date('ymdHi').rand(11,99);
        $data->invoice_date = date('Y-m-d');
        $data->sc_list = $sales_contracts;
        return response()->json($data);
    }

    public function sales_contract_orders(int $sales_contract_id)
    {
        $foc_po = DB::table('mbmcomm.import_foc_child as c')
        ->join('mbmcomm.import_foc as f','c.foc_import_id','=','f.id')
        ->where('f.sales_contract_id',$sales_contract_id)
        ->select('c.*')->get();
        $foc_po = !$foc_po->isEmpty() ? collect($foc_po)->plcuk('po_id') : [];
        $purchase_order =  DB::table('mr_purchase_order as po')
        ->join('cm_sales_contract_order as o', 'po.mr_order_entry_order_id', '=', 'o.mr_order_entry_order_id')
        ->join('mr_order_entry as ord', 'po.mr_order_entry_order_id', '=', 'ord.order_id')
        ->join('mr_style as st', 'ord.mr_style_stl_id', '=', 'st.stl_id')
        ->join('cm_sales_contract as sc', 'o.cm_sales_contract_id', '=', 'sc.id')
        ->leftjoin('mr_country as c', 'po.po_delivery_country', '=', 'c.cnt_id')
        ->when(count($foc_po) > 0,function($q) use ($foc_po){
            $q->whereNotIn('po.po_id',$foc_po);
        })
        ->select(
            'po.po_id', 'po.po_no', 'po.po_ex_fty', 'po.country_fob as upx','po.po_qty', 'ord.order_id',
             'ord.order_code', 'st.stl_no', 'c.cnt_name'
        )
        ->get();
        return response()->json($purchase_order);
    }


    public function store(FocFormRequest $request)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            // dd($request->validated());
            $collection = collect($request->validated())->merge(['created_by'=>auth()->user()->id,'created_at'=>date('Y-m-d H:i:s')])->all();
            $import_foc = ImportFoc::create($collection);
            if($import_foc)
            {
                if($request->has('po_list') && count($request->po_list) > 0)
                {
                    $foc_import_child = [];
                    foreach($request->po_list as $po)
                    {
                        $foc_import_child[] = [
                            'foc_import_id'=>$import_foc->id,
                            'po_id'=>$po['po_id'],
                        ];
                    }
                    if(count($foc_import_child) > 0)
                    {
                        ImportFocChild::insert($foc_import_child);
                    }
                }

                $data['value'] = DB::table('mbmcomm.import_foc AS a')
                    ->select('a.*', 'f.file_no', 'h.hr_unit_short_name', 'sc.lc_contract_no', 'e.shipping_mode_name', 'c.mcat_name as item_name')
                    ->leftJoin('cm_file as f','a.file_id','=','f.id')
                    ->leftJoin('cm_sales_contract as sc','a.sales_contract_id','=','sc.id')
                    ->leftJoin('hr_unit AS h', 'f.hr_unit', 'h.hr_unit_id')
                    ->leftJoin('mr_supplier as s','a.supplier_sup_id','=','s.sup_id')
                    ->leftJoin('mr_material_category AS c', 'a.item_id', 'c.mcat_id')
                    ->leftJoin('mbmcomm.setup_shipping_mode AS e', 'a.ship_mode_id', 'e.id')
                    ->where('a.id',$import_foc->id)
                    ->first();
                $data['type'] = 'success';
                $data['message'] = 'Data has been saved successfully';
            }else{
                $data['message'] = 'Failed to save data';
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function edit($id)
    {
        $import_foc_po = DB::table('mbmcomm.import_foc_child as c')
        ->join('mbmcomm.import_foc as f','c.foc_import_id','=','f.id')
        ->join('mr_purchase_order as po','c.po_id','po.po_id')
        ->join('cm_sales_contract_order as o', 'po.mr_order_entry_order_id', '=', 'o.mr_order_entry_order_id')
        ->join('mr_order_entry as ord', 'po.mr_order_entry_order_id', '=', 'ord.order_id')
        ->join('mr_style as st', 'ord.mr_style_stl_id', '=', 'st.stl_id')
        ->join('cm_sales_contract as sc', 'o.cm_sales_contract_id', '=', 'sc.id')
        ->leftjoin('mr_country as c', 'po.po_delivery_country', '=', 'c.cnt_id')
        ->where('c.foc_import_id',$id)
        ->select(
            'po.po_id', 'po.po_no', 'po.po_ex_fty', 'po.country_fob as upx','po.po_qty', 'ord.order_id',
             'ord.order_code', 'st.stl_no', 'c.cnt_name'
        )
        ->get();

        $foc_po = !$import_foc_po->isEmpty() ? collect($import_foc_po)->pluck('po_id') : [];
        $purchase_order =  DB::table('mr_purchase_order as po')
        ->join('cm_sales_contract_order as o', 'po.mr_order_entry_order_id', '=', 'o.mr_order_entry_order_id')
        ->join('mr_order_entry as ord', 'po.mr_order_entry_order_id', '=', 'ord.order_id')
        ->join('mr_style as st', 'ord.mr_style_stl_id', '=', 'st.stl_id')
        ->join('cm_sales_contract as sc', 'o.cm_sales_contract_id', '=', 'sc.id')
        ->leftjoin('mr_country as c', 'po.po_delivery_country', '=', 'c.cnt_id')
        ->when(count($foc_po) > 0,function($q) use ($foc_po){
            $q->whereNotIn('po.po_id',$foc_po);
        })
        ->select(
            'po.po_id', 'po.po_no', 'po.po_ex_fty', 'po.country_fob as upx','po.po_qty', 'ord.order_id',
             'ord.order_code', 'st.stl_no', 'c.cnt_name'
        )
        ->get();

        if(!$purchase_order->isEmpty())
        {
            $import_foc_po = collect($import_foc_po)->merge($purchase_order)->sortBy('po_id');
        }
        $data['checked_po_list'] = $foc_po;
        $data['po_list'] = collect($import_foc_po)->values()->all();
        return response()->json($data);

    }

    public function update(FocFormRequest $request)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $collection = collect($request->validated())->merge(['updated_by'=>auth()->user()->id,'updated_at'=>date('Y-m-d H:i:s')])->all();
            $import_foc = ImportFoc::findOrFail($request->id)->update($collection);
            if($import_foc)
            {
                if($request->has('po_list') && count($request->po_list) > 0)
                {
                    ImportFocChild::where('foc_import_id',$request->id)->delete();
                    $foc_import_child = [];
                    foreach($request->po_list as $po)
                    {
                        $foc_import_child[] = [
                            'foc_import_id'=>$request->id,
                            'po_id'=>$po['po_id'],
                        ];
                    }
                    if(count($foc_import_child) > 0)
                    {
                        ImportFocChild::insert($foc_import_child);
                    }
                }

                $data['value'] = DB::table('mbmcomm.import_foc AS a')
                    ->select('a.*', 'f.file_no', 'h.hr_unit_short_name', 'sc.lc_contract_no', 'e.shipping_mode_name', 'c.mcat_name as item_name')
                    ->leftJoin('cm_file as f','a.file_id','=','f.id')
                    ->leftJoin('cm_sales_contract as sc','a.sales_contract_id','=','sc.id')
                    ->leftJoin('hr_unit AS h', 'f.hr_unit', 'h.hr_unit_id')
                    ->leftJoin('mr_supplier as s','a.supplier_sup_id','=','s.sup_id')
                    ->leftJoin('mr_material_category AS c', 'a.item_id', 'c.mcat_id')
                    ->leftJoin('mbmcomm.setup_shipping_mode AS e', 'a.ship_mode_id', 'e.id')
                    ->where('a.id',$request->id)
                    ->first();
                $data['type'] = 'success';
                $data['message'] = 'Data has been updated successfully';
            }else{
                $data['message'] = 'Failed to update data';
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }


    public function show($id)
    {
        $import_foc = DB::table('mbmcomm.import_foc as fc')
        ->leftJoin('cm_file AS f','fc.file_id','f.id')
        ->leftJoin('cm_sales_contract AS sc','fc.sales_contract_id','sc.id')
        ->leftJoin('bank AS b','sc.lc_open_bank_id','b.id')
        ->leftJoin('hr_unit AS u','fc.unit_id','u.hr_unit_id')
        ->leftJoin('mr_supplier AS s','fc.supplier_sup_id','s.sup_id')
        ->leftJoin('currencies AS c','fc.currency_id','c.id')
        ->leftJoin('mbmcomm.setup_shipping_mode as ssm', 'fc.ship_mode_id', '=', 'ssm.id')
        ->join('mr_material_category as i','fc.item_id','=','i.mcat_id')
        ->select('f.file_no','fc.invoice_no',DB::raw('DATE_FORMAT(fc.doc_date,"%d-%m-%Y") as doc_date'),'fc.value','u.hr_unit_name','u.hr_unit_logo',
            'u.hr_unit_address','u.hr_unit_telephone','s.sup_name','c.currency_name','c.currency_symbol','ssm.shipping_mode_name as ship_mode',
            'i.mcat_name as item_name','fc.challan_no','fc.bl_no','fc.hbl_no','fc.weight','fc.value','fc.quantity','fc.package','fc.doc_type',
            'sc.lc_contract_no',
            DB::raw('DATE_FORMAT(sc.contract_issue_date,"%d-%m-%Y") as contract_issue_date'),
            DB::raw('DATE_FORMAT(fc.invoice_date,"%d-%m-%Y") as invoice_date'),
            DB::raw('DATE_FORMAT(fc.bl_date,"%d-%m-%Y") as bl_date'),
            DB::raw('DATE_FORMAT(fc.doc_date,"%d-%m-%Y") as doc_date'),
            DB::raw('DATE_FORMAT(fc.doc_dispatch_date,"%d-%m-%Y") as doc_dispatch_date'),
            DB::raw('DATE_FORMAT(fc.berth_date,"%d-%m-%Y") as berth_date'),
            DB::raw('DATE_FORMAT(fc.examine_date,"%d-%m-%Y") as examine_date'),
            DB::raw('DATE_FORMAT(fc.delivery_date,"%d-%m-%Y") as delivery_date'),
            DB::raw('DATE_FORMAT(fc.noting_date,"%d-%m-%Y") as noting_date'),
            DB::raw('DATE_FORMAT(fc.assesment_date,"%d-%m-%Y") as assesment_date'),
            DB::raw('DATE_FORMAT(fc.fac_arrive_date,"%d-%m-%Y") as fac_arrive_date'),
        )
        ->where('fc.id',$id)
        ->first();

        $import_foc_po = DB::table('mbmcomm.import_foc_child as c')
        ->join('mbmcomm.import_foc as f','c.foc_import_id','=','f.id')
        ->join('mr_purchase_order as po','c.po_id','po.po_id')
        ->join('cm_sales_contract_order as o', 'po.mr_order_entry_order_id', '=', 'o.mr_order_entry_order_id')
        ->join('mr_order_entry as ord', 'po.mr_order_entry_order_id', '=', 'ord.order_id')
        ->join('mr_style as st', 'ord.mr_style_stl_id', '=', 'st.stl_id')
        ->join('cm_sales_contract as sc', 'o.cm_sales_contract_id', '=', 'sc.id')
        ->leftjoin('mr_country as c', 'po.po_delivery_country', '=', 'c.cnt_id')
        ->where('c.foc_import_id',$id)
        ->select(
            'po.po_id', 'po.po_no', DB::raw('DATE_FORMAT(po.po_ex_fty,"%d-%m-%Y") as delivery_date'), 'po.country_fob as upx','po.po_qty', 'ord.order_id',
             'ord.order_code', 'st.stl_no', 'c.cnt_name'
        )
        ->get();

        $import_foc->po_list = $import_foc_po;
        return response()->json($import_foc);
    }


    public function foc_certificate(int $id)
    {
        $import_foc = DB::table('mbmcomm.import_foc as fc')
        ->leftJoin('cm_sales_contract AS sc','fc.sales_contract_id','sc.id')
        ->leftJoin('bank_branch AS bb','sc.lc_bank_branch_id','bb.id')
        ->leftJoin('bank AS b','sc.lc_open_bank_id','b.id')
        ->leftJoin('cm_file AS f','fc.file_id','f.id')
        ->leftJoin('hr_unit AS h', 'f.hr_unit', 'h.hr_unit_id')
        ->leftJoin('mr_buyer AS br','sc.mr_buyer_b_id','br.b_id')
        ->select('f.file_no','b.bank_name','b.short_code','bb.branch_name','bb.address','br.b_shortname','h.hr_unit_name','h.hr_unit_logo','h.hr_unit_address','h.hr_unit_telephone')
        ->where('fc.id',$id)
        ->first();

        $import_foc->current_date = date('F d,Y');
        $import_foc->code = $import_foc->file_no.'/'.date('y');

        return response()->json($import_foc);
    }
    public function foc_ud_certificate(int $id)
    {
        $import_foc = DB::table('mbmcomm.import_foc as fc')
        ->leftJoin('cm_sales_contract AS sc','fc.sales_contract_id','sc.id')
        ->leftJoin('bank AS b','sc.lc_open_bank_id','b.id')
        ->leftJoin('cm_file AS f','fc.file_id','f.id')
        ->leftJoin('hr_unit AS h', 'f.hr_unit', 'h.hr_unit_id')
        ->leftJoin('mr_supplier AS s','fc.supplier_sup_id','s.sup_id')
        ->leftJoin('currencies AS c','fc.currency_id','c.id')
        ->select('fc.file_id','fc.invoice_no',DB::raw('DATE_FORMAT(fc.doc_date,"%d-%m-%Y") as doc_date'),'fc.value','h.hr_unit_name','h.hr_unit_logo',
        'h.hr_unit_address','h.hr_unit_telephone','s.sup_name','c.currency_name','c.currency_symbol','b.bank_name')
        ->where('fc.id',$id)
        ->first();
        $import_foc->value = number_format($import_foc->value,2,'.',',');
        $file_sales_contract = DB::table('cm_sales_contract')->where('file_no_id',$import_foc->file_id)->get();
        $import_foc->current_date = date('F d,Y');
        $sc_no_date = [];
        $sc_no_date_value = [];
        if(!$file_sales_contract->isEmpty())
        {
            foreach ($file_sales_contract as $sc) {
                $sc_no_date[] = $sc->lc_contract_no.' dated '.date('d-m-Y',strtotime($sc->contract_issue_date));
                $sc_value = DB::table('cm_sales_contract_amend')->where('cm_sales_contract_id',$sc->id)->sum('contract_value');
                $sc_no_date_value[] = $sc->lc_contract_no.' dated '.date('d-m-Y',strtotime($sc->contract_issue_date)).', for '.$import_foc->currency_symbol.number_format($sc_value,2,'.',',');
            }
        }
        $import_foc->sc_no_date = count($sc_no_date) > 0 ? (count($sc_no_date) > 2 ? rtrim(implode(', ',$sc_no_date),', ') : rtrim(implode(' & ',$sc_no_date),' & ')) : "";
        $import_foc->sc_no_date_value = count($sc_no_date_value) > 0 ? (count($sc_no_date_value) > 2 ? rtrim(implode(', ',$sc_no_date_value),', ') : rtrim(implode(' & ',$sc_no_date_value),' & ')) : "";

        return response()->json($import_foc);
    }
    public function foc_bgmea_certificate(int $id)
    {
        $import_foc = DB::table('mbmcomm.import_foc as fc')
        ->leftJoin('cm_sales_contract AS sc','fc.sales_contract_id','sc.id')
        ->leftJoin('bank AS b','sc.lc_open_bank_id','b.id')
        ->leftJoin('cm_file AS f','fc.file_id','f.id')
        ->leftJoin('hr_unit AS h', 'f.hr_unit', 'h.hr_unit_id')
        ->leftJoin('mr_supplier AS s','fc.supplier_sup_id','s.sup_id')
        ->leftJoin('currencies AS c','fc.currency_id','c.id')
        ->select('fc.file_id','f.file_no','fc.invoice_no','fc.bl_no','fc.hbl_no','fc.bl_date','fc.invoice_date','fc.weight',DB::raw('DATE_FORMAT(fc.doc_date,"%d-%m-%Y") as doc_date'),'fc.value','h.hr_unit_name','h.hr_unit_logo',
        'h.hr_unit_address','h.hr_unit_telephone','s.sup_name','c.currency_name','c.currency_symbol','b.bank_name')
        ->where('fc.id',$id)
        ->first();

        $import_foc->value = number_format($import_foc->value,2,'.',',');
        $file_sales_contract = DB::table('cm_sales_contract')->where('file_no_id',$import_foc->file_id)->get();
        $import_foc->current_date = date('d-m-Y');
        $sc_no_date = [];
        $sc_no_date_value = [];
        $total_value = [];
        if(!$file_sales_contract->isEmpty())
        {
            foreach ($file_sales_contract as $sc) {
                $sc_no_date[] = $sc->lc_contract_no.' dated '.date('d-m-Y',strtotime($sc->contract_issue_date));
                $sc_value = DB::table('cm_sales_contract_amend')->where('cm_sales_contract_id',$sc->id)->sum('contract_value');
                $sc_no_date_value[] = $sc->lc_contract_no.' dated '.date('d-m-Y',strtotime($sc->contract_issue_date)).', for '.$import_foc->currency_symbol.number_format($sc_value,2,'.',',');
                $total_value[]=$sc_value;
            }
        }
        $import_foc->sc_no_date = count($sc_no_date) > 0 ? (count($sc_no_date) > 2 ? rtrim(implode(', ',$sc_no_date),', ') : rtrim(implode(' & ',$sc_no_date),' & ')) : "";
        $import_foc->sc_no_date_value = count($sc_no_date_value) > 0 ? (count($sc_no_date_value) > 2 ? rtrim(implode(', ',$sc_no_date_value),', ') : rtrim(implode(' & ',$sc_no_date_value),' & ')) : "";
        $import_foc->code = $import_foc->file_no.'/'.date('Y');
        $import_foc->total_value = number_format(array_sum($total_value),2,'.',',');




        return response()->json($import_foc);
    }

    public function getFiles($id)
    {

        try {
            $foc_file = DB::table('mbmcomm.foc_file')->where('foc_id', $id)->get();

            collect($foc_file)->map(function ($q, $k) {
                $filename = explode('-', $q->path);
                $q->filename = $filename[array_key_last($filename)];
                return $q;
            });

            $data['value'] = $foc_file->chunk(3);
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['value'] = [];
            $data['type'] = 'error';
            return $data;
        }
    }
    public function uploadFiles(Request $request)
    {
        DB::beginTransaction();
        try {
            $foc_id = $request->foc_id;
            foreach ($request->files as $files) {
                $foc_file = [];
                foreach ($files as $file) {
                    $filename = time() . "-" . $file->getClientOriginalName();

                    $directory = 'assets/files/commercial/import/foc/' . date("Y") . '/' . date("m") . '/' . date("d") . '/';
                    if (!is_dir($directory)) {
                        mkdir($directory, 0755, true);
                    }
                    $directory = '/' . $directory;
                    $file->move(public_path($directory), $filename);

                    $dir = $directory . $filename;

                    $foc_file[] = [
                        'foc_id' => $foc_id,
                        'path' => $dir,
                    ];

                }
                DB::table('mbmcomm.foc_file')->insert($foc_file);
            }

            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Sucessfully File Uploaded';
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }
    public function downloadFiles($id)
    {

        $fileName = DB::table('mbmcomm.foc_file')->where('id', $id)->first()->path ?? '';

        if (File::exists(public_path($fileName))) {
            return response()->download(public_path($fileName));
        }
        toastr()->error('File not Found');
        return back();
    }
    public function deleteFile($id)
    {
        DB::beginTransaction();
        try {
            $foc_file = DB::table('mbmcomm.foc_file')->where('id', $id)->first();
            if (File::exists(public_path($foc_file->path))) {
                File::delete(public_path($foc_file->path));
            }

            DB::table('mbmcomm.foc_file')->where('id', $id)->delete();

            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Sucessfully File delete';
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }
    // public function foc_ud_certificate_bank(int $id)
    // {
    //     $import_foc = DB::table('mbmcomm.import_foc as fc')
    //     ->leftJoin('cm_sales_contract AS sc','fc.sales_contract_id','sc.id')
    //     ->leftJoin('bank AS b','sc.lc_open_bank_id','b.id')
    //     ->leftJoin('hr_unit AS u','fc.unit_id','u.hr_unit_id')
    //     ->leftJoin('mr_supplier AS s','fc.supplier_sup_id','s.sup_id')
    //     ->leftJoin('currencies AS c','fc.currency_id','c.id')
    //     ->select('fc.file_id','fc.invoice_no',DB::raw('DATE_FORMAT(fc.doc_date,"%d-%m-%Y") as doc_date'),'fc.value','u.hr_unit_name','u.hr_unit_logo',
    //     'u.hr_unit_address','u.hr_unit_telephone','s.sup_name','c.currency_name','c.currency_symbol','b.bank_name')
    //     ->where('fc.id',$id)
    //     ->first();
    //     $import_foc->value = number_format($import_foc->value,2,'.',',');
    //     $file_sales_contract = DB::table('cm_sales_contract')->where('file_no_id',$import_foc->file_id)->get();
    //     $import_foc->current_date = date('F d,Y');
    //     $sc_no_date = [];
    //     $sc_no_date_value = [];
    //     if(!$file_sales_contract->isEmpty())
    //     {
    //         foreach ($file_sales_contract as $sc) {
    //             $sc_no_date[] = $sc->lc_contract_no.' dated '.date('d-m-Y',strtotime($sc->contract_issue_date));
    //             $sc_value = DB::table('cm_sales_contract_amend')->where('cm_sales_contract_id',$sc->id)->sum('contract_value');
    //             $sc_no_date_value[] = $sc->lc_contract_no.' dated '.date('d-m-Y',strtotime($sc->contract_issue_date)).', for '.$import_foc->currency_symbol.number_format($sc_value,2,'.',',');
    //         }
    //     }
    //     $import_foc->sc_no_date = count($sc_no_date) > 0 ? (count($sc_no_date) > 2 ? rtrim(implode(', ',$sc_no_date),', ') : rtrim(implode(' & ',$sc_no_date),' & ')) : "";
    //     $import_foc->sc_no_date_value = count($sc_no_date_value) > 0 ? (count($sc_no_date_value) > 2 ? rtrim(implode(', ',$sc_no_date_value),', ') : rtrim(implode(' & ',$sc_no_date_value),' & ')) : "";

    //     return response()->json($import_foc);
    // }


}
