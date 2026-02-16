<?php

namespace App\Http\Controllers\Wash;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Wash\Booking;
use App\Models\Wash\BookingDetails;
use App\Models\Wash\BookingMaster;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Models\Inventory\MrOrderEntry;
use DB, Auth;
class BookingController extends Controller{
    public function index(){
    	return view('wash.booking.index');
    }

    public function bookingHistory(Request $req){
        try {
            $maxPi = DB::table('cm_pi_details')
                ->where('order_id', $req->order_id)
                ->max('id');

            $qry = DB::table('mr_order_entry as moe')
                ->leftJoin('users as u', 'u.id', '=', 'moe.created_by')
                ->leftJoin('wash.booking_details as wbd', 'wbd.order_id', '=', 'moe.order_id')                
                ->leftJoin(DB::raw("wash.booking_masters as wbm"),
                    DB::raw("CONVERT(wbm.booking_no USING utf8mb4) COLLATE utf8mb4_unicode_ci"),
                    '=',
                    DB::raw("CONVERT(wbd.booking_no USING utf8mb4) COLLATE utf8mb4_unicode_ci")
                )
                ->leftJoin('users as u4', 'u4.id', '=', 'wbm.created_by')
                ->leftJoin('cm_pi_master as cpm', 'cpm.id', '=', 'wbm.cm_pi_master_id')
                ->leftJoin('users as u2', 'u2.id', '=', 'cpm.created_by')
                ->leftJoin('mbmcomm.btb_child_pi as cpi', 'cpi.cm_pi_master_id', '=', 'wbm.cm_pi_master_id')
                ->leftJoin('mbmcomm.btb_master as bm', 'bm.id', '=', 'cpi.btb_master_id')
                ->leftJoin('users as u3', 'u3.id', '=', 'bm.created_by')
                ->where('moe.order_id', $req->order_id)
                ->select(
                    'u.name as order_created_by',
                    'moe.created_at as order_created_at',

                    'u2.name as pi_created_by',
                    'cpm.created_at as pi_created_at',

                    'u3.name as btb_created_by',
                    'bm.created_at as btb_created_at',

                    'u4.name as wbm_created_by',
                    'wbm.created_at as wbm_created_at',
                )
                ->first();

            return response()->json($qry);

        } catch (\Exception $e) {
            return response()->json($e->getMessage());
        }

        // "id" => "25792"
        // "unit_price" => "4.5"
        // "order_code" => "25AWIND045"
        // "dlv_date" => "2025-08-29"
        // "order_type" => "1"
        // "order_qty" => "15000"
        // "booking_qty" => "0"
        // "order_id" => "24101"
        // "wash_status" => "0"
        // "style" => "PANTAW25-212/4813/594"
        // "stl_id" => "8461"
        // "season" => "AW-25"
        // "opr_name" => "Stone Attachment"
        // "buyer" => "ITX"
        // "unit" => "CEIL"
        // "brand" => "Stradivarius"

        $maxPi = DB::table('cm_pi_details')
        ->where('order_id', $req->order_id)
        ->max('id');

        $qry = DB::table('mr_order_entry as moe')
        ->leftJoin('users as u', 'u.id', 'moe.created_by')
        ->leftJoin('cm_pi_details as cpd', 'cpd.order_id', 'moe.order_id')
        ->leftJoin('cm_pi_master as cpm', 'cpm.id', '=', 'cpd.pi_id')
        ->leftJoin('users as u2', 'u2.id', 'cpm.created_by')
        ->leftJoin('mbmcomm.btb_child_pi as cpi', 'cpi.cm_pi_master_id', 'cpm.id')
        ->leftJoin('mbmcomm.btb_master as bm', 'bm.id', '=', 'cpi.btb_master_id')
        ->leftJoin('users as u3', 'u3.id', 'bm.created_by')

        ->leftJoin('wash.booking_details as wbd', 'wbd.order_id', 'moe.order_id')
        ->leftJoin('wash.booking_masters as wbm', 'wbm.booking_no', 'wbd.booking_no')
        ->leftJoin('users as u4', 'u4.id', 'wbm.created_by')

        ->where('moe.order_id', $req->order_id)
        ->when($maxPi, function ($q) use ($maxPi) {
            $q->where('cpd.id', $maxPi);
        })
        ->select(
            'u.name as order_created_by',
            'moe.created_at as order_created_at',
            'u2.name as pi_created_by',
            'cpm.created_at as pi_created_at',
            'u3.name as btb_created_by',
            'bm.created_at as btb_created_at',
            'u4.name as wbm_created_by',
            'wbm.created_at as wbm_created_at'
        )
        ->orderBy('cpd.pi_id', 'desc')
        ->first();
        return response()->json($qry);
    }

    public function show($id){
        return 'show - '. $id;
    }

    public function edit($id){
        $data['info'] = BookingMaster::find($id);
        return view ('wash.booking.edit');
    }

    public function create(Request $req){
        if($req && $req->req_data){
            // dd($req->all());
            $booking_status = $req->booking_status;
            $qry = DB::table('mr_order_operation_n_cost as moc')
            ->leftJoin('mr_order_entry as moe', 'moe.order_id', 'moc.mr_order_entry_order_id')
            ->leftJoin('mr_style as stl', 'stl.stl_id', 'moe.mr_style_stl_id')
            ->leftJoin('mr_operation as opr', 'opr.opr_id', 'moc.mr_operation_opr_id')
            ->leftJoin('mr_season as szn', 'szn.se_id', 'moe.mr_season_se_id')
            ->leftJoin('mr_stl_stone_type as stlstn', 'stlstn.mr_style_stl_id', 'stl.stl_id')
            ->leftJoin('hr_unit as unit', 'unit.hr_unit_id', 'moe.unit_id')            
            ->leftJoin('mr_buyer as buyer', 'buyer.b_id', 'moe.mr_buyer_b_id')
            ->leftJoin('mr_brand as brand', 'brand.br_id', 'moe.mr_brand_br_id')
            ->when($req->unit_id, function($q) use($req){
                $q->where('moe.unit_id', $req->unit_id);
            })
            ->when($req->buyer_id, function($q) use($req){
                $q->where('moe.mr_buyer_b_id', $req->buyer_id);
            })
            ->when($req->brand_id, function($q) use($req){
                $q->where('moe.mr_brand_br_id', $req->brand_id);
            }) 
            ->when($req->order_no, function($q) use($req){
                $q->where('moe.order_code', $req->order_no);
            })
            ->when($req->style_no, function($q) use($req){
                $q->where('stl.stl_no', $req->style_no);
            })
            ->when($booking_status == 0 || $booking_status == 1, function($q) use($booking_status){
                if($booking_status == null || $booking_status == ''){
                    $q->whereIn('moe.wash_booking', [0, 1]);
                } else {
                    $q->where('moe.wash_booking', $booking_status);
                }
            })
            ->select(
                'moc.order_op_id as id',
                'moc.unit_price',
                'moe.order_code',
                'moe.order_delivery_date as dlv_date',
                'moe.order_type',
                'moe.order_qty',
                'moe.booking_qty',
                'moe.order_id',
                'moe.wash_booking as wash_status',
                'stl.stl_no as style',
                'stl.stl_id',
                'szn.se_name as season',
                'opr.opr_name',
                'buyer.b_shortname as buyer',
                'unit.hr_unit_short_name as unit',
                'brand.br_name as brand'
            )
            ->where('moc.mr_operation_opr_id', 16)
            ->groupBy('moc.mr_order_entry_order_id')
            ->orderBy('moe.wash_booking', 'asc');

            if ($req->per_page == 'All' && $qry->count() > 0) {
                $per_page = $qry->count();
            } else if ($req->per_page == 'All' && $qry->count() == 0) {
                $per_page = 1;
            } else {
                $per_page = $req->per_page;
            }
            
            $query = $qry->paginate($per_page);
            return new QueryBuilderBaseDataTableCollection($query);
        }
        
        return view ('wash.booking.parking-list');

        return view ('wash.booking.create');
    }

    // public function getParkingOrders(Request $req){
    //     if($req && $req->req_data){
    //         $qry = DB::table('mr_order_operation_n_cost as moc')
    //         ->join('mr_order_entry as moe', 'moe.order_id', 'moc.mr_order_entry_order_id')
    //         ->join('mr_style as stl', 'stl.stl_id', 'moe.mr_style_stl_id')
    //         ->join('mr_operation as opr', 'opr.opr_id', 'moc.mr_operation_opr_id')
    //         ->join('mr_season as szn', 'szn.se_id', 'moe.mr_season_se_id')
    //         ->join('mr_stl_stone_type as stlstn', 'stlstn.mr_style_stl_id', 'stl.stl_id')
    //         ->join('hr_unit as unit', 'unit.hr_unit_id', 'moe.unit_id')            
    //         ->join('mr_buyer as buyer', 'buyer.b_id', 'moe.mr_buyer_b_id')
    //         ->join('mr_brand as brand', 'brand.br_id', 'moe.mr_brand_br_id')  
    //         ->when($req->unit_id, function($q) use($req){
    //             $q->where('moe.unit_id', $req->unit_id);
    //         })
    //         ->when($req->buyer_id, function($q) use($req){
    //             $q->where('moe.mr_buyer_b_id', $req->buyer_id);
    //         })
    //         ->when($req->brand_id, function($q) use($req){
    //             $q->where('moe.mr_brand_br_id', $req->brand_id);
    //         })  
    //         ->select(
    //             'moc.order_op_id as id',
    //             'moc.unit_price',
    //             'moe.order_code',
    //             'moe.order_delivery_date as dlv_date',
    //             'moe.order_type',
    //             'moe.order_qty',
    //             'moe.booking_qty',
    //             'moe.order_id',
    //             'moe.wash_booking as wash_status',
    //             'stl.stl_no as style',
    //             'stl.stl_id',
    //             'szn.se_name as season',
    //             'opr.opr_name',
    //             'buyer.b_shortname as buyer',
    //             'unit.hr_unit_short_name as unit',
    //             'brand.br_name as brand'
    //         )
    //         ->where('moc.mr_operation_opr_id', 16)
    //         ->whereNotIn('moe.wash_booking', [2])
    //         ->groupBy('moc.mr_order_entry_order_id');

    //         if ($req->per_page == 'All' && $qry->count() > 0) {
    //             $per_page = $qry->count();
    //         } else if ($req->per_page == 'All' && $qry->count() == 0) {
    //             $per_page = 1;
    //         } else {
    //             $per_page = $req->per_page;
    //         }
            
    //         $query = $qry->paginate($per_page);
    //         return new QueryBuilderBaseDataTableCollection($query);
    //     }
        
    //     return view ('wash.booking.parking-list');
    // }

    public function getData(Request $req){
    	$qry = DB::table('wash.booking_masters as bm')
        ->join('hr_unit as unit', 'unit.hr_unit_id', 'bm.unit_id')
        ->join('mr_buyer as buyer', 'buyer.b_id', 'bm.buyer_id')
        ->join('mr_supplier as supplier', 'supplier.sup_id', 'bm.supplier_id')
        ->select(
            'bm.id',
            'bm.booking_no',
            'bm.booking_qty as qty',
            'bm.booking_value as value',
            'bm.cm_pi_master_id',
            'unit.hr_unit_short_name as unit',
            'buyer.b_name as buyer',
            'supplier.sup_name as supplier',
        )
        ->when($req->unit_id, function($q) use($req){
            $q->where('bm.unit_id', $req->unit_id);
        })
        ->when($req->buyer_id, function($q) use($req){
            $q->where('bm.buyer_id', $req->buyer_id);
        })
        ->when($req->supplier_id, function($q) use($req){
            $q->where('bm.supplier_id', $req->supplier_id);
        });

        if ($req->per_page == 'All' && $qry->count() > 0) {
            $per_page = $qry->count();
        } else if ($req->per_page == 'All' && $qry->count() == 0) {
            $per_page = 1;
        } else {
            $per_page = $req->per_page;
        }
        
        $query = $qry->paginate($per_page);
        return new QueryBuilderBaseDataTableCollection($query);
    }

    public function store(Request $req){
        DB::beginTransaction();
        try {
            $req = $req->params;
            $count = BookingMaster::where('created_at', 'like', '%'.date('Y-m').'%')->count() + 1;
            $year = date('y');
            if($year == '00'){
                $year = (date('Y') / 1000) .'K';
            }

            if($count < 10){
                $code = '00'.$count;
            } elseif($count < 100){
                $code = '0'.$count;
            }

            $booking_no = $year.date('md').$code;
            
            $stone_types = $req['getStoneTypes'];
            $stone_data = $req['getStoneData'];
            $total_booking_qty = collect($stone_types)->sum('qty');
            // $total_booking_value = collect($stone_types)->sum('total');
            
            $bmQry = new BookingMaster;
            $bmQry->booking_no      = $booking_no;
            $bmQry->created_by       = auth()->user()->id;
            $bmQry->unit_id         = $req['unit_id'];
            $bmQry->buyer_id        = $req['buyer_id'];
            $bmQry->supplier_id     = $req['supplier_id'];
            $bmQry->booking_qty     = $total_booking_qty;
            // $bmQry->booking_value   = $total_booking_value;
            if($bmQry->save()){
                if(count($stone_types) > 0){
                    foreach($stone_types as $stn_type){
                        $bQry = new Booking;
                        $bQry->bm_id            = $bmQry->id;
                        $bQry->booking_no       = $booking_no;
                        $bQry->created_by       = auth()->user()->id;
                        $bQry->stone_type_id    = $stn_type['stone_id'];
                        $bQry->uom_id           = $stn_type['uom_id'];
                        $bQry->qty              = $stn_type['qty'];
                        // $bQry->unit_price       = $stn_type['price'];
                        if($bQry->save()){

                        } else {
                            DB::rollback();
                            $data['error'] = true;
                            $data['msg'] = 'Unable to Save Booking Info';
                            return response()->json($data);
                        }
                    }
                }

                if(count($stone_data) > 0){
                    foreach($stone_data as $stn_dt){
                        $uom_id = NULL;
                        foreach($stone_types as $stn_type1){
                            if($stn_dt['stone_type_id'] == $stn_type1['stone_id']){
                                $uom_id = $stn_type1['uom_id'];
                            }
                        }
                        $bdQry = new BookingDetails;
                        $bdQry->bm_id           = $bmQry->id;
                        $bdQry->booking_no      = $booking_no;
                        $bdQry->created_by      = auth()->user()->id;
                        $bdQry->order_id        = $stn_dt['order_id'];
                        $bdQry->order_qty       = $stn_dt['order_qty'];
                        $bdQry->stone_type_id   = $stn_dt['stone_type_id'];
                        $bdQry->uom_id          = $uom_id;
                        $bdQry->qty             = $stn_dt['qty'];
                        // $bdQry->unit_price      = $stn_dt['unit_price'];
                        if($bdQry->save()){
                            DB::table('mr_order_entry')->where('order_id', $stn_dt['order_id'])->update([
                                'wash_booking' => 1
                            ]);
                        } else {
                            DB::rollback();
                            $data['error'] = true;
                            $data['msg'] = 'Unable to Save Booking Details';
                            return response()->json($data);
                        }
                    }
                }

                DB::commit();
                $data['error'] = false;
                $data['msg'] = 'Booking Successfully Saved';
                return response()->json($data);
            } else {
                DB::rollback();
                $data['error'] = true;
                $data['msg'] = 'Unable to Save Booking Info';
                return response()->json($data);
            }
        } catch (\Exception $e) {
            DB::rollback();
            $data['error'] = true;
            $data['msg'] = $e->getMessage();
            return response()->json($data);
        }
    }

    public function getOrderBookingItems(Request $req){
        // dd($req->unit_id, $req->buyer_id);
        $qry = DB::table('mr_order_operation_n_cost as moc')
        ->join('mr_order_entry as moe', 'moe.order_id', 'moc.mr_order_entry_order_id')
        ->join('mr_style as stl', 'stl.stl_id', 'moc.mr_style_stl_id')
        ->join('mr_operation as opr', 'opr.opr_id', 'moc.mr_operation_opr_id')
        ->join('mr_season as szn', 'szn.se_id', 'moe.mr_season_se_id')
        ->join('mr_stl_stone_type as stlstn', 'stlstn.mr_style_stl_id', 'stl.stl_id')
        ->select(
            'moc.order_op_id as id',
            'moc.unit_price',
            'moe.order_code',
            'moe.order_delivery_date as dlv_date',
            'moe.order_type',
            'moe.order_qty',
            'moe.order_id',
            'stl.stl_no as style',
            'stl.stl_id',
            'szn.se_name as season',
            'opr.opr_name'
        )
        ->where('moc.mr_operation_opr_id', 16)
        ->when($req->unit_id, function($q) use($req){
            $q->where('moe.unit_id', $req->unit_id);
        })
        ->when($req->buyer_id, function($q) use($req){
            $q->where('moe.mr_buyer_b_id', $req->buyer_id);
        })
        ->when($req->brand_id, function($q) use($req){
            $q->where('moe.mr_brand_br_id', $req->brand_id);
        })
        ->get();
        return $qry;
    }

    public function getSelectedStyleStoneTypes(Request $req){
        // dd($req->items);
        // dd(collect($req->items)->pluck('stl_id'));
        $stl_ids = collect($req->items)->pluck('stl_id');
        $qry = DB::table('mr_stl_stone_type as msst')
        ->join('mr_cat_item as mst', 'mst.id', 'msst.mr_cat_item_id')
        ->join('mr_material_sub_cat as scat', 'scat.msubcat_id', 'mst.mr_material_sub_cat_id')
        ->leftJoin('size_attributes as sa', 'mst.size_attribute_id', '=', 'sa.id')
        ->leftJoin('color_attributes as ca', 'mst.color_attribute_id', '=', 'ca.id')
        ->select(
            // 'mst.item_name as stone_name', 
            'msst.mr_style_stl_id',
            'mst.id', 
            'msst.mr_cat_item_id',
            'scat.msubcat_name as sub_cat',
            DB::raw("CONCAT_WS(' ', scat.msubcat_name, mst.item_name, sa.name, ca.name) as stone_name"),
            'mst.stock_uom_id as uom_id',
            'mst.has_uom_conversion',
        )
        ->where('mst.mcat_id', 6)
        ->where('mst.active_status', 1)
        ->whereIn('msst.mr_style_stl_id', $stl_ids)
        ->get();
        $arr = [];
        if(count($req->items) > 0){
            $items = $req->items;
            foreach($items as $item){
                foreach($qry as $ftc){
                    if($ftc->mr_style_stl_id == $item['stl_id']){
                        $arr[] = [
                            "id" => $item['id'],
                            "unit_price" => $item['unit_price'],
                            "order_code" => $item['order_code'],
                            "dlv_date" => $item['dlv_date'],
                            "order_type" => $item['order_type'],
                            "order_qty" => $item['order_qty'],
                            "order_id" => $item['order_id'],
                            "style" => $item['style'],
                            "stl_id" =>$item['stl_id'],
                            "season" => $item['season'],
                            "opr_name" => $item['opr_name'],
                            "sub_cat" => $ftc->sub_cat,
                            "stone_name" => $ftc->stone_name,
                            "stone_id" => $ftc->id,
                            "stone_type_id" => $ftc->mr_cat_item_id,
                            "uom_id" => $ftc->uom_id,
                            "has_uom_conversion" => $ftc->has_uom_conversion
                        ];     
                    }
                }
            }
        }

        $result = [];
        foreach ($arr as $item) {
            $key = $item['stone_id'] . '|' . $item['stone_name'];
            $orderQty = (int)$item['order_qty'];

            if (isset($result[$key])) {
                $result[$key]['total_order_qty'] += $orderQty;
            } else {
                $result[$key] = [
                    'stone_id' => $item['stone_id'],
                    'sub_cat' => $item['sub_cat'],
                    'stone_name' => $item['stone_name'],
                    'total_order_qty' => $orderQty
                ];
            }
        }

        // Re-index to plain array
        $stone_types = array_values($result);
        $data['stone_types'] = $stone_types;
        $data['data'] = $arr;
        return $data;
    }
}
