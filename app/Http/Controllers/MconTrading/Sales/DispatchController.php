<?php

namespace App\Http\Controllers\MconTrading\Sales;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DispatchController extends Controller
{
    public function barcodeDispatch(Request $request)
    {
        dd($request->all());
    }
}
