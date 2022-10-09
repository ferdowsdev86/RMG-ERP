<?php

namespace App\Http\Controllers\StoreInventory;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index(){
    	return view('store_inventory.dashboard');
    }
}
