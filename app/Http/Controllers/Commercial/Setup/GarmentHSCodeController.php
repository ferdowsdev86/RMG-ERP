<?php

namespace App\Http\Controllers\Commercial\Setup;

use App\Http\Controllers\Controller;
use App\Models\Commercial\GarmentHSCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Services\Common\CommonService;

class GarmentHSCodeController extends Controller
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
        $data['garmentHSCode'] = GarmentHSCode::orderBy('id', 'desc')->get();
        return view('commercial.setup.garment_hs_code',compact('data'));
    }

    public function list(Request $request)
{
     $query = GarmentHSCode::select('id','hs_code','product_code','created_by','updated_by','created_at','updated_at');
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
            "hs_code" => "required",
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }else{
            if(DB::table('mbmcomm.garment_hs_code')->where('hs_code',$request->hs_code)->exists())
            {
                $data["message"] = "The H.S. code is already used!";
                return $data;
            }
        }

        DB::beginTransaction();
        try {  
            $garmentHSCode = GarmentHSCode::create(collect($request->all())->merge([
                'created_at' => date('Y-m-d H:i:s'),
                'created_by'=>auth()->user()->id
            ])->all());
           
            $data['status'] = true;
            $data['message'] = 'Data Saved Successfully';
            $data["value"] = collect($garmentHSCode)->only(['id','hs_code','product_code']);
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function update(Request $request, $id)
    {
        $input = $request->all();
        $data['status'] = false;

        $validator = Validator::make($request->all(), [
            "hs_code" => "required",
            "product_code" => "required",
           
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }else{
            if(DB::table('mbmcomm.garment_hs_code')->where([['hs_code',$request->hs_code],['id','<>',$request->id]])->exists())
            {
                $data["message"] = "The H.S. code is already used!";
                return $data;
            }
        }
        DB::beginTransaction();
        try {
            $code = GarmentHSCode::find($id);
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

}
