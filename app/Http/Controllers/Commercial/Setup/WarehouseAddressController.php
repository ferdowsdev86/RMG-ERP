<?php

namespace App\Http\Controllers\Commercial\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Merch\Country;
use App\Models\Commercial\Setup\WarehouseAddress;
use App\Services\Common\CommonService;
use Validator,DB;

class WarehouseAddressController extends Controller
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
        $data['country']= Country::get();
        $data['warehouseAddress'] = [];
        return view('commercial.setup.warehouse', compact('data'));
    }


    public function list(Request $request)
    {
     $query = WarehouseAddress::with('country')->where('updated_status','=', 1);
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
            "country_id" => "required",
           
            
           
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
          
            if($request->warehouse==null)
            {
                $data["message"] = "Warehouse required !!!!";
                return $data;
            }
                foreach($request->warehouse as $x => $val) 
                 {
                    if(DB::table('mbmcomm.cm_warehouse_address')->where('country_id',$request->country_id)->where('warehouse_address',$val['warehouse_address'])->whereNull('deleted_at')->exists())
                    {
                        $data["message"] = "This record already used!";
                        return $data;
                    }
                        $warehouseAddress = new WarehouseAddress();
                        $warehouseAddress->country_id = $request->country_id;
                        $warehouseAddress->warehouse_address = $val['warehouse_address'];
                        $warehouseAddress->created_by = auth()->user()->id;
                        $warehouseAddress->save();
                        $getId[] = $warehouseAddress->id;
                 }
       

            $data['status'] = true;
            $data['message'] = 'Data Saved Successfully';

          
            $data["value"] = WarehouseAddress::with('country')
            ->whereIn('id', $getId)
            ->where('country_id', $request->country_id)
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
            "country_id" => "required",
            "warehouse_address" => "required",
          
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }
        else{
            if(DB::table('mbmcomm.cm_warehouse_address')->where([['country_id',$request->country_id],['updated_status',1],['warehouse_address',$request->warehouse_address],['id','<>',$id]])->whereNull('deleted_at')->exists())
            {
                $data["message"] = "This record already used!";
                return $data;
            }
        }

      
        DB::beginTransaction();
        try {

            $warehouseAddress = WarehouseAddress::find($id);
            $warehouseAddress->update(collect($request->all())->except(['id','index','flag'])->merge([
                'updated_by'=>auth()->user()->id
            ])->all());

            $data['status'] = true;
            $data['message'] = 'Data Update Successfully';
            
            $data["value"] = WarehouseAddress::with('country')->findOrFail($id);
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
            $warehouseAddress = WarehouseAddress::findOrFail($id);
            $warehouseAddress->delete();
            $data["type"] = "success";
            $data["message"] = "Successfully Deleted";
            return response($data);
        } catch (\Exception $e) {
            $data["message"] = $e->getMessage();
            return response($data);
        }
    }

    public function invoiceCount(Request $request)
    {
        $data["type"] = "error";
        $data["addressChange"] = false;
        try {

            if(!(DB::table('mbmcomm.cm_warehouse_address')->where('warehouse_address', 'LIKE', '%'.$request->warehouse_address.'%')->exists()))
            {
                $data["addressChange"] = true;
            }
            $totalInvioce = DB::table('mbmcomm.export_master')
            ->where('warehouse_address_id',$request->id)
            ->count();

            $data["invioceCount"] = $totalInvioce;
            $data["type"] = "success";
            return response($data);
        } catch (\Exception $e) {
            $data["message"] = $e->getMessage();
            return response($data);
        }
    }

    public function updateCheck(Request $request)
    {
       
        $data["type"] = "error";
        try {
        DB::beginTransaction();
        $warehouseAddress = new WarehouseAddress(); 
        $warehouseAddress->country_id = $request->country_id;
        $warehouseAddress->warehouse_address = $request->warehouse_address;
        $warehouseAddress->updated_status = 1;
        $warehouseAddress->created_by = auth()->user()->id;
        $warehouseAddress->created_at = date('Y-m-d H:i:s');
        $warehouseAddress->save();

        $warehouseAddressupdated = WarehouseAddress::find($request->id);
        $warehouseAddressupdated->updated_status = 0;
        $warehouseAddressupdated->updated_by = auth()->user()->id;
        $warehouseAddressupdated->updated_at = date('Y-m-d H:i:s');
        $warehouseAddressupdated->save();
        $data["message"] = "Successfully Updated";
        $data["type"] = "success";
        if($request->flag == 1)
        {
            DB::table('mbmcomm.export_master')
            ->where('warehouse_address_id',$request->id)
            ->update(['warehouse_address_id'=>$warehouseAddress->id]);
        }
        DB::commit();
        } catch (\Exception $e) {
        DB::rollback();
        $data["message"] = $e->getMessage();
        }
        return response($data);
    }
}
