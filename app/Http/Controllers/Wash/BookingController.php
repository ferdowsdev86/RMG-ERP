<?php

namespace App\Http\Controllers\Wash;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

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
}
