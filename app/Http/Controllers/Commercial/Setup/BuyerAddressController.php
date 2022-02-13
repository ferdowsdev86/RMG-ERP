<?php

namespace App\Http\Controllers\Commercial\Setup;

use App\Models\Commercial\Setup\BuyerAddress;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator,DB;

class BuyerAddressController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {   
        
        
        $country = collect(country_by_id())->values();
        $buyer = collect(buyer_by_id())->values();
        $buyerAddress = BuyerAddress::with(['buyer', 'country'])->orderBy('id', 'desc')->get();
        // dd($buyerAddress);
        return view('commercial.setup.buyer_address',compact('country','buyerAddress','buyer'));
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
            'buyer' => 'required',
            'country' => 'required',
            'address' => 'required'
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
            $buyer_address = new BuyerAddress();
            $buyer_address->mr_buyer_id = $request->buyer;
            $buyer_address->mr_country_id = $request->country;
            $buyer_address->address = $request->address;
            $buyer_address->created_by = auth()->user()->id;
            $buyer_address->save();
            $last_id  = $buyer_address->id;
            $this->logFileWrite("Buyer Address Saved", $last_id);
            $data['type'] = 'success';
            $data['message']= 'Successfully Created';
            $buyerAddress = BuyerAddress::with(['buyer', 'country'])->orderBy('id', 'desc')->first();
            $data['value'] = $buyerAddress;
            return response($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return response($data);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Commercial\Setup\BuyerAddress  $buyerAddress
     * @return \Illuminate\Http\Response
     */
    public function show(BuyerAddress $buyerAddress)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Commercial\Setup\BuyerAddress  $buyerAddress
     * @return \Illuminate\Http\Response
     */
    public function edit(BuyerAddress $buyerAddress)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Commercial\Setup\BuyerAddress  $buyerAddress
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, BuyerAddress $buyerAddress)
    {
        // dd($request->all());
        $validator= Validator::make($request->all(),[
            'buyer' => 'required',
            'country' => 'required',
            'address' => 'required'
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
            
            $buyer_address = BuyerAddress::find($request->id);
            $buyer_address->mr_buyer_id = $request->buyer;
            $buyer_address->mr_country_id = $request->country;
            $buyer_address->address = $request->address;
            $buyer_address->updated_by = auth()->user()->id;
            $buyer_address->save();
            $id = $request->id;
            $this->logFileWrite("Buyer Address Updated", $id);
            $data['type'] = 'success';
            $data['message']= 'Successfully Updated';
            $buyerAddress = BuyerAddress::with(['buyer', 'country'])->where('id',$request->id)->get();
            $data['value'] = $buyerAddress;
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
     * @param  \App\Models\Commercial\Setup\BuyerAddress  $buyerAddress
     * @return \Illuminate\Http\Response
     */
    public function destroy(BuyerAddress $buyerAddress)
    {
        $data['type'] = 'error';
        try {
            $buyer_address = BuyerAddress::findOrFail($buyerAddress->id);
            $buyer_address->delete();
            $data['type'] = 'success';
            $data['message']= 'Successfully Deleted';
            return response($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return response($data);
        }
    }
}
