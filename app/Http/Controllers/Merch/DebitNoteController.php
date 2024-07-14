<?php
namespace App\Http\Controllers\Merch;

use App\User;
use Illuminate\Http\Request;
use App\Models\Merch\DebitNote;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Merch\SampleShipment;
use App\Models\GlobalSetting\BankCoa;
use App\Services\Finance\FinanceService;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;

class DebitNoteController extends Controller
{
    protected $financeService;
    public function __construct(FinanceService $financeService)
    {
        $this->financeService = $financeService;
    }
    public function index()
    {
        if(!auth()->user()->canany(['Debit Note']))
        {
            return $this->backWithError('You don\'t have permission to access this page');
        }
        $data['units']  = unit_by_id()->values();
        $data['buyers'] = buyer_by_id();
        $data['banks'] = DB::table('bank')->where('type',1)->select('id','bank_name')->get();
        $data['bank_branches'] = DB::table('bank_branch')->select('id','bank_id','branch_name')->get();
        return view('merch.debit-note.index',compact('data'));
    }

    public function dataTable(Request $request)
    {
        $query = DebitNote::when(isset($request->debit_note_no) && !empty($request->debit_note_no),function($q) use ($request){
            $q->where('debit_note_no','LIKE',"%{$request->debit_note_no}%");
        })
        ->when(isset($request->unit_id) && !empty($request->unit_id),function($q) use ($request){
            $q->whereIn('unit_id',$request->unit_id);
        })
        ->when(isset($request->buyer_id) && !empty($request->buyer_id),function($q) use ($request){
            $q->where('buyer_id',$request->buyer_id);
        })
        ->when(isset($request->bank_id) && !empty($request->bank_id),function($q) use ($request){
            $q->where('lien_buyer_id',$request->bank_id);
        })

        ->when(isset($request->from_date) && !empty($request->from_date) && isset($request->to_date) && !empty($request->to_date),function($q) use ($request){
            $q->whereBetween('debit_note_date',[$request->from_date,$request->to_date]);
        })
        ->when(isset($request->from_rcv_date) && !empty($request->from_rcv_date) && isset($request->to_rcv_date) && !empty($request->to_rcv_date),function($q) use ($request){
            $q->whereBetween('payment_rcv_date',[$request->from_rcv_date,$request->to_rcv_date]);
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
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            // dd($request->all());
            $debitNote = DebitNote::create(collect($request->all())->except(['id','ss_list'])->merge(['created_by' => auth()->user()->id])->all());
            if($debitNote)
            {
                $sampleShipmentList = collect($request->ss_list)->pluck('id')->all();
                if(count($sampleShipmentList) > 0)
                {
                    $debitNote->sample_shipments()->sync($sampleShipmentList);
                    SampleShipment::whereIn('id',$sampleShipmentList)->update(['dn_status' => 1]);
                }
                $data['status'] = 'success';
                $data['message'] = 'Data has been saved successfully';
            }else{
                $data['message'] = 'Failed to save data';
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
        $debitNote = DebitNote::with('sample_shipments')->findOrFail($id);
        return response()->json($debitNote);
    }

    public function update(int $id,Request $request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $debitNote = DebitNote::with('sample_shipments')->find($id);
            $debitNote->update(collect($request->all())->except(['id','ss_list','actions','created_by','updated_by','created_at','updated_at'])->merge(['updated_by' => auth()->user()->id])->all());
            if($debitNote)
            {
                $oldSampleShipments = collect($debitNote->sample_shipments)->pluck('id')->all();
                $newSampleShipment = collect($request->ss_list)->pluck('id')->all();
                $removedSampleShipment = array_diff($oldSampleShipments,$newSampleShipment);

                if(count($newSampleShipment) > 0)
                {
                    $debitNote->sample_shipments()->sync($newSampleShipment);
                    SampleShipment::whereIn('id',$newSampleShipment)->update(['dn_status' => 1]);
                    if(count($removedSampleShipment) > 0)
                    {
                        SampleShipment::whereIn('id',$removedSampleShipment)->update(['dn_status' => 0]);
                    }
                }
                $data['status'] = 'success';
                $data['message'] = 'Data has been updated successfully';
            }else{
                $data['message'] = 'Failed to update data';
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function SampleShipmentList(Request $request)
    {
        $orders = DB::table('sample_shipments')
        ->selectRaw("id, ss_no, unit_id, buyer_id, sample_date, total_qty, total_fob, total_value")
        ->where([['buyer_id',$request->b_id],['unit_id',$request->unit_id],['dn_status','<>',1]])
        ->when($request->debit_note_no,function($q) use ($request){
            $q->where('debit_note_no','LIKE',"%".$request->debit_note_no."%");
        })
        ->get();
        return response()->json($orders);
    }

    public function changeStatus(int $id)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {

            $debitNote          = DebitNote::with(['sample_shipments','buyer','unit','bank'])->find($id);
            $debitNote->status  = 1;
            $debitNote->updated_by  = auth()->user()->id;
            if($debitNote->update())
            {
                $default_coa        = accountDefaultSettings();
                $user               = User::with('employee')->find($debitNote->created_by);
                $cost_center        = $this->financeService->cost_center_by_unit_dept($debitNote->unit_id,$user->employee->as_department_id);
                $rate               = getExchangeRates(1, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
                $exchangeRateId     = isset($rate['rate']->id) ? $rate['rate']->id : false;
                // $bankCoa            = BankCoa::where([['bank_id',$debitNote->lien_bank_id],['unit_id',$debitNote->unit_id]])->first();
                $debitAccountId     = $default_coa['tre_acc_id'] ?? null;
                $creditAccountId    = $default_coa['re_acc_id'] ?? null;

                if($debitAccountId && $creditAccountId)
                {
                    $json_data = (object)[
                        'source_point' => 'DEBIT NOTE',
                        'show_json_data' => 1,
                        'details' => [
                            ['key'=> 'DEBIT NOTE NO.','value'=> $debitNote->debit_note_no],
                            ['key'=> 'SAMPLE NO.','value'=> implode(', ',$debitNote->sample_shipments->pluck('ss_no')->all())],
                            ['key'=> 'BUYER','value'=> $debitNote->buyer->b_name],
                            ['key'=> 'AMOUNT','value'=> 'USD '.number_format($debitNote->total_value,2,'.',',')],
                            ['key'=> 'DATE','value'=> date('d-M-y',strtotime($debitNote->debit_note_date))],
                        ],
                        'subject_id' => $debitNote->id,
                        'subject_type' => 'debit-note',
                    ];
                    $entry_data = [];
                    $entry_data[] = [
                        'cost_centre_id' => $cost_center->id,
                        'chart_of_account_id' => $debitAccountId,
                        'debit' => $debitNote->total_value,
                        'credit' => 0,
                        'narration' => 'Debit Note :: Debit Note No. '.$debitNote->debit_note_no.' and Buyer '.$debitNote->buyer->b_name,
                        'type' => 'debit-note',
                        'source' => $debitNote->id
                    ];
                    $entry_data[] = [
                        'cost_centre_id' => $cost_center->id,
                        'chart_of_account_id' => $creditAccountId,
                        'debit' => 0,
                        'credit' => $debitNote->total_value,
                        'narration' => "Debit Note :: Debit Note No. $debitNote->debit_note_no and Bank ".$debitNote->bank->bank_name,
                        'type' => 'debit-note',
                        'source' => $debitNote->id
                    ];

                    $journal = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s',strtotime($debitNote->debit_note_date)), 1, '', 'Debit Note', $entry_data,  $exchangeRateId , 0, 0, 0, ($cost_center ? $cost_center->company_id : 0), $json_data);
                    if($journal['success'] == true)
                    {
                        $buyer_ledger = (object)[
                            'supplier_id' => $debitNote->buyer_id,
                            'date' => date('Y-m-d',strtotime($debitNote->debit_note_date)),
                            'debit' => $debitNote->total_value,
                            'credit' => 0,
                            'payment_type' => 'bank-transfer',
                            'payment_details' => "Debit Note No. $debitNote->debit_note_no",
                            'notes' => "Debit Note No. $debitNote->debit_note_no",
                            'bank_account_id' => 0,
                            'supplier_payment_id' => 0,
                            'exchange_rate_id' =>  $exchangeRateId,
                            'supplier_type'=> 8,//8=Buyer
                            'entry_id' => $journal['entry']->id
                        ];
                        $buyer_ledger_data =  $this->financeService->saveSupplierLedger($buyer_ledger,8);
                        if(!$buyer_ledger_data)
                        {
                            DB::rollback();
                            $data['message'] = 'Failed to create buyer ledger!';
                            return response()->json($data);
                        }
                        DB::commit();
                        $data['status'] = 'success';
                        $data['message'] = 'Debit note send status changed successfully';
                    }else{
                        DB::rollback();
                        $data['message'] = 'Failed to create journal!';
                        return response()->json($data);
                    }
                }else{
                    $data['message'] = 'Chart of account head not found!';
                }
            }else{
                $data['message'] = 'Failed to change send status!';
            }

        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);

    }
}
