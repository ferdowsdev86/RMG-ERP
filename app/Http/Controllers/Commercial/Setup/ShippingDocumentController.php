<?php

namespace App\Http\Controllers\Commercial\Setup;

use App\Http\Controllers\Controller;
use App\Models\Commercial\ExportMaster;
use Illuminate\Http\Request;
use App\Models\Merch\Country;
use App\Models\Commercial\Setup\ShippingDocument;
use App\Services\Common\CommonService;
use Validator,DB;

class ShippingDocumentController extends Controller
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
       // $data['shippingDocument'] = ShippingDocument::with('country')->orderByDesc('id')->get();
       $data['shippingDocument'] =[];
       return view('commercial.setup.shipping_documents', compact('data'));
    }

    public function list(Request $request)
    {
        $query = ShippingDocument::with('country')->where('updated_status',1);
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

            foreach($request->document as $x => $val)
            {
                if(DB::table('mbmcomm.cm_shipping_documents')->where([['country_id',$request->country_id],['documents_address',$val['documents_address']]])->whereNull('deleted_at')->exists())
                {
                    $data["message"] = "This record already used!";
                    return $data;
                }else{
                    $validator = Validator::make($val,[
                        "documents_address" => 'required'
                    ]);

                    if ($validator->fails()) {
                        foreach ($validator->errors()->all() as $message) {
                            $data["message"][] = $message;
                        }
                        return $data;
                    }
                }
                $shippingDocument = new ShippingDocument();
                $shippingDocument->country_id = $request->country_id;
                $shippingDocument->documents_address = $val['documents_address'];
                $shippingDocument->created_by = auth()->user()->id;
                $shippingDocument->save();
                $getId[] = $shippingDocument->id;
              }
            $data['status'] = true;
            $data['message'] = 'Data Saved Successfully';
            $data["value"] = ShippingDocument::with('country')
            ->whereIn('id', $getId)
            ->where('country_id',$request->country_id)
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
        $data['status'] = false;

        $validator = Validator::make($request->all(), [
            "country_id" => "required",
            "documents_address" => "required",

        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }
        else{
            if(DB::table('mbmcomm.cm_shipping_documents')->where([['country_id',$request->country_id],['updated_status',1],['documents_address',$request->documents_address],['id','<>',$id],['deleted_at',null]])->exists())
            {
                $data["message"] = "This record already used!";
                return $data;
            }
        }


        DB::beginTransaction();
        try {

            $shippingDocument = ShippingDocument::find($id);
            $shippingDocument->update(collect($request->all())->except(['id','index','flag'])->merge([
                'updated_by'=>auth()->user()->id
            ])->all());

            $data['status'] = true;
            $data['message'] = 'Data Update Successfully';

            $data["value"] = ShippingDocument::with('country')->findOrFail($id);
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
        $data["type"] = "error";
        try {
            $shippingDocument = ShippingDocument::findOrFail($id);
            $shippingDocument->delete();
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

            if(!(DB::table('mbmcomm.cm_shipping_documents')->where('documents_address', 'LIKE', '%'.$request->documents_address.'%')->exists()))
            {
                $data["addressChange"] = true;
            }

            $totalInvioce = DB::table('mbmcomm.export_master')
            ->where('cm_shipping_documents_id',$request->id)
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
        DB::beginTransaction();
        try {
            //create
            $shippingDocument = new ShippingDocument();
            $shippingDocument->country_id = $request->country_id;
            $shippingDocument->documents_address = $request->documents_address;
            $shippingDocument->updated_status = 1;
            $shippingDocument->created_by = auth()->user()->id;
            $shippingDocument->created_at = date('Y-m-d H:i:s');
            $shippingDocument->save();

            //update
            $shippingDocumentUpdated = ShippingDocument::find($request->id);
            $shippingDocumentUpdated->updated_status = 0;
            $shippingDocumentUpdated->updated_by = auth()->user()->id;
            $shippingDocumentUpdated->updated_at = date('Y-m-d H:i:s');
            $shippingDocumentUpdated->save();

            if($request->flag == 1)
            {
                DB::table('mbmcomm.export_master')
                ->where('cm_shipping_documents_id',$request->id)
                ->update(['cm_shipping_documents_id'=>$shippingDocument->id]);
            }
            $data["message"] = "Successfully Updated";
            $data["type"] = "success";
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            $data["message"] = $e->getMessage();
        }
        return response($data);
    }




}
