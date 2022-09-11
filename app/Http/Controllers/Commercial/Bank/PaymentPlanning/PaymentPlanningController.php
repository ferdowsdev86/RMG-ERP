<?php

namespace App\Http\Controllers\Commercial\Bank\PaymentPlanning;

use App\Http\Controllers\Controller;
use App\Models\Commercial\Setup\CMFile;
use App\Models\Currency;
use DB;
use Illuminate\Http\Request;

class PaymentPlanningController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $export_master = DB::table('mbmcomm.export_master')->where('statement_date', '!=', null)->get();
        $data = DB::table('cm_sales_contract AS a')
            ->join('cm_file as b', 'a.file_no_id', 'b.id')
            ->leftJoin('currencies AS c', 'a.currency_id', 'c.id')
            ->whereIn('a.id', $export_master->pluck('cm_sales_contract_id'))
            ->select('a.*', 'b.file_no', 'c.currency_name as currency')
            ->get();
        collect($data)->map(function ($q) use ($export_master) {
            $q->value = $export_master->where('cm_sales_contract_id', $q->id)->sum('total_invoice_value') ?? null;
            return $q;
        });
        return view('commercial.bank.payment_planning.list', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        try {
            $data['unit'] = unit_by_id();
            $data['buyer'] = buyer_by_id();
            $data['file_list'] = CMFile::get();
            $data['currencyList'] = Currency::get();
            $data['value'] = $data;
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['value'] = [];
            $data['type'] = 'error';
            return $data;
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        DB::beginTransaction();
        try {

            $cm_export_payment_planning_master_id = DB::table('mbmcomm.cm_export_payment_planning_master')->insertGetId([
                'unit_id' => $request->unit_id,
                'buyer_id' => $request->buyer_id,
                'file_id' => $request->file_id,
                'total_value' => $request->total_export_value,
                'ref_no' => $request->ref_no,
                'fc_percantage' => $request->fc_percantage,
                'cd_percantage' => $request->cd_percantage,
                'tax_at_source' => $request->tax_at_source,
                'rmg_fund' => $request->rmg_fund,
                'attn_name' => $request->attn_name,
                'amount' => $request->amount,
                'currency_id' => $request->currency_id,
                'short_note' => $request->short_note,
                'description' => $request->description,
                'created_by' => auth()->user()->id,
            ]);
            if ($cm_export_payment_planning_master_id) {
                $cm_export_payment_planning_child = [];
                foreach ($request->export_bills as $export_bill) {
                    if (!isset($export_bill['check'])) {
                        continue;
                    }
                    if ($export_bill['check'] == false) {
                        continue;
                    }

                    $cm_export_payment_planning_child[] = [
                        'cm_export_payment_planning_master_id' => $cm_export_payment_planning_master_id,
                        'cm_sales_contract_id' => $export_bill['id'],
                        'export_master_id' => $export_bill['export_master_id'] ?? null,
                        'realize_amount' => $export_bill['realize_amount'] ?? null,
                    ];

                }
                DB::table('mbmcomm.cm_export_payment_planning_child')->insert($cm_export_payment_planning_child);
            }
            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Sucessfully Payment data insert';
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
    public function get_export_info($unit_id, $buyer_id, $file_id)
    {
        try {
            $export_bills = DB::table('cm_sales_contract AS a')
                ->join('mbmcomm.export_master AS b', 'a.id', 'b.cm_sales_contract_id')
                ->leftJoin('currencies AS c', 'a.currency_id', 'c.id')
                ->where('a.hr_unit_id', $unit_id)
                ->where('a.mr_buyer_b_id', $buyer_id)
                ->where('a.file_no_id', $file_id)
                ->where('b.bank_sub_date', '!=', null)
                ->where('b.bank_bill_no', '!=', null)
                ->select('a.*', 'b.id as export_master_id', 'b.invoice_no', 'b.invoice_date', 'b.bank_bill_no as bill_no', 'b.bl_date as bill_date', 'b.total_invoice_value as value', 'c.currency_name as currency')
                ->get();

            $data['export_bills'] = $export_bills;
            $data['value'] = $data;
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {$data['value'] = [];
            $data['type'] = 'error';
            return $data;
        }

    }
    public function get_report_parameter($cm_sales_contract_id)
    {
        try {
            $data['currencyList'] = Currency::get();
            $data['value'] = DB::table('mbmcomm.cm_payment_planning')->where('cm_sales_contract_id', $cm_sales_contract_id)->first();
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {$data['value'] = [];
            $data['type'] = 'error';
            return $data;
        }

    }
    public function save_report_parameter(Request $request)
    {
        DB::beginTransaction();
        try {
            DB::table('mbmcomm.cm_payment_planning')
                ->updateOrInsert(['cm_sales_contract_id' => $request->cm_sales_contract_id],
                    [
                        'ref_no' => $request->ref_no,
                        'fc_percantage' => $request->fc_percantage,
                        'cd_percantage' => $request->cd_percantage,
                        'tax_at_source' => $request->tax_at_source,
                        'rmg_fund' => $request->rmg_fund,
                        'attn_name' => $request->attn_name,
                        'fdd_amount' => $request->fdd_amount,
                        'currency_id' => $request->currency_id,
                        'short_note' => $request->short_note,
                        'description' => $request->description,
                    ]);

            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Sucessfully Report Parameter stored';
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }
    public function letter($cm_sales_contract_id)
    {
        try {
            $data['cm_payment_planning'] = DB::table('mbmcomm.cm_payment_planning')->where('cm_sales_contract_id', $cm_sales_contract_id)->first();
            $data['cm_sales_contract'] = DB::table('cm_sales_contract as a')
                ->join('cm_file as b', 'a.file_no_id', 'b.id')
                ->join('mr_buyer as c', 'a.mr_buyer_b_id', 'c.b_id')
                ->leftJoin('bank_branch AS d', 'a.buyer_bank_branch_id', 'd.id')
                ->leftJoin('bank AS e', 'd.bank_id', 'e.id')
                ->leftJoin('currencies AS f', 'a.currency_id', 'f.id')
                ->where('a.id', $cm_sales_contract_id)
                ->select('a.*', 'b.file_no', 'c.b_shortname', 'd.address as bank_address', 'e.bank_name', 'e.short_code as bank_short_code', 'f.currency_name', 'f.currency_symbol')
                ->first();
            $data['export_master'] = DB::table('mbmcomm.export_master')
                ->where('cm_sales_contract_id', $cm_sales_contract_id)
                ->where('statement_date', '!=', null)
                ->get();
            $data['unit'] = unit_by_id()[$data['cm_sales_contract']->hr_unit_id] ?? null;

            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['value'] = [];
            $data['type'] = 'error';
            return $data;
        }

    }
}
