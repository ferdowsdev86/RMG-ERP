<?php

namespace App\Http\Controllers\Commercial\Bank\Discounting;

// use NumberFormatter;
use App\Http\Controllers\Controller;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Models\Commercial\Bank\CmExportDiscountingChild;
use App\Models\Commercial\Bank\CmExportDiscountingMaster;
use App\Models\Commercial\ExportMaster;
use App\Models\Commercial\Setup\CMFile;
use App\Models\Currency;
use App\Models\GlobalSetting\Bank;
use App\Models\GlobalSetting\Branch;
use App\Services\Finance\FinanceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Rap2hpoutre\FastExcel\FastExcel;

class DiscountingController extends Controller
{

    protected $financeService;
    protected $ref_no = '';
    protected $file_no = '';
    protected $unit_name = '';
    protected $buyer_name = '';
    protected $bank_name = '';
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
        $data['units'] = DB::table('hr_unit')->whereIn('hr_unit_id',[1,2,3])->select('hr_unit_id as id', 'hr_unit_short_name as name')->get()->keyBy('id')->toArray();
        $data['buyers'] = DB::table('mr_buyer')->select('b_id as id', 'b_shortname as name')->get()->keyBy('id')->toArray();
        $data['files'] = DB::table('cm_file')->select('id', 'file_no as name')->get()->keyBy('id')->toArray();
        $data['banks'] = DB::table('bank')->where('type',1)->select('id', 'short_code as name')->get()->keyBy('id')->toArray();
        return view('commercial.bank.discounting.list', compact('data'));
    }

    public function dataTable(Request $request)
    {
        // DB::enableQueryLog();
        $invoice_no = isset($request->invoice_no) ? $request->invoice_no : null;
        $from_date = isset($request->from_date) ? $request->from_date : null;
        $to_date = isset($request->to_date) ? $request->to_date : null;
        $query = DB::table('mbmcomm.cm_export_discounting_master as m')
            ->selectRaw("m.*,(SELECT GROUP_CONCAT(e.invoice_no SEPARATOR ', ')
                    FROM mbmcomm.cm_export_discounting_child as dc INNER JOIN mbmcomm.export_master as e ON dc.export_master_id = e.id
                     WHERE dc.cm_export_discounting_master_id = m.id) as invoices")
            ->when(isset($request->search) && !empty($request->search), function ($q) use ($request) {
                $q->where(function ($o) use ($request) {
                    $o->where('m.ref_no', 'like', "%{$request->search}%");
                });
            })
            ->when(isset($request->ref_no) && !empty($request->ref_no), function ($q) use ($request) {
                $q->where('m.ref_no', 'like', "%{$request->ref_no}%");
            })
            ->when(isset($request->unit_id) && !empty($request->unit_id), function ($q) use ($request) {
                $q->where('m.unit_id', $request->unit_id);
            })
            ->when(isset($request->buyer_id) && !empty($request->buyer_id), function ($q) use ($request) {
                $q->where('m.buyer_id', $request->buyer_id);
            })
            ->when(isset($request->bank_id) && !empty($request->bank_id), function ($q) use ($request) {
                $q->where('m.bank_id', $request->bank_id);
            })
            ->when(isset($request->file_id) && !empty($request->file_id), function ($q) use ($request) {
                $q->where('m.file_id', $request->file_id);
            })
            ->when(!empty($from_date) && !empty($to_date), function ($q) use ($from_date,$to_date) {
                $q->whereBetween('m.discount_date', [$from_date, $to_date]);
            })
            ->when(!empty($invoice_no), function ($q) use ($invoice_no) {
                $q->where(function ($subQuery) use ($invoice_no) {
                    $subQuery->whereRaw("
                       (SELECT GROUP_CONCAT(e.invoice_no SEPARATOR ', ')
                    FROM mbmcomm.cm_export_discounting_child as dc INNER JOIN mbmcomm.export_master as e ON dc.export_master_id = e.id
                     WHERE dc.cm_export_discounting_master_id = m.id) LIKE ?
                    ", ["%{$invoice_no}%"]);
                });
            })
            ->when(isset($request->orderBy) && !empty($request->orderBy), function ($q) use ($request) {
                $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
            })
            ->when(!isset($request->orderBy) && empty($request->orderBy), function ($q) use ($request) {
                $q->orderByDesc('m.id');
            });

            if (isset($request->excel) && $request->excel == true) {
                return $this->exportToExcel($query);
            }
            if ($request->per_page == 'All' && $query->count() > 0) {
                $per_page = $query->count();
            } else if ($request->per_page == 'All' && $query->count() == 0) {
                $per_page = 1;
            } else {
                $per_page = $request->per_page;
            }
            $query = $query->paginate($per_page);
            // dd(DB::getQueryLog());

            return new QueryBuilderBaseDataTableCollection($query);
    }

    private function exportToExcel($query)
    {
        $filename = 'discounting-or-rf-list.xlsx';
        $unit = DB::table('hr_unit')->pluck('hr_unit_short_name as name', 'hr_unit_id')->toArray();
        $buyer = DB::table('mr_buyer')->pluck('b_shortname as name', 'b_id')->toArray();
        $files = DB::table('cm_file')->pluck('file_no as name', 'id')->toArray();
        $banks = DB::table('bank')->pluck('short_code as name', 'id')->toArray();

        $exportedFilePath = (new FastExcel($query->get()))->export($filename, function($row) use ($unit, $buyer, $files, $banks) {
            return [
                'ERP Code' => $row->ref_no,
                'Unit' => $unit[$row->unit_id] ?? null,
                'Buyer' => $buyer[$row->buyer_id] ?? null,
                'Bank' => $banks[$row->bank_id] ?? null,
                'File' => $files[$row->file_id] ?? null,
                'Type' => $row->type == 2 ? 'Discounting' :  'RF',
                'Date' => $row->discount_date,
                'Total Value' => $row->total_discount_value,
                'Interest Rate (%)' => $row->interest_rate,
                'Bank Charges' => $row->total_bank_charge,
                'Prepaid Interest' => $row->total_prepaid_interest,
                'Invoices' => $row->invoices,
            ];
        });
        return response()->json(['download' => url('/').'/'.$filename]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $data['status'] = 'error';
        try {
            $data['invoices'] = $this->invoices($request->type, $request->unit_id, $request->buyer_id, $request->bank_id,$request->file_id);
            $data['status'] = 'success';
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    private function invoices($type, $unit_id, $buyer_id, $bank_id,$file_id)
    {
        return DB::table('mbmcomm.export_master AS b')
            ->leftJoin('cm_file as f','b.file_id','f.id')
            ->leftJoin('cm_sales_contract AS a', 'b.cm_sales_contract_id', 'a.id')
            ->leftJoin('mbmcomm.elc as elc', 'b.elc_id',  'elc.id')
            ->where('b.discounting_status', '<>',1)
            ->where('b.type', $type)
            ->where('b.dad_status',2)
            ->when(isset($unit_id) && !empty($unit_id), function ($q) use ($unit_id) {
                $q->where('f.hr_unit', $unit_id);
            })
            ->when(isset($buyer_id) && !empty($buyer_id), function ($q) use ($buyer_id) {
                $q->where('b.buyer_id', $buyer_id);
            })
            ->when(isset($bank_id) && !empty($bank_id), function ($q) use ($bank_id) {
                $q->whereRaw('COALESCE(a.lc_open_bank_id, elc.lean_bank_id) = ?', [$bank_id]);
            })
            ->when(isset($file_id) && !empty($file_id), function ($q) use ($file_id) {
                $q->where('b.file_id', $file_id);
            })
            ->selectRaw("b.id, b.invoice_no, b.total_invoice_value as value, f.hr_unit as unit_id, b.file_id, b.buyer_id, COALESCE(a.lc_open_bank_id,elc.lean_bank_id) as bank_id,
            b.bank_bill_no,b.statement_date,null as discount_value,null as bank_charge,null as prepaid_interest")
            ->get();
        

    }

    public function store(Request $request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            if(CmExportDiscountingMaster::where('ref_no',$request->ref_no)->exists())
            {
                $data['message'] = 'Ref no. already exists, please try again!';
                return response()->json($data);
            }
            $master = CmExportDiscountingMaster::create(collect($request)->only(['ref_no', 'unit_id', 'buyer_id', 'bank_id', 'file_id', 'type', 'discount_date','total_value', 'total_discount_value', 'interest_rate', 'total_bank_charge', 'total_prepaid_interest'])->merge(['created_by' => auth()->user()->id])->all());
            if(!$master)
            {
                DB::rollback();
                $data['message'] = 'Failed to save master data';
                return response()->json($data);
            }

            $this->file_no = DB::table('cm_file')->where('id', $master->file_id)->value('file_no');
            $this->unit_name = DB::table('hr_unit')->where('hr_unit_id', $master->unit_id)->value('hr_unit_short_name');
            $this->buyer_name = DB::table('mr_buyer')->where('b_id', $master->buyer_id)->value('b_shortname');
            $this->bank_name = DB::table('bank')->where('id', $master->bank_id)->value('bank_name');

            foreach ($request->invoices as $invoice) {
                $discount_invoice = CmExportDiscountingChild::create([
                    'cm_export_discounting_master_id' => $master->id,
                    'export_master_id' => $invoice['id'] ?? null,
                    'discount_value' => $invoice['discount_value'] ?? null,
                    'bank_charge' => $invoice['bank_charge'] ?? null,
                    'prepaid_interest' => $invoice['prepaid_interest'] ?? null
                ]);

                $discount_invoice->invoice_no = $invoice['invoice_no'];
                $discount_invoice->bank_bill_no = $invoice['bank_bill_no'];
                $discount_invoice->value = $invoice['value'];

                // dd($cm_export_discounting_master_id,$export_bill,$cm_sales_contact,$request);
                $journal = $this->createJournal($discount_invoice,$master);
                if($journal['type'] == 'error')
                {
                    DB::rollBack();
                    $data['message'] = $journal['message'];
                    return response()->json($data);
                }
            }
            DB::table('mbmcomm.export_master')->whereIn('id',collect($request->invoices)->pluck('id')->toArray())->update(['discounting_status'=>1]);
            DB::commit();

            $data['status'] = 'success';
            $data['message'] = 'Discounting data inserted successfully';

        } catch (\Exception $e) {
            DB::rollback();
            $data['status'] = 'error';
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    private function createJournal($discount_invoice,$master)
    {
        $data['type'] = 'success';
        try {
            if(DB::table('pms.entry_items')->where(['source' => $discount_invoice->export_master_id,'type' => $master->type == 2 ? 'export_dicount_loan' : 'export_rf_loan'])->exists())
            {
                $data['message'] = $discount_invoice->invoice_no." journal already exist";
                return $data;
            }
            if($discount_invoice->discount_value > 0)
            {
                
                $default_coa = accountDefaultSettings();
                $bank_margin_accounts =  $this->financeService->bank_accounts($master->bank_id);

                //1	= CD, 2=ERQ, 3=DAD,4=FCY,5=FDR,6=CD-NONDEG,6=NONE
                $bank_debit_account = !$bank_margin_accounts->isEmpty() ? collect($bank_margin_accounts)->where('unit_id',$master->unit_id)->sortBy('bat_id')->groupBy('bat_id')->map(function($q){
                    return collect($q)->first();
                }) : [];

                $bank_discount_accounts =  $this->financeService->bank_coa($master->bank_id,$master->unit_id);
                $discount_loan_coa_id = $bank_discount_accounts ? $bank_discount_accounts->discount_acc_id : null;//Discount Loan
                $rf_loan_coa_id = $bank_discount_accounts ? $bank_discount_accounts->rf_acc_id : null;//RF Loan

                $systemExchangeRates = $this->financeService->current_exchange_rate('USD',$master->discount_date);
                $exchangeRateId = $systemExchangeRates->id;
                $exchangeRate = $systemExchangeRates->tt_clean_rate;
                // account journal
                $journalInfo = [];
                $dad_value = number_format(($discount_invoice->discount_value ?? 0) * $exchangeRate,2,'.','') ?? 0;//DAD
                $bank_charge_value = number_format(($discount_invoice->bank_charge ?? 0) * $exchangeRate,2,'.','') ?? 0;//Bank Charge
                $prepaid_interest_value = number_format(($discount_invoice->prepaid_interest ?? 0) * $exchangeRate,2,'.','') ?? 0;//Prepaid Interest
                $total_rf_value = $discount_invoice->discount_value + ($discount_invoice->bank_charge ?? 0) + ($discount_invoice->prepaid_interest ?? 0);
                $journalInfo['details_id'] = $master->id;
                $journalInfo['name'] = $master->type == 2 ? 'Discount Loan' : 'RF Loan';
                $journalInfo['des'] = $master->type == 2 ? 'Discount Loan' : 'RF Loan';

                $costCenter = $this->financeService->cost_center_by_unit_dept($master->unit_id, 56); // 56 = commercial department
                if($costCenter == null){
                    $data['type'] = 'error';
                    $data['message'] = 'Unit '.$this->unit_name.' commercial cost center not found, Please contract Finance/IT team';
                    return $data;
                }
                $costCenterId = $costCenter->id;
                $journalInfo['item_details'] = [
                    ['key' => 'UNIT', 'value' => $this->unit_name],
                    ['key' => 'BUYER', 'value' => $this->buyer_name],
                    ['key' => 'BANK','value' => $this->bank_name],
                    ['key' => 'FILE NO', 'value' => $this->file_no],
                    ['key' => 'INVOICE NO','value' => $discount_invoice->invoice_no],
                    ['key' => 'BANK REF NO','value' => $discount_invoice->bank_bill_no],
                    ['key' => 'INVOICE VALUE','value' => 'USD '.$discount_invoice->value],
                    ['key' => ($master->type == 2 ? 'DISCOUNT' : 'RF').' VALUE','value' => 'USD '.$discount_invoice->discount_value],
                    ['key'=> 'INTEREST RATE (%)','value'=> $master->interest_rate.'%'],
                    ['key'=> ($master->type == 2 ? 'DISCOUNT' : 'RF').' Value','value'=> 'USD '.number_format($discount_invoice->discount_value,2,'.','')],
                    ['key'=> ($master->type == 2 ? 'DISCOUNT' : 'RF').' AMOUNT','value'=> 'BDT '.$dad_value],
                    ['key'=> 'EXCHANGE RATE','value'=> 'BDT '.$exchangeRate],
                    ['key' => 'DATE','value' => date('d-M-Y',strtotime($master->discount_date))],
                ];

                $item_data = [];
                $total_debit = $total_credit = 0;
                if($master->type == 2)
                {
                    if(isset($bank_debit_account[3]) && $discount_loan_coa_id)
                    {
                        $narration = "Amount received by bank for Discount loan drawdown under ref no. ".$discount_invoice->bank_bill_no." Invno# ".$discount_invoice->invoice_no.", Invoice value: $".$discount_invoice->value.", Amount of $".$discount_invoice->discount_value."*$exchangeRate";
                        array_push($item_data, [
                            'cost_centre_id' => $costCenterId,
                            'chart_of_account_id' => $bank_debit_account[3]->chart_of_account_id,
                            'debit' => $dad_value,
                            'credit' => 0,
                            'narration' => $narration,
                            'type' => 'export_dicount_loan',
                            'source' => $discount_invoice->export_master_id,
                        ]);
                        array_push($item_data, [
                            'cost_centre_id' => $costCenterId,
                            'chart_of_account_id' => $discount_loan_coa_id,
                            'debit' => 0,
                            'credit' => $dad_value,
                            'narration' => $narration,
                            'type' => 'export_dicount_loan',
                            'source' => $discount_invoice->export_master_id
                        ]);
                        $total_debit = $dad_value;
                        $total_credit = $dad_value;
                    }else{
                        $data['type'] = 'error';
                        $data['message'] = (!isset($bank_debit_account[3]) ? 'Bank dad account not found for' : 'Discount loan account not found for').' unit '.$this->unit_name.', Please contract Finance/IT team';
                        return $data;
                    }
                }
                if($master->type == 3)
                {
                    if(isset($bank_debit_account[3]) && $rf_loan_coa_id)
                    {
                        array_push($item_data, [
                            'cost_centre_id' => $costCenterId,
                            'chart_of_account_id' => $bank_debit_account[3]->chart_of_account_id,
                            'debit' => $dad_value,
                            'credit' => 0,
                            'narration' => "Amount received by bank for RF loan drawdown under ref no. ".$discount_invoice->bank_bill_no." Invno# ".$discount_invoice->invoice_no.", Invoice value: $".$discount_invoice->value.", Amount of $".$discount_invoice->discount_value."*$exchangeRate",
                            'type' => 'export_rf_loan',
                            'source' => $discount_invoice->export_master_id,
                        ]);
                        $total_debit += $dad_value;

                        if($bank_charge_value > 0 && $default_coa['bank_charge_export_id']) {
                            array_push($item_data, [
                                'cost_centre_id' => $costCenterId,
                                'chart_of_account_id' => $default_coa['bank_charge_export_id'],
                                'debit' => $bank_charge_value,
                                'credit' => 0,
                                'narration' => "Bank charge for RF loan under ref no. ".$discount_invoice->bank_bill_no." Invno# ".$discount_invoice->invoice_no.", Invoice value: $".$discount_invoice->value.", Bank charge amount of $".$discount_invoice->bank_charge."*$exchangeRate",
                                'type' => 'export_rf_loan',
                                'source' => $discount_invoice->export_master_id,
                            ]);
                            $total_debit += $bank_charge_value;
                        }else{
                            $data['type'] = 'error';
                            $data['message'] = 'Bank charge amount is greater than zero but bank charge account not found for unit '.$this->unit_name.', Please contract Finance/IT team';
                            return $data;
                        }
                        if($prepaid_interest_value > 0 && $default_coa['prepaid_interest_on_rf_id']) {
                            array_push($item_data, [
                                'cost_centre_id' => $costCenterId,
                                'chart_of_account_id' => $default_coa['prepaid_interest_on_rf_id'],
                                'debit' => $prepaid_interest_value,
                                'credit' => 0,
                                'narration' => "Prepaid interest for RF loan under ref no. ".$discount_invoice->bank_bill_no." Invno# ".$discount_invoice->invoice_no.", Invoice value: $".$discount_invoice->value.", Prepaid interest amount of $".$discount_invoice->prepaid_interest."*$exchangeRate",
                                'type' => 'export_rf_loan',
                                'source' => $discount_invoice->export_master_id,
                            ]);
                            $total_debit += $prepaid_interest_value;
                        }else{
                            $data['type'] = 'error';
                            $data['message'] = 'Prepaid interest amount is greater than zero but prepaid interest account not found for unit '.$this->unit_name.', Please contract Finance/IT team';
                            return $data;
                        }

                        array_push($item_data, [
                            'cost_centre_id' => $costCenterId,
                            'chart_of_account_id' => $rf_loan_coa_id,
                            'debit' => 0,
                            'credit' => $total_debit,
                            'narration' => "Amount received by bank for RF loan drawdown under ref no. ".$discount_invoice->bank_bill_no." Invno# ".$discount_invoice->invoice_no.", Invoice value: $".$discount_invoice->value.", Amount of $".$discount_invoice->total_rf_value."*$exchangeRate",
                            'type' => 'export_rf_loan',
                            'source' => $discount_invoice->export_master_id
                        ]);
                        
                        $total_credit = $total_debit;
                    }else{
                        $data['type'] = 'error';
                        $data['message'] = (!isset($bank_debit_account[3]) ? 'Bank dad account not found for' : 'RF loan account not found for').' unit '.$this->unit_name.', Please contract Finance/IT team';
                        return $data;
                    }
                }

                if($total_debit != $total_credit)
                {
                    $data['type'] = 'error';
                    $data['message'] = 'Total debit and credit amount mismatch for invoice no. '.$discount_invoice->invoice_no;
                    return $data;
                }

                $json_data = (object)[
                    'source_point' => $journalInfo['des'],
                    'show_json_data' => 1,
                    'details' => $journalInfo['item_details'],
                    'subject_id' => $master->id,
                    'subject_type' => $master->type == 2 ? 'export_discount_loan' : 'export_rf_loan',
                    'unit_id' => $master->unit_id,
                ];
                // dd($item_data,$json_data);
                $journal = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s',strtotime($master->discount_date)), 1, '', $journalInfo['name'], $item_data, $exchangeRateId, 0, 0, 0, ($costCenter ? $costCenter->company_id : 0), $json_data);
                if($journal['success'] == false)
                {
                    $data['type'] = 'error';
                    $data['message'] = $journal['message'];
                    return $data;
                }
            }else{
                $data['type'] = 'error';
                $data['message'] = $discount_invoice->invoice_no.' please enter discount amount';
                return $data;
            }
        } catch (\Exception $e) {
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
        }
        return $data;
    }

    public function show($id)
    {
        $data['status'] = 'error';
        try {
            $data['discounting'] = CmExportDiscountingMaster::findOrFail($id);
            $data['invoices'] = DB::table('mbmcomm.cm_export_discounting_child as c')
                ->join('mbmcomm.export_master as e','c.export_master_id','e.id')
                ->where('c.cm_export_discounting_master_id', $id)
                ->select('c.*','e.invoice_no','e.total_invoice_value as value','e.bank_bill_no','e.statement_date')
                ->get();
            $data['status'] = 'success';
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }


}