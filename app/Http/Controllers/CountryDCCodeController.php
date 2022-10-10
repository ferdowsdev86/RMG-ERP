<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Merch\Country;
use App\Models\GlobalSetting\CountryDCCode;
use App\Services\Common\CommonService;

use Validator, DB;

class CountryDCCodeController extends Controller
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
     // $data['countryDCCode'] = CountryDCCode::with('country')->orderByDesc('id')->get();
      $data['countryDCCode']=[];
      return view('commercial.setup.country_dc_code', compact('data'));
    }

    public function list(Request $request)
    {
    $query = CountryDCCode::with('country');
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


            if($request->tags==null){
                $data["message"] = "DC Code required !!!!";
                return $data;
            }
            
                foreach($request->tags as $x => $val) 
                 {

                    if(DB::table('country_dc_code')->where('country_id',$request->country_id)->where('dc_code',$val['text'])->whereNull('deleted_at')->exists())
                    {
                        continue;
                    }
                    else{
                        $countryDCCode = new CountryDCCode();
                        $countryDCCode->country_id = $request->country_id;
                        $countryDCCode->dc_code = $val['text'];
                        $countryDCCode->created_by = auth()->user()->id;
                        $countryDCCode->save();
                        $getId[] = $countryDCCode->id;
                    }
                 }
       

            $data['status'] = true;
            $data['message'] = 'Data Saved Successfully';

          
            $data["value"] = CountryDCCode::with('country')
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
            "dc_code" => "required",
          
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }
        else{
            if(DB::table('country_dc_code')->where([['country_id',$request->country_id],['dc_code',$request->dc_code],['id','<>',$id]])->whereNull('deleted_at')->exists())
            {
                $data["message"] = "This record already used!";
                return $data;
            }
        }

      
        DB::beginTransaction();
        try {

            $countryDCCode = CountryDCCode::find($id);
            $countryDCCode->update(collect($request->all())->except(['id','index'])->merge([
                'updated_by'=>auth()->user()->id
            ])->all());

            $data['status'] = true;
            $data['message'] = 'Data Update Successfully';
            
            $data["value"] =CountryDCCode::with('country')->findOrFail($id);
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
            $countryDCCode = CountryDCCode::findOrFail($id);
            $countryDCCode->delete();
            $data["type"] = "success";
            $data["message"] = "Successfully Deleted";
            return response($data);
        } catch (\Exception $e) {
            $data["message"] = $e->getMessage();
            return response($data);
        }
    }
}
