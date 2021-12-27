<?php

namespace App\Http\Controllers\Commercial\Setup;

use App\Models\Commercial\Setup\LcPaymentType;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LcPaymentTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('commercial.setup.lc_payment_type');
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
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Commercial\Setup\LcPaymentType  $lcPaymentType
     * @return \Illuminate\Http\Response
     */
    public function show(LcPaymentType $lcPaymentType)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Commercial\Setup\LcPaymentType  $lcPaymentType
     * @return \Illuminate\Http\Response
     */
    public function edit(LcPaymentType $lcPaymentType)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Commercial\Setup\LcPaymentType  $lcPaymentType
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, LcPaymentType $lcPaymentType)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Commercial\Setup\LcPaymentType  $lcPaymentType
     * @return \Illuminate\Http\Response
     */
    public function destroy(LcPaymentType $lcPaymentType)
    {
        //
    }
}
