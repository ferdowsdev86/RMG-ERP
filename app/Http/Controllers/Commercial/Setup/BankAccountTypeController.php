<?php

namespace App\Http\Controllers\Commercial\Setup;

use App\Models\Commercial\Setup\BankAccountType;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator, DBname;
use App\Services\Common\CommonService;

class BankAccountTypeController extends Controller
{
    protected $commService;

    public function __construct(CommonService $commService)
    {
        $this->commService = $commService;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
         //$bank_account = BankAccountType::orderBy('id', 'desc')->get();
        $bank_account = [];
        return view('commercial.setup.bank_account_type',compact('bank_account'));
    }

    public function list(Request $request)
    {
        $query = BankAccountType::select('id','acc_type_name','created_by','created_at','updated_at','status');
        return $this->commService->sortPaginate($query, $request);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $validator= Validator::make($request->all(),[
            'acc_type_name' =>'required'
    	]);

        if($validator->fails()){
            foreach ($validator->errors()->all() as $message){
                $data['type'] = 'error';
                $data['message']= $message;
            }
            return response($data);

        }
        $data['type'] = 'error';
        try {
            $bank_acc_type = new BankAccountType();
            $bank_acc_type->acc_type_name = $request->acc_type_name;
            $bank_acc_type->created_by = auth()->user()->id;
            $bank_acc_type->save();
            $last_id = $bank_acc_type->id;
            $this->logFileWrite("Bank Account Type Saved", $last_id);
            $data['type'] = 'success';
            $data['message']= 'Successfully Created';
            $data['value'] = $bank_acc_type;
            return response($data);
        } catch (\Exception $e) {
            $errorCode = $e->errorInfo[1];
            if($errorCode == 1062){
                $data['message'] = 'This account type already exists, Please choose another';
              }else{
                $data['message'] = $e->getMessage();
              }
            
            return response($data);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Commercial\Setup\BankAccountType  $bankAccountType
     * @return \Illuminate\Http\Response
     */
    public function show(BankAccountType $bankAccountType)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Commercial\Setup\BankAccountType  $bankAccountType
     * @return \Illuminate\Http\Response
     */
    public function edit(BankAccountType $bankAccountType)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Commercial\Setup\BankAccountType  $bankAccountType
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, BankAccountType $bankAccountType)
    {
        //
        $validator= Validator::make($request->all(),[
            'acc_type_name' =>'required'
    	]);

        if($validator->fails()){
            foreach ($validator->errors()->all() as $message){
                $data['type'] = 'error';
                $data['message']= $message;
            }
            return response($data);

        }
        $data['type'] = 'error';
        try {
            
            $bank_acc_type = BankAccountType::find($request->id);
            $bank_acc_type->acc_type_name = $request->acc_type_name;
            $bank_acc_type->updated_by = auth()->user()->id;
            $bank_acc_type->save();
            $id = $request->id;
            $this->logFileWrite("Bank Account Type Updated", $id);
            $data['type'] = 'success';
            $data['message']= 'Successfully Updated';
            $data['value'] = $bank_acc_type;
            return response($data);
        } catch (\Exception $e) {
            $errorCode = $e->errorInfo[1];
            if($errorCode == 1062){
                $data['message'] = 'This account type already exists, Please choose another';
              }else{
                $data['message'] = $e->getMessage();
              }
            
            return response($data);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Commercial\Setup\BankAccountType  $bankAccountType
     * @return \Illuminate\Http\Response
     */
    public function destroy(BankAccountType $bankAccountType)
    {
        // 

        $data['type'] = 'error';
        try {
            
            $bank_acc_type = BankAccountType::findOrFail($bankAccountType->id);
            
            $bank_acc_type->delete();
            
            $data['type'] = 'success';
            $data['message']= 'Successfully Deleted';
            $data['value'] = $bank_acc_type;
            return response($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return response($data);
        }
    }
}
