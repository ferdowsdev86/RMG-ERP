<?php

namespace App\Http\Controllers\Commercial\Setup;

use App\Models\Commercial\Setup\PassbookVolume;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PassbookVolumeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('commercial.setup.passbook_volume');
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
     * @param  \App\Models\Commercial\Setup\PassbookVolume  $passbookVolume
     * @return \Illuminate\Http\Response
     */
    public function show(PassbookVolume $passbookVolume)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Commercial\Setup\PassbookVolume  $passbookVolume
     * @return \Illuminate\Http\Response
     */
    public function edit(PassbookVolume $passbookVolume)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Commercial\Setup\PassbookVolume  $passbookVolume
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, PassbookVolume $passbookVolume)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Commercial\Setup\PassbookVolume  $passbookVolume
     * @return \Illuminate\Http\Response
     */
    public function destroy(PassbookVolume $passbookVolume)
    {
        //
    }
}
