<?php

namespace App\Http\Controllers\Commercial\Export\Shipping;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
class ShippingController extends Controller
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
        ->select('e.*','s.lc_contract_no as elc_no','s.contract_issue_date as elc_date','f.file_no','b.id as bank_id','b.bank_name'
        ,'byr.b_id','byr.b_name')
        ->get();
        return view('commercial.export.shipping.index', compact('data'));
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
            $data['value'] = DB::table('mbmcomm.export_master')
            ->where('id', $id)
            ->first();
            $data['vesselList']= DB::table('mbmcomm.setup_vessel_name')->get();
            $data['shipping_company']=DB::table('mbmcomm.setup_shipping_company_name')->get();
            $data['type'] = 'success';
            $data['hub']= DB::table('mbmcomm.setup_export_hub_name')->get();
            $data['container'] = DB::table('mbmcomm.export_child_container')->where('export_master_id', $id)->select('container_no as container_number', 'size as container_size', 'container_sl', 'qty as container_qty')->get();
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
            DB::table('mbmcomm.export_master')->where('id', $id)->update([

                'shipping_company_id' => $request->shipping_co,
                'voyage' => $request->voyage,
                'staffing_date' => $request->staffing_dt,
                'vessel_berth' => $request->vsl_berth,
                'mother_vessel_id' => $request->mother_vessel,
                'feeder_vessel_id' => $request->feeder_vessel,
                'vessel_sail' => $request->vessel_sail,
                'forwarder_name' => $request->forwarder_name,
                'hub_id' => $request->hub,
                'etd_hub_date' => $request->etd_hub,
                'eta_destination_date' => $request->eta_dest,
                'fcr_no' => $request->fcr_no,
                'fcr_date' => $request->fcr_date,
            ]);

            DB::table('mbmcomm.export_child_container')->where('export_master_id', $id)->delete();
            $export_child_container=[];
            foreach($request->container as $container){
                $export_child_container[]=[
                    'export_master_id' => $id,
                    'container_no' => $container['container_number']??null,
                    'size' => $container['container_size']??null,
                    'container_sl' => $container['container_sl']??null,
                    'qty' => $container['container_qty']??null,

                ];
            }
            DB::table('mbmcomm.export_child_container')->insert($export_child_container);

            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Sucessfully Shipping info Saved';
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
