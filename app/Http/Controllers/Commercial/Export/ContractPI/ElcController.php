<?php
namespace App\Http\Controllers\Commercial\Export\ContractPI;

use Illuminate\Http\Request;
use App\Models\Commercial\ELC;
use App\Models\Merch\ContractPI;
use Illuminate\Support\Facades\DB;
use App\Models\Commercial\ELCAmend;
use App\Http\Controllers\Controller;
use App\Models\Commercial\SalesContract;
use App\Exports\Commercial\ExportEntryExcel;
use App\Http\Resources\Merchandise\ContractPIResources;
use App\Models\Commercial\ELCAmendPO;
use App\Models\Merch\PurchaseOrder;
use Rap2hpoutre\FastExcel\FastExcel;
class ElcController extends Controller
{
    public function __construct()
    {
        ini_set('zlib.output_compression', 1);
    }
    public function index()
    {
        $data['buyers'] = DB::table('mr_buyer')->select('b_id','b_name')->orderBy('b_name','asc')->get();
        $data['banks'] = DB::table('bank')->where('status',1)->select('bank_name', 'id')->orderBy('bank_name','asc')->get();
        return view('commercial.export.elc.index',compact('data'));
    }

    public function getList(Request $request)
    {
        $data = DB::table('mbmcomm.elc AS a')
            ->select( 'a.*','f.file_no','b.b_shortname','bb.bank_name as buyer_bank','lb.bank_name as lean_bank',
            DB::raw("CASE
                WHEN DATE_ADD(a.expiry_date, INTERVAL 2 MONTH) < CURDATE() THEN 'Initial File Closed'
                ELSE 'Open'
            END AS file_closing_status"))
            ->leftJoin('mr_buyer AS b', 'a.buyer_id', 'b.b_id')
            ->leftJoin('cm_file AS f', 'a.file_id', 'f.id')
            ->leftJoin('bank AS bb', 'a.buyer_bank_id', 'bb.id')
            ->leftJoin('bank AS lb', 'a.lean_bank_id', 'lb.id')
            ->when($request->filled('elc_no'), function ($q) use ($request) {
                $q->where('a.elc_no', $request->sc_id);
            })
            ->when($request->filled('file_id'), function ($q) use ($request) {
                $q->where('a.file_id', $request->file_id);
            })
            ->when($request->filled('buyer_id'), function ($q) use ($request) {
                $q->where('a.buyer_id', $request->buyer_id);
            })
            ->when($request->filled('expiry_date_from') && $request->filled('expiry_date_to'), function ($q) use ($request) {
                $q->whereBetween('a.expiry_date', [$request->expiry_date_from, $request->expiry_date_to]);
            })
            ->when($request->filled('last_shipment_date_from') && $request->filled('last_shipment_date_to'), function ($q) use ($request) {
                $q->whereBetween('a.lsd', [$request->last_shipment_date_from, $request->last_shipment_date_to]);
            })
            ->when($request->filled('file_closing_status'), function ($q) use ($request) {
                $q->having('file_closing_status', '=', $request->file_closing_status);
            })
            ->when($request->filled('search'), function ($q) use ($request) {
                $q->where('a.elc_no', 'like', "%{$request->search}%")
                    ->orWhere('f.file_no', 'like', "%{$request->search}%")
                    ->orWhere('b.b_shortname', 'like', "%{$request->search}%")
                    ->orWhere('b.b_name', 'like', "%{$request->search}%");
            })
            ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
                $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
            })
            ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
                $q->orderByDesc('a.id');
            });

        if(isset($request->excel) && $request->excel == 'download') {
            $data = $data->get();

            return $this->excelDownload($data);
        }

        if ($request->per_page == 'All' && $data->count() > 0) {
            $per_page = $data->count();
        } else if ($request->per_page == 'All' && $data->count() == 0) {
            $per_page = 1;
        } else {
            $per_page = $request->per_page;
        }

        $data = $data->paginate($per_page);

        return new ContractPIResources($data, []);
    }

    private function excelDownload($data)
    {
        $filename = storage_path('elc-list.xlsx');
       (new FastExcel($data))->export($filename, function($q){
            return [
                'File No.' => $q->file_no,
                'Buyer' => $q->b_shortname,
                'ELC No' => $q->elc_no,
                'ELC Date' => $q->elc_date,
                'Expiry Date' => $q->expiry_date,
                'Last Shipment Date' => $q->lsd,
                'File Closing Status' => $q->file_closing_status,
                'ELC Value' => (float) $q->total_value,
                'Buyer Bank' => $q->buyer_bank,
                'Negotiating Bank' => $q->lean_bank,
            ];
        });
        return response()->download($filename)->deleteFileAfterSend(true);
    }

    public function store(Request $request)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            // dd($request->all());
            $check_lc_number_exist = ELC::where('elc_no',$request->elc_no)->count();
            if($check_lc_number_exist > 0)
            {
                $data['message'] = 'This ELC No, is already exist!';
            }else{
                $collection = collect($request->all())->only(["file_id","buyer_id","buyer_bank_id","buyer_bank_branch_id",
                "lean_bank_id","lean_bank_branch_id","elc_no","elc_date","expiry_date","total_value","lsd"])->merge([
                    'sc_id' => implode(',',$request->sc_id),
                    'created_by'=>auth()->user()->id
                ])->all();
                $elc = ELC::create($collection);
                if($elc)
                {
                    if(count($request->amends) > 0)
                    {
                        foreach ($request->amends as $value) {
                            $amend = ELCAmend::create(collect($value)->only(['amend_no','total_qty','total_value'])
                            ->merge(['elc_id'=>$elc->id,'sales_contracts'=>implode(',',collect($value['items'])->pluck('sc_id')->unique()->filter()->all())])->all());
                            PurchaseOrder::whereIn('po_id',collect($value['items'])->pluck('po_id')->all())->update(['elc_id'=>$elc->id,'elc_status'=>1]);
                            $elc_amend_po = [];
                            foreach ($value['items'] as $po) {
                                $elc_amend_po[$po['po_id']] =  collect($po)->only(['elc_po_qty','elc_po_price','elc_po_value','sc_id'])->merge(["elc_id" => $elc->id])->all();
                            }
                            $elc_amend = ELCAmend::with('amend_po')->find($amend->id);
                            if(count($elc_amend_po) > 0)
                            {
                                $elc_amend->amend_po()->sync($elc_amend_po);
                            }
                        }
                    }
                    $data['type']    = 'success';
                    $data['message'] = "Data saved successfully";
                }else{
                    $data['message'] = "Failed to save data!";
                }
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function update(Request $request,int $id)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            // dd($request->all());
            $check_lc_number_exist = ELC::where([['elc_no',$request->elc_no],['id','<>',$id]])->count();
            if($check_lc_number_exist > 0)
            {
                $data['message'] = 'This ELC No, is already exist!';
            }else{
                $collection = collect($request->all())->only(["file_id","buyer_id","buyer_bank_id","buyer_bank_branch_id","lean_bank_id",
                "lean_bank_branch_id","elc_no","elc_date","expiry_date","total_value","lsd"])->merge([
                    'updated_by'=>auth()->user()->id,
                    'sc_id' => implode(',',$request->sc_id)
                ])->all();
                $elc = ELC::with('has_elc_amend','elc_po_list')->find($id);
                if($elc->update($collection))
                {
                    $elc_old_child    = collect($elc->has_elc_amend)->pluck('id')->all();
                    $elc_new_child    = collect($request->amends)->pluck('id')->filter()->all();
                    $elc_remove_child = array_diff($elc_old_child,$elc_new_child);

                    $elc_old_po    = collect($elc->elc_po_list)->pluck('po_id')->all();
                    $elc_new_po    = [];
                    if(count($request->amends) > 0)
                    {
                        foreach ($request->amends as $value) {

                            $amend_data = collect($value)->only(['amend_no','total_qty','total_value'])->merge(['elc_id'=>$elc->id,'sales_contracts'=>implode(',',collect($value['items'])->pluck('sc_id')->unique()->filter()->all())])->all();
                            if(isset($value['id']) && !empty($value['id']))
                            {
                                $amend = ELCAmend::with('amend_po')->find($value['id']);
                                $amend->update($amend_data);
                            }else{
                                $amend = ELCAmend::create($amend_data);
                                $amend = ELCAmend::with('amend_po')->find($amend->id);
                            }
                            $elc_amend_po = [];
                            foreach ($value['items'] as $po) {
                                $elc_new_po[] = $po['po_id'];
                                $elc_amend_po[$po['po_id']] =  collect($po)->only(['elc_po_qty','elc_po_price','elc_po_value','sc_id'])->merge(["elc_id" => $elc->id])->all();
                            }
                            PurchaseOrder::whereIn('po_id',collect($value['items'])->pluck('po_id')->all())->update(['elc_id'=>$id,'elc_status'=>1]);
                            if(count($elc_amend_po) > 0)
                            {
                                $amend->amend_po()->sync($elc_amend_po);
                            }
                        }
                    }
                    $elc_remove_po = array_diff($elc_old_po,$elc_new_po);
                    if(count($elc_remove_po) > 0)
                    {
                        PurchaseOrder::whereIn('po_id',$elc_remove_po)->update(['elc_id'=>'','elc_status'=>0]);
                    }
                    if(count($elc_remove_child) > 0)
                    {
                        ELCAmendPO::where('elc_id',$elc->id)->whereIn('amend_id',$elc_remove_child)->delete();
                        ELCAmend::where('elc_id',$elc->id)->whereIn('id',$elc_remove_child)->delete();
                    }
                    $data['type'] = 'success';
                    $data['message'] = "Data saved successfully";
                }else{
                    $data['message'] = "Failed to save data!";
                }
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function show(int $id)
    {
        $data['type'] = 'error';
        $data['message'] = '';
        try {
            $master = DB::table('mbmcomm.elc AS a')
                ->select( 'a.*','f.file_no','b.b_shortname','bb.bank_name as buyer_bank','lb.bank_name as lean_bank')
                ->leftJoin('mr_buyer AS b', 'a.buyer_id', 'b.b_id')
                ->leftJoin('cm_file AS f', 'a.file_id', 'f.id')
                ->leftJoin('bank AS bb', 'a.buyer_bank_id', 'bb.id')
                ->leftJoin('bank AS lb', 'a.lean_bank_id', 'lb.id')
                ->where('a.id',$id)
                ->first();
            $master->sc_id = collect(explode(',',$master->sc_id))->map(function($q){
                return (int) $q;
            })->all();
            $amends = DB::table('mbmcomm.elc_amends')->select('id','amend_no','total_qty','total_value')->where('elc_id',$id)->get();
            $elc_po_data = DB::table('mbmcomm.elc_amend_po as epo')
                    ->leftJoin('mr_purchase_order as po','epo.po_id','po.po_id')
                    ->leftJoin('mr_order_entry as ord', 'po.mr_order_entry_order_id', '=', 'ord.order_id')
                    ->leftJoin('mr_style as st', 'ord.mr_style_stl_id', '=', 'st.stl_id')
                    ->leftJoin('mr_material_color as m','po.clr_id','=','m.clr_id')
                    ->leftJoin('cm_sales_contract as sc', 'epo.sc_id', '=', 'sc.id')
                    ->leftjoin('mr_country as c', 'po.po_delivery_country', '=', 'c.cnt_id')
                    ->where('epo.elc_id',$id)
                    ->select(
                        'po.po_id', 'po.po_no', 'po.po_ex_fty as fob_date', 'po.selling_fob as upx', 'po.po_qty','po.export_qty', 'ord.order_code',
                    'c.cnt_name','st.stl_no','m.clr_name','po.material_group','epo.elc_id','epo.amend_id',
                    'epo.elc_po_qty','epo.elc_po_price','epo.elc_po_value','epo.sc_id','po.elc_status','sc.lc_contract_no as sc_no')
                    ->orderBy('epo.id','asc')
                    ->get()
                    ->groupBy('amend_id');
            $master->amends = collect($amends)->map(function($q,$key) use ($elc_po_data){
                $q->items = isset($elc_po_data[$q->id]) ? $elc_po_data[$q->id] : [];
                $q->total_po_qty = collect($q->items)->count() > 0 ? collect($q->items)->sum('elc_po_qty') : 0;
                $q->total_po_value = collect($q->items)->count() > 0 ? number_format(collect($q->items)->sum('elc_po_value'),2,'.','') : 0;
                unset($q->sales_contracts);
                return $q;
            })->values();

            $data['master'] = $master;
            if($master)
            {
                $data['type'] = 'success';

            }else{
                $data['message'] = 'No Data Found';
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }

        return response()->json($data);
    }

    public function contract_list(int $file_id)
    {
        $sales_contracts = SalesContract::with('last_locked_amend')->where('file_no_id',$file_id)->get();
        $data = collect([]);
        if(!$sales_contracts->isEmpty())
        {
            $data = collect($sales_contracts)->map(function($q){
                return (object)[
                    'sc_id' => $q->id,
                    'sc_no' => $q->lc_contract_no,
                    'sc_date' => $q->contract_issue_date,
                    'close_date' => $q->close_date,
                    'sc_value' => number_format(optional($q->last_locked_amend)->contract_value,2,'.','')
                ];
            })->values();
        }
        return response()->json($data);
    }

    public function contract_po_list(Request $request)
    {

        $sc_id = $request->sc_id;
        $elc_id = $request->elc_id;
        $elc_amend_id = $request->elc_amend_id;
        $po_list = collect([]);
        $po_data = DB::table('mr_purchase_order as po')
            ->join('cm_sales_contract_order as o', 'po.mr_order_entry_order_id', '=', 'o.mr_order_entry_order_id')
            ->join('cm_sales_contract_amend as sa', 'o.cm_sales_contract_amend_id', '=', 'sa.id')
            ->join('mr_order_entry as ord', 'po.mr_order_entry_order_id', '=', 'ord.order_id')
            ->join('mr_style as st', 'ord.mr_style_stl_id', '=', 'st.stl_id')
            ->leftJoin('mr_material_color as m','po.clr_id','=','m.clr_id')
            ->join('cm_sales_contract as sc', 'o.cm_sales_contract_id', '=', 'sc.id')
            ->leftjoin('mr_country as c', 'po.po_delivery_country', '=', 'c.cnt_id')
            ->leftjoin('mbmcomm.elc_amend_po as epo', 'po.po_id', '=', 'epo.po_id')
            ->whereIn('sc.id', $sc_id)
            // ->where('po.elc_status','<>',1)
            ->select(
                'po.po_id', 'po.po_no', 'po.po_ex_fty as fob_date', 'po.selling_fob as upx', 'po.po_qty','po.export_qty', 'ord.order_code',
                'c.cnt_name','st.stl_no','m.clr_name','o.cm_sales_contract_amend_id','po.material_group',
                'epo.elc_id','epo.amend_id','sc.lc_contract_no as sc_no',
                // 'epo.elc_po_qty as epo_qty',
                DB::raw("(SELECT IFNULL(SUM(eap.elc_po_qty),0) FROM  mbmcomm.elc_amend_po as eap WHERE eap.po_id = po.po_id) as epo_qty"),
                'po.po_qty as elc_po_qty','po.selling_fob as elc_po_price','ord.mr_buyer_b_id',
                DB::raw("REPLACE(FORMAT((CASE WHEN ord.mr_buyer_b_id = 51 THEN ((po.po_qty * po.selling_fob) - ((po.po_qty * po.selling_fob) * 0.07))
                 ELSE (po.po_qty * po.selling_fob) END),2),',','') as elc_po_value"),'sc.id as sc_id','po.elc_status',
            )
            ->orderBy('po.po_id')
            ->orderByDesc('o.cm_sales_contract_amend_id')
            ->get();



        if(collect($po_data)->count() > 0)
        {

            $po_list = collect($po_data)->groupBy('po_id')->map(function($q){
                $pi = (Object)[];
                $pi = collect($q)->first();
                $epo_qty = $pi->epo_qty;
                if($epo_qty > 0)
                {
                    $pi->elc_po_qty = ($pi->po_qty - $epo_qty);
                    $pi->elc_po_value = $pi->mr_buyer_b_id == 51 ? number_format(($pi->elc_po_qty * $pi->elc_po_price) * 0.07,2,'.','') : number_format($pi->elc_po_qty * $pi->elc_po_price,2,'.','');
                }
                unset($pi->epo_qty,$pi->mr_buyer_b_id);
                return $pi;
            })->where('elc_po_qty','>',0)->values();
        }

        if($elc_id && $elc_amend_id)
        {
            $elc_po_data = DB::table('mbmcomm.elc_amend_po as epo')
                ->join('mr_purchase_order as po', 'epo.po_id', '=', 'po.po_id')
                ->join('mr_order_entry as ord', 'po.mr_order_entry_order_id', '=', 'ord.order_id')
                ->join('mr_style as st', 'ord.mr_style_stl_id', '=', 'st.stl_id')
                ->leftJoin('mr_material_color as m','po.clr_id','=','m.clr_id')
                ->join('cm_sales_contract as sc', 'epo.sc_id', '=', 'sc.id')
                ->leftjoin('mr_country as c', 'po.po_delivery_country', '=', 'c.cnt_id')
                ->where([['epo.elc_id',$elc_id],['epo.amend_id',$elc_amend_id]])
                ->select(
                    'po.po_id', 'po.po_no', 'po.po_ex_fty as fob_date', 'po.selling_fob as upx', 'po.po_qty','po.export_qty', 'ord.order_code',
                    'c.cnt_name','st.stl_no','m.clr_name','po.material_group','epo.elc_id','epo.amend_id',
                    'epo.elc_po_qty','epo.elc_po_price','epo.elc_po_value','epo.sc_id','po.elc_status','sc.lc_contract_no as sc_no'
                )
                ->orderBy('epo.id','asc')
                ->get();
            if(collect($elc_po_data)->count() > 0)
            {
                $po_list = collect($po_list)
                ->where('amend_id','<>',$elc_amend_id)
                ->whereNotIn('po_id',collect($elc_po_data)->pluck('po_id')->all())
                ->merge(collect($elc_po_data)->values());
            }
        }
        return response()->json($po_list->sortBy('fob_date')->values());
    }

    public function file_list(string $search_text)
    {
        $file_list = DB::table('cm_file')
        ->select('id','file_no')
        ->where('file_no',"LIKE","%{$search_text}%")
        ->get();
        return response()->json($file_list);
    }


    public function elc_amend_po_list(Request $request)
    {
        $data['status'] = 'error';
        try {
            $amend_id = $request->amend_id;
            $sc_id    = $request->sc_id;
            $elc_po = DB::table('mbmcomm.elc_amend_po as epo')
            ->join('mr_purchase_order as po', 'epo.po_id', '=', 'po.po_id')
            ->join('mr_order_entry as ord', 'po.mr_order_entry_order_id', '=', 'ord.order_id')
            ->join('mr_style as st', 'ord.mr_style_stl_id', '=', 'st.stl_id')
            ->leftJoin('mr_material_color as m','po.clr_id','=','m.clr_id')
            ->join('cm_sales_contract as sc', 'epo.sc_id', '=', 'sc.id')
            ->leftjoin('mr_country as c', 'po.po_delivery_country', '=', 'c.cnt_id')
            ->select(
                'po.po_no', 'po.po_ex_fty as fob_date', 'po.selling_fob as upx', 'po.po_qty','po.export_qty', 'ord.order_code',
                'c.cnt_name','st.stl_no','m.clr_name','po.material_group','epo.elc_po_qty','epo.elc_po_price','epo.elc_po_value'
            )
            ->where('epo.amend_id',$amend_id)
            ->when($sc_id,function($q) use ($sc_id){
                $q->where('epo.sc_id', $sc_id);
            })
            ->orderBy('epo.id','asc')
            ->get();
            if(!$elc_po->isEmpty())
            {
                $data['master'] = $elc_po;
                $data['status'] = 'success';
            }else{
                $data['message'] = 'Failed to load data!';
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function elc_forwarding_report(Request $request)
    {
        $elc_id = $request->elc_id;
        $amend_id = $request->amend_id;
        $elc = DB::table('mbmcomm.elc as e')
        ->join('bank as b','e.lean_bank_id','b.id')
        ->join('bank_branch as bb','e.lean_bank_branch_id','bb.id')
        ->join('mr_buyer as byr','e.buyer_id','byr.b_id')
        ->join('cm_file as f','e.file_id','f.id')
        ->join('hr_unit as u','f.hr_unit','u.hr_unit_id')
        ->selectRaw("e.id,e.elc_no,DATE_FORMAT(e.elc_date,'%d-%b-%Y') as elc_date,f.file_no,byr.b_name,e.file_id,e.buyer_id,
        byr.b_shortname,b.bank_name,b.short_code,STRIP_TAGS(bb.address) as bank_address,e.sc_id,u.hr_unit_name,u.hr_unit_short_name,u.hr_unit_logo,u.hr_unit_address,u.hr_unit_telephone")
        ->where('e.id',$elc_id)
        ->first();

        $amend = ELCAmend::findOrFail($amend_id);
        $sales_contracts = SalesContract::with('last_locked_amend')->whereIn('id',explode(',',$amend->sales_contracts))->get();
        $elc->prev_amend_value = 0;
        if($sales_contracts->isEmpty() && $amend->amend_no != 0)
        {
            $prev_amend = ELCAmend::where(['elc_id'=>$elc_id,'amend_no'=>($amend->amend_no-1)])->first();
            $sales_contracts = SalesContract::with('last_locked_amend')->whereIn('id',explode(',',$prev_amend->sales_contracts))->get();
        }
        $sc_list = [];
        $sc_no   = [];
        foreach ($sales_contracts as $value) {
            $sc_no[]   = $value->lc_contract_no;
            $sc_list[] = $value->lc_contract_no.' DATED '.date('d-M-Y',strtotime($value->contract_issue_date));
        }

        $elc->sc_text = count($sc_list) > 2 ? rtrim(implode(", ",$sc_list),", ") : rtrim(implode(" AND ",$sc_list)," AND ");
        $elc->sc_no   = rtrim(implode("<br> ",$sc_no),"<br> ");
        $elc->subject_sc_no   = rtrim(implode(", ",$sc_no),", ");
        $elc->code = $elc->file_no.'/'.$elc->b_shortname.'/'.date('Y');
        $elc->current_date = date('M d, Y');


        $elc->amend_no = $amend->amend_no;
        $elc->amend_value = number_format($amend->total_value,2,'.',',');
        if(!empty($prev_amend))
        {
            $elc->prev_amend_value = isset($prev_amend->total_value) ? number_format($prev_amend->total_value,2,'.',',') : '0.00';
        }
        if($amend->amend_no === '0')
        {
            $elc->elc_value = number_format($amend->total_value,2,'.',',');
        }else{
            $elc->elc_value = number_format(ELCAmend::where('elc_id',$elc_id)->whereBetween('amend_no',['0',$amend->amend_no])->sum('total_value'),2,'.',',');
        }


        $file_previous_all_elc = collect(DB::table('mbmcomm.elc as e')
        ->join('mr_buyer as b','e.buyer_id','b.b_id')
        ->join('mbmcomm.elc_amends as ea','e.id','ea.elc_id')
        ->select(
            'e.id',
            'e.elc_no',
            'b.b_name',
            'b.b_shortname',
            'ea.amend_no',
            'ea.total_value'
        )
        ->where([['e.file_id', $elc->file_id],['e.buyer_id',$elc->buyer_id]])
        ->where('e.id','<>',$elc->id)
        ->whereIn('ea.amend_no', function($query) {
            $query->select(DB::raw('MAX(amend_no)'))
                ->from('mbmcomm.elc_amends')
                ->whereColumn('elc_id', 'e.id')
                ->groupBy('elc_id');
        })
        ->orderBy('ea.amend_no', 'desc')
        ->orderBy('e.elc_date','asc')
        ->get())->sortBy('amend_no')->map(function($q){
            $q->amend_no = $q->amend_no != '0' ? sprintf("%02d", $q->amend_no) : 'MAIN';
            $q->total_value = number_format($q->total_value,2,'.',',');
            return $q;
        });
        $elc->file_previous_all_elc = $file_previous_all_elc;
        return response()->json($elc);

    }

    public function amend_list(int $id)
    {
        $elc_amends = ELCAmend::where('elc_id',$id)->get();
        return response()->json($elc_amends);
    }
}

?>
