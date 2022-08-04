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

            DB::table('mbmcomm.export_master')
              ->where('id', $id)
              ->update([
                'cus_noting' => $request->cus_noting,
                'assessment_date' => $request->assessment_date,
                'examine_date' => $request->examine_date,
                'exp_release_date' => $request->exp_release_date,
                'ex_factory_date' => $request->ex_factory_date,
                'feeder_mode' => $request->feeder_mode,
                'shipping_bill_no' => $request->shipping_bill_no,
                'shipping_bill_date' => $request->shipping_bill_date,
                'shipping_discount' => $request->shipping_discount,
                'passbook_vol_no' => $request->passbook_vol_no,
                'passbook_page_no' => $request->passbook_page_no,
                'feeder_amount' => $request->feeder_amount,
                'lc_receive_date' => $request->lc_receive_date,
                'bl_no' => $request->bl_no,
                'bl_date' => $request->bl_date,
                'bl_release_date' => $request->bl_release_date,
                'bl_surrender_date' => $request->bl_surrender_date,
                'import_from_epz' => $request->import_from_epz,
                'updated_by' => auth()->user()->id
            ]);
            $updated_data = DB::table('mbmcomm.export_master')->where('id',$id)->first();
            if(
                empty($updated_data->cus_noting) && 
                empty($updated_data->assessment_date) && 
                empty($updated_data->examine_date) && 
                empty($updated_data->exp_release_date) && 
                empty($updated_data->ex_factory_date) && 
                empty($updated_data->feeder_mode) && 
                empty($updated_data->shipping_bill_no) && 
                empty($updated_data->shipping_bill_date) && 
                empty($updated_data->shipping_discount) && 
                empty($updated_data->passbook_vol_no) && 
                empty($updated_data->passbook_page_no) && 
                empty($updated_data->feeder_amount) && 
                empty($updated_data->lc_receive_date) && 
                empty($updated_data->bl_no) && 
                empty($updated_data->bl_date) && 
                empty($updated_data->bl_release_date) && 
                empty($updated_data->bl_surrender_date)
                ){
                    DB::table('mbmcomm.export_master')
                    ->where('id', $id)
                    ->update([
                        'doc_info_status' => 0 // incomplete
                    ]);
            }else if(
                !empty($updated_data->cus_noting) && 
                !empty($updated_data->assessment_date) && 
                !empty($updated_data->examine_date) && 
                !empty($updated_data->exp_release_date) && 
                !empty($updated_data->ex_factory_date) && 
                !empty($updated_data->feeder_mode) && 
                !empty($updated_data->shipping_bill_no) && 
                !empty($updated_data->shipping_bill_date) && 
                !empty($updated_data->shipping_discount) && 
                !empty($updated_data->passbook_vol_no) && 
                !empty($updated_data->passbook_page_no) && 
                !empty($updated_data->feeder_amount) && 
                !empty($updated_data->lc_receive_date) && 
                !empty($updated_data->bl_no) && 
                !empty($updated_data->bl_date) && 
                !empty($updated_data->bl_release_date) && 
                !empty($updated_data->bl_surrender_date) 
                ){
                    
                    DB::table('mbmcomm.export_master')
                    ->where('id', $id)
                    ->update([
                        'doc_info_status' => 2 // complete
                    ]);
            }else{
                DB::table('mbmcomm.export_master')
                    ->where('id', $id)
                    ->update([
                        'doc_info_status' => 1 //partial complete
                    ]);
            }
            $this->logFileWrite("Export Document Updated", $id);
            $data['value'] = $updated_data;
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
