<?php

namespace App\Http\Controllers\Commercial\Setup;

use App\Http\Controllers\Controller;
use App\Models\Commercial\Setup\Epz;
use Illuminate\Http\Request;
use App\Services\Common\CommonService;
use Validator,DB;

class EPZController extends Controller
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
       // $data['epz'] = Epz::orderBy('id', 'desc')->get();
      $data['epz'] = [];
        return view('commercial.setup.epz',compact('data'));
    }

    public function list(Request $request)
    {  
    $query = Epz::select('id','name','address','created_by','updated_by','created_at','updated_at','deleted_at');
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
            "name" => 'required',
            "address" => 'required'
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }else{
            if(DB::table('mbmcomm.cm_epz')->where('name',$request->name)->whereNull('deleted_at')->exists())
            {
                $data["message"] = "This data already used!";
                return $data;
            }
        }

        DB::beginTransaction();
        try {
                $epz = new Epz();
                $epz->name = $request->name;
                $epz->address = $request->address;
                $epz->created_by = auth()->user()->id;
                $epz->created_at = date('Y-m-d H:i:s');
                $epz->save();
              
            
            $data['status'] = true;
            $data['message'] = 'Data Saved Successfully';
            $data["value"] = $epz;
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
            "name" => 'required',
            "address" => 'required'
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }else{
            if(DB::table('mbmcomm.cm_epz')->where([['name',$request->name],['id','<>',$request->id]])
            ->whereNull('deleted_at')
            ->exists())
            {
                $data["message"] = "This data already used!";
                return $data;
            }
        }
        DB::beginTransaction();
        try {
            $code = Epz::find($id);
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
        $epz["type"] = "error";
        try {
            $epz = Epz::findOrFail($id);
            $epz->delete();
            $epz["type"] = "success";
            $epz["message"] = "Successfully Deleted";
            return response($epz);
        } catch (\Exception $e) {
            $epz["message"] = $e->getMessage();
            return response($epz);
        }
    }
}
