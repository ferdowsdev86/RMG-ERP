<?php

namespace App\Http\Controllers\Commercial\Bank;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class BankAdviceController extends Controller
{
    public function index()
    {
        $data['current_date'] = date('Y-m-d');
        return view('commercial.bank.bank-advice', compact('data'));
    }

    public function store()
    {

    }

    public function search_bank_advice_no(string $search_text)
    {
        $files = DB::table('mbmcomm.export_master')
        ->select('id','bl_no')
        ->where('bl_no',"LIKE","%{$search_text}%")
        ->orderBy('id','asc')
        ->distinct()
        ->get();
        return response()->json($files);
    }

    public function bank_advice_invoice_list($bl_no)
    {
        $invoices = DB::table('mbmcomm.cm_export_payment_planning_child as pc')
        ->leftjoin('mbmcomm.cm_export_payment_planning_master as pm','pc.cm_export_payment_planning_master_id','=','pm.id')
        ->leftjoin('mbmcomm.export_master as em','pc.export_master_id','=','em.id')
        ->select()
        ->where('em.bl_no',$bl_no)
        ->orderBy('em.bl_date','asc')
        ->get();
    }
}
