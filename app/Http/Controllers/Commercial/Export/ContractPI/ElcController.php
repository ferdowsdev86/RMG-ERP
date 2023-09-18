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

class ElcController extends Controller
{
    public function index()
    {
        $data['buyers'] = DB::table('mr_buyer')->select('b_id','b_shortname')->get();
        $data['banks'] = DB::table('bank')->where('status',1)->select('bank_name', 'id')->get();
        return view('commercial.export.elc.index',compact('data'));
    }

    public function getList(Request $request)
    {
        $data = DB::table('mbmcomm.elc AS a')
            ->select( 'a.*','f.file_no','b.b_shortname','bb.bank_name as buyer_bank','lb.bank_name as lean_bank')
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

        if(in_array($request['type'],['csv','excel','pdf','print']))
        {
            $data = $data->get();
            if($request['type'] == 'csv')
            {
                // return Excel::download(new ExportEntryExcel($data, $columns), 'export-entry-list.csv');
            }
            if($request['type'] == 'excel')
            {
                // return Excel::download(new ExportEntryExcel($data, $columns), 'export-entry-list.xlsx');
            }
            if($request['type'] == 'pdf')
            {
                // $pdf = PDF::loadView('commercial.export.export_data.export_entry_list_pdf', compact('data', 'columns'));
                // return $pdf->download('export_entry.pdf');
            }
            if($request['type'] == 'print')
            {
                // return view('commercial.export.export_data.export_entry_list_print', compact('data', 'columns'));
            }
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
                $collection = collect($request->all())->only(["file_id","buyer_id","buyer_bank_id","buyer_bank_branch_id","lean_bank_id","lean_bank_branch_id","elc_no","elc_date","total_value"])->merge([
                    'created_by'=>auth()->user()->id
                ])->all();
                $elc = ELC::create($collection);
                if($elc)
                {
                    if(count($request->amends) > 0)
                    {
                        foreach ($request->amends as $value) {
                            $sales_contracts = implode(',',collect($value['items'])->pluck('sc_id')->all());
                            $amend = ELCAmend::create(collect($value)->only(['amend_no','total_qty','total_value'])->merge(['elc_id'=>$elc->id,'sales_contracts'=>$sales_contracts])->all());
                            $amend_po_list = collect([]);
                            foreach ($value['items'] as $sc) {
                                $amend_po_list = collect($amend_po_list)->merge($sc['sc_po']);
                            }
                            if(count($amend_po_list) > 0)
                            {
                                DB::table('mr_purchase_order')->whereIn('po_id',collect($amend_po_list)->pluck('po_id')->all())->update(['elc_id'=>$elc,'elc_status'=>1]);
                                $elc_amend_po = [];
                                foreach ($amend_po_list as $po) {
                                    $elc_amend_po[$po['po_id']] = collect($po)->except('po_id')->merge(['elc_id'=>$elc->id])->all();
                                }
                                $elc_amend = ELCAmend::with('amend_po')->find($amend->id);
                                if(count($elc_amend_po) > 0)
                                {
                                    $elc_amend->amend_po()->sync($elc_amend_po);
                                }
                            }
                        }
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
                $collection = collect($request->all())->only(["file_id","buyer_id","buyer_bank_id","buyer_bank_branch_id","lean_bank_id","lean_bank_branch_id","elc_no","elc_date","total_value"])->merge([
                    'updated_by'=>auth()->user()->id
                ])->all();
                $elc = ELC::with('has_elc_amend','elc_po_list')->find($id);
                if($elc->update($collection))
                {
                    $elc_old_child    = collect($elc->has_elc_amend)->pluck('id')->all();
                    $elc_new_child    = collect($request->amends)->pluck('id')->filter()->all();
                    $elc_remove_child = array_diff($elc_old_child,$elc_new_child);

                    $elc_old_po    = collect($elc->elc_po_list)->pluck('po_id')->all();

                    $elc_new_po    = collect([]);
                    if(count($request->amends) > 0)
                    {
                        foreach ($request->amends as $value) {
                            $sales_contracts = implode(',',collect($value['items'])->pluck('sc_id')->all());
                            $amend_po_list = collect([]);
                            foreach ($value['items'] as $sc) {
                                $amend_po_list = collect($amend_po_list)->merge($sc['sc_po']);
                                $elc_new_po = collect($elc_new_po)->merge($sc['sc_po']);
                            }
                            $amend_data = collect($value)->only(['amend_no','total_qty','total_value'])->merge(['elc_id'=>$elc->id,'sales_contracts'=>$sales_contracts])->all();
                            if(isset($value['id']) && !empty($value['id']))
                            {
                                $amend = ELCAmend::with('amend_po')->find($value['id']);
                                $amend->update($amend_data);
                            }else{
                                $amend = ELCAmend::create($amend_data);
                                $amend = ELCAmend::with('amend_po')->find($amend->id);
                            }
                            if(count($amend_po_list) > 0)
                            {
                                DB::table('mr_purchase_order')->whereIn('po_id',collect($amend_po_list)->pluck('po_id')->all())->update(['elc_id'=>$elc,'elc_status'=>1]);
                                $elc_amend_po = [];
                                foreach ($amend_po_list as $po) {
                                    $elc_amend_po[$po['po_id']] = collect($po)->except('po_id')->merge(['elc_id'=>$elc->id])->all();
                                }
                                if(count($elc_amend_po) > 0)
                                {
                                    $amend->amend_po()->sync($elc_amend_po);
                                }
                            }
                        }
                    }
                    $elc_remove_po = array_diff($elc_old_po,collect($elc_new_po)->pluck('po_id')->all());

                    if(count($elc_remove_po) > 0)
                    {
                        DB::table('mr_purchase_order')->whereIn('po_id',$elc_remove_po)->update(['elc_id'=>'','elc_status'=>0]);
                        ELCAmendPO::where('elc_id',$elc->id)->whereIn('po_id',$elc_remove_po)->delete();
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
            $sc_ids = collect([]);
            $amends = DB::table('mbmcomm.elc_amends')->select('id','amend_no','total_qty','total_value','sales_contracts')->where('elc_id',$id)->get();
            foreach ($amends as $amend) {
                $sc_ids = collect($sc_ids)->merge(explode(',',$amend->sales_contracts));
            }
            $elc_po_data = DB::table('mbmcomm.elc_amend_po as po')
                    ->where('elc_id',$id)
                    ->whereIn('amend_id',collect($amends)->pluck('id')->all())
                    ->select('po_id','sc_id','elc_po_qty','elc_po_price','elc_po_value','elc_id','amend_id')
                    ->get()
                    ->groupBy('sc_id');
            $sales_contracts = collect(SalesContract::with('last_locked_amend')->whereIn('id',$sc_ids)->get())->map(function($q) use ($elc_po_data){
                return (object)[
                    'sc_id' => $q->id,
                    'sc_no' => $q->lc_contract_no,
                    'sc_date' => $q->contract_issue_date,
                    'close_date' => $q->close_date,
                    'sc_value' => number_format(optional($q->last_locked_amend)->contract_value,2,'.',''),
                ];
            })->values();

            $master->amends = collect($amends)->map(function($q,$key) use ($sales_contracts,$elc_po_data){

                $sc_list = $q->sales_contracts ? collect($sales_contracts)->whereIn('sc_id',explode(',',$q->sales_contracts)) : collect([]);
                $q->items = $sc_list->count() > 0 ? collect($sc_list)->map(function($s) use ($q,$elc_po_data){
                    $sc = clone $s;
                    $po_list = isset($elc_po_data[$sc->sc_id]) ? collect($elc_po_data[$sc->sc_id])->where('amend_id',$q->id) : collect([]);
                    $sc->sc_po = $po_list->count() > 0 ? collect($po_list)->values()->all() : [];
                    $sc->total_po_qty = $po_list->count() > 0 ? $po_list->sum('elc_po_qty') : 0;
                    $sc->total_po_value = $po_list->count() > 0 ? number_format($po_list->sum('elc_po_value'),2,'.','') : 0;
                    return $sc;
                })->values() : collect([]);

                $q->total_po = collect($q->items)->count() > 0 ? collect($q->items)->reduce(function($carry, $item){
                    return $carry + count($item->sc_po);
                }, 0) : 0;
                $q->total_qty = collect($q->items)->count() > 0 ? collect($q->items)->sum('total_po_qty') : 0;
                $q->total_po_value = collect($q->items)->count() > 0 ? number_format(collect($q->items)->sum('total_po_value'),2,'.','') : 0;
                $q->total_sc_value = collect($q->items)->count() > 0 ? number_format(collect($q->items)->sum('sc_value'),2,'.','') : 0;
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
            ->where([['sc.id', $sc_id]])
            // ->where('po.elc_status','<>',1)
            ->select(
                'po.po_id', 'po.po_no', 'po.po_ex_fty as fob_date', 'po.selling_fob as upx', 'po.po_qty','po.export_qty', 'ord.order_code',
                'c.cnt_name','st.stl_no','m.clr_name','o.cm_sales_contract_amend_id','po.material_group',
                'epo.elc_id','epo.amend_id',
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
                if($epo_qty > 0 && ($pi->po_qty - $epo_qty) > 0)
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
                ->where([['epo.sc_id', $sc_id],['epo.elc_id',$elc_id],['epo.amend_id',$elc_amend_id]])
                ->select(
                    'po.po_id', 'po.po_no', 'po.po_ex_fty as fob_date', 'po.selling_fob as upx', 'po.po_qty','po.export_qty', 'ord.order_code',
                    'c.cnt_name','st.stl_no','m.clr_name','po.material_group','epo.elc_id','epo.amend_id',
                    'epo.elc_po_qty','epo.elc_po_price','epo.elc_po_value','epo.sc_id','po.elc_status'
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
}

?>
