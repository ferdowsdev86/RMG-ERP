<?php

namespace App\Http\Controllers\Commercial\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Commercial\Setup\ExportForwarder;
use App\Services\Common\CommonService;
use Validator,DB;

class ExportForwarderController extends Controller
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
        //
        $data['warehouseAddress'] = [];
        return view('commercial.setup.export_forwarder', compact('data'));
    }

    public function list(Request $request)
    {
     $query = ExportForwarder::select('id','name','address','license_no','created_by','updated_by','created_at','updated_at','deleted_at');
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
        //
        $input = $request->all();

        $data['status'] = false;

        $validator = Validator::make($request->all(), [
            "name" => "required",
            "license_no" => "required"
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }

        DB::beginTransaction();
        try {
            $getId = array();
          
            if($request->exportForwarderAddress==null)
            {
                $data["message"] = "Address required !!!!";
                return $data;
            }
                foreach($request->exportForwarderAddress as $x => $val) 
                 {
                    if(DB::table('mbmcomm.export_forwarder')->where('name',$request->name)->where('address',$val['export_forwarder'])->whereNull('deleted_at')->exists())
                    {
                        $data["message"] = "This record already used!";
                        return $data;
                    }
                        $exportForwarder = new ExportForwarder();
                        $exportForwarder->name = $request->name;
                        $exportForwarder->license_no = $request->license_no;
                        $exportForwarder->address = $val['export_forwarder'];
                        $exportForwarder->created_by = auth()->user()->id;
                        $exportForwarder->save();
                        $getId[] = $exportForwarder->id;
                 }
       

            $data['status'] = true;
            $data['message'] = 'Data Saved Successfully';

          
            $data["value"] = ExportForwarder::whereIn('id', $getId)
            ->where('name', $request->name)
            ->where('license_no', $request->license_no)
            ->get();

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }
    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
        $input = $request->all();
        $data['status'] = false;

        $validator = Validator::make($request->all(), [
            "name" => "required",
            "address" => "required",
            "license_no"=> "required",
          
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }
        else{
            if(DB::table('mbmcomm.export_forwarder')->where([['name',$request->name],['address',$request->address],['license_no',$request->license_no],['id','<>',$id]])->whereNull('deleted_at')->exists())
            {
                $data["message"] = "This record already used!";
                return $data;
            }
        }

      
        DB::beginTransaction();
        try {

            $exportForwarder = ExportForwarder::find($id);
            $exportForwarder->update(collect($request->all())->except(['id','index'])->merge([
                'updated_by'=>auth()->user()->id
            ])->all());

            $data['status'] = true;
            $data['message'] = 'Data Update Successfully';
            
            $data["value"] = ExportForwarder::findOrFail($id);
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
        $data["type"] = "error";
        try {
            $exportForwarder = ExportForwarder::findOrFail($id);
            $exportForwarder->delete();
            $data["type"] = "success";
            $data["message"] = "Successfully Deleted";
            return response($data);
        } catch (\Exception $e) {
            $data["message"] = $e->getMessage();
            return response($data);
        }
    }
}
