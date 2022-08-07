<?php

namespace App\Http\Controllers\Commercial\Export\VesselBooking;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;

class VesselBookingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data['unit'] = unit_by_id();
        $data['buyer'] = buyer_by_id();
        return view('commercial.export.vessel_booking.index', compact('data'));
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
    public function getPoData(Request $request){

        
        try {
            $from_date = $request->from_date;
            $to_date = $request->to_date;

            if($request->date_type=="week"){
                $from_date=date("Y-m-d", strtotime($request->week));
                $to_date=date( "Y-m-d", strtotime( $from_date."+ 6 day"));
            }

            $po = DB::table('mr_purchase_order AS a')
            ->leftJoin('mr_order_entry AS b', 'a.mr_order_entry_order_id', 'b.order_id')
            ->select([
                'a.*',
                'b.order_code',
            ])
            ->where('b.unit_id', $request->unit)
            ->where('b.mr_buyer_b_id', $request->buyer)
            ->whereBetween('a.po_ex_fty', [$from_date, $to_date])->get()->toArray();
            $data['value'] = $po;
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['value'] = [];
            $data['type'] = 'error';
            return $data;
        }
    }
}
