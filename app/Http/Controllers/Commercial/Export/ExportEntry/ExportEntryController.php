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

        $data['banks'] = DB::table('bank')->select('id','bank_name')->get();
        $data['units'] = DB::table("hr_unit")->get();
        return view('commercial.export.export_data.index', compact('data'));
    }

    public function file_list(string $search_text)
    {
        $files = DB::table('cm_sales_contract as sc')
        ->join('cm_file as f','sc.file_no_id','=','f.id')
        ->where('f.file_no',"LIKE","%{$search_text}%")
        ->where('f.status',1)
        ->select('f.id','f.file_no')
        ->orderBy('f.file_no')
        ->distinct()
        ->get();
        return response()->json($files);
    }

    public function file_information(int $file_id)
    {
        // $file_data = DB::table('cm_sales_contract as sc')
        // ->selectRaw('sc.id,sc.')
        // ->join('mr_buyer','sc.mr_buyer_b_id','=','b.b_id')
        // ->join()
    }

    public function hs_code_list(string $search_text)
    {
        $files = DB::table('garment_hs_code')
        ->where('hs_code',"LIKE","%{$search_text}%")
        ->where('status',1)
        ->select('id','hs_code')
        ->orderBy('id')
        ->get();
        return response()->json($files);
    }
}
