<?php

namespace App\Http\Controllers\Wash;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB, Auth;
class BookingController extends Controller{
    public function index(){
    	return view('wash.booking.index');
    }

    public function create(){
        $unit = unit_by_id();
        unset($unit[4], $unit[5]);
        $data['units'] = $unit->values();
        $data['buyers'] = collect(buyer_by_id())->values();
        $suppliers = supplier_by_id();
        $data['suppliers'] = collect($suppliers)->where('status', 1)->values();
        return view ('wash.booking.create', compact('data'));
    }

    public function getOrderBookingItems(Request $req){
        // dd($req->unit_id, $req->buyer_id);
        $qry = DB::table('mr_order_operation_n_cost as moc')
        ->join('mr_order_entry as moe', 'moe.order_id', 'moc.mr_order_entry_order_id')
        ->join('mr_style as stl', 'stl.stl_id', 'moc.mr_style_stl_id')
        ->join('mr_operation as opr', 'opr.opr_id', 'moc.mr_operation_opr_id')
        ->join('mr_season as szn', 'szn.se_id', 'moe.mr_season_se_id')
        ->select(
            'moc.id',
            'moc.unit_price',
            'moe.order_code',
            'moe.order_delivery_date as dlv_date',
            'moe.order_type',
            'moe.order_qty',
            'moe.order_id',
            'stl.stl_no as style',
            'szn.se_name as season',
            'opr.opr_name'
        )
        ->where('moc.mr_operation_opr_id', 16)
        ->when($req->unit_id, function($q) use($req){
            $q->where('moe.unit_id', $req->unit_id);
        })
        ->when($req->buyer_id, function($q) use($req){
            $q->where('moe.mr_buyer_b_id', $req->buyer_id);
        })
        ->get();
        return $qry;
    }
}
