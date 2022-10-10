<?php

namespace App\Http\Controllers\Commercial\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Commercial\Setup\Vessel;
use Validator,DB;
use App\Services\Common\CommonService;

class VesselController extends Controller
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
      $data['vessel']  = Vessel::orderBy('id', 'desc')->get();
      return view('commercial.setup.vessel',compact('data'));
    }

    public function list(Request $request)
    {
        $query = Vessel::select('id','vessel_name','status','created_by','created_at','updated_by','updated_at');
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
            "vessel_name" => "required",
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }else{
            if(DB::table('mbmcomm.setup_vessel_name')->where('vessel_name',$request->vessel_name)->exists())
            {
                $data["message"] = "The vessel name is already used!";
                return $data;
            }
        }

        DB::beginTransaction();
        try {
            $vessel = Vessel::create(collect($request->all())->merge([
                'created_by'=>auth()->user()->id,
                'created_at'=>date('Y-m-d H:i:s'),
                'status'=>'A'
            ])->all());
           
            $data['status'] = true;
            $data['message'] = 'Data Saved Successfully';


            $data["value"] = $vessel;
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
            "vessel_name" => "required"
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }else{
            if(DB::table('mbmcomm.setup_vessel_name')->where([['vessel_name',$request->vessel_name],['id','<>',$request->id]])->exists())
            {
                $data["message"] = "The Vessel Name is already used!";
                return $data;
            }
        }
        DB::beginTransaction();
        try {
            $code = Vessel::find($id);
            $code->update(collect($request->all())->except(['id','index'])->merge([
                'updated_by'=>auth()->user()->id
            ])->all());


            
            $data['status'] = true;
            $data['message'] = 'Data Update Successfully';
            $data["value"] = $code;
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
