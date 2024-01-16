<?php

namespace App\Http\Controllers\Commercial\Export\Shipping;

use DB;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Commercial\ExportMaster;
use App\Models\Commercial\Setup\ExportForwarder;
use App\Models\Commercial\Export\StuffingLocation;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;

class ShippingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        $data['permission'] = auth()->user()->hasRole('C&F Admin');
        $data['ex_fty_unlock'] = auth()->user()->hasRole('Super Admin') || auth()->user()->canany(['Unlock Ex Factory Date']) ? true : false;
        $data['files']= DB::table('cm_file')->where('status',1)->get();
        $data['buyers']= DB::table('mr_buyer')->get();
        $data['country']= DB::table('mr_country')->get();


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

    public function dataTable(Request $request)
    {

        $query = DB::table('mbmcomm.export_master as e')
        ->join('cm_file as f', 'e.file_id', '=', 'f.id')
        ->join('mr_buyer as byr', 'e.buyer_id', '=', 'byr.b_id')
        ->leftJoin('mr_country as c', 'e.country_id', '=', 'c.cnt_id')
        ->leftJoin('mbmcomm.setup_shipping_mode as ssm', 'e.ship_mode_id', '=', 'ssm.id')
        ->leftJoin('mbmcomm.setup_shipping_company_name as sc', 'e.shipping_company_id', '=', 'sc.id')
        ->leftJoin('mbmcomm.export_forwarder as ef', 'e.forwarder_id', '=', 'ef.id')
        ->select('e.id','e.invoice_no','e.ex_factory_date','e.vessel_sail',DB::raw("DATE_ADD(e.vessel_sail, INTERVAL 4 DAY) as vsl_sail_tolerance_dt"),
        DB::raw("COALESCE(ef.name,e.forwarder_name) as forwarder_name"),'e.forwarder_id','e.vessel_berth','e.feeder_vessel',
        'feeder_voyage_no','e.mother_vessel','e.mother_voyage_no','e.bl_no','e.bl_date','e.feeder_mode',
        'bl_release_date','e.doc_sub_buyer_date','e.eta_feeder','e.payment_inv_sd_date','e.bl_surrender_date',
        'f.file_no','byr.b_shortname as b_name','c.cnt_name','e.mbl_no','e.mbl_date',
        'ssm.shipping_mode_name as shipping_mode','sc.ship_company_name as shipping_company','e.ex_fty_dt_status')
        ->when($request->filled('file_no'), function ($q) use ($request) {
            $q->where('f.file_no', $request->file_no);
        })
        ->when($request->filled('b_name'), function ($q) use ($request) {
            $q->where('byr.b_shortname',$request->b_name);
        })
        ->when($request->filled('invoice_no'), function ($q) use ($request) {
            $q->where('e.invoice_no', $request->invoice_no);
        })
        ->when($request->filled('cnt_name'), function ($q) use ($request) {
            $q->where('c.cnt_name', $request->cnt_name);
        })
        ->when($request->filled('ex_factory_date_from') && $request->filled('ex_factory_date_to'), function ($q) use ($request) {
            $q->whereBetween('e.ex_factory_date', [$request->ex_factory_date_from, $request->ex_factory_date_to]);
        })
        ->when($request->filled('vessel_sail_from') && $request->filled('vessel_sail_to'), function ($q) use ($request) {
            $q->whereBetween('e.vessel_sail', [$request->vessel_sail_from, $request->vessel_sail_to]);
        })
        ->when($request->filled('doc_sub_buyer_date_from') && $request->filled('doc_sub_buyer_date_to'), function ($q) use ($request) {
            $q->whereBetween('e.doc_sub_buyer_date', [$request->doc_sub_buyer_date_from, $request->doc_sub_buyer_date_to]);
        })
        ->when($request->filled('bl_date_from') && $request->filled('bl_date_to'), function ($q) use ($request) {
            $q->whereBetween('e.bl_date', [$request->bl_date_from, $request->bl_date_to]);
        })
        ->when($request->filled('eta_feeder_date_from') && $request->filled('eta_feeder_date_to'), function ($q) use ($request) {
            $q->whereBetween('e.eta_feeder', [$request->eta_feeder_date_from, $request->eta_feeder_date_to]);
        })
        ->when($request->filled('bl_surrender_date_from') && $request->filled('bl_surrender_date_to'), function ($q) use ($request) {
            $q->whereBetween('e.bl_surrender_date', [$request->bl_surrender_date_from, $request->bl_surrender_date_to]);
        })
        ->when($request->filled('search'), function ($q) use ($request) {
            $q->where(function ($o) use ($request) {
                $o->where('e.invoice_no', 'like', "%{$request->search}%")
                ->orWhere('e.exp_no', 'like', "%{$request->search}%")
                ->orWhere('f.file_no', 'like', "%{$request->search}%")
                ->orWhere('byr.b_name', 'like', "%{$request->search}%")
                ->orWhere('byr.b_shortname', 'like', "%{$request->search}%")
                ->orWhere('c.cnt_name', 'like', "%{$request->search}%")
                ->orWhere('e.ex_factory_date', 'like', "%{$request->search}%")
                ->orWhere('e.bl_no', 'like', "%{$request->search}%")
                ->orWhere('e.mbl_no', 'like', "%{$request->search}%")
                ->orWhereRaw("COALESCE(ef.name,e.forwarder_name) LIKE ?",["%$request->search%"])
                ->orWhere('sc.ship_company_name', 'like', "%{$request->search}%")
                ->orWhere('e.vessel_sail', 'like', "%{$request->search}%")
                ->orWhere('e.feeder_vessel', 'like', "%{$request->search}%")
                ->orWhere('e.feeder_voyage_no', 'like', "%{$request->search}%")
                ->orWhere('e.mother_vessel', 'like', "%{$request->search}%")
                ->orWhere('e.mother_voyage_no', 'like', "%{$request->search}%");
            });
        })
        ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
            $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
        })
        ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
            $q->orderByDesc('e.id');
        });

        if ($request->per_page == 'All' && $query->count() > 0) {
            $per_page = $query->count();
        } else if ($request->per_page == 'All' && $query->count() == 0) {
            $per_page = 1;
        } else {
            $per_page = $request->per_page;
        }

        $query = $query->paginate($per_page);


        return new QueryBuilderBaseDataTableCollection($query);
    }

    public function edit($id)
    {
        try {
            $data = [];
            $data['value'] = DB::table('mbmcomm.export_master')
                ->where('id', $id)
                ->first();
            $data['vsl_sail_edit'] = $data['value']->vessel_sail ? (date('Y-m-d') <= date('Y-m-d',strtotime($data['value']->vessel_sail . ' + 4 days')) ? false : true) : false;
            $data['vsl_sail_dt'] = $data['value']->vessel_sail ? date('Y-m-d',strtotime($data['value']->vessel_sail . ' + 4 days')) : '';
            $data['vesselList'] = DB::table('mbmcomm.setup_vessel_name')->get();
            $data['shipping_company'] = DB::table('mbmcomm.setup_shipping_company_name')->get();
            $data['type'] = 'success';
            $data['hub'] = DB::table('mbmcomm.setup_export_hub_name')->get();
            $data['container'] = DB::table('mbmcomm.export_child_container')->where('export_master_id', $id)->select('container_no as container_number', 'size as container_size', 'container_sl', 'qty as container_qty')->get();
            $data['stuffing_location'] = StuffingLocation::get();
            $data['export_forwarder']= ExportForwarder::select('id','name')->get();
            return $data;
        } catch (\Exception $e) {
            $data['message'][] = $e->getMessage();
            $data['type'] = 'error';
            return $data;
        }
    }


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


    public function update(Request $request, $id)
    {

        DB::beginTransaction();
        try {
            $export_master = ExportMaster::find($id)->update([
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
                // 'forwarder_name' => $request->forwarder_name,
                'forwarder_id' => $request->forwarder_id,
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
                'ex_fty_dt_status' => $request->ex_factory_date ? 1 : 0,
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
                'fr_dt' => $request->fr_dt,
                'insurance_no' => $request->insurance_no,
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
                'mbl_no' => $request->mbl_no,
                'mbl_date' => $request->mbl_date,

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


            DB::commit();
            $this->logFileWrite("Export Shipping Info Updated", $id);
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

    public function unlock_ex_fty_date(int $id)
    {
        $data['status'] = 'error';
        try {
            $unlocked = ExportMaster::find($id)->update(['ex_fty_dt_status'=>0]);
            if($unlocked)
            {
                $data['status'] = 'success';
                $data['message'] = 'Unlocked successfully';
            }else{
                $data['message'] = 'Failed to unlock!';
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

}
