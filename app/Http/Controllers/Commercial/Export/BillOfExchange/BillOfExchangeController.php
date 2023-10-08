<?php

namespace App\Http\Controllers\Commercial\Export\BillOfExchange;

use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Models\Commercial\ExportMaster;
use App\Models\Commercial\Bank\BillOfExchange;
use App\Models\Commercial\Export\CfForwarding;
use Illuminate\Http\Resources\Json\JsonResource;

class BillOfExchangeController extends Controller
{
    //
    public function index()
    {
        $exports = DB::table('mbmcomm.export_master as a')
                        ->leftJoin('mbmcomm.bill_of_exchanges as boe', 'boe.id', 'a.boe_id')
                        ->leftJoin('cm_sales_contract as b', 'a.cm_sales_contract_id', '=', 'b.id')
                        ->leftJoin('bank as btb_bnk', 'b.btb_bank_id', '=', 'btb_bnk.id')
                        ->leftJoin('bank as lean_bnk', 'b.lc_open_bank_id', '=', 'lean_bnk.id')
                        ->leftJoin('bank_branch as bbb', 'b.buyer_bank_branch_id', '=', 'bbb.id')
                        ->leftJoin('bank_branch as lbb', 'b.lc_bank_branch_id', '=', 'lbb.id')
                        ->leftJoin('mbmcomm.elc as elc', 'a.elc_id', '=', 'elc.id')
                        ->leftJoin('mr_buyer as buyer', 'elc.buyer_id', '=', 'buyer.b_id')
                        ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
                        ->leftJoin('bank as buyerb', 'elc.buyer_bank_id', '=', 'buyerb.id')
                        ->leftJoin('bank_branch as buyerbb', 'elc.buyer_bank_branch_id', '=', 'buyerbb.id')
                        ->leftJoin('bank_branch as leanbb', 'elc.lean_bank_branch_id', '=', 'leanbb.id')
                        ->leftJoin('cm_file as file', 'a.file_id', '=', 'file.id')
                        ->leftJoin('mr_buyer as g', 'a.buyer_id', '=', 'g.b_id')
                        ->leftJoin('mr_country as des', 'a.country_id', '=', 'des.cnt_id')
                        ->select(
                            'a.id',
                            'a.boe_id',
                            'boe.code',
                            'boe.date',
                            'boe.total_value',
                            'a.invoice_no',
                            'file.file_no',
                            DB::raw("COALESCE(btb_bnk.bank_name,buyerb.bank_name) as buyer_bank"),
                            DB::raw("COALESCE(lean_bnk.bank_name,leanb.bank_name) as lean_bank"),
                            'a.total_invoice_value', 'des.cnt_name as country',
                            'a.elc_no',
                        )
                        ->whereNotNull('a.boe_id')
                        ->get()->groupBy('boe_id');

        $results = [];
        $serial = 1;
        $exports->map(function($export, $boeId) use (&$results, &$serial) {
            // dump($export, $boeId);
            if (!isset($results[$boeId])) {
                $results[$boeId] = [];
            }
            $export->map(function ($inv) use (&$results, &$serial) {
                $results[$inv->boe_id]['serial'] = $serial;
                $results[$inv->boe_id]['id'] = $inv->boe_id;
                $results[$inv->boe_id]['code'] = $inv->code;
                $results[$inv->boe_id]['date'] = $inv->date;
                $results[$inv->boe_id]['file'] = $inv->file_no;
                $results[$inv->boe_id]['buyer_bank'] = $inv->buyer_bank;
                $results[$inv->boe_id]['lean_bank'] = $inv->lean_bank;
                $results[$inv->boe_id]['total_value'] = $inv->total_value;
                if (!isset($results[$inv->boe_id]['invoices'])) {
                    $results[$inv->boe_id]['invoices'] = '';
                }
                $results[$inv->boe_id]['invoices'] .= $inv->invoice_no . ', ';
            });

            $serial++;
        });
        // $results = collect($results)->sortBy('serial');
        // dump($results);
        $data['bill_of_exchanges'] = $results;

        return view('commercial.export.bill_of_exchange.index', compact('data'));
    }

    public function search()
    {
        $exports = DB::table('mbmcomm.export_master as a')
                        ->leftJoin('mbmcomm.bill_of_exchanges as boe', 'boe.id', 'a.boe_id')
                        ->leftJoin('cm_sales_contract as b', 'a.cm_sales_contract_id', '=', 'b.id')
                        ->leftJoin('bank as btb_bnk', 'b.btb_bank_id', '=', 'btb_bnk.id')
                        ->leftJoin('bank as lean_bnk', 'b.lc_open_bank_id', '=', 'lean_bnk.id')
                        ->leftJoin('bank_branch as bbb', 'b.buyer_bank_branch_id', '=', 'bbb.id')
                        ->leftJoin('bank_branch as lbb', 'b.lc_bank_branch_id', '=', 'lbb.id')
                        ->leftJoin('mbmcomm.elc as elc', 'a.elc_id', '=', 'elc.id')
                        ->leftJoin('mr_buyer as buyer', 'elc.buyer_id', '=', 'buyer.b_id')
                        ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
                        ->leftJoin('bank as buyerb', 'elc.buyer_bank_id', '=', 'buyerb.id')
                        ->leftJoin('bank_branch as buyerbb', 'elc.buyer_bank_branch_id', '=', 'buyerbb.id')
                        ->leftJoin('bank_branch as leanbb', 'elc.lean_bank_branch_id', '=', 'leanbb.id')
                        ->leftJoin('cm_file as file', 'a.file_id', '=', 'file.id')
                        ->leftJoin('mr_buyer as g', 'a.buyer_id', '=', 'g.b_id')
                        ->leftJoin('mr_country as des', 'a.country_id', '=', 'des.cnt_id')
                        ->select(
                            'a.id',
                            'a.boe_id',
                            'boe.code',
                            'boe.date',
                            'boe.total_value',
                            'a.invoice_no',
                            'file.file_no',
                            DB::raw("COALESCE(btb_bnk.bank_name,buyerb.bank_name) as buyer_bank"),
                            DB::raw("COALESCE(lean_bnk.bank_name,leanb.bank_name) as lean_bank"),
                            'a.total_invoice_value', 'des.cnt_name as country',
                            'a.elc_no',
                        )
                        ->whereNotNull('a.boe_id');

        $exports = $exports->get()->groupBy('boe_id');

        $results = [];
        $serial = 1;
        $exports->map(function($export, $boeId) use (&$results, &$serial) {
            // dump($export, $boeId);
            if (!isset($results[$boeId])) {
                $results[$boeId] = [];
            }
            $export->map(function ($inv) use (&$results, &$serial) {
                $results[$inv->boe_id]['serial'] = $serial;
                $results[$inv->boe_id]['id'] = $inv->boe_id;
                $results[$inv->boe_id]['code'] = $inv->code;
                $results[$inv->boe_id]['date'] = $inv->date;
                $results[$inv->boe_id]['file'] = $inv->file_no;
                $results[$inv->boe_id]['buyer_bank'] = $inv->buyer_bank;
                $results[$inv->boe_id]['lean_bank'] = $inv->lean_bank;
                $results[$inv->boe_id]['total_value'] = $inv->total_value;
                if (!isset($results[$inv->boe_id]['invoices'])) {
                    $results[$inv->boe_id]['invoices'] = '';
                }
                $results[$inv->boe_id]['invoices'] .= $inv->invoice_no . ', ';
                $results[$inv->boe_id]['search'] = Str::lower($inv->boe_id.'-'.$inv->code.'-'.$inv->date.'-'.$inv->file_no.'-'.$inv->buyer_bank.'-'.$inv->lean_bank.'-'.$inv->total_value.'-'.$inv->invoice_no);
            });

            $serial++;
        });

        // if (request()->has('search') && strlen(request()->search) > 0) {
        //     $searchParams = request()->search;

        // }
        $searchParams = request()->has('search') && strlen(request()->search) > 0 ? request()->search : null;
        $results = collect($results)->filter(function($item) use ($searchParams) {
            if (!is_null($searchParams)) {
                // dd($item);
                if(strpos($item['search'], Str::lower($searchParams)) !== false){
                    return true;
                }
            } else {
                return true;
            }
        })->paginate(10);

        return JsonResource::collection($results);
        // $results = collect($results)->sortBy('serial');
        // dump($results);
        // $data['bill_of_exchanges'] = $results;

        // return view('commercial.export.bill_of_exchange.index', compact('data'));
    }

    public function store(Request $request)
    {
        if (!$request->has('exchange_date')) {
            throw new \Exception("Please specify date.");
        }
        // dd($request->all());
        $data['status'] = false;
        DB::beginTransaction();
        try {

            $billOfExchange = BillOfExchange::create([
                'code' => substr(str_shuffle("0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, 6).'-'.substr(str_shuffle("0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, 4),
                'date' => $request->exchange_date,
                'total_value' => collect($request->invoices)->sum('total_invoice_value'),
                'created_by'=>auth()->user()->id,
                'created_at'=>date('Y-m-d H:i:s'),
            ]);

            if (!$billOfExchange) {
                DB::rollback();
            }

            DB::table('mbmcomm.export_master')->whereIn('id',collect($request->invoices)->pluck('id')->all())->update(['boe_id' => $billOfExchange->id]);

            $data['status'] = true;
            $data['message'] = 'Data Saved Successfully';
        //     $data["value"] = $collection;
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
        if (!$request->has('id')) {
            throw new \Exception("Invalid update request.");
        }
        // dd($request->all());
        DB::beginTransaction();
        try {

            $exportMasterArray = DB::table('mbmcomm.export_master')
                                    ->where('boe_id', $request->id)
                                    ->pluck('id')
                                    ->unique()
                                    ->filter()
                                    ->all();

            $selectInvoiceArray = collect($request->invoices)->pluck('id')->all();
            $selectDiffArray = array_diff($exportMasterArray, $selectInvoiceArray);

            $billOfExchange = BillOfExchange::find($request->id)->update([
                'date' => $request->exchange_date,
                'total_value' => collect($request->invoices)->sum('total_invoice_value'),
                'updated_by'=>auth()->user()->id,
                'updated_at'=>date('Y-m-d H:i:s'),
            ]);

            if($billOfExchange) {
                ExportMaster::whereIn('id', collect($request->invoices)->pluck('id')->all())->update(['boe_id' => $request->id]);
            }

            if($selectDiffArray) {
                ExportMaster::whereIn('id', $selectDiffArray)->update(['boe_id' => null]);
            }

            $data['status'] = true;
            $data['message'] = 'Data Saved Successfully';

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }

        return response()->json($data);
    }

    public function edit(int $boeId)
    {
        $invoices = DB::table('mbmcomm.export_master as a')
                        ->leftJoin('cm_sales_contract as b', 'a.cm_sales_contract_id', '=', 'b.id')
                        ->leftJoin('bank as btb_bnk', 'b.btb_bank_id', '=', 'btb_bnk.id')
                        ->leftJoin('bank as lean_bnk', 'b.lc_open_bank_id', '=', 'lean_bnk.id')
                        ->leftJoin('bank_branch as bbb', 'b.buyer_bank_branch_id', '=', 'bbb.id')
                        ->leftJoin('bank_branch as lbb', 'b.lc_bank_branch_id', '=', 'lbb.id')
                        ->leftJoin('mbmcomm.elc as elc', 'a.elc_id', '=', 'elc.id')
                        ->leftJoin('mr_buyer as buyer', 'elc.buyer_id', '=', 'buyer.b_id')
                        ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
                        ->leftJoin('bank as buyerb', 'elc.buyer_bank_id', '=', 'buyerb.id')
                        ->leftJoin('bank_branch as buyerbb', 'elc.buyer_bank_branch_id', '=', 'buyerbb.id')
                        ->leftJoin('bank_branch as leanbb', 'elc.lean_bank_branch_id', '=', 'leanbb.id')
                        ->leftJoin('cm_file as file', 'a.file_id', '=', 'file.id')
                        ->leftJoin('mr_buyer as g', 'a.buyer_id', '=', 'g.b_id')
                        ->leftJoin('mr_country as des', 'a.country_id', '=', 'des.cnt_id')
                        ->leftJoin('mbmcomm.bill_of_exchanges as mboe', 'mboe.id', 'a.boe_id')
                        ->select(
                            'a.id',
                            'mboe.id as boe_id',
                            'mboe.total_value',
                            'mboe.date',
                            'a.invoice_no',
                            'file.file_no',
                            "g.b_name",
                            "a.buyer_id",
                            DB::raw("COALESCE(b.btb_bank_id,elc.buyer_bank_id) as buyer_bank_id"),
                            DB::raw("COALESCE(b.lc_open_bank_id,elc.lean_bank_id) as lean_bank_id"),
                            DB::raw("COALESCE(btb_bnk.bank_name,buyerb.bank_name) as buyer_bank"),
                            DB::raw("COALESCE(lean_bnk.bank_name,leanb.bank_name) as lean_bank"),
                                DB::raw("COALESCE(bbb.branch_name,buyerbb.branch_name) as buyer_bank_branch_name"),
                            DB::raw("COALESCE(bbb.address,buyerbb.address) as buyer_bank_branch_address"),
                            DB::raw("COALESCE(lbb.branch_name,leanbb.branch_name) as lc_bank_branch_name"),
                            DB::raw("COALESCE(lbb.address,leanbb.address) as lc_bank_branch_address"),
                            'a.total_invoice_value', 'des.cnt_name as country',
                            'a.elc_no',
                            DB::raw('DATE_FORMAT(a.elc_date,"%d-%m-%Y") as elc_date'),

                        )
                        ->where('mboe.id', $boeId)
                        // ->whereNotNull('a.boe_id')
                        ->get();

        return response()->json($invoices);
    }

    public function view(int $boeId)
    {
        $data = DB::table('mbmcomm.export_master as a')
                    ->leftJoin('cm_sales_contract as b', 'a.cm_sales_contract_id', '=', 'b.id')
                    ->leftJoin('bank as btb_bnk', 'b.btb_bank_id', '=', 'btb_bnk.id')
                    ->leftJoin('bank as lean_bnk', 'b.lc_open_bank_id', '=', 'lean_bnk.id')
                    ->leftJoin('bank_branch as bbb', 'b.buyer_bank_branch_id', '=', 'bbb.id')
                    ->leftJoin('bank_branch as lbb', 'b.lc_bank_branch_id', '=', 'lbb.id')
                    ->leftJoin('mbmcomm.elc as elc', 'a.elc_id', '=', 'elc.id')
                    ->leftJoin('mr_buyer as buyer', 'elc.buyer_id', '=', 'buyer.b_id')
                    ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
                    ->leftJoin('bank as buyerb', 'elc.buyer_bank_id', '=', 'buyerb.id')
                    ->leftJoin('bank_branch as buyerbb', 'elc.buyer_bank_branch_id', '=', 'buyerbb.id')
                    ->leftJoin('bank_branch as leanbb', 'elc.lean_bank_branch_id', '=', 'leanbb.id')
                    ->leftJoin('cm_file as file', 'a.file_id', '=', 'file.id')
                    ->leftJoin('hr_unit as c', 'file.hr_unit', '=', 'c.hr_unit_id')
                    ->leftJoin('mr_buyer as g', 'a.buyer_id', '=', 'g.b_id')
                    ->leftJoin('buyer_addresses as ba', 'a.buyer_address_id', '=', 'ba.id')
                    ->leftJoin('mr_country as des', 'a.country_id', '=', 'des.cnt_id')
                    ->leftJoin('mbmcomm.bill_of_exchanges as mboe', 'mboe.id', 'a.boe_id')
                    ->select(
                        'a.id','a.lc_type',
                        'c.hr_unit_name',
                        'mboe.id as boe_id',
                        'mboe.total_value',
                        'a.invoice_no',
                        'file.file_no',
                        "g.b_name",
                        "a.buyer_id",
                        DB::raw("COALESCE(b.btb_bank_id,elc.buyer_bank_id) as buyer_bank_id"),
                        DB::raw("COALESCE(b.lc_open_bank_id,elc.lean_bank_id) as lean_bank_id"),
                        DB::raw("COALESCE(btb_bnk.bank_name,buyerb.bank_name) as buyer_bank"),
                        DB::raw("COALESCE(lean_bnk.bank_name,leanb.bank_name) as lean_bank"),
                            DB::raw("COALESCE(bbb.branch_name,buyerbb.branch_name) as buyer_bank_branch_name"),
                        DB::raw("STRIP_TAGS(COALESCE(bbb.address,buyerbb.address)) as buyer_bank_branch_address"),
                        DB::raw("COALESCE(lbb.branch_name,leanbb.branch_name) as lc_bank_branch_name"),
                        DB::raw("STRIP_TAGS(COALESCE(lbb.address,leanbb.address)) as lc_bank_branch_address"),
                        'a.total_invoice_value', 'des.cnt_name as country',
                        'a.elc_no',
                        DB::raw('DATE_FORMAT(a.elc_date,"%d-%m-%Y") as elc_date'),
                         DB::raw("STRIP_TAGS(ba.address) as address"),'g.ageing'
                    )

                    ->where('a.boe_id',$boeId)
                    ->get();

        $invoice = $data->first();

        $results = [
            'total_value' => $invoice->total_value,
            'total_value_in_words' => convert_number_to_words($invoice->total_value, 'USD') . ' Only',
            'ageing' => $invoice->ageing,
            'address' => str_replace(array("\r", "\n"), '', strip_tags($invoice->address)),
            'buyer_bank' => $invoice->buyer_bank,
            'buyer_bank_address' => $invoice->buyer_bank_branch_address,
            'lean_bank' => $invoice->lean_bank,
            'lean_bank_address' => $invoice->lc_bank_branch_address,
            'buyer_id' => $invoice->buyer_id,
            // 'lc_date' => $invoice->elc_date,
            'unit' => $invoice->hr_unit_name,
            'lc_type' => $invoice->lc_type,
            'today' => Carbon::now()->format('d F, y')
        ];

        $results['invoices'] = implode(", ", $data->pluck('invoice_no')->toArray());
        $results['lc_no'] = array_unique($data->pluck('elc_no')->toArray());
        $results['lc_date'] = array_unique($data->pluck('elc_date')->toArray());
        // dd($results);

        // dd($data);

        return response()->json($results);
    }

    public function invoice_list(string $search_text)
    {
        $invoices = DB::table('mbmcomm.export_master as a')
                        ->leftJoin('cm_sales_contract as b', 'a.cm_sales_contract_id', '=', 'b.id')
                        ->leftJoin('bank as btb_bnk', 'b.btb_bank_id', '=', 'btb_bnk.id')
                        ->leftJoin('bank as lean_bnk', 'b.lc_open_bank_id', '=', 'lean_bnk.id')
                        ->leftJoin('bank_branch as bbb', 'b.buyer_bank_branch_id', '=', 'bbb.id')
                        ->leftJoin('bank_branch as lbb', 'b.lc_bank_branch_id', '=', 'lbb.id')
                        ->leftJoin('mbmcomm.elc as elc', 'a.elc_id', '=', 'elc.id')
                        ->leftJoin('mr_buyer as buyer', 'elc.buyer_id', '=', 'buyer.b_id')
                        ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
                        ->leftJoin('bank as buyerb', 'elc.buyer_bank_id', '=', 'buyerb.id')
                        ->leftJoin('bank_branch as buyerbb', 'elc.buyer_bank_branch_id', '=', 'buyerbb.id')
                        ->leftJoin('bank_branch as leanbb', 'elc.lean_bank_branch_id', '=', 'leanbb.id')
                        ->leftJoin('cm_file as file', 'a.file_id', '=', 'file.id')
                        ->leftJoin('mr_buyer as g', 'a.buyer_id', '=', 'g.b_id')
                        ->leftJoin('mr_country as des', 'a.country_id', '=', 'des.cnt_id')
                        ->select(
                            'a.id',
                            'a.invoice_no',
                            'file.file_no',
                            "g.b_name",
                            "a.buyer_id",
                            DB::raw("COALESCE(b.btb_bank_id,elc.buyer_bank_id) as buyer_bank_id"),
                            DB::raw("COALESCE(b.lc_open_bank_id,elc.lean_bank_id) as lean_bank_id"),
                            DB::raw("COALESCE(btb_bnk.bank_name,buyerb.bank_name) as buyer_bank"),
                            DB::raw("COALESCE(lean_bnk.bank_name,leanb.bank_name) as lean_bank"),
                                DB::raw("COALESCE(bbb.branch_name,buyerbb.branch_name) as buyer_bank_branch_name"),
                            DB::raw("COALESCE(bbb.address,buyerbb.address) as buyer_bank_branch_address"),
                            DB::raw("COALESCE(lbb.branch_name,leanbb.branch_name) as lc_bank_branch_name"),
                            DB::raw("COALESCE(lbb.address,leanbb.address) as lc_bank_branch_address"),
                            'a.total_invoice_value', 'des.cnt_name as country',
                            'a.elc_no',
                            DB::raw('DATE_FORMAT(a.elc_date,"%d-%m-%Y") as elc_date'),

                        )
                        ->where('a.invoice_no', "LIKE", "%{$search_text}%")
                        ->whereNull('a.boe_id')
                        ->whereIn('a.lc_type',[1,2])//1=Sales Contract,2=ELC
                        ->get();

        return response()->json($invoices);
    }
}
