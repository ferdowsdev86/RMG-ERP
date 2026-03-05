<?php
namespace App\Http\Controllers\Commercial\Bank;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Rap2hpoutre\FastExcel\FastExcel;
use App\Models\Commercial\ExportMaster;
use App\Models\PmsModels\Accounts\Entry;
use App\Services\Finance\FinanceService;
use App\Models\Commercial\ExportChildPOInfo;
use App\Models\Commercial\ApparelInvoiceTracking;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;

class ApparelInvoiceController extends Controller
{
    protected $financeService;
    public function __construct(FinanceService $financeService)
    {
        $this->financeService = $financeService;
        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 10000);
    }

    public function index()
    {
        // $offset = 901;
        // $limit = 300;
        // $invoices =  DB::table('mbmcomm.export_master as e')
        // ->join('cm_sales_contract as s', 'e.cm_sales_contract_id', 's.id')
        //  ->where([['s.lsa_status',1],['e.total_invoice_qty','>',0],['e.buyer_id',68]])
        // ->whereNull('total_actual_invoice_value')
        // // ->offset($offset)
        // // ->limit($limit)
        // ->get();
        // // dd($invoices);
        // DB::beginTransaction();
        // try {
        //     foreach ($invoices as $key => $invoice) {
        //         $total_value = 0;
        //         $exportChild = ExportChildPOInfo::where('export_master_id',$invoice->id)->get();
        //         foreach ($exportChild as $child) {
        //             $actual_value = number_format($child->actual_unit_price * $child->inv_qty,2,'.','');
        //             ExportChildPOInfo::findOrFail($child->id)->update(['actual_value' => $actual_value]);
        //             $total_value += $actual_value;
        //         }
        //         ExportMaster::findOrFail($invoice->id)->update(['actual_invoice_value' => $total_value,'total_actual_invoice_value' => $total_value]);
        //     }
        //     DB::commit();
        // } catch (\Throwable $th) {
        //     DB::rollBack();
        //     dd($th->getMessage());
        // }
        // dd('ok');
        $data['permission'] = auth()->user()->canany(['Apparel Invoice']);
        $data['current_date'] = date('Y-m-d');
        return view('commercial.bank.apparel-invoice', compact('data'));
    }

    public function dataTable(Request $request)
    {
        // DB::enableQueryLog();
        $invoice_no = isset($request->invoice_no) ? $request->invoice_no : null;
        $query = DB::table('mbmcomm.apparel_invoice_tracking as m')
            ->selectRaw("m.*,(SELECT GROUP_CONCAT(e.invoice_no SEPARATOR ', ')
                    FROM mbmcomm.export_master as e WHERE e.ait_id = m.id) as invoices")
            ->when(isset($request->search) && !empty($request->search), function ($q) use ($request) {
                $q->where(function ($o) use ($request) {
                    $o->where('m.code', 'like', "%{$request->search}%");
                });
            })
            ->when(isset($request->code) && !empty($request->code), function ($q) use ($request) {
                $q->where('m.code', 'like', "%{$request->code}%");
            })
            ->when(!empty($invoice_no), function ($q) use ($invoice_no) {
                $q->where(function ($subQuery) use ($invoice_no) {
                    $subQuery->whereRaw("
                       (SELECT GROUP_CONCAT(e.invoice_no SEPARATOR ', ')
                    FROM mbmcomm.export_master as e WHERE e.ait_id = m.id) LIKE ?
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
        $filename = 'apparel-invoice-tracking-list.xlsx';

        $exportedFilePath = (new FastExcel($query->get()))->export($filename, function($row){
            return [
                'ERP Code' => $row->code,
                'TTL Value ($)' => $row->total_value,
                'Date' => $row->payment_due_date,
                'Invoices' => $row->invoices,
            ];
        });
        return response()->json(['download' => url('/').'/'.$filename]);
    }

    public function store(Request $request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {

            $userId = auth()->user()->id;
            if(isset($request->id) && !empty($request->id))
            {
                $master = ApparelInvoiceTracking::find($request->id);
                $master->update(collect($request->all())->only([
                    "code","payment_due_date","tt_value","tt_charge","payment_gateway",
                    "claimed_value","buyer_approved_value","ifc_received_value",
                    "ifc_charge_value","apparel_value","apparel_paid_value","buyer_vcom_value","buyer_penalty_value"
                ])->merge(['updated_by' => $userId])->all());
            }else{
                $master = ApparelInvoiceTracking::create(collect($request->all())->only([
                    "code","payment_due_date","tt_value","tt_charge","payment_gateway",
                    "claimed_value","buyer_approved_value","ifc_received_value",
                    "ifc_charge_value","apparel_value","apparel_paid_value","buyer_vcom_value","buyer_penalty_value"
                ])->merge(['created_by' => $userId])->all());
            }
            if($master)
            {
                if(isset($request->id) && !empty($request->id))
                {
                    ExportMaster::where('ait_id',$master->id)->update([
                    'buyer_adjustment_value' => null,
                    'buyer_price_adjustment' => null,
                    'buyer_vcom_value' => null,
                    'buyer_penalty_value' => null,
                    'buyer_approved_value' => null,
                    'ifc_received_value' => null,
                    'ifc_charge_value' => null,
                    'apparel_adjustment_value' => null,
                    'apparel_paid_value' => null,
                    'buyer_adjustment_type' => null,
                    'apparel_adjustment_type' => null,
                    'ait_id'=>null,
                    'ait_serial' => 0,
                    'payment_due_date' => null]);
                }
                foreach ($request->invoices as $key => $inv) {
                    ExportMaster::findOrFail($inv['id'])->update(collect($inv)->only(['buyer_adjustment_value','buyer_approved_value','ifc_received_value','ifc_charge_value',
                    'apparel_adjustment_value','apparel_paid_value','buyer_adjustment_type','apparel_adjustment_type','buyer_price_adjustment','buyer_vcom_value','buyer_penalty_value'])->merge([
                        'ait_id'=>$master->id,
                        'ait_serial' => $key+1,
                        'payment_due_date' => $request->payment_due_date
                    ])->all());
                }

                DB::commit();
                $data['status'] = 'success';
                $data['message'] = 'Data hsa been saved';
            }else{
                DB::rollBack();
                $data['message'] = 'Failed to save data';
            }
        } catch (\Exception $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function invoice_list(Request $request)
    {
        $id = isset($request->id) ? $request->id : null;
        $countries = [80,230,55,110,384,44,99,167];
        $invoices = DB::table('mbmcomm.export_master as e')
        ->leftJoin('mr_buyer as b', 'e.buyer_id','b.b_id')
        ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id','s.id')
        ->leftJoin('bank as bn', 's.lc_open_bank_id', 'bn.id')
        ->leftJoin('bank as rbn', 's.ref_lien_bank_id', 'rbn.id')
        ->leftJoin('cm_file as f', 'e.file_id','f.id')
        ->leftJoin('hr_unit as u', 'f.hr_unit','u.hr_unit_id')
        ->leftJoin('mr_country as des', 'e.country_id', '=', 'des.cnt_id')
        ->selectRaw("e.id,e.invoice_no,
        f.file_no,u.hr_unit_short_name as unit,des.cnt_name,bn.short_code as bank_name,
        rbn.short_code as apparel_bank_name,e.ait_id,e.lsa_status,b.b_shortname,b.b_name,
        e.total_actual_invoice_value,e.total_invoice_value,e.country_id,e.buyer_id,
        e.buyer_adjustment_value,e.buyer_approved_value,e.ifc_received_value,e.ifc_charge_value,s.ref_lien_bank_id as apparel_bank_id,
        e.apparel_adjustment_value,e.apparel_paid_value,e.ait_serial,e.buyer_price_adjustment,e.buyer_vcom_value,e.buyer_penalty_value
        ")
        ->when(!empty($id),function($q) use ($id){
            $q->where('e.ait_id', $id)
            ->where('e.lsa_status', 1)->orderBy('e.ait_serial','asc');
        })
        ->when(empty($id),function($q){
            $q->whereNull('e.ait_id')->where('e.lsa_status',1)->orderBy('e.id','asc');
        })
        ->get();
        if(!$invoices->isEmpty())
        {
            $invoices = collect($invoices)->map(function($q) use ($countries){
                $q->checked = $q->ait_id ? true : false;
                $q->buyer_adjustment_type =  $q->buyer_adjustment_type ?? '2';
                $q->buyer_adjustment_value = $q->buyer_adjustment_value;
                $q->buyer_approved_value = $q->buyer_approved_value ?? $q->total_actual_invoice_value;
                $q->buyer_price_adjustment = $q->buyer_price_adjustment ?? null;
                $q->buyer_vcom_value = $q->buyer_vcom_value ?? null;
                $q->buyer_penalty_value = $q->buyer_penalty_value ?? null;
                $q->ifc_received_value = $q->ifc_received_value ?? null;
                $q->ifc_charge_value = $q->ifc_charge_value ?? null;
                $q->apparel_adjustment_type = $q->apparel_adjustment_type ?? '2';
                $q->apparel_adjustment_value = $q->ait_id ? $q->apparel_adjustment_value : (in_array($q->country_id,$countries) ? number_format(($q->total_invoice_value*0.03),2,'.','') : null);
                $q->apparel_paid_value = $q->ait_id ? $q->apparel_paid_value : number_format($q->total_invoice_value - $q->apparel_adjustment_value,2,'.','');
                return $q;
            });
        }

        return response()->json($invoices);

    }

    public function show(int $id)
    {
        $data = DB::table('mbmcomm.export_master as e')
        ->join('mbmcomm.apparel_invoice_tracking as a', 'e.ait_id','a.id')
        ->join('cm_sales_contract as s', 'e.cm_sales_contract_id','s.id')
        ->join('bank as bn', 's.lc_open_bank_id', 'bn.id')
        ->join('cm_file as f', 'e.file_id','f.id')
        ->join('hr_unit as u', 'f.hr_unit','u.hr_unit_id')
        ->leftJoin('mr_country as des', 'e.country_id', '=', 'des.cnt_id')
        ->selectRaw("a.id,a.code,a.total_value,a.payment_due_date,u.hr_unit_short_name as unit,bn.short_code as bank,e.invoice_no,e.elc_no,
        e.elc_date,e.invoice_date,des.cnt_name,e.total_actual_invoice_value,e.total_invoice_value,e.buyer_adjustment_value,
        e.buyer_approved_value,e.ifc_received_value,e.ifc_charge_value,e.buyer_price_adjustment,e.buyer_vcom_value,e.buyer_penalty_value,
        e.apparel_adjustment_value,e.apparel_paid_value,e.ait_serial,e.buyer_adjustment_type,e.apparel_adjustment_type")
        ->where('e.ait_id',$id)
        ->get()->groupBy('unit')->map(function($u,$ukey){
            $unit = (Object)[];
            $unit->name = $ukey;
            $unit->banks = collect($u)->groupBy('bank')->map(function($b,$bkey){
                $bank = (Object)[];
                $bank->name = $bkey;
                $bank->invoices = collect($b)->sortBy('ait_serial')->values();
                $bank->total_actual_invoice_value = number_format(collect($b)->sum('total_actual_invoice_value'),2,'.','');
                $bank->total_invoice_value = number_format(collect($b)->sum('total_invoice_value'),2,'.','');
                $bank->buyer_adjustment_value = number_format(collect($b)->sum('buyer_adjustment_value'),2,'.','');
                $bank->buyer_approved_value = number_format(collect($b)->sum('buyer_approved_value'),2,'.','');
                $bank->ifc_received_value = number_format(collect($b)->sum('ifc_received_value'),2,'.','');
                $bank->ifc_charge_value = number_format(collect($b)->sum('ifc_charge_value'),2,'.','');
                $bank->apparel_adjustment_value = number_format(collect($b)->sum('apparel_adjustment_value'),2,'.','');
                $bank->apparel_paid_value = number_format(collect($b)->sum('apparel_paid_value'),2,'.','');
                return $bank;
            })->values();
            $unit->total_actual_invoice_value = number_format(collect($unit->banks)->sum('total_actual_invoice_value'),2,'.','');
            $unit->total_invoice_value = number_format(collect($unit->banks)->sum('total_invoice_value'),2,'.','');
            $unit->buyer_adjustment_value = number_format(collect($unit->banks)->sum('buyer_adjustment_value'),2,'.','');
            $unit->buyer_approved_value = number_format(collect($unit->banks)->sum('buyer_approved_value'),2,'.','');
            $unit->ifc_received_value = number_format(collect($unit->banks)->sum('ifc_received_value'),2,'.','');
            $unit->ifc_charge_value = number_format(collect($unit->banks)->sum('ifc_charge_value'),2,'.','');
            $unit->apparel_adjustment_value = number_format(collect($unit->banks)->sum('apparel_adjustment_value'),2,'.','');
            $unit->apparel_paid_value = number_format(collect($unit->banks)->sum('apparel_paid_value'),2,'.','');
            return $unit;
        })->values();
        return response()->json($data);
    }

    public function apparel_payment_received_details(int $id)
    {
         $data = DB::table('mbmcomm.export_master as e')
        ->join('mbmcomm.apparel_invoice_tracking as a', 'e.ait_id','a.id')
        ->join('cm_sales_contract as s', 'e.cm_sales_contract_id','s.id')
        ->join('bank as bn', 's.lc_open_bank_id', 'bn.id')
         ->leftJoin('bank as rbn', 's.ref_lien_bank_id', 'rbn.id')
        ->join('cm_file as f', 'e.file_id','f.id')
        ->join('hr_unit as u', 'f.hr_unit','u.hr_unit_id')
        ->leftJoin('mr_country as des', 'e.country_id', '=', 'des.cnt_id')
        ->selectRaw("a.id,a.code,a.total_value,a.payment_due_date,u.hr_unit_short_name as unit,bn.short_code as bank,e.invoice_no,e.elc_no,
        e.elc_date,e.invoice_date,des.cnt_name,e.total_actual_invoice_value,e.total_invoice_value,e.buyer_adjustment_value,
        e.buyer_approved_value,e.ifc_received_value,e.ifc_charge_value,rbn.bank_name as apparel_bank_name,s.ref_lien_bank_id as apparel_bank_id,
        e.apparel_adjustment_value,e.apparel_paid_value,e.ait_serial,buyer_adjustment_type,apparel_adjustment_type")
        ->where('e.ait_id',$id)
        ->get();
        return response()->json($data);
    }

    public function apparel_payment_received(Request $request)
    {
        // dd($request->all());
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $userId = auth()->user()->id;
            $master = ApparelInvoiceTracking::find($request->id);
            $master->update(collect($request->all())->only([
                "code","apparel_dad_date","total_value","tt_charge","payment_gateway",
                "claimed_value","buyer_approved_value","ifc_received_value","tt_value",
                "ifc_charge_value","apparel_value","apparel_paid_value","buyer_vcom_value","buyer_penalty_value"
            ])->merge(['updated_by' => $userId,'apparel_dad_status' => 1])->all());

            if($master)
            {
                $costCenter       = $this->financeService->cost_center_by_unit_dept(21, 56);
                $costCenterId     = $costCenter->id;
                $companyId        = $costCenter->company_id??0;
                $exchange_rate    = $this->financeService->current_exchange_rate('USD',$request->apparel_dad_date);
                $default_coa      = accountDefaultSettings();
                $bankCoa = collect($request->invoices)->keyBy('apparel_bank_id')->map(function ($inv) {
                    return $this->financeService->bank_coa($inv['apparel_bank_id'], 21);
                })->toArray();
                $bankAccounts = collect($request->invoices)->keyBy('apparel_bank_id')->map(function ($inv) {
                    $accounts     = $this->financeService->bank_accounts($inv['apparel_bank_id']);
                    return !$accounts->isEmpty() ? collect($accounts)->where('unit_id', 21)->sortBy('bat_id')->groupBy('bat_id')->map->first()->toArray() : [];
                })->toArray();

                $maxValueInvoiceId = collect($request->invoices)->sortByDesc('total_actual_invoice_value')->first()['id'];

                foreach ($request->invoices as $key => $inv) {
                    ExportMaster::findOrFail($inv['id'])->update(collect($inv)->only(['buyer_adjustment_value','buyer_approved_value','ifc_received_value','ifc_charge_value',
                    'apparel_adjustment_value','apparel_paid_value','buyer_adjustment_type','apparel_adjustment_type','buyer_price_adjustment','buyer_vcom_value','buyer_penalty_value'])->merge([
                        'apparel_dad_status' => 1
                    ])->all());

                    if($inv['buyer_price_adjustment'] > 0)
                    {
                        $priceAdjustmentJournal = $this->priceAdjustmentJournal($request,$inv,$costCenterId,$companyId,$exchange_rate,$default_coa['tre_acc_id'],$default_coa['re_acc_id']);
                        if($priceAdjustmentJournal['status'] == 'error')
                        {
                            DB::rollBack();
                            $data['message'] = $inv['invoice_no']." price adjustment journal ".$priceAdjustmentJournal['message'];
                            return response()->json($data);
                        }
                    }
                    if($inv['buyer_vcom_value'] > 0 || $inv['buyer_penalty_value'] > 0)
                    {
                        $buyerChargeOrPenaltyAdjustmentJournal = $this->buyerChargeOrPenaltyAdjustmentJournal($request,$inv,$costCenterId,$companyId,$exchange_rate,$default_coa['vcom_charge_acc_id'],$default_coa['penalty_acc_id'],$default_coa['tre_acc_id'],$default_coa['currency_gain_loss_account']);
                        if($buyerChargeOrPenaltyAdjustmentJournal['status'] == 'error')
                        {
                            DB::rollBack();
                            $data['message'] = $inv['invoice_no']." buyer cahrge or penalty adjustment journal ".$buyerChargeOrPenaltyAdjustmentJournal['message'];
                            return response()->json($data);
                        }
                    }
                    if($inv['ifc_received_value'] > 0)
                    {
                        $paymentReceivedJournal = $this->paymentReceivedJournal($request,$inv,$costCenterId,$companyId,$exchange_rate,$default_coa['tre_acc_id'],$bankCoa[$inv['apparel_bank_id']] ?? null, $bankAccounts[$inv['apparel_bank_id']] ?? [],$default_coa['currency_gain_loss_account'],($maxValueInvoiceId == $inv['id'] ? $request->tt_charge : 0));
                        if($paymentReceivedJournal['status'] == 'error')
                        {
                            DB::rollBack();
                            $data['message'] = $inv['invoice_no']." payment received journal ".$paymentReceivedJournal['message'];
                            return response()->json($data);
                        }
                    }else{
                        DB::rollBack();
                        $data['message'] = $inv['invoice_no']." received value is required";
                        return response()->json($data);
                    }
                }
                // dd('ok');
                DB::commit();
                $data['status'] = 'success';
                $data['message'] = 'Data hsa been saved';
            }else{
                DB::rollBack();
                $data['message'] = 'Failed to save data';
            }
        } catch (\Exception $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    private function priceAdjustmentJournal($request,$invoice,$costCenterId,$companyId,$exchangeRate,$tre_acc_id,$re_acc_id)
    {
        $invoice_receivable = Entry::with('exchangeRate')->where(['source_point'=>'TRE to RE','subject_id'=>$invoice['id'],'unit_id'=>21,'subject_type'=>'export_receivable'])->where('debit','>',0)->orderBy('id','asc')->first();
        if(!$invoice_receivable)
        {
            return ['status' => 'error','message'=>$invoice['invoice_no'].' receivable journal is missing.'];
        }
        $exchange_rate_id   = $invoice_receivable->exchange_rate_id;
        $exhange_rate = collect(json_decode($invoice_receivable->exchangeRate->rates))->all()[2]->tt_clean_rate ?? collect(json_decode($invoice_receivable->exchangeRate->rates))->all()[2]->selling_rate;

        $total_amount = number_format($invoice['buyer_price_adjustment'] * $exhange_rate,2,'.','');
        $salesType = $invoice['buyer_adjustment_type'] === '1' ? 'Increase' : 'Decrease';

        $json_details = [
            ['key' => 'TT Reference Code', 'value' => $request->code],
            ['key' => 'Bank', 'value' => $invoice['apparel_bank_name']],
            ['key' => 'File No.', 'value' => $invoice['file_no']],
            ['key' => 'Buyer', 'value' => $invoice['b_name']],
            ['key' => 'Invoice No', 'value' => $invoice['invoice_no']],
            ['key' => "Price $salesType Value", 'value' => 'USD ' . $invoice['buyer_price_adjustment']],
            ['key' => 'EXCHANGE RATE', 'value' => 'BDT ' . $exhange_rate],
        ];

        $json_data = (object)[
            'source_point' => 'TRE to RE',
            'show_json_data' => 1,
            'details' => $json_details,
            'subject_id' => $invoice['id'],
            'subject_type' => 'export_receivable_price_adjustment',
            'unit_id' => 21//Apparel
        ];

        $item_data = [];
        array_push($item_data, [
            'cost_centre_id' => $costCenterId,
            'chart_of_account_id' => $invoice['buyer_adjustment_type'] === '1' ? $tre_acc_id : $re_acc_id,
            'debit' =>  $total_amount,
            'credit' => 0,
            'narration' => "Sales $salesType ".$invoice['b_name'].", $".$invoice['buyer_price_adjustment']."@$exhange_rate Fno: ".$invoice['file_no'].", Invno# ".$invoice['invoice_no'].", Bank: ".$invoice['apparel_bank_name'],
            'type' => 'export_receivable_price_adjustment',
            'source' => $invoice['id'],
            'supplier_id' => $invoice['buyer_id'],
            'supplier_type' => 9
        ]);

        array_push($item_data, [
            'cost_centre_id' => $costCenterId,
            'chart_of_account_id' => $invoice['buyer_adjustment_type'] === '1' ? $re_acc_id : $tre_acc_id,
            'debit' => 0,
            'credit' => $total_amount,
            'narration' =>"Sales $salesType ".$invoice['b_name'].", $".$invoice['buyer_price_adjustment']."@$exhange_rate Fno: ".$invoice['file_no'].", Invno# ".$invoice['invoice_no'].", Bank: ".$invoice['apparel_bank_name'],
            'type' => 'export_receivable_price_adjustment',
            'source' => $invoice['id'],
            'supplier_id' => $invoice['buyer_id'],
            'supplier_type' => 9
        ]);
//   dd($item_data,$json_data);
        $journal = $this->financeService->saveLedgerEntries(5, ($request->apparel_dad_date ? date('Y-m-d H:i:s',strtotime($request->apparel_dad_date)) : date('Y-m-d H:i:s')), 1, '', 'TRE to RE', $item_data, $exchange_rate_id, 0, 0, 0, $companyId, $json_data);

        if($journal['success'] == true)
        {
            $buyer_ledger = (object)[
                'supplier_id' => $invoice['buyer_id'],
                'date' => $request->apparel_dad_date,
                'debit' => $invoice['buyer_adjustment_type'] === 2 ? $total_amount : 0,
                'credit' => $invoice['buyer_adjustment_type'] === 2 ? 0 : $total_amount,
                'payment_type' => 'bank-transfer',
                'payment_details' => "Sales $salesType ",
                'notes' => "Sales $salesType ".$invoice['invoice_no'],
                'bank_account_id' => 0,
                'supplier_payment_id' => 0,
                'exchange_rate_id' =>  $exchange_rate_id,
                'supplier_type'=> 9, //buyer
                'entry_id' => $journal['entry']->id
            ];
            $this->financeService->saveSupplierLedger($buyer_ledger,9);
            $data['status'] = 'success';
            $data['message'] = 'Successfully journal created';
        }else{
            $data['status'] = 'error';
            $data['message'] = $journal['message'];
        }
        return $data;
    }

    private function buyerChargeOrPenaltyAdjustmentJournal($request,$invoice,$costCenterId,$companyId,$exchangeRate,$vcom_charge_acc_id,$penalty_acc_id,$tre_acc_id,$currency_gain_loss_acc_id)
    {
        $invoice_receivable = Entry::with('exchangeRate')->where(['source_point'=>'TRE to RE','subject_id'=>$invoice['id'],'unit_id'=>21,'subject_type'=>'export_receivable'])->where('debit','>',0)->orderBy('id','asc')->first();
        if(!$invoice_receivable)
        {
            return ['status' => 'error','message'=>$invoice['invoice_no'].' receivable journal is missing.'];
        }
        $receivable_exhange_rate = collect(json_decode($invoice_receivable->exchangeRate->rates))->all()[2]->tt_clean_rate ?? collect(json_decode($invoice_receivable->exchangeRate->rates))->all()[2]->selling_rate;

        $receivable_vcom_charge_amount = number_format($invoice['buyer_vcom_value'] * $receivable_exhange_rate,2,'.','');
        $receivable_penalty_amount = number_format($invoice['buyer_penalty_value'] * $receivable_exhange_rate,2,'.','');

        $vcom_charge_amount = number_format($invoice['buyer_vcom_value'] * $exchangeRate->tt_clean_rate,2,'.','');
        $penalty_amount = number_format($invoice['buyer_penalty_value'] * $exchangeRate->tt_clean_rate,2,'.','');
        $total_amount = $vcom_charge_amount + $penalty_amount;
        $salesType = $invoice['buyer_adjustment_type'] === 1 ? 'Decrease' : 'Increase';
        $json_details = [
            ['key' => 'TT Reference Code', 'value' => $request->code],
            ['key' => 'Bank', 'value' => $invoice['apparel_bank_name']],
            ['key' => 'File No.', 'value' => $invoice['file_no']],
            ['key' => 'Buyer', 'value' => $invoice['b_name']],
            ['key' => 'Invoice No', 'value' => $invoice['invoice_no']],
            ['key' => 'VCOM Charge Value', 'value' => 'USD ' . $invoice['buyer_vcom_value'] ?? 0],
            ['key' => 'Penalty Value', 'value' => 'USD ' . $invoice['buyer_penalty_value'] ?? 0],
            ['key' => 'EXCHANGE RATE', 'value' => 'BDT ' . $exchangeRate->tt_clean_rate],
        ];

        $json_data = (object)[
            'source_point' => 'Export Buyer Adjustment',
            'show_json_data' => 1,
            'details' => $json_details,
            'subject_id' => $invoice['id'],
            'subject_type' => 'export_buyer_adjustment',
            'unit_id' => 21//Apparel
        ];

        $item_data = [];
        $debitSum = $creditSum = 0;
        if($invoice['buyer_vcom_value'] > 0 && $vcom_charge_acc_id)
        {
            array_push($item_data, [
                'cost_centre_id' => $costCenterId,
                'chart_of_account_id' => $vcom_charge_acc_id,
                'debit' => $receivable_vcom_charge_amount,
                'credit' => 0,
                'narration' => "Sales VCOM charge adjustment ".$invoice['b_name'].", $".$invoice['buyer_vcom_value']."@$receivable_exhange_rate Fno: ".$invoice['file_no'].", Invno# ".$invoice['invoice_no'].", Bank: ".$invoice['apparel_bank_name'],
                'type' => 'export_buyer_adjustment',
                'source' => $invoice['id'],
            ]);
            $debitSum += $receivable_vcom_charge_amount;
        }
        if($invoice['buyer_penalty_value'] > 0 && $vcom_charge_acc_id)
        {
            array_push($item_data, [
                'cost_centre_id' => $costCenterId,
                'chart_of_account_id' => $penalty_acc_id,
                'debit' => $receivable_penalty_amount,
                'credit' => 0,
                'narration' => "Sales Penalty adjustment ".$invoice['b_name'].", $".$invoice['buyer_penalty_value']."@$receivable_exhange_rate Fno: ".$invoice['file_no'].", Invno# ".$invoice['invoice_no'].", Bank: ".$invoice['apparel_bank_name'],
                'type' => 'export_buyer_adjustment',
                'source' => $invoice['id'],
            ]);
            $debitSum += $receivable_penalty_amount;
        }

        array_push($item_data, [
            'cost_centre_id' => $costCenterId,
            'chart_of_account_id' => $tre_acc_id,
            'debit' => 0,
            'credit' => $total_amount,
            'narration' =>"Sales adjustment ".$invoice['b_name'].", $".(($invoice['buyer_vcom_value']??0)+($invoice['buyer_penalty_value']??0))."@$exchangeRate->tt_clean_rate Fno: ".$invoice['file_no'].", Invno# ".$invoice['invoice_no'].", Bank: ".$invoice['apparel_bank_name'],
            'type' => 'export_buyer_adjustment',
            'source' => $invoice['id'],
            'supplier_id' => $invoice['buyer_id'],
            'supplier_type' => 9
        ]);
        $creditSum += $total_amount;
        $gain = $loss = 0;
        if($total_amount > $debitSum)
        {
            $loss = number_format($total_amount - $debitSum,2,'.','');
        }elseif($total_amount < $debitSum){
            $gain = number_format($debitSum - $total_amount ,2,'.','');
        }

        if($currency_gain_loss_acc_id && ($gain > 0 || $loss > 0))
        {
            array_push($item_data, [
                'cost_centre_id' => $costCenterId,
                'chart_of_account_id' => $currency_gain_loss_acc_id,
                'debit' => $loss > 0 ? $loss : 0,
                'credit' => $gain > 0 ? $gain : 0,
                'narration' => 'Exchange '. ($gain > 0 ? 'gain' : 'loss').' for $'.(($invoice['buyer_vcom_value']??0)+($invoice['buyer_penalty_value']??0))." Fno: ".$invoice['file_no'].", Invno# ".$invoice['invoice_no'].", Bank: ".$invoice['apparel_bank_name'],
                'type' => 'export_buyer_adjustment',
                'source' => $invoice['id'],
            ]);

            $debitSum += $loss;
            $creditSum += $gain;
        }
        // dd($item_data);
        if (number_format($debitSum,2,'.','') != number_format($creditSum,2,'.','')) {
            $data['status'] = 'error';
            $data['message'] = 'Adjustment Journal debit and credit balance mismatch';
            return $data;
        }

        $journal = $this->financeService->saveLedgerEntries(5, ($request->apparel_dad_date ? date('Y-m-d H:i:s',strtotime($request->apparel_dad_date)) : date('Y-m-d H:i:s')), 1, '', 'Export Buyer Adjustment', $item_data, $exchangeRate->id, 0, 0, 0, $companyId, $json_data);

        if($journal['success'] == true)
        {
            $buyer_ledger = (object)[
                'supplier_id' => $invoice['buyer_id'],
                'date' => $request->apparel_dad_date,
                'debit' => 0,
                'credit' => number_format($total_amount,2,'.',''),
                'payment_type' => 'bank-transfer',
                'payment_details' => 'Trade Receivable',
                'notes' => $invoice['invoice_no']." trade receivable credit",
                'bank_account_id' => 0,
                'supplier_payment_id' => 0,
                'exchange_rate_id' =>  $exchangeRate->id,
                'supplier_type'=> 9, //buyer
                'entry_id' => $journal['entry']->id
            ];
            $this->financeService->saveSupplierLedger($buyer_ledger,9);
            $data['status'] = 'success';
            $data['message'] = 'Successfully journal created';
        }else{
            $data['status'] = 'error';
            $data['message'] = $journal['message'];
        }
        return $data;
    }

    private function paymentReceivedJournal($request,$invoice,$costCenterId,$companyId,$exchangeRate,$tre_acc_id,$bank_coa, $bank_accounts,$currency_gain_loss_acc_id,$tt_charge = 0)
    {
        $total_received_amount_usd = ($invoice['ifc_received_value']-$tt_charge) + $invoice['ifc_charge_value'] + $tt_charge;
        $received_amount    = number_format(($invoice['ifc_received_value']-$tt_charge) * $exchangeRate->tt_clean_rate,2,'.','');
        $charge_amount      = number_format($invoice['ifc_charge_value'] * $exchangeRate->tt_clean_rate,2,'.','');
        $tt_charge_amount   = number_format($tt_charge * $exchangeRate->tt_clean_rate,2,'.','');
        $total_amount       = $received_amount + $charge_amount + $tt_charge_amount;
        $paymentGateway     = $request->payment_gateway;
        $charge_acc_id      = $paymentGateway == 1 ? ($bank_coa->epp_acc_id ?? 0) : ($bank_coa->fcc_acc_id ?? 0);
        $bank_charge_acc_id = $bank_coa->bank_charge_acc ?? 0;
        $json_details = [
            ['key' => 'TT Reference Code', 'value' => $request->code],
            ['key' => 'Bank', 'value' => $invoice['apparel_bank_name']],
            ['key' => 'File No.', 'value' => $invoice['file_no']],
            ['key' => 'Buyer', 'value' => $invoice['b_name']],
            ['key' => 'Invoice No', 'value' => $invoice['invoice_no']],
            ['key' => ($paymentGateway == 1 ? 'IFC' : 'Bank') . ' Received Value', 'value' => 'USD ' . $invoice['ifc_received_value'] ?? 0],
            ['key' => ($paymentGateway == 1 ? 'EPP' : 'FCC') . ' Charge Value', 'value' => 'USD ' . $invoice['ifc_charge_value'] ?? 0],
            ['key' => 'Bank Charge Value', 'value' => 'USD ' . $tt_charge],
            ['key' => 'EXCHANGE RATE', 'value' => 'BDT ' . $exchangeRate->tt_clean_rate],
        ];

        $json_data = (object)[
            'source_point' => 'Export Apparel Payment Received',
            'show_json_data' => 1,
            'details' => $json_details,
            'subject_id' => $invoice['id'],
            'subject_type' => 'export_apparel_payment_received',
            'unit_id' => 21//Apparel
        ];

        $item_data = [];
        $debitSum = $creditSum = 0;
        if($invoice['ifc_received_value'] > 0 && isset($bank_accounts[3]))
        {
            array_push($item_data, [
                'cost_centre_id' => $costCenterId,
                'chart_of_account_id' => $bank_accounts[3]->chart_of_account_id,
                'debit' => $received_amount,
                'credit' => 0,
                'narration' => "Transfer to DAD account ".$invoice['b_name'].", $".$invoice['ifc_received_value']."@$exchangeRate->tt_clean_rate Fno: ".$invoice['file_no'].", Invno# ".$invoice['invoice_no'].", Bank: ".$invoice['apparel_bank_name'],
                'type' => 'export_apparel_payment_received',
                'source' => $invoice['id'],
            ]);
            $debitSum += $received_amount;
        }
        if($invoice['ifc_charge_value'] > 0 && $charge_acc_id)
        {
            array_push($item_data, [
                'cost_centre_id' => $costCenterId,
                'chart_of_account_id' => $charge_acc_id,
                'debit' => $charge_amount,
                'credit' => 0,
                'narration' => "Transfer to ".($paymentGateway == 1 ? 'EPP' : 'FCC')." account ".$invoice['b_name'].", $".$invoice['ifc_charge_value']."@$exchangeRate->tt_clean_rate Fno: ".$invoice['file_no'].", Invno# ".$invoice['invoice_no'].", Bank: ".$invoice['apparel_bank_name'],
                'type' => 'export_apparel_payment_received',
                'source' => $invoice['id'],
            ]);
            $debitSum += $charge_amount;
        }
        if($tt_charge_amount > 0 && $bank_charge_acc_id)
        {
            array_push($item_data, [
                'cost_centre_id' => $costCenterId,
                'chart_of_account_id' => $bank_charge_acc_id,
                'debit' => $tt_charge_amount,
                'credit' => 0,
                'narration' => "Transfer to bank charge general account ".$invoice['b_name'].", $".$tt_charge."@$exchangeRate->tt_clean_rate Fno: ".$invoice['file_no'].", Invno# ".$invoice['invoice_no'].", Bank: ".$invoice['apparel_bank_name'],
                'type' => 'export_apparel_payment_received',
                'source' => $invoice['id'],
            ]);
            $debitSum += $tt_charge_amount;
        }

        $invoice_receivable = Entry::with('exchangeRate')->where(['source_point'=>'TRE to RE','subject_id'=>$invoice['id'],'unit_id'=>21,'subject_type'=>'export_receivable'])->where('debit','>',0)->orderBy('id','asc')->first();
        if(!$invoice_receivable)
        {
            return ['status' => 'error','message'=>$invoice['invoice_no'].' receivable journal is missing.'];
        }
        $exchange_rate_id   = $invoice_receivable->exchange_rate_id;
        $exhange_rate = collect(json_decode($invoice_receivable->exchangeRate->rates))->all()[2]->tt_clean_rate ?? collect(json_decode($invoice_receivable->exchangeRate->rates))->all()[2]->selling_rate;
        $receivable_amount = number_format($total_received_amount_usd * $exhange_rate,2,'.','');
        $creditSum += $receivable_amount;
        array_push($item_data, [
            'cost_centre_id' => $costCenterId,
            'chart_of_account_id' => $tre_acc_id,
            'debit' => 0,
            'credit' => $receivable_amount,
            'narration' => "Payment received from ".$invoice['b_name'].", $".$total_received_amount_usd."@$exhange_rate Fno: ".$invoice['file_no'].", Invno# ".$invoice['invoice_no'].", Bank: ".$invoice['apparel_bank_name'],
            'type' => 'export_apparel_payment_received',
            'source' => $invoice['id'],
            'supplier_id' => $invoice['buyer_id'],
            'supplier_type' => 9
        ]);

        $gain = $loss = 0;

        if($receivable_amount > $debitSum)
        {
            $loss = number_format($receivable_amount - $debitSum,2,'.','');
        }elseif($receivable_amount < $debitSum){
            $gain = number_format($debitSum - $receivable_amount ,2,'.','');
        }


        if($currency_gain_loss_acc_id && ($gain > 0 || $loss > 0))
        {
            array_push($item_data, [
                'cost_centre_id' => $costCenterId,
                'chart_of_account_id' => $currency_gain_loss_acc_id,
                'debit' => $loss > 0 ? $loss : 0,
                'credit' => $gain > 0 ? $gain : 0,
                'narration' => 'Exchange '. ($gain > 0 ? 'gain' : 'loss').' for $'.$invoice['total_actual_invoice_value']." Fno: ".$invoice['file_no'].", Invno# ".$invoice['invoice_no'].", Bank: ".$invoice['apparel_bank_name'],
                'type' => 'export_buyer_adjustment',
                'source' => $invoice['id'],
            ]);

            $debitSum += $loss;
            $creditSum += $gain;
        }

        if (number_format($debitSum,2,'.','') != number_format($creditSum,2,'.','')) {

            $data['status'] = 'error';
            $data['message'] = 'debit and credit balance mismatch';
            return $data;
        }

        $journal = $this->financeService->saveLedgerEntries(5, ($request->apparel_dad_date ? date('Y-m-d H:i:s',strtotime($request->apparel_dad_date)) : date('Y-m-d H:i:s')), 1, '', 'Export Apparel Payment Received', $item_data, $exchangeRate->id, 0, 0, 0, $companyId, $json_data);

        if($journal['success'] == true)
        {
            $buyer_ledger = (object)[
                'supplier_id' => $invoice['buyer_id'],
                'date' => $request->apparel_dad_date,
                'debit' => 0,
                'credit' => $receivable_amount,
                'payment_type' => 'bank-transfer',
                'payment_details' => 'Trade Receivable',
                'notes' => $invoice['invoice_no']." payment received",
                'bank_account_id' => 0,
                'supplier_payment_id' => 0,
                'exchange_rate_id' =>  $exchange_rate_id,
                'supplier_type'=> 9, //buyer
                'entry_id' => $journal['entry']->id
            ];
            $this->financeService->saveSupplierLedger($buyer_ledger,9);
            $data['status'] = 'success';
            $data['message'] = 'Successfully journal created';
        }else{
            $data['status'] = 'error';
            $data['message'] = $journal['message'];
        }
        return $data;
    }
}
