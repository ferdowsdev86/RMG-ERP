<?php

namespace App\Http\Controllers\Commercial\Setup;

use App\Models\Commercial\Setup\BuyerAddress;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;

class BuyerAddressController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {   
        $country = DB::table('mr_country')
        ->select('cnt_id', 'cnt_name')
        ->get();
        $buyer = DB::table('mr_buyer')
        ->select('b_id', 'b_name')
        ->get();

        // dd($country);
        return view('commercial.setup.buyer_address',compact('country','buyer'));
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
        dd($request->all());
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
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Commercial\Setup\BuyerAddress  $buyerAddress
     * @return \Illuminate\Http\Response
     */
    public function destroy(BuyerAddress $buyerAddress)
    {
        //
    }
}
