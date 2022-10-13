<?php

namespace App\Http\Controllers\Commercial\Setup;

use App\Models\Commercial\Setup\InsuranceCompanyName;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator;
use App\Services\Common\CommonService;

class InsuranceCompanyNameController extends Controller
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
        //$insurance_company_name = InsuranceCompanyName::orderBy('id', 'desc')->get();
        $insurance_company_name =[];
        return view('commercial.setup.insurance_company_name',compact('insurance_company_name'));
    }

    public function list(Request $request)
   {
	$query = InsuranceCompanyName::select('id','company_name','short_code','created_by','created_at','updated_at','status');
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
        $validator= Validator::make($request->all(),[
            'name' => 'required',
            'short_code' => 'required'
        ]);

        if($validator->fails()){
            foreach ($validator->errors()->all() as $message){
                $data['type'] = 'error';
                $data['message']= $message;
            }
            return response($data);
        }
        $data['type'] = 'error';

        try {
            $insurance_company_name = new InsuranceCompanyName();
            $insurance_company_name->company_name = $request->name;
            $insurance_company_name->short_code = $request->short_code;
            $insurance_company_name->created_by = auth()->user()->id;
            $insurance_company_name->save();
            $last_id  = $insurance_company_name->id;
            $this->logFileWrite("Insurance Company Name Saved", $last_id);
            $data['type'] = 'success';
            $data['message']= 'Successfully Created';
            $data['value'] = $insurance_company_name;
            return response($data);
        } catch (\Exception $e) {
            $errorCode = $e->errorInfo[1];
            if($errorCode == 1062){
                $data['message'] = $e->errorInfo[2];
              }else{
                $data['message'] = $e->getMessage();
              }
            return response($data);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Commercial\Setup\InsuranceCompanyName  $insuranceCompanyName
     * @return \Illuminate\Http\Response
     */
    public function show(InsuranceCompanyName $insuranceCompanyName)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Commercial\Setup\InsuranceCompanyName  $insuranceCompanyName
     * @return \Illuminate\Http\Response
     */
    public function edit(InsuranceCompanyName $insuranceCompanyName)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Commercial\Setup\InsuranceCompanyName  $insuranceCompanyName
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, InsuranceCompanyName $insuranceCompanyName)
    {
        $validator= Validator::make($request->all(),[
            'name' =>'required',
            'short_code' =>'required'
    	]);

        if($validator->fails()){
            foreach ($validator->errors()->all() as $message){
                $data['type'] = 'error';
                $data['message']= $message;
            }
            return response($data);

        }
        $data['type'] = 'error';
        try {
            
            $insurance_company_name = InsuranceCompanyName::find($request->id);
            $insurance_company_name->company_name = $request->name;
            $insurance_company_name->short_code = $request->short_code;
            $insurance_company_name->updated_by = auth()->user()->id;
            $insurance_company_name->save();
            $id = $request->id;
            $this->logFileWrite("Insurance Company Updated", $id);
            $data['type'] = 'success';
            $data['message']= 'Successfully Updated';
            $data['value'] = $insurance_company_name;
            return response($data);
        } catch (\Exception $e) {
            $errorCode = $e->errorInfo[1];
            if($errorCode == 1062){
                $data['message'] = $e->errorInfo[2];
              }else{
                $data['message'] = $e->getMessage();
              }
            
            return response($data);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Commercial\Setup\InsuranceCompanyName  $insuranceCompanyName
     * @return \Illuminate\Http\Response
     */
    public function destroy(InsuranceCompanyName $insuranceCompanyName)
    {
        $data['type'] = 'error';
        try {
            $insurance_company_name = InsuranceCompanyName::findOrFail($insuranceCompanyName->id);
            $insurance_company_name->delete();
            $data['type'] = 'success';
            $data['message']= 'Successfully Deleted';
            return response($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return response($data);
        }
    }
}
