<?php

namespace App\Http\Controllers\Commercial\Export\BankSubmission;

use DB,Validator;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Commercial\ExportMaster;
use App\Models\Commercial\BankDocSubmission;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;

class BankDocSubmissionController extends Controller
{
    public function index()
    {
        $exports = DB::table('mbmcomm.export_master')
        ->select('invoice_no','bank_doc_sub_id')
        ->whereNotNull('bank_doc_sub_id')
        ->get()
        ->groupBy('bank_doc_sub_id');

        $data['doc_submissions'] =  collect(DB::table('mbmcomm.bank_doc_submission as a')
        ->leftJoin('bank as b','a.bank_id','=','b.id')
        ->leftJoin('mr_buyer_notify_parties as np', 'a.notify_party_id', '=', 'np.id')
        ->select('a.*','np.name as np_name','b.bank_name')
        ->orderByDesc('a.id')
        ->get())->map(function($q) use ($exports){
            $export = isset($exports[$q->id]) ? $exports[$q->id]  : "";
            $q->invoice_no = collect($export)->count() > 0 ? implode(', ',collect($export)->pluck('invoice_no')->all()) : "";
            return $q;
        });

        $data['doc_headings'] = collect(DB::table('mbmcomm.bank_doc_headings')
        ->select('id','name','copies')
        ->get())->map(function($q){
            $q->checked = false;
            return $q;
        });
        $data['date'] = date('Y-m-d');
       return view('commercial.export.export_bank_submission.export_bank_doc_submission', compact('data'));
    }

    public function dataTable(Request $request)
    {
        $query = BankDocSubmission::with(['bank:id,bank_name','invoices:id,bank_doc_sub_id,invoice_no'])
        ->when($request->filled('search'), function ($q) use ($request) {
            $q->whereHas('bank',function($q)  use ($request){
                $q->where('bank_name', 'LIKE', "%{$request->search}%");
            })
            ->orWhereHas('invoices',function($q)  use ($request){
                $q->where('invoice_no', 'LIKE', "%{$request->search}%");
            });
        })
        ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
            $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
        })
        ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
            $q->orderByDesc('id');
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

    public function store(Request $request)
    {
        $data['status'] = false;
        DB::beginTransaction();
        try {
            $heading_data = [];
            if(count($request->heading_data)  > 0)
            {
                foreach ($request->heading_data as $key => $value) {
                    if(empty($value['id']))
                    {
                        $value['id'] = DB::table('mbmcomm.bank_doc_headings')->insertGetId([
                            'name' => $value['name'],'created_by' => auth()->user()->id,'created_at'=>date('Y-m-d H:i:s')
                        ]);
                    }else{
                        $value['id'] = (int) $value['id'];
                    }
                    $heading_data[] = collect($value)->except(['checked'])->all();

                }
            }
            $invoice = collect($request->invoices)->first();
            $doc_submission = BankDocSubmission::create([
                'code' => date('ymdHis'),
                'date'=> $request->date,
                'type'=> $request->type,
                'bank_id' => $invoice['lc_open_bank_id'],
                'hr_unit_id' => $invoice['unit_id'],
                'bank_branch_id' => $invoice['bank_branch_id'],
                'notify_party_id' => $invoice['notify_party_id'],
                'documents_headings' => json_encode($heading_data),
                'created_by'=>auth()->user()->id,
                'created_at'=>date('Y-m-d H:i:s'),
            ]);

            if($doc_submission)
            {
                ExportMaster::whereIn('id',collect($request->invoices)->pluck('id')->all())->update(['bank_doc_sub_id'=>$doc_submission->id]);
            }
            $exports = DB::table('mbmcomm.export_master')
            ->select('invoice_no','bank_doc_sub_id')
            ->where('bank_doc_sub_id', $doc_submission->id)
            ->get();

            $collection = DB::table('mbmcomm.bank_doc_submission as a')
            ->leftJoin('bank as b','a.bank_id','=','b.id')
            ->leftJoin('mr_buyer_notify_parties as np', 'a.notify_party_id', '=', 'np.id')
            ->select('a.*','np.name as np_name','b.bank_name')
            ->where('a.id', $doc_submission->id)
            ->first();
            $collection->invoice_no = collect($exports)->count() > 0 ? implode(', ',collect($exports)->pluck('invoice_no')->all()) : "";

            $data['status'] = true;
            $data['message'] = 'Data Saved Successfully';
            $data["value"] = $collection;
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }
    public function update(Request $request)
    {
        $data['status'] = false;
        DB::beginTransaction();
        try {
            ExportMaster::where('bank_doc_sub_id',$request->id)->update(['bank_doc_sub_id' => NULL]);
            $heading_data = [];
            if(count($request->heading_data)  > 0)
            {
                foreach ($request->heading_data as $key => $value) {
                    if(empty($value['id']))
                    {
                        $value['id'] = DB::table('mbmcomm.bank_doc_headings')->insertGetId([
                            'name' => $value['name'],'created_by' => auth()->user()->id,'created_at'=>date('Y-m-d H:i:s')
                        ]);
                    }else{
                        $value['id'] = (int) $value['id'];
                    }
                    $heading_data[] = collect($value)->except(['checked'])->all();

                }
            }
            $invoice = collect($request->invoices)->first();
            $doc_submission = BankDocSubmission::find($request->id)->update([
                'date'=> $request->date,
                'type'=> $request->type,
                'bank_id' => $invoice['lc_open_bank_id'],
                'hr_unit_id' => $invoice['unit_id'],
                'bank_branch_id' => $invoice['bank_branch_id'],
                'notify_party_id' => $invoice['notify_party_id'],
                'documents_headings' => json_encode($heading_data),
                'updated_by'=>auth()->user()->id,
                'updated_at'=>date('Y-m-d H:i:s'),
            ]);

            if($doc_submission)
            {
                ExportMaster::whereIn('id',collect($request->invoices)->pluck('id')->all())->update(['bank_doc_sub_id'=>$request->id]);
            }
            $exports = DB::table('mbmcomm.export_master')
            ->select('invoice_no','bank_doc_sub_id')
            ->where('bank_doc_sub_id', $request->id)
            ->get();

            $collection = DB::table('mbmcomm.bank_doc_submission as a')
            ->leftJoin('bank as b','a.bank_id','=','b.id')
            ->leftJoin('mr_buyer_notify_parties as np', 'a.notify_party_id', '=', 'np.id')
            ->select('a.*','np.name as np_name','b.bank_name')
            ->where('a.id', $request->id)
            ->first();
            $collection->invoice_no = collect($exports)->count() > 0 ? implode(', ',collect($exports)->pluck('invoice_no')->all()) : "";

            $data['status'] = true;
            $data['message'] = 'Data Saved Successfully';
            $data["value"] = $collection;
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function edit(int $id)
    {
        $invoices = DB::table('mbmcomm.export_master as a')
        ->leftJoin('cm_sales_contract as b', 'a.cm_sales_contract_id', '=', 'b.id')
        ->leftJoin('bank as lean_bnk', 'b.lc_open_bank_id', '=', 'lean_bnk.id')
        ->leftJoin('mbmcomm.elc as elc', 'a.elc_id', '=', 'elc.id')
        ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
        ->leftJoin('cm_file as f', 'a.file_id', '=', 'f.id')
        ->leftJoin('mr_country as des', 'a.country_id', '=', 'des.cnt_id')
        ->leftJoin('mr_buyer_notify_parties as np', 'a.notify_party_id', '=', 'np.id')
        ->leftJoin('mbmcomm.setup_shipping_mode as ssm', 'a.ship_mode_id', '=', 'ssm.id')
        ->select(
            'a.id',
            'a.staffing_date',
            'a.invoice_no', DB::raw('DATE_FORMAT(a.invoice_date,"%d-%m-%Y") as invoice_date'),
            'a.exp_no', DB::raw('DATE_FORMAT(a.exp_date,"%d-%m-%Y") as exp_date'),
            DB::raw("COALESCE(b.lc_bank_branch_id,elc.lean_bank_branch_id) as bank_branch_id"),
            DB::raw("COALESCE(b.lc_open_bank_id,elc.lean_bank_id) as lc_open_bank_id"),
            DB::raw("COALESCE(lean_bnk.bank_name,leanb.bank_name) as bank_name"),
            DB::raw("COALESCE(b.mr_buyer_b_id,elc.buyer_id) as mr_buyer_b_id"),
            'a.notify_party_id',
            'a.total_invoice_qty',
            'a.total_invoice_value',
            'f.hr_unit as unit_id',
            'np.name as np_name', 'des.cnt_name as destination','f.file_no','ssm.shipping_mode_name','a.ship_mode_id'
        )
        ->where('a.bank_doc_sub_id', $id)
        ->orderBy('a.invoice_no', 'asc')
        ->get();
        return response()->json($invoices);
    }

    public function view(int $id)
    {
        $data = DB::table('mbmcomm.bank_doc_submission as a')
            ->leftJoin('bank as b','a.bank_id','=','b.id')
            ->leftJoin('bank_branch as bb', 'a.bank_branch_id', '=', 'bb.id')
            ->leftJoin('mr_buyer_notify_parties as np', 'a.notify_party_id', '=', 'np.id')
            ->leftJoin('hr_unit as c', 'a.hr_unit_id', '=', 'c.hr_unit_id')
            ->select('a.*','np.name as np_name','b.bank_name','bb.address as bank_address',DB::raw('DATE_FORMAT(a.date,"%d-%b-%y") as date'), 'c.hr_unit_name',
            'c.hr_unit_short_name',
            'c.hr_unit_address',
            'c.hr_unit_logo',
            'c.hr_unit_telephone')
            ->where('a.id', $id)
            ->first();
        $data->date = strtoupper($data->date);
        $exports = DB::table('mbmcomm.export_master as a')
        ->leftJoin('buyer_addresses as bd', 'a.buyer_address_id', '=', 'bd.id')
        ->leftJoin('cm_sales_contract as b', 'a.cm_sales_contract_id', '=', 'b.id')
        ->leftJoin('bank as btb_bnk', 'b.btb_bank_id', '=', 'btb_bnk.id')
        ->leftJoin('bank_branch as bbb', 'b.buyer_bank_branch_id', '=', 'bbb.id')
        ->leftJoin('mbmcomm.elc as elc', 'a.elc_id', '=', 'elc.id')
        ->leftJoin('bank as buyerb', 'elc.buyer_bank_id', '=', 'buyerb.id')
        ->leftJoin('bank_branch as buyerbb', 'elc.buyer_bank_branch_id', '=', 'buyerbb.id')
        ->leftJoin('mbmcomm.setup_shipping_mode as ssm', 'a.ship_mode_id', '=', 'ssm.id')
        ->select('a.invoice_no',DB::raw('DATE_FORMAT(a.invoice_date,"%d-%b-%y") as invoice_date'),
        'a.elc_no',DB::raw("DATE_FORMAT(a.elc_date,'%d-%m-%Y') as elc_date"),
        'bd.address as buyer_address',
        DB::raw("COALESCE(btb_bnk.bank_name,buyerb.bank_name) as buyer_bank"),
        DB::raw("COALESCE(bbb.address,buyerbb.address) as buyer_bank_address"),
        'a.exp_no', DB::raw('DATE_FORMAT(a.exp_date,"%d-%b-%y") as exp_date'),'a.total_invoice_value','ssm.shipping_mode_name','a.ship_mode_id')
        ->where('a.bank_doc_sub_id',$id)
        ->get();
        $invoices = $exp_no = "";
        $total_value = 0;
        foreach ($exports as $value) {
            $invoices .= $value->invoice_no.', ';
            $exp_no .= $value->exp_no.' dated '.strtoupper($value->exp_date).', ';
            $total_value += $value->total_invoice_value;
        }
        $data->invoice = rtrim($invoices,', ');
        $data->exp_no = rtrim($exp_no,', ');
        $data->total_value = number_format($total_value,2,'.',',');
        $data->ship_mode = collect($exports)->first()->ship_mode_id;
        $data->elc_no = collect($exports)->first()->elc_no;
        $data->elc_date = collect($exports)->first()->elc_date;
        $data->buyer_address = collect($exports)->first()->buyer_address;
        $data->buyer_bank = collect($exports)->first()->buyer_bank;
        $data->buyer_bank_address = collect($exports)->first()->buyer_bank_address;
        if($data->type == 2)
        {
            $documents_headings = collect(json_decode($data->documents_headings))->map(function($q){
                if($q->id == 18)
                {
                    $q->sort_no = 1;
                }elseif ($q->id == 1) {
                    $q->sort_no = 2;
                }elseif ($q->id == 19) {
                    $q->sort_no = 3;
                }elseif ($q->id == 2) {
                    $q->sort_no = 4;
                }elseif ($q->id == 3) {
                    $q->sort_no = 5;
                }elseif ($q->id == 4) {
                    $q->sort_no = 6;
                }else{
                    $q->sort_no = 7;
                }
                return $q;
            })->sortBy('sort_no')->values();
            $data->documents_headings = json_encode($documents_headings);
        }
        return response()->json($data);
    }

    public function invoice_list(string $search_text)
    {
        $invoices = DB::table('mbmcomm.export_master as a')

        ->leftJoin('cm_sales_contract as b', 'a.cm_sales_contract_id', '=', 'b.id')
        ->leftJoin('bank as lean_bnk', 'b.lc_open_bank_id', '=', 'lean_bnk.id')

        ->leftJoin('mbmcomm.elc as elc', 'a.elc_id', '=', 'elc.id')
        ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')

        ->leftJoin('cm_file as f', 'a.file_id', '=', 'f.id')
        ->leftJoin('mr_country as des', 'a.country_id', '=', 'des.cnt_id')
        ->leftJoin('mr_buyer_notify_parties as np', 'a.notify_party_id', '=', 'np.id')
        ->leftJoin('mbmcomm.setup_shipping_mode as ssm', 'a.ship_mode_id', '=', 'ssm.id')
        ->select(
            'a.id',
            'a.staffing_date',
            'a.invoice_no', DB::raw('DATE_FORMAT(a.invoice_date,"%d-%m-%Y") as invoice_date'),
            'a.exp_no', DB::raw('DATE_FORMAT(a.exp_date,"%d-%m-%Y") as exp_date'),

            DB::raw("COALESCE(b.lc_bank_branch_id,elc.lean_bank_branch_id) as bank_branch_id"),
            DB::raw("COALESCE(b.lc_open_bank_id,elc.lean_bank_id) as lc_open_bank_id"),
            DB::raw("COALESCE(lean_bnk.bank_name,leanb.bank_name) as bank_name"),
            DB::raw("COALESCE(b.mr_buyer_b_id,elc.buyer_id) as mr_buyer_b_id"),

            'a.notify_party_id',
            'a.total_invoice_qty',
            'a.total_invoice_value',
            'f.hr_unit as unit_id',

            'np.name as np_name', 'des.cnt_name as destination','f.file_no','ssm.shipping_mode_name','a.ship_mode_id'
        )
        ->where('a.invoice_no', "LIKE", "%{$search_text}%")
        ->whereNull('bank_doc_sub_id')
        ->whereNotNull('a.ex_factory_date')
        ->orderBy('a.invoice_no', 'asc')
        ->get();
        return response()->json($invoices);
    }
}
