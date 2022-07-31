<?php

namespace App\Http\Controllers\Commercial\Export\CustomInfo;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CustomInfoController extends Controller
{
    public function index()
    {
        // $cashIncentiveCountry = UdMaster::with(['country'])->orderBy('id', 'desc')->get();
        // $data['ud_master'] = UdMaster::with(['file', 'btb'])->orderBy('id', 'desc')->get();
        // $data['file_no'] = CmFile::get();
        // $data['btb_master'] = BTBMaster::get();
        return view('commercial.import.ud.list', compact('data'));
    }
}
