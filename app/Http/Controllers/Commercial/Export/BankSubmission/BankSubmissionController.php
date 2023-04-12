<?php

namespace App\Http\Controllers\Commercial\Export\BankSubmission;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB,Validator;

class BankSubmissionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data['export'] = DB::table('mbmcomm.export_master as e')
        ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id', '=', 's.id')
        ->leftJoin('mbmcomm.elc as elc', 'e.elc_id', '=', 'elc.id')
        ->leftJoin('cm_file as f', 'e.file_id', '=', 'f.id')
        ->leftJoin('mr_buyer as byr', 's.mr_buyer_b_id', '=', 'byr.b_id')
        ->leftJoin('bank as b', 's.lc_open_bank_id', '=', 'b.id')
        ->leftJoin('bank as bb', 's.btb_bank_id', '=', 'bb.id')
        ->leftJoin('mr_buyer as buyer', 'elc.buyer_id', '=', 'buyer.b_id')
        ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
        ->leftJoin('bank as buyerb', 'elc.buyer_bank_id', '=', 'buyerb.id')
        ->leftJoin('mr_country as c', 'e.country_id', '=', 'c.cnt_id')
        ->select('e.*', 'f.file_no', 'f.id as file_id', DB::raw("COALESCE(b.id,leanb.id) as bank_id"),
        DB::raw("COALESCE(b.bank_name,leanb.bank_name) as bank_name"),
        DB::raw("COALESCE(bb.bank_name,buyerb.bank_name) as buyer_bank_name"),
        DB::raw("COALESCE(byr.b_id,buyer.b_id) as b_id"),
        DB::raw("COALESCE(byr.b_name,buyer.b_name) as b_name"),'c.cnt_name')
        ->orderByDesc('e.id')
        ->get();
       return view('commercial.export.export_bank_submission.export_bank_submission', compact('data'));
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
       //
       $data['status'] = false;
       DB::beginTransaction();
       try {
           $bankSubmission = DB::table('mbmcomm.export_master')->where('id',$id)->update(collect($request->all())->except(['id','index'])->merge([
               'updated_at'=>date('Y-m-d H:i:s'),
               'updated_by'=>auth()->user()->id,

           ])->all());
           $data['status'] = true;
           $data['message'] = 'Data Update Successfully';


           $returnData = DB::table('mbmcomm.export_master as e')
           ->join('cm_sales_contract as s','e.cm_sales_contract_id','=','s.id')
           ->join('cm_file as f','s.file_no_id','=','f.id')
           ->join('mr_buyer as byr','s.mr_buyer_b_id','=','byr.b_id')
           ->leftJoin('bank as b','s.lc_open_bank_id','=','b.id')
           ->select('e.*','s.lc_contract_no as elc_no','s.contract_issue_date as elc_date','f.file_no','b.id as bank_id','b.bank_name'
           ,'byr.b_id','byr.b_name')
           ->where('e.id',$id)
           ->orderByDesc('e.id')->first();
           $data["value"] = $returnData;
           DB::commit();
       } catch (\Throwable $th) {
           DB::rollback();
           $data['message'] = $th->getMessage();
       }
       return response()->json($data);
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
