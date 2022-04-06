<?php

namespace App\Http\Controllers\Store;

use App\Models\Store\StoreRecieve;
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
        $recieve_data = StoreRecieve::with(['unit', 'supplier'])->orderBy('id', 'desc')->get();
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
     * @param  \App\Models\Store\StoreRecieve  $storeRecieve
     * @return \Illuminate\Http\Response
     */
    public function show(StoreRecieve $storeRecieve)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Store\StoreRecieve  $storeRecieve
     * @return \Illuminate\Http\Response
     */
    public function edit(StoreRecieve $storeRecieve)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Store\StoreRecieve  $storeRecieve
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, StoreRecieve $storeRecieve)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Store\StoreRecieve  $storeRecieve
     * @return \Illuminate\Http\Response
     */
    public function destroy(StoreRecieve $storeRecieve,$id)
    {   
        $data['type'] = 'error';
        try {
            $store_receive = StoreRecieve::findOrFail($id);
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
