<?php

namespace App\Http\Controllers\Commercial\Export\ExportEntry;

use stdClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Merch\PurchaseOrder;
use App\Http\Controllers\Controller;
use App\Models\Commercial\ExpportMaster;
use App\Models\Commercial\ExportChildPOInfo;
use App\Http\Requests\Commercial\ExportEntryRequest;

class ExportEntryController extends Controller
{
    public function index()
    {
        $data['export'] = DB::table('mbmcomm.export_master as e')
        ->join('cm_sales_contract as s','e.cm_sales_contract_id','=','s.id')
        ->join('cm_file as f','s.file_no_id','=','f.id')
        ->join('mr_buyer as byr','s.mr_buyer_b_id','=','byr.b_id')
        ->leftJoin('bank as b','s.lc_open_bank_id','=','b.id')
        ->leftJoin('mr_buyer_notify_parties as n','e.notify_party_id','=','n.id')
        ->select('e.*','s.lc_contract_no as elc_no','s.contract_issue_date as elc_date','f.file_no','f.id as file_id','b.id as bank_id','b.bank_name'
        ,'byr.b_id','byr.b_name','n.name as notify_party_name','n.address as notify_party_address')
        ->orderByDesc('e.id')
        ->get();

        $data['banks'] = DB::table('bank')->select('id','bank_name')->get();
        $data['units'] = DB::table("hr_unit")->get();
        $data['incoterms'] = DB::table("mbmcomm.setup_inco_term")->select('id','name')->get();
        $data['ship_mode'] = DB::table("mbmcomm.setup_shipping_mode")->select('id','shipping_mode_name')->whereIn('id',[2,3])->get();
        $data['hs_codes'] = DB::table('mbmcomm.garment_hs_code')
                        ->select('id','hs_code')
                        ->orderBy('id','asc')
                        ->get();
        $ports = collect(DB::table('mr_port')->select('id','port_name','cnt_id')->orderBy('cnt_id','asc')->get())->groupBy('cnt_id')->all();
        $data['countries'] = collect(DB::table('mr_country')
                        ->select('cnt_id','cnt_name')
                        ->orderBy('cnt_id','asc')
                        ->get())->map(function($q) use ($ports){
                            $q->ports = isset($ports[$q->cnt_id]) ? collect($ports[$q->cnt_id])->all() : [];
                            return $q;
                        });

        return view('commercial.export.export_data.index', compact('data'));
    }

    public function store(ExportEntryRequest $request)
    {
        $data['status']=false;

        DB::beginTransaction();
        try {
            if(DB::table('mbmcomm.export_master')->where('invoice_no',$request->invoice_no)->exists())
            {
                $data['message'] = 'This Invoice number is already exist!';
            }else{
                $collection = collect($request->all())->only([
                    "invoice_no","invoice_date","exp_no","exp_date","ship_mode_id", "inco_term_id","country_id",
                    "fabric_description","garment_description","notify_party_id","mr_port_id","total_po_qty",
                    "total_export_qty","total_invoice_qty","total_invoice_value",
                ])->merge([
                    'cm_sales_contract_id'=>$request->elc_id,
                    'created_by' => auth()->user()->id,
                    'created_at' => date('Y-m-d H:i:s')
                ])->all();
                $export = ExpportMaster::create($collection);
                if($export)
                {
                    if(count($request->po_list) > 0)
                    {
                        foreach($request->po_list as $po)
                        {
                            $po_collection = collect($po)->except([
                                "po_id","po_no","order_id","order_no","n_n_weight" , "upx", "upx_uom", "order_uom",
                                "invoice_qty" ,"gs_upx","unit_id","index","clr_id","id","fob_date","isd"
                            ])->merge([
                                "export_master_id" => $export->id,
                                'dept_no_isd' => $po['isd'],
                                'mr_purchase_order_id' => $po['po_id'],
                                'mr_order_entry_order_id' => $po['order_id'],
                                'net_net_weight' => $po['n_n_weight'],
                                'unit_price' => $po['upx'],
                                'inv_qty' => $po['invoice_qty'],
                                'gs_unit_price' => $po['gs_upx'],
                                'production_unit_id' => $po['unit_id'],
                                'created_by' => auth()->user()->id,
                                'created_at' => date('Y-m-d H:i:s')
                            ])->all();
                            ExportChildPOInfo::create($po_collection);
                            $purchase_order = PurchaseOrder::findOrFail($po['po_id']);
                            
                            if($purchase_order)
                            {

                                $export_qty = ($purchase_order->export_qty ?? 0) + ($po['invoice_qty'] ?? 0);
                                if($purchase_order->po_qty == $export_qty)
                                {
                                    $export_status = 1;
                                }elseif ($export_qty > 0 && $export_qty < $purchase_order->po_qty) {
                                    $export_status = 2;
                                }else{
                                    $export_status = 3;
                                }
                                $purchase_order->update([
                                    'export_qty' => $export_qty,
                                    'export_status' => $export_status,
                                ]);
                            }
                        }
                    }

                    $data['value'] = DB::table('mbmcomm.export_master as e')
                        ->join('cm_sales_contract as s','e.cm_sales_contract_id','=','s.id')
                        ->join('cm_file as f','s.file_no_id','=','f.id')
                        ->join('mr_buyer as byr','s.mr_buyer_b_id','=','byr.b_id')
                        ->leftJoin('bank as b','s.lc_open_bank_id','=','b.id')
                        ->leftJoin('mr_buyer_notify_parties as n','e.notify_party_id','=','n.id')
                        ->select('e.*','s.lc_contract_no as elc_no','s.contract_issue_date as elc_date','f.file_no','f.id as file_id','b.id as bank_id','b.bank_name'
                        ,'byr.b_id','byr.b_name','n.name as notify_party_name','n.address as notify_party_address')
                        ->where('e.id',$export->id)
                        ->first();
                    $data['status']=true;
                    $data['message'] = 'Data has been saved successfully';
                    DB::commit();
                }else{
                    $data['message'] = 'Failed to save data!';
                    DB::rollback();
                }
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
        ->join('cm_sales_contract as s','e.cm_sales_contract_id','=','s.id')
        ->join('cm_file as f','s.file_no_id','=','f.id')
        ->join('mr_buyer as byr','s.mr_buyer_b_id','=','byr.b_id')
        ->leftJoin('bank as b','s.lc_open_bank_id','=','b.id')
        ->leftJoin('mr_buyer_notify_parties as n','e.notify_party_id','=','n.id')
        ->select('e.*','s.lc_contract_no as elc_no','s.contract_issue_date as elc_date','f.file_no','f.id as file_id','b.id as bank_id','b.bank_name'
        ,'byr.b_id','byr.b_name','n.name as notify_party_name','n.address as notify_party_address')
        ->where('e.id',$id)
        ->first();

        $export_po_list = DB::table('mbmcomm.export_child_po_info as epo')
        ->selectRaw("epo.id, epo.mr_purchase_order_id as po_id, po.po_no, epo.mr_order_entry_order_id as order_id, o.order_code as order_no,
        epo.dept_no_isd as isd, epo.cbm, epo.qty_dzn, epo.gross_weight, epo.net_weight, epo.net_net_weight as n_n_weight, 
        epo.ffc_code, po.po_ex_fty as fob_date, epo.unit_price as upx, epo.po_qty,epo.total_export_qty ,epo.inv_qty as invoice_qty,
        epo.cartons, epo.value, epo.gs_unit_price as gs_upx, epo.gs_value, epo.type, epo.clr_code, epo.size, epo.hs_code_id, epo.fabric_code,
        epo.mon, epo.cat_no, epo.ware_id, epo.production_unit_id as unit_id")
        ->join('mr_purchase_order as po','epo.mr_purchase_order_id','=','po.po_id')
        ->join('mr_order_entry as o','po.mr_order_entry_order_id','=','o.order_id')
        ->where('epo.export_master_id',$id)
        ->get();

        $data->checked_po_list = collect($export_po_list)->pluck('po_id')->values()->all();
    
        $elc_po_list = DB::table('mr_purchase_order as po')
        ->join('cm_sales_contract_order as o','po.mr_order_entry_order_id','=','o.mr_order_entry_order_id')
        ->join('mr_order_entry as ord','po.mr_order_entry_order_id','=','ord.order_id')
        ->leftJoin('mr_material_color as c','po.clr_id','=','c.clr_id')
        ->join('cm_sales_contract as sc','o.cm_sales_contract_id','=','sc.id')
        ->leftjoin('bank as b','sc.lc_open_bank_id','=','b.id')
        ->join('mr_buyer as byr','sc.mr_buyer_b_id','=','byr.b_id')
        ->where([['sc.file_no_id',$export_invoice->file_id],['po.export_status','<>',1],['sc.id',$export_invoice->cm_sales_contract_id]])
        ->whereNotIn('po.po_id',$data->checked_po_list)
        ->orderBy('o.mr_order_entry_order_id','asc')
        ->select(
            'po.po_id','po.po_no','po.po_ex_fty as fob_date','po.country_fob as upx',DB::raw('(IFNULL(po.po_qty,0) - IFNULL(po.export_qty,0)) AS po_qty'),
            'byr.b_id as buyer_id','byr.b_name as buyer_name','sc.id as elc_id','sc.lc_contract_no as elc_no','sc.contract_issue_date as elc_date'
            ,'c.clr_id','c.clr_code','ord.order_id','ord.order_code','b.bank_name',
            )
        ->get();

        $data->po_list = collect($export_po_list)->map(function($po){
            $po->upx_uom = 'Pcs';
            $po->order_uom='Pcs';
            return $po;
        });

        if(!$elc_po_list->isEmpty())
        {
            $data->po_list = collect($data->po_list)->merge(collect($elc_po_list)->map(function($p){
                $po = new stdClass;
                $po->po_id = $p->po_id;
                $po->po_no = $p->po_no;
                $po->order_id = $p->order_id;
                $po->order_no = $p->order_code;
                $po->isd = '';
                $po->cbm = '';
                $po->qty_dzn = '';
                $po->gross_weight = '';
                $po->net_weight = '';
                $po->n_n_weight = '';
                $po->ffc_code = '';
                $po->fob_date = $p->fob_date;
                $po->upx = $p->upx;
                $po->upx_uom = 'Pcs';
                $po->po_qty = number_format($p->po_qty,2,'.','');
                $po->order_uom='Pcs';
                $po->total_export_qty = number_format($p->po_qty,2,'.','');
                $po->invoice_qty = '';
                $po->cartons = '';
                $po->value = '';
                $po->gs_upx = '';
                $po->gs_value = '';
                $po->type = '';
                $po->clr_id = $p->clr_id;
                $po->clr_code = $p->clr_code;
                $po->size = '';
                $po->hs_code_id = '';
                $po->fabric_code = '';
                $po->mon = '';
                $po->cat_no = '';
                $po->ware_id = '';
                $po->unit_id = '';
                return $po;
            }))->sortBy('order_id')->values()->all();
        }

        return response()->json($data);
    }

    public function update(ExportEntryRequest $request,int $id)
    {
        $data['status']=false;

        DB::beginTransaction();
        try {
            // dd($request->all());
            if(DB::table('mbmcomm.export_master')->where('invoice_no',$request->invoice_no)->where('id','<>',$request->id)->exists())
            {
                $data['message'] = 'This Invoice number is already exist!';
            }else{
                $collection = collect($request->all())->only([
                    "exp_no","exp_date","ship_mode_id", "inco_term_id","country_id",
                    "fabric_description","garment_description","notify_party_id","mr_port_id","total_po_qty",
                    "total_export_qty","total_invoice_qty","total_invoice_value",
                ])->merge([
                    'updated_by' => auth()->user()->id,
                    'updated_at' => date('Y-m-d H:i:s')
                ])->all();
                $export = ExpportMaster::with('export_po')->findOrFail($request->id);
                $export_old_po    = collect($export->export_po)->pluck('mr_purchase_order_id')->all();
                if($export->update($collection))
                {
                    if(count($request->po_list) > 0)
                    {
                        $export_new_po    = collect($request->po_list)->pluck('po_id')->all();
                        $export_remove_po = array_diff($export_old_po,$export_new_po);

                        foreach($request->po_list as $po)
                        {
                            if(!empty($po['id']))
                            {
                                $export_po = ExportChildPOInfo::findOrFail($po['id']);
                                
                                $export_po->update(collect($po)->except([
                                    "po_id","po_no","order_id","order_no","n_n_weight" , "upx", "upx_uom", "order_uom",
                                    "invoice_qty" ,"gs_upx","unit_id","index","clr_id","id","fob_date","isd"
                                ])->merge([
                                    'dept_no_isd' => $po['isd'],
                                    'net_net_weight' => $po['n_n_weight'],
                                    'unit_price' => $po['upx'],
                                    'inv_qty' => $po['invoice_qty'],
                                    'gs_unit_price' => $po['gs_upx'],
                                    'production_unit_id' => $po['unit_id'],
                                    'updated_by' => auth()->user()->id,
                                    'updated_at' => date('Y-m-d H:i:s')
                                ])->all());
                                
                                $purchase_order = PurchaseOrder::findOrFail($po['po_id']);
                                if($purchase_order)
                                {
                                    $export_qty = ($purchase_order->export_qty ?? 0) - ($po['invoice_qty'] ?? 0);
                                    if($export_qty > 0)
                                    {
                                        $export_qty += $po['invoice_qty'] ?? 0;
                                    }else{
                                        $export_qty = $po['invoice_qty'] ?? 0;
                                    }
                                    
                                    if($purchase_order->po_qty == $export_qty)
                                    {
                                        $export_status = 1;
                                    }elseif ($export_qty > 0 && $export_qty < $purchase_order->po_qty) {
                                        $export_status = 2;
                                    }else{
                                        $export_status = 3;
                                    }
                                    $purchase_order->update([
                                        'export_qty' => $export_qty,
                                        'export_status' => $export_status,
                                    ]);
                                }
                            }else{
                                $po_collection = collect($po)->except([
                                    "po_id","po_no","order_id","order_no","n_n_weight" , "upx", "upx_uom", "order_uom",
                                    "invoice_qty" ,"gs_upx","unit_id","index","clr_id","id","fob_date","isd"
                                ])->merge([
                                    "export_master_id" => $export->id,
                                    'dept_no_isd' => $po['isd'],
                                    'mr_purchase_order_id' => $po['po_id'],
                                    'mr_order_entry_order_id' => $po['order_id'],
                                    'net_net_weight' => $po['n_n_weight'],
                                    'unit_price' => $po['upx'],
                                    'inv_qty' => $po['invoice_qty'],
                                    'gs_unit_price' => $po['gs_upx'],
                                    'production_unit_id' => $po['unit_id'],
                                    'created_by' => auth()->user()->id,
                                    'created_at' => date('Y-m-d H:i:s')
                                ])->all();
                                ExportChildPOInfo::create($po_collection);
                                $purchase_order = PurchaseOrder::findOrFail($po['po_id']);
                                if($purchase_order)
                                {
                                    $export_qty = ($purchase_order->export_qty ?? 0) + ($po['invoice_qty'] ?? 0);
                                    if($purchase_order->po_qty == $export_qty)
                                    {
                                        $export_status = 1;
                                    }elseif ($export_qty > 0 && $export_qty < $purchase_order->po_qty) {
                                        $export_status = 2;
                                    }else{
                                        $export_status = 3;
                                    }
                                    $purchase_order->update([
                                        'export_qty' => $export_qty,
                                        'export_status' => $export_status,
                                    ]);
                                }
                            } 
                        }

                        if(count($export_remove_po) > 0)
                        {
                            foreach ($export_remove_po as $po_id) {
                                $export_po = ExportChildPOInfo::where([['export_master_id',$request->id],['mr_purchase_order_id',$po_id]])->first();
                             
                                $purchase_order = PurchaseOrder::findOrFail($po_id);
                                if($purchase_order && $export_po)
                                {
                                    $export_qty = ($purchase_order->export_qty ?? 0) - ($export_po->invoice_qty ?? 0);
                                    if($export_qty > 0)
                                    {
                                        $export_qty += $export_po->invoice_qty ?? 0;
                                    }else{
                                        $export_qty = 0;
                                    }
                                    
                                    if($purchase_order->po_qty == $export_qty)
                                    {
                                        $export_status = 1;
                                    }elseif ($export_qty > 0 && $export_qty < $purchase_order->po_qty) {
                                        $export_status = 2;
                                    }else{
                                        $export_status = 3;
                                    }
                                    $purchase_order->update([
                                        'export_qty' => $export_qty,
                                        'export_status' => $export_status,
                                    ]);
                                    $export_po->delete();
                                }
                            }
                        }
                    }

                    $data['value'] = DB::table('mbmcomm.export_master as e')
                        ->join('cm_sales_contract as s','e.cm_sales_contract_id','=','s.id')
                        ->join('cm_file as f','s.file_no_id','=','f.id')
                        ->join('mr_buyer as byr','s.mr_buyer_b_id','=','byr.b_id')
                        ->leftJoin('bank as b','s.lc_open_bank_id','=','b.id')
                        ->leftJoin('mr_buyer_notify_parties as n','e.notify_party_id','=','n.id')
                        ->select('e.*','s.lc_contract_no as elc_no','s.contract_issue_date as elc_date','f.file_no','f.id as file_id','b.id as bank_id','b.bank_name'
                        ,'byr.b_id','byr.b_name','n.name as notify_party_name','n.address as notify_party_address')
                        ->where('e.id',$id)
                        ->first();
                    $data['status']=true;
                    $data['message'] = 'Data has been updated successfully';
                    DB::commit();
                }else{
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

    public function file_list(string $search_text)
    {
        $files = DB::table('cm_sales_contract as sc')
        ->join('cm_file as f','sc.file_no_id','=','f.id')
        ->where('f.file_no',"LIKE","%{$search_text}%")
        ->where('f.status',1)
        ->select('f.id','f.file_no')
        ->orderBy('f.file_no')
        ->distinct()
        ->get();
        return response()->json($files);
    }

    public function file_information(int $file_id)
    {
        $file_data = DB::table('mr_purchase_order as po')
        ->join('cm_sales_contract_order as o','po.mr_order_entry_order_id','=','o.mr_order_entry_order_id')
        ->join('mr_order_entry as ord','po.mr_order_entry_order_id','=','ord.order_id')
        ->leftJoin('mr_material_color as c','po.clr_id','=','c.clr_id')
        ->join('cm_sales_contract as sc','o.cm_sales_contract_id','=','sc.id')
        ->leftjoin('bank as b','sc.lc_open_bank_id','=','b.id')
        ->join('mr_buyer as byr','sc.mr_buyer_b_id','=','byr.b_id')
        ->where([['sc.file_no_id',$file_id],['po.export_status','<>',1]])
        ->orderBy('o.mr_order_entry_order_id','asc')
        ->select(
            'po.po_id','po.po_no','po.po_ex_fty as fob_date','po.country_fob as upx',DB::raw('(IFNULL(po.po_qty,0) - IFNULL(po.export_qty,0)) AS po_qty'),
            'byr.b_id as buyer_id','byr.b_name as buyer_name','sc.id as elc_id','sc.lc_contract_no as elc_no','sc.contract_issue_date as elc_date'
            ,'c.clr_id','c.clr_code','ord.order_id','ord.order_code','b.bank_name',
            )
        ->get();
        $data = new stdClass;
        $data->invoice_no = date('ymHs').rand(11,99);
        $data->invoice_date = date('Y-m-d');
        $data->exp_date = date('Y-m-d');
        if(!$file_data->isEmpty())
        {
            $file_data = collect($file_data)->groupBy('lc_id')->map(function($q){
                $lc = new stdClass;
                $lc->elc_id = collect($q)->first()->elc_id;
                $lc->elc_no = collect($q)->first()->elc_no;
                $lc->elc_date = collect($q)->first()->elc_date;
                $lc->buyer_id = collect($q)->first()->buyer_id;
                $lc->buyer_name = collect($q)->first()->buyer_name;
                $lc->bank_name = collect($q)->first()->bank_name;
                $lc->po_list  = collect($q)->map(function($p){
                    $po = new stdClass;
                    $po->po_id = $p->po_id;
                    $po->po_no = $p->po_no;
                    $po->order_id = $p->order_id;
                    $po->order_no = $p->order_code;
                    $po->isd = '';
                    $po->cbm = '';
                    $po->qty_dzn = '';
                    $po->gross_weight = '';
                    $po->net_weight = '';
                    $po->n_n_weight = '';
                    $po->ffc_code = '';
                    $po->fob_date = $p->fob_date;
                    $po->upx = $p->upx;
                    $po->upx_uom = 'Pcs';
                    $po->po_qty = number_format($p->po_qty,2,'.','');
                    $po->order_uom='Pcs';
                    $po->total_export_qty = number_format($p->po_qty,2,'.','');
                    $po->invoice_qty = '';
                    $po->cartons = '';
                    $po->value = '';
                    $po->gs_upx = '';
                    $po->gs_value = '';
                    $po->type = '';
                    $po->clr_id = $p->clr_id;
                    $po->clr_code = $p->clr_code;
                    $po->size = '';
                    $po->hs_code_id = '';
                    $po->fabric_code = '';
                    $po->mon = '';
                    $po->cat_no = '';
                    $po->ware_id = '';
                    $po->unit_id = '';
                    return $po;
                })->values()->all();
                return $lc;
            })->values()->all();

            $data->lc_list = $file_data;
        }else{
            $data->lc_list = [];
        }
        return response()->json($data);
    }


    public function notify_party_list(int $country_id,int $buyer_id)
    {
        $data['status'] = false;
        try {
            $data['value'] = DB::table('mr_buyer_notify_parties')
            ->select('id','name','address')
            ->where([['mr_buyer_id',$buyer_id],['country_id',$country_id]])
            ->get();
            if(!$data['value']->isEmpty())
            {
                $data['status'] = true;
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

}
