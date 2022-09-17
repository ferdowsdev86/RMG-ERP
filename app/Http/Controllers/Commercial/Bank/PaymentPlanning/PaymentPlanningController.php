<?php

namespace App\Http\Controllers\Commercial\Bank\PaymentPlanning;

use App\Http\Controllers\Controller;
use App\Models\Commercial\Setup\CMFile;
use App\Models\Currency;
use App\Models\GlobalSetting\Bank;
use App\Models\GlobalSetting\Branch;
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
        $data = DB::table('mbmcomm.cm_export_payment_planning_master as a')
            ->join('cm_file as b', 'a.file_id', 'b.id')
            ->select('a.*', 'b.file_no')
            ->orderBy('a.id', 'DESC')->get();
        $unit = unit_by_id();
        $buyer = buyer_by_id();
        collect($data)->map(function ($q) use ($unit, $buyer) {
            $q->hr_unit_short_name = $unit[$q->unit_id]['hr_unit_short_name'] ?? null;
            $q->b_shortname = $buyer[$q->buyer_id]->b_shortname ?? null;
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
            $data['bank'] = Bank::get();
            $data['export_bills'] = $child_all_data = $this->get_export_info()['export_bills'] ?? null;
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
            $cm_sales_contact = DB::table('cm_sales_contract')->where('id', $request->export_bills[0]['id'] ?? null)->first();
            $year = date("Y");
            $payment_code = (Bank::where('id', $cm_sales_contact->lc_open_bank_id ?? null)->first()->short_code ?? '----') . substr($year, -2) . date("md") . str_pad(rand(0, pow(10, 3) - 1), 3, '0', STR_PAD_LEFT);
            $cm_export_payment_planning_master_id = DB::table('mbmcomm.cm_export_payment_planning_master')->insertGetId([
                'payment_code' => $payment_code,
                // 'unit_id' => $request->unit_id,
                'unit_id' => $cm_sales_contact->hr_unit_id ?? null,
                // 'buyer_id' => $request->buyer_id,
                'buyer_id' => $cm_sales_contact->mr_buyer_b_id ?? null,
                // 'file_id' => $request->file_id,
                'file_id' => $cm_sales_contact->file_no_id ?? null,
                // 'bank_id' => $request->lc_open_bank_id,
                'bank_id' => $cm_sales_contact->lc_open_bank_id ?? null,
                // 'branch_id' => $request->lc_bank_branch_id,
                'branch_id' => $cm_sales_contact->lc_bank_branch_id ?? null,
                'total_value' => $request->total_export_value,
                'ref_no' => substr(str_shuffle("0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, 6),
                'fc_percantage' => $request->fc_percantage,
                'cd_percantage' => $request->cd_percantage,
                'tax_at_source' => $request->tax_at_source,
                'rmg_fund' => $request->rmg_fund,
                'attn_name' => $request->attn_name,
                'amount' => $request->amount,
                // 'currency_id' => $request->currency_id,
                'short_note' => $request->short_note,
                'description' => $request->description,
                'created_at' => date('Y-m-d H:i:s'),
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
                        'fcc_amount' => $export_bill['value'] - ($export_bill['realize_amount'] ?? 0),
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
        try {
            $master_data = DB::table('mbmcomm.cm_export_payment_planning_master as a')
                ->leftjoin('cm_file as b', 'a.file_id', 'b.id')
                ->leftJoin('bank as c', 'a.bank_id', 'c.id')
                ->leftJoin('bank_branch as d', 'a.branch_id', 'd.id')
                ->where('a.id', $id)
                ->select('a.*', 'b.file_no', 'c.bank_name', 'd.branch_name')
                ->first();
            $data['unit'] = unit_by_id()[$master_data->unit_id]['hr_unit_short_name'];
            $data['buyer'] = buyer_by_id()[$master_data->buyer_id]->b_shortname;
            $data['currencyList'] = Currency::get();
            $child_data = DB::table('mbmcomm.cm_export_payment_planning_child')->where('cm_export_payment_planning_master_id', $id)->get();
            $child_all_data = $this->get_export_info($master_data->unit_id, $master_data->buyer_id, $master_data->file_id, $master_data->bank_id, $master_data->branch_id)['export_bills'] ?? null;

            collect($child_all_data)->map(function ($q) use ($child_data) {
                $existing_child = $child_data->where('export_master_id', $q->export_master_id)->where('cm_sales_contract_id', $q->id)->first();

                $q->child_data_id = null;
                $q->check = false;
                $q->cm_export_payment_planning_master_id = null;
                $q->realize_amount = null;
                $q->fcc_amount = null;
                if ($existing_child) {
                    $q->child_data_id = $existing_child->id;
                    $q->check = true;
                    $q->cm_export_payment_planning_master_id = $existing_child->cm_export_payment_planning_master_id;
                    $q->realize_amount = $existing_child->realize_amount;
                    $q->fcc_amount = $existing_child->fcc_amount;
                }
                return $q;
            });

            $data['master_data'] = $master_data;
            $data['child_data'] = $child_all_data;
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['value'] = [];
            $data['type'] = 'error';
            return $data;
        }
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
        DB::beginTransaction();
        try {
            DB::table('mbmcomm.cm_export_payment_planning_master')->where('id', $id)->update([
                'total_value' => $request->total_export_value,
                'fc_percantage' => $request->fc_percantage,
                'cd_percantage' => $request->cd_percantage,
                'tax_at_source' => $request->tax_at_source,
                'rmg_fund' => $request->rmg_fund,
                'attn_name' => $request->attn_name,
                'amount' => $request->amount,
                // 'currency_id' => $request->currency_id,
                'short_note' => $request->short_note,
                'description' => $request->description,
                'created_at' => date('Y-m-d H:i:s'),
                'created_by' => auth()->user()->id,
            ]);

            $previous_child_ids = DB::table('mbmcomm.cm_export_payment_planning_child')->where('cm_export_payment_planning_master_id', $id)->pluck('id')->toArray();
            $existing_ids = [];

            foreach ($request->export_bills as $export_bill) {
                if (!isset($export_bill['check'])) {
                    continue;
                }
                if ($export_bill['check'] == false) {
                    continue;
                }
                if (isset($export_bill['child_data_id'])) {
                    $existing_ids[] = $export_bill['child_data_id'];
                }

                DB::table('mbmcomm.cm_export_payment_planning_child')->updateOrInsert(
                    ['id' => $export_bill['child_data_id']],
                    [
                        'cm_export_payment_planning_master_id' => $id,
                        'cm_sales_contract_id' => $export_bill['id'],
                        'export_master_id' => $export_bill['export_master_id'] ?? null,
                        'realize_amount' => $export_bill['realize_amount'] ?? null,
                        'fcc_amount' => $export_bill['value'] - ($export_bill['realize_amount'] ?? 0),
                    ]
                );
            }

            $removed_ids = array_diff($previous_child_ids, $existing_ids);
            DB::table('mbmcomm.cm_export_payment_planning_child')->whereIn('id', $removed_ids)->delete();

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
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            DB::table('mbmcomm.cm_export_payment_planning_master')->where('id', $id)->delete();
            DB::table('mbmcomm.cm_export_payment_planning_child')->where('cm_export_payment_planning_master_id', $id)->delete();

            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Planning Deleted Successfully';
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }
    public function get_export_info($unit_id = null, $buyer_id = null, $file_id = null, $lc_open_bank_id = null, $lc_bank_branch_id = null)
    {
        try {
            $export_bills = DB::table('cm_sales_contract AS a')
                ->join('mbmcomm.export_master AS b', 'a.id', 'b.cm_sales_contract_id')
                ->leftJoin('currencies AS c', 'a.currency_id', 'c.id')
                ->when(isset($unit_id), function ($q) use ($unit_id) {
                    $q->where('a.hr_unit_id', $unit_id);
                })
                ->when(isset($buyer_id), function ($q) use ($buyer_id) {
                    $q->where('a.mr_buyer_b_id', $buyer_id);
                })
                ->when(isset($file_id), function ($q) use ($file_id) {
                    $q->where('a.file_no_id', $file_id);
                })
                ->when(isset($lc_open_bank_id), function ($q) use ($lc_open_bank_id) {
                    $q->where('a.lc_open_bank_id', $lc_open_bank_id);
                })
                ->when(isset($lc_bank_branch_id), function ($q) use ($lc_bank_branch_id) {
                    $q->where('a.lc_bank_branch_id', $lc_bank_branch_id);
                })
            // ->where('a.hr_unit_id', $unit_id)
            // ->where('a.mr_buyer_b_id', $buyer_id)
            // ->where('a.file_no_id', $file_id)
            // ->where('a.lc_open_bank_id', $lc_open_bank_id)
            // ->where('a.lc_bank_branch_id', $lc_bank_branch_id)
                ->where('b.statement_date', '!=', null)
            // ->where('b.bank_bill_no', '!=', null)
                ->select('a.*', 'b.id as export_master_id', 'b.invoice_no', 'b.invoice_date', 'b.bank_bill_no as bill_no', 'b.bl_date as bill_date', 'b.total_invoice_value as value', 'c.currency_name as currency')
                ->get();

            $export_master_id = DB::table('mbmcomm.cm_export_payment_planning_child')->whereIn('export_master_id', $export_bills->pluck('export_master_id'))->where('dad_status', 1)->pluck('export_master_id');
            if ($export_master_id->count() != 0) {
                $export_bills = $export_bills->whereNotIn('export_master_id', $export_master_id);
            }

            $data['export_bills'] = $export_bills;
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {$data['value'] = [];
            $data['type'] = 'error';
            return $data;
        }

    }
    public function get_bank_wise_branch($bank_id)
    {
        try {
            $data['value'] = Branch::where('bank_id', $bank_id)->get();
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {$data['value'] = [];
            $data['type'] = 'error';
            return $data;
        }

    }

    public function letter($cm_export_payment_planning_master_id)
    {
        try {
            $data['master_data'] = DB::table('mbmcomm.cm_export_payment_planning_master as a')
                ->join('cm_file as b', 'a.file_id', 'b.id')
                ->leftJoin('currencies AS c', 'a.currency_id', 'c.id')
                ->where('a.id', $cm_export_payment_planning_master_id)
                ->select('a.*', 'b.file_no', 'c.currency_name', 'c.currency_symbol')
                ->first();

            $data['child_data'] = DB::table('mbmcomm.cm_export_payment_planning_child as a')
                ->join('mbmcomm.export_master as b', 'a.export_master_id', 'b.id')
                ->join('cm_sales_contract as c', 'a.cm_sales_contract_id', 'c.id')
                ->leftJoin('currencies AS d', 'c.currency_id', 'd.id')
                ->where('a.cm_export_payment_planning_master_id', $cm_export_payment_planning_master_id)
                ->select('a.*', 'b.invoice_no', 'b.total_invoice_value', 'c.lc_contract_no', 'd.currency_name', 'd.currency_symbol')
                ->get();

            $data['lc_contract_no'] = $data['child_data']->pluck('lc_contract_no')->unique();

            $data['buyer'] = buyer_by_id()[$data['master_data']->buyer_id] ?? null;
            $data['bank'] = Bank::where('id', $data['master_data']->bank_id)->first();
            $data['branch'] = Branch::where('id', $data['master_data']->branch_id)->first();
            $data['user'] = auth()->user();

            $data['unit'] = unit_by_id()[$data['master_data']->unit_id] ?? null;
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['value'] = [];
            $data['type'] = 'error';
            return $data;
        }

    }
}
