<?php
namespace App\Http\Controllers\Merch;

use App\User;
use Illuminate\Http\Request;
use App\Models\Merch\SubContract;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Inventory\MrOrderEntry;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Models\Merch\DebitNote;
use App\Models\Merch\SampleShipment;

class DebitNoteController extends Controller
{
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

}
