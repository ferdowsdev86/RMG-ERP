<?php

namespace App\Http\Controllers\Merch\BI;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        return view('merch.bi.dashboard');
    }
}
