<?php

namespace App\Http\Controllers\Commercial\Bank\Discounting;

// use NumberFormatter;
use App\Models\Currency;
use Illuminate\Http\Request;
use App\Models\GlobalSetting\Bank;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\GlobalSetting\Branch;
use App\Models\Commercial\ExportMaster;
use App\Models\Commercial\Setup\CMFile;
use App\Services\Finance\FinanceService;

class DiscountingController extends Controller
{

    protected $financeService;
    public function __construct(FinanceService $financeService)
    {
        $this->financeService = $financeService;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $data = DB::table('mbmcomm.cm_export_discounting_master as a')
            ->join('cm_file as b', 'a.file_id', 'b.id')
            ->leftJoin('bank as c', 'a.bank_id', 'c.id')
            ->select('a.*', 'b.file_no','c.bank_name')
            ->orderBy('a.id', 'DESC')->get();

        // $fmt = new NumberFormatter( 'en_US', NumberFormatter::CURRENCY );
        // $data = collect($data)->map(function($item) use ($fmt) {
        //     $item->total_value = $fmt->formatCurrency($item->total_value, "USD");
        //     $item->total_discount_value = $fmt->formatCurrency($item->total_discount_value, "USD");

        //     return $item;
        // });
        $unit = unit_by_id();
        $buyer = buyer_by_id();
        collect($data)->map(function ($q) use ($unit, $buyer) {
            $q->hr_unit_short_name = $unit[$q->unit_id]['hr_unit_short_name'] ?? null;
            $q->b_shortname = $buyer[$q->buyer_id]->b_shortname ?? null;
            $q->create_date = date('d-m-Y h:i:s A',strtotime($q->created_at));

            return $q;
        });

        return view('commercial.bank.discounting.list', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        try {
            $data = [];
            $data['value'] = [];
            $data['value']['unit'] = unit_by_id();
            $data['value']['buyer'] = buyer_by_id();
            $data['value']['file_list'] = CMFile::get();
            $data['value']['currencyList'] = Currency::get();
            $data['value']['bank'] = Bank::get();
            $data['value']['export_bills'] = $this->get_export_info(1)['export_bills'] ?? null;

            $data['value']['export_bills'] = collect($data['value']['export_bills'])->map(function ($bill) {
                $bill->check = false;
                $bill->discount_value = !isset($bill->discount_value) || $bill->discount_value == null ? 0 : $bill->discount_value;
                return $bill;
            })->sortBy('check');

            // $data['value']['bank_coa'] = get_available_banks();
            // $data['value'] = $data;
            $data['type'] = 'success';

            return response()->json($data, 200);
        } catch (\Exception $e) {
            $data['value'] = [];
            $data['type'] = 'error';

            return response()->json($data, 200);
        }
    }

    public function store(Request $request)
    {
        DB::beginTransaction();
        // dd($request->all());
        try {
            $exportBillData = collect($request->export_bills)->where('check',true)->first();
            $year = date("Y");

            $cm_export_discounting_master_id = DB::table('mbmcomm.cm_export_discounting_master')->insertGetId([
                'unit_id' => $exportBillData['hr_unit'] ?? null,
                'buyer_id' => $exportBillData['mr_buyer_b_id'] ?? null,
                'file_id' => $exportBillData['file_no_id'] ?? null,
                'bank_id' => $exportBillData['lc_open_bank_id'] ?? null,
                'branch_id' => $exportBillData['lc_bank_branch_id'] ?? null,
                'total_value' => $request->total_export_value,
                'ref_no' => substr(str_shuffle("0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, 6).'-'.substr(str_shuffle("0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, 4),
                'discount_date' => $request->discount_date,
                'interest_rate' => $request->interest_rate,
                'total_discount_value' => $request->total_discount_value ?? null,
                'created_at' => date('Y-m-d H:i:s'),
                'created_by' => auth()->user()->id,
            ]);

            if ($cm_export_discounting_master_id) {
                $cm_export_discounting_child = [];
                $export_master_id = [];
                foreach ($request->export_bills as $export_bill) {
                    if (!isset($export_bill['check'])) {
                        continue;
                    }
                    if ($export_bill['check'] == false) {
                        continue;
                    }
                    $export_master_id[] = $export_bill['export_master_id'];
                    $cm_export_discounting_child[] = [
                        'cm_export_discounting_master_id' => $cm_export_discounting_master_id,
                        'export_master_id' => $export_bill['export_master_id'] ?? null,
                        'discount_value' => $export_bill['discount_value'] ?? null,
                        'created_at' => date('Y-m-d H:i:s')
                    ];

                    // dd($cm_export_discounting_master_id,$export_bill,$cm_sales_contact,$request);
                    $journal = $this->createJournal($cm_export_discounting_master_id,$export_bill,$exportBillData,$request);
                    if($journal['type'] == 'error')
                    {
                        DB::rollBack();
                        $data['message'] = 'Failed to create journal for invoice no. '.$export_bill['invoice_no'];
                        return response()->json($data);
                    }
                }
                DB::table('mbmcomm.cm_export_discounting_child')->insert($cm_export_discounting_child);
                DB::table('mbmcomm.export_master')->whereIn('id',$export_master_id)->update(['discounting_status'=>1]);
                DB::commit();

                $data['type'] = 'success';
                $data['message'] = 'Discounting data inserted successfully';
            }else{
                DB::rollback();
                $data['message'] = 'Failed to save data';
            }
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    private function createJournal($mId,$export_bill, $value, $request)
    {
        $data['type'] = 'success';
        try {

            if($export_bill['discount_value'] > 0 && !DB::table('pms.entry_items')->where(['source' => $export_bill['export_master_id'],'type' => 'export_dicount_loan'])->exists())
            {
                $fileName = $value['file_no'];
                $unit_id = $this->financeService->file_info($value['file_no_id'])->hr_unit;

                $bank_margin_accounts =  $this->financeService->bank_accounts($value['lc_open_bank_id']);

                //1	= CD, 2=ERQ, 3=DAD,4=FCY,5=FDR,6=CD-NONDEG,6=NONE
                $bank_debit_account = !$bank_margin_accounts->isEmpty() ? collect($bank_margin_accounts)->where('unit_id',$unit_id)->sortBy('bat_id')->groupBy('bat_id')->map(function($q){
                    return collect($q)->first();
                }) : [];

                $bank_discount_accounts =  $this->financeService->bank_coa($value['lc_open_bank_id'],$unit_id);
                $discount_loan_coa_id = $bank_discount_accounts ? $bank_discount_accounts->discount_acc_id : null;//Discount Loan

                $systemExchangeRates = $this->financeService->current_exchange_rate('USD',$request->discount_date);
                $exchangeRateId = $systemExchangeRates->id;
                $exchangeRate = $systemExchangeRates->tt_clean_rate;
                // account journal
                $journalInfo = [];
                $buyer = buyer_by_id();
                $dad_value = number_format(($export_bill['discount_value'] ?? 0) * $exchangeRate,2,'.','') ?? 0;//DAD
                $journalInfo['details_id'] = $mId;
                $journalInfo['name'] = 'Discount Loan';
                $journalInfo['des'] = 'Discount Loan';
                $bankName = $export_bill['bank_name'];

                $costCenter = $this->financeService->cost_center_by_unit_dept($unit_id, 56); // 56 = commercial department
                if($costCenter == null){
                    $data['type'] = 'error';
                    $data['message'] = 'This Unit '.$unit_id.' and Department commercial cost center not found, Please contract Finance/IT team';
                    return $data;
                }
                $costCenterId = $costCenter->id;
                $journalInfo['item_details'] = [
                    ['key' => 'BUYER', 'value' => $buyer[$value['mr_buyer_b_id']]->b_name??''],
                    ['key' => 'BANK','value' => $bankName],
                    ['key' => 'FILE NO', 'value' => $fileName],
                    ['key' => 'INVOICE NO','value' => $export_bill['invoice_no']],
                    ['key' => 'BANK REF NO','value' => $export_bill['bill_no']],
                    ['key' => 'INVOICE VALUE','value' => 'USD '.$export_bill['value']],
                    ['key' => 'DISCOUNT VALUE','value' => 'USD '.$export_bill['discount_value']],
                    ['key'=> 'INTEREST RATE (%)','value'=> $request['interest_rate']],
                    ['key'=> 'DISCOUNT AMOUNT','value'=> 'BDT '.number_format($dad_value,2,'.','')],
                    ['key'=> 'EXCHANGE RATE','value'=> 'BDT '.$exchangeRate],
                    ['key' => 'DATE','value' => date('d-M-Y',strtotime($request['discount_date']))],
                ];

                $item_data = [];

                if(isset($bank_debit_account[3]) && $discount_loan_coa_id)
                {
                    array_push($item_data, [
                        'cost_centre_id' => $costCenterId,
                        'chart_of_account_id' => $bank_debit_account[3]->chart_of_account_id,
                        'debit' => $dad_value,
                        'credit' => 0,
                        'narration' => "Amount received by bank for Discount loan drawdown under ref no. ".$export_bill['bill_no']." Invno# ".$export_bill['invoice_no'].", Invoice value: $".$export_bill['value'].", Amount of $".$export_bill['discount_value']."*$exchangeRate",
                        'type' => 'export_dicount_loan',
                        'source' => $export_bill['export_master_id'],
                    ]);
                    array_push($item_data, [
                        'cost_centre_id' => $costCenterId,
                        'chart_of_account_id' => $discount_loan_coa_id,
                        'debit' => 0,
                        'credit' => $dad_value,
                        'narration' => "Amount received by bank for Discount loan drawdown under ref no. ".$export_bill['bill_no']." Invno# ".$export_bill['invoice_no'].", Invoice value: $".$export_bill['value'].", Amount of $".$export_bill['discount_value']."*$exchangeRate",
                        'type' => 'export_dicount_loan',
                        'source' => $export_bill['export_master_id']
                    ]);
                    $json_data = (object)[
                        'source_point' => $journalInfo['des'],
                        'show_json_data' => 1,
                        'details' => $journalInfo['item_details'],
                        'subject_id' => $mId,
                        'subject_type' => 'export_dicount_loan',
                        'unit_id' => $unit_id,
                    ];

                    $journal = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s',strtotime($request['discount_date'])), 1, '', $journalInfo['name'], $item_data, $exchangeRateId, 0, 0, 0, ($costCenter ? $costCenter->company_id : 0), $json_data);
                    if($journal['success'] == false)
                    {
                        $data['type'] = 'error';
                        $data['message'] = $journal['message'];
                        return $data;
                    }
                }
            }else{
                $data['type'] = 'error';
                $data['message'] = 'Please enter discount amount';
                return $data;
            }
        } catch (\Exception $e) {
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
        }
        return $data;
    }

    public function edit($id)
    {
        try {
            $master_data = DB::table('mbmcomm.cm_export_discounting_master as a')
                ->leftjoin('cm_file as b', 'a.file_id', 'b.id')
                ->leftJoin('bank as c', 'a.bank_id', 'c.id')
                ->leftJoin('bank_branch as d', 'a.branch_id', 'd.id')
                ->where('a.id', $id)
                ->select('a.*', 'b.file_no', 'c.bank_name', 'd.branch_name')
                ->first();

            $data['unit'] = unit_by_id()[$master_data->unit_id]['hr_unit_short_name'];
            $data['buyer'] = buyer_by_id()[$master_data->buyer_id]->b_shortname;
            $data['currencyList'] = Currency::get();
            $child_data = DB::table('mbmcomm.cm_export_discounting_child as dc')
                ->leftJoin('mbmcomm.export_master AS b','dc.export_master_id','b.id')
                ->leftJoin('cm_file as f','b.file_id','f.id')
                ->leftJoin('cm_sales_contract AS a', 'b.cm_sales_contract_id', 'a.id')
                ->leftJoin('currencies AS c', 'a.currency_id', 'c.id')
                ->leftJoin('bank as lb','a.lc_open_bank_id','lb.id')
                ->leftJoin('mbmcomm.elc as elc', 'b.elc_id',  'elc.id')
                ->leftJoin('bank as leanb', 'elc.lean_bank_id',  'leanb.id')
                ->whereIn('b.lc_type',[1,2])//1=Sales Contract,2=ELC
                ->where('dc.cm_export_discounting_master_id', $id)
                ->select('dc.id as child_data_id','dc.cm_export_discounting_master_id','dc.discount_value','f.hr_unit', 'b.id as export_master_id','b.elc_no as lc_contract_no', 'b.invoice_no', 'b.invoice_date', 'b.bank_bill_no as bill_no',
                'b.bl_date as bill_date', 'b.total_invoice_value as value',DB::raw("COALESCE(c.currency_name,'USD') as currency"),'b.statement_date',
                DB::raw("COALESCE(a.mr_buyer_b_id,elc.buyer_id) as mr_buyer_b_id"),
                DB::raw("COALESCE(a.lc_open_bank_id,elc.lean_bank_id) as lc_open_bank_id"),
                DB::raw("COALESCE(a.lc_bank_branch_id,elc.lean_bank_branch_id) as lc_bank_branch_id"),
                DB::raw("COALESCE(lb.bank_name,leanb.bank_name) as bank_name"),
                DB::raw("COALESCE(lb.short_code,leanb.short_code) as short_code"),'f.file_no','b.file_id as file_no_id')
                ->orderBy('b.statement_date','asc')
               //  ->orderBy('lb.bank_name','asc')
                ->orderBy('dc.id','asc')
                ->get()->map(function($q){
                    $q->check = true;
                    return $q;
                });

            $child_all_data = $this->get_export_info(2,$master_data->unit_id, $master_data->buyer_id, $master_data->file_id, $master_data->bank_id, $master_data->branch_id,$id)['export_bills'] ?? null;

            collect($child_all_data)->map(function ($q) {
                $q->child_data_id = null;
                $q->check = false;
                $q->cm_export_discounting_master_id = null;
                $q->discount_value = null;
                return $q;
            });
            $child_data = $child_data->merge($child_all_data);
            $data['master_data'] = $master_data;
            $data['child_data'] = $child_data;
            $data['type'] = 'success';

            return response()->json($data, 200);
        } catch (\Exception $e) {
            $data['value'] = [];
            $data['type'] = 'error';

            return response()->json($data, 400);
        }
    }

    public function update(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            // dd($request->all());
            DB::table('mbmcomm.cm_export_discounting_master')->where('id', $id)->update([
                'total_value' => $request->total_export_value,
                'discount_date' => $request->discount_date,
                'total_discount_value' => $request->total_discount_value,
                'updated_at' => date('Y-m-d H:i:s'),
                'updated_by' => auth()->user()->id,
            ]);

            $previous_child_ids = DB::table('mbmcomm.cm_export_discounting_child')->where('cm_export_discounting_master_id', $id)->pluck('id')->toArray();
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

                DB::table('mbmcomm.cm_export_discounting_child')->updateOrInsert(
                    ['id' => $export_bill['child_data_id']],
                    [
                        'cm_export_discounting_master_id' => $id,
                        'export_master_id' => $export_bill['export_master_id'] ?? null,
                        'discount_value' => $export_bill['discount_value'] ?? null,
                        'created_at' => date('Y-m-d H:i:s'),
                        'updated_at' => date('Y-m-d H:i:s'),
                    ]
                );
            }

            $removed_ids = array_diff($previous_child_ids, $existing_ids);
            if(count($removed_ids) > 0)
            {
                $export_master_ids = DB::table('mbmcomm.cm_export_discounting_child')->whereIn('id', $removed_ids)->pluck('export_master_id');
                DB::table('mbmcomm.export_master')->whereIn('id',$export_master_ids)->update(['discounting_status'=>0]);
                DB::table('mbmcomm.cm_export_discounting_child')->whereIn('id', $removed_ids)->delete();
            }
            DB::commit();

            $data['type'] = 'success';
            $data['message'] = 'Discount data updated successfully!';

            return response()->json($data);
        } catch (\Exception $e) {
            DB::rollback();

            $data['type'] = 'error';
            $data['message'] = $e->getMessage();

            return response()->json($data, 400);
        }
    }

    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            DB::table('mbmcomm.cm_export_discounting_master')->where('id', $id)->delete();
            DB::table('mbmcomm.cm_export_discounting_child')->where('cm_export_discounting_master_id', $id)->delete();

            DB::commit();

            $data['type'] = 'success';
            $data['message'] = 'Discount Data Deleted Successfully';

            return response()->data($data);
        } catch (\Exception $e) {
            DB::rollback();

            $data['type'] = 'error';
            $data['message'] = $e->getMessage();

            return response()->data($data, 400);
        }
    }

    public function get_export_info($type, $unit_id = null, $buyer_id = null, $file_id = null, $lc_open_bank_id = null, $lc_bank_branch_id = null,$master_id = null)
    {
        try {

            $export_bills = DB::table('mbmcomm.export_master AS b')
                ->leftJoin('cm_file as f','b.file_id','f.id')
                ->leftJoin('cm_sales_contract AS a', 'b.cm_sales_contract_id', 'a.id')
                ->leftJoin('currencies AS c', 'a.currency_id', 'c.id')
                ->leftJoin('bank as lb','a.lc_open_bank_id','lb.id')
                ->leftJoin('mbmcomm.elc as elc', 'b.elc_id',  'elc.id')
                ->leftJoin('bank as leanb', 'elc.lean_bank_id',  'leanb.id')
                ->whereIn('b.lc_type',[1,2])//1=Sales Contract,2=ELC
                ->when(isset($unit_id), function ($q) use ($unit_id) {
                    $q->where('f.hr_unit', $unit_id);
                })
                ->when(isset($buyer_id), function ($q) use ($buyer_id) {
                    $q->where("b.buyer_id", [$buyer_id]);
                })
                ->when(isset($file_id), function ($q) use ($file_id) {
                    $q->where('b.file_id', $file_id);
                })
                ->when(isset($lc_open_bank_id), function ($q) use ($lc_open_bank_id) {
                    $q->whereRaw("COALESCE(a.lc_open_bank_id,elc.lean_bank_id) = ? ", [$lc_open_bank_id]);
                })
                ->when(isset($lc_bank_branch_id), function ($q) use ($lc_bank_branch_id) {
                    $q->whereRaw("COALESCE(a.lc_bank_branch_id,elc.lean_bank_branch_id) = ?", [$lc_bank_branch_id]);
                })
                ->where('b.discounting_status', '<>',1)
                ->where('b.type', ExportMaster::DISCOUNTING)
                // ->where('b.statement_date', '!=', null)
                ->select('f.hr_unit', 'b.id as export_master_id','b.elc_no as lc_contract_no', 'b.invoice_no', 'b.invoice_date', 'b.bank_bill_no as bill_no',
                 'b.bl_date as bill_date', 'b.total_invoice_value as value',DB::raw("COALESCE(c.currency_name,'USD') as currency"),'b.statement_date',
                 DB::raw("COALESCE(a.mr_buyer_b_id,elc.buyer_id) as mr_buyer_b_id"),
                 DB::raw("COALESCE(a.lc_open_bank_id,elc.lean_bank_id) as lc_open_bank_id"),
                 DB::raw("COALESCE(a.lc_bank_branch_id,elc.lean_bank_branch_id) as lc_bank_branch_id"),
                 DB::raw("COALESCE(lb.bank_name,leanb.bank_name) as bank_name"),
                 DB::raw("COALESCE(lb.short_code,leanb.short_code) as short_code"),'f.file_no','b.file_id as file_no_id')
                 ->orderBy('b.statement_date','asc')
                //  ->orderBy('lb.bank_name','asc')
                 ->orderBy('b.id','asc')
                ->get();

            // $export_master_id = DB::table('mbmcomm.cm_export_discounting_child')
            // ->when(!empty($master_id), function ($q) use ($master_id){
            //     $q->where('cm_export_discounting_master_id','<>',$master_id);
            // })
            // ->whereIn('export_master_id', $export_bills->pluck('export_master_id'))->pluck('export_master_id');
            // // dd($export_master_id);
            // if ($export_master_id->count() != 0) {
            //     $export_bills = $export_bills->whereNotIn('export_master_id', $export_master_id);
            // }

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

            return response()->json($data);
        } catch (\Exception $e) {$data['value'] = [];
            $data['type'] = 'error';

            return response()->json($data, 400);
        }

    }
}
