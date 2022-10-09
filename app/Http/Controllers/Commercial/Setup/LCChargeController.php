<?php

namespace App\Http\Controllers\Commercial\Setup;

use App\Http\Controllers\Controller;
use App\Models\Commercial\LCCharge;
use Illuminate\Http\Request;
use App\Services\Common\CommonService;
use Validator,DB;

class LCChargeController extends Controller
{
    protected $commService;

    public function __construct(CommonService $commService)
    {
        $this->commService = $commService;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
       //$data['lc_charge']  = LCCharge::orderBy('id', 'desc')->get();
       $data['lc_charge']=[];
       return view('commercial.setup.lc_charge',compact('data'));
    }
    public function list(Request $request)
    {
     $query = LCCharge::select('id','lc_open_charge','stamp_charge','credit_report_charge','vat_on_credit_report_charge','lc_clause_charge','dc_amendment_charge','minimum_charge','created_by','updated_by','created_at','updated_at');
	
   
     return $this->commService->sortPaginate($query, $request);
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
        $input = $request->all();
        $data['status'] = false;
        DB::beginTransaction();
        try {
            $code = LCCharge::find($id);
            $code->update(collect($request->all())->except(['id','index'])->merge([
                'updated_by'=>auth()->user()->id
            ])->all());
            
            $data['status'] = true;
            $data['message'] = 'Data Update Successfully';
            $data["value"] = $code;
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

  
}
