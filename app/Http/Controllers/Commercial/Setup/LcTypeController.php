<?php

namespace App\Http\Controllers\Commercial\Setup;

use App\Models\Commercial\Setup\LcType;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator;
use App\Services\Common\CommonService;

class LcTypeController extends Controller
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
        $lc_type = LcType::orderBy('id', 'desc')->get();
        return view('commercial.setup.lc_type',compact('lc_type'));
    }


    public function list(Request $request)
    {
        $query = LcType::select('id','lc_type_name','created_by','created_at','updated_at','status');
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
            $lc_type = new LcType();
            $lc_type->lc_type_name = $request->name;
            $lc_type->created_by = auth()->user()->id;
            $lc_type->save();
            $last_id  = $lc_type->id;
            $this->logFileWrite("LC Type Saved", $last_id);
            $data['type'] = 'success';
            $data['message']= 'Successfully Created';
            $data['value'] = $lc_type;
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
     * @param  \App\Models\Commercial\Setup\LcType  $lcType
     * @return \Illuminate\Http\Response
     */
    public function show(LcType $lcType)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Commercial\Setup\LcType  $lcType
     * @return \Illuminate\Http\Response
     */
    public function edit(LcType $lcType)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Commercial\Setup\LcType  $lcType
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, LcType $lcType)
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
            
            $lc_type = LcType::find($request->id);
            $lc_type->lc_type_name = $request->name;
            $lc_type->updated_by = auth()->user()->id;
            $lc_type->save();
            $id = $request->id;
            $this->logFileWrite("Lc Type Updated", $id);
            $data['type'] = 'success';
            $data['message']= 'Successfully Updated';
            $data['value'] = $lc_type;
            return response($data);
        } catch (\Exception $e) {
            $errorCode = $e->errorInfo[1];
            if($errorCode == 1062){
                $data['message'] = 'This Lc Type already exists, Please choose another';
              }else{
                $data['message'] = $e->getMessage();
              }
            
            return response($data);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Commercial\Setup\LcType  $lcType
     * @return \Illuminate\Http\Response
     */
    public function destroy(LcType $lcType)
    {
        $data['type'] = 'error';
        try {
            $lc_type = LcType::findOrFail($lcType->id);
            $lc_type->delete();
            $data['type'] = 'success';
            $data['message']= 'Successfully Deleted';
            return response($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return response($data);
        }
    }
}
