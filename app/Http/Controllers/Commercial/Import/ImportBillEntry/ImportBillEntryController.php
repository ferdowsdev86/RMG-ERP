<?php

namespace App\Http\Controllers\Commercial\Import\ImportBillEntry;

use stdClass;
use Illuminate\Http\Request;
use App\Models\Commercial\CmDad;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Commercial\BillOfEntry;
use App\Http\Requests\Commercial\ImportBillEntryRequest;

class ImportBillEntryController extends Controller
{
    public function index(){
        try {
            $data['import_bill'] = DB::table('mbmcomm.cm_dad as dad')
            // ->join('mbmcomm.cm_bank_acceptance_imp as ba','dad.bank_acceptance_id','ba.id')
            ->join('mbmcomm.bill_of_entries as bill','dad.bill_id','bill.id')
            ->join('mbmcomm.import_master as imp','dad.import_master_id','imp.id')
            ->join('mbmcomm.btb_master as btb','imp.btb_master_id','btb.id')
            ->join('cm_file as f','btb.file_id','=','f.id')
            ->join('bank','btb.bank_id','=','bank.id')
            ->select('dad.id', 'dad.import_master_id', 'dad.bill_id', 'dad.bank_acceptance_id', 'dad.invoice_no', 
            'dad.days_of_int', 'dad.int_rate', 'dad.ex_rate', 'dad.payable_amount',  DB::raw('ABS(dad.amount) as amount'),'dad.transaction_date',
            'f.file_no','bank.bank_name','btb.lc_number','bill.entry_no','btb.bbk_reference_no',
            'dad.assesment_value', 'dad.miscellaneous_cost', 'dad.cnf_commission', 'dad.vat', 'dad.part_delivery_charge'
            // 'ba.acceptance_date',
            // 'ba.due_date',DB::raw('DATEDIFF(ba.due_date,ba.acceptance_date) as diff')
            )
            ->get();

            $data['date'] = date('Y-m-d');
            return view('commercial/import/import-bill-entry/index', compact('data'));
        } catch (\Exception $e) {
            $msg= $e->getMessage();
            return redirect()->back()->with('error', $msg);
        }
    }

    public function store(ImportBillEntryRequest $request)
    {
        $data['status'] = false;
        DB::beginTransaction();
        try {
            // dd($request->all());
            $import_bill_payment = [];
            if(!empty($request->dad) && count($request->dad) > 0)
            {
                foreach ($request->dad as $payment) {
                    $invoice_no = date('ymdHs').rand(11,99);
                    $bill = BillOfEntry::find($payment['bill_id']);
                    $payment_id = CmDad::create(collect($payment)
                    ->only(['import_master_id','bill_id','bank_acceptance_id','days_of_int',
                    'int_rate','ex_rate','assesment_value', 'miscellaneous_cost', 'cnf_commission', 'vat', 'part_delivery_charge'])->merge([
                        'invoice_no' => $invoice_no,
                        'transaction_date'=>$request->payment_date,
                        'payable_amount'=>$payment['due_amount'],
                        'amount'=> -$payment['amount'],
                        'created_by' => auth()->user()->id,
                        'created_at' => date('Y-m-d H:i:s')
                    ])->all())->id;
                    if($payment_id)
                    {
                        $import_bill_payment[] = $payment_id;
                        $bill->update([
                            'paid_amount' => $bill->paid_amount + $payment['amount'],
                            'due_amount' => $payment['due_amount'] - $payment['amount']
                        ]);
                    }
                    
                }
            }

            if(count($import_bill_payment))
            {
                $data['value'] = DB::table('mbmcomm.cm_dad as dad')
                    // ->join('mbmcomm.cm_bank_acceptance_imp as ba','dad.bank_acceptance_id','ba.id')
                    ->join('mbmcomm.bill_of_entries as bill','dad.bill_id','bill.id')
                    ->join('mbmcomm.import_master as imp','dad.import_master_id','imp.id')
                    ->join('mbmcomm.btb_master as btb','imp.btb_master_id','btb.id')
                    ->join('cm_file as f','btb.file_id','=','f.id')
                    ->join('bank','btb.bank_id','=','bank.id')
                    ->select('dad.id', 'dad.import_master_id', 'dad.bill_id', 'dad.bank_acceptance_id', 'dad.invoice_no', 
                    'dad.days_of_int', 'dad.int_rate', 'dad.ex_rate', 'dad.payable_amount', DB::raw('ABS(dad.amount) as amount'),'dad.transaction_date',
                    'f.file_no','bank.bank_name','btb.lc_number','bill.entry_no','btb.bbk_reference_no',
                    'dad.assesment_value', 'dad.miscellaneous_cost', 'dad.cnf_commission', 'dad.vat', 'dad.part_delivery_charge'
                    // 'ba.due_date',DB::raw('DATEDIFF(ba.due_date,ba.acceptance_date) as diff')
                    )
                    ->whereIn('dad.id',$import_bill_payment)
                    ->get();
                $data['status'] = true;
                $data['message'] = 'Data Has Been Saved';
            }else{
                $data['message'] = 'Failed To Save Data';
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function file_wise_bill_list(Request $request)
    {
        $data = [];
        if($request->search)
        {
            $accept_bills = DB::table('mbmcomm.bill_of_entries as bill')
            // ->join('mbmcomm.bill_of_entries as bill','ba.cm_imp_data_entry_id','=','bill.id')
            ->join('mbmcomm.import_master as imp','bill.import_master_id','=','imp.id')
            ->join('mbmcomm.btb_master as btb','imp.btb_master_id','=','btb.id')
            ->join('cm_file as f','btb.file_id','=','f.id')
            ->join('bank','btb.bank_id','=','bank.id')
            ->select('btb.file_id','btb.bbk_reference_no','f.file_no','bank.bank_name','btb.lc_number',
            'imp.id as import_master_id','bill.id as bill_id','bill.entry_no','bill.paid_amount',
            'bill.due_amount', DB::raw('(IFNULL(imp.fab_value,0) + IFNULL(imp.acc_value,0)) AS value' )
            //,'ba.id as bank_acceptance_id','ba.acceptance_date','ba.due_date',DB::raw('DATEDIFF(ba.due_date,ba.acceptance_date) as diff')
            )
            ->where('f.file_no',"LIKE","%{$request->search}%")
            ->where('bill.due_amount','>',0)
            ->get();


            if(!$accept_bills->isEmpty())
            {
                $data = collect($accept_bills)->groupBy('file_no')->map(function($q){
                    $file_info = collect($q)->first();
                    $file = new stdClass;
                    $file->file_id = $file_info->file_id;
                    $file->file_no = $file_info->file_no;
                    $file->bank_name = $file_info->bank_name;
                    $file->accept_bills = $q;
                    return $file;
                })->values()->all();
            }
        }
        return response()->json($data);
    }
}
