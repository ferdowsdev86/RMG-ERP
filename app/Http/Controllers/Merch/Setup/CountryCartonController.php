<?php

namespace App\Http\Controllers\Merch\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CountryCartonController extends Controller
{
    public function index()
    {
        $cntCarton = [];
        return view('merch.setup.country_carton.index', compact('cntCarton'));
    }
}
