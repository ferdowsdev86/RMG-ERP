<?php

namespace App\Http\Controllers\Commercial\Export\ExportEntry;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class ExportEntryController extends Controller
{
    public function index()
    {
        $data['export'] = DB::table('mbmcomm.export_master as e')
        ->join('cm_sales_contract as s','e.cm_sales_contract_id','=','s.id')
        ->join('cm_file as f','s.file_no_id','=','f.id')
        ->join('mr_buyer as byr','s.mr_buyer_b_id','=','byr.b_id')
        ->leftJoin('bank as b','s.lc_open_bank_id','=','b.id')
        ->select('e.*','s.lc_contract_no as elc_no','s.contract_issue_date as elc_date','f.file_no','b.id as bank_id','b.bank_name'
        ,'byr.b_id','byr.b_name')
        ->get();
        return view('commercial.export.export_data.index', compact('data'));
    }
}
