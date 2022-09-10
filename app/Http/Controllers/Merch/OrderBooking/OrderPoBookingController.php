<?php

namespace App\Http\Controllers\Merch\OrderBooking;

use DB,Excel;
use Barryvdh\DomPDF\Facade as PDF;
use App\Exports\Merch\OrderPOBookingReportExcel;
use File;
use stdClass;
use DataTables;
use App\Helpers\Custom;
use Illuminate\Http\Request;
use App\Models\Merch\Supplier;
use App\Models\Merch\PoBooking;
use App\Jobs\EmailBookingReport;
use App\Models\Merch\MrTnaAction;
use App\Models\Merch\ProductType;
use App\Http\Controllers\Controller;
use App\Models\Merch\MrOrderBooking;
use App\Models\Merch\PoBookingDetail;
use App\Repository\Merch\PoBomRepository;
use App\Models\Merch\OrderBomCostingBooking;

class OrderPoBookingController extends Controller
{
    private $poBomRepository;
    private $replace_key = ['{BOOKING_DATE}','{DELIVERY_DATE}','{BANK_NAME}','{BANK_ADDRESS}','{BANK_BRANCH}','{SWIFT_CODE}'];

    public function __construct(PoBomRepository $poBomRepository)
    {
        $this->poBomRepository = $poBomRepository;
    }

    public function showList()
    {
        try {

            $unitList = collect(unit_by_id())->pluck('hr_unit_name', 'hr_unit_id');
            $buyerList = collect(buyer_by_id())->pluck('b_name', 'b_id');

            $prdtypList = ProductType::pluck('prd_type_name', 'prd_type_id');
            $bookingList = DB::table('mr_booking')->distinct('mr_booking_id')->pluck('mr_booking_id', 'mr_booking_id');

            return view("merch.order_booking.order_po_booking.order_po_booking_list", compact('unitList', 'buyerList', 'prdtypList', 'bookingList'));

        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    public function getSupOrderList(Request $request)
    {

        /*        $supplier_order_list = DB::select (DB::raw("select b.order_code,
        c.item_name,
        ms.sup_name,
        a.precost_req_qty,
        b.order_delivery_date,
        a.order_id,
        a.mr_supplier_sup_id,
        b.unit_id
        From mr_order_bom_costing_booking  a ,
        mr_order_entry  b,
        mr_supplier ms ,
        mr_cat_item  c
        where b.order_id = a.order_id
        and c.id = a.mr_cat_item_id
        and ms.sup_id=a.mr_supplier_sup_id
        and a.mr_supplier_sup_id = ". $request->sup_id));

        return ['result' => view('merch.order_booking.order_po_booking.ajax_get_supplier_order', compact('supplier_order_list'))->render()];*/

        // dd($request->all());

        $team = [];

        $unitId = $request->unit_id;
        $orderId = $request->order_id;
        $buyerId = $request->buyer_id;
        $team_id = $request->team_id;
        $supId = $request->sup_id;
        $exOrderList = $request->ex_order_list;

        // $buyerOrderList = DB::table('mr_order_entry as a')->select([
        //     'a.order_id',
        //     'a.order_code',
        //     'a.unit_id',
        //     'b.mr_supplier_sup_id',
        //     'a.mr_buyer_b_id',
        //     'a.mr_style_stl_id',
        //     'a.order_qty',
        //     'a.order_delivery_date',
        //     'a.order_status',
        //     'b.mr_style_stl_id',
        //     'b.mr_material_category_mcat_id',
        //     'b.id as cos_book_id',
        //     'b.mr_cat_item_id',
        //     'b.clr_id',
        //     'b.delivery_date',
        //     'b.po_no',
        //     'u.hr_unit_name',
        //     'bu.b_name',
        //     'su.sup_name',
        //     'it.item_name',
        // ])
        //     ->when($unitId, function ($query, $unitId) {
        //         return $query->where('a.unit_id', $unitId);
        //     })
        //     ->when($buyerId, function ($query, $buyerId) {
        //         return $query->where('a.mr_buyer_b_id', $buyerId);
        //     })
        //     ->when($orderId, function ($query, $orderId) {
        //         return $query->where('a.order_id', $orderId);
        //     })
        //     ->whereNotIn('a.order_status', ['Completed', 'Inactive'])
        //     ->join('mr_order_bom_costing_booking as b', function ($join) use ($supId) {
        //         $join->on('a.order_id', '=', 'b.order_id');
        //         if ($supId != null) {
        //             $join->where('b.mr_supplier_sup_id', '=', $supId);
        //         }
        //     })
        //     ->leftJoin('mr_cat_item as it', 'it.id', 'b.mr_cat_item_id')
        //     ->leftJoin('mr_supplier as su', 'su.sup_id', 'b.mr_supplier_sup_id')
        //     ->leftJoin('hr_unit as u', 'u.hr_unit_id', 'a.unit_id')
        //     ->leftJoin('mr_buyer as bu', 'bu.b_id', 'a.mr_buyer_b_id')
        //     ->when(!empty($team), function ($query, $orderId) {
        //         return $query->whereIn('a.order_id', $orderId);
        //     })
        //     ->groupBy('a.order_id')
        //     ->orderBy('a.order_delivery_date', 'ASC')
        //     ->get();

        /*select  a.order_code,c.sup_name ,d.item_name,a.order_delivery_date, b.garments_qty as req_qty
        from mr_order_entry a,
        mr_order_bom_costing_booking b,
        mr_supplier c,
        mr_cat_item d
        where a.order_id =b.order_id
        and b.mr_supplier_sup_id =c.sup_id
        and b.mr_cat_item_id=d.id
        order by  a.order_code*/

        // dd($unitId,$buyerId,$supId) ;
        // return $buyerId;

        $bookrequired = DB::table('mr_order_entry as a')
            ->select('a.unit_id',
                'a.mr_buyer_b_id',
                'b.mr_supplier_sup_id',
                'a.order_id',
                'b.id as mr_order_bom_costing_booking_id',
                'b.mr_material_category_mcat_id',
                'b.mr_cat_item_id',
                'a.order_code',
                'b.clr_id',
                'b.size',
                'b.mr_article_id',
                'b.precost_req_qty',
                'c.sup_name',
                'd.item_name',
                'a.order_delivery_date',
                'b.garments_qty as req_qty',
                'a.costing_status',
                's.stl_no',
                'sea.se_name'
                )
            ->leftJoin('mr_order_bom_costing_booking as b', 'a.order_id', 'b.order_id')
            ->leftJoin('mr_style as s', 'a.mr_style_stl_id', 's.stl_id')
            ->leftJoin('mr_season as sea', 'a.mr_season_se_id', 'sea.se_id')
            ->leftJoin('mr_supplier as c', 'b.mr_supplier_sup_id', 'c.sup_id')
            ->leftJoin('mr_cat_item as d', 'b.mr_cat_item_id', 'd.id')
            ->when($unitId != null, function ($x) use ($unitId) {
                return $x->where('a.unit_id', $unitId);
            })
        // ->where('a.mr_buyer_b_id',$buyerId)
        // ->where('b.mr_supplier_sup_id',$supId)
            ->when($buyerId != null, function ($y) use ($buyerId) {
                return $y->where('a.mr_buyer_b_id', $buyerId);
            })
            ->when($team_id != null, function ($y) use ($team_id) {
                return $y->where('a.mr_team_id', $team_id);
            })
            ->when($supId != null, function ($x) use ($supId) {
                return $x->where('b.mr_supplier_sup_id', $supId);
            })
            ->where([['b.garments_qty', '>', 0], ['a.costing_status', 1]])
            ->get();

        // dd($bookrequired);

        $booked = DB::table('mr_booking as a')
            ->select('b.unit_id', 'b.mr_buyer_b_id', 'a.mr_supplier_sup_id', 'a.order_id', 'a.mr_order_bom_costing_booking_id',
                'a.mr_cat_item_mcat_id', 'a.mr_cat_item_id',
                DB::raw('sum(booking_qty) as total_booked'))
            ->leftjoin('mr_order_entry as b', 'a.order_id', 'b.order_id')
            ->groupBy(['b.unit_id', 'b.mr_buyer_b_id', 'a.mr_supplier_sup_id', 'a.order_id', 'a.mr_order_bom_costing_booking_id',
                'a.mr_cat_item_mcat_id', 'a.mr_cat_item_id'])
            ->get()
            ->toArray();

        foreach ($bookrequired as $key => $b) {
            foreach ($booked as $key1 => $bs) {
                // dd($b,$bs);
                if ($b->mr_supplier_sup_id == $bs->mr_supplier_sup_id
                    && $b->mr_cat_item_id == $bs->mr_cat_item_id
                    && $b->unit_id == $bs->unit_id
                    && $b->mr_buyer_b_id == $bs->mr_buyer_b_id
                    && $b->order_id == $bs->order_id
                    && $b->mr_order_bom_costing_booking_id == $bs->mr_order_bom_costing_booking_id
                    && $b->mr_material_category_mcat_id == $bs->mr_cat_item_mcat_id
                ) {

                    $b->totalBook = $bs->total_booked;
                    $b->percentage = round(($bs->total_booked * 100) / (($b->precost_req_qty!=0 &&$b->precost_req_qty!=null)?$b->precost_req_qty:1), 2);
                    break;
                } else {
                    $b->totalBook = 0;
                    $b->percentage = 0;
                }
            }
        }

        // dd($bookrequired);

        // $orderListData = DB::table('mr_order_entry')->select([
        //     'order_id',
        //     'order_code',
        // ])
        //     ->when($unitId, function ($query, $unitId) {
        //         return $query->where('unit_id', $unitId);
        //     })
        //     ->when($buyerId, function ($query, $buyerId) {
        //         return $query->where('mr_buyer_b_id', $buyerId);
        //     })
        //     ->pluck('order_code', 'order_id')
        //     ->toArray();
        // $orderList = '<option value="">Select Order</option>';

        // foreach ($orderListData as $oId => $oOrder) {
        //     $orderList .= '<option value="' . $oId . '">';
        //     $orderList .= $oOrder;
        //     $orderList .= '</option>';
        // }

        // dd($buyerOrderList);

        // return response()->json($bookrequired);

        return view('merch.order_booking.order_po_booking.required_booking',
            compact('bookrequired', 'orderId'))->render();

        // return ['orderList' => $orderList, 'result' => view("merch.order_booking.order_po_booking.requrdbooking", compact('buyerOrderList','exOrderList','supId','orderId','bookrequired'))->render()];

        // return ['orderList' => $orderList, 'result' => view("merch.order_booking.order_po_booking.ajax_get_supplier_order", compact('buyerOrderList','exOrderList','supId','orderId'))->render()];

    }

    private function getPoOrderItemData($unitId,$mr_order_bom_costing_booking_ids,$buyerId,$supId)
    {
        $bookingdetails = DB::table('mr_order_entry as a')
            ->select('a.unit_id',
                'h.stl_description',
                'b.id as mr_order_bom_costing_booking_id',
                'b.mr_material_category_mcat_id',
                'g.clr_id',
                'b.mr_cat_item_id',
                'a.mr_buyer_b_id',
                'b.order_id',
                'f.id as art_id',
                'b.mr_supplier_sup_id',
                'a.order_id',
                'a.order_code',
                'e.mcat_name',
                'c.sup_name',
                'd.item_name',
                'd.id as item_id',
                'b.size',
                'g.clr_name',
                'f.art_name',
                'f.composition',
                'f.construction',
                'b.uom',
                'b.bom_term',
                'b.precost_unit_price',
                'b.garments_qty as req_qty',
                'b.precost_req_qty',
                'b.pertotal as unit_price',
                'b.tex_count',
                DB::raw('round(b.pertotal*b.precost_req_qty,4) as Total_Price'),
                'a.order_delivery_date'

                )
            ->leftJoin('mr_order_bom_costing_booking as b', 'a.order_id', 'b.order_id')
            ->leftJoin('mr_supplier as c', 'b.mr_supplier_sup_id', 'c.sup_id')
            ->leftJoin('mr_cat_item as d', 'b.mr_cat_item_id', 'd.id')
            ->leftJoin('mr_material_category as e', 'b.mr_material_category_mcat_id', 'e.mcat_id')
            ->leftJoin('mr_article as f', 'b.mr_article_id', 'f.id')
            ->leftJoin('mr_material_color as g', 'b.clr_id', 'g.clr_id')
            ->leftJoin('mr_style as h', 'a.mr_style_stl_id', 'h.stl_id')
            ->where('a.unit_id', $unitId)
            ->where('a.mr_buyer_b_id', $buyerId)
            ->where('b.mr_supplier_sup_id', $supId)
            ->whereIn('b.id', $mr_order_bom_costing_booking_ids)
            ->get();

        $booked = DB::table('mr_booking as a')
            ->select('b.unit_id', 'b.mr_buyer_b_id', 'a.mr_supplier_sup_id', 'a.order_id', 'a.mr_order_bom_costing_booking_id',
                'a.mr_cat_item_mcat_id', 'a.mr_cat_item_id',
                DB::raw('sum(booking_qty) as total_booked'))
            ->leftjoin('mr_order_entry as b', 'a.order_id', 'b.order_id')
            ->whereIn('a.mr_order_bom_costing_booking_id', $bookingdetails->pluck('mr_order_bom_costing_booking_id'))
            ->groupBy(['b.unit_id', 'b.mr_buyer_b_id', 'a.mr_supplier_sup_id', 'a.order_id', 'a.mr_order_bom_costing_booking_id',
                'a.mr_cat_item_mcat_id', 'a.mr_cat_item_id'])
            ->get()
            ->toArray();

        foreach ($bookingdetails as $key => $b) {
            foreach ($booked as $key1 => $bs) {
                if ($b->mr_supplier_sup_id == $bs->mr_supplier_sup_id
                    && $b->mr_cat_item_id == $bs->mr_cat_item_id
                    && $b->unit_id == $bs->unit_id
                    && $b->mr_buyer_b_id == $bs->mr_buyer_b_id
                    && $b->order_id == $bs->order_id
                    && $b->mr_order_bom_costing_booking_id == $bs->mr_order_bom_costing_booking_id
                    && $b->mr_material_category_mcat_id == $bs->mr_cat_item_mcat_id
                ) {
                    $b->precost_req_qty =((double)$b->precost_req_qty)-((double)$bs->total_booked);
                    break;
                }
            }
        }

        return $bookingdetails;
    }

    public function getPoOrderItem2(Request $request)
    {

        $unitId = $request->unit_id;
        $mr_order_bom_costing_booking_ids = $request->mr_order_bom_costing_booking_ids;
        $buyerId = $request->buyer_id;
        $supId = $request->sup_id;
        $maincategoryIds = $request->maincategory_ids;
        $itemIds = $request->item_ids;
        $articalIds = $request->articalIds;
        $colorIds = $request->colorIds;
        $SizeIds = $request->SizeIds;
        $requiredqtyIds = $request->requiredqtyIds;


        $bookingdetails = $this->getPoOrderItemData($unitId,$mr_order_bom_costing_booking_ids,$buyerId,$supId);
        $bookingdetails = $bookingdetails->groupBy('item_name','art_id','clr_id','size','tex_count');
        return view('merch.order_booking.order_po_booking.booking_details',
            compact('bookingdetails'))->render();

    }


    public function getPoOrderItem3(Request $request)
    {
        $unitId = $request->unit_id;
        $mr_order_bom_costing_booking_ids = explode('-',$request->orderBomCostingIds);
        $buyerId = $request->buyer_id;
        $supId = $request->sup_id;

        $bookingdetails = $this->getPoOrderItemData($unitId,$mr_order_bom_costing_booking_ids,$buyerId,$supId);
        $data['html']=view('merch.order_booking.order_po_booking.multiple_booking_details',
        compact('bookingdetails'))->render();
        $data['title']=$bookingdetails->first()->sup_name.' ('.$bookingdetails->first()->item_name.')';
        return $data;

    }

    public function showForm()
    {
        try {

            $unitList = collect(unit_by_id())->pluck('hr_unit_name', 'hr_unit_id');

            // dd($unitList);

            $buyer_permissions = auth()->user()->buyer_permissions;
            $suppliers = supplier_by_id();

            $buyerOrderList = DB::table('mr_order_entry as a')
                ->select([
                    'bu.b_name',
                    'bu.b_id',
                ])
                ->whereIn('a.mr_buyer_b_id', explode(',', $buyer_permissions))
                ->join('mr_buyer as bu', 'bu.b_id', 'a.mr_buyer_b_id')
                ->groupBy('bu.b_id')
                ->pluck('bu.b_name', 'bu.b_id')->toArray();

            // dd($buyerOrderList);

            $orderBomCostingBookingList = OrderBomCostingBooking::
                with('supplier')
                ->select([
                    'mr_supplier_sup_id',
                    'order_id',
                    'po_no',
                ])
                ->groupBy('mr_supplier_sup_id')->get();

            // dd ($orderBomCostingBookingList);

            $supplierList = [];
            foreach ($orderBomCostingBookingList as $single) {
                // dd($single->supplier);
                if ($single->supplier != null) {
                    $supplierList[$single->mr_supplier_sup_id] = $single->supplier->sup_name;
                }
            }

            // dd($supplierList);

            $orderList = DB::table('mr_order_entry as a')
                ->whereNotIn('a.order_status', ['Completed', 'Inactive'])
                ->pluck('order_code', 'order_id')->toArray();

            $poBookingList = PoBooking::pluck('booking_ref_no', 'id')->toArray();
            $teams = auth()->user()->user_team;
            return view("merch.order_booking.order_po_booking.order_po_booking_form", compact('supplierList', 'unitList', 'poBookingList', 'buyerOrderList', 'orderList', 'teams', 'suppliers'));
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    //get Supplier list as par buyer

    public function getSupplier($id)
    {
        // dd($id);

        $data['status'] = 'error';
        try {
            $supplier = DB::table('mr_order_bom_costing_booking as a')
                ->select('a.mr_supplier_sup_id', 'c.sup_name')
                ->distinct('a.mr_supplier_sup_id')
                ->join('mr_style as b', 'a.mr_style_stl_id', 'b.stl_id')
                ->join('mr_supplier as c', 'a.mr_supplier_sup_id', 'c.sup_id')
                ->where('b.mr_buyer_b_id', $id)
                ->get();
            // dd($supplier);
            $data['status'] = 'success';
            $data['value'] = $supplier;
            return response()->json($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return $data;
        }
    }

    // for generate uniqe referance number for po booking table
    //
    public function encode($string)
    {
        $ans = array();
        $string = str_split($string);
        #go through every character, changing it to its ASCII value
        for ($i = 0; $i < count($string); $i++) {
            #ord turns a character into its ASCII values
            $ascii = (string) ord($string[$i]);
            #make sure it's 3 characters long
            if (strlen($ascii) < 1) {
                $ascii = '0' . $ascii;
            }

            $ans[] = $ascii;
        }
        #turn it into a string
        return implode('', $ans);
    }

    // Booking store
    public function store(Request $request)
    {

        DB::beginTransaction();
        try {
            $bookingdetails = $this->getPoOrderItemData($request->unit_id,$request->bom_cost_id,$request->mr_buyer_b_id,$request->mr_supplier_sup_id);
            $randOrder = rand(0, 10000);

            $total_booking_qty = 0.00;
            foreach ($request->bookqty as $book_qty) {
                $total_booking_qty += $book_qty;
            }
            $booking_master = DB::table('mr_booking_masters')
                ->insert([
                    'mr_booking_id' => $randOrder . $request->mr_supplier_sup_id,
                    'mr_buyer_b_id' => $request->mr_buyer_b_id,
                    'unit_id' => $request->unit_id,
                    'mr_supplier_sup_id' => $request->mr_supplier_sup_id,
                    'delivery_date' => $request->delivery_date,
                    'mr_team_id' => $request->mr_team_id,
                    'total_booking_qty' => $total_booking_qty,
                    'created_by' => auth()->user()->id,
                ]);

            foreach($bookingdetails as $bookingdetail){
                if(isset($request->bookqty[$bookingdetail->mr_order_bom_costing_booking_id]) && $request->bookqty[$bookingdetail->mr_order_bom_costing_booking_id]!='0'){
                    $bookingID = $randOrder . $request->mr_supplier_sup_id;

                    $insert = DB::table('mr_booking')
                        ->insert([
                            'mr_booking_id' => $bookingID,
                            'mr_order_bom_costing_booking_id' => $bookingdetail->mr_order_bom_costing_booking_id,
                            'mr_cat_item_id' => $bookingdetail->item_id,
                            'mr_cat_item_mcat_id' => $bookingdetail->mr_material_category_mcat_id,
                            'mr_material_color_id' => $bookingdetail->clr_id,
                            'size' => $bookingdetail->size,
                            'qty' => $bookingdetail->req_qty,
                            'req_qty' => $bookingdetail->precost_req_qty,
                            'booking_qty' => $request->bookqty[$bookingdetail->mr_order_bom_costing_booking_id],
                            // 'booking_value' => $request->booking_total_Price[$i],
                            'mr_supplier_sup_id' => $request->mr_supplier_sup_id,
                            'delivery_date' => $request->delivery_date,
                            'order_id' => $bookingdetail->order_id,
                            // 'booking_unit_price'=>$request->bookunitprice[$i],
                            'currency' => $request->currencies[$bookingdetail->mr_order_bom_costing_booking_id],
                            'art_id' => $bookingdetail->art_id,
                            'created_by' => auth()->user()->id,
                        ]);
                    $order_booking = DB::table('mr_booking')->where('order_id', $bookingdetail->order_id)->get();

                    if (!$order_booking->isEmpty()) {
                        $booking_qty = collect($order_booking)->sum('booking_qty');
                        $data = [
                            ['action_key' => 'Order Quantity', 'action_value' => (float) $order_booking[0]->qty],
                            ['action_key' => 'Booking Quantity', 'action_value' => (float) $booking_qty],
                        ];

                        $tna_action = MrTnaAction::where([
                            'tna_action_id' => $bookingdetail->order_id, 'tna_action_type' => 2, 'mr_tna_library_id' => 4,
                        ])->first();

                        if ($tna_action) {
                            $tna_action->update([
                                'tna_action_date' => date('Y-m-d'),
                                'data' => json_encode($data),
                                'status' => 1,
                                'updated_by' => auth()->user()->id,
                                'updated_at' => date('Y-m-d H:i:s'),
                            ]);
                        }
                    }

                }
            }

            DB::commit();

            $data = $this->bookingReportData($randOrder . $request->mr_supplier_sup_id);

            $data['filename'] = 'sales-contract-' . $randOrder . $request->mr_supplier_sup_id . '.pdf';

            $data['folder_name'] = date('d-m-Y');
            $old_file = public_path('/assets/files/order-booking/' . date("d-m-Y", strtotime(date('Y-m-d') . " -1 day")));
            if (File::exists($old_file)) {
                File::deleteDirectory($old_file);
            }
            // dd($data);
            $data['path'] = public_path('/assets/files/order-booking/' . $data['folder_name']);
            if (!File::exists($data['path'])) {

                File::makeDirectory($data['path'], 0777, true);
            }
            PDF::loadView('merch.order_booking.order_booking_pdf', compact('data'))->save($data['path'] . '/' . $data['filename']);
            $data['email'] = DB::table('mr_supplier')->where('sup_id', $request->mr_supplier_sup_id)->pluck('sup_email')->first();
            $data['subject'] = 'Order Booking - ' . $randOrder . $request->mr_supplier_sup_id;
            $data['body'] = 'This is to inform you that a new Order Booking No. <b>"' . $randOrder . $request->mr_supplier_sup_id . '"</b> file is attached.';

            if ($data['email']) {
                EmailBookingReport::dispatch($data);
            }
            $response['status']='success';
            $response['message']='Successfully Saved';

            return $response;
        } catch (\Exception $e) {
            DB::rollBack();
            $bug = $e->getMessage();
            $response['status']='error';
            $response['message']=$bug;

            return $response;
        }
    }

    public function testPdf()
    {

        $data = $this->bookingReportData('197952');
        // dd($data);
        // dd($data['bookingDetails'][0]->hr_unit_name);
        return $pdf = PDF::loadView('merch.order_booking.order_booking_pdf', compact('data'))->download('invoice.pdf');
    }

    public function oneClickOrderWiseBookingForm($order, $boms, $colors, $sizes, $care_label, $filter, $poSizeQtyList, $poSizeQtyListC, $poSizeQtyListS, $poList, $itemUnique, $catCount, $poSizeQtyListN, $poSizeQtyListCN, $poSizeQtyListSN, $poBookingId, $poColorQtyList, $poColorQtyListC, $poColorQtyListN, $poColorQtyListCN)
    {

        $request = [];
        $request['mr_po_booking_id'] = $poBookingId;
        foreach ($itemUnique as $item) {
            $itemIndex = 0;
            foreach ($boms as $bom) {
                if ($bom->item_name == $item) {
                    $ptotal = ($bom->consumption * $bom->extra_percent) / 100;
                    $total = $ptotal + $bom->consumption;
                    if ($bom->po_pos_cid != null) {
                        $color_ids = [];
                        $color_ids = array_keys($poSizeQtyListC[$bom->po_no]);
                    }
                    if ($bom->depends_on == 1) {
                        foreach ($colors as $color) {
                            if ($bom->po_pos_cid != null) {
                                if (in_array($color->clr_id, $color_ids)) {
                                    $posSubTotalQty = 0;
                                    if (isset($poColorQtyList[$bom->po_pos_cid])) {
                                        foreach ($poColorQtyList[$bom->po_pos_cid] as $poSizeQtyListSingle) {
                                            $posSubTotalQty += array_sum($poSizeQtyListSingle);
                                        }
                                    }
                                }
                            } else {
                                $posSubTotalQty = 0;
                                if (isset($poColorQtyListCN[$bom->order_id])) {
                                    foreach ($poColorQtyListCN[$bom->order_id][$color->clr_id] as $poSizeQtyListSingle) {
                                        $posSubTotalQty += $poSizeQtyListSingle;
                                    }
                                }
                            }

                            // {{-- 0 check remaining --}}
                            $posSubTotalQtyData = Custom::getOrderBookingReQtyColor($bom->id, $bom->item_id, $color->clr_id);
                            $posSubTotalQtyRemainCheck = '';
                            if (!empty($posSubTotalQtyData)) {
                                $posSubTotalQtyRemainCheck = $posSubTotalQtyData['reqQty']->req_qty - $posSubTotalQtyData['bookingQty'];
                                $posSubTotalQtyRemainCheck = Custom::fixedNumber($posSubTotalQtyRemainCheck, 2, true);
                            }
                            if (is_numeric($posSubTotalQtyRemainCheck)) {
                                $posSubTotalQtyRemainCheck = (int) $posSubTotalQtyRemainCheck <= 0 ? 0 : $posSubTotalQtyRemainCheck;
                            } else {
                                $posSubTotalQtyRemainCheck = (int) $posSubTotalQty <= 0 ? 0 : $posSubTotalQty;
                            }
                            // {{-- 0 check --}}
                            if ($posSubTotalQtyRemainCheck != 0) {
                                $request['mr_order_bom_costing_booking_id'][$bom->id] = $bom->id;
                                $request['mr_order_entry_order_id'][$bom->order_id][$bom->item_id][$bom->id] = $bom->depends_on;
                                $request['mr_cat_item_id'][$bom->id][$bom->order_id][$bom->item_id] = $bom->item_id;
                                $request['mr_cat_item_mcat_id'][$bom->id][$bom->order_id][$bom->item_id] = $bom->mcat_id;

                                if ($bom->po_pos_cid != null) {
                                    if (in_array($color->clr_id, $color_ids)) {
                                        $request['mr_material_color_clr_id'][$bom->id][$bom->order_id][$bom->item_id][$color->clr_id] = $color->clr_id;
                                    }
                                } else {
                                    $request['mr_material_color_clr_id'][$bom->id][$bom->order_id][$bom->item_id][$color->clr_id] = $color->clr_id;
                                }

                                // total qty ========
                                $posSubTotalQty = Custom::fixedNumber($posSubTotalQty, 2, true);
                                $request['qty'][$bom->id][$bom->order_id][$bom->item_id][$color->clr_id] = $posSubTotalQty;

                                // total required qty ========
                                $posSubTotalQtyData = Custom::getOrderBookingReQtyColor($bom->id, $bom->item_id, $color->clr_id);
                                $posSubTotalQtyRemain = '';
                                if (!empty($posSubTotalQtyData)) {
                                    $posSubTotalQtyRemain = $posSubTotalQtyData['reqQty']->req_qty - $posSubTotalQtyData['bookingQty'];
                                    $posSubTotalQtyRemain = Custom::fixedNumber($posSubTotalQtyRemain, 2, true);

                                    $posSubTotalQty = $posSubTotalQtyData['reqQty']->req_qty;
                                    $posSubTotalQty = Custom::fixedNumber($posSubTotalQty, 2, true);
                                } else {
                                    $posSubTotalQty = Custom::fixedNumber(($posSubTotalQty * $total), 2, true);
                                }
                                $request['req_qty'][$bom->id][$bom->order_id][$bom->item_id][$color->clr_id] = $posSubTotalQty;

                                // total booking qty ========
                                $posSubTotalQty = Custom::getOrderBookingQtyColor($poBookingId, $bom->id, $bom->item_id, $color->clr_id);
                                $posSubTotalQtyDataZero = 1;
                                if (gettype($posSubTotalQty) == 'double') {
                                    if ((int) $posSubTotalQty == 0) {
                                        $posSubTotalQtyDataZero = 0;
                                    }
                                }
                                if (empty($posSubTotalQty) && $posSubTotalQtyDataZero == 1) {
                                    $posSubTotalQty = 0;
                                    if ($bom->po_pos_cid != null) {
                                        if (isset($poSizeQtyList[$bom->po_pos_cid])) {
                                            foreach ($poSizeQtyList[$bom->po_pos_cid] as $poSizeQtyListSingle) {
                                                foreach ($poSizeQtyListSingle as $poSizeQtyListSingleS) {
                                                    $posSubTotalQty += array_sum($poSizeQtyListSingleS);
                                                }
                                            }
                                        }
                                    } else {
                                        if (isset($poSizeQtyListCN[$bom->order_id])) {
                                            foreach ($poSizeQtyListCN[$bom->order_id][$color->clr_id] as $poSizeQtyListSingle) {
                                                $posSubTotalQty += array_sum($poSizeQtyListSingle);
                                            }
                                        }
                                    }
                                    $posSubTotalQty = $posSubTotalQty * $total;
                                }
                                // check remaining
                                if (gettype($posSubTotalQtyRemain) == 'double') {
                                    if ((int) $posSubTotalQtyRemain == 0) {
                                        $posSubTotalQty = 0;
                                    } else {
                                        $posSubTotalQty = $posSubTotalQtyRemain;
                                    }
                                }
                                $posSubTotalQty = Custom::fixedNumber($posSubTotalQty, 2, true);
                                $request['booking_qty'][$bom->id][$bom->order_id][$bom->item_id][$color->clr_id] = $posSubTotalQty;

                                // total value ========
                                $posSubTotalQty = Custom::getOrderBookingValueQtyColor($poBookingId, $bom->id, $bom->item_id, $color->clr_id);
                                $posSubTotalQtyDataZero = 1;
                                if (gettype($posSubTotalQty) == 'double') {
                                    if ((int) $posSubTotalQty == 0) {
                                        $posSubTotalQtyDataZero = 0;
                                    }
                                }
                                if (empty($posSubTotalQty) && $posSubTotalQtyDataZero == 1) {
                                    $posSubTotalQty = 0;
                                    if ($bom->po_pos_cid != null) {
                                        if (isset($poSizeQtyList[$bom->po_pos_cid])) {
                                            foreach ($poSizeQtyList[$bom->po_pos_cid] as $poSizeQtyListSingle) {
                                                foreach ($poSizeQtyListSingle as $poSizeQtyListSingleS) {
                                                    $posSubTotalQty += array_sum($poSizeQtyListSingleS);
                                                }
                                            }
                                        }
                                    } else {
                                        if (isset($poSizeQtyListCN[$bom->order_id])) {
                                            foreach ($poSizeQtyListCN[$bom->order_id][$color->clr_id] as $poSizeQtyListSingle) {
                                                $posSubTotalQty += array_sum($poSizeQtyListSingle);
                                            }
                                        }
                                    }
                                    $posSubTotalQty = ($posSubTotalQty * $total) * $bom->precost_unit_price;
                                }
                                // check remaining
                                if (gettype($posSubTotalQtyRemain) == 'double') {
                                    if ((int) $posSubTotalQtyRemain == 0) {
                                        $posSubTotalQty = 0;
                                    } else {
                                        $posSubTotalQty = ($posSubTotalQtyRemain * $total) * $bom->precost_unit_price;
                                    }
                                }
                                $posSubTotalQty = Custom::fixedNumber($posSubTotalQty);
                                $request['value'][$bom->id][$bom->order_id][$bom->item_id][$color->clr_id] = $posSubTotalQty;
                            }
                        }
                    } elseif ($bom->depends_on == 2) {
                        foreach ($sizes as $size) {
                            $poSizeQty = 0;
                            if ($bom->po_po_id != null) {

                                if (isset($poSizeQtyListS[$bom->po_po_id])) {
                                    if (isset($poSizeQtyListS[$bom->po_po_id][$size->id])) {
                                        $poSizeQty = array_sum($poSizeQtyListS[$bom->po_po_id][$size->id]);
                                    }
                                }
                            } else {
                                if (isset($poSizeQtyListSN[$bom->order_id])) {
                                    if (isset($poSizeQtyListSN[$bom->order_id][$size->id])) {
                                        foreach ($poSizeQtyListSN[$bom->order_id][$size->id] as $eachPoSizeQty) {
                                            $poSizeQty += array_sum($eachPoSizeQty);
                                        }
                                    }
                                }
                            }

                            // {{-- 0 check remaining --}}
                            $poSizeQtyData = Custom::getOrderBookingReQtySize($bom->id, $bom->item_id, $size->id);
                            $posSizeRemainCheck = '';
                            if (!empty($poSizeQtyData)) {
                                $posSizeRemainCheck = $poSizeQtyData['reqQty']->req_qty - $poSizeQtyData['bookingQty'];
                                $posSizeRemainCheck = Custom::fixedNumber($posSizeRemainCheck, 2, true);
                            }
                            if (is_numeric($posSizeRemainCheck)) {
                                $posSizeRemainCheck = (int) $posSizeRemainCheck <= 0 ? 0 : $posSizeRemainCheck;
                            } else {
                                $posSizeRemainCheck = (int) $poSizeQty <= 0 ? 0 : $poSizeQty;
                            }
                            // {{-- 0 check --}}
                            if ($posSizeRemainCheck != 0) {
                                $request['mr_order_bom_costing_booking_id'][$bom->id] = $bom->id;
                                $request['mr_order_entry_order_id'][$bom->order_id][$bom->item_id][$bom->id] = $bom->depends_on;
                                $request['mr_cat_item_id'][$bom->id][$bom->order_id][$bom->item_id] = $bom->item_id;
                                $request['mr_cat_item_mcat_id'][$bom->id][$bom->order_id][$bom->item_id] = $bom->mcat_id;

                                // size ========
                                $request['size'][$bom->id][$bom->order_id][$bom->item_id][$size->id] = $size->mr_product_pallete_name;

                                // total qty ========
                                $poSizeQty = Custom::fixedNumber($poSizeQty, 2, true);
                                $request['qty'][$bom->id][$bom->order_id][$bom->item_id][$size->id] = $poSizeQty;

                                // total required qty ========
                                $poSizeQtyData = Custom::getOrderBookingReQtySize($bom->id, $bom->item_id, $size->id);
                                $posSizeRemain = '';
                                if (!empty($poSizeQtyData)) {
                                    $poSizeQty = $poSizeQtyData['reqQty']->req_qty;
                                    $poSizeQty = Custom::fixedNumber($poSizeQty, 2, true);

                                    $posSizeRemain = $poSizeQtyData['reqQty']->req_qty - $poSizeQtyData['bookingQty'];
                                    $posSizeRemain = Custom::fixedNumber($posSizeRemain, 2, true);
                                } else {
                                    $poSizeQty = Custom::fixedNumber(($poSizeQty * $total), 2, true);
                                }
                                $request['req_qty'][$bom->id][$bom->order_id][$bom->item_id][$size->id] = $poSizeQty;

                                // total booking qty ========
                                $poSizeQty = Custom::getOrderBookingQtySize($poBookingId, $bom->id, $bom->item_id, $size->id);
                                $poSizeQtyDataZero = 1;
                                if (gettype($poSizeQty) == 'double') {
                                    if ((int) $poSizeQty == 0) {
                                        $poSizeQtyDataZero = 0;
                                    }
                                }
                                if (empty($poSizeQty) && $poSizeQtyDataZero == 1) {
                                    $poSizeQty = 0;
                                    if ($bom->po_po_id != null) {
                                        if (isset($poSizeQtyListS[$bom->po_po_id])) {
                                            if (isset($poSizeQtyListS[$bom->po_po_id][$size->id])) {
                                                $poSizeQty = array_sum($poSizeQtyListS[$bom->po_po_id][$size->id]);
                                            }
                                        }
                                    } else {
                                        if (isset($poSizeQtyListSN[$bom->order_id])) {
                                            if (isset($poSizeQtyListSN[$bom->order_id][$size->id])) {
                                                foreach ($poSizeQtyListSN[$bom->order_id][$size->id] as $eachPoSizeQty) {
                                                    $poSizeQty += array_sum($eachPoSizeQty);
                                                }
                                            }
                                        }
                                    }
                                    $poSizeQty = $poSizeQty * $total;
                                }
                                // check remaining
                                if (gettype($posSizeRemain) == 'double') {
                                    if ((int) $posSizeRemain == 0) {
                                        $poSizeQty = 0;
                                    } else {
                                        $poSizeQty = $posSizeRemain;
                                    }
                                }
                                $poSizeQty = Custom::fixedNumber($poSizeQty, 2, true);
                                $request['booking_qty'][$bom->id][$bom->order_id][$bom->item_id][$size->id] = $poSizeQty;

                                // total value ========
                                $poSizeQty = Custom::getOrderBookingValueQtySize($poBookingId, $bom->id, $bom->item_id, $size->id);
                                $poSizeQtyDataZero = 1;
                                if (gettype($poSizeQty) == 'double') {
                                    if ((int) $poSizeQty == 0) {
                                        $poSizeQtyDataZero = 0;
                                    }
                                }
                                if (empty($poSizeQty) && $poSizeQtyDataZero == 1) {
                                    $poSizeQty = 0;
                                    if ($bom->po_po_id != null) {
                                        if (isset($poSizeQtyListS[$bom->po_po_id])) {
                                            if (isset($poSizeQtyListS[$bom->po_po_id][$size->id])) {
                                                $poSizeQty = array_sum($poSizeQtyListS[$bom->po_po_id][$size->id]);
                                            }
                                        }
                                    } else {
                                        if (isset($poSizeQtyListSN[$bom->order_id])) {
                                            if (isset($poSizeQtyListSN[$bom->order_id][$size->id])) {
                                                foreach ($poSizeQtyListSN[$bom->order_id][$size->id] as $eachPoSizeQty) {
                                                    $poSizeQty += array_sum($eachPoSizeQty);
                                                }
                                            }
                                        }
                                    }
                                    $poSizeQty = ($poSizeQty * $total) * $bom->precost_unit_price;
                                }
                                // check remaining
                                if (gettype($posSizeRemain) == 'double') {
                                    if ((int) $posSizeRemain == 0) {
                                        $poSizeQty = 0;
                                    } else {
                                        $poSizeQty = ($posSizeRemain * $total) * $bom->precost_unit_price;
                                    }
                                }
                                $poSizeQty = Custom::fixedNumber($poSizeQty);
                                $request['value'][$bom->id][$bom->order_id][$bom->item_id][$size->id] = $poSizeQty;
                            }
                        }
                    } elseif ($bom->depends_on == 3) {
                        foreach ($care_label as $color) {
                            if ($bom->po_pos_cid != null) {
                                if (in_array($color->clr_id, $color_ids)) {
                                    $posSubTotalQtyCS = 0;
                                    if (isset($poSizeQtyListC[$bom->po_no][$color->clr_id])) {
                                        foreach ($poSizeQtyListC[$bom->po_no][$color->clr_id] as $clrId => $pos_value) {
                                            foreach ($pos_value as $sizId => $pos_clr_value) {
                                                if (isset($pos_clr_value[$color->product_size_id])) {
                                                    $posSubTotalQtyCS += $pos_clr_value[$color->product_size_id];
                                                }
                                            }
                                        }
                                    }
                                }
                            } else {
                                $posSubTotalQtyCS = 0;
                                if (isset($poSizeQtyListCN[$bom->order_id][$color->clr_id])) {
                                    if (isset($poSizeQtyListCN[$bom->order_id][$color->clr_id][$color->product_size_id])) {
                                        $posSubTotalQtyCS = array_sum($poSizeQtyListCN[$bom->order_id][$color->clr_id][$color->product_size_id]);
                                    }
                                }
                            }

                            // {{-- 0 check remaining --}}
                            $posSubTotalQtyCSData = Custom::getOrderBookingReQtyColorSize($bom->id, $bom->item_id, $color->clr_id, $color->product_size_id);
                            $posCSRemainCheck = '';
                            if (!empty($posSubTotalQtyCSData)) {
                                $posCSRemainCheck = $posSubTotalQtyCSData['reqQty']->req_qty - $posSubTotalQtyCSData['bookingQty'];
                                $posCSRemainCheck = Custom::fixedNumber($posCSRemainCheck, 2, true);
                            }
                            if (is_numeric($posCSRemainCheck)) {
                                $posCSRemainCheck = (int) $posCSRemainCheck <= 0 ? 0 : $posCSRemainCheck;
                            } else {
                                $posCSRemainCheck = (int) $posSubTotalQtyCS <= 0 ? 0 : $posSubTotalQtyCS;
                            }
                            // {{-- 0 check --}}
                            if ($posSubTotalQtyCS != 0) {
                                $request['mr_order_bom_costing_booking_id'][$bom->id] = $bom->id;
                                $request['mr_order_entry_order_id'][$bom->order_id][$bom->item_id][$bom->id] = $bom->depends_on;
                                $request['mr_cat_item_id'][$bom->id][$bom->order_id][$bom->item_id] = $bom->item_id;
                                $request['mr_cat_item_mcat_id'][$bom->id][$bom->order_id][$bom->item_id] = $bom->mcat_id;

                                // color =====
                                if ($bom->po_pos_cid != null) {
                                    if (in_array($color->clr_id, $color_ids)) {
                                        $request['mr_material_color_clr_id'][$bom->id][$bom->order_id][$bom->item_id][$color->clr_id] = $color->clr_id;
                                    }
                                } else {
                                    $request['mr_material_color_clr_id'][$bom->id][$bom->order_id][$bom->item_id][$color->clr_id] = $color->clr_id;
                                }
                                // size =====
                                if ($bom->po_pos_cid != null) {
                                    if (in_array($color->clr_id, $color_ids)) {
                                        $request['size'][$bom->id][$bom->order_id][$bom->item_id][$color->clr_id][$color->product_size_id] = $color->mr_product_pallete_name;
                                    }
                                } else {
                                    $request['size'][$bom->id][$bom->order_id][$bom->item_id][$color->clr_id][$color->product_size_id] = $color->mr_product_pallete_name;
                                }

                                // total qty =====
                                $posSubTotalQtyCS = Custom::fixedNumber($posSubTotalQtyCS, 2, true);
                                $request['qty'][$bom->id][$bom->order_id][$bom->item_id][$color->clr_id][$color->product_size_id] = $posSubTotalQtyCS;

                                // total required qty =====
                                $posSubTotalQtyCSData = Custom::getOrderBookingReQtyColorSize($bom->id, $bom->item_id, $color->clr_id, $color->product_size_id);
                                $posCSRemain = '';
                                if (!empty($posSubTotalQtyCSData)) {
                                    $posSubTotalQtyCS = $posSubTotalQtyCSData['reqQty']->req_qty;
                                    $posSubTotalQtyCS = Custom::fixedNumber($posSubTotalQtyCS, 2, true);

                                    $posCSRemain = $posSubTotalQtyCSData['reqQty']->req_qty - $posSubTotalQtyCSData['bookingQty'];
                                    $posCSRemain = Custom::fixedNumber($posCSRemain, 2, true);
                                } else {
                                    $posSubTotalQtyCS = Custom::fixedNumber(($posSubTotalQtyCS * $total), 2, true);
                                }
                                $request['req_qty'][$bom->id][$bom->order_id][$bom->item_id][$color->clr_id][$color->product_size_id] = $posSubTotalQtyCS;

                                // total booking qty =====
                                $posSubTotalQtyCS = Custom::getOrderBookingQtyColorSize($poBookingId, $bom->id, $bom->item_id, $color->clr_id, $color->product_size_id);
                                $posSubTotalQtyCSDataZero = 1;
                                if (gettype($posSubTotalQtyCS) == 'double') {
                                    if ((int) $posSubTotalQtyCS == 0) {
                                        $posSubTotalQtyCSDataZero = 0;
                                    }
                                }
                                if (empty($posSubTotalQtyCS) && $posSubTotalQtyCSDataZero == 1) {
                                    $posSubTotalQtyCS = 0;
                                    if ($bom->po_pos_cid != null) {
                                        if (isset($poSizeQtyListC[$bom->po_no][$color->clr_id])) {
                                            foreach ($poSizeQtyListC[$bom->po_no][$color->clr_id] as $clrId => $pos_value) {
                                                foreach ($pos_value as $sizId => $pos_clr_value) {
                                                    if (isset($pos_clr_value[$color->product_size_id])) {
                                                        $posSubTotalQtyCS += $pos_clr_value[$color->product_size_id];
                                                    }
                                                }
                                            }
                                        }
                                    } else {
                                        if (isset($poSizeQtyListCN[$bom->order_id][$color->clr_id])) {
                                            if (isset($poSizeQtyListCN[$bom->order_id][$color->clr_id][$color->product_size_id])) {
                                                $posSubTotalQtyCS = array_sum($poSizeQtyListCN[$bom->order_id][$color->clr_id][$color->product_size_id]);
                                            }
                                        }
                                    }
                                    $posSubTotalQtyCS = $posSubTotalQtyCS * $total;
                                }
                                // check remaining
                                if (gettype($posCSRemain) == 'double') {
                                    if ((int) $posCSRemain == 0) {
                                        $posSubTotalQtyCS = 0;
                                    } else {
                                        $posSubTotalQtyCS = $posCSRemain;
                                    }
                                }
                                $posSubTotalQtyCS = Custom::fixedNumber($posSubTotalQtyCS, 2, true);
                                $request['booking_qty'][$bom->id][$bom->order_id][$bom->item_id][$color->clr_id][$color->product_size_id] = $posSubTotalQtyCS;

                                // total value =====
                                $posSubTotalQtyCS = Custom::getOrderBookingValueQtyColorSize($poBookingId, $bom->id, $bom->item_id, $color->clr_id, $color->product_size_id);
                                $posSubTotalQtyCSDataZero = 1;
                                if (gettype($posSubTotalQtyCS) == 'double') {
                                    if ((int) $posSubTotalQtyCS == 0) {
                                        $posSubTotalQtyCSDataZero = 0;
                                    }
                                }
                                if (empty($posSubTotalQtyCS) && $posSubTotalQtyCSDataZero == 1) {
                                    $posSubTotalQtyCS = 0;
                                    if ($bom->po_pos_cid != null) {
                                        if (isset($poSizeQtyListC[$bom->po_no][$color->clr_id])) {
                                            foreach ($poSizeQtyListC[$bom->po_no][$color->clr_id] as $clrId => $pos_value) {
                                                foreach ($pos_value as $sizId => $pos_clr_value) {
                                                    if (isset($pos_clr_value[$color->product_size_id])) {
                                                        $posSubTotalQtyCS += $pos_clr_value[$color->product_size_id];
                                                    }
                                                }
                                            }
                                        }
                                    } else {
                                        if (isset($poSizeQtyListCN[$bom->order_id][$color->clr_id])) {
                                            if (isset($poSizeQtyListCN[$bom->order_id][$color->clr_id][$color->product_size_id])) {
                                                $posSubTotalQtyCS = array_sum($poSizeQtyListCN[$bom->order_id][$color->clr_id][$color->product_size_id]);
                                            }
                                        }
                                    }
                                    $posSubTotalQtyCS = ($posSubTotalQtyCS * $total) * $bom->precost_unit_price;
                                }
                                // check remaining
                                if (gettype($posCSRemain) == 'double') {
                                    if ((int) $posCSRemain == 0) {
                                        $posSubTotalQtyCS = 0;
                                    } else {
                                        $posSubTotalQtyCS = ($posCSRemain * $total) * $bom->precost_unit_price;
                                    }
                                }
                                $posSubTotalQtyCS = Custom::fixedNumber($posSubTotalQtyCS);
                                $request['value'][$bom->id][$bom->order_id][$bom->item_id][$color->clr_id][$color->product_size_id] = $posSubTotalQtyCS;
                            }
                        }
                    } elseif ($bom->depends_on == 0) {
                        $noDependTotalQty = 0;
                        if ($bom->po_no != null) {
                            if (isset($poSizeQtyListS[$bom->po_no])) {
                                if (!empty($poSizeQtyListS[$bom->po_no])) {
                                    foreach ($poSizeQtyListS[$bom->po_no] as $eachNoDependQty) {
                                        $noDependTotalQty += array_sum($eachNoDependQty);
                                    }
                                }
                            }
                        } else {
                            $noDependTotalQty = $order->order_qty;
                        }
                        $itemPoCount = Custom::getItemPoCount($bom->id, $bom->order_id);
                        $itemPoCount = !empty($itemPoCount) ? count($itemPoCount) : 0;
                        $noDependTotalQty = $noDependTotalQty * $itemPoCount;

                        // {{-- 0 check remaining --}}
                        $noDependTotalQtyData = Custom::getOrderBookingReQtyNoDepend($bom->id, $bom->item_id);
                        $noDependTotalRemainCheck = '';
                        if (!empty($noDependTotalQtyData)) {
                            $noDependTotalRemainCheck = $noDependTotalQtyData['reqQty']->req_qty - $noDependTotalQtyData['bookingQty'];
                            $noDependTotalRemainCheck = Custom::fixedNumber($noDependTotalRemainCheck, 2, true);
                        }
                        if (is_numeric($noDependTotalRemainCheck)) {
                            $noDependTotalRemainCheck = (int) $noDependTotalRemainCheck <= 0 ? 0 : $noDependTotalRemainCheck;
                        } else {
                            $noDependTotalRemainCheck = (int) $noDependTotalQty <= 0 ? 0 : $noDependTotalQty;
                        }
                        // {{-- 0 check --}}
                        if ($noDependTotalQty != 0) {
                            $request['mr_order_bom_costing_booking_id'][$bom->id] = $bom->id;
                            $request['mr_order_entry_order_id'][$bom->order_id][$bom->item_id][$bom->id] = $bom->depends_on;
                            $request['mr_cat_item_id'][$bom->id][$bom->order_id][$bom->item_id] = $bom->item_id;
                            $request['mr_cat_item_mcat_id'][$bom->id][$bom->order_id][$bom->item_id] = $bom->mcat_id;

                            // qty ========
                            $noDependTotalQty = Custom::fixedNumber($noDependTotalQty, 2, true);
                            $request['qty'][$bom->id][$bom->order_id][$bom->item_id][] = $noDependTotalQty;

                            // required qty ========
                            $noDependTotalQtyData = Custom::getOrderBookingReQtyNoDepend($bom->id, $bom->item_id);
                            $noDependTotalRemain = '';
                            if (!empty($noDependTotalQtyData)) {
                                $noDependTotalQty = $noDependTotalQtyData['reqQty']->req_qty;
                                $noDependTotalQty = Custom::fixedNumber($noDependTotalQty, 2, true);

                                $noDependTotalRemain = $noDependTotalQtyData['reqQty']->req_qty - $noDependTotalQtyData['bookingQty'];
                                $noDependTotalRemain = Custom::fixedNumber($noDependTotalRemain, 2, true);
                            } else {
                                $noDependTotalQty = Custom::fixedNumber(($noDependTotalQty * $total), 2, true);
                            }
                            $request['req_qty'][$bom->id][$bom->order_id][$bom->item_id][] = $noDependTotalQty;

                            // booking qty ========
                            $noDependTotalQty = Custom::getOrderBookingQtyNoDepend($poBookingId, $bom->id, $bom->item_id);
                            $noDependTotalQtyZero = 1;
                            if (gettype($noDependTotalQty) == 'double') {
                                if ((int) $noDependTotalQty == 0) {
                                    $noDependTotalQtyZero = 0;
                                }
                            }
                            if (empty($noDependTotalQty) && $noDependTotalQtyZero == 1) {
                                $noDependTotalQty = 0;
                                // first time set default booking qty (required qty)
                                if ($bom->po_no != null) {
                                    if (isset($poSizeQtyListS[$bom->po_no])) {
                                        if (!empty($poSizeQtyListS[$bom->po_no])) {
                                            foreach ($poSizeQtyListS[$bom->po_no] as $eachNoDependQty) {
                                                $noDependTotalQty += array_sum($eachNoDependQty);
                                            }
                                        }
                                    }
                                    $noDependTotalQty = $noDependTotalQty * $total;
                                } else {
                                    $noDependTotalQty = $order->order_qty * $total;
                                }
                                $noDependTotalQty = $noDependTotalQty * $itemPoCount;
                            }
                            // check remaining
                            if (gettype($noDependTotalRemain) == 'double') {
                                if ((int) $noDependTotalRemain == 0) {
                                    $noDependTotalQty = 0;
                                } else {
                                    $noDependTotalQty = $noDependTotalRemain;
                                }
                            }
                            $noDependTotalQty = Custom::fixedNumber($noDependTotalQty, 2, true);
                            $request['booking_qty'][$bom->id][$bom->order_id][$bom->item_id][] = $noDependTotalQty;

                            // total value ========
                            $noDependTotalQty = Custom::getOrderValueQtyNoDepend($poBookingId, $bom->id, $bom->item_id);
                            $noDependTotalQtyZero = 1;
                            if (gettype($noDependTotalQty) == 'double') {
                                if ((int) $noDependTotalQty == 0) {
                                    $noDependTotalQtyZero = 0;
                                }
                            }
                            if (empty($noDependTotalQty) && $noDependTotalQtyZero == 1) {
                                $noDependTotalQty = 0;
                                // first time set default booking qty (required qty)
                                if ($bom->po_no != null) {
                                    if (isset($poSizeQtyListS[$bom->po_no])) {
                                        if (!empty($poSizeQtyListS[$bom->po_no])) {
                                            foreach ($poSizeQtyListS[$bom->po_no] as $eachNoDependQty) {
                                                $noDependTotalQty += array_sum($eachNoDependQty);
                                            }
                                        }
                                    }
                                    $noDependTotalQty = ($noDependTotalQty * $total) * $bom->precost_unit_price;
                                } else {
                                    $noDependTotalQty = ($order->order_qty * $total) * $bom->precost_unit_price;
                                }
                                $noDependTotalQty = $noDependTotalQty * $itemPoCount;
                            }
                            // check remaining
                            if (gettype($noDependTotalRemain) == 'double') {
                                if ((int) $noDependTotalRemain == 0) {
                                    $noDependTotalQty = 0;
                                } else {
                                    $noDependTotalQty = ($noDependTotalRemain * $total) * $bom->precost_unit_price;
                                }
                            }
                            $noDependTotalQty = Custom::fixedNumber($noDependTotalQty);
                            $request['value'][$bom->id][$bom->order_id][$bom->item_id][] = $noDependTotalQty;
                        }
                    }
                    $itemIndex++;
                }
            }
        }
        // return $request;
        return $this->oneClickConfirmStore((object) $request);
    }

    public function oneClickOrderWiseBookingConfirm($poBookingId)
    {
        try {
            if ($poBookingId != null) {
                if (PoBooking::find($poBookingId) != null) {
                    $tableData = [];
                    $supplierList = [];
                    // po order information
                    $poBooking = PoBooking::where('id', $poBookingId)->first();
                    $poBookingDetails = PoBookingDetail::where('mr_po_booking_id', $poBookingId)
                        ->groupBy('mr_order_entry_order_id')
                        ->pluck('mr_order_entry_order_id', 'id')
                        ->toArray();
                    if (!empty($poBookingDetails)) {
                        foreach ($poBookingDetails as $k => $orderId) {
                            $tableData[] = $this->getPoOneClickOrderItemForConfirm($orderId, $poBooking->mr_supplier_sup_id, $poBooking->unit_id, $poBookingId);
                        }
                    }
                    return $tableData;
                }
            }
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    public function confirm(Request $request)
    {
        try {
            $poBookingId = $request->poBookingId;
            if ($poBookingId != null) {
                if (PoBooking::find($poBookingId) != null) {
                    $tableData = '';
                    $supplierList = [];
                    // po order information
                    $poBooking = PoBooking::where('id', $poBookingId)->first();
                    $poBookingDetails = PoBookingDetail::where('mr_po_booking_id', $poBookingId)
                        ->groupBy('mr_order_entry_order_id')
                        ->pluck('mr_order_entry_order_id', 'id')
                        ->toArray();
                    if (!empty($poBookingDetails)) {
                        foreach ($poBookingDetails as $k => $orderId) {
                            $tableData .= $this->getPoOrderItemForConfirm($orderId, $poBooking->mr_supplier_sup_id, $poBooking->unit_id, $poBookingId);
                        }
                    } else {
                        $tableData .= '<td colspan="16">No Data Found</td>';
                    }
                    return view("merch.order_booking.order_po_booking.order_po_booking_confirm_form", compact('tableData', 'poBooking'));
                }
            }
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    public function oneClickConfirmStore($request)
    {
        // return dd($request->all());
        try {
            $costingBookingIdList = $request->mr_order_bom_costing_booking_id;
            $orderIdList = $request->mr_order_entry_order_id;
            $itemIdList = $request->mr_cat_item_id;
            $itemCatIdList = $request->mr_cat_item_mcat_id;
            $orderClrList = isset($request->mr_material_color_clr_id) ? $request->mr_material_color_clr_id : [];
            $orderSizeList = isset($request->size) ? $request->size : [];
            $orderQtyList = $request->qty;
            $orderReQtyList = $request->req_qty;
            $bookingQtyList = $request->booking_qty;
            $bookingValueQtyList = $request->value;
            $result = [];
            $result2 = [];
            $poTable = [];
            $oBookingC = [];
            $oBookingS = [];
            $oBookingCS = [];
            $oBookingN = [];
            if ($costingBookingIdList != null) {

                $orderBookingData = MrOrderBooking::where('mr_po_booking_id', $request->mr_po_booking_id)->get();
                // remove previous
                if (!$orderBookingData->isEmpty()) {
                    MrOrderBooking::where('mr_po_booking_id', $request->mr_po_booking_id)->delete();
                }
                // loop one
                foreach ($costingBookingIdList as $costingBookingIdK => $costingBookingId) {
                    // loop two
                    foreach ($itemIdList[$costingBookingId] as $orderIdK => $orderList) {
                        // loop three
                        foreach ($orderIdList[$orderIdK] as $itemId => $cosBookingIdList) {
                            // loop four
                            foreach ($cosBookingIdList as $cosBookingIdListK => $dependOn) {
                                if ($dependOn == 1) {
                                    // $result2[$cosBookingIdListK][$orderIdK][$itemId][] = $dependOn;
                                    if (!isset($result[$cosBookingIdListK][$itemId])) {
                                        // isset one
                                        $oBookingC['mr_order_bom_costing_booking_id'] = $cosBookingIdListK;
                                        $oBookingC['mr_cat_item_id'] = $itemId;
                                        // po order id
                                        $oBookingC['mr_po_booking_id'] = $request->mr_po_booking_id;
                                        $oBookingC['mr_cat_item_mcat_id'] = $itemCatIdList[$cosBookingIdListK][$orderIdK][$itemId];
                                        // isset two
                                        if (isset($orderClrList[$cosBookingIdListK][$orderIdK][$itemId])) {
                                            foreach ($orderClrList[$cosBookingIdListK][$orderIdK][$itemId] as $clrIdK => $clrId) {
                                                $oBookingC['mr_material_color_id'] = $clrId;
                                                $oBookingC['qty'] = $orderQtyList[$cosBookingIdListK][$orderIdK][$itemId][$clrId];
                                                $oBookingC['req_qty'] = $orderReQtyList[$cosBookingIdListK][$orderIdK][$itemId][$clrId];
                                                $oBookingC['booking_qty'] = $bookingQtyList[$cosBookingIdListK][$orderIdK][$itemId][$clrId];
                                                $oBookingC['value'] = $bookingValueQtyList[$cosBookingIdListK][$orderIdK][$itemId][$clrId];
                                                $result[$cosBookingIdListK][$itemId][] = $oBookingC;
                                                MrOrderBooking::insert($oBookingC);
                                            }
                                        }
                                        // end isset two
                                    }
                                    // end isset one
                                } else if ($dependOn == 2) {
                                    // $result2[$cosBookingIdListK][$orderIdK][$itemId][] = $dependOn;
                                    if (!isset($result[$cosBookingIdListK][$itemId])) {
                                        // isset one
                                        $oBookingS['mr_order_bom_costing_booking_id'] = $cosBookingIdListK;
                                        $oBookingS['mr_cat_item_id'] = $itemId;
                                        // po order id
                                        $oBookingS['mr_po_booking_id'] = $request->mr_po_booking_id;
                                        $oBookingS['mr_cat_item_mcat_id'] = $itemCatIdList[$cosBookingIdListK][$orderIdK][$itemId];
                                        // isset two
                                        if (isset($orderSizeList[$cosBookingIdListK][$orderIdK][$itemId])) {
                                            foreach ($orderSizeList[$cosBookingIdListK][$orderIdK][$itemId] as $sizeIdK => $sizeName) {
                                                $oBookingS['size'] = $sizeIdK;
                                                $oBookingS['qty'] = $orderQtyList[$cosBookingIdListK][$orderIdK][$itemId][$sizeIdK];
                                                $oBookingS['req_qty'] = $orderReQtyList[$cosBookingIdListK][$orderIdK][$itemId][$sizeIdK];
                                                $oBookingS['booking_qty'] = $bookingQtyList[$cosBookingIdListK][$orderIdK][$itemId][$sizeIdK];
                                                $oBookingS['value'] = $bookingValueQtyList[$cosBookingIdListK][$orderIdK][$itemId][$sizeIdK];
                                                $result[$cosBookingIdListK][$itemId][] = $oBookingS;
                                                MrOrderBooking::insert($oBookingS);
                                            }
                                        }
                                        // end isset two
                                    }
                                    // end isset one
                                } else if ($dependOn == 3) {
                                    // $result2[$cosBookingIdListK][$orderIdK][$itemId][] = $dependOn;
                                    if (!isset($result[$cosBookingIdListK][$itemId])) {
                                        // isset one
                                        $oBookingCS['mr_order_bom_costing_booking_id'] = $cosBookingIdListK;
                                        $oBookingCS['mr_cat_item_id'] = $itemId;
                                        // po order id
                                        $oBookingCS['mr_po_booking_id'] = $request->mr_po_booking_id;
                                        $oBookingCS['mr_cat_item_mcat_id'] = $itemCatIdList[$cosBookingIdListK][$orderIdK][$itemId];
                                        // isset two
                                        if (isset($orderClrList[$cosBookingIdListK][$orderIdK][$itemId])) {
                                            foreach ($orderClrList[$cosBookingIdListK][$orderIdK][$itemId] as $clrIdK => $clrId) {
                                                $oBookingCS['mr_material_color_id'] = $clrId;
                                                // isset three
                                                if (isset($orderSizeList[$cosBookingIdListK][$orderIdK][$itemId][$clrId])) {
                                                    foreach ($orderSizeList[$cosBookingIdListK][$orderIdK][$itemId][$clrId] as $sizeIdK => $sizeName) {
                                                        $oBookingCS['size'] = $sizeIdK;
                                                        $oBookingCS['qty'] = $orderQtyList[$cosBookingIdListK][$orderIdK][$itemId][$clrId][$sizeIdK];
                                                        $oBookingCS['req_qty'] = $orderReQtyList[$cosBookingIdListK][$orderIdK][$itemId][$clrId][$sizeIdK];
                                                        $oBookingCS['booking_qty'] = $bookingQtyList[$cosBookingIdListK][$orderIdK][$itemId][$clrId][$sizeIdK];
                                                        $oBookingCS['value'] = $bookingValueQtyList[$cosBookingIdListK][$orderIdK][$itemId][$clrId][$sizeIdK];
                                                        $result[$cosBookingIdListK][$itemId][] = $oBookingCS;
                                                        MrOrderBooking::insert($oBookingCS);
                                                    }
                                                }
                                                // end isset three
                                            }
                                        }
                                        // end isset two
                                    }
                                    // end isset one
                                } else if ($dependOn == 0) {
                                    // $result2[$cosBookingIdListK][$orderIdK][$itemId][] = $dependOn;
                                    if (!isset($result[$cosBookingIdListK][$itemId])) {
                                        // isset one
                                        $oBookingN['mr_order_bom_costing_booking_id'] = $cosBookingIdListK;
                                        // po order id
                                        $oBookingN['mr_po_booking_id'] = $request->mr_po_booking_id;
                                        $oBookingN['mr_cat_item_mcat_id'] = $itemCatIdList[$cosBookingIdListK][$orderIdK][$itemId];
                                        $oBookingN['mr_cat_item_id'] = $itemId;
                                        $oBookingN['qty'] = $orderQtyList[$cosBookingIdListK][$orderIdK][$itemId][0];
                                        $oBookingN['req_qty'] = $orderReQtyList[$cosBookingIdListK][$orderIdK][$itemId][0];
                                        $oBookingN['booking_qty'] = $bookingQtyList[$cosBookingIdListK][$orderIdK][$itemId][0];
                                        $oBookingN['value'] = $bookingValueQtyList[$cosBookingIdListK][$orderIdK][$itemId][0];
                                        $result[$cosBookingIdListK][$itemId][] = $oBookingN;
                                        MrOrderBooking::insert($oBookingN);
                                    }
                                    // end isset one
                                }
                            }
                            // end loop four
                        }
                        // end loop three
                    }
                    // end loop two
                }
                // end loop one
                return true;
            } else {
                return false;
            }
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    public function confirmStore(Request $request)
    {
        // return dd($request->all());
        try {
            $costingBookingIdList = $request->mr_order_bom_costing_booking_id;
            $orderIdList = $request->mr_order_entry_order_id;
            $itemIdList = $request->mr_cat_item_id;
            $itemCatIdList = $request->mr_cat_item_mcat_id;
            $orderClrList = $request->mr_material_color_clr_id;
            $orderSizeList = $request->size;
            $orderQtyList = $request->qty;
            $orderReQtyList = $request->req_qty;
            $bookingQtyList = $request->booking_qty;
            $bookingValueQtyList = $request->value;
            $result = [];
            $result2 = [];
            $poTable = [];
            $oBookingC = [];
            $oBookingS = [];
            $oBookingCS = [];
            $oBookingN = [];
            if ($costingBookingIdList != null) {

                $orderBookingData = MrOrderBooking::where('mr_po_booking_id', $request->mr_po_booking_id)->get();
                // remove previous
                if (!$orderBookingData->isEmpty()) {
                    MrOrderBooking::where('mr_po_booking_id', $request->mr_po_booking_id)->delete();
                }
                // loop one
                foreach ($costingBookingIdList as $costingBookingIdK => $costingBookingId) {
                    // loop two
                    foreach ($itemIdList[$costingBookingId] as $orderIdK => $orderList) {
                        // loop three
                        foreach ($orderIdList[$orderIdK] as $itemId => $cosBookingIdList) {
                            // loop four
                            foreach ($cosBookingIdList as $cosBookingIdListK => $dependOn) {
                                if ($dependOn == 1) {
                                    // $result2[$cosBookingIdListK][$orderIdK][$itemId][] = $dependOn;
                                    if (!isset($result[$cosBookingIdListK][$itemId])) {
                                        // isset one
                                        $oBookingC['mr_order_bom_costing_booking_id'] = $cosBookingIdListK;
                                        $oBookingC['mr_cat_item_id'] = $itemId;
                                        // po order id
                                        $oBookingC['mr_po_booking_id'] = $request->mr_po_booking_id;
                                        $oBookingC['mr_cat_item_mcat_id'] = $itemCatIdList[$cosBookingIdListK][$orderIdK][$itemId];
                                        // isset two
                                        if (isset($orderClrList[$cosBookingIdListK][$orderIdK][$itemId])) {
                                            foreach ($orderClrList[$cosBookingIdListK][$orderIdK][$itemId] as $clrIdK => $clrId) {
                                                $oBookingC['mr_material_color_id'] = $clrId;
                                                $oBookingC['qty'] = $orderQtyList[$cosBookingIdListK][$orderIdK][$itemId][$clrId];
                                                $oBookingC['req_qty'] = $orderReQtyList[$cosBookingIdListK][$orderIdK][$itemId][$clrId];
                                                $oBookingC['booking_qty'] = $bookingQtyList[$cosBookingIdListK][$orderIdK][$itemId][$clrId];
                                                $oBookingC['value'] = $bookingValueQtyList[$cosBookingIdListK][$orderIdK][$itemId][$clrId];
                                                $result[$cosBookingIdListK][$itemId][] = $oBookingC;
                                                MrOrderBooking::insert($oBookingC);
                                            }
                                        }
                                        // end isset two
                                    }
                                    // end isset one
                                } else if ($dependOn == 2) {
                                    // $result2[$cosBookingIdListK][$orderIdK][$itemId][] = $dependOn;
                                    if (!isset($result[$cosBookingIdListK][$itemId])) {
                                        // isset one
                                        $oBookingS['mr_order_bom_costing_booking_id'] = $cosBookingIdListK;
                                        $oBookingS['mr_cat_item_id'] = $itemId;
                                        // po order id
                                        $oBookingS['mr_po_booking_id'] = $request->mr_po_booking_id;
                                        $oBookingS['mr_cat_item_mcat_id'] = $itemCatIdList[$cosBookingIdListK][$orderIdK][$itemId];
                                        // isset two
                                        if (isset($orderSizeList[$cosBookingIdListK][$orderIdK][$itemId])) {
                                            foreach ($orderSizeList[$cosBookingIdListK][$orderIdK][$itemId] as $sizeIdK => $sizeName) {
                                                $oBookingS['size'] = $sizeIdK;
                                                $oBookingS['qty'] = $orderQtyList[$cosBookingIdListK][$orderIdK][$itemId][$sizeIdK];
                                                $oBookingS['req_qty'] = $orderReQtyList[$cosBookingIdListK][$orderIdK][$itemId][$sizeIdK];
                                                $oBookingS['booking_qty'] = $bookingQtyList[$cosBookingIdListK][$orderIdK][$itemId][$sizeIdK];
                                                $oBookingS['value'] = $bookingValueQtyList[$cosBookingIdListK][$orderIdK][$itemId][$sizeIdK];
                                                $result[$cosBookingIdListK][$itemId][] = $oBookingS;
                                                MrOrderBooking::insert($oBookingS);
                                            }
                                        }
                                        // end isset two
                                    }
                                    // end isset one
                                } else if ($dependOn == 3) {
                                    // $result2[$cosBookingIdListK][$orderIdK][$itemId][] = $dependOn;
                                    if (!isset($result[$cosBookingIdListK][$itemId])) {
                                        // isset one
                                        $oBookingCS['mr_order_bom_costing_booking_id'] = $cosBookingIdListK;
                                        $oBookingCS['mr_cat_item_id'] = $itemId;
                                        // po order id
                                        $oBookingCS['mr_po_booking_id'] = $request->mr_po_booking_id;
                                        $oBookingCS['mr_cat_item_mcat_id'] = $itemCatIdList[$cosBookingIdListK][$orderIdK][$itemId];
                                        // isset two
                                        if (isset($orderClrList[$cosBookingIdListK][$orderIdK][$itemId])) {
                                            foreach ($orderClrList[$cosBookingIdListK][$orderIdK][$itemId] as $clrIdK => $clrId) {
                                                $oBookingCS['mr_material_color_id'] = $clrId;
                                                // isset three
                                                if (isset($orderSizeList[$cosBookingIdListK][$orderIdK][$itemId][$clrId])) {
                                                    foreach ($orderSizeList[$cosBookingIdListK][$orderIdK][$itemId][$clrId] as $sizeIdK => $sizeName) {
                                                        $oBookingCS['size'] = $sizeIdK;
                                                        $oBookingCS['qty'] = $orderQtyList[$cosBookingIdListK][$orderIdK][$itemId][$clrId][$sizeIdK];
                                                        $oBookingCS['req_qty'] = $orderReQtyList[$cosBookingIdListK][$orderIdK][$itemId][$clrId][$sizeIdK];
                                                        $oBookingCS['booking_qty'] = $bookingQtyList[$cosBookingIdListK][$orderIdK][$itemId][$clrId][$sizeIdK];
                                                        $oBookingCS['value'] = $bookingValueQtyList[$cosBookingIdListK][$orderIdK][$itemId][$clrId][$sizeIdK];
                                                        $result[$cosBookingIdListK][$itemId][] = $oBookingCS;
                                                        MrOrderBooking::insert($oBookingCS);
                                                    }
                                                }
                                                // end isset three
                                            }
                                        }
                                        // end isset two
                                    }
                                    // end isset one
                                } else if ($dependOn == 0) {
                                    // $result2[$cosBookingIdListK][$orderIdK][$itemId][] = $dependOn;
                                    if (!isset($result[$cosBookingIdListK][$itemId])) {
                                        // isset one
                                        $oBookingN['mr_order_bom_costing_booking_id'] = $cosBookingIdListK;
                                        // po order id
                                        $oBookingN['mr_po_booking_id'] = $request->mr_po_booking_id;
                                        $oBookingN['mr_cat_item_mcat_id'] = $itemCatIdList[$cosBookingIdListK][$orderIdK][$itemId];
                                        $oBookingN['mr_cat_item_id'] = $itemId;
                                        $oBookingN['qty'] = $orderQtyList[$cosBookingIdListK][$orderIdK][$itemId][0];
                                        $oBookingN['req_qty'] = $orderReQtyList[$cosBookingIdListK][$orderIdK][$itemId][0];
                                        $oBookingN['booking_qty'] = $bookingQtyList[$cosBookingIdListK][$orderIdK][$itemId][0];
                                        $oBookingN['value'] = $bookingValueQtyList[$cosBookingIdListK][$orderIdK][$itemId][0];
                                        $result[$cosBookingIdListK][$itemId][] = $oBookingN;
                                        MrOrderBooking::insert($oBookingN);
                                    }
                                    // end isset one
                                }
                            }
                            // end loop four
                        }
                        // end loop three
                    }
                    // end loop two
                }
                // end loop one
                return redirect('merch/order_po_booking')->with('success', 'Success Confirm Purchase Order.');
            } else {
                return redirect('merch/order_po_booking/confirm/' . $request->mr_po_booking_id)->with('error', 'Error Confirm Purchase Order.');
            }
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    ///// Booking List ///////////

    public function getPoOrderListData()
    {
        // $team = [];

        // $queryD = PoBooking::with(['getSupplierInfo','getUnitInfo','buyer','orderBooking']);
        // if(!empty($team)) {
        //     $queryD->whereIn('created_by', $team);
        // }
        // $data = $queryD->orderBy('id','desc')->get();
        // return DataTables::of($data)->addIndexColumn()
        // ->addColumn('supplier', function($data){
        //     return isset($data->getSupplierInfo->sup_name)?$data->getSupplierInfo->sup_name:'';
        // })
        // ->addColumn('unit', function($data){
        //     return isset($data->getUnitInfo['hr_unit_name'])?$data->getUnitInfo['hr_unit_name']:'';
        // })
        // ->addColumn('buyer', function($data){
        //     return isset($data->buyer->b_name)?$data->buyer->b_name:'';
        // })
        // ->addColumn('bookingQty', function($data){

        //     $returnNumber = 0;
        //     if(!$data->poDetails->isEmpty()){
        //         if(is_numeric($data->poDetails->sum('booking_qty'))) {
        //             $returnNumber = number_format((float)$data->poDetails->sum('booking_qty'), 2, '.', '');
        //             if(fmod($returnNumber, 1) == 0.00){
        //                 $returnNumber = round($data->poDetails->sum('booking_qty'), 0);
        //             }
        //         }
        //     }else{
        //               $returnNumber = $data->poDetails->sum('booking_qty');
        //           }

        //     return $returnNumber;
        // })
        // ->addColumn('deliveryDate', function($data){
        //     return isset($data->delivery_date)?$data->delivery_date:'';
        // })

        // if($request->ajax())
        //          {
        // $data = DB::table('mr_booking as a')
        //     ->select(
        //         'a.mr_booking_id',
        //         'f.b_name',
        //         'd.sup_name',
        //         'b.order_code',
        //         'e.item_name',
        //         'a.booking_unit_price',
        //         'a.booking_value',
        //         'b.order_delivery_date',
        //         'a.req_qty',
        //         'a.booking_qty')
        //     ->leftJoin('mr_order_entry as b', 'b.order_id', 'a.order_id')
        //     ->leftJoin('mr_order_bom_costing_booking as c', 'a.mr_order_bom_costing_booking_id', 'c.id')
        //     ->leftJoin('mr_supplier as d', 'a.mr_supplier_sup_id', 'd.sup_id')
        //     ->leftJoin('mr_cat_item as e', 'a.mr_cat_item_id', 'e.id')
        //     ->leftJoin('mr_buyer as f', 'b.mr_buyer_b_id', 'f.b_id')
        //     ->get();
        $team = login_user_team();
        $data = DB::table('mr_booking_masters as a')
            ->select('a.mr_booking_id', 'b.b_name', 'c.sup_name', 'a.delivery_date as order_delivery_date', 'a.total_booking_qty as booking_qty');

        $data = $data->leftJoin('mr_buyer as b', 'a.mr_buyer_b_id', 'b.b_id')
            ->leftJoin('mr_supplier as c', 'a.booking_supplier_id', 'c.sup_id')
            ->orderBy('a.id', 'DESC')
            ->whereIn('a.mr_buyer_b_id', auth()->user()->buyer_permissions());
        if (!login_user_team()->isEmpty()) {
            $data->where(function ($q) {
                $q->whereIn('a.mr_team_id', login_user_team())
                    ->orWhere('a.mr_team_id', null);
            });
        }
        $data = $data->get();
        // $booking_info = DB::table('mr_booking')->get();
        // $orderIds = collect($booking_info)->pluck('order_id');
        // $styleIds = DB::table('mr_order_entry')->whereIn('order_id',$orderIds)->pluck('mr_style_stl_id');
        // $style  = DB::table('mr_style')->
        // dd($styleIds);
        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function ($data) {
                $action_buttons = " <center><div class=\"btn-group \">

                                <a type=\"button\"  data-toggle=\"dropdown\" aria-haspopup=\"true\" aria-expanded=\"true\" title=\"Action\">
                                <i class=\"las la-cog icon-action action-icon-group\"></i>
                                </a>


                            <div class=\"dropdown-menu \">
                                <a href=" . url('merch/order-booking/' . $data->mr_booking_id.'/edit') ." class=\"dropdown-item btn btn-xs btn-secondary add-new\" data-toggle=\"tooltip\" title=\"Edit\">
                                <center><i class=\"ace-icon fa fa-pencil icon-color-costing\"></i></center>
        
                                </a>

                                <a href=" . url('merch/order_po_booking/booking_report/' . $data->mr_booking_id) . " class=\"dropdown-item btn btn-xs btn-secondary add-new\" data-toggle=\"tooltip\" title=\"View\">
                                <center><i class=\"ace-icon fa fa-eye icon-color-bom\"></i></center>

                                </a>
								

                            </div>

                        </div></center>";
                        
                // <a href=".url('merch/sample/sample_requisition_edit/'.$data->mr_booking_id)." class=\"dropdown-item btn btn-xs btn-secondary add-new\" data-toggle=\"tooltip\" title=\"Edit\">
                // <center><i class=\"ace-icon fa fa-pencil icon-color-edit\"></i></center>

                // </a>
                return $action_buttons;
            })
            ->rawColumns(['action', 'mr_booking_id', 'b_name', 'sup_name', 'order_delivery_date', 'booking_qty'])
            ->make(true);
    }

    public function getPoOrderInfo(Request $request)
    {
        return $request->po_booking_id;
    }

    public function getPoOrderItem(Request $request)
    {
        try {
            return $this->getPoOrderItemGlobal($request->order_id, $request->supplier_id, 'insert');

        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    public function getPoOrderItemForEdit($orderId, $supplierId, $unitId, $poBookingId)
    {
        try {
            // return $itemUnique;
            return $this->getPoOrderItemGlobal($orderId, $supplierId, 'edit', $unitId, $poBookingId);
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    public function getPoOrderItemForConfirm($orderId, $supplierId, $unitId, $poBookingId)
    {
        try {
            return $this->getPoOrderItemGlobal($orderId, $supplierId, 'confirm', $unitId, $poBookingId);
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    public function getPoOneClickOrderItemForConfirm($orderId, $supplierId, $unitId, $poBookingId)
    {
        try {
            return $this->getPoOrderItemGlobal($orderId, $supplierId, 'oneClickOrder', $unitId, $poBookingId);
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    public function getPoOrderItemGlobal($orderId, $supplierId, $flag = '', $unitId = '', $poBookingId = '')
    {
        $order = DB::table('mr_order_entry')
            ->leftjoin('hr_unit', 'mr_order_entry.unit_id', '=', 'hr_unit.hr_unit_id')
            ->leftjoin('mr_buyer', 'mr_order_entry.mr_buyer_b_id', '=', 'mr_buyer.b_id')
            ->leftjoin('mr_brand', 'mr_order_entry.mr_brand_br_id', 'mr_brand.br_id')
            ->leftjoin('mr_season', 'mr_order_entry.mr_season_se_id', '=', 'mr_season.se_id')
            ->leftjoin('mr_style', 'mr_order_entry.mr_style_stl_id', '=', 'mr_style.stl_id')
            ->where('mr_order_entry.order_id', $orderId)
            ->first();

        $poList = DB::table('mr_purchase_order')
            ->select('po_id', 'mr_order_entry_order_id', 'po_no', 'po_qty')
            ->where('mr_order_entry_order_id', $orderId)->get();

        $boms = $this->poBomRepository->bomInfo($orderId, $supplierId);

        //dd($boms);
        // dd($poList,$boms);exit;

        /*        $colors = DB::table('mr_order_entry')
        ->groupBy('mr_material_color.clr_name')
        ->selectRaw('sum(mr_po_sub_style.po_sub_style_qty) as sum, mr_material_color.clr_name as clr_name, mr_material_color.clr_id')
        ->leftJoin('mr_purchase_order','mr_order_entry.order_id','=','mr_purchase_order.mr_order_entry_order_id')
        ->leftJoin('mr_po_sub_style','mr_purchase_order.po_id','=','mr_po_sub_style.po_id')
        ->leftJoin('mr_material_color','mr_po_sub_style.clr_id','=','mr_material_color.clr_id')
        ->where('mr_order_entry.order_id', $orderId)
        ->orderBy('mr_material_color.clr_name','ASC')
        ->get();*/
        $colors = DB::table('mr_order_entry')
            ->groupBy('mr_material_color.clr_name')
            ->selectRaw('sum(mr_purchase_order.po_qty) as sum, mr_material_color.clr_name as clr_name, mr_material_color.clr_id')
            ->leftJoin('mr_purchase_order', 'mr_order_entry.order_id', '=', 'mr_purchase_order.mr_order_entry_order_id')
            ->leftJoin('mr_material_color', 'mr_purchase_order.clr_id', '=', 'mr_material_color.clr_id')
            ->where('mr_order_entry.order_id', $orderId)
            ->orderBy('mr_material_color.clr_name', 'ASC')
            ->get();
        //dd($colors);exit;

        $sizes = DB::table('mr_order_entry')
            ->leftJoin('mr_stl_size_group', 'mr_order_entry.mr_style_stl_id', '=', 'mr_stl_size_group.mr_style_stl_id')
            ->leftJoin('mr_product_size', 'mr_stl_size_group.mr_product_size_group_id', '=', 'mr_product_size.mr_product_size_group_id')
            ->where('mr_order_entry.order_id', $orderId)
            ->orderBy('mr_product_size.mr_product_pallete_name', 'ASC')
            ->get();
        //dd($sizes);

        $care_label = DB::table('mr_order_entry')
            ->groupBy('mr_material_color.clr_name', 'mr_product_size.mr_product_pallete_name')
            ->selectRaw('mr_material_color.clr_name as clr_name, mr_product_size.mr_product_pallete_name as mr_product_pallete_name, mr_material_color.clr_id,mr_product_size.id as product_size_id,mr_material_color.clr_id')

            ->leftJoin('mr_purchase_order', 'mr_order_entry.order_id', '=', 'mr_purchase_order.mr_order_entry_order_id')
            ->leftJoin('mr_po_sub_style', 'mr_purchase_order.po_id', '=', 'mr_po_sub_style.po_id')
            ->leftJoin('mr_material_color', 'mr_po_sub_style.clr_id', '=', 'mr_material_color.clr_id')
            ->leftJoin('mr_stl_size_group', 'mr_order_entry.mr_style_stl_id', '=', 'mr_stl_size_group.mr_style_stl_id')
            ->leftJoin('mr_product_size', 'mr_stl_size_group.mr_product_size_group_id', '=', 'mr_product_size.mr_product_size_group_id')
            ->where('mr_order_entry.order_id', $orderId)

            ->get();

        //dd($care_label);

        // po sub item qty amount
        $poDataList = DB::table('mr_purchase_order as a')
            ->select([
                'a.po_id',
                'a.mr_order_entry_order_id',
                'a.clr_id',
                'b.mr_product_size_id',
            ])
            ->join('mr_po_size_qty as b', function ($query) {
                $query->on('b.po_id', '=', 'a.po_id');
            })
            ->where('a.mr_order_entry_order_id', $orderId)
            ->get();

        $poSizeQtyList = [];
        $poSizeQtyListS = [];

        $poSizeQtyListN = [];
        $poSizeQtyListSN = [];

        $poColorQtyListN = [];
        $poColorQtyListCN = [];

        $poColorQtyList = [];
        $poColorQtyListC = [];

        $poSizeQtyListC = [];
        $poSizeQtyListCN = [];

        foreach ($poDataList as $key => $poDataL) {

            $poSizeAr[$poDataL->po_id] = DB::table('mr_po_size_qty')
                ->where('po_id', $poDataL->po_id)->get();

            $poColorAr[$poDataL->po_id] = DB::table('mr_purchase_order')
                ->where('po_id', $poDataL->po_id)->get();

            foreach ($poSizeAr[$poDataL->po_id] as $key1 => $poSizeSingle) {
                $poSizeQtyList[$poDataL->clr_id][$poDataL->po_id][$key][$poSizeSingle->mr_product_size_id] = $poSizeSingle->qty;
                $poSizeQtyListC[$poDataL->po_id][$poDataL->clr_id][$poDataL->po_id][$key][$poSizeSingle->mr_product_size_id] = $poSizeSingle->qty;
                $poSizeQtyListS[$poDataL->po_id][$poSizeSingle->mr_product_size_id][$key] = $poSizeSingle->qty;
            }

            foreach ($poColorAr[$poDataL->po_id] as $key1 => $poColorSingle) {
                $poColorQtyList[$poDataL->clr_id][$poDataL->po_id][$key] = $poColorSingle->po_qty;
                $poColorQtyListC[$poDataL->po_id][$poDataL->clr_id][$poDataL->po_id][$key] = $poColorSingle->po_qty;
            }
        }

        foreach ($boms as $bom) {
            if ($bom->po_po_id == null) {
                foreach ($poDataList as $key => $poDataL) {
                    $poSizeArN[$bom->order_id][$key] = DB::table('mr_po_size_qty')
                        ->where('po_id', $poDataL->po_id)->get();
                    $poColorArN[$bom->order_id][$key] = DB::table('mr_purchase_order')
                        ->where('po_id', $poDataL->po_id)->get();
                    foreach ($poSizeArN[$bom->order_id][$key] as $key1 => $orderSizeSingle) {
                        $poSizeQtyListN[$bom->order_id][$key][$key1] = $orderSizeSingle->qty;
                        $poSizeQtyListCN[$bom->order_id][$poDataL->clr_id][$orderSizeSingle->mr_product_size_id][$key] = $orderSizeSingle->qty;
                        $poSizeQtyListSN[$bom->order_id][$orderSizeSingle->mr_product_size_id][$poDataL->clr_id][$key] = $orderSizeSingle->qty;
                    }

                    foreach ($poColorArN[$bom->order_id][$key] as $key2 => $orderColorSingle) {
                        $poColorQtyListN[$bom->order_id][$key][$key2] = $orderColorSingle->po_sub_style_qty;
                        $poColorQtyListCN[$bom->order_id][$poDataL->clr_id][$key] = $orderColorSingle->po_sub_style_qty;
                    }
                }
            }
        }

        $filter = array();

        foreach ($care_label as $filter_result) {
            $filter[$filter_result->clr_id] = $filter_result->clr_name;
        }
        $filter = array_unique($filter);
        $bomsCat = array_column($boms->toArray(), 'mcat_name');
        $bomsItem = array_column($boms->toArray(), 'item_name');
        $itemUnique = array_unique($bomsItem);
        $catCount = array_count_values($bomsCat);

        if ($flag == 'insert') {
            return view('merch.order_booking.order_po_booking.ajax_get_supplier_item',
                compact('order', 'boms', 'colors', 'sizes', 'care_label', 'filter', 'poSizeQtyList', 'poSizeQtyListC', 'poSizeQtyListS', 'poList', 'itemUnique', 'catCount', 'poSizeQtyListN', 'poSizeQtyListCN', 'poSizeQtyListSN', 'poColorQtyList', 'poColorQtyListC', 'poColorQtyListN', 'poColorQtyListCN'))->render();
        }
        if ($flag == 'edit') {
            return view('merch.order_booking.order_po_booking.ajax_get_supplier_item_for_edit',
                compact('order', 'boms', 'colors', 'sizes', 'care_label', 'filter', 'poSizeQtyList', 'poSizeQtyListC', 'poSizeQtyListS', 'poList', 'itemUnique', 'catCount', 'poSizeQtyListN', 'poSizeQtyListCN', 'poSizeQtyListSN', 'orderId', 'supplierId', 'unitId', 'poBookingId', 'poColorQtyList', 'poColorQtyListC', 'poColorQtyListN', 'poColorQtyListCN'))->render();
        }
        if ($flag == 'confirm') {
            return view('merch.order_booking.order_po_booking.ajax_get_supplier_item_for_confirm',
                compact('order', 'boms', 'colors', 'sizes', 'care_label', 'filter', 'poSizeQtyList', 'poSizeQtyListC', 'poSizeQtyListS', 'poList', 'itemUnique', 'catCount', 'poSizeQtyListN', 'poSizeQtyListCN', 'poSizeQtyListSN', 'orderId', 'supplierId', 'unitId', 'poBookingId', 'poColorQtyList', 'poColorQtyListC', 'poColorQtyListN', 'poColorQtyListCN'))->render();
        }
        if ($flag == 'oneClickOrder') {
            return $this->oneClickOrderWiseBookingForm($order, $boms, $colors, $sizes, $care_label, $filter, $poSizeQtyList, $poSizeQtyListC, $poSizeQtyListS, $poList, $itemUnique, $catCount, $poSizeQtyListN, $poSizeQtyListCN, $poSizeQtyListSN, $poBookingId, $poColorQtyList, $poColorQtyListC, $poColorQtyListN, $poColorQtyListCN);
        }
    }

    public function getSupOrderListForEdit($unitId, $supplierId, $buyerId, $orderList, $orderBookingExist)
    {
        try {

            if (auth()->user()->hasRole('merchandiser')) {
                $lead_associateId[] = auth()->user()->associate_id;
                $team_members = DB::table('hr_as_basic_info as b')
                    ->where('associate_id', auth()->user()->associate_id)
                    ->leftJoin('mr_excecutive_team', 'b.as_id', 'mr_excecutive_team.team_lead_id')
                    ->leftJoin('mr_excecutive_team_members', 'mr_excecutive_team.id', 'mr_excecutive_team_members.mr_excecutive_team_id')
                    ->pluck('member_id');
                $team_members_associateId = DB::table('hr_as_basic_info as b')
                    ->whereIn('as_id', $team_members)
                    ->pluck('associate_id');
                $team = array_merge($team_members_associateId->toArray(), $lead_associateId);
                //dd($team);exit;
            } elseif (auth()->user()->hasRole('merchandising_executive')) {
                $executive_associateId[] = auth()->user()->associate_id;
                $team = $executive_associateId;
            } else {
                $team = [];
            }
            $orderId = '';
            $unitId = $unitId;
            $supId = $supplierId;
            $buyId = $buyerId;
            if (!empty($team)) {
                $buyerOrderList = DB::table('mr_order_entry as a')->select([
                    'a.order_id',
                    'a.order_code',
                    'a.unit_id',
                    'b.mr_supplier_sup_id',
                    'a.mr_buyer_b_id',
                    'a.mr_style_stl_id',
                    'a.order_qty',
                    'a.order_delivery_date',
                    'a.order_status',
                    'b.mr_style_stl_id',
                    'b.mr_material_category_mcat_id',
                    'b.id as cos_book_id',
                    'b.mr_cat_item_id',
                    'b.clr_id',
                    'b.delivery_date',
                    'b.po_no',
                    'u.hr_unit_name',
                    'bu.b_name',
                    'su.sup_name',
                    'it.item_name',
                ])
                    ->when($unitId, function ($query, $unitId) {
                        return $query->where('a.unit_id', $unitId);
                    })
                    ->when($buyId, function ($query, $buyId) {
                        return $query->where('a.mr_buyer_b_id', $buyId);
                    })
                    ->when($orderId, function ($query, $orderId) {
                        return $query->where('a.order_id', $orderId);
                    })
                    ->whereNotIn('a.order_status', ['Completed', 'Inactive'])
                    ->join('mr_order_bom_costing_booking as b', function ($join) use ($supId) {
                        $join->on('a.order_id', '=', 'b.order_id');
                        if ($supId != null) {
                            $join->where('b.mr_supplier_sup_id', '=', $supId);
                        }
                    })
                    ->leftJoin('mr_cat_item as it', 'it.id', 'b.mr_cat_item_id')
                    ->leftJoin('mr_supplier as su', 'su.sup_id', 'b.mr_supplier_sup_id')
                    ->leftJoin('hr_unit as u', 'u.hr_unit_id', 'a.unit_id')
                    ->leftJoin('mr_buyer as bu', 'bu.b_id', 'a.mr_buyer_b_id')
                    ->whereIn('a.created_by', $team)
                    ->groupBy('a.order_id')
                    ->get();
            } else {
                $buyerOrderList = DB::table('mr_order_entry as a')->select([
                    'a.order_id',
                    'a.order_code',
                    'a.unit_id',
                    'b.mr_supplier_sup_id',
                    'a.mr_buyer_b_id',
                    'a.mr_style_stl_id',
                    'a.order_qty',
                    'a.order_delivery_date',
                    'a.order_status',
                    'b.mr_style_stl_id',
                    'b.mr_material_category_mcat_id',
                    'b.id as cos_book_id',
                    'b.mr_cat_item_id',
                    'b.clr_id',
                    'b.delivery_date',
                    'b.po_no',
                    'u.hr_unit_name',
                    'bu.b_name',
                    'su.sup_name',
                    'it.item_name',
                ])
                    ->when($unitId, function ($query, $unitId) {
                        return $query->where('a.unit_id', $unitId);
                    })
                    ->when($buyId, function ($query, $buyId) {
                        return $query->where('a.mr_buyer_b_id', $buyId);
                    })
                    ->when($orderId, function ($query, $orderId) {
                        return $query->where('a.order_id', $orderId);
                    })
                    ->whereNotIn('a.order_status', ['Completed', 'Inactive'])
                    ->join('mr_order_bom_costing_booking as b', function ($join) use ($supId) {
                        $join->on('a.order_id', '=', 'b.order_id');
                        if ($supId != null) {
                            $join->where('b.mr_supplier_sup_id', '=', $supId);
                        }
                    })
                    ->leftJoin('mr_cat_item as it', 'it.id', 'b.mr_cat_item_id')
                    ->leftJoin('mr_supplier as su', 'su.sup_id', 'b.mr_supplier_sup_id')
                    ->leftJoin('hr_unit as u', 'u.hr_unit_id', 'a.unit_id')
                    ->leftJoin('mr_buyer as bu', 'bu.b_id', 'a.mr_buyer_b_id')
                    ->groupBy('a.order_id')
                    ->get();
            }

            return view("merch.order_booking.order_po_booking.ajax_get_supplier_order_for_edit", compact('buyerOrderList', 'orderList', 'orderBookingExist'))->render();
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    public function bookingReportCopy($booking_id)
    {
        $data = $this->bookingReportData($booking_id);
        
        $booking = DB::table('mr_booking')
            ->where('mr_booking_id', $booking_id)
            ->first();
        $getDetails = DB::table('mr_booking_details')
            ->where('booking_id', $booking->id)
            ->get();
        $getTex = DB::table('mr_tex_count')
            ->get()
            ->keyBy('id');
        $color = material_color_by_id();
        $size = size_by_id();
        $bookingDetails = $data['bookingDetails'];
        $styleWash = $data['styleWash'];
        $bookingTerms = $data['bookingTerms'];

        $userName = $data['userName'];
        $amountInWords = $data['amountInWords'];
        $totalBooking = $data['totalBooking'];
        $totalPrice = $data['totalPrice'];
        $currency = $data['currency'];
        $cuSymbol = $data['cuSymbol'];
        $uniqueBooking = $data['uniqueBooking'];
        $orderQty = $data['orderQty'];
        // dd($bookingDetails);
        return view("merch.order_booking.order_po_booking.order_po_booking_report", compact('bookingDetails', 'styleWash', 'bookingTerms', 'userName', 'amountInWords', 'totalBooking', 'totalPrice', 'currency', 'cuSymbol', 'uniqueBooking', 'orderQty', 'getDetails', 'color', 'size', 'getTex'));
    }


    public function poBookingEdit($booking_id)
    {
        // dd($booking_id);
        try {

            $bookingDetails = DB::table('mr_booking as a')
                ->select([
                    'a.id',
                    'a.mr_booking_id',
                    'a.created_by',
                    'a.booking_qty',
                    'a.booking_unit_price',
                    'a.currency',
                    'a.size',
                    'a.booking_value',
                    'a.delivery_date',
                    'a.qty',
                    'a.order_id',
                    'a.art_id',
                    'b.unit_id',
                    'b.order_delivery_date',
                    'k.hr_unit_name',
                    'k.hr_unit_address',
                    'k.hr_unit_telephone',
                    'c.stl_no',
                    'c.stl_id',
                    'd.sup_id',
                    'd.sup_name',
                    'mscpi.scp_details',
                    'f.b_name',
                    'b.order_code',
                    'g.item_name',
                    'c.stl_description',
                    'i.construction',
                    'j.clr_name',
                    'h.bom_term',
                    'h.uom',
                    'h.pertotal as unit_price',
                    'h.precost_req_qty',
                    'h.garments_qty as req_qty',
                    'l.mcat_name',
                    'h.mr_material_category_mcat_id',
                    'i.art_name',
                    'a.mr_supplier_sup_id',
                    'a.mr_cat_item_id',
                    'b.mr_buyer_b_id',
                    'a.mr_order_bom_costing_booking_id',
                    'h.tex_count',
                    // DB::raw('SUM(a.booking_qty) as totalBookQty')
                ])
                ->leftJoin('mr_order_entry as b', 'a.order_id', 'b.order_id')
                ->leftJoin('mr_style as c', 'b.mr_style_stl_id', 'c.stl_id')
                ->leftJoin('mr_supplier as d', 'a.mr_supplier_sup_id', 'd.sup_id')
                ->leftJoin('mr_sup_contact_person_info as mscpi', 'd.sup_id', 'mscpi.sup_id')
                ->leftJoin('mr_buyer as f', 'b.mr_buyer_b_id', 'f.b_id')
                ->leftJoin('mr_cat_item as g', 'a.mr_cat_item_id', 'g.id')
                ->leftJoin('mr_order_bom_costing_booking as h', 'a.mr_order_bom_costing_booking_id', 'h.id')
                ->leftJoin('mr_article as i', 'h.mr_article_id', 'i.id')
                ->leftJoin('mr_material_color as j', 'a.mr_material_color_id', 'j.clr_id')
                ->leftJoin('hr_unit as k', 'b.unit_id', 'k.hr_unit_id')
                ->leftJoin('mr_material_category as l', 'h.mr_material_category_mcat_id', 'l.mcat_id')

            // ->where('a.mr_booking_id',$booking_id)
            //->groupBy(['a.order_id', 'a.mr_supplier_sup_id'])
                ->get();

            $bookingIdWise = collect($bookingDetails)->where('mr_booking_id', $booking_id)->toArray();

            $bookingQtySupOrderwise = collect($bookingDetails)->groupBy(function ($item) {
                return $item->order_id . '-' . $item->sup_id;
            });
            $totalBookingQty = collect($bookingQtySupOrderwise)->map(function ($q) {
                return $q->sum('booking_qty');
            });
            //   dd(reset($bookingIdWise)->b_name);
            //   dd(reset($bookingIdWise)->b_name);

            $unitList = collect(unit_by_id())->pluck('hr_unit_name', 'hr_unit_id');

            //    dd($orderSupWiseBooking);

            $buyer_permissions = auth()->user()->buyer_permissions;

            $buyerOrderList = DB::table('mr_order_entry as a')
                ->select([
                    'bu.b_name',
                    'bu.b_id',
                ])
                ->whereIn('a.mr_buyer_b_id', explode(',', $buyer_permissions))
                ->join('mr_buyer as bu', 'a.mr_buyer_b_id', 'bu.b_id')
                ->groupBy('bu.b_id')
                ->pluck('bu.b_name', 'bu.b_id')->toArray();

            //  dd($buyerOrderList);

            $orderBomCostingBookingList = OrderBomCostingBooking::
                with('supplier')
                ->select([
                    'mr_supplier_sup_id',
                    'order_id',
                    'po_no',
                ])
                ->groupBy('mr_supplier_sup_id')->get();

            // dd ($orderBomCostingBookingList);

            $supplierList = [];
            foreach ($orderBomCostingBookingList as $single) {
                // dd($single->supplier);
                if ($single->supplier != null) {
                    $supplierList[$single->mr_supplier_sup_id] = $single->supplier->sup_name;
                }
            }

            // dd($supplierList);

            $orderList = DB::table('mr_order_entry as a')
                ->whereNotIn('a.order_status', ['Completed', 'Inactive'])
                ->pluck('order_code', 'order_id')->toArray();

            $poBookingList = PoBooking::pluck('booking_ref_no', 'id')->toArray();

            $booking_master = DB::table('mr_booking_masters')
                ->select('mr_booking_masters.*', 'mr_teams.id as team_id', 'mr_teams.team_name')
                ->leftJoin('mr_teams', 'mr_booking_masters.mr_team_id', '=', 'mr_teams.id')
                ->where('mr_booking_id', $booking_id)
                ->first();

            return view("merch.order_booking.order_po_booking.order_po_booking_edit", compact('supplierList', 'unitList', 'poBookingList', 'buyerOrderList', 'orderList', 'bookingIdWise', 'totalBookingQty', 'booking_master'));
        } catch (\Exception $e) {
            return $e->getMessage();
        }

    }

    public function update(Request $request)
    {
        // dd($request->all());
        try {

            for ($i = 0; $i < sizeof($request->id); $i++) {

                DB::table('mr_booking')->where('id', $request->id[$i])
                    ->update([
                        'currency' => $request->currency[$i],
                        'booking_qty' => $request->bookqty[$i],
                        'updated_by' => auth()->user()->id,
                    ]);
            }
            toastr()->success('Booking Updated.');
            return redirect()->back();

        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    public function bookingReport($booking_id)
    {
        
        $data = $this->bookingReportData($booking_id);
        
        $booking_info = $data['booking_info'];          
        // $booking_items_id = $booking_info->mr_cat_item_id;     
        $booking_order_id = $booking_info->order_id;     
        $bookingMaster = $data['bookingMaster'];
        $bookingDetails = $data['bookingDetails'];
        $buyer_id = $bookingMaster[0]->mr_buyer_b_id;
        $booking_category = $data['booking_category'];
        $reportType = $data['reportType'];
        // dd($booking_item_id,$bookingDetails);
        $mr_booking_ids = collect($bookingDetails)->pluck('id')->unique();
        $items = collect($bookingDetails)->pluck('item_name','mr_cat_item_id')->unique();
        if(sizeof($items)>1){
            $item_name = implode(', ', $items->all());
        }else{
            $item_name = $items->first();
        }
        $booking_items_id = $items->keys();
        // dd($booking_items_id,$booking_order_id);

        
        if($reportType == 'Fabric'){
            if ($booking_category == 'Assort') {
                $booking_data = DB::table('mr_booking')
                ->where('order_id',$booking_order_id)
                ->whereIn('mr_cat_item_id',$booking_items_id)
                ->select('mr_booking_id')
                ->get()->pluck('mr_booking_id');

                $booking_master_data = DB::table('mr_booking_masters')
                ->whereIn('mr_booking_id',$booking_data)
                ->where('category','Greige')
                ->select('created_at')
                ->orderby('id','Desc')
                ->first();
                
                if($booking_master_data != null){
                    $greige_date = date('d-M-y',strtotime($booking_master_data->created_at));
                }else{
                    $greige_date = '';
                }
                
            }else{
                $greige_date = date('d-M-y',strtotime($bookingMaster[0]->created_at));
            } 
        }

        
        // dd($booking_ref);
        if($reportType == 'Thread'){
            $query = DB::table('mr_booking_details as mbd')
            ->where('booking_id', $booking_info->id)
            ->select('mbd.crl_id','mbd.tape_id','mbd.size_id','mbd.size_length','mbd.shade_id','mbd.tex_id','mbd.qty','mbd.garment_qty','mbd.unit_consumption','mbd.price','mbd.description','mbd.brand','mbd.po_id');
            if ($booking_category == 'Assort') {
                $query->leftJoin('mr_purchase_order as mpo', 'mbd.po_id', '=','mpo.po_id')
                ->addSelect('mpo.remarks as pc_nine','mpo.clr_id as pcnine_color_id','mpo.po_qty as po_garment_qty');
            }
            $query = $query->get();
            $getDetails = $query->groupBy('crl_id')->map(function($q,$key){
                $colorGroup = new stdClass;
                $colorGroup->colors = collect($q)->groupBy('shade_id')->map(function ($i) {
                    $shadeGroup = new stdClass;
                    $shadeGroup->shades = collect($i);
                    $shadeGroup->shadeRowSpan = collect($i)->count();
                    return $shadeGroup;
                })->values()->all();
                $colorGroup->colorRowSpan = collect($q)->count();
                return $colorGroup;
            })->values();

            // dd($getDetails);
        }else if($reportType == 'Others'){
            $getDetails = $bookingDetails;
            // dd($getDetails);
           
        }else{
            $query = DB::table('mr_booking_details as mbd')
            ->where('booking_id', $booking_info->id)
            ->select('mbd.crl_id','mbd.tape_id','mbd.size_id','mbd.size_length','mbd.shade_id','mbd.tex_id','mbd.qty','mbd.garment_qty','mbd.unit_consumption','mbd.price','mbd.description','mbd.brand','mbd.po_id','mbd.teeth_color','mbd.puller_color');
            if ($booking_category == 'Assort') {
                $query->leftJoin('mr_purchase_order as mpo', 'mbd.po_id', '=','mpo.po_id')
                ->addSelect('mpo.remarks as pc_nine','mpo.clr_id as pcnine_color_id','mpo.po_qty as po_garment_qty');
            }
            $getDetails = $query->get();
            // dd($getDetails);
            $getDetails = collect( $getDetails)->chunk(10);

        }
        
        // if ($booking_category == 'Assort') {
        //         $query->leftJoin('mr_purchase_order as mpo', 'mbd.po_id', '=','mpo.po_id')
        //         ->addSelect('mpo.remarks as pc_nine','mpo.clr_id as pcnine_color_id','mpo.po_qty as garment_qty');
        // }
        
        // dd($getDetails);
        // $getTex = DB::table('mr_sup_contact_person_info')
        //     ->get()
        //     ->keyBy('id');

        //  dd($booking_cat_id,$booking_item_id);
        // $suppliers = supplier_by_id();
        // $getSupContact = DB::table('mr_sup_contact_person_info')
        //     ->get()
        //     ->keyBy('scp_id');

        //  dd($suppliers,$getSupContact);
        $getTex = thread_tex_by_id();
        $getShade =thread_shade_by_id();
        $color = material_color_by_id();
        $size = size_by_id();
        $brandList = brand_by_id();
        $getSeason = season_by_id();
        $tape_color = tape_color_by_id();
        $article = article_by_id();
        
        $styleWash = $data['styleWash'];
        $garment_exfactory_date = $data['garment_exfactory_date'];
        $bookingTerms = $data['bookingTerms'];
        $userName = $data['userName'];
        // $totalBooking = $data['totalBooking'];
        // $totalPrice = $data['totalPrice'];                
        $uniqueBooking = $data['uniqueBooking'];
        $orderQty = $data['orderQty'];
        // dd($reportType);
        // switch (true) {
        //     case ($booking_cat_id==1):
        //         //Fabric 
        //         $reportDetails = view('merch.order_booking.order_po_booking.get_fabric_report', compact('bookingDetails','totalBooking', 'totalPrice', 'uniqueBooking', 'orderQty', 'getDetails', 'color', 'size','booking_category','brandList','getSeason','color','buyer_id'))->render();
        //         break;
        //     case ($booking_cat_id== 2 && $booking_item_id == 26):
        //         //zipper 
        //         $reportDetails = view('merch.order_booking.order_po_booking.get_zipper_report', compact('bookingDetails','totalBooking', 'totalPrice', 'uniqueBooking', 'orderQty', 'getDetails', 'color', 'size', 'tape_color','booking_category','brandList','getSeason','color'))->render();
        //         break;
        //     case ($booking_cat_id== 2 && $booking_item_id == 167):
        //         //Thread 
        //         $reportDetails = view('merch.order_booking.order_po_booking.get_thread_report', compact('bookingDetails','totalBooking', 'totalPrice', 'uniqueBooking', 'orderQty', 'getDetails', 'color', 'size', 'getTex','getShade','booking_category','brandList','getSeason','color'))->render();
        //         break;
        //     default:
        //         //Others 
        //         $reportDetails = view('merch.order_booking.order_po_booking.get_others_report', compact('bookingDetails','totalBooking', 'totalPrice', 'uniqueBooking', 'orderQty', 'getDetails', 'color', 'size', 'getTex','booking_category','brandList','getSeason','color'))->render();  
        // }
        switch ($reportType) {
            case 'Fabric':
                $bookingMasterInformation = view("merch.order_booking.order_po_booking.get_fabric_booking_master_information", compact('garment_exfactory_date','bookingMaster','booking_category','styleWash','userName','item_name','greige_date'))->render();
                // $reportDetails = view('merch.order_booking.order_po_booking.get_fabric_report', compact('bookingDetails','totalBooking', 'totalPrice', 'uniqueBooking', 'orderQty', 'getDetails', 'color', 'size','booking_category','brandList','getSeason','color','buyer_id'))->render();
                $reportDetails = view('merch.order_booking.order_po_booking.get_fabric_report', compact('bookingDetails','uniqueBooking', 'orderQty', 'getDetails', 'color', 'size','booking_category','brandList','getSeason','color','buyer_id','article'))->render();
                break;
            case 'Zipper':
                $bookingMasterInformation = view("merch.order_booking.order_po_booking.get_other_booking_master_information", compact('bookingMaster','booking_category','styleWash','userName','item_name'))->render();
                // $reportDetails = view('merch.order_booking.order_po_booking.get_zipper_report', compact('bookingDetails','totalBooking', 'totalPrice', 'uniqueBooking', 'orderQty', 'getDetails', 'color', 'size', 'tape_color','booking_category','brandList','getSeason','color','buyer_id'))->render();
                $reportDetails = view('merch.order_booking.order_po_booking.get_zipper_report', compact('bookingDetails', 'uniqueBooking', 'orderQty', 'getDetails', 'color', 'size', 'tape_color','booking_category','brandList','getSeason','color','buyer_id','article'))->render();
                break;
            case 'Thread':
                $bookingMasterInformation = view("merch.order_booking.order_po_booking.get_other_booking_master_information", compact('bookingMaster','booking_category','styleWash','userName','item_name'))->render();
                // $reportDetails = view('merch.order_booking.order_po_booking.get_thread_report', compact('bookingDetails','totalBooking', 'totalPrice', 'uniqueBooking', 'orderQty', 'getDetails', 'color', 'size', 'getTex','getShade','booking_category','brandList','getSeason','color','buyer_id'))->render();
                $reportDetails = view('merch.order_booking.order_po_booking.get_thread_report', compact('bookingDetails', 'uniqueBooking', 'orderQty', 'getDetails', 'color', 'size', 'getTex','getShade','booking_category','brandList','getSeason','color','buyer_id','article'))->render();
                break;
            default:
                 //Others 
                 $bookingMasterInformation = view("merch.order_booking.order_po_booking.get_other_booking_master_information", compact('bookingMaster','booking_category','styleWash','userName','item_name'))->render();
                //  $reportDetails = view('merch.order_booking.order_po_booking.get_others_report', compact('bookingDetails','totalBooking', 'totalPrice', 'uniqueBooking', 'orderQty', 'getDetails', 'color', 'size', 'getTex','booking_category','brandList','getSeason','color','buyer_id'))->render();  
                 $reportDetails = view('merch.order_booking.order_po_booking.get_others_report', compact('bookingDetails', 'uniqueBooking', 'orderQty', 'getDetails', 'color', 'size', 'getTex','booking_category','brandList','getSeason','color','buyer_id','article'))->render();  
        }

      
        // dd($bookingDetails);
     
        return view("merch.order_booking.order_po_booking.order_po_booking_report", compact('bookingMaster','bookingMasterInformation','reportDetails','bookingTerms','styleWash', 'userName'));
    }

    public function bookingPdfExcelReport($booking_id,$type)
    {  
        $data = $this->bookingReportData($booking_id);
        
        $booking_info = $data['booking_info'];          
        // $booking_items_id = $booking_info->mr_cat_item_id;     
        $booking_order_id = $booking_info->order_id;     
        $bookingMaster = $data['bookingMaster'];
        $bookingDetails = $data['bookingDetails'];
        $buyer_id = $bookingMaster[0]->mr_buyer_b_id;
        $booking_category = $data['booking_category'];
        $reportType = $data['reportType'];
        // dd($booking_item_id,$bookingDetails);
        $mr_booking_ids = collect($bookingDetails)->pluck('id')->unique();
        $items = collect($bookingDetails)->pluck('item_name','mr_cat_item_id')->unique();
        if(sizeof($items)>1){
            $item_name = implode(', ', $items->all());
        }else{
            $item_name = $items->first();
        }
        $booking_items_id = $items->keys();
        // dd($booking_items_id,$booking_order_id);

        
        if($reportType == 'Fabric'){
            if ($booking_category == 'Assort') {
                $booking_data = DB::table('mr_booking')
                ->where('order_id',$booking_order_id)
                ->whereIn('mr_cat_item_id',$booking_items_id)
                ->select('mr_booking_id')
                ->get()->pluck('mr_booking_id');

                $booking_master_data = DB::table('mr_booking_masters')
                ->whereIn('mr_booking_id',$booking_data)
                ->where('category','Greige')
                ->select('created_at')
                ->orderby('id','Desc')
                ->first();
                
                if($booking_master_data != null){
                    $greige_date = date('d-M-y',strtotime($booking_master_data->created_at));
                }else{
                    $greige_date = '';
                }
                
            }else{
                $greige_date = date('d-M-y',strtotime($bookingMaster[0]->created_at));
            } 
        }

        
        // dd($booking_ref);
        if($reportType == 'Thread'){
            $query = DB::table('mr_booking_details as mbd')
            ->where('booking_id', $booking_info->id)
            ->select('mbd.crl_id','mbd.tape_id','mbd.size_id','mbd.size_length','mbd.shade_id','mbd.tex_id','mbd.qty','mbd.garment_qty','mbd.unit_consumption','mbd.price','mbd.description','mbd.brand','mbd.po_id');
            if ($booking_category == 'Assort') {
                $query->leftJoin('mr_purchase_order as mpo', 'mbd.po_id', '=','mpo.po_id')
                ->addSelect('mpo.remarks as pc_nine','mpo.clr_id as pcnine_color_id','mpo.po_qty as po_garment_qty');
            }
            $query = $query->get();
            $getDetails = $query->groupBy('crl_id')->map(function($q,$key){
                $colorGroup = new stdClass;
                $colorGroup->colors = collect($q)->groupBy('shade_id')->map(function ($i) {
                    $shadeGroup = new stdClass;
                    $shadeGroup->shades = collect($i);
                    $shadeGroup->shadeRowSpan = collect($i)->count();
                    return $shadeGroup;
                })->values()->all();
                $colorGroup->colorRowSpan = collect($q)->count();
                return $colorGroup;
            })->values();

            // dd($getDetails);
        }else if($reportType == 'Others'){
            $getDetails = $bookingDetails;
            // dd($getDetails);
           
        }else{
            $query = DB::table('mr_booking_details as mbd')
            ->where('booking_id', $booking_info->id)
            ->select('mbd.crl_id','mbd.tape_id','mbd.size_id','mbd.size_length','mbd.shade_id','mbd.tex_id','mbd.qty','mbd.garment_qty','mbd.unit_consumption','mbd.price','mbd.description','mbd.brand','mbd.po_id','mbd.teeth_color','mbd.puller_color');
            if ($booking_category == 'Assort') {
                $query->leftJoin('mr_purchase_order as mpo', 'mbd.po_id', '=','mpo.po_id')
                ->addSelect('mpo.remarks as pc_nine','mpo.clr_id as pcnine_color_id','mpo.po_qty as po_garment_qty');
            }
            $getDetails = $query->get();
            // dd($getDetails);
            $getDetails = collect( $getDetails)->chunk(10);

        }
        
      
        $getTex = thread_tex_by_id();
        $getShade =thread_shade_by_id();
        $color = material_color_by_id();
        $size = size_by_id();
        $brandList = brand_by_id();
        $getSeason = season_by_id();
        $tape_color = tape_color_by_id();
        $article = article_by_id();
        
        $styleWash = $data['styleWash'];
        $bookingTerms = $data['bookingTerms'];
        $userName = $data['userName'];
        // $totalBooking = $data['totalBooking'];
        // $totalPrice = $data['totalPrice'];                
        $uniqueBooking = $data['uniqueBooking'];
        $orderQty = $data['orderQty'];
       
        switch ($reportType) {
            case 'Fabric':
                $bookingMasterInformation = view("merch.order_booking.order_po_booking.get_fabric_booking_master_information", compact('bookingMaster','booking_category','styleWash','userName','item_name','greige_date'))->render();
                // $reportDetails = view('merch.order_booking.order_po_booking.get_fabric_report', compact('bookingDetails','totalBooking', 'totalPrice', 'uniqueBooking', 'orderQty', 'getDetails', 'color', 'size','booking_category','brandList','getSeason','color','buyer_id'))->render();
                $reportDetails = view('merch.order_booking.order_po_booking.get_fabric_report', compact('bookingDetails','uniqueBooking', 'orderQty', 'getDetails', 'color', 'size','booking_category','brandList','getSeason','color','buyer_id','article'))->render();
                break;
            case 'Zipper':
                $bookingMasterInformation = view("merch.order_booking.order_po_booking.get_other_booking_master_information", compact('bookingMaster','booking_category','styleWash','userName','item_name'))->render();
                // $reportDetails = view('merch.order_booking.order_po_booking.get_zipper_report', compact('bookingDetails','totalBooking', 'totalPrice', 'uniqueBooking', 'orderQty', 'getDetails', 'color', 'size', 'tape_color','booking_category','brandList','getSeason','color','buyer_id'))->render();
                $reportDetails = view('merch.order_booking.order_po_booking.get_zipper_report', compact('bookingDetails', 'uniqueBooking', 'orderQty', 'getDetails', 'color', 'size', 'tape_color','booking_category','brandList','getSeason','color','buyer_id','article'))->render();
                break;
            case 'Thread':
                $bookingMasterInformation = view("merch.order_booking.order_po_booking.get_other_booking_master_information", compact('bookingMaster','booking_category','styleWash','userName','item_name'))->render();
                // $reportDetails = view('merch.order_booking.order_po_booking.get_thread_report', compact('bookingDetails','totalBooking', 'totalPrice', 'uniqueBooking', 'orderQty', 'getDetails', 'color', 'size', 'getTex','getShade','booking_category','brandList','getSeason','color','buyer_id'))->render();
                $reportDetails = view('merch.order_booking.order_po_booking.get_thread_report', compact('bookingDetails', 'uniqueBooking', 'orderQty', 'getDetails', 'color', 'size', 'getTex','getShade','booking_category','brandList','getSeason','color','buyer_id','article'))->render();
                break;
            default:
                 //Others 
                 $bookingMasterInformation = view("merch.order_booking.order_po_booking.get_other_booking_master_information", compact('bookingMaster','booking_category','styleWash','userName','item_name'))->render();
                //  $reportDetails = view('merch.order_booking.order_po_booking.get_others_report', compact('bookingDetails','totalBooking', 'totalPrice', 'uniqueBooking', 'orderQty', 'getDetails', 'color', 'size', 'getTex','booking_category','brandList','getSeason','color','buyer_id'))->render();  
                 $reportDetails = view('merch.order_booking.order_po_booking.get_others_report', compact('bookingDetails', 'uniqueBooking', 'orderQty', 'getDetails', 'color', 'size', 'getTex','booking_category','brandList','getSeason','color','buyer_id','article'))->render();  
        }
        if ($type == 'pdf') {
            $pdf = PDF::loadView('merch.order_booking.order_po_booking.order_po_booking_report_pdf', compact('bookingMaster','bookingMasterInformation','reportDetails','bookingTerms','styleWash', 'userName'));
            return $pdf->download('order-po-booking-'.$booking_id.'.pdf');
        }

        if ($type == 'excel') {
            $filename = 'order-po-booking-Report.xlsx';
            return Excel::download(new OrderPOBookingReportExcel($data), $filename);
        }
      
   
      
    }

    protected function bookingReportData($booking_id)
    {
        $data = [];
        $bookingMaster = DB::table('mr_booking_masters as a')
        ->select([
            'a.*',
            'b.sup_id',
            'b.sup_name',
            'mscpi.scp_details',
            'c.b_name',
            'd.hr_unit_name',
            'd.hr_unit_address',
            'd.hr_unit_telephone',
            'd.hr_unit_logo',
        ])
        ->leftJoin('mr_supplier as b', 'a.booking_supplier_id', 'b.sup_id')
        ->leftJoin('mr_sup_contact_person_info as mscpi', 'b.sup_id', 'mscpi.sup_id')
        ->leftJoin('mr_buyer as c', 'a.mr_buyer_b_id', 'c.b_id')
        ->leftJoin('hr_unit as d', 'a.unit_id', 'd.hr_unit_id')
        ->where('a.mr_booking_id', $booking_id)
        ->get();

        $booking_category = $bookingMaster[0]->category;
        $booking_info = DB::table('mr_booking as a')
            ->where('a.mr_booking_id', $booking_id)
            ->first();

        $booking_type = $booking_info->booking_type;
        $booking_cat_id = $booking_info->mr_cat_item_mcat_id;
        $booking_item_id = $booking_info->mr_cat_item_id;
        $reportType = 'Others';

        switch (true) {
            case ($booking_cat_id==1):
                $reportType = 'Fabric';
                break;
            case ($booking_cat_id== 2 && ($booking_item_id == 26 || $booking_item_id == 586)):
                //zipper 
                $reportType = 'Zipper';
                break;
            case ($booking_cat_id== 2 && $booking_item_id == 167):
                //Thread 
                $reportType = 'Thread';
                break;
            default:
                //Others 
                $reportType = 'Others';      
        }

        $query = DB::table('mr_booking as a')
        
            ->leftJoin('mr_order_entry as b', 'a.order_id', 'b.order_id')
            ->leftJoin('mr_style as c', 'b.mr_style_stl_id', 'c.stl_id')
            ->leftJoin('mr_cat_item as f', 'a.mr_cat_item_id', 'f.id')
            ->where('a.mr_booking_id', $booking_id);

            
        if ($booking_type == 'order_costing') {
            $query->leftJoin('mr_order_bom_costing_booking as h', 'a.mr_order_bom_costing_booking_id', 'h.id')
            ->leftJoin('mr_article as i', 'h.mr_article_id', 'i.id');
        }


        if ($booking_type == 'po_costing') {
            $query->leftJoin('mr_po_bom_costing_booking as h', 'a.mr_order_bom_costing_booking_id', 'h.id')
            ->leftJoin('mr_article as i', 'h.mr_article_id', 'i.id');
        }

        
        $query->select([
            'a.id',
            'a.mr_booking_id',
            'a.booking_qty',
            'a.booking_value',
            'a.size as greige_size',
            'a.booking_unit_price as greige_unit_price',
            'a.created_by',
            'a.mr_material_color_id',
            'a.mr_cat_item_id',
            'a.order_id',
            'a.qty as mr_booking_garment_qty',
            'a.delivery_date',
            'a.description',
            'a.booking_consumption',
            'b.order_code',
            'b.order_qty as greige_order_qty',
            'b.mr_season_se_id',
            'b.order_delivery_date',
            'c.stl_id',
            'c.stl_no',
            'c.stl_year',
            'c.mr_brand_br_id',
            'f.item_name',
            'h.consumption as greige_consumption',
            'h.extra_percent',
            'h.uom',
            'h.size as assort_size',
            'h.clr_id as assort_clr_id',
            'h.bom_term',
            'i.id as art_id',
            'i.construction',

        ]);

        if($reportType == 'Others'){
            $query->leftJoin('mr_booking_details as mbd', 'a.id', 'mbd.booking_id')
            ->addSelect('mbd.crl_id','mbd.tape_id','mbd.size_id','mbd.size_length','mbd.shade_id','mbd.tex_id','mbd.qty','mbd.garment_qty as details_gmt_qty','mbd.unit_consumption as details_consumption','mbd.price','mbd.description as details_description','mbd.brand','mbd.po_id');
        }

        // if ($booking_category == 'Assort') {
        //     $query->leftJoin('mr_booking_details as j', 'a.id', 'j.booking_id')
        //     ->addSelect('j.crl_id','j.size_id','j.size_length','j.shade_id','j.tex_id','j.qty','j.unit_consumption','j.price','j.description','j.brand','j.po_id');
        // }

        

        $bookingDetails = $query->get();

        
         $garment_exfactory_date = $bookingDetails->first()->order_delivery_date;

        // $garment_exfactory_date = $bookingDetails->first()->order_delivery_date;

        $styleId = $bookingDetails[0]->stl_id;

        $styleWash = DB::table('mr_stl_wash_type as a')
            ->select([
                'b.wash_name',
            ])
            ->leftJoin('mr_wash_type as b', 'b.id', 'a.mr_wash_type_id')
            ->where('a.mr_style_stl_id', $styleId)
            ->get()->pluck('wash_name')->toArray();
        $styleWash = implode(',', $styleWash);

        $supplier_id = $bookingMaster[0]->booking_supplier_id;
        if(!empty($bookingMaster[0]->booking_supplier_id)){
            $supplier_id = $bookingMaster[0]->booking_supplier_id;
        }else{
            $supplier_id = $bookingMaster[0]->mr_supplier_sup_id;
        }
        $delivery_date = date('d-M-y',strtotime($bookingDetails[0]->delivery_date)) ?? '';

        $supplier_data = Supplier::findOrFail($supplier_id);
        $supplier_bank = DB::table('supplier_bank_accounts as sb')
        ->select('sb.*','b.bank_name','br.branch_name','br.address','br.swift_code')
        ->join('bank as b','sb.bank_id','=','b.id')
        ->join('bank_branch as br','sb.bank_branch_id','=','br.id')
        ->where('sb.mr_supplier_id',$supplier_id)
        ->first();

        $bank_name = $bank_address = $bank_branch = $swift_code = '';
        $bank_name = $supplier_bank ? $supplier_bank->bank_name : '';
        $bank_address = $supplier_bank ? $supplier_bank->address : '';
        $bank_branch = $supplier_bank ? $supplier_bank->branch_name : '';
        $swift_code = $supplier_bank ? $supplier_bank->swift_code : '';
        $booking_date = $bookingMaster[0]->created_at ? date('d-M-y',strtotime($bookingMaster[0]->created_at)) : '';
        $replace_key_value = [$booking_date,$delivery_date,$bank_name,$bank_address,$bank_branch,$swift_code];

        $bookingTerms = $supplier_data ? ($supplier_data->terms_conditions ? str_replace($this->replace_key,$replace_key_value,$supplier_data->terms_conditions) : '') : '';



        $findUser = DB::table('users as a')
            ->select([
                'a.name',
            ])
            ->where('a.id', $bookingDetails[0]->created_by)
            ->get();
        $userName = $findUser[0]->name;

        // $totalBooking = 0;
        // $totalPrice = 0;

        // foreach ($bookingDetails as $booking) {

        //     $totalBooking += $booking->booking_qty;
        //     $totalPrice += $booking->booking_value;
        // }

        // dd($totalBooking);
        
        $uniqueBooking = array_unique(collect($bookingDetails)->sortBy('order_code')->pluck('order_code')->toArray());
        $orderQty = collect($bookingDetails)->sortBy('order_code')->pluck('order_qty')->toArray();

        $data['bookingMaster'] = $bookingMaster;
        $data['bookingDetails'] = $bookingDetails;
        $data['booking_category'] = $booking_category;
        $data['reportType'] = $reportType;
        $data['styleWash'] = $styleWash;
        $data['bookingTerms'] = $bookingTerms;

        $data['userName'] = $userName;
        $data['garment_exfactory_date'] = $garment_exfactory_date;
        // $data['totalBooking'] = $totalBooking;
        // $data['totalPrice'] = $totalPrice;
        $data['booking_info'] = $booking_info;

        $data['uniqueBooking'] = $uniqueBooking;
        $data['orderQty'] = $orderQty;

        return $data;

    }

    protected function bookingReportDataCopy($booking_id)
    {
        $data = [];
        $bookingDetails = DB::table('mr_booking as a')
            ->select([
                'a.mr_booking_id',
                'a.created_by',
                'a.booking_qty',
                'a.booking_unit_price',
                'a.currency',
                'a.size',
                'a.booking_value',
                'a.delivery_date',
                'a.qty as mr_booking_garment_qty',
                'k.hr_unit_name',
                'k.hr_unit_address',
                'k.hr_unit_telephone',
                'k.hr_unit_logo',
                'c.stl_no',
                'c.stl_id',
                'd.sup_id',
                'd.sup_name',
                'mscpi.scp_details',
                'f.b_name',
                'b.order_code',
                'g.item_name',
                'c.stl_description',
                'i.construction',
                'j.clr_name',
                'h.bom_term',
                'h.bom_term',
                'h.uom',
                'b.order_qty',
                'h.tex_count',

            ])
            ->leftJoin('mr_order_entry as b', 'a.order_id', 'b.order_id')
            ->leftJoin('mr_style as c', 'b.mr_style_stl_id', 'c.stl_id')
            ->leftJoin('mr_supplier as d', 'a.mr_supplier_sup_id', 'd.sup_id')
            ->leftJoin('mr_sup_contact_person_info as mscpi', 'd.sup_id', 'mscpi.sup_id')
            ->leftJoin('mr_buyer as f', 'b.mr_buyer_b_id', 'f.b_id')
            ->leftJoin('mr_cat_item as g', 'a.mr_cat_item_id', 'g.id')
            ->leftJoin('mr_order_bom_costing_booking as h', 'a.mr_order_bom_costing_booking_id', 'h.id')
            ->leftJoin('mr_article as i', 'h.mr_article_id', 'i.id')
            ->leftJoin('mr_material_color as j', 'a.mr_material_color_id', 'j.clr_id')
            ->leftJoin('hr_unit as k', 'b.unit_id', 'k.hr_unit_id')

            ->where('a.mr_booking_id', $booking_id)

            ->get();
        // dd($bookingDetails);
        $styleId = $bookingDetails[0]->stl_id;

        $styleWash = DB::table('mr_stl_wash_type as a')
            ->select([
                'b.wash_name',
            ])
            ->leftJoin('mr_wash_type as b', 'b.id', 'a.mr_wash_type_id')
            ->where('a.mr_style_stl_id', $styleId)
            ->get()->pluck('wash_name')->toArray();
        $styleWash = implode(',', $styleWash);

        $supplier_id = $bookingDetails[0]->sup_id;
        // $bookingTerms = DB::table('mr_booking_terms')
        //     ->select([
        //         'term_title',
        //         'term_details',
        //         'status',
        //     ])
        //     ->where('supplier_id', $supplier_id)
        //     ->get();
        $delivery_date = $bookingDetails[0]->delivery_date ?? '';
        $supplier_data = Supplier::findOrFail($supplier_id);
        $supplier_bank = DB::table('supplier_bank_accounts as sb')
        ->select('sb.*','b.bank_name','br.branch_name','br.address','br.swift_code')
        ->join('bank as b','sb.bank_id','=','b.id')
        ->join('bank_branch as br','sb.bank_branch_id','=','br.id')
        ->where('sb.mr_supplier_id',$supplier_id)
        ->first();

        $bank_name = $bank_address = $bank_branch = $swift_code = '';
        $bank_name = $supplier_bank ? $supplier_bank->bank_name : '';
        $bank_address = $supplier_bank ? $supplier_bank->address : '';
        $bank_branch = $supplier_bank ? $supplier_bank->branch_name : '';
        $swift_code = $supplier_bank ? $supplier_bank->swift_code : '';
        $replace_key_value = [$delivery_date,$bank_name,$bank_address,$bank_branch,$swift_code];

        $bookingTerms = $supplier_data ? ($supplier_data->terms_conditions ? str_replace($this->replace_key,$replace_key_value,$supplier_data->terms_conditions) : '') : '';



        $findUser = DB::table('users as a')
            ->select([
                'a.name',
            ])
            ->where('a.id', $bookingDetails[0]->created_by)
            ->get();
        $userName = $findUser[0]->name;

        $totalBooking = 0;
        $totalPrice = 0;

        foreach ($bookingDetails as $booking) {

            $totalBooking += $booking->booking_qty;
            $totalPrice += $booking->booking_value;
        }

        $currency = $bookingDetails[0]->currency;

        switch ($currency) {
            case "USD":
                $currency_1 = ' dollar';
                $cuSymbol = '$';
                break;
            case "GBP":
                $currency_1 = ' pound';
                $cuSymbol = '£';
                       break;
            case "EUR":
                $currency_1 = ' euro';
                $cuSymbol = '€';
                break;
            case "TK":
                $currency_1 = ' taka';
                $cuSymbol = '৳';
                break;
        }
        $words = convert_number_to_words(round($totalPrice, 2), $currency);
        if (strpos($words, ' and ')) {
            $words = explode(" and", $words);
            $amountInWords = $words[0] . ' ' . $currency_1 . ' and ' . $words[1];

        } else {
            $amountInWords = $words . ' ' . $currency_1;
        }

        $amountInWords = ucfirst($amountInWords);
        $uniqueBooking = array_unique(collect($bookingDetails)->sortBy('order_code')->pluck('order_code')->toArray());
        $orderQty = collect($bookingDetails)->sortBy('order_code')->pluck('order_qty')->toArray();

        $data['bookingDetails'] = $bookingDetails;
        $data['styleWash'] = $styleWash;
        $data['bookingTerms'] = $bookingTerms;

        $data['userName'] = $userName;
        $data['amountInWords'] = $amountInWords;
        $data['totalBooking'] = $totalBooking;
        $data['totalPrice'] = $totalPrice;
        $data['currency'] = $currency;
        $data['cuSymbol'] = $cuSymbol;
        $data['uniqueBooking'] = $uniqueBooking;
        $data['orderQty'] = $orderQty;

        return $data;

    }

}
