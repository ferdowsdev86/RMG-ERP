<?php

namespace App\Http\Controllers\Production\Challan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;

class ChallanController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('production.challan.list');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        try{
            $year = substr( date("Y"), -2);
            $month = date("m");
            $day = date("d");
            $new_chalan_no = $year.$month.$day.'001';

            $previous_challan_no =DB::table('mbm_production.pr_challan_master')->latest('id')->first()->challan_no??null;
            if($previous_challan_no){
                $generate_chalan_no = substr($previous_challan_no, -9);
                if((substr($generate_chalan_no,0,2)==$year)&&(substr($generate_chalan_no,2,2)==$month)&&(substr($generate_chalan_no,4,2)==$day)){
                    $generate_chalan_no=substr($generate_chalan_no,6,3)+1;
                    $new_chalan_no = $year.$month.$day.sprintf("%03d", $generate_chalan_no);
                }
            }

            $data['unit'] = unit_by_id();
            $data['buyer'] = buyer_by_id();
            $data['ship_mode'] = DB::table('mbmcomm.setup_shipping_mode')->get();
            $data['uomList']= DB::table('uom')->get();
            $data['challan_no'] = $new_chalan_no;


            $data['value'] = $data;
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['value'] = [];
            $data['type'] = 'error';
            return $data;
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        DB::beginTransaction();
        try{
            $pr_challan_master_id = DB::table('mbm_production.pr_challan_master')->insertGetId([
                'unit_id' => $request->unit,
                'mr_buyer_b_id' => $request->buyer,
                'challan_no' => $request->challan_no,
                'challan_date' => $request->challan_date,
                'ship_mode_id' => $request->ship_mode,
                'challan_type' => $request->challan_type,
                'licence_no' => $request->licence_no,
                'lock_no' => $request->lock_no,
                'transport_name' => $request->transport_name,
                'driver_name' => $request->driver_name,
                'contact' => $request->contact,
                'destination' => $request->destination,
                'vehicle_no' => $request->vehicle_no,
                'created_by' => auth()->user()->id,
            ]);
            $pr_challan_child=[];
            foreach($request->order as $order){
                $pr_challan_child[]=[
                    'pr_challan_master_id' => $pr_challan_master_id,
                    'po_id' => $order['po_id'],
                    'shift_qty' => $order['shift_qty']??null,
                    'carton_qty' => $order['carton_qty']??null,
                    'uom_id' => $order['uom']??null,
                    'invoice' => $order['invoice']??null,
                    'remarks' => $order['remarks']??null,
                ];

            }
            if(count($pr_challan_child)!=0){
                DB::table('mbm_production.pr_challan_child')->insert($pr_challan_child);
            }

            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Challan Has Been Inserted Successfully';
            return $data;
        }catch(\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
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
    public function getPoOrder()
    {
         try{
            $data['value'] = DB::table('mr_purchase_order as a')
            ->join('mr_order_entry as b','a.mr_order_entry_order_id','b.order_id')
            ->leftJoin('mr_style as c','b.mr_style_stl_id','c.stl_id')
            ->leftJoin('mr_material_color as d','a.clr_id','d.clr_id')
            ->where('a.sent_commercial', 1)
            ->select('a.*','b.order_code', 'c.stl_no', 'c.stl_description','d.clr_name')
            ->get();
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['value'] = [];
            $data['type'] = 'error';
            return $data;
        }

    }

}
