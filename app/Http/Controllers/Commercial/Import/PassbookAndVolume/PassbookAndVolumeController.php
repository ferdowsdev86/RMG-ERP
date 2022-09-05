<?php

namespace App\Http\Controllers\Commercial\Import\PassbookAndVolume;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;

class PassbookAndVolumeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data  = DB::table('mbmcomm.import_master AS a')
            ->select('a.*'
            // , DB::raw('(IFNULL(a.fab_value,0) + IFNULL(a.acc_value,0)) AS value' )
            , 'b.lc_number', 'e.shipping_mode_name', 'g.file_no AS file', 's.sup_name')
            ->join('mbmcomm.btb_master AS b','a.btb_master_id','b.id')
            ->join('mr_supplier as s','b.mr_supplier_id','=','s.sup_id')
            ->join('mbmcomm.setup_shipping_mode AS e','a.ship_mode_id','e.id')
            ->join('cm_file as g', 'b.file_id', 'g.id')
            ->orderByDesc('a.id')
            ->get();
        return view('commercial/import/passbook_and_volume/list', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        try {
            $data=[];
            $data['value'] = DB::table('mbmcomm.import_master AS a')
            ->select('a.*', DB::raw('(IFNULL(a.fab_value,0) + IFNULL(a.acc_value,0)) AS value' ), 'b.lc_number', 'g.file_no AS file', 's.sup_name')
            ->join('mbmcomm.btb_master AS b','a.btb_master_id','b.id')
            ->join('mr_supplier as s','b.mr_supplier_id','=','s.sup_id')
            ->join('cm_file as g', 'b.file_id', 'g.id')
            ->where('a.id', $id)
            ->first();
            $data['type'] = 'success';

            return $data;
        } catch (\Exception $e) {
            $data['message'][]= $e->getMessage();
            $data['type'] = 'error';
            return $data;
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        DB::beginTransaction();
        try{
            DB::table('mbmcomm.import_master')->where('id', $id)->update([

                'passbook_page_no' => $request->passbook_page_no,
                'passbook_volume_no' => $request->passbook_volume_no,
            ]);


            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Sucessfully Passbook & Volume Saved';
            return $data;
        }catch(\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
