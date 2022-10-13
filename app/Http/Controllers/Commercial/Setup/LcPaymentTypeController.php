<?php

namespace App\Http\Controllers\Commercial\Setup;

use App\Models\Commercial\Setup\LcPaymentType;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Common\CommonService;
use Validator;

class LcPaymentTypeController extends Controller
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
        //$lc_payment_type = LcPaymentType::orderBy('id', 'desc')->get();
        $lc_payment_type = [];
        return view('commercial.setup.lc_payment_type',compact('lc_payment_type'));
    }

    public function list(Request $request)
        {
            $query = LcPaymentType::select('id','type_name','created_by','created_at','updated_at','status');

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
            'name' => 'required'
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
            $lc_payment_type = new LcPaymentType();
            $lc_payment_type->type_name = $request->name;
            $lc_payment_type->created_by = auth()->user()->id;
            $lc_payment_type->save();
            $last_id  = $lc_payment_type->id;
            $this->logFileWrite("LC Payment Type Saved", $last_id);
            $data['type'] = 'success';
            $data['message']= 'Successfully Created';
            $data['value'] = $lc_payment_type;
            return response($data);
        } catch (\Exception $e) {
            $errorCode = $e->errorInfo[1];
            if($errorCode == 1062){
                $data['message'] = $e->errorInfo[2];
              }else{
                $data['message'] = $e->getMessage();
              }
            return response($data);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Commercial\Setup\LcPaymentType  $lcPaymentType
     * @return \Illuminate\Http\Response
     */
    public function show(LcPaymentType $lcPaymentType)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Commercial\Setup\LcPaymentType  $lcPaymentType
     * @return \Illuminate\Http\Response
     */
    public function edit(LcPaymentType $lcPaymentType)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Commercial\Setup\LcPaymentType  $lcPaymentType
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, LcPaymentType $lcPaymentType)
    {
        $validator= Validator::make($request->all(),[
            'name' =>'required'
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
            
            $lc_payment_type = LcPaymentType::find($request->id);
            $lc_payment_type->type_name = $request->name;
            $lc_payment_type->updated_by = auth()->user()->id;
            $lc_payment_type->save();
            $id = $request->id;
            $this->logFileWrite("Lc Payment Type Updated", $id);
            $data['type'] = 'success';
            $data['message']= 'Successfully Updated';
            $data['value'] = $lc_payment_type;
            return response($data);
        } catch (\Exception $e) {
            $errorCode = $e->errorInfo[1];
            if($errorCode == 1062){
                $data['message'] = 'This Lc Payment Type already exists, Please choose another';
              }else{
                $data['message'] = $e->getMessage();
              }
            
            return response($data);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Commercial\Setup\LcPaymentType  $lcPaymentType
     * @return \Illuminate\Http\Response
     */
    public function destroy(LcPaymentType $lcPaymentType)
    {
        $data['type'] = 'error';
        try {
            $lc_payment_type = LcPaymentType::findOrFail($lcPaymentType->id);
            $lc_payment_type->delete();
            $data['type'] = 'success';
            $data['message']= 'Successfully Deleted';
            return response($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return response($data);
        }
    }
}
