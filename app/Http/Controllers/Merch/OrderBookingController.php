<?php

namespace App\Http\Controllers\Merch;

use App\Http\Controllers\Controller;
use App\Models\Merch\MrBooking;
use App\Models\Merch\MrBookingDetail;
use App\Models\Merch\MrBookingMaster;
use App\Models\Merch\MrBookingSizeDetail;
use App\Models\Merch\MrSupplierShade;
use App\Models\Merch\TexCount;
use App\Models\StoreInventory\StInventory;
use App\Models\StoreInventory\StStocks;
use App\Models\StoreInventory\StockBooking;
use App\Repository\Merch\BookingPiRepository;
use App\Services\Merch\BookingPiService;
use App\Services\Merch\NewBookingService;
use DB,TableActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
class OrderBookingController extends Controller
{
    protected $bookingPiService;
    protected $bookingPiRepository;
    protected $newBookingService;

    public function __construct(BookingPiService $bookingPiService, BookingPiRepository $bookingPiRepository, NewBookingService $newBookingService)
    {
        $this->bookingPiService = $bookingPiService;
        $this->bookingPiRepository = $bookingPiRepository;
        $this->newBookingService = $newBookingService;
        // ini_set('max_execution_time', 120);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        // return view('merch.order_booking.create');
        return view('merch.index');
    }

    public function createAttributes()
    {
        $result['type'] = 'error';
        try {
            $unit = unit_by_id();
            unset($unit[4], $unit[5]);
            $data['unit'] = $unit->values();
            $data['uom'] = DB::table('uom')->select('id', 'measurement_short_name', 'rhinestone_uom')->get();
            $data['buyer'] = collect(buyer_by_id())->values();
            $suppliers = supplier_by_id();
            $data['supplier'] = collect($suppliers)->whereNotNull('sup_name')->where('sup_name', '!=', '')->values();
            $data['booking_supplier'] = collect($suppliers)->where('status', 1)->values();
            // $supItems = DB::table('mr_supplier_item_type')->get();
            // $data['supplier_items'] = collect($supItems)->groupBy('mr_supplier_sup_id', true)->map(function ($q) {
            //     return $q->pluck('mcat_id');
            // });
            $data['carton_types'] = collect(carton_by_id())->values();
            $data['brands'] = collect(brand_by_id())->values();
            $data['date'] = date('Y-m-d');
            $result['values'] = $data;
            $result['type'] = 'success';
        } catch (\Exception $e) {
            $result['message'] = $e->getMessage();
        }
        return response()->json($result);
    }

    public function store(Request $request)
    {
        $result['type'] = 'error';
        DB::beginTransaction();
        try {

            $input = $request->all();
            $randOrder = rand(0, 10000);
            $total_require_qty = 0;
            $total_booking_qty = 0;
            $total_booking_value = 0;
            $items = ['Thread', 'D-CORE', 'Zipper', 'Hidden Zipper', 'Drawcord','Draw Cord'];
            foreach ($request->data as $bookData) {

                foreach ($bookData['orderDetails'] as $details) {
                    if (in_array($details['orderBom']['item_name'], $items)) {
                        $total_require_qty += $details['orderBom']['total_booking_require_qty'] ?? 0;
                        $total_booking_qty += $details['orderBom']['total_booking_qty'] ?? 0;
                    } else {
                        $total_booking_qty += $details['orderBom']['booking_qty'] ?? 0;
                    }
                    $total_booking_value += $details['orderBom']['total_booking_value'] ?? 0;
                }
            }

            $total_booking_qty = $request->total_booking_qty ?? $total_booking_qty;
            $total_require_qty = $request->total_booking_require_qty ?? $total_require_qty;
            $total_booking_value = $request->total_booking_value ?? $total_booking_value;

            // dd($total_require_qty,$total_booking_qty,$total_booking_value,$request->all());
            $library_type = isset($request->library_type)  ? $request->library_type : 1;
            $bookingID = $randOrder . date('ymd') . $request->booking_supplier_id;
            $costingSupplier = is_array($request->supplier_id) ? implode(",", $request->supplier_id) : $request->supplier_id;

            $bookingInsertId = DB::table('mr_booking_masters')
                ->insertGetId([
                    'mr_booking_id' => $bookingID,
                    'mr_buyer_b_id' => $request->buyer_id,
                    'unit_id' => $request->unit_id,
                    'mr_supplier_sup_id' => $costingSupplier,
                    'booking_supplier_id' => $request->booking_supplier_id,
                    'delivery_date' => $request->shipment_date,
                    'mr_team_id' => null,
                    'remarks' => $request->remarks,
                    'total_booking_qty' => $total_booking_qty,
                    'total_booking_value' => $total_booking_value,
                    'zipper_uom' => $request->zipper_uom ?? '',
                    'created_by' => auth()->id(),
                    'created_at' => date('Y-m-d H:i:s'),
                    'booking_status' => $total_require_qty <= $total_booking_qty ? 1 : 2,
                    'library_type' => $library_type,
                    'notify_unit_id' => isset($request->notify_unit_id) ? $request->notify_unit_id : null,
                ]);

            if(isset($request->auto_pi) && $request->auto_pi == true){
                $piNo = $randOrder . date('ymd') . $request->booking_supplier_id;
                // create PI
                $pi_master = collect($input)->only(["unit_id", "remarks"])
                ->merge(["pi_no" => $piNo,
                    "ship_mode" => 4, // 4 = Land/Road
                    "pi_date" => date('Y-m-d'),
                    "pi_category" => 'Local',
                    "total_pi_qty" => $total_booking_qty,
                    "total_pi_value" => $total_booking_value,
                    "booking_master_id" => $bookingInsertId,
                    "mr_buyer_b_id" => $request->buyer_id,
                    "mr_supplier_sup_id" => $request->booking_supplier_id,
                    "block_pi_id" => null,
                    "contract_id" => null,
                    "sc_amend_id" => null,
                    'create_status' => 2, // 2 for auto pi
                    "pi_status" => "Active",
                    'status' => 3,
                    'sent_date' => date('Y-m-d'),
                    'created_by'=>auth()->user()->id,
                    'library_type' => $library_type
                    ])->all();

                // process pi master
                $pi_master_id = $this->bookingPiRepository->storePiMaster($pi_master);
            }
            $poids = [];
            foreach ($request->data as $bookingdetails) {
                $item_description = $bookingdetails['item_description'];

                foreach ($bookingdetails['orderDetails'] as $bookItemdetails) {
                    $zipper_std_data = (object)[];
                    if ($request->buyer_id == 68 && ($bookItemdetails['orderBom']['item_name'] == 'Zipper' || $bookItemdetails['orderBom']['item_name'] == 'Hidden Zipper')) {
                        $zipper_std_data->standard_size = $bookingdetails['standard_size'] ?? '';
                        $zipper_std_data->standard_price = $bookingdetails['standard_price'] ?? '';
                        $zipper_std_data->increase_price = $bookingdetails['increase_price'] ?? '';
                    }

                    $bookingdetail = $bookItemdetails['orderBom'];
                    if ($bookingdetail['booking_qty'] > 0) {
                        // $bookingID = $randOrder . $request->supplier_id;
                        $order_booking_qty = 0;
                        if (in_array($details['orderBom']['item_name'], $items)) {
                            $order_booking_qty += $bookingdetail['total_booking_qty'] ?? 0;
                            if (in_array($bookingdetail['item_name'],['Zipper','Hidden Zipper','Drawcord','Draw Cord'])) {
                                $booking_unit_price = $bookingdetail['booking_unit_price'];
                            } else {
                                $booking_unit_price = $bookingdetail['total_booking_price'];
                            }
                        } else {
                            $order_booking_qty += $bookingdetail['booking_qty'] ?? 0;
                            $booking_unit_price = $bookingdetail['precost_unit_price'];
                        }

                        $mr_booking = MrBooking::where(['order_id' => $bookingdetail['order_id'], 'booking_status' => 3]);
                        $amendment = $mr_booking->count();
                        $mr_booking->update(['booking_status' => 1]);

                        $order_po_color = [];
                        if(in_array($bookingdetail['item_name'],['Zipper','Hidden Zipper','Drawcord','Draw Cord']))
                        {
                            $order_po_color = collect($bookItemdetails['orderPo'])
                                ->groupBy('clr_id')
                                ->map(fn($group) => $group->flatMap->po_details->unique()->values()->toArray())
                                ->toArray(); 
                            
                        }
                        $id = DB::table('mr_booking')
                            ->insertGetId([
                                'booking_master_id' => $bookingInsertId,
                                'mr_booking_id' => $bookingID,
                                'mr_order_bom_costing_booking_id' => $bookingdetail['id'],
                                'mr_cat_item_id' => $bookingdetail['mr_cat_item_id'],
                                'mr_cat_item_mcat_id' => $bookingdetail['mr_material_category_mcat_id'],
                                'mr_material_color_id' => $bookingdetail['clr_id'],
                                'size' => $bookingdetail['size'],
                                'qty' => $bookingdetail['garments_qty'],
                                'req_qty' => $bookingdetail['total_booking_require_qty'],
                                'booking_qty' => $order_booking_qty,
                                'booking_value' => $bookingdetail['total_booking_value'],
                                'booking_consumption' => (!in_array($bookingdetail['item_name'], $items)) ? $bookingdetail['unit_consumption'] : $bookingdetail['total_booking_consumption'],
                                'booking_unit_price' => $booking_unit_price,
                                'mr_supplier_sup_id' => $request->booking_supplier_id,
                                'delivery_date' => $request->shipment_date,
                                'order_id' => $bookingdetail['order_id'],
                                'currency' => $bookingdetail['currency'],
                                'art_id' => $bookingdetail['mr_article_id'],
                                'created_by' => auth()->id(),
                                'booking_type' => $bookingdetail['booking_type'],
                                'depends_on' => $bookingdetail['depends_on'] ?? 0,
                                'uom' => $bookingdetails['uom_measurement_id'] ?? null,
                                'description' => $item_description,
                                'created_at' => date('Y-m-d H:i:s'),
                                'booking_status' => $amendment > 0 ? 4 : ($bookingdetail['total_booking_require_qty'] <= $order_booking_qty ? 1 : 2),
                                'zipper_std_data' => json_encode($zipper_std_data),
                                'po_details' => json_encode($order_po_color)
                            ]);

                        if(isset($pi_master_id)){
                            // pi details create
                            $pi_details_id = DB::table('cm_pi_details')->insertGetId([
                                'pi_id'=>$pi_master_id,
                                'booking_id'=>$id,
                                'hs_code'=> '',
                                'order_id'=>$bookingdetail['order_id'],
                                'mr_supplier_sup_id'=>$request->booking_supplier_id,
                                'mr_order_bom_costing_booking_id'=>$bookingdetail['id'],
                                'mr_cat_item_mcat_id'=>$bookingdetail['mr_material_category_mcat_id'],
                                'mr_cat_item_id'=>$bookingdetail['mr_cat_item_id'],
                                'depends_on'=>$bookingdetail['depends_on'],
                                'clr_id'=> $bookingdetail['clr_id'],
                                'art_id'=>$bookingdetail['mr_article_id'],
                                'size'=>$bookingdetail['size'],
                                'consumption'=>$bookingdetail['total_booking_consumption'],
                                'bk_consumption'=>$bookingdetail['total_booking_consumption'],
                                'uom'=>$bookingdetails['uom_measurement_id'] ?? null,
                                'req_qty'=>$bookingdetail['total_booking_require_qty'],
                                'booking_qty'=>$order_booking_qty,
                                'currency'=> $bookingdetail['currency'],
                                'delivery_date'=>$request->shipment_date,
                                'pi_qty'=> $order_booking_qty,
                                'pi_unit_price'=> $booking_unit_price,
                                'bk_unit_price'=> $booking_unit_price,
                                'bk_value'=> $bookingdetail['total_booking_value'],
                                'pi_value'=> $bookingdetail['total_booking_value'],
                                'garments_qty' => $bookingdetail['garments_qty'],
                                'description' => $item_description,
                                'contract_id' => null,
                                'sc_amend_id' => null,
                                'po_details' => json_encode($order_po_color)
                            ]);
                        }

                        if ($bookingdetail['item_name'] == 'Zipper' || $bookingdetail['item_name'] == 'Hidden Zipper' || $bookingdetail['item_name'] == 'Drawcord') {
                            $booking_status = 2;
                            if ($bookingdetail['total_booking_require_qty'] == $order_booking_qty) {
                                $booking_status = 1;
                            }
                            if ($bookingdetail['booking_type'] == 'po_costing') {
                                DB::table('mr_po_bom_costing_booking')->where('id', $bookingdetail['id'])->update(['booking_status' => $booking_status]);
                            } else {
                                DB::table('mr_order_bom_costing_booking')->where('id', $bookingdetail['id'])->update(['booking_status' => $booking_status]);
                            }

                        }

                        if ($bookingdetail['item_name'] == 'Thread' || $bookingdetail['item_name'] == 'D-CORE') {
                            if ($bookingdetail['booking_type'] == 'po_costing') {
                                DB::table('mr_po_bom_costing_booking')->where('id', $bookingdetail['id'])->update(['booking_status' => 1]);
                            } else {
                                DB::table('mr_order_bom_costing_booking')->where('id', $bookingdetail['id'])->update(['booking_status' => 1]);
                            }
                            foreach ($bookItemdetails['orderPo'] as $key => $po) {
                                if ($po['checked'] == true) {
                                    if($library_type == 1)
                                    {
                                        foreach ($po['shades'] as $key => $shade) {

                                            if (!empty($shade['shade_id'])) {
                                                $texes = collect($shade['tex'])->filter(function ($item) {
                                                    return $item['req_qty'] > 0 || $item['stock_booking_qty'] > 0;
                                                });

                                                foreach ($texes as $key => $value) {
                                                 
                                                    if (!empty($value['req_qty']) || $value['stock_booking_qty'] > 0) {

                                                        $poids[] = $po['po_id'];
                                                        $stockData = [];
                                                        if(isset($value['stock_data']) && $value['stock_booking_qty'] > 0)
                                                        {
                                                            // dd($value['stock_data']);
                                                            $stockBookingQty = $value['stock_booking_qty'];
                                                            $store_stock_data = DB::table('mbm_store_inventory.st_stocks as ss')
                                                             ->join('mbm_store_inventory.st_inventory as si',function($join){
                                                                $join->on('ss.order_id','=','si.order_id')
                                                                ->on('ss.shade_id','=','si.shade_id')
                                                                ->on('ss.tex_id','=','si.tex_id')
                                                                ->on('ss.thread_brand','=','si.thread_brand')
                                                                ->where('si.remaining_qty','>',0);
                                                            })
                                                            ->join('mr_order_entry as o','ss.order_id','o.order_id')
                                                            ->whereIn('ss.id',collect($value['stock_data'])->pluck('id')->all())
                                                            ->where('ss.stock','>',0)
                                                            ->selectRaw("ss.id,ss.stock,ss.booking_qty,o.order_code,si.id as sinv_id,si.remaining_qty")
                                                            ->get()->groupBy('id')->map(function($q){
                                                                $stock = $q->first();
                                                                return (Object)[
                                                                    'id' => $stock->id,
                                                                    'stock' => $stock->stock,
                                                                    'booking_qty' => $stock->booking_qty,
                                                                    'inventories' => $q->map(function($s){
                                                                        return (Object)[
                                                                            'sinv_id' => $s->sinv_id,
                                                                            'remaining_qty' => $s->remaining_qty
                                                                        ];
                                                                    })->values()
                                                                ];
                                                            })->values();
                                                          
                                                            $totalStock = $store_stock_data->sum('stock');

                                                            if ($stockBookingQty > $totalStock) {
                                                                 DB::rollback();
                                                                $result['message'] = $value['tex_name']." booking quantity ($stockBookingQty) is greater than available stock ($totalStock).";
                                                                return response()->json($result);
                                                            }

                                                            foreach ($store_stock_data as $row) {
                                                                if ($stockBookingQty <= 0) break;

                                                                // allocate qty at stock level
                                                                $allocate = min($stockBookingQty, $row->stock);

                                                                // distribute this allocation among inventories
                                                                $invAllocations = [];
                                                                $remainingAlloc = $allocate;

                                                                foreach ($row->inventories as $inv) {
                                                                    if ($remainingAlloc <= 0) break;

                                                                    $invAllocate = min($remainingAlloc, $inv->stock_qty);
                                                                    $invAllocations[] = [
                                                                        'sinv_id'        => $inv->sinv_id,
                                                                        'allocated_qty'  => $invAllocate,
                                                                    ];

                                                                    $remainingAlloc -= $invAllocate;
                                                                }

                                                                $stockData[] = [
                                                                    'stock_id'    => $row->id,
                                                                    'allocated'   => $allocate,
                                                                    'inventories' => $invAllocations,
                                                                ];

                                                                $stockBookingQty -= $allocate;
                                                            }

                                                        }
                                                        // dd('ok');
                                                        $booking_details = MrBookingDetail::create([
                                                            'booking_master_id' => $bookingInsertId,
                                                            'booking_id' => $id,
                                                            'po_id' => $po['po_id'],
                                                            'crl_id' => $po['clr_id'],
                                                            'shade_id' => $shade['shade_id'],
                                                            'unit_consumption' => $value['unit_consumption'],
                                                            'tex_id' => $value['id'],
                                                            'brand' => $value['brand'],
                                                            'size_length' => $value['length'],
                                                            'qty' => $value['req_qty'],
                                                            'req_qty' => $value['booking_req_qty'],
                                                            'garment_qty' => $po['qty'],
                                                            'price' => $value['price'],
                                                            'remarks' => $shade['remarks'],
                                                            'description' => $item_description,
                                                            'stock_data' => json_encode($stockData),
                                                            'stock_booking_qty' => $value['stock_booking_qty'],
                                                        ]);

                                                        if(count($stockData) > 0)
                                                        {
                                                            foreach ($stockData as $stData) {
                                                                if($stData['allocated'] > 0)
                                                                {
                                                                    $stockUpdate = StStocks::where('id', $stData['stock_id'])->lockForUpdate()->firstOrFail();
                                                                    if($stockUpdate)
                                                                    {
                                                                        if($stockUpdate->stock >= $stData['allocated'])
                                                                        {
                                                                            $stockUpdate->stock = $stockUpdate->stock - $stData['allocated'];
                                                                            $stockUpdate->booking_qty = ($stockUpdate->booking_qty??0) + $stData['allocated'];
                                                                            $stockUpdate->save();
                                                                        }else{
                                                                            DB::rollback();
                                                                            $result['message'] = $value['tex_name']." booking quantity (".$stData['allocated'].") is greater than available stock (".$stockUpdate->stock.").";
                                                                            return response()->json($result);
                                                                        }
                                                                        
                                                                    }
                                                                }
                                                                foreach ($stData['inventories'] as $key => $inv) {
                                                                    if($inv['allocated_qty'] > 0)
                                                                    {
                                                                        StockBooking::create([
                                                                            'st_stock_id' => $stData['stock_id'],
                                                                            'sinv_id' => $inv['sinv_id'],
                                                                            'order_id' => $bookingdetail['order_id'],
                                                                            'bom_id' => $bookingdetail['id'],
                                                                            'booking_type' => $bookingdetail['booking_type'],
                                                                            'subject_id' => $booking_details->id,
                                                                            'subject_type' => MrBookingDetail::class,
                                                                            'booking_qty' => $inv['allocated_qty'],
                                                                            'created_by' => auth()->user()->id
                                                                        ]);
                                                                        
                                                                        $stInventoryUpdate = StInventory::where('id', $inv['sinv_id'])->lockForUpdate()->firstOrFail();
                                                                        if($stInventoryUpdate)
                                                                        {
                                                                            $stInventoryUpdate->stock_qty = max(0,$stInventoryUpdate->stock_qty - $inv['allocated_qty']);
                                                                            $stInventoryUpdate->booking_qty = ($stInventoryUpdate->booking_qty??0) + $inv['allocated_qty'];
                                                                            $stInventoryUpdate->save();
                                                                        }
                                                                    }
                                                                }
                                                                
                                                            }

                                                        }

                                                        if(isset($pi_master_id)){
                                                            DB::table('cm_pi_size_details')
                                                            ->insert([
                                                                'cm_pi_master_id'=>$pi_master_id,
                                                                'cm_pi_details_id'=>$pi_details_id,
                                                                'garment_qty' => $po['qty'],
                                                                'po_id' => $po['po_id'],
                                                                'clr_id' => $po['clr_id'],
                                                                'shade_id' => $shade['shade_id'],
                                                                'brand' => $value['brand'],
                                                                'tex_id' => $value['id'],
                                                                'remarks' => $shade['remarks'],
                                                                'bk_unit_consumption' => $value['unit_consumption'],
                                                                'pi_unit_consumption' => $value['unit_consumption'],
                                                                'bk_unit_price' =>  $value['price'],
                                                                'pi_price' =>  $value['price'],
                                                                'bk_qty' => $value['req_qty'],
                                                                'pi_qty' => $value['req_qty'],
                                                                'bk_value' => number_format($value['price'] * $value['req_qty'],2,'.',''),
                                                                'pi_value' => number_format($value['price'] * $value['req_qty'],2,'.',''),
                                                                'created_at' => date('Y-m-d H:i:s'),
                                                            ]);
                                                        }
                                                    }
                                                }
                                            }

                                        }
                                    }elseif($library_type == 2){
                                        foreach ($po['texes'] as $key => $value) {
                                            if (!empty($value['unit_consumption']) && !empty($value['price']) && !empty($value['req_qty'])) {
                                                $poids[] = $po['po_id'];
                                                DB::table('mr_booking_details')
                                                    ->insert([
                                                        'booking_master_id' => $bookingInsertId,
                                                        'booking_id' => $id,
                                                        'po_id' => $po['po_id'],
                                                        'crl_id' => $po['clr_id'],
                                                        'shade_id' => $value['shade_id'],
                                                        'unit_consumption' => $value['unit_consumption'],
                                                        'tex_id' => $value['tex_id'],
                                                        'brand' => $value['brand'],
                                                        'size_length' => $value['length'],
                                                        'qty' => $value['req_qty'],
                                                        'garment_qty' => $po['qty'],
                                                        'price' => $value['price'],
                                                        'remarks' => $value['remarks'],
                                                        'description' => $item_description,
                                                    ]);
                                                if(isset($pi_master_id)){
                                                    DB::table('cm_pi_size_details')
                                                    ->insert([
                                                        'cm_pi_master_id'=>$pi_master_id,
                                                        'cm_pi_details_id'=>$pi_details_id,
                                                        'garment_qty' => $po['qty'],
                                                        'po_id' => $po['po_id'],
                                                        'clr_id' => $po['clr_id'],
                                                        'shade_id' => $value['shade_id'],
                                                        'brand' => $value['brand'],
                                                        'tex_id' => $value['tex_id'],
                                                        'remarks' => $value['remarks'],
                                                        'bk_unit_consumption' => $value['unit_consumption'],
                                                        'pi_unit_consumption' => $value['unit_consumption'],
                                                        'bk_unit_price' =>  $value['price'],
                                                        'pi_price' =>  $value['price'],
                                                        'bk_qty' => $value['req_qty'],
                                                        'pi_qty' => $value['req_qty'],
                                                        'bk_value' => $value['total_value'],
                                                        'pi_value' => $value['total_value'],
                                                        'created_at' => date('Y-m-d H:i:s'),
                                                    ]);
                                                }
                                            }
                                        }
                                    }else{
                                        foreach ($po['shades'] as $key => $shade) {

                                            if (!empty($shade['shade_id'])) {
                                                $texes = collect($shade['texes'])->filter(function ($item) {
                                                    return $item['req_qty'] > 0 || $item['stock_booking_qty'] > 0;
                                                });
                                                foreach ($texes as $key => $value) {
                                                    if (!empty($value['req_qty']) || $value['stock_booking_qty'] > 0) {

                                                        $poids[] = $po['po_id'];
                                                        $stockData = [];

                                                        if(isset($value['stock_data']) && $value['stock_booking_qty'] > 0)
                                                        {

                                                            $stockBookingQty = $value['stock_booking_qty'];
                                                            $store_stock_data = DB::table('mbm_store_inventory.st_stocks as ss')
                                                            ->join('mr_order_entry as o','ss.order_id','o.order_id')
                                                            ->whereIn('ss.id',collect($value['stock_data'])->pluck('id')->all())->where('ss.stock','>',0)
                                                            ->select('ss.id','ss.stock','ss.booking_qty','o.order_code')
                                                            ->get()
                                                            ->map(function ($item) {
                                                                return (array) $item;  // Convert each object to an associative array
                                                            })
                                                            ->toArray();

                                                            if(count($store_stock_data) > 0)
                                                            {
                                                                foreach ($store_stock_data as $key => $stock) {
                                                                    if($stockBookingQty > 0)
                                                                    {
                                                                        if($stockBookingQty > $stock['stock'])
                                                                        {
                                                                            $stockBookingQty = $stockBookingQty - $stock['stock'];
                                                                            $stock['booking_qty'] = $stockBookingQty - $stock['stock'];
                                                                            //  $result['message'] = "The total available stock quantity for ".$value['tex_name']." is less than the requested stock booking quantity";
                                                                            // DB::rollback();
                                                                            // return response()->json($result);
                                                                        }else{
                                                                            $stock['booking_qty'] = $stockBookingQty;
                                                                            $stockBookingQty = 0;
                                                                        }
                                                                        $stockData[] = $stock;
                                                                    }
                                                                }
                                                            }else{
                                                                DB::rollback();
                                                                $result['message'] = 'Stock qty not available!';
                                                                return response()->json($result);
                                                            }
                                                        }

                                                        $booking_details = MrBookingDetail::create([
                                                            'booking_master_id' => $bookingInsertId,
                                                            'booking_id' => $id,
                                                            'po_id' => $po['po_id'],
                                                            'crl_id' => $po['clr_id'],
                                                            'shade_id' => $shade['shade_id'],
                                                            'unit_consumption' => $value['unit_consumption'],
                                                            'tex_id' => $value['tex_id'],
                                                            'brand' => $value['brand'],
                                                            'size_length' => $value['length'],
                                                            'qty' => $value['req_qty'],
                                                            'req_qty' => $value['booking_req_qty'],
                                                            'garment_qty' => $po['qty'],
                                                            'price' => $value['price'],
                                                            'remarks' => $value['remarks'],
                                                            'extra_qty' => $value['extra_qty'],
                                                            'percentage' => $value['percentage'],
                                                            'value' => $value['total_value'],
                                                            'stitch_position' => $value['stitch_position'],
                                                            'description' => $item_description,
                                                            'stock_data' => json_encode($stockData),
                                                            'stock_booking_qty' => $value['stock_booking_qty'],
                                                        ]);

                                                        if(count($stockData) > 0)
                                                        {
                                                            foreach ($stockData as $stData) {
                                                                StockBooking::create([
                                                                    'st_stock_id' => $stData['id'],
                                                                    'order_id' => $bookingdetail['order_id'],
                                                                    'bom_id' => $bookingdetail['id'],
                                                                    'booking_type' => $bookingdetail['booking_type'],
                                                                    'subject_id' => $booking_details->id,
                                                                    'subject_type' => 'App\Models\Merch\MrBookingDetail',
                                                                    'booking_qty' => $stData['booking_qty'],
                                                                    'created_by' => auth()->user()->id
                                                                ]);

                                                                // $stockUpdate = StStocks::findOrFail($stData['id']);
                                                                // if($stockUpdate)
                                                                // {
                                                                //     $stockUpdate->stock = $stockUpdate->stock - $stData['booking_qty'];
                                                                //     $stockUpdate->booking_qty = ($stockUpdate->booking_qty??0) + $stData['booking_qty'];
                                                                //     $stockUpdate->update();
                                                                // }
                                                                 $stockUpdate = StStocks::where('id', $stData['id'])->lockForUpdate()->firstOrFail();
                                                                if($stockUpdate->stock - $stData['booking_qty'] >= 0)
                                                                {
                                                                    $stockUpdate->stock = $stockUpdate->stock - $stData['booking_qty'];
                                                                    $stockUpdate->booking_qty = ($stockUpdate->booking_qty??0) + $stData['booking_qty'];
                                                                    $stockUpdate->save();
                                                                }else{
                                                                    $result['message'] = "The total available stock quantity for ".$value['tex_name']." is less than the requested stock booking quantity";
                                                                    DB::rollback();
                                                                    return response()->json($result);
                                                                }
                                                            }

                                                        }

                                                        if(isset($pi_master_id)){
                                                            DB::table('cm_pi_size_details')
                                                            ->insert([
                                                                'cm_pi_master_id'=>$pi_master_id,
                                                                'cm_pi_details_id'=>$pi_details_id,
                                                                'garment_qty' => $po['qty'],
                                                                'po_id' => $po['po_id'],
                                                                'clr_id' => $po['clr_id'],
                                                                'shade_id' => $shade['shade_id'],
                                                                'brand' => $value['brand'],
                                                                'tex_id' => $value['tex_id'],
                                                                'remarks' => $value['remarks'],
                                                                'bk_unit_consumption' => $value['unit_consumption'],
                                                                'pi_unit_consumption' => $value['unit_consumption'],
                                                                'bk_unit_price' =>  $value['price'],
                                                                'pi_price' =>  $value['price'],
                                                                'bk_qty' => $value['req_qty'],
                                                                'pi_qty' => $value['req_qty'],
                                                                'bk_value' => $value['total_value'],
                                                                'pi_value' => $value['total_value'],
                                                                'created_at' => date('Y-m-d H:i:s'),
                                                                'extra_qty' => $value['extra_qty'],
                                                                'percentage' => $value['percentage'],
                                                                'stitch_position' => $value['stitch_position'],
                                                            ]);
                                                        }
                                                    }
                                                }
                                            }

                                        }
                                    }
                                }
                            }
                        } else if ($bookingdetail['depends_on'] == '3') {
                            foreach ($bookItemdetails['orderPo'] as $key => $po) {

                                if ($bookingdetail['item_name'] == 'Zipper' || $bookingdetail['item_name'] == 'Hidden Zipper' || $bookingdetail['item_name'] == 'Drawcord') {

                                    foreach ($po['poSize'] as $key => $value) {


                                        if (!empty($value['size_length']) && !empty($value['unit_consumption'])) {
                                            $poids[] = $po['po_id'];
                                            DB::table('mr_booking_size_details')
                                                ->insert([
                                                    'booking_id' => $id,
                                                    'po_id' => $po['po_id'],
                                                    'clr_id' => $po['clr_id'],
                                                    'tape_id' => $po['tape_id'],
                                                    'size_name' => $value['size_name'],
                                                    'qty' => $value['qty'],
                                                    'mr_product_size_name' => $value['mr_product_size_name'],
                                                    'mr_product_size_id' => $value['mr_product_size_id'],
                                                    'mr_product_size_qty' => $value['mr_product_size_qty'],
                                                    'unit_consumption' => $value['unit_consumption'],
                                                    'extra_qty' => $value['extra_qty'],
                                                    'booking_price' => $value['booking_price'],
                                                    'price_variation' => $value['price_variation'],
                                                    'booking_qty' => $value['booking_qty'],
                                                    'booking_max_qty' => $value['booking_max_qty'],
                                                    'remaining_qty' => $value['booking_max_qty'] - $value['booking_qty'],
                                                    'booking_status' => $value['booking_max_qty'] <= $value['booking_qty'] ? 1 : 2,
                                                    'total_booking_price' => $value['total_booking_price'],
                                                    'req_value' => $value['req_value'],
                                                    'booking_value' => $value['booking_value'],
                                                    'teeth_color' => $value['teeth_color'],
                                                    'puller_color' => $value['puller_color'],
                                                    'teeth_color_reference' => $value['teeth_color_reference'],
                                                    'puller_color_reference' => $value['puller_color_reference'],
                                                    'description' => $item_description,
                                                    'size_length' => $value['size_length'],
                                                    'po_details' => json_encode($po['po_details'] ?? []),
                                                ]);
                                            if(isset($pi_master_id)){
                                                DB::table('cm_pi_zipper_details')
                                                ->insert([
                                                    'cm_pi_master_id' => $pi_master_id,
                                                    'cm_pi_details_id' => $pi_details_id,
                                                    'po_id' => $po['po_id'],
                                                    'clr_id' => $po['clr_id'],
                                                    'tape_id' => $po['tape_id'],
                                                    'size_name' => $value['size_name'],
                                                    'size_length' => $value['size_length'],
                                                    'qty' => $value['qty'],
                                                    'mr_product_size_name' => $value['mr_product_size_name'],
                                                    'mr_product_size_id' => $value['mr_product_size_id'],
                                                    'bk_unit_consumption' => $value['unit_consumption'],
                                                    'bk_price' => $value['booking_price'],
                                                    'bk_qty' => $value['booking_qty'],
                                                    'total_bk_price' => $po['total_booking_price'],
                                                    'bk_value' => $value['booking_value'],
                                                    'teeth_color' => $value['teeth_color'],
                                                    'teeth_color_reference' => $value['teeth_color_reference'],
                                                    'puller_color' => $value['puller_color'],
                                                    'puller_color_reference' => $value['puller_color_reference'],
                                                    'pi_unit_consumption' => $value['unit_consumption'],
                                                    'pi_qty' => $value['booking_qty'],
                                                    'pi_price' => $value['booking_price'],
                                                    'total_pi_price' =>  $po['total_booking_price'],
                                                    'pi_value' =>  $po['booking_value'],
                                                    'price_variation' =>  $po['variation_unit_price'],
                                                    'po_details' => json_encode($po['po_details'] ?? []),
                                                ]);
                                            }
                                        }
                                    }

                                }
                            }
                        }
                        if (isset($bookItemdetails['orderPo'])) {
                            if (count($bookItemdetails['orderPo']) > 0) {
                                $po_ids = collect($bookItemdetails['orderPo'])->pluck('po_id')->all();
                                DB::table('mr_purchase_order')->whereIn('po_id', $po_ids)->update(['po_status' => 1]);
                            }
                        }
                    }
                }
            }
            // purchase order lock
            if (count(array_filter($poids)) > 0) {
                $poids = array_filter(array_unique($poids));
                DB::table('mr_purchase_order')->whereIn('po_id', $poids)->update(['lock_status' => 1]);
            }
            $result['type'] = 'success';
            // $result['url'] = url('merch/order_po_booking');
            if(isset($request->auto_pi) && $request->auto_pi == true){
                $result['url'] = url('merch/proforma_invoice');
                $result['message'] = "Booking & PI created successfully!";
            }else{
                $result['url'] = url('merch/order_po_booking');
                $result['message'] = "Booking created successfully!";
            }
            // dd('OK');
            DB::commit();
            return response()->json($result);
        } catch (\Exception $e) {
            DB::rollback();
            $result['message'] = $e->getMessage();
            return response()->json($result);
        }
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        $booking_master = DB::table('mr_booking_masters as bm')
            ->select('bm.*', 's.sup_name')
            ->leftJoin('mr_supplier as s', 'bm.booking_supplier_id', '=', 's.sup_id')
            ->where('bm.mr_booking_id', $id)
            ->first();

        $buyer = buyer_by_id();
        $supplier = supplier_by_id();
        $item = item_by_id();
        $color = material_color_by_id();
        $article = article_by_id();
        $season = season_by_id();
        $getSize = size_by_id();
        $countries = country_by_id();
        $carton_types = collect(carton_by_id())->values();
        if ($booking_master->category == 'Greige') {
            $items = DB::table('mr_booking as b')
                ->select('b.id as booking_id', 'b.mr_cat_item_mcat_id', 'b.mr_material_color_id', 'b.size',
                    'b.qty as booking_gatments_qty', 'b.req_qty', 'b.booking_qty as booking_quantity', 'b.booking_value',
                    'b.mr_supplier_sup_id', 'b.currency', 'b.booking_unit_price', 'b.order_id', 'b.uom as uom_measurement_id',
                    'b.art_id', 'b.tex_count', 'b.booking_type', 'b.description', 'b.booking_consumption', 'c.*',
                    'o.order_code', 'o.mr_season_se_id', 's.stl_no','b.mr_order_bom_costing_booking_id','b.po_details')
                ->leftJoin('mr_order_bom_costing_booking AS c', 'b.mr_order_bom_costing_booking_id', '=', 'c.id')
                ->leftJoin('mr_order_entry as o', 'c.order_id', 'o.order_id')
                ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
                ->where('b.mr_booking_id', $id)
                ->orderBy('b.id', 'asc')
                ->get();
            // dd($items);
        } else {
            $orders = DB::table('mr_booking as b')
                ->select('b.id as booking_id', 'b.mr_cat_item_mcat_id', 'b.mr_material_color_id', 'b.size',
                    'b.qty as booking_gatments_qty', 'b.req_qty', 'b.booking_qty as booking_quantity', 'b.booking_value',
                    'b.mr_supplier_sup_id', 'b.currency', 'b.booking_unit_price', 'b.order_id', 'b.uom as uom_measurement_id',
                    'b.art_id', 'b.tex_count', 'b.booking_type', 'b.description', 'b.booking_consumption', 'c.*',
                    'o.order_code', 'o.mr_season_se_id', 's.stl_no', 'b.zipper_std_data','b.mr_order_bom_costing_booking_id','b.po_details')
                ->leftJoin('mr_order_bom_costing_booking AS c', 'b.mr_order_bom_costing_booking_id', '=', 'c.id')
                ->leftJoin('mr_order_entry as o', 'c.order_id', 'o.order_id')
                ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
                ->where([['b.mr_booking_id', $id], ['b.booking_type', 'order_costing']])
                ->orderBy('b.mr_cat_item_mcat_id', 'asc')
                ->get();

            $po_wise_orders = DB::table('mr_booking as b')
                ->select('b.id as booking_id', 'b.mr_cat_item_mcat_id', 'b.mr_material_color_id', 'b.size',
                    'b.qty as booking_gatments_qty', 'b.req_qty', 'b.booking_qty as booking_quantity', 'b.booking_value',
                    'b.mr_supplier_sup_id', 'b.currency', 'b.booking_unit_price', 'b.order_id', 'b.uom as uom_measurement_id',
                    'b.art_id', 'b.tex_count', 'b.booking_type', 'b.description', 'b.booking_consumption', 'c.*',
                    'o.order_code', 'o.mr_season_se_id', 's.stl_no', 'b.zipper_std_data')
                ->leftJoin('mr_po_bom_costing_booking AS c', 'b.mr_order_bom_costing_booking_id', '=', 'c.id')
                ->leftJoin('mr_order_entry as o', 'c.order_id', 'o.order_id')
                ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
                ->where([['b.mr_booking_id', $id], ['b.booking_type', 'po_costing']])
                ->orderBy('b.mr_cat_item_mcat_id', 'asc')
                ->get();

            $items = collect($orders)->merge($po_wise_orders)->sortBy('booking_id');
        }
       $bookingPoIds = collect($orders)
            ->pluck('po_details')
            ->map(function ($item) {
                if (empty($item)) {
                    return collect(); // skip blanks
                }

                $decoded = json_decode($item, true);

                if (json_last_error() !== JSON_ERROR_NONE || !is_array($decoded)) {
                    return collect(); // skip invalid JSON
                }

                // Flatten because top level is keyed by clr_id (like "7496")
                return collect($decoded)
                    ->flatMap(fn($poList) => $poList) // merge all inner arrays
                    ->pluck('po_id');
            })
            ->flatten()
            ->filter() // remove null/empty
            ->unique()
            ->values()
            ->toArray();


        $booking_details = count($items) > 0 ? DB::table('mr_booking_details as mbd')
        // ->leftJoin('mbm_store_inventory.st_stocks as ss','mbd.stock_id','ss.id')
        // ->leftJoin('mr_order_entry as o','ss.order_id','o.order_id')
        ->selectRaw("mbd.*,mbd.stock_booking_qty as stock_qty")
        ->whereIn('mbd.booking_id', collect($items)->pluck('booking_id')->all())->get() : [];
        $zipper_details = count($items) > 0 ? DB::table('mr_booking_size_details')->whereIn('booking_id', collect($items)->pluck('booking_id')->all())->get() : [];

        $bookingData = DB::table('mr_booking as mb')
            ->join('mr_booking_masters as bm','mb.mr_booking_id','bm.mr_booking_id')
            ->whereIn('mb.mr_order_bom_costing_booking_id',collect($items)->pluck('id')->all())
            ->whereNotIn('mb.id',collect($items)->pluck('booking_id')->all())
            ->selectRaw("bm.id,mb.mr_order_bom_costing_booking_id as bom_id,mb.booking_type as bom_type,mb.order_id,mb.mr_cat_item_mcat_id as item_id,mb.booking_value as value,
            CONCAT_WS('_',mb.mr_order_bom_costing_booking_id,mb.order_id,mb.booking_type,mb.mr_cat_item_mcat_id) as group_key")
            ->get();
  
        $piData = DB::table('cm_pi_details as cpd')
            ->join('cm_pi_master as cpm','cpd.pi_id','cpm.id')
            ->whereIn('cpm.booking_master_id',collect($bookingData)->pluck('id')->all())
            ->whereIn('cpd.mr_order_bom_costing_booking_id',collect($bookingData)->pluck('bom_id')->all())
            ->selectRaw("cpm.booking_master_id,cpm.id,cpd.mr_order_bom_costing_booking_id as bom_id,cpd.order_id,cpd.bom_type,cpd.mr_cat_item_mcat_id as item_id,cpd.pi_value as value,cpm.ref_pi_id,
            CONCAT_WS('_',cpd.mr_order_bom_costing_booking_id,cpd.order_id,cpd.bom_type,cpd.mr_cat_item_mcat_id) as group_key")
            ->get();

        $regularPi = collect($piData)->whereNull('ref_pi_id');
        $revisionPi = collect($piData)->whereNotNull('ref_pi_id');
        $regularPi = collect($regularPi)->whereNotIn('id',collect($revisionPi)->pluck('ref_pi_id')->unique()->all());
        $booking_items = collect($bookingData)->whereNotIn('id',collect($piData)->pluck('booking_master_id')->unique()->all());
        $previous_value      =  collect($regularPi)->merge($revisionPi)->merge($booking_items)->groupBy('group_key')->map(function($q){
            return collect($q)->sum('value');
        });

        $getItems = collect($items)->map(function ($q) use ($supplier, $item, $color, $article, $season, $booking_master) {
            $q->item_name = isset($item[$q->mr_cat_item_id]) ? $item[$q->mr_cat_item_id]->item_name : '';
            $q->article_name = isset($article[$q->mr_article_id]) ? $article[$q->mr_article_id]->art_name : '';
            $q->composition = isset($article[$q->mr_article_id]) ? $article[$q->mr_article_id]->composition : '';
            $q->construction = isset($article[$q->mr_article_id]) ? $article[$q->mr_article_id]->construction : '';
            $q->color_name = isset($color[$q->clr_id]) ? $color[$q->clr_id]->clr_name : '';
            $q->supplier_name = $booking_master->sup_name ?? '';
            $q->category_name = $q->mr_material_category_mcat_id == 1 ? 'fabric' : 'trims';
            $article_id = $q->mr_article_id == null ? 'N/A' : $q->mr_article_id;
            $color_id = $q->clr_id == null ? 'N/A' : $q->clr_id;
            $size = $q->size == null ? 'N/A' : $q->size;
            $tex_count = $q->tex_count == null ? 'N/A' : $q->tex_count;
            $q->item_group = $q->booking_id.'-'.$q->order_id . '-' . $q->mr_cat_item_id . '-' . $article_id . '-' . $color_id . '-' . $size . '-' . $tex_count;
            $extraQty = ($q->consumption * $q->extra_percent) / 100;
            $q->extra_qty = number_format((float)$extraQty, 4, '.', '');
            $q->unit_consumption = number_format((float)$q->extra_qty + $q->consumption, 4, '.', '');
            $q->season_name = isset($season[$q->mr_season_se_id]) ? $season[$q->mr_season_se_id]->se_name : '';
            $q->currency = "USD";
            $q->pi_qty = $q->precost_req_qty;
            $q->total_price = number_format((float)$q->precost_unit_price * $q->unit_consumption, 4, '.', '');
            $q->zipper_std_data = json_decode($q->zipper_std_data);
            unset($q->created_at, $q->updated_at, $q->created_by, $q->updated_by);
            return $q;
        })->filter();


        $itemDetails = collect($getItems)->sortBy('category_name');

        if ($booking_master->category == 'Greige') {
            $singleItem = collect($getItems)->first();
            $summary = [
                'supplier_name' => $singleItem->supplier_name,
                'item_description' => $singleItem->description,
                'composition' => $singleItem->composition,
                'construction' => $singleItem->construction
            ];

            $bookItems = collect($itemDetails)->groupBy('item_group', true)
                ->map(function ($s) {
                    $b = (object)[];
                    $x = array_values($s->toArray());
                    $b = clone $x[0];
                    $b->total_value = number_format((float)$s->sum('precost_value'), 4, '.', '');

                    $b->precost_req_qty = round($s->sum('precost_req_qty'));


                    $b->garments_qty = $s->sum('garments_qty');
                    // $b->booking_unit_price = $s->booking_unit_price;
                    // $b->booking_consumption = $s->booking_consumption;
                    $b->total_price = number_format((float)($b->unit_consumption * $b->precost_unit_price), 4, '.', '');
                    $b->variation_unit_price = number_format((float)($b->precost_unit_price - $b->booking_unit_price), 4, '.', '');
                    $b->total_booking_price = $b->total_price;
                    $b->variation_total_price = number_format((float)($b->total_price - $b->total_booking_price), 4, '.', '');
                    $b->booking_max_qty = round($b->booking_consumption * $b->garments_qty);
                    $b->booking_qty = round($b->booking_quantity);
                    $b->booking_value = number_format($b->booking_unit_price * $b->booking_qty, 4, '.', '');
                    return $b;
                });
        } else {

            $purchaseOrder = DB::table('mr_purchase_order')
                ->select('mr_order_entry_order_id', 'po_id', 'po_qty', 'clr_id', 'po_delivery_country', 'remarks', 'po_no', DB::raw("CONCAT_WS('_',po_no,clr_id)  as po_clr"))
                ->when(count($bookingPoIds) > 0,function($q) use ($bookingPoIds){
                    $q->whereIn('po_id',$bookingPoIds);
                })
                ->get()
                ->groupBy('mr_order_entry_order_id', true);
            collect($purchaseOrder)->map(function ($q) use ($countries) {
                collect($q)->map(function ($r) use ($countries) {
                    $r->po_delivery_country_name = $countries[$r->po_delivery_country]->cnt_name ?? null;
                    return $r;
                });
                return $q;
            });
            $poSizes = DB::table('mr_po_size_qty')
                ->select('id', 'po_id', 'mr_product_size_id', 'qty')
                ->get();
            // ->groupBy('po_id', true);

            $size_measurements = DB::table('mr_size_measurements')->get();

            $getPoCosting = [];
            foreach ($itemDetails as $key => $value) {
                $getPoCosting[$value->order_id . '-' . $value->mr_cat_item_id] = DB::table('mr_po_bom_costing_booking')
                    ->select('id', 'item_description', 'clr_id', 'size', 'precost_req_qty', 'precost_unit_price', 'precost_value')
                    ->where('order_id', $value->order_id)
                    ->where('mr_cat_item_id', $value->mr_cat_item_id)
                    ->get();
            }

            $styleColor = DB::table('mr_style_color')
                ->select('stl_id', 'clr_id')
                ->get()
                ->groupBy('stl_id', true);

            $booking_supplier_id = $booking_master->booking_supplier_id;
            $booking_buyer_id = $booking_master->mr_buyer_b_id;
            $getColor = $color;
            $byrItems = DB::table('mr_buyer_items')->select('item_id', 'qty_seg')->whereNotNull('qty_seg')->where('buyer_id', $booking_master->mr_buyer_b_id)->get()->keyBy('item_id');

            $bookItems = collect($itemDetails)->groupBy('item_group', true)
                ->map(function ($s) use ($booking_details, $zipper_details, $purchaseOrder, $poSizes, $getSize, $getColor,  $size_measurements, $booking_supplier_id, $booking_master, $styleColor, $byrItems, $booking_buyer_id) {

                    $b = (object)[];
                    $x = array_values($s->toArray());
                    $b = clone $x[0];
                    $b->total_value = number_format((float)$s->sum('precost_value'), 4, '.', '');;
                    $b->precost_req_qty = number_format((float)$s->sum('precost_req_qty'), 4, '.', '');
                    if ($b->uom == 'Gross') {
                        $b->precost_unit_price = number_format((float)$b->precost_unit_price * 144, 4, '.', '');
                        $b->precost_req_qty = number_format((float)$b->precost_req_qty / 144, 4, '.', '');
                    } else if ($b->uom == 'Yard' && $booking_buyer_id == '68') {
                        $b->precost_req_qty = floor($b->precost_req_qty);
                    }
                    $getTexCount = (object)[];
                    if (in_array($b->item_name, ['Thread', 'D-CORE'])) {
                        $tex_type = $b->thread_brand == "D-CORE" ? 'D-CORE' : 'Thread';
                        $getTexCount = DB::table('mr_tex_count')
                            ->select('id', 'supplier_id','b_id', 'tex_name', 'length', 'price', DB::raw("'' as brand"),
                                DB::raw("'' as unit_consumption"), DB::raw("'0' as req_qty"),
                                 DB::raw("'0' as booking_qty"),DB::raw("'0' as booking_req_qty"),
                                DB::raw("'0' as booking_price"), DB::raw("'' as price_difference"), DB::raw("'0' as total_value"),DB::raw("null as stock_data"),
                                DB::raw("'0' as stock_qty"),DB::raw("'0' as stock_booking_qty"))
                            ->where('tex_type', $tex_type)
                            ->where('b_id', in_array($booking_master->mr_buyer_b_id,[68,197,203]) ? 68 : $booking_master->mr_buyer_b_id)
                            ->get()
                            ->groupBy('supplier_id', true);
                    }
                    $mr_costing_booking = MrBooking::where(['mr_order_bom_costing_booking_id' => $s->first()->id, 'booking_status' => 4]);

                    if ($mr_costing_booking->count() > 0) {
                        $old_qty = (int)$mr_costing_booking->sum('qty') - (int)$s->sum('booking_gatments_qty');
                        $b->garments_qty = (int)$mr_costing_booking->sum('qty') - $old_qty;
                    } else {
                        $b->garments_qty = $s->sum('garments_qty');
                    }

                    $b->booking_qty = $b->precost_req_qty;
                    $b->total_booking_value = 0;//Arman
                    $b->total_booking_qty = 0;//Arman

                    unset($b->item_group);
                    // $b->details = $s;
                    $b->orderDetails = collect($s)->map(function ($bd) use ($booking_details, $zipper_details, $poSizes, $purchaseOrder, $getSize, $getColor, $getTexCount, $size_measurements, $b, $booking_supplier_id, $booking_master, $styleColor, $byrItems, $booking_buyer_id) {

                        $bd_data = (object)[];
                        $rowspan = 1;
                        if ($bd->uom == 'Gross') {
                            $bd->precost_unit_price = number_format((float)$bd->precost_unit_price * 144, 4, '.', '');
                            $bd->precost_req_qty = number_format((float)$bd->precost_req_qty / 144, 4, '.', '');
                            $bd->booking_qty = number_format((float)$bd->precost_req_qty, 2, '.', '');
                        } else if ($bd->uom == 'Yard' && $booking_buyer_id == '68') {
                            $bd->booking_qty = floor($bd->precost_req_qty);
                        } else {
                            $bd->booking_qty = round($bd->precost_req_qty);
                        }
                        $bd->increase_status = isset($byrItems[$bd->mr_cat_item_id]) ? 1 : 0;
                        $bd->buyer_items = [];
                        if ($bd->increase_status == 1) {
                            $bd->buyer_items = json_decode($byrItems[$bd->mr_cat_item_id]->qty_seg);
                        }
                        // $bd->booking_qty = number_format($bd->booking_quantity, 4, '.', '');
                        $bd->total_price = number_format((float)$bd->precost_unit_price * $bd->unit_consumption, 4, '.', '');
                        if ($booking_master->category == 'Assort' && ($bd->depends_on == '0' || $bd->depends_on == '')) {
                            $bd->booking_qty = $bd->booking_quantity;
                        }
                        $bd->total_booking_price = $bd->total_price;
                        $bd->booking_unit_price = $bd->booking_unit_price;
                        $bd->total_price_variation = number_format((float)($bd->total_price - $bd->total_booking_price), 4, '.', '');
                        $bd->total_booking_require_qty = $bd->booking_quantity;//Arman
                        $bd->total_booking_qty = $bd->booking_quantity;//Arman


                        $mr_costing_booking = MrBooking::where(['mr_order_bom_costing_booking_id' => $bd->id, 'booking_status' => 4]);
                        if ($mr_costing_booking->count()) {
                            $bd->garments_qty = $mr_costing_booking->sum('qty');
                        }

                        if ($bd->item_name == 'Thread' || $bd->item_name == 'D-CORE') {
                            $bd->total_req_value = number_format((float)$bd->garments_qty * $bd->total_booking_price, 4, '.', '');
                        } else {
                            $bd->total_req_value = number_format((float)$bd->booking_qty * $bd->booking_unit_price, 4, '.', '');
                        }
                        if ($bd->item_name == 'Zipper' || $bd->item_name == 'Hidden Zipper' || $bd->item_name == 'Drawcord') {
                            $bd->total_booking_req_value = number_format((float)$bd->garments_qty * $bd->total_price, 2, '.', '');
                        } else {
                            $bd->total_booking_req_value = number_format((float)$bd->booking_quantity * $bd->booking_unit_price, 2, '.', '');
                        }

                        $bd->total_booking_value = number_format((float)$bd->total_booking_qty * $bd->booking_unit_price, 2, '.', '');
                        $bd->total_booking_consumption = number_format((float)$bd->booking_consumption, 4, '.', '');

                        $bd->previous_booking_value = $previous_value[$bd->mr_order_bom_costing_booking_id.'_'.$bd->order_id.'_'.$bd->booking_type.'_'.$bd->mr_cat_item_id] ?? 0;
                        $bd->remaining_value = ($bd->precost_value - $bd->previous_booking_value) > 0 ? number_format($bd->precost_value - $bd->previous_booking_value,2,'.','') : 0;

                        $bd_data->orderBom = $bd;
                        if ($booking_master->category == 'Assort' && $bd->depends_on != '0' && $bd->depends_on != '') {
                    
                            $getPo = $purchaseOrder[$bd->order_id] ?? [];
                            $bd_data->po_status = 'yes';
                            $orderPo = $getPo;

                            if (count($getPo) == 0) {
                                $bd_data->po_status = 'no';
                                $orderPo = $styleColor[$bd->mr_style_stl_id] ?? [];
                                $orderPo = collect($orderPo)->map(function ($op) use ($booking_details, $getColor, $bd) {
                                    $op->mr_order_entry_order_id = $bd->order_id;
                                    $op->po_id = null;
                                    $op->po_qty = 0;
                                    $op->remarks = null;
                                    $op->color_name = $getColor[$op->clr_id]->clr_name;
                                    $op->additional_color = $getColor[$op->clr_id]->clr_addt_name ?? '';
                                    $op->shade_id = '';
                                    $op->brand = '';
                                    $op->po_delivery_country = '';
                                    $op->po_delivery_country_name = '';
                                    $op->art_id = collect($booking_details)->where('booking_id',$bd->booking_id)->where('crl_id',$op->clr_id)->count() > 0 ? collect($booking_details)->where('booking_id',$bd->booking_id)->where('crl_id',$op->clr_id)->first()->art_id : null;
                                    return $op;
                                });
                            } else {

                                $orderPo = collect($orderPo)->map(function ($op) use ($booking_details,$bd, $getColor) {
                                    // dd($booking_details,$bd->booking_id,$op->clr_id,$op->po_id);
                                    $op->color_name = $getColor[$op->clr_id]->clr_name;
                                    $op->additional_color = $getColor[$op->clr_id]->clr_addt_name ?? '';
                                    $op->shade_id = '';
                                    $op->brand = '';
                                    $op->art_id = collect($booking_details)->where('booking_id',$bd->booking_id)->where('crl_id',$op->clr_id)->where('po_id',$op->po_id)->count() > 0 ? collect($booking_details)->where('booking_id',$bd->booking_id)->where('crl_id',$op->clr_id)->where('po_id',$op->po_id)->first()->art_id : null;
                                    return $op;
                                });
                            }

                            // dd($orderPo);

                            if (in_array($bd->depends_on, [2, 3, 5, 6]) && count($getPo) > 0) {

                                $poId = array_column($orderPo->toArray(), 'po_id');
                                $poSizeData = collect($poSizes)->whereIn('po_id', $poId)->map(function ($pza) use ($getSize, $bd) {
                                    $pza->size_name = $bd->depends_on == 6 ? explode('x', $getSize[$pza->mr_product_size_id]->mr_product_pallete_name)[0] : $getSize[$pza->mr_product_size_id]->mr_product_pallete_name;
                                    return $pza;
                                });
                                if ($bd->depends_on == 2 || $bd->depends_on == 6) {
                                    $bd_data->poSize = $this->poSizeGroupWiseEdit($poSizeData, $booking_details, $bd, $size_measurements, $b, $booking_supplier_id, $byrItems);
                                }
                            } else {
                                $poSizeData = [];
                                $bd_data->poSize = (object)[];
                            }

                            // $poSizeGroup = $bd_data->poSize;
                            if ($bd->depends_on == '4') {
                                $orderPo = collect($orderPo)->groupBy('po_delivery_country_name', true);
                            } elseif ($bd->depends_on == '5') {
                                $orderPo = collect($orderPo)->groupBy('po_id', true);
                            } else {
                                
                                if(in_array($bd->item_name,['Zipper','Hidden Zipper','Drawcord','Draw Cord']) && $booking_master->library_type == 1)
                                {
                                    $orderPo = collect($orderPo)->groupBy('po_clr', true);
                                  
                                }else{
                                    $orderPo = collect($orderPo)->groupBy('color_name', true);
                                }
                            }
                            
                            $bd_data->orderPo = collect($orderPo)->map(function ($cn, $ck) use ($booking_details, $zipper_details, $bd, $getTexCount, $booking_supplier_id, $bd_data, $b, $poSizeData, $size_measurements, $byrItems, $booking_buyer_id,$booking_master) {
                                $cs = (object)[];
                                $cns = array_values($cn->toArray());
                                if (in_array($bd->depends_on, [2, 3, 5, 6])) {
                                    //cns[0]->po_id
                                    $colorPo = collect($cns)->pluck('po_id');
                                    $bk_details = collect($booking_details)->where('booking_id', $bd->booking_id)->whereIn('po_id', $colorPo);
                                    $bdetails = (object)[];
                                    $bdetails->garment_qty = count($bk_details) > 0 ? $bk_details->sum('garment_qty') : 0;
                                    $bdetails->qty = count($bk_details) > 0 ? $bk_details->sum('qty') : 0;
                                    $bdetails->unit_consumption = count($bk_details) > 0 ? number_format($bk_details->sum('unit_consumption') / count($bk_details), 4, '.', '') : 0;
                                    $bdetails->price = count($bk_details) > 0 ? number_format($bk_details->sum('price') / count($bk_details), 4, '.', '') : 0;
                                    $cs->details_id = '';
                                } elseif(in_array($bd->depends_on, [4])) {
                                    $bdetails = collect($booking_details)->where('booking_id', $bd->booking_id)->where('country_id', $cns[0]->po_delivery_country)->first();
                                    $cs->details_id = $bdetails ? $bdetails->id : '';
                                    if ($bd->item_name == 'Carton') {
                                        $cs->carton_type_id = $bdetails ? $bdetails->carton_type_id : '';
                                    }
                                } else {
                                    $bdetails = collect($booking_details)->where('booking_id', $bd->booking_id)->where('crl_id', $cns[0]->clr_id)->first();
                                    $cs->details_id = $bdetails ? $bdetails->id : '';
                                }

                                // dd($bd->booking_id,$cns[0]->clr_id,$cns[0]->po_id,$bdetails,$booking_details);
                                $cs->po_delivery_country_name = $cns[0]->po_delivery_country_name;
                                $cs->po_delivery_country_id = $cns[0]->po_delivery_country;
                                $cs->color_name = $cns[0]->color_name;
                                $cs->clr_id = $cns[0]->clr_id;
                                $cs->art_id = isset($cns[0]->art_id) ? $cns[0]->art_id : null;
                                $cs->remarks = $cns[0]->remarks;
                                $cs->additional_color = $cns[0]->additional_color;
                                $cs->size_length = '';//collect($booking_details)->where('booking_id',$bd->booking_id)->where('clr_id',$cs->clr_id)->where('po_id',$cns[0]->po_id)->value('size_length');
                                $cs->tex_count = '';
                                $cs->thread_brand = '';
                                $cs->po_id = $cns[0]->po_id;
                                $cs->po_no = $cns[0]->po_no??'';
                                $cs->po_details = [];
                                if(in_array($bd->item_name,['Zipper','Hidden Zipper','Drawcord','Draw Cord']) && $booking_master->library_type == 1)
                                {
                                    $po_details = array_map(function($q){
                                        return ['po_id'=>$q->po_id,'po_no' => $q->po_no];
                                    },$cn->values()->toArray());
                                    $cs->po_details = $po_details;
                                }
                                $cs->qty = $bdetails ? $bdetails->garment_qty : collect($cn)->sum('po_qty');
                                $cs->booking_consumption = $bdetails ? number_format($bdetails->unit_consumption, 4, '.', '') : 0;
                                if ($bd->uom == 'Gross') {
                                    $cs->req_qty = number_format((float)($cs->qty * $cs->booking_consumption) / 144, 2, '.', '');
                                } else if ($bd->uom == 'Yard' && $booking_buyer_id == '68') {
                                    $cs->req_qty = floor($cs->qty * $cs->booking_consumption);
                                } else {
                                    $cs->req_qty = round($cs->qty * $cs->booking_consumption);
                                }
                                if ($bd->depends_on == 2 || $bd->depends_on == 6) {
                                    $cs->req_qty = collect($bd_data->poSize)->sum('req_qty');
                                }

                                $cs->booking_qty = $bdetails->qty ?? $cs->req_qty;
                                $cs->booking_max_qty = $cs->req_qty;

                                $cs->booking_unit_price = $bdetails ? number_format($bdetails->price, 4, '.', '') : 0;

                                $cs->req_value = number_format((float)$cs->req_qty * $bd->total_price, 4, '.', '');
                                if ($bd->item_name == 'Thread' || $bd->item_name == 'D-CORE') {

                                    $supplier_id = $booking_supplier_id;
                                    $bdetails = collect($booking_details)->where('booking_id', $bd->booking_id)->where('crl_id', $cs->clr_id);
                                    if($booking_master->library_type == 1)
                                    {
                                        $shade_group = collect($bdetails)->map(function ($sd) {
                                            $sd->shade_text = $sd->shade_id . '_' . $sd->remarks;
                                            return $sd;
                                        })->groupBy('shade_text');
                                        $shades = [];
                                        if (count($shade_group) > 0) {
                                            $shades = collect($shade_group)->map(function ($sd) {
                                                $shade = (object)[];
                                                $shade->shade_id = collect($sd)->first()->shade_id;
                                                $shade->remarks = collect($sd)->first()->remarks;
                                                return $shade;
                                            })->values();
                                        }

                                        // dd($shades);

                                        if (count($shades) > 0) {
                                            $skey = 0;
                                            foreach ($shades as $key => $shade) {
                                                // dd($shade);
                                                $total_price = $total_booking_qty = $total_value = 0;
                                                $cs->shades[$skey]['shade_id'] = (int)$shade->shade_id;
                                                $texes = collect($bdetails)->where('shade_id', $shade->shade_id)->where('remarks', $shade->remarks);

                                                $cs->shades[$skey]['remarks'] = $texes->count() > 0 ? $texes->first()->remarks : '';
                                                $supplier_texes = $getTexCount[$supplier_id];
                                                if (count($supplier_texes) > 0) {
                                                    foreach ($supplier_texes as $index => $tex) {
                                                        $booking_tex = collect($texes)->where('tex_id', $tex->id)->first();
                                                        $t = (object)[];
                                                        $t = clone $tex;
                                                        $t->details_id = $booking_tex ? $booking_tex->id : '';
                                                        $t->price = $booking_tex ? $booking_tex->price : $t->price;
                                                        $t->brand = $booking_tex ? $booking_tex->brand : '';
                                                        $t->unit_consumption = $booking_tex ? $booking_tex->unit_consumption : '';
                                                        $t->req_qty = $booking_tex ? $booking_tex->qty : 0;
                                                        $t->booking_price = $booking_tex ? $booking_tex->price : $t->price;
                                                        $t->total_value = number_format(($t->req_qty ? $t->req_qty : 0) * $t->price, 4, '.', '');
                                                        $t->stock_data = $booking_tex ? (!empty($booking_tex->stock_data) ? json_decode($booking_tex->stock_data) : []) : [];
                                                        // $t->order_code = $booking_tex ? $booking_tex->order_code : null;

                                                        $t->booking_req_qty = $booking_tex ? ($booking_tex->req_qty ?? $t->req_qty) : $t->req_qty;
                                                        $t->stock_qty = 0;
                                                        $t->stock_booking_qty = $booking_tex ? $booking_tex->stock_booking_qty : 0;
                                                        $total_price += $t->booking_price;
                                                        $total_booking_qty += $t->req_qty ? $t->req_qty : 0;
                                                        $total_value += $t->total_value;
                                                        $cs->shades[$skey]['tex'][$index] = $t;
                                                    }
                                                } else {
                                                    $cs->shades[$skey]['tex'] = $supplier_texes;
                                                }


                                                $cs->shades[$skey]['total_price'] = $total_price;
                                                $cs->shades[$skey]['total_booking_qty'] = $total_booking_qty;
                                                $cs->shades[$skey]['total_value'] = $total_value;
                                                $skey++;
                                            }
                                            $cs->checked = true;
                                        } else {
                                            $cs->shades[] = [
                                                'shade_id' => '',
                                                'remarks' => '',
                                                'tex' => $getTexCount[$supplier_id],
                                                'total_price' => 0,
                                                'total_booking_qty' => 0,
                                                'total_value' => 0,
                                                'stock_data' => [],
                                                // 'order_code' => null,
                                                'stock_qty' => 0,
                                                'stock_booking_qty' => 0,
                                            ];
                                            $cs->checked = false;
                                        }

                                        $cs->texCount = $getTexCount[$supplier_id];
                                        $cs->totalTexCount = count($getTexCount[$supplier_id]);
                                    }elseif($booking_master->library_type == 2){
                                        if($bdetails->count() > 0)
                                        {
                                            $cs->texes = collect($bdetails)->map(function($t){
                                                return [
                                                    'details_id' => $t->id,
                                                    'brand' => $t->brand,
                                                    'tex_id' => (int) $t->tex_id,
                                                    'length' => $t->size_length,
                                                    'shade_id' => (int) $t->shade_id,
                                                    'remarks' => $t->remarks,
                                                    'unit_consumption' => $t->unit_consumption,
                                                    'req_qty' => $t->qty,
                                                    'price' => $t->price,
                                                    'booking_price' => $t->price,
                                                    'total_value' => number_format($t->qty * $t->price, 2, '.', '')
                                                ];
                                            })->values()->all();
                                            $cs->texCount = $bdetails->count();
                                            $cs->totalTexCount = $bdetails->count();
                                            $cs->checked = true;
                                        }else{
                                            $cs->texes[] = [
                                                'details_id' => '',
                                                'brand' => '',
                                                'tex_id' => '',
                                                'length' => '',
                                                'shade_id' => '',
                                                'remarks' => '',
                                                'unit_consumption' => '',
                                                'req_qty' => '',
                                                'price' => '',
                                                'total_value' => 0,
                                            ];
                                            $cs->texCount = 1;
                                            $cs->totalTexCount = 1;
                                            $cs->checked = false;
                                        }

                                    }else{
                                        $shade_tex = isset($getTexCount[$supplier_id]) ? collect($getTexCount[$supplier_id])->keyBy('id') : [];
                                        $shades = collect($bdetails)->groupBy('shade_id')->map(function($s,$shade_id) use ($shade_tex){
                                            $shade = (Object)[];
                                            $shade->shade_id = (int) $shade_id;
                                            $shade->texes = collect($s)->map(function($t) use ($shade_tex){
                                                $tex = (Object)[];
                                                $tex->details_id  = $t->id;
                                                $tex->brand  = $t->brand;
                                                $tex->tex_id  = (int) $t->tex_id;
                                                $tex->length  = $shade_tex[$t->tex_id]->length ?? null;
                                                $tex->remarks  = $t->remarks;
                                                $tex->unit_consumption  = $t->unit_consumption;
                                                $tex->stitch_position  = $t->stitch_position;
                                                $tex->percentage  = $t->percentage;
                                                $tex->req_qty  = $t->qty;
                                                $tex->booking_req_qty  = $t->req_qty;
                                                $tex->extra_qty  = $t->extra_qty;
                                                $tex->price  = $t->price;
                                                $tex->total_value = $t->value;
                                                $tex->stock_data = $t->stock_data ? json_decode($t->stock_data) : [];
                                                $tex->stock_qty = $t->stock_booking_qty ?? 0;
                                                $tex->stock_booking_qty = $t->stock_booking_qty;
                                                $tex->prev_stock_booking_qty = $t->stock_booking_qty;
                                                return $tex;
                                            })->values();
                                            return $shade;
                                        })->values();
                                        $cs->shades = $shades;
                                        $cs->checked = true;
                                    }
                                }
                                $colorPo = collect($cns)->pluck('po_id');
                                $poSizeGroup = [];
                                if ($bd->depends_on == 3 || $bd->item_name == 'Zipper' || $bd->item_name == 'Hidden Zipper' || $bd->item_name == 'Drawcord') {
                                    $getPoSized = $poSizeData->whereIn('po_id', $colorPo);

                                    $poSizeGroup = $this->poSizeGroupWiseEdit($poSizeData, $booking_details, $bd, $size_measurements, $b, $booking_supplier_id, $byrItems, $cs->clr_id);
                                } elseif ($bd->depends_on == 5) {
                                    $getPoSized = $poSizeData->whereIn('po_id', $colorPo);
                                    $poSizeGroup = $this->poSizeIndviWiseEdit($getPoSized, $booking_details, $bd, $size_measurements, $b, $booking_supplier_id, $byrItems, $cs->clr_id);
                                }
                                if ($bd->item_name == 'Zipper' || $bd->item_name == 'Hidden Zipper' || $bd->item_name == 'Drawcord') {

                                    $bdetails = collect($zipper_details)->where('booking_id', $bd->booking_id)->where('clr_id', $cs->clr_id)->where('po_id', $cs->po_id);

                                    $cs->tape_id = count($bdetails) > 0 ? collect($bdetails)->first()->tape_id : '';
                                    $cs->poSize = collect($bdetails)->map(function ($sg) {

                                        $sg->booking_unit_price = $sg->booking_price;
                                        $sg->variation_unit_price = $sg->booking_price - $sg->booking_unit_price;

                                        $sg->total_value = number_format($sg->booking_qty * $sg->booking_price, 2, '.', '');
                                        $sg->total_require_value = number_format($sg->booking_max_qty * $sg->booking_price, 4, '.', '');
                                        $sg->booking_qty_status = false;
                                        $sg->unit_consumption_status = false;
                                        $sg->booking_price_status = false;
                                        $sg->booking_consumption = $sg->unit_consumption;

                                        return $sg;
                                    })->values()->filter();
                                }
                                // additional info

                                $cs->variation_unit_price = number_format($bd->precost_unit_price - $cs->booking_unit_price, 4, '.', '');
                                $cs->total_booking_price = number_format((float)$cs->booking_consumption * $cs->booking_unit_price, 4, '.', '');
                                $cs->booking_value = number_format($cs->booking_unit_price * $cs->booking_qty, 2, '.', '');
                                // if($bd->depends_on == 3){
                                //     $cs->poSize = $poSizeGroup;
                                // }
                                if (($bd->depends_on == 3 && $bd->item_name != 'Zipper' && $bd->item_name != 'Hidden Zipper' || $bd->item_name == 'Drawcord') || $bd->depends_on == 5) {
                                    $cs->poSize = $poSizeGroup;
                                    $cs->size_wise_qty = collect($cs->poSize)->sum('booking_qty')??0;
                                }
                                return $cs;
                            })->sortBy('size_name')->values();
                            // dd(collect($bd_data->orderPo));
                            // dd(collect($booking_details)->where('booking_id',$bd->booking_id)->whereNull('crl_id'));
                            if ($bd->item_name == 'Thread' || $bd->item_name == 'D-CORE') {
                                $thread_without_color = collect($booking_details)->where('booking_id', $bd->booking_id)->whereNull('crl_id');
                                if ($thread_without_color->count() > 0) {
                                    $thread_without_color = $thread_without_color->groupBy('garment_qty')->map(function ($q) use ($getTexCount, $booking_supplier_id,$booking_master) {
                                        $cs = (object)[];
                                        $cs->details_id = "";
                                        $cs->color_name = "";
                                        $cs->clr_id = "";
                                        $cs->remarks = "";
                                        $cs->additional_color = "";
                                        $cs->size_length = "";
                                        $cs->tex_count = "";
                                        $cs->thread_brand = "";
                                        $cs->po_id = "";
                                        $cs->qty = $q->first()->garment_qty;
                                        $cs->req_qty = 0;
                                        $cs->booking_qty = 0;
                                        $cs->booking_max_qty = 0;
                                        $cs->booking_consumption = 0;
                                        $cs->booking_unit_price = 0;
                                        $cs->req_value = 0;
                                        if($booking_master->library_type == 1)
                                        {
                                            // $shades = collect($q)->groupBy('shade_id');
                                            $shades = [];
                                            $shade_group = collect($q)->map(function ($sd) {
                                                $sd->shade_text = $sd->shade_id . '_' . $sd->remarks;
                                                return $sd;
                                            })->groupBy('shade_text');

                                            if (count($shade_group) > 0) {
                                                $shades = collect($shade_group)->map(function ($sd) {
                                                    $shade = (object)[];
                                                    $shade->shade_id = collect($sd)->first()->shade_id;
                                                    $shade->remarks = collect($sd)->first()->remarks;
                                                    return $shade;
                                                })->values();
                                            }
                                            if (count($shades) > 0) {
                                                // dd($shades);
                                                $skey = 0;
                                                foreach ($shades as $key => $shade) {

                                                    $total_price = $total_booking_qty = $total_value = 0;
                                                    $cs->shades[$skey]['shade_id'] = (int)$shade->shade_id ?? '';

                                                    $cs->shades[$skey]['remarks'] = $shade->remarks ?? '';
                                                    $supplier_texes = $getTexCount[$booking_supplier_id];
                                                    if (count($supplier_texes) > 0) {
                                                        foreach ($supplier_texes as $index => $tex) {
                                                            $booking_tex = collect($q)->where('shade_id', $shade->shade_id)->where('remarks', $shade->remarks)->where('tex_id', $tex->id)->first();
                                                            $t = (object)[];
                                                            $t = clone $tex;
                                                            $t->details_id = $booking_tex ? $booking_tex->id : '';
                                                            $t->price = $booking_tex ? $booking_tex->price : $t->price;
                                                            $t->brand = $booking_tex ? $booking_tex->brand : '';
                                                            $t->unit_consumption = $booking_tex ? $booking_tex->unit_consumption : '';
                                                            $t->req_qty = $booking_tex ? $booking_tex->qty : 0;
                                                            $t->booking_price = $booking_tex ? $booking_tex->price : $t->price;
                                                            $t->total_value = number_format(($t->req_qty ? $t->req_qty : 0) * $t->price, 4, '.', '');
                                                            $t->stock_data = $booking_tex ? (!empty($booking_tex->stock_data) ? json_decode($booking_tex->stock_data) : []) : [];
                                                            // $t->order_code = $booking_tex ? $booking_tex->order_code : null;
                                                            $t->booking_req_qty = $booking_tex ? ($booking_tex->req_qty ?? $t->req_qty) : $t->req_qty;
                                                            $t->stock_qty = 0;
                                                            $t->stock_booking_qty = $booking_tex ? $booking_tex->stock_booking_qty : 0;
                                                            $total_price += $t->booking_price;
                                                            $total_booking_qty += $t->req_qty ? $t->req_qty : 0;
                                                            $total_value += $t->total_value;
                                                            $cs->shades[$skey]['tex'][$index] = $t;
                                                        }
                                                    } else {
                                                        $cs->shades[$skey]['tex'] = $supplier_texes;
                                                    }


                                                    $cs->shades[$skey]['total_price'] = $total_price;
                                                    $cs->shades[$skey]['total_booking_qty'] = $total_booking_qty;
                                                    $cs->shades[$skey]['total_value'] = $total_value;
                                                    $skey++;
                                                }
                                                $cs->checked = true;
                                            } else {
                                                $cs->checked = false;
                                            }

                                            $cs->texCount = $getTexCount[$booking_supplier_id];
                                            $cs->totalTexCount = count($getTexCount[$booking_supplier_id]);
                                            $cs->variation_unit_price = 0;
                                            $cs->total_booking_price = 0;
                                            $cs->booking_value = 0;
                                        }elseif($booking_master->library_type == 2){
                                            if($q->count() > 0)
                                            {
                                                $cs->texes = collect($q)->map(function($t){
                                                    return [
                                                        'details_id' => $t->id,
                                                        'brand' => $t->brand,
                                                        'tex_id' => (int) $t->tex_id,
                                                        'length' => $t->size_length,
                                                        'shade_id' => (int) $t->shade_id,
                                                        'remarks' => $t->remarks,
                                                        'unit_consumption' => $t->unit_consumption,
                                                        'req_qty' => $t->qty,
                                                        'price' => $t->price,
                                                        'booking_price' => $t->price,
                                                        'total_value' => number_format($t->qty * $t->price, 2, '.', '')
                                                    ];
                                                })->values()->all();
                                                $cs->texCount = $q->count();
                                                $cs->totalTexCount = $q->count();
                                                $cs->checked = true;
                                            }else{
                                                $cs->texes[] = [
                                                    'details_id' => '',
                                                    'brand' => '',
                                                    'tex_id' => '',
                                                    'length' => '',
                                                    'shade_id' => '',
                                                    'remarks' => '',
                                                    'unit_consumption' => '',
                                                    'req_qty' => '',
                                                    'price' => '',
                                                    'total_value' => 0,
                                                ];
                                                $cs->texCount = 1;
                                                $cs->totalTexCount = 1;
                                                $cs->checked = false;
                                            }
                                        }else{
                                            $shade_tex = isset($getTexCount[$booking_supplier_id]) ? collect($getTexCount[$booking_supplier_id])->keyBy('id') : [];
                                            $shades = collect($q)->groupBy('shade_id')->map(function($s,$shade_id) use ($shade_tex){
                                                $shade = (Object)[];
                                                $shade->shade_id = (int) $shade_id;
                                                $shade->texes = collect($s)->map(function($t) use ($shade_tex){
                                                    $tex = (Object)[];
                                                    $tex->details_id  = $t->id;
                                                    $tex->brand  = $t->brand;
                                                    $tex->tex_id  = (int) $t->tex_id;
                                                    $tex->length  = $shade_tex[$t->tex_id]->length ?? null;
                                                    $tex->remarks  = $t->remarks;
                                                    $tex->unit_consumption  = $t->unit_consumption;
                                                    $tex->stitch_position  = $t->stitch_position;
                                                    $tex->percentage  = $t->percentage;
                                                    $tex->req_qty  = $t->qty;
                                                    $tex->booking_req_qty  = $t->req_qty;
                                                    $tex->extra_qty  = $t->extra_qty;
                                                    $tex->price  = $t->price;
                                                    $tex->total_value = $t->value;
                                                    $tex->stock_data = $t->stock_data ? json_decode($t->stock_data) : [];
                                                    $tex->stock_qty = $t->stock_booking_qty ?? 0;
                                                    $tex->stock_booking_qty = $t->stock_booking_qty;
                                                    $tex->prev_stock_booking_qty = $t->stock_booking_qty;
                                                    return $tex;
                                                })->values();
                                                return $shade;
                                            })->values();
                                            $cs->shades = $shades;
                                            $cs->checked = true;
                                        }

                                        return $cs;
                                    })->values();
                                    // dd($thread_without_color);
                                    $bd_data->orderPo = collect($bd_data->orderPo)->merge($thread_without_color)->values();
                                    // dd($bd_data->orderPo);
                                }
                            }
                            $totalItemD = collect($bd_data->orderPo)->where('qty', '>', 0)->count();
                            if ($totalItemD == 0) {
                                $totalItemD = 1;
                            }
                            // $tComCount = collect($bd_data->orderPo)->where('booking_consumption', '>', 0)->count()??0;
                            // if($tComCount == 0){
                            //     $tComCount = 1;
                            // }

                            // $tUnitCount = collect($bd_data->orderPo)->where('booking_unit_price', '>', 0)->count()??0;
                            // if($tUnitCount == 0){
                            //     $tUnitCount = 1;
                            // }
                            // $tPriceCount = collect($bd_data->orderPo)->where('total_booking_price', '>', 0)->count()??0;
                            // if($tPriceCount == 0){
                            //     $tPriceCount = 1;
                            // }
                            $bd_data->total_garments = collect($bd_data->orderPo)->sum('qty');
                            $totalBookingConsumption = collect($bd_data->orderPo)->where('qty', '>', 0)->sum('booking_consumption') ?? 0;
                            $bd_data->total_book_consum = $totalBookingConsumption > 0 ? number_format((float)($totalBookingConsumption / $totalItemD), 4, '.', '') : 0.0000;
                            $totalBookingUnitP = collect($bd_data->orderPo)->where('qty', '>', 0)->sum('booking_unit_price') ?? 0;
                            $bd_data->total_book_unit_price = $totalBookingUnitP > 0 ? number_format((float)($totalBookingUnitP / $totalItemD), 4, '.', '') : 0.0000;
                            $totalBookingTotalP = collect($bd_data->orderPo)->where('qty', '>', 0)->sum('total_booking_price') ?? 0;
                            $bd_data->total_book_price = $totalBookingTotalP > 0 ? number_format((float)($totalBookingTotalP / $totalItemD), 4, '.', '') : 0.0000;
                            $totalVariPrice = collect($bd_data->orderPo)->where('qty', '>', 0)->sum('variation_unit_price') ?? 0;
                            $bd_data->total_price_varia = $totalVariPrice > 0 ? number_format((float)($totalVariPrice / $totalItemD), 4, '.', '') : 0.0000;

                            $bd_data->total_book_req_qty = collect($bd_data->orderPo)->sum('booking_qty');
                            $bd_data->total_book_max_req_qty = collect($bd_data->orderPo)->sum('booking_max_qty');
                            $bd_data->total_req_qty = collect($bd_data->orderPo)->sum('req_qty');
                            $bd_data->total_req_value = number_format($bd_data->total_book_unit_price * $bd_data->total_book_max_req_qty, 4, '.', '');
                            // dd($bd_data, $bd);
                            if(in_array($bd->depends_on, [1,2,4,5,6])){
                                $bd_data->total_book_value = number_format($bd->booking_value, 2, '.', '');
                            }else{
                                $bd_data->total_book_value = number_format($bd_data->total_book_unit_price * $bd_data->total_book_req_qty, 2, '.', '');
                            }

                            if ($bd->uom == 'Gross' && in_array($bd->depends_on, [0])) {
                                $bd_data->total_req_qty = number_format((float)$bd_data->total_req_qty / 144, 2, '.', '');
                                $bd_data->total_book_req_qty = number_format((float)$bd_data->total_book_req_qty, 2, '.', '');
                                $bd_data->total_book_value = number_format((float)$bd_data->total_book_req_qty * $bd->precost_unit_price, 2, '.', '');
                                $bd_data->total_req_value = number_format((float)$bd_data->total_req_qty * $bd->precost_unit_price, 2, '.', '');
                                $bd_data->total_book_max_req_qty = number_format((float)$bd_data->total_book_max_req_qty / 144, 2, '.', '');
                            } else if ($bd->uom == 'Gross') {
                                $bd_data->total_book_req_qty = number_format((float)$bd_data->total_book_req_qty, 2, '.', '');
                                $bd_data->total_req_qty = number_format((float)$bd_data->total_req_qty, 2, '.', '');
                                $bd_data->total_book_max_req_qty = number_format((float)$bd_data->total_book_req_qty, 2, '.', '');
                            }
                            // dd($bd_data);
                        } else {
                            $bd_data->total_req_qty = $bd->booking_quantity;
                            $bd_data->total_req_value = number_format((float)$bd->booking_quantity * $bd->booking_unit_price, 4, '.', '');
                        }

                        $bd_data->rowspan = $rowspan;
                        return $bd_data;
                    })->values();

                    return $b;
                });

            $summary = [
                'item' => collect($bookItems)->values()->all(),
                'item_key' => array_key_first(collect($bookItems)->all()),
                'item_description' => collect($bookItems)->first()->description
            ];
            $data['shades'] = MrSupplierShade::select('id', 'shade_name')
            ->where('supplier_id', $booking_master->booking_supplier_id)->get();
            $data['texes'] = TexCount::where([['supplier_id',$booking_master->booking_supplier_id],['b_id',(in_array($booking_master->mr_buyer_b_id,[68,197,203]) ? 68 : $booking_master->mr_buyer_b_id)]])
                ->select('id','supplier_id','tex_name','length','price','b_id','dcore_price','tex_type',
                DB::raw("CONCAT(CONCAT(tex_name,' (',length),'','M)') as tex_name_length"))->get();

            $data['thread_brands'] = DB::table('mr_thread_brand')->get();

            $data['tapes'] = DB::table('mr_tape_color')->select('id', 'tape_color')
                ->where('supplier_id', $booking_master->booking_supplier_id)->get();
        }
        $data['booking_master'] = $booking_master;
        $data['uom'] = DB::table('uom')->select('id', 'measurement_short_name')->get();
        $data['value'] = $bookItems;
        $data['summary'] = $summary;
        $data['carton_types'] = $carton_types;
        $unit = unit_by_id();
        unset($unit[4], $unit[5]);
        $data['unit'] = $unit->values();
        $data['articles'] = collect($article)->where('mr_supplier_sup_id',$booking_master->booking_supplier_id)->all();
        return view('merch.order_booking.edit', compact('data'));
    }

    public function poSizeGroupWiseEdit($poSizeData, $booking_details, $bd, $size_measurements, $b, $booking_supplier_id, $byrItems, $clrId = null)
    {
        return collect($poSizeData)->groupBy('size_name', true)
            ->map(function ($q, $k) use ($booking_details, $bd, $size_measurements, $b, $booking_supplier_id, $clrId, $byrItems) {
                $ps = (object)[];
                $pzs = array_values($q->toArray());
                $ps->size_name = $k;
                if ($bd->depends_on == '3') {
                    $bdetails = collect($booking_details)->where('booking_id', $bd->booking_id)->where('size_id', $pzs[0]->mr_product_size_id)->where('crl_id', $clrId)->first();
                } else {
                    $bdetails = collect($booking_details)->where('booking_id', $bd->booking_id)->where('size_id', $pzs[0]->mr_product_size_id)->first();
                }
                if ($bdetails) {
                    $ps->size_length = $bdetails ? $bdetails->size_length : '';
                } else {


                    $style_reference = DB::table('mr_style')->where('stl_id', $bd->mr_style_stl_id)->value('stl_product_name');
                    if ($style_reference) {
                        $measurement = $k == '0' ? collect($size_measurements)->where('style_reference', $style_reference)->where('size', preg_split("/(\/| \?|=|X|x|-)/", $k)[0])->first() : ($k ? collect($size_measurements)->where('style_reference', $style_reference)->where('size', preg_split("/(\/| \?|=|X|x|-)/", $k)[0])->first() : '');
                        if (!$measurement) {
                            $measurement = $k == '0' ? collect($size_measurements)->where('style_id', $bd->mr_style_stl_id)->where('size', preg_split("/(\/| \?|=|X|x|-)/", $k)[0])->first() : ($k ? collect($size_measurements)->where('style_id', $bd->mr_style_stl_id)->where('size', preg_split("/(\/| \?|=|X|x|-)/", $k)[0])->first() : '');
                        }
                        if (!$measurement) {
                            $measurement = $k == '0' ? collect($size_measurements)->where('supplier_id', $booking_supplier_id)->where('size', preg_split("/(\/| \?|=|X|x|-)/", $k)[0])->first() : ($k ? collect($size_measurements)->where('supplier_id', $booking_supplier_id)->where('size', preg_split("/(\/| \?|=|X|x|-)/", $k)[0])->first() : '');
                        }
                        if ($bd->item_name == 'Hidden Zipper') {
                            $ps->size_length = $measurement ? $measurement->additional_measurement : '';
                        } elseif ($bd->item_name == 'Drawcord') {
                            $ps->size_length = $measurement ? $measurement->drawcord_measurement : '';
                        } else {
                            $ps->size_length = $measurement ? $measurement->measurement : '';
                        }
                    } else {
                        $measurement = $k == '0' ? collect($size_measurements)->where('style_id', $bd->mr_style_stl_id)->where('size', preg_split("/(\/| \?|=|X|x|-)/", $k)[0])->first() : ($k ? collect($size_measurements)->where('style_id', $bd->mr_style_stl_id)->where('size', preg_split("/(\/| \?|=|X|x|-)/", $k)[0])->first() : '');
                        if (!$measurement) {
                            $measurement = $k == '0' ? collect($size_measurements)->where('supplier_id', $booking_supplier_id)->where('size', preg_split("/(\/| \?|=|X|x|-)/", $k)[0])->first() : ($k ? collect($size_measurements)->where('supplier_id', $booking_supplier_id)->where('size', preg_split("/(\/| \?|=|X|x|-)/", $k)[0])->first() : '');
                        }
                        if ($bd->item_name == 'Hidden Zipper') {
                            $ps->size_length = $measurement ? $measurement->additional_measurement : '';
                        } elseif ($bd->item_name == 'Drawcord') {
                            $ps->size_length = $measurement ? $measurement->drawcord_measurement : '';
                        } else {
                            $ps->size_length = $measurement ? $measurement->measurement : '';
                        }
                    }
                }

                $ps->details_id = $bdetails ? $bdetails->id : '';
                $ps->tex_count = '';
                $ps->thread_brand = '';
                $ps->po_id = $pzs[0]->po_id;
                $ps->mr_product_size_id = $pzs[0]->mr_product_size_id;
                // if(isset($byrItems[$bd->mr_cat_item_id])){
                //     $ps->unit_consumption = number_format((float)$b->consumption, 4, '.', '');
                // }else{
                //     $ps->unit_consumption = number_format((float)$b->consumption+$b->extra_qty, 4, '.', '');
                // }
                $ps->unit_consumption = number_format((float)$b->consumption + $b->extra_qty, 4, '.', '');
                $ps->qty = $bdetails ? $bdetails->garment_qty : collect($q)->sum('qty');
                // if(isset($byrItems[$bd->mr_cat_item_id])){
                //     $ps->req_qty = round($ps->qty * $ps->unit_consumption);
                // }else{
                //     $ps->req_qty = round($ps->qty * $bd->unit_consumption);
                // }
                $ps->req_qty = round($ps->qty * $bd->unit_consumption);

                $ps->booking_consumption = $bdetails ? $bdetails->unit_consumption : 0;
                $ps->booking_max_qty = (int)round($ps->booking_consumption * $ps->qty);
                if ($b->uom == 'Gross') {
                    $ps->req_qty = number_format((float)($ps->unit_consumption * $ps->qty) / 144, 2, '.', '');
                    $ps->booking_max_qty = number_format((float)($ps->booking_consumption * $ps->qty) / 144, 2, '.', '');
                }
                if (isset($byrItems[$bd->mr_cat_item_id])) {

                    $qtySeq = json_decode($byrItems[$bd->mr_cat_item_id]->qty_seg);

                    foreach ($qtySeq as $key => $value) {
                        $toQty = $value->to_qty != null ? $value->to_qty : 100000;
                        if (in_array((float)$ps->req_qty, range((float)$value->form_qty, (float)$toQty))) {
                            $ps->unit_consumption = number_format((float)$b->consumption, 4, '.', '');
                            $ps->req_qty = round($ps->qty * $ps->unit_consumption);
                            $ps->req_qty = (float)$ps->req_qty + (float)$value->extra_qty;
                            break;
                        }
                    }
                }

                $ps->booking_qty = $bdetails ? $bdetails->qty : 0;
                $ps->booking_max_qty = $ps->req_qty;
                $ps->booking_price = $bdetails ? $bdetails->price : 0;
                $ps->price_variation = $b->total_price - ($ps->booking_price * $ps->booking_consumption);
                $ps->total_value = number_format((float)$ps->booking_qty * $ps->booking_price, 2, '.', '');

                $ps->booking_unit_price = $bdetails ? $bdetails->price : 0;
                $ps->variation_unit_price = $b->precost_unit_price - $ps->booking_unit_price;
                // $ps->booking_max_qty = (int) round($ps->booking_consumption * $ps->qty);

                $ps->total_require_value = number_format((float)$ps->booking_max_qty * $ps->booking_price, 4, '.', '');
                $ps->req_value = $ps->total_value;
                $ps->booking_value = number_format((float)$ps->booking_qty * $ps->booking_price, 2, '.', '');
                $ps->total_booking_price = number_format((float)$ps->booking_consumption * $ps->booking_unit_price, 4, '.', '');
                // $ps->booking_value = $ps->total_booking_price * $ps->booking_qty;
                if ($bd->item_name == 'Zipper' || $bd->item_name == 'Hidden Zipper' || $bd->item_name == 'Drawcord') {
                    $ps->teeth_color = $bdetails ? $bdetails->teeth_color : '';
                    $ps->puller_color = $bdetails ? $bdetails->puller_color : '';
                    $ps->teeth_color_reference = $bdetails ? $bdetails->teeth_color_reference : '';
                    $ps->puller_color_reference = $bdetails ? $bdetails->puller_color_reference : '';
                }
                return $ps;
            })->sortBy('size_name')->values();
    }

    public function poSizeIndviWiseEdit($poSizeData, $booking_details, $bd, $size_measurements, $b, $booking_supplier_id, $byrItems, $clrId = null)
    {
        return collect($poSizeData)->map(function ($ps, $k) use ($booking_details, $bd, $size_measurements, $b, $booking_supplier_id, $clrId, $byrItems) {
            $bdetails = collect($booking_details)->where('booking_id', $bd->booking_id)->where('po_id', $ps->po_id)->where('size_id', $ps->mr_product_size_id)->first();
            $ps->size_length = $bdetails ? $bdetails->size_length : '';

            $ps->details_id = $bdetails ? $bdetails->id : '';
            $ps->tex_count = '';
            $ps->thread_brand = '';

            $ps->unit_consumption = $bdetails ? $bdetails->unit_consumption : number_format((float)$b->consumption + $b->extra_qty, 4, '.', '');
            $ps->req_qty = round($ps->qty * $bd->unit_consumption);

            $ps->booking_consumption = $bdetails ? $bdetails->unit_consumption : 0;
            $ps->booking_max_qty = (int)round($ps->booking_consumption * $ps->qty);
            if ($b->uom == 'Gross') {
                $ps->req_qty = number_format((float)($ps->unit_consumption * $ps->qty) / 144, 2, '.', '');
                $ps->booking_max_qty = number_format((float)($ps->booking_consumption * $ps->qty) / 144, 2, '.', '');
            }
            if (isset($byrItems[$bd->mr_cat_item_id])) {
                $qtySeq = json_decode($byrItems[$bd->mr_cat_item_id]->qty_seg);
                foreach ($qtySeq as $key => $value) {
                    $toQty = $value->to_qty != null ? $value->to_qty : 100000;
                    if (in_array((float)$ps->req_qty, range((float)$value->form_qty, (float)$toQty))) {
                        $ps->unit_consumption = number_format((float)$b->consumption, 4, '.', '');
                        $ps->req_qty = round($ps->qty * $ps->unit_consumption);
                        $ps->req_qty = (float)$ps->req_qty + (float)$value->extra_qty;
                        break;
                    }
                }
            }

            $ps->booking_qty = $bdetails ? $bdetails->qty : 0;
            $ps->booking_max_qty = $ps->req_qty;
            $ps->booking_price = $bdetails ? $bdetails->price : 0;
            $ps->price_variation = $b->total_price - ($ps->booking_price * $ps->booking_consumption);
            $ps->total_value = number_format((float)$ps->booking_qty * $ps->booking_price, 2, '.', '');

            $ps->booking_unit_price = $bdetails ? $bdetails->price : 0;
            $ps->variation_unit_price = $b->precost_unit_price - $ps->booking_unit_price;
            $ps->total_require_value = number_format((float)$ps->booking_max_qty * $ps->booking_price, 4, '.', '');
            $ps->req_value = $ps->total_value;
            $ps->booking_value = number_format((float)$ps->booking_qty * $ps->booking_price, 2, '.', '');
            $ps->total_booking_price = number_format((float)$ps->booking_consumption * $ps->booking_unit_price, 4, '.', '');
            return $ps;
        })->sortBy('size_name')->values();
    }

    public function poSizeGroupWisePartialEdit($poSizeData, $booking_details, $bd, $size_measurements, $b, $booking_supplier_id, $byrItems, $clrId = null)
    {
        return collect($poSizeData)->groupBy('size_name', true)
            ->map(function ($q, $k) use ($booking_details, $bd, $size_measurements, $b, $booking_supplier_id, $clrId, $byrItems) {
                $ps = (object)[];
                $pzs = array_values($q->toArray());
                $ps->size_name = $k;
                if ($bd->depends_on == '3') {
                    $bdetails = collect($booking_details)->where('booking_id', $bd->booking_id)->where('size_id', $pzs[0]->mr_product_size_id)->where('crl_id', $clrId)->first();
                } else {
                    $bdetails = collect($booking_details)->where('booking_id', $bd->booking_id)->where('size_id', $pzs[0]->mr_product_size_id)->first();
                }
                if ($bdetails) {
                    $ps->size_length = $bdetails ? $bdetails->size_length : '';
                } else {


                    $style = DB::table('mr_style')->where('stl_id', $bd->mr_style_stl_id)->first();
                    $style_reference = $style ? $style->stl_product_name : null;
                    $style_no = $style ? $style->stl_no : null;
                    if ($style_reference) {
                        $measurement = $k ? collect($size_measurements)->where('style_reference', $style_reference)->where('size', preg_split("/(\/| \?|=|X|x|-)/", $k)[0])->first() : '';
                        if (!$measurement) {
                            $measurement = $k ? collect($size_measurements)->where('style_reference', $style_no)->where('size', preg_split("/(\/| \?|=|X|x|-)/", $k)[0])->first() : '';
                        }
                        if (!$measurement) {
                            $measurement = $k ? collect($size_measurements)->where('style_id', $bd->mr_style_stl_id)->where('size', preg_split("/(\/| \?|=|X|x|-)/", $k)[0])->first() : '';
                        }
                        if (!$measurement) {
                            $measurement = $k ? collect($size_measurements)->where('supplier_id', $booking_supplier_id)->where('size', preg_split("/(\/| \?|=|X|x|-)/", $k)[0])->first() : '';
                        }
                        if ($bd->item_name == 'Hidden Zipper') {
                            $ps->size_length = $measurement ? $measurement->additional_measurement : '';
                        } elseif ($bd->item_name == 'Drawcord') {
                            $ps->size_length = $measurement ? $measurement->drawcord_measurement : '';
                        } else {
                            $ps->size_length = $measurement ? $measurement->measurement : '';
                        }

                    } else {
                        $measurement = $k ? collect($size_measurements)->where('style_id', $bd->mr_style_stl_id)->where('size', preg_split("/(\/| \?|=|X|x|-)/", $k)[0])->first() : '';
                        if (!$measurement) {
                            $measurement = $k ? collect($size_measurements)->where('supplier_id', $booking_supplier_id)->where('size', preg_split("/(\/| \?|=|X|x|-)/", $k)[0])->first() : '';
                        }
                        if ($bd->item_name == 'Hidden Zipper') {
                            $ps->size_length = $measurement ? $measurement->additional_measurement : '';
                        } elseif ($bd->item_name == 'Drawcord') {
                            $ps->size_length = $measurement ? $measurement->drawcord_measurement : '';
                        } else {
                            $ps->size_length = $measurement ? $measurement->measurement : '';
                        }
                    }
                }

                $ps->details_id = $bdetails ? $bdetails->id : '';
                $ps->tex_count = '';
                $ps->thread_brand = '';
                $ps->po_id = $pzs[0]->po_id;
                $ps->mr_product_size_id = $pzs[0]->mr_product_size_id;
                $ps->qty = $bdetails ? $bdetails->garment_qty : collect($q)->sum('qty');
                $ps->req_qty = (int)($bdetails ? $bdetails->remaining_qty : 0);
                $ps->unit_consumption = number_format((float)$b->consumption + $b->extra_qty, 4, '.', '');
                $ps->booking_consumption = $bdetails ? $bdetails->unit_consumption : 0;
                $ps->booking_max_qty = (int)$ps->req_qty;
                if ($b->uom == 'Gross') {
                    $ps->req_qty = number_format((float)($ps->unit_consumption * $ps->qty) / 144, 2, '.', '');
                    $ps->booking_max_qty = number_format((float)($ps->booking_consumption * $ps->qty) / 144, 2, '.', '');
                }
                if (isset($byrItems[$bd->mr_cat_item_id])) {

                    $qtySeq = json_decode($byrItems[$bd->mr_cat_item_id]->qty_seg);

                    foreach ($qtySeq as $key => $value) {
                        $toQty = $value->to_qty != null ? $value->to_qty : 100000;
                        if (in_array((float)$ps->req_qty, range((float)$value->form_qty, (float)$toQty))) {
                            $ps->req_qty = (float)$ps->req_qty + (float)$value->extra_qty;
                            break;
                        }
                    }
                }

                $ps->booking_qty = $ps->req_qty;
                $ps->booking_max_qty = $ps->req_qty;
                $ps->booking_price = $bdetails ? $bdetails->price : 0;
                $ps->price_variation = $b->total_price - ($ps->booking_price * $ps->booking_consumption);
                $ps->total_value = number_format((float)$ps->booking_qty * $ps->booking_price, 2, '.', '');

                $ps->booking_unit_price = $bdetails ? $bdetails->price : 0;
                $ps->variation_unit_price = $b->precost_unit_price - $ps->booking_unit_price;
                // $ps->booking_max_qty = (int) round($ps->booking_consumption * $ps->qty);

                $ps->total_require_value = number_format((float)$ps->booking_max_qty * $ps->booking_price, 4, '.', '');
                $ps->req_value = $ps->total_value;
                $ps->booking_value = number_format((float)$ps->booking_qty * $ps->booking_price, 4, '.', '');
                $ps->total_booking_price = number_format((float)$ps->booking_consumption * $ps->booking_unit_price, 4, '.', '');
                // $ps->booking_value = $ps->total_booking_price * $ps->booking_qty;
                if ($bd->item_name == 'Zipper' || $bd->item_name == 'Hidden Zipper' || $bd->item_name == 'Drawcord') {
                    $ps->teeth_color = $bdetails ? $bdetails->teeth_color : '';
                    $ps->puller_color = $bdetails ? $bdetails->puller_color : '';
                    $ps->teeth_color_reference = $bdetails ? $bdetails->teeth_color_reference : '';
                    $ps->puller_color_reference = $bdetails ? $bdetails->puller_color_reference : '';
                }
                return $ps;
            })->
            sortBy('size_name')->values();
    }

    public function getItem(Request $request)
    {
        $data['type'] = 'success';
        try {
            $getItems = $this->bookingPiService->filteredOrderItemsList($request);
            // $getItems = $this->bookingPiService->filteredOrderList($request);
            $getItems = collect($getItems)->whereIn('order_type', [1,3,5])->where('precost_req_qty', '>', 0);
            //$data['getItems'] = collect($getItems)->sortBy('mr_material_category_mcat_id');
            $data['getItems'] = collect($getItems)->SortByDesc('order_delivery_date');

            return response()->json($data);
        } catch (\Exception $e) {
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return response()->json($data);
        }
    }

    public function seletedGroupItem(Request $request)
    {
        $data['type'] = 'success';
        try {
            $selected_data = json_decode(json_encode($request->all()), FALSE);
            $singleItem = collect($selected_data->items)->first();

            $summary = [
                'supplier_name' => $singleItem->supplier_name,
                'item_description' => $singleItem->item_description,
                'composition' => $singleItem->composition,
                'construction' => $singleItem->construction
            ];

            $bookItems = $this->selectedOrdGroupItemBook($request);
            $data['value'] = $bookItems;
            $data['summary'] = $summary;
            return response()->json($data);
        } catch (\Exception $e) {
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return response()->json($data);
        }
    }

    public function selectedOrdGroupItemBook($request)
    {

        $itemDetails = json_decode(json_encode($request->items), FALSE);
        $itemDetails = collect($itemDetails)->sortBy('category_name');
        $data = collect($itemDetails)->groupBy('item_group', true)
            ->map(function ($s) {
                $b = (object)[];
                $x = array_values($s->toArray());
                $b = clone $x[0];
                $b->total_value = number_format((float)$s->sum('precost_value'), 4, '.', '');;
                $b->precost_req_qty = number_format((float)$s->sum('precost_req_qty'), 4, '.', '');
                $b->garments_qty = $s->sum('garments_qty');
                $b->booking_unit_price = $b->precost_unit_price;
                $b->booking_consumption = $b->unit_consumption;
                $b->total_price = number_format((float)($b->unit_consumption * $b->precost_unit_price), 4, '.', '');
                $b->variation_unit_price = number_format((float)($b->precost_unit_price - $b->booking_unit_price), 4, '.', '');
                $b->total_booking_price = $b->total_price;
                $b->variation_total_price = number_format((float)($b->total_price - $b->total_booking_price), 4, '.', '');
                $b->booking_max_qty = round($b->precost_req_qty);
                $b->booking_qty = $b->booking_max_qty;
                $b->booking_value = $b->total_value;
                return $b;
            });
        return $data;
    }

    public function seletedItem(Request $request)
    {
        $data['type'] = 'success';
        try {
            $selected_data = json_decode(json_encode($request->all()), FALSE);//Arman
            $booking_supplier_id = json_decode(json_encode($request->booking_supplier_id), FALSE);
            // $bookItems = $this->selectedOrdItemBook($request);
            $getBookItems = $this->selectedOrdItemBookOperation($request);
            // dd($getBookItems);

            if(isset($getBookItems['clr_addt_name_missing']) && $getBookItems['clr_addt_name_missing'] == true)
            {
                $data['type'] = 'error';
                $data['message'] = count($getBookItems['clr_addt_name_missing_order']) > 0 ? implode(',',collect($getBookItems['clr_addt_name_missing_order'])->unique()->all()).' additional color name is missing' : 'Additional color name is missing!';
                return response()->json($data);
            }
            if ($getBookItems['type'] == 'error') {
                $data['type'] = 'error';
                $data['message'] = $getBookItems['message'];
                return response()->json($data);
            }
            $bookItems = $getBookItems['value'];
            $data['value'] = $bookItems;
            if($request->library_type == 1)
            {
                $data['shades'] = count($selected_data->items) > 0 ? MrSupplierShade::select('id', 'shade_name')
                ->where('supplier_id', $booking_supplier_id)->get() : [];
            }else{
                $data['shades'] = collect($getBookItems['shades'])->all();
                $data['texes'] = collect($getBookItems['texes'])->all();
            }
            $data['articles'] = $getBookItems['articles'];
            $data['colors'] = collect(material_color_by_id());
            $data['thread_brands'] = count($selected_data->items) > 0 ? DB::table('mr_thread_brand')->get() : [];
            $data['tapes'] = count($selected_data->items) > 0 ? DB::table('mr_tape_color')->select('id', 'tape_color')
                ->where('supplier_id', $booking_supplier_id)->get() : [];
            $data['summary'] = [
                'item' => collect($bookItems)->values()->all(),
                // 'item' => collect($bookItems)->first(),
                // 'item_key'=> array_key_first(collect($bookItems)->all()),
               // 'item_description' => collect($bookItems)->first()->item_description
            ];
            $data['article_measurements'] = DB::table('mr_zipper_article_size')->get()->keyBy('mr_article_id');
            // dd(collect($bookItems)->values()->all());
            // dd(collect($bookItems)->values()->all());

            return response()->json($data);
        } catch (\Exception $e) {
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return response()->json($data);
        }
    }

    public function selectedOrdItemBook($request)
    {
        $buyer = buyer_by_id();
        $supplier = supplier_by_id();
        $item = item_by_id();
        $getColor = material_color_by_id();
        $article = article_by_id();
        $getSize = size_by_id();
        $purchaseOrder = DB::table('mr_purchase_order')
            ->select('mr_order_entry_order_id', 'po_id', 'po_qty', 'clr_id', 'remarks')
            ->get()
            ->groupBy('mr_order_entry_order_id', true);
        $poSizes = DB::table('mr_po_size_qty')
            ->select('id', 'po_id', 'mr_product_size_id', 'qty')
            ->get();
        // ->groupBy('po_id', true);

        $getTexCount = DB::table('mr_tex_count')
            ->select('id', 'supplier_id', 'tex_name', 'length', 'price', DB::raw("'' as brand"),
                DB::raw("'' as unit_consumption"), DB::raw("'0' as req_qty"), DB::raw("'0' as booking_qty"),
                DB::raw("'0' as booking_price"), DB::raw("'' as price_difference"), DB::raw("'0' as total_value"))
            ->get()
            ->groupBy('supplier_id', true);
        $size_measurements = DB::table('mr_size_measurements')->get();

        $booking_supplier_id = json_decode(json_encode($request->booking_supplier_id), FALSE);
        $itemDetails = json_decode(json_encode($request->items), FALSE);

        $itemDetails = collect($itemDetails)->sortBy('category_name');
        $poStatus = json_decode(json_encode($request->po_status), FALSE);
        $bookCategory = json_decode(json_encode($request->booking_category), FALSE);

        $styleColor = DB::table('mr_style_color')
            ->select('stl_id', 'clr_id')
            ->get()
            ->groupBy('stl_id', true);
        // dd(collect($itemDetails)->groupBy('item_group', true));
        $data = collect($itemDetails)->groupBy('item_group', true)
            ->map(function ($s) use ($purchaseOrder, $poSizes, $getSize, $getColor, $getTexCount, $size_measurements, $booking_supplier_id, $poStatus, $bookCategory, $styleColor) {
                $b = (object)[];
                $x = array_values($s->toArray());
                $b = clone $x[0];
                $b->total_value = number_format((float)$s->sum('precost_value'), 4, '.', '');;
                $b->precost_req_qty = number_format((float)$s->sum('precost_req_qty'), 4, '.', '');
                $b->garments_qty = $s->sum('garments_qty');
                $b->booking_qty = $b->precost_req_qty;
                $b->total_booking_value = 0;//Arman
                $b->total_booking_qty = 0;//Arman

                unset($b->item_group);
                // $b->details = $s;
                $b->orderDetails = collect($s)->map(function ($bd) use ($poSizes, $purchaseOrder, $getSize, $getColor, $getTexCount, $size_measurements, $b, $booking_supplier_id, $poStatus, $bookCategory, $styleColor) {

                    $bd_data = (object)[];
                    $rowspan = 1;
                    $bd->booking_qty = round($bd->precost_req_qty);
                    $bd->total_price = number_format((float)$bd->precost_unit_price * $bd->unit_consumption, 4, '.', '');
                    $bd->total_booking_price = $bd->item_name == 'Thread' ? 0 : $bd->total_price;
                    $bd->booking_unit_price = $bd->item_name == 'Thread' ? 0 : $bd->precost_unit_price;
                    $bd->total_price_variation = $bd->item_name == 'Thread' ? 0 : number_format((float)($bd->total_price - $bd->total_booking_price), 4, '.', '');
                    $bd->total_booking_require_qty = $bd->item_name == 'Thread' ? 0 : $bd->booking_qty;//Arman
                    $bd->total_booking_qty = $bd->item_name == 'Thread' ? 0 : $bd->booking_qty;//Arman

                    $bd->total_req_value = number_format((float)$bd->booking_qty * $bd->total_price, 4, '.', '');
                    $bd->total_booking_req_value = number_format((float)$bd->booking_qty * $bd->total_price, 2, '.', '');
                    $bd->total_booking_value = $bd->item_name == 'Thread' ? 0 : number_format((float)$bd->total_booking_qty * $bd->total_booking_price, 4, '.', '');
                    $bd->total_booking_consumption = $bd->item_name == 'Thread' ? 0 : number_format((float)$b->consumption + $b->extra_qty, 4, '.', '');

                    $bd_data->orderBom = $bd;

                    if ($bookCategory == 'Assort' && $bd->depends_on != '0' && $bd->depends_on != '') {

                        $orderPo = $purchaseOrder[$bd->order_id] ?? [];
                        if ($poStatus == 'no') {

                            $orderPo = $styleColor[$bd->mr_style_stl_id] ?? [];
                            $orderPo = collect($orderPo)->map(function ($op) use ($getColor, $bd) {
                                $op->mr_order_entry_order_id = $bd->order_id;
                                $op->po_id = null;
                                $op->po_qty = 0;
                                $op->remarks = null;
                                $op->color_name = $getColor[$op->clr_id]->clr_name;
                                $op->additional_color = $getColor[$op->clr_id]->clr_addt_name ?? '';
                                $op->shade_id = '';
                                $op->brand = '';
                                return $op;
                            });
                        } else {
                            $orderPo = collect($orderPo)->map(function ($op) use ($getColor) {
                                $op->color_name = $getColor[$op->clr_id]->clr_name;
                                $op->additional_color = $getColor[$op->clr_id]->clr_addt_name ?? '';
                                $op->shade_id = '';
                                $op->brand = '';
                                return $op;
                            });
                        }

                        if (in_array($bd->depends_on, [2, 3])) {
                            if (count($orderPo) > 0) {
                                $poId = array_column($orderPo->toArray(), 'po_id');
                                $poSizeData = collect($poSizes)->whereIn('po_id', $poId)->map(function ($pza) use ($getSize) {
                                    $pza->size_name = $getSize[$pza->mr_product_size_id]->mr_product_pallete_name;
                                    return $pza;
                                });
                                $bd_data->poSize = collect($poSizeData)->groupBy('size_name', true)
                                    ->map(function ($q, $k) use ($bd, $size_measurements, $b, $booking_supplier_id) {
                                        $ps = (object)[];
                                        $pzs = array_values($q->toArray());
                                        $ps->size_name = $k;
                                        if (!$size_measurements->isEmpty()) {
                                            $supplier_id = $booking_supplier_id == $bd->mr_supplier_sup_id ? $bd->mr_supplier_sup_id : $booking_supplier_id;
                                            $measurement = $k ? collect($size_measurements)->where('supplier_id', $supplier_id)->where('size', preg_split("/(\/| \?|=|X|x)/", $k)[0])->first() : '';
                                            $ps->size_length = $measurement ? $measurement->measurement : '';
                                        } else {
                                            $ps->size_length = '';
                                        }

                                        $ps->tex_count = '';
                                        $ps->thread_brand = '';
                                        $ps->po_id = $pzs[0]->po_id;
                                        $ps->mr_product_size_id = $pzs[0]->mr_product_size_id;
                                        $ps->qty = collect($q)->sum('qty');
                                        $ps->req_qty = $bd->item_name == 'Zipper' ? (int)round($ps->qty * $bd->unit_consumption) : round($ps->qty * $bd->unit_consumption);
                                        $ps->booking_qty = $ps->req_qty;
                                        $ps->booking_max_qty = $ps->req_qty;
                                        $ps->unit_consumption = number_format((float)$b->consumption + $b->extra_qty, 4, '.', '');
                                        $ps->booking_price = $b->precost_unit_price;
                                        $ps->price_variation = 0;
                                        $ps->total_value = number_format((float)$ps->booking_qty * $ps->booking_price, 4, '.', '');
                                        $ps->total_require_value = number_format((float)$ps->booking_max_qty * $ps->booking_price, 4, '.', '');
                                        $ps->booking_qty_status = false;
                                        $ps->unit_consumption_status = false;
                                        $ps->booking_price_status = false;
                                        // additional info
                                        $ps->booking_consumption = $ps->unit_consumption;
                                        $ps->booking_unit_price = $b->precost_unit_price;
                                        $ps->variation_unit_price = $b->precost_unit_price - $ps->booking_unit_price;
                                        $ps->req_value = $ps->total_value;
                                        $ps->booking_value = $ps->total_value;
                                        $ps->total_booking_price = number_format((float)$ps->booking_consumption * $ps->booking_unit_price, 4, '.', '');
                                        $ps->teeth_color = '';
                                        $ps->puller_color = '';
                                        $ps->teeth_color_reference = '';
                                        $ps->puller_color_reference = '';
                                        return $ps;
                                    })->sortBy('size_name')->values();
                            }
                        } else {
                            $bd_data->poSize = (object)[];
                        }
                        $poSizeGroup = $bd_data->poSize;
                        $bd_data->orderPo = collect($orderPo)->groupBy('color_name', true)
                            ->map(function ($cn, $ck) use ($bd, $getTexCount, $poSizeGroup, $booking_supplier_id, $bd_data) {
                                $cs = (object)[];
                                $cns = array_values($cn->toArray());
                                $cs->color_name = $ck;
                                $cs->clr_id = $cns[0]->clr_id;
                                $cs->remarks = $cns[0]->remarks;
                                $cs->additional_color = $cns[0]->additional_color;
                                $cs->size_length = '';
                                $cs->tex_count = '';
                                $cs->thread_brand = '';
                                $cs->po_id = $cns[0]->po_id;
                                $cs->qty = collect($cn)->sum('po_qty');
                                $cs->req_qty = round($cs->qty * $bd->unit_consumption);
                                $cs->req_value = number_format((float)$cs->req_qty * $bd->total_price, 4, '.', '');
                                $cs->booking_qty = $cs->req_qty;
                                $cs->booking_max_qty = $cs->req_qty;
                                if ($bd->item_name == 'Thread') {
                                    $supplier_id = $booking_supplier_id == $bd->mr_supplier_sup_id ? $bd->mr_supplier_sup_id : $booking_supplier_id;
                                    $cs->shades[] = [
                                        'shade_id' => '',
                                        'tex' => $getTexCount[$supplier_id],
                                        'total_price' => 0,
                                        'total_booking_qty' => 0,
                                        'total_value' => 0,
                                    ];
                                    $cs->texCount = $getTexCount[$supplier_id];
                                    $cs->totalTexCount = count($getTexCount[$supplier_id]);
                                }
                                if ($bd->item_name == 'Zipper') {
                                    $cs->tape_id = '';
                                    $cs->poSize = $bd_data->poSize;
                                }
                                // additional info
                                $cs->booking_consumption = $bd->unit_consumption;
                                $cs->booking_unit_price = $bd->precost_unit_price;
                                $cs->variation_unit_price = $bd->precost_unit_price - $cs->booking_unit_price;
                                $cs->booking_value = $cs->req_value;
                                $cs->total_booking_price = number_format((float)$cs->booking_consumption * $cs->booking_unit_price, 4, '.', '');
                                if ($bd->depends_on == 3) {
                                    $cs->poSize = $poSizeGroup;
                                }
                                return $cs;
                            })->sortBy('size_name')->values();
                        $bd_data->total_garments = collect($bd_data->orderPo)->sum('qty');
                        $bd_data->total_book_consum = number_format((float)(collect($bd_data->orderPo)->sum('booking_consumption') / collect($bd_data->orderPo)->count()) ?? 0, 4, '.', '');
                        $bd_data->total_book_unit_price = number_format((float)(collect($bd_data->orderPo)->sum('booking_unit_price') / collect($bd_data->orderPo)->count()) ?? 0, 4, '.', '');
                        $bd_data->total_book_price = number_format((float)(collect($bd_data->orderPo)->sum('total_booking_price') / collect($bd_data->orderPo)->count()) ?? 0, 4, '.', '');
                        $bd_data->total_price_varia = number_format((float)(collect($bd_data->orderPo)->sum('variation_unit_price') / collect($bd_data->orderPo)->count()) ?? 0, 4, '.', '');
                        $bd_data->total_book_req_qty = collect($bd_data->orderPo)->sum('booking_qty');
                        $bd_data->total_book_max_req_qty = $bd_data->total_book_req_qty;
                        $bd_data->total_req_qty = collect($bd_data->orderPo)->sum('req_qty');
                        $bd_data->total_req_value = number_format((float)collect($bd_data->orderPo)->sum('req_value'), 4, '.', '');
                        $bd_data->total_book_value = number_format((float)collect($bd_data->orderPo)->sum('booking_value'), 4, '.', '');
                    } else {
                        $bd_data->total_req_qty = $bd->booking_qty;
                        $bd_data->total_req_value = number_format((float)$bd->booking_qty * $bd->total_price, 4, '.', '');
                    }
                    $bd_data->rowspan = $rowspan;
                    return $bd_data;
                });

                return $b;
            });

        return $data;
    }

    public function selectedOrdItemBookOperation($request)
    {
        // dd($request->all());
        // for booking
        try {
            $clr_addt_name_missing = false;
            $clr_addt_name_missing_order = [];
            $thread_ie_library_error = [];
            $libraryType = $request->library_type;
            $zipper_order_po = count($request->order_po_list) > 0 ? collect($request->order_po_list)
            ->filter(fn($order) => collect($order['po_list'])->contains('checked', true))
            ->flatMap(fn($order) => collect($order['po_list'])
                ->where('checked', true)
                ->pluck('po_id')
            )
            ->values()
            ->toArray() : [];

            $buyer = buyer_by_id();
            $supplier = supplier_by_id();
            $item = item_by_id();
            $getColor = material_color_by_id();
            $article = article_by_id();
            $getSize = size_by_id();
            $countries = country_by_id();
            $supplier_articles = collect($article)->where('mr_supplier_sup_id',$request->booking_supplier_id)->all();

            $itemDetails = json_decode(json_encode($request->items), FALSE);
            $itemDetails = collect($itemDetails)->sortBy('category_name');

            $bookingData = DB::table('mr_booking as mb')
            ->join('mr_booking_masters as bm','mb.mr_booking_id','bm.mr_booking_id')
            ->whereIn('mb.mr_order_bom_costing_booking_id',collect($itemDetails)->pluck('id')->all())
            ->selectRaw("bm.id,mb.mr_order_bom_costing_booking_id as bom_id,mb.booking_type as bom_type,mb.order_id,mb.mr_cat_item_id as item_id,mb.booking_value as value,
            CONCAT_WS('_',mb.mr_order_bom_costing_booking_id,mb.order_id,mb.booking_type,mb.mr_cat_item_id) as group_key")
            ->get();

            $piData = DB::table('cm_pi_details as cpd')
                ->join('cm_pi_master as cpm','cpd.pi_id','cpm.id')
                ->whereIn('cpm.booking_master_id',collect($bookingData)->pluck('id')->all())
                ->whereIn('cpd.mr_order_bom_costing_booking_id',collect($bookingData)->pluck('bom_id')->all())
                ->selectRaw("cpm.booking_master_id,cpm.id,cpd.mr_order_bom_costing_booking_id as bom_id,cpd.order_id,cpd.bom_type,cpd.mr_cat_item_id as item_id,cpd.pi_value as value,cpm.ref_pi_id,
                CONCAT_WS('_',cpd.mr_order_bom_costing_booking_id,cpd.order_id,cpd.bom_type,cpd.mr_cat_item_id) as group_key")
                ->get();

            $regularPi = collect($piData)->whereNull('ref_pi_id');
            $revisionPi = collect($piData)->whereNotNull('ref_pi_id');
            $regularPi = collect($regularPi)->whereNotIn('id',collect($revisionPi)->pluck('ref_pi_id')->unique()->all());
            $booking_items = collect($bookingData)->whereNotIn('id',collect($piData)->pluck('booking_master_id')->unique()->all());
            $previous_value      =  collect($regularPi)->merge($revisionPi)->merge($booking_items)->groupBy('group_key')->map(function($q){
                return collect($q)->sum('value');
            });
            // booking details
            $bookingBreakDown = [];
            $zipperBookingBreakDown = [];

            $bomIds = collect($bookingData)->pluck('bom_id')->unique()->filter()->values();
            $getItemNames = collect($itemDetails)->pluck('item_name')->unique()->toArray();
            if ($bomIds->isNotEmpty()) {
                $bookingBreakDown = DB::table('mr_booking as b')
                    ->select([
                        'b.mr_order_bom_costing_booking_id as bom_id',
                        'b.mr_cat_item_id',
                        'b.depends_on',
                        'bd.po_id',
                        'bd.size_id',
                        'bd.country_id',
                        'bd.size_length',
                        'bd.tex_id',
                        'bd.shade_id',
                        DB::raw('COALESCE(bd.qty, b.booking_qty) as booked_qty'),
                        DB::raw('COALESCE(bd.crl_id, b.mr_material_color_id) as clr_id'),
                        DB::raw('CONCAT_WS("-", COALESCE(bd.crl_id, 0), COALESCE(bd.shade_id, 0), COALESCE(bd.tex_id, 0)) as clr_shade_tex_id'),
                        DB::raw('CONCAT_WS("-", COALESCE(bd.crl_id, 0), COALESCE(bd.tex_id, 0)) as clr_tex_id'),
                        DB::raw('CONCAT_WS("-", COALESCE(bd.crl_id, 0), COALESCE(bd.size_id, 0)) as clr_size_id'),
                        DB::raw('CONCAT_WS("-", COALESCE(bd.po_id, 0), COALESCE(bd.size_id, 0)) as po_size_id'),
                    ])
                    ->leftJoin('mr_booking_details as bd', 'b.id', '=', 'bd.booking_id')
                    ->whereIn('b.mr_order_bom_costing_booking_id', $bomIds)
                    ->get()
                    ->groupBy('bom_id');
                if(array_intersect($getItemNames, ['Zipper','Hidden Zipper','Drawcord','Draw Cord'])) {
                    $zipperBookingBreakDown = DB::table('mr_booking as b')
                        ->select([
                            'b.mr_order_bom_costing_booking_id as bom_id',
                            'b.mr_cat_item_id',
                            'b.depends_on',
                            'bd.po_id',
                            'bd.tape_id',
                            'bd.clr_id',
                            'bd.size_length',
                            'bd.size_name',
                            DB::raw('COALESCE(bd.booking_qty, b.booking_qty) as booked_qty'),
                            DB::raw('CONCAT_WS("-", COALESCE(bd.clr_id, 0), COALESCE(bd.size_name, 0)) as clr_size'),
                            DB::raw('CONCAT_WS("-", COALESCE(bd.po_id, 0), COALESCE(bd.clr_id, 0), COALESCE(bd.size_name, 0)) as po_clr_size'),
                            // DB::raw('CONCAT_WS("-", COALESCE(bd.tape_id, 0), COALESCE(bd.size_length, 0)) as tape_size'),
                            // DB::raw('CONCAT_WS("-", COALESCE(bd.po_id, 0), COALESCE(bd.tape_id, 0), COALESCE(bd.size_length, 0)) as po_tape_size'),
                        ])
                        ->leftJoin('mr_booking_size_details as bd', 'b.id', '=', 'bd.booking_id')
                        ->whereIn('b.mr_order_bom_costing_booking_id', $bomIds)
                        ->get()
                        ->groupBy('bom_id');
                }
            }
            // dd($bomIds, $bookingBreakDown);
            // liability qty
            $mainFabOrderIds = collect($itemDetails)->whereIn('item_sub_category_name', ['Main Fabric', 'Shell Fabric'])->pluck('order_id')->unique();

            $ordLiabilityQty = [];
            if(count($mainFabOrderIds) > 0){
                $ordLiabilityQty = DB::table('mr_order_ref_liability')
                    ->select('order_id', DB::raw('SUM(qty) as liability_qty'))
                    ->whereIn('order_id', $mainFabOrderIds)
                    ->groupBy('order_id')
                    ->pluck('liability_qty', 'order_id');
            }
            // article wise stock
            // dd($itemDetails);
            $mainFabArtIds = collect($itemDetails)->whereIn('item_sub_category_name', ['Main Fabric', 'Shell Fabric'])->pluck('mr_article_id')->unique()->filter();
            $ordStockQty = [];
            if(count($mainFabArtIds) > 0){
                $units = DB::table('hr_unit')->pluck('hr_unit_short_name', 'hr_unit_id');
                $ordStockQty = DB::table('mbm_store_inventory.st_stocks as s')
                    ->select('s.unit_id', 'o.order_code', 's.order_id', 's.item_id', 's.stock', 's.clr_id', 's.art_id', 'i.id', 'i.roll', 'i.remaining_qty as qty', 's.id as stock_id', DB::raw("CONCAT_WS('-', s.unit_id,s.order_id,s.item_id,s.clr_id,s.art_id) as item_key"), DB::raw("CONCAT_WS('-', s.clr_id,s.art_id) as clr_art"))
                    ->leftJoin('mr_order_entry as o', 's.order_id', '=', 'o.order_id')
                    ->join('mbm_store_inventory.st_inventory as i', function($join) {
                        $join->on('s.unit_id', '=', 'i.unit_id')
                             ->on('s.order_id', '=', 'i.order_id')
                             ->on('s.clr_id', '=', 'i.clr_id')
                             ->on('s.art_id', '=', 'i.art_id')
                             ->where('i.roll_stage', 2)
                             ->where('i.remaining_qty', '>', 0);
                    })
                    ->where('o.mr_buyer_b_id', $request->buyer_id)
                    ->whereIn('s.art_id', $mainFabArtIds)
                    ->where('s.stock', '>', 0)
                    ->where('s.item_type', 1)
                    ->get();

                $ordStockQty = collect($ordStockQty)->groupBy('clr_art', true)
                    ->map(function($q)use($units, $getColor, $article, $item){
                        return collect($q)->groupBy('stock_id', true)
                            ->map(function($i)use($units, $getColor, $article, $item){
                                $obj = collect($i)->first();
                                $artClr = (object)[];
                                $artClr->stock_id = $obj->stock_id;
                                $artClr->unit_name = $units[$obj->unit_id]??null;
                                $artClr->order_code = $obj->order_code;
                                $artClr->clr_name = ($getColor[$obj->clr_id]->clr_name??null).'-'.($getColor[$obj->clr_id]->clr_addt_name??null);
                                $artClr->article_name = $article[$obj->art_id]->art_name??null;
                                $artClr->total_yds = collect($i)->sum('qty')??0;
                                $artClr->checked = false;
                                $artClr->qty_yds = 0;
                                $artClr->rolls = collect($i)->map(function($r){
                                    return collect($r)->only(['id', 'roll', 'qty', 'checked'])->merge(['checked'=>false]);
                                });
                                return $artClr;
                            });
                    });
            }

            
            $getOrderIds = collect($itemDetails)->pluck('order_id')->unique();
            $purchaseOrder = DB::table('mr_purchase_order')
                ->select('mr_order_entry_order_id', 'po_id', 'po_qty', 'clr_id', 'po_delivery_country', 'remarks', 'po_no',DB::raw("CONCAT_WS('_',po_no,clr_id)  as po_clr"))
                ->whereIn('mr_order_entry_order_id', $getOrderIds)
                ->when(count($zipper_order_po) > 0,function($q) use ($zipper_order_po){
                    $q->whereIn('po_id',$zipper_order_po);
                })
                ->get();
            $getPoIds = collect($purchaseOrder)->pluck('po_id')->unique();
            $purchaseOrder = collect($purchaseOrder)->groupBy('mr_order_entry_order_id', true)->map(function ($q) use ($countries) {
                collect($q)->map(function ($r) use ($countries) {
                    $r->po_delivery_country_name = $countries[$r->po_delivery_country]->cnt_name ?? null;
                    return $r;
                });
                return $q;
            });
            $poSizes = DB::table('mr_po_size_qty')
                ->select('id', 'po_id', 'mr_product_size_id', 'qty')
                ->whereIn('po_id', $getPoIds)
                ->get();

            $size_measurements = DB::table('mr_size_measurements')->whereNull('deleted_at')->orderByDesc('id')->get();

            $booking_supplier_id = json_decode(json_encode($request->booking_supplier_id), FALSE);
            $booking_buyer_id = json_decode(json_encode($request->buyer_id), FALSE);
            $style_supplier_thread_data = [];
            if(in_array('Thread', $getItemNames) || in_array('D-CORE', $getItemNames)){
                if($libraryType == 1)
                {
                    $color_shades = DB::table('thread_tex_consumption_master as bd')
                        ->select('bd.clr_id', 'bd.shade_id', 'bd.type', 'bd.remarks', 'ss.shade_name')
                        ->leftJoin('mr_supplier_shades as ss', 'bd.shade_id', 'ss.id')
                        ->where('ss.supplier_id', $booking_supplier_id)
                        ->whereNull('bd.deleted_at')
                        ->orderBy('bd.id', 'asc')->get();

                    $color_shades_texes = DB::table('thread_tex_consumption_child as bd')
                        ->select('m.clr_id', 'm.shade_id', 'bd.tex_id', 'bd.consumption as unit_consumption', 'bd.brand_id as brand', 'm.type', 'm.remarks')
                        ->leftJoin('thread_tex_consumption_master as m', 'bd.t_t_c_master_id', 'm.id')
                        ->leftJoin('mr_supplier_shades as ss', 'm.shade_id', 'ss.id')
                        ->where('ss.supplier_id', $booking_supplier_id)
                        ->whereNull('bd.deleted_at')
                        ->get();
                }else{

                    $color_shades = MrSupplierShade::where('supplier_id',$booking_supplier_id)->select('id','supplier_id','shade_name')->get();
                    $color_shades_texes = TexCount::where([['supplier_id',$booking_supplier_id],['b_id',$request->buyer_id]])
                    ->select('id','supplier_id','tex_name','length','price','b_id','dcore_price','tex_type',
                    DB::raw("CONCAT(CONCAT(tex_name,' (',length),'','M)') as tex_name_length"))->get();

                    if($libraryType == 3)
                    {
                        $style_supplier_thread_data = DB::table('thread_style_wise_suppliers as tsws')
                        ->join('thread_supplier_wise_colors as tswc','tsws.id','tswc.tsws_id')
                        ->whereIn('tsws.stl_id',$itemDetails->pluck('mr_style_stl_id')->unique()->filter()->all())
                        ->where('tsws.supplier_id',$booking_supplier_id)
                        ->selectRaw("tsws.stl_id,tsws.supplier_id,tswc.clr_id,tswc.color_data,CONCAT_WS('_',tsws.stl_id,tsws.supplier_id,tswc.clr_id) as group_key")
                        ->get()->groupBy('group_key')->map(function($q){
                            return json_decode($q->first()->color_data);
                        });
                        // dd($style_supplier_thread_data);
                    }
                }
                if($color_shades->isEmpty())
                {
                    $res['type'] = 'error';
                    $res['message'] = 'Shade Library Data Not Found For This Supplier!';
                    return $res;
                }
                if($color_shades_texes->isEmpty())
                {
                    $res['type'] = 'error';
                    $res['message'] = 'Tex Library Data Not Found For This Supplier!';
                    return $res;
                }

            }else{
                $color_shades = collect([]);
                $color_shades_texes = collect([]);
            }

            $common_shades_library = collect([]);
            $additional_shades_library = collect([]);

            if (!$color_shades->isEmpty() && $libraryType == 1) {
                $common_shades_library = collect($color_shades)->where('type', 1)->groupBy('clr_id')->map(function ($q) {
                    return collect($q)->map(function ($sd) {
                        $sd->shade_text = $sd->shade_id . '_' . str_replace(' ', '_', $sd->remarks);
                        return $sd;
                    })->groupBy('shade_text')->map(function ($sd) {
                        $shade = (object)[];
                        $shade->shade_id = collect($sd)->first()->shade_id;
                        $shade->shade_name = collect($sd)->first()->shade_name;
                        $shade->remarks = collect($sd)->first()->remarks;
                        return $shade;
                    })->values();
                    // return collect($q)->pluck('shade_id')->unique();
                });

                $additional_shades_library = collect($color_shades)->where('type', 2)->groupBy('clr_id')->map(function ($q) {
                    return collect($q)->map(function ($sd) {
                        $sd->shade_text = $sd->shade_id . '_' . str_replace(' ', '_', $sd->remarks);
                        return $sd;
                    })->groupBy('shade_text')->map(function ($sd) {
                        $shade = (object)[];
                        $shade->shade_id = collect($sd)->first()->shade_id;
                        $shade->shade_name = collect($sd)->first()->shade_name;
                        $shade->remarks = collect($sd)->first()->remarks;
                        return $shade;
                    })->values();
                });
            }
            // dd($color_shades);
            $bookCategory = json_decode(json_encode($request->booking_category), FALSE);
            $getPoCosting = [];
            /*foreach ($itemDetails as $key => $value) {
                $getPoCosting[$value->order_id . '-' . $value->mr_cat_item_id] = DB::table('mr_po_bom_costing_booking')
                    ->select('id', 'item_description', 'clr_id', 'size', 'precost_req_qty', 'precost_unit_price', 'precost_value')
                    ->where('order_id', $value->order_id)
                    ->where('mr_cat_item_id', $value->mr_cat_item_id)
                    ->get();
            }*/
            $styleColor = DB::table('mr_style_color')
                ->select('stl_id', 'clr_id')
                ->get()
                ->groupBy('stl_id', true);

            $byrItems = DB::table('mr_buyer_items')->select('item_id', 'qty_seg')->whereNotNull('qty_seg')->where('buyer_id', $request->buyer_id)->get()->keyBy('item_id');
            $getBooking = DB::table('mr_booking')->select('mr_order_bom_costing_booking_id', 'qty')->where('booking_status', 3)->get()->groupBy('mr_order_bom_costing_booking_id', true);
            // $getBooking = collect($getBooking)->groupBy('mr_order_bom_costing_booking_id', true)->map(function($q){
            //     return $q->sum('qty')??0;
            // });

            $data = collect($itemDetails)->groupBy('id', true)
                ->map(function ($s,$skey) use ($previous_value, $bookingBreakDown, $zipperBookingBreakDown, $ordLiabilityQty, $ordStockQty,$purchaseOrder, $poSizes, $getSize, $getColor, $size_measurements, $booking_supplier_id, $booking_buyer_id,
                $bookCategory, $styleColor, $byrItems, $common_shades_library, $additional_shades_library, $color_shades_texes, $color_shades, $getBooking,
                $libraryType,$request,&$clr_addt_name_missing,&$clr_addt_name_missing_order,$style_supplier_thread_data,$zipper_order_po) {
                    $b = (object)[];
                    $x = array_values($s->toArray());
                    $b = clone $x[0];
                    $b->total_value = number_format((float)$s->sum('precost_value'), 4, '.', '');
                    $b->precost_req_qty = number_format((float)$s->sum('precost_req_qty'), 4, '.', '');

                    if ($b->uom == 'Gross') {
                        $b->precost_unit_price = number_format((float)$b->precost_unit_price * 144, 4, '.', '');
                        $b->precost_req_qty = number_format((float)$b->precost_req_qty / 144, 4, '.', '');
                    } else if ($b->uom == 'Yard' && $booking_buyer_id == '68') {
                        $b->precost_req_qty = floor($b->precost_req_qty);
                    }
                    $getTexCount = (object)[];

                    if (in_array($b->item_name, ['Thread', 'D-CORE'])) {
                        $tex_type = $b->thread_brand == "D-CORE" ? 'D-CORE' : 'Thread';
                        $getTexCount = DB::table('mr_tex_count')
                            ->select('id', 'supplier_id', 'b_id','tex_name', 'length', 'price', 'tex_type', DB::raw("'' as brand"),
                                DB::raw("'' as unit_consumption"), DB::raw("'0' as req_qty"), DB::raw("'0' as booking_qty"),DB::raw("'0' as booking_req_qty"),
                                DB::raw("'0' as booking_price"), DB::raw("'' as price_difference"), DB::raw("'0' as total_value"),DB::raw("null as stock_data"),
                                DB::raw("'0' as stock_qty"),DB::raw("'0' as stock_booking_qty"))
                            ->where('tex_type', $tex_type)
                            ->where('b_id', in_array($booking_buyer_id,[68,197,203]) ? 68 : $booking_buyer_id)
                            ->whereNull('deleted_at')
                            ->get()
                            ->groupBy('supplier_id', true);

                        // $mr_costing_booking = MrBooking::where(['mr_order_bom_costing_booking_id' => $s->first()->id, 'booking_status' => 3]);
                        $mr_costing_booking = $getBooking[$s->first()->id]??collect([]);
                        if ($mr_costing_booking->count()) {
                            $qty = $mr_costing_booking->first()->qty;
                            if ((int)$s->first()->garments_qty < (int)$qty) {
                                throw new \Exception("Booking quantity is grater than Garment quantity. Please contact with IT Team.");
                            }
                            $b->garments_qty = (int)$s->first()->garments_qty - (int)$qty;
                        } else {
                            $b->garments_qty = $s->sum('garments_qty');
                        }
                    } else {
                        $b->garments_qty = $s->sum('garments_qty');
                    }

                    // $s->garments_qty = $b->garments_qty;
                    $b->booking_qty = $b->precost_req_qty;
                    $b->total_booking_value = 0;
                    $b->total_booking_qty = 0;

                    unset($b->item_group);
                    // $b->details = $s;

                    $b->orderDetails = collect($s)->map(function ($bd) use ($previous_value, $bookingBreakDown, $zipperBookingBreakDown, $ordLiabilityQty, $ordStockQty, $poSizes, $purchaseOrder, $getSize, $getColor, $getTexCount, $size_measurements, $b, $booking_supplier_id,
                    $booking_buyer_id, $bookCategory, $styleColor, $byrItems, $common_shades_library, $additional_shades_library, $color_shades_texes, $color_shades,
                    $getBooking,$libraryType,$request,&$clr_addt_name_missing,&$clr_addt_name_missing_order,$style_supplier_thread_data) {

                        /*if($bd->order_type != 1){
                            $bd->booked = $this->getItemBooked($bd);
                        }*/
                        // $mr_costing_booking = MrBooking::where(['mr_order_bom_costing_booking_id' => $bd->id, 'booking_status' => 3]);
                        $bd->previous_booking_value = $previous_value[$bd->id.'_'.$bd->order_id.'_'.$bd->booking_type.'_'.$bd->mr_cat_item_id] ?? 0;
                        $bd->liability_qty = $ordLiabilityQty[$bd->order_id] ?? 0;

                        $mr_costing_booking = $getBooking[$bd->id]??collect([]);
                        if (in_array($bd->item_name, ['Thread', 'D-CORE'])) {
                            if ($mr_costing_booking->count()) {
                                $qty = $mr_costing_booking->first()->qty;
                                if ((int)$bd->garments_qty < (int)$qty) {
                                    throw new \Exception("Booking quantity is grater than Garment quantity. Please contact with IT Team.");
                                }
                                $bd->garments_qty = (int)$bd->garments_qty - (int)$qty;
                            }
                            $thBookedData = $bookingBreakDown[$bd->id] ?? [];
                            $groupedData = [];
                            foreach ($thBookedData as $item) {
                                $clrId = $item->clr_id;
                                $shadeId = $item->shade_id;
                                $texId = $item->tex_id;
                                $qty = $item->booked_qty ?? 0;
                                if (!isset($groupedData[$clrId])) {
                                    $groupedData[$clrId] = [];
                                }

                                if (!isset($groupedData[$clrId][$shadeId])) {
                                    $groupedData[$clrId][$shadeId] = [];
                                }

                                if (!isset($groupedData[$clrId][$shadeId][$texId])) {
                                    $groupedData[$clrId][$shadeId][$texId] = 0;
                                }
                                $groupedData[$clrId][$shadeId][$texId] += $qty;
                            }
                            $bd->booked_data = $groupedData;
                        }

                        $greigeData = null;
                        if ($bd->booking_ref_id != null && $bd->greige_booking_status == '1') {
                            $greigeData = DB::table('mr_booking')
                                ->select('booking_consumption', 'booking_unit_price')
                                ->where('booking_type', $bd->booking_type)
                                ->where('mr_booking_id', $bd->booking_ref_id)
                                ->where('mr_cat_item_id', $bd->mr_cat_item_id)
                                ->where('order_id', $bd->order_id)
                                ->first();
                            if ($greigeData != null) {
                                $bd->unit_consumption = number_format((float)$greigeData->booking_consumption, 4, '.', '');
                                $bd->precost_unit_price = $greigeData->booking_unit_price;
                                $bd->precost_req_qty = round($bd->unit_consumption * $bd->garments_qty) ?? 0;
                            }
                        }
                        $bd_data = (object)[];

                        $rowspan = 1;
                        if ($bd->uom == 'Gross') {
                            $bd->precost_unit_price = number_format((float)$bd->precost_unit_price * 144, 4, '.', '');
                            $bd->precost_req_qty = number_format((float)$bd->precost_req_qty / 144, 4, '.', '');
                            $bd->booking_qty = number_format((float)$bd->precost_req_qty, 2, '.', '');
                        } else if ($bd->uom == 'Yard' && $booking_buyer_id == '68') {
                            $bd->booking_qty = floor($bd->precost_req_qty);
                        } else {
                            $bd->booking_qty = round($bd->precost_req_qty);
                        }

                        $bd->increase_status = isset($byrItems[$bd->mr_cat_item_id]) ? 1 : 0;
                        $bd->buyer_items = [];
                        if ($bd->increase_status == 1) {
                            $bd->buyer_items = json_decode($byrItems[$bd->mr_cat_item_id]->qty_seg);
                        }

                        if ($greigeData != null) {
                            $bd->precost_value = number_format((float)$bd->precost_unit_price * $bd->precost_req_qty, 2, '.', '');
                        }

                        if($bd->depends_on == '0' || $bd->depends_on == '') {
                            $bd->req_qty = $bd->booking_qty;
                            $bd->booked_qty = 0;
                            if(isset($bookingBreakDown[$bd->id])) {
                                // $grouped = collect($bookingBreakDown[$bd->id])->first();
                                $bd->booked_qty = collect($bookingBreakDown[$bd->id])->sum('booked_qty')??0;
                                if($bd->booked_qty > 0) {
                                    $bd->booking_qty = max(0, $bd->booking_qty - $bd->booked_qty);
                                }
                            }
                        }

                        $bd->total_price = number_format((float)$bd->precost_unit_price * $bd->unit_consumption, 4, '.', '');
                        $bd->total_booking_price = in_array($bd->item_name, ['Thread', 'D-CORE']) ? 0 : $bd->total_price;
                        $bd->booking_unit_price = in_array($bd->item_name, ['Thread', 'D-CORE']) ? 0 : $bd->precost_unit_price;

                        $bd->total_price_variation = in_array($bd->item_name, ['Thread', 'D-CORE']) ? 0 : number_format((float)($bd->total_price - $bd->total_booking_price), 4, '.', '');
                        $bd->total_booking_require_qty = in_array($bd->item_name, ['Thread', 'D-CORE']) ? 0 : $bd->booking_qty;
                        $bd->total_booking_qty = in_array($bd->item_name, ['Thread', 'D-CORE']) ? 0 : $bd->booking_qty;
                        $bd->total_req_value = number_format((float)$bd->booking_qty * $bd->precost_unit_price, 4, '.', '');
                        $bd->total_booking_req_value = number_format((float)$bd->booking_qty * $bd->precost_unit_price, 2, '.', '');
                        $bd->total_booking_value = in_array($bd->item_name, ['Thread', 'D-CORE']) ? 0 : $bd->total_req_value;
                        $bd->total_booking_consumption = in_array($bd->item_name, ['Thread', 'D-CORE']) ? 0 : number_format((float)$b->consumption + $b->extra_qty, 4, '.', '');
                        $bd->gmt_qty = $bd->garments_qty;
                        $bd->global_gmt_qty = $bd->depends_on == '0'?$bd->gmt_qty:$bd->garments_qty;
                        $bd->order_qty = $bd->order_qty??$bd->garments_qty;
                        $bd->precost_value = round(($bd->unit_consumption * $bd->order_qty)*$bd->precost_unit_price, 2);
                        
                        if(in_array($bd->item_name, ['Thread', 'D-CORE']) && (int)$bd->size > 0) {
                            $bd->precost_value = round((($bd->unit_consumption/$bd->size) * $bd->order_qty)*$bd->precost_unit_price, 2);
                        }
                        $bd->remaining_value = ($bd->precost_value - $bd->previous_booking_value) > 0 ? number_format($bd->precost_value - $bd->previous_booking_value,2,'.','') : 0;
                        if((int)$bd->depends_on > 0){
                            $bd->global_unit_consumption = $bd->unit_consumption;
                            $bd->global_unit_price = $bd->precost_unit_price;
                            $bd->global_qty = '';
                        }
                        if(($bd->depends_on == '0' || $bd->depends_on == '1' || $bd->depends_on == '') && $bd->mr_material_category_mcat_id == 1 && $request->booking_supplier_id != $bd->mr_supplier_sup_id)
                        {
                            $bd->mr_article_id = null;
                        }
                        $bd->library_type = $libraryType;
                        $bd_data->orderBom = $bd;

                        if ($bookCategory == 'Assort' && $bd->depends_on != '0' && $bd->depends_on != '') {
                            $getPo = $purchaseOrder[$bd->order_id] ?? [];
                            if(count($getPo) > 0){
                                $getPo = array_values($getPo->toArray());
                            }

                            if($bd->zipper_type == '2' && count($getPo) > 1){
                                $getPo[0]->po_qty = collect($getPo)->sum('po_qty');
                                $getPo = [$getPo[0]];
                                // $bd->zipper_type = '0';
                            }
                            // dd(count($getPo) == 0,$purchaseOrder->first());
                            $bd_data->po_status = 'yes';
                            $orderPo = $getPo;

                            if (count($getPo) == 0) {
                                $bd_data->po_status = 'no';
                                $orderPo = $styleColor[$bd->mr_style_stl_id] ?? [];
                                $orderPo = collect($orderPo)->map(function ($op) use ($getColor, $bd, $request) {
                                    $op->mr_order_entry_order_id = $bd->order_id;
                                    $op->po_id = null;
                                    $op->po_qty = 0;
                                    $op->remarks = null;
                                    $op->color_name = $getColor[$op->clr_id]->clr_name;
                                    $op->additional_color = $getColor[$op->clr_id]->clr_addt_name ?? '';
                                    $op->shade_id = '';
                                    $op->brand = '';
                                    $op->po_delivery_country = '';
                                    $op->po_delivery_country_name = '';
                                    return $op;
                                });
                            } else {
                                $orderPo = collect($orderPo)->map(function ($op) use ($getColor,$bd, $request) {
                                    $op->color_name = $getColor[$op->clr_id]->clr_name;
                                    $op->additional_color = $getColor[$op->clr_id]->clr_addt_name ?? '';
                                    $op->shade_id = '';
                                    $op->brand = '';
                                    return $op;
                                });
                            }
                          
                            if (in_array($bd->depends_on, [2, 3, 5, 6]) && count($getPo) > 0) {
                                $poId = array_column($orderPo->toArray(), 'po_id');
                                if($bd->zipper_type == '2'){
                                    $poSizes = collect($poSizes);
                                }else{
                                    $poSizes = collect($poSizes)->whereIn('po_id', $poId);
                                }
                                $poSizeData = collect($poSizes)->map(function ($pza) use ($bd, $getSize) {
                                    $pza->size_name = $bd->depends_on == 6 ? explode('x', $getSize[$pza->mr_product_size_id]->mr_product_pallete_name)[0] : $getSize[$pza->mr_product_size_id]->mr_product_pallete_name;
                                    return $pza;
                                });
                                // $bd->zipper_type = '0';
                                if ($bd->depends_on == 2 || $bd->depends_on == 6) {
                                    $bd_data->poSize = $this->poSizeGroupWise($poSizeData, $bookingBreakDown, $zipperBookingBreakDown, $bd, $size_measurements, $b, $booking_supplier_id, $byrItems);
                                }
                            } else {
                                $poSizeData = [];
                                $bd_data->poSize = (object)[];
                            }
                            // dd($poSizeData);
                            //$poSizeGroup = $bd_data->poSize;
                            
                            if ($bd->depends_on == '4') {
                                $orderPo = collect($orderPo)->groupBy('po_delivery_country_name', true);
                            } elseif ($bd->depends_on == '5') {
                                $orderPo = collect($orderPo)->groupBy('po_id', true);
                            } else {
                                if(in_array($bd->item_name,['Zipper','Hidden Zipper','Drawcord','Draw Cord']) && $libraryType == 1)
                                {
                                    $orderPo = collect($orderPo)->groupBy('po_clr', true);
                                }else{
                                    $orderPo = collect($orderPo)->groupBy('color_name', true);
                                } 
                            }
                          
                            $bd_data->orderPo = collect($orderPo)->map(function ($cn, $ck) use ($bd, $bookingBreakDown, $zipperBookingBreakDown, $ordStockQty, $getTexCount, $booking_supplier_id, $bd_data, $poSizeData, $size_measurements, $b, $byrItems,
                                $getColor, $booking_buyer_id, $common_shades_library, $additional_shades_library, $color_shades_texes, $color_shades,
                                 $mr_costing_booking,$libraryType,$request,&$clr_addt_name_missing,&$clr_addt_name_missing_order,$style_supplier_thread_data) {
                                $cs = (object)[];
                                $cs->adjustment_stock = null;
                                $cns = array_values($cn->toArray());
                                $cs->po_delivery_country_name = $cns[0]->po_delivery_country_name;
                                $cs->po_delivery_country_id = $cns[0]->po_delivery_country;
                                $cs->color_name = $cns[0]->color_name;
                                $cs->clr_id = $cns[0]->clr_id;
                                $cs->gmt_clr_id = $cns[0]->clr_id;
                                $cs->remarks = $cns[0]->remarks;
                                $cs->additional_color = $cns[0]->additional_color;
                                if($bd->mr_material_category_mcat_id == 2) {
                                    $cs->remarks = $cs->color_name.'-'.$cs->additional_color;
                                }
                                if($booking_buyer_id == 68 && empty($cs->additional_color) && $bd->mr_material_category_mcat_id == 1)
                                {
                                    $clr_addt_name_missing = true;
                                    $clr_addt_name_missing_order[] = $bd->order_code;
                                }
                                $cs->size_length = '';
                                $cs->tex_count = '';
                                $cs->thread_brand = '';
                                $cs->po_id = $cns[0]->po_id;
                                $cs->po_no = $cns[0]->po_no??'';
                                $cs->po_details = [];
                                if(in_array($bd->item_name,['Zipper','Hidden Zipper','Drawcord','Draw Cord']) && $libraryType == 1)
                                {
                                    $po_details = array_map(function($q){
                                        return ['po_id'=>$q->po_id,'po_no' => $q->po_no];
                                    },$cn->values()->toArray());
                                    $cs->po_details = $po_details;
                                }
                                $cs->mr_article_id = (($bd->depends_on == '0' || $bd->depends_on == '1' || $bd->depends_on == '') && $bd->mr_material_category_mcat_id == 1 && $request->booking_supplier_id != $bd->mr_supplier_sup_id) ? null : $bd->mr_article_id;
                                $cs->qty = $mr_costing_booking->count() > 0 ? 0 : collect($cn)->sum('po_qty');
                                if ($bd->uom == 'Gross') {
                                    $cs->req_qty = number_format((float)($cs->qty * $bd->unit_consumption) / 144, 2, '.', '');
                                } else if ($bd->uom == 'Yard' && $booking_buyer_id == '68') {
                                    $cs->req_qty = floor($cs->qty * $bd->unit_consumption);
                                } else {
                                    $cs->req_qty = round($cs->qty * $bd->unit_consumption);
                                }
                                if ($bd->depends_on == 2 || $bd->depends_on == 6) {
                                    $cs->req_qty = collect($bd_data->poSize)->sum('req_qty');
                                }
                                if(in_array($bd->item_sub_category_name, ['Main Fabric', 'Shell Fabric'])){
                                    // dd($ordStockQty, $cs->clr_id); // 5024, 5008
                                    $cs->adjustment_stock = $ordStockQty[$cs->clr_id.'-'.$cs->mr_article_id]??null;
                                    // $cs->adjustment_stock = $ordStockQty['5024-'.$cs->mr_article_id]??null;
                                }
                                if(isset($cs->adjustment_stock)){
                                    $cs->adjustment_yds = collect($cs->adjustment_stock)->sum('total_yds')??0;
                                }else{
                                    $cs->adjustment_yds = 0;
                                }
                                $cs->adjustment_qty = 0;
                                // $cs->req_qty = round($cs->qty * $bd->unit_consumption);
                                $cs->req_value = number_format((float)$cs->req_qty * $bd->precost_unit_price, 2, '.', '');
                                $cs->booking_qty = $cs->req_qty;
                                $cs->booking_max_qty = $cs->req_qty;
                                if ($bd->item_name == 'Thread' || $bd->item_name == 'D-CORE') {
                                    $shades = [];
                                    $additional_shades = [];
                                    $style_shades = [];
                                    $supplier_id = $booking_supplier_id == $bd->mr_supplier_sup_id ? $bd->mr_supplier_sup_id : $booking_supplier_id;

                                    if($libraryType == 1)
                                    {
                                        
                                        if (in_array($booking_buyer_id, [68,196,197,203])) {
                                            $shades = isset($common_shades_library[$cs->clr_id]) ? $common_shades_library[$cs->clr_id] : [];
                                            $additional_shades = isset($additional_shades_library[$cs->clr_id]) ? $additional_shades_library[$cs->clr_id] : [];
                                        } else {
                                            $color_booking_id = DB::table('mr_booking_details')->where('crl_id', $cs->clr_id)->whereNotNull('shade_id')->orderBy('id', 'asc')->value('booking_id');

                                            if ($color_booking_id) {
                                                $shades = DB::table('mr_booking_details as bd')->leftJoin('mr_supplier_shades as ss', 'bd.shade_id', 'ss.id')
                                                    ->where([['bd.crl_id', $cs->clr_id], ['bd.booking_id', $color_booking_id], ['ss.supplier_id', $supplier_id]])
                                                    ->orderBy('bd.id', 'asc')->pluck('bd.shade_id')->unique();
                                            }
                                        }
                              
                                        if (in_array($booking_buyer_id, [68,196,197,203])) {
                                            if (count($shades) > 0) {
                                                $cs->shades = [];
                                                $clr_id = $cs->clr_id;
                                                // dd($clr_id);
                                                // if($cn->clr_id == 7593) {
                                                //     dd($clr_id);
                                                // }
                                                $qty = $mr_costing_booking->count() ? 0 : $cs->qty;
                                                $shade_tex = isset($getTexCount[$supplier_id]) ? $getTexCount[$supplier_id] : [];

                                                if (count($shade_tex) > 0) {
                                                    foreach ($shades as $key => $shade) {
                                                        $s_Tex = [];
                                                        foreach ($shade_tex as $tkey => $tx) {
                                                            $t_e_x = (object)[];
                                                            $t_e_x = clone $tx;
                                                            if (in_array($booking_buyer_id, [68,196,197,203])) {
                                                     
                                                                if ($shade->remarks) {
                                                                    $tex = collect($color_shades_texes)
                                                                        ->where('clr_id', $clr_id)
                                                                        ->where('shade_id', $shade->shade_id)
                                                                        ->where('remarks', $shade->remarks)
                                                                        ->where('tex_id', $tx->id)
                                                                        ->where('type', 1);
                                                                } else {
                                                                    $tex = collect($color_shades_texes)
                                                                        ->where('clr_id', $clr_id)
                                                                        ->where('shade_id', $shade->shade_id)->where('tex_id', $tx->id)
                                                                        ->where('type', 1);
                                                                }

                                                                $tex = $tex ? $tex->first() : [];
                                                            } else {
                                                                $tex = DB::table('mr_booking_details')
                                                                    ->where(['crl_id' => $clr_id, 'shade_id' => $shade, 'tex_id' => $tx->id])
                                                                    ->orderBy('id', 'asc')->first();
                                                            }
                                                          
                                                            // $t_e_x->price = $bd->item_name == 'Thread' ? $tx->price : $tx->dcore_price;
                                                            $t_e_x->price = $tx->price;
                                                            $t_e_x->brand = $bd->thread_brand == 'D-CORE' ? 'D-CORE' : ($tex ? $tex->brand : '');
                                                            $t_e_x->unit_consumption = $tex ? $tex->unit_consumption : 0;
                                                            // $t_e_x->order_code = null;
                                                            $t_e_x->stock_data = [];
                                                            $t_e_x->stock_qty = 0;
                                                            $t_e_x->percentage = null;
                                                            $t_e_x->extra_qty = null;
                                                            $t_e_x->stock_booking_qty = 0;
                                                            $bk_qty = ($qty * ($tex ? $tex->unit_consumption : 0)) / $tx->length;
                                                            
                                                            if ($bk_qty <= 0) {
                                                                $t_e_x->req_qty = 0;
                                                            } else {
                                                                if ($bk_qty > 0 && $bk_qty < 1) {
                                                                    $t_e_x->req_qty = 1;
                                                                } else {
                                                                    $t_e_x->req_qty = round($bk_qty);
                                                                }
                                                            }
                                                            $t_e_x->booking_req_qty = $t_e_x->req_qty;
                                                            $t_e_x->booked_qty = 0;
                                                            if (isset($bookingBreakDown[$bd->id])) {
                                                                $groupKeBook = $bookingBreakDown[$bd->id];
                                                                $sums = [];
                                                                foreach ($groupKeBook as $item) {
                                                                    $key = $item->clr_shade_tex_id;
                                                                    $sums[$key] = ($sums[$key] ?? 0) + ($item->booked_qty ?? 0);
                                                                }
                                                                $clrShadeTexId = ($cs->clr_id ?? 0) . '-' . ($shade->shade_id ?? 0). '-' . ($t_e_x->id ?? 0);
                                                                if (isset($sums[$clrShadeTexId])) {
                                                                    $t_e_x->booked_qty = $sums[$clrShadeTexId];
                                                                }

                                                                if (!empty($t_e_x->booked_qty) && $t_e_x->booked_qty > 0) {
                                                                    $t_e_x->req_qty = max(0, $t_e_x->req_qty - $t_e_x->booked_qty);
                                                                }
                                                            }
                                                            
                                                            // dd($qty,$q->unit_consumption,$q->length,$bk_qty,$q->req_qty);
                                                            $t_e_x->total_value = number_format(($t_e_x->req_qty > 0 ? $t_e_x->req_qty : 0) * ($t_e_x->price > 0 ? $t_e_x->price : 0), 2, '.', '');
                                                            $s_Tex[] = $t_e_x;
                                                        }
                                                        $cs->shades[$key]['shade_id'] = (int)$shade->shade_id;
                                                        $cs->shades[$key]['remarks'] = $shade->remarks;


                                                        $cs->shades[$key]['tex'] = $s_Tex;

                                                        $cs->shades[$key]['total_booking_qty'] = collect($s_Tex)->sum('req_qty');
                                                        $cs->shades[$key]['total_value'] = collect($s_Tex)->sum('total_value');

                                                    }

                                                }
                                            } else {
                                                $clr_id = $cs->clr_id;
                                                $cs->shades[] = [
                                                    'shade_id' => '',
                                                    'remarks' => '',
                                                    // 'tex' => collect($getTexCount[$supplier_id])->map(function ($tx) use ($bd) {
                                                        // $tx->price = $bd->item_name == 'Thread' ? $tx->price : $tx->dcore_price;
                                                        // return $tx;
                                                    // }),
                                                    'tex' => collect($getTexCount[$supplier_id])->map(function($q)use($bookingBreakDown, $bd, $clr_id){
                                                        $q->booked_qty = 0;
                                                        /*if (isset($bookingBreakDown[$bd->id])) {
                                                            $groupKeBook = $bookingBreakDown[$bd->id];
                                                            $sums = [];
                                                            foreach ($groupKeBook as $item) {
                                                                $key = $item->clr_tex_id;
                                                                $sums[$key] = ($sums[$key] ?? 0) + ($item->booked_qty ?? 0);
                                                            }
                                                            $clrTexId = ($clr_id ?? 0) . '-' . ($q->id ?? 0);
                                                            if (isset($sums[$clrTexId])) {
                                                                $q->booked_qty = $sums[$clrTexId];
                                                            }

                                                            if (!empty($q->booked_qty) && $q->booked_qty > 0) {
                                                                $q->req_qty = max(0, $q->req_qty - $q->booked_qty);
                                                            }
                                                        }
                                                        $q->booking_req_qty = $q->req_qty;*/
                                                        $q->percentage = null;
                                                        $q->extra_qty = null;
                                                        $q->stock_data = [];
                                                        return $q;
                                                    }),
                                                    'total_price' => 0,
                                                    'total_booking_qty' => 0,
                                                    'total_value' => 0,
                                                ];
                                            }

                                            if (count($additional_shades) > 0 && in_array($booking_buyer_id, [68,196,197,203])) {
                                                $cs->additional_shades = [];
                                                $clr_id = $cs->clr_id;
                                                $qty = $mr_costing_booking->count() ? 0 : $cs->qty;
                                                $additional_shade_tex = isset($getTexCount[$supplier_id]) ? $getTexCount[$supplier_id] : [];
                                                
                                                if (count($additional_shade_tex) > 0) {
                                                    foreach ($additional_shades as $key => $shade) {
                                                        $s_Tex = [];
                                                        foreach ($additional_shade_tex as $tkey => $tx) {
                                                            $t_e_x = (object)[];
                                                            $t_e_x = clone $tx;
                                                            if ($shade->remarks) {
                                                                $tex = collect($color_shades_texes)
                                                                    ->where('clr_id', $clr_id)
                                                                    ->where('shade_id', $shade->shade_id)
                                                                    ->where('remarks', $shade->remarks)
                                                                    ->where('tex_id', $tx->id)
                                                                    ->where('type', 2);
                                                            } else {
                                                                $tex = collect($color_shades_texes)
                                                                    ->where('clr_id', $clr_id)
                                                                    ->where('shade_id', $shade->shade_id)->where('tex_id', $tx->id)
                                                                    ->where('type', 2);
                                                            }
                                                            // $tex  = collect($color_shades_texes)->where('clr_id',$clr_id)->where('shade_id',$shade)->where('tex_id',$tx->id)->where('type',2);
                                                            // $t_e_x->price = $bd->item_name == 'Thread' ? $tx->price : $tx->dcore_price;
                                                            $t_e_x->price = $tx->price;
                                                            $tex = $tex ? $tex->first() : [];


                                                            $t_e_x->brand = $bd->thread_brand == 'D-CORE' ? 'D-CORE' : ($tex ? $tex->brand : '');
                                                            $t_e_x->unit_consumption = $tex ? $tex->unit_consumption : 0;
                                                            // $t_e_x->order_code = null;
                                                            $t_e_x->stock_data = [];
                                                            $t_e_x->stock_qty = 0;
                                                            $t_e_x->percentage = null;
                                                            $t_e_x->extra_qty = null;
                                                            $t_e_x->stock_booking_qty = 0;
                                                            $bk_qty = ($qty * ($tex ? $tex->unit_consumption : 0)) / $tx->length;

                                                            if ($bk_qty <= 0) {
                                                                $t_e_x->req_qty = 0;
                                                            } else {
                                                                if ($bk_qty > 0 && $bk_qty < 1) {
                                                                    $t_e_x->req_qty = 1;
                                                                } else {
                                                                    $t_e_x->req_qty = round($bk_qty);
                                                                }
                                                            }
                                                            $t_e_x->booking_req_qty = $t_e_x->req_qty;
                                                            $t_e_x->booked_qty = 0;
                                                            if (isset($bookingBreakDown[$bd->id])) {
                                                                $groupKeBook = $bookingBreakDown[$bd->id];
                                                                $sums = [];
                                                                foreach ($groupKeBook as $item) {
                                                                    $key = $item->clr_shade_tex_id;
                                                                    $sums[$key] = ($sums[$key] ?? 0) + ($item->booked_qty ?? 0);
                                                                }
                                                                $clrShadeTexId = ($cs->clr_id ?? 0) . '-' . ($shade->shade_id ?? 0). '-' . ($t_e_x->id ?? 0);
                                                                if (isset($sums[$clrShadeTexId])) {
                                                                    $t_e_x->booked_qty = $sums[$clrShadeTexId];
                                                                }

                                                                if (!empty($t_e_x->booked_qty) && $t_e_x->booked_qty > 0) {
                                                                    $t_e_x->req_qty = max(0, $t_e_x->req_qty - $t_e_x->booked_qty);
                                                                }
                                                            }
                                                            
                                                            $t_e_x->total_value = number_format(($t_e_x->req_qty > 0 ? $t_e_x->req_qty : 0) * ($t_e_x->price > 0 ? $t_e_x->price : 0), 2, '.', '');
                                                            $s_Tex[] = $t_e_x;
                                                        }
                                                        // $shade_reamrks = collect($color_shades)->where('clr_id',$clr_id)->where('shade_id',$shade)->where('type',2);
                                                        // $reamrks_text = count($shade_reamrks) > 0 ? $shade_reamrks->first()->remarks : "";
                                                        $cs->additional_shades[$key]['shade_id'] = (int)$shade->shade_id;
                                                        $cs->additional_shades[$key]['remarks'] = $shade->remarks;
                                                        $cs->additional_shades[$key]['tex'] = $s_Tex;
                                                        $cs->additional_shades[$key]['total_booking_qty'] = collect($s_Tex)->sum('req_qty');
                                                        $cs->additional_shades[$key]['total_value'] = collect($s_Tex)->sum('total_value');
                                                    }
                                                }

                                            } else {
                                                $cs->additional_shades[] = [
                                                    'shade_id' => '',
                                                    'remarks' => '',
                                                // 'tex' => collect($getTexCount[$supplier_id])->map(function ($tx) use ($bd) {
                                                //     $tx->price = $bd->item_name == 'Thread' ? $tx->price : $tx->dcore_price;
                                                //     return $tx;
                                                // }),
                                                    'tex' => collect($getTexCount[$supplier_id])->map(function($q)use($bookingBreakDown, $bd, $clr_id){
                                                        $q->percentage = null;
                                                        $q->extra_qty = null;
                                                        $q->booked_qty = 0;
                                                        /*if (isset($bookingBreakDown[$bd->id])) {
                                                            $groupKeBook = $bookingBreakDown[$bd->id];
                                                            $sums = [];
                                                            foreach ($groupKeBook as $item) {
                                                                $key = $item->clr_tex_id;
                                                                $sums[$key] = ($sums[$key] ?? 0) + ($item->booked_qty ?? 0);
                                                            }
                                                            $clrTexId = ($clr_id ?? 0) . '-' . ($q->id ?? 0);
                                                            if (isset($sums[$clrTexId])) {
                                                                $q->booked_qty = $sums[$clrTexId];
                                                            }

                                                            if (!empty($q->booked_qty) && $q->booked_qty > 0) {
                                                                $q->req_qty = max(0, $q->req_qty - $q->booked_qty);
                                                            }
                                                        }
                                                        $q->booking_req_qty = $q->req_qty;*/
                                                        $q->stock_data = [];
                                                        return $q;
                                                    }),
                                                    'total_price' => 0,
                                                    'total_booking_qty' => 0,
                                                    'total_value' => 0,
                                                ];
                                            }
                                        } else {
                                           
                                            if (count($shades) > 0) {
                                                $cs->shades = [];
                                                $clr_id = $cs->clr_id;
                                                $qty = $mr_costing_booking->count() ? 0 : $cs->qty;
                                                $shade_tex = isset($getTexCount[$supplier_id]) ? $getTexCount[$supplier_id] : [];
                                                if (count($shade_tex) > 0) {
                                                    foreach ($shades as $key => $shade) {
                                                        $s_Tex = [];
                                                        foreach ($shade_tex as $tkey => $tx) {
                                                            $t_e_x = (object)[];
                                                            $t_e_x = clone $tx;
                                                            if ($booking_buyer_id == 68) {
                                                                $tex = collect($color_shades_texes)->where('clr_id', $clr_id)->where('shade_id', $shade)->where('tex_id', $tx->id)->where('type', 1);
                                                                $tex = $tex ? $tex->first() : [];
                                                            } else {
                                                                $tex = DB::table('mr_booking_details')
                                                                    ->where(['crl_id' => $clr_id, 'shade_id' => $shade, 'tex_id' => $tx->id])
                                                                    ->orderBy('id', 'asc')->first();
                                                            }
                                                            // $t_e_x->price = $bd->item_name == 'Thread' ? $tx->price : $tx->dcore_price;
                                                            $t_e_x->price = $tx->price;
                                                            $t_e_x->brand = $bd->thread_brand == 'D-CORE' ? 'D-CORE' : ($tex ? $tex->brand : '');
                                                            $t_e_x->unit_consumption = $tex ? $tex->unit_consumption : 0;
                                                            // $t_e_x->order_code = null;
                                                            $t_e_x->stock_data = [];
                                                            $t_e_x->stock_qty = 0;
                                                            $t_e_x->percentage = null;
                                                            $t_e_x->extra_qty = null;
                                                            $t_e_x->stock_booking_qty = 0;
                                                            $bk_qty = ($qty * ($tex ? $tex->unit_consumption : 0)) / $tx->length;

                                                            if ($bk_qty <= 0) {
                                                                $t_e_x->req_qty = 0;
                                                            } else {
                                                                if ($bk_qty > 0 && $bk_qty < 1) {
                                                                    $t_e_x->req_qty = 1;
                                                                } else {
                                                                    $t_e_x->req_qty = round($bk_qty);
                                                                }

                                                            }
                                                            $t_e_x->booking_req_qty = $t_e_x->req_qty;
                                                            $t_e_x->booked_qty = 0;
                                                            if (isset($bookingBreakDown[$bd->id])) {
                                                                $groupKeBook = $bookingBreakDown[$bd->id];
                                                                $sums = [];
                                                                foreach ($groupKeBook as $item) {
                                                                    $key = $item->clr_shade_tex_id;
                                                                    $sums[$key] = ($sums[$key] ?? 0) + ($item->booked_qty ?? 0);
                                                                }
                                                                $clrShadeTexId = ($cs->clr_id ?? 0) . '-' . ($shade->shade_id ?? 0). '-' . ($t_e_x->id ?? 0);
                                                                if (isset($sums[$clrShadeTexId])) {
                                                                    $t_e_x->booked_qty = $sums[$clrShadeTexId];
                                                                }

                                                                if (!empty($t_e_x->booked_qty) && $t_e_x->booked_qty > 0) {
                                                                    $t_e_x->req_qty = max(0, $t_e_x->req_qty - $t_e_x->booked_qty);
                                                                }
                                                            }
                                                            
                                                            // dd($qty,$q->unit_consumption,$q->length,$bk_qty,$q->req_qty);
                                                            $t_e_x->total_value = number_format(($t_e_x->req_qty > 0 ? $t_e_x->req_qty : 0) * ($t_e_x->price > 0 ? $t_e_x->price : 0), 2, '.', '');
                                                            $s_Tex[] = $t_e_x;
                                                        }

                                                        $shade_reamrks = collect($color_shades)->where('clr_id', $clr_id)->where('shade_id', $shade)->where('type', 1);
                                                        $reamrks_text = count($shade_reamrks) > 0 ? $shade_reamrks->first()->remarks : "";
                                                        $cs->shades[$key]['shade_id'] = (int)$shade;
                                                        $cs->shades[$key]['remarks'] = $reamrks_text;


                                                        $cs->shades[$key]['tex'] = $s_Tex;

                                                        $cs->shades[$key]['total_booking_qty'] = collect($s_Tex)->sum('req_qty');
                                                        $cs->shades[$key]['total_value'] = collect($s_Tex)->sum('total_value');
                                                    }
                                                }
                                            } else {
                                                $clr_id = $cs->clr_id;
                                                $cs->shades[] = [
                                                    'shade_id' => '',
                                                    'remarks' => '',
                                                // 'tex' => collect($getTexCount[$supplier_id])->map(function ($tx) use ($bd) {
                                                //     $tx->price = $bd->item_name == 'Thread' ? $tx->price : $tx->dcore_price;
                                                //     return $tx;
                                                // }),
                                                    'tex' => collect($getTexCount[$supplier_id])->map(function($q)use($bookingBreakDown, $bd, $clr_id){
                                                        $q->booked_qty = 0;
                                                        /*if (isset($bookingBreakDown[$bd->id])) {
                                                            $groupKeBook = $bookingBreakDown[$bd->id];
                                                            $sums = [];
                                                            foreach ($groupKeBook as $item) {
                                                                $key = $item->clr_tex_id;
                                                                $sums[$key] = ($sums[$key] ?? 0) + ($item->booked_qty ?? 0);
                                                            }
                                                            $clrTexId = ($clr_id ?? 0) . '-' . ($q->id ?? 0);
                                                            if (isset($sums[$clrTexId])) {
                                                                $q->booked_qty = $sums[$clrTexId];
                                                            }

                                                            if (!empty($q->booked_qty) && $q->booked_qty > 0) {
                                                                $q->req_qty = max(0, $q->req_qty - $q->booked_qty);
                                                            }
                                                        }
                                                        $q->booking_req_qty = $q->req_qty;*/
                                                        $q->stock_data = [];
                                                        return $q;
                                                    }),
                                                    'total_price' => 0,
                                                    'total_booking_qty' => 0,
                                                    'total_value' => 0,
                                                ];
                                            }
                                            
                                            if (count($additional_shades) > 0 ) {

                                                $cs->additional_shades = [];
                                                $clr_id = $cs->clr_id;
                                                $qty = $mr_costing_booking->count() ? 0 : $cs->qty;
                                                $additional_shade_tex = isset($getTexCount[$supplier_id]) ? $getTexCount[$supplier_id] : [];
                                                if (count($additional_shade_tex) > 0) {
                                                    foreach ($additional_shades as $key => $shade) {
                                                        $s_Tex = [];
                                                        foreach ($additional_shade_tex as $tkey => $tx) {
                                                            $t_e_x = (object)[];
                                                            $t_e_x = clone $tx;

                                                            $tex = collect($color_shades_texes)->where('clr_id', $clr_id)->where('shade_id', $shade)->where('tex_id', $tx->id)->where('type', 2);
                                                            $tex = $tex ? $tex->first() : [];

                                                            // $t_e_x->price = $bd->item_name == 'Thread' ? $tx->price : $tx->dcore_price;
                                                            $t_e_x->price = $tx->price;
                                                            $t_e_x->brand = $bd->thread_brand == 'D-CORE' ? 'D-CORE' : ($tex ? $tex->brand : '');
                                                            $t_e_x->unit_consumption = $tex ? $tex->unit_consumption : 0;
                                                            // $t_e_x->order_code = null;
                                                            $t_e_x->stock_data = [];
                                                            $t_e_x->stock_qty = 0;
                                                            $t_e_x->stock_booking_qty = 0;
                                                            $bk_qty = ($qty * ($tex ? $tex->unit_consumption : 0)) / $tx->length;

                                                            if ($bk_qty <= 0) {
                                                                $t_e_x->req_qty = 0;
                                                            } else {
                                                                if ($bk_qty > 0 && $bk_qty < 1) {
                                                                    $t_e_x->req_qty = 1;
                                                                } else {
                                                                    $t_e_x->req_qty = round($bk_qty);
                                                                }
                                                            }
                                                            $t_e_x->booking_req_qty = $t_e_x->req_qty;
                                                            $t_e_x->booked_qty = 0;
                                                            if (isset($bookingBreakDown[$bd->id])) {
                                                                $groupKeBook = $bookingBreakDown[$bd->id];
                                                                $sums = [];
                                                                foreach ($groupKeBook as $item) {
                                                                    $key = $item->clr_shade_tex_id;
                                                                    $sums[$key] = ($sums[$key] ?? 0) + ($item->booked_qty ?? 0);
                                                                }
                                                                $clrShadeTexId = ($cs->clr_id ?? 0) . '-' . ($shade->shade_id ?? 0). '-' . ($t_e_x->id ?? 0);
                                                                if (isset($sums[$clrShadeTexId])) {
                                                                    $t_e_x->booked_qty = $sums[$clrShadeTexId];
                                                                }

                                                                if (!empty($t_e_x->booked_qty) && $t_e_x->booked_qty > 0) {
                                                                    $t_e_x->req_qty = max(0, $t_e_x->req_qty - $t_e_x->booked_qty);
                                                                }
                                                            }
                                                            
                                                            $t_e_x->total_value = number_format(($t_e_x->req_qty > 0 ? $t_e_x->req_qty : 0) * ($t_e_x->price > 0 ? $t_e_x->price : 0), 2, '.', '');
                                                            $s_Tex[] = $t_e_x;
                                                        }
                                                        $shade_reamrks = collect($color_shades)->where('clr_id', $clr_id)->where('shade_id', $shade)->where('type', 2);
                                                        $reamrks_text = count($shade_reamrks) > 0 ? $shade_reamrks->first()->remarks : "";
                                                        $cs->additional_shades[$key]['shade_id'] = (int)$shade;
                                                        $cs->additional_shades[$key]['remarks'] = $reamrks_text;
                                                        $cs->additional_shades[$key]['tex'] = $s_Tex;
                                                        $cs->additional_shades[$key]['total_booking_qty'] = collect($s_Tex)->sum('req_qty');
                                                        $cs->additional_shades[$key]['total_value'] = collect($s_Tex)->sum('total_value');
                                                    }
                                                }

                                            } else {

                                                $cs->additional_shades[] = [
                                                    'shade_id' => '',
                                                    'remarks' => '',
                                                // 'tex' => collect($getTexCount[$supplier_id])->map(function ($tx) use ($bd) {
                                                //     $tx->price = $bd->item_name == 'Thread' ? $tx->price : $tx->dcore_price;
                                                //     return $tx;
                                                // }),
                                                    'tex' => collect($getTexCount[$supplier_id])->map(function($q)use($bookingBreakDown, $bd, $clr_id){
                                                        $q->booked_qty = 0;
                                                        /*if (isset($bookingBreakDown[$bd->id])) {
                                                            $groupKeBook = $bookingBreakDown[$bd->id];
                                                            $sums = [];
                                                            foreach ($groupKeBook as $item) {
                                                                $key = $item->clr_tex_id;
                                                                $sums[$key] = ($sums[$key] ?? 0) + ($item->booked_qty ?? 0);
                                                            }
                                                            $clrTexId = ($clr_id ?? 0) . '-' . ($q->id ?? 0);
                                                            if (isset($sums[$clrTexId])) {
                                                                $q->booked_qty = $sums[$clrTexId];
                                                            }

                                                            if (!empty($q->booked_qty) && $q->booked_qty > 0) {
                                                                $q->req_qty = max(0, $q->req_qty - $q->booked_qty);
                                                            }
                                                        }
                                                        $q->booking_req_qty = $q->req_qty;*/
                                                        $q->stock_data = [];
                                                        return $q;
                                                    }),
                                                    'total_price' => 0,
                                                    'total_booking_qty' => 0,
                                                    'total_value' => 0,
                                                ];
                                            }
                                        }
                                    }elseif($libraryType == 2){
                                        $cs->texes[] = [
                                            'brand' => '',
                                            'tex_id' => '',
                                            'length' => '',
                                            'shade_id' => '',
                                            'remarks' => '',
                                            'unit_consumption' => '',
                                            'req_qty' => '',
                                            'booked_qty' => 0,
                                            'booking_req_qty' => '',
                                            'price' => '',
                                            'total_value' => 0,
                                            'stock_data' => [],
                                            'stock_qty' => 0,
                                            'stock_booking_qty' => 0,
                                        ];
                                        $cs->additional_texes[] = [
                                            'brand' => '',
                                            'tex_id' => '',
                                            'length' => '',
                                            'shade_id' => '',
                                            'remarks' => '',
                                            'unit_consumption' => '',
                                            'booked_qty' => 0,
                                            'req_qty' => '',
                                            'booking_req_qty' => '',
                                            'price' => '',
                                            'total_value' => 0,
                                            'stock_data' => [],
                                            'stock_qty' => 0,
                                            'stock_booking_qty' => 0,
                                        ];
                                    }else{

                                        $style_shades = $style_supplier_thread_data[$bd->mr_style_stl_id.'_'.$supplier_id.'_'.$cs->clr_id] ?? [];
                                        $shade_tex = isset($getTexCount[$supplier_id]) ? collect($getTexCount[$supplier_id])->keyBy('id') : [];
                                        $qty = $mr_costing_booking->count() ? 0 : $cs->qty;
                                        // $gStarPctRange =  [
                                        //     ['min' => 1, 'max' => 500, 'pct' => 0.35],
                                        //     ['min' => 501, 'max' => 1000, 'pct' => 0.25],
                                        //     ['min' => 1001, 'max' => 2000, 'pct' => 0.22],
                                        //     ['min' => 2001, 'max' => 3000, 'pct' => 0.20],
                                        //     ['min' => 3001, 'max' => 5000, 'pct' => 0.18],
                                        //     ['min' => 5001, 'max' => null, 'pct' => 0.18],
                                        // ];
                                        // dump($style_shades);
                                        if(count($style_shades) > 0)
                                        {
                                            $shadesData = collect($style_shades)->values();
                                            $shadesData = collect($shadesData)->map(function($s) use ($bd,$qty,$shade_tex){
                                                $q = clone $s;
                                                $q->shade_id = (int) $q->shade_id;
                                                $q->texes = collect($q->texes)->map(function($t) use ($bd,$qty,$shade_tex){
                                                    $tex = (Object)[];
                                                    $tex->brand  = $bd->thread_brand == 'D-CORE' ? 9 : $t->brand_id;
                                                    $tex->tex_id  = (int) $t->tex_id;
                                                    $tex->length  = $shade_tex[$t->tex_id]->length ?? null;
                                                    $tex->remarks  = null;
                                                    $tex->unit_consumption  = $t->net_consumption;
                                                    $tex->stitch_position  = $t->stitch_position;
                                                    $tex->percentage  = null;
                                                    $bk_qty = $tex->length > 0 ? ($qty * ($tex->unit_consumption??0)) / $tex->length : 0;
                                                    $reqQty = $bk_qty <= 0 ? 0 : ($bk_qty > 0 && $bk_qty < 1 ? 1 : round($bk_qty));
                                                    $tex->req_qty  = $bk_qty <= 0 ? 0 : ($bk_qty > 0 && $bk_qty < 1 ? 1 : round($bk_qty));
                                                    $tex->booking_req_qty  = $tex->req_qty;
                                                    $tex->extra_qty  = null;
                                                    $tex->price  = $shade_tex[$t->tex_id]->price ?? null;
                                                    $tex->total_value = number_format($tex->req_qty*$tex->price,2,'.','');
                                                    $tex->stock_data = [];
                                                    $tex->stock_qty = 0;
                                                    $tex->stock_booking_qty = 0;
                                                    return $tex;
                                                });
                                                return $q;
                                            });
                                            $cs->shades = $shadesData;
                                            $bd->error_msg = "";
                                        }else{
                                            $shadesData = (Object)[];
                                            $shadesData->shade_id = null;
                                            $shadesData->texes[] = (Object)[
                                                'brand'  => $bd->thread_brand == 'D-CORE' ? 9 : null,
                                                'tex_id'  => null,
                                                'length'  => null,
                                                'remarks'  => null,
                                                'unit_consumption'  => null,
                                                'stitch_position'  => null,
                                                'percentage'  => null,
                                                'req_qty'  => null,
                                                'extra_qty'  => null,
                                                'booking_req_qty'  => null,
                                                'price'  => null,
                                                'total_value' => null,
                                                'stock_data' => [],
                                                'stock_qty' => 0,
                                                'stock_booking_qty' => 0,
                                            ];
                                            $cs->shades[] = $shadesData;
                                            $bd->error_msg = "{$bd->stl_no} thread IE library missing";
                                        }
                                        $additional_shades = (Object)[];
                                        $additional_shades->shade_id = null;
                                        $additional_shades->texes[] = (Object)[
                                            'brand'  => $bd->thread_brand == 'D-CORE' ? 9 : null,
                                            'tex_id'  => null,
                                            'length'  => null,
                                            'remarks'  => null,
                                            'unit_consumption'  => null,
                                            'stitch_position'  => null,
                                            'percentage'  => null,
                                            'req_qty'  => null,
                                            'extra_qty'  => null,
                                            'booking_req_qty'  => null,
                                            'price'  => null,
                                            'total_value' => null,
                                            'stock_data' => [],
                                            'stock_qty' => 0,
                                            'stock_booking_qty' => 0,
                                        ];
                                        $cs->additional_shades[] = $additional_shades;
                                    }
                                    // dd($cs);
                                    if($libraryType == 1)
                                    {
                                        $cs->texCount = $getTexCount[$supplier_id] ?? '';
                                        $cs->totalTexCount = isset($getTexCount[$supplier_id]) ? count($getTexCount[$supplier_id]) : 0;
                                    }else{
                                        $cs->texCount = 1;
                                        $cs->totalTexCount = 1;
                                    }
                                    $cs->checked = true;
                                }
                                // dd($cs);
                                $colorPo = collect($cns)->pluck('po_id');
                                $poSizeGroup = [];
                                if ($bd->depends_on == 3 || in_array($bd->item_name,['Zipper','Hidden Zipper','Drawcord','Draw Cord'])) {

                                    $getPoSized = $poSizeData->whereIn('po_id', $colorPo);
                                    if($bd->zipper_type == '2'){
                                        $getPoSized = $poSizeData;
                                    }else{
                                        $getPoSized = $poSizeData->whereIn('po_id', $colorPo);
                                    }
                                    $poSizeGroup = $this->poSizeGroupWise($getPoSized, $bookingBreakDown, $zipperBookingBreakDown, $bd, $size_measurements, $b, $booking_supplier_id, $byrItems, $cs);

                                } elseif ($bd->depends_on == 5) {
                                    $getPoSized = $poSizeData->whereIn('po_id', $colorPo);
                                    $poSizeGroup = $this->poSizeIndviWise($getPoSized, $bookingBreakDown, $bd, $size_measurements, $b, $booking_supplier_id, $byrItems);
                                }
                                $cs->tape_id = $booking_buyer_id == 68 ? $getColor[$cs->clr_id]->tape_clr_id : '';

                                // additional info
                                $cs->booking_consumption = $bd->unit_consumption;
                                $cs->booking_unit_price = $bd->precost_unit_price;
                                $cs->variation_unit_price = $bd->precost_unit_price - $cs->booking_unit_price;
                                $cs->booking_value = $cs->req_value;
                                $cs->total_booking_price = number_format((float)$cs->booking_consumption * $cs->booking_unit_price, 4, '.', '');
                                if ($bd->depends_on == 3 || $bd->depends_on == 5) {
                                    $cs->poSize = $poSizeGroup;
                                    $cs->po_gmt_qty = collect($cs->poSize)->sum('qty')??0;
                                    $cs->po_avg_consumption = number_format(collect($cs->poSize)->avg('booking_consumption')??0, 4, '.', '');
                                    $cs->po_avg_price = number_format(collect($cs->poSize)->avg('booking_unit_price')??0, 4, '.', '');
                                    $cs->po_booking_qty = collect($cs->poSize)->sum('booking_qty')??0;
                                    $cs->po_booking_value = number_format(collect($cs->poSize)->sum('booking_value')??0, 2, '.', '');
                                }
                                // set already booking qty
                                
                                $cs->booked_qty = 0;
                                if (isset($bookingBreakDown[$bd->id])) {
                                    $groupKeBook = $bookingBreakDown[$bd->id];
                                    $sums = [];
                                    if ($bd->depends_on == '1') {
                                        foreach ($groupKeBook as $item) {
                                            $key = $item->clr_id;
                                            $sums[$key] = ($sums[$key] ?? 0) + ($item->booked_qty ?? 0);
                                        }

                                        if (isset($sums[$cs->clr_id])) {
                                            $cs->booked_qty = $sums[$cs->clr_id];
                                        }

                                    } elseif ($bd->depends_on == '4') {
                                        foreach ($groupKeBook as $item) {
                                            $key = $item->country_id;
                                            $sums[$key] = ($sums[$key] ?? 0) + ($item->booked_qty ?? 0);
                                        }

                                        if (isset($sums[$cs->po_delivery_country_id])) {
                                            $cs->booked_qty = $sums[$cs->po_delivery_country_id];
                                        }
                                    }

                                    if (!empty($cs->booked_qty) && $cs->booked_qty > 0) {
                                        $cs->booking_max_qty = max(0, $cs->req_qty - $cs->booked_qty);
                                        $cs->booking_qty = max(0, $cs->booking_qty - $cs->booked_qty);
                                        $cs->req_value = number_format((float) $cs->booking_qty * $bd->precost_unit_price, 2, '.', '');
                                        $cs->booking_value = $cs->req_value;
                                    }
                                }
                                return $cs;
                                // dd($cs);
                                /*if(isset($bookingBreakDown[$bd->id])) {
                                    // category wise group
                                    $groupKeBook = collect($bookingBreakDown[$bd->id])??null;
                                    if($groupKeBook != null) {
                                        // if($bd->depends_on == '1') {
                                        //     $grouped = $groupKeBook->keyBy('clr_id');
                                        //     if(isset($grouped[$cs->clr_id])) {
                                        //         $cs->booked_qty = $grouped[$cs->clr_id]->booked_qty??0;
                                        //     }
                                        // }else if($bd->depends_on == '4') {
                                        //     $grouped = $groupKeBook->keyBy('country_id');
                                        //     if(isset($grouped[$cs->po_delivery_country_id])) {
                                        //         $cs->booked_qty = $grouped[$cs->po_delivery_country_id]->booked_qty??0;
                                        //     }
                                        // }
                                        if ($bd->depends_on == '1') {
                                            $grouped = $groupKeBook
                                                ->groupBy('clr_id')
                                                ->map(function ($items) {
                                                    return $items->sum('booked_qty');
                                                });

                                            if (isset($grouped[$cs->clr_id])) {
                                                $cs->booked_qty = $grouped[$cs->clr_id];
                                            }
                                        } elseif ($bd->depends_on == '4') {
                                            $grouped = $groupKeBook
                                                ->groupBy('country_id')
                                                ->map(function ($items) {
                                                    return $items->sum('booked_qty');
                                                });

                                            if (isset($grouped[$cs->po_delivery_country_id])) {
                                                $cs->booked_qty = $grouped[$cs->po_delivery_country_id];
                                            }
                                        }
                                        if($cs->booked_qty > 0) {
                                            $cs->booking_max_qty = max(0, $cs->req_qty - $cs->booked_qty);
                                            $cs->booking_qty =  max(0, $cs->booking_qty - $cs->booked_qty);
                                            $cs->req_value = number_format((float)$cs->booking_qty * $bd->precost_unit_price, 2, '.', '');
                                            $cs->booking_value = $cs->req_value;
                                            // $cs->qty =  max(0, $cs->qty - $cs->booked_qty);
                                        }
                                    }
                                }*/
                                
                            })->sortBy('size_name')->values();
                            
                            if(in_array($bd->depends_on, [2,6]) && count($bd_data->poSize) > 0){
                                $bd_data->total_garments = collect($bd_data->poSize)->sum('qty');
                                $totalBookingConsumption = collect($bd_data->poSize)->sum('booking_consumption') ?? 0;
                                $bd_data->total_book_consum = $totalBookingConsumption > 0 ? number_format((float)($totalBookingConsumption / collect($bd_data->poSize)->count()), 4, '.', '') : 0.0000;
                                $totalBookingUnitP = collect($bd_data->poSize)->sum('booking_unit_price') ?? 0;
                                $bd_data->total_book_unit_price = $totalBookingUnitP > 0 ? number_format((float)($totalBookingUnitP / collect($bd_data->poSize)->count()), 4, '.', '') : 0.0000;
                                $totalBookingTotalP = collect($bd_data->poSize)->sum('total_booking_price') ?? 0;
                                $bd_data->total_book_price = $totalBookingTotalP > 0 ? number_format((float)($totalBookingTotalP / collect($bd_data->poSize)->count()), 4, '.', '') : 0.0000;
                                $totalVariPrice = collect($bd_data->poSize)->sum('variation_unit_price') ?? 0;
                                $bd_data->total_price_varia = $totalVariPrice > 0 ? number_format((float)($totalVariPrice / collect($bd_data->poSize)->count()), 4, '.', '') : 0.0000;
                                $bd_data->total_req_qty = collect($bd_data->poSize)->sum('req_qty');
                                $bd_data->total_book_req_qty = collect($bd_data->poSize)->sum('booking_qty');
                                $bd_data->total_req_value = number_format((float)collect($bd_data->poSize)->sum('req_value'), 2, '.', '');
                                $bd_data->total_book_value = number_format((float)collect($bd_data->poSize)->sum('booking_value'), 2, '.', '');
                            }else{
                                $bd_data->total_garments = collect($bd_data->orderPo)->sum('qty');
                                $totalBookingConsumption = collect($bd_data->orderPo)->sum('booking_consumption') ?? 0;
                                $bd_data->total_book_consum = $totalBookingConsumption > 0 ? number_format((float)($totalBookingConsumption / collect($bd_data->orderPo)->count()), 4, '.', '') : 0.0000;
                                $totalBookingUnitP = collect($bd_data->orderPo)->sum('booking_unit_price') ?? 0;
                                $bd_data->total_book_unit_price = $totalBookingUnitP > 0 ? number_format((float)($totalBookingUnitP / collect($bd_data->orderPo)->count()), 4, '.', '') : 0.0000;
                                $totalBookingTotalP = collect($bd_data->orderPo)->sum('total_booking_price') ?? 0;
                                $bd_data->total_book_price = $totalBookingTotalP > 0 ? number_format((float)($totalBookingTotalP / collect($bd_data->orderPo)->count()), 4, '.', '') : 0.0000;
                                $totalVariPrice = collect($bd_data->orderPo)->sum('variation_unit_price') ?? 0;
                                $bd_data->total_price_varia = $totalVariPrice > 0 ? number_format((float)($totalVariPrice / collect($bd_data->orderPo)->count()), 4, '.', '') : 0.0000;
                                $bd_data->total_req_qty = collect($bd_data->orderPo)->sum('req_qty');
                                $bd_data->total_book_req_qty = collect($bd_data->orderPo)->sum('booking_qty');
                                $bd_data->total_req_value = number_format((float)collect($bd_data->orderPo)->sum('req_value'), 2, '.', '');

                                $bd_data->total_book_value = number_format((float)collect($bd_data->orderPo)->sum('booking_value'), 2, '.', '');
                            }
                            // dd($bd_data);
                            if ($bd->uom == 'Gross' && in_array($bd->depends_on, [0])) {
                                $bd_data->total_req_qty = number_format((float)$bd_data->total_req_qty / 144, 2, '.', '');
                                $bd_data->total_book_req_qty = number_format((float)$bd_data->total_book_req_qty / 144, 2, '.', '');
                                $bd_data->total_book_value = number_format((float)$bd_data->total_book_req_qty * $bd->precost_unit_price, 2, '.', '');
                                $bd_data->total_req_value = number_format((float)$bd_data->total_req_qty * $bd->precost_unit_price, 2, '.', '');
                            } else if ($bd->uom == 'Gross') {
                                $bd_data->total_book_req_qty = number_format((float)$bd_data->total_book_req_qty, 2, '.', '');
                                $bd_data->total_req_qty = number_format((float)$bd_data->total_req_qty, 2, '.', '');
                                $bd_data->total_book_max_req_qty = number_format((float)$bd_data->total_book_req_qty, 2, '.', '');
                            }

                            $bd_data->total_book_max_req_qty = $bd_data->total_book_req_qty;

                        } else {
                            $bd_data->total_req_qty = $bd->req_qty??$bd->booking_qty;
                            $bd_data->total_req_value = number_format((float)$bd->booking_qty * $bd->total_price, 4, '.', '');
                        }

                        $bd_data->rowspan = $rowspan;

                        return $bd_data;
                    })->values();

                    return $b;
                })->values()->all();
            $res['type'] = 'success';
            $res['value'] = $data;
            $res['shades'] = $color_shades;
            $res['texes'] = $color_shades_texes;
            $res['articles'] = $supplier_articles;
            $res['clr_addt_name_missing'] = $clr_addt_name_missing;
            $res['clr_addt_name_missing_order'] = $clr_addt_name_missing_order;

            return $res;
        } catch (\Exception $e) {
            $res['type'] = 'error';
            $res['message'] = $e->getMessage();
            return $res;
        }
    }

    /*public function getItemBooked($value)
    {
        $this->bookingPiRepository->($value->id);
    }*/

    public function poSizeGroupWise($poSizeData, $bookingBreakDown, $zipperBookingBreakDown, $bd, $size_measurements, $b, $booking_supplier_id, $byrItems, $cs = null)
    {
        if ($bd->item_name == 'Zipper' || $bd->item_name == 'Hidden Zipper' || $bd->item_name == 'Drawcord') {
            $size_list = collect($poSizeData)->groupBy('size_name', true)->map(function ($q, $k) use ($bd, $size_measurements, $b, $booking_supplier_id, $byrItems,$cs, $zipperBookingBreakDown) {
                $ps = (object)[];
                $pzs = array_values($q->toArray());
                $ps->size_name = $k;

                if (!$size_measurements->isEmpty()) {
                    $style = DB::table('mr_style')->where('stl_id', $bd->mr_style_stl_id)->first();

                    $style_reference = $style ? $style->stl_product_name : null;
                    $style_no = $style ? $style->stl_no : null;

                    if($bd->zipper_type == 0)
                    {
                        $size = preg_split("/(\/| \?|=|X|x|-)/", $k)[0];
                        $check_size = preg_split("/(\/| \?|=|X|x|-)/", $k);
                        $check_size_integer = end($check_size);

                        if (!is_numeric($check_size_integer)) {
                            $size = $k;
                        }
                    }else{
                        $size = $k;
                    }

                    if ($style_reference) {
                        $measurement = $k || $k == '0' ? collect($size_measurements)->where('style_reference', $style_reference)->where('size', $size)->first() : '';
                        // dd($measurement);
                        // dd($style_reference,collect($size_measurements)->where('style_reference', $style_reference),$size,$k);
                        // if($size == '3XL')
                        // {
                        // dd($style_reference,$size,$measurement,collect($size_measurements)->where('style_reference',$style_reference),$size_measurements);
                        // // dd(collect($size_measurements)->where('style_reference',$style_reference)->where('size',$size)->first());
                        // }
                        if (!$measurement) {
                            $measurement = $k || $k == '0' ? collect($size_measurements)->where('style_reference', $style_no)->where('size', $size)->first() : '';
                        }
                        if (!$measurement) {
                            $measurement = $k || $k == '0' ? collect($size_measurements)->where('style_id', $bd->mr_style_stl_id)->where('size', $size)->first() : '';
                        }
                        if (!$measurement) {
                            $measurement = $k || $k == '0' ? collect($size_measurements)->where('supplier_id', $booking_supplier_id)->where('size', $size)->first() : '';
                        }

                        if ($bd->item_name == 'Hidden Zipper') {
                            $ps->size_length = $measurement ? $measurement->additional_measurement : $size;
                            $ps->length = $measurement ? $measurement->additional_measurement : '';
                        } elseif ($bd->item_name == 'Drawcord') {
                            $ps->size_length = $measurement ? $measurement->drawcord_measurement : $size;
                            $ps->length = $measurement ? $measurement->drawcord_measurement : '';
                        } else {
                            $ps->size_length = $measurement ? $measurement->measurement : $size;
                            $ps->length = $measurement ? $measurement->measurement : '';
                        }
                    } else {

                        $measurement = $k || $k == '0' ? collect($size_measurements)->where('style_id', $bd->mr_style_stl_id)->where('size', $size)->first() : '';

                        if (!$measurement) {
                            $measurement = $k || $k == '0' ? collect($size_measurements)->where('supplier_id', $booking_supplier_id)->where('size', $size)->first() : '';
                        }

                        if ($bd->item_name == 'Hidden Zipper') {
                            $ps->size_length = $measurement ? $measurement->additional_measurement : $size;
                            $ps->length = $measurement ? $measurement->additional_measurement : '';
                        } elseif ($bd->item_name == 'Drawcord') {
                            $ps->size_length = $measurement ? $measurement->drawcord_measurement : $size;
                            $ps->length = $measurement ? $measurement->drawcord_measurement : '';
                        } else {
                            $ps->size_length = $measurement ? $measurement->measurement : $size;
                            $ps->length = $measurement ? $measurement->measurement : '';
                        }
                    }

                } else {

                    $ps->size_length = '';
                }
                $ps->po_id = $pzs[0]->po_id;
                $ps->mr_product_size_id = $pzs[0]->mr_product_size_id;
                $ps->qty = collect($q)->sum('qty');
                $ps->unit_consumption = number_format((float)$b->consumption, 4, '.', '');
                $ps->extra_qty = $b->extra_qty;
                $ps->booking_price = $b->precost_unit_price;
                $ps->booking_unit_price = $b->precost_unit_price;
                $ps->variation_unit_price = $b->precost_unit_price - $ps->booking_unit_price;

                if($bd->zipper_type == 1)
                {
                    $ps->mr_product_size_name = $ps->size_name;
                    $ps->mr_product_size_qty = collect($q)->sum('qty');
                    $ps->unit_consumption = $ps->qty > 100 ? ($ps->unit_consumption + $ps->extra_qty) : $ps->unit_consumption;
                    $ps->booked_qty = 0;
                    if ($ps->qty > 100) {
                        $ps->req_qty = (int)ceil($ps->qty * $ps->unit_consumption);
                    } elseif ($ps->qty >= 1 && $ps->qty <= 30) {
                        $ps->req_qty = (int)ceil($ps->qty + 3);
                    } elseif ($ps->qty > 30 && $ps->qty <= 100) {
                        $ps->req_qty = (int)ceil($ps->qty + 5);
                    }else{
                        $ps->req_qty = (int)ceil($ps->qty);
                    }
                    /*$mr_costing_booking = MrBooking::where(['order_id' => $bd->order_id])->where('booking_status', 3);
                    if ($mr_costing_booking->count() && $cs) {
                        $mr_costing_booking = $mr_costing_booking->whereHas('booking_size_details', function ($bsd) use ($cs, $k) {
                            return $bsd->where(['clr_id' => $cs->clr_id, 'size_name' => $k]);
                        })->with('booking_size_details')->get();
                        if ($mr_costing_booking) {
                            $totalBooking = $mr_costing_booking->map(function ($q) use ($cs, $k) {
                                return collect($q->booking_size_details)->where('clr_id', $cs->clr_id)->where('size_name', $k)->sum('booking_qty');
                            })->first();

                            $ps->booked_qty = ((int)$totalBooking ?? 0);
                            $ps->req_qty = $ps->req_qty - ((int)$totalBooking ?? 0);
                        }
                    }*/

                    $ps->booking_qty = $ps->req_qty;
                    $ps->booking_max_qty = $ps->req_qty;
                    if (isset($zipperBookingBreakDown[$bd->id])) {
                        $groupKeBook = $zipperBookingBreakDown[$bd->id];
                        // dd($groupKeBook);
                        $sums = [];
                        if ($bd->library_type == '1') {
                            // Group and sum by po_clr_size
                            foreach ($groupKeBook as $item) {
                                $key = $item->po_clr_size;
                                $sums[$key] = ($sums[$key] ?? 0) + ($item->booked_qty ?? 0);
                            }
                            $poClrSizeId = ($sg->po_id ?? 0) . '-' . ($cs->clr_id ?? 0) . '-' . ($sg->size_name ?? 0);
                            if (isset($sums[$poClrSizeId])) {
                                $sg->booked_qty = $sums[$poClrSizeId];
                            }

                        } elseif ($bd->library_type == '2') {
                            // Group and sum by clr_size_id (composite key)
                            foreach ($groupKeBook as $item) {
                                $key = $item->clr_size;
                                $sums[$key] = ($sums[$key] ?? 0) + ($item->booked_qty ?? 0);
                            }

                            $clrSizeId = ($cs->clr_id ?? 0) . '-' . ($sg->size_name ?? 0);

                            if (isset($sums[$clrSizeId])) {
                                $sg->booked_qty = $sums[$clrSizeId];
                            }
                        }
                        // Final quantity calculation
                        if (!empty($sg->booked_qty) && $sg->booked_qty > 0) {
                            $sg->booking_max_qty = max(0, $sg->req_qty - $sg->booked_qty);
                            $sg->booking_qty = max(0, $sg->booking_qty - $sg->booked_qty);
                        }
                    }
                    $ps->price_variation = 0;
                    $ps->total_value = number_format((float)$ps->booking_qty * $ps->booking_price, 2, '.', '');
                    $ps->total_require_value = $ps->total_value;
                    $ps->booking_qty_status = false;
                    $ps->unit_consumption_status = false;
                    $ps->booking_price_status = false;
                    $ps->booking_consumption = $ps->unit_consumption;
                    $ps->req_value = $ps->total_value;
                    $ps->booking_value = $ps->total_value;
                    $ps->total_booking_price = number_format((float)$ps->booking_consumption * $ps->booking_unit_price, 4, '.', '');
                    $ps->teeth_color = '';
                    $ps->teeth_color_reference = '';
                    $ps->puller_color = '';
                    $ps->puller_color_reference = '';
                }
                return $ps;
            })->sortBy('size_name');

            if($bd->zipper_type == 1)
            {
                return collect($size_list)->values();
            }else{
                // dd(collect($size_list)->groupBy('size_length'));
                $size_group = collect($size_list)->groupBy('size_length')->map(function ($s) use ($cs, $bd, $zipperBookingBreakDown) {
                    $sg = (object)[];
                    $size_name = preg_split("/(\/| \?|=|X|x|-)/", $s[0]->size_name)[0];
                    $check_size = preg_split("/(\/| \?|=|X|x|-)/", $s[0]->size_name);
                    $check_size_integer = end($check_size);
                    if (!is_numeric($check_size_integer)) {
                        $size_name = $s[0]->size_name;
                    }
                    $sg->size_name = $size_name;
                    $sg->size_length = $s[0]->length;
                    $sg->po_id = $s[0]->po_id;
                    $sg->mr_product_size_name = rtrim(implode(',', collect($s)->pluck('size_name')->all()), ',');
                    $sg->mr_product_size_id = rtrim(implode(',', collect($s)->pluck('mr_product_size_id')->all()), ',');
                    $sg->mr_product_size_qty = rtrim(implode(',', collect($s)->pluck('qty')->all()), ',');
                    $sg->qty = collect($s)->sum('qty');
                    $sg->unit_consumption = $sg->qty > 100 ? ($s[0]->unit_consumption + $s[0]->extra_qty) : $s[0]->unit_consumption;
                    $sg->extra_qty = $s[0]->extra_qty;
                    $sg->booking_price = $s[0]->booking_price;
                    $sg->booking_unit_price = $s[0]->booking_unit_price;
                    $sg->variation_unit_price = $sg->booking_price - $sg->booking_unit_price;
                    $sg->booked_qty = 0;
                    if ($sg->qty > 100) {
                        $sg->req_qty = (int)ceil($sg->qty * $sg->unit_consumption);
                    } elseif ($sg->qty >= 1 && $sg->qty <= 30) {
                        $sg->req_qty = (int)ceil($sg->qty + 3);
                    } elseif ($sg->qty > 30 && $sg->qty <= 100) {
                        $sg->req_qty = (int)ceil($sg->qty + 5);
                    }
                    $sg->req_qty = $sg->req_qty??0;
                    $sg->booking_qty = $sg->req_qty;
                    $sg->booking_max_qty = $sg->req_qty;
                    /*$mr_costing_booking = MrBooking::where(['order_id' => $bd->order_id])->where('booking_status', 3);
                    if ($mr_costing_booking->count() && $cs) {
                        $mr_costing_booking = $mr_costing_booking->whereHas('booking_size_details', function ($bsd) use ($cs, $size_name) {
                            return $bsd->where(['clr_id' => $cs->clr_id, 'size_name' => $size_name]);
                        })->with('booking_size_details')->get();
                        if ($mr_costing_booking) {
                            $totalBooking = $mr_costing_booking->map(function ($q) use ($cs, $size_name) {
                                return collect($q->booking_size_details)->where('clr_id', $cs->clr_id)->where('size_name', $size_name)->sum('booking_qty');
                            })->first();

                            $sg->booked_qty = ((int)$totalBooking ?? 0);
                            $sg->req_qty = $sg->req_qty - ((int)$totalBooking ?? 0);
                        }
                    }*/

                    if (isset($zipperBookingBreakDown[$bd->id])) {
                        $groupKeBook = $zipperBookingBreakDown[$bd->id];
                        // dd($groupKeBook);
                        $sums = [];
                        if ($bd->library_type == '1') {
                            // Group and sum by po_clr_size
                            foreach ($groupKeBook as $item) {
                                $key = $item->po_clr_size;
                                $sums[$key] = ($sums[$key] ?? 0) + ($item->booked_qty ?? 0);
                            }
                            $poClrSizeId = ($sg->po_id ?? 0) . '-' . ($cs->clr_id ?? 0) . '-' . ($sg->size_name ?? 0);
                            if (isset($sums[$poClrSizeId])) {
                                $sg->booked_qty = $sums[$poClrSizeId];
                            }

                        } elseif ($bd->library_type == '2') {
                            // Group and sum by clr_size_id (composite key)
                            foreach ($groupKeBook as $item) {
                                $key = $item->clr_size;
                                $sums[$key] = ($sums[$key] ?? 0) + ($item->booked_qty ?? 0);
                            }

                            $clrSizeId = ($cs->clr_id ?? 0) . '-' . ($sg->size_name ?? 0);

                            if (isset($sums[$clrSizeId])) {
                                $sg->booked_qty = $sums[$clrSizeId];
                            }
                        }
                        // Final quantity calculation
                        if (!empty($sg->booked_qty) && $sg->booked_qty > 0) {
                            $sg->booking_max_qty = max(0, $sg->req_qty - $sg->booked_qty);
                            $sg->booking_qty = max(0, $sg->booking_qty - $sg->booked_qty);
                        }
                    }
                    $sg->price_variation = 0;
                    $sg->total_value = number_format((float)$sg->booking_qty * $sg->booking_price, 2, '.', '');
                    $sg->total_require_value = $sg->total_value;
                    $sg->booking_qty_status = false;
                    $sg->unit_consumption_status = false;
                    $sg->booking_price_status = false;
                    $sg->booking_consumption = $sg->unit_consumption;
                    $sg->req_value = $sg->total_value;
                    $sg->booking_value = $sg->total_value;
                    $sg->total_booking_price = number_format((float)$sg->booking_consumption * $sg->booking_unit_price, 4, '.', '');
                    $sg->teeth_color = '';
                    $sg->teeth_color_reference = '';
                    $sg->puller_color = '';
                    $sg->puller_color_reference = '';
                    return $sg;
                })->filter()->sortBy('size_length')->values();
                return $size_group;
            }

        } else {
            return collect($poSizeData)->groupBy('size_name', true)
                ->map(function ($q, $k) use ($bd, $size_measurements, $b, $booking_supplier_id, $byrItems, $bookingBreakDown, $cs) {
                    $ps = (object)[];
                    $pzs = array_values($q->toArray());
                    $ps->size_name = $k;

                    if (!$size_measurements->isEmpty()) {
                        $style_reference = DB::table('mr_style')->where('stl_id', $bd->mr_style_stl_id)->value('stl_product_name');

                        if ($style_reference) {
                            $measurement = $k == '0' ? collect($size_measurements)->where('style_reference', $style_reference)->where('size', preg_split("/(\/| \?|=|X|x|-)/", $k)[0])->first() : ($k ? collect($size_measurements)->where('style_reference', $style_reference)->where('size', preg_split("/(\/| \?|=|X|x|-)/", $k)[0])->first() : '');
                            if (!$measurement) {
                                $measurement = $k == '0' ? collect($size_measurements)->where('style_id', $bd->mr_style_stl_id)->where('size', preg_split("/(\/| \?|=|X|x|-)/", $k)[0])->first() : ($k ? collect($size_measurements)->where('style_id', $bd->mr_style_stl_id)->where('size', preg_split("/(\/| \?|=|X|x|-)/", $k)[0])->first() : '');
                            }
                            if (!$measurement) {
                                $measurement = $k == '0' ? collect($size_measurements)->where('supplier_id', $booking_supplier_id)->where('size', preg_split("/(\/| \?|=|X|x|-)/", $k)[0])->first() : ($k ? collect($size_measurements)->where('supplier_id', $booking_supplier_id)->where('size', preg_split("/(\/| \?|=|X|x|-)/", $k)[0])->first() : '');
                            }
                            if ($bd->item_name == 'Hidden Zipper') {
                                $ps->size_length = $measurement ? $measurement->additional_measurement : '';
                            } elseif ($bd->item_name == 'Drawcord') {
                                $ps->size_length = $measurement ? $measurement->drawcord_measurement : '';
                            } else {
                                $ps->size_length = $measurement ? $measurement->measurement : '';
                            }
                        } else {
                            $measurement = $k == '0' ? collect($size_measurements)->where('style_id', $bd->mr_style_stl_id)->where('size', preg_split("/(\/| \?|=|X|x|-)/", $k)[0])->first() : ($k ? collect($size_measurements)->where('style_id', $bd->mr_style_stl_id)->where('size', preg_split("/(\/| \?|=|X|x|-)/", $k)[0])->first() : '');
                            if (!$measurement) {
                                $measurement = $k == '0' ? collect($size_measurements)->where('supplier_id', $booking_supplier_id)->where('size', preg_split("/(\/| \?|=|X|x|-)/", $k)[0])->first() : ($k ? collect($size_measurements)->where('supplier_id', $booking_supplier_id)->where('size', preg_split("/(\/| \?|=|X|x|-)/", $k)[0])->first() : '');
                            }
                            if ($bd->item_name == 'Hidden Zipper') {
                                $ps->size_length = $measurement ? $measurement->additional_measurement : '';
                            } elseif ($bd->item_name == 'Drawcord') {
                                $ps->size_length = $measurement ? $measurement->drawcord_measurement : '';
                            } else {
                                $ps->size_length = $measurement ? $measurement->measurement : '';
                            }
                        }

                    } else {
                        $ps->size_length = '';
                    }

                    $ps->tex_count = '';
                    $ps->thread_brand = '';
                    $ps->po_id = $pzs[0]->po_id;
                    $ps->mr_product_size_id = $pzs[0]->mr_product_size_id;
                    $ps->qty = collect($q)->sum('qty');
                    if ($bd->item_name == 'Zipper' || $bd->item_name == 'Hidden Zipper' || $bd->item_name == 'Drawcord') {
                        $ps->unit_consumption = $ps->qty > 100 ? number_format((float)$b->consumption + $b->extra_qty, 4, '.', '') : number_format((float)$b->consumption, 4, '.', ''); //if garments qty is greater than 100 than unit consumption is with extra 5% other wise actual consumption
                    } else {
                        // if(isset($byrItems[$bd->mr_cat_item_id])){
                        //     $ps->unit_consumption = number_format((float)$b->consumption, 4, '.', '');
                        // }else{
                        //     $ps->unit_consumption = number_format((float)$b->consumption+$b->extra_qty, 4, '.', '');
                        // }
                        $ps->unit_consumption = number_format((float)$b->consumption + $b->extra_qty, 4, '.', '');
                    }
                    if ($bd->item_name == 'Zipper' || $bd->item_name == 'Hidden Zipper' || $bd->item_name == 'Drawcord') {
                        $ps->req_qty = (int)round($ps->qty * $ps->unit_consumption);
                    } else {
                        // if(isset($byrItems[$bd->mr_cat_item_id])){
                        //     $ps->req_qty = round($ps->qty * $ps->unit_consumption);
                        // }else{
                        //     $ps->req_qty = round($ps->qty * $bd->unit_consumption);
                        // }
                        $ps->req_qty = round($ps->qty * $bd->unit_consumption);
                    }
                    if ($b->uom == 'Gross') {
                        // $b->precost_unit_price = number_format((float)($bd->precost_unit_price * 144), 4, '.', '');
                        // $ps->req_qty = number_format((float)$ps->req_qty / 144, 2, '.', '');
                        $ps->req_qty = number_format((float)($ps->unit_consumption * $ps->qty) / 144, 2, '.', '');
                        // $b->booking_qty = number_format((float)$b->precost_req_qty, 2, '.', '');
                    } else {
                        // $b->booking_qty = round($b->precost_req_qty);
                    }

                    if (isset($byrItems[$bd->mr_cat_item_id])) {

                        $qtySeq = json_decode($byrItems[$bd->mr_cat_item_id]->qty_seg);

                        foreach ($qtySeq as $key => $value) {
                            $toQty = $value->to_qty != null ? $value->to_qty : 100000;
                            if (in_array((float)$ps->req_qty, range((float)$value->form_qty, (float)$toQty))) {
                                $ps->unit_consumption = number_format((float)$b->consumption, 4, '.', '');
                                $ps->req_qty = round($ps->qty * $ps->unit_consumption);
                                $ps->req_qty = (float)$ps->req_qty + (float)$value->extra_qty;
                                break;
                            }
                        }
                    }

                    $ps->booking_qty = $ps->req_qty;
                    $ps->booking_max_qty = $ps->req_qty;
                    $ps->booked_qty = 0;
                    /*if(isset($bookingBreakDown[$bd->id])) {
                        // category wise group
                        $groupKeBook = collect($bookingBreakDown[$bd->id])??null;
                        // dd($groupKeBook);
                        if($groupKeBook != null) {
                            if($bd->depends_on == '2') {
                                $grouped = $groupKeBook->keyBy('size_id');
                                if(isset($grouped[$ps->mr_product_size_id])) {
                                    $ps->booked_qty = $grouped[$ps->mr_product_size_id]->booked_qty??0;
                                }
                            } else if($bd->depends_on == '3') {
                                $grouped = $groupKeBook->keyBy('clr_size_id');
                                $clrSizeId = ($cs->clr_id ?? 0) . '-' . ($ps->mr_product_size_id ?? 0);
                                if(isset($grouped[$clrSizeId])) {
                                    $ps->booked_qty = $grouped[$clrSizeId]->booked_qty??0;
                                }
                            }
                            if($ps->booked_qty > 0) {
                                $ps->booking_max_qty = max(0, $ps->req_qty - $ps->booked_qty);
                                $ps->booking_qty =  max(0, $ps->booking_qty - $ps->booked_qty);
                            }
                        }
                    }*/
                    if (isset($bookingBreakDown[$bd->id])) {
                        $groupKeBook = $bookingBreakDown[$bd->id];
                        $sums = [];
                        if ($bd->depends_on == '2') {
                            // Group and sum by size_id
                            foreach ($groupKeBook as $item) {
                                $key = $item->size_id;
                                $sums[$key] = ($sums[$key] ?? 0) + ($item->booked_qty ?? 0);
                            }

                            if (isset($sums[$ps->mr_product_size_id])) {
                                $ps->booked_qty = $sums[$ps->mr_product_size_id];
                            }

                        } elseif ($bd->depends_on == '3') {
                            // Group and sum by clr_size_id (composite key)
                            foreach ($groupKeBook as $item) {
                                $key = ($item->clr_id ?? 0) . '-' . ($item->size_id ?? 0);
                                $sums[$key] = ($sums[$key] ?? 0) + ($item->booked_qty ?? 0);
                            }

                            $clrSizeId = ($cs->clr_id ?? 0) . '-' . ($ps->mr_product_size_id ?? 0);

                            if (isset($sums[$clrSizeId])) {
                                $ps->booked_qty = $sums[$clrSizeId];
                            }
                        }

                        // Final quantity calculation
                        if (!empty($ps->booked_qty) && $ps->booked_qty > 0) {
                            $ps->booking_max_qty = max(0, $ps->req_qty - $ps->booked_qty);
                            $ps->booking_qty = max(0, $ps->booking_qty - $ps->booked_qty);
                        }
                    }

                    $ps->booking_price = $b->precost_unit_price;
                    $ps->price_variation = 0;
                    $ps->total_value = number_format((float)$ps->booking_qty * $ps->booking_price, 2, '.', '');
                    $ps->total_require_value = $ps->total_value;
                    $ps->booking_qty_status = false;
                    $ps->unit_consumption_status = false;
                    $ps->booking_price_status = false;
                    $ps->booking_consumption = $ps->unit_consumption;
                    $ps->booking_unit_price = $b->precost_unit_price;
                    $ps->variation_unit_price = $b->precost_unit_price - $ps->booking_unit_price;
                    $ps->req_value = $ps->total_value;
                    $ps->booking_value = $ps->total_value;
                    $ps->total_booking_price = number_format((float)$ps->booking_consumption * $ps->booking_unit_price, 4, '.', '');
                    $ps->teeth_color = '';
                    $ps->teeth_color_reference = '';
                    $ps->puller_color = '';
                    $ps->puller_color_reference = '';
                    return $ps;
                })->sortBy('size_name')->values();
        }
    }

    public function poSizeGroupWastageWise($poSizeData, $bd, $size_measurements, $b, $booking_supplier_id, $byrItems, $cs = null)
    {
        if ($bd->item_name == 'Zipper' || $bd->item_name == 'Hidden Zipper' || $bd->item_name == 'Drawcord') {
            $size_list = collect($poSizeData)->groupBy('size_name', true)->map(function ($q, $k) use ($bd, $size_measurements, $b, $booking_supplier_id, $byrItems) {
                $ps = (object)[];
                $pzs = array_values($q->toArray());
                $ps->size_name = $k;

                if (!$size_measurements->isEmpty()) {
                    $style_reference = DB::table('mr_style')->where('stl_id', $bd->mr_style_stl_id)->value('stl_product_name');
                    $size = preg_split("/(\/| \?|=|X|x|-)/", $k)[0];
                    $check_size = preg_split("/(\/| \?|=|X|x|-)/", $k);
                    $check_size_integer = end($check_size);

                    if (!is_numeric($check_size_integer)) {
                        $size = $k;
                    }

                    // dd($size,$check_size,$check_size_integer);
                    // dd($style_reference,$size,$size_measurements);
                    if ($style_reference) {
                        $measurement = $k || $k == '0' ? collect($size_measurements)->where('style_reference', $style_reference)->where('size', $size)->first() : '';
                        // if($size == '3XL')
                        // {
                        // dd($style_reference,$size,$measurement,collect($size_measurements)->where('style_reference',$style_reference),$size_measurements);
                        // // dd(collect($size_measurements)->where('style_reference',$style_reference)->where('size',$size)->first());
                        // }
                        if (!$measurement) {
                            $measurement = $k || $k == '0' ? collect($size_measurements)->where('style_id', $bd->mr_style_stl_id)->where('size', $size)->first() : '';
                        }
                        if (!$measurement) {
                            $measurement = $k || $k == '0' ? collect($size_measurements)->where('supplier_id', $booking_supplier_id)->where('size', $size)->first() : '';
                        }

                        if ($bd->item_name == 'Hidden Zipper') {
                            $ps->size_length = $measurement ? $measurement->additional_measurement : '';
                        } elseif ($bd->item_name == 'Drawcord') {
                            $ps->size_length = $measurement ? $measurement->drawcord_measurement : '';
                        } else {
                            $ps->size_length = $measurement ? $measurement->measurement : '';
                        }
                    } else {
                        $measurement = $k || $k == '0' ? collect($size_measurements)->where('style_id', $bd->mr_style_stl_id)->where('size', $size)->first() : '';

                        if (!$measurement) {
                            $measurement = $k || $k == '0' ? collect($size_measurements)->where('supplier_id', $booking_supplier_id)->where('size', $size)->first() : '';
                        }
                        if ($bd->item_name == 'Hidden Zipper') {
                            $ps->size_length = $measurement ? $measurement->additional_measurement : '';
                        } elseif ($bd->item_name == 'Drawcord') {
                            $ps->size_length = $measurement ? $measurement->drawcord_measurement : '';
                        } else {
                            $ps->size_length = $measurement ? $measurement->measurement : '';
                        }
                    }
                } else {
                    $ps->size_length = '';
                }
                $ps->po_id = $pzs[0]->po_id;
                $ps->mr_product_size_id = $pzs[0]->mr_product_size_id;
                $ps->qty = collect($q)->sum('qty');
                $ps->unit_consumption = number_format((float)$b->consumption, 4, '.', '');
                $ps->extra_qty = $b->extra_qty;
                $ps->booking_price = $b->precost_unit_price;
                $ps->booking_unit_price = $b->precost_unit_price;
                $ps->variation_unit_price = $b->precost_unit_price - $ps->booking_unit_price;
                return $ps;
            })->sortBy('size_name');

            $size_group = collect($size_list)->groupBy('size_length')->map(function ($s) use ($cs, $bd) {
                $sg = (object)[];
                $size_name = preg_split("/(\/| \?|=|X|x|-)/", $s[0]->size_name)[0];
                $check_size = preg_split("/(\/| \?|=|X|x|-)/", $s[0]->size_name);
                $check_size_integer = end($check_size);
                if (!is_numeric($check_size_integer)) {
                    $size_name = $s[0]->size_name;
                }
                $sg->size_name = $size_name;
                $sg->size_length = $s[0]->size_length;
                $sg->po_id = $s[0]->po_id;
                $sg->mr_product_size_name = rtrim(implode(',', collect($s)->pluck('size_name')->all()), ',');
                $sg->mr_product_size_id = rtrim(implode(',', collect($s)->pluck('mr_product_size_id')->all()), ',');
                $sg->mr_product_size_qty = rtrim(implode(',', collect($s)->pluck('qty')->all()), ',');
                $sg->qty = collect($s)->sum('qty');
                $sg->unit_consumption = $sg->qty > 100 ? ($s[0]->unit_consumption + $s[0]->extra_qty) : $s[0]->unit_consumption;
                $sg->extra_qty = $s[0]->extra_qty;
                $sg->booking_price = $s[0]->booking_price;
                $sg->booking_unit_price = $s[0]->booking_unit_price;
                $sg->variation_unit_price = $sg->booking_price - $sg->booking_unit_price;
                $sg->booked_qty = 0;
                if ($sg->qty > 100) {
                    $sg->req_qty = (int)ceil($sg->qty * $sg->unit_consumption);
                } elseif ($sg->qty >= 1 && $sg->qty <= 30) {
                    $sg->req_qty = (int)ceil($sg->qty + 3);
                } elseif ($sg->qty > 30 && $sg->qty <= 100) {
                    $sg->req_qty = (int)ceil($sg->qty + 5);
                }
                $mr_costing_booking = MrBooking::where(['order_id' => $bd->order_id])->where('booking_status', 3);
                if ($mr_costing_booking->count() && $cs) {
                    $mr_costing_booking = $mr_costing_booking->whereHas('booking_size_details', function ($bsd) use ($cs, $size_name) {
                        return $bsd->where(['clr_id' => $cs->clr_id, 'size_name' => $size_name]);
                    })->with('booking_size_details')->get();
                    if ($mr_costing_booking) {
                        $totalBooking = $mr_costing_booking->map(function ($q) use ($cs, $size_name) {
                            return collect($q->booking_size_details)->where('clr_id', $cs->clr_id)->where('size_name', $size_name)->sum('booking_qty');
                        })->first();

                        $sg->booked_qty = ((int)$totalBooking ?? 0);
                        $sg->req_qty = $sg->req_qty - ((int)$totalBooking ?? 0);
                    }
                }
                $sg->req_qty = $sg->req_qty??0;
                $sg->booking_qty = $sg->req_qty;
                $sg->booking_max_qty = $sg->req_qty;
                $sg->price_variation = 0;
                $sg->total_value = number_format((float)$sg->booking_qty * $sg->booking_price, 2, '.', '');
                $sg->total_require_value = $sg->total_value;
                $sg->booking_qty_status = false;
                $sg->unit_consumption_status = false;
                $sg->booking_price_status = false;
                $sg->booking_consumption = $sg->unit_consumption;
                $sg->req_value = $sg->total_value;
                $sg->booking_value = $sg->total_value;
                $sg->total_booking_price = number_format((float)$sg->booking_consumption * $sg->booking_unit_price, 4, '.', '');
                $sg->teeth_color = '';
                $sg->teeth_color_reference = '';
                $sg->puller_color = '';
                $sg->puller_color_reference = '';
                return $sg;
            })->filter()->sortBy('size_length')->values();
            return $size_group;
        } else {
            return collect($poSizeData)->groupBy('size_name', true)
                ->map(function ($q, $k) use ($bd, $size_measurements, $b, $booking_supplier_id, $byrItems) {
                    $ps = (object)[];
                    $pzs = array_values($q->toArray());
                    $ps->size_name = $k;

                    if (!$size_measurements->isEmpty()) {
                        $style_reference = DB::table('mr_style')->where('stl_id', $bd->mr_style_stl_id)->value('stl_product_name');

                        if ($style_reference) {
                            $measurement = $k == '0' ? collect($size_measurements)->where('style_reference', $style_reference)->where('size', preg_split("/(\/| \?|=|X|x|-)/", $k)[0])->first() : ($k ? collect($size_measurements)->where('style_reference', $style_reference)->where('size', preg_split("/(\/| \?|=|X|x|-)/", $k)[0])->first() : '');
                            if (!$measurement) {
                                $measurement = $k == '0' ? collect($size_measurements)->where('style_id', $bd->mr_style_stl_id)->where('size', preg_split("/(\/| \?|=|X|x|-)/", $k)[0])->first() : ($k ? collect($size_measurements)->where('style_id', $bd->mr_style_stl_id)->where('size', preg_split("/(\/| \?|=|X|x|-)/", $k)[0])->first() : '');
                            }
                            if (!$measurement) {
                                $measurement = $k == '0' ? collect($size_measurements)->where('supplier_id', $booking_supplier_id)->where('size', preg_split("/(\/| \?|=|X|x|-)/", $k)[0])->first() : ($k ? collect($size_measurements)->where('supplier_id', $booking_supplier_id)->where('size', preg_split("/(\/| \?|=|X|x|-)/", $k)[0])->first() : '');
                            }
                            if ($bd->item_name == 'Hidden Zipper') {
                                $ps->size_length = $measurement ? $measurement->additional_measurement : '';
                            } elseif ($bd->item_name == 'Drawcord') {
                                $ps->size_length = $measurement ? $measurement->drawcord_measurement : '';
                            } else {
                                $ps->size_length = $measurement ? $measurement->measurement : '';
                            }
                        } else {
                            $measurement = $k == '0' ? collect($size_measurements)->where('style_id', $bd->mr_style_stl_id)->where('size', preg_split("/(\/| \?|=|X|x|-)/", $k)[0])->first() : ($k ? collect($size_measurements)->where('style_id', $bd->mr_style_stl_id)->where('size', preg_split("/(\/| \?|=|X|x|-)/", $k)[0])->first() : '');
                            if (!$measurement) {
                                $measurement = $k == '0' ? collect($size_measurements)->where('supplier_id', $booking_supplier_id)->where('size', preg_split("/(\/| \?|=|X|x|-)/", $k)[0])->first() : ($k ? collect($size_measurements)->where('supplier_id', $booking_supplier_id)->where('size', preg_split("/(\/| \?|=|X|x|-)/", $k)[0])->first() : '');
                            }
                            if ($bd->item_name == 'Hidden Zipper') {
                                $ps->size_length = $measurement ? $measurement->additional_measurement : '';
                            } elseif ($bd->item_name == 'Drawcord') {
                                $ps->size_length = $measurement ? $measurement->drawcord_measurement : '';
                            } else {
                                $ps->size_length = $measurement ? $measurement->measurement : '';
                            }
                        }

                    } else {
                        $ps->size_length = '';
                    }

                    $ps->tex_count = '';
                    $ps->thread_brand = '';
                    $ps->po_id = $pzs[0]->po_id;
                    $ps->mr_product_size_id = $pzs[0]->mr_product_size_id;
                    $ps->qty = collect($q)->sum('qty');
                    if ($bd->item_name == 'Zipper' || $bd->item_name == 'Hidden Zipper' || $bd->item_name == 'Drawcord') {
                        $ps->unit_consumption = $ps->qty > 100 ? number_format((float)$b->consumption + $b->extra_qty, 4, '.', '') : number_format((float)$b->consumption, 4, '.', ''); //if garments qty is greater than 100 than unit consumption is with extra 5% other wise actual consumption
                    } else {
                        // if(isset($byrItems[$bd->mr_cat_item_id])){
                        //     $ps->unit_consumption = number_format((float)$b->consumption, 4, '.', '');
                        // }else{
                        //     $ps->unit_consumption = number_format((float)$b->consumption+$b->extra_qty, 4, '.', '');
                        // }
                        $ps->unit_consumption = number_format((float)$b->consumption + $b->extra_qty, 4, '.', '');
                    }
                    if ($bd->item_name == 'Zipper' || $bd->item_name == 'Hidden Zipper' || $bd->item_name == 'Drawcord') {
                        $ps->req_qty = (int)round($ps->qty * $ps->unit_consumption);
                    } else {
                        // if(isset($byrItems[$bd->mr_cat_item_id])){
                        //     $ps->req_qty = round($ps->qty * $ps->unit_consumption);
                        // }else{
                        //     $ps->req_qty = round($ps->qty * $bd->unit_consumption);
                        // }
                        $ps->req_qty = round($ps->qty * $bd->unit_consumption);
                    }
                    if ($b->uom == 'Gross') {
                        // $b->precost_unit_price = number_format((float)($bd->precost_unit_price * 144), 4, '.', '');
                        // $ps->req_qty = number_format((float)$ps->req_qty / 144, 2, '.', '');
                        $ps->req_qty = number_format((float)($ps->unit_consumption * $ps->qty) / 144, 2, '.', '');
                        // $b->booking_qty = number_format((float)$b->precost_req_qty, 2, '.', '');
                    } else {
                        // $b->booking_qty = round($b->precost_req_qty);
                    }

                    if (isset($byrItems[$bd->mr_cat_item_id])) {

                        $qtySeq = json_decode($byrItems[$bd->mr_cat_item_id]->qty_seg);

                        foreach ($qtySeq as $key => $value) {
                            $toQty = $value->to_qty != null ? $value->to_qty : 100000;
                            if (in_array((float)$ps->req_qty, range((float)$value->form_qty, (float)$toQty))) {
                                $ps->unit_consumption = number_format((float)$b->consumption, 4, '.', '');
                                $ps->req_qty = round($ps->qty * $ps->unit_consumption);
                                $ps->req_qty = (float)$ps->req_qty + (float)$value->extra_qty;
                                break;
                            }
                        }
                    }

                    $ps->booking_qty = $ps->req_qty;
                    $ps->booking_max_qty = $ps->req_qty;

                    $ps->booking_price = $b->precost_unit_price;
                    $ps->price_variation = 0;
                    $ps->total_value = number_format((float)$ps->booking_qty * $ps->booking_price, 2, '.', '');
                    $ps->total_require_value = $ps->total_value;
                    $ps->booking_qty_status = false;
                    $ps->unit_consumption_status = false;
                    $ps->booking_price_status = false;
                    $ps->booking_consumption = $ps->unit_consumption;
                    $ps->booking_unit_price = $b->precost_unit_price;
                    $ps->variation_unit_price = $b->precost_unit_price - $ps->booking_unit_price;
                    $ps->req_value = $ps->total_value;
                    $ps->booking_value = $ps->total_value;
                    $ps->total_booking_price = number_format((float)$ps->booking_consumption * $ps->booking_unit_price, 4, '.', '');
                    $ps->teeth_color = '';
                    $ps->teeth_color_reference = '';
                    $ps->puller_color = '';
                    $ps->puller_color_reference = '';
                    return $ps;
                })->sortBy('size_name')->values();
        }
    }

    public function poSizeIndviWise($poSizeData, $bookingBreakDown, $bd, $size_measurements, $b, $booking_supplier_id, $byrItems)
    {
        return collect($poSizeData)
            ->map(function ($ps, $k) use ($bd, $size_measurements, $b, $booking_supplier_id, $byrItems, $bookingBreakDown) {
                $ps->unit_consumption = number_format((float)$b->consumption + $b->extra_qty, 4, '.', '');
                $ps->req_qty = round($ps->qty * $bd->unit_consumption);
                if ($b->uom == 'Gross') {
                    $ps->req_qty = number_format((float)($ps->unit_consumption * $ps->qty) / 144, 2, '.', '');
                }

                if (isset($byrItems[$bd->mr_cat_item_id])) {

                    $qtySeq = json_decode($byrItems[$bd->mr_cat_item_id]->qty_seg);

                    foreach ($qtySeq as $key => $value) {
                        $toQty = $value->to_qty != null ? $value->to_qty : 100000;
                        if (in_array((float)$ps->req_qty, range((float)$value->form_qty, (float)$toQty))) {
                            $ps->unit_consumption = number_format((float)$b->consumption, 4, '.', '');
                            $ps->req_qty = round($ps->qty * $ps->unit_consumption);
                            $ps->req_qty = (float)$ps->req_qty + (float)$value->extra_qty;
                            break;
                        }
                    }
                }

                $ps->booking_qty = $ps->req_qty;
                $ps->booking_max_qty = $ps->req_qty;
                $ps->booked_qty = 0;
                /*if (isset($bookingBreakDown[$bd->id])) {
                    // Create collection from the breakdown
                    $groupKeBook = collect($bookingBreakDown[$bd->id]);

                    if ($bd->depends_on == '5') {
                        // Group by po_size_id
                        $grouped = $groupKeBook->keyBy('po_size_id');

                        $poClrId = ($ps->po_id ?? 0) . '-' . ($ps->mr_product_size_id ?? 0);

                        if (isset($grouped[$poClrId])) {
                            $ps->booked_qty = $grouped[$poClrId]->booked_qty ?? 0;
                        }
                    }

                    // Only adjust booking qty if booked_qty exists and is greater than 0
                    if (!empty($ps->booked_qty) && $ps->booked_qty > 0) {
                        $ps->booking_max_qty = max(0, $ps->req_qty - $ps->booked_qty);
                        $ps->booking_qty = max(0, $ps->booking_qty - $ps->booked_qty);
                    }
                }*/
                if (isset($bookingBreakDown[$bd->id])) {
                    $groupKeBook = $bookingBreakDown[$bd->id];
                    $sums = [];
                    if ($bd->depends_on == '5') {
                        // Group and sum by composite key: po_id-size_id
                        foreach ($groupKeBook as $item) {
                            $key = ($item->po_id ?? 0) . '-' . ($item->size_id ?? 0);
                            $sums[$key] = ($sums[$key] ?? 0) + ($item->booked_qty ?? 0);
                        }

                        $poClrId = ($ps->po_id ?? 0) . '-' . ($ps->mr_product_size_id ?? 0);

                        if (isset($sums[$poClrId])) {
                            $ps->booked_qty = $sums[$poClrId];
                        }
                    }

                    // Final quantity update if booked
                    if (!empty($ps->booked_qty) && $ps->booked_qty > 0) {
                        $ps->booking_max_qty = max(0, $ps->req_qty - $ps->booked_qty);
                        $ps->booking_qty = max(0, $ps->booking_qty - $ps->booked_qty);
                    }
                }
                
                $ps->booking_price = $b->precost_unit_price;
                $ps->price_variation = 0;
                $ps->total_value = number_format((float)$ps->booking_qty * $ps->booking_price, 2, '.', '');
                $ps->total_require_value = $ps->total_value;
                $ps->booking_qty_status = false;
                $ps->unit_consumption_status = false;
                $ps->booking_price_status = false;
                $ps->booking_consumption = $ps->unit_consumption;
                $ps->booking_unit_price = $b->precost_unit_price;
                $ps->variation_unit_price = $b->precost_unit_price - $ps->booking_unit_price;
                $ps->req_value = $ps->total_value;
                $ps->booking_value = $ps->total_value;
                $ps->total_booking_price = number_format((float)$ps->booking_consumption * $ps->booking_unit_price, 4, '.', '');
                $ps->teeth_color = '';
                $ps->teeth_color_reference = '';
                $ps->puller_color = '';
                $ps->puller_color_reference = '';
                return $ps;
            })->sortBy('size_name')->values();

    }

    public function greigeStore(Request $request)
    {
        $input = $request->all();
        $result['type'] = 'error';
        if ($input['assort_date'] == null || $input['assort_date'] == '') {
            $result['message'] = "Assort Booking date can't be null";
            return response()->json($result);
        }
        DB::beginTransaction();
        try {
            $total_booking_qty = 0.00;
            foreach ($request->data as $details) {
                $total_booking_qty += $details['booking_qty'] ?? 0;

            }
            if ($total_booking_qty == 0) {
                $result['message'] = "Booking Quantity can't be 0";
                return response()->json($result);
            }
            $bookingId = $request->booking_supplier_id . $request->booking_category . $request->booking_supplier_id . rand(0, 10000);
            $costingSupplier = is_array($request->supplier_id) ? implode(",", $request->supplier_id) : $request->supplier_id;

            $bookingInsertId = DB::table('mr_booking_masters')
                ->insertGetId([
                    'category' => $request->booking_category,
                    'mr_booking_id' => $bookingId,
                    'mr_buyer_b_id' => $request->buyer_id,
                    'unit_id' => $request->unit_id,
                    'mr_supplier_sup_id' => $costingSupplier,
                    'booking_supplier_id' => $request->booking_supplier_id,
                    'delivery_date' => $request->shipment_date,
                    'ref_date' => $request->assort_date,
                    'mr_team_id' => null,
                    'remarks' => $request->remarks,
                    'total_booking_qty' => $total_booking_qty,
                    'created_by' => auth()->user()->id,
                ]);

            foreach ($request->data as $bookingdetail) {
                if ($bookingdetail['booking_qty'] > 0) {
                    $id = DB::table('mr_booking')
                        ->insertGetId([
                            'booking_master_id' => $bookingInsertId,
                            'mr_booking_id' => $bookingId,
                            'booking_type' => 'order_costing',
                            'mr_order_bom_costing_booking_id' => $bookingdetail['id'],
                            'mr_cat_item_id' => $bookingdetail['mr_cat_item_id'],
                            'mr_cat_item_mcat_id' => $bookingdetail['mr_material_category_mcat_id'],
                            'mr_material_color_id' => $bookingdetail['clr_id'],
                            'size' => $bookingdetail['size'],
                            'qty' => $bookingdetail['garments_qty'],
                            'req_qty' => $bookingdetail['precost_req_qty'],
                            'booking_qty' => $bookingdetail['booking_qty'],
                            'booking_value' => $bookingdetail['booking_value'],
                            'booking_unit_price' => $bookingdetail['booking_unit_price'],
                            'booking_consumption' => $bookingdetail['booking_consumption'],
                            'mr_supplier_sup_id' => $request->booking_supplier_id,
                            'delivery_date' => $request->shipment_date,
                            'order_id' => $bookingdetail['order_id'],
                            'currency' => $bookingdetail['currency'],
                            'description' => $request->description ?? '',
                            'art_id' => $bookingdetail['mr_article_id'],
                            'created_by' => auth()->user()->id,
                        ]);

                    DB::table('mr_order_bom_costing_booking')->where('id', $bookingdetail['id'])->update(['greige_booking_status' => 1, 'booking_ref_id' => $bookingId]);
                }
            }


            $result['type'] = 'success';
            $result['url'] = url('merch/order_po_booking');
            $result['message'] = "Booking create successfully!";
            DB::commit();
            return response()->json($result);
        } catch (\Exception $e) {
            DB::rollback();
            $result['message'] = $e->getMessage();
            return response()->json($result);
        }
    }

    public function greigeUpdate(Request $request)
    {
        $input = $request->all();
        // dd($input);
        $result['type'] = 'error';
        DB::beginTransaction();
        try {
            $total_booking_qty = 0.00;
            foreach ($request->data as $details) {
                $total_booking_qty += $details['booking_qty'] ?? 0;

            }
            if ($total_booking_qty == 0) {
                $result['message'] = "Booking Quantity can't be 0";
                return response()->json($result);
            }
            // $bookingId = $request->supplier_id.$request->booking_category.$request->supplier_id.rand(0, 10000);
            // $booking_master = DB::table('mr_booking_masters')
            // ->insert([
            //     'category' => $request->booking_category,
            //     'mr_booking_id' => $bookingId,
            //     'mr_buyer_b_id' => $request->buyer_id,
            //     'unit_id' => $request->unit_id,
            //     'mr_supplier_sup_id' => $request->supplier_id,
            //     'booking_supplier_id' => $request->booking_supplier_id??$request->supplier_id,
            //     'delivery_date' => $request->shipment_date,
            //     'mr_team_id' => null,
            //     'remarks' => $request->remarks,
            //     'total_booking_qty' => $total_booking_qty,
            //     'created_by' => auth()->user()->id,
            // ]);
            $booking_master = MrBookingMaster::findOrFail($request->booking_master['id']);
            if ($booking_master) {
                $booking_master->update([
                    'delivery_date' => $request->shipment_date,
                    'mr_team_id' => null,
                    'remarks' => $request->remarks,
                    'total_booking_qty' => $total_booking_qty,
                    'updated_by' => auth()->user()->id,
                ]);
            }

            foreach ($request->data as $bookingdetail) {

                if ($bookingdetail['booking_qty'] > 0) {
                    $mr_booking = MrBooking::findOrFail($bookingdetail['booking_id']);
                    if ($mr_booking) {
                        $mr_booking->update([
                            // 'mr_booking_id' => $bookingId,
                            // 'booking_type' => 'order_costing',
                            // 'mr_order_bom_costing_booking_id' => $bookingdetail['id'],
                            // 'mr_cat_item_id' => $bookingdetail['mr_cat_item_id'],
                            // 'mr_cat_item_mcat_id' => $bookingdetail['mr_material_category_mcat_id'],
                            // 'mr_material_color_id' => $bookingdetail['clr_id'],
                            'size' => $bookingdetail['size'],
                            'qty' => $bookingdetail['garments_qty'],
                            'req_qty' => $bookingdetail['precost_req_qty'],
                            'booking_qty' => $bookingdetail['booking_qty'],
                            'booking_value' => $bookingdetail['booking_value'],
                            'booking_unit_price' => $bookingdetail['booking_unit_price'],
                            'booking_consumption' => $bookingdetail['booking_consumption'],
                            // 'mr_supplier_sup_id' => $request->supplier_id,
                            'delivery_date' => $request->shipment_date,
                            'order_id' => $bookingdetail['order_id'],
                            'currency' => $bookingdetail['currency'],
                            'description' => $request->description ?? '',
                            'art_id' => $bookingdetail['mr_article_id'],
                            // 'created_by' => auth()->user()->id,
                        ]);
                    }
                }
            }
            $result['type'] = 'success';
            $result['url'] = url('merch/order_po_booking');
            $result['message'] = "Booking create successfully!";
            DB::commit();
            return response()->json($result);
        } catch (\Exception $e) {
            DB::rollback();
            $result['message'] = $e->getMessage();
            return response()->json($result);
        }
    }

    public function commonStore(Request $request)
    {
        $input = $request->all();
        $result['type'] = 'error';
        DB::beginTransaction();
        $getUom = uom_by_id();
        try {
            $randOrder = rand(0, 10000);
            $total_booking_require_qty = 0.00;
            $total_booking_qty = 0.00;
            $total_booking_value = 0.00;
            $rollLists = [];
            $colorList = collect(material_color_by_id())->pluck('clr_name', 'clr_id');
            foreach ($request->data as $bookData) {
                foreach ($bookData['orderDetails'] as $details) {
                    if(isset($details['orderBom']['item_sub_category_name']) && in_array($details['orderBom']['item_sub_category_name'], ['Main Fabric', 'Shell Fabric']) && (int)$details['orderBom']['liability_qty'] > 0){
                        if($details['orderBom']['depends_on'] == 0){
                            $gmtQty = $details['orderBom']['gmt_qty'];
                        }else{
                            $gmtQty = $details['orderBom']['garments_qty'];
                        }
                        $checkLib = ($gmtQty - (int)$details['orderBom']['liability_qty']);
                        if($checkLib < $details['total_garments']){
                            $result['message'] = 'The quantity of Booking Quantity cannot exceed the order quantity.';
                            return $result;
                        }
                    }
                    if(isset($details['details'])){
                        $adjustData = collect($details['orderPo'])->where('adjustment_qty', '>', 0);
                        if(count($adjustData) > 0){
                            foreach ($adjustData as $key => $adj) {
                                $rollColumn = array_column($adj['adjustment_stock'], 'rolls');
                                $rolls = collect($rollColumn)->flatten(1)->where('checked', true)->where('qty', '>',0);
                                $rollNos = collect($rolls)->pluck('roll')->toArray();
                                if(count(array_intersect($rollLists, $rollNos)) > 0){
                                    $result['message'] = 'Rolls '.implode(',', array_intersect($rollLists, $rollNos)).' Already Use another order/color, please remove/change roll adjust order-'.$bookData['order_code'].' color-'.$adj['color_name'];
                                    return $result;
                                }
                                $rollLists = collect($rollLists)->merge($rollNos);
                            }
                        }
                    }

                    $total_booking_require_qty += $details['orderBom']['total_booking_require_qty'] ?? 0;
                    $total_booking_qty += $details['orderBom']['booking_qty'] ?? 0;
                    $total_booking_value += $details['orderBom']['total_booking_value'] ?? 0;
                }
            }

            if (isset($request->cal_summary['value'])) {
                $total_booking_qty = $request->cal_summary['qty'];
                $total_booking_value = $request->cal_summary['value'];
            }
            if(count($rollLists) > 0){
                // INITIAL INVENTORY
                $initialInventoryInfos = DB::table('mbm_store_inventory.st_inventory as i')
                    ->select('i.*')
                    ->whereIn('i.roll', $rollLists)
                    ->get()->keyBy('id');
            }

            $bookingID = $randOrder . date('ymd') . $request->booking_supplier_id;

            $costingSupplier = is_array($request->supplier_id) ? implode(",", $request->supplier_id) : $request->supplier_id;
            // dd($request->data);
            $bookingInsertId = DB::table('mr_booking_masters')
                ->insertGetId([
                    'mr_booking_id' => $bookingID,
                    'mr_buyer_b_id' => $request->buyer_id,
                    'unit_id' => $request->unit_id,
                    'mr_supplier_sup_id' => $costingSupplier,
                    'booking_supplier_id' => $request->booking_supplier_id,
                    'delivery_date' => $request->shipment_date,
                    'mr_team_id' => null,
                    'remarks' => $request->remarks,
                    'total_booking_qty' => $total_booking_qty,
                    'total_booking_value' => $total_booking_value,
                    'created_by' => auth()->user()->id,
                ]);
            if(isset($request->auto_pi) && $request->auto_pi == true){
                $piNo = $randOrder . date('ymd') . $request->booking_supplier_id;
                // create PI
                $pi_master = collect($input)->only(["unit_id", "remarks"])
                ->merge(["pi_no" => $piNo,
                    "ship_mode" => 4, // 4 = Land/Road
                    "pi_date" => date('Y-m-d'),
                    "pi_category" => 'Local',
                    "total_pi_qty" => $total_booking_qty,
                    "total_pi_value" => $total_booking_value,
                    "booking_master_id" => $bookingInsertId,
                    "mr_buyer_b_id" => $request->buyer_id,
                    "mr_supplier_sup_id" => $request->booking_supplier_id,
                    "block_pi_id" => null,
                    "contract_id" => null,
                    "sc_amend_id" => null,
                    'create_status' => 2, // 2 for auto pi
                    "pi_status" => "Active",
                    'status' => 3,
                    'sent_date' => date('Y-m-d'),
                    'created_by'=>auth()->user()->id])->all();

                // process pi master
                $pi_master_id = $this->bookingPiRepository->storePiMaster($pi_master);
            }
            $bookingRefId = null;
            $refDate = null;
            $poids = [];
            $stock_booking = [];
            foreach ($request->data as $bookingdetails) {
                $item_description = $bookingdetails['item_description'];
                foreach ($bookingdetails['orderDetails'] as $bookItemdetails) {
                    $bookingdetail = $bookItemdetails['orderBom'];
                    if ($bookingdetail['booking_qty'] > 0) {
                        // $bookingID = $randOrder . $request->booking_supplier_id;
                        // check depends status
                        $booking_status = $bookingdetail['total_booking_require_qty'] <= $bookingdetail['booking_qty'] ? 1 : 2;
                        $orderPoFlag = 0;
                        $poSizeFlag = 0;
                        if(isset($bookItemdetails['orderPo']) && count($bookItemdetails['orderPo']) > 0){
                            $orderPoFlag = 1;
                        }
                        if(isset($bookItemdetails['poSize']) && count($bookItemdetails['poSize']) > 0){
                            $poSizeFlag = 1;
                        }
                        if(($orderPoFlag == 0 && $poSizeFlag == 0) && (int)$bookingdetail['depends_on'] > 0){
                            $bookingdetail['depends_on'] = 0;
                        }

                        if((int)$bookingdetail['depends_on'] == 0){
                            $booking_status = $bookingdetail['garments_qty'] < $bookingdetail['gmt_qty']?2:1;
                        }elseif(in_array((int)$bookingdetail['depends_on'], [1,4])){
                            if(isset($bookItemdetails['orderPo']) && count($bookItemdetails['orderPo']) > 0){
                                $totalGmtQty = collect($bookItemdetails['orderPo'])->where('booking_qty', '>', 0)->sum('qty')??0;
                                $booking_status = $totalGmtQty < $bookingdetail['garments_qty']?2:1;
                                $bookingdetail['garments_qty'] = $totalGmtQty;
                                $bookingdetail['total_booking_require_qty'] = collect($bookItemdetails['orderPo'])->where('booking_qty', '>', 0)->sum('booking_max_qty')??0;
                                $bookingdetail['booking_unit_price'] = collect($bookItemdetails['orderPo'])->where('booking_qty', '>', 0)->avg('booking_unit_price')??0;
                            }
                        }elseif(in_array((int)$bookingdetail['depends_on'], [2,6])){
                            if(isset($bookItemdetails['poSize']) && count($bookItemdetails['poSize']) > 0){
                                $totalGmtQty = collect($bookItemdetails['poSize'])->where('booking_qty', '>', 0)->sum('qty')??0;
                                $booking_status = $totalGmtQty < $bookingdetail['garments_qty']?2:1;
                                $bookingdetail['garments_qty'] = $totalGmtQty;
                                $bookingdetail['total_booking_require_qty'] = collect($bookItemdetails['poSize'])->where('booking_qty', '>', 0)->sum('booking_max_qty')??0;
                                $bookingdetail['booking_unit_price'] = collect($bookItemdetails['poSize'])->where('booking_qty', '>', 0)->avg('booking_unit_price')??0;
                            }
                        }elseif(in_array((int)$bookingdetail['depends_on'], [3,5])){
                            if(isset($bookItemdetails['orderPo']) && count($bookItemdetails['orderPo']) > 0){
                                $bookingSelect = collect($bookItemdetails['orderPo'])->where('po_booking_qty', '>', 0);
                                $bookingPoSize = array_column($bookingSelect->toArray(), 'poSize');
                                $bookingMerge = array();
                                foreach ($bookingPoSize as $key => $value) {
                                    if (is_array($value)) {
                                        $bookingMerge = array_merge($bookingMerge, $value);
                                    } else {
                                        $bookingMerge[$key] = $value;
                                    }
                                }
                                $totalGmtQty = collect($bookingMerge)->where('booking_qty', '>', 0)->sum('qty')??0;
                                $booking_status = $totalGmtQty < $bookingdetail['garments_qty']?2:1;
                                $bookingdetail['garments_qty'] = $totalGmtQty;
                                $bookingdetail['total_booking_require_qty'] = collect($bookingMerge)->where('booking_qty', '>', 0)->sum('booking_max_qty')??0;
                                $bookingdetail['booking_unit_price'] = collect($bookingMerge)->where('booking_qty', '>', 0)->avg('booking_unit_price')??0;
                                $bookingdetail['total_booking_consumption'] = collect($bookingMerge)->where('booking_qty', '>', 0)->avg('booking_consumption')??0;
                            }
                        }
                        if((int)$bookingdetail['depends_on'] > 0){
                            $bookingdetail['gmt_qty'] = $bookingdetail['garments_qty'];
                            $bookingdetail['booking_unit_price'] = number_format($bookingdetail['booking_unit_price'], 4,'.', '');
                        }
                        // dd($bookingdetail, $bookItemdetails);
                        $id = DB::table('mr_booking')
                            ->insertGetId([
                                 "booking_master_id" => $bookingInsertId,
                                'mr_booking_id' => $bookingID,
                                'mr_order_bom_costing_booking_id' => $bookingdetail['id'],
                                'mr_cat_item_id' => $bookingdetail['mr_cat_item_id'],
                                'mr_cat_item_mcat_id' => $bookingdetail['mr_material_category_mcat_id'],
                                'mr_material_color_id' => $bookingdetail['clr_id'],
                                'size' => $bookingdetail['size'],
                                'gmt_qty' => $bookingdetail['gmt_qty'],
                                'qty' => $bookingdetail['garments_qty'],
                                'req_qty' => $bookingdetail['total_booking_require_qty'],
                                'booking_qty' => $bookingdetail['booking_qty'],
                                'booking_value' => $bookingdetail['total_booking_value'],
                                'booking_consumption' => $bookingdetail['total_booking_consumption'],
                                'booking_unit_price' => $bookingdetail['booking_unit_price'],
                                'mr_supplier_sup_id' => $request->booking_supplier_id,
                                'delivery_date' => $request->shipment_date,
                                'order_id' => $bookingdetail['order_id'],
                                'currency' => $bookingdetail['currency'],
                                'art_id' => $bookingdetail['mr_article_id'],
                                'created_by' => auth()->user()->id,
                                'booking_type' => $bookingdetail['booking_type'],
                                'depends_on' => $bookingdetail['depends_on'],
                                'uom' => collect($getUom)->where('measurement_name', $bookingdetail['uom'])->pluck('id')->first() ?? '',
                                'description' => $item_description,
                                'booking_status' => $booking_status
                            ]);
                        if(isset($pi_master_id)){
                            // pi details create
                            $pi_details_id = DB::table('cm_pi_details')->insertGetId([
                                'pi_id'=>$pi_master_id,
                                'booking_id'=>$id,
                                'hs_code'=> '',
                                'order_id'=>$bookingdetail['order_id'],
                                'mr_supplier_sup_id'=>$request->booking_supplier_id,
                                'mr_order_bom_costing_booking_id'=>$bookingdetail['id'],
                                'mr_cat_item_mcat_id'=>$bookingdetail['mr_material_category_mcat_id'],
                                'mr_cat_item_id'=>$bookingdetail['mr_cat_item_id'],
                                'depends_on'=>$bookingdetail['depends_on'],
                                'clr_id'=> $bookingdetail['clr_id'],
                                'art_id'=> $bookingdetail['mr_article_id'],
                                'size'=>$bookingdetail['size'],
                                'consumption'=>$bookingdetail['total_booking_consumption'],
                                'bk_consumption'=>$bookingdetail['total_booking_consumption'],
                                'uom'=>collect($getUom)->where('measurement_name', $bookingdetail['uom'])->pluck('id')->first() ?? '',
                                'req_qty'=>$bookingdetail['total_booking_require_qty'],
                                'booking_qty'=>$bookingdetail['booking_qty'],
                                'currency'=> $bookingdetail['currency'],
                                'delivery_date'=>$request->shipment_date,
                                'pi_qty'=> $bookingdetail['booking_qty'],
                                'pi_unit_price'=> $bookingdetail['booking_unit_price'],
                                'bk_unit_price'=> $bookingdetail['booking_unit_price'],
                                'bk_value'=> $bookingdetail['total_booking_value'],
                                'pi_value'=> $bookingdetail['total_booking_value'],
                                'garments_qty' => $bookingdetail['garments_qty'],
                                'description' => $item_description,
                                'contract_id' => null,
                                'sc_amend_id' => null
                            ]);
                        }

                        if ($bookingdetail['booking_type'] == 'po_costing') {
                            DB::table('mr_po_bom_costing_booking')->where('id', $bookingdetail['id'])->update(['booking_status' => $booking_status, 'booking_ref_id' => $bookingID]);
                        } else {
                            DB::table('mr_order_bom_costing_booking')->where('id', $bookingdetail['id'])->update(['booking_status' => $booking_status, 'booking_ref_id' => $bookingID]);
                        }
                        // if Greige have than Greige status change
                        if ($bookingdetail['greige_booking_status'] == '1' && $bookingdetail['booking_ref_id'] != null) {
                            $bookingRefId = $bookingdetail['booking_ref_id'];
                            DB::table('mr_booking_masters')
                                ->where('mr_booking_id', $bookingdetail['booking_ref_id'])
                                ->update(['booking_ref_id' => $bookingID]);

                            $refDate = DB::table('mr_booking_masters')
                                ->select('ref_date')
                                ->where('mr_booking_id', $bookingdetail['booking_ref_id'])
                                ->pluck('ref_date')
                                ->first() ?? '';
                        }
                        if ($bookingdetail['depends_on'] == '1') {
                            foreach ($bookItemdetails['orderPo'] as $key => $po) {
                                $poids[] = $po['po_id'];
                                $remarks = $po['remarks'];
                                if((int)$po['clr_id'] > 0) {
                                    $clrName = $colorList[$po['clr_id']]??null;
                                    if($clrName == $po['color_name']) {
                                        $remarks = null;
                                    }
                                }
                                $stock_data = [];
                                if(($po['adjustment_qty']??0) > 0){
                                    foreach ($po['adjustment_stock'] as $adjustOrd) {
                                        $stock_data[] = [
                                            'id' => $adjustOrd['stock_id'],
                                            'stock' => $adjustOrd['total_yds'],
                                            'order_code' => $adjustOrd['order_code'],
                                            'booking_qty' => $adjustOrd['qty_yds'],
                                            'roll_info' => collect($adjustOrd['rolls'])->where('checked', true)->all()
                                        ];
                                    }
                                }
                                $reqQty = $po['booking_max_qty']??$po['req_qty'];
                                $reqQtyBook = $reqQty-($po['adjustment_qty']??0);
                                $detailsId = DB::table('mr_booking_details')
                                    ->insertGetId([
                                         "booking_master_id" => $bookingInsertId,
                                        'booking_id' => $id,
                                        'po_id' => $po['po_id'],
                                        'crl_id' => $po['clr_id'],
                                        'gmt_clr_id' => $po['gmt_clr_id']??null,
                                        'remarks' => $remarks??null,
                                        'art_id' => $po['mr_article_id'] ?? null,
                                        'unit_consumption' => $po['booking_consumption'],
                                        'req_qty' => $reqQty,
                                        'qty' => $po['booking_qty'],
                                        'stock_booking_qty' => ($po['adjustment_qty']??0),
                                        'stock_data' => json_encode($stock_data),
                                        'remaining_qty' => $reqQtyBook - $po['booking_qty'],
                                        'garment_qty' => $po['qty'],
                                        'price' => $po['booking_unit_price'],
                                        'booking_status' => $reqQtyBook <= $po['booking_qty'] ? 1 : 2,
                                        'description' => $item_description
                                    ]);
                                if(($po['adjustment_qty']??0) > 0){
                                    foreach ($po['adjustment_stock'] as $adjustOrd) {
                                        $stock_booking[] = [
                                            'st_stock_id' => $adjustOrd['stock_id'],
                                            'order_id' => $bookingdetail['order_id'],
                                            'bom_id' => $bookingdetail['id'],
                                            'subject_id' => $detailsId,
                                            'subject_type' => 'App\Models\Merch\MrBookingDetail',
                                            'booking_qty' => $adjustOrd['qty_yds'],
                                            'booking_type' => 'order_costing',
                                            'json_data' => json_encode(collect($adjustOrd['rolls'])->where('checked', true)->all()),
                                            'created_by' => auth()->user()->id,
                                        ];
                                        $getStock = StStocks::findOrFail($adjustOrd['stock_id']);
                                        $stock = $getStock->stock - $adjustOrd['qty_yds'];
                                        $booking_qty = $adjustOrd['qty_yds'];
                                        $getStock->update(['stock'=>$stock, 'booking_qty'=>$booking_qty]);
                                    }
                                }

                                if(isset($pi_master_id)){
                                    DB::table('cm_pi_size_details')
                                    ->insert([
                                        'cm_pi_master_id'=>$pi_master_id,
                                        'cm_pi_details_id'=>$pi_details_id,
                                        'garment_qty' => $po['qty'],
                                        'po_id' => $po['po_id'],
                                        'clr_id' => $po['clr_id'],
                                        'gmt_clr_id' => $po['gmt_clr_id']??null,
                                        'remarks' => $remarks??null,
                                        'art_id' => $po['mr_article_id'] ?? null,
                                        'bk_unit_consumption' => $po['booking_consumption'],
                                        'pi_unit_consumption' => $po['booking_consumption'],
                                        'bk_unit_price' =>  $po['booking_unit_price'],
                                        'pi_price' =>  $po['booking_unit_price'],
                                        'bk_qty' => $po['booking_qty'],
                                        'pi_qty' => $po['booking_qty'],
                                        'bk_value' => number_format($po['booking_unit_price'] * $po['booking_qty'],2,'.',''),
                                        'pi_value' => number_format($po['booking_unit_price'] * $po['booking_qty'],2,'.',''),
                                        'created_at' => date('Y-m-d H:i:s'),
                                    ]);
                                }
                            }
                        } else if ($bookingdetail['depends_on'] == '2' || $bookingdetail['depends_on'] == '6') {
                            foreach ($bookItemdetails['poSize'] as $key => $po) {
                                $poids[] = $po['po_id'];
                                $reqQty = $po['booking_max_qty']??$po['req_qty'];
                                DB::table('mr_booking_details')
                                    ->insert([
                                         "booking_master_id" => $bookingInsertId,
                                        'booking_id' => $id,
                                        'po_id' => $po['po_id'],
                                        'size_id' => $po['mr_product_size_id'],
                                        'unit_consumption' => $po['booking_consumption'],
                                        'qty' => $po['booking_qty'],
                                        'req_qty' => $reqQty,
                                        'remaining_qty' => $reqQty - $po['booking_qty'],
                                        'garment_qty' => $po['qty'],
                                        'price' => $po['booking_unit_price'],
                                        'booking_status' => $reqQty <= $po['booking_qty'] ? 1 : 2,
                                        'description' => $item_description
                                    ]);
                                if(isset($pi_master_id)){
                                    DB::table('cm_pi_size_details')
                                        ->insert([
                                            'cm_pi_master_id'=>$pi_master_id,
                                            'cm_pi_details_id'=>$pi_details_id,
                                            'garment_qty' => $po['qty'],
                                            'po_id' => $po['po_id'],
                                            'size_id' => $po['mr_product_size_id'],
                                            'bk_unit_consumption' => $po['booking_consumption'],
                                            'pi_unit_consumption' => $po['booking_consumption'],
                                            'bk_unit_price' =>  $po['booking_unit_price'],
                                            'pi_price' =>  $po['booking_unit_price'],
                                            'bk_qty' => $po['booking_qty'],
                                            'pi_qty' => $po['booking_qty'],
                                            'bk_value' => number_format($po['booking_unit_price'] * $po['booking_qty'],2,'.',''),
                                            'pi_value' => number_format($po['booking_unit_price'] * $po['booking_qty'],2,'.',''),
                                            'created_at' => date('Y-m-d H:i:s'),
                                        ]);
                                }
                            }
                        } else if ($bookingdetail['depends_on'] == '3' || $bookingdetail['depends_on'] == '5') {
                            foreach ($bookItemdetails['orderPo'] as $key => $po) {
                                foreach ($po['poSize'] as $key => $value) {
                                    $poids[] = $value['po_id'];
                                    $reqQty = $value['booking_max_qty']??$value['req_qty'];
                                    DB::table('mr_booking_details')
                                        ->insert([
                                             "booking_master_id" => $bookingInsertId,
                                            'booking_id' => $id,
                                            'po_id' => $value['po_id'],
                                            'crl_id' => $po['clr_id'],
                                            'size_id' => $value['mr_product_size_id'],
                                            'size_length' => $value['size_length'] ?? '',
                                            'unit_consumption' => $value['booking_consumption'] ?? $value['unit_consumption'],
                                            'qty' => $value['booking_qty'],
                                            'req_qty' => $reqQty,
                                            'remaining_qty' => $reqQty - $value['booking_qty'],
                                            'garment_qty' => $value['qty'],
                                            'price' => $value['booking_unit_price'] ?? $value['booking_price'],
                                            'booking_status' => $reqQty <= $value['booking_qty'] ? 1 : 2,
                                            'description' => $item_description
                                        ]);
                                    if(isset($pi_master_id)){
                                        DB::table('cm_pi_size_details')
                                            ->insert([
                                                'cm_pi_master_id'=>$pi_master_id,
                                                'cm_pi_details_id'=>$pi_details_id,
                                                'garment_qty' => $value['qty'],
                                                'po_id' => $value['po_id'],
                                                'clr_id' => $po['clr_id'],
                                                'size_id' => $value['mr_product_size_id'],
                                                'bk_unit_consumption' => $value['booking_consumption'],
                                                'pi_unit_consumption' => $value['booking_consumption'],
                                                'bk_unit_price' =>  $value['booking_unit_price'],
                                                'pi_price' =>  $value['booking_unit_price'],
                                                'bk_qty' => $value['booking_qty'],
                                                'pi_qty' => $value['booking_qty'],
                                                'bk_value' => number_format($value['booking_unit_price'] * $value['booking_qty'],2,'.',''),
                                                'pi_value' => number_format($value['booking_unit_price'] * $value['booking_qty'],2,'.',''),
                                                'created_at' => date('Y-m-d H:i:s'),
                                            ]);
                                    }
                                }

                            }
                        } else if ($bookingdetail['depends_on'] == '4') {
                            foreach ($bookItemdetails['orderPo'] as $key => $po) {
                                $poids[] = $po['po_id'];
                                $reqQty = $po['booking_max_qty']??$po['req_qty'];
                                DB::table('mr_booking_details')
                                    ->insert([
                                         "booking_master_id" => $bookingInsertId,
                                        'booking_id' => $id,
                                        'po_id' => $po['po_id'],
                                        'crl_id' => $po['clr_id'],
                                        'country_id' => $po['po_delivery_country_id'],
                                        'unit_consumption' => $po['booking_consumption'],
                                        'req_qty' => $reqQty,
                                        'qty' => $po['booking_qty'],
                                        'remaining_qty' => $reqQty - $po['booking_qty'],
                                        'garment_qty' => $po['qty'],
                                        'carton_type_id' => $po['carton_type_id']??'',
                                        'price' => $po['booking_unit_price'],
                                        'booking_status' => $reqQty <= $po['booking_qty'] ? 1 : 2,
                                        'description' => $item_description
                                    ]);
                                if(isset($pi_master_id)){
                                    DB::table('cm_pi_size_details')
                                        ->insert([
                                            'cm_pi_master_id'=>$pi_master_id,
                                            'cm_pi_details_id'=>$pi_details_id,
                                            'garment_qty' => $po['qty'],
                                            'po_id' => $po['po_id'],
                                            'clr_id' => $po['clr_id'],
                                            'country_id' => $po['po_delivery_country_id'],
                                            'bk_unit_consumption' => $po['booking_consumption'],
                                            'pi_unit_consumption' => $po['booking_consumption'],
                                            'bk_unit_price' =>  $po['booking_unit_price'],
                                            'pi_price' =>  $po['booking_unit_price'],
                                            'bk_qty' => $po['booking_qty'],
                                            'pi_qty' => $po['booking_qty'],
                                            'carton_type_id' => $po['carton_type_id']??'',
                                            'bk_value' => number_format($po['booking_unit_price'] * $po['booking_qty'],2,'.',''),
                                            'pi_value' => number_format($po['booking_unit_price'] * $po['booking_qty'],2,'.',''),
                                            'created_at' => date('Y-m-d H:i:s'),
                                        ]);
                                }
                            }
                        }
                    }
                    if (isset($bookItemdetails['orderPo'])) {
                        $po_ids = collect($bookItemdetails['orderPo'])->pluck('po_id')->all();
                        DB::table('mr_purchase_order')->whereIn('po_id', $po_ids)->update(['po_status' => 1]);
                    }
                }
            }
            // insert stock booking and update inventory
            if(count($stock_booking) > 0){
                $chunk = collect($stock_booking)->chunk(100);
                foreach ($chunk as $key => $n) {
                    DB::table('mbm_store_inventory.stock_bookings')->insertOrIgnore(collect($n)->toArray());
                }
            }
            if(count($rollLists) > 0){
                // update roll
                DB::table('mbm_store_inventory.st_inventory')
                    ->whereIn('roll', $rollLists)
                    ->update(['roll_stage' => 5]);

                // MUTATE INVENTORY
                $mutateInventoryInfos = DB::table('mbm_store_inventory.st_inventory as i')
                    ->select('i.*')
                    ->whereIn('i.roll', $rollLists)
                    ->get()->keyBy('id');
                $operationId = Str::uuid();
                // LOG INVENTORY CHANGE
                TableActivityLog::createLog($operationId, StInventory::class, 'Inventory', 'Roll', $mutateInventoryInfos, $initialInventoryInfos, 'roll', ['description' => 'Merchandising roll booked']);
            }

            // purchase order lock
            if (count(array_filter($poids)) > 0) {
                $poids = array_filter(array_unique($poids));
                DB::table('mr_purchase_order')->whereIn('po_id', $poids)->update(['lock_status' => 1]);
            }
            $bk_master_status = $total_booking_require_qty <= $total_booking_qty ? 1 : 2;
            // booking info update
            DB::table('mr_booking_masters')
                ->where('id', $bookingInsertId)
                ->update([
                    'ref_date' => $refDate,
                    'booking_ref_id' => $bookingRefId,
                    'booking_status' => $bk_master_status
                ]);

            $result['type'] = 'success';
            if(isset($request->auto_pi) && $request->auto_pi == true){
                $result['url'] = url('merch/proforma_invoice');
            }else{
                $result['url'] = url('merch/order_po_booking');
            }
            // $result['url'] = url('merch/order_po_booking');
            $result['message'] = "Booking create successfully!";
            DB::commit();
            return response()->json($result);
        } catch (\Exception $e) {
            DB::rollback();
            $result['message'] = $e->getMessage();
            return response()->json($result);
        }
    }

    public function commonUpdate(Request $request)
    {
        $input = $request->all();

        // dd($request->booking_master['remarks']);
        $result['type'] = 'error';
        DB::beginTransaction();
        try {
            $total_booking_qty = 0;
            $total_booking_value = 0;
            foreach ($request->data as $bookData) {
                foreach ($bookData['orderDetails'] as $details) {
                    $total_booking_qty += isset($details['total_book_req_qty']) ? $details['total_book_req_qty'] : (isset($details['total_req_qty']) ? $details['total_req_qty'] : 0);
                    $total_booking_value += isset($details['total_book_value']) ? $details['total_book_value'] : (isset($details['total_req_value']) ? $details['total_req_value'] : 0);
                }
            }

            if (isset($request->cal_summary['value'])) {
                $total_booking_qty = $request->cal_summary['qty'];
                $total_booking_value = $request->cal_summary['value'];
            }
            // dd($total_booking_qty);
            $booking_master = MrBookingMaster::findOrFail($request->booking_master['id']);
            if ($booking_master) {
                $booking_master->update([
                    'delivery_date' => $request->booking_master['delivery_date'],
                    'mr_team_id' => null,
                    'remarks' => $request->booking_master['remarks'],
                    'total_booking_qty' => $total_booking_qty,
                    'total_booking_value' => $total_booking_value,
                    'updated_by' => auth()->user()->id,
                ]);
            }
            // dd($booking_master);
            foreach ($request->data as $bookingdetails) {
                $item_description = $bookingdetails['item_description'];
                foreach ($bookingdetails['orderDetails'] as $bookItemdetails) {
                    $bookingdetail = $bookItemdetails['orderBom'];
                    // dd($bookItemdetails);
                    if ($total_booking_qty > 0) {
                        $mr_booking = MrBooking::findOrFail($bookingdetail['booking_id']);
                        if ($mr_booking) {
                            $booking_status = $bookingdetail['total_booking_require_qty'] <= $bookingdetail['booking_qty'] ? 1 : 2;
                            $qty = isset($bookItemdetails['total_garments']) ? $bookItemdetails['total_garments'] : (isset($bookingdetail['garments_qty']) ? $bookingdetail['garments_qty'] : 0);
                            if($bookingdetail['depends_on'] == '0'){
                               $qty = $bookingdetail['booking_gatments_qty']??$bookingdetail['garments_qty'];
                               $booking_status = $bookingdetail['booking_gatments_qty'] < $bookingdetail['garments_qty']?2:1;
                            }elseif(in_array((int)$bookingdetail['depends_on'], [1,4])){
                                if(isset($bookItemdetails['orderPo']) && count($bookItemdetails['orderPo']) > 0){
                                    $qty = collect($bookItemdetails['orderPo'])->where('booking_qty', '>', 0)->sum('qty')??0;
                                    $booking_status = $qty < $bookingdetail['garments_qty']?2:1;
                                    $bookingdetail['total_booking_require_qty'] = collect($bookItemdetails['orderPo'])->where('booking_qty', '>', 0)->sum('booking_max_qty')??0;
                                    $bookingdetail['booking_unit_price'] = collect($bookItemdetails['orderPo'])->where('booking_qty', '>', 0)->avg('booking_unit_price')??0;
                                }
                            }elseif(in_array((int)$bookingdetail['depends_on'], [2,6])){
                                if(isset($bookItemdetails['poSize']) && count($bookItemdetails['poSize']) > 0){
                                    $qty = collect($bookItemdetails['poSize'])->where('booking_qty', '>', 0)->sum('qty')??0;
                                    $booking_status = $qty < $bookingdetail['garments_qty']?2:1;
                                    $bookingdetail['total_booking_require_qty'] = collect($bookItemdetails['poSize'])->where('booking_qty', '>', 0)->sum('booking_max_qty')??0;
                                    $bookingdetail['booking_unit_price'] = collect($bookItemdetails['poSize'])->where('booking_qty', '>', 0)->avg('booking_unit_price')??0;
                                }
                            }elseif(in_array((int)$bookingdetail['depends_on'], [3,5])){
                                if(isset($bookItemdetails['orderPo']) && count($bookItemdetails['orderPo']) > 0){
                                    $bookingSelect = collect($bookItemdetails['orderPo'])->where('size_wise_qty', '>', 0);
                                    $bookingPoSize = array_column($bookingSelect->toArray(), 'poSize');
                                    $bookingMerge = array();
                                    foreach ($bookingPoSize as $key => $value) {
                                        if (is_array($value)) {
                                            $bookingMerge = array_merge($bookingMerge, $value);
                                        } else {
                                            $bookingMerge[$key] = $value;
                                        }
                                    }
                                    $qty = collect($bookingMerge)->where('booking_qty', '>', 0)->sum('qty')??0;
                                    $booking_status = $qty < $bookingdetail['garments_qty']?2:1;
                                    $bookingdetail['garments_qty'] = $qty;
                                    $bookingdetail['total_booking_require_qty'] = collect($bookingMerge)->where('booking_qty', '>', 0)->sum('booking_max_qty')??0;
                                    $bookingdetail['booking_unit_price'] = collect($bookingMerge)->where('booking_qty', '>', 0)->avg('booking_unit_price')??0;
                                    $bookingdetail['total_booking_consumption'] = collect($bookingMerge)->where('booking_qty', '>', 0)->avg('booking_consumption')??0;
                                }
                            }
                            // dd($qty, $bookingdetail, $bookItemdetails);
                            $mr_booking->update([
                                'qty' => $qty,
                                'art_id' => $bookingdetail['art_id'],
                                'req_qty' => isset($bookItemdetails['total_req_qty']) ? $bookItemdetails['total_req_qty'] : (isset($bookingdetail['total_booking_require_qty']) ? $bookingdetail['total_booking_require_qty'] : 0),
                                'booking_qty' => isset($bookItemdetails['total_book_req_qty']) ? $bookItemdetails['total_book_req_qty'] : (isset($bookingdetail['total_booking_qty']) ? $bookingdetail['total_booking_qty'] : 0),
                                'booking_value' => isset($bookItemdetails['total_book_value']) ? $bookItemdetails['total_book_value'] : (isset($bookingdetail['total_booking_value']) ? $bookingdetail['total_booking_value'] : 0),
                                'booking_consumption' => isset($bookItemdetails['total_book_consum']) ? $bookItemdetails['total_book_consum'] : (isset($bookingdetail['total_booking_consumption']) ? $bookingdetail['total_booking_consumption'] : 0),
                                'booking_unit_price' => isset($bookItemdetails['total_book_unit_price']) ? $bookItemdetails['total_book_unit_price'] : (isset($bookingdetail['booking_unit_price']) ? $bookingdetail['booking_unit_price'] : 0),
                                'delivery_date' => $request->shipment_date,
                                'updated_by' => auth()->user()->id,
                                'description' => $item_description
                            ]);

                            // dd($mr_booking);
                            $id = $mr_booking->id;
                        } else {
                            $id = DB::table('mr_booking')
                                ->insertGetId([
                                    "booking_master_id" => $booking_master->id,
                                    'mr_booking_id' => $booking_master->mr_booking_id,
                                    'mr_order_bom_costing_booking_id' => $bookingdetail['id'],
                                    'mr_cat_item_id' => $bookingdetail['mr_cat_item_id'],
                                    'mr_cat_item_mcat_id' => $bookingdetail['mr_material_category_mcat_id'],
                                    'mr_material_color_id' => $bookingdetail['clr_id'],
                                    'size' => $bookingdetail['size'],
                                    'qty' => $bookItemdetails['total_garments'],
                                    'req_qty' => $bookItemdetails['total_req_qty'],
                                    'booking_qty' => $bookItemdetails['total_book_req_qty'],
                                    'booking_value' => $bookItemdetails['total_book_value'],
                                    'booking_consumption' => $bookItemdetails['total_book_consum'],
                                    'booking_unit_price' => $bookItemdetails['total_book_unit_price'],
                                    'mr_supplier_sup_id' => $request->supplier_id,
                                    'delivery_date' => $request->shipment_date,
                                    'order_id' => $bookingdetail['order_id'],
                                    'currency' => $bookingdetail['currency'],
                                    'art_id' => $bookingdetail['art_id'] ?? $bookingdetail['mr_article_id'],
                                    'created_by' => auth()->user()->id,
                                    'booking_type' => $bookingdetail['booking_type'],
                                    'description' => $item_description
                                ]);
                        }

                        // $booking_status = 1;
                        if ($bookingdetail['booking_type'] == 'po_costing') {
                            DB::table('mr_po_bom_costing_booking')->where('id', $bookingdetail['id'])->update(['booking_status' => $booking_status]);
                        } else {
                            DB::table('mr_order_bom_costing_booking')->where('id', $bookingdetail['id'])->update(['booking_status' => $booking_status]);
                        }
                        if ($bookingdetail['depends_on'] == '1') {
                            foreach ($bookItemdetails['orderPo'] as $key => $po) {
                                // if($po['qty'] > 0 && $po['booking_qty'] > 0){

                                if(isset($po['details_id']) && $po['details_id'] != ''){
                                    MrBookingDetail::where('id', $po['details_id'])
                                    ->update([
                                        "booking_master_id" => $booking_master->id,
                                        'booking_id' => $id,
                                        'po_id' => $po['po_id'],
                                        'crl_id' => $po['clr_id'],
                                        'art_id' => isset($po['art_id']) ? $po['art_id'] : null,
                                        'unit_consumption' => $po['booking_consumption'],
                                        'req_qty' => $po['booking_max_qty'],
                                        'qty' => $po['booking_qty'],
                                        'garment_qty' => $po['qty'],
                                        'price' => $po['booking_unit_price'],
                                        'description' => $item_description
                                    ]);
                                }else{
                                    MrBookingDetail::updateOrCreate([
                                        'booking_id' => $id,
                                        'crl_id' => $po['clr_id'],
                                    ], [
                                        "booking_master_id" => $booking_master->id,
                                        'booking_id' => $id,
                                        'po_id' => $po['po_id'],
                                        'crl_id' => $po['clr_id'],
                                        'art_id' => isset($po['art_id']) ? $po['art_id'] : null,
                                        'unit_consumption' => $po['booking_consumption'],
                                        'req_qty' => $po['booking_max_qty'],
                                        'qty' => $po['booking_qty'],
                                        'garment_qty' => $po['qty'],
                                        'price' => $po['booking_unit_price'],
                                        'description' => $item_description
                                    ]);
                                }
                                // }
                            }
                        } else if ($bookingdetail['depends_on'] == '2' || $bookingdetail['depends_on'] == '6') {
                            foreach ($bookItemdetails['poSize'] as $key => $po) {
                                if(isset($po['details_id']) && $po['details_id'] != ''){
                                    MrBookingDetail::where('id', $po['details_id'])
                                    ->update([
                                        "booking_master_id" => $booking_master->id,
                                        'booking_id' => $id,
                                        'po_id' => $po['po_id'],
                                        'size_id' => $po['mr_product_size_id'],
                                        'unit_consumption' => $po['booking_consumption'],
                                        'qty' => $po['booking_qty'],
                                        'garment_qty' => $po['qty'],
                                        'price' => $po['booking_unit_price'],
                                        'description' => $item_description
                                    ]);
                                }else{
                                    MrBookingDetail::updateOrCreate([
                                        'booking_id' => $id,
                                        'size_id' => $po['mr_product_size_id'],
                                    ], [
                                        "booking_master_id" => $booking_master->id,
                                        'booking_id' => $id,
                                        'po_id' => $po['po_id'],
                                        'size_id' => $po['mr_product_size_id'],
                                        'unit_consumption' => $po['booking_consumption'],
                                        'qty' => $po['booking_qty'],
                                        'garment_qty' => $po['qty'],
                                        'price' => $po['booking_unit_price'],
                                        'description' => $item_description
                                    ]);
                                }

                            }
                        } else if ($bookingdetail['depends_on'] == '3' || $bookingdetail['depends_on'] == '5') {
                            foreach ($bookItemdetails['orderPo'] as $key => $po) {
                                foreach ($po['poSize'] as $key => $value) {
                                    if($bookingdetail['depends_on'] == '5'){
                                        MrBookingDetail::updateOrCreate([
                                            'booking_id' => $id,
                                            'crl_id' => $po['clr_id'],
                                            'size_id' => $value['mr_product_size_id'],
                                            'po_id' => $value['po_id'],
                                        ], [
                                            "booking_master_id" => $booking_master->id,
                                            'size_length' => $value['size_length'],
                                            'unit_consumption' => $value['booking_consumption'],
                                            'qty' => $value['booking_qty'],
                                            'garment_qty' => $value['qty'],
                                            'price' => $value['booking_unit_price'] ?? $value['booking_price'],
                                            'description' => $item_description
                                        ]);
                                    }else{
                                        MrBookingDetail::updateOrCreate([
                                            'booking_id' => $id,
                                            'crl_id' => $po['clr_id'],
                                            'size_id' => $value['mr_product_size_id'],
                                        ], [
                                            "booking_master_id" => $booking_master->id,
                                            'booking_id' => $id,
                                            'po_id' => $value['po_id'],
                                            'size_length' => $value['size_length'],
                                            'unit_consumption' => $value['booking_consumption'],
                                            'qty' => $value['booking_qty'],
                                            'garment_qty' => $value['qty'],
                                            'price' => $value['booking_unit_price'] ?? $value['booking_price'],
                                            'description' => $item_description
                                        ]);
                                    }
                                }

                            }
                        } else if ($bookingdetail['depends_on'] == '4') {
                            foreach ($bookItemdetails['orderPo'] as $key => $po) {
                                // if($po['qty'] > 0 && $po['booking_qty'] > 0){
                                if(isset($po['details_id']) && $po['details_id'] != ''){
                                    MrBookingDetail::where('id', $po['details_id'])
                                    ->update([
                                        "booking_master_id" => $booking_master->id,
                                        'booking_id' => $id,
                                        'po_id' => $po['po_id'],
                                        'crl_id' => $po['clr_id'],
                                        'unit_consumption' => $po['booking_consumption'],
                                        'qty' => $po['booking_qty'],
                                        'garment_qty' => $po['qty'],
                                        'price' => $po['booking_unit_price'],
                                        'carton_type_id' => $po['carton_type_id']??'',
                                        'description' => $item_description
                                    ]);
                                }else{
                                    MrBookingDetail::updateOrCreate([
                                        'booking_id' => $id,
                                        'country_id' => $po['po_delivery_country_id'],
                                    ], [
                                        "booking_master_id" => $booking_master->id,
                                        'booking_id' => $id,
                                        'po_id' => $po['po_id'],
                                        'crl_id' => $po['clr_id'],
                                        'unit_consumption' => $po['booking_consumption'],
                                        'qty' => $po['booking_qty'],
                                        'garment_qty' => $po['qty'],
                                        'price' => $po['booking_unit_price'],
                                        'carton_type_id' => $po['carton_type_id']??'',
                                        'description' => $item_description
                                    ]);
                                }
                                // }

                            }
                        }
                    }
                    if (isset($bookItemdetails['orderPo'])) {
                        $po_ids = collect($bookItemdetails['orderPo'])->pluck('po_id')->all();
                        DB::table('mr_purchase_order')->whereIn('po_id', $po_ids)->update(['po_status' => 1]);
                    }
                }
            }

            $result['type'] = 'success';
            $result['url'] = url('merch/order_po_booking');
            $result['message'] = "Booking updated successfully!";
            DB::commit();
            return response()->json($result);
        } catch (\Exception $e) {
            DB::rollback();
            $result['message'] = $e->getMessage();
            return response()->json($result);
        }
    }

    public function globalUpdate(Request $request)
    {
        // dd($request->all());
        $input = $request->all();
        $result['type'] = 'error';
        DB::beginTransaction();
        try {
            $randOrder = rand(0, 10000);
            $total_require_qty = 0;
            $total_booking_qty = 0;
            $total_booking_value = 0;
            $items = ['Thread', 'Zipper', 'Hidden Zipper', 'D-CORE', 'Drawcord','Draw Cord'];
            foreach ($request->data as $bookData) {
                foreach ($bookData['orderDetails'] as $details) {
                    if (in_array($details['orderBom']['item_name'], $items)) {
                        $total_require_qty += $details['orderBom']['total_booking_require_qty'] ?? 0;
                        $total_booking_qty += $details['orderBom']['total_booking_qty'] ?? 0;
                    } else {
                        $total_booking_qty += $details['orderBom']['booking_qty'] ?? 0;
                    }

                    $total_booking_value += $details['orderBom']['total_booking_value'] ?? 0;
                }
            }

            $total_booking_qty = $request->total_booking_qty ?? $total_booking_qty;
            $total_require_qty = $request->total_booking_require_qty ?? $total_require_qty;
            $total_booking_value = $request->total_booking_value ?? $total_booking_value;

            $booking_master = MrBookingMaster::findOrFail($request->booking_master['id']);
            if ($booking_master) {
                $booking_master->update([
                    'delivery_date' => $request->shipment_date,
                    'mr_team_id' => null,
                    'remarks' => $request->remarks ?? '',
                    'total_booking_qty' => $total_booking_qty,
                    'total_booking_value' => $total_booking_value,
                    'zipper_uom' => $request->zipper_uom ?? '',
                    'updated_by' => auth()->id(),
                    'booking_status' => $total_require_qty <= $total_booking_qty ? 1 : 2,
                    'notify_unit_id' => isset($input['notify_unit_id']) ? $input['notify_unit_id'] : null
                ]);
            }
            $threadStockBooking = DB::table('mr_booking_details as bd')
            ->join('mbm_store_inventory.stock_bookings as sb',function($join){
                $join->on('sb.subject_id','=','bd.id')->where('sb.subject_type','App\Models\Merch\MrBookingDetail');
            })
            ->join('mr_booking as mb','bd.booking_id','mb.id')
            ->join('mr_booking_masters as bm','mb.mr_booking_id','bm.mr_booking_id')
            ->where('bm.id',$request->booking_master['id'])
            ->selectRaw("sb.id,sb.st_stock_id,sb.booking_qty,sb.sinv_id")
            ->get();
            if(!$threadStockBooking->isEmpty()){
                $stockData =  $threadStockBooking->groupBy('st_stock_id')->map(function($q,$stock_id){
                    return (Object)[
                        'stock_id' => $stock_id,
                        'booking_qty' => $q->sum('booking_qty'),
                        'inventories' => $q
                    ];
                })->values();
                if(count($stockData) > 0)
                {
                    foreach ($stockData as $stData) {
                        $stockReUpdate = StStocks::where('id', $stData->stock_id)->lockForUpdate()->firstOrFail();
                        $stockReUpdate->stock = $stockReUpdate->stock+$stData->booking_qty;
                        $stockReUpdate->booking_qty = $stockReUpdate->booking_qty-$stData->booking_qty;
                        $stockReUpdate->save();
                        foreach ($stData->inventories as $inv) {
                            $stInventoryReUpdate = StInventory::where('id', $inv->sinv_id)->lockForUpdate()->firstOrFail();
                            $stInventoryReUpdate->stock_qty = $stInventoryReUpdate->stock_qty+$inv->booking_qty;
                            $stInventoryReUpdate->booking_qty = $stInventoryReUpdate->booking_qty-$inv->booking_qty;
                            $stInventoryReUpdate->save();
                        }
                    
                    }
                    StockBooking::whereIn('id',collect($threadStockBooking)->pluck('id')->all())->delete();
                }
            }
            foreach ($request->data as $bookingdetails) {

                $item_description = $request->description;

                foreach ($bookingdetails['orderDetails'] as $bookItemdetails) {
                    $id = '';
                    $zipper_std_data = (object)[];
                    if ($request->buyer_id == 68 && ($bookItemdetails['orderBom']['item_name'] == 'Zipper' || $bookItemdetails['orderBom']['item_name'] == 'Hidden Zipper' || $bookItemdetails['orderBom']['item_name'] == 'Drawcord')) {
                        $zipper_std_data->standard_size = $bookingdetails['standard_size'] ?? '';
                        $zipper_std_data->standard_price = $bookingdetails['standard_price'] ?? '';
                        $zipper_std_data->increase_price = $bookingdetails['increase_price'] ?? '';
                    }
                    $bookingdetail = $bookItemdetails['orderBom'];

                    $order_booking_qty = 0;
                    if (in_array($bookingdetail['item_name'], $items)) {
                        $order_booking_qty += $bookingdetail['total_booking_qty'] ?? 0;
                        if ($bookingdetail['item_name'] == 'Zipper' || $bookingdetail['item_name'] == 'Hidden Zipper') {
                            $booking_unit_price = $bookingdetail['booking_unit_price'];
                        } else {
                            $booking_unit_price = $bookingdetail['total_booking_price'];
                        }
                    } else {
                        $order_booking_qty += $bookingdetail['booking_qty'] ?? 0;
                        $booking_unit_price = $bookingdetail['precost_unit_price'];
                    }
                    $mr_booking = MrBooking::findOrFail($bookingdetail['booking_id']);
                    if ($mr_booking) {

                        $mr_booking->update([
                            "booking_master_id" => $booking_master->id,
                            'size' => $bookingdetail['size'],
                            'qty' => $mr_booking->booking_status == 4 ? $mr_booking->qty : $bookingdetail['garments_qty'],
                            'req_qty' => $bookingdetail['total_booking_require_qty'],
                            'booking_qty' => $order_booking_qty,
                            'booking_value' => $bookingdetail['total_booking_value'],
                            'uom' => $bookingdetails['uom_measurement_id'] ?? null,
                            // 'booking_consumption' => $bookingdetail['total_booking_consumption'],
                            // 'booking_unit_price' => $bookingdetail['item_name'] != 'Thread' ? $bookingdetail['booking_unit_price'] : $bookingdetail['total_booking_price'],
                            'booking_consumption' => !in_array($bookingdetail['item_name'], $items) ? $bookingdetail['unit_consumption'] : $bookingdetail['total_booking_consumption'],
                            'booking_unit_price' => $booking_unit_price,
                            'delivery_date' => $request->shipment_date,
                            'updated_by' => auth()->id(),
                            'description' => $item_description,
                            'booking_status' => $mr_booking->booking_status == 4 ? 4 : ($bookingdetail['total_booking_require_qty'] <= $order_booking_qty ? 1 : 2),
                            'zipper_std_data' => json_encode($zipper_std_data)
                        ]);
                        $id = $mr_booking->id;
                    }

                    $booking_details = DB::table('mr_booking_details')->where('booking_id', $id)->get();
                    $old_details_id = [];
                    if (!$booking_details->isEmpty()) {
                        $old_details_id = collect($booking_details)->pluck('id')->all();
                    }
                    // dd($old_details_id);

                    if ($bookingdetail['item_name'] == 'Zipper' || $bookingdetail['item_name'] == 'Zipper' || $bookingdetail['item_name'] == 'Drawcord') {
                        $booking_status = 2;
                        if ($bookingdetail['total_booking_require_qty'] == $order_booking_qty) {
                            $booking_status = 1;
                        }
                        $booking_status = $mr_booking->booking_status == 4 ? 4 : $booking_status;
                        if ($bookingdetail['booking_type'] == 'po_costing') {
                            DB::table('mr_po_bom_costing_booking')->where('id', $bookingdetail['id'])->update(['booking_status' => $booking_status]);
                        } else {
                            DB::table('mr_order_bom_costing_booking')->where('id', $bookingdetail['id'])->update(['booking_status' => $booking_status]);
                        }
                    }

                    if ($bookingdetail['item_name'] == 'Thread' || $bookingdetail['item_name'] == 'D-CORE') {
                        if ($bookingdetail['booking_type'] == 'po_costing') {
                            DB::table('mr_po_bom_costing_booking')->where('id', $bookingdetail['id'])->update(['booking_status' => 1]);
                        } else {
                            DB::table('mr_order_bom_costing_booking')->where('id', $bookingdetail['id'])->update(['booking_status' => 1]);
                        }
                        $updated_details_id = [];
                        foreach ($bookItemdetails['orderPo'] as $key => $po) {
                            if ($po['checked'] == true) {
                                if($booking_master->library_type == 1)
                                {
                                    foreach ($po['shades'] as $key => $shade) {
                                        if (!empty($shade['shade_id'])) {
                                            // $texes = collect($shade['tex'])->where('price','>',0)->where('req_qty','>',0);
                                            $texes = collect($shade['tex'])->filter(function ($item) {
                                                return $item['req_qty'] > 0 || $item['stock_booking_qty'] > 0;
                                            });
                                            foreach ($texes as $key => $value) {
                                                if (!empty($value['req_qty']) || $value['stock_booking_qty'] > 0) {
                                                    if (isset($value['details_id']) && !empty($value['details_id'])) {
                                                        $updated_details_id[] = $value['details_id'];
                                                        $bookingDetails = MrBookingDetail::findOrFail($value['details_id']);

                                                        $stockData = [];
                                                        if($value['stock_booking_qty'] > 0)
                                                        {
                                                            $stockBookingQty = $value['stock_booking_qty'];

                                                            $store_stock_data = DB::table('mbm_store_inventory.st_stocks as ss')
                                                             ->join('mbm_store_inventory.st_inventory as si',function($join){
                                                                $join->on('ss.order_id','=','si.order_id')
                                                                ->on('ss.shade_id','=','si.shade_id')
                                                                ->on('ss.tex_id','=','si.tex_id')
                                                                ->on('ss.thread_brand','=','si.thread_brand')
                                                                ->where('si.remaining_qty','>',0);
                                                            })
                                                            ->join('mr_order_entry as o','ss.order_id','o.order_id')
                                                            ->whereIn('ss.id',collect($value['stock_data'])->pluck('id')->all())
                                                            ->where('ss.stock','>',0)
                                                            ->selectRaw("ss.id,ss.stock,ss.booking_qty,o.order_code,si.id as sinv_id,si.remaining_qty")
                                                            ->get()->groupBy('id')->map(function($q){
                                                                $stock = $q->first();
                                                                return (Object)[
                                                                    'id' => $stock->id,
                                                                    'stock' => $stock->stock,
                                                                    'booking_qty' => $stock->booking_qty,
                                                                    'inventories' => $q->map(function($s){
                                                                        return (Object)[
                                                                            'sinv_id' => $s->sinv_id,
                                                                            'remaining_qty' => $s->remaining_qty
                                                                        ];
                                                                    })->values()
                                                                ];
                                                            })->values();
                                                          
                                                            $totalStock = $store_stock_data->sum('stock');

                                                            if ($stockBookingQty > $totalStock) {
                                                                 DB::rollback();
                                                                $result['message'] = $value['tex_name']." booking quantity ($stockBookingQty) is greater than available stock ($totalStock).";
                                                                return response()->json($result);
                                                            }
                                                            foreach ($store_stock_data as $row) {
                                                                if ($stockBookingQty <= 0) break;

                                                                // allocate qty at stock level
                                                                $allocate = min($stockBookingQty, $row->stock);

                                                                // distribute this allocation among inventories
                                                                $invAllocations = [];
                                                                $remainingAlloc = $allocate;

                                                                foreach ($row->inventories as $inv) {
                                                                    if ($remainingAlloc <= 0) break;

                                                                    $invAllocate = min($remainingAlloc, $inv->remaining_qty);
                                                                    $invAllocations[] = [
                                                                        'sinv_id'        => $inv->sinv_id,
                                                                        'allocated_qty'  => $invAllocate,
                                                                    ];

                                                                    $remainingAlloc -= $invAllocate;
                                                                }

                                                                $stockData[] = [
                                                                    'stock_id'    => $row->id,
                                                                    'allocated'   => $allocate,
                                                                    'inventories' => $invAllocations,
                                                                ];

                                                                $stockBookingQty -= $allocate;
                                                            }
                                                        }

                                                        $bookingDetails->update([
                                                            "booking_master_id" => $booking_master->id,
                                                            'booking_id' => $id,
                                                            'po_id' => $po['po_id'],
                                                            'crl_id' => $po['clr_id'],
                                                            'shade_id' => $shade['shade_id'],
                                                            'unit_consumption' => $value['unit_consumption'],
                                                            'tex_id' => $value['id'],
                                                            'brand' => $value['brand'],
                                                            'size_length' => $value['length'],
                                                            'qty' => $value['req_qty'],
                                                            'garment_qty' => $po['qty'],
                                                            'price' => $value['price'],
                                                            'remarks' => $shade['remarks'],
                                                            'description' => $item_description,
                                                            'stock_data' => json_encode($stockData),
                                                            'stock_booking_qty' => $value['stock_booking_qty'],
                                                        ]);

                                                         if(count($stockData) > 0)
                                                        {
                                                            foreach ($stockData as $stData) {
                                                                if($stData['allocated'] > 0)
                                                                {
                                                                    $stockUpdate = StStocks::where('id', $stData['stock_id'])->lockForUpdate()->firstOrFail();
                                                                    if($stockUpdate)
                                                                    {
                                                                        if($stockUpdate->stock >= $stData['allocated'])
                                                                        {
                                                                            $stockUpdate->stock = $stockUpdate->stock - $stData['allocated'];
                                                                            $stockUpdate->booking_qty = ($stockUpdate->booking_qty??0) + $stData['allocated'];
                                                                            $stockUpdate->save();
                                                                        }else{
                                                                            DB::rollback();
                                                                            $result['message'] = $value['tex_name']." booking quantity (".$stData['allocated'].") is greater than available stock (".$stockUpdate->stock.").";
                                                                            return response()->json($result);
                                                                        }
                                                                        
                                                                    }
                                                                }
                                                                foreach ($stData['inventories'] as $key => $inv) {
                                                                    if($inv['allocated_qty'] > 0)
                                                                    {
                                                                        StockBooking::create([
                                                                            'st_stock_id' => $stData['stock_id'],
                                                                            'sinv_id' => $inv['sinv_id'],
                                                                             'order_id' => $bookingdetail['order_id'],
                                                                            'bom_id' => $bookingdetail['id'],
                                                                            'booking_type' => $bookingdetail['booking_type'],
                                                                            'subject_id' => $bookingDetails->id,
                                                                            'subject_type' => MrBookingDetail::class,
                                                                            'booking_qty' => $inv['allocated_qty'],
                                                                            'created_by' => auth()->user()->id
                                                                        ]);
                                                                        
                                                                        $stInventoryUpdate = StInventory::where('id', $inv['sinv_id'])->lockForUpdate()->firstOrFail();
                                                                        if($stInventoryUpdate)
                                                                        {
                                                                            $stInventoryUpdate->remaining_qty = $stInventoryUpdate->remaining_qty - $inv['allocated_qty'];
                                                                            $stInventoryUpdate->booking_qty = ($stInventoryUpdate->booking_qty??0) + $inv['allocated_qty'];
                                                                            $stInventoryUpdate->save();
                                                                        }
                                                                    }
                                                                }
                                                                
                                                            }

                                                        }

                                                        // if(count($stockData) > 0)
                                                        // {
                                                        //     foreach ($stockData as $stData) {
                                                        //         // StockBooking::where(['subject_id' => $bookingDetails->id,
                                                        //         // 'subject_type' => 'App\Models\Merch\MrBookingDetail',
                                                        //         // 'st_stock_id' => $stData['id']])->updateOrCreate([
                                                        //         //     'order_id' => $bookingdetail['order_id'],
                                                        //         //     'bom_id' => $bookingdetail['id'],
                                                        //         //     'booking_type' => $bookingdetail['booking_type'],
                                                        //         //     'booking_qty' => $stData['booking_qty'],
                                                        //         //     'created_by' => auth()->user()->id
                                                        //         // ]);
                                                        //         $stockBookingUpdate =  StockBooking::where(['subject_id' => $bookingDetails->id,
                                                        //         'subject_type' => 'App\Models\Merch\MrBookingDetail',
                                                        //         'st_stock_id' => $stData['id']])->first();
                                                        //         if($stockBookingUpdate)
                                                        //         {
                                                        //             $stockBookingUpdate->update([
                                                        //                 'order_id' => $bookingdetail['order_id'],
                                                        //                 'bom_id' => $bookingdetail['id'],
                                                        //                 'booking_type' => $bookingdetail['booking_type'],
                                                        //                 'booking_qty' => $stData['booking_qty'],
                                                        //                 'updated_by' => auth()->user()->id
                                                        //             ]);
                                                        //         }else{

                                                        //             StockBooking::create([
                                                        //                 'st_stock_id' => $stData['id'],
                                                        //                 'sinv_id' => $stData['sinv_id'],
                                                        //                 'order_id' => $bookingdetail['order_id'],
                                                        //                 'bom_id' => $bookingdetail['id'],
                                                        //                 'booking_type' => $bookingdetail['booking_type'],
                                                        //                 'subject_id' => $bookingDetails->id,
                                                        //                 'subject_type' => 'App\Models\Merch\MrBookingDetail',
                                                        //                 'booking_qty' => $stData['booking_qty'],
                                                        //                 'created_by' => auth()->user()->id
                                                        //             ]);
                                                        //         }

                                                        //         $stockUpdate = StStocks::where('id', $stData['id'])->lockForUpdate()->firstOrFail();
                                                        //         if($stockUpdate)
                                                        //         {
                                                        //             if($stockUpdate->stock - $stData['booking_qty'] >= 0)
                                                        //             {
                                                        //                 $stockUpdate->stock = $stockUpdate->stock - $stData['booking_qty'];
                                                        //                 $stockUpdate->booking_qty = ($stockUpdate->booking_qty??0) + $stData['booking_qty'];
                                                        //                 $stockUpdate->save();
                                                        //             }else{
                                                        //                 $result['message'] = "The total available stock quantity for ".$value['tex_name']." is less than the requested stock booking quantity";
                                                        //                 DB::rollback();
                                                        //                 return response()->json($result);
                                                        //             }
                                                        //         }
                                                        //         $stInventoryUpdate = StInventory::where('id', $stData['sinv_id'])->lockForUpdate()->firstOrFail();
                                                        //         if($stInventoryUpdate)
                                                        //         {
                                                        //             if($stInventoryUpdate->remaining_qty - $stData['booking_qty'] >= 0)
                                                        //             {
                                                        //                 $stInventoryUpdate->remaining_qty = $stInventoryUpdate->remaining_qty - $stData['booking_qty'];
                                                        //                 $stInventoryUpdate->booking_qty = ($stInventoryUpdate->booking_qty??0) + $stData['booking_qty'];
                                                        //                 $stInventoryUpdate->save();
                                                        //             }else{
                                                        //                 $result['message'] = "The total available stock quantity for ".$value['tex_name']." is less than the requested stock booking quantity";
                                                        //                 DB::rollback();
                                                        //                 return response()->json($result);
                                                        //             }

                                                        //         }
                                                        //     }

                                                        // }
                                                    } else {
                                                         $stockData = [];
                                                        if($value['stock_booking_qty'] > 0)
                                                        {
                                                            $stockBookingQty = $value['stock_booking_qty'];

                                                            $store_stock_data = DB::table('mbm_store_inventory.st_stocks as ss')
                                                             ->join('mbm_store_inventory.st_inventory as si',function($join){
                                                                $join->on('ss.order_id','=','si.order_id')
                                                                ->on('ss.shade_id','=','si.shade_id')
                                                                ->on('ss.tex_id','=','si.tex_id')
                                                                ->on('ss.thread_brand','=','si.thread_brand')
                                                                ->where('si.remaining_qty','>',0);
                                                            })
                                                            ->join('mr_order_entry as o','ss.order_id','o.order_id')
                                                            ->whereIn('ss.id',collect($value['stock_data'])->pluck('id')->all())
                                                            ->where('ss.stock','>',0)
                                                            ->selectRaw("ss.id,ss.stock,ss.booking_qty,o.order_code,si.id as sinv_id,si.remaining_qty")
                                                            ->get()->groupBy('id')->map(function($q){
                                                                $stock = $q->first();
                                                                return (Object)[
                                                                    'id' => $stock->id,
                                                                    'stock' => $stock->stock,
                                                                    'booking_qty' => $stock->booking_qty,
                                                                    'inventories' => $q->map(function($s){
                                                                        return (Object)[
                                                                            'sinv_id' => $s->sinv_id,
                                                                            'remaining_qty' => $s->remaining_qty
                                                                        ];
                                                                    })->values()
                                                                ];
                                                            })->values();
                                                          
                                                            $totalStock = $store_stock_data->sum('stock');

                                                            if ($stockBookingQty > $totalStock) {
                                                                 DB::rollback();
                                                                $result['message'] = $value['tex_name']." booking quantity ($stockBookingQty) is greater than available stock ($totalStock).";
                                                                return response()->json($result);
                                                            }
                                                            foreach ($store_stock_data as $row) {
                                                                if ($stockBookingQty <= 0) break;

                                                                // allocate qty at stock level
                                                                $allocate = min($stockBookingQty, $row->stock);

                                                                // distribute this allocation among inventories
                                                                $invAllocations = [];
                                                                $remainingAlloc = $allocate;

                                                                foreach ($row->inventories as $inv) {
                                                                    if ($remainingAlloc <= 0) break;

                                                                    $invAllocate = min($remainingAlloc, $inv->stock_qty);
                                                                    $invAllocations[] = [
                                                                        'sinv_id'        => $inv->sinv_id,
                                                                        'allocated_qty'  => $invAllocate,
                                                                    ];

                                                                    $remainingAlloc -= $invAllocate;
                                                                }

                                                                $stockData[] = [
                                                                    'stock_id'    => $row->id,
                                                                    'allocated'   => $allocate,
                                                                    'inventories' => $invAllocations,
                                                                ];

                                                                $stockBookingQty -= $allocate;
                                                            }
                                                        }
                                                        $bookingDetails = MrBookingDetail::create([
                                                            "booking_master_id" => $booking_master->id,
                                                            'booking_id' => $id,
                                                            'po_id' => $po['po_id'],
                                                            'crl_id' => $po['clr_id'],
                                                            'shade_id' => $shade['shade_id'],
                                                            'unit_consumption' => $value['unit_consumption'],
                                                            'tex_id' => $value['id'],
                                                            'brand' => $value['brand'],
                                                            'qty' => $value['req_qty'],
                                                            'garment_qty' => $po['qty'],
                                                            'price' => $value['price'],
                                                            'remarks' => $shade['remarks'],
                                                            'description' => $item_description,
                                                           'stock_data' => json_encode($stockData),
                                                            'stock_booking_qty' => $value['stock_booking_qty'],
                                                        ]);
                                                         if(count($stockData) > 0)
                                                        {
                                                            foreach ($stockData as $stData) {
                                                                if($stData['allocated'] > 0)
                                                                {
                                                                    $stockUpdate = StStocks::where('id', $stData['stock_id'])->lockForUpdate()->firstOrFail();
                                                                    if($stockUpdate)
                                                                    {
                                                                        if($stockUpdate->stock >= $stData['allocated'])
                                                                        {
                                                                            $stockUpdate->stock = $stockUpdate->stock - $stData['allocated'];
                                                                            $stockUpdate->booking_qty = ($stockUpdate->booking_qty??0) + $stData['allocated'];
                                                                            $stockUpdate->save();
                                                                        }else{
                                                                            DB::rollback();
                                                                            $result['message'] = $value['tex_name']." booking quantity (".$stData['allocated'].") is greater than available stock (".$stockUpdate->stock.").";
                                                                            return response()->json($result);
                                                                        }
                                                                        
                                                                    }
                                                                }
                                                                foreach ($stData['inventories'] as $key => $inv) {
                                                                    if($inv['allocated_qty'] > 0)
                                                                    {
                                                                        StockBooking::create([
                                                                            'st_stock_id' => $stData['stock_id'],
                                                                            'sinv_id' => $inv['sinv_id'],
                                                                            'order_id' => $bookingdetail['order_id'],
                                                                            'bom_id' => $bookingdetail['id'],
                                                                            'booking_type' => $bookingdetail['booking_type'],
                                                                            'subject_id' => $booking_details->id,
                                                                            'subject_type' => MrBookingDetail::class,
                                                                            'booking_qty' => $inv['allocated_qty'],
                                                                            'created_by' => auth()->user()->id
                                                                        ]);
                                                                        
                                                                        $stInventoryUpdate = StInventory::where('id', $inv['sinv_id'])->lockForUpdate()->firstOrFail();
                                                                        if($stInventoryUpdate)
                                                                        {
                                                                            $stInventoryUpdate->stock_qty = $stInventoryUpdate->stock_qty - $inv['allocated_qty'];
                                                                            $stInventoryUpdate->booking_qty = ($stInventoryUpdate->booking_qty??0) + $inv['allocated_qty'];
                                                                            $stInventoryUpdate->save();
                                                                        }
                                                                    }
                                                                }
                                                                
                                                            }

                                                        }
                                                        // if(count($stockData) > 0)
                                                        // {
                                                        //     foreach ($stockData as $stData) {
                                                        //         StockBooking::create([
                                                        //             'st_stock_id' => $stData['id'],
                                                        //             'order_id' => $bookingdetail['order_id'],
                                                        //             'bom_id' => $bookingdetail['id'],
                                                        //             'booking_type' => $bookingdetail['booking_type'],
                                                        //             'subject_id' => $booking_details->id,
                                                        //             'subject_type' => 'App\Models\Merch\MrBookingDetail',
                                                        //             'booking_qty' => $stData['booking_qty'],
                                                        //             'created_by' => auth()->user()->id
                                                        //         ]);

                                                        //         $stockUpdate = StStocks::where('id', $stData['id'])->lockForUpdate()->firstOrFail();
                                                        //         if($stockUpdate)
                                                        //         {
                                                        //             if($stockUpdate->stock - $stData['booking_qty'] >= 0)
                                                        //             {
                                                        //                 $stockUpdate->stock = $stockUpdate->stock - $stData['booking_qty'];
                                                        //                 $stockUpdate->booking_qty = ($stockUpdate->booking_qty??0) + $stData['booking_qty'];
                                                        //                 $stockUpdate->save();
                                                        //             }else{
                                                        //                 $result['message'] = "The total available stock quantity for ".$value['tex_name']." is less than the requested stock booking quantity";
                                                        //                 DB::rollback();
                                                        //                 return response()->json($result);
                                                        //             }
                                                        //         }
                                                        //     }

                                                        // }
                                                    }
                                                }

                                            }
                                        }
                                    }
                                }elseif($booking_master->library_type == 2){
                                    foreach ($po['texes'] as $key => $value) {
                                        if (isset($value['details_id']) && !empty($value['details_id'])) {
                                            $updated_details_id[] = $value['details_id'];
                                            MrBookingDetail::findOrFail($value['details_id'])->update([
                                                "booking_master_id" => $booking_master->id,
                                                'booking_id' => $id,
                                                'po_id' => $po['po_id'],
                                                'crl_id' => $po['clr_id'],
                                                'shade_id' => $value['shade_id'],
                                                'unit_consumption' => $value['unit_consumption'],
                                                'tex_id' => $value['tex_id'],
                                                'brand' => $value['brand'],
                                                'size_length' => $value['length'],
                                                'qty' => $value['req_qty'],
                                                'garment_qty' => $po['qty'],
                                                'price' => $value['price'],
                                                'remarks' => $value['remarks'],
                                                'description' => $item_description
                                            ]);
                                        } else {
                                            if (!empty($value['unit_consumption']) && !empty($value['price']) && !empty($value['req_qty'])) {
                                                MrBookingDetail::create([
                                                    "booking_master_id" => $booking_master->id,
                                                    'booking_id' => $id,
                                                    'po_id' => $po['po_id'],
                                                    'crl_id' => $po['clr_id'],
                                                    'shade_id' => $value['shade_id'],
                                                    'unit_consumption' => $value['unit_consumption'],
                                                    'tex_id' => $value['tex_id'],
                                                    'brand' => $value['brand'],
                                                    'size_length' => $value['length'],
                                                    'qty' => $value['req_qty'],
                                                    'garment_qty' => $po['qty'],
                                                    'price' => $value['price'],
                                                    'remarks' => $value['remarks'],
                                                    'description' => $item_description
                                                ]);
                                            }
                                        }
                                    }
                                }else{
                                    foreach ($po['shades'] as $key => $shade) {
                                        if (!empty($shade['shade_id'])) {
                                            $texes = collect($shade['texes'])->filter(function ($item) {
                                                return $item['req_qty'] > 0 || $item['stock_booking_qty'] > 0;
                                            });
                                            foreach ($texes as $key => $value) {
                                                if (!empty($value['req_qty']) || $value['stock_booking_qty'] > 0) {
                                                    if (isset($value['details_id']) && !empty($value['details_id'])) {
                                                        $updated_details_id[] = $value['details_id'];
                                                        $bookingDetails = MrBookingDetail::findOrFail($value['details_id']);

                                                        $tex_stock_booking = StockBooking::where([
                                                            'subject_id' => $value['details_id'],
                                                            'subject_type' => 'App\Models\Merch\MrBookingDetail'
                                                        ])->first();
                                                        $poids[] = $po['po_id'];
                                                        $stockData = [];
                                                        if(isset($value['stock_data']) && count($value['stock_data']) > 0 && $value['stock_booking_qty'] > 0)
                                                        {
                                                            $stockBookingQty = $value['stock_booking_qty'];
                                                            $store_stock_data = DB::table('mbm_store_inventory.st_stocks as ss')
                                                            ->join('mr_order_entry as o','ss.order_id','o.order_id')
                                                            ->whereIn('ss.id',collect($value['stock_data'])->pluck('id')->all())->where('ss.stock','>',0)
                                                            ->select('ss.id','ss.stock','ss.booking_qty','o.order_code')
                                                            ->get()
                                                            ->map(function ($item) {
                                                                return (array) $item;  // Convert each object to an associative array
                                                            })
                                                            ->toArray();

                                                            if(count($store_stock_data) > 0)
                                                            {
                                                                foreach ($store_stock_data as $key => $stock) {
                                                                    $stock['stock'] = $tex_stock_booking->st_stock_id == $stock['id'] ? ($stock['stock']+$tex_stock_booking->booking_qty) : $stock['stock'];
                                                                    if($stockBookingQty > 0)
                                                                    {
                                                                        if($stockBookingQty > $stock['stock'])
                                                                        {
                                                                            $stockBookingQty = $stockBookingQty - $stock['stock'];
                                                                            $stock['booking_qty'] = $stockBookingQty - $stock['stock'];
                                                                        }else{
                                                                            $stock['booking_qty'] = $stockBookingQty;
                                                                            $stockBookingQty = 0;
                                                                        }
                                                                        $stockData[] = $stock;
                                                                    }
                                                                }
                                                            }else{
                                                                DB::rollback();
                                                                $result['message'] = 'Stock qty not available!';
                                                                return response()->json($result);
                                                            }
                                                        }
                                                        $bookingDetails->update([
                                                            "booking_master_id" => $booking_master->id,
                                                            'shade_id' => $shade['shade_id'],
                                                            'unit_consumption' => $value['unit_consumption'],
                                                            'tex_id' => $value['tex_id'],
                                                            'brand' => $value['brand'],
                                                            'size_length' => $value['length'],
                                                            'qty' => $value['req_qty'],
                                                            'req_qty' => $value['booking_req_qty'],
                                                            'garment_qty' => $po['qty'],
                                                            'price' => $value['price'],
                                                            'remarks' => $value['remarks'],
                                                            'extra_qty' => $value['extra_qty'],
                                                            'percentage' => $value['percentage'],
                                                            'value' => $value['total_value'],
                                                            'stitch_position' => $value['stitch_position'],
                                                            'description' => $item_description,
                                                            'stock_data' => json_encode($stockData),
                                                            'stock_booking_qty' => $value['stock_booking_qty'],
                                                        ]);
                                                        if(count($stockData) > 0)
                                                        {

                                                            foreach ($stockData as $stData) {
                                                               $stockBookingUpdate =  StockBooking::where(['subject_id' => $bookingDetails->id,
                                                                'subject_type' => 'App\Models\Merch\MrBookingDetail',
                                                                'st_stock_id' => $stData['id']])->first();
                                                                if($stockBookingUpdate)
                                                                {
                                                                    $stockBookingUpdate->update([
                                                                        'order_id' => $bookingdetail['order_id'],
                                                                        'bom_id' => $bookingdetail['id'],
                                                                        'booking_type' => $bookingdetail['booking_type'],
                                                                        'booking_qty' => $stData['booking_qty'],
                                                                        'updated_by' => auth()->user()->id
                                                                    ]);
                                                                }else{
                                                                    StockBooking::create([
                                                                        'st_stock_id' => $stData['id'],
                                                                        'order_id' => $bookingdetail['order_id'],
                                                                        'bom_id' => $bookingdetail['id'],
                                                                        'booking_type' => $bookingdetail['booking_type'],
                                                                        'subject_id' => $booking_details->id,
                                                                        'subject_type' => 'App\Models\Merch\MrBookingDetail',
                                                                        'booking_qty' => $stData['booking_qty'],
                                                                        'created_by' => auth()->user()->id
                                                                    ]);
                                                                }


                                                                $stockUpdate = StStocks::findOrFail($stData['id']);
                                                                if($stockUpdate)
                                                                {
                                                                    $stockUpdate->stock = $stData['stock'] - $stData['booking_qty'];
                                                                    $old_booking_qty = $tex_stock_booking->st_stock_id == $stock['id'] ? $tex_stock_booking->booking_qty : 0;
                                                                    $stockUpdate->booking_qty = (($stockUpdate->booking_qty??0)-$old_booking_qty) + $stData['booking_qty'];
                                                                    $stockUpdate->save();
                                                                }
                                                            }

                                                        }
                                                    }else{
                                                        $poids[] = $po['po_id'];
                                                        $stockData = [];
                                                        if(isset($value['stock_data']) && count($value['stock_data']) > 0 && $value['stock_booking_qty'] > 0)
                                                        {
                                                            $stockBookingQty = $value['stock_booking_qty'];
                                                            $store_stock_data = DB::table('mbm_store_inventory.st_stocks as ss')
                                                            ->join('mr_order_entry as o','ss.order_id','o.order_id')
                                                            ->whereIn('ss.id',collect($value['stock_data'])->pluck('id')->all())->where('ss.stock','>',0)
                                                            ->select('ss.id','ss.stock','ss.booking_qty','o.order_code')
                                                            ->get()
                                                            ->map(function ($item) {
                                                                return (array) $item;  // Convert each object to an associative array
                                                            })
                                                            ->toArray();

                                                            if(count($store_stock_data) > 0)
                                                            {
                                                                foreach ($store_stock_data as $key => $stock) {
                                                                    if($stockBookingQty > 0)
                                                                    {
                                                                        if($stockBookingQty > $stock['stock'])
                                                                        {
                                                                            $stockBookingQty = $stockBookingQty - $stock['stock'];
                                                                            $stock['booking_qty'] = $stockBookingQty - $stock['stock'];
                                                                        }else{
                                                                            $stock['booking_qty'] = $stockBookingQty;
                                                                            $stockBookingQty = 0;
                                                                        }
                                                                        $stockData[] = $stock;
                                                                    }
                                                                }
                                                            }else{
                                                                DB::rollback();
                                                                $result['message'] = 'Stock qty not available!';
                                                                return response()->json($result);
                                                            }
                                                        }
                                                        $booking_details = MrBookingDetail::create([
                                                            "booking_master_id" => $booking_master->id,
                                                            'booking_id' => $id,
                                                            'po_id' => $po['po_id'],
                                                            'crl_id' => $po['clr_id'],
                                                            'shade_id' => $shade['shade_id'],
                                                            'unit_consumption' => $value['unit_consumption'],
                                                            'tex_id' => $value['tex_id'],
                                                            'brand' => $value['brand'],
                                                            'size_length' => $value['length'],
                                                            'qty' => $value['req_qty'],
                                                            'req_qty' => $value['booking_req_qty'],
                                                            'garment_qty' => $po['qty'],
                                                            'price' => $value['price'],
                                                            'remarks' => $value['remarks'],
                                                            'extra_qty' => $value['extra_qty'],
                                                            'percentage' => $value['percentage'],
                                                            'value' => $value['total_value'],
                                                            'stitch_position' => $value['stitch_position'],
                                                            'description' => $item_description,
                                                            'stock_data' => json_encode($stockData),
                                                            'stock_booking_qty' => $value['stock_booking_qty'],
                                                        ]);
                                                        if(count($stockData) > 0)
                                                        {
                                                            foreach ($stockData as $stData) {
                                                                StockBooking::create([
                                                                    'st_stock_id' => $stData['id'],
                                                                    'order_id' => $bookingdetail['order_id'],
                                                                    'bom_id' => $bookingdetail['id'],
                                                                    'booking_type' => $bookingdetail['booking_type'],
                                                                    'subject_id' => $booking_details->id,
                                                                    'subject_type' => 'App\Models\Merch\MrBookingDetail',
                                                                    'booking_qty' => $stData['booking_qty'],
                                                                    'created_by' => auth()->user()->id
                                                                ]);

                                                                $stockUpdate = StStocks::findOrFail($stData['id']);
                                                                if($stockUpdate)
                                                                {
                                                                    $stockUpdate->stock = $stockUpdate->stock - $stData['booking_qty'];
                                                                    $stockUpdate->booking_qty = ($stockUpdate->booking_qty??0) + $stData['booking_qty'];
                                                                    $stockUpdate->update();
                                                                }
                                                            }

                                                        }
                                                    }

                                                }
                                            }
                                        }

                                    }
                                }
                            }

                        }
                        $remove_details_id = array_diff($old_details_id, $updated_details_id);
                        if (count($remove_details_id) > 0) {
                            $stockBookings = StockBooking::whereIn('subject_id',$remove_details_id)->where('subject_type','App\Models\Merch\MrBookingDetail')->get();
                            foreach ($stockBookings as $key => $value) {
                                $stockUpdate = StStocks::findOrFail($value->st_stock_id);
                                if($stockUpdate)
                                {
                                    $stockUpdate->stock = $stockUpdate->stock + $value->booking_qty;
                                    $stockUpdate->booking_qty = $stockUpdate->booking_qty - $value->booking_qty;
                                    $stockUpdate->update();
                                }
                            }
                            StockBooking::whereIn('id',collect($stockBookings)->pluck('id')->all())->delete();
                            MrBookingDetail::whereIn('id', $remove_details_id)->delete();
                        }
                    } else if ($bookingdetail['depends_on'] == '3') {
                        $updated_details_id = [];
                        foreach ($bookItemdetails['orderPo'] as $key => $po) {

                            if ($bookingdetail['item_name'] == 'Zipper' || $bookingdetail['item_name'] == 'Hidden Zipper' || $bookingdetail['item_name'] == 'Drawcord') {

                                foreach ($po['poSize'] as $key => $value) {

                                    if (!empty($value['size_length']) && !empty($value['unit_consumption']) && !empty($value['booking_price'])) {

                                        if (!empty($value['id'])) {
                                            DB::table('mr_booking_size_details')->where('id', $value['id'])
                                                ->update([
                                                    "booking_master_id" => $booking_master->id,
                                                    'tape_id' => $po['tape_id'],
                                                    'unit_consumption' => $value['unit_consumption'],
                                                    'booking_price' => $value['booking_price'],
                                                    'price_variation' => $value['price_variation'],
                                                    'booking_qty' => $value['booking_qty'],
                                                    'booking_max_qty' => $value['booking_max_qty'],
                                                    'booking_status' => $value['booking_max_qty'] <= $value['booking_qty'] ? 1 : 2,
                                                    'total_booking_price' => $value['total_booking_price'],
                                                    'req_value' => $value['req_value'],
                                                    'booking_value' => $value['booking_value'],
                                                    'teeth_color' => $value['teeth_color'],
                                                    'teeth_color_reference' => $value['teeth_color_reference'],
                                                    'puller_color' => $value['puller_color'],
                                                    'puller_color_reference' => $value['puller_color_reference'],
                                                    'description' => $request->description,
                                                    'size_length' => $value['size_length'],
                                                ]);
                                        } else {
                                            DB::table('mr_booking_size_details')
                                                ->insert([
                                                    "booking_master_id" => $booking_master->id,
                                                    'booking_id' => $id,
                                                    'po_id' => $po['po_id'],
                                                    'clr_id' => $po['clr_id'],
                                                    'tape_id' => $po['tape_id'],
                                                    'size_name' => $value['size_name'],
                                                    'qty' => $value['qty'],
                                                    'mr_product_size_name' => $value['mr_product_size_name'],
                                                    'mr_product_size_id' => $value['mr_product_size_id'],
                                                    'mr_product_size_qty' => $value['mr_product_size_qty'],
                                                    'unit_consumption' => $value['unit_consumption'],
                                                    'extra_qty' => $value['extra_qty'],
                                                    'booking_price' => $value['booking_price'],
                                                    'price_variation' => $value['price_variation'],
                                                    'booking_qty' => $value['booking_qty'],
                                                    'booking_max_qty' => $value['booking_max_qty'],
                                                    'booking_status' => $value['booking_max_qty'] <= $value['booking_qty'] ? 1 : 2,
                                                    'total_booking_price' => $value['total_booking_price'],
                                                    'req_value' => $value['req_value'],
                                                    'booking_value' => $value['booking_value'],
                                                    'teeth_color' => $value['teeth_color'],
                                                    'puller_color' => $value['puller_color'],
                                                    'teeth_color_reference' => $value['teeth_color_reference'],
                                                    'puller_color_reference' => $value['puller_color_reference'],
                                                    'description' => $request->description,
                                                    'size_length' => $value['size_length'],
                                                ]);
                                        }

                                    }
                                }
                            }
                        }
                    }
                    if (isset($bookItemdetails['orderPo'])) {
                        if (count($bookItemdetails['orderPo']) > 0) {
                            $po_ids = collect($bookItemdetails['orderPo'])->pluck('po_id')->all();
                            DB::table('mr_purchase_order')->whereIn('po_id', $po_ids)->update(['po_status' => 1]);
                        }

                    }
                }
            }
            $result['type'] = 'success';
            $result['url'] = url('merch/order_po_booking');
            $result['message'] = "Booking Updated successfully!";
            // dd('ok');
            DB::commit();
            return response()->json($result);
        } catch (\Exception $e) {
            DB::rollback();
            $result['message'] = $e->getMessage();
            return response()->json($result);
        }
    }

    public function greigeToassort($bookingId)
    {
        $booking = DB::table('mr_booking_masters')
            ->select('mr_booking_id as booking_ref_id', 'mr_buyer_b_id as buyer_id', 'mr_supplier_sup_id as supplier_id', 'booking_supplier_id', 'unit_id', 'delivery_date as shipment_date', 'remarks')
            ->where('mr_booking_id', $bookingId)
            ->first();
        $booking->booking_category = 'Assort';
        $booking->description = '';
        $data['fields'] = $booking;
        $data['date'] = date('Y-m-d');

        return view('merch.order_booking.greige_to_assort', compact('data'));
    }

    public function greigeToassortReport(Request $request)
    {
        $data['type'] = 'success';
        try {
            $items = $this->bookingPiRepository->getOrderCostingByBookingId($request->booking_ref_id);
            $getItems = $this->bookingPiService->bomItemData($items);
            $getItems = collect($getItems)->where('precost_req_qty', '>', 0);

            $request->items = collect($getItems)->sortBy('mr_material_category_mcat_id');

            $bookItems = $this->selectedOrdItemBookOperation($request);
            $data['value'] = $bookItems;

            $data['summary'] = [
                'item' => collect($bookItems)->first(),
                'item_key' => array_key_first(collect($bookItems)->all()),
                'item_description' => collect($bookItems)->first()->item_description??''
            ];
            return response()->json($data);
        } catch (\Exception $e) {
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return response()->json($data);
        }
    }

    public function thread_consumption_data(Request $request)
    {
        $data['type'] = 'error';
        try {
            $shades_data = [];
            if ($request->buyer_id) {
                $texs = DB::table('thread_tex_consumption_child as bd')
                    ->select('m.clr_id', 'm.shade_id', 'bd.tex_id', 'bd.consumption as unit_consumption', 'bd.brand_id as brand', 'm.type', 'm.remarks')
                    ->leftJoin('thread_tex_consumption_master as m', 'bd.t_t_c_master_id', 'm.id')
                    ->leftJoin('mr_supplier_shades as ss', 'm.shade_id', 'ss.id')
                    ->where(['clr_id' => $request->clr_id, 'shade_id' => $request->shade_id])
                    ->whereNull('bd.deleted_at')
                    ->get();
                foreach ($request->tex as $key => $tex) {
                    $thread = collect($texs)
                        ->where('tex_id', $tex['id']);
                    if ($thread) {
                        $shades_data[] = [
                            'brand' => count($thread) > 0 ? $thread->first()->brand : "",
                            'tex_id' => count($thread) > 0 ? $thread->first()->tex_id : "",
                            'unit_consumption' => count($thread) > 0 ? $thread->first()->unit_consumption : "",
                            'remarks' => count($thread) > 0 ? $thread->first()->remarks : "",
                        ];
                    }
                }
            } else {
                foreach ($request->tex as $key => $tex) {
                    $thread = DB::table('mr_booking_details')
                        ->where(['crl_id' => $request->clr_id, 'shade_id' => $request->shade_id, 'tex_id' => $tex['id']])->orderBy('id', 'asc')->first();
                    if ($thread) {
                        $shades_data[] = ['brand' => $thread->brand, 'tex_id' => $thread->tex_id, 'unit_consumption' => $thread->unit_consumption];
                    }
                }
            }

            $data['shades'] = $shades_data;
            $data['type'] = 'success';
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function thread_additional_consumption_data(Request $request)
    {
        $data['type'] = 'error';
        try {

            $shades_data = [];
            foreach ($request->tex as $key => $tex) {
                $thread = DB::table('mr_booking_details as bd')
                    ->leftJoin('mr_booking as b', 'bd.booking_id', 'b.id')
                    ->leftJoin('mr_order_entry as o', 'b.order_id', 'o.order_id')
                    ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
                    ->where(['s.stl_product_name' => $request->stl_product_name, 'bd.shade_id' => $request->shade_id, 'bd.tex_id' => $tex['id']])
                    ->orderBy('bd.id', 'asc')
                    ->first();
                if ($thread) {
                    $shades_data[] = ['brand' => $thread->brand, 'tex_id' => $thread->tex_id, 'unit_consumption' => $thread->unit_consumption];
                }
            }

            $data['shades'] = $shades_data;
            $data['type'] = 'success';
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function edit_partial_booking($id)
    {
        $booking_master = DB::table('mr_booking_masters as bm')
            ->select('bm.*', 's.sup_name')
            ->leftJoin('mr_supplier as s', 'bm.booking_supplier_id', '=', 's.sup_id')
            ->where([['bm.mr_booking_id', $id], ['bm.booking_status', 2]])
            ->first();
        if (!$booking_master) {
            return redirect('merch/order_po_booking');
        }
        $buyer = buyer_by_id();
        $supplier = supplier_by_id();
        $item = item_by_id();
        $color = material_color_by_id();
        $article = article_by_id();
        $season = season_by_id();
        $getSize = size_by_id();

        $orders = DB::table('mr_booking as b')
            ->select('b.id as booking_id', 'b.mr_cat_item_mcat_id', 'b.mr_material_color_id', 'b.size',
                'b.qty as booking_gatments_qty', 'b.req_qty', 'b.booking_qty as booking_quantity', 'b.booking_value',
                'b.mr_supplier_sup_id', 'b.currency', 'b.booking_unit_price', 'b.order_id',
                'b.art_id', 'b.tex_count', 'b.booking_type', 'b.description', 'b.booking_consumption', 'b.zipper_std_data', 'c.*',
                'o.order_code', 'o.mr_season_se_id', 's.stl_no')
            ->leftJoin('mr_order_bom_costing_booking AS c', 'b.mr_order_bom_costing_booking_id', '=', 'c.id')
            ->leftJoin('mr_order_entry as o', 'c.order_id', 'o.order_id')
            ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
            ->where([['b.mr_booking_id', $id], ['b.booking_type', 'order_costing']])
            ->orderBy('b.mr_cat_item_mcat_id', 'asc')
            ->get();

        $po_wise_orders = DB::table('mr_booking as b')
            ->select('b.id as booking_id', 'b.mr_cat_item_mcat_id', 'b.mr_material_color_id', 'b.size',
                'b.qty as booking_gatments_qty', 'b.req_qty', 'b.booking_qty as booking_quantity', 'b.booking_value',
                'b.mr_supplier_sup_id', 'b.currency', 'b.booking_unit_price', 'b.order_id',
                'b.art_id', 'b.tex_count', 'b.booking_type', 'b.description', 'b.booking_consumption', 'b.zipper_std_data', 'c.*',
                'o.order_code', 'o.mr_season_se_id', 's.stl_no')
            ->leftJoin('mr_po_bom_costing_booking AS c', 'b.mr_order_bom_costing_booking_id', '=', 'c.id')
            ->leftJoin('mr_order_entry as o', 'c.order_id', 'o.order_id')
            ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
            ->where([['b.mr_booking_id', $id], ['b.booking_type', 'po_costing']])
            ->orderBy('b.mr_cat_item_mcat_id', 'asc')
            ->get();

        $items = collect($orders)->merge($po_wise_orders)->sortBy('booking_id');

        $booking_details = count($items) > 0 ? DB::table('mr_booking_details')->whereIn('booking_id', collect($items)->pluck('booking_id')->all())->get() : [];
        $zipper_details = count($items) > 0 ? DB::table('mr_booking_size_details')->whereIn('booking_id', collect($items)->pluck('booking_id')->all())->get() : [];

        $getItems = collect($items)->map(function ($q) use ($supplier, $item, $color, $article, $season, $booking_master) {
            $q->item_name = isset($item[$q->mr_cat_item_id]) ? $item[$q->mr_cat_item_id]->item_name : '';
            $q->article_name = isset($article[$q->mr_article_id]) ? $article[$q->mr_article_id]->art_name : '';
            $q->composition = isset($article[$q->mr_article_id]) ? $article[$q->mr_article_id]->composition : '';
            $q->construction = isset($article[$q->mr_article_id]) ? $article[$q->mr_article_id]->construction : '';
            $q->color_name = isset($color[$q->clr_id]) ? $color[$q->clr_id]->clr_name : '';
            $q->supplier_name = $booking_master->sup_name ?? '';
            $q->category_name = $q->mr_material_category_mcat_id == 1 ? 'fabric' : 'trims';
            $article_id = $q->mr_article_id == null ? 'N/A' : $q->mr_article_id;
            $color_id = $q->clr_id == null ? 'N/A' : $q->clr_id;
            $size = $q->size == null ? 'N/A' : $q->size;
            $tex_count = $q->tex_count == null ? 'N/A' : $q->tex_count;
            $q->item_group = $q->order_id . '-' . $q->mr_cat_item_id . '-' . $article_id . '-' . $color_id . '-' . $size . '-' . $tex_count;
            $extraQty = ($q->consumption * $q->extra_percent) / 100;
            $q->extra_qty = number_format((float)$extraQty, 4, '.', '');
            $q->unit_consumption = number_format((float)$q->extra_qty + $q->consumption, 4, '.', '');
            $q->season_name = isset($season[$q->mr_season_se_id]) ? $season[$q->mr_season_se_id]->se_name : '';
            $q->currency = "USD";
            $q->pi_qty = $q->precost_req_qty;
            $q->total_price = number_format((float)$q->precost_unit_price * $q->unit_consumption, 4, '.', '');;
            $q->zipper_std_data = json_decode($q->zipper_std_data);
            unset($q->created_at, $q->updated_at, $q->created_by, $q->updated_by);
            return $q;
        })->filter();


        $itemDetails = collect($getItems)->sortBy('category_name');


        $purchaseOrder = DB::table('mr_purchase_order')
            ->select('mr_order_entry_order_id', 'po_id', 'po_qty', 'clr_id', 'remarks')
            ->get()
            ->groupBy('mr_order_entry_order_id', true);

        $poSizes = DB::table('mr_po_size_qty')
            ->select('id', 'po_id', 'mr_product_size_id', 'qty')
            ->get();
        // ->groupBy('po_id', true);

        // $getTexCount = DB::table('mr_tex_count')
        //     ->select('id', 'supplier_id', 'tex_name', 'length', 'price', DB::raw("'' as brand"),
        //         DB::raw("'' as unit_consumption"), DB::raw("'0' as req_qty"), DB::raw("'0' as booking_qty"),
        //         DB::raw("'0' as booking_price"), DB::raw("'' as price_difference"), DB::raw("'0' as total_value"))
        //     ->get()
        //     ->groupBy('supplier_id', true);
        $size_measurements = DB::table('mr_size_measurements')->get();

        $getPoCosting = [];
        foreach ($itemDetails as $key => $value) {
            $getPoCosting[$value->order_id . '-' . $value->mr_cat_item_id] = DB::table('mr_po_bom_costing_booking')
                ->select('id', 'item_description', 'clr_id', 'size', 'precost_req_qty', 'precost_unit_price', 'precost_value')
                ->where('order_id', $value->order_id)
                ->where('mr_cat_item_id', $value->mr_cat_item_id)
                ->get();
        }

        $styleColor = DB::table('mr_style_color')
            ->select('stl_id', 'clr_id')
            ->get()
            ->groupBy('stl_id', true);

        $booking_supplier_id = $booking_master->booking_supplier_id;
        $getColor = $color;
        $byrItems = DB::table('mr_buyer_items')->select('item_id', 'qty_seg')->whereNotNull('qty_seg')->where('buyer_id', $booking_master->mr_buyer_b_id)->get()->keyBy('item_id');
        $bookItems = collect($itemDetails)->groupBy('item_group', true)
            ->map(function ($s) use ($booking_details, $zipper_details, $purchaseOrder, $poSizes, $getSize, $getColor, $size_measurements, $booking_supplier_id, $booking_master, $styleColor, $byrItems) {

                $b = (object)[];
                $x = array_values($s->toArray());
                $b = clone $x[0];
                $b->total_value = number_format((float)$s->sum('precost_value'), 4, '.', '');;
                $b->precost_req_qty = number_format((float)$s->sum('precost_req_qty'), 4, '.', '');
                if ($b->uom == 'Gross') {
                    $b->precost_unit_price = number_format((float)$b->precost_unit_price * 144, 4, '.', '');
                    $b->precost_req_qty = number_format((float)$b->precost_req_qty / 144, 4, '.', '');
                }
                $b->garments_qty = $s->sum('garments_qty');
                $b->booking_qty = $b->precost_req_qty;
                $b->total_booking_value = 0;//Arman
                $b->total_booking_qty = 0;//Arman

                $getTexCount = (object)[];
                if (in_array($b->item_name, ['Thread', 'D-CORE'])) {
                    $tex_type = $b->thread_brand == "D-CORE" ? 'D-CORE' : 'Thread';
                    $getTexCount = DB::table('mr_tex_count')
                        ->select('id', 'supplier_id','b_id', 'tex_name', 'length', 'price', DB::raw("'' as brand"),
                            DB::raw("'' as unit_consumption"), DB::raw("'0' as req_qty"), DB::raw("'0' as booking_qty"),
                            DB::raw("'0' as booking_price"), DB::raw("'' as price_difference"), DB::raw("'0' as total_value"))
                        ->where('tex_type', $tex_type)
                        ->where('b_id', $booking_master->mr_buyer_b_id)
                        ->get()
                        ->groupBy('supplier_id', true);
                }

                unset($b->item_group);
                // $b->details = $s;
                $b->orderDetails = collect($s)->map(function ($bd) use ($booking_details, $zipper_details, $poSizes, $purchaseOrder, $getSize, $getColor, $getTexCount, $size_measurements, $b, $booking_supplier_id, $booking_master, $styleColor, $byrItems) {

                    $bd_data = (object)[];
                    $rowspan = 1;
                    if ($bd->uom == 'Gross') {
                        $bd->precost_unit_price = number_format((float)$bd->precost_unit_price * 144, 4, '.', '');
                        $bd->precost_req_qty = number_format((float)$bd->precost_req_qty / 144, 4, '.', '');
                        $bd->booking_qty = number_format((float)$bd->precost_req_qty, 2, '.', '');
                    } else {
                        $bd->booking_qty = round($bd->precost_req_qty);
                    }
                    $bd->increase_status = isset($byrItems[$bd->mr_cat_item_id]) ? 1 : 0;
                    $bd->buyer_items = [];
                    if ($bd->increase_status == 1) {
                        $bd->buyer_items = json_decode($byrItems[$bd->mr_cat_item_id]->qty_seg);
                    }
                    // $bd->booking_qty = number_format($bd->booking_quantity, 4, '.', '');
                    $bd->total_price = number_format((float)$bd->precost_unit_price * $bd->unit_consumption, 4, '.', '');
                    if ($booking_master->category == 'Assort' && ($bd->depends_on == '0' || $bd->depends_on == '')) {
                        $bd->booking_qty = $bd->req_qty - $bd->booking_quantity;
                    }
                    $bd->total_booking_price = $bd->total_price;
                    $bd->booking_unit_price = $bd->booking_unit_price;
                    $bd->total_price_variation = number_format((float)($bd->total_price - $bd->total_booking_price), 4, '.', '');

                    $bd->total_booking_require_qty = $bd->req_qty - $bd->booking_quantity;//Arman
                    $bd->total_booking_qty = $bd->req_qty - $bd->booking_quantity;//Arman
                    if ($bd->item_name == 'Thread' || $bd->item_name == 'D-CORE') {
                        $bd->total_req_value = number_format((float)$bd->garments_qty * $bd->total_booking_price, 4, '.', '');
                    } else {
                        $bd->total_req_value = number_format((float)$bd->booking_qty * $bd->booking_unit_price, 4, '.', '');
                    }
                    if ($bd->item_name == 'Zipper' || $bd->item_name == 'Hidden Zipper' || $bd->item_name == 'Drawcord') {
                        $bd->total_booking_req_value = number_format((float)$bd->garments_qty * $bd->total_price, 2, '.', '');
                    } else {
                        $bd->total_booking_req_value = number_format((float)$bd->booking_quantity * $bd->booking_unit_price, 2, '.', '');
                    }

                    $bd->total_booking_value = number_format((float)$bd->total_booking_qty * $bd->booking_unit_price, 2, '.', '');
                    $bd->total_booking_consumption = number_format((float)$bd->booking_consumption, 4, '.', '');

                    $bd_data->orderBom = $bd;
                    if ($booking_master->category == 'Assort' && $bd->depends_on != '0' && $bd->depends_on != '') {
                        $getPo = $purchaseOrder[$bd->order_id] ?? [];
                        $bd_data->po_status = 'yes';
                        $orderPo = $getPo;
                        if (count($getPo) == 0) {
                            $bd_data->po_status = 'no';
                            $orderPo = $styleColor[$bd->mr_style_stl_id] ?? [];
                            $orderPo = collect($orderPo)->map(function ($op) use ($booking_details, $getColor, $bd) {
                                $op->mr_order_entry_order_id = $bd->order_id;
                                $op->po_id = null;
                                $op->po_qty = 0;
                                $op->remarks = null;
                                $op->color_name = $getColor[$op->clr_id]->clr_name;
                                $op->additional_color = $getColor[$op->clr_id]->clr_addt_name ?? '';
                                $op->shade_id = '';
                                $op->brand = '';
                                return $op;
                            });
                        } else {
                            $orderPo = collect($orderPo)->map(function ($op) use ($booking_details, $getColor) {
                                $op->color_name = $getColor[$op->clr_id]->clr_name;
                                $op->additional_color = $getColor[$op->clr_id]->clr_addt_name ?? '';
                                $op->shade_id = '';
                                $op->brand = '';
                                return $op;
                            });
                        }

                        if (in_array($bd->depends_on, [2, 3, 6]) && count($getPo) > 0) {
                            $poId = array_column($orderPo->toArray(), 'po_id');
                            $poSizeData = collect($poSizes)->whereIn('po_id', $poId)->map(function ($pza) use ($getSize,$bd) {
                                $pza->size_name = $bd->depends_on == 6 ? explode('x', $getSize[$pza->mr_product_size_id]->mr_product_pallete_name)[0] : $getSize[$pza->mr_product_size_id]->mr_product_pallete_name;
                                return $pza;
                            });
                            if ($bd->depends_on == 2 || $bd->depends_on == 6) {
                                $bd_data->poSize = $this->poSizeGroupWisePartialEdit($poSizeData, $booking_details, $bd, $size_measurements, $b, $booking_supplier_id, $byrItems);
                            }
                        } else {
                            $poSizeData = [];
                            $bd_data->poSize = (object)[];
                        }
                        // dd($bd_data->poSize);
                        // $poSizeGroup = $bd_data->poSize;
                        $bd_data->orderPo = collect($orderPo)->groupBy('color_name', true)
                            ->map(function ($cn, $ck) use ($booking_details, $zipper_details, $bd, $getTexCount, $booking_supplier_id, $bd_data, $b, $poSizeData, $size_measurements, $byrItems) {


                                $cs = (object)[];
                                $cns = array_values($cn->toArray());

                                if (in_array($bd->depends_on, [2, 3, 6])) {
                                    //cns[0]->po_id
                                    $colorPo = collect($cns)->pluck('po_id');
                                    $bk_details = collect($booking_details)->where('booking_id', $bd->booking_id)->whereIn('po_id', $colorPo);

                                    $bdetails = (object)[];
                                    $bdetails->garment_qty = count($bk_details) > 0 ? $bk_details->sum('garment_qty') : 0;
                                    $bdetails->qty = count($bk_details) > 0 ? $bk_details->sum('remaining_qty') : 0;
                                    $bdetails->req_qty = count($bk_details) > 0 ? $bk_details->sum('remaining_qty') : 0;
                                    $bdetails->remaining_qty = count($bk_details) > 0 ? $bk_details->sum('remaining_qty') : 0;
                                    $bdetails->unit_consumption = count($bk_details) > 0 ? number_format($bk_details->sum('unit_consumption') / count($bk_details), 4, '.', '') : 0;
                                    $bdetails->price = count($bk_details) > 0 ? number_format($bk_details->sum('price') / count($bk_details), 4, '.', '') : 0;
                                    $cs->details_id = '';
                                } else {
                                    $bdetails = collect($booking_details)->where('booking_id', $bd->booking_id)->where('crl_id', $cns[0]->clr_id)->first();
                                    $cs->details_id = $bdetails ? $bdetails->id : '';
                                }


                                // dd($bd->booking_id,$cns[0]->clr_id,$cns[0]->po_id,$bdetails,$booking_details);
                                $cs->color_name = $ck;

                                $cs->clr_id = $cns[0]->clr_id;
                                $cs->remarks = $cns[0]->remarks;
                                $cs->additional_color = $cns[0]->additional_color;
                                $cs->size_length = '';//collect($booking_details)->where('booking_id',$bd->booking_id)->where('clr_id',$cs->clr_id)->where('po_id',$cns[0]->po_id)->value('size_length');
                                $cs->tex_count = '';
                                $cs->thread_brand = '';
                                $cs->po_id = $cns[0]->po_id;
                                $cs->qty = $bdetails ? $bdetails->garment_qty : collect($cn)->sum('po_qty');


                                if ($bd->uom == 'Gross') {
                                    $cs->req_qty = number_format((float)($cs->qty * $bd->unit_consumption) / 144, 2, '.', '');
                                } else {
                                    $cs->req_qty = $bdetails ? $bdetails->remaining_qty : round($cs->qty * $bd->unit_consumption);
                                }
                                if ($bd->depends_on == 2 || $bd->depends_on == 6) {
                                    $cs->req_qty = $bdetails ? $bdetails->remaining_qty : collect($bd_data->poSize)->sum('req_qty');
                                }

                                $cs->booking_qty = $cs->req_qty;
                                $cs->booking_max_qty = $cs->req_qty;

                                // dd($cs,$bdetails);

                                $cs->booking_consumption = $bdetails ? number_format($bdetails->unit_consumption, 4, '.', '') : 0;
                                $cs->booking_unit_price = $bdetails ? number_format($bdetails->price, 4, '.', '') : 0;

                                $cs->req_value = number_format((float)$cs->req_qty * $bd->total_price, 4, '.', '');
                                if ($bd->item_name == 'Thread') {
                                    $supplier_id = $booking_supplier_id;
                                    $bdetails = collect($booking_details)->where('booking_id', $bd->booking_id)->where('crl_id', $cs->clr_id);
                                    $shade_group = collect($bdetails)->map(function ($sd) {
                                        $sd->shade_text = $sd->shade_id . '_' . $sd->remarks;
                                        return $sd;
                                    })->groupBy('shade_text');
                                    $shades = [];
                                    if (count($shade_group) > 0) {
                                        $shades = collect($shade_group)->map(function ($sd) {
                                            $shade = (object)[];
                                            $shade->shade_id = collect($sd)->first()->shade_id;
                                            $shade->remarks = collect($sd)->first()->remarks;
                                            return $shade;
                                        })->values();
                                    }

                                    // dd($shades);

                                    if (count($shades) > 0) {
                                        $skey = 0;
                                        foreach ($shades as $key => $shade) {
                                            // dd($shade);
                                            $total_price = $total_booking_qty = $total_value = 0;
                                            $cs->shades[$skey]['shade_id'] = (int)$shade->shade_id;
                                            $texes = collect($bdetails)->where('shade_id', $shade->shade_id)->where('remarks', $shade->remarks);

                                            $cs->shades[$skey]['remarks'] = $texes->count() > 0 ? $texes->first()->remarks : '';
                                            $supplier_texes = $getTexCount[$supplier_id];
                                            if (count($supplier_texes) > 0) {
                                                foreach ($supplier_texes as $index => $tex) {
                                                    $booking_tex = collect($texes)->where('tex_id', $tex->id)->first();
                                                    $t = (object)[];
                                                    $t = clone $tex;
                                                    $t->details_id = $booking_tex ? $booking_tex->id : '';
                                                    $t->price = $booking_tex ? $booking_tex->price : $t->price;
                                                    $t->brand = $booking_tex ? $booking_tex->brand : '';
                                                    $t->unit_consumption = $booking_tex ? $booking_tex->unit_consumption : '';
                                                    $t->req_qty = $booking_tex ? $booking_tex->qty : 0;
                                                    $t->booking_price = $booking_tex ? $booking_tex->price : $t->price;
                                                    $t->total_value = number_format(($t->req_qty ? $t->req_qty : 0) * $t->price, 4, '.', '');
                                                    $total_price += $t->booking_price;
                                                    $total_booking_qty += $t->req_qty ? $t->req_qty : 0;
                                                    $total_value += $t->total_value;
                                                    $cs->shades[$skey]['tex'][$index] = $t;
                                                }
                                            } else {
                                                $cs->shades[$skey]['tex'] = $supplier_texes;
                                            }

                                            $cs->shades[$skey]['total_price'] = $total_price;
                                            $cs->shades[$skey]['total_booking_qty'] = $total_booking_qty;
                                            $cs->shades[$skey]['total_value'] = $total_value;
                                            $skey++;
                                        }
                                        $cs->checked = true;
                                    } else {
                                        $cs->shades[] = [
                                            'shade_id' => '',
                                            'remarks' => '',
                                            'tex' => $getTexCount[$supplier_id],
                                            'total_price' => 0,
                                            'total_booking_qty' => 0,
                                            'total_value' => 0,
                                        ];
                                        $cs->checked = false;
                                    }

                                    $cs->texCount = $getTexCount[$supplier_id];
                                    $cs->totalTexCount = count($getTexCount[$supplier_id]);
                                }
                                $colorPo = collect($cns)->pluck('po_id');
                                $poSizeGroup = [];
                                if ($bd->depends_on == 3 || $bd->item_name == 'Zipper' || $bd->item_name == 'Hidden Zipper') {
                                    $getPoSized = $poSizeData->whereIn('po_id', $colorPo);

                                    $poSizeGroup = $this->poSizeGroupWisePartialEdit($poSizeData, $booking_details, $bd, $size_measurements, $b, $booking_supplier_id, $byrItems, $cs->clr_id);
                                }
                                if ($bd->item_name == 'Zipper' || $bd->item_name == 'Hidden Zipper') {

                                    $bdetails = collect($zipper_details)->where('booking_id', $bd->booking_id)->where('clr_id', $cs->clr_id)->where('po_id', $cs->po_id);

                                    $cs->tape_id = count($bdetails) > 0 ? collect($bdetails)->first()->tape_id : '';
                                    $cs->poSize = collect($bdetails)->map(function ($sg) {
                                        $sg->booking_max_qty = $sg->remaining_qty;
                                        $sg->booking_qty = $sg->remaining_qty;

                                        $sg->booking_unit_price = $sg->booking_price;
                                        $sg->variation_unit_price = $sg->booking_price - $sg->booking_unit_price;

                                        $sg->total_value = number_format($sg->booking_qty * $sg->booking_price, 2, '.', '');
                                        $sg->booking_value = number_format($sg->booking_qty * $sg->booking_price, 2, '.', '');
                                        $sg->total_require_value = number_format($sg->booking_max_qty * $sg->booking_price, 4, '.', '');
                                        $sg->booking_qty_status = false;
                                        $sg->unit_consumption_status = false;
                                        $sg->booking_price_status = false;
                                        $sg->booking_consumption = $sg->unit_consumption;

                                        return $sg;
                                    })->values()->filter();
                                }
                                // dd($cs->poSize);
                                // additional info

                                $cs->variation_unit_price = number_format($bd->precost_unit_price - $cs->booking_unit_price, 4, '.', '');
                                $cs->total_booking_price = number_format((float)$cs->booking_consumption * $cs->booking_unit_price, 4, '.', '');
                                $cs->booking_value = number_format($cs->booking_unit_price * $cs->booking_qty, 2, '.', '');
                                // if($bd->depends_on == 3){
                                //     $cs->poSize = $poSizeGroup;
                                // }
                                if ($bd->depends_on == 3 && $bd->item_name != 'Zipper' && $bd->item_name != 'Hidden Zipper') {
                                    $cs->poSize = $poSizeGroup;
                                }

                                return $cs;
                            })->sortBy('size_name')->values();
                        // dd(collect($bd_data->orderPo));
                        // dd(collect($booking_details)->where('booking_id',$bd->booking_id)->whereNull('crl_id'));
                        if ($bd->item_name == 'Thread') {
                            $thread_without_color = collect($booking_details)->where('booking_id', $bd->booking_id)->whereNull('crl_id');
                            if ($thread_without_color->count() > 0) {
                                $thread_without_color = $thread_without_color->groupBy('garment_qty')->map(function ($q) use ($getTexCount, $booking_supplier_id) {
                                    $cs = (object)[];
                                    $cs->details_id = "";
                                    $cs->color_name = "";
                                    $cs->clr_id = "";
                                    $cs->remarks = "";
                                    $cs->additional_color = "";
                                    $cs->size_length = "";
                                    $cs->tex_count = "";
                                    $cs->thread_brand = "";
                                    $cs->po_id = "";
                                    $cs->qty = $q->first()->garment_qty;
                                    $cs->req_qty = 0;
                                    $cs->booking_qty = 0;
                                    $cs->booking_max_qty = 0;
                                    $cs->booking_consumption = 0;
                                    $cs->booking_unit_price = 0;
                                    $cs->req_value = 0;

                                    // $shades = collect($q)->groupBy('shade_id');
                                    $shades = [];
                                    $shade_group = collect($q)->map(function ($sd) {
                                        $sd->shade_text = $sd->shade_id . '_' . $sd->remarks;
                                        return $sd;
                                    })->groupBy('shade_text');

                                    if (count($shade_group) > 0) {
                                        $shades = collect($shade_group)->map(function ($sd) {
                                            $shade = (object)[];
                                            $shade->shade_id = collect($sd)->first()->shade_id;
                                            $shade->remarks = collect($sd)->first()->remarks;
                                            return $shade;
                                        })->values();
                                    }
                                    if (count($shades) > 0) {
                                        // dd($shades);
                                        $skey = 0;
                                        foreach ($shades as $key => $shade) {

                                            $total_price = $total_booking_qty = $total_value = 0;
                                            $cs->shades[$skey]['shade_id'] = (int)$shade->shade_id ?? '';

                                            $cs->shades[$skey]['remarks'] = $shade->remarks ?? '';
                                            $supplier_texes = $getTexCount[$booking_supplier_id];
                                            if (count($supplier_texes) > 0) {
                                                foreach ($supplier_texes as $index => $tex) {
                                                    $booking_tex = collect($q)->where('shade_id', $shade->shade_id)->where('remarks', $shade->remarks)->where('tex_id', $tex->id)->first();
                                                    $t = (object)[];
                                                    $t = clone $tex;
                                                    $t->details_id = $booking_tex ? $booking_tex->id : '';
                                                    $t->price = $booking_tex ? $booking_tex->price : $t->price;
                                                    $t->brand = $booking_tex ? $booking_tex->brand : '';
                                                    $t->unit_consumption = $booking_tex ? $booking_tex->unit_consumption : '';
                                                    $t->req_qty = $booking_tex ? $booking_tex->qty : 0;
                                                    $t->booking_price = $booking_tex ? $booking_tex->price : $t->price;
                                                    $t->total_value = number_format(($t->req_qty ? $t->req_qty : 0) * $t->price, 4, '.', '');
                                                    $total_price += $t->booking_price;
                                                    $total_booking_qty += $t->req_qty ? $t->req_qty : 0;
                                                    $total_value += $t->total_value;
                                                    $cs->shades[$skey]['tex'][$index] = $t;
                                                }
                                            } else {
                                                $cs->shades[$skey]['tex'] = $supplier_texes;
                                            }


                                            $cs->shades[$skey]['total_price'] = $total_price;
                                            $cs->shades[$skey]['total_booking_qty'] = $total_booking_qty;
                                            $cs->shades[$skey]['total_value'] = $total_value;
                                            $skey++;
                                        }
                                        $cs->checked = true;
                                    } else {
                                        $cs->checked = false;
                                    }

                                    $cs->texCount = $getTexCount[$booking_supplier_id];
                                    $cs->totalTexCount = count($getTexCount[$booking_supplier_id]);
                                    $cs->variation_unit_price = 0;
                                    $cs->total_booking_price = 0;
                                    $cs->booking_value = 0;

                                    return $cs;
                                })->values();
                                // dd($thread_without_color);
                                $bd_data->orderPo = collect($bd_data->orderPo)->merge($thread_without_color)->values();
                                // dd($bd_data->orderPo);
                            }
                        }

                        $bd_data->total_garments = collect($bd_data->orderPo)->sum('qty');
                        $totalBookingConsumption = collect($bd_data->orderPo)->sum('booking_consumption') ?? 0;
                        $bd_data->total_book_consum = $totalBookingConsumption > 0 ? number_format((float)($totalBookingConsumption / collect($bd_data->orderPo)->count()), 4, '.', '') : 0.0000;


                        if ($bd->depends_on == 2) {
                            $totalBookingUnitP = collect($bd_data->poSize)->sum('booking_unit_price') ?? 0;
                            $bd_data->total_book_unit_price = $totalBookingUnitP > 0 ? number_format((float)($totalBookingUnitP / collect($bd_data->poSize)->count()), 4, '.', '') : 0.0000;
                        } else {
                            $totalBookingUnitP = collect($bd_data->orderPo)->sum('booking_unit_price') ?? 0;
                            $bd_data->total_book_unit_price = $totalBookingUnitP > 0 ? number_format((float)($totalBookingUnitP / collect($bd_data->orderPo)->count()), 4, '.', '') : 0.0000;
                        }

                        $totalBookingTotalP = collect($bd_data->orderPo)->sum('total_booking_price') ?? 0;
                        $bd_data->total_book_price = $totalBookingTotalP > 0 ? number_format((float)($totalBookingTotalP / collect($bd_data->orderPo)->count()), 4, '.', '') : 0.0000;
                        $totalVariPrice = collect($bd_data->orderPo)->sum('variation_unit_price') ?? 0;
                        $bd_data->total_price_varia = $totalVariPrice > 0 ? number_format((float)($totalVariPrice / collect($bd_data->orderPo)->count()), 4, '.', '') : 0.0000;

                        $bd_data->total_book_req_qty = collect($bd_data->orderPo)->sum('booking_qty');
                        $bd_data->total_book_max_req_qty = collect($bd_data->orderPo)->sum('booking_max_qty');
                        $bd_data->total_req_qty = collect($bd_data->orderPo)->sum('req_qty');
                        $bd_data->total_req_value = number_format($bd_data->total_book_unit_price * $bd_data->total_book_max_req_qty, 4, '.', '');
                        $bd_data->total_book_value = number_format($bd_data->total_book_unit_price * $bd_data->total_book_req_qty, 2, '.', '');
                        if ($bd->uom == 'Gross' && in_array($bd->depends_on, [0])) {
                            $bd_data->total_req_qty = number_format((float)$bd_data->total_req_qty / 144, 2, '.', '');
                            $bd_data->total_book_req_qty = number_format((float)$bd_data->total_book_req_qty, 2, '.', '');
                            $bd_data->total_book_value = number_format((float)$bd_data->total_book_req_qty * $bd->precost_unit_price, 2, '.', '');
                            $bd_data->total_req_value = number_format((float)$bd_data->total_req_qty * $bd->precost_unit_price, 2, '.', '');
                            $bd_data->total_book_max_req_qty = number_format((float)$bd_data->total_book_max_req_qty / 144, 2, '.', '');
                        } else if ($bd->uom == 'Gross') {
                            $bd_data->total_book_req_qty = number_format((float)$bd_data->total_book_req_qty, 2, '.', '');
                            $bd_data->total_req_qty = number_format((float)$bd_data->total_req_qty, 2, '.', '');
                            $bd_data->total_book_max_req_qty = number_format((float)$bd_data->total_book_req_qty, 2, '.', '');
                        }
                        // dd($bd_data);
                    } else {
                        $bd_data->total_req_qty = $bd->booking_quantity;
                        $bd_data->total_req_value = number_format((float)$bd->booking_quantity * $bd->booking_unit_price, 4, '.', '');
                    }

                    $bd_data->rowspan = $rowspan;
                    return $bd_data;
                });

                return $b;
            });

        $summary = [
            'item' => collect($bookItems)->values()->all(),
        ];

        $data['shades'] = MrSupplierShade::select('id', 'shade_name')
            ->where('supplier_id', $booking_master->booking_supplier_id)->get();
        $data['thread_brands'] = DB::table('mr_thread_brand')->get();
        $data['tapes'] = DB::table('mr_tape_color')->select('id', 'tape_color')
            ->where('supplier_id', $booking_master->booking_supplier_id)->get();

        $data['booking_master'] = $booking_master;
        $data['uom'] = DB::table('uom')->select('id', 'measurement_short_name')->get();
        $data['value'] = $bookItems;
        $data['summary'] = $summary;


        return view('merch.order_booking.partial-booking', compact('data'));
    }

    public function commonPartialBookingStore(Request $request)
    {
        $input = $request->all();

        $result['type'] = 'error';
        DB::beginTransaction();
        try {
            // dd($request->all());
            $randOrder = rand(0, 10000);
            $total_booking_require_qty = 0.00;
            $total_booking_qty = 0.00;
            $total_booking_value = 0.00;
            foreach ($request->data as $bookData) {
                foreach ($bookData['orderDetails'] as $details) {
                    if ($details['orderBom']['depends_on'] == '' || $details['orderBom']['depends_on'] == 0) {
                        $total_booking_require_qty += $details['orderBom']['total_booking_require_qty'] ?? 0;
                        $total_booking_qty += isset($details['orderBom']['total_booking_qty']) ? $details['orderBom']['total_booking_qty'] : 0;
                        $total_booking_value += isset($details['orderBom']['total_req_value']) ? $details['orderBom']['total_req_value'] : 0;
                    } else {
                        $total_booking_require_qty += $details['total_req_qty'] ?? 0;
                        $total_booking_qty += isset($details['total_book_req_qty']) ? $details['total_book_req_qty'] : (isset($details['total_req_qty']) ? $details['total_req_qty'] : 0);
                        $total_booking_value += isset($details['total_book_value']) ? $details['total_book_value'] : (isset($details['total_req_value']) ? $details['total_req_value'] : 0);
                    }

                }
            }

            // dd($total_booking_require_qty,$total_booking_qty,$total_booking_value);

            $bookingMaster = $request->booking_master;

            $bookingID = $randOrder . date('ymd') . $request->booking_supplier_id;
            // $costingSupplier = is_array($request->supplier_id)?implode(",",$request->supplier_id):$request->supplier_id;
            // dd($request->data);
            $bookingRefId = null;
            $refDate = null;
            $poids = [];
            foreach ($request->data as $bookingdetails) {
                $item_description = $bookingdetails['item_description'];
                foreach ($bookingdetails['orderDetails'] as $bookItemdetails) {
                    $bookingdetail = $bookItemdetails['orderBom'];

                    if ($bookingdetail['depends_on'] == '' || $bookingdetail['depends_on'] == 0) {
                        $garments_qty = $bookingdetail['garments_qty'];
                        $require_qty = $bookingdetail['total_booking_require_qty'];
                        $booking_qty = $bookingdetail['total_booking_qty'];
                        $booking_value = $bookingdetail['total_booking_value'];
                        $booking_consumption = $bookingdetail['total_booking_consumption'];
                        $booking_unit_price = $bookingdetail['booking_unit_price'];
                    } else {
                        $garments_qty = isset($bookItemdetails['total_garments']) ? $bookItemdetails['total_garments'] : (isset($bookingdetail['garments_qty']) ? $bookingdetail['garments_qty'] : 0);
                        $require_qty = isset($bookItemdetails['total_req_qty']) ? $bookItemdetails['total_req_qty'] : (isset($bookingdetail['total_booking_require_qty']) ? $bookingdetail['total_booking_require_qty'] : 0);
                        $booking_qty = isset($bookItemdetails['total_book_req_qty']) ? $bookItemdetails['total_book_req_qty'] : (isset($bookingdetail['total_booking_qty']) ? $bookingdetail['total_booking_qty'] : 0);
                        $booking_value = isset($bookItemdetails['total_book_value']) ? $bookItemdetails['total_book_value'] : (isset($bookingdetail['total_booking_value']) ? $bookingdetail['total_booking_value'] : 0);
                        $booking_consumption = isset($bookItemdetails['total_book_consum']) ? $bookItemdetails['total_book_consum'] : (isset($bookingdetail['total_booking_consumption']) ? $bookingdetail['total_booking_consumption'] : 0);
                        $booking_unit_price = isset($bookItemdetails['total_book_unit_price']) ? $bookItemdetails['total_book_unit_price'] : (isset($bookingdetail['booking_unit_price']) ? $bookingdetail['booking_unit_price'] : 0);
                    }


                    if ($bookingdetail['booking_qty'] > 0) {

                        // $bookingID = $randOrder . $request->booking_supplier_id;
                        $id = DB::table('mr_booking')
                            ->insertGetId([
                                'mr_booking_id' => $bookingID,
                                'mr_order_bom_costing_booking_id' => $bookingdetail['id'],
                                'mr_cat_item_id' => $bookingdetail['mr_cat_item_id'],
                                'mr_cat_item_mcat_id' => $bookingdetail['mr_material_category_mcat_id'],
                                'mr_material_color_id' => $bookingdetail['clr_id'],
                                'size' => $bookingdetail['size'],
                                'qty' => $garments_qty,
                                'req_qty' => $require_qty,
                                'booking_qty' => $booking_qty,
                                'booking_value' => $booking_value,
                                'booking_consumption' => $booking_consumption,
                                'booking_unit_price' => $booking_unit_price,
                                'mr_supplier_sup_id' => $bookingMaster['booking_supplier_id'],
                                'delivery_date' => $request->shipment_date,
                                'order_id' => $bookingdetail['order_id'],
                                'currency' => $bookingdetail['currency'],
                                'art_id' => $bookingdetail['mr_article_id'],
                                'created_by' => auth()->user()->id,
                                'booking_type' => $bookingdetail['booking_type'],
                                'description' => $item_description,
                                'booking_status' => $require_qty <= $booking_qty ? 1 : 2
                            ]);
                        //Update Previous Booking Status
                        if ($require_qty <= $booking_qty) {
                            $mrBooking = MrBooking::where('mr_booking_id', $bookingdetail['booking_ref_id'])->first();
                            $mrBooking->update(['booking_status' => 1]);
                            DB::table('mr_booking_details')->where('booking_id', $mrBooking->id)->update(['booking_status' => 1]);
                        }

                        $booking_status = 1;
                        if ($bookingdetail['booking_type'] == 'po_costing') {
                            DB::table('mr_po_bom_costing_booking')->where('id', $bookingdetail['id'])->update(['booking_status' => $booking_status, 'booking_ref_id' => $bookingID]);
                        } else {
                            DB::table('mr_order_bom_costing_booking')->where('id', $bookingdetail['id'])->update(['booking_status' => $booking_status, 'booking_ref_id' => $bookingID]);
                        }
                        // if Greige have than Greige status change
                        // if($bookingdetail['greige_booking_status'] == '1' && $bookingdetail['booking_ref_id'] != null){
                        //     $bookingRefId = $bookingdetail['booking_ref_id'];
                        //     DB::table('mr_booking_masters')
                        //         ->where('mr_booking_id', $bookingdetail['booking_ref_id'])
                        //         ->update(['booking_ref_id'=> $bookingID]);

                        //     $refDate = DB::table('mr_booking_masters')
                        //         ->select('ref_date')
                        //         ->where('mr_booking_id', $bookingdetail['booking_ref_id'])
                        //         ->pluck('ref_date')
                        //         ->first()??'';
                        // }
                        if ($bookingdetail['depends_on'] == '1') {
                            foreach ($bookItemdetails['orderPo'] as $key => $po) {
                                if ($po['qty'] > 0 && $po['booking_qty'] > 0) {
                                    $poids[] = $po['po_id'];
                                    DB::table('mr_booking_details')
                                        ->insert([
                                            'booking_id' => $id,
                                            'po_id' => $po['po_id'],
                                            'crl_id' => $po['clr_id'],
                                            'unit_consumption' => $po['booking_consumption'],
                                            'req_qty' => $po['req_qty'],
                                            'qty' => $po['booking_qty'],
                                            'remaining_qty' => $po['req_qty'] - $po['booking_qty'],
                                            'garment_qty' => $po['qty'],
                                            'price' => $po['booking_unit_price'],
                                            'booking_status' => $po['req_qty'] <= $po['booking_qty'] ? 1 : 2,
                                            'description' => $item_description
                                        ]);
                                }

                            }
                        } else if ($bookingdetail['depends_on'] == '2') {
                            foreach ($bookItemdetails['poSize'] as $key => $po) {
                                $poids[] = $po['po_id'];
                                DB::table('mr_booking_details')
                                    ->insert([
                                        'booking_id' => $id,
                                        'po_id' => $po['po_id'],
                                        'size_id' => $po['mr_product_size_id'],
                                        'unit_consumption' => $po['booking_consumption'],
                                        'qty' => $po['booking_qty'],
                                        'req_qty' => $po['req_qty'],
                                        'remaining_qty' => $po['req_qty'] - $po['booking_qty'],
                                        'garment_qty' => $po['qty'],
                                        'price' => $po['booking_unit_price'],
                                        'booking_status' => $po['req_qty'] <= $po['booking_qty'] ? 1 : 2,
                                        'description' => $item_description
                                    ]);
                            }
                        } else if ($bookingdetail['depends_on'] == '3') {
                            foreach ($bookItemdetails['orderPo'] as $key => $po) {
                                foreach ($po['poSize'] as $key => $value) {
                                    if (!empty($value['unit_consumption']) && !empty($value['booking_price']) && !empty($value['booking_qty'])) {
                                        $poids[] = $value['po_id'];
                                        DB::table('mr_booking_details')
                                            ->insert([
                                                'booking_id' => $id,
                                                'po_id' => $value['po_id'],
                                                'crl_id' => $po['clr_id'],
                                                'size_id' => $value['mr_product_size_id'],
                                                'size_length' => $value['size_length'],
                                                'unit_consumption' => $value['unit_consumption'],
                                                'qty' => $value['booking_qty'],
                                                'req_qty' => $po['req_qty'],
                                                'remaining_qty' => $po['req_qty'] - $po['booking_qty'],
                                                'garment_qty' => $value['qty'],
                                                'price' => $value['booking_price'],
                                                'booking_status' => $po['req_qty'] <= $po['booking_qty'] ? 1 : 2,
                                                'description' => $item_description
                                            ]);
                                    }
                                }

                            }
                        }
                    }
                    if (isset($bookItemdetails['orderPo'])) {
                        $po_ids = collect($bookItemdetails['orderPo'])->pluck('po_id')->all();
                        DB::table('mr_purchase_order')->whereIn('po_id', $po_ids)->update(['po_status' => 1]);
                    }


                }
            }
            // purchase order lock
            if (count(array_filter($poids)) > 0) {
                $poids = array_filter(array_unique($poids));
                DB::table('mr_purchase_order')->whereIn('po_id', $poids)->update(['lock_status' => 1]);
            }
            $bk_master_status = $total_booking_require_qty <= $total_booking_qty ? 1 : 2;
            $booking_master = DB::table('mr_booking_masters')
                ->insert([
                    'mr_booking_id' => $bookingID,
                    'mr_buyer_b_id' => $bookingMaster['mr_buyer_b_id'],
                    'unit_id' => $request->unit_id,
                    'mr_supplier_sup_id' => $bookingMaster['mr_supplier_sup_id'],
                    'booking_supplier_id' => $bookingMaster['booking_supplier_id'],
                    'delivery_date' => $request->shipment_date,
                    'mr_team_id' => null,
                    'remarks' => $request->remarks,
                    'total_booking_qty' => $total_booking_qty,
                    'total_booking_value' => $total_booking_value,
                    'created_by' => auth()->user()->id,
                    'ref_date' => $refDate,
                    'booking_ref_id' => $bookingRefId,
                    'booking_status' => $bk_master_status
                ]);

            //Update Previous Booking Status
            if ($bk_master_status === 1) {
                DB::table('mr_booking_masters')->where('mr_booking_id', $bookingMaster['mr_booking_id'])->update(['booking_status' => 1]);
            }

            $result['type'] = 'success';
            $result['url'] = url('merch/order_po_booking');
            $result['message'] = "Booking create successfully!";
            DB::commit();
            return response()->json($result);
        } catch (\Exception $e) {
            DB::rollback();
            $result['message'] = $e->getMessage();
            return response()->json($result);
        }
    }

    public function commonPartialGlobalBookingStore(Request $request)
    {
        $input = $request->all();
        // dd($request->all());
        $items = ['Thread', 'D-CORE', 'Zipper', 'Hidden Zipper', 'Drawcord'];
        $result['type'] = 'error';
        DB::beginTransaction();
        try {
            $randOrder = rand(0, 10000);
            $total_require_qty = 0;
            $total_booking_qty = 0;
            $total_booking_value = 0;
            foreach ($request->data as $bookData) {

                foreach ($bookData['orderDetails'] as $details) {
                    if (in_array($details['orderBom']['item_name'], $items)) {
                        $total_require_qty += $details['orderBom']['total_booking_require_qty'] ?? 0;
                        $total_booking_qty += $details['orderBom']['total_booking_qty'] ?? 0;
                    } else {
                        $total_booking_qty += $details['orderBom']['booking_qty'] ?? 0;
                    }

                    $total_booking_value += $details['orderBom']['total_booking_value'] ?? 0;
                }
            }

            $total_booking_qty = $request->total_booking_qty ?? $total_booking_qty;
            $total_require_qty = $request->total_booking_require_qty ?? $total_require_qty;
            $total_booking_value = $request->total_booking_value ?? $total_booking_value;

            // dd($total_require_qty,$total_booking_qty,$total_booking_value);

            $bookingID = $randOrder . date('ymd') . $request->booking_supplier_id;
            $costingSupplier = is_array($request->supplier_id) ? implode(",", $request->supplier_id) : $request->supplier_id;

            $booking_master = DB::table('mr_booking_masters')
                ->insert([
                    'mr_booking_id' => $bookingID,
                    'mr_buyer_b_id' => $request->buyer_id,
                    'unit_id' => $request->unit_id,
                    'mr_supplier_sup_id' => $costingSupplier,
                    'booking_supplier_id' => $request->booking_supplier_id,
                    'delivery_date' => $request->shipment_date,
                    'mr_team_id' => null,
                    'remarks' => $request->remarks,
                    'total_booking_qty' => $total_booking_qty,
                    'total_booking_value' => $total_booking_value,
                    'zipper_uom' => $request->zipper_uom ?? '',
                    'created_by' => auth()->id(),
                    'created_at' => date('Y-m-d H:i:s'),
                    'booking_status' => $total_require_qty <= $total_booking_qty ? 1 : 2,
                    'booking_ref_id' => $input['booking_master']['mr_booking_id']
                ]);

            if ($total_require_qty <= $total_booking_qty) {
                DB::table('mr_booking_masters')->where('mr_booking_id', $input['booking_master']['mr_booking_id'])->update(['booking_status' => 1]);
            }

            $poids = [];
            foreach ($request->data as $bookingdetails) {
                $item_description = $bookingdetails['item_description'];

                foreach ($bookingdetails['orderDetails'] as $bookItemdetails) {
                    // dd($bookItemdetails['size_details']);
                    $bookingdetail = $bookItemdetails['orderBom'];
                    if ($bookingdetail['booking_qty'] > 0) {
                        // $bookingID = $randOrder . $request->supplier_id;
                        $order_booking_qty = 0;
                        if (in_array($details['orderBom']['item_name'], $items)) {
                            $order_booking_qty += $bookingdetail['total_booking_qty'] ?? 0;
                            if (in_array($bookingdetail['item_name'], ['Zipper', 'Hidden Zipper', 'Drawcord'])) {
                                $booking_unit_price = $bookingdetail['booking_unit_price'];
                            } else {
                                $booking_unit_price = $bookingdetail['total_booking_price'];
                            }
                        } else {
                            $order_booking_qty += $bookingdetail['booking_qty'] ?? 0;
                            $booking_unit_price = $bookingdetail['precost_unit_price'];
                        }

                        $id = DB::table('mr_booking')
                            ->insertGetId([
                                'mr_booking_id' => $bookingID,
                                'mr_order_bom_costing_booking_id' => $bookingdetail['id'],
                                'mr_cat_item_id' => $bookingdetail['mr_cat_item_id'],
                                'mr_cat_item_mcat_id' => $bookingdetail['mr_material_category_mcat_id'],
                                'mr_material_color_id' => $bookingdetail['clr_id'],
                                'size' => $bookingdetail['size'],
                                'qty' => $bookingdetail['garments_qty'],
                                'req_qty' => $bookingdetail['total_booking_require_qty'],
                                'booking_qty' => $order_booking_qty,
                                'booking_value' => $bookingdetail['total_booking_value'],
                                'booking_consumption' => !(in_array($details['orderBom']['item_name'], $items)) ? $bookingdetail['unit_consumption'] : $bookingdetail['total_booking_consumption'],
                                'booking_unit_price' => $booking_unit_price,
                                'mr_supplier_sup_id' => $request->booking_supplier_id,
                                'delivery_date' => $request->shipment_date,
                                'order_id' => $bookingdetail['order_id'],
                                'currency' => $bookingdetail['currency'],
                                'art_id' => $bookingdetail['mr_article_id'],
                                'created_by' => auth()->id(),
                                'booking_type' => $bookingdetail['booking_type'],
                                'description' => $item_description,
                                'created_at' => date('Y-m-d H:i:s'),
                                'booking_status' => $bookingdetail['total_booking_require_qty'] <= $order_booking_qty ? 1 : 2
                            ]);

                        if ($bookingdetail['total_booking_require_qty'] <= $order_booking_qty) {
                            $mrBooking = MrBooking::where('mr_booking_id', $input['booking_master']['mr_booking_id'])->first();
                            $mrBooking->update(['booking_status' => 1]);
                            if (in_array($bookingdetail['item_name'], ['Zipper', 'Hidden Zipper', 'Drawcord'])) {
                                DB::table('mr_booking_size_details')->where('booking_id', $mrBooking->id)->update(['booking_status' => 1]);
                            }

                        }

                        if (in_array($bookingdetail['item_name'], ['Zipper', 'Hidden Zipper', 'Drawcord'])) {
                            $booking_status = 2;
                            if ($bookingdetail['total_booking_require_qty'] == $order_booking_qty) {
                                $booking_status = 1;
                            }
                            if ($bookingdetail['booking_type'] == 'po_costing') {
                                DB::table('mr_po_bom_costing_booking')->where('id', $bookingdetail['id'])->update(['booking_status' => $booking_status]);
                            } else {
                                DB::table('mr_order_bom_costing_booking')->where('id', $bookingdetail['id'])->update(['booking_status' => $booking_status]);
                            }

                        }

                        if (in_array($bookingdetail['item_name'], ['Thread', 'D-CORE'])) {
                            if ($bookingdetail['booking_type'] == 'po_costing') {
                                DB::table('mr_po_bom_costing_booking')->where('id', $bookingdetail['id'])->update(['booking_status' => 1]);
                            } else {
                                DB::table('mr_order_bom_costing_booking')->where('id', $bookingdetail['id'])->update(['booking_status' => 1]);
                            }
                            foreach ($bookItemdetails['orderPo'] as $key => $po) {
                                if ($po['checked'] == true) {
                                    foreach ($po['shades'] as $key => $shade) {

                                        if (!empty($shade['shade_id'])) {
                                            foreach ($shade['tex'] as $key => $value) {
                                                if (!empty($value['unit_consumption']) && !empty($value['price']) && !empty($value['req_qty'])) {
                                                    $poids[] = $po['po_id'];
                                                    DB::table('mr_booking_details')
                                                        ->insert([
                                                            'booking_id' => $id,
                                                            'po_id' => $po['po_id'],
                                                            'crl_id' => $po['clr_id'],
                                                            'shade_id' => $shade['shade_id'],
                                                            'unit_consumption' => $value['unit_consumption'],
                                                            'tex_id' => $value['id'],
                                                            'brand' => $value['brand'],
                                                            'size_length' => $value['length'],
                                                            'qty' => $value['req_qty'],
                                                            'garment_qty' => $po['qty'],
                                                            'price' => $value['price'],
                                                            'remarks' => $shade['remarks'],
                                                            'description' => $item_description
                                                        ]);
                                                }

                                            }
                                        }

                                    }
                                }


                            }
                            // }else if($bookingdetail['depends_on'] == '1'){
                            //     foreach ($bookItemdetails['orderPo'] as $key => $po) {
                            //         $poids[] = $po['po_id'];
                            //         DB::table('mr_booking_details')
                            //             ->insert([
                            //                 'booking_id' => $id,
                            //                 'po_id' => $po['po_id'],
                            //                 'crl_id' => $po['clr_id'],
                            //                 'qty' => $po['req_qty'],
                            //                 'garment_qty' => $po['qty'],
                            //                 'description' => $request->description
                            //             ]);
                            //     }
                            // }else if($bookingdetail['depends_on'] == '2'){
                            //     foreach ($bookItemdetails['poSize'] as $key => $po) {
                            //         $poids[] = $po['po_id'];
                            //         DB::table('mr_booking_details')
                            //             ->insert([
                            //                 'booking_id' => $id,
                            //                 'po_id' => $po['po_id'],
                            //                 'size_id' => $po['mr_product_size_id'],
                            //                 'qty' => $po['req_qty'],
                            //                 'garment_qty' => $po['qty'],
                            //                 'description' => $request->description
                            //             ]);
                            //     }
                        } else if ($bookingdetail['depends_on'] == '3') {
                            foreach ($bookItemdetails['orderPo'] as $key => $po) {

                                if (in_array($bookingdetail['item_name'], ['Zipper', 'Hidden Zipper', 'Drawcord'])) {

                                    foreach ($po['poSize'] as $key => $value) {

                                        if (!empty($value['size_length']) && !empty($value['unit_consumption'])) {
                                            $poids[] = $po['po_id'];
                                            DB::table('mr_booking_size_details')
                                                ->insert([
                                                    'booking_id' => $id,
                                                    'po_id' => $po['po_id'],
                                                    'clr_id' => $po['clr_id'],
                                                    'tape_id' => $po['tape_id'],
                                                    'size_name' => $value['size_name'],
                                                    'qty' => $value['qty'],
                                                    'mr_product_size_name' => $value['mr_product_size_name'],
                                                    'mr_product_size_id' => $value['mr_product_size_id'],
                                                    'mr_product_size_qty' => $value['mr_product_size_qty'],
                                                    'unit_consumption' => $value['unit_consumption'],
                                                    'extra_qty' => $value['extra_qty'],
                                                    'booking_price' => $value['booking_price'],
                                                    'price_variation' => $value['price_variation'],
                                                    'booking_qty' => $value['booking_qty'],
                                                    'booking_max_qty' => $value['booking_max_qty'],
                                                    'remaining_qty' => $value['booking_max_qty'] - $value['booking_qty'],
                                                    'booking_status' => $value['booking_max_qty'] <= $value['booking_qty'] ? 1 : 2,
                                                    'total_booking_price' => $value['total_booking_price'],
                                                    'req_value' => $value['req_value'],
                                                    'booking_value' => $value['booking_value'],
                                                    'teeth_color' => $value['teeth_color'],
                                                    'puller_color' => $value['puller_color'],
                                                    'teeth_color_reference' => $value['teeth_color_reference'],
                                                    'puller_color_reference' => $value['puller_color_reference'],
                                                    'description' => $item_description,
                                                    'size_length' => $value['size_length'],

                                                ]);
                                        }
                                    }

                                }
                                // else{
                                //     foreach ($bookItemdetails['poSize'] as $key => $value) {
                                //         if(!empty($value['unit_consumption']) && !empty($value['booking_price']) && !empty($value['booking_qty']))
                                //         {
                                //             $poids[] = $po['po_id'];
                                //             DB::table('mr_booking_details')
                                //             ->insert([
                                //                 'booking_id' => $id,
                                //                 'po_id' => $po['po_id'],
                                //                 'crl_id' => $po['clr_id'],
                                //                 'tape_id' => $po['tape_id'],
                                //                 'size_id' => $value['mr_product_size_id'],
                                //                 'size_length' => $value['size_length'],
                                //                 'unit_consumption' => $value['unit_consumption'],
                                //                 'qty' => $value['booking_qty'],
                                //                 'garment_qty' => $value['qty'],
                                //                 'price' => $value['booking_price'],
                                //                 'description' => $request->description
                                //             ]);
                                //         }
                                //     }
                                // }

                            }
                        }
                        if (isset($bookItemdetails['orderPo'])) {
                            if (count($bookItemdetails['orderPo']) > 0) {
                                $po_ids = collect($bookItemdetails['orderPo'])->pluck('po_id')->all();
                                DB::table('mr_purchase_order')->whereIn('po_id', $po_ids)->update(['po_status' => 1]);
                            }

                        }
                    }

                }
            }
            // purchase order lock
            if (count(array_filter($poids)) > 0) {
                $poids = array_filter(array_unique($poids));
                DB::table('mr_purchase_order')->whereIn('po_id', $poids)->update(['lock_status' => 1]);
            }
            $result['type'] = 'success';
            $result['url'] = url('merch/order_po_booking');
            $result['message'] = "Booking create successfully!";
            DB::commit();
            return response()->json($result);
        } catch (\Exception $e) {
            DB::rollback();
            $result['message'] = $e->getMessage();
            return response()->json($result);
        }
    }

    public function bookingIncreasedQty($id)
    {
        $booking_master = DB::table('mr_booking_masters as bm')
            ->select('bm.*', 's.sup_name')
            ->leftJoin('mr_supplier as s', 'bm.booking_supplier_id', '=', 's.sup_id')
            ->where([['bm.mr_booking_id', $id], ['bm.status', 2]])
            ->first();

        if (!$booking_master) {
            return redirect('merch/order_po_booking');
        }

        $buyer = buyer_by_id();
        $supplier = supplier_by_id();
        $item = item_by_id();
        $color = material_color_by_id();
        $article = article_by_id();
        $season = season_by_id();
        $getSize = size_by_id();

        $orders = DB::table('mr_booking as b')
            ->select('b.id as booking_id', 'b.mr_cat_item_mcat_id', 'b.mr_material_color_id', 'b.size',
                'b.qty as booking_gatments_qty', 'b.req_qty', 'b.booking_qty as booking_quantity', 'b.booking_value',
                'b.mr_supplier_sup_id', 'b.currency', 'b.booking_unit_price', 'b.order_id',
                'b.art_id', 'b.tex_count', 'b.booking_type', 'b.description', 'b.booking_consumption', 'c.*',
                'o.order_code', 'o.mr_season_se_id', 's.stl_no', 'b.zipper_std_data')
            ->leftJoin('mr_order_bom_costing_booking AS c', 'b.mr_order_bom_costing_booking_id', '=', 'c.id')
            ->leftJoin('mr_order_entry as o', 'c.order_id', 'o.order_id')
            ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
            ->where([['b.mr_booking_id', $id], ['b.booking_type', 'order_costing'], ['booking_status', 2]])
            ->orderBy('b.mr_cat_item_mcat_id', 'asc')
            ->get();

        $po_wise_orders = DB::table('mr_booking as b')
            ->select('b.id as booking_id', 'b.mr_cat_item_mcat_id', 'b.mr_material_color_id', 'b.size',
                'b.qty as booking_gatments_qty', 'b.req_qty', 'b.booking_qty as booking_quantity', 'b.booking_value',
                'b.mr_supplier_sup_id', 'b.currency', 'b.booking_unit_price', 'b.order_id',
                'b.art_id', 'b.tex_count', 'b.booking_type', 'b.description', 'b.booking_consumption', 'c.*',
                'o.order_code', 'o.mr_season_se_id', 's.stl_no', 'b.zipper_std_data')
            ->leftJoin('mr_po_bom_costing_booking AS c', 'b.mr_order_bom_costing_booking_id', '=', 'c.id')
            ->leftJoin('mr_order_entry as o', 'c.order_id', 'o.order_id')
            ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
            ->where([['b.mr_booking_id', $id], ['b.booking_type', 'po_costing'], ['booking_status', 2]])
            ->orderBy('b.mr_cat_item_mcat_id', 'asc')
            ->get();

        $items = collect($orders)->merge($po_wise_orders)->sortBy('booking_id');
        if (count($items) > 0) {
            return redirect('merch/order_po_booking');
        }

        $booking_details = count($items) > 0 ? DB::table('mr_booking_details')->whereIn('booking_id', collect($items)->pluck('booking_id')->all())->get() : [];
        $zipper_details = count($items) > 0 ? DB::table('mr_booking_size_details')->whereIn('booking_id', collect($items)->pluck('booking_id')->all())->get() : [];

        $getItems = collect($items)->map(function ($q) use ($supplier, $item, $color, $article, $season, $booking_master) {
            $q->item_name = isset($item[$q->mr_cat_item_id]) ? $item[$q->mr_cat_item_id]->item_name : '';
            $q->article_name = isset($article[$q->mr_article_id]) ? $article[$q->mr_article_id]->art_name : '';
            $q->composition = isset($article[$q->mr_article_id]) ? $article[$q->mr_article_id]->composition : '';
            $q->construction = isset($article[$q->mr_article_id]) ? $article[$q->mr_article_id]->construction : '';
            $q->color_name = isset($color[$q->clr_id]) ? $color[$q->clr_id]->clr_name : '';
            $q->supplier_name = $booking_master->sup_name ?? '';
            $q->category_name = $q->mr_material_category_mcat_id == 1 ? 'fabric' : 'trims';
            $article_id = $q->mr_article_id == null ? 'N/A' : $q->mr_article_id;
            $color_id = $q->clr_id == null ? 'N/A' : $q->clr_id;
            $size = $q->size == null ? 'N/A' : $q->size;
            $tex_count = $q->tex_count == null ? 'N/A' : $q->tex_count;
            $q->item_group = $q->order_id . '-' . $q->mr_cat_item_id . '-' . $article_id . '-' . $color_id . '-' . $size . '-' . $tex_count;
            $extraQty = ($q->consumption * $q->extra_percent) / 100;
            $q->extra_qty = number_format((float)$extraQty, 4, '.', '');
            $q->unit_consumption = number_format((float)$q->extra_qty + $q->consumption, 4, '.', '');
            $q->season_name = isset($season[$q->mr_season_se_id]) ? $season[$q->mr_season_se_id]->se_name : '';
            $q->currency = "USD";
            $q->pi_qty = $q->precost_req_qty;
            $q->total_price = number_format((float)$q->precost_unit_price * $q->unit_consumption, 4, '.', '');
            $q->zipper_std_data = json_decode($q->zipper_std_data);
            unset($q->created_at, $q->updated_at, $q->created_by, $q->updated_by);
            return $q;
        })->filter();

        $itemDetails = collect($getItems)->sortBy('category_name');

        // dd($itemDetails);

        $purchaseOrder = DB::table('mr_purchase_order')
            ->select('mr_order_entry_order_id', 'po_id', 'po_qty', 'clr_id', 'remarks')
            ->get()
            ->groupBy('mr_order_entry_order_id', true);
        $poSizes = DB::table('mr_po_size_qty')
            ->select('id', 'po_id', 'mr_product_size_id', 'qty')
            ->get();
        // ->groupBy('po_id', true);

        $getTexCount = DB::table('mr_tex_count')
            ->select('id', 'supplier_id', 'tex_name', 'length', 'price', DB::raw("'' as brand"),
                DB::raw("'' as unit_consumption"), DB::raw("'0' as req_qty"), DB::raw("'0' as booking_qty"),
                DB::raw("'0' as booking_price"), DB::raw("'' as price_difference"), DB::raw("'0' as total_value"))
            ->get()
            ->groupBy('supplier_id', true);
        $size_measurements = DB::table('mr_size_measurements')->get();

        $getPoCosting = [];
        foreach ($itemDetails as $key => $value) {
            $getPoCosting[$value->order_id . '-' . $value->mr_cat_item_id] = DB::table('mr_po_bom_costing_booking')
                ->select('id', 'item_description', 'clr_id', 'size', 'precost_req_qty', 'precost_unit_price', 'precost_value')
                ->where('order_id', $value->order_id)
                ->where('mr_cat_item_id', $value->mr_cat_item_id)
                ->get();
        }

        $styleColor = DB::table('mr_style_color')
            ->select('stl_id', 'clr_id')
            ->get()
            ->groupBy('stl_id', true);

        $booking_supplier_id = $booking_master->booking_supplier_id;
        $booking_buyer_id = $booking_master->mr_buyer_b_id;
        $getColor = $color;
        $byrItems = DB::table('mr_buyer_items')->select('item_id', 'qty_seg')->whereNotNull('qty_seg')->where('buyer_id', $booking_master->mr_buyer_b_id)->get()->keyBy('item_id');

        $bookItems = collect($itemDetails)->groupBy('item_group', true)
            ->map(function ($s) use ($booking_details, $zipper_details, $purchaseOrder, $poSizes, $getSize, $getColor, $getTexCount, $size_measurements, $booking_supplier_id, $booking_master, $styleColor, $byrItems, $booking_buyer_id) {

                $b = (object)[];
                $x = array_values($s->toArray());
                $b = clone $x[0];
                $b->total_value = number_format((float)$s->sum('precost_value'), 4, '.', '');;
                $b->precost_req_qty = number_format((float)$s->sum('precost_req_qty'), 4, '.', '');
                if ($b->uom == 'Gross') {
                    $b->precost_unit_price = number_format((float)$b->precost_unit_price * 144, 4, '.', '');
                    $b->precost_req_qty = number_format((float)$b->precost_req_qty / 144, 4, '.', '');
                } else if ($b->uom == 'Yard' && $booking_buyer_id == '68') {
                    $b->precost_req_qty = floor($b->precost_req_qty);
                }
                $b->garments_qty = $s->sum('garments_qty');
                $b->booking_qty = $b->precost_req_qty;
                $b->total_booking_value = 0;//Arman
                $b->total_booking_qty = 0;//Arman

                unset($b->item_group);
                // $b->details = $s;
                $b->orderDetails = collect($s)->map(function ($bd) use ($booking_details, $zipper_details, $poSizes, $purchaseOrder, $getSize, $getColor, $getTexCount, $size_measurements, $b, $booking_supplier_id, $booking_master, $styleColor, $byrItems, $booking_buyer_id) {

                    $bd_data = (object)[];
                    $rowspan = 1;
                    if ($bd->uom == 'Gross') {
                        $bd->precost_unit_price = number_format((float)$bd->precost_unit_price * 144, 4, '.', '');
                        $bd->precost_req_qty = number_format((float)$bd->precost_req_qty / 144, 4, '.', '');
                        $bd->booking_qty = number_format((float)$bd->precost_req_qty, 2, '.', '');
                    } else if ($bd->uom == 'Yard' && $booking_buyer_id == '68') {
                        $bd->booking_qty = floor($bd->precost_req_qty);
                    } else {
                        $bd->booking_qty = round($bd->precost_req_qty);
                    }
                    $bd->increase_status = isset($byrItems[$bd->mr_cat_item_id]) ? 1 : 0;
                    $bd->buyer_items = [];
                    if ($bd->increase_status == 1) {
                        $bd->buyer_items = json_decode($byrItems[$bd->mr_cat_item_id]->qty_seg);
                    }
                    // $bd->booking_qty = number_format($bd->booking_quantity, 4, '.', '');
                    $bd->total_price = number_format((float)$bd->precost_unit_price * $bd->unit_consumption, 4, '.', '');
                    if ($booking_master->category == 'Assort' && ($bd->depends_on == '0' || $bd->depends_on == '')) {
                        $bd->booking_qty = $bd->booking_quantity;
                    }
                    $bd->total_booking_price = $bd->total_price;
                    $bd->booking_unit_price = $bd->booking_unit_price;
                    $bd->total_price_variation = number_format((float)($bd->total_price - $bd->total_booking_price), 4, '.', '');
                    $bd->total_booking_require_qty = $bd->booking_quantity;//Arman
                    $bd->total_booking_qty = $bd->booking_quantity;//Arman
                    if ($bd->item_name == 'Thread') {
                        $bd->total_req_value = number_format((float)$bd->garments_qty * $bd->total_booking_price, 4, '.', '');
                    } else {
                        $bd->total_req_value = number_format((float)$bd->booking_qty * $bd->booking_unit_price, 4, '.', '');
                    }
                    if ($bd->item_name == 'Zipper' || $bd->item_name == 'Hidden Zipper') {
                        $bd->total_booking_req_value = number_format((float)$bd->garments_qty * $bd->total_price, 2, '.', '');
                    } else {
                        $bd->total_booking_req_value = number_format((float)$bd->booking_quantity * $bd->booking_unit_price, 2, '.', '');
                    }

                    $bd->total_booking_value = number_format((float)$bd->total_booking_qty * $bd->booking_unit_price, 2, '.', '');
                    $bd->total_booking_consumption = number_format((float)$bd->booking_consumption, 4, '.', '');

                    $bd_data->orderBom = $bd;
                    if ($booking_master->category == 'Assort' && $bd->depends_on != '0' && $bd->depends_on != '') {
                        $getPo = $purchaseOrder[$bd->order_id] ?? [];
                        $bd_data->po_status = 'yes';
                        $orderPo = $getPo;
                        if (count($getPo) == 0) {
                            $bd_data->po_status = 'no';
                            $orderPo = $styleColor[$bd->mr_style_stl_id] ?? [];
                            $orderPo = collect($orderPo)->map(function ($op) use ($booking_details, $getColor, $bd) {
                                $op->mr_order_entry_order_id = $bd->order_id;
                                $op->po_id = null;
                                $op->po_qty = 0;
                                $op->remarks = null;
                                $op->color_name = $getColor[$op->clr_id]->clr_name;
                                $op->additional_color = $getColor[$op->clr_id]->clr_addt_name ?? '';
                                $op->shade_id = '';
                                $op->brand = '';
                                return $op;
                            });
                        } else {
                            $orderPo = collect($orderPo)->map(function ($op) use ($booking_details, $getColor) {
                                $op->color_name = $getColor[$op->clr_id]->clr_name;
                                $op->additional_color = $getColor[$op->clr_id]->clr_addt_name ?? '';
                                $op->shade_id = '';
                                $op->brand = '';
                                return $op;
                            });
                        }

                        if (in_array($bd->depends_on, [2, 3]) && count($getPo) > 0) {
                            $poId = array_column($orderPo->toArray(), 'po_id');
                            $poSizeData = collect($poSizes)->whereIn('po_id', $poId)->map(function ($pza) use ($getSize) {
                                $pza->size_name = $getSize[$pza->mr_product_size_id]->mr_product_pallete_name;
                                return $pza;
                            });
                            if ($bd->depends_on == 2) {
                                $bd_data->poSize = $this->poSizeGroupWiseEdit($poSizeData, $booking_details, $bd, $size_measurements, $b, $booking_supplier_id, $byrItems);
                            }
                        } else {
                            $poSizeData = [];
                            $bd_data->poSize = (object)[];
                        }

                        // $poSizeGroup = $bd_data->poSize;
                        $bd_data->orderPo = collect($orderPo)->groupBy('color_name', true)
                            ->map(function ($cn, $ck) use ($booking_details, $zipper_details, $bd, $getTexCount, $booking_supplier_id, $bd_data, $b, $poSizeData, $size_measurements, $byrItems, $booking_buyer_id) {


                                $cs = (object)[];
                                $cns = array_values($cn->toArray());

                                if (in_array($bd->depends_on, [2, 3])) {
                                    //cns[0]->po_id
                                    $colorPo = collect($cns)->pluck('po_id');
                                    $bk_details = collect($booking_details)->where('booking_id', $bd->booking_id)->whereIn('po_id', $colorPo);
                                    $bdetails = (object)[];
                                    $bdetails->garment_qty = count($bk_details) > 0 ? $bk_details->sum('garment_qty') : 0;
                                    $bdetails->qty = count($bk_details) > 0 ? $bk_details->sum('qty') : 0;
                                    $bdetails->unit_consumption = count($bk_details) > 0 ? number_format($bk_details->sum('unit_consumption') / count($bk_details), 4, '.', '') : 0;
                                    $bdetails->price = count($bk_details) > 0 ? number_format($bk_details->sum('price') / count($bk_details), 4, '.', '') : 0;
                                    $cs->details_id = '';
                                } else {
                                    $bdetails = collect($booking_details)->where('booking_id', $bd->booking_id)->where('crl_id', $cns[0]->clr_id)->first();
                                    $cs->details_id = $bdetails ? $bdetails->id : '';
                                }


                                // dd($bd->booking_id,$cns[0]->clr_id,$cns[0]->po_id,$bdetails,$booking_details);
                                $cs->color_name = $ck;

                                $cs->clr_id = $cns[0]->clr_id;
                                $cs->remarks = $cns[0]->remarks;
                                $cs->additional_color = $cns[0]->additional_color;
                                $cs->size_length = '';//collect($booking_details)->where('booking_id',$bd->booking_id)->where('clr_id',$cs->clr_id)->where('po_id',$cns[0]->po_id)->value('size_length');
                                $cs->tex_count = '';
                                $cs->thread_brand = '';
                                $cs->po_id = $cns[0]->po_id;
                                $cs->qty = $bdetails ? $bdetails->garment_qty : collect($cn)->sum('po_qty');
                                $cs->booking_consumption = $bdetails ? number_format($bdetails->unit_consumption, 4, '.', '') : 0;
                                if ($bd->uom == 'Gross') {
                                    $cs->req_qty = number_format((float)($cs->qty * $cs->booking_consumption) / 144, 2, '.', '');
                                } else if ($bd->uom == 'Yard' && $booking_buyer_id == '68') {
                                    $cs->req_qty = floor($cs->qty * $cs->booking_consumption);
                                } else {
                                    $cs->req_qty = round($cs->qty * $cs->booking_consumption);
                                }
                                if ($bd->depends_on == 2) {
                                    $cs->req_qty = collect($bd_data->poSize)->sum('req_qty');
                                }

                                $cs->booking_qty = $cs->req_qty;
                                $cs->booking_max_qty = $cs->req_qty;


                                $cs->booking_unit_price = $bdetails ? number_format($bdetails->price, 4, '.', '') : 0;

                                $cs->req_value = number_format((float)$cs->req_qty * $bd->total_price, 4, '.', '');
                                if ($bd->item_name == 'Thread') {
                                    $supplier_id = $booking_supplier_id;
                                    $bdetails = collect($booking_details)->where('booking_id', $bd->booking_id)->where('crl_id', $cs->clr_id);
                                    $shade_group = collect($bdetails)->map(function ($sd) {
                                        $sd->shade_text = $sd->shade_id . '_' . $sd->remarks;
                                        return $sd;
                                    })->groupBy('shade_text');
                                    $shades = [];
                                    if (count($shade_group) > 0) {
                                        $shades = collect($shade_group)->map(function ($sd) {
                                            $shade = (object)[];
                                            $shade->shade_id = collect($sd)->first()->shade_id;
                                            $shade->remarks = collect($sd)->first()->remarks;
                                            return $shade;
                                        })->values();
                                    }

                                    // dd($shades);

                                    if (count($shades) > 0) {
                                        $skey = 0;
                                        foreach ($shades as $key => $shade) {
                                            // dd($shade);
                                            $total_price = $total_booking_qty = $total_value = 0;
                                            $cs->shades[$skey]['shade_id'] = (int)$shade->shade_id;
                                            $texes = collect($bdetails)->where('shade_id', $shade->shade_id)->where('remarks', $shade->remarks);

                                            $cs->shades[$skey]['remarks'] = $texes->count() > 0 ? $texes->first()->remarks : '';
                                            $supplier_texes = $getTexCount[$supplier_id];
                                            if (count($supplier_texes) > 0) {
                                                foreach ($supplier_texes as $index => $tex) {
                                                    $booking_tex = collect($texes)->where('tex_id', $tex->id)->first();
                                                    $t = (object)[];
                                                    $t = clone $tex;
                                                    $t->details_id = $booking_tex ? $booking_tex->id : '';
                                                    $t->price = $booking_tex ? $booking_tex->price : $t->price;
                                                    $t->brand = $booking_tex ? $booking_tex->brand : '';
                                                    $t->unit_consumption = $booking_tex ? $booking_tex->unit_consumption : '';
                                                    $t->req_qty = $booking_tex ? $booking_tex->qty : 0;
                                                    $t->booking_price = $booking_tex ? $booking_tex->price : $t->price;
                                                    $t->total_value = number_format(($t->req_qty ? $t->req_qty : 0) * $t->price, 4, '.', '');
                                                    $total_price += $t->booking_price;
                                                    $total_booking_qty += $t->req_qty ? $t->req_qty : 0;
                                                    $total_value += $t->total_value;
                                                    $cs->shades[$skey]['tex'][$index] = $t;
                                                }
                                            } else {
                                                $cs->shades[$skey]['tex'] = $supplier_texes;
                                            }


                                            $cs->shades[$skey]['total_price'] = $total_price;
                                            $cs->shades[$skey]['total_booking_qty'] = $total_booking_qty;
                                            $cs->shades[$skey]['total_value'] = $total_value;
                                            $skey++;
                                        }
                                        $cs->checked = true;
                                    } else {
                                        $cs->shades[] = [
                                            'shade_id' => '',
                                            'remarks' => '',
                                            'tex' => $getTexCount[$supplier_id],
                                            'total_price' => 0,
                                            'total_booking_qty' => 0,
                                            'total_value' => 0,
                                        ];
                                        $cs->checked = false;
                                    }

                                    $cs->texCount = $getTexCount[$supplier_id];
                                    $cs->totalTexCount = count($getTexCount[$supplier_id]);
                                }
                                $colorPo = collect($cns)->pluck('po_id');
                                $poSizeGroup = [];
                                if ($bd->depends_on == 3 || $bd->item_name == 'Zipper' || $bd->item_name == 'Hidden Zipper') {
                                    $getPoSized = $poSizeData->whereIn('po_id', $colorPo);

                                    $poSizeGroup = $this->poSizeGroupWiseEdit($poSizeData, $booking_details, $bd, $size_measurements, $b, $booking_supplier_id, $byrItems, $cs->clr_id);
                                }
                                if ($bd->item_name == 'Zipper' || $bd->item_name == 'Hidden Zipper') {

                                    $bdetails = collect($zipper_details)->where('booking_id', $bd->booking_id)->where('clr_id', $cs->clr_id)->where('po_id', $cs->po_id);

                                    $cs->tape_id = count($bdetails) > 0 ? collect($bdetails)->first()->tape_id : '';
                                    $cs->poSize = collect($bdetails)->map(function ($sg) {

                                        $sg->booking_unit_price = $sg->booking_price;
                                        $sg->variation_unit_price = $sg->booking_price - $sg->booking_unit_price;

                                        $sg->total_value = number_format($sg->booking_qty * $sg->booking_price, 2, '.', '');
                                        $sg->total_require_value = number_format($sg->booking_max_qty * $sg->booking_price, 4, '.', '');
                                        $sg->booking_qty_status = false;
                                        $sg->unit_consumption_status = false;
                                        $sg->booking_price_status = false;
                                        $sg->booking_consumption = $sg->unit_consumption;

                                        return $sg;
                                    })->values()->filter();
                                }
                                // additional info

                                $cs->variation_unit_price = number_format($bd->precost_unit_price - $cs->booking_unit_price, 4, '.', '');
                                $cs->total_booking_price = number_format((float)$cs->booking_consumption * $cs->booking_unit_price, 4, '.', '');
                                $cs->booking_value = number_format($cs->booking_unit_price * $cs->booking_qty, 2, '.', '');
                                // if($bd->depends_on == 3){
                                //     $cs->poSize = $poSizeGroup;
                                // }
                                if ($bd->depends_on == 3 && $bd->item_name != 'Zipper' && $bd->item_name != 'Hidden Zipper') {
                                    $cs->poSize = $poSizeGroup;
                                }

                                return $cs;
                            })->sortBy('size_name')->values();
                        // dd(collect($bd_data->orderPo));
                        // dd(collect($booking_details)->where('booking_id',$bd->booking_id)->whereNull('crl_id'));
                        if ($bd->item_name == 'Thread') {
                            $thread_without_color = collect($booking_details)->where('booking_id', $bd->booking_id)->whereNull('crl_id');
                            if ($thread_without_color->count() > 0) {
                                $thread_without_color = $thread_without_color->groupBy('garment_qty')->map(function ($q) use ($getTexCount, $booking_supplier_id) {
                                    $cs = (object)[];
                                    $cs->details_id = "";
                                    $cs->color_name = "";
                                    $cs->clr_id = "";
                                    $cs->remarks = "";
                                    $cs->additional_color = "";
                                    $cs->size_length = "";
                                    $cs->tex_count = "";
                                    $cs->thread_brand = "";
                                    $cs->po_id = "";
                                    $cs->qty = $q->first()->garment_qty;
                                    $cs->req_qty = 0;
                                    $cs->booking_qty = 0;
                                    $cs->booking_max_qty = 0;
                                    $cs->booking_consumption = 0;
                                    $cs->booking_unit_price = 0;
                                    $cs->req_value = 0;

                                    // $shades = collect($q)->groupBy('shade_id');
                                    $shades = [];
                                    $shade_group = collect($q)->map(function ($sd) {
                                        $sd->shade_text = $sd->shade_id . '_' . $sd->remarks;
                                        return $sd;
                                    })->groupBy('shade_text');

                                    if (count($shade_group) > 0) {
                                        $shades = collect($shade_group)->map(function ($sd) {
                                            $shade = (object)[];
                                            $shade->shade_id = collect($sd)->first()->shade_id;
                                            $shade->remarks = collect($sd)->first()->remarks;
                                            return $shade;
                                        })->values();
                                    }
                                    if (count($shades) > 0) {
                                        // dd($shades);
                                        $skey = 0;
                                        foreach ($shades as $key => $shade) {

                                            $total_price = $total_booking_qty = $total_value = 0;
                                            $cs->shades[$skey]['shade_id'] = (int)$shade->shade_id ?? '';

                                            $cs->shades[$skey]['remarks'] = $shade->remarks ?? '';
                                            $supplier_texes = $getTexCount[$booking_supplier_id];
                                            if (count($supplier_texes) > 0) {
                                                foreach ($supplier_texes as $index => $tex) {
                                                    $booking_tex = collect($q)->where('shade_id', $shade->shade_id)->where('remarks', $shade->remarks)->where('tex_id', $tex->id)->first();
                                                    $t = (object)[];
                                                    $t = clone $tex;
                                                    $t->details_id = $booking_tex ? $booking_tex->id : '';
                                                    $t->price = $booking_tex ? $booking_tex->price : $t->price;
                                                    $t->brand = $booking_tex ? $booking_tex->brand : '';
                                                    $t->unit_consumption = $booking_tex ? $booking_tex->unit_consumption : '';
                                                    $t->req_qty = $booking_tex ? $booking_tex->qty : 0;
                                                    $t->booking_price = $booking_tex ? $booking_tex->price : $t->price;
                                                    $t->total_value = number_format(($t->req_qty ? $t->req_qty : 0) * $t->price, 4, '.', '');
                                                    $total_price += $t->booking_price;
                                                    $total_booking_qty += $t->req_qty ? $t->req_qty : 0;
                                                    $total_value += $t->total_value;
                                                    $cs->shades[$skey]['tex'][$index] = $t;
                                                }
                                            } else {
                                                $cs->shades[$skey]['tex'] = $supplier_texes;
                                            }


                                            $cs->shades[$skey]['total_price'] = $total_price;
                                            $cs->shades[$skey]['total_booking_qty'] = $total_booking_qty;
                                            $cs->shades[$skey]['total_value'] = $total_value;
                                            $skey++;
                                        }
                                        $cs->checked = true;
                                    } else {
                                        $cs->checked = false;
                                    }

                                    $cs->texCount = $getTexCount[$booking_supplier_id];
                                    $cs->totalTexCount = count($getTexCount[$booking_supplier_id]);
                                    $cs->variation_unit_price = 0;
                                    $cs->total_booking_price = 0;
                                    $cs->booking_value = 0;

                                    return $cs;
                                })->values();
                                // dd($thread_without_color);
                                $bd_data->orderPo = collect($bd_data->orderPo)->merge($thread_without_color)->values();
                                // dd($bd_data->orderPo);
                            }
                        }
                        $totalItemD = collect($bd_data->orderPo)->where('qty', '>', 0)->count();
                        if ($totalItemD == 0) {
                            $totalItemD = 1;
                        }
                        $bd_data->total_garments = collect($bd_data->orderPo)->sum('qty');
                        $totalBookingConsumption = collect($bd_data->orderPo)->sum('booking_consumption') ?? 0;
                        $bd_data->total_book_consum = $totalBookingConsumption > 0 ? number_format((float)($totalBookingConsumption / $totalItemD), 4, '.', '') : 0.0000;
                        $totalBookingUnitP = collect($bd_data->orderPo)->sum('booking_unit_price') ?? 0;
                        $bd_data->total_book_unit_price = $totalBookingUnitP > 0 ? number_format((float)($totalBookingUnitP / $totalItemD), 4, '.', '') : 0.0000;
                        $totalBookingTotalP = collect($bd_data->orderPo)->sum('total_booking_price') ?? 0;
                        $bd_data->total_book_price = $totalBookingTotalP > 0 ? number_format((float)($totalBookingTotalP / $totalItemD), 4, '.', '') : 0.0000;
                        $totalVariPrice = collect($bd_data->orderPo)->sum('variation_unit_price') ?? 0;
                        $bd_data->total_price_varia = $totalVariPrice > 0 ? number_format((float)($totalVariPrice / $totalItemD), 4, '.', '') : 0.0000;

                        $bd_data->total_book_req_qty = collect($bd_data->orderPo)->sum('booking_qty');
                        $bd_data->total_book_max_req_qty = collect($bd_data->orderPo)->sum('booking_max_qty');
                        $bd_data->total_req_qty = collect($bd_data->orderPo)->sum('req_qty');
                        $bd_data->total_req_value = number_format($bd_data->total_book_unit_price * $bd_data->total_book_max_req_qty, 4, '.', '');
                        $bd_data->total_book_value = number_format($bd_data->total_book_unit_price * $bd_data->total_book_req_qty, 2, '.', '');
                        if ($bd->uom == 'Gross' && in_array($bd->depends_on, [0])) {
                            $bd_data->total_req_qty = number_format((float)$bd_data->total_req_qty / 144, 2, '.', '');
                            $bd_data->total_book_req_qty = number_format((float)$bd_data->total_book_req_qty, 2, '.', '');
                            $bd_data->total_book_value = number_format((float)$bd_data->total_book_req_qty * $bd->precost_unit_price, 2, '.', '');
                            $bd_data->total_req_value = number_format((float)$bd_data->total_req_qty * $bd->precost_unit_price, 2, '.', '');
                            $bd_data->total_book_max_req_qty = number_format((float)$bd_data->total_book_max_req_qty / 144, 2, '.', '');
                        } else if ($bd->uom == 'Gross') {
                            $bd_data->total_book_req_qty = number_format((float)$bd_data->total_book_req_qty, 2, '.', '');
                            $bd_data->total_req_qty = number_format((float)$bd_data->total_req_qty, 2, '.', '');
                            $bd_data->total_book_max_req_qty = number_format((float)$bd_data->total_book_req_qty, 2, '.', '');
                        }
                        // dd($bd_data);
                    } else {
                        $bd_data->total_req_qty = $bd->booking_quantity;
                        $bd_data->total_req_value = number_format((float)$bd->booking_quantity * $bd->booking_unit_price, 4, '.', '');
                    }

                    $bd_data->rowspan = $rowspan;
                    return $bd_data;
                });

                return $b;
            });

        $summary = [
            'item' => collect($bookItems)->first(),
            'item_key' => array_key_first(collect($bookItems)->all()),
            'item_description' => collect($bookItems)->first()->description
        ];

        $data['shades'] = MrSupplierShade::select('id', 'shade_name')
            ->where('supplier_id', $booking_master->booking_supplier_id)->get();
        $data['thread_brands'] = DB::table('mr_thread_brand')->get();
        $data['tapes'] = DB::table('mr_tape_color')->select('id', 'tape_color')
            ->where('supplier_id', $booking_master->booking_supplier_id)->get();

        $data['booking_master'] = $booking_master;
        $data['uom'] = DB::table('uom')->select('id', 'measurement_short_name')->get();
        $data['value'] = $bookItems;
        $data['summary'] = $summary;
    }

    public function seletedItemDetails(Request $request)
    {
        $data['type'] = 'success';
        try {
            // dd($request->all());
            $selected_data = json_decode(json_encode($request->all()), FALSE);
            $booking_supplier_id = json_decode(json_encode($request->booking_supplier_id), FALSE);
            // dd($request);
            $getBookItems = $this->bookingPiService->itemsBookOperation($request);
            if ($getBookItems['type'] == 'error') {
                $data['type'] = 'error';
                $data['message'] = $getBookItems['message'];
                return response()->json($data);
            }
            //
            $data['new_item_keys'] = array_column($request->items, 'id');
            // $data['new_item_keys'] = $getBookItems['new_item_keys']??[];
            if(count($request->old_exists_key) > 0 && count($data['new_item_keys']) > 0){
                $request->old_exists_key = array_diff($request->old_exists_key, $data['new_item_keys']);
            }
            $getBookFinali = $this->makeFinalizationItems($getBookItems['value'], $request->pi_details, $request->old_exists_key);

            $data['pi_details'] = $getBookFinali;
            /*$data['shades'] = count($selected_data->items) > 0 ? MrSupplierShade::select('id', 'shade_name')
                ->where('supplier_id', $booking_supplier_id)->get() : [];
            $data['thread_brands'] = count($selected_data->items) > 0 ? DB::table('mr_thread_brand')->get() : [];
            $data['tapes'] = count($selected_data->items) > 0 ? DB::table('mr_tape_color')->select('id', 'tape_color')
                ->where('supplier_id', $booking_supplier_id)->get() : [];
            $data['summary'] = [
                'item' => collect($bookItems)->values()->all(),
            ];
            $data['article_measurements'] = DB::table('mr_zipper_article_size')->get()->keyBy('mr_article_id');*/
            return response()->json($data);
        } catch (\Exception $e) {
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return response()->json($data);
        }
    }

    public function makeFinalizationItems($newItems, $oldData, $oldKey)
    {
        $oldItems = $oldData['others'];
        if(count($oldData['thread']) > 0){
            if(count($oldItems) > 0){
                array_merge($oldItems, $oldData['thread']);
            }else{
                $oldItems = $oldData['thread'];
            }
        }
        if(count($oldData['zipper']) > 0){
            if(count($oldItems) > 0){
                array_merge($oldItems, $oldData['zipper']);
            }else{
                $oldItems = $oldData['zipper'];
            }
        }
        foreach ($oldKey as $key => $value) {
            unset($oldItems[$value]);
        }
        if(count($newItems) > 0){
            $getData = array_merge($oldItems, $newItems);
        }else{
            $getData = $oldItems;
        }
        $getData = collect($getData)->keyBy('mr_order_bom_costing_booking_id');
        return $this->bookingPiService->itemCategoryWiseSummary($getData);
    }

    public function getStock(Request $request)
    {
        // dd($request->all());
        $data['type'] = 'error';
        try {
            $stockQuery = StStocks::with('order')
                ->where('item_id', $request->item_id)
                ->where(function($q){
                    $q->where('stock', '>', 0)
                    ->orWhere('leftover_qty', '>', 0);
                })
                ->whereHas('order', function($q)use($request){
                    $q->where('mr_buyer_b_id', $request->buyer_id);
                });
            if(isset($request->art_id) && $request->art_id > 0){
                $stockQuery->where('art_id', $request->art_id);
            }
            $stockData = $stockQuery->get();

            $colors = material_color_by_id();
            $uoms = uom_by_id();
            $shades = thread_shade_by_id();
            $texs = thread_tex_by_id();
            $tapes = tape_color_by_id();
            $sizes = size_by_id();
            $getItems = collect($stockData)->map(function($q)use($colors, $shades, $texs, $tapes, $sizes, $uoms){
                $clr_name = '';
                if($q->clr_id != null && $q->clr_id != ''){
                    $clr = $colors[$q->clr_id]->clr_name??'';
                    $clrAdd = $colors[$q->clr_id]->clr_addt_name??'';
                    $clr_name = '#Color-'.$clr.' | '.$clrAdd;
                }
                $p = (object)[];
                $p->clr_name = $clr_name;
                $p->order_code = $q->order->order_code;
                $p->pcd = $q->order->pcd;
                $p->odd = $q->order->order_delivery_date;
                $p->uom_name = $q->uom_id !=null && $q->uom_id != '0'?$uoms[$q->uom_id]->measurement_name:'';
                $shade_name = $q->shade_id !=null?', #shade-'.$shades[$q->shade_id]->shade_name:'';
                $tex_name = $q->tex_id !=null?', #tex-'.$texs[$q->tex_id]->tex_name:'';
                $tape_name = $q->tape_id !=null?', #tape-'.$tapes[$q->tape_id]->tape_color:'';
                $size_name = $q->size_id !=null?', #size-'.$sizes[$q->size_id]->mr_product_pallete_name:'';
                $size_length = $q->size_length !=null?', #Length-'.$q->size_length:'';
                $p->description = $p->clr_name.$size_name.$tape_name.$size_length.$shade_name.$tex_name;
                $p->description = ltrim($p->description, ', #');
                $p->qty = $q->stock;
                $p->leftover_qty = $q->leftover_qty;
                $p->consumption = $q->pi_consumption;
                return $p;
            });
            $totalQty = collect($getItems)->sum('qty')??0;
            $totalLeftoverQty = collect($getItems)->sum('leftover_qty')??0;
            $data['type'] = 'success';
            $data['value'] = [
                'data' => $getItems,
                'total_qty' => $totalQty,
                'total_leftover' => $totalLeftoverQty,
            ];
            // dd($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function getArtInvStock(Request $request)
    {
        $data['type'] = 'error';
        try {
            $units = DB::table('hr_unit')->pluck('hr_unit_short_name', 'hr_unit_id');
            $ordStockQty = DB::table('mbm_store_inventory.st_inventory as i')
                ->select(
                    's.stl_no', 'i.unit_id', 'o.order_code', 'o.pcd', 'o.order_delivery_date', 'i.order_id', 'i.item_id', 'i.clr_id', 'i.art_id', 'i.roll', 'i.remaining_qty as qty', DB::raw("CONCAT_WS('-', i.unit_id,i.order_id,i.item_id,i.clr_id,i.art_id) as item_key"), DB::raw("CONCAT_WS('-', i.clr_id,i.art_id) as clr_art"),
                    DB::raw("CASE WHEN i.roll_stage = 1 THEN i.remaining_qty ELSE 0 END as inv_qty"),
                    DB::raw("CASE WHEN i.roll_stage = 2 THEN i.remaining_qty ELSE 0 END as qty"),
                    DB::raw("CASE WHEN i.roll_stage = 3 THEN i.remaining_qty ELSE 0 END as leftover_qty"),
                )
                ->leftJoin('mr_order_entry as o', 'i.order_id', '=', 'o.order_id')
                ->leftJoin('mr_style as s', 'o.mr_style_stl_id', '=', 's.stl_id')
                ->whereIn('i.roll_stage', [1,2,3])
                ->where('i.remaining_qty', '>', 0)
                ->where('o.mr_buyer_b_id', $request->buyer_id)
                ->where('i.art_id', $request->art_id)
                // ->where('i.clr_id', $request->clr_id)
                ->whereNotNull('i.roll')
                ->get();

            $totalQty = collect($ordStockQty)->sum('qty')??0;
            $totalInvQty = collect($ordStockQty)->sum('inv_qty')??0;
            $totalLeftoverQty = collect($ordStockQty)->sum('leftover_qty')??0;

            $item = item_by_id();
            $getColor = material_color_by_id();
            $article = article_by_id();
            $ordStockQty = collect($ordStockQty)->groupBy('item_key', true)
                ->map(function($i)use($units, $getColor, $article, $item){
                    $obj = collect($i)->first();
                    $artClr = (object)[];
                    $artClr->unit_name = $units[$obj->unit_id]??null;
                    $artClr->stl_no = $obj->stl_no;
                    $artClr->order_code = $obj->order_code;
                    $artClr->pcd = $obj->pcd;
                    $artClr->odd = $obj->order_delivery_date;
                    $artClr->clr_name = ($getColor[$obj->clr_id]->clr_name??null).'-'.($getColor[$obj->clr_id]->clr_addt_name??null);
                    $artClr->article_name = $article[$obj->art_id]->art_name??null;
                    $artClr->total_stock = collect($i)->sum('qty')??0;
                    $artClr->total_inv = collect($i)->sum('inv_qty')??0;
                    $artClr->total_leftover = collect($i)->sum('leftover_qty')??0;
                    // $artClr->checked = false;
                    // $artClr->qty_yds = 0;
                    // $artClr->rolls = collect($i)->map(function($r){
                    //     return collect($r)->only(['roll', 'inv_qty', 'qty', 'checked'])->merge(['checked'=>false]);
                    // });
                    return $artClr;
                })->values();
            // dd($ordStockQty);
            $data['type'] = 'success';
            $data['value'] = [
                'data' => count($ordStockQty) > 0?$ordStockQty:null,
                'total_qty' => $totalQty,
                'total_inv' => $totalInvQty,
                'total_leftover' => $totalLeftoverQty,
            ];

        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function getArtStock(Request $request)
    {
        $data['type'] = 'error';
        try {
            $units = DB::table('hr_unit')->pluck('hr_unit_short_name', 'hr_unit_id');
            $ordStockQty = DB::table('mbm_store_inventory.st_stocks as s')
                ->select('s.unit_id', 'o.order_code', 's.order_id', 's.item_id', 's.stock', 's.clr_id', 's.art_id', 'i.id', 'i.roll', 'i.remaining_qty as qty', 's.id as stock_id', DB::raw("CONCAT_WS('-', s.unit_id,s.order_id,s.item_id,s.clr_id,s.art_id) as item_key"), DB::raw("CONCAT_WS('-', s.clr_id,s.art_id) as clr_art"))
                ->leftJoin('mr_order_entry as o', 's.order_id', '=', 'o.order_id')
                ->join('mbm_store_inventory.st_inventory as i', function($join) {
                    $join->on('s.unit_id', '=', 'i.unit_id')
                         ->on('s.order_id', '=', 'i.order_id')
                         ->on('s.clr_id', '=', 'i.clr_id')
                         ->on('s.art_id', '=', 'i.art_id')
                         ->where('i.roll_stage', 2)
                         ->where('i.remaining_qty', '>', 0);
                })
                ->where('o.mr_buyer_b_id', $request->buyer_id)
                ->where('s.art_id', $request->art_id)
                ->where('s.clr_id', $request->clr_id)
                // ->where('s.clr_id', 5024)
                ->where('s.stock', '>', 0)
                ->where('s.item_type', 1)
                ->get();
            $item = item_by_id();
            $getColor = material_color_by_id();
            $article = article_by_id();
            // dd($ordStockQty);
            $ordStockQty = collect($ordStockQty)->groupBy('stock_id', true)
                ->map(function($i)use($units, $getColor, $article, $item){
                    $obj = collect($i)->first();
                    $artClr = (object)[];
                    $artClr->stock_id = $obj->stock_id;
                    $artClr->unit_name = $units[$obj->unit_id]??null;
                    $artClr->order_code = $obj->order_code;
                    $artClr->clr_name = ($getColor[$obj->clr_id]->clr_name??null).'-'.($getColor[$obj->clr_id]->clr_addt_name??null);
                    $artClr->article_name = $article[$obj->art_id]->art_name??null;
                    $artClr->total_yds = collect($i)->sum('qty')??0;
                    $artClr->checked = false;
                    $artClr->qty_yds = 0;
                    $artClr->rolls = collect($i)->map(function($r){
                        return collect($r)->only(['id', 'roll', 'qty', 'checked'])->merge(['checked'=>false]);
                    });
                    return $artClr;
                })->values();

            $data['type'] = 'success';
            $data['value'] = [
                'adjustment_stock' => count($ordStockQty) > 0?$ordStockQty:null,
                'adjustment_qty' => 0,
            ];

        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function fetchThreadLibraryData(Request $request)
    {
        $data['shades'] =  MrSupplierShade::select('id', 'shade_name')->where('supplier_id', $request->supplier_id)->get();
        $data['thread_brands'] = DB::table('mr_thread_brand')->get();
        $data['texes'] = DB::table('mr_tex_count')
        ->select('id', 'supplier_id', 'b_id','tex_name', 'length', 'price', 'tex_type', DB::raw("'' as brand"),
            DB::raw("'' as unit_consumption"), DB::raw("'0' as req_qty"), DB::raw("'0' as booking_qty"),
            DB::raw("'0' as booking_price"), DB::raw("'' as price_difference"), DB::raw("'0' as total_value"))
        ->where([['b_id', $request->buyer_id],['supplier_id',$request->supplier_id]])
        ->get()
        ->groupBy('tex_type');

        return response()->json($data);
    }

    public function fetchThreadTexData(int $id)
    {
        $data = DB::table('mr_tex_count')->where('id',$id)->first();
        return response()->json($data);
    }

    public function threadStockData(Request $request)
    {
        $stockData = DB::table('mbm_store_inventory.st_stocks as ss')
        ->join('mr_order_entry as o','ss.order_id','o.order_id')
        ->join('mr_supplier_shades as s','ss.shade_id','s.id')
        ->where([
            'ss.unit_id' => $request->unit_id,
            'o.mr_buyer_b_id' => $request->buyer_id,
            's.supplier_id' => $request->booking_supplier_id,
            // 'ss.clr_id' => $request->clr_id,
            'ss.shade_id' => $request->shade_id,
            'ss.tex_id' => $request->tex_id,
            'ss.thread_brand' => $request->thread_brand_id,
        ])
        ->where('ss.stock','>',0)
        ->selectRaw('ss.id,ss.stock,o.order_code,null as booking_qty')
        ->orderByDesc('ss.stock')
        ->get();

        $data = [
            'stock_data' => [],
            'stock_qty' => $stockData->sum('stock') ?? 0,
        ];
        return response()->json($data);
    }

    public function threadAllStockData(Request $request)
    {
        // $stockData = DB::table('mbm_store_inventory.st_stocks as ss')
        // ->join('mr_order_entry as o','ss.order_id','o.order_id')
        // ->join('mr_supplier_shades as s','ss.shade_id','s.id')
        // ->where([
        //     'ss.unit_id' => $request->unit_id,
        //     'o.mr_buyer_b_id' => $request->buyer_id,
        //     's.supplier_id' => $request->booking_supplier_id,
        // ])
        // ->where('ss.stock','>',0)
        // ->selectRaw("ss.shade_id,ss.tex_id,ss.thread_brand,ss.stock,CONCAT_WS('_',ss.shade_id,ss.tex_id,ss.thread_brand) as gkey")
        // ->get()->groupBy('gkey')->map(function($q){
        //     return $q->sum('stock');
        // })->all();
        $stockData = [];
        return response()->json($stockData);
    }

    public function threadDetailsStockData(Request $request)
    {
        // $stockData = DB::table('mbm_store_inventory.st_stocks as ss')
        // ->join('mbm_store_inventory.st_inventory as si',function($join){
        //     $join->on('ss.order_id','=','si.order_id')->on('ss.shade_id','=','si.shade_id')->on('ss.tex_id','=','si.tex_id')->on('ss.thread_brand','=','si.thread_brand');
        // })
        // ->join('mr_order_entry as o','ss.order_id','o.order_id')
        // ->join('mr_supplier_shades as s','ss.shade_id','s.id')
        // ->join('mr_tex_count as t','ss.tex_id','t.id')
        // ->join('mr_thread_brand as b','ss.thread_brand','b.id')
        // ->where([
        //     'ss.unit_id' => $request->unit_id,
        //     // 'o.mr_buyer_b_id' => $request->buyer_id,
        //     's.supplier_id' => $request->booking_supplier_id,
        // ])
        // ->where('ss.stock','>',0)
        // ->selectRaw("ss.id,ss.shade_id,ss.tex_id,ss.thread_brand,ss.stock,si.id as sinv_id,o.order_code,s.shade_name,b.name as brand_name,
        // t.tex_name,t.length,t.tex_type,
        // CONCAT_WS('_',ss.shade_id,ss.tex_id,ss.thread_brand) as gkey")
        // ->get()->groupBy('gkey')->map(function($q){
        //     $data = $q->first();
        //     return [
        //         'stock_data' =>  $q,
        //         'stock_qty'  => $q->sum('stock'),
        //         'used_qty'  => 0,
        //         'shade_name' => $data->shade_name,
        //         'brand_name' => $data->brand_name,
        //         'tex_name' => $data->tex_name,
        //         'length' => $data->length,
        //         'tex_type' => $data->tex_type,
        //     ];
        // })->all();
        $stockData = [];
        return response()->json($stockData);
    }

    public function order_po_list(Request $request)
    {
        $po_list = DB::table('mr_order_entry as o')
        ->leftJoin('mr_purchase_order as po','o.order_id','po.mr_order_entry_order_id')
        ->leftJoin('mr_country as c','po.po_delivery_country','c.cnt_id')
        ->leftJoin('mr_material_color as cl','po.clr_id','cl.clr_id')
        ->selectRaw("o.order_id,o.order_code,po.po_no,po.po_id,po.po_ex_fty,po.po_qty,c.cnt_name,
        (CASE WHEN cl.clr_addt_name IS NOT NULL THEN CONCAT(cl.clr_name,' (',cl.clr_addt_name,')') ELSE cl.clr_name END) as clr_name")
        ->whereIn('o.order_id',$request->order_ids)
        ->get()->groupBy('order_id')->map(function($q,$order_id){
            return [
                'order_id' => $order_id,
                'order_code' => $q->first()->order_code,
                'checked' => false,
                'po_list' => $q->map(function($p){
                    $p->checked = false;
                    return $p;
                })->values()->toArray()
            ];
        })->values()->toArray();

        return response()->json($po_list);
    }

    /*public function clrArtStock(Request $request)
    {
        // dd($request->all());
        try {
            if(empty($request->art_id)) {
                return [
                    'type' => 'error',
                    'message' => 'No article select'
                ];
            }
            $getStock = DB::table('mbm_store_inventory.st_inventory as i')
                ->selectRaw("
                    s.stl_no, o.order_code, i.id, i.order_id, i.unit_id, i.clr_id, i.art_id, i.roll,
                    CONCAT_WS('-', i.clr_id, i.art_id) as clr_art,
                    i.remaining_qty as qty
                ")
                ->leftJoin('mbm_store_inventory.gate_in as gi', 'i.gate_in_id', 'gi.id')
                ->leftJoin('mr_order_entry as o', 'i.order_id', 'o.order_id')
                ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
                ->leftJoin('mr_cat_item as item', 'i.item_id', 'item.id')
                ->where('i.unit_id', $request->unit_id)
                ->where('gi.mr_supplier_id', $request->supplier_id)
                ->where('i.art_id', $request->art_id)
                ->where('i.clr_id', $request->clr_id)
                ->whereNotNull('i.roll')
                ->where('i.roll_stage', 2)
                ->where('i.remaining_qty', '>', 0)
                ->where('item.ref_item', 'fabric')
                ->get();

            if($getStock == null) {
                return [
                    'type' => 'warning',
                    'message' => 'No stock found!'
                ];
            }

            $getArticles = collect(article_by_id())->pluck('art_name', 'id');
            $getColor = collect(material_color_by_id())->pluck('clr_name', 'clr_id');
            
            $artClr = (object)[];
            $artClr->total_yds = collect($getStock)->sum('qty')??0;
            $artClr->data = collect($getStock)->groupBy('order_id', true)
                ->map(function($o) use($getArticles, $getColor) {
                    $obj = $o->first();
                    $ord = (object)[];
                    $ord->total_yds = collect($o->sum('qty'))??0;
                    $ord->order_code = $obj->order_code;
                    $ord->stl_no = $obj->stl_no;
                    $ord->clr_name = $getColor[$obj->clr_id]??null;
                    $ord->art_name = $getArticles[$obj->art_id]??null;

                    $ord->total_yds = collect($o)->sum('qty')??0;
                    $ord->checked = false;
                    $ord->qty_yds = 0;
                    $ord->rolls = collect($o)->map(function($r){
                        return collect($r)->only(['id', 'roll', 'qty', 'checked'])->merge(['checked'=>false]);
                    });
                    return $ord;
                })->values();
            return [
                'type' => 'success',
                'value' => $artClr
            ];
            
        } catch (\Exception $e) {
            return [
                'type' => 'error',
                'value' => $e->getMessage()
            ];
        }
    }*/

    public function clrArtStock(Request $request)
    {
        // dd($request->all());
        try {
            if(empty($request->art_id)) {
                return [
                    'type' => 'error',
                    'message' => 'No article select'
                ];
            }
            $reqData = [
                'unit_id' => $request->unit_id,
                'supplier_id' => $request->supplier_id,
            ];

            $getStock = $this->newBookingService->fabricArticleStockData($reqData, [$request->art_id]);
            $artClr = (object)[];
            if(isset($getStock[$request->art_id])) {
                $data = $getStock[$request->art_id]->data??[];

                $artClr->total_yds = collect($data)->sum('total_yds')??0;
                $artClr->data = $data;
            }
            
            return [
                'type' => 'success',
                'value' => $artClr
            ];
            
        } catch (\Exception $e) {
            return [
                'type' => 'error',
                'value' => $e->getMessage()
            ];
        }
    }
}
