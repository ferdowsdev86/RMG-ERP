<?php

namespace App\Http\Controllers\Commercial\Setup;

use Validator,DB;
use App\Models\Merch\Port;
use Illuminate\Http\Request;
use App\Models\Commercial\Country;
use App\Http\Controllers\Controller;
use App\Services\Common\CommonService;
use App\Models\Commercial\Export\StuffingLocation;
use App\Models\Commercial\Setup\ExportDeliveryAddress;

class ExportStuffingLocationController extends Controller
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
    return view('commercial.setup.export_stuffing_location');

    }

    public function list(Request $request)
    {
        $query = StuffingLocation::select('id','code','address');
        return $this->commService->sortPaginate($query, $request);
    }


    public function store(Request $request)
    {
        $data['status'] = false;
        $validator = Validator::make($request->all(), [
            "code" => "required",
            "address" => "required"
        ]);
        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return response()->json($data);
        }
        //Check Code Already Exist Or Not
        if($request->id ? StuffingLocation::where([['code',$request->code],['id','<>',$request->id]])->exists() : StuffingLocation::where('code',$request->code)->exists())
        {
            $data["message"] = "This code is already used!";
            return response()->json($data);
        }
        try {
            $collection = collect($request->all())->only(['code','address']);
            $collection = $request->id ? $collection->merge(['updated_by'=>auth()->user()->id]) :  $collection->merge(['created_by'=>auth()->user()->id]);
            $result     = StuffingLocation::updateOrCreate(['id'=>$request->id],$collection->all());
            if ($result) {
                $data["value"] = $result;
                $data['status'] = true;
                $data['message'] = 'Data Saved Successfully';
            }else{
                $data['message'] = 'Failed To Save Data';
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }


    // public function destroy($id)
    // {
    //     //
    //     $data["type"] = "error";
    //     try {
    //         $exportDeliveryAddress =  ExportDeliveryAddress::findOrFail($id);
    //         $exportDeliveryAddress->delete();
    //         $data["type"] = "success";
    //         $data["message"] = "Successfully Deleted";
    //         return response($data);
    //     } catch (\Exception $e) {
    //         $data["message"] = $e->getMessage();
    //         return response($data);
    //     }
    // }
}
