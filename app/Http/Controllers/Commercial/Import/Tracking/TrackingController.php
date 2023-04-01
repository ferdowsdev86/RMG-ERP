<?php

namespace App\Http\Controllers\Commercial\Import\Tracking;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use DB;

class TrackingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // $team = login_user_team();
        $supplier = supplier_by_id();
        $buyer = buyer_by_id();
        $item = item_by_id();
        $bookingDetails = DB::table("mr_booking as b")
            ->select(
                "b.mr_booking_id",
                "b.mr_cat_item_id",
                "b.order_id",
                "o.order_code",
                "o.order_qty",
                "s.stl_no"
            )
            ->leftJoin("mr_order_entry as o", "o.order_id", "b.order_id")
            ->leftJoin("mr_style as s", "s.stl_id", "o.mr_style_stl_id")
            ->where('b.tracking_status', 1)
            ->get()
            ->groupBy('mr_booking_id', true);
        $data = DB::table('mr_booking_masters')
            ->select('mr_booking_id', 'delivery_date as order_delivery_date', 'total_booking_qty as booking_qty', 'ref_date', 'category', 'booking_ref_id', 'mr_buyer_b_id', 'booking_supplier_id', 'created_at', 'status', 'sent_status')
            ->whereIn('mr_buyer_b_id', auth()->user()->buyer_permissions());
        $data = $data->orderBy("id", "DESC")->get();
        $data = collect($data)
            ->map(function ($q) use ($bookingDetails, $item, $buyer, $supplier) {
                if ($bookingDetails[$q->mr_booking_id] ?? null) {
                    $q->buyer_name = $buyer[$q->mr_buyer_b_id]->b_shortname ?? null;
                    $q->supplier_name = $supplier[$q->booking_supplier_id]->sup_name ?? null;
                    $q->created_at = date('Y-m-d', strtotime($q->created_at)) ?? null;
                    $getItems = $bookingDetails[$q->mr_booking_id] ?? "";
                    $garment_qty = collect($getItems)
                        ->unique("order_id")
                        ->sum("order_qty");
                    $stl_no = collect($getItems)->pluck("stl_no");

                    $q->garment_qty = $garment_qty;
                    $style = $stl_no->first();
                    $q->style_no = $style;

                    $addition = "";
                    if (count($getItems) > 4) {
                        $addition = "...";
                    }
                    $getItems = collect($getItems)->take(4);
                    $orderCode = [];
                    $items = "";
                    if ($getItems != "") {
                        foreach ($getItems as $key => $value) {
                            $getItem =
                                $item[$value->mr_cat_item_id]->item_name ?? "";
                            $orderCode[] = $value->order_code;
                            $items =
                                $items == ""
                                ? Str::of($getItem)->limit(30)
                                : $items .
                                "<br>" .
                                Str::of($getItem)->limit(30);
                        }
                        $q->item_name = $items . $addition;
                        $q->order_no = "";
                        if (count($orderCode) > 0) {
                            $orderCode = array_unique($orderCode);
                            $q->order_no =
                                implode("<br>", $orderCode) . $addition;
                        }
                        return $q;
                    }
                }
            })
            ->filter()->values();
        return view('commercial/import/tracking/tracking_list', compact('data'));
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
