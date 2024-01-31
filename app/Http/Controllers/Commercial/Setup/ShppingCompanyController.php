<?php

namespace App\Http\Controllers\Commercial\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Commercial\Setup\ShippingCompany;
use Validator,DB;
use App\Services\Common\CommonService;

class ShppingCompanyController extends Controller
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
   // $data['shippingCompany']  = ShippingCompany::orderBy('id', 'desc')->get();
    $data['shippingCompany']  = [];
    return view('commercial.setup.shipping_company',compact('data'));
    }

    public function list(Request $request)
    {
        $query = ShippingCompany::select('id','ship_company_name','short_name','license_no','created_by','created_at','updated_at','status','updated_by','address');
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
            "short_name" => "required",
            "address" => "required"
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }else{
            if(DB::table('mbmcomm.setup_shipping_company_name')->where('ship_company_name',$request->ship_company_name)->exists())
            {
                $data["message"] = "The Shipping company is already used!";
                return $data;
            }
        }
        DB::beginTransaction();
        try {
            $shppingCompany = ShippingCompany::create(collect($request->all())->merge([
                'status' =>1,
                'created_at' => date('Y-m-d H:i:s'),
                'created_by'=>auth()->user()->id
            ])->all());

            $data['status'] = true;
            $data['message'] = 'Data Saved Successfully';

            $data["value"] = $shppingCompany;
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
            "ship_company_name" => "required",
            "short_name" => "required",
            "address" => "required"
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }
        else{
            if(DB::table('mbmcomm.setup_shipping_company_name')->where([['ship_company_name',$request->ship_company_name],['id','<>',$request->id]])->exists())
            {
                $data["message"] = "The ship company is already used!";
                return $data;
            }
        }
        DB::beginTransaction();
        try {
            $shppingCompany = ShippingCompany::find($id);
            $shppingCompany->update(collect($request->all())->except(['id','index'])->merge([
                'updated_by'=>auth()->user()->id,
                'updated_at' => date('Y-m-d H:i:s'),
            ])->all());
            $data['status'] = true;
            $data['message'] = 'Data Update Successfully';

            $data["value"] = $shppingCompany;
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
