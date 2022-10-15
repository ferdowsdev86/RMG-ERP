<?php

namespace App\Http\Controllers\Commercial\Setup;

use App\Models\Commercial\Setup\CourierServiceName;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator;
use App\Services\Common\CommonService;

class CourierServiceNameController extends Controller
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
        //$courier_service_name = CourierServiceName::orderBy('id', 'desc')->get();
        // dd($courier_service_name);
        $courier_service_name =[];
        return view('commercial.setup.courier_service_name',compact('courier_service_name'));
    }

    public function list(Request $request)
    {
        $query = CourierServiceName::select('id','courier_service_name','short_name','created_at','created_by','updated_at','status');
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
            'name' => 'required',
            'short_name' => 'required'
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
            $courier_service_name = new CourierServiceName();
            $courier_service_name->courier_service_name = $request->name;
            $courier_service_name->short_name = $request->short_name;
            $courier_service_name->created_by = auth()->user()->id;
            $courier_service_name->save();
            $last_id  = $courier_service_name->id;
            $this->logFileWrite("Courier Service Name Saved", $last_id);
            $data['type'] = 'success';
            $data['message']= 'Successfully Created';
            $data['value'] = $courier_service_name;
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
     * @param  \App\Models\Commercial\Setup\CourierServiceName  $courierServiceName
     * @return \Illuminate\Http\Response
     */
    public function show(CourierServiceName $courierServiceName)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Commercial\Setup\CourierServiceName  $courierServiceName
     * @return \Illuminate\Http\Response
     */
    public function edit(CourierServiceName $courierServiceName)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Commercial\Setup\CourierServiceName  $courierServiceName
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, CourierServiceName $courierServiceName)
    {
        $validator= Validator::make($request->all(),[
            'name' =>'required',
            'short_name' =>'required'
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
            
            $courier_service_name = CourierServiceName::find($request->id);
            $courier_service_name->courier_service_name = $request->name;
            $courier_service_name->short_name = $request->short_name;
            $courier_service_name->updated_by = auth()->user()->id;
            $courier_service_name->save();
            $id = $request->id;
            $this->logFileWrite("courier service name Updated", $id);
            $data['type'] = 'success';
            $data['message']= 'Successfully Updated';
            $data['value'] = $courier_service_name;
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
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Commercial\Setup\CourierServiceName  $courierServiceName
     * @return \Illuminate\Http\Response
     */
    public function destroy(CourierServiceName $courierServiceName)
    {
        $data['type'] = 'error';
        try {
            $courier_service_name = CourierServiceName::findOrFail($courierServiceName->id);
            $courier_service_name->delete();
            $data['type'] = 'success';
            $data['message']= 'Successfully Deleted';
            return response($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return response($data);
        }
    }
}
