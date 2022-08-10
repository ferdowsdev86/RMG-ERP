<?php

namespace App\Http\Controllers\Compliance;

use DB, Cache,Validator;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Compliance\ComplianceItemModel;
use App\Models\Compliance\ComplianceItemTransaction;


class ItemTransactionCntroller extends Controller
{

    protected $model;

    public function __construct(ComplianceItemTransaction $model)
    {
        $this->model = $model;
    }

    public function index()
    {
        $data['units'] = collect(unit_authorization_by_id())->pluck('hr_unit_short_name')->merge(['MBM2'])->all();
        $data['transactions'] = DB::table('compliance_item_transactions as t')
        ->select('t.*','i.name','ti.name as transaction_name')
        ->join('compliance_item_models as i','t.item_id','=','i.id')
        ->join('compliance_item_models as ti','t.transaction_item_id','=','ti.id')
        ->whereNull('t.deleted_at')
        ->orderByDesc('t.id')
        ->get();
        $data['items'] = ComplianceItemModel::select('id','name','is_transaction')->orderBy('id','asc')->orderBy('sub_category_id','asc')->where('is_transaction',2)->get();
        $data['transactional_items'] = ComplianceItemModel::select('id','name','is_transaction')->orderBy('id','asc')->orderBy('sub_category_id','asc')->where('is_transaction',1)->get();
        $data['date'] = date('Y-m-d');
        // dd($data);
        return view('compliance.transaction',compact('data'));
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $data['status'] = false;

        $validator = Validator::make($request->all(),[
            'unit' => 'required',
            'item_id' => 'required',
            'transaction_item_id' => 'required',
            'paid_amount' => 'required|numeric|gt:0',
            'paid_date' => 'required|date|date_format:Y-m-d',

        ],[
            'item_id.required' => 'The paying for field is required',
            'transaction_item_id.required' => 'The payable item field is required',
        ]);

        if($validator->fails()){
            foreach($validator->errors()->all() as $message){
                $data['message'][] = $message;
            }
            return $data;
        }
        DB::beginTransaction();
        try {

            $transaction = $this->model->create(collect($request->all())->except('index','id')->merge([
                'created_by' => auth()->user()->id
            ])->all());

            $data['value'] = DB::table('compliance_item_transactions as t')
            ->select('t.*','i.name','ti.name as transaction_name')
            ->join('compliance_item_models as i','t.item_id','=','i.id')
            ->join('compliance_item_models as ti','t.transaction_item_id','=','ti.id')
            ->where('t.id',$transaction->id)
            ->first();
            $data['status'] = true;
            $data['message']= 'Successfully Created';
            $this->logFileWrite("Item Transaction Saved", $transaction->id);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
            
        }
        return response()->json($data);
    }

    public function update(Request $request, $id)
    {
        $data['status'] = false;
        $validator = Validator::make($request->all(),[
            'unit' => 'required',
            'item_id' => 'required',
            'transaction_item_id' => 'required',
            'paid_amount' => 'required|numeric|gt:0',
            'paid_date' => 'required|date|date_format:Y-m-d',

        ],[
            'item_id.required' => 'The paying for field is required',
            'transaction_item_id.required' => 'The payable item field is required',
        ]);

        if($validator->fails()){
            foreach($validator->errors()->all() as $message){
                $data['message'][] = $message;
            }
            return $data;
        }
        DB::beginTransaction();
        try {
            $transaction = $this->model->findOrFail($id)->update(collect($request->all())->except('id','index')->merge([
                'updated_by' => auth()->user()->id
            ])->all());
            $data['value'] = DB::table('compliance_item_transactions as t')
            ->select('t.*','i.name','ti.name as transaction_name')
            ->join('compliance_item_models as i','t.item_id','=','i.id')
            ->join('compliance_item_models as ti','t.transaction_item_id','=','ti.id')
            ->where('t.id',$id)
            ->first();
            $data['status'] = true;
            $data['message']= 'Successfully Updated';
            $this->logFileWrite("Item Transaction Updated", $id);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
            
        }
        return response()->json($data);
    }

    public function destroy($id)
    {
        $data['status'] = false;
        DB::beginTransaction();
        try {
            $item = $this->model->findOrFail($id)->delete();
            $data['status'] = true;
            $data['message']= 'Successfully Deleted';
            $this->logFileWrite("Item Transaction Deleted", $id);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
            
        }
        return response()->json($data);
    }
}
