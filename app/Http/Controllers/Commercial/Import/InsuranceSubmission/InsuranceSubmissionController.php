<?php

namespace App\Http\Controllers\Commercial\Import\InsuranceSubmission;

use DB;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Commercial\Import\InsuranceSubmission;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;

class InsuranceSubmissionController extends Controller
{
    //
    public function index()
    {
        
        // $btbChild = DB::table('mbmcomm.btb_child')
        //     ->select(DB::raw("CONCAT(SUBSTRING_INDEX(SUBSTRING_INDEX(mc_code, '/', 4), '/', -1),'-',marine_cover_no) AS marine_cover_no"), 'insurance_submit_id')
        //     ->whereNotNull('insurance_submit_id')
        //     ->orderBy('insurance_serial_no', 'asc')
        //     ->get()
        //     ->groupBy('insurance_submit_id');

        // $data['insurance_submission'] = collect(DB::table('mbmcomm.import_insurance_submission')
        //     ->orderByDesc('id')
        //     ->get())->map(function ($q) use ($btbChild) {
        //     $export = isset($btbChild[$q->id]) ? $btbChild[$q->id] : "";
        //     $q->marine_cover_no = collect($export)->count() > 0 ? implode(', ', collect($export)->pluck('marine_cover_no')->all()) : "";
        //     return $q;
        // });

        $data['insurance_submission'] = [];

        $data['insurance_company_name'] = DB::table('mbmcomm.setup_insurance_company_name')
            ->orderByDesc('id')
            ->get();


        $data['date'] = date('Y-m-d');
        return view('commercial.import.insurance_submission.index', compact('data'));
    }

    public function dataTable(Request $request)
    {

        $query = DB::table('mbmcomm.btb_child as btc')
        ->select(
            'iis.id',
            'iis.code',
            'iis.date',
            'iis.total_invoice_value',
            'iis.total_premium_amount',
            DB::raw("GROUP_CONCAT(CONCAT(SUBSTRING_INDEX(SUBSTRING_INDEX(btc.mc_code, '/', 4), '/', -1),'-',btc.marine_cover_no) SEPARATOR ', ') AS marine_cover_no")
        )
        ->leftJoin('mbmcomm.import_insurance_submission as iis', 'iis.id', '=', 'btc.insurance_submit_id')
        ->when($request->filled('search'), function ($q) use ($request) {
            $q->where(function ($o) use ($request) {
                $o->where('iis.code', 'like', "%{$request->search}%")
                    ->orWhere('iis.date', 'like', "%{$request->search}%")
                    ->orWhere('iis.total_invoice_value', 'like', "%{$request->search}%")
                    ->orWhere('iis.total_premium_amount', 'like', "%{$request->search}%")
                    ->orWhereRaw("CONCAT(SUBSTRING_INDEX(SUBSTRING_INDEX(btc.mc_code, '/', 4), '/', -1),'-',btc.marine_cover_no) LIKE ?", ["%$request->search%"]);
            });
        })
        ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
            $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
        })
        ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
            $q->orderByDesc('iis.id');
        })
        ->whereNotNull('btc.insurance_submit_id')
        ->groupBy('iis.id', 'iis.code', 'iis.date', 'iis.total_invoice_value', 'iis.total_premium_amount')
        ->get();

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

            $invoice = collect($request->invoices)->first();
            $insuranceSubmission = InsuranceSubmission::create([
                'code' => date('ymdHis'),
                'total_invoice_value' => $request->total_invoice_value,
                'total_premium_amount' => $request->total_premium_amount,
                'date' => $request->date,
                'created_by' => auth()->user()->id,
                'created_at' => date('Y-m-d H:i:s'),
            ]);

            if ($insuranceSubmission) {
                if (count($request->invoices) > 0) {
                    foreach ($request->invoices as $key => $invoice) {
                        $btbChildUpdate =  DB::table('mbmcomm.btb_child')
                            ->where('id', $invoice['id'])
                            ->update([
                                'insurance_value' => $invoice['insurance_value'],
                                'receipt_no' => $invoice['receipt_no'],
                                'insurance_submit_id' => $insuranceSubmission->id,
                                'insurance_serial_no' => $key + 1
                            ]);
                    }
                }
            }



            $btbChild = DB::table('mbmcomm.btb_child')
                ->select(DB::raw("CONCAT(SUBSTRING_INDEX(SUBSTRING_INDEX(mc_code, '/', 4), '/', -1),'-',marine_cover_no) AS marine_cover_no"), 'insurance_submit_id')
                ->where('insurance_submit_id', $insuranceSubmission->id)
                ->orderBy('insurance_serial_no', 'asc')
                ->get();


            $collection = DB::table('mbmcomm.import_insurance_submission')
                ->where('id', $insuranceSubmission->id)
                ->first();

            $collection->invoice_no = collect($btbChild)->count() > 0 ? implode(', ', collect($btbChild)->pluck('marine_cover_no')->all()) : "";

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

            $btbChildArray = DB::table('mbmcomm.btb_child')
                ->where('insurance_submit_id', $request->id)
                ->pluck('id')
                ->unique()
                ->filter()
                ->all();


            $selectInvoiceArray = collect($request->invoices)->pluck('id')->all();
            $selectDiffArray = array_diff($btbChildArray, $selectInvoiceArray);



            $invoice = collect($request->invoices)->first();
            $insuranceSubmission = InsuranceSubmission::find($request->id)->update([
                'total_invoice_value' => $request->total_invoice_value,
                'total_premium_amount' => $request->total_premium_amount,
                'date' => $request->date,
                'updated_by' => auth()->user()->id,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);



            if ($insuranceSubmission) {
                if (count($request->invoices) > 0) {
                    foreach ($request->invoices as $key => $invoice) {
                        $btbChildUpdate =  DB::table('mbmcomm.btb_child')
                            ->where('id', $invoice['id'])
                            ->update([
                                'insurance_value' => $invoice['insurance_value'],
                                'receipt_no' => $invoice['receipt_no'],
                                'insurance_submit_id' => $request->id,
                                'insurance_serial_no' => $key + 1
                            ]);
                    }
                }


                if (count($selectDiffArray) > 0) {

                    $btbChildUpdate =  DB::table('mbmcomm.btb_child')
                        ->whereIn('id', $selectDiffArray)
                        ->update([
                            'insurance_value' => null,
                            'receipt_no' => null,
                            'insurance_submit_id' => null,
                            'insurance_serial_no' => null
                        ]);
                }
            }



            $btbChild = DB::table('mbmcomm.btb_child')
                ->select(DB::raw("CONCAT(SUBSTRING_INDEX(SUBSTRING_INDEX(mc_code, '/', 4), '/', -1),'-',marine_cover_no) AS marine_cover_no"), 'insurance_submit_id')
                ->where('insurance_submit_id', $request->id)
                ->orderBy('insurance_serial_no', 'asc')
                ->get();


            $collection = DB::table('mbmcomm.import_insurance_submission')
                ->where('id', $request->id)
                ->first();

            $collection->invoice_no = collect($btbChild)->count() > 0 ? implode(', ', collect($btbChild)->pluck('marine_cover_no')->all()) : "";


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
        $btb = DB::table('mbmcomm.btb_child as btc')
            ->select(
                'btc.id',
                'btc.insurance_value as insurance_value',
                'btc.mc_code',
                DB::raw("CONCAT(SUBSTRING_INDEX(SUBSTRING_INDEX(btc.mc_code, '/', 4), '/', -1),'-',btc.marine_cover_no) AS marine_cover_no"),
                'btc.marine_cover_date',
                'btm.insurance_company_id',
                'btm.lc_number',
                'btc.amend_value as total_amend_amount',
                'btc.receipt_no'
            )
            ->leftJoin('mbmcomm.btb_master as btm', 'btc.btb_master_id', 'btm.id')

            ->where('btc.insurance_submit_id', $id)
            ->orderBy('btc.id', 'asc')
            ->get();


        return response()->json($btb);
    }

    public function view(int $id)
    {
        $btb = DB::table('mbmcomm.btb_child as btc')
            ->select(
                'btc.id',
                'btc.insurance_value as insurance_value',
                'btc.mc_code',
                DB::raw("CONCAT(SUBSTRING_INDEX(SUBSTRING_INDEX(btc.mc_code, '/', 4), '/', -1),'-',btc.marine_cover_no) AS marine_cover_no"),
                'btc.marine_cover_date',
                'btm.insurance_company_id',
                'btm.lc_number',
                'btc.amend_value as total_amend_amount',
                'btc.receipt_no',
                'iis.total_invoice_value',
                'iis.total_premium_amount',
                'iis.date as submission_date'
            )
            ->leftJoin('mbmcomm.btb_master as btm', 'btc.btb_master_id', 'btm.id')
            ->leftJoin('mbmcomm.import_insurance_submission as iis', 'btc.insurance_submit_id', '=', 'iis.id')
            ->where('btc.insurance_submit_id', $id)
            ->orderBy('btc.id', 'asc')
            ->get();


        return response()->json($btb);
    }

    public function invoice_list(Request $request)
    {
        $insurance_company_id = $request->insurance_company_id;
        $search_text = $request->search_text;

        $btb = DB::table('mbmcomm.btb_child as btc')
            ->select(
                'btc.id',
                'btc.insurance_charge as insurance_value',
                'btc.mc_code',
                DB::raw("CONCAT(SUBSTRING_INDEX(SUBSTRING_INDEX(btc.mc_code, '/', 4), '/', -1),'-',btc.marine_cover_no) AS marine_cover_no"),
                'btc.marine_cover_date',
                'btm.insurance_company_id',
                'btm.lc_number',
                'btc.amend_value as total_amend_amount',
                DB::raw("'' as receipt_no"),
            )
            ->leftJoin('mbmcomm.btb_master as btm', 'btc.btb_master_id', 'btm.id')
            ->whereRaw("CONCAT(SUBSTRING_INDEX(SUBSTRING_INDEX(btc.mc_code, '/', 4), '/', -1),'-',btc.marine_cover_no) LIKE ?", ["%$search_text%"])
            ->where('btm.insurance_company_id', $insurance_company_id)
            ->whereNull('btc.insurance_submit_id')
            ->orderBy('btc.id', 'asc')
            ->get();
        return response()->json($btb);
    }
}
