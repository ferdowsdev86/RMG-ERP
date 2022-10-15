<?php

namespace App\Http\Controllers\Commercial\Setup;

use App\Models\Commercial\Setup\IncoTerm;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator;
use App\Services\Common\CommonService;

class IncoTermController extends Controller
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
      //  $inco_term = IncoTerm::orderBy('id', 'desc')->get();
      $inco_term = [];
      return view('commercial.setup.inco_term',compact('inco_term'));
    }

    public function list(Request $request)
    {
	$query = IncoTerm::select('id','name','created_by','created_at','updated_at','status');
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
            $inco_term = new IncoTerm();
            $inco_term->name = $request->name;
            $inco_term->created_by = auth()->user()->id;
            $inco_term->save();
            $last_id  = $inco_term->id;
            $this->logFileWrite("Inco Term Saved", $last_id);
            $data['type'] = 'success';
            $data['message']= 'Successfully Created';
            $data['value'] = $inco_term;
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
     * @param  \App\Models\Commercial\Setup\IncoTerm  $incoTerm
     * @return \Illuminate\Http\Response
     */
    public function show(IncoTerm $incoTerm)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Commercial\Setup\IncoTerm  $incoTerm
     * @return \Illuminate\Http\Response
     */
    public function edit(IncoTerm $incoTerm)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Commercial\Setup\IncoTerm  $incoTerm
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, IncoTerm $incoTerm)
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
            
            $inco_term = IncoTerm::find($request->id);
            $inco_term->name = $request->name;
            $inco_term->updated_by = auth()->user()->id;
            $inco_term->save();
            $id = $request->id;
            $this->logFileWrite("Inco Term Updated", $id);
            $data['type'] = 'success';
            $data['message']= 'Successfully Updated';
            $data['value'] = $inco_term;
            return response($data);
        } catch (\Exception $e) {
            $errorCode = $e->errorInfo[1];
            if($errorCode == 1062){
                $data['message'] = 'This Inco Term already exists, Please choose another';
              }else{
                $data['message'] = $e->getMessage();
              }
            
            return response($data);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Commercial\Setup\IncoTerm  $incoTerm
     * @return \Illuminate\Http\Response
     */
    public function destroy(IncoTerm $incoTerm)
    {
        $data['type'] = 'error';
        try {
            $inco_term = IncoTerm::findOrFail($incoTerm->id);
            $inco_term->delete();
            $data['type'] = 'success';
            $data['message']= 'Successfully Deleted';
            return response($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return response($data);
        }
    }
}
