<?php

namespace App\Http\Controllers\Commercial\Import\DocReceiveFromBank;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;

class DocRecvFromBankController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data  = DB::table('mbmcomm.import_master AS a')
            ->select('a.*', DB::raw('(IFNULL(a.fab_value,0) + IFNULL(a.acc_value,0)) AS value' ), 'b.lc_number', 'c.cnt_name', 'd.port_name', 'e.shipping_mode_name','f.short_name AS shipping_company_name','g.file_no AS file', 's.sup_name','s.sup_code')
            ->join('mbmcomm.btb_master AS b','a.btb_master_id','b.id')
            ->join('mr_supplier as s','b.mr_supplier_id','=','s.sup_id')
            ->join('mr_country AS c','a.country_id','c.cnt_id')
            ->join('cm_port AS d','a.port_id','d.id')
            ->join('mbmcomm.setup_shipping_mode AS e','a.ship_mode_id','e.id')
            ->join('mbmcomm.setup_shipping_company_name AS f','a.ship_company_id','f.id')
            ->join('cm_file as g', 'b.file_id', 'g.id')
            ->orderByDesc('a.id')
            ->get();
        return view('commercial.import.doc_receive_from_bank.index', compact('data'));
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
        // dd($request->all());
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $data['type'] = 'error';
        try {
            $data['value'] = DB::table('mbmcomm.import_master')
            ->select('sg_rcv_date', 'original_doc_rcv_date','bl_sent_to_cnf_date','sg_rcv_date_from_cnf','sg_submit_to_bank_date')
            ->where('id',$id)->first();
            $data['type'] = 'success';
            return response($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return response($data);
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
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
        
        $data['type'] = 'error';
        try {


            DB::table('mbmcomm.import_master')
              ->where('id', $id)
              ->update([
                'sg_rcv_date' => $request->sg_rcv_date,
                'original_doc_rcv_date' => $request->original_doc_rcv_date,
                'bl_sent_to_cnf_date' => $request->bl_sent_to_cnf_date,
                'sg_submit_to_bank_date' => $request->sg_submit_to_bank_date,
                'sg_rcv_date_from_cnf' => $request->sg_rcv_date_from_cnf,
                'updated_by' => auth()->user()->id
            ]);
            $data['value'] = DB::table('mbmcomm.import_master')->where('id',$id)->first();
            $this->logFileWrite("Doc Rcv Date Updated", $id);
            $data['type'] = 'success';
            $data['message']= 'Successfully Updated';
            return response($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return response($data);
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
