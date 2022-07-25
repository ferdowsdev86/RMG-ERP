<?php

namespace App\Http\Controllers\Commercial\Import\BankAcceptanceEntry;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BankAcceptanceEntryController extends Controller
{
    public function index(){
        try {
            $data=[];

            return view('commercial/import/bank-acceptance-entry/index', compact('data'));
        } catch (\Exception $e) {
            $msg= $e->getMessage();
            return redirect()->back()->with('error', $msg);
        }
    }
}
