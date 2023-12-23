<?php

namespace App\Http\Controllers\ProductionTracking\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class QrCodeGenerateController extends Controller
{
    public function index()
    {
        return view('production.setup.qr_code_generate');
    }
}
