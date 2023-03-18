<?php

namespace App\Http\Controllers\Commercial\Export\Shipping;

use App\Http\Controllers\Controller;
use DB;
use Illuminate\Http\Request;
use App\Models\Commercial\Export\StuffingLocation;

class ShippingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // dd(implode(',',collect(DB::table('mbm_production.pr_po_packing')->whereNotIn('export_child_po_info_id',[
        //     1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,31,32,34,35,36,37,38,39,40,41,42,43,44,45,46,47,48,49,50,51,52,53,54,55,56,57,58,59,60,61,62,63,64,65,66,67
        // ])->get())->pluck('packing_no')->unique()->all()));
        // dd(implode(',',collect(DB::table('mbmcomm.export_child_po_info')->pluck('id'))->all()));
        $data['export'] = DB::table('mbmcomm.export_master as e')
            ->join('cm_sales_contract as s', 'e.cm_sales_contract_id', '=', 's.id')
            ->join('cm_file as f', 's.file_no_id', '=', 'f.id')
            ->join('mr_buyer as byr', 's.mr_buyer_b_id', '=', 'byr.b_id')
            ->leftJoin('bank as b', 's.lc_open_bank_id', '=', 'b.id')
            ->leftJoin('mr_country as c', 'e.country_id', '=', 'c.cnt_id')
            ->orderBy('e.id', 'DESC')
            ->select(
                'e.*',
                's.lc_contract_no as elc_no',
                's.contract_issue_date as elc_date',
                'f.file_no',
                'b.id as bank_id',
                'b.bank_name',
                'byr.b_id',
                'byr.b_name',
                'c.cnt_name'
            )
            ->get();
        $data['permission'] = auth()->user()->hasRole('C&F Admin');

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
            $data = [];
            $data['value'] = DB::table('mbmcomm.export_master')
                ->where('id', $id)
                ->first();
            $data['vesselList'] = DB::table('mbmcomm.setup_vessel_name')->get();
            $data['shipping_company'] = DB::table('mbmcomm.setup_shipping_company_name')->get();
            $data['type'] = 'success';
            $data['hub'] = DB::table('mbmcomm.setup_export_hub_name')->get();
            $data['container'] = DB::table('mbmcomm.export_child_container')->where('export_master_id', $id)->select('container_no as container_number', 'size as container_size', 'container_sl', 'qty as container_qty')->get();
            $data['stuffing_location'] = StuffingLocation::get();
            return $data;
        } catch (\Exception $e) {
            $data['message'][] = $e->getMessage();
            $data['type'] = 'error';
            return $data;
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function view($id)
    {
        try {
            $data = [];
            $data['value'] = DB::table('mbmcomm.export_master')
                ->where('id', $id)
                ->first();

            $data['vesselList'] = DB::table('mbmcomm.setup_vessel_name')
                ->get();

            $data['feederVessel'] = DB::table('mbmcomm.setup_vessel_name')
                ->where('id', $data['value']->feeder_vessel)
                ->first();

            $data['motherVessel'] = DB::table('mbmcomm.setup_vessel_name')
                ->where('id', $data['value']->mother_vessel)
                ->first();

            $data['shipping_company'] = DB::table('mbmcomm.setup_shipping_company_name')
                ->where('id', $data['value']->shipping_company_id)
                ->first();

            $data['type'] = 'success';
            $data['hub'] = DB::table('mbmcomm.setup_export_hub_name')
                ->where('id', $data['value']->hub_id)
                ->first();
            $data['container'] = DB::table('mbmcomm.export_child_container')->where('export_master_id', $id)->select('container_no as container_number', 'size as container_size', 'container_sl', 'qty as container_qty')->get();
            return $data;
        } catch (\Exception $e) {
            $data['message'][] = $e->getMessage();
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
        try {
            DB::table('mbmcomm.export_master')->where('id', $id)->update([

                'shipping_company_id' => $request->shipping_co,
                'voyage' => $request->voyage,
                'staffing_date' => $request->staffing_dt,
                'staffing_location' => $request->staffing_location,
                'bl_no' => $request->forwarder_bl_no,
                'bl_date' => $request->forwarder_bl_dt,
                'vessel_berth' => $request->vsl_berth,
                'mother_vessel' => $request->mother_vessel,
                'feeder_vessel' => $request->feeder_vessel,
                'vessel_sail' => $request->vessel_sail,
                'forwarder_name' => $request->forwarder_name,
                'hub_id' => $request->hub,
                'etd_hub_date' => $request->etd_hub,
                'eta_destination_date' => $request->eta_dest,
                'fcr_no' => $request->fcr_no,
                'fcr_date' => $request->fcr_date,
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
                'feeder_exc_rate' => $request->feeder_exc_rate,
                'feeder_dollar_amount' => $request->feeder_dollar_amount,
                'lc_receive_date' => $request->lc_receive_date,
                'insurance_charge' => $request->insurance_charge,
                'insurance_exc_rate' => $request->insurance_exc_rate,
                'insurance_dollar_amount' => $request->insurance_dollar_amount,
                'doc_sub_buyer_date' => $request->doc_sub_buyer_date,
                'payment_inv_sd_date' => $request->payment_inv_sd_date,
                'insurance_date' => $request->insurance_date,
                'bgic_no' => $request->bgic_no,
                'bl_no' => $request->bl_no,
                'bl_date' => $request->bl_date,
                'bl_release_date' => $request->bl_release_date,
                'bl_surrender_date' => $request->bl_surrender_date,
                'import_from_epz' => $request->import_from_epz,
                'updated_by' => auth()->user()->id,
                'eta_feeder' => $request->eta_feeder,
                'feeder_voyage_no' => $request->feeder_voyage_no,
                'mother_voyage_no' => $request->mother_voyage_no,
                'freight_rcv_usd' => $request->freight_rcv_usd,

                // 'etd_feeder' => $request->etd_feeder,
            ]);

            DB::table('mbmcomm.export_child_container')->where('export_master_id', $id)->delete();
            $export_child_container = [];
            foreach ($request->container as $container) {
                $export_child_container[] = [
                    'export_master_id' => $id,
                    'container_no' => $container['container_number'] ?? null,
                    'size' => $container['container_size'] ?? null,
                    'container_sl' => $container['container_sl'] ?? null,
                    // 'qty' => $container['container_qty']??null,

                ];
            }
            DB::table('mbmcomm.export_child_container')->insert($export_child_container);

            $updated_data = DB::table('mbmcomm.export_master')->where('id', $id)->first();
            if (isset($updated_data->ex_factory_date)) {
                $export_child_po_info_data = DB::table('mbmcomm.export_child_po_info')->where('export_master_id', $id)->get();
                 DB::table('mbmcomm.export_child_po_info')->where('export_master_id', $id)->update([
                    'lock_status' => 1,
                ]);
                DB::table('mbm_production.pr_po_packing')->whereIn('export_child_po_info_id', $export_child_po_info_data->pluck('id'))->update([
                    'lock_status' => 1,
                ]);
            }
            if (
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
            ) {
                DB::table('mbmcomm.export_master')
                    ->where('id', $id)
                    ->update([
                        'doc_info_status' => 0, // incomplete
                    ]);
            } else if (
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
            ) {

                DB::table('mbmcomm.export_master')
                    ->where('id', $id)
                    ->update([
                        'doc_info_status' => 2, // complete
                    ]);
            } else {
                DB::table('mbmcomm.export_master')
                    ->where('id', $id)
                    ->update([
                        'doc_info_status' => 1, //partial complete
                    ]);
            }
            $this->logFileWrite("Export Document Updated", $id);

            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Sucessfully Shipping info Saved';
            return $data;
        } catch (\Exception $e) {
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
