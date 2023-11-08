<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function shadeShrinkage(){
        return view(
            "merch.salescontract.ssreport"
        );
    }
}
