<?php

namespace App\Http\Controllers\Commercial\Setup;

use App\Models\Commercial\Setup\ExportHubName;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator;
use App\Services\Common\CommonService;

class ExportHubNameController extends Controller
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
        //$export_hub_name = ExportHubName::orderBy('id', 'desc')->get();
        $export_hub_name =[];
        return view('commercial.setup.export_hub_name',compact('export_hub_name'));
    }

    public function list(Request $request)
   {
    $query = ExportHubName::select('id','hub_name','created_by','created_at','updated_at','status');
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
            $export_hub = new ExportHubName();
            $export_hub->hub_name = $request->name;
            $export_hub->created_by = auth()->user()->id;
            $export_hub->save();
            $last_id  = $export_hub->id;
            $this->logFileWrite("Export hub Name Saved", $last_id);
            $data['type'] = 'success';
            $data['message']= 'Successfully Created';
            $data['value'] = $export_hub;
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
     * @param  \App\Models\Commercial\Setup\ExportHubName  $exportHubName
     * @return \Illuminate\Http\Response
     */
    public function show(ExportHubName $exportHubName)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Commercial\Setup\ExportHubName  $exportHubName
     * @return \Illuminate\Http\Response
     */
    public function edit(ExportHubName $exportHubName)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Commercial\Setup\ExportHubName  $exportHubName
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, ExportHubName $exportHubName)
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
            
            $export_hub_name = ExportHubName::find($request->id);
            $export_hub_name->hub_name = $request->name;
            $export_hub_name->updated_by = auth()->user()->id;
            $export_hub_name->save();
            $id = $request->id;
            $this->logFileWrite("Export Hub Name Updated", $id);
            $data['type'] = 'success';
            $data['message']= 'Successfully Updated';
            $data['value'] = $export_hub_name;
            return response($data);
        } catch (\Exception $e) {
            $errorCode = $e->errorInfo[1];
            if($errorCode == 1062){
                $data['message'] = 'This Export Hub Name already exists, Please choose another';
              }else{
                $data['message'] = $e->getMessage();
              }
            
            return response($data);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Commercial\Setup\ExportHubName  $exportHubName
     * @return \Illuminate\Http\Response
     */
    public function destroy(ExportHubName $exportHubName)
    {
        $data['type'] = 'error';
        try {
            $export_hub_name = ExportHubName::findOrFail($exportHubName->id);
            $export_hub_name->delete();
            $data['type'] = 'success';
            $data['message']= 'Successfully Deleted';
            return response($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return response($data);
        }
    }
}
