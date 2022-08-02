<?php

namespace App\Http\Controllers\Commercial\Export\ExportDocument;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class ExportDocumentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data['export'] = DB::table('mbmcomm.export_master as e')
        ->join('cm_sales_contract as s','e.cm_sales_contract_id','=','s.id')
        ->join('cm_file as f','s.file_no_id','=','f.id')
        ->join('mr_buyer as byr','s.mr_buyer_b_id','=','byr.b_id')
        ->leftJoin('bank as b','s.lc_open_bank_id','=','b.id')
        ->select(
            'e.*',
            's.lc_contract_no as elc_no',
            's.contract_issue_date as elc_date',
            'f.file_no',
            'b.id as bank_id',
            'b.bank_name',
            'byr.b_id',
            'byr.b_name'
            )
        ->get();

        $data['banks'] = DB::table('bank')->select('id','bank_name')->get();
        return view('commercial.export.export_document.index', compact('data'));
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
                'sg_rcv_date_from_cnf' => $request->sg_rcv_date_from_cnf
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
