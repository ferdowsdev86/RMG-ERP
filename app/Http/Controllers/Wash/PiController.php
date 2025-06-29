<?php

namespace App\Http\Controllers\Wash;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Wash\Booking;
use App\Models\Wash\BookingDetails;
use App\Models\Wash\BookingMaster;
use App\Models\Commercial\CmPiMaster;
use App\Models\Merch\CmPiDetail;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use DB, Auth;
class PiController extends Controller{
    public function index(){
    	return view('wash.pi.index');
    }

    public function create($id = null){
        $data['qry'] = $id ? BookingMaster::with(['bookings.item', 'bookings.uom', 'booking_details.order.style', 'booking_details.item'])->find($id) : null;
        // return $data['qry'];
        $collection = collect($data['qry']['booking_details']);
        // Group by stone_type_id and sum the order_qty (as integer)
        $data['order_qty'] = $collection->groupBy('stone_type_id')->mapWithKeys(function ($group, $key) {
            return [
                $key => [
                    'stone_type_id'   => $key,
                    'total_order_qty' => $group->sum(function ($item) {
                        return (int) $item['order_qty'];
                    }),
                ]
            ];
        });
        $data['ship_mode'] = DB::table('mbmcomm.setup_shipping_mode')->get();
        $data['supplier'] = collect(supplier_by_id())->where('status', 1)->values();
        // return $data['supplier'];
        $unit = unit_by_id();
        unset($unit[4], $unit[5]);
        $data['unit'] = $unit->values();
        $data['uoms'] = DB::table('uom')->select('id', 'measurement_short_name')->get();
        return view ('wash.pi.create', compact('data'));
    }

    public function store(Request $req){
        // dd($req);
        //order_id
        DB::beginTransaction();
        try {
            $req                = $req->params;
            $bookings           = $req['bookings'];
            $booking_details    = $req['booking_details'];
            $total_pi_qty       = collect($bookings)->sum('pi_qty');
            $total_pi_value     = collect($bookings)->sum('pi_total_value');
            
            $bmQry = BookingMaster::find($bookings[0]['bm_id']);
            $bmQry->pi_no               = trim($req['pi_no']);            
            $bmQry->unit_id             = $req['unit_id'];
            $bmQry->pi_date             = $req['pi_date'];
            $bmQry->supplier_id         = $req['supplier_id'];
            $bmQry->pi_qty              = $total_pi_qty;
            $bmQry->pi_value            = $total_pi_value;
            $bmQry->pi_category         = $req['pi_category'];
            $bmQry->ship_mode           = $req['ship_mode'];
            $bmQry->hs_code             = $req['hs_code'];
            $bmQry->last_shipment_date  = $req['last_shipment_date'];
            $bmQry->pi_payment_category = $req['tt_payment_type'];
            $bmQry->tt_status           = $req['tt_status'];
            $bmQry->updated_by          = auth()->user()->id;
            if($bmQry->save()){
                $pim = new CmPiMaster;
                $pim->pi_no                 = trim($req['pi_no']); 
                $pim->ship_mode             = $req['ship_mode'];
                $pim->pi_date               = $req['pi_date'];
                $pim->pi_category           = $req['pi_category'];
                $pim->hs_code               = $req['hs_code'];
                $pim->last_shipment_date    = $req['last_shipment_date'];
                $pim->tt_payment_type       = $req['tt_payment_type'];
                $pim->total_pi_qty          = $total_pi_qty;
                $pim->total_pi_value        = $total_pi_value;
                $pim->unit_id               = $req['unit_id'];
                $pim->mr_buyer_b_id         = $bmQry->buyer_id;
                $pim->mr_supplier_sup_id    = $req['supplier_id'];
                $pim->pi_status             = "Active";
                $pim->created_by            = auth()->user()->id;
                $pim->pi_type               = 6;
                $pim->save();

                if(count($bookings) > 0){
                    foreach($bookings as $stn_type){
                        $bQry = Booking::find($stn_type['id']);                        
                        $bQry->uom_id       = $stn_type['uom_id'];
                        $bQry->pi_qty       = $stn_type['pi_qty'];
                        $bQry->pi_unit_price    = $stn_type['pi_unit_price'];
                        $bQry->updated_by   = auth()->user()->id;
                        if($bQry->save()){

                        } else {
                            DB::rollback();
                            $data['error'] = true;
                            $data['msg'] = 'Unable to Save PI Info';
                            return response()->json($data);
                        }
                    }
                }

                if(count($booking_details) > 0){
                    foreach($booking_details as $stn_dt){
                        $bdQry = BookingDetails::find($stn_dt['id']);                        
                        $bdQry->pi_qty          = $stn_dt['pi_qty'];
                        $bdQry->pi_unit_price   = $stn_dt['pi_unit_price'];
                        $bdQry->updated_by      = auth()->user()->id;
                        if($bdQry->save()){

                            $pid = new CmPiDetail;
                            $pid->pi_id = $pim->id;
                            $pid->hs_code = $req['hs_code'];
                            $pid->booking_id = 0;
                            $pid->order_id = $stn_dt['order_id'];
                            $pid->mr_supplier_sup_id = $req['supplier_id'];
                            $pid->mr_order_bom_costing_booking_id = 0;
                            $pid->mr_cat_item_mcat_id = true;
                            $pid->mr_cat_item_id = $stn_dt['stone_type_id'];
                            $pid->req_qty       = $stn_dt['qty'];
                            $pid->booking_qty   = $stn_dt['qty'];
                            $pid->pi_qty        = $stn_dt['pi_qty'];
                            $pid->pi_unit_price = $stn_dt['pi_unit_price'];
                            $pid->bk_unit_price = $stn_dt['unit_price'];
                            $pid->bk_value      = $stn_dt['qty'] * $stn_dt['unit_price'];
                            $pid->pi_value      = $stn_dt['pi_qty'] * $stn_dt['pi_unit_price'];
                            $pid->bom_type      = 'wash-stone-type';
                            $pid->save();
                        } else {
                            DB::rollback();
                            $data['error'] = true;
                            $data['msg'] = 'Unable to Save PI Details';
                            return response()->json($data);
                        }
                    }
                }

                DB::commit();
                $data['error'] = false;
                $data['msg'] = 'PI Successfully Saved';
                return response()->json($data);
            } else {
                DB::rollback();
                $data['error'] = true;
                $data['msg'] = 'Unable to Save PI Info';
                return response()->json($data);
            }
        } catch (\Exception $e) {
            DB::rollback();
            $data['error'] = true;
            $data['msg'] = $e->getMessage();
            return response()->json($data);
        }
    }
}