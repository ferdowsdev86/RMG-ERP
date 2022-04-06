<?php

namespace App\Http\Controllers\Store;

use App\Models\Store\StoreReceive;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class StoreRecieveController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $unit = collect(unit_by_id())->values();
        $supplier = collect(store_supplier_by_id())->values();
        $recieve_data = StoreReceive::with(['unit', 'supplier'])->orderBy('id', 'desc')->get();
        return view('store.store_recieve.list',compact('recieve_data','unit','supplier'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return "hi";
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
     * @param  \App\Models\Store\StoreReceive  $StoreReceive
     * @return \Illuminate\Http\Response
     */
    public function show(StoreReceive $StoreReceive)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Store\StoreReceive  $StoreReceive
     * @return \Illuminate\Http\Response
     */
    public function edit(StoreReceive $StoreReceive)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Store\StoreReceive  $StoreReceive
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, StoreReceive $StoreReceive)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Store\StoreReceive  $StoreReceive
     * @return \Illuminate\Http\Response
     */
    public function destroy(StoreReceive $StoreReceive,$id)
    {   

        //stock will be also deleted
        $data['type'] = 'error';
        try {
            $store_receive = StoreReceive::findOrFail($id);
            $store_receive->delete();
            $data['type'] = 'success';
            $data['message']= 'Successfully Deleted';
            return response($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return response($data);
        }
    }
}
