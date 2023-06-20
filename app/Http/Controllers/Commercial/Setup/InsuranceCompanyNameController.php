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

        return view('commercial.setup.insurance_company_name');
    }

    public function list(Request $request)
   {
	$query = InsuranceCompanyName::select('id','company_name','short_code','address','mc_code','status','email','rate','branch_name');
	return $this->commService->sortPaginate($query, $request);
    }


    public function store(Request $request)
    {
        $validator= Validator::make($request->all(),[
            'company_name' => 'required',
            'short_code' => 'required',
            'address' => 'required',
            'mc_code' => 'required',
            'email' => 'required',
            'rate' => 'required',
            'branch_name' => 'required',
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
            $result = InsuranceCompanyName::create(collect($request->all())->only(['company_name','short_code','address','mc_code','email','rate','branch_name'])->merge(['created_by'=>auth()->user()->id])->all());
            $last_id  = $result->id;
            $this->logFileWrite("Insurance Company Name Saved", $last_id);
            $data['type'] = 'success';
            $data['message']= 'Successfully Created';
            $data['value'] = $result;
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

    public function update(Request $request, InsuranceCompanyName $insuranceCompanyName)
    {
        $validator= Validator::make($request->all(),[
            'company_name' => 'required',
            'short_code' => 'required',
            'address' => 'required',
            'mc_code' => 'required',
            'email' => 'required',
            'rate' => 'required',
            'branch_name' => 'required'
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

            $insurance_company = InsuranceCompanyName::find($request->id);
            if($insurance_company)
            {
                $insurance_company->update(collect($request->all())->only(['company_name','short_code','address','mc_code','email','rate','branch_name'])->merge(['created_by'=>auth()->user()->id])->all());
            }
            $id = $request->id;
            $this->logFileWrite("Insurance Company Updated", $id);
            $data['type'] = 'success';
            $data['message']= 'Successfully Updated';
            $data['value'] = $insurance_company;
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

}
