<?php

namespace App\Http\Controllers\Commercial\Export\ExportEntry;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ExportEntryController extends Controller
{
    public function index()
    {
        $data['export'] = DB::table('mbmcomm.export_master as e')
        ->join('cm_sales_contract as s','e.cm_sales_contract_id','=','s.id')
        ->join('cm_file as f','s.file_no_id','=','f.id')
        ->select('e.*','s.lc_contact_no as elc_no','f.file_no')
        ->get();
        return view('commercial.export.export_data.index', compact('data'));
    }
}
