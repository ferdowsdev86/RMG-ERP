<?php

namespace App\Http\Controllers\MconTrading\Import;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MconTrading\Warehouse;
use App\Models\MconTrading\Customer;
use App\Models\Commercial\BTBMaster;
use App\Models\Commercial\ImportMaster;
use App\Models\Commercial\ChemicalDutyInfo;

class InvoiceController extends Controller
{
    public function index(){
        $data['duties'] = ChemicalDutyInfo::get();
        $qry = ImportMaster::with(['btb_master', 'uom', 'btb_master.mcon_supplier'])->whereHas('btb_master', function($q){
            $q->where('btb_type', 7);
        })->get();
        // return $qry;
        $data['qry'] = $qry;
        return view('mcontrading.import.invoice-list', compact('data'));
    }

    public function gateInEntry(){
        return view('mcontrading.import.gate-in-entry');
    }

    public function getChallanInfo(Request $e){
        //
    }

    public function show($id){
        $qry = ImportMaster::with(['btb_master', 'uom', 'btb_master.mcon_supplier', 'bill_entry.custom_duty.mcon_item', 'bill_entry.custom_duty.chemical_duty.chemical_duty_info'])->find($id);
        return $qry;
    }

    public function edit(Request $e){
        //
    }

    public function update(Request $e){
        //
    }

    public function destroy(Request $e){
        //
    }
}
