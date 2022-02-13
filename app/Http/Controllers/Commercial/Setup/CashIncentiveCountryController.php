<?php

namespace App\Http\Controllers\Commercial\Setup;

use App\Models\Commercial\Setup\CashIncentiveCountry;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator,DB;

class CashIncentiveCountryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {   
        $country = collect(country_by_id())->values();
        $cashIncentiveCountry = CashIncentiveCountry::with(['country'])->orderBy('id', 'desc')->get();
        return view('commercial.setup.cash_incentive_country',compact('country','cashIncentiveCountry'));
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
        // dd($request->all());
        $validator= Validator::make($request->all(),[
            'country' => 'required',
            'percentage' => 'required|numeric'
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
            $cash_incentive_country = new CashIncentiveCountry();
            $cash_incentive_country->country_id = $request->country;
            $cash_incentive_country->insentive_percentage = $request->percentage;
            $cash_incentive_country->created_by = auth()->user()->id;
            $cash_incentive_country->save();
            $last_id  = $cash_incentive_country->id;
            $this->logFileWrite("Cash Incentive Country Saved", $last_id);
            $data['type'] = 'success';
            $data['message']= 'Successfully Created';
            $cashIncentiveCountry = CashIncentiveCountry::with(['country'])->orderBy('id', 'desc')->first();
            $data['value'] = $cashIncentiveCountry;

            return response($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return response($data);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Commercial\Setup\CashIncentiveCountry  $cashIncentiveCountry
     * @return \Illuminate\Http\Response
     */
    public function show(CashIncentiveCountry $cashIncentiveCountry)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Commercial\Setup\CashIncentiveCountry  $cashIncentiveCountry
     * @return \Illuminate\Http\Response
     */
    public function edit(CashIncentiveCountry $cashIncentiveCountry)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Commercial\Setup\CashIncentiveCountry  $cashIncentiveCountry
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, CashIncentiveCountry $cashIncentiveCountry)
    {
        // dd($request->all());
        $validator= Validator::make($request->all(),[
            'country' => 'required',
            'percentage' => 'required|numeric'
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
            $cash_incentive_country = CashIncentiveCountry::find($request->id);
            $cash_incentive_country->country_id = $request->country;
            $cash_incentive_country->insentive_percentage = $request->percentage;
            $cash_incentive_country->updated_by = auth()->user()->id;
            $cash_incentive_country->save();
            $id = $request->id;
            $this->logFileWrite("Cash Incentive Country Updated", $id);
            $data['type'] = 'success';
            $data['message']= 'Successfully Updated';
            $cashIncentiveCountry = CashIncentiveCountry::with(['country'])->where('id',$request->id)->get();
            $data['value'] = $cashIncentiveCountry;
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
     * @param  \App\Models\Commercial\Setup\CashIncentiveCountry  $cashIncentiveCountry
     * @return \Illuminate\Http\Response
     */
    public function destroy(CashIncentiveCountry $cashIncentiveCountry)
    {
        $data['type'] = 'error';
        try {
            $cash_incentive_country = CashIncentiveCountry::findOrFail($cashIncentiveCountry->id);
            $cash_incentive_country->delete();
            $data['type'] = 'success';
            $data['message']= 'Successfully Deleted';
            return response($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return response($data);
        }
    }
}
