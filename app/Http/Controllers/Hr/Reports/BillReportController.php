<?php

namespace App\Http\Controllers\Hr\Reports;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BillReportController extends Controller
{
    public function index()
    {
        return view('hr.reports.bill.index');
    }

    public function report(Request $request)
    {
        return $request->all();
    }
}
