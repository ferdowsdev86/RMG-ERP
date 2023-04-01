<?php

namespace App\Http\Controllers\IndustrialEngineering;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index(){
    	return view('industrial_engineering.dashboard');
    }
}
