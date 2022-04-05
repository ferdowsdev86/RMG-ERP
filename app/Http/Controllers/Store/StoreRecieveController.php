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
        return "List";
        // $items = collect(store__item_by_id())->pluck('item_name', 'id');
        $items = collect(store_item_by_id())->values();
        // dd($items);
        return view('store.store_recieve.create',compact('items'));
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
    public function destroy(StoreRecieve $storeRecieve)
    {
        //
    }
}
