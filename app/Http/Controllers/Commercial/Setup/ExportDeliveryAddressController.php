<?php

namespace App\Http\Controllers\Commercial\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Merch\Port;
use App\Models\Commercial\Country;
use App\Models\Commercial\Setup\ExportDeliveryAddress;
use App\Services\Common\CommonService;
use Validator,DB;

class ExportDeliveryAddressController extends Controller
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
    $data['country'] = Country::get();
    $data['port'] = Port::get();
    // $data['exportDeliveryAddress'] = ExportDeliveryAddress::with(['country','port'])->orderByDesc('id')->get();
    $data['exportDeliveryAddress'] =[];
    return view('commercial.setup.export_delivery_address', compact('data'));

    }

    public function list(Request $request)
    {
        $query = ExportDeliveryAddress::with(['country','port']);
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
        $data['status'] = false;
    
        $validator = Validator::make($request->all(), [
            "country_id" => "required",
            "port_id" => "required"
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }

        if(DB::table('mbmcomm.cm_export_delivery_address')->where([['country_id',$request->country_id],['port_id',$request->port_id]])->whereNull('deleted_at')->exists())
        {
            $data["message"] = "This record already used!";
            return $data;
        }

        DB::beginTransaction();
        try {
                $exportDeliveryAddress = new ExportDeliveryAddress();
                $exportDeliveryAddress->country_id = $request->country_id;
                $exportDeliveryAddress->port_id = $request->port_id;
                $exportDeliveryAddress->delivery_address = $request->delivery_address;
                $exportDeliveryAddress->save();

            $data['status'] = true;
            $data['message'] = 'Data Saved Successfully';
            $data["value"] = ExportDeliveryAddress::with(['country','port'])->findOrFail($exportDeliveryAddress->id);
          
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
            "country_id" => "required",
            "port_id" => "required"
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }
        else{
            if(DB::table('mbmcomm.cm_export_delivery_address')->where([['country_id',$request->country_id],['port_id',$request->port_id],['id','<>',$id]])->whereNull('deleted_at')->exists())
            {
                $data["message"] = "This record already used!";
                return $data;
            }
        }
        
        DB::beginTransaction();
        try {
            $declaration = ExportDeliveryAddress::find($id);
            $declaration->update(collect($request->all())->except(['id','index'])->merge([
                'updated_by'=>auth()->user()->id
            ])->all());

            $data['status'] = true;
            $data['message'] = 'Data Update Successfully';
            $data["value"] =  ExportDeliveryAddress::with(['country','port'])->findOrFail($id);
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
            $exportDeliveryAddress =  ExportDeliveryAddress::findOrFail($id);
            $exportDeliveryAddress->delete();
            $data["type"] = "success";
            $data["message"] = "Successfully Deleted";
            return response($data);
        } catch (\Exception $e) {
            $data["message"] = $e->getMessage();
            return response($data);
        }
    }
}
