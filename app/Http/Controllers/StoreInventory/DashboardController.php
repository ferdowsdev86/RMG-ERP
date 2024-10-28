<?php

namespace App\Http\Controllers\StoreInventory;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index(){
        $data = ['units' => collect(unit_by_id())->whereIn('hr_unit_id',[1,2,3,16])->all()];
    	// return view('store_inventory.dashboard',compact('data'));
        return view('store_inventory.index',compact('data'));
    }
}
