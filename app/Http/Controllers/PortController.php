<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Merch\Port;
use App\Models\Commercial\Country;
use App\Http\Controllers\Controller;
use Validator,DB;
use App\Services\Common\CommonService;

class PortController extends Controller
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
        $data['country'] = Country::get();
       // $data['port'] = Port::with('country')->orderBy('id', 'desc')->get();
        $data['port'] =[];
       return view('commercial.setup.port',compact('data'));
    }

    public function list(Request $request)
    {
        $query = Port::with('country');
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
       
        $input = $request->all();
        $data['status'] = false;

        $validator = Validator::make($request->all(), [
            "port_name" => "required",
            "address" => "required",
            "cnt_id" => "required"
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }
        else{
            if(DB::table('mr_port')->where([['port_name',$request->port_name],['cnt_id',$request->cnt_id]])->whereNull('deleted_at')->exists())
            {
                $data["message"] = "This recoad already used!";
                return $data;
            }
        }
        DB::beginTransaction();
        try {
            $port = Port::create(collect($request->all())->merge([
                'created_by'=>auth()->user()->id,
                'created_at'=>date('Y-m-d H:i:s'),
            ])->all());
           
            $data['status'] = true;
            $data['message'] = 'Data Saved Successfully';


            $data["value"] = Port::with('country')->findOrFail($port->id);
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
        $input = $request->all();
        $data['status'] = false;

        $validator = Validator::make($request->all(), [
            "port_name" => "required",
            "address" => "required",
            "cnt_id" => "required"
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }else{
            if(DB::table('mr_port')->where([['port_name',$request->port_name],['cnt_id',$request->cnt_id],['id','<>',$request->id]])->exists())
            {
                $data["message"] = "This data already used!";
                return $data;
            }
        }
        DB::beginTransaction();
        try {
            $code = Port::find($id);
            $code->update(collect($request->all())->except(['id','index'])->merge([
                'updated_by'=>auth()->user()->id
            ])->all());

            $data['status'] = true;
            $data['message'] = 'Data Update Successfully';
            $data["value"] = Port::with('country')->findOrFail($id);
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
    }
}
