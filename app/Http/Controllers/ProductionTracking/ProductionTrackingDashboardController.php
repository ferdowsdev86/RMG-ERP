<?php

namespace App\Http\Controllers\ProductionTracking;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductionTrackingDashboardController extends Controller
{
    public function dashboard()
    {
        return view('production_tracking.dashboard');
    }
}
