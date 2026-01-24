<?php

namespace App\Http\Controllers\Commercial\Import;

use App\Http\Controllers\Controller;
use App\Models\Commercial\Port;
use Illuminate\Http\Request;
use App\Models\Merch\Country;
use App\Models\Commercial\Setup\ShippingCompany;
use DB;

class FocEntryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $buyer = buyer_by_id();
        $unit = unit_by_id();
        $supplier = supplier_by_id();
        $import_foc = DB::table('mbmcomm.import_foc')->where('mr_foc_id', '!=', null)->get();
        $data = DB::table('mr_foc as a')
            ->leftJoin('mr_style as b', 'a.style_id', 'b.stl_id')
            ->leftJoin('cm_sales_contract as c', 'a.cm_sales_contract_id', 'c.id')
            ->leftJoin('cm_file as d', 'c.file_no_id', 'd.id')
            ->leftJoin('mr_booking_masters as e', 'a.mr_booking_master_id', 'e.id')
            ->leftJoin('mr_order_entry as f', 'a.order_id', 'f.order_id')
            ->select('a.*', 'b.stl_no', 'c.lc_contract_no', 'd.file_no', 'e.mr_booking_id as booking_no', 'f.order_code')
            ->orderBy('id', 'desc')
            ->get();
        collect($data)->map(function ($q) use ($buyer, $unit, $supplier, $import_foc) {
            $q->buyer_name = $buyer[$q->buyer_id]->b_name ?? null;
            $q->unit_name = $unit[$q->unit_id]['hr_unit_short_name'] ?? null;
            $q->supplier_name = $supplier[$q->supplier_id]->sup_name ?? null;
            $q->status = $import_foc->contains('mr_foc_id', $q->id);
            return $q;
        });
        return view('commercial/import/foc_entry/index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        try {
            $foc_data = (object)json_decode($request->foc_data, true);
            $data['foc_items'] = DB::table('mr_foc')
                ->select('id', 'foc_no')
                ->where('id', "LIKE", $foc_data->id)
                ->orderBy('id', 'asc')
                ->get();
            $data['files'] = DB::table('cm_file')
                ->select('id', 'file_no',)
                ->where('status', 1)
                ->whereNull('close_date')
                ->orderBy('file_no', 'asc')
                ->get();
            $data['shipping_modes'] = DB::table("mbmcomm.setup_shipping_mode")->select('id', 'shipping_mode_name')->get();
            $data['items'] = [1 => ['id' => '1', 'item_name' => 'Fabric'], 2 => ['id' => '2', 'item_name' => 'Accessories'], 3 => ['id' => '3', 'item_name' => 'Fabric & Accessories']];
            $data['suppliers'] = DB::table('mr_supplier')->select('sup_id', 'sup_name')->where('status', 1)->orderBy('sup_name', 'asc')->get();
            $data['currencies'] = DB::table('currencies')->select('id', 'currency_name')->get();
            $data['portList'] = [];
            $data['countryList'] = Country::select('cnt_name', 'cnt_id')->get();
            $data['shipping_company'] = ShippingCompany::get();
            $data['vesselList'] = DB::table('mbmcomm.setup_vessel_name')->get();
            //  Port::with('country')->get();
            // collect($data['portList'])->map(function ($q) {
            //     $q->port_name = $q->port_name . '-' . $q->country->cnt_name;
            //     return $q;
            // });
            $data['uoms'] = DB::table("uom")->select('id', 'measurement_short_name as uom_name')->get();
            $data['units'] = DB::table('hr_unit')->select('hr_unit_id as id', 'hr_unit_short_name as unit_name')->get();


            // dd($data);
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
