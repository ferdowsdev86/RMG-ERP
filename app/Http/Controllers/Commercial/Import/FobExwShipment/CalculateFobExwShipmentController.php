<?php

namespace App\Http\Controllers\Commercial\Import\FobExwShipment;

use DB;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Commercial\ImportMaster;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;

class CalculateFobExwShipmentController extends Controller
{
    public function index()
    {
        $data = DB::table('mbmcomm.import_master as im')
            ->join('mbmcomm.btb_master as bm', 'im.btb_master_id', '=', 'bm.id')
            ->join('cm_file as cf', 'bm.file_id', '=', 'cf.id')
            ->join('hr_unit as hu', 'cf.hr_unit', '=', 'hu.hr_unit_id')
            ->join('bank as b', 'bm.bank_id', '=', 'b.id')
            ->where('im.freight', 'collect')
            ->select(
                'im.*',
                'bm.*',
                'cf.hr_unit',
                'hu.hr_unit_short_name as unit_short_name',
                'b.bank_name'
            )
            ->get();

        return view('commercial.import.fob_exw_shipment.index', compact('data'));
    }


    public function dataTable(Request $request)
    {
        $query = DB::table('mbmcomm.import_master as im')
            ->join('mbmcomm.btb_master as bm', 'im.btb_master_id', '=', 'bm.id')
            ->join('cm_file as cf', 'bm.file_id', '=', 'cf.id')
            ->join('hr_unit as hu', 'cf.hr_unit', '=', 'hu.hr_unit_id')
            ->join('bank as b', 'bm.bank_id', '=', 'b.id')
            ->where('im.freight', 'collect')
            ->select(
                'im.*',
                'bm.*',
                'cf.hr_unit',
                'hu.hr_unit_short_name as unit_short_name',
                'b.bank_name'
            )
            ->get();

        if ($request->per_page == 'All' && $query->count() > 0) {
            $per_page = $query->count();
        } else if ($request->per_page == 'All' && $query->count() == 0) {
            $per_page = 1;
        } else {
            $per_page = $request->per_page;
        }
        $query = $query->paginate($per_page);
        
        return new QueryBuilderBaseDataTableCollection($query);
    }
}