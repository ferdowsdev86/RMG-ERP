<?php

namespace App\Http\Controllers\Commercial\Setup;

use App\Models\Commercial\Setup\BtbFromDate;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator, DB;
use App\Services\Common\CommonService;

class BtbFromDateController extends Controller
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
       // $btb_from_date = BtbFromDate::orderBy('id', 'desc')->get();
       $btb_from_date =[];
        // dd($btb_from_date);
        return view('commercial.setup.btb_from_date',compact('btb_from_date'));
    }
    
    public function list(Request $request)
    {
	$query = BtbFromDate::select('id','name','created_by','created_at','updated_at','status');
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
        // dd($request->all());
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
            $btb_from_date = new BtbFromDate();
            $btb_from_date->name = $request->name;
            $btb_from_date->created_by = auth()->user()->id;
            $btb_from_date->save();
            $last_id  = $btb_from_date->id;
            $this->logFileWrite("BTB From Date Saved", $last_id);
            $data['type'] = 'success';
            $data['message']= 'Successfully Created';
            $data['value'] = $btb_from_date;
            return response($data);
        } catch (\Exception $e) {
            $errorCode = $e->errorInfo[1];
            if($errorCode == 1062){
                $data['message'] = 'This BTB From Date already exists, Please choose another';
              }else{
                $data['message'] = $e->getMessage();
              }
            
            return response($data);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Commercial\Setup\BtbFromDate  $btbFromDate
     * @return \Illuminate\Http\Response
     */
    public function show(BtbFromDate $btbFromDate)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Commercial\Setup\BtbFromDate  $btbFromDate
     * @return \Illuminate\Http\Response
     */
    public function edit(BtbFromDate $btbFromDate)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Commercial\Setup\BtbFromDate  $btbFromDate
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, BtbFromDate $btbFromDate)
    {
        //dd($request->all());  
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
            
            $btb_from_date = BtbFromDate::find($request->id);
            $btb_from_date->name = $request->name;
            $btb_from_date->updated_by = auth()->user()->id;
            $btb_from_date->save();
            $id = $request->id;
            $this->logFileWrite("Btb From Date Updated", $id);
            $data['type'] = 'success';
            $data['message']= 'Successfully Updated';
            $data['value'] = $btb_from_date;
            return response($data);
        } catch (\Exception $e) {
            $errorCode = $e->errorInfo[1];
            if($errorCode == 1062){
                $data['message'] = 'This btb from date already exists, Please choose another';
              }else{
                $data['message'] = $e->getMessage();
              }
            
            return response($data);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Commercial\Setup\BtbFromDate  $btbFromDate
     * @return \Illuminate\Http\Response
     */
    public function destroy(BtbFromDate $btbFromDate)
    {
        $data['type'] = 'error';
        try {
            
            $btb_from_date = BtbFromDate::findOrFail($btbFromDate->id);
            
            $btb_from_date->delete();
            
            $data['type'] = 'success';
            $data['message']= 'Successfully Deleted';
            $data['value'] = $btb_from_date;
            return response($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return response($data);
        }
    }
}
