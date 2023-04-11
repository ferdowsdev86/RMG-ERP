<?php

namespace App\Http\Controllers\Commercial\Import;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;

class FocEntryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $buyer = buyer_by_id();
        $unit = unit_by_id();
        $supplier = supplier_by_id();
        $import_foc = DB::table('mbmcomm.import_foc')->where('mr_foc_id','!=', null)->get();
        $data = DB::table('mr_foc as a')
            ->leftJoin('mr_style as b', 'a.style_id', 'b.stl_id')
            ->leftJoin('cm_sales_contract as c', 'a.cm_sales_contract_id', 'c.id')
            ->leftJoin('cm_file as d', 'c.file_no_id', 'd.id')
            ->leftJoin('mr_booking_masters as e', 'a.mr_booking_master_id', 'e.id')
            ->leftJoin('mr_order_entry as f', 'a.order_id', 'f.order_id')
            ->select('a.*', 'b.stl_no', 'c.lc_contract_no', 'd.file_no', 'e.mr_booking_id as booking_no', 'f.order_code')
            ->orderBy('id', 'desc')
            ->get();
        collect($data)->map(function ($q) use ($buyer, $unit, $supplier, $import_foc) {
            $q->buyer_name = $buyer[$q->buyer_id]->b_name ?? null;
            $q->unit_name = $unit[$q->unit_id]['hr_unit_short_name'] ?? null;
            $q->supplier_name = $supplier[$q->supplier_id]->sup_name ?? null;
            $q->status = $import_foc->contains('mr_foc_id', $q->id);
            return $q;
        });
        return view('commercial/import/foc_entry/index', compact('data'));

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
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
